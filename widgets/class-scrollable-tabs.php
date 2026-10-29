<?php
/**
 * Widget: TOS Scrollable Tabs
 *
 * Horizontally scrollable pill tab navigation with an Elementor
 * container per tab (nested elements). Drag any widgets into each tab pane.
 *
 * Requires Elementor Container + Nested Elements experiments.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( '\Elementor\Modules\NestedElements\Base\Widget_Nested_Base' ) ) {
	return;
}

use Elementor\Controls_Manager;
use Elementor\Icons_Manager;
use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;
use Elementor\Modules\NestedElements\Controls\Control_Nested_Repeater;
use Elementor\Plugin;
use Elementor\Repeater;

/**
 * Scrollable Tabs nested widget.
 */
class TOAEW_Widget_Scrollable_Tabs extends Widget_Nested_Base {

	use TOAEW_Style_Kit;

	/**
	 * Cached tab metadata for render.
	 *
	 * @var array<int, array<string, mixed>>
	 */
	private $toaew_tab_items = array();

	/**
	 * Constructor.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
		$this->toaew_register_preview_hook();
	}

	/**
	 * Enqueue editor preview styles once (in the preview iframe).
	 *
	 * @return void
	 */
	private function toaew_register_preview_hook() {
		static $hooked = false;

		if ( $hooked ) {
			return;
		}

		$hooked = true;
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'toaew_enqueue_preview_assets' ) );
	}

	/**
	 * Load tab pane styles inside the Elementor preview iframe.
	 *
	 * @return void
	 */
	public function toaew_enqueue_preview_assets() {
		wp_enqueue_style( 'toaew-scrollable-tabs' );
		wp_enqueue_style( 'toaew-scrollable-tabs-editor' );
	}

	/**
	 * Register stylesheet and script handles.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		if ( ! wp_style_is( 'toaew-scrollable-tabs', 'registered' ) ) {
			wp_register_style(
				'toaew-scrollable-tabs',
				TOAEW_PLUGIN_URL . 'assets/css/scrollable-tabs.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-scrollable-tabs', 'registered' ) ) {
			wp_register_script(
				'toaew-scrollable-tabs',
				TOAEW_PLUGIN_URL . 'assets/js/scrollable-tabs.js',
				array( 'jquery', 'elementor-frontend' ),
				TOAEW_VERSION,
				true
			);
		}

		if ( ! wp_style_is( 'toaew-scrollable-tabs-editor', 'registered' ) ) {
			wp_register_style(
				'toaew-scrollable-tabs-editor',
				TOAEW_PLUGIN_URL . 'assets/css/scrollable-tabs-editor.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-scrollable-tabs-editor', 'registered' ) ) {
			wp_register_script(
				'toaew-scrollable-tabs-editor',
				TOAEW_PLUGIN_URL . 'assets/js/scrollable-tabs-editor.js',
				array( 'jquery', 'elementor-common', 'elementor-editor', 'nested-elements' ),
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
		return 'toaew-scrollable-tabs';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Scrollable Tabs', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-tabs';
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
		return array( 'tabs', 'scroll', 'nested', 'container', 'accordion', 'techoven', 'tos', 'scrollable' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-scrollable-tabs' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-scrollable-tabs' );
	}

	/**
	 * Editor-only script for nested repeater support.
	 *
	 * @return string[]
	 */
	public function get_editor_script_depends() {
		return array( 'nested-elements', 'toaew-scrollable-tabs-editor' );
	}

	/**
	 * Editor-only styles for tab pane drop zones.
	 *
	 * @return string[]
	 */
	public function get_editor_style_depends() {
		return array( 'toaew-scrollable-tabs', 'toaew-scrollable-tabs-editor' );
	}

	/**
	 * Elementor wrapper class.
	 *
	 * @return string
	 */
	protected function get_html_wrapper_class() {
		return 'elementor-widget-toaew-scrollable-tabs';
	}

	/**
	 * Only show when nested containers are supported.
	 *
	 * @return bool
	 */
	public function show_in_panel() {
		return TOAEW_Plugin::toaew_nested_elements_supported();
	}

	/**
	 * Default child container blueprint.
	 *
	 * @param int $index Tab index.
	 * @return array<string, mixed>
	 */
	private function toaew_tab_container( $index ) {
		return array(
			'elType'   => 'container',
			'settings' => array(
				'_title'        => sprintf(
					/* translators: %d: tab number */
					esc_html__( 'Tab #%d', 'techoven-aew' ),
					$index
				),
				'content_width' => 'full',
			),
		);
	}

	/**
	 * Default nested containers.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	protected function get_default_children_elements() {
		return array(
			$this->toaew_tab_container( 1 ),
			$this->toaew_tab_container( 2 ),
			$this->toaew_tab_container( 3 ),
			$this->toaew_tab_container( 4 ),
		);
	}

	/**
	 * Repeater field used as nested tab title.
	 *
	 * @return string
	 */
	protected function get_default_repeater_title_setting_key() {
		return 'tab_title';
	}

	/**
	 * Default child title in the navigator.
	 *
	 * @return string
	 */
	protected function get_default_children_title() {
		return esc_html__( 'Tab #%d', 'techoven-aew' );
	}

	/**
	 * Where Elementor injects child containers in the editor.
	 *
	 * @return string
	 */
	protected function get_default_children_placeholder_selector() {
		return '.toaew-stabs__panes';
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_tabs();
		$this->toaew_style_header();
		$this->toaew_style_nav();
		$this->toaew_style_content();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'header' => array( 'type' => 'box', 'label' => esc_html__( 'Header', 'techoven-aew' ), 'selector' => '.toaew-stabs__header' ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-stabs__title', 'align' => true ),
				'tab' => array( 'type' => 'button', 'label' => esc_html__( 'Tabs', 'techoven-aew' ), 'selector' => '.toaew-stabs__btn', 'typo' => false, 'active' => '.toaew-stabs__btn.is-active' ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Tab Icons', 'techoven-aew' ), 'selector' => '.toaew-stabs__btn-icon' ),
				'content' => array( 'type' => 'box', 'label' => esc_html__( 'Content Area', 'techoven-aew' ), 'selector' => '.toaew-stabs__content' ),
			)
		);
	}

	/**
	 * Tab items (nested repeater).
	 *
	 * @return void
	 */
	private function toaew_content_tabs() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'show_header',
			array(
				'label'        => esc_html__( 'Show Header', 'techoven-aew' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'header_title',
			array(
				'label'     => esc_html__( 'Header Title', 'techoven-aew' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Scrollable Elementor Tabs', 'techoven-aew' ),
				'condition' => array( 'show_header' => 'yes' ),
				'dynamic'   => array( 'active' => true ),
			)
		);

		$this->add_control(
			'header_title_tag',
			array(
				'label'   => esc_html__( 'Header Title HTML Tag', 'techoven-aew' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_tabs',
			array(
				'label' => esc_html__( 'Tabs', 'techoven-aew' ),
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'tab_title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Tab', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'tab_icon',
			array(
				'label'            => esc_html__( 'Icon', 'techoven-aew' ),
				'type'             => Controls_Manager::ICONS,
				'fa4compatibility' => 'icon',
				'skin'             => 'inline',
				'label_block'      => false,
			)
		);

		$repeater->add_control(
			'element_id',
			array(
				'label'       => esc_html__( 'CSS ID', 'techoven-aew' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'dynamic'     => array( 'active' => true ),
				'title'       => esc_html__( 'Add your custom id WITHOUT the Pound key. e.g: my-id', 'techoven-aew' ),
				'label_block' => false,
				'classes'     => 'elementor-control-direction-ltr',
			)
		);

		$this->add_control(
			'tabs',
			array(
				'label'       => esc_html__( 'Tab Items', 'techoven-aew' ),
				'type'        => Control_Nested_Repeater::CONTROL_TYPE,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array( 'tab_title' => esc_html__( 'Overview', 'techoven-aew' ) ),
					array( 'tab_title' => esc_html__( 'Features', 'techoven-aew' ) ),
					array( 'tab_title' => esc_html__( 'Pricing', 'techoven-aew' ) ),
					array( 'tab_title' => esc_html__( 'Gallery', 'techoven-aew' ) ),
				),
				'title_field' => '{{ tab_title }}',
				'button_text' => esc_html__( 'Add Tab', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Optional header styles.
	 *
	 * @return void
	 */
	private function toaew_style_header() {
		$this->start_controls_section(
			'section_style_header',
			array(
				'label'     => esc_html__( 'Header', 'techoven-aew' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'header_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4f46e5',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-header-bg', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'header_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_heading_color_selectors( '--toaew-stabs-header-color', '{{WRAPPER}} .toaew-stabs', '{{WRAPPER}} .toaew-stabs__title' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'header_title_typography',
				'label'    => esc_html__( 'Title Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-stabs__title',
			)
		);

		$this->add_responsive_control(
			'header_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'default'    => array(
					'top'      => 25,
					'right'    => 25,
					'bottom'   => 25,
					'left'     => 25,
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-header-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tab navigation styles.
	 *
	 * @return void
	 */
	private function toaew_style_nav() {
		$this->start_controls_section(
			'section_style_nav',
			array(
				'label' => esc_html__( 'Tab Navigation', 'techoven-aew' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'nav_bg',
			array(
				'label'     => esc_html__( 'Nav Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-nav-bg', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#eef2ff',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-btn-bg', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4f46e5',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-btn-color', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'btn_bg_active',
			array(
				'label'     => esc_html__( 'Active Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4f46e5',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-btn-bg-active', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'btn_color_active',
			array(
				'label'     => esc_html__( 'Active Text', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-btn-color-active', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'btn_bg_hover',
			array(
				'label'     => esc_html__( 'Hover Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#e0e7ff',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-btn-bg-hover', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'btn_color_hover',
			array(
				'label'     => esc_html__( 'Hover Text', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#4338ca',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-btn-color-hover', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'btn_typography',
				'selector' => '{{WRAPPER}} .toaew-stabs__btn',
			)
		);

		$this->add_responsive_control(
			'btn_padding',
			array(
				'label'          => esc_html__( 'Button Padding', 'techoven-aew' ),
				'type'           => Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em', 'rem' ),
				'default'        => array(
					'top'      => '10',
					'right'    => '18',
					'bottom'   => '10',
					'left'     => '18',
					'unit'     => 'px',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => '8',
					'right'    => '14',
					'bottom'   => '8',
					'left'     => '14',
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-btn-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_min_height',
			array(
				'label'          => esc_html__( 'Button Min Height', 'techoven-aew' ),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 28, 'max' => 80 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 44 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 40 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-btn-min-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array(
					'px'  => array( 'min' => 8, 'max' => 48 ),
					'em'  => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
					'rem' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ),
				),
				'default'    => array( 'unit' => 'em', 'size' => 1 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-btn-icon-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_gap',
			array(
				'label'      => esc_html__( 'Gap Between Tabs', 'techoven-aew' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 10 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-nav-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_radius',
			array(
				'label'      => esc_html__( 'Button Radius', 'techoven-aew' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 40 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-btn-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tab content area styles.
	 *
	 * @return void
	 */
	private function toaew_style_content() {
		$this->start_controls_section(
			'section_style_content',
			array(
				'label' => esc_html__( 'Content', 'techoven-aew' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'wrap_bg',
			array(
				'label'     => esc_html__( 'Wrapper Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-wrap-bg', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_control(
			'content_bg',
			array(
				'label'     => esc_html__( 'Content Background', 'techoven-aew' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-stabs-content-bg', '{{WRAPPER}} .toaew-stabs' ),
			)
		);

		$this->add_responsive_control(
			'content_padding',
			array(
				'label'      => esc_html__( 'Content Padding', 'techoven-aew' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'default'    => array(
					'top'      => 18,
					'right'    => 18,
					'bottom'   => 18,
					'left'     => 18,
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-content-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrap_radius',
			array(
				'label'      => esc_html__( 'Wrapper Radius', 'techoven-aew' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stabs' => '--toaew-stabs-wrap-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render a tab button.
	 *
	 * @param array<string, mixed> $item_settings Tab metadata.
	 * @return void
	 */
	private function toaew_has_tab_icon( array $item ) {
		return ! empty( $item['tab_icon']['value'] );
	}

	/**
	 * Render a tab button.
	 *
	 * @param array<string, mixed> $item_settings Tab metadata.
	 * @return void
	 */
	private function toaew_render_tab_button( array $item_settings ) {
		$key   = 'tab_btn_' . $item_settings['index'];
		$item  = $item_settings['item'];
		$count = $item_settings['tab_count'];
		$is_first = ( 1 === $count );
		$tab_id = $item_settings['tab_id'];

		$this->add_render_attribute(
			$key,
			array(
				'type'            => 'button',
				'class'           => array( 'toaew-stabs__btn', $is_first ? 'is-active' : '' ),
				'role'            => 'tab',
				'id'              => $tab_id,
				'data-tab-index'  => (string) $count,
				'aria-selected'   => $is_first ? 'true' : 'false',
				'aria-controls'   => $item_settings['pane_id'],
				'tabindex'        => $is_first ? '0' : '-1',
			)
		);
		?>
		<button <?php echo $this->get_render_attribute_string( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $this->toaew_has_tab_icon( $item ) ) : ?>
				<span class="toaew-stabs__btn-icon-wrap" aria-hidden="true">
					<?php
					Icons_Manager::render_icon(
						$item['tab_icon'],
						array(
							'class'       => 'toaew-stabs__btn-icon',
							'aria-hidden' => 'true',
						)
					);
					?>
				</span>
			<?php endif; ?>
			<span class="toaew-stabs__btn-text"><?php echo esc_html( $item['tab_title'] ); ?></span>
		</button>
		<?php
	}

	/**
	 * Print nested container for a tab.
	 *
	 * @param int                  $index         Child index.
	 * @param array<string, mixed> $item_settings Tab metadata.
	 * @return void
	 */
	public function print_child( $index, $item_settings = array() ) {
		$children  = $this->get_children();
		$child_ids = array();

		foreach ( $children as $child ) {
			$child_ids[] = $child->get_id();
		}

		$add_attributes = function ( $should_render, $container ) use ( $item_settings, $child_ids ) {
			if ( in_array( $container->get_id(), $child_ids, true ) ) {
				$is_first = ( 0 === $item_settings['index'] );

				$container->add_render_attribute(
					'_wrapper',
					array(
						'id'              => $item_settings['pane_id'],
						'class'           => array(
							'toaew-stabs__pane',
							$is_first ? 'is-active' : '',
						),
						'role'            => 'tabpanel',
						'aria-labelledby' => $item_settings['tab_id'],
						'data-tab-index'  => (string) $item_settings['tab_count'],
						'data-tab-label'  => ! empty( $item_settings['item']['tab_title'] )
							? $item_settings['item']['tab_title']
							: sprintf(
								/* translators: %d: tab number */
								__( 'Tab %d', 'techoven-aew' ),
								$item_settings['tab_count']
							),
					)
				);

				if ( ! $is_first ) {
					$container->add_render_attribute( '_wrapper', 'hidden', 'hidden' );
				}
			}

			return $should_render;
		};

		add_filter( 'elementor/frontend/container/should_render', $add_attributes, 10, 3 );

		if ( isset( $children[ $index ] ) ) {
			$children[ $index ]->print_element();
		}

		remove_filter( 'elementor/frontend/container/should_render', $add_attributes );
	}

	/**
	 * Render tab content containers.
	 *
	 * @param array<string, mixed> $settings Widget settings.
	 * @return void
	 */
	private function toaew_render_tab_panes( array $settings ) {
		if ( empty( $settings['tabs'] ) || ! is_array( $settings['tabs'] ) ) {
			return;
		}

		foreach ( $settings['tabs'] as $index => $item ) {
			if ( ! isset( $this->toaew_tab_items[ $index ] ) ) {
				continue;
			}

			$this->print_child( $index, $this->toaew_tab_items[ $index ] );
		}
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings      = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$tabs          = is_array( $settings['tabs'] ) ? $settings['tabs'] : array();
		$widget_number = $this->get_id_int();

		if ( empty( $tabs ) ) {
			return;
		}

		$this->add_render_attribute(
			'root',
			array(
				'class' => 'toaew-stabs',
			)
		);
		?>
		<div <?php echo $this->get_render_attribute_string( 'root' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( 'yes' === $settings['show_header'] && ! empty( $settings['header_title'] ) ) : ?>
				<div class="toaew-stabs__header">
					<?php $title_tag = toaew_heading_tag( $settings['header_title_tag'] ?? 'h2' ); ?>
					<<?php echo esc_attr( $title_tag ); ?> class="toaew-stabs__title"><?php echo esc_html( $settings['header_title'] ); ?></<?php echo esc_attr( $title_tag ); ?>>
				</div>
			<?php endif; ?>

			<div class="toaew-stabs__nav" role="tablist" aria-orientation="horizontal">
				<?php
				foreach ( $tabs as $index => $item ) {
					$tab_count = $index + 1;
					$tab_id    = 'toaew-stab-title-' . $widget_number . '-' . $tab_count;
					$pane_id   = 'toaew-stab-pane-' . $widget_number . '-' . $tab_count;

					// A custom CSS ID replaces the generated button id, so the
					// pane's aria-labelledby must point at the same value.
					$custom_id = ! empty( $item['element_id'] ) ? sanitize_html_class( $item['element_id'] ) : '';
					if ( '' !== $custom_id ) {
						$tab_id = $custom_id;
					}

					$item_settings = array(
						'index'     => $index,
						'tab_count' => $tab_count,
						'tab_id'    => $tab_id,
						'pane_id'   => $pane_id,
						'item'      => $item,
					);

					$this->toaew_tab_items[ $index ] = $item_settings;
					$this->toaew_render_tab_button( $item_settings );
				}
				?>
			</div>

			<div class="toaew-stabs__content">
				<div class="toaew-stabs__panes">
					<?php $this->toaew_render_tab_panes( $settings ); ?>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Enable incremental repeater updates in the editor.
	 *
	 * @return array<string, mixed>
	 */
	protected function get_initial_config() {
		$config = parent::get_initial_config();

		$config['support_nesting']             = true;
		$config['support_improved_repeaters']  = false;
		$config['target_container']            = array( '.toaew-stabs__nav' );
		$config['node']                        = 'button';

		if ( empty( $config['defaults'] ) || ! is_array( $config['defaults'] ) ) {
			$config['defaults'] = array(
				'elements'                               => $this->get_default_children_elements(),
				'elements_title'                         => $this->get_default_children_title(),
				'elements_placeholder_selector'          => $this->get_default_children_placeholder_selector(),
				'child_container_placeholder_selector'   => $this->get_default_children_container_placeholder_selector(),
				'repeater_title_setting'                 => $this->get_default_repeater_title_setting_key(),
			);
		}

		return $config;
	}

	/**
	 * Shared editor markup for one tab button.
	 *
	 * Expects JS vars: tabIndex (0-based), item, elementUid.
	 *
	 * @return void
	 */
	private function toaew_content_template_single_item() {
		?>
		<#
		const tabCount = tabIndex + 1,
			isFirst = ( 0 === tabIndex ),
			btnKey = 'tab_btn_' + tabIndex,
			textKey = 'tab_text_' + tabIndex,
			iconKey = 'tab_icon_' + tabIndex,
			defaultTabId = 'toaew-stab-title-' + elementUid + '-' + tabCount,
			tabId = item.element_id ? item.element_id : defaultTabId,
			paneId = 'toaew-stab-pane-' + elementUid + '-' + tabCount,
			iconHTML = elementor.helpers.renderIcon( view, item.tab_icon, { 'aria-hidden': true, 'class': 'toaew-stabs__btn-icon' }, 'i', 'object' );

		view.addRenderAttribute( btnKey, {
			'type': 'button',
			'class': [ 'toaew-stabs__btn', isFirst ? 'is-active' : '' ],
			'role': 'tab',
			'id': tabId,
			'data-tab-index': tabCount,
			'aria-selected': isFirst ? 'true' : 'false',
			'aria-controls': paneId,
			'tabindex': isFirst ? '0' : '-1',
		}, null, true );

		view.addRenderAttribute( textKey, {
			'class': [ 'toaew-stabs__btn-text' ],
			'data-binding-type': 'repeater-item',
			'data-binding-repeater-name': 'tabs',
			'data-binding-setting': [ 'tab_title', 'element_id' ],
			'data-binding-index': tabCount,
			'data-binding-config': JSON.stringify( {
				element_id: {
					attr: 'id',
					selector: 'button',
					editType: 'attribute',
				},
				tab_title: {
					editType: 'text',
				},
			} ),
		}, null, true );

		view.addRenderAttribute( iconKey, {
			'class': [ 'toaew-stabs__btn-icon-wrap' ],
			'aria-hidden': 'true',
			'data-binding-type': 'repeater-item',
			'data-binding-repeater-name': 'tabs',
			'data-binding-index': tabCount,
		}, null, true );
		#>
		<button {{{ view.getRenderAttributeString( btnKey ) }}}>
			<# if ( !! item.tab_icon.value ) { #>
				<span {{{ view.getRenderAttributeString( iconKey ) }}}>{{{ iconHTML.value }}}</span>
			<# } #>
			<span {{{ view.getRenderAttributeString( textKey ) }}}>{{ item.tab_title }}</span>
		</button>
		<?php
	}

	/**
	 * Editor template for a single tab button (Add Tab).
	 *
	 * @return void
	 */
	protected function content_template_single_repeater_item() {
		?>
		<#
		const tabIndex = view.collection.length,
			elementUid = view.getIDInt().toString(),
			item = data;
		#>
		<?php $this->toaew_content_template_single_item(); ?>
		<?php
	}

	/**
	 * Editor preview template (tab buttons only; panes are nested).
	 *
	 * @return void
	 */
	protected function content_template() {
		?>
		<div class="toaew-stabs">
			<# if ( 'yes' === settings.show_header && settings.header_title ) { #>
				<div class="toaew-stabs__header">
					<#
					var toaewTitleTag = [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p' ].indexOf( settings.header_title_tag ) !== -1 ? settings.header_title_tag : 'h2';
					#>
					<{{ toaewTitleTag }} class="toaew-stabs__title">{{ settings.header_title }}</{{ toaewTitleTag }}>
				</div>
			<# } #>
			<div class="toaew-stabs__nav" role="tablist" aria-orientation="horizontal">
				<# if ( settings.tabs ) {
					const elementUid = view.getIDInt().toString();

					_.each( settings.tabs, function( item, index ) {
						const tabIndex = index;
				#>
					<?php $this->toaew_content_template_single_item(); ?>
				<# }); } #>
			</div>
			<div class="toaew-stabs__content">
				<div class="toaew-stabs__panes"></div>
			</div>
		</div>
		<?php
	}
}
