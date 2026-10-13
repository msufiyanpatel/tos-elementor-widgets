/**
 * TO Logo Marquee — seamless loop with constant pixel speed.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-logo-marquee', '.toaew-logos', function ( root ) {
		var rows = Array.prototype.slice.call( root.querySelectorAll( '.toaew-logos__row' ) );
		var speed = parseFloat( root.getAttribute( 'data-speed' ) ) || 50;

		var pause = root.querySelector( '.toaew-logos__pause' );
		if ( pause ) {
			pause.addEventListener( 'click', function () {
				var paused = root.classList.toggle( 'is-paused' );
				pause.textContent = paused ? pause.getAttribute( 'data-play' ) : pause.getAttribute( 'data-pause' );
			} );
		}

		if ( T.reducedMotion() ) {
			return;
		}

		var built = rows.map( function ( row ) {
			var track = row.querySelector( '.toaew-logos__track' );
			return { row: row, track: track, originals: Array.prototype.slice.call( track.children ) };
		} );

		function clone( node ) {
			var copy = node.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			copy.classList.add( 'is-clone' );
			Array.prototype.forEach.call( copy.querySelectorAll( 'a' ), function ( a ) {
				a.setAttribute( 'tabindex', '-1' );
			} );
			return copy;
		}

		function build() {
			root.classList.add( 'is-running' );

			built.forEach( function ( b ) {
				Array.prototype.slice.call( b.track.querySelectorAll( '.is-clone' ) ).forEach( function ( n ) {
					n.remove();
				} );

				var gap = parseFloat( window.getComputedStyle( b.track ).columnGap ) || 0;
				var one = 0;
				b.originals.forEach( function ( n ) {
					one += n.getBoundingClientRect().width + gap;
				} );
				if ( one <= 0 ) {
					return;
				}

				var repeats = Math.max( 1, Math.ceil( ( b.row.clientWidth + 1 ) / one ) );
				var copy = b.originals.slice();
				for ( var r = 1; r < repeats; r++ ) {
					b.originals.forEach( function ( n ) {
						var c = clone( n );
						b.track.appendChild( c );
						copy.push( c );
					} );
				}
				copy.forEach( function ( n ) {
					b.track.appendChild( clone( n ) );
				} );

				b.track.style.setProperty( '--toaew-logos-duration', ( one * repeats / speed ).toFixed( 2 ) + 's' );
			} );
		}

		// Logos must be measured after their images have a width.
		var images = Array.prototype.slice.call( root.querySelectorAll( 'img' ) );
		var pending = images.filter( function ( img ) {
			return ! img.complete;
		} );

		build();
		pending.forEach( function ( img ) {
			img.addEventListener( 'load', function () {
				if ( root.isConnected ) {
					build();
				}
			}, { once: true } );
		} );

		var lastWidth = root.clientWidth;
		T.onFrame( root, function ( resized ) {
			if ( resized && root.clientWidth !== lastWidth ) {
				lastWidth = root.clientWidth;
				build();
			}
		} );
	} );
}() );
