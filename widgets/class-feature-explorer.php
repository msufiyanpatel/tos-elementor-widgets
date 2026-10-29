<?php
/**
 * Widget: TOS Feature Accordion
 *
 * Accordion-style feature list beside a media panel that cross-fades to the
 * active feature. Optional autoplay with a progress bar on the active item
 * (pauses on hover / focus, stops once the visitor picks a feature).
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Feature Explorer widget.
 */
class TOAEW_Widget_Feature_Explorer extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'feature-explorer';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'accent' => 'accent',
		'title_color' => 'primary',
		'text_color' => 'text',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-feature-explorer';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Feature Accordion', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-accordion';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'features', 'accordion', 'tabs', 'explorer', 'autoplay', 'showcase', 'techoven', 'tos', 'feature' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Features', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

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
				'default'     => esc_html__( 'Feature', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Description', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Explain what this feature does and why it matters.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'   => esc_html__( 'Link Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$repeater->add_control(
			'button_link',
			array(
				'label'     => esc_html__( 'Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'button_text!' => '' ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Features', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => array(
					array( 'title' => esc_html__( 'Real-time collaboration', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Automated workflows', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Insightful analytics', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Enterprise security', 'techoven-aew' ) ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_behaviour',
			array(
				'label' => esc_html__( 'Layout & Autoplay', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'media_side',
			array(
				'label'   => esc_html__( 'Media Side', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'right',
				'options' => array(
					'right' => esc_html__( 'Right', 'techoven-aew' ),
					'left'  => esc_html__( 'Left', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'duration',
			array(
				'label'     => esc_html__( 'Seconds Per Feature', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 6,
				'min'       => 2,
				'max'       => 30,
				'condition' => array( 'autoplay' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'media_width',
			array(
				'label'      => esc_html__( 'Media Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 30, 'max' => 70 ) ),
				'default'    => array( 'unit' => '%', 'size' => 55 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-fx' => '--toaew-fx-media-w: {{SIZE}}%;',
				),
			)
		);

		$this->add_responsive_control(
			'media_height',
			array(
				'label'      => esc_html__( 'Media Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 200, 'max' => 900 ),
					'vh' => array( 'min' => 20, 'max' => 90 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 480 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-fx' => '--toaew-fx-media-h: {{SIZE}}{{UNIT}};',
				),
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

		$this->toaew_color( 'accent', esc_html__( 'Accent / Progress', 'techoven-aew' ), '--toaew-fx-accent', '{{WRAPPER}} .toaew-fx', '#4f46e5' );
		$this->toaew_color( 'item_bg', esc_html__( 'Active Item Background', 'techoven-aew' ), '--toaew-fx-active-bg', '{{WRAPPER}} .toaew-fx', '#f5f5ff' );
		$this->toaew_color( 'title_color', esc_html__( 'Title Color', 'techoven-aew' ), '--toaew-fx-title', '{{WRAPPER}} .toaew-fx', '#111827' );
		$this->toaew_color( 'text_color', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-fx-text', '{{WRAPPER}} .toaew-fx', '#4b5563' );
		$this->toaew_color( 'divider', esc_html__( 'Divider / Track', 'techoven-aew' ), '--toaew-fx-track', '{{WRAPPER}} .toaew-fx', '#e5e7eb' );
		$this->toaew_color( 'media_bg', esc_html__( 'Media Background', 'techoven-aew' ), '--toaew-fx-media-bg', '{{WRAPPER}} .toaew-fx', '#f3f4f6' );

		$this->add_control(
			'media_radius',
			array(
				'label'      => esc_html__( 'Media Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 20 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-fx' => '--toaew-fx-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-fx__title' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-fx__text' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'Items', 'techoven-aew' ), 'selector' => '.toaew-fx__item', 'active' => '.toaew-fx__item.is-active' ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Item Icon', 'techoven-aew' ), 'selector' => '.toaew-fx__icon', 'hover' => '.toaew-fx__item:hover .toaew-fx__icon' ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Item Title', 'techoven-aew' ), 'selector' => '.toaew-fx__title', 'typo' => false, 'hover' => '.toaew-fx__item:hover .toaew-fx__title', 'active' => '.toaew-fx__item.is-active .toaew-fx__title' ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Item Text', 'techoven-aew' ), 'selector' => '.toaew-fx__text', 'typo' => false ),
				'frame' => array( 'type' => 'box', 'label' => esc_html__( 'Media Frame', 'techoven-aew' ), 'selector' => '.toaew-fx__frame' ),
				'media' => array( 'type' => 'image', 'label' => esc_html__( 'Media', 'techoven-aew' ), 'selector' => '.toaew-fx__media img, .toaew-fx__inline-media img', 'size' => false ),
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
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : array();

		if ( empty( $items ) ) {
			return;
		}

		$uid      = $this->get_id();
		$side     = toaew_css_choice( $settings['media_side'] ?? 'right', array( 'left', 'right' ), 'right' );
		$autoplay = 'yes' === ( $settings['autoplay'] ?? 'yes' ) && count( $items ) > 1 ? max( 2, min( 30, (int) ( $settings['duration'] ?? 6 ) ) ) * 1000 : 0;
		?>
		<div class="toaew-fx toaew-fx--media-<?php echo esc_attr( $side ); ?>" data-autoplay="<?php echo esc_attr( (string) $autoplay ); ?>" style="<?php echo esc_attr( '--toaew-fx-duration:' . $autoplay . 'ms' ); ?>">
			<div class="toaew-fx__list">
				<?php foreach ( $items as $index => $item ) : ?>
					<?php
					$active    = 0 === $index;
					$region_id = 'toaew-fx-' . $uid . '-' . $index;
					$inline    = $this->toaew_image_html( $item['image'] ?? array(), 'large', array( 'alt' => ! empty( $item['image']['alt'] ) ? $item['image']['alt'] : ( $item['title'] ?? '' ) ) );
					?>
					<div class="toaew-fx__item<?php echo $active ? ' is-active' : ''; ?>">
						<button type="button" class="toaew-fx__head" aria-expanded="<?php echo $active ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $region_id ); ?>">
							<?php if ( ! empty( $item['icon']['value'] ) ) : ?>
								<span class="toaew-fx__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $item['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
							<?php endif; ?>
							<span class="toaew-fx__title"><?php echo esc_html( $item['title'] ?? '' ); ?></span>
						</button>
						<div class="toaew-fx__body" id="<?php echo esc_attr( $region_id ); ?>" role="region" aria-label="<?php echo esc_attr( $item['title'] ?? '' ); ?>">
							<div class="toaew-fx__body-inner">
								<?php if ( ! empty( $item['text'] ) ) : ?>
									<p class="toaew-fx__text"><?php echo esc_html( $item['text'] ); ?></p>
								<?php endif; ?>
								<?php $this->toaew_render_button( 'btn_' . $index, $item['button_text'] ?? '', $item['button_link'] ?? array(), 'toaew-fx__link' ); ?>
								<?php if ( '' !== $inline ) : ?>
									<div class="toaew-fx__inline-media"><?php echo $inline; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
								<?php endif; ?>
							</div>
						</div>
						<span class="toaew-fx__progress" aria-hidden="true"><span class="toaew-fx__bar"></span></span>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="toaew-fx__media" aria-hidden="true">
				<?php foreach ( $items as $index => $item ) : ?>
					<div class="toaew-fx__frame<?php echo 0 === $index ? ' is-active' : ''; ?>">
						<?php echo $this->toaew_image_html( $item['image'] ?? array(), 'large', array( 'alt' => '', 'loading' => 0 === $index ? 'eager' : 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
