<?php
/**
 * Widget: TOS Interactive Globe
 *
 * A dotted WebGL globe (cobe, MIT, bundled) with location markers, arcs, a
 * synced location list and marker cards. Drag to spin (momentum), click a
 * marker or list item to fly there. Marker cards are real HTML positioned
 * over the canvas; the list doubles as the accessible version. No WebGL →
 * fallback image + list. Mobile: lower pixel ratio, optional arcs, list as
 * chips, or a static image.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Interactive Globe widget.
 */
class TOAEW_Widget_Interactive_Globe extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'interactive-globe';

	/**
	 * Register assets: the bundled cobe library first, as a dependency.
	 *
	 * @return void
	 */
	protected function toaew_register_assets() {
		if ( ! wp_script_is( 'toaew-vendor-cobe', 'registered' ) ) {
			wp_register_script( 'toaew-vendor-cobe', TOAEW_PLUGIN_URL . 'assets/vendor/cobe.js', array(), '2.0.1', true );
		}
		self::toaew_register_core();
		if ( ! wp_script_is( 'toaew-interactive-globe', 'registered' ) ) {
			wp_register_script( 'toaew-interactive-globe', TOAEW_PLUGIN_URL . 'assets/js/interactive-globe.js', array( 'toaew-core', 'toaew-vendor-cobe' ), TOAEW_VERSION, true );
		}
		parent::toaew_register_assets();
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-core', 'toaew-vendor-cobe', 'toaew-interactive-globe' );
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-interactive-globe';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Interactive Globe', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-globe';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'globe', 'world', 'map', 'locations', 'offices', '3d', 'earth', 'webgl', 'tos' );
	}

	/**
	 * Preset places: key => [name, lat, lng, country] (400+ cities, see
	 * includes/data/globe-cities.php).
	 *
	 * @return array<string, array{0:string,1:float,2:float,3:string}>
	 */
	public static function toaew_cities() {
		static $cities = null;
		if ( null === $cities ) {
			$cities = array();
			foreach ( (array) require TOAEW_PLUGIN_DIR . 'includes/data/globe-cities.php' as $key => $row ) {
				$cities[ $key ] = array( $row[0], (float) $row[2], (float) $row[3], $row[1] );
			}
		}
		return $cities;
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_locations();
		$this->toaew_content_arcs();
		$this->toaew_content_globe();
		$this->toaew_content_list();
		$this->toaew_content_mobile();
		$this->toaew_style_globe();
		$this->toaew_style_markers();
		$this->toaew_style_card();
		$this->toaew_style_details();
		$this->toaew_style_list();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Marker Card', 'techoven-aew' ), 'selector' => '.toaew-globe__card', 'width' => true ),
				'pin' => array( 'type' => 'icon', 'label' => esc_html__( 'Markers', 'techoven-aew' ), 'selector' => '.toaew-globe__pin' ),
				'list' => array( 'type' => 'box', 'label' => esc_html__( 'Location List', 'techoven-aew' ), 'selector' => '.toaew-globe__list' ),
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'List Items', 'techoven-aew' ), 'selector' => '.toaew-globe__item' ),
				'itemsub' => array( 'type' => 'text', 'label' => esc_html__( 'Item Details', 'techoven-aew' ), 'selector' => '.toaew-globe__item-sub' ),
			)
		);
	}

	/**
	 * Locations.
	 *
	 * @return void
	 */
	private function toaew_content_locations() {
		$this->start_controls_section( 'section_locations', array( 'label' => esc_html__( 'Locations', 'techoven-aew' ) ) );

		$places = array();
		foreach ( self::toaew_cities() as $key => $city ) {
			$places[ $key ] = $city[0] . ', ' . $city[3];
		}
		asort( $places, SORT_NATURAL | SORT_FLAG_CASE );
		$options = array( 'custom' => esc_html__( 'Custom (latitude / longitude)', 'techoven-aew' ) ) + $places;

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'city',
			array(
				'label'       => esc_html__( 'Place', 'techoven-aew' ),
				'description' => esc_html__( 'Type to search 400+ cities by city or country, or choose Custom for any latitude / longitude.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => false,
				'label_block' => true,
				'default'     => 'london',
				'options'     => $options,
			)
		);

		$repeater->add_control(
			'lat',
			array(
				'label'     => esc_html__( 'Latitude', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => -90,
				'max'       => 90,
				'step'      => 0.0001,
				'condition' => array( 'city' => 'custom' ),
			)
		);

		$repeater->add_control(
			'lng',
			array(
				'label'     => esc_html__( 'Longitude', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'min'       => -180,
				'max'       => 180,
				'step'      => 0.0001,
				'condition' => array( 'city' => 'custom' ),
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Name', 'techoven-aew' ),
				'description' => esc_html__( 'Leave empty to use the place name.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'   => esc_html__( 'Card Title', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Card Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'address',
			array(
				'label'       => esc_html__( 'Address', 'techoven-aew' ),
				'description' => esc_html__( 'Full address; line breaks are kept.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'separator'   => 'before',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'phone',
			array(
				'label'   => esc_html__( 'Phone', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'email',
			array(
				'label'   => esc_html__( 'Email', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'hours',
			array(
				'label'   => esc_html__( 'Opening Hours (optional)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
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
			'link_text',
			array(
				'label'     => esc_html__( 'Link Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Learn more', 'techoven-aew' ),
				'condition' => array( 'link[url]!' => '' ),
			)
		);

		$repeater->add_control(
			'size',
			array(
				'label'   => esc_html__( 'Marker Size', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'm',
				'options' => array(
					's' => esc_html__( 'Small', 'techoven-aew' ),
					'm' => esc_html__( 'Medium', 'techoven-aew' ),
					'l' => esc_html__( 'Large (e.g. headquarters)', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'color',
			array(
				'label' => esc_html__( 'Marker Color (optional)', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
			)
		);

		$repeater->add_control(
			'in_list',
			array(
				'label'        => esc_html__( 'Show In List', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'locations',
			array(
				'label'       => esc_html__( 'Locations', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ name || city }}',
				'default'     => array(
					array(
						'city'  => 'london',
						'title' => esc_html__( 'Headquarters', 'techoven-aew' ),
						'text'  => esc_html__( 'Design, engineering and our support team.', 'techoven-aew' ),
						'size'  => 'l',
					),
					array(
						'city'  => 'new-york',
						'title' => esc_html__( 'North America', 'techoven-aew' ),
						'text'  => esc_html__( 'Sales and partnerships.', 'techoven-aew' ),
					),
					array(
						'city'  => 'dubai',
						'title' => esc_html__( 'Middle East', 'techoven-aew' ),
						'text'  => esc_html__( 'Regional office and client services.', 'techoven-aew' ),
					),
					array(
						'city'  => 'singapore',
						'title' => esc_html__( 'Asia Pacific', 'techoven-aew' ),
						'text'  => esc_html__( 'Operations and customer success.', 'techoven-aew' ),
					),
					array(
						'city'  => 'sydney',
						'title' => esc_html__( 'Australia', 'techoven-aew' ),
						'text'  => esc_html__( 'Our newest studio.', 'techoven-aew' ),
						'size'  => 's',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Arcs.
	 *
	 * @return void
	 */
	private function toaew_content_arcs() {
		$this->start_controls_section( 'section_arcs', array( 'label' => esc_html__( 'Arcs', 'techoven-aew' ) ) );

		$this->add_control(
			'arcs_mode',
			array(
				'label'   => esc_html__( 'Arcs', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'hub',
				'options' => array(
					'none'   => esc_html__( 'None', 'techoven-aew' ),
					'hub'    => esc_html__( 'From the first location to all others', 'techoven-aew' ),
					'chain'  => esc_html__( 'Connect locations in order', 'techoven-aew' ),
					'custom' => esc_html__( 'Custom pairs', 'techoven-aew' ),
				),
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'from',
			array(
				'label'   => esc_html__( 'From Location #', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 1,
				'min'     => 1,
			)
		);
		$repeater->add_control(
			'to',
			array(
				'label'   => esc_html__( 'To Location #', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 2,
				'min'     => 1,
			)
		);

		$this->add_control(
			'arcs',
			array(
				'label'       => esc_html__( 'Pairs', 'techoven-aew' ),
				'description' => esc_html__( 'Numbers refer to the order in the Locations list.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ from }} → {{ to }}',
				'default'     => array(),
				'condition'   => array( 'arcs_mode' => 'custom' ),
			)
		);

		$this->add_control(
			'arc_height',
			array(
				'label'     => esc_html__( 'Arc Height', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.05, 'max' => 0.6, 'step' => 0.01 ) ),
				'default'   => array( 'size' => 0.25 ),
				'condition' => array( 'arcs_mode!' => 'none' ),
			)
		);

		$this->add_control(
			'arc_width',
			array(
				'label'     => esc_html__( 'Arc Thickness', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.1, 'max' => 2, 'step' => 0.05 ) ),
				'default'   => array( 'size' => 0.6 ),
				'condition' => array( 'arcs_mode!' => 'none' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Globe behaviour.
	 *
	 * @return void
	 */
	private function toaew_content_globe() {
		$this->start_controls_section( 'section_globe', array( 'label' => esc_html__( 'Globe', 'techoven-aew' ) ) );

		$this->add_responsive_control(
			'size',
			array(
				'label'          => esc_html__( 'Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 200, 'max' => 1200 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 600 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 480 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 340 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-globe' => '--toaew-globe-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'start_place',
			array(
				'label'       => esc_html__( 'Start Facing', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'first',
				'options'     => array(
					'first'  => esc_html__( 'The first location', 'techoven-aew' ),
					'europe' => esc_html__( 'Europe & Africa', 'techoven-aew' ),
					'america' => esc_html__( 'The Americas', 'techoven-aew' ),
					'asia'   => esc_html__( 'Asia & Oceania', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'tilt',
			array(
				'label'      => esc_html__( 'Tilt', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'deg' ),
				'range'      => array( 'deg' => array( 'min' => -40, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'deg', 'size' => 15 ),
			)
		);

		$this->add_control(
			'rotate_speed',
			array(
				'label'       => esc_html__( 'Auto-Rotate Speed', 'techoven-aew' ),
				'description' => esc_html__( '0 = no auto-rotation.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ) ),
				'default'     => array( 'size' => 0.6 ),
			)
		);

		$this->add_control(
			'resume',
			array(
				'label'   => esc_html__( 'Resume Rotation After (seconds)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 3,
				'min'     => 0,
				'max'     => 30,
			)
		);

		$this->add_control(
			'draggable',
			array(
				'label'        => esc_html__( 'Drag To Rotate', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'samples',
			array(
				'label'   => esc_html__( 'Dot Density', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '16000',
				'options' => array(
					'8000'  => esc_html__( 'Light', 'techoven-aew' ),
					'16000' => esc_html__( 'Medium', 'techoven-aew' ),
					'30000' => esc_html__( 'Dense', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'dpr',
			array(
				'label'       => esc_html__( 'Detail (pixel ratio cap)', 'techoven-aew' ),
				'description' => esc_html__( 'Lower saves GPU and battery.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '2',
				'options'     => array(
					'1'   => '1×',
					'1.5' => '1.5×',
					'2'   => '2×',
				),
			)
		);

		$this->add_control(
			'card_behaviour',
			array(
				'label'   => esc_html__( 'Marker Cards Open On', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => array(
					'hover' => esc_html__( 'Hover or tap', 'techoven-aew' ),
					'click' => esc_html__( 'Click / tap only', 'techoven-aew' ),
					'none'  => esc_html__( 'Never (markers only)', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Location list.
	 *
	 * @return void
	 */
	private function toaew_content_list() {
		$this->start_controls_section( 'section_list', array( 'label' => esc_html__( 'Location List', 'techoven-aew' ) ) );

		$this->add_control(
			'show_list',
			array(
				'label'        => esc_html__( 'Show List', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'list_position',
			array(
				'label'                => esc_html__( 'Position', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::SELECT,
				'default'              => 'left',
				'mobile_default'       => 'below',
				'options'              => array(
					'left'  => esc_html__( 'Left of the globe', 'techoven-aew' ),
					'right' => esc_html__( 'Right of the globe', 'techoven-aew' ),
					'below' => esc_html__( 'Below the globe', 'techoven-aew' ),
				),
				'selectors_dictionary' => array(
					'left'  => 'flex-direction: row-reverse; --toaew-globe-list-w: min(320px, 34%);',
					'right' => 'flex-direction: row; --toaew-globe-list-w: min(320px, 34%);',
					'below' => 'flex-direction: column; --toaew-globe-list-w: 100%;',
				),
				'selectors'            => array( '{{WRAPPER}} .toaew-globe' => '{{VALUE}}' ),
				'condition'            => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_control(
			'list_heading',
			array(
				'label'     => esc_html__( 'Heading', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Our offices', 'techoven-aew' ),
				'condition' => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_control(
			'list_tag',
			array(
				'label'     => esc_html__( 'Heading Tag', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => toaew_heading_tag_options(),
				'condition' => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_control(
			'list_details',
			array(
				'label'       => esc_html__( 'Contact Details', 'techoven-aew' ),
				'description' => esc_html__( 'Show each place\'s text, address, phone, email and hours next to the globe.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'none',
				'options'     => array(
					'none'  => esc_html__( 'Only in the marker card', 'techoven-aew' ),
					'panel' => esc_html__( 'Panel for the selected place', 'techoven-aew' ),
					'all'   => esc_html__( 'Under every place in the list', 'techoven-aew' ),
				),
				'condition'   => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'list_width',
			array(
				'label'      => esc_html__( 'List Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 160, 'max' => 700 ),
					'%'  => array( 'min' => 15, 'max' => 70 ),
				),
				'selectors'  => array( '{{WRAPPER}} .toaew-globe' => '--toaew-globe-list-w: {{SIZE}}{{UNIT}};' ),
				'condition'  => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'list_align',
			array(
				'label'     => esc_html__( 'List Text Alignment', 'techoven-aew' ),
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
				'selectors_dictionary' => array(
					'left'   => '--toaew-globe-ta: left; --toaew-globe-ja: flex-start; --toaew-globe-ja-c: flex-start;',
					'center' => '--toaew-globe-ta: center; --toaew-globe-ja: center; --toaew-globe-ja-c: center;',
					'right'  => '--toaew-globe-ta: right; --toaew-globe-ja: flex-end; --toaew-globe-ja-c: flex-end;',
				),
				'selectors'            => array( '{{WRAPPER}} .toaew-globe' => '{{VALUE}}' ),
				'condition' => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_control(
			'list_gap',
			array(
				'label'      => esc_html__( 'Space Between Globe And List', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'selectors'  => array( '{{WRAPPER}} .toaew-globe' => 'gap: {{SIZE}}{{UNIT}};' ),
				'condition'  => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_control(
			'detail_icons',
			array(
				'label'        => esc_html__( 'Icons Before Address / Phone / Email', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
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

		$this->add_control(
			'mobile_mode',
			array(
				'label'   => esc_html__( 'On Mobile', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'interactive',
				'options' => array(
					'interactive' => esc_html__( 'Interactive globe', 'techoven-aew' ),
					'static'      => esc_html__( 'Static image + list', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'mobile_arcs',
			array(
				'label'        => esc_html__( 'Arcs On Mobile', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'mobile_dpr',
			array(
				'label'   => esc_html__( 'Mobile Pixel Ratio Cap', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '1.5',
				'options' => array(
					'1'   => '1×',
					'1.5' => '1.5×',
					'2'   => '2×',
				),
			)
		);

		$this->add_control(
			'fallback',
			array(
				'label'       => esc_html__( 'Fallback / Static Image', 'techoven-aew' ),
				'description' => esc_html__( 'Shown in Static mode and on devices without WebGL. Without an image a simple drawn globe is shown.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Globe colors.
	 *
	 * @return void
	 */
	private function toaew_style_globe() {
		$this->start_controls_section(
			'section_style_globe',
			array(
				'label' => esc_html__( 'Globe', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'theme',
			array(
				'label'   => esc_html__( 'Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'light',
				'options' => array(
					'light' => esc_html__( 'Light', 'techoven-aew' ),
					'dark'  => esc_html__( 'Dark', 'techoven-aew' ),
				),
			)
		);

		$this->toaew_color( 'base_color', esc_html__( 'Globe Color', 'techoven-aew' ), '--toaew-globe-base', '{{WRAPPER}} .toaew-globe', '#E8ECF1' );
		$this->toaew_color( 'glow_color', esc_html__( 'Glow Color', 'techoven-aew' ), '--toaew-globe-glow', '{{WRAPPER}} .toaew-globe', '#FFFFFF' );
		$this->toaew_color( 'arc_color', esc_html__( 'Arc Color', 'techoven-aew' ), '--toaew-globe-arc', '{{WRAPPER}} .toaew-globe', '#2A6CF0' );

		$this->add_control(
			'brightness',
			array(
				'label'   => esc_html__( 'Land Dot Brightness', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 1, 'max' => 12, 'step' => 0.5 ) ),
				'default' => array( 'size' => 6 ),
			)
		);

		$this->add_control(
			'diffuse',
			array(
				'label'   => esc_html__( 'Shading', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ) ),
				'default' => array( 'size' => 1.2 ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Markers.
	 *
	 * @return void
	 */
	private function toaew_style_markers() {
		$this->start_controls_section(
			'section_style_markers',
			array(
				'label' => esc_html__( 'Markers', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'marker_color', esc_html__( 'Marker Color', 'techoven-aew' ), '--toaew-globe-marker', '{{WRAPPER}} .toaew-globe', '#2A6CF0' );

		$this->add_control(
			'pulse',
			array(
				'label'        => esc_html__( 'Pulse', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'labels',
			array(
				'label'        => esc_html__( 'Name Labels On The Globe', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Card.
	 *
	 * @return void
	 */
	private function toaew_style_card() {
		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Marker Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'card_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-globe-card-bg', '{{WRAPPER}} .toaew-globe', '#FFFFFF' );
		$this->toaew_color( 'card_text', esc_html__( 'Text', 'techoven-aew' ), '--toaew-globe-card-text', '{{WRAPPER}} .toaew-globe', '#1F2937' );

		$this->add_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 24 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 12 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-globe__card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-globe__card',
			)
		);

		$this->add_responsive_control(
			'card_width',
			array(
				'label'      => esc_html__( 'Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 140, 'max' => 420 ) ),
				'selectors'  => array( '{{WRAPPER}} .toaew-globe__card' => 'width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_align',
			array(
				'label'     => esc_html__( 'Text Alignment', 'techoven-aew' ),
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
				'selectors_dictionary' => array(
					'left'   => 'text-align: left; --toaew-globe-ja-c: flex-start;',
					'center' => 'text-align: center; --toaew-globe-ja-c: center;',
					'right'  => 'text-align: right; --toaew-globe-ja-c: flex-end;',
				),
				'selectors'            => array( '{{WRAPPER}} .toaew-globe__card' => '{{VALUE}}' ),
			)
		);

		$this->add_control(
			'card_place_color',
			array(
				'label'     => esc_html__( 'Place Name Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__card-place' => 'color: {{VALUE}}; opacity: 1;' ),
			)
		);

		$this->add_control(
			'card_title_color',
			array(
				'label'     => esc_html__( 'Title Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__card-title' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'card_text_color',
			array(
				'label'     => esc_html__( 'Text Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__card-text' => 'color: {{VALUE}}; opacity: 1;' ),
			)
		);

		$this->add_control(
			'card_link_color',
			array(
				'label'     => esc_html__( 'Link Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__card-link' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'card_place_typography', esc_html__( 'Place Name Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__card-place' );
		$this->toaew_typography( 'card_title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__card-title', array( 'weight' => '600', 'size' => 15 ) );
		$this->toaew_typography( 'card_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__card-text', array( 'size' => 13, 'line_height' => 1.5 ) );
		$this->toaew_typography( 'card_link_typography', esc_html__( 'Link Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__card-link' );

		$this->end_controls_section();
	}

	/**
	 * List.
	 *
	 * @return void
	 */
	private function toaew_style_list() {
		$this->start_controls_section(
			'section_style_list',
			array(
				'label'     => esc_html__( 'Location List', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_list' => 'yes' ),
			)
		);

		$this->add_control(
			'list_heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'selectors' => toaew_heading_color_selectors( '--toaew-globe-heading', '{{WRAPPER}} .toaew-globe', '{{WRAPPER}} .toaew-globe__list-heading' ),
			)
		);

		$this->toaew_typography( 'list_heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__list-heading', array( 'weight' => '700', 'size' => 24, 'size_mobile' => 20 ) );

		$this->toaew_color( 'item_color', esc_html__( 'Item Text', 'techoven-aew' ), '--toaew-globe-item', '{{WRAPPER}} .toaew-globe', '#4B5563' );
		$this->toaew_color( 'item_active', esc_html__( 'Active Item', 'techoven-aew' ), '--toaew-globe-item-active', '{{WRAPPER}} .toaew-globe', '#111827' );
		$this->toaew_color( 'item_border', esc_html__( 'Item Divider / Chip Border', 'techoven-aew' ), '--toaew-globe-item-border', '{{WRAPPER}} .toaew-globe', '#E5E7EB' );

		$this->toaew_typography( 'item_typography', esc_html__( 'Item Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__item-name', array( 'weight' => '600', 'size' => 16, 'size_mobile' => 14 ) );
		$this->add_control(
			'item_sub_color',
			array(
				'label'     => esc_html__( 'Item Subtitle Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__item-sub' => 'color: {{VALUE}}; opacity: 1;' ),
			)
		);
		$this->toaew_typography( 'item_sub_typography', esc_html__( 'Item Subtitle Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__item-sub' );

		$this->end_controls_section();
	}

	/**
	 * Contact details (card + list) style.
	 *
	 * @return void
	 */
	private function toaew_style_details() {
		$this->start_controls_section(
			'section_style_details',
			array(
				'label' => esc_html__( 'Address, Phone & Email', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$sel = '{{WRAPPER}} .toaew-globe__contact';
		$this->add_control(
			'contact_color',
			array(
				'label'     => esc_html__( 'Text Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $sel => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'contact_link_color',
			array(
				'label'     => esc_html__( 'Phone / Email Link Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $sel . ' a' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'contact_link_hover',
			array(
				'label'     => esc_html__( 'Link Hover Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $sel . ' a:hover, ' . $sel . ' a:focus-visible' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'contact_icon_color',
			array(
				'label'     => esc_html__( 'Icon Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( $sel . ' svg' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'contact_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 32 ) ),
				'selectors'  => array( $sel . ' svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'contact_gap',
			array(
				'label'      => esc_html__( 'Space Between Lines', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
				'selectors'  => array( $sel => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->toaew_typography( 'contact_typography', esc_html__( 'Typography', 'techoven-aew' ), $sel );

		$this->add_control(
			'panel_heading',
			array(
				'label'     => esc_html__( 'Details Panel / List Details', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_control(
			'panel_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__detail' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'panel_title_color',
			array(
				'label'     => esc_html__( 'Title Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__detail-title' => 'color: {{VALUE}};' ),
			)
		);
		$this->toaew_typography( 'panel_title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__detail-title' );
		$this->add_control(
			'panel_text_color',
			array(
				'label'     => esc_html__( 'Text Colour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-globe__detail-text' => 'color: {{VALUE}};' ),
			)
		);
		$this->toaew_typography( 'panel_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-globe__detail-text' );
		$this->add_responsive_control(
			'panel_pad',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array( '{{WRAPPER}} .toaew-globe__detail' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'panel_radius',
			array(
				'label'      => esc_html__( 'Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 32 ) ),
				'selectors'  => array( '{{WRAPPER}} .toaew-globe__detail' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'panel_border',
				'selector' => '{{WRAPPER}} .toaew-globe__detail',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Details block for the list (inline) or the panel.
	 *
	 * @param array $p      Place.
	 * @param bool  $panel  Panel (with title and link) or inline.
	 * @param bool  $icons  Icons.
	 * @param int   $index  Place index (panel).
	 * @param bool  $hidden Start hidden (panel).
	 * @return string
	 */
	private function toaew_detail_html( array $p, $panel, $icons, $index = 0, $hidden = false ) {
		$row     = $p['row'];
		$contact = $this->toaew_contact_html( $row, $icons );
		$text    = trim( (string) ( $row['text'] ?? '' ) );
		$link    = ! empty( $row['link']['url'] ) ? $row['link'] : null;
		if ( '' === $contact && '' === $text && ( ! $panel || ( ! $link && empty( $row['title'] ) ) ) ) {
			return '';
		}
		$out = '';
		if ( $panel ) {
			$out .= '<p class="toaew-globe__detail-place">' . esc_html( $p['name'] ) . '</p>';
			if ( ! empty( $row['title'] ) ) {
				$out .= '<p class="toaew-globe__detail-title">' . esc_html( $row['title'] ) . '</p>';
			}
		}
		if ( '' !== $text ) {
			$out .= '<p class="toaew-globe__detail-text">' . esc_html( $text ) . '</p>';
		}
		$out .= $contact;
		if ( $panel && $link ) {
			$target = ! empty( $link['is_external'] ) ? ' target="_blank"' : '';
			$rel    = trim( ( ! empty( $link['is_external'] ) ? 'noopener ' : '' ) . ( ! empty( $link['nofollow'] ) ? 'nofollow' : '' ) );
			$out   .= '<a class="toaew-globe__card-link" href="' . esc_url( $link['url'] ) . '"' . $target . ( '' !== $rel ? ' rel="' . esc_attr( $rel ) . '"' : '' ) . '>' . esc_html( (string) ( $row['link_text'] ?? '' ) ) . '</a>';
		}
		return '<div class="toaew-globe__detail' . ( $panel ? '' : ' toaew-globe__detail--inline' ) . '"' . ( $panel ? ' data-index="' . (int) $index . '"' : '' ) . ( $hidden ? ' hidden' : '' ) . '>' . $out . '</div>';
	}

	/**
	 * Address / phone / email / hours markup for a row.
	 *
	 * @param array $row   Repeater row.
	 * @param bool  $icons Show icons.
	 * @return string
	 */
	private function toaew_contact_html( array $row, $icons ) {
		$svg  = array(
			'address' => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
			'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
			'email'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
			'hours'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		);
		$icon = function ( $key ) use ( $svg, $icons ) {
			return $icons ? '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $svg[ $key ] . '</svg>' : '';
		};
		$out = '';
		$address = trim( (string) ( $row['address'] ?? '' ) );
		if ( '' !== $address ) {
			$out .= '<li class="toaew-globe__contact-row toaew-globe__contact-row--address">' . $icon( 'address' ) . '<span class="toaew-globe__address">' . esc_html( $address ) . '</span></li>';
		}
		$phone = trim( (string) ( $row['phone'] ?? '' ) );
		if ( '' !== $phone ) {
			$tel  = preg_replace( '/[^0-9+]/', '', $phone );
			$out .= '<li class="toaew-globe__contact-row">' . $icon( 'phone' ) . ( '' !== $tel ? '<a href="' . esc_url( 'tel:' . $tel ) . '">' . esc_html( $phone ) . '</a>' : '<span>' . esc_html( $phone ) . '</span>' ) . '</li>';
		}
		$email = sanitize_email( (string) ( $row['email'] ?? '' ) );
		if ( '' !== $email ) {
			$out .= '<li class="toaew-globe__contact-row">' . $icon( 'email' ) . '<a href="' . esc_url( 'mailto:' . $email ) . '">' . esc_html( $email ) . '</a></li>';
		}
		$hours = trim( (string) ( $row['hours'] ?? '' ) );
		if ( '' !== $hours ) {
			$out .= '<li class="toaew-globe__contact-row">' . $icon( 'hours' ) . '<span>' . esc_html( $hours ) . '</span></li>';
		}
		return '' !== $out ? '<ul class="toaew-globe__contact">' . $out . '</ul>' : '';
	}

	/**
	 * Resolve a location row to [name, lat, lng].
	 *
	 * @param array $row Repeater row.
	 * @return array{0:string,1:float,2:float}|null
	 */
	private function toaew_place( array $row ) {
		$cities = self::toaew_cities();
		$key    = (string) ( $row['city'] ?? '' );

		if ( 'custom' === $key ) {
			if ( ! isset( $row['lat'], $row['lng'] ) || '' === (string) $row['lat'] || '' === (string) $row['lng'] ) {
				return null;
			}
			$lat  = max( -90, min( 90, (float) $row['lat'] ) );
			$lng  = max( -180, min( 180, (float) $row['lng'] ) );
			$name = '';
		} elseif ( isset( $cities[ $key ] ) ) {
			list( $name, $lat, $lng ) = $cities[ $key ];
		} else {
			return null;
		}

		if ( ! empty( $row['name'] ) ) {
			$name = (string) $row['name'];
		}

		return array( $name, (float) $lat, (float) $lng );
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s      = $this->get_settings_for_display();
		$places = array();

		foreach ( ( is_array( $s['locations'] ?? null ) ? $s['locations'] : array() ) as $i => $row ) {
			$place = $this->toaew_place( (array) $row );
			if ( ! $place ) {
				continue;
			}
			$places[] = array(
				'row'   => $row,
				'i'     => $i,
				'name'  => $place[0],
				'lat'   => round( $place[1], 4 ),
				'lng'   => round( $place[2], 4 ),
				'size'  => toaew_css_choice( $row['size'] ?? 'm', array( 's', 'm', 'l' ), 'm' ),
				'color' => toaew_css_value( $row['color'] ?? '' ),
			);
		}

		if ( empty( $places ) ) {
			return;
		}

		// Arcs as index pairs.
		$arcs = array();
		$mode = toaew_css_choice( $s['arcs_mode'] ?? 'hub', array( 'none', 'hub', 'chain', 'custom' ), 'hub' );
		$n    = count( $places );
		if ( 'hub' === $mode ) {
			for ( $k = 1; $k < $n; $k++ ) {
				$arcs[] = array( 0, $k );
			}
		} elseif ( 'chain' === $mode ) {
			for ( $k = 1; $k < $n; $k++ ) {
				$arcs[] = array( $k - 1, $k );
			}
		} elseif ( 'custom' === $mode && is_array( $s['arcs'] ?? null ) ) {
			foreach ( $s['arcs'] as $pair ) {
				$from = (int) ( $pair['from'] ?? 0 ) - 1;
				$to   = (int) ( $pair['to'] ?? 0 ) - 1;
				if ( $from >= 0 && $to >= 0 && $from < $n && $to < $n && $from !== $to ) {
					$arcs[] = array( $from, $to );
				}
			}
		}

		$starts = array(
			'europe'  => array( 20, 15 ),
			'america' => array( 20, -80 ),
			'asia'    => array( 10, 110 ),
		);
		$start  = $starts[ $s['start_place'] ?? '' ] ?? array( $places[0]['lat'], $places[0]['lng'] );

		$config = array(
			'places'      => array_map(
				static function ( $p ) {
					return array( $p['lat'], $p['lng'], $p['size'], $p['color'] );
				},
				$places
			),
			'arcs'        => $arcs,
			'start'       => $start,
			'tilt'        => max( -40, min( 40, (float) ( $s['tilt']['size'] ?? 15 ) ) ),
			'speed'       => max( 0, min( 3, (float) ( $s['rotate_speed']['size'] ?? 0.6 ) ) ),
			'resume'      => max( 0, min( 30, (float) ( $s['resume'] ?? 3 ) ) ),
			'drag'        => 'yes' === ( $s['draggable'] ?? 'yes' ),
			'samples'     => (int) toaew_css_choice( (string) ( $s['samples'] ?? '16000' ), array( '8000', '16000', '30000' ), '16000' ),
			'dpr'         => (float) toaew_css_choice( (string) ( $s['dpr'] ?? '2' ), array( '1', '1.5', '2' ), '2' ),
			'mobileDpr'   => (float) toaew_css_choice( (string) ( $s['mobile_dpr'] ?? '1.5' ), array( '1', '1.5', '2' ), '1.5' ),
			'mobileArcs'  => 'yes' === ( $s['mobile_arcs'] ?? '' ),
			'mobileStatic' => 'static' === ( $s['mobile_mode'] ?? 'interactive' ),
			'dark'        => 'dark' === ( $s['theme'] ?? 'light' ),
			'brightness'  => max( 1, min( 12, (float) ( $s['brightness']['size'] ?? 6 ) ) ),
			'diffuse'     => max( 0, min( 3, (float) ( $s['diffuse']['size'] ?? 1.2 ) ) ),
			'arcHeight'   => max( 0.05, min( 0.6, (float) ( $s['arc_height']['size'] ?? 0.25 ) ) ),
			'arcWidth'    => max( 0.1, min( 2, (float) ( $s['arc_width']['size'] ?? 0.6 ) ) ),
			'cards'       => toaew_css_choice( $s['card_behaviour'] ?? 'hover', array( 'hover', 'click', 'none' ), 'hover' ),
		);

		$fallback  = $this->toaew_image_url( $s['fallback'] ?? array(), 'large' );
		$show_list = 'yes' === ( $s['show_list'] ?? 'yes' );
		$list_tag  = toaew_heading_tag( $s['list_tag'] ?? 'h3', 'h3' );
		$uid       = 'toaew-globe-' . $this->get_id();
		$details   = $show_list ? toaew_css_choice( $s['list_details'] ?? 'none', array( 'none', 'panel', 'all' ), 'none' ) : 'none';
		$icons     = 'yes' === ( $s['detail_icons'] ?? 'yes' );
		$classes   = 'toaew-globe' . ( 'yes' === ( $s['pulse'] ?? 'yes' ) ? ' has-pulse' : '' ) . ( 'yes' === ( $s['labels'] ?? '' ) ? ' has-labels' : '' ) . ( $show_list ? ' has-list' : '' ) . ( 'none' !== $details ? ' has-details-' . $details : '' );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<div class="toaew-globe__stage">
				<div class="toaew-globe__sphere">
					<canvas class="toaew-globe__canvas" aria-hidden="true"></canvas>
					<div class="toaew-globe__fallback" aria-hidden="true">
						<?php if ( $fallback ) : ?>
							<img src="<?php echo esc_url( $fallback ); ?>" alt="" loading="lazy" decoding="async">
						<?php endif; ?>
					</div>
					<div class="toaew-globe__markers">
						<?php foreach ( $places as $k => $p ) : ?>
							<?php
							$row      = $p['row'];
							$link_key = 'globe_link_' . $k;
							if ( ! empty( $row['link']['url'] ) ) {
								$this->add_link_attributes( $link_key, $row['link'] );
							}
							$has_card = ! empty( $row['title'] ) || ! empty( $row['text'] ) || ! empty( $row['link']['url'] ) || ! empty( $row['address'] ) || ! empty( $row['phone'] ) || ! empty( $row['email'] ) || ! empty( $row['hours'] );
							?>
							<div class="toaew-globe__marker toaew-globe__marker--<?php echo esc_attr( $p['size'] ); ?>" data-index="<?php echo (int) $k; ?>"<?php echo '' !== $p['color'] ? ' style="--toaew-globe-marker:' . esc_attr( $p['color'] ) . '"' : ''; ?>>
								<button type="button" class="toaew-globe__pin"<?php echo $show_list ? ' tabindex="-1" aria-hidden="true"' : ( $has_card ? ' aria-expanded="false" aria-controls="' . esc_attr( $uid . '-card-' . $k ) . '"' : '' ); ?>><span class="toaew-globe__label"><?php echo esc_html( $p['name'] ); ?></span></button>
								<?php if ( $has_card ) : ?>
									<div class="toaew-globe__card" id="<?php echo esc_attr( $uid . '-card-' . $k ); ?>">
										<p class="toaew-globe__card-place"><?php echo esc_html( $p['name'] ); ?></p>
										<?php if ( ! empty( $row['title'] ) ) : ?>
											<p class="toaew-globe__card-title"><?php echo esc_html( $row['title'] ); ?></p>
										<?php endif; ?>
										<?php if ( ! empty( $row['text'] ) ) : ?>
											<p class="toaew-globe__card-text"><?php echo esc_html( $row['text'] ); ?></p>
										<?php endif; ?>
										<?php echo $this->toaew_contact_html( $row, $icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_contact_html(). ?>
										<?php if ( ! empty( $row['link']['url'] ) ) : ?>
											<a class="toaew-globe__card-link" <?php $this->print_render_attribute_string( $link_key ); ?>><?php echo esc_html( $row['link_text'] ?? '' ); ?></a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<?php if ( $show_list ) : ?>
				<div class="toaew-globe__list">
					<?php if ( ! empty( $s['list_heading'] ) ) : ?>
						<<?php echo esc_html( $list_tag ); ?> class="toaew-globe__list-heading"><?php echo esc_html( $s['list_heading'] ); ?></<?php echo esc_html( $list_tag ); ?>>
					<?php endif; ?>
					<ul class="toaew-globe__items">
						<?php foreach ( $places as $k => $p ) : ?>
							<?php
							if ( 'yes' !== ( $p['row']['in_list'] ?? 'yes' ) ) {
								continue;
							}
							?>
							<li>
								<button type="button" class="toaew-globe__item" data-index="<?php echo (int) $k; ?>" aria-pressed="false">
									<span class="toaew-globe__item-dot" aria-hidden="true"></span>
									<span class="toaew-globe__item-text">
										<span class="toaew-globe__item-name"><?php echo esc_html( $p['name'] ); ?></span>
										<?php if ( ! empty( $p['row']['title'] ) ) : ?>
											<span class="toaew-globe__item-sub"><?php echo esc_html( $p['row']['title'] ); ?></span>
										<?php endif; ?>
									</span>
								</button>
								<?php
								if ( 'all' === $details ) {
									echo $this->toaew_detail_html( $p, false, $icons ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_detail_html().
								}
								?>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( 'panel' === $details ) : ?>
						<div class="toaew-globe__details" aria-live="polite">
							<?php
							$first = true;
							foreach ( $places as $k => $p ) {
								$html = $this->toaew_detail_html( $p, true, $icons, $k, ! $first );
								if ( '' !== $html ) {
									echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_detail_html().
									$first = false;
								}
							}
							?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
