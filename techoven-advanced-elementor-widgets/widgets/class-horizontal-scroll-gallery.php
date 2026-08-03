<?php
/**
 * Widget: TO Horizontal Scroll Gallery
 *
 * Portrait images in a horizontal row. Vertical page scroll drives
 * horizontal motion: scroll down → right-to-left; scroll up → left-to-right.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Horizontal Scroll Gallery widget.
 */
class TOAEW_Widget_Horizontal_Scroll_Gallery extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-horizontal-scroll-gallery', 'registered' ) ) {
			wp_register_style(
				'toaew-horizontal-scroll-gallery',
				TOAEW_PLUGIN_URL . 'assets/css/horizontal-scroll-gallery.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-horizontal-scroll-gallery', 'registered' ) ) {
			wp_register_script(
				'toaew-horizontal-scroll-gallery',
				TOAEW_PLUGIN_URL . 'assets/js/horizontal-scroll-gallery.js',
				array( 'jquery', 'elementor-frontend' ),
				TOAEW_VERSION,
				true
			);
		}
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-horizontal-scroll-gallery';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TO Horizontal Scroll Gallery', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-slider-push';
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
		return array( 'gallery', 'horizontal', 'scroll', 'images', 'portrait', 'parallax', 'techoven' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-horizontal-scroll-gallery' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-horizontal-scroll-gallery' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_images();
		$this->toaew_content_layout();
		$this->toaew_style_gallery();
		$this->toaew_style_items();
	}

	/**
	 * Demo images (portrait Unsplash) — 10 placeholders.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_images() {
		$urls = array(
			'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1534528741775-53994d69daeb?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?auto=format&fit=crop&w=600&h=900&q=80',
			'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=600&h=900&q=80',
		);

		$items = array();

		foreach ( $urls as $i => $url ) {
			$items[] = array(
				'image' => array(
					'url' => $url,
					'id'  => 0,
					'alt' => sprintf(
						/* translators: %d: image number */
						esc_html__( 'Gallery image %d', 'techoven-aew' ),
						$i + 1
					),
				),
			);
		}

		return $items;
	}

	/**
	 * Images repeater.
	 *
	 * @return void
	 */
	private function toaew_content_images() {
		$this->start_controls_section(
			'section_images',
			array(
				'label' => esc_html__( 'Images', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'caption',
			array(
				'label'   => esc_html__( 'Caption (optional)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'images',
			array(
				'label'       => esc_html__( 'Gallery Images', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->toaew_default_images(),
				'title_field' => '{{{ caption || "Image" }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Layout / scroll behavior.
	 *
	 * @return void
	 */
	private function toaew_content_layout() {
		$this->start_controls_section(
			'section_layout',
			array(
				'label' => esc_html__( 'Layout & Scroll', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'size_mode',
			array(
				'label'   => esc_html__( 'Image Sizes', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'alternate',
				'options' => array(
					'alternate' => esc_html__( 'Alternate (large / small)', 'techoven-aew' ),
					'equal'     => esc_html__( 'Equal size', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'alternate_start',
			array(
				'label'     => esc_html__( 'Alternate Starts With', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'large',
				'options'   => array(
					'large' => esc_html__( 'Large', 'techoven-aew' ),
					'small' => esc_html__( 'Small', 'techoven-aew' ),
				),
				'condition' => array( 'size_mode' => 'alternate' ),
			)
		);

		$this->add_responsive_control(
			'visible_count',
			array(
				'label'          => esc_html__( 'Images Visible (approx.)', 'techoven-aew' ),
				'description'    => esc_html__( 'How many portraits fit on screen at once. Controls item width.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'min'            => 3,
				'max'            => 8,
				'step'           => 1,
				'default'        => 5,
				'tablet_default' => 4,
				'mobile_default' => 3,
				'selectors'      => array(
					'{{WRAPPER}} .toaew-hsg' => '--toaew-hsg-visible: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'scroll_distance',
			array(
				'label'       => esc_html__( 'Scroll Distance (%)', 'techoven-aew' ),
				'description' => esc_html__( 'Viewport height used while the gallery is pinned. Higher = slower horizontal move.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array(
					'%' => array(
						'min' => 80,
						'max' => 400,
					),
				),
				'default'     => array(
					'unit' => '%',
					'size' => 200,
				),
			)
		);

		$this->add_control(
			'scroll_direction',
			array(
				'label'   => esc_html__( 'Scroll Down Moves', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'rtl',
				'options' => array(
					'rtl' => esc_html__( 'Right → Left', 'techoven-aew' ),
					'ltr' => esc_html__( 'Left → Right', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Gallery wrapper styles.
	 *
	 * @return void
	 */
	private function toaew_style_gallery() {
		$this->start_controls_section(
			'section_style_gallery',
			array(
				'label' => esc_html__( 'Gallery', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'items_gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 4,
						'max' => 48,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 18,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hsg' => '--toaew-hsg-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'gallery_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hsg__sticky' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'gallery_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => toaew_color_var_selectors( '--toaew-hsg-bg', '{{WRAPPER}} .toaew-hsg' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Item / portrait styles.
	 *
	 * @return void
	 */
	private function toaew_style_items() {
		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => esc_html__( 'Images', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'aspect_ratio',
			array(
				'label'   => esc_html__( 'Portrait Ratio', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => '2/3',
				'options' => array(
					'3/4'  => '3:4',
					'2/3'  => '2:3',
					'9/16' => '9:16',
					'1/2'  => '1:2',
				),
			)
		);

		$this->add_control(
			'image_fit',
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
					'{{WRAPPER}} .toaew-hsg' => '--toaew-hsg-fit: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'item_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 40,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 16,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-hsg' => '--toaew-hsg-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_shadow',
				'selector' => '{{WRAPPER}} .toaew-hsg__frame',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Map aspect select to CSS value.
	 *
	 * @param string $ratio Control value.
	 * @return string
	 */
	private function toaew_aspect_css( $ratio ) {
		$map = array(
			'3/4'  => '3 / 4',
			'2/3'  => '2 / 3',
			'9/16' => '9 / 16',
			'1/2'  => '1 / 2',
		);

		return isset( $map[ $ratio ] ) ? $map[ $ratio ] : '2 / 3';
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$raw      = ! empty( $settings['images'] ) && is_array( $settings['images'] ) ? $settings['images'] : array();

		$images = array();

		foreach ( $raw as $row ) {
			$url = isset( $row['image']['url'] ) ? $row['image']['url'] : '';
			if ( '' === $url ) {
				continue;
			}

			$images[] = array(
				'url'     => $url,
				'alt'     => ! empty( $row['image']['alt'] ) ? $row['image']['alt'] : ( isset( $row['caption'] ) ? $row['caption'] : '' ),
				'caption' => isset( $row['caption'] ) ? $row['caption'] : '',
			);
		}

		if ( empty( $images ) ) {
			return;
		}

		$total    = count( $images );
		$visible  = max( 3, min( 8, (int) ( $settings['visible_count'] ?? 5 ) ) );
		$mode     = ( 'equal' === ( $settings['size_mode'] ?? 'alternate' ) ) ? 'equal' : 'alternate';
		$start    = ( 'small' === ( $settings['alternate_start'] ?? 'large' ) ) ? 'small' : 'large';
		$scroll   = ! empty( $settings['scroll_distance']['size'] ) ? floatval( $settings['scroll_distance']['size'] ) : 200;
		$direction = ( 'ltr' === ( $settings['scroll_direction'] ?? 'rtl' ) ) ? 'ltr' : 'rtl';
		$aspect   = $this->toaew_aspect_css( isset( $settings['aspect_ratio'] ) ? $settings['aspect_ratio'] : '2/3' );
		$fit      = isset( $settings['image_fit'] ) ? $settings['image_fit'] : 'cover';
		$allowed_fit = array( 'cover', 'contain', 'fill' );

		if ( ! in_array( $fit, $allowed_fit, true ) ) {
			$fit = 'cover';
		}

		$bg = toaew_resolve_color( $settings, 'gallery_bg' );

		$style = array(
			'--toaew-hsg-aspect:' . $aspect,
			'--toaew-hsg-scroll:' . $scroll,
			'--toaew-hsg-fit:' . $fit,
		);

		if ( '' !== $bg ) {
			$style[] = '--toaew-hsg-bg:' . $bg;
		}

		$this->add_render_attribute(
			'root',
			array(
				'class'            => 'toaew-hsg toaew-hsg--' . $mode . ' toaew-hsg--start-' . $start . ' toaew-hsg--fit-' . $fit,
				'data-visible'     => (string) $visible,
				'data-total'       => (string) $total,
				'data-scroll-pct'  => (string) $scroll,
				'data-direction'   => $direction,
				'data-size-mode'   => $mode,
				'data-alt-start'   => $start,
				'style'            => implode( ';', $style ) . ';',
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<div class="toaew-hsg__spacer" aria-hidden="true"></div>
			<div class="toaew-hsg__sticky">
				<div class="toaew-hsg__viewport">
					<div class="toaew-hsg__track" role="list">
						<?php foreach ( $images as $index => $img ) : ?>
							<?php
							$odd_large = ( 'large' === $start );
							$is_lg     = ( 'alternate' === $mode )
								? ( $odd_large ? ( 0 === $index % 2 ) : ( 1 === $index % 2 ) )
								: false;
							$size_class = ( 'equal' === $mode ) ? 'is-equal' : ( $is_lg ? 'is-large' : 'is-small' );
							?>
							<figure
								class="toaew-hsg__item <?php echo esc_attr( $size_class ); ?>"
								role="listitem"
								data-index="<?php echo esc_attr( (string) $index ); ?>"
							>
								<div class="toaew-hsg__frame">
									<img
										class="toaew-hsg__img"
										src="<?php echo esc_url( $img['url'] ); ?>"
										alt="<?php echo esc_attr( $img['alt'] ); ?>"
										loading="<?php echo $index < $visible ? 'eager' : 'lazy'; ?>"
										draggable="false"
									/>
								</div>
								<?php if ( '' !== $img['caption'] ) : ?>
									<figcaption class="toaew-hsg__caption"><?php echo esc_html( $img['caption'] ); ?></figcaption>
								<?php endif; ?>
							</figure>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
