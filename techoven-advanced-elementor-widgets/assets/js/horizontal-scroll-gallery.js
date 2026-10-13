/**
 * TO Horizontal Scroll Gallery
 *
 * Vertical page scroll drives a horizontal image track.
 * Scroll down → right-to-left (default). Scroll up → left-to-right.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-hsg';
	var TRACK = '.toaew-hsg__track';
	var VIEWPORT = '.toaew-hsg__viewport';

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
		var raw = window.getComputedStyle( el ).getPropertyValue( '--toaew-hsg-visible' ).trim();
		var n = parseFloat( raw );
		if ( ! isNaN( n ) && n > 0 ) {
			return Math.max( 3, Math.min( 8, Math.round( n ) ) );
		}
		return Math.max( 3, Math.min( 8, dataNum( el, 'data-visible', fallback ) ) );
	}

	/**
	 * Measure track overflow and pin height.
	 *
	 * @param {Element} root Root.
	 */
	function prepare( root ) {
		if ( window.TOAEW && window.TOAEW.ensureSticky ) {
			window.TOAEW.ensureSticky( root );
		}

		var track = root.querySelector( TRACK );
		var viewport = root.querySelector( VIEWPORT );

		if ( ! track || ! viewport ) {
			return;
		}

		var visible = readVisible( root, 5 );
		var scrollPct = dataNum( root, 'data-scroll-pct', 200 );
		var direction = root.getAttribute( 'data-direction' ) === 'ltr' ? 'ltr' : 'rtl';

		// Do not write --toaew-hsg-visible (CSS / Elementor own it).
		root.style.setProperty( '--toaew-hsg-scroll', String( scrollPct ) );

		var styles = window.getComputedStyle( root );
		var gap = parseFloat( styles.getPropertyValue( '--toaew-hsg-gap' ) ) || 18;
		var itemW = Math.max(
			100,
			( viewport.clientWidth - ( visible - 1 ) * gap ) / visible
		);
		root.style.setProperty( '--toaew-hsg-item-w', itemW.toFixed( 2 ) + 'px' );
		void track.offsetWidth;

		var maxX = Math.max( 0, track.scrollWidth - viewport.clientWidth );

		// Pin long enough to scrub the full horizontal distance comfortably.
		var vh = window.innerHeight || document.documentElement.clientHeight;
		var trackH = Math.max( vh * 1.2, ( scrollPct / 100 ) * vh );
		root.style.minHeight = trackH + 'px';

		cache.set( root, {
			track: track,
			viewport: viewport,
			maxX: maxX,
			direction: direction,
			scrollPct: scrollPct,
		} );
	}

	/**
	 * Scroll progress 0–1 through the pinned section.
	 *
	 * @param {Element} root Root.
	 * @return {number}
	 */
	function getProgress( root ) {
		var rect = root.getBoundingClientRect();
		var vh = window.innerHeight || document.documentElement.clientHeight;
		var track = root.offsetHeight - vh;

		if ( track <= 0 ) {
			return 0;
		}

		return clamp( -rect.top / track, 0, 1 );
	}

	/**
	 * Apply horizontal translate from vertical scroll progress.
	 *
	 * @param {Element} root Root.
	 */
	function updateRoot( root ) {
		if ( ! cache.has( root ) ) {
			prepare( root );
		}

		var meta = cache.get( root );
		if ( ! meta || ! meta.track ) {
			return;
		}

		if ( prefersReducedMotion() || isEditMode() ) {
			root.style.setProperty( '--toaew-hsg-x', '0px' );
			return;
		}

		// maxX is measured in prepare() (on resize / image load), never here:
		// reading scrollWidth every scroll frame forces a synchronous layout.
		if ( meta.maxX <= 0 ) {
			root.style.setProperty( '--toaew-hsg-x', '0px' );
			return;
		}

		var progress = getProgress( root );

		// rtl: start at the first image and slide left to reveal the rest.
		// ltr: start at the last image (track shifted fully left) and slide
		// right, so the movement is left → right and every image is shown.
		var x = meta.direction === 'ltr'
			? -( 1 - progress ) * meta.maxX
			: -progress * meta.maxX;

		root.style.setProperty( '--toaew-hsg-x', x.toFixed( 2 ) + 'px' );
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
			watchImages( root );
		} );
	}

	var listenersBound = false;

	function bindListeners() {
		if ( listenersBound ) {
			return;
		}
		listenersBound = true;
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', function () {
			// Mobile browsers fire resize when the URL bar shows/hides while
			// scrolling; re-pinning then would make the page jump. Only width
			// changes affect the layout here.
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

	var lastWidth = window.innerWidth;

	/**
	 * Re-measure a gallery when one of its images finishes loading.
	 *
	 * @param {Element} root Root.
	 */
	function watchImages( root ) {
		Array.prototype.forEach.call( root.querySelectorAll( 'img' ), function ( img ) {
			if ( img.complete ) {
				return;
			}
			img.addEventListener( 'load', function () {
				if ( root.isConnected ) {
					prepare( root );
					onScroll();
				}
			}, { once: true } );
		} );
	}

	function boot() {
		refreshRoots();
		bindListeners();
		onScroll();
	}

	// Fonts and late layout can shift sizes after DOMContentLoaded.
	window.addEventListener( 'load', function () {
		roots.forEach( prepare );
		onScroll();
	} );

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
			'frontend/element_ready/toaew-horizontal-scroll-gallery.default',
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
					watchImages( root );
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
