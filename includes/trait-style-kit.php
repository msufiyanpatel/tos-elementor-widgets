<?php
/**
 * Style kit: one consistent set of extra style options for any element of a
 * widget (boxes, texts, images, icons, buttons) with Normal / Hover tabs and
 * per-device sizes.
 *
 * Every control starts empty, so adding the kit never changes how an
 * existing design looks — it only offers more to change.
 *
 * Usage, at the end of register_controls():
 *
 *     $this->toaew_kit( array(
 *         'card'  => array( 'type' => 'box', 'label' => 'Cards', 'selector' => '.toaew-x__card' ),
 *         'title' => array( 'type' => 'text', 'label' => 'Title', 'selector' => '.toaew-x__title',
 *                           'hover' => '.toaew-x__card:hover .toaew-x__title', 'typo' => false ),
 *     ) );
 *
 * Selectors are relative to the widget wrapper; several may be given
 * comma-separated. 'hover' is the selector used for hover styles (default:
 * each selector + :hover); 'active' (optional) adds an Active tab for the
 * selected / current state (current page, chosen chip, active tab…), so a
 * colour set in Normal never hides that state.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Style kit trait.
 */
trait TOAEW_Style_Kit {

	/**
	 * Add kit sections.
	 *
	 * @param array<string, array> $parts Parts keyed by a short unique key.
	 * @return void
	 */
	protected function toaew_kit( array $parts ) {
		foreach ( $parts as $key => $part ) {
			$type = $part['type'] ?? 'box';
			if ( ! in_array( $type, array( 'box', 'text', 'image', 'icon', 'button' ), true ) || empty( $part['selector'] ) ) {
				continue;
			}
			$suffix = array(
				'box'    => __( 'Box & Hover', 'techoven-aew' ),
				'text'   => __( 'Text', 'techoven-aew' ),
				'image'  => __( 'Image', 'techoven-aew' ),
				'icon'   => __( 'Icon', 'techoven-aew' ),
				'button' => __( 'Button', 'techoven-aew' ),
			);
			$section = array(
				/* translators: 1: element name, 2: option group. */
				'label' => sprintf( __( '%1$s · %2$s', 'techoven-aew' ), $part['label'] ?? $key, $suffix[ $type ] ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			);
			if ( ! empty( $part['condition'] ) ) {
				$section['condition'] = $part['condition'];
			}
			$this->start_controls_section( 'tk_' . $key, $section );
			$this->{'toaew_kit_' . $type}( 'tk_' . $key . '_', $part );
			$this->end_controls_section();
		}
	}

	/**
	 * Prefix every comma-separated selector with the wrapper (+ suffix).
	 *
	 * @param string $selectors Selectors.
	 * @param string $suffix    Appended to each (e.g. ':hover').
	 * @return string
	 */
	protected function toaew_kit_sel( $selectors, $suffix = '' ) {
		$out = array();
		foreach ( explode( ',', (string) $selectors ) as $sel ) {
			$sel = trim( $sel );
			if ( '' !== $sel ) {
				$out[] = '{{WRAPPER}} ' . $sel . $suffix;
			}
		}
		return implode( ', ', $out );
	}

	/**
	 * Hover selector of a part.
	 *
	 * @param array $part Part.
	 * @return string
	 */
	protected function toaew_kit_hover( array $part ) {
		return ! empty( $part['hover'] ) ? $this->toaew_kit_sel( $part['hover'] ) : $this->toaew_kit_sel( $part['selector'], ':hover' );
	}

	/**
	 * Responsive 4-side dimensions control.
	 *
	 * @param string $id       Control ID.
	 * @param string $label    Label.
	 * @param string $selector Full selector.
	 * @param string $property CSS property (padding|margin|border-radius).
	 * @param array  $units    Units.
	 * @return void
	 */
	protected function toaew_kit_dims( $id, $label, $selector, $property, array $units = array( 'px', 'em', '%' ) ) {
		$this->add_responsive_control(
			$id,
			array(
				'label'      => $label,
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => $units,
				'selectors'  => array( $selector => $property . ': {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
	}

	/**
	 * Plain color control.
	 *
	 * @param string $id       Control ID.
	 * @param string $label    Label.
	 * @param string $selector Full selector.
	 * @param string $property CSS property.
	 * @return void
	 */
	protected function toaew_kit_color( $id, $label, $selector, $property = 'color' ) {
		$this->add_control(
			$id,
			array(
				'label'     => $label,
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $selector => $property . ': {{VALUE}};' ),
			)
		);
	}

	/**
	 * Slider control.
	 *
	 * @param string $id         Control ID.
	 * @param string $label      Label.
	 * @param array  $selectors  Selectors => declaration templates.
	 * @param array  $range      Unit => [min, max, step].
	 * @param bool   $responsive Per device.
	 * @return void
	 */
	protected function toaew_kit_slider( $id, $label, array $selectors, array $range, $responsive = false ) {
		$ranges = array();
		foreach ( $range as $unit => $r ) {
			$ranges[ $unit ] = array(
				'min'  => $r[0],
				'max'  => $r[1],
				'step' => $r[2] ?? 1,
			);
		}
		$args = array(
			'label'      => $label,
			'type'       => \Elementor\Controls_Manager::SLIDER,
			'size_units' => array_keys( $range ),
			'range'      => $ranges,
			'selectors'  => $selectors,
		);
		if ( $responsive ) {
			$this->add_responsive_control( $id, $args );
		} else {
			$this->add_control( $id, $args );
		}
	}

	/**
	 * Hover movement (lift + scale) and speed.
	 *
	 * @param string $p     ID prefix.
	 * @param string $sel   Normal selector.
	 * @param string $hover Hover selector.
	 * @return void
	 */
	protected function toaew_kit_motion( $p, $sel, $hover ) {
		$transform = 'transform: translateY(var(--tk-y, 0px)) scale(var(--tk-s, 1));';
		$this->toaew_kit_slider( $p . 'lift', __( 'Move Up / Down', 'techoven-aew' ), array( $hover => '--tk-y: {{SIZE}}px; ' . $transform ), array( 'px' => array( -40, 40 ) ) );
		$this->toaew_kit_slider( $p . 'scale', __( 'Scale', 'techoven-aew' ), array( $hover => '--tk-s: {{SIZE}}; ' . $transform ), array( 'px' => array( 0.8, 1.3, 0.01 ) ) );
		$this->toaew_kit_slider(
			$p . 'speed',
			__( 'Hover Speed (ms)', 'techoven-aew' ),
			array( $sel => 'transition-property: transform, box-shadow, background-color, background-image, border-color, color, opacity, filter; transition-duration: {{SIZE}}ms; transition-timing-function: ease;' ),
			array( 'px' => array( 0, 2000, 50 ) )
		);
	}

	/**
	 * Box: background, border, radius, shadow, padding, size; hover tab.
	 *
	 * @param string $p    ID prefix.
	 * @param array  $part Part.
	 * @return void
	 */
	protected function toaew_kit_box( $p, array $part ) {
		$sel   = $this->toaew_kit_sel( $part['selector'] );
		$hover = $this->toaew_kit_hover( $part );

		if ( ! empty( $part['width'] ) ) {
			$this->toaew_kit_slider( $p . 'width', __( 'Max Width', 'techoven-aew' ), array( $sel => 'max-width: {{SIZE}}{{UNIT}};' ), array( 'px' => array( 100, 2000 ), '%' => array( 10, 100 ), 'vw' => array( 10, 100 ) ), true );
		}
		if ( ! empty( $part['height'] ) ) {
			$this->toaew_kit_slider( $p . 'height', __( 'Min Height', 'techoven-aew' ), array( $sel => 'min-height: {{SIZE}}{{UNIT}};' ), array( 'px' => array( 0, 1200 ), 'vh' => array( 0, 100 ), 'em' => array( 0, 60 ) ), true );
		}
		$this->toaew_kit_dims( $p . 'pad', __( 'Padding', 'techoven-aew' ), $sel, 'padding' );
		if ( ! empty( $part['margin'] ) ) {
			$this->toaew_kit_dims( $p . 'margin', __( 'Margin', 'techoven-aew' ), $sel, 'margin', array( 'px', 'em', '%' ) );
		}
		$this->toaew_kit_dims( $p . 'radius', __( 'Corner Radius', 'techoven-aew' ), $sel, 'border-radius', array( 'px', '%', 'em' ) );

		$this->start_controls_tabs( $p . 'tabs' );

		$this->start_controls_tab( $p . 'tab_n', array( 'label' => __( 'Normal', 'techoven-aew' ) ) );
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => $p . 'bg',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $sel,
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => $p . 'border',
				'selector' => $sel,
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $p . 'shadow',
				'selector' => $sel,
			)
		);
		$this->toaew_kit_slider( $p . 'opacity', __( 'Opacity', 'techoven-aew' ), array( $sel => 'opacity: {{SIZE}};' ), array( 'px' => array( 0, 1, 0.05 ) ) );
		$this->end_controls_tab();

		$this->start_controls_tab( $p . 'tab_h', array( 'label' => __( 'Hover', 'techoven-aew' ) ) );
		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => $p . 'bg_h',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $hover,
			)
		);
		$this->toaew_kit_color( $p . 'bc_h', __( 'Border Colour', 'techoven-aew' ), $hover, 'border-color' );
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $p . 'shadow_h',
				'selector' => $hover,
			)
		);
		$this->toaew_kit_motion( $p, $sel, $hover );
		$this->end_controls_tab();

		if ( ! empty( $part['active'] ) ) {
			$active = $this->toaew_kit_sel( $part['active'] );
			$this->start_controls_tab( $p . 'tab_a', array( 'label' => __( 'Active', 'techoven-aew' ) ) );
			$this->add_group_control(
				\Elementor\Group_Control_Background::get_type(),
				array(
					'name'     => $p . 'bg_a',
					'types'    => array( 'classic', 'gradient' ),
					'selector' => $active,
				)
			);
			$this->toaew_kit_color( $p . 'bc_a', __( 'Border Colour', 'techoven-aew' ), $active, 'border-color' );
			$this->add_group_control(
				\Elementor\Group_Control_Box_Shadow::get_type(),
				array(
					'name'     => $p . 'shadow_a',
					'selector' => $active,
				)
			);
			$this->end_controls_tab();
		}

		$this->end_controls_tabs();
	}

	/**
	 * Text: typography, colours, shadow, spacing, alignment.
	 *
	 * @param string $p    ID prefix.
	 * @param array  $part Part.
	 * @return void
	 */
	protected function toaew_kit_text( $p, array $part ) {
		$sel   = $this->toaew_kit_sel( $part['selector'] );
		$hover = $this->toaew_kit_hover( $part );

		if ( ! isset( $part['typo'] ) || false !== $part['typo'] ) {
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				array(
					'name'     => $p . 'typo',
					'selector' => $sel,
				)
			);
		}
		$this->toaew_kit_color( $p . 'color', __( 'Colour', 'techoven-aew' ), $sel );
		$this->toaew_kit_color( $p . 'color_h', __( 'Hover Colour', 'techoven-aew' ), $hover );
		if ( ! empty( $part['active'] ) ) {
			$this->toaew_kit_color( $p . 'color_a', __( 'Active Colour', 'techoven-aew' ), $this->toaew_kit_sel( $part['active'] ) );
		}
		$this->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => $p . 'shadow',
				'selector' => $sel,
			)
		);
		if ( ! empty( $part['align'] ) ) {
			$this->add_responsive_control(
				$p . 'align',
				array(
					'label'     => __( 'Alignment', 'techoven-aew' ),
					'type'      => \Elementor\Controls_Manager::CHOOSE,
					'options'   => array(
						'left'    => array(
							'title' => __( 'Left', 'techoven-aew' ),
							'icon'  => 'eicon-text-align-left',
						),
						'center'  => array(
							'title' => __( 'Center', 'techoven-aew' ),
							'icon'  => 'eicon-text-align-center',
						),
						'right'   => array(
							'title' => __( 'Right', 'techoven-aew' ),
							'icon'  => 'eicon-text-align-right',
						),
						'justify' => array(
							'title' => __( 'Justify', 'techoven-aew' ),
							'icon'  => 'eicon-text-align-justify',
						),
					),
					'selectors' => array( $sel => 'text-align: {{VALUE}};' ),
				)
			);
		}
		$this->toaew_kit_slider( $p . 'maxw', __( 'Max Width', 'techoven-aew' ), array( $sel => 'max-width: {{SIZE}}{{UNIT}};' ), array( 'px' => array( 50, 1600 ), 'ch' => array( 5, 120 ), '%' => array( 10, 100 ) ), true );
		$this->toaew_kit_dims( $p . 'margin', __( 'Margin', 'techoven-aew' ), $sel, 'margin', array( 'px', 'em' ) );
		if ( ! empty( $part['box'] ) ) {
			$this->toaew_kit_color( $p . 'bg', __( 'Background', 'techoven-aew' ), $sel, 'background-color' );
			$this->toaew_kit_color( $p . 'bg_h', __( 'Hover Background', 'techoven-aew' ), $hover, 'background-color' );
			if ( ! empty( $part['active'] ) ) {
				$this->toaew_kit_color( $p . 'bg_a', __( 'Active Background', 'techoven-aew' ), $this->toaew_kit_sel( $part['active'] ), 'background-color' );
			}
			$this->toaew_kit_dims( $p . 'pad', __( 'Padding', 'techoven-aew' ), $sel, 'padding', array( 'px', 'em' ) );
			$this->toaew_kit_dims( $p . 'radius', __( 'Corner Radius', 'techoven-aew' ), $sel, 'border-radius', array( 'px', '%', 'em' ) );
		}
	}

	/**
	 * Image: size, fit, radius, border, filters, hover zoom.
	 *
	 * @param string $p    ID prefix.
	 * @param array  $part Part.
	 * @return void
	 */
	protected function toaew_kit_image( $p, array $part ) {
		$sel   = $this->toaew_kit_sel( $part['selector'] );
		$hover = $this->toaew_kit_hover( $part );

		if ( ! isset( $part['size'] ) || false !== $part['size'] ) {
			$this->toaew_kit_slider( $p . 'w', __( 'Width', 'techoven-aew' ), array( $sel => 'width: {{SIZE}}{{UNIT}};' ), array( '%' => array( 5, 100 ), 'px' => array( 10, 1600 ), 'vw' => array( 5, 100 ) ), true );
			$this->toaew_kit_slider( $p . 'h', __( 'Height', 'techoven-aew' ), array( $sel => 'height: {{SIZE}}{{UNIT}};' ), array( 'px' => array( 10, 1200 ), 'vh' => array( 5, 100 ), 'em' => array( 1, 60 ) ), true );
			$this->add_responsive_control(
				$p . 'ratio',
				array(
					'label'     => __( 'Aspect Ratio', 'techoven-aew' ),
					'type'      => \Elementor\Controls_Manager::SELECT,
					'options'   => array(
						''     => __( 'Default', 'techoven-aew' ),
						'1/1'  => '1:1',
						'4/3'  => '4:3',
						'3/2'  => '3:2',
						'16/9' => '16:9',
						'21/9' => '21:9',
						'3/4'  => '3:4',
						'2/3'  => '2:3',
						'9/16' => '9:16',
						'auto' => __( 'Natural', 'techoven-aew' ),
					),
					'selectors' => array( $sel => 'aspect-ratio: {{VALUE}};' ),
				)
			);
		}
		$this->add_control(
			$p . 'fit',
			array(
				'label'     => __( 'Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					''        => __( 'Default', 'techoven-aew' ),
					'cover'   => __( 'Fill (crop)', 'techoven-aew' ),
					'contain' => __( 'Fit (no crop)', 'techoven-aew' ),
					'fill'    => __( 'Stretch', 'techoven-aew' ),
					'none'    => __( 'Original size', 'techoven-aew' ),
				),
				'selectors' => array( $sel => 'object-fit: {{VALUE}};' ),
			)
		);
		$this->add_control(
			$p . 'pos',
			array(
				'label'     => __( 'Focus Point', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					''              => __( 'Default', 'techoven-aew' ),
					'center center' => __( 'Center', 'techoven-aew' ),
					'center top'    => __( 'Top', 'techoven-aew' ),
					'center bottom' => __( 'Bottom', 'techoven-aew' ),
					'left center'   => __( 'Left', 'techoven-aew' ),
					'right center'  => __( 'Right', 'techoven-aew' ),
				),
				'selectors' => array( $sel => 'object-position: {{VALUE}};' ),
			)
		);
		$this->toaew_kit_dims( $p . 'radius', __( 'Corner Radius', 'techoven-aew' ), $sel, 'border-radius', array( 'px', '%' ) );
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => $p . 'border',
				'selector' => $sel,
			)
		);

		$this->start_controls_tabs( $p . 'tabs' );
		$this->start_controls_tab( $p . 'tab_n', array( 'label' => __( 'Normal', 'techoven-aew' ) ) );
		$this->add_group_control(
			\Elementor\Group_Control_Css_Filter::get_type(),
			array(
				'name'     => $p . 'filter',
				'selector' => $sel,
			)
		);
		$this->toaew_kit_slider( $p . 'opacity', __( 'Opacity', 'techoven-aew' ), array( $sel => 'opacity: {{SIZE}};' ), array( 'px' => array( 0, 1, 0.05 ) ) );
		$this->end_controls_tab();
		$this->start_controls_tab( $p . 'tab_h', array( 'label' => __( 'Hover', 'techoven-aew' ) ) );
		$this->add_group_control(
			\Elementor\Group_Control_Css_Filter::get_type(),
			array(
				'name'     => $p . 'filter_h',
				'selector' => $hover,
			)
		);
		$this->toaew_kit_slider( $p . 'opacity_h', __( 'Opacity', 'techoven-aew' ), array( $hover => 'opacity: {{SIZE}};' ), array( 'px' => array( 0, 1, 0.05 ) ) );
		$this->toaew_kit_slider( $p . 'zoom', __( 'Zoom', 'techoven-aew' ), array( $hover => 'transform: scale({{SIZE}});' ), array( 'px' => array( 0.8, 1.5, 0.01 ) ) );
		$this->toaew_kit_slider(
			$p . 'speed',
			__( 'Hover Speed (ms)', 'techoven-aew' ),
			array( $sel => 'transition-property: transform, filter, opacity; transition-duration: {{SIZE}}ms; transition-timing-function: ease;' ),
			array( 'px' => array( 0, 3000, 50 ) )
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
	}

	/**
	 * Icon: size, colours, background, padding, radius, rotation.
	 *
	 * @param string $p    ID prefix.
	 * @param array  $part Part.
	 * @return void
	 */
	protected function toaew_kit_icon( $p, array $part ) {
		$sel   = $this->toaew_kit_sel( $part['selector'] );
		$hover = $this->toaew_kit_hover( $part );
		$svg   = $this->toaew_kit_sel( $part['selector'], ' svg' ) . ', ' . $this->toaew_kit_sel( $part['selector'], ' img' );

		$this->toaew_kit_slider(
			$p . 'size',
			__( 'Size', 'techoven-aew' ),
			array(
				$sel => 'font-size: {{SIZE}}{{UNIT}};',
				$svg => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
			),
			array(
				'px' => array( 6, 200 ),
				'em' => array( 0.3, 10, 0.1 ),
			),
			true
		);
		$this->toaew_kit_slider( $p . 'box', __( 'Box Size', 'techoven-aew' ), array( $sel => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; display: inline-flex; align-items: center; justify-content: center;' ), array( 'px' => array( 10, 300 ) ), true );
		$this->toaew_kit_dims( $p . 'radius', __( 'Corner Radius', 'techoven-aew' ), $sel, 'border-radius', array( 'px', '%' ) );
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => $p . 'border',
				'selector' => $sel,
			)
		);

		$this->start_controls_tabs( $p . 'tabs' );
		$this->start_controls_tab( $p . 'tab_n', array( 'label' => __( 'Normal', 'techoven-aew' ) ) );
		$this->toaew_kit_color( $p . 'color', __( 'Colour', 'techoven-aew' ), $sel );
		$this->toaew_kit_color( $p . 'bg', __( 'Background', 'techoven-aew' ), $sel, 'background-color' );
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $p . 'shadow',
				'selector' => $sel,
			)
		);
		$this->toaew_kit_slider( $p . 'rotate', __( 'Rotate', 'techoven-aew' ), array( $sel => 'transform: rotate({{SIZE}}deg);' ), array( 'px' => array( -180, 180 ) ) );
		$this->end_controls_tab();
		$this->start_controls_tab( $p . 'tab_h', array( 'label' => __( 'Hover', 'techoven-aew' ) ) );
		$this->toaew_kit_color( $p . 'color_h', __( 'Colour', 'techoven-aew' ), $hover );
		$this->toaew_kit_color( $p . 'bg_h', __( 'Background', 'techoven-aew' ), $hover, 'background-color' );
		$this->toaew_kit_color( $p . 'bc_h', __( 'Border Colour', 'techoven-aew' ), $hover, 'border-color' );
		$this->toaew_kit_motion( $p, $sel, $hover );
		$this->end_controls_tab();
		$this->end_controls_tabs();
	}

	/**
	 * Button: typography, padding, radius, border; normal / hover colours.
	 *
	 * @param string $p    ID prefix.
	 * @param array  $part Part.
	 * @return void
	 */
	protected function toaew_kit_button( $p, array $part ) {
		$sel   = $this->toaew_kit_sel( $part['selector'] );
		$hover = $this->toaew_kit_hover( $part );

		if ( ! isset( $part['typo'] ) || false !== $part['typo'] ) {
			$this->add_group_control(
				\Elementor\Group_Control_Typography::get_type(),
				array(
					'name'     => $p . 'typo',
					'selector' => $sel,
				)
			);
		}
		$this->toaew_kit_dims( $p . 'pad', __( 'Padding', 'techoven-aew' ), $sel, 'padding', array( 'px', 'em' ) );
		$this->toaew_kit_slider( $p . 'minh', __( 'Min Height', 'techoven-aew' ), array( $sel => 'min-height: {{SIZE}}{{UNIT}};' ), array( 'px' => array( 0, 120 ) ), true );
		$this->toaew_kit_dims( $p . 'radius', __( 'Corner Radius', 'techoven-aew' ), $sel, 'border-radius', array( 'px', '%', 'em' ) );
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => $p . 'border',
				'selector' => $sel,
			)
		);

		$this->start_controls_tabs( $p . 'tabs' );
		$this->start_controls_tab( $p . 'tab_n', array( 'label' => __( 'Normal', 'techoven-aew' ) ) );
		$this->toaew_kit_color( $p . 'color', __( 'Text Colour', 'techoven-aew' ), $sel );
		$this->toaew_kit_color( $p . 'bg', __( 'Background', 'techoven-aew' ), $sel, 'background-color' );
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $p . 'shadow',
				'selector' => $sel,
			)
		);
		$this->end_controls_tab();
		$this->start_controls_tab( $p . 'tab_h', array( 'label' => __( 'Hover', 'techoven-aew' ) ) );
		$this->toaew_kit_color( $p . 'color_h', __( 'Text Colour', 'techoven-aew' ), $hover );
		$this->toaew_kit_color( $p . 'bg_h', __( 'Background', 'techoven-aew' ), $hover, 'background-color' );
		$this->toaew_kit_color( $p . 'bc_h', __( 'Border Colour', 'techoven-aew' ), $hover, 'border-color' );
		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $p . 'shadow_h',
				'selector' => $hover,
			)
		);
		$this->toaew_kit_motion( $p, $sel, $hover );
		$this->end_controls_tab();
		if ( ! empty( $part['active'] ) ) {
			$active = $this->toaew_kit_sel( $part['active'] );
			$this->start_controls_tab( $p . 'tab_a', array( 'label' => __( 'Active', 'techoven-aew' ) ) );
			$this->toaew_kit_color( $p . 'color_a', __( 'Text Colour', 'techoven-aew' ), $active );
			$this->toaew_kit_color( $p . 'bg_a', __( 'Background', 'techoven-aew' ), $active, 'background-color' );
			$this->toaew_kit_color( $p . 'bc_a', __( 'Border Colour', 'techoven-aew' ), $active, 'border-color' );
			$this->end_controls_tab();
		}
		$this->end_controls_tabs();
	}
}
