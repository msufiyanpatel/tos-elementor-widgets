<?php
/**
 * Minimal posts / WP_Query / taxonomy stubs for the dynamic widgets.
 *
 * Twelve fake posts (ids 101–112) in two categories; WP_Query supports the
 * arguments the query engine produces (paging, offset, post__in,
 * post__not_in, s, fields => ids, category slug tax_query).
 *
 * @package TOAEW\Tests
 */

// Command line only: never executable through a web request.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

$GLOBALS['toaew_test_posts'] = array();
for ( $toaew_i = 1; $toaew_i <= 12; $toaew_i++ ) {
	$GLOBALS['toaew_test_posts'][ 100 + $toaew_i ] = array(
		'title'   => 'Post <' . $toaew_i . '> & title',
		'content' => str_repeat( 'Word ', 440 ) . '[gallery]',
		'excerpt' => 'Excerpt of post ' . $toaew_i,
		'date'    => sprintf( '2026-%02d-10', $toaew_i ),
		'thumb'   => 0 === $toaew_i % 4 ? 0 : 900 + $toaew_i,
		'cat'     => 0 === $toaew_i % 2 ? 'design' : 'news',
		'meta'    => array(
			'role'   => 'CEO, Acme ' . $toaew_i,
			'rating' => (string) ( 3 + $toaew_i % 3 ),
		),
	);
}
unset( $toaew_i );

/**
 * WP_Query stub.
 */
class WP_Query {
	public $posts         = array();
	public $found_posts   = 0;
	public $max_num_pages = 0;
	public $query_vars    = array();
	private $index        = -1;

	public function __construct( $args = array() ) {
		$this->query_vars          = $args;
		$GLOBALS['toaew_last_query'] = $args;
		$ids = array_keys( $GLOBALS['toaew_test_posts'] );
		if ( ! empty( $args['post__in'] ) ) {
			$ids = array_values( array_filter( array_map( 'intval', $args['post__in'] ), function ( $id ) {
				return isset( $GLOBALS['toaew_test_posts'][ $id ] );
			} ) );
		}
		if ( ! empty( $args['post__not_in'] ) ) {
			$ids = array_values( array_diff( $ids, $args['post__not_in'] ) );
		}
		if ( ! empty( $args['s'] ) ) {
			$ids = array_values( array_filter( $ids, function ( $id ) use ( $args ) {
				return false !== stripos( $GLOBALS['toaew_test_posts'][ $id ]['title'], $args['s'] );
			} ) );
		}
		foreach ( (array) ( $args['tax_query'] ?? array() ) as $key => $tq ) {
			if ( 'relation' === $key || 'category' !== ( $tq['taxonomy'] ?? '' ) ) {
				continue;
			}
			$not = 'NOT IN' === ( $tq['operator'] ?? 'IN' );
			$ids = array_values( array_filter( $ids, function ( $id ) use ( $tq, $not ) {
				return $not !== in_array( $GLOBALS['toaew_test_posts'][ $id ]['cat'], (array) $tq['terms'], true );
			} ) );
		}
		if ( 'ASC' !== ( $args['order'] ?? 'DESC' ) && 'post__in' !== ( $args['orderby'] ?? '' ) ) {
			$ids = array_reverse( $ids );
		}
		$per    = (int) ( $args['posts_per_page'] ?? 10 );
		$per    = $per < 0 ? max( 1, count( $ids ) ) : max( 1, $per );
		$paged  = max( 1, (int) ( $args['paged'] ?? 1 ) );
		$offset = isset( $args['offset'] ) ? (int) $args['offset'] : ( $paged - 1 ) * $per;

		$this->found_posts   = count( $ids );
		$this->max_num_pages = (int) ceil( count( $ids ) / $per );
		$page                = array_slice( $ids, $offset, $per );
		$this->posts         = 'ids' === ( $args['fields'] ?? '' ) ? $page : array_map( 'get_post', $page );
	}

	public function have_posts() {
		return $this->index + 1 < count( $this->posts );
	}

	public function the_post() {
		++$this->index;
		$p               = $this->posts[ $this->index ];
		$GLOBALS['post'] = is_object( $p ) ? $p : get_post( $p );
	}

