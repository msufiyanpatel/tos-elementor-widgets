<?php
/**
 * Widget: TOS Smart Posts Grid
 *
 * Posts / pages / any custom post type as a grid, masonry, list, featured-
 * first magazine grid or a carousel with 1–3 rows per slide (e.g. 9 cards
 * as 3 × 3). Numbered pages, "load more" or infinite scroll without page
 * reloads, and live filtering by a TOS Posts Filter Bar with the same
 * filter group.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Smart Posts Grid widget.
 */
class TOAEW_Widget_Posts_Grid extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'posts-grid';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-posts-grid';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Smart Posts Grid', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'posts', 'blog', 'grid', 'archive', 'cpt', 'carousel', 'masonry', 'loop', 'query', 'portfolio', 'tos' );
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		TOAEW_Query::add_query_controls( $this, 'q_' );
		$this->toaew_content_layout();
		$this->toaew_content_paging();
		TOAEW_Query::add_card_controls( $this, 'c_' );
		$this->toaew_style_card();
		$this->toaew_style_text();
		$this->toaew_style_nav();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'card' => array( 'type' => 'box', 'label' => esc_html__( 'Cards', 'techoven-aew' ), 'selector' => '.toaew-pc' ),
				'img' => array( 'type' => 'image', 'label' => esc_html__( 'Card Images', 'techoven-aew' ), 'selector' => '.toaew-pc__img-el', 'hover' => '.toaew-pc:hover .toaew-pc__img-el', 'size' => false ),
				'body' => array( 'type' => 'box', 'label' => esc_html__( 'Card Text Area', 'techoven-aew' ), 'selector' => '.toaew-pc__body' ),
				'badge' => array( 'type' => 'text', 'label' => esc_html__( 'Badge', 'techoven-aew' ), 'selector' => '.toaew-pc__badge', 'typo' => false, 'box' => true ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-pc__title', 'typo' => false, 'align' => true, 'hover' => '.toaew-pc:hover .toaew-pc__title' ),
				'excerpt' => array( 'type' => 'text', 'label' => esc_html__( 'Excerpt', 'techoven-aew' ), 'selector' => '.toaew-pc__excerpt', 'typo' => false, 'align' => true ),
				'meta' => array( 'type' => 'text', 'label' => esc_html__( 'Meta', 'techoven-aew' ), 'selector' => '.toaew-pc__meta', 'typo' => false ),
				'more' => array( 'type' => 'text', 'label' => esc_html__( 'Read More', 'techoven-aew' ), 'selector' => '.toaew-pc__more', 'hover' => '.toaew-pc:hover .toaew-pc__more' ),
				'arrow' => array( 'type' => 'icon', 'label' => esc_html__( 'Carousel Arrows', 'techoven-aew' ), 'selector' => '.toaew-pg__arrow' ),
				'pages' => array( 'type' => 'button', 'label' => esc_html__( 'Pagination / Load More', 'techoven-aew' ), 'selector' => '.toaew-pg__num, .toaew-pg__more', 'active' => '.toaew-pg__num.is-current' ),
			)
		);
	}

	/**
	 * Layout.
	 *
	 * @return void
	 */
	private function toaew_content_layout() {
		$this->start_controls_section( 'section_layout', array( 'label' => esc_html__( 'Layout', 'techoven-aew' ) ) );

		$this->add_control(
			'layout',
			array(
				'label'   => esc_html__( 'Layout', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'grid',
				'options' => array(
					'grid'     => esc_html__( 'Grid', 'techoven-aew' ),
					'masonry'  => esc_html__( 'Masonry', 'techoven-aew' ),
					'list'     => esc_html__( 'List', 'techoven-aew' ),
					'featured' => esc_html__( 'Featured first (magazine)', 'techoven-aew' ),
					'carousel' => esc_html__( 'Carousel (1–3 rows per slide)', 'techoven-aew' ),
				),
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
					'5' => '5',
					'6' => '6',
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-pg' => '--pg-cols: {{VALUE}};' ),
				'condition'      => array( 'layout!' => 'list' ),
			)
		);

		$this->add_responsive_control(
			'rows',
			array(
				'label'          => esc_html__( 'Rows Per Slide', 'techoven-aew' ),
				'description'    => esc_html__( 'e.g. 3 columns × 3 rows = 9 cards per slide.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '1',
				'tablet_default' => '1',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
				),
				'selectors'      => array( '{{WRAPPER}} .toaew-pg' => '--pg-rows: {{VALUE}};' ),
				'condition'      => array( 'layout' => 'carousel' ),
			)
		);

		$this->add_responsive_control(
			'gap',
			array(
				'label'          => esc_html__( 'Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 28 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 18 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-pg' => '--pg-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'peek',
			array(
				'label'          => esc_html__( 'Peek Of Next Slide', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 0 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 32 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-pg' => '--pg-peek: {{SIZE}}{{UNIT}};' ),
				'condition'      => array( 'layout' => 'carousel' ),
			)
		);

		foreach ( array(
			'arrows'   => array( esc_html__( 'Arrows', 'techoven-aew' ), 'yes' ),
			'dots'     => array( esc_html__( 'Dots', 'techoven-aew' ), 'yes' ),
			'autoplay' => array( esc_html__( 'Autoplay', 'techoven-aew' ), '' ),
			'loop'     => array( esc_html__( 'Loop', 'techoven-aew' ), 'yes' ),
		) as $key => $item ) {
			$this->add_control(
				$key,
				array(
					'label'        => $item[0],
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => $item[1],
					'condition'    => array( 'layout' => 'carousel' ),
				)
			);
		}

		$this->add_control(
			'delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (seconds)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 5,
				'min'       => 2,
				'max'       => 30,
				'condition' => array(
					'layout'   => 'carousel',
					'autoplay' => 'yes',
				),
			)
		);

		$this->add_control(
			'hover',
			array(
				'label'     => esc_html__( 'Card Hover', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'lift',
				'options'   => array(
					'lift' => esc_html__( 'Lift', 'techoven-aew' ),
					'zoom' => esc_html__( 'Zoom image', 'techoven-aew' ),
					'none' => esc_html__( 'None', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Pagination + filter group.
	 *
	 * @return void
	 */
	private function toaew_content_paging() {
		$this->start_controls_section( 'section_paging', array( 'label' => esc_html__( 'Pagination & Filters', 'techoven-aew' ) ) );

		$this->add_control(
			'pagination',
			array(
				'label'     => esc_html__( 'Pagination', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'none',
				'options'   => array(
					'none'     => esc_html__( 'None', 'techoven-aew' ),
					'numbers'  => esc_html__( 'Numbers', 'techoven-aew' ),
					'more'     => esc_html__( '"Load more" button', 'techoven-aew' ),
					'infinite' => esc_html__( 'Infinite scroll', 'techoven-aew' ),
				),
				'condition' => array( 'layout!' => 'carousel' ),
			)
		);

		$this->add_control(
			'more_text',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Load more', 'techoven-aew' ),
				'condition' => array(
					'pagination' => array( 'more', 'infinite' ),
					'layout!'    => 'carousel',
				),
			)
		);

		$this->add_control(
			'group',
			array(
				'label'       => esc_html__( 'Filter Group ID', 'techoven-aew' ),
				'description' => esc_html__( 'Give a TOS Posts Filter Bar the same ID to filter this grid. Empty = not filterable.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => 'blog',
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Card style.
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

		$this->toaew_color( 'card_bg', esc_html__( 'Background', 'techoven-aew' ), '--pc-bg', '{{WRAPPER}} .toaew-pg', '#FFFFFF' );
		$this->toaew_color( 'card_border', esc_html__( 'Border', 'techoven-aew' ), '--pc-border', '{{WRAPPER}} .toaew-pg', 'rgba(0,0,0,0.07)' );

		$this->add_responsive_control(
			'card_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 16 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-pg' => '--pc-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'card_pad',
			array(
				'label'      => esc_html__( 'Text Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 22 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-pg' => '--pc-pad: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .toaew-pc',
			)
		);

		$this->toaew_color( 'overlay', esc_html__( 'Overlay Shade (overlay / reveal cards)', 'techoven-aew' ), '--pc-shade', '{{WRAPPER}} .toaew-pg', 'rgba(10,12,20,0.72)' );

		$this->end_controls_section();
	}

	/**
	 * Text style.
	 *
	 * @return void
	 */
	private function toaew_style_text() {
		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Card Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'selectors' => array( '{{WRAPPER}} .toaew-pg' => '--pc-title: {{VALUE}};' ),
			)
		);
		$this->toaew_typography( 'title_typography', esc_html__( 'Title Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pc__title', array( 'weight' => '700', 'size' => 20, 'size_mobile' => 18, 'line_height' => 1.25 ) );

		$this->add_control(
			'text_color',
			array(
				'label'     => esc_html__( 'Excerpt & Meta', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=text' ),
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-pg' => '--pc-text: {{VALUE}};' ),
			)
		);
		$this->toaew_typography( 'text_typography', esc_html__( 'Excerpt Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pc__excerpt', array( 'size' => 15, 'line_height' => 1.6 ) );
		$this->toaew_typography( 'meta_typography', esc_html__( 'Meta Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pc__meta', array( 'size' => 13 ) );

		$this->add_control(
			'accent',
			array(
				'label'     => esc_html__( 'Badge & "Read More"', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-pg' => '--pc-accent: {{VALUE}};' ),
			)
		);
		$this->toaew_typography( 'badge_typography', esc_html__( 'Badge Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pc__badge', array( 'weight' => '600', 'size' => 12, 'transform' => 'uppercase', 'spacing' => 0.08 ) );

		$this->end_controls_section();
	}

	/**
	 * Arrows, dots, pagination.
	 *
	 * @return void
	 */
	private function toaew_style_nav() {
		$this->start_controls_section(
			'section_style_nav',
			array(
				'label' => esc_html__( 'Arrows, Dots & Pagination', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_color( 'nav_color', esc_html__( 'Colour', 'techoven-aew' ), '--pg-nav', '{{WRAPPER}} .toaew-pg', '#111827' );
		$this->toaew_color( 'nav_bg', esc_html__( 'Background', 'techoven-aew' ), '--pg-nav-bg', '{{WRAPPER}} .toaew-pg', '#FFFFFF' );
		$this->toaew_color( 'nav_active', esc_html__( 'Active / Hover', 'techoven-aew' ), '--pg-nav-active', '{{WRAPPER}} .toaew-pg', '#2A6CF0' );

		$this->end_controls_section();
	}

	/**
	 * Cards for one page (used on first render and by the REST route).
	 *
	 * @param int   $page  Page.
	 * @param array $state Clean filter state.
	 * @param array $ctx   Query context.
	 * @return array{html:string,page:int,pages:int,found:int}
	 */
	public function toaew_items( $page, array $state, array $ctx ) {
		$s      = $this->get_settings_for_display();
		$args   = TOAEW_Query::args( $s, 'q_', $state, $page, $ctx );
		$query  = new WP_Query( $args );
		$layout = (string) ( $s['layout'] ?? 'grid' );
		$html   = '';
		$i      = 0;

		while ( $query->have_posts() ) {
			$query->the_post();
			$extra = 'featured' === $layout && 0 === $i && (int) $page <= 1 ? 'is-featured' : '';
			$html .= '<div class="toaew-pg__item">' . TOAEW_Query::card( get_the_ID(), $s, 'c_', $extra ) . '</div>';
			++$i;
		}
		wp_reset_postdata();

		$found = (int) $query->found_posts;
		$per   = max( 1, (int) $args['posts_per_page'] );
		$skip  = max( 0, (int) ( $s['q_offset'] ?? 0 ) );
		$pages = 'manual' === ( $s['q_source'] ?? '' ) ? 1 : (int) ceil( max( 0, $found - $skip ) / $per );

		return array(
			'html'  => $html,
			'page'  => max( 1, (int) $page ),
			'pages' => max( 1, $pages ),
			'found' => $found,
		);
	}

	/**
	 * Numbered pagination (real links: works without JavaScript too).
	 *
	 * @param int $page  Current page.
	 * @param int $pages Pages.
	 * @return string
	 */
	private function toaew_numbers( $page, $pages ) {
		if ( $pages < 2 ) {
			return '';
		}
		$key  = 'pg-' . $this->get_id();
		$link = function ( $n ) use ( $key ) {
			return esc_url( add_query_arg( $key, $n ) );
		};
		$out  = '';
		if ( $page > 1 ) {
			$out .= '<a class="toaew-pg__num toaew-pg__prev" href="' . $link( $page - 1 ) . '" data-page="' . ( $page - 1 ) . '" aria-label="' . esc_attr__( 'Previous page', 'techoven-aew' ) . '">‹</a>';
		}
		$last = 0;
		for ( $n = 1; $n <= $pages; $n++ ) {
			if ( 1 === $n || $pages === $n || abs( $n - $page ) <= 1 ) {
				if ( $last && $n - $last > 1 ) {
					$out .= '<span class="toaew-pg__gap" aria-hidden="true">…</span>';
				}
				$current = $n === $page;
				$out    .= '<a class="toaew-pg__num' . ( $current ? ' is-current' : '' ) . '" href="' . $link( $n ) . '" data-page="' . $n . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . $n . '</a>';
				$last    = $n;
			}
		}
		if ( $page < $pages ) {
			$out .= '<a class="toaew-pg__num toaew-pg__next" href="' . $link( $page + 1 ) . '" data-page="' . ( $page + 1 ) . '" aria-label="' . esc_attr__( 'Next page', 'techoven-aew' ) . '">›</a>';
		}
		return $out;
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s          = $this->get_settings_for_display();
		$layout     = toaew_css_choice( $s['layout'] ?? 'grid', array( 'grid', 'masonry', 'list', 'featured', 'carousel' ), 'grid' );
		$pagination = 'carousel' === $layout ? 'none' : toaew_css_choice( $s['pagination'] ?? 'none', array( 'none', 'numbers', 'more', 'infinite' ), 'none' );
		$group      = sanitize_key( (string) ( $s['group'] ?? '' ) );
		$state      = TOAEW_Query::state_from_request( $group );
		$ctx        = TOAEW_Query::current_context();
		$key        = 'pg-' . $this->get_id();
		$page       = 'numbers' === $pagination && isset( $_GET[ $key ] ) ? max( 1, absint( $_GET[ $key ] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public page number.
		$result     = $this->toaew_items( $page, $state, $ctx );

		$doc = 0;
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->documents ) ) {
			$current = \Elementor\Plugin::$instance->documents->get_current();
			$doc     = $current ? (int) $current->get_main_id() : 0;
		}
		if ( ! $doc ) {
			$doc = (int) get_the_ID();
		}

		$config = array(
			'rest'       => esc_url_raw( rest_url( 'toaew/v1/posts' ) ),
			'doc'        => $doc,
			'el'         => $this->get_id(),
			'ctx'        => TOAEW_Query::sign( $ctx ),
			'group'      => $group,
			'layout'     => $layout,
			'pagination' => $pagination,
			'page'       => $result['page'],
			'pages'      => $result['pages'],
			'state'      => $state,
			'autoplay'   => 'carousel' === $layout && 'yes' === ( $s['autoplay'] ?? '' ),
			'delay'      => max( 2, min( 30, (int) ( $s['delay'] ?? 5 ) ) ) * 1000,
			'loop'       => 'yes' === ( $s['loop'] ?? 'yes' ),
		);
		$classes = 'toaew-pg toaew-pg--' . $layout . ' toaew-pg--hover-' . toaew_css_choice( $s['hover'] ?? 'lift', array( 'lift', 'zoom', 'none' ), 'lift' );
		$empty   = (string) ( $s['q_empty'] ?? '' );
		$uid     = 'toaew-pg-' . $this->get_id();
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<div class="toaew-pg__viewport">
				<div class="toaew-pg__items" id="<?php echo esc_attr( $uid ); ?>">
					<?php echo $result['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts in TOAEW_Query::card(). ?>
				</div>
			</div>
			<p class="toaew-pg__empty"<?php echo '' === $result['html'] ? '' : ' hidden'; ?>><?php echo esc_html( $empty ); ?></p>
			<p class="toaew-pg__status" role="status" aria-live="polite"></p>

			<?php if ( 'carousel' === $layout ) : ?>
				<div class="toaew-pg__nav">
					<div class="toaew-pg__dots<?php echo 'yes' === ( $s['dots'] ?? 'yes' ) ? '' : ' is-hidden'; ?>" aria-hidden="true"></div>
					<div class="toaew-pg__arrows<?php echo 'yes' === ( $s['arrows'] ?? 'yes' ) ? '' : ' is-hidden'; ?>">
						<button type="button" class="toaew-pg__arrow toaew-pg__arrow--prev" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-label="<?php esc_attr_e( 'Previous', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7"/></svg></button>
						<button type="button" class="toaew-pg__arrow toaew-pg__arrow--next" aria-controls="<?php echo esc_attr( $uid ); ?>" aria-label="<?php esc_attr_e( 'Next', 'techoven-aew' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7"/></svg></button>
					</div>
				</div>
			<?php elseif ( 'numbers' === $pagination ) : ?>
				<nav class="toaew-pg__pages" aria-label="<?php esc_attr_e( 'Pagination', 'techoven-aew' ); ?>"><?php echo $this->toaew_numbers( $result['page'], $result['pages'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in toaew_numbers(). ?></nav>
			<?php elseif ( 'more' === $pagination || 'infinite' === $pagination ) : ?>
				<div class="toaew-pg__more-wrap"<?php echo $result['pages'] > 1 ? '' : ' hidden'; ?>>
					<button type="button" class="toaew-pg__more"><?php echo esc_html( $s['more_text'] ?? '' ); ?></button>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}
}
