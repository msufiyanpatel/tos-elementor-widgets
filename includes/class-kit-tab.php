<?php
/**
 * Site Settings → TOS Effects (custom cursor + site grain).
 *
 * Loaded only from the elementor/kit/register_tabs hook, when Elementor's
 * Tab_Base exists.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kit tab.
 */
class TOAEW_Kit_Tab extends \Elementor\Core\Kits\Documents\Tabs\Tab_Base {

	/**
	 * Tab ID.
	 *
	 * @return string
	 */
	public function get_id() {
		return 'toaew-effects';
	}

	/**
	 * Tab title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Effects', 'techoven-aew' );
	}

	/**
	 * Panel group.
	 *
	 * @return string
	 */
	public function get_group() {
		return 'settings';
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-cursor-move';
	}

	/**
	 * Help URL.
	 *
	 * @return string
	 */
	public function get_help_url() {
		return '';
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_tab_controls() {
		$this->toaew_cursor_section();
		$this->toaew_grain_section();
	}

	/**
	 * Cursor.
	 *
	 * @return void
	 */
	private function toaew_cursor_section() {
		$this->start_controls_section(
			'toaew_section_cursor',
			array(
				'label' => esc_html__( 'Custom Cursor', 'techoven-aew' ),
				'tab'   => $this->get_id(),
			)
		);

		$this->add_control(
			'toaew_cursor_enable',
			array(
				'label'        => esc_html__( 'Custom Cursor', 'techoven-aew' ),
				'description'  => esc_html__( 'Desktop only: phones and tablets keep their normal behaviour. Save and reload the preview to see changes to the switch.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$on = array( 'toaew_cursor_enable' => 'yes' );

		$this->add_control(
			'toaew_cursor_preset',
			array(
				'label'     => esc_html__( 'Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'dot-ring',
				'options'   => array(
					'dot-ring'  => esc_html__( 'Dot + ring', 'techoven-aew' ),
					'dot'       => esc_html__( 'Dot only', 'techoven-aew' ),
					'ring'      => esc_html__( 'Ring only', 'techoven-aew' ),
					'blob'      => esc_html__( 'Blob (stretches with speed)', 'techoven-aew' ),
					'crosshair' => esc_html__( 'Crosshair', 'techoven-aew' ),
				),
				'condition' => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_dot_size',
			array(
				'label'      => esc_html__( 'Dot Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 2, 'max' => 24 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'condition'  => $on,
				'selectors'  => array( '{{WRAPPER}}' => '--toaew-cursor-dot: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'toaew_cursor_ring_size',
			array(
				'label'      => esc_html__( 'Ring Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 16, 'max' => 120 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 38 ),
				'condition'  => $on,
				'selectors'  => array( '{{WRAPPER}}' => '--toaew-cursor-ring: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'toaew_cursor_color',
			array(
				'label'     => esc_html__( 'Dot Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=accent' ),
				'condition' => $on,
				'selectors' => array( '{{WRAPPER}}' => '--toaew-cursor-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'toaew_cursor_ring_color',
			array(
				'label'     => esc_html__( 'Ring Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=text' ),
				'condition' => $on,
				'selectors' => array( '{{WRAPPER}}' => '--toaew-cursor-ring-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'toaew_cursor_hover_fill',
			array(
				'label'     => esc_html__( 'Hover Fill', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(0,0,0,0.08)',
				'condition' => $on,
				'selectors' => array( '{{WRAPPER}}' => '--toaew-cursor-fill: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'toaew_cursor_blend',
			array(
				'label'        => esc_html__( 'Invert Colors Under Cursor', 'techoven-aew' ),
				'description'  => esc_html__( 'Difference blend: shows white over dark areas and black over light ones. Pick white colors above when using it.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => $on,
				'selectors'    => array( '{{WRAPPER}}' => '--toaew-cursor-blend: difference;' ),
			)
		);

		$this->add_control(
			'toaew_cursor_smooth',
			array(
				'label'       => esc_html__( 'Ring Trail Smoothness', 'techoven-aew' ),
				'description' => esc_html__( '0 = follows instantly, 0.9 = long, floaty trail.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array( 'px' => array( 'min' => 0, 'max' => 0.95, 'step' => 0.01 ) ),
				'default'     => array( 'size' => 0.82 ),
				'condition'   => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_hover_scale',
			array(
				'label'     => esc_html__( 'Grow On Links & Buttons', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 1, 'max' => 4, 'step' => 0.1 ) ),
				'default'   => array( 'size' => 1.8 ),
				'condition' => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_hover_selector',
			array(
				'label'       => esc_html__( 'Grow On (CSS selectors)', 'techoven-aew' ),
				'description' => esc_html__( 'Leave empty for links, buttons and form controls.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'label_block' => true,
				'placeholder' => 'a, button, .my-card',
				'condition'   => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_click',
			array(
				'label'        => esc_html__( 'Press Feedback', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_hide_native',
			array(
				'label'        => esc_html__( 'Hide System Cursor', 'techoven-aew' ),
				'description'  => esc_html__( 'Text fields always keep the system cursor.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_magnetic',
			array(
				'label'        => esc_html__( 'Magnetic Elements', 'techoven-aew' ),
				'description'  => esc_html__( 'Elements set to Magnetic (Advanced → TOS Cursor & Magnetic) lean toward the mouse.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_reduced',
			array(
				'label'     => esc_html__( 'Visitors Who Prefer Reduced Motion', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'system',
				'options'   => array(
					'system' => esc_html__( 'Use the system cursor', 'techoven-aew' ),
					'keep'   => esc_html__( 'Keep custom cursor (no trail, no magnetic)', 'techoven-aew' ),
				),
				'condition' => $on,
			)
		);

		$this->add_control(
			'toaew_cursor_editor',
			array(
				'label'        => esc_html__( 'Show In Editor Preview', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => $on,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Grain.
	 *
	 * @return void
	 */
	private function toaew_grain_section() {
		$this->start_controls_section(
			'toaew_section_grain',
			array(
				'label' => esc_html__( 'Grain Overlay', 'techoven-aew' ),
				'tab'   => $this->get_id(),
			)
		);

		$this->add_control(
			'toaew_grain_enable',
			array(
				'label'        => esc_html__( 'Grain Over Whole Site', 'techoven-aew' ),
				'description'  => esc_html__( 'For grain on one section only, use the section\'s Style → TOS Grain.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => array( '{{WRAPPER}}' => '--toaew-grain-site-display: block;' ),
			)
		);

		$on = array( 'toaew_grain_enable' => 'yes' );
		TOAEW_Extensions::add_grain_look_controls( $this, 'toaew_grain', '{{WRAPPER}}', 'site', $on );

		$this->add_control(
			'toaew_grain_animate',
			array(
				'label'        => esc_html__( 'Animated (film flicker)', 'techoven-aew' ),
				'description'  => esc_html__( 'Off on phones and for reduced-motion visitors.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => $on,
			)
		);

		$this->add_control(
			'toaew_grain_z',
			array(
				'label'       => esc_html__( 'Stacking (z-index)', 'techoven-aew' ),
				'description' => esc_html__( 'Raise to cover sticky headers and popups too.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 9990,
				'condition'   => $on,
				'selectors'   => array( '{{WRAPPER}}' => '--toaew-grain-z: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'toaew_grain_mobile_off',
			array(
				'label'        => esc_html__( 'Hide On Mobile', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => $on,
			)
		);

		$this->end_controls_section();
	}
}
