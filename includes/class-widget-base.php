<?php
/**
 * Shared base class for TechOven widgets (1.20.0+).
 *
 * Handles scoped asset registration (style + optional script that depends on
 * the shared toaew-core runtime), the widget category, and image output.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/trait-style-kit.php';

/**
 * Base widget.
 */
abstract class TOAEW_Widget_Base extends \Elementor\Widget_Base {

	use TOAEW_Style_Kit;

	/**
	 * Asset slug: assets/css/{slug}.css and assets/js/{slug}.js.
	 *
	 * @var string
	 */
	protected $toaew_slug = '';

	/**
	 * Whether the widget ships a frontend script.
	 *
	 * @var bool
	 */
	protected $toaew_has_script = true;

	/**
	 * Colour controls that default to the site's Global Colors, as
	 * control name => system colour id (primary|secondary|text|accent).
	 * Follows Elementor's convention: Primary for headings, Text for body
	 * copy, Accent for buttons / links / highlights.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array();

	/**
	 * Constructor. Registers (does not enqueue) the widget's assets so they
	 * load only on pages that use the widget.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
	}

	/**
	 * Add a control; colour controls listed in $toaew_globals default to a
	 * Global Color (the hex default remains as the fallback).
	 *
	 * @param string $id      Control ID.
	 * @param array  $args    Control arguments.
	 * @param array  $options Control options.
	 * @return bool
	 */
	public function add_control( $id, array $args, $options = array() ) {
		if (
			isset( $this->toaew_globals[ $id ] )
			&& isset( $args['type'] )
			&& \Elementor\Controls_Manager::COLOR === $args['type']
			&& ! isset( $args['global'] )
		) {
			$args['global'] = array( 'default' => 'globals/colors?id=' . $this->toaew_globals[ $id ] );
		}

		return parent::add_control( $id, $args, $options );
	}

	/**
	 * A setting whose control was renamed: the value saved under the old name
	 * still counts until the page is saved with the new one.
	 *
	 * Used where an old name clashed with one Elementor or Elementor Pro uses
	 * on every widget ("animation", "sticky"), which broke the live page.
	 *
	 * @param array  $settings Settings for display.
	 * @param string $name     Current control name.
	 * @param string $old      Old control name.
	 * @return mixed
	 */
	protected function toaew_renamed_setting( array $settings, $name, $old ) {
		$raw = $this->toaew_saved_settings();
		if ( is_array( $raw ) && ! array_key_exists( $name, $raw ) && isset( $raw[ $old ] ) && is_scalar( $raw[ $old ] ) ) {
			return $raw[ $old ];
		}
		return $settings[ $name ] ?? null;
	}

	/**
	 * The settings saved on this widget (no defaults), or an empty array.
	 *
	 * Elementor also builds a blank copy of every widget (a "type instance")
	 * for the editor panel and asset lists. Its data is null, and get_data()
	 * on it is a fatal error (500 on activation or when saving), so it is
	 * never asked.
	 *
	 * @return array
	 */
	protected function toaew_saved_settings() {
		if ( method_exists( $this, 'is_type_instance' ) && $this->is_type_instance() ) {
			return array();
		}
		try {
			$raw = $this->get_data( 'settings' );
		} catch ( \Throwable $error ) {
			return array();
		}
		return is_array( $raw ) ? $raw : array();
	}

	/**
	 * Register the shared frontend runtime.
	 *
	 * @return void
	 */
	public static function toaew_register_core() {
		if ( ! wp_script_is( 'toaew-core', 'registered' ) ) {
			wp_register_script(
				'toaew-core',
				TOAEW_PLUGIN_URL . 'assets/js/toaew-core.js',
				array(),
				TOAEW_VERSION,
				true
			);
		}
	}

