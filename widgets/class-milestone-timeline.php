<?php
/**
 * Widget: TOS Milestone Timeline
 *
 * Dated milestones on a line: date (with an optional badge such as "Next")
 * above a marker, text below. Horizontal (scrolls sideways when there are more
 * milestones than fit), vertical, alternating or zigzag; the current milestone
 * is highlighted and can be picked from the dates automatically. Colours and
 * fonts follow the site's Global Colors and Global Fonts until a control
 * overrides them.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Milestone Timeline widget.
 */
class TOAEW_Widget_Milestone_Timeline extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'milestone-timeline';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-milestone-timeline';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Milestone Timeline', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-time-line';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'timeline', 'milestone', 'history', 'roadmap', 'dates', 'steps', 'process', 'how it works', 'progress', 'events', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_controls_items();
		$this->toaew_controls_layout();
		$this->toaew_controls_status();
		$this->toaew_controls_style_colors();
		$this->toaew_controls_style_markers();
		$this->toaew_controls_style_text();
		$this->toaew_controls_style_head_icons();
		$this->toaew_controls_style_cards();

		$this->toaew_kit(
			array(
				'item'  => array( 'type' => 'box', 'label' => esc_html__( 'Milestones', 'techoven-aew' ), 'selector' => '.toaew-mt__item' ),
				'body'  => array( 'type' => 'box', 'label' => esc_html__( 'Text Areas', 'techoven-aew' ), 'selector' => '.toaew-mt__body' ),
				'badge' => array( 'type' => 'text', 'label' => esc_html__( 'Badges', 'techoven-aew' ), 'selector' => '.toaew-mt__badge', 'typo' => false, 'box' => true ),
				'arrow' => array( 'type' => 'box', 'label' => esc_html__( 'Arrows', 'techoven-aew' ), 'selector' => '.toaew-mt__arrow' ),
			)
		);
	}

	/**
	 * Demo milestones.
	 *
	 * @return array
	 */
	private function toaew_default_items() {
		return array(
			array(
				'date' => __( '2021', 'techoven-aew' ),
				'text' => __( 'We open our first studio and welcome our first clients.', 'techoven-aew' ),
			),
			array(
				'date' => __( 'April 2023', 'techoven-aew' ),
				'text' => __( 'The team grows to twenty people and moves to a bigger space.', 'techoven-aew' ),
			),
			array(
				'date' => __( 'April 2024', 'techoven-aew' ),
				'text' => __( 'We launch our online service, so customers can book from anywhere.', 'techoven-aew' ),
			),
			array(
				'date' => __( 'February 2025', 'techoven-aew' ),
				'text' => __( 'A second location opens, with longer opening hours.', 'techoven-aew' ),
			),
			array(
				'date'  => __( '1 April 2027', 'techoven-aew' ),
				'text'  => __( 'Our next chapter: new services, new partners and a brand new home.', 'techoven-aew' ),
				'state' => 'current',
				'badge' => __( 'Next', 'techoven-aew' ),
			),
		);
	}

	/**
	 * Content: milestones.
	 *
	 * @return void
	 */
	private function toaew_controls_items() {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Milestones', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'date',
			array(
				'label'       => esc_html__( 'Date / Heading', 'techoven-aew' ),
				'description' => esc_html__( 'Shown as written: "2021", "April 2023", "Upload your plan"…', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'head_icon',
			array(
				'label'       => esc_html__( 'Icon Beside The Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title (optional)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'techoven-aew' ),
				'description' => esc_html__( 'Bold, italic and links allowed.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'state',
			array(
				'label'       => esc_html__( 'Status', 'techoven-aew' ),
				'description' => esc_html__( 'Mark one milestone as current: the ones before it count as done, the ones after as coming up.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''         => esc_html__( 'Automatic', 'techoven-aew' ),
					'done'     => esc_html__( 'Done', 'techoven-aew' ),
					'current'  => esc_html__( 'Current / next', 'techoven-aew' ),
					'upcoming' => esc_html__( 'Coming up', 'techoven-aew' ),
				),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'badge',
			array(
				'label'       => esc_html__( 'Badge', 'techoven-aew' ),
				'description' => esc_html__( 'A small label beside the date, such as "Next" or "New".', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'when',
			array(
				'label'          => esc_html__( 'Exact Date (for the automatic status)', 'techoven-aew' ),
				'description'    => esc_html__( 'Only used when "Status From Dates" is on.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DATE_TIME,
				'picker_options' => array( 'enableTime' => false ),
				'label_block'    => true,
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Marker Icon', 'techoven-aew' ),
				'description' => esc_html__( 'Shown when the marker style is "Icon".', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'marker_text',
			array(
				'label'       => esc_html__( 'Marker Text', 'techoven-aew' ),
				'description' => esc_html__( 'Instead of the number, when the marker style is "Number": "A", "Q1", "★"…', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array( 'active' => false ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link (on the date and title)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'accent',
			array(
				'label'     => esc_html__( 'Colour Of This Milestone', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-mt-marker: {{VALUE}}; --toaew-mt-current: {{VALUE}}; --toaew-mt-badge-bg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'item_id',
			array(
				'label'     => esc_html__( 'Milestone ID', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'ai'        => array( 'active' => false ),
				'separator' => 'before',
			)
		);

		$repeater->add_control(
			'item_class',
			array(
				'label' => esc_html__( 'Milestone CSS Classes', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
				'ai'    => array( 'active' => false ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Milestones', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ ( "current" === state ? "● " : "" ) + ( date || title || "—" ) + ( badge ? "  [" + badge + "]" : "" ) }}',
				'default'     => $this->toaew_default_items(),
			)
		);

		$this->add_control(
			'date_tag',
			array(
				'label'   => esc_html__( 'Date HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h4',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'list_label',
			array(
				'label'       => esc_html__( 'Name For Screen Readers', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => __( 'Timeline', 'techoven-aew' ),
				'ai'          => array( 'active' => false ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: layout.
	 *
	 * @return void
	 */
	private function toaew_controls_layout() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array(
					'horizontal' => esc_html__( 'Horizontal', 'techoven-aew' ),
					'zigzag'     => esc_html__( 'Horizontal, above and below the line', 'techoven-aew' ),
					'vertical'   => esc_html__( 'Vertical', 'techoven-aew' ),
					'alternate'  => esc_html__( 'Vertical, left and right of the line', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'stack',
			array(
				'label'     => esc_html__( 'Turn Vertical On', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'mobile',
				'options'   => array(
					'mobile' => esc_html__( 'Phones', 'techoven-aew' ),
					'tablet' => esc_html__( 'Tablets and phones', 'techoven-aew' ),
					'none'   => esc_html__( 'Never (scroll sideways)', 'techoven-aew' ),
				),
				'condition' => array( 'layout' => array( 'horizontal', 'zigzag' ) ),
			)
		);

		$this->add_control(
			'stack_alternate',
			array(
				'label'        => esc_html__( 'One Side On Phones', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout' => 'alternate' ),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Milestones In View', 'techoven-aew' ),
				'description'    => esc_html__( 'More milestones than this scroll sideways.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'min'            => 1,
				'max'            => 12,
				'default'        => 5,
				'tablet_default' => 3,
				'mobile_default' => 1,
				'selectors'      => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-cols: {{VALUE}};',
				),
				'condition'      => array( 'layout' => array( 'horizontal', 'zigzag' ) ),
			)
		);

		$this->add_control(
			'date_place',
			array(
				'label'     => esc_html__( 'Date', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'above',
				'options'   => array(
					'above' => esc_html__( 'Above the line, text below', 'techoven-aew' ),
					'below' => esc_html__( 'Below the line, with the text', 'techoven-aew' ),
				),
				'condition' => array( 'layout' => 'horizontal' ),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'                => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'options'              => array(
					'start'  => array(
						'title' => esc_html__( 'Start', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
				),
				'default'              => 'start',
				'selectors_dictionary' => array(
					'start'  => '--toaew-mt-at: 0; --toaew-mt-text-align: start; --toaew-mt-justify: start;',
					'center' => '--toaew-mt-at: 0.5; --toaew-mt-text-align: center; --toaew-mt-justify: center;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-mt--l-horizontal, {{WRAPPER}} .toaew-mt--l-zigzag' => '{{VALUE}}',
				),
				'condition'            => array( 'layout' => array( 'horizontal', 'zigzag' ) ),
			)
		);

		$this->add_control(
			'bleed',
			array(
				'label'     => esc_html__( 'Line Runs Past', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'end',
				'options'   => array(
					'none'  => esc_html__( 'Nothing: first to last marker', 'techoven-aew' ),
					'end'   => esc_html__( 'The last marker', 'techoven-aew' ),
					'start' => esc_html__( 'The first marker', 'techoven-aew' ),
					'both'  => esc_html__( 'Both ends', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'arrows',
			array(
				'label'        => esc_html__( 'Arrows When It Scrolls', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout' => array( 'horizontal', 'zigzag' ) ),
			)
		);

		$this->add_control(
			'reveal',
			array(
				'label'     => esc_html__( 'Entrance', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'draw',
				'options'   => array(
					'draw' => esc_html__( 'Line draws, milestones follow', 'techoven-aew' ),
					'rise' => esc_html__( 'Milestones rise in, one by one', 'techoven-aew' ),
					'none' => esc_html__( 'None', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'pulse',
			array(
				'label'        => esc_html__( 'Pulse On The Current Marker', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: status.
	 *
	 * @return void
	 */
	private function toaew_controls_status() {
		$this->start_controls_section(
			'section_status',
			array(
				'label' => esc_html__( 'Status', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'by_date',
			array(
				'label'        => esc_html__( 'Status From Dates', 'techoven-aew' ),
				'description'  => esc_html__( 'Uses each milestone\'s Exact Date: earlier ones are done, the first one from today is current, and it gets the badge below. Updates by itself as time passes, even on cached pages.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'auto_badge',
			array(
				'label'     => esc_html__( 'Badge On The Current One', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Next', 'techoven-aew' ),
				'condition' => array( 'by_date' => 'yes' ),
			)
		);

		$this->add_control(
			'progress',
			array(
				'label'        => esc_html__( 'Colour The Line Up To The Current One', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'done_look',
			array(
				'label'   => esc_html__( 'Done Markers', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'same',
				'options' => array(
					'same'   => esc_html__( 'Like the others', 'techoven-aew' ),
					'filled' => esc_html__( 'Filled', 'techoven-aew' ),
					'check'  => esc_html__( 'Filled with a tick', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'upcoming_fade',
			array(
				'label'      => esc_html__( 'Fade Milestones Coming Up', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-upcoming: calc(1 - {{SIZE}} / 100);',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: colours.
	 *
	 * @return void
	 */
	private function toaew_controls_style_colors() {
		$this->start_controls_section(
			'section_style_colors',
			array(
				'label' => esc_html__( 'Colours', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'colors_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Left empty, colours come from your Global Colors: dates use Primary, text uses Text, markers and badges use Accent.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->toaew_color( 'line_color', esc_html__( 'Line', 'techoven-aew' ), '--toaew-mt-line', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'line_done', esc_html__( 'Line Up To The Current One', 'techoven-aew' ), '--toaew-mt-line-done', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'marker_color', esc_html__( 'Markers', 'techoven-aew' ), '--toaew-mt-marker', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'marker_fill', esc_html__( 'Inside Of Markers', 'techoven-aew' ), '--toaew-mt-marker-fill', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'current_color', esc_html__( 'Current Marker', 'techoven-aew' ), '--toaew-mt-current', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'halo_color', esc_html__( 'Glow Around The Current Marker', 'techoven-aew' ), '--toaew-mt-halo', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'done_color', esc_html__( 'Done Markers', 'techoven-aew' ), '--toaew-mt-done', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'mark_text', esc_html__( 'Numbers / Icons In Filled Markers', 'techoven-aew' ), '--toaew-mt-mark-text', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'mark_ring_text', esc_html__( 'Numbers / Icons In Ring Markers', 'techoven-aew' ), '--toaew-mt-mark-ring-text', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'hicon_color', esc_html__( 'Heading Icons', 'techoven-aew' ), '--toaew-mt-hicon-color', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'hicon_bg', esc_html__( 'Heading Icon Box', 'techoven-aew' ), '--toaew-mt-hicon-bg', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'date_color', esc_html__( 'Dates', 'techoven-aew' ), '--toaew-mt-date', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'date_hover', esc_html__( 'Linked Dates On Hover', 'techoven-aew' ), '--toaew-mt-date-hover', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'title_color', esc_html__( 'Titles', 'techoven-aew' ), '--toaew-mt-title', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'text_color', esc_html__( 'Text', 'techoven-aew' ), '--toaew-mt-text', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'current_date', esc_html__( 'Date Of The Current One', 'techoven-aew' ), '--toaew-mt-current-date', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'badge_bg', esc_html__( 'Badge Background', 'techoven-aew' ), '--toaew-mt-badge-bg', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'badge_color', esc_html__( 'Badge Text', 'techoven-aew' ), '--toaew-mt-badge-color', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'arrow_bg', esc_html__( 'Arrow Background', 'techoven-aew' ), '--toaew-mt-arrow-bg', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'arrow_color', esc_html__( 'Arrow', 'techoven-aew' ), '--toaew-mt-arrow-color', '{{WRAPPER}} .toaew-mt' );

		$this->end_controls_section();
	}

	/**
	 * Style: markers and line.
	 *
	 * @return void
	 */
	private function toaew_controls_style_markers() {
		$this->start_controls_section(
			'section_style_markers',
			array(
				'label' => esc_html__( 'Markers & Line', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'marker',
			array(
				'label'   => esc_html__( 'Marker', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'ring',
				'options' => array(
					'ring'    => esc_html__( 'Ring', 'techoven-aew' ),
					'dot'     => esc_html__( 'Dot', 'techoven-aew' ),
					'target'  => esc_html__( 'Ring with a dot', 'techoven-aew' ),
					'number'  => esc_html__( 'Number', 'techoven-aew' ),
					'icon'    => esc_html__( 'Icon', 'techoven-aew' ),
					'square'  => esc_html__( 'Square', 'techoven-aew' ),
					'diamond' => esc_html__( 'Diamond', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'mark_look',
			array(
				'label'     => esc_html__( 'Number / Icon Marker', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'filled',
				'options'   => array(
					'filled'  => esc_html__( 'Filled circle', 'techoven-aew' ),
					'outline' => esc_html__( 'In a ring', 'techoven-aew' ),
				),
				'condition' => array( 'marker' => array( 'number', 'icon' ) ),
			)
		);

		$this->add_responsive_control(
			'marker_size',
			array(
				'label'      => esc_html__( 'Marker Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 80 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-size: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'marker_border',
			array(
				'label'      => esc_html__( 'Marker Border', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-bw: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'current_scale',
			array(
				'label'     => esc_html__( 'Current Marker Size (x)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 1, 'max' => 2, 'step' => 0.05 ) ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-current-scale: {{SIZE}};',
				),
			)
		);

		$this->add_responsive_control(
			'halo_size',
			array(
				'label'      => esc_html__( 'Glow Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 30 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-halo-size: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon / Number Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 6, 'max' => 48 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-icon: {{SIZE}}px;',
				),
				'condition'  => array( 'marker' => array( 'number', 'icon' ) ),
			)
		);

		$this->add_control(
			'line_style',
			array(
				'label'     => esc_html__( 'Line Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'solid',
				'options'   => array(
					'solid'  => esc_html__( 'Solid', 'techoven-aew' ),
					'dashed' => esc_html__( 'Dashed', 'techoven-aew' ),
					'dotted' => esc_html__( 'Dotted', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-ls: {{VALUE}};',
				),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Line Thickness', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 12 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-lw: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'line_gap',
			array(
				'label'      => esc_html__( 'Space Between Line And Markers', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 20 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-line-gap: {{SIZE}}px;',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: dates, titles, text, badges and spacing.
	 *
	 * @return void
	 */
	private function toaew_controls_style_text() {
		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text & Spacing', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'date_typography', esc_html__( 'Date Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mt__date' );
		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mt__title' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mt__text' );
		$this->toaew_typography( 'badge_typography', esc_html__( 'Badge Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mt__badge' );
		$this->toaew_typography( 'number_typography', esc_html__( 'Number Typography (Number markers)', 'techoven-aew' ), '{{WRAPPER}} .toaew-mt__num' );

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Space Between Milestones', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-gap: {{SIZE}}px;',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'date_space',
			array(
				'label'      => esc_html__( 'Space Between Date And Line', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-date-space: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'text_space',
			array(
				'label'      => esc_html__( 'Space Between Line And Text', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-text-space: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'title_space',
			array(
				'label'      => esc_html__( 'Space Below Titles', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-title-space: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'text_width',
			array(
				'label'      => esc_html__( 'Text Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 80, 'max' => 800 ),
					'%'  => array( 'min' => 30, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-text-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'badge_padding',
			array(
				'label'      => esc_html__( 'Badge Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt__badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'badge_radius',
			array(
				'label'      => esc_html__( 'Badge Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-badge-radius: {{SIZE}}px;',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: icons beside the headings.
	 *
	 * @return void
	 */
	private function toaew_controls_style_head_icons() {
		$this->start_controls_section(
			'section_style_head_icons',
			array(
				'label' => esc_html__( 'Heading Icons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'hicon_box',
			array(
				'label'        => esc_html__( 'Icon In A Box', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'hicon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-hicon: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'hicon_box_size',
			array(
				'label'      => esc_html__( 'Box Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 16, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-hicon-box: {{SIZE}}px;',
				),
				'condition'  => array( 'hicon_box' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'hicon_radius',
			array(
				'label'      => esc_html__( 'Box Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 50 ),
					'%'  => array( 'min' => 0, 'max' => 50 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-hicon-radius: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'hicon_box' => 'yes' ),
			)
		);

		$this->add_control(
			'hicon_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Pick each icon under Milestones → Icon Beside The Heading. Colours are under Style → Colours.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style: cards.
	 *
	 * @return void
	 */
	private function toaew_controls_style_cards() {
		$this->start_controls_section(
			'section_style_cards',
			array(
				'label' => esc_html__( 'Text In Cards', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'        => esc_html__( 'Put The Text In Cards', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->toaew_color( 'card_bg', esc_html__( 'Card Background', 'techoven-aew' ), '--toaew-mt-card-bg', '{{WRAPPER}} .toaew-mt', '', array() );
		$this->toaew_color( 'card_border', esc_html__( 'Card Border', 'techoven-aew' ), '--toaew-mt-card-border', '{{WRAPPER}} .toaew-mt' );
		$this->toaew_color( 'card_current_border', esc_html__( 'Current Card Border', 'techoven-aew' ), '--toaew-mt-card-current', '{{WRAPPER}} .toaew-mt' );

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Card Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-mt--cards .toaew-mt__body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .toaew-mt' => '--toaew-mt-card-radius: {{SIZE}}px;',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-mt--cards .toaew-mt__body',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Work out each milestone's status: done, current, upcoming or none.
	 *
	 * One current milestone (marked, or from the dates) makes the ones before
	 * it done and the ones after it upcoming, unless they are marked otherwise.
	 *
	 * @param array  $items   Milestones.
	 * @param bool   $by_date Pick the current one from the dates.
	 * @param string $today   Today, Y-m-d.
	 * @return array{0: string[], 1: int} States, and the current index (-1 = none).
	 */
	public static function toaew_states( array $items, $by_date, $today ) {
		$states  = array();
		$current = -1;

		foreach ( array_values( $items ) as $index => $item ) {
			$state = (string) ( $item['state'] ?? '' );
			$when  = self::toaew_day( $item['when'] ?? '' );

			if ( $by_date && '' !== $when ) {
				if ( $when < $today ) {
					$state = 'done';
				} elseif ( -1 === $current ) {
					$state = 'current';
				} else {
					$state = 'upcoming';
				}
			} elseif ( 'current' === $state && -1 !== $current ) {
				$state = '';
			}

			if ( 'current' === $state && -1 === $current ) {
				$current = $index;
			}
			$states[ $index ] = in_array( $state, array( 'done', 'current', 'upcoming' ), true ) ? $state : '';
		}

		if ( -1 !== $current ) {
			foreach ( $states as $index => $state ) {
				if ( '' === $state ) {
					$states[ $index ] = $index < $current ? 'done' : 'upcoming';
				}
			}
		}

		return array( $states, $current );
	}

	/**
	 * A date control value as Y-m-d, or ''.
	 *
	 * @param mixed $value Value such as "2027-04-01" or "2027-04-01 00:00".
	 * @return string
	 */
	public static function toaew_day( $value ) {
		return is_string( $value ) && preg_match( '/^(\d{4}-\d{2}-\d{2})/', trim( $value ), $m ) ? $m[1] : '';
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? array_values( $settings['items'] ) : array();

		if ( ! $items ) {
			return;
		}

		$layout  = toaew_css_choice( $settings['layout'] ?? 'horizontal', array( 'horizontal', 'zigzag', 'vertical', 'alternate' ), 'horizontal' );
		$across  = in_array( $layout, array( 'horizontal', 'zigzag' ), true );
		$by_date = 'yes' === ( $settings['by_date'] ?? '' );
		$today   = function_exists( 'current_time' ) ? current_time( 'Y-m-d' ) : gmdate( 'Y-m-d' );
		$marker  = toaew_css_choice( $settings['marker'] ?? 'ring', array( 'ring', 'dot', 'target', 'number', 'icon', 'square', 'diamond' ), 'ring' );
		$reveal  = toaew_css_choice( $settings['reveal'] ?? 'draw', array( 'draw', 'rise', 'none' ), 'draw' );
		$d_tag   = toaew_heading_tag( $settings['date_tag'] ?? 'h3', 'h3' );
		$t_tag   = toaew_heading_tag( $settings['title_tag'] ?? 'h4', 'h4' );
		$auto    = $by_date ? trim( (string) ( $settings['auto_badge'] ?? '' ) ) : '';

		list( $states ) = self::toaew_states( $items, $by_date, $today );

		$classes = array(
			'toaew-mt',
			'toaew-mt--l-' . $layout,
			'toaew-mt--m-' . $marker,
			'toaew-mt--bleed-' . toaew_css_choice( $settings['bleed'] ?? 'end', array( 'none', 'end', 'start', 'both' ), 'end' ),
			'toaew-mt--done-' . toaew_css_choice( $settings['done_look'] ?? 'same', array( 'same', 'filled', 'check' ), 'same' ),
			'toaew-mt--a-' . $reveal,
		);
		if ( $across ) {
			$classes[] = 'toaew-mt--stack-' . toaew_css_choice( $settings['stack'] ?? 'mobile', array( 'mobile', 'tablet', 'none' ), 'mobile' );
		}
		if ( 'horizontal' === $layout && 'below' === ( $settings['date_place'] ?? 'above' ) ) {
			$classes[] = 'toaew-mt--date-below';
		}
		if ( 'alternate' === $layout && 'yes' === ( $settings['stack_alternate'] ?? 'yes' ) ) {
			$classes[] = 'toaew-mt--stack-mobile';
		}
		if ( 'yes' === ( $settings['progress'] ?? '' ) ) {
			$classes[] = 'toaew-mt--progress';
		}
		if ( 'yes' === ( $settings['pulse'] ?? '' ) ) {
			$classes[] = 'toaew-mt--pulse';
		}
		if ( 'yes' === ( $settings['cards'] ?? '' ) ) {
			$classes[] = 'toaew-mt--cards';
		}
		if ( in_array( $marker, array( 'number', 'icon' ), true ) && 'outline' === ( $settings['mark_look'] ?? 'filled' ) ) {
			$classes[] = 'toaew-mt--mark-outline';
		}
		if ( 'yes' === ( $settings['hicon_box'] ?? 'yes' ) ) {
			$classes[] = 'toaew-mt--hicon-box';
		}

		$data  = array(
			'byDate' => $by_date,
			'badge'  => $auto,
			'arrows' => $across && 'yes' === ( $settings['arrows'] ?? 'yes' ),
		);
		$label = trim( (string) ( $settings['list_label'] ?? '' ) );
		$uid   = 'toaew-mt-' . sanitize_html_class( (string) $this->get_id() );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="--toaew-mt-count:<?php echo (int) count( $items ); ?>" data-settings="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
			<?php if ( $data['arrows'] ) : ?>
				<div class="toaew-mt__arrows" hidden>
					<button type="button" class="toaew-mt__arrow toaew-mt__arrow--prev" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-label="<?php esc_attr_e( 'Earlier milestones', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg></button>
					<button type="button" class="toaew-mt__arrow toaew-mt__arrow--next" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-label="<?php esc_attr_e( 'Later milestones', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg></button>
				</div>
			<?php endif; ?>
			<div class="toaew-mt__viewport" id="<?php echo esc_attr( $uid ); ?>">
				<ol class="toaew-mt__list"<?php echo '' !== $label ? ' aria-label="' . esc_attr( $label ) . '"' : ''; ?>>
					<?php
					foreach ( $items as $index => $item ) {
						$this->toaew_item( $item, $index, $states[ $index ], $marker, $d_tag, $t_tag, $auto );
					}
					?>
				</ol>
			</div>
		</div>
		<?php
	}

	/**
	 * A milestone's title, linked when the milestone has a link.
	 *
	 * @param string $title Title.
	 * @param string $tag   HTML tag.
	 * @param string $link  Render attribute key of the link, or ''.
	 * @param string $extra Extra classes (with a leading space).
	 * @return void
	 */
	private function toaew_title( $title, $tag, $link, $extra ) {
		?>
		<<?php echo esc_attr( $tag ); ?> class="toaew-mt__title<?php echo esc_attr( $extra ); ?>">
			<?php if ( '' !== $link ) : ?>
				<a <?php $this->print_render_attribute_string( $link ); ?>><?php echo esc_html( $title ); ?></a>
			<?php else : ?>
				<?php echo esc_html( $title ); ?>
			<?php endif; ?>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}

	/**
	 * One milestone.
	 *
	 * @param array  $item   Milestone.
	 * @param int    $index  Position.
	 * @param string $state  done, current, upcoming or ''.
	 * @param string $marker Marker style.
	 * @param string $d_tag  Date tag.
	 * @param string $t_tag  Title tag.
	 * @param string $auto   Badge for the current milestone from the dates.
	 * @return void
	 */
	private function toaew_item( array $item, $index, $state, $marker, $d_tag, $t_tag, $auto ) {
		$date    = trim( (string) ( $item['date'] ?? '' ) );
		$title   = trim( (string) ( $item['title'] ?? '' ) );
		$text    = trim( (string) ( $item['text'] ?? '' ) );
		$badge   = trim( (string) ( $item['badge'] ?? '' ) );
		$when    = self::toaew_day( $item['when'] ?? '' );
		$mark_text = trim( (string) ( $item['marker_text'] ?? '' ) );
		$id      = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $item['item_id'] ?? '' ) );
		$classes = 'toaew-mt__item elementor-repeater-item-' . sanitize_html_class( (string) ( $item['_id'] ?? $index ) ) . ( '' !== $state ? ' is-' . $state : '' );
		$extra   = toaew_sanitize_class_list( (string) ( $item['item_class'] ?? '' ) );
		$classes .= '' !== $extra ? ' ' . $extra : '';
		$link    = 'mt_link_' . $index;
		$linked  = ! empty( $item['link']['url'] );

		// No date: the title goes up beside the heading icon, as the heading.
		$title_up = '' === $date && '' !== $title;

		// The date's own badge wins; the automatic one goes on the current milestone.
		$auto_on = '' === $badge && '' !== $auto && 'current' === $state;

		if ( $linked ) {
			$this->add_link_attributes( $link, $item['link'] );
			$this->add_render_attribute( $link, 'class', 'toaew-mt__link' );
		}

		$attrs = ' class="' . esc_attr( $classes ) . '" style="--i:' . (int) $index . '"';
		$attrs .= '' !== $id ? ' id="' . esc_attr( $id ) . '"' : '';
		$attrs .= '' !== $when ? ' data-when="' . esc_attr( $when ) . '"' : '';
		$manual = toaew_css_choice( (string) ( $item['state'] ?? '' ), array( 'done', 'current', 'upcoming' ), '' );
		$attrs .= '' !== $manual ? ' data-state="' . esc_attr( $manual ) . '"' : '';
		$attrs .= '' !== $badge ? ' data-own-badge' : '';
		$attrs .= 'current' === $state ? ' aria-current="step"' : '';
		?>
		<li<?php echo $attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
			<div class="toaew-mt__content">
				<div class="toaew-mt__head">
					<?php if ( ! empty( $item['head_icon']['value'] ) ) : ?>
						<span class="toaew-mt__hicon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $item['head_icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $date ) : ?>
						<<?php echo esc_attr( $d_tag ); ?> class="toaew-mt__date">
							<?php if ( $linked && '' === $title ) : ?>
								<a <?php $this->print_render_attribute_string( $link ); ?>><?php echo esc_html( $date ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $date ); ?>
							<?php endif; ?>
						</<?php echo esc_attr( $d_tag ); ?>>
					<?php endif; ?>
					<?php if ( $title_up ) : ?>
						<?php $this->toaew_title( $title, $t_tag, $linked ? $link : '', ' toaew-mt__title--head' ); ?>
					<?php endif; ?>
					<?php if ( '' !== $badge || $auto_on ) : ?>
						<span class="toaew-mt__badge<?php echo $auto_on ? ' is-auto' : ''; ?>"><?php echo esc_html( '' !== $badge ? $badge : $auto ); ?></span>
					<?php endif; ?>
				</div>
				<?php if ( ( '' !== $title && ! $title_up ) || '' !== $text ) : ?>
					<div class="toaew-mt__body">
						<?php if ( '' !== $title && ! $title_up ) : ?>
							<?php $this->toaew_title( $title, $t_tag, $linked ? $link : '', '' ); ?>
						<?php endif; ?>
						<?php if ( '' !== $text ) : ?>
							<div class="toaew-mt__text"><?php echo wp_kses( nl2br( $text, false ), toaew_inline_kses() ); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="toaew-mt__rail" aria-hidden="true">
				<span class="toaew-mt__marker">
					<?php if ( 'number' === $marker ) : ?>
						<span class="toaew-mt__num"><?php echo '' !== $mark_text ? esc_html( $mark_text ) : (int) $index + 1; ?></span>
					<?php elseif ( 'icon' === $marker && ! empty( $item['icon']['value'] ) ) : ?>
						<span class="toaew-mt__icon"><?php \Elementor\Icons_Manager::render_icon( $item['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
					<?php endif; ?>
					<svg class="toaew-mt__tick" viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
				</span>
			</div>
		</li>
		<?php
	}
}
