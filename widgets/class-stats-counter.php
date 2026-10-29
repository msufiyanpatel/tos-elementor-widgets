<?php
/**
 * Widget: TOS Stats Counter
 *
 * Group of statistics that count up when scrolled into view (eased,
 * decimals, prefix/suffix, thousands separator). The final value is in the
 * HTML for SEO / no-JS / screen readers; the animation is decorative.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Stats Counter widget.
 */
class TOAEW_Widget_Stats_Counter extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'stats-counter';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'number_color' => 'primary',
		'affix_color' => 'accent',
		'label_color' => 'text',
		'desc_color' => 'text',
		'icon_color' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-stats-counter';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Stats Counter', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-counter';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'stats', 'counter', 'numbers', 'count up', 'metrics', 'kpi', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_stats',
			array(
				'label' => esc_html__( 'Stats', 'techoven-aew' ),
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'icon',
			array(
				'label'       => esc_html__( 'Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$repeater->add_control(
			'number',
			array(
				'label'   => esc_html__( 'Number', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 100,
				'step'    => 0.01,
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'decimals',
			array(
				'label'   => esc_html__( 'Decimals', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 0,
				'min'     => 0,
				'max'     => 3,
			)
		);

		$repeater->add_control(
			'prefix',
			array(
				'label'   => esc_html__( 'Prefix', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);

		$repeater->add_control(
			'suffix',
			array(
				'label'   => esc_html__( 'Suffix', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '+',
			)
		);

		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Label', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'default'     => esc_html__( 'Happy clients', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'stats',
			array(
				'label'       => esc_html__( 'Stats', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ prefix }}{{ number }}{{ suffix }} — {{ label }}',
				'default'     => array(
					array(
						'number' => 250,
						'suffix' => '+',
						'label'  => esc_html__( 'Projects delivered', 'techoven-aew' ),
					),
					array(
						'number'   => 4.9,
						'decimals' => 1,
						'suffix'   => '/5',
						'label'    => esc_html__( 'Average customer rating', 'techoven-aew' ),
					),
					array(
						'number' => 12500,
						'suffix' => '+',
						'label'  => esc_html__( 'Active users', 'techoven-aew' ),
					),
					array(
						'number' => 18,
						'prefix' => '',
						'suffix' => '%',
						'label'  => esc_html__( 'Average cost saving', 'techoven-aew' ),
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
			'duration',
			array(
				'label'   => esc_html__( 'Count Duration (ms)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 2000,
				'min'     => 200,
				'max'     => 10000,
			)
		);

		$this->add_control(
			'separator',
			array(
				'label'   => esc_html__( 'Thousands Separator', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => ',',
				'options' => array(
					','     => esc_html__( 'Comma (12,500)', 'techoven-aew' ),
					'.'     => esc_html__( 'Dot (12.500)', 'techoven-aew' ),
					'space' => esc_html__( 'Space (12 500)', 'techoven-aew' ),
					''      => esc_html__( 'None (12500)', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SELECT,
				'default'        => '4',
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
				'selectors'      => array(
					'{{WRAPPER}} .toaew-stats' => '--toaew-stats-cols: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'left',
				'options'   => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-stats__item' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'dividers',
			array(
				'label'        => esc_html__( 'Dividers Between Stats', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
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

		$this->toaew_color( 'number_color', esc_html__( 'Number Color', 'techoven-aew' ), '--toaew-stats-number', '{{WRAPPER}} .toaew-stats', '#111827' );
		$this->toaew_color( 'affix_color', esc_html__( 'Prefix / Suffix Color', 'techoven-aew' ), '--toaew-stats-affix', '{{WRAPPER}} .toaew-stats', '#4f46e5' );
		$this->toaew_color( 'label_color', esc_html__( 'Label Color', 'techoven-aew' ), '--toaew-stats-label', '{{WRAPPER}} .toaew-stats', '#111827' );
		$this->toaew_color( 'desc_color', esc_html__( 'Description Color', 'techoven-aew' ), '--toaew-stats-desc', '{{WRAPPER}} .toaew-stats', '#6b7280' );
		$this->toaew_color( 'icon_color', esc_html__( 'Icon Color', 'techoven-aew' ), '--toaew-stats-icon', '{{WRAPPER}} .toaew-stats', '#4f46e5' );
		$this->toaew_color( 'divider_color', esc_html__( 'Divider Color', 'techoven-aew' ), '--toaew-stats-divider', '{{WRAPPER}} .toaew-stats', '#e5e7eb' );

		$this->add_responsive_control(
			'gap',
			array(
				'label'      => esc_html__( 'Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 32 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stats' => '--toaew-stats-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_typography( 'number_typography', esc_html__( 'Number Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-stats__number' );
		$this->toaew_typography( 'label_typography', esc_html__( 'Label Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-stats__label' );
		$this->toaew_typography( 'desc_typography', esc_html__( 'Description Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-stats__desc' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'Stat Boxes', 'techoven-aew' ), 'selector' => '.toaew-stats__item' ),
				'icon' => array( 'type' => 'icon', 'label' => esc_html__( 'Icon', 'techoven-aew' ), 'selector' => '.toaew-stats__icon', 'hover' => '.toaew-stats__item:hover .toaew-stats__icon' ),
				'number' => array( 'type' => 'text', 'label' => esc_html__( 'Number', 'techoven-aew' ), 'selector' => '.toaew-stats__number', 'typo' => false, 'align' => true ),
				'affix' => array( 'type' => 'text', 'label' => esc_html__( 'Prefix / Suffix', 'techoven-aew' ), 'selector' => '.toaew-stats__affix' ),
				'label' => array( 'type' => 'text', 'label' => esc_html__( 'Label', 'techoven-aew' ), 'selector' => '.toaew-stats__label', 'typo' => false, 'align' => true ),
				'desc' => array( 'type' => 'text', 'label' => esc_html__( 'Description', 'techoven-aew' ), 'selector' => '.toaew-stats__desc', 'typo' => false, 'align' => true ),
			)
		);
	}

	/**
	 * Format a number with separator and decimals.
	 *
	 * @param float  $value     Number.
	 * @param int    $decimals  Decimals.
	 * @param string $separator Thousands separator.
	 * @return string
	 */
	private function toaew_format( $value, $decimals, $separator ) {
		return number_format( (float) $value, $decimals, ',' === $separator ? '.' : ( '.' === $separator ? ',' : '.' ), $separator );
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$stats    = ! empty( $settings['stats'] ) && is_array( $settings['stats'] ) ? $settings['stats'] : array();

		if ( empty( $stats ) ) {
			return;
		}

		$separator = $settings['separator'] ?? ',';
		$separator = 'space' === $separator ? ' ' : toaew_css_choice( $separator, array( ',', '.', '' ), ',' );
		$classes   = 'toaew-stats' . ( 'yes' === ( $settings['dividers'] ?? 'yes' ) ? ' has-dividers' : '' );
		?>
		<div class="<?php echo esc_attr( $classes ); ?>" data-duration="<?php echo esc_attr( (string) max( 200, min( 10000, (int) ( $settings['duration'] ?? 2000 ) ) ) ); ?>" data-separator="<?php echo esc_attr( $separator ); ?>">
			<?php foreach ( $stats as $stat ) : ?>
				<?php
				$number   = is_numeric( $stat['number'] ?? null ) ? (float) $stat['number'] : 0;
				$decimals = max( 0, min( 3, (int) ( $stat['decimals'] ?? 0 ) ) );
				$final    = $this->toaew_format( $number, $decimals, $separator );
				?>
				<div class="toaew-stats__item">
					<?php if ( ! empty( $stat['icon']['value'] ) ) : ?>
						<span class="toaew-stats__icon" aria-hidden="true"><?php \Elementor\Icons_Manager::render_icon( $stat['icon'], array( 'aria-hidden' => 'true' ) ); ?></span>
					<?php endif; ?>
					<?php // Spans are printed back-to-back: whitespace would show as a gap ("92 +"). ?>
					<p class="toaew-stats__number"><?php
					if ( ! empty( $stat['prefix'] ) ) {
						echo '<span class="toaew-stats__affix">' . esc_html( $stat['prefix'] ) . '</span>';
					}
					echo '<span class="toaew-stats__value" data-value="' . esc_attr( (string) $number ) . '" data-decimals="' . esc_attr( (string) $decimals ) . '">' . esc_html( $final ) . '</span>';
					if ( ! empty( $stat['suffix'] ) ) {
						echo '<span class="toaew-stats__affix">' . esc_html( $stat['suffix'] ) . '</span>';
					}
					?></p>
					<?php if ( ! empty( $stat['label'] ) ) : ?>
						<p class="toaew-stats__label"><?php echo esc_html( $stat['label'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $stat['description'] ) ) : ?>
						<p class="toaew-stats__desc"><?php echo esc_html( $stat['description'] ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
