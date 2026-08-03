<?php
/**
 * Widget: TO Animated Button 02
 *
 * Recreates the Uiverse.io "massive-mayfly-74" button (by cssbuttons-io):
 * a circle with an arrow that expands to fill the button on hover while
 * the text color inverts. Single text layer — the reference does not use
 * a second text/layer swap, so no extra layer controls are included.
 *
 * Follows the same architecture as TOAEW_Widget_Animated_Button_One but
 * with a fully separate class namespace (.toaew-btn-two) and CSS custom
 * property namespace (--toaew-btn2-*) so both widgets can coexist on the
 * same page without any style collision.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Animated Button Two widget.
 */
class TOAEW_Widget_Animated_Button_Two extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-button-two', 'registered' ) ) {
			wp_register_style(
				'toaew-button-two',
				TOAEW_PLUGIN_URL . 'assets/css/button-two.css',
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
		return 'toaew-animated-button-two';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TO Animated Button 02', 'techoven-aew' );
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
		return array( 'button', 'animated', 'learn more', 'arrow', 'cta', 'techoven' );
	}

	/**
	 * Scoped style dependencies (loaded only when the widget renders).
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-button-two' );
	}

	/**
	 * Scoped script dependencies. Pure CSS effect — no JS needed.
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
				'default'     => esc_html__( 'Learn More', 'techoven-aew' ),
				'placeholder' => esc_html__( 'Learn More', 'techoven-aew' ),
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
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'description' => esc_html__( 'Leave empty to use the built-in CSS arrow from the reference design.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'icon_position',
			array(
				'label'       => esc_html__( 'Icon / Circle Position', 'techoven-aew' ),
				'description' => esc_html__( 'Side the circle starts from. It expands across the button on hover.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'left',
				'options'     => array(
					'left'  => esc_html__( 'Left', 'techoven-aew' ),
					'right' => esc_html__( 'Right', 'techoven-aew' ),
					'none'  => esc_html__( 'None (hide icon)', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'   => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'left',
				'options' => array(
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
				'selector' => '{{WRAPPER}} .toaew-btn-two .toaew-btn-two__text',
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
				'default' => '#282936',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-color', '{{WRAPPER}}' ),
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
				'default' => '#FFFFFF',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-color-hover', '{{WRAPPER}}' ),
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

		$this->add_control(
			'full_width',
			array(
				'label'        => esc_html__( 'Full Width', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_responsive_control(
			'btn_width',
			array(
				'label'          => esc_html__( 'Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem', 'em', '%' ),
				'range'          => array(
					'px'  => array( 'min' => 60, 'max' => 800 ),
					'rem' => array( 'min' => 4, 'max' => 50 ),
					'%'   => array( 'min' => 10, 'max' => 100 ),
				),
				'default'        => array( 'unit' => 'rem', 'size' => 12 ),
				'mobile_default' => array( 'unit' => '%', 'size' => 100 ),
				'condition'      => array( 'full_width!' => 'yes' ),
				'selectors'      => array(
					'{{WRAPPER}}' => '--toaew-btn2-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'min_width',
			array(
				'label'      => esc_html__( 'Min Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'em' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 800 ),
					'%'  => array( 'min' => 0, 'max' => 100 ),
				),
				'condition'  => array( 'full_width!' => 'yes' ),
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
			)
		);

		$this->add_responsive_control(
			'btn_height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'description'    => esc_html__( 'Defaults to the circle size when empty.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem', 'em' ),
				'range'          => array( 'px' => array( 'min' => 24, 'max' => 200 ) ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 48 ),
				'selectors'      => array(
					'{{WRAPPER}}' => '--toaew-btn2-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'text_padding',
			array(
				'label'          => esc_html__( 'Text Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em', 'rem' ),
				'default'        => array(
					'top'      => 0.75,
					'right'    => 0,
					'bottom'   => 0.75,
					'left'     => 0,
					'unit'     => 'rem',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => 0.65,
					'right'    => 0,
					'bottom'   => 0.65,
					'left'     => 0,
					'unit'     => 'rem',
					'isLinked' => false,
				),
				'selectors'      => array(
					'{{WRAPPER}}' => '--toaew-btn2-text-padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'margin',
			array(
				'label'      => esc_html__( 'Margin', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
			)
		);

		$this->add_responsive_control(
			'border_radius',
			array(
				'label'       => esc_html__( 'Border Radius', 'techoven-aew' ),
				'description' => esc_html__( 'Applied to the button and the expanding circle.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'rem', '%' ),
				'range'       => array(
					'px'  => array( 'min' => 0, 'max' => 100 ),
					'rem' => array( 'min' => 0, 'max' => 6, 'step' => 0.125 ),
				),
				'default'     => array( 'unit' => 'rem', 'size' => 1.625 ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: BACKGROUND
	 * ------------------------------------------------------------------- */

	/**
	 * Background controls: button surface + expanding circle.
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

		$this->start_controls_tabs( 'tabs_bg' );

		$this->start_controls_tab(
			'tab_bg_normal',
			array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) )
		);
		$this->add_control(
			'bg_color',
			array(
				'label'   => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0)',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-bg', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_bg_hover',
			array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) )
		);
		$this->add_control(
			'bg_color_hover',
			array(
				'label'   => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => 'rgba(0,0,0,0)',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-bg-hover', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'circle_heading',
			array(
				'label'     => esc_html__( 'Expanding Circle', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'circle_color',
			array(
				'label'   => esc_html__( 'Circle Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#282936',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-circle-bg', '{{WRAPPER}}' ),
			)
		);

		$this->add_control(
			'circle_color_hover',
			array(
				'label'       => esc_html__( 'Circle Color (Hover)', 'techoven-aew' ),
				'description' => esc_html__( 'Color while the circle is expanded. Defaults to the normal circle color.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-circle-bg-hover', '{{WRAPPER}}' ),
			)
		);

		$this->add_responsive_control(
			'circle_size',
			array(
				'label'          => esc_html__( 'Circle Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem', 'em' ),
				'range'          => array(
					'px'  => array( 'min' => 24, 'max' => 160 ),
					'rem' => array( 'min' => 1.5, 'max' => 10, 'step' => 0.25 ),
				),
				'default'        => array( 'unit' => 'rem', 'size' => 3 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 2.5 ),
				'selectors'      => array(
					'{{WRAPPER}}' => '--toaew-btn2-circle-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: BORDER
	 * ------------------------------------------------------------------- */

	/**
	 * Border controls.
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
				'default' => 'none',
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
				'default' => '#282936',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-border-color', '{{WRAPPER}}' ),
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
				'label' => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-border-color-hover', '{{WRAPPER}}' ),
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
				'default'     => '#282936',
				'separator'   => 'before',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-outline-color', '{{WRAPPER}}' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: SHADOW
	 * ------------------------------------------------------------------- */

	/**
	 * Box shadow / glow controls (normal + hover). The group control
	 * includes the inset position option built in.
	 *
	 * @return void
	 */
	private function toaew_style_shadow() {
		$this->start_controls_section(
			'section_shadow',
			array(
				'label' => esc_html__( 'Shadow & Glow', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow',
				'selector' => '{{WRAPPER}} .toaew-btn-two',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'box_shadow_hover',
				'label'    => esc_html__( 'Box Shadow (Hover)', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-btn-two:hover',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: ICON
	 * ------------------------------------------------------------------- */

	/**
	 * Icon style controls (applies to the CSS arrow or a custom icon).
	 *
	 * @return void
	 */
	private function toaew_style_icon() {
		$this->start_controls_section(
			'section_icon',
			array(
				'label'     => esc_html__( 'Icon', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'icon_position!' => 'none' ),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array(
					'px' => array( 'min' => 6, 'max' => 80 ),
					'em' => array( 'min' => 0.3, 'max' => 5, 'step' => 0.1 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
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
				'default' => '#FFFFFF',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-icon-color', '{{WRAPPER}}' ),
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
				'default' => '#FFFFFF',
				'selectors'   => toaew_color_var_selectors( '--toaew-btn2-icon-color-hover', '{{WRAPPER}}' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'icon_hover_x',
			array(
				'label'       => esc_html__( 'Hover Slide Distance', 'techoven-aew' ),
				'description' => esc_html__( 'How far the arrow/icon slides on hover.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'rem', 'em' ),
				'range'       => array(
					'px'  => array( 'min' => -60, 'max' => 60 ),
					'rem' => array( 'min' => -4, 'max' => 4, 'step' => 0.25 ),
				),
				'default'     => array( 'unit' => 'rem', 'size' => 1 ),
				'separator'   => 'before',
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
			'disable_mobile_animation',
			array(
				'label'        => esc_html__( 'Disable Heavy Animation On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Turns off transitions and hover transforms below 768px.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'disable_animation!' => 'yes' ),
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
				'default'    => array( 'unit' => 'ms', 'size' => 450 ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'easing',
			array(
				'label'     => esc_html__( 'Easing', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'cubic-bezier(0.65, 0, 0.076, 1)',
				'options'   => array(
					'ease'                             => esc_html__( 'Ease', 'techoven-aew' ),
					'ease-in'                          => esc_html__( 'Ease In', 'techoven-aew' ),
					'ease-out'                         => esc_html__( 'Ease Out', 'techoven-aew' ),
					'ease-in-out'                      => esc_html__( 'Ease In Out', 'techoven-aew' ),
					'linear'                           => esc_html__( 'Linear', 'techoven-aew' ),
					'cubic-bezier(0.65, 0, 0.076, 1)'  => esc_html__( 'Swift (reference)', 'techoven-aew' ),
					'custom'                           => esc_html__( 'Custom cubic-bezier', 'techoven-aew' ),
				),
				'condition' => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'easing_custom',
			array(
				'label'       => esc_html__( 'Custom Easing', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'cubic-bezier(0.65, 0, 0.076, 1)',
				'default'     => 'cubic-bezier(0.65, 0, 0.076, 1)',
				'condition'   => array(
					'easing'             => 'custom',
					'disable_animation!' => 'yes',
				),
			)
		);

		$this->add_control(
			'hover_transform_heading',
			array(
				'label'     => esc_html__( 'Hover Transform (whole button)', 'techoven-aew' ),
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
			'hover_skew_x',
			array(
				'label'      => esc_html__( 'Skew X', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -30, 'max' => 30 ) ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_skew_y',
			array(
				'label'      => esc_html__( 'Skew Y', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -30, 'max' => 30 ) ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_perspective',
			array(
				'label'       => esc_html__( 'Perspective', 'techoven-aew' ),
				'description' => esc_html__( 'Depth for the 3D tilt below. Lower = stronger effect.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 100, 'max' => 2000, 'step' => 50 ) ),
				'default'     => array( 'unit' => 'px', 'size' => 1000 ),
				'condition'   => array( 'disable_animation!' => 'yes' ),
			)
		);

		$this->add_control(
			'hover_tilt',
			array(
				'label'      => esc_html__( '3D Tilt (Rotate X)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -30, 'max' => 30 ) ),
				'condition'  => array( 'disable_animation!' => 'yes' ),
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
	 * Format a dimensions control value into a CSS shorthand string.
	 *
	 * @param mixed $value Dimensions control value.
	 * @return string
	 */
	private function toaew_dimensions( $value ) {
		if ( ! is_array( $value ) || ! isset( $value['top'] ) || '' === $value['top'] ) {
			return '';
		}

		$unit = ( isset( $value['unit'] ) && '' !== $value['unit'] ) ? $value['unit'] : 'px';

		return sprintf(
			'%1$s%5$s %2$s%5$s %3$s%5$s %4$s%5$s',
			$value['top'],
			$value['right'],
			$value['bottom'],
			$value['left'],
			$unit
		);
	}

	/**
	 * Build the inline CSS-variable style string from settings.
	 *
	 * Uses the --toaew-btn2-* namespace exclusively so values can never
	 * collide with Button 01 (--toaew-btn-*) on the same page.
	 *
	 * @param array $s Settings for display.
	 * @return string
	 */
	private function toaew_build_vars( $s ) {
		$vars = array();

		$add = static function ( $name, $val ) use ( &$vars ) {
			if ( '' !== $val && null !== $val ) {
				$vars[] = $name . ':' . $val;
			}
		};

		// Border.
		$add( '--toaew-btn2-border-style', $s['border_style'] );
		$add( '--toaew-btn2-border-width', $this->toaew_slider( $s['border_width'] ) );

		// Sizes (width / height / circle / text-padding via Elementor selectors for responsive).
		$add( '--toaew-btn2-min-width', $this->toaew_slider( $s['min_width'] ) );
		$add( '--toaew-btn2-max-width', $this->toaew_slider( $s['max_width'] ) );
		$add( '--toaew-btn2-radius', $this->toaew_slider( $s['border_radius'], 'rem' ) );

		// Spacing.
		$add( '--toaew-btn2-margin', $this->toaew_dimensions( $s['margin'] ) );

		// Icon.
		$add( '--toaew-btn2-icon-size', $this->toaew_slider( $s['icon_size'] ) );
		$add( '--toaew-btn2-icon-hover-x', $this->toaew_slider( $s['icon_hover_x'], 'rem' ) );

		// Animation.
		$add( '--toaew-btn2-duration', $this->toaew_slider( $s['transition_duration'], 'ms' ) );

		$easing = ( 'custom' === $s['easing'] ) ? $s['easing_custom'] : $s['easing'];
		$add( '--toaew-btn2-easing', $easing );

		// Hover transform (whole button).
		$add( '--toaew-btn2-hover-x', $this->toaew_slider( $s['hover_translate_x'] ) );
		$add( '--toaew-btn2-hover-y', $this->toaew_slider( $s['hover_translate_y'] ) );
		$add( '--toaew-btn2-hover-scale', $this->toaew_number( $s['hover_scale'] ) );
		$add( '--toaew-btn2-hover-rotate', $this->toaew_slider( $s['hover_rotate'], 'deg' ) );
		$add( '--toaew-btn2-hover-skew-x', $this->toaew_slider( $s['hover_skew_x'], 'deg' ) );
		$add( '--toaew-btn2-hover-skew-y', $this->toaew_slider( $s['hover_skew_y'], 'deg' ) );
		$add( '--toaew-btn2-hover-persp', $this->toaew_slider( $s['hover_perspective'] ) );
		$add( '--toaew-btn2-hover-tilt', $this->toaew_slider( $s['hover_tilt'], 'deg' ) );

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
		$icon_position = ! empty( $settings['icon_position'] ) ? $settings['icon_position'] : 'left';
		$align         = ! empty( $settings['align'] ) ? $settings['align'] : 'left';
		$has_circle    = ( 'none' !== $icon_position );
		$custom_icon   = ! empty( $settings['selected_icon']['value'] );

		// Whitelist values used in class names.
		if ( ! in_array( $align, array( 'left', 'center', 'right' ), true ) ) {
			$align = 'left';
		}
		if ( ! in_array( $icon_position, array( 'left', 'right', 'none' ), true ) ) {
			$icon_position = 'left';
		}

		// Button classes.
		$this->add_render_attribute( 'button', 'class', 'toaew-btn-two' );
		$this->add_render_attribute( 'button', 'class', 'toaew-btn-two--icon-' . sanitize_html_class( $icon_position ) );

		if ( 'yes' === $settings['full_width'] ) {
			$this->add_render_attribute( 'button', 'class', 'toaew-btn-two--full' );
		}

		if ( 'yes' === $settings['disable_animation'] ) {
			$this->add_render_attribute( 'button', 'class', 'toaew-btn-two--no-anim' );
		}

		if ( 'yes' === $settings['disable_mobile_animation'] ) {
			$this->add_render_attribute( 'button', 'class', 'toaew-btn-two--lite-mobile' );
		}

		if ( ! empty( $settings['custom_css_class'] ) ) {
			$this->add_render_attribute( 'button', 'class', $settings['custom_css_class'] );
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

		// Custom icon markup (escaped by Icons_Manager).
		$icon_html = '';
		if ( $has_circle && $custom_icon ) {
			ob_start();
			\Elementor\Icons_Manager::render_icon(
				$settings['selected_icon'],
				array( 'aria-hidden' => 'true' )
			);
			$icon_html = ob_get_clean();
		}

		$wrap_class = 'toaew-btn-two__wrap toaew-btn-two__wrap--' . $align;
		?>
		<div class="<?php echo esc_attr( $wrap_class ); ?>">
			<<?php echo esc_html( $tag ); ?> <?php echo $this->get_render_attribute_string( 'button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes. ?>>
				<?php if ( $has_circle ) : ?>
					<span class="toaew-btn-two__circle" aria-hidden="true">
						<span class="toaew-btn-two__icon">
							<?php if ( $custom_icon ) : ?>
								<?php echo $icon_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager. ?>
							<?php else : ?>
								<span class="toaew-btn-two__arrow"></span>
							<?php endif; ?>
						</span>
					</span>
				<?php endif; ?>
				<?php if ( '' !== $text ) : ?>
					<span class="toaew-btn-two__text"><?php echo esc_html( $text ); ?></span>
				<?php endif; ?>
			</<?php echo esc_html( $tag ); ?>>
		</div>
		<?php
	}
}
