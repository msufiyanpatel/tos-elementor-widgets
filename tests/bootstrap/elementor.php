<?php
/**
 * Minimal Elementor class stubs (controls registry, render attributes,
 * defaults incl. repeaters, Elementor-style CSS generation for debugging).
 *
 * @package TOAEW\Tests
 */

namespace Elementor;

// Command line only: never executable through a web request.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

class Controls_Manager {
	const TAB_CONTENT = 'content';
	const TAB_STYLE   = 'style';
	public static function __callStatic( $n, $a ) { return $n; }
	const TEXT = 'text'; const TEXTAREA = 'textarea'; const SELECT = 'select'; const URL = 'url';
	const ICONS = 'icons'; const DATE_TIME = 'date_time'; const SWITCHER = 'switcher'; const SLIDER = 'slider'; const DIMENSIONS = 'dimensions';
	const CHOOSE = 'choose'; const COLOR = 'color'; const HEADING = 'heading'; const RAW_HTML = 'raw_html';
	const NUMBER = 'number'; const REPEATER = 'repeater'; const MEDIA = 'media'; const WYSIWYG = 'wysiwyg';
	const SELECT2 = 'select2'; const HIDDEN = 'hidden'; const DIVIDER = 'divider'; const GALLERY = 'gallery'; const POPOVER_TOGGLE = 'popover_toggle';
}
class Group_Control_Typography { public static function get_type() { return 'typography'; } }
class Group_Control_Box_Shadow { public static function get_type() { return 'box-shadow'; } }
class Group_Control_Border { public static function get_type() { return 'border'; } }
class Group_Control_Background { public static function get_type() { return 'background'; } }
class Group_Control_Text_Shadow { public static function get_type() { return 'text-shadow'; } }
class Group_Control_Css_Filter { public static function get_type() { return 'css-filter'; } }
class Utils { public static function get_placeholder_image_src() { return 'placeholder.png'; } }
class Icons_Manager {
	public static $inline = false;
	public static function is_font_icon_inline_svg() { return self::$inline; }
	public static function get_icon_manager_tabs() {
		return array(
			'fa-solid'   => array( 'name' => 'fa-solid' ),
			'fa-regular' => array( 'name' => 'fa-regular' ),
			'fa-brands'  => array( 'name' => 'fa-brands' ),
			'my-set'     => array( 'name' => 'my-set' ),
		);
	}
	public static function render_icon( $icon, $attrs = array() ) {
		echo '<i class="' . htmlspecialchars( $icon['value'] ?? '' ) . '" aria-hidden="true"></i>';
		return true;
	}
}
class Plugin { public static $instance; }

class Controls_Stack_Stub {
	protected $controls = array();
	protected $settings_override = array();
	public function start_controls_section( $id, $a = array() ) {}
	public function end_controls_section() {}
	public function start_controls_tabs( $id, $a = array() ) {}
	public function end_controls_tabs() {}
	public function start_controls_tab( $id, $a = array() ) {}
	public function end_controls_tab() {}
	public function start_popover() {}
	public function end_popover() {}
	public function add_control( $id, array $args, $options = array() ) { $this->controls[ $id ] = $args; return true; }
	public function add_responsive_control( $id, $args ) { $args['responsive'] = true; $this->controls[ $id ] = $args; }
	public $groups = array();
	public function add_group_control( $type, $args ) { $args['group_type'] = $type; $this->groups[] = $args; }
	public function get_controls() { return $this->controls; }
}
class Repeater extends Controls_Stack_Stub {}

