<?php
/**
 * Widget: TOS Journey Timeline
 *
 * Process timeline (steps with icons on a connector line) plus a values bar.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Journey Insights widget.
 */
class TOAEW_Widget_Journey_Insights extends \Elementor\Widget_Base {

	use TOAEW_Style_Kit;

	/**
	 * Constructor.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
	}

	/**
	 * Register scoped assets.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		if ( ! wp_style_is( 'toaew-journey-insights', 'registered' ) ) {
			wp_register_style(
				'toaew-journey-insights',
				TOAEW_PLUGIN_URL . 'assets/css/journey-insights.css',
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
		return 'toaew-journey-insights';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Journey Timeline', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-info-box';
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
		return array( 'journey', 'process', 'timeline', 'steps', 'insights', 'values', 'techoven', 'tos' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-journey-insights' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_header();
		$this->toaew_content_steps();
		$this->toaew_content_values();
		$this->toaew_style_layout();
		$this->toaew_style_header();
		$this->toaew_style_steps();
		$this->toaew_style_values();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-ji__title', 'typo' => false, 'align' => true ),
				'subtitle' => array( 'type' => 'text', 'label' => esc_html__( 'Subtitle', 'techoven-aew' ), 'selector' => '.toaew-ji__subtitle', 'typo' => false ),
				'step' => array( 'type' => 'box', 'label' => esc_html__( 'Steps', 'techoven-aew' ), 'selector' => '.toaew-ji__step' ),
				'num' => array( 'type' => 'text', 'label' => esc_html__( 'Step Number', 'techoven-aew' ), 'selector' => '.toaew-ji__step-num', 'box' => true ),
				'stitle' => array( 'type' => 'text', 'label' => esc_html__( 'Step Title', 'techoven-aew' ), 'selector' => '.toaew-ji__step-title' ),
				'sdesc' => array( 'type' => 'text', 'label' => esc_html__( 'Step Text', 'techoven-aew' ), 'selector' => '.toaew-ji__step-desc' ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Icon', 'techoven-aew' ), 'selector' => '.toaew-ji__icon' ),
				'value' => array( 'type' => 'box', 'label' => esc_html__( 'Value Cards', 'techoven-aew' ), 'selector' => '.toaew-ji__value' ),
				'vicon' => array( 'type' => 'icon', 'label' => esc_html__( 'Value Icon', 'techoven-aew' ), 'selector' => '.toaew-ji__value-icon' ),
				'vtitle' => array( 'type' => 'text', 'label' => esc_html__( 'Value Title', 'techoven-aew' ), 'selector' => '.toaew-ji__value-title' ),
				'vdesc' => array( 'type' => 'text', 'label' => esc_html__( 'Value Text', 'techoven-aew' ), 'selector' => '.toaew-ji__value-desc' ),
			)
		);
	}

	/**
	 * Header content.
	 *
	 * @return void
	 */
	private function toaew_content_header() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Header', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'The <strong>newfocus</strong> journey to insights.',
				'description' => esc_html__( 'Basic HTML allowed (e.g. strong / b for emphasis).', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'subtitle',
			array(
				'label'   => esc_html__( 'Subtitle', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Expertise, collaboration and rigorous research at every step.',
			)
		);

		$this->add_control(
			'show_subtitle_lines',
			array(
				'label'        => esc_html__( 'Subtitle Side Lines', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default process steps.
	 *
	 * @return array
	 */
	private function toaew_default_steps() {
		return array(
			array(
				'label'       => 'DISCOVER',
				'title'       => 'Collaboration for precision',
				'description' => 'Insightful research begins with identifying the core research and business questions.',
				'number'      => '01',
				'icon'        => array(
					'value'   => 'fas fa-search',
					'library' => 'fa-solid',
				),
			),
			array(
				'label'       => 'DESIGN',
				'title'       => 'Defining your goals',
				'description' => 'From defining your goals, we design the research tools to uncover meaningful insights.',
				'number'      => '02',
				'icon'        => array(
					'value'   => 'fas fa-pencil-alt',
					'library' => 'fa-solid',
				),
			),
			array(
				'label'       => 'DATA COLLECTION',
				'title'       => 'Collecting the right data',
				'description' => 'We implement robust data collection using the most appropriate methods to deliver high-quality, reliable results.',
				'number'      => '03',
				'icon'        => array(
					'value'   => 'fas fa-users',
					'library' => 'fa-solid',
				),
			),
			array(
				'label'       => 'ANALYSIS',
				'title'       => 'From Data to Stories',
				'description' => 'We turn data into direction and complexity into confidence.',
				'number'      => '04',
				'icon'        => array(
					'value'   => 'fas fa-chart-line',
					'library' => 'fa-solid',
				),
			),
			array(
				'label'       => 'IMPACT',
				'title'       => 'Insights to strategic decisions',
				'description' => 'Delivering insights that drive better decisions and measurable impact.',
				'number'      => '05',
				'icon'        => array(
					'value'   => 'fas fa-bullseye',
					'library' => 'fa-solid',
				),
			),
		);
	}

	/**
	 * Steps content.
	 *
	 * @return void
	 */
	private function toaew_content_steps() {
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Process Steps', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'DISCOVER',
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'Collaboration for precision',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'Insightful research begins with identifying the core research and business questions.',
			)
		);

		$repeater->add_control(
			'number',
			array(
				'label'   => esc_html__( 'Number', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '01',
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-search',
					'library' => 'fa-solid',
				),
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->toaew_default_steps(),
				'title_field' => '{{{ label }}} — {{{ title }}}',
			)
		);

		$this->add_control(
			'show_steps',
			array(
				'label'        => esc_html__( 'Show Process Steps', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default value pillars.
	 *
	 * @return array
	 */
	private function toaew_default_values() {
		return array(
			array(
				'title'       => 'COLLABORATIVE PARTNERSHIP',
				'description' => 'We work closely with you to understand what matters most.',
				'icon'        => array(
					'value'   => 'far fa-user',
					'library' => 'fa-regular',
				),
			),
			array(
				'title'       => 'RIGOROUS METHODOLOGY',
				'description' => 'Our proven methods ensure valid, reliable and unbiased results.',
				'icon'        => array(
					'value'   => 'far fa-check-circle',
					'library' => 'fa-regular',
				),
			),
			array(
				'title'       => 'INSIGHTFUL SOLUTIONS',
				'description' => 'We uncover insights that are clear, actionable and tailored to your needs.',
				'icon'        => array(
					'value'   => 'far fa-lightbulb',
					'library' => 'fa-regular',
				),
			),
			array(
				'title'       => 'TRUSTED BY LEADERS',
				'description' => 'Experienced researchers delivering confidence you can rely on.',
				'icon'        => array(
					'value'   => 'fas fa-shield-alt',
					'library' => 'fa-solid',
				),
			),
			array(
				'title'       => 'IMPACTFUL RESULTS',
				'description' => 'Insights that drive better decisions and measurable impact.',
				'icon'        => array(
					'value'   => 'fas fa-chart-bar',
					'library' => 'fa-solid',
				),
			),
		);
	}

	/**
	 * Values content.
	 *
	 * @return void
	 */
	private function toaew_content_values() {
		$this->start_controls_section(
			'section_values',
			array(
				'label' => esc_html__( 'Value Pillars', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'COLLABORATIVE PARTNERSHIP',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => 'We work closely with you to understand what matters most.',
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'far fa-user',
					'library' => 'fa-regular',
				),
			)
		);

		$this->add_control(
			'values',
			array(
				'label'       => esc_html__( 'Values', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->toaew_default_values(),
				'title_field' => '{{{ title }}}',
			)
		);

		$this->add_control(
			'show_values',
			array(
				'label'        => esc_html__( 'Show Value Pillars', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Layout styles.
	 *
	 * @return void
	 */
	private function toaew_style_layout() {
		$this->start_controls_section(
			'section_style_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ji' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'steps_gap',
			array(
				'label'      => esc_html__( 'Steps Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 20 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ji' => '--toaew-ji-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Header styles.
	 *
	 * @return void
	 */
	private function toaew_style_header() {
		$this->start_controls_section(
			'section_style_header',
			array(
				'label' => esc_html__( 'Header', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0f2744',
				'selectors' => toaew_heading_color_selectors( '--toaew-ji-title', '{{WRAPPER}} .toaew-ji', '{{WRAPPER}} .toaew-ji__title' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .toaew-ji__title',
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => esc_html__( 'Subtitle Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#5c6b7a',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-muted', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .toaew-ji__subtitle',
			)
		);

		$this->add_control(
			'primary_color',
			array(
				'label'     => esc_html__( 'Accent / Blue', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0057b8',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-primary', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Steps styles.
	 *
	 * @return void
	 */
	private function toaew_style_steps() {
		$this->start_controls_section(
			'section_style_steps',
			array(
				'label'     => esc_html__( 'Process Steps', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_steps' => 'yes' ),
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => esc_html__( 'Connector Line', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0057b8',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-line', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_control(
			'icon_bg',
			array(
				'label'     => esc_html__( 'Icon Circle', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0057b8',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-icon-bg', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-icon-color', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_control(
			'ring_color',
			array(
				'label'     => esc_html__( 'Dashed Ring', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#7eb3e8',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-ring', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Circle Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 40, 'max' => 96 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 64 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ji' => '--toaew-ji-icon-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'step_label_typography',
				'label'    => esc_html__( 'Label Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-ji__step-label',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'step_title_typography',
				'label'    => esc_html__( 'Title Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-ji__step-title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'step_desc_typography',
				'label'    => esc_html__( 'Description Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-ji__step-desc',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Values styles.
	 *
	 * @return void
	 */
	private function toaew_style_values() {
		$this->start_controls_section(
			'section_style_values',
			array(
				'label'     => esc_html__( 'Value Pillars', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_values' => 'yes' ),
			)
		);

		$this->add_control(
			'values_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#eef4f9',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-values-bg', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_control(
			'values_divider',
			array(
				'label'     => esc_html__( 'Divider', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#cfd8e3',
				'selectors' => toaew_color_var_selectors( '--toaew-ji-values-divider', '{{WRAPPER}} .toaew-ji' ),
			)
		);

		$this->add_responsive_control(
			'values_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ji' => '--toaew-ji-values-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'value_title_typography',
				'label'    => esc_html__( 'Title Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-ji__value-title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'value_desc_typography',
				'label'    => esc_html__( 'Description Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-ji__value-desc',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render icon markup.
	 *
	 * @param array $icon Icon control value.
	 * @return void
	 */
	private function toaew_render_icon( $icon ) {
		if ( empty( $icon['value'] ) ) {
			return;
		}

		\Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );

		$title    = isset( $settings['title'] ) ? $settings['title'] : '';
		$subtitle = isset( $settings['subtitle'] ) ? $settings['subtitle'] : '';
		$show_lines = ( 'yes' === ( $settings['show_subtitle_lines'] ?? 'yes' ) );
		$show_steps = ( 'yes' === ( $settings['show_steps'] ?? 'yes' ) );
		$show_values = ( 'yes' === ( $settings['show_values'] ?? 'yes' ) );
		$steps    = ! empty( $settings['steps'] ) && is_array( $settings['steps'] ) ? $settings['steps'] : array();
		$values   = ! empty( $settings['values'] ) && is_array( $settings['values'] ) ? $settings['values'] : array();

		$allowed_title = array(
			'strong' => array(),
			'b'      => array(),
			'em'     => array(),
			'i'      => array(),
			'br'     => array(),
			'span'   => array( 'class' => true ),
		);

		// Colors are written by the controls' Elementor selectors; repeating
		// them inline would override live edits in the editor.
		$style = array();

		if ( $show_steps && ! empty( $steps ) ) {
			$style[] = '--toaew-ji-steps:' . count( $steps );
		}
		if ( $show_values && ! empty( $values ) ) {
			$style[] = '--toaew-ji-values:' . count( $values );
		}

		$this->add_render_attribute(
			'root',
			array(
				'class' => 'toaew-ji',
				'style' => implode( ';', $style ) . ( $style ? ';' : '' ),
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<?php if ( '' !== $title || '' !== $subtitle ) : ?>
				<header class="toaew-ji__header">
					<?php if ( '' !== $title ) : ?>
						<?php $title_tag = toaew_heading_tag( $settings['title_tag'] ?? 'h2' ); ?>
						<<?php echo esc_attr( $title_tag ); ?> class="toaew-ji__title"><?php echo wp_kses( $title, $allowed_title ); ?></<?php echo esc_attr( $title_tag ); ?>>
					<?php endif; ?>

					<?php if ( '' !== $subtitle ) : ?>
						<div class="toaew-ji__subtitle-row">
							<?php if ( $show_lines ) : ?>
								<span class="toaew-ji__subtitle-line" aria-hidden="true"></span>
							<?php endif; ?>
							<p class="toaew-ji__subtitle"><?php echo esc_html( $subtitle ); ?></p>
							<?php if ( $show_lines ) : ?>
								<span class="toaew-ji__subtitle-line" aria-hidden="true"></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</header>
			<?php endif; ?>

			<?php if ( $show_steps && ! empty( $steps ) ) : ?>
				<ol class="toaew-ji__steps">
					<?php foreach ( $steps as $step ) : ?>
						<?php
						$label = isset( $step['label'] ) ? $step['label'] : '';
						$stitle = isset( $step['title'] ) ? $step['title'] : '';
						$desc  = isset( $step['description'] ) ? $step['description'] : '';
						$num   = isset( $step['number'] ) ? $step['number'] : '';
						$icon  = isset( $step['icon'] ) ? $step['icon'] : array();
						?>
						<li class="toaew-ji__step">
							<div class="toaew-ji__step-copy">
								<?php if ( '' !== $label ) : ?>
									<p class="toaew-ji__step-label"><?php echo esc_html( $label ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $stitle ) : ?>
									<p class="toaew-ji__step-title"><?php echo esc_html( $stitle ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $desc ) : ?>
									<p class="toaew-ji__step-desc"><?php echo esc_html( $desc ); ?></p>
								<?php endif; ?>
							</div>
							<div class="toaew-ji__step-track">
								<div class="toaew-ji__icon-wrap">
									<span class="toaew-ji__icon-ring" aria-hidden="true"></span>
									<span class="toaew-ji__icon-ring toaew-ji__icon-ring--inner" aria-hidden="true"></span>
									<span class="toaew-ji__icon">
										<?php $this->toaew_render_icon( $icon ); ?>
									</span>
								</div>
								<?php if ( '' !== $num ) : ?>
									<span class="toaew-ji__step-num"><?php echo esc_html( $num ); ?></span>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>

			<?php if ( $show_values && ! empty( $values ) ) : ?>
				<ul class="toaew-ji__values">
					<?php foreach ( $values as $value ) : ?>
						<?php
						$vtitle = isset( $value['title'] ) ? $value['title'] : '';
						$vdesc  = isset( $value['description'] ) ? $value['description'] : '';
						$vicon  = isset( $value['icon'] ) ? $value['icon'] : array();
						?>
						<li class="toaew-ji__value">
							<?php if ( ! empty( $vicon['value'] ) ) : ?>
								<span class="toaew-ji__value-icon" aria-hidden="true">
									<?php $this->toaew_render_icon( $vicon ); ?>
								</span>
							<?php endif; ?>
							<?php if ( '' !== $vtitle ) : ?>
								<p class="toaew-ji__value-title"><?php echo esc_html( $vtitle ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $vdesc ) : ?>
								<p class="toaew-ji__value-desc"><?php echo esc_html( $vdesc ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php
	}
}
