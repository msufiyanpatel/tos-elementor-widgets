<?php
/**
 * Widget: TO Scroll Gallery
 *
 * Portrait image gallery showing 6 at a time. Extra images appear in
 * later batches as the user scrolls through the pinned section.
 * Layout modes: alternating large/small, or equal sizes.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Scroll Gallery widget.
 */
class TOAEW_Widget_Scroll_Gallery extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-scroll-gallery', 'registered' ) ) {
			wp_register_style(
				'toaew-scroll-gallery',
				TOAEW_PLUGIN_URL . 'assets/css/scroll-gallery.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-scroll-gallery', 'registered' ) ) {
			wp_register_script(
				'toaew-scroll-gallery',
				TOAEW_PLUGIN_URL . 'assets/js/scroll-gallery.js',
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
		return 'toaew-scroll-gallery';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TO Scroll Gallery', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-group';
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
		return array( 'gallery', 'images', 'scroll', 'portrait', 'grid', 'batch', 'techoven' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-scroll-gallery' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-scroll-gallery' );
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

		$this->add_responsive_control(
			'visible_count',
			array(
				'label'          => esc_html__( 'Images Per Screen', 'techoven-aew' ),
				'description'    => esc_html__( 'How many portraits show at once. Extra images appear on later scroll steps.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::NUMBER,
				'min'            => 3,
				'max'            => 8,
				'step'           => 1,
				'default'        => 6,
				'tablet_default' => 4,
				'mobile_default' => 3,
				'selectors'      => array(
					'{{WRAPPER}} .toaew-sg' => '--toaew-sg-visible: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'scroll_per_page',
			array(
				'label'       => esc_html__( 'Scroll Distance Per Batch (%)', 'techoven-aew' ),
				'description' => esc_html__( 'Viewport height used for each batch while the gallery is pinned. Higher = slower change.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array(
					'%' => array(
						'min' => 40,
						'max' => 150,
					),
				),
				'default'     => array(
					'unit' => '%',
					'size' => 80,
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
					'size' => 16,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-sg' => '--toaew-sg-gap: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .toaew-sg__sticky' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'gallery_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => toaew_color_var_selectors( '--toaew-sg-bg', '{{WRAPPER}} .toaew-sg' ),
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
					'{{WRAPPER}} .toaew-sg' => '--toaew-sg-fit: {{VALUE}};',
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
					'{{WRAPPER}} .toaew-sg' => '--toaew-sg-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'large_scale',
			array(
				'label'       => esc_html__( 'Large Height Scale', 'techoven-aew' ),
				'description' => esc_html__( 'Relative height for large slots in alternate mode.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array(
					'px' => array(
						'min' => 100,
						'max' => 140,
					),
				),
				'default'     => array(
					'size' => 118,
				),
				'condition'   => array( 'size_mode' => 'alternate' ),
				'selectors'   => array(
					'{{WRAPPER}} .toaew-sg' => '--toaew-sg-large: calc( {{SIZE}} / 100 );',
				),
			)
		);

		$this->add_control(
			'small_scale',
			array(
				'label'     => esc_html__( 'Small Height Scale', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 60,
						'max' => 100,
					),
				),
				'default'   => array(
					'size' => 78,
				),
				'condition' => array( 'size_mode' => 'alternate' ),
				'selectors' => array(
					'{{WRAPPER}} .toaew-sg' => '--toaew-sg-small: calc( {{SIZE}} / 100 );',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'item_shadow',
				'selector' => '{{WRAPPER}} .toaew-sg__frame',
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

		$total   = count( $images );
		$visible = max( 3, min( 8, (int) ( $settings['visible_count'] ?? 6 ) ) );
		$pages   = (int) ceil( $total / $visible );
		$mode    = ( 'equal' === ( $settings['size_mode'] ?? 'alternate' ) ) ? 'equal' : 'alternate';
		$start   = ( 'small' === ( $settings['alternate_start'] ?? 'large' ) ) ? 'small' : 'large';
		$scroll  = ! empty( $settings['scroll_per_page']['size'] ) ? floatval( $settings['scroll_per_page']['size'] ) : 80;
		$aspect  = $this->toaew_aspect_css( isset( $settings['aspect_ratio'] ) ? $settings['aspect_ratio'] : '2/3' );
		$fit     = isset( $settings['image_fit'] ) ? $settings['image_fit'] : 'cover';
		$allowed_fit = array( 'cover', 'contain', 'fill' );

		if ( ! in_array( $fit, $allowed_fit, true ) ) {
			$fit = 'cover';
		}

		$bg = toaew_resolve_color( $settings, 'gallery_bg' );

		$style = array(
			'--toaew-sg-aspect:' . $aspect,
			'--toaew-sg-pages:' . $pages,
			'--toaew-sg-scroll:' . $scroll,
			'--toaew-sg-fit:' . $fit,
		);

		if ( '' !== $bg ) {
			$style[] = '--toaew-sg-bg:' . $bg;
		}

		$this->add_render_attribute(
			'root',
			array(
				'class'              => 'toaew-sg toaew-sg--' . $mode . ' toaew-sg--start-' . $start . ' toaew-sg--fit-' . $fit,
				'data-visible'       => (string) $visible,
				'data-total'         => (string) $total,
				'data-pages'         => (string) $pages,
				'data-scroll-pct'    => (string) $scroll,
				'data-size-mode'     => $mode,
				'data-alt-start'     => $start,
				'style'              => implode( ';', $style ) . ';',
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<div class="toaew-sg__spacer" aria-hidden="true"></div>
			<div class="toaew-sg__sticky">
				<div class="toaew-sg__row" role="list">
					<?php foreach ( $images as $index => $img ) : ?>
						<?php
						$slot   = $index % $visible;
						$is_lg  = false;

						if ( 'alternate' === $mode ) {
							$odd_large = ( 'large' === $start );
							$is_lg     = $odd_large ? ( 0 === $slot % 2 ) : ( 1 === $slot % 2 );
						}

						$size_class = ( 'equal' === $mode ) ? 'is-equal' : ( $is_lg ? 'is-large' : 'is-small' );
						$page_index = (int) floor( $index / $visible );
						?>
						<figure
							class="toaew-sg__item <?php echo esc_attr( $size_class ); ?>"
							role="listitem"
							data-index="<?php echo esc_attr( (string) $index ); ?>"
							data-page="<?php echo esc_attr( (string) $page_index ); ?>"
							data-slot="<?php echo esc_attr( (string) $slot ); ?>"
							style="--toaew-sg-slot: <?php echo esc_attr( (string) $slot ); ?>;"
							aria-hidden="<?php echo 0 === $page_index ? 'false' : 'true'; ?>"
						>
							<div class="toaew-sg__frame">
								<img
									class="toaew-sg__img"
									src="<?php echo esc_url( $img['url'] ); ?>"
									alt="<?php echo esc_attr( $img['alt'] ); ?>"
									loading="<?php echo 0 === $page_index ? 'eager' : 'lazy'; ?>"
									draggable="false"
								/>
							</div>
							<?php if ( '' !== $img['caption'] ) : ?>
								<figcaption class="toaew-sg__caption"><?php echo esc_html( $img['caption'] ); ?></figcaption>
							<?php endif; ?>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
