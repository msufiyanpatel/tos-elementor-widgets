<?php
/**
 * Widget: TOS Smart Header
 *
 * A complete site header: layout presets per device (logo / menu / actions /
 * menu button in any arrangement, split menu, stacked), boxed or full width,
 * WordPress or custom menu with dropdowns and mega panels, up to two
 * buttons and icon links with per-device placement (bar / drawer / hidden),
 * search overlay, WooCommerce cart, top bar, off-canvas drawer (left,
 * right, full screen or dropdown), sticky modes (always, on scroll up,
 * after scrolling), transparent-over-hero, scrolled styles (background,
 * blur, shadow, shrink, logo swap) and automatic text colour based on the
 * background behind the header.
 *
 * Put it in an Elementor (Pro / Pro Elements) header template, or at the
 * top of a page.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Smart Header widget.
 */
class TOAEW_Widget_Smart_Header extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'smart-header';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-smart-header';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Smart Header', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-header';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'header', 'menu', 'navigation', 'nav', 'sticky', 'hamburger', 'logo', 'topbar', 'mobile menu', 'tos' );
	}

	/**
	 * Layout presets: areas, columns, alignment per area.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function toaew_layouts() {
		return array(
			'lma'     => array( __( 'Logo left · Menu center · Actions right', 'techoven-aew' ), '"logo menu actions"', '1fr auto 1fr', array( 'logo' => 'start', 'menu' => 'center', 'actions' => 'end' ) ),
			'l_ma'    => array( __( 'Logo left · Menu + actions right', 'techoven-aew' ), '"logo menu actions"', 'auto 1fr auto', array( 'logo' => 'start', 'menu' => 'end', 'actions' => 'end' ) ),
			'lm_a'    => array( __( 'Logo + menu left · Actions right', 'techoven-aew' ), '"logo menu actions"', 'auto 1fr auto', array( 'logo' => 'start', 'menu' => 'start', 'actions' => 'end' ) ),
			'mla'     => array( __( 'Menu left · Logo center · Actions right', 'techoven-aew' ), '"menu logo actions"', '1fr auto 1fr', array( 'menu' => 'start', 'logo' => 'center', 'actions' => 'end' ) ),
			'alm'     => array( __( 'Actions left · Logo center · Menu right', 'techoven-aew' ), '"actions logo menu"', '1fr auto 1fr', array( 'actions' => 'start', 'logo' => 'center', 'menu' => 'end' ) ),
			'split'   => array( __( 'Split menu around a centered logo', 'techoven-aew' ), '"menul logo menur actions"', '1fr auto 1fr auto', array( 'menul' => 'end', 'logo' => 'center', 'menur' => 'start', 'actions' => 'end' ) ),
			'stacked' => array( __( 'Logo centered on top · Menu row below', 'techoven-aew' ), '"burger logo actions" "menu menu menu"', '1fr auto 1fr', array( 'logo' => 'center', 'actions' => 'end', 'menu' => 'center', 'burger' => 'start' ) ),
			'lab'     => array( __( 'Logo left · Actions + menu button right', 'techoven-aew' ), '"logo actions burger"', '1fr auto auto', array( 'logo' => 'start', 'actions' => 'end', 'burger' => 'end' ) ),
			'bla'     => array( __( 'Menu button left · Logo center · Actions right', 'techoven-aew' ), '"burger logo actions"', '1fr auto 1fr', array( 'burger' => 'start', 'logo' => 'center', 'actions' => 'end' ) ),
			'alb'     => array( __( 'Actions left · Logo center · Menu button right', 'techoven-aew' ), '"actions logo burger"', '1fr auto 1fr', array( 'actions' => 'start', 'logo' => 'center', 'burger' => 'end' ) ),
			'bl_a'    => array( __( 'Menu button + logo left · Actions right', 'techoven-aew' ), '"burger logo actions"', 'auto 1fr auto', array( 'burger' => 'start', 'logo' => 'start', 'actions' => 'end' ) ),
			'lb'      => array( __( 'Logo left · Menu button right (no actions)', 'techoven-aew' ), '"logo burger"', '1fr auto', array( 'logo' => 'start', 'burger' => 'end' ) ),
		);
	}

	/**
	 * Layout options for a SELECT.
	 *
	 * @param bool   $inherit Add "same as larger screen".
	 * @param string $only    menu|burger|'' filter.
	 * @return array<string, string>
	 */
	private function toaew_layout_options( $inherit = false, $only = '' ) {
		$out = $inherit ? array( 'inherit' => esc_html__( 'Same as larger screen', 'techoven-aew' ) ) : array();
		foreach ( self::toaew_layouts() as $key => $def ) {
			$burger = false !== strpos( $def[1], 'burger' ) && 'stacked' !== $key;
			if ( ( 'menu' === $only && $burger ) || ( 'burger' === $only && ! $burger ) ) {
				continue;
			}
			$out[ $key ] = esc_html( $def[0] );
		}
		return $out;
	}

	/**
	 * Whether control option lists are needed (editor / admin / AJAX).
	 *
	 * @return bool
	 */
	private function toaew_needs_options() {
		return ( function_exists( 'is_admin' ) && is_admin() )
			|| ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() )
			|| isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context check.
	}

	/**
	 * WordPress menus.
	 *
	 * @return array<string, string>
	 */
	private function toaew_menu_options() {
		$options = array( '' => esc_html__( '— Select a menu —', 'techoven-aew' ) );
		if ( $this->toaew_needs_options() && function_exists( 'wp_get_nav_menus' ) ) {
			foreach ( (array) wp_get_nav_menus() as $menu ) {
				if ( isset( $menu->term_id, $menu->name ) ) {
					$options[ (string) $menu->term_id ] = $menu->name;
				}
			}
		}
		return $options;
	}

	/**
	 * Elementor templates (mega panels).
	 *
	 * @return array<string, string>
	 */
	private function toaew_template_options() {
		$options = array( '' => esc_html__( '— None —', 'techoven-aew' ) );
		if ( $this->toaew_needs_options() && function_exists( 'get_posts' ) ) {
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
		}
		return $options;
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_layout();
		$this->toaew_content_logo();
		$this->toaew_content_menu();
		$this->toaew_content_buttons();
		$this->toaew_content_icons();
		$this->toaew_content_drawer();
		$this->toaew_content_sticky();
		$this->toaew_content_topbar();
		$this->toaew_style_bar();
		$this->toaew_style_states();
		$this->toaew_style_logo();
		$this->toaew_style_menu();
		$this->toaew_style_dropdown();
		$this->toaew_style_buttons();
		$this->toaew_style_icons();
		$this->toaew_style_drawer();
		$this->toaew_style_topbar();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'logo' => array( 'type' => 'image', 'label' => esc_html__( 'Logo Image', 'techoven-aew' ), 'selector' => '.toaew-sh__logo img' ),
				'link' => array( 'type' => 'text', 'label' => esc_html__( 'Menu Links', 'techoven-aew' ), 'selector' => '.toaew-sh__link', 'typo' => false, 'box' => true, 'active' => '.toaew-sh__item.is-current > .toaew-sh__link' ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Header Icons', 'techoven-aew' ), 'selector' => '.toaew-sh__icon' ),
				'drawer' => array( 'type' => 'box', 'label' => esc_html__( 'Phone Drawer', 'techoven-aew' ), 'selector' => '.toaew-sh__drawer' ),
			)
		);
	}

	/**
	 * Small helper: SELECT control.
	 *
	 * @param string $id      ID.
	 * @param string $label   Label.
	 * @param array  $options Options.
	 * @param string $default Default.
	 * @param array  $extra   Extra args.
	 * @return void
	 */
	private function toaew_select( $id, $label, array $options, $default, array $extra = array() ) {
		$this->add_control(
			$id,
			array_merge(
				array(
					'label'   => $label,
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => $default,
					'options' => $options,
				),
				$extra
			)
		);
	}

	/**
	 * Small helper: SWITCHER control.
	 *
	 * @param string $id      ID.
	 * @param string $label   Label.
	 * @param string $default yes|''.
	 * @param array  $extra   Extra args.
	 * @return void
	 */
	private function toaew_switch( $id, $label, $default = '', array $extra = array() ) {
		$this->add_control(
			$id,
			array_merge(
				array(
					'label'        => $label,
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => $default,
				),
				$extra
			)
		);
	}

	/**
	 * Small helper: responsive px/em/% slider writing a CSS variable.
	 *
	 * @param string $id       ID.
	 * @param string $label    Label.
	 * @param string $var      CSS variable.
	 * @param array  $range    Range px.
	 * @param array  $defaults [desktop, tablet, mobile] sizes (null = none).
	 * @param array  $units    Units.
	 * @param array  $extra    Extra args.
	 * @return void
	 */
	private function toaew_size_var( $id, $label, $var, array $range, array $defaults, array $units = array( 'px' ), array $extra = array() ) {
		$args = array(
			'label'      => $label,
			'type'       => \Elementor\Controls_Manager::SLIDER,
			'size_units' => $units,
			'range'      => array( $units[0] => $range ),
			'selectors'  => array( '{{WRAPPER}} .toaew-sh' => $var . ': {{SIZE}}{{UNIT}};' ),
		);
		foreach ( array( 'default', 'tablet_default', 'mobile_default' ) as $i => $key ) {
			if ( isset( $defaults[ $i ] ) && null !== $defaults[ $i ] ) {
				$args[ $key ] = array(
					'unit' => $units[0],
					'size' => $defaults[ $i ],
				);
			}
		}
		$this->add_responsive_control( $id, array_merge( $args, $extra ) );
	}

	/**
	 * Layout.
	 *
	 * @return void
	 */
	private function toaew_content_layout() {
		$this->start_controls_section( 'section_layout', array( 'label' => esc_html__( 'Layout', 'techoven-aew' ) ) );

		$this->toaew_select( 'layout_desktop', esc_html__( 'Desktop Layout', 'techoven-aew' ), $this->toaew_layout_options(), 'lma' );
		$this->toaew_select( 'layout_tablet', esc_html__( 'Tablet Layout', 'techoven-aew' ), $this->toaew_layout_options( true ), 'lab' );
		$this->toaew_select(
			'layout_mobile',
			esc_html__( 'Mobile Layout', 'techoven-aew' ),
			$this->toaew_layout_options( true ),
			'inherit',
			array( 'description' => esc_html__( 'Layouts with a "menu button" show the hamburger and put the menu in the drawer.', 'techoven-aew' ) )
		);

		$this->toaew_select(
			'width',
			esc_html__( 'Content Width', 'techoven-aew' ),
			array(
				'boxed' => esc_html__( 'Boxed (max width)', 'techoven-aew' ),
				'full'  => esc_html__( 'Full width', 'techoven-aew' ),
			),
			'boxed',
			array( 'separator' => 'before' )
		);
		$this->toaew_size_var( 'max_width', esc_html__( 'Max Width', 'techoven-aew' ), '--sh-max', array( 'min' => 600, 'max' => 2400 ), array( 1240 ), array( 'px' ), array( 'condition' => array( 'width' => 'boxed' ) ) );
		$this->toaew_size_var( 'height', esc_html__( 'Header Height', 'techoven-aew' ), '--sh-h', array( 'min' => 40, 'max' => 200 ), array( 84, 72, 64 ) );
		$this->toaew_size_var( 'pad_x', esc_html__( 'Side Padding', 'techoven-aew' ), '--sh-px', array( 'min' => 0, 'max' => 120 ), array( 32, 24, 16 ) );
		$this->toaew_size_var( 'gap', esc_html__( 'Space Between Areas', 'techoven-aew' ), '--sh-gap', array( 'min' => 0, 'max' => 120 ), array( 32, 20, 12 ) );

		$this->add_control(
			'skip_target',
			array(
				'label'       => esc_html__( '"Skip To Content" Target', 'techoven-aew' ),
				'description' => esc_html__( 'Keyboard users can jump past the header. Usually #content or #main. Empty = no skip link.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '#content',
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'nav_label',
			array(
				'label'   => esc_html__( 'Menu Label (screen readers)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Main menu', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Logo.
	 *
	 * @return void
	 */
	private function toaew_content_logo() {
		$this->start_controls_section( 'section_logo', array( 'label' => esc_html__( 'Logo', 'techoven-aew' ) ) );

		$this->toaew_select(
			'logo_type',
			esc_html__( 'Logo', 'techoven-aew' ),
			array(
				'image' => esc_html__( 'Image', 'techoven-aew' ),
				'site'  => esc_html__( 'Site logo (Customizer)', 'techoven-aew' ),
				'text'  => esc_html__( 'Text (site title)', 'techoven-aew' ),
			),
			'text'
		);

		$this->add_control(
			'logo',
			array(
				'label'     => esc_html__( 'Logo Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'condition' => array( 'logo_type' => 'image' ),
			)
		);

		$this->add_control(
			'logo_text',
			array(
				'label'       => esc_html__( 'Logo Text', 'techoven-aew' ),
				'description' => esc_html__( 'Empty = site title.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array( 'logo_type' => 'text' ),
			)
		);

		$this->add_control(
			'logo_alt',
			array(
				'label'       => esc_html__( 'Alternate Logo', 'techoven-aew' ),
				'description' => esc_html__( 'e.g. a white version for transparent headers or dark backgrounds.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'separator'   => 'before',
				'condition'   => array( 'logo_type!' => 'text' ),
			)
		);

		$this->toaew_select(
			'logo_alt_when',
			esc_html__( 'Show Alternate Logo', 'techoven-aew' ),
			array(
				'transparent' => esc_html__( 'While the header is transparent (top of page)', 'techoven-aew' ),
				'scrolled'    => esc_html__( 'After scrolling (sticky state)', 'techoven-aew' ),
				'dark'        => esc_html__( 'Over dark backgrounds (auto contrast)', 'techoven-aew' ),
			),
			'transparent',
			array( 'condition' => array( 'logo_type!' => 'text' ) )
		);

		$this->add_control(
			'logo_link',
			array(
				'label'       => esc_html__( 'Link', 'techoven-aew' ),
				'description' => esc_html__( 'Empty = home page.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Menu.
	 *
	 * @return void
	 */
	private function toaew_content_menu() {
		$this->start_controls_section( 'section_menu', array( 'label' => esc_html__( 'Menu', 'techoven-aew' ) ) );

		$this->toaew_select(
			'menu_source',
			esc_html__( 'Source', 'techoven-aew' ),
			array(
				'wp'     => esc_html__( 'WordPress menu', 'techoven-aew' ),
				'custom' => esc_html__( 'Custom links', 'techoven-aew' ),
			),
			'custom'
		);

		$this->add_control(
			'wp_menu',
			array(
				'label'       => esc_html__( 'Menu', 'techoven-aew' ),
				'description' => esc_html__( 'Sub-items become dropdowns (any depth).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => $this->toaew_menu_options(),
				'default'     => '',
				'condition'   => array( 'menu_source' => 'wp' ),
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Link', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'parent',
			array(
				'label'       => esc_html__( 'Show Inside Item #', 'techoven-aew' ),
				'description' => esc_html__( 'Number of a top-level item above to place this link in its dropdown. 0 = top level.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
			)
		);
		$repeater->add_control(
			'badge',
			array(
				'label' => esc_html__( 'Badge (e.g. New)', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
		$repeater->add_control(
			'template',
			array(
				'label'       => esc_html__( 'Mega Panel Template', 'techoven-aew' ),
				'description' => esc_html__( 'A saved Elementor template shown as a full-width dropdown (desktop).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'options'     => $this->toaew_template_options(),
				'default'     => '',
			)
		);

		$defaults = array();
		foreach ( array( 'Home', 'About', 'Services', 'Work', 'Contact' ) as $label ) {
			$defaults[] = array(
				'text'   => $label,
				'link'   => array( 'url' => '#' ),
				'parent' => 0,
			);
		}
		foreach ( array( 'Branding', 'Websites', 'Campaigns' ) as $label ) {
			$defaults[] = array(
				'text'   => $label,
				'link'   => array( 'url' => '#' ),
				'parent' => 3,
			);
		}

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Links', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ parent > 0 ? "↳ " : "" }}{{{ text }}}',
				'default'     => $defaults,
				'condition'   => array( 'menu_source' => 'custom' ),
			)
		);

		$this->toaew_select(
			'submenu_trigger',
			esc_html__( 'Open Dropdowns On', 'techoven-aew' ),
			array(
				'hover' => esc_html__( 'Hover (and click / keyboard)', 'techoven-aew' ),
				'click' => esc_html__( 'Click only', 'techoven-aew' ),
			),
			'hover',
			array( 'separator' => 'before' )
		);

		$this->toaew_select(
			'dropdown_anim',
			esc_html__( 'Dropdown Animation', 'techoven-aew' ),
			array(
				'fade'  => esc_html__( 'Fade', 'techoven-aew' ),
				'slide' => esc_html__( 'Slide up', 'techoven-aew' ),
				'scale' => esc_html__( 'Scale', 'techoven-aew' ),
				'none'  => esc_html__( 'None', 'techoven-aew' ),
			),
			'slide'
		);

		$this->toaew_select(
			'hover_effect',
			esc_html__( 'Link Hover / Active Effect', 'techoven-aew' ),
			array(
				'underline' => esc_html__( 'Underline grows', 'techoven-aew' ),
				'dot'       => esc_html__( 'Dot below', 'techoven-aew' ),
				'pill'      => esc_html__( 'Pill background', 'techoven-aew' ),
				'roll'      => esc_html__( 'Text rolls up', 'techoven-aew' ),
				'color'     => esc_html__( 'Colour only', 'techoven-aew' ),
			),
			'underline'
		);

		$this->toaew_switch( 'show_arrows', esc_html__( 'Dropdown Arrows', 'techoven-aew' ), 'yes' );

		$this->add_control(
			'split_at',
			array(
				'label'       => esc_html__( 'Split Menu: Items On The Left', 'techoven-aew' ),
				'description' => esc_html__( 'For the "split menu" layout. 0 = half.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'max'         => 20,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Per-device placement options.
	 *
	 * @return array<string, string>
	 */
	private function toaew_place_options() {
		return array(
			'bar'    => esc_html__( 'In the header bar', 'techoven-aew' ),
			'drawer' => esc_html__( 'In the menu drawer', 'techoven-aew' ),
			'both'   => esc_html__( 'Both', 'techoven-aew' ),
			'hide'   => esc_html__( 'Hidden', 'techoven-aew' ),
		);
	}

	/**
	 * Buttons.
	 *
	 * @return void
	 */
	private function toaew_content_buttons() {
		$this->start_controls_section( 'section_buttons', array( 'label' => esc_html__( 'Buttons', 'techoven-aew' ) ) );

		foreach ( array( 1, 2 ) as $n ) {
			$p = 'btn' . $n . '_';
			$this->add_control(
				$p . 'text',
				array(
					/* translators: %d: button number. */
					'label'     => sprintf( esc_html__( 'Button %d Text', 'techoven-aew' ), $n ),
					'type'      => \Elementor\Controls_Manager::TEXT,
					'default'   => 1 === $n ? esc_html__( 'Get started', 'techoven-aew' ) : '',
					'dynamic'   => array( 'active' => true ),
					'separator' => 2 === $n ? 'before' : 'none',
				)
			);
			$this->add_control(
				$p . 'link',
				array(
					'label'     => esc_html__( 'Link', 'techoven-aew' ),
					'type'      => \Elementor\Controls_Manager::URL,
					'default'   => array( 'url' => '#' ),
					'dynamic'   => array( 'active' => true ),
					'condition' => array( $p . 'text!' => '' ),
				)
			);
			$this->add_control(
				$p . 'icon',
				array(
					'label'     => esc_html__( 'Icon', 'techoven-aew' ),
					'type'      => \Elementor\Controls_Manager::ICONS,
					'skin'      => 'inline',
					'condition' => array( $p . 'text!' => '' ),
				)
			);
			$this->toaew_select(
				$p . 'style',
				esc_html__( 'Style', 'techoven-aew' ),
				array(
					'solid'   => esc_html__( 'Solid', 'techoven-aew' ),
					'outline' => esc_html__( 'Outline', 'techoven-aew' ),
					'ghost'   => esc_html__( 'Text link', 'techoven-aew' ),
				),
				1 === $n ? 'solid' : 'outline',
				array( 'condition' => array( $p . 'text!' => '' ) )
			);
			foreach ( array(
				'desktop' => esc_html__( 'Desktop', 'techoven-aew' ),
				'tablet'  => esc_html__( 'Tablet', 'techoven-aew' ),
				'mobile'  => esc_html__( 'Mobile', 'techoven-aew' ),
			) as $dev => $label ) {
				$this->toaew_select(
					$p . 'place_' . $dev,
					/* translators: %s: device. */
					sprintf( esc_html__( 'On %s', 'techoven-aew' ), $label ),
					$this->toaew_place_options(),
					'mobile' === $dev ? 'drawer' : 'bar',
					array( 'condition' => array( $p . 'text!' => '' ) )
				);
			}
		}

		$this->end_controls_section();
	}

	/**
	 * Icons.
	 *
	 * @return void
	 */
	private function toaew_content_icons() {
		$this->start_controls_section( 'section_icons', array( 'label' => esc_html__( 'Icons', 'techoven-aew' ) ) );

		$this->toaew_switch( 'search', esc_html__( 'Search', 'techoven-aew' ), 'yes' );
		$this->toaew_select(
			'search_style',
			esc_html__( 'Search Opens', 'techoven-aew' ),
			array(
				'overlay'  => esc_html__( 'Full-screen overlay', 'techoven-aew' ),
				'dropdown' => esc_html__( 'Bar under the header', 'techoven-aew' ),
			),
			'overlay',
			array( 'condition' => array( 'search' => 'yes' ) )
		);
		$this->add_control(
			'search_placeholder',
			array(
				'label'     => esc_html__( 'Search Placeholder', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Search…', 'techoven-aew' ),
				'condition' => array( 'search' => 'yes' ),
			)
		);

		$this->toaew_switch(
			'cart',
			esc_html__( 'Cart (WooCommerce)', 'techoven-aew' ),
			'',
			array(
				'description' => esc_html__( 'Shows the live item count when WooCommerce is active.', 'techoven-aew' ),
				'separator'   => 'before',
			)
		);
		$this->toaew_switch( 'account', esc_html__( 'Account', 'techoven-aew' ) );
		$this->add_control(
			'account_link',
			array(
				'label'     => esc_html__( 'Account Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'condition' => array( 'account' => 'yes' ),
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-phone',
					'library' => 'fa-solid',
				),
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'techoven-aew' ),
				'description' => esc_html__( 'For screen readers; also shown as text in the drawer.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Call us', 'techoven-aew' ),
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label' => esc_html__( 'Link', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$this->add_control(
			'icon_links',
			array(
				'label'       => esc_html__( 'Extra Icon Links (phone, social…)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => array(),
				'separator'   => 'before',
			)
		);

		foreach ( array(
			'desktop' => esc_html__( 'Desktop', 'techoven-aew' ),
			'tablet'  => esc_html__( 'Tablet', 'techoven-aew' ),
			'mobile'  => esc_html__( 'Mobile', 'techoven-aew' ),
		) as $dev => $label ) {
			$this->toaew_select(
				'icons_place_' . $dev,
				/* translators: %s: device. */
				sprintf( esc_html__( 'Extra Icons On %s', 'techoven-aew' ), $label ),
				$this->toaew_place_options(),
				'mobile' === $dev ? 'drawer' : 'bar'
			);
		}

		$this->end_controls_section();
	}

	/**
	 * Hamburger + drawer.
	 *
	 * @return void
	 */
	private function toaew_content_drawer() {
		$this->start_controls_section( 'section_drawer', array( 'label' => esc_html__( 'Menu Button & Drawer', 'techoven-aew' ) ) );

		$this->toaew_select(
			'burger_style',
			esc_html__( 'Menu Button Icon', 'techoven-aew' ),
			array(
				'three'  => esc_html__( 'Three lines', 'techoven-aew' ),
				'two'    => esc_html__( 'Two lines', 'techoven-aew' ),
				'uneven' => esc_html__( 'Uneven lines', 'techoven-aew' ),
				'dots'   => esc_html__( 'Dots', 'techoven-aew' ),
			),
			'three'
		);
		$this->add_control(
			'burger_label',
			array(
				'label'       => esc_html__( 'Button Text', 'techoven-aew' ),
				'description' => esc_html__( 'Optional, e.g. "Menu". Always used for screen readers.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Menu', 'techoven-aew' ),
			)
		);

		$this->toaew_select(
			'drawer_type',
			esc_html__( 'Drawer', 'techoven-aew' ),
			array(
				'right'    => esc_html__( 'Slide in from the right', 'techoven-aew' ),
				'left'     => esc_html__( 'Slide in from the left', 'techoven-aew' ),
				'full'     => esc_html__( 'Full screen', 'techoven-aew' ),
				'dropdown' => esc_html__( 'Drop down under the header', 'techoven-aew' ),
			),
			'right',
			array( 'separator' => 'before' )
		);
		$this->toaew_size_var( 'drawer_width', esc_html__( 'Drawer Width', 'techoven-aew' ), '--sh-drawer-w', array( 'min' => 240, 'max' => 720 ), array( 400, 380, null ), array( 'px' ), array( 'condition' => array( 'drawer_type' => array( 'left', 'right' ) ) ) );
		$this->toaew_select(
			'drawer_align',
			esc_html__( 'Drawer Text Alignment', 'techoven-aew' ),
			array(
				'left'   => esc_html__( 'Left', 'techoven-aew' ),
				'center' => esc_html__( 'Center', 'techoven-aew' ),
			),
			'left'
		);
		$this->toaew_switch( 'drawer_logo', esc_html__( 'Logo At The Top Of The Drawer', 'techoven-aew' ), 'yes' );
		$this->toaew_switch( 'drawer_stagger', esc_html__( 'Animate Links In One By One', 'techoven-aew' ), 'yes' );

		$this->add_control(
			'drawer_text',
			array(
				'label'       => esc_html__( 'Extra Text At The Bottom', 'techoven-aew' ),
				'description' => esc_html__( 'e.g. address, email, opening hours. Basic HTML allowed.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Sticky + transparent + contrast.
	 *
	 * @return void
	 */
	private function toaew_content_sticky() {
		$this->start_controls_section( 'section_sticky', array( 'label' => esc_html__( 'Sticky & Scroll', 'techoven-aew' ) ) );

		// Not "sticky": Elementor Pro gives every widget a control by that name.
		$this->toaew_select(
			'sticky_mode',
			esc_html__( 'Sticky', 'techoven-aew' ),
			array(
				'none'   => esc_html__( 'Not sticky (scrolls away)', 'techoven-aew' ),
				'always' => esc_html__( 'Always visible', 'techoven-aew' ),
				'up'     => esc_html__( 'Hide on scroll down, show on scroll up', 'techoven-aew' ),
				'after'  => esc_html__( 'Slide in after scrolling', 'techoven-aew' ),
			),
			'up'
		);
		$this->toaew_switch( 'sticky_tablet', esc_html__( 'Sticky On Tablet', 'techoven-aew' ), 'yes', array( 'condition' => array( 'sticky_mode!' => 'none' ) ) );
		$this->toaew_switch( 'sticky_mobile', esc_html__( 'Sticky On Mobile', 'techoven-aew' ), 'yes', array( 'condition' => array( 'sticky_mode!' => 'none' ) ) );
		$this->add_control(
			'offset',
			array(
				'label'       => esc_html__( 'Scrolled State Starts After (px)', 'techoven-aew' ),
				'description' => esc_html__( 'Distance before the scrolled styles (and "slide in") kick in.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 80,
				'min'         => 0,
				'max'         => 2000,
			)
		);
		$this->toaew_switch( 'shrink', esc_html__( 'Shrink When Scrolled', 'techoven-aew' ), 'yes' );
		$this->toaew_size_var( 'height_scrolled', esc_html__( 'Scrolled Height', 'techoven-aew' ), '--sh-h-sc', array( 'min' => 36, 'max' => 160 ), array( 64, 60, 56 ), array( 'px' ), array( 'condition' => array( 'shrink' => 'yes' ) ) );

		$this->toaew_switch(
			'transparent',
			esc_html__( 'Transparent Over The First Section', 'techoven-aew' ),
			'',
			array(
				'description' => esc_html__( 'The header floats over the hero at the top of the page, then gets its background once scrolled.', 'techoven-aew' ),
				'separator'   => 'before',
			)
		);
		$this->toaew_switch( 'transparent_mobile', esc_html__( 'Transparent On Mobile Too', 'techoven-aew' ), 'yes', array( 'condition' => array( 'transparent' => 'yes' ) ) );

		$this->toaew_select(
			'contrast',
			esc_html__( 'Automatic Text Colour', 'techoven-aew' ),
			array(
				''     => esc_html__( 'Off', 'techoven-aew' ),
				'auto' => esc_html__( 'Switch light / dark by the background behind the header', 'techoven-aew' ),
			),
			'',
			array(
				'separator'   => 'before',
				'description' => esc_html__( 'Uses the "On dark" / "On light" colours (Style → Colour States). For sections with image backgrounds, add the CSS class toaew-sh-dark or toaew-sh-light to the section.', 'techoven-aew' ),
			)
		);

		$this->toaew_switch( 'editor_sticky', esc_html__( 'Preview Sticky In The Editor', 'techoven-aew' ), '', array( 'separator' => 'before' ) );

		$this->end_controls_section();
	}

	/**
	 * Top bar.
	 *
	 * @return void
	 */
	private function toaew_content_topbar() {
		$this->start_controls_section( 'section_topbar', array( 'label' => esc_html__( 'Top Bar', 'techoven-aew' ) ) );

		$this->toaew_switch( 'topbar', esc_html__( 'Top Bar', 'techoven-aew' ) );
		$this->add_control(
			'topbar_text',
			array(
				'label'     => esc_html__( 'Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 2,
				'default'   => esc_html__( 'Free shipping on all orders this week.', 'techoven-aew' ),
				'condition' => array( 'topbar' => 'yes' ),
			)
		);
		$this->add_control(
			'topbar_link_text',
			array(
				'label'     => esc_html__( 'Link Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Shop now', 'techoven-aew' ),
				'condition' => array( 'topbar' => 'yes' ),
			)
		);
		$this->add_control(
			'topbar_link',
			array(
				'label'     => esc_html__( 'Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'condition' => array( 'topbar' => 'yes' ),
			)
		);
		$this->toaew_switch( 'topbar_close', esc_html__( 'Can Be Closed (remembered)', 'techoven-aew' ), 'yes', array( 'condition' => array( 'topbar' => 'yes' ) ) );
		$this->toaew_switch( 'topbar_hide_scroll', esc_html__( 'Hide When Scrolled', 'techoven-aew' ), 'yes', array( 'condition' => array( 'topbar' => 'yes' ) ) );
		$this->toaew_switch( 'topbar_mobile', esc_html__( 'Show On Mobile', 'techoven-aew' ), 'yes', array( 'condition' => array( 'topbar' => 'yes' ) ) );

		$this->end_controls_section();
	}

	/**
	 * Colour control writing a header CSS variable.
	 *
	 * @param string $id      ID.
	 * @param string $label   Label.
	 * @param string $var     Variable.
	 * @param string $default Default.
	 * @param string $global  Global colour id.
	 * @return void
	 */
	private function toaew_cvar( $id, $label, $var, $default = '', $global = '' ) {
		$args = array(
			'label'     => $label,
			'type'      => \Elementor\Controls_Manager::COLOR,
			'selectors' => array( '{{WRAPPER}} .toaew-sh' => $var . ': {{VALUE}};' ),
		);
		if ( '' !== $global ) {
			$args['global'] = array( 'default' => 'globals/colors?id=' . $global );
		} elseif ( '' !== $default ) {
			$args['default'] = $default;
		}
		$this->add_control( $id, $args );
	}

	/**
	 * Bar style.
	 *
	 * @return void
	 */
	private function toaew_style_bar() {
		$this->start_controls_section(
			'section_style_bar',
			array(
				'label' => esc_html__( 'Header Bar', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_cvar( 'bg', esc_html__( 'Background', 'techoven-aew' ), '--sh-bg', '#FFFFFF' );
		$this->toaew_cvar( 'link', esc_html__( 'Text & Links', 'techoven-aew' ), '--sh-link', '', 'text' );
		$this->toaew_cvar( 'link_hover', esc_html__( 'Links Hover', 'techoven-aew' ), '--sh-link-h', '', 'accent' );
		$this->toaew_cvar( 'link_active', esc_html__( 'Current Page', 'techoven-aew' ), '--sh-link-a', '', 'accent' );
		$this->toaew_cvar( 'accent', esc_html__( 'Effect Colour (underline, dot, pill)', 'techoven-aew' ), '--sh-accent', '', 'accent' );
		$this->toaew_cvar( 'border', esc_html__( 'Bottom Border', 'techoven-aew' ), '--sh-border', 'rgba(0,0,0,0.08)' );

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'bar_shadow',
				'selector' => '{{WRAPPER}} .toaew-sh__bar',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Colour states: transparent, scrolled, on dark / light.
	 *
	 * @return void
	 */
	private function toaew_style_states() {
		$this->start_controls_section(
			'section_style_states',
			array(
				'label' => esc_html__( 'Colour States', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'h_transparent',
			array(
				'label' => esc_html__( 'Transparent (top of page)', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);
		$this->toaew_cvar( 'tr_bg', esc_html__( 'Background', 'techoven-aew' ), '--sh-tr-bg', 'rgba(0,0,0,0)' );
		$this->toaew_cvar( 'tr_link', esc_html__( 'Text & Links', 'techoven-aew' ), '--sh-tr-link', '#FFFFFF' );
		$this->toaew_cvar( 'tr_link_hover', esc_html__( 'Links Hover', 'techoven-aew' ), '--sh-tr-link-h', 'rgba(255,255,255,0.75)' );

		$this->add_control(
			'h_scrolled',
			array(
				'label'     => esc_html__( 'Scrolled (sticky)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->toaew_cvar( 'sc_bg', esc_html__( 'Background', 'techoven-aew' ), '--sh-sc-bg', 'rgba(255,255,255,0.82)' );
		$this->toaew_cvar( 'sc_link', esc_html__( 'Text & Links', 'techoven-aew' ), '--sh-sc-link' );
		$this->toaew_cvar( 'sc_link_hover', esc_html__( 'Links Hover', 'techoven-aew' ), '--sh-sc-link-h' );
		$this->toaew_size_var( 'sc_blur', esc_html__( 'Background Blur', 'techoven-aew' ), '--sh-sc-blur', array( 'min' => 0, 'max' => 40 ), array( 14 ) );
		$this->toaew_switch(
			'sc_shadow',
			esc_html__( 'Shadow When Scrolled', 'techoven-aew' ),
			'yes',
			array( 'selectors' => array( '{{WRAPPER}} .toaew-sh' => '--sh-sc-shadow: 0 6px 24px -10px rgba(15, 23, 42, 0.25);' ) )
		);

		$this->add_control(
			'h_contrast',
			array(
				'label'     => esc_html__( 'Automatic Text Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->toaew_cvar( 'on_dark', esc_html__( 'On Dark Backgrounds', 'techoven-aew' ), '--sh-ondark', '#FFFFFF' );
		$this->toaew_cvar( 'on_dark_hover', esc_html__( 'On Dark: Hover', 'techoven-aew' ), '--sh-ondark-h', 'rgba(255,255,255,0.75)' );
		$this->toaew_cvar( 'on_light', esc_html__( 'On Light Backgrounds', 'techoven-aew' ), '--sh-onlight', '#111111' );
		$this->toaew_cvar( 'on_light_hover', esc_html__( 'On Light: Hover', 'techoven-aew' ), '--sh-onlight-h', 'rgba(17,17,17,0.65)' );

		$this->end_controls_section();
	}

	/**
	 * Logo style.
	 *
	 * @return void
	 */
	private function toaew_style_logo() {
		$this->start_controls_section(
			'section_style_logo',
			array(
				'label' => esc_html__( 'Logo', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_size_var( 'logo_w', esc_html__( 'Logo Width', 'techoven-aew' ), '--sh-logo-w', array( 'min' => 40, 'max' => 400 ), array( 140, 124, 108 ) );
		$this->toaew_size_var( 'logo_w_sc', esc_html__( 'Logo Width When Scrolled', 'techoven-aew' ), '--sh-logo-w-sc', array( 'min' => 30, 'max' => 400 ), array( 118, 108, 96 ) );
		$this->toaew_typography( 'logo_typography', esc_html__( 'Text Logo Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-sh__logo-text', array( 'weight' => '800', 'size' => 22, 'size_mobile' => 19, 'spacing' => -0.02 ) );

		$this->end_controls_section();
	}

	/**
	 * Menu style.
	 *
	 * @return void
	 */
	private function toaew_style_menu() {
		$this->start_controls_section(
			'section_style_menu',
			array(
				'label' => esc_html__( 'Menu Links', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'menu_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-sh__nav', array( 'weight' => '500', 'size' => 15 ) );
		$this->toaew_size_var( 'item_gap', esc_html__( 'Space Between Links', 'techoven-aew' ), '--sh-item-gap', array( 'min' => 0, 'max' => 80 ), array( 8, 4, null ) );
		$this->toaew_size_var( 'item_pad', esc_html__( 'Link Side Padding', 'techoven-aew' ), '--sh-item-px', array( 'min' => 0, 'max' => 40 ), array( 12, 10, null ) );
		$this->toaew_cvar( 'badge_bg', esc_html__( 'Badge Background', 'techoven-aew' ), '--sh-badge-bg', '', 'accent' );
		$this->toaew_cvar( 'badge_text', esc_html__( 'Badge Text', 'techoven-aew' ), '--sh-badge-text', '#FFFFFF' );

		$this->end_controls_section();
	}

	/**
	 * Dropdown style.
	 *
	 * @return void
	 */
	private function toaew_style_dropdown() {
		$this->start_controls_section(
			'section_style_dropdown',
			array(
				'label' => esc_html__( 'Dropdowns', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_cvar( 'dd_bg', esc_html__( 'Background', 'techoven-aew' ), '--sh-dd-bg', '#FFFFFF' );
		$this->toaew_cvar( 'dd_link', esc_html__( 'Links', 'techoven-aew' ), '--sh-dd-link', '#1F2937' );
		$this->toaew_cvar( 'dd_link_hover', esc_html__( 'Links Hover', 'techoven-aew' ), '--sh-dd-link-h', '', 'accent' );
		$this->toaew_cvar( 'dd_hover_bg', esc_html__( 'Hover Background', 'techoven-aew' ), '--sh-dd-hover-bg', 'rgba(0,0,0,0.04)' );
		$this->toaew_size_var( 'dd_w', esc_html__( 'Width', 'techoven-aew' ), '--sh-dd-w', array( 'min' => 160, 'max' => 420 ), array( 230 ) );
		$this->toaew_size_var( 'dd_radius', esc_html__( 'Corner Radius', 'techoven-aew' ), '--sh-dd-radius', array( 'min' => 0, 'max' => 24 ), array( 12 ) );
		$this->toaew_typography( 'dd_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-sh__sub', array( 'weight' => '500', 'size' => 14 ) );

		$this->end_controls_section();
	}

	/**
	 * Buttons style.
	 *
	 * @return void
	 */
	private function toaew_style_buttons() {
		$this->start_controls_section(
			'section_style_buttons',
			array(
				'label' => esc_html__( 'Buttons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'btn_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-sh__btn', array( 'weight' => '600', 'size' => 14 ) );
		$this->toaew_cvar( 'btn_bg', esc_html__( 'Solid: Background', 'techoven-aew' ), '--sh-btn-bg', '', 'accent' );
		$this->toaew_cvar( 'btn_text', esc_html__( 'Solid: Text', 'techoven-aew' ), '--sh-btn-text', '#FFFFFF' );
		$this->toaew_cvar( 'btn_bg_h', esc_html__( 'Solid: Hover Background', 'techoven-aew' ), '--sh-btn-bg-h', '', 'primary' );
		$this->toaew_cvar( 'btn_line', esc_html__( 'Outline: Border & Text', 'techoven-aew' ), '--sh-btn-line', '' );
		$this->toaew_size_var( 'btn_radius', esc_html__( 'Corner Radius', 'techoven-aew' ), '--sh-btn-radius', array( 'min' => 0, 'max' => 60 ), array( 999 ) );
		$this->toaew_size_var( 'btn_px', esc_html__( 'Side Padding', 'techoven-aew' ), '--sh-btn-px', array( 'min' => 6, 'max' => 48 ), array( 20, 18, 16 ) );
		$this->toaew_size_var( 'btn_h', esc_html__( 'Height', 'techoven-aew' ), '--sh-btn-h', array( 'min' => 28, 'max' => 72 ), array( 44, 42, 40 ) );

		$this->end_controls_section();
	}

	/**
	 * Icons + hamburger style.
	 *
	 * @return void
	 */
	private function toaew_style_icons() {
		$this->start_controls_section(
			'section_style_icons',
			array(
				'label' => esc_html__( 'Icons & Menu Button', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_size_var( 'icon_size', esc_html__( 'Icon Size', 'techoven-aew' ), '--sh-icon', array( 'min' => 12, 'max' => 36 ), array( 20 ) );
		$this->toaew_cvar( 'count_bg', esc_html__( 'Cart Count Background', 'techoven-aew' ), '--sh-count-bg', '', 'accent' );
		$this->toaew_size_var( 'burger_size', esc_html__( 'Menu Button Size', 'techoven-aew' ), '--sh-burger', array( 'min' => 16, 'max' => 48 ), array( 26 ) );
		$this->toaew_size_var( 'burger_line', esc_html__( 'Line Thickness', 'techoven-aew' ), '--sh-burger-line', array( 'min' => 1, 'max' => 5 ), array( 2 ) );
		$this->toaew_cvar( 'burger_color', esc_html__( 'Menu Button Colour (optional)', 'techoven-aew' ), '--sh-burger-color' );

		$this->end_controls_section();
	}

	/**
	 * Drawer style.
	 *
	 * @return void
	 */
	private function toaew_style_drawer() {
		$this->start_controls_section(
			'section_style_drawer',
			array(
				'label' => esc_html__( 'Drawer', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_cvar( 'dr_bg', esc_html__( 'Background', 'techoven-aew' ), '--sh-dr-bg', '#FFFFFF' );
		$this->toaew_cvar( 'dr_link', esc_html__( 'Links', 'techoven-aew' ), '--sh-dr-link', '#111111' );
		$this->toaew_cvar( 'dr_link_h', esc_html__( 'Links Hover / Current', 'techoven-aew' ), '--sh-dr-link-h', '', 'accent' );
		$this->toaew_cvar( 'dr_line', esc_html__( 'Dividers', 'techoven-aew' ), '--sh-dr-line', 'rgba(0,0,0,0.08)' );
		$this->toaew_cvar( 'dr_overlay', esc_html__( 'Page Overlay', 'techoven-aew' ), '--sh-dr-overlay', 'rgba(10,10,10,0.45)' );
		$this->toaew_typography( 'dr_typography', esc_html__( 'Link Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-sh__dnav', array( 'weight' => '600', 'size' => 22, 'size_mobile' => 20 ) );
		$this->toaew_size_var( 'dr_pad', esc_html__( 'Padding', 'techoven-aew' ), '--sh-dr-pad', array( 'min' => 8, 'max' => 80 ), array( 32, 28, 24 ) );

		$this->end_controls_section();
	}

	/**
	 * Top bar style.
	 *
	 * @return void
	 */
	private function toaew_style_topbar() {
		$this->start_controls_section(
			'section_style_topbar',
			array(
				'label'     => esc_html__( 'Top Bar', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'topbar' => 'yes' ),
			)
		);

		$this->toaew_cvar( 'tb_bg', esc_html__( 'Background', 'techoven-aew' ), '--sh-tb-bg', '', 'primary' );
		$this->toaew_cvar( 'tb_text', esc_html__( 'Text', 'techoven-aew' ), '--sh-tb-text', '#FFFFFF' );
		$this->toaew_typography( 'tb_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-sh__topbar', array( 'size' => 13 ) );
		$this->toaew_size_var( 'tb_h', esc_html__( 'Height', 'techoven-aew' ), '--sh-tb-h', array( 'min' => 24, 'max' => 80 ), array( 38 ) );

		$this->end_controls_section();
	}

	/**
	 * Whether a URL is the page being viewed.
	 *
	 * @param string $url URL.
	 * @return bool
	 */
	private function toaew_is_current( $url ) {
		static $current = null;
		if ( '' === (string) $url || 0 === strpos( (string) $url, '#' ) ) {
			return false;
		}
		if ( null === $current ) {
			$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only compared, never output.
			$current = untrailingslashit( (string) strtok( (string) $request, '?#' ) );
		}
		$parts = wp_parse_url( (string) $url );
		if ( ! empty( $parts['host'] ) && isset( $_SERVER['HTTP_HOST'] ) && strtolower( $parts['host'] ) !== strtolower( wp_unslash( $_SERVER['HTTP_HOST'] ) ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only compared.
			return false;
		}
		return untrailingslashit( isset( $parts['path'] ) ? $parts['path'] : '' ) === $current;
	}

	/**
	 * Menu tree: [label, url, target, rel, current, badge, template, children].
	 *
	 * @param array $s Settings.
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_menu_tree( array $s ) {
		if ( 'wp' === ( $s['menu_source'] ?? 'custom' ) ) {
			return $this->toaew_tree_from_wp( (int) ( $s['wp_menu'] ?? 0 ) );
		}

		$top  = array();
		$rows = is_array( $s['items'] ?? null ) ? $s['items'] : array();
		$map  = array();
		$n    = 0;

		foreach ( $rows as $row ) {
			if ( '' === trim( (string) ( $row['text'] ?? '' ) ) ) {
				continue;
			}
			$item = array(
				'label'    => (string) $row['text'],
				'url'      => (string) ( $row['link']['url'] ?? '' ),
				'target'   => ! empty( $row['link']['is_external'] ) ? '_blank' : '',
				'rel'      => ! empty( $row['link']['nofollow'] ) ? 'nofollow' : '',
				'current'  => $this->toaew_is_current( (string) ( $row['link']['url'] ?? '' ) ),
				'badge'    => (string) ( $row['badge'] ?? '' ),
				'template' => absint( $row['template'] ?? 0 ),
				'children' => array(),
			);
			$parent = (int) ( $row['parent'] ?? 0 );
			if ( $parent > 0 && isset( $map[ $parent ] ) ) {
				$top[ $map[ $parent ] ]['children'][] = $item;
				if ( $item['current'] ) {
					$top[ $map[ $parent ] ]['current'] = true;
				}
			} else {
				++$n;
				$top[]     = $item;
				$map[ $n ] = count( $top ) - 1;
			}
		}

		return $top;
	}

	/**
	 * Tree from a WordPress menu (any depth).
	 *
	 * @param int $menu_id Menu ID.
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_tree_from_wp( $menu_id ) {
		if ( ! $menu_id || ! function_exists( 'wp_get_nav_menu_items' ) ) {
			return array();
		}
		$raw = wp_get_nav_menu_items( $menu_id, array( 'update_post_term_cache' => false ) );
		if ( empty( $raw ) || ! is_array( $raw ) ) {
			return array();
		}
		if ( function_exists( '_wp_menu_item_classes_by_context' ) ) {
			_wp_menu_item_classes_by_context( $raw );
		}

		$by_parent = array();
		foreach ( $raw as $menu_item ) {
			$by_parent[ (int) $menu_item->menu_item_parent ][] = $menu_item;
		}

		$build = function ( $parent_id, $depth ) use ( &$build, $by_parent ) {
			$out = array();
			foreach ( $by_parent[ $parent_id ] ?? array() as $menu_item ) {
				$children = $depth < 6 ? $build( (int) $menu_item->ID, $depth + 1 ) : array();
				$current  = ! empty( $menu_item->current ) || $this->toaew_is_current( (string) $menu_item->url );
				foreach ( $children as $child ) {
					if ( ! empty( $child['current'] ) ) {
						$current = true;
					}
				}
				$out[] = array(
					'label'    => (string) $menu_item->title,
					'url'      => (string) $menu_item->url,
					'target'   => (string) $menu_item->target,
					'rel'      => trim( (string) $menu_item->xfn ),
					'current'  => $current,
					'badge'    => '',
					'template' => 0,
					'children' => $children,
				);
			}
			return $out;
		};

		return $build( 0, 0 );
	}

	/**
	 * Link attributes for a tree item.
	 *
	 * @param array $item Item.
	 * @return string
	 */
	private function toaew_link_attrs( array $item ) {
		$attrs = ' href="' . esc_url( '' !== $item['url'] ? $item['url'] : '#' ) . '"';
		if ( '_blank' === $item['target'] ) {
			$attrs .= ' target="_blank"';
			$item['rel'] = trim( $item['rel'] . ' noopener' );
		}
		if ( '' !== $item['rel'] ) {
			$attrs .= ' rel="' . esc_attr( $item['rel'] ) . '"';
		}
		if ( ! empty( $item['current'] ) && empty( $item['children'] ) && $this->toaew_is_current( $item['url'] ) ) {
			$attrs .= ' aria-current="page"';
		}
		return $attrs;
	}

	/**
	 * Desktop menu list.
	 *
	 * @param array  $items Items.
	 * @param int    $depth Depth.
	 * @param string $uid   Unique prefix.
	 * @param bool   $arrows Show arrows.
	 * @return void
	 */
	private function toaew_print_menu( array $items, $depth, $uid, $arrows ) {
		echo '<ul class="' . ( 0 === $depth ? 'toaew-sh__menu' : 'toaew-sh__sub' ) . '">';
		foreach ( $items as $i => $item ) {
			$has_sub  = ! empty( $item['children'] );
			$has_mega = 0 === $depth && $item['template'] > 0;
			$classes  = 'toaew-sh__item' . ( $has_sub || $has_mega ? ' has-sub' : '' ) . ( $has_mega ? ' has-mega' : '' ) . ( ! empty( $item['current'] ) ? ' is-current' : '' );
			$sub_id   = $uid . '-' . $depth . '-' . $i;
			echo '<li class="' . esc_attr( $classes ) . '">';
			echo '<a class="toaew-sh__link"' . $this->toaew_link_attrs( $item ) . '><span class="toaew-sh__label" data-text="' . esc_attr( $item['label'] ) . '">' . esc_html( $item['label'] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Attributes escaped in toaew_link_attrs().
			if ( '' !== $item['badge'] ) {
				echo '<span class="toaew-sh__badge">' . esc_html( $item['badge'] ) . '</span>';
			}
			echo '</a>';
			if ( $has_sub || $has_mega ) {
				echo '<button type="button" class="toaew-sh__toggle' . ( $arrows ? '' : ' is-hidden-arrow' ) . '" aria-expanded="false" aria-controls="' . esc_attr( $sub_id ) . '"><span class="toaew-sh__sr">' . esc_html( sprintf( /* translators: %s: menu item. */ __( 'Open %s submenu', 'techoven-aew' ), $item['label'] ) ) . '</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>';
			}
			if ( $has_mega ) {
				echo '<div class="toaew-sh__mega" id="' . esc_attr( $sub_id ) . '">';
				$this->toaew_render_template( $item['template'] );
				echo '</div>';
			} elseif ( $has_sub ) {
				echo '<div class="toaew-sh__subwrap" id="' . esc_attr( $sub_id ) . '">';
				$this->toaew_print_menu( $item['children'], $depth + 1, $uid, $arrows );
				echo '</div>';
			}
			echo '</li>';
		}
		echo '</ul>';
	}

	/**
	 * Drawer menu (accordion).
	 *
	 * @param array  $items Items.
	 * @param int    $depth Depth.
	 * @param string $uid   Unique prefix.
	 * @return void
	 */
	private function toaew_print_drawer_menu( array $items, $depth, $uid ) {
		echo '<ul class="toaew-sh__dlist' . ( $depth ? ' is-sub' : '' ) . '">';
		foreach ( $items as $i => $item ) {
			$has_sub = ! empty( $item['children'] );
			$sub_id  = $uid . '-d' . $depth . '-' . $i;
			echo '<li class="toaew-sh__ditem' . ( ! empty( $item['current'] ) ? ' is-current' : '' ) . '" style="--i:' . (int) $i . '">';
			echo '<div class="toaew-sh__drow"><a class="toaew-sh__dlink"' . $this->toaew_link_attrs( $item ) . '>' . esc_html( $item['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_link_attrs().
			if ( '' !== $item['badge'] ) {
				echo ' <span class="toaew-sh__badge">' . esc_html( $item['badge'] ) . '</span>';
			}
			echo '</a>';
			if ( $has_sub ) {
				echo '<button type="button" class="toaew-sh__dtoggle" aria-expanded="false" aria-controls="' . esc_attr( $sub_id ) . '"><span class="toaew-sh__sr">' . esc_html( sprintf( /* translators: %s: menu item. */ __( 'Open %s submenu', 'techoven-aew' ), $item['label'] ) ) . '</span><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>';
			}
			echo '</div>';
			if ( $has_sub ) {
				echo '<div class="toaew-sh__dsub" id="' . esc_attr( $sub_id ) . '" hidden>';
				$this->toaew_print_drawer_menu( $item['children'], $depth + 1, $uid );
				echo '</div>';
			}
			echo '</li>';
		}
		echo '</ul>';
	}

	/**
	 * Elementor template (mega panel), never nested.
	 *
	 * @param int $template_id Template.
	 * @return void
	 */
	private function toaew_render_template( $template_id ) {
		static $depth = 0;
		if ( ! $template_id || $depth > 0 || ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->frontend ) ) {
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
	 * Resolved layout key per device.
	 *
	 * @param array $s Settings.
	 * @return array{d:string,t:string,m:string}
	 */
	private function toaew_device_layouts( array $s ) {
		$keys = array_keys( self::toaew_layouts() );
		$d    = toaew_css_choice( $s['layout_desktop'] ?? 'lma', $keys, 'lma' );
		$t    = (string) ( $s['layout_tablet'] ?? 'lab' );
		$t    = 'inherit' === $t ? $d : toaew_css_choice( $t, $keys, 'lab' );
		$m    = (string) ( $s['layout_mobile'] ?? 'inherit' );
		$m    = 'inherit' === $m ? $t : toaew_css_choice( $m, $keys, 'lab' );
		return array(
			'd' => $d,
			't' => $t,
			'm' => $m,
		);
	}

	/**
	 * Inline CSS variables describing each device's grid.
	 *
	 * @param array $devices Layout per device.
	 * @return string
	 */
	private function toaew_layout_style( array $devices ) {
		$defs  = self::toaew_layouts();
		$areas = array( 'logo', 'menu', 'menul', 'menur', 'actions', 'burger' );
		$css   = '';
		foreach ( $devices as $dev => $key ) {
			$def  = $defs[ $key ];
			$css .= '--sh-areas-' . $dev . ':' . $def[1] . ';--sh-cols-' . $dev . ':' . $def[2] . ';';
			foreach ( $areas as $area ) {
				$used = false !== strpos( $def[1], $area );
				if ( 'menu' === $area ) {
					$used = (bool) preg_match( '/\bmenu\b/', $def[1] );
				}
				$css .= '--sh-' . $area . '-' . $dev . ':' . ( $used ? ( 'menu' === $area || 'menul' === $area || 'menur' === $area || 'actions' === $area ? 'flex' : 'inline-flex' ) : 'none' ) . ';';
				$css .= '--sh-j-' . $area . '-' . $dev . ':' . ( $def[3][ $area ] ?? 'center' ) . ';';
			}
		}
		return $css;
	}

	/**
	 * Whether any device uses the hamburger / split menu.
	 *
	 * @param array  $devices Layout per device.
	 * @param string $needle  burger|menul.
	 * @return bool
	 */
	private function toaew_any( array $devices, $needle ) {
		$defs = self::toaew_layouts();
		foreach ( $devices as $key ) {
			if ( false !== strpos( $defs[ $key ][1], $needle ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Visibility classes for a copy in the bar or the drawer.
	 *
	 * @param array  $s      Settings.
	 * @param string $prefix Setting prefix (btn1_place_ / icons_place_).
	 * @param string $where  bar|drawer.
	 * @return string
	 */
	private function toaew_place_classes( array $s, $prefix, $where ) {
		$out = array();
		foreach ( array( 'desktop' => 'd', 'tablet' => 't', 'mobile' => 'm' ) as $dev => $short ) {
			$place = (string) ( $s[ $prefix . $dev ] ?? ( 'mobile' === $dev ? 'drawer' : 'bar' ) );
			$show  = 'both' === $place || $where === $place;
			if ( ! $show ) {
				$out[] = 'toaew-sh-hide-' . $short;
			}
		}
		return implode( ' ', $out );
	}

	/**
	 * Logo markup.
	 *
	 * @param array $s     Settings.
	 * @param bool  $small Drawer copy.
	 * @return void
	 */
	private function toaew_print_logo( array $s, $small = false ) {
		$type = toaew_css_choice( $s['logo_type'] ?? 'text', array( 'image', 'site', 'text' ), 'text' );
		$url  = ! empty( $s['logo_link']['url'] ) ? $s['logo_link']['url'] : home_url( '/' );
		$name = get_bloginfo( 'name' );
		$main = '';
		$alt  = '';

		if ( 'image' === $type ) {
			$main = $this->toaew_image_html( $s['logo'] ?? array(), 'medium', array( 'class' => 'toaew-sh__logo-img', 'alt' => $name, 'loading' => 'eager' ) );
		} elseif ( 'site' === $type && function_exists( 'get_theme_mod' ) && get_theme_mod( 'custom_logo' ) ) {
			$main = wp_get_attachment_image( (int) get_theme_mod( 'custom_logo' ), 'medium', false, array( 'class' => 'toaew-sh__logo-img', 'alt' => $name ) );
		}
		if ( 'text' !== $type && ! $small ) {
			$alt = $this->toaew_image_html( $s['logo_alt'] ?? array(), 'medium', array( 'class' => 'toaew-sh__logo-img toaew-sh__logo-alt', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'eager' ) );
		}
		if ( '' === $main ) {
			$text = trim( (string) ( $s['logo_text'] ?? '' ) );
			$main = '<span class="toaew-sh__logo-text">' . esc_html( '' !== $text ? $text : $name ) . '</span>';
		}

		echo '<a class="toaew-sh__logo' . ( '' !== $alt ? ' has-alt' : '' ) . '" href="' . esc_url( $url ) . '" rel="home"' . ( $small ? ' tabindex="-1"' : '' ) . '>';
		echo $main . $alt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above / by WordPress.
		echo '</a>';
	}

	/**
	 * Buttons markup.
	 *
	 * @param array  $s     Settings.
	 * @param string $where bar|drawer.
	 * @return void
	 */
	private function toaew_print_buttons( array $s, $where ) {
		foreach ( array( 1, 2 ) as $n ) {
			$p    = 'btn' . $n . '_';
			$text = trim( (string) ( $s[ $p . 'text' ] ?? '' ) );
			if ( '' === $text ) {
				continue;
			}
			$key   = 'sh_btn_' . $where . '_' . $n;
			$style = toaew_css_choice( $s[ $p . 'style' ] ?? 'solid', array( 'solid', 'outline', 'ghost' ), 'solid' );
			$this->add_render_attribute( $key, 'class', trim( 'toaew-sh__btn toaew-sh__btn--' . $style . ' ' . $this->toaew_place_classes( $s, $p . 'place_', $where ) ) );
			if ( ! empty( $s[ $p . 'link' ]['url'] ) ) {
				$this->add_link_attributes( $key, $s[ $p . 'link' ] );
			}
			echo '<a ' . $this->get_render_attribute_string( $key ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes.
			if ( ! empty( $s[ $p . 'icon' ]['value'] ) ) {
				\Elementor\Icons_Manager::render_icon( $s[ $p . 'icon' ], array( 'aria-hidden' => 'true' ) );
			}
			echo '<span>' . esc_html( $text ) . '</span></a>';
		}
	}

	/**
	 * Icon links (extra repeater).
	 *
	 * @param array  $s     Settings.
	 * @param string $where bar|drawer.
	 * @return void
	 */
	private function toaew_print_icon_links( array $s, $where ) {
		$rows = is_array( $s['icon_links'] ?? null ) ? $s['icon_links'] : array();
		if ( empty( $rows ) ) {
			return;
		}
		echo '<div class="toaew-sh__links toaew-sh__links--' . esc_attr( $where ) . ' ' . esc_attr( $this->toaew_place_classes( $s, 'icons_place_', $where ) ) . '">';
		foreach ( $rows as $i => $row ) {
			$key   = 'sh_il_' . $where . '_' . $i;
			$label = (string) ( $row['label'] ?? '' );
			$this->add_render_attribute( $key, 'class', 'toaew-sh__icon' );
			if ( ! empty( $row['link']['url'] ) ) {
				$this->add_link_attributes( $key, $row['link'] );
			}
			if ( 'bar' === $where && '' !== $label ) {
				$this->add_render_attribute( $key, 'aria-label', $label );
			}
			echo '<a ' . $this->get_render_attribute_string( $key ) . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes.
			if ( ! empty( $row['icon']['value'] ) ) {
				\Elementor\Icons_Manager::render_icon( $row['icon'], array( 'aria-hidden' => 'true' ) );
			}
			if ( 'drawer' === $where && '' !== $label ) {
				echo '<span>' . esc_html( $label ) . '</span>';
			}
			echo '</a>';
		}
		echo '</div>';
	}

	/**
	 * Built-in icon SVG.
	 *
	 * @param string $name search|cart|account|close.
	 * @return string
	 */
	private function toaew_svg( $name ) {
		$paths = array(
			'search'  => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
			'cart'    => '<path d="M5 7h14l-1.5 9.5a2 2 0 0 1-2 1.5h-7a2 2 0 0 1-2-1.5z"/><path d="M9 7V6a3 3 0 0 1 6 0v1"/>',
			'account' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
			'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
		);
		return '<svg class="toaew-sh__svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . ( $paths[ $name ] ?? '' ) . '</svg>';
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s       = $this->get_settings_for_display();
		$uid     = 'toaew-sh-' . $this->get_id();
		$devices = $this->toaew_device_layouts( $s );
		$tree    = $this->toaew_menu_tree( $s );
		$burger  = $this->toaew_any( $devices, 'burger' );
		$split   = $this->toaew_any( $devices, 'menul' );
		$arrows  = 'yes' === ( $s['show_arrows'] ?? 'yes' );
		$sticky  = toaew_css_choice( (string) ( $this->toaew_renamed_setting( $s, 'sticky_mode', 'sticky' ) ?? 'up' ), array( 'none', 'always', 'up', 'after' ), 'up' );
		$drawer  = toaew_css_choice( $s['drawer_type'] ?? 'right', array( 'right', 'left', 'full', 'dropdown' ), 'right' );
		$search  = 'yes' === ( $s['search'] ?? 'yes' );
		$s_style = toaew_css_choice( $s['search_style'] ?? 'overlay', array( 'overlay', 'dropdown' ), 'overlay' );
		$label   = trim( (string) ( $s['nav_label'] ?? '' ) );
		$label   = '' !== $label ? $label : __( 'Main menu', 'techoven-aew' );
		$b_text  = trim( (string) ( $s['burger_label'] ?? '' ) );

		$config = array(
			'sticky'      => $sticky,
			'stickyT'     => 'yes' === ( $s['sticky_tablet'] ?? 'yes' ),
			'stickyM'     => 'yes' === ( $s['sticky_mobile'] ?? 'yes' ),
			'offset'      => max( 0, min( 2000, (int) ( $s['offset'] ?? 80 ) ) ),
			'transparent' => 'yes' === ( $s['transparent'] ?? '' ),
			'trMobile'    => 'yes' === ( $s['transparent_mobile'] ?? 'yes' ),
			'contrast'    => 'auto' === ( $s['contrast'] ?? '' ),
			'trigger'     => 'click' === ( $s['submenu_trigger'] ?? 'hover' ) ? 'click' : 'hover',
			'drawer'      => $drawer,
			'editor'      => 'yes' === ( $s['editor_sticky'] ?? '' ),
			'topbarKey'   => 'toaew-sh-topbar-' . $this->get_id() . '-' . substr( md5( (string) ( $s['topbar_text'] ?? '' ) ), 0, 6 ),
		);

		$classes = array(
			'toaew-sh',
			'toaew-sh--' . ( 'full' === ( $s['width'] ?? 'boxed' ) ? 'full' : 'boxed' ),
			'toaew-sh--hover-' . toaew_css_choice( $s['hover_effect'] ?? 'underline', array( 'underline', 'dot', 'pill', 'roll', 'color' ), 'underline' ),
			'toaew-sh--dd-' . toaew_css_choice( $s['dropdown_anim'] ?? 'slide', array( 'fade', 'slide', 'scale', 'none' ), 'slide' ),
			'toaew-sh--drawer-' . $drawer,
			'toaew-sh--burger-' . toaew_css_choice( $s['burger_style'] ?? 'three', array( 'three', 'two', 'uneven', 'dots' ), 'three' ),
			'toaew-sh--alt-' . toaew_css_choice( $s['logo_alt_when'] ?? 'transparent', array( 'transparent', 'scrolled', 'dark' ), 'transparent' ),
			'toaew-sh--dalign-' . ( 'center' === ( $s['drawer_align'] ?? 'left' ) ? 'center' : 'left' ),
		);
		if ( 'none' !== $sticky ) {
			$classes[] = 'is-sticky-' . $sticky;
		}
		if ( 'yes' === ( $s['shrink'] ?? 'yes' ) ) {
			$classes[] = 'has-shrink';
		}
		if ( $config['transparent'] ) {
			$classes[] = 'has-transparent';
			$classes[] = 'is-transparent';
			if ( ! $config['trMobile'] ) {
				$classes[] = 'is-tr-desktop-only';
			}
		}
		if ( $config['contrast'] ) {
			$classes[] = 'has-contrast';
		}
		if ( 'yes' === ( $s['drawer_stagger'] ?? 'yes' ) ) {
			$classes[] = 'has-stagger';
		}
		if ( 'click' === $config['trigger'] ) {
			$classes[] = 'is-click';
		}

		$skip = trim( (string) ( $s['skip_target'] ?? '' ) );
		$cart = 'yes' === ( $s['cart'] ?? '' ) && function_exists( 'WC' ) && function_exists( 'wc_get_cart_url' );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" style="<?php echo esc_attr( $this->toaew_layout_style( $devices ) ); ?>">
			<?php if ( '' !== $skip ) : ?>
				<a class="toaew-sh__skip" href="<?php echo esc_url( 0 === strpos( $skip, '#' ) ? $skip : '#' . $skip ); ?>"><?php esc_html_e( 'Skip to content', 'techoven-aew' ); ?></a>
			<?php endif; ?>
			<div class="toaew-sh__spacer" aria-hidden="true"></div>
			<header class="toaew-sh__wrap">
				<?php $this->toaew_print_topbar( $s ); ?>
				<div class="toaew-sh__bar">
					<div class="toaew-sh__main">
						<div class="toaew-sh__area toaew-sh__area--logo"><?php $this->toaew_print_logo( $s ); ?></div>

						<nav class="toaew-sh__area toaew-sh__area--menu toaew-sh__nav" aria-label="<?php echo esc_attr( $label ); ?>">
							<?php $this->toaew_print_menu( $tree, 0, $uid, $arrows ); ?>
						</nav>

						<?php
						if ( $split ) {
							$at = (int) ( $s['split_at'] ?? 0 );
							$at = $at > 0 ? min( $at, count( $tree ) ) : (int) ceil( count( $tree ) / 2 );
							echo '<nav class="toaew-sh__area toaew-sh__area--menul toaew-sh__nav" aria-label="' . esc_attr( $label ) . '">';
							$this->toaew_print_menu( array_slice( $tree, 0, $at ), 0, $uid . '-l', $arrows );
							echo '</nav><nav class="toaew-sh__area toaew-sh__area--menur toaew-sh__nav" aria-label="' . esc_attr( $label ) . '">';
							$this->toaew_print_menu( array_slice( $tree, $at ), 0, $uid . '-r', $arrows );
							echo '</nav>';
						}
						?>

						<div class="toaew-sh__area toaew-sh__area--actions toaew-sh__actions">
							<?php $this->toaew_print_actions( $s, $uid, $search, $cart ); ?>
						</div>

						<?php if ( $burger ) : ?>
							<button type="button" class="toaew-sh__area toaew-sh__area--burger toaew-sh__burger" aria-expanded="false" aria-controls="<?php echo esc_attr( $uid . '-drawer' ); ?>">
								<span class="toaew-sh__burger-icon" aria-hidden="true"><i></i><i></i><i></i></span>
								<span class="<?php echo '' !== $b_text ? 'toaew-sh__burger-text' : 'toaew-sh__sr'; ?>"><?php echo esc_html( '' !== $b_text ? $b_text : __( 'Menu', 'techoven-aew' ) ); ?></span>
							</button>
						<?php endif; ?>
					</div>
					<?php
					if ( $search ) {
						$this->toaew_print_search( $s, $uid, $s_style );
					}
					?>
				</div>
			</header>
			<?php
			if ( $burger ) {
				$this->toaew_print_drawer( $s, $uid, $tree, $label );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Top bar.
	 *
	 * @param array $s Settings.
	 * @return void
	 */
	private function toaew_print_topbar( array $s ) {
		if ( 'yes' !== ( $s['topbar'] ?? '' ) || '' === trim( (string) ( $s['topbar_text'] ?? '' ) ) ) {
			return;
		}
		$classes = 'toaew-sh__topbar' . ( 'yes' === ( $s['topbar_hide_scroll'] ?? 'yes' ) ? ' is-hide-scroll' : '' ) . ( 'yes' === ( $s['topbar_mobile'] ?? 'yes' ) ? '' : ' toaew-sh-hide-m' );
		echo '<div class="' . esc_attr( $classes ) . '"><p class="toaew-sh__topbar-text">' . wp_kses( (string) $s['topbar_text'], toaew_inline_kses() );
		if ( ! empty( $s['topbar_link']['url'] ) && ! empty( $s['topbar_link_text'] ) ) {
			$this->add_link_attributes( 'sh_topbar_link', $s['topbar_link'] );
			$this->add_render_attribute( 'sh_topbar_link', 'class', 'toaew-sh__topbar-link' );
			echo ' <a ' . $this->get_render_attribute_string( 'sh_topbar_link' ) . '>' . esc_html( $s['topbar_link_text'] ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes.
		}
		echo '</p>';
		if ( 'yes' === ( $s['topbar_close'] ?? 'yes' ) ) {
			echo '<button type="button" class="toaew-sh__topbar-close" aria-label="' . esc_attr__( 'Close announcement', 'techoven-aew' ) . '">' . $this->toaew_svg( 'close' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		}
		echo '</div>';
	}

	/**
	 * Actions area: search, account, cart, icon links, buttons.
	 *
	 * @param array  $s      Settings.
	 * @param string $uid    Unique prefix.
	 * @param bool   $search Search on.
	 * @param bool   $cart   Cart on.
	 * @return void
	 */
	private function toaew_print_actions( array $s, $uid, $search, $cart ) {
		if ( $search ) {
			echo '<button type="button" class="toaew-sh__icon toaew-sh__search-open" aria-expanded="false" aria-controls="' . esc_attr( $uid . '-search' ) . '" aria-label="' . esc_attr__( 'Search', 'techoven-aew' ) . '">' . $this->toaew_svg( 'search' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		}
		if ( 'yes' === ( $s['account'] ?? '' ) ) {
			$this->add_render_attribute(
				'sh_account',
				array(
					'class'      => 'toaew-sh__icon',
					'aria-label' => __( 'Account', 'techoven-aew' ),
				)
			);
			if ( ! empty( $s['account_link']['url'] ) ) {
				$this->add_link_attributes( 'sh_account', $s['account_link'] );
			} else {
				$this->add_render_attribute( 'sh_account', 'href', function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() );
			}
			echo '<a ' . $this->get_render_attribute_string( 'sh_account' ) . '>' . $this->toaew_svg( 'account' ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by Elementor / static SVG.
		}
		if ( $cart ) {
			$count = WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
			echo '<a class="toaew-sh__icon toaew-sh__cart" href="' . esc_url( wc_get_cart_url() ) . '" aria-label="' . esc_attr__( 'Cart', 'techoven-aew' ) . '">' . $this->toaew_svg( 'cart' ) . '<span class="toaew-sh__count" data-count="' . (int) $count . '">' . (int) $count . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		}
		$this->toaew_print_icon_links( $s, 'bar' );
		$this->toaew_print_buttons( $s, 'bar' );
	}

	/**
	 * Search overlay / dropdown.
	 *
	 * @param array  $s     Settings.
	 * @param string $uid   Unique prefix.
	 * @param string $style overlay|dropdown.
	 * @return void
	 */
	private function toaew_print_search( array $s, $uid, $style ) {
		?>
		<div class="toaew-sh__search toaew-sh__search--<?php echo esc_attr( $style ); ?>" id="<?php echo esc_attr( $uid . '-search' ); ?>" role="dialog" aria-modal="<?php echo 'overlay' === $style ? 'true' : 'false'; ?>" aria-label="<?php esc_attr_e( 'Search', 'techoven-aew' ); ?>" hidden>
			<form class="toaew-sh__search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="toaew-sh__sr" for="<?php echo esc_attr( $uid . '-s' ); ?>"><?php esc_html_e( 'Search for:', 'techoven-aew' ); ?></label>
				<?php echo $this->toaew_svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
				<input type="search" id="<?php echo esc_attr( $uid . '-s' ); ?>" name="s" placeholder="<?php echo esc_attr( $s['search_placeholder'] ?? '' ); ?>" autocomplete="off">
				<button type="button" class="toaew-sh__search-close" aria-label="<?php esc_attr_e( 'Close search', 'techoven-aew' ); ?>"><?php echo $this->toaew_svg( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></button>
			</form>
		</div>
		<?php
	}

	/**
	 * Off-canvas drawer.
	 *
	 * @param array  $s     Settings.
	 * @param string $uid   Unique prefix.
	 * @param array  $tree  Menu tree.
	 * @param string $label Nav label.
	 * @return void
	 */
	private function toaew_print_drawer( array $s, $uid, array $tree, $label ) {
		?>
		<div class="toaew-sh__overlay" aria-hidden="true"></div>
		<div class="toaew-sh__drawer" id="<?php echo esc_attr( $uid . '-drawer' ); ?>" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $label ); ?>" hidden>
			<div class="toaew-sh__dhead">
				<?php
				if ( 'yes' === ( $s['drawer_logo'] ?? 'yes' ) ) {
					$this->toaew_print_logo( $s, true );
				}
				?>
				<button type="button" class="toaew-sh__close" aria-label="<?php esc_attr_e( 'Close menu', 'techoven-aew' ); ?>"><?php echo $this->toaew_svg( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></button>
			</div>
			<nav class="toaew-sh__dnav" aria-label="<?php echo esc_attr( $label ); ?>">
				<?php $this->toaew_print_drawer_menu( $tree, 0, $uid ); ?>
			</nav>
			<div class="toaew-sh__dfoot">
				<div class="toaew-sh__dbuttons"><?php $this->toaew_print_buttons( $s, 'drawer' ); ?></div>
				<?php $this->toaew_print_icon_links( $s, 'drawer' ); ?>
				<?php if ( ! empty( $s['drawer_text'] ) ) : ?>
					<div class="toaew-sh__dtext"><?php echo wp_kses_post( wpautop( (string) $s['drawer_text'] ) ); ?></div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
