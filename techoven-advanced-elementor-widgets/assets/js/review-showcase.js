/**
 * TO Review Showcase — seamless quote marquee.
 *
 * Repeats the cards (as aria-hidden clones) until one copy is wider than the
 * viewport, then duplicates that copy so translateX(-50% - gap/2) loops
 * exactly. Pauses on hover/focus (CSS), touch, and the Pause button.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-review-showcase', '.toaew-rvs', function ( root ) {
		var marquee = root.querySelector( '.toaew-rvs__marquee' );
		var track = marquee ? marquee.querySelector( '.toaew-rvs__track' ) : null;
		var toggle = root.querySelector( '.toaew-rvs__toggle' );

		if ( ! track || ! track.children.length ) {
			return;
		}

		var originals = Array.prototype.slice.call( track.children );
		var perCard = parseFloat( marquee.getAttribute( 'data-per-card' ) ) || 6;
		var userPaused = false;

		function clone( node ) {
			var copy = node.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			copy.classList.add( 'is-clone' );
			return copy;
		}

		function build() {
			Array.prototype.slice.call( track.querySelectorAll( '.is-clone' ) ).forEach( function ( node ) {
				node.remove();
			} );

			var gap = parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
			var oneCopy = 0;
			originals.forEach( function ( node ) {
				oneCopy += node.getBoundingClientRect().width + gap;
			} );

			// Repeat the originals so a single copy exceeds the viewport.
			var repeats = Math.max( 1, Math.ceil( ( marquee.clientWidth + 1 ) / Math.max( 1, oneCopy ) ) );
			var copyNodes = originals.slice();
			for ( var r = 1; r < repeats; r++ ) {
				originals.forEach( function ( node ) {
					var c = clone( node );
					track.appendChild( c );
					copyNodes.push( c );
				} );
			}

			// Second, identical half for the -50% loop.
			copyNodes.forEach( function ( node ) {
				track.appendChild( clone( node ) );
			} );

			track.style.setProperty( '--toaew-rvs-duration', ( copyNodes.length * perCard ) + 's' );
			marquee.classList.add( 'is-running' );
		}

		build();

		var lastWidth = marquee.clientWidth;
		T.onFrame( root, function ( resized ) {
			if ( resized && marquee.clientWidth !== lastWidth ) {
				lastWidth = marquee.clientWidth;
				build();
			}
		} );

		if ( toggle ) {
			toggle.addEventListener( 'click', function () {
				userPaused = ! userPaused;
				marquee.classList.toggle( 'is-paused', userPaused );
				toggle.textContent = userPaused ? toggle.getAttribute( 'data-play' ) : toggle.getAttribute( 'data-pause' );
			} );
		}

		marquee.addEventListener( 'touchstart', function () {
			marquee.classList.add( 'is-paused' );
		}, { passive: true } );

		marquee.addEventListener( 'touchend', function () {
			if ( ! userPaused ) {
				marquee.classList.remove( 'is-paused' );
			}
		} );
	} );
}() );
