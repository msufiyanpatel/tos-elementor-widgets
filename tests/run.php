<?php
/**
 * TOS Design for Elementor — smoke test suite.
 *
 * Usage:  php tests/run.php
 *
 * Renders every registered widget with its default settings (and a few
 * variants) through minimal WordPress/Elementor stubs, and unit-tests the
 * security/formatting helpers. Any PHP notice or warning fails the run.
 * This does not replace testing in a real Elementor editor.
 *
 * @package TOAEW\Tests
 */

// Command line only: never executable through a web request.
if ( 'cli' !== PHP_SAPI ) {
	exit;
}

error_reporting( E_ALL );

$notices = array();
set_error_handler(
	function ( $no, $str, $file, $line ) use ( &$notices ) {
		$notices[] = "PHP[$no] $str in " . basename( $file ) . ":$line";
		return true;
	}
);

// The current URL is resolved once per request (as in WordPress).
$_SERVER['REQUEST_URI'] = '/services/design/';
$_SERVER['HTTP_HOST']   = 'example.test';

require __DIR__ . '/bootstrap/wordpress.php';
require __DIR__ . '/bootstrap/posts.php';
require __DIR__ . '/bootstrap/elementor.php';
require TOAEW_PLUGIN_DIR . 'includes/class-color-helper.php';
require TOAEW_PLUGIN_DIR . 'includes/class-assets.php';
require TOAEW_PLUGIN_DIR . 'includes/class-widget-base.php';
require TOAEW_PLUGIN_DIR . 'includes/class-plugin.php';
require TOAEW_PLUGIN_DIR . 'includes/class-query.php';

$pass = 0;
$fail = array();

/**
 * Record an assertion.
 *
 * @param string $name Test name.
 * @param bool   $ok   Result.
 * @param string $info Extra info on failure.
 */
function check( $name, $ok, $info = '' ) {
	global $pass, $fail;
	if ( $ok ) {
		++$pass;
	} else {
		$fail[] = $name . ( '' !== $info ? " — $info" : '' );
	}
}

/**
 * Render a widget class with settings.
 *
 * @param string $class    Class name.
 * @param array  $settings Settings override.
 * @return string
 */
function render_widget( $class, array $settings = array() ) {
	$widget = new $class( array( 'settings' => $settings ) );
	ob_start();
	$widget->render_public();
	return (string) ob_get_clean();
}

// ---------------------------------------------------------------------
// Helpers.
// ---------------------------------------------------------------------
check( 'css_value strips declaration injection', '' === toaew_css_value( '2px; background:url(x)' ) );
check( 'css_value strips braces/quotes', 'ab' === toaew_css_value( 'a;b' ) );
check( 'css_value keeps var()', 'var( --e-global-color-primary )' === toaew_css_value( 'var( --e-global-color-primary )' ) );
check( 'css_easing accepts cubic-bezier', 'cubic-bezier(0.2, 1, 0.3, 1)' === toaew_css_easing( 'cubic-bezier(0.2, 1, 0.3, 1)' ) );
check( 'css_easing rejects injection', 'ease' === toaew_css_easing( 'ease;color:red' ) );
check( 'css_choice whitelists', 'solid' === toaew_css_choice( 'evil', array( 'solid', 'dashed' ), 'solid' ) );
check( 'heading_tag whitelists', 'h3' === toaew_heading_tag( 'script', 'h3' ) && 'h1' === toaew_heading_tag( 'h1' ) );
check( 'class list sanitized', 'foo bar baz' === toaew_sanitize_class_list( ' foo  bar"> baz ' ) );
check( 'highlight escapes HTML', false === strpos( toaew_highlight_text( '<script>x</script> {hi}', 'hl' ), '<script>' ) );
check( 'highlight wraps braces', false !== strpos( toaew_highlight_text( 'a {b} c', 'hl' ), '<span class="hl">b</span>' ) );
check( 'toggle group sanitized', 'plans2' === toaew_toggle_group( 'Plans 2!' ) && 'billing' === toaew_toggle_group( '' ) );
check(
	'breakpoint rewrite',
	'@media (max-width: 600px){} @media (max-width: 1100px) and (min-width: 601px){}' === TOAEW_Assets::rewrite_media_queries( '@media (max-width: 767px){} @media ( max-width: 1024px ) and (min-width: 768px){}', 600, 1100 )
);

$plugin_ref = new ReflectionClass( 'TOAEW_Plugin' );
$plugin     = $plugin_ref->newInstanceWithoutConstructor();
$shortcode  = $plugin->toaew_switch_shortcode( array( 'monthly' => '$9', 'yearly' => '<b>$90</b>' ) );
check( 'switch shortcode classes', false !== strpos( $shortcode, 'toaew-billing-monthly' ) && false !== strpos( $shortcode, 'toaew-billing-yearly' ) );
check( 'switch shortcode escapes', false === strpos( $shortcode, '<b>' ) );

// ---------------------------------------------------------------------
// Widgets: every loader entry exists, instantiates and renders cleanly.
// ---------------------------------------------------------------------
$loader = file_get_contents( TOAEW_PLUGIN_DIR . 'includes/class-widget-loader.php' );
preg_match( '/\$toaew_widgets = array\((.*?)\);/s', $loader, $list );
preg_match_all( "/'(class-[a-z-]+\.php)'/", $list[1], $files );
$names = array();

foreach ( $files[1] as $file ) {
	$path = TOAEW_PLUGIN_DIR . 'widgets/' . $file;
	check( "file exists: $file", file_exists( $path ) );
	if ( ! file_exists( $path ) || 'class-scrollable-tabs.php' === $file ) {
		continue; // Scrollable Tabs needs Elementor's nested-elements runtime.
	}

	require_once $path;
	$class = 'TOAEW_Widget_' . implode( '_', array_map( 'ucfirst', explode( '-', preg_replace( '/^class-|\.php$/', '', $file ) ) ) );
	check( "class exists: $class", class_exists( $class ) );
	if ( ! class_exists( $class ) ) {
		continue;
	}

	$before = count( $notices );
	$html   = render_widget( $class );
	$widget = new $class();
	$names[] = $widget->get_name();

	check( "renders without notices: $class", count( $notices ) === $before, implode( ' | ', array_slice( $notices, $before ) ) );
	if ( 'TOAEW_Widget_Image_Sequence' !== $class ) {
		check( "renders markup: $class", strlen( trim( $html ) ) > 40 );
	}
	check( "no unescaped default script tag: $class", false === stripos( $html, '<script' ) );
}

$all_files = array_map( 'basename', glob( TOAEW_PLUGIN_DIR . 'widgets/class-*.php' ) );
check( 'every widget file is registered', array() === array_diff( $all_files, $files[1] ), implode( ',', array_diff( $all_files, $files[1] ) ) );
check( 'widget names unique', count( $names ) === count( array_unique( $names ) ) );

// ---------------------------------------------------------------------
// Variants / regressions.
// ---------------------------------------------------------------------
$html = render_widget( 'TOAEW_Widget_Animated_Button_One', array( 'custom_css_class' => 'a"><script>', 'easing' => 'custom', 'easing_custom' => 'ease;background:red' ) );
check( 'button: custom class sanitized', false === strpos( $html, '<script' ) );
check( 'button: easing injection blocked', false === strpos( $html, 'background:red' ) );

$html = render_widget( 'TOAEW_Widget_Pricing_Comparison_Table', array( 'billing_group' => 'billing', 'plan_count' => '2', 'plans' => array( array( '_id' => 'a', 'plan_name' => 'A', 'plan_price' => '9', 'plan_price_alt' => '90' ), array( '_id' => 'b', 'plan_name' => 'B', 'plan_price' => '19', 'plan_price_alt' => '190' ) ) ) );
check( 'pricing table: yearly prices for toggle', 2 === substr_count( $html, 'toaew-billing-yearly' ) );

$html = render_widget( 'TOAEW_Widget_Pricing_Comparison_Table', array( 'header_heading_tag' => 'h1' ) );
check( 'pricing table: heading tag option', false !== strpos( $html, '<h1 class="toaew-pct__heading"' ) );

$html = render_widget( 'TOAEW_Widget_Mega_Menu', array( 'source' => 'wp_menu', 'wp_menu' => '3' ) );
check( 'mega menu: WP menu current sub-link', false !== strpos( $html, 'aria-current="page"' ) );
check( 'mega menu: parent marked current', false !== strpos( $html, 'has-panel is-current' ) );
check( 'mega menu: column from 3rd level', false !== strpos( $html, 'toaew-mm__col-title">Industries' ) );

$html = render_widget( 'TOAEW_Widget_Text_Ticker', array( 'pause_button' => 'always' ) );
check( 'ticker: pause button rendered', false !== strpos( $html, 'toaew-ticker__pause--always' ) );

$html = render_widget( 'TOAEW_Widget_Stats_Counter' );
check( 'stats: no gap between number and suffix', false === strpos( $html, '</span> <span class="toaew-stats__affix">' ) && false === strpos( $html, "</span>\n" . '<span class="toaew-stats__affix">' ) );

$html = render_widget( 'TOAEW_Widget_Process_Flow' );
check( 'process flow: highlight span', false !== strpos( $html, 'toaew-pflow__hl' ) );
check( 'process flow: 8 steps', 8 === substr_count( $html, 'class="toaew-pflow__step"' ) );

$html = render_widget( 'TOAEW_Widget_Pie_Chart' );
check( 'pie: no CanvasJS', false === stripos( $html, 'canvasjs' ) );
check( 'pie: data table', false !== strpos( $html, 'toaew-pie__data' ) );

$html = render_widget( 'TOAEW_Widget_Review_Carousel' );
check( 'review carousel: 8 slides', 8 === substr_count( $html, 'class="toaew-trc__slide"' ) );
check( 'review carousel: no header/score markup', false === strpos( $html, 'toaew-rvs' ) && false === strpos( $html, '<h2' ) );
check( 'review carousel: carousel semantics', false !== strpos( $html, 'aria-roledescription="carousel"' ) && false !== strpos( $html, 'aria-label="1 of 8"' ) );
check( 'review carousel: default mobile mode is slider', false !== strpos( $html, '&quot;mobile&quot;:&quot;slider&quot;' ) );

$html = render_widget(
	'TOAEW_Widget_Review_Carousel',
	array(
		'mode'            => 'evil',
		'mobile_mode'     => 'x"><script>',
		'arrows_position' => 'sides',
		'show_rating'     => 'yes',
		'pause_button'    => 'none',
		'reviews'         => array(
			array( 'quote' => '<img src=x onerror=alert(1)>', 'name' => 'A', 'meta' => '', 'rating' => array( 'size' => 3.5 ) ),
			array( 'quote' => '', 'name' => 'Empty', 'meta' => '' ),
		),
	)
);
check( 'review carousel: modes whitelisted', false !== strpos( $html, 'data-mode="drift"' ) && false === strpos( $html, '<script' ) );
check( 'review carousel: quote escaped', false === strpos( $html, '<img src=x' ) );
check( 'review carousel: empty reviews skipped', 1 === substr_count( $html, 'class="toaew-trc__slide"' ) );
check( 'review carousel: half star', false !== strpos( $html, 'Rated 3.5 out of 5' ) && 1 === substr_count( $html, '--toaew-trc-fill:50%' ) );
check( 'review carousel: side arrows in stage', false !== strpos( $html, 'toaew-trc--sides-outside' ) && 1 === substr_count( $html, 'toaew-trc__arrows' ) );
check( 'review carousel: pause button optional', false === strpos( $html, 'toaew-trc__pause' ) );
check( 'review carousel: empty list renders nothing', '' === trim( render_widget( 'TOAEW_Widget_Review_Carousel', array( 'reviews' => array() ) ) ) );

