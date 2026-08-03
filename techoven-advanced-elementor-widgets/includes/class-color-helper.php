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

	$id = substr( $global_ref, strlen( 'globals/colors?id=' ) );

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
 * Resolve a global color reference to a concrete color via Elementor's data API.
 *
 * @param string $global_ref Global reference string.
 * @return string Hex/rgba color, CSS var(), or empty string.
 */
function toaew_global_color_to_value( $global_ref ) {
	if ( ! is_string( $global_ref ) || '' === $global_ref ) {
		return '';
	}

	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return toaew_global_color_to_css_var( $global_ref );
	}

	$plugin = \Elementor\Plugin::$instance;

	if ( isset( $plugin->data_manager_v2 ) ) {
		$data = $plugin->data_manager_v2->run( $global_ref );

		if ( ! empty( $data['value'] ) && is_string( $data['value'] ) ) {
			return $data['value'];
		}
	}

	if ( 0 === strpos( $global_ref, 'globals/colors?id=' ) ) {
		$color_id = substr( $global_ref, strlen( 'globals/colors?id=' ) );
		$kit_color = toaew_kit_color_by_id( $color_id );

		if ( '' !== $kit_color ) {
			return $kit_color;
		}
	}

	return toaew_global_color_to_css_var( $global_ref );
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
		return toaew_global_color_to_value( $global_ref );
	}

	if ( ! is_string( $value ) || '' === $value || 'global' === $value ) {
		return '';
	}

	return $value;
}
