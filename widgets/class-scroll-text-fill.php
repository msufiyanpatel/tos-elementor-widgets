<?php
/**
 * Widget: TOS Scroll Fill Text
 *
 * Word-by-word color fill driven by scroll position.
 * Scroll down fills inactive → active; scroll up reverses.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Scroll Text Fill widget.
 */
class TOAEW_Widget_Scroll_Text_Fill extends \Elementor\Widget_Base {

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
		if ( ! wp_style_is( 'toaew-scroll-text-fill', 'registered' ) ) {
			wp_register_style(
				'toaew-scroll-text-fill',
				TOAEW_PLUGIN_URL . 'assets/css/scroll-text-fill.css',
				array(),
				TOAEW_VERSION
			);
		}

		if ( ! wp_script_is( 'toaew-scroll-text-fill', 'registered' ) ) {
			wp_register_script(
				'toaew-scroll-text-fill',
				TOAEW_PLUGIN_URL . 'assets/js/scroll-text-fill.js',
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
		return 'toaew-scroll-text-fill';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Scroll Fill Text', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-animation-text';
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
		return array( 'scroll', 'text', 'fill', 'reveal', 'highlight', 'words', 'animation', 'techoven', 'tos' );
	}

	/**
	 * Style dependencies.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		return array( 'toaew-scroll-text-fill' );
	}

	/**
	 * Script dependencies.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		return array( 'toaew-scroll-text-fill' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->toaew_content_text();
		$this->toaew_content_scroll();
		$this->toaew_style_text();
		$this->toaew_style_wrapper();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'text' => array( 'type' => 'text', 'label' => esc_html__( 'Text', 'techoven-aew' ), 'selector' => '.toaew-stf__text', 'typo' => false, 'align' => true, 'box' => true ),
			)
		);
	}

	/**
	 * Text content controls.
	 *
	 * @return void
	 */
	private function toaew_content_text() {
		$this->start_controls_section(
			'section_content',
			array(
				'label' => esc_html__( 'Content', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 8,
				'default'     => "Every day, billions of conversations with AI shape what people discover, research, and buy. This creates a new kind of audience — informed by AI, driven by intent, and invisible to traditional ad stacks. Panxo makes these audiences visible, measurable, and accessible to premium demand. Because the future of publishing depends on capturing the value of every conversation that leads to content.",
				'placeholder' => esc_html__( 'Enter your paragraph…', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$this->add_control(
			'html_tag',
			array(
				'label'   => esc_html__( 'HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'p',
				'options' => array(
					'p'  => 'p',
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'div' => 'div',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Scroll timing controls.
	 *
	 * @return void
	 */
	private function toaew_content_scroll() {
		$this->start_controls_section(
			'section_scroll',
			array(
				'label' => esc_html__( 'Scroll Behavior', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'fill_start',
			array(
				'label'       => esc_html__( 'Fill Start', 'techoven-aew' ),
				'description' => esc_html__( 'Viewport height % where filling begins (text top). Higher = starts earlier while text is lower on screen.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array(
					'%' => array(
						'min' => 20,
						'max' => 100,
					),
				),
				'default'     => array(
					'unit' => '%',
					'size' => 85,
				),
			)
		);

		$this->add_control(
			'fill_end',
			array(
				'label'       => esc_html__( 'Fill Complete', 'techoven-aew' ),
				'description' => esc_html__( 'Viewport height % where all words are filled. Lower = finishes earlier, before the section leaves the screen.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array(
					'%' => array(
						'min' => 0,
						'max' => 80,
					),
				),
				'default'     => array(
					'unit' => '%',
					'size' => 30,
				),
			)
		);

		$this->add_control(
			'word_softness',
			array(
				'label'       => esc_html__( 'Word Softness', 'techoven-aew' ),
				'description' => esc_html__( 'How softly the current word blends while filling. 0 = hard cut, higher = smoother fade.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'range'       => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'     => array(
					'size' => 40,
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Text style controls.
	 *
	 * @return void
	 */
	private function toaew_style_text() {
		$this->start_controls_section(
			'section_style_text',
			array(
				'label' => esc_html__( 'Text', 'techoven-aew' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'active_color',
			array(
				'label'     => esc_html__( 'Fill Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => toaew_color_var_selectors( '--toaew-stf-active', '{{WRAPPER}} .toaew-stf' ),
			)
		);

		$this->add_control(
			'inactive_color',
			array(
				'label'     => esc_html__( 'Base Color', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#d4d4d4',
				'selectors' => toaew_color_var_selectors( '--toaew-stf-inactive', '{{WRAPPER}} .toaew-stf' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'text_typography',
				'selector' => '{{WRAPPER}} .toaew-stf__text',
			)
		);

		$this->add_responsive_control(
			'text_align',
			array(
				'label'     => esc_html__( 'Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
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
					'justify'     => array(
						'title' => esc_html__( 'Justify', 'techoven-aew' ),
						'icon'  => 'eicon-text-align-justify',
					),
					'justify-all' => array(
						'title' => esc_html__( 'Justify (incl. last line)', 'techoven-aew' ),
						'icon'  => 'eicon-justify-space-between-h',
					),
				),
				'default'   => 'left',
				'selectors_dictionary' => array(
					'left'        => 'text-align: left; text-align-last: auto;',
					'center'      => 'text-align: center; text-align-last: auto;',
					'right'       => 'text-align: right; text-align-last: auto;',
					'justify'     => 'text-align: justify; text-align-last: auto;',
					'justify-all' => 'text-align: justify; text-align-last: justify;',
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-stf__text' => '{{VALUE}}',
				),
			)
		);

		$this->add_responsive_control(
			'max_width',
			array(
				'label'          => esc_html__( 'Max Width', 'techoven-aew' ),
				'type'           => \Elementor\Controls_Manager::SLIDER,
				'size_units'     => array( 'px', '%' ),
				'range'          => array(
					'px' => array(
						'min' => 200,
						'max' => 1200,
					),
					'%'  => array(
						'min' => 30,
						'max' => 100,
					),
				),
				'default'        => array(
					'unit' => 'px',
					'size' => 720,
				),
				'mobile_default' => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'      => array(
					'{{WRAPPER}} .toaew-stf' => 'max-width: {{SIZE}}{{UNIT}};',
				),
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

		$this->add_responsive_control(
			'wrapper_padding',
			array(
				'label'      => esc_html__( 'Padding', 'techoven-aew' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .toaew-stf' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'wrapper_align',
			array(
				'label'     => esc_html__( 'Block Alignment', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'techoven-aew' ),
						'icon'  => 'eicon-h-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .elementor-widget-container' => 'display: flex; justify-content: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Split plain text into word spans for scroll fill.
	 *
	 * @param string $text Raw text.
	 * @return string HTML with word spans.
	 */
	private function toaew_wrap_words( $text ) {
		$text = wp_strip_all_tags( $text );
		$text = preg_replace( '/\s+/u', ' ', $text );
		$text = trim( (string) $text );

		if ( '' === $text ) {
			return '';
		}

		$parts = preg_split( '/(\s+)/u', $text, -1, PREG_SPLIT_DELIM_CAPTURE );

		if ( ! is_array( $parts ) ) {
			return esc_html( $text );
		}

		$html  = '';
		$index = 0;

		foreach ( $parts as $part ) {
			if ( '' === $part ) {
				continue;
			}

			if ( preg_match( '/^\s+$/u', $part ) ) {
				$html .= ' ';
				continue;
			}

			$html .= sprintf(
				'<span class="toaew-stf__word" data-index="%d">%s</span>',
				$index,
				esc_html( $part )
			);
			++$index;
		}

		return $html;
	}

	/**
	 * Render widget.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = toaew_merge_widget_globals( $this, $this->get_settings_for_display() );
		$text     = isset( $settings['text'] ) ? $settings['text'] : '';

		if ( '' === trim( (string) $text ) ) {
			return;
		}

		$tag = isset( $settings['html_tag'] ) ? $settings['html_tag'] : 'p';
		$allowed = array( 'p', 'h1', 'h2', 'h3', 'h4', 'div' );

		if ( ! in_array( $tag, $allowed, true ) ) {
			$tag = 'p';
		}

		$fill_start = ! empty( $settings['fill_start']['size'] ) ? floatval( $settings['fill_start']['size'] ) : 85;
		$fill_end   = ! empty( $settings['fill_end']['size'] ) ? floatval( $settings['fill_end']['size'] ) : 30;
		$softness   = isset( $settings['word_softness']['size'] ) ? floatval( $settings['word_softness']['size'] ) : 40;

		if ( $fill_end >= $fill_start ) {
			$fill_end = max( 0, $fill_start - 10 );
		}

		// Fill colors are written by the controls' Elementor selectors.

		$this->add_render_attribute(
			'root',
			array(
				'class'            => 'toaew-stf',
				'data-fill-start'  => (string) $fill_start,
				'data-fill-end'    => (string) $fill_end,
				'data-softness'    => (string) $softness,
			)
		);

		$words_html = $this->toaew_wrap_words( $text );
		?>
		<div <?php $this->print_render_attribute_string( 'root' ); ?>>
			<<?php echo esc_attr( $tag ); ?> class="toaew-stf__text">
				<?php echo $words_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped per-word in toaew_wrap_words(). ?>
			</<?php echo esc_attr( $tag ); ?>>
		</div>
		<?php
	}
}