// 0.9.1 widgets.
$html = render_widget( 'TOAEW_Widget_Testimonial_Wall' );
check( 'testimonial wall: 12 reviews', 12 === substr_count( $html, 'class="toaew-twall__item"' ) );
$html = render_widget( 'TOAEW_Widget_Testimonial_Wall', array( 'reviews' => array( array( 'text' => '<b>x</b>', 'name' => 'A', 'column' => '2', 'featured' => 'yes' ), array( 'text' => 'y', 'name' => 'B', 'column' => '9' ) ) ) );
check( 'testimonial wall: escaped + manual column', false === strpos( $html, '<b>x</b>' ) && 1 === substr_count( $html, 'data-column="2"' ) );
check( 'testimonial wall: featured card', false !== strpos( $html, 'toaew-twall__card is-featured' ) );

check( 'scroll video: youtube embed', 'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0' === TOAEW_Widget_Scroll_Video::toaew_embed( 'https://youtu.be/dQw4w9WgXcQ' )[1] );
check( 'scroll video: vimeo embed', 'iframe' === TOAEW_Widget_Scroll_Video::toaew_embed( 'https://vimeo.com/123456789' )[0] );
check( 'scroll video: mp4 lightbox', 'video' === TOAEW_Widget_Scroll_Video::toaew_embed( 'https://x.test/a.mp4' )[0] );
$html = render_widget( 'TOAEW_Widget_Scroll_Video', array( 'heading_tag' => 'script', 'video_url' => array( 'url' => 'https://x.test/v.mp4' ) ) );
check( 'scroll video: heading tag whitelisted', false === strpos( $html, '<script' ) && false !== strpos( $html, '<h2 class="toaew-svid__heading"' ) );
check( 'scroll video: video element when source set', false !== strpos( $html, '<video class="toaew-svid__media"' ) );

$html = render_widget( 'TOAEW_Widget_Mask_Zoom_Hero', array( 'text' => 'SEA<i>' ) );
check( 'mask zoom: word escaped in SVG + hidden heading', false === strpos( $html, 'SEA<i>' ) && false !== strpos( $html, '<h1 class="toaew-mzh__sr">SEA&lt;i&gt;</h1>' ) );
check( 'mask zoom: mask referenced', 1 === preg_match( '/<mask id="(toaew-mzh-mask-[a-z0-9]+)".*mask="url\(#\1\)"/s', $html ) );
$html = render_widget( 'TOAEW_Widget_Mask_Zoom_Hero', array( 'mask_type' => 'image' ) );
check( 'mask zoom: logo without image falls back to circle', false !== strpos( $html, 'toaew-mzh--circle' ) && false !== strpos( $html, '<circle class="toaew-mzh__shape"' ) );

$html = render_widget( 'TOAEW_Widget_Infinite_Canvas' );
check( 'infinite canvas: 12 items + detail templates', 12 === substr_count( $html, 'toaew-icanvas__item toaew-icanvas__item--' ) && 12 === substr_count( $html, '<template class="toaew-icanvas__detail-tpl">' ) );
$html = render_widget( 'TOAEW_Widget_Infinite_Canvas', array( 'click' => 'link', 'items' => array( array( 'image' => array( 'url' => 'a.jpg' ), 'title' => 'A', 'link' => array( 'url' => 'https://x.test/' ) ) ) ) );
check( 'infinite canvas: link mode renders anchors', false !== strpos( $html, '<a class="toaew-icanvas__tile" href="https://x.test/"' ) && false === strpos( $html, '<dialog' ) );

$html = render_widget( 'TOAEW_Widget_Interactive_Globe' );
check( 'globe: 5 markers, 5 list items', 5 === substr_count( $html, 'class="toaew-globe__marker ' ) && 5 === substr_count( $html, 'class="toaew-globe__item"' ) );
check( 'globe: hub arcs', false !== strpos( $html, '&quot;arcs&quot;:[[0,1],[0,2],[0,3],[0,4]]' ) );
$html = render_widget(
	'TOAEW_Widget_Interactive_Globe',
	array(
		'arcs_mode' => 'custom',
		'arcs'      => array( array( 'from' => 1, 'to' => 2 ), array( 'from' => 2, 'to' => 9 ), array( 'from' => 1, 'to' => 1 ) ),
		'locations' => array( array( 'city' => 'custom', 'lat' => 120, 'lng' => -200, 'name' => 'Edge' ), array( 'city' => 'tokyo' ), array( 'city' => 'atlantis' ) ),
	)
);
check( 'globe: custom coords clamped, unknown city skipped', false !== strpos( $html, '[90,-180,&quot;m&quot;' ) && 2 === substr_count( $html, 'class="toaew-globe__marker ' ) );
check( 'globe: invalid arcs dropped', false !== strpos( $html, '&quot;arcs&quot;:[[0,1]]' ) );

$html = render_widget( 'TOAEW_Widget_Physics_Playground', array( 'items' => array( array( 'type' => 'pill', 'text' => '' ), array( 'type' => 'pill', 'text' => 'Go', 'link' => array( 'url' => 'https://x.test/' ) ), array( 'type' => 'circle', 'text' => '<x>' ) ) ) );
check( 'physics: empty pills skipped, link is <a>', 2 === substr_count( $html, 'class="toaew-phys__item ' ) && false !== strpos( $html, '<a class="toaew-phys__body toaew-phys__body--pill' ) );
check( 'physics: escaped + circle shape', false === strpos( $html, '<x>' ) && false !== strpos( $html, 'data-shape="circle"' ) );

// TOS Button Pro.
$bp_ok = true;
foreach ( array_keys( TOAEW_Widget_Button_Pro::toaew_styles() ) as $bp_style ) {
	$bp_html = render_widget( 'TOAEW_Widget_Button_Pro', array( 'style' => $bp_style ) );
	$bp_ok   = $bp_ok && false !== strpos( $bp_html, 'toaew-bp--' . $bp_style );
}
check( 'button pro: all 20 styles render', $bp_ok && 20 === count( TOAEW_Widget_Button_Pro::toaew_styles() ) );
$html = render_widget( 'TOAEW_Widget_Button_Pro', array( 'style' => 'evil"><script>', 'text' => '<b>Go</b>' ) );
check( 'button pro: style whitelisted, text escaped', false !== strpos( $html, 'toaew-bp--roll' ) && false === strpos( $html, '<script' ) && false === strpos( $html, '<b>Go</b>' ) );
$html = render_widget( 'TOAEW_Widget_Button_Pro', array( 'style' => 'morph', 'link' => array( 'url' => '' ) ) );
check( 'button pro: <button> without link, morph has aria-label + arrow', false !== strpos( $html, '<button class="toaew-bp' ) && false !== strpos( $html, 'aria-label="Get started"' ) && false !== strpos( $html, 'toaew-bp__arrow' ) );
$html = render_widget( 'TOAEW_Widget_Button_Pro', array( 'style' => 'hold' ) );
check( 'button pro: hold instruction linked', 1 === preg_match( '/aria-describedby="(toaew-bp-hint-[a-z0-9]+)".*id="\1"/s', $html ) );
$html = render_widget( 'TOAEW_Widget_Button_Pro', array( 'style' => 'gooey' ) );
check( 'button pro: gooey filter referenced', 1 === preg_match( '/filter:url\(#(toaew-bp-goo-[a-z0-9]+)\).*<filter id="\1"/s', $html ) );
$html = render_widget( 'TOAEW_Widget_Button_Pro', array( 'style' => 'bars', 'bars_count' => 99 ) );
check( 'button pro: bar count clamped', 10 === substr_count( $html, '--n:10' ) );

// Widget Manager: usage scan + switched-off widgets.
require_once TOAEW_PLUGIN_DIR . 'includes/class-widget-loader.php';
require_once TOAEW_PLUGIN_DIR . 'includes/class-widget-manager.php';
$wm_json = '[{"id":"a1","elType":"container","elements":[{"id":"b2","elType":"widget","widgetType":"toaew-button-pro","settings":[]},{"id":"c3","elType":"widget","widgetType":"heading"},{"id":"d4","elType":"widget","widgetType":"toaew-button-pro"},{"id":"e5","elType":"widget","widgetType":"toaew-interactive-globe"}]}]';
check( 'widget manager: finds TOS widgets in Elementor data', array( 'toaew-button-pro', 'toaew-interactive-globe' ) === TOAEW_Widget_Manager::extract_widgets( $wm_json ) );
check( 'widget manager: slashed JSON too', array( 'toaew-button-pro' ) === TOAEW_Widget_Manager::extract_widgets( '[{\"widgetType\":\"toaew-button-pro\"}]' ) );
check( 'widget manager: nothing to find', array() === TOAEW_Widget_Manager::extract_widgets( '[{"widgetType":"heading"}]' ) );
check( 'loader: key from file', 'button-pro' === TOAEW_Widget_Loader::toaew_key( 'class-button-pro.php' ) );

$wm_registry = new class() {
	public $names = array();
	public function register( $w ) { $this->names[] = $w->get_name(); }
};
$GLOBALS['toaew_test_options']['toaew_disabled_widgets'] = array( 'button-pro', 'interactive-globe' );
( new TOAEW_Widget_Loader() )->toaew_register( $wm_registry );
check( 'loader: switched-off widgets are not registered', ! in_array( 'toaew-button-pro', $wm_registry->names, true ) && ! in_array( 'toaew-interactive-globe', $wm_registry->names, true ) && in_array( 'toaew-review-carousel', $wm_registry->names, true ) );
check( 'loader: all others still registered', count( TOAEW_Widget_Loader::toaew_widget_files() ) - 2 - 1 === count( $wm_registry->names ) );
unset( $GLOBALS['toaew_test_options']['toaew_disabled_widgets'] );

// Minified assets + GitHub updater.
$min_dir = TOAEW_PLUGIN_DIR . 'assets/css/';
file_put_contents( $min_dir . 'zz-test.min.css', 'a{}' );
check( 'assets: .min.css used when present', TOAEW_PLUGIN_URL . 'assets/css/zz-test.min.css?ver=1' === TOAEW_Assets::min_src( TOAEW_PLUGIN_URL . 'assets/css/zz-test.css?ver=1', 'css' ) );
unlink( $min_dir . 'zz-test.min.css' );
check( 'assets: original kept without a .min copy', TOAEW_PLUGIN_URL . 'assets/css/zz-test.css' === TOAEW_Assets::min_src( TOAEW_PLUGIN_URL . 'assets/css/zz-test.css', 'css' ) );
check( 'assets: foreign URLs untouched', 'https://cdn.test/x.css' === TOAEW_Assets::min_src( 'https://cdn.test/x.css', 'css' ) );

