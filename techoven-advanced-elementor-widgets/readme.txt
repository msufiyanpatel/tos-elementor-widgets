=== TechOven Advanced Elementor Widgets ===
Contributors: techoven
Tags: elementor, widgets, page builder, buttons, pricing table
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A collection of advanced, style-scoped Elementor widgets by TechOven. Phase One ships animated buttons, a pricing comparison table, a text ticker, a testimonial marquee, and a case study showcase.

== Description ==

**TechOven Advanced Elementor Widgets — Phase One** adds a small set of hand-built, highly customizable widgets to Elementor, grouped under their own category so they're easy to find in the editor panel.

= Requirements =

* WordPress 5.8 or newer
* PHP 7.4 or newer
* [Elementor](https://wordpress.org/plugins/elementor/) 3.5 or newer, installed and **activated** (this plugin does nothing without it)

= Elementor category =

All widgets register under a dedicated category:

* **Category title:** TechOven Advanced Widgets
* **Category slug:** `techoven-advanced-widgets`

= Widgets included in Phase One =

**1. TO Animated Button 01** (`toaew-animated-button-one`)
A pure-CSS animated button inspired by Uiverse.io's "loud-chicken-53" (by gharsh11032000): border-radius morph on hover, an expanding fill circle, an animated glow ring, and icon transforms. Fully controllable typography, spacing, background, border, shadow, icon, and animation (including a "disable animation" switch and automatic `prefers-reduced-motion` support).

**2. TO Animated Button 02** (`toaew-animated-button-two`)
A pure-CSS "Learn More" style button inspired by Uiverse.io's "massive-mayfly-74" (by cssbuttons-io): a circle that expands to fill the button on hover while the text inverts color. Supports a custom icon or the built-in CSS arrow, full-width toggle, and hover transforms (translate, scale, rotate, skew, 3D perspective/tilt), plus a "disable heavy animation on mobile" switch.

**3. TO Pricing Comparison Table** (`toaew-pricing-comparison-table`)
A Preline.co-style feature comparison table: 2–4 plan columns across the top (name, price, badge, CTA) and feature rows down the left, with per-feature values (Included / Excluded / Custom Text / Custom Icon). Includes a keyboard-accessible tooltip for feature descriptions, sticky header row / sticky feature column options, alternating row colors, and responsive layout controls — horizontal scroll or reduced spacing on tablet, horizontal scroll or fully stacked plan cards on mobile.

**4. TO Text Ticker** (`toaew-text-ticker`)
A horizontal marquee banner with seamless looping, left/right edge fades, and pause-on-hover. Add ticker items via a repeater (icon or emoji + text). Controls for scroll direction, speed, typography, colors, borders, spacing, and fade width. Pure CSS animation with `prefers-reduced-motion` support.

**5. TO Testimonial Marquee** (`toaew-testimonial-marquee`)
A dual-row testimonial carousel with avatar cards, names, handles, and quotes. Row 1 scrolls left; row 2 scrolls in reverse by default. Edge fades, pause-on-hover, separate repeaters per row, and full card/typography styling. Pure CSS marquee with seamless duplicated tracks.

**6. TO Case Study Showcase** (`toaew-case-study-showcase`)
A tabbed case-study slider with logo, description, stats, CTA button, and feature image per slide. Pill tab switcher with sliding white indicator, per-slide accent and media panel colors, keyboard navigation, and responsive stacked layout.

= Design principles behind every widget =

* **Nothing loads site-wide.** Each widget registers its CSS/JS via `get_style_depends()` / `get_script_depends()`, so files are only enqueued on pages where that specific widget is actually placed.
* **Zero style leakage.** Every widget uses its own unique class namespace (`toaew-btn-one`, `toaew-btn-two`, `toaew-pct`, `toaew-ticker`, `toaew-tmarquee`, `toaew-cstudy`) and its own CSS custom-property namespace.
* **Accessible by default:** semantic tags (`<a>`/`<button>`, real `<table>` with `<th scope="col">` / `<th scope="row">`), `aria-label` fallbacks, visible `:focus-visible` rings, and `prefers-reduced-motion` support.
* **Escaped output:** all dynamic text uses `esc_html()`, all attributes use `esc_attr()`, all links go through Elementor's `add_link_attributes()` (which escapes via `esc_url()` internally), and the two rich-text-capable fields (header/plan descriptions) use `wp_kses_post()`.

== Installation ==

1. Make sure [Elementor](https://wordpress.org/plugins/elementor/) is installed and activated.
2. Upload the `techoven-advanced-elementor-widgets` folder to `/wp-content/plugins/`, or upload the zip via **Plugins → Add New → Upload Plugin**.
3. Activate **TechOven Advanced Elementor Widgets** through the **Plugins** screen.
4. Edit any page with Elementor. Open the widget panel and look for the **TechOven Advanced Widgets** category.

== Frequently Asked Questions ==

= Why do I see an error notice in wp-admin? =

This plugin requires Elementor. Install and activate Elementor, then the notice will disappear and the plugin will boot normally.

= Are CSS and JS loaded on every page? =

No. Each widget's stylesheet (and, for the pricing table, its small tooltip script) is only enqueued on pages where that widget is actually used, via Elementor's `get_style_depends()` / `get_script_depends()` mechanism.

= Can I use both buttons, or a button and the pricing table, on the same page? =

Yes. Each widget uses a fully separate CSS class prefix and CSS variable namespace, so they never interfere with each other or with your theme's buttons/tables.

= Does the pricing table integrate with WooCommerce or pull live prices? =

Not in Phase One. See **Known Limitations** below.

== Known Limitations (Phase One test build) ==

* This is a **Phase One** release intended for review and testing, not a finished commercial product.
* **No WooCommerce integration.** Prices, currencies, and billing periods are static text entered in the editor; nothing is pulled from WooCommerce products or subscriptions.
* **No dynamic pricing API.** There is no support for live/remote pricing feeds, currency conversion, or A/B price testing.
* **Pricing table supports a maximum of 4 plan columns.** The "Number of Plans" control is capped at 2–4; additional plans in the repeater beyond the selected count are ignored.
* The pricing table's "Stacked Cards" mobile layout duplicates plan/feature markup (hidden via CSS/media query) so it can reflow without JavaScript; this is intentional and does not affect accessibility, since the inactive block is not screen-reader visible.
* No dedicated unit/integration test suite ships in Phase One.

== Changelog ==

= 1.0.0 — Phase One =
* Initial release: plugin foundation, Elementor dependency check, custom widget category, and three widgets — TO Animated Button 01, TO Animated Button 02, and TO Pricing Comparison Table.
* See `changelog.txt` for full detail and acceptance criteria per widget.
