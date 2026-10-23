/**
 * TOS Button Pro.
 *
 * Shared: .is-hover on mouse enter / keyboard focus, and briefly on tap for
 * touch screens; .is-down while pressed. Per style: text roll split,
 * scramble, typewriter, directional fill, gooey blob, pixel grid, cursor
 * position (spotlight / glass / tilt), confetti burst, hold to confirm.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	function rand( min, max ) {
		return min + Math.random() * ( max - min );
	}

	T.register( 'toaew-button-pro', '.toaew-bp', function ( btn ) {
		var cfg = {};
		try {
			cfg = JSON.parse( btn.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var style = cfg.style || 'roll';
		var label = btn.querySelector( '.toaew-bp__label' );
		var fx = btn.querySelector( '.toaew-bp__fx' );
		var text = label ? label.getAttribute( 'data-text' ) || label.textContent : '';
		var second = cfg.second || text;
		var reduced = T.reducedMotion();
		var touchTimer = null;
		var hovering = false;

		/* ---- Hover state ------------------------------------------------ */

		function enter( event ) {
			if ( hovering ) {
				return;
			}
			hovering = true;
			if ( onEnter ) {
				onEnter( event );
			}
			btn.classList.add( 'is-hover' );
		}

		function leave( event ) {
			if ( ! hovering ) {
				return;
			}
			hovering = false;
			if ( onLeave ) {
				onLeave( event );
			}
			btn.classList.remove( 'is-hover' );
		}

		var onEnter = null;
		var onLeave = null;
		var onMove = null;

		btn.addEventListener( 'pointerenter', function ( event ) {
			if ( 'mouse' === event.pointerType || 'pen' === event.pointerType ) {
				enter( event );
			}
		} );
		btn.addEventListener( 'pointerleave', function ( event ) {
			if ( 'mouse' === event.pointerType || 'pen' === event.pointerType ) {
				leave( event );
			}
		} );
		btn.addEventListener( 'pointermove', function ( event ) {
			if ( onMove && 'mouse' === event.pointerType ) {
				onMove( event );
			}
		} );
		btn.addEventListener( 'focus', function () {
			if ( btn.matches( ':focus-visible' ) ) {
				enter( null );
			}
		} );
		btn.addEventListener( 'blur', function () {
			leave( null );
		} );
		btn.addEventListener( 'pointerdown', function ( event ) {
			btn.classList.add( 'is-down' );
			if ( 'touch' === event.pointerType ) {
				window.clearTimeout( touchTimer );
				if ( onMove ) {
					onMove( event );
				}
				enter( event );
			}
		} );
		function up( event ) {
			btn.classList.remove( 'is-down' );
			if ( event && 'touch' === event.pointerType && 'hold' !== style ) {
				window.clearTimeout( touchTimer );
				touchTimer = window.setTimeout( function () {
					leave( null );
				}, 900 );
			}
		}
		btn.addEventListener( 'pointerup', up );
		btn.addEventListener( 'pointercancel', up );

		function local( event ) {
			var r = btn.getBoundingClientRect();
			return { x: event.clientX - r.left, y: event.clientY - r.top, w: r.width, h: r.height };
		}

		/* ---- 1. Text roll ----------------------------------------------- */

		if ( 'roll' === style && label ) {
			var roll = document.createElement( 'span' );
			roll.className = 'toaew-bp__roll';
			roll.setAttribute( 'aria-hidden', 'true' );
			if ( second === text ) {
				Array.prototype.forEach.call( text, function ( ch, i ) {
					var c = document.createElement( 'span' );
					var a = document.createElement( 'span' );
					var b = document.createElement( 'span' );
					c.className = 'toaew-bp__ch';
					c.style.setProperty( '--i', String( i ) );
					a.textContent = ch;
					b.textContent = ch;
					c.appendChild( a );
					c.appendChild( b );
					roll.appendChild( c );
				} );
			} else {
				var c2 = document.createElement( 'span' );
				var a2 = document.createElement( 'span' );
				var b2 = document.createElement( 'span' );
				c2.className = 'toaew-bp__ch';
				a2.textContent = text;
				b2.textContent = second;
				c2.appendChild( a2 );
				c2.appendChild( b2 );
				roll.appendChild( c2 );
			}
			var sr = document.createElement( 'span' );
			sr.className = 'toaew-bp__sr';
			sr.textContent = text;
			label.textContent = '';
			label.appendChild( sr );
			label.appendChild( roll );
		}

		/* ---- 2. Scramble ------------------------------------------------ */

		if ( 'scramble' === style && label ) {
			var chars = cfg.chars || '!<>-_\\/[]{}=+*^?#';
			var scrambleRaf = 0;
			label.style.minWidth = label.getBoundingClientRect().width + 'px';

			var scramble = function () {
				if ( reduced ) {
					return;
				}
				window.cancelAnimationFrame( scrambleRaf );
				var start = window.performance.now();
				var dur = 520;
				var step = function ( now ) {
					var p = Math.min( 1, ( now - start ) / dur );
					var out = '';
					for ( var i = 0; i < text.length; i++ ) {
						var settle = ( i + 1 ) / text.length;
						out += ( ' ' === text[ i ] || p >= settle ) ? text[ i ] : chars.charAt( Math.floor( Math.random() * chars.length ) );
					}
					label.textContent = out;
					if ( p < 1 ) {
						scrambleRaf = window.requestAnimationFrame( step );
					} else {
						label.textContent = text;
					}
				};
				scrambleRaf = window.requestAnimationFrame( step );
			};
			label.setAttribute( 'aria-label', text );
			onEnter = scramble;
		}

		/* ---- 3. Typewriter ---------------------------------------------- */

		if ( 'typewriter' === style && label ) {
			var typeTimer = null;
			var typeTo = function ( target ) {
				window.clearTimeout( typeTimer );
				if ( reduced ) {
					label.textContent = target;
					return;
				}
				btn.classList.add( 'is-typing' );
				var current = label.textContent;
				var erase = function () {
					if ( current.length && target.indexOf( current ) !== 0 ) {
						current = current.slice( 0, -1 );
						label.textContent = current;
						typeTimer = window.setTimeout( erase, 22 );
					} else {
						type();
					}
				};
				var type = function () {
					if ( current.length < target.length ) {
						current = target.slice( 0, current.length + 1 );
						label.textContent = current;
						typeTimer = window.setTimeout( type, 38 );
					} else {
						btn.classList.remove( 'is-typing' );
					}
				};
				erase();
			};
			label.style.minWidth = Math.ceil( label.getBoundingClientRect().width ) + 'px';
			btn.setAttribute( 'aria-label', btn.getAttribute( 'aria-label' ) || text );
			onEnter = function () {
				typeTo( second );
			};
			onLeave = function () {
				typeTo( text );
			};
		}

		/* ---- 5. Directional fill ---------------------------------------- */

		if ( 'directional' === style ) {
			var side = function ( event ) {
				if ( ! event || undefined === event.clientX ) {
					return 'left';
				}
				var p = local( event );
				var d = { left: p.x, right: p.w - p.x, top: p.y, bottom: p.h - p.y };
				return Object.keys( d ).reduce( function ( a, b ) {
					return d[ a ] <= d[ b ] ? a : b;
				} );
			};
			onEnter = function ( event ) {
				btn.classList.add( 'no-anim' );
				btn.setAttribute( 'data-dir', side( event ) );
				void btn.offsetWidth;
				btn.classList.remove( 'no-anim' );
			};
			onLeave = function ( event ) {
				btn.setAttribute( 'data-dir', side( event ) );
			};
		}

		/* ---- 7. Gooey blob ---------------------------------------------- */

		if ( 'gooey' === style ) {
			var setGoo = function ( event ) {
				var p = local( event );
				btn.style.setProperty( '--toaew-bp-gx', p.x + 'px' );
				btn.style.setProperty( '--toaew-bp-gy', p.y + 'px' );
			};
			onMove = setGoo;
			onEnter = function ( event ) {
				if ( event && undefined !== event.clientX ) {
					setGoo( event );
				} else {
					btn.style.setProperty( '--toaew-bp-gx', '50%' );
					btn.style.setProperty( '--toaew-bp-gy', '50%' );
				}
			};
		}

		/* ---- 9. Pixel dissolve ------------------------------------------ */

		if ( 'pixel' === style && fx ) {
			var buildPixels = function () {
				var r = btn.getBoundingClientRect();
				var cell = Math.max( 8, r.height / 4 );
				var cols = Math.max( 4, Math.round( r.width / cell ) );
				var rows = Math.max( 2, Math.round( r.height / cell ) );
				fx.style.setProperty( '--cols', String( cols ) );
				fx.innerHTML = '';
				for ( var i = 0; i < cols * rows; i++ ) {
					var px = document.createElement( 'i' );
					px.style.setProperty( '--d', String( Math.round( Math.random() * 260 ) ) );
					fx.appendChild( px );
				}
			};
			buildPixels();
			window.addEventListener( 'load', buildPixels );
		}

		/* ---- 10. Morph: measure the label ------------------------------- */

		if ( 'morph' === style && label ) {
			var measure = function () {
				var clone = label.cloneNode( true );
				clone.style.cssText = 'position:absolute;visibility:hidden;max-width:none;opacity:0;white-space:nowrap';
				btn.appendChild( clone );
				btn.style.setProperty( '--toaew-bp-lw', Math.ceil( clone.getBoundingClientRect().width + 2 ) + 'px' );
				clone.remove();
			};
			measure();
			if ( document.fonts && document.fonts.ready ) {
				document.fonts.ready.then( measure );
			}
		}

		/* ---- 12/15/17. Cursor position ---------------------------------- */

		if ( 'spotlight' === style || 'glass' === style || 'tilt' === style ) {
			var max = parseFloat( cfg.tilt ) || 14;
			var pos = function ( event ) {
				var p = local( event );
				btn.style.setProperty( '--toaew-bp-x', p.x.toFixed( 1 ) + 'px' );
				btn.style.setProperty( '--toaew-bp-y', p.y.toFixed( 1 ) + 'px' );
				if ( ( 'tilt' === style || 'glass' === style ) && ! reduced ) {
					var k = 'glass' === style ? 0.4 : 1;
					btn.style.setProperty( '--toaew-bp-rx', ( ( 0.5 - p.y / p.h ) * max * k ).toFixed( 2 ) + 'deg' );
					btn.style.setProperty( '--toaew-bp-ry', ( ( p.x / p.w - 0.5 ) * max * k ).toFixed( 2 ) + 'deg' );
				}
			};
			onMove = pos;
			onEnter = function ( event ) {
				btn.classList.remove( 'is-settling' );
				if ( event && undefined !== event.clientX ) {
					pos( event );
				}
			};
			onLeave = function () {
				btn.classList.add( 'is-settling' );
				btn.style.setProperty( '--toaew-bp-rx', '0deg' );
				btn.style.setProperty( '--toaew-bp-ry', '0deg' );
				btn.style.setProperty( '--toaew-bp-x', '50%' );
				btn.style.setProperty( '--toaew-bp-y', '50%' );
			};
		}

		/* ---- 18. Confetti ----------------------------------------------- */

		if ( 'confetti' === style ) {
			var burst = function ( x, y ) {
				if ( reduced || ! document.body.animate ) {
					return;
				}
				var cs = window.getComputedStyle( btn );
				var colors = [ '--toaew-bp-accent', '--toaew-bp-accent2', '--toaew-bp-accent3', '--toaew-bp-bg-h' ].map( function ( v ) {
					return cs.getPropertyValue( v ).trim() || '#2A6CF0';
				} );
				var layer = document.createElement( 'div' );
				layer.className = 'toaew-bp-confetti';
				document.body.appendChild( layer );
				var n = cfg.count || 28;
				var shape = cfg.shape || 'mixed';
				var done = 0;
				for ( var i = 0; i < n; i++ ) {
					var p = document.createElement( 'i' );
					var kind = 'mixed' === shape ? [ 'paper', 'circle', 'paper', 'star' ][ i % 4 ] : { circles: 'circle', stars: 'star', sparks: 'spark' }[ shape ];
					if ( 'paper' !== kind ) {
						p.className = 'is-' + kind;
					}
					p.style.background = colors[ i % colors.length ];
					layer.appendChild( p );
					var angle = rand( -Math.PI * 0.95, -Math.PI * 0.05 );
					var dist = rand( 60, 170 );
					var dx = Math.cos( angle ) * dist;
					var dy = Math.sin( angle ) * dist;
					var spin = rand( -540, 540 );
					var anim = p.animate(
						[
							{ transform: 'translate(' + x + 'px,' + y + 'px) rotate(0deg) scale(1)', opacity: 1 },
							{ transform: 'translate(' + ( x + dx ) + 'px,' + ( y + dy ) + 'px) rotate(' + ( spin / 2 ) + 'deg) scale(1)', opacity: 1, offset: 0.45 },
							{ transform: 'translate(' + ( x + dx * 1.25 ) + 'px,' + ( y + dy + rand( 120, 220 ) ) + 'px) rotate(' + spin + 'deg) scale(0.6)', opacity: 0 },
						],
						{ duration: rand( 900, 1500 ), easing: 'cubic-bezier(0.2, 0.7, 0.3, 1)', fill: 'forwards' }
					);
					anim.onfinish = function () {
						done++;
						if ( done >= n ) {
							layer.remove();
						}
					};
				}
			};

			btn.addEventListener( 'click', function ( event ) {
				var r = btn.getBoundingClientRect();
				var x = event.clientX || r.left + r.width / 2;
				var y = event.clientY || r.top + r.height / 2;
				burst( x, y );

				var href = btn.getAttribute( 'href' );
				var target = btn.getAttribute( 'target' );
				var modified = event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || 0 !== event.button;
				if ( 'A' === btn.tagName && href && '#' !== href.charAt( 0 ) && ! modified && ( ! target || '_self' === target ) && cfg.delay > 0 && ! reduced ) {
					event.preventDefault();
					window.setTimeout( function () {
						window.location.href = btn.href;
					}, cfg.delay );
				}
			} );
		}

		/* ---- 19. Hold to confirm ---------------------------------------- */

		if ( 'hold' === style ) {
			var holdMs = cfg.hold || 1200;
			var holdTimer = null;
			var confirmed = false;
			btn.style.setProperty( '--toaew-bp-hold', holdMs + 'ms' );

			var finish = function () {
				confirmed = true;
				btn.classList.remove( 'is-holding' );
				btn.classList.add( 'is-done' );
				if ( label && second ) {
					label.textContent = second;
				}
				if ( 'A' === btn.tagName && btn.getAttribute( 'href' ) ) {
					var target = btn.getAttribute( 'target' );
					if ( target && '_self' !== target ) {
						window.open( btn.href, target );
					} else {
						window.location.href = btn.href;
					}
				} else {
					btn.dispatchEvent( new window.CustomEvent( 'toaew:confirm', { bubbles: true } ) );
				}
			};

			var startHold = function () {
				if ( confirmed ) {
					return;
				}
				btn.classList.remove( 'is-releasing' );
				btn.classList.add( 'is-holding' );
				holdTimer = window.setTimeout( finish, holdMs );
			};

			var stopHold = function () {
				window.clearTimeout( holdTimer );
				if ( ! confirmed && btn.classList.contains( 'is-holding' ) ) {
					btn.classList.remove( 'is-holding' );
					btn.classList.add( 'is-releasing' );
				}
			};

			btn.addEventListener( 'pointerdown', function ( event ) {
				if ( 'mouse' === event.pointerType && 0 !== event.button ) {
					return;
				}
				startHold();
			} );
			btn.addEventListener( 'pointerup', stopHold );
			btn.addEventListener( 'pointerleave', stopHold );
			btn.addEventListener( 'pointercancel', stopHold );
			btn.addEventListener( 'contextmenu', function ( event ) {
				event.preventDefault();
			} );
			btn.addEventListener( 'keydown', function ( event ) {
				if ( ( ' ' === event.key || 'Enter' === event.key ) && ! event.repeat ) {
					event.preventDefault();
					startHold();
				}
			} );
			btn.addEventListener( 'keyup', function ( event ) {
				if ( ' ' === event.key || 'Enter' === event.key ) {
					stopHold();
				}
			} );
			// A plain click never activates: the hold does.
			btn.addEventListener( 'click', function ( event ) {
				event.preventDefault();
			} );
		}
	} );
}() );
