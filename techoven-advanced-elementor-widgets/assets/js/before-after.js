/**
 * TO Before / After Slider — pointer drag (mouse, touch, pen), optional
 * hover-follow, keyboard slider and a one-time intro nudge.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-before-after', '.toaew-ba', function ( root ) {
		var handle = root.querySelector( '.toaew-ba__handle' );
		var vertical = root.classList.contains( 'toaew-ba--vertical' );
		var hover = root.getAttribute( 'data-hover' ) === '1';
		var pos = parseFloat( root.getAttribute( 'data-start' ) ) || 50;
		var dragging = false;
		var touched = false;

		function set( value ) {
			pos = T.clamp( value, 0, 100 );
			root.style.setProperty( '--toaew-ba-pos', pos.toFixed( 2 ) + '%' );
			handle.setAttribute( 'aria-valuenow', String( Math.round( pos ) ) );
			handle.setAttribute( 'aria-valuetext', Math.round( pos ) + '%' );
		}

		function fromPointer( e ) {
			var rect = root.getBoundingClientRect();
			return vertical
				? ( e.clientY - rect.top ) / rect.height * 100
				: ( e.clientX - rect.left ) / rect.width * 100;
		}

		root.addEventListener( 'pointerdown', function ( e ) {
			if ( e.button !== undefined && e.button !== 0 ) {
				return;
			}
			touched = true;
			dragging = true;
			root.classList.add( 'is-dragging' );
			try {
				root.setPointerCapture( e.pointerId );
			} catch ( err ) {
				// Capture is a nicety (drag outside the frame); never block the move.
			}
			set( fromPointer( e ) );
			handle.focus( { preventScroll: true } );
		} );

		root.addEventListener( 'pointermove', function ( e ) {
			if ( dragging || ( hover && 'mouse' === e.pointerType ) ) {
				touched = true;
				set( fromPointer( e ) );
			}
		} );

		function stop( e ) {
			dragging = false;
			root.classList.remove( 'is-dragging' );
			if ( root.releasePointerCapture && e && e.pointerId !== undefined && root.hasPointerCapture && root.hasPointerCapture( e.pointerId ) ) {
				root.releasePointerCapture( e.pointerId );
			}
		}

		root.addEventListener( 'pointerup', stop );
		root.addEventListener( 'pointercancel', stop );

		handle.addEventListener( 'keydown', function ( e ) {
			var step = e.shiftKey ? 10 : 1;
			var map = {
				ArrowLeft: -step,
				ArrowDown: vertical ? step : -step,
				ArrowRight: step,
				ArrowUp: vertical ? -step : step,
				PageDown: -10,
				PageUp: 10,
			};

			if ( 'Home' === e.key ) {
				set( 0 );
			} else if ( 'End' === e.key ) {
				set( 100 );
			} else if ( Object.prototype.hasOwnProperty.call( map, e.key ) ) {
				set( pos + map[ e.key ] );
			} else {
				return;
			}

			touched = true;
			e.preventDefault();
		} );

		if ( root.getAttribute( 'data-intro' ) === '1' && ! T.reducedMotion() && ! T.isEditMode() ) {
			T.inView( root, function () {
				var start = pos;
				var t0 = null;

				function frame( now ) {
					if ( touched || ! root.isConnected ) {
						return;
					}
					if ( null === t0 ) {
						t0 = now;
					}
					var t = Math.min( 1, ( now - t0 ) / 1400 );
					// Damped swing: left, right, settle back to the start.
					set( start + Math.sin( t * Math.PI * 2 ) * 10 * ( 1 - t ) );
					if ( t < 1 ) {
						window.requestAnimationFrame( frame );
					}
				}

				window.requestAnimationFrame( frame );
			}, 0.5 );
		}
	} );
}() );
