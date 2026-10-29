<?php
/**
 * Widget: TOS Process Steps
 *
 * Numbered process steps grouped into labelled phases, with arrow rails
 * between nodes that draw in sequence when the section enters the viewport.
 * Any column count works: process-flow.js marks row ends so rails never
 * point off the edge, and switches to a vertical timeline when the grid
 * collapses to one column.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Process Flow widget.
 */
class TOAEW_Widget_Process_Flow extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'process-flow';

	/**
	 * Built-in line icons (24×24, stroke-based).
	 *
	 * @var array<string, string>
	 */
	const TOAEW_ICONS = array(
		'search'    => '<circle cx="10" cy="10" r="6"/><path d="M14.5 14.5 20 20"/>',
		'scales'    => '<path d="M12 4v16M8 20h8M5 7h14M5 7l-3 6a3 3 0 0 0 6 0zM19 7l-3 6a3 3 0 0 0 6 0z"/>',
		'blueprint' => '<rect x="3" y="4" width="18" height="16"/><path d="M3 11h7v9M14 4v7h7M14 15h3"/>',
		'helmet'    => '<path d="M4 16a8 8 0 0 1 16 0M2.5 16h19v3h-19zM10 9V5.5h4V9"/>',
		'key'       => '<circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M17 6l2 2M14.5 8.5l2 2"/>',
		'trend'     => '<path d="M3 17l6-6 4 4 8-8M15 7h6v6"/>',
		'report'    => '<rect x="4" y="3" width="16" height="18"/><path d="M8.5 17v-4M12 17v-7M15.5 17v-2"/>',
		'exit'      => '<path d="M10 4H4v16h6M14 8l4 4-4 4M18 12H9"/>',
		'loop'      => '<path d="M20 12a8 8 0 0 1-14.3 4.9M4 12a8 8 0 0 1 14.3-4.9M18.5 3v4.2h-4.2M5.5 21v-4.2h4.2"/>',
		'check'     => '<circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.5 2.5L16 9.5"/>',
		'users'     => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6.5 6.5 0 0 1 3.5 6"/>',
		'home'      => '<path d="M3 11l9-7 9 7M5 9.5V20h14V9.5M10 20v-6h4v6"/>',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-process-flow';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Process Steps', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-flow';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'process', 'steps', 'phases', 'ecosystem', 'timeline', 'flow', 'techoven', 'tos', 'phased' );
	}

	/**
	 * Built-in icon options for the SELECT control.
	 *
	 * @return array<string, string>
	 */
	private function toaew_icon_options() {
		return array(
			'search'    => esc_html__( 'Magnifier', 'techoven-aew' ),
			'scales'    => esc_html__( 'Scales', 'techoven-aew' ),
			'blueprint' => esc_html__( 'Floor plan', 'techoven-aew' ),
			'helmet'    => esc_html__( 'Hard hat', 'techoven-aew' ),
			'key'       => esc_html__( 'Key', 'techoven-aew' ),
			'trend'     => esc_html__( 'Trend up', 'techoven-aew' ),
			'report'    => esc_html__( 'Report', 'techoven-aew' ),
			'exit'      => esc_html__( 'Exit', 'techoven-aew' ),
			'loop'      => esc_html__( 'Loop', 'techoven-aew' ),
			'check'     => esc_html__( 'Check', 'techoven-aew' ),
			'users'     => esc_html__( 'People', 'techoven-aew' ),
			'home'      => esc_html__( 'House', 'techoven-aew' ),
		);
	}

	/**
	 * Default steps (mirrors the reference design).
	 *
	 * @return array<int, array<string, string>>
	 */
	private function toaew_default_steps() {
		return array(
			array(
				'phase'   => esc_html__( 'Plan and build', 'techoven-aew' ),
				'builtin' => 'search',
				'title'   => esc_html__( 'Discover', 'techoven-aew' ),
				'text'    => esc_html__( 'Workshops, research and goal setting. We learn how your business works before proposing anything.', 'techoven-aew' ),
			),
			array(
				'builtin' => 'scales',
				'title'   => esc_html__( 'Strategy', 'techoven-aew' ),
				'text'    => esc_html__( 'Scope, budget and success metrics agreed up front, so every later decision has a clear reference point.', 'techoven-aew' ),
			),
			array(
				'builtin' => 'blueprint',
				'title'   => esc_html__( 'Design', 'techoven-aew' ),
				'text'    => esc_html__( 'Concepts, prototypes and reviews with your team until the solution is right — not just finished.', 'techoven-aew' ),
			),
			array(
				'builtin' => 'helmet',
				'title'   => esc_html__( 'Build', 'techoven-aew' ),
				'text'    => esc_html__( 'Delivery by our own specialists, with weekly progress updates and quality checks at every milestone.', 'techoven-aew' ),
			),
			array(
				'phase'   => esc_html__( 'Launch and grow', 'techoven-aew' ),
				'builtin' => 'key',
				'title'   => esc_html__( 'Launch', 'techoven-aew' ),
				'text'    => esc_html__( 'A planned go-live with testing, training and a clear handover — handled by the team that built it.', 'techoven-aew' ),
			),
			array(
				'builtin' => 'trend',
				'title'   => esc_html__( 'Grow', 'techoven-aew' ),
				'text'    => esc_html__( 'Marketing, optimisation and new features driven by real usage data, not guesswork.', 'techoven-aew' ),
			),
			array(
				'builtin' => 'report',
				'title'   => esc_html__( 'Report', 'techoven-aew' ),
				'text'    => esc_html__( 'Regular reporting on the numbers that matter. If something underperforms, you hear it from us first.', 'techoven-aew' ),
			),
			array(
				'builtin' => 'exit',
				'title'   => esc_html__( 'Evolve', 'techoven-aew' ),
				'text'    => esc_html__( 'Review results, capture lessons and plan the next phase so progress compounds over time.', 'techoven-aew' ),
			),
		);
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_header();
		$this->toaew_content_steps();
		$this->toaew_content_note();
		$this->toaew_content_layout();
		$this->toaew_style_header();
		$this->toaew_style_phase();
		$this->toaew_style_nodes();
		$this->toaew_style_cards();
		$this->toaew_style_note();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-pflow__title', 'align' => true ),
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-pflow__card' ),
				'ctitle' => array( 'type' => 'text', 'label' => esc_html__( 'Card Title', 'techoven-aew' ), 'selector' => '.toaew-pflow__card-title' ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Icons', 'techoven-aew' ), 'selector' => '.toaew-pflow__icon' ),
				'node' => array( 'type' => 'box', 'label' => esc_html__( 'Nodes', 'techoven-aew' ), 'selector' => '.toaew-pflow__node' ),
			)
		);
	}

	/**
	 * Header content.
	 *
	 * @return void
	 */
	private function toaew_content_header() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Header', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'kicker',
			array(
				'label'   => esc_html__( 'Kicker', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'HOW WE WORK', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'description' => esc_html__( 'Wrap words in {curly braces} to highlight them.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => esc_html__( 'Eight steps. {One team} responsible for every one.', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Steps content.
	 *
	 * @return void
	 */
	private function toaew_content_steps() {
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Steps', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'phase',
			array(
				'label'       => esc_html__( 'Start New Phase', 'techoven-aew' ),
				'description' => esc_html__( 'Fill in to begin a new phase (with this label) at this step. Leave empty to continue the current phase.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => '',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'number',
			array(
				'label'       => esc_html__( 'Node Label', 'techoven-aew' ),
				'description' => esc_html__( 'Leave empty for automatic numbering (01, 02…).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
			)
		);

		$repeater->add_control(
			'icon_type',
			array(
				'label'   => esc_html__( 'Icon', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'builtin',
				'options' => array(
					'builtin' => esc_html__( 'Built-in line icon', 'techoven-aew' ),
					'custom'  => esc_html__( 'Icon library / SVG', 'techoven-aew' ),
					'none'    => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'builtin',
			array(
				'label'     => esc_html__( 'Line Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'check',
				'options'   => $this->toaew_icon_options(),
				'condition' => array( 'icon_type' => 'builtin' ),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'     => esc_html__( 'Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-check',
					'library' => 'fa-solid',
				),
				'condition' => array( 'icon_type' => 'custom' ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Step', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Describe what happens at this stage.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ phase ? "▸ " + phase + " — " : "" }}{{ title }}',
				'default'     => $this->toaew_default_steps(),
			)
		);

		$this->add_control(
			'card_title_tag',
			array(
				'label'   => esc_html__( 'Step Title HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Footer note content.
	 *
	 * @return void
	 */
	private function toaew_content_note() {
		$this->start_controls_section(
			'section_note',
			array(
				'label' => esc_html__( 'Footer Note', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'show_note',
			array(
				'label'        => esc_html__( 'Show Note', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'note_icon',
			array(
				'label'     => esc_html__( 'Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'loop',
				'options'   => array_merge( array( '' => esc_html__( 'None', 'techoven-aew' ) ), $this->toaew_icon_options() ),
				'condition' => array( 'show_note' => 'yes' ),
			)
		);

		$this->add_control(
			'note_text',
			array(
				'label'       => esc_html__( 'Text', 'techoven-aew' ),
				'description' => esc_html__( 'Allowed: <strong>, <em>, <a>, <br>.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => '<strong>' . esc_html__( 'Step 08 feeds step 01.', 'techoven-aew' ) . '</strong> ' . esc_html__( 'What we learn after each cycle shapes the next one.', 'techoven-aew' ),
				'condition'   => array( 'show_note' => 'yes' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Layout content.
	 *
	 * @return void
	 */
	private function toaew_content_layout() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout & Animation', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
				'description'    => esc_html__( 'At 1 column the steps become a vertical timeline.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-cols: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 30 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 22 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'phase_spacing',
			array(
				'label'      => esc_html__( 'Space Between Phases', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 54 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 22 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-phase-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'connect_phases',
			array(
				'label'        => esc_html__( 'Continue Line Between Phases', 'techoven-aew' ),
				'description'  => esc_html__( 'In the vertical (1 column) layout, run the line from the last step of a phase into the next phase.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'animate',
			array(
				'label'        => esc_html__( 'Draw Rails On Scroll', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'stagger',
			array(
				'label'     => esc_html__( 'Delay Between Steps (ms)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 600, 'step' => 10 ) ),
				'default'   => array( 'size' => 160 ),
				'condition' => array( 'animate' => 'yes' ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-stagger: {{SIZE}}ms;',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Header styles.
	 *
	 * @return void
	 */
	private function toaew_style_header() {
		$this->start_controls_section(
			'section_style_header',
			array(
				'label' => esc_html__( 'Header', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'kicker_color',
			array(
				'label'     => esc_html__( 'Kicker Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__kicker' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'kicker_typography', esc_html__( 'Kicker Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pflow__kicker', array( 'family' => 'Open Sans', 'size' => 15, 'spacing' => 0.12 ) );

		$this->add_responsive_control(
			'kicker_spacing',
			array(
				'label'      => esc_html__( 'Kicker Bottom Spacing', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 22 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__kicker' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'highlight_color',
			array(
				'label'     => esc_html__( 'Highlight Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__hl' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography(
			'title_typography',
			esc_html__( 'Title Typography', 'techoven-aew' ),
			'{{WRAPPER}} .toaew-pflow__title',
			array(
				'family'      => 'Bebas Neue',
				'weight'      => '400',
				'transform'   => 'uppercase',
				'size'        => 76,
				'size_tablet' => 54,
				'size_mobile' => 40,
				'line_height' => 0.95,
				'spacing'     => 0.005,
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Title Bottom Spacing', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 64 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 44 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Phase label styles.
	 *
	 * @return void
	 */
	private function toaew_style_phase() {
		$this->start_controls_section(
			'section_style_phase',
			array(
				'label' => esc_html__( 'Phase Labels', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'phase_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__phase-label' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'phase_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pflow__phase-label', array( 'family' => 'Open Sans', 'weight' => '600', 'size' => 13, 'spacing' => 0.14, 'transform' => 'uppercase' ) );

		$this->add_control(
			'phase_line_color',
			array(
				'label'     => esc_html__( 'Divider Line Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#DAD9D4',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-divider: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'phase_label_spacing',
			array(
				'label'      => esc_html__( 'Bottom Spacing', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 26 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__phase-label' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Node + rail styles.
	 *
	 * @return void
	 */
	private function toaew_style_nodes() {
		$this->start_controls_section(
			'section_style_nodes',
			array(
				'label' => esc_html__( 'Nodes & Rails', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'node_size',
			array(
				'label'      => esc_html__( 'Node Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 24, 'max' => 96 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 46 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-node: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'node_bg',
			array(
				'label'     => esc_html__( 'Node Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#152637',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-node-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'node_color',
			array(
				'label'     => esc_html__( 'Node Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#9AB8D6',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-node-color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'node_typography', esc_html__( 'Node Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pflow__node', array( 'family' => 'Bebas Neue', 'weight' => '400', 'size' => 22, 'spacing' => 0.04 ) );

		$this->add_control(
			'rail_color',
			array(
				'label'     => esc_html__( 'Rail & Arrow Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-rail: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'rail_width',
			array(
				'label'      => esc_html__( 'Rail Thickness', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 6, 'step' => 0.5 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 1.5 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-rail-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'show_arrows',
			array(
				'label'        => esc_html__( 'Arrow Heads', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Card styles.
	 *
	 * @return void
	 */
	private function toaew_style_cards() {
		$this->start_controls_section(
			'section_style_cards',
			array(
				'label' => esc_html__( 'Cards', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#E6E5E1',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_accent',
			array(
				'label'     => esc_html__( 'Top Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__card' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_accent_width',
			array(
				'label'      => esc_html__( 'Top Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__card' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'default'    => array(
					'top'      => 28,
					'right'    => 26,
					'bottom'   => 30,
					'left'     => 26,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => 22,
					'right'    => 20,
					'bottom'   => 24,
					'left'     => 20,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__card' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-pflow__card',
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-icon: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 30 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-icon-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'icon_stroke',
			array(
				'label'     => esc_html__( 'Line Icon Stroke', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.5, 'max' => 3, 'step' => 0.1 ) ),
				'default'   => array( 'size' => 1.3 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow' => '--toaew-pflow-stroke: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'card_title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__card-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography(
			'card_title_typography',
			esc_html__( 'Title Typography', 'techoven-aew' ),
			'{{WRAPPER}} .toaew-pflow__card-title',
			array(
				'family'      => 'Bebas Neue',
				'weight'      => '400',
				'transform'   => 'uppercase',
				'size'        => 30,
				'size_mobile' => 27,
				'line_height' => 1,
				'spacing'     => 0.02,
			)
		);

		$this->add_control(
			'card_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4B4B4B',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__card-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'card_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pflow__card-text', array( 'family' => 'Open Sans', 'weight' => '400', 'size' => 15, 'line_height' => 1.65 ) );

		$this->end_controls_section();
	}

	/**
	 * Footer note styles.
	 *
	 * @return void
	 */
	private function toaew_style_note() {
		$this->start_controls_section(
			'section_style_note',
			array(
				'label'     => esc_html__( 'Footer Note', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_note' => 'yes' ),
			)
		);

		$this->add_control(
			'note_border',
			array(
				'label'     => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#DAD9D4',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__note' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'note_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__note' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'note_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4B4B4B',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__note' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'note_strong_color',
			array(
				'label'     => esc_html__( 'Bold Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .toaew-pflow__note strong, {{WRAPPER}} .toaew-pflow__note b' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'note_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pflow__note', array( 'family' => 'Open Sans', 'size' => 15, 'line_height' => 1.5 ) );

		$this->add_responsive_control(
			'note_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pflow__note' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Built-in line icon markup.
	 *
	 * @param string $key Icon key.
	 * @return string
	 */
	private function toaew_line_icon( $key ) {
		if ( ! isset( self::TOAEW_ICONS[ $key ] ) ) {
			return '';
		}

		return '<svg class="toaew-pflow__line-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . self::TOAEW_ICONS[ $key ] . '</svg>';
	}

	/**
	 * Group steps into phases.
	 *
	 * @param array $steps Repeater rows.
	 * @return array<int, array{label: string, steps: array}>
	 */
	private function toaew_phases( array $steps ) {
		$phases = array();

		foreach ( $steps as $step ) {
			$label = isset( $step['phase'] ) ? trim( (string) $step['phase'] ) : '';

			if ( empty( $phases ) || '' !== $label ) {
				$phases[] = array(
					'label' => $label,
					'steps' => array(),
				);
			}

			$phases[ count( $phases ) - 1 ]['steps'][] = $step;
		}

		return $phases;
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$steps    = ! empty( $settings['steps'] ) && is_array( $settings['steps'] ) ? $settings['steps'] : array();
		$tag      = toaew_heading_tag( $settings['title_tag'] ?? 'h2', 'h2' );
		$card_tag = toaew_heading_tag( $settings['card_title_tag'] ?? 'h3', 'h3' );
		$phases   = $this->toaew_phases( $steps );
		$title_id = 'toaew-pflow-title-' . $this->get_id();

		$classes = array( 'toaew-pflow' );
		if ( 'yes' === ( $settings['animate'] ?? 'yes' ) ) {
			$classes[] = 'toaew-pflow--animate';
		}
		if ( 'yes' === ( $settings['show_arrows'] ?? 'yes' ) ) {
			$classes[] = 'toaew-pflow--arrows';
		}
		if ( 'yes' === ( $settings['connect_phases'] ?? 'yes' ) ) {
			$classes[] = 'toaew-pflow--bridge';
		}

		$counter = 0;
		?>
		<section class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"<?php echo ! empty( $settings['title'] ) ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ''; ?>>
			<?php if ( ! empty( $settings['kicker'] ) ) : ?>
				<p class="toaew-pflow__kicker"><?php echo esc_html( $settings['kicker'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $settings['title'] ) ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="toaew-pflow__title" id="<?php echo esc_attr( $title_id ); ?>"><?php echo toaew_highlight_text( $settings['title'], 'toaew-pflow__hl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_highlight_text(). ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>

			<?php foreach ( $phases as $phase_index => $phase ) : ?>
				<div class="toaew-pflow__phase">
					<?php if ( '' !== $phase['label'] ) : ?>
						<p class="toaew-pflow__phase-label"><?php echo esc_html( $phase['label'] ); ?></p>
					<?php endif; ?>
					<ol class="toaew-pflow__grid" start="<?php echo esc_attr( (string) ( $counter + 1 ) ); ?>">
						<?php foreach ( $phase['steps'] as $step ) : ?>
							<?php
							++$counter;
							$number = isset( $step['number'] ) && '' !== trim( (string) $step['number'] ) ? $step['number'] : str_pad( (string) $counter, 2, '0', STR_PAD_LEFT );
							$type   = toaew_css_choice( $step['icon_type'] ?? 'builtin', array( 'builtin', 'custom', 'none' ), 'builtin' );
							?>
							<li class="toaew-pflow__step" style="<?php echo esc_attr( '--i:' . ( $counter - 1 ) ); ?>">
								<span class="toaew-pflow__node" aria-hidden="true"><?php echo esc_html( $number ); ?></span>
								<div class="toaew-pflow__card">
									<?php if ( 'builtin' === $type ) : ?>
										<?php echo $this->toaew_line_icon( $step['builtin'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG from a whitelist. ?>
									<?php elseif ( 'custom' === $type && ! empty( $step['icon']['value'] ) ) : ?>
										<span class="toaew-pflow__icon"><?php \Elementor\Icons_Manager::render_icon( $step['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
									<?php endif; ?>
									<?php if ( ! empty( $step['title'] ) ) : ?>
										<<?php echo esc_attr( $card_tag ); ?> class="toaew-pflow__card-title"><?php echo esc_html( $step['title'] ); ?></<?php echo esc_attr( $card_tag ); ?>>
									<?php endif; ?>
									<?php if ( ! empty( $step['text'] ) ) : ?>
										<p class="toaew-pflow__card-text"><?php echo esc_html( $step['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endforeach; ?>

			<?php if ( 'yes' === ( $settings['show_note'] ?? 'yes' ) && ! empty( $settings['note_text'] ) ) : ?>
				<div class="toaew-pflow__note">
					<?php echo $this->toaew_line_icon( $settings['note_icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG from a whitelist. ?>
					<span><?php echo wp_kses( $settings['note_text'], toaew_inline_kses() ); ?></span>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
