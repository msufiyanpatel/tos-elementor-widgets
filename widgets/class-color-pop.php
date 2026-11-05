<?php
/**
 * Widget: TOS Color Pop Sections
 *
 * A full-screen stage that shows one small shape in the next section's colour.
 * Scrolling, tapping or hovering makes the shape grow until its colour fills
 * the stage and the next section takes over.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Color Pop widget.
 */
class TOAEW_Widget_Color_Pop extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'color-pop';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-color-pop';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Color Pop Sections', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-circle-o';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'color', 'colour', 'pop', 'reveal', 'dot', 'shape', 'circle', 'scroll', 'section', 'transition', 'expand', 'techoven', 'tos' );
	}

	/**
	 * Shape choices.
	 *
	 * @return array<string, string>
	 */
	private function toaew_shape_options() {
		return array(
			'circle'   => esc_html__( 'Circle (dot)', 'techoven-aew' ),
			'square'   => esc_html__( 'Square', 'techoven-aew' ),
			'rounded'  => esc_html__( 'Rounded square', 'techoven-aew' ),
			'diamond'  => esc_html__( 'Diamond', 'techoven-aew' ),
			'triangle' => esc_html__( 'Triangle', 'techoven-aew' ),
			'hexagon'  => esc_html__( 'Hexagon', 'techoven-aew' ),
			'star'     => esc_html__( 'Star', 'techoven-aew' ),
			'heart'    => esc_html__( 'Heart', 'techoven-aew' ),
			'plus'     => esc_html__( 'Plus', 'techoven-aew' ),
		);
	}

	/**
	 * Outline of a polygon shape, as points in a 0–100 box with its centre at
	 * 50, 50. Circle and squares have dedicated CSS shapes and return nothing.
	 *
	 * @param string $shape Shape key.
	 * @return array<int, array{0: float, 1: float}>
	 */
	public static function toaew_shape_points( $shape ) {
		switch ( $shape ) {
			case 'diamond':
				return array( array( 50, 0 ), array( 100, 50 ), array( 50, 100 ), array( 0, 50 ) );
			case 'triangle':
				return array( array( 50, 2 ), array( 98, 88 ), array( 2, 88 ) );
			case 'hexagon':
				return array( array( 50, 0 ), array( 93.3, 25 ), array( 93.3, 75 ), array( 50, 100 ), array( 6.7, 75 ), array( 6.7, 25 ) );
			case 'plus':
				return array( array( 35, 0 ), array( 65, 0 ), array( 65, 35 ), array( 100, 35 ), array( 100, 65 ), array( 65, 65 ), array( 65, 100 ), array( 35, 100 ), array( 35, 65 ), array( 0, 65 ), array( 0, 35 ), array( 35, 35 ) );
			case 'star':
				$points = array();
				for ( $i = 0; $i < 10; $i++ ) {
					$radius   = 0 === $i % 2 ? 50 : 22;
					$angle    = deg2rad( -90 + 36 * $i );
					$points[] = array( round( 50 + $radius * cos( $angle ), 2 ), round( 52 + $radius * sin( $angle ), 2 ) );
				}
				return $points;
			case 'heart':
				$points = array();
				for ( $i = 0; $i < 36; $i++ ) {
					$t        = deg2rad( $i * 10 );
					$x        = 16 * pow( sin( $t ), 3 );
					$y        = 13 * cos( $t ) - 5 * cos( 2 * $t ) - 2 * cos( 3 * $t ) - cos( 4 * $t );
					$points[] = array( round( 50 + $x * 3.1, 2 ), round( 50 - ( $y + 2.5 ) * 3.1, 2 ) );
				}
				return $points;
		}
		return array();
	}

	/**
	 * CSS clip-path that draws a shape at its full box size.
	 *
	 * @param string $shape Shape key.
	 * @return string
	 */
	public static function toaew_shape_css( $shape ) {
		switch ( $shape ) {
			case 'circle':
				return 'circle(50%)';
			case 'square':
				return 'none';
			case 'rounded':
				return 'inset(0 round 28%)';
		}
		$pairs = array();
		foreach ( self::toaew_shape_points( $shape ) as $point ) {
			$pairs[] = $point[0] . '% ' . $point[1] . '%';
		}
		return 'polygon(' . implode( ',', $pairs ) . ')';
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_controls_panels();
		$this->toaew_controls_pop();
		$this->toaew_controls_nav();
		$this->toaew_controls_layout();
		$this->toaew_controls_style();
	}

	/**
	 * Content: the sections.
	 *
	 * @return void
	 */
	private function toaew_controls_panels() {
		$this->start_controls_section(
			'section_panels',
			array(
				'label' => esc_html__( 'Sections', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->start_controls_tabs( 'panel_tabs' );
		$repeater->start_controls_tab( 'panel_tab_content', array( 'label' => esc_html__( 'Content', 'techoven-aew' ) ) );

		$repeater->add_control(
			'content_type',
			array(
				'label'   => esc_html__( 'Content', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'content',
				'options' => array(
					'content'  => esc_html__( 'Text & image', 'techoven-aew' ),
					'template' => esc_html__( 'Elementor template', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'template_id',
			array(
				'label'       => esc_html__( 'Template', 'techoven-aew' ),
				'description' => esc_html__( 'Design the section freely as a saved template (Templates → Saved Templates).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $this->toaew_saved_template_options(),
				'condition'   => array( 'content_type' => 'template' ),
			)
		);

		$is_content = array( 'content_type' => 'content' );

		$repeater->add_control(
			'eyebrow',
			array(
				'label'     => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Section title', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
				'condition'   => $is_content,
			)
		);

		$repeater->add_responsive_control(
			'title_size',
			array(
				'label'      => esc_html__( 'Title Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 16, 'max' => 400 ),
					'vw' => array( 'min' => 2, 'max' => 30 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-title-size: {{SIZE}}{{UNIT}};',
				),
				'condition'  => $is_content,
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'     => esc_html__( 'Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::WYSIWYG,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'     => esc_html__( 'Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'dynamic'   => array( 'active' => true ),
				'condition' => $is_content,
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'dynamic'   => array( 'active' => true ),
				'separator' => 'before',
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
					'content_type' => 'content',
					'button_text!' => '',
				),
			)
		);

		$repeater->add_control(
			'button_icon',
			array(
				'label'       => esc_html__( 'Button Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'condition'   => array(
					'content_type' => 'content',
					'button_text!' => '',
				),
			)
		);

		$repeater->add_control(
			'button2_text',
			array(
				'label'     => esc_html__( 'Second Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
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
					'content_type'  => 'content',
					'button2_text!' => '',
				),
			)
		);

		$repeater->add_control(
			'panel_id',
			array(
				'label'       => esc_html__( 'Section ID', 'techoven-aew' ),
				'description' => esc_html__( 'Link to this section from anywhere, e.g. a header link to #pricing (works when scrolling drives the change). Letters, numbers, - and _ only.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array( 'active' => false ),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'panel_class',
			array(
				'label'       => esc_html__( 'Section CSS Classes', 'techoven-aew' ),
				'description' => esc_html__( 'Added to this section for your own CSS. Separate several with spaces.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array( 'active' => false ),
			)
		);

		$repeater->end_controls_tab();
		$repeater->start_controls_tab( 'panel_tab_look', array( 'label' => esc_html__( 'Color & Shape', 'techoven-aew' ) ) );

		$repeater->add_control(
			'bg',
			array(
				'label'       => esc_html__( 'Background Color', 'techoven-aew' ),
				'description' => esc_html__( 'Also the colour of the shape shown on the section before this one.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-bg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'fg',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-fg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'bg_image',
			array(
				'label'     => esc_html__( 'Background Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'dynamic'   => array( 'active' => true ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-cpop__panel{{CURRENT_ITEM}}' => 'background-image: url("{{URL}}");',
				),
			)
		);

		$repeater->add_control(
			'bg_fit',
			array(
				'label'     => esc_html__( 'Background Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''        => esc_html__( 'Cover (fill, crop)', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain (whole image)', 'techoven-aew' ),
					'auto'    => esc_html__( 'Original size', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-cpop__panel{{CURRENT_ITEM}}' => 'background-size: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'bg_focus',
			array(
				'label'     => esc_html__( 'Background Image Focus Point', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''              => esc_html__( 'Center', 'techoven-aew' ),
					'center top'    => esc_html__( 'Top', 'techoven-aew' ),
					'center bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left center'   => esc_html__( 'Left', 'techoven-aew' ),
					'right center'  => esc_html__( 'Right', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-cpop__panel{{CURRENT_ITEM}}' => 'background-position: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'overlay',
			array(
				'label'       => esc_html__( 'Overlay Color', 'techoven-aew' ),
				'description' => esc_html__( 'A see-through colour over the background image, so the text stays readable.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-overlay: {{VALUE}};',
				),
			)
		);

		$repeater->add_responsive_control(
			'v_align',
			array(
				'label'     => esc_html__( 'Content Vertical Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''              => esc_html__( 'Same as the widget', 'techoven-aew' ),
					'flex-start'    => esc_html__( 'Top', 'techoven-aew' ),
					'center'        => esc_html__( 'Center', 'techoven-aew' ),
					'flex-end'      => esc_html__( 'Bottom', 'techoven-aew' ),
					'space-between' => esc_html__( 'Space between (spread to top & bottom)', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-v: {{VALUE}};',
				),
				'separator' => 'before',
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

		$repeater->add_control(
			'image_position',
			array(
				'label'   => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''      => esc_html__( 'Same as the widget', 'techoven-aew' ),
					'top'   => esc_html__( 'Above the text', 'techoven-aew' ),
					'left'  => esc_html__( 'Left of the text', 'techoven-aew' ),
					'right' => esc_html__( 'Right of the text', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'shape',
			array(
				'label'       => esc_html__( 'Shape On This Section', 'techoven-aew' ),
				'description' => esc_html__( 'The shape that opens the next section.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array( '' => esc_html__( 'Same as the widget', 'techoven-aew' ) ) + $this->toaew_shape_options(),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'dot_place',
			array(
				'label'   => esc_html__( 'Shape Placement', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '',
				'options' => array(
					''       => esc_html__( 'Same as the widget', 'techoven-aew' ),
					'title'  => esc_html__( 'End of the title, like a full stop', 'techoven-aew' ),
					'manual' => esc_html__( 'Position set below', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_responsive_control(
			'dot_x',
			array(
				'label'      => esc_html__( 'Shape Position, Left', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-dot-x: {{SIZE}}%;',
				),
			)
		);

		$repeater->add_responsive_control(
			'dot_y',
			array(
				'label'      => esc_html__( 'Shape Position, Top', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-dot-y: {{SIZE}}%;',
				),
			)
		);

		$repeater->add_responsive_control(
			'dot_size',
			array(
				'label'      => esc_html__( 'Shape Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 400 ) ),
				'selectors'  => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-dot-size: {{SIZE}}px;',
				),
			)
		);

		$repeater->add_control(
			'dot_color',
			array(
				'label'       => esc_html__( 'Shape Color', 'techoven-aew' ),
				'description' => esc_html__( 'Empty = the next section\'s background. A different colour shows until the shape starts growing.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-cpop-dot-fill: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'dot_icon',
			array(
				'label'       => esc_html__( 'Icon In The Shape', 'techoven-aew' ),
				'description' => esc_html__( 'For larger shapes.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$repeater->add_control(
			'dot_text',
			array(
				'label'       => esc_html__( 'Text In The Shape', 'techoven-aew' ),
				'description' => esc_html__( 'For larger shapes, e.g. "Next".', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->end_controls_tab();
		$repeater->end_controls_tabs();

		$this->add_control(
			'panels',
			array(
				'label'       => esc_html__( 'Sections', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title || eyebrow || content_type }}',
				'default'     => array(
					array(
						'eyebrow'    => esc_html__( 'It all starts with a', 'techoven-aew' ),
						'title'      => esc_html__( 'dot', 'techoven-aew' ),
						'title_size' => array( 'unit' => 'vw', 'size' => 16 ),
						'text'       => '<p>' . esc_html__( 'That full stop is the next section, waiting to open. Scroll, or tap it.', 'techoven-aew' ) . '</p>',
						'bg'         => '#E4DCEB',
						'fg'         => '#1B1320',
					),
					array(
						'eyebrow' => esc_html__( 'Second section', 'techoven-aew' ),
						'title'   => esc_html__( 'The colour pops out and the section changes', 'techoven-aew' ),
						'text'    => '<p>' . esc_html__( 'Each line of the title slides in, then the rest of the content follows.', 'techoven-aew' ) . '</p>',
						'bg'      => '#4C2A77',
						'fg'      => '#EFE7F7',
					),
					array(
						'eyebrow' => esc_html__( 'Third section', 'techoven-aew' ),
						'title'   => esc_html__( 'Any shape, any colour', 'techoven-aew' ),
						'text'    => '<p>' . esc_html__( 'Choose a shape, colour and position for each section.', 'techoven-aew' ) . '</p>',
						'bg'      => '#FDE047',
						'fg'      => '#111827',
					),
				),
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
	 * Content: what makes the colour pop, and the shape.
	 *
	 * @return void
	 */
	private function toaew_controls_pop() {
		$this->start_controls_section(
			'section_pop',
			array(
				'label' => esc_html__( 'Color Pop', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'trigger',
			array(
				'label'   => esc_html__( 'Change Section On', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'scroll_tap',
				'options' => array(
					'scroll_tap' => esc_html__( 'Scroll, or tap the shape', 'techoven-aew' ),
					'scroll'     => esc_html__( 'Scroll only', 'techoven-aew' ),
					'tap'        => esc_html__( 'Tap / click the shape only', 'techoven-aew' ),
					'hover'      => esc_html__( 'Mouse over the shape (tap on phones)', 'techoven-aew' ),
				),
			)
		);

		$scrolls = array( 'trigger' => array( 'scroll_tap', 'scroll' ) );

		$this->add_control(
			'scroll_style',
			array(
				'label'     => esc_html__( 'Scroll Behaviour', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'scrub',
				'options'   => array(
					'scrub' => esc_html__( 'Colour grows with the scroll', 'techoven-aew' ),
					'pop'   => esc_html__( 'Colour pops by itself when reached', 'techoven-aew' ),
				),
				'condition' => $scrolls,
			)
		);

		$this->add_responsive_control(
			'step',
			array(
				'label'       => esc_html__( 'Scroll Length Per Section', 'techoven-aew' ),
				'description' => esc_html__( 'How far visitors scroll to go from one section to the next.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'vh' ),
				'range'       => array( 'vh' => array( 'min' => 30, 'max' => 300 ) ),
				'default'     => array( 'unit' => 'vh', 'size' => 140 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-step: {{SIZE}}vh;',
				),
				'condition'   => $scrolls,
			)
		);

		$this->add_control(
			'hold',
			array(
				'label'       => esc_html__( 'Pause Before The Colour Starts', 'techoven-aew' ),
				'description' => esc_html__( 'Share of the scroll length during which the section just stays, so it can be read.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 80 ) ),
				'default'     => array( 'unit' => '%', 'size' => 5 ),
				'condition'   => $scrolls,
			)
		);

		$this->add_control(
			'smooth',
			array(
				'label'       => esc_html__( 'Scroll Smoothing', 'techoven-aew' ),
				'description' => esc_html__( 'The colour glides after the scroll instead of following every wheel step. 0 = none.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'ms' ),
				'range'       => array( 'ms' => array( 'min' => 0, 'max' => 1000, 'step' => 50 ) ),
				'default'     => array( 'unit' => 'ms', 'size' => 300 ),
				'condition'   => array(
					'trigger'      => array( 'scroll_tap', 'scroll' ),
					'scroll_style' => 'scrub',
				),
			)
		);

		$this->add_responsive_control(
			'pin_top',
			array(
				'label'       => esc_html__( 'Space For A Sticky Header', 'techoven-aew' ),
				'description' => esc_html__( 'Your header\'s height. The section pins below the header, so the header stays on top with nothing hidden behind it.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 300 ) ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-top: {{SIZE}}px;',
				),
				'condition'   => $scrolls,
			)
		);

		$this->add_control(
			'hint_position',
			array(
				'label'     => esc_html__( 'Scroll Hint Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'bottom-right',
				'options'   => array(
					'bottom-right'  => esc_html__( 'Bottom right', 'techoven-aew' ),
					'bottom-center' => esc_html__( 'Bottom center', 'techoven-aew' ),
					'bottom-left'   => esc_html__( 'Bottom left', 'techoven-aew' ),
					'top-right'     => esc_html__( 'Top right', 'techoven-aew' ),
				),
				'condition' => array(
					'trigger' => array( 'scroll_tap', 'scroll' ),
					'hint!'   => '',
				),
			)
		);

		$this->add_control(
			'hint',
			array(
				'label'       => esc_html__( 'Scroll Hint', 'techoven-aew' ),
				'description' => esc_html__( 'Small text with an arrow, in the corner of the first section. Empty = none.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Keep scrolling', 'techoven-aew' ),
				'condition'   => $scrolls,
			)
		);

		$this->add_control(
			'duration',
			array(
				'label'       => esc_html__( 'Pop Duration (ms)', 'techoven-aew' ),
				'description' => esc_html__( 'Used when the colour plays by itself: tap, mouse over, or the pop scroll behaviour.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 200,
				'max'         => 4000,
				'step'        => 50,
				'default'     => 900,
			)
		);

		$this->add_control(
			'curve',
			array(
				'label'   => esc_html__( 'How The Colour Grows', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'natural',
				'options' => array(
					'natural' => esc_html__( 'Natural', 'techoven-aew' ),
					'even'    => esc_html__( 'Even speed', 'techoven-aew' ),
					'slow'    => esc_html__( 'Slow start, fast finish', 'techoven-aew' ),
					'fast'    => esc_html__( 'Fast start, slow finish', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'spin',
			array(
				'label'       => esc_html__( 'Rotate While Growing (degrees)', 'techoven-aew' ),
				'description' => esc_html__( 'Not for circle, square or rounded square.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => -720,
				'max'         => 720,
				'step'        => 15,
				'default'     => 0,
			)
		);

		$this->add_control(
			'reveal_start',
			array(
				'label'       => esc_html__( 'New Content Starts At', 'techoven-aew' ),
				'description' => esc_html__( 'How far the colour has grown before the new content starts to appear.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 90 ) ),
				'default'     => array( 'unit' => '%', 'size' => 42 ),
			)
		);

		$this->add_responsive_control(
			'end_hold',
			array(
				'label'       => esc_html__( 'Hold At The End', 'techoven-aew' ),
				'description' => esc_html__( 'Extra scrolling on the last section before the page moves on.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'vh' ),
				'range'       => array( 'vh' => array( 'min' => 0, 'max' => 200 ) ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-end: {{SIZE}}vh;',
				),
				'condition'   => $scrolls,
			)
		);

		$this->add_control(
			'tap_anywhere',
			array(
				'label'        => esc_html__( 'Tap Anywhere In The Section', 'techoven-aew' ),
				'description'  => esc_html__( 'A click or tap anywhere changes the section, not only on the shape. Links and buttons keep working.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'trigger!' => 'scroll' ),
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Loop', 'techoven-aew' ),
				'description'  => esc_html__( 'The last section also shows a shape, which goes back to the first section.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'trigger' => array( 'tap', 'hover' ) ),
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'       => esc_html__( 'Change By Itself After (seconds)', 'techoven-aew' ),
				'description' => esc_html__( '0 = off. It waits while the mouse is over the section or the section is off screen.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 60,
				'step'        => 0.5,
				'default'     => 0,
				'condition'   => array( 'trigger' => array( 'tap', 'hover' ) ),
			)
		);

		$this->add_control(
			'stack_mobile',
			array(
				'label'       => esc_html__( 'Plain Sections On Phones', 'techoven-aew' ),
				'description' => esc_html__( 'On phones the sections sit one below the other, with no effect. Useful for long content.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'shape',
			array(
				'label'     => esc_html__( 'Shape', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'circle',
				'options'   => $this->toaew_shape_options(),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'dot_place',
			array(
				'label'       => esc_html__( 'Shape Placement', 'techoven-aew' ),
				'description' => esc_html__( 'As a full stop: leave the full stop out of your title, the shape takes its place. In a template, add the CSS class toaew-cpop-dot to the element the shape should sit on.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'title',
				'options'     => array(
					'title'  => esc_html__( 'End of the title, like a full stop', 'techoven-aew' ),
					'manual' => esc_html__( 'Position set below', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'stop_size',
			array(
				'label'       => esc_html__( 'Full Stop Size', 'techoven-aew' ),
				'description' => esc_html__( 'Relative to the title text.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'em' ),
				'range'       => array( 'em' => array( 'min' => 0.08, 'max' => 1, 'step' => 0.01 ) ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-stop: {{SIZE}}em;',
				),
			)
		);

		$this->add_responsive_control(
			'dot_size_all',
			array(
				'label'          => esc_html__( 'Shape Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 12, 'max' => 400 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 64 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 52 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-dot-size: {{SIZE}}px;',
				),
			)
		);

		$this->add_responsive_control(
			'dot_x_all',
			array(
				'label'      => esc_html__( 'Shape Position, Left', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-dot-x: {{SIZE}}%;',
				),
			)
		);

		$this->add_responsive_control(
			'dot_y_all',
			array(
				'label'      => esc_html__( 'Shape Position, Top', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'default'    => array( 'unit' => '%', 'size' => 82 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-dot-y: {{SIZE}}%;',
				),
			)
		);

		$this->add_control(
			'hover_grow',
			array(
				'label'       => esc_html__( 'Shape Grows On Mouse Over', 'techoven-aew' ),
				'description' => esc_html__( 'A small preview growth that invites a click.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 100 ) ),
				'default'     => array( 'unit' => '%', 'size' => 15 ),
				'condition'   => array( 'trigger' => array( 'scroll_tap', 'tap' ) ),
			)
		);

		$this->add_control(
			'pulse',
			array(
				'label'        => esc_html__( 'Pulse Around The Shape', 'techoven-aew' ),
				'description'  => esc_html__( 'Not used on a shape placed as a full stop.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'content_anim',
			array(
				'label'     => esc_html__( 'New Content Appears', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'lines',
				'options'   => array(
					'lines'   => esc_html__( 'Title slides in line by line', 'techoven-aew' ),
					'fade-up' => esc_html__( 'Fade in, moving up', 'techoven-aew' ),
					'fade'    => esc_html__( 'Fade in', 'techoven-aew' ),
					'none'    => esc_html__( 'Revealed by the colour', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'fade_out',
			array(
				'label'        => esc_html__( 'Old Content Fades Out', 'techoven-aew' ),
				'description'  => esc_html__( 'The current section\'s content fades away while the colour grows over it.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'editor_panel',
			array(
				'label'       => esc_html__( 'Show In Editor', 'techoven-aew' ),
				'description' => esc_html__( 'Section number to keep on screen while you edit it (0 = normal behaviour). Editor only.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 30,
				'default'     => 0,
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content: progress indicator.
	 *
	 * @return void
	 */
	private function toaew_controls_nav() {
		$this->start_controls_section(
			'section_nav',
			array(
				'label' => esc_html__( 'Progress Indicator', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'nav',
			array(
				'label'   => esc_html__( 'Show', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => array(
					'none'    => esc_html__( 'Nothing', 'techoven-aew' ),
					'dots'    => esc_html__( 'Dots', 'techoven-aew' ),
					'numbers' => esc_html__( 'Numbers (01, 02, 03)', 'techoven-aew' ),
				),
			)
		);

		$has_nav = array( 'nav!' => 'none' );

		$this->add_control(
			'nav_position',
			array(
				'label'     => esc_html__( 'Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => array(
					'right'  => esc_html__( 'Right', 'techoven-aew' ),
					'left'   => esc_html__( 'Left', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
				),
				'condition' => $has_nav,
			)
		);

		$this->add_control(
			'nav_click',
			array(
				'label'        => esc_html__( 'Click To Go To A Section', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => $has_nav,
			)
		);

		$this->add_responsive_control(
			'nav_gap',
			array(
				'label'      => esc_html__( 'Space Between', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop__nav' => 'gap: {{SIZE}}{{UNIT}};',
				),
				'condition'  => $has_nav,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Alignment choices.
	 *
	 * @return array
	 */
	private static function toaew_align_options() {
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
	 * Alignment → CSS custom properties.
	 *
	 * @return array<string, string>
	 */
	private static function toaew_align_dictionary() {
		return array(
			'left'   => '--toaew-cpop-ta: left; --toaew-cpop-ai: flex-start;',
			'center' => '--toaew-cpop-ta: center; --toaew-cpop-ai: center;',
			'right'  => '--toaew-cpop-ta: right; --toaew-cpop-ai: flex-end;',
		);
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

		$this->add_responsive_control(
			'height',
			array(
				'label'      => esc_html__( 'Section Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'vh', 'px' ),
				'range'      => array(
					'vh' => array( 'min' => 30, 'max' => 100 ),
					'px' => array( 'min' => 240, 'max' => 1400 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 100 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_v',
			array(
				'label'     => esc_html__( 'Content Vertical Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'space-between',
				'options'   => array(
					'flex-start'    => esc_html__( 'Top', 'techoven-aew' ),
					'center'        => esc_html__( 'Center', 'techoven-aew' ),
					'flex-end'      => esc_html__( 'Bottom', 'techoven-aew' ),
					'space-between' => esc_html__( 'Space between (spread to top & bottom)', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-v: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_h',
			array(
				'label'                => esc_html__( 'Content Alignment', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'default'              => 'left',
				'options'              => self::toaew_align_options(),
				'selectors_dictionary' => self::toaew_align_dictionary(),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-cpop' => '{{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'content_width',
			array(
				'label'      => esc_html__( 'Content Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 200, 'max' => 1600 ),
					'%'  => array( 'min' => 20, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'panel_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop__panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_position',
			array(
				'label'     => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'top',
				'options'   => array(
					'top'   => esc_html__( 'Above the text', 'techoven-aew' ),
					'left'  => esc_html__( 'Left of the text', 'techoven-aew' ),
					'right' => esc_html__( 'Right of the text', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Image Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 40, 'max' => 900 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-img-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'button_style',
			array(
				'label'     => esc_html__( 'Button Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'filled',
				'options'   => array(
					'filled'  => esc_html__( 'Filled', 'techoven-aew' ),
					'outline' => esc_html__( 'Outline', 'techoven-aew' ),
					'link'    => esc_html__( 'Text link', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab.
	 *
	 * @return void
	 */
	private function toaew_controls_style() {
		$this->start_controls_section(
			'section_style_shape',
			array(
				'label' => esc_html__( 'Shape', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'dot_color_all', esc_html__( 'Shape Color', 'techoven-aew' ), '--toaew-cpop-dot-fill', '{{WRAPPER}} .toaew-cpop' );
		$this->toaew_color( 'dot_ink', esc_html__( 'Icon & Text In The Shape', 'techoven-aew' ), '--toaew-cpop-dot-ink', '{{WRAPPER}} .toaew-cpop' );
		$this->toaew_color( 'pulse_color', esc_html__( 'Pulse Color', 'techoven-aew' ), '--toaew-cpop-pulse', '{{WRAPPER}} .toaew-cpop' );

		$this->add_control(
			'pulse_speed',
			array(
				'label'      => esc_html__( 'Pulse Speed', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 's' ),
				'range'      => array( 's' => array( 'min' => 0.5, 'max' => 6, 'step' => 0.1 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-cpop' => '--toaew-cpop-pulse-s: {{SIZE}}s;',
				),
			)
		);

		$this->toaew_typography( 'dot_typography', esc_html__( 'Text In The Shape Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-cpop__dot-in' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'eyebrow_typography', esc_html__( 'Eyebrow Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-cpop__eyebrow' );
		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-cpop__title' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-cpop__text' );
		$this->toaew_typography( 'button_typography', esc_html__( 'Button Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-cpop__btn' );

		$this->end_controls_section();

		$this->toaew_kit(
			array(
				'eyebrow' => array( 'type' => 'text', 'label' => esc_html__( 'Eyebrow', 'techoven-aew' ), 'selector' => '.toaew-cpop__eyebrow', 'typo' => false ),
				'title'   => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-cpop__title', 'typo' => false ),
				'text'    => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-cpop__text', 'typo' => false ),
				'img'     => array( 'type' => 'image', 'label' => esc_html__( 'Image', 'techoven-aew' ), 'selector' => '.toaew-cpop__img', 'size' => false ),
				'btn'     => array( 'type' => 'button', 'label' => esc_html__( 'Button', 'techoven-aew' ), 'selector' => '.toaew-cpop__btn:not(.toaew-cpop__btn--second)', 'typo' => false ),
				'btn2'    => array( 'type' => 'button', 'label' => esc_html__( 'Second Button', 'techoven-aew' ), 'selector' => '.toaew-cpop__btn--second', 'typo' => false ),
				'stage'   => array( 'type' => 'box', 'label' => esc_html__( 'Whole Section', 'techoven-aew' ), 'selector' => '.toaew-cpop__stage' ),
				'panel'   => array( 'type' => 'box', 'label' => esc_html__( 'Content Area', 'techoven-aew' ), 'selector' => '.toaew-cpop__inner' ),
				'hint'    => array( 'type' => 'text', 'label' => esc_html__( 'Scroll Hint', 'techoven-aew' ), 'selector' => '.toaew-cpop__hint' ),
				'nav'     => array( 'type' => 'text', 'label' => esc_html__( 'Progress Indicator', 'techoven-aew' ), 'selector' => '.toaew-cpop__nav-item', 'active' => '.toaew-cpop__nav-item.is-current' ),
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
		$panels   = ! empty( $settings['panels'] ) && is_array( $settings['panels'] ) ? array_values( $settings['panels'] ) : array();
		$count    = count( $panels );

		if ( ! $count ) {
			return;
		}

		$shapes  = array_keys( $this->toaew_shape_options() );
		$tag     = toaew_heading_tag( $settings['title_tag'] ?? 'h2', 'h2' );
		$trigger = toaew_css_choice( $settings['trigger'] ?? 'scroll_tap', array( 'scroll_tap', 'scroll', 'tap', 'hover' ), 'scroll_tap' );
		$style   = toaew_css_choice( $settings['scroll_style'] ?? 'scrub', array( 'scrub', 'pop' ), 'scrub' );
		$anim    = toaew_css_choice( $settings['content_anim'] ?? 'lines', array( 'lines', 'fade-up', 'fade', 'none' ), 'lines' );
		$img_pos = toaew_css_choice( $settings['image_position'] ?? 'top', array( 'top', 'left', 'right' ), 'top' );
		$shape   = toaew_css_choice( $settings['shape'] ?? 'circle', $shapes, 'circle' );
		$scrolls = in_array( $trigger, array( 'scroll_tap', 'scroll' ), true );
		$loop    = ! $scrolls && 'yes' === ( $settings['loop'] ?? '' ) && $count > 1;
		$classes = array(
			'toaew-cpop',
			$scrolls ? 'toaew-cpop--scroll' : 'toaew-cpop--tap',
			'toaew-cpop--btn-' . toaew_css_choice( $settings['button_style'] ?? 'filled', array( 'filled', 'outline', 'link' ), 'filled' ),
			'toaew-cpop--hint-' . toaew_css_choice( $settings['hint_position'] ?? 'bottom-right', array( 'bottom-right', 'bottom-center', 'bottom-left', 'top-right' ), 'bottom-right' ),
		);
		if ( 'yes' === ( $settings['pulse'] ?? '' ) ) {
			$classes[] = 'toaew-cpop--pulse';
		}
		$data = array(
			'trigger'  => $trigger,
			'style'    => $style,
			'hold'     => max( 0, min( 80, (float) $this->toaew_size( $settings['hold'] ?? null, 5 ) ) ) / 100,
			'duration' => (int) max( 200, min( 4000, (float) ( $settings['duration'] ?? 900 ) ) ),
			'anywhere' => 'scroll' !== $trigger && 'yes' === ( $settings['tap_anywhere'] ?? '' ),
			'loop'     => $loop,
			'anim'     => $anim,
			'fade'     => 'yes' === ( $settings['fade_out'] ?? 'yes' ),
			'smooth'   => (int) max( 0, min( 1000, (float) $this->toaew_size( $settings['smooth'] ?? null, 300 ) ) ),
			'editor'   => (int) ( $settings['editor_panel'] ?? 0 ),
			'curve'    => array( 'natural' => 1.3, 'even' => 1, 'slow' => 2.2, 'fast' => 0.6 )[ toaew_css_choice( $settings['curve'] ?? 'natural', array( 'natural', 'even', 'slow', 'fast' ), 'natural' ) ],
			'spin'     => (float) max( -720, min( 720, (float) ( $settings['spin'] ?? 0 ) ) ),
			'reveal'   => max( 0, min( 90, (float) $this->toaew_size( $settings['reveal_start'] ?? null, 42 ) ) ) / 100,
			'grow'     => in_array( $trigger, array( 'scroll_tap', 'tap' ), true ) ? max( 0, min( 100, (float) $this->toaew_size( $settings['hover_grow'] ?? null, 15 ) ) ) / 100 : 0,
			'autoplay' => $scrolls ? 0 : (float) max( 0, min( 60, (float) ( $settings['autoplay'] ?? 0 ) ) ),
			'stack'    => 'yes' === ( $settings['stack_mobile'] ?? '' ),
		);
		$dots  = $loop ? $count : $count - 1;
		$place = toaew_css_choice( $settings['dot_place'] ?? 'title', array( 'title', 'manual' ), 'title' );
		$hint  = $scrolls ? trim( (string) ( $settings['hint'] ?? '' ) ) : '';
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="--toaew-cpop-count:<?php echo (int) $count; ?>" data-settings="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
			<?php foreach ( $panels as $index => $panel ) : ?>
				<?php $panel_id = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $panel['panel_id'] ?? '' ) ); ?>
				<?php if ( '' !== $panel_id ) : ?>
					<span class="toaew-cpop__anchor" id="<?php echo esc_attr( $panel_id ); ?>" style="--toaew-cpop-i:<?php echo (int) $index; ?>"></span>
				<?php endif; ?>
			<?php endforeach; ?>
			<div class="toaew-cpop__stage">
				<?php foreach ( $panels as $index => $panel ) : ?>
					<?php
					$item  = 'elementor-repeater-item-' . sanitize_html_class( $panel['_id'] ?? (string) $index );
					$extra = toaew_sanitize_class_list( (string) ( $panel['panel_class'] ?? '' ) );
					?>
					<div class="<?php echo esc_attr( trim( 'toaew-cpop__panel toaew-cpop__panel--img-' . toaew_css_choice( $panel['image_position'] ?? '', array( 'top', 'left', 'right' ), $img_pos ) . ' ' . $item . ' ' . $extra ) ); ?>">
						<div class="toaew-cpop__inner">
							<?php $this->toaew_panel_content( $panel, $tag, $index, $index < $dots && 'title' === toaew_css_choice( $panel['dot_place'] ?? '', array( 'title', 'manual' ), $place ) ); ?>
						</div>
						<?php if ( 0 === $index && '' !== $hint ) : ?>
							<span class="toaew-cpop__hint"><?php echo esc_html( $hint ); ?><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 5v14M6 13l6 6 6-6"/></svg></span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
				<?php if ( $dots > 0 ) : ?>
					<div class="toaew-cpop__dots">
						<?php
						for ( $i = 0; $i < $dots; $i++ ) {
							$this->toaew_dot( $panels, $i, $shape, $shapes, 'scroll' !== $trigger, 'title' === toaew_css_choice( $panels[ $i ]['dot_place'] ?? '', array( 'title', 'manual' ), $place ) );
						}
						?>
					</div>
				<?php endif; ?>
				<?php $this->toaew_nav( $panels, $settings ); ?>
			</div>
			<?php if ( $scrolls ) : ?>
				<div class="toaew-cpop__end" aria-hidden="true"></div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Print one section's content.
	 *
	 * @param array  $panel Section settings.
	 * @param string $tag   Title tag.
	 * @param int    $index Section index.
	 * @param bool   $stop  Print the placeholder for the shape after the title.
	 * @return void
	 */
	private function toaew_panel_content( array $panel, $tag, $index, $stop ) {
		if ( 'template' === ( $panel['content_type'] ?? 'content' ) ) {
			$this->toaew_print_saved_template( $panel['template_id'] ?? 0 );
			return;
		}

		$image    = $this->toaew_image_html( $panel['image'] ?? array(), 'large', array( 'class' => 'toaew-cpop__img' ) );
		$eyebrow  = trim( (string) ( $panel['eyebrow'] ?? '' ) );
		$title    = (string) ( $panel['title'] ?? '' );
		$btn_text = trim( (string) ( $panel['button_text'] ?? '' ) );
		$btn_key  = 'panel_btn_' . $index;
		$btn2_txt = trim( (string) ( $panel['button2_text'] ?? '' ) );

		if ( '' !== $image ) {
			echo '<div class="toaew-cpop__media">' . $image . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html().
		}
		?>
		<div class="toaew-cpop__body">
			<?php if ( '' !== $eyebrow ) : ?>
				<span class="toaew-cpop__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>
			<?php if ( '' !== $title ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="toaew-cpop__title"><?php echo esc_html( $title ); ?><?php echo $stop ? '<span class="toaew-cpop__stop" aria-hidden="true"></span>' : ''; ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>
			<?php if ( ! empty( $panel['text'] ) ) : ?>
				<div class="toaew-cpop__text"><?php echo wp_kses_post( wpautop( (string) $panel['text'] ) ); ?></div>
			<?php endif; ?>
			<?php if ( '' !== $btn_text || '' !== $btn2_txt ) : ?>
				<div class="toaew-cpop__actions">
					<?php
					if ( '' !== $btn_text ) {
						$this->toaew_button( $btn_key, $btn_text, $panel['button_link'] ?? array(), $panel['button_icon'] ?? array(), '' );
					}
					if ( '' !== $btn2_txt ) {
						$this->toaew_button( $btn_key . '_2', $btn2_txt, $panel['button2_link'] ?? array(), array(), ' toaew-cpop__btn--second' );
					}
					?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Print a section button: a link when it has a URL.
	 *
	 * @param string $key   Render attribute key.
	 * @param string $text  Label.
	 * @param mixed  $link  URL control value.
	 * @param mixed  $icon  Icon control value.
	 * @param string $extra Extra classes (with a leading space).
	 * @return void
	 */
	private function toaew_button( $key, $text, $link, $icon, $extra ) {
		$has_url = is_array( $link ) && ! empty( $link['url'] );
		$tag     = $has_url ? 'a' : 'span';

		if ( $has_url ) {
			$this->add_link_attributes( $key, $link );
		}
		$this->add_render_attribute( $key, 'class', 'toaew-cpop__btn' . $extra );
		?>
		<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( $key ); ?>>
			<span><?php echo esc_html( $text ); ?></span>
			<?php if ( is_array( $icon ) && ! empty( $icon['value'] ) ) : ?>
				<span class="toaew-cpop__btn-icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) ); ?></span>
			<?php endif; ?>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}

	/**
	 * Print the progress indicator.
	 *
	 * @param array $panels   All sections.
	 * @param array $settings Widget settings.
	 * @return void
	 */
	private function toaew_nav( array $panels, array $settings ) {
		$type = toaew_css_choice( $settings['nav'] ?? 'none', array( 'none', 'dots', 'numbers' ), 'none' );

		if ( 'none' === $type || count( $panels ) < 2 ) {
			return;
		}

		$position  = toaew_css_choice( $settings['nav_position'] ?? 'right', array( 'right', 'left', 'bottom' ), 'right' );
		$clickable = 'yes' === ( $settings['nav_click'] ?? 'yes' );
		?>
		<div class="<?php echo esc_attr( 'toaew-cpop__nav toaew-cpop__nav--' . $type . ' toaew-cpop__nav--' . $position ); ?>"<?php echo $clickable ? '' : ' aria-hidden="true"'; ?>>
			<?php foreach ( $panels as $index => $panel ) : ?>
				<?php
				$number = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT );
				$name   = trim( (string) ( $panel['title'] ?? '' ) );
				$label  = 'numbers' === $type ? $number : '';
				?>
				<?php if ( $clickable ) : ?>
					<?php /* translators: %s: section title or number. */ ?>
					<button type="button" class="toaew-cpop__nav-item" data-index="<?php echo (int) $index; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to section: %s', 'techoven-aew' ), '' !== $name ? $name : $number ) ); ?>"><?php echo esc_html( $label ); ?></button>
				<?php else : ?>
					<span class="toaew-cpop__nav-item" data-index="<?php echo (int) $index; ?>"><?php echo esc_html( $label ); ?></span>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Print the shape that leads from one section to the next.
	 *
	 * @param array    $panels    All sections.
	 * @param int      $i         Index of the section showing this shape.
	 * @param string   $default   Widget-level shape.
	 * @param string[] $shapes    Allowed shapes.
	 * @param bool     $clickable Whether the shape is a button.
	 * @param bool     $anchored  Placed on the title's full stop or a marked element.
	 * @return void
	 */
	private function toaew_dot( array $panels, $i, $default, array $shapes, $clickable, $anchored ) {
		$panel  = $panels[ $i ];
		$next   = $panels[ ( $i + 1 ) % count( $panels ) ];
		$shape  = toaew_css_choice( $panel['shape'] ?? '', $shapes, $default );
		$item   = 'elementor-repeater-item-' . sanitize_html_class( $panel['_id'] ?? (string) $i );
		$points = self::toaew_shape_points( $shape );
		$attrs  = 'class="' . esc_attr( 'toaew-cpop__dot ' . $item ) . '"'
			. ( $anchored ? ' data-anchored="1"' : '' )
			. ' data-shape="' . esc_attr( $shape ) . '"'
			. ' style="--toaew-cpop-shape:' . esc_attr( self::toaew_shape_css( $shape ) ) . '"';
		if ( $points ) {
			$attrs .= ' data-points="' . esc_attr( wp_json_encode( $points ) ) . '"';
		}

		$name = trim( (string) ( $next['title'] ?? '' ) );
		/* translators: %s: title of the next section. */
		$label = '' !== $name ? sprintf( __( 'Next section: %s', 'techoven-aew' ), $name ) : __( 'Next section', 'techoven-aew' );
		$tag   = $clickable ? 'button' : 'span';
		$text  = trim( (string) ( $panel['dot_text'] ?? '' ) );
		$icon  = $panel['dot_icon'] ?? array();
		$attrs .= $clickable ? ' type="button" aria-label="' . esc_attr( $label ) . '"' : ' aria-hidden="true"';

		echo '<' . esc_attr( $tag ) . ' ' . $attrs . '><span class="toaew-cpop__dot-fill"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
		if ( '' !== $text || ! empty( $icon['value'] ) ) {
			echo '<span class="toaew-cpop__dot-in">';
			if ( ! empty( $icon['value'] ) ) {
				\Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );
			}
			if ( '' !== $text ) {
				echo '<span>' . esc_html( $text ) . '</span>';
			}
			echo '</span>';
		}
		echo '</' . esc_attr( $tag ) . '>';
	}
}
