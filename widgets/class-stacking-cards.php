<?php
/**
 * Widget: TOS Stacking Cards
 *
 * Cards pin (position: sticky) and stack on top of each other while the
 * page scrolls; cards underneath scale down and dim as new ones arrive.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stacking Cards widget.
 */
class TOAEW_Widget_Stacking_Cards extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'stacking-cards';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'card_text_default' => 'text',
		'button_bg' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-stacking-cards';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Stacking Cards', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-flip-box';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'stack', 'sticky', 'cards', 'scroll', 'pin', 'techoven', 'tos', 'stacking' );
	}

	/**
	 * Recursion guard for templates shown inside cards.
	 *
	 * @var int
	 */
	private static $toaew_depth = 0;

	/**
	 * Whether the template list is needed (editor / admin / AJAX only).
	 *
	 * @return bool
	 */
	private function toaew_needs_options() {
		return is_admin() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context check.
	}

	/**
	 * Saved Elementor templates for the card picker.
	 *
	 * @return array<string, string>
	 */
	private function toaew_template_options() {
		$options = array( '' => esc_html__( '— Select a template —', 'techoven-aew' ) );
		if ( ! $this->toaew_needs_options() ) {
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
	 * Render a saved template inside a card, guarding against recursion.
	 *
	 * @param int $template_id Template post ID.
	 * @return void
	 */
	private function toaew_render_template( $template_id ) {
		$template_id = absint( $template_id );
		if ( ! $template_id || self::$toaew_depth > 1 || ! class_exists( '\Elementor\Plugin' ) || ! isset( \Elementor\Plugin::$instance->frontend ) ) {
			return;
		}
		if ( 'publish' !== get_post_status( $template_id ) && ! current_user_can( 'edit_post', $template_id ) ) {
			return;
		}
		++self::$toaew_depth;
		echo \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor renders and escapes its own content.
		--self::$toaew_depth;
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_cards',
			array(
				'label' => esc_html__( 'Cards', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();
		$is_content = array( 'card_type' => 'content' );

		$repeater->add_control(
			'card_type',
			array(
				'label'   => esc_html__( 'Card Content', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'content',
				'options' => array(
					'content'  => esc_html__( 'Text, image and buttons', 'techoven-aew' ),
					'template' => esc_html__( 'Elementor template', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'template_id',
			array(
				'label'       => esc_html__( 'Template', 'techoven-aew' ),
				'description' => esc_html__( 'Design the card freely as a saved template (Templates → Saved Templates).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'label_block' => true,
				'options'     => $this->toaew_template_options(),
				'condition'   => array( 'card_type' => 'template' ),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'condition'   => $is_content,
			)
		);

		$repeater->add_control(
			'badge',
			array(
				'label'       => esc_html__( 'Badge', 'techoven-aew' ),
				'description' => esc_html__( 'A short pill such as "New" or "Popular".', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'eyebrow',
			array(
				'label'   => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Step', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Card title', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_content,
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'Describe this step, feature or benefit in a sentence or two.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'image_fit',
			array(
				'label'     => esc_html__( 'Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''        => esc_html__( 'Same as all cards', 'techoven-aew' ),
					'cover'   => esc_html__( 'Cover (fill, crop)', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain (whole image)', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-fit: {{VALUE}};',
				),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'image_focus',
			array(
				'label'     => esc_html__( 'Image Focus Point', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''              => esc_html__( 'Same as all cards', 'techoven-aew' ),
					'center center' => esc_html__( 'Center', 'techoven-aew' ),
					'center top'    => esc_html__( 'Top', 'techoven-aew' ),
					'center bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left center'   => esc_html__( 'Left', 'techoven-aew' ),
					'right center'  => esc_html__( 'Right', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-focus: {{VALUE}};',
				),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'dynamic' => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'button_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array(
					'card_type'    => 'content',
					'button_text!' => '',
				),
			)
		);

		$repeater->add_control(
			'button2_text',
			array(
				'label'     => esc_html__( 'Second Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => '',
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'button2_link',
			array(
				'label'     => esc_html__( 'Second Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array(
					'card_type'     => 'content',
					'button2_text!' => '',
				),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Card Link', 'techoven-aew' ),
				'description' => esc_html__( 'Makes the whole card clickable. Buttons keep their own links.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
				'condition'   => $is_content,
			)
		);

		$repeater->add_control(
			'card_id',
			array(
				'label'       => esc_html__( 'Card ID', 'techoven-aew' ),
				'description' => esc_html__( 'Link to this card from anywhere, e.g. a header link to #pricing. Letters, numbers, - and _ only; use each ID once per page.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'ai'          => array( 'active' => false ),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'card_class',
			array(
				'label'       => esc_html__( 'Card CSS Classes', 'techoven-aew' ),
				'description' => esc_html__( 'Added to this card for your own CSS. Separate several with spaces.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'ai'          => array( 'active' => false ),
			)
		);

		$repeater->add_control(
			'badge_bg',
			array(
				'label'     => esc_html__( 'Badge Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-badge-bg: {{VALUE}};',
				),
				'condition' => array( 'badge!' => '' ),
			)
		);

		$repeater->add_control(
			'card_bg',
			array(
				'label'       => esc_html__( 'Card Background', 'techoven-aew' ),
				'description' => esc_html__( 'Overrides Style → Card → Background for this card (unless Card Colours is set to "Same for all cards"). Clear it to use the Style colour.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-card-bg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'card_color',
			array(
				'label'     => esc_html__( 'Card Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-card-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => array(
					array(
						'eyebrow'  => '01',
						'title'    => esc_html__( 'Plan the launch', 'techoven-aew' ),
						'card_bg'  => '#EEF2FF',
					),
					array(
						'eyebrow'  => '02',
						'title'    => esc_html__( 'Design every screen', 'techoven-aew' ),
						'card_bg'  => '#FDF2F8',
					),
					array(
						'eyebrow'  => '03',
						'title'    => esc_html__( 'Build and test', 'techoven-aew' ),
						'card_bg'  => '#ECFDF5',
					),
					array(
						'eyebrow'  => '04',
						'title'    => esc_html__( 'Ship with confidence', 'techoven-aew' ),
						'card_bg'  => '#FFF7ED',
					),
				),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'numbering',
			array(
				'label'   => esc_html__( 'Automatic Numbering', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => array(
					'none'    => esc_html__( 'None', 'techoven-aew' ),
					'replace' => esc_html__( '01, 02, 03 instead of the eyebrow', 'techoven-aew' ),
					'prefix'  => esc_html__( '01, 02, 03 before the eyebrow', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'badge_position',
			array(
				'label'   => esc_html__( 'Badge Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inline',
				'options' => array(
					'inline'       => esc_html__( 'Above the text', 'techoven-aew' ),
					'corner-right' => esc_html__( 'Top right corner', 'techoven-aew' ),
					'corner-left'  => esc_html__( 'Top left corner', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_card_layout',
			array(
				'label' => esc_html__( 'Card Layout', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'image_position',
			array(
				'label'          => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => 'right',
				'mobile_default' => 'top',
				'options'        => array(
					'right'  => esc_html__( 'Right', 'techoven-aew' ),
					'left'   => esc_html__( 'Left', 'techoven-aew' ),
					'top'    => esc_html__( 'Top', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'none'   => esc_html__( 'Hidden', 'techoven-aew' ),
				),
				'prefix_class'   => 'toaew-sc-img%s-',
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'       => esc_html__( 'Image Width', 'techoven-aew' ),
				'description' => esc_html__( 'When the image is left or right. The text takes the rest.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 20, 'max' => 80 ) ),
				'selectors'   => array(
					'{{WRAPPER}}' => '--toaew-sc-img-w: {{SIZE}}%;',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'       => esc_html__( 'Image Height', 'techoven-aew' ),
				'description' => esc_html__( 'When the image is on top or at the bottom.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'vh' ),
				'range'       => array(
					'px' => array( 'min' => 80, 'max' => 800 ),
					'vh' => array( 'min' => 10, 'max' => 80 ),
				),
				'selectors'   => array(
					'{{WRAPPER}}' => '--toaew-sc-img-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_fit',
			array(
				'label'     => esc_html__( 'Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Cover (fill, crop)', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain (whole image)', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-fit: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'image_focus',
			array(
				'label'     => esc_html__( 'Image Focus Point', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'center center',
				'options'   => array(
					'center center' => esc_html__( 'Center', 'techoven-aew' ),
					'center top'    => esc_html__( 'Top', 'techoven-aew' ),
					'center bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left center'   => esc_html__( 'Left', 'techoven-aew' ),
					'right center'  => esc_html__( 'Right', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-focus: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_v',
			array(
				'label'       => esc_html__( 'Text Position', 'techoven-aew' ),
				'description' => esc_html__( '"Space between" keeps the text at the top and the buttons at the bottom.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''              => esc_html__( 'Default', 'techoven-aew' ),
					'flex-start'    => esc_html__( 'Top', 'techoven-aew' ),
					'center'        => esc_html__( 'Center', 'techoven-aew' ),
					'flex-end'      => esc_html__( 'Bottom', 'techoven-aew' ),
					'space-between' => esc_html__( 'Space between', 'techoven-aew' ),
				),
				'separator'   => 'before',
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-v: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_h',
			array(
				'label'                => esc_html__( 'Text Alignment', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'options'              => array(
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
					'left'   => '--toaew-sc-ta: left; --toaew-sc-ai: flex-start;',
					'center' => '--toaew-sc-ta: center; --toaew-sc-ai: center;',
					'right'  => '--toaew-sc-ta: right; --toaew-sc-ai: flex-end;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-sc' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_stack',
			array(
				'label' => esc_html__( 'Stacking', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'sticky_top',
			array(
				'label'       => esc_html__( 'Sticky Offset From Top', 'techoven-aew' ),
				'description' => esc_html__( 'Increase this when the site has a sticky header.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'vh' ),
				'range'       => array(
					'px' => array( 'min' => 0, 'max' => 400 ),
					'vh' => array( 'min' => 0, 'max' => 50 ),
				),
				'default'     => array( 'unit' => 'px', 'size' => 96 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'stack_offset',
			array(
				'label'       => esc_html__( 'Peek Offset', 'techoven-aew' ),
				'description' => esc_html__( 'How much of each previous card stays visible above the next one.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'     => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-peek: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_spacing',
			array(
				'label'      => esc_html__( 'Scroll Space Between Cards', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 600 ),
					'vh' => array( 'min' => 0, 'max' => 80 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 20 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-space: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'end_hold',
			array(
				'label'       => esc_html__( 'Hold At The End', 'techoven-aew' ),
				'description' => esc_html__( 'Extra scrolling while the finished stack stays pinned, before it leaves.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'vh', 'px' ),
				'range'       => array(
					'vh' => array( 'min' => 0, 'max' => 100 ),
					'px' => array( 'min' => 0, 'max' => 800 ),
				),
				'default'     => array( 'unit' => 'vh', 'size' => 20 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-hold: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'equal_height',
			array(
				'label'        => esc_html__( 'Equal Height Cards', 'techoven-aew' ),
				'description'  => esc_html__( 'All cards take the height of the tallest one that fits the screen, so the stack lines up.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'scale_step',
			array(
				'label'       => esc_html__( 'Scale Down Per Card', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 0.15, 'step' => 0.01 ) ),
				'default'     => array( 'size' => 0.05 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-scale-step: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'dim_step',
			array(
				'label'     => esc_html__( 'Dim Per Card', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 0.4, 'step' => 0.01 ) ),
				'default'   => array( 'size' => 0.08 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-dim-step: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'disable_on_mobile',
			array(
				'label'        => esc_html__( 'Plain List On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Below 768px, show the cards as a normal list without pinning.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'toaew-sc-mobile-plain-',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_colors',
			array(
				'label'       => esc_html__( 'Card Colours', 'techoven-aew' ),
				'description' => esc_html__( '"Same for all cards" uses the Background and Text colours below (Global Colors included) on every card and ignores the colours set on each card.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'each',
				'options'     => array(
					'each' => esc_html__( 'Each card\'s own colours (if set)', 'techoven-aew' ),
					'all'  => esc_html__( 'Same for all cards', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'card_bg_default',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_text_default',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-title: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Eyebrow Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-eyebrow: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'body_color',
			array(
				'label'     => esc_html__( 'Text Paragraph Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-text: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_min_height',
			array(
				'label'      => esc_html__( 'Min Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 120, 'max' => 900 ),
					'vh' => array( 'min' => 10, 'max' => 90 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 420 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-min-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 28 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .toaew-sc__card',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-sc__card',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Typography', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-sc__eyebrow',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-sc__title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'label'    => esc_html__( 'Text', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-sc__text',
			)
		);

		$this->add_control(
			'button_bg',
			array(
				'label'     => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-btn-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-btn-color: {{VALUE}};',
				),
			)
		);

		$this->toaew_color( 'button2_bg', esc_html__( 'Second Button Background', 'techoven-aew' ), '--toaew-sc-btn2-bg', '{{WRAPPER}} .toaew-sc' );
		$this->toaew_color( 'button2_color', esc_html__( 'Second Button Text', 'techoven-aew' ), '--toaew-sc-btn2-color', '{{WRAPPER}} .toaew-sc' );
		$this->toaew_color( 'badge_bg_all', esc_html__( 'Badge Background', 'techoven-aew' ), '--toaew-sc-badge-bg', '{{WRAPPER}} .toaew-sc' );
		$this->toaew_color( 'badge_color', esc_html__( 'Badge Text', 'techoven-aew' ), '--toaew-sc-badge-color', '{{WRAPPER}} .toaew-sc' );
		$this->toaew_color( 'icon_color', esc_html__( 'Icon', 'techoven-aew' ), '--toaew-sc-icon', '{{WRAPPER}} .toaew-sc' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-sc__card' ),
				'body' => array( 'type' => 'box', 'label' => esc_html__( 'Card Text Area', 'techoven-aew' ), 'selector' => '.toaew-sc__body' ),
				'media' => array( 'type' => 'image', 'label' => esc_html__( 'Card Images', 'techoven-aew' ), 'selector' => '.toaew-sc__media img', 'size' => false ),
				'eyebrow' => array( 'type' => 'text', 'label' => esc_html__( 'Eyebrow', 'techoven-aew' ), 'selector' => '.toaew-sc__eyebrow', 'box' => true ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-sc__title', 'align' => true ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-sc__text', 'align' => true ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Icon', 'techoven-aew' ), 'selector' => '.toaew-sc__icon' ),
				'badge' => array( 'type' => 'text', 'label' => esc_html__( 'Badge', 'techoven-aew' ), 'selector' => '.toaew-sc__badge', 'box' => true ),
				'btn' => array( 'type' => 'button', 'label' => esc_html__( 'First Button', 'techoven-aew' ), 'selector' => '.toaew-sc__btn--1' ),
				'btn2' => array( 'type' => 'button', 'label' => esc_html__( 'Second Button', 'techoven-aew' ), 'selector' => '.toaew-sc__btn--2' ),
			)
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$cards    = ! empty( $settings['cards'] ) && is_array( $settings['cards'] ) ? $settings['cards'] : array();

		if ( empty( $cards ) ) {
			return;
		}

		$tag       = toaew_heading_tag( $settings['title_tag'] ?? 'h3', 'h3' );
		$count     = count( $cards );
		$numbering = toaew_css_choice( $settings['numbering'] ?? 'none', array( 'none', 'replace', 'prefix' ), 'none' );
		$badge_pos = toaew_css_choice( $settings['badge_position'] ?? 'inline', array( 'inline', 'corner-right', 'corner-left' ), 'inline' );
		$classes   = array( 'toaew-sc' );
		if ( 'all' === ( $settings['card_colors'] ?? 'each' ) ) {
			$classes[] = 'toaew-sc--uniform';
		}
		if ( 'yes' === ( $settings['equal_height'] ?? 'yes' ) ) {
			$classes[] = 'toaew-sc--equal';
		}
		$notice = $this->toaew_is_edit_mode() ? __( 'A parent container has Overflow set to Hidden, Auto or Scroll, which stops these cards from pinning. Set its Overflow to Default.', 'techoven-aew' ) : '';
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="<?php echo esc_attr( '--toaew-sc-count:' . $count ); ?>"<?php echo '' !== $notice ? ' data-notice="' . esc_attr( $notice ) . '"' : ''; ?>>
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php
				$item_class  = 'toaew-sc__item elementor-repeater-item-' . sanitize_html_class( $card['_id'] ?? (string) $index );
				$is_template = 'template' === ( $card['card_type'] ?? 'content' );
				$image_html  = $is_template ? '' : $this->toaew_image_html( $card['image'] ?? array(), 'large', array( 'class' => 'toaew-sc__img' ) );
				$title       = (string) ( $card['title'] ?? '' );
				$badge       = trim( (string) ( $card['badge'] ?? '' ) );
				$has_link    = ! $is_template && ! empty( $card['link']['url'] );
				$link_key    = 'card_link_' . $index;
				$number      = sprintf( '%02d', $index + 1 );
				$eyebrow     = 'replace' === $numbering ? '' : (string) ( $card['eyebrow'] ?? '' );
				$card_class  = 'toaew-sc__card' . ( '' !== $image_html ? ' has-media' : '' ) . ( $is_template ? ' is-template' : '' ) . ( $has_link ? ' is-linked' : '' );
				$extra_class = toaew_sanitize_class_list( (string) ( $card['card_class'] ?? '' ) );
				$card_class .= '' !== $extra_class ? ' ' . $extra_class : '';
				$anchor_id   = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $card['card_id'] ?? '' ) );
				$badge_html  = '' !== $badge ? '<span class="toaew-sc__badge toaew-sc__badge--' . esc_attr( $badge_pos ) . '">' . esc_html( $badge ) . '</span>' : '';

				if ( $has_link ) {
					$this->add_link_attributes( $link_key, $card['link'] );
					$this->add_render_attribute( $link_key, 'class', 'toaew-sc__cover' );
					$this->add_render_attribute( $link_key, 'aria-label', '' !== $title ? $title : __( 'Open', 'techoven-aew' ) );
				}
				?>
				<?php if ( '' !== $anchor_id ) : ?>
					<span class="toaew-sc__anchor" id="<?php echo esc_attr( $anchor_id ); ?>" style="<?php echo esc_attr( '--toaew-sc-index:' . (int) $index ); ?>"></span>
				<?php endif; ?>
				<div class="<?php echo esc_attr( $item_class ); ?>" style="<?php echo esc_attr( '--toaew-sc-index:' . (int) $index ); ?>">
					<article class="<?php echo esc_attr( $card_class ); ?>">
						<?php if ( $has_link ) : ?>
							<a <?php $this->print_render_attribute_string( $link_key ); ?>></a>
						<?php endif; ?>
						<?php
						if ( 'inline' !== $badge_pos ) {
							echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
						}
						?>
						<?php if ( $is_template ) : ?>
							<div class="toaew-sc__template">
								<?php
								if ( 'inline' === $badge_pos ) {
									echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
								}
								$this->toaew_render_template( $card['template_id'] ?? 0 );
								?>
							</div>
						<?php else : ?>
							<div class="toaew-sc__body">
								<div class="toaew-sc__head">
									<?php if ( ! empty( $card['icon']['value'] ) ) : ?>
										<span class="toaew-sc__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $card['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
									<?php endif; ?>
									<?php
									if ( 'inline' === $badge_pos ) {
										echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
									}
									?>
									<?php if ( 'none' !== $numbering || '' !== $eyebrow ) : ?>
										<span class="toaew-sc__eyebrow">
											<?php if ( 'none' !== $numbering ) : ?>
												<span class="toaew-sc__num"><?php echo esc_html( $number ); ?></span>
											<?php endif; ?>
											<?php echo esc_html( $eyebrow ); ?>
										</span>
									<?php endif; ?>
									<?php if ( '' !== $title ) : ?>
										<<?php echo esc_attr( $tag ); ?> class="toaew-sc__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
									<?php endif; ?>
									<?php if ( ! empty( $card['text'] ) ) : ?>
										<div class="toaew-sc__text"><?php echo wp_kses_post( wpautop( (string) $card['text'] ) ); ?></div>
									<?php endif; ?>
								</div>
								<?php if ( '' !== trim( (string) ( $card['button_text'] ?? '' ) ) || '' !== trim( (string) ( $card['button2_text'] ?? '' ) ) ) : ?>
									<div class="toaew-sc__actions">
										<?php $this->toaew_render_button( 'btn_' . $index, $card['button_text'] ?? '', $card['button_link'] ?? array(), 'toaew-sc__btn toaew-sc__btn--1' ); ?>
										<?php $this->toaew_render_button( 'btn2_' . $index, $card['button2_text'] ?? '', $card['button2_link'] ?? array(), 'toaew-sc__btn toaew-sc__btn--2' ); ?>
									</div>
								<?php endif; ?>
							</div>
							<?php if ( '' !== $image_html ) : ?>
								<div class="toaew-sc__media"><?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
							<?php endif; ?>
						<?php endif; ?>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
