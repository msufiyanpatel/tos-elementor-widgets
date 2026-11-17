/**
 * TOS Milestone Timeline: status from dates (so cached pages stay right),
 * sideways scrolling with arrows, mouse dragging and keys, starting at the
 * current milestone, and the entrance.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	/** Today in the visitor's time zone, as YYYY-MM-DD. */
	function today() {
		var now = new Date();
		var pad = function ( n ) {
			return ( n < 10 ? '0' : '' ) + n;
		};
		return now.getFullYear() + '-' + pad( now.getMonth() + 1 ) + '-' + pad( now.getDate() );
	}

	T.register( 'toaew-milestone-timeline', '.toaew-mt', function ( root ) {
		var settings = T.data( root, 'data-settings' ) || {};
		var viewport = root.querySelector( '.toaew-mt__viewport' );
		var list = root.querySelector( '.toaew-mt__list' );
		var items = Array.prototype.slice.call( root.querySelectorAll( '.toaew-mt__item' ) );
		var arrows = root.querySelector( '.toaew-mt__arrows' );
		var prev = root.querySelector( '.toaew-mt__arrow--prev' );
		var next = root.querySelector( '.toaew-mt__arrow--next' );
		var scrollable = false;
		var placed = false;

		if ( ! viewport || ! list || ! items.length ) {
			return;
		}

		/**
		 * The same rules as the PHP: dated milestones before today are done,
		 * the first one from today is current; undated ones keep their status,
		 * and with a current one, the rest fall in before or after it.
		 */
		function statusFromDates() {
			var day = today();
			var current = -1;
			var states = items.map( function ( item, index ) {
				var when = item.getAttribute( 'data-when' ) || '';
				var state = item.getAttribute( 'data-state' ) || '';
				if ( when ) {
					if ( when < day ) {
						state = 'done';
					} else {
						state = current === -1 ? 'current' : 'upcoming';
					}
				} else if ( 'current' === state && current !== -1 ) {
					state = '';
				}
				if ( 'current' === state && current === -1 ) {
					current = index;
				}
				return state;
			} );

			items.forEach( function ( item, index ) {
				var state = states[ index ];
				var badge = item.querySelector( '.toaew-mt__badge.is-auto' );
				if ( ! state && current !== -1 ) {
					state = index < current ? 'done' : 'upcoming';
				}
				[ 'done', 'current', 'upcoming' ].forEach( function ( name ) {
					item.classList.toggle( 'is-' + name, name === state );
				} );
				if ( 'current' === state ) {
					item.setAttribute( 'aria-current', 'step' );
				} else {
					item.removeAttribute( 'aria-current' );
				}

				// The automatic badge follows the current milestone.
				var wants = 'current' === state && settings.badge && ! item.hasAttribute( 'data-own-badge' );
				if ( wants && ! badge ) {
					badge = document.createElement( 'span' );
					badge.className = 'toaew-mt__badge is-auto';
					badge.textContent = settings.badge;
					item.querySelector( '.toaew-mt__head' ).appendChild( badge );
				} else if ( ! wants && badge ) {
					badge.parentNode.removeChild( badge );
				}
			} );
		}

		if ( settings.byDate ) {
			statusFromDates();
		}

		function isRtl() {
			return 'rtl' === window.getComputedStyle( root ).direction;
		}

		/** How far one step of the arrows goes: one milestone and its gap. */
		function step() {
			var gap = parseFloat( window.getComputedStyle( list ).columnGap ) || 0;
			return items[ 0 ].getBoundingClientRect().width + gap;
		}

		function updateArrows() {
			var max = viewport.scrollWidth - viewport.clientWidth;
			var at = Math.abs( viewport.scrollLeft );
			if ( prev ) {
				prev.disabled = at < 2;
			}
			if ( next ) {
				next.disabled = at > max - 2;
			}
		}

		/** Work out whether the milestones scroll sideways at this width. */
		function measure() {
			var stacked = 'visible' === window.getComputedStyle( viewport ).overflowX;
			root.classList.toggle( 'is-stacked', stacked && ( root.classList.contains( 'toaew-mt--l-horizontal' ) || root.classList.contains( 'toaew-mt--l-zigzag' ) ) );
			scrollable = ! stacked && viewport.scrollWidth > viewport.clientWidth + 2;

			if ( arrows ) {
				arrows.hidden = ! ( scrollable && settings.arrows );
			}
			if ( scrollable ) {
				viewport.setAttribute( 'tabindex', '0' );
				viewport.setAttribute( 'role', 'region' );
				viewport.setAttribute( 'aria-label', list.getAttribute( 'aria-label' ) || '' );
				updateArrows();
			} else {
				viewport.removeAttribute( 'tabindex' );
				viewport.removeAttribute( 'role' );
				viewport.removeAttribute( 'aria-label' );
			}

			// Start with the current milestone in view (once).
			if ( scrollable && ! placed ) {
				placed = true;
				var current = list.querySelector( '.is-current' );
				if ( current ) {
					var box = viewport.getBoundingClientRect();
					var rect = current.getBoundingClientRect();
					var shift = rect.left - box.left - ( box.width - rect.width ) / 2;
					viewport.scrollLeft += shift;
					updateArrows();
				}
			}
		}

		function go( direction ) {
			var sign = isRtl() ? -direction : direction;
			viewport.scrollBy( { left: sign * step(), behavior: T.reducedMotion() ? 'auto' : 'smooth' } );
		}

		if ( prev ) {
			prev.addEventListener( 'click', function () {
				go( -1 );
			} );
		}
		if ( next ) {
			next.addEventListener( 'click', function () {
				go( 1 );
			} );
		}

		viewport.addEventListener( 'scroll', updateArrows, { passive: true } );

		viewport.addEventListener( 'keydown', function ( event ) {
			if ( ! scrollable || event.target !== viewport ) {
				return;
			}
			if ( 'ArrowRight' === event.key || 'ArrowLeft' === event.key ) {
				event.preventDefault();
				go( ( 'ArrowRight' === event.key ? 1 : -1 ) * ( isRtl() ? -1 : 1 ) );
			}
		} );

		// Drag with the mouse (touch screens already swipe).
		var drag = null;
		var moved = false;
		viewport.addEventListener( 'pointerdown', function ( event ) {
			if ( ! scrollable || 'mouse' !== event.pointerType || 0 !== event.button ) {
				return;
			}
			drag = { x: event.clientX, left: viewport.scrollLeft };
			moved = false;
		} );
		window.addEventListener( 'pointermove', function ( event ) {
			if ( ! drag ) {
				return;
			}
			var dx = event.clientX - drag.x;
			if ( ! moved && Math.abs( dx ) > 5 ) {
				moved = true;
				viewport.classList.add( 'is-dragging' );
			}
			if ( moved ) {
				viewport.scrollLeft = drag.left - dx;
			}
		} );
		window.addEventListener( 'pointerup', function () {
			if ( ! drag ) {
				return;
			}
			drag = null;
			if ( moved ) {
				// Let it settle on a milestone again.
				var left = viewport.scrollLeft;
				viewport.classList.remove( 'is-dragging' );
				viewport.scrollLeft = left;
			}
		} );
		// A drag is not a click on a link inside.
		viewport.addEventListener( 'click', function ( event ) {
			if ( moved ) {
				event.preventDefault();
				event.stopPropagation();
				moved = false;
			}
		}, true );

		measure();
		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				measure();
			}
		} );
		window.addEventListener( 'load', measure );

		// Entrance: hidden only from here on, so without the script nothing hides.
		var reveal = root.classList.contains( 'toaew-mt--a-draw' ) || root.classList.contains( 'toaew-mt--a-rise' );
		if ( reveal && ! T.reducedMotion() && ! T.isEditMode() ) {
			root.classList.add( 'is-armed' );
			T.inView( root, function () {
				root.classList.add( 'is-in' );
			}, 0.2 );
		}

		// Status from dates: catch up if the page stays open past midnight.
		if ( settings.byDate ) {
			window.setInterval( statusFromDates, 60 * 60 * 1000 );
		}
	} );
}() );
