<?php
/**
 * Widget: TOS Button Pro
 *
 * One button widget, 20 distinctive styles: text roll, scramble, typewriter,
 * text + icon shift, directional fill, liquid fill, gooey blob, stagger
 * bars, pixel dissolve, morphing pill, border beam, spotlight glow, shimmer,
 * neon aurora, liquid glass, 3D press, tilt, confetti burst, hold to confirm
 * and elastic. All share the same content, colour and typography controls;
 * hover-only effects play on tap on touch screens; continuous animations
 * stop for reduced-motion visitors.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Button Pro widget.
 */
class TOAEW_Widget_Button_Pro extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'button-pro';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-button-pro';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Button Pro', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-button';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'button', 'cta', 'hover', 'animated', 'link', 'glow', 'confetti', 'glass', 'beam', 'tos' );
	}

	/**
	 * Style list.
	 *
	 * @return array<string, string>
	 */
	public static function toaew_styles() {
		return array(
			'roll'        => esc_html__( 'Text roll (letters ripple)', 'techoven-aew' ),
			'scramble'    => esc_html__( 'Character scramble', 'techoven-aew' ),
			'typewriter'  => esc_html__( 'Typewriter (retypes a second label)', 'techoven-aew' ),
			'shift'       => esc_html__( 'Text + icon shift', 'techoven-aew' ),
			'directional' => esc_html__( 'Directional fill (follows the cursor\'s side)', 'techoven-aew' ),
			'liquid'      => esc_html__( 'Liquid fill (rising wave)', 'techoven-aew' ),
			'gooey'       => esc_html__( 'Gooey blob', 'techoven-aew' ),
			'bars'        => esc_html__( 'Stagger bars', 'techoven-aew' ),
			'pixel'       => esc_html__( 'Pixel dissolve', 'techoven-aew' ),
			'morph'       => esc_html__( 'Morphing pill (icon expands to label)', 'techoven-aew' ),
			'beam'        => esc_html__( 'Border beam', 'techoven-aew' ),
			'spotlight'   => esc_html__( 'Spotlight glow (follows the cursor)', 'techoven-aew' ),
			'shimmer'     => esc_html__( 'Shimmer sweep', 'techoven-aew' ),
			'aurora'      => esc_html__( 'Neon aurora glow', 'techoven-aew' ),
			'glass'       => esc_html__( 'Liquid glass', 'techoven-aew' ),
			'press'       => esc_html__( '3D press (neubrutalist)', 'techoven-aew' ),
			'tilt'        => esc_html__( '3D tilt with glare', 'techoven-aew' ),
			'confetti'    => esc_html__( 'Confetti burst on click', 'techoven-aew' ),
			'hold'        => esc_html__( 'Hold to confirm', 'techoven-aew' ),
			'elastic'     => esc_html__( 'Elastic (jelly bounce)', 'techoven-aew' ),
		);
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_button();
		$this->toaew_content_effect();
		$this->toaew_content_mobile();
		$this->toaew_style_button();
		$this->toaew_style_effect();
	}

	/**
	 * Button content.
	 *
	 * @return void
	 */
	private function toaew_content_button() {
		$this->start_controls_section( 'section_button', array( 'label' => esc_html__( 'Button', 'techoven-aew' ) ) );

		$this->add_control(
			'style',
			array(
				'label'   => esc_html__( 'Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'roll',
				'options' => self::toaew_styles(),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Get started', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'hover_text',
			array(
				'label'       => esc_html__( 'Second Label', 'techoven-aew' ),
				'description' => esc_html__( 'Typed on hover (Typewriter), rolled in (Text roll), or shown when done (Hold to confirm). Empty = same text.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'style' => array( 'roll', 'typewriter', 'hold' ) ),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'default'     => array( 'url' => '#' ),
				'dynamic'     => array( 'active' => true ),
				'placeholder' => 'https://',
			)
		);

		$this->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'description' => esc_html__( 'Text + icon shift and Morphing pill use an arrow when this is empty.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'   => esc_html__( 'Icon Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'after',
				'options' => array(
					'before' => array(
						'title' => esc_html__( 'Before', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'after'  => array(
						'title' => esc_html__( 'After', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'toggle'  => false,
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-right',
					),
					'stretch'    => array(
						'title' => esc_html__( 'Full width', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'selectors_dictionary' => array(
					'flex-start' => 'justify-content: flex-start; --toaew-bp-w: auto;',
					'center'     => 'justify-content: center; --toaew-bp-w: auto;',
					'flex-end'   => 'justify-content: flex-end; --toaew-bp-w: auto;',
					'stretch'    => 'justify-content: stretch; --toaew-bp-w: 100%;',
				),
				'selectors'            => array( '{{WRAPPER}} .toaew-bp-wrap' => '{{VALUE}}' ),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Accessible Label (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'For screen readers, when the visible text is not descriptive enough.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Effect options.
	 *
	 * @return void
	 */
	private function toaew_content_effect() {
		$this->start_controls_section( 'section_effect', array( 'label' => esc_html__( 'Effect Options', 'techoven-aew' ) ) );

		$this->add_control(
			'speed',
			array(
				'label'       => esc_html__( 'Speed', 'techoven-aew' ),
				'description' => esc_html__( '1 = default, 2 = twice as slow.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0.3, 'max' => 3, 'step' => 0.1 ) ),
				'default'     => array( 'size' => 1 ),
				'selectors'   => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-speed: {{SIZE}};' ),
			)
		);

		$this->add_control(
			'shimmer_mode',
			array(
				'label'     => esc_html__( 'Shimmer Plays', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'loop',
				'options'   => array(
					'loop'  => esc_html__( 'Every few seconds', 'techoven-aew' ),
					'hover' => esc_html__( 'On hover only', 'techoven-aew' ),
				),
				'condition' => array( 'style' => 'shimmer' ),
			)
		);

		$this->add_control(
			'bars_count',
			array(
				'label'     => esc_html__( 'Bars', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 5,
				'min'       => 2,
				'max'       => 10,
				'condition' => array( 'style' => 'bars' ),
			)
		);

		$this->add_control(
			'hold_ms',
			array(
				'label'     => esc_html__( 'Hold Time (seconds)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1.2,
				'min'       => 0.4,
				'max'       => 5,
				'step'      => 0.1,
				'condition' => array( 'style' => 'hold' ),
			)
		);

		$this->add_control(
			'hold_hint',
			array(
				'label'     => esc_html__( 'Hold Instruction (screen readers)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Press and hold to confirm', 'techoven-aew' ),
				'condition' => array( 'style' => 'hold' ),
			)
		);

		$this->add_control(
			'confetti_shape',
			array(
				'label'     => esc_html__( 'Confetti', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'mixed',
				'options'   => array(
					'mixed'   => esc_html__( 'Mixed paper', 'techoven-aew' ),
					'circles' => esc_html__( 'Dots', 'techoven-aew' ),
					'stars'   => esc_html__( 'Stars', 'techoven-aew' ),
					'sparks'  => esc_html__( 'Sparks', 'techoven-aew' ),
				),
				'condition' => array( 'style' => 'confetti' ),
			)
		);

		$this->add_control(
			'confetti_count',
			array(
				'label'     => esc_html__( 'Amount', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 28,
				'min'       => 6,
				'max'       => 80,
				'condition' => array( 'style' => 'confetti' ),
			)
		);

		$this->add_control(
			'confetti_delay',
			array(
				'label'       => esc_html__( 'Wait Before Opening Link (ms)', 'techoven-aew' ),
				'description' => esc_html__( 'Lets the burst play before the page changes. Links opening in a new tab are never delayed.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 450,
				'min'         => 0,
				'max'         => 1500,
				'condition'   => array( 'style' => 'confetti' ),
			)
		);

		$this->add_control(
			'tilt_amount',
			array(
				'label'     => esc_html__( 'Tilt Amount (degrees)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 14,
				'min'       => 2,
				'max'       => 30,
				'condition' => array( 'style' => array( 'tilt', 'glass' ) ),
			)
		);

		$this->add_control(
			'scramble_chars',
			array(
				'label'     => esc_html__( 'Scramble Characters', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '!<>-_\\/[]{}=+*^?#',
				'condition' => array( 'style' => 'scramble' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Mobile.
	 *
	 * @return void
	 */
	private function toaew_content_mobile() {
		$this->start_controls_section( 'section_mobile', array( 'label' => esc_html__( 'Tablet & Mobile', 'techoven-aew' ) ) );

		$this->add_control(
			'mobile_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Touch screens have no hover: hover effects play briefly when the button is tapped, and cursor-following effects (spotlight, tilt, glass, gooey) settle in the centre.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'mobile_loops',
			array(
				'label'        => esc_html__( 'Keep Looping Animations On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Border beam, shimmer and aurora. Off saves battery.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'morph_mobile',
			array(
				'label'        => esc_html__( 'Morphing Pill: Show Label On Mobile', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'style' => 'morph' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Button style.
	 *
	 * @return void
	 */
	private function toaew_style_button() {
		$this->start_controls_section(
			'section_style_button',
			array(
				'label' => esc_html__( 'Button', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-bp', array( 'weight' => '600', 'size' => 16, 'size_mobile' => 15 ) );

		$this->start_controls_tabs( 'tabs_colors' );
		$this->start_controls_tab( 'tab_normal', array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) ) );
		$this->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'selectors' => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-bg: {{VALUE}};' ),
			)
		);
		$this->toaew_color( 'text_color', esc_html__( 'Text', 'techoven-aew' ), '--toaew-bp-text', '{{WRAPPER}} .toaew-bp', '#FFFFFF' );
		$this->toaew_color( 'border_color', esc_html__( 'Border', 'techoven-aew' ), '--toaew-bp-border', '{{WRAPPER}} .toaew-bp', '' );
		$this->end_controls_tab();
		$this->start_controls_tab( 'tab_hover', array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) ) );
		$this->add_control(
			'bg_hover',
			array(
				'label'       => esc_html__( 'Fill / Background', 'techoven-aew' ),
				'description' => esc_html__( 'The colour that fills in for fill styles.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'global'      => array( 'default' => 'globals/colors?id=accent' ),
				'selectors'   => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-bg-h: {{VALUE}};' ),
			)
		);
		$this->toaew_color( 'text_hover', esc_html__( 'Text', 'techoven-aew' ), '--toaew-bp-text-h', '{{WRAPPER}} .toaew-bp', '#FFFFFF' );
		$this->toaew_color( 'border_hover', esc_html__( 'Border', 'techoven-aew' ), '--toaew-bp-border-h', '{{WRAPPER}} .toaew-bp', '' );
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'default'    => array(
					'top'      => 16,
					'right'    => 30,
					'bottom'   => 16,
					'left'     => 30,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'separator'  => 'before',
				'selectors'  => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-py: {{TOP}}{{UNIT}}; --toaew-bp-px: {{RIGHT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 999 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 6 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-bw: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'em', 'size' => 1 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-icon: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'shadow',
				'selector' => '{{WRAPPER}} .toaew-bp',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Effect colours.
	 *
	 * @return void
	 */
	private function toaew_style_effect() {
		$this->start_controls_section(
			'section_style_effect',
			array(
				'label' => esc_html__( 'Effect Colors', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'accent',
			array(
				'label'       => esc_html__( 'Glow / Beam / Confetti Color 1', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'global'      => array( 'default' => 'globals/colors?id=accent' ),
				'selectors'   => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-accent: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'accent2',
			array(
				'label'     => esc_html__( 'Color 2', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=secondary' ),
				'selectors' => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-accent2: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'accent3',
			array(
				'label'     => esc_html__( 'Color 3', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#F5B841',
				'selectors' => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-accent3: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'depth',
			array(
				'label'      => esc_html__( '3D Press Depth', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 2, 'max' => 14 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 6 ),
				'condition'  => array( 'style' => 'press' ),
				'selectors'  => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-depth: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'press_shadow',
			array(
				'label'     => esc_html__( '3D Press Shadow Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'condition' => array( 'style' => 'press' ),
				'selectors' => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-press: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'glass_tint',
			array(
				'label'     => esc_html__( 'Glass Tint', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.16)',
				'condition' => array( 'style' => 'glass' ),
				'selectors' => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-glass: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'glow_size',
			array(
				'label'      => esc_html__( 'Glow Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 4, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 22 ),
				'condition'  => array( 'style' => array( 'aurora', 'spotlight', 'beam' ) ),
				'selectors'  => array( '{{WRAPPER}} .toaew-bp' => '--toaew-bp-glow: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default arrow icon.
	 *
	 * @return string
	 */
	private function toaew_arrow() {
		return '<svg class="toaew-bp__arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$text  = trim( (string) ( $s['text'] ?? '' ) );
		$style = toaew_css_choice( $s['style'] ?? 'roll', array_keys( self::toaew_styles() ), 'roll' );

		if ( '' === $text && 'morph' !== $style ) {
			return;
		}

		$second = trim( (string) ( $s['hover_text'] ?? '' ) );
		$second = '' === $second ? $text : $second;

		// Icon markup.
		$icon = '';
		if ( ! empty( $s['icon']['value'] ) ) {
			ob_start();
			\Elementor\Icons_Manager::render_icon( $s['icon'], array( 'aria-hidden' => 'true' ) );
			$icon = (string) ob_get_clean();
		} elseif ( in_array( $style, array( 'shift', 'morph' ), true ) ) {
			$icon = $this->toaew_arrow();
		}
		$icon_pos = 'before' === ( $s['icon_position'] ?? 'after' ) ? 'before' : 'after';

		$config = array(
			'style'   => $style,
			'second'  => $second,
			'hold'    => max( 0.4, min( 5, (float) ( $s['hold_ms'] ?? 1.2 ) ) ) * 1000,
			'shape'   => toaew_css_choice( $s['confetti_shape'] ?? 'mixed', array( 'mixed', 'circles', 'stars', 'sparks' ), 'mixed' ),
			'count'   => max( 6, min( 80, (int) ( $s['confetti_count'] ?? 28 ) ) ),
			'delay'   => max( 0, min( 1500, (int) ( $s['confetti_delay'] ?? 450 ) ) ),
			'tilt'    => max( 2, min( 30, (float) ( $s['tilt_amount'] ?? 14 ) ) ),
			'chars'   => (string) ( $s['scramble_chars'] ?? '' ),
		);

		$tag     = ! empty( $s['link']['url'] ) ? 'a' : 'button';
		$classes = array( 'toaew-bp', 'toaew-bp--' . $style );
		if ( 'shimmer' === $style && 'hover' === ( $s['shimmer_mode'] ?? 'loop' ) ) {
			$classes[] = 'is-shimmer-hover';
		}
		if ( 'yes' !== ( $s['mobile_loops'] ?? 'yes' ) ) {
			$classes[] = 'is-mobile-still';
		}
		if ( 'morph' === $style && 'yes' === ( $s['morph_mobile'] ?? 'yes' ) ) {
			$classes[] = 'is-morph-open-mobile';
		}
		if ( '' !== $icon ) {
			$classes[] = 'has-icon';
			$classes[] = 'is-icon-' . $icon_pos;
		}

		$this->add_render_attribute(
			'button',
			array(
				'class'       => $classes,
				'data-config' => wp_json_encode( $config ),
			)
		);
		if ( 'a' === $tag ) {
			$this->add_link_attributes( 'button', $s['link'] );
		} else {
			$this->add_render_attribute( 'button', 'type', 'button' );
		}
		$aria = trim( (string) ( $s['aria_label'] ?? '' ) );
		if ( '' === $aria && 'morph' === $style ) {
			$aria = $text;
		}
		if ( '' !== $aria ) {
			$this->add_render_attribute( 'button', 'aria-label', $aria );
		}
		if ( 'hold' === $style && ! empty( $s['hold_hint'] ) ) {
			$this->add_render_attribute( 'button', 'aria-describedby', 'toaew-bp-hint-' . $this->get_id() );
		}

		$bars = 'bars' === $style ? max( 2, min( 10, (int) ( $s['bars_count'] ?? 5 ) ) ) : 0;
		?>
		<div class="toaew-bp-wrap">
			<<?php echo esc_html( $tag ); ?> <?php $this->print_render_attribute_string( 'button' ); ?>>
				<span class="toaew-bp__fx" aria-hidden="true">
					<?php if ( $bars ) : ?>
						<?php for ( $b = 0; $b < $bars; $b++ ) : ?>
							<i style="--i:<?php echo (int) $b; ?>;--n:<?php echo (int) $bars; ?>"></i>
						<?php endfor; ?>
					<?php elseif ( 'gooey' === $style ) : ?>
						<span class="toaew-bp__goo" style="filter:url(#<?php echo esc_attr( 'toaew-bp-goo-' . $this->get_id() ); ?>)"><i class="toaew-bp__goo-base"></i><i class="toaew-bp__goo-blob"></i><i class="toaew-bp__goo-blob toaew-bp__goo-blob--2"></i></span>
					<?php elseif ( 'liquid' === $style ) : ?>
						<i class="toaew-bp__wave"></i>
					<?php endif; ?>
				</span>
				<span class="toaew-bp__inner">
					<?php if ( '' !== $icon && 'before' === $icon_pos ) : ?>
						<span class="toaew-bp__icon"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Icons_Manager / static SVG. ?></span>
					<?php endif; ?>
					<span class="toaew-bp__label" data-text="<?php echo esc_attr( $text ); ?>"><?php echo esc_html( $text ); ?></span>
					<?php if ( '' !== $icon && 'after' === $icon_pos ) : ?>
						<span class="toaew-bp__icon"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Icons_Manager / static SVG. ?></span>
					<?php endif; ?>
				</span>
				<?php if ( 'hold' === $style ) : ?>
					<span class="toaew-bp__progress" aria-hidden="true"></span>
				<?php endif; ?>
			</<?php echo esc_html( $tag ); ?>>
			<?php if ( 'hold' === $style && ! empty( $s['hold_hint'] ) ) : ?>
				<span class="toaew-bp__sr" id="<?php echo esc_attr( 'toaew-bp-hint-' . $this->get_id() ); ?>"><?php echo esc_html( $s['hold_hint'] ); ?></span>
			<?php endif; ?>
			<?php if ( 'gooey' === $style ) : ?>
				<svg class="toaew-bp__filters" width="0" height="0" aria-hidden="true" focusable="false"><filter id="<?php echo esc_attr( 'toaew-bp-goo-' . $this->get_id() ); ?>"><feGaussianBlur in="SourceGraphic" stdDeviation="7" result="b"/><feColorMatrix in="b" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 20 -9" result="g"/><feComposite in="SourceGraphic" in2="g" operator="atop"/></filter></svg>
			<?php endif; ?>
		</div>
		<?php
	}
}
