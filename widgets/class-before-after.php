<?php
/**
 * Widget: TOS Before & After Slider
 *
 * Two stacked images with a draggable divider (pointer, touch and keyboard:
 * role="slider" with arrow / Page / Home / End keys). Horizontal or
 * vertical split, optional hover-follow mode and intro reveal.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Before / After widget.
 */
class TOAEW_Widget_Before_After extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'before-after';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-before-after';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Before & After Slider', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-before-after';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'before', 'after', 'compare', 'comparison', 'slider', 'image', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_images',
			array(
				'label' => esc_html__( 'Images', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'before_image',
			array(
				'label'   => esc_html__( 'Before Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'before_label',
			array(
				'label'   => esc_html__( 'Before Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Before', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'after_image',
			array(
				'label'     => esc_html__( 'After Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic'   => array( 'active' => true ),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'after_label',
			array(
				'label'   => esc_html__( 'After Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'After', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'     => esc_html__( 'Image Size', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'large',
				'options'   => array(
					'medium_large' => esc_html__( 'Medium large', 'techoven-aew' ),
					'large'        => esc_html__( 'Large', 'techoven-aew' ),
					'full'         => esc_html__( 'Full', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_behaviour',
			array(
				'label' => esc_html__( 'Behaviour', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'orientation',
			array(
				'label'   => esc_html__( 'Orientation', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array(
					'horizontal' => esc_html__( 'Horizontal (left / right)', 'techoven-aew' ),
					'vertical'   => esc_html__( 'Vertical (top / bottom)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'start',
			array(
				'label'   => esc_html__( 'Starting Position (%)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'default' => array( 'size' => 50 ),
			)
		);

		$this->add_control(
			'move_on_hover',
			array(
				'label'        => esc_html__( 'Follow Mouse On Hover', 'techoven-aew' ),
				'description'  => esc_html__( 'Divider follows the pointer without dragging (desktop).', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'        => esc_html__( 'Intro Hint Animation', 'techoven-aew' ),
				'description'  => esc_html__( 'Nudges the divider once when it scrolls into view.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_labels',
			array(
				'label'   => esc_html__( 'Labels', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'always',
				'options' => array(
					'always' => esc_html__( 'Always visible', 'techoven-aew' ),
					'hover'  => esc_html__( 'On hover', 'techoven-aew' ),
					'none'   => esc_html__( 'Hidden', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'slider_label',
			array(
				'label'       => esc_html__( 'Slider Label (screen readers)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Drag to compare before and after', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Frame', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'aspect',
			array(
				'label'   => esc_html__( 'Aspect Ratio', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '16 / 9',
				'options' => array(
					'auto'   => esc_html__( 'Image ratio', 'techoven-aew' ),
					'16 / 9' => '16:9',
					'4 / 3'  => '4:3',
					'3 / 2'  => '3:2',
					'1 / 1'  => '1:1',
					'4 / 5'  => '4:5',
					'21 / 9' => '21:9',
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-ba' => 'aspect-ratio: {{VALUE}};',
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
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ba' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'frame_shadow',
				'selector' => '{{WRAPPER}} .toaew-ba',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_handle',
			array(
				'label' => esc_html__( 'Divider & Handle', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'line_color', esc_html__( 'Line Color', 'techoven-aew' ), '--toaew-ba-line', '{{WRAPPER}} .toaew-ba', '#ffffff' );

		$this->add_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Line Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ba' => '--toaew-ba-line-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'handle_style',
			array(
				'label'   => esc_html__( 'Handle Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'circle',
				'options' => array(
					'circle' => esc_html__( 'Circle with arrows', 'techoven-aew' ),
					'pill'   => esc_html__( 'Pill', 'techoven-aew' ),
					'line'   => esc_html__( 'Line only', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'handle_size',
			array(
				'label'      => esc_html__( 'Handle Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 24, 'max' => 96 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 48 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ba' => '--toaew-ba-handle: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_color( 'handle_bg', esc_html__( 'Handle Background', 'techoven-aew' ), '--toaew-ba-handle-bg', '{{WRAPPER}} .toaew-ba', '#ffffff' );
		$this->toaew_color( 'handle_color', esc_html__( 'Handle Arrows', 'techoven-aew' ), '--toaew-ba-handle-color', '{{WRAPPER}} .toaew-ba', '#111827' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_labels',
			array(
				'label'     => esc_html__( 'Labels', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_labels!' => 'none' ),
			)
		);

		$this->toaew_color( 'label_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-ba-label-bg', '{{WRAPPER}} .toaew-ba', 'rgba(17,24,39,0.6)' );
		$this->toaew_color( 'label_color', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-ba-label-color', '{{WRAPPER}} .toaew-ba', '#ffffff' );
		$this->toaew_typography( 'label_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-ba__label' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'frame' => array( 'type' => 'box', 'label' => esc_html__( 'Slider', 'techoven-aew' ), 'selector' => '.toaew-ba' ),
				'img' => array( 'type' => 'image', 'label' => esc_html__( 'Images', 'techoven-aew' ), 'selector' => '.toaew-ba__img', 'size' => false ),
				'label' => array( 'type' => 'text', 'label' => esc_html__( 'Labels', 'techoven-aew' ), 'selector' => '.toaew-ba__label', 'typo' => false, 'box' => true ),
				'knob' => array( 'type' => 'icon', 'label' => esc_html__( 'Handle', 'techoven-aew' ), 'selector' => '.toaew-ba__knob' ),
			)
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings    = $this->get_settings_for_display();
		$size        = toaew_css_choice( $settings['image_size'] ?? 'large', array( 'medium_large', 'large', 'full' ), 'large' );
		$orientation = toaew_css_choice( $settings['orientation'] ?? 'horizontal', array( 'horizontal', 'vertical' ), 'horizontal' );
		$labels      = toaew_css_choice( $settings['show_labels'] ?? 'always', array( 'always', 'hover', 'none' ), 'always' );
		$handle      = toaew_css_choice( $settings['handle_style'] ?? 'circle', array( 'circle', 'pill', 'line' ), 'circle' );
		$start       = max( 0, min( 100, $this->toaew_size( $settings['start'] ?? null, 50 ) ) );
		$before_alt  = ! empty( $settings['before_image']['alt'] ) ? $settings['before_image']['alt'] : ( $settings['before_label'] ?? '' );
		$after_alt   = ! empty( $settings['after_image']['alt'] ) ? $settings['after_image']['alt'] : ( $settings['after_label'] ?? '' );
		$before      = $this->toaew_image_html( $settings['before_image'] ?? array(), $size, array( 'class' => 'toaew-ba__img', 'alt' => $before_alt, 'draggable' => 'false' ) );
		$after       = $this->toaew_image_html( $settings['after_image'] ?? array(), $size, array( 'class' => 'toaew-ba__img', 'alt' => $after_alt, 'draggable' => 'false' ) );

		if ( '' === $before || '' === $after ) {
			return;
		}

		$classes = 'toaew-ba toaew-ba--' . $orientation . ' toaew-ba--labels-' . $labels . ' toaew-ba--handle-' . $handle;
		?>
		<div
			class="<?php echo esc_attr( $classes ); ?>"
			style="<?php echo esc_attr( '--toaew-ba-pos:' . $start . '%' ); ?>"
			data-start="<?php echo esc_attr( (string) $start ); ?>"
			data-hover="<?php echo 'yes' === ( $settings['move_on_hover'] ?? '' ) ? '1' : '0'; ?>"
			data-intro="<?php echo 'yes' === ( $settings['intro'] ?? 'yes' ) ? '1' : '0'; ?>"
		>
			<div class="toaew-ba__layer toaew-ba__layer--after">
				<?php echo $after; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?>
				<?php if ( 'none' !== $labels && ! empty( $settings['after_label'] ) ) : ?>
					<span class="toaew-ba__label toaew-ba__label--after" aria-hidden="true"><?php echo esc_html( $settings['after_label'] ); ?></span>
				<?php endif; ?>
			</div>
			<div class="toaew-ba__layer toaew-ba__layer--before">
				<?php echo $before; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?>
				<?php if ( 'none' !== $labels && ! empty( $settings['before_label'] ) ) : ?>
					<span class="toaew-ba__label toaew-ba__label--before" aria-hidden="true"><?php echo esc_html( $settings['before_label'] ); ?></span>
				<?php endif; ?>
			</div>
			<div
				class="toaew-ba__handle"
				role="slider"
				tabindex="0"
				aria-label="<?php echo esc_attr( $settings['slider_label'] ?? '' ); ?>"
				aria-orientation="<?php echo esc_attr( $orientation ); ?>"
				aria-valuemin="0"
				aria-valuemax="100"
				aria-valuenow="<?php echo esc_attr( (string) round( $start ) ); ?>"
				aria-valuetext="<?php echo esc_attr( round( $start ) . '%' ); ?>"
			>
				<span class="toaew-ba__knob" aria-hidden="true">
					<svg viewBox="0 0 24 24" focusable="false"><path d="M9 6l-5 6 5 6M15 6l5 6-5 6"/></svg>
				</span>
			</div>
		</div>
		<?php
	}
}
