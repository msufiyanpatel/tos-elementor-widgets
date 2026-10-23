/**
 * TOS Cursor + Magnetic.
 *
 * Runs only with a fine pointer that can hover (mouse / trackpad). A touch
 * on a hybrid device hides the cursor until the mouse moves again. The
 * animation loop runs only while something is still moving.
 */
( function () {
	'use strict';

	var configEl = document.getElementById( 'toaew-cursor-config' );
	var cfg = {};

	try {
		cfg = JSON.parse( configEl ? configEl.textContent : '{}' ) || {};
	} catch ( e ) {
		cfg = {};
	}

	var mq = window.matchMedia ? window.matchMedia( '(pointer: fine) and (hover: hover)' ) : null;
	var reduced = !! ( window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches );

	if ( ! mq || ! mq.matches || ( reduced && 'system' === ( cfg.reduced || 'system' ) ) ) {
		return;
	}

	var smooth = reduced ? 0 : Math.min( 0.95, Math.max( 0, parseFloat( cfg.smooth ) || 0 ) );
	var magneticOn = false !== cfg.magnetic && ! reduced;
	var hoverSelector = cfg.hover || 'a, button, [role="button"]';
	var fieldSelector = 'input:not([type="submit"]):not([type="button"]):not([type="checkbox"]):not([type="radio"]):not([type="range"]), textarea, select, [contenteditable="true"], iframe';
	var html = document.documentElement;

	/* ---- DOM ------------------------------------------------------------ */

	var root = document.createElement( 'div' );
	root.className = 'toaew-cursor toaew-cursor--' + ( cfg.preset || 'dot-ring' );
	root.setAttribute( 'aria-hidden', 'true' );
	root.style.setProperty( '--toaew-cursor-scale', String( parseFloat( cfg.hoverScale ) || 1.8 ) );
	root.innerHTML = '<div class="toaew-cursor__ring"><span class="toaew-cursor__media"></span><span class="toaew-cursor__label"></span></div><div class="toaew-cursor__dot"></div>';

	var ring = root.firstChild;
	var media = ring.firstChild;
	var label = ring.lastChild;
	var dot = root.lastChild;

	function mount() {
		document.body.appendChild( root );
	}

	if ( document.body ) {
		mount();
	} else {
		document.addEventListener( 'DOMContentLoaded', mount );
	}

	/* ---- State ---------------------------------------------------------- */

	var mouse = { x: -100, y: -100 };
	var pos = { x: -100, y: -100 };
	var vel = 0;
	var angle = 0;
	var running = false;
	var active = false;
	var current = null;
	var magnets = [];

	function setActive( on ) {
		active = on;
		root.classList.toggle( 'is-visible', on );
		html.classList.toggle( 'toaew-cursor-hide-native', on && false !== cfg.hideNative );
	}

	function applyState( el, isField ) {
		var state = '';
		var target = el && el.closest ? el.closest( '[data-toaew-cursor]' ) : null;

		root.classList.remove( 'is-hover', 'is-label', 'is-image', 'is-hidden', 'is-native' );
		root.style.removeProperty( '--toaew-cursor-state-size' );
		root.style.removeProperty( '--toaew-cursor-label-color' );
		root.style.removeProperty( '--toaew-cursor-label-bg' );

		if ( isField ) {
			root.classList.add( 'is-native' );
			return;
		}

		if ( target ) {
			state = target.getAttribute( 'data-toaew-cursor' );
		} else if ( el && el.closest && el.closest( hoverSelector ) ) {
			state = 'hover';
		}

		if ( 'hide' === state ) {
			root.classList.add( 'is-hidden' );
		} else if ( 'hover' === state ) {
			root.classList.add( 'is-hover' );
		} else if ( 'label' === state || 'image' === state ) {
			root.classList.add( 'is-' + state );
			var size = parseInt( target.getAttribute( 'data-toaew-cursor-size' ), 10 );
			if ( size ) {
				root.style.setProperty( '--toaew-cursor-state-size', size + 'px' );
			}
			if ( 'label' === state ) {
				label.textContent = target.getAttribute( 'data-toaew-cursor-label' ) || '';
				if ( target.getAttribute( 'data-toaew-cursor-color' ) ) {
					root.style.setProperty( '--toaew-cursor-label-color', target.getAttribute( 'data-toaew-cursor-color' ) );
				}
				if ( target.getAttribute( 'data-toaew-cursor-bg' ) ) {
					root.style.setProperty( '--toaew-cursor-label-bg', target.getAttribute( 'data-toaew-cursor-bg' ) );
				}
			} else {
				var url = target.getAttribute( 'data-toaew-cursor-image' ) || '';
				media.style.backgroundImage = url ? 'url("' + url.replace( /["\\\n\r]/g, '' ) + '")' : '';
			}
		}
	}

	/* ---- Magnetic ------------------------------------------------------- */

	function collectMagnets() {
		if ( ! magneticOn ) {
			return;
		}
		magnets = Array.prototype.map.call( document.querySelectorAll( '[data-toaew-magnetic]' ), function ( el ) {
			var target = el.querySelector( ':scope > .elementor-widget-container' ) || el.querySelector( ':scope > .e-con-inner' ) || el;
			var inner = el.hasAttribute( 'data-toaew-magnetic-inner' ) && target.firstElementChild ? target.firstElementChild : null;
			target.classList.add( 'toaew-magnetic-target' );
			return {
				el: el,
				target: target,
				inner: inner,
				strength: parseFloat( el.getAttribute( 'data-toaew-magnetic' ) ) || 0.35,
				radius: parseFloat( el.getAttribute( 'data-toaew-magnetic-radius' ) ) || 0,
				max: parseFloat( el.getAttribute( 'data-toaew-magnetic-max' ) ) || 18,
				x: 0,
				y: 0,
				tx: 0,
				ty: 0,
			};
		} );
	}

	function updateMagnetTargets() {
		magnets.forEach( function ( m ) {
			var r = m.el.getBoundingClientRect();
			var cx = r.left + r.width / 2;
			var cy = r.top + r.height / 2;
			var dx = mouse.x - cx;
			var dy = mouse.y - cy;
			var inside = Math.abs( dx ) < r.width / 2 + m.radius && Math.abs( dy ) < r.height / 2 + m.radius;

			if ( inside && active ) {
				m.tx = Math.max( -m.max, Math.min( m.max, dx * m.strength ) );
				m.ty = Math.max( -m.max, Math.min( m.max, dy * m.strength ) );
			} else {
				m.tx = 0;
				m.ty = 0;
			}
		} );
	}

	/* ---- Loop ----------------------------------------------------------- */

	function frame() {
		var follow = 1 - smooth;
		var dx = mouse.x - pos.x;
		var dy = mouse.y - pos.y;
		var moving = false;

		pos.x += dx * follow;
		pos.y += dy * follow;

		var speed = Math.min( 1, Math.sqrt( dx * dx + dy * dy ) / 120 );
		vel += ( speed - vel ) * 0.2;
		if ( speed > 0.01 ) {
			angle = Math.atan2( dy, dx );
		}

		dot.style.transform = 'translate3d(' + mouse.x + 'px,' + mouse.y + 'px,0)';

		var ringTransform = 'translate3d(' + pos.x + 'px,' + pos.y + 'px,0)';
		if ( 'blob' === cfg.preset && ! reduced ) {
			ringTransform += ' rotate(' + angle + 'rad) scale(' + ( 1 + vel * 0.6 ) + ',' + ( 1 - vel * 0.3 ) + ')';
		}
		ring.style.transform = ringTransform;

		if ( Math.abs( dx ) > 0.1 || Math.abs( dy ) > 0.1 || vel > 0.01 ) {
			moving = true;
		}

		magnets.forEach( function ( m ) {
			m.x += ( m.tx - m.x ) * 0.18;
			m.y += ( m.ty - m.y ) * 0.18;
			if ( Math.abs( m.tx - m.x ) > 0.05 || Math.abs( m.ty - m.y ) > 0.05 ) {
				moving = true;
			}
			var still = Math.abs( m.x ) < 0.05 && Math.abs( m.y ) < 0.05 && 0 === m.tx && 0 === m.ty;
			m.target.style.transform = still ? '' : 'translate3d(' + m.x.toFixed( 2 ) + 'px,' + m.y.toFixed( 2 ) + 'px,0)';
			if ( m.inner ) {
				m.inner.style.transform = still ? '' : 'translate3d(' + ( m.x * 0.5 ).toFixed( 2 ) + 'px,' + ( m.y * 0.5 ).toFixed( 2 ) + 'px,0)';
			}
		} );

		if ( moving ) {
			window.requestAnimationFrame( frame );
		} else {
			running = false;
		}
	}

	function kick() {
		if ( ! running ) {
			running = true;
			window.requestAnimationFrame( frame );
		}
	}

	/* ---- Events --------------------------------------------------------- */

	document.addEventListener( 'pointermove', function ( event ) {
		if ( 'mouse' !== event.pointerType && 'pen' !== event.pointerType ) {
			return;
		}
		if ( ! active ) {
			setActive( true );
			pos.x = event.clientX;
			pos.y = event.clientY;
		}
		mouse.x = event.clientX;
		mouse.y = event.clientY;
		root.classList.remove( 'is-out' );
		updateMagnetTargets();
		kick();
	}, { passive: true } );

	document.addEventListener( 'pointerover', function ( event ) {
		if ( 'mouse' !== event.pointerType && 'pen' !== event.pointerType ) {
			return;
		}
		var el = event.target;
		if ( el === current ) {
			return;
		}
		current = el;
		applyState( el, !! ( el.closest && el.closest( fieldSelector ) ) );
	}, { passive: true } );

	// Touch on a hybrid laptop: hand back to the system until the mouse returns.
	document.addEventListener( 'pointerdown', function ( event ) {
		if ( 'touch' === event.pointerType ) {
			setActive( false );
			return;
		}
		if ( cfg.click ) {
			root.classList.add( 'is-down' );
		}
	}, { passive: true } );

	document.addEventListener( 'pointerup', function () {
		root.classList.remove( 'is-down' );
	}, { passive: true } );

	document.documentElement.addEventListener( 'mouseleave', function () {
		root.classList.add( 'is-out' );
		updateMagnetTargets();
		kick();
	} );

	window.addEventListener( 'blur', function () {
		root.classList.add( 'is-out' );
	} );

	window.addEventListener( 'scroll', function () {
		if ( magnets.length ) {
			updateMagnetTargets();
			kick();
		}
	}, { passive: true } );

	if ( mq.addEventListener ) {
		mq.addEventListener( 'change', function () {
			if ( ! mq.matches ) {
				setActive( false );
			}
		} );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', collectMagnets );
	} else {
		collectMagnets();
	}

	// Elements rendered later (popups, AJAX) — refresh the magnet list.
	window.addEventListener( 'load', collectMagnets );
	if ( window.jQuery ) {
		window.jQuery( document ).on( 'elementor/popup/show', collectMagnets );
	}
}() );
