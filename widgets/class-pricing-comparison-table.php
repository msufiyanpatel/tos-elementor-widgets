<?php
/**
 * Widget: TOS Pricing Comparison Table
 *
 * A Preline.co-style feature comparison table: plan columns across the top
 * (name, price, CTA), feature rows down the left, and per-plan values in
 * each cell (check / cross / custom text / custom icon).
 *
 * Styling model:
 * - Non-responsive editable values → inline --toaew-pct-* CSS variables on
 *   the wrapper (same pattern as the button widgets).
 * - Responsive editable values → the same variables emitted via Elementor
 *   `selectors` scoped to {{WRAPPER}} (Elementor generates the breakpoint
 *   media queries; inline styles cannot carry per-device values).
 * - Group controls (typography / box-shadow / border) → native {{WRAPPER}}
 *   selectors.
 *
 * Layout behavior:
 * - Desktop: standard table.
 * - Tablet (≤1024/768): "Horizontal Scroll" or "Reduced Spacing" (control).
 * - Mobile (≤430): "Horizontal Scroll" or "Stacked Cards" (control). The
 *   stacked-cards view is a parallel markup block (pure CSS cannot regroup
 *   a row-major table into column-major cards), toggled by media query.
 * - Optional sticky header row and sticky feature column (CSS sticky).
 *
 * Namespaces: .toaew-pct / --toaew-pct-* — fully separate from the button
 * widgets so nothing collides on a shared page.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pricing Comparison Table widget.
 */
class TOAEW_Widget_Pricing_Comparison_Table extends \Elementor\Widget_Base {

	/**
	 * Maximum number of plan columns supported.
	 */
	const TOAEW_MAX_PLANS = 4;

