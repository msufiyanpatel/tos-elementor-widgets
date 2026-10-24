<?php
/**
 * Uninstall cleanup.
 *
 * The plugin stores a few options (version, switched-off widgets, widget
 * usage index) and, only on sites with custom Elementor breakpoints,
 * generated stylesheet copies in uploads/toaew-css/. Widget content lives in Elementor's own post data and is
 * intentionally left untouched.
 *
 * @package TOAEW
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'toaew_version' );
delete_option( 'toaew_disabled_widgets' );
delete_option( 'toaew_usage_index' );
delete_option( 'toaew_usage_scanned' );
delete_site_transient( 'toaew_update_release' );

// Breakpoint-adjusted stylesheet copies (only exist with custom breakpoints).
$toaew_uploads = wp_upload_dir( null, false );
$toaew_dir     = trailingslashit( $toaew_uploads['basedir'] ) . 'toaew-css';

if ( is_dir( $toaew_dir ) ) {
	foreach ( (array) glob( $toaew_dir . '/*.css' ) as $toaew_file ) {
		wp_delete_file( $toaew_file );
	}
	@rmdir( $toaew_dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- Best effort.
}
