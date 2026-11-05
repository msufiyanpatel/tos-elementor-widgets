<?php
/**
 * Widget: TOS Hover Color Section
 *
 * A section with a row of buttons: hovering (or tapping, or tabbing to) a
 * button changes the background and text colour of the section, of a parent
 * container, or of the whole page.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hover Color Section widget.
 */
class TOAEW_Widget_Hover_Color_Section extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'hover-color-section';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-hover-color-section';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Hover Color Section', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-button';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'hover', 'button', 'color', 'colour', 'background', 'theme', 'section', 'change', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'   => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Hover a button', 'techoven-aew' ),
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

		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::WYSIWYG,
				'default' => '<p>' . esc_html__( 'The background and the text take the colours of the button under your mouse.', 'techoven-aew' ) . '</p>',
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'image',
			array(
				'label'       => esc_html__( 'Image', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Shown beside the text; a button can swap it for its own image.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_buttons',
			array(
				'label' => esc_html__( 'Buttons', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Button', 'techoven-aew' ),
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
			'icon',
			array(
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$repeater->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Section Background On Hover', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-hcs-item-bg: {{VALUE}};',
				),
				'separator' => 'before',
			)
		);

		$repeater->add_control(
			'fg',
			array(
				'label'     => esc_html__( 'Section Text On Hover', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-hcs-item-fg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'bg_image',
			array(
				'label'       => esc_html__( 'Background Image On Hover', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Only when the colours apply to this widget.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'selectors'   => array(
					'{{WRAPPER}} .toaew-hcs__layer{{CURRENT_ITEM}}' => 'background-image: url("{{URL}}");',
				),
			)
		);

		$repeater->add_control(
			'hover_title',
			array(
				'label'       => esc_html__( 'Title On Hover', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Replaces the section title while this button is active.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'hover_text',
			array(
				'label'       => esc_html__( 'Text On Hover', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Replaces the section text while this button is active.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'hover_image',
			array(
				'label'       => esc_html__( 'Image On Hover', 'techoven-aew' ),
				'description' => esc_html__( 'Optional. Shown beside the text while this button is active.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'button_id',
			array(
				'label'       => esc_html__( 'Button ID', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array( 'active' => false ),
				'separator'   => 'before',
			)
		);

		$repeater->add_control(
			'button_class',
			array(
				'label' => esc_html__( 'Button CSS Classes', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
				'ai'    => array( 'active' => false ),
			)
		);

		$this->add_control(
			'buttons',
			array(
				'label'       => esc_html__( 'Buttons', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ label }}',
				'default'     => array(
					array(
						'label' => esc_html__( 'Coral', 'techoven-aew' ),
						'bg'    => '#F43F5E',
						'fg'    => '#ffffff',
					),
					array(
						'label' => esc_html__( 'Sun', 'techoven-aew' ),
						'bg'    => '#FDE047',
						'fg'    => '#111827',
					),
					array(
						'label' => esc_html__( 'Ocean', 'techoven-aew' ),
						'bg'    => '#0EA5E9',
						'fg'    => '#04121F',
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_behaviour',
			array(
				'label' => esc_html__( 'Color Change', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'trigger',
			array(
				'label'   => esc_html__( 'Colours Change On', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'hover',
				'options' => array(
					'hover' => esc_html__( 'Mouse over (tap on phones)', 'techoven-aew' ),
					'click' => esc_html__( 'Click / tap', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'start_button',
			array(
				'label'       => esc_html__( 'Start With Button Number', 'techoven-aew' ),
				'description' => esc_html__( '0 = start with the default colours. Otherwise this button\'s colours show first, and the section goes back to them.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 30,
				'default'     => 0,
			)
		);

		$this->add_control(
			'target',
			array(
				'label'       => esc_html__( 'Colours Apply To', 'techoven-aew' ),
				'description' => esc_html__( 'A parent container or the page also changes Elementor headings, text and icons inside it. Other widgets keep colours they set themselves.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'self',
				'options'     => array(
					'self'   => esc_html__( 'This widget', 'techoven-aew' ),
					'parent' => esc_html__( 'The container it sits in', 'techoven-aew' ),
					'top'    => esc_html__( 'The outermost section / container', 'techoven-aew' ),
					'page'   => esc_html__( 'The whole page', 'techoven-aew' ),
					'custom' => esc_html__( 'Any element (CSS selector)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'target_selector',
			array(
				'label'       => esc_html__( 'CSS Selector', 'techoven-aew' ),
				'description' => esc_html__( 'For example #my-section or .my-box. Several elements can match.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'ai'          => array( 'active' => false ),
				'condition'   => array( 'target' => 'custom' ),
			)
		);

		$this->add_control(
			'effect',
			array(
				'label'     => esc_html__( 'Transition', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'fade',
				'options'   => array(
					'fade'           => esc_html__( 'Fade', 'techoven-aew' ),
					'circle'         => esc_html__( 'Colour grows out of the button', 'techoven-aew' ),
					'circle-pointer' => esc_html__( 'Colour grows from the mouse', 'techoven-aew' ),
					'circle-center'  => esc_html__( 'Colour grows from the center', 'techoven-aew' ),
					'wipe'           => esc_html__( 'Wipe up', 'techoven-aew' ),
					'wipe-down'      => esc_html__( 'Wipe down', 'techoven-aew' ),
					'wipe-left'      => esc_html__( 'Wipe to the left', 'techoven-aew' ),
					'wipe-right'     => esc_html__( 'Wipe to the right', 'techoven-aew' ),
				),
				'condition' => array( 'target' => 'self' ),
			)
		);

		$this->add_control(
			'duration',
			array(
				'label'      => esc_html__( 'Duration', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'ms' ),
				'range'      => array( 'ms' => array( 'min' => 100, 'max' => 2000, 'step' => 50 ) ),
				'default'    => array( 'unit' => 'ms', 'size' => 500 ),
			)
		);

		$this->add_control(
			'easing',
			array(
				'label'     => esc_html__( 'Easing', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''                                 => esc_html__( 'Default', 'techoven-aew' ),
					'linear'                           => esc_html__( 'Even speed', 'techoven-aew' ),
					'ease-in'                          => esc_html__( 'Slow start', 'techoven-aew' ),
					'ease-out'                         => esc_html__( 'Slow finish', 'techoven-aew' ),
					'cubic-bezier(0.22, 1, 0.36, 1)'   => esc_html__( 'Fast start, long glide', 'techoven-aew' ),
					'cubic-bezier(0.34, 1.56, 0.64, 1)' => esc_html__( 'Slight bounce', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-hcs' => '--toaew-hcs-ease: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'enter_delay',
			array(
				'label'       => esc_html__( 'Wait Before Changing (ms)', 'techoven-aew' ),
				'description' => esc_html__( 'Stops the colours flashing when the mouse only passes over a button.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 1500,
				'step'        => 50,
				'default'     => 0,
				'condition'   => array( 'trigger' => 'hover' ),
			)
		);

		$this->add_control(
			'leave_delay',
			array(
				'label'       => esc_html__( 'Wait Before Going Back (ms)', 'techoven-aew' ),
				'description' => esc_html__( 'Keeps the colours steady while the mouse moves from one button to the next.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 3000,
				'step'        => 50,
				'default'     => 150,
				'condition'   => array( 'trigger' => 'hover' ),
			)
		);

		$this->add_control(
			'tap_preview',
			array(
				'label'        => esc_html__( 'Phones: First Tap Shows The Colours', 'techoven-aew' ),
				'description'  => esc_html__( 'On a button with a link, the first tap changes the colours and the second tap opens the link.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'on_leave',
			array(
				'label'     => esc_html__( 'When The Mouse Leaves', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'button',
				'options'   => array(
					'button'  => esc_html__( 'Go back when it leaves the button', 'techoven-aew' ),
					'section' => esc_html__( 'Go back when it leaves the section', 'techoven-aew' ),
					'keep'    => esc_html__( 'Keep the last colours', 'techoven-aew' ),
				),
				'condition' => array( 'trigger' => 'hover' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'min_height',
			array(
				'label'      => esc_html__( 'Minimum Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'vh', 'px' ),
				'range'      => array(
					'vh' => array( 'min' => 10, 'max' => 100 ),
					'px' => array( 'min' => 100, 'max' => 1200 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 70 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hcs' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'v_align',
			array(
				'label'     => esc_html__( 'Vertical Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'center',
				'options'   => array(
					'flex-start'    => esc_html__( 'Top', 'techoven-aew' ),
					'center'        => esc_html__( 'Center', 'techoven-aew' ),
					'flex-end'      => esc_html__( 'Bottom', 'techoven-aew' ),
					'space-between' => esc_html__( 'Space between', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-hcs' => '--toaew-hcs-v: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'h_align',
			array(
				'label'                => esc_html__( 'Alignment', 'techoven-aew' ),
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
					'left'   => '--toaew-hcs-ta: left; --toaew-hcs-ai: flex-start;',
					'center' => '--toaew-hcs-ta: center; --toaew-hcs-ai: center;',
					'right'  => '--toaew-hcs-ta: right; --toaew-hcs-ai: flex-end;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-hcs' => '{{VALUE}}',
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
					'{{WRAPPER}} .toaew-hcs' => '--toaew-hcs-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hcs__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'image_position',
			array(
				'label'     => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'right',
				'options'   => array(
					'right' => esc_html__( 'Right of the text', 'techoven-aew' ),
					'left'  => esc_html__( 'Left of the text', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'image_width',
			array(
				'label'      => esc_html__( 'Image Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array(
					'%'  => array( 'min' => 10, 'max' => 80 ),
					'px' => array( 'min' => 80, 'max' => 900 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hcs' => '--toaew-hcs-img-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_height',
			array(
				'label'      => esc_html__( 'Image Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 80, 'max' => 1000 ),
					'vh' => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hcs' => '--toaew-hcs-img-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'button_style',
			array(
				'label'     => esc_html__( 'Button Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'outline',
				'options'   => array(
					'outline' => esc_html__( 'Outline', 'techoven-aew' ),
					'filled'  => esc_html__( 'Filled', 'techoven-aew' ),
					'own'     => esc_html__( 'Filled with its own colours', 'techoven-aew' ),
					'link'    => esc_html__( 'Text link', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'button_hover',
			array(
				'label'   => esc_html__( 'Button Hover Effect', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'none',
				'options' => array(
					'none' => esc_html__( 'None', 'techoven-aew' ),
					'lift' => esc_html__( 'Lift', 'techoven-aew' ),
					'grow' => esc_html__( 'Grow', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'buttons_place',
			array(
				'label'   => esc_html__( 'Buttons Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'below',
				'options' => array(
					'below' => esc_html__( 'Below the text', 'techoven-aew' ),
					'above' => esc_html__( 'Above the text', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'buttons_align',
			array(
				'label'     => esc_html__( 'Buttons Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''              => esc_html__( 'Same as the content', 'techoven-aew' ),
					'flex-start'    => esc_html__( 'Left', 'techoven-aew' ),
					'center'        => esc_html__( 'Center', 'techoven-aew' ),
					'flex-end'      => esc_html__( 'Right', 'techoven-aew' ),
					'space-between' => esc_html__( 'Space between', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-hcs__buttons' => 'justify-content: {{VALUE}}; width: 100%;',
				),
			)
		);

		$this->add_responsive_control(
			'button_width',
			array(
				'label'     => esc_html__( 'Button Width', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					''     => esc_html__( 'Fit the text', 'techoven-aew' ),
					'1'    => esc_html__( 'Equal, fill the row', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-hcs__buttons' => 'width: 100%;',
					'{{WRAPPER}} .toaew-hcs__btn'     => 'flex: {{VALUE}} 1 0; justify-content: center;',
				),
			)
		);

		$this->add_responsive_control(
			'buttons_direction',
			array(
				'label'     => esc_html__( 'Buttons Direction', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'row',
				'options'   => array(
					'row'    => esc_html__( 'In a row', 'techoven-aew' ),
					'column' => esc_html__( 'Stacked', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-hcs__buttons' => 'flex-direction: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'buttons_gap',
			array(
				'label'      => esc_html__( 'Space Between Buttons', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hcs__buttons' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Colors & Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'bg_default', esc_html__( 'Background (no button hovered)', 'techoven-aew' ), '--toaew-hcs-bg', '{{WRAPPER}} .toaew-hcs', '#111827' );
		$this->toaew_color( 'fg_default', esc_html__( 'Text (no button hovered)', 'techoven-aew' ), '--toaew-hcs-fg', '{{WRAPPER}} .toaew-hcs', '#ffffff' );

		$this->toaew_typography( 'eyebrow_typography', esc_html__( 'Eyebrow Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-hcs__eyebrow' );
		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-hcs__title' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-hcs__text' );
		$this->toaew_typography( 'button_typography', esc_html__( 'Button Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-hcs__btn' );

		$this->end_controls_section();

		$this->toaew_kit(
			array(
				'eyebrow' => array( 'type' => 'text', 'label' => esc_html__( 'Eyebrow', 'techoven-aew' ), 'selector' => '.toaew-hcs__eyebrow', 'typo' => false ),
				'title'   => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-hcs__title', 'typo' => false ),
				'text'    => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-hcs__text', 'typo' => false ),
				'btn'     => array( 'type' => 'button', 'label' => esc_html__( 'Buttons', 'techoven-aew' ), 'selector' => '.toaew-hcs__btn', 'typo' => false, 'active' => '.toaew-hcs__btn.is-active' ),
				'img'     => array( 'type' => 'image', 'label' => esc_html__( 'Image', 'techoven-aew' ), 'selector' => '.toaew-hcs__media', 'size' => false ),
				'section' => array( 'type' => 'box', 'label' => esc_html__( 'Whole Section', 'techoven-aew' ), 'selector' => '.toaew-hcs' ),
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
		$buttons  = ! empty( $settings['buttons'] ) && is_array( $settings['buttons'] ) ? array_values( $settings['buttons'] ) : array();
		$tag      = toaew_heading_tag( $settings['title_tag'] ?? 'h2', 'h2' );
		$target   = toaew_css_choice( $settings['target'] ?? 'self', array( 'self', 'parent', 'top', 'page', 'custom' ), 'self' );
		$effect   = toaew_css_choice( $settings['effect'] ?? 'fade', array( 'fade', 'circle', 'circle-pointer', 'circle-center', 'wipe', 'wipe-down', 'wipe-left', 'wipe-right' ), 'fade' );
		$style    = toaew_css_choice( $settings['button_style'] ?? 'outline', array( 'outline', 'filled', 'own', 'link' ), 'outline' );
		$leave    = toaew_css_choice( $settings['on_leave'] ?? 'button', array( 'button', 'section', 'keep' ), 'button' );
		$duration = (int) max( 100, min( 2000, (float) $this->toaew_size( $settings['duration'] ?? null, 500 ) ) );
		$eyebrow  = trim( (string) ( $settings['eyebrow'] ?? '' ) );
		$title    = (string) ( $settings['title'] ?? '' );
		$trigger  = toaew_css_choice( $settings['trigger'] ?? 'hover', array( 'hover', 'click' ), 'hover' );
		$origin   = array( 'circle' => 'button', 'circle-pointer' => 'pointer', 'circle-center' => 'center' );
		$image    = $this->toaew_image_html( $settings['image'] ?? array(), 'large', array( 'class' => 'toaew-hcs__img is-default is-on' ) );
		$swaps    = '';
		foreach ( $buttons as $index => $button ) {
			$swap = $this->toaew_image_html( $button['hover_image'] ?? array(), 'large', array( 'class' => 'toaew-hcs__img', 'data-index' => (string) $index ) );
			$swaps .= $swap;
		}
		$has_media = '' !== $image || '' !== $swaps;
		$place     = toaew_css_choice( $settings['buttons_place'] ?? 'below', array( 'below', 'above' ), 'below' );
		$classes   = array(
			'toaew-hcs',
			'toaew-hcs--' . ( isset( $origin[ $effect ] ) ? 'circle' : $effect ),
			'toaew-hcs--btn-' . $style,
			'toaew-hcs--to-' . $target,
			'toaew-hcs--hover-' . toaew_css_choice( $settings['button_hover'] ?? 'none', array( 'none', 'lift', 'grow' ), 'none' ),
			'toaew-hcs--buttons-' . $place,
		);
		if ( $has_media ) {
			$classes[] = 'has-media toaew-hcs--media-' . toaew_css_choice( $settings['image_position'] ?? 'right', array( 'right', 'left' ), 'right' );
		}
		$data = array(
			'target'     => $target,
			'selector'   => 'custom' === $target ? trim( (string) ( $settings['target_selector'] ?? '' ) ) : '',
			'leave'      => $leave,
			'ms'         => $duration,
			'trigger'    => $trigger,
			'origin'     => $origin[ $effect ] ?? '',
			'start'      => max( 0, min( count( $buttons ), (int) ( $settings['start_button'] ?? 0 ) ) ) - 1,
			'enter'      => (int) max( 0, min( 1500, (float) ( $settings['enter_delay'] ?? 0 ) ) ),
			'leaveDelay' => (int) max( 0, min( 3000, (float) ( $settings['leave_delay'] ?? 150 ) ) ),
			'preview'    => 'yes' === ( $settings['tap_preview'] ?? '' ),
		);
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" style="--toaew-hcs-ms:<?php echo (int) $duration; ?>ms" data-settings="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
			<div class="toaew-hcs__layers" aria-hidden="true">
				<?php foreach ( $buttons as $index => $button ) : ?>
					<span class="toaew-hcs__layer elementor-repeater-item-<?php echo esc_attr( sanitize_html_class( $button['_id'] ?? (string) $index ) ); ?>"></span>
				<?php endforeach; ?>
			</div>
			<div class="toaew-hcs__content">
				<div class="toaew-hcs__inner">
					<?php if ( '' !== $eyebrow ) : ?>
						<span class="toaew-hcs__eyebrow"><?php echo esc_html( $eyebrow ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $title ) : ?>
						<<?php echo esc_attr( $tag ); ?> class="toaew-hcs__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
					<?php endif; ?>
					<?php if ( ! empty( $settings['text'] ) ) : ?>
						<div class="toaew-hcs__text"><?php echo wp_kses_post( wpautop( (string) $settings['text'] ) ); ?></div>
					<?php endif; ?>
					<?php if ( $buttons ) : ?>
						<div class="toaew-hcs__buttons">
							<?php
							foreach ( $buttons as $index => $button ) {
								$this->toaew_button( $button, $index );
							}
							?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( $has_media ) : ?>
					<div class="toaew-hcs__media"><?php echo $image . $swaps; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Print one button: a link when it has a URL, otherwise a plain button.
	 *
	 * @param array $button Button settings.
	 * @param int   $index  Button index.
	 * @return void
	 */
	private function toaew_button( array $button, $index ) {
		$key      = 'hcs_btn_' . $index;
		$has_link = ! empty( $button['link']['url'] );
		$extra    = toaew_sanitize_class_list( (string) ( $button['button_class'] ?? '' ) );
		$id       = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $button['button_id'] ?? '' ) );

		$item     = 'elementor-repeater-item-' . sanitize_html_class( $button['_id'] ?? (string) $index );
		$title    = trim( (string) ( $button['hover_title'] ?? '' ) );
		$text     = trim( (string) ( $button['hover_text'] ?? '' ) );

		$this->add_render_attribute( $key, 'class', trim( 'toaew-hcs__btn ' . $item . ' ' . $extra ) );
		$this->add_render_attribute( $key, 'data-index', (string) $index );
		if ( '' !== $title ) {
			$this->add_render_attribute( $key, 'data-title', $title );
		}
		if ( '' !== $text ) {
			$this->add_render_attribute( $key, 'data-text', $text );
		}
		if ( '' !== $id ) {
			$this->add_render_attribute( $key, 'id', $id );
		}
		if ( $has_link ) {
			$this->add_link_attributes( $key, $button['link'] );
		} else {
			$this->add_render_attribute( $key, 'type', 'button' );
		}
		$tag = $has_link ? 'a' : 'button';
		?>
		<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( $key ); ?>>
			<?php if ( ! empty( $button['icon']['value'] ) ) : ?>
				<span class="toaew-hcs__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $button['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
			<?php endif; ?>
			<span class="toaew-hcs__label"><?php echo esc_html( (string) ( $button['label'] ?? '' ) ); ?></span>
		</<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}
