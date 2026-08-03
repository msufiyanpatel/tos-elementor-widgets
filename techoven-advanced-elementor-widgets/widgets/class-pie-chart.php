<?php
/**
 * Widget: TO Pie Chart
 *
 * CanvasJS-powered pie / doughnut chart with repeater data points.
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
		if ( ! wp_script_is( 'canvasjs', 'registered' ) ) {
			wp_register_script(
				'canvasjs',
				'https://cdn.canvasjs.com/canvasjs.min.js',
				array(),
				'3.10.0',
				true
			);
		}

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
				array( 'jquery', 'canvasjs', 'elementor-frontend' ),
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
		return esc_html__( 'TO Pie Chart', 'techoven-aew' );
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
		return array( 'pie', 'chart', 'graph', 'canvasjs', 'doughnut', 'stats', 'techoven' );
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
				'description' => esc_html__( 'CanvasJS placeholders: {indexLabel}, #percent, {y}.', 'techoven-aew' ),
				'condition'   => array( 'show_index_labels' => 'yes' ),
			)
		);

		$this->add_control(
			'tooltip_content',
			array(
				'label'       => esc_html__( 'Tooltip', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '{y} - #percent %',
				'description' => esc_html__( 'CanvasJS placeholders: {y}, #percent, {indexLabel}.', 'techoven-aew' ),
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
				'selector' => '{{WRAPPER}} .toaew-pie',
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
				'label'     => esc_html__( 'Legend', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_legend' => 'yes' ),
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
				'selector' => '{{WRAPPER}} .toaew-pie',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build CanvasJS chart configuration array.
	 *
	 * @param array $settings Widget settings.
	 * @return array
	 */
	private function toaew_build_chart_config( array $settings ) {
		$data_points = array();

		if ( ! empty( $settings['data_points'] ) && is_array( $settings['data_points'] ) ) {
			foreach ( $settings['data_points'] as $row ) {
				$label = isset( $row['point_label'] ) ? $row['point_label'] : '';
				$value = isset( $row['point_value'] ) ? floatval( $row['point_value'] ) : 0;

				if ( '' === trim( (string) $label ) && $value <= 0 ) {
					continue;
				}

				$point = array(
					'y'          => $value,
					'indexLabel' => $label,
				);

				$slice_color = toaew_resolve_color( $row, 'point_color' );

				if ( '' !== $slice_color ) {
					$point['color'] = $slice_color;
				}

				$data_points[] = $point;
			}
		}

		$legend_position = isset( $settings['legend_position'] ) ? $settings['legend_position'] : 'bottom';
		$legend_align    = array(
			'top'    => array( 'verticalAlign' => 'top', 'horizontalAlign' => 'center' ),
			'bottom' => array( 'verticalAlign' => 'bottom', 'horizontalAlign' => 'center' ),
			'left'   => array( 'verticalAlign' => 'center', 'horizontalAlign' => 'left' ),
			'right'  => array( 'verticalAlign' => 'center', 'horizontalAlign' => 'right' ),
		);

		$legend = isset( $legend_align[ $legend_position ] )
			? $legend_align[ $legend_position ]
			: $legend_align['bottom'];

		$inner_radius = 0;

		if ( ! empty( $settings['inner_radius']['size'] ) ) {
			$inner_radius = floatval( $settings['inner_radius']['size'] );
		}

		$series = array(
			'type'               => 'pie',
			'showInLegend'       => ( 'yes' === ( $settings['show_legend'] ?? 'yes' ) ),
			'toolTipContent'     => isset( $settings['tooltip_content'] ) ? $settings['tooltip_content'] : '{y} - #percent %',
			'yValueFormatString' => isset( $settings['value_format'] ) ? $settings['value_format'] : '#,##0',
			'legendText'         => '{indexLabel}',
			'startAngle'         => isset( $settings['start_angle'] ) ? intval( $settings['start_angle'] ) : 0,
			'dataPoints'         => $data_points,
		);

		if ( $inner_radius > 0 ) {
			$series['innerRadius'] = $inner_radius . '%';
		}

		if ( 'yes' === ( $settings['show_index_labels'] ?? 'no' ) ) {
			$series['indexLabel'] = isset( $settings['index_label_format'] )
				? $settings['index_label_format']
				: '{indexLabel} - #percent%';
		}

		if ( 'yes' === ( $settings['explode_on_click'] ?? 'no' ) ) {
			$series['explodeOnClick'] = true;
		}

		$config = array(
			'animationEnabled' => ( 'yes' === ( $settings['animation_enabled'] ?? 'yes' ) ),
			'backgroundColor'  => 'transparent',
			'theme'            => isset( $settings['chart_theme'] ) ? $settings['chart_theme'] : 'light2',
			'data'             => array( $series ),
			'legend'           => $legend,
		);

		if ( 'yes' === ( $settings['show_title'] ?? 'yes' ) && ! empty( $settings['chart_title'] ) ) {
			$config['title'] = array(
				'text' => $settings['chart_title'],
			);

			$title_color = toaew_resolve_color( $settings, 'title_color' );

			if ( '' !== $title_color ) {
				$config['title']['fontColor'] = $title_color;
			}

			$this->toaew_apply_typography_to_chart_text(
				$config['title'],
				$settings,
				'title_typography'
			);
		}

		if ( 'yes' === ( $settings['show_legend'] ?? 'yes' ) ) {
			$legend_color = toaew_resolve_color( $settings, 'legend_color' );

			if ( '' !== $legend_color ) {
				$config['legend']['fontColor'] = $legend_color;
			}

			$this->toaew_apply_typography_to_chart_text(
				$config['legend'],
				$settings,
				'legend_typography'
			);
		}

		return $config;
	}

	/**
	 * Map Elementor typography group settings onto a CanvasJS text object.
	 *
	 * @param array  $target   CanvasJS title/legend config (by reference).
	 * @param array  $settings Widget settings.
	 * @param string $prefix   Typography control prefix.
	 * @return void
	 */
	private function toaew_apply_typography_to_chart_text( array &$target, array $settings, $prefix ) {
		$size_key = $prefix . '_font_size';

		if ( ! empty( $settings[ $size_key ]['size'] ) ) {
			$size = floatval( $settings[ $size_key ]['size'] );
			$unit = isset( $settings[ $size_key ]['unit'] ) ? $settings[ $size_key ]['unit'] : 'px';

			if ( 'px' === $unit ) {
				$target['fontSize'] = $size;
			}
		}

		$family_key = $prefix . '_font_family';

		if ( ! empty( $settings[ $family_key ] ) ) {
			$target['fontFamily'] = $settings[ $family_key ];
		}

		$weight_key = $prefix . '_font_weight';

		if ( ! empty( $settings[ $weight_key ] ) ) {
			$target['fontWeight'] = $settings[ $weight_key ];
		}
	}

	/**
	 * Render widget output.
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

		$chart_id = 'toaew-pie-chart-' . $this->get_id();
		$config   = $this->toaew_build_chart_config( $settings );

		$legend_position = isset( $settings['legend_position'] ) ? $settings['legend_position'] : 'bottom';

		$this->add_render_attribute(
			'root',
			array(
				'class'                => 'toaew-pie',
				'data-legend-position' => $legend_position,
			)
		);

		$this->add_render_attribute(
			'canvas',
			array(
				'id'                => $chart_id,
				'class'             => 'toaew-pie__canvas',
				'role'              => 'img',
				'aria-label'        => ! empty( $settings['chart_title'] )
					? $settings['chart_title']
					: esc_html__( 'Pie chart', 'techoven-aew' ),
				'data-chart-config' => wp_json_encode( $config ),
			)
		);
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<div <?php $this->print_render_attribute_string( 'canvas' ); ?>></div>
			<?php if ( empty( $config['data'][0]['dataPoints'] ) ) : ?>
				<p class="toaew-pie__empty"><?php echo esc_html__( 'Add data points to display the chart.', 'techoven-aew' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}
}
