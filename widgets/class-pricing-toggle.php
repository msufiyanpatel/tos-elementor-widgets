<?php
/**
 * Widget: TOS Pricing Toggle
 *
 * Monthly / Yearly (or any two-option) switch that flips content anywhere
 * on the page. Elements with the CSS classes
 *   toaew-{group}-monthly / toaew-{group}-yearly
 * (Advanced → CSS Classes on any Elementor or Elementor Pro widget) are
 * shown for their state only. The TOS Pricing Comparison Table can also
 * show per-plan alternative prices for the same group.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pricing Toggle widget.
 */
class TOAEW_Widget_Pricing_Toggle extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'pricing-toggle';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'accent' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-pricing-toggle';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Pricing Toggle', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-dual-button';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'pricing', 'toggle', 'switch', 'monthly', 'yearly', 'annual', 'billing', 'techoven', 'tos' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_toggle',
			array(
				'label' => esc_html__( 'Toggle', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'group',
			array(
				'label'       => esc_html__( 'Group Name', 'techoven-aew' ),
				'description' => esc_html__( 'Letters, numbers and dashes. Use different names for independent toggles on one page.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => 'billing',
			)
		);

		$this->add_control(
			'usage_note',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Add the CSS class toaew-billing-monthly or toaew-billing-yearly (Advanced → CSS Classes) to any widget or container to show it only for that option. Replace "billing" with your group name. TOS Pricing Comparison Table: set its "Billing Toggle Group" and fill each plan\'s yearly price. Anywhere else (e.g. an Elementor Pro Price Table via the Shortcode dynamic tag): [toaew_switch monthly="$9" yearly="$90"].', 'techoven-aew' ),
				'content_classes' => 'elementor-descriptor',
			)
		);

		$this->add_control(
			'label_monthly',
			array(
				'label'   => esc_html__( 'First Option Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Monthly', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'label_yearly',
			array(
				'label'   => esc_html__( 'Second Option Label', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Yearly', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'badge',
			array(
				'label'   => esc_html__( 'Badge (second option)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Save 20%', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'default_state',
			array(
				'label'   => esc_html__( 'Selected By Default', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'monthly',
				'options' => array(
					'monthly' => esc_html__( 'First option', 'techoven-aew' ),
					'yearly'  => esc_html__( 'Second option', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'style',
			array(
				'label'   => esc_html__( 'Style', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'switch',
				'options' => array(
					'switch'    => esc_html__( 'Switch with labels', 'techoven-aew' ),
					'segmented' => esc_html__( 'Segmented buttons', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'default'   => 'center',
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-ptog' => 'justify-content: {{VALUE}};',
				),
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

		$this->toaew_color( 'accent', esc_html__( 'Active Color', 'techoven-aew' ), '--toaew-ptog-accent', '{{WRAPPER}} .toaew-ptog', '#4f46e5' );
		$this->toaew_color( 'track', esc_html__( 'Track / Background', 'techoven-aew' ), '--toaew-ptog-track', '{{WRAPPER}} .toaew-ptog', '#e5e7eb' );
		$this->toaew_color( 'label_color', esc_html__( 'Label Color', 'techoven-aew' ), '--toaew-ptog-label', '{{WRAPPER}} .toaew-ptog', '#6b7280' );
		$this->toaew_color( 'label_active', esc_html__( 'Active Label Color', 'techoven-aew' ), '--toaew-ptog-label-active', '{{WRAPPER}} .toaew-ptog', '#111827' );
		$this->toaew_color( 'badge_bg', esc_html__( 'Badge Background', 'techoven-aew' ), '--toaew-ptog-badge-bg', '{{WRAPPER}} .toaew-ptog', '#dcfce7' );
		$this->toaew_color( 'badge_color', esc_html__( 'Badge Text', 'techoven-aew' ), '--toaew-ptog-badge-color', '{{WRAPPER}} .toaew-ptog', '#15803d' );

		$this->add_control(
			'switch_size',
			array(
				'label'      => esc_html__( 'Switch Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 16, 'max' => 48 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 28 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ptog' => '--toaew-ptog-size: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->toaew_typography( 'label_typography', esc_html__( 'Label Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-ptog__label, {{WRAPPER}} .toaew-ptog__seg' );
		$this->toaew_typography( 'badge_typography', esc_html__( 'Badge Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-ptog__badge' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'switch' => array( 'type' => 'box', 'label' => esc_html__( 'Switch Track', 'techoven-aew' ), 'selector' => '.toaew-ptog__switch, .toaew-ptog__segments', 'active' => '.toaew-ptog__switch[aria-checked="true"]' ),
				'thumb' => array( 'type' => 'box', 'label' => esc_html__( 'Switch Thumb', 'techoven-aew' ), 'selector' => '.toaew-ptog__thumb' ),
				'label' => array( 'type' => 'text', 'label' => esc_html__( 'Labels', 'techoven-aew' ), 'selector' => '.toaew-ptog__label, .toaew-ptog__seg', 'typo' => false, 'active' => '.toaew-ptog__seg[aria-checked="true"]' ),
				'badge' => array( 'type' => 'text', 'label' => esc_html__( 'Badge', 'techoven-aew' ), 'selector' => '.toaew-ptog__badge', 'typo' => false, 'box' => true ),
			)
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$group    = toaew_toggle_group( $settings['group'] ?? 'billing' );
		$state    = toaew_css_choice( $settings['default_state'] ?? 'monthly', array( 'monthly', 'yearly' ), 'monthly' );
		$style    = toaew_css_choice( $settings['style'] ?? 'switch', array( 'switch', 'segmented' ), 'switch' );
		$other    = 'monthly' === $state ? 'yearly' : 'monthly';
		$attr     = 'data-toaew-' . $group;
		$label_a  = $settings['label_monthly'] ?? '';
		$label_b  = $settings['label_yearly'] ?? '';
		$badge    = $settings['badge'] ?? '';

		// Visibility rules for this group. Until a toggle changes it, the
		// default state applies (no attribute on <html> yet).
		$css = sprintf(
			'html:not([%1$s="%3$s"]) .toaew-%2$s-%3$s,html[%1$s="%3$s"] .toaew-%2$s-%4$s{display:none!important}',
			$attr,
			$group,
			$other,
			$state
		);
		?>
		<style><?php echo $css; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built only from a [a-z0-9-] group key and whitelisted states; esc_html() would break the CSS quotes. ?></style>
		<div class="toaew-ptog toaew-ptog--<?php echo esc_attr( $style ); ?>" data-group="<?php echo esc_attr( $group ); ?>" data-default="<?php echo esc_attr( $state ); ?>" data-state="<?php echo esc_attr( $state ); ?>">
			<?php if ( 'segmented' === $style ) : ?>
				<div class="toaew-ptog__segments" role="radiogroup">
					<button type="button" class="toaew-ptog__seg" role="radio" data-value="monthly" aria-checked="<?php echo 'monthly' === $state ? 'true' : 'false'; ?>" tabindex="<?php echo 'monthly' === $state ? '0' : '-1'; ?>"><?php echo esc_html( $label_a ); ?></button>
					<button type="button" class="toaew-ptog__seg" role="radio" data-value="yearly" aria-checked="<?php echo 'yearly' === $state ? 'true' : 'false'; ?>" tabindex="<?php echo 'yearly' === $state ? '0' : '-1'; ?>">
						<?php echo esc_html( $label_b ); ?>
						<?php if ( '' !== $badge ) : ?>
							<span class="toaew-ptog__badge"><?php echo esc_html( $badge ); ?></span>
						<?php endif; ?>
					</button>
				</div>
			<?php else : ?>
				<span class="toaew-ptog__label" data-value="monthly"><?php echo esc_html( $label_a ); ?></span>
				<button type="button" class="toaew-ptog__switch" role="switch" aria-checked="<?php echo 'yearly' === $state ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( $label_b ); ?>">
					<span class="toaew-ptog__thumb" aria-hidden="true"></span>
				</button>
				<span class="toaew-ptog__label" data-value="yearly">
					<?php echo esc_html( $label_b ); ?>
					<?php if ( '' !== $badge ) : ?>
						<span class="toaew-ptog__badge"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
				</span>
			<?php endif; ?>
		</div>
		<?php
	}
}