	/**
	 * Register this widget's style and script handles.
	 *
	 * @return void
	 */
	protected function toaew_register_assets() {
		$handle = 'toaew-' . $this->toaew_slug;

		if ( ! wp_style_is( $handle, 'registered' ) ) {
			wp_register_style(
				$handle,
				TOAEW_PLUGIN_URL . 'assets/css/' . $this->toaew_slug . '.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( $this->toaew_has_script ) {
			self::toaew_register_core();

			if ( ! wp_script_is( $handle, 'registered' ) ) {
				wp_register_script(
					$handle,
					TOAEW_PLUGIN_URL . 'assets/js/' . $this->toaew_slug . '.js',
					array( 'toaew-core' ),
					TOAEW_VERSION,
					true
				);
			}
		}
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
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array_merge( array( 'toaew-' . $this->toaew_slug ), $this->toaew_icon_font_handles() );
	}

	/**
	 * Stylesheets of the icon libraries this widget's icons come from.
	 *
	 * Elementor loads an icon font (Font Awesome, custom icon sets) on the
	 * live page only for icons it finds in style controls; icons picked inside
	 * repeater rows are missed, so they showed as nothing or as boxes unless
	 * something else on the page used the same library. With "Inline Font
	 * Icons" on, Font Awesome icons are inline SVG and need no stylesheet.
	 *
	 * @return string[]
	 */
	protected function toaew_icon_font_handles() {
		if ( ! class_exists( '\Elementor\Icons_Manager' ) || ! method_exists( '\Elementor\Icons_Manager', 'get_icon_manager_tabs' ) ) {
			return array();
		}

		// Saved values only: cheap, and no icon a visitor can see is a default.
		$libs = array();
		self::toaew_icon_libraries( $this->toaew_saved_settings(), $libs );
		if ( ! $libs ) {
			return array();
		}

		// A helper for loading fonts must never break the page.
		try {
			$inline = method_exists( '\Elementor\Icons_Manager', 'is_font_icon_inline_svg' ) && \Elementor\Icons_Manager::is_font_icon_inline_svg();
			$tabs   = \Elementor\Icons_Manager::get_icon_manager_tabs();
		} catch ( \Throwable $error ) {
			return array();
		}
		$tabs    = is_array( $tabs ) ? $tabs : array();
		$handles = array();
		foreach ( array_keys( $libs ) as $lib ) {
			if ( empty( $tabs[ $lib ]['name'] ) || ( $inline && ( 0 === strpos( $lib, 'fa-' ) || 'eicons' === $lib ) ) ) {
				continue;
			}
			$handles[] = 'elementor-icons-' . $tabs[ $lib ]['name'];
		}

		return $handles;
	}

	/**
	 * Collect icon libraries from settings (icon controls, also inside
	 * repeater rows).
	 *
	 * @param mixed $value Settings or part of them.
	 * @param array $libs  Libraries found, as keys.
	 * @param int   $depth Nesting depth.
	 * @return void
	 */
	public static function toaew_icon_libraries( $value, array &$libs, $depth = 0 ) {
		if ( ! is_array( $value ) || $depth > 4 ) {
			return;
		}
		if ( isset( $value['library'], $value['value'] ) && is_string( $value['library'] ) && '' !== $value['library'] && 'svg' !== $value['library'] && ! empty( $value['value'] ) ) {
			$libs[ $value['library'] ] = true;
			return;
		}
		foreach ( $value as $part ) {
			self::toaew_icon_libraries( $part, $libs, $depth + 1 );
		}
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return $this->toaew_has_script ? array( 'toaew-core', 'toaew-' . $this->toaew_slug ) : array();
	}

	/**
	 * Print an image from a MEDIA control value.
	 *
	 * Uses wp_get_attachment_image() for library images (srcset, sizes,
	 * width/height to prevent layout shift, library alt text) and falls back
	 * to a plain <img> for external URLs / placeholders.
	 *
	 * @param mixed  $media MEDIA control value (id, url, alt).
	 * @param string $size  Registered image size.
	 * @param array  $attrs Extra attributes (class, alt, loading…).
	 * @return string HTML (escaped) or ''.
	 */
	protected function toaew_image_html( $media, $size = 'large', array $attrs = array() ) {
		if ( ! is_array( $media ) ) {
			return '';
		}

		$id  = isset( $media['id'] ) ? (int) $media['id'] : 0;
		$url = isset( $media['url'] ) ? (string) $media['url'] : '';

		if ( ! isset( $attrs['loading'] ) ) {
			$attrs['loading'] = 'lazy';
		}

		if ( ! isset( $attrs['decoding'] ) ) {
			$attrs['decoding'] = 'async';
		}

		if ( $id > 0 && function_exists( 'wp_get_attachment_image' ) ) {
			$html = wp_get_attachment_image( $id, $size, false, $attrs );

			if ( $html ) {
				return $html;
			}
		}

		if ( '' === $url ) {
			return '';
		}

		if ( ! isset( $attrs['alt'] ) ) {
			$attrs['alt'] = isset( $media['alt'] ) ? (string) $media['alt'] : '';
		}

		$html = '<img src="' . esc_url( $url ) . '"';

		foreach ( $attrs as $name => $value ) {
			$html .= ' ' . preg_replace( '/[^a-z0-9_-]/i', '', $name ) . '="' . esc_attr( $value ) . '"';
		}

		return $html . '>';
	}

	/**
	 * Image URL from a MEDIA control value at a given size.
	 *
	 * @param mixed  $media MEDIA control value.
	 * @param string $size  Image size.
	 * @return string
	 */
	protected function toaew_image_url( $media, $size = 'large' ) {
		if ( ! is_array( $media ) ) {
			return '';
		}

		$id = isset( $media['id'] ) ? (int) $media['id'] : 0;

		if ( $id > 0 && function_exists( 'wp_get_attachment_image_url' ) ) {
			$url = wp_get_attachment_image_url( $id, $size );

			if ( $url ) {
				return $url;
			}
		}

		return isset( $media['url'] ) ? (string) $media['url'] : '';
	}

	/**
	 * Add a Typography group control, optionally with design defaults.
	 *
	 * Defaults are real control values (not CSS), so Elementor loads the
	 * chosen Google font and the editor shows the values in the panel.
	 *
	 * @param string $name     Control name.
	 * @param string $label    Label.
	 * @param string $selector CSS selector.
	 * @param array  $defaults Keys: family, weight, transform, size (px),
	 *                         size_tablet, size_mobile, line_height (em),
	 *                         spacing (em).
	 * @return void
	 */
	protected function toaew_typography( $name, $label, $selector, array $defaults = array() ) {
		$fields = array();

		if ( ! empty( $defaults ) ) {
			$fields['typography'] = array( 'default' => 'yes' );
		}

		if ( isset( $defaults['family'] ) ) {
			$fields['font_family'] = array( 'default' => $defaults['family'] );
		}

		if ( isset( $defaults['weight'] ) ) {
			$fields['font_weight'] = array( 'default' => (string) $defaults['weight'] );
		}

		if ( isset( $defaults['transform'] ) ) {
			$fields['text_transform'] = array( 'default' => $defaults['transform'] );
		}

		if ( isset( $defaults['size'] ) ) {
			$fields['font_size'] = array(
				'default' => array(
					'unit' => 'px',
					'size' => $defaults['size'],
				),
			);

			foreach ( array( 'tablet', 'mobile' ) as $device ) {
				if ( isset( $defaults[ 'size_' . $device ] ) ) {
					$fields['font_size'][ $device . '_default' ] = array(
						'unit' => 'px',
						'size' => $defaults[ 'size_' . $device ],
					);
				}
			}
		}

		if ( isset( $defaults['line_height'] ) ) {
			$fields['line_height'] = array(
				'default' => array(
					'unit' => 'em',
					'size' => $defaults['line_height'],
				),
			);
		}

		if ( isset( $defaults['spacing'] ) ) {
			$fields['letter_spacing'] = array(
				'default' => array(
					'unit' => 'em',
					'size' => $defaults['spacing'],
				),
			);
		}

		$args = array(
			'name'     => $name,
			'label'    => $label,
			'selector' => $selector,
		);

		if ( ! empty( $fields ) ) {
			$args['fields_options'] = $fields;
		}

		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), $args );
	}

	/**
	 * Add a color control writing a custom property on a selector.
	 *
	 * @param string $name     Control name.
	 * @param string $label    Label.
	 * @param string $css_var  Custom property.
	 * @param string $selector Selector (e.g. {{WRAPPER}} .toaew-x).
	 * @param string $default  Default color.
	 * @param array  $extra    Extra selectors => declarations.
	 * @return void
	 */
	protected function toaew_color( $name, $label, $css_var, $selector, $default = '', array $extra = array() ) {
		$args = array(
			'label'     => $label,
			'type'      => \Elementor\Controls_Manager::COLOR,
			'selectors' => array_merge( array( $selector => $css_var . ': {{VALUE}};' ), $extra ),
		);

		if ( '' !== $default ) {
			$args['default'] = $default;
		}

		$this->add_control( $name, $args );
	}

	/**
	 * Saved Elementor templates, for a template picker control. The list is
	 * only fetched in the editor / admin, never on a normal page view.
	 *
	 * @return array<string, string>
	 */
	protected function toaew_saved_template_options() {
		$options = array( '' => esc_html__( '— Select a template —', 'techoven-aew' ) );
		if ( ! is_admin() && ! wp_doing_ajax() && ! isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context check.
			return $options;
		}
		$ids = get_posts(
			array(
				'post_type'      => 'elementor_library',
				'post_status'    => 'publish',
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		foreach ( $ids as $id ) {
			$options[ (string) $id ] = get_the_title( $id ) . ' (#' . $id . ')';
		}
		return $options;
	}

	/**
	 * Print a saved Elementor template, guarding against a template that
	 * contains the widget showing it.
	 *
	 * @param int $template_id Template post ID.
	 * @return void
	 */
	protected function toaew_print_saved_template( $template_id ) {
		static $depth = 0;

		$template_id = absint( $template_id );
		if ( ! $template_id || $depth > 1 || ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->frontend ) ) {
			return;
		}
		if ( 'publish' !== get_post_status( $template_id ) && ! current_user_can( 'edit_post', $template_id ) ) {
			return;
		}
		++$depth;
		echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor renders and escapes its own content.
		--$depth;
	}

	/**
	 * Whether the widget is being rendered inside the Elementor editor.
	 *
	 * @return bool
	 */
	protected function toaew_is_edit_mode() {
		return class_exists( '\Elementor\Plugin' )
			&& isset( \Elementor\Plugin::$instance->editor )
			&& \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	/**
	 * Numeric slider value with fallback.
	 *
	 * @param mixed $value    Slider control value.
	 * @param float $fallback Default.
	 * @return float
	 */
	protected function toaew_size( $value, $fallback ) {
		if ( is_array( $value ) && isset( $value['size'] ) && '' !== $value['size'] && is_numeric( $value['size'] ) ) {
			return (float) $value['size'];
		}

		return (float) $fallback;
	}

	/**
	 * Render a link-wrapped or plain button from text + URL settings.
	 *
	 * @param string $key   Render attribute key.
	 * @param string $text  Button text.
	 * @param mixed  $link  URL control value.
	 * @param string $class CSS class.
	 * @return void
	 */
	protected function toaew_render_button( $key, $text, $link, $class ) {
		if ( '' === trim( (string) $text ) ) {
			return;
		}

		$this->add_render_attribute( $key, 'class', $class );

		if ( is_array( $link ) && ! empty( $link['url'] ) ) {
			$this->add_link_attributes( $key, $link );
		}
		?>
		<a <?php $this->print_render_attribute_string( $key ); ?>><?php echo esc_html( $text ); ?></a>
		<?php
	}
}
