/**
 * TO Scroll Gallery — pin section and advance image batches on scroll.
 *
 * Smooth crossfade between batches using shared absolute slots
 * (no flex reflow). Staggered enter/leave; scroll-up reverses direction.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-sg';
	var ITEM = '.toaew-sg__item';
	var DURATION_MS = 700;
	var STAGGER_MS = 55;

	/** @type {WeakMap<Element, Object>} */
	var cache = new WeakMap();
	var roots = [];
	var ticking = false;

	/**
	 * @param {number} v Value.
	 * @param {number} min Min.
	 * @param {number} max Max.
	 * @return {number}
	 */
	function clamp( v, min, max ) {
		return Math.min( max, Math.max( min, v ) );
	}

	/**
	 * @return {boolean}
	 */
	function prefersReducedMotion() {
		return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	/**
	 * @return {boolean}
	 */
	function isEditMode() {
		return typeof elementorFrontend !== 'undefined' &&
			elementorFrontend.isEditMode &&
			elementorFrontend.isEditMode();
	}

	/**
	 * @param {Element} el Element.
	 * @param {string}  name Attr.
	 * @param {number}  fallback Default.
	 * @return {number}
	 */
	function dataNum( el, name, fallback ) {
		var raw = el.getAttribute( name );
		if ( null === raw || '' === raw ) {
			return fallback;
		}
		var n = parseFloat( raw );
		return isNaN( n ) ? fallback : n;
	}

	/**
	 * Read active visible count from CSS (Elementor responsive / media fallbacks).
	 *
	 * @param {Element} el Root.
	 * @param {number}  fallback Default.
	 * @return {number}
	 */
	function readVisible( el, fallback ) {
		var raw = window.getComputedStyle( el ).getPropertyValue( '--toaew-sg-visible' ).trim();
		var n = parseFloat( raw );
		if ( ! isNaN( n ) && n > 0 ) {
			return Math.max( 3, Math.min( 8, Math.round( n ) ) );
		}
		return Math.max( 3, Math.min( 8, dataNum( el, 'data-visible', fallback ) ) );
	}

	/**
	 * Prepare meta + spacer height for one gallery.
	 *
	 * @param {Element} root Root.
	 */
	function prepare( root ) {
		if ( window.TOAEW && window.TOAEW.ensureSticky ) {
			window.TOAEW.ensureSticky( root );
		}

		var visible = readVisible( root, 6 );
		var total = dataNum( root, 'data-total', 0 );
		var pages = Math.max( 1, Math.ceil( total / visible ) || 1 );
		var scrollPct = dataNum( root, 'data-scroll-pct', 80 );
		var items = root.querySelectorAll( ITEM );
		var prev = cache.get( root );
		var visibleChanged = prev && prev.visible !== visible;

		// Do not write --toaew-sg-visible (CSS / Elementor own it).
		root.style.setProperty( '--toaew-sg-pages', String( pages ) );
		root.style.setProperty( '--toaew-sg-scroll', String( scrollPct ) );
		root.setAttribute( 'data-pages', String( pages ) );

		Array.prototype.forEach.call( items, function ( item ) {
			var index = parseInt( item.getAttribute( 'data-index' ) || '0', 10 );
			var slot = index % visible;
			var pageIndex = Math.floor( index / visible );

			item.setAttribute( 'data-slot', String( slot ) );
			item.setAttribute( 'data-page', String( pageIndex ) );
			item.style.setProperty( '--toaew-sg-slot', String( slot ) );
			item.style.setProperty( '--toaew-sg-stagger', String( slot ) );
		} );

		var vh = window.innerHeight || document.documentElement.clientHeight;
		var track = Math.max( vh, pages * ( scrollPct / 100 ) * vh );
		root.style.minHeight = track + 'px';

		cache.set( root, {
			visible: visible,
			total: total,
			pages: pages,
			scrollPct: scrollPct,
			items: items,
			page: visibleChanged ? -1 : ( prev && typeof prev.page === 'number' ? prev.page : -1 ),
			busy: false,
			pending: null,
			timer: prev && prev.timer ? prev.timer : null,
		} );
	}

	/**
	 * Which page should be visible from scroll progress.
	 *
	 * @param {Element} root Root.
	 * @param {Object}  meta Meta.
	 * @return {number}
	 */
	function getPage( root, meta ) {
		if ( meta.pages <= 1 ) {
			return 0;
		}

		var rect = root.getBoundingClientRect();
		var vh = window.innerHeight || document.documentElement.clientHeight;
		var track = root.offsetHeight - vh;

		if ( track <= 0 ) {
			return 0;
		}

		var scrolled = clamp( -rect.top, 0, track );
		var progress = scrolled / track;

		return Math.min( meta.pages - 1, Math.floor( progress * meta.pages ) );
	}

	/**
	 * Clear transition classes after animation ends.
	 *
	 * @param {Object} meta Meta.
	 */
	function clearTransitionClasses( meta ) {
		Array.prototype.forEach.call( meta.items, function ( item ) {
			item.classList.remove( 'is-entering', 'is-leaving' );
			if ( ! item.classList.contains( 'is-visible' ) ) {
				item.setAttribute( 'aria-hidden', 'true' );
			}
		} );
	}

	/**
	 * Crossfade to a page with staggered slot animation.
	 *
	 * @param {Element} root    Root.
	 * @param {Object}  meta    Meta.
	 * @param {number}  page    Target page.
	 * @param {boolean} animate Animate.
	 */
	function showPage( root, meta, page, animate ) {
		if ( meta.page === page ) {
			return;
		}

		// Queue if mid-transition so we never chop halfway.
		if ( meta.busy && animate ) {
			meta.pending = page;
			return;
		}

		var prev = meta.page;
		var forward = prev < 0 || page > prev;

		meta.page = page;

		root.classList.toggle( 'is-forward', forward );
		root.classList.toggle( 'is-reverse', ! forward );

		if ( ! animate || prefersReducedMotion() || prev < 0 ) {
			Array.prototype.forEach.call( meta.items, function ( item ) {
				var itemPage = parseInt( item.getAttribute( 'data-page' ) || '0', 10 );
				var on = itemPage === page;
				item.classList.toggle( 'is-visible', on );
				item.classList.remove( 'is-entering', 'is-leaving' );
				item.setAttribute( 'aria-hidden', on ? 'false' : 'true' );
				item.removeAttribute( 'hidden' );
			} );
			meta.busy = false;
			return;
		}

		meta.busy = true;

		Array.prototype.forEach.call( meta.items, function ( item ) {
			var itemPage = parseInt( item.getAttribute( 'data-page' ) || '0', 10 );
			var slot = parseInt( item.getAttribute( 'data-slot' ) || '0', 10 );
			item.style.setProperty( '--toaew-sg-stagger', String( slot ) );
			item.removeAttribute( 'hidden' );

			item.classList.remove( 'is-entering', 'is-leaving' );

			if ( itemPage === page ) {
				// Start off-screen then flip to visible on next frame.
				item.classList.add( 'is-entering' );
				item.classList.remove( 'is-visible' );
				item.setAttribute( 'aria-hidden', 'false' );
			} else if ( itemPage === prev ) {
				item.classList.add( 'is-leaving' );
				item.classList.remove( 'is-visible' );
				item.setAttribute( 'aria-hidden', 'true' );
			} else {
				item.classList.remove( 'is-visible' );
				item.setAttribute( 'aria-hidden', 'true' );
			}
		} );

		// Double rAF: paint entering in start state, then promote to visible.
		window.requestAnimationFrame( function () {
			window.requestAnimationFrame( function () {
				Array.prototype.forEach.call( meta.items, function ( item ) {
					var itemPage = parseInt( item.getAttribute( 'data-page' ) || '0', 10 );
					if ( itemPage === page ) {
						item.classList.add( 'is-visible' );
					}
				} );
			} );
		} );

		if ( meta.timer ) {
			window.clearTimeout( meta.timer );
		}

		var wait = DURATION_MS + ( meta.visible - 1 ) * STAGGER_MS + 80;

		meta.timer = window.setTimeout( function () {
			meta.timer = null;
			meta.busy = false;
			clearTransitionClasses( meta );

			if ( meta.pending !== null && meta.pending !== meta.page ) {
				var next = meta.pending;
				meta.pending = null;
				showPage( root, meta, next, true );
			} else {
				meta.pending = null;
			}
		}, wait );
	}

	/**
	 * Update one gallery.
	 *
	 * @param {Element} root Root.
	 */
	function updateRoot( root ) {
		if ( ! cache.has( root ) ) {
			prepare( root );
		}

		var meta = cache.get( root );
		if ( ! meta || ! meta.items.length ) {
			return;
		}

		if ( isEditMode() ) {
			showPage( root, meta, 0, false );
			return;
		}

		showPage( root, meta, getPage( root, meta ), true );
	}

	/**
	 * RAF scroll handler.
	 */
	function onScroll() {
		if ( ticking ) {
			return;
		}

		ticking = true;
		window.requestAnimationFrame( function () {
			ticking = false;
			for ( var i = 0; i < roots.length; i++ ) {
				updateRoot( roots[ i ] );
			}
		} );
	}

	/**
	 * Collect roots.
	 */
	function refreshRoots() {
		roots = Array.prototype.slice.call( document.querySelectorAll( ROOT ) );
		roots.forEach( function ( root ) {
			cache.delete( root );
			prepare( root );
			updateRoot( root );
		} );
	}

	var listenersBound = false;
	var lastWidth = window.innerWidth;

	function bindListeners() {
		if ( listenersBound ) {
			return;
		}
		listenersBound = true;
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', function () {
			// Ignore height-only resizes (mobile URL bar) — re-pinning there
			// changes the section height mid-scroll and makes the page jump.
			var width = window.innerWidth;
			if ( width === lastWidth ) {
				return;
			}
			lastWidth = width;
			roots = roots.filter( function ( root ) {
				return root.isConnected;
			} );
			roots.forEach( prepare );
			onScroll();
		}, { passive: true } );
	}

	function boot() {
		refreshRoots();
		bindListeners();
		onScroll();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}

	var elementorHookRegistered = false;

	function registerElementorHook() {
		if ( elementorHookRegistered ) {
			return true;
		}

		if ( typeof window.elementorFrontend === 'undefined' || ! elementorFrontend.hooks ) {
			return false;
		}

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/toaew-scroll-gallery.default',
			function ( $scope ) {
				var el = $scope[ 0 ];
				if ( ! el ) {
					return;
				}

				var root = el.querySelector( ROOT ) || el.closest( ROOT );
				if ( root ) {
					cache.delete( root );
					prepare( root );
					if ( roots.indexOf( root ) === -1 ) {
						roots.push( root );
					}
					bindListeners();
					updateRoot( root );
				}
			}
		);

		elementorHookRegistered = true;
		return true;
	}

	function initElementorIntegration() {
		var $ = window.jQuery;
		if ( ! $ ) {
			return;
		}

		$( window ).on( 'elementor/frontend/init', function () {
			registerElementorHook();
		} );

		registerElementorHook();
	}

	initElementorIntegration();
} )();
