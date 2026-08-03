<?php
/**
 * Widget: TO Feature Glow Icon
 *
 * Centered feature block: icon on a soft blurred glow, heading, and paragraph.
 * Icon, glow, heading, and description are independently styleable.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Feature Glow Icon widget.
 */
class TOAEW_Widget_Feature_Glow_Icon extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-feature-glow-icon', 'registered' ) ) {
			wp_register_style(
				'toaew-feature-glow-icon',
				TOAEW_PLUGIN_URL . 'assets/css/feature-glow-icon.css',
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
		return 'toaew-feature-glow-icon';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TO Feature Glow Icon', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-favorite';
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
		return array( 'feature', 'icon', 'glow', 'benefit', 'heading', 'sparkle', 'techoven' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-feature-glow-icon' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content();
		$this->toaew_style_layout();
		$this->toaew_style_icon();
		$this->toaew_style_glow();
		$this->toaew_style_heading();
		$this->toaew_style_description();
	}

	/**
	 * Content controls.
	 *
	 * @return void
	 */
	private function toaew_content() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'selected_icon',
			array(
				'label'   => esc_html__( 'Icon', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-magic',
					'library' => 'fa-solid',
				),
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Better fits', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => array(
					'h1'   => 'H1',
					'h2'   => 'H2',
					'h3'   => 'H3',
					'h4'   => 'H4',
					'h5'   => 'H5',
					'h6'   => 'H6',
					'div'  => 'div',
					'span' => 'span',
					'p'    => 'p',
				),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Paragraph', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Authentic recommendations to find the right people and opportunities.', 'techoven-aew' ),
				'rows'        => 4,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Overall layout alignment.
	 *
	 * @return void
	 */
	private function toaew_style_layout() {
		$this->start_controls_section(
			'section_style_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'content_align',
			array(
				'label'     => esc_html__( 'Content Alignment', 'techoven-aew' ),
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
				'default'   => 'center',
				'toggle'    => false,
				'selectors' => array(
					'{{WRAPPER}} .toaew-fgi' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'max_width',
			array(
				'label'          => esc_html__( 'Max Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', '%' ),
				'range'          => array(
					'px' => array(
						'min' => 180,
						'max' => 900,
					),
					'%'  => array(
						'min' => 30,
						'max' => 100,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 360,
				),
				'mobile_default' => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-fgi' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'          => esc_html__( 'Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'     => array( 'px', 'em', '%' ),
				'mobile_default' => array(
					'top'      => '8',
					'right'    => '12',
					'bottom'   => '8',
					'left'     => '12',
					'unit'     => 'px',
					'isLinked' => false,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-fgi' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'block_align',
			array(
				'label'     => esc_html__( 'Block Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .elementor-widget-container' => 'display: flex; justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Icon styles.
	 *
	 * @return void
	 */
	private function toaew_style_icon() {
		$this->start_controls_section(
			'section_style_icon',
			array(
				'label' => esc_html__( 'Icon', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'icon_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .toaew-fgi__media' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#1a1a2e',
				'selectors' => toaew_color_var_selectors( '--toaew-fgi-icon', '{{WRAPPER}} .toaew-fgi' ),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'          => esc_html__( 'Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'em' ),
				'range'          => array(
					'px' => array(
						'min' => 16,
						'max' => 120,
					),
					'em' => array(
						'min' => 0.5,
						'max' => 6,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 40,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 32,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-fgi' => '--toaew-fgi-icon-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_spacing',
			array(
				'label'      => esc_html__( 'Spacing Below', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 20,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-fgi__media' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Glow background styles.
	 *
	 * @return void
	 */
	private function toaew_style_glow() {
		$this->start_controls_section(
			'section_style_glow',
			array(
				'label' => esc_html__( 'Glow Background', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'show_glow',
			array(
				'label'        => esc_html__( 'Show Glow', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'glow_color',
			array(
				'label'     => esc_html__( 'Primary Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ff4d6d',
				'selectors' => toaew_color_var_selectors( '--toaew-fgi-glow-1', '{{WRAPPER}} .toaew-fgi' ),
				'condition' => array( 'show_glow' => 'yes' ),
			)
		);

		$this->add_control(
			'glow_color_2',
			array(
				'label'     => esc_html__( 'Secondary Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#c084fc',
				'selectors' => toaew_color_var_selectors( '--toaew-fgi-glow-2', '{{WRAPPER}} .toaew-fgi' ),
				'condition' => array( 'show_glow' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'glow_size',
			array(
				'label'          => esc_html__( 'Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 60,
						'max' => 280,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 140,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 100,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-fgi' => '--toaew-fgi-glow-size: {{SIZE}}{{UNIT}};',
				),
				'condition'      => array( 'show_glow' => 'yes' ),
			)
		);

		$this->add_control(
			'glow_blur',
			array(
				'label'      => esc_html__( 'Blur', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 36,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-fgi' => '--toaew-fgi-glow-blur: {{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'show_glow' => 'yes' ),
			)
		);

		$this->add_control(
			'glow_opacity',
			array(
				'label'     => esc_html__( 'Opacity', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min'  => 0.1,
						'max'  => 1,
						'step' => 0.05,
					),
				),
				'default'   => array(
					'size' => 0.85,
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-fgi' => '--toaew-fgi-glow-opacity: {{SIZE}};',
				),
				'condition' => array( 'show_glow' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Heading styles.
	 *
	 * @return void
	 */
	private function toaew_style_heading() {
		$this->start_controls_section(
			'section_style_heading',
			array(
				'label' => esc_html__( 'Heading', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'heading_align',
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
				'selectors' => array(
					'{{WRAPPER}} .toaew-fgi__title' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#1a1a2e',
				'selectors' => toaew_color_var_selectors( '--toaew-fgi-title', '{{WRAPPER}} .toaew-fgi' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typography',
				'selector' => '{{WRAPPER}} .toaew-fgi__title',
			)
		);

		$this->add_responsive_control(
			'heading_spacing',
			array(
				'label'      => esc_html__( 'Spacing Below', 'techoven-aew' ),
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
					'size' => 10,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-fgi__title' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Paragraph styles.
	 *
	 * @return void
	 */
	private function toaew_style_description() {
		$this->start_controls_section(
			'section_style_description',
			array(
				'label' => esc_html__( 'Paragraph', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'desc_align',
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
				'selectors' => array(
					'{{WRAPPER}} .toaew-fgi__desc' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#6b7280',
				'selectors' => toaew_color_var_selectors( '--toaew-fgi-desc', '{{WRAPPER}} .toaew-fgi' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typography',
				'selector' => '{{WRAPPER}} .toaew-fgi__desc',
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

		$title = isset( $settings['title'] ) ? $settings['title'] : '';
		$desc  = isset( $settings['description'] ) ? $settings['description'] : '';
		$tag   = isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h3';
		$allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'span', 'p' );

		if ( ! in_array( $tag, $allowed_tags, true ) ) {
			$tag = 'h3';
		}

		$show_glow = ( 'yes' === ( $settings['show_glow'] ?? 'yes' ) );

		$icon_c  = toaew_resolve_color( $settings, 'icon_color' );
		$glow_1  = toaew_resolve_color( $settings, 'glow_color' );
		$glow_2  = toaew_resolve_color( $settings, 'glow_color_2' );
		$title_c = toaew_resolve_color( $settings, 'heading_color' );
		$desc_c  = toaew_resolve_color( $settings, 'desc_color' );

		$style = array();
		$map   = array(
			'--toaew-fgi-icon'   => $icon_c,
			'--toaew-fgi-glow-1' => $glow_1,
			'--toaew-fgi-glow-2' => $glow_2,
			'--toaew-fgi-title'  => $title_c,
			'--toaew-fgi-desc'   => $desc_c,
		);

		foreach ( $map as $var => $val ) {
			if ( '' !== $val ) {
				$style[] = $var . ':' . $val;
			}
		}

		$classes = 'toaew-fgi';
		if ( $show_glow ) {
			$classes .= ' has-glow';
		}

		$this->add_render_attribute( 'root', 'class', $classes );

		if ( ! empty( $style ) ) {
			$this->add_render_attribute( 'root', 'style', implode( ';', $style ) . ';' );
		}

		$has_icon = ! empty( $settings['selected_icon']['value'] );
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<?php if ( $has_icon || $show_glow ) : ?>
				<div class="toaew-fgi__media">
					<span class="toaew-fgi__glow-wrap" aria-hidden="true">
						<?php if ( $show_glow ) : ?>
							<span class="toaew-fgi__glow"></span>
						<?php endif; ?>
						<?php if ( $has_icon ) : ?>
							<span class="toaew-fgi__icon">
								<?php \Elementor\Icons_Manager::render_icon( $settings['selected_icon'], array( 'aria-hidden' => 'true' ) ); ?>
							</span>
						<?php endif; ?>
					</span>
				</div>
			<?php endif; ?>

			<?php if ( '' !== $title ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="toaew-fgi__title"><?php echo esc_html( $title ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>

			<?php if ( '' !== $desc ) : ?>
				<p class="toaew-fgi__desc"><?php echo esc_html( $desc ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
