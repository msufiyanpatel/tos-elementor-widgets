<?php
/**
 * Widget: TOS Vertical Image Tabs
 *
 * Left: vertical tabs with avatar icon, heading, subtitle.
 * Right: large rounded image panel for the active tab.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vertical Image Tabs widget.
 */
class TOAEW_Widget_Vertical_Image_Tabs extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-vertical-image-tabs', 'registered' ) ) {
			wp_register_style(
				'toaew-vertical-image-tabs',
				TOAEW_PLUGIN_URL . 'assets/css/vertical-image-tabs.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-vertical-image-tabs', 'registered' ) ) {
			wp_register_script(
				'toaew-vertical-image-tabs',
				TOAEW_PLUGIN_URL . 'assets/js/vertical-image-tabs.js',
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
		return 'toaew-vertical-image-tabs';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Vertical Image Tabs', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image-box';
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
		return array( 'tabs', 'vertical', 'image', 'avatar', 'icon', 'features', 'techoven', 'tos' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-vertical-image-tabs' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-vertical-image-tabs' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_tabs();
		$this->toaew_content_settings();
		$this->toaew_style_layout();
		$this->toaew_style_tabs();
		$this->toaew_style_panel();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'tab' => array( 'type' => 'box', 'label' => esc_html__( 'Tabs', 'techoven-aew' ), 'selector' => '.toaew-vit__tab', 'active' => '.toaew-vit__tab.is-active' ),
				'title' => array( 'type' => 'text', 'label' => esc_html__( 'Tab Title', 'techoven-aew' ), 'selector' => '.toaew-vit__title', 'typo' => false, 'hover' => '.toaew-vit__tab:hover .toaew-vit__title', 'active' => '.toaew-vit__tab.is-active .toaew-vit__title' ),
				'subtitle' => array( 'type' => 'text', 'label' => esc_html__( 'Tab Subtitle', 'techoven-aew' ), 'selector' => '.toaew-vit__subtitle', 'typo' => false ),
				'avatar' => array( 'type' => 'image', 'label' => esc_html__( 'Tab Avatar', 'techoven-aew' ), 'selector' => '.toaew-vit__avatar' ),
				'img' => array( 'type' => 'image', 'label' => esc_html__( 'Main Image', 'techoven-aew' ), 'selector' => '.toaew-vit__img', 'size' => false ),
				'stage' => array( 'type' => 'box', 'label' => esc_html__( 'Image Frame', 'techoven-aew' ), 'selector' => '.toaew-vit__stage' ),
			)
		);
	}

	/**
	 * Default tab rows matching the reference design.
	 *
	 * @return array<int, array<string, mixed>>
	 */
	private function toaew_default_tabs() {
		return array(
			array(
				'tab_title'    => esc_html__( 'Feedback', 'techoven-aew' ),
				'tab_subtitle' => esc_html__( 'Hear their thoughts in real time.', 'techoven-aew' ),
				'tab_icon'     => array(
					'value'   => 'fas fa-bullhorn',
					'library' => 'fa-solid',
				),
			),
			array(
				'tab_title'    => esc_html__( 'Bug Reports', 'techoven-aew' ),
				'tab_subtitle' => esc_html__( 'Find and fix issues fast.', 'techoven-aew' ),
				'tab_icon'     => array(
					'value'   => 'fas fa-exclamation',
					'library' => 'fa-solid',
				),
			),
			array(
				'tab_title'    => esc_html__( 'Feature Requests', 'techoven-aew' ),
				'tab_subtitle' => esc_html__( 'Co-create with your users.', 'techoven-aew' ),
				'tab_icon'     => array(
					'value'   => 'fas fa-file-alt',
					'library' => 'fa-solid',
				),
			),
			array(
				'tab_title'    => esc_html__( 'Experience Ratings', 'techoven-aew' ),
				'tab_subtitle' => esc_html__( 'See the impact of your hard work.', 'techoven-aew' ),
				'tab_icon'     => array(
					'value'   => 'fas fa-star',
					'library' => 'fa-solid',
				),
			),
		);
	}

	/**
	 * Tabs repeater.
	 *
	 * @return void
	 */
	private function toaew_content_tabs() {
		$this->start_controls_section(
			'section_tabs',
			array(
				'label' => esc_html__( 'Tabs', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'tab_icon',
			array(
				'label' => esc_html__( 'Icon', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-circle',
					'library' => 'fa-solid',
				),
			)
		);

		$repeater->add_control(
			'tab_title',
			array(
				'label'       => esc_html__( 'Heading', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Tab title', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'tab_subtitle',
			array(
				'label'       => esc_html__( 'Subtitle', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Short description', 'techoven-aew' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'tab_image',
			array(
				'label' => esc_html__( 'Panel Image', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'tabs',
			array(
				'label'       => esc_html__( 'Items', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->toaew_default_tabs(),
				'title_field' => '{{{ tab_title }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * General settings.
	 *
	 * @return void
	 */
	private function toaew_content_settings() {
		$this->start_controls_section(
			'section_settings',
			array(
				'label' => esc_html__( 'Settings', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'default_tab',
			array(
				'label'   => esc_html__( 'Default Active Tab', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::NUMBER,
				'min'     => 1,
				'max'     => 20,
				'step'    => 1,
				'default' => 1,
			)
		);

		$this->add_control(
			'tabs_position',
			array(
				'label'   => esc_html__( 'Tabs Position', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left'  => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'right' => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default' => 'left',
				'toggle'  => false,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Layout style.
	 *
	 * @return void
	 */
	private function toaew_style_layout() {
		$this->start_controls_section(
			'section_style_layout',
			array(
				'label' => esc_html__( 'Layout', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'columns_gap',
			array(
				'label'          => esc_html__( 'Columns Gap', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px' ),
				'range'          => array(
					'px' => array(
						'min' => 16,
						'max' => 120,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 48,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 28,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 20,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-vit' => '--toaew-vit-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tabs_width',
			array(
				'label'          => esc_html__( 'Tabs Column Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', '%' ),
				'range'          => array(
					'px' => array(
						'min' => 200,
						'max' => 520,
					),
					'%'  => array(
						'min' => 20,
						'max' => 50,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 340,
				),
				'tablet_default' => array(
					'unit' => '%',
					'size' => 100,
				),
				'mobile_default' => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-vit' => '--toaew-vit-tabs-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-vit' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Tab item styles.
	 *
	 * @return void
	 */
	private function toaew_style_tabs() {
		$this->start_controls_section(
			'section_style_tabs',
			array(
				'label' => esc_html__( 'Tabs', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'heading_title_style',
			array(
				'label' => esc_html__( 'Heading', 'techoven-aew' ),
				'type'  => \Elementor\Controls_Manager::HEADING,
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => toaew_color_var_selectors( '--toaew-vit-title', '{{WRAPPER}} .toaew-vit' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .toaew-vit__title',
			)
		);

		$this->add_control(
			'heading_subtitle_style',
			array(
				'label'     => esc_html__( 'Subtitle', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'subtitle_color',
			array(
				'label'     => esc_html__( 'Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#8a8a8a',
				'selectors' => toaew_color_var_selectors( '--toaew-vit-subtitle', '{{WRAPPER}} .toaew-vit' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'subtitle_typography',
				'selector' => '{{WRAPPER}} .toaew-vit__subtitle',
			)
		);

		$this->add_control(
			'heading_avatar_style',
			array(
				'label'     => esc_html__( 'Icon Avatar', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'avatar_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-vit-avatar-bg', '{{WRAPPER}} .toaew-vit' ),
			)
		);

		$this->add_control(
			'avatar_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#2a2a2a',
				'selectors' => toaew_color_var_selectors( '--toaew-vit-icon', '{{WRAPPER}} .toaew-vit' ),
			)
		);

		$this->add_responsive_control(
			'avatar_size',
			array(
				'label'      => esc_html__( 'Avatar Size', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 36,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 52,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-vit' => '--toaew-vit-avatar: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'heading_active_style',
			array(
				'label'     => esc_html__( 'Active Tab', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'active_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-vit-active-bg', '{{WRAPPER}} .toaew-vit' ),
			)
		);

		$this->add_responsive_control(
			'active_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 8,
						'max' => 48,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 28,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-vit' => '--toaew-vit-active-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tab_item_gap',
			array(
				'label'      => esc_html__( 'Items Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 4,
						'max' => 40,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 10,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-vit__nav' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Image panel styles.
	 *
	 * @return void
	 */
	private function toaew_style_panel() {
		$this->start_controls_section(
			'section_style_panel',
			array(
				'label' => esc_html__( 'Image Panel', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'panel_bg',
			array(
				'label'     => esc_html__( 'Background', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => toaew_color_var_selectors( '--toaew-vit-panel-bg', '{{WRAPPER}} .toaew-vit' ),
			)
		);

		$this->add_responsive_control(
			'panel_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 12,
						'max' => 80,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 40,
				),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-vit' => '--toaew-vit-panel-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'panel_min_height',
			array(
				'label'          => esc_html__( 'Min Height', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'vh' ),
				'range'          => array(
					'px' => array(
						'min' => 220,
						'max' => 800,
					),
					'vh' => array(
						'min' => 20,
						'max' => 90,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 480,
				),
				'tablet_default' => array(
					'unit' => 'px',
					'size' => 360,
				),
				'mobile_default' => array(
					'unit' => 'px',
					'size' => 280,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-vit' => '--toaew-vit-panel-h: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'panel_object_fit',
			array(
				'label'     => esc_html__( 'Image Fit', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => array(
					'cover'   => esc_html__( 'Cover', 'techoven-aew' ),
					'contain' => esc_html__( 'Contain', 'techoven-aew' ),
					'fill'    => esc_html__( 'Fill', 'techoven-aew' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-vit__img' => 'object-fit: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render one tab button.
	 *
	 * @param array $tab    Tab settings.
	 * @param int   $index  Zero-based index.
	 * @param bool  $active Whether active.
	 * @param int   $uid    Widget unique id int.
	 * @return void
	 */
	private function toaew_render_tab_button( array $tab, $index, $active, $uid ) {
		$title    = isset( $tab['tab_title'] ) ? $tab['tab_title'] : '';
		$subtitle = isset( $tab['tab_subtitle'] ) ? $tab['tab_subtitle'] : '';
		$btn_id   = 'toaew-vit-tab-' . $uid . '-' . $index;
		$panel_id = 'toaew-vit-panel-' . $uid . '-' . $index;

		$classes = 'toaew-vit__tab';
		if ( $active ) {
			$classes .= ' is-active';
		}
		?>
		<button
			type="button"
			class="<?php echo esc_attr( $classes ); ?>"
			id="<?php echo esc_attr( $btn_id ); ?>"
			role="tab"
			aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
			aria-controls="<?php echo esc_attr( $panel_id ); ?>"
			tabindex="<?php echo $active ? '0' : '-1'; ?>"
			data-index="<?php echo esc_attr( (string) $index ); ?>"
		>
			<span class="toaew-vit__avatar" aria-hidden="true">
				<?php
				if ( ! empty( $tab['tab_icon']['value'] ) ) {
					\Elementor\Icons_Manager::render_icon( $tab['tab_icon'], array( 'aria-hidden' => 'true' ) );
				}
				?>
			</span>
			<span class="toaew-vit__copy">
				<?php if ( '' !== $title ) : ?>
					<span class="toaew-vit__title"><?php echo esc_html( $title ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $subtitle ) : ?>
					<span class="toaew-vit__subtitle"><?php echo esc_html( $subtitle ); ?></span>
				<?php endif; ?>
			</span>
		</button>
		<?php
	}

	/**
	 * Render one image panel.
	 *
	 * @param array $tab    Tab settings.
	 * @param int   $index  Zero-based index.
	 * @param bool  $active Whether active.
	 * @param int   $uid    Widget unique id int.
	 * @return void
	 */
	private function toaew_render_panel( array $tab, $index, $active, $uid ) {
		$panel_id = 'toaew-vit-panel-' . $uid . '-' . $index;
		$btn_id   = 'toaew-vit-tab-' . $uid . '-' . $index;
		$title    = isset( $tab['tab_title'] ) ? $tab['tab_title'] : '';
		$image    = isset( $tab['tab_image']['url'] ) ? $tab['tab_image']['url'] : '';
		$alt      = ! empty( $tab['tab_image']['alt'] ) ? $tab['tab_image']['alt'] : $title;

		$classes = 'toaew-vit__panel';
		if ( $active ) {
			$classes .= ' is-active';
		}
		?>
		<div
			class="<?php echo esc_attr( $classes ); ?>"
			id="<?php echo esc_attr( $panel_id ); ?>"
			role="tabpanel"
			aria-labelledby="<?php echo esc_attr( $btn_id ); ?>"
			aria-hidden="<?php echo $active ? 'false' : 'true'; ?>"
			data-index="<?php echo esc_attr( (string) $index ); ?>"
			<?php echo $active ? '' : 'hidden'; ?>
		>
			<?php if ( $image ) : ?>
				<img
					class="toaew-vit__img"
					src="<?php echo esc_url( $image ); ?>"
					alt="<?php echo esc_attr( $alt ); ?>"
					loading="<?php echo $active ? 'eager' : 'lazy'; ?>"
				/>
			<?php else : ?>
				<div class="toaew-vit__placeholder" aria-hidden="true">
					<svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V5z" stroke="currentColor" stroke-width="1.5"/>
						<path d="M8 14l2.5-3 2 2.5L15.5 10 18 14H8z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
						<circle cx="9" cy="8" r="1.25" fill="currentColor"/>
					</svg>
					<span><?php echo esc_html__( 'Add an image for this tab', 'techoven-aew' ); ?></span>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$tabs     = ! empty( $settings['tabs'] ) && is_array( $settings['tabs'] ) ? $settings['tabs'] : array();

		if ( empty( $tabs ) ) {
			return;
		}

		$count   = count( $tabs );
		$default = max( 1, min( $count, (int) ( $settings['default_tab'] ?? 1 ) ) );
		$active  = $default - 1;
		$uid     = $this->get_id();
		$pos     = ( 'right' === ( $settings['tabs_position'] ?? 'left' ) ) ? 'right' : 'left';

		// Colors are written by the controls' Elementor selectors; repeating
		// them inline would override live edits in the editor.

		$this->add_render_attribute(
			'root',
			array(
				'class'       => 'toaew-vit toaew-vit--tabs-' . $pos,
				'data-active' => (string) $active,
			)
		);

		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<div class="toaew-vit__layout">
				<div class="toaew-vit__nav" role="tablist" aria-orientation="vertical">
					<?php foreach ( $tabs as $index => $tab ) : ?>
						<?php $this->toaew_render_tab_button( $tab, (int) $index, (int) $index === $active, $uid ); ?>
					<?php endforeach; ?>
				</div>

				<div class="toaew-vit__stage">
					<?php foreach ( $tabs as $index => $tab ) : ?>
						<?php $this->toaew_render_panel( $tab, (int) $index, (int) $index === $active, $uid ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
