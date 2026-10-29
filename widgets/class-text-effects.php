<?php
/**
 * Widget: TOS Animated Headline
 *
 * Animated headline effects: typewriter and scramble/decode (rotating
 * words), split reveal (letters or words, on view) and animated highlight
 * marks (marker, underline, circle, strike) on {chosen} words. Screen
 * readers get the full static text; motion respects reduced-motion.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Text Effects widget.
 */
class TOAEW_Widget_Text_Effects extends TOAEW_Widget_Base {

	/**
	 * Asset slug.
	 *
	 * @var string
	 */
	protected $toaew_slug = 'text-effects';

	/**
	 * Colour controls that default to Global Colors.
	 *
	 * @var array<string, string>
	 */
	protected $toaew_globals = array(
		'color' => 'primary',
		'accent' => 'accent',
	);

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'toaew-text-effects';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'TOS Animated Headline', 'techoven-aew' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-animated-headline';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'typewriter', 'scramble', 'reveal', 'highlight', 'headline', 'animated', 'text', 'techoven', 'tos', 'effects' );
	}

	/**
	 * Register controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'section_text',
			array(
				'label' => esc_html__( 'Text', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'effect',
			array(
				'label'   => esc_html__( 'Effect', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'typewriter',
				'options' => array(
					'typewriter' => esc_html__( 'Typewriter (rotating words)', 'techoven-aew' ),
					'scramble'   => esc_html__( 'Scramble / decode (rotating words)', 'techoven-aew' ),
					'reveal'     => esc_html__( 'Split reveal', 'techoven-aew' ),
					'highlight'  => esc_html__( 'Animated highlight', 'techoven-aew' ),
				),
			)
		);

		$this->add_control(
			'prefix',
			array(
				'label'     => esc_html__( 'Before Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'We build', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'effect' => array( 'typewriter', 'scramble' ) ),
			)
		);

		$this->add_control(
			'words',
			array(
				'label'       => esc_html__( 'Rotating Words', 'techoven-aew' ),
				'description' => esc_html__( 'One per line.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 4,
				'default'     => "websites\nbrands\nproducts\nexperiences",
				'condition'   => array( 'effect' => array( 'typewriter', 'scramble' ) ),
			)
		);

		$this->add_control(
			'suffix',
			array(
				'label'     => esc_html__( 'After Text', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'that people love.', 'techoven-aew' ),
				'dynamic'   => array( 'active' => true ),
				'condition' => array( 'effect' => array( 'typewriter', 'scramble' ) ),
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'techoven-aew' ),
				'description' => esc_html__( 'For Highlight, wrap words in {curly braces} to mark them.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'rows'        => 3,
				'default'     => esc_html__( 'Design that {moves people} and drives results.', 'techoven-aew' ),
				'dynamic'     => array( 'active' => true ),
				'condition'   => array( 'effect' => array( 'reveal', 'highlight' ) ),
			)
		);

		$this->add_control(
			'tag',
			array(
				'label'   => esc_html__( 'HTML Tag', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => toaew_heading_tag_options(),
			)
		);

		$this->add_responsive_control(
			'align',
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
				'selectors_dictionary' => array(
					'left'        => 'text-align: left; text-align-last: auto;',
					'center'      => 'text-align: center; text-align-last: auto;',
					'right'       => 'text-align: right; text-align-last: auto;',
					'justify'     => 'text-align: justify; text-align-last: auto;',
					'justify-all' => 'text-align: justify; text-align-last: justify;',
				),
				'selectors' => array(
					'{{WRAPPER}} .toaew-tfx' => '{{VALUE}}',
				),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_anim',
			array(
				'label' => esc_html__( 'Animation', 'techoven-aew' ),
			)
		);

		$this->add_control(
			'type_speed',
			array(
				'label'     => esc_html__( 'Typing Speed (ms per letter)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 70,
				'min'       => 10,
				'max'       => 400,
				'condition' => array( 'effect' => array( 'typewriter', 'scramble' ) ),
			)
		);

		$this->add_control(
			'hold',
			array(
				'label'     => esc_html__( 'Hold Each Word (ms)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 1800,
				'min'       => 300,
				'max'       => 10000,
				'condition' => array( 'effect' => array( 'typewriter', 'scramble' ) ),
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Loop', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'effect' => array( 'typewriter', 'scramble' ) ),
			)
		);

		$this->add_control(
			'cursor',
			array(
				'label'        => esc_html__( 'Blinking Cursor', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'effect' => 'typewriter' ),
			)
		);

		$this->add_control(
			'split',
			array(
				'label'     => esc_html__( 'Reveal By', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'words',
				'options'   => array(
					'words'   => esc_html__( 'Words', 'techoven-aew' ),
					'letters' => esc_html__( 'Letters', 'techoven-aew' ),
				),
				'condition' => array( 'effect' => 'reveal' ),
			)
		);

		$this->add_control(
			'reveal_style',
			array(
				'label'     => esc_html__( 'Reveal Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'up',
				'options'   => array(
					'up'   => esc_html__( 'Rise up', 'techoven-aew' ),
					'fade' => esc_html__( 'Fade', 'techoven-aew' ),
					'blur' => esc_html__( 'Blur in', 'techoven-aew' ),
					'mask' => esc_html__( 'Mask slide', 'techoven-aew' ),
				),
				'condition' => array( 'effect' => 'reveal' ),
			)
		);

		$this->add_control(
			'stagger',
			array(
				'label'     => esc_html__( 'Stagger (ms)', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 60,
				'min'       => 0,
				'max'       => 500,
				'condition' => array( 'effect' => 'reveal' ),
			)
		);

		$this->add_control(
			'mark',
			array(
				'label'     => esc_html__( 'Highlight Style', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'marker',
				'options'   => array(
					'marker'    => esc_html__( 'Marker', 'techoven-aew' ),
					'underline' => esc_html__( 'Brush underline', 'techoven-aew' ),
					'circle'    => esc_html__( 'Hand-drawn circle', 'techoven-aew' ),
					'strike'    => esc_html__( 'Strikethrough', 'techoven-aew' ),
				),
				'condition' => array( 'effect' => 'highlight' ),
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

		$this->toaew_color( 'color', esc_html__( 'Text Color', 'techoven-aew' ), '--toaew-tfx-color', '{{WRAPPER}} .toaew-tfx', '#111827', array( '{{WRAPPER}} .toaew-tfx' => 'color: {{VALUE}};' ) );
		$this->toaew_color( 'accent', esc_html__( 'Animated Part / Highlight Color', 'techoven-aew' ), '--toaew-tfx-accent', '{{WRAPPER}} .toaew-tfx', '#4f46e5' );
		$this->toaew_color( 'mark_color', esc_html__( 'Marker Color', 'techoven-aew' ), '--toaew-tfx-mark', '{{WRAPPER}} .toaew-tfx', 'rgba(250,204,21,0.55)' );
		$this->toaew_typography( 'typography', esc_html__( 'Typography', 'techoven-aew' ), '{{WRAPPER}} .toaew-tfx' );

		$this->end_controls_section();

		// Extra style options (all start empty: nothing changes until set).
		$this->toaew_kit(
			array(
				'box' => array( 'type' => 'box', 'label' => esc_html__( 'Headline Box', 'techoven-aew' ), 'selector' => '.toaew-tfx', 'width' => true ),
				'static' => array( 'type' => 'text', 'label' => esc_html__( 'Static Text', 'techoven-aew' ), 'selector' => '.toaew-tfx__static' ),
				'dynamic' => array( 'type' => 'text', 'label' => esc_html__( 'Animated Words', 'techoven-aew' ), 'selector' => '.toaew-tfx__dynamic', 'box' => true ),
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
		$effect   = toaew_css_choice( $settings['effect'] ?? 'typewriter', array( 'typewriter', 'scramble', 'reveal', 'highlight' ), 'typewriter' );
		$tag      = toaew_heading_tag( $settings['tag'] ?? 'h2', 'h2' );

		$attrs = array(
			'class'       => array( 'toaew-tfx', 'toaew-tfx--' . $effect ),
			'data-effect' => $effect,
		);

		if ( in_array( $effect, array( 'typewriter', 'scramble' ), true ) ) {
			$words = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) ( $settings['words'] ?? '' ) ) ), 'strlen' ) );
			if ( empty( $words ) ) {
				return;
			}
			$attrs['data-words'] = wp_json_encode( $words );
			$attrs['data-speed'] = (string) max( 10, min( 400, (int) ( $settings['type_speed'] ?? 70 ) ) );
			$attrs['data-hold']  = (string) max( 300, min( 10000, (int) ( $settings['hold'] ?? 1800 ) ) );
			$attrs['data-loop']  = 'yes' === ( $settings['loop'] ?? 'yes' ) ? '1' : '0';
			if ( 'typewriter' === $effect && 'yes' === ( $settings['cursor'] ?? 'yes' ) ) {
				$attrs['class'][] = 'has-cursor';
			}
			$this->add_render_attribute( 'tfx', $attrs );
			$prefix = (string) ( $settings['prefix'] ?? '' );
			$suffix = (string) ( $settings['suffix'] ?? '' );
			?>
			<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'tfx' ); ?>>
				<span class="toaew-tfx__sr"><?php echo esc_html( trim( $prefix . ' ' . implode( ', ', $words ) . ' ' . $suffix ) ); ?></span>
				<span aria-hidden="true">
					<?php if ( '' !== $prefix ) : ?>
						<span class="toaew-tfx__static"><?php echo esc_html( $prefix ); ?></span>
					<?php endif; ?>
					<span class="toaew-tfx__dynamic"><span class="toaew-tfx__word"><?php echo esc_html( $words[0] ); ?></span></span>
					<?php if ( '' !== $suffix ) : ?>
						<span class="toaew-tfx__static"><?php echo esc_html( $suffix ); ?></span>
					<?php endif; ?>
				</span>
			</<?php echo esc_attr( $tag ); ?>>
			<?php
			return;
		}

		$text = (string) ( $settings['text'] ?? '' );
		if ( '' === trim( $text ) ) {
			return;
		}

		if ( 'reveal' === $effect ) {
			$attrs['class'][]      = 'toaew-tfx--' . toaew_css_choice( $settings['reveal_style'] ?? 'up', array( 'up', 'fade', 'blur', 'mask' ), 'up' );
			$attrs['data-split']   = toaew_css_choice( $settings['split'] ?? 'words', array( 'words', 'letters' ), 'words' );
			$attrs['data-stagger'] = (string) max( 0, min( 500, (int) ( $settings['stagger'] ?? 60 ) ) );
			$plain                 = str_replace( array( '{', '}' ), '', $text );
			$this->add_render_attribute( 'tfx', $attrs );
			?>
			<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'tfx' ); ?>>
				<span class="toaew-tfx__sr"><?php echo esc_html( $plain ); ?></span>
				<span class="toaew-tfx__split" aria-hidden="true"><?php echo esc_html( $plain ); ?></span>
			</<?php echo esc_attr( $tag ); ?>>
			<?php
			return;
		}

		// Highlight.
		$attrs['class'][] = 'toaew-tfx--mark-' . toaew_css_choice( $settings['mark'] ?? 'marker', array( 'marker', 'underline', 'circle', 'strike' ), 'marker' );
		$this->add_render_attribute( 'tfx', $attrs );
		$html = preg_replace(
			'/\{([^{}]+)\}/',
			'<span class="toaew-tfx__mark"><span class="toaew-tfx__mark-text">$1</span><svg class="toaew-tfx__mark-svg" viewBox="0 0 200 60" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path pathLength="1" d="M8 34C40 6 150 0 188 22C214 38 170 58 96 56C36 54 -4 40 22 18"/></svg></span>',
			esc_html( $text )
		);
		?>
		<<?php echo esc_attr( $tag ); ?> <?php $this->print_render_attribute_string( 'tfx' ); ?>><?php echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Text escaped with esc_html() before the static markup is inserted. ?></<?php echo esc_attr( $tag ); ?>>
		<?php
	}
}
