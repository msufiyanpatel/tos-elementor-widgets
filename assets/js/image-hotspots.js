/**
 * TO Image Hotspots — popovers (click or hover), auto placement that keeps
 * popovers inside the image, Escape / outside-click to close, guided tour.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-image-hotspots', '.toaew-hs', function ( root ) {
		var stage = root.querySelector( '.toaew-hs__stage' );
		var spots = Array.prototype.slice.call( root.querySelectorAll( '.toaew-hs__spot' ) );
		var hover = root.getAttribute( 'data-trigger' ) === 'hover';
		var openIndex = -1;
		var hoverTimer = null;

		function place( spot ) {
			var pop = spot.querySelector( '.toaew-hs__pop' );
			var wanted = spot.getAttribute( 'data-placement' ) || 'auto';
			var stageBox = stage.getBoundingClientRect();
			var spotBox = spot.getBoundingClientRect();

			spot.classList.remove( 'is-top', 'is-bottom', 'is-left', 'is-right' );
			pop.style.setProperty( '--toaew-hs-shift', '0px' );

			var side = wanted;
			if ( 'auto' === wanted ) {
				var spaceAbove = spotBox.top - stageBox.top;
				side = spaceAbove > pop.offsetHeight + 20 ? 'top' : 'bottom';
			}
			spot.classList.add( 'is-' + side );

			// Keep the popover inside the image horizontally / vertically.
			var box = pop.getBoundingClientRect();
			var shift = 0;
			if ( 'top' === side || 'bottom' === side ) {
				if ( box.left < stageBox.left + 8 ) {
					shift = stageBox.left + 8 - box.left;
				} else if ( box.right > stageBox.right - 8 ) {
					shift = stageBox.right - 8 - box.right;
				}
			} else if ( box.top < stageBox.top + 8 ) {
				shift = stageBox.top + 8 - box.top;
			} else if ( box.bottom > stageBox.bottom - 8 ) {
				shift = stageBox.bottom - 8 - box.bottom;
			}
			pop.style.setProperty( '--toaew-hs-shift', shift.toFixed( 1 ) + 'px' );
		}

		function close( returnFocus ) {
			if ( openIndex < 0 ) {
				return;
			}
			var spot = spots[ openIndex ];
			spot.classList.remove( 'is-open' );
			spot.querySelector( '.toaew-hs__pop' ).hidden = true;
			var marker = spot.querySelector( '.toaew-hs__marker' );
			marker.setAttribute( 'aria-expanded', 'false' );
			if ( returnFocus ) {
				marker.focus();
			}
			openIndex = -1;
		}

		function open( index, focusPopover ) {
			if ( index === openIndex ) {
				return;
			}
			close( false );
			var spot = spots[ index ];
			if ( ! spot ) {
				return;
			}
			var pop = spot.querySelector( '.toaew-hs__pop' );
			spot.classList.add( 'is-open' );
			pop.hidden = false;
			spot.querySelector( '.toaew-hs__marker' ).setAttribute( 'aria-expanded', 'true' );
			openIndex = index;
			place( spot );
			if ( focusPopover ) {
				var first = pop.querySelector( '.toaew-hs__tour-btn:not(:disabled), a, .toaew-hs__close' );
				if ( first ) {
					first.focus();
				}
			}
		}

		spots.forEach( function ( spot, index ) {
			var marker = spot.querySelector( '.toaew-hs__marker' );

			marker.addEventListener( 'click', function () {
				if ( openIndex === index ) {
					close( false );
				} else {
					open( index, false );
				}
			} );

			if ( hover ) {
				spot.addEventListener( 'pointerenter', function ( e ) {
					if ( 'mouse' !== e.pointerType ) {
						return;
					}
					window.clearTimeout( hoverTimer );
					open( index, false );
				} );
				spot.addEventListener( 'pointerleave', function ( e ) {
					if ( 'mouse' !== e.pointerType ) {
						return;
					}
					hoverTimer = window.setTimeout( function () {
						if ( openIndex === index ) {
							close( false );
						}
					}, 250 );
				} );
			}

			spot.querySelector( '.toaew-hs__close' ).addEventListener( 'click', function () {
				close( true );
			} );

			Array.prototype.forEach.call( spot.querySelectorAll( '.toaew-hs__tour-btn' ), function ( btn ) {
				btn.addEventListener( 'click', function () {
					var next = index + parseInt( btn.getAttribute( 'data-step' ), 10 );
					if ( next >= spots.length ) {
						close( true );
					} else {
						open( next, true );
					}
				} );
			} );
		} );

		var start = root.querySelector( '.toaew-hs__tour-start' );
		if ( start ) {
			start.addEventListener( 'click', function () {
				open( 0, true );
			} );
		}

		document.addEventListener( 'keydown', function ( e ) {
			if ( ( 'Escape' === e.key || 'Esc' === e.key ) && openIndex >= 0 && root.isConnected ) {
				close( true );
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			// Clicks on any hotspot (marker, popover, tour buttons) or the
			// start button are handled above; only clicks elsewhere close.
			if ( openIndex < 0 || ! root.isConnected || ( root.contains( e.target ) && e.target.closest( '.toaew-hs__spot, .toaew-hs__tour-start' ) ) ) {
				return;
			}
			close( false );
		} );

		T.onFrame( root, function ( resized ) {
			if ( resized && openIndex >= 0 ) {
				place( spots[ openIndex ] );
			}
		} );
	} );
}() );
