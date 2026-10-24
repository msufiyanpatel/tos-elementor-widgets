<?php
/**
 * Site-wide extensions: TOS Cursor (+ Magnetic) and TOS Grain.
 *
 * - Site Settings → "TOS Effects" tab (kit controls; colours / sizes are CSS
 *   variables on the kit wrapper = <body>, so the editor previews them live).
 * - Every element → Advanced → "TOS Cursor & Magnetic".
 * - Containers / sections → Style → "TOS Grain".
 * - Page Settings → turn the cursor or site grain off for one page.
 *
 * Assets load only when an effect is in use on the page.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extensions controller.
 */
class TOAEW_Extensions {

	/**
	 * Whether grain assets are needed on this request.
	 *
	 * @var bool
	 */
	private static $needs_grain = false;

	/**
	 * Hook everything.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'elementor/kit/register_tabs', array( __CLASS__, 'register_kit_tab' ) );
		add_action( 'elementor/documents/register_controls', array( __CLASS__, 'register_page_controls' ) );

		// Advanced tab → TOS Cursor & Magnetic (widgets, containers, sections, columns).
		add_action( 'elementor/element/common/_section_style/after_section_end', array( __CLASS__, 'register_cursor_controls' ) );
		add_action( 'elementor/element/container/section_layout/after_section_end', array( __CLASS__, 'register_cursor_controls' ) );
		add_action( 'elementor/element/section/section_advanced/after_section_end', array( __CLASS__, 'register_cursor_controls' ) );
		add_action( 'elementor/element/column/section_advanced/after_section_end', array( __CLASS__, 'register_cursor_controls' ) );

		// Style tab → TOS Grain (containers, sections).
		add_action( 'elementor/element/container/section_border/after_section_end', array( __CLASS__, 'register_grain_controls' ) );
		add_action( 'elementor/element/section/section_border/after_section_end', array( __CLASS__, 'register_grain_controls' ) );

		add_action( 'elementor/frontend/before_render', array( __CLASS__, 'before_render' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ), 5 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_site_assets' ), 20 );
		add_action( 'elementor/preview/enqueue_scripts', array( __CLASS__, 'enqueue_preview_assets' ) );
		add_action( 'wp_footer', array( __CLASS__, 'print_footer' ), 5 );
		add_filter( 'woocommerce_add_to_cart_fragments', array( __CLASS__, 'cart_fragment' ) );
	}

	/**
	 * WooCommerce: keep the TOS Smart Header cart count live.
	 *
	 * @param array $fragments Fragments.
	 * @return array
	 */
	public static function cart_fragment( $fragments ) {
		if ( function_exists( 'WC' ) && WC()->cart ) {
			$count = (int) WC()->cart->get_cart_contents_count();
			$fragments['.toaew-sh__count'] = '<span class="toaew-sh__count" data-count="' . $count . '">' . $count . '</span>';
		}
		return $fragments;
	}

	/* ------------------------------------------------------------------
	 * Settings access
	 * ------------------------------------------------------------------ */

