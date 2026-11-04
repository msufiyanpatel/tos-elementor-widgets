/**
 * TO Stacking Cards — writes --toaew-sc-depth on each card: how many later
 * cards (fractionally) have slid over it. CSS turns depth into scale + dim.
 *
 * Also lines the stack up whenever the width changes:
 * - equal heights (the tallest card that fits the screen);
 * - a card too tall for the screen pins by its bottom edge, so it scrolls
 *   into full view first and its text stays readable;
 * - bottom margins, cancelled by the next card's top margin, make every card
 *   reach the end of the stack at the same moment, so the stack leaves as one
 *   instead of the later cards sliding over the peek strips;
 * - each card's ID marker follows the card's real pin position.
 */
( function () {
	'use strict';

	var T = window.TOAEW;
	var SCREEN_MARGIN = 16;

	T.register( 'toaew-stacking-cards', '.toaew-sc', function ( root ) {
		var items = Array.prototype.slice.call( root.querySelectorAll( ':scope > .toaew-sc__item' ) );
		var cards = items.map( function ( item ) {
			return item.querySelector( '.toaew-sc__card' );
		} );
		var heights = [];
		var rests = [];

		if ( items.length < 2 ) {
			return;
		}

		T.ensureSticky( root );
		warnInEditor();

		// Resolves --toaew-sc-top (px or vh) to pixels: the computed "top" of a
		// sticky element is not its CSS offset in Chrome.
		var probe = document.createElement( 'div' );
		probe.setAttribute( 'aria-hidden', 'true' );
		probe.style.cssText = 'position:absolute;width:0;visibility:hidden;height:var(--toaew-sc-top)';
		root.appendChild( probe );

		function warnInEditor() {
			var text = root.getAttribute( 'data-notice' );
			if ( ! text || ! T.isEditMode() ) {
				return;
			}
			for ( var node = root.parentElement; node && node !== document.body; node = node.parentElement ) {
				var style = window.getComputedStyle( node );
				if ( /(hidden|auto|scroll)/.test( style.overflowX + style.overflowY ) ) {
					var notice = document.createElement( 'p' );
					notice.className = 'toaew-sc__notice';
					notice.textContent = text;
					root.parentNode.insertBefore( notice, root );
					return;
				}
			}
		}

		function reset() {
			root.style.removeProperty( '--toaew-sc-eq-h' );
			items.forEach( function ( item ) {
				item.style.removeProperty( '--toaew-sc-fit-top' );
				item.style.removeProperty( 'margin-top' );
				item.style.removeProperty( 'margin-bottom' );
				var anchor = anchorOf( item );
				if ( anchor ) {
					anchor.style.removeProperty( 'top' );
				}
			} );
		}

		function anchorOf( item ) {
			var before = item.previousElementSibling;
			return before && before.classList.contains( 'toaew-sc__anchor' ) ? before : null;
		}

		function isPinned() {
			return 'sticky' === window.getComputedStyle( items[ 0 ] ).position;
		}

		function measure() {
			reset();
			rests = [];

			if ( ! isPinned() ) {
				return;
			}

			var base = probe.offsetHeight;
			var peek = parseFloat( window.getComputedStyle( root ).getPropertyValue( '--toaew-sc-peek' ) ) || 0;
			var screen = window.innerHeight;
			var i;

			if ( root.classList.contains( 'toaew-sc--equal' ) ) {
				var room = screen - base - ( items.length - 1 ) * peek - SCREEN_MARGIN;
				var tallest = 0;
				cards.forEach( function ( card ) {
					var height = card.offsetHeight;
					if ( height <= room && height > tallest ) {
						tallest = height;
					}
				} );
				if ( tallest ) {
					root.style.setProperty( '--toaew-sc-eq-h', tallest + 'px' );
				}
			}

			heights = items.map( function ( item ) {
				return item.offsetHeight;
			} );

			var lowest = 0;
			for ( i = 0; i < items.length; i++ ) {
				rests[ i ] = base + i * peek;
				if ( rests[ i ] + heights[ i ] + SCREEN_MARGIN > screen ) {
					rests[ i ] = screen - heights[ i ] - SCREEN_MARGIN;
					items[ i ].style.setProperty( '--toaew-sc-fit-top', rests[ i ] + 'px' );
				}
				lowest = Math.max( lowest, rests[ i ] + heights[ i ] );
			}

			var carried = 0;
			for ( i = 0; i < items.length; i++ ) {
				var extra = lowest - rests[ i ] - heights[ i ];
				if ( extra > 0 ) {
					items[ i ].style.marginBottom = extra + 'px';
					if ( items[ i + 1 ] ) {
						items[ i + 1 ].style.marginTop = ( -extra ) + 'px';
					}
				}
				// The previous card's margin sits above the marker but is cancelled
				// below it, so the marker is that much lower than the card.
				// Uses the normal offset even for a card taller than the screen, so
				// a link lands on the card's top and the reader scrolls down from there.
				var anchor = anchorOf( items[ i ] );
				if ( anchor ) {
					anchor.style.top = ( -( base + i * peek + carried ) ) + 'px';
				}
				carried = Math.max( extra, 0 );
			}
		}

		function update() {
			if ( T.reducedMotion() ) {
				return;
			}

			if ( ! rests.length ) {
				cards.forEach( function ( card ) {
					card.style.removeProperty( '--toaew-sc-depth' );
				} );
				return;
			}

			var tops = items.map( function ( item ) {
				return item.getBoundingClientRect().top;
			} );

			for ( var i = 0; i < items.length; i++ ) {
				var depth = 0;
				var height = heights[ i ] || 1;

				for ( var j = i + 1; j < items.length; j++ ) {
					// 0 while card j is a card-height from its resting place, 1 once there.
					depth += T.clamp( 1 - ( tops[ j ] - rests[ j ] ) / height, 0, 1 );
				}

				cards[ i ].style.setProperty( '--toaew-sc-depth', depth.toFixed( 3 ) );
			}
		}

		// Keyboard focus on a covered card: scroll back to where it is on top.
		root.addEventListener( 'focusin', function ( event ) {
			if ( ! rests.length || ! event.target.matches( ':focus-visible' ) ) {
				return;
			}
			var index = -1;
			items.forEach( function ( item, i ) {
				if ( item.contains( event.target ) ) {
					index = i;
				}
			} );
			if ( index < 0 ) {
				return;
			}
			var bottom = items[ index ].getBoundingClientRect().bottom;
			var covered = items.slice( index + 1 ).some( function ( item ) {
				return item.getBoundingClientRect().top < bottom - 1;
			} );
			if ( ! covered ) {
				return;
			}
			var gap = parseFloat( window.getComputedStyle( root ).rowGap ) || 0;
			var y = root.getBoundingClientRect().top + window.pageYOffset;
			for ( var k = 0; k < index; k++ ) {
				y += heights[ k ] + gap;
			}
			window.scrollTo( 0, y - rests[ index ] );
		} );

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				measure();
			}
			update();
		} );

		// Arriving on the page with #card-id: the heights have settled now, so
		// correct the browser's early jump.
		window.addEventListener( 'load', function () {
			var hash = window.location.hash.slice( 1 );
			var target = hash ? document.getElementById( decodeURIComponent( hash ) ) : null;
			if ( target && root.contains( target ) ) {
				measure();
				target.scrollIntoView();
			}
		} );

		// Web fonts can change the text height after the first measurement.
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( function () {
				measure();
				update();
			} );
		}
	} );
}() );