require_once TOAEW_PLUGIN_DIR . 'includes/class-updater.php';
$GLOBALS['toaew_test_transients']['toaew_update_release'] = array( 'version' => '9.9.9', 'package' => 'https://example.test/p.zip', 'url' => '', 'notes' => '', 'date' => '' );
$upd = TOAEW_Updater::inject( (object) array( 'checked' => array( 'x' => '1' ), 'response' => array(), 'no_update' => array() ) );
check( 'updater: newer release offered', isset( $upd->response[ TOAEW_PLUGIN_BASENAME ] ) && '9.9.9' === $upd->response[ TOAEW_PLUGIN_BASENAME ]->new_version );
$GLOBALS['toaew_test_transients']['toaew_update_release'] = array( 'version' => '0.0.1', 'package' => 'x', 'url' => '', 'notes' => '', 'date' => '' );
$upd = TOAEW_Updater::inject( (object) array( 'checked' => array( 'x' => '1' ), 'response' => array(), 'no_update' => array() ) );
check( 'updater: older release ignored', ! isset( $upd->response[ TOAEW_PLUGIN_BASENAME ] ) && isset( $upd->no_update[ TOAEW_PLUGIN_BASENAME ] ) );

// TOS Smart Header.
$html = render_widget( 'TOAEW_Widget_Smart_Header' );
check( 'smart header: default layout vars per device', false !== strpos( $html, '--sh-areas-d:&quot;logo menu actions&quot;' ) && false !== strpos( $html, '--sh-areas-t:&quot;logo actions burger&quot;' ) && false !== strpos( $html, '--sh-areas-m:&quot;logo actions burger&quot;' ) );
check( 'smart header: drawer + burger when a layout uses it', false !== strpos( $html, 'class="toaew-sh__drawer"' ) && false !== strpos( $html, 'toaew-sh__burger' ) );
check( 'smart header: dropdown from "Show inside item #"', 1 === substr_count( $html, 'class="toaew-sh__subwrap"' ) && false !== strpos( $html, 'aria-expanded="false" aria-controls="toaew-sh-' ) );
check( 'smart header: button 1 bar copy hidden on mobile, drawer copy only on mobile', 1 === preg_match( '/toaew-sh__actions.*toaew-sh__btn toaew-sh__btn--solid toaew-sh-hide-m"/s', $html ) && 1 === preg_match( '/toaew-sh__dbuttons.*toaew-sh__btn--solid toaew-sh-hide-d toaew-sh-hide-t"/s', $html ) );
check( 'smart header: skip link', false !== strpos( $html, 'class="toaew-sh__skip" href="#content"' ) );
$html = render_widget( 'TOAEW_Widget_Smart_Header', array( 'layout_desktop' => 'lma', 'layout_tablet' => 'inherit', 'layout_mobile' => 'inherit' ) );
check( 'smart header: no drawer when no layout needs it', false === strpos( $html, 'toaew-sh__drawer' ) && false === strpos( $html, 'toaew-sh__burger' ) );
$html = render_widget( 'TOAEW_Widget_Smart_Header', array( 'layout_desktop' => 'split' ) );
check( 'smart header: split menu halves', false !== strpos( $html, 'toaew-sh__area--menul' ) && false !== strpos( $html, 'toaew-sh__area--menur' ) );
$html = render_widget( 'TOAEW_Widget_Smart_Header', array( 'layout_desktop' => 'evil";}body{', 'sticky' => 'x', 'items' => array( array( 'text' => '<img src=x onerror=1>', 'link' => array( 'url' => 'javascript:alert(1)' ), 'parent' => 0 ) ) ) );
check( 'smart header: invalid layout / sticky fall back', false !== strpos( $html, '--sh-areas-d:&quot;logo menu actions&quot;' ) && false !== strpos( $html, 'is-sticky-up' ) );
check( 'smart header: menu text escaped', false === strpos( $html, '<img src=x' ) );
$html = render_widget( 'TOAEW_Widget_Smart_Header', array( 'transparent' => 'yes', 'topbar' => 'yes' ) );
check( 'smart header: transparent + top bar', false !== strpos( $html, 'has-transparent is-transparent' ) && false !== strpos( $html, 'toaew-sh__topbar' ) );

// Extensions (Cursor + Grain).
require_once TOAEW_PLUGIN_DIR . 'includes/class-extensions.php';
$dict = TOAEW_Extensions::grain_dictionary( 'el' );
check( 'grain: preset dictionary', isset( $dict['film'], $dict['halftone'] ) && false !== strpos( $dict['paper'], '--toaew-grain-el-img: var(--toaew-grain-tex-paper)' ) );
$cursor_el = new class() {
	public $attrs = array();
	public $s     = array();
	public function get_settings_for_display() { return $this->s; }
	public function add_render_attribute( $key, $attrs ) { $this->attrs = $attrs; }
};
$cursor_el->s = array(
	'toaew_cursor_state'    => 'label',
	'toaew_cursor_label'    => '<b>View</b>',
	'toaew_cursor_bg'       => 'red;background:url(x)',
	'toaew_magnetic'        => 'yes',
	'toaew_magnetic_strength' => array( 'size' => 9 ),
);
TOAEW_Extensions::before_render( $cursor_el );
check( 'cursor: label stripped', 'View' === ( $cursor_el->attrs['data-toaew-cursor-label'] ?? '' ) );
check( 'cursor: colour injection blocked', ! isset( $cursor_el->attrs['data-toaew-cursor-bg'] ) || false === strpos( $cursor_el->attrs['data-toaew-cursor-bg'], ';' ) );
check( 'magnetic: strength clamped', '1' === ( $cursor_el->attrs['data-toaew-magnetic'] ?? '' ) );
$cursor_el->s = array( 'toaew_cursor_state' => 'evil' );
$cursor_el->attrs = array();
TOAEW_Extensions::before_render( $cursor_el );
check( 'cursor: unknown state ignored', array() === $cursor_el->attrs );
$cfg = TOAEW_Extensions::cursor_config();
check( 'cursor: config defaults', 'dot-ring' === $cfg['preset'] && $cfg['hideNative'] && false !== strpos( $cfg['hover'], 'button' ) );

// ---------------------------------------------------------------------
// 0.9.5 — dynamic widgets (query engine, grid, filters, magazine, TOC).
// ---------------------------------------------------------------------
$html = render_widget( 'TOAEW_Widget_Posts_Grid' );
check( 'posts grid: 9 cards by default', 9 === substr_count( $html, 'class="toaew-pg__item"' ) );
check( 'posts grid: titles escaped', false === strpos( $html, 'Post <1>' ) && false !== strpos( $html, 'toaew-pc__link' ) );
check( 'posts grid: signed context', 1 === preg_match( '/&quot;ctx&quot;:&quot;[A-Za-z0-9+\/=]+\.[a-f0-9]{64}&quot;/', $html ) );

$html = render_widget( 'TOAEW_Widget_Posts_Grid', array( 'layout' => 'carousel', 'rows' => '3', 'columns' => '3', 'q_per_page' => 12 ) );
check( 'posts grid: carousel layout class', false !== strpos( $html, 'toaew-pg--carousel' ) );
check( 'posts grid: carousel renders all cards for slides', 12 === substr_count( $html, 'class="toaew-pg__item"' ) );
check( 'posts grid: carousel has nav', false !== strpos( $html, 'toaew-pg__nav' ) );
check( 'posts grid: carousel disables pagination', false === strpos( $html, 'toaew-pg__pages' ) && false === strpos( $html, 'toaew-pg__more' ) );

$html = render_widget( 'TOAEW_Widget_Posts_Grid', array( 'layout' => 'evil"><x', 'pagination' => 'numbers', 'q_per_page' => 5 ) );
check( 'posts grid: layout whitelisted', false !== strpos( $html, 'toaew-pg--grid' ) && false === strpos( $html, 'evil' ) );
check( 'posts grid: numbers pagination (3 pages)', 3 === substr_count( $html, 'data-page="' ) - 1 && false !== strpos( $html, 'aria-current="page"' ), substr_count( $html, 'data-page="' ) . '' );

$_GET['pg-pgtest'] = '2';
$pg_widget = new TOAEW_Widget_Posts_Grid( array( 'id' => 'pgtest', 'settings' => array( 'pagination' => 'numbers', 'q_per_page' => 5 ) ) );
ob_start();
$pg_widget->render_public();
$html = (string) ob_get_clean();
check( 'posts grid: page from URL', 2 === ( $GLOBALS['toaew_last_query']['paged'] ?? 0 ) );
$_GET = array();

$_GET = array( 'tf_blog_category' => 'design', 'tf_blog_evil' => 'x', 'ts_blog' => '<b>Post</b>', 'to_blog' => 'az' );
$html = render_widget( 'TOAEW_Widget_Posts_Grid', array( 'group' => 'blog', 'q_per_page' => 12 ) );
$q    = $GLOBALS['toaew_last_query'];
check( 'filters: URL taxonomy applied', 6 === substr_count( $html, 'class="toaew-pg__item"' ) );
check( 'filters: unknown taxonomy dropped', false === strpos( wp_json_encode( $q ), 'evil' ) );
check( 'filters: search sanitised', 'Post' === ( $q['s'] ?? '' ) );
check( 'filters: sort applied', 'title' === ( $q['orderby'] ?? '' ) && 'ASC' === ( $q['order'] ?? '' ) );
$html = render_widget( 'TOAEW_Widget_Posts_Filter' );
check( 'filter bar: chip pressed from URL', 1 === preg_match( '/data-slug="design"[^>]*aria-pressed="true"|aria-pressed="true"[^>]*data-slug="design"/', $html ) );
check( 'filter bar: term names escaped', false !== strpos( $html, 'Design &amp; UX' ) );
check( 'filter bar: sort selected', false !== strpos( $html, 'value="az" selected="selected"' ) );
check( 'filter bar: active count', false !== strpos( $html, 'data-count="2"' ) );
$_GET = array();
$html = render_widget( 'TOAEW_Widget_Posts_Filter', array( 'group' => '' ) );
check( 'filter bar: no group renders nothing on the frontend', '' === trim( $html ) );

$ctx = array( 'post' => 5, 'vars' => array( 'cat' => 3 ), 'archive' => 1 );
$sig = TOAEW_Query::sign( $ctx );
check( 'query: signed context round-trips', $ctx === TOAEW_Query::verify( $sig ) );
$parts = explode( '.', $sig );
check( 'query: tampered context rejected', array() === TOAEW_Query::verify( base64_encode( '{"post":5,"vars":{"post_type":"private"}}' ) . '.' . $parts[1] ) );
check( 'query: garbage context rejected', array() === TOAEW_Query::verify( 'abc' ) );
$a = TOAEW_Query::args( array( 'q_source' => 'manual', 'q_ids' => '103, 101,x' ), 'q_', TOAEW_Query::clean_state( array() ), 1, array() );
check( 'query: manual ids keep order', array( 103, 101 ) === $a['post__in'] && 'post__in' === $a['orderby'] );
$a = TOAEW_Query::args( array( 'q_post_type' => 'evil', 'q_per_page' => 9999, 'q_orderby' => 'sleep(1)' ), 'q_', TOAEW_Query::clean_state( array() ), 99999, array() );
check( 'query: post type / per page / page / orderby clamped', 'post' === $a['post_type'] && 100 === $a['posts_per_page'] && 1000 === $a['paged'] && 'date' === $a['orderby'] );
$a = TOAEW_Query::args( array( 'q_offset' => 2, 'q_per_page' => 4 ), 'q_', TOAEW_Query::clean_state( array() ), 3, array() );
check( 'query: offset respects paging', 10 === $a['offset'] );
$a = TOAEW_Query::args( array( 'q_source' => 'related', 'q_taxonomy' => 'category' ), 'q_', TOAEW_Query::clean_state( array() ), 1, array( 'post' => 102 ) );
check( 'query: related uses current terms, excludes current', array( 102 ) === $a['post__not_in'] && array( 2 ) === $a['tax_query'][0]['terms'] );

