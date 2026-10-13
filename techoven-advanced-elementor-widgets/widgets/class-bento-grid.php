<?php
/**
 * Widget: TOS Bento Grid
 *
 * Asymmetric card grid: every card sets its own column / row span per
 * breakpoint. Cards can be content cards or full-bleed image cards, with
 * hover effects (lift, image zoom, border glow, cursor spotlight).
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
			'link',
			array(
				'label'       => esc_html__( 'Card Link', 'techoven-aew' ),
				'description' => esc_html__( 'Makes the whole card clickable.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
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

		$repeater->end_controls_tab();
		$repeater->end_controls_tabs();

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => array(
					array(
						'title'    => esc_html__( 'Everything in one place', 'techoven-aew' ),
						'col_span' => array( 'size' => 2 ),
						'row_span' => array( 'size' => 2 ),
						'image'    => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
						'card_bg'  => '#EEF2FF',
					),
					array(
						'title' => esc_html__( 'Fast by default', 'techoven-aew' ),
					),
					array(
						'title' => esc_html__( 'Secure', 'techoven-aew' ),
					),
					array(
						'title'    => esc_html__( 'Works with your stack', 'techoven-aew' ),
						'col_span' => array( 'size' => 2 ),
						'card_bg'  => '#111827',
						'card_color' => '#ffffff',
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

		$this->end_controls_section();

		$this->start_controls_section(
			'section_grid',
			array(
				'label' => esc_html__( 'Grid', 'techoven-aew' ),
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
			'section_style',
			array(
				'label' => esc_html__( 'Cards', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'card_bg_default', esc_html__( 'Background', 'techoven-aew' ), '--toaew-bento-bg', '{{WRAPPER}} .toaew-bento', '#f9fafb' );
		$this->toaew_color( 'card_color_default', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-bento-color', '{{WRAPPER}} .toaew-bento', '#111827', array( '{{WRAPPER}} .toaew-bento__title' => 'color: var(--toaew-bento-card-color, {{VALUE}});' ) );
		$this->toaew_color( 'accent', esc_html__( 'Glow / Spotlight Color', 'techoven-aew' ), '--toaew-bento-accent', '{{WRAPPER}} .toaew-bento', '#6366f1' );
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

		$this->end_controls_section();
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

		$tag   = toaew_heading_tag( $settings['title_tag'] ?? 'h3', 'h3' );
		$hover = toaew_css_choice( $settings['hover'] ?? 'spotlight', array( 'none', 'lift', 'zoom', 'glow', 'spotlight' ), 'spotlight' );
		?>
		<div class="toaew-bento toaew-bento--<?php echo esc_attr( $hover ); ?>">
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php
				$variant  = toaew_css_choice( $card['variant'] ?? 'content', array( 'content', 'image' ), 'content' );
				$image    = $this->toaew_image_html( $card['image'] ?? array(), 'large', array( 'class' => 'toaew-bento__img', 'alt' => 'image' === $variant ? '' : ( $card['image']['alt'] ?? '' ) ) );
				$item     = 'toaew-bento__card toaew-bento__card--' . $variant . ( '' !== $image ? ' has-image' : '' ) . ' elementor-repeater-item-' . sanitize_html_class( $card['_id'] ?? (string) $index );
				$has_link = ! empty( $card['link']['url'] );
				$link_key = 'card_link_' . $index;

				if ( $has_link ) {
					$this->add_link_attributes( $link_key, $card['link'] );
					$this->add_render_attribute( $link_key, 'class', 'toaew-bento__link' );
				}
				?>
				<article class="<?php echo esc_attr( $item ); ?>">
					<?php if ( '' !== $image ) : ?>
						<div class="toaew-bento__media"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
					<?php endif; ?>
					<div class="toaew-bento__content">
						<?php if ( ! empty( $card['icon']['value'] ) ) : ?>
							<span class="toaew-bento__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $card['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $card['title'] ) ) : ?>
							<<?php echo esc_attr( $tag ); ?> class="toaew-bento__title">
								<?php if ( $has_link ) : ?>
									<a <?php $this->print_render_attribute_string( $link_key ); ?>><?php echo esc_html( $card['title'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $card['title'] ); ?>
								<?php endif; ?>
							</<?php echo esc_attr( $tag ); ?>>
						<?php endif; ?>
						<?php if ( ! empty( $card['text'] ) ) : ?>
							<p class="toaew-bento__text"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
