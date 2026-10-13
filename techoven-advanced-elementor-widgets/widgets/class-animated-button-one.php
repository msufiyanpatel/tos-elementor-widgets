<?php
/**
 * Widget: TOS Arrow Swap Button
 *
 * Recreates the Uiverse.io "loud-chicken-53" animated button
 * (by gharsh11032000) as a fully controllable Elementor widget.
 * All editable values are emitted as inline CSS variables in render()
 * so the CSS file stays free of hardcoded, user-editable values.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Animated Button One widget.
 */
class TOAEW_Widget_Animated_Button_One extends \Elementor\Widget_Base {

	/**
	 * Default arrow glyph used for the twin-arrow swap when the user has
	 * not chosen an icon. Matches the Uiverse reference button.
	 *
	 * @var string
	 */
	const TOAEW_ARROW_SVG = '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>';

	/**
	 * Constructor. Registers (does not enqueue) the scoped stylesheet
	 * so it only loads via get_style_depends() when the widget renders.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
	}

	/**
	 * Register the widget stylesheet handle.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		if ( ! wp_style_is( 'toaew-button-one', 'registered' ) ) {
			wp_register_style(
				'toaew-button-one',
				TOAEW_PLUGIN_URL . 'assets/css/button-one.css',
				array(),
				TOAEW_VERSION
			);
		}
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-animated-button-one';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Arrow Swap Button', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-button';
	}

	/**
	 * Widget categories.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'techoven-advanced-widgets' );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'button', 'animated', 'cta', 'link', 'techoven', 'tos' );
	}

	/**
	 * Scoped style dependencies (loaded only when the widget renders).
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-button-one' );
	}

	/**
	 * Scoped script dependencies.
	 *
	 * The effect is pure CSS (hover / transition / transform), so no JS
	 * is required. Left intentionally empty.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array();
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_controls();
		$this->toaew_style_typography();
		$this->toaew_style_size_spacing();
		$this->toaew_style_background();
		$this->toaew_style_border();
		$this->toaew_style_shadow();
		$this->toaew_style_icon();
		$this->toaew_style_animation();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT
	 * ------------------------------------------------------------------- */