	public function is_archive() { return false; }
	public function is_search() { return false; }
	public function is_home() { return false; }
	public function get( $k ) { return $this->query_vars[ $k ] ?? ''; }
}

class WP_Error {
	public function __construct( $code = '', $message = '', $data = '' ) {}
}

function toaew_test_post( $id ) {
	return $GLOBALS['toaew_test_posts'][ (int) $id ] ?? null;
}
function get_post( $id = null ) {
	$id = null === $id ? get_the_ID() : ( is_object( $id ) ? $id->ID : (int) $id );
	$p  = toaew_test_post( $id );
	return $p ? (object) array( 'ID' => $id, 'post_title' => $p['title'], 'post_author' => 1, 'post_type' => 'post', 'post_status' => $GLOBALS['toaew_test_status'][ $id ] ?? 'publish', 'post_password' => '' ) : null;
}
function get_the_ID() { return isset( $GLOBALS['post']->ID ) ? (int) $GLOBALS['post']->ID : 0; }
function wp_reset_postdata() { unset( $GLOBALS['post'] ); }
function setup_postdata( $p ) { $GLOBALS['post'] = $p; return true; }
function get_permalink( $id = 0 ) { return 'https://example.test/?p=' . (int) $id; }
function get_post_field( $field, $id ) {
	$p   = toaew_test_post( $id );
	$map = array( 'post_content' => 'content', 'post_author' => null );
	if ( 'post_author' === $field ) { return $p ? 1 : 0; }
	return $p ? (string) $p[ $map[ $field ] ?? $field ] : '';
}
function has_post_thumbnail( $id ) { $p = toaew_test_post( $id ); return $p && $p['thumb']; }
function get_post_thumbnail_id( $id ) { $p = toaew_test_post( $id ); return $p ? (int) $p['thumb'] : 0; }
function get_the_post_thumbnail( $id, $size = 'post-thumbnail', $attr = array() ) {
	$t = get_post_thumbnail_id( $id );
	return $t ? '<img src="https://example.test/img-' . $t . '-' . $size . '.jpg" class="' . esc_attr( $attr['class'] ?? '' ) . '" alt="">' : '';
}
function wp_get_attachment_image_url( $id, $size = 'thumbnail' ) { return $id ? 'https://example.test/img-' . (int) $id . '-' . $size . '.jpg' : false; }
function wp_get_attachment_image( $id, $size = 'thumbnail', $icon = false, $attr = array() ) {
	$a = '';
	foreach ( (array) $attr as $k => $v ) { $a .= ' ' . $k . '="' . esc_attr( $v ) . '"'; }
	return $id ? '<img src="' . wp_get_attachment_image_url( $id, $size ) . '"' . $a . '>' : '';
}
function get_the_title( $id = 0 ) {
	$p = toaew_test_post( $id );
	return $p ? $p['title'] : 'Template ' . $id;
}
function get_the_excerpt( $id = 0 ) { $p = toaew_test_post( $id ); return $p ? $p['excerpt'] : ''; }
function get_the_date( $format = '', $id = 0 ) { $p = toaew_test_post( $id ); return $p ? gmdate( '' !== $format ? ( 'c' === $format ? 'c' : $format ) : 'F j, Y', strtotime( $p['date'] ) ) : ''; }
function get_the_modified_date( $format = '', $id = 0 ) { return get_the_date( $format, $id ); }
function get_the_author_meta( $field, $user = 0 ) { return 'Ada Writer'; }
function get_comments_number( $id = 0 ) { return 3; }
function get_post_meta( $id, $key = '', $single = false ) { $p = toaew_test_post( $id ); return $p['meta'][ $key ] ?? ''; }
function get_the_terms( $id, $tax ) {
	$p = toaew_test_post( $id );
	return ( $p && 'category' === $tax ) ? array( (object) array( 'term_id' => 'design' === $p['cat'] ? 2 : 1, 'name' => ucfirst( $p['cat'] ), 'slug' => $p['cat'], 'count' => 6 ) ) : false;
}
function wp_get_post_terms( $id, $tax, $args = array() ) { $t = get_the_terms( $id, $tax ); return $t ? array_map( function ( $x ) { return $x->term_id; }, $t ) : array(); }
function get_terms( $args = array() ) {
	if ( 'category' !== ( $args['taxonomy'] ?? '' ) ) { return array(); }
	return array(
		(object) array( 'term_id' => 1, 'name' => 'News', 'slug' => 'news', 'count' => 6, 'parent' => 0 ),
		(object) array( 'term_id' => 2, 'name' => 'Design & UX', 'slug' => 'design', 'count' => 6, 'parent' => 0 ),
	);
}
function taxonomy_exists( $tax ) { return in_array( $tax, array( 'category', 'post_tag' ), true ); }
function get_taxonomy( $tax ) { return taxonomy_exists( $tax ) ? (object) array( 'name' => $tax, 'public' => true, 'label' => ucfirst( $tax ), 'labels' => (object) array( 'singular_name' => ucfirst( $tax ) ) ) : false; }
function get_taxonomies( $args = array(), $output = 'names' ) {
	return array(
		'category' => (object) array( 'name' => 'category', 'label' => 'Categories' ),
		'post_tag' => (object) array( 'name' => 'post_tag', 'label' => 'Tags' ),
	);
}
function get_post_types( $args = array(), $output = 'names' ) {
	return array(
		'post' => (object) array( 'name' => 'post', 'label' => 'Posts' ),
		'page' => (object) array( 'name' => 'page', 'label' => 'Pages' ),
	);
}
function post_type_exists( $t ) { return in_array( $t, array( 'post', 'page' ), true ); }
function is_wp_error( $x ) { return $x instanceof WP_Error; }
function is_singular() { return ! empty( $GLOBALS['toaew_test_singular'] ); }
function get_queried_object_id() { return (int) ( $GLOBALS['toaew_test_queried'] ?? 0 ); }
function wp_salt( $s = 'auth' ) { return 'test-salt-' . $s; }
function sanitize_text_field( $t ) { return trim( strip_tags( (string) $t ) ); }
function sanitize_title( $t ) { return strtolower( trim( preg_replace( '/[^A-Za-z0-9]+/', '-', (string) $t ), '-' ) ); }
function wp_trim_words( $text, $num = 55, $more = '…' ) {
	$w = preg_split( '/\s+/', trim( strip_tags( (string) $text ) ), -1, PREG_SPLIT_NO_EMPTY );
	return count( $w ) > $num ? implode( ' ', array_slice( $w, 0, $num ) ) . $more : implode( ' ', $w );
}
function strip_shortcodes( $t ) { return preg_replace( '/\[[^\]]+\]/', '', (string) $t ); }
function _n( $s, $p, $n ) { return 1 === (int) $n ? $s : $p; }
function number_format_i18n( $n ) { return number_format( (float) $n ); }
function rest_url( $p = '' ) { return 'https://example.test/wp-json/' . ltrim( $p, '/' ); }
function register_rest_route() { return true; }
function rest_ensure_response( $r ) { return $r; }
function add_query_arg( $k, $v = null, $url = null ) {
	if ( is_array( $k ) ) { $url = $v; $args = $k; } else { $args = array( $k => $v ); }
	$url = (string) ( $url ?? $_SERVER['REQUEST_URI'] );
	$q   = array();
	$base = strtok( $url, '?' );
	parse_str( (string) parse_url( $url, PHP_URL_QUERY ), $q );
	foreach ( $args as $key => $val ) {
		if ( false === $val || null === $val ) { unset( $q[ $key ] ); } else { $q[ $key ] = $val; }
	}
	return $base . ( $q ? '?' . http_build_query( $q ) : '' );
}
function remove_query_arg( $k, $url = null ) { return add_query_arg( array_fill_keys( (array) $k, false ), $url ); }
function selected( $a, $b = true, $echo = true ) { $r = (string) $a === (string) $b ? ' selected="selected"' : ''; if ( $echo ) { echo $r; } return $r; }
function checked( $a, $b = true, $echo = true ) { $r = (string) $a === (string) $b ? ' checked="checked"' : ''; if ( $echo ) { echo $r; } return $r; }
function get_query_var( $k, $d = '' ) { return $d; }
function post_password_required( $p = null ) { return ! empty( $GLOBALS['toaew_test_locked'] ); }
