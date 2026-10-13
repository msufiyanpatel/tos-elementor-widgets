/**
 * TO Scroll Text Fill — word-by-word color fill driven by scroll.
 *
 * Progress maps the text block through a viewport window so the
 * last word fills before the section leaves (or the next section arrives).
 * Scrolling up reverses the fill.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-stf';
	var WORD = '.toaew-stf__word';

	/** @type {WeakMap<Element, {words: NodeListOf<Element>, start: number, end: number, softness: number}>} */
	var cache = new WeakMap();

	var ticking = false;
	var roots = [];

	/**
	 * Clamp a number between min and max.
	 *
	 * @param {number} value Value.
	 * @param {number} min   Min.
	 * @param {number} max   Max.
	 * @return {number}
	 */
	function clamp( value, min, max ) {
		return Math.min( max, Math.max( min, value ) );
	}

	/**
	 * Read numeric data attribute with fallback.
	 *
	 * @param {Element} el       Element.
	 * @param {string}  name     Attribute name.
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
	 * Whether reduced motion is preferred.
	 *
	 * @return {boolean}
	 */
	function prefersReducedMotion() {
		return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	/**
	 * Cache words + scroll window for one root.
	 *
	 * @param {Element} root Widget root.
	 */
	function prepare( root ) {
		var words = root.querySelectorAll( WORD );
		var start = dataNum( root, 'data-fill-start', 85 );
		var end = dataNum( root, 'data-fill-end', 30 );
		var softness = dataNum( root, 'data-softness', 40 ) / 100;

		if ( end >= start ) {
			end = Math.max( 0, start - 10 );
		}

		cache.set( root, {
			words: words,
			start: start / 100,
			end: end / 100,
			softness: clamp( softness, 0, 1 ),
		} );
	}

	/**
	 * Scroll progress 0–1 for this text block.
	 *
	 * 0 = text top at fill-start viewport line (near bottom).
	 * 1 = text top at fill-end viewport line (higher up) → fully filled.
	 *
	 * @param {Element} root Widget root.
	 * @param {Object}  meta Cached meta.
	 * @return {number}
	 */
	function getProgress( root, meta ) {
		var rect = root.getBoundingClientRect();
		var vh = window.innerHeight || document.documentElement.clientHeight;
		var startY = vh * meta.start;
		var endY = vh * meta.end;
		var range = startY - endY;

		if ( range <= 0 ) {
			return rect.top < endY ? 1 : 0;
		}

		return clamp( ( startY - rect.top ) / range, 0, 1 );
	}

	/**
	 * Whether we are inside Elementor editor preview.
	 *
	 * @return {boolean}
	 */
	function isEditMode() {
		return typeof elementorFrontend !== 'undefined' &&
			elementorFrontend.isEditMode &&
			elementorFrontend.isEditMode();
	}

	/**
	 * Apply fill state to each word from progress.
	 *
	 * @param {Object} meta Cached meta.
	 * @param {number} progress 0–1.
	 */
	function applyFill( meta, progress ) {
		var words = meta.words;
		var count = words.length;

		if ( ! count ) {
			return;
		}

		var soft = meta.softness;
		var cursor = progress * count;

		for ( var i = 0; i < count; i++ ) {
			var word = words[ i ];
			var local = cursor - i;

			word.classList.remove( 'is-mixing' );
			word.style.removeProperty( '--toaew-stf-word-mix' );
			word.style.opacity = '';
			word.style.color = '';

			if ( local >= 1 || ( soft <= 0 && local > 0 ) ) {
				word.classList.add( 'is-filled' );
			} else if ( local <= 0 ) {
				word.classList.remove( 'is-filled' );
			} else {
				var t = soft > 0 ? clamp( local / Math.max( soft, 0.01 ), 0, 1 ) : 1;
				word.classList.remove( 'is-filled' );
				word.classList.add( 'is-mixing' );
				word.style.setProperty( '--toaew-stf-word-mix', String( t ) );
			}
		}
	}

	/**
	 * Update one root.
	 *
	 * @param {Element} root Widget root.
	 */
	function updateRoot( root ) {
		if ( ! cache.has( root ) ) {
			prepare( root );
		}

		var meta = cache.get( root );

		if ( ! meta || ! meta.words.length ) {
			return;
		}

		if ( prefersReducedMotion() || isEditMode() ) {
			root.classList.add( 'is-reduced' );
			applyFill( meta, 1 );
			return;
		}

		root.classList.remove( 'is-reduced' );
		applyFill( meta, getProgress( root, meta ) );
	}

	/**
	 * RAF-throttled update of all instances.
	 */
	function onScroll() {
		if ( ticking ) {
			return;
		}

		ticking = true;
		window.requestAnimationFrame( function () {
			ticking = false;
			// Drop instances removed by editor re-renders.
			roots = roots.filter( function ( root ) {
				return root.isConnected;
			} );
			for ( var i = 0; i < roots.length; i++ ) {
				updateRoot( roots[ i ] );
			}
		} );
	}

	/**
	 * Collect roots and bind listeners once.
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

	/**
	 * Bind scroll/resize once.
	 */
	function bindListeners() {
		if ( listenersBound ) {
			return;
		}

		listenersBound = true;
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll, { passive: true } );
	}

	/**
	 * Boot all instances.
	 */
	function boot() {
		refreshRoots();
		bindListeners();
		onScroll();
	}

	// Re-measure after fonts/images settle (text may re-wrap).
	window.addEventListener( 'load', onScroll );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}

	var elementorHookRegistered = false;

	/**
	 * Register Elementor frontend hook.
	 *
	 * @return {boolean}
	 */
	function registerElementorHook() {
		if ( elementorHookRegistered ) {
			return true;
		}

		if ( typeof window.elementorFrontend === 'undefined' || ! elementorFrontend.hooks ) {
			return false;
		}

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/toaew-scroll-text-fill.default',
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