	/**
	 * Constructor. Registers (does not enqueue) the scoped assets so they
	 * only load via get_style_depends() / get_script_depends() when the
	 * widget actually renders.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->toaew_register_assets();
	}

	/**
	 * Register the widget stylesheet + tooltip script handles.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		TOAEW_Widget_Base::toaew_register_core();

		if ( ! wp_style_is( 'toaew-pricing-table', 'registered' ) ) {
			wp_register_style(
				'toaew-pricing-table',
				TOAEW_PLUGIN_URL . 'assets/css/pricing-table.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-pricing-table', 'registered' ) ) {
			wp_register_script(
				'toaew-pricing-table',
				TOAEW_PLUGIN_URL . 'assets/js/pricing-table.js',
				array( 'toaew-core' ),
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
		return 'toaew-pricing-comparison-table';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Pricing Comparison Table', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-price-table';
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
		return array( 'pricing', 'comparison', 'table', 'plans', 'features', 'techoven', 'tos' );
	}

	/**
	 * Scoped style dependencies (loaded only when the widget renders).
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-pricing-table' );
	}

	/**
	 * Scoped script dependencies — keyboard-accessible tooltip toggling.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-core', 'toaew-pricing-table' );
	}

	/**
	 * Editor config — standard settings repeater only (not nested elements).
	 *
	 * Prevents Elementor's NestedRepeaterDuplicate/MoveContainer hooks from
	 * treating this widget as a nested container widget.
	 *
	 * @return array<string, mixed>
	 */
	protected function get_initial_config() {
		return array_merge(
			parent::get_initial_config(),
			array(
				'support_nesting' => false,
			)
		);
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		// Content tab.
		$this->toaew_section_header_controls();
		$this->toaew_plan_controls();
		$this->toaew_feature_controls();
		$this->toaew_collapse_controls();
		$this->toaew_plan_switch_controls();
		$this->toaew_icon_controls();
		$this->toaew_footer_cta_controls();

		// Style tab.
		$this->toaew_style_wrapper();
		$this->toaew_style_header();
		$this->toaew_style_table();
		$this->toaew_style_feature_column();
		$this->toaew_style_plan_columns();
		$this->toaew_style_rows();
		$this->toaew_style_icons();
		$this->toaew_style_cta();
		$this->toaew_style_more_button();
		$this->toaew_style_responsive();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: SECTION HEADER
	 * ------------------------------------------------------------------- */

	/**
	 * Header block controls (eyebrow, heading, description).
	 *
	 * @return void
	 */
	private function toaew_section_header_controls() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Section Header', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_header',
			array(
				'label'        => esc_html__( 'Show Header Block', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'header_eyebrow',
			array(
				'label'       => esc_html__( 'Eyebrow Text', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'Optional small text above the heading', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'header_heading',
			array(
				'label'     => esc_html__( 'Heading', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Simple, transparent pricing', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'header_heading_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'header_description',
			array(
				'label'     => esc_html__( 'Description', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXTAREA,
				'rows'      => 3,
				'default'   => esc_html__( 'Increase your teams productivity. Get things done in rapid time.', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_responsive_control(
			'header_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'center',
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
				'condition' => array( 'show_header' => 'yes' ),
				'selectors_dictionary' => array(
					'left'   => 'margin-inline: 0 auto; text-align: left;',
					'center' => 'margin-inline: auto; text-align: center;',
					'right'  => 'margin-inline: auto 0; text-align: right;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-pct__header' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: PLAN SETTINGS
	 * ------------------------------------------------------------------- */

	/**
	 * Default URL structure for plan CTA link repeater sub-field.
	 *
	 * @return array<string, string>
	 */
	private function toaew_default_plan_cta_link() {
		return array(
			'url'               => '#',
			'is_external'       => '',
			'nofollow'          => '',
			'custom_attributes' => '',
		);
	}

	/**
	 * Empty Elementor icons control value.
	 *
	 * @return array<string, string>
	 */
	private function toaew_default_empty_icon() {
		return array(
			'value'   => '',
			'library' => '',
		);
	}

	/**
	 * Align one repeater default row to exactly match registered field names.
	 *
	 * @param \Elementor\Repeater $repeater Repeater instance with fields registered.
	 * @param array<string,mixed> $row      Partial or full default row values.
	 * @return array<string,mixed>
	 */
	private function toaew_align_repeater_default_row( \Elementor\Repeater $repeater, array $row ) {
		$aligned = array();

		foreach ( $repeater->get_controls() as $field_name => $field ) {
			if ( array_key_exists( $field_name, $row ) ) {
				$aligned[ $field_name ] = $row[ $field_name ];
				continue;
			}

			if ( isset( $field['default'] ) ) {
				$aligned[ $field_name ] = $field['default'];
				continue;
			}

			if ( \Elementor\Controls_Manager::ICONS === $field['type'] ) {
				$aligned[ $field_name ] = $this->toaew_default_empty_icon();
				continue;
			}

			if ( \Elementor\Controls_Manager::URL === $field['type'] ) {
				$aligned[ $field_name ] = $this->toaew_default_plan_cta_link();
				continue;
			}

			$aligned[ $field_name ] = '';
		}

		return $aligned;
	}

	/**
	 * Align every default row to the repeater field name list (case-sensitive).
	 *
	 * @param \Elementor\Repeater   $repeater Repeater instance.
	 * @param array<int,array<string,mixed>> $rows Default rows.
	 * @return array<int,array<string,mixed>>
	 */
	private function toaew_align_repeater_defaults( \Elementor\Repeater $repeater, array $rows ) {
		if ( empty( $rows ) ) {
			$rows = array( array() );
		}

		return array_map(
			function ( $row ) use ( $repeater ) {
				return $this->toaew_align_repeater_default_row( $repeater, $row );
			},
			$rows
		);
	}

	/**
	 * One plans-repeater row with every field key defined in the repeater.
	 *
	 * @param array<string, mixed> $overrides Per-field overrides.
	 * @return array<string, mixed>
	 */
	private function toaew_default_plan_row( array $overrides = array() ) {
		return array_merge(
			array(
				'plan_name'        => esc_html__( 'Plan', 'techoven-aew' ),
				'plan_subtitle'    => '',
				'plan_currency'    => '$',
				'plan_price'       => '19',
				'plan_period'      => esc_html__( '/month', 'techoven-aew' ),
				'plan_description' => '',
				'plan_badge'       => '',
				'plan_highlighted' => '',
				'plan_cta_text'    => esc_html__( 'Get started', 'techoven-aew' ),
				'plan_cta_link'    => $this->toaew_default_plan_cta_link(),
				'plan_cta_icon'    => $this->toaew_default_empty_icon(),
			),
			$overrides
		);
	}

	/**
	 * Default rows for the plans repeater control.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_plans() {
		return array(
			$this->toaew_default_plan_row(
				array(
					'plan_name'     => esc_html__( 'Free', 'techoven-aew' ),
					'plan_subtitle' => esc_html__( 'Free forever', 'techoven-aew' ),
					'plan_price'    => '',
				)
			),
			$this->toaew_default_plan_row(
				array(
					'plan_name'        => esc_html__( 'Startup', 'techoven-aew' ),
					'plan_subtitle'    => esc_html__( '$39 per month billed annually', 'techoven-aew' ),
					'plan_price'       => '',
					'plan_highlighted' => 'yes',
				)
			),
			$this->toaew_default_plan_row(
				array(
					'plan_name'     => esc_html__( 'Team', 'techoven-aew' ),
					'plan_subtitle' => esc_html__( '$89 per month billed annually', 'techoven-aew' ),
					'plan_price'    => '',
				)
			),
			$this->toaew_default_plan_row(
				array(
					'plan_name'     => esc_html__( 'Enterprise', 'techoven-aew' ),
					'plan_subtitle' => esc_html__( '$149 per month billed annually', 'techoven-aew' ),
					'plan_price'    => '',
				)
			),
		);
	}

	/**
	 * Section-heading row for the features repeater.
	 *
	 * @param string $title Section title.
	 * @return array<string, string>
	 */
	private function toaew_default_feature_section_row( $title ) {
		$row = array(
			'row_type'        => 'section',
			'section_title'   => $title,
			'feature_group'   => '',
			'feature_name'    => '',
			'feature_tooltip' => '',
		);

		for ( $i = 1; $i <= self::TOAEW_MAX_PLANS; $i++ ) {
			$row[ "plan_{$i}_value" ] = 'included';
			$row[ "plan_{$i}_text" ]  = '';
			$row[ "plan_{$i}_icon" ]  = $this->toaew_default_empty_icon();
		}

		return $row;
	}

	/**
	 * Feature row with all plan value keys for the features repeater.
	 *
	 * @param string               $name        Feature label.
	 * @param array<int, string>   $plan_values plan_N_value for each column.
	 * @param array<string, string> $plan_texts plan_N_text when value type is text.
	 * @return array<string, mixed>
	 */
	private function toaew_default_feature_row( $name, array $plan_values = array(), array $plan_texts = array() ) {
		$row = array(
			'row_type'        => 'feature',
			'section_title'   => '',
			'feature_group'   => '',
			'feature_name'    => $name,
			'feature_tooltip' => '',
		);

		for ( $i = 1; $i <= self::TOAEW_MAX_PLANS; $i++ ) {
			$row[ "plan_{$i}_value" ] = $plan_values[ $i ] ?? 'included';
			$row[ "plan_{$i}_text" ]  = $plan_texts[ "plan_{$i}_text" ] ?? ( $plan_texts[ $i ] ?? '' );
			$row[ "plan_{$i}_icon" ]  = $this->toaew_default_empty_icon();
		}

		return $row;
	}

	/**
	 * Default rows for the features repeater control.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_features() {
		return array(
			$this->toaew_default_feature_section_row( esc_html__( 'General', 'techoven-aew' ) ),
			$this->toaew_default_feature_row(
				esc_html__( 'Number of seats', 'techoven-aew' ),
				array(
					1 => 'text',
					2 => 'text',
					3 => 'text',
					4 => 'text',
				),
				array(
					1 => '1',
					2 => esc_html__( 'Up to 3', 'techoven-aew' ),
					3 => esc_html__( 'Up to 10', 'techoven-aew' ),
					4 => esc_html__( 'Unlimited', 'techoven-aew' ),
				)
			),
			$this->toaew_default_feature_row(
				esc_html__( 'Storage', 'techoven-aew' ),
				array(
					1 => 'text',
					2 => 'text',
					3 => 'text',
					4 => 'text',
				),
				array(
					1 => '15 GB',
					2 => '1 TB',
					3 => '15 TB',
					4 => esc_html__( 'Unlimited', 'techoven-aew' ),
				)
			),
			$this->toaew_default_feature_row(
				esc_html__( 'Email sharing', 'techoven-aew' ),
				array_fill( 1, self::TOAEW_MAX_PLANS, 'included' )
			),
			$this->toaew_default_feature_row(
				esc_html__( 'Any time, anywhere access', 'techoven-aew' ),
				array(
					1 => 'excluded',
					2 => 'included',
					3 => 'included',
					4 => 'included',
				)
			),
			$this->toaew_default_feature_section_row( esc_html__( 'Financial data', 'techoven-aew' ) ),
			$this->toaew_default_feature_row(
				esc_html__( 'Open/High/Low/Close', 'techoven-aew' ),
				array(
					1 => 'excluded',
					2 => 'excluded',
					3 => 'included',
					4 => 'included',
				)
			),
			$this->toaew_default_feature_row(
				esc_html__( 'Price-volume difference indicator', 'techoven-aew' ),
				array(
					1 => 'excluded',
					2 => 'included',
					3 => 'included',
					4 => 'included',
				)
			),
			$this->toaew_default_feature_section_row( esc_html__( 'Additional features', 'techoven-aew' ) ),
			$this->toaew_default_feature_row(
				esc_html__( 'Dedicated account manager', 'techoven-aew' ),
				array(
					1 => 'excluded',
					2 => 'excluded',
					3 => 'included',
					4 => 'included',
				)
			),
			$this->toaew_default_feature_row(
				esc_html__( '24/7 support', 'techoven-aew' ),
				array(
					1 => 'excluded',
					2 => 'included',
					3 => 'included',
					4 => 'included',
				)
			),
		);
	}

	/**
	 * Plan count select + plans repeater.
	 *
	 * @return void
	 */
	private function toaew_plan_controls() {
		$this->start_controls_section(
			'section_plans',
			array(
				'label' => esc_html__( 'Plan Settings', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'plan_count',
			array(
				'label'       => esc_html__( 'Number of Plans', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '4',
				'options'     => array(
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
				'description' => esc_html__( 'Only the first N plans from the list below are rendered.', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'show_header_cta',
			array(
				'label'        => esc_html__( 'Show CTA Buttons In Plan Headers', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'billing_group',
			array(
				'label'       => esc_html__( 'Billing Toggle Group', 'techoven-aew' ),
				'description' => esc_html__( 'Group name of a TOS Pricing Toggle on the same page (e.g. billing). Plans with a yearly price switch with it.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
			)
		);

		$plan = new \Elementor\Repeater();

		$plan->add_control(
			'plan_name',
			array(
				'label'   => esc_html__( 'Plan Name', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Plan', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$plan->add_control(
			'plan_subtitle',
			array(
				'label'   => esc_html__( 'Subtitle', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'dynamic' => array( 'active' => true ),
			)
		);

		$plan->add_control(
			'plan_currency',
			array(
				'label'   => esc_html__( 'Currency Symbol', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '$',
			)
		);

		$plan->add_control(
			'plan_price',
			array(
				'label'   => esc_html__( 'Price', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '19',
				'dynamic' => array( 'active' => true ),
			)
		);

		$plan->add_control(
			'plan_period',
			array(
				'label'   => esc_html__( 'Billing Period', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '/month', 'techoven-aew' ),
			)
		);

		$plan->add_control(
			'plan_price_alt',
			array(
				'label'       => esc_html__( 'Yearly Price (Pricing Toggle)', 'techoven-aew' ),
				'description' => esc_html__( 'Shown when a TOS Pricing Toggle with this table\'s group is set to its second option. Leave empty to keep one price.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'dynamic'     => array( 'active' => true ),
				'separator'   => 'before',
			)
		);

		$plan->add_control(
			'plan_period_alt',
			array(
				'label'   => esc_html__( 'Yearly Billing Period', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( '/year', 'techoven-aew' ),
			)
		);

		$plan->add_control(
			'plan_description',
			array(
				'label'   => esc_html__( 'Description', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'dynamic' => array( 'active' => true ),
			)
		);

		$plan->add_control(
			'plan_badge',
			array(
				'label'       => esc_html__( 'Badge Text', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'e.g. Most popular', 'techoven-aew' ),
			)
		);

		$plan->add_control(
			'plan_highlighted',
			array(
				'label'        => esc_html__( 'Highlighted / Recommended', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$plan->add_control(
			'plan_cta_text',
			array(
				'label'   => esc_html__( 'CTA Button Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Get started', 'techoven-aew' ),
			)
		);

		$plan->add_control(
			'plan_cta_link',
			array(
				'label'       => esc_html__( 'CTA URL', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'techoven-aew' ),
				'options'     => array( 'url', 'is_external', 'nofollow' ),
				'default'     => array( 'url' => '#' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$plan->add_control(
			'plan_cta_icon',
			array(
				'label'       => esc_html__( 'CTA Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'plans',
			array(
				'label'       => esc_html__( 'Plans', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $plan->get_controls(),
				'title_field' => '{{{ plan_name }}}',
				'default'     => $this->toaew_align_repeater_defaults( $plan, $this->toaew_default_plans() ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: FEATURE ROWS
	 * ------------------------------------------------------------------- */

	/**
	 * Feature rows repeater with per-plan value fields.
	 *
	 * Elementor repeaters cannot nest, so each row carries one value field
	 * set per possible plan column (plan_1_value … plan_4_value) plus
	 * conditional custom text / custom icon sub-fields.
	 *
	 * @return void
	 */
	private function toaew_feature_controls() {
		$this->start_controls_section(
			'section_features',
			array(
				'label' => esc_html__( 'Feature Rows & Headings', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$feature = new \Elementor\Repeater();

		$feature->add_control(
			'row_type',
			array(
				'label'   => esc_html__( 'Row Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'feature',
				'options' => array(
					'section' => esc_html__( 'Section Heading', 'techoven-aew' ),
					'feature' => esc_html__( 'Feature Row', 'techoven-aew' ),
				),
			)
		);

		$feature->add_control(
			'section_title',
			array(
				'label'       => esc_html__( 'Section Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'General', 'techoven-aew' ),
				'placeholder' => esc_html__( 'e.g. General, Financial data', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'row_type' => 'section' ),
			)
		);

		$feature->add_control(
			'feature_group',
			array(
				'label'       => esc_html__( 'Inline Group Label (legacy)', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Optional heading above this feature', 'techoven-aew' ),
				'description' => esc_html__( 'Prefer adding a separate "Section Heading" row instead.', 'techoven-aew' ),
				'condition'   => array( 'row_type' => 'feature' ),
			)
		);

		$feature->add_control(
			'feature_name',
			array(
				'label'     => esc_html__( 'Feature Name', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Feature', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'row_type' => 'feature' ),
			)
		);

		$feature->add_control(
			'feature_tooltip',
			array(
				'label'       => esc_html__( 'Tooltip / Description', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'description' => esc_html__( 'Optional helper text shown in a keyboard-accessible tooltip next to the feature name.', 'techoven-aew' ),
				'condition'   => array( 'row_type' => 'feature' ),
			)
		);

		// Per-plan value fields (plan_1_value … plan_4_value) with
		// conditional custom-text / custom-icon sub-fields.
		for ( $i = 1; $i <= self::TOAEW_MAX_PLANS; $i++ ) {
			$row_type_condition = array( 'row_type' => 'feature' );

			$value_field = array(
				'label'     => sprintf(
					/* translators: %d: plan column number. */
					esc_html__( 'Plan %d Value', 'techoven-aew' ),
					$i
				),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'included',
				'options'   => array(
					'included' => esc_html__( 'Included', 'techoven-aew' ),
					'excluded' => esc_html__( 'Excluded', 'techoven-aew' ),
					'text'     => esc_html__( 'Custom Text', 'techoven-aew' ),
					'icon'     => esc_html__( 'Custom Icon', 'techoven-aew' ),
				),
				'condition' => $row_type_condition,
			);

			if ( $i > 1 ) {
				$value_field['separator'] = 'before';
			}

			$feature->add_control(
				"plan_{$i}_value",
				$value_field
			);

			$feature->add_control(
				"plan_{$i}_text",
				array(
					'label'     => esc_html__( 'Custom Text', 'techoven-aew' ),
					'type'      => \Elementor\Controls_Manager::TEXT,
					'dynamic'   => array( 'active' => true ),
					'condition' => array(
						'row_type'        => 'feature',
						"plan_{$i}_value" => 'text',
					),
				)
			);

			$feature->add_control(
				"plan_{$i}_icon",
				array(
					'label'       => esc_html__( 'Custom Icon', 'techoven-aew' ),
					'type'        => \Elementor\Controls_Manager::ICONS,
					'skin'        => 'inline',
					'label_block' => false,
					'condition'   => array(
						'row_type'        => 'feature',
						"plan_{$i}_value" => 'icon',
					),
				)
			);
		}

		$this->add_control(
			'features',
			array(
				'label'       => esc_html__( 'Features', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $feature->get_controls(),
				'title_field' => '{{{ row_type === "section" ? section_title : feature_name }}}',
				'default'     => $this->toaew_align_repeater_defaults( $feature, $this->toaew_default_features() ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: SHOW MORE / COLLAPSE
	 * ------------------------------------------------------------------- */

	/**
	 * "View all features" collapse controls. When enabled, only the first
	 * N feature rows show; a button reveals the rest (progressive
	 * disclosure) — mirroring the Preline "View all features" pattern.
	 *
	 * @return void
	 */
	private function toaew_collapse_controls() {
		$this->start_controls_section(
			'section_collapse',
			array(
				'label' => esc_html__( 'Show More / Collapse', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'enable_collapse',
			array(
				'label'        => esc_html__( 'Enable "View All" Toggle', 'techoven-aew' ),
				'description'  => esc_html__( 'Show a limited number of feature rows, then reveal the rest with a button.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'collapse_rows',
			array(
				'label'       => esc_html__( 'Rows Visible When Collapsed', 'techoven-aew' ),
				'description' => esc_html__( 'How many feature rows (not section headings) to show before the toggle.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 100,
				'step'        => 1,
				'default'     => 4,
				'condition'   => array( 'enable_collapse' => 'yes' ),
			)
		);

		$this->add_control(
			'show_more_text',
			array(
				'label'     => esc_html__( 'Show More Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'View all features', 'techoven-aew' ),
				'condition' => array( 'enable_collapse' => 'yes' ),
			)
		);

		$this->add_control(
			'collapse_close_label',
			array(
				'label'       => esc_html__( 'Close Button Label', 'techoven-aew' ),
				'description' => esc_html__( 'Accessible label for the X close button shown when expanded.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Show fewer features', 'techoven-aew' ),
				'condition'   => array( 'enable_collapse' => 'yes' ),
			)
		);

		$this->add_control(
			'collapse_fade',
			array(
				'label'        => esc_html__( 'Fade Out Hidden Rows', 'techoven-aew' ),
				'description'  => esc_html__( 'Adds a soft gradient over the last visible rows while collapsed.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'enable_collapse' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: PLAN CARD SWITCHER
	 * ------------------------------------------------------------------- */

	/**
	 * Clickable plan-card switcher. When enabled, clicking a plan card
	 * highlights it and can filter/focus the comparison to that plan
	 * (mobile) or mark it as the active recommended column (desktop).
	 *
	 * @return void
	 */
	private function toaew_plan_switch_controls() {
		$this->start_controls_section(
			'section_plan_switch',
			array(
				'label' => esc_html__( 'Plan Card Switcher', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'enable_plan_switch',
			array(
				'label'        => esc_html__( 'Clickable Plan Cards', 'techoven-aew' ),
				'description'  => esc_html__( 'Click a plan card to make it active. Feature values update to show that plan’s inclusion, exclusion, and custom text as the focused column.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'default_active_plan',
			array(
				'label'       => esc_html__( 'Default Active Plan', 'techoven-aew' ),
				'description' => esc_html__( 'Which plan card starts selected (1 = first plan). Matching the “Highlighted” plan works best.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 4,
				'step'        => 1,
				'default'     => 2,
				'condition'   => array( 'enable_plan_switch' => 'yes' ),
			)
		);

		$this->add_control(
			'plan_switch_mode',
			array(
				'label'       => esc_html__( 'Switch Behavior', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'highlight',
				'options'     => array(
					'highlight' => esc_html__( 'Highlight Active Card Only', 'techoven-aew' ),
					'focus'     => esc_html__( 'Highlight + Emphasize Active Column', 'techoven-aew' ),
					'filter'    => esc_html__( 'Show Only Active Plan Values (Mobile-style)', 'techoven-aew' ),
				),
				'description' => esc_html__( '“Filter” hides other plan columns and shows only the selected plan’s inclusion / exclusion / custom text.', 'techoven-aew' ),
				'condition'   => array( 'enable_plan_switch' => 'yes' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: DEFAULT ICONS
	 * ------------------------------------------------------------------- */

	/**
	 * Default included / excluded icon controls.
	 *
	 * @return void
	 */
	private function toaew_icon_controls() {
		$this->start_controls_section(
			'section_icons',
			array(
				'label' => esc_html__( 'Icons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'icon_check',
			array(
				'label'       => esc_html__( 'Included Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'default'     => array(
					'value'   => 'fas fa-check',
					'library' => 'fa-solid',
				),
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->add_control(
			'icon_cross',
			array(
				'label'       => esc_html__( 'Excluded Icon', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'default'     => array(
					'value'   => 'fas fa-minus',
					'library' => 'fa-solid',
				),
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * CONTENT: FOOTER CTA ROW
	 * ------------------------------------------------------------------- */

	/**
	 * Footer CTA row controls. Reuses each plan's CTA fields from the
	 * plan repeater rather than duplicating text/URL controls.
	 *
	 * @return void
	 */
	private function toaew_footer_cta_controls() {
		$this->start_controls_section(
			'section_footer_cta',
			array(
				'label' => esc_html__( 'Footer CTA Row', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'show_footer_cta',
			array(
				'label'        => esc_html__( 'Show Footer CTA Row', 'techoven-aew' ),
				'description'  => esc_html__( 'Repeats each plan\'s CTA button in a final table row.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 1. WRAPPER
	 * ------------------------------------------------------------------- */

	/**
	 * Wrapper style controls.
	 *
	 * @return void
	 */
	private function toaew_style_wrapper() {
		$this->start_controls_section(
			'section_style_wrapper',
			array(
				'label' => esc_html__( 'Wrapper', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'wrapper_max_width',
			array(
				'label'      => esc_html__( 'Max Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 300, 'max' => 1600 ),
					'%'  => array( 'min' => 10, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-wrap-maxw: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_align',
			array(
				'label'                => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'options'              => array(
					'left'   => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center' => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-center',
					),
					'right'  => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'selectors_dictionary' => array(
					'left'   => '--toaew-pct-wrap-mi: 0 auto;',
					'center' => '--toaew-pct-wrap-mi: auto;',
					'right'  => '--toaew-pct-wrap-mi: auto 0;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-pct' => '{{VALUE}}',
				),
			)
		);

		$this->add_control(
			'wrapper_bg',
			array(
				'label' => esc_html__( 'Background Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-wrap-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-wrap-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_margin',
			array(
				'label'      => esc_html__( 'Margin', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-wrap-margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'wrapper_border',
				'selector' => '{{WRAPPER}} .toaew-pct',
			)
		);

		$this->add_responsive_control(
			'wrapper_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-wrap-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'wrapper_shadow',
				'selector' => '{{WRAPPER}} .toaew-pct',
			)
		);

		$this->add_control(
			'wrapper_overflow',
			array(
				'label'   => esc_html__( 'Overflow', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'visible',
				'options' => array(
					'visible' => esc_html__( 'Visible', 'techoven-aew' ),
					'hidden'  => esc_html__( 'Hidden', 'techoven-aew' ),
					'auto'    => esc_html__( 'Scroll', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 2. HEADER AREA
	 * ------------------------------------------------------------------- */

	/**
	 * Header area style controls.
	 *
	 * @return void
	 */
	private function toaew_style_header() {
		$this->start_controls_section(
			'section_style_header',
			array(
				'label'     => esc_html__( 'Header Area', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'show_header' => 'yes' ),
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label' => esc_html__( 'Eyebrow Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-eyebrow-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'heading_typo',
				'label'    => esc_html__( 'Heading Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__heading',
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label' => esc_html__( 'Heading Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_heading_color_selectors( '--toaew-pct-heading-color', '{{WRAPPER}} .toaew-pct', '{{WRAPPER}} .toaew-pct__heading' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'desc_typo',
				'label'    => esc_html__( 'Description Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__description',
			)
		);

		$this->add_control(
			'desc_color',
			array(
				'label' => esc_html__( 'Description Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-desc-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_responsive_control(
			'header_gap',
			array(
				'label'      => esc_html__( 'Space Below Header', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 150 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-header-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 3. TABLE
	 * ------------------------------------------------------------------- */

	/**
	 * Table style controls.
	 *
	 * @return void
	 */
	private function toaew_style_table() {
		$this->start_controls_section(
			'section_style_table',
			array(
				'label' => esc_html__( 'Table', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'table_bg',
			array(
				'label' => esc_html__( 'Table Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-table-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_responsive_control(
			'row_height',
			array(
				'label'      => esc_html__( 'Row Height', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 30, 'max' => 200 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-row-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'plan_col_width',
			array(
				'label'      => esc_html__( 'Plan Column Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array(
					'%'  => array( 'min' => 10, 'max' => 45 ),
					'px' => array( 'min' => 80, 'max' => 500 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-plan-col-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'col_gap',
			array(
				'label'      => esc_html__( 'Horizontal Gap Between Columns', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-col-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'table_border_color',
			array(
				'label' => esc_html__( 'Border / Divider Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-border-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'divider_style',
			array(
				'label'   => esc_html__( 'Divider Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'solid',
				'options' => array(
					'solid'  => esc_html__( 'Solid', 'techoven-aew' ),
					'dashed' => esc_html__( 'Dashed', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'table_radius',
			array(
				'label'      => esc_html__( 'Table Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-table-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'table_shadow',
				'selector' => '{{WRAPPER}} .toaew-pct__table',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 4. FEATURE COLUMN
	 * ------------------------------------------------------------------- */

	/**
	 * Feature column style controls.
	 *
	 * @return void
	 */
	private function toaew_style_feature_column() {
		$this->start_controls_section(
			'section_style_feature_col',
			array(
				'label' => esc_html__( 'Feature Column', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'feature_typo',
				'label'    => esc_html__( 'Feature Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__feature-name',
			)
		);

		$this->add_control(
			'feature_color',
			array(
				'label' => esc_html__( 'Feature Text Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-feature-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_responsive_control(
			'feature_col_width',
			array(
				'label'      => esc_html__( 'Feature Column Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '%', 'px' ),
				'range'      => array(
					'%'  => array( 'min' => 10, 'max' => 60 ),
					'px' => array( 'min' => 100, 'max' => 600 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-feature-col-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'tip_color',
			array(
				'label'     => esc_html__( 'Tooltip Icon Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-tip-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_responsive_control(
			'tip_size',
			array(
				'label'      => esc_html__( 'Tooltip Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-tip-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'tip_bubble_bg',
			array(
				'label' => esc_html__( 'Tooltip Bubble Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-tip-bubble-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'tip_bubble_color',
			array(
				'label' => esc_html__( 'Tooltip Bubble Text Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-tip-bubble-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 5. PLAN COLUMNS
	 * ------------------------------------------------------------------- */

	/**
	 * Plan column style controls.
	 *
	 * @return void
	 */
	private function toaew_style_plan_columns() {
		$this->start_controls_section(
			'section_style_plans',
			array(
				'label' => esc_html__( 'Plan Columns', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'plan_title_typo',
				'label'    => esc_html__( 'Plan Title Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__plan-name, {{WRAPPER}} .toaew-pct__card-name',
			)
		);

		$this->add_control(
			'plan_name_color',
			array(
				'label' => esc_html__( 'Plan Title Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-plan-name-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'price_typo',
				'label'    => esc_html__( 'Price Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__amount',
			)
		);

		$this->add_control(
			'price_color',
			array(
				'label' => esc_html__( 'Price Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-price-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'period_typo',
				'label'    => esc_html__( 'Period Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__period',
			)
		);

		$this->add_control(
			'period_color',
			array(
				'label' => esc_html__( 'Period Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-period-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'plan_desc_typo',
				'label'    => esc_html__( 'Plan Description Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__plan-description',
			)
		);

		$this->add_control(
			'plan_desc_color',
			array(
				'label' => esc_html__( 'Plan Description Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-plan-desc-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'plan_surface_bg',
			array(
				'label'       => esc_html__( 'Plan Column Background', 'techoven-aew' ),
				'description' => esc_html__( 'Continuous grey strip behind feature values (not section headings).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '#eef0f3',
				'separator'   => 'before',
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-surface', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'plan_card_bg',
			array(
				'label'   => esc_html__( 'Plan Card Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-card-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'hl_heading',
			array(
				'label'     => esc_html__( 'Highlighted / Active Card', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'hl_bg',
			array(
				'label' => esc_html__( 'Active Card Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-hl-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'hl_border',
			array(
				'label'   => esc_html__( 'Active Card Border Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#2563eb',
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-hl-border', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'badge_heading',
			array(
				'label'     => esc_html__( 'Badge', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'badge_typo',
				'label'    => esc_html__( 'Badge Typography', 'techoven-aew' ),
				'selector' => '{{WRAPPER}} .toaew-pct__badge',
			)
		);

		$this->add_control(
			'badge_bg',
			array(
				'label' => esc_html__( 'Badge Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-badge-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'badge_color',
			array(
				'label' => esc_html__( 'Badge Text Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-badge-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_responsive_control(
			'badge_radius',
			array(
				'label'      => esc_html__( 'Badge Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-badge-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'badge_padding',
			array(
				'label'      => esc_html__( 'Badge Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-badge-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 6. ROWS
	 * ------------------------------------------------------------------- */

	/**
	 * Row style controls.
	 *
	 * @return void
	 */
	private function toaew_style_rows() {
		$this->start_controls_section(
			'section_style_rows',
			array(
				'label' => esc_html__( 'Rows', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'row_alt_bg',
			array(
				'label' => esc_html__( 'Alternating Row Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-row-alt-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'row_hover_bg',
			array(
				'label' => esc_html__( 'Row Hover Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-row-hover-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'      => 'group_typo',
				'label'     => esc_html__( 'Section Heading Typography', 'techoven-aew' ),
				'selector'  => '{{WRAPPER}} .toaew-pct__feature--section .toaew-pct__group, {{WRAPPER}} .toaew-pct__group',
				'separator' => 'before',
			)
		);

		$this->add_control(
			'group_color',
			array(
				'label' => esc_html__( 'Section Heading Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-group-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'group_bg',
			array(
				'label'       => esc_html__( 'Section Heading Row Background', 'techoven-aew' ),
				'description' => esc_html__( 'Should stay white so section rows break the grey columns (as in the reference).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'default'     => '#ffffff',
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-group-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'divider_width',
			array(
				'label'      => esc_html__( 'Divider Thickness', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'cell_padding',
			array(
				'label'      => esc_html__( 'Row / Cell Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-cell-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 7. ICONS
	 * ------------------------------------------------------------------- */

	/**
	 * Value icon style controls.
	 *
	 * @return void
	 */
	private function toaew_style_icons() {
		$this->start_controls_section(
			'section_style_icons',
			array(
				'label' => esc_html__( 'Icons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'check_heading',
			array(
				'label' => esc_html__( 'Included (Check) Icon', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_responsive_control(
			'check_size',
			array(
				'label'      => esc_html__( 'Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 48 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-check-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'check_color',
			array(
				'label' => esc_html__( 'Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-check-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'check_bg',
			array(
				'label'     => esc_html__( 'Circle Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'condition' => array( 'check_circle' => 'yes' ),
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-check-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'check_circle',
			array(
				'label'        => esc_html__( 'Circle Style', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_control(
			'cross_heading',
			array(
				'label'     => esc_html__( 'Excluded (Cross) Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_responsive_control(
			'cross_size',
			array(
				'label'      => esc_html__( 'Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 48 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-cross-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'cross_color',
			array(
				'label' => esc_html__( 'Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cross-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'cross_bg',
			array(
				'label'     => esc_html__( 'Circle Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'condition' => array( 'cross_circle' => 'yes' ),
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cross-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'cross_circle',
			array(
				'label'        => esc_html__( 'Circle Style', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => '',
			)
		);

		$this->add_responsive_control(
			'cell_align',
			array(
				'label'                => esc_html__( 'Alignment Within Cell', 'techoven-aew' ),
				'type'                 => \Elementor\Controls_Manager::CHOOSE,
				'separator'            => 'before',
				'options'              => array(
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
				'selectors_dictionary' => array(
					'left'   => '--toaew-pct-cell-align: left; --toaew-pct-cell-justify: flex-start;',
					'center' => '--toaew-pct-cell-align: center; --toaew-pct-cell-justify: center;',
					'right'  => '--toaew-pct-cell-align: right; --toaew-pct-cell-justify: flex-end;',
				),
				'selectors'            => array(
					'{{WRAPPER}} .toaew-pct' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 8. CTA BUTTONS
	 * ------------------------------------------------------------------- */

	/**
	 * CTA button style controls (same hover-transform pattern as the
	 * Button 01/02 widgets for cross-widget consistency).
	 *
	 * @return void
	 */
	private function toaew_style_cta() {
		$this->start_controls_section(
			'section_style_cta',
			array(
				'label' => esc_html__( 'CTA Buttons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'cta_typo',
				'selector' => '{{WRAPPER}} .toaew-pct__cta',
			)
		);

		$this->start_controls_tabs( 'tabs_cta' );

		$this->start_controls_tab(
			'tab_cta_normal',
			array( 'label' => esc_html__( 'Normal', 'techoven-aew' ) )
		);
		$this->add_control(
			'cta_color',
			array(
				'label' => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cta-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);
		$this->add_control(
			'cta_bg',
			array(
				'label' => esc_html__( 'Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cta-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);
		$this->add_control(
			'cta_border_color',
			array(
				'label' => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cta-border', '{{WRAPPER}} .toaew-pct' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			'tab_cta_hover',
			array( 'label' => esc_html__( 'Hover', 'techoven-aew' ) )
		);
		$this->add_control(
			'cta_color_hover',
			array(
				'label' => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cta-color-hover', '{{WRAPPER}} .toaew-pct' ),
			)
		);
		$this->add_control(
			'cta_bg_hover',
			array(
				'label' => esc_html__( 'Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cta-bg-hover', '{{WRAPPER}} .toaew-pct' ),
			)
		);
		$this->add_control(
			'cta_border_color_hover',
			array(
				'label' => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-cta-border-hover', '{{WRAPPER}} .toaew-pct' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_control(
			'cta_border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'separator'  => 'before',
			)
		);

		$this->add_responsive_control(
			'cta_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-cta-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'cta_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-cta-pad: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'cta_hover_heading',
			array(
				'label'     => esc_html__( 'Hover Transform', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'cta_hover_y',
			array(
				'label'      => esc_html__( 'Translate Y', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => -20, 'max' => 20 ) ),
			)
		);

		$this->add_control(
			'cta_hover_scale',
			array(
				'label' => esc_html__( 'Scale', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::SLIDER,
				'range' => array( 'px' => array( 'min' => 0.8, 'max' => 1.3, 'step' => 0.01 ) ),
			)
		);

		$this->add_control(
			'cta_duration',
			array(
				'label'      => esc_html__( 'Transition Duration (ms)', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'ms' ),
				'range'      => array( 'ms' => array( 'min' => 0, 'max' => 1500, 'step' => 50 ) ),
			)
		);

		$this->add_control(
			'cta_easing',
			array(
				'label'   => esc_html__( 'Easing', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'ease',
				'options' => array(
					'ease'                           => esc_html__( 'Ease', 'techoven-aew' ),
					'ease-in-out'                    => esc_html__( 'Ease In Out', 'techoven-aew' ),
					'linear'                         => esc_html__( 'Linear', 'techoven-aew' ),
					'cubic-bezier(0.23, 1, 0.32, 1)' => esc_html__( 'Smooth', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 8b. SHOW MORE BUTTON
	 * ------------------------------------------------------------------- */

	/**
	 * "View all features" toggle button style controls.
	 *
	 * @return void
	 */
	private function toaew_style_more_button() {
		$this->start_controls_section(
			'section_style_more',
			array(
				'label'     => esc_html__( 'Show More Button', 'techoven-aew' ),
				'tab'       => \Elementor\Controls_Manager::TAB_STYLE,
				'condition' => array( 'enable_collapse' => 'yes' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'more_typo',
				'selector' => '{{WRAPPER}} .toaew-pct__more-btn',
			)
		);

		$this->add_control(
			'more_color',
			array(
				'label' => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-more-color', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'more_bg',
			array(
				'label' => esc_html__( 'Background', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-more-bg', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'more_border',
			array(
				'label' => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors'   => toaew_color_var_selectors( '--toaew-pct-more-border', '{{WRAPPER}} .toaew-pct' ),
			)
		);

		$this->add_control(
			'more_hover_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Hover keeps the same colors as normal (no hover color change).', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_responsive_control(
			'more_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-pct' => '--toaew-pct-more-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * STYLE: 9. RESPONSIVE / LAYOUT
	 * ------------------------------------------------------------------- */

	/**
	 * Responsive layout behavior controls.
	 *
	 * @return void
	 */
	private function toaew_style_responsive() {
		$this->start_controls_section(
			'section_style_responsive',
			array(
				'label' => esc_html__( 'Responsive Layout', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'tablet_behavior',
			array(
				'label'       => esc_html__( 'Tablet Behavior', 'techoven-aew' ),
				'description' => esc_html__( 'Applied at 1024px and 768px breakpoints.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'reduce',
				'options'     => array(
					'scroll' => esc_html__( 'Horizontal Scroll', 'techoven-aew' ),
					'reduce' => esc_html__( 'Reduced Spacing', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'mobile_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'On phones the table automatically stacks into one column per plan, with each value showing its plan name inline.', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'sticky_header',
			array(
				'label'       => esc_html__( 'Sticky Header Row', 'techoven-aew' ),
				'description' => esc_html__( 'Keeps the plan cards pinned to the top while scrolling feature rows.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SWITCHER,
				'label_on'    => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'   => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'     => '',
			)
		);

		$this->end_controls_section();
	}

	/* ---------------------------------------------------------------------
	 * RENDER HELPERS
	 * ------------------------------------------------------------------- */

	/**
	 * Render an Icons Manager icon to a string.
	 *
	 * @param array $icon Icon setting value.
	 * @return string Icon markup (already escaped by Icons_Manager) or ''.
	 */
	private function toaew_icon_html( $icon ) {
		if ( empty( $icon['value'] ) ) {
			return '';
		}

		ob_start();
		\Elementor\Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) );

		return ob_get_clean();
	}

	/**
	 * Format a slider control value into a CSS length/number string.
	 *
	 * @param mixed  $value        Slider control value.
	 * @param string $default_unit Unit to use when none is set.
	 * @return string
	 */
	private function toaew_slider( $value, $default_unit = 'px' ) {
		if ( ! is_array( $value ) || ! isset( $value['size'] ) || '' === $value['size'] ) {
			return '';
		}

		$unit = ( isset( $value['unit'] ) && '' !== $value['unit'] ) ? $value['unit'] : $default_unit;

		return $value['size'] . $unit;
	}

	/**
	 * Format a raw numeric slider value (unitless, e.g. scale).
	 *
	 * @param mixed $value Slider control value.
	 * @return string
	 */
	private function toaew_number( $value ) {
		if ( ! is_array( $value ) || ! isset( $value['size'] ) || '' === $value['size'] ) {
			return '';
		}

		return (string) $value['size'];
	}

	/**
	 * Build the inline CSS-variable style string for non-responsive
	 * editable values (responsive values are emitted by Elementor's
	 * selectors mechanism into breakpoint media queries).
	 *
	 * @param array $s Settings for display.
	 * @return string
	 */
	private function toaew_build_vars( $s ) {
		$vars = array();

		$add = static function ( $name, $val ) use ( &$vars ) {
			$val = toaew_css_value( $val );
			if ( '' !== $val ) {
				$vars[] = $name . ':' . $val;
			}
		};

		// Wrapper.
		$add( '--toaew-pct-wrap-overflow', toaew_css_choice( $s['wrapper_overflow'], array( 'visible', 'hidden', 'auto' ), 'visible' ) );

		// Table.
		$add( '--toaew-pct-divider-style', toaew_css_choice( $s['divider_style'], array( 'none', 'solid', 'dashed', 'dotted', 'double' ), 'solid' ) );
		$add( '--toaew-pct-divider-w', $this->toaew_slider( $s['divider_width'] ) );

		// Badge radius / padding are responsive and emitted via selectors.

		// CTA.
		$add( '--toaew-pct-cta-border-w', $this->toaew_slider( $s['cta_border_width'] ) );
		$add( '--toaew-pct-cta-hover-y', $this->toaew_slider( $s['cta_hover_y'] ) );
		$add( '--toaew-pct-cta-hover-scale', $this->toaew_number( $s['cta_hover_scale'] ) );
		$add( '--toaew-pct-cta-duration', $this->toaew_slider( $s['cta_duration'], 'ms' ) );
		$add( '--toaew-pct-cta-easing', toaew_css_easing( $s['cta_easing'], 'ease' ) );

		return implode( ';', $vars );
	}

	/**
	 * Render one plan-value cell's inner content.
	 *
	 * @param array $feature  Feature repeater item.
	 * @param int   $index    1-based plan column index.
	 * @param array $settings Widget settings (for default icons).
	 * @return void
	 */
	private function toaew_render_value_cell( $feature, $index, $settings ) {
		$type = isset( $feature[ "plan_{$index}_value" ] ) ? $feature[ "plan_{$index}_value" ] : 'included';

		switch ( $type ) {
			case 'excluded':
				$icon = $this->toaew_icon_html( $settings['icon_cross'] );
				?>
				<span class="toaew-pct__value toaew-pct__value--excluded">
					<?php if ( '' !== $icon ) : ?>
						<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager. ?>
					<?php else : ?>
						<svg class="toaew-pct__dash-fallback" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/></svg>
					<?php endif; ?>
					<span class="toaew-pct__sr"><?php esc_html_e( 'Not included', 'techoven-aew' ); ?></span>
				</span>
				<?php
				break;

			case 'text':
				$text = isset( $feature[ "plan_{$index}_text" ] ) ? $feature[ "plan_{$index}_text" ] : '';
				?>
				<span class="toaew-pct__value toaew-pct__value--text"><?php echo esc_html( $text ); ?></span>
				<?php
				break;

			case 'icon':
				$icon = isset( $feature[ "plan_{$index}_icon" ] ) ? $this->toaew_icon_html( $feature[ "plan_{$index}_icon" ] ) : '';
				?>
				<span class="toaew-pct__value toaew-pct__value--icon">
					<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager. ?>
				</span>
				<?php
				break;

			case 'included':
			default:
				$icon = $this->toaew_icon_html( $settings['icon_check'] );
				?>
				<span class="toaew-pct__value toaew-pct__value--included">
					<?php if ( '' !== $icon ) : ?>
						<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager. ?>
					<?php else : ?>
						<svg class="toaew-pct__check-fallback" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
					<?php endif; ?>
					<span class="toaew-pct__sr"><?php esc_html_e( 'Included', 'techoven-aew' ); ?></span>
				</span>
				<?php
				break;
		}
	}

	/**
	 * Render a plan's CTA button.
	 *
	 * @param array  $plan Plan repeater item.
	 * @param string $key  Unique render-attribute key for this button.
	 * @return void
	 */
	private function toaew_render_cta( $plan, $key ) {
		if ( empty( $plan['plan_cta_text'] ) ) {
			return;
		}

		$this->add_render_attribute( $key, 'class', 'toaew-pct__cta' );

		if ( ! empty( $plan['plan_cta_link']['url'] ) ) {
			$this->add_link_attributes( $key, $plan['plan_cta_link'] );
		} else {
			// No URL yet: keep the styling but don't render a "#" link that
			// scrolls visitors back to the top of the page.
			$this->add_render_attribute( $key, 'aria-disabled', 'true' );
		}

		$icon = ! empty( $plan['plan_cta_icon'] ) ? $this->toaew_icon_html( $plan['plan_cta_icon'] ) : '';
		?>
		<a <?php echo $this->get_render_attribute_string( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes. ?>>
			<span class="toaew-pct__cta-text"><?php echo esc_html( $plan['plan_cta_text'] ); ?></span>
			<?php if ( '' !== $icon ) : ?>
				<span class="toaew-pct__cta-icon"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by Icons_Manager. ?></span>
			<?php endif; ?>
		</a>
		<?php
	}

	/**
	 * Render a feature name with optional keyboard-accessible tooltip.
	 *
	 * @param array  $feature Feature repeater item.
	 * @param string $tip_id  Unique id for the tooltip bubble.
	 * @return void
	 */
	private function toaew_render_feature_label( $feature, $tip_id ) {
		?>
		<span class="toaew-pct__feature-name"><?php echo esc_html( $feature['feature_name'] ); ?></span>
		<?php if ( ! empty( $feature['feature_tooltip'] ) ) : ?>
			<span class="toaew-pct__tip">
				<button
					type="button"
					class="toaew-pct__tip-btn"
					aria-expanded="false"
					aria-controls="<?php echo esc_attr( $tip_id ); ?>"
					aria-label="<?php echo esc_attr( sprintf( /* translators: %s: feature name. */ __( 'More information about %s', 'techoven-aew' ), $feature['feature_name'] ) ); ?>"
				><span aria-hidden="true">i</span></button>
				<span class="toaew-pct__tip-bubble" role="tooltip" id="<?php echo esc_attr( $tip_id ); ?>">
					<?php echo esc_html( $feature['feature_tooltip'] ); ?>
				</span>
			</span>
		<?php endif; ?>
		<?php
	}

	/* ---------------------------------------------------------------------
	 * RENDER
	 * ------------------------------------------------------------------- */

	/**
	 * Render the sticky plan-header row of cards (desktop).
	 *
	 * @param array $plans    Plans to render.
	 * @param array $settings Widget settings.
	 * @return void
	 */
	private function toaew_render_plan_head( $plans, $settings ) {
		$switchable   = ( isset( $settings['enable_plan_switch'] ) && 'yes' === $settings['enable_plan_switch'] );
		$default_plan = max( 1, min( count( $plans ), (int) ( ! empty( $settings['default_active_plan'] ) ? $settings['default_active_plan'] : 1 ) ) );
		$head_role    = $switchable ? 'tablist' : 'row';
		?>
		<div class="toaew-pct__plans-head" role="<?php echo esc_attr( $head_role ); ?>">
			<div class="toaew-pct__head-spacer" aria-hidden="true"></div>
			<?php foreach ( $plans as $i => $plan ) : ?>
				<?php
				$plan_num    = $i + 1;
				$highlighted = ( isset( $plan['plan_highlighted'] ) && 'yes' === $plan['plan_highlighted'] );
				$is_active   = ( $switchable && $plan_num === $default_plan ) || ( ! $switchable && $highlighted );
				$card_class  = 'toaew-pct__plan-card';
				if ( $highlighted ) {
					$card_class .= ' toaew-pct__plan-card--highlighted';
				}
				if ( $is_active ) {
					$card_class .= ' is-active';
				}
				if ( $switchable ) {
					$card_class .= ' toaew-pct__plan-card--switchable';
				}
				?>
				<div
					class="<?php echo esc_attr( $card_class ); ?>"
					role="<?php echo $switchable ? 'tab' : 'columnheader'; ?>"
					data-plan="<?php echo esc_attr( (string) $plan_num ); ?>"
					<?php if ( $switchable ) : ?>
						tabindex="<?php echo $is_active ? '0' : '-1'; ?>"
						aria-selected="<?php echo $is_active ? 'true' : 'false'; ?>"
						aria-controls="toaew-pct-panel-<?php echo esc_attr( $this->get_id() ); ?>"
					<?php endif; ?>
				>
					<div class="toaew-pct__plan-top">
						<?php if ( ! empty( $plan['plan_badge'] ) ) : ?>
							<span class="toaew-pct__badge"><?php echo esc_html( $plan['plan_badge'] ); ?></span>
						<?php endif; ?>

						<span class="toaew-pct__plan-name"><?php echo esc_html( $plan['plan_name'] ); ?></span>

						<?php if ( ! empty( $plan['plan_subtitle'] ) ) : ?>
							<span class="toaew-pct__plan-subtitle"><?php echo esc_html( $plan['plan_subtitle'] ); ?></span>
						<?php endif; ?>

						<?php
						$billing_group = ! empty( $settings['billing_group'] ) ? toaew_toggle_group( $settings['billing_group'] ) : '';
						$has_alt       = '' !== $billing_group && '' !== trim( (string) ( $plan['plan_price_alt'] ?? '' ) );
						$price_sets    = array(
							array( $plan['plan_price'], $plan['plan_period'] ?? '', $has_alt ? 'toaew-' . $billing_group . '-monthly' : '' ),
						);
						if ( $has_alt ) {
							$price_sets[] = array( $plan['plan_price_alt'], $plan['plan_period_alt'] ?? '', 'toaew-' . $billing_group . '-yearly' );
						}
						?>
						<?php foreach ( $price_sets as $price_set ) : ?>
							<?php if ( '' !== (string) $price_set[0] ) : ?>
								<span class="toaew-pct__price <?php echo esc_attr( $price_set[2] ); ?>">
									<?php if ( ! empty( $plan['plan_currency'] ) ) : ?>
										<span class="toaew-pct__currency"><?php echo esc_html( $plan['plan_currency'] ); ?></span>
									<?php endif; ?>
									<span class="toaew-pct__amount"><?php echo esc_html( $price_set[0] ); ?></span>
									<?php if ( '' !== (string) $price_set[1] ) : ?>
										<span class="toaew-pct__period"><?php echo esc_html( $price_set[1] ); ?></span>
									<?php endif; ?>
								</span>
							<?php endif; ?>
						<?php endforeach; ?>

						<?php if ( ! empty( $plan['plan_description'] ) ) : ?>
							<span class="toaew-pct__plan-description"><?php echo wp_kses_post( $plan['plan_description'] ); ?></span>
						<?php endif; ?>
					</div>

					<?php if ( 'yes' === $settings['show_header_cta'] ) : ?>
						<div class="toaew-pct__plan-cta">
							<?php $this->toaew_render_cta( $plan, 'cta-head-' . $i ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Whether a repeater item is a section-heading row.
	 *
	 * @param array $feature Feature repeater item.
	 * @return bool
	 */
	private function toaew_is_section_row( $feature ) {
		return ( isset( $feature['row_type'] ) && 'section' === $feature['row_type'] );
	}

	/**
	 * Render a section heading row (e.g. "General", "Financial data").
	 *
	 * @param string $title    Section heading text.
	 * @param array  $plans    Plans.
	 * @param bool   $is_extra Whether hidden by collapse.
	 * @param array  $feature  Repeater item (for repeater class).
	 * @return void
	 */
	private function toaew_render_section_row( $title, $plans, $is_extra, $feature ) {
		$row_class = 'toaew-pct__section-title';
		if ( ! empty( $feature['_id'] ) ) {
			$row_class .= ' elementor-repeater-item-' . $feature['_id'];
		}
		if ( $is_extra ) {
			$row_class .= ' toaew-pct__row--extra';
		}
		?>
		<div class="<?php echo esc_attr( $row_class ); ?>" role="row"<?php echo $is_extra ? ' aria-hidden="true"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static attribute. ?>>
			<div class="toaew-pct__feature toaew-pct__feature--section" role="rowheader">
				<span class="toaew-pct__group"><?php echo esc_html( $title ); ?></span>
			</div>
			<?php foreach ( $plans as $i => $plan ) : ?>
				<div
					class="toaew-pct__cell toaew-pct__cell--section-spacer"
					data-plan="<?php echo esc_attr( (string) ( $i + 1 ) ); ?>"
					aria-hidden="true"
				></div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Render a single feature row (grid: feature name + one value cell per
	 * plan). Each value cell carries an inline plan label shown only on the
	 * stacked mobile layout.
	 *
	 * @param array $feature  Feature repeater item.
	 * @param array $plans    Plans.
	 * @param array $settings Widget settings.
	 * @param bool  $is_extra Whether the row is collapsed (View all).
	 * @param string $tip_id  Unique tooltip id.
	 * @return void
	 */
	private function toaew_render_feature_row( $feature, $plans, $settings, $is_extra, $tip_id ) {
		$row_class = 'toaew-pct__row' . ( ! empty( $feature['_id'] ) ? ' elementor-repeater-item-' . $feature['_id'] : '' );
		if ( $is_extra ) {
			$row_class .= ' toaew-pct__row--extra';
		}
		$default_plan = max( 1, min( count( $plans ), (int) $settings['default_active_plan'] ) );
		?>
		<div class="<?php echo esc_attr( $row_class ); ?>" role="row"<?php echo $is_extra ? ' aria-hidden="true"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static attribute. ?>>
			<div class="toaew-pct__feature" role="rowheader">
				<?php $this->toaew_render_feature_label( $feature, $tip_id ); ?>
			</div>
			<?php foreach ( $plans as $i => $plan ) : ?>
				<?php
				$plan_num    = $i + 1;
				$highlighted = ( isset( $plan['plan_highlighted'] ) && 'yes' === $plan['plan_highlighted'] );
				$is_active   = ( $plan_num === $default_plan );
				$cell_class  = 'toaew-pct__cell';
				if ( $highlighted ) {
					$cell_class .= ' toaew-pct__col--highlighted';
				}
				if ( $is_active ) {
					$cell_class .= ' is-active-col';
				}
				?>
				<div class="<?php echo esc_attr( $cell_class ); ?>" role="cell" data-plan="<?php echo esc_attr( (string) $plan_num ); ?>">
					<span class="toaew-pct__cell-label" aria-hidden="true"><?php echo esc_html( $plan['plan_name'] ); ?></span>
					<?php $this->toaew_render_value_cell( $feature, $plan_num, $settings ); ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Frontend render: Preline-style responsive CSS-grid comparison table
	 * with plan header cards, grouped sections, an optional "View all
	 * features" collapse, and a stacked single-column layout on mobile.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );

		$plan_count = (int) $settings['plan_count'];
		$plan_count = max( 2, min( self::TOAEW_MAX_PLANS, $plan_count ) );

		$plans = is_array( $settings['plans'] ) ? array_slice( $settings['plans'], 0, $plan_count ) : array();
		if ( empty( $plans ) ) {
			return;
		}
		$plan_count = count( $plans );

		$features = is_array( $settings['features'] ) ? $settings['features'] : array();

		$feature_row_total = 0;
		foreach ( $features as $feature_item ) {
			if ( ! $this->toaew_is_section_row( $feature_item ) ) {
				$feature_row_total++;
			}
		}

		$header_align = ! empty( $settings['header_align'] ) ? $settings['header_align'] : 'center';
		if ( ! in_array( $header_align, array( 'left', 'center', 'right' ), true ) ) {
			$header_align = 'center';
		}

		$tablet_behavior = ( 'reduce' === $settings['tablet_behavior'] ) ? 'reduce' : 'scroll';

		// "View all features" progressive disclosure.
		$collapse_enabled  = ( 'yes' === $settings['enable_collapse'] );
		$collapse_rows     = max( 1, (int) $settings['collapse_rows'] );
		$has_extra_rows    = ( $collapse_enabled && $feature_row_total > $collapse_rows );

		$widget_id = $this->get_id();

		// Wrapper classes + inline vars.
		$this->add_render_attribute( 'pct', 'class', 'toaew-pct' );
		$this->add_render_attribute( 'pct', 'class', 'toaew-pct--plans-' . $plan_count );
		$this->add_render_attribute( 'pct', 'class', 'toaew-pct--tablet-' . $tablet_behavior );

		if ( 'yes' === $settings['sticky_header'] ) {
			$this->add_render_attribute( 'pct', 'class', 'toaew-pct--sticky-head' );
		}
		if ( 'yes' === $settings['check_circle'] ) {
			$this->add_render_attribute( 'pct', 'class', 'toaew-pct--check-circle' );
		}
		if ( 'yes' === $settings['cross_circle'] ) {
			$this->add_render_attribute( 'pct', 'class', 'toaew-pct--cross-circle' );
		}
		if ( $has_extra_rows ) {
			$this->add_render_attribute( 'pct', 'class', 'toaew-pct--collapsible' );
			if ( 'yes' === $settings['collapse_fade'] ) {
				$this->add_render_attribute( 'pct', 'class', 'toaew-pct--collapse-fade' );
			}
		}

		if ( isset( $settings['enable_plan_switch'] ) && 'yes' === $settings['enable_plan_switch'] ) {
			$switch_mode  = ! empty( $settings['plan_switch_mode'] ) ? $settings['plan_switch_mode'] : 'highlight';
			$default_plan = max( 1, min( $plan_count, (int) ( ! empty( $settings['default_active_plan'] ) ? $settings['default_active_plan'] : 1 ) ) );
			if ( ! in_array( $switch_mode, array( 'highlight', 'focus', 'filter' ), true ) ) {
				$switch_mode = 'highlight';
			}
			$this->add_render_attribute( 'pct', 'class', 'toaew-pct--switchable' );
			$this->add_render_attribute( 'pct', 'class', 'toaew-pct--switch-' . $switch_mode );
			$this->add_render_attribute( 'pct', 'data-active-plan', (string) $default_plan );
			$this->add_render_attribute( 'pct', 'id', 'toaew-pct-panel-' . $widget_id );
		}

		$style = $this->toaew_build_vars( $settings );
		if ( '' !== $style ) {
			$this->add_render_attribute( 'pct', 'style', $style );
		}
		?>
		<div <?php echo $this->get_render_attribute_string( 'pct' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes. ?>>

			<?php if ( 'yes' === $settings['show_header'] ) : ?>
				<div class="toaew-pct__header toaew-pct__header--<?php echo esc_attr( $header_align ); ?>">
					<?php if ( ! empty( $settings['header_eyebrow'] ) ) : ?>
						<p class="toaew-pct__eyebrow"><?php echo esc_html( $settings['header_eyebrow'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $settings['header_heading'] ) ) : ?>
						<?php $heading_tag = toaew_heading_tag( $settings['header_heading_tag'] ?? 'h2' ); ?>
						<<?php echo esc_attr( $heading_tag ); ?> class="toaew-pct__heading"><?php echo esc_html( $settings['header_heading'] ); ?></<?php echo esc_attr( $heading_tag ); ?>>
					<?php endif; ?>
					<?php if ( ! empty( $settings['header_description'] ) ) : ?>
						<div class="toaew-pct__description"><?php echo wp_kses_post( $settings['header_description'] ); ?></div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="toaew-pct__scroll">
				<div class="toaew-pct__table" role="table">

					<?php $this->toaew_render_plan_head( $plans, $settings ); ?>

					<div class="toaew-pct__body">
						<?php
						$feature_counter = 0;
						foreach ( $features as $f_index => $feature ) :
							if ( $this->toaew_is_section_row( $feature ) ) {
								$section_title = ! empty( $feature['section_title'] ) ? $feature['section_title'] : '';
								if ( '' === $section_title ) {
									continue;
								}
								$is_extra = ( $has_extra_rows && $feature_counter >= $collapse_rows );
								$this->toaew_render_section_row( $section_title, $plans, $is_extra, $feature );
								continue;
							}

							// Legacy: inline group label on a feature row.
							if ( ! empty( $feature['feature_group'] ) ) {
								$is_extra = ( $has_extra_rows && $feature_counter >= $collapse_rows );
								$this->toaew_render_section_row( $feature['feature_group'], $plans, $is_extra, $feature );
							}

							$is_extra = ( $has_extra_rows && $feature_counter >= $collapse_rows );

							$this->toaew_render_feature_row(
								$feature,
								$plans,
								$settings,
								$is_extra,
								'toaew-tip-' . $widget_id . '-' . $f_index
							);

							$feature_counter++;
						endforeach;
						?>

						<?php if ( 'yes' === $settings['show_footer_cta'] ) : ?>
							<div class="toaew-pct__row toaew-pct__footer-row" role="row">
								<div class="toaew-pct__feature" role="rowheader">
									<span class="toaew-pct__sr"><?php esc_html_e( 'Choose a plan', 'techoven-aew' ); ?></span>
								</div>
								<?php
								$default_plan = max( 1, min( $plan_count, (int) $settings['default_active_plan'] ) );
								foreach ( $plans as $i => $plan ) :
									$plan_num   = $i + 1;
									$cell_class = 'toaew-pct__cell toaew-pct__footer-cell';
									if ( $plan_num === $default_plan ) {
										$cell_class .= ' is-active-col';
									}
									?>
									<div class="<?php echo esc_attr( $cell_class ); ?>" role="cell" data-plan="<?php echo esc_attr( (string) $plan_num ); ?>">
										<?php $this->toaew_render_cta( $plan, 'cta-foot-' . $i ); ?>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<?php if ( $has_extra_rows ) : ?>
				<div class="toaew-pct__more">
					<button
						type="button"
						class="toaew-pct__more-btn"
						aria-expanded="false"
						aria-label="<?php echo esc_attr( $settings['show_more_text'] ); ?>"
						data-close-label="<?php echo esc_attr( $settings['collapse_close_label'] ); ?>"
						data-open-label="<?php echo esc_attr( $settings['show_more_text'] ); ?>"
					>
						<span class="toaew-pct__more-open">
							<span class="toaew-pct__more-label"><?php echo esc_html( $settings['show_more_text'] ); ?></span>
						</span>
						<span class="toaew-pct__more-close" aria-hidden="true">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
						</span>
					</button>
				</div>
			<?php endif; ?>

		</div>
		<?php
	}
}
