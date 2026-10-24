<?php
/**
 * Updates from GitHub Releases.
 *
 * Shows the normal "Update available" notice / one-click update in
 * WordPress whenever a newer release (tag vX.Y.Z with the release ZIP
 * attached) is published on GitHub.
 *
 * Private repository: add to wp-config.php
 *     define( 'TOAEW_GITHUB_TOKEN', 'github_pat_…' );   // read-only "Contents" access
 * The token is only ever sent to api.github.com, never to the download
 * mirror GitHub redirects to.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * GitHub release updater.
 */
class TOAEW_Updater {

	const REPO  = 'msufiyanpatel/tos-elementor-widgets';
	const ASSET = 'techoven-advanced-elementor-widgets.zip';
	const CACHE = 'toaew_update_release';

	/**
	 * Hook everything.
	 *
	 * @return void
	 */
	public static function init() {
		add_filter( 'pre_set_site_transient_update_plugins', array( __CLASS__, 'inject' ) );
		add_filter( 'plugins_api', array( __CLASS__, 'info' ), 20, 3 );
		add_filter( 'upgrader_pre_download', array( __CLASS__, 'pre_download' ), 10, 3 );
		add_filter( 'upgrader_source_selection', array( __CLASS__, 'keep_folder' ), 10, 4 );
		add_action( 'upgrader_process_complete', array( __CLASS__, 'flush' ) );
		add_filter( 'plugin_action_links_' . TOAEW_PLUGIN_BASENAME, array( __CLASS__, 'action_links' ) );
		add_action( 'admin_post_toaew_check_updates', array( __CLASS__, 'check_now' ) );
	}

	/**
	 * Optional token for private repositories.
	 *
	 * @return string
	 */
	private static function token() {
		return defined( 'TOAEW_GITHUB_TOKEN' ) ? (string) TOAEW_GITHUB_TOKEN : '';
	}

	/**
	 * GitHub API request headers.
	 *
	 * @param string $accept Accept header.
	 * @return array<string, string>
	 */
	private static function headers( $accept = 'application/vnd.github+json' ) {
		$headers = array(
			'Accept'     => $accept,
			'User-Agent' => 'TOS-Design-for-Elementor/' . TOAEW_VERSION,
		);
		if ( '' !== self::token() ) {
			$headers['Authorization'] = 'Bearer ' . self::token();
		}
		return $headers;
	}

	/**
	 * Latest release (cached 6 hours; 1 hour after an error).
	 *
	 * @param bool $force Skip the cache.
	 * @return array<string, string>|null version, package, url, notes, date.
	 */
	public static function release( $force = false ) {
		$cached = $force ? false : get_site_transient( self::CACHE );
		if ( is_array( $cached ) ) {
			return empty( $cached['version'] ) ? null : $cached;
		}

		$response = wp_remote_get(
			'https://api.github.com/repos/' . self::REPO . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => self::headers(),
			)
		);

