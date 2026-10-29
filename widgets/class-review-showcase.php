<?php
/**
 * Widget: TOS Ratings & Reviews
 *
 * Header, rating score cards and customer quote cards shown as a seamless,
 * pausable marquee (or a static grid), plus a source note.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Review Showcase widget.
 */
class TOAEW_Widget_Review_Showcase extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'review-showcase';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-review-showcase';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Ratings & Reviews', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-review';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'reviews', 'ratings', 'score', 'testimonials', 'marquee', 'techoven', 'tos', 'review', 'showcase' );
	}

	/**
	 * Default quotes (mirrors the reference design).
	 *
	 * @return array<int, array<string, string>>
	 */
	private function toaew_default_quotes() {
		$rows = array(
			array( 'Setup took an afternoon and the team was answering our questions within minutes.', 'Studio Plan', 'Maria, Operations lead' ),
			array( 'Clear, honest and fast. Exactly what we needed.', 'Business Plan', 'James, Founder' ),
			array( 'Support took our problem seriously and fixed it the same day.', 'Studio Plan', 'Priya' ),
			array( 'It quietly became the tool our whole team relies on.', 'Enterprise', 'Verified customer' ),
			array( 'They made us feel looked after from the first call to launch.', 'Business Plan', 'Verified customer' ),
			array( 'Powerful without being complicated. I recommend it to everyone.', 'Studio Plan', 'Daniel' ),
			array( 'Great value, and it keeps getting better with every update.', 'Business Plan', 'Sofia, Marketing manager' ),
			array( 'Small details everywhere that show how much care goes into it.', 'Studio Plan', 'Verified customer' ),
			array( 'Onboarding was something our new hires actually enjoyed.', 'Enterprise', 'Verified customer' ),
			array( 'The product is excellent and the people behind it are even better.', 'Business Plan', 'Chris, Product director' ),
		);

		return array_map(
			static function ( $row ) {
				return array(
					'quote'       => $row[0],
					'source'      => $row[1],
					'source_meta' => $row[2],
				);
			},
			$rows
		);
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_header();
		$this->toaew_content_scores();
		$this->toaew_content_quotes();
		$this->toaew_content_note();
		$this->toaew_style_header();
		$this->toaew_style_scores();
		$this->toaew_style_quotes();
		$this->toaew_style_toggle();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-rvs__title', 'align' => true ),
				'score' => array( 'type' => 'box', 'label' => esc_html__( 'Score Cards', 'techoven-aew' ), 'selector' => '.toaew-rvs__score' ),
				'quote' => array( 'type' => 'box', 'label' => esc_html__( 'Quote Cards', 'techoven-aew' ), 'selector' => '.toaew-rvs__quote' ),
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
				'default' => esc_html__( 'WHAT OUR CUSTOMERS SAY', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'description' => esc_html__( 'Wrap words in {curly braces} to highlight them.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'Our customers are {the proof.}', 'techoven-aew' ),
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
	 * Score cards content.
	 *
	 * @return void
	 */
	private function toaew_content_scores() {
		$this->start_controls_section(
			'section_scores',
			array(
				'label' => esc_html__( 'Score Cards', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'show_scores',
			array(
				'label'        => esc_html__( 'Show Score Cards', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'score',
			array(
				'label'   => esc_html__( 'Score', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '4.9',
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'suffix',
			array(
				'label'   => esc_html__( 'Score Suffix', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '/10',
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Name', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Property', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'meta',
			array(
				'label'       => esc_html__( 'Details', 'techoven-aew' ),
				'description' => esc_html__( 'New lines are kept. Allowed: <strong>, <em>, <a>.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => "120 reviews\n<strong>Rated excellent</strong>",
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'scores',
			array(
				'label'       => esc_html__( 'Score Cards', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ score }}{{ suffix }} — {{ name }}',
				'condition'   => array( 'show_scores' => 'yes' ),
				'default'     => array(
					array(
						'score' => '4.9',
						'suffix' => '/5',
						'name'  => esc_html__( 'Overall rating', 'techoven-aew' ),
						'meta'  => "1,240 reviews\n<strong>Rated excellent</strong>",
					),
					array(
						'score' => '4.8',
						'suffix' => '/5',
						'name'  => esc_html__( 'Customer support', 'techoven-aew' ),
						'meta'  => "860 reviews\n<strong>Replies in under 1 hour</strong>",
					),
					array(
						'score' => '9.5',
						'name'  => esc_html__( 'Ease of use', 'techoven-aew' ),
						'meta'  => "530 reviews\n<strong>Top rated this year</strong>",
					),
				),
			)
		);

		$this->add_responsive_control(
			'score_columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'condition'      => array( 'show_scores' => 'yes' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-rvs__scores' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Quotes content.
	 *
	 * @return void
	 */
	private function toaew_content_quotes() {
		$this->start_controls_section(
			'section_quotes',
			array(
				'label' => esc_html__( 'Quotes', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'A short, specific line from a real review.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Source (bold)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Property', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'source_meta',
			array(
				'label'   => esc_html__( 'Source Details', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Verified customer', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'quotes',
			array(
				'label'       => esc_html__( 'Quotes', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ quote }}',
				'default'     => $this->toaew_default_quotes(),
			)
		);

		$this->add_control(
			'quotes_label',
			array(
				'label'       => esc_html__( 'List Label (screen readers)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Customer reviews', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'     => esc_html__( 'Layout', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'marquee',
				'options'   => array(
					'marquee' => esc_html__( 'Scrolling marquee', 'techoven-aew' ),
					'grid'    => esc_html__( 'Static grid', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'quote_columns',
			array(
				'label'          => esc_html__( 'Grid Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'condition'      => array( 'layout' => 'grid' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-rvs__grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
			)
		);

		$this->add_control(
			'seconds_per_card',
			array(
				'label'       => esc_html__( 'Speed (seconds per card)', 'techoven-aew' ),
				'description' => esc_html__( 'Higher = slower.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 6,
				'min'         => 1,
				'max'         => 30,
				'step'        => 0.5,
				'condition'   => array( 'layout' => 'marquee' ),
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'     => esc_html__( 'Direction', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'left',
				'options'   => array(
					'left'  => esc_html__( 'Scroll left', 'techoven-aew' ),
					'right' => esc_html__( 'Scroll right', 'techoven-aew' ),
				),
				'condition' => array( 'layout' => 'marquee' ),
			)
		);

		$this->add_responsive_control(
			'card_width',
			array(
				'label'          => esc_html__( 'Card Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 200, 'max' => 640 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 380 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 290 ),
				'condition'      => array( 'layout' => 'marquee' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-rvs' => '--toaew-rvs-card-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'quote_gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 30 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs' => '--toaew-rvs-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'edge_fade',
			array(
				'label'        => esc_html__( 'Fade Edges', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout' => 'marquee' ),
			)
		);

		$this->add_control(
			'show_toggle',
			array(
				'label'        => esc_html__( 'Pause / Play Button', 'techoven-aew' ),
				'description'  => esc_html__( 'Recommended: lets visitors stop moving content (WCAG 2.2.2).', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'layout' => 'marquee' ),
			)
		);

		$this->add_control(
			'pause_label',
			array(
				'label'     => esc_html__( 'Pause Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Pause', 'techoven-aew' ),
				'condition' => array(
					'layout'      => 'marquee',
					'show_toggle' => 'yes',
				),
			)
		);

		$this->add_control(
			'play_label',
			array(
				'label'     => esc_html__( 'Play Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Play', 'techoven-aew' ),
				'condition' => array(
					'layout'      => 'marquee',
					'show_toggle' => 'yes',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Note content.
	 *
	 * @return void
	 */
	private function toaew_content_note() {
		$this->start_controls_section(
			'section_note',
			array(
				'label' => esc_html__( 'Source Note', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'note',
			array(
				'label'       => esc_html__( 'Note', 'techoven-aew' ),
				'description' => esc_html__( 'Allowed: <strong>, <em>, <a>, <br>.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'Scores and reviews from verified customers. Replace with your own sources.', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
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
				'label' => esc_html__( 'Header & Note', 'techoven-aew' ),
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
					'{{WRAPPER}} .toaew-rvs__kicker' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'kicker_typography', esc_html__( 'Kicker Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__kicker', array( 'family' => 'Open Sans', 'size' => 15, 'spacing' => 0.12 ) );

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__title' => 'color: {{VALUE}};',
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
					'{{WRAPPER}} .toaew-rvs__hl' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography(
			'title_typography',
			esc_html__( 'Title Typography', 'techoven-aew' ),
			'{{WRAPPER}} .toaew-rvs__title',
			array(
				'family'      => 'Bebas Neue',
				'weight'      => '400',
				'transform'   => 'uppercase',
				'size'        => 76,
				'size_tablet' => 54,
				'size_mobile' => 40,
				'line_height' => 0.95,
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Title Bottom Spacing', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 56 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'note_color',
			array(
				'label'     => esc_html__( 'Note Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#8a8a8a',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__note' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'note_link_color',
			array(
				'label'     => esc_html__( 'Note Link Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__note a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'note_typography', esc_html__( 'Note Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__note', array( 'family' => 'Open Sans', 'size' => 13 ) );

		$this->end_controls_section();
	}

	/**
	 * Score card styles.
	 *
	 * @return void
	 */
	private function toaew_style_scores() {
		$this->start_controls_section(
			'section_style_scores',
			array(
				'label'     => esc_html__( 'Score Cards', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_scores' => 'yes' ),
			)
		);

		$this->add_control(
			'score_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'score_border',
			array(
				'label'     => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#DAD9D4',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'score_accent',
			array(
				'label'     => esc_html__( 'Top Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'score_accent_width',
			array(
				'label'      => esc_html__( 'Top Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 3 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs__score' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'score_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs__score' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'score_gap',
			array(
				'label'      => esc_html__( 'Gap Between Cards', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 30 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 20 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs__scores' => 'gap: {{SIZE}}{{UNIT}}; margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'score_num_color',
			array(
				'label'     => esc_html__( 'Score Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score-num' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'score_num_typography', esc_html__( 'Score Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__score-num', array( 'family' => 'Bebas Neue', 'weight' => '400', 'size' => 80, 'size_mobile' => 76, 'line_height' => 0.85 ) );

		$this->add_control(
			'score_suffix_color',
			array(
				'label'     => esc_html__( 'Suffix Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#8E9AA6',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score-suffix' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'score_suffix_size',
			array(
				'label'     => esc_html__( 'Suffix Size (relative)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.2, 'max' => 1, 'step' => 0.05 ) ),
				'default'   => array( 'size' => 0.4 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score-suffix' => 'font-size: {{SIZE}}em;',
				),
			)
		);

		$this->add_control(
			'score_name_color',
			array(
				'label'     => esc_html__( 'Name Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'score_name_typography', esc_html__( 'Name Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__score-name', array( 'family' => 'Bebas Neue', 'weight' => '400', 'transform' => 'uppercase', 'size' => 30, 'line_height' => 1, 'spacing' => 0.03 ) );

		$this->add_control(
			'score_meta_color',
			array(
				'label'     => esc_html__( 'Details Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4B4B4B',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score-meta' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'score_meta_strong',
			array(
				'label'     => esc_html__( 'Details Bold Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__score-meta strong, {{WRAPPER}} .toaew-rvs__score-meta b' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'score_meta_typography', esc_html__( 'Details Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__score-meta', array( 'family' => 'Open Sans', 'size' => 14, 'line_height' => 1.5 ) );

		$this->end_controls_section();
	}

	/**
	 * Quote card styles.
	 *
	 * @return void
	 */
	private function toaew_style_quotes() {
		$this->start_controls_section(
			'section_style_quotes',
			array(
				'label' => esc_html__( 'Quote Cards', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'quote_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#E6E5E1',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__quote' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'quote_accent',
			array(
				'label'     => esc_html__( 'Top Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__quote' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'quote_accent_width',
			array(
				'label'      => esc_html__( 'Top Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs__quote' => 'border-top-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'quote_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-rvs__quote' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'mark_color',
			array(
				'label'     => esc_html__( 'Quote Mark Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__mark' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'show_mark',
			array(
				'label'        => esc_html__( 'Show Quote Mark', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'quote_color',
			array(
				'label'     => esc_html__( 'Quote Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__quote-text' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'quote_typography', esc_html__( 'Quote Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__quote-text', array( 'family' => 'Open Sans', 'weight' => '300', 'size' => 19, 'size_mobile' => 17, 'line_height' => 1.55 ) );

		$this->add_control(
			'divider_color',
			array(
				'label'     => esc_html__( 'Divider Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#DAD9D4',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__src' => 'border-top-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'source_color',
			array(
				'label'     => esc_html__( 'Source Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__src-name' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'source_typography', esc_html__( 'Source Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__src-name', array( 'family' => 'Bebas Neue', 'weight' => '400', 'transform' => 'uppercase', 'size' => 20, 'spacing' => 0.04 ) );

		$this->add_control(
			'source_meta_color',
			array(
				'label'     => esc_html__( 'Source Details Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4B4B4B',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs__src-meta' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'source_meta_typography', esc_html__( 'Source Details Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__src-meta', array( 'family' => 'Open Sans', 'size' => 13, 'spacing' => 0.02 ) );

		$this->end_controls_section();
	}

	/**
	 * Pause button styles.
	 *
	 * @return void
	 */
	private function toaew_style_toggle() {
		$this->start_controls_section(
			'section_style_toggle',
			array(
				'label'     => esc_html__( 'Pause Button', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array(
					'layout'      => 'marquee',
					'show_toggle' => 'yes',
				),
			)
		);

		$this->add_control(
			'toggle_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4B4B4B',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs' => '--toaew-rvs-toggle: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_border',
			array(
				'label'     => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#DAD9D4',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs' => '--toaew-rvs-toggle-border: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'toggle_hover',
			array(
				'label'     => esc_html__( 'Hover Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-rvs' => '--toaew-rvs-toggle-hover: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'toggle_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-rvs__toggle', array( 'family' => 'Open Sans', 'weight' => '600', 'size' => 12, 'spacing' => 0.12, 'transform' => 'uppercase' ) );

		$this->end_controls_section();
	}

	/**
	 * Render one quote card.
	 *
	 * @param array $quote     Repeater row.
	 * @param bool  $show_mark Show the decorative quote mark.
	 * @return void
	 */
	private function toaew_render_quote( array $quote, $show_mark ) {
		if ( empty( $quote['quote'] ) ) {
			return;
		}
		?>
		<li class="toaew-rvs__quote">
			<?php if ( $show_mark ) : ?>
				<div class="toaew-rvs__mark" aria-hidden="true">&ldquo;</div>
			<?php endif; ?>
			<blockquote class="toaew-rvs__quote-text"><?php echo esc_html( $quote['quote'] ); ?></blockquote>
			<?php if ( ! empty( $quote['source'] ) || ! empty( $quote['source_meta'] ) ) : ?>
				<div class="toaew-rvs__src">
					<?php if ( ! empty( $quote['source'] ) ) : ?>
						<b class="toaew-rvs__src-name"><?php echo esc_html( $quote['source'] ); ?></b>
					<?php endif; ?>
					<?php if ( ! empty( $quote['source_meta'] ) ) : ?>
						<span class="toaew-rvs__src-meta"><?php echo esc_html( $quote['source_meta'] ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</li>
		<?php
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings  = $this->get_settings_for_display();
		$tag       = toaew_heading_tag( $settings['title_tag'] ?? 'h2', 'h2' );
		$scores    = ( 'yes' === ( $settings['show_scores'] ?? 'yes' ) && ! empty( $settings['scores'] ) && is_array( $settings['scores'] ) ) ? $settings['scores'] : array();
		$quotes    = ! empty( $settings['quotes'] ) && is_array( $settings['quotes'] ) ? $settings['quotes'] : array();
		$layout    = toaew_css_choice( $settings['layout'] ?? 'marquee', array( 'marquee', 'grid' ), 'marquee' );
		$show_mark = 'yes' === ( $settings['show_mark'] ?? 'yes' );
		$title_id  = 'toaew-rvs-title-' . $this->get_id();
		$per_card  = max( 1, min( 30, (float) ( $settings['seconds_per_card'] ?? 6 ) ) );
		?>
		<section class="toaew-rvs"<?php echo ! empty( $settings['title'] ) ? ' aria-labelledby="' . esc_attr( $title_id ) . '"' : ''; ?>>
			<?php if ( ! empty( $settings['kicker'] ) ) : ?>
				<p class="toaew-rvs__kicker"><?php echo esc_html( $settings['kicker'] ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $settings['title'] ) ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="toaew-rvs__title" id="<?php echo esc_attr( $title_id ); ?>"><?php echo toaew_highlight_text( $settings['title'], 'toaew-rvs__hl' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_highlight_text(). ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>

			<?php if ( ! empty( $scores ) ) : ?>
				<div class="toaew-rvs__scores">
					<?php foreach ( $scores as $score ) : ?>
						<div class="toaew-rvs__score">
							<div class="toaew-rvs__score-num">
								<?php echo esc_html( $score['score'] ?? '' ); ?><?php if ( ! empty( $score['suffix'] ) ) : ?><small class="toaew-rvs__score-suffix"><?php echo esc_html( $score['suffix'] ); ?></small><?php endif; ?>
							</div>
							<?php if ( ! empty( $score['name'] ) ) : ?>
								<div class="toaew-rvs__score-name"><?php echo esc_html( $score['name'] ); ?></div>
							<?php endif; ?>
							<?php if ( ! empty( $score['meta'] ) ) : ?>
								<div class="toaew-rvs__score-meta"><?php echo nl2br( wp_kses( $score['meta'], toaew_inline_kses() ), false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by wp_kses. ?></div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $quotes ) ) : ?>
				<?php if ( 'grid' === $layout ) : ?>
					<ul class="toaew-rvs__grid" aria-label="<?php echo esc_attr( $settings['quotes_label'] ?? '' ); ?>">
						<?php
						foreach ( $quotes as $quote ) {
							$this->toaew_render_quote( $quote, $show_mark );
						}
						?>
					</ul>
				<?php else : ?>
					<?php
					$marquee_class = 'toaew-rvs__marquee';
					if ( 'yes' === ( $settings['edge_fade'] ?? 'yes' ) ) {
						$marquee_class .= ' has-fade';
					}
					if ( 'right' === ( $settings['direction'] ?? 'left' ) ) {
						$marquee_class .= ' is-reverse';
					}
					?>
					<div class="<?php echo esc_attr( $marquee_class ); ?>" data-per-card="<?php echo esc_attr( (string) $per_card ); ?>">
						<ul class="toaew-rvs__track" aria-label="<?php echo esc_attr( $settings['quotes_label'] ?? '' ); ?>">
							<?php
							foreach ( $quotes as $quote ) {
								$this->toaew_render_quote( $quote, $show_mark );
							}
							?>
						</ul>
					</div>
					<?php if ( 'yes' === ( $settings['show_toggle'] ?? 'yes' ) ) : ?>
						<button class="toaew-rvs__toggle" type="button" data-pause="<?php echo esc_attr( $settings['pause_label'] ?? 'Pause' ); ?>" data-play="<?php echo esc_attr( $settings['play_label'] ?? 'Play' ); ?>"><?php echo esc_html( $settings['pause_label'] ?? 'Pause' ); ?></button>
					<?php endif; ?>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( ! empty( $settings['note'] ) ) : ?>
				<p class="toaew-rvs__note"><?php echo wp_kses( $settings['note'], toaew_inline_kses() ); ?></p>
			<?php endif; ?>
		</section>
		<?php
	}
}
