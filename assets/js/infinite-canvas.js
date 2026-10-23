/**
 * TOS Infinite Canvas.
 *
 * Drag mode: the items form a block (cols × rows) that repeats forever in
 * both directions. A pool of cells just larger than the viewport is
 * recycled while panning — each cell is keyed to (col mod nx, row mod ny),
 * so it only swaps content when it wraps around. Momentum, idle drift,
 * velocity tilt, wheel (optional), keyboard (via the hidden real list) and
 * click-vs-drag detection. Grid / horizontal modes are CSS on the list.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	function mod( n, m ) {
		return ( ( n % m ) + m ) % m;
	}

	T.register( 'toaew-infinite-canvas', '.toaew-icanvas', function ( root ) {
		var viewport = root.querySelector( '.toaew-icanvas__viewport' );
		var plane = root.querySelector( '.toaew-icanvas__plane' );
		var list = root.querySelector( '.toaew-icanvas__list' );
		var moreBtn = root.querySelector( '.toaew-icanvas__more' );
		var dialog = root.querySelector( '.toaew-icanvas__dialog' );

		if ( ! viewport || ! plane || ! list ) {
			return;
		}

		var cfg = {};
		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var items = Array.prototype.slice.call( list.querySelectorAll( '.toaew-icanvas__item' ) );
		var templates = items.map( function ( item ) {
			var tile = item.querySelector( '.toaew-icanvas__tile' );
			return tile ? tile.innerHTML : '';
		} );
		var sizes = items.map( function ( item ) {
			var m = /toaew-icanvas__item--([sml])/.exec( item.className );
			return m ? m[ 1 ] : 'm';
		} );
		var N = items.length;
		var reduced = T.reducedMotion();

		var mode = '';
		var device = '';
		var cols = 1;
		var rows = 1;
		var cellW = 1;
		var cellH = 1;
		var tileW = 1;
		var nx = 0;
		var ny = 0;
		var pool = [];
		var ox = 0;
		var oy = 0;
		var vx = 0;
		var vy = 0;
		var running = false;
		var visible = true;
		var drag = null;
		var lastTime = 0;
		var idleAt = 0;
		var tween = null;
		var focusedIndex = -1;
		var expanded = false;
		var suppressClick = false;

		/* ---- Mode ------------------------------------------------------ */

		function currentDevice() {
			var w = window.innerWidth;
			if ( w <= T.breakpoint( 'mobile' ) ) {
				return 'mobile';
			}
			return w <= T.breakpoint( 'tablet' ) ? 'tablet' : 'desktop';
		}

		function resolveMode( dev ) {
			var tablet = cfg.tablet && 'inherit' !== cfg.tablet ? cfg.tablet : 'drag';
			if ( 'tablet' === dev ) {
				return tablet;
			}
			if ( 'mobile' === dev ) {
				return cfg.mobile && 'inherit' !== cfg.mobile ? cfg.mobile : tablet;
			}
			return 'drag';
		}

		/* ---- Plane ----------------------------------------------------- */

		function cssPx( name, fallback ) {
			return parseFloat( window.getComputedStyle( root ).getPropertyValue( name ) ) || fallback;
		}

		function makeCell() {
			var cell = document.createElement( 'div' );
			var card = document.createElement( 'div' );
			cell.className = 'toaew-icanvas__cell';
			card.className = 'toaew-icanvas__card';
			cell.appendChild( card );
			cell._card = card;
			cell._key = '';
			plane.appendChild( cell );
			return cell;
		}

		function fill( cell, index ) {
			cell._card.innerHTML = templates[ index ];
			cell.className = 'toaew-icanvas__cell toaew-icanvas__cell--' + sizes[ index ];
			cell.setAttribute( 'data-index', String( index ) );
			Array.prototype.forEach.call( cell.querySelectorAll( 'img' ), function ( img ) {
				img.setAttribute( 'draggable', 'false' );
				img.removeAttribute( 'loading' );
			} );
		}

		function build() {
			plane.innerHTML = '';
			pool = [];

			tileW = cssPx( '--toaew-ic-w', 300 );
			var gap = cssPx( '--toaew-ic-gap', 40 );
			cellW = tileW + gap;

			// Measure a real cell (image ratio + caption) for the row height.
			var probe = makeCell();
			fill( probe, 0 );
			probe.className += ' toaew-icanvas__cell--l';
			var natural = probe.getBoundingClientRect().height;
			probe.remove();
			cellH = Math.max( 40, natural ) + gap;

			cols = Math.max( 2, Math.min( N, Math.round( Math.sqrt( N * 1.6 ) ) ) );
			rows = Math.max( 1, Math.ceil( N / cols ) );

			var w = viewport.clientWidth || 1;
			var h = viewport.clientHeight || 1;
			nx = Math.ceil( w / cellW ) + 2;
			ny = Math.ceil( h / cellH ) + 3;

			for ( var k = 0; k < nx * ny; k++ ) {
				pool.push( makeCell() );
			}

			render();
		}

		function indexAt( i, j ) {
			return mod( mod( i, cols ) + mod( j, rows ) * cols, N );
		}

		function render() {
			if ( ! pool.length ) {
				return;
			}
			var stagger = ( cfg.stagger || 0 ) * cellH;
			var i0 = Math.floor( -ox / cellW ) - 1;
			var j0 = Math.floor( -oy / cellH ) - 2;

			for ( var a = 0; a < nx; a++ ) {
				var i = i0 + a;
				var x = i * cellW + ox;
				var shift = 0 !== mod( i, 2 ) ? stagger : 0;
				for ( var b = 0; b < ny; b++ ) {
					var j = j0 + b;
					var cell = pool[ mod( i, nx ) * ny + mod( j, ny ) ];
					var key = i + ':' + j;
					if ( cell._key !== key ) {
						cell._key = key;
						var index = indexAt( i, j );
						if ( cell.getAttribute( 'data-index' ) !== String( index ) ) {
							fill( cell, index );
						}
						cell.classList.toggle( 'is-focused', index === focusedIndex );
						cell._i = i;
						cell._j = j;
					}
					cell.style.transform = 'translate3d(' + x.toFixed( 1 ) + 'px,' + ( j * cellH + oy + shift ).toFixed( 1 ) + 'px,0)';
				}
			}
		}

		/* ---- Motion loop ----------------------------------------------- */

		function frame( now ) {
			var dt = lastTime ? Math.min( 64, now - lastTime ) : 16;
			lastTime = now;
			var k = dt / 16.67;
			var moving = false;

			if ( tween ) {
				var t = Math.min( 1, ( now - tween.start ) / tween.duration );
				var e = 1 - Math.pow( 1 - t, 3 );
				ox = tween.fx + ( tween.tx - tween.fx ) * e;
				oy = tween.fy + ( tween.ty - tween.fy ) * e;
				vx = 0;
				vy = 0;
				moving = t < 1;
				if ( ! moving ) {
					tween = null;
					idleAt = now;
				}
			} else if ( ! drag ) {
				var friction = reduced ? 0 : Math.pow( cfg.friction || 0, k );
				vx *= friction;
				vy *= friction;
				if ( Math.abs( vx ) < 0.02 && Math.abs( vy ) < 0.02 ) {
					vx = 0;
					vy = 0;
				}
				ox += vx * k;
				oy += vy * k;

				var drifting = cfg.drift > 0 && ! reduced && visible && ! document.hidden && 0 === vx && 0 === vy && now - idleAt > 1800;
				if ( drifting ) {
					var dir = cfg.dir || [ -1, 0 ];
					ox += dir[ 0 ] * cfg.drift * dt / 1000;
					oy += dir[ 1 ] * cfg.drift * dt / 1000;
				}
				moving = drifting || 0 !== vx || 0 !== vy;
			} else {
				moving = true;
			}

			// Tilt / squash from velocity.
			var skew = reduced ? 0 : ( cfg.skew || 0 );
			var sx = T.clamp( -vx * 0.35, -1, 1 ) * skew;
			var sy = T.clamp( vy * 0.35, -1, 1 ) * skew * 0.5;
			var speed = T.clamp( Math.sqrt( vx * vx + vy * vy ) / 30, 0, 1 );
			root.style.setProperty( '--toaew-ic-sx', sx.toFixed( 2 ) );
			root.style.setProperty( '--toaew-ic-sy', sy.toFixed( 2 ) );
			root.style.setProperty( '--toaew-ic-speed', speed.toFixed( 3 ) );

			render();

			if ( moving || Math.abs( sx ) > 0.01 ) {
				window.requestAnimationFrame( frame );
			} else {
				running = false;
				lastTime = 0;
			}
		}

		function kick() {
			if ( ! running && 'drag' === mode ) {
				running = true;
				window.requestAnimationFrame( frame );
			}
		}

		/* ---- Focus: pan to an item ------------------------------------- */

		function panTo( index ) {
			var w = viewport.clientWidth;
			var h = viewport.clientHeight;
			var ci = index % cols;
			var cj = Math.floor( index / cols );
			var iNow = ( w / 2 - tileW / 2 - ox ) / cellW;
			var i = ci + Math.round( ( iNow - ci ) / cols ) * cols;
			var shift = 0 !== mod( i, 2 ) ? ( cfg.stagger || 0 ) * cellH : 0;
			var jNow = ( h / 2 - ( cellH / 2 ) - oy - shift ) / cellH;
			var j = cj + Math.round( ( jNow - cj ) / rows ) * rows;

			focusedIndex = index;
			pool.forEach( function ( cell ) {
				cell._key = '';
			} );
			tween = {
				start: window.performance.now(),
				duration: reduced ? 1 : 520,
				fx: ox,
				fy: oy,
				tx: w / 2 - tileW / 2 - i * cellW,
				ty: h / 2 - ( cellH - cssPx( '--toaew-ic-gap', 40 ) ) / 2 - j * cellH - shift,
			};
			kick();
		}

		/* ---- Detail dialog --------------------------------------------- */

		function openDetail( item ) {
			if ( ! dialog || ! dialog.showModal ) {
				return;
			}
			var tpl = item.querySelector( '.toaew-icanvas__detail-tpl' );
			var content = dialog.querySelector( '.toaew-icanvas__d-content' );
			if ( ! tpl || ! content ) {
				return;
			}
			content.innerHTML = '';
			content.appendChild( tpl.content.cloneNode( true ) );
			dialog._return = item.querySelector( '.toaew-icanvas__tile' );
			dialog.showModal();
		}

		if ( dialog ) {
			dialog.querySelector( '.toaew-icanvas__close' ).addEventListener( 'click', function () {
				dialog.close();
			} );
			dialog.addEventListener( 'click', function ( event ) {
				if ( event.target === dialog ) {
					dialog.close();
				}
			} );
			dialog.addEventListener( 'close', function () {
				if ( dialog._return && 'drag' !== mode ) {
					dialog._return.focus();
				} else if ( dialog._return ) {
					dialog._return.focus( { preventScroll: true } );
				}
			} );
		}

		items.forEach( function ( item, index ) {
			var tile = item.querySelector( '.toaew-icanvas__tile' );
			if ( ! tile ) {
				return;
			}
			if ( 'BUTTON' === tile.tagName ) {
				tile.addEventListener( 'click', function () {
					openDetail( item );
				} );
			}
			tile.addEventListener( 'focus', function () {
				if ( 'drag' === mode ) {
					panTo( index );
				}
			} );
		} );

		list.addEventListener( 'focusout', function ( event ) {
			if ( ! list.contains( event.relatedTarget ) ) {
				focusedIndex = -1;
				pool.forEach( function ( cell ) {
					cell.classList.remove( 'is-focused' );
				} );
			}
		} );

		/* ---- Pointer ---------------------------------------------------- */

		viewport.addEventListener( 'pointerdown', function ( event ) {
			if ( 'drag' !== mode || ( 'mouse' === event.pointerType && 0 !== event.button ) ) {
				return;
			}
			tween = null;
			drag = {
				id: event.pointerId,
				x: event.clientX,
				y: event.clientY,
				lx: event.clientX,
				ly: event.clientY,
				lt: event.timeStamp,
				moved: 0,
				touch: 'touch' === event.pointerType,
			};
			vx = 0;
			vy = 0;
			try {
				viewport.setPointerCapture( event.pointerId );
			} catch ( e ) {}
			root.classList.add( 'is-dragging' );
			kick();
		} );

		viewport.addEventListener( 'pointermove', function ( event ) {
			if ( ! drag || event.pointerId !== drag.id ) {
				return;
			}
			var dx = event.clientX - drag.lx;
			var dy = ( drag.touch && cfg.panY ) ? 0 : event.clientY - drag.ly;
			var dt = Math.max( 1, event.timeStamp - drag.lt );
			ox += dx;
			oy += dy;
			drag.moved += Math.abs( dx ) + Math.abs( dy );
			vx = vx * 0.6 + ( dx / dt * 16.67 ) * 0.4;
			vy = vy * 0.6 + ( dy / dt * 16.67 ) * 0.4;
			drag.lx = event.clientX;
			drag.ly = event.clientY;
			drag.lt = event.timeStamp;
		} );

		function endDrag( event ) {
			if ( ! drag || event.pointerId !== drag.id ) {
				return;
			}
			var moved = drag.moved;
			var stale = event.timeStamp - drag.lt > 80;
			drag = null;
			root.classList.remove( 'is-dragging' );
			idleAt = window.performance.now();
			if ( stale ) {
				vx = 0;
				vy = 0;
			}
			suppressClick = moved > 6;

			// A tap (no drag) on a cell acts on the matching real item.
			if ( ! suppressClick && 'pointerup' === event.type ) {
				var hit = document.elementFromPoint( event.clientX, event.clientY );
				var cell = hit && hit.closest ? hit.closest( '.toaew-icanvas__cell' ) : null;
				if ( cell && plane.contains( cell ) ) {
					var item = items[ parseInt( cell.getAttribute( 'data-index' ), 10 ) ];
					var tile = item ? item.querySelector( '.toaew-icanvas__tile' ) : null;
					if ( tile && 'DIV' !== tile.tagName ) {
						if ( 'touch' === event.pointerType && root.classList.contains( 'toaew-icanvas--caption-hover' ) && ! cell.classList.contains( 'is-tapped' ) ) {
							pool.forEach( function ( c ) {
								c.classList.remove( 'is-tapped' );
							} );
							cell.classList.add( 'is-tapped' );
						} else {
							tile.click();
						}
					}
				}
			}
			kick();
		}

		viewport.addEventListener( 'pointerup', endDrag );
		viewport.addEventListener( 'pointercancel', endDrag );

		viewport.addEventListener( 'wheel', function ( event ) {
			if ( ! cfg.wheel || 'drag' !== mode ) {
				return;
			}
			event.preventDefault();
			tween = null;
			ox -= event.deltaX;
			oy -= event.deltaY;
			idleAt = window.performance.now();
			kick();
		}, { passive: false } );

		root.addEventListener( 'keydown', function ( event ) {
			if ( 'drag' !== mode || ! list.contains( document.activeElement ) ) {
				return;
			}
			var map = { ArrowLeft: [ 1, 0 ], ArrowRight: [ -1, 0 ], ArrowUp: [ 0, 1 ], ArrowDown: [ 0, -1 ] };
			var d = map[ event.key ];
			if ( ! d ) {
				return;
			}
			event.preventDefault();
			tween = { start: window.performance.now(), duration: reduced ? 1 : 360, fx: ox, fy: oy, tx: ox + d[ 0 ] * cellW, ty: oy + d[ 1 ] * cellH };
			kick();
		} );

		/* ---- Grid ----------------------------------------------------------- */

		function setupGrid() {
			var limit = parseInt( cfg.gridLimit, 10 ) || 0;
			var folded = 'grid' === mode && ! expanded && limit > 0 && N > limit;
			items.forEach( function ( item, i ) {
				item.classList.toggle( 'is-folded', folded && i >= limit );
			} );
			root.classList.toggle( 'has-more', folded );
		}

		if ( moreBtn ) {
			moreBtn.addEventListener( 'click', function () {
				var limit = parseInt( cfg.gridLimit, 10 ) || 0;
				expanded = true;
				setupGrid();
				var first = items[ limit ] && items[ limit ].querySelector( '.toaew-icanvas__tile' );
				if ( first ) {
					first.focus( { preventScroll: true } );
				}
			} );
		}

		/* ---- Apply ----------------------------------------------------- */

		function apply( force ) {
			var dev = currentDevice();
			var next = resolveMode( dev );
			if ( ! force && next === mode && dev === device ) {
				if ( 'drag' === mode ) {
					build();
				}
				return;
			}
			mode = next;
			device = dev;
			root.setAttribute( 'data-mode', mode );
			root.classList.add( 'is-ready' );
			root.classList.toggle( 'is-pan-y', !! cfg.panY );
			setupGrid();
			if ( 'drag' === mode ) {
				build();
				idleAt = window.performance.now() - 1200;
				kick();
			} else {
				plane.innerHTML = '';
				pool = [];
			}
		}

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				visible = entries.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				if ( visible ) {
					kick();
				}
			} ).observe( root );
		}

		document.addEventListener( 'visibilitychange', kick );

		apply( true );

		var timer = null;
		var lastW = window.innerWidth;
		function onResize() {
			if ( ! root.isConnected ) {
				window.removeEventListener( 'resize', onResize );
				return;
			}
			if ( window.innerWidth === lastW ) {
				return;
			}
			lastW = window.innerWidth;
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				apply( false );
			}, 150 );
		}
		window.addEventListener( 'resize', onResize, { passive: true } );
		window.addEventListener( 'load', function () {
			if ( 'drag' === mode ) {
				build();
			}
		} );
	} );
}() );
