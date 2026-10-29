<?php
/**
 * Widget: TOS Testimonial Wall
 *
 * Columns of review cards drifting endlessly up and down (neighbouring
 * columns in opposite directions) inside a fixed-height, edge-faded wall.
 * Reviews are printed once as a single list (a CSS masonry without JS);
 * the script splits them into columns for the current device and loops each.
 * Tablet / mobile: one drifting column, a sideways marquee or a stacked list.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Testimonial Wall widget.
 */
class TOAEW_Widget_Testimonial_Wall extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'testimonial-wall';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-testimonial-wall';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Testimonial Wall', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-masonry';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'testimonials', 'reviews', 'wall', 'masonry', 'columns', 'marquee', 'vertical', 'tos' );
	}

	/**
	 * Default reviews.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_defaults() {
		$rows = array(
			array( 'We moved our whole team over in a week. The onboarding was the smoothest we have had with any tool.', 'Maria Lopez', 'Head of Operations, Northwind', 5 ),
			array( 'Fast, clear and genuinely helpful.', 'James Kim', 'Founder, Bright Labs', 5 ),
			array( 'Support answered within minutes, every single time. It feels like having an extra teammate.', 'Priya Shah', 'Customer Success Lead', 5 ),
			array( 'The reporting alone saves us a full day every month.', 'Daniel Reed', 'Finance Manager', 4.5 ),
			array( 'Beautifully designed and it just works. Our clients noticed the difference straight away.', 'Sofia Martins', 'Creative Director, Atelier M', 5 ),
			array( 'Simple enough for the whole team, powerful enough for our edge cases.', 'Chris Turner', 'CTO, Fieldwork', 5 ),
			array( 'Every small detail has been thought through.', 'Hannah Wells', 'Product Designer', 5 ),
			array( 'We tried four alternatives. This is the one we stayed with, and two years later we still love it.', 'Omar Farouk', 'Agency Owner', 5 ),
			array( 'Setup took an afternoon. Results showed up the same week.', 'Lena Novak', 'Marketing Lead', 4.5 ),
			array( 'Honest pricing, no surprises, and a product that keeps getting better.', 'Ravi Patel', 'Operations Director', 5 ),
			array( 'Our customers keep asking what we changed. This is what we changed.', 'Emily Carter', 'E-commerce Manager', 5 ),
			array( 'The kind of tool you forget is there, because it never gets in the way.', 'Tom Becker', 'Engineering Manager', 5 ),
		);

		return array_map(
			static function ( $r ) {
				return array(
					'text'   => $r[0],
					'name'   => $r[1],
					'role'   => $r[2],
					'rating' => array( 'size' => $r[3] ),
					'column' => 'auto',
				);
			},
			$rows
		);
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_reviews();
		$this->toaew_content_posts();
		$this->toaew_content_wall();
		$this->toaew_content_mobile();
		$this->toaew_style_card();
		$this->toaew_style_text();
		$this->toaew_style_media();
		$this->toaew_style_buttons();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards (extra)', 'techoven-aew' ), 'selector' => '.toaew-twall__card' ),
				'avatar' => array( 'type' => 'image', 'label' => esc_html__( 'Avatars', 'techoven-aew' ), 'selector' => '.toaew-twall__avatar img' ),
				'stars' => array( 'type' => 'icon', 'label' => esc_html__( 'Stars', 'techoven-aew' ), 'selector' => '.toaew-twall__stars' ),
			)
		);
	}

	/**
	 * Reviews.
	 *
	 * @return void
	 */
	private function toaew_content_reviews() {
		$this->start_controls_section( 'section_reviews', array( 'label' => esc_html__( 'Reviews', 'techoven-aew' ) ) );

		TOAEW_Query::add_source_control( $this );

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'text',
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
				'label'   => esc_html__( 'Name', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Customer', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'role',
			array(
				'label'   => esc_html__( 'Role / Company', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'avatar',
			array(
				'label'   => esc_html__( 'Avatar', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'rating',
			array(
				'label'   => esc_html__( 'Stars', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 5, 'step' => 0.5 ) ),
				'default' => array( 'size' => 5 ),
			)
		);

		$repeater->add_control(
			'logo',
			array(
				'label'       => esc_html__( 'Source Logo', 'techoven-aew' ),
				'description' => esc_html__( 'e.g. Google, Trustpilot, G2. Shown in the card corner.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Link To Review', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'featured',
			array(
				'label'        => esc_html__( 'Featured (accent card)', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$repeater->add_control(
			'column',
			array(
				'label'   => esc_html__( 'Column', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto' => esc_html__( 'Automatic', 'techoven-aew' ),
					'1'    => '1',
					'2'    => '2',
					'3'    => '3',
					'4'    => '4',
					'5'    => '5',
				),
			)
		);

		$this->add_control(
			'reviews',
			array(
				'label'       => esc_html__( 'Reviews', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ name }}',
				'default'     => $this->toaew_defaults(),
				'condition'   => array( 'source' => 'manual' ),
			)
		);

		$this->add_control(
			'list_label',
			array(
				'label'   => esc_html__( 'Label (screen readers)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Customer reviews', 'techoven-aew' ),
			)
		);

		foreach (
			array(
				'show_rating' => array( esc_html__( 'Stars', 'techoven-aew' ), 'yes' ),
				'show_avatar' => array( esc_html__( 'Avatars', 'techoven-aew' ), 'yes' ),
				'show_logo'   => array( esc_html__( 'Source Logos', 'techoven-aew' ), 'yes' ),
			) as $key => $item
		) {
			$this->add_control(
				$key,
				array(
					'label'        => $item[0],
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => $item[1],
				)
			);
		}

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
			'd_text',
			array(
				'label'     => esc_html__( 'Review Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'content',
				'options'   => array(
					'content' => esc_html__( 'Post content', 'techoven-aew' ),
					'excerpt' => esc_html__( 'Excerpt', 'techoven-aew' ),
					'field' => esc_html__( 'Custom field', 'techoven-aew' ),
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
			'd_words',
			array(
				'label'   => esc_html__( 'Max Words', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 60,
				'min'     => 10,
				'max'     => 300,
			)
		);

		$this->add_control(
			'd_role_field',
			array(
				'label'     => esc_html__( 'Role / Company Field', 'techoven-aew' ),
				'description' => esc_html__( 'Meta key, e.g. company. Name = post title.', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '',
				'ai'        => array( 'active' => false ),
			)
		);

		$this->add_control(
			'd_rating_field',
			array(
				'label'     => esc_html__( 'Stars Field', 'techoven-aew' ),
				'description' => esc_html__( 'Meta key holding 0–5. Empty = the value below.', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '',
				'ai'        => array( 'active' => false ),
			)
		);

		$this->add_control(
			'd_rating',
			array(
				'label'   => esc_html__( 'Default Stars', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 5,
				'min'     => 0,
				'max'     => 5,
			)
		);

		$this->add_control(
			'd_avatar',
			array(
				'label'        => esc_html__( 'Featured Image As Avatar', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'd_link',
			array(
				'label'        => esc_html__( 'Link Name To The Post', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Map posts into the reviews structure.
	 *
	 * @param array $s Settings.
	 * @return array
	 */
	protected function toaew_post_items( array $s ) {
		$words = max( 10, (int) ( $s['d_words'] ?? 60 ) );
		$items = array();
		foreach ( TOAEW_Query::post_ids( $s ) as $id ) {
			$mode = (string) ( $s['d_text'] ?? 'content' );
			if ( 'field' === $mode ) {
				$text = TOAEW_Query::field( $id, $s['d_text_field'] ?? '' );
			} elseif ( 'excerpt' === $mode ) {
				$text = TOAEW_Query::excerpt( $id, $words );
			} else {
				$text = wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) ), $words, '…' );
			}
			$rating = TOAEW_Query::field( $id, $s['d_rating_field'] ?? '' );
			$rating = is_numeric( $rating ) ? (float) $rating : (float) ( $s['d_rating'] ?? 5 );
			$items[] = array(
				'text'   => $text,
				'name'   => get_the_title( $id ),
				'role'   => TOAEW_Query::field( $id, $s['d_role_field'] ?? '' ),
				'avatar' => 'yes' === ( $s['d_avatar'] ?? 'yes' ) ? TOAEW_Query::thumb( $id ) : array(),
				'rating' => array( 'size' => max( 0, min( 5, $rating ) ) ),
				'link'   => 'yes' === ( $s['d_link'] ?? '' ) ? array( 'url' => get_permalink( $id ) ) : array(),
				'column' => 'auto',
			);
		}
		return $items;
	}

	/**
	 * Wall + motion.
	 *
	 * @return void
	 */
	private function toaew_content_wall() {
		$this->start_controls_section( 'section_wall', array( 'label' => esc_html__( 'Wall', 'techoven-aew' ) ) );

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-cols: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'height',
			array(
				'label'          => esc_html__( 'Wall Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array( 'min' => 240, 'max' => 1400 ),
					'vh' => array( 'min' => 30, 'max' => 100 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 640 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 600 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 560 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-h: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'          => esc_html__( 'Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 20 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 14 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'mode',
			array(
				'label'   => esc_html__( 'Desktop Mode', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'wall',
				'options' => array(
					'wall'  => esc_html__( 'Drifting columns', 'techoven-aew' ),
					'stack' => esc_html__( 'Static masonry', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'pattern',
			array(
				'label'   => esc_html__( 'Direction', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'alternate',
				'options' => array(
					'alternate'         => esc_html__( 'Alternate (up, down, up…)', 'techoven-aew' ),
					'alternate-reverse' => esc_html__( 'Alternate (down, up, down…)', 'techoven-aew' ),
					'up'                => esc_html__( 'All up', 'techoven-aew' ),
					'down'              => esc_html__( 'All down', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'seconds_per_card',
			array(
				'label'       => esc_html__( 'Speed (seconds per card)', 'techoven-aew' ),
				'description' => esc_html__( 'Higher = slower.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 5,
				'min'         => 1,
				'max'         => 30,
				'step'        => 0.5,
			)
		);

		$this->add_control(
			'variation',
			array(
				'label'       => esc_html__( 'Speed Difference Between Columns', 'techoven-aew' ),
				'description' => esc_html__( 'Gives depth: every other column runs this much slower.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 80 ) ),
				'default'     => array( 'unit' => '%', 'size' => 20 ),
			)
		);

		$this->add_control(
			'distribution',
			array(
				'label'       => esc_html__( 'Card Distribution', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'auto',
				'options'     => array(
					'auto'   => esc_html__( 'Balanced (by text length)', 'techoven-aew' ),
					'manual' => esc_html__( 'Use each review\'s Column', 'techoven-aew' ),
				),
				'description' => esc_html__( 'Manual columns apply when that many columns are shown; otherwise cards are balanced.', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'pause_hover',
			array(
				'label'     => esc_html__( 'Pause On Hover', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'column',
				'options'   => array(
					'column' => esc_html__( 'That column', 'techoven-aew' ),
					'all'    => esc_html__( 'All columns', 'techoven-aew' ),
					'none'   => esc_html__( 'Don\'t pause', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'pause_button',
			array(
				'label'       => esc_html__( 'Pause / Play Button', 'techoven-aew' ),
				'description' => esc_html__( 'Lets visitors stop the motion (WCAG 2.2.2).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'always',
				'options'     => array(
					'always' => esc_html__( 'Always visible', 'techoven-aew' ),
					'focus'  => esc_html__( 'On keyboard focus only', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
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

		$this->add_responsive_control(
			'fade',
			array(
				'label'      => esc_html__( 'Top & Bottom Fade', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 240 ),
					'%'  => array( 'min' => 0, 'max' => 40 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 90 ),
				'separator'  => 'before',
				'selectors'  => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-fade: {{SIZE}}{{UNIT}};' ),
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
			'inherit' => esc_html__( 'Same as larger screen', 'techoven-aew' ),
			'wall'    => esc_html__( 'Drifting columns', 'techoven-aew' ),
			'marquee' => esc_html__( 'Sideways marquee', 'techoven-aew' ),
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
				'description' => esc_html__( 'Drifting columns uses the mobile column count (1 by default).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'inherit',
				'options'     => $modes,
			)
		);

		$this->add_control(
			'marquee_rows',
			array(
				'label'   => esc_html__( 'Marquee Rows', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '2',
				'options' => array(
					'1' => '1',
					'2' => '2',
				),
			)
		);

		$this->add_responsive_control(
			'marquee_card_width',
			array(
				'label'          => esc_html__( 'Marquee Card Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vw' ),
				'range'          => array(
					'px' => array( 'min' => 180, 'max' => 520 ),
					'vw' => array( 'min' => 40, 'max' => 95 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 340 ),
				'mobile_default' => array( 'unit' => 'vw', 'size' => 76 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-card-w: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'stack_limit',
			array(
				'label'       => esc_html__( 'Stacked List: Show First', 'techoven-aew' ),
				'description' => esc_html__( '0 = show all.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 4,
				'min'         => 0,
				'max'         => 60,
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
				'label'       => esc_html__( 'Mobile Speed', 'techoven-aew' ),
				'description' => esc_html__( '1 = same as desktop, 1.3 = 30% slower.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 1.3,
				'min'         => 0.3,
				'max'         => 4,
				'step'        => 0.1,
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'mobile_static',
			array(
				'label'        => esc_html__( 'Stop Motion On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Cards stay still; the wall scrolls with a finger instead.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_responsive_control(
			'lines',
			array(
				'label'       => esc_html__( 'Limit Review To Lines', 'techoven-aew' ),
				'description' => esc_html__( 'Empty or 0 = no limit.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 20,
				'separator'   => 'before',
				'selectors'   => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-lines: {{VALUE}};' ),
			)
		);

		foreach (
			array(
				'avatar' => array( esc_html__( 'Avatar', 'techoven-aew' ), '.toaew-twall__avatar' ),
				'rating' => array( esc_html__( 'Stars', 'techoven-aew' ), '.toaew-twall__stars' ),
				'logo'   => array( esc_html__( 'Source Logo', 'techoven-aew' ), '.toaew-twall__logo' ),
				'role'   => array( esc_html__( 'Role', 'techoven-aew' ), '.toaew-twall__role' ),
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
					'selectors' => array( '{{WRAPPER}} ' . $item[1] => 'display: {{VALUE}};' ),
				)
			);
		}

		$this->end_controls_section();
	}

	/**
	 * Card style.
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
				'name'     => 'card_bg',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .toaew-twall__card',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .toaew-twall__card',
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-twall__card' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'          => esc_html__( 'Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em' ),
				'default'        => array(
					'top'      => 24,
					'right'    => 24,
					'bottom'   => 22,
					'left'     => 24,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'mobile_default' => array(
					'top'      => 20,
					'right'    => 18,
					'bottom'   => 18,
					'left'     => 18,
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-twall__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-twall__card',
			)
		);

		$this->add_control(
			'featured_heading',
			array(
				'label'     => esc_html__( 'Featured Cards', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'featured_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'selectors' => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-featured-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'featured_text',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-featured-text: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Text style.
	 *
	 * @return void
	 */
	private function toaew_style_text() {
		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Review Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=text' ),
				'selectors' => array( '{{WRAPPER}} .toaew-twall__text' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'text_typography', esc_html__( 'Review Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-twall__text', array( 'size' => 16, 'size_mobile' => 15, 'line_height' => 1.6 ) );

		$this->add_control(
			'name_color',
			array(
				'label'     => esc_html__( 'Name Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-twall__name, {{WRAPPER}} .toaew-twall__name a' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'name_typography', esc_html__( 'Name Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-twall__name', array( 'weight' => '600', 'size' => 15 ) );

		$this->add_control(
			'role_color',
			array(
				'label'     => esc_html__( 'Role Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=secondary' ),
				'selectors' => array( '{{WRAPPER}} .toaew-twall__role' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'role_typography', esc_html__( 'Role Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-twall__role', array( 'size' => 13 ) );

		$this->end_controls_section();
	}

	/**
	 * Avatar / stars / logo.
	 *
	 * @return void
	 */
	private function toaew_style_media() {
		$this->start_controls_section(
			'section_style_media',
			array(
				'label' => esc_html__( 'Avatar, Stars & Logo', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'avatar_size',
			array(
				'label'      => esc_html__( 'Avatar Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 24, 'max' => 96 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 40 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-avatar: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'avatar_radius',
			array(
				'label'      => esc_html__( 'Avatar Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-twall__avatar img' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'star_color',
			array(
				'label'     => esc_html__( 'Star Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#F5A524',
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-star: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'star_empty',
			array(
				'label'     => esc_html__( 'Empty Star Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#D9D9D9',
				'selectors' => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-star-empty: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'star_size',
			array(
				'label'      => esc_html__( 'Star Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 15 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-star-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'logo_height',
			array(
				'label'      => esc_html__( 'Logo Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'separator'  => 'before',
				'selectors'  => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-logo: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'logo_gray',
			array(
				'label'        => esc_html__( 'Greyscale Logos', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => array( '{{WRAPPER}} .toaew-twall__logo img' => 'filter: grayscale(1); opacity: 0.75;' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Pause / more buttons.
	 *
	 * @return void
	 */
	private function toaew_style_buttons() {
		$this->start_controls_section(
			'section_style_buttons',
			array(
				'label' => esc_html__( 'Pause & "Show More" Buttons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'button_color', esc_html__( 'Text', 'techoven-aew' ), '--toaew-twall-btn', '{{WRAPPER}} .toaew-twall', '' );
		$this->toaew_color( 'button_border', esc_html__( 'Border', 'techoven-aew' ), '--toaew-twall-btn-border', '{{WRAPPER}} .toaew-twall', '' );
		$this->toaew_color( 'button_hover', esc_html__( 'Hover', 'techoven-aew' ), '--toaew-twall-btn-hover', '{{WRAPPER}} .toaew-twall', '' );
		$this->toaew_typography( 'button_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-twall__pause, {{WRAPPER}} .toaew-twall__more', array( 'weight' => '600', 'size' => 12, 'transform' => 'uppercase', 'spacing' => 0.1 ) );

		$this->add_control(
			'button_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'center',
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
				'selectors' => array( '{{WRAPPER}} .toaew-twall' => '--toaew-twall-btn-align: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Star markup (halves).
	 *
	 * @param float $rating 0–5.
	 * @return string
	 */
	private function toaew_stars( $rating ) {
		$rating = max( 0, min( 5, round( (float) $rating * 2 ) / 2 ) );
		/* translators: %s: rating out of 5. */
		$html = '<span class="toaew-twall__stars" role="img" aria-label="' . esc_attr( sprintf( __( 'Rated %s out of 5', 'techoven-aew' ), $rating ) ) . '">';
		for ( $i = 1; $i <= 5; $i++ ) {
			$fill  = $rating >= $i ? 100 : ( $rating >= $i - 0.5 ? 50 : 0 );
			$html .= '<span class="toaew-twall__star" style="--toaew-twall-fill:' . (int) $fill . '%"></span>';
		}
		return $html . '</span>';
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$reviews  = array_values(
			array_filter(
				'posts' === ( $settings['source'] ?? 'manual' ) ? $this->toaew_post_items( $settings ) : ( is_array( $settings['reviews'] ?? null ) ? $settings['reviews'] : array() ),
				static function ( $r ) {
					return ! empty( $r['text'] );
				}
			)
		);

		if ( empty( $reviews ) ) {
			return;
		}

		$modes  = array( 'inherit', 'wall', 'marquee', 'stack' );
		$mode   = toaew_css_choice( $settings['mode'] ?? 'wall', array( 'wall', 'stack' ), 'wall' );
		$config = array(
			'mode'         => $mode,
			'tablet'       => toaew_css_choice( $settings['tablet_mode'] ?? 'inherit', $modes, 'inherit' ),
			'mobile'       => toaew_css_choice( $settings['mobile_mode'] ?? 'inherit', $modes, 'inherit' ),
			'pattern'      => toaew_css_choice( $settings['pattern'] ?? 'alternate', array( 'alternate', 'alternate-reverse', 'up', 'down' ), 'alternate' ),
			'perCard'      => max( 1, min( 30, (float) ( $settings['seconds_per_card'] ?? 5 ) ) ),
			'variation'    => max( 0, min( 80, (float) ( $settings['variation']['size'] ?? 20 ) ) ) / 100,
			'manual'       => 'manual' === ( $settings['distribution'] ?? 'auto' ),
			'rows'         => '1' === (string) ( $settings['marquee_rows'] ?? '2' ) ? 1 : 2,
			'stackLimit'   => max( 0, (int) ( $settings['stack_limit'] ?? 4 ) ),
			'mobileSpeed'  => max( 0.3, min( 4, (float) ( $settings['mobile_speed'] ?? 1.3 ) ) ),
			'mobileStatic' => 'yes' === ( $settings['mobile_static'] ?? '' ),
		);

		$pause_hover = toaew_css_choice( $settings['pause_hover'] ?? 'column', array( 'column', 'all', 'none' ), 'column' );
		$pause_mode  = toaew_css_choice( $settings['pause_button'] ?? 'always', array( 'always', 'focus', 'none' ), 'always' );
		$show_rating = 'yes' === ( $settings['show_rating'] ?? 'yes' );
		$show_avatar = 'yes' === ( $settings['show_avatar'] ?? 'yes' );
		$show_logo   = 'yes' === ( $settings['show_logo'] ?? 'yes' );
		$uid         = 'toaew-twall-' . $this->get_id();
		?>
		<div class="toaew-twall toaew-twall--pause-<?php echo esc_attr( $pause_hover ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-mode="<?php echo esc_attr( $mode ); ?>">
			<div class="toaew-twall__viewport" id="<?php echo esc_attr( $uid ); ?>" role="region" aria-label="<?php echo esc_attr( $settings['list_label'] ?? '' ); ?>">
				<ul class="toaew-twall__list">
					<?php foreach ( $reviews as $index => $review ) : ?>
						<?php
						$avatar   = $show_avatar ? $this->toaew_image_html( $review['avatar'] ?? array(), 'thumbnail', array( 'alt' => '' ) ) : '';
						$logo     = $show_logo ? $this->toaew_image_html( $review['logo'] ?? array(), 'medium', array( 'alt' => '' ) ) : '';
						$link_key = 'twall_link_' . $index;
						$has_link = ! empty( $review['link']['url'] );
						if ( $has_link ) {
							$this->add_link_attributes( $link_key, $review['link'] );
						}
						$column = preg_match( '/^[1-5]$/', (string) ( $review['column'] ?? '' ) ) ? (string) $review['column'] : '';
						?>
						<li class="toaew-twall__item"<?php echo '' !== $column ? ' data-column="' . esc_attr( $column ) . '"' : ''; ?>>
							<figure class="toaew-twall__card<?php echo 'yes' === ( $review['featured'] ?? '' ) ? ' is-featured' : ''; ?>">
								<?php if ( $show_rating || '' !== $logo ) : ?>
									<div class="toaew-twall__top">
										<?php
										if ( $show_rating && isset( $review['rating']['size'] ) && '' !== $review['rating']['size'] ) {
											echo $this->toaew_stars( $review['rating']['size'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Numbers only.
										}
										?>
										<?php if ( '' !== $logo ) : ?>
											<span class="toaew-twall__logo"><?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></span>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<blockquote class="toaew-twall__text"><p><?php echo esc_html( $review['text'] ); ?></p></blockquote>
								<?php if ( ! empty( $review['name'] ) || ! empty( $review['role'] ) || '' !== $avatar ) : ?>
									<figcaption class="toaew-twall__who">
										<?php if ( '' !== $avatar ) : ?>
											<span class="toaew-twall__avatar"><?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></span>
										<?php endif; ?>
										<span class="toaew-twall__meta">
											<?php if ( ! empty( $review['name'] ) ) : ?>
												<b class="toaew-twall__name">
													<?php if ( $has_link ) : ?>
														<a <?php $this->print_render_attribute_string( $link_key ); ?>><?php echo esc_html( $review['name'] ); ?></a>
													<?php else : ?>
														<?php echo esc_html( $review['name'] ); ?>
													<?php endif; ?>
												</b>
											<?php endif; ?>
											<?php if ( ! empty( $review['role'] ) ) : ?>
												<span class="toaew-twall__role"><?php echo esc_html( $review['role'] ); ?></span>
											<?php endif; ?>
										</span>
									</figcaption>
								<?php endif; ?>
							</figure>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="toaew-twall__controls">
				<?php if ( 'none' !== $pause_mode ) : ?>
					<button type="button" class="toaew-twall__pause toaew-twall__pause--<?php echo esc_attr( $pause_mode ); ?>" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-pressed="false" data-pause="<?php echo esc_attr( $settings['pause_label'] ?? '' ); ?>" data-play="<?php echo esc_attr( $settings['play_label'] ?? '' ); ?>"><?php echo esc_html( $settings['pause_label'] ?? '' ); ?></button>
				<?php endif; ?>
				<button type="button" class="toaew-twall__more"><?php echo esc_html( $settings['more_label'] ?? '' ); ?></button>
			</div>
		</div>
		<?php
	}
}
