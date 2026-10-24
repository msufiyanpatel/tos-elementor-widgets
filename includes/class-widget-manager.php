<?php
/**
 * Widget Manager: Elementor → TOS Design.
 *
 * - Switch any widget off: its PHP, CSS and JS are then not loaded at all
 *   and it disappears from the editor panel.
 * - Usage scan: finds which widgets are used on which pages, templates,
 *   popups, headers and footers (Elementor data of every non-trashed post),
 *   kept up to date on every Elementor save, trash and delete.
 * - "Disable all unused" in one click.
 *
 * Per-page asset loading (a widget's CSS / JS only on pages that use it) is
 * always on and needs no setting.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Widget Manager.
 */
class TOAEW_Widget_Manager {

	const OPTION_DISABLED = 'toaew_disabled_widgets';
	const OPTION_INDEX    = 'toaew_usage_index';
	const OPTION_SCANNED  = 'toaew_usage_scanned';
	const PAGE            = 'toaew-widgets';

	/**
	 * Hook everything.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 1000 );
		add_action( 'admin_post_toaew_widgets', array( __CLASS__, 'handle' ) );
		add_action( 'elementor/document/after_save', array( __CLASS__, 'on_document_save' ) );
		add_action( 'wp_trash_post', array( __CLASS__, 'forget_post' ) );
		add_action( 'before_delete_post', array( __CLASS__, 'forget_post' ) );
		add_action( 'untrashed_post', array( __CLASS__, 'index_post' ) );
	}

	/* ------------------------------------------------------------------
	 * Usage index
	 * ------------------------------------------------------------------ */

	/**
	 * TOS widget types found in Elementor JSON.
	 *
	 * @param string $json Raw _elementor_data value.
	 * @return string[] Unique widget names (toaew-…).
	 */
	public static function extract_widgets( $json ) {
		if ( ! is_string( $json ) || false === strpos( $json, 'toaew-' ) ) {
			return array();
		}

		preg_match_all( '/\\\\?"widgetType\\\\?"\s*:\s*\\\\?"(toaew-[a-z0-9-]+)\\\\?"/', $json, $m );

		return array_values( array_unique( $m[1] ) );
	}

	/**
	 * Stored index: post ID => widget names.
	 *
	 * @return array<int, string[]>
	 */
	public static function index() {
		$value = get_option( self::OPTION_INDEX, array() );

		return is_array( $value ) ? $value : array();
	}

	/**
	 * Save the index (not autoloaded: only the manager page reads it).
	 *
	 * @param array<int, string[]> $index Index.
	 * @return void
	 */
	private static function save_index( array $index ) {
		update_option( self::OPTION_INDEX, $index, false );
	}

	/**
	 * Whether a post counts as "in use" (not trashed, not a revision).
	 *
	 * @param int $post_id Post ID.
	 * @return bool
	 */
	private static function counts( $post_id ) {
		$post = get_post( $post_id );

		return $post && 'revision' !== $post->post_type && ! in_array( $post->post_status, array( 'trash', 'auto-draft', 'inherit' ), true );
	}

	/**
	 * Re-read one post into the index.
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	public static function index_post( $post_id ) {
		$post_id = (int) $post_id;
		$index   = self::index();
		$found   = self::counts( $post_id ) ? self::extract_widgets( (string) get_post_meta( $post_id, '_elementor_data', true ) ) : array();

		if ( $found ) {
			$index[ $post_id ] = $found;
		} else {
			unset( $index[ $post_id ] );
		}

		self::save_index( $index );
	}

	/**
	 * Drop a post from the index (trash / delete).
	 *
	 * @param int $post_id Post ID.
	 * @return void
	 */
	public static function forget_post( $post_id ) {
		$index = self::index();
		if ( isset( $index[ (int) $post_id ] ) ) {
			unset( $index[ (int) $post_id ] );
			self::save_index( $index );
		}
	}

	/**
	 * Elementor saved a document.
	 *
	 * @param object $document Document.
	 * @return void
	 */
	public static function on_document_save( $document ) {
		if ( is_object( $document ) && method_exists( $document, 'get_main_id' ) ) {
			self::index_post( (int) $document->get_main_id() );
		}
	}

