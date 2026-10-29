<?php
/**
 * Widget: TOS Case Study Slider
 *
 * Tabbed case-study cards with logo, description, stats, CTA,
 * feature image, and a sliding pill tab switcher.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Case Study Showcase widget.
 */
class TOAEW_Widget_Case_Study_Showcase extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-case-study-showcase', 'registered' ) ) {
			wp_register_style(
				'toaew-case-study-showcase',
				TOAEW_PLUGIN_URL . 'assets/css/case-study-showcase.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-case-study-showcase', 'registered' ) ) {
			wp_register_script(
				'toaew-case-study-showcase',
				TOAEW_PLUGIN_URL . 'assets/js/case-study-showcase.js',
				array( 'jquery', 'elementor-frontend' ),
				TOAEW_VERSION,
				true
			);
		}
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-case-study-showcase';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Case Study Slider', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-slides';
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
		return array( 'case study', 'showcase', 'tabs', 'slider', 'stats', 'techoven', 'tos', 'case', 'study' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-case-study-showcase' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-case-study-showcase' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_header();
		$this->toaew_content_slides();
		$this->toaew_style_wrapper();
		$this->toaew_style_card();
		$this->toaew_style_tabs();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Card', 'techoven-aew' ), 'selector' => '.toaew-cstudy__card' ),
				'tab' => array( 'type' => 'text', 'label' => esc_html__( 'Tabs', 'techoven-aew' ), 'selector' => '.toaew-cstudy__item-label', 'box' => true ),
				'logo' => array( 'type' => 'image', 'label' => esc_html__( 'Logo', 'techoven-aew' ), 'selector' => '.toaew-cstudy__logo img' ),
				'logotext' => array( 'type' => 'text', 'label' => esc_html__( 'Logo Text', 'techoven-aew' ), 'selector' => '.toaew-cstudy__logo-text' ),
				'heading' => array( 'type' => 'text', 'label' => esc_html__( 'Heading', 'techoven-aew' ), 'selector' => '.toaew-cstudy__heading', 'align' => true ),
				'desc' => array( 'type' => 'text', 'label' => esc_html__( 'Description', 'techoven-aew' ), 'selector' => '.toaew-cstudy__desc', 'align' => true ),
				'stat' => array( 'type' => 'box', 'label' => esc_html__( 'Stat Boxes', 'techoven-aew' ), 'selector' => '.toaew-cstudy__stat' ),
				'statv' => array( 'type' => 'text', 'label' => esc_html__( 'Stat Value', 'techoven-aew' ), 'selector' => '.toaew-cstudy__stat-value' ),
				'statl' => array( 'type' => 'text', 'label' => esc_html__( 'Stat Label', 'techoven-aew' ), 'selector' => '.toaew-cstudy__stat-label' ),
				'cta' => array( 'type' => 'button', 'label' => esc_html__( 'Button', 'techoven-aew' ), 'selector' => '.toaew-cstudy__cta-wrap a' ),
				'media' => array( 'type' => 'image', 'label' => esc_html__( 'Image', 'techoven-aew' ), 'selector' => '.toaew-cstudy__media img', 'size' => false ),
			)
		);
	}

	/**
	 * Section heading controls.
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
			'show_heading',
			array(
				'label'        => esc_html__( 'Show Heading', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'     => esc_html__( 'Heading', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Built for teams at every scale', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'show_heading' => 'yes' ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
				'condition' => array( 'show_heading' => 'yes' ),
			)
		);

		$this->add_control(
			'default_slide',
			array(
				'label'   => esc_html__( 'Default Active Slide', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 10,
				'step'    => 1,
				'default' => 1,
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Auto Advance', 'techoven-aew' ),
				'description'  => esc_html__( 'Progress bar fills, then advances to the next slide.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'On', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Off', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'autoplay_duration',
			array(
				'label'      => esc_html__( 'Load Duration (seconds)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::NUMBER,
				'min'        => 3,
				'max'        => 60,
				'step'       => 1,
				'default'    => 8,
				'condition'  => array( 'autoplay' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default slide data.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_slides() {
		$placeholder = \Elementor\Utils::get_placeholder_image_src();

		return array(
			array(
				'tab_label'      => 'Acme',
				'logo'           => array( 'url' => '' ),
				'logo_text'      => 'Acme',
				'description'    => esc_html__( 'Acme is a consumer app for students. Describe the challenge, what you built, and the outcome for this client here.', 'techoven-aew' ),
				'stat_1_value'   => '140k+',
				'stat_1_label'   => esc_html__( 'active users', 'techoven-aew' ),
				'stat_2_value'   => '4M+',
				'stat_2_label'   => esc_html__( 'messages processed', 'techoven-aew' ),
				'cta_text'       => esc_html__( 'Visit', 'techoven-aew' ),
				'cta_link'       => array( 'url' => '#', 'is_external' => false, 'nofollow' => false ),
				'feature_image'  => array( 'url' => $placeholder ),
				'accent_color'   => '#CE1696',
				'media_bg_color' => '#F2CBE6',
				'content_bg'     => '#0A0A0A',
			),
			array(
				'tab_label'      => 'Northwind',
				'logo'           => array( 'url' => '' ),
				'logo_text'      => 'Northwind',
				'description'    => esc_html__( 'Northwind is a subscription product. Summarise the project and the measurable results you delivered for this client.', 'techoven-aew' ),
				'stat_1_value'   => '85%',
				'stat_1_label'   => esc_html__( 'week 4 retention', 'techoven-aew' ),
				'stat_2_value'   => '50k+',
				'stat_2_label'   => esc_html__( 'followers', 'techoven-aew' ),
				'cta_text'       => esc_html__( 'Visit', 'techoven-aew' ),
				'cta_link'       => array( 'url' => '#', 'is_external' => false, 'nofollow' => false ),
				'feature_image'  => array( 'url' => $placeholder ),
				'accent_color'   => '#C8A46E',
				'media_bg_color' => '#D4B896',
				'content_bg'     => '#141210',
			),
			array(
				'tab_label'      => 'Globex',
				'logo'           => array( 'url' => '' ),
				'logo_text'      => 'Globex',
				'description'    => esc_html__( 'Globex is a fintech assistant. Explain how your team helped them launch and what changed as a result.', 'techoven-aew' ),
				'stat_1_value'   => '$1.4M',
				'stat_1_label'   => esc_html__( 'Pre-seed Raised', 'techoven-aew' ),
				'stat_2_value'   => '',
				'stat_2_label'   => '',
				'cta_text'       => esc_html__( 'Visit', 'techoven-aew' ),
				'cta_link'       => array( 'url' => '#', 'is_external' => false, 'nofollow' => false ),
				'feature_image'  => array( 'url' => $placeholder ),
				'accent_color'   => '#2563EB',
				'media_bg_color' => '#BFDBFE',
				'content_bg'     => '#0A0F1A',
			),
		);
	}

	/**
	 * Slides repeater.
	 *
	 * @return void
	 */
	private function toaew_content_slides() {
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'tab_label',
			array(
				'label'   => esc_html__( 'Tab Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Client', 'techoven-aew' ),
			)
		);

		$repeater->add_control(
			'logo',
			array(
				'label' => esc_html__( 'Logo Image', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'logo_text',
			array(
				'label'       => esc_html__( 'Logo Text (fallback)', 'techoven-aew' ),
				'description' => esc_html__( 'Shown when no logo image is set.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Case study description goes here.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'stat_1_value',
			array(
				'label'   => esc_html__( 'Stat 1 Value', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '140k+',
			)
		);

		$repeater->add_control(
			'stat_1_label',
			array(
				'label'   => esc_html__( 'Stat 1 Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'active users', 'techoven-aew' ),
			)
		);

		$repeater->add_control(
			'stat_2_value',
			array(
				'label'   => esc_html__( 'Stat 2 Value', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '4M+',
			)
		);

		$repeater->add_control(
			'stat_2_label',
			array(
				'label'   => esc_html__( 'Stat 2 Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'messages processed', 'techoven-aew' ),
			)
		);

		$repeater->add_control(
			'cta_text',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Visit', 'techoven-aew' ),
			)
		);

		$repeater->add_control(
			'cta_link',
			array(
				'label'   => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'default' => array(
					'url'         => '#',
					'is_external' => true,
					'nofollow'    => true,
				),
			)
		);

		$repeater->add_control(
			'feature_image',
			array(
				'label' => esc_html__( 'Feature Image', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'accent_color',
			array(
				'label'   => esc_html__( 'Accent Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#CE1696',
			)
		);

		$repeater->add_control(
			'media_bg_color',
			array(
				'label'   => esc_html__( 'Media Panel Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#F2CBE6',
			)
		);

		$repeater->add_control(
			'content_bg',
			array(
				'label'   => esc_html__( 'Content Panel Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#0A0A0A',
			)
		);

		$this->start_controls_section(
			'section_slides',
			array(
				'label' => esc_html__( 'Slides', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'slides',
			array(
				'label'       => esc_html__( 'Case Studies', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ tab_label }}}',
				'default'     => $this->toaew_default_slides(),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Wrapper style controls.
	 *
	 * @return void
	 */
	private function toaew_style_wrapper() {
		$this->start_controls_section(
			'section_style_wrapper',
			array(
				'label' => esc_html__( 'Wrapper', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'wrap_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => toaew_color_var_selectors( '--toaew-cstudy-wrap-bg', '{{WRAPPER}} .toaew-cstudy' ),
			)
		);

		$this->add_responsive_control(
			'wrap_padding',
			array(
				'label'          => esc_html__( 'Section Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em', 'rem', '%' ),
				'default'        => array(
					'top'      => '2',
					'right'    => '2',
					'bottom'   => '2',
					'left'     => '2',
					'unit'     => 'rem',
					'isLinked' => true,
				),
				'tablet_default' => array(
					'top'      => '2',
					'right'    => '1.25',
					'bottom'   => '2',
					'left'     => '1.25',
					'unit'     => 'rem',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => '3',
					'right'    => '1',
					'bottom'   => '3',
					'left'     => '1',
					'unit'     => 'rem',
					'isLinked' => false,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cstudy' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'label'    => esc_html__( 'Heading Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-cstudy__heading',
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => toaew_heading_color_selectors( '--toaew-cstudy-heading-color', '{{WRAPPER}} .toaew-cstudy', '{{WRAPPER}} .toaew-cstudy__heading' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Card style controls.
	 *
	 * @return void
	 */
	private function toaew_style_card() {
		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_border_color',
			array(
				'label'   => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#FFFFFF',
				'selectors'   => toaew_color_var_selectors( '--toaew-cstudy-card-border', '{{WRAPPER}} .toaew-cstudy' ),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'rem', 'size' => 2 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cstudy' => '--toaew-cstudy-card-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'body_padding',
			array(
				'label'          => esc_html__( 'Content Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em', 'rem' ),
				'default'        => array(
					'top'      => '2.5',
					'right'    => '2.5',
					'bottom'   => '2.5',
					'left'     => '2.5',
					'unit'     => 'rem',
					'isLinked' => true,
				),
				'mobile_default' => array(
					'top'      => '1.5',
					'right'    => '1.5',
					'bottom'   => '1.5',
					'left'     => '1.5',
					'unit'     => 'rem',
					'isLinked' => true,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cstudy' => '--toaew-cstudy-body-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'body_gap',
			array(
				'label'          => esc_html__( 'Content Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array(
					'px'  => array( 'min' => 8, 'max' => 64 ),
					'rem' => array( 'min' => 0.5, 'max' => 4, 'step' => 0.05 ),
				),
				'default'        => array( 'unit' => 'rem', 'size' => 1.75 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 1.25 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cstudy' => '--toaew-cstudy-body-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'logo_max_width',
			array(
				'label'          => esc_html__( 'Logo Max Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array(
					'px'  => array( 'min' => 40, 'max' => 320 ),
					'rem' => array( 'min' => 4, 'max' => 16, 'step' => 0.25 ),
				),
				'default'        => array( 'unit' => 'rem', 'size' => 10 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 8 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cstudy' => '--toaew-cstudy-logo-max-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_min_height',
			array(
				'label'          => esc_html__( 'Media Min Height', 'techoven-aew' ),
				'description'    => esc_html__( 'Used when the card stacks (tablet/mobile). Leave empty on desktop to fill the column.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem', 'vh' ),
				'range'          => array(
					'px'  => array( 'min' => 120, 'max' => 600 ),
					'rem' => array( 'min' => 8, 'max' => 40, 'step' => 0.25 ),
					'vh'  => array( 'min' => 15, 'max' => 70 ),
				),
				'tablet_default' => array( 'unit' => 'rem', 'size' => 18 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 14 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cstudy' => '--toaew-cstudy-media-min-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Description Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.55)',
				'selectors' => toaew_color_var_selectors( '--toaew-cstudy-desc-color', '{{WRAPPER}} .toaew-cstudy' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'label'    => esc_html__( 'Description Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-cstudy__desc',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tab bar style controls.
	 *
	 * @return void
	 */
	private function toaew_style_tabs() {
		$this->start_controls_section(
			'section_style_tabs',
			array(
				'label' => esc_html__( 'Load Indicator', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'tabs_bg',
			array(
				'label'   => esc_html__( 'Tab Bar Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#1a1a1a',
				'selectors'   => toaew_color_var_selectors( '--toaew-cstudy-tabs-bg', '{{WRAPPER}} .toaew-cstudy' ),
			)
		);

		$this->add_control(
			'tab_indicator_color',
			array(
				'label'     => esc_html__( 'Progress Fill', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array(
					'{{WRAPPER}} .toaew-cstudy__item-fill' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'loader_track_color',
			array(
				'label'     => esc_html__( 'Progress Track', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#444444',
				'selectors' => array(
					'{{WRAPPER}} .toaew-cstudy__loader-item.is-loading .toaew-cstudy__item-shell' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'loader_dot_color',
			array(
				'label'     => esc_html__( 'Pill Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#333333',
				'selectors' => array(
					'{{WRAPPER}} .toaew-cstudy__loader-item:not(.is-loading) .toaew-cstudy__item-shell' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'loader_gap',
			array(
				'label'          => esc_html__( 'Loader Item Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 2, 'max' => 24 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 6 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cstudy' => '--toaew-cstudy-loader-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build per-slide inline style.
	 *
	 * @param array $slide Slide settings.
	 * @return string
	 */
	private function toaew_slide_style( $slide ) {
		$vars = array();

		$accent = toaew_resolve_color( $slide, 'accent_color' );
		if ( '' !== $accent ) {
			$vars[] = '--toaew-cstudy-accent:' . $accent;
		}
		$media_bg = toaew_resolve_color( $slide, 'media_bg_color' );
		if ( '' !== $media_bg ) {
			$vars[] = '--toaew-cstudy-media-bg:' . $media_bg;
		}
		$content_bg = toaew_resolve_color( $slide, 'content_bg' );
		if ( '' !== $content_bg ) {
			$vars[] = '--toaew-cstudy-content-bg:' . $content_bg;
		}

		return implode( ';', $vars );
	}

	/**
	 * Render logo block.
	 *
	 * @param array $slide Slide settings.
	 * @return void
	 */
	private function toaew_render_logo( $slide ) {
		$logo_url = ( isset( $slide['logo']['url'] ) && '' !== $slide['logo']['url'] ) ? $slide['logo']['url'] : '';

		if ( '' !== $logo_url ) {
			?>
			<div class="toaew-cstudy__logo">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $slide['tab_label'] ); ?>" loading="lazy" decoding="async">
			</div>
			<?php
			return;
		}

		if ( ! empty( $slide['logo_text'] ) ) {
			?>
			<div class="toaew-cstudy__logo toaew-cstudy__logo--text">
				<span class="toaew-cstudy__logo-text"><?php echo esc_html( $slide['logo_text'] ); ?></span>
			</div>
			<?php
		}
	}

	/**
	 * Render stats block.
	 *
	 * @param array $slide Slide settings.
	 * @return void
	 */
	private function toaew_render_stats( $slide ) {
		$stats = array();

		if ( ! empty( $slide['stat_1_value'] ) ) {
			$stats[] = array(
				'value' => $slide['stat_1_value'],
				'label' => isset( $slide['stat_1_label'] ) ? $slide['stat_1_label'] : '',
			);
		}

		if ( ! empty( $slide['stat_2_value'] ) ) {
			$stats[] = array(
				'value' => $slide['stat_2_value'],
				'label' => isset( $slide['stat_2_label'] ) ? $slide['stat_2_label'] : '',
			);
		}

		if ( empty( $stats ) ) {
			return;
		}
		?>
		<div class="toaew-cstudy__stats">
			<?php foreach ( $stats as $stat ) : ?>
				<div class="toaew-cstudy__stat">
					<span class="toaew-cstudy__stat-value"><?php echo esc_html( $stat['value'] ); ?></span>
					<?php if ( '' !== $stat['label'] ) : ?>
						<span class="toaew-cstudy__stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render CTA button.
	 *
	 * @param array $slide Slide settings.
	 * @param int   $index Slide index.
	 * @return void
	 */
	private function toaew_render_cta( $slide, $index ) {
		if ( empty( $slide['cta_text'] ) ) {
			return;
		}

		$key = 'cta_' . $index;
		$this->add_render_attribute( $key, 'class', 'toaew-cstudy__cta' );

		if ( ! empty( $slide['cta_link']['url'] ) ) {
			$this->add_link_attributes( $key, $slide['cta_link'] );
		}
		?>
		<div class="toaew-cstudy__cta-wrap">
			<a <?php echo $this->get_render_attribute_string( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php echo esc_html( $slide['cta_text'] ); ?>
			</a>
		</div>
		<?php
	}

	/**
	 * Render one slide panel.
	 *
	 * @param array $slide Slide settings.
	 * @param int   $index Zero-based index.
	 * @param bool  $active Whether this slide is active.
	 * @return void
	 */
	private function toaew_render_panel( $slide, $index, $active ) {
		$panel_class = 'toaew-cstudy__panel';
		if ( $active ) {
			$panel_class .= ' is-active';
		}

		$style = $this->toaew_slide_style( $slide );
		$img   = ( isset( $slide['feature_image']['url'] ) && '' !== $slide['feature_image']['url'] ) ? $slide['feature_image']['url'] : '';
		?>
		<div
			class="<?php echo esc_attr( $panel_class ); ?>"
			data-index="<?php echo esc_attr( (string) $index ); ?>"
			role="tabpanel"
			id="toaew-cstudy-panel-<?php echo esc_attr( $this->get_id() . '-' . $index ); ?>"
			aria-labelledby="toaew-cstudy-tab-<?php echo esc_attr( $this->get_id() . '-' . $index ); ?>"
			aria-hidden="<?php echo $active ? 'false' : 'true'; ?>"
			<?php echo '' !== $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>
		>
			<div class="toaew-cstudy__card">
				<div class="toaew-cstudy__body">
					<?php $this->toaew_render_logo( $slide ); ?>
					<?php if ( ! empty( $slide['description'] ) ) : ?>
						<p class="toaew-cstudy__desc"><?php echo esc_html( $slide['description'] ); ?></p>
					<?php endif; ?>
					<?php $this->toaew_render_stats( $slide ); ?>
					<?php $this->toaew_render_cta( $slide, $index ); ?>
				</div>
				<?php if ( '' !== $img ) : ?>
					<div class="toaew-cstudy__media">
						<img
							src="<?php echo esc_url( $img ); ?>"
							alt="<?php echo esc_attr( $slide['tab_label'] ); ?>"
							loading="lazy"
							decoding="async"
						>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings   = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$slides     = is_array( $settings['slides'] ) ? $settings['slides'] : array();
		$raw_slides = $this->get_settings( 'slides' );

		if ( is_array( $raw_slides ) ) {
			foreach ( $slides as $index => &$slide ) {
				if ( isset( $raw_slides[ $index ]['__globals__'] ) && is_array( $raw_slides[ $index ]['__globals__'] ) ) {
					$slide['__globals__'] = $raw_slides[ $index ]['__globals__'];
				}
			}
			unset( $slide );
		}

		if ( empty( $slides ) ) {
			return;
		}

		$count  = count( $slides );
		$active = max( 0, min( $count - 1, (int) $settings['default_slide'] - 1 ) );

		$this->add_render_attribute( 'wrapper', 'class', 'toaew-cstudy' );
		$this->add_render_attribute( 'wrapper', 'data-active', (string) $active );

		?>
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( 'yes' === $settings['show_heading'] && ! empty( $settings['heading'] ) ) : ?>
				<?php $heading_tag = toaew_heading_tag( $settings['heading_tag'] ?? 'h2' ); ?>
				<<?php echo esc_attr( $heading_tag ); ?> class="toaew-cstudy__heading"><?php echo esc_html( $settings['heading'] ); ?></<?php echo esc_attr( $heading_tag ); ?>>
			<?php endif; ?>

			<div class="toaew-cstudy__stage">
				<?php foreach ( $slides as $index => $slide ) : ?>
					<?php $this->toaew_render_panel( $slide, $index, $index === $active ); ?>
				<?php endforeach; ?>
			</div>

			<?php if ( $count > 1 ) : ?>
				<?php
				$autoplay_ms = 'yes' === $settings['autoplay']
					? max( 3, (int) $settings['autoplay_duration'] ) * 1000
					: 0;
				$load_ms     = $autoplay_ms > 0 ? $autoplay_ms : 0;
				$loader_label = ( 'yes' === $settings['show_heading'] && ! empty( $settings['heading'] ) )
					? $settings['heading']
					: esc_html__( 'Case studies', 'techoven-aew' );
				?>
				<div class="toaew-cstudy__loader-wrap">
					<div
						class="toaew-cstudy__loader"
						role="tablist"
						aria-label="<?php echo esc_attr( $loader_label ); ?>"
						data-autoplay-ms="<?php echo esc_attr( (string) $autoplay_ms ); ?>"
						<?php if ( $load_ms > 0 ) : ?>
							style="--toaew-cstudy-load-ms: <?php echo esc_attr( (string) $load_ms ); ?>ms;"
						<?php endif; ?>
					>
						<div class="toaew-cstudy__loader-items">
							<?php foreach ( $slides as $index => $slide ) : ?>
								<?php
								$tab_label = ! empty( $slide['tab_label'] ) ? $slide['tab_label'] : sprintf(
									/* translators: %d: slide number */
									esc_html__( 'Slide %d', 'techoven-aew' ),
									$index + 1
								);
								$item_class = 'toaew-cstudy__loader-item';
								if ( $index === $active ) {
									$item_class .= ' is-active';
									if ( $load_ms > 0 ) {
										$item_class .= ' is-loading';
									}
								}
								?>
								<button
									type="button"
									class="<?php echo esc_attr( $item_class ); ?>"
									role="tab"
									id="toaew-cstudy-tab-<?php echo esc_attr( $this->get_id() . '-' . $index ); ?>"
									aria-controls="toaew-cstudy-panel-<?php echo esc_attr( $this->get_id() . '-' . $index ); ?>"
									aria-selected="<?php echo $index === $active ? 'true' : 'false'; ?>"
									tabindex="<?php echo $index === $active ? '0' : '-1'; ?>"
									data-index="<?php echo esc_attr( (string) $index ); ?>"
								>
									<span class="toaew-cstudy__item-shell">
										<span class="toaew-cstudy__item-fill" aria-hidden="true"></span>
										<span class="toaew-cstudy__item-label"><?php echo esc_html( $tab_label ); ?></span>
									</span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
