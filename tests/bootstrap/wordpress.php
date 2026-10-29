<?php
/**
 * Minimal WordPress function stubs so widgets can render outside WordPress.
 *
 * Escaping stubs mirror WordPress closely enough for structural tests; they
 * are NOT a security reference. PHP notices/warnings are collected by the
 * runner and fail the suite.
 *
 * @package TOAEW\Tests
 */

// Command line only: never executable through a web request.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'TOAEW_VERSION', '0.9.0' );
define( 'TOAEW_PLUGIN_DIR', dirname( __DIR__, 2 ) . '/' );
define( 'TOAEW_PLUGIN_URL', 'https://example.test/wp-content/plugins/tos-design/' );
define( 'ELEMENTOR_VERSION', '3.30.0' );

function __( $t ) { return $t; }
function esc_html__( $t ) { return htmlspecialchars( $t, ENT_QUOTES ); }
function esc_attr__( $t ) { return htmlspecialchars( $t, ENT_QUOTES ); }
function esc_html_e( $t ) { echo htmlspecialchars( $t, ENT_QUOTES ); }
function esc_attr_e( $t ) { echo htmlspecialchars( $t, ENT_QUOTES ); }
function esc_html( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES ); }
function esc_attr( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES ); }
function esc_url( $t ) { return htmlspecialchars( (string) $t, ENT_QUOTES ); }
function esc_url_raw( $u ) { return filter_var( $u, FILTER_SANITIZE_URL ); }
function wp_kses_post( $t ) { return strip_tags( $t, '<p><a><strong><em><br><ul><ol><li><span>' ); }
function wp_kses( $t ) { return strip_tags( $t, '<strong><b><em><i><br><span><a>' ); }
function wp_strip_all_tags( $t ) { return strip_tags( $t ); }
function sanitize_html_class( $c ) { return preg_replace( '/[^A-Za-z0-9_-]/', '', (string) $c ); }
function sanitize_key( $k ) { return strtolower( preg_replace( '/[^a-z0-9_\-]/i', '', $k ) ); }
function wp_json_encode( $d ) { return json_encode( $d ); }
function wp_list_pluck( $l, $f ) { return array_map( function ( $i ) use ( $f ) { return $i[ $f ]; }, $l ); }
function wp_style_is() { return true; }
function wp_script_is() { return true; }
function wp_register_style() {}
function wp_register_script() {}
function wp_enqueue_style() {}
function add_action() {}
function add_filter() {}
function add_shortcode() {}
function remove_filter() {}
function current_user_can() { return true; }
function get_option( $k, $d = false ) { return $GLOBALS['toaew_test_options'][ $k ] ?? $d; }
function get_posts() { return array(); }
function get_post_status() { return 'publish'; }
function absint( $n ) { return abs( (int) $n ); }
function disabled( $c ) { if ( $c ) { echo ' disabled="disabled"'; } }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function wp_unslash( $v ) { return $v; }
function untrailingslashit( $s ) { return rtrim( $s, '/' ); }
function trailingslashit( $s ) { return rtrim( $s, '/' ) . '/'; }
function wp_parse_url( $u ) { return parse_url( $u ); }
function shortcode_atts( $d, $a ) { return array_merge( $d, (array) $a ); }
function _doing_it_wrong() {}
function wp_get_nav_menu_items() {
	$mk = function ( $id, $parent, $title, $url, $desc = '' ) {
		return (object) array( 'ID' => $id, 'menu_item_parent' => $parent, 'title' => $title, 'url' => $url, 'description' => $desc, 'target' => '', 'xfn' => '' );
	};
	return array(
		$mk( 1, 0, 'Home', '/' ),
		$mk( 2, 0, 'Services', '/services/' ),
		$mk( 3, 2, 'Design', '/services/design/', 'Brand and UI' ),
		$mk( 4, 2, 'Industries', '#' ),
		$mk( 5, 4, 'Retail', '/retail/' ),
		$mk( 6, 0, 'Contact', '/contact/' ),
	);
}
function wp_specialchars_decode( $s, $q = ENT_NOQUOTES ) { return htmlspecialchars_decode( $s, $q ); }

if ( ! defined( 'HOUR_IN_SECONDS' ) ) { define( 'HOUR_IN_SECONDS', 3600 ); }
if ( ! defined( 'TOAEW_PLUGIN_BASENAME' ) ) { define( 'TOAEW_PLUGIN_BASENAME', 'techoven-advanced-elementor-widgets/techoven-advanced-elementor-widgets.php' ); }
function get_site_transient( $k ) { return $GLOBALS['toaew_test_transients'][ $k ] ?? false; }
function set_site_transient( $k, $v ) { $GLOBALS['toaew_test_transients'][ $k ] = $v; return true; }
function delete_site_transient( $k ) { unset( $GLOBALS['toaew_test_transients'][ $k ] ); return true; }
function home_url( $p = '' ) { return 'https://example.test' . $p; }
function get_bloginfo( $k = '' ) { return 'Example Site'; }
function wp_login_url() { return 'https://example.test/wp-login.php'; }
function wpautop( $t ) { return '<p>' . $t . '</p>'; }
function get_theme_mod( $k, $d = false ) { return $d; }
if ( ! function_exists( 'wp_kses' ) ) { function wp_kses( $t ) { return strip_tags( (string) $t, '<a><strong><em><b><i><br><span>' ); } }
function sanitize_email( $e ) { $e = trim( (string) $e ); return filter_var( $e, FILTER_VALIDATE_EMAIL ) ? $e : ''; }
