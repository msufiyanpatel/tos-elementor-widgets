<?php
/**
 * Widget: TOS Sticky Split Section
 *
 * One column stays pinned (sticky) while steps scroll past in the other;
 * the pinned media cross-fades to match the step in the middle of the
 * viewport. On small screens it stacks with each step's media inline.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pinned Split widget.
 */
class TOAEW_Widget_Pinned_Split extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'pinned-split';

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
		return 'toaew-pinned-split';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Sticky Split Section', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-column';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'sticky', 'pinned', 'split', 'scroll', 'steps', 'scrollytelling', 'techoven', 'tos', 'section' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_steps',
			array(
				'label' => esc_html__( 'Steps', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Step title', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'content',
			array(
				'label'   => esc_html__( 'Content', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::WYSIWYG,
				'default' => '<p>' . esc_html__( 'Explain this step. The image on the other side changes as visitors scroll to it.', 'techoven-aew' ) . '</p>',
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Pinned Image', 'techoven-aew' ),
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

		$this->add_control(
			'steps',
			array(
				'label'       => esc_html__( 'Steps', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ title }}',
				'default'     => array(
					array(
						'label' => '01',
						'title' => esc_html__( 'Connect your data', 'techoven-aew' ),
					),
					array(
						'label' => '02',
						'title' => esc_html__( 'Build your workflow', 'techoven-aew' ),
					),
					array(
						'label' => '03',
						'title' => esc_html__( 'Share with your team', 'techoven-aew' ),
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
			'section_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'media_side',
			array(
				'label'   => esc_html__( 'Pinned Media Side', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'default' => 'right',
				'options' => array(
					'left'  => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
			)
		);

		$this->add_control(
			'transition',
			array(
				'label'   => esc_html__( 'Media Transition', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'fade',
				'options' => array(
					'fade'  => esc_html__( 'Cross-fade', 'techoven-aew' ),
					'zoom'  => esc_html__( 'Fade + zoom', 'techoven-aew' ),
					'slide' => esc_html__( 'Slide up', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'stack_below',
			array(
				'label'   => esc_html__( 'Stack Below', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'tablet',
				'options' => array(
					'tablet' => esc_html__( 'Tablet (1024px)', 'techoven-aew' ),
					'mobile' => esc_html__( 'Mobile (767px)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'show_progress',
			array(
				'label'        => esc_html__( 'Progress Indicator', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_responsive_control(
			'media_width',
			array(
				'label'      => esc_html__( 'Media Column Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array( '%' => array( 'min' => 30, 'max' => 70 ) ),
				'default'    => array( 'unit' => '%', 'size' => 50 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-media-w: {{SIZE}}%;',
				),
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Column Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 64 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'step_height',
			array(
				'label'       => esc_html__( 'Step Min Height', 'techoven-aew' ),
				'description' => esc_html__( 'Taller steps give each image more scroll time.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'vh', 'px' ),
				'range'       => array(
					'vh' => array( 'min' => 30, 'max' => 120 ),
					'px' => array( 'min' => 200, 'max' => 1200 ),
				),
				'default'     => array( 'unit' => 'vh', 'size' => 80 ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-step-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'sticky_top',
			array(
				'label'      => esc_html__( 'Sticky Offset From Top', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 300 ),
					'vh' => array( 'min' => 0, 'max' => 40 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 10 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'media_height',
			array(
				'label'      => esc_html__( 'Media Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'vh', 'px' ),
				'range'      => array(
					'vh' => array( 'min' => 30, 'max' => 95 ),
					'px' => array( 'min' => 200, 'max' => 1000 ),
				),
				'default'    => array( 'unit' => 'vh', 'size' => 80 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-media-h: {{SIZE}}{{UNIT}};',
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

		$this->add_control(
			'media_radius',
			array(
				'label'      => esc_html__( 'Media Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'media_bg',
			array(
				'label'     => esc_html__( 'Media Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#f3f4f6',
				'selectors' => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-media-bg: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'inactive_opacity',
			array(
				'label'     => esc_html__( 'Inactive Step Opacity', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.1, 'max' => 1, 'step' => 0.05 ) ),
				'default'   => array( 'size' => 0.35 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-dim: {{SIZE}};',
				),
			)
		);

		$this->add_control(
			'accent',
			array(
				'label'     => esc_html__( 'Accent', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4f46e5',
				'selectors' => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-accent: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111827',
				'selectors' => toaew_heading_color_selectors( '--toaew-psplit-title', '{{WRAPPER}} .toaew-psplit', '{{WRAPPER}} .toaew-psplit__title' ),
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#4b5563',
				'selectors' => array(
					'{{WRAPPER}} .toaew-psplit' => '--toaew-psplit-text: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'label_typography',
				'label'    => esc_html__( 'Label', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-psplit__label',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-psplit__title',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'content_typography',
				'label'    => esc_html__( 'Content', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-psplit__content',
			)
		);

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'step' => array( 'type' => 'box', 'label' => esc_html__( 'Steps', 'techoven-aew' ), 'selector' => '.toaew-psplit__step', 'active' => '.toaew-psplit__step.is-active' ),
				'label' => array( 'type' => 'text', 'label' => esc_html__( 'Step Label', 'techoven-aew' ), 'selector' => '.toaew-psplit__label', 'box' => true ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Step Title', 'techoven-aew' ), 'selector' => '.toaew-psplit__title', 'align' => true, 'active' => '.toaew-psplit__step.is-active .toaew-psplit__title' ),
				'content' => array( 'type' => 'text', 'label' => esc_html__( 'Step Text', 'techoven-aew' ), 'selector' => '.toaew-psplit__content', 'align' => true ),
				'btn' => array( 'type' => 'button', 'label' => esc_html__( 'Step Button', 'techoven-aew' ), 'selector' => '.toaew-psplit__btn' ),
				'frame' => array( 'type' => 'box', 'label' => esc_html__( 'Media Frame', 'techoven-aew' ), 'selector' => '.toaew-psplit__frame' ),
				'media' => array( 'type' => 'image', 'label' => esc_html__( 'Media', 'techoven-aew' ), 'selector' => '.toaew-psplit__media img, .toaew-psplit__inline-media img', 'size' => false ),
				'dot' => array( 'type' => 'icon', 'label' => esc_html__( 'Progress Dots', 'techoven-aew' ), 'selector' => '.toaew-psplit__dot' ),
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
		$steps    = ! empty( $settings['steps'] ) && is_array( $settings['steps'] ) ? $settings['steps'] : array();

		if ( empty( $steps ) ) {
			return;
		}

		$tag        = toaew_heading_tag( $settings['title_tag'] ?? 'h3', 'h3' );
		$side       = toaew_css_choice( $settings['media_side'] ?? 'right', array( 'left', 'right' ), 'right' );
		$transition = toaew_css_choice( $settings['transition'] ?? 'fade', array( 'fade', 'zoom', 'slide' ), 'fade' );
		$stack      = toaew_css_choice( $settings['stack_below'] ?? 'tablet', array( 'tablet', 'mobile' ), 'tablet' );
		$classes    = 'toaew-psplit toaew-psplit--media-' . $side . ' toaew-psplit--' . $transition . ' toaew-psplit--stack-' . $stack;
		?>
		<div class="<?php echo esc_attr( $classes ); ?>">
			<div class="toaew-psplit__media-col" aria-hidden="true">
				<div class="toaew-psplit__media">
					<?php foreach ( $steps as $index => $step ) : ?>
						<div class="toaew-psplit__frame<?php echo 0 === $index ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( (string) $index ); ?>">
							<?php
							echo $this->toaew_image_html( $step['image'] ?? array(), 'large', array( 'alt' => '', 'loading' => 0 === $index ? 'eager' : 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html().
							?>
						</div>
					<?php endforeach; ?>
					<?php if ( 'yes' === ( $settings['show_progress'] ?? 'yes' ) && count( $steps ) > 1 ) : ?>
						<div class="toaew-psplit__progress">
							<?php foreach ( $steps as $index => $step ) : ?>
								<span class="toaew-psplit__dot<?php echo 0 === $index ? ' is-active' : ''; ?>"></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="toaew-psplit__steps">
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php
					$alt        = ! empty( $step['image']['alt'] ) ? $step['image']['alt'] : ( $step['title'] ?? '' );
					$inline_img = $this->toaew_image_html( $step['image'] ?? array(), 'large', array( 'alt' => $alt ) );
					?>
					<section class="toaew-psplit__step<?php echo 0 === $index ? ' is-active' : ''; ?>" data-index="<?php echo esc_attr( (string) $index ); ?>">
						<?php if ( '' !== $inline_img ) : ?>
							<div class="toaew-psplit__inline-media"><?php echo $inline_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></div>
						<?php endif; ?>
						<div class="toaew-psplit__copy">
							<?php if ( ! empty( $step['label'] ) ) : ?>
								<span class="toaew-psplit__label"><?php echo esc_html( $step['label'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $step['title'] ) ) : ?>
								<<?php echo esc_attr( $tag ); ?> class="toaew-psplit__title"><?php echo esc_html( $step['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
							<?php endif; ?>
							<?php if ( ! empty( $step['content'] ) ) : ?>
								<div class="toaew-psplit__content"><?php echo wp_kses_post( $step['content'] ); ?></div>
							<?php endif; ?>
							<?php $this->toaew_render_button( 'btn_' . $index, $step['button_text'] ?? '', $step['button_link'] ?? array(), 'toaew-psplit__btn' ); ?>
						</div>
					</section>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
