<?php
/**
 * Main plugin bootstrap class.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Singleton responsible for booting TechOven Advanced Elementor Widgets.
 */
final class TOAEW_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var TOAEW_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return TOAEW_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->toaew_includes();
		$this->toaew_hooks();
	}

	/**
	 * Prevent cloning.
	 *
	 * @return void
	 */
	private function __clone() {}

	/**
	 * Prevent unserializing.
	 *
	 * @return void
	 */
	public function __wakeup() {
		_doing_it_wrong(
			__FUNCTION__,
			esc_html__( 'Unserializing instances of this class is forbidden.', 'techoven-aew' ),
			'1.0.0'
		);
	}

	/**
	 * Load required class files.
	 *
	 * @return void
	 */
	private function toaew_includes() {
		require_once TOAEW_PLUGIN_DIR . 'includes/class-color-helper.php';
		require_once TOAEW_PLUGIN_DIR . 'includes/class-widget-loader.php';
	}

	/**
	 * Register WordPress / Elementor hooks.
	 *
	 * @return void
	 */
	private function toaew_hooks() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'toaew_register_category' ) );

		// Elementor 3.5+ uses elementor/widgets/register; older builds still
		// fire elementor/widgets/widgets_registered. Hook both so widgets
		// appear across Elementor versions.
		add_action( 'elementor/widgets/register', array( $this, 'toaew_register_widgets' ) );
		add_action( 'elementor/widgets/widgets_registered', array( $this, 'toaew_register_widgets' ) );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'toaew_enqueue_editor_assets' ), 5 );
	}

	/**
	 * Register the custom Elementor widget category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 * @return void
	 */
	public function toaew_register_category( $elements_manager ) {
		$elements_manager->add_category(
			'techoven-advanced-widgets',
			array(
				'title' => esc_html__( 'TechOven Advanced Widgets', 'techoven-aew' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Register widgets via the widget loader.
	 *
	 * Assets are not enqueued globally. Each widget should declare
	 * dependencies via get_script_depends() / get_style_depends(),
	 * and/or rely on elementor/frontend/before_render for scoped loads.
	 *
	 * Guarded so the same widgets cannot be registered twice when both
	 * the legacy and modern Elementor hooks fire.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 * @return void
	 */
	public function toaew_register_widgets( $widgets_manager ) {
		static $toaew_registered = false;

		if ( $toaew_registered ) {
			return;
		}

		$toaew_registered = true;

		$loader = new TOAEW_Widget_Loader();
		$loader->toaew_register( $widgets_manager );
	}

	/**
	 * Register and enqueue Scrollable Tabs editor script globally.
	 *
	 * Nested repeater add/remove requires NestedModelBase registration
	 * before the document loads; widget-level script depends are too late.
	 *
	 * @return void
	 */
	public function toaew_enqueue_editor_assets() {
		if ( ! class_exists( '\Elementor\Plugin' ) ) {
			return;
		}

		$experiments = \Elementor\Plugin::$instance->experiments;

		if ( ! $experiments->is_feature_active( 'container' )
			|| ! $experiments->is_feature_active( 'nested-elements' ) ) {
			return;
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

		if ( ! wp_style_is( 'toaew-scrollable-tabs-editor', 'registered' ) ) {
			wp_register_style(
				'toaew-scrollable-tabs-editor',
				TOAEW_PLUGIN_URL . 'assets/css/scrollable-tabs-editor.css',
				array( 'toaew-scrollable-tabs' ),
				TOAEW_VERSION
			);
		}

		if ( ! wp_style_is( 'toaew-scrollable-tabs', 'registered' ) ) {
			wp_register_style(
				'toaew-scrollable-tabs',
				TOAEW_PLUGIN_URL . 'assets/css/scrollable-tabs.css',
				array(),
				TOAEW_VERSION
			);
		}

		wp_enqueue_style( 'toaew-scrollable-tabs' );
		wp_enqueue_style( 'toaew-scrollable-tabs-editor' );
		wp_enqueue_script( 'toaew-scrollable-tabs-editor' );

		$register_boot = 'var w=window.elementorCommon&&elementorCommon.elements?elementorCommon.elements.$window:jQuery(window);w.on("elementor/nested-element-type-loaded elementor/init-components elementor:init elementor:loaded elementor/preview:loaded",function(){if(window.toaewScrollableTabsRegister){window.toaewScrollableTabsRegister();}});';

		if ( wp_script_is( 'nested-elements', 'enqueued' ) || wp_script_is( 'nested-elements', 'done' ) ) {
			wp_add_inline_script( 'nested-elements', $register_boot, 'after' );
		} else {
			wp_add_inline_script( 'toaew-scrollable-tabs-editor', $register_boot, 'after' );
		}
	}
}
