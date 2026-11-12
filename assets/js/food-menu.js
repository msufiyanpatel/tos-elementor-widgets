/**
 * TOS Food Menu: tabs (with keyboard arrows), the phone dropdown, jump links
 * that highlight the category on screen, accordion, search, and opening a
 * category or dish from the address (#breakfast) or any link to it.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-food-menu', '.toaew-menu', function ( root ) {
		var settings = T.data( root, 'data-settings' ) || {};
		var layout = settings.layout || 'tabs';
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '.toaew-menu__tab' ) );
		var cats = Array.prototype.slice.call( root.querySelectorAll( '.toaew-menu__cat' ) );
		var items = Array.prototype.slice.call( root.querySelectorAll( '.toaew-menu__item' ) );
		var select = root.querySelector( '.toaew-menu__select' );
		var search = root.querySelector( '.toaew-menu__search' );
		var noResults = root.querySelector( '.toaew-menu__no-results' );
		var navWrap = root.querySelector( '.toaew-menu__nav-wrap' );
		var isTabs = 'tabs' === layout && cats.some( function ( cat ) {
			return cat.getAttribute( 'role' ) === 'tabpanel';
		} );
		var current = null;

		if ( root.classList.contains( 'toaew-menu--sticky' ) ) {
			T.ensureSticky( root );
		}

		tabs.forEach( function ( tab ) {
			if ( tab.classList.contains( 'is-active' ) ) {
				current = tab.getAttribute( 'data-key' );
			}
		} );

		function animateIn( cat ) {
			if ( T.reducedMotion() || root.classList.contains( 'toaew-menu--a-none' ) ) {
				return;
			}
			cat.classList.remove( 'is-entering' );
			void cat.offsetWidth;
			cat.classList.add( 'is-entering' );
			window.setTimeout( function () {
				cat.classList.remove( 'is-entering' );
			}, 1200 );
		}

		function markTab( key ) {
			tabs.forEach( function ( tab ) {
				var on = tab.getAttribute( 'data-key' ) === key;
				tab.classList.toggle( 'is-active', on );
				if ( isTabs ) {
					tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
					tab.setAttribute( 'tabindex', on ? '0' : '-1' );
				}
			} );
			if ( select && null !== key ) {
				select.value = key;
			}
		}

		/**
		 * Tabs: show one category, or all of them.
		 *
		 * @param {string} key Category index or "all".
		 */
		function show( key ) {
			if ( ! isTabs || key === current ) {
				return;
			}
			current = key;
			markTab( key );
			root.classList.toggle( 'is-all', 'all' === key );
			cats.forEach( function ( cat ) {
				var on = 'all' === key || cat.getAttribute( 'data-index' ) === key;
				var was = ! cat.hidden;
				cat.hidden = ! on;
				cat.classList.toggle( 'is-open', on );
				if ( on && ( ! was || 'all' === key ) ) {
					animateIn( cat );
				}
			} );
		}

		/** Accordion: open or close one category. */
		function toggle( cat, open ) {
			var button = cat.querySelector( '.toaew-menu__acc' );
			var body = cat.querySelector( '.toaew-menu__body' );

			if ( open && ! settings.multi ) {
				cats.forEach( function ( other ) {
					if ( other !== cat && other.classList.contains( 'is-open' ) ) {
						toggle( other, false );
					}
				} );
			}
			cat.classList.toggle( 'is-open', open );
			if ( button ) {
				button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			}
			if ( body ) {
				if ( open ) {
					body.removeAttribute( 'inert' );
					animateIn( cat );
				} else {
					body.setAttribute( 'inert', '' );
				}
			}
		}

		/** Scroll a category into view (below a sticky header and the tabs). */
		function scrollToCat( cat ) {
			cat.scrollIntoView( { behavior: T.reducedMotion() ? 'auto' : 'smooth', block: 'start' } );
		}

		// Tabs and jump links.
		tabs.forEach( function ( tab ) {
			tab.addEventListener( 'click', function ( event ) {
				var key = tab.getAttribute( 'data-key' );
				if ( isTabs ) {
					show( key );
					return;
				}
				var cat = cats[ parseInt( key, 10 ) ];
				if ( cat ) {
					event.preventDefault();
					markTab( key );
					if ( 'accordion' === layout ) {
						toggle( cat, true );
					}
					scrollToCat( cat );
				}
			} );
		} );

		if ( isTabs ) {
			root.addEventListener( 'keydown', function ( event ) {
				var index = tabs.indexOf( event.target );
				var next = -1;
				if ( index < 0 ) {
					return;
				}
				if ( 'ArrowRight' === event.key || 'ArrowDown' === event.key ) {
					next = ( index + 1 ) % tabs.length;
				} else if ( 'ArrowLeft' === event.key || 'ArrowUp' === event.key ) {
					next = ( index - 1 + tabs.length ) % tabs.length;
				} else if ( 'Home' === event.key ) {
					next = 0;
				} else if ( 'End' === event.key ) {
					next = tabs.length - 1;
				}
				if ( next >= 0 ) {
					event.preventDefault();
					tabs[ next ].focus();
					show( tabs[ next ].getAttribute( 'data-key' ) );
				}
			} );
		}

		if ( select ) {
			select.addEventListener( 'change', function () {
				var key = select.value;
				if ( isTabs ) {
					show( key );
					return;
				}
				var cat = cats[ parseInt( key, 10 ) ];
				if ( cat ) {
					markTab( key );
					if ( 'accordion' === layout ) {
						toggle( cat, true );
					}
					scrollToCat( cat );
				}
			} );
		}

		// Accordion headers.
		Array.prototype.forEach.call( root.querySelectorAll( '.toaew-menu__acc' ), function ( button ) {
			button.addEventListener( 'click', function () {
				var cat = button.closest( '.toaew-menu__cat' );
				toggle( cat, ! cat.classList.contains( 'is-open' ) );
			} );
		} );

		// Jump links: highlight the category on screen.
		if ( ! isTabs && tabs.length && 'IntersectionObserver' in window ) {
			var visible = {};
			var spy = new window.IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					visible[ entry.target.getAttribute( 'data-index' ) ] = entry.isIntersecting;
				} );
				for ( var i = 0; i < cats.length; i++ ) {
					if ( visible[ String( i ) ] ) {
						markTab( String( i ) );
						return;
					}
				}
			}, { rootMargin: '-35% 0px -55% 0px' } );
			cats.forEach( function ( cat ) {
				spy.observe( cat );
			} );
		}

		// Search.
		if ( search ) {
			search.addEventListener( 'input', function () {
				var query = search.value.trim().toLowerCase();
				var any = false;

				root.classList.toggle( 'is-searching', !! query );
				items.forEach( function ( item ) {
					var match = ! query || item.textContent.toLowerCase().indexOf( query ) !== -1;
					item.hidden = ! match;
					any = any || match;
				} );

				cats.forEach( function ( cat ) {
					var has = cat.querySelector( '.toaew-menu__item:not([hidden])' );
					if ( query ) {
						cat.hidden = ! has;
						if ( has && 'accordion' === layout && ! cat.classList.contains( 'is-open' ) ) {
							cat.classList.add( 'is-open', 'was-closed' );
							cat.querySelector( '.toaew-menu__body' ).removeAttribute( 'inert' );
						}
						return;
					}
					// Search cleared: back to what was shown before.
					cat.hidden = isTabs ? ! ( 'all' === current || cat.getAttribute( 'data-index' ) === current ) : false;
					if ( cat.classList.contains( 'was-closed' ) ) {
						cat.classList.remove( 'was-closed', 'is-open' );
						cat.querySelector( '.toaew-menu__body' ).setAttribute( 'inert', '' );
					}
				} );

				root.classList.toggle( 'is-all', !! query || 'all' === current );
				if ( navWrap ) {
					navWrap.style.opacity = query ? '0.4' : '';
				}
				if ( noResults ) {
					noResults.hidden = any;
				}
			} );
		}

		/**
		 * Open what the address points to: a category or a dish in this menu.
		 *
		 * @param {boolean} jump Scroll to it.
		 */
		function fromHash( jump ) {
			var id = window.location.hash.slice( 1 );
			var target;

			if ( ! id ) {
				return;
			}
			try {
				target = document.getElementById( decodeURIComponent( id ) );
			} catch ( error ) {
				return;
			}
			if ( ! target || ! root.contains( target ) ) {
				return;
			}

			var cat = target.closest( '.toaew-menu__cat' );
			if ( ! cat ) {
				return;
			}
			if ( isTabs ) {
				show( cat.getAttribute( 'data-index' ) );
			} else if ( 'accordion' === layout ) {
				toggle( cat, true );
			}
			if ( jump ) {
				window.requestAnimationFrame( function () {
					target.scrollIntoView( { block: 'start' } );
				} );
			}
		}

		fromHash( false );
		window.addEventListener( 'hashchange', function () {
			fromHash( true );
		} );
		window.addEventListener( 'load', function () {
			fromHash( true );
		} );

		// A link on the page to a category that the tabs keep hidden: the browser
		// cannot scroll to it, so open it first.
		document.addEventListener( 'click', function ( event ) {
			var link = event.target.closest && event.target.closest( 'a[href*="#"]' );
			if ( ! link || link.classList.contains( 'toaew-menu__tab' ) || link.pathname !== window.location.pathname || link.hash.length < 2 ) {
				return;
			}
			if ( link.hash === window.location.hash ) {
				fromHash( true );
			}
		} );
	} );
}() );