abstract class Widget_Base extends Controls_Stack_Stub {
	private $attrs = array();
	private static $n = 0;
	private $id;
	public function __construct( $data = array(), $args = null ) {
		$this->id = isset( $data['id'] ) ? (string) $data['id'] : dechex( random_int( 0x100000, 0xffffff ) );
		$this->register_controls();
		$this->settings_override = $data['settings'] ?? array();
		$this->type_instance     = empty( $data );
	}
	private $type_instance = false;
	public function is_type_instance() { return $this->type_instance; }
	public function get_id() { return $this->id; }
	/** Saved data only (no defaults), like Elementor's get_data(). */
	public function get_data( $k = null ) {
		if ( $this->type_instance ) {
			// Elementor: $data is null, sanitize_settings( null ) throws a TypeError.
			throw new \TypeError( 'sanitize_settings(): Argument #1 ($settings) must be of type array, null given' );
		}
		$d = array( 'settings' => $this->settings_override );
		return $k ? ( $d[ $k ] ?? null ) : $d;
	}
	public function get_id_int() { return hexdec( $this->id ); }
	protected function defaults() {
		$out = array();
		foreach ( $this->controls as $id => $c ) {
			$d = $c['default'] ?? '';
			if ( 'repeater' === ( $c['type'] ?? '' ) && is_array( $d ) ) {
				$fields = $c['fields'] ?? array();
				foreach ( $d as $i => $row ) {
					foreach ( $fields as $fid => $f ) {
						if ( ! array_key_exists( $fid, $row ) ) {
							$row[ $fid ] = $f['default'] ?? '';
						}
					}
					$row['_id'] = $this->id . 'r' . $i;
					$d[ $i ] = $row;
				}
			}
			$out[ $id ] = $d;
		}
		return array_merge( $out, $this->settings_override );
	}
	public function get_settings_for_display( $k = null ) { $s = $this->defaults(); return $k ? ( $s[ $k ] ?? null ) : $s; }
	public function get_settings( $k = null ) { return $this->get_settings_for_display( $k ); }
	public function add_render_attribute( $el, $key = null, $value = null, $overwrite = false ) {
		if ( is_array( $key ) ) {
			foreach ( $key as $k => $v ) { $this->add_render_attribute( $el, $k, $v ); }
			return $this;
		}
		foreach ( (array) $value as $v ) { $this->attrs[ $el ][ $key ][] = $v; }
		return $this;
	}
	public function add_link_attributes( $el, $url ) {
		$this->add_render_attribute( $el, 'href', $url['url'] );
		if ( ! empty( $url['is_external'] ) ) { $this->add_render_attribute( $el, 'target', '_blank' ); }
	}
	public function get_render_attribute_string( $el ) {
		$out = array();
		foreach ( $this->attrs[ $el ] ?? array() as $k => $vals ) {
			$vals = array_filter( $vals, function ( $v ) { return '' !== $v && null !== $v; } );
			$out[] = $k . '="' . htmlspecialchars( implode( ' ', $vals ), ENT_QUOTES ) . '"';
		}
		return implode( ' ', $out );
	}
	public function print_render_attribute_string( $el ) { echo $this->get_render_attribute_string( $el ); }
	public function render_public() { $this->render(); }

	private static function fill( $tpl, $value, $control ) {
		if ( isset( $control['selectors_dictionary'] ) && is_string( $value ) && isset( $control['selectors_dictionary'][ $value ] ) ) {
			$value = $control['selectors_dictionary'][ $value ];
		}
		if ( is_array( $value ) ) {
			if ( isset( $value['top'] ) ) {
				if ( '' === $value['top'] ) { return null; }
				$u = $value['unit'] ?? 'px';
				return str_replace( array( '{{TOP}}', '{{RIGHT}}', '{{BOTTOM}}', '{{LEFT}}', '{{UNIT}}' ), array( $value['top'], $value['right'], $value['bottom'], $value['left'], $u ), $tpl );
			}
			if ( ! isset( $value['size'] ) || '' === $value['size'] ) { return null; }
			return str_replace( array( '{{SIZE}}', '{{UNIT}}' ), array( $value['size'], $value['unit'] ?? '' ), $tpl );
		}
		if ( '' === $value || null === $value ) { return null; }
		return str_replace( '{{VALUE}}', $value, $tpl );
	}

