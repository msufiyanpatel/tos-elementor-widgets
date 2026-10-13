<?php
/**
 * Widget: TOS Scroll Timeline
 *
 * Vertical timeline whose line fills as the page scrolls; each milestone
 * activates (marker + card reveal) when the fill reaches it.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Scroll Timeline widget.
 */
class TOAEW_Widget_Scroll_Timeline extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'scroll-timeline';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'fill_color' => 'accent',
		'date_color' => 'accent',
		'title_color' => 'primary',
		'text_color' => 'text',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-scroll-timeline';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Scroll Timeline', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-time-line';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'timeline', 'history', 'roadmap', 'milestones', 'scroll', 'techoven', 'tos' );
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
				'label' => esc_html__( 'Milestones', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'date',
			array(
				'label'   => esc_html__( 'Date / Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '2026',
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Milestone', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'What happened at this point and why it mattered.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Marker Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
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

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Milestones', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ date }} — {{ title }}',
				'default'     => array(
					array(
						'date'  => '2021',
						'title' => esc_html__( 'Founded', 'techoven-aew' ),
					),
					array(
						'date'  => '2022',
						'title' => esc_html__( 'First 1,000 customers', 'techoven-aew' ),
					),
					array(
						'date'  => '2024',
						'title' => esc_html__( 'Series A', 'techoven-aew' ),
					),
					array(
						'date'  => '2026',
						'title' => esc_html__( 'Global launch', 'techoven-aew' ),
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
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'alternate',
				'options' => array(
					'alternate' => esc_html__( 'Alternating', 'techoven-aew' ),
					'left'      => esc_html__( 'Line on left', 'techoven-aew' ),
					'right'     => esc_html__( 'Line on right', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'trigger',
			array(
				'label'       => esc_html__( 'Activation Line', 'techoven-aew' ),
				'description' => esc_html__( 'Viewport position (from top) where the line fill and milestones activate.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 20, 'max' => 90 ) ),
				'default'     => array( 'unit' => '%', 'size' => 60 ),
			)
		);

		$this->add_control(
			'reverse',
			array(
				'label'        => esc_html__( 'Reset When Scrolling Up', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_line',
			array(
				'label' => esc_html__( 'Line & Markers', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'line_color',
			array(
				'label'     => esc_html__( 'Track Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#e5e7eb',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-track: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'fill_color',
			array(
				'label'     => esc_html__( 'Fill Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4f46e5',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-fill: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'fill_color_2',
			array(
				'label'       => esc_html__( 'Fill Gradient End', 'techoven-aew' ),
				'description' => esc_html__( 'Optional second color for a gradient fill.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-fill-2: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Line Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 12 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 3 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-line-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'marker_size',
			array(
				'label'      => esc_html__( 'Marker Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 72 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 40 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-marker: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'marker_bg',
			array(
				'label'     => esc_html__( 'Marker Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-marker-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'marker_active_color',
			array(
				'label'     => esc_html__( 'Active Marker Icon Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-marker-active: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Cards', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-card-bg: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .toaew-stl__card',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-stl__card',
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stl__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'date_color',
			array(
				'label'     => esc_html__( 'Date Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4f46e5',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-date: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'selectors' => toaew_heading_color_selectors( '--toaew-stl-title', '{{WRAPPER}} .toaew-stl', '{{WRAPPER}} .toaew-stl__title' ),
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4b5563',
				'selectors' => array(
					'{{WRAPPER}} .toaew-stl' => '--toaew-stl-text: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'date_typography',
				'label'    => esc_html__( 'Date', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-stl__date',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-stl__title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'label'    => esc_html__( 'Text', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-stl__text',
			)
		);

		$this->end_controls_section();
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

		$tag     = toaew_heading_tag( $settings['title_tag'] ?? 'h3', 'h3' );
		$layout  = toaew_css_choice( $settings['layout'] ?? 'alternate', array( 'alternate', 'left', 'right' ), 'alternate' );
		$trigger = max( 20, min( 90, $this->toaew_size( $settings['trigger'] ?? null, 60 ) ) ) / 100;
		?>
		<div class="toaew-stl toaew-stl--<?php echo esc_attr( $layout ); ?>" data-trigger="<?php echo esc_attr( (string) $trigger ); ?>" data-reverse="<?php echo 'yes' === ( $settings['reverse'] ?? 'yes' ) ? '1' : '0'; ?>">
			<div class="toaew-stl__track" aria-hidden="true"><span class="toaew-stl__fill"></span></div>
			<ol class="toaew-stl__list">
				<?php foreach ( $items as $item ) : ?>
					<li class="toaew-stl__item">
						<span class="toaew-stl__marker" aria-hidden="true">
							<?php
							if ( ! empty( $item['icon']['value'] ) ) {
								\Elementor\Icons_Manager::render_icon( $item['icon'], array( 'aria-hidden' => 'true' ) );
							}
							?>
						</span>
						<div class="toaew-stl__card">
							<?php if ( ! empty( $item['date'] ) ) : ?>
								<span class="toaew-stl__date"><?php echo esc_html( $item['date'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $item['title'] ) ) : ?>
								<<?php echo esc_attr( $tag ); ?> class="toaew-stl__title"><?php echo esc_html( $item['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
							<?php endif; ?>
							<?php if ( ! empty( $item['text'] ) ) : ?>
								<p class="toaew-stl__text"><?php echo esc_html( $item['text'] ); ?></p>
							<?php endif; ?>
							<?php
							$image = $this->toaew_image_html( $item['image'] ?? array(), 'medium_large', array( 'class' => 'toaew-stl__img' ) );
							if ( '' !== $image ) {
								echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html().
							}
							?>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<?php
	}
}