	/**
	 * Active kit (Site Settings) values.
	 *
	 * @return array<string, mixed>
	 */
	public static function kit_settings() {
		static $cache = null;

		if ( null !== $cache ) {
			return $cache;
		}

		$cache = array();
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->kits_manager ) && method_exists( \Elementor\Plugin::$instance->kits_manager, 'get_current_settings' ) ) {
			$settings = \Elementor\Plugin::$instance->kits_manager->get_current_settings();
			$cache    = is_array( $settings ) ? $settings : array();
		}

		return $cache;
	}

	/**
	 * Page (document) setting for the current singular page.
	 *
	 * @param string $key Setting key.
	 * @return string
	 */
	private static function page_setting( $key ) {
		if ( ! class_exists( '\Elementor\Plugin' ) || ! function_exists( 'is_singular' ) || ! is_singular() ) {
			return '';
		}

		$document = \Elementor\Plugin::$instance->documents->get( get_the_ID() );

		return $document ? (string) $document->get_settings( $key ) : '';
	}

	/**
	 * Inside the Elementor editor preview iframe.
	 *
	 * @return bool
	 */
	private static function is_preview() {
		return class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode();
	}

	/**
	 * Site cursor enabled for this request.
	 *
	 * @return bool
	 */
	public static function cursor_enabled() {
		$kit = self::kit_settings();

		if ( 'yes' !== ( $kit['toaew_cursor_enable'] ?? '' ) || 'yes' === self::page_setting( 'toaew_cursor_off' ) ) {
			return false;
		}

		return ! self::is_preview() || 'yes' === ( $kit['toaew_cursor_editor'] ?? '' );
	}

	/**
	 * Site grain enabled for this request.
	 *
	 * @return bool
	 */
	public static function site_grain_enabled() {
		$kit = self::kit_settings();

		return 'yes' === ( $kit['toaew_grain_enable'] ?? '' ) && 'yes' !== self::page_setting( 'toaew_grain_off' );
	}

	/* ------------------------------------------------------------------
	 * Controls
	 * ------------------------------------------------------------------ */

	/**
	 * Register the Site Settings tab.
	 *
	 * @param object $kit Kit document.
	 * @return void
	 */
	public static function register_kit_tab( $kit ) {
		if ( ! is_object( $kit ) || ! method_exists( $kit, 'register_tab' ) || ! class_exists( '\Elementor\Core\Kits\Documents\Tabs\Tab_Base' ) ) {
			return;
		}

		require_once TOAEW_PLUGIN_DIR . 'includes/class-kit-tab.php';
		$kit->register_tab( 'toaew-effects', 'TOAEW_Kit_Tab' );
	}

	/**
	 * Grain look presets → CSS (variables), shared by site + element controls.
	 *
	 * @return array<string, string>
	 */
	public static function grain_presets() {
		return array(
			'film'      => esc_html__( 'Film grain', 'techoven-aew' ),
			'paper'     => esc_html__( 'Paper', 'techoven-aew' ),
			'noise'     => esc_html__( 'Digital noise', 'techoven-aew' ),
			'scanlines' => esc_html__( 'Scanlines', 'techoven-aew' ),
			'halftone'  => esc_html__( 'Halftone dots', 'techoven-aew' ),
		);
	}

	/**
	 * Preset → CSS declarations (selectors_dictionary).
	 *
	 * @param string $prefix Variable prefix (site|el).
	 * @return array<string, string>
	 */
	public static function grain_dictionary( $prefix ) {
		$out = array();
		foreach ( array_keys( self::grain_presets() ) as $key ) {
			$out[ $key ] = '--toaew-grain-' . $prefix . '-img: var(--toaew-grain-tex-' . $key . '); --toaew-grain-' . $prefix . '-w: var(--toaew-grain-w-' . $key . '); --toaew-grain-' . $prefix . '-h: var(--toaew-grain-h-' . $key . ');';
		}
		return $out;
	}

	/**
	 * Add the shared grain look controls.
	 *
	 * @param object $el       Element / kit tab with add_control().
	 * @param string $prefix   Control prefix (toaew_grain|toaew_grain_el).
	 * @param string $selector Selector receiving the variables.
	 * @param string $var      Variable scope (site|el).
	 * @param array  $cond     Condition.
	 * @return void
	 */
	public static function add_grain_look_controls( $el, $prefix, $selector, $var, array $cond ) {
		$el->add_control(
			$prefix . '_preset',
			array(
				'label'                => esc_html__( 'Texture', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::SELECT,
				'default'              => 'film',
				'options'              => self::grain_presets(),
				'condition'            => $cond,
				'selectors_dictionary' => self::grain_dictionary( $var ),
				'selectors'            => array( $selector => '{{VALUE}}' ),
			)
		);

		$el->add_responsive_control(
			$prefix . '_opacity',
			array(
				'label'      => esc_html__( 'Strength', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 1, 'max' => 40 ) ),
				'default'    => array( 'unit' => '%', 'size' => 6 ),
				'condition'  => $cond,
				'selectors'  => array( $selector => '--toaew-grain-' . $var . '-opacity: calc({{SIZE}} / 100);' ),
			)
		);

		$el->add_responsive_control(
			$prefix . '_size',
			array(
				'label'       => esc_html__( 'Grain Scale', 'techoven-aew' ),
				'description' => esc_html__( '1 = default. Phones with dense screens often look better at 1.3–1.6.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0.5, 'max' => 4, 'step' => 0.1 ) ),
				'default'     => array( 'size' => 1 ),
				'condition'   => $cond,
				'selectors'   => array( $selector => '--toaew-grain-' . $var . '-scale: {{SIZE}};' ),
			)
		);

		$el->add_control(
			$prefix . '_blend',
			array(
				'label'     => esc_html__( 'Blend Mode', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'normal',
				'options'   => array(
					'normal'     => esc_html__( 'Normal', 'techoven-aew' ),
					'overlay'    => esc_html__( 'Overlay', 'techoven-aew' ),
					'soft-light' => esc_html__( 'Soft light', 'techoven-aew' ),
					'multiply'   => esc_html__( 'Multiply (darken)', 'techoven-aew' ),
					'screen'     => esc_html__( 'Screen (lighten)', 'techoven-aew' ),
				),
				'condition' => $cond,
				'selectors' => array( $selector => '--toaew-grain-' . $var . '-blend: {{VALUE}};' ),
			)
		);

		$el->add_control(
			$prefix . '_tint',
			array(
				'label'     => esc_html__( 'Tint', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'condition' => $cond,
				'selectors' => array( $selector => '--toaew-grain-' . $var . '-tint: {{VALUE}};' ),
			)
		);
	}

	/**
	 * Page Settings: per-page off switches.
	 *
	 * @param object $document Document.
	 * @return void
	 */
	public static function register_page_controls( $document ) {
		if ( ! is_object( $document ) || ! method_exists( $document, 'start_controls_section' ) ) {
			return;
		}
		if ( class_exists( '\Elementor\Core\Kits\Documents\Kit' ) && $document instanceof \Elementor\Core\Kits\Documents\Kit ) {
			return;
		}

		$document->start_controls_section(
			'toaew_page_effects',
			array(
				'label' => esc_html__( 'TOS Effects', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_SETTINGS,
			)
		);

		$document->add_control(
			'toaew_cursor_off',
			array(
				'label'        => esc_html__( 'Turn Off Custom Cursor', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$document->add_control(
			'toaew_grain_off',
			array(
				'label'        => esc_html__( 'Turn Off Site Grain', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$document->end_controls_section();
	}

	/**
	 * Advanced tab: cursor state + magnetic.
	 *
	 * @param object $element Element.
	 * @return void
	 */
	public static function register_cursor_controls( $element ) {
		$element->start_controls_section(
			'toaew_section_cursor',
			array(
				'label' => esc_html__( 'TOS Cursor & Magnetic', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$element->add_control(
			'toaew_cursor_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Needs the custom cursor switched on in Site Settings → TOS Effects. Only works on devices with a mouse or trackpad.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$element->add_control(
			'toaew_cursor_state',
			array(
				'label'   => esc_html__( 'Cursor Over This Element', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''      => esc_html__( 'Default', 'techoven-aew' ),
					'hover' => esc_html__( 'Grow (hover)', 'techoven-aew' ),
					'label' => esc_html__( 'Label', 'techoven-aew' ),
					'image' => esc_html__( 'Image', 'techoven-aew' ),
					'hide'  => esc_html__( 'Hide custom cursor', 'techoven-aew' ),
				),
			)
		);

		$element->add_control(
			'toaew_cursor_label',
			array(
				'label'     => esc_html__( 'Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'View', 'techoven-aew' ),
				'condition' => array( 'toaew_cursor_state' => 'label' ),
			)
		);

		$element->add_control(
			'toaew_cursor_image',
			array(
				'label'     => esc_html__( 'Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'condition' => array( 'toaew_cursor_state' => 'image' ),
			)
		);

		$element->add_control(
			'toaew_cursor_size',
			array(
				'label'      => esc_html__( 'Cursor Size Here', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 40, 'max' => 240 ) ),
				'condition'  => array( 'toaew_cursor_state' => array( 'label', 'image' ) ),
			)
		);

		$element->add_control(
			'toaew_cursor_text',
			array(
				'label'     => esc_html__( 'Label Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'condition' => array( 'toaew_cursor_state' => 'label' ),
			)
		);

		$element->add_control(
			'toaew_cursor_bg',
			array(
				'label'     => esc_html__( 'Label Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'condition' => array( 'toaew_cursor_state' => 'label' ),
			)
		);

		$element->add_control(
			'toaew_magnetic',
			array(
				'label'        => esc_html__( 'Magnetic', 'techoven-aew' ),
				'description'  => esc_html__( 'The element leans toward the mouse when it comes close.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			)
		);

		$element->add_control(
			'toaew_magnetic_strength',
			array(
				'label'     => esc_html__( 'Strength', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.1, 'max' => 1, 'step' => 0.05 ) ),
				'default'   => array( 'size' => 0.35 ),
				'condition' => array( 'toaew_magnetic' => 'yes' ),
			)
		);

		$element->add_control(
			'toaew_magnetic_radius',
			array(
				'label'      => esc_html__( 'Reach Beyond Element', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 300 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 80 ),
				'condition'  => array( 'toaew_magnetic' => 'yes' ),
			)
		);

		$element->add_control(
			'toaew_magnetic_max',
			array(
				'label'      => esc_html__( 'Max Movement', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 2, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'condition'  => array( 'toaew_magnetic' => 'yes' ),
			)
		);

		$element->add_control(
			'toaew_magnetic_inner',
			array(
				'label'        => esc_html__( 'Inner Content Moves Further', 'techoven-aew' ),
				'description'  => esc_html__( 'Text / icon inside moves a little more than the element, for a layered feel.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'toaew_magnetic' => 'yes' ),
			)
		);

		$element->end_controls_section();
	}

	/**
	 * Style tab: grain on a container / section.
	 *
	 * @param object $element Element.
	 * @return void
	 */
	public static function register_grain_controls( $element ) {
		$element->start_controls_section(
			'toaew_section_grain',
			array(
				'label' => esc_html__( 'TOS Grain', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$element->add_control(
			'toaew_grain_el',
			array(
				'label'        => esc_html__( 'Grain Texture', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'prefix_class' => 'toaew-grain-host-',
				'render_type'  => 'template',
			)
		);

		$cond = array( 'toaew_grain_el' => 'yes' );
		self::add_grain_look_controls( $element, 'toaew_grain_el', '{{WRAPPER}}', 'el', $cond );

		$element->add_control(
			'toaew_grain_el_layer',
			array(
				'label'        => esc_html__( 'Layer', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'over',
				'options'      => array(
					'over'  => esc_html__( 'Over the content', 'techoven-aew' ),
					'under' => esc_html__( 'Under the content (background only)', 'techoven-aew' ),
				),
				'prefix_class' => 'toaew-grain-layer-',
				'condition'    => $cond,
			)
		);

		$element->add_control(
			'toaew_grain_el_animate',
			array(
				'label'        => esc_html__( 'Animated (film flicker)', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'prefix_class' => 'toaew-grain-anim-',
				'condition'    => $cond,
			)
		);

		$element->add_control(
			'toaew_grain_el_mobile_off',
			array(
				'label'        => esc_html__( 'Hide On Mobile', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'prefix_class' => 'toaew-grain-mobile-off-',
				'condition'    => $cond,
			)
		);

		$element->end_controls_section();
	}

	/* ------------------------------------------------------------------
	 * Frontend
	 * ------------------------------------------------------------------ */

	/**
	 * Element output: cursor / magnetic data attributes; flag grain assets.
	 *
	 * @param object $element Element.
	 * @return void
	 */
	public static function before_render( $element ) {
		if ( ! is_object( $element ) || ! method_exists( $element, 'get_settings_for_display' ) ) {
			return;
		}

		$s = $element->get_settings_for_display();

		if ( 'yes' === ( $s['toaew_grain_el'] ?? '' ) ) {
			self::$needs_grain = true;
			self::enqueue_grain();
		}

		$state = toaew_css_choice( $s['toaew_cursor_state'] ?? '', array( '', 'hover', 'label', 'image', 'hide' ), '' );
		$attrs = array();

		if ( '' !== $state ) {
			$attrs['data-toaew-cursor'] = $state;

			if ( 'label' === $state && ! empty( $s['toaew_cursor_label'] ) ) {
				$attrs['data-toaew-cursor-label'] = wp_strip_all_tags( (string) $s['toaew_cursor_label'] );
			}
			if ( 'image' === $state && ! empty( $s['toaew_cursor_image']['url'] ) ) {
				$attrs['data-toaew-cursor-image'] = esc_url_raw( $s['toaew_cursor_image']['url'] );
			}
			if ( ! empty( $s['toaew_cursor_size']['size'] ) ) {
				$attrs['data-toaew-cursor-size'] = (string) (int) $s['toaew_cursor_size']['size'];
			}
			foreach ( array( 'toaew_cursor_text' => 'data-toaew-cursor-color', 'toaew_cursor_bg' => 'data-toaew-cursor-bg' ) as $key => $attr ) {
				$value = toaew_css_value( $s[ $key ] ?? '' );
				if ( '' !== $value ) {
					$attrs[ $attr ] = $value;
				}
			}
		}

		if ( 'yes' === ( $s['toaew_magnetic'] ?? '' ) ) {
			$attrs['data-toaew-magnetic'] = (string) max( 0.05, min( 1, (float) ( $s['toaew_magnetic_strength']['size'] ?? 0.35 ) ) );
			$attrs['data-toaew-magnetic-radius'] = (string) max( 0, min( 300, (int) ( $s['toaew_magnetic_radius']['size'] ?? 80 ) ) );
			$attrs['data-toaew-magnetic-max'] = (string) max( 2, min( 60, (int) ( $s['toaew_magnetic_max']['size'] ?? 18 ) ) );
			if ( 'yes' === ( $s['toaew_magnetic_inner'] ?? '' ) ) {
				$attrs['data-toaew-magnetic-inner'] = '1';
			}
		}

		if ( $attrs ) {
			$element->add_render_attribute( '_wrapper', $attrs );
		}
	}

	/**
	 * Register asset handles.
	 *
	 * @return void
	 */
	public static function register_assets() {
		wp_register_style( 'toaew-grain', TOAEW_PLUGIN_URL . 'assets/css/grain.css', array(), TOAEW_VERSION );
		wp_register_script( 'toaew-grain', TOAEW_PLUGIN_URL . 'assets/js/grain.js', array(), TOAEW_VERSION, true );
		wp_register_style( 'toaew-cursor', TOAEW_PLUGIN_URL . 'assets/css/cursor.css', array(), TOAEW_VERSION );
		wp_register_script( 'toaew-cursor', TOAEW_PLUGIN_URL . 'assets/js/cursor.js', array(), TOAEW_VERSION, true );
	}

	/**
	 * Enqueue grain assets.
	 *
	 * @return void
	 */
	private static function enqueue_grain() {
		if ( ! wp_style_is( 'toaew-grain', 'registered' ) ) {
			self::register_assets();
		}
		wp_enqueue_style( 'toaew-grain' );
		wp_enqueue_script( 'toaew-grain' );
	}

	/**
	 * Site-wide effects on the frontend.
	 *
	 * @return void
	 */
	public static function enqueue_site_assets() {
		if ( self::site_grain_enabled() ) {
			self::enqueue_grain();
		}

		if ( self::cursor_enabled() ) {
			wp_enqueue_style( 'toaew-cursor' );
			wp_enqueue_script( 'toaew-cursor' );
		}
	}

	/**
	 * Editor preview: grain always (so switching it on previews live).
	 *
	 * @return void
	 */
	public static function enqueue_preview_assets() {
		self::register_assets();
		self::enqueue_grain();
	}

	/**
	 * Cursor config from Site Settings.
	 *
	 * @return array<string, mixed>
	 */
	public static function cursor_config() {
		$kit = self::kit_settings();

		$hover = trim( (string) ( $kit['toaew_cursor_hover_selector'] ?? '' ) );
		$hover = '' === $hover ? 'a, button, [role="button"], input[type="submit"], input[type="button"], label[for], select, summary' : $hover;

		return array(
			'preset'     => toaew_css_choice( $kit['toaew_cursor_preset'] ?? 'dot-ring', array( 'dot-ring', 'dot', 'ring', 'blob', 'crosshair' ), 'dot-ring' ),
			'smooth'     => max( 0, min( 0.95, (float) ( $kit['toaew_cursor_smooth']['size'] ?? 0.82 ) ) ),
			'hoverScale' => max( 1, min( 4, (float) ( $kit['toaew_cursor_hover_scale']['size'] ?? 1.8 ) ) ),
			'click'      => 'yes' === ( $kit['toaew_cursor_click'] ?? 'yes' ),
			'hideNative' => 'yes' === ( $kit['toaew_cursor_hide_native'] ?? 'yes' ),
			'reduced'    => toaew_css_choice( $kit['toaew_cursor_reduced'] ?? 'system', array( 'system', 'keep' ), 'system' ),
			'hover'      => wp_strip_all_tags( $hover ),
			'magnetic'   => 'yes' === ( $kit['toaew_cursor_magnetic'] ?? 'yes' ),
		);
	}

	/**
	 * Footer: site grain layer + cursor config.
	 *
	 * @return void
	 */
	public static function print_footer() {
		$preview = self::is_preview();
		$kit     = self::kit_settings();

		if ( self::site_grain_enabled() || $preview ) {
			$classes = array( 'toaew-grain', 'toaew-grain--site' );
			if ( 'yes' === ( $kit['toaew_grain_animate'] ?? '' ) ) {
				$classes[] = 'is-animated';
			}
			if ( 'yes' === ( $kit['toaew_grain_mobile_off'] ?? '' ) ) {
				$classes[] = 'is-mobile-off';
			}
			echo '<div class="' . esc_attr( implode( ' ', $classes ) ) . '" aria-hidden="true"></div>' . "\n";
		}

		if ( self::cursor_enabled() ) {
			echo '<script type="application/json" id="toaew-cursor-config">' . wp_json_encode( self::cursor_config(), JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n";
		}
	}
}
