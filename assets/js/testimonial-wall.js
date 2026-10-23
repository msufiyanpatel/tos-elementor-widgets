/**
 * TOS Testimonial Wall.
 *
 * Picks the mode for the current device (wall | marquee | stack; "inherit"
 * = next larger screen), then:
 * - wall:    splits the reviews into N lanes (balanced by text length or by
 *            each review's Column), clones each lane until one copy is
 *            taller than the wall, doubles it and loops translateY(-50%).
 * - marquee: the same idea sideways, in one or two rows.
 * - stack:   the CSS masonry, first N visible behind "Show more".
 * Rebuilds on breakpoint / width change. Reduced motion → stack.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-testimonial-wall', '.toaew-twall', function ( root ) {
		var viewport = root.querySelector( '.toaew-twall__viewport' );
		var list = viewport ? viewport.querySelector( '.toaew-twall__list' ) : null;

		if ( ! list || ! list.children.length ) {
			return;
		}

		var cfg = {};
		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var originals = Array.prototype.slice.call( list.children );
		var controls = root.querySelector( '.toaew-twall__controls' );
		var pauseBtn = root.querySelector( '.toaew-twall__pause' );
		var moreBtn = root.querySelector( '.toaew-twall__more' );
		var lanesEl = null;
		var mode = '';
		var device = '';
		var lastWidth = 0;
		var lastLanes = 0;
		var userPaused = false;
		var expanded = false;

		/* ---- Mode ------------------------------------------------------ */

		function currentDevice() {
			var w = window.innerWidth;
			if ( w <= T.breakpoint( 'mobile' ) ) {
				return 'mobile';
			}
			return w <= T.breakpoint( 'tablet' ) ? 'tablet' : 'desktop';
		}

		function resolveMode( dev ) {
			var desktop = cfg.mode || 'wall';
			var tablet = cfg.tablet && 'inherit' !== cfg.tablet ? cfg.tablet : desktop;
			var out = desktop;
			if ( 'tablet' === dev ) {
				out = tablet;
			} else if ( 'mobile' === dev ) {
				out = cfg.mobile && 'inherit' !== cfg.mobile ? cfg.mobile : tablet;
			}
			return T.reducedMotion() && 'stack' !== out ? 'stack' : out;
		}

		function laneCount() {
			var n = parseInt( window.getComputedStyle( root ).getPropertyValue( '--toaew-twall-cols' ), 10 );
			return Math.max( 1, Math.min( 5, n || 3 ) );
		}

		/* ---- Helpers --------------------------------------------------- */

		function gap() {
			return parseFloat( window.getComputedStyle( root ).getPropertyValue( '--toaew-twall-gap' ) ) || 0;
		}

		function clone( node ) {
			var copy = node.cloneNode( true );
			copy.setAttribute( 'aria-hidden', 'true' );
			copy.classList.add( 'is-clone' );
			Array.prototype.forEach.call( copy.querySelectorAll( 'a, button, [tabindex]' ), function ( el ) {
				el.setAttribute( 'tabindex', '-1' );
			} );
			return copy;
		}

		function weight( node ) {
			return 140 + ( node.textContent || '' ).length;
		}

		// Split items into n groups: manual columns first, then balance the rest.
		function distribute( n, manual ) {
			var groups = [];
			var loads = [];
			var i;
			for ( i = 0; i < n; i++ ) {
				groups.push( [] );
				loads.push( 0 );
			}
			var rest = [];
			originals.forEach( function ( node ) {
				var col = parseInt( node.getAttribute( 'data-column' ), 10 );
				if ( manual && col && col <= n ) {
					groups[ col - 1 ].push( node );
					loads[ col - 1 ] += weight( node );
				} else {
					rest.push( node );
				}
			} );
			rest.forEach( function ( node ) {
				var best = 0;
				for ( var j = 1; j < n; j++ ) {
					if ( loads[ j ] < loads[ best ] ) {
						best = j;
					}
				}
				groups[ best ].push( node );
				loads[ best ] += weight( node );
			} );
			return groups.filter( function ( g ) {
				return g.length;
			} );
		}

		/* ---- Teardown -------------------------------------------------- */

		function teardown() {
			originals.forEach( function ( node ) {
				node.classList.remove( 'is-folded' );
				list.appendChild( node );
			} );
			if ( lanesEl ) {
				lanesEl.remove();
				lanesEl = null;
			}
			root.classList.remove( 'is-running', 'is-static', 'has-motion', 'has-more' );
			viewport.scrollTop = 0;
		}

		/* ---- Builders -------------------------------------------------- */

		function buildLanes( groups, vertical ) {
			lanesEl = document.createElement( 'div' );
			lanesEl.className = 'toaew-twall__lanes';
			lanesEl.setAttribute( 'aria-hidden', 'false' );
			lanesEl.style.setProperty( '--toaew-twall-lanes', String( groups.length ) );

			var lanes = groups.map( function ( group, i ) {
				var lane = document.createElement( 'div' );
				var track = document.createElement( 'ul' );
				lane.className = 'toaew-twall__lane';
				track.className = 'toaew-twall__track';
				track.setAttribute( 'role', 'list' );
				group.forEach( function ( node ) {
					track.appendChild( node );
				} );
				lane.appendChild( track );
				lanesEl.appendChild( lane );

				var down;
				if ( vertical ) {
					down = 'down' === cfg.pattern || ( 'alternate' === cfg.pattern && 1 === i % 2 ) || ( 'alternate-reverse' === cfg.pattern && 0 === i % 2 );
				} else {
					down = 1 === i % 2;
				}
				lane.classList.toggle( 'is-down', down );
				return { lane: lane, track: track, items: group };
			} );

			viewport.appendChild( lanesEl );
			return lanes;
		}

		function loop( lanes, vertical ) {
			var g = gap();
			var perCard = parseFloat( cfg.perCard ) || 5;
			var variation = parseFloat( cfg.variation ) || 0;
			if ( 'mobile' === device ) {
				perCard *= parseFloat( cfg.mobileSpeed ) || 1;
			}

			lanes.forEach( function ( l, i ) {
				var size = function ( node ) {
					var r = node.getBoundingClientRect();
					return ( vertical ? r.height : r.width ) + g;
				};
				var oneCopy = 0;
				l.items.forEach( function ( node ) {
					oneCopy += size( node );
				} );
				var need = ( vertical ? viewport.clientHeight : viewport.clientWidth ) + 1;
				var repeats = Math.max( 1, Math.ceil( need / Math.max( 1, oneCopy ) ) );
				var copy = l.items.slice();
				for ( var r = 1; r < repeats; r++ ) {
					l.items.forEach( function ( node ) {
						var c = clone( node );
						l.track.appendChild( c );
						copy.push( c );
					} );
				}
				copy.forEach( function ( node ) {
					l.track.appendChild( clone( node ) );
				} );

				var slow = 1 + ( 1 === i % 2 ? variation : 0 );
				l.track.style.setProperty( '--toaew-twall-duration', ( copy.length * perCard * slow ).toFixed( 2 ) + 's' );
			} );

			root.classList.add( 'is-running', 'has-motion' );
			root.classList.toggle( 'is-paused', userPaused );
		}

		function setupStack() {
			var limit = parseInt( cfg.stackLimit, 10 ) || 0;
			var folded = ! expanded && limit > 0 && originals.length > limit;
			originals.forEach( function ( node, i ) {
				node.classList.toggle( 'is-folded', folded && i >= limit );
			} );
			root.classList.toggle( 'has-more', folded );
		}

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

		/* ---- Apply ----------------------------------------------------- */

		function apply( force ) {
			var dev = currentDevice();
			var next = resolveMode( dev );
			var lanes = laneCount();

			if ( ! force && next === mode && dev === device && root.clientWidth === lastWidth && lanes === lastLanes ) {
				return;
			}

			teardown();
			mode = next;
			device = dev;
			lastWidth = root.clientWidth;
			lastLanes = lanes;
			root.setAttribute( 'data-mode', mode );
			root.classList.add( 'is-ready' );

			var staticMobile = 'mobile' === dev && cfg.mobileStatic;

			if ( 'wall' === mode ) {
				var built = buildLanes( distribute( lanes, !! cfg.manual ), true );
				if ( staticMobile ) {
					root.classList.add( 'is-static' );
				} else {
					loop( built, true );
				}
			} else if ( 'marquee' === mode ) {
				var rows = buildLanes( distribute( Math.min( cfg.rows || 2, originals.length ), false ), false );
				if ( staticMobile ) {
					root.classList.add( 'is-static' );
				} else {
					loop( rows, false );
				}
			} else {
				setupStack();
			}

			syncControls();
		}

		/* ---- Events ---------------------------------------------------- */

		if ( pauseBtn ) {
			pauseBtn.addEventListener( 'click', function () {
				userPaused = ! userPaused;
				root.classList.toggle( 'is-paused', userPaused );
				pauseBtn.textContent = userPaused ? pauseBtn.getAttribute( 'data-play' ) : pauseBtn.getAttribute( 'data-pause' );
				pauseBtn.setAttribute( 'aria-pressed', userPaused ? 'true' : 'false' );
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

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				root.classList.toggle( 'is-offscreen', ! entries.some( function ( entry ) {
					return entry.isIntersecting;
				} ) );
			} ).observe( root );
		}

		viewport.addEventListener( 'touchstart', function () {
			root.classList.add( 'is-touching' );
		}, { passive: true } );
		viewport.addEventListener( 'touchend', function () {
			root.classList.remove( 'is-touching' );
		}, { passive: true } );

		apply( true );

		var timer = null;
		function onResize() {
			if ( ! root.isConnected ) {
				window.removeEventListener( 'resize', onResize );
				return;
			}
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				apply( false );
			}, 150 );
		}
		window.addEventListener( 'resize', onResize, { passive: true } );

		// Fonts / avatars change card heights after first layout.
		window.addEventListener( 'load', function () {
			apply( true );
		} );
	} );
}() );
