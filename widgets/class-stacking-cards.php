<?php
/**
 * Widget: TOS Stacking Cards
 *
 * Cards pin (position: sticky) and stack on top of each other while the
 * page scrolls; cards underneath scale down and dim as new ones arrive.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stacking Cards widget.
 */
class TOAEW_Widget_Stacking_Cards extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'stacking-cards';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'card_text_default' => 'text',
		'button_bg' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-stacking-cards';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Stacking Cards', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-flip-box';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'stack', 'sticky', 'cards', 'scroll', 'pin', 'techoven', 'tos', 'stacking' );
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
			'eyebrow',
			array(
				'label'   => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Step', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Card title', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => esc_html__( 'Describe this step, feature or benefit in a sentence or two.', 'techoven-aew' ),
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
				'label'   => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'button_link',
			array(
				'label'     => esc_html__( 'Button Link', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::URL,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'button_text!' => '' ),
			)
		);

		$repeater->add_control(
			'card_bg',
			array(
				'label'       => esc_html__( 'Card Background', 'techoven-aew' ),
				'description' => esc_html__( 'Overrides Style → Card → Background for this card (unless Card Colours is set to "Same for all cards"). Clear it to use the Style colour.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-card-bg: {{VALUE}};',
				),
			)
		);

		$repeater->add_control(
			'card_color',
			array(
				'label'     => esc_html__( 'Card Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-sc-card-color: {{VALUE}};',
				),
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
					array(
						'eyebrow'  => '01',
						'title'    => esc_html__( 'Plan the launch', 'techoven-aew' ),
						'card_bg'  => '#EEF2FF',
					),
					array(
						'eyebrow'  => '02',
						'title'    => esc_html__( 'Design every screen', 'techoven-aew' ),
						'card_bg'  => '#FDF2F8',
					),
					array(
						'eyebrow'  => '03',
						'title'    => esc_html__( 'Build and test', 'techoven-aew' ),
						'card_bg'  => '#ECFDF5',
					),
					array(
						'eyebrow'  => '04',
						'title'    => esc_html__( 'Ship with confidence', 'techoven-aew' ),
						'card_bg'  => '#FFF7ED',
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
			'image_position',
			array(
				'label'        => esc_html__( 'Image Position', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => 'right',
				'options'      => array(
					'right' => esc_html__( 'Right', 'techoven-aew' ),
					'left'  => esc_html__( 'Left', 'techoven-aew' ),
					'top'   => esc_html__( 'Top', 'techoven-aew' ),
					'none'  => esc_html__( 'Hidden', 'techoven-aew' ),
				),
				'prefix_class' => 'toaew-sc-img-',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_stack',
			array(
				'label' => esc_html__( 'Stacking', 'techoven-aew' ),
			)
		);

		$this->add_responsive_control(
			'sticky_top',
			array(
				'label'       => esc_html__( 'Sticky Offset From Top', 'techoven-aew' ),
				'description' => esc_html__( 'Increase this when the site has a sticky header.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px', 'vh' ),
				'range'       => array(
					'px' => array( 'min' => 0, 'max' => 400 ),
					'vh' => array( 'min' => 0, 'max' => 50 ),
				),
				'default'     => array( 'unit' => 'px', 'size' => 96 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'stack_offset',
			array(
				'label'       => esc_html__( 'Peek Offset', 'techoven-aew' ),
				'description' => esc_html__( 'How much of each previous card stays visible above the next one.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'     => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-peek: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_spacing',
			array(
				'label'      => esc_html__( 'Scroll Space Between Cards', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 600 ),
					'vh' => array( 'min' => 0, 'max' => 80 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 20 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-space: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'scale_step',
			array(
				'label'       => esc_html__( 'Scale Down Per Card', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 0.15, 'step' => 0.01 ) ),
				'default'     => array( 'size' => 0.05 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-scale-step: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'dim_step',
			array(
				'label'     => esc_html__( 'Dim Per Card', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 0.4, 'step' => 0.01 ) ),
				'default'   => array( 'size' => 0.08 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-dim-step: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'disable_on_mobile',
			array(
				'label'        => esc_html__( 'Plain List On Mobile', 'techoven-aew' ),
				'description'  => esc_html__( 'Below 768px, show the cards as a normal list without pinning.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'toaew-sc-mobile-plain-',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_colors',
			array(
				'label'       => esc_html__( 'Card Colours', 'techoven-aew' ),
				'description' => esc_html__( '"Same for all cards" uses the Background and Text colours below (Global Colors included) on every card and ignores the colours set on each card.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'each',
				'options'     => array(
					'each' => esc_html__( 'Each card\'s own colours (if set)', 'techoven-aew' ),
					'all'  => esc_html__( 'Same for all cards', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'card_bg_default',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_text_default',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-title: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Eyebrow Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-eyebrow: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'body_color',
			array(
				'label'     => esc_html__( 'Text Paragraph Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-text: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_min_height',
			array(
				'label'      => esc_html__( 'Min Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 120, 'max' => 900 ),
					'vh' => array( 'min' => 10, 'max' => 90 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 420 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-min-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 28 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .toaew-sc__card',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-sc__card',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Typography', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Eyebrow', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-sc__eyebrow',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-sc__title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'label'    => esc_html__( 'Text', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-sc__text',
			)
		);

		$this->add_control(
			'button_bg',
			array(
				'label'     => esc_html__( 'Button Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'separator' => 'before',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-btn-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array(
					'{{WRAPPER}} .toaew-sc' => '--toaew-sc-btn-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-sc__card' ),
				'body' => array( 'type' => 'box', 'label' => esc_html__( 'Card Text Area', 'techoven-aew' ), 'selector' => '.toaew-sc__body' ),
				'media' => array( 'type' => 'image', 'label' => esc_html__( 'Card Images', 'techoven-aew' ), 'selector' => '.toaew-sc__media img', 'size' => false ),
				'eyebrow' => array( 'type' => 'text', 'label' => esc_html__( 'Eyebrow', 'techoven-aew' ), 'selector' => '.toaew-sc__eyebrow', 'box' => true ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-sc__title', 'align' => true ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-sc__text', 'align' => true ),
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

		$tag   = toaew_heading_tag( $settings['title_tag'] ?? 'h3', 'h3' );
		$count = count( $cards );
		?>
		<div class="toaew-sc<?php echo 'all' === ( $settings['card_colors'] ?? 'each' ) ? ' toaew-sc--uniform' : ''; ?>" style="<?php echo esc_attr( '--toaew-sc-count:' . $count ); ?>">
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php
				$item_class = 'toaew-sc__item elementor-repeater-item-' . sanitize_html_class( $card['_id'] ?? (string) $index );
				$image_html = $this->toaew_image_html( $card['image'] ?? array(), 'large', array( 'class' => 'toaew-sc__img' ) );
				?>
				<div class="<?php echo esc_attr( $item_class ); ?>" style="<?php echo esc_attr( '--toaew-sc-index:' . (int) $index ); ?>">
					<article class="toaew-sc__card">
						<div class="toaew-sc__body">
							<?php if ( ! empty( $card['eyebrow'] ) ) : ?>
								<span class="toaew-sc__eyebrow"><?php echo esc_html( $card['eyebrow'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $card['title'] ) ) : ?>
								<<?php echo esc_attr( $tag ); ?> class="toaew-sc__title"><?php echo esc_html( $card['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
							<?php endif; ?>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="toaew-sc__text"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<?php $this->toaew_render_button( 'btn_' . $index, $card['button_text'] ?? '', $card['button_link'] ?? array(), 'toaew-sc__btn' ); ?>
						</div>
						<?php if ( '' !== $image_html ) : ?>
							<div class="toaew-sc__media"><?php echo $image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
						<?php endif; ?>
					</article>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
