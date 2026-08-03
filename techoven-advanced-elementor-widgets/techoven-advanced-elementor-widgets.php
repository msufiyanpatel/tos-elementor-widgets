<?php
/**
 * Plugin Name:       TechOven Advanced Elementor Widgets — Phase One
 * Description:       Advanced Elementor widgets by TechOven under the "TechOven Advanced Widgets" category.
 * Version:           1.16.0
 * Author:            TechOven
 * Text Domain:       techoven-aew
 * Requires at least: 5.8
 * Requires PHP:      7.4
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TOAEW_VERSION', '1.16.0' );
define( 'TOAEW_PLUGIN_FILE', __FILE__ );
define( 'TOAEW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TOAEW_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TOAEW_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Display an admin notice when Elementor is not active.
 *
 * @return void
 */
function toaew_elementor_missing_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( '"TechOven Advanced Elementor Widgets — Phase One" requires Elementor to be installed and activated.', 'techoven-aew' )
	);
}

/**
 * Bootstrap the plugin.
 *
 * Runs on plugins_loaded (after every plugin, including Elementor, has
 * loaded) and detects Elementor via class_exists() rather than trying to
 * catch the elementor/loaded action live. That action can fire before this
 * plugin's file registers its callback, which would silently skip boot;
 * checking the class avoids that ordering dependency entirely. The actual
 * category / widget registration happens later on Elementor's own hooks.
 *
 * @return void
 */
function toaew_init() {
	if ( ! did_action( 'elementor/loaded' ) && ! class_exists( '\Elementor\Plugin' ) ) {
		add_action( 'admin_notices', 'toaew_elementor_missing_notice' );
		return;
	}

	require_once TOAEW_PLUGIN_DIR . 'includes/class-plugin.php';
	TOAEW_Plugin::instance();
}
add_action( 'plugins_loaded', 'toaew_init' );
