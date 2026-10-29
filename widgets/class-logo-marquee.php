<?php
/**
 * Widget: TOS Logo Marquee
 *
 * Infinite, seamless logo strip (one or two rows, opposite directions),
 * grayscale-to-colour hover, edge fades, pause on hover and a static grid
 * fallback for reduced-motion visitors.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logo Marquee widget.
 */
class TOAEW_Widget_Logo_Marquee extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'logo-marquee';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-logo-marquee';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Logo Marquee', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-carousel-loop';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'logo', 'clients', 'partners', 'brands', 'marquee', 'ticker', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_logos',
			array(
				'label' => esc_html__( 'Logos', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Logo', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
			)
		);

		$repeater->add_control(
			'name',
			array(
				'label'       => esc_html__( 'Name (alt text)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Partner', 'techoven-aew' ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label' => esc_html__( 'Link', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::URL,
			)
		);

		$repeater->add_control(
			'row',
			array(
				'label'   => esc_html__( 'Row', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '1',
				'options' => array(
					'1' => esc_html__( 'Row 1', 'techoven-aew' ),
					'2' => esc_html__( 'Row 2', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'logos',
			array(
				'label'       => esc_html__( 'Logos', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ name }} (row {{ row }})',
				'default'     => array(
					array( 'name' => 'Partner 1' ),
					array( 'name' => 'Partner 2' ),
					array( 'name' => 'Partner 3' ),
					array( 'name' => 'Partner 4' ),
					array( 'name' => 'Partner 5' ),
					array( 'name' => 'Partner 6' ),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_motion',
			array(
				'label' => esc_html__( 'Motion', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'       => esc_html__( 'Speed (pixels per second)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 50,
				'min'         => 5,
				'max'         => 400,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'   => esc_html__( 'Row 1 Direction', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'left',
				'options' => array(
					'left'  => esc_html__( 'Scroll left', 'techoven-aew' ),
					'right' => esc_html__( 'Scroll right', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'pause_hover',
			array(
				'label'        => esc_html__( 'Pause On Hover', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'pause_button',
			array(
				'label'       => esc_html__( 'Pause Button', 'techoven-aew' ),
				'description' => esc_html__( 'Lets visitors stop the motion (accessibility requirement WCAG 2.2.2). "On keyboard focus" keeps the design unchanged: the button appears only when tabbed to.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'focus',
				'options'     => array(
					'focus'  => esc_html__( 'On keyboard focus', 'techoven-aew' ),
					'always' => esc_html__( 'Always visible', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'edge_fade',
			array(
				'label'        => esc_html__( 'Fade Edges', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Logos', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'logo_height',
			array(
				'label'          => esc_html__( 'Logo Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 16, 'max' => 160 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 40 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 30 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-logos' => '--toaew-logos-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'          => esc_html__( 'Spacing', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 8, 'max' => 200 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 64 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 36 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-logos' => '--toaew-logos-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'grayscale',
			array(
				'label'        => esc_html__( 'Grayscale Until Hover', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'opacity',
			array(
				'label'     => esc_html__( 'Resting Opacity', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0.2, 'max' => 1, 'step' => 0.05 ) ),
				'default'   => array( 'size' => 0.65 ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-logos' => '--toaew-logos-opacity: {{SIZE}};',
				),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Space Between Rows', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 32 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-logos' => '--toaew-logos-row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'Logo Boxes', 'techoven-aew' ), 'selector' => '.toaew-logos__item', 'height' => true ),
				'logo' => array( 'type' => 'image', 'label' => esc_html__( 'Logos', 'techoven-aew' ), 'selector' => '.toaew-logos__img', 'hover' => '.toaew-logos__item:hover .toaew-logos__img' ),
			)
		);
	}

	/**
	 * Render one row.
	 *
	 * @param array  $logos     Logos in this row.
	 * @param string $direction left|right.
	 * @param string $prefix    Render attribute key prefix.
	 * @return void
	 */
	private function toaew_render_row( array $logos, $direction, $prefix ) {
		if ( empty( $logos ) ) {
			return;
		}
		?>
		<div class="toaew-logos__row<?php echo 'right' === $direction ? ' is-reverse' : ''; ?>">
			<ul class="toaew-logos__track">
				<?php foreach ( $logos as $i => $logo ) : ?>
					<?php
					$img = $this->toaew_image_html( $logo['image'] ?? array(), 'medium', array( 'class' => 'toaew-logos__img', 'alt' => $logo['name'] ?? '' ) );
					if ( '' === $img ) {
						continue;
					}
					$key = $prefix . $i;
					?>
					<li class="toaew-logos__item">
						<?php if ( ! empty( $logo['link']['url'] ) ) : ?>
							<?php $this->add_link_attributes( $key, $logo['link'] ); ?>
							<a <?php $this->print_render_attribute_string( $key ); ?>><?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?></a>
						<?php else : ?>
							<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_image_html(). ?>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Pause / play button for the marquee (WCAG 2.2.2).
	 *
	 * @param array  $settings Widget settings.
	 * @param string $class    BEM block class for styling.
	 * @return void
	 */
	private function toaew_render_pause_button( $settings, $class ) {
		$mode = toaew_css_choice( $settings['pause_button'] ?? 'focus', array( 'focus', 'always', 'none' ), 'focus' );

		if ( 'none' === $mode ) {
			return;
		}

		printf(
			'<button type="button" class="%1$s %1$s--%2$s" data-pause="%3$s" data-play="%4$s">%3$s</button>',
			esc_attr( $class ),
			esc_attr( $mode ),
			esc_attr__( 'Pause animation', 'techoven-aew' ),
			esc_attr__( 'Play animation', 'techoven-aew' )
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$logos    = ! empty( $settings['logos'] ) && is_array( $settings['logos'] ) ? $settings['logos'] : array();

		if ( empty( $logos ) ) {
			return;
		}

		$rows = array( 1 => array(), 2 => array() );
		foreach ( $logos as $logo ) {
			$rows[ '2' === (string) ( $logo['row'] ?? '1' ) ? 2 : 1 ][] = $logo;
		}

		$direction = toaew_css_choice( $settings['direction'] ?? 'left', array( 'left', 'right' ), 'left' );
		$classes   = array( 'toaew-logos' );
		if ( 'yes' === ( $settings['grayscale'] ?? 'yes' ) ) {
			$classes[] = 'is-grayscale';
		}
		if ( 'yes' === ( $settings['edge_fade'] ?? 'yes' ) ) {
			$classes[] = 'has-fade';
		}
		if ( 'yes' === ( $settings['pause_hover'] ?? 'yes' ) ) {
			$classes[] = 'pause-hover';
		}
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-speed="<?php echo esc_attr( (string) max( 5, min( 400, (int) ( $settings['speed'] ?? 50 ) ) ) ); ?>">
			<?php
			$this->toaew_render_row( $rows[1], $direction, 'logo_a_' );
			$this->toaew_render_row( $rows[2], 'left' === $direction ? 'right' : 'left', 'logo_b_' );
			?>
			<?php $this->toaew_render_pause_button( $settings, 'toaew-logos__pause' ); ?>
		</div>
		<?php
	}
}
