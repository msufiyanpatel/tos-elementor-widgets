<?php
/**
 * Widget: TOS Image Hotspots
 *
 * Pins positioned on an image (per-breakpoint X/Y) open accessible
 * popovers with title, text, image and link. Optional guided-tour mode adds
 * Next / Previous navigation through the hotspots in order.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image Hotspots widget.
 */
class TOAEW_Widget_Image_Hotspots extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'image-hotspots';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'marker_active' => 'accent',
		'pop_title' => 'primary',
		'pop_text' => 'text',
		'pop_link' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-image-hotspots';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Image Hotspots', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-hotspot';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'hotspot', 'pins', 'tooltip', 'tour', 'map', 'product', 'techoven', 'tos', 'image', 'hotspots' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_image',
			array(
				'label' => esc_html__( 'Image', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_spots',
			array(
				'label' => esc_html__( 'Hotspots', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_responsive_control(
			'x',
			array(
				'label'      => esc_html__( 'Horizontal Position (%)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100, 'step' => 0.5 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'left: {{SIZE}}%;',
				),
			)
		);

		$repeater->add_responsive_control(
			'y',
			array(
				'label'      => esc_html__( 'Vertical Position (%)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 0, 'max' => 100, 'step' => 0.5 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => 'top: {{SIZE}}%;',
				),
			)
		);

		$repeater->add_control(
			'marker',
			array(
				'label'   => esc_html__( 'Marker', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'plus',
				'options' => array(
					'plus'   => esc_html__( 'Plus', 'techoven-aew' ),
					'number' => esc_html__( 'Number', 'techoven-aew' ),
					'dot'    => esc_html__( 'Dot', 'techoven-aew' ),
					'icon'   => esc_html__( 'Icon', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'     => esc_html__( 'Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-star',
					'library' => 'fa-solid',
				),
				'condition' => array( 'marker' => 'icon' ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Hotspot title', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Short description for this point.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'card_image',
			array(
				'label'   => esc_html__( 'Popover Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'link_text',
			array(
				'label'   => esc_html__( 'Link Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'     => esc_html__( 'Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'link_text!' => '' ),
			)
		);

		$repeater->add_control(
			'placement',
			array(
				'label'   => esc_html__( 'Popover Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'auto',
				'options' => array(
					'auto'   => esc_html__( 'Auto', 'techoven-aew' ),
					'top'    => esc_html__( 'Top', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left'   => esc_html__( 'Left', 'techoven-aew' ),
					'right'  => esc_html__( 'Right', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'spots',
			array(
				'label'       => esc_html__( 'Hotspots', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => array(
					array(
						'x'     => array( 'unit' => '%', 'size' => 28 ),
						'y'     => array( 'unit' => '%', 'size' => 38 ),
						'title' => esc_html__( 'Premium materials', 'techoven-aew' ),
					),
					array(
						'x'     => array( 'unit' => '%', 'size' => 62 ),
						'y'     => array( 'unit' => '%', 'size' => 55 ),
						'title' => esc_html__( 'Smart controls', 'techoven-aew' ),
					),
					array(
						'x'     => array( 'unit' => '%', 'size' => 80 ),
						'y'     => array( 'unit' => '%', 'size' => 28 ),
						'title' => esc_html__( 'All-day battery', 'techoven-aew' ),
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_behaviour',
			array(
				'label' => esc_html__( 'Behaviour', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'trigger',
			array(
				'label'   => esc_html__( 'Open On', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'click',
				'options' => array(
					'click' => esc_html__( 'Click / tap', 'techoven-aew' ),
					'hover' => esc_html__( 'Hover (click on touch)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'tour',
			array(
				'label'        => esc_html__( 'Guided Tour', 'techoven-aew' ),
				'description'  => esc_html__( 'Adds Previous / Next buttons to each popover and a "Start tour" button.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'tour_label',
			array(
				'label'     => esc_html__( 'Start Tour Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Take the tour', 'techoven-aew' ),
				'condition' => array( 'tour' => 'yes' ),
			)
		);

		$this->add_control(
			'pulse',
			array(
				'label'        => esc_html__( 'Pulse Animation', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_marker',
			array(
				'label' => esc_html__( 'Markers', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'marker_size',
			array(
				'label'      => esc_html__( 'Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 14, 'max' => 64 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 32 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hs' => '--toaew-hs-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_color( 'marker_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-hs-bg', '{{WRAPPER}} .toaew-hs', '#ffffff' );
		$this->toaew_color( 'marker_color', esc_html__( 'Icon / Number', 'techoven-aew' ), '--toaew-hs-color', '{{WRAPPER}} .toaew-hs', '#111827' );
		$this->toaew_color( 'marker_active', esc_html__( 'Active Background', 'techoven-aew' ), '--toaew-hs-active', '{{WRAPPER}} .toaew-hs', '#4f46e5' );
		$this->toaew_color( 'pulse_color', esc_html__( 'Pulse Color', 'techoven-aew' ), '--toaew-hs-pulse', '{{WRAPPER}} .toaew-hs', 'rgba(255,255,255,0.7)' );

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_popover',
			array(
				'label' => esc_html__( 'Popover', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'popover_width',
			array(
				'label'      => esc_html__( 'Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 160, 'max' => 420 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 260 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hs' => '--toaew-hs-pop-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_color( 'pop_bg', esc_html__( 'Background', 'techoven-aew' ), '--toaew-hs-pop-bg', '{{WRAPPER}} .toaew-hs', '#ffffff' );
		$this->toaew_color( 'pop_title', esc_html__( 'Title Color', 'techoven-aew' ), '--toaew-hs-pop-title', '{{WRAPPER}} .toaew-hs', '#111827' );
		$this->toaew_color( 'pop_text', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-hs-pop-text', '{{WRAPPER}} .toaew-hs', '#4b5563' );
		$this->toaew_color( 'pop_link', esc_html__( 'Link / Button Color', 'techoven-aew' ), '--toaew-hs-pop-link', '{{WRAPPER}} .toaew-hs', '#4f46e5' );
		$this->toaew_typography( 'pop_title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-hs__pop-title' );
		$this->toaew_typography( 'pop_text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-hs__pop-text' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'stage' => array( 'type' => 'box', 'label' => esc_html__( 'Image Frame', 'techoven-aew' ), 'selector' => '.toaew-hs__stage' ),
				'img' => array( 'type' => 'image', 'label' => esc_html__( 'Image', 'techoven-aew' ), 'selector' => '.toaew-hs__img', 'size' => false ),
				'marker' => array( 'type' => 'icon', 'label' => esc_html__( 'Markers', 'techoven-aew' ), 'selector' => '.toaew-hs__marker' ),
				'pop' => array( 'type' => 'box', 'label' => esc_html__( 'Popup', 'techoven-aew' ), 'selector' => '.toaew-hs__pop', 'width' => true ),
				'poptitle' => array( 'type' => 'text', 'label' => esc_html__( 'Popup Title', 'techoven-aew' ), 'selector' => '.toaew-hs__pop-title', 'typo' => false ),
				'poptext' => array( 'type' => 'text', 'label' => esc_html__( 'Popup Text', 'techoven-aew' ), 'selector' => '.toaew-hs__pop-text', 'typo' => false ),
				'popimg' => array( 'type' => 'image', 'label' => esc_html__( 'Popup Image', 'techoven-aew' ), 'selector' => '.toaew-hs__pop-img' ),
				'tour' => array( 'type' => 'button', 'label' => esc_html__( 'Tour Buttons', 'techoven-aew' ), 'selector' => '.toaew-hs__tour-btn, .toaew-hs__tour-start' ),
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
		$spots    = ! empty( $settings['spots'] ) && is_array( $settings['spots'] ) ? $settings['spots'] : array();
		$image    = $this->toaew_image_html( $settings['image'] ?? array(), 'full', array( 'class' => 'toaew-hs__img' ) );

		if ( '' === $image ) {
			return;
		}

		$uid     = $this->get_id();
		$tour    = 'yes' === ( $settings['tour'] ?? '' ) && count( $spots ) > 1;
		$trigger = toaew_css_choice( $settings['trigger'] ?? 'click', array( 'click', 'hover' ), 'click' );
		$classes = 'toaew-hs' . ( 'yes' === ( $settings['pulse'] ?? 'yes' ) ? ' toaew-hs--pulse' : '' );
		$total   = count( $spots );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" data-trigger="<?php echo esc_attr( $trigger ); ?>">
			<div class="toaew-hs__stage">
				<?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?>

				<?php foreach ( $spots as $index => $spot ) : ?>
					<?php
					$pop_id    = 'toaew-hs-' . $uid . '-' . $index;
					$marker    = toaew_css_choice( $spot['marker'] ?? 'plus', array( 'plus', 'number', 'dot', 'icon' ), 'plus' );
					$placement = toaew_css_choice( $spot['placement'] ?? 'auto', array( 'auto', 'top', 'bottom', 'left', 'right' ), 'auto' );
					$item      = 'toaew-hs__spot elementor-repeater-item-' . sanitize_html_class( $spot['_id'] ?? (string) $index );
					?>
					<div class="<?php echo esc_attr( $item ); ?>" data-placement="<?php echo esc_attr( $placement ); ?>">
						<button type="button" class="toaew-hs__marker toaew-hs__marker--<?php echo esc_attr( $marker ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $pop_id ); ?>">
							<span class="screen-reader-text toaew-hs__sr"><?php echo esc_html( $spot['title'] ?? '' ); ?></span>
							<span class="toaew-hs__marker-inner" aria-hidden="true">
								<?php
								if ( 'number' === $marker ) {
									echo esc_html( (string) ( $index + 1 ) );
								} elseif ( 'icon' === $marker && ! empty( $spot['icon']['value'] ) ) {
									\Elementor\Icons_Manager::render_icon( $spot['icon'], array( 'aria-hidden' => 'true' ) );
								}
								?>
							</span>
						</button>
						<div class="toaew-hs__pop" id="<?php echo esc_attr( $pop_id ); ?>" role="dialog" aria-label="<?php echo esc_attr( $spot['title'] ?? '' ); ?>" hidden>
							<?php
							$card_img = $this->toaew_image_html( $spot['card_image'] ?? array(), 'medium_large', array( 'class' => 'toaew-hs__pop-img' ) );
							if ( '' !== $card_img ) {
								echo $card_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html().
							}
							?>
							<?php if ( ! empty( $spot['title'] ) ) : ?>
								<p class="toaew-hs__pop-title"><?php echo esc_html( $spot['title'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $spot['text'] ) ) : ?>
								<p class="toaew-hs__pop-text"><?php echo esc_html( $spot['text'] ); ?></p>
							<?php endif; ?>
							<?php $this->toaew_render_button( 'link_' . $index, $spot['link_text'] ?? '', $spot['link'] ?? array(), 'toaew-hs__pop-link' ); ?>
							<?php if ( $tour ) : ?>
								<div class="toaew-hs__tour-nav">
									<button type="button" class="toaew-hs__tour-btn" data-step="-1" <?php disabled( 0 === $index ); ?>><?php esc_html_e( 'Previous', 'techoven-aew' ); ?></button>
									<span class="toaew-hs__tour-count"><?php echo esc_html( ( $index + 1 ) . ' / ' . $total ); ?></span>
									<button type="button" class="toaew-hs__tour-btn" data-step="1"><?php echo $index === $total - 1 ? esc_html__( 'Done', 'techoven-aew' ) : esc_html__( 'Next', 'techoven-aew' ); ?></button>
								</div>
							<?php endif; ?>
							<button type="button" class="toaew-hs__close" aria-label="<?php esc_attr_e( 'Close', 'techoven-aew' ); ?>">&times;</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<?php if ( $tour ) : ?>
				<button type="button" class="toaew-hs__tour-start"><?php echo esc_html( $settings['tour_label'] ?? '' ); ?></button>
			<?php endif; ?>
		</div>
		<?php
	}
}
