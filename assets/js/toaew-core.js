/**
 * TechOven widgets — shared frontend runtime (window.TOAEW).
 *
 * - register(): init each widget instance once, on page load and whenever
 *   Elementor (re)renders it in the editor preview.
 * - onFrame(): one shared, rAF-throttled scroll/resize loop for all
 *   scroll-driven widgets (callbacks for removed nodes are dropped).
 * - inView(), reducedMotion(), isEditMode(), formatNumber(), clamp().
 */
( function () {
	'use strict';

	if ( window.TOAEW && window.TOAEW.version ) {
		return;
	}

	var registry = [];
	var frameCallbacks = [];
	var ticking = false;
	var listening = false;
	var lastWidth = window.innerWidth;

	function clamp( value, min, max ) {
		return Math.min( max, Math.max( min, value ) );
	}

	function reducedMotion() {
		return !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );
	}

	function isEditMode() {
		return !! ( window.elementorFrontend && window.elementorFrontend.isEditMode && window.elementorFrontend.isEditMode() );
	}

	/**
	 * Initialise every not-yet-initialised root inside a scope.
	 *
	 * @param {Object}         entry Registry entry.
	 * @param {Element|Document} scope Search scope.
	 */
	function initIn( entry, scope ) {
		var roots = [];

		if ( scope.matches && scope.matches( entry.selector ) ) {
			roots.push( scope );
		}

		Array.prototype.push.apply( roots, scope.querySelectorAll ? scope.querySelectorAll( entry.selector ) : [] );

		roots.forEach( function ( root ) {
			if ( root.getAttribute( 'data-toaew-ready' ) === '1' ) {
				return;
			}
			root.setAttribute( 'data-toaew-ready', '1' );

			try {
				entry.init( root );
			} catch ( error ) {
				if ( window.console && window.console.error ) {
					window.console.error( '[TOAEW] ' + entry.name + ':', error );
				}
			}
		} );
	}

	function hookElementor( entry ) {
		if ( entry.hooked || ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}

		entry.hooked = true;
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/' + entry.name + '.default', function ( $scope ) {
			if ( $scope && $scope[ 0 ] ) {
				initIn( entry, $scope[ 0 ] );
			}
		} );
	}

	/**
	 * Register a widget initialiser.
	 *
	 * @param {string}   name     Elementor widget name (get_name()).
	 * @param {string}   selector Root element selector.
	 * @param {Function} init     Called once per root element.
	 */
	function register( name, selector, init ) {
		var entry = { name: name, selector: selector, init: init, hooked: false };
		registry.push( entry );

		if ( document.readyState === 'loading' ) {
			document.addEventListener( 'DOMContentLoaded', function () {
				initIn( entry, document );
			} );
		} else {
			initIn( entry, document );
		}

		hookElementor( entry );
	}

	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', function () {
			registry.forEach( hookElementor );
		} );
	}

	function runFrame( resized ) {
		frameCallbacks = frameCallbacks.filter( function ( item ) {
			if ( item.node && ! item.node.isConnected ) {
				return false;
			}
			try {
				item.fn( resized );
			} catch ( error ) {
				if ( window.console && window.console.error ) {
					window.console.error( '[TOAEW] frame:', error );
				}
			}
			return true;
		} );
	}

	function schedule( resized ) {
		if ( ticking ) {
			return;
		}
		ticking = true;
		window.requestAnimationFrame( function () {
			ticking = false;
			runFrame( resized );
		} );
	}

	/**
	 * Call fn on every scroll frame and on resize (fn receives `true` when the
	 * viewport width changed). Dropped automatically once `node` leaves the DOM.
	 *
	 * @param {Element}  node Owner element.
	 * @param {Function} fn   Callback.
	 */
	function onFrame( node, fn ) {
		frameCallbacks.push( { node: node, fn: fn } );

		if ( ! listening ) {
			listening = true;
			window.addEventListener( 'scroll', function () {
				schedule( false );
			}, { passive: true } );
			window.addEventListener( 'resize', function () {
				var width = window.innerWidth;
				var widthChanged = width !== lastWidth;
				lastWidth = width;
				schedule( widthChanged );
			}, { passive: true } );
			window.addEventListener( 'load', function () {
				schedule( true );
			} );
		}

		fn( true );
	}

	/**
	 * Run cb once when el becomes visible (immediately without IO support).
	 *
	 * @param {Element}  el        Element.
	 * @param {Function} cb        Callback.
	 * @param {number}   [threshold] Visible ratio (default 0.2).
	 */
	function inView( el, cb, threshold ) {
		if ( ! ( 'IntersectionObserver' in window ) ) {
			cb();
			return;
		}

		var io = new window.IntersectionObserver( function ( entries ) {
			if ( entries.some( function ( entry ) {
				return entry.isIntersecting;
			} ) ) {
				io.disconnect();
				cb();
			}
		}, { threshold: 'number' === typeof threshold ? threshold : 0.2 } );

		io.observe( el );
	}

	/**
	 * Format a number with a pattern such as "#,##0.##" or "#,##0,,.## M"
	 * (each comma right before the decimal point divides by 1,000).
	 *
	 * @param {number} value  Number.
	 * @param {string} format Pattern.
	 * @return {string}
	 */
	function formatNumber( value, format ) {
		format = ( 'string' === typeof format && format.trim() ) ? format : '#,##0.##';

		var match = /[#0][#0,.]*|\.[#0][#0,.]*/.exec( format );
		if ( ! match ) {
			return format;
		}

		var pattern = match[ 0 ];
		var prefix = format.slice( 0, match.index );
		var suffix = format.slice( match.index + pattern.length );
		var dot = pattern.indexOf( '.' );
		var intPat = dot === -1 ? pattern : pattern.slice( 0, dot );
		var decPat = dot === -1 ? '' : pattern.slice( dot + 1 ).replace( /,/g, '' );
		var scale = 0;

		while ( intPat && ',' === intPat.charAt( intPat.length - 1 ) ) {
			scale++;
			intPat = intPat.slice( 0, -1 );
		}

		var grouping = intPat.indexOf( ',' ) !== -1;
		var minInt = ( intPat.match( /0/g ) || [] ).length;
		var minDec = ( decPat.match( /0/g ) || [] ).length;
		var number = Number( value ) / Math.pow( 1000, scale );
		var negative = number < 0;
		var pieces = Math.abs( number ).toFixed( decPat.length ).split( '.' );
		var intPart = pieces[ 0 ].replace( /^0+/, '' );
		var decPart = pieces[ 1 ] || '';

		while ( decPart.length > minDec && '0' === decPart.charAt( decPart.length - 1 ) ) {
			decPart = decPart.slice( 0, -1 );
		}
		while ( intPart.length < Math.max( 1, minInt ) ) {
			intPart = '0' + intPart;
		}
		if ( grouping ) {
			intPart = intPart.replace( /\B(?=(\d{3})+(?!\d))/g, ',' );
		}

		return prefix + ( negative ? '-' : '' ) + intPart + ( decPart ? '.' + decPart : '' ) + suffix;
	}

	/**
	 * Elementor breakpoint (max-width px) — follows Site Settings, falls back
	 * to Elementor's defaults.
	 *
	 * @param {string} name mobile|tablet.
	 * @return {number}
	 */
	function breakpoint( name ) {
		var config = ( window.elementorFrontend && window.elementorFrontend.config ) || window.elementorFrontendConfig;
		var points = config && config.responsive && ( config.responsive.activeBreakpoints || config.responsive.breakpoints );
		var value = points && points[ name ] && points[ name ].value;
		return parseInt( value, 10 ) || ( 'tablet' === name ? 1024 : 767 );
	}

	function isMobile() {
		return window.innerWidth <= breakpoint( 'mobile' );
	}

	var stickyChecked = false;

	/**
	 * Make position: sticky work under common theme CSS.
	 *
	 * Many themes set overflow-x: hidden on <html>/<body> to stop sideways
	 * scrolling; that turns them into scroll containers and silently breaks
	 * every sticky element. overflow-x: clip gives the same visual result
	 * without the side effect, so it is swapped in (only on pages using a
	 * sticky widget, and never while a scroll lock is active). Other
	 * ancestors with overflow set are reported in the editor console.
	 *
	 * @param {Element} el Sticky widget root.
	 */
	function ensureSticky( el ) {
		if ( ! stickyChecked ) {
			stickyChecked = true;
			var clip = window.CSS && window.CSS.supports && window.CSS.supports( 'overflow-x', 'clip' );
			[ document.documentElement, document.body ].forEach( function ( node ) {
				var cs = window.getComputedStyle( node );
				if ( clip && 'hidden' === cs.overflowX && 'hidden' !== cs.overflowY ) {
					node.style.overflowX = 'clip';
				}
			} );
		}

		if ( ! isEditMode() || ! el ) {
			return;
		}

		for ( var node = el.parentElement; node && node !== document.body; node = node.parentElement ) {
			var style = window.getComputedStyle( node );
			if ( /(hidden|auto|scroll)/.test( style.overflowX + style.overflowY ) ) {
				if ( window.console && window.console.warn ) {
					window.console.warn( '[TOS Design] A parent element has "overflow: ' + style.overflowX + ' / ' + style.overflowY + '", which stops sticky pinning. Set its Overflow to "Default" in Elementor.', node );
				}
				break;
			}
		}
	}

	/**
	 * Parse a JSON data attribute safely.
	 *
	 * @param {Element} el   Element.
	 * @param {string}  name Attribute.
	 * @return {*}
	 */
	function data( el, name ) {
		try {
			return JSON.parse( el.getAttribute( name ) || 'null' );
		} catch ( error ) {
			return null;
		}
	}

	window.TOAEW = {
		version: '1',
		register: register,
		onFrame: onFrame,
		inView: inView,
		clamp: clamp,
		reducedMotion: reducedMotion,
		isEditMode: isEditMode,
		formatNumber: formatNumber,
		data: data,
		breakpoint: breakpoint,
		isMobile: isMobile,
		ensureSticky: ensureSticky,
	};
}() );
