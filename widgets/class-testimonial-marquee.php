<?php
/**
 * Widget: TOS Testimonial Marquee
 *
 * Dual-row horizontal marquee of testimonial cards with edge fades,
 * pause-on-hover, and opposite scroll directions on row two.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Testimonial Marquee widget.
 */
class TOAEW_Widget_Testimonial_Marquee extends \Elementor\Widget_Base {

	use TOAEW_Style_Kit;

	/**
	 * Constructor.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
	}

	/**
	 * Register stylesheet.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		TOAEW_Widget_Base::toaew_register_core();

		if ( ! wp_script_is( 'toaew-marquee-pause', 'registered' ) ) {
			wp_register_script( 'toaew-marquee-pause', TOAEW_PLUGIN_URL . 'assets/js/marquee-pause.js', array( 'toaew-core' ), TOAEW_VERSION, true );
		}

		if ( ! wp_style_is( 'toaew-testimonial-marquee', 'registered' ) ) {
			wp_register_style(
				'toaew-testimonial-marquee',
				TOAEW_PLUGIN_URL . 'assets/css/testimonial-marquee.css',
				array(),
				TOAEW_VERSION
			);
		}
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-testimonial-marquee';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Testimonial Marquee', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	/**
	 * Widget categories.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'techoven-advanced-widgets' );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'testimonial', 'marquee', 'review', 'carousel', 'scroll', 'techoven', 'tos' );
	}

	/**
	 * Script dependencies (pause button).
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-core', 'toaew-marquee-pause' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-testimonial-marquee' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_row_one();
		$this->toaew_content_row_two();
		$this->toaew_content_behavior();
		$this->toaew_style_wrapper();
		$this->toaew_style_card();
		$this->toaew_style_typography();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-tmarquee__card' ),
				'avatar' => array( 'type' => 'image', 'label' => esc_html__( 'Avatar', 'techoven-aew' ), 'selector' => '.toaew-tmarquee__avatar' ),
				'name' => array( 'type' => 'text', 'label' => esc_html__( 'Name', 'techoven-aew' ), 'selector' => '.toaew-tmarquee__name', 'typo' => false ),
				'handle' => array( 'type' => 'text', 'label' => esc_html__( 'Handle', 'techoven-aew' ), 'selector' => '.toaew-tmarquee__handle', 'typo' => false ),
				'quote' => array( 'type' => 'text', 'label' => esc_html__( 'Quote', 'techoven-aew' ), 'selector' => '.toaew-tmarquee__quote', 'typo' => false ),
			)
		);
	}

	/**
	 * Build repeater field definitions.
	 *
	 * @return \Elementor\Repeater
	 */
	private function toaew_testimonial_repeater() {
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'avatar',
			array(
				'label'   => esc_html__( 'Avatar', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array(
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'   => esc_html__( 'Name', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Ava M.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'handle',
			array(
				'label'   => esc_html__( 'Handle', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '@avam',
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'This marquee made our launch site feel polished in days, not weeks.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		return $repeater;
	}

	/**
	 * Default testimonials for row one.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function toaew_default_row_one() {
		return array(
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Ava M.',
				'handle' => '@avam',
				'quote'  => esc_html__( 'This marquee made our launch site feel polished in days, not weeks.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Liam R.',
				'handle' => '@liamr',
				'quote'  => esc_html__( 'The component quality is high enough that our team ships faster with fewer design tweaks.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Sophie D.',
				'handle' => '@sophied',
				'quote'  => esc_html__( 'We reused the same pattern across marketing and dashboard pages without it feeling repetitive.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Jessica T.',
				'handle' => '@jessicat',
				'quote'  => esc_html__( 'A moving testimonial row adds energy while keeping the content lightweight.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Lucas K.',
				'handle' => '@lucask',
				'quote'  => esc_html__( 'The pause-on-hover detail makes the interaction feel considered instead of noisy.', 'techoven-aew' ),
			),
		);
	}

	/**
	 * Default testimonials for row two.
	 *
	 * @return array<int, array<string, string>>
	 */
	private function toaew_default_row_two() {
		return array(
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Daniel N.',
				'handle' => '@danieln',
				'quote'  => esc_html__( 'It is one of those patterns that instantly makes a page feel alive without adding JavaScript.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Rachel S.',
				'handle' => '@rachels',
				'quote'  => esc_html__( 'We used it for logos first, then swapped in reviews and it still looked great.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Michael D.',
				'handle' => '@michaeld',
				'quote'  => esc_html__( 'Small cards, soft borders, and motion together make the whole section feel premium.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Christina N.',
				'handle' => '@christinan',
				'quote'  => esc_html__( 'The duplicated track keeps the loop smooth enough that users barely notice the reset.', 'techoven-aew' ),
			),
			array(
				'avatar' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'name'   => 'Helen Y.',
				'handle' => '@heleny',
				'quote'  => esc_html__( 'It works especially well inside landing pages with testimonials, stats, or partner logos.', 'techoven-aew' ),
			),
		);
	}

	/**
	 * Row one content section.
	 *
	 * @return void
	 */
	private function toaew_content_row_one() {
		$repeater = $this->toaew_testimonial_repeater();

		$this->start_controls_section(
			'section_row_one',
			array(
				'label' => esc_html__( 'Row 1 Testimonials', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'row_one_items',
			array(
				'label'       => esc_html__( 'Testimonials', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => $this->toaew_default_row_one(),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Row two content section.
	 *
	 * @return void
	 */
	private function toaew_content_row_two() {
		$repeater = $this->toaew_testimonial_repeater();

		$this->start_controls_section(
			'section_row_two',
			array(
				'label' => esc_html__( 'Row 2 Testimonials', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_row_two',
			array(
				'label'        => esc_html__( 'Show Row 2', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'row_two_reverse',
			array(
				'label'        => esc_html__( 'Reverse Direction', 'techoven-aew' ),
				'description'  => esc_html__( 'Row 2 scrolls in the opposite direction by default.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'show_row_two' => 'yes' ),
			)
		);

		$this->add_control(
			'row_two_items',
			array(
				'label'       => esc_html__( 'Testimonials', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => $this->toaew_default_row_two(),
				'condition'   => array( 'show_row_two' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Behavior controls.
	 *
	 * @return void
	 */
	private function toaew_content_behavior() {
		$this->start_controls_section(
			'section_behavior',
			array(
				'label' => esc_html__( 'Behavior', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'       => esc_html__( 'Speed (seconds per loop)', 'techoven-aew' ),
				'description' => esc_html__( 'Higher = slower scroll.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 10,
				'max'         => 180,
				'step'        => 1,
				'default'     => 68,
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'techoven-aew' ),
				'description'  => esc_html__( 'Only the hovered row pauses; the other row keeps scrolling.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'pause_button',
			array(
				'label'       => esc_html__( 'Pause Button', 'techoven-aew' ),
				'description' => esc_html__( 'Lets visitors stop the motion (accessibility requirement WCAG 2.2.2). "On keyboard focus" keeps the design unchanged: the button appears only when tabbed to.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'focus',
				'options'     => array(
					'focus'  => esc_html__( 'On keyboard focus', 'techoven-aew' ),
					'always' => esc_html__( 'Always visible', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'show_fade',
			array(
				'label'        => esc_html__( 'Edge Fade', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Wrapper style controls.
	 *
	 * @return void
	 */
	private function toaew_style_wrapper() {
		$this->start_controls_section(
			'section_style_wrapper',
			array(
				'label' => esc_html__( 'Wrapper', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bg_color',
			array(
				'label'   => esc_html__( 'Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors'   => toaew_color_var_selectors( '--toaew-tmarquee-bg', '{{WRAPPER}} .toaew-tmarquee' ),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Gap Between Rows', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'rem', 'size' => 0.5 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'fade_width',
			array(
				'label'          => esc_html__( 'Edge Fade Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'default'        => array( 'unit' => 'rem', 'size' => 5 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 2 ),
				'condition'      => array( 'show_fade' => 'yes' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-fade-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Card style controls.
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

		$this->add_responsive_control(
			'card_width',
			array(
				'label'          => esc_html__( 'Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array( 'px' => array( 'min' => 200, 'max' => 500 ) ),
				'default'        => array( 'unit' => 'rem', 'size' => 18 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 14 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-card-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_gap',
			array(
				'label'          => esc_html__( 'Gap Between Cards', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'        => array( 'unit' => 'rem', 'size' => 1 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 0.75 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-card-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'rem', 'size' => 1 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-card-pad: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'   => esc_html__( 'Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors'   => toaew_color_var_selectors( '--toaew-tmarquee-card-bg', '{{WRAPPER}} .toaew-tmarquee' ),
			)
		);

		$this->add_control(
			'card_border_color',
			array(
				'label'   => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#e5e7eb',
				'selectors'   => toaew_color_var_selectors( '--toaew-tmarquee-card-border', '{{WRAPPER}} .toaew-tmarquee' ),
			)
		);

		$this->add_responsive_control(
			'card_border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 1 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-card-border-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'rem', 'size' => 0.75 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-card-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-tmarquee__card',
			)
		);

		$this->add_responsive_control(
			'avatar_size',
			array(
				'label'      => esc_html__( 'Avatar Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 24, 'max' => 96 ) ),
				'default'    => array( 'unit' => 'rem', 'size' => 2.5 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tmarquee' => '--toaew-tmarquee-avatar-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'avatar_shape',
			array(
				'label'   => esc_html__( 'Avatar Shape', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'circle',
				'options' => array(
					'circle' => esc_html__( 'Circle', 'techoven-aew' ),
					'square' => esc_html__( 'Square', 'techoven-aew' ),
				),
				'prefix_class'          => 'toaew-tmarquee--avatar-%s',
				'selectors'             => array(
					'{{WRAPPER}} .toaew-tmarquee__avatar' => 'border-radius: {{VALUE}} !important;',
				),
				'selectors_dictionary'  => array(
					'circle' => '50%',
					'square' => '0',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Typography style controls.
	 *
	 * @return void
	 */
	private function toaew_style_typography() {
		$this->start_controls_section(
			'section_style_typography',
			array(
				'label' => esc_html__( 'Typography', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'name_color',
			array(
				'label'   => esc_html__( 'Name Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#111827',
				'selectors'   => toaew_color_var_selectors( '--toaew-tmarquee-name-color', '{{WRAPPER}} .toaew-tmarquee' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'name_typography',
				'label'    => esc_html__( 'Name Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-tmarquee__name',
			)
		);

		$this->add_control(
			'handle_color',
			array(
				'label'   => esc_html__( 'Handle Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#6b7280',
				'selectors'   => toaew_color_var_selectors( '--toaew-tmarquee-handle-color', '{{WRAPPER}} .toaew-tmarquee' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'handle_typography',
				'label'    => esc_html__( 'Handle Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-tmarquee__handle',
			)
		);

		$this->add_control(
			'quote_color',
			array(
				'label'   => esc_html__( 'Quote Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#4b5563',
				'selectors'   => toaew_color_var_selectors( '--toaew-tmarquee-quote-color', '{{WRAPPER}} .toaew-tmarquee' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'quote_typography',
				'label'    => esc_html__( 'Quote Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-tmarquee__quote',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build inline CSS variables.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function toaew_build_vars( $settings ) {
		$vars = array();
		$add  = static function ( $name, $val ) use ( &$vars ) {
			$val = toaew_css_value( $val );
			if ( '' !== $val ) {
				$vars[] = $name . ':' . $val;
			}
		};

		// Gaps, padding, borders, radius and avatar size are responsive and
		// emitted via Elementor selectors.
		$speed = min( 600, max( 10, (int) $settings['speed'] ) );
		$add( '--toaew-tmarquee-duration', $speed . 's' );

		return implode( ';', $vars );
	}

	/**
	 * Render one testimonial card.
	 *
	 * @param array $item Repeater item.
	 * @return void
	 */
	private function toaew_render_card( $item ) {
		if ( empty( $item['quote'] ) && empty( $item['name'] ) ) {
			return;
		}

		$name   = isset( $item['name'] ) ? $item['name'] : '';
		$handle = isset( $item['handle'] ) ? $item['handle'] : '';
		$quote  = isset( $item['quote'] ) ? $item['quote'] : '';
		$avatar = ( isset( $item['avatar']['url'] ) && '' !== $item['avatar']['url'] ) ? $item['avatar']['url'] : '';
		?>
		<figure class="toaew-tmarquee__card">
			<div class="toaew-tmarquee__header">
				<?php if ( '' !== $avatar ) : ?>
					<img
						class="toaew-tmarquee__avatar"
						src="<?php echo esc_url( $avatar ); ?>"
						alt=""
						loading="lazy"
						decoding="async"
					>
				<?php endif; ?>
				<div class="toaew-tmarquee__meta">
					<?php if ( '' !== $name ) : ?>
						<p class="toaew-tmarquee__name"><?php echo esc_html( $name ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $handle ) : ?>
						<p class="toaew-tmarquee__handle"><?php echo esc_html( $handle ); ?></p>
					<?php endif; ?>
				</div>
			</div>
			<?php if ( '' !== $quote ) : ?>
				<blockquote class="toaew-tmarquee__quote"><?php echo esc_html( $quote ); ?></blockquote>
			<?php endif; ?>
		</figure>
		<?php
	}

	/**
	 * Render one marquee row.
	 *
	 * @param array  $items    Repeater items.
	 * @param bool   $reverse  Whether to reverse scroll direction.
	 * @return void
	 */
	private function toaew_render_row( $items, $reverse = false ) {
		if ( empty( $items ) ) {
			return;
		}

		$row_class = 'toaew-tmarquee__row';
		if ( $reverse ) {
			$row_class .= ' toaew-tmarquee__row--reverse';
		}
		?>
		<div class="<?php echo esc_attr( $row_class ); ?>">
			<div class="toaew-tmarquee__viewport">
				<div class="toaew-tmarquee__track">
					<div class="toaew-tmarquee__set">
						<?php foreach ( $items as $item ) : ?>
							<?php $this->toaew_render_card( $item ); ?>
						<?php endforeach; ?>
					</div>
					<div class="toaew-tmarquee__set" aria-hidden="true">
						<?php foreach ( $items as $item ) : ?>
							<?php $this->toaew_render_card( $item ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Pause / play button for the marquee (WCAG 2.2.2).
	 *
	 * @param array  $settings Widget settings.
	 * @param string $class    BEM block class for styling.
	 * @return void
	 */
	private function toaew_render_pause_button( $settings, $class ) {
		$mode = toaew_css_choice( $settings['pause_button'] ?? 'focus', array( 'focus', 'always', 'none' ), 'focus' );

		if ( 'none' === $mode ) {
			return;
		}

		printf(
			'<button type="button" class="%1$s %1$s--%2$s" data-pause="%3$s" data-play="%4$s">%3$s</button>',
			esc_attr( $class ),
			esc_attr( $mode ),
			esc_attr__( 'Pause animation', 'techoven-aew' ),
			esc_attr__( 'Play animation', 'techoven-aew' )
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$row_one  = is_array( $settings['row_one_items'] ) ? $settings['row_one_items'] : array();
		$row_two  = is_array( $settings['row_two_items'] ) ? $settings['row_two_items'] : array();

		if ( empty( $row_one ) && ( 'yes' !== $settings['show_row_two'] || empty( $row_two ) ) ) {
			return;
		}

		$this->add_render_attribute( 'wrapper', 'class', 'toaew-tmarquee' );

		if ( 'yes' === $settings['pause_on_hover'] ) {
			$this->add_render_attribute( 'wrapper', 'class', 'toaew-tmarquee--pause' );
		}

		if ( 'yes' !== $settings['show_fade'] ) {
			$this->add_render_attribute( 'wrapper', 'class', 'toaew-tmarquee--no-fade' );
		}

		$style = $this->toaew_build_vars( $settings );
		if ( '' !== $style ) {
			$this->add_render_attribute( 'wrapper', 'style', $style );
		}
		?>
		<div <?php echo $this->get_render_attribute_string( 'wrapper' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( ! empty( $row_one ) ) : ?>
				<?php $this->toaew_render_row( $row_one, false ); ?>
			<?php endif; ?>
			<?php if ( 'yes' === $settings['show_row_two'] && ! empty( $row_two ) ) : ?>
				<?php $this->toaew_render_row( $row_two, 'yes' === $settings['row_two_reverse'] ); ?>
			<?php endif; ?>
			<?php $this->toaew_render_pause_button( $settings, 'toaew-tmarquee__pause' ); ?>
		</div>
		<?php
	}
}
