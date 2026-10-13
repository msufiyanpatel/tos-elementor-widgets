/**
 * TOS Review Carousel.
 *
 * Resolves the mode for the current device (desktop / tablet / mobile, each
 * drift | slider | stack, "inherit" falls back to the next larger screen) and
 * rebuilds when the breakpoint changes.
 *
 * - drift:  aria-hidden clones until one copy exceeds the viewport, then the
 *           copy is doubled so translateX(-50% - gap/2) loops seamlessly.
 * - slider: native scroll-snap (touch momentum for free) + arrows, dots /
 *           progress / counter, autoplay, loop, mouse drag, keyboard.
 * - stack:  vertical list, first N visible behind a "Show more" button.
 *
 * Reduced motion: drift becomes a slider and autoplay is off.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-review-carousel', '.toaew-trc', function ( root ) {
		var viewport = root.querySelector( '.toaew-trc__viewport' );
		var track = viewport ? viewport.querySelector( '.toaew-trc__track' ) : null;

		if ( ! track || ! track.children.length ) {
			return;
		}

		var cfg = {};
		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var originals = Array.prototype.slice.call( track.children );
		var controls = root.querySelector( '.toaew-trc__controls' );
		var dotsBox = root.querySelector( '.toaew-trc__dots' );
		var arrowsBox = root.querySelector( '.toaew-trc__arrows' );
		var prev = root.querySelector( '.toaew-trc__arrow--prev' );
		var next = root.querySelector( '.toaew-trc__arrow--next' );
		var pauseBtn = root.querySelector( '.toaew-trc__pause' );
		var moreBtn = root.querySelector( '.toaew-trc__more' );
		var rtl = 'rtl' === window.getComputedStyle( root ).direction;

		var mode = '';
		var device = '';
		var userPaused = false;
		var hovering = false;
		var focused = false;
		var touching = false;
		var visible = true;
		var timer = null;
		var positions = [];
		var active = 0;
		var expanded = false;
		var lastWidth = 0;
		var scrollRaf = 0;

		root.classList.toggle( 'is-reverse', !! cfg.reverse );

		/* ---- Mode resolution ------------------------------------------ */

		function currentDevice() {
			var w = window.innerWidth;
			if ( w <= T.breakpoint( 'mobile' ) ) {
				return 'mobile';
			}
			return w <= T.breakpoint( 'tablet' ) ? 'tablet' : 'desktop';
		}

		function resolveMode( dev ) {
			var desktop = cfg.mode || 'drift';
			var tablet = cfg.tablet && 'inherit' !== cfg.tablet ? cfg.tablet : desktop;
			var resolved = desktop;

			if ( 'tablet' === dev ) {
				resolved = tablet;
			} else if ( 'mobile' === dev ) {
				resolved = cfg.mobile && 'inherit' !== cfg.mobile ? cfg.mobile : tablet;
			}

			if ( 'drift' === resolved && T.reducedMotion() ) {
				resolved = 'slider';
			}
			return resolved;
		}

		/* ---- Helpers --------------------------------------------------- */

		function gap() {
			return parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
		}

		function slides() {
			return Array.prototype.slice.call( track.children );
		}

		function maxScroll() {
			return Math.max( 0, viewport.scrollWidth - viewport.clientWidth );
		}

		// Logical scroll position (0 → max) in both LTR and RTL.
		function getScroll() {
			return Math.abs( viewport.scrollLeft );
		}

		function setScroll( value, smooth ) {
			var left = rtl ? -value : value;
			if ( viewport.scrollTo ) {
				viewport.scrollTo( { left: left, behavior: smooth && ! T.reducedMotion() ? 'smooth' : 'auto' } );
			} else {
				viewport.scrollLeft = left;
			}
		}

		function slideOffset( slide ) {
			var vp = viewport.getBoundingClientRect();
			var rect = slide.getBoundingClientRect();
			return rtl ? ( vp.right - rect.right ) + getScroll() : ( rect.left - vp.left ) + getScroll();
		}

		function hideClonesFromFocus( node ) {
			Array.prototype.forEach.call( node.querySelectorAll( 'a, button, [tabindex]' ), function ( el ) {
				el.setAttribute( 'tabindex', '-1' );
			} );
		}

		/* ---- Teardown -------------------------------------------------- */

		function teardown() {
			stopAutoplay();
			slides().forEach( function ( node ) {
				if ( node.classList.contains( 'is-clone' ) ) {
					node.remove();
				}
			} );
			originals.forEach( function ( node ) {
				node.classList.remove( 'is-folded' );
			} );
			root.classList.remove( 'is-running', 'has-motion', 'has-more', 'is-start', 'is-end', 'can-drag' );
			track.style.removeProperty( '--toaew-trc-duration' );
			viewport.removeAttribute( 'tabindex' );
			setScroll( 0, false );
			if ( dotsBox ) {
				dotsBox.innerHTML = '';
			}
		}

		/* ---- Drift ----------------------------------------------------- */

		function clone( node ) {
			var copy = node.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			copy.removeAttribute( 'aria-label' );
			copy.removeAttribute( 'aria-roledescription' );
			copy.classList.add( 'is-clone' );
			hideClonesFromFocus( copy );
			return copy;
		}

		function setupDrift() {
			var g = gap();
			var oneCopy = 0;
			originals.forEach( function ( node ) {
				oneCopy += node.getBoundingClientRect().width + g;
			} );

			var repeats = Math.max( 1, Math.ceil( ( viewport.clientWidth + 1 ) / Math.max( 1, oneCopy ) ) );
			var copyNodes = originals.slice();
			var r;
			for ( r = 1; r < repeats; r++ ) {
				originals.forEach( function ( node ) {
					var c = clone( node );
					track.appendChild( c );
					copyNodes.push( c );
				} );
			}
			copyNodes.forEach( function ( node ) {
				track.appendChild( clone( node ) );
			} );

			var perCard = parseFloat( cfg.perCard ) || 6;
			if ( 'mobile' === device ) {
				perCard *= parseFloat( cfg.mobileSpeed ) || 1;
			}

			track.style.setProperty( '--toaew-trc-duration', ( copyNodes.length * perCard ) + 's' );
			root.classList.add( 'is-running', 'has-motion' );
		}

		/* ---- Slider ---------------------------------------------------- */

		function computePositions() {
			var max = maxScroll();
			var list = [];

			if ( max <= 1 ) {
				return [ 0 ];
			}

			if ( cfg.page ) {
				var step = viewport.clientWidth;
				for ( var p = 0; p < max - 1; p += step ) {
					list.push( Math.round( p ) );
				}
			} else {
				originals.forEach( function ( slide ) {
					var off = Math.round( slideOffset( slide ) );
					if ( off < max - 1 ) {
						list.push( off );
					}
				} );
			}

			list.push( Math.round( max ) );

			// De-duplicate near-identical stops.
			return list.filter( function ( value, i ) {
				return 0 === i || value - list[ i - 1 ] > 2;
			} );
		}

		function nearestIndex() {
			var pos = getScroll();
			var best = 0;
			positions.forEach( function ( value, i ) {
				if ( Math.abs( value - pos ) < Math.abs( positions[ best ] - pos ) ) {
					best = i;
				}
			} );
			return best;
		}

		function buildDots() {
			if ( ! dotsBox ) {
				return;
			}

			var style = cfg.dots || 'pill';
			dotsBox.innerHTML = '';
			dotsBox.className = 'toaew-trc__dots toaew-trc__dots--' + style;
			dotsBox.hidden = positions.length < 2;

			if ( 'progress' === style ) {
				var bar = document.createElement( 'div' );
				bar.className = 'toaew-trc__progress';
				bar.appendChild( document.createElement( 'span' ) );
				dotsBox.appendChild( bar );
				return;
			}

			if ( 'fraction' === style ) {
				var count = document.createElement( 'span' );
				count.className = 'toaew-trc__fraction';
				dotsBox.appendChild( count );
				return;
			}

			positions.forEach( function ( value, i ) {
				var dot = document.createElement( 'button' );
				dot.type = 'button';
				dot.className = 'toaew-trc__dot';
				dot.tabIndex = -1;
				dot.addEventListener( 'click', function () {
					goTo( i, true );
					restartAutoplay();
				} );
				dotsBox.appendChild( dot );
			} );
		}

		function updateUi() {
			if ( 'slider' !== mode ) {
				return;
			}

			active = nearestIndex();
			var pos = getScroll();
			var max = maxScroll();

			root.classList.toggle( 'is-start', pos <= 2 );
			root.classList.toggle( 'is-end', pos >= max - 2 );

			if ( dotsBox ) {
				var style = cfg.dots || 'pill';
				if ( 'progress' === style ) {
					var fill = dotsBox.querySelector( '.toaew-trc__progress span' );
					if ( fill ) {
						fill.style.width = ( ( active + 1 ) / positions.length * 100 ) + '%';
					}
				} else if ( 'fraction' === style ) {
					var count = dotsBox.querySelector( '.toaew-trc__fraction' );
					if ( count ) {
						count.textContent = ( active + 1 ) + ' / ' + positions.length;
					}
				} else {
					Array.prototype.forEach.call( dotsBox.children, function ( dot, i ) {
						dot.classList.toggle( 'is-active', i === active );
					} );
				}
			}

			if ( prev && next ) {
				prev.disabled = ! cfg.loop && pos <= 2;
				next.disabled = ! cfg.loop && pos >= max - 2;
			}
		}

		function goTo( index, smooth ) {
			if ( ! positions.length ) {
				return;
			}
			var count = positions.length;
			if ( index >= count ) {
				index = cfg.loop ? 0 : count - 1;
			} else if ( index < 0 ) {
				index = cfg.loop ? count - 1 : 0;
			}
			setScroll( positions[ index ], smooth );
		}

		function step( dir ) {
			goTo( nearestIndex() + dir, true );
		}

		function autoplayAllowed() {
			if ( 'slider' !== mode || ! cfg.autoplay || T.reducedMotion() || positions.length < 2 ) {
				return false;
			}
			return 'mobile' !== device || !! cfg.mobileAuto;
		}

		function stopAutoplay() {
			if ( timer ) {
				window.clearTimeout( timer );
				timer = null;
			}
		}

		function restartAutoplay() {
			stopAutoplay();
			if ( ! autoplayAllowed() || userPaused || focused || touching || ! visible || document.hidden ) {
				return;
			}
			if ( hovering && root.classList.contains( 'pause-hover' ) ) {
				return;
			}
			timer = window.setTimeout( function () {
				timer = null;
				if ( ! cfg.loop && active >= positions.length - 1 ) {
					return;
				}
				step( 1 );
				restartAutoplay();
			}, parseFloat( cfg.delay ) || 5000 );
		}

		function setupSlider() {
			viewport.setAttribute( 'tabindex', '0' );
			positions = computePositions();
			buildDots();

			if ( arrowsBox ) {
				arrowsBox.hidden = positions.length < 2;
			}

			root.classList.toggle( 'can-drag', !! cfg.drag && positions.length > 1 );
			root.classList.toggle( 'has-motion', autoplayAllowed() );
			updateUi();
			restartAutoplay();
		}

		/* ---- Stack ----------------------------------------------------- */

		function setupStack() {
			var limit = parseInt( cfg.stackLimit, 10 ) || 0;
			var folded = ! expanded && limit > 0 && originals.length > limit;

			originals.forEach( function ( node, i ) {
				node.classList.toggle( 'is-folded', folded && i >= limit );
			} );
			root.classList.toggle( 'has-more', folded );
		}

		/* ---- Apply ----------------------------------------------------- */

		function syncControls() {
			if ( ! controls ) {
				return;
			}
			controls.classList.remove( 'is-empty' );
			var shown = Array.prototype.some.call( controls.children, function ( child ) {
				return child.offsetWidth > 0 || child.offsetHeight > 0;
			} );
			controls.classList.toggle( 'is-empty', ! shown );
		}

		function syncPauseButton() {
			if ( ! pauseBtn ) {
				return;
			}
			pauseBtn.textContent = userPaused ? pauseBtn.getAttribute( 'data-play' ) : pauseBtn.getAttribute( 'data-pause' );
			pauseBtn.setAttribute( 'aria-pressed', userPaused ? 'true' : 'false' );
		}

		function apply( force ) {
			var dev = currentDevice();
			var nextMode = resolveMode( dev );

			if ( ! force && nextMode === mode && dev === device && viewport.clientWidth === lastWidth ) {
				return;
			}

			teardown();
			device = dev;
			mode = nextMode;
			lastWidth = viewport.clientWidth;
			root.setAttribute( 'data-mode', mode );
			root.classList.add( 'is-ready' );

			if ( 'drift' === mode ) {
				setupDrift();
				root.classList.toggle( 'is-paused', userPaused );
			} else if ( 'slider' === mode ) {
				root.classList.remove( 'is-paused' );
				setupSlider();
			} else {
				root.classList.remove( 'is-paused' );
				setupStack();
			}

			syncPauseButton();
			syncControls();
		}

		/* ---- Events ---------------------------------------------------- */

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				step( -1 );
				restartAutoplay();
			} );
		}

		if ( next ) {
			next.addEventListener( 'click', function () {
				step( 1 );
				restartAutoplay();
			} );
		}

		viewport.addEventListener( 'scroll', function () {
			if ( scrollRaf ) {
				return;
			}
			scrollRaf = window.requestAnimationFrame( function () {
				scrollRaf = 0;
				updateUi();
			} );
		}, { passive: true } );

		viewport.addEventListener( 'keydown', function ( event ) {
			if ( 'slider' !== mode || event.target !== viewport ) {
				return;
			}
			if ( 'ArrowRight' === event.key || 'ArrowLeft' === event.key ) {
				event.preventDefault();
				var forward = 'ArrowRight' === event.key;
				step( forward !== rtl ? 1 : -1 );
				restartAutoplay();
			}
		} );

		if ( pauseBtn ) {
			pauseBtn.addEventListener( 'click', function () {
				userPaused = ! userPaused;
				root.classList.toggle( 'is-paused', userPaused && 'drift' === mode );
				syncPauseButton();
				restartAutoplay();
			} );
		}

		if ( moreBtn ) {
			moreBtn.addEventListener( 'click', function () {
				var limit = parseInt( cfg.stackLimit, 10 ) || 0;
				expanded = true;
				setupStack();
				syncControls();
				var first = originals[ limit ];
				if ( first ) {
					first.setAttribute( 'tabindex', '-1' );
					first.focus( { preventScroll: true } );
				}
			} );
		}

		root.addEventListener( 'mouseenter', function () {
			hovering = true;
			if ( root.classList.contains( 'pause-hover' ) ) {
				stopAutoplay();
			}
		} );

		root.addEventListener( 'mouseleave', function () {
			hovering = false;
			restartAutoplay();
		} );

		root.addEventListener( 'focusin', function () {
			focused = true;
			stopAutoplay();
		} );

		root.addEventListener( 'focusout', function ( event ) {
			if ( ! root.contains( event.relatedTarget ) ) {
				focused = false;
				restartAutoplay();
			}
		} );

		viewport.addEventListener( 'touchstart', function () {
			touching = true;
			stopAutoplay();
			if ( 'drift' === mode && root.classList.contains( 'pause-hover' ) ) {
				root.classList.add( 'is-paused' );
			}
		}, { passive: true } );

		viewport.addEventListener( 'touchend', function () {
			touching = false;
			if ( 'drift' === mode && ! userPaused ) {
				root.classList.remove( 'is-paused' );
			}
			restartAutoplay();
		}, { passive: true } );

		document.addEventListener( 'visibilitychange', restartAutoplay );

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				visible = entries.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				root.classList.toggle( 'is-offscreen', ! visible );
				restartAutoplay();
			} ).observe( root );
		}

		/* Mouse drag (touch uses native scrolling). */
		var drag = null;

		viewport.addEventListener( 'pointerdown', function ( event ) {
			if ( 'slider' !== mode || ! cfg.drag || 'mouse' !== event.pointerType || 0 !== event.button || positions.length < 2 ) {
				return;
			}
			drag = { x: event.clientX, start: getScroll(), moved: false, id: event.pointerId };
		} );

		viewport.addEventListener( 'pointermove', function ( event ) {
			if ( ! drag || event.pointerId !== drag.id ) {
				return;
			}
			var dx = event.clientX - drag.x;
			if ( ! drag.moved && Math.abs( dx ) < 6 ) {
				return;
			}
			if ( ! drag.moved ) {
				drag.moved = true;
				root.classList.add( 'is-dragging' );
				stopAutoplay();
				try {
					viewport.setPointerCapture( event.pointerId );
				} catch ( e ) {}
			}
			var value = T.clamp( drag.start + ( rtl ? dx : -dx ), 0, maxScroll() );
			viewport.scrollLeft = rtl ? -value : value;
		} );

		function endDrag( event ) {
			if ( ! drag || ( event && event.pointerId !== drag.id ) ) {
				return;
			}
			var moved = drag.moved;
			var delta = getScroll() - drag.start;
			drag = null;

			if ( ! moved ) {
				return;
			}

			root.classList.remove( 'is-dragging' );

			// Snap in the drag direction once past a small threshold.
			var pos = getScroll();
			var index = nearestIndex();
			if ( delta > 40 ) {
				index = positions.length - 1;
				for ( var i = 0; i < positions.length; i++ ) {
					if ( positions[ i ] >= pos - 2 ) {
						index = i;
						break;
					}
				}
			} else if ( delta < -40 ) {
				index = 0;
				for ( var j = positions.length - 1; j >= 0; j-- ) {
					if ( positions[ j ] <= pos + 2 ) {
						index = j;
						break;
					}
				}
			}
			goTo( T.clamp( index, 0, positions.length - 1 ), true );

			// Swallow the click that follows a drag (links in cards).
			var swallow = function ( e ) {
				e.preventDefault();
				e.stopPropagation();
			};
			viewport.addEventListener( 'click', swallow, true );
			window.setTimeout( function () {
				viewport.removeEventListener( 'click', swallow, true );
			}, 0 );
			restartAutoplay();
		}

		viewport.addEventListener( 'pointerup', endDrag );
		viewport.addEventListener( 'pointercancel', endDrag );

		/* ---- Boot ------------------------------------------------------ */

		apply( true );

		// Debounced resize (not rAF-based, so it also runs in background tabs,
		// e.g. a phone rotated while the page is hidden).
		var resizeTimer = null;
		function onResize() {
			if ( ! root.isConnected ) {
				window.removeEventListener( 'resize', onResize );
				return;
			}
			window.clearTimeout( resizeTimer );
			resizeTimer = window.setTimeout( function () {
				apply( false );
			}, 150 );
		}
		window.addEventListener( 'resize', onResize, { passive: true } );

		// Fonts / images change card widths after first layout.
		window.addEventListener( 'load', function () {
			apply( true );
		} );
	} );
}() );
