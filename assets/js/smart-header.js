/**
 * TOS Smart Header.
 *
 * Sticky modes (always / hide on scroll down & show on scroll up / slide in
 * after scrolling) with a spacer so nothing jumps, transparent-at-top,
 * scrolled state, automatic light/dark text from the background behind the
 * header, dropdowns (hover or click, keyboard, edge flip), off-canvas
 * drawer (focus trap, Esc, scroll lock, accordion), search and top bar.
 */
( function () {
	'use strict';

	var T = window.TOAEW;
	var FOCUSABLE = 'a[href]:not([tabindex="-1"]), button:not([disabled]):not([tabindex="-1"]), input:not([disabled]):not([tabindex="-1"]), select, textarea, [tabindex]:not([tabindex="-1"])';

	function luminance( rgb ) {
		var m = /rgba?\(([\d.]+)[,\s]+([\d.]+)[,\s]+([\d.]+)(?:[,\s/]+([\d.]+))?/.exec( rgb || '' );
		if ( ! m ) {
			return null;
		}
		var a = undefined === m[ 4 ] ? 1 : parseFloat( m[ 4 ] );
		if ( a < 0.5 ) {
			return null;
		}
		var c = [ m[ 1 ], m[ 2 ], m[ 3 ] ].map( function ( v ) {
			v = v / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * c[ 0 ] + 0.7152 * c[ 1 ] + 0.0722 * c[ 2 ];
	}

	var colorCtx = null;

	// Any CSS colour → "rgb(a)" string (hex, named, var-resolved…).
	function normalize( value ) {
		value = ( value || '' ).trim();
		if ( ! value ) {
			return '';
		}
		if ( ! colorCtx ) {
			colorCtx = document.createElement( 'canvas' ).getContext( '2d' );
		}
		colorCtx.fillStyle = 'rgba(0,0,0,0)';
		colorCtx.fillStyle = value;
		var out = colorCtx.fillStyle;
		if ( '#' === out.charAt( 0 ) ) {
			return 'rgb(' + parseInt( out.substr( 1, 2 ), 16 ) + ',' + parseInt( out.substr( 3, 2 ), 16 ) + ',' + parseInt( out.substr( 5, 2 ), 16 ) + ')';
		}
		return out;
	}

	T.register( 'toaew-smart-header', '.toaew-sh', function ( root ) {
		var cfg = {};
		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var wrap = root.querySelector( '.toaew-sh__wrap' );
		var bar = root.querySelector( '.toaew-sh__bar' );
		var burger = root.querySelector( '.toaew-sh__burger' );
		var drawer = root.querySelector( '.toaew-sh__drawer' );
		var overlay = root.querySelector( '.toaew-sh__overlay' );
		var searchBtn = root.querySelector( '.toaew-sh__search-open' );
		var search = root.querySelector( '.toaew-sh__search' );
		var topbar = root.querySelector( '.toaew-sh__topbar' );
		var html = document.documentElement;
		var editor = T.isEditMode();
		var lastY = window.pageYOffset || 0;
		var device = '';
		var stickyOn = false;
		var trAllowed = false;
		var drawerOpen = false;
		var searchOpen = false;
		var lastFocus = null;
		var contrastTimer = 0;
		var slidIn = false;

		if ( ! wrap || ! bar ) {
			return;
		}

		if ( editor ) {
			root.classList.add( 'is-editor' );
			if ( cfg.editor ) {
				root.classList.add( 'is-editor-sticky' );
			}
		}

		/* ---- Top bar (remembered close) -------------------------------- */

		if ( topbar ) {
			try {
				if ( window.localStorage.getItem( cfg.topbarKey ) ) {
					root.classList.add( 'is-topbar-closed' );
				}
			} catch ( e ) {}
			var tbClose = topbar.querySelector( '.toaew-sh__topbar-close' );
			if ( tbClose ) {
				tbClose.addEventListener( 'click', function () {
					root.classList.add( 'is-topbar-closed' );
					try {
						window.localStorage.setItem( cfg.topbarKey, '1' );
					} catch ( e ) {}
					window.setTimeout( measure, 320 );
				} );
			}
		}

		/* ---- Device + sticky ------------------------------------------- */

		function currentDevice() {
			var w = window.innerWidth;
			if ( w <= T.breakpoint( 'mobile' ) ) {
				return 'mobile';
			}
			return w <= T.breakpoint( 'tablet' ) ? 'tablet' : 'desktop';
		}

		function adminOffset() {
			var bar = document.getElementById( 'wpadminbar' );
			if ( ! bar || 'fixed' !== window.getComputedStyle( bar ).position ) {
				return 0;
			}
			return bar.offsetHeight;
		}

		function measure() {
			if ( root.classList.contains( 'is-scrolled' ) && root.classList.contains( 'is-fixed' ) ) {
				return;
			}
			root.style.setProperty( '--sh-spacer', wrap.offsetHeight + 'px' );
		}

		function applyDevice() {
			device = currentDevice();
			stickyOn = 'none' !== cfg.sticky && ( 'desktop' === device || ( 'tablet' === device && cfg.stickyT ) || ( 'mobile' === device && cfg.stickyM ) );
			if ( editor && ! cfg.editor ) {
				stickyOn = false;
			}
			trAllowed = !! cfg.transparent && ( 'mobile' !== device || cfg.trMobile );
			root.classList.toggle( 'has-transparent', trAllowed );
			root.style.setProperty( '--sh-top', adminOffset() + 'px' );
			if ( ! stickyOn ) {
				root.classList.remove( 'is-fixed', 'is-hidden', 'is-slide-in' );
			}
			measure();
			update( true );
		}

		/* ---- Scroll ----------------------------------------------------- */

		function update( force ) {
			var y = Math.max( 0, window.pageYOffset || 0 );
			var delta = y - lastY;
			var scrolled = y > ( cfg.offset || 0 );
			var h = wrap.offsetHeight;

			root.classList.toggle( 'is-scrolled', scrolled );
			root.classList.toggle( 'is-transparent', trAllowed && ! scrolled );

			if ( stickyOn ) {
				if ( 'always' === cfg.sticky || 'up' === cfg.sticky ) {
					root.classList.add( 'is-fixed' );
				} else if ( 'after' === cfg.sticky ) {
					var stuck = y > Math.max( cfg.offset || 0, h );
					if ( stuck && ! root.classList.contains( 'is-fixed' ) ) {
						root.classList.add( 'is-fixed' );
						if ( ! slidIn ) {
							root.classList.add( 'is-slide-in' );
							slidIn = true;
						}
					} else if ( ! stuck && root.classList.contains( 'is-fixed' ) ) {
						root.classList.remove( 'is-fixed', 'is-slide-in' );
						slidIn = false;
					}
				}

				if ( 'up' === cfg.sticky && ! drawerOpen && ! searchOpen && ! root.contains( document.activeElement ) ) {
					if ( y <= h ) {
						root.classList.remove( 'is-hidden' );
					} else if ( delta > 6 ) {
						root.classList.add( 'is-hidden' );
						closeDropdowns();
					} else if ( delta < -6 ) {
						root.classList.remove( 'is-hidden' );
					}
				}
			}

			if ( Math.abs( delta ) > 6 || force ) {
				lastY = y;
			}

			if ( cfg.contrast ) {
				scheduleContrast();
			}
		}

		/* ---- Automatic contrast ---------------------------------------- */

		function scheduleContrast() {
			if ( contrastTimer ) {
				return;
			}
			contrastTimer = window.setTimeout( function () {
				contrastTimer = 0;
				detectContrast();
			}, 120 );
		}

		function detectContrast() {
			// The target colour of the current state (not a mid-transition value).
			var own = luminance( normalize( window.getComputedStyle( root ).getPropertyValue( '--_bg' ) ) );
			var lum = own;

			if ( null === lum ) {
				var rect = bar.getBoundingClientRect();
				var y = Math.min( window.innerHeight - 1, Math.max( 0, rect.top + rect.height / 2 ) );
				var votes = [];
				[ 0.2, 0.5, 0.8 ].forEach( function ( fx ) {
					var stack = document.elementsFromPoint ? document.elementsFromPoint( rect.left + rect.width * fx, y ) : [];
					for ( var i = 0; i < stack.length; i++ ) {
						var el = stack[ i ];
						if ( root.contains( el ) ) {
							continue;
						}
						var forced = el.closest ? el.closest( '.toaew-sh-dark, .toaew-sh-light' ) : null;
						if ( forced ) {
							votes.push( forced.classList.contains( 'toaew-sh-dark' ) ? 0 : 1 );
							break;
						}
						var cs = window.getComputedStyle( el );
						var l = luminance( cs.backgroundColor );
						if ( null !== l ) {
							votes.push( l );
							break;
						}
						if ( cs.backgroundImage && 'none' !== cs.backgroundImage ) {
							// Gradient: average of its colour stops; photo: assume dark.
							var stops = cs.backgroundImage.match( /rgba?\([^)]+\)/g );
							if ( stops && -1 !== cs.backgroundImage.indexOf( 'gradient' ) ) {
								var ls = stops.map( luminance ).filter( function ( v ) {
									return null !== v;
								} );
								if ( ls.length ) {
									votes.push( ls.reduce( function ( a, b ) {
										return a + b;
									}, 0 ) / ls.length );
									break;
								}
							} else if ( -1 !== cs.backgroundImage.indexOf( 'url(' ) ) {
								votes.push( 0.1 );
								break;
							}
						}
						if ( 'IMG' === el.tagName || 'VIDEO' === el.tagName ) {
							votes.push( 0.15 );
							break;
						}
					}
				} );
				if ( votes.length ) {
					lum = votes.reduce( function ( a, b ) {
						return a + b;
					}, 0 ) / votes.length;
				}
			}

			if ( null === lum ) {
				lum = 1;
			}
			root.classList.toggle( 'is-on-dark', lum < 0.4 );
			root.classList.toggle( 'is-on-light', lum >= 0.4 );
		}

		/* ---- Dropdowns -------------------------------------------------- */

		var items = Array.prototype.slice.call( root.querySelectorAll( '.toaew-sh__nav .toaew-sh__item.has-sub' ) );

		function flip( li ) {
			var panel = li.querySelector( ':scope > .toaew-sh__subwrap' );
			if ( ! panel ) {
				return;
			}
			li.classList.remove( 'is-flip' );
			var r = panel.getBoundingClientRect();
			if ( r.right > window.innerWidth - 8 ) {
				li.classList.add( 'is-flip' );
			}
		}

		function setOpen( li, open ) {
			li.classList.toggle( 'is-open', open );
			var t = li.querySelector( ':scope > .toaew-sh__toggle' );
			if ( t ) {
				t.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}
			if ( open ) {
				flip( li );
			} else {
				Array.prototype.forEach.call( li.querySelectorAll( '.toaew-sh__item.is-open' ), function ( child ) {
					setOpen( child, false );
				} );
			}
		}

		function closeDropdowns( except ) {
			items.forEach( function ( li ) {
				if ( li !== except && ! ( except && li.contains( except ) ) && li.classList.contains( 'is-open' ) ) {
					setOpen( li, false );
				}
			} );
		}

		items.forEach( function ( li ) {
			var toggle = li.querySelector( ':scope > .toaew-sh__toggle' );
			var link = li.querySelector( ':scope > .toaew-sh__link' );

			if ( toggle ) {
				toggle.addEventListener( 'click', function ( event ) {
					event.preventDefault();
					var open = ! li.classList.contains( 'is-open' );
					closeDropdowns( li );
					setOpen( li, open );
				} );
			}

			if ( link ) {
				link.addEventListener( 'click', function ( event ) {
					var href = link.getAttribute( 'href' ) || '';
					if ( '#' === href || '' === href || 'click' === cfg.trigger && ! li.classList.contains( 'is-open' ) && window.matchMedia( '(hover: none)' ).matches ) {
						event.preventDefault();
						var open = ! li.classList.contains( 'is-open' );
						closeDropdowns( li );
						setOpen( li, open );
					}
				} );
				link.addEventListener( 'keydown', function ( event ) {
					if ( 'ArrowDown' === event.key ) {
						event.preventDefault();
						closeDropdowns( li );
						setOpen( li, true );
						var first = li.querySelector( '.toaew-sh__subwrap a, .toaew-sh__mega a' );
						if ( first ) {
							first.focus();
						}
					}
				} );
			}

			if ( 'hover' === cfg.trigger ) {
				li.addEventListener( 'mouseenter', function () {
					flip( li );
					if ( toggle ) {
						toggle.setAttribute( 'aria-expanded', 'true' );
					}
				} );
				li.addEventListener( 'mouseleave', function () {
					if ( toggle && ! li.classList.contains( 'is-open' ) ) {
						toggle.setAttribute( 'aria-expanded', 'false' );
					}
				} );
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! root.contains( event.target ) ) {
				closeDropdowns();
			}
			if ( searchOpen && search && search.classList.contains( 'toaew-sh__search--dropdown' ) && ! search.contains( event.target ) && event.target !== searchBtn && ! ( searchBtn && searchBtn.contains( event.target ) ) ) {
				closeSearch( false );
			}
		} );

		root.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' !== event.key ) {
				return;
			}
			if ( drawerOpen ) {
				closeDrawer();
				return;
			}
			if ( searchOpen ) {
				closeSearch( true );
				return;
			}
			var open = event.target.closest ? event.target.closest( '.toaew-sh__item.is-open' ) : null;
			if ( open ) {
				setOpen( open, false );
				var link = open.querySelector( ':scope > .toaew-sh__link' );
				if ( link ) {
					link.focus();
				}
			}
		} );

		/* ---- Drawer ----------------------------------------------------- */

		function lock( on ) {
			html.classList.toggle( 'toaew-sh-lock', on );
		}

		function openDrawer() {
			if ( ! drawer || drawerOpen ) {
				return;
			}
			drawerOpen = true;
			lastFocus = document.activeElement;
			root.classList.remove( 'is-hidden' );
			root.style.setProperty( '--sh-drawer-top', Math.round( bar.getBoundingClientRect().bottom ) + 'px' );
			drawer.hidden = false;
			void drawer.offsetWidth;
			root.classList.add( 'is-drawer-open' );
			burger.setAttribute( 'aria-expanded', 'true' );
			lock( true );
			window.setTimeout( function () {
				var first = drawer.querySelector( FOCUSABLE );
				if ( first ) {
					first.focus( { preventScroll: true } );
				}
			}, 60 );
		}

		function closeDrawer( keepFocus ) {
			if ( ! drawer || ! drawerOpen ) {
				return;
			}
			drawerOpen = false;
			root.classList.remove( 'is-drawer-open' );
			burger.setAttribute( 'aria-expanded', 'false' );
			lock( false );
			window.setTimeout( function () {
				if ( ! drawerOpen ) {
					drawer.hidden = true;
				}
			}, 460 );
			if ( ! keepFocus && burger ) {
				burger.focus( { preventScroll: true } );
			}
		}

		if ( burger && drawer ) {
			burger.addEventListener( 'click', function () {
				if ( drawerOpen ) {
					closeDrawer();
				} else {
					openDrawer();
				}
			} );
			var closeBtn = drawer.querySelector( '.toaew-sh__close' );
			if ( closeBtn ) {
				closeBtn.addEventListener( 'click', function () {
					closeDrawer();
				} );
			}
			if ( overlay ) {
				overlay.addEventListener( 'click', function () {
					closeDrawer();
				} );
			}

			// Focus trap.
			drawer.addEventListener( 'keydown', function ( event ) {
				if ( 'Tab' !== event.key ) {
					return;
				}
				var nodes = Array.prototype.filter.call( drawer.querySelectorAll( FOCUSABLE ), function ( el ) {
					return el.offsetWidth || el.offsetHeight;
				} );
				if ( ! nodes.length ) {
					return;
				}
				var first = nodes[ 0 ];
				var last = nodes[ nodes.length - 1 ];
				if ( event.shiftKey && document.activeElement === first ) {
					event.preventDefault();
					last.focus();
				} else if ( ! event.shiftKey && document.activeElement === last ) {
					event.preventDefault();
					first.focus();
				}
			} );

			// Accordion.
			Array.prototype.forEach.call( drawer.querySelectorAll( '.toaew-sh__dtoggle' ), function ( t ) {
				var sub = document.getElementById( t.getAttribute( 'aria-controls' ) );
				var link = t.parentNode.querySelector( '.toaew-sh__dlink' );
				var toggle = function ( event ) {
					if ( event ) {
						event.preventDefault();
					}
					var open = 'true' !== t.getAttribute( 'aria-expanded' );
					t.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
					if ( sub ) {
						sub.hidden = ! open;
					}
				};
				t.addEventListener( 'click', toggle );
				if ( link && ( '#' === link.getAttribute( 'href' ) || '' === link.getAttribute( 'href' ) ) ) {
					link.addEventListener( 'click', toggle );
				}
			} );

			// Close after choosing a real link (same-page anchors included).
			drawer.addEventListener( 'click', function ( event ) {
				var a = event.target.closest ? event.target.closest( 'a[href]' ) : null;
				if ( a && '#' !== a.getAttribute( 'href' ) && ! event.defaultPrevented ) {
					closeDrawer( true );
				}
			} );
		}

		/* ---- Search ----------------------------------------------------- */

		function openSearch() {
			if ( ! search ) {
				return;
			}
			searchOpen = true;
			lastFocus = document.activeElement;
			root.classList.remove( 'is-hidden' );
			search.hidden = false;
			root.classList.add( 'is-search-open' );
			searchBtn.setAttribute( 'aria-expanded', 'true' );
			if ( search.classList.contains( 'toaew-sh__search--overlay' ) ) {
				lock( true );
			}
			var input = search.querySelector( 'input' );
			if ( input ) {
				window.setTimeout( function () {
					input.focus();
				}, 30 );
			}
		}

		function closeSearch( restore ) {
			if ( ! search || ! searchOpen ) {
				return;
			}
			searchOpen = false;
			search.hidden = true;
			root.classList.remove( 'is-search-open' );
			searchBtn.setAttribute( 'aria-expanded', 'false' );
			if ( ! drawerOpen ) {
				lock( false );
			}
			if ( restore && searchBtn ) {
				searchBtn.focus( { preventScroll: true } );
			}
		}

		if ( searchBtn && search ) {
			searchBtn.addEventListener( 'click', function () {
				if ( searchOpen ) {
					closeSearch( true );
				} else {
					openSearch();
				}
			} );
			var sClose = search.querySelector( '.toaew-sh__search-close' );
			if ( sClose ) {
				sClose.addEventListener( 'click', function () {
					closeSearch( true );
				} );
			}
			search.addEventListener( 'click', function ( event ) {
				if ( event.target === search && search.classList.contains( 'toaew-sh__search--overlay' ) ) {
					closeSearch( true );
				}
			} );
		}

		/* ---- Boot ------------------------------------------------------- */

		applyDevice();
		if ( cfg.contrast ) {
			detectContrast();
		}

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				var before = device;
				applyDevice();
				if ( drawerOpen && burger && 0 === burger.offsetWidth ) {
					closeDrawer( true );
				}
				if ( before !== device ) {
					closeDropdowns();
				}
				return;
			}
			update( false );
		} );

		window.addEventListener( 'load', function () {
			measure();
			if ( cfg.contrast ) {
				detectContrast();
			}
		} );

		// WooCommerce: cart count is refreshed through fragments (PHP).
		if ( window.jQuery ) {
			window.jQuery( document.body ).on( 'added_to_cart removed_from_cart', function () {
				root.classList.remove( 'is-hidden' );
			} );
		}
	} );
}() );
