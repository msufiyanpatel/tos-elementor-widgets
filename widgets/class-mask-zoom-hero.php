<?php
/**
 * Widget: TOS Mask Zoom Hero
 *
 * A pinned hero where a giant word (or logo / shape) is a window onto a
 * video or image. Scrolling zooms the window open until the media fills the
 * screen, then optional overlay content fades in. The mask is an SVG cut-out
 * of real text, so it stays sharp at any zoom; the word is also printed as a
 * real (visually hidden) heading for search engines and screen readers.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mask Zoom Hero widget.
 */
class TOAEW_Widget_Mask_Zoom_Hero extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'mask-zoom-hero';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-mask-zoom-hero';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Mask Zoom Hero', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-zoom-in-bold';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'hero', 'mask', 'zoom', 'scroll', 'text', 'reveal', 'video', 'knockout', 'cutout', 'tos' );
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_mask();
		$this->toaew_content_media();
		$this->toaew_content_overlay();
		$this->toaew_content_scroll();
		$this->toaew_content_mobile();
		$this->toaew_style_mask();
		$this->toaew_style_overlay();
		$this->toaew_style_hint();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'overlay' => array( 'type' => 'box', 'label' => esc_html__( 'Overlay Content', 'techoven-aew' ), 'selector' => '.toaew-mzh__o-inner', 'width' => true ),
				'heading' => array( 'type' => 'text', 'label' => esc_html__( 'Overlay Heading', 'techoven-aew' ), 'selector' => '.toaew-mzh__o-heading', 'typo' => false, 'align' => true ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Overlay Text', 'techoven-aew' ), 'selector' => '.toaew-mzh__o-text', 'typo' => false, 'align' => true ),
				'btn' => array( 'type' => 'button', 'label' => esc_html__( 'Overlay Button', 'techoven-aew' ), 'selector' => '.toaew-mzh__btn', 'typo' => false ),
				'hint' => array( 'type' => 'text', 'label' => esc_html__( 'Scroll Hint', 'techoven-aew' ), 'selector' => '.toaew-mzh__hint', 'typo' => false ),
			)
		);
	}

	/**
	 * Mask.
	 *
	 * @return void
	 */
	private function toaew_content_mask() {
		$this->start_controls_section( 'section_mask', array( 'label' => esc_html__( 'Mask', 'techoven-aew' ) ) );

		$this->add_control(
			'mask_type',
			array(
				'label'   => esc_html__( 'Mask', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'text',
				'options' => array(
					'text'    => esc_html__( 'Text', 'techoven-aew' ),
					'image'   => esc_html__( 'Logo / image (transparent PNG or SVG)', 'techoven-aew' ),
					'circle'  => esc_html__( 'Circle', 'techoven-aew' ),
					'rounded' => esc_html__( 'Rounded rectangle', 'techoven-aew' ),
					'arch'    => esc_html__( 'Arch', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'OCEAN', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'mask_type' => 'text' ),
			)
		);

		$this->add_control(
			'text_mobile',
			array(
				'label'       => esc_html__( 'Text On Mobile (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'A shorter word that fits portrait screens.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'mask_type' => 'text' ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'       => esc_html__( 'Text As Heading', 'techoven-aew' ),
				'description' => esc_html__( 'The word is also printed as a hidden heading for search engines and screen readers.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'h1',
				'options'     => array_merge( toaew_heading_tag_options(), array( 'none' => esc_html__( 'None', 'techoven-aew' ) ) ),
				'condition'   => array( 'mask_type' => 'text' ),
			)
		);

		$this->add_control(
			'image',
			array(
				'label'       => esc_html__( 'Logo / Image', 'techoven-aew' ),
				'description' => esc_html__( 'Opaque parts become the window.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'condition'   => array( 'mask_type' => 'image' ),
			)
		);

		$this->add_control(
			'image_alt',
			array(
				'label'     => esc_html__( 'Logo Text (for screen readers)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array( 'mask_type' => 'image' ),
			)
		);

		$this->add_responsive_control(
			'shape_size',
			array(
				'label'          => esc_html__( 'Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'vw', 'px' ),
				'range'          => array(
					'vw' => array( 'min' => 5, 'max' => 95 ),
					'px' => array( 'min' => 40, 'max' => 1600 ),
				),
				'default'        => array( 'unit' => 'vw', 'size' => 40 ),
				'mobile_default' => array( 'unit' => 'vw', 'size' => 70 ),
				'condition'      => array( 'mask_type!' => 'text' ),
				'selectors'      => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-shape: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'origin',
			array(
				'label'       => esc_html__( 'Zoom Into', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'center',
				'options'     => array(
					'center' => esc_html__( 'Center of the mask', 'techoven-aew' ),
					'letter' => esc_html__( 'A letter', 'techoven-aew' ),
					'custom' => esc_html__( 'Custom point', 'techoven-aew' ),
				),
				'description' => esc_html__( 'Zooming into a letter with a hole (O, A, D) opens the view through that hole.', 'techoven-aew' ),
				'separator'   => 'before',
			)
		);

		$this->add_control(
			'origin_letter',
			array(
				'label'     => esc_html__( 'Letter Number', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1,
				'min'       => 1,
				'max'       => 40,
				'condition' => array( 'origin' => 'letter' ),
			)
		);

		$this->add_control(
			'origin_x',
			array(
				'label'      => esc_html__( 'Point X', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'condition'  => array( 'origin' => 'custom' ),
			)
		);

		$this->add_control(
			'origin_y',
			array(
				'label'      => esc_html__( 'Point Y', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'condition'  => array( 'origin' => 'custom' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Media.
	 *
	 * @return void
	 */
	private function toaew_content_media() {
		$this->start_controls_section( 'section_media', array( 'label' => esc_html__( 'Media Behind', 'techoven-aew' ) ) );

		$this->add_control(
			'media_type',
			array(
				'label'   => esc_html__( 'Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'image',
				'options' => array(
					'image' => array(
						'title' => esc_html__( 'Image', 'techoven-aew' ),
						'icon'  => 'eicon-image',
					),
					'video' => array(
						'title' => esc_html__( 'Video', 'techoven-aew' ),
						'icon'  => 'eicon-video-camera',
					),
				),
				'toggle'  => false,
			)
		);

		$this->add_control(
			'image_bg',
			array(
				'label'     => esc_html__( 'Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'default'   => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'media_type' => 'image' ),
			)
		);

		$this->add_control(
			'video',
			array(
				'label'       => esc_html__( 'Video File (MP4 / WebM)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'media_types' => array( 'video' ),
				'condition'   => array( 'media_type' => 'video' ),
			)
		);

		$this->add_control(
			'video_url',
			array(
				'label'     => esc_html__( 'Or Video URL', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'options'   => false,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'media_type' => 'video' ),
			)
		);

		$this->add_control(
			'poster',
			array(
				'label'     => esc_html__( 'Poster Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'media_type' => 'video' ),
			)
		);

		$this->add_control(
			'mobile_image',
			array(
				'label'       => esc_html__( 'Mobile Image (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'Used on phones instead of the media above (saves data with video).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$this->add_responsive_control(
			'object_position',
			array(
				'label'     => esc_html__( 'Focus Point', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'center center',
				'options'   => array(
					'center center' => esc_html__( 'Center', 'techoven-aew' ),
					'center top'    => esc_html__( 'Top', 'techoven-aew' ),
					'center bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left center'   => esc_html__( 'Left', 'techoven-aew' ),
					'right center'  => esc_html__( 'Right', 'techoven-aew' ),
				),
				'selectors' => array( '{{WRAPPER}} .toaew-mzh__media' => 'object-position: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Overlay content.
	 *
	 * @return void
	 */
	private function toaew_content_overlay() {
		$this->start_controls_section( 'section_overlay', array( 'label' => esc_html__( 'Content After Reveal', 'techoven-aew' ) ) );

		$this->add_control(
			'o_heading',
			array(
				'label'   => esc_html__( 'Heading', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'Go further, quietly.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'o_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'o_text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'A short line that says what makes this different.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'o_button',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Discover more', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'o_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'o_button!' => '' ),
			)
		);

		$this->add_responsive_control(
			'o_align',
			array(
				'label'                => esc_html__( 'Position', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::SELECT,
				'default'              => 'center',
				'options'              => array(
					'center'       => esc_html__( 'Center', 'techoven-aew' ),
					'bottom-left'  => esc_html__( 'Bottom left', 'techoven-aew' ),
					'bottom'       => esc_html__( 'Bottom center', 'techoven-aew' ),
					'bottom-right' => esc_html__( 'Bottom right', 'techoven-aew' ),
				),
				'selectors_dictionary' => array(
					'center'       => 'align-items: center; justify-content: center; text-align: center;',
					'bottom-left'  => 'align-items: flex-start; justify-content: flex-end; text-align: left;',
					'bottom'       => 'align-items: center; justify-content: flex-end; text-align: center;',
					'bottom-right' => 'align-items: flex-end; justify-content: flex-end; text-align: right;',
				),
				'selectors'            => array( '{{WRAPPER}} .toaew-mzh__overlay' => '{{VALUE}}' ),
			)
		);

		$this->add_control(
			'o_at',
			array(
				'label'      => esc_html__( 'Appears At', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 40, 'max' => 98 ) ),
				'default'    => array( 'unit' => '%', 'size' => 85 ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Scroll.
	 *
	 * @return void
	 */
	private function toaew_content_scroll() {
		$this->start_controls_section( 'section_scroll', array( 'label' => esc_html__( 'Scroll', 'techoven-aew' ) ) );

		$this->add_responsive_control(
			'pin',
			array(
				'label'          => esc_html__( 'Scroll Length (screen heights)', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'range'          => array( 'px' => array( 'min' => 0.5, 'max' => 6, 'step' => 0.1 ) ),
				'default'        => array( 'size' => 2.5 ),
				'tablet_default' => array( 'size' => 2 ),
				'mobile_default' => array( 'size' => 1.5 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-pin: {{SIZE}};' ),
			)
		);

		$this->add_control(
			'max_scale',
			array(
				'label'       => esc_html__( 'Zoom Amount', 'techoven-aew' ),
				'description' => esc_html__( 'How far the mask zooms before the background fades out.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 40,
				'min'         => 2,
				'max'         => 120,
			)
		);

		$this->add_control(
			'media_zoom',
			array(
				'label'       => esc_html__( 'Media Zoom-Out', 'techoven-aew' ),
				'description' => esc_html__( 'The media starts this much larger and settles while revealing (depth).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 50 ) ),
				'default'     => array( 'unit' => '%', 'size' => 20 ),
			)
		);

		$this->add_control(
			'easing',
			array(
				'label'   => esc_html__( 'Easing', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'in',
				'options' => array(
					'linear' => esc_html__( 'Linear', 'techoven-aew' ),
					'in'     => esc_html__( 'Slow start (recommended)', 'techoven-aew' ),
					'inout'  => esc_html__( 'Ease in-out', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'hint',
			array(
				'label'     => esc_html__( 'Scroll Hint', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Scroll', 'techoven-aew' ),
				'separator' => 'before',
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
			'full'    => esc_html__( 'Full effect (pinned)', 'techoven-aew' ),
			'simple'  => esc_html__( 'Simple reveal (no pinning)', 'techoven-aew' ),
			'static'  => esc_html__( 'Static (revealed media + content)', 'techoven-aew' ),
		);

		$this->add_control(
			'tablet_mode',
			array(
				'label'   => esc_html__( 'Tablet', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inherit',
				'options' => $modes,
			)
		);

		$this->add_control(
			'mobile_mode',
			array(
				'label'       => esc_html__( 'Mobile', 'techoven-aew' ),
				'description' => esc_html__( 'Use the responsive Scroll Length to shorten the pin on phones.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'inherit',
				'options'     => $modes,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Mask style.
	 *
	 * @return void
	 */
	private function toaew_style_mask() {
		$this->start_controls_section(
			'section_style_mask',
			array(
				'label' => esc_html__( 'Mask & Background', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bg',
			array(
				'label'     => esc_html__( 'Background Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0E1726',
				'selectors' => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-bg: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'word_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mzh__word', array( 'weight' => '900', 'spacing' => -0.02 ) );

		$this->add_responsive_control(
			'word_size',
			array(
				'label'          => esc_html__( 'Text Size', 'techoven-aew' ),
				'description'    => esc_html__( 'In vw it scales with the screen width.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'vw', 'px' ),
				'range'          => array(
					'vw' => array( 'min' => 4, 'max' => 60 ),
					'px' => array( 'min' => 40, 'max' => 800 ),
				),
				'default'        => array( 'unit' => 'vw', 'size' => 22 ),
				'mobile_default' => array( 'unit' => 'vw', 'size' => 28 ),
				'condition'      => array( 'mask_type' => 'text' ),
				'selectors'      => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'outline_width',
			array(
				'label'      => esc_html__( 'Outline Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 8, 'step' => 0.5 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'separator'  => 'before',
				'selectors'  => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-stroke: {{SIZE}}px;' ),
			)
		);

		$this->add_control(
			'outline_color',
			array(
				'label'     => esc_html__( 'Outline Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-stroke-color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Overlay style.
	 *
	 * @return void
	 */
	private function toaew_style_overlay() {
		$this->start_controls_section(
			'section_style_overlay',
			array(
				'label' => esc_html__( 'Content After Reveal', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'shade',
			array(
				'label'     => esc_html__( 'Media Shade', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(0,0,0,0.35)',
				'selectors' => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-shade: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'o_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array(
					'{{WRAPPER}} .toaew-mzh__overlay'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .toaew-mzh__o-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'o_heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mzh__o-heading', array( 'weight' => '700', 'size' => 56, 'size_tablet' => 44, 'size_mobile' => 32, 'line_height' => 1.05 ) );
		$this->toaew_typography( 'o_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mzh__o-text', array( 'size' => 18, 'size_mobile' => 16, 'line_height' => 1.5 ) );

		$this->add_responsive_control(
			'o_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array( '{{WRAPPER}} .toaew-mzh__overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'o_width',
			array(
				'label'      => esc_html__( 'Content Max Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 200, 'max' => 1200 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 760 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-mzh__o-inner' => 'max-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-btn-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#0E1726',
				'selectors' => array( '{{WRAPPER}} .toaew-mzh' => '--toaew-mzh-btn-color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'btn_typography', esc_html__( 'Button Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mzh__btn', array( 'weight' => '600', 'size' => 15 ) );

		$this->end_controls_section();
	}

	/**
	 * Hint style.
	 *
	 * @return void
	 */
	private function toaew_style_hint() {
		$this->start_controls_section(
			'section_style_hint',
			array(
				'label' => esc_html__( 'Scroll Hint', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'hint_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,0.75)',
				'selectors' => array( '{{WRAPPER}} .toaew-mzh__hint' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'hint_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-mzh__hint', array( 'weight' => '600', 'size' => 12, 'transform' => 'uppercase', 'spacing' => 0.2 ) );

		$this->end_controls_section();
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s      = $this->get_settings_for_display();
		$type   = toaew_css_choice( $s['mask_type'] ?? 'text', array( 'text', 'image', 'circle', 'rounded', 'arch' ), 'text' );
		$word   = trim( (string) ( $s['text'] ?? '' ) );
		$wordm  = trim( (string) ( $s['text_mobile'] ?? '' ) );
		$logo   = 'image' === $type ? $this->toaew_image_url( $s['image'] ?? array(), 'full' ) : '';
		$mtype  = toaew_css_choice( $s['media_type'] ?? 'image', array( 'image', 'video' ), 'image' );
		$video  = '';
		$poster = '';
		$image  = '';

		if ( 'text' === $type && '' === $word ) {
			$type = 'circle';
		}
		if ( 'image' === $type && '' === $logo ) {
			$type = 'circle';
		}

		if ( 'video' === $mtype ) {
			if ( ! empty( $s['video']['url'] ) ) {
				$video = (string) $s['video']['url'];
			} elseif ( ! empty( $s['video_url']['url'] ) ) {
				$video = (string) $s['video_url']['url'];
			}
			$poster = $this->toaew_image_url( $s['poster'] ?? array(), 'full' );
		}
		if ( '' === $video ) {
			$image = $this->toaew_image_url( 'video' === $mtype ? ( $s['poster'] ?? array() ) : ( $s['image_bg'] ?? array() ), 'full' );
		}
		$mobile_image = $this->toaew_image_url( $s['mobile_image'] ?? array(), 'large' );

		$origin = toaew_css_choice( $s['origin'] ?? 'center', array( 'center', 'letter', 'custom' ), 'center' );
		$modes  = array( 'inherit', 'full', 'simple', 'static' );
		$config = array(
			'tablet'    => toaew_css_choice( $s['tablet_mode'] ?? 'inherit', $modes, 'inherit' ),
			'mobile'    => toaew_css_choice( $s['mobile_mode'] ?? 'inherit', $modes, 'inherit' ),
			'scale'     => max( 2, min( 120, (float) ( $s['max_scale'] ?? 40 ) ) ),
			'mediaZoom' => max( 0, min( 50, (float) ( $s['media_zoom']['size'] ?? 20 ) ) ) / 100,
			'ease'      => toaew_css_choice( $s['easing'] ?? 'in', array( 'linear', 'in', 'inout' ), 'in' ),
			'origin'    => $origin,
			'letter'    => max( 1, (int) ( $s['origin_letter'] ?? 1 ) ),
			'ox'        => max( 0, min( 100, (float) ( $s['origin_x']['size'] ?? 50 ) ) ) / 100,
			'oy'        => max( 0, min( 100, (float) ( $s['origin_y']['size'] ?? 50 ) ) ) / 100,
			'at'        => max( 40, min( 98, (float) ( $s['o_at']['size'] ?? 85 ) ) ) / 100,
			'video'     => $video ? esc_url_raw( $video ) : '',
			'mobileImg' => $mobile_image ? esc_url_raw( $mobile_image ) : '',
		);

		$mask_id = 'toaew-mzh-mask-' . $this->get_id();
		$tag     = (string) ( $s['title_tag'] ?? 'h1' );
		$tag     = 'none' === $tag ? '' : toaew_heading_tag( $tag, 'h1' );
		$o_tag   = toaew_heading_tag( $s['o_tag'] ?? 'h2', 'h2' );
		$has_o   = ! empty( $s['o_heading'] ) || ! empty( $s['o_text'] ) || ! empty( $s['o_button'] );

		if ( ! empty( $s['o_button'] ) && ! empty( $s['o_link']['url'] ) ) {
			$this->add_link_attributes( 'o_link', $s['o_link'] );
		}

		$classes = 'toaew-mzh toaew-mzh--' . $type . ( '' !== $wordm ? ' has-mobile-word' : '' );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-mode="full">
			<div class="toaew-mzh__sticky">
				<div class="toaew-mzh__media-wrap">
					<?php if ( '' !== $video ) : ?>
						<video class="toaew-mzh__media" muted loop playsinline preload="metadata"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> aria-hidden="true"></video>
					<?php elseif ( '' !== $image ) : ?>
						<img class="toaew-mzh__media" src="<?php echo esc_url( $image ); ?>" alt="" decoding="async" fetchpriority="high">
					<?php else : ?>
						<span class="toaew-mzh__media toaew-mzh__media--empty"></span>
					<?php endif; ?>
					<span class="toaew-mzh__shade" aria-hidden="true"></span>
				</div>

				<svg class="toaew-mzh__mask" aria-hidden="true" focusable="false" width="100%" height="100%">
					<defs>
						<?php if ( 'image' === $type ) : ?>
							<filter id="<?php echo esc_attr( $mask_id ); ?>-f"><feColorMatrix type="matrix" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 1 0"/></filter>
						<?php endif; ?>
						<mask id="<?php echo esc_attr( $mask_id ); ?>" maskUnits="userSpaceOnUse" x="-50%" y="-50%" width="200%" height="200%">
							<rect class="toaew-mzh__mask-fill" x="-50%" y="-50%" width="200%" height="200%" fill="#fff"/>
							<?php $this->toaew_mask_shape( $type, $word, $wordm, $logo, $mask_id, '#000' ); ?>
						</mask>
					</defs>
					<rect class="toaew-mzh__bg" x="-50%" y="-50%" width="200%" height="200%" mask="url(#<?php echo esc_attr( $mask_id ); ?>)"/>
					<g class="toaew-mzh__outline">
						<?php $this->toaew_mask_shape( $type, $word, $wordm, $logo, $mask_id, 'none' ); ?>
					</g>
				</svg>

				<?php if ( 'text' === $type && '' !== $tag ) : ?>
					<<?php echo esc_html( $tag ); ?> class="toaew-mzh__sr"><?php echo esc_html( $word ); ?></<?php echo esc_html( $tag ); ?>>
				<?php elseif ( 'image' === $type && ! empty( $s['image_alt'] ) ) : ?>
					<span class="toaew-mzh__sr"><?php echo esc_html( $s['image_alt'] ); ?></span>
				<?php endif; ?>

				<?php if ( ! empty( $s['hint'] ) ) : ?>
					<div class="toaew-mzh__hint" aria-hidden="true"><span><?php echo esc_html( $s['hint'] ); ?></span><i></i></div>
				<?php endif; ?>

				<?php if ( $has_o ) : ?>
					<div class="toaew-mzh__overlay">
						<div class="toaew-mzh__o-inner">
							<?php if ( ! empty( $s['o_heading'] ) ) : ?>
								<<?php echo esc_html( $o_tag ); ?> class="toaew-mzh__o-heading"><?php echo nl2br( esc_html( $s['o_heading'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before nl2br. ?></<?php echo esc_html( $o_tag ); ?>>
							<?php endif; ?>
							<?php if ( ! empty( $s['o_text'] ) ) : ?>
								<p class="toaew-mzh__o-text"><?php echo esc_html( $s['o_text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $s['o_button'] ) ) : ?>
								<?php if ( ! empty( $s['o_link']['url'] ) ) : ?>
									<a class="toaew-mzh__btn" <?php $this->print_render_attribute_string( 'o_link' ); ?>><?php echo esc_html( $s['o_button'] ); ?></a>
								<?php else : ?>
									<span class="toaew-mzh__btn"><?php echo esc_html( $s['o_button'] ); ?></span>
								<?php endif; ?>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Print the mask shape (filled black inside the mask, or as the outline).
	 *
	 * @param string $type    Mask type.
	 * @param string $word    Text.
	 * @param string $wordm   Mobile text.
	 * @param string $logo    Logo URL.
	 * @param string $mask_id Mask id.
	 * @param string $fill    #000 (mask) or none (outline).
	 * @return void
	 */
	private function toaew_mask_shape( $type, $word, $wordm, $logo, $mask_id, $fill ) {
		$cls = 'none' === $fill ? ' toaew-mzh__shape--outline' : '';

		switch ( $type ) {
			case 'text':
				printf( '<text class="toaew-mzh__word toaew-mzh__word--desk%1$s" x="50%%" y="50%%" text-anchor="middle" dominant-baseline="central" fill="%2$s">%3$s</text>', esc_attr( $cls ), esc_attr( $fill ), esc_html( $word ) );
				if ( '' !== $wordm ) {
					printf( '<text class="toaew-mzh__word toaew-mzh__word--mob%1$s" x="50%%" y="50%%" text-anchor="middle" dominant-baseline="central" fill="%2$s">%3$s</text>', esc_attr( $cls ), esc_attr( $fill ), esc_html( $wordm ) );
				}
				break;
			case 'image':
				if ( 'none' === $fill ) {
					return;
				}
				printf( '<image class="toaew-mzh__logo" href="%1$s" x="0" y="0" width="100%%" height="100%%" preserveAspectRatio="xMidYMid meet" filter="url(#%2$s-f)"/>', esc_url( $logo ), esc_attr( $mask_id ) );
				break;
			case 'circle':
				printf( '<circle class="toaew-mzh__shape%1$s" cx="50%%" cy="50%%" r="10" fill="%2$s"/>', esc_attr( $cls ), esc_attr( $fill ) );
				break;
			default:
				printf( '<path class="toaew-mzh__shape%1$s" d="" fill="%2$s"/>', esc_attr( $cls ), esc_attr( $fill ) );
		}
	}
}
