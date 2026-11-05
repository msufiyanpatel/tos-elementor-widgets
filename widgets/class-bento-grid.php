<?php
/**
 * Widget: TOS Bento Grid
 *
 * Asymmetric card grid: every card sets its own column / row span per
 * breakpoint, or a layout pattern does it for all cards. Cards can be
 * content cards (image above, below, left or right) or full-bleed image
 * cards, with badge, eyebrow, icon, title, text and button, whole-card links,
 * seven card designs, content alignment (top / center / bottom / space
 * between / evenly) and hover effects (lift, zoom, glow, cursor spotlight).
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Bento Grid widget.
 */
class TOAEW_Widget_Bento_Grid extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'bento-grid';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'card_color_default' => 'text',
		'accent' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-bento-grid';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Bento Grid', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-masonry';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'bento', 'grid', 'cards', 'features', 'masonry', 'layout', 'techoven', 'tos' );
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

		$repeater->start_controls_tabs( 'card_tabs' );
		$repeater->start_controls_tab( 'card_tab_content', array( 'label' => esc_html__( 'Content', 'techoven-aew' ) ) );

		$repeater->add_control(
			'variant',
			array(
				'label'   => esc_html__( 'Card Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'content',
				'options' => array(
					'content' => esc_html__( 'Content (image optional)', 'techoven-aew' ),
					'image'   => esc_html__( 'Full image with overlay text', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'badge',
			array(
				'label'       => esc_html__( 'Badge / Bubble', 'techoven-aew' ),
				'description' => esc_html__( 'A short pill such as "New", "Urgent" or "Most popular".', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'eyebrow',
			array(
				'label'       => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'description' => esc_html__( 'Small text above the title.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Card title', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'A sentence about this benefit.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'dynamic'   => array( 'active' => true ),
				'separator' => 'before',
			)
		);

		$repeater->add_control(
			'button_link',
			array(
				'label'       => esc_html__( 'Button Link', 'techoven-aew' ),
				'description' => esc_html__( 'Empty = the card link.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'button_text!' => '' ),
			)
		);

		$repeater->add_control(
			'button_icon',
			array(
				'label'       => esc_html__( 'Button Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'condition'   => array( 'button_text!' => '' ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Card Link', 'techoven-aew' ),
				'description' => esc_html__( 'Makes the whole card clickable (works with or without a title).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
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

		$repeater->end_controls_tab();
		$repeater->start_controls_tab( 'card_tab_layout', array( 'label' => esc_html__( 'Layout', 'techoven-aew' ) ) );

		$repeater->add_responsive_control(
			'col_span',
			array(
				'label'          => esc_html__( 'Column Span', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'range'          => array( 'px' => array( 'min' => 1, 'max' => 6 ) ),
				'default'        => array( 'size' => 1 ),
				'mobile_default' => array( 'size' => 1 ),
				'selectors'      => array(
					// Clamped to the column count in CSS, so a 3-wide card never
					// breaks a 2-column tablet grid.
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-span: {{SIZE}};',
				),
			)
		);

		$repeater->add_responsive_control(
			'row_span',
			array(
				'label'     => esc_html__( 'Row Span', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 1, 'max' => 4 ) ),
				'default'   => array( 'size' => 1 ),
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'grid-row: span {{SIZE}};',
				),
			)
		);

		$repeater->add_control(
			'card_style',
			array(
				'label'   => esc_html__( 'Card Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''        => esc_html__( 'Same as the grid', 'techoven-aew' ),
					'accent'  => esc_html__( 'Accent (filled)', 'techoven-aew' ),
					'dark'    => esc_html__( 'Dark', 'techoven-aew' ),
					'light'   => esc_html__( 'Light', 'techoven-aew' ),
					'outline' => esc_html__( 'Outline', 'techoven-aew' ),
					'tint'    => esc_html__( 'Accent tint', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-card-bg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'card_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-card-color: {{VALUE}};',
					'{{WRAPPER}} {{CURRENT_ITEM}} .toaew-bento__title' => 'color: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'badge_bg',
			array(
				'label'     => esc_html__( 'Badge Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-badge-bg: {{VALUE}};',
				),
				'condition' => array( 'badge!' => '' ),
			)
		);

		$repeater->add_control(
			'image_position',
			array(
				'label'     => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''       => esc_html__( 'Same as the grid', 'techoven-aew' ),
					'top'    => esc_html__( 'Above the text', 'techoven-aew' ),
					'bottom' => esc_html__( 'Below the text', 'techoven-aew' ),
					'left'   => esc_html__( 'Left of the text', 'techoven-aew' ),
					'right'  => esc_html__( 'Right of the text', 'techoven-aew' ),
				),
				'separator' => 'before',
				'condition' => array( 'variant' => 'content' ),
			)
		);

		$repeater->add_control(
			'image_fit',
			array(
				'label'     => esc_html__( 'Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''        => esc_html__( 'Same as the grid', 'techoven-aew' ),
					'cover'   => esc_html__( 'Cover (fill, crop)', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain (whole image)', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-fit: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'image_focus',
			array(
				'label'     => esc_html__( 'Image Focus Point', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''              => esc_html__( 'Same as the grid', 'techoven-aew' ),
					'center center' => esc_html__( 'Center', 'techoven-aew' ),
					'center top'    => esc_html__( 'Top', 'techoven-aew' ),
					'center bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left center'   => esc_html__( 'Left', 'techoven-aew' ),
					'right center'  => esc_html__( 'Right', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-focus: {{VALUE}};',
				),
			)
		);

		$repeater->add_responsive_control(
			'v_align',
			array(
				'label'                => esc_html__( 'Content Vertical Position', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::SELECT,
				'default'              => '',
				'options'              => self::toaew_justify_options( true ),
				'selectors'            => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-bento-justify: {{VALUE}};',
				),
			)
		);

		$repeater->add_responsive_control(
			'h_align',
			array(
				'label'                => esc_html__( 'Content Alignment', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'options'              => self::toaew_align_options(),
				'selectors_dictionary' => self::toaew_align_dictionary(),
				'selectors'            => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '{{VALUE}}',
				),
			)
		);

		$repeater->end_controls_tab();
		$repeater->end_controls_tabs();

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title || badge || eyebrow }}',
				'default'     => array(
					array(
						'title'    => esc_html__( 'Everything in one place', 'techoven-aew' ),
						'badge'    => esc_html__( 'New', 'techoven-aew' ),
						'col_span' => array( 'size' => 2 ),
						'row_span' => array( 'size' => 2 ),
						'image'    => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
						'card_bg'  => '#EEF2FF',
					),
					array(
						'title'   => esc_html__( 'Fast by default', 'techoven-aew' ),
						'eyebrow' => esc_html__( 'Performance', 'techoven-aew' ),
					),
					array(
						'title' => esc_html__( 'Secure', 'techoven-aew' ),
					),
					array(
						'title'       => esc_html__( 'Works with your stack', 'techoven-aew' ),
						'col_span'    => array( 'size' => 2 ),
						'card_bg'     => '#111827',
						'card_color'  => '#ffffff',
						'button_text' => esc_html__( 'See integrations', 'techoven-aew' ),
						'button_link' => array( 'url' => '#' ),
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

		$this->add_responsive_control(
			'anchor_offset',
			array(
				'label'       => esc_html__( 'Space Above A Linked Card', 'techoven-aew' ),
				'description' => esc_html__( 'Used when a link jumps to a Card ID. Set it a little taller than a sticky header, so the header does not cover the card.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 300 ) ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-anchor: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_grid',
			array(
				'label' => esc_html__( 'Grid & Design', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'design',
			array(
				'label'       => esc_html__( 'Card Design', 'techoven-aew' ),
				'description' => esc_html__( 'Designs other than Soft bring their own colours; fine-tune them per card or in Style → Cards · Box & Hover.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'soft',
				'options'     => array(
					'soft'     => esc_html__( 'Soft (light fill, hairline border)', 'techoven-aew' ),
					'outline'  => esc_html__( 'Outline', 'techoven-aew' ),
					'elevated' => esc_html__( 'Elevated (white, shadow)', 'techoven-aew' ),
					'dark'     => esc_html__( 'Dark', 'techoven-aew' ),
					'glass'    => esc_html__( 'Glass (for dark / image backgrounds)', 'techoven-aew' ),
					'gradient' => esc_html__( 'Accent gradient', 'techoven-aew' ),
					'minimal'  => esc_html__( 'Minimal (no box)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'pattern',
			array(
				'label'       => esc_html__( 'Layout Pattern', 'techoven-aew' ),
				'description' => esc_html__( 'A pattern sets every card\'s size (it overrides the spans set on each card). Phones always show one card per row.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'custom',
				'options'     => array(
					'custom'        => esc_html__( 'Custom (spans set on each card)', 'techoven-aew' ),
					'equal'         => esc_html__( 'Equal cards', 'techoven-aew' ),
					'feature-left'  => esc_html__( 'Big first card, left', 'techoven-aew' ),
					'feature-right' => esc_html__( 'Big card on the right', 'techoven-aew' ),
					'mosaic'        => esc_html__( 'Mosaic (big, wide and tall cards)', 'techoven-aew' ),
					'wide-rows'     => esc_html__( 'Alternating wide cards', 'techoven-aew' ),
					'tall'          => esc_html__( 'Tall cards rhythm', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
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
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-cols: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'row_height',
			array(
				'label'          => esc_html__( 'Row Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 80, 'max' => 500 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 220 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 200 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-row: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'dense',
			array(
				'label'        => esc_html__( 'Fill Gaps (dense packing)', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'selectors'    => array(
					'{{WRAPPER}} .toaew-bento' => 'grid-auto-flow: row dense;',
				),
			)
		);

		$this->add_control(
			'hover',
			array(
				'label'   => esc_html__( 'Hover Effect', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'spotlight',
				'options' => array(
					'none'      => esc_html__( 'None', 'techoven-aew' ),
					'lift'      => esc_html__( 'Lift', 'techoven-aew' ),
					'zoom'      => esc_html__( 'Image zoom', 'techoven-aew' ),
					'glow'      => esc_html__( 'Border glow', 'techoven-aew' ),
					'spotlight' => esc_html__( 'Cursor spotlight', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_content_layout',
			array(
				'label' => esc_html__( 'Card Content Layout', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'content_v_align',
			array(
				'label'       => esc_html__( 'Vertical Position', 'techoven-aew' ),
				'description' => esc_html__( 'Where the text sits in cards without an image above / below it. "Space between" pushes the button to the bottom.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => self::toaew_justify_options( false ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-justify: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_h_align',
			array(
				'label'                => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'options'              => self::toaew_align_options(),
				'selectors_dictionary' => self::toaew_align_dictionary(),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-bento' => '{{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'content_gap',
			array(
				'label'      => esc_html__( 'Space Between Items', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-bento__content' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_position',
			array(
				'label'     => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'bottom',
				'options'   => array(
					'top'    => esc_html__( 'Above the text', 'techoven-aew' ),
					'bottom' => esc_html__( 'Below the text', 'techoven-aew' ),
					'left'   => esc_html__( 'Left of the text', 'techoven-aew' ),
					'right'  => esc_html__( 'Right of the text', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'image_size',
			array(
				'label'       => esc_html__( 'Image Area Size', 'techoven-aew' ),
				'description' => esc_html__( 'Height when above / below, width when left / right.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%', 'px' ),
				'range'       => array(
					'%'  => array( 'min' => 20, 'max' => 80 ),
					'px' => array( 'min' => 60, 'max' => 600 ),
				),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-media: {{SIZE}}{{UNIT}}; --toaew-bento-media-grow: 0; --toaew-bento-content-grow: 1;',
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
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-fit: {{VALUE}};',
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
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-focus: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_pad',
			array(
				'label'      => esc_html__( 'Image Inset', 'techoven-aew' ),
				'description' => esc_html__( 'Space around the image inside the card (nice with Contain).', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-bento__card--content .toaew-bento__media' => 'margin: {{SIZE}}{{UNIT}}; border-radius: calc(var(--toaew-bento-radius) - {{SIZE}}{{UNIT}} / 2);',
				),
			)
		);

		$this->add_control(
			'badge_position',
			array(
				'label'     => esc_html__( 'Badge Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'inline',
				'options'   => array(
					'inline'       => esc_html__( 'Above the title', 'techoven-aew' ),
					'corner-right' => esc_html__( 'Top right corner', 'techoven-aew' ),
					'corner-left'  => esc_html__( 'Top left corner', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'button_style',
			array(
				'label'   => esc_html__( 'Button Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'filled',
				'options' => array(
					'filled'  => esc_html__( 'Filled', 'techoven-aew' ),
					'outline' => esc_html__( 'Outline', 'techoven-aew' ),
					'soft'    => esc_html__( 'Soft tint', 'techoven-aew' ),
					'link'    => esc_html__( 'Text link with arrow', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'button_full',
			array(
				'label'        => esc_html__( 'Full-Width Button', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'button_style!' => 'link' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Cards', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'card_bg_default', esc_html__( 'Background', 'techoven-aew' ), '--toaew-bento-bg', '{{WRAPPER}} .toaew-bento', '#f9fafb' );
		$this->toaew_color( 'card_color_default', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-bento-color', '{{WRAPPER}} .toaew-bento', '#111827', array( '{{WRAPPER}} .toaew-bento__title' => 'color: var(--toaew-bento-card-color, {{VALUE}});' ) );
		$this->toaew_color( 'accent', esc_html__( 'Accent (glow, icon, badge, button)', 'techoven-aew' ), '--toaew-bento-accent', '{{WRAPPER}} .toaew-bento', '#6366f1' );
		$this->toaew_color( 'border_color', esc_html__( 'Border Color', 'techoven-aew' ), '--toaew-bento-border', '{{WRAPPER}} .toaew-bento', 'rgba(17,24,39,0.08)' );

		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-bento' => '--toaew-bento-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-bento__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-bento__title' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-bento__text' );

		$this->add_control(
			'badge_heading',
			array(
				'label'     => esc_html__( 'Badge, Eyebrow & Button', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->toaew_color( 'badge_bg_default', esc_html__( 'Badge Background', 'techoven-aew' ), '--toaew-bento-badge-bg', '{{WRAPPER}} .toaew-bento' );
		$this->toaew_color( 'badge_color', esc_html__( 'Badge Text', 'techoven-aew' ), '--toaew-bento-badge-color', '{{WRAPPER}} .toaew-bento' );
		$this->toaew_color( 'eyebrow_color', esc_html__( 'Eyebrow', 'techoven-aew' ), '--toaew-bento-eyebrow', '{{WRAPPER}} .toaew-bento' );
		$this->toaew_color( 'btn_bg', esc_html__( 'Button Background', 'techoven-aew' ), '--toaew-bento-btn-bg', '{{WRAPPER}} .toaew-bento' );
		$this->toaew_color( 'btn_color', esc_html__( 'Button Text', 'techoven-aew' ), '--toaew-bento-btn-color', '{{WRAPPER}} .toaew-bento' );
		$this->toaew_typography( 'badge_typography', esc_html__( 'Badge Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-bento__badge' );
		$this->toaew_typography( 'eyebrow_typography', esc_html__( 'Eyebrow Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-bento__eyebrow' );
		$this->toaew_typography( 'btn_typography', esc_html__( 'Button Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-bento__btn' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card'    => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-bento__card', 'height' => true ),
				'img'     => array( 'type' => 'image', 'label' => esc_html__( 'Card Images', 'techoven-aew' ), 'selector' => '.toaew-bento__img', 'hover' => '.toaew-bento__card:hover .toaew-bento__img', 'size' => false ),
				'icon'    => array( 'type' => 'icon', 'label' => esc_html__( 'Card Icon', 'techoven-aew' ), 'selector' => '.toaew-bento__icon', 'hover' => '.toaew-bento__card:hover .toaew-bento__icon' ),
				'content' => array( 'type' => 'box', 'label' => esc_html__( 'Card Content', 'techoven-aew' ), 'selector' => '.toaew-bento__content' ),
				'badge'   => array( 'type' => 'text', 'label' => esc_html__( 'Badge', 'techoven-aew' ), 'selector' => '.toaew-bento__badge', 'typo' => false, 'box' => true ),
				'eyebrow' => array( 'type' => 'text', 'label' => esc_html__( 'Eyebrow', 'techoven-aew' ), 'selector' => '.toaew-bento__eyebrow', 'typo' => false ),
				'title'   => array( 'type' => 'text', 'label' => esc_html__( 'Card Title', 'techoven-aew' ), 'selector' => '.toaew-bento__title', 'typo' => false, 'align' => true, 'hover' => '.toaew-bento__card:hover .toaew-bento__title' ),
				'text'    => array( 'type' => 'text', 'label' => esc_html__( 'Card Text', 'techoven-aew' ), 'selector' => '.toaew-bento__text', 'typo' => false, 'align' => true ),
				'btn'     => array( 'type' => 'button', 'label' => esc_html__( 'Card Button', 'techoven-aew' ), 'selector' => '.toaew-bento__btn', 'typo' => false ),
			)
		);
	}

	/**
	 * Vertical position options (CSS justify-content values).
	 *
	 * @param bool $inherit Add "same as the grid".
	 * @return array<string, string>
	 */
	public static function toaew_justify_options( $inherit ) {
		$options = array(
			''              => $inherit ? esc_html__( 'Same as the grid', 'techoven-aew' ) : esc_html__( 'Default (bottom)', 'techoven-aew' ),
			'flex-start'    => esc_html__( 'Top', 'techoven-aew' ),
			'center'        => esc_html__( 'Center', 'techoven-aew' ),
			'flex-end'      => esc_html__( 'Bottom', 'techoven-aew' ),
			'space-between' => esc_html__( 'Space between (spread to top & bottom)', 'techoven-aew' ),
			'space-evenly'  => esc_html__( 'Space evenly', 'techoven-aew' ),
			'space-around'  => esc_html__( 'Space around', 'techoven-aew' ),
		);
		return $options;
	}

	/**
	 * Horizontal alignment options.
	 *
	 * @return array
	 */
	public static function toaew_align_options() {
		return array(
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
		);
	}

	/**
	 * Alignment → CSS custom properties (text-align + flex alignment).
	 *
	 * @return array<string, string>
	 */
	public static function toaew_align_dictionary() {
		return array(
			'left'   => '--toaew-bento-ta: left; --toaew-bento-ai: flex-start;',
			'center' => '--toaew-bento-ta: center; --toaew-bento-ai: center;',
			'right'  => '--toaew-bento-ta: right; --toaew-bento-ai: flex-end;',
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
		$hover     = toaew_css_choice( $settings['hover'] ?? 'spotlight', array( 'none', 'lift', 'zoom', 'glow', 'spotlight' ), 'spotlight' );
		$design    = toaew_css_choice( $settings['design'] ?? 'soft', array( 'soft', 'outline', 'elevated', 'dark', 'glass', 'gradient', 'minimal' ), 'soft' );
		$pattern   = toaew_css_choice( $settings['pattern'] ?? 'custom', array( 'custom', 'equal', 'feature-left', 'feature-right', 'mosaic', 'wide-rows', 'tall' ), 'custom' );
		$positions = array( 'top', 'bottom', 'left', 'right' );
		$img_pos   = toaew_css_choice( $settings['image_position'] ?? 'bottom', $positions, 'bottom' );
		$badge_pos = toaew_css_choice( $settings['badge_position'] ?? 'inline', array( 'inline', 'corner-right', 'corner-left' ), 'inline' );
		$btn_style = toaew_css_choice( $settings['button_style'] ?? 'filled', array( 'filled', 'outline', 'soft', 'link' ), 'filled' );
		$classes   = array(
			'toaew-bento',
			'toaew-bento--' . $hover,
			'toaew-bento--d-' . $design,
			'toaew-bento--p-' . $pattern,
			'toaew-bento--btn-' . $btn_style,
		);
		if ( 'yes' === ( $settings['button_full'] ?? '' ) && 'link' !== $btn_style ) {
			$classes[] = 'toaew-bento--btn-full';
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php
				$variant  = toaew_css_choice( $card['variant'] ?? 'content', array( 'content', 'image' ), 'content' );
				$title    = (string) ( $card['title'] ?? '' );
				$image    = $this->toaew_image_html( $card['image'] ?? array(), 'large', array( 'class' => 'toaew-bento__img', 'alt' => 'image' === $variant ? '' : ( $card['image']['alt'] ?? '' ) ) );
				$pos      = toaew_css_choice( $card['image_position'] ?? '', $positions, $img_pos );
				$style    = toaew_css_choice( $card['card_style'] ?? '', array( 'accent', 'dark', 'light', 'outline', 'tint' ), '' );
				$badge    = trim( (string) ( $card['badge'] ?? '' ) );
				$eyebrow  = trim( (string) ( $card['eyebrow'] ?? '' ) );
				$btn_text = trim( (string) ( $card['button_text'] ?? '' ) );
				$has_link = ! empty( $card['link']['url'] );
				$btn_url  = ! empty( $card['button_link']['url'] ) ? $card['button_link'] : ( $has_link ? $card['link'] : null );
				$item     = 'toaew-bento__card toaew-bento__card--' . $variant . ( '' !== $image ? ' has-image toaew-bento__card--media-' . $pos : '' ) . ( '' !== $style ? ' toaew-bento__card--s-' . $style : '' ) . ( $has_link ? ' is-linked' : '' ) . ' elementor-repeater-item-' . sanitize_html_class( $card['_id'] ?? (string) $index );
				$extra    = toaew_sanitize_class_list( (string) ( $card['card_class'] ?? '' ) );
				$item    .= '' !== $extra ? ' ' . $extra : '';
				$card_id  = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $card['card_id'] ?? '' ) );
				$link_key = 'card_link_' . $index;
				$btn_key  = 'card_btn_' . $index;

				if ( $has_link ) {
					$this->add_link_attributes( $link_key, $card['link'] );
					$this->add_render_attribute( $link_key, 'class', 'toaew-bento__cover' );
					$this->add_render_attribute( $link_key, 'aria-label', '' !== $title ? $title : ( '' !== $btn_text ? $btn_text : __( 'Open', 'techoven-aew' ) ) );
				}
				if ( '' !== $btn_text && $btn_url ) {
					$this->add_link_attributes( $btn_key, $btn_url );
					$this->add_render_attribute( $btn_key, 'class', 'toaew-bento__btn' );
					if ( $has_link && empty( $card['button_link']['url'] ) ) {
						// Same target as the card: keep one tab stop.
						$this->add_render_attribute( $btn_key, 'tabindex', '-1' );
					}
				}
				$badge_html = '' !== $badge ? '<span class="toaew-bento__badge toaew-bento__badge--' . esc_attr( $badge_pos ) . '">' . esc_html( $badge ) . '</span>' : '';
				?>
				<article class="<?php echo esc_attr( $item ); ?>"<?php echo '' !== $card_id ? ' id="' . esc_attr( $card_id ) . '"' : ''; ?>>
					<?php if ( $has_link ) : ?>
						<a <?php $this->print_render_attribute_string( $link_key ); ?>></a>
					<?php endif; ?>
					<?php
					if ( 'inline' !== $badge_pos ) {
						echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
					}
					?>
					<?php if ( '' !== $image ) : ?>
						<div class="toaew-bento__media"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
					<?php endif; ?>
					<div class="toaew-bento__content">
						<div class="toaew-bento__head">
							<?php if ( ! empty( $card['icon']['value'] ) ) : ?>
								<span class="toaew-bento__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $card['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
							<?php endif; ?>
							<?php
							if ( 'inline' === $badge_pos ) {
								echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
							}
							?>
							<?php if ( '' !== $eyebrow ) : ?>
								<span class="toaew-bento__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $title ) : ?>
								<<?php echo esc_attr( $tag ); ?> class="toaew-bento__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
							<?php endif; ?>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="toaew-bento__text"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
						</div>
						<?php if ( '' !== $btn_text ) : ?>
							<div class="toaew-bento__actions">
								<?php if ( $btn_url ) : ?>
									<a <?php $this->print_render_attribute_string( $btn_key ); ?>>
								<?php else : ?>
									<span class="toaew-bento__btn">
								<?php endif; ?>
									<span class="toaew-bento__btn-text"><?php echo esc_html( $btn_text ); ?></span>
									<?php if ( ! empty( $card['button_icon']['value'] ) ) : ?>
										<span class="toaew-bento__btn-icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $card['button_icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
									<?php elseif ( 'link' === $btn_style ) : ?>
										<svg class="toaew-bento__btn-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
									<?php endif; ?>
								<?php echo $btn_url ? '</a>' : '</span>'; ?>
							</div>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
