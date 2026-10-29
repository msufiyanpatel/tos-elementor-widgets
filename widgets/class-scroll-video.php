<?php
/**
 * Widget: TOS Scroll Video
 *
 * A video card that grows to full screen as the visitor scrolls (pinned
 * section; clip-path reveal so the video never distorts), optionally with a
 * split headline that slides apart, an overlay, sound toggle, "watch full
 * video" lightbox and scroll-scrubbing. Tablet / mobile: full effect with a
 * shorter pin, a simple grow without pinning, or a static video card.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Scroll Video widget.
 */
class TOAEW_Widget_Scroll_Video extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'scroll-video';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-scroll-video';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Scroll Video', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-youtube';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'video', 'scroll', 'expand', 'grow', 'fullscreen', 'pin', 'sticky', 'hero', 'tos' );
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_video();
		$this->toaew_content_headline();
		$this->toaew_content_expand();
		$this->toaew_content_overlay();
		$this->toaew_content_mobile();
		$this->toaew_style_frame();
		$this->toaew_style_headline();
		$this->toaew_style_overlay();
		$this->toaew_style_buttons();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'frame' => array( 'type' => 'box', 'label' => esc_html__( 'Video Frame', 'techoven-aew' ), 'selector' => '.toaew-svid__frame' ),
				'head' => array( 'type' => 'box', 'label' => esc_html__( 'Heading Area', 'techoven-aew' ), 'selector' => '.toaew-svid__head', 'width' => true ),
				'heading' => array( 'type' => 'text', 'label' => esc_html__( 'Heading', 'techoven-aew' ), 'selector' => '.toaew-svid__heading', 'typo' => false, 'align' => true ),
				'sub' => array( 'type' => 'text', 'label' => esc_html__( 'Subheading', 'techoven-aew' ), 'selector' => '.toaew-svid__sub', 'typo' => false, 'align' => true ),
				'overlay' => array( 'type' => 'box', 'label' => esc_html__( 'Overlay Content', 'techoven-aew' ), 'selector' => '.toaew-svid__o-inner', 'width' => true ),
				'btn' => array( 'type' => 'button', 'label' => esc_html__( 'Buttons', 'techoven-aew' ), 'selector' => '.toaew-svid__btn', 'typo' => false ),
				'chip' => array( 'type' => 'text', 'label' => esc_html__( 'Chips', 'techoven-aew' ), 'selector' => '.toaew-svid__chip', 'box' => true ),
			)
		);
	}

	/**
	 * Video source.
	 *
	 * @return void
	 */
	private function toaew_content_video() {
		$this->start_controls_section( 'section_video', array( 'label' => esc_html__( 'Video', 'techoven-aew' ) ) );

		$this->add_control(
			'video',
			array(
				'label'       => esc_html__( 'Video File (MP4 / WebM)', 'techoven-aew' ),
				'description' => esc_html__( 'Self-hosted, muted and looping. Keep it short and light (under ~8 MB).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'media_types' => array( 'video' ),
			)
		);

		$this->add_control(
			'video_url',
			array(
				'label'       => esc_html__( 'Or Video URL', 'techoven-aew' ),
				'description' => esc_html__( 'Direct link to an .mp4 / .webm file.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
				'options'     => false,
			)
		);

		$this->add_control(
			'video_mobile',
			array(
				'label'       => esc_html__( 'Mobile Video (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'A lighter, portrait cut for phones.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'media_types' => array( 'video' ),
			)
		);

		$this->add_control(
			'poster',
			array(
				'label'       => esc_html__( 'Poster Image', 'techoven-aew' ),
				'description' => esc_html__( 'Shown until the video plays, and instead of it when there is no video.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'dynamic'     => array( 'active' => true ),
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
				'selectors' => array( '{{WRAPPER}} .toaew-svid__media' => 'object-position: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'sound_button',
			array(
				'label'        => esc_html__( 'Sound On/Off Button', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'watch_text',
			array(
				'label'       => esc_html__( '"Watch Full Video" Button', 'techoven-aew' ),
				'description' => esc_html__( 'Leave empty for no button.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Watch the film', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'watch_url',
			array(
				'label'       => esc_html__( 'Full Video URL', 'techoven-aew' ),
				'description' => esc_html__( 'YouTube, Vimeo or an .mp4 file. Opens in a lightbox.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'options'     => false,
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'watch_text!' => '' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Headline.
	 *
	 * @return void
	 */
	private function toaew_content_headline() {
		$this->start_controls_section( 'section_headline', array( 'label' => esc_html__( 'Headline', 'techoven-aew' ) ) );

		$this->add_control(
			'heading',
			array(
				'label'   => esc_html__( 'Heading Above Video', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => esc_html__( 'See it in motion', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'subheading',
			array(
				'label'   => esc_html__( 'Subheading', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Scroll to play', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'split_left',
			array(
				'label'       => esc_html__( 'Split Words: Left Of Video', 'techoven-aew' ),
				'description' => esc_html__( 'Optional words beside the video that slide apart as it grows.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'separator'   => 'before',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'split_right',
			array(
				'label'   => esc_html__( 'Split Words: Right Of Video', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_responsive_control(
			'split_display',
			array(
				'label'          => esc_html__( 'Show Split Words', 'techoven-aew' ),
				'description'    => esc_html__( 'Hidden on phones by default: there is rarely room beside the video.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => 'block',
				'mobile_default' => 'none',
				'options'        => array(
					'block' => esc_html__( 'Show', 'techoven-aew' ),
					'none'  => esc_html__( 'Hide', 'techoven-aew' ),
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-svid__split' => 'display: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Expansion.
	 *
	 * @return void
	 */
	private function toaew_content_expand() {
		$this->start_controls_section( 'section_expand', array( 'label' => esc_html__( 'Expansion', 'techoven-aew' ) ) );

		$this->add_responsive_control(
			'start_width',
			array(
				'label'          => esc_html__( 'Start Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( '%' ),
				'range'          => array( '%' => array( 'min' => 20, 'max' => 95 ) ),
				'default'        => array( 'unit' => '%', 'size' => 56 ),
				'tablet_default' => array( 'unit' => '%', 'size' => 72 ),
				'mobile_default' => array( 'unit' => '%', 'size' => 86 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-start-w: {{SIZE}};' ),
			)
		);

		$this->add_responsive_control(
			'start_ratio',
			array(
				'label'          => esc_html__( 'Start Shape', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '1.7778',
				'mobile_default' => '0.8',
				'options'        => array(
					'1.7778' => '16:9',
					'1.5'    => '3:2',
					'1.3333' => '4:3',
					'1'      => '1:1',
					'0.8'    => '4:5',
					'0.5625' => '9:16',
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-ratio: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'start_radius',
			array(
				'label'      => esc_html__( 'Start Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-radius: {{SIZE}};' ),
			)
		);

		$this->add_responsive_control(
			'end_inset',
			array(
				'label'       => esc_html__( 'End Margin', 'techoven-aew' ),
				'description' => esc_html__( '0 = edge to edge.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'     => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'   => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-end-inset: {{SIZE}};' ),
			)
		);

		$this->add_responsive_control(
			'pin',
			array(
				'label'          => esc_html__( 'Scroll Length (screen heights)', 'techoven-aew' ),
				'description'    => esc_html__( 'How long the section stays pinned while the video grows.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'range'          => array( 'px' => array( 'min' => 0.5, 'max' => 5, 'step' => 0.1 ) ),
				'default'        => array( 'size' => 2 ),
				'mobile_default' => array( 'size' => 1.2 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-pin: {{SIZE}};' ),
			)
		);

		$this->add_control(
			'end_state',
			array(
				'label'   => esc_html__( 'At The End', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'stay',
				'options' => array(
					'stay'   => esc_html__( 'Stay full screen', 'techoven-aew' ),
					'shrink' => esc_html__( 'Shrink back to the card', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'easing',
			array(
				'label'   => esc_html__( 'Easing', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'out',
				'options' => array(
					'linear' => esc_html__( 'Linear', 'techoven-aew' ),
					'out'    => esc_html__( 'Ease out', 'techoven-aew' ),
					'inout'  => esc_html__( 'Ease in-out', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'scrub',
			array(
				'label'        => esc_html__( 'Scrub Video With Scroll', 'techoven-aew' ),
				'description'  => esc_html__( 'Scroll position controls the video time instead of looping. Best for short clips exported with frequent keyframes.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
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
		$this->start_controls_section( 'section_overlay', array( 'label' => esc_html__( 'Overlay Content', 'techoven-aew' ) ) );

		$this->add_control(
			'overlay_heading',
			array(
				'label'   => esc_html__( 'Heading', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'overlay_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_control(
			'overlay_text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'overlay_button',
			array(
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'overlay_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'overlay_button!' => '' ),
			)
		);

		$this->add_responsive_control(
			'overlay_align',
			array(
				'label'     => esc_html__( 'Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'center',
				'options'   => array(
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
				'selectors'            => array( '{{WRAPPER}} .toaew-svid__overlay' => '{{VALUE}}' ),
			)
		);

		$this->add_control(
			'overlay_at',
			array(
				'label'       => esc_html__( 'Appears At', 'techoven-aew' ),
				'description' => esc_html__( 'Share of the scroll after which the content fades in.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 0, 'max' => 95 ) ),
				'default'     => array( 'unit' => '%', 'size' => 70 ),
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
			'simple'  => esc_html__( 'Simple grow (no pinning)', 'techoven-aew' ),
			'static'  => esc_html__( 'Static video card', 'techoven-aew' ),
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

		$this->add_control(
			'mobile_scrub',
			array(
				'label'        => esc_html__( 'Scrub On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Phones seek video slowly; off plays it normally instead.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'scrub' => 'yes' ),
			)
		);

		$this->add_control(
			'mobile_poster_only',
			array(
				'label'        => esc_html__( 'Poster Only On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Saves data: no video download on phones.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Frame style.
	 *
	 * @return void
	 */
	private function toaew_style_frame() {
		$this->start_controls_section(
			'section_style_frame',
			array(
				'label' => esc_html__( 'Section & Video', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'section_bg',
			array(
				'label'     => esc_html__( 'Section Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-svid__sticky' => 'background-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'shade',
			array(
				'label'     => esc_html__( 'Video Shade', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(0,0,0,0.25)',
				'selectors' => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-shade: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'shade_mode',
			array(
				'label'   => esc_html__( 'Shade When', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'overlay',
				'options' => array(
					'overlay' => esc_html__( 'With the overlay content', 'techoven-aew' ),
					'always'  => esc_html__( 'Always', 'techoven-aew' ),
					'never'   => esc_html__( 'Never', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Headline style.
	 *
	 * @return void
	 */
	private function toaew_style_headline() {
		$this->start_controls_section(
			'section_style_headline',
			array(
				'label' => esc_html__( 'Headline', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'selectors' => toaew_heading_color_selectors( '--toaew-svid-heading', '{{WRAPPER}} .toaew-svid', '{{WRAPPER}} .toaew-svid__heading' ),
			)
		);

		$this->toaew_typography( 'heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-svid__heading', array( 'weight' => '700', 'size' => 56, 'size_tablet' => 44, 'size_mobile' => 32, 'line_height' => 1.05 ) );

		$this->add_control(
			'sub_color',
			array(
				'label'     => esc_html__( 'Subheading Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=secondary' ),
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-svid__sub' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'sub_typography', esc_html__( 'Subheading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-svid__sub', array( 'size' => 15, 'transform' => 'uppercase', 'spacing' => 0.12 ) );

		$this->add_control(
			'split_color',
			array(
				'label'     => esc_html__( 'Split Words Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-svid__split' => 'color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'split_typography', esc_html__( 'Split Words Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-svid__split', array( 'weight' => '800', 'size' => 72, 'size_tablet' => 52, 'size_mobile' => 30, 'line_height' => 1 ) );

		$this->add_responsive_control(
			'head_gap',
			array(
				'label'      => esc_html__( 'Space Above Video', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 28 ),
				'separator'  => 'before',
				'selectors'  => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-head-gap: {{SIZE}}{{UNIT}};' ),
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
				'label' => esc_html__( 'Overlay Content', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'overlay_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array(
					'{{WRAPPER}} .toaew-svid__overlay'   => 'color: {{VALUE}};',
					'{{WRAPPER}} .toaew-svid__o-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->toaew_typography( 'o_heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-svid__o-heading', array( 'weight' => '700', 'size' => 44, 'size_mobile' => 28, 'line_height' => 1.1 ) );
		$this->toaew_typography( 'o_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-svid__o-text', array( 'size' => 18, 'size_mobile' => 16, 'line_height' => 1.5 ) );

		$this->add_responsive_control(
			'overlay_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array( '{{WRAPPER}} .toaew-svid__overlay' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'overlay_width',
			array(
				'label'      => esc_html__( 'Content Max Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 200, 'max' => 1200 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 720 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-svid__o-inner' => 'max-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Buttons.
	 *
	 * @return void
	 */
	private function toaew_style_buttons() {
		$this->start_controls_section(
			'section_style_buttons',
			array(
				'label' => esc_html__( 'Buttons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'btn_bg',
			array(
				'label'     => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'selectors' => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-btn-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'btn_color',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-btn-color: {{VALUE}};' ),
			)
		);

		$this->toaew_typography( 'btn_typography', esc_html__( 'Button Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-svid__btn', array( 'weight' => '600', 'size' => 15 ) );

		$this->add_control(
			'chip_bg',
			array(
				'label'     => esc_html__( 'Sound / Play Button Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(0,0,0,0.45)',
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-chip-bg: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'chip_color',
			array(
				'label'     => esc_html__( 'Sound / Play Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-svid' => '--toaew-svid-chip-color: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Video URL from a MEDIA value or a URL control.
	 *
	 * @param mixed $media MEDIA value.
	 * @param mixed $url   URL control value.
	 * @return string
	 */
	private function toaew_video_src( $media, $url = null ) {
		if ( is_array( $media ) && ! empty( $media['url'] ) ) {
			return (string) $media['url'];
		}
		if ( is_array( $url ) && ! empty( $url['url'] ) ) {
			return (string) $url['url'];
		}
		return '';
	}

	/**
	 * Lightbox source → embed URL + type.
	 *
	 * @param string $url URL.
	 * @return array{0:string,1:string} [type, url]
	 */
	public static function toaew_embed( $url ) {
		$url = trim( (string) $url );
		if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,15})~', $url, $m ) ) {
			return array( 'iframe', 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0' );
		}
		if ( preg_match( '~vimeo\.com/(?:video/)?(\d{5,12})~', $url, $m ) ) {
			return array( 'iframe', 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&dnt=1' );
		}
		return array( '' === $url ? '' : 'video', $url );
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s        = $this->get_settings_for_display();
		$video    = $this->toaew_video_src( $s['video'] ?? array(), $s['video_url'] ?? array() );
		$mobile   = $this->toaew_video_src( $s['video_mobile'] ?? array() );
		$poster   = $this->toaew_image_url( $s['poster'] ?? array(), 'full' );
		$modes    = array( 'inherit', 'full', 'simple', 'static' );
		$config   = array(
			'tablet'       => toaew_css_choice( $s['tablet_mode'] ?? 'inherit', $modes, 'inherit' ),
			'mobile'       => toaew_css_choice( $s['mobile_mode'] ?? 'inherit', $modes, 'inherit' ),
			'end'          => toaew_css_choice( $s['end_state'] ?? 'stay', array( 'stay', 'shrink' ), 'stay' ),
			'ease'         => toaew_css_choice( $s['easing'] ?? 'out', array( 'linear', 'out', 'inout' ), 'out' ),
			'scrub'        => 'yes' === ( $s['scrub'] ?? '' ),
			'mobileScrub'  => 'yes' === ( $s['mobile_scrub'] ?? '' ),
			'posterMobile' => 'yes' === ( $s['mobile_poster_only'] ?? '' ),
			'overlayAt'    => max( 0, min( 95, (float) ( $s['overlay_at']['size'] ?? 70 ) ) ) / 100,
			'src'          => $video ? esc_url_raw( $video ) : '',
			'srcMobile'    => $mobile ? esc_url_raw( $mobile ) : '',
		);
		$watch    = trim( (string) ( $s['watch_text'] ?? '' ) );
		$embed    = '' !== $watch ? self::toaew_embed( $s['watch_url']['url'] ?? '' ) : array( '', '' );
		$h_tag    = toaew_heading_tag( $s['heading_tag'] ?? 'h2', 'h2' );
		$o_tag    = toaew_heading_tag( $s['overlay_tag'] ?? 'h3', 'h3' );
		$shade    = toaew_css_choice( $s['shade_mode'] ?? 'overlay', array( 'overlay', 'always', 'never' ), 'overlay' );
		$has_over = ! empty( $s['overlay_heading'] ) || ! empty( $s['overlay_text'] ) || ! empty( $s['overlay_button'] );
		$uid      = 'toaew-svid-' . $this->get_id();

		if ( ! empty( $s['overlay_button'] ) && ! empty( $s['overlay_link']['url'] ) ) {
			$this->add_link_attributes( 'overlay_link', $s['overlay_link'] );
		}
		?>
		<div class="toaew-svid toaew-svid--shade-<?php echo esc_attr( $shade ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-mode="full">
			<div class="toaew-svid__sticky">
				<?php if ( ! empty( $s['heading'] ) || ! empty( $s['subheading'] ) ) : ?>
					<div class="toaew-svid__head">
						<?php if ( ! empty( $s['subheading'] ) ) : ?>
							<p class="toaew-svid__sub"><?php echo esc_html( $s['subheading'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $s['heading'] ) ) : ?>
							<<?php echo esc_html( $h_tag ); ?> class="toaew-svid__heading"><?php echo nl2br( esc_html( $s['heading'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before nl2br. ?></<?php echo esc_html( $h_tag ); ?>>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $s['split_left'] ) ) : ?>
					<span class="toaew-svid__split toaew-svid__split--left" aria-hidden="true"><?php echo esc_html( $s['split_left'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $s['split_right'] ) ) : ?>
					<span class="toaew-svid__split toaew-svid__split--right" aria-hidden="true"><?php echo esc_html( $s['split_right'] ); ?></span>
				<?php endif; ?>
				<?php if ( ! empty( $s['split_left'] ) || ! empty( $s['split_right'] ) ) : ?>
					<span class="screen-reader-text toaew-svid__sr"><?php echo esc_html( trim( ( $s['split_left'] ?? '' ) . ' ' . ( $s['split_right'] ?? '' ) ) ); ?></span>
				<?php endif; ?>

				<div class="toaew-svid__frame" id="<?php echo esc_attr( $uid ); ?>">
					<?php if ( '' !== $video ) : ?>
						<video class="toaew-svid__media" muted loop playsinline preload="metadata"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> aria-hidden="true"></video>
					<?php elseif ( $poster ) : ?>
						<img class="toaew-svid__media" src="<?php echo esc_url( $poster ); ?>" alt="" decoding="async">
					<?php else : ?>
						<span class="toaew-svid__media toaew-svid__media--empty"></span>
					<?php endif; ?>
					<span class="toaew-svid__shade" aria-hidden="true"></span>

					<?php if ( $has_over ) : ?>
						<div class="toaew-svid__overlay">
							<div class="toaew-svid__o-inner">
								<?php if ( ! empty( $s['overlay_heading'] ) ) : ?>
									<<?php echo esc_html( $o_tag ); ?> class="toaew-svid__o-heading"><?php echo esc_html( $s['overlay_heading'] ); ?></<?php echo esc_html( $o_tag ); ?>>
								<?php endif; ?>
								<?php if ( ! empty( $s['overlay_text'] ) ) : ?>
									<p class="toaew-svid__o-text"><?php echo esc_html( $s['overlay_text'] ); ?></p>
								<?php endif; ?>
								<?php if ( ! empty( $s['overlay_button'] ) ) : ?>
									<?php if ( ! empty( $s['overlay_link']['url'] ) ) : ?>
										<a class="toaew-svid__btn" <?php $this->print_render_attribute_string( 'overlay_link' ); ?>><?php echo esc_html( $s['overlay_button'] ); ?></a>
									<?php else : ?>
										<span class="toaew-svid__btn"><?php echo esc_html( $s['overlay_button'] ); ?></span>
									<?php endif; ?>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="toaew-svid__chips">
						<?php if ( '' !== $video ) : ?>
							<button type="button" class="toaew-svid__chip toaew-svid__play" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-label="<?php esc_attr_e( 'Pause video', 'techoven-aew' ); ?>" data-play="<?php esc_attr_e( 'Play video', 'techoven-aew' ); ?>" data-pause="<?php esc_attr_e( 'Pause video', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path class="toaew-svid__i-pause" d="M8 5h3v14H8zM13 5h3v14h-3z"/><path class="toaew-svid__i-play" d="M8 5l11 7-11 7z"/></svg></button>
						<?php endif; ?>
						<?php if ( '' !== $video && 'yes' === ( $s['sound_button'] ?? '' ) ) : ?>
							<button type="button" class="toaew-svid__chip toaew-svid__sound" aria-pressed="false" aria-label="<?php esc_attr_e( 'Sound', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 9v6h4l5 4V5L8 9z"/><path class="toaew-svid__i-off" d="M16 9l5 6M21 9l-5 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path class="toaew-svid__i-on" d="M16 8.5a5 5 0 010 7M18.5 6a8.5 8.5 0 010 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
						<?php endif; ?>
						<?php if ( '' !== $watch && '' !== $embed[1] ) : ?>
							<button type="button" class="toaew-svid__btn toaew-svid__watch" data-type="<?php echo esc_attr( $embed[0] ); ?>" data-src="<?php echo esc_url( $embed[1] ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 5l11 7-11 7z"/></svg><?php echo esc_html( $watch ); ?></button>
						<?php endif; ?>
					</div>
				</div>
			</div>
			<?php if ( '' !== $watch && '' !== $embed[1] ) : ?>
				<dialog class="toaew-svid__dialog" aria-label="<?php echo esc_attr( $watch ); ?>">
					<button type="button" class="toaew-svid__close" aria-label="<?php esc_attr_e( 'Close', 'techoven-aew' ); ?>">&times;</button>
					<div class="toaew-svid__player"></div>
				</dialog>
			<?php endif; ?>
		</div>
		<?php
	}
}
