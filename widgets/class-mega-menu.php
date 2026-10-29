<?php
/**
 * Widget: TOS Mega Menu
 *
 * Horizontal navigation whose items can open wide panels. A panel shows a
 * saved Elementor template (any Elementor / Elementor Pro content), link
 * columns, or rich text. Panels can span the viewport, the parent
 * container, or a custom width. Below a breakpoint it becomes a toggleable
 * accordion menu. Keyboard: disclosure buttons, arrows between top items,
 * Escape to close, focus-out closes.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mega Menu widget.
 */
class TOAEW_Widget_Mega_Menu extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'mega-menu';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'item_color' => 'text',
		'item_hover' => 'accent',
		'badge_bg' => 'accent',
		'sublink_color' => 'text',
		'sublink_hover' => 'accent',
	);

	/**
	 * Template render depth guard (a template containing this menu).
	 *
	 * @var int
	 */
	private static $toaew_depth = 0;

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-mega-menu';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Mega Menu', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-nav-menu';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'menu', 'mega', 'navigation', 'nav', 'dropdown', 'header', 'techoven', 'tos' );
	}

	/**
	 * Saved Elementor templates for the SELECT control.
	 *
	 * Only queried where the options are shown (editor / admin / AJAX);
	 * frontend renders read the saved ID and skip the query.
	 *
	 * @return array<string, string>
	 */
	private function toaew_template_options() {
		$options = array( '' => esc_html__( '— Select a template —', 'techoven-aew' ) );

		if ( ! $this->toaew_needs_options() || ! function_exists( 'get_posts' ) ) {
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
	 * WordPress menus for the SELECT control.
	 *
	 * @return array<string, string>
	 */
	private function toaew_menu_options() {
		$options = array( '' => esc_html__( '— Select a menu —', 'techoven-aew' ) );

		if ( ! $this->toaew_needs_options() || ! function_exists( 'wp_get_nav_menus' ) ) {
			return $options;
		}

		foreach ( (array) wp_get_nav_menus() as $menu ) {
			if ( isset( $menu->term_id, $menu->name ) ) {
				$options[ (string) $menu->term_id ] = $menu->name;
			}
		}

		return $options;
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Menu Items', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Items Source', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'custom',
				'options' => array(
					'custom'  => esc_html__( 'Custom items (below)', 'techoven-aew' ),
					'wp_menu' => esc_html__( 'WordPress menu (Appearance → Menus)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'wp_menu',
			array(
				'label'     => esc_html__( 'Menu', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => $this->toaew_menu_options(),
				'condition' => array( 'source' => 'wp_menu' ),
			)
		);

		$this->add_control(
			'wp_menu_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Top-level items become the menu bar. Their sub-items open as a panel: second-level items with their own children become columns (heading + links); otherwise they are listed as links. Menu item descriptions are shown under the links.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
				'condition'       => array( 'source' => 'wp_menu' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Item', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'techoven-aew' ),
				'description' => esc_html__( 'Optional when the item opens a panel.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'badge',
			array(
				'label'   => esc_html__( 'Badge', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$repeater->add_control(
			'content_type',
			array(
				'label'     => esc_html__( 'Panel Content', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'none',
				'options'   => array(
					'none'     => esc_html__( 'No panel (plain link)', 'techoven-aew' ),
					'template' => esc_html__( 'Saved Elementor template', 'techoven-aew' ),
					'links'    => esc_html__( 'Link columns', 'techoven-aew' ),
					'text'     => esc_html__( 'Text editor', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$repeater->add_control(
			'template_id',
			array(
				'label'       => esc_html__( 'Template', 'techoven-aew' ),
				'description' => esc_html__( 'Build the panel in Templates → Saved Templates (Section / Container type) with any Elementor or Pro widgets.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => $this->toaew_template_options(),
				'condition'   => array( 'content_type' => 'template' ),
			)
		);

		$repeater->add_control(
			'links',
			array(
				'label'       => esc_html__( 'Links', 'techoven-aew' ),
				'description' => esc_html__( 'One link per line: Label | URL | optional description. Start a line with # for a column heading; a blank line starts a new column.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 8,
				'default'     => "# Product\nFeatures | /features | Everything in the box\nIntegrations | /integrations | Connect your tools\nPricing | /pricing\n\n# Resources\nBlog | /blog\nGuides | /guides\nSupport | /support",
				'condition'   => array( 'content_type' => 'links' ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'     => esc_html__( 'Content', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::WYSIWYG,
				'default'   => '',
				'condition' => array( 'content_type' => 'text' ),
			)
		);

		$repeater->add_control(
			'panel_width',
			array(
				'label'     => esc_html__( 'Panel Width', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''          => esc_html__( 'Default (menu setting)', 'techoven-aew' ),
					'full'      => esc_html__( 'Full screen width', 'techoven-aew' ),
					'container' => esc_html__( 'Parent container width', 'techoven-aew' ),
					'custom'    => esc_html__( 'Custom (below)', 'techoven-aew' ),
				),
				'condition' => array( 'content_type!' => 'none' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ label }}',
				'condition'   => array( 'source' => 'custom' ),
				'default'     => array(
					array(
						'label'        => esc_html__( 'Product', 'techoven-aew' ),
						'content_type' => 'links',
					),
					array(
						'label'        => esc_html__( 'Solutions', 'techoven-aew' ),
						'content_type' => 'links',
						'links'        => "# By team\nMarketing | /marketing\nSales | /sales\nSupport | /support\n\n# By size\nStartups | /startups\nEnterprise | /enterprise",
					),
					array(
						'label' => esc_html__( 'Pricing', 'techoven-aew' ),
						'link'  => array( 'url' => '#' ),
					),
					array(
						'label' => esc_html__( 'Contact', 'techoven-aew' ),
						'link'  => array( 'url' => '#' ),
					),
				),
			)
		);

		$this->add_control(
			'menu_label',
			array(
				'label'       => esc_html__( 'Navigation Label (screen readers)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Main', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_behaviour',
			array(
				'label' => esc_html__( 'Behaviour', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'trigger',
			array(
				'label'   => esc_html__( 'Open Panels On', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => array(
					'hover' => esc_html__( 'Hover (and click)', 'techoven-aew' ),
					'click' => esc_html__( 'Click only', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'width_mode',
			array(
				'label'   => esc_html__( 'Default Panel Width', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'container',
				'options' => array(
					'full'      => esc_html__( 'Full screen width', 'techoven-aew' ),
					'container' => esc_html__( 'Parent container width', 'techoven-aew' ),
					'custom'    => esc_html__( 'Custom width', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'custom_width',
			array(
				'label'      => esc_html__( 'Custom Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 200, 'max' => 1400 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 640 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-custom-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'custom_align',
			array(
				'label'   => esc_html__( 'Custom Panel Alignment', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'   => esc_html__( 'Start at item', 'techoven-aew' ),
					'center' => esc_html__( 'Centered on item', 'techoven-aew' ),
					'right'  => esc_html__( 'End at item', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'breakpoint',
			array(
				'label'       => esc_html__( 'Mobile Menu Below (px)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 1024,
				'min'         => 0,
				'max'         => 2000,
				'description' => esc_html__( 'Set 0 to never switch.', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'toggle_label',
			array(
				'label'   => esc_html__( 'Mobile Toggle Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Menu', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Items Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'flex-start',
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-align: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => esc_html__( 'Top Items', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'item_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mm__link' );
		$this->toaew_color( 'item_color', esc_html__( 'Color', 'techoven-aew' ), '--toaew-mm-color', '{{WRAPPER}} .toaew-mm', '#111827' );
		$this->toaew_color( 'item_hover', esc_html__( 'Hover / Open Color', 'techoven-aew' ), '--toaew-mm-hover', '{{WRAPPER}} .toaew-mm', '#4f46e5' );
		$this->toaew_color( 'item_hover_bg', esc_html__( 'Hover / Open Background', 'techoven-aew' ), '--toaew-mm-hover-bg', '{{WRAPPER}} .toaew-mm', 'rgba(79,70,229,0.08)' );

		$this->add_responsive_control(
			'item_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 4 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'item_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_color( 'badge_bg', esc_html__( 'Badge Background', 'techoven-aew' ), '--toaew-mm-badge-bg', '{{WRAPPER}} .toaew-mm', '#4f46e5' );
		$this->toaew_color( 'badge_color', esc_html__( 'Badge Text', 'techoven-aew' ), '--toaew-mm-badge-color', '{{WRAPPER}} .toaew-mm', '#ffffff' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_panel',
			array(
				'label' => esc_html__( 'Panels', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'panel_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-mm-panel-bg', '{{WRAPPER}} .toaew-mm', '#ffffff' );

		$this->add_responsive_control(
			'panel_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm__panel-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'panel_offset',
			array(
				'label'      => esc_html__( 'Distance From Menu', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-offset: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'panel_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mm' => '--toaew-mm-panel-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'panel_shadow',
				'selector' => '{{WRAPPER}} .toaew-mm__panel-inner',
			)
		);

		$this->toaew_color( 'heading_color', esc_html__( 'Column Heading Color', 'techoven-aew' ), '--toaew-mm-heading', '{{WRAPPER}} .toaew-mm', '#6b7280' );
		$this->toaew_typography( 'heading_typography', esc_html__( 'Column Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mm__col-title' );
		$this->toaew_color( 'sublink_color', esc_html__( 'Link Color', 'techoven-aew' ), '--toaew-mm-sublink', '{{WRAPPER}} .toaew-mm', '#111827' );
		$this->toaew_color( 'sublink_hover', esc_html__( 'Link Hover Color', 'techoven-aew' ), '--toaew-mm-sublink-hover', '{{WRAPPER}} .toaew-mm', '#4f46e5' );
		$this->toaew_typography( 'sublink_typography', esc_html__( 'Link Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mm__sublink-label' );
		$this->toaew_color( 'subdesc_color', esc_html__( 'Link Description Color', 'techoven-aew' ), '--toaew-mm-subdesc', '{{WRAPPER}} .toaew-mm', '#6b7280' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_mobile',
			array(
				'label' => esc_html__( 'Mobile Toggle', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'toggle_color', esc_html__( 'Color', 'techoven-aew' ), '--toaew-mm-toggle', '{{WRAPPER}} .toaew-mm', '#111827' );
		$this->toaew_color( 'toggle_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-mm-toggle-bg', '{{WRAPPER}} .toaew-mm', 'transparent' );
		$this->toaew_color( 'mobile_bg', esc_html__( 'Mobile Menu Background', 'techoven-aew' ), '--toaew-mm-mobile-bg', '{{WRAPPER}} .toaew-mm', '#ffffff' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'link' => array( 'type' => 'text', 'label' => esc_html__( 'Top Links', 'techoven-aew' ), 'selector' => '.toaew-mm__link', 'typo' => false, 'box' => true, 'active' => '.toaew-mm__item.is-current .toaew-mm__link, .toaew-mm__link[aria-expanded="true"]' ),
				'panel' => array( 'type' => 'box', 'label' => esc_html__( 'Dropdown Panel', 'techoven-aew' ), 'selector' => '.toaew-mm__panel-inner', 'width' => true ),
				'coltitle' => array( 'type' => 'text', 'label' => esc_html__( 'Column Heading', 'techoven-aew' ), 'selector' => '.toaew-mm__col-title', 'typo' => false ),
				'sub' => array( 'type' => 'box', 'label' => esc_html__( 'Sub-links', 'techoven-aew' ), 'selector' => '.toaew-mm__sublink', 'active' => '.toaew-mm__sublink.is-current' ),
				'sublabel' => array( 'type' => 'text', 'label' => esc_html__( 'Sub-link Label', 'techoven-aew' ), 'selector' => '.toaew-mm__sublink-label', 'typo' => false, 'hover' => '.toaew-mm__sublink:hover .toaew-mm__sublink-label' ),
				'subdesc' => array( 'type' => 'text', 'label' => esc_html__( 'Sub-link Description', 'techoven-aew' ), 'selector' => '.toaew-mm__sublink-desc' ),
				'badge' => array( 'type' => 'text', 'label' => esc_html__( 'Badges', 'techoven-aew' ), 'selector' => '.toaew-mm__badge', 'box' => true ),
				'burger' => array( 'type' => 'icon', 'label' => esc_html__( 'Menu Button', 'techoven-aew' ), 'selector' => '.toaew-mm__burger' ),
			)
		);
	}

	/**
	 * Parse the link-columns textarea.
	 *
	 * @param string $text Raw text.
	 * @return array<int, array{title: string, links: array}>
	 */
	private function toaew_parse_links( $text ) {
		$columns = array();
		$current = null;

		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			$line = trim( $line );

			if ( '' === $line ) {
				if ( null !== $current && ( ! empty( $current['links'] ) || '' !== $current['title'] ) ) {
					$columns[] = $current;
				}
				$current = null;
				continue;
			}

			if ( null === $current ) {
				$current = array(
					'title' => '',
					'links' => array(),
				);
			}

			if ( 0 === strpos( $line, '#' ) ) {
				if ( ! empty( $current['links'] ) ) {
					$columns[] = $current;
					$current   = array(
						'title' => '',
						'links' => array(),
					);
				}
				$current['title'] = trim( substr( $line, 1 ) );
				continue;
			}

			$parts = array_map( 'trim', explode( '|', $line ) );

			$current['links'][] = array(
				'label' => $parts[0],
				'url'   => isset( $parts[1] ) ? $parts[1] : '',
				'desc'  => isset( $parts[2] ) ? $parts[2] : '',
			);
		}

		if ( null !== $current && ( ! empty( $current['links'] ) || '' !== $current['title'] ) ) {
			$columns[] = $current;
		}

		return $columns;
	}

	/**
	 * Render a saved template, guarding against recursion.
	 *
	 * @param int $template_id Template post ID.
	 * @return void
	 */
	private function toaew_render_template( $template_id ) {
		$template_id = absint( $template_id );

		if ( ! $template_id || self::$toaew_depth > 1 || ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->frontend ) ) {
			return;
		}

		if ( function_exists( 'get_post_status' ) && 'publish' !== get_post_status( $template_id ) && ! current_user_can( 'edit_post', $template_id ) ) {
			return;
		}

		++self::$toaew_depth;
		echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor renders and escapes its own content.
		--self::$toaew_depth;
	}

	/**
	 * Whether a URL points at the page being viewed.
	 *
	 * @param string $url Link URL.
	 * @return bool
	 */
	private function toaew_is_current_url( $url ) {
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

		$path = untrailingslashit( isset( $parts['path'] ) ? $parts['path'] : '' );

		return $path === $current;
	}

	/**
	 * Build menu items (same shape as the repeater) from a WordPress menu.
	 *
	 * @param int $menu_id Menu term ID.
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_items_from_wp_menu( $menu_id ) {
		if ( ! $menu_id || ! function_exists( 'wp_get_nav_menu_items' ) ) {
			return array();
		}

		$raw = wp_get_nav_menu_items( (int) $menu_id, array( 'update_post_term_cache' => false ) );

		if ( empty( $raw ) || ! is_array( $raw ) ) {
			return array();
		}

		if ( function_exists( '_wp_menu_item_classes_by_context' ) ) {
			_wp_menu_item_classes_by_context( $raw );
		}

		$children = array();
		foreach ( $raw as $menu_item ) {
			$children[ (int) $menu_item->menu_item_parent ][] = $menu_item;
		}

		$link = function ( $menu_item ) {
			return array(
				'label'   => (string) $menu_item->title,
				'url'     => (string) $menu_item->url,
				'desc'    => isset( $menu_item->description ) ? wp_strip_all_tags( (string) $menu_item->description ) : '',
				'current' => ! empty( $menu_item->current ) || $this->toaew_is_current_url( (string) $menu_item->url ),
			);
		};

		$items = array();

		foreach ( isset( $children[0] ) ? $children[0] : array() as $top ) {
			$item = array(
				'label'        => (string) $top->title,
				'link'         => array(
					'url'         => (string) $top->url,
					'is_external' => '_blank' === $top->target,
					'nofollow'    => false !== strpos( (string) $top->xfn, 'nofollow' ),
				),
				'content_type' => 'none',
				'current'      => ! empty( $top->current ) || ! empty( $top->current_item_ancestor ),
			);

			$second = isset( $children[ (int) $top->ID ] ) ? $children[ (int) $top->ID ] : array();

			if ( ! empty( $second ) ) {
				$columns = array();
				$loose   = array();

				foreach ( $second as $child ) {
					$third = isset( $children[ (int) $child->ID ] ) ? $children[ (int) $child->ID ] : array();

					if ( empty( $third ) ) {
						$loose[] = $link( $child );
						continue;
					}

					$columns[] = array(
						'title' => (string) $child->title,
						'links' => array_map( $link, $third ),
					);
				}

				if ( ! empty( $loose ) ) {
					array_unshift(
						$columns,
						array(
							'title' => '',
							'links' => $loose,
						)
					);
				}

				$item['content_type'] = 'columns';
				$item['columns']      = $columns;

				foreach ( $columns as $column ) {
					foreach ( $column['links'] as $sub ) {
						if ( ! empty( $sub['current'] ) ) {
							$item['current'] = true;
						}
					}
				}
			}

			$items[] = $item;
		}

		return $items;
	}

	/**
	 * Render panel content.
	 *
	 * @param array $item Repeater row.
	 * @return void
	 */
	private function toaew_render_panel_content( array $item ) {
		$type = $item['content_type'] ?? 'none';

		if ( 'template' === $type ) {
			if ( empty( $item['template_id'] ) && $this->toaew_is_edit_mode() ) {
				echo '<p class="toaew-mm__empty">' . esc_html__( 'Choose a saved template for this panel.', 'techoven-aew' ) . '</p>';
				return;
			}
			$this->toaew_render_template( $item['template_id'] ?? 0 );
			return;
		}

		if ( 'text' === $type ) {
			echo '<div class="toaew-mm__text">' . wp_kses_post( $item['text'] ?? '' ) . '</div>';
			return;
		}

		$columns = 'columns' === $type && isset( $item['columns'] ) ? $item['columns'] : $this->toaew_parse_links( $item['links'] ?? '' );
		?>
		<div class="toaew-mm__cols">
			<?php foreach ( $columns as $column ) : ?>
				<div class="toaew-mm__col">
					<?php if ( '' !== $column['title'] ) : ?>
						<p class="toaew-mm__col-title"><?php echo esc_html( $column['title'] ); ?></p>
					<?php endif; ?>
					<ul class="toaew-mm__sublist">
						<?php foreach ( $column['links'] as $link ) : ?>
							<?php $is_current = ! empty( $link['current'] ) || $this->toaew_is_current_url( $link['url'] ); ?>
							<li>
								<a class="toaew-mm__sublink<?php echo $is_current ? ' is-current' : ''; ?>" href="<?php echo esc_url( '' !== $link['url'] ? $link['url'] : '#' ); ?>"<?php echo $is_current ? ' aria-current="page"' : ''; ?>>
									<span class="toaew-mm__sublink-label"><?php echo esc_html( $link['label'] ); ?></span>
									<?php if ( '' !== $link['desc'] ) : ?>
										<span class="toaew-mm__sublink-desc"><?php echo esc_html( $link['desc'] ); ?></span>
									<?php endif; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		if ( 'wp_menu' === ( $settings['source'] ?? 'custom' ) ) {
			$items = $this->toaew_items_from_wp_menu( (int) ( $settings['wp_menu'] ?? 0 ) );

			if ( empty( $items ) && $this->toaew_is_edit_mode() ) {
				echo '<p class="toaew-mm__empty">' . esc_html__( 'Choose a WordPress menu (with items) in the widget settings.', 'techoven-aew' ) . '</p>';
				return;
			}
		} else {
			$items = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : array();
		}

		if ( empty( $items ) ) {
			return;
		}

		$uid        = $this->get_id();
		$menu_id    = 'toaew-mm-menu-' . $uid;
		$width_mode = toaew_css_choice( $settings['width_mode'] ?? 'container', array( 'full', 'container', 'custom' ), 'container' );
		?>
		<nav
			class="toaew-mm"
			aria-label="<?php echo esc_attr( $settings['menu_label'] ?? '' ); ?>"
			data-trigger="<?php echo esc_attr( toaew_css_choice( $settings['trigger'] ?? 'hover', array( 'hover', 'click' ), 'hover' ) ); ?>"
			data-breakpoint="<?php echo esc_attr( (string) max( 0, (int) ( $settings['breakpoint'] ?? 1024 ) ) ); ?>"
			data-align="<?php echo esc_attr( toaew_css_choice( $settings['custom_align'] ?? 'left', array( 'left', 'center', 'right' ), 'left' ) ); ?>"
		>
			<button type="button" class="toaew-mm__toggle" aria-expanded="false" aria-controls="<?php echo esc_attr( $menu_id ); ?>">
				<span class="toaew-mm__burger" aria-hidden="true"><span></span><span></span><span></span></span>
				<span class="toaew-mm__toggle-label"><?php echo esc_html( $settings['toggle_label'] ?? '' ); ?></span>
			</button>

			<ul class="toaew-mm__menu" id="<?php echo esc_attr( $menu_id ); ?>">
				<?php foreach ( $items as $index => $item ) : ?>
					<?php
					$has_panel = 'none' !== ( $item['content_type'] ?? 'none' );
					$panel_id  = 'toaew-mm-panel-' . $uid . '-' . $index;
					$width     = toaew_css_choice( $item['panel_width'] ?? '', array( 'full', 'container', 'custom' ), $width_mode );
					$link_key  = 'link_' . $index;
					$has_link  = ! empty( $item['link']['url'] );
					$current   = ! empty( $item['current'] ) || ( $has_link && $this->toaew_is_current_url( $item['link']['url'] ) );

					// A custom link-columns panel containing the current page
					// marks its top item as current too.
					if ( ! $current && 'links' === ( $item['content_type'] ?? '' ) ) {
						foreach ( $this->toaew_parse_links( $item['links'] ?? '' ) as $column ) {
							foreach ( $column['links'] as $sub ) {
								if ( $this->toaew_is_current_url( $sub['url'] ) ) {
									$current = true;
								}
							}
						}
					}

					if ( $has_link ) {
						$this->add_link_attributes( $link_key, $item['link'] );
					}
					$this->add_render_attribute( $link_key, 'class', 'toaew-mm__link' );
					if ( $current && $has_link && $this->toaew_is_current_url( $item['link']['url'] ) ) {
						$this->add_render_attribute( $link_key, 'aria-current', 'page' );
					}
					?>
					<li class="toaew-mm__item<?php echo $has_panel ? ' has-panel' : ''; ?><?php echo $current ? ' is-current' : ''; ?>"<?php echo $has_panel ? ' data-width="' . esc_attr( $width ) . '"' : ''; ?>>
						<div class="toaew-mm__row">
							<?php if ( $has_panel && ! $has_link ) : ?>
								<button type="button" class="toaew-mm__link toaew-mm__trigger" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>">
									<?php echo esc_html( $item['label'] ?? '' ); ?>
									<?php if ( ! empty( $item['badge'] ) ) : ?>
										<span class="toaew-mm__badge"><?php echo esc_html( $item['badge'] ); ?></span>
									<?php endif; ?>
									<span class="toaew-mm__caret" aria-hidden="true"></span>
								</button>
							<?php else : ?>
								<a <?php $this->print_render_attribute_string( $link_key ); ?>>
									<?php echo esc_html( $item['label'] ?? '' ); ?>
									<?php if ( ! empty( $item['badge'] ) ) : ?>
										<span class="toaew-mm__badge"><?php echo esc_html( $item['badge'] ); ?></span>
									<?php endif; ?>
								</a>
								<?php if ( $has_panel ) : ?>
									<button type="button" class="toaew-mm__trigger toaew-mm__caret-btn" aria-expanded="false" aria-controls="<?php echo esc_attr( $panel_id ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %s: menu item label. */ __( 'Show submenu for %s', 'techoven-aew' ), $item['label'] ?? '' ) ); ?>">
										<span class="toaew-mm__caret" aria-hidden="true"></span>
									</button>
								<?php endif; ?>
							<?php endif; ?>
						</div>
						<?php if ( $has_panel ) : ?>
							<div class="toaew-mm__panel" id="<?php echo esc_attr( $panel_id ); ?>">
								<div class="toaew-mm__panel-inner">
									<?php $this->toaew_render_panel_content( $item ); ?>
								</div>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<?php
	}
}