// REST route: only published docs, only the grid widget type, settings from the saved document.
$rest_doc = array(
	array( 'id' => 'sec1', 'elements' => array(
		array( 'id' => 'abc123', 'widgetType' => 'toaew-posts-grid', 'settings' => array( 'q_per_page' => 4 ) ),
		array( 'id' => 'def456', 'widgetType' => 'html', 'settings' => array() ),
	) ),
);
\Elementor\Plugin::$instance = (object) array(
	'documents'        => new class( $rest_doc ) {
		private $d;
		public function __construct( $d ) { $this->d = $d; }
		public function get( $id ) { $d = $this->d; return new class( $d ) { private $d; public function __construct( $d ) { $this->d = $d; } public function get_elements_data() { return $this->d; } }; }
		public function get_current() { return null; }
	},
	'elements_manager' => new class() {
		public function create_element_instance( $data ) { return new TOAEW_Widget_Posts_Grid( array( 'id' => $data['id'], 'settings' => $data['settings'] ) ); }
	},
);
$r = TOAEW_Query::rest( array( 'doc' => 101, 'el' => 'abc123', 'page' => 2, 'state' => '{"tax":{"category":["news"]}}', 'ctx' => '' ) );
check( 'rest: returns a page of cards', is_array( $r ) && 2 === $r['page'] && 2 === substr_count( $r['html'], 'class="toaew-pg__item"' ) && 2 === $r['pages'], is_array( $r ) ? wp_json_encode( array( $r['page'], $r['pages'] ) ) : 'error' );
check( 'rest: other widget types refused', TOAEW_Query::rest( array( 'doc' => 101, 'el' => 'def456', 'page' => 1, 'state' => '', 'ctx' => '' ) ) instanceof WP_Error );
check( 'rest: unknown doc refused', TOAEW_Query::rest( array( 'doc' => 999, 'el' => 'abc123', 'page' => 1, 'state' => '', 'ctx' => '' ) ) instanceof WP_Error );
$GLOBALS['toaew_test_locked'] = true;
check( 'rest: password-protected doc refused', TOAEW_Query::rest( array( 'doc' => 101, 'el' => 'abc123', 'page' => 1, 'state' => '', 'ctx' => '' ) ) instanceof WP_Error );
unset( $GLOBALS['toaew_test_locked'] );
\Elementor\Plugin::$instance = null;

// Magazine Hero.
foreach ( array( 'big-left' => 3, 'big-left-4' => 5, 'big-center' => 5, 'big-top' => 4, 'three' => 3 ) as $layout => $n ) {
	$html = render_widget( 'TOAEW_Widget_Magazine_Hero', array( 'layout' => $layout ) );
	check( "magazine: $layout uses $n posts", $n === substr_count( $html, '<article class="toaew-mag__item' ) );
	check( "magazine: $layout big story count", ( 'three' === $layout ? 0 : 1 ) === substr_count( $html, ' is-big' ) );
}
$html = render_widget( 'TOAEW_Widget_Magazine_Hero', array( 'layout' => 'big-center' ) );
check( 'magazine: big-center puts the lead story in the middle', 1 === preg_match( '/toaew-mag__item--3 is-big.*?Post &lt;12&gt;/s', $html ) );
$html = render_widget( 'TOAEW_Widget_Magazine_Hero', array( 'layout' => 'x', 'mobile' => 'swipe' ) );
check( 'magazine: layout whitelisted + swipe mode', false !== strpos( $html, 'toaew-mag--big-left toaew-mag--m-swipe' ) );

// Reading Progress + TOC.
$html = render_widget( 'TOAEW_Widget_Reading_Toc' );
check( 'toc: fixed top bar + box + pill', false !== strpos( $html, 'toaew-toc__bar--top' ) && false !== strpos( $html, 'toaew-toc__list' ) && false !== strpos( $html, 'toaew-toc__pill' ) );
check( 'toc: sticky by default', false !== strpos( $html, 'is-sticky' ) );
$GLOBALS['toaew_test_singular'] = true;
$GLOBALS['toaew_test_queried']  = 101;
$html = render_widget( 'TOAEW_Widget_Reading_Toc', array( 'levels' => array( 'h2', 'script' ), 'progress' => 'inline', 'mobile' => 'evil', 'marker' => '"><x' ) );
check( 'toc: reading minutes from the post', false !== strpos( $html, '&quot;minutes&quot;:2' ) );
check( 'toc: levels whitelisted', false !== strpos( $html, '&quot;levels&quot;:[&quot;h2&quot;]' ) );
check( 'toc: inline bar, choices whitelisted', false !== strpos( $html, 'toaew-toc__bar--inline' ) && false !== strpos( $html, 'toaew-toc--m-pill' ) && false !== strpos( $html, 'toaew-toc--mark-bar' ) );
unset( $GLOBALS['toaew_test_singular'], $GLOBALS['toaew_test_queried'] );
$html = render_widget( 'TOAEW_Widget_Reading_Toc', array( 'show_toc' => '', 'progress' => 'bottom' ) );
check( 'toc: progress-only mode', false !== strpos( $html, 'toaew-toc__bar--bottom' ) && false === strpos( $html, 'toaew-toc__list' ) && false !== strpos( $html, 'no-toc' ) );
$html = render_widget( 'TOAEW_Widget_Reading_Toc', array( 'collapsible' => 'yes', 'collapsed' => 'yes' ) );
check( 'toc: collapsed list hidden + toggle', false !== strpos( $html, 'aria-expanded="false"' ) && false !== strpos( $html, '></ol>' ) && 1 === preg_match( '/<ol[^>]+hidden>/', $html ) );

// Dynamic sources on existing widgets.
$html = render_widget( 'TOAEW_Widget_Infinite_Canvas', array( 'source' => 'posts', 'q_per_page' => 12 ) );
check( 'canvas posts: items without featured image skipped', 9 === substr_count( $html, 'class="toaew-icanvas__item' ) );
check( 'canvas posts: category caption + permalink', false !== strpos( $html, 'toaew-icanvas__cat">News' ) && false !== strpos( $html, '?p=' ) );
$html = render_widget( 'TOAEW_Widget_Testimonial_Wall', array( 'source' => 'posts', 'q_per_page' => 4, 'd_role_field' => 'role', 'd_rating_field' => 'rating' ) );
check( 'wall posts: 4 reviews', 4 === substr_count( $html, 'class="toaew-twall__item"' ) );
check( 'wall posts: role from meta + shortcodes stripped', false !== strpos( $html, 'CEO, Acme' ) && false === strpos( $html, '[gallery]' ) );
check( 'wall posts: rating from meta', false !== strpos( $html, 'toaew-twall__stars' ) || false !== strpos( $html, 'star' ) );
$html = render_widget( 'TOAEW_Widget_Scroll_Timeline', array( 'source' => 'posts', 'q_per_page' => 5, 'd_date_format' => 'Y', 'q_order' => 'ASC' ) );
check( 'timeline posts: 5 milestones, dated', 5 === substr_count( $html, 'class="toaew-stl__item"' ) && false !== strpos( $html, 'toaew-stl__date">2026' ) );
check( 'timeline posts: manual items not used', false === strpos( $html, 'Founded' ) );
$html = render_widget( 'TOAEW_Widget_Scroll_Timeline' );
check( 'timeline: manual still default', false !== strpos( $html, 'Founded' ) );

// ---------------------------------------------------------------------
// Style kit (extra options on every widget).
// ---------------------------------------------------------------------
$kit_missing = array();
foreach ( glob( TOAEW_PLUGIN_DIR . 'widgets/class-*.php' ) as $file ) {
	$base = basename( $file );
	if ( in_array( $base, array( 'class-animated-button-one.php', 'class-animated-button-two.php', 'class-button-pro.php', 'class-pricing-comparison-table.php' ), true ) ) {
		continue; // Already fully optioned.
	}
	if ( false === strpos( file_get_contents( $file ), '$this->toaew_kit(' ) ) {
		$kit_missing[] = $base;
	}
}
check( 'kit: every widget has extra style options', array() === $kit_missing, implode( ',', $kit_missing ) );
$kw = new TOAEW_Widget_Posts_Grid( array( 'id' => 'kit001' ) );
$kc = $kw->get_controls();
check( 'kit: box controls registered', isset( $kc['tk_card_pad'], $kc['tk_card_radius'], $kc['tk_card_lift'], $kc['tk_card_speed'], $kc['tk_card_bc_h'] ) );
check( 'kit: text controls registered', isset( $kc['tk_title_color'], $kc['tk_title_color_h'], $kc['tk_title_align'], $kc['tk_title_margin'] ) && ! isset( $kc['tk_title_typo'] ) );
check( 'kit: image + icon + button controls', isset( $kc['tk_img_fit'], $kc['tk_img_zoom'], $kc['tk_arrow_size'], $kc['tk_pages_pad'] ) );
$css = $kw->get_css();
check( 'kit: no CSS until set', false === strpos( $css, 'transition-property' ) && false === strpos( $css, '--tk-y' ) );
$kw  = new TOAEW_Widget_Posts_Grid(
	array(
		'id'       => 'kit002',
		'settings' => array(
			'tk_card_pad'        => array( 'top' => '10', 'right' => '20', 'bottom' => '10', 'left' => '20', 'unit' => 'px' ),
			'tk_card_pad_mobile' => array( 'top' => '4', 'right' => '4', 'bottom' => '4', 'left' => '4', 'unit' => 'px' ),
			'tk_card_lift'       => array( 'size' => -6, 'unit' => 'px' ),
			'tk_title_color_h'   => '#ff0000',
			'tk_img_zoom'        => array( 'size' => 1.1, 'unit' => 'px' ),
		),
	)
);
$css = $kw->get_css();
check( 'kit: padding per device', false !== strpos( $css, '.elementor-element-kit002 .toaew-pc{padding: 10px 20px 10px 20px;}' ) && 1 === preg_match( '/@media\(max-width:767px\)\{[^@]*\.toaew-pc\{padding: 4px 4px 4px 4px;\}/s', $css ), $css );
check( 'kit: hover lift', false !== strpos( $css, '.toaew-pc:hover{--tk-y: -6px; transform: translateY(var(--tk-y, 0px)) scale(var(--tk-s, 1));}' ) );
check( 'kit: parent hover colour', false !== strpos( $css, '.elementor-element-kit002 .toaew-pc:hover .toaew-pc__title{color: #ff0000;}' ) );
check( 'kit: image zoom on card hover', false !== strpos( $css, '.toaew-pc:hover .toaew-pc__img-el{transform: scale(1.1);}' ) );
$ids = array();
foreach ( glob( TOAEW_PLUGIN_DIR . 'widgets/class-*.php' ) as $file ) {
	preg_match_all( "/^\t\t\t\t'([a-z0-9_]+)' => array\( 'type' => '(?:box|text|image|icon|button)'/m", file_get_contents( $file ), $m );
	if ( count( $m[1] ) !== count( array_unique( $m[1] ) ) ) {
		$ids[] = basename( $file );
	}
}
check( 'kit: part keys unique per widget', array() === $ids, implode( ',', $ids ) );

