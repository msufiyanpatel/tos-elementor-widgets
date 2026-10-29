<?php
/**
 * Widget: TOS Scroll Image Sequence
 *
 * Apple-style frame-by-frame animation scrubbed by page scroll. Frames are
 * drawn on a <canvas> inside a pinned (sticky) stage and preloaded
 * progressively (coarse frames first, then the gaps) so scrubbing works
 * before every frame has downloaded.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image Sequence widget.
 */
class TOAEW_Widget_Image_Sequence extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'image-sequence';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-image-sequence';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Scroll Image Sequence', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-video-playlist';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'sequence', 'frames', 'scroll', 'apple', 'canvas', 'scrub', 'techoven', 'tos', 'image' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_frames',
			array(
				'label' => esc_html__( 'Frames', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Frame Source', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'gallery',
				'options' => array(
					'gallery' => esc_html__( 'Media Library (gallery)', 'techoven-aew' ),
					'pattern' => esc_html__( 'Numbered URL pattern', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'frames',
			array(
				'label'       => esc_html__( 'Frames', 'techoven-aew' ),
				'description' => esc_html__( 'Select all frames; they play in gallery order. Export the same size for every frame (JPG/WebP, ~1600px wide).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::GALLERY,
				'default'     => array(),
				'condition'   => array( 'source' => 'gallery' ),
			)
		);

		$this->add_control(
			'pattern',
			array(
				'label'       => esc_html__( 'URL Pattern', 'techoven-aew' ),
				'description' => esc_html__( 'Use # characters for the frame number; their count sets the zero padding. Example: https://example.com/frames/frame_####.webp', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => 'https://example.com/frames/frame_####.webp',
				'condition'   => array( 'source' => 'pattern' ),
			)
		);

		$this->add_control(
			'pattern_start',
			array(
				'label'     => esc_html__( 'First Frame Number', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1,
				'min'       => 0,
				'condition' => array( 'source' => 'pattern' ),
			)
		);

		$this->add_control(
			'pattern_end',
			array(
				'label'     => esc_html__( 'Last Frame Number', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 120,
				'min'       => 1,
				'max'       => 1000,
				'condition' => array( 'source' => 'pattern' ),
			)
		);

		$this->add_control(
			'mobile_step',
			array(
				'label'       => esc_html__( 'Phones: Use Every Nth Frame', 'techoven-aew' ),
				'description' => esc_html__( 'Halves download size and memory on phones at 2. Set 1 to use every frame.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 2,
				'min'         => 1,
				'max'         => 6,
			)
		);

		$this->add_control(
			'desktop_step',
			array(
				'label'       => esc_html__( 'Desktop: Use Every Nth Frame', 'techoven-aew' ),
				'description' => esc_html__( 'For long sequences (150+ frames) set 2 to halve download size and memory. Every frame stays in memory while the page is open, so aim for under ~150 frames of ~1600px.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 1,
				'min'         => 1,
				'max'         => 6,
			)
		);

		$this->add_control(
			'alt_text',
			array(
				'label'       => esc_html__( 'Accessible Description', 'techoven-aew' ),
				'description' => esc_html__( 'Describes the animation for screen readers.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Product rotating as you scroll', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_scroll',
			array(
				'label' => esc_html__( 'Scroll', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'scroll_length',
			array(
				'label'       => esc_html__( 'Scroll Length', 'techoven-aew' ),
				'description' => esc_html__( 'How far visitors scroll to play the whole sequence (in viewport heights).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 1, 'max' => 10, 'step' => 0.5 ) ),
				'default'     => array( 'size' => 3 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-iseq' => '--toaew-iseq-length: {{SIZE}};',
				),
			)
		);

		$this->add_responsive_control(
			'stage_height',
			array(
				'label'      => esc_html__( 'Stage Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'vh', 'px' ),
				'range'      => array(
					'vh' => array( 'min' => 30, 'max' => 100 ),
					'px' => array( 'min' => 200, 'max' => 1200 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 100 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-iseq' => '--toaew-iseq-stage-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sticky_top',
			array(
				'label'      => esc_html__( 'Sticky Offset From Top', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 300 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-iseq' => '--toaew-iseq-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'fit',
			array(
				'label'   => esc_html__( 'Frame Fit', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => array(
					'cover'   => esc_html__( 'Cover (crop to fill)', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain (show whole frame)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'reduced_motion_frame',
			array(
				'label'       => esc_html__( 'Reduced Motion: Show', 'techoven-aew' ),
				'description' => esc_html__( 'Visitors who prefer reduced motion see one still frame without pinning.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'last',
				'options'     => array(
					'first' => esc_html__( 'First frame', 'techoven-aew' ),
					'last'  => esc_html__( 'Last frame', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_captions',
			array(
				'label' => esc_html__( 'Captions', 'techoven-aew' ),
			)
		);

		$captions = new \Elementor\Repeater();

		$captions->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Caption heading', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$captions->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => '',
				'dynamic' => array( 'active' => true ),
			)
		);

		$captions->add_control(
			'start',
			array(
				'label'   => esc_html__( 'Show From (%)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'default' => array( 'size' => 10 ),
			)
		);

		$captions->add_control(
			'end',
			array(
				'label'   => esc_html__( 'Hide After (%)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'default' => array( 'size' => 40 ),
			)
		);

		$captions->add_control(
			'position',
			array(
				'label'   => esc_html__( 'Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'center-left',
				'options' => array(
					'top-left'      => esc_html__( 'Top left', 'techoven-aew' ),
					'top-center'    => esc_html__( 'Top center', 'techoven-aew' ),
					'center-left'   => esc_html__( 'Center left', 'techoven-aew' ),
					'center'        => esc_html__( 'Center', 'techoven-aew' ),
					'center-right'  => esc_html__( 'Center right', 'techoven-aew' ),
					'bottom-left'   => esc_html__( 'Bottom left', 'techoven-aew' ),
					'bottom-center' => esc_html__( 'Bottom center', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'captions',
			array(
				'label'       => esc_html__( 'Captions', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $captions->get_controls(),
				'title_field' => '{{ heading }}',
				'default'     => array(),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Style', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'stage_bg',
			array(
				'label'     => esc_html__( 'Stage Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => array(
					'{{WRAPPER}} .toaew-iseq' => '--toaew-iseq-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Caption Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-iseq' => '--toaew-iseq-caption: {{VALUE}};',
					'{{WRAPPER}} .toaew-iseq__caption-heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_heading_typography',
				'label'    => esc_html__( 'Caption Heading', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-iseq__caption-heading',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_text_typography',
				'label'    => esc_html__( 'Caption Text', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-iseq__caption-text',
			)
		);

		$this->add_control(
			'show_progress',
			array(
				'label'        => esc_html__( 'Loading Indicator', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'stage' => array( 'type' => 'box', 'label' => esc_html__( 'Frame', 'techoven-aew' ), 'selector' => '.toaew-iseq__stage' ),
				'caption' => array( 'type' => 'box', 'label' => esc_html__( 'Caption Box', 'techoven-aew' ), 'selector' => '.toaew-iseq__caption', 'width' => true ),
				'heading' => array( 'type' => 'text', 'label' => esc_html__( 'Caption Heading', 'techoven-aew' ), 'selector' => '.toaew-iseq__caption-heading', 'align' => true ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Caption Text', 'techoven-aew' ), 'selector' => '.toaew-iseq__caption-text', 'align' => true ),
			)
		);
	}

	/**
	 * Build the frame URL list from settings.
	 *
	 * @param array $settings Settings.
	 * @return string[]
	 */
	private function toaew_frames( array $settings ) {
		$frames = array();

		if ( 'pattern' === ( $settings['source'] ?? 'gallery' ) ) {
			$pattern = isset( $settings['pattern'] ) ? trim( (string) $settings['pattern'] ) : '';

			if ( '' === $pattern || ! preg_match( '/#+/', $pattern, $match ) ) {
				return $frames;
			}

			$start = max( 0, (int) ( $settings['pattern_start'] ?? 1 ) );
			$end   = min( $start + 1000, max( $start, (int) ( $settings['pattern_end'] ?? 120 ) ) );
			$pad   = strlen( $match[0] );

			for ( $i = $start; $i <= $end; $i++ ) {
				$url = preg_replace( '/#+/', str_pad( (string) $i, $pad, '0', STR_PAD_LEFT ), $pattern, 1 );
				$url = esc_url_raw( $url );

				if ( '' !== $url ) {
					$frames[] = $url;
				}
			}

			return $frames;
		}

		if ( ! empty( $settings['frames'] ) && is_array( $settings['frames'] ) ) {
			foreach ( $settings['frames'] as $frame ) {
				$url = $this->toaew_image_url( $frame, 'full' );

				if ( '' !== $url ) {
					$frames[] = esc_url_raw( $url );
				}
			}
		}

		return $frames;
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$frames   = $this->toaew_frames( $settings );

		if ( empty( $frames ) ) {
			if ( $this->toaew_is_edit_mode() ) {
				echo '<div class="toaew-iseq__empty">' . esc_html__( 'Add frames (gallery or URL pattern) to build the scroll sequence.', 'techoven-aew' ) . '</div>';
			}
			return;
		}

		$config = array(
			'frames'     => $frames,
			'fit'        => toaew_css_choice( $settings['fit'] ?? 'cover', array( 'cover', 'contain' ), 'cover' ),
			'mobileStep' => max( 1, min( 6, (int) ( $settings['mobile_step'] ?? 2 ) ) ),
			'desktopStep' => max( 1, min( 6, (int) ( $settings['desktop_step'] ?? 1 ) ) ),
			'reduced'    => toaew_css_choice( $settings['reduced_motion_frame'] ?? 'last', array( 'first', 'last' ), 'last' ),
		);

		$captions = ! empty( $settings['captions'] ) && is_array( $settings['captions'] ) ? $settings['captions'] : array();
		?>
		<div class="toaew-iseq" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<div class="toaew-iseq__stage">
				<canvas class="toaew-iseq__canvas" role="img" aria-label="<?php echo esc_attr( $settings['alt_text'] ?? '' ); ?>"></canvas>
				<?php if ( 'yes' === ( $settings['show_progress'] ?? 'yes' ) ) : ?>
					<div class="toaew-iseq__loader" aria-hidden="true"><span class="toaew-iseq__loader-bar"></span></div>
				<?php endif; ?>
				<?php foreach ( $captions as $caption ) : ?>
					<?php
					$start    = max( 0, min( 100, $this->toaew_size( $caption['start'] ?? null, 10 ) ) );
					$end      = max( $start, min( 100, $this->toaew_size( $caption['end'] ?? null, 40 ) ) );
					$position = toaew_css_choice( $caption['position'] ?? 'center-left', array( 'top-left', 'top-center', 'center-left', 'center', 'center-right', 'bottom-left', 'bottom-center' ), 'center-left' );
					?>
					<div class="toaew-iseq__caption toaew-iseq__caption--<?php echo esc_attr( $position ); ?>" data-start="<?php echo esc_attr( (string) ( $start / 100 ) ); ?>" data-end="<?php echo esc_attr( (string) ( $end / 100 ) ); ?>">
						<?php if ( ! empty( $caption['heading'] ) ) : ?>
							<p class="toaew-iseq__caption-heading"><?php echo esc_html( $caption['heading'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $caption['text'] ) ) : ?>
							<p class="toaew-iseq__caption-text"><?php echo esc_html( $caption['text'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
