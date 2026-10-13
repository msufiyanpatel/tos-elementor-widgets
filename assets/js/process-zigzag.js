/**
 * TO Process Zigzag — card-to-card connectors with scroll-draw animation.
 *
 * Paths start hidden and draw from card N → card N+1 as the user
 * scrolls through that gap (reverses on scroll up).
 */
( function () {
	'use strict';

	var ROOT = '.toaew-pz';
	var CARD = '.toaew-pz__card';
	var SVG = '.toaew-pz__connector';
	var GROUP = '.toaew-pz__connector-paths';

	/** @type {WeakMap<Element, {paths: SVGPathElement[], cards: NodeListOf<Element>}>} */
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
	 * Rounded elbow path: down → across → down.
	 *
	 * @param {number} x1 Start x.
	 * @param {number} y1 Start y.
	 * @param {number} x2 End x.
	 * @param {number} y2 End y.
	 * @return {string}
	 */
	function elbowPath( x1, y1, x2, y2 ) {
		var midY = y1 + ( y2 - y1 ) / 2;
		var radius = Math.min( 28, Math.abs( x2 - x1 ) / 2, Math.abs( y2 - y1 ) / 3 );

		if ( Math.abs( x2 - x1 ) < 4 ) {
			return 'M ' + x1 + ' ' + y1 + ' L ' + x2 + ' ' + y2;
		}

		var dir = x2 > x1 ? 1 : -1;
		var r = radius;

		return (
			'M ' + x1 + ' ' + y1 +
			' L ' + x1 + ' ' + ( midY - r ) +
			' Q ' + x1 + ' ' + midY + ' ' + ( x1 + dir * r ) + ' ' + midY +
			' L ' + ( x2 - dir * r ) + ' ' + midY +
			' Q ' + x2 + ' ' + midY + ' ' + x2 + ' ' + ( midY + r ) +
			' L ' + x2 + ' ' + y2
		);
	}

	/**
	 * Smooth S-curve.
	 *
	 * @param {number} x1 Start x.
	 * @param {number} y1 Start y.
	 * @param {number} x2 End x.
	 * @param {number} y2 End y.
	 * @return {string}
	 */
	function sCurvePath( x1, y1, x2, y2 ) {
		var dy = ( y2 - y1 ) / 2;
		return (
			'M ' + x1 + ' ' + y1 +
			' C ' + x1 + ' ' + ( y1 + dy ) + ', ' + x2 + ' ' + ( y2 - dy ) + ', ' + x2 + ' ' + y2
		);
	}

	/**
	 * Progress 0–1 for the gap between two cards (viewport scrub line).
	 *
	 * @param {Element} cardA From card.
	 * @param {Element} cardB To card.
	 * @return {number}
	 */
	function segmentProgress( cardA, cardB ) {
		var vh = window.innerHeight || document.documentElement.clientHeight;
		var a = cardA.getBoundingClientRect();
		var b = cardB.getBoundingClientRect();
		var line = vh * 0.48;
		var span = b.top - a.bottom;

		if ( span <= 1 ) {
			return a.bottom < line ? 1 : 0;
		}

		return clamp( ( line - a.bottom ) / span, 0, 1 );
	}

	/**
	 * Apply dashoffset from progress for one path.
	 *
	 * @param {SVGPathElement} path Path.
	 * @param {number}         progress 0–1.
	 * @param {boolean}        instant Show full / none without scrub.
	 */
	function applyProgress( path, progress, instant ) {
		var length = parseFloat( path.getAttribute( 'data-length' ) || '0' );

		if ( ! length ) {
			length = path.getTotalLength();
			path.setAttribute( 'data-length', String( length ) );
		}

		if ( instant ) {
			progress = 1;
		}

		path.style.strokeDasharray = String( length );
		path.style.strokeDashoffset = String( length * ( 1 - progress ) );
		path.setAttribute( 'data-progress', String( progress ) );
	}

	/**
	 * Rebuild SVG paths between cards.
	 *
	 * @param {Element} root Widget root.
	 */
	function drawConnectors( root ) {
		if ( ! root.classList.contains( 'has-connector' ) ) {
			cache.delete( root );
			return;
		}

		var svg = root.querySelector( SVG );
		var group = root.querySelector( GROUP );
		var cards = root.querySelectorAll( CARD );

		if ( ! svg || ! group || cards.length < 2 ) {
			return;
		}

		var rootRect = root.getBoundingClientRect();
		var width = root.offsetWidth;
		var height = root.offsetHeight;

		svg.setAttribute( 'width', String( width ) );
		svg.setAttribute( 'height', String( height ) );
		svg.setAttribute( 'viewBox', '0 0 ' + width + ' ' + height );

		var grad = svg.querySelector( 'linearGradient' );
		if ( grad ) {
			grad.setAttribute( 'x1', '0' );
			grad.setAttribute( 'y1', '0' );
			grad.setAttribute( 'x2', '0' );
			grad.setAttribute( 'y2', String( height ) );
		}

		var stroke = group.getAttribute( 'data-grad' ) || 'currentColor';
		var style = root.getAttribute( 'data-line-style' ) === 'scurve' ? 'scurve' : 'elbow';
		var html = '';

		for ( var i = 0; i < cards.length - 1; i++ ) {
			var a = cards[ i ].getBoundingClientRect();
			var b = cards[ i + 1 ].getBoundingClientRect();

			var x1 = a.left + a.width / 2 - rootRect.left;
			var y1 = a.bottom - rootRect.top;
			var x2 = b.left + b.width / 2 - rootRect.left;
			var y2 = b.top - rootRect.top;

			var d = style === 'scurve'
				? sCurvePath( x1, y1, x2, y2 )
				: elbowPath( x1, y1, x2, y2 );

			html +=
				'<path class="toaew-pz__connector-path" fill="none" stroke="' +
				stroke +
				'" d="' +
				d +
				'" />';
		}

		group.innerHTML = html;

		var paths = group.querySelectorAll( '.toaew-pz__connector-path' );
		Array.prototype.forEach.call( paths, function ( path ) {
			var length = path.getTotalLength();
			path.setAttribute( 'data-length', String( length ) );
			path.style.strokeDasharray = String( length );
			path.style.strokeDashoffset = String( length );
		} );

		cache.set( root, {
			paths: paths,
			cards: cards,
		} );

		updateRoot( root );
	}

	/**
	 * Scrub dash offsets from scroll.
	 *
	 * @param {Element} root Widget root.
	 */
	function updateRoot( root ) {
		var meta = cache.get( root );

		if ( ! meta || ! meta.paths.length ) {
			return;
		}

		var instant = prefersReducedMotion() || isEditMode();

		for ( var i = 0; i < meta.paths.length; i++ ) {
			var progress = instant
				? 1
				: segmentProgress( meta.cards[ i ], meta.cards[ i + 1 ] );
			applyProgress( meta.paths[ i ], progress, instant );
		}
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
			roots = roots.filter( function ( root ) {
				return root.isConnected;
			} );
			for ( var i = 0; i < roots.length; i++ ) {
				updateRoot( roots[ i ] );
			}
		} );
	}

	/**
	 * Collect roots and rebuild.
	 */
	function refreshAll() {
		roots = Array.prototype.slice.call( document.querySelectorAll( ROOT ) );
		roots.forEach( function ( root ) {
			drawConnectors( root );
			observe( root );
		} );
		onScroll();
	}

	var resizeTimer = null;

	function onResize() {
		window.clearTimeout( resizeTimer );
		resizeTimer = window.setTimeout( refreshAll, 100 );
	}

	/**
	 * Redraw connectors whenever a widget's box changes size (lazy images,
	 * web fonts, accordion/tab reveal) instead of polling with timeouts.
	 */
	var resizeObserver = 'ResizeObserver' in window
		? new window.ResizeObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.target.isConnected ) {
					drawConnectors( entry.target );
				}
			} );
		} )
		: null;

	function observe( root ) {
		if ( resizeObserver && ! root.hasAttribute( 'data-toaew-pz-observed' ) ) {
			root.setAttribute( 'data-toaew-pz-observed', '1' );
			resizeObserver.observe( root );
		}
	}

	window.addEventListener( 'load', refreshAll );
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onResize, { passive: true } );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', refreshAll );
	} else {
		refreshAll();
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
			'frontend/element_ready/toaew-process-zigzag.default',
			function ( $scope ) {
				var el = $scope[ 0 ];
				if ( ! el ) {
					return;
				}

				var root = el.querySelector( ROOT ) || el.closest( ROOT );
				if ( root ) {
					if ( roots.indexOf( root ) === -1 ) {
						roots.push( root );
					}
					drawConnectors( root );
					observe( root );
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
