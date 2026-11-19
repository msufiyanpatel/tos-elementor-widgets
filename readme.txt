=== TOS Design for Elementor ===
Contributors: techoven
Tags: elementor, widgets, page builder, pricing table, tabs
Requires at least: 6.3
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 0.9.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A collection of 51 advanced, style-scoped Elementor widgets by TechOven: dynamic post grids and filters, scroll-driven storytelling, mega menu, charts, comparison sliders, hotspots, animated backgrounds, pricing, marquees and more.

== Description ==

**TOS Design for Elementor** adds a set of hand-built, highly customizable widgets to Elementor, grouped under their own category so they're easy to find in the editor panel.

= Requirements =

* WordPress 5.8 or newer
* PHP 7.4 or newer
* [Elementor](https://wordpress.org/plugins/elementor/) 3.5 or newer, installed and **activated** (this plugin does nothing without it)
* TOS Scrollable Tabs additionally needs Elementor's Flexbox Container and Nested Elements features (on by default in current Elementor)

= Elementor category =

All widgets register under a dedicated category:

* **Category title:** TOS Design
* **Category slug:** `techoven-advanced-widgets`

= Widgets =

**1. TOS Arrow Swap Button** (`toaew-animated-button-one`)
A pure-CSS animated button inspired by Uiverse.io's "loud-chicken-53" (by gharsh11032000): border-radius morph on hover, an expanding fill circle, an animated glow ring, and icon transforms. Fully controllable typography, spacing, background, border, shadow, icon, and animation (including a "disable animation" switch and automatic `prefers-reduced-motion` support).

**2. TOS Circle Fill Button** (`toaew-animated-button-two`)
A pure-CSS "Learn More" style button inspired by Uiverse.io's "massive-mayfly-74" (by cssbuttons-io): a circle that expands to fill the button on hover while the text inverts color. Supports a custom icon or the built-in CSS arrow, full-width toggle, and hover transforms (translate, scale, rotate, skew, 3D perspective/tilt), plus a "disable heavy animation on mobile" switch.

**3. TOS Pricing Comparison Table** (`toaew-pricing-comparison-table`)
A Preline.co-style feature comparison table: 2–4 plan columns across the top (name, price, badge, CTA) and feature rows down the left, with per-feature values (Included / Excluded / Custom Text / Custom Icon). Includes a keyboard-accessible tooltip for feature descriptions, sticky header row / sticky feature column options, alternating row colors, and responsive layout controls — horizontal scroll or reduced spacing on tablet, horizontal scroll or fully stacked plan cards on mobile.

**4. TOS Text Marquee** (`toaew-text-ticker`)
A horizontal marquee banner with seamless looping, left/right edge fades, and pause-on-hover. Add ticker items via a repeater (icon or emoji + text). Controls for scroll direction, speed, typography, colors, borders, spacing, and fade width. Pure CSS animation with `prefers-reduced-motion` support.

**5. TOS Testimonial Marquee** (`toaew-testimonial-marquee`)
A dual-row testimonial carousel with avatar cards, names, handles, and quotes. Row 1 scrolls left; row 2 scrolls in reverse by default. Edge fades, pause-on-hover, separate repeaters per row, and full card/typography styling. Pure CSS marquee with seamless duplicated tracks.

**6. TOS Case Study Slider** (`toaew-case-study-showcase`)
A tabbed case-study slider with logo, description, stats, CTA button, and feature image per slide. Pill tab switcher with sliding white indicator, per-slide accent and media panel colors, keyboard navigation, and responsive stacked layout.

**7. TOS Scrollable Tabs** (`toaew-scrollable-tabs`)
Horizontally scrollable pill tabs where every tab holds an Elementor container — drop any widgets into each pane. Keyboard navigation (arrows, Home/End).

**8. TOS Pie & Doughnut Chart** (`toaew-pie-chart`)
Pie / doughnut chart drawn as SVG with no third-party library: slice labels, tooltips, click-to-explode, legend in four positions, light/dark palettes, sweep-in animation, and a screen-reader data table.

**9. TOS Scroll Fill Text** (`toaew-scroll-text-fill`)
Word-by-word color fill driven by page scroll.

**10. TOS Vertical Image Tabs** (`toaew-vertical-image-tabs`)
Vertical tab list with icons and subtitles that swaps a large image panel.

**11. TOS Sticky Batch Gallery** (`toaew-scroll-gallery`)
Pinned portrait gallery that advances through image batches as you scroll.

**12. TOS Horizontal Scroll Gallery** (`toaew-horizontal-scroll-gallery`)
Pinned image row where vertical scrolling moves the row horizontally (either direction).

**13. TOS Glow Icon Box** (`toaew-feature-glow-icon`)
Icon on a soft blurred glow with heading and paragraph.

**14. TOS Zigzag Steps** (`toaew-process-zigzag`)
Alternating how-it-works steps with media cards and a scroll-drawn connector line.

**15. TOS Testimonial Grid** (`toaew-testimonial-boxes`)
Grid of quote cards with avatar, name and role.

**16. TOS Journey Timeline** (`toaew-journey-insights`)
Numbered journey steps with icons plus a row of value highlights.

= Added in 1.20.0 =

**17. TOS Stacking Cards** — cards pin and stack while scrolling; cards underneath scale down and dim; equal heights, hold at the end, image position per device, text position and alignment, whole-card link, icon, badge, two buttons, automatic numbering, or an Elementor template as the card; each card's own colours or the same (Global) colours for all.
**18. TOS Scroll Image Sequence** — Apple-style frame scrubbing on a canvas with progressive preloading, phone frame-skipping, timed captions.
**19. TOS Sticky Split Section** — sticky media column that cross-fades as steps scroll past; stacks on tablet/mobile.
**20. TOS Scroll Timeline** — line fills with scroll, milestones activate; alternating or single-side layout.
**21. TOS Before & After Slider** — drag, touch, hover-follow and keyboard comparison; horizontal or vertical.
**22. TOS Bar, Line & Area Chart** — grouped/stacked bars, smooth lines, stacked areas, tooltips, accessible data table.
**23. TOS Pricing Toggle** — Monthly/Yearly switch that shows/hides any element with the CSS class toaew-{group}-monthly / -yearly and switches TOS Pricing Comparison Table prices.
**24. TOS Image Hotspots** — positioned pins with popovers (image, text, link) and a guided-tour mode.
**25. TOS Mega Menu** — panels from saved Elementor templates (any Elementor/Pro content), link columns or text; full/container/custom width; keyboard accessible; mobile accordion.
**26. TOS Feature Accordion** — accordion feature list with synced media and autoplay progress.
**27. TOS Bento Grid** — per-card column/row spans per breakpoint or 6 layout patterns, 7 card designs, badge / eyebrow / button per card, whole-card links, image above / below / left / right with cover or contain, content alignment (top, center, bottom, space between / evenly / around), hover effects.
**28. TOS Spotlight Cards** — cursor-following border and inner glow across a card grid.
**29. TOS Gradient Background** — mesh / flowing / aurora backgrounds with grain; standalone hero or background of its parent container.
**30. TOS Animated Headline** — typewriter, scramble/decode, split reveal and animated highlight marks.
**31. TOS Logo Marquee** — seamless one- or two-row logo strip with grayscale hover.
**32. TOS Stats Counter** — count-up statistics with prefixes, suffixes, decimals and separators.
**33. TOS Process Steps** — numbered steps grouped into phases with sequentially drawn arrow rails; vertical timeline on phones.
**34. TOS Ratings & Reviews** — rating score cards plus a pausable quote marquee or grid.
**35. TOS Review Carousel** — review cards only: continuous drift or swipe slider (arrows, dots / progress / counter, autoplay, loop, mouse drag), with its own tablet and mobile mode (drift, slider or stacked list with "Show more"), next-card peek, cards per view, line limit and per-device visibility.

**36. TOS Testimonial Wall** — columns of review cards drifting up and down in opposite directions; one column, a sideways marquee or a stacked list on phones.
**37. TOS Scroll Video** — a video card that grows to full screen while scrolling, with split headline, overlay, sound button, scrub mode and "watch full video" lightbox.
**38. TOS Mask Zoom Hero** — a giant word, logo or shape as a window onto video or an image; scrolling zooms through it into the full media.
**39. TOS Infinite Canvas** — an endless, draggable field of project tiles with momentum, idle drift and a detail view; swipe row or grid on phones.
**40. TOS Interactive Globe** — a dotted WebGL globe with markers, arcs, cards and a synced location list; 400+ searchable preset cities; address, phone, email and opening hours per place, shown in the card, a details panel or under each list item.
**41. TOS Physics Playground** — pills, logos, stickers or icons that fall with real gravity and can be grabbed and thrown.
**43. TOS Smart Header** — a complete, sticky, responsive site header: 12 layouts per device, dropdowns and mega panels, buttons and icons placed per device, search, cart, drawer, transparent mode, scrolled styles and automatic text colour.
**42. TOS Button Pro** — one button, 20 styles: text roll, scramble, typewriter, text + icon shift, directional fill, liquid fill, gooey blob, stagger bars, pixel dissolve, morphing pill, border beam, spotlight glow, shimmer, neon aurora, liquid glass, 3D press, tilt, confetti burst, hold to confirm, elastic.

= Dynamic content (posts, custom post types, archives) =

**44. TOS Smart Posts Grid** — posts from any post type, taxonomy, author, hand-picked IDs, related posts or the current archive / search page. Layouts: grid, masonry, list, featured first post and **carousel with 1, 2 or 3 rows per slide** (e.g. 9 cards as a 3 × 3 slide), set per device, with arrows, dots, autoplay, loop and next-slide peek. Card designs: classic, overlay, side, minimal, hover reveal or your own Elementor template. Pagination: numbers (real links), load more or infinite scroll.
**45. TOS Posts Filter Bar** — category chips, dropdowns, checkboxes, live search and sort that update every Smart Posts Grid with the same group ID without reloading; shareable filter URLs; a "Filters" bottom sheet on phones.
**46. TOS Magazine Hero** — one lead story plus 2–4 more in five editorial layouts, from any query; stacked list or swipe carousel on phones.
**47. TOS Reading Progress + TOC** — table of contents built from the article headings with the current section highlighted, reading progress bar and reading time ("6 min left"); sticky in a sidebar; floating pill and bottom sheet on phones.

**48. TOS Color Pop Sections** — a dot or shape (circle, square, diamond, star, heart and more), placed anywhere or as the full stop of a big title, shows the next section's colour; scrolling, tapping or hovering makes it grow until it fills the screen. The old content fades, the new title slides in line by line. Text, image or an Elementor template per section.

**49. TOS Hover Color Section** — hovering, tapping or tabbing to a button changes the background and text colours of the section, a parent container or the whole page, with a fade, a wipe or colour growing out of the button.

**50. TOS Food Menu** — restaurant and café menus: categories with dishes (price, old price, description, image, tags, sizes, chef's pick, sold out). Tabs, one long list with jump links, or accordion; 6 dish designs, 5 tab styles, colour schemes that follow your Global Colors and Fonts, search, sticky tabs, phone dropdown, links that open a category (#breakfast).

**51. TOS Milestone Timeline** — dated milestones on a line: date with an optional badge ("Next"), marker, text. Horizontal (scrolls sideways with arrows when there are more than fit), zigzag, vertical or alternating; turns vertical on phones. Ring, dot, number, icon, square or diamond markers (numbers and icons filled or in a ring), an optional icon beside each heading — also good for numbered "how it works" steps; the current milestone is highlighted and can be picked from the dates automatically (stays right on cached pages); the line can colour up to it. Follows your Global Colors and Fonts.

Infinite Canvas, Testimonial Wall and Scroll Timeline can also take their items from posts (Content Source → Posts): featured image, title, excerpt, terms and custom fields (ACF, JetEngine, Meta Box) are mapped automatically.

= More style options on every widget =

Each widget's Style tab now ends with extra sections for its cards, texts, images, icons and buttons (e.g. "Cards · Box & Hover", "Title · Text", "Card Images · Image"):

* **Boxes / cards:** background (colour or gradient), border, corner radius, shadow, padding, opacity, max width / min height — with Normal, Hover and (where it applies) Active tabs; hover move up / down, scale and speed.
* **Texts:** typography, colour, hover colour, active colour, text shadow, alignment, max width, margin; badges and labels also get background, padding and radius.
* **Images:** width, height, aspect ratio, fit, focus point, radius, border, CSS filters, opacity and hover zoom.
* **Icons:** size, box size, colours, background, border, radius, rotation, hover move / scale.
* **Buttons:** typography, padding, height, radius, border, Normal / Hover / Active colours and shadow.

Sizes, spacing and alignment can be set separately for desktop, tablet and mobile. Everything starts empty, so existing designs do not change.

= Speed: only what you use loads =

* A widget's CSS and JavaScript only load on pages where it is used (always on).
* **Elementor → TOS Design** lists every widget with where it is used. Switch off widgets you don't need and their code is not loaded at all; "Switch off all unused" does it in one click.

= Site-wide effects (Site Settings → TOS Effects) =

* **Custom Cursor** — dot + ring, dot, ring, blob or crosshair; grows over links; per element (Advanced → TOS Cursor & Magnetic): label, image or hidden cursor, and **Magnetic** elements that lean toward the mouse. Desktop only; phones and tablets keep their normal behaviour.
* **Grain Overlay** — film grain, paper, digital noise, scanlines or halftone over the whole site, or per container / section (Style → TOS Grain). Pure CSS textures, nothing to download.
* Page Settings → TOS Effects turns either off for one page.

Titles in several widgets support {curly braces} to highlight words.

= Design principles behind every widget =

* **No external requests.** All CSS/JS ships with the plugin; nothing is loaded from CDNs and demo content uses Elementor's local placeholder image.
* **Nothing loads site-wide.** Each widget registers its CSS/JS via `get_style_depends()` / `get_script_depends()`, so files are only enqueued on pages where that specific widget is actually placed.
* **Zero style leakage.** Every widget uses its own unique class namespace (`toaew-btn-one`, `toaew-btn-two`, `toaew-pct`, `toaew-ticker`, `toaew-tmarquee`, `toaew-cstudy`) and its own CSS custom-property namespace.
* **Accessible by default:** semantic tags (`<a>`/`<button>`, ARIA table roles on the pricing grid), `aria-label` fallbacks, visible `:focus-visible` rings, and `prefers-reduced-motion` support.
* **Escaped output:** all dynamic text uses `esc_html()`, all attributes use `esc_attr()`, all links go through Elementor's `add_link_attributes()` (which escapes via `esc_url()` internally), and the two rich-text-capable fields (header/plan descriptions) use `wp_kses_post()`.

== Installation ==

1. Make sure [Elementor](https://wordpress.org/plugins/elementor/) is installed and activated.
2. Upload the `techoven-advanced-elementor-widgets` folder to `/wp-content/plugins/`, or upload the zip via **Plugins → Add New → Upload Plugin**.
3. Activate **TOS Design for Elementor** through the **Plugins** screen.
4. Edit any page with Elementor. Open the widget panel and look for the **TOS Design** category.

== Frequently Asked Questions ==

= Why do I see an error notice in wp-admin? =

This plugin requires Elementor. Install and activate Elementor, then the notice will disappear and the plugin will boot normally.

= Are CSS and JS loaded on every page? =

No. Each widget's stylesheet and script is only enqueued on pages where that widget is actually used, via Elementor's `get_style_depends()` / `get_script_depends()` mechanism.

= Can I use both buttons, or a button and the pricing table, on the same page? =

Yes. Each widget uses a fully separate CSS class prefix and CSS variable namespace, so they never interfere with each other or with your theme's buttons/tables.

= Does the pricing table integrate with WooCommerce or pull live prices? =

No. See **Known Limitations** below.

= Do the widgets follow my custom Elementor breakpoints? =

Yes. With custom breakpoints (Site Settings → Layout → Breakpoints) the plugin writes adjusted copies of its stylesheets to wp-content/uploads/toaew-css/ and loads those. With default breakpoints nothing is written.

= Sticky / pinned widgets don't pin =

Stacking Cards, Pinned Split, Image Sequence, the scroll galleries and the pricing table's sticky header need no "overflow" on their parent elements. If your theme sets overflow-x: hidden on the page, the plugin switches it to the equivalent overflow-x: clip automatically. If a parent container has Overflow set to Hidden in Elementor, set it back to Default (the editor console names the element).

= Can Elementor Pro widgets switch prices with TOS Pricing Toggle? =

Yes. Add the CSS class toaew-billing-monthly or toaew-billing-yearly to any widget, or use the shortcode [toaew_switch monthly="$9" yearly="$90"] (e.g. through Pro's Shortcode dynamic tag in a Price Table).

= Can the Mega Menu use my WordPress menu? =

Yes: Items Source → WordPress menu. Sub-items become the panel; third-level items become columns. The current page is highlighted automatically.

= Content Security Policy =

Like Elementor itself, the widgets use inline style attributes, so a CSP must allow style-src 'unsafe-inline'.

= Running the tests =

Developers can run php tests/run.php (PHP 7.4+, optional Node.js for JS syntax checks). The tests folder is excluded from release builds via .distignore and refuses to run through a web request.

= I updated the plugin and a widget looks unstyled =

The plugin clears Elementor's generated CSS automatically after each update. If you use a page cache or CDN, purge it too. You can also run **Elementor → Tools → Regenerate CSS & Data**.

== Known Limitations ==

* **No WooCommerce integration.** Prices, currencies, and billing periods are static text entered in the editor; nothing is pulled from WooCommerce products or subscriptions.
* **No dynamic pricing API.** There is no support for live/remote pricing feeds, currency conversion, or A/B price testing.
* **Pricing table supports a maximum of 4 plan columns.** The "Number of Plans" control is capped at 2–4; additional plans in the repeater beyond the selected count are ignored.
* The pricing table's "Stacked Cards" mobile layout duplicates plan/feature markup (hidden via CSS/media query) so it can reflow without JavaScript; this is intentional and does not affect accessibility, since the inactive block is not screen-reader visible.
* No dedicated unit/integration test suite ships with the plugin.

== Changelog ==

= 0.9.13 =
* Fix: 0.9.12 could cause a 500 error when activating the plugin or saving in Elementor.

= 0.9.12 =
* Fix: icons picked inside list items (Milestone Timeline steps, Food Menu categories and other widgets) could be missing on the live site, because their icon font was not loaded.
* Milestone Timeline: with no Date / Heading, the Title shows beside the heading icon as the heading.

= 0.9.11 =
* Milestone Timeline: numbers (or icons) in a ring, an icon in a box beside each heading, and your own marker text ("A", "Q1") — for numbered "how it works" steps.

= 0.9.10 =
* New widget: Milestone Timeline. Dates on a line with badges and a highlighted current milestone (set by hand or from the dates); horizontal, zigzag, vertical or alternating; sideways scrolling with arrows; follows your Global Colors and Fonts.
* Fix: Food Menu was invisible on the live site (shown only in the editor). Its "Dishes Appear" setting used a name Elementor reads as an entrance animation.
* Fix: with Elementor Pro, the Sticky settings of Food Menu, Reading Progress + TOC and Smart Header clashed with Pro's own Sticky setting. Settings you saved before are kept.

= 0.9.9 =
* New widget: Food Menu. Categories and dishes with prices, images, tags, sizes, highlight and sold out; tabs, list with jump links or accordion; 6 dish designs, 5 tab styles, colour schemes based on your Global Colors and Fonts; search, sticky tabs, phone dropdown.

= 0.9.8 =
* 2 new widgets: Color Pop Sections (a dot or shape grows into the next section on scroll, tap or hover) and Hover Color Section (buttons change the section's background and text colours).
* Bento Grid: per-card ID (link to a card from the header) and CSS classes, plus a setting for the space above a linked card so a sticky header does not cover it.

= 0.9.7 =
* Stacking Cards: portrait images, uneven heights, cards taller than the screen and the stack's exit are fixed; hold at the end; new layout options (image position per device, width, height, fit, focus; text position and alignment) and content options (whole-card link, icon, badge, second button, automatic numbering, Elementor template as a card); per-card ID (link to a card from the header) and CSS classes; card text uses the rich text editor.

= 0.9.6 =
* Many more style options on 43 widgets: box, text, image, icon and button controls with Normal / Hover / Active tabs and per-device sizes.
* Fix: Button Pro text roll no longer leaves the tails of p / y / g visible at the top on hover.
* Interactive Globe: 400+ searchable cities (Ottawa, Islamabad, Dubai, Sharjah…), address / phone / email / hours per place, details panel, alignment and text colour controls; line breaks in card text are kept.
* Bento Grid: badge, eyebrow and button per card, whole-card links without a title, image position and fit, content alignment (incl. space between / evenly), 7 card designs and 6 layout patterns.
* Stacking Cards: "Same colours for all cards" option so Style / Global colours apply to every card; titles no longer take the Site Settings heading colour.
* Scroll Fill Text and Animated Headline: Justify alignment (with or without the last line).

= 0.9.5 =
* 4 new dynamic widgets: Smart Posts Grid (with 1–3 row carousel), Posts Filter Bar, Magazine Hero, Reading Progress + TOC.
* Infinite Canvas, Testimonial Wall and Scroll Timeline can be filled from posts / custom post types.

= 0.9.4 =
* New TOS Smart Header widget.
* Scripts load with defer; minified files in the release ZIP; updates from GitHub Releases; requires WordPress 6.3+ and Elementor 3.20+.

= 0.9.3 =
* New Widget Manager (Elementor → TOS Design): switch off unused widgets so their code never loads; usage scan with edit links.

= 0.9.2 =
* New TOS Button Pro: one button widget with 20 distinctive hover / click styles.

= 0.9.1 =
* 6 new widgets: Testimonial Wall, Scroll Video, Mask Zoom Hero, Infinite Canvas, Interactive Globe, Physics Playground.
* New Site Settings → TOS Effects: custom cursor with magnetic elements, and a grain overlay (site-wide or per section).
* Bundled libraries (MIT): cobe 2.0.1 (globe), Matter.js 0.20.0 (physics); loaded only on pages that use those widgets.

= 0.9.0 and earlier =
* First collection: 35 widgets (scroll storytelling, mega menu, charts, pricing, marquees, reviews, galleries and more), global colors / fonts support, custom breakpoints, accessibility and security hardening. These builds were numbered 1.0–1.23 internally during development; see changelog.txt for the full history.
