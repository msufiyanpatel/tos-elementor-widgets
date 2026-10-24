<?php
/**
 * Query engine for the dynamic widgets.
 *
 * - add_query_controls(): one "Query" section any widget can add (post type,
 *   current archive, related, manual picks, terms, authors, order, offset…).
 * - add_card_controls(): what a post card shows (image, badge, meta, excerpt,
 *   custom field, read more) for the built-in card designs.
 * - args(): settings (+ live filters) → WP_Query arguments.
 * - card(): one post card.
 * - REST route toaew/v1/posts: pagination / load more / filters without a
 *   page reload. Widget settings are read from the saved Elementor document
 *   (never trusted from the browser); archive context is signed.
 *
 * @package TOAEW
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Query engine.
 */
class TOAEW_Query {

	/**
	 * Hook the REST route.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_route' ) );
	}

	/**
	 * Whether option lists are needed (editor / admin / AJAX).
	 *
	 * @return bool
	 */
	private static function needs_options() {
		return ( function_exists( 'is_admin' ) && is_admin() )
			|| ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() )
			|| isset( $_GET['elementor-preview'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only context check.
	}

	/**
	 * Public post types.
	 *
	 * @return array<string, string>
	 */
	public static function post_type_options() {
		$out = array(
			'post' => esc_html__( 'Posts', 'techoven-aew' ),
			'page' => esc_html__( 'Pages', 'techoven-aew' ),
		);
		if ( self::needs_options() && function_exists( 'get_post_types' ) ) {
			foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) {
				if ( 'attachment' !== $type->name && 'elementor_library' !== $type->name && 'e-landing-page' !== $type->name ) {
					$out[ $type->name ] = $type->labels->name;
				}
			}
		}
		return $out;
	}

	/**
	 * Public taxonomies.
	 *
	 * @param bool $empty Add "none".
	 * @return array<string, string>
	 */
	public static function taxonomy_options( $empty = true ) {
		$out = $empty ? array( '' => esc_html__( '— None —', 'techoven-aew' ) ) : array();
		$out['category'] = esc_html__( 'Categories', 'techoven-aew' );
		$out['post_tag'] = esc_html__( 'Tags', 'techoven-aew' );
		if ( self::needs_options() && function_exists( 'get_taxonomies' ) ) {
			foreach ( get_taxonomies( array( 'public' => true ), 'objects' ) as $tax ) {
				if ( 'post_format' !== $tax->name ) {
					$object  = implode( ', ', (array) $tax->object_type );
					$out[ $tax->name ] = $tax->labels->name . ( $object ? ' (' . $object . ')' : '' );
				}
			}
		}
		return $out;
	}

