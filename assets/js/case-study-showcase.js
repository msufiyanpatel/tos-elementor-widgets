/**
 * TO Case Study Showcase — per-slide dots that become thin loaders on their turn.
 */
( function () {
	'use strict';

	var ROOT = '.toaew-cstudy';
	var LOADER = '.toaew-cstudy__loader';
	var ITEM = '.toaew-cstudy__loader-item';
	var PANEL = '.toaew-cstudy__panel';
	var FILL = '.toaew-cstudy__item-fill';
	var ACTIVE = 'is-active';
	var LOADING = 'is-loading';
	var ANIM_NAME = 'toaew-cstudy-load';

	/**
	 * Pending auto-advance per widget: timeout id, when it started and how
	 * long it was scheduled for (so a paused timer can resume where it left).
	 *
	 * @type {WeakMap<Element, {id: number, start: number, ms: number}>}
	 */
	var advanceTimers = new WeakMap();

	/** @type {WeakMap<Element, number>} Remaining ms while paused. */
	var pausedRemaining = new WeakMap();

	/**
	 * Whether autoplay is enabled for this widget.
	 *
	 * @param {Element} loader Loader root.
	 * @return {boolean}
	 */
	function hasAutoplay( loader ) {
		return parseInt( loader.getAttribute( 'data-autoplay-ms' ) || '0', 10 ) > 0;
	}

	/**
	 * Load duration in milliseconds.
	 *
	 * @param {Element} loader Loader root.
	 * @return {number}
	 */
	function loadDurationMs( loader ) {
		return Math.max( 1000, parseInt( loader.getAttribute( 'data-autoplay-ms' ) || '8000', 10 ) );
	}

	/**
	 * Whether the pointer or keyboard focus is inside the widget (autoplay
	 * pauses so people can read and interact — WCAG 2.2.2).
	 *
	 * @param {Element} root Widget root.
	 * @return {boolean}
	 */
	function isHeld( root ) {
		return root.getAttribute( 'data-hover' ) === '1' || root.getAttribute( 'data-focus' ) === '1';
	}

	/**
	 * Pause / resume the active item's fill animation.
	 *
	 * @param {Element} root  Widget root.
	 * @param {string}  state running|paused.
	 */
	function setFillState( root, state ) {
		var fill = root.querySelector( ITEM + '.' + LOADING + ' ' + FILL );
		if ( fill ) {
			fill.style.animationPlayState = state;
		}
	}

	/**
	 * Clear any pending auto-advance timer.
	 *
	 * @param {Element} root Widget root.
	 */
	function clearAdvanceTimer( root ) {
		if ( advanceTimers.has( root ) ) {
			window.clearTimeout( advanceTimers.get( root ).id );
			advanceTimers.delete( root );
		}
		pausedRemaining.delete( root );
	}

	/**
	 * Schedule auto-advance after the load duration.
	 *
	 * @param {Element} root Widget root.
	 * @param {number}  [ms] Override delay (used when resuming).
	 */
	function scheduleAdvance( root, ms ) {
		clearAdvanceTimer( root );

		var loader = root.querySelector( LOADER );
		if ( ! loader || ! hasAutoplay( loader ) ) {
			return;
		}

		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}

		var delay = 'number' === typeof ms ? ms : loadDurationMs( loader );

		if ( isHeld( root ) ) {
			pausedRemaining.set( root, delay );
			setFillState( root, 'paused' );
			return;
		}

		advanceTimers.set( root, {
			start: Date.now(),
			ms: delay,
			id: window.setTimeout( function () {
				advanceTimers.delete( root );
				advanceSlide( root );
			}, delay ),
		} );
	}

	/**
	 * Pause autoplay, remembering the remaining time.
	 *
	 * @param {Element} root Widget root.
	 */
	function pauseAutoplay( root ) {
		if ( ! advanceTimers.has( root ) ) {
			return;
		}

		var timer = advanceTimers.get( root );
		window.clearTimeout( timer.id );
		advanceTimers.delete( root );
		pausedRemaining.set( root, Math.max( 0, timer.ms - ( Date.now() - timer.start ) ) );
		setFillState( root, 'paused' );
	}

	/**
	 * Resume autoplay once neither hover nor focus holds it.
	 *
	 * @param {Element} root Widget root.
	 */
	function resumeAutoplay( root ) {
		if ( isHeld( root ) || ! pausedRemaining.has( root ) ) {
			return;
		}

		var remaining = pausedRemaining.get( root );
		pausedRemaining.delete( root );
		setFillState( root, 'running' );
		scheduleAdvance( root, remaining );
	}

	/**
	 * Restart fill animation on one loader item.
	 *
	 * @param {Element} item   Loader item button.
	 * @param {Element} loader Loader root.
	 */
	function restartItemFill( item, loader ) {
		var fill = item.querySelector( FILL );
		if ( ! fill || ! loader ) {
			return;
		}

		var ms = loadDurationMs( loader );
		fill.style.animationPlayState = '';
		fill.style.animation = 'none';
		fill.style.transform = 'scaleX(0)';
		void fill.offsetWidth;
		fill.style.animation = ANIM_NAME + ' ' + ms + 'ms linear forwards';
	}

	/**
	 * Collapse an item back to a dot (end of its load turn).
	 *
	 * @param {Element} item Loader item.
	 */
	function collapseItem( item ) {
		item.classList.remove( LOADING );
		var fill = item.querySelector( FILL );
		if ( fill ) {
			fill.style.animation = 'none';
			fill.style.transform = 'scaleX(0)';
		}
	}

	/**
	 * Expand the active item into a thin loading bar.
	 *
	 * @param {Element} item   Loader item.
	 * @param {Element} root   Widget root.
	 */
	function expandItem( item, root ) {
		var loader = root.querySelector( LOADER );
		item.classList.add( LOADING );
		restartItemFill( item, loader );
		scheduleAdvance( root );
	}

	/**
	 * Activate a slide by index.
	 *
	 * @param {Element} root    Widget root.
	 * @param {number}  index   Zero-based slide index.
	 * @param {boolean} restart Whether to start the load animation.
	 */
	function setActive( root, index, restart ) {
		var loader = root.querySelector( LOADER );
		var items = root.querySelectorAll( ITEM );
		var panels = root.querySelectorAll( PANEL );

		if ( ! loader || ! items.length || index < 0 || index >= items.length ) {
			return;
		}

		clearAdvanceTimer( root );

		var autoplay = hasAutoplay( loader );

		Array.prototype.forEach.call( items, function ( item, i ) {
			var on = i === index;
			item.classList.toggle( ACTIVE, on );
			item.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			item.setAttribute( 'tabindex', on ? '0' : '-1' );

			if ( ! on ) {
				collapseItem( item );
			}
		} );

		Array.prototype.forEach.call( panels, function ( panel, i ) {
			var on = i === index;
			panel.classList.toggle( ACTIVE, on );
			panel.setAttribute( 'aria-hidden', on ? 'false' : 'true' );
		} );

		root.setAttribute( 'data-active', String( index ) );

		var activeItem = items[ index ];
		if ( autoplay && false !== restart ) {
			expandItem( activeItem, root );
		} else if ( autoplay && activeItem.classList.contains( LOADING ) ) {
			restartItemFill( activeItem, loader );
			scheduleAdvance( root );
		} else {
			collapseItem( activeItem );
		}
	}

	/**
	 * Advance to the next slide after the current load completes.
	 *
	 * @param {Element} root Widget root.
	 */
	function advanceSlide( root ) {
		var items = root.querySelectorAll( ITEM );
		if ( items.length < 2 ) {
			return;
		}

		var current = parseInt( root.getAttribute( 'data-active' ) || '0', 10 );
		var currentItem = items[ current ];

		if ( currentItem ) {
			collapseItem( currentItem );
		}

		var next = ( current + 1 ) % items.length;

		window.setTimeout( function () {
			setActive( root, next, true );
		}, 120 );
	}

	/**
	 * Bind loader events once per instance.
	 *
	 * @param {Element} root   Widget root.
	 * @param {Element} loader Loader element.
	 */
	function bindLoader( root, loader ) {
		if ( loader.getAttribute( 'data-toaew-cstudy-bound' ) === '1' ) {
			return;
		}

		loader.setAttribute( 'data-toaew-cstudy-bound', '1' );

		root.addEventListener( 'mouseenter', function () {
			root.setAttribute( 'data-hover', '1' );
			pauseAutoplay( root );
		} );

		root.addEventListener( 'mouseleave', function () {
			root.removeAttribute( 'data-hover' );
			resumeAutoplay( root );
		} );

		root.addEventListener( 'focusin', function () {
			root.setAttribute( 'data-focus', '1' );
			pauseAutoplay( root );
		} );

		root.addEventListener( 'focusout', function ( e ) {
			if ( e.relatedTarget && root.contains( e.relatedTarget ) ) {
				return;
			}
			root.removeAttribute( 'data-focus' );
			resumeAutoplay( root );
		} );

		loader.addEventListener( 'animationend', function ( e ) {
			if ( e.animationName !== ANIM_NAME ) {
				return;
			}

			if ( ! e.target.matches( FILL ) ) {
				return;
			}

			if ( ! hasAutoplay( loader ) ) {
				return;
			}

			var item = e.target.closest( ITEM );
			if ( ! item || ! item.classList.contains( LOADING ) ) {
				return;
			}

			// Timer is the primary driver; animationend is a backup sync.
			if ( ! advanceTimers.has( root ) && ! pausedRemaining.has( root ) && ! isHeld( root ) ) {
				advanceSlide( root );
			}
		} );
	}

	/**
	 * Initialize one widget instance.
	 *
	 * @param {Element} root Widget root.
	 */
	function initRoot( root ) {
		var loader = root.querySelector( LOADER );
		if ( ! loader || root.getAttribute( 'data-toaew-cstudy-init' ) === '1' ) {
			return;
		}

		root.setAttribute( 'data-toaew-cstudy-init', '1' );

		bindLoader( root, loader );

		var start = parseInt( root.getAttribute( 'data-active' ) || '0', 10 );
		if ( isNaN( start ) ) {
			start = 0;
		}

		setActive( root, start, true );
	}

	/**
	 * Scan and init all instances on the page.
	 */
	function boot() {
		var roots = document.querySelectorAll( ROOT );
		Array.prototype.forEach.call( roots, initRoot );
	}

	document.addEventListener( 'click', function ( e ) {
		var item = e.target.closest( ITEM );
		if ( ! item ) {
			return;
		}

		var root = item.closest( ROOT );
		if ( ! root ) {
			return;
		}

		var index = parseInt( item.getAttribute( 'data-index' ) || '-1', 10 );
		if ( index < 0 ) {
			return;
		}

		e.preventDefault();
		setActive( root, index, true );
	} );

	document.addEventListener( 'keydown', function ( e ) {
		var item = e.target.closest( ITEM );
		if ( ! item ) {
			return;
		}

		var root = item.closest( ROOT );
		if ( ! root ) {
			return;
		}

		var items = Array.prototype.slice.call( root.querySelectorAll( ITEM ) );
		var index = items.indexOf( item );
		var next = index;

		if ( e.key === 'ArrowRight' || e.key === 'ArrowDown' ) {
			next = ( index + 1 ) % items.length;
			e.preventDefault();
		} else if ( e.key === 'ArrowLeft' || e.key === 'ArrowUp' ) {
			next = ( index - 1 + items.length ) % items.length;
			e.preventDefault();
		} else if ( e.key === 'Home' ) {
			next = 0;
			e.preventDefault();
		} else if ( e.key === 'End' ) {
			next = items.length - 1;
			e.preventDefault();
		} else {
			return;
		}

		setActive( root, next, true );
		items[ next ].focus();
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}

	var elementorHookRegistered = false;

	/**
	 * Register Elementor frontend hook for widget init in preview + live pages.
	 *
	 * Uses elementorFrontend.hooks (not elementor.hooks / $e.hooks — those are editor-only).
	 * Waits for elementor/frontend/init; also handles late script load after init fired.
	 */
	function registerElementorHook() {
		if ( elementorHookRegistered ) {
			return true;
		}

		if ( typeof window.elementorFrontend === 'undefined' || ! elementorFrontend.hooks ) {
			return false;
		}

		elementorFrontend.hooks.addAction(
			'frontend/element_ready/toaew-case-study-showcase.default',
			function ( $scope ) {
				var el = $scope[ 0 ];
				if ( el ) {
					var root = el.querySelector( ROOT ) || el.closest( ROOT );
					if ( root ) {
						// No-op when boot() already initialised this node; in the
						// editor each re-render produces a fresh, uninitialised node.
						initRoot( root );
					}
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

		// elementor-frontend may already be initialized when this script runs.
		registerElementorHook();
	}

	initElementorIntegration();
} )();
