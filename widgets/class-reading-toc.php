<?php
/**
 * Widget: TOS Reading Progress + TOC
 *
 * Reads the headings of the article on the page (any selector — the Post
 * Content widget by default) and builds a table of contents with the
 * current section highlighted, a reading-progress bar (top/bottom of the
 * screen or inside the widget) and reading time. Phones: a floating pill
 * with the current section and a progress ring that opens the TOC as a
 * bottom sheet.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reading Progress + TOC widget.
 */
class TOAEW_Widget_Reading_Toc extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'reading-toc';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-reading-toc';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Reading Progress + TOC', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-table-of-contents';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'toc', 'table of contents', 'reading', 'progress', 'scroll', 'blog', 'article', 'tos' );
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section( 'section_content', array( 'label' => esc_html__( 'Article', 'techoven-aew' ) ) );

		$this->add_control(
			'selector',
			array(
				'label'       => esc_html__( 'Article Selector', 'techoven-aew' ),
				'description' => esc_html__( 'Where the headings and the reading length come from. Default finds the Post Content widget or the theme\'s article.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '.elementor-widget-theme-post-content, .entry-content, article',
				'label_block' => true,
				'ai'          => array( 'active' => false ),
			)
		);

		$this->add_control(
			'levels',
			array(
				'label'       => esc_html__( 'Headings', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'default'     => array( 'h2', 'h3' ),
				'options'     => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				),
			)
		);

		$this->add_control(
			'exclude',
			array(
				'label'       => esc_html__( 'Skip Headings Matching', 'techoven-aew' ),
				'description' => esc_html__( 'CSS selector, e.g. .no-toc', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '.no-toc',
				'ai'          => array( 'active' => false ),
			)
		);

		$this->add_control(
			'min',
			array(
				'label'   => esc_html__( 'Hide TOC Below (headings)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 2,
				'min'     => 1,
				'max'     => 10,
			)
		);

		$this->add_control(
			'scroll_offset',
			array(
				'label'       => esc_html__( 'Scroll Offset (px)', 'techoven-aew' ),
				'description' => esc_html__( 'Space kept above a heading after a click — set it to your sticky header height.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 90,
				'min'         => 0,
				'max'         => 400,
			)
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_toc', array( 'label' => esc_html__( 'Table of Contents', 'techoven-aew' ) ) );

		$this->add_control(
			'show_toc',
			array(
				'label'        => esc_html__( 'Show TOC', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'title',
			array(
				'label'     => esc_html__( 'Title', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'On this page', 'techoven-aew' ),
				'condition' => array( 'show_toc' => 'yes' ),
			)
		);

		$this->add_control(
			'numbered',
			array(
				'label'        => esc_html__( 'Numbered (1, 1.1, 1.2…)', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'show_toc' => 'yes' ),
			)
		);

		$this->add_control(
			'marker',
			array(
				'label'     => esc_html__( 'Current Section', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'bar',
				'options'   => array(
					'bar'  => esc_html__( 'Side bar', 'techoven-aew' ),
					'dot'  => esc_html__( 'Dot', 'techoven-aew' ),
					'pill' => esc_html__( 'Filled pill', 'techoven-aew' ),
					'bold' => esc_html__( 'Colour only', 'techoven-aew' ),
				),
				'condition' => array( 'show_toc' => 'yes' ),
			)
		);

		$this->add_control(
			'collapsible',
			array(
				'label'        => esc_html__( 'Collapsible', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'show_toc' => 'yes' ),
			)
		);

		$this->add_control(
			'collapsed',
			array(
				'label'        => esc_html__( 'Start Collapsed', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array(
					'show_toc'    => 'yes',
					'collapsible' => 'yes',
				),
			)
		);

		// Not "sticky": Elementor Pro gives every widget a control by that name.
		$this->add_control(
			'toc_sticky',
			array(
				'label'        => esc_html__( 'Sticky', 'techoven-aew' ),
				'description'  => esc_html__( 'Put the widget in a sidebar column; it follows while the article scrolls.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'show_toc' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'sticky_top',
			array(
				'label'      => esc_html__( 'Sticky Top Offset', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 300 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 110 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-toc' => '--toc-top: {{SIZE}}{{UNIT}};' ),
				'condition'  => array(
					'show_toc' => 'yes',
					'toc_sticky' => 'yes',
				),
			)
		);

		$this->add_control(
			'max_height',
			array(
				'label'       => esc_html__( 'Max List Height (vh)', 'techoven-aew' ),
				'description' => esc_html__( 'Long lists scroll inside the box and keep the current item in view.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 20, 'max' => 100 ) ),
				'default'     => array( 'size' => 70 ),
				'selectors'   => array( '{{WRAPPER}} .toaew-toc' => '--toc-max: {{SIZE}}vh;' ),
				'condition'   => array( 'show_toc' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_progress', array( 'label' => esc_html__( 'Progress & Reading Time', 'techoven-aew' ) ) );

		$this->add_control(
			'progress',
			array(
				'label'   => esc_html__( 'Progress Bar', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'top',
				'options' => array(
					'top'    => esc_html__( 'Top of the screen', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom of the screen', 'techoven-aew' ),
					'inline' => esc_html__( 'Inside the TOC box', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'bar_height',
			array(
				'label'      => esc_html__( 'Bar Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 12 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 4 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-toc' => '--toc-bar-h: {{SIZE}}{{UNIT}};' ),
				'condition'  => array( 'progress!' => 'none' ),
			)
		);

		$this->add_control(
			'bar_offset',
			array(
				'label'       => esc_html__( 'Bar Offset From Edge', 'techoven-aew' ),
				'description' => esc_html__( 'Move the bar below a sticky header.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'selectors'   => array( '{{WRAPPER}} .toaew-toc' => '--toc-bar-off: {{SIZE}}{{UNIT}};' ),
				'condition'   => array( 'progress' => array( 'top', 'bottom' ) ),
			)
		);

		$this->add_control(
			'show_time',
			array(
				'label'        => esc_html__( 'Reading Time', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'time_left',
			array(
				'label'        => esc_html__( 'Count Down While Reading', 'techoven-aew' ),
				'description'  => esc_html__( '"6 min left" instead of a fixed "8 min read".', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'show_time' => 'yes' ),
			)
		);

		$this->add_control(
			'wpm',
			array(
				'label'     => esc_html__( 'Words Per Minute', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 220,
				'min'       => 80,
				'max'       => 600,
				'condition' => array( 'show_time' => 'yes' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section( 'section_mobile', array( 'label' => esc_html__( 'Phones', 'techoven-aew' ) ) );

		$this->add_control(
			'mobile',
			array(
				'label'   => esc_html__( 'TOC On Phones', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'pill',
				'options' => array(
					'pill'   => esc_html__( 'Floating pill → bottom sheet', 'techoven-aew' ),
					'inline' => esc_html__( 'Collapsed box where placed', 'techoven-aew' ),
					'hide'   => esc_html__( 'Hide (keep the progress bar)', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'pill_side',
			array(
				'label'     => esc_html__( 'Pill Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'center',
				'options'   => array(
					'left'   => esc_html__( 'Bottom left', 'techoven-aew' ),
					'center' => esc_html__( 'Bottom center', 'techoven-aew' ),
					'right'  => esc_html__( 'Bottom right', 'techoven-aew' ),
				),
				'condition' => array( 'mobile' => 'pill' ),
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
		$this->toaew_color( 'box_bg', esc_html__( 'Box Background', 'techoven-aew' ), '--toc-bg', '{{WRAPPER}} .toaew-toc', '#FFFFFF' );
		$this->toaew_color( 'box_border', esc_html__( 'Box Border', 'techoven-aew' ), '--toc-border', '{{WRAPPER}} .toaew-toc', '#E5E7EB' );
		$this->toaew_color( 'text', esc_html__( 'Links', 'techoven-aew' ), '--toc-text', '{{WRAPPER}} .toaew-toc', '#4B5563' );
		$this->add_control(
			'active',
			array(
				'label'     => esc_html__( 'Current / Progress', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'selectors' => array( '{{WRAPPER}} .toaew-toc' => '--toc-active: {{VALUE}};' ),
			)
		);
		$this->toaew_color( 'track', esc_html__( 'Progress Track', 'techoven-aew' ), '--toc-track', '{{WRAPPER}} .toaew-toc', 'rgba(0,0,0,0.08)' );
		$this->add_responsive_control(
			'pad',
			array(
				'label'      => esc_html__( 'Box Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 22 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-toc' => '--toc-pad: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 32 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 14 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-toc' => '--toc-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->toaew_typography( 'title_typography', esc_html__( 'Title', 'techoven-aew' ), '{{WRAPPER}} .toaew-toc__title', array( 'weight' => '700', 'size' => 13 ) );
		$this->toaew_typography( 'link_typography', esc_html__( 'Links', 'techoven-aew' ), '{{WRAPPER}} .toaew-toc__link', array( 'size' => 15, 'line_height' => 1.4 ) );
		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'box' => array( 'type' => 'box', 'label' => esc_html__( 'TOC Box', 'techoven-aew' ), 'selector' => '.toaew-toc__box' ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-toc__title', 'typo' => false ),
				'link' => array( 'type' => 'text', 'label' => esc_html__( 'Links', 'techoven-aew' ), 'selector' => '.toaew-toc__link', 'typo' => false, 'box' => true, 'active' => '.toaew-toc__link[aria-current="true"]' ),
				'time' => array( 'type' => 'text', 'label' => esc_html__( 'Reading Time', 'techoven-aew' ), 'selector' => '.toaew-toc__time' ),
				'pill' => array( 'type' => 'box', 'label' => esc_html__( 'Phone Pill', 'techoven-aew' ), 'selector' => '.toaew-toc__pill' ),
			)
		);
	}

	/**
	 * Reading minutes of the current post (0 when unknown — the script
	 * then counts the words of the article on the page).
	 *
	 * @param int $wpm Words per minute.
	 * @return int
	 */
	protected function toaew_post_minutes( $wpm ) {
		if ( ! is_singular() ) {
			return 0;
		}
		$words = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_queried_object_id() ) ) ) );
		return $words ? max( 1, (int) ceil( $words / max( 80, $wpm ) ) ) : 0;
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s        = $this->get_settings_for_display();
		$levels   = array_values( array_intersect( (array) ( $s['levels'] ?? array() ), array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) ) );
		$progress = toaew_css_choice( $s['progress'] ?? 'top', array( 'top', 'bottom', 'inline', 'none' ), 'top' );
		$toc      = 'yes' === ( $s['show_toc'] ?? 'yes' );
		$mobile   = toaew_css_choice( $s['mobile'] ?? 'pill', array( 'pill', 'inline', 'hide' ), 'pill' );
		$marker   = toaew_css_choice( $s['marker'] ?? 'bar', array( 'bar', 'dot', 'pill', 'bold' ), 'bar' );
		$side     = toaew_css_choice( $s['pill_side'] ?? 'center', array( 'left', 'center', 'right' ), 'center' );
		$wpm      = max( 80, (int) ( $s['wpm'] ?? 220 ) );
		$time     = 'yes' === ( $s['show_time'] ?? 'yes' );
		$folded   = 'yes' === ( $s['collapsible'] ?? '' ) && 'yes' === ( $s['collapsed'] ?? '' );

		$config = array(
			'selector' => (string) ( $s['selector'] ?? '' ),
			'levels'   => $levels ? $levels : array( 'h2', 'h3' ),
			'exclude'  => (string) ( $s['exclude'] ?? '' ),
			'min'      => max( 1, (int) ( $s['min'] ?? 2 ) ),
			'offset'   => max( 0, (int) ( $s['scroll_offset'] ?? 90 ) ),
			'numbered' => 'yes' === ( $s['numbered'] ?? '' ),
			'time'     => $time,
			'left'     => $time && 'yes' === ( $s['time_left'] ?? 'yes' ),
			'wpm'      => $wpm,
			'minutes'  => $time ? $this->toaew_post_minutes( $wpm ) : 0,
			'edit'     => $this->toaew_is_edit_mode(),
			'i18n'     => array(
				/* translators: %d: minutes. */
				'read' => __( '%d min read', 'techoven-aew' ),
				/* translators: %d: minutes. */
				'left' => __( '%d min left', 'techoven-aew' ),
				'done' => __( 'Finished', 'techoven-aew' ),
			),
		);

		$classes = array(
			'toaew-toc',
			'toaew-toc--mark-' . $marker,
			'toaew-toc--m-' . $mobile,
			'toaew-toc--pill-' . $side,
		);
		if ( $toc && 'yes' === ( $this->toaew_renamed_setting( $s, 'toc_sticky', 'sticky' ) ?? 'yes' ) ) {
			$classes[] = 'is-sticky';
		}
		if ( ! $toc ) {
			$classes[] = 'no-toc';
		}
		$list_id = 'toaew-toc-' . $this->get_id();
		?>
		<nav class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" aria-label="<?php echo esc_attr( (string) ( $s['title'] ?? '' ) ? $s['title'] : __( 'Table of contents', 'techoven-aew' ) ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<?php if ( in_array( $progress, array( 'top', 'bottom' ), true ) ) : ?>
				<div class="toaew-toc__bar toaew-toc__bar--<?php echo esc_attr( $progress ); ?>" aria-hidden="true"><span class="toaew-toc__fill"></span></div>
			<?php endif; ?>

			<?php if ( $toc ) : ?>
				<div class="toaew-toc__box">
					<div class="toaew-toc__head">
						<?php if ( 'yes' === ( $s['collapsible'] ?? '' ) ) : ?>
							<button type="button" class="toaew-toc__toggle" aria-expanded="<?php echo $folded ? 'false' : 'true'; ?>" aria-controls="<?php echo esc_attr( $list_id ); ?>">
								<span class="toaew-toc__title"><?php echo esc_html( (string) ( $s['title'] ?? '' ) ); ?></span>
								<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
							</button>
						<?php elseif ( '' !== (string) ( $s['title'] ?? '' ) ) : ?>
							<span class="toaew-toc__title"><?php echo esc_html( $s['title'] ); ?></span>
						<?php endif; ?>
						<button type="button" class="toaew-toc__close" aria-label="<?php esc_attr_e( 'Close', 'techoven-aew' ); ?>">&times;</button>
					</div>
					<?php if ( $time ) : ?>
						<p class="toaew-toc__time" aria-live="off"></p>
					<?php endif; ?>
					<?php if ( 'inline' === $progress ) : ?>
						<div class="toaew-toc__bar toaew-toc__bar--inline" aria-hidden="true"><span class="toaew-toc__fill"></span></div>
					<?php endif; ?>
					<ol class="toaew-toc__list" id="<?php echo esc_attr( $list_id ); ?>"<?php echo $folded ? ' hidden' : ''; ?>></ol>
				</div>

				<?php if ( 'pill' === $mobile ) : ?>
					<button type="button" class="toaew-toc__pill" aria-expanded="false" aria-controls="<?php echo esc_attr( $list_id ); ?>">
						<svg class="toaew-toc__ring" viewBox="0 0 36 36" aria-hidden="true"><circle cx="18" cy="18" r="15"/><circle class="toaew-toc__ring-fill" cx="18" cy="18" r="15" pathLength="100"/></svg>
						<span class="toaew-toc__current"><?php echo esc_html( (string) ( $s['title'] ?? '' ) ); ?></span>
						<svg class="toaew-toc__chev" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 15 6-6 6 6"/></svg>
					</button>
					<div class="toaew-toc__backdrop" hidden></div>
				<?php endif; ?>
			<?php endif; ?>
		</nav>
		<?php
	}
}
