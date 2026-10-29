<?php
/**
 * Widget: TOS Physics Playground
 *
 * Pills, circles, logos, stickers or icons that drop in with real gravity
 * (Matter.js, MIT, bundled) when the area comes into view; visitors grab and
 * throw them. The bodies are real HTML elements positioned by the simulation,
 * so text stays crisp, selectable and readable by screen readers. Without JS,
 * with reduced motion, or in "static" mode they show as a wrapped tag cloud.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Physics Playground widget.
 */
class TOAEW_Widget_Physics_Playground extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'physics-playground';

	/**
	 * Register assets: bundled Matter.js first, as a dependency.
	 *
	 * @return void
	 */
	protected function toaew_register_assets() {
		if ( ! wp_script_is( 'toaew-vendor-matter', 'registered' ) ) {
			wp_register_script( 'toaew-vendor-matter', TOAEW_PLUGIN_URL . 'assets/vendor/matter.min.js', array(), '0.20.0', true );
		}
		self::toaew_register_core();
		if ( ! wp_script_is( 'toaew-physics-playground', 'registered' ) ) {
			wp_register_script( 'toaew-physics-playground', TOAEW_PLUGIN_URL . 'assets/js/physics-playground.js', array( 'toaew-core', 'toaew-vendor-matter' ), TOAEW_VERSION, true );
		}
		parent::toaew_register_assets();
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-core', 'toaew-vendor-matter', 'toaew-physics-playground' );
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-physics-playground';
	}

	/**
	 * Title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Physics Playground', 'techoven-aew' );
	}

	/**
	 * Icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-flip-box';
	}

	/**
	 * Keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'physics', 'gravity', 'pills', 'tags', 'skills', 'stickers', 'drag', 'throw', 'playful', 'tos' );
	}

	/**
	 * Default items.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_defaults() {
		$words = array( 'Strategy', 'Branding', 'Web design', 'Motion', 'Product', 'UX research', 'Content', 'Development', 'SEO', 'Illustration', 'Campaigns', 'Packaging', 'Photography', 'Copywriting' );
		$out   = array();
		foreach ( $words as $i => $word ) {
			$out[] = array(
				'type' => 3 === $i % 7 ? 'circle' : 'pill',
				'text' => 3 === $i % 7 ? '★' : $word,
				'size' => array( 'size' => 0 === $i % 5 ? 1.25 : 1 ),
			);
		}
		return $out;
	}

	/**
	 * Controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_items();
		$this->toaew_content_playground();
		$this->toaew_content_interaction();
		$this->toaew_content_mobile();
		$this->toaew_style_area();
		$this->toaew_style_pills();
		$this->toaew_style_images();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'area' => array( 'type' => 'box', 'label' => esc_html__( 'Play Area', 'techoven-aew' ), 'selector' => '.toaew-phys__area', 'height' => true ),
				'heading' => array( 'type' => 'text', 'label' => esc_html__( 'Heading', 'techoven-aew' ), 'selector' => '.toaew-phys__heading', 'typo' => false, 'align' => true ),
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'Items', 'techoven-aew' ), 'selector' => '.toaew-phys__item' ),
				'btn' => array( 'type' => 'button', 'label' => esc_html__( 'Start / Reset Buttons', 'techoven-aew' ), 'selector' => '.toaew-phys__reset, .toaew-phys__start' ),
			)
		);
	}

	/**
	 * Items.
	 *
	 * @return void
	 */
	private function toaew_content_items() {
		$this->start_controls_section( 'section_items', array( 'label' => esc_html__( 'Items', 'techoven-aew' ) ) );

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'type',
			array(
				'label'   => esc_html__( 'Type', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'pill',
				'options' => array(
					'pill'    => esc_html__( 'Pill (text)', 'techoven-aew' ),
					'circle'  => esc_html__( 'Circle (short text / emoji)', 'techoven-aew' ),
					'image'   => esc_html__( 'Image / logo', 'techoven-aew' ),
					'sticker' => esc_html__( 'Sticker (image with outline)', 'techoven-aew' ),
					'icon'    => esc_html__( 'Icon', 'techoven-aew' ),
				),
			)
		);

		$repeater->add_control(
			'text',
			array(
				'label'     => esc_html__( 'Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Label', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'type' => array( 'pill', 'circle' ) ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'     => esc_html__( 'Image', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::MEDIA,
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'type' => array( 'image', 'sticker' ) ),
			)
		);

		$repeater->add_control(
			'alt',
			array(
				'label'     => esc_html__( 'Image Text (for screen readers)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array( 'type' => array( 'image', 'sticker', 'icon' ) ),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'     => esc_html__( 'Icon', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-heart',
					'library' => 'fa-solid',
				),
				'condition' => array( 'type' => 'icon' ),
			)
		);

		$repeater->add_control(
			'link',
			array(
				'label'       => esc_html__( 'Link (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'A tap without dragging opens it.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'size',
			array(
				'label'   => esc_html__( 'Size', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0.5, 'max' => 2.5, 'step' => 0.05 ) ),
				'default' => array( 'size' => 1 ),
			)
		);

		$repeater->add_control(
			'bg',
			array(
				'label'       => esc_html__( 'Background (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'Empty = next color of the palette (Style tab).', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'selectors'   => array( '{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-phys-bg: {{VALUE}};' ),
			)
		);

		$repeater->add_control(
			'color',
			array(
				'label'     => esc_html__( 'Text / Icon Color (optional)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} {{CURRENT_ITEM}}' => '--toaew-phys-fg: {{VALUE}};' ),
			)
		);

		$repeater->add_control(
			'hide_mobile',
			array(
				'label'        => esc_html__( 'Hide On Mobile', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{ text || type }}',
				'default'     => $this->toaew_defaults(),
			)
		);

		$this->add_control(
			'label',
			array(
				'label'   => esc_html__( 'Label (screen readers)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'What we do', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Playground.
	 *
	 * @return void
	 */
	private function toaew_content_playground() {
		$this->start_controls_section( 'section_playground', array( 'label' => esc_html__( 'Playground', 'techoven-aew' ) ) );

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Background Heading (optional)', 'techoven-aew' ),
				'description' => esc_html__( 'Large text behind the pile.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => esc_html__( 'Things we love doing', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_responsive_control(
			'height',
			array(
				'label'          => esc_html__( 'Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array( 'min' => 200, 'max' => 1200 ),
					'vh' => array( 'min' => 20, 'max' => 100 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 520 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 480 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 440 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-h: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'trigger',
			array(
				'label'   => esc_html__( 'Start When', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'view',
				'options' => array(
					'view'  => esc_html__( 'It scrolls into view', 'techoven-aew' ),
					'load'  => esc_html__( 'The page loads', 'techoven-aew' ),
					'click' => esc_html__( 'The visitor clicks it', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'click_hint',
			array(
				'label'     => esc_html__( 'Click Hint', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Click to drop', 'techoven-aew' ),
				'condition' => array( 'trigger' => 'click' ),
			)
		);

		$this->add_control(
			'stagger',
			array(
				'label'   => esc_html__( 'Drop Stagger (ms)', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'default' => 90,
				'min'     => 0,
				'max'     => 600,
			)
		);

		$this->add_responsive_control(
			'gravity',
			array(
				'label'   => esc_html__( 'Gravity', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0.1, 'max' => 3, 'step' => 0.05 ) ),
				'default' => array( 'size' => 1 ),
				'selectors' => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-gravity: {{SIZE}};' ),
			)
		);

		$this->add_control(
			'bounce',
			array(
				'label'   => esc_html__( 'Bounciness', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 0.95, 'step' => 0.05 ) ),
				'default' => array( 'size' => 0.35 ),
			)
		);

		$this->add_control(
			'friction',
			array(
				'label'   => esc_html__( 'Friction', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
				'default' => array( 'size' => 0.3 ),
			)
		);

		$this->add_control(
			'reset',
			array(
				'label'   => esc_html__( '"Drop Again" Button', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Drop again', 'techoven-aew' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Interaction.
	 *
	 * @return void
	 */
	private function toaew_content_interaction() {
		$this->start_controls_section( 'section_interaction', array( 'label' => esc_html__( 'Interaction', 'techoven-aew' ) ) );

		$this->add_control(
			'grab',
			array(
				'label'        => esc_html__( 'Grab & Throw', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'push',
			array(
				'label'        => esc_html__( 'Mouse Pushes Items', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->add_control(
			'tilt',
			array(
				'label'        => esc_html__( 'Tilt Phone To Move (gravity)', 'techoven-aew' ),
				'description'  => esc_html__( 'Phones only. iPhones ask permission on the first tap.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tablet & mobile.
	 *
	 * @return void
	 */
	private function toaew_content_mobile() {
		$this->start_controls_section( 'section_mobile', array( 'label' => esc_html__( 'Tablet & Mobile', 'techoven-aew' ) ) );

		$modes = array(
			'inherit' => esc_html__( 'Same as larger screen', 'techoven-aew' ),
			'full'    => esc_html__( 'Full physics', 'techoven-aew' ),
			'drop'    => esc_html__( 'Drop only (no dragging)', 'techoven-aew' ),
			'static'  => esc_html__( 'Static tag cloud', 'techoven-aew' ),
		);

		$this->add_control(
			'tablet_mode',
			array(
				'label'   => esc_html__( 'Tablet', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inherit',
				'options' => $modes,
			)
		);

		$this->add_control(
			'mobile_mode',
			array(
				'label'   => esc_html__( 'Mobile', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'inherit',
				'options' => $modes,
			)
		);

		$this->add_control(
			'mobile_max',
			array(
				'label'       => esc_html__( 'Max Items On Mobile', 'techoven-aew' ),
				'description' => esc_html__( '0 = all.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 12,
				'min'         => 0,
				'max'         => 100,
			)
		);

		$this->add_control(
			'autofit',
			array(
				'label'        => esc_html__( 'Shrink Items To Fit', 'techoven-aew' ),
				'description'  => esc_html__( 'Scales items down when the pile would overflow a small screen.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Area style.
	 *
	 * @return void
	 */
	private function toaew_style_area() {
		$this->start_controls_section(
			'section_style_area',
			array(
				'label' => esc_html__( 'Area & Heading', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Background::get_type(),
			array(
				'name'     => 'area_bg',
				'types'    => array( 'classic', 'gradient' ),
				'exclude'  => array( 'image' ),
				'selector' => '{{WRAPPER}} .toaew-phys__area',
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'area_border',
				'selector' => '{{WRAPPER}} .toaew-phys__area',
			)
		);

		$this->add_responsive_control(
			'area_radius',
			array(
				'label'      => esc_html__( 'Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 24 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-phys__area' => 'border-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'global'    => array( 'default' => 'globals/colors?id=primary' ),
				'separator' => 'before',
				'selectors' => toaew_heading_color_selectors( '--toaew-phys-heading', '{{WRAPPER}} .toaew-phys', '{{WRAPPER}} .toaew-phys__heading' ),
			)
		);

		$this->toaew_typography( 'heading_typography', esc_html__( 'Heading Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-phys__heading', array( 'weight' => '800', 'size' => 72, 'size_tablet' => 56, 'size_mobile' => 38, 'line_height' => 1, 'spacing' => -0.02 ) );

		$this->add_control(
			'heading_position',
			array(
				'label'   => esc_html__( 'Heading Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'top',
				'options' => array(
					'top'    => esc_html__( 'Top', 'techoven-aew' ),
					'center' => esc_html__( 'Center', 'techoven-aew' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Pills style.
	 *
	 * @return void
	 */
	private function toaew_style_pills() {
		$this->start_controls_section(
			'section_style_pills',
			array(
				'label' => esc_html__( 'Pills & Circles', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->toaew_typography( 'pill_typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-phys__items', array( 'weight' => '600', 'size' => 20, 'size_tablet' => 18, 'size_mobile' => 15 ) );

		$this->add_control(
			'palette_heading',
			array(
				'label'     => esc_html__( 'Palette (used in turn)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$defaults = array( 'primary', 'secondary', 'accent', 'text', '' );
		$fallback = array( '', '', '', '', '#F2B84B' );
		for ( $i = 1; $i <= 5; $i++ ) {
			$args = array(
				/* translators: %d: palette color number. */
				'label'     => sprintf( esc_html__( 'Color %d', 'techoven-aew' ), $i ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-c' . $i . ': {{VALUE}};' ),
			);
			if ( '' !== $defaults[ $i - 1 ] ) {
				$args['global'] = array( 'default' => 'globals/colors?id=' . $defaults[ $i - 1 ] );
			} else {
				$args['default'] = $fallback[ $i - 1 ];
			}
			$this->add_control( 'palette_' . $i, $args );
		}

		$this->add_control(
			'pill_text',
			array(
				'label'     => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-text: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'pill_style',
			array(
				'label'   => esc_html__( 'Fill', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'solid',
				'options' => array(
					'solid'   => esc_html__( 'Solid', 'techoven-aew' ),
					'outline' => esc_html__( 'Outline', 'techoven-aew' ),
				),
			)
		);

		$this->add_responsive_control(
			'pill_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'em', 'px' ),
				'default'    => array(
					'top'      => 0.75,
					'right'    => 1.3,
					'bottom'   => 0.75,
					'left'     => 1.3,
					'unit'     => 'em',
					'isLinked' => false,
				),
				'selectors'  => array( '{{WRAPPER}} .toaew-phys__body--pill' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'pill_shadow',
				'selector' => '{{WRAPPER}} .toaew-phys__body',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Images style.
	 *
	 * @return void
	 */
	private function toaew_style_images() {
		$this->start_controls_section(
			'section_style_images',
			array(
				'label' => esc_html__( 'Images, Stickers & Icons', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'image_size',
			array(
				'label'          => esc_html__( 'Image Size', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array( 'px' => array( 'min' => 30, 'max' => 300 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 110 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 76 ),
				'selectors'      => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-img: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'sticker_outline',
			array(
				'label'     => esc_html__( 'Sticker Outline Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-outline: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'sticker_width',
			array(
				'label'      => esc_html__( 'Sticker Outline Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 12 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 4 ),
				'selectors'  => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-outline-w: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 12, 'max' => 120 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 30 ),
				'separator'  => 'before',
				'selectors'  => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-icon: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'button_color',
			array(
				'label'     => esc_html__( '"Drop Again" Button Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .toaew-phys' => '--toaew-phys-btn: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render.
	 *
	 * @return void
	 */
	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = is_array( $s['items'] ?? null ) ? $s['items'] : array();

		if ( empty( $items ) ) {
			return;
		}

		$modes  = array( 'inherit', 'full', 'drop', 'static' );
		$config = array(
			'tablet'    => toaew_css_choice( $s['tablet_mode'] ?? 'inherit', $modes, 'inherit' ),
			'mobile'    => toaew_css_choice( $s['mobile_mode'] ?? 'inherit', $modes, 'inherit' ),
			'trigger'   => toaew_css_choice( $s['trigger'] ?? 'view', array( 'view', 'load', 'click' ), 'view' ),
			'stagger'   => max( 0, min( 600, (int) ( $s['stagger'] ?? 90 ) ) ),
			'bounce'    => max( 0, min( 0.95, (float) ( $s['bounce']['size'] ?? 0.35 ) ) ),
			'friction'  => max( 0, min( 1, (float) ( $s['friction']['size'] ?? 0.3 ) ) ),
			'grab'      => 'yes' === ( $s['grab'] ?? 'yes' ),
			'push'      => 'yes' === ( $s['push'] ?? '' ),
			'tilt'      => 'yes' === ( $s['tilt'] ?? '' ),
			'mobileMax' => max( 0, (int) ( $s['mobile_max'] ?? 12 ) ),
			'autofit'   => 'yes' === ( $s['autofit'] ?? 'yes' ),
		);

		$classes = array(
			'toaew-phys',
			'toaew-phys--' . toaew_css_choice( $s['pill_style'] ?? 'solid', array( 'solid', 'outline' ), 'solid' ),
			'toaew-phys--heading-' . toaew_css_choice( $s['heading_position'] ?? 'top', array( 'top', 'center' ), 'top' ),
		);
		$tag     = toaew_heading_tag( $s['heading_tag'] ?? 'h2', 'h2' );
		?>
		<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>" data-mode="static">
			<div class="toaew-phys__area">
				<?php if ( ! empty( $s['heading'] ) ) : ?>
					<<?php echo esc_html( $tag ); ?> class="toaew-phys__heading"><?php echo nl2br( esc_html( $s['heading'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped before nl2br. ?></<?php echo esc_html( $tag ); ?>>
				<?php endif; ?>
				<ul class="toaew-phys__items" aria-label="<?php echo esc_attr( $s['label'] ?? '' ); ?>">
					<?php foreach ( $items as $i => $item ) : ?>
						<?php
						$type = toaew_css_choice( $item['type'] ?? 'pill', array( 'pill', 'circle', 'image', 'sticker', 'icon' ), 'pill' );
						$size = max( 0.5, min( 2.5, (float) ( $item['size']['size'] ?? 1 ) ) );
						$key  = 'phys_item_' . $i;
						$body = '';

						if ( 'image' === $type || 'sticker' === $type ) {
							$body = $this->toaew_image_html( $item['image'] ?? array(), 'medium', array( 'alt' => (string) ( $item['alt'] ?? '' ), 'draggable' => 'false' ) );
							if ( '' === $body ) {
								continue;
							}
						} elseif ( 'icon' === $type ) {
							ob_start();
							\Elementor\Icons_Manager::render_icon( $item['icon'] ?? array(), array( 'aria-hidden' => 'true' ) );
							$body = (string) ob_get_clean();
							if ( ! empty( $item['alt'] ) ) {
								$body .= '<span class="toaew-phys__sr">' . esc_html( $item['alt'] ) . '</span>';
							}
						} else {
							if ( '' === trim( (string) ( $item['text'] ?? '' ) ) ) {
								continue;
							}
							$body = esc_html( $item['text'] );
						}

						$this->add_render_attribute(
							$key,
							array(
								'class'      => array( 'toaew-phys__body', 'toaew-phys__body--' . $type, 'toaew-phys__c' . ( $i % 5 + 1 ) ),
								'style'      => '--toaew-phys-size:' . $size,
								'data-shape' => in_array( $type, array( 'circle', 'icon' ), true ) ? 'circle' : ( 'pill' === $type ? 'pill' : 'box' ),
							)
						);
						$has_link = ! empty( $item['link']['url'] );
						if ( $has_link ) {
							$this->add_link_attributes( $key, $item['link'] );
							$this->add_render_attribute( $key, 'draggable', 'false' );
						}
						$el = $has_link ? 'a' : 'span';
						?>
						<li class="toaew-phys__item elementor-repeater-item-<?php echo esc_attr( $item['_id'] ?? '' ); ?><?php echo 'yes' === ( $item['hide_mobile'] ?? '' ) ? ' is-hide-mobile' : ''; ?>">
							<<?php echo esc_html( $el ); ?> <?php $this->print_render_attribute_string( $key ); ?>><?php echo $body; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above / by Elementor. ?></<?php echo esc_html( $el ); ?>>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( 'click' === $config['trigger'] && ! empty( $s['click_hint'] ) ) : ?>
					<button type="button" class="toaew-phys__start"><?php echo esc_html( $s['click_hint'] ); ?></button>
				<?php endif; ?>
				<?php if ( ! empty( $s['reset'] ) ) : ?>
					<button type="button" class="toaew-phys__reset"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 12a8 8 0 1 0 2.4-5.7M4 4v4h4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><?php echo esc_html( $s['reset'] ); ?></button>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
