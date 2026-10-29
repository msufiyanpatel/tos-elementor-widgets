<?php
/**
 * Widget: TOS Bar, Line & Area Chart
 *
 * Dependency-free SVG chart: grouped or stacked bars, straight or smooth
 * lines, stacked areas, nice axis ticks, shared hover tooltip, animate on
 * view, legend and a screen-reader data table rendered server-side.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Chart widget.
 */
class TOAEW_Widget_Chart extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'chart';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'legend_color' => 'text',
	);

	/**
	 * Default series palette.
	 *
	 * @var string[]
	 */
	const TOAEW_PALETTE = array( '#4F46E5', '#06B6D4', '#F59E0B', '#EC4899', '#10B981', '#8B5CF6', '#EF4444', '#64748B' );

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-chart';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Bar, Line & Area Chart', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-skill-bar';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'chart', 'graph', 'bar', 'line', 'area', 'data', 'stats', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_data',
			array(
				'label' => esc_html__( 'Data', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'type',
			array(
				'label'   => esc_html__( 'Chart Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'bar',
				'options' => array(
					'bar'  => esc_html__( 'Bar', 'techoven-aew' ),
					'line' => esc_html__( 'Line', 'techoven-aew' ),
					'area' => esc_html__( 'Area', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'labels',
			array(
				'label'       => esc_html__( 'Categories (X axis)', 'techoven-aew' ),
				'description' => esc_html__( 'Comma-separated, e.g. Jan, Feb, Mar.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => 'Jan, Feb, Mar, Apr, May, Jun',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'name',
			array(
				'label'   => esc_html__( 'Series Name', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Series', 'techoven-aew' ),
			)
		);

		$repeater->add_control(
			'values',
			array(
				'label'       => esc_html__( 'Values', 'techoven-aew' ),
				'description' => esc_html__( 'Comma-separated numbers, one per category.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => '10, 20, 30, 25, 35, 40',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'color',
			array(
				'label' => esc_html__( 'Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
			)
		);

		$this->add_control(
			'series',
			array(
				'label'       => esc_html__( 'Series', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ name }}',
				'default'     => array(
					array(
						'name'   => esc_html__( 'Revenue', 'techoven-aew' ),
						'values' => '42, 51, 48, 63, 71, 84',
					),
					array(
						'name'   => esc_html__( 'Costs', 'techoven-aew' ),
						'values' => '30, 32, 35, 33, 38, 41',
					),
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_options',
			array(
				'label' => esc_html__( 'Options', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'stacked',
			array(
				'label'        => esc_html__( 'Stacked', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'type!' => 'line' ),
			)
		);

		$this->add_control(
			'smooth',
			array(
				'label'        => esc_html__( 'Smooth Curves', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'type!' => 'bar' ),
			)
		);

		$this->add_control(
			'points',
			array(
				'label'        => esc_html__( 'Show Points', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'type!' => 'bar' ),
			)
		);

		$this->add_control(
			'begin_at_zero',
			array(
				'label'        => esc_html__( 'Y Axis Starts At Zero', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'value_format',
			array(
				'label'       => esc_html__( 'Value Format', 'techoven-aew' ),
				'description' => esc_html__( 'Examples: #,##0 · $#,##0.00 · #,##0,K (thousands) · #0.#%', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '#,##0',
			)
		);

		$this->add_control(
			'show_grid',
			array(
				'label'        => esc_html__( 'Grid Lines', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'legend',
			array(
				'label'   => esc_html__( 'Legend', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'top',
				'options' => array(
					'top'    => esc_html__( 'Top', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'none'   => esc_html__( 'Hidden', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'animate',
			array(
				'label'        => esc_html__( 'Animate On View', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'chart_label',
			array(
				'label'       => esc_html__( 'Chart Title (screen readers)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Monthly revenue and costs', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_style',
			array(
				'label' => esc_html__( 'Chart', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array( 'min' => 160, 'max' => 900 ),
					'vh' => array( 'min' => 20, 'max' => 90 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 360 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 280 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-chart__plot' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'bar_radius',
			array(
				'label'      => esc_html__( 'Bar Corner Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 20 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 4 ),
				'condition'  => array( 'type' => 'bar' ),
			)
		);

		$this->add_control(
			'line_width',
			array(
				'label'      => esc_html__( 'Line Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 1, 'max' => 8 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 2.5 ),
				'condition'  => array( 'type!' => 'bar' ),
			)
		);

		$this->toaew_color( 'axis_color', esc_html__( 'Axis Labels', 'techoven-aew' ), '--toaew-chart-axis', '{{WRAPPER}} .toaew-chart', '#6b7280' );
		$this->toaew_color( 'grid_color', esc_html__( 'Grid Lines', 'techoven-aew' ), '--toaew-chart-grid', '{{WRAPPER}} .toaew-chart', '#e5e7eb' );
		$this->toaew_color( 'legend_color', esc_html__( 'Legend Text', 'techoven-aew' ), '--toaew-chart-legend', '{{WRAPPER}} .toaew-chart', '#374151' );

		$this->toaew_typography( 'axis_typography', esc_html__( 'Axis Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-chart__plot' );
		$this->toaew_typography( 'legend_typography', esc_html__( 'Legend Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-chart__legend' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'box' => array( 'type' => 'box', 'label' => esc_html__( 'Chart', 'techoven-aew' ), 'selector' => '.toaew-chart' ),
				'legend' => array( 'type' => 'text', 'label' => esc_html__( 'Legend', 'techoven-aew' ), 'selector' => '.toaew-chart__legend', 'typo' => false, 'align' => true ),
				'tip' => array( 'type' => 'text', 'label' => esc_html__( 'Tooltip', 'techoven-aew' ), 'selector' => '.toaew-chart__tooltip', 'box' => true ),
			)
		);
	}

	/**
	 * Split a comma list.
	 *
	 * @param string $text Raw list.
	 * @return string[]
	 */
	private function toaew_list( $text ) {
		return array_values( array_filter( array_map( 'trim', explode( ',', (string) $text ) ), 'strlen' ) );
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$labels   = $this->toaew_list( $settings['labels'] ?? '' );
		$rows     = ! empty( $settings['series'] ) && is_array( $settings['series'] ) ? $settings['series'] : array();
		$series   = array();

		foreach ( $rows as $i => $row ) {
			$values = array_map(
				static function ( $v ) {
					return is_numeric( $v ) ? (float) $v : 0.0;
				},
				$this->toaew_list( $row['values'] ?? '' )
			);

			if ( empty( $values ) ) {
				continue;
			}

			$color = toaew_resolve_color( $row, 'color' );

			$series[] = array(
				'name'   => (string) ( $row['name'] ?? '' ),
				'values' => $values,
				'color'  => '' !== $color ? $color : self::TOAEW_PALETTE[ $i % count( self::TOAEW_PALETTE ) ],
			);
		}

		if ( empty( $series ) ) {
			return;
		}

		$count = max( count( $labels ), max( array_map( 'count', wp_list_pluck( $series, 'values' ) ) ) );
		for ( $i = count( $labels ); $i < $count; $i++ ) {
			$labels[] = (string) ( $i + 1 );
		}

		$type   = toaew_css_choice( $settings['type'] ?? 'bar', array( 'bar', 'line', 'area' ), 'bar' );
		$format = (string) ( $settings['value_format'] ?? '#,##0' );
		$legend = toaew_css_choice( $settings['legend'] ?? 'top', array( 'top', 'bottom', 'none' ), 'top' );

		$config = array(
			'type'        => $type,
			'labels'      => $labels,
			'series'      => $series,
			'stacked'     => 'line' !== $type && 'yes' === ( $settings['stacked'] ?? '' ),
			'smooth'      => 'yes' === ( $settings['smooth'] ?? 'yes' ),
			'points'      => 'yes' === ( $settings['points'] ?? 'yes' ),
			'zero'        => 'yes' === ( $settings['begin_at_zero'] ?? 'yes' ),
			'grid'        => 'yes' === ( $settings['show_grid'] ?? 'yes' ),
			'animate'     => 'yes' === ( $settings['animate'] ?? 'yes' ),
			'format'      => $format,
			'radius'      => $this->toaew_size( $settings['bar_radius'] ?? null, 4 ),
			'lineWidth'   => $this->toaew_size( $settings['line_width'] ?? null, 2.5 ),
		);

		ob_start();
		?>
		<ul class="toaew-chart__legend" aria-hidden="true">
			<?php foreach ( $series as $s ) : ?>
				<li><span class="toaew-chart__swatch" style="<?php echo esc_attr( 'background:' . $s['color'] ); ?>"></span><?php echo esc_html( $s['name'] ); ?></li>
			<?php endforeach; ?>
		</ul>
		<?php
		$legend_html = ob_get_clean();
		?>
		<div class="toaew-chart toaew-chart--<?php echo esc_attr( $type ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
			<?php
			if ( 'top' === $legend ) {
				echo $legend_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
			}
			?>
			<div class="toaew-chart__plot" role="img" aria-label="<?php echo esc_attr( $settings['chart_label'] ?? '' ); ?>">
				<div class="toaew-chart__tooltip" hidden></div>
			</div>
			<?php
			if ( 'bottom' === $legend ) {
				echo $legend_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
			}
			?>
			<table class="toaew-chart__data">
				<caption><?php echo esc_html( $settings['chart_label'] ?? '' ); ?></caption>
				<thead>
					<tr>
						<td></td>
						<?php foreach ( $series as $s ) : ?>
							<th scope="col"><?php echo esc_html( $s['name'] ); ?></th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $labels as $i => $label ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<?php foreach ( $series as $s ) : ?>
								<td><?php echo esc_html( isset( $s['values'][ $i ] ) ? (string) $s['values'][ $i ] : '' ); ?></td>
							<?php endforeach; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
