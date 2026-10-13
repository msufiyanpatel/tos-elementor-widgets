<?php
/**
 * Helpers for Elementor global colors in var-driven widget output.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build Elementor selectors that write a color into a CSS custom property.
 *
 * @param string $css_var  Custom property name, e.g. --toaew-btn-color.
 * @param string $selector CSS selector; defaults to the widget wrapper.
 * @return array<string, string>
 */
function toaew_color_var_selectors( $css_var, $selector = '{{WRAPPER}}' ) {
	return array(
		$selector => $css_var . ': {{VALUE}};',
	);
}

/**
 * Convert an Elementor global color reference to a CSS custom property.
 *
 * @param string $global_ref Reference such as globals/colors?id=primary.
 * @return string CSS var() value or empty string.
 */
function toaew_global_color_to_css_var( $global_ref ) {
	if ( ! is_string( $global_ref ) || 0 !== strpos( $global_ref, 'globals/colors?id=' ) ) {
		return '';
	}

	$id = preg_replace( '/[^A-Za-z0-9_-]/', '', substr( $global_ref, strlen( 'globals/colors?id=' ) ) );

	if ( '' === $id ) {
		return '';
	}

	// Match Elementor's own formatting (see core/files/css/base.php).
	return 'var( --e-global-color-' . $id . ' )';
}

/**
 * Resolve a global color ID from the active Elementor kit.
 *
 * @param string $color_id Global color _id (e.g. primary, 6f58bb5).
 * @return string Hex/rgba color or empty string.
 */
function toaew_kit_color_by_id( $color_id ) {
	if ( ! is_string( $color_id ) || '' === $color_id ) {
		return '';
	}

	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return '';
	}

	$kits_manager = \Elementor\Plugin::$instance->kits_manager;

	if ( ! $kits_manager || ! method_exists( $kits_manager, 'get_active_kit_for_frontend' ) ) {
		return '';
	}

	$kit = $kits_manager->get_active_kit_for_frontend();

	if ( ! $kit || ! method_exists( $kit, 'get_settings_for_display' ) ) {
		return '';
	}

	$groups = array( 'system_colors', 'custom_colors' );

	foreach ( $groups as $group ) {
		$items = $kit->get_settings_for_display( $group );

		if ( ! is_array( $items ) ) {
			continue;
		}

		foreach ( $items as $item ) {
			if (
				! empty( $item['_id'] ) &&
				$color_id === $item['_id'] &&
				! empty( $item['color'] ) &&
				is_string( $item['color'] )
			) {
				return $item['color'];
			}
		}
	}

	return '';
}

/**
 * Turn a global color reference into a value for inline CSS.
 *
 * Returns Elementor's own custom property, e.g.
 * "var( --e-global-color-primary, #6EC1E4 )", so the color keeps following
 * Site Settings → Global Colors even when the page HTML is cached. The kit's
 * current hex is added as a fallback for contexts without the kit CSS.
 *
 * @param string $global_ref Global reference string (globals/colors?id=…).
 * @return string CSS value or empty string.
 */
function toaew_global_color_to_value( $global_ref ) {
	$css_var = toaew_global_color_to_css_var( $global_ref );

	if ( '' === $css_var ) {
		return '';
	}

	$color_id  = substr( $global_ref, strlen( 'globals/colors?id=' ) );
	$kit_color = toaew_kit_color_by_id( $color_id );

	if ( '' !== $kit_color && preg_match( '/^(#[0-9a-f]{3,8}|rgba?\([^)]*\)|hsla?\([^)]*\))$/i', trim( $kit_color ) ) ) {
		return substr( $css_var, 0, -2 ) . ', ' . trim( $kit_color ) . ' )';
	}

	return $css_var;
}

/**
 * Merge raw __globals__ from widget settings into display settings.
 *
 * get_settings_for_display() does not always retain __globals__, which breaks
 * manual inline CSS variable output in render().
 *
 * @param \Elementor\Controls_Stack $element  Widget instance.
 * @param array                     $settings Display settings.
 * @return array
 */
