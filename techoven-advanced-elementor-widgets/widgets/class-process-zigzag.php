<?php
/**
 * Widget: TO Process Zigzag
 *
 * Alternating “How it works” steps: numbered text + media card with glow blob,
 * optional CTA, and a wavy connector line between steps.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process Zigzag widget.
 */
class TOAEW_Widget_Process_Zigzag extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-process-zigzag', 'registered' ) ) {
			wp_register_style(
				'toaew-process-zigzag',
				TOAEW_PLUGIN_URL . 'assets/css/process-zigzag.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-process-zigzag', 'registered' ) ) {
			wp_register_script(
				'toaew-process-zigzag',
				TOAEW_PLUGIN_URL . 'assets/js/process-zigzag.js',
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
		return 'toaew-process-zigzag';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TO Process Zigzag', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-navigator';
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
		return array( 'process', 'how it works', 'steps', 'zigzag', 'timeline', 'techoven' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-process-zigzag' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-process-zigzag' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_steps();
		$this->toaew_content_settings();
		$this->toaew_style_layout();
		$this->toaew_style_number();
		$this->toaew_style_text();
		$this->toaew_style_media();
		$this->toaew_style_button();
		$this->toaew_style_connector();
	}

	/**
	 * Default steps matching the reference.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_steps() {
		return array(
			array(
				'step_number'  => '1',
				'step_title'   => esc_html__( 'Share your hiring needs', 'techoven-aew' ),
				'step_desc'    => esc_html__( 'Tell us about your team, roles, and the skills that matter — we turn that into clear opportunities.', 'techoven-aew' ),
				'blob_color_1' => '#ff4d8d',
				'blob_color_2' => '#ff8a4c',
				'show_button'  => '',
				'media_side'   => 'auto',
			),
			array(
				'step_number'  => '2',
				'step_title'   => esc_html__( 'Get warm introductions', 'techoven-aew' ),
				'step_desc'    => esc_html__( 'Your network surfaces trusted people who already know the right candidates — no cold outreach.', 'techoven-aew' ),
				'blob_color_1' => '#60a5fa',
				'blob_color_2' => '#a78bfa',
				'show_button'  => '',
				'media_side'   => 'auto',
			),
			array(
				'step_number'  => '3',
				'step_title'   => esc_html__( 'Hire with confidence', 'techoven-aew' ),
				'step_desc'    => esc_html__( 'Meet pre-vetted fits, move faster, and build the team you actually need.', 'techoven-aew' ),
				'blob_color_1' => '#f472b6',
				'blob_color_2' => '#c084fc',
				'show_button'  => 'yes',
				'button_text'  => esc_html__( 'Request access', 'techoven-aew' ),
				'media_side'   => 'auto',
			),
		);
	}

	/**
	 * Steps repeater.
	 *
	 * @return void
	 */
	private function toaew_content_steps() {
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Steps', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'step_number',
			array(
				'label'   => esc_html__( 'Number', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '1',
			)
		);

		$repeater->add_control(
			'step_title',
			array(
				'label'       => esc_html__( 'Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Step title', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'step_desc',
			array(
				'label'   => esc_html__( 'Paragraph', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Describe this step.', 'techoven-aew' ),
				'rows'    => 4,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'step_image',
			array(
				'label'   => esc_html__( 'Card Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'blob_color_1',
			array(
				'label'   => esc_html__( 'Blob Color 1', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ff4d8d',
			)
		);

		$repeater->add_control(
			'blob_color_2',
			array(
				'label'   => esc_html__( 'Blob Color 2', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#a78bfa',
			)
		);

		$repeater->add_control(
			'media_side',
			array(
				'label'   => esc_html__( 'Media Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto'  => esc_html__( 'Auto (alternate)', 'techoven-aew' ),
					'left'  => esc_html__( 'Media Left', 'techoven-aew' ),
					'right' => esc_html__( 'Media Right', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'show_button',
			array(
				'label'        => esc_html__( 'Show Button', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Request access', 'techoven-aew' ),
				'condition' => array( 'show_button' => 'yes' ),
			)
		);

		$repeater->add_control(
			'button_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'default'   => array( 'url' => '#' ),
				'condition' => array( 'show_button' => 'yes' ),
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->toaew_default_steps(),
				'title_field' => '{{{ step_number }}} — {{{ step_title }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Global settings.
	 *
	 * @return void
	 */
	private function toaew_content_settings() {
		$this->start_controls_section(
			'section_settings',
			array(
				'label' => esc_html__( 'Settings', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_connector',
			array(
				'label'        => esc_html__( 'Show Connector Line', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => array(
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'div' => 'div',
				),
			)
		);

		$this->add_control(
			'image_fit',
			array(
				'label'     => esc_html__( 'Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Cover', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain', 'techoven-aew' ),
					'fill'    => esc_html__( 'Fill', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-fit: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Layout style.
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
			'steps_gap',
			array(
				'label'          => esc_html__( 'Steps Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 24,
						'max' => 160,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 72,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 48,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 36,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'columns_gap',
			array(
				'label'      => esc_html__( 'Columns Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 16,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 48,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-col-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Number badge style.
	 *
	 * @return void
	 */
	private function toaew_style_number() {
		$this->start_controls_section(
			'section_style_number',
			array(
				'label' => esc_html__( 'Number', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'number_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#1a1a2e',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-num', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_control(
			'number_border',
			array(
				'label'     => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#d1d5db',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-num-border', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_responsive_control(
			'number_size',
			array(
				'label'      => esc_html__( 'Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 28,
						'max' => 64,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 36,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-num-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'number_typography',
				'selector' => '{{WRAPPER}} .toaew-pz__number',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Title + paragraph styles.
	 *
	 * @return void
	 */
	private function toaew_style_text() {
		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_heading',
			array(
				'label' => esc_html__( 'Heading', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-title', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .toaew-pz__title',
			)
		);

		$this->add_control(
			'desc_heading',
			array(
				'label'     => esc_html__( 'Paragraph', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#6b7280',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-desc', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'selector' => '{{WRAPPER}} .toaew-pz__desc',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Media card + blob styles.
	 *
	 * @return void
	 */
	private function toaew_style_media() {
		$this->start_controls_section(
			'section_style_media',
			array(
				'label' => esc_html__( 'Media Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Card Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-card-bg', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Card Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 48,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 24,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-card-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_min_height',
			array(
				'label'          => esc_html__( 'Card Min Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 180,
						'max' => 520,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 320,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 280,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 240,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-card-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-pz__card',
			)
		);

		$this->add_control(
			'blob_blur',
			array(
				'label'      => esc_html__( 'Blob Blur', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 48,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-blob-blur: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * CTA button styles.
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

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-btn-bg', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-btn-color', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .toaew-pz__btn',
			)
		);

		$this->add_responsive_control(
			'btn_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 999,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pz__btn' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Connector line styles.
	 *
	 * @return void
	 */
	private function toaew_style_connector() {
		$this->start_controls_section(
			'section_style_connector',
			array(
				'label'     => esc_html__( 'Connector Line', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_connector' => 'yes' ),
			)
		);

		$this->add_control(
			'line_style',
			array(
				'label'     => esc_html__( 'Line Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'elbow',
				'options'   => array(
					'elbow' => esc_html__( 'Rounded elbow (card to card)', 'techoven-aew' ),
					'scurve' => esc_html__( 'Smooth S-curve', 'techoven-aew' ),
				),
				'condition' => array( 'show_connector' => 'yes' ),
			)
		);

		$this->add_control(
			'line_color_1',
			array(
				'label'     => esc_html__( 'Gradient Start', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#60a5fa',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-line-1', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_control(
			'line_color_2',
			array(
				'label'     => esc_html__( 'Gradient End', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#f472b6',
				'selectors' => toaew_color_var_selectors( '--toaew-pz-line-2', '{{WRAPPER}} .toaew-pz' ),
			)
		);

		$this->add_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Stroke Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 1,
						'max' => 6,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 2,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pz' => '--toaew-pz-line-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Resolve media side for a step.
	 *
	 * @param array $step  Step settings.
	 * @param int   $index Zero-based index.
	 * @return string left|right
	 */
	private function toaew_resolve_side( array $step, $index ) {
		$side = isset( $step['media_side'] ) ? $step['media_side'] : 'auto';

		if ( 'left' === $side || 'right' === $side ) {
			return $side;
		}

		// Auto: even = media left, odd = media right (matches reference).
		return ( 0 === $index % 2 ) ? 'left' : 'right';
	}

	/**
	 * Render one step.
	 *
	 * @param array  $step  Step data.
	 * @param int    $index Index.
	 * @param string $tag   Heading tag.
	 * @param string $fit   Object-fit.
	 * @return void
	 */
	private function toaew_render_step( array $step, $index, $tag, $fit ) {
		$side   = $this->toaew_resolve_side( $step, $index );
		$number = isset( $step['step_number'] ) ? $step['step_number'] : (string) ( $index + 1 );
		$title  = isset( $step['step_title'] ) ? $step['step_title'] : '';
		$desc   = isset( $step['step_desc'] ) ? $step['step_desc'] : '';
		$image  = isset( $step['step_image']['url'] ) ? $step['step_image']['url'] : '';
		$alt    = ! empty( $step['step_image']['alt'] ) ? $step['step_image']['alt'] : $title;

		$blob_1 = ! empty( $step['blob_color_1'] ) ? $step['blob_color_1'] : '#ff4d8d';
		$blob_2 = ! empty( $step['blob_color_2'] ) ? $step['blob_color_2'] : '#a78bfa';

		$btn_key = 'btn_' . $index;
		$show_btn = ( 'yes' === ( $step['show_button'] ?? '' ) );

		if ( $show_btn && ! empty( $step['button_link']['url'] ) ) {
			$this->add_link_attributes( $btn_key, $step['button_link'] );
		}
		$this->add_render_attribute( $btn_key, 'class', 'toaew-pz__btn' );

		$style = sprintf(
			'--toaew-pz-blob-1:%1$s;--toaew-pz-blob-2:%2$s;--toaew-pz-fit:%3$s;',
			esc_attr( $blob_1 ),
			esc_attr( $blob_2 ),
			esc_attr( $fit )
		);
		?>
		<div class="toaew-pz__step toaew-pz__step--media-<?php echo esc_attr( $side ); ?>" style="<?php echo esc_attr( $style ); ?>">
			<div class="toaew-pz__media">
				<span class="toaew-pz__blob" aria-hidden="true"></span>
				<div class="toaew-pz__card">
					<?php if ( $image ) : ?>
						<img
							class="toaew-pz__img"
							src="<?php echo esc_url( $image ); ?>"
							alt="<?php echo esc_attr( $alt ); ?>"
							loading="lazy"
						/>
					<?php else : ?>
						<div class="toaew-pz__placeholder" aria-hidden="true">
							<span><?php echo esc_html__( 'Add card image', 'techoven-aew' ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="toaew-pz__content">
				<?php if ( '' !== $number ) : ?>
					<span class="toaew-pz__number"><?php echo esc_html( $number ); ?></span>
				<?php endif; ?>

				<?php if ( '' !== $title ) : ?>
					<<?php echo esc_attr( $tag ); ?> class="toaew-pz__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
				<?php endif; ?>

				<?php if ( '' !== $desc ) : ?>
					<p class="toaew-pz__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>

				<?php if ( $show_btn && ! empty( $step['button_text'] ) ) : ?>
					<a <?php $this->print_render_attribute_string( $btn_key ); ?>>
						<?php echo esc_html( $step['button_text'] ); ?>
					</a>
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
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$steps    = ! empty( $settings['steps'] ) && is_array( $settings['steps'] ) ? $settings['steps'] : array();

		if ( empty( $steps ) ) {
			return;
		}

		// Merge repeater globals for blob colors.
		$raw_steps = $this->get_settings( 'steps' );
		if ( is_array( $raw_steps ) ) {
			foreach ( $steps as $i => &$step ) {
				if ( isset( $raw_steps[ $i ]['__globals__'] ) && is_array( $raw_steps[ $i ]['__globals__'] ) ) {
					$step['__globals__'] = $raw_steps[ $i ]['__globals__'];
				}
				$c1 = toaew_resolve_color( $step, 'blob_color_1' );
				$c2 = toaew_resolve_color( $step, 'blob_color_2' );
				if ( '' !== $c1 ) {
					$step['blob_color_1'] = $c1;
				}
				if ( '' !== $c2 ) {
					$step['blob_color_2'] = $c2;
				}
			}
			unset( $step );
		}

		$tag = isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h3';
		if ( ! in_array( $tag, array( 'h2', 'h3', 'h4', 'div' ), true ) ) {
			$tag = 'h3';
		}

		$fit = isset( $settings['image_fit'] ) ? $settings['image_fit'] : 'cover';
		if ( ! in_array( $fit, array( 'cover', 'contain', 'fill' ), true ) ) {
			$fit = 'cover';
		}

		$show_line = ( 'yes' === ( $settings['show_connector'] ?? 'yes' ) );
		$line_style = ( 'scurve' === ( $settings['line_style'] ?? 'elbow' ) ) ? 'scurve' : 'elbow';

		$num_c   = toaew_resolve_color( $settings, 'number_color' );
		$num_b   = toaew_resolve_color( $settings, 'number_border' );
		$title_c = toaew_resolve_color( $settings, 'title_color' );
		$desc_c  = toaew_resolve_color( $settings, 'desc_color' );
		$card_bg = toaew_resolve_color( $settings, 'card_bg' );
		$btn_bg  = toaew_resolve_color( $settings, 'btn_bg' );
		$btn_c   = toaew_resolve_color( $settings, 'btn_color' );
		$line_1  = toaew_resolve_color( $settings, 'line_color_1' );
		$line_2  = toaew_resolve_color( $settings, 'line_color_2' );

		if ( '' === $line_1 ) {
			$line_1 = ! empty( $settings['line_color_1'] ) ? $settings['line_color_1'] : '#60a5fa';
		}
		if ( '' === $line_2 ) {
			$line_2 = ! empty( $settings['line_color_2'] ) ? $settings['line_color_2'] : '#f472b6';
		}

		$style = array( '--toaew-pz-fit:' . $fit );
		$map   = array(
			'--toaew-pz-num'         => $num_c,
			'--toaew-pz-num-border'  => $num_b,
			'--toaew-pz-title'       => $title_c,
			'--toaew-pz-desc'        => $desc_c,
			'--toaew-pz-card-bg'     => $card_bg,
			'--toaew-pz-btn-bg'      => $btn_bg,
			'--toaew-pz-btn-color'   => $btn_c,
			'--toaew-pz-line-1'      => $line_1,
			'--toaew-pz-line-2'      => $line_2,
		);

		foreach ( $map as $var => $val ) {
			if ( '' !== $val ) {
				$style[] = $var . ':' . $val;
			}
		}

		$classes = 'toaew-pz toaew-pz--fit-' . $fit;
		if ( $show_line ) {
			$classes .= ' has-connector';
		}

		$this->add_render_attribute(
			'root',
			array(
				'class'            => $classes,
				'style'            => implode( ';', $style ) . ';',
				'data-line-style'  => $line_style,
			)
		);

		$uid = $this->get_id();
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<?php if ( $show_line ) : ?>
				<svg class="toaew-pz__connector" aria-hidden="true" focusable="false">
					<defs>
						<linearGradient id="toaew-pz-grad-<?php echo esc_attr( $uid ); ?>" gradientUnits="userSpaceOnUse" x1="0" y1="0" x2="0" y2="100">
							<stop offset="0%" stop-color="<?php echo esc_attr( $line_1 ); ?>" />
							<stop offset="100%" stop-color="<?php echo esc_attr( $line_2 ); ?>" />
						</linearGradient>
					</defs>
					<g class="toaew-pz__connector-paths" data-grad="url(#toaew-pz-grad-<?php echo esc_attr( $uid ); ?>)"></g>
				</svg>
			<?php endif; ?>

			<div class="toaew-pz__list">
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php $this->toaew_render_step( $step, (int) $index, $tag, $fit ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
