<?php
/**
 * Uninstall cleanup.
 *
 * The plugin stores a single option (used to flush Elementor's CSS cache
 * after updates) and, only on sites with custom Elementor breakpoints,
 * generated stylesheet copies in uploads/toaew-css/. Widget content lives in Elementor's own post data and is
 * intentionally left untouched.
 *
 * @package TOAEW
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'toaew_version' );

// Breakpoint-adjusted stylesheet copies (only exist with custom breakpoints).
$toaew_uploads = wp_upload_dir( null, false );
$toaew_dir     = trailingslashit( $toaew_uploads['basedir'] ) . 'toaew-css';

if ( is_dir( $toaew_dir ) ) {
	foreach ( (array) glob( $toaew_dir . '/*.css' ) as $toaew_file ) {
		wp_delete_file( $toaew_file );
	}
	@rmdir( $toaew_dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- Best effort.
}
