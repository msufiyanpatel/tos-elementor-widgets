/**
 * TOS Physics Playground (Matter.js, bundled as window.Matter).
 *
 * Real DOM items, positioned each frame from their physics bodies. Own
 * pointer handling instead of Matter's mouse module (which would block page
 * scrolling on phones): only touching an item grabs it, empty space keeps
 * scrolling the page. Sleeps when everything is still, pauses off-screen,
 * and falls back to the static tag cloud on very slow devices.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-physics-playground', '.toaew-phys', function ( root ) {
		var M = window.Matter;
		var area = root.querySelector( '.toaew-phys__area' );
		var listEl = root.querySelector( '.toaew-phys__items' );
		var resetBtn = root.querySelector( '.toaew-phys__reset' );
		var startBtn = root.querySelector( '.toaew-phys__start' );
		var cfg = {};

		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		if ( ! M || ! area || ! listEl ) {
			return;
		}

		var allItems = Array.prototype.slice.call( listEl.querySelectorAll( '.toaew-phys__item' ) );
		var engine = null;
		var walls = [];
		var entries = [];
		var pusher = null;
		var grab = null;
		var running = false;
		var visible = false;
		var started = false;
		var lastTime = 0;
		var mode = '';
		var device = '';
		var timers = [];
		var perf = { frames: 0, slow: 0, until: 0 };
		var pointer = { x: -9999, y: -9999, inside: false };
		var W = 0;
		var H = 0;

		/* ---- Mode ------------------------------------------------------ */

		function currentDevice() {
			var w = window.innerWidth;
			if ( w <= T.breakpoint( 'mobile' ) ) {
				return 'mobile';
			}
			return w <= T.breakpoint( 'tablet' ) ? 'tablet' : 'desktop';
		}

		function resolveMode( dev ) {
			var tablet = cfg.tablet && 'inherit' !== cfg.tablet ? cfg.tablet : 'full';
			var out = 'full';
			if ( 'tablet' === dev ) {
				out = tablet;
			} else if ( 'mobile' === dev ) {
				out = cfg.mobile && 'inherit' !== cfg.mobile ? cfg.mobile : tablet;
			}
			return T.reducedMotion() ? 'static' : out;
		}

		function activeItems() {
			var max = parseInt( cfg.mobileMax, 10 ) || 0;
			var count = 0;
			return allItems.filter( function ( li ) {
				var mobileHidden = 'mobile' === device && li.classList.contains( 'is-hide-mobile' );
				li.classList.remove( 'is-over-max' );
				if ( mobileHidden ) {
					return false;
				}
				count++;
				if ( 'mobile' === device && max > 0 && count > max ) {
					li.classList.add( 'is-over-max' );
					return false;
				}
				return true;
			} );
		}

		/* ---- Teardown -------------------------------------------------- */

		function teardown() {
			timers.forEach( window.clearTimeout );
			timers = [];
			if ( engine ) {
				M.World.clear( engine.world, false );
				M.Engine.clear( engine );
			}
			engine = null;
			walls = [];
			entries = [];
			pusher = null;
			grab = null;
			allItems.forEach( function ( li ) {
				li.style.transform = '';
			} );
			root.classList.remove( 'is-dropped', 'can-grab', 'is-grabbing', 'is-waiting' );
		}

		/* ---- Build ------------------------------------------------------ */

		function gravity() {
			return parseFloat( window.getComputedStyle( root ).getPropertyValue( '--toaew-phys-gravity' ) ) || 1;
		}

		function buildWalls() {
			var t = 200;
			if ( walls.length ) {
				M.Composite.remove( engine.world, walls );
			}
			walls = [
				M.Bodies.rectangle( W / 2, H + t / 2, W + t * 4, t, { isStatic: true } ),
				M.Bodies.rectangle( -t / 2, H / 2 - H, t, H * 4, { isStatic: true } ),
				M.Bodies.rectangle( W + t / 2, H / 2 - H, t, H * 4, { isStatic: true } ),
				M.Bodies.rectangle( W / 2, -H * 2.5 - t / 2, W + t * 4, t, { isStatic: true } ),
			];
			M.Composite.add( engine.world, walls );
		}

		function autofit( items ) {
			root.style.setProperty( '--toaew-phys-fit', '1' );
			if ( ! cfg.autofit ) {
				return;
			}
			var total = 0;
			items.forEach( function ( li ) {
				var b = li.firstElementChild;
				total += b.offsetWidth * b.offsetHeight;
			} );
			var budget = W * H * 0.42;
			if ( total > budget ) {
				root.style.setProperty( '--toaew-phys-fit', Math.max( 0.45, Math.sqrt( budget / total ) ).toFixed( 3 ) );
			}
		}

		function build() {
			W = area.clientWidth;
			H = area.clientHeight;
			engine = M.Engine.create( { enableSleeping: true } );
			engine.gravity.y = gravity();
			buildWalls();

			var items = activeItems();
			autofit( items );

			entries = items.map( function ( li ) {
				var el = li.firstElementChild;
				var w = el.offsetWidth;
				var h = el.offsetHeight;
				var shape = el.getAttribute( 'data-shape' );
				var opts = {
					restitution: cfg.bounce,
					friction: cfg.friction,
					frictionAir: 0.012,
					density: 0.0015,
				};
				var body;
				if ( 'circle' === shape ) {
					body = M.Bodies.circle( 0, 0, Math.max( w, h ) / 2, opts );
				} else {
					opts.chamfer = { radius: 'pill' === shape ? Math.min( w, h ) / 2 - 0.5 : Math.min( 12, Math.min( w, h ) / 4 ) };
					body = M.Bodies.rectangle( 0, 0, w, h, opts );
				}
				return { li: li, el: el, body: body, w: w, h: h, added: false };
			} );
		}

		function drop() {
			if ( ! engine ) {
				return;
			}
			started = true;
			root.classList.remove( 'is-waiting' );
			root.classList.add( 'is-dropped' );

			entries.forEach( function ( e, i ) {
				var place = function () {
					var x = e.w / 2 + Math.random() * Math.max( 1, W - e.w );
					M.Body.setPosition( e.body, { x: x, y: -e.h - Math.random() * 120 } );
					M.Body.setAngle( e.body, ( Math.random() - 0.5 ) * 0.8 );
					M.Body.setVelocity( e.body, { x: ( Math.random() - 0.5 ) * 2, y: 0 } );
					M.Body.setAngularVelocity( e.body, 0 );
					M.Sleeping.set( e.body, false );
					if ( ! e.added ) {
						M.Composite.add( engine.world, e.body );
						e.added = true;
					}
					e.li.style.visibility = '';
				};
				if ( cfg.stagger > 0 ) {
					e.li.style.visibility = 'hidden';
					timers.push( window.setTimeout( place, i * cfg.stagger ) );
				} else {
					place();
				}
			} );

			perf = { frames: 0, slow: 0, until: window.performance.now() + 2500 };
			kick();
		}

		/* ---- Loop ------------------------------------------------------- */

		function sync() {
			entries.forEach( function ( e ) {
				if ( ! e.added ) {
					return;
				}
				var p = e.body.position;
				e.li.style.transform = 'translate3d(' + ( p.x - e.w / 2 ).toFixed( 1 ) + 'px,' + ( p.y - e.h / 2 ).toFixed( 1 ) + 'px,0) rotate(' + e.body.angle.toFixed( 4 ) + 'rad)';
			} );
		}

		function allAsleep() {
			return entries.every( function ( e ) {
				return ! e.added || e.body.isSleeping;
			} );
		}

		function frame( now ) {
			var dt = lastTime ? Math.min( 34, now - lastTime ) : 16.67;
			lastTime = now;

			if ( ! engine ) {
				running = false;
				return;
			}

			// Slow device guard while the pile settles.
			if ( now < perf.until ) {
				perf.frames++;
				if ( dt > 33 ) {
					perf.slow++;
				}
				if ( perf.frames > 40 && perf.slow / perf.frames > 0.6 ) {
					running = false;
					lastTime = 0;
					teardown();
					mode = 'static';
					root.setAttribute( 'data-mode', 'static' );
					return;
				}
			}

			if ( pusher ) {
				var target = pointer.inside ? pointer : { x: -9999, y: -9999 };
				var pp = pusher.position;
				M.Body.setVelocity( pusher, { x: ( target.x - pp.x ) * 0.5, y: ( target.y - pp.y ) * 0.5 } );
				M.Body.setPosition( pusher, { x: pp.x + ( target.x - pp.x ) * 0.5, y: pp.y + ( target.y - pp.y ) * 0.5 } );
			}

			M.Engine.update( engine, dt );
			sync();

			var busy = grab || pusher && pointer.inside || timers.length && ! entries.every( function ( e ) {
				return e.added;
			} );

			if ( visible && ! document.hidden && ( busy || ! allAsleep() ) ) {
				window.requestAnimationFrame( frame );
			} else {
				running = false;
				lastTime = 0;
			}
		}

		function kick() {
			if ( ! running && engine && visible ) {
				running = true;
				window.requestAnimationFrame( frame );
			}
		}

		/* ---- Pointer ---------------------------------------------------- */

		function local( event ) {
			var r = area.getBoundingClientRect();
			return { x: event.clientX - r.left, y: event.clientY - r.top };
		}

		listEl.addEventListener( 'pointerdown', function ( event ) {
			if ( 'full' !== mode || ! cfg.grab || ! engine || ( 'mouse' === event.pointerType && 0 !== event.button ) ) {
				return;
			}
			var el = event.target.closest ? event.target.closest( '.toaew-phys__body' ) : null;
			var entry = el ? entries.filter( function ( e ) {
				return e.el === el;
			} )[ 0 ] : null;
			if ( ! entry || ! entry.added ) {
				return;
			}
			event.preventDefault();
			var p = local( event );
			var b = entry.body;
			var offset = M.Vector.rotate( { x: p.x - b.position.x, y: p.y - b.position.y }, -b.angle );
			grab = {
				id: event.pointerId,
				entry: entry,
				moved: 0,
				start: p,
				constraint: M.Constraint.create( { pointA: p, bodyB: b, pointB: offset, stiffness: 0.18, damping: 0.08, length: 0 } ),
			};
			M.Composite.add( engine.world, grab.constraint );
			M.Sleeping.set( b, false );
			try {
				listEl.setPointerCapture( event.pointerId );
			} catch ( e ) {}
			root.classList.add( 'is-grabbing' );
			kick();
		} );

		listEl.addEventListener( 'pointermove', function ( event ) {
			if ( ! grab || event.pointerId !== grab.id ) {
				return;
			}
			var p = local( event );
			grab.moved = Math.max( grab.moved, Math.abs( p.x - grab.start.x ) + Math.abs( p.y - grab.start.y ) );
			grab.constraint.pointA = p;
		} );

		function release( event ) {
			if ( ! grab || event.pointerId !== grab.id ) {
				return;
			}
			var g = grab;
			grab = null;
			M.Composite.remove( engine.world, g.constraint );
			root.classList.remove( 'is-grabbing' );

			// A tap (no drag) on a linked item follows the link.
			if ( g.moved < 6 && 'pointerup' === event.type && 'A' === g.entry.el.tagName ) {
				g.entry.el.click();
			}
			kick();
		}

		listEl.addEventListener( 'pointerup', release );
		listEl.addEventListener( 'pointercancel', release );

		// Links: only the synthetic click above navigates (drags never do).
		listEl.addEventListener( 'click', function ( event ) {
			if ( 'full' === mode && cfg.grab && event.isTrusted ) {
				var a = event.target.closest ? event.target.closest( 'a.toaew-phys__body' ) : null;
				if ( a ) {
					event.preventDefault();
				}
			}
		} );

		area.addEventListener( 'pointermove', function ( event ) {
			if ( 'mouse' !== event.pointerType ) {
				return;
			}
			var p = local( event );
			pointer.x = p.x;
			pointer.y = p.y;
			pointer.inside = true;
			if ( pusher ) {
				kick();
			}
		} );

		area.addEventListener( 'pointerleave', function () {
			pointer.inside = false;
		} );

		/* ---- Tilt (phones) ---------------------------------------------- */

		var tiltOn = false;
		function enableTilt() {
			if ( tiltOn || ! cfg.tilt || 'mobile' !== device ) {
				return;
			}
			var listen = function () {
				tiltOn = true;
				window.addEventListener( 'deviceorientation', function ( ev ) {
					if ( ! engine || null === ev.gamma ) {
						return;
					}
					var g = gravity();
					engine.gravity.x = T.clamp( ev.gamma / 45, -1, 1 ) * g;
					engine.gravity.y = T.clamp( ( ev.beta || 0 ) / 45, 0.2, 1 ) * g;
					entries.forEach( function ( e ) {
						M.Sleeping.set( e.body, false );
					} );
					kick();
				} );
			};
			var DOE = window.DeviceOrientationEvent;
			if ( DOE && 'function' === typeof DOE.requestPermission ) {
				DOE.requestPermission().then( function ( state ) {
					if ( 'granted' === state ) {
						listen();
					}
				} ).catch( function () {} );
			} else if ( DOE ) {
				listen();
			}
		}

		area.addEventListener( 'click', enableTilt );

		/* ---- Apply ------------------------------------------------------- */

		function apply( force ) {
			var dev = currentDevice();
			var next = resolveMode( dev );
			if ( ! force && next === mode && dev === device && area.clientWidth === W ) {
				return;
			}
			var wasStarted = started;
			teardown();
			mode = next;
			device = dev;
			root.setAttribute( 'data-mode', mode );
			root.classList.add( 'is-ready' );

			if ( 'static' === mode ) {
				activeItems();
				return;
			}

			build();
			root.classList.toggle( 'can-grab', 'full' === mode && !! cfg.grab );
			if ( 'full' === mode && cfg.push && window.matchMedia && window.matchMedia( '(hover: hover)' ).matches ) {
				pusher = M.Bodies.circle( -9999, -9999, 36, { isStatic: false, inertia: Infinity, frictionAir: 1, collisionFilter: { group: 0 } } );
				pusher.mass = 50;
				M.Body.setStatic( pusher, true );
				M.Composite.add( engine.world, pusher );
			}

			if ( wasStarted || 'load' === cfg.trigger ) {
				drop();
			} else {
				root.classList.add( 'is-waiting' );
			}
		}

		if ( startBtn ) {
			startBtn.addEventListener( 'click', function () {
				drop();
			} );
		}
		if ( 'click' === cfg.trigger ) {
			area.addEventListener( 'click', function ( event ) {
				if ( ! started && event.target !== resetBtn ) {
					drop();
				}
			} );
		}

		if ( resetBtn ) {
			resetBtn.addEventListener( 'click', function ( event ) {
				event.stopPropagation();
				if ( 'static' !== mode ) {
					timers.forEach( window.clearTimeout );
					timers = [];
					drop();
				}
			} );
		}

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( list ) {
				visible = list.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				if ( visible && ! started && 'view' === cfg.trigger && engine ) {
					drop();
				}
				kick();
			}, { threshold: 0.3 } ).observe( area );
		} else {
			visible = true;
		}

		document.addEventListener( 'visibilitychange', kick );

		apply( true );

		var timer = null;
		var lastW = window.innerWidth;
		function onResize() {
			if ( ! root.isConnected ) {
				window.removeEventListener( 'resize', onResize );
				teardown();
				return;
			}
			if ( window.innerWidth === lastW ) {
				return;
			}
			lastW = window.innerWidth;
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				apply( false );
			}, 200 );
		}
		window.addEventListener( 'resize', onResize, { passive: true } );
	} );
}() );
