<?php
/**
 * Widget: TOS Text Marquee
 *
 * Horizontal scrolling marquee with edge fades, pause-on-hover,
 * and a repeater of icon/emoji + text items.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Text Ticker widget.
 */
class TOAEW_Widget_Text_Ticker extends \Elementor\Widget_Base {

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
	 * Register the widget stylesheet handle.
	 *
	 * @return void
	 */
	private function toaew_register_assets() {
		TOAEW_Widget_Base::toaew_register_core();

		if ( ! wp_script_is( 'toaew-marquee-pause', 'registered' ) ) {
			wp_register_script( 'toaew-marquee-pause', TOAEW_PLUGIN_URL . 'assets/js/marquee-pause.js', array( 'toaew-core' ), TOAEW_VERSION, true );
		}

		if ( ! wp_style_is( 'toaew-text-ticker', 'registered' ) ) {
			wp_register_style(
				'toaew-text-ticker',
				TOAEW_PLUGIN_URL . 'assets/css/text-ticker.css',
				array(),
				TOAEW_VERSION
			);
		}
	}

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-text-ticker';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Text Marquee', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-text-area';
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
		return array( 'ticker', 'marquee', 'scroll', 'announcement', 'banner', 'techoven', 'tos', 'text' );
	}

	/**
	 * Script dependencies (pause button).
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-core', 'toaew-marquee-pause' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-text-ticker' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_items();
		$this->toaew_content_behavior();
		$this->toaew_style_wrapper();
		$this->toaew_style_items();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'item' => array( 'type' => 'box', 'label' => esc_html__( 'Items', 'techoven-aew' ), 'selector' => '.toaew-ticker__item' ),
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-ticker__text', 'typo' => false ),
				'media' => array( 'type' => 'icon', 'label' => esc_html__( 'Icon / Emoji', 'techoven-aew' ), 'selector' => '.toaew-ticker__media, .toaew-ticker__emoji' ),
			)
		);
	}

	/**
	 * Ticker items repeater.
	 *
	 * @return void
	 */
	private function toaew_content_items() {
		$this->start_controls_section(
			'section_items',
			array(
				'label' => esc_html__( 'Ticker Items', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$item = new \Elementor\Repeater();

		$item->add_control(
			'item_icon',
			array(
				'label'       => esc_html__( 'Icon / Emoji', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
			)
		);

		$item->add_control(
			'item_emoji',
			array(
				'label'       => esc_html__( 'Emoji (fallback)', 'techoven-aew' ),
				'description' => esc_html__( 'Used when no icon is selected. Paste an emoji here.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '✨',
			)
		);

		$item->add_control(
			'item_text',
			array(
				'label'   => esc_html__( 'Text', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => esc_html__( 'Ticker message', 'techoven-aew' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Items', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $item->get_controls(),
				'title_field' => '{{{ item_text }}}',
				'default'     => array(
					array(
						'item_emoji' => '💬',
						'item_text'  => esc_html__( '24/7 support available', 'techoven-aew' ),
					),
					array(
						'item_emoji' => '🚀',
						'item_text'  => esc_html__( 'Fast shipping on all orders', 'techoven-aew' ),
					),
					array(
						'item_emoji' => '✨',
						'item_text'  => esc_html__( 'New Tailwind components released weekly', 'techoven-aew' ),
					),
					array(
						'item_emoji' => '🔥',
						'item_text'  => esc_html__( 'Save 20% on your first order', 'techoven-aew' ),
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Marquee behavior controls.
	 *
	 * @return void
	 */
	private function toaew_content_behavior() {
		$this->start_controls_section(
			'section_behavior',
			array(
				'label' => esc_html__( 'Behavior', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'   => esc_html__( 'Direction', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'ltr',
				'options' => array(
					// Keys kept for saved pages: "ltr" has always scrolled content
					// toward the left, "rtl" toward the right.
					'ltr' => esc_html__( 'Scroll Left', 'techoven-aew' ),
					'rtl' => esc_html__( 'Scroll Right', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'       => esc_html__( 'Speed (seconds per loop)', 'techoven-aew' ),
				'description' => esc_html__( 'Higher = slower scroll.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'min'         => 5,
				'max'         => 120,
				'step'        => 1,
				'default'     => 40,
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'techoven-aew' ),
				'label_off'    => esc_html__( 'No', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'pause_button',
			array(
				'label'       => esc_html__( 'Pause Button', 'techoven-aew' ),
				'description' => esc_html__( 'Lets visitors stop the motion (accessibility requirement WCAG 2.2.2). "On keyboard focus" keeps the design unchanged: the button appears only when tabbed to.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'focus',
				'options'     => array(
					'focus'  => esc_html__( 'On keyboard focus', 'techoven-aew' ),
					'always' => esc_html__( 'Always visible', 'techoven-aew' ),
					'none'   => esc_html__( 'None', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'show_fade',
			array(
				'label'        => esc_html__( 'Edge Fade', 'techoven-aew' ),
				'description'  => esc_html__( 'Soft gradient masks on the left and right edges.', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'techoven-aew' ),
				'label_off'    => esc_html__( 'Hide', 'techoven-aew' ),
				'return_value' => 'yes',
				'default'      => 'yes',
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
				'label' => esc_html__( 'Wrapper', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'bg_color',
			array(
				'label'   => esc_html__( 'Background', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
				'selectors'   => toaew_color_var_selectors( '--toaew-ticker-bg', '{{WRAPPER}} .toaew-ticker' ),
			)
		);

		$this->add_control(
			'border_color',
			array(
				'label'   => esc_html__( 'Border Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#e5e7eb',
				'selectors'   => toaew_color_var_selectors( '--toaew-ticker-border-color', '{{WRAPPER}} .toaew-ticker' ),
			)
		);

		$this->add_responsive_control(
			'border_width',
			array(
				'label'      => esc_html__( 'Border Width', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 10 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 1 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-border-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding_y',
			array(
				'label'      => esc_html__( 'Vertical Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 10 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-pad-y: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'padding_x',
			array(
				'label'          => esc_html__( 'Horizontal Padding', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'em' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'        => array( 'unit' => 'px', 'size' => 0 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-pad-x: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'fade_width',
			array(
				'label'          => esc_html__( 'Edge Fade Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'default'        => array( 'unit' => 'rem', 'size' => 4 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 1.5 ),
				'condition'      => array( 'show_fade' => 'yes' ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-fade-w: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Item style controls.
	 *
	 * @return void
	 */
	private function toaew_style_items() {
		$this->start_controls_section(
			'section_style_items',
			array(
				'label' => esc_html__( 'Items', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .toaew-ticker__text',
			)
		);

		$this->add_control(
			'text_color',
			array(
				'label'   => esc_html__( 'Text Color', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#111827',
				'selectors'   => toaew_color_var_selectors( '--toaew-ticker-color', '{{WRAPPER}} .toaew-ticker' ),
			)
		);

		$this->add_responsive_control(
			'item_gap',
			array(
				'label'          => esc_html__( 'Gap Between Items', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', 'rem' ),
				'range'          => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'default'        => array( 'unit' => 'rem', 'size' => 2.5 ),
				'mobile_default' => array( 'unit' => 'rem', 'size' => 1.5 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-item-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_gap',
			array(
				'label'      => esc_html__( 'Icon / Text Gap', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 8 ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-icon-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'icon_size',
			array(
				'label'          => esc_html__( 'Icon / Emoji Scale', 'techoven-aew' ),
				'description'    => esc_html__( 'Visual size multiplier. The ticker bar height stays fixed while icons and emojis scale.', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'em' ),
				'range'          => array( 'em' => array( 'min' => 0.75, 'max' => 3, 'step' => 0.05 ) ),
				'default'        => array( 'unit' => 'em', 'size' => 1.5 ),
				'mobile_default' => array( 'unit' => 'em', 'size' => 1.25 ),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-ticker' => '--toaew-ticker-icon-scale: {{SIZE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Build inline CSS variables.
	 *
	 * @param array $settings Widget settings.
	 * @param int   $repeat   Item repetitions per set (keeps speed constant).
	 * @return string
	 */
	private function toaew_build_vars( $settings, $repeat = 1 ) {
		$vars = array();
		$add  = static function ( $name, $val ) use ( &$vars ) {
			$val = toaew_css_value( $val );
			if ( '' !== $val ) {
				$vars[] = $name . ':' . $val;
			}
		};

		// Border width and icon gap are responsive and emitted via selectors.
		$speed = min( 600, max( 5, (int) $settings['speed'] ) );
		$add( '--toaew-ticker-duration', ( $speed * max( 1, (int) $repeat ) ) . 's' );

		return implode( ';', $vars );
	}

	/**
	 * Render icon or emoji for a ticker item.
	 *
	 * @param array $item Repeater item.
	 * @return void
	 */
	private function toaew_render_item_icon( $item ) {
		$has_icon = ! empty( $item['item_icon']['value'] );

		if ( $has_icon ) {
			echo '<span class="toaew-ticker__media" aria-hidden="true">';
			\Elementor\Icons_Manager::render_icon(
				$item['item_icon'],
				array(
					'class'       => 'toaew-ticker__svg',
					'aria-hidden' => 'true',
				)
			);
			echo '</span>';
			return;
		}

		if ( ! empty( $item['item_emoji'] ) ) {
			echo '<span class="toaew-ticker__media" aria-hidden="true">';
			echo '<span class="toaew-ticker__emoji">' . esc_html( $item['item_emoji'] ) . '</span>';
			echo '</span>';
		}
	}

	/**
	 * Render one copy of the ticker content.
	 *
	 * Short lists are repeated inside each set so a single set is always
	 * wider than the viewport; otherwise a gap would open up before the
	 * loop wraps. Only the very first copy is exposed to assistive tech.
	 *
	 * @param array  $items    Repeater items with text.
	 * @param bool   $hidden   Whether the whole set is a decorative duplicate.
	 * @param string $pad_side Set modifier (start|end).
	 * @param int    $repeat   How many times the items are repeated in the set.
	 * @return void
	 */
	private function toaew_render_item_set( $items, $hidden, $pad_side, $repeat = 1 ) {
		$set_class = 'toaew-ticker__set toaew-ticker__set--' . $pad_side;
		$attr      = $hidden ? ' aria-hidden="true"' : '';
		?>
		<div class="<?php echo esc_attr( $set_class ); ?>"<?php echo $attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static attribute. ?>>
			<?php for ( $copy = 0; $copy < $repeat; $copy++ ) : ?>
				<?php foreach ( $items as $item ) : ?>
					<span class="toaew-ticker__item"<?php echo ( ! $hidden && $copy > 0 ) ? ' aria-hidden="true"' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static attribute. ?>>
						<?php $this->toaew_render_item_icon( $item ); ?>
						<span class="toaew-ticker__text"><?php echo esc_html( $item['item_text'] ); ?></span>
					</span>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
		<?php
	}

	/**
	 * How many times the items must repeat inside one set to overflow wide
	 * viewports. Estimated from text length (no layout info server-side).
	 *
	 * @param array $items Repeater items with text.
	 * @return int
	 */
	private function toaew_repeat_count( array $items ) {
		$estimated = 0;

		foreach ( $items as $item ) {
			$length     = function_exists( 'mb_strlen' ) ? mb_strlen( $item['item_text'] ) : strlen( $item['item_text'] );
			$estimated += ( $length * 9 ) + 80;
		}

		return (int) max( 1, min( 12, ceil( 2560 / max( 1, $estimated ) ) ) );
	}

	/**
	 * Pause / play button for the marquee (WCAG 2.2.2).
	 *
	 * @param array  $settings Widget settings.
	 * @param string $class    BEM block class for styling.
	 * @return void
	 */
	private function toaew_render_pause_button( $settings, $class ) {
		$mode = toaew_css_choice( $settings['pause_button'] ?? 'focus', array( 'focus', 'always', 'none' ), 'focus' );

		if ( 'none' === $mode ) {
			return;
		}

		printf(
			'<button type="button" class="%1$s %1$s--%2$s" data-pause="%3$s" data-play="%4$s">%3$s</button>',
			esc_attr( $class ),
			esc_attr( $mode ),
			esc_attr__( 'Pause animation', 'techoven-aew' ),
			esc_attr__( 'Play animation', 'techoven-aew' )
		);
	}

	/**
	 * Frontend render.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$items    = is_array( $settings['items'] ) ? $settings['items'] : array();

		$items = array_values(
			array_filter(
				$items,
				static function ( $item ) {
					return isset( $item['item_text'] ) && '' !== trim( (string) $item['item_text'] );
				}
			)
		);

		if ( empty( $items ) ) {
			return;
		}

		$repeat = $this->toaew_repeat_count( $items );

		$this->add_render_attribute( 'ticker', 'class', 'toaew-ticker' );

		if ( 'rtl' === $settings['direction'] ) {
			$this->add_render_attribute( 'ticker', 'class', 'toaew-ticker--rtl' );
		}

		if ( 'yes' === $settings['pause_on_hover'] ) {
			$this->add_render_attribute( 'ticker', 'class', 'toaew-ticker--pause' );
		}

		if ( 'yes' !== $settings['show_fade'] ) {
			$this->add_render_attribute( 'ticker', 'class', 'toaew-ticker--no-fade' );
		}

		$style = $this->toaew_build_vars( $settings, $repeat );
		if ( '' !== $style ) {
			$this->add_render_attribute( 'ticker', 'style', $style );
		}
		?>
		<div <?php echo $this->get_render_attribute_string( 'ticker' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor escapes attributes. ?>>
			<div class="toaew-ticker__viewport">
				<div class="toaew-ticker__track">
					<?php $this->toaew_render_item_set( $items, false, 'start', $repeat ); ?>
					<?php $this->toaew_render_item_set( $items, true, 'end', $repeat ); ?>
				</div>
			</div>
			<?php $this->toaew_render_pause_button( $settings, 'toaew-ticker__pause' ); ?>
		</div>
		<?php
	}
}
