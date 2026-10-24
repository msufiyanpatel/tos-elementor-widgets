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
		add_filter( 'script_loader_src', array( __CLASS__, 'filter_script_src' ), 10, 2 );
		add_action( 'wp_footer', array( __CLASS__, 'defer_scripts' ), 1 );
		add_action( 'wp_head', array( __CLASS__, 'defer_scripts' ), 1 );
	}

	/**
	 * Use the minified copy of a plugin asset when the release build ships
	 * one (asset.min.css / asset.min.js next to it), unless SCRIPT_DEBUG.
	 *
	 * @param string $src  Asset URL.
	 * @param string $type css|js.
	 * @return string
	 */
	public static function min_src( $src, $type ) {
		if ( ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) || ! is_string( $src ) ) {
			return $src;
		}

		$path = strtok( $src, '?' );
		$base = TOAEW_PLUGIN_URL . 'assets/';
		$ext  = '.' . $type;

		if ( 0 !== strpos( $path, $base ) || substr( $path, -strlen( $ext ) ) !== $ext || substr( $path, -strlen( '.min' . $ext ) ) === '.min' . $ext ) {
			return $src;
		}

		$min_url  = substr( $path, 0, -strlen( $ext ) ) . '.min' . $ext;
		$min_file = TOAEW_PLUGIN_DIR . substr( $min_url, strlen( TOAEW_PLUGIN_URL ) );

		return file_exists( $min_file ) ? $min_url . substr( $src, strlen( $path ) ) : $src;
	}

	/**
	 * Minified scripts.
	 *
	 * @param string $src    Script URL.
	 * @param string $handle Handle.
	 * @return string
	 */
	public static function filter_script_src( $src, $handle ) {
		return 0 === strpos( (string) $handle, 'toaew-' ) ? self::min_src( $src, 'js' ) : $src;
	}

	/**
	 * Load every plugin script with defer (WordPress 6.3+ loading strategy):
	 * it downloads in parallel and runs after the page is parsed, never
	 * blocking rendering. Older WordPress simply ignores it.
	 *
	 * @return void
	 */
	public static function defer_scripts() {
		if ( ! function_exists( 'wp_scripts' ) ) {
			return;
		}
		$scripts = wp_scripts();
		foreach ( array_keys( (array) $scripts->registered ) as $handle ) {
			if ( 0 === strpos( (string) $handle, 'toaew-' ) && 'toaew-scrollable-tabs-editor' !== $handle ) {
				$scripts->add_data( $handle, 'strategy', 'defer' );
			}
		}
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

		$src  = self::min_src( $src, 'css' );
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

		if ( ! preg_match( '/^[a-z0-9-]+(\.min)?\.css$/', $file ) ) {
			return $src;
		}

		$uploads = wp_upload_dir( null, false );

		if ( ! empty( $uploads['error'] ) ) {
			return $src;
		}

		$name   = preg_replace( '/(\.min)?\.css$/', '', $file ) . ( false !== strpos( $file, '.min.' ) ? '-min' : '' ) . '-' . $mobile . '-' . $tablet . '-' . TOAEW_VERSION . '.css';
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