		$data = array();
		if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
			$json = json_decode( (string) wp_remote_retrieve_body( $response ), true );
			if ( is_array( $json ) && ! empty( $json['tag_name'] ) ) {
				foreach ( (array) ( $json['assets'] ?? array() ) as $asset ) {
					if ( self::ASSET === ( $asset['name'] ?? '' ) ) {
						$data = array(
							'version' => ltrim( (string) $json['tag_name'], 'vV' ),
							// Private repos download through the API (authorised); public ones directly.
							'package' => '' !== self::token() ? (string) $asset['url'] : (string) $asset['browser_download_url'],
							'url'     => (string) ( $json['html_url'] ?? '' ),
							'notes'   => (string) ( $json['body'] ?? '' ),
							'date'    => (string) ( $json['published_at'] ?? '' ),
						);
						break;
					}
				}
			}
		}

		set_site_transient( self::CACHE, $data ? $data : array( 'version' => '' ), $data ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );

		return $data ? $data : null;
	}

	/**
	 * Add our update to WordPress's update check.
	 *
	 * @param object $transient update_plugins transient.
	 * @return object
	 */
	public static function inject( $transient ) {
		if ( ! is_object( $transient ) || empty( $transient->checked ) ) {
			return $transient;
		}

		$release = self::release();
		$item    = (object) array(
			'id'           => self::REPO,
			'slug'         => dirname( TOAEW_PLUGIN_BASENAME ),
			'plugin'       => TOAEW_PLUGIN_BASENAME,
			'new_version'  => $release ? $release['version'] : TOAEW_VERSION,
			'url'          => 'https://github.com/' . self::REPO,
			'package'      => $release ? $release['package'] : '',
			'requires_php' => '7.4',
		);

		if ( $release && version_compare( $release['version'], TOAEW_VERSION, '>' ) ) {
			$transient->response[ TOAEW_PLUGIN_BASENAME ] = $item;
		} else {
			unset( $transient->response[ TOAEW_PLUGIN_BASENAME ] );
			$transient->no_update[ TOAEW_PLUGIN_BASENAME ] = $item;
		}

		return $transient;
	}

	/**
	 * "View details" popup.
	 *
	 * @param mixed  $result Default result.
	 * @param string $action API action.
	 * @param object $args   Arguments.
	 * @return mixed
	 */
	public static function info( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || ! isset( $args->slug ) || dirname( TOAEW_PLUGIN_BASENAME ) !== $args->slug ) {
			return $result;
		}

		$release = self::release();
		$notes   = $release && '' !== $release['notes'] ? wpautop( esc_html( $release['notes'] ) ) : esc_html__( 'See changelog.txt in the plugin for details.', 'techoven-aew' );

		return (object) array(
			'name'          => 'TOS Design for Elementor',
			'slug'          => $args->slug,
			'version'       => $release ? $release['version'] : TOAEW_VERSION,
			'author'        => 'TechOven',
			'homepage'      => 'https://github.com/' . self::REPO,
			'requires'      => '6.3',
			'requires_php'  => '7.4',
			'last_updated'  => $release ? $release['date'] : '',
			'download_link' => $release ? $release['package'] : '',
			'sections'      => array(
				'description' => esc_html__( 'Advanced, fully styleable Elementor widgets by TechOven.', 'techoven-aew' ),
				'changelog'   => $notes,
			),
		);
	}

	/**
	 * Private repositories: download the release asset through the API with
	 * the token, then fetch GitHub's signed mirror URL without it.
	 *
	 * @param mixed  $reply    Default (false).
	 * @param string $package  Package URL.
	 * @param object $upgrader Upgrader.
	 * @return mixed File path, WP_Error or the default.
	 */
	public static function pre_download( $reply, $package, $upgrader ) {
		$api = 'https://api.github.com/repos/' . self::REPO . '/releases/assets/';
		if ( false !== $reply || '' === self::token() || 0 !== strpos( (string) $package, $api ) ) {
			return $reply;
		}

		$response = wp_remote_get(
			$package,
			array(
				'timeout'     => 20,
				'redirection' => 0,
				'headers'     => self::headers( 'application/octet-stream' ),
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$location = wp_remote_retrieve_header( $response, 'location' );
		if ( ! $location ) {
			return new WP_Error( 'toaew_download', __( 'Could not download the update from GitHub. Check the TOAEW_GITHUB_TOKEN.', 'techoven-aew' ) );
		}

		if ( ! function_exists( 'download_url' ) ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
		}

		return download_url( is_array( $location ) ? end( $location ) : $location );
	}

	/**
	 * Keep the installed folder name when the ZIP's folder differs (e.g. the
	 * plugin was first installed from GitHub's "Download ZIP"), so WordPress
	 * keeps it active.
	 *
	 * @param string $source        Extracted folder.
	 * @param string $remote_source Temp folder.
	 * @param object $upgrader      Upgrader.
	 * @param array  $extra         Extra args.
	 * @return string|WP_Error
	 */
	public static function keep_folder( $source, $remote_source, $upgrader, $extra = array() ) {
		global $wp_filesystem;

		if ( empty( $extra['plugin'] ) || TOAEW_PLUGIN_BASENAME !== $extra['plugin'] || ! $wp_filesystem ) {
			return $source;
		}

		$wanted = trailingslashit( $remote_source ) . dirname( TOAEW_PLUGIN_BASENAME ) . '/';
		if ( untrailingslashit( $source ) === untrailingslashit( $wanted ) ) {
			return $source;
		}

		return $wp_filesystem->move( $source, $wanted, true ) ? $wanted : $source;
	}

	/**
	 * Forget the cached release after an update.
	 *
	 * @return void
	 */
	public static function flush() {
		delete_site_transient( self::CACHE );
	}

	/**
	 * "Check for updates" link on the Plugins screen.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		if ( current_user_can( 'update_plugins' ) ) {
			$url     = wp_nonce_url( admin_url( 'admin-post.php?action=toaew_check_updates' ), 'toaew_check_updates' );
			$links[] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Check for updates', 'techoven-aew' ) . '</a>';
		}
		if ( current_user_can( 'manage_options' ) ) {
			$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=toaew-widgets' ) ) . '">' . esc_html__( 'Widgets', 'techoven-aew' ) . '</a>';
		}
		return $links;
	}

	/**
	 * Force a fresh check.
	 *
	 * @return void
	 */
	public static function check_now() {
		if ( ! current_user_can( 'update_plugins' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'techoven-aew' ), 403 );
		}
		check_admin_referer( 'toaew_check_updates' );

		self::release( true );
		delete_site_transient( 'update_plugins' );
		wp_update_plugins();

		wp_safe_redirect( admin_url( 'plugins.php' ) );
		exit;
	}
}
