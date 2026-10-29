<?php
/**
 * Widget: TOS Pie & Doughnut Chart
 *
 * Dependency-free SVG pie / doughnut chart with repeater data points.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pie Chart widget.
 */
class TOAEW_Widget_Pie_Chart extends \Elementor\Widget_Base {

	use TOAEW_Style_Kit;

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
		if ( ! wp_style_is( 'toaew-pie-chart', 'registered' ) ) {
			wp_register_style(
				'toaew-pie-chart',
				TOAEW_PLUGIN_URL . 'assets/css/pie-chart.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-pie-chart', 'registered' ) ) {
			wp_register_script(
				'toaew-pie-chart',
				TOAEW_PLUGIN_URL . 'assets/js/pie-chart.js',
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
		return 'toaew-pie-chart';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Pie & Doughnut Chart', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-pie-chart';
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
		return array( 'pie', 'chart', 'graph', 'doughnut', 'stats', 'techoven', 'tos' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-pie-chart' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-pie-chart' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_chart();
		$this->toaew_content_data();
		$this->toaew_content_display();
		$this->toaew_style_wrapper();
		$this->toaew_style_title();
		$this->toaew_style_legend();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'box' => array( 'type' => 'box', 'label' => esc_html__( 'Chart', 'techoven-aew' ), 'selector' => '.toaew-pie' ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Title', 'techoven-aew' ), 'selector' => '.toaew-pie__title', 'typo' => false, 'align' => true ),
				'legend' => array( 'type' => 'text', 'label' => esc_html__( 'Legend Items', 'techoven-aew' ), 'selector' => '.toaew-pie__legend-item', 'typo' => false ),
				'tip' => array( 'type' => 'text', 'label' => esc_html__( 'Tooltip', 'techoven-aew' ), 'selector' => '.toaew-pie__tooltip', 'box' => true ),
			)
		);
	}

	/**
	 * Chart title controls.
	 *
	 * @return void
	 */
	private function toaew_content_chart() {
		$this->start_controls_section(
			'section_chart',
			array(
				'label' => esc_html__( 'Chart', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_title',
			array(
				'label'        => esc_html__( 'Show Title', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'chart_title',
			array(
				'label'       => esc_html__( 'Title', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Gaming Consoles Sold in 2012', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'show_title' => 'yes' ),
			)
		);

		$this->add_control(
			'chart_theme',
			array(
				'label'   => esc_html__( 'Theme', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'light2',
				'options' => array(
					'light1' => esc_html__( 'Light 1', 'techoven-aew' ),
					'light2' => esc_html__( 'Light 2', 'techoven-aew' ),
					'dark1'  => esc_html__( 'Dark 1', 'techoven-aew' ),
					'dark2'  => esc_html__( 'Dark 2', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Data points repeater.
	 *
	 * @return void
	 */
	private function toaew_content_data() {
		$this->start_controls_section(
			'section_data',
			array(
				'label' => esc_html__( 'Data Points', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$point = new \Elementor\Repeater();

		$point->add_control(
			'point_label',
			array(
				'label'       => esc_html__( 'Label', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Slice', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$point->add_control(
			'point_value',
			array(
				'label'   => esc_html__( 'Value', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 1000000,
				'min'     => 0,
				'step'    => 1,
				'dynamic' => array( 'active' => true ),
			)
		);

		$point->add_control(
			'point_color',
			array(
				'label' => esc_html__( 'Slice Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
			)
		);

		$this->add_control(
			'data_points',
			array(
				'label'       => esc_html__( 'Slices', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $point->get_controls(),
				'title_field' => '{{{ point_label }}}',
				'default'     => array(
					array(
						'point_label' => 'PlayStation 3',
						'point_value' => 4181563,
					),
					array(
						'point_label' => 'Wii',
						'point_value' => 2175498,
					),
					array(
						'point_label' => 'Xbox 360',
						'point_value' => 3125844,
					),
					array(
						'point_label' => 'Nintendo DS',
						'point_value' => 1176121,
					),
					array(
						'point_label' => 'PSP',
						'point_value' => 1727161,
					),
					array(
						'point_label' => 'Nintendo 3DS',
						'point_value' => 4303364,
					),
					array(
						'point_label' => 'PS Vita',
						'point_value' => 1717786,
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Display / tooltip controls.
	 *
	 * @return void
	 */
	private function toaew_content_display() {
		$this->start_controls_section(
			'section_display',
			array(
				'label' => esc_html__( 'Display', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_legend',
			array(
				'label'        => esc_html__( 'Show Legend', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'legend_position',
			array(
				'label'     => esc_html__( 'Legend Position', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'bottom',
				'options'   => array(
					'top'    => esc_html__( 'Top', 'techoven-aew' ),
					'bottom' => esc_html__( 'Bottom', 'techoven-aew' ),
					'left'   => esc_html__( 'Left', 'techoven-aew' ),
					'right'  => esc_html__( 'Right', 'techoven-aew' ),
				),
				'condition' => array( 'show_legend' => 'yes' ),
			)
		);

		$this->add_control(
			'show_index_labels',
			array(
				'label'        => esc_html__( 'Show Slice Labels', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->add_control(
			'index_label_format',
			array(
				'label'       => esc_html__( 'Slice Label Format', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '{indexLabel} - #percent%',
				'description' => esc_html__( 'Placeholders: {indexLabel}, {y}, #percent, #total.', 'techoven-aew' ),
				'condition'   => array( 'show_index_labels' => 'yes' ),
			)
		);

		$this->add_control(
			'tooltip_content',
			array(
				'label'       => esc_html__( 'Tooltip', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '{y} - #percent %',
				'description' => esc_html__( 'Placeholders: {indexLabel}, {y}, #percent, #total.', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'value_format',
			array(
				'label'       => esc_html__( 'Value Format', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '#,##0,,.## Million',
				'description' => esc_html__( 'Example: #,##0 or #,##0,,.## Million', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'inner_radius',
			array(
				'label'      => esc_html__( 'Inner Radius (%)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min' => 0,
						'max' => 90,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 0,
				),
				'description' => esc_html__( 'Set above 0 for a doughnut chart.', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'start_angle',
			array(
				'label'   => esc_html__( 'Start Angle', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 0,
				'min'     => 0,
				'max'     => 360,
			)
		);

		$this->add_control(
			'animation_enabled',
			array(
				'label'        => esc_html__( 'Animation', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'explode_on_click',
			array(
				'label'        => esc_html__( 'Explode Slice on Click', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'no',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Wrapper style controls.
	 *
	 * @return void
	 */
	private function toaew_style_wrapper() {
		$this->start_controls_section(
			'section_style_wrapper',
			array(
				'label' => esc_html__( 'Chart Container', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'chart_height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array(
						'min' => 150,
						'max' => 900,
					),
					'vh' => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 360,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 280,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-pie__canvas' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'chart_max_width',
			array(
				'label'          => esc_html__( 'Max Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', '%' ),
				'range'          => array(
					'px' => array(
						'min' => 200,
						'max' => 1400,
					),
					'%'  => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 920,
				),
				'mobile_default' => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-pie' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'wrapper_background',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => toaew_color_var_selectors( '--toaew-pie-bg', '{{WRAPPER}} .toaew-pie' ),
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pie' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pie' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Title typography.
	 *
	 * @return void
	 */
	private function toaew_style_title() {
		$this->start_controls_section(
			'section_style_title',
			array(
				'label'     => esc_html__( 'Title', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_title' => 'yes' ),
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => toaew_color_var_selectors( '--toaew-pie-title-color', '{{WRAPPER}} .toaew-pie' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .toaew-pie__title',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Legend typography.
	 *
	 * @return void
	 */
	private function toaew_style_legend() {
		$this->start_controls_section(
			'section_style_legend',
			array(
				'label'     => esc_html__( 'Legend & Labels', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'legend_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => toaew_color_var_selectors( '--toaew-pie-legend-color', '{{WRAPPER}} .toaew-pie' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'legend_typography',
				'selector' => '{{WRAPPER}} .toaew-pie__legend, {{WRAPPER}} .toaew-pie__label',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default slice palettes per theme (light/dark share a palette family).
	 *
	 * @param string $theme Theme key.
	 * @return string[]
	 */
	private function toaew_palette( $theme ) {
		if ( 'light1' === $theme || 'dark1' === $theme ) {
			return array( '#4F81BC', '#C0504E', '#9BBB58', '#23BFAA', '#8064A1', '#4AACC5', '#F79647', '#7F6084', '#77A033', '#33558B', '#E59566' );
		}

		return array( '#6D78AD', '#51CDA0', '#DF7970', '#4C9CA0', '#AE7D99', '#C9D45C', '#5592AD', '#DF874D', '#52BCA8', '#8E7AA3', '#E3CB64', '#C77B85', '#C39762', '#8DD17E', '#B57952', '#FCC26C' );
	}

	/**
	 * Format a number with a CanvasJS-style pattern, e.g. "#,##0.##" or
	 * "#,##0,,.## Million" (each comma right before the decimal point
	 * divides by 1,000). Mirrors formatNumber() in assets/js/pie-chart.js.
	 *
	 * @param float  $value  Number.
	 * @param string $format Pattern.
	 * @return string
	 */
	private function toaew_format_number( $value, $format ) {
		$format = (string) $format;

		if ( '' === trim( $format ) ) {
			$format = '#,##0.##';
		}

		if ( ! preg_match( '/[#0][#0,.]*|\.[#0][#0,.]*/', $format, $match, PREG_OFFSET_CAPTURE ) ) {
			return $format;
		}

		$pattern = $match[0][0];
		$prefix  = substr( $format, 0, $match[0][1] );
		$suffix  = substr( $format, $match[0][1] + strlen( $pattern ) );
		$parts   = explode( '.', $pattern, 2 );
		$int_pat = $parts[0];
		$dec_pat = isset( $parts[1] ) ? str_replace( ',', '', $parts[1] ) : '';

		$scale = 0;
		while ( '' !== $int_pat && ',' === substr( $int_pat, -1 ) ) {
			++$scale;
			$int_pat = substr( $int_pat, 0, -1 );
		}

		$grouping = false !== strpos( $int_pat, ',' );
		$min_int  = substr_count( $int_pat, '0' );
		$min_dec  = substr_count( $dec_pat, '0' );
		$max_dec  = strlen( $dec_pat );

		$number   = (float) $value / pow( 1000, $scale );
		$negative = $number < 0;
		$fixed    = number_format( abs( $number ), $max_dec, '.', '' );
		$pieces   = explode( '.', $fixed, 2 );
		$int_part = $pieces[0];
		$dec_part = isset( $pieces[1] ) ? $pieces[1] : '';

		while ( strlen( $dec_part ) > $min_dec && '0' === substr( $dec_part, -1 ) ) {
			$dec_part = substr( $dec_part, 0, -1 );
		}

		$int_part = str_pad( ltrim( $int_part, '0' ), max( 1, $min_int ), '0', STR_PAD_LEFT );

		if ( $grouping ) {
			$int_part = preg_replace( '/\B(?=(\d{3})+(?!\d))/', ',', $int_part );
		}

		return $prefix . ( $negative ? '-' : '' ) . $int_part . ( '' !== $dec_part ? '.' . $dec_part : '' ) . $suffix;
	}

	/**
	 * Collect drawable slices (label, value, resolved color).
	 *
	 * @param array  $settings Widget settings (repeater rows carry __globals__).
	 * @param string $theme    Theme key.
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_collect_points( array $settings, $theme ) {
		$points  = array();
		$palette = $this->toaew_palette( $theme );

		if ( empty( $settings['data_points'] ) || ! is_array( $settings['data_points'] ) ) {
			return $points;
		}

		foreach ( $settings['data_points'] as $row ) {
			$label = isset( $row['point_label'] ) ? (string) $row['point_label'] : '';
			$value = isset( $row['point_value'] ) && is_numeric( $row['point_value'] ) ? (float) $row['point_value'] : 0;

			// Zero/negative values cannot be drawn as a slice.
			if ( $value <= 0 ) {
				continue;
			}

			$color = toaew_resolve_color( $row, 'point_color' );

			if ( '' === $color ) {
				$color = $palette[ count( $points ) % count( $palette ) ];
			}

			$points[] = array(
				'y'          => $value,
				'indexLabel' => $label,
				'color'      => $color,
			);
		}

		return $points;
	}

	/**
	 * Build the chart config consumed by assets/js/pie-chart.js.
	 *
	 * The shape (data[0].dataPoints, legend, title…) is kept from the
	 * earlier CanvasJS build so saved settings keep their meaning.
	 *
	 * @param array  $settings Widget settings.
	 * @param array  $points   Slices from toaew_collect_points().
	 * @param string $theme    Theme key.
	 * @return array
	 */
	private function toaew_build_chart_config( array $settings, array $points, $theme ) {
		$inner_radius = 0;

		if ( ! empty( $settings['inner_radius']['size'] ) ) {
			$inner_radius = max( 0, min( 90, (float) $settings['inner_radius']['size'] ) );
		}

		$series = array(
			'toolTipContent'     => isset( $settings['tooltip_content'] ) ? (string) $settings['tooltip_content'] : '{indexLabel}: {y} (#percent%)',
			'yValueFormatString' => isset( $settings['value_format'] ) ? (string) $settings['value_format'] : '#,##0.##',
			'startAngle'         => isset( $settings['start_angle'] ) ? (int) $settings['start_angle'] : 0,
			'innerRadius'        => $inner_radius,
			'explodeOnClick'     => ( 'yes' === ( $settings['explode_on_click'] ?? '' ) ),
			'dataPoints'         => $points,
		);

		if ( 'yes' === ( $settings['show_index_labels'] ?? '' ) ) {
			$series['indexLabel'] = isset( $settings['index_label_format'] ) && '' !== $settings['index_label_format']
				? (string) $settings['index_label_format']
				: '{indexLabel} - #percent%';
		}

		return array(
			'animationEnabled' => ( 'yes' === ( $settings['animation_enabled'] ?? 'yes' ) ),
			'dark'             => ( 0 === strpos( $theme, 'dark' ) ),
			'data'             => array( $series ),
		);
	}

	/**
	 * Render widget output.
	 *
	 * Title, legend and an accessible data table are rendered server-side;
	 * pie-chart.js draws the SVG slices, labels, tooltips and animation.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$settings = toaew_merge_widget_globals( $this, $settings );

		$raw_points = $this->get_settings( 'data_points' );

		if ( ! empty( $settings['data_points'] ) && is_array( $settings['data_points'] ) && is_array( $raw_points ) ) {
			foreach ( $settings['data_points'] as $index => &$row ) {
				if ( isset( $raw_points[ $index ]['__globals__'] ) && is_array( $raw_points[ $index ]['__globals__'] ) ) {
					$row['__globals__'] = $raw_points[ $index ]['__globals__'];
				}
			}
			unset( $row );
		}

		$theme  = toaew_css_choice( $settings['chart_theme'] ?? 'light2', array( 'light1', 'light2', 'dark1', 'dark2' ), 'light2' );
		$points = $this->toaew_collect_points( $settings, $theme );
		$config = $this->toaew_build_chart_config( $settings, $points, $theme );

		$show_title  = ( 'yes' === ( $settings['show_title'] ?? 'yes' ) ) && ! empty( $settings['chart_title'] );
		$show_legend = ( 'yes' === ( $settings['show_legend'] ?? 'yes' ) );
		$legend_pos  = toaew_css_choice( $settings['legend_position'] ?? 'bottom', array( 'top', 'bottom', 'left', 'right' ), 'bottom' );
		$format      = $config['data'][0]['yValueFormatString'];
		$total       = array_sum( wp_list_pluck( $points, 'y' ) );
		$chart_id    = 'toaew-pie-chart-' . $this->get_id();
		$label       = $show_title ? $settings['chart_title'] : esc_html__( 'Pie chart', 'techoven-aew' );

		$this->add_render_attribute(
			'root',
			array(
				'class'                => array(
					'toaew-pie',
					'toaew-pie--legend-' . $legend_pos,
					0 === strpos( $theme, 'dark' ) ? 'toaew-pie--dark' : 'toaew-pie--light',
				),
				'data-legend-position' => $legend_pos,
			)
		);

		$this->add_render_attribute(
			'canvas',
			array(
				'id'                => $chart_id,
				'class'             => 'toaew-pie__canvas',
				'data-chart-config' => wp_json_encode( $config ),
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<div <?php $this->print_render_attribute_string( 'canvas' ); ?>>
				<?php if ( $show_title ) : ?>
					<div class="toaew-pie__title" id="<?php echo esc_attr( $chart_id . '-title' ); ?>"><?php echo esc_html( $settings['chart_title'] ); ?></div>
				<?php endif; ?>

				<?php if ( empty( $points ) ) : ?>
					<p class="toaew-pie__empty"><?php echo esc_html__( 'Add data points with a value above 0 to display the chart.', 'techoven-aew' ); ?></p>
				<?php else : ?>
					<div class="toaew-pie__body">
						<div class="toaew-pie__plot" role="img" aria-label="<?php echo esc_attr( $label ); ?>"></div>

						<?php if ( $show_legend ) : ?>
							<ul class="toaew-pie__legend" aria-hidden="true">
								<?php foreach ( $points as $point ) : ?>
									<li class="toaew-pie__legend-item">
										<span class="toaew-pie__swatch" style="<?php echo esc_attr( 'background-color:' . $point['color'] ); ?>"></span>
										<span class="toaew-pie__legend-text"><?php echo esc_html( $point['indexLabel'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
					<div class="toaew-pie__tooltip" role="presentation" hidden></div>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $points ) ) : ?>
				<table class="toaew-pie__data">
					<caption><?php echo esc_html( $label ); ?></caption>
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Label', 'techoven-aew' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Value', 'techoven-aew' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Share', 'techoven-aew' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $points as $point ) : ?>
							<tr>
								<th scope="row"><?php echo esc_html( $point['indexLabel'] ); ?></th>
								<td><?php echo esc_html( $this->toaew_format_number( $point['y'], $format ) ); ?></td>
								<td><?php echo esc_html( $this->toaew_format_number( $total > 0 ? $point['y'] / $total * 100 : 0, '#0.##' ) . '%' ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}
}
