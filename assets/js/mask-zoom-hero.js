/**
 * TOS Mask Zoom Hero.
 *
 * Sizes the mask shape, finds the zoom origin (mask centre, a letter, or a
 * custom point) and maps scroll progress to:
 *   --toaew-mzh-s    mask zoom (exponential, so it feels like steady flight)
 *   --toaew-mzh-bgo  background opacity (fades once the window is huge)
 *   --toaew-mzh-m    media zoom-out
 *   --toaew-mzh-o    overlay content
 *   --toaew-mzh-hint scroll hint
 * Modes per device: full (pinned) | simple (no pin) | static. Reduced
 * motion → static (media + content, no mask).
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	var EASE = {
		linear: function ( t ) {
			return t;
		},
		'in': function ( t ) {
			return t * t;
		},
		inout: function ( t ) {
			return t < 0.5 ? 4 * t * t * t : 1 - Math.pow( -2 * t + 2, 3 ) / 2;
		},
	};

	T.register( 'toaew-mask-zoom-hero', '.toaew-mzh', function ( root ) {
		var sticky = root.querySelector( '.toaew-mzh__sticky' );
		var svg = root.querySelector( '.toaew-mzh__mask' );
		var wrap = root.querySelector( '.toaew-mzh__media-wrap' );
		var video = root.querySelector( 'video.toaew-mzh__media' );
		var cfg = {};

		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		if ( ! sticky || ! svg ) {
			return;
		}

		var ease = EASE[ cfg.ease ] || EASE.in;
		var mode = '';
		var device = '';
		var visible = true;
		var mobileSwapped = false;
		var last = {};

		T.ensureSticky( root );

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

		/* ---- Media ----------------------------------------------------- */

		function syncMedia() {
			if ( 'mobile' === device && cfg.mobileImg && ! mobileSwapped ) {
				mobileSwapped = true;
				var img = document.createElement( 'img' );
				img.className = 'toaew-mzh__media';
				img.alt = '';
				img.decoding = 'async';
				img.src = cfg.mobileImg;
				var old = wrap.querySelector( '.toaew-mzh__media' );
				if ( old ) {
					if ( old.pause ) {
						old.pause();
					}
					old.replaceWith( img );
				}
				video = null;
			}

			if ( ! video ) {
				return;
			}
			if ( cfg.video && ! video.getAttribute( 'src' ) ) {
				video.src = cfg.video;
			}
			var play = visible && ! document.hidden && ! T.reducedMotion();
			if ( play && video.paused ) {
				var p = video.play();
				if ( p && p.catch ) {
					p.catch( function () {} );
				}
			} else if ( ! play && ! video.paused ) {
				video.pause();
			}
		}

		/* ---- Geometry -------------------------------------------------- */

		function cssLength( value, fallback ) {
			var probe = document.createElement( 'div' );
			probe.style.cssText = 'position:absolute;visibility:hidden;height:0;width:' + value;
			sticky.appendChild( probe );
			var px = probe.getBoundingClientRect().width;
			probe.remove();
			return px || fallback;
		}

		function visibleShape() {
			var nodes = svg.querySelectorAll( 'mask .toaew-mzh__word, mask .toaew-mzh__shape, mask .toaew-mzh__logo' );
			for ( var i = 0; i < nodes.length; i++ ) {
				if ( 'none' !== window.getComputedStyle( nodes[ i ] ).display ) {
					return nodes[ i ];
				}
			}
			return null;
		}

		function layout() {
			var w = sticky.clientWidth;
			var h = sticky.clientHeight;
			var cx = w / 2;
			var cy = h / 2;
			var size = cssLength( 'var(--toaew-mzh-shape)', Math.min( w, h ) * 0.5 );

			// Text never wider than 92% of the hero (long words, narrow phones).
			Array.prototype.forEach.call( svg.querySelectorAll( '.toaew-mzh__word' ), function ( el ) {
				el.style.removeProperty( 'font-size' );
				if ( 'none' === window.getComputedStyle( el ).display ) {
					return;
				}
				try {
					var bw = el.getBBox().width;
					var max = w * 0.92;
					if ( bw > max ) {
						el.style.fontSize = ( parseFloat( window.getComputedStyle( el ).fontSize ) * max / bw ).toFixed( 2 ) + 'px';
					}
				} catch ( e ) {}
			} );

			Array.prototype.forEach.call( svg.querySelectorAll( '.toaew-mzh__shape' ), function ( el ) {
				if ( 'circle' === el.tagName.toLowerCase() ) {
					el.setAttribute( 'cx', cx );
					el.setAttribute( 'cy', cy );
					el.setAttribute( 'r', size / 2 );
					return;
				}
				var d;
				if ( root.classList.contains( 'toaew-mzh--arch' ) ) {
					var aw = size * 0.66;
					var ah = Math.min( size, h * 0.8 );
					var x0 = cx - aw / 2;
					var y0 = cy - ah / 2;
					d = 'M' + x0 + ' ' + ( y0 + aw / 2 ) + 'A' + ( aw / 2 ) + ' ' + ( aw / 2 ) + ' 0 0 1 ' + ( x0 + aw ) + ' ' + ( y0 + aw / 2 ) + 'V' + ( y0 + ah ) + 'H' + x0 + 'Z';
				} else {
					var rw = size;
					var rh = Math.min( size * 0.62, h * 0.8 );
					var r = Math.min( rw, rh ) * 0.12;
					var x1 = cx - rw / 2;
					var y1 = cy - rh / 2;
					d = 'M' + ( x1 + r ) + ' ' + y1 + 'H' + ( x1 + rw - r ) + 'Q' + ( x1 + rw ) + ' ' + y1 + ' ' + ( x1 + rw ) + ' ' + ( y1 + r ) + 'V' + ( y1 + rh - r ) + 'Q' + ( x1 + rw ) + ' ' + ( y1 + rh ) + ' ' + ( x1 + rw - r ) + ' ' + ( y1 + rh ) + 'H' + ( x1 + r ) + 'Q' + x1 + ' ' + ( y1 + rh ) + ' ' + x1 + ' ' + ( y1 + rh - r ) + 'V' + ( y1 + r ) + 'Q' + x1 + ' ' + y1 + ' ' + ( x1 + r ) + ' ' + y1 + 'Z';
				}
				el.setAttribute( 'd', d );
			} );

			var logo = svg.querySelector( '.toaew-mzh__logo' );
			if ( logo ) {
				logo.setAttribute( 'x', cx - size / 2 );
				logo.setAttribute( 'y', cy - size / 2 );
				logo.setAttribute( 'width', size );
				logo.setAttribute( 'height', size );
			}

			// Zoom origin.
			var ox = cx;
			var oy = cy;
			var shape = visibleShape();

			if ( 'custom' === cfg.origin ) {
				ox = w * ( cfg.ox || 0.5 );
				oy = h * ( cfg.oy || 0.5 );
			} else if ( shape ) {
				try {
					var box = shape.getBBox();
					ox = box.x + box.width / 2;
					oy = box.y + box.height / 2;
					if ( 'letter' === cfg.origin && shape.getExtentOfChar ) {
						var count = shape.getNumberOfChars();
						var index = Math.min( count - 1, Math.max( 0, ( cfg.letter || 1 ) - 1 ) );
						var ext = shape.getExtentOfChar( index );
						ox = ext.x + ext.width / 2;
						oy = ext.y + ext.height / 2;
					}
				} catch ( e ) {}
			}

			// Zooming into a gap (e.g. the hole of an "O") would fill the screen
			// with the background, so move the origin into the nearest stroke.
			if ( shape && 'custom' !== cfg.origin ) {
				var snapped = snapToStroke( shape, w, h, ox, oy );
				ox = snapped[ 0 ];
				oy = snapped[ 1 ];
			}

			root.style.setProperty( '--toaew-mzh-ox', ox.toFixed( 1 ) + 'px' );
			root.style.setProperty( '--toaew-mzh-oy', oy.toFixed( 1 ) + 'px' );
		}

		/**
		 * Rasterise the mask (1/4 scale) and return the centre of the stroke
		 * nearest to (x, y), or (x, y) when it can't be measured.
		 */
		function snapToStroke( shape, w, h, x, y ) {
			var k = 0.25;
			var cw = Math.max( 1, Math.round( w * k ) );
			var ch = Math.max( 1, Math.round( h * k ) );
			var canvas = document.createElement( 'canvas' );
			var ctx;
			var data;

			canvas.width = cw;
			canvas.height = ch;
			ctx = canvas.getContext( '2d', { willReadFrequently: true } );
			if ( ! ctx ) {
				return [ x, y ];
			}

			try {
				var tag = shape.tagName.toLowerCase();
				if ( 'text' === tag ) {
					var cs = window.getComputedStyle( shape );
					ctx.font = cs.fontStyle + ' ' + cs.fontWeight + ' ' + ( parseFloat( cs.fontSize ) * k ) + 'px ' + cs.fontFamily;
					if ( 'letterSpacing' in ctx ) {
						ctx.letterSpacing = ( ( parseFloat( cs.letterSpacing ) || 0 ) * k ) + 'px';
					}
					ctx.textAlign = 'center';
					ctx.textBaseline = 'middle';
					ctx.fillText( shape.textContent, cw / 2, ch / 2 );
				} else if ( 'image' === tag ) {
					var img = new window.Image();
					img.src = shape.getAttribute( 'href' );
					if ( ! img.complete || ! img.naturalWidth ) {
						img.onload = layout;
						return [ x, y ];
					}
					var bw = parseFloat( shape.getAttribute( 'width' ) ) * k;
					var bh = parseFloat( shape.getAttribute( 'height' ) ) * k;
					var fit = Math.min( bw / img.naturalWidth, bh / img.naturalHeight );
					var dw = img.naturalWidth * fit;
					var dh = img.naturalHeight * fit;
					ctx.drawImage( img, ( cw - dw ) / 2, ( ch - dh ) / 2, dw, dh );
				} else {
					return [ x, y ];
				}
				data = ctx.getImageData( 0, 0, cw, ch ).data;
			} catch ( e ) {
				return [ x, y ];
			}

			function filled( px, py ) {
				if ( px < 0 || py < 0 || px >= cw || py >= ch ) {
					return false;
				}
				return data[ ( ( py | 0 ) * cw + ( px | 0 ) ) * 4 + 3 ] > 127;
			}

			var sx = x * k;
			var sy = y * k;
			var px = -1;
			var py = -1;

			if ( filled( sx, sy ) ) {
				px = sx;
				py = sy;
			} else {
				for ( var r = 1; r < Math.max( cw, ch ) && px < 0; r++ ) {
					for ( var a = 0; a < 32; a++ ) {
						var ang = a / 32 * Math.PI * 2;
						var tx = sx + Math.cos( ang ) * r;
						var ty = sy + Math.sin( ang ) * r;
						if ( filled( tx, ty ) ) {
							px = tx;
							py = ty;
							break;
						}
					}
				}
			}

			if ( px < 0 ) {
				return [ x, y ];
			}

			// Walk on through the stroke and take its middle.
			var dx = px - sx;
			var dy = py - sy;
			var len = Math.sqrt( dx * dx + dy * dy );
			if ( len > 0.5 ) {
				dx /= len;
				dy /= len;
				var qx = px;
				var qy = py;
				while ( filled( qx + dx, qy + dy ) ) {
					qx += dx;
					qy += dy;
				}
				px = ( px + qx ) / 2;
				py = ( py + qy ) / 2;
			}

			return [ px / k, py / k ];
		}

		/* ---- Progress -------------------------------------------------- */

		function set( name, value, digits ) {
			var v = value.toFixed( digits );
			if ( last[ name ] !== v ) {
				last[ name ] = v;
				root.style.setProperty( name, v );
			}
		}

		function progress() {
			var rect = root.getBoundingClientRect();
			if ( 'simple' === mode ) {
				return T.clamp( -rect.top / ( rect.height * 0.7 ), 0, 1 );
			}
			var total = root.offsetHeight - sticky.offsetHeight;
			return total > 0 ? T.clamp( -rect.top / total, 0, 1 ) : 0;
		}

		function update() {
			if ( 'static' === mode ) {
				return;
			}
			var p = progress();
			var z = ease( T.clamp( p / 0.85, 0, 1 ) );
			var bgo = 1 - T.clamp( ( p - 0.62 ) / 0.26, 0, 1 );

			set( '--toaew-mzh-s', Math.pow( cfg.scale || 40, z ), 3 );
			set( '--toaew-mzh-bgo', bgo, 3 );
			set( '--toaew-mzh-m', 1 + ( cfg.mediaZoom || 0 ) * ( 1 - z ), 4 );
			set( '--toaew-mzh-o', T.clamp( ( p - ( cfg.at || 0.85 ) ) / 0.1, 0, 1 ), 3 );
			set( '--toaew-mzh-hint', T.clamp( 1 - p * 6, 0, 1 ), 3 );
			root.classList.toggle( 'is-revealed', bgo <= 0 );
			root.classList.toggle( 'is-overlay-on', p >= ( cfg.at || 0.85 ) + 0.05 );
		}

		function apply( force ) {
			var dev = currentDevice();
			var next = resolveMode( dev );
			if ( ! force && next === mode && dev === device ) {
				layout();
				update();
				return;
			}
			mode = next;
			device = dev;
			root.setAttribute( 'data-mode', mode );
			root.classList.add( 'is-ready' );
			if ( 'static' === mode ) {
				[ '--toaew-mzh-s', '--toaew-mzh-bgo', '--toaew-mzh-m', '--toaew-mzh-o', '--toaew-mzh-hint' ].forEach( function ( name ) {
					root.style.removeProperty( name );
				} );
				last = {};
				root.classList.add( 'is-overlay-on' );
			}
			syncMedia();
			layout();
			update();
		}

		if ( 'IntersectionObserver' in window ) {
			new window.IntersectionObserver( function ( entries ) {
				visible = entries.some( function ( entry ) {
					return entry.isIntersecting;
				} );
				syncMedia();
			} ).observe( sticky );
		}
		document.addEventListener( 'visibilitychange', syncMedia );

		apply( true );

		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( function () {
				layout();
			} );
		}
		window.addEventListener( 'load', layout );

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				apply( false );
				return;
			}
			update();
		} );
	} );
}() );