function toaew_merge_widget_globals( $element, array $settings ) {
	if ( ! is_object( $element ) || ! method_exists( $element, 'get_settings' ) ) {
		return $settings;
	}

	$globals = $element->get_settings( '__globals__' );

	if ( is_array( $globals ) && ! empty( $globals ) ) {
		$settings['__globals__'] = $globals;
	}

	return $settings;
}

/**
 * Resolve a color control for manual inline CSS variable output.
 *
 * Used for repeater slide colors and any value still emitted in render().
 * Widget-level colors should use toaew_color_var_selectors() on controls.
 *
 * @param array  $settings     Settings array (display + merged globals).
 * @param string $control_name Color control key.
 * @return string Resolved color or empty string.
 */
function toaew_resolve_color( array $settings, $control_name ) {
	$globals = array();

	if ( isset( $settings['__globals__'] ) && is_array( $settings['__globals__'] ) ) {
		$globals = $settings['__globals__'];
	}

	$global_ref = '';

	if ( ! empty( $globals[ $control_name ] ) && is_string( $globals[ $control_name ] ) ) {
		$global_ref = $globals[ $control_name ];
	}

	$value = isset( $settings[ $control_name ] ) ? $settings[ $control_name ] : '';

	if ( '' === $global_ref && is_string( $value ) && 0 === strpos( $value, 'globals/colors?id=' ) ) {
		$global_ref = $value;
	}

	if ( '' === $global_ref && 'global' === $value && ! empty( $globals[ $control_name ] ) ) {
		$global_ref = $globals[ $control_name ];
	}

	if ( '' !== $global_ref ) {
		return toaew_css_value( toaew_global_color_to_value( $global_ref ) );
	}

	if ( ! is_string( $value ) || '' === $value || 'global' === $value ) {
		return '';
	}

	return toaew_css_value( $value );
}

/**
 * Make a value safe to place inside an inline style="" declaration.
 *
 * Attribute escaping alone stops HTML injection but still lets a value
 * such as "0; background:url(//evil)" add extra declarations. Strip the
 * characters that end or nest a declaration, plus url()/expression()
 * payloads, so a setting can only ever produce a single CSS value.
 *
 * @param mixed $value Raw value.
 * @return string Sanitized value, or '' when nothing safe remains.
 */
function toaew_css_value( $value ) {
	if ( ! is_scalar( $value ) ) {
		return '';
	}

	$value = (string) $value;

	if ( preg_match( '/url\s*\(|expression\s*\(|javascript:|@import/i', $value ) ) {
		return '';
	}

	$value = preg_replace( '/[;{}<>"\'\\\\]/', '', $value );

	return trim( (string) $value );
}

/**
 * Return $value when it is one of $allowed, otherwise $default.
 *
 * Used for SELECT controls whose value lands in CSS: saved data can be
 * edited outside the panel, so never trust it to match the options list.
 *
 * @param mixed    $value   Raw value.
 * @param string[] $allowed Allowed values.
 * @param string   $default Fallback value.
 * @return string
 */
function toaew_css_choice( $value, array $allowed, $default ) {
	return ( is_string( $value ) && in_array( $value, $allowed, true ) ) ? $value : $default;
}

/**
 * Validate a CSS easing function (keyword, cubic-bezier() or steps()).
 *
 * @param mixed  $value   Raw easing value.
 * @param string $default Fallback easing.
 * @return string
 */
