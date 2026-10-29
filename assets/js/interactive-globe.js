/**
 * TOS Interactive Globe.
 *
 * Drives cobe (window.TOAEWCobe, bundled): auto-rotation, drag with
 * momentum, fly-to on marker / list click. Marker cards are HTML placed
 * with the same projection cobe uses, so they line up in every browser
 * (no CSS anchor positioning needed). Renders only while visible.
 */
( function () {
	'use strict';

	var T = window.TOAEW;
	var ELEVATION = 0.05;
	var RADIUS = 0.8;

	var colorCtx = null;

	function rgb( value, fallback ) {
		value = ( value || '' ).trim();
		if ( ! value ) {
			return fallback;
		}
		if ( ! colorCtx ) {
			colorCtx = document.createElement( 'canvas' ).getContext( '2d' );
		}
		colorCtx.fillStyle = '#000';
		colorCtx.fillStyle = value;
		var out = colorCtx.fillStyle;
		var m;
		if ( '#' === out.charAt( 0 ) ) {
			return [ parseInt( out.substr( 1, 2 ), 16 ) / 255, parseInt( out.substr( 3, 2 ), 16 ) / 255, parseInt( out.substr( 5, 2 ), 16 ) / 255 ];
		}
		m = /rgba?\(([\d.]+),\s*([\d.]+),\s*([\d.]+)/.exec( out );
		return m ? [ m[ 1 ] / 255, m[ 2 ] / 255, m[ 3 ] / 255 ] : fallback;
	}

	function hasWebGL() {
		try {
			var c = document.createElement( 'canvas' );
			return !! ( c.getContext( 'webgl2' ) || c.getContext( 'webgl' ) );
		} catch ( e ) {
			return false;
		}
	}

	// cobe's location → unit vector.
	function vec( lat, lng ) {
		var r = lat * Math.PI / 180;
		var a = lng * Math.PI / 180 - Math.PI;
		var c = Math.cos( r );
		return [ -c * Math.cos( a ), Math.sin( r ), c * Math.sin( a ) ];
	}

	// cobe's projection (same maths as its internal marker anchors).
	function project( v, phi, theta ) {
		var cr = Math.cos( theta );
		var ca = Math.cos( phi );
		var sr = Math.sin( theta );
		var sa = Math.sin( phi );
		var k = RADIUS + ELEVATION;
		var t0 = v[ 0 ] * k;
		var t1 = v[ 1 ] * k;
		var t2 = v[ 2 ] * k;
		var c = ca * t0 + sa * t2;
		var s = sa * sr * t0 + cr * t1 - ca * sr * t2;
		var z = -sa * cr * t0 + sr * t1 + ca * cr * t2;
		return { x: ( c + 1 ) / 2, y: ( -s + 1 ) / 2, front: z >= 0 };
	}

	function phiFor( lng ) {
		return 1.5 * Math.PI - lng * Math.PI / 180;
	}

	function wrap( a ) {
		while ( a > Math.PI ) {
			a -= 2 * Math.PI;
		}
		while ( a < -Math.PI ) {
			a += 2 * Math.PI;
		}
		return a;
	}

	T.register( 'toaew-interactive-globe', '.toaew-globe', function ( root ) {
		var canvas = root.querySelector( '.toaew-globe__canvas' );
		var sphere = root.querySelector( '.toaew-globe__sphere' );
		var markers = Array.prototype.slice.call( root.querySelectorAll( '.toaew-globe__marker' ) );
		var listItems = Array.prototype.slice.call( root.querySelectorAll( '.toaew-globe__item' ) );
		var detailPanels = Array.prototype.slice.call( root.querySelectorAll( '.toaew-globe__details .toaew-globe__detail' ) );
		var cfg = {};

		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var places = cfg.places || [];
		var vecs = places.map( function ( p ) {
			return vec( p[ 0 ], p[ 1 ] );
		} );
		var reduced = T.reducedMotion();
		var globe = null;
		var phi = phiFor( ( cfg.start || [ 0, 0 ] )[ 1 ] );
		var baseTheta = ( cfg.tilt || 0 ) * Math.PI / 180;
		var theta = baseTheta;
		var vPhi = 0;
		var vTheta = 0;
		var drag = null;
		var tween = null;
		var lastInteract = 0;
		var visible = false;
		var running = false;
		var lastTime = 0;
		var size = 0;
		var active = -1;
		var pinned = false;
		var device = '';

		function isMobile() {
			return window.innerWidth <= T.breakpoint( 'mobile' );
		}

		/* ---- Setup ------------------------------------------------------ */

		function options() {
			var cs = window.getComputedStyle( root );
			var mobile = isMobile();
			var dpr = Math.min( window.devicePixelRatio || 1, mobile ? ( cfg.mobileDpr || 1.5 ) : ( cfg.dpr || 2 ) );
			var markerColor = rgb( cs.getPropertyValue( '--toaew-globe-marker' ), [ 0.16, 0.42, 0.94 ] );
			var showArcs = ! mobile || cfg.mobileArcs;

			return {
				devicePixelRatio: dpr,
				width: size,
				height: size,
				phi: phi,
				theta: theta,
				dark: cfg.dark ? 1 : 0,
				diffuse: cfg.diffuse || 1.2,
				mapSamples: cfg.samples || 16000,
				mapBrightness: cfg.brightness || 6,
				baseColor: rgb( cs.getPropertyValue( '--toaew-globe-base' ), [ 0.9, 0.92, 0.95 ] ),
				markerColor: markerColor,
				glowColor: rgb( cs.getPropertyValue( '--toaew-globe-glow' ), [ 1, 1, 1 ] ),
				arcColor: rgb( cs.getPropertyValue( '--toaew-globe-arc' ), markerColor ),
				arcHeight: cfg.arcHeight || 0.25,
				arcWidth: cfg.arcWidth || 0.6,
				markerElevation: ELEVATION,
				markers: places.map( function ( p ) {
					var m = { location: [ p[ 0 ], p[ 1 ] ], size: 's' === p[ 2 ] ? 0.03 : ( 'l' === p[ 2 ] ? 0.075 : 0.05 ) };
					if ( p[ 3 ] ) {
						m.color = rgb( p[ 3 ], markerColor );
					}
					return m;
				} ),
				arcs: showArcs ? ( cfg.arcs || [] ).map( function ( pair ) {
					return { from: [ places[ pair[ 0 ] ][ 0 ], places[ pair[ 0 ] ][ 1 ] ], to: [ places[ pair[ 1 ] ][ 0 ], places[ pair[ 1 ] ][ 1 ] ] };
				} ) : [],
			};
		}

		function create() {
			if ( globe ) {
				globe.destroy();
				globe = null;
			}
			size = Math.round( sphere.clientWidth );
			if ( ! size ) {
				return;
			}
			globe = window.TOAEWCobe( canvas, options() );
			root.classList.add( 'is-live' );
			kick();
		}

		function setup() {
			device = isMobile() ? 'mobile' : 'desktop';
			var useStatic = 'mobile' === device && cfg.mobileStatic;
			root.classList.toggle( 'is-static', useStatic );

			if ( useStatic ) {
				if ( globe ) {
					globe.destroy();
					globe = null;
				}
				return;
			}
			if ( ! window.TOAEWCobe || ! hasWebGL() ) {
				root.classList.add( 'no-webgl' );
				return;
			}
			create();
		}

		/* ---- Loop ------------------------------------------------------- */

		function placeMarkers() {
			markers.forEach( function ( el, i ) {
				var v = vecs[ i ];
				if ( ! v ) {
					return;
				}
				var p = project( v, phi, theta );
				el.style.transform = 'translate3d(' + ( p.x * size ).toFixed( 1 ) + 'px,' + ( p.y * size ).toFixed( 1 ) + 'px,0)';
				el.classList.toggle( 'is-front', p.front );
				el.setAttribute( 'data-align', p.x < 0.3 ? 'left' : ( p.x > 0.7 ? 'right' : 'center' ) );
				if ( p.y < 0.35 ) {
					el.setAttribute( 'data-below', '' );
				} else {
					el.removeAttribute( 'data-below' );
				}
				if ( ! p.front && i === active && ! tween ) {
					setActive( -1 );
				}
			} );
		}

		function frame( now ) {
			var dt = lastTime ? Math.min( 64, now - lastTime ) : 16;
			lastTime = now;
			var k = dt / 16.67;

			if ( tween ) {
				var t = Math.min( 1, ( now - tween.start ) / tween.duration );
				var e = 1 - Math.pow( 1 - t, 3 );
				phi = tween.fp + tween.dp * e;
				theta = tween.ft + ( tween.tt - tween.ft ) * e;
				if ( t >= 1 ) {
					tween = null;
					lastInteract = now;
				}
			} else if ( ! drag ) {
				vPhi *= Math.pow( 0.92, k );
				vTheta *= Math.pow( 0.9, k );
				phi += vPhi * k;
				theta = T.clamp( theta + vTheta * k, -0.9, 0.9 );
				if ( ! reduced && cfg.speed > 0 && ! pinned && now - lastInteract > ( cfg.resume || 0 ) * 1000 ) {
					phi += cfg.speed * 0.0025 * k;
					theta += ( baseTheta - theta ) * 0.01 * k;
				}
			}

			if ( globe ) {
				globe.update( { phi: phi, theta: theta } );
			}
			placeMarkers();

			if ( visible && ! document.hidden && globe ) {
				window.requestAnimationFrame( frame );
			} else {
				running = false;
				lastTime = 0;
			}
		}

		function kick() {
			if ( ! running && visible && globe ) {
				running = true;
				window.requestAnimationFrame( frame );
			}
		}

		/* ---- Active marker --------------------------------------------- */

		function setActive( index ) {
			active = index;
			markers.forEach( function ( el, i ) {
				el.classList.toggle( 'is-active', i === index && 'none' !== cfg.cards );
				var pin = el.querySelector( '.toaew-globe__pin' );
				if ( pin && pin.hasAttribute( 'aria-expanded' ) ) {
					pin.setAttribute( 'aria-expanded', i === index ? 'true' : 'false' );
				}
			} );
			listItems.forEach( function ( btn ) {
				var on = parseInt( btn.getAttribute( 'data-index' ), 10 ) === index;
				btn.classList.toggle( 'is-active', on );
				btn.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			} );
			// Details panel: show the selected place (keep the last one when cleared).
			if ( index >= 0 ) {
				var match = detailPanels.some( function ( el ) {
					return parseInt( el.getAttribute( 'data-index' ), 10 ) === index;
				} );
				if ( match ) {
					detailPanels.forEach( function ( el ) {
						el.hidden = parseInt( el.getAttribute( 'data-index' ), 10 ) !== index;
					} );
				}
			}
			if ( index < 0 ) {
				pinned = false;
			}
		}

		function flyTo( index ) {
			var p = places[ index ];
			if ( ! p ) {
				return;
			}
			var target = phiFor( p[ 1 ] );
			tween = {
				start: window.performance.now(),
				duration: reduced ? 1 : 900,
				fp: phi,
				dp: wrap( target - phi ),
				ft: theta,
				tt: T.clamp( p[ 0 ] * Math.PI / 180 * 0.8, -0.6, 0.6 ),
			};
			vPhi = 0;
			vTheta = 0;
			pinned = true;
			setActive( index );
			kick();
		}

		listItems.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var index = parseInt( btn.getAttribute( 'data-index' ), 10 );
				if ( index === active && pinned ) {
					setActive( -1 );
					lastInteract = window.performance.now();
					return;
				}
				flyTo( index );
			} );
		} );

		markers.forEach( function ( el, i ) {
			var pin = el.querySelector( '.toaew-globe__pin' );
			if ( ! pin ) {
				return;
			}
			pin.addEventListener( 'click', function () {
				if ( i === active && pinned ) {
					setActive( -1 );
				} else {
					pinned = true;
					setActive( i );
				}
				lastInteract = window.performance.now();
			} );
			if ( 'hover' === cfg.cards ) {
				el.addEventListener( 'mouseenter', function () {
					if ( ! pinned ) {
						setActive( i );
					}
				} );
				el.addEventListener( 'mouseleave', function () {
					if ( ! pinned ) {
						setActive( -1 );
					}
				} );
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( active >= 0 && ! root.contains( event.target ) ) {
				setActive( -1 );
			}
		} );

		root.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key && active >= 0 ) {
				setActive( -1 );
			}
		} );

		/* ---- Drag ------------------------------------------------------- */

		canvas.addEventListener( 'pointerdown', function ( event ) {
			if ( ! cfg.drag || ! globe || ( 'mouse' === event.pointerType && 0 !== event.button ) ) {
				return;
			}
			tween = null;
			drag = { id: event.pointerId, x: event.clientX, y: event.clientY, t: event.timeStamp, touch: 'touch' === event.pointerType, moved: 0 };
			vPhi = 0;
			vTheta = 0;
			try {
				canvas.setPointerCapture( event.pointerId );
			} catch ( e ) {}
			root.classList.add( 'is-grabbing' );
			kick();
		} );

		canvas.addEventListener( 'pointermove', function ( event ) {
			if ( ! drag || event.pointerId !== drag.id ) {
				return;
			}
			var dx = event.clientX - drag.x;
			var dy = drag.touch ? 0 : event.clientY - drag.y;
			var dt = Math.max( 1, event.timeStamp - drag.t );
			var f = 3.2 / Math.max( 200, size );
			phi += dx * f;
			theta = T.clamp( theta + dy * f * 0.7, -0.9, 0.9 );
			vPhi = vPhi * 0.5 + ( dx * f / dt * 16.67 ) * 0.5;
			vTheta = vTheta * 0.5 + ( dy * f * 0.7 / dt * 16.67 ) * 0.5;
			drag.moved += Math.abs( dx ) + Math.abs( dy );
			drag.x = event.clientX;
			drag.y = event.clientY;
			drag.t = event.timeStamp;
		} );

		function endDrag( event ) {
			if ( ! drag || event.pointerId !== drag.id ) {
				return;
			}
			if ( event.timeStamp - drag.t > 80 ) {
				vPhi = 0;
				vTheta = 0;
			}
			if ( drag.moved < 4 && active >= 0 && pinned ) {
				setActive( -1 );
			}
			drag = null;
			root.classList.remove( 'is-grabbing' );
			lastInteract = window.performance.now();
		}

		canvas.addEventListener( 'pointerup', endDrag );
		canvas.addEventListener( 'pointercancel', endDrag );

		/* ---- Visibility / resize ---------------------------------------- */

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				visible = entries.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				kick();
			}, { rootMargin: '100px 0px' } ).observe( root );
		} else {
			visible = true;
		}

		document.addEventListener( 'visibilitychange', kick );

		setup();

		var timer = null;
		function onResize() {
			if ( ! root.isConnected ) {
				window.removeEventListener( 'resize', onResize );
				if ( globe ) {
					globe.destroy();
				}
				return;
			}
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				var nextDevice = isMobile() ? 'mobile' : 'desktop';
				if ( nextDevice !== device || Math.round( sphere.clientWidth ) !== size ) {
					setup();
				}
			}, 200 );
		}
		window.addEventListener( 'resize', onResize, { passive: true } );
	} );
}() );
