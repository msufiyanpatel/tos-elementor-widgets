<?php
/**
 * Widget: TOS Infinite Canvas
 *
 * An endless field of image tiles visitors drag in any direction with
 * momentum. Tiles are virtualised (only those near the viewport exist and
 * are recycled while panning). Items are also printed once as a real list
 * for screen readers / keyboard users: focusing an item pans the canvas to
 * it. Tablet / mobile: draggable, a horizontal swipe row, or a plain grid.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Infinite Canvas widget.
 */
class TOAEW_Widget_Infinite_Canvas extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'infinite-canvas';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-infinite-canvas';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Infinite Canvas', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'gallery', 'infinite', 'canvas', 'drag', 'grid', 'portfolio', 'projects', 'pan', 'tos' );
	}

	/**
	 * Default items.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_defaults() {
		$titles = array(
			array( 'Harbour Studio', 'Branding' ),
			array( 'North Light', 'Photography' ),
			array( 'Field Notes', 'Editorial' ),
			array( 'Calm Water', 'Campaign' ),
			array( 'Stone & Salt', 'Packaging' ),
			array( 'Open Route', 'Web design' ),
			array( 'Blue Hour', 'Film' ),
			array( 'Paper Trail', 'Print' ),
			array( 'Second Wind', 'Product' ),
			array( 'Quiet Form', 'Interior' ),
			array( 'Tidal', 'Identity' ),
			array( 'Long Table', 'Hospitality' ),
		);
		$sizes  = array( 'l', 'm', 's', 'm', 'l', 's', 'm', 'l', 's', 'm', 'l', 's' );

		$out = array();
		foreach ( $titles as $i => $t ) {
			$out[] = array(
				'image'    => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'title'    => $t[0],
				'category' => $t[1],
				'size'     => $sizes[ $i ],
			);
		}
		return $out;
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_items();
		$this->toaew_content_posts();
		$this->toaew_content_canvas();
		$this->toaew_content_interaction();
		$this->toaew_content_overlay();
		$this->toaew_content_mobile();
		$this->toaew_style_canvas();
		$this->toaew_style_tiles();
		$this->toaew_style_captions();
		$this->toaew_style_overlay();
		$this->toaew_style_detail();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'tile' => array( 'type' => 'box', 'label' => esc_html__( 'Tiles', 'techoven-aew' ), 'selector' => '.toaew-icanvas__tile' ),
				'img' => array( 'type' => 'image', 'label' => esc_html__( 'Tile Images', 'techoven-aew' ), 'selector' => '.toaew-icanvas__img-el', 'hover' => '.toaew-icanvas__tile:hover .toaew-icanvas__img-el', 'size' => false ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Tile Title', 'techoven-aew' ), 'selector' => '.toaew-icanvas__title', 'typo' => false ),
				'cat' => array( 'type' => 'text', 'label' => esc_html__( 'Tile Category', 'techoven-aew' ), 'selector' => '.toaew-icanvas__cat', 'typo' => false, 'box' => true ),
				'overlay' => array( 'type' => 'box', 'label' => esc_html__( 'Overlay Box', 'techoven-aew' ), 'selector' => '.toaew-icanvas__o-inner', 'width' => true ),
				'obtn' => array( 'type' => 'button', 'label' => esc_html__( 'Overlay Button', 'techoven-aew' ), 'selector' => '.toaew-icanvas__o-btn' ),
				'dialog' => array( 'type' => 'box', 'label' => esc_html__( 'Detail Window', 'techoven-aew' ), 'selector' => '.toaew-icanvas__dialog', 'width' => true ),
				'dbtn' => array( 'type' => 'button', 'label' => esc_html__( 'Detail Button', 'techoven-aew' ), 'selector' => '.toaew-icanvas__d-btn' ),
			)
		);
	}

	/**
	 * Items.
	 *
	 * @return void
	 */
	private function toaew_content_items() {
		$this->start_controls_section( 'section_items', array( 'label' => esc_html__( 'Items', 'techoven-aew' ) ) );

		TOAEW_Query::add_source_control( $this );

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Title', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Project title', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'category',
			array(
				'label'   => esc_html__( 'Category', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'size',
			array(
				'label'   => esc_html__( 'Tile Size', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'm',
				'options' => array(
					's' => esc_html__( 'Small', 'techoven-aew' ),
					'm' => esc_html__( 'Medium', 'techoven-aew' ),
					'l' => esc_html__( 'Large', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link', 'techoven-aew' ),
				'description' => esc_html__( 'Used when "Click Opens" is set to Link, and as the detail view button.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Detail Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'button',
			array(
				'label'   => esc_html__( 'Detail Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => $this->toaew_defaults(),
				'condition'   => array( 'source' => 'manual' ),
			)
		);

		$this->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label (screen readers)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Projects', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Posts source: query + field mapping.
	 *
	 * @return void
	 */
	private function toaew_content_posts() {
		TOAEW_Query::add_query_controls( $this, 'q_', array( 'source' => 'posts' ), 12 );

		$this->start_controls_section(
			'section_post_fields',
			array(
				'label'     => esc_html__( 'Post Fields', 'techoven-aew' ),
				'condition' => array( 'source' => 'posts' ),
			)
		);

		$this->add_control(
			'd_cat_tax',
			array(
				'label'   => esc_html__( 'Category From', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'category',
				'options' => TOAEW_Query::taxonomy_options(),
			)
		);

		$this->add_control(
			'd_text',
			array(
				'label'     => esc_html__( 'Detail Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'excerpt',
				'options'   => array(
					'excerpt' => esc_html__( 'Excerpt', 'techoven-aew' ),
					'field' => esc_html__( 'Custom field', 'techoven-aew' ),
					'none' => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'd_text_field',
			array(
				'label'     => esc_html__( 'Field Key', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '',
				'ai'        => array( 'active' => false ),
				'condition' => array( 'd_text' => 'field' ),
			)
		);

		$this->add_control(
			'd_button',
			array(
				'label'     => esc_html__( 'Detail Button', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Read more', 'techoven-aew' ),
				'ai'        => array( 'active' => false ),
			)
		);

		$this->add_control(
			'd_sizes',
			array(
				'label'     => esc_html__( 'Tile Sizes', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'pattern',
				'options'   => array(
					'pattern' => esc_html__( 'Mixed pattern', 'techoven-aew' ),
					's' => esc_html__( 'All small', 'techoven-aew' ),
					'm' => esc_html__( 'All medium', 'techoven-aew' ),
					'l' => esc_html__( 'All large', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Map posts into the items structure.
	 *
	 * @param array $s Settings.
	 * @return array
	 */
	protected function toaew_post_items( array $s ) {
		$pattern = array( 'l', 'm', 's', 'm', 'l', 's', 'm' );
		$mode    = toaew_css_choice( $s['d_sizes'] ?? 'pattern', array( 'pattern', 's', 'm', 'l' ), 'pattern' );
		$items   = array();
		foreach ( TOAEW_Query::post_ids( $s ) as $i => $id ) {
			$text = (string) ( $s['d_text'] ?? 'excerpt' );
			$items[] = array(
				'image'    => TOAEW_Query::thumb( $id ),
				'title'    => get_the_title( $id ),
				'category' => TOAEW_Query::first_term( $id, (string) ( $s['d_cat_tax'] ?? 'category' ) ),
				'link'     => array( 'url' => get_permalink( $id ) ),
				'text'     => 'excerpt' === $text ? TOAEW_Query::excerpt( $id, 40 ) : ( 'field' === $text ? TOAEW_Query::field( $id, $s['d_text_field'] ?? '' ) : '' ),
				'button'   => (string) ( $s['d_button'] ?? '' ),
				'size'     => 'pattern' === $mode ? $pattern[ $i % 7 ] : $mode,
			);
		}
		return $items;
	}

	/**
	 * Canvas layout.
	 *
	 * @return void
	 */
	private function toaew_content_canvas() {
		$this->start_controls_section( 'section_canvas', array( 'label' => esc_html__( 'Canvas', 'techoven-aew' ) ) );

		$this->add_responsive_control(
			'height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'vh', 'px' ),
				'range'          => array(
					'vh' => array( 'min' => 30, 'max' => 100 ),
					'px' => array( 'min' => 280, 'max' => 1400 ),
				),
				'default'        => array( 'unit' => 'vh', 'size' => 90 ),
				'mobile_default' => array( 'unit' => 'vh', 'size' => 70 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-h: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'tile_width',
			array(
				'label'          => esc_html__( 'Tile Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 100, 'max' => 600 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 300 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 240 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 170 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-w: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'          => esc_html__( 'Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 60 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 28 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'ratio',
			array(
				'label'     => esc_html__( 'Image Shape', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '1.25',
				'options'   => array(
					'0.5625' => '16:9',
					'0.75'   => '4:3',
					'1'      => '1:1',
					'1.25'   => '4:5',
					'1.5'    => '2:3',
				),
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-ratio: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'stagger',
			array(
				'label'       => esc_html__( 'Column Offset', 'techoven-aew' ),
				'description' => esc_html__( 'Every other column shifts down, for a scattered look.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'default'     => array( 'unit' => '%', 'size' => 45 ),
			)
		);

		$this->add_control(
			'drift',
			array(
				'label'        => esc_html__( 'Drift When Idle', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'drift_speed',
			array(
				'label'     => esc_html__( 'Drift Speed (px per second)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 18,
				'min'       => 2,
				'max'       => 200,
				'condition' => array( 'drift' => 'yes' ),
			)
		);

		$this->add_control(
			'drift_dir',
			array(
				'label'     => esc_html__( 'Drift Direction', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'up-left',
				'options'   => array(
					'left'    => esc_html__( 'Left', 'techoven-aew' ),
					'right'   => esc_html__( 'Right', 'techoven-aew' ),
					'up'      => esc_html__( 'Up', 'techoven-aew' ),
					'down'    => esc_html__( 'Down', 'techoven-aew' ),
					'up-left' => esc_html__( 'Diagonal', 'techoven-aew' ),
				),
				'condition' => array( 'drift' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Interaction.
	 *
	 * @return void
	 */
	private function toaew_content_interaction() {
		$this->start_controls_section( 'section_interaction', array( 'label' => esc_html__( 'Interaction', 'techoven-aew' ) ) );

		$this->add_control(
			'click',
			array(
				'label'   => esc_html__( 'Click Opens', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'detail',
				'options' => array(
					'detail' => esc_html__( 'Detail view (image, text, button)', 'techoven-aew' ),
					'link'   => esc_html__( 'The item\'s link', 'techoven-aew' ),
					'none'   => esc_html__( 'Nothing', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'friction',
			array(
				'label'       => esc_html__( 'Momentum', 'techoven-aew' ),
				'description' => esc_html__( 'How long the canvas glides after a throw.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 0.98, 'step' => 0.01 ) ),
				'default'     => array( 'size' => 0.93 ),
			)
		);

		$this->add_control(
			'skew',
			array(
				'label'       => esc_html__( 'Tilt While Moving', 'techoven-aew' ),
				'description' => esc_html__( 'Tiles lean in the direction of movement. 0 = off.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 12, 'step' => 0.5 ) ),
				'default'     => array( 'size' => 4 ),
			)
		);

		$this->add_control(
			'wheel',
			array(
				'label'       => esc_html__( 'Mouse Wheel / Trackpad Moves Canvas', 'techoven-aew' ),
				'description' => esc_html__( 'Off keeps the wheel scrolling the page, which most visitors expect.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Overlay.
	 *
	 * @return void
	 */
	private function toaew_content_overlay() {
		$this->start_controls_section( 'section_overlay', array( 'label' => esc_html__( 'Fixed Overlay', 'techoven-aew' ) ) );

		$this->add_control(
			'o_heading',
			array(
				'label'   => esc_html__( 'Heading', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Selected work', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'o_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'o_text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Drag to explore', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'o_button',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'o_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'o_button!' => '' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tablet & mobile.
	 *
	 * @return void
	 */
	private function toaew_content_mobile() {
		$this->start_controls_section( 'section_mobile', array( 'label' => esc_html__( 'Tablet & Mobile', 'techoven-aew' ) ) );

		$modes = array(
			'inherit'    => esc_html__( 'Same as larger screen', 'techoven-aew' ),
			'drag'       => esc_html__( 'Draggable canvas', 'techoven-aew' ),
			'horizontal' => esc_html__( 'Horizontal swipe row', 'techoven-aew' ),
			'grid'       => esc_html__( 'Grid with "Show more"', 'techoven-aew' ),
		);

		$this->add_control(
			'tablet_mode',
			array(
				'label'   => esc_html__( 'Tablet', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inherit',
				'options' => $modes,
			)
		);

		$this->add_control(
			'mobile_mode',
			array(
				'label'   => esc_html__( 'Mobile', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inherit',
				'options' => $modes,
			)
		);

		$this->add_control(
			'touch_pan_y',
			array(
				'label'        => esc_html__( 'Vertical Swipe Scrolls The Page', 'techoven-aew' ),
				'description'  => esc_html__( 'On touch screens the canvas then moves sideways only, so visitors never get stuck inside it.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'grid_columns',
			array(
				'label'          => esc_html__( 'Grid Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '3',
				'mobile_default' => '2',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-cols: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'grid_limit',
			array(
				'label'       => esc_html__( 'Grid: Show First', 'techoven-aew' ),
				'description' => esc_html__( '0 = show all.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 6,
				'min'         => 0,
				'max'         => 100,
			)
		);

		$this->add_control(
			'more_label',
			array(
				'label'   => esc_html__( '"Show More" Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Show more', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Canvas style.
	 *
	 * @return void
	 */
	private function toaew_style_canvas() {
		$this->start_controls_section(
			'section_style_canvas',
			array(
				'label' => esc_html__( 'Canvas', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'canvas_bg',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .toaew-icanvas__viewport',
			)
		);

		$this->add_responsive_control(
			'canvas_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array( '{{WRAPPER}} .toaew-icanvas__viewport' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'edge_fade',
			array(
				'label'        => esc_html__( 'Fade Edges', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tile style.
	 *
	 * @return void
	 */
	private function toaew_style_tiles() {
		$this->start_controls_section(
			'section_style_tiles',
			array(
				'label' => esc_html__( 'Tiles', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'tile_radius',
			array(
				'label'      => esc_html__( 'Image Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 10 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'tile_shadow',
				'selector' => '{{WRAPPER}} .toaew-icanvas__img',
			)
		);

		$this->add_control(
			'hover_effect',
			array(
				'label'   => esc_html__( 'Hover', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'lift-dim',
				'options' => array(
					'lift-dim' => esc_html__( 'Lift + dim the others', 'techoven-aew' ),
					'lift'     => esc_html__( 'Lift', 'techoven-aew' ),
					'zoom'     => esc_html__( 'Zoom image', 'techoven-aew' ),
					'none'     => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'grayscale',
			array(
				'label'        => esc_html__( 'Black & White Until Hover', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Caption style.
	 *
	 * @return void
	 */
	private function toaew_style_captions() {
		$this->start_controls_section(
			'section_style_captions',
			array(
				'label' => esc_html__( 'Captions', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'caption_position',
			array(
				'label'   => esc_html__( 'Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'below',
				'options' => array(
					'below' => esc_html__( 'Below the image', 'techoven-aew' ),
					'hover' => esc_html__( 'Over the image, on hover', 'techoven-aew' ),
					'none'  => esc_html__( 'Hidden', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-title: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-icanvas__title', array( 'weight' => '600', 'size' => 15, 'size_mobile' => 13 ) );

		$this->add_control(
			'cat_color',
			array(
				'label'     => esc_html__( 'Category Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=secondary' ),
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-cat: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'cat_typography', esc_html__( 'Category Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-icanvas__cat', array( 'size' => 13, 'size_mobile' => 12 ) );

		$this->end_controls_section();
	}

	/**
	 * Overlay style.
	 *
	 * @return void
	 */
	private function toaew_style_overlay() {
		$this->start_controls_section(
			'section_style_overlay',
			array(
				'label' => esc_html__( 'Fixed Overlay', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'o_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-icanvas__overlay'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .toaew-icanvas__o-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'o_heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-icanvas__o-heading', array( 'weight' => '800', 'size' => 64, 'size_tablet' => 48, 'size_mobile' => 34, 'line_height' => 1 ) );
		$this->toaew_typography( 'o_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-icanvas__o-text', array( 'size' => 14, 'transform' => 'uppercase', 'spacing' => 0.14 ) );

		$this->add_control(
			'o_backdrop',
			array(
				'label'        => esc_html__( 'Soft Backdrop Behind Text', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'o_btn_bg',
			array(
				'label'     => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-btn-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'o_btn_color',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-btn-color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Detail dialog style.
	 *
	 * @return void
	 */
	private function toaew_style_detail() {
		$this->start_controls_section(
			'section_style_detail',
			array(
				'label' => esc_html__( 'Detail View', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'd_bg',
			array(
				'label'     => esc_html__( 'Panel Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-d-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'd_text',
			array(
				'label'     => esc_html__( 'Panel Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-d-text: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'd_backdrop',
			array(
				'label'     => esc_html__( 'Backdrop', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(10,10,10,0.7)',
				'selectors' => array( '{{WRAPPER}} .toaew-icanvas' => '--toaew-ic-d-backdrop: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'd_title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-icanvas__d-title', array( 'weight' => '700', 'size' => 28, 'size_mobile' => 22 ) );
		$this->toaew_typography( 'd_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-icanvas__d-text', array( 'size' => 16, 'line_height' => 1.6 ) );

		$this->end_controls_section();
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = array_values(
			array_filter(
				'posts' === ( $s['source'] ?? 'manual' ) ? $this->toaew_post_items( $s ) : ( is_array( $s['items'] ?? null ) ? $s['items'] : array() ),
				function ( $item ) {
					return '' !== $this->toaew_image_url( $item['image'] ?? array(), 'medium_large' );
				}
			)
		);

		if ( empty( $items ) ) {
			return;
		}

		$modes  = array( 'inherit', 'drag', 'horizontal', 'grid' );
		$dirs   = array(
			'left'    => array( -1, 0 ),
			'right'   => array( 1, 0 ),
			'up'      => array( 0, -1 ),
			'down'    => array( 0, 1 ),
			'up-left' => array( -0.8, -0.6 ),
		);
		$dir    = $dirs[ $s['drift_dir'] ?? 'up-left' ] ?? $dirs['up-left'];
		$click  = toaew_css_choice( $s['click'] ?? 'detail', array( 'detail', 'link', 'none' ), 'detail' );
		$config = array(
			'tablet'    => toaew_css_choice( $s['tablet_mode'] ?? 'inherit', $modes, 'inherit' ),
			'mobile'    => toaew_css_choice( $s['mobile_mode'] ?? 'inherit', $modes, 'inherit' ),
			'stagger'   => max( 0, min( 100, (float) ( $s['stagger']['size'] ?? 45 ) ) ) / 100,
			'drift'     => 'yes' === ( $s['drift'] ?? 'yes' ) ? max( 2, min( 200, (float) ( $s['drift_speed'] ?? 18 ) ) ) : 0,
			'dir'       => $dir,
			'friction'  => max( 0, min( 0.98, (float) ( $s['friction']['size'] ?? 0.93 ) ) ),
			'skew'      => max( 0, min( 12, (float) ( $s['skew']['size'] ?? 4 ) ) ),
			'wheel'     => 'yes' === ( $s['wheel'] ?? '' ),
			'panY'      => 'yes' === ( $s['touch_pan_y'] ?? 'yes' ),
			'click'     => $click,
			'gridLimit' => max( 0, (int) ( $s['grid_limit'] ?? 6 ) ),
		);

		$classes = array(
			'toaew-icanvas',
			'toaew-icanvas--hover-' . toaew_css_choice( $s['hover_effect'] ?? 'lift-dim', array( 'lift-dim', 'lift', 'zoom', 'none' ), 'lift-dim' ),
			'toaew-icanvas--caption-' . toaew_css_choice( $s['caption_position'] ?? 'below', array( 'below', 'hover', 'none' ), 'below' ),
		);
		if ( 'yes' === ( $s['edge_fade'] ?? 'yes' ) ) {
			$classes[] = 'has-fade';
		}
		if ( 'yes' === ( $s['grayscale'] ?? '' ) ) {
			$classes[] = 'is-gray';
		}
		if ( 'yes' === ( $s['o_backdrop'] ?? 'yes' ) ) {
			$classes[] = 'has-o-backdrop';
		}

		$o_tag = toaew_heading_tag( $s['o_tag'] ?? 'h2', 'h2' );
		$has_o = ! empty( $s['o_heading'] ) || ! empty( $s['o_text'] ) || ! empty( $s['o_button'] );
		if ( ! empty( $s['o_button'] ) && ! empty( $s['o_link']['url'] ) ) {
			$this->add_link_attributes( 'o_link', $s['o_link'] );
		}
		$uid = 'toaew-ic-' . $this->get_id();
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-mode="grid">
			<div class="toaew-icanvas__viewport" aria-hidden="true">
				<div class="toaew-icanvas__plane"></div>
			</div>

			<ul class="toaew-icanvas__list" id="<?php echo esc_attr( $uid ); ?>" aria-label="<?php echo esc_attr( $s['label'] ?? '' ); ?>">
				<?php foreach ( $items as $i => $item ) : ?>
					<?php
					$img       = $this->toaew_image_html( $item['image'] ?? array(), 'medium_large', array( 'class' => 'toaew-icanvas__img-el', 'alt' => (string) ( $item['title'] ?? '' ) ) );
					$full      = $this->toaew_image_url( $item['image'] ?? array(), 'large' );
					$link_key  = 'ic_link_' . $i;
					$btn_key   = 'ic_btn_' . $i;
					$has_link  = ! empty( $item['link']['url'] );
					$size      = toaew_css_choice( $item['size'] ?? 'm', array( 's', 'm', 'l' ), 'm' );
					$is_link   = 'link' === $click && $has_link;
					$is_detail = 'detail' === $click;
					if ( $is_link ) {
						$this->add_link_attributes( $link_key, $item['link'] );
					}
					if ( $has_link && ! empty( $item['button'] ) ) {
						$this->add_link_attributes( $btn_key, $item['link'] );
					}
					?>
					<li class="toaew-icanvas__item toaew-icanvas__item--<?php echo esc_attr( $size ); ?>" data-index="<?php echo (int) $i; ?>">
						<?php if ( $is_link ) : ?>
							<a class="toaew-icanvas__tile" <?php $this->print_render_attribute_string( $link_key ); ?>>
						<?php elseif ( $is_detail ) : ?>
							<button type="button" class="toaew-icanvas__tile" aria-haspopup="dialog">
						<?php else : ?>
							<div class="toaew-icanvas__tile">
						<?php endif; ?>
							<span class="toaew-icanvas__img"><?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></span>
							<?php if ( ! empty( $item['title'] ) || ! empty( $item['category'] ) ) : ?>
								<span class="toaew-icanvas__caption">
									<?php if ( ! empty( $item['title'] ) ) : ?>
										<span class="toaew-icanvas__title"><?php echo esc_html( $item['title'] ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $item['category'] ) ) : ?>
										<span class="toaew-icanvas__cat"><?php echo esc_html( $item['category'] ); ?></span>
									<?php endif; ?>
								</span>
							<?php endif; ?>
						<?php if ( $is_link ) : ?>
							</a>
						<?php elseif ( $is_detail ) : ?>
							</button>
						<?php else : ?>
							</div>
						<?php endif; ?>

						<?php if ( $is_detail ) : ?>
							<template class="toaew-icanvas__detail-tpl">
								<?php if ( $full ) : ?>
									<img class="toaew-icanvas__d-img" src="<?php echo esc_url( $full ); ?>" alt="<?php echo esc_attr( $item['title'] ?? '' ); ?>">
								<?php endif; ?>
								<div class="toaew-icanvas__d-body">
									<?php if ( ! empty( $item['category'] ) ) : ?>
										<p class="toaew-icanvas__d-cat"><?php echo esc_html( $item['category'] ); ?></p>
									<?php endif; ?>
									<?php if ( ! empty( $item['title'] ) ) : ?>
										<h3 class="toaew-icanvas__d-title"><?php echo esc_html( $item['title'] ); ?></h3>
									<?php endif; ?>
									<?php if ( ! empty( $item['text'] ) ) : ?>
										<p class="toaew-icanvas__d-text"><?php echo esc_html( $item['text'] ); ?></p>
									<?php endif; ?>
									<?php if ( $has_link && ! empty( $item['button'] ) ) : ?>
										<a class="toaew-icanvas__d-btn" <?php $this->print_render_attribute_string( $btn_key ); ?>><?php echo esc_html( $item['button'] ); ?></a>
									<?php endif; ?>
								</div>
							</template>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<?php if ( $has_o ) : ?>
				<div class="toaew-icanvas__overlay">
					<div class="toaew-icanvas__o-inner">
						<?php if ( ! empty( $s['o_heading'] ) ) : ?>
							<<?php echo esc_html( $o_tag ); ?> class="toaew-icanvas__o-heading"><?php echo nl2br( esc_html( $s['o_heading'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before nl2br. ?></<?php echo esc_html( $o_tag ); ?>>
						<?php endif; ?>
						<?php if ( ! empty( $s['o_text'] ) ) : ?>
							<p class="toaew-icanvas__o-text"><?php echo esc_html( $s['o_text'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $s['o_button'] ) ) : ?>
							<?php if ( ! empty( $s['o_link']['url'] ) ) : ?>
								<a class="toaew-icanvas__o-btn" <?php $this->print_render_attribute_string( 'o_link' ); ?>><?php echo esc_html( $s['o_button'] ); ?></a>
							<?php else : ?>
								<span class="toaew-icanvas__o-btn"><?php echo esc_html( $s['o_button'] ); ?></span>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<button type="button" class="toaew-icanvas__more"><?php echo esc_html( $s['more_label'] ?? '' ); ?></button>

			<?php if ( 'detail' === $click ) : ?>
				<dialog class="toaew-icanvas__dialog">
					<button type="button" class="toaew-icanvas__close" aria-label="<?php esc_attr_e( 'Close', 'techoven-aew' ); ?>">&times;</button>
					<div class="toaew-icanvas__d-content"></div>
				</dialog>
			<?php endif; ?>
		</div>
		<?php
	}
}
