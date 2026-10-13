<?php
/**
 * Asset helpers: Elementor custom breakpoints for the plugin stylesheets.
 *
 * The bundled CSS switches layouts at Elementor's default breakpoints
 * (mobile ≤ 767px, tablet ≤ 1024px). When a site changes them in Site
 * Settings → Layout → Breakpoints, Elementor regenerates its own CSS; this
 * class does the same for ours: it writes a copy of each stylesheet with the
 * site's values into uploads/toaew-css/ and serves that copy instead. With
 * default breakpoints nothing changes and no files are written.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset helpers.
 */
final class TOAEW_Assets {

	const DEFAULT_MOBILE = 767;
	const DEFAULT_TABLET = 1024;
	const DIR            = 'toaew-css';

	/**
	 * Hook the stylesheet URL filter.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'style_loader_src', array( __CLASS__, 'filter_style_src' ), 10, 2 );
	}

	/**
	 * Site mobile / tablet max-width breakpoints.
	 *
	 * @return int[] array( mobile, tablet )
	 */
	public static function breakpoints() {
		static $cache = null;

		if ( null !== $cache ) {
			return $cache;
		}

		$cache = array( self::DEFAULT_MOBILE, self::DEFAULT_TABLET );

		if ( ! class_exists( '\Elementor\Plugin' ) || empty( \Elementor\Plugin::$instance->breakpoints ) ) {
			return $cache;
		}

		$manager = \Elementor\Plugin::$instance->breakpoints;

		if ( ! method_exists( $manager, 'get_breakpoints' ) ) {
			return $cache;
		}

		foreach ( array( 0 => 'mobile', 1 => 'tablet' ) as $index => $name ) {
			$breakpoint = $manager->get_breakpoints( $name );

			if ( is_object( $breakpoint ) && method_exists( $breakpoint, 'get_value' ) ) {
				$value = (int) $breakpoint->get_value();

				if ( $value > 0 ) {
					$cache[ $index ] = $value;
				}
			}
		}

		return $cache;
	}

	/**
	 * Rewrite the default breakpoint media queries in a CSS string.
	 *
	 * @param string $css    Stylesheet.
	 * @param int    $mobile Mobile max-width.
	 * @param int    $tablet Tablet max-width.
	 * @return string
	 */
	public static function rewrite_media_queries( $css, $mobile, $tablet ) {
		$map = array(
			'/\(\s*max-width:\s*767px\s*\)/'  => '(max-width: ' . $mobile . 'px)',
			'/\(\s*min-width:\s*768px\s*\)/'  => '(min-width: ' . ( $mobile + 1 ) . 'px)',
			'/\(\s*max-width:\s*1024px\s*\)/' => '(max-width: ' . $tablet . 'px)',
			'/\(\s*min-width:\s*1025px\s*\)/' => '(min-width: ' . ( $tablet + 1 ) . 'px)',
		);

		return preg_replace( array_keys( $map ), array_values( $map ), $css );
	}

	/**
	 * Swap a plugin stylesheet URL for its breakpoint-adjusted copy.
	 *
	 * @param string $src    Stylesheet URL.
	 * @param string $handle Style handle.
	 * @return string
	 */
	public static function filter_style_src( $src, $handle ) {
		if ( ! is_string( $src ) || 0 !== strpos( (string) $handle, 'toaew-' ) ) {
			return $src;
		}

		$base = TOAEW_PLUGIN_URL . 'assets/css/';
		$path = strtok( $src, '?' );

		if ( 0 !== strpos( $path, $base ) ) {
			return $src;
		}

		list( $mobile, $tablet ) = self::breakpoints();

		if ( self::DEFAULT_MOBILE === $mobile && self::DEFAULT_TABLET === $tablet ) {
			return $src;
		}

		$file = basename( $path );

		if ( ! preg_match( '/^[a-z0-9-]+\.css$/', $file ) ) {
			return $src;
		}

		$uploads = wp_upload_dir( null, false );

		if ( ! empty( $uploads['error'] ) ) {
			return $src;
		}

		$name   = substr( $file, 0, -4 ) . '-' . $mobile . '-' . $tablet . '-' . TOAEW_VERSION . '.css';
		$dir    = trailingslashit( $uploads['basedir'] ) . self::DIR;
		$target = $dir . '/' . $name;

		if ( ! file_exists( $target ) ) {
			$source = TOAEW_PLUGIN_DIR . 'assets/css/' . $file;
			$css    = is_readable( $source ) ? file_get_contents( $source ) : false; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local plugin file.

			if ( false === $css || ! wp_mkdir_p( $dir ) ) {
				return $src;
			}

			$written = file_put_contents( $target, self::rewrite_media_queries( $css, $mobile, $tablet ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Cache file in uploads.

			if ( false === $written ) {
				return $src;
			}
		}

		return add_query_arg( 'ver', TOAEW_VERSION, set_url_scheme( trailingslashit( $uploads['baseurl'] ) . self::DIR . '/' . $name ) );
	}

	/**
	 * Delete generated stylesheets (on upgrade / uninstall).
	 *
	 * @return void
	 */
	public static function clear_cache() {
		if ( ! function_exists( 'wp_upload_dir' ) ) {
			return;
		}

		$uploads = wp_upload_dir( null, false );
		$dir     = trailingslashit( $uploads['basedir'] ) . self::DIR;

		foreach ( (array) glob( $dir . '/*.css' ) as $file ) {
			if ( is_file( $file ) ) {
				wp_delete_file( $file );
			}
		}
	}
}
