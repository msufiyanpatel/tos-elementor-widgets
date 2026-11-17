<?php
/**
 * Widget: TOS Food Menu
 *
 * A restaurant / café menu: categories with dishes (name, price, old price,
 * description, image, tags, sizes, chef's pick, sold out). Shown as tabs, as
 * one long list with jump links, or as an accordion; six dish designs, five
 * tab styles and colour schemes. The default scheme follows the site's
 * Global Colors and Global Fonts; every colour and font control overrides it.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Food Menu widget.
 */
class TOAEW_Widget_Food_Menu extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'food-menu';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-food-menu';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Food Menu', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-price-list';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'menu', 'food', 'restaurant', 'cafe', 'price', 'list', 'dish', 'tabs', 'drinks', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_controls_header();
		$this->toaew_controls_menu();
		$this->toaew_controls_layout();
		$this->toaew_controls_dishes();
		$this->toaew_controls_style_scheme();
		$this->toaew_controls_style_header();
		$this->toaew_controls_style_tabs();
		$this->toaew_controls_style_dishes();

		$this->toaew_kit(
			array(
				'item'   => array( 'type' => 'box', 'label' => esc_html__( 'Dishes', 'techoven-aew' ), 'selector' => '.toaew-menu__item' ),
				'img'    => array( 'type' => 'image', 'label' => esc_html__( 'Dish Images', 'techoven-aew' ), 'selector' => '.toaew-menu__media', 'size' => false ),
				'cat'    => array( 'type' => 'box', 'label' => esc_html__( 'Categories', 'techoven-aew' ), 'selector' => '.toaew-menu__cat' ),
				'tag'    => array( 'type' => 'text', 'label' => esc_html__( 'Tags', 'techoven-aew' ), 'selector' => '.toaew-menu__tag', 'typo' => false, 'box' => true ),
				'search' => array( 'type' => 'box', 'label' => esc_html__( 'Search Box', 'techoven-aew' ), 'selector' => '.toaew-menu__search', 'condition' => array( 'search' => 'yes' ) ),
			)
		);
	}

	/**
	 * Content: heading and intro.
	 *
	 * @return void
	 */
	private function toaew_controls_header() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Heading', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => __( 'Explore Our Menu', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'intro',
			array(
				'label'   => esc_html__( 'Intro Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::WYSIWYG,
				'default' => '<p>' . esc_html__( 'Fresh, seasonal dishes prepared with care and served with a smile.', 'techoven-aew' ) . '</p>',
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: categories and dishes.
	 *
	 * @return void
	 */
	private function toaew_controls_menu() {
		$this->start_controls_section(
			'section_menu',
			array(
				'label' => esc_html__( 'Menu', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'menu_help',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Add a Category row, then the dishes that belong to it below. Drag rows to reorder.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$repeater = new \Elementor\Repeater();
		$is_cat   = array( 'row_type' => 'category' );
		$is_dish  = array( 'row_type' => 'item' );

		$repeater->add_control(
			'row_type',
			array(
				'label'   => esc_html__( 'Row Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'item',
				'toggle'  => false,
				'options' => array(
					'category' => array(
						'title' => esc_html__( 'Category', 'techoven-aew' ),
						'icon'  => 'eicon-folder-o',
					),
					'item'     => array(
						'title' => esc_html__( 'Dish', 'techoven-aew' ),
						'icon'  => 'eicon-menu-bar',
					),
				),
			)
		);

		// Category fields.
		$repeater->add_control(
			'cat_name',
			array(
				'label'       => esc_html__( 'Category Name', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Category', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_cat,
			)
		);

		$repeater->add_control(
			'cat_desc',
			array(
				'label'     => esc_html__( 'Category Description', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 3,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_cat,
			)
		);

		$repeater->add_control(
			'cat_icon',
			array(
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'condition'   => $is_cat,
			)
		);

		$repeater->add_control(
			'cat_id',
			array(
				'label'       => esc_html__( 'Category ID', 'techoven-aew' ),
				'description' => esc_html__( 'Link to this category from anywhere, e.g. a header link to #breakfast opens it. Letters, numbers, - and _ only.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array( 'active' => false ),
				'condition'   => $is_cat,
			)
		);

		// Dish fields.
		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Dish Name', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Dish name', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_dish,
			)
		);

		$repeater->add_control(
			'price',
			array(
				'label'       => esc_html__( 'Price', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Write it as you want it shown, e.g. 12.50 or $12.50.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_dish,
			)
		);

		$repeater->add_control(
			'old_price',
			array(
				'label'       => esc_html__( 'Old Price', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Shown crossed out before the price.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_dish,
			)
		);

		$repeater->add_control(
			'desc',
			array(
				'label'     => esc_html__( 'Description', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 3,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_dish,
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'     => esc_html__( 'Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_dish,
			)
		);

		$repeater->add_control(
			'tags',
			array(
				'label'       => esc_html__( 'Tags', 'techoven-aew' ),
				'description' => esc_html__( 'Separate with commas, e.g. Spicy, Vegetarian, New.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_dish,
			)
		);

		$repeater->add_control(
			'variants',
			array(
				'label'       => esc_html__( 'Sizes / Options', 'techoven-aew' ),
				'description' => esc_html__( 'One per line: name | price. For example: Small | 5.00', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'condition'   => $is_dish,
			)
		);

		$repeater->add_control(
			'featured',
			array(
				'label'        => esc_html__( 'Highlight This Dish', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
				'condition'    => $is_dish,
			)
		);

		$repeater->add_control(
			'featured_label',
			array(
				'label'     => esc_html__( 'Highlight Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Chef\'s pick', 'techoven-aew' ),
				'condition' => array(
					'row_type' => 'item',
					'featured' => 'yes',
				),
			)
		);

		$repeater->add_control(
			'sold_out',
			array(
				'label'        => esc_html__( 'Sold Out', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => $is_dish,
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'     => esc_html__( 'Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_dish,
			)
		);

		$repeater->add_control(
			'item_id',
			array(
				'label'     => esc_html__( 'Dish ID', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'ai'        => array( 'active' => false ),
				'separator' => 'before',
				'condition' => $is_dish,
			)
		);

		$repeater->add_control(
			'item_class',
			array(
				'label'     => esc_html__( 'Dish CSS Classes', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'ai'        => array( 'active' => false ),
				'condition' => $is_dish,
			)
		);

		$repeater->add_control(
			'item_bg',
			array(
				'label'     => esc_html__( 'Dish Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}};',
				),
				'condition' => $is_dish,
			)
		);

		$this->add_control(
			'menu',
			array(
				'label'       => esc_html__( 'Categories & Dishes', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ "category" === row_type ? "▸ " + cat_name.toUpperCase() : "     " + name + ( price ? "  ·  " + price : "" ) }}',
				'default'     => $this->toaew_default_menu(),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Demo menu.
	 *
	 * @return array
	 */
	private function toaew_default_menu() {
		$cat  = function ( $name, $id ) {
			return array(
				'row_type' => 'category',
				'cat_name' => $name,
				'cat_id'   => $id,
			);
		};
		$dish = function ( $name, $price, $desc = '', $extra = array() ) {
			return array_merge(
				array(
					'row_type' => 'item',
					'name'     => $name,
					'price'    => $price,
					'desc'     => $desc,
				),
				$extra
			);
		};

		return array(
			$cat( __( 'Breakfast', 'techoven-aew' ), 'breakfast' ),
			$dish( __( 'Tomato Omelette', 'techoven-aew' ), '9.50', __( 'Three eggs folded with fresh tomatoes, herbs and warm bread.', 'techoven-aew' ), array( 'tags' => __( 'Vegetarian', 'techoven-aew' ) ) ),
			$dish( __( 'Morning Platter', 'techoven-aew' ), '16.00', __( 'Eggs, cheese, honey, jam, salad, fresh bread and tea.', 'techoven-aew' ), array( 'featured' => 'yes', 'featured_label' => __( 'Chef\'s pick', 'techoven-aew' ) ) ),
			$dish( __( 'Stuffed Flatbread', 'techoven-aew' ), '8.00', __( 'With potato or leek filling.', 'techoven-aew' ) ),
			$dish( __( 'Yogurt & Fruit', 'techoven-aew' ), '6.50' ),
			$cat( __( 'Main Dishes', 'techoven-aew' ), 'main' ),
			$dish( __( 'Spiced Rice & Lamb', 'techoven-aew' ), '19.00', __( 'Slow-cooked lamb on fragrant rice with carrots and raisins.', 'techoven-aew' ) ),
			$dish( __( 'Steamed Dumplings', 'techoven-aew' ), '15.00', __( 'Filled with spiced beef, topped with yogurt and lentils.', 'techoven-aew' ), array( 'tags' => __( 'Popular', 'techoven-aew' ) ) ),
			$dish( __( 'Grilled Kebab', 'techoven-aew' ), '17.50', __( 'Served with salad, chutney and bread.', 'techoven-aew' ), array( 'tags' => __( 'Spicy', 'techoven-aew' ) ) ),
			$dish( __( 'Chicken Karahi', 'techoven-aew' ), '18.00', '', array( 'old_price' => '21.00' ) ),
			$cat( __( 'Drinks', 'techoven-aew' ), 'drinks' ),
			$dish( __( 'Green Tea', 'techoven-aew' ), '', __( 'With cardamom.', 'techoven-aew' ), array( 'variants' => "Cup | 3.00\nPot | 8.00" ) ),
			$dish( __( 'Milk Tea', 'techoven-aew' ), '4.00' ),
			$dish( __( 'Pomegranate Mocktail', 'techoven-aew' ), '6.50' ),
			$dish( __( 'Fresh Lemonade', 'techoven-aew' ), '5.00', '', array( 'sold_out' => 'yes' ) ),
			$cat( __( 'Sweets', 'techoven-aew' ), 'sweets' ),
			$dish( __( 'Ice Cream', 'techoven-aew' ), '6.00', __( 'Rose water and pistachio.', 'techoven-aew' ) ),
			$dish( __( 'Jalebi', 'techoven-aew' ), '5.00' ),
		);
	}

	/**
	 * Content: layout and navigation.
	 *
	 * @return void
	 */
	private function toaew_controls_layout() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout & Navigation', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'tabs',
				'options' => array(
					'tabs'      => esc_html__( 'Tabs (one category at a time)', 'techoven-aew' ),
					'stacked'   => esc_html__( 'All categories, with jump links', 'techoven-aew' ),
					'accordion' => esc_html__( 'Accordion (open / close categories)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'show_all',
			array(
				'label'        => esc_html__( 'Add An "All" Tab', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'layout' => 'tabs' ),
			)
		);

		$this->add_control(
			'all_label',
			array(
				'label'     => esc_html__( '"All" Tab Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'All', 'techoven-aew' ),
				'condition' => array(
					'layout'   => 'tabs',
					'show_all' => 'yes',
				),
			)
		);

		$this->add_control(
			'start',
			array(
				'label'       => esc_html__( 'Open First', 'techoven-aew' ),
				'description' => esc_html__( 'Category number shown first (1 = the first). 0 = the "All" tab, or all closed in the accordion.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 50,
				'default'     => 1,
				'condition'   => array( 'layout!' => 'stacked' ),
			)
		);

		$this->add_control(
			'accordion_multi',
			array(
				'label'        => esc_html__( 'Several Open At Once', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'layout' => 'accordion' ),
			)
		);

		$this->add_control(
			'show_nav',
			array(
				'label'        => esc_html__( 'Show Jump Links', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout' => 'stacked' ),
			)
		);

		$this->add_control(
			'cat_heads',
			array(
				'label'        => esc_html__( 'Show Category Name & Description Above Dishes', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'layout' => 'tabs' ),
			)
		);

		$this->add_control(
			'cat_tag',
			array(
				'label'   => esc_html__( 'Category Name HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'tab_icons',
			array(
				'label'        => esc_html__( 'Show Category Icons In Tabs', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'tab_counts',
			array(
				'label'        => esc_html__( 'Show Number Of Dishes In Tabs', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'mobile_tabs',
			array(
				'label'   => esc_html__( 'Tabs On Phones', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'scroll',
				'options' => array(
					'scroll'   => esc_html__( 'One row, swipe sideways', 'techoven-aew' ),
					'wrap'     => esc_html__( 'Wrap onto several rows', 'techoven-aew' ),
					'dropdown' => esc_html__( 'Dropdown list', 'techoven-aew' ),
				),
			)
		);

		// Not "sticky": Elementor Pro gives every widget a control by that name.
		$this->add_control(
			'tabs_sticky',
			array(
				'label'        => esc_html__( 'Sticky Tabs', 'techoven-aew' ),
				'description'  => esc_html__( 'The tabs stay at the top of the screen while visitors scroll through a long menu.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_responsive_control(
			'sticky_top',
			array(
				'label'       => esc_html__( 'Space For A Sticky Header', 'techoven-aew' ),
				'description' => esc_html__( 'Your header\'s height. Also used when a link jumps to a category.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 300 ) ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-sticky-top: {{SIZE}}px;',
				),
			)
		);

		$this->add_control(
			'search',
			array(
				'label'        => esc_html__( 'Search Box', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'search_placeholder',
			array(
				'label'     => esc_html__( 'Search Placeholder', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Search the menu…', 'techoven-aew' ),
				'condition' => array( 'search' => 'yes' ),
			)
		);

		$this->add_control(
			'no_results',
			array(
				'label'     => esc_html__( 'No Results Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'No dishes match your search.', 'techoven-aew' ),
				'condition' => array( 'search' => 'yes' ),
			)
		);

		$this->add_control(
			'empty_text',
			array(
				'label'   => esc_html__( 'Empty Category Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Coming soon.', 'techoven-aew' ),
			)
		);

		// Not "animation": Elementor reads a setting by that name as an entrance
		// animation and hides the widget on the live page until it plays.
		$this->add_control(
			'dish_animation',
			array(
				'label'     => esc_html__( 'Dishes Appear', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'slide',
				'options'   => array(
					'slide' => esc_html__( 'Fade in, one after another', 'techoven-aew' ),
					'fade'  => esc_html__( 'Fade in together', 'techoven-aew' ),
					'none'  => esc_html__( 'No animation', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: how dishes look.
	 *
	 * @return void
	 */
	private function toaew_controls_dishes() {
		$this->start_controls_section(
			'section_dishes',
			array(
				'label' => esc_html__( 'Dishes', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'design',
			array(
				'label'   => esc_html__( 'Dish Design', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'classic',
				'options' => array(
					'classic'  => esc_html__( 'Classic (name and price, line below)', 'techoven-aew' ),
					'leader'   => esc_html__( 'Dotted line to the price', 'techoven-aew' ),
					'cards'    => esc_html__( 'Cards (image on top)', 'techoven-aew' ),
					'thumb'    => esc_html__( 'List with round photos', 'techoven-aew' ),
					'centered' => esc_html__( 'Centered', 'techoven-aew' ),
					'badge'    => esc_html__( 'Price in a badge', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '2',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-cols: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'col_gap',
			array(
				'label'      => esc_html__( 'Space Between Columns', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-col-gap: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Space Between Rows', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-row-gap: {{SIZE}}px;',
				),
			)
		);

		$this->add_control(
			'price_place',
			array(
				'label'     => esc_html__( 'Price Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'end',
				'options'   => array(
					'end'   => esc_html__( 'Same line as the name, at the end', 'techoven-aew' ),
					'below' => esc_html__( 'Below the name', 'techoven-aew' ),
				),
				'condition' => array( 'design!' => array( 'centered', 'leader' ) ),
			)
		);

		$this->add_control(
			'price_prefix',
			array(
				'label'       => esc_html__( 'Before Every Price', 'techoven-aew' ),
				'description' => esc_html__( 'e.g. $ or €. Leave empty if you type it in each price.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'price_suffix',
			array(
				'label'       => esc_html__( 'After Every Price', 'techoven-aew' ),
				'description' => esc_html__( 'e.g. " kr" or " AED".', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
			)
		);

		$this->add_control(
			'leader_style',
			array(
				'label'     => esc_html__( 'Line To The Price', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'dotted',
				'options'   => array(
					'dotted' => esc_html__( 'Dotted', 'techoven-aew' ),
					'dashed' => esc_html__( 'Dashed', 'techoven-aew' ),
					'solid'  => esc_html__( 'Solid', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-leader-style: {{VALUE}};',
				),
				'condition' => array( 'design' => 'leader' ),
			)
		);

		$this->add_control(
			'show_images',
			array(
				'label'        => esc_html__( 'Show Images', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'image_size',
			array(
				'label'     => esc_html__( 'Image Resolution', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'medium',
				'options'   => array(
					'thumbnail'    => esc_html__( 'Thumbnail', 'techoven-aew' ),
					'medium'       => esc_html__( 'Medium', 'techoven-aew' ),
					'medium_large' => esc_html__( 'Medium large', 'techoven-aew' ),
					'large'        => esc_html__( 'Large', 'techoven-aew' ),
					'full'         => esc_html__( 'Full', 'techoven-aew' ),
				),
				'condition' => array( 'show_images' => 'yes' ),
			)
		);

		$this->add_control(
			'show_desc',
			array(
				'label'        => esc_html__( 'Show Descriptions', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_tags',
			array(
				'label'        => esc_html__( 'Show Tags', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'tag_style',
			array(
				'label'     => esc_html__( 'Tag Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'soft',
				'options'   => array(
					'soft'    => esc_html__( 'Soft pill', 'techoven-aew' ),
					'outline' => esc_html__( 'Outline pill', 'techoven-aew' ),
					'solid'   => esc_html__( 'Solid pill', 'techoven-aew' ),
					'text'    => esc_html__( 'Small text', 'techoven-aew' ),
				),
				'condition' => array( 'show_tags' => 'yes' ),
			)
		);

		$this->add_control(
			'sold_label',
			array(
				'label'   => esc_html__( 'Sold Out Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Sold out', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'name_tag',
			array(
				'label'   => esc_html__( 'Dish Name HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h4',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: colour scheme and section box.
	 *
	 * @return void
	 */
	private function toaew_controls_style_scheme() {
		$this->start_controls_section(
			'section_style_scheme',
			array(
				'label' => esc_html__( 'Colors & Section', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'scheme',
			array(
				'label'       => esc_html__( 'Color Scheme', 'techoven-aew' ),
				'description' => esc_html__( 'Site colours uses your Global Colors (Primary for names, Text for descriptions, Accent for prices). Any colour set below wins over the scheme.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'global',
				'options'     => array(
					'global'  => esc_html__( 'Site colours (Global Colors)', 'techoven-aew' ),
					'warm'    => esc_html__( 'Warm cream', 'techoven-aew' ),
					'light'   => esc_html__( 'Clean white', 'techoven-aew' ),
					'dark'    => esc_html__( 'Dark', 'techoven-aew' ),
					'elegant' => esc_html__( 'Navy & gold', 'techoven-aew' ),
					'fresh'   => esc_html__( 'Fresh green', 'techoven-aew' ),
				),
			)
		);

		$this->toaew_color( 'bg', esc_html__( 'Section Background', 'techoven-aew' ), '--toaew-menu-bg', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'surface', esc_html__( 'Text On Dark Fills', 'techoven-aew' ), '--toaew-menu-surface', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'line', esc_html__( 'Lines', 'techoven-aew' ), '--toaew-menu-line', '{{WRAPPER}} .toaew-menu' );

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Section Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'separator'  => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'max_width',
			array(
				'label'      => esc_html__( 'Content Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 300, 'max' => 1800 ),
					'%'  => array( 'min' => 30, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-max: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Section Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cat_space',
			array(
				'label'      => esc_html__( 'Space Between Categories', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-cat-space: {{SIZE}}px;',
				),
				'condition'  => array( 'layout!' => 'tabs' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: heading, intro and category names.
	 *
	 * @return void
	 */
	private function toaew_controls_style_header() {
		$this->start_controls_section(
			'section_style_header',
			array(
				'label' => esc_html__( 'Heading & Categories', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'head_align',
			array(
				'label'     => esc_html__( 'Heading Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-menu__header' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->toaew_color( 'heading_color', esc_html__( 'Heading Color', 'techoven-aew' ), '--toaew-menu-heading', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__heading' );
		$this->toaew_color( 'intro_color', esc_html__( 'Intro Color', 'techoven-aew' ), '--toaew-menu-intro', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'intro_typography', esc_html__( 'Intro Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__intro' );

		$this->add_responsive_control(
			'header_space',
			array(
				'label'      => esc_html__( 'Space Below Heading Area', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu__header' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'cat_heading',
			array(
				'label'     => esc_html__( 'Category Names', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->toaew_color( 'cat_color', esc_html__( 'Category Name Color', 'techoven-aew' ), '--toaew-menu-cat', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'cat_typography', esc_html__( 'Category Name Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__cat-title' );
		$this->toaew_color( 'cat_desc_color', esc_html__( 'Category Description Color', 'techoven-aew' ), '--toaew-menu-cat-desc', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'cat_desc_typography', esc_html__( 'Category Description Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__cat-desc' );

		$this->end_controls_section();
	}

	/**
	 * Style: tabs / jump links.
	 *
	 * @return void
	 */
	private function toaew_controls_style_tabs() {
		$this->start_controls_section(
			'section_style_tabs',
			array(
				'label' => esc_html__( 'Tabs', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'tab_style',
			array(
				'label'   => esc_html__( 'Tab Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'boxes',
				'options' => array(
					'boxes'     => esc_html__( 'Boxes', 'techoven-aew' ),
					'pills'     => esc_html__( 'Pills', 'techoven-aew' ),
					'soft'      => esc_html__( 'Soft tiles', 'techoven-aew' ),
					'underline' => esc_html__( 'Underline', 'techoven-aew' ),
					'text'      => esc_html__( 'Text only', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'tab_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''        => esc_html__( 'Left', 'techoven-aew' ),
					'center'  => esc_html__( 'Center', 'techoven-aew' ),
					'flex-end' => esc_html__( 'Right', 'techoven-aew' ),
					'stretch' => esc_html__( 'Fill the width', 'techoven-aew' ),
				),
				'selectors_dictionary' => array(
					''         => '',
					'center'   => '--toaew-menu-tab-justify: center;',
					'flex-end' => '--toaew-menu-tab-justify: flex-end;',
					'stretch'  => '--toaew-menu-tab-grow: 1;',
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-menu' => '{{VALUE}}',
				),
			)
		);

		$this->toaew_typography( 'tab_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__tab' );

		$this->start_controls_tabs( 'tab_states' );
		foreach ( array(
			''        => esc_html__( 'Normal', 'techoven-aew' ),
			'-hover'  => esc_html__( 'Hover', 'techoven-aew' ),
			'-active' => esc_html__( 'Active', 'techoven-aew' ),
		) as $state => $label ) {
			$key = 'tab_state' . str_replace( '-', '_', $state );
			$this->start_controls_tab( $key, array( 'label' => $label ) );
			$this->toaew_color( $key . '_color', esc_html__( 'Text', 'techoven-aew' ), '--toaew-menu-tab' . $state . '-color', '{{WRAPPER}} .toaew-menu' );
			$this->toaew_color( $key . '_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-menu-tab' . $state . '-bg', '{{WRAPPER}} .toaew-menu' );
			$this->toaew_color( $key . '_border', esc_html__( 'Border / Underline', 'techoven-aew' ), '--toaew-menu-tab' . $state . '-border', '{{WRAPPER}} .toaew-menu' );
			$this->end_controls_tab();
		}
		$this->end_controls_tabs();

		$this->add_responsive_control(
			'tab_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'separator'  => 'before',
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-tab-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tab_radius',
			array(
				'label'      => esc_html__( 'Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-tab-radius: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'tab_border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 6 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-tab-bw: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'tab_gap',
			array(
				'label'      => esc_html__( 'Space Between Tabs', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-tab-gap: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'nav_space',
			array(
				'label'      => esc_html__( 'Space Below Tabs', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-nav-space: {{SIZE}}px;',
				),
			)
		);

		$this->toaew_color( 'nav_bg', esc_html__( 'Sticky Tabs Background', 'techoven-aew' ), '--toaew-menu-nav-bg', '{{WRAPPER}} .toaew-menu' );

		$this->end_controls_section();
	}

	/**
	 * Style: dishes.
	 *
	 * @return void
	 */
	private function toaew_controls_style_dishes() {
		$this->start_controls_section(
			'section_style_dishes',
			array(
				'label' => esc_html__( 'Dishes', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'name_color', esc_html__( 'Name Color', 'techoven-aew' ), '--toaew-menu-name', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'name_hover', esc_html__( 'Name Color On Hover (linked dishes)', 'techoven-aew' ), '--toaew-menu-name-hover', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'name_typography', esc_html__( 'Name Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__name' );
		$this->toaew_color( 'price_color', esc_html__( 'Price Color', 'techoven-aew' ), '--toaew-menu-price', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'old_color', esc_html__( 'Old Price Color', 'techoven-aew' ), '--toaew-menu-old', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'price_typography', esc_html__( 'Price Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__price' );
		$this->toaew_color( 'desc_color', esc_html__( 'Description Color', 'techoven-aew' ), '--toaew-menu-desc', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'desc_typography', esc_html__( 'Description Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__desc, {{WRAPPER}} .toaew-menu__variants' );
		$this->toaew_color( 'leader_color', esc_html__( 'Dotted Line Color', 'techoven-aew' ), '--toaew-menu-leader', '{{WRAPPER}} .toaew-menu' );

		$this->add_control(
			'dish_box_heading',
			array(
				'label'     => esc_html__( 'Dish Box', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->toaew_color( 'card_bg', esc_html__( 'Card Background (Cards design)', 'techoven-aew' ), '--toaew-menu-card-bg', '{{WRAPPER}} .toaew-menu' );

		$this->add_responsive_control(
			'item_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-item-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Line Below Each Dish', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 6 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-line-w: {{SIZE}}px;',
				),
			)
		);

		$this->add_control(
			'line_style',
			array(
				'label'     => esc_html__( 'Line Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''       => esc_html__( 'Solid', 'techoven-aew' ),
					'dashed' => esc_html__( 'Dashed', 'techoven-aew' ),
					'dotted' => esc_html__( 'Dotted', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-line-style: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Card Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-card-radius: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Image Size', 'techoven-aew' ),
				'description' => esc_html__( 'Width of side images. Cards use the full width.', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 32, 'max' => 240 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-img: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'image_radius',
			array(
				'label'      => esc_html__( 'Image Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 120 ),
					'%'  => array( 'min' => 0, 'max' => 50 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-menu' => '--toaew-menu-img-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'badge_heading',
			array(
				'label'     => esc_html__( 'Tags, Highlight & Sold Out', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->toaew_color( 'tag_bg', esc_html__( 'Tag Background', 'techoven-aew' ), '--toaew-menu-tag-bg', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'tag_color', esc_html__( 'Tag Text', 'techoven-aew' ), '--toaew-menu-tag-color', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_typography( 'tag_typography', esc_html__( 'Tag Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-menu__tag' );
		$this->toaew_color( 'feat_bg', esc_html__( 'Highlight Label Background', 'techoven-aew' ), '--toaew-menu-feat-bg', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'feat_color', esc_html__( 'Highlight Label Text', 'techoven-aew' ), '--toaew-menu-feat-color', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'feat_item_bg', esc_html__( 'Highlighted Dish Background', 'techoven-aew' ), '--toaew-menu-feat-item-bg', '{{WRAPPER}} .toaew-menu' );
		$this->toaew_color( 'sold_color', esc_html__( 'Sold Out Label', 'techoven-aew' ), '--toaew-menu-sold', '{{WRAPPER}} .toaew-menu' );

		$this->end_controls_section();
	}

	/**
	 * Group the rows: each category with the dishes below it.
	 *
	 * @param array $rows Repeater rows.
	 * @return array<int, array{cat: array|null, items: array}>
	 */
	public static function toaew_group( array $rows ) {
		$groups = array();

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			if ( 'category' === ( $row['row_type'] ?? 'item' ) ) {
				$groups[] = array(
					'cat'   => $row,
					'items' => array(),
				);
				continue;
			}
			if ( ! $groups ) {
				$groups[] = array(
					'cat'   => null,
					'items' => array(),
				);
			}
			$groups[ count( $groups ) - 1 ]['items'][] = $row;
		}

		return $groups;
	}

	/**
	 * Sizes / options lines ("Small | 5.00") as label / price pairs.
	 *
	 * @param string $text Textarea value.
	 * @return array<int, array{0: string, 1: string}>
	 */
	public static function toaew_variants( $text ) {
		$out = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
			$line = trim( $line );
			if ( '' === $line ) {
				continue;
			}
			$parts = array_map( 'trim', explode( '|', $line, 2 ) );
			$out[] = array( $parts[0], $parts[1] ?? '' );
		}
		return $out;
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$groups   = self::toaew_group( ! empty( $settings['menu'] ) && is_array( $settings['menu'] ) ? $settings['menu'] : array() );

		$layout = toaew_css_choice( $settings['layout'] ?? 'tabs', array( 'tabs', 'stacked', 'accordion' ), 'tabs' );
		$count  = count( $groups );
		$uid    = 'toaew-menu-' . sanitize_html_class( (string) $this->get_id() );
		$multi  = $count > 1 && null !== $groups[0]['cat'];
		$navs   = $multi && ( 'tabs' === $layout || ( 'stacked' === $layout && 'yes' === ( $settings['show_nav'] ?? 'yes' ) ) );
		$all    = 'tabs' === $layout && $multi && 'yes' === ( $settings['show_all'] ?? '' );
		$start  = (int) ( $settings['start'] ?? 1 );
		$start  = 'accordion' === $layout ? max( 0, min( $count, $start ) ) - 1 : max( $all ? 0 : 1, min( $count, $start ) ) - 1;
		if ( 'tabs' === $layout && ! $multi ) {
			$start = 0;
		}

		$this->toaew_render_settings = $settings;

		$classes = array(
			'toaew-menu',
			'toaew-menu--l-' . $layout,
			'toaew-menu--d-' . toaew_css_choice( $settings['design'] ?? 'classic', array( 'classic', 'leader', 'cards', 'thumb', 'centered', 'badge' ), 'classic' ),
			'toaew-menu--s-' . toaew_css_choice( $settings['scheme'] ?? 'global', array( 'global', 'warm', 'light', 'dark', 'elegant', 'fresh' ), 'global' ),
			'toaew-menu--t-' . toaew_css_choice( $settings['tab_style'] ?? 'boxes', array( 'boxes', 'pills', 'soft', 'underline', 'text' ), 'boxes' ),
			'toaew-menu--m-' . toaew_css_choice( $settings['mobile_tabs'] ?? 'scroll', array( 'scroll', 'wrap', 'dropdown' ), 'scroll' ),
			'toaew-menu--a-' . toaew_css_choice( (string) $this->toaew_renamed_setting( $settings, 'dish_animation', 'animation' ), array( 'slide', 'fade', 'none' ), 'slide' ),
			'toaew-menu--tags-' . toaew_css_choice( $settings['tag_style'] ?? 'soft', array( 'soft', 'outline', 'solid', 'text' ), 'soft' ),
			'toaew-menu--price-' . toaew_css_choice( $settings['price_place'] ?? 'end', array( 'end', 'below' ), 'end' ),
		);
		if ( 'yes' === $this->toaew_renamed_setting( $settings, 'tabs_sticky', 'sticky' ) && $navs ) {
			$classes[] = 'toaew-menu--sticky';
		}
		if ( 'tabs' === $layout && 'yes' === ( $settings['cat_heads'] ?? '' ) ) {
			$classes[] = 'toaew-menu--heads';
		}
		if ( -1 === $start && 'tabs' === $layout ) {
			$classes[] = 'is-all';
		}

		$data = array(
			'layout' => $layout,
			'multi'  => 'yes' === ( $settings['accordion_multi'] ?? '' ),
		);

		$heading = trim( (string) ( $settings['heading'] ?? '' ) );
		$h_tag   = toaew_heading_tag( $settings['heading_tag'] ?? 'h2', 'h2' );
		$c_tag   = toaew_heading_tag( $settings['cat_tag'] ?? 'h3', 'h3' );
		$keys    = array();
		foreach ( $groups as $index => $group ) {
			$id             = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $group['cat']['cat_id'] ?? '' ) );
			$keys[ $index ] = '' !== $id ? $id : $uid . '-cat-' . ( $index + 1 );
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-settings="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
			<div class="toaew-menu__inner">
				<?php if ( '' !== $heading || ! empty( $settings['intro'] ) ) : ?>
					<div class="toaew-menu__header">
						<?php if ( '' !== $heading ) : ?>
							<<?php echo esc_attr( $h_tag ); ?> class="toaew-menu__heading"><?php echo esc_html( $heading ); ?></<?php echo esc_attr( $h_tag ); ?>>
						<?php endif; ?>
						<?php if ( ! empty( $settings['intro'] ) ) : ?>
							<div class="toaew-menu__intro"><?php echo wp_kses_post( wpautop( (string) $settings['intro'] ) ); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( 'yes' === ( $settings['search'] ?? '' ) ) : ?>
					<div class="toaew-menu__tools">
						<input type="search" class="toaew-menu__search" placeholder="<?php echo esc_attr( (string) ( $settings['search_placeholder'] ?? '' ) ); ?>" aria-label="<?php echo esc_attr( '' !== trim( (string) ( $settings['search_placeholder'] ?? '' ) ) ? (string) $settings['search_placeholder'] : __( 'Search the menu', 'techoven-aew' ) ); ?>">
					</div>
				<?php endif; ?>

				<?php
				if ( $navs ) {
					$this->toaew_nav( $groups, $keys, $uid, $layout, $start, $all, $settings );
				}
				?>

				<div class="toaew-menu__cats">
					<?php foreach ( $groups as $index => $group ) : ?>
						<?php $this->toaew_category( $group, $index, $keys[ $index ], $uid, $layout, $start, $navs, $c_tag, $settings ); ?>
					<?php endforeach; ?>
				</div>

				<?php if ( 'yes' === ( $settings['search'] ?? '' ) ) : ?>
					<p class="toaew-menu__empty toaew-menu__no-results" hidden><?php echo esc_html( (string) ( $settings['no_results'] ?? '' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Settings of the widget being rendered (for the dish printer).
	 *
	 * @var array
	 */
	private $toaew_render_settings = array();

	/**
	 * Print the tabs / jump links (and the phone dropdown).
	 *
	 * @param array  $groups   Categories.
	 * @param array  $keys     Category element IDs.
	 * @param string $uid      Widget ID prefix.
	 * @param string $layout   Layout.
	 * @param int    $start    Active category (-1 = all).
	 * @param bool   $all      With an "All" tab.
	 * @param array  $settings Settings.
	 * @return void
	 */
	private function toaew_nav( array $groups, array $keys, $uid, $layout, $start, $all, array $settings ) {
		$is_tabs = 'tabs' === $layout;
		$icons   = 'yes' === ( $settings['tab_icons'] ?? 'yes' );
		$counts  = 'yes' === ( $settings['tab_counts'] ?? '' );
		$entries = array();

		if ( $all ) {
			$total = 0;
			foreach ( $groups as $group ) {
				$total += count( $group['items'] );
			}
			$entries[] = array( 'all', '' !== trim( (string) ( $settings['all_label'] ?? '' ) ) ? (string) $settings['all_label'] : __( 'All', 'techoven-aew' ), null, $total, -1 );
		}
		foreach ( $groups as $index => $group ) {
			$entries[] = array( (string) $index, (string) ( $group['cat']['cat_name'] ?? '' ), $group['cat']['cat_icon'] ?? null, count( $group['items'] ), $index );
		}
		?>
		<div class="toaew-menu__nav-wrap">
			<div class="toaew-menu__nav"<?php echo $is_tabs ? ' role="tablist"' : ''; ?>>
				<?php foreach ( $entries as $entry ) : ?>
					<?php
					$active = $entry[4] === $start;
					$tag    = $is_tabs ? 'button' : 'a';
					?>
					<<?php echo esc_attr( $tag ); ?> class="toaew-menu__tab<?php echo $active ? ' is-active' : ''; ?>" data-key="<?php echo esc_attr( $entry[0] ); ?>"
						<?php if ( $is_tabs ) : ?>
							type="button" role="tab" id="<?php echo esc_attr( $uid . '-tab-' . $entry[0] ); ?>" aria-selected="<?php echo $active ? 'true' : 'false'; ?>" tabindex="<?php echo $active ? '0' : '-1'; ?>"<?php echo 'all' !== $entry[0] ? ' aria-controls="' . esc_attr( $keys[ (int) $entry[0] ] ) . '"' : ''; ?>
						<?php else : ?>
							href="#<?php echo esc_attr( $keys[ (int) $entry[0] ] ); ?>"
						<?php endif; ?>
					>
						<?php if ( $icons && is_array( $entry[2] ) && ! empty( $entry[2]['value'] ) ) : ?>
							<span class="toaew-menu__tab-icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $entry[2], array( 'aria-hidden' => 'true' ) ); ?></span>
						<?php endif; ?>
						<span><?php echo esc_html( $entry[1] ); ?></span>
						<?php if ( $counts ) : ?>
							<span class="toaew-menu__count"><?php echo (int) $entry[3]; ?></span>
						<?php endif; ?>
					</<?php echo esc_attr( $tag ); ?>>
				<?php endforeach; ?>
			</div>
			<?php if ( 'dropdown' === ( $settings['mobile_tabs'] ?? 'scroll' ) ) : ?>
				<select class="toaew-menu__select" aria-label="<?php esc_attr_e( 'Choose a category', 'techoven-aew' ); ?>">
					<?php foreach ( $entries as $entry ) : ?>
						<option value="<?php echo esc_attr( $entry[0] ); ?>"<?php selected( $entry[4] === $start ); ?>><?php echo esc_html( $entry[1] ); ?></option>
					<?php endforeach; ?>
				</select>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Print one category with its dishes.
	 *
	 * @param array  $group    Category and dishes.
	 * @param int    $index    Category index.
	 * @param string $key      Category element ID.
	 * @param string $uid      Widget ID prefix.
	 * @param string $layout   Layout.
	 * @param int    $start    Active category (-1 = all / none).
	 * @param bool   $navs     Tabs or jump links are shown.
	 * @param string $c_tag    Category name tag.
	 * @param array  $settings Settings.
	 * @return void
	 */
	private function toaew_category( array $group, $index, $key, $uid, $layout, $start, $navs, $c_tag, array $settings ) {
		$cat     = $group['cat'];
		$name    = trim( (string) ( $cat['cat_name'] ?? '' ) );
		$desc    = trim( (string) ( $cat['cat_desc'] ?? '' ) );
		$open    = 'stacked' === $layout || ( 'tabs' === $layout && ( -1 === $start || $index === $start || ! $navs ) ) || ( 'accordion' === $layout && $index === $start );
		$body_id = $uid . '-body-' . ( $index + 1 );
		$attrs   = 'class="toaew-menu__cat' . ( $open ? ' is-open' : '' ) . '" id="' . esc_attr( $key ) . '" data-index="' . (int) $index . '"';

		if ( 'tabs' === $layout && $navs ) {
			$attrs .= ' role="tabpanel" aria-labelledby="' . esc_attr( $uid . '-tab-' . $index ) . '"';
			$attrs .= $open ? '' : ' hidden';
		}
		?>
		<section <?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
			<?php if ( null !== $cat && ( '' !== $name || '' !== $desc ) ) : ?>
				<div class="toaew-menu__cat-head">
					<<?php echo esc_attr( $c_tag ); ?> class="toaew-menu__cat-title">
						<?php if ( 'accordion' === $layout ) : ?>
							<button type="button" class="toaew-menu__acc" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $body_id ); ?>">
								<?php $this->toaew_cat_name( $cat, $name ); ?>
								<svg class="toaew-menu__chevron" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg>
							</button>
						<?php else : ?>
							<?php $this->toaew_cat_name( $cat, $name ); ?>
						<?php endif; ?>
					</<?php echo esc_attr( $c_tag ); ?>>
					<?php if ( '' !== $desc ) : ?>
						<p class="toaew-menu__cat-desc"><?php echo esc_html( $desc ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="toaew-menu__body" id="<?php echo esc_attr( $body_id ); ?>"<?php echo 'accordion' === $layout && ! $open ? ' inert' : ''; ?>>
				<div class="toaew-menu__collapse">
					<?php if ( $group['items'] ) : ?>
						<div class="toaew-menu__items">
							<?php
							foreach ( $group['items'] as $position => $item ) {
								$this->toaew_dish( $item, $index . '_' . $position, $position );
							}
							?>
						</div>
					<?php else : ?>
						<p class="toaew-menu__empty"><?php echo esc_html( (string) ( $settings['empty_text'] ?? '' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}

	/**
	 * Category name with its icon.
	 *
	 * @param array  $cat  Category row.
	 * @param string $name Name.
	 * @return void
	 */
	private function toaew_cat_name( array $cat, $name ) {
		?>
		<span class="toaew-menu__cat-name">
			<?php if ( ! empty( $cat['cat_icon']['value'] ) ) : ?>
				<span class="toaew-menu__cat-icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $cat['cat_icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
			<?php endif; ?>
			<span><?php echo esc_html( $name ); ?></span>
		</span>
		<?php
	}

	/**
	 * Price with the widget's prefix and suffix.
	 *
	 * @param string $price Price as typed.
	 * @return string Escaped HTML.
	 */
	private function toaew_price( $price ) {
		$settings = $this->toaew_render_settings;
		return esc_html( (string) ( $settings['price_prefix'] ?? '' ) . $price . (string) ( $settings['price_suffix'] ?? '' ) );
	}

	/**
	 * Print one dish.
	 *
	 * @param array      $item     Dish row.
	 * @param string     $key      Unique render key.
	 * @param int        $position Position in its category (for the stagger).
	 * @return void
	 */
	private function toaew_dish( array $item, $key, $position ) {
		$settings = $this->toaew_render_settings;
		$name     = trim( (string) ( $item['name'] ?? '' ) );
		$price    = trim( (string) ( $item['price'] ?? '' ) );
		$old      = trim( (string) ( $item['old_price'] ?? '' ) );
		$desc     = 'yes' === ( $settings['show_desc'] ?? 'yes' ) ? trim( (string) ( $item['desc'] ?? '' ) ) : '';
		$tags     = 'yes' === ( $settings['show_tags'] ?? 'yes' ) ? array_filter( array_map( 'trim', explode( ',', (string) ( $item['tags'] ?? '' ) ) ) ) : array();
		$variants = self::toaew_variants( $item['variants'] ?? '' );
		$featured = 'yes' === ( $item['featured'] ?? '' );
		$sold     = 'yes' === ( $item['sold_out'] ?? '' );
		$image    = 'yes' === ( $settings['show_images'] ?? 'yes' ) ? $this->toaew_image_html( $item['image'] ?? array(), toaew_css_choice( $settings['image_size'] ?? 'medium', array( 'thumbnail', 'medium', 'medium_large', 'large', 'full' ), 'medium' ), array( 'class' => 'toaew-menu__img' ) ) : '';
		$n_tag    = toaew_heading_tag( $settings['name_tag'] ?? 'h4', 'h4' );
		$id       = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $item['item_id'] ?? '' ) );
		$classes  = 'toaew-menu__item elementor-repeater-item-' . sanitize_html_class( $item['_id'] ?? $key )
			. ( $featured ? ' is-featured' : '' )
			. ( $sold ? ' is-sold-out' : '' )
			. ( '' !== $image ? ' has-image' : '' );
		$extra    = toaew_sanitize_class_list( (string) ( $item['item_class'] ?? '' ) );
		$classes .= '' !== $extra ? ' ' . $extra : '';
		$link_key = 'dish_link_' . $key;
		$has_link = ! empty( $item['link']['url'] );

		if ( $has_link ) {
			$this->add_link_attributes( $link_key, $item['link'] );
			$this->add_render_attribute( $link_key, 'class', 'toaew-menu__link' );
		}
		?>
		<article class="<?php echo esc_attr( $classes ); ?>" style="--i:<?php echo (int) $position; ?>"<?php echo '' !== $id ? ' id="' . esc_attr( $id ) . '"' : ''; ?>>
			<?php if ( '' !== $image ) : ?>
				<div class="toaew-menu__media"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
			<?php endif; ?>
			<div class="toaew-menu__main">
				<?php if ( $featured || $sold ) : ?>
					<div class="toaew-menu__badges">
						<?php if ( $featured && '' !== trim( (string) ( $item['featured_label'] ?? '' ) ) ) : ?>
							<span class="toaew-menu__badge toaew-menu__badge--feat"><?php echo esc_html( (string) $item['featured_label'] ); ?></span>
						<?php endif; ?>
						<?php if ( $sold && '' !== trim( (string) ( $settings['sold_label'] ?? '' ) ) ) : ?>
							<span class="toaew-menu__badge toaew-menu__badge--sold"><?php echo esc_html( (string) $settings['sold_label'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="toaew-menu__top">
					<<?php echo esc_attr( $n_tag ); ?> class="toaew-menu__name">
						<?php if ( $has_link ) : ?>
							<a <?php $this->print_render_attribute_string( $link_key ); ?>><?php echo esc_html( $name ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $name ); ?>
						<?php endif; ?>
					</<?php echo esc_attr( $n_tag ); ?>>
					<?php if ( '' !== $price ) : ?>
						<span class="toaew-menu__leader" aria-hidden="true"></span>
						<span class="toaew-menu__price">
							<?php if ( '' !== $old ) : ?>
								<del class="toaew-menu__old"><?php echo $this->toaew_price( $old ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_price(). ?></del>
							<?php endif; ?>
							<?php echo $this->toaew_price( $price ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_price(). ?>
						</span>
					<?php endif; ?>
				</div>
				<?php if ( '' !== $desc ) : ?>
					<p class="toaew-menu__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
				<?php if ( $variants ) : ?>
					<ul class="toaew-menu__variants">
						<?php foreach ( $variants as $variant ) : ?>
							<li><span><?php echo esc_html( $variant[0] ); ?></span><?php if ( '' !== $variant[1] ) : ?><span class="toaew-menu__variant-price"><?php echo $this->toaew_price( $variant[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_price(). ?></span><?php endif; ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $tags ) : ?>
					<ul class="toaew-menu__tags">
						<?php foreach ( $tags as $tag ) : ?>
							<li class="toaew-menu__tag"><?php echo esc_html( $tag ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
}