	/**
	 * Content controls.
	 *
	 * @return void
	 */
	private function toaew_content_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Button', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'button_text',
			array(
				'label'       => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Explore Now', 'techoven-aew' ),
				'placeholder' => esc_html__( 'Click here', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'html_tag',
			array(
				'label'   => esc_html__( 'HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'a',
				'options' => array(
					'a'      => esc_html__( 'Link (a)', 'techoven-aew' ),
					'button' => esc_html__( 'Button (button)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'techoven-aew' ),
				'options'     => array( 'url', 'is_external', 'nofollow' ),
				'default'     => array(
					'url'         => '#',
					'is_external' => false,
					'nofollow'    => false,
				),
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'html_tag' => 'a' ),
			)
		);

		$this->add_control(
			'selected_icon',
			array(
				'label'            => esc_html__( 'Icon', 'techoven-aew' ),
				'type'             => \Elementor\Controls_Manager::ICONS,
				'default'          => array(
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				),
				'skin'             => 'inline',
				'label_block'      => false,
			)
		);

		$this->add_control(
			'arrow_swap',
			array(
				'label'        => esc_html__( 'Twin-Arrow Swap', 'techoven-aew' ),
				'description'  => esc_html__( 'The signature animation: the icon slides out to the right while a second copy slides in from the left, and the label shifts across. Turn off for a single static icon.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Off', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'arrow_inset',
			array(
				'label'      => esc_html__( 'Arrow Inset', 'techoven-aew' ),
				'description' => esc_html__( 'Distance of the arrow from the button edge (resting/hover rest position).', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'condition'  => array( 'arrow_swap' => 'yes' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-arrow-inset: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'text_shift',
			array(
				'label'      => esc_html__( 'Label Shift', 'techoven-aew' ),
				'description' => esc_html__( 'How far the label slides across on hover.', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 12 ),
				'condition'  => array( 'arrow_swap' => 'yes' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-text-shift: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'     => esc_html__( 'Icon Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => array(
					'left'   => esc_html__( 'Left', 'techoven-aew' ),
					'right'  => esc_html__( 'Right', 'techoven-aew' ),
					'top'    => esc_html__( 'Top', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
				'condition' => array(
					'selected_icon[value]!' => '',
					'arrow_swap!'           => 'yes',
				),
			)
		);

		$this->add_responsive_control(
			'icon_spacing',
			array(
				'label'      => esc_html__( 'Icon Spacing', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'condition'  => array(
					'selected_icon[value]!' => '',
					'icon_position!'        => 'none',
					'arrow_swap!'           => 'yes',
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-icon-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'left',
				'options'   => array(
					'left'    => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'  => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-right',
					),
					'justify' => array(
						'title' => esc_html__( 'Justified', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-justify',
					),
				),
				'selectors_dictionary' => array(
					'left'    => 'text-align: left; --toaew-btn-display: inline-flex; --toaew-btn-width: auto;',
					'center'  => 'text-align: center; --toaew-btn-display: inline-flex; --toaew-btn-width: auto;',
					'right'   => 'text-align: right; --toaew-btn-display: inline-flex; --toaew-btn-width: auto;',
					'justify' => 'text-align: center; --toaew-btn-display: flex; --toaew-btn-width: 100%;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-btn-one__wrap' => '{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Custom aria-label', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty to fall back to the visible button text.', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'custom_css_class',
			array(
				'label'       => esc_html__( 'Custom CSS Class', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( 'Added to the button element (space-separated).', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: TYPOGRAPHY
	 * ------------------------------------------------------------------- */

	/**
	 * Typography style controls.
	 *
	 * @return void
	 */
	private function toaew_style_typography() {
		$this->start_controls_section(
			'section_typography',
			array(
				'label' => esc_html__( 'Typography', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'typography',
				'selector' => '{{WRAPPER}} .toaew-btn-one .toaew-btn-one__text',
			)
		);

		$this->start_controls_tabs( 'tabs_text_color' );

		$this->start_controls_tab(
			'tab_text_normal',
			array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) )
		);
		$this->add_control(
			'text_color',
			array(
				'label'   => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ADFF2F',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-color', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_text_hover',
			array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) )
		);
		$this->add_control(
			'text_color_hover',
			array(
				'label'   => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#212121',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-color-hover', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: SIZE & SPACING
	 * ------------------------------------------------------------------- */

	/**
	 * Size and spacing controls.
	 *
	 * @return void
	 */
	private function toaew_style_size_spacing() {
		$this->start_controls_section(
			'section_size',
			array(
				'label' => esc_html__( 'Size & Spacing', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'          => esc_html__( 'Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em', 'rem' ),
				'default'        => array(
					'top'      => 12,
					'right'    => 40,
					'bottom'   => 12,
					'left'     => 40,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => 10,
					'right'    => 24,
					'bottom'   => 10,
					'left'     => 24,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'margin',
			array(
				'label'      => esc_html__( 'Margin', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'min_width',
			array(
				'label'          => esc_html__( 'Min Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', '%', 'em' ),
				'range'          => array(
					'px' => array( 'min' => 0, 'max' => 800 ),
					'%'  => array( 'min' => 0, 'max' => 100 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 200 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-min-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'max_width',
			array(
				'label'      => esc_html__( 'Max Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 1200 ),
					'%'  => array( 'min' => 0, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'em' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 44 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'border_radius',
			array(
				'label'      => esc_html__( 'Border Radius (Normal)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 100 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'border_radius_hover',
			array(
				'label'       => esc_html__( 'Border Radius (Hover)', 'techoven-aew' ),
				'description' => esc_html__( 'The signature radius morph on hover.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px', '%' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'default'     => array( 'unit' => 'px', 'size' => 12 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-radius-hover: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: BACKGROUND
	 * ------------------------------------------------------------------- */

	/**
	 * Background controls (normal, hover fill, ring).
	 *
	 * @return void
	 */
	private function toaew_style_background() {
		$this->start_controls_section(
			'section_background',
			array(
				'label' => esc_html__( 'Background', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bg_color',
			array(
				'label'       => esc_html__( 'Background Color', 'techoven-aew' ),
				'description' => esc_html__( 'Resting fill. Transparent by default so the button shows only its ring and label until the hover fill expands.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => 'rgba(0,0,0,0)',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-bg', '{{WRAPPER}}' ),
			)
		);

		$this->add_control(
			'bg_color_hover',
			array(
				'label'       => esc_html__( 'Hover Fill Color', 'techoven-aew' ),
				'description' => esc_html__( 'Color of the expanding circle that fills the button on hover.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '#ADFF2F',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-bg-hover', '{{WRAPPER}}' ),
			)
		);

		$this->add_control(
			'fill_size',
			array(
				'label'       => esc_html__( 'Fill Reach', 'techoven-aew' ),
				'description' => esc_html__( 'Final diameter of the fill circle. Increase for larger buttons.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 40, 'max' => 800 ) ),
				'default'     => array( 'unit' => 'px', 'size' => 340 ),
			)
		);

		$this->add_control(
			'ring_heading',
			array(
				'label'     => esc_html__( 'Glow Ring', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'ring_color',
			array(
				'label'   => esc_html__( 'Ring Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ADFF2F',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-ring-color', '{{WRAPPER}}' ),
			)
		);

		$this->add_control(
			'ring_width',
			array(
				'label'      => esc_html__( 'Ring Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 20 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 1 ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: BORDER
	 * ------------------------------------------------------------------- */

	/**
	 * Border controls (var-driven so hover color works cleanly).
	 *
	 * @return void
	 */
	private function toaew_style_border() {
		$this->start_controls_section(
			'section_border',
			array(
				'label' => esc_html__( 'Border', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'border_style',
			array(
				'label'   => esc_html__( 'Border Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'solid',
				'options' => array(
					'none'   => esc_html__( 'None', 'techoven-aew' ),
					'solid'  => esc_html__( 'Solid', 'techoven-aew' ),
					'dashed' => esc_html__( 'Dashed', 'techoven-aew' ),
					'dotted' => esc_html__( 'Dotted', 'techoven-aew' ),
					'double' => esc_html__( 'Double', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 20 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'condition'  => array( 'border_style!' => 'none' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-border-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs(
			'tabs_border_color',
			array( 'condition' => array( 'border_style!' => 'none' ) )
		);

		$this->start_controls_tab(
			'tab_border_normal',
			array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) )
		);
		$this->add_control(
			'border_color',
			array(
				'label'   => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ADFF2F',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-border-color', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_border_hover',
			array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) )
		);
		$this->add_control(
			'border_color_hover',
			array(
				'label'   => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ADFF2F',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-border-color-hover', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'focus_outline_color',
			array(
				'label'       => esc_html__( 'Focus Outline Color', 'techoven-aew' ),
				'description' => esc_html__( 'Keyboard focus ring (focus-visible).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '#ADFF2F',
				'separator'   => 'before',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-outline-color', '{{WRAPPER}}' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: SHADOW
	 * ------------------------------------------------------------------- */

	/**
	 * Box shadow controls (normal + hover). The group control includes
	 * an inset/outline position option built in.
	 *
	 * @return void
	 */
	private function toaew_style_shadow() {
		$this->start_controls_section(
			'section_shadow',
			array(
				'label' => esc_html__( 'Shadow', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .toaew-btn-one .toaew-btn-one__surface',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow_hover',
				'label'    => esc_html__( 'Box Shadow (Hover)', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-btn-one:hover .toaew-btn-one__surface',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: ICON
	 * ------------------------------------------------------------------- */

	/**
	 * Icon style controls.
	 *
	 * @return void
	 */
	private function toaew_style_icon() {
		$this->start_controls_section(
			'section_icon',
			array(
				'label'     => esc_html__( 'Icon', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'selected_icon[value]!' => '',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'          => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'em' ),
				'range'          => array(
					'px' => array( 'min' => 6, 'max' => 80 ),
					'em' => array( 'min' => 0.3, 'max' => 5, 'step' => 0.1 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 20 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-btn-one' => '--toaew-btn-icon-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'tabs_icon_color' );

		$this->start_controls_tab(
			'tab_icon_normal',
			array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) )
		);
		$this->add_control(
			'icon_color',
			array(
				'label'   => esc_html__( 'Icon Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ADFF2F',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-icon-color', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_icon_hover',
			array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) )
		);
		$this->add_control(
			'icon_color_hover',
			array(
				'label'   => esc_html__( 'Icon Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#212121',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn-icon-color-hover', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'icon_transform_heading',
			array(
				'label'     => esc_html__( 'Icon Transform On Hover', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'icon_hover_x',
			array(
				'label'      => esc_html__( 'Translate X', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -50, 'max' => 50 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 6 ),
			)
		);

		$this->add_control(
			'icon_hover_y',
			array(
				'label'      => esc_html__( 'Translate Y', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -50, 'max' => 50 ) ),
			)
		);

		$this->add_control(
			'icon_hover_rotate',
			array(
				'label'      => esc_html__( 'Rotate', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -360, 'max' => 360 ) ),
			)
		);

		$this->add_control(
			'icon_hover_scale',
			array(
				'label'   => esc_html__( 'Scale', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 3, 'step' => 0.05 ) ),
				'default' => array( 'size' => 1 ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: ANIMATION
	 * ------------------------------------------------------------------- */

	/**
	 * Animation controls.
	 *
	 * @return void
	 */
	private function toaew_style_animation() {
		$this->start_controls_section(
			'section_animation',
			array(
				'label' => esc_html__( 'Animation', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'disable_animation',
			array(
				'label'        => esc_html__( 'Disable Animation', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'reduced_motion_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Note: users with the OS "reduce motion" setting enabled will automatically have transitions and transforms disabled via prefers-reduced-motion in CSS.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'transition_duration',
			array(
				'label'      => esc_html__( 'Transition Duration (ms)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'ms' ),
				'range'      => array( 'ms' => array( 'min' => 0, 'max' => 3000, 'step' => 50 ) ),
				'default'    => array( 'unit' => 'ms', 'size' => 600 ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'easing',
			array(
				'label'     => esc_html__( 'Easing', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'cubic-bezier(0.23, 1, 0.32, 1)',
				'options'   => array(
					'ease'                            => esc_html__( 'Ease', 'techoven-aew' ),
					'ease-in'                         => esc_html__( 'Ease In', 'techoven-aew' ),
					'ease-out'                        => esc_html__( 'Ease Out', 'techoven-aew' ),
					'ease-in-out'                     => esc_html__( 'Ease In Out', 'techoven-aew' ),
					'linear'                          => esc_html__( 'Linear', 'techoven-aew' ),
					'cubic-bezier(0.23, 1, 0.32, 1)'  => esc_html__( 'Smooth (reference)', 'techoven-aew' ),
					'custom'                          => esc_html__( 'Custom cubic-bezier', 'techoven-aew' ),
				),
				'condition' => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'easing_custom',
			array(
				'label'       => esc_html__( 'Custom Easing', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'cubic-bezier(0.23, 1, 0.32, 1)',
				'default'     => 'cubic-bezier(0.23, 1, 0.32, 1)',
				'condition'   => array(
					'easing'            => 'custom',
					'disable_animation!' => 'yes',
				),
			)
		);

		$this->add_control(
			'hover_transform_heading',
			array(
				'label'     => esc_html__( 'Hover Transform', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_translate_x',
			array(
				'label'      => esc_html__( 'Translate X', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -100, 'max' => 100 ) ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_translate_y',
			array(
				'label'      => esc_html__( 'Translate Y', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -100, 'max' => 100 ) ),
				'default'    => array( 'unit' => 'px', 'size' => -2 ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_scale',
			array(
				'label'     => esc_html__( 'Scale', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.5, 'max' => 1.5, 'step' => 0.01 ) ),
				'default'   => array( 'size' => 1 ),
				'condition' => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_rotate',
			array(
				'label'      => esc_html__( 'Rotate', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -45, 'max' => 45 ) ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'active_scale',
			array(
				'label'       => esc_html__( 'Active / Press Scale', 'techoven-aew' ),
				'description' => esc_html__( 'Scale applied while the button is pressed.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0.7, 'max' => 1, 'step' => 0.01 ) ),
				'default'     => array( 'size' => 0.95 ),
				'condition'   => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * HELPERS
	 * ------------------------------------------------------------------- */

	/**
	 * Format a slider control value into a CSS length/number string.
	 *
	 * @param mixed  $value        Slider control value.
	 * @param string $default_unit Unit to use when none is set.
	 * @return string
	 */
	private function toaew_slider( $value, $default_unit = 'px' ) {
		if ( ! is_array( $value ) || ! isset( $value['size'] ) || '' === $value['size'] ) {
			return '';
		}

		$unit = ( isset( $value['unit'] ) && '' !== $value['unit'] ) ? $value['unit'] : $default_unit;

		return $value['size'] . $unit;
	}

	/**
	 * Format a raw numeric slider value (unitless, e.g. scale).
	 *
	 * @param mixed $value Slider control value.
	 * @return string
	 */
	private function toaew_number( $value ) {
		if ( ! is_array( $value ) || ! isset( $value['size'] ) || '' === $value['size'] ) {
			return '';
		}

		return (string) $value['size'];
	}

	/**
	 * Build the inline CSS-variable style string from settings.
	 *
	 * Only editable values live here; the CSS file consumes them via var().
	 *
	 * @param array $s Settings for display.
	 * @return string
	 */
	private function toaew_build_vars( $s ) {
		$vars = array();

		$add = static function ( $name, $val ) use ( &$vars ) {
			$val = toaew_css_value( $val );
			if ( '' !== $val ) {
				$vars[] = $name . ':' . $val;
			}
		};

		// Border (width + radius are responsive and emitted via selectors).
		$add( '--toaew-btn-border-style', toaew_css_choice( $s['border_style'], array( 'none', 'solid', 'dashed', 'dotted', 'double' ), 'solid' ) );

		// Ring.
		$add( '--toaew-btn-ring-width', $this->toaew_slider( $s['ring_width'] ) );

		// Fill circle (padding / sizes / spacing / margin use responsive selectors).
		$add( '--toaew-btn-fill-size', $this->toaew_slider( $s['fill_size'] ) );

		// Icon hover transform.
		$add( '--toaew-btn-icon-hover-x', $this->toaew_slider( $s['icon_hover_x'] ) );
		$add( '--toaew-btn-icon-hover-y', $this->toaew_slider( $s['icon_hover_y'] ) );
		$add( '--toaew-btn-icon-hover-rotate', $this->toaew_slider( $s['icon_hover_rotate'], 'deg' ) );
		$add( '--toaew-btn-icon-hover-scale', $this->toaew_number( $s['icon_hover_scale'] ) );

		// Animation.
		$add( '--toaew-btn-duration', $this->toaew_slider( $s['transition_duration'], 'ms' ) );

		$easing = ( 'custom' === $s['easing'] ) ? $s['easing_custom'] : $s['easing'];
		$add( '--toaew-btn-easing', toaew_css_easing( $easing, 'cubic-bezier(0.23, 1, 0.32, 1)' ) );

		$add( '--toaew-btn-hover-x', $this->toaew_slider( $s['hover_translate_x'] ) );
		$add( '--toaew-btn-hover-y', $this->toaew_slider( $s['hover_translate_y'] ) );
		$add( '--toaew-btn-hover-scale', $this->toaew_number( $s['hover_scale'] ) );
		$add( '--toaew-btn-hover-rotate', $this->toaew_slider( $s['hover_rotate'], 'deg' ) );
		$add( '--toaew-btn-active-scale', $this->toaew_number( $s['active_scale'] ) );

		return implode( ';', $vars );
	}

	/* ---------------------------------------------------------------------
	 * RENDER
	 * ------------------------------------------------------------------- */

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );

		$text          = isset( $settings['button_text'] ) ? $settings['button_text'] : '';
		$tag           = ( 'button' === $settings['html_tag'] ) ? 'button' : 'a';
		$icon_position = toaew_css_choice( $settings['icon_position'], array( 'left', 'right', 'top', 'bottom', 'none' ), 'right' );
		$arrow_swap    = ( 'yes' === $settings['arrow_swap'] );
		$has_icon      = ( 'none' !== $icon_position ) && ! empty( $settings['selected_icon']['value'] );

		// Button classes.
		$this->add_render_attribute( 'button', 'class', 'toaew-btn-one' );
		if ( $arrow_swap ) {
			$this->add_render_attribute( 'button', 'class', 'toaew-btn-one--swap' );
		} else {
			$this->add_render_attribute( 'button', 'class', 'toaew-btn-one--icon-' . sanitize_html_class( $icon_position ) );
		}

		if ( 'yes' === $settings['disable_animation'] ) {
			$this->add_render_attribute( 'button', 'class', 'toaew-btn-one--no-anim' );
		}

		$custom_class = toaew_sanitize_class_list( $settings['custom_css_class'] );
		if ( '' !== $custom_class ) {
			$this->add_render_attribute( 'button', 'class', $custom_class );
		}

		// Inline CSS variables.
		$style = $this->toaew_build_vars( $settings );
		if ( '' !== $style ) {
			$this->add_render_attribute( 'button', 'style', $style );
		}

		// Accessible label: custom aria-label or fall back to visible text.
		$aria = ( ! empty( $settings['aria_label'] ) ) ? $settings['aria_label'] : $text;
		if ( '' !== $aria ) {
			$this->add_render_attribute( 'button', 'aria-label', $aria );
		}

		// Tag-specific attributes.
		if ( 'a' === $tag ) {
			if ( ! empty( $settings['link']['url'] ) ) {
				$this->add_link_attributes( 'button', $settings['link'] );
			} else {
				$this->add_render_attribute( 'button', 'role', 'button' );
				$this->add_render_attribute( 'button', 'tabindex', '0' );
			}
		} else {
			$this->add_render_attribute( 'button', 'type', 'button' );
		}

		// Icon markup (escaped by Icons_Manager).
		$icon_html = '';
		if ( ! empty( $settings['selected_icon']['value'] ) ) {
			ob_start();
			\Elementor\Icons_Manager::render_icon(
				$settings['selected_icon'],
				array( 'aria-hidden' => 'true' )
			);
			$icon_html = ob_get_clean();
		}

		// In swap mode we always show the arrow: fall back to the reference
		// arrow glyph when the user has cleared the icon control.
		$arrow_html = ( '' !== $icon_html ) ? $icon_html : self::TOAEW_ARROW_SVG;

		?>
		<div class="toaew-btn-one__wrap">
			<<?php echo esc_html( $tag ); ?> <?php echo $this->get_render_attribute_string( 'button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes. ?>>
				<span class="toaew-btn-one__surface" aria-hidden="true">
					<span class="toaew-btn-one__circle"></span>
				</span>

				<?php if ( $arrow_swap ) : ?>
					<span class="toaew-btn-one__arrow toaew-btn-one__arrow--lead" aria-hidden="true"><?php echo $arrow_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager or trusted static SVG. ?></span>
					<span class="toaew-btn-one__content">
						<?php if ( '' !== $text ) : ?>
							<span class="toaew-btn-one__text"><?php echo esc_html( $text ); ?></span>
						<?php endif; ?>
					</span>
					<span class="toaew-btn-one__arrow toaew-btn-one__arrow--trail" aria-hidden="true"><?php echo $arrow_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager or trusted static SVG. ?></span>
				<?php else : ?>
					<span class="toaew-btn-one__content">
						<?php if ( $has_icon && '' !== $icon_html ) : ?>
							<span class="toaew-btn-one__icon"><?php echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager. ?></span>
						<?php endif; ?>
						<?php if ( '' !== $text ) : ?>
							<span class="toaew-btn-one__text"><?php echo esc_html( $text ); ?></span>
						<?php endif; ?>
					</span>
				<?php endif; ?>
			</<?php echo esc_html( $tag ); ?>>
		</div>
		<?php
	}
}
