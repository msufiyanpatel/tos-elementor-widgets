<?php
/**
 * Widget: TOS Gradient Background
 *
 * Lightweight animated background (flowing gradient, mesh blobs or aurora
 * bands, optional film grain) — pure CSS animation, paused off-screen and
 * for reduced-motion users. Use it as a standalone hero block with its own
 * heading/text/button, or switch on "Fill Parent Container" to make it the
 * background layer of the container it sits in.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Animated Gradient widget.
 */
class TOAEW_Widget_Animated_Gradient extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'animated-gradient';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-animated-gradient';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Gradient Background', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-background';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'gradient', 'mesh', 'aurora', 'background', 'hero', 'animated', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_effect',
			array(
				'label' => esc_html__( 'Effect', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'mode',
			array(
				'label'   => esc_html__( 'Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'mesh',
				'options' => array(
					'mesh'     => esc_html__( 'Mesh blobs', 'techoven-aew' ),
					'gradient' => esc_html__( 'Flowing gradient', 'techoven-aew' ),
					'aurora'   => esc_html__( 'Aurora bands', 'techoven-aew' ),
				),
			)
		);

		$colors = new \Elementor\Repeater();

		$colors->add_control(
			'color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#6366f1',
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-agrad-c: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'colors',
			array(
				'label'       => esc_html__( 'Colors', 'techoven-aew' ),
				'description' => esc_html__( '2–6 colors work best.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $colors->get_controls(),
				'title_field' => '<span style="display:inline-block;width:12px;height:12px;border-radius:3px;background:{{ color }}"></span> {{ color }}',
				'default'     => array(
					array( 'color' => '#6366F1' ),
					array( 'color' => '#EC4899' ),
					array( 'color' => '#06B6D4' ),
					array( 'color' => '#F59E0B' ),
				),
				'max_items'   => 6,
			)
		);

		$this->toaew_color( 'base_color', esc_html__( 'Base Background', 'techoven-aew' ), '--toaew-agrad-base', '{{WRAPPER}} .toaew-agrad', '#0f0a1e' );

		$this->add_control(
			'speed',
			array(
				'label'     => esc_html__( 'Animation Speed (seconds per cycle)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 4, 'max' => 60 ) ),
				'default'   => array( 'size' => 18 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-agrad' => '--toaew-agrad-speed: {{SIZE}}s;',
				),
			)
		);

		$this->add_control(
			'blur',
			array(
				'label'      => esc_html__( 'Blur', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 80 ),
				'condition'  => array( 'mode!' => 'gradient' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-agrad' => '--toaew-agrad-blur: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'intensity',
			array(
				'label'     => esc_html__( 'Intensity', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.1, 'max' => 1, 'step' => 0.05 ) ),
				'default'   => array( 'size' => 0.85 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-agrad' => '--toaew-agrad-opacity: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'grain',
			array(
				'label'        => esc_html__( 'Film Grain', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'fill_parent',
			array(
				'label'        => esc_html__( 'Fill Parent Container', 'techoven-aew' ),
				'description'  => esc_html__( 'Turns the widget into the background of the container it sits in; the container\'s other widgets appear on top. Content below is ignored in this mode.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'toaew-agrad-fill-',
				'separator'    => 'before',
			)
		);

		$this->add_responsive_control(
			'height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array( 'min' => 120, 'max' => 1200 ),
					'vh' => array( 'min' => 10, 'max' => 100 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 520 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 440 ),
				'condition'      => array( 'fill_parent!' => 'yes' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-agrad' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content',
			array(
				'label'     => esc_html__( 'Content', 'techoven-aew' ),
				'condition' => array( 'fill_parent!' => 'yes' ),
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Introducing', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'techoven-aew' ),
				'description' => esc_html__( 'Wrap words in {curly braces} to highlight them.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'Build something {beautiful}', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'An animated backdrop that stays light on performance and respects reduced-motion settings.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Get started', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'button_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'button_text!' => '' ),
			)
		);

		$this->add_responsive_control(
			'content_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'center',
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors_dictionary' => array(
					'left'   => 'text-align: left; align-items: flex-start;',
					'center' => 'text-align: center; align-items: center;',
					'right'  => 'text-align: right; align-items: flex-end;',
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-agrad__content' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_content',
			array(
				'label'     => esc_html__( 'Content', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'fill_parent!' => 'yes' ),
			)
		);

		$this->toaew_color( 'text_color', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-agrad-text', '{{WRAPPER}} .toaew-agrad', '#ffffff', array( '{{WRAPPER}} .toaew-agrad__heading' => 'color: {{VALUE}};' ) );
		$this->add_control(
			'highlight_color',
			array(
				'label'     => esc_html__( 'Highlight Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#f9a8d4',
				'selectors' => array(
					'{{WRAPPER}} .toaew-agrad__hl' => 'color: {{VALUE}};',
				),
			)
		);
		$this->toaew_typography( 'eyebrow_typography', esc_html__( 'Eyebrow Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-agrad__eyebrow' );
		$this->toaew_typography( 'heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-agrad__heading' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-agrad__text' );
		$this->toaew_color( 'button_bg', esc_html__( 'Button Background', 'techoven-aew' ), '--toaew-agrad-btn-bg', '{{WRAPPER}} .toaew-agrad', '#ffffff' );
		$this->toaew_color( 'button_color', esc_html__( 'Button Text', 'techoven-aew' ), '--toaew-agrad-btn-color', '{{WRAPPER}} .toaew-agrad', '#111827' );

		$this->add_responsive_control(
			'content_width',
			array(
				'label'      => esc_html__( 'Content Max Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 240, 'max' => 1200 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 720 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-agrad__content' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-agrad' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'content' => array( 'type' => 'box', 'label' => esc_html__( 'Content', 'techoven-aew' ), 'selector' => '.toaew-agrad__content', 'width' => true ),
				'eyebrow' => array( 'type' => 'text', 'label' => esc_html__( 'Eyebrow', 'techoven-aew' ), 'selector' => '.toaew-agrad__eyebrow', 'typo' => false, 'align' => true, 'box' => true ),
				'heading' => array( 'type' => 'text', 'label' => esc_html__( 'Heading', 'techoven-aew' ), 'selector' => '.toaew-agrad__heading', 'typo' => false, 'align' => true ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-agrad__text', 'typo' => false, 'align' => true ),
			)
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$colors   = ! empty( $settings['colors'] ) && is_array( $settings['colors'] ) ? array_slice( $settings['colors'], 0, 6 ) : array();
		$mode     = toaew_css_choice( $settings['mode'] ?? 'mesh', array( 'mesh', 'gradient', 'aurora' ), 'mesh' );
		$fill     = 'yes' === ( $settings['fill_parent'] ?? '' );
		$resolved = array();

		foreach ( $colors as $row ) {
			$color = toaew_resolve_color( $row, 'color' );
			if ( '' !== $color ) {
				$resolved[] = $color;
			}
		}

		if ( count( $resolved ) < 2 ) {
			$resolved = array( '#6366F1', '#EC4899', '#06B6D4' );
		}

		$gradient = 'linear-gradient(120deg,' . implode( ',', $resolved ) . ',' . $resolved[0] . ')';
		$tag      = toaew_heading_tag( $settings['heading_tag'] ?? 'h2', 'h2' );
		?>
		<div class="toaew-agrad toaew-agrad--<?php echo esc_attr( $mode ); ?><?php echo $fill ? ' toaew-agrad--fill' : ''; ?>" style="<?php echo esc_attr( '--toaew-agrad-gradient:' . $gradient ); ?>">
			<div class="toaew-agrad__bg" aria-hidden="true">
				<?php if ( 'gradient' !== $mode ) : ?>
					<?php foreach ( $colors as $index => $row ) : ?>
						<span class="toaew-agrad__blob elementor-repeater-item-<?php echo esc_attr( sanitize_html_class( $row['_id'] ?? (string) $index ) ); ?>" style="<?php echo esc_attr( '--i:' . (int) $index ); ?>"></span>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<?php if ( 'yes' === ( $settings['grain'] ?? 'yes' ) ) : ?>
				<div class="toaew-agrad__grain" aria-hidden="true"></div>
			<?php endif; ?>

			<?php if ( ! $fill ) : ?>
				<div class="toaew-agrad__content">
					<?php if ( ! empty( $settings['eyebrow'] ) ) : ?>
						<span class="toaew-agrad__eyebrow"><?php echo esc_html( $settings['eyebrow'] ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $settings['heading'] ) ) : ?>
						<<?php echo esc_attr( $tag ); ?> class="toaew-agrad__heading"><?php echo toaew_highlight_text( $settings['heading'], 'toaew-agrad__hl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_highlight_text(). ?></<?php echo esc_attr( $tag ); ?>>
					<?php endif; ?>
					<?php if ( ! empty( $settings['text'] ) ) : ?>
						<p class="toaew-agrad__text"><?php echo esc_html( $settings['text'] ); ?></p>
					<?php endif; ?>
					<?php $this->toaew_render_button( 'agrad_btn', $settings['button_text'] ?? '', $settings['button_link'] ?? array(), 'toaew-agrad__btn' ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
