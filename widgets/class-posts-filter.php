<?php
/**
 * Widget: TOS Posts Filter Bar
 *
 * Live filters for any TOS Smart Posts Grid with the same Filter Group ID:
 * category / tag / custom taxonomy as chips, dropdowns or checkboxes, live
 * search, sort and reset. Updates the grid without a page reload, keeps the
 * filters in the URL (shareable, back button), and on phones folds into a
 * "Filters" button with a bottom sheet.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Posts Filter Bar widget.
 */
class TOAEW_Widget_Posts_Filter extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'posts-filter';

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-posts-filter';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Posts Filter Bar', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-filter';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'filter', 'posts', 'category', 'search', 'sort', 'ajax', 'archive', 'taxonomy', 'tos' );
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section( 'section_filters', array( 'label' => esc_html__( 'Filters', 'techoven-aew' ) ) );

		$this->add_control(
			'group',
			array(
				'label'       => esc_html__( 'Filter Group ID', 'techoven-aew' ),
				'description' => esc_html__( 'The same ID as the TOS Smart Posts Grid to filter.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'blog',
			)
		);

		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'type',
			array(
				'label'   => esc_html__( 'Filter', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'chips',
				'options' => array(
					'chips'    => esc_html__( 'Taxonomy: chips', 'techoven-aew' ),
					'dropdown' => esc_html__( 'Taxonomy: dropdown', 'techoven-aew' ),
					'checks'   => esc_html__( 'Taxonomy: checkboxes', 'techoven-aew' ),
					'search'   => esc_html__( 'Search', 'techoven-aew' ),
					'sort'     => esc_html__( 'Sort', 'techoven-aew' ),
					'reset'    => esc_html__( 'Reset button', 'techoven-aew' ),
				),
			)
		);
		$repeater->add_control(
			'taxonomy',
			array(
				'label'     => esc_html__( 'Taxonomy', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'category',
				'options'   => TOAEW_Query::taxonomy_options( false ),
				'condition' => array( 'type' => array( 'chips', 'dropdown', 'checks' ) ),
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label' => esc_html__( 'Label', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::TEXT,
			)
		);
		$repeater->add_control(
			'all',
			array(
				'label'     => esc_html__( '"All" Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'All', 'techoven-aew' ),
				'condition' => array( 'type' => array( 'chips', 'dropdown' ) ),
			)
		);
		$repeater->add_control(
			'multi',
			array(
				'label'        => esc_html__( 'Allow Several', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'type' => 'chips' ),
			)
		);
		$repeater->add_control(
			'counts',
			array(
				'label'        => esc_html__( 'Show Counts', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array( 'type' => array( 'chips', 'dropdown', 'checks' ) ),
			)
		);
		$repeater->add_control(
			'only',
			array(
				'label'       => esc_html__( 'Only These Terms', 'techoven-aew' ),
				'description' => esc_html__( 'Slugs, comma separated, in this order. Empty = all.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array( 'type' => array( 'chips', 'dropdown', 'checks' ) ),
			)
		);
		$repeater->add_control(
			'placeholder',
			array(
				'label'     => esc_html__( 'Placeholder', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Search…', 'techoven-aew' ),
				'condition' => array( 'type' => 'search' ),
			)
		);

		$this->add_control(
			'filters',
			array(
				'label'       => esc_html__( 'Filters', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label || type }}}',
				'default'     => array(
					array(
						'type'     => 'chips',
						'taxonomy' => 'category',
						'label'    => '',
					),
					array(
						'type'        => 'search',
						'label'       => '',
						'placeholder' => esc_html__( 'Search articles…', 'techoven-aew' ),
					),
					array(
						'type'  => 'sort',
						'label' => '',
					),
				),
			)
		);

		$this->add_control(
			'sorts',
			array(
				'label'       => esc_html__( 'Sort Options', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'label_block' => true,
				'default'     => array( 'newest', 'oldest', 'az', 'popular' ),
				'options'     => array_map(
					static function ( $sort ) {
						return $sort[0];
					},
					TOAEW_Query::sorts()
				),
			)
		);

		$this->add_control(
			'layout',
			array(
				'label'     => esc_html__( 'Layout', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'row',
				'options'   => array(
					'row'    => esc_html__( 'In a row', 'techoven-aew' ),
					'column' => esc_html__( 'Stacked (sidebar)', 'techoven-aew' ),
				),
				'separator' => 'before',
			)
		);

		$this->add_control(
			'apply',
			array(
				'label'   => esc_html__( 'Apply', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'instant',
				'options' => array(
					'instant' => esc_html__( 'Instantly', 'techoven-aew' ),
					'button'  => esc_html__( 'With an "Apply" button', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'apply_text',
			array(
				'label'     => esc_html__( 'Apply Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Show results', 'techoven-aew' ),
				'condition' => array( 'apply' => 'button' ),
			)
		);

		$this->add_control(
			'url',
			array(
				'label'        => esc_html__( 'Keep Filters In The URL', 'techoven-aew' ),
				'description'  => esc_html__( 'Filtered views can be shared and the back button works.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'mobile_sheet',
			array(
				'label'        => esc_html__( 'Phones: "Filters" Button + Bottom Sheet', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'separator'    => 'before',
			)
		);

		$this->add_control(
			'sheet_text',
			array(
				'label'     => esc_html__( 'Button Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Filters', 'techoven-aew' ),
				'condition' => array( 'mobile_sheet' => 'yes' ),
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
		$this->toaew_typography( 'typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-pf', array( 'weight' => '500', 'size' => 14 ) );
		$this->toaew_color( 'text', esc_html__( 'Text', 'techoven-aew' ), '--pf-text', '{{WRAPPER}} .toaew-pf', '#374151' );
		$this->toaew_color( 'chip_bg', esc_html__( 'Chip Background', 'techoven-aew' ), '--pf-chip', '{{WRAPPER}} .toaew-pf', '#F3F4F6' );
		$this->add_control(
			'active',
			array(
				'label'     => esc_html__( 'Active Chip / Accent', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'selectors' => array( '{{WRAPPER}} .toaew-pf' => '--pf-active: {{VALUE}};' ),
			)
		);
		$this->toaew_color( 'field_border', esc_html__( 'Field Border', 'techoven-aew' ), '--pf-border', '{{WRAPPER}} .toaew-pf', '#E5E7EB' );
		$this->add_control(
			'radius',
			array(
				'label'      => esc_html__( 'Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 999 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-pf' => '--pf-radius: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'chip' => array( 'type' => 'button', 'label' => esc_html__( 'Chips', 'techoven-aew' ), 'selector' => '.toaew-pf__chip', 'typo' => false, 'active' => '.toaew-pf__chip[aria-pressed="true"]' ),
				'input' => array( 'type' => 'box', 'label' => esc_html__( 'Search & Dropdowns', 'techoven-aew' ), 'selector' => '.toaew-pf__select, .toaew-pf__input' ),
				'label' => array( 'type' => 'text', 'label' => esc_html__( 'Filter Labels', 'techoven-aew' ), 'selector' => '.toaew-pf__label' ),
				'btn' => array( 'type' => 'button', 'label' => esc_html__( 'Reset / Apply Buttons', 'techoven-aew' ), 'selector' => '.toaew-pf__reset, .toaew-pf__apply' ),
				'open' => array( 'type' => 'button', 'label' => esc_html__( 'Phone "Filters" Button', 'techoven-aew' ), 'selector' => '.toaew-pf__open' ),
			)
		);
	}

	/**
	 * Terms for a filter.
	 *
	 * @param array $row Repeater row.
	 * @return \WP_Term[]
	 */
	private function toaew_terms( array $row ) {
		$tax = sanitize_key( (string) ( $row['taxonomy'] ?? 'category' ) );
		if ( ! taxonomy_exists( $tax ) ) {
			return array();
		}
		$only  = array_filter( array_map( 'sanitize_title', array_map( 'trim', explode( ',', (string) ( $row['only'] ?? '' ) ) ) ) );
		$args  = array(
			'taxonomy'   => $tax,
			'hide_empty' => true,
			'number'     => 60,
		);
		if ( $only ) {
			$args['slug']    = $only;
			$args['orderby'] = 'slug__in';
		}
		$terms = get_terms( $args );
		return is_wp_error( $terms ) ? array() : $terms;
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s       = $this->get_settings_for_display();
		$group   = sanitize_key( (string) ( $s['group'] ?? '' ) );
		$state   = TOAEW_Query::state_from_request( $group );
		$filters = is_array( $s['filters'] ?? null ) ? $s['filters'] : array();
		$uid     = 'toaew-pf-' . $this->get_id();
		$sheet   = 'yes' === ( $s['mobile_sheet'] ?? 'yes' );

		if ( '' === $group ) {
			if ( $this->toaew_is_edit_mode() ) {
				echo '<p class="toaew-pf__note">' . esc_html__( 'Set a Filter Group ID (the same as on your TOS Smart Posts Grid).', 'techoven-aew' ) . '</p>';
			}
			return;
		}

		$config  = array(
			'group' => $group,
			'url'   => 'yes' === ( $s['url'] ?? 'yes' ),
			'apply' => 'button' === ( $s['apply'] ?? 'instant' ) ? 'button' : 'instant',
		);
		$active  = count( $state['tax'] ) + ( '' !== $state['s'] ? 1 : 0 );
		$classes = 'toaew-pf toaew-pf--' . ( 'column' === ( $s['layout'] ?? 'row' ) ? 'column' : 'row' ) . ( $sheet ? ' has-sheet' : '' );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<?php if ( $sheet ) : ?>
				<button type="button" class="toaew-pf__open" aria-expanded="false" aria-controls="<?php echo esc_attr( $uid ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
					<span><?php echo esc_html( $s['sheet_text'] ?? '' ); ?></span>
					<span class="toaew-pf__count" data-count="<?php echo (int) $active; ?>"><?php echo (int) $active; ?></span>
				</button>
			<?php endif; ?>
			<form class="toaew-pf__form" id="<?php echo esc_attr( $uid ); ?>" role="search" action="" method="get">
				<div class="toaew-pf__sheet-head">
					<strong><?php echo esc_html( $s['sheet_text'] ?? '' ); ?></strong>
					<button type="button" class="toaew-pf__close" aria-label="<?php esc_attr_e( 'Close filters', 'techoven-aew' ); ?>">&times;</button>
				</div>
				<?php foreach ( $filters as $i => $row ) : ?>
					<?php $this->toaew_print_filter( (array) $row, $i, $state, $uid, $s ); ?>
				<?php endforeach; ?>
				<?php if ( 'button' === $config['apply'] ) : ?>
					<button type="button" class="toaew-pf__apply"><?php echo esc_html( $s['apply_text'] ?? '' ); ?></button>
				<?php endif; ?>
			</form>
			<div class="toaew-pf__backdrop" aria-hidden="true"></div>
		</div>
		<?php
	}

	/**
	 * One filter control.
	 *
	 * @param array  $row   Row.
	 * @param int    $i     Index.
	 * @param array  $state Current state.
	 * @param string $uid   Unique prefix.
	 * @param array  $s     Settings.
	 * @return void
	 */
	private function toaew_print_filter( array $row, $i, array $state, $uid, array $s ) {
		$type  = toaew_css_choice( $row['type'] ?? 'chips', array( 'chips', 'dropdown', 'checks', 'search', 'sort', 'reset' ), 'chips' );
		$label = trim( (string) ( $row['label'] ?? '' ) );
		$id    = $uid . '-' . $i;
		$tax   = sanitize_key( (string) ( $row['taxonomy'] ?? 'category' ) );
		$sel   = $state['tax'][ $tax ] ?? array();
		$count = 'yes' === ( $row['counts'] ?? '' );

		echo '<div class="toaew-pf__field toaew-pf__field--' . esc_attr( $type ) . '">';
		if ( '' !== $label && 'reset' !== $type ) {
			echo '<span class="toaew-pf__label" id="' . esc_attr( $id ) . '-l">' . esc_html( $label ) . '</span>';
		}

		switch ( $type ) {
			case 'chips':
				$terms = $this->toaew_terms( $row );
				echo '<div class="toaew-pf__chips" role="group"' . ( '' !== $label ? ' aria-labelledby="' . esc_attr( $id ) . '-l"' : '' ) . ' data-tax="' . esc_attr( $tax ) . '" data-multi="' . ( 'yes' === ( $row['multi'] ?? '' ) ? '1' : '0' ) . '">';
				echo '<button type="button" class="toaew-pf__chip" data-slug="" aria-pressed="' . ( $sel ? 'false' : 'true' ) . '">' . esc_html( $row['all'] ?? __( 'All', 'techoven-aew' ) ) . '</button>';
				foreach ( $terms as $term ) {
					$on = in_array( $term->slug, $sel, true );
					echo '<button type="button" class="toaew-pf__chip" data-slug="' . esc_attr( $term->slug ) . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '">' . esc_html( $term->name ) . ( $count ? ' <span class="toaew-pf__n">' . (int) $term->count . '</span>' : '' ) . '</button>';
				}
				echo '</div>';
				break;

			case 'dropdown':
				$terms = $this->toaew_terms( $row );
				echo '<select class="toaew-pf__select" data-tax="' . esc_attr( $tax ) . '" aria-label="' . esc_attr( '' !== $label ? $label : $tax ) . '">';
				echo '<option value="">' . esc_html( $row['all'] ?? __( 'All', 'techoven-aew' ) ) . '</option>';
				foreach ( $terms as $term ) {
					echo '<option value="' . esc_attr( $term->slug ) . '"' . selected( in_array( $term->slug, $sel, true ), true, false ) . '>' . esc_html( $term->name ) . ( $count ? ' (' . (int) $term->count . ')' : '' ) . '</option>';
				}
				echo '</select>';
				break;

			case 'checks':
				$terms = $this->toaew_terms( $row );
				echo '<div class="toaew-pf__checks" role="group"' . ( '' !== $label ? ' aria-labelledby="' . esc_attr( $id ) . '-l"' : '' ) . ' data-tax="' . esc_attr( $tax ) . '">';
				foreach ( $terms as $j => $term ) {
					$cid = $id . '-' . $j;
					echo '<label class="toaew-pf__check" for="' . esc_attr( $cid ) . '"><input type="checkbox" id="' . esc_attr( $cid ) . '" value="' . esc_attr( $term->slug ) . '"' . checked( in_array( $term->slug, $sel, true ), true, false ) . '><span>' . esc_html( $term->name ) . '</span>' . ( $count ? '<span class="toaew-pf__n">' . (int) $term->count . '</span>' : '' ) . '</label>';
				}
				echo '</div>';
				break;

			case 'search':
				echo '<label class="toaew-pf__search"><span class="toaew-pf__sr">' . esc_html( '' !== $label ? $label : __( 'Search', 'techoven-aew' ) ) . '</span>';
				echo '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>';
				echo '<input type="search" class="toaew-pf__input" value="' . esc_attr( $state['s'] ) . '" placeholder="' . esc_attr( $row['placeholder'] ?? '' ) . '" autocomplete="off"></label>';
				break;

			case 'sort':
				$sorts = TOAEW_Query::sorts();
				$keys  = array_values( array_intersect( (array) ( $s['sorts'] ?? array() ), array_keys( $sorts ) ) );
				$keys  = $keys ? $keys : array( 'newest', 'oldest' );
				echo '<select class="toaew-pf__select toaew-pf__sort" aria-label="' . esc_attr( '' !== $label ? $label : __( 'Sort by', 'techoven-aew' ) ) . '">';
				foreach ( $keys as $key ) {
					echo '<option value="' . esc_attr( $key ) . '"' . selected( $state['sort'], $key, false ) . '>' . esc_html( $sorts[ $key ][0] ) . '</option>';
				}
				echo '</select>';
				break;

			case 'reset':
				echo '<button type="button" class="toaew-pf__reset">' . esc_html( '' !== $label ? $label : __( 'Reset', 'techoven-aew' ) ) . '</button>';
				break;
		}
		echo '</div>';
	}
}