	private function rules( $controls, $values, $wrapper, $item = '' ) {
		$css = array( 'desktop' => '', 'tablet' => '', 'mobile' => '' );
		foreach ( $controls as $id => $c ) {
			if ( empty( $c['selectors'] ) ) { continue; }
			$devices = array( 'desktop' => $values[ $id ] ?? ( $c['default'] ?? '' ) );
			if ( ! empty( $c['responsive'] ) ) {
				$devices['tablet'] = $values[ $id . '_tablet' ] ?? ( $c['tablet_default'] ?? '' );
				$devices['mobile'] = $values[ $id . '_mobile' ] ?? ( $c['mobile_default'] ?? '' );
			}
			foreach ( $devices as $dev => $val ) {
				foreach ( $c['selectors'] as $sel => $tpl ) {
					$decl = self::fill( $tpl, $val, $c );
					if ( null === $decl ) { continue; }
					$sel = str_replace( array( '{{WRAPPER}}', '{{CURRENT_ITEM}}' ), array( $wrapper, $item ), $sel );
					$css[ $dev ] .= $sel . '{' . $decl . "}\n";
				}
			}
		}
		return $css;
	}

	public function get_css() {
		$wrapper = '.elementor-element-' . $this->get_id();
		$values  = $this->defaults();
		$css     = $this->rules( $this->controls, $values, $wrapper );
		foreach ( $this->controls as $id => $c ) {
			if ( 'repeater' === ( $c['type'] ?? '' ) && is_array( $values[ $id ] ?? null ) ) {
				foreach ( $values[ $id ] as $row ) {
					$r = $this->rules( $c['fields'] ?? array(), $row, $wrapper, '.elementor-repeater-item-' . ( $row['_id'] ?? '' ) );
					foreach ( $r as $d => $v ) { $css[ $d ] .= $v; }
				}
			}
		}
		foreach ( $this->groups as $g ) {
			if ( 'typography' !== $g['group_type'] || empty( $g['fields_options'] ) ) { continue; }
			$f   = $g['fields_options'];
			$sel = str_replace( '{{WRAPPER}}', $wrapper, $g['selector'] );
			$d   = '';
			if ( isset( $f['font_family']['default'] ) ) { $d .= 'font-family:"' . $f['font_family']['default'] . '",sans-serif;'; }
			if ( isset( $f['font_weight']['default'] ) ) { $d .= 'font-weight:' . $f['font_weight']['default'] . ';'; }
			if ( isset( $f['text_transform']['default'] ) ) { $d .= 'text-transform:' . $f['text_transform']['default'] . ';'; }
			if ( isset( $f['line_height']['default'] ) ) { $d .= 'line-height:' . $f['line_height']['default']['size'] . $f['line_height']['default']['unit'] . ';'; }
			if ( isset( $f['letter_spacing']['default'] ) ) { $d .= 'letter-spacing:' . $f['letter_spacing']['default']['size'] . $f['letter_spacing']['default']['unit'] . ';'; }
			if ( isset( $f['font_size']['default'] ) ) { $d .= 'font-size:' . $f['font_size']['default']['size'] . 'px;'; }
			$css['desktop'] .= $sel . '{' . $d . "}\n";
			foreach ( array( 'tablet', 'mobile' ) as $dev ) {
				if ( isset( $f['font_size'][ $dev . '_default' ] ) ) {
					$css[ $dev ] .= $sel . '{font-size:' . $f['font_size'][ $dev . '_default' ]['size'] . "px}\n";
				}
			}
		}
		return $css['desktop'] . "@media(max-width:1024px){\n" . $css['tablet'] . "}\n@media(max-width:767px){\n" . $css['mobile'] . "}\n";
	}

	public function get_prefix_classes() {
		$out    = array();
		$values = $this->defaults();
		foreach ( $this->controls as $id => $c ) {
			if ( empty( $c['prefix_class'] ) ) { continue; }
			if ( ! empty( $c['responsive'] ) && false !== strpos( $c['prefix_class'], '%s' ) ) {
				// As Elementor: one class per device, '%s' = '' / -tablet / -mobile.
				foreach ( array( '' => '', '-tablet' => '_tablet', '-mobile' => '_mobile' ) as $device => $suffix ) {
					$v = $values[ $id . $suffix ] ?? ( $c[ ltrim( $suffix, '_' ) . '_default' ] ?? ( '' === $suffix ? ( $c['default'] ?? '' ) : '' ) );
					if ( '' !== $v ) { $out[] = sprintf( $c['prefix_class'], $device ) . $v; }
				}
				continue;
			}
			$v = $values[ $id ] ?? '';
			if ( '' !== $v ) { $out[] = $c['prefix_class'] . $v; }
		}
		return implode( ' ', $out );
	}
}