// ---------------------------------------------------------------------
// Globe cities + contacts, Bento options, stacking colours, justify.
// ---------------------------------------------------------------------
$cities = TOAEW_Widget_Interactive_Globe::toaew_cities();
check( 'globe: 300+ preset cities', count( $cities ) >= 300, (string) count( $cities ) );
check( 'globe: requested cities present', isset( $cities['ottawa'], $cities['islamabad'], $cities['dubai'], $cities['sharjah'] ) && 'Canada' === $cities['ottawa'][3] );
$bad = array();
foreach ( $cities as $key => $c ) {
	if ( abs( $c[1] ) > 90 || abs( $c[2] ) > 180 || '' === $c[0] ) {
		$bad[] = $key;
	}
}
check( 'globe: city coordinates valid', array() === $bad, implode( ',', $bad ) );
$html = render_widget(
	'TOAEW_Widget_Interactive_Globe',
	array(
		'list_details' => 'panel',
		'locations'    => array(
			array( 'city' => 'ottawa', 'title' => 'HQ', 'address' => "1 Main St\nOttawa <b>ON</b>", 'phone' => '+1 (613) 555-0142', 'email' => 'hi@example.com', 'in_list' => 'yes' ),
			array( 'city' => 'sharjah', 'email' => 'not an email', 'phone' => 'call us', 'in_list' => 'yes' ),
		),
	)
);
check( 'globe: phone becomes tel: link', false !== strpos( $html, 'href="tel:+16135550142"' ) );
check( 'globe: email becomes mailto: link', false !== strpos( $html, 'href="mailto:hi@example.com"' ) );
check( 'globe: invalid email dropped', false === strpos( $html, 'not an email' ) );
check( 'globe: address escaped, line breaks kept', false === strpos( $html, '<b>ON</b>' ) && false !== strpos( $html, "1 Main St\nOttawa" ) );
check( 'globe: details panel, first place shown', 1 === preg_match( '/<div class="toaew-globe__detail" data-index="0">/', $html ) && 1 === preg_match( '/<div class="toaew-globe__detail" data-index="1" hidden>/', $html ) );
check( 'globe: has-details class', false !== strpos( $html, 'has-details-panel' ) );
$gw = new TOAEW_Widget_Interactive_Globe();
$gc = $gw->get_controls();
check( 'globe: searchable city picker + alignment controls', 'select2' === ( $gc['locations']['fields']['city']['type'] ?? '' ) && isset( $gc['card_align'], $gc['list_align'], $gc['list_width'] ) );

$html = render_widget(
	'TOAEW_Widget_Bento_Grid',
	array(
		'design'         => 'dark',
		'pattern'        => 'mosaic',
		'badge_position' => 'corner-right',
		'button_style'   => 'link',
		'cards'          => array(
			array( '_id' => 'c1', 'title' => '', 'text' => 'No title', 'link' => array( 'url' => 'https://example.test/a' ), 'badge' => 'Urgent' ),
			array( '_id' => 'c2', 'title' => 'With button', 'eyebrow' => 'Info', 'button_text' => 'Go', 'button_link' => array( 'url' => 'https://example.test/b' ), 'image' => array( 'url' => 'x.jpg' ), 'image_position' => 'left', 'card_style' => 'accent' ),
			array( '_id' => 'c3', 'title' => 'T', 'image_position' => 'evil"><x', 'card_style' => '"><script>', 'card_id' => '#Pricing plan"><x', 'card_class' => 'my-card  second"><x' ),
		),
	)
);
check( 'bento: whole-card link without a title', 1 === preg_match( '/<a href="https:\/\/example\.test\/a"[^>]*class="toaew-bento__cover"[^>]*aria-label="Open"/', $html ) || 1 === preg_match( '/class="toaew-bento__cover"[^>]*href="https:\/\/example\.test\/a"/', $html ), substr( $html, 0, 600 ) );
check( 'bento: corner badge + eyebrow + button', false !== strpos( $html, 'toaew-bento__badge--corner-right">Urgent' ) && false !== strpos( $html, 'toaew-bento__eyebrow">Info' ) && false !== strpos( $html, 'href="https://example.test/b"' ) );
check( 'bento: design / pattern / button classes', false !== strpos( $html, 'toaew-bento--d-dark toaew-bento--p-mosaic toaew-bento--btn-link' ) );
check( 'bento: image left + card style', false !== strpos( $html, 'toaew-bento__card--media-left' ) && false !== strpos( $html, 'toaew-bento__card--s-accent' ) );
check( 'bento: per-card choices whitelisted', false === strpos( $html, 'evil' ) && false === strpos( $html, '<script' ) );
check( 'bento: card ID on the card, cleaned', 1 === preg_match( '/<article class="[^"]*elementor-repeater-item-c3[^"]*" id="Pricingplanx">/', $html ), substr( $html, 0, 600 ) );
check( 'bento: card classes added, cleaned', 1 === preg_match( '/<article class="[^"]*elementor-repeater-item-c3 my-card second\s*x?"/', $html ), substr( $html, 0, 600 ) );
check( 'bento: no empty id on other cards', 1 === substr_count( $html, ' id="' ) );
$bw = new TOAEW_Widget_Bento_Grid();
$bc = $bw->get_controls();
check( 'bento: content alignment / image fit controls', isset( $bc['content_v_align'], $bc['content_h_align'], $bc['image_fit'], $bc['image_position'] ) && isset( $bc['content_v_align']['options']['space-between'], $bc['content_v_align']['options']['space-evenly'] ) );
check( 'bento: card ID / classes / link offset controls', isset( $bc['cards']['fields']['card_id'], $bc['cards']['fields']['card_class'], $bc['anchor_offset'] ) );
check( 'bento: per-card fit / position / alignment', isset( $bc['cards']['fields']['image_fit'], $bc['cards']['fields']['v_align'], $bc['cards']['fields']['h_align'], $bc['cards']['fields']['badge'], $bc['cards']['fields']['button_text'] ) );

// Color Pop Sections + Hover Color Section.
$cp_panels = array(
	array( '_id' => 'p1', 'title' => 'One', 'text' => '<p>Hi <strong>bold</strong></p><script>alert(1)</script>', 'panel_id' => '#Pricing plan"><x', 'panel_class' => 'mine  two"><x' ),
	array( '_id' => 'p2', 'title' => 'Two <b>', 'shape' => 'star' ),
	array( '_id' => 'p3', 'title' => 'Three', 'shape' => '"><script>' ),
);
$html = render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => $cp_panels ) );
check( 'color pop: one shape per change, none on the last section', 2 === substr_count( $html, 'toaew-cpop__dot ' ) );
check( 'color pop: scroll mode by default', false !== strpos( $html, 'toaew-cpop--scroll' ) && false !== strpos( $html, '--toaew-cpop-count:3' ) );
check( 'color pop: shape can be tapped', 1 === preg_match( '/<button class="toaew-cpop__dot[^>]*type="button"/', $html ) );
check( 'color pop: section ID and classes cleaned', false !== strpos( $html, 'id="Pricingplanx"' ) && 1 === preg_match( '/toaew-cpop__panel toaew-cpop__panel--img-top elementor-repeater-item-p1 mine two\s*x?"/', $html ) );
check( 'color pop: text keeps bold, drops scripts', false !== strpos( $html, '<strong>bold</strong>' ) && false === stripos( $html, '<script' ) );
check( 'color pop: shape whitelisted', false !== strpos( $html, 'data-shape="star"' ) && false !== strpos( $html, 'data-points' ) );
check( 'color pop: next title in the shape label, escaped', false !== strpos( $html, 'aria-label="Next section: Two &lt;b&gt;"' ) );
check( 'color pop: full stop on every title that leads on, not the last', 2 === substr_count( $html, 'toaew-cpop__stop' ) && 1 === preg_match( '/Three<\/h2>/', $html ) );
check( 'color pop: shapes know they are placed on the title', 2 === substr_count( $html, 'data-anchored="1"' ) );
$cp_manual = render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => $cp_panels, 'dot_place' => 'manual' ) );
check( 'color pop: set position has no full stop', false === strpos( $cp_manual, 'toaew-cpop__stop' ) && false === strpos( $cp_manual, 'data-anchored' ) );
$cp_mixed = render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => array( array( '_id' => 'a', 'title' => 'A', 'dot_place' => 'manual' ), array( '_id' => 'b', 'title' => 'B' ) ) ) );
check( 'color pop: placement can be set per section', false === strpos( $cp_mixed, 'toaew-cpop__stop' ) );
$cp_hint = render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => $cp_panels, 'hint' => 'Go <b>' ) );
check( 'color pop: scroll hint escaped, once', 1 === substr_count( $cp_hint, 'toaew-cpop__hint' ) && false !== strpos( $cp_hint, 'Go &lt;b&gt;' ) );
check( 'color pop: no scroll hint when tapping', false === strpos( render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => $cp_panels, 'trigger' => 'tap', 'hint' => 'Go' ) ), 'toaew-cpop__hint' ) );
$html = render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => $cp_panels, 'trigger' => 'scroll' ) );
check( 'color pop: scroll only has no button', false === strpos( $html, '<button' ) && 2 === substr_count( $html, 'toaew-cpop__dot ' ) );
$html = render_widget( 'TOAEW_Widget_Color_Pop', array( 'panels' => $cp_panels, 'trigger' => 'tap', 'loop' => 'yes' ) );
check( 'color pop: tap mode with loop has a shape on every section', false !== strpos( $html, 'toaew-cpop--tap' ) && 3 === substr_count( $html, 'toaew-cpop__dot ' ) );
foreach ( array( 'circle', 'square', 'rounded', 'diamond', 'triangle', 'hexagon', 'star', 'heart', 'plus' ) as $cp_shape ) {
	$cp_css = TOAEW_Widget_Color_Pop::toaew_shape_css( $cp_shape );
	check( "color pop: shape css $cp_shape", '' !== $cp_css && false === strpos( $cp_css, 'polygon()' ) );
}
foreach ( array( 'star', 'heart', 'triangle' ) as $cp_shape ) {
	$cp_in = true;
	foreach ( TOAEW_Widget_Color_Pop::toaew_shape_points( $cp_shape ) as $cp_point ) {
		$cp_in = $cp_in && $cp_point[0] >= 0 && $cp_point[0] <= 100 && $cp_point[1] >= 0 && $cp_point[1] <= 100;
	}
	check( "color pop: $cp_shape stays inside its box", $cp_in );
}

