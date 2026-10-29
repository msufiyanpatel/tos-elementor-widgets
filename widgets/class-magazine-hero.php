<?php
/**
 * Widget: TOS Magazine Hero
 *
 * One big story plus 2–4 smaller ones in five editorial layouts, from any
 * query (latest, a category, hand-picked, current archive…). Overlay cards
 * with category badge and meta. Phones: stacked list or swipe carousel.
 * CSS only — no script.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Magazine Hero widget.
 */
class TOAEW_Widget_Magazine_Hero extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'magazine-hero';

	/**
	 * No frontend script.
	 *
	 * @var bool
	 */
	protected $toaew_has_script = false;

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-magazine-hero';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Magazine Hero', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'magazine', 'news', 'featured', 'posts', 'blog', 'hero', 'editorial', 'tos' );
	}

	/**
	 * Layout → number of posts.
	 *
	 * @return array<string, array{0:string,1:int}>
	 */
	public static function toaew_layouts() {
		return array(
			'big-left'   => array( __( 'Big left · 2 stacked right', 'techoven-aew' ), 3 ),
			'big-left-4' => array( __( 'Big left · 4 small right', 'techoven-aew' ), 5 ),
			'big-center' => array( __( 'Big center · 2 left · 2 right', 'techoven-aew' ), 5 ),
			'big-top'    => array( __( 'Big on top · 3 below', 'techoven-aew' ), 4 ),
			'three'      => array( __( 'Three equal columns', 'techoven-aew' ), 3 ),
		);
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		TOAEW_Query::add_query_controls( $this, 'q_', array(), 5 );

		$this->start_controls_section( 'section_layout', array( 'label' => esc_html__( 'Layout', 'techoven-aew' ) ) );

		$options = array();
		foreach ( self::toaew_layouts() as $key => $def ) {
			$options[ $key ] = esc_html( $def[0] );
		}
		$this->add_control(
			'layout',
			array(
				'label'       => esc_html__( 'Layout', 'techoven-aew' ),
				'description' => esc_html__( 'Uses as many posts as the layout needs.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'big-left',
				'options'     => $options,
			)
		);

		$this->add_responsive_control(
			'height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array( 'min' => 300, 'max' => 1000 ),
					'vh' => array( 'min' => 40, 'max' => 100 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 580 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 520 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-mag' => '--mag-h: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 12 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-mag' => '--mag-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'mobile',
			array(
				'label'   => esc_html__( 'On Phones', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'stack',
				'options' => array(
					'stack' => esc_html__( 'Big story, then a compact list', 'techoven-aew' ),
					'swipe' => esc_html__( 'Swipe carousel', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'badge_tax',
			array(
				'label'     => esc_html__( 'Category Badge From', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'category',
				'options'   => TOAEW_Query::taxonomy_options(),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'meta',
			array(
				'label'       => esc_html__( 'Meta', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'default'     => array( 'date', 'reading' ),
				'options'     => array(
					'date'    => esc_html__( 'Date', 'techoven-aew' ),
					'author'  => esc_html__( 'Author', 'techoven-aew' ),
					'reading' => esc_html__( 'Reading time', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'excerpt',
			array(
				'label'        => esc_html__( 'Excerpt On The Big Story', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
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
		$this->toaew_color( 'shade', esc_html__( 'Image Shade', 'techoven-aew' ), '--mag-shade', '{{WRAPPER}} .toaew-mag', 'rgba(8,10,18,0.78)' );
		$this->toaew_color( 'text', esc_html__( 'Text', 'techoven-aew' ), '--mag-text', '{{WRAPPER}} .toaew-mag', '#FFFFFF' );
		$this->add_control(
			'badge_bg',
			array(
				'label'     => esc_html__( 'Badge', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'selectors' => array( '{{WRAPPER}} .toaew-mag' => '--mag-badge: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-mag' => '--mag-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->toaew_typography( 'big_typography', esc_html__( 'Big Title', 'techoven-aew' ), '{{WRAPPER}} .toaew-mag__item.is-big .toaew-mag__title', array( 'weight' => '800', 'size' => 38, 'size_tablet' => 30, 'size_mobile' => 24, 'line_height' => 1.1 ) );
		$this->toaew_typography( 'small_typography', esc_html__( 'Small Titles', 'techoven-aew' ), '{{WRAPPER}} .toaew-mag__item:not(.is-big) .toaew-mag__title', array( 'weight' => '700', 'size' => 18, 'size_mobile' => 16, 'line_height' => 1.25 ) );
		$this->toaew_typography( 'meta_typography', esc_html__( 'Meta & Excerpt', 'techoven-aew' ), '{{WRAPPER}} .toaew-mag__meta, {{WRAPPER}} .toaew-mag__excerpt', array( 'size' => 13 ) );
		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'Stories', 'techoven-aew' ), 'selector' => '.toaew-mag__item' ),
				'img' => array( 'type' => 'image', 'label' => esc_html__( 'Story Images', 'techoven-aew' ), 'selector' => '.toaew-mag__img', 'hover' => '.toaew-mag__item:hover .toaew-mag__img', 'size' => false ),
				'body' => array( 'type' => 'box', 'label' => esc_html__( 'Story Text Area', 'techoven-aew' ), 'selector' => '.toaew-mag__body' ),
				'badge' => array( 'type' => 'text', 'label' => esc_html__( 'Badge', 'techoven-aew' ), 'selector' => '.toaew-mag__badge', 'box' => true ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Titles', 'techoven-aew' ), 'selector' => '.toaew-mag__title', 'typo' => false, 'hover' => '.toaew-mag__item:hover .toaew-mag__title' ),
				'excerpt' => array( 'type' => 'text', 'label' => esc_html__( 'Excerpt', 'techoven-aew' ), 'selector' => '.toaew-mag__excerpt', 'typo' => false ),
				'meta' => array( 'type' => 'text', 'label' => esc_html__( 'Meta', 'techoven-aew' ), 'selector' => '.toaew-mag__meta', 'typo' => false ),
			)
		);
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s       = $this->get_settings_for_display();
		$layouts = self::toaew_layouts();
		$layout  = isset( $layouts[ $s['layout'] ?? '' ] ) ? $s['layout'] : 'big-left';
		$need    = $layouts[ $layout ][1];
		$s['q_per_page'] = $need;
		$query   = new WP_Query( TOAEW_Query::args( $s, 'q_', TOAEW_Query::clean_state( array() ), 1, TOAEW_Query::current_context() ) );

		if ( ! $query->have_posts() ) {
			if ( $this->toaew_is_edit_mode() ) {
				echo '<p>' . esc_html( (string) ( $s['q_empty'] ?? '' ) ) . '</p>';
			}
			return;
		}

		$tag     = toaew_heading_tag( $s['title_tag'] ?? 'h2', 'h2' );
		$meta    = (array) ( $s['meta'] ?? array( 'date', 'reading' ) );
		$big_idx = 'big-center' === $layout ? 2 : 0;
		$posts   = array();
		while ( $query->have_posts() ) {
			$query->the_post();
			$posts[] = get_the_ID();
		}
		wp_reset_postdata();

		// Big-center: big story is the first post but sits in the middle.
		if ( 'big-center' === $layout && count( $posts ) >= 3 ) {
			$first = array_shift( $posts );
			array_splice( $posts, 2, 0, array( $first ) );
		}
		?>
		<div class="toaew-mag toaew-mag--<?php echo esc_attr( $layout ); ?> toaew-mag--m-<?php echo 'swipe' === ( $s['mobile'] ?? 'stack' ) ? 'swipe' : 'stack'; ?>">
			<?php foreach ( $posts as $i => $id ) : ?>
				<?php
				$big   = ( 'three' !== $layout ) && $i === $big_idx;
				$badge = TOAEW_Query::first_term( $id, (string) ( $s['badge_tax'] ?? 'category' ) );
				$bits  = array();
				if ( in_array( 'date', $meta, true ) ) {
					$bits[] = '<time datetime="' . esc_attr( get_the_date( 'c', $id ) ) . '">' . esc_html( get_the_date( '', $id ) ) . '</time>';
				}
				if ( in_array( 'author', $meta, true ) ) {
					$bits[] = esc_html( get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $id ) ) );
				}
				if ( in_array( 'reading', $meta, true ) ) {
					/* translators: %d: minutes. */
					$bits[] = esc_html( sprintf( __( '%d min read', 'techoven-aew' ), TOAEW_Query::reading_minutes( $id ) ) );
				}
				?>
				<article class="toaew-mag__item toaew-mag__item--<?php echo (int) ( $i + 1 ); ?><?php echo $big ? ' is-big' : ''; ?>">
					<?php if ( has_post_thumbnail( $id ) ) : ?>
						<?php echo get_the_post_thumbnail( $id, $big ? 'large' : 'medium_large', array( 'class' => 'toaew-mag__img', 'alt' => '', 'loading' => $big ? 'eager' : 'lazy' ) ); ?>
					<?php endif; ?>
					<div class="toaew-mag__body">
						<?php if ( '' !== $badge ) : ?>
							<span class="toaew-mag__badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
						<<?php echo esc_html( $tag ); ?> class="toaew-mag__title"><a class="toaew-mag__link" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></<?php echo esc_html( $tag ); ?>>
						<?php if ( $big && 'yes' === ( $s['excerpt'] ?? 'yes' ) ) : ?>
							<p class="toaew-mag__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt( $id ), 26, '…' ) ); ?></p>
						<?php endif; ?>
						<?php if ( $bits ) : ?>
							<div class="toaew-mag__meta"><?php echo implode( '<span aria-hidden="true">·</span>', $bits ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></div>
						<?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
