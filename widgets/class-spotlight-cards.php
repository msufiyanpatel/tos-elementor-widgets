<?php
/**
 * Widget: TOS Spotlight Cards
 *
 * Card grid with a glow that follows the cursor across the whole grid:
 * border highlight + soft inner light on every card near the pointer.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Spotlight Cards widget.
 */
class TOAEW_Widget_Spotlight_Cards extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'spotlight-cards';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'glow' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-spotlight-cards';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Spotlight Cards', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'spotlight', 'glow', 'cards', 'cursor', 'features', 'grid', 'techoven', 'tos' );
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

		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Icon', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-bolt',
					'library' => 'fa-solid',
				),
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
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Short supporting copy for this card.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'   => esc_html__( 'Card Link', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::URL,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => array(
					array( 'title' => esc_html__( 'Instant sync', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Offline first', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Keyboard driven', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Built-in analytics', 'techoven-aew' ) ),
					array( 'title' => esc_html__( 'Granular roles', 'techoven-aew' ) ),
					array( 'title' => __( 'API & webhooks', 'techoven-aew' ) ),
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
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-spot' => '--toaew-spot-cols: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-spot' => '--toaew-spot-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Cards & Glow', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'glow', esc_html__( 'Glow Color', 'techoven-aew' ), '--toaew-spot-glow', '{{WRAPPER}} .toaew-spot', '#8b5cf6' );

		$this->add_control(
			'glow_size',
			array(
				'label'      => esc_html__( 'Glow Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 100, 'max' => 800 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 380 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-spot' => '--toaew-spot-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'glow_strength',
			array(
				'label'     => esc_html__( 'Inner Glow Strength (%)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'   => array( 'size' => 14 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-spot' => '--toaew-spot-strength: {{SIZE}}%;',
				),
			)
		);

		$this->toaew_color( 'card_bg', esc_html__( 'Card Background', 'techoven-aew' ), '--toaew-spot-bg', '{{WRAPPER}} .toaew-spot', '#0b0b12' );
		$this->toaew_color( 'border', esc_html__( 'Border Color', 'techoven-aew' ), '--toaew-spot-border', '{{WRAPPER}} .toaew-spot', 'rgba(255,255,255,0.08)' );
		$this->toaew_color( 'icon_color', esc_html__( 'Icon Color', 'techoven-aew' ), '--toaew-spot-icon', '{{WRAPPER}} .toaew-spot', '#c4b5fd' );
		$this->toaew_color( 'title_color', esc_html__( 'Title Color', 'techoven-aew' ), '--toaew-spot-title', '{{WRAPPER}} .toaew-spot', '#ffffff', array( '{{WRAPPER}} .toaew-spot__title' => 'color: {{VALUE}};' ) );
		$this->toaew_color( 'text_color', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-spot-text', '{{WRAPPER}} .toaew-spot', 'rgba(255,255,255,0.65)' );

		$this->add_responsive_control(
			'radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-spot' => '--toaew-spot-radius: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .toaew-spot__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-spot__title' );
		$this->toaew_typography( 'text_typography', esc_html__( 'Text Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-spot__text' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-spot__card', 'height' => true ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Card Icon', 'techoven-aew' ), 'selector' => '.toaew-spot__icon', 'hover' => '.toaew-spot__card:hover .toaew-spot__icon' ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Card Title', 'techoven-aew' ), 'selector' => '.toaew-spot__title', 'typo' => false, 'align' => true, 'hover' => '.toaew-spot__card:hover .toaew-spot__title' ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Card Text', 'techoven-aew' ), 'selector' => '.toaew-spot__text', 'typo' => false, 'align' => true ),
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
		$cards    = ! empty( $settings['cards'] ) && is_array( $settings['cards'] ) ? $settings['cards'] : array();

		if ( empty( $cards ) ) {
			return;
		}

		$tag = toaew_heading_tag( $settings['title_tag'] ?? 'h3', 'h3' );
		?>
		<div class="toaew-spot">
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php
				$has_link = ! empty( $card['link']['url'] );
				$key      = 'spot_link_' . $index;
				if ( $has_link ) {
					$this->add_link_attributes( $key, $card['link'] );
					$this->add_render_attribute( $key, 'class', 'toaew-spot__link' );
				}
				?>
				<article class="toaew-spot__card">
					<?php if ( ! empty( $card['icon']['value'] ) ) : ?>
						<span class="toaew-spot__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $card['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
					<?php endif; ?>
					<?php if ( ! empty( $card['title'] ) ) : ?>
						<<?php echo esc_attr( $tag ); ?> class="toaew-spot__title">
							<?php if ( $has_link ) : ?>
								<a <?php $this->print_render_attribute_string( $key ); ?>><?php echo esc_html( $card['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $card['title'] ); ?>
							<?php endif; ?>
						</<?php echo esc_attr( $tag ); ?>>
					<?php endif; ?>
					<?php if ( ! empty( $card['text'] ) ) : ?>
						<p class="toaew-spot__text"><?php echo esc_html( $card['text'] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