$hcs_buttons = array(
	array( '_id' => 'b1', 'label' => 'Linked', 'link' => array( 'url' => 'https://example.test/x' ), 'bg' => '#f00', 'fg' => '#fff', 'button_id' => 'my btn', 'button_class' => 'cta"><x' ),
	array( '_id' => 'b2', 'label' => 'Plain <i>', 'bg' => '#00f', 'fg' => '#000' ),
);
$html = render_widget( 'TOAEW_Widget_Hover_Color_Section', array( 'buttons' => $hcs_buttons, 'effect' => 'circle', 'target' => 'evil"' ) );
check( 'hover section: link and plain button', 1 === preg_match( '/<a [^>]*href="https:\/\/example\.test\/x"/', $html ) && 1 === preg_match( '/<button [^>]*type="button"/', $html ) );
check( 'hover section: one colour layer per button', 2 === substr_count( $html, 'toaew-hcs__layer ' ) );
check( 'hover section: choices whitelisted', false !== strpos( $html, 'toaew-hcs--circle' ) && false !== strpos( $html, 'toaew-hcs--to-self' ) && false === strpos( $html, 'evil' ) );
check( 'hover section: label escaped', false !== strpos( $html, 'Plain &lt;i&gt;' ) );
$hw = new TOAEW_Widget_Hover_Color_Section( array( 'id' => 'hcs01', 'settings' => array( 'buttons' => $hcs_buttons ) ) );
check( 'hover section: button colours reach the layers', false !== strpos( $hw->get_css(), '--toaew-hcs-item-bg: #f00;' ) && false !== strpos( $hw->get_css(), '--toaew-hcs-item-fg: #000;' ) );

// New options on the two widgets.
$cp_opt = render_widget(
	'TOAEW_Widget_Color_Pop',
	array(
		'nav'          => 'numbers',
		'nav_position' => 'left',
		'button_style' => 'outline',
		'hint_position' => 'top-right',
		'curve'        => 'slow',
		'spin'         => 90,
		'autoplay'     => 4,
		'trigger'      => 'tap',
		'stack_mobile' => 'yes',
		'panels'       => array(
			array( '_id' => 'a', 'title' => 'A', 'button_text' => 'One', 'button2_text' => 'Two', 'button2_link' => array( 'url' => 'https://example.test/two' ), 'image' => array( 'url' => 'x.jpg' ), 'image_position' => 'left', 'dot_text' => 'Next <b>', 'dot_place' => 'manual' ),
			array( '_id' => 'b', 'title' => 'B', 'image_position' => 'evil"' ),
		),
	)
);
check( 'color pop opts: progress numbers and position', false !== strpos( $cp_opt, 'toaew-cpop__nav--numbers toaew-cpop__nav--left' ) && false !== strpos( $cp_opt, '>01</button>' ) && false !== strpos( $cp_opt, '>02</button>' ) );
check( 'color pop opts: second button', false !== strpos( $cp_opt, 'toaew-cpop__btn--second' ) && false !== strpos( $cp_opt, 'https://example.test/two' ) );
check( 'color pop opts: image position per section, whitelisted', false !== strpos( $cp_opt, 'toaew-cpop__panel--img-left' ) && false === strpos( $cp_opt, 'evil' ) );
check( 'color pop opts: text in the shape escaped', false !== strpos( $cp_opt, 'Next &lt;b&gt;' ) );
check( 'color pop opts: classes', false !== strpos( $cp_opt, 'toaew-cpop--btn-outline' ) && false !== strpos( $cp_opt, 'toaew-cpop--hint-top-right' ) );
check( 'color pop opts: settings reach the script', false !== strpos( $cp_opt, '&quot;curve&quot;:2.2' ) && false !== strpos( $cp_opt, '&quot;spin&quot;:90' ) && false !== strpos( $cp_opt, '&quot;autoplay&quot;:4' ) && false !== strpos( $cp_opt, '&quot;stack&quot;:true' ) );
check( 'color pop opts: no indicator by default', false === strpos( render_widget( 'TOAEW_Widget_Color_Pop' ), 'toaew-cpop__nav' ) );
check( 'color pop opts: no autoplay when scrolling', false !== strpos( render_widget( 'TOAEW_Widget_Color_Pop', array( 'autoplay' => 5 ) ), '&quot;autoplay&quot;:0' ) );

$hcs_opt = render_widget(
	'TOAEW_Widget_Hover_Color_Section',
	array(
		'effect'        => 'circle-pointer',
		'trigger'       => 'click',
		'start_button'  => 2,
		'target'        => 'custom',
		'target_selector' => '#my-box',
		'button_style'  => 'own',
		'button_hover'  => 'lift',
		'buttons_place' => 'above',
		'image'         => array( 'url' => 'base.jpg' ),
		'buttons'       => array(
			array( '_id' => 'a', 'label' => 'A', 'hover_title' => 'New "title"', 'hover_text' => 'New <b>text', 'hover_image' => array( 'url' => 'a.jpg' ) ),
			array( '_id' => 'b', 'label' => 'B' ),
		),
	)
);
check( 'hover opts: pointer effect uses the circle style', false !== strpos( $hcs_opt, 'toaew-hcs--circle' ) && false !== strpos( $hcs_opt, '&quot;origin&quot;:&quot;pointer&quot;' ) );
check( 'hover opts: click, start button, selector', false !== strpos( $hcs_opt, '&quot;trigger&quot;:&quot;click&quot;' ) && false !== strpos( $hcs_opt, '&quot;start&quot;:1' ) && false !== strpos( $hcs_opt, '#my-box' ) );
check( 'hover opts: swap text escaped in attributes', false !== strpos( $hcs_opt, 'data-title="New &quot;title&quot;"' ) && false === strpos( $hcs_opt, 'New <b>text' ) );
check( 'hover opts: images', 2 === substr_count( $hcs_opt, 'toaew-hcs__img' ) && false !== strpos( $hcs_opt, 'has-media' ) && false !== strpos( $hcs_opt, 'data-index="0"' ) );
check( 'hover opts: button classes reach the markup', false !== strpos( $hcs_opt, 'toaew-hcs--btn-own' ) && false !== strpos( $hcs_opt, 'toaew-hcs--hover-lift' ) && false !== strpos( $hcs_opt, 'toaew-hcs--buttons-above' ) );
check( 'hover opts: start button clamped', false !== strpos( render_widget( 'TOAEW_Widget_Hover_Color_Section', array( 'start_button' => 99, 'buttons' => array( array( '_id' => 'a', 'label' => 'A' ) ) ) ), '&quot;start&quot;:0' ) );

// Food Menu.
$fm_rows = array(
	array( '_id' => 'c1', 'row_type' => 'category', 'cat_name' => 'Breakfast', 'cat_id' => '#break fast"><x' ),
	array( '_id' => 'd1', 'row_type' => 'item', 'name' => 'Omelette <b>', 'price' => '9.50', 'old_price' => '11', 'desc' => 'Eggs', 'tags' => 'Spicy, , New', 'variants' => "Small | 5\nLarge | 8\nPlain", 'featured' => 'yes', 'featured_label' => 'Top', 'item_id' => 'om let', 'item_class' => 'mine"><x' ),
	array( '_id' => 'd2', 'row_type' => 'item', 'name' => 'Tea', 'sold_out' => 'yes' ),
	array( '_id' => 'c2', 'row_type' => 'category', 'cat_name' => 'Empty' ),
	array( '_id' => 'c3', 'row_type' => 'category', 'cat_name' => 'Drinks' ),
	array( '_id' => 'd3', 'row_type' => 'item', 'name' => 'Juice', 'price' => '4', 'link' => array( 'url' => 'https://example.test/j' ) ),
);
check( 'food menu: rows grouped under categories', array( 2, 0, 1 ) === array_map( function ( $g ) { return count( $g['items'] ); }, TOAEW_Widget_Food_Menu::toaew_group( $fm_rows ) ) );
check( 'food menu: dishes before any category get their own group', null === TOAEW_Widget_Food_Menu::toaew_group( array( array( 'row_type' => 'item', 'name' => 'A' ) ) )[0]['cat'] );
check( 'food menu: sizes parsed', array( array( 'Small', '5' ), array( 'Large', '8' ), array( 'Plain', '' ) ) === TOAEW_Widget_Food_Menu::toaew_variants( "Small | 5\n\nLarge|8\nPlain" ) );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'price_prefix' => '$', 'show_all' => 'yes', 'start' => 0, 'tab_counts' => 'yes' ) );
check( 'food menu: tabs with "All" active first', 4 === substr_count( $html, 'role="tab"' ) && 1 === preg_match( '/class="toaew-menu__tab is-active" data-key="all"/', $html ) && false !== strpos( $html, 'is-all' ) );
check( 'food menu: no panel hidden when "All" is first', false === strpos( $html, ' hidden>' ) && false === strpos( $html, ' hidden ' ) );
check( 'food menu: category ID cleaned', false !== strpos( $html, 'id="breakfastx"' ) );
check( 'food menu: prices with prefix, old price crossed', false !== strpos( $html, '<del class="toaew-menu__old">$11</del>' ) && false !== strpos( $html, '$9.50' ) && false !== strpos( $html, '$8</span>' ) );
check( 'food menu: name escaped, tags trimmed', false !== strpos( $html, 'Omelette &lt;b&gt;' ) && 2 === substr_count( $html, 'toaew-menu__tag"' ) );
check( 'food menu: highlight, sold out, dish ID and classes', false !== strpos( $html, 'is-featured' ) && false !== strpos( $html, 'is-sold-out' ) && false !== strpos( $html, 'id="omlet"' ) && false !== strpos( $html, 'elementor-repeater-item-d1 is-featured minex"' ) && false === strpos( $html, '"><x' ) );
check( 'food menu: empty category text', false !== strpos( $html, 'Coming soon.' ) );
check( 'food menu: dish counts', false !== strpos( $html, 'toaew-menu__count">3<' ) && false !== strpos( $html, 'toaew-menu__count">2<' ) );
check( 'food menu: linked dish', false !== strpos( $html, 'href="https://example.test/j"' ) );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'start' => 3 ) );
check( 'food menu: chosen tab open, others hidden', 1 === preg_match( '/data-index="2" role="tabpanel"[^>]*>/', $html ) && 2 === substr_count( $html, ' hidden>' ) );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'layout' => 'accordion', 'start' => 1 ) );
check( 'food menu: accordion buttons, first open, rest closed', 3 === substr_count( $html, 'toaew-menu__acc' ) && 1 === substr_count( $html, 'aria-expanded="true"' ) && 2 === substr_count( $html, ' inert>' ) && false === strpos( $html, 'role="tab"' ) );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'layout' => 'stacked', 'mobile_tabs' => 'dropdown', 'tabs_sticky' => 'yes' ) );
check( 'food menu: jump links, dropdown, sticky', false !== strpos( $html, 'href="#breakfastx"' ) && false !== strpos( $html, 'toaew-menu__select' ) && false !== strpos( $html, 'toaew-menu--sticky' ) && false === strpos( $html, ' hidden' ) );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'design' => 'evil"', 'scheme' => 'x"', 'tab_style' => 'y"', 'search' => 'yes' ) );
check( 'food menu: choices whitelisted, search box', false !== strpos( $html, 'toaew-menu--d-classic toaew-menu--s-global toaew-menu--t-boxes' ) && false === strpos( $html, 'evil' ) && false !== strpos( $html, 'type="search"' ) );
$fm = new TOAEW_Widget_Food_Menu( array( 'id' => 'fm001', 'settings' => array( 'name_color' => '#123456' ) ) );
check( 'food menu: colour controls set properties (scheme and globals stay below them)', false !== strpos( $fm->get_css(), '.elementor-element-fm001 .toaew-menu{--toaew-menu-name: #123456;}' ) );
check( 'food menu: default render (demo menu)', false !== strpos( render_widget( 'TOAEW_Widget_Food_Menu' ), 'Explore Our Menu' ) );