	/**
	 * Add the "Query" section.
	 *
	 * @param object $w         Widget.
	 * @param string $p         Control prefix.
	 * @param array  $condition Section condition.
	 * @param int    $per_page  Default posts per page.
	 * @return void
	 */
	public static function add_query_controls( $w, $p = 'q_', array $condition = array(), $per_page = 9 ) {
		$section = array(
			'label' => esc_html__( 'Query', 'techoven-aew' ),
		);
		if ( $condition ) {
			$section['condition'] = $condition;
		}
		$w->start_controls_section( $p . 'section', $section );

		$w->add_control(
			$p . 'source',
			array(
				'label'   => esc_html__( 'Show', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'type',
				'options' => array(
					'type'    => esc_html__( 'Posts of a type', 'techoven-aew' ),
					'current' => esc_html__( 'Current archive / search results', 'techoven-aew' ),
					'related' => esc_html__( 'Related to the current post', 'techoven-aew' ),
					'manual'  => esc_html__( 'Hand-picked posts', 'techoven-aew' ),
				),
			)
		);

		$w->add_control(
			$p . 'post_type',
			array(
				'label'     => esc_html__( 'Post Type', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'post',
				'options'   => self::post_type_options(),
				'condition' => array( $p . 'source' => array( 'type', 'related', 'manual' ) ),
			)
		);

		$w->add_control(
			$p . 'ids',
			array(
				'label'       => esc_html__( 'Post IDs', 'techoven-aew' ),
				'description' => esc_html__( 'Comma separated, in the order to show them.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => '12, 45, 7',
				'condition'   => array( $p . 'source' => 'manual' ),
			)
		);

		$w->add_control(
			$p . 'taxonomy',
			array(
				'label'       => esc_html__( 'Filter By Taxonomy', 'techoven-aew' ),
				'description' => esc_html__( 'Related posts: shares terms in this taxonomy.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => '',
				'options'     => self::taxonomy_options(),
				'condition'   => array( $p . 'source' => array( 'type', 'related' ) ),
			)
		);

		$w->add_control(
			$p . 'terms',
			array(
				'label'       => esc_html__( 'Only These Terms', 'techoven-aew' ),
				'description' => esc_html__( 'Slugs, comma separated. Empty = all.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'placeholder' => 'news, guides',
				'condition'   => array(
					$p . 'source'    => 'type',
					$p . 'taxonomy!' => '',
				),
			)
		);

		$w->add_control(
			$p . 'exclude_terms',
			array(
				'label'     => esc_html__( 'Exclude Terms', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array(
					$p . 'source'    => 'type',
					$p . 'taxonomy!' => '',
				),
			)
		);

		$w->add_control(
			$p . 'authors',
			array(
				'label'       => esc_html__( 'Only These Authors', 'techoven-aew' ),
				'description' => esc_html__( 'User IDs, comma separated.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array( $p . 'source' => 'type' ),
			)
		);

		$w->add_control(
			$p . 'exclude_ids',
			array(
				'label'     => esc_html__( 'Exclude Post IDs', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array( $p . 'source!' => 'manual' ),
			)
		);

		$w->add_control(
			$p . 'exclude_current',
			array(
				'label'        => esc_html__( 'Exclude The Current Post', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( $p . 'source' => array( 'type', 'related' ) ),
			)
		);

		$w->add_control(
			$p . 'orderby',
			array(
				'label'     => esc_html__( 'Order By', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'date',
				'options'   => array(
					'date'          => esc_html__( 'Date', 'techoven-aew' ),
					'modified'      => esc_html__( 'Last updated', 'techoven-aew' ),
					'title'         => esc_html__( 'Title', 'techoven-aew' ),
					'comment_count' => esc_html__( 'Most commented', 'techoven-aew' ),
					'menu_order'    => esc_html__( 'Menu order', 'techoven-aew' ),
					'rand'          => esc_html__( 'Random', 'techoven-aew' ),
					'meta_value'    => esc_html__( 'Custom field (text)', 'techoven-aew' ),
					'meta_value_num' => esc_html__( 'Custom field (number)', 'techoven-aew' ),
				),
				'separator' => 'before',
				'condition' => array( $p . 'source!' => array( 'current', 'manual' ) ),
			)
		);

		$w->add_control(
			$p . 'order_key',
			array(
				'label'     => esc_html__( 'Custom Field Key', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array( $p . 'orderby' => array( 'meta_value', 'meta_value_num' ) ),
			)
		);

		$w->add_control(
			$p . 'order',
			array(
				'label'     => esc_html__( 'Order', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => array(
					'DESC' => esc_html__( 'Newest / highest first', 'techoven-aew' ),
					'ASC'  => esc_html__( 'Oldest / lowest first', 'techoven-aew' ),
				),
				'condition' => array( $p . 'source!' => array( 'current', 'manual' ) ),
			)
		);

		$w->add_control(
			$p . 'per_page',
			array(
				'label'       => esc_html__( 'Posts Per Page', 'techoven-aew' ),
				'description' => esc_html__( 'Current archive: empty = the site\'s setting.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => $per_page,
				'min'         => 1,
				'max'         => 100,
			)
		);

		$w->add_control(
			$p . 'offset',
			array(
				'label'     => esc_html__( 'Skip First', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::NUMBER,
				'default'   => 0,
				'min'       => 0,
				'max'       => 50,
				'condition' => array( $p . 'source' => 'type' ),
			)
		);

		$w->add_control(
			$p . 'sticky',
			array(
				'label'        => esc_html__( 'Sticky Posts First', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'condition'    => array(
					$p . 'source'    => 'type',
					$p . 'post_type' => 'post',
				),
			)
		);

		$w->add_control(
			$p . 'empty',
			array(
				'label'     => esc_html__( 'Nothing Found Message', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => esc_html__( 'Nothing found. Try another filter.', 'techoven-aew' ),
				'separator' => 'before',
			)
		);

		$w->end_controls_section();
	}

	/**
	 * Add the "Card" content section (built-in card designs).
	 *
	 * @param object $w Widget.
	 * @param string $p Prefix.
	 * @return void
	 */
	public static function add_card_controls( $w, $p = 'c_' ) {
		$w->start_controls_section( $p . 'section', array( 'label' => esc_html__( 'Card', 'techoven-aew' ) ) );

		$w->add_control(
			$p . 'design',
			array(
				'label'   => esc_html__( 'Card Design', 'techoven-aew' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'classic',
				'options' => array(
					'classic'  => esc_html__( 'Classic (image, then text)', 'techoven-aew' ),
					'overlay'  => esc_html__( 'Overlay (text on the image)', 'techoven-aew' ),
					'side'     => esc_html__( 'Side (image beside text)', 'techoven-aew' ),
					'minimal'  => esc_html__( 'Minimal (no image)', 'techoven-aew' ),
					'reveal'   => esc_html__( 'Reveal (details slide up on hover)', 'techoven-aew' ),
					'template' => esc_html__( 'My Elementor template', 'techoven-aew' ),
				),
			)
		);

		$w->add_control(
			$p . 'template',
			array(
				'label'       => esc_html__( 'Card Template', 'techoven-aew' ),
				'description' => esc_html__( 'A saved Elementor template; use dynamic tags (post title, image…) in it.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'condition'   => array( $p . 'design' => 'template' ),
			)
		);

		$no_tpl = array( $p . 'design!' => 'template' );

		$w->add_control(
			$p . 'image',
			array(
				'label'        => esc_html__( 'Featured Image', 'techoven-aew' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( $p . 'design!' => array( 'template', 'minimal' ) ),
			)
		);

		$w->add_control(
			$p . 'image_size',
			array(
				'label'     => esc_html__( 'Image Size', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'medium_large',
				'options'   => array(
					'medium'       => esc_html__( 'Medium', 'techoven-aew' ),
					'medium_large' => esc_html__( 'Medium large', 'techoven-aew' ),
					'large'        => esc_html__( 'Large', 'techoven-aew' ),
					'full'         => esc_html__( 'Full', 'techoven-aew' ),
				),
				'condition' => array(
					$p . 'image'   => 'yes',
					$p . 'design!' => array( 'template', 'minimal' ),
				),
			)
		);

		$w->add_responsive_control(
			$p . 'ratio',
			array(
				'label'     => esc_html__( 'Image Shape', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '0.66',
				'options'   => array(
					'0.5625' => '16:9',
					'0.66'   => '3:2',
					'0.75'   => '4:3',
					'1'      => '1:1',
					'1.25'   => '4:5',
					'1.5'    => '2:3',
				),
				'selectors' => array( '{{WRAPPER}} .toaew-pc' => '--pc-ratio: {{VALUE}};' ),
				'condition' => $no_tpl,
			)
		);

		$w->add_control(
			$p . 'badge_tax',
			array(
				'label'     => esc_html__( 'Category Badge From', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'category',
				'options'   => self::taxonomy_options(),
				'separator' => 'before',
				'condition' => $no_tpl,
			)
		);

		$w->add_control(
			$p . 'title_tag',
			array(
				'label'     => esc_html__( 'Title Tag', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'h3',
				'options'   => toaew_heading_tag_options(),
				'condition' => $no_tpl,
			)
		);

		$w->add_control(
			$p . 'meta',
			array(
				'label'       => esc_html__( 'Meta', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'default'     => array( 'date', 'reading' ),
				'options'     => array(
					'date'     => esc_html__( 'Date', 'techoven-aew' ),
					'author'   => esc_html__( 'Author', 'techoven-aew' ),
					'reading'  => esc_html__( 'Reading time', 'techoven-aew' ),
					'comments' => esc_html__( 'Comments', 'techoven-aew' ),
					'modified' => esc_html__( 'Last updated', 'techoven-aew' ),
				),
				'label_block' => true,
				'condition'   => $no_tpl,
			)
		);

		$w->add_control(
			$p . 'excerpt',
			array(
				'label'       => esc_html__( 'Excerpt Length (words)', 'techoven-aew' ),
				'description' => esc_html__( '0 = no excerpt.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::NUMBER,
				'default'     => 18,
				'min'         => 0,
				'max'         => 120,
				'condition'   => $no_tpl,
			)
		);

		$w->add_control(
			$p . 'field',
			array(
				'label'       => esc_html__( 'Custom Field To Show', 'techoven-aew' ),
				'description' => esc_html__( 'Meta key, e.g. price or location. Works with ACF / JetEngine / Meta Box fields.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => $no_tpl,
			)
		);

		$w->add_control(
			$p . 'field_label',
			array(
				'label'     => esc_html__( 'Custom Field Label', 'techoven-aew' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'condition' => array(
					$p . 'field!'  => '',
					$p . 'design!' => 'template',
				),
			)
		);

		$w->add_control(
			$p . 'more',
			array(
				'label'       => esc_html__( '"Read More" Text', 'techoven-aew' ),
				'description' => esc_html__( 'Empty = the whole card is the link.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Read more', 'techoven-aew' ),
				'condition'   => $no_tpl,
			)
		);

		$w->end_controls_section();
	}

	/* ------------------------------------------------------------------
	 * Query arguments
	 * ------------------------------------------------------------------ */

	/**
	 * Comma list → array.
	 *
	 * @param string $value     Raw.
	 * @param string $sanitizer absint|sanitize_title.
	 * @return array
	 */
	private static function csv( $value, $sanitizer ) {
		$out = array();
		foreach ( explode( ',', (string) $value ) as $part ) {
			$part = trim( $part );
			if ( '' !== $part ) {
				$clean = call_user_func( $sanitizer, $part );
				if ( $clean ) {
					$out[] = $clean;
				}
			}
		}
		return array_values( array_unique( $out ) );
	}

	/**
	 * Sort keys offered by the filter bar.
	 *
	 * @return array<string, array{0:string,1:string,2:string}> key => [label, orderby, order]
	 */
	public static function sorts() {
		return array(
			'newest'   => array( __( 'Newest', 'techoven-aew' ), 'date', 'DESC' ),
			'oldest'   => array( __( 'Oldest', 'techoven-aew' ), 'date', 'ASC' ),
			'az'       => array( __( 'Title A–Z', 'techoven-aew' ), 'title', 'ASC' ),
			'za'       => array( __( 'Title Z–A', 'techoven-aew' ), 'title', 'DESC' ),
			'popular'  => array( __( 'Most commented', 'techoven-aew' ), 'comment_count', 'DESC' ),
			'updated'  => array( __( 'Recently updated', 'techoven-aew' ), 'modified', 'DESC' ),
		);
	}

	/**
	 * Clean filter state (from the URL or a REST request).
	 *
	 * @param mixed $raw Raw state: tax => [taxonomy => slugs], s, sort.
	 * @return array{tax:array<string,string[]>,s:string,sort:string}
	 */
	public static function clean_state( $raw ) {
		$state = array(
			'tax'  => array(),
			's'    => '',
			'sort' => '',
		);
		if ( ! is_array( $raw ) ) {
			return $state;
		}
		foreach ( (array) ( $raw['tax'] ?? array() ) as $tax => $slugs ) {
			$tax = sanitize_key( (string) $tax );
			if ( '' === $tax || ! taxonomy_exists( $tax ) ) {
				continue;
			}
			$object = get_taxonomy( $tax );
			if ( ! $object || empty( $object->public ) ) {
				continue;
			}
			$list = array_slice( self::csv( is_array( $slugs ) ? implode( ',', $slugs ) : (string) $slugs, 'sanitize_title' ), 0, 20 );
			if ( $list ) {
				$state['tax'][ $tax ] = $list;
			}
		}
		$state['s']    = substr( sanitize_text_field( (string) ( $raw['s'] ?? '' ) ), 0, 100 );
		$sort          = sanitize_key( (string) ( $raw['sort'] ?? '' ) );
		$state['sort'] = isset( self::sorts()[ $sort ] ) ? $sort : '';
		return $state;
	}

	/**
	 * Filter state from the page URL for a filter group (shareable links,
	 * and the first render matches what the filter bar shows).
	 *
	 * @param string $group Group ID.
	 * @return array
	 */
	public static function state_from_request( $group ) {
		$group = sanitize_key( (string) $group );
		if ( '' === $group ) {
			return self::clean_state( array() );
		}
		$raw    = array( 'tax' => array() );
		$prefix = 'tf_' . $group . '_';
		foreach ( $_GET as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public, read-only filters; sanitised in clean_state().
			$key = (string) $key;
			if ( 0 === strpos( $key, $prefix ) && is_string( $value ) ) {
				$raw['tax'][ substr( $key, strlen( $prefix ) ) ] = wp_unslash( $value );
			}
		}
		$raw['s']    = isset( $_GET[ 'ts_' . $group ] ) ? wp_unslash( (string) $_GET[ 'ts_' . $group ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised in clean_state().
		$raw['sort'] = isset( $_GET[ 'to_' . $group ] ) ? wp_unslash( (string) $_GET[ 'to_' . $group ] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised in clean_state().
		return self::clean_state( $raw );
	}

	/**
	 * The current page's query context (archive vars + current post).
	 *
	 * @return array<string, mixed>
	 */
	public static function current_context() {
		global $wp_query;
		$ctx = array( 'post' => function_exists( 'get_queried_object_id' ) ? (int) get_queried_object_id() : 0 );
		if ( isset( $wp_query ) && is_object( $wp_query ) && ( $wp_query->is_archive() || $wp_query->is_search() || $wp_query->is_home() ) ) {
			foreach ( array( 'post_type', 'cat', 'category_name', 'tag', 'tag_id', 'taxonomy', 'term', 'author', 'author_name', 's', 'year', 'monthnum', 'day' ) as $var ) {
				$value = $wp_query->get( $var );
				if ( '' !== $value && null !== $value && array() !== $value ) {
					$ctx['vars'][ $var ] = $value;
				}
			}
			$ctx['archive'] = 1;
		}
		return $ctx;
	}

	/**
	 * Signed context string for AJAX requests (cannot be tampered with).
	 *
	 * @param array $ctx Context.
	 * @return string
	 */
	public static function sign( array $ctx ) {
		$json = (string) wp_json_encode( $ctx );
		return base64_encode( $json ) . '.' . hash_hmac( 'sha256', $json, wp_salt( 'nonce' ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- Transport encoding of a signed value.
	}

	/**
	 * Verify a signed context string.
	 *
	 * @param string $signed Signed string.
	 * @return array
	 */
	public static function verify( $signed ) {
		$parts = explode( '.', (string) $signed, 2 );
		if ( 2 !== count( $parts ) ) {
			return array();
		}
		$json = base64_decode( $parts[0], true ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode -- Transport encoding of a signed value.
		if ( false === $json || ! hash_equals( hash_hmac( 'sha256', $json, wp_salt( 'nonce' ) ), $parts[1] ) ) {
			return array();
		}
		$ctx = json_decode( $json, true );
		return is_array( $ctx ) ? $ctx : array();
	}

	/**
	 * Settings + filters → WP_Query arguments.
	 *
	 * @param array $s     Widget settings.
	 * @param string $p    Prefix.
	 * @param array $state Clean filter state.
	 * @param int   $page  Page.
	 * @param array $ctx   Context (current_context() or verified).
	 * @return array
	 */
	public static function args( array $s, $p, array $state, $page, array $ctx ) {
		$source   = (string) ( $s[ $p . 'source' ] ?? 'type' );
		$per_page = max( 1, min( 100, (int) ( $s[ $p . 'per_page' ] ?? 9 ) ) );
		$page     = max( 1, min( 1000, (int) $page ) );
		$type     = sanitize_key( (string) ( $s[ $p . 'post_type' ] ?? 'post' ) );
		$type     = post_type_exists( $type ) ? $type : 'post';
		$current  = (int) ( $ctx['post'] ?? 0 );

		$args = array(
			'post_type'           => $type,
			'post_status'         => 'publish',
			'posts_per_page'      => $per_page,
			'paged'               => $page,
			'ignore_sticky_posts' => true,
			'tax_query'           => array(), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Needed for filtering.
		);

		if ( 'current' === $source ) {
			if ( ! empty( $ctx['vars'] ) && is_array( $ctx['vars'] ) ) {
				$args = array_merge( $args, $ctx['vars'] );
			}
			if ( empty( $s[ $p . 'per_page' ] ) ) {
				$args['posts_per_page'] = (int) get_option( 'posts_per_page', 10 );
			}
			if ( empty( $args['post_type'] ) || 'post' === $type && empty( $ctx['vars']['post_type'] ) ) {
				$args['post_type'] = empty( $ctx['vars']['post_type'] ) ? ( ! empty( $ctx['vars']['s'] ) ? 'any' : 'post' ) : $ctx['vars']['post_type'];
			}
		} elseif ( 'manual' === $source ) {
			$ids                    = self::csv( $s[ $p . 'ids' ] ?? '', 'absint' );
			$args['post_type']      = 'any';
			$args['post__in']       = $ids ? $ids : array( 0 );
			$args['orderby']        = 'post__in';
			$args['posts_per_page'] = max( 1, count( $ids ) );
		} elseif ( 'related' === $source ) {
			$tax   = sanitize_key( (string) ( $s[ $p . 'taxonomy' ] ?? '' ) );
			$tax   = '' !== $tax ? $tax : 'category';
			$terms = $current ? wp_get_post_terms( $current, $tax, array( 'fields' => 'ids' ) ) : array();
			if ( ! is_wp_error( $terms ) && $terms ) {
				$args['tax_query'][] = array(
					'taxonomy' => $tax,
					'field'    => 'term_id',
					'terms'    => array_map( 'intval', $terms ),
				);
			}
			if ( $current && 'yes' === ( $s[ $p . 'exclude_current' ] ?? 'yes' ) ) {
				$args['post__not_in'] = array( $current );
			}
		} else {
			$tax = sanitize_key( (string) ( $s[ $p . 'taxonomy' ] ?? '' ) );
			if ( '' !== $tax && taxonomy_exists( $tax ) ) {
				$in  = self::csv( $s[ $p . 'terms' ] ?? '', 'sanitize_title' );
				$out = self::csv( $s[ $p . 'exclude_terms' ] ?? '', 'sanitize_title' );
				if ( $in ) {
					$args['tax_query'][] = array(
						'taxonomy' => $tax,
						'field'    => 'slug',
						'terms'    => $in,
					);
				}
				if ( $out ) {
					$args['tax_query'][] = array(
						'taxonomy' => $tax,
						'field'    => 'slug',
						'terms'    => $out,
						'operator' => 'NOT IN',
					);
				}
			}
			$authors = self::csv( $s[ $p . 'authors' ] ?? '', 'absint' );
			if ( $authors ) {
				$args['author__in'] = $authors;
			}
			$offset = max( 0, (int) ( $s[ $p . 'offset' ] ?? 0 ) );
			if ( $offset ) {
				$args['offset'] = $offset + ( $page - 1 ) * $per_page;
			}
			if ( 'yes' === ( $s[ $p . 'sticky' ] ?? '' ) ) {
				$args['ignore_sticky_posts'] = false;
			}
			if ( $current && 'yes' === ( $s[ $p . 'exclude_current' ] ?? 'yes' ) ) {
				$args['post__not_in'] = array( $current );
			}
		}

		if ( 'manual' !== $source ) {
			$exclude = self::csv( $s[ $p . 'exclude_ids' ] ?? '', 'absint' );
			if ( $exclude ) {
				$args['post__not_in'] = array_merge( $args['post__not_in'] ?? array(), $exclude );
			}
		}

		if ( 'current' !== $source && 'manual' !== $source ) {
			$orderby = sanitize_key( (string) ( $s[ $p . 'orderby' ] ?? 'date' ) );
			$args['orderby'] = in_array( $orderby, array( 'date', 'modified', 'title', 'comment_count', 'menu_order', 'rand', 'meta_value', 'meta_value_num' ), true ) ? $orderby : 'date';
			$args['order']   = 'ASC' === ( $s[ $p . 'order' ] ?? 'DESC' ) ? 'ASC' : 'DESC';
			if ( 0 === strpos( $args['orderby'], 'meta_value' ) ) {
				$args['meta_key'] = sanitize_text_field( (string) ( $s[ $p . 'order_key' ] ?? '' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Chosen by the site owner.
			}
		}

		// Live filters.
		foreach ( $state['tax'] as $tax => $slugs ) {
			$args['tax_query'][] = array(
				'taxonomy' => $tax,
				'field'    => 'slug',
				'terms'    => $slugs,
			);
		}
		if ( '' !== $state['s'] ) {
			$args['s'] = $state['s'];
		}
		if ( '' !== $state['sort'] ) {
			$sort            = self::sorts()[ $state['sort'] ];
			$args['orderby'] = $sort[1];
			$args['order']   = $sort[2];
			unset( $args['meta_key'] );
		}

		if ( count( $args['tax_query'] ) > 1 ) {
			$args['tax_query']['relation'] = 'AND';
		} elseif ( empty( $args['tax_query'] ) ) {
			unset( $args['tax_query'] );
		}

		return $args;
	}

	/* ------------------------------------------------------------------
	 * Cards
	 * ------------------------------------------------------------------ */

	/**
	 * Reading time in minutes.
	 *
	 * @param int $post_id Post.
	 * @return int
	 */
	public static function reading_minutes( $post_id ) {
		$words = str_word_count( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) ) );
		return max( 1, (int) ceil( $words / 220 ) );
	}

	/**
	 * Custom field value (ACF-aware).
	 *
	 * @param int    $post_id Post.
	 * @param string $key     Meta key.
	 * @return string
	 */
	public static function field( $post_id, $key ) {
		$key = sanitize_text_field( (string) $key );
		if ( '' === $key ) {
			return '';
		}
		$value = function_exists( 'get_field' ) ? get_field( $key, $post_id ) : get_post_meta( $post_id, $key, true );
		if ( is_array( $value ) ) {
			$value = implode( ', ', array_filter( array_map( 'strval', array_filter( $value, 'is_scalar' ) ) ) );
		}
		return is_scalar( $value ) ? wp_strip_all_tags( (string) $value ) : '';
	}

	/**
	 * First term name in a taxonomy.
	 *
	 * @param int    $post_id Post.
	 * @param string $tax     Taxonomy.
	 * @return string
	 */
	public static function first_term( $post_id, $tax ) {
		if ( '' === (string) $tax || ! taxonomy_exists( $tax ) ) {
			return '';
		}
		$terms = get_the_terms( $post_id, $tax );
		return ( $terms && ! is_wp_error( $terms ) ) ? (string) $terms[0]->name : '';
	}

	/**
	 * One post card.
	 *
	 * @param int    $post_id Post.
	 * @param array  $s       Widget settings.
	 * @param string $p       Card prefix.
	 * @param string $extra   Extra card classes.
	 * @return string
	 */
	public static function card( $post_id, array $s, $p = 'c_', $extra = '' ) {
		$design = (string) ( $s[ $p . 'design' ] ?? 'classic' );
		$design = in_array( $design, array( 'classic', 'overlay', 'side', 'minimal', 'reveal', 'template' ), true ) ? $design : 'classic';
		$url    = get_permalink( $post_id );
		$title  = get_the_title( $post_id );

		if ( 'template' === $design ) {
			$tpl = absint( $s[ $p . 'template' ] ?? 0 );
			if ( $tpl && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->frontend ) ) {
				global $post;
				$saved = $post;
				$post  = get_post( $post_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Card templates need the post context; restored below.
				setup_postdata( $post );
				$html = '<article class="toaew-pc toaew-pc--template ' . esc_attr( $extra ) . '">' . \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $tpl, true ) . '</article>';
				$post = $saved; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restoring.
				wp_reset_postdata();
				return $html;
			}
			$design = 'classic';
		}

		$tag     = toaew_heading_tag( $s[ $p . 'title_tag' ] ?? 'h3', 'h3' );
		$image   = '';
		$show_im = 'minimal' !== $design && 'yes' === ( $s[ $p . 'image' ] ?? 'yes' );
		if ( $show_im && has_post_thumbnail( $post_id ) ) {
			$size  = toaew_css_choice( $s[ $p . 'image_size' ] ?? 'medium_large', array( 'medium', 'medium_large', 'large', 'full' ), 'medium_large' );
			$image = get_the_post_thumbnail( $post_id, $size, array( 'class' => 'toaew-pc__img-el', 'loading' => 'lazy', 'alt' => '' ) );
		}
		$badge = self::first_term( $post_id, (string) ( $s[ $p . 'badge_tax' ] ?? 'category' ) );

		$meta = array();
		foreach ( (array) ( $s[ $p . 'meta' ] ?? array( 'date', 'reading' ) ) as $item ) {
			switch ( $item ) {
				case 'date':
					$meta[] = '<time datetime="' . esc_attr( get_the_date( 'c', $post_id ) ) . '">' . esc_html( get_the_date( '', $post_id ) ) . '</time>';
					break;
				case 'modified':
					/* translators: %s: date. */
					$meta[] = esc_html( sprintf( __( 'Updated %s', 'techoven-aew' ), get_the_modified_date( '', $post_id ) ) );
					break;
				case 'author':
					$meta[] = esc_html( get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ) );
					break;
				case 'reading':
					/* translators: %d: minutes. */
					$meta[] = esc_html( sprintf( __( '%d min read', 'techoven-aew' ), self::reading_minutes( $post_id ) ) );
					break;
				case 'comments':
					$n = (int) get_comments_number( $post_id );
					/* translators: %d: comments. */
					$meta[] = esc_html( sprintf( _n( '%d comment', '%d comments', $n, 'techoven-aew' ), $n ) );
					break;
			}
		}

		$words   = max( 0, (int) ( $s[ $p . 'excerpt' ] ?? 18 ) );
		$excerpt = $words ? wp_trim_words( get_the_excerpt( $post_id ), $words, '…' ) : '';
		$field   = self::field( $post_id, (string) ( $s[ $p . 'field' ] ?? '' ) );
		$more    = trim( (string) ( $s[ $p . 'more' ] ?? '' ) );

		$html  = '<article class="toaew-pc toaew-pc--' . esc_attr( $design ) . ( '' !== $image ? ' has-image' : '' ) . ' ' . esc_attr( $extra ) . '">';
		if ( '' !== $image ) {
			$html .= '<a class="toaew-pc__media" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . $image . '</a>';
		}
		$html .= '<div class="toaew-pc__body">';
		if ( '' !== $badge ) {
			$html .= '<span class="toaew-pc__badge">' . esc_html( $badge ) . '</span>';
		}
		$html .= '<' . $tag . ' class="toaew-pc__title"><a class="toaew-pc__link" href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a></' . $tag . '>';
		if ( $meta ) {
			$html .= '<div class="toaew-pc__meta">' . implode( '<span class="toaew-pc__dot" aria-hidden="true">·</span>', $meta ) . '</div>';
		}
		if ( '' !== $excerpt ) {
			$html .= '<p class="toaew-pc__excerpt">' . esc_html( $excerpt ) . '</p>';
		}
		if ( '' !== $field ) {
			$label = trim( (string) ( $s[ $p . 'field_label' ] ?? '' ) );
			$html .= '<p class="toaew-pc__field">' . ( '' !== $label ? '<span>' . esc_html( $label ) . '</span> ' : '' ) . esc_html( $field ) . '</p>';
		}
		if ( '' !== $more ) {
			$html .= '<span class="toaew-pc__more" aria-hidden="true">' . esc_html( $more ) . '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>';
		}
		$html .= '</div></article>';

		return $html;
	}

	/* ------------------------------------------------------------------
	 * REST
	 * ------------------------------------------------------------------ */

	/**
	 * Register toaew/v1/posts.
	 *
	 * @return void
	 */
	public static function register_route() {
		register_rest_route(
			'toaew/v1',
			'/posts',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => array( __CLASS__, 'rest' ),
				'args'                => array(
					'doc'   => array( 'type' => 'integer', 'required' => true ),
					'el'    => array( 'type' => 'string', 'required' => true ),
					'page'  => array( 'type' => 'integer', 'default' => 1 ),
					'state' => array( 'type' => 'string', 'default' => '' ),
					'ctx'   => array( 'type' => 'string', 'default' => '' ),
				),
			)
		);
	}

	/**
	 * Find an element's data in Elementor element data.
	 *
	 * @param array  $elements Elements.
	 * @param string $id       Element ID.
	 * @return array|null
	 */
	private static function find_element( array $elements, $id ) {
		foreach ( $elements as $element ) {
			if ( isset( $element['id'] ) && $element['id'] === $id ) {
				return $element;
			}
			if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
				$found = self::find_element( $element['elements'], $id );
				if ( $found ) {
					return $found;
				}
			}
		}
		return null;
	}

	/**
	 * REST handler: render a page of a dynamic widget.
	 *
	 * @param \WP_REST_Request $request Request.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function rest( $request ) {
		$doc_id = absint( $request['doc'] );
		$el_id  = preg_replace( '/[^a-z0-9]/i', '', (string) $request['el'] );
		$post   = get_post( $doc_id );

		if ( ! $post || '' === $el_id || ! class_exists( '\Elementor\Plugin' ) ) {
			return new WP_Error( 'toaew_not_found', 'Not found', array( 'status' => 404 ) );
		}
		if ( ( 'publish' !== $post->post_status && ! current_user_can( 'read_post', $doc_id ) ) || post_password_required( $post ) ) {
			return new WP_Error( 'toaew_forbidden', 'Forbidden', array( 'status' => 403 ) );
		}

		$document = \Elementor\Plugin::$instance->documents->get( $doc_id );
		$data     = $document ? self::find_element( (array) $document->get_elements_data(), $el_id ) : null;
		if ( ! $data || ( $data['widgetType'] ?? '' ) !== 'toaew-posts-grid' ) {
			return new WP_Error( 'toaew_not_found', 'Not found', array( 'status' => 404 ) );
		}

		$widget = \Elementor\Plugin::$instance->elements_manager->create_element_instance( $data );
		if ( ! $widget || ! method_exists( $widget, 'toaew_items' ) ) {
			return new WP_Error( 'toaew_not_found', 'Not found', array( 'status' => 404 ) );
		}

		$state = self::clean_state( json_decode( (string) $request['state'], true ) );
		$ctx   = self::verify( (string) $request['ctx'] );

		return rest_ensure_response( $widget->toaew_items( (int) $request['page'], $state, $ctx ) );
	}

	/* ------------------------------------------------------------------
	 * Dynamic sources for repeater widgets
	 * ------------------------------------------------------------------ */

	/**
	 * "Content Source" switch (Manual / Posts). Call it first inside the
	 * widget's items section and give the repeater
	 * 'condition' => array( 'source' => 'manual' ).
	 *
	 * @param \Elementor\Widget_Base $w Widget.
	 * @return void
	 */
	public static function add_source_control( $w ) {
		$w->add_control(
			'source',
			array(
				'label'       => esc_html__( 'Content Source', 'techoven-aew' ),
				'description' => esc_html__( 'Posts: fill the items from any post type, category, hand-picked posts or the current archive.', 'techoven-aew' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'manual',
				'options'     => array(
					'manual' => esc_html__( 'Manual (items below)', 'techoven-aew' ),
					'posts'  => esc_html__( 'Posts / custom post type', 'techoven-aew' ),
				),
			)
		);
	}

	/**
	 * Post IDs for a widget's query settings.
	 *
	 * @param array  $s Settings.
	 * @param string $p Prefix.
	 * @return int[]
	 */
	public static function post_ids( array $s, $p = 'q_' ) {
		$args                  = self::args( $s, $p, self::clean_state( array() ), 1, self::current_context() );
		$args['fields']        = 'ids';
		$args['no_found_rows'] = true;
		$query                 = new WP_Query( $args );
		return array_map( 'intval', (array) $query->posts );
	}

	/**
	 * Featured image as an Elementor MEDIA value.
	 *
	 * @param int $post_id Post.
	 * @return array
	 */
	public static function thumb( $post_id ) {
		$id = (int) get_post_thumbnail_id( $post_id );
		return $id ? array(
			'id'  => $id,
			'url' => (string) wp_get_attachment_image_url( $id, 'large' ),
		) : array();
	}

	/**
	 * Plain-text excerpt.
	 *
	 * @param int $post_id Post.
	 * @param int $words   Max words.
	 * @return string
	 */
	public static function excerpt( $post_id, $words = 30 ) {
		return wp_trim_words( wp_strip_all_tags( (string) get_the_excerpt( $post_id ) ), $words, '…' );
	}
}
