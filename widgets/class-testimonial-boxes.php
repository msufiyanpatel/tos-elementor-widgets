<?php
/**
 * Widget: TOS Testimonial Grid
 *
 * 6-card grid (3×2 by default): avatar, quote, name, optional role.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Testimonial Boxes widget.
 */
class TOAEW_Widget_Testimonial_Boxes extends \Elementor\Widget_Base {

	use TOAEW_Style_Kit;

	/**
	 * Constructor.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
	}

	/**
	 * Register scoped assets.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		if ( ! wp_style_is( 'toaew-testimonial-boxes', 'registered' ) ) {
			wp_register_style(
				'toaew-testimonial-boxes',
				TOAEW_PLUGIN_URL . 'assets/css/testimonial-boxes.css',
				array(),
				TOAEW_VERSION
			);
		}
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-testimonial-boxes';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Testimonial Grid', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-testimonial';
	}

	/**
	 * Widget categories.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( 'techoven-advanced-widgets' );
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'testimonial', 'review', 'quote', 'grid', 'boxes', 'avatar', 'techoven', 'tos' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-testimonial-boxes' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_items();
		$this->toaew_content_layout();
		$this->toaew_style_wrapper();
		$this->toaew_style_card();
		$this->toaew_style_avatar();
		$this->toaew_style_quote();
		$this->toaew_style_meta();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-tboxes__card' ),
				'avatar' => array( 'type' => 'image', 'label' => esc_html__( 'Avatar', 'techoven-aew' ), 'selector' => '.toaew-tboxes__avatar-img' ),
				'quote' => array( 'type' => 'text', 'label' => esc_html__( 'Quote', 'techoven-aew' ), 'selector' => '.toaew-tboxes__quote', 'typo' => false, 'align' => true ),
				'name' => array( 'type' => 'text', 'label' => esc_html__( 'Name', 'techoven-aew' ), 'selector' => '.toaew-tboxes__name', 'typo' => false ),
				'role' => array( 'type' => 'text', 'label' => esc_html__( 'Role', 'techoven-aew' ), 'selector' => '.toaew-tboxes__role', 'typo' => false ),
			)
		);
	}

	/**
	 * Default 6 cards matching the reference.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_items() {
		return array(
			array(
				'quote' => '“I love working with Alisa! She’s incredibly talented and always delivers top-notch work.”',
				'name'  => 'BRADEN KEHL',
				'role'  => '',
			),
			array(
				'quote' => '“Alisa is a joy to work with. She takes my vision and elevates it beyond what I imagined.”',
				'name'  => 'CAMERON BROWN',
				'role'  => 'FILM & EDITING',
			),
			array(
				'quote' => '“Alisa’s creativity and professionalism make every project a success. Highly recommend!”',
				'name'  => 'JAMES ROSS',
				'role'  => '',
			),
			array(
				'quote' => '“Alisa’s attention to detail and creative flair make her an invaluable partner.”',
				'name'  => 'ALEX REYNOLDS',
				'role'  => '',
			),
			array(
				'quote' => '“Working with Alisa is always a pleasure. She’s reliable, creative, and brings so much energy!”',
				'name'  => 'TAYLOR MORGAN',
				'role'  => 'VOICE ACTING',
			),
			array(
				'quote' => '“Alisa consistently exceeds expectations with her innovative ideas and flawless delivery.”',
				'name'  => 'JORDAN LEE',
				'role'  => '',
			),
		);
	}

	/**
	 * Items repeater.
	 *
	 * @return void
	 */
	private function toaew_content_items() {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Boxes', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'avatar',
			array(
				'label'   => esc_html__( 'Avatar', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'quote',
			array(
				'label'   => esc_html__( 'Quote', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 4,
				'default' => esc_html__( 'Your testimonial quote goes here.', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Name', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'NAME',
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'role',
			array(
				'label'       => esc_html__( 'Role / Label', 'techoven-aew' ),
				'description' => esc_html__( 'Optional orange subtitle under the name.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Cards', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->toaew_default_items(),
				'title_field' => '{{{ name }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Grid layout settings.
	 *
	 * @return void
	 */
	private function toaew_content_layout() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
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
					'{{WRAPPER}} .toaew-tboxes__grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
				),
			)
		);

		$this->add_responsive_control(
			'stagger_offset',
			array(
				'label'       => esc_html__( 'Middle Box Offset', 'techoven-aew' ),
				'description' => esc_html__( 'In a row of 3: 2nd box shifts up. 1st & 3rd stay aligned.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'default'     => array(
					'unit' => 'px',
					'size' => 28,
				),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-tboxes' => '--toaew-tboxes-stagger: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .toaew-tboxes.has-stagger .toaew-tboxes__card:nth-child(3n+2)' => 'transform: translateY(calc(-1 * {{SIZE}}{{UNIT}})) !important;',
				),
				'condition'   => array( 'columns' => '3' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Wrapper / stage glow.
	 *
	 * @return void
	 */
	private function toaew_style_wrapper() {
		$this->start_controls_section(
			'section_style_wrapper',
			array(
				'label' => esc_html__( 'Stage', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'show_glow',
			array(
				'label'        => esc_html__( 'Center Glow', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'glow_color',
			array(
				'label'     => esc_html__( 'Glow Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#a855f7',
				'selectors' => toaew_color_var_selectors( '--toaew-tboxes-glow', '{{WRAPPER}} .toaew-tboxes' ),
				'condition' => array( 'show_glow' => 'yes' ),
			)
		);

		$this->add_control(
			'stage_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => toaew_color_var_selectors( '--toaew-tboxes-bg', '{{WRAPPER}} .toaew-tboxes' ),
			)
		);

		$this->add_responsive_control(
			'stage_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tboxes' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'grid_gap',
			array(
				'label'          => esc_html__( 'Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 8,
						'max' => 48,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 20,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 16,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 14,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-tboxes' => '--toaew-tboxes-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Card surface styles.
	 *
	 * @return void
	 */
	private function toaew_style_card() {
		$this->start_controls_section(
			'section_style_card',
			array(
				'label' => esc_html__( 'Card', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ece8e4',
				'selectors' => toaew_color_var_selectors( '--toaew-tboxes-card-bg', '{{WRAPPER}} .toaew-tboxes' ),
			)
		);

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 56,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 36,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tboxes' => '--toaew-tboxes-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'card_padding',
			array(
				'label'          => esc_html__( 'Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em' ),
				'default'        => array(
					'top'      => '28',
					'right'    => '28',
					'bottom'   => '28',
					'left'     => '28',
					'unit'     => 'px',
					'isLinked' => true,
				),
				'mobile_default' => array(
					'top'      => '20',
					'right'    => '20',
					'bottom'   => '20',
					'left'     => '20',
					'unit'     => 'px',
					'isLinked' => true,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-tboxes__card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Avatar styles.
	 *
	 * @return void
	 */
	private function toaew_style_avatar() {
		$this->start_controls_section(
			'section_style_avatar',
			array(
				'label' => esc_html__( 'Avatar', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'avatar_size',
			array(
				'label'      => esc_html__( 'Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 32,
						'max' => 96,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 48,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tboxes' => '--toaew-tboxes-avatar: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'avatar_fit',
			array(
				'label'     => esc_html__( 'Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Cover', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain', 'techoven-aew' ),
					'fill'    => esc_html__( 'Fill', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-tboxes__avatar-img' => 'object-fit: {{VALUE}} !important;',
				),
			)
		);

		$this->add_responsive_control(
			'avatar_spacing',
			array(
				'label'      => esc_html__( 'Gap: Avatar → Quote', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 18,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tboxes__avatar' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Quote typography.
	 *
	 * @return void
	 */
	private function toaew_style_quote() {
		$this->start_controls_section(
			'section_style_quote',
			array(
				'label' => esc_html__( 'Quote', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'quote_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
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
				'default'   => 'left',
				'selectors' => array(
					'{{WRAPPER}} .toaew-tboxes__quote' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'quote_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#3f3f46',
				'selectors' => toaew_color_var_selectors( '--toaew-tboxes-quote', '{{WRAPPER}} .toaew-tboxes' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'quote_typography',
				'selector' => '{{WRAPPER}} .toaew-tboxes__quote',
			)
		);

		$this->add_responsive_control(
			'quote_spacing',
			array(
				'label'      => esc_html__( 'Gap: Quote → Name', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 24,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tboxes__quote' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Name + role styles.
	 *
	 * @return void
	 */
	private function toaew_style_meta() {
		$this->start_controls_section(
			'section_style_meta',
			array(
				'label' => esc_html__( 'Name & Role', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'name_heading',
			array(
				'label' => esc_html__( 'Name', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'name_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => toaew_color_var_selectors( '--toaew-tboxes-name', '{{WRAPPER}} .toaew-tboxes' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'name_typography',
				'selector' => '{{WRAPPER}} .toaew-tboxes__name',
			)
		);

		$this->add_responsive_control(
			'name_role_gap',
			array(
				'label'      => esc_html__( 'Gap: Name → Role', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 4,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-tboxes__meta' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'role_heading',
			array(
				'label'     => esc_html__( 'Role', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'role_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ff6b00',
				'selectors' => toaew_color_var_selectors( '--toaew-tboxes-role', '{{WRAPPER}} .toaew-tboxes' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'role_typography',
				'selector' => '{{WRAPPER}} .toaew-tboxes__role',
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
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? $settings['items'] : array();

		if ( empty( $items ) ) {
			return;
		}

		$show_glow = ( 'yes' === ( $settings['show_glow'] ?? '' ) );
		$fit       = isset( $settings['avatar_fit'] ) ? $settings['avatar_fit'] : 'cover';

		if ( ! in_array( $fit, array( 'cover', 'contain', 'fill' ), true ) ) {
			$fit = 'cover';
		}

		// Colors and avatar fit are written by the controls' Elementor
		// selectors; repeating them inline would override live editor edits.

		$columns = isset( $settings['columns'] ) ? (string) $settings['columns'] : '3';

		$classes = 'toaew-tboxes toaew-tboxes--fit-' . $fit;
		if ( $show_glow ) {
			$classes .= ' has-glow';
		}
		if ( '3' === $columns ) {
			$classes .= ' has-stagger';
		}

		$this->add_render_attribute(
			'root',
			array(
				'class' => $classes,
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<?php if ( $show_glow ) : ?>
				<span class="toaew-tboxes__glow" aria-hidden="true"></span>
			<?php endif; ?>

			<div class="toaew-tboxes__grid">
				<?php foreach ( $items as $item ) : ?>
					<?php
					$avatar_url = isset( $item['avatar']['url'] ) ? $item['avatar']['url'] : '';
					$avatar_alt = ! empty( $item['avatar']['alt'] ) ? $item['avatar']['alt'] : ( isset( $item['name'] ) ? $item['name'] : '' );
					$quote_text = isset( $item['quote'] ) ? $item['quote'] : '';
					$name_text  = isset( $item['name'] ) ? $item['name'] : '';
					$role_text  = isset( $item['role'] ) ? $item['role'] : '';
					?>
					<article class="toaew-tboxes__card">
						<?php if ( $avatar_url ) : ?>
							<div class="toaew-tboxes__avatar">
								<img
									class="toaew-tboxes__avatar-img"
									src="<?php echo esc_url( $avatar_url ); ?>"
									alt="<?php echo esc_attr( $avatar_alt ); ?>"
									loading="lazy"
									decoding="async"
								/>
							</div>
						<?php else : ?>
							<div class="toaew-tboxes__avatar toaew-tboxes__avatar--empty" aria-hidden="true"></div>
						<?php endif; ?>

						<?php if ( '' !== $quote_text ) : ?>
							<p class="toaew-tboxes__quote"><?php echo esc_html( $quote_text ); ?></p>
						<?php endif; ?>

						<div class="toaew-tboxes__meta">
							<?php if ( '' !== $name_text ) : ?>
								<span class="toaew-tboxes__name"><?php echo esc_html( $name_text ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $role_text ) : ?>
								<span class="toaew-tboxes__role"><?php echo esc_html( $role_text ); ?></span>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