$html = render_widget( 'TOAEW_Widget_Stacking_Cards', array( 'card_colors' => 'all' ) );
check( 'stacking: "same colours for all cards" mode', false !== strpos( $html, 'toaew-sc toaew-sc--uniform' ) );
check( 'stacking: default keeps per-card colours', false === strpos( render_widget( 'TOAEW_Widget_Stacking_Cards' ), 'toaew-sc--uniform' ) );
$css = file_get_contents( TOAEW_PLUGIN_DIR . 'assets/css/stacking-cards.css' );
check( 'stacking: title colour beats Site Settings heading colour', false !== strpos( $css, '.toaew-sc .toaew-sc__title' ) );

foreach ( array( 'TOAEW_Widget_Scroll_Text_Fill' => 'text_align', 'TOAEW_Widget_Text_Effects' => 'align' ) as $cls => $ctl ) {
	$w = new $cls();
	$c = $w->get_controls();
	check( "justify option: $cls", isset( $c[ $ctl ]['options']['justify'], $c[ $ctl ]['options']['justify-all'] ) && false !== strpos( $c[ $ctl ]['selectors_dictionary']['justify-all'] ?? '', 'text-align-last: justify' ) );
}

// ---------------------------------------------------------------------
// Stacking Cards: layout + content options.
// ---------------------------------------------------------------------
$sc_cards = array(
	array( '_id' => 'a', 'title' => 'One <b>', 'eyebrow' => 'Step', 'text' => 'T', 'image' => array( 'url' => 'x.jpg' ), 'badge' => 'New', 'link' => array( 'url' => 'https://example.test/card' ), 'button_text' => 'A', 'button_link' => array( 'url' => 'https://example.test/a' ), 'button2_text' => 'B', 'button2_link' => array( 'url' => 'https://example.test/b' ), 'icon' => array( 'value' => 'fas fa-star' ) ),
	array( '_id' => 'b', 'title' => 'No image', 'eyebrow' => 'Step', 'image' => array() ),
	array( '_id' => 'c', 'card_type' => 'template', 'template_id' => '0', 'title' => 'Hidden title', 'image' => array( 'url' => 'y.jpg' ), 'link' => array( 'url' => 'https://example.test/ignored' ) ),
);
$html = render_widget( 'TOAEW_Widget_Stacking_Cards', array( 'cards' => $sc_cards, 'numbering' => 'prefix', 'badge_position' => 'corner-left' ) );
check( 'stacking: equal height on by default', false !== strpos( $html, 'toaew-sc toaew-sc--equal' ) );
check( 'stacking: image card marked, no-image card not', 1 === substr_count( $html, 'toaew-sc__card has-media' ) );
check( 'stacking: whole-card link + two buttons', false !== strpos( $html, 'toaew-sc__cover' ) && false !== strpos( $html, 'https://example.test/card' ) && false !== strpos( $html, 'toaew-sc__btn--1' ) && false !== strpos( $html, 'toaew-sc__btn--2' ) );
check( 'stacking: numbers + eyebrow', false !== strpos( $html, 'toaew-sc__num">01<' ) && false !== strpos( $html, 'toaew-sc__num">02<' ) && false !== strpos( $html, 'Step' ) );
check( 'stacking: corner badge + icon', false !== strpos( $html, 'toaew-sc__badge--corner-left">New' ) && false !== strpos( $html, 'toaew-sc__icon' ) );
check( 'stacking: title escaped', false === strpos( $html, 'One <b>' ) );
check( 'stacking: template card renders no text, image or link', false !== strpos( $html, 'is-template' ) && false !== strpos( $html, 'toaew-sc__template' ) && false === strpos( $html, 'Hidden title' ) && false === strpos( $html, 'y.jpg' ) && false === strpos( $html, 'example.test/ignored' ) );
$html = render_widget( 'TOAEW_Widget_Stacking_Cards', array( 'cards' => $sc_cards, 'numbering' => 'replace', 'badge_position' => '"><x', 'equal_height' => '' ) );
check( 'stacking: numbers replace the eyebrow', false === strpos( $html, 'Step' ) );
check( 'stacking: badge position whitelisted, equal height off', false !== strpos( $html, 'toaew-sc__badge--inline' ) && false === strpos( $html, '"><x' ) && false === strpos( $html, 'toaew-sc--equal' ) );
$sw = new TOAEW_Widget_Stacking_Cards( array( 'id' => 'sc001', 'settings' => array( 'image_position' => 'left', 'image_position_tablet' => 'top', 'image_width' => array( 'size' => 35, 'unit' => '%' ) ) ) );
$sc = $sw->get_controls();
check( 'stacking: image position per device', ! empty( $sc['image_position']['responsive'] ) && false !== strpos( $sw->get_prefix_classes(), 'toaew-sc-img-left' ) && false !== strpos( $sw->get_prefix_classes(), 'toaew-sc-img-tablet-top' ) && false !== strpos( $sw->get_prefix_classes(), 'toaew-sc-img-mobile-top' ) );
check( 'stacking: image width writes on the wrapper', false !== strpos( $sw->get_css(), '.elementor-element-sc001{--toaew-sc-img-w: 35%;}' ) );
check( 'stacking: layout controls', isset( $sc['content_v']['options']['space-between'], $sc['content_h'], $sc['image_fit'], $sc['image_focus'], $sc['image_height'], $sc['end_hold'], $sc['cards']['fields']['template_id'], $sc['cards']['fields']['image_fit'] ) );
$sc_css = file_get_contents( TOAEW_PLUGIN_DIR . 'assets/css/stacking-cards.css' );
check( 'stacking: image is out of flow (never sets card height)', 1 === preg_match( '/\.toaew-sc__media img,\s*\.toaew-sc__img \{\s*position: absolute;/', $sc_css ) );
check( 'stacking: every image position has its CSS', false !== strpos( $sc_css, '.toaew-sc-img-tablet-bottom' ) && false !== strpos( $sc_css, '.toaew-sc-img-mobile-bottom' ) && false !== strpos( $sc_css, '.toaew-sc-img-bottom' ) );

$html = render_widget( 'TOAEW_Widget_Stacking_Cards', array( 'cards' => array(
	array( '_id' => 'a', 'title' => 'A', 'card_id' => '#Pricing plan"><x', 'card_class' => 'my-card  second"><x', 'text' => "<p>Hi <strong>bold</strong></p><ul><li>Point</li></ul><script>alert(1)</script>" ),
	array( '_id' => 'b', 'title' => 'B', 'text' => 'Plain' ),
) ) );
check( 'stacking: card ID sanitised, on a marker before the card', false !== strpos( $html, '<span class="toaew-sc__anchor" id="Pricingplanx"' ) && false === strpos( $html, '"><x' ) );
check( 'stacking: marker only when an ID is set', 1 === substr_count( $html, 'toaew-sc__anchor' ) );
check( 'stacking: card classes sanitised, on the card', false !== strpos( $html, 'toaew-sc__card my-card secondx' ) );
check( 'stacking: rich text kept, scripts removed', false !== strpos( $html, '<strong>bold</strong>' ) && false !== strpos( $html, '<li>Point</li>' ) && false === strpos( $html, '<script' ) );
$sc = ( new TOAEW_Widget_Stacking_Cards() )->get_controls();
check( 'stacking: text uses the rich editor', 'wysiwyg' === ( $sc['cards']['fields']['text']['type'] ?? '' ) && isset( $sc['cards']['fields']['card_id'], $sc['cards']['fields']['card_class'] ) );

// ---------------------------------------------------------------------
// JavaScript syntax (needs node).
// ---------------------------------------------------------------------
$node = trim( (string) shell_exec( 'command -v node 2>/dev/null' ) );
if ( '' !== $node ) {
	foreach ( glob( TOAEW_PLUGIN_DIR . 'assets/js/*.js' ) as $js ) {
		exec( escapeshellarg( $node ) . ' --check ' . escapeshellarg( $js ) . ' 2>&1', $out, $code );
		check( 'js syntax: ' . basename( $js ), 0 === $code );
	}
}

