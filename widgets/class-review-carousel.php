<?php
/**
 * Widget: TOS Review Carousel
 *
 * Review / testimonial cards as a continuous drifting carousel (seamless
 * marquee) or a swipe slider (native scroll-snap, arrows, dots, autoplay).
 * Tablet and mobile can each use their own mode — drift, slider or a stacked
 * list with "Show more" — plus per-device card width, slides per view,
 * next-card peek, quote line limit and element visibility.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Review Carousel widget.
 */
class TOAEW_Widget_Review_Carousel extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'review-carousel';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-review-carousel';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Review Carousel', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-carousel';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'reviews', 'testimonials', 'carousel', 'slider', 'marquee', 'quotes', 'tos' );
	}

	/**
	 * Default reviews.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_reviews() {
		$rows = array(
			array( 'Setup took an afternoon and the team was answering our questions within minutes.', 'Maria L.', 'Operations lead · Sep 2026' ),
			array( 'Clear, honest and fast. Exactly what we needed.', 'James K.', 'Founder' ),
			array( 'Support took our problem seriously and fixed it the same day.', 'Priya S.', 'Verified customer' ),
			array( 'It quietly became the tool our whole team relies on.', 'Daniel R.', 'Product manager' ),
			array( 'They made us feel looked after from the first call to launch.', 'Sofia M.', 'Verified customer' ),
			array( 'Powerful without being complicated. I recommend it to everyone.', 'Chris T.', 'Agency owner' ),
			array( 'Small details everywhere that show how much care goes into it.', 'Hannah W.', 'Designer' ),
			array( 'The product is excellent and the people behind it are even better.', 'Omar F.', 'Verified customer' ),
		);

		return array_map(
			static function ( $row ) {
				return array(
					'quote'  => $row[0],
					'name'   => $row[1],
					'meta'   => $row[2],
					'rating' => array( 'size' => 5 ),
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
		$this->toaew_content_reviews();
		$this->toaew_content_motion();
		$this->toaew_content_slider();
		$this->toaew_content_mobile();
		$this->toaew_style_card();
		$this->toaew_style_content();
		$this->toaew_style_avatar_rating();
		$this->toaew_style_navigation();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards (extra)', 'techoven-aew' ), 'selector' => '.toaew-trc__card' ),
				'avatar' => array( 'type' => 'image', 'label' => esc_html__( 'Avatars', 'techoven-aew' ), 'selector' => '.toaew-trc__avatar img' ),
			)
		);
	}

	/**
	 * Reviews repeater.
	 *
	 * @return void
	 */
	private function toaew_content_reviews() {
		$this->start_controls_section(
			'section_reviews',
			array(
				'label' => esc_html__( 'Reviews', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Review', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => esc_html__( 'A short, specific line from a real review.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Name / Source (bold)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Customer', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'meta',
			array(
				'label'       => esc_html__( 'Details', 'techoven-aew' ),
				'description' => esc_html__( 'e.g. role, location or date.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Verified customer', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'avatar',
			array(
				'label'   => esc_html__( 'Avatar (optional)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'rating',
			array(
				'label'   => esc_html__( 'Star Rating', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 5, 'step' => 0.5 ) ),
				'default' => array( 'size' => 5 ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link to Review (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'Makes the name a link, e.g. to the original review.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'reviews',
			array(
				'label'       => esc_html__( 'Reviews', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ name }}',
				'default'     => $this->toaew_default_reviews(),
			)
		);

		$this->add_control(
			'list_label',
			array(
				'label'       => esc_html__( 'Carousel Label (screen readers)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Customer reviews', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'show_quote_mark',
			array(
				'label'        => esc_html__( 'Quote Mark', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'show_rating',
			array(
				'label'        => esc_html__( 'Star Ratings', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'show_avatar',
			array(
				'label'        => esc_html__( 'Avatars', 'techoven-aew' ),
				'description'  => esc_html__( 'Shown for reviews that have an avatar image.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'show_divider',
			array(
				'label'        => esc_html__( 'Divider Above Name', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'footer_layout',
			array(
				'label'   => esc_html__( 'Name & Details Layout', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'row',
				'options' => array(
					'row'    => esc_html__( 'Side by side', 'techoven-aew' ),
					'column' => esc_html__( 'Stacked', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Motion (desktop mode + drift options).
	 *
	 * @return void
	 */
	private function toaew_content_motion() {
		$this->start_controls_section(
			'section_motion',
			array(
				'label' => esc_html__( 'Carousel', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'mode',
			array(
				'label'       => esc_html__( 'Desktop Mode', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'drift',
				'options'     => array(
					'drift'  => esc_html__( 'Continuous drift', 'techoven-aew' ),
					'slider' => esc_html__( 'Swipe slider (arrows / dots)', 'techoven-aew' ),
				),
				'description' => esc_html__( 'Tablet and mobile can use a different mode (see "Tablet & Mobile").', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'drift_heading',
			array(
				'label'     => esc_html__( 'Continuous Drift', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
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
				'max'         => 40,
				'step'        => 0.5,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'   => esc_html__( 'Direction', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'  => esc_html__( 'Scroll left', 'techoven-aew' ),
					'right' => esc_html__( 'Scroll right', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'pause_hover',
			array(
				'label'        => esc_html__( 'Pause On Hover / Touch', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'card_width',
			array(
				'label'          => esc_html__( 'Card Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vw' ),
				'range'          => array(
					'px' => array( 'min' => 180, 'max' => 720 ),
					'vw' => array( 'min' => 40, 'max' => 95 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 380 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 340 ),
				'mobile_default' => array( 'unit' => 'vw', 'size' => 78 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-card-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'pause_button',
			array(
				'label'       => esc_html__( 'Pause / Play Button', 'techoven-aew' ),
				'description' => esc_html__( 'Lets visitors stop the motion (WCAG 2.2.2). Applies to drift and slider autoplay.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'always',
				'options'     => array(
					'always' => esc_html__( 'Always visible', 'techoven-aew' ),
					'focus'  => esc_html__( 'On keyboard focus only', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'pause_label',
			array(
				'label'     => esc_html__( 'Pause Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Pause', 'techoven-aew' ),
				'condition' => array( 'pause_button!' => 'none' ),
			)
		);

		$this->add_control(
			'play_label',
			array(
				'label'     => esc_html__( 'Play Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Play', 'techoven-aew' ),
				'condition' => array( 'pause_button!' => 'none' ),
			)
		);

		$this->add_control(
			'edge_fade',
			array(
				'label'        => esc_html__( 'Fade Edges', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_responsive_control(
			'fade_width',
			array(
				'label'          => esc_html__( 'Fade Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( '%', 'px' ),
				'range'          => array(
					'%'  => array( 'min' => 0, 'max' => 25 ),
					'px' => array( 'min' => 0, 'max' => 200 ),
				),
				'default'        => array( 'unit' => '%', 'size' => 6 ),
				'mobile_default' => array( 'unit' => '%', 'size' => 4 ),
				'condition'      => array( 'edge_fade' => 'yes' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-fade: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'          => esc_html__( 'Gap Between Cards', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 30 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'equal_height',
			array(
				'label'        => esc_html__( 'Equal Height Cards', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Slider options.
	 *
	 * @return void
	 */
	private function toaew_content_slider() {
		$this->start_controls_section(
			'section_slider',
			array(
				'label' => esc_html__( 'Swipe Slider', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'slider_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Used when a device is set to "Swipe slider" (desktop mode, or the tablet / mobile mode).', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_responsive_control(
			'slides_per_view',
			array(
				'label'          => esc_html__( 'Cards Per View', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'range'          => array( 'px' => array( 'min' => 1, 'max' => 6, 'step' => 0.5 ) ),
				'default'        => array( 'size' => 3 ),
				'tablet_default' => array( 'size' => 2 ),
				'mobile_default' => array( 'size' => 1 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-spv: {{SIZE}};',
				),
			)
		);

		$this->add_responsive_control(
			'peek',
			array(
				'label'          => esc_html__( 'Peek Of Next Card', 'techoven-aew' ),
				'description'    => esc_html__( 'Shows part of the next card as a "swipe me" hint.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 0 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 48 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-peek: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (seconds)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 5,
				'min'       => 1.5,
				'max'       => 30,
				'step'      => 0.5,
				'condition' => array( 'autoplay' => 'yes' ),
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Loop (rewind at the end)', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'slides_to_scroll',
			array(
				'label'   => esc_html__( 'Arrows Move', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'one',
				'options' => array(
					'one'  => esc_html__( 'One card', 'techoven-aew' ),
					'page' => esc_html__( 'A full view', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'mouse_drag',
			array(
				'label'        => esc_html__( 'Drag With Mouse', 'techoven-aew' ),
				'description'  => esc_html__( 'Touch swipe always works.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'arrows_display',
			array(
				'label'          => esc_html__( 'Arrows', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => 'flex',
				'mobile_default' => 'none',
				'options'        => array(
					'flex' => esc_html__( 'Show', 'techoven-aew' ),
					'none' => esc_html__( 'Hide', 'techoven-aew' ),
				),
				'separator'      => 'before',
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc__arrows' => 'display: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'arrows_position',
			array(
				'label'   => esc_html__( 'Arrows Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'bottom-right',
				'options' => array(
					'sides'         => esc_html__( 'On the sides', 'techoven-aew' ),
					'bottom-left'   => esc_html__( 'Below, left', 'techoven-aew' ),
					'bottom-center' => esc_html__( 'Below, center', 'techoven-aew' ),
					'bottom-right'  => esc_html__( 'Below, right', 'techoven-aew' ),
					'top-right'     => esc_html__( 'Above, right', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'arrows_sides_style',
			array(
				'label'     => esc_html__( 'Side Arrows Placement', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'outside',
				'options'   => array(
					'outside' => esc_html__( 'Beside the cards', 'techoven-aew' ),
					'overlay' => esc_html__( 'Over the cards', 'techoven-aew' ),
				),
				'condition' => array( 'arrows_position' => 'sides' ),
			)
		);

		$this->add_responsive_control(
			'arrows_offset',
			array(
				'label'      => esc_html__( 'Side Arrows Offset', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -80, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 12 ),
				'condition'  => array( 'arrows_position' => 'sides' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-arrow-offset: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'dots_display',
			array(
				'label'          => esc_html__( 'Dots', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => 'flex',
				'options'        => array(
					'flex' => esc_html__( 'Show', 'techoven-aew' ),
					'none' => esc_html__( 'Hide', 'techoven-aew' ),
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc__dots' => 'display: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dots_style',
			array(
				'label'   => esc_html__( 'Dots Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'pill',
				'options' => array(
					'pill'     => esc_html__( 'Dots (active stretches)', 'techoven-aew' ),
					'dots'     => esc_html__( 'Dots', 'techoven-aew' ),
					'progress' => esc_html__( 'Progress bar', 'techoven-aew' ),
					'fraction' => esc_html__( 'Counter (2 / 8)', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tablet & mobile behaviour.
	 *
	 * @return void
	 */
	private function toaew_content_mobile() {
		$this->start_controls_section(
			'section_mobile',
			array(
				'label' => esc_html__( 'Tablet & Mobile', 'techoven-aew' ),
			)
		);

		$modes = array(
			'inherit' => esc_html__( 'Same as larger screen', 'techoven-aew' ),
			'drift'   => esc_html__( 'Continuous drift', 'techoven-aew' ),
			'slider'  => esc_html__( 'Swipe slider', 'techoven-aew' ),
			'stack'   => esc_html__( 'Stacked list', 'techoven-aew' ),
		);

		$this->add_control(
			'tablet_mode',
			array(
				'label'   => esc_html__( 'Tablet Mode', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inherit',
				'options' => $modes,
			)
		);

		$this->add_control(
			'mobile_mode',
			array(
				'label'       => esc_html__( 'Mobile Mode', 'techoven-aew' ),
				'description' => esc_html__( 'Swipe slider is the most comfortable on phones: native touch scrolling with momentum.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'slider',
				'options'     => $modes,
			)
		);

		$this->add_control(
			'stack_limit',
			array(
				'label'       => esc_html__( 'Stacked List: Show First', 'techoven-aew' ),
				'description' => esc_html__( 'Remaining reviews appear behind a "Show more" button. 0 = show all.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 3,
				'min'         => 0,
				'max'         => 50,
			)
		);

		$this->add_control(
			'more_label',
			array(
				'label'   => esc_html__( '"Show More" Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Show more reviews', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'mobile_speed',
			array(
				'label'       => esc_html__( 'Mobile Drift Speed', 'techoven-aew' ),
				'description' => esc_html__( '1 = same as desktop, 1.5 = 50% slower (easier to read on small screens).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 1.3,
				'min'         => 0.3,
				'max'         => 4,
				'step'        => 0.1,
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'mobile_autoplay',
			array(
				'label'        => esc_html__( 'Slider Autoplay On Mobile', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_responsive_control(
			'quote_lines',
			array(
				'label'       => esc_html__( 'Limit Review To Lines', 'techoven-aew' ),
				'description' => esc_html__( 'Long reviews are cut with "…". Leave empty or 0 for no limit.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 20,
				'separator'   => 'before',
				'selectors'   => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-lines: {{VALUE}};',
				),
			)
		);

		foreach (
			array(
				'mark'   => array( esc_html__( 'Quote Mark', 'techoven-aew' ), '.toaew-trc__mark' ),
				'rating' => array( esc_html__( 'Stars', 'techoven-aew' ), '.toaew-trc__stars' ),
				'avatar' => array( esc_html__( 'Avatar', 'techoven-aew' ), '.toaew-trc__avatar' ),
				'meta'   => array( esc_html__( 'Details', 'techoven-aew' ), '.toaew-trc__meta' ),
			) as $key => $item
		) {
			$this->add_responsive_control(
				'visible_' . $key,
				array(
					/* translators: %s: element name. */
					'label'     => sprintf( esc_html__( 'Show %s', 'techoven-aew' ), $item[0] ),
					'type'      => \Elementor\Controls_Manager::SELECT,
					'default'   => '',
					'options'   => array(
						''     => esc_html__( 'Default', 'techoven-aew' ),
						'none' => esc_html__( 'Hide', 'techoven-aew' ),
					),
					'selectors' => array(
						'{{WRAPPER}} ' . $item[1] => 'display: {{VALUE}};',
					),
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * Card styles.
	 *
	 * @return void
	 */
	private function toaew_style_card() {
		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'           => 'card_background',
				'types'          => array( 'classic', 'gradient' ),
				'exclude'        => array( 'image' ),
				'selector'       => '{{WRAPPER}} .toaew-trc__card',
				'fields_options' => array(
					'background' => array( 'default' => 'classic' ),
					'color'      => array( 'default' => '#E6E5E1' ),
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .toaew-trc__card',
			)
		);

		$this->add_control(
			'accent_color',
			array(
				'label'     => esc_html__( 'Top Accent Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-accent: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'accent_width',
			array(
				'label'      => esc_html__( 'Top Accent Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 12 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-accent-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'          => esc_html__( 'Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em' ),
				'default'        => array(
					'top'      => 34,
					'right'    => 28,
					'bottom'   => 28,
					'left'     => 28,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => 26,
					'right'    => 20,
					'bottom'   => 22,
					'left'     => 20,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc__card' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_min_height',
			array(
				'label'      => esc_html__( 'Min Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 600 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc__card' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-trc__card',
			)
		);

		$this->add_control(
			'card_hover',
			array(
				'label'   => esc_html__( 'Hover Effect', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => array(
					'none'   => esc_html__( 'None', 'techoven-aew' ),
					'lift'   => esc_html__( 'Lift', 'techoven-aew' ),
					'shadow' => esc_html__( 'Shadow', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'text_align',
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
					'left'   => 'text-align: left; --toaew-trc-justify: flex-start; --toaew-trc-who-justify: space-between;',
					'center' => 'text-align: center; --toaew-trc-justify: center; --toaew-trc-who-justify: center;',
					'right'  => 'text-align: right; --toaew-trc-justify: flex-end; --toaew-trc-who-justify: space-between;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-trc__card' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Quote / name / meta styles.
	 *
	 * @return void
	 */
	private function toaew_style_content() {
		$this->start_controls_section(
			'section_style_content',
			array(
				'label' => esc_html__( 'Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'mark_color',
			array(
				'label'     => esc_html__( 'Quote Mark Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2A4C6F',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc__mark' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'mark_size',
			array(
				'label'      => esc_html__( 'Quote Mark Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 20, 'max' => 160 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 70 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc__mark' => 'font-size: {{SIZE}}{{UNIT}}; height: calc({{SIZE}}{{UNIT}} * 0.43);',
				),
			)
		);

		$this->toaew_typography( 'mark_typography', esc_html__( 'Quote Mark Font', 'techoven-aew' ), '{{WRAPPER}} .toaew-trc__mark', array( 'family' => 'Bebas Neue' ) );

		$this->add_control(
			'quote_color',
			array(
				'label'     => esc_html__( 'Review Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc__quote' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'quote_typography', esc_html__( 'Review Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-trc__quote', array( 'family' => 'Open Sans', 'weight' => '300', 'size' => 19, 'size_mobile' => 17, 'line_height' => 1.55 ) );

		$this->add_responsive_control(
			'quote_spacing',
			array(
				'label'      => esc_html__( 'Space Below Review', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 26 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc__quote' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'divider_color',
			array(
				'label'     => esc_html__( 'Divider Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#DAD9D4',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-divider: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'name_color',
			array(
				'label'     => esc_html__( 'Name Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#141414',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc__name, {{WRAPPER}} .toaew-trc__name a' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'name_typography', esc_html__( 'Name Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-trc__name', array( 'family' => 'Bebas Neue', 'weight' => '400', 'transform' => 'uppercase', 'size' => 20, 'spacing' => 0.04 ) );

		$this->add_control(
			'meta_color',
			array(
				'label'     => esc_html__( 'Details Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4B4B4B',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc__meta' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'meta_typography', esc_html__( 'Details Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-trc__meta', array( 'family' => 'Open Sans', 'size' => 13, 'spacing' => 0.02 ) );

		$this->end_controls_section();
	}

	/**
	 * Avatar + stars styles.
	 *
	 * @return void
	 */
	private function toaew_style_avatar_rating() {
		$this->start_controls_section(
			'section_style_avatar',
			array(
				'label' => esc_html__( 'Avatar & Stars', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'avatar_size',
			array(
				'label'      => esc_html__( 'Avatar Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 20, 'max' => 120 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 44 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-avatar: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'avatar_radius',
			array(
				'label'      => esc_html__( 'Avatar Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 50 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc__avatar img' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'star_color',
			array(
				'label'     => esc_html__( 'Star Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#E8A33D',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-star: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'star_empty',
			array(
				'label'     => esc_html__( 'Empty Star Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#D1D0CB',
				'selectors' => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-star-empty: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'star_size',
			array(
				'label'      => esc_html__( 'Star Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-star-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Arrows / dots / pause button styles.
	 *
	 * @return void
	 */
	private function toaew_style_navigation() {
		$this->start_controls_section(
			'section_style_nav',
			array(
				'label' => esc_html__( 'Arrows, Dots & Pause', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'arrow_size',
			array(
				'label'          => esc_html__( 'Arrow Button Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 28, 'max' => 80 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 46 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 40 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-arrow: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->start_controls_tabs( 'arrow_tabs' );
		$this->start_controls_tab( 'arrow_normal', array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) ) );
		$this->toaew_color( 'arrow_color', esc_html__( 'Arrow Color', 'techoven-aew' ), '--toaew-trc-arrow-color', '{{WRAPPER}} .toaew-trc', '#141414' );
		$this->toaew_color( 'arrow_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-trc-arrow-bg', '{{WRAPPER}} .toaew-trc', '#FFFFFF' );
		$this->toaew_color( 'arrow_border', esc_html__( 'Border', 'techoven-aew' ), '--toaew-trc-arrow-border', '{{WRAPPER}} .toaew-trc', '#DAD9D4' );
		$this->end_controls_tab();
		$this->start_controls_tab( 'arrow_hover', array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) ) );
		$this->toaew_color( 'arrow_color_hover', esc_html__( 'Arrow Color', 'techoven-aew' ), '--toaew-trc-arrow-color-hover', '{{WRAPPER}} .toaew-trc', '#FFFFFF' );
		$this->toaew_color( 'arrow_bg_hover', esc_html__( 'Background', 'techoven-aew' ), '--toaew-trc-arrow-bg-hover', '{{WRAPPER}} .toaew-trc', '#2A4C6F' );
		$this->toaew_color( 'arrow_border_hover', esc_html__( 'Border', 'techoven-aew' ), '--toaew-trc-arrow-border-hover', '{{WRAPPER}} .toaew-trc', '#2A4C6F' );
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_control(
			'arrow_radius',
			array(
				'label'      => esc_html__( 'Arrow Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 50 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-arrow-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_spacing',
			array(
				'label'      => esc_html__( 'Space Above Arrows / Dots', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 22 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-nav-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_color( 'dot_color', esc_html__( 'Dot Color', 'techoven-aew' ), '--toaew-trc-dot', '{{WRAPPER}} .toaew-trc', '#C9C8C3', array() );
		$this->toaew_color( 'dot_active', esc_html__( 'Active Dot / Progress Color', 'techoven-aew' ), '--toaew-trc-dot-active', '{{WRAPPER}} .toaew-trc', '#2A4C6F' );

		$this->add_responsive_control(
			'dot_size',
			array(
				'label'      => esc_html__( 'Dot Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 4, 'max' => 20 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-trc' => '--toaew-trc-dot-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_color( 'pause_color', esc_html__( 'Pause Button Text', 'techoven-aew' ), '--toaew-trc-pause', '{{WRAPPER}} .toaew-trc', '#4B4B4B' );
		$this->toaew_color( 'pause_border', esc_html__( 'Pause Button Border', 'techoven-aew' ), '--toaew-trc-pause-border', '{{WRAPPER}} .toaew-trc', '#DAD9D4' );
		$this->toaew_typography( 'pause_typography', esc_html__( 'Pause / More Button Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-trc__pause, {{WRAPPER}} .toaew-trc__more', array( 'family' => 'Open Sans', 'weight' => '600', 'size' => 12, 'spacing' => 0.12, 'transform' => 'uppercase' ) );

		$this->end_controls_section();
	}

	/**
	 * Star rating markup (supports halves).
	 *
	 * @param float $rating 0–5.
	 * @return string
	 */
	private function toaew_stars( $rating ) {
		$rating = max( 0, min( 5, round( (float) $rating * 2 ) / 2 ) );
		$html   = '<span class="toaew-trc__stars" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating out of 5. */ __( 'Rated %s out of 5', 'techoven-aew' ), $rating ) ) . '">';

		for ( $i = 1; $i <= 5; $i++ ) {
			$fill  = $rating >= $i ? 100 : ( $rating >= $i - 0.5 ? 50 : 0 );
			$html .= '<span class="toaew-trc__star" style="--toaew-trc-fill:' . (int) $fill . '%"></span>';
		}

		return $html . '</span>';
	}

	/**
	 * Previous / next buttons.
	 *
	 * @param string $uid Widget ID (for aria-controls).
	 * @return void
	 */
	private function toaew_arrows( $uid ) {
		$target = 'toaew-trc-' . $uid;
		?>
		<div class="toaew-trc__arrows">
			<button type="button" class="toaew-trc__arrow toaew-trc__arrow--prev" aria-controls="<?php echo esc_attr( $target ); ?>" aria-label="<?php esc_attr_e( 'Previous review', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg></button>
			<button type="button" class="toaew-trc__arrow toaew-trc__arrow--next" aria-controls="<?php echo esc_attr( $target ); ?>" aria-label="<?php esc_attr_e( 'Next review', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg></button>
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
		$reviews  = ! empty( $settings['reviews'] ) && is_array( $settings['reviews'] ) ? array_values(
			array_filter(
				$settings['reviews'],
				static function ( $r ) {
					return ! empty( $r['quote'] );
				}
			)
		) : array();

		if ( empty( $reviews ) ) {
			return;
		}

		$mode   = toaew_css_choice( $settings['mode'] ?? 'drift', array( 'drift', 'slider' ), 'drift' );
		$modes  = array( 'inherit', 'drift', 'slider', 'stack' );
		$config = array(
			'mode'        => $mode,
			'tablet'      => toaew_css_choice( $settings['tablet_mode'] ?? 'inherit', $modes, 'inherit' ),
			'mobile'      => toaew_css_choice( $settings['mobile_mode'] ?? 'slider', $modes, 'slider' ),
			'perCard'     => max( 1, min( 40, (float) ( $settings['seconds_per_card'] ?? 6 ) ) ),
			'mobileSpeed' => max( 0.3, min( 4, (float) ( $settings['mobile_speed'] ?? 1.3 ) ) ),
			'reverse'     => 'right' === ( $settings['direction'] ?? 'left' ),
			'autoplay'    => 'yes' === ( $settings['autoplay'] ?? 'yes' ),
			'delay'       => max( 1.5, min( 30, (float) ( $settings['autoplay_delay'] ?? 5 ) ) ) * 1000,
			'mobileAuto'  => 'yes' === ( $settings['mobile_autoplay'] ?? '' ),
			'loop'        => 'yes' === ( $settings['loop'] ?? 'yes' ),
			'page'        => 'page' === ( $settings['slides_to_scroll'] ?? 'one' ),
			'drag'        => 'yes' === ( $settings['mouse_drag'] ?? 'yes' ),
			'stackLimit'  => max( 0, (int) ( $settings['stack_limit'] ?? 3 ) ),
			'dots'        => toaew_css_choice( $settings['dots_style'] ?? 'pill', array( 'pill', 'dots', 'progress', 'fraction' ), 'pill' ),
		);

		$arrows_at = toaew_css_choice( $settings['arrows_position'] ?? 'bottom-right', array( 'sides', 'bottom-left', 'bottom-center', 'bottom-right', 'top-right' ), 'bottom-right' );
		$sides     = 'sides' === $arrows_at;
		$classes   = array(
			'toaew-trc',
			'toaew-trc--arrows-' . $arrows_at,
			$sides ? 'toaew-trc--sides-' . toaew_css_choice( $settings['arrows_sides_style'] ?? 'outside', array( 'outside', 'overlay' ), 'outside' ) : '',
			'toaew-trc--footer-' . toaew_css_choice( $settings['footer_layout'] ?? 'row', array( 'row', 'column' ), 'row' ),
			'toaew-trc--hover-' . toaew_css_choice( $settings['card_hover'] ?? 'none', array( 'none', 'lift', 'shadow' ), 'none' ),
		);
		foreach ( array( 'edge_fade' => 'has-fade', 'pause_hover' => 'pause-hover', 'equal_height' => 'is-equal' ) as $key => $class ) {
			if ( 'yes' === ( $settings[ $key ] ?? '' ) ) {
				$classes[] = $class;
			}
		}

		$show_mark   = 'yes' === ( $settings['show_quote_mark'] ?? 'yes' );
		$show_rating = 'yes' === ( $settings['show_rating'] ?? '' );
		$show_avatar = 'yes' === ( $settings['show_avatar'] ?? 'yes' );
		$show_divide = 'yes' === ( $settings['show_divider'] ?? 'yes' );
		$pause_mode  = toaew_css_choice( $settings['pause_button'] ?? 'always', array( 'always', 'focus', 'none' ), 'always' );
		$total       = count( $reviews );
		$uid         = $this->get_id();
		?>
		<div class="<?php echo esc_attr( implode( ' ', array_filter( $classes ) ) ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-mode="<?php echo esc_attr( $mode ); ?>">
			<div class="toaew-trc__stage">
				<div class="toaew-trc__viewport" id="<?php echo esc_attr( 'toaew-trc-' . $uid ); ?>" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr( $settings['list_label'] ?? '' ); ?>" tabindex="-1">
					<ul class="toaew-trc__track">
						<?php foreach ( $reviews as $index => $review ) : ?>
							<?php
							$avatar   = $show_avatar ? $this->toaew_image_html( $review['avatar'] ?? array(), 'thumbnail', array( 'alt' => '' ) ) : '';
							$name_key = 'review_link_' . $index;
							$has_link = ! empty( $review['link']['url'] );
							if ( $has_link ) {
								$this->add_link_attributes( $name_key, $review['link'] );
							}
							?>
							<li class="toaew-trc__slide" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: slide number, 2: total. */ __( '%1$d of %2$d', 'techoven-aew' ), $index + 1, $total ) ); ?>">
								<figure class="toaew-trc__card">
									<?php if ( $show_mark ) : ?>
										<div class="toaew-trc__mark" aria-hidden="true">&ldquo;</div>
									<?php endif; ?>
									<?php if ( $show_rating && isset( $review['rating']['size'] ) && '' !== $review['rating']['size'] ) : ?>
										<?php echo $this->toaew_stars( $review['rating']['size'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from numbers only. ?>
									<?php endif; ?>
									<blockquote class="toaew-trc__quote"><p><?php echo esc_html( $review['quote'] ); ?></p></blockquote>
									<?php if ( ! empty( $review['name'] ) || ! empty( $review['meta'] ) || '' !== $avatar ) : ?>
										<figcaption class="toaew-trc__footer<?php echo $show_divide ? ' has-divider' : ''; ?>">
											<?php if ( '' !== $avatar ) : ?>
												<span class="toaew-trc__avatar"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></span>
											<?php endif; ?>
											<span class="toaew-trc__who">
												<?php if ( ! empty( $review['name'] ) ) : ?>
													<b class="toaew-trc__name">
														<?php if ( $has_link ) : ?>
															<a <?php $this->print_render_attribute_string( $name_key ); ?>><?php echo esc_html( $review['name'] ); ?></a>
														<?php else : ?>
															<?php echo esc_html( $review['name'] ); ?>
														<?php endif; ?>
													</b>
												<?php endif; ?>
												<?php if ( ! empty( $review['meta'] ) ) : ?>
													<span class="toaew-trc__meta"><?php echo esc_html( $review['meta'] ); ?></span>
												<?php endif; ?>
											</span>
										</figcaption>
									<?php endif; ?>
								</figure>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php
				if ( $sides ) {
					$this->toaew_arrows( $uid );
				}
				?>
			</div>

			<div class="toaew-trc__controls">
				<?php if ( 'none' !== $pause_mode ) : ?>
					<button type="button" class="toaew-trc__pause toaew-trc__pause--<?php echo esc_attr( $pause_mode ); ?>" data-pause="<?php echo esc_attr( $settings['pause_label'] ?? '' ); ?>" data-play="<?php echo esc_attr( $settings['play_label'] ?? '' ); ?>" aria-controls="<?php echo esc_attr( 'toaew-trc-' . $uid ); ?>"><?php echo esc_html( $settings['pause_label'] ?? '' ); ?></button>
				<?php endif; ?>
				<div class="toaew-trc__dots" aria-hidden="true"></div>
				<?php
				if ( ! $sides ) {
					$this->toaew_arrows( $uid );
				}
				?>
			</div>
			<button type="button" class="toaew-trc__more"><?php echo esc_html( $settings['more_label'] ?? '' ); ?></button>
		</div>
		<?php
	}
}