	/**
	 * Full scan of every post with Elementor data (batched).
	 *
	 * @return void
	 */
	public static function scan() {
		global $wpdb;

		$index  = array();
		$offset = 0;
		$batch  = 200;

		do {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-off admin scan, batched.
			$rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm
					INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
					WHERE pm.meta_key = '_elementor_data'
					AND pm.meta_value LIKE %s
					AND p.post_type <> 'revision'
					AND p.post_status NOT IN ('trash', 'auto-draft', 'inherit')
					ORDER BY pm.post_id ASC
					LIMIT %d OFFSET %d",
					'%' . $wpdb->esc_like( 'toaew-' ) . '%',
					$batch,
					$offset
				)
			);

			foreach ( (array) $rows as $row ) {
				$found = self::extract_widgets( (string) $row->meta_value );
				if ( $found ) {
					$index[ (int) $row->post_id ] = $found;
				}
			}

			$offset += $batch;
		} while ( is_array( $rows ) && count( $rows ) === $batch );

		self::save_index( $index );
		update_option( self::OPTION_SCANNED, time(), false );
	}

	/**
	 * Widget name => post IDs.
	 *
	 * @return array<string, int[]>
	 */
	public static function usage() {
		$usage = array();
		foreach ( self::index() as $post_id => $names ) {
			foreach ( (array) $names as $name ) {
				$usage[ $name ][] = (int) $post_id;
			}
		}
		return $usage;
	}

	/* ------------------------------------------------------------------
	 * Widget catalogue
	 * ------------------------------------------------------------------ */

	/**
	 * Every widget: key => [file, name, title, icon, bytes].
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function catalogue() {
		require_once TOAEW_PLUGIN_DIR . 'includes/class-widget-base.php';

		$out = array();
		foreach ( TOAEW_Widget_Loader::toaew_widget_files() as $file ) {
			$path  = TOAEW_PLUGIN_DIR . 'widgets/' . $file;
			$key   = TOAEW_Widget_Loader::toaew_key( $file );
			$class = TOAEW_Widget_Loader::toaew_class_from_file( $file );
			if ( ! file_exists( $path ) ) {
				continue;
			}
			require_once $path;
			if ( ! class_exists( $class ) ) {
				continue;
			}

			$widget = new $class();
			$bytes  = (int) @filesize( $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- Informational.
			$handles = array_merge(
				method_exists( $widget, 'get_style_depends' ) ? (array) $widget->get_style_depends() : array(),
				method_exists( $widget, 'get_script_depends' ) ? (array) $widget->get_script_depends() : array()
			);
			foreach ( $handles as $handle ) {
				$bytes += self::asset_bytes( $handle );
			}

			$out[ $key ] = array(
				'file'  => $file,
				'name'  => $widget->get_name(),
				'title' => wp_specialchars_decode( (string) $widget->get_title(), ENT_QUOTES ),
				'icon'  => $widget->get_icon(),
				'bytes' => $bytes,
			);
		}
		return $out;
	}

	/**
	 * Size of a registered plugin asset (core runtime excluded: it is shared).
	 *
	 * @param string $handle Handle.
	 * @return int
	 */
	private static function asset_bytes( $handle ) {
		if ( 'toaew-core' === $handle ) {
			return 0;
		}
		foreach ( array( wp_styles(), wp_scripts() ) as $registry ) {
			if ( isset( $registry->registered[ $handle ] ) ) {
				$src  = (string) $registry->registered[ $handle ]->src;
				$path = str_replace( TOAEW_PLUGIN_URL, TOAEW_PLUGIN_DIR, strtok( $src, '?' ) );
				if ( 0 === strpos( $path, TOAEW_PLUGIN_DIR ) && file_exists( $path ) ) {
					return (int) filesize( $path );
				}
			}
		}
		return 0;
	}

	/* ------------------------------------------------------------------
	 * Admin page
	 * ------------------------------------------------------------------ */

	/**
	 * Register the page under Elementor's menu (own menu as a fallback).
	 *
	 * @return void
	 */
	public static function menu() {
		global $admin_page_hooks;

		$title = esc_html__( 'TOS Design Widgets', 'techoven-aew' );
		$label = esc_html__( 'TOS Design', 'techoven-aew' );

		if ( isset( $admin_page_hooks['elementor'] ) ) {
			add_submenu_page( 'elementor', $title, $label, 'manage_options', self::PAGE, array( __CLASS__, 'render' ) );
		} else {
			add_menu_page( $title, $label, 'manage_options', self::PAGE, array( __CLASS__, 'render' ), 'dashicons-screenoptions', 59 );
		}
	}

	/**
	 * Page URL.
	 *
	 * @param array $args Query args.
	 * @return string
	 */
	private static function url( array $args = array() ) {
		return add_query_arg( array_merge( array( 'page' => self::PAGE ), $args ), admin_url( 'admin.php' ) );
	}

	/**
	 * Form actions.
	 *
	 * @return void
	 */
	public static function handle() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'techoven-aew' ), 403 );
		}
		check_admin_referer( 'toaew_widgets' );

		$catalogue = self::catalogue();
		$keys      = array_keys( $catalogue );
		$do        = isset( $_POST['toaew_do'] ) ? sanitize_key( wp_unslash( $_POST['toaew_do'] ) ) : 'save';
		$notice    = 'saved';

		if ( 'rescan' === $do ) {
			self::scan();
			$notice = 'scanned';
		} elseif ( 'enable_all' === $do ) {
			update_option( self::OPTION_DISABLED, array() );
		} elseif ( 'disable_unused' === $do ) {
			self::scan();
			$usage    = self::usage();
			$disabled = array();
			foreach ( $catalogue as $key => $meta ) {
				if ( empty( $usage[ $meta['name'] ] ) ) {
					$disabled[] = $key;
				}
			}
			update_option( self::OPTION_DISABLED, $disabled );
			$notice = 'unused';
		} else {
			$enabled  = isset( $_POST['toaew_enabled'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['toaew_enabled'] ) ) : array();
			$disabled = array_values( array_diff( $keys, $enabled ) );
			update_option( self::OPTION_DISABLED, $disabled );
		}

		// Widget set changed: let Elementor rebuild its CSS files.
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}

		wp_safe_redirect( self::url( array( 'toaew_notice' => $notice ) ) );
		exit;
	}

	/**
	 * Human file size.
	 *
	 * @param int $bytes Bytes.
	 * @return string
	 */
	private static function kb( $bytes ) {
		return number_format_i18n( max( 0.1, $bytes / 1024 ), 1 ) . ' KB';
	}

	/**
	 * Render the page.
	 *
	 * @return void
	 */
	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( ! get_option( self::OPTION_SCANNED ) ) {
			self::scan();
		}

		$catalogue = self::catalogue();
		$disabled  = TOAEW_Widget_Loader::toaew_disabled();
		$usage     = self::usage();
		$scanned   = (int) get_option( self::OPTION_SCANNED );
		$enabled_n = 0;
		$unused_n  = 0;
		$saved     = 0;

		foreach ( $catalogue as $key => $meta ) {
			$is_on = ! in_array( $key, $disabled, true );
			$enabled_n += $is_on ? 1 : 0;
			if ( empty( $usage[ $meta['name'] ] ) ) {
				$unused_n++;
			}
			if ( ! $is_on ) {
				$saved += $meta['bytes'];
			}
		}

		$notice = isset( $_GET['toaew_notice'] ) ? sanitize_key( wp_unslash( $_GET['toaew_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only.
		$notices = array(
			'saved'   => __( 'Widget settings saved.', 'techoven-aew' ),
			'scanned' => __( 'Usage scan finished.', 'techoven-aew' ),
			'unused'  => __( 'All widgets that are not used anywhere are now switched off.', 'techoven-aew' ),
		);
		?>
		<div class="wrap toaew-wm">
			<h1><?php esc_html_e( 'TOS Design Widgets', 'techoven-aew' ); ?></h1>

			<?php if ( isset( $notices[ $notice ] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notices[ $notice ] ); ?></p></div>
			<?php endif; ?>

			<p class="toaew-wm__lead">
				<?php
				printf(
					/* translators: 1: enabled widgets, 2: total widgets, 3: unused widgets. */
					esc_html__( '%1$d of %2$d widgets are on. %3$d are not used on any page, template, popup, header or footer.', 'techoven-aew' ),
					(int) $enabled_n,
					count( $catalogue ),
					(int) $unused_n
				);
				?>
			</p>

			<div class="toaew-wm__info">
				<p><strong><?php esc_html_e( 'Already automatic:', 'techoven-aew' ); ?></strong> <?php esc_html_e( 'each widget\'s CSS and JavaScript only load on pages where that widget is used.', 'techoven-aew' ); ?></p>
				<p><strong><?php esc_html_e( 'Switching a widget off', 'techoven-aew' ); ?></strong> <?php esc_html_e( 'stops its code loading at all and removes it from the Elementor panel. Switch off widgets you do not use; switch them back on any time.', 'techoven-aew' ); ?></p>
				<?php if ( $saved > 0 ) : ?>
					<p>
						<?php
						/* translators: %s: file size. */
						printf( esc_html__( 'Switched-off widgets skip %s of code.', 'techoven-aew' ), esc_html( self::kb( $saved ) ) );
						?>
					</p>
				<?php endif; ?>
			</div>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="toaew-wm__form">
				<input type="hidden" name="action" value="toaew_widgets">
				<?php wp_nonce_field( 'toaew_widgets' ); ?>

				<div class="toaew-wm__bar">
					<button type="submit" name="toaew_do" value="save" class="button button-primary"><?php esc_html_e( 'Save changes', 'techoven-aew' ); ?></button>
					<button type="submit" name="toaew_do" value="disable_unused" class="button" data-toaew-confirm="<?php esc_attr_e( 'Switch off every widget that is not used anywhere? You can switch them back on at any time.', 'techoven-aew' ); ?>"><?php esc_html_e( 'Switch off all unused', 'techoven-aew' ); ?></button>
					<button type="submit" name="toaew_do" value="enable_all" class="button"><?php esc_html_e( 'Switch all on', 'techoven-aew' ); ?></button>
					<button type="submit" name="toaew_do" value="rescan" class="button button-link"><?php esc_html_e( 'Rescan usage', 'techoven-aew' ); ?></button>
					<span class="toaew-wm__scanned">
						<?php
						if ( $scanned ) {
							/* translators: %s: time since the scan, e.g. "5 minutes". */
							printf( esc_html__( 'Usage scanned %s ago, then kept up to date on every Elementor save.', 'techoven-aew' ), esc_html( human_time_diff( $scanned ) ) );
						}
						?>
					</span>
				</div>

				<table class="widefat striped toaew-wm__table">
					<thead>
						<tr>
							<th class="check-column"><input type="checkbox" class="toaew-wm__all" aria-label="<?php esc_attr_e( 'Switch all on / off', 'techoven-aew' ); ?>"></th>
							<th><?php esc_html_e( 'Widget', 'techoven-aew' ); ?></th>
							<th><?php esc_html_e( 'Used on', 'techoven-aew' ); ?></th>
							<th class="toaew-wm__num"><?php esc_html_e( 'Code size', 'techoven-aew' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $catalogue as $key => $meta ) : ?>
							<?php
							$is_on = ! in_array( $key, $disabled, true );
							$posts = $usage[ $meta['name'] ] ?? array();
							$id    = 'toaew-wm-' . $key;
							?>
							<tr class="<?php echo $is_on ? '' : 'is-off'; ?>">
								<th scope="row" class="check-column">
									<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="toaew_enabled[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( $is_on ); ?> data-used="<?php echo (int) count( $posts ); ?>">
								</th>
								<td>
									<label for="<?php echo esc_attr( $id ); ?>" class="toaew-wm__name">
										<i class="<?php echo esc_attr( $meta['icon'] ); ?>" aria-hidden="true"></i>
										<strong><?php echo esc_html( $meta['title'] ); ?></strong>
									</label>
									<?php if ( ! $is_on ) : ?>
										<span class="toaew-wm__badge"><?php esc_html_e( 'Off', 'techoven-aew' ); ?></span>
									<?php endif; ?>
								</td>
								<td>
									<?php if ( ! $is_on && ! empty( $posts ) ) : ?>
										<span class="toaew-wm__warn"><?php esc_html_e( 'Off but still placed on these pages:', 'techoven-aew' ); ?></span>
									<?php endif; ?>
									<?php if ( empty( $posts ) ) : ?>
										<span class="toaew-wm__unused"><?php esc_html_e( 'Not used', 'techoven-aew' ); ?></span>
									<?php else : ?>
										<?php
										/* translators: %d: number of pages / templates. */
										echo esc_html( sprintf( _n( '%d page or template', '%d pages or templates', count( $posts ), 'techoven-aew' ), count( $posts ) ) );
										?>
										<span class="toaew-wm__where">
											<?php
											$links = array();
											foreach ( array_slice( $posts, 0, 4 ) as $post_id ) {
												$title   = get_the_title( $post_id );
												$links[] = '<a href="' . esc_url( admin_url( 'post.php?post=' . (int) $post_id . '&action=elementor' ) ) . '">' . esc_html( '' !== $title ? $title : '#' . $post_id ) . '</a>';
											}
											echo wp_kses( implode( ', ', $links ), array( 'a' => array( 'href' => true ) ) );
											if ( count( $posts ) > 4 ) {
												/* translators: %d: number of further pages. */
												echo ' ' . esc_html( sprintf( __( '+%d more', 'techoven-aew' ), count( $posts ) - 4 ) );
											}
											?>
										</span>
									<?php endif; ?>
								</td>
								<td class="toaew-wm__num"><?php echo esc_html( self::kb( $meta['bytes'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<p class="submit"><button type="submit" name="toaew_do" value="save" class="button button-primary"><?php esc_html_e( 'Save changes', 'techoven-aew' ); ?></button></p>
			</form>

			<p class="description"><?php esc_html_e( 'Site-wide effects (custom cursor, grain) are switched on in Elementor → Site Settings → TOS Effects and only load when on.', 'techoven-aew' ); ?></p>
		</div>

		<style>
			.toaew-wm__lead { font-size: 14px; }
			.toaew-wm__info { max-width: 820px; margin: 14px 0 18px; padding: 10px 16px; border-left: 4px solid #2271b1; background: #fff; }
			.toaew-wm__info p { margin: 6px 0; }
			.toaew-wm__bar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin: 0 0 12px; }
			.toaew-wm__scanned { color: #646970; font-size: 12px; }
			.toaew-wm__table td, .toaew-wm__table th { vertical-align: middle; }
			.toaew-wm__name { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; }
			.toaew-wm__name i { width: 20px; color: #646970; font-size: 18px; text-align: center; }
			.toaew-wm__where { display: block; color: #646970; font-size: 12px; }
			.toaew-wm__unused { color: #996800; }
			.toaew-wm__warn { display: block; color: #b32d2e; font-weight: 600; }
			.toaew-wm__badge { margin-left: 8px; padding: 1px 8px; border-radius: 10px; background: #dcdcde; font-size: 11px; }
			.toaew-wm__num { width: 110px; text-align: right; white-space: nowrap; }
			.toaew-wm__table tr.is-off td { opacity: 0.6; }
		</style>
		<script>
			( function () {
				var form = document.querySelector( '.toaew-wm__form' );
				if ( ! form ) {
					return;
				}
				var boxes = form.querySelectorAll( 'input[name="toaew_enabled[]"]' );
				var all = form.querySelector( '.toaew-wm__all' );
				var used = <?php echo wp_json_encode( __( 'is used on %d page(s) or template(s). Switched off, it will not show there, and saving those pages in Elementor may remove it. Continue?', 'techoven-aew' ) ); ?>;

				if ( all ) {
					all.checked = Array.prototype.every.call( boxes, function ( b ) { return b.checked; } );
					all.addEventListener( 'change', function () {
						var inUse = Array.prototype.filter.call( boxes, function ( b ) { return b.checked && ( parseInt( b.getAttribute( 'data-used' ), 10 ) || 0 ) > 0; } ).length;
						if ( ! all.checked && inUse && ! window.confirm( <?php echo wp_json_encode( __( 'Some of these widgets are in use. Switched off, they will not show on those pages. Continue?', 'techoven-aew' ) ); ?> ) ) {
							all.checked = true;
							return;
						}
						Array.prototype.forEach.call( boxes, function ( b ) { b.checked = all.checked; } );
					} );
				}

				Array.prototype.forEach.call( boxes, function ( box ) {
					box.addEventListener( 'change', function () {
						var n = parseInt( box.getAttribute( 'data-used' ), 10 ) || 0;
						if ( ! box.checked && n > 0 ) {
							var name = box.closest( 'tr' ).querySelector( 'strong' ).textContent;
							if ( ! window.confirm( name + ' ' + used.replace( '%d', n ) ) ) {
								box.checked = true;
							}
						}
					} );
				} );

				Array.prototype.forEach.call( form.querySelectorAll( '[data-toaew-confirm]' ), function ( btn ) {
					btn.addEventListener( 'click', function ( event ) {
						if ( ! window.confirm( btn.getAttribute( 'data-toaew-confirm' ) ) ) {
							event.preventDefault();
						}
					} );
				} );
			}() );
		</script>
		<?php
	}
}