// ---------------------------------------------------------------------
// 0.9.10: Milestone Timeline.
$mt_rows = array(
	array( '_id' => 'm1', 'date' => '2021', 'text' => 'Plan <strong>made</strong> <img src=x onerror=alert(1)>' ),
	array( '_id' => 'm2', 'date' => 'April 2023 <script>', 'title' => 'Second', 'item_id' => 'step"2', 'item_class' => 'mine"><x', 'link' => array( 'url' => 'https://example.test/m' ) ),
	array( '_id' => 'm3', 'date' => '2027', 'state' => 'current', 'badge' => 'Next' ),
	array( '_id' => 'm4', 'date' => '2030' ),
);
$html = render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => $mt_rows ) );
check( 'timeline: ordered list, one item each', 1 === substr_count( $html, '<ol class="toaew-mt__list"' ) && 4 === substr_count( $html, 'class="toaew-mt__item ' ) );
check( 'timeline: one current, before done, after upcoming', false !== strpos( $html, 'repeater-item-m1 is-done' ) && false !== strpos( $html, 'repeater-item-m2 is-done' ) && false !== strpos( $html, 'repeater-item-m3 is-current' ) && false !== strpos( $html, 'repeater-item-m4 is-upcoming' ) && 1 === substr_count( $html, 'aria-current="step"' ) );
check( 'timeline: badge, data-state for the script', false !== strpos( $html, 'toaew-mt__badge">Next<' ) && false !== strpos( $html, 'data-state="current"' ) && false !== strpos( $html, 'data-own-badge' ) );
check( 'timeline: text keeps bold, drops unsafe tags; date escaped', false !== strpos( $html, '<strong>made</strong>' ) && false === strpos( $html, '<img' ) && false !== strpos( $html, 'April 2023 &lt;script&gt;' ) );
check( 'timeline: ID and classes cleaned, title linked', false !== strpos( $html, 'id="step2"' ) && false !== strpos( $html, 'repeater-item-m2 is-done minex"' ) && false !== strpos( $html, 'href="https://example.test/m"' ) );
check( 'timeline: defaults (horizontal, ring, line past the end, phones vertical, draw)', false !== strpos( $html, 'toaew-mt toaew-mt--l-horizontal toaew-mt--m-ring toaew-mt--bleed-end toaew-mt--done-same toaew-mt--a-draw toaew-mt--stack-mobile' ) && false !== strpos( $html, '--toaew-mt-count:4' ) );
check( 'timeline: arrows ready (hidden until it scrolls)', false !== strpos( $html, 'class="toaew-mt__arrows" hidden' ) );
$html = render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => $mt_rows, 'layout' => 'evil"', 'marker' => 'x"', 'bleed' => 'y"', 'reveal' => 'z"' ) );
check( 'timeline: choices whitelisted', false !== strpos( $html, 'toaew-mt--l-horizontal toaew-mt--m-ring toaew-mt--bleed-end' ) && false !== strpos( $html, 'toaew-mt--a-draw' ) && false === strpos( $html, 'evil' ) );
$html = render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => $mt_rows, 'layout' => 'vertical', 'marker' => 'number', 'cards' => 'yes', 'progress' => 'yes' ) );
check( 'timeline: vertical, numbers, cards, progress; no arrows', false !== strpos( $html, 'toaew-mt--l-vertical toaew-mt--m-number' ) && false !== strpos( $html, 'toaew-mt__num">3<' ) && false !== strpos( $html, 'toaew-mt--cards' ) && false !== strpos( $html, 'toaew-mt--progress' ) && false === strpos( $html, 'toaew-mt__arrows' ) && false === strpos( $html, 'stack-' ) );
check( 'timeline: alternate stacks on phones by default', false !== strpos( render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => $mt_rows, 'layout' => 'alternate' ) ), 'toaew-mt--stack-mobile' ) );
// Status from dates.
$dated = array(
	array( 'when' => '2020-05-01' ),
	array( 'when' => '2026-11-16 00:00' ),
	array( 'state' => 'current' ),
	array( 'when' => '2026-11-17' ),
	array( 'when' => '2027-04-01' ),
);
list( $st, $cur ) = TOAEW_Widget_Milestone_Timeline::toaew_states( $dated, true, '2026-11-17' );
check( 'timeline: dates: past done, today current, later upcoming', array( 'done', 'done', 'current', 'upcoming', 'upcoming' ) === $st && 2 === $cur );
list( $st ) = TOAEW_Widget_Milestone_Timeline::toaew_states( array( array( 'when' => '2020-01-01' ), array( 'when' => '2029-01-01' ), array( 'when' => '2030-01-01' ) ), true, '2026-11-17' );
check( 'timeline: dates: first future one is current', array( 'done', 'current', 'upcoming' ) === $st );
list( $st, $cur ) = TOAEW_Widget_Milestone_Timeline::toaew_states( array( array(), array( 'state' => 'done' ), array() ), false, '2026-11-17' );
check( 'timeline: no current: only marked states', array( '', 'done', '' ) === $st && -1 === $cur );
list( $st ) = TOAEW_Widget_Milestone_Timeline::toaew_states( array( array( 'when' => '2020-01-01' ) ), false, '2026-11-17' );
check( 'timeline: dates ignored unless switched on', array( '' ) === $st );
check( 'timeline: date value parsing', '2027-04-01' === TOAEW_Widget_Milestone_Timeline::toaew_day( '2027-04-01 10:00' ) && '' === TOAEW_Widget_Milestone_Timeline::toaew_day( 'April' ) && '' === TOAEW_Widget_Milestone_Timeline::toaew_day( array() ) );
$html = render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => array( array( 'date' => 'A', 'when' => '2001-01-01' ), array( 'date' => 'B', 'when' => '2999-01-01' ) ), 'by_date' => 'yes', 'auto_badge' => 'Next' ) );
check( 'timeline: automatic badge on the current one, dates for the script', false !== strpos( $html, 'toaew-mt__badge is-auto">Next<' ) && false !== strpos( $html, 'data-when="2999-01-01"' ) && false !== strpos( $html, '&quot;byDate&quot;:true' ) );
check( 'timeline: no milestones, no output', '' === trim( render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => array() ) ) ) );
check( 'timeline: default render (demo)', 5 === substr_count( render_widget( 'TOAEW_Widget_Milestone_Timeline' ), 'class="toaew-mt__item ' ) );
// Steps look: numbers in rings, an icon beside each heading, own marker text.
$html = render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'layout' => 'vertical', 'marker' => 'number', 'mark_look' => 'outline', 'items' => array( array( 'date' => 'Tell us about your bid', 'head_icon' => array( 'value' => 'fas fa-clipboard', 'library' => 'fa-solid' ) ), array( 'date' => 'Upload', 'marker_text' => 'B<i>' ) ) ) );
check( 'timeline steps: numbers in rings, heading icon in a box', false !== strpos( $html, 'toaew-mt--mark-outline' ) && false !== strpos( $html, 'toaew-mt--hicon-box' ) && false !== strpos( $html, '<span class="toaew-mt__hicon" aria-hidden="true"><i class="fas fa-clipboard"' ) );
check( 'timeline steps: number, or own marker text (escaped)', false !== strpos( $html, 'toaew-mt__num">1<' ) && false !== strpos( $html, 'toaew-mt__num">B&lt;i&gt;<' ) );
check( 'timeline steps: no icon, no icon box', 1 === substr_count( $html, 'toaew-mt__hicon"' ) );
check( 'timeline: ring look only for number / icon markers', false === strpos( render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'marker' => 'ring', 'mark_look' => 'outline' ) ), 'mark-outline' ) );
// 0.9.12: title beside the heading icon when there is no date.
$html = render_widget( 'TOAEW_Widget_Milestone_Timeline', array( 'items' => array( array( 'title' => 'Upload your plan', 'text' => 'Upload it.', 'head_icon' => array( 'value' => 'fas fa-upload', 'library' => 'fa-solid' ) ), array( 'date' => '2021', 'title' => 'Below' ) ) ) );
check( 'timeline: no date, title goes up beside the icon', 1 === preg_match( '/toaew-mt__hicon".*?<\/span>\s*<h4 class="toaew-mt__title toaew-mt__title--head">\s*Upload your plan/s', $html ) && 1 === substr_count( $html, 'Upload your plan' ) );
check( 'timeline: with a date, the title stays below', 1 === preg_match( '/<div class="toaew-mt__body">\s*<h4 class="toaew-mt__title">\s*Below/', $html ) );
// 0.9.12: icon fonts for icons inside repeater rows.
$mt_icons = new TOAEW_Widget_Milestone_Timeline( array( 'settings' => array( 'items' => array( array( 'head_icon' => array( 'value' => 'fas fa-upload', 'library' => 'fa-solid' ) ), array( 'icon' => array( 'value' => 'fab fa-x', 'library' => 'fa-brands' ) ), array( 'head_icon' => array( 'value' => array( 'url' => 'a.svg' ), 'library' => 'svg' ) ), array( 'head_icon' => array( 'value' => '', 'library' => 'fa-regular' ) ) ) ) ) );
$deps = $mt_icons->get_style_depends();
check( 'icons in repeater rows load their icon font', in_array( 'elementor-icons-fa-solid', $deps, true ) && in_array( 'elementor-icons-fa-brands', $deps, true ) && 'toaew-milestone-timeline' === $deps[0] );
check( 'icon fonts: uploaded SVGs and empty icons need none', ! in_array( 'elementor-icons-fa-regular', $deps, true ) && 3 === count( $deps ) );
\Elementor\Icons_Manager::$inline = true;
$deps = $mt_icons->get_style_depends();
check( 'icon fonts: none for Font Awesome with inline SVG icons', array( 'toaew-milestone-timeline' ) === $deps );
$fm_icons = new TOAEW_Widget_Food_Menu( array( 'settings' => array( 'menu' => array( array( 'row_type' => 'category', 'cat_icon' => array( 'value' => 'my-icon', 'library' => 'my-set' ) ) ) ) ) );
check( 'icon fonts: custom icon sets still load with inline SVG on (other widgets too)', in_array( 'elementor-icons-my-set', $fm_icons->get_style_depends(), true ) );
\Elementor\Icons_Manager::$inline = false;
check( 'icon fonts: nothing extra without icons', array( 'toaew-milestone-timeline' ) === ( new TOAEW_Widget_Milestone_Timeline() )->get_style_depends() );
// 0.9.13: Elementor's blank "type instance" of each widget (editor panel,
// asset lists) has no data; asking it for saved settings was a fatal error.
$type_ok = true;
foreach ( TOAEW_Widget_Loader::toaew_widget_files() as $toaew_file ) {
	$toaew_class = TOAEW_Widget_Loader::toaew_class_from_file( $toaew_file );
	if ( ! class_exists( $toaew_class ) ) {
		continue;
	}
	try {
		$toaew_w = new $toaew_class();
		$toaew_w->get_style_depends();
		if ( method_exists( $toaew_w, 'get_script_depends' ) ) {
			$toaew_w->get_script_depends();
		}
	} catch ( \Throwable $error ) {
		$type_ok = false;
		check( 'type instance of ' . $toaew_class . ': ' . $error->getMessage(), false );
	}
}
check( 'every widget: style and script lists work on Elementor\'s blank widget (no 500)', $type_ok );
$mt = new TOAEW_Widget_Milestone_Timeline( array( 'id' => 'mt001', 'settings' => array( 'marker_color' => '#123456' ) ) );
check( 'timeline: colour controls set properties', false !== strpos( $mt->get_css(), '.elementor-element-mt001 .toaew-mt{--toaew-mt-marker: #123456;}' ) );

// 0.9.10: control names Elementor or Elementor Pro use on every widget.
// "animation" hid the Food Menu on the live page (elementor-invisible, never
// revealed); "sticky" is Pro's Motion Effects control and overrode ours.
$reserved = array( 'animation', 'animation_duration', 'sticky', 'sticky_on', 'sticky_offset', 'sticky_effects_offset', 'sticky_parent', 'custom_css', 'hide_desktop', 'hide_tablet', 'hide_mobile', 'hide_laptop', 'hide_widescreen', 'hide_tablet_extra', 'hide_mobile_extra', 'e_display_conditions' );
$clash    = array();
foreach ( glob( TOAEW_PLUGIN_DIR . 'widgets/*.php' ) as $file ) {
	$src = file_get_contents( $file );
	// Widget controls only: repeater fields ($repeater->add_control) have their own names.
	if ( preg_match_all( '/\$this->(?:add_control|add_responsive_control|toaew_select|toaew_switch|toaew_color)\(\s*\'([a-z_]+)\'/', $src, $m ) ) {
		foreach ( array_intersect( $m[1], $reserved ) as $name ) {
			$clash[] = basename( $file ) . ':' . $name;
		}
	}
}
check( 'no widget control uses a name Elementor / Pro reserve (' . implode( ', ', $clash ) . ')', ! $clash );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'animation' => 'fade', 'sticky' => 'yes' ) );
check( 'food menu: values saved under the old names still work', false !== strpos( $html, 'toaew-menu--a-fade' ) && false !== strpos( $html, 'toaew-menu--sticky' ) );
$html = render_widget( 'TOAEW_Widget_Food_Menu', array( 'menu' => $fm_rows, 'animation' => 'fade', 'dish_animation' => 'none' ) );
check( 'food menu: the new name wins once saved', false !== strpos( $html, 'toaew-menu--a-none' ) );
check( 'smart header: old sticky value still works', false !== strpos( render_widget( 'TOAEW_Widget_Smart_Header', array( 'sticky' => 'always' ) ), 'is-sticky-always' ) );
check( 'toc: old "sticky off" still off', false === strpos( render_widget( 'TOAEW_Widget_Reading_TOC', array( 'sticky' => '' ) ), 'is-sticky' ) );

echo "\n$pass passed, " . count( $fail ) . " failed\n";
foreach ( $fail as $f ) {
	echo "  FAIL: $f\n";
}
exit( empty( $fail ) ? 0 : 1 );