function toaew_css_easing( $value, $default = 'ease' ) {
	if ( ! is_string( $value ) ) {
		return $default;
	}

	$value = trim( $value );

	if ( in_array( $value, array( 'ease', 'ease-in', 'ease-out', 'ease-in-out', 'linear', 'step-start', 'step-end' ), true ) ) {
		return $value;
	}

	$number = '-?\d*\.?\d+';

	if ( preg_match( '/^cubic-bezier\(\s*' . $number . '\s*,\s*' . $number . '\s*,\s*' . $number . '\s*,\s*' . $number . '\s*\)$/i', $value ) ) {
		return $value;
	}

	if ( preg_match( '/^steps\(\s*\d+\s*(,\s*(jump-start|jump-end|jump-none|jump-both|start|end)\s*)?\)$/i', $value ) ) {
		return $value;
	}

	return $default;
}

/**
 * Sanitize a space-separated list of CSS class names.
 *
 * @param mixed $classes Raw class string.
 * @return string
 */
function toaew_sanitize_class_list( $classes ) {
	if ( ! is_string( $classes ) || '' === trim( $classes ) ) {
		return '';
	}

	$clean = array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', trim( $classes ) ) ) );

	return implode( ' ', $clean );
}

/**
 * Options for "HTML Tag" controls on widget headings.
 *
 * @return array<string, string>
 */
function toaew_heading_tag_options() {
	return array(
		'h1'   => 'H1',
		'h2'   => 'H2',
		'h3'   => 'H3',
		'h4'   => 'H4',
		'h5'   => 'H5',
		'h6'   => 'H6',
		'div'  => 'div',
		'span' => 'span',
		'p'    => 'p',
	);
}

/**
 * Validate a heading tag setting against toaew_heading_tag_options().
 *
 * @param mixed  $value   Saved value.
 * @param string $default Fallback tag.
 * @return string
 */
function toaew_heading_tag( $value, $default = 'h2' ) {
	return toaew_css_choice( $value, array_keys( toaew_heading_tag_options() ), $default );
}

/**
 * Color selectors for a heading-capable element.
 *
 * Writes the custom property (as toaew_color_var_selectors() does) and also
 * sets `color` directly on the heading. Site Settings → Typography → H1–H6
 * colors use ".elementor-kit-N h2" (0,1,1), which beats the widget CSS's
 * single-class var() rule, so without the direct rule a color chosen in the
 * widget would be ignored whenever the site defines heading colors.
 *
 * @param string $css_var          Custom property name.
 * @param string $var_selector     Element that receives the custom property.
 * @param string $heading_selector Heading element selector.
 * @return array<string, string>
 */
function toaew_heading_color_selectors( $css_var, $var_selector, $heading_selector ) {
	return array(
		$var_selector     => $css_var . ': {{VALUE}};',
		$heading_selector => 'color: {{VALUE}};',
	);
}

/**
 * Escape a title and turn {curly braces} into a highlight span.
 *
 * "Eight steps. {One team} responsible" → Eight steps. <span class="…">One
 * team</span> responsible. Line breaks become <br>.
 *
 * @param string $text  Raw title text.
 * @param string $class CSS class for the highlight span.
 * @return string Safe HTML.
 */
function toaew_highlight_text( $text, $class ) {
	$html = esc_html( (string) $text );
	$html = preg_replace( '/\{([^{}]+)\}/', '<span class="' . esc_attr( $class ) . '">$1</span>', $html );

	return nl2br( $html, false );
}

/**
 * Allowed inline HTML for short rich text fields (notes, meta lines).
 *
 * @return array<string, array<string, bool>>
 */
function toaew_inline_kses() {
	return array(
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'i'      => array(),
		'br'     => array(),
		'span'   => array( 'class' => true ),
		'a'      => array(
			'href'   => true,
			'target' => true,
			'rel'    => true,
			'title'  => true,
		),
	);
}

/**
 * Sanitize a Pricing Toggle group name (shared by the toggle and tables).
 *
 * @param mixed $group Raw group.
 * @return string Lowercase [a-z0-9-], default "billing".
 */
function toaew_toggle_group( $group ) {
	$group = strtolower( preg_replace( '/[^A-Za-z0-9-]/', '', (string) $group ) );

	return '' !== $group ? $group : 'billing';
}
