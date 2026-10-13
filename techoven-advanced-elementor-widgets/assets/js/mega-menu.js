/**
 * TO Mega Menu — open/close logic (hover with intent delays, click,
 * keyboard), panel positioning for full / container / custom widths, and
 * the mobile accordion menu.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-mega-menu', '.toaew-mm', function ( nav ) {
		var toggle = nav.querySelector( ':scope > .toaew-mm__toggle' );
		var menu = nav.querySelector( ':scope > .toaew-mm__menu' );
		var items = Array.prototype.slice.call( menu.children );
		var hover = nav.getAttribute( 'data-trigger' ) === 'hover';
		var breakpoint = parseInt( nav.getAttribute( 'data-breakpoint' ), 10 ) || 0;
		var align = nav.getAttribute( 'data-align' ) || 'left';
		var openItem = null;
		var timers = new WeakMap();

		nav.classList.add( 'is-ready' );

		function isMobile() {
			return nav.classList.contains( 'is-mobile' );
		}

		function triggerOf( item ) {
			return item.querySelector( ':scope > .toaew-mm__row .toaew-mm__trigger' );
		}

		function panelOf( item ) {
			return item.querySelector( ':scope > .toaew-mm__panel' );
		}

		function containerRect() {
			var el = nav.parentElement;
			while ( el && el !== document.body ) {
				if ( el.matches( '.e-con-inner, .elementor-container, .e-con, .elementor-section' ) ) {
					return el.getBoundingClientRect();
				}
				el = el.parentElement;
			}
			return nav.getBoundingClientRect();
		}

		function position( item ) {
			var panel = panelOf( item );
			if ( ! panel || isMobile() ) {
				return;
			}

			var navBox = nav.getBoundingClientRect();
			var viewport = document.documentElement.clientWidth;
			var mode = item.getAttribute( 'data-width' ) || 'container';
			var left = 0;
			var width = navBox.width;

			if ( 'full' === mode ) {
				left = -navBox.left;
				width = viewport;
			} else if ( 'container' === mode ) {
				var box = containerRect();
				left = box.left - navBox.left;
				width = box.width;
			} else {
				var itemBox = item.getBoundingClientRect();
				width = Math.min( parseFloat( window.getComputedStyle( nav ).getPropertyValue( '--toaew-mm-custom-w' ) ) || 640, viewport - 16 );
				var start = itemBox.left;
				if ( 'center' === align ) {
					start = itemBox.left + itemBox.width / 2 - width / 2;
				} else if ( 'right' === align ) {
					start = itemBox.right - width;
				}
				start = T.clamp( start, 8, viewport - width - 8 );
				left = start - navBox.left;
			}

			panel.style.setProperty( '--toaew-mm-left', left.toFixed( 1 ) + 'px' );
			panel.style.setProperty( '--toaew-mm-width', width.toFixed( 1 ) + 'px' );
		}

		function close( item, focusTrigger ) {
			if ( ! item ) {
				return;
			}
			item.classList.remove( 'is-open' );
			var trigger = triggerOf( item );
			if ( trigger ) {
				trigger.setAttribute( 'aria-expanded', 'false' );
				if ( focusTrigger ) {
					trigger.focus();
				}
			}
			if ( openItem === item ) {
				openItem = null;
			}
		}

		function open( item ) {
			if ( ! panelOf( item ) ) {
				return;
			}
			if ( openItem && openItem !== item ) {
				close( openItem, false );
			}
			if ( ! item.classList.contains( 'is-open' ) ) {
				item._toaewOpenedAt = Date.now();
			}
			item.classList.add( 'is-open' );
			triggerOf( item ).setAttribute( 'aria-expanded', 'true' );
			openItem = item;
			position( item );
		}

		function focusables( root ) {
			return Array.prototype.slice.call( root.querySelectorAll( 'a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])' ) );
		}

		items.forEach( function ( item, index ) {
			var trigger = triggerOf( item );

			if ( trigger ) {
				trigger.addEventListener( 'click', function () {
					// A click right after hover opened the panel should not close it.
					var justOpened = Date.now() - ( item._toaewOpenedAt || 0 ) < 500;
					if ( item.classList.contains( 'is-open' ) && ! justOpened ) {
						close( item, false );
					} else if ( ! item.classList.contains( 'is-open' ) ) {
						open( item );
					}
				} );

				trigger.addEventListener( 'keydown', function ( e ) {
					if ( 'ArrowDown' === e.key && ! isMobile() ) {
						e.preventDefault();
						open( item );
						var first = focusables( panelOf( item ) )[ 0 ];
						if ( first ) {
							first.focus();
						}
					}
				} );

				if ( hover ) {
					item.addEventListener( 'pointerenter', function ( e ) {
						if ( 'mouse' !== e.pointerType || isMobile() ) {
							return;
						}
						window.clearTimeout( timers.get( item ) );
						timers.set( item, window.setTimeout( function () {
							open( item );
						}, 60 ) );
					} );

					item.addEventListener( 'pointerleave', function ( e ) {
						if ( 'mouse' !== e.pointerType || isMobile() ) {
							return;
						}
						window.clearTimeout( timers.get( item ) );
						timers.set( item, window.setTimeout( function () {
							close( item, false );
						}, 220 ) );
					} );
				}

				item.addEventListener( 'focusout', function ( e ) {
					if ( isMobile() || ( e.relatedTarget && item.contains( e.relatedTarget ) ) ) {
						return;
					}
					close( item, false );
				} );
			}

			// Left / Right arrows move between top-level items (desktop).
			var top = item.querySelector( ':scope > .toaew-mm__row > :first-child' );
			top.addEventListener( 'keydown', function ( e ) {
				if ( isMobile() || ( 'ArrowRight' !== e.key && 'ArrowLeft' !== e.key ) ) {
					return;
				}
				e.preventDefault();
				var next = items[ ( index + ( 'ArrowRight' === e.key ? 1 : -1 ) + items.length ) % items.length ];
				next.querySelector( ':scope > .toaew-mm__row > :first-child' ).focus();
			} );
		} );

		toggle.addEventListener( 'click', function () {
			var isOpen = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			if ( ! isOpen && openItem ) {
				close( openItem, false );
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( ( 'Escape' !== e.key && 'Esc' !== e.key ) || ! nav.isConnected ) {
				return;
			}
			if ( openItem ) {
				close( openItem, true );
			} else if ( nav.classList.contains( 'is-open' ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				toggle.focus();
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! nav.isConnected || nav.contains( e.target ) ) {
				return;
			}
			if ( openItem ) {
				close( openItem, false );
			}
			if ( nav.classList.contains( 'is-open' ) ) {
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
			}
		} );

		function layout() {
			var mobile = breakpoint > 0 && window.innerWidth < breakpoint;
			if ( mobile !== isMobile() ) {
				nav.classList.toggle( 'is-mobile', mobile );
				nav.classList.remove( 'is-open' );
				toggle.setAttribute( 'aria-expanded', 'false' );
				if ( openItem ) {
					close( openItem, false );
				}
			}
			if ( openItem ) {
				position( openItem );
			}
		}

		T.onFrame( nav, function ( resized ) {
			if ( resized ) {
				layout();
			}
		} );
	} );
}() );
