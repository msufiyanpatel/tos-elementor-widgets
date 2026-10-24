/**
 * TOS Smart Posts Grid.
 *
 * - Carousel: groups cards into slides of (columns × rows) for the current
 *   breakpoint, row by row, then scroll-snaps slide by slide (swipe, arrows,
 *   dots, autoplay, loop). Rebuilt when the breakpoint changes.
 * - Masonry: rows span by card height (keeps left-to-right reading order).
 * - Numbers / load more / infinite scroll and live filters through the
 *   toaew/v1/posts REST route; the filter bar talks to grids with a
 *   "toaew:filter" event.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-posts-grid', '.toaew-pg', function ( root ) {
		var cfg = {};
		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var viewport = root.querySelector( '.toaew-pg__viewport' );
		var itemsEl = root.querySelector( '.toaew-pg__items' );
		var emptyEl = root.querySelector( '.toaew-pg__empty' );
		var statusEl = root.querySelector( '.toaew-pg__status' );
		var pagesEl = root.querySelector( '.toaew-pg__pages' );
		var moreWrap = root.querySelector( '.toaew-pg__more-wrap' );
		var moreBtn = root.querySelector( '.toaew-pg__more' );
		var dotsEl = root.querySelector( '.toaew-pg__dots' );
		var prev = root.querySelector( '.toaew-pg__arrow--prev' );
		var next = root.querySelector( '.toaew-pg__arrow--next' );
		var page = cfg.page || 1;
		var pages = cfg.pages || 1;
		var state = cfg.state || { tax: {}, s: '', sort: '' };
		var loading = false;
		var slideKey = '';
		var timer = null;
		var paused = false;

		if ( ! itemsEl ) {
			return;
		}

		root.classList.add( 'toaew-pg--' + cfg.pagination );

		function cssNum( name, fallback ) {
			return parseInt( window.getComputedStyle( root ).getPropertyValue( name ), 10 ) || fallback;
		}

		/* ---- Carousel ---------------------------------------------------- */

		function cards() {
			return Array.prototype.slice.call( itemsEl.querySelectorAll( '.toaew-pg__item' ) );
		}

		function buildSlides( force ) {
			if ( 'carousel' !== cfg.layout ) {
				return;
			}
			var cols = cssNum( '--pg-cols', 3 );
			var rows = cssNum( '--pg-rows', 1 );
			var key = cols + 'x' + rows;
			if ( key === slideKey && ! force ) {
				return;
			}
			slideKey = key;

			var list = cards();
			itemsEl.innerHTML = '';
			var per = cols * rows;
			for ( var i = 0; i < list.length; i += per ) {
				var slide = document.createElement( 'div' );
				slide.className = 'toaew-pg__slide';
				slide.setAttribute( 'role', 'group' );
				slide.setAttribute( 'aria-roledescription', 'slide' );
				list.slice( i, i + per ).forEach( function ( card ) {
					slide.appendChild( card );
				} );
				itemsEl.appendChild( slide );
			}
			root.classList.add( 'is-paged' );
			viewport.scrollLeft = 0;
			buildDots();
			syncNav();
		}

		function slides() {
			return Array.prototype.slice.call( itemsEl.querySelectorAll( '.toaew-pg__slide' ) );
		}

		function current() {
			var list = slides();
			var x = Math.abs( viewport.scrollLeft );
			var best = 0;
			list.forEach( function ( slide, i ) {
				if ( Math.abs( slide.offsetLeft - itemsEl.offsetLeft - x ) < Math.abs( list[ best ].offsetLeft - itemsEl.offsetLeft - x ) ) {
					best = i;
				}
			} );
			return best;
		}

		function goTo( index ) {
			var list = slides();
			if ( ! list.length ) {
				return;
			}
			if ( index >= list.length ) {
				index = cfg.loop ? 0 : list.length - 1;
			} else if ( index < 0 ) {
				index = cfg.loop ? list.length - 1 : 0;
			}
			var left = list[ index ].offsetLeft - itemsEl.offsetLeft;
			var rtl = 'rtl' === window.getComputedStyle( root ).direction;
			viewport.scrollTo( { left: rtl ? -left : left, behavior: T.reducedMotion() ? 'auto' : 'smooth' } );
		}

		function buildDots() {
			if ( ! dotsEl ) {
				return;
			}
			dotsEl.innerHTML = '';
			slides().forEach( function ( slide, i ) {
				var dot = document.createElement( 'button' );
				dot.type = 'button';
				dot.className = 'toaew-pg__dot';
				dot.tabIndex = -1;
				dot.addEventListener( 'click', function () {
					goTo( i );
					restart();
				} );
				dotsEl.appendChild( dot );
			} );
		}

		function syncNav() {
			var list = slides();
			var idx = current();
			if ( dotsEl ) {
				Array.prototype.forEach.call( dotsEl.children, function ( dot, i ) {
					dot.classList.toggle( 'is-active', i === idx );
				} );
				dotsEl.style.display = list.length > 1 ? '' : 'none';
			}
			if ( prev && next ) {
				prev.disabled = ! cfg.loop && idx <= 0;
				next.disabled = ! cfg.loop && idx >= list.length - 1;
				prev.parentNode.style.display = list.length > 1 ? '' : 'none';
			}
		}

		function restart() {
			window.clearTimeout( timer );
			if ( ! cfg.autoplay || paused || T.reducedMotion() || slides().length < 2 ) {
				return;
			}
			timer = window.setTimeout( function () {
				goTo( current() + 1 );
				restart();
			}, cfg.delay || 5000 );
		}

		if ( 'carousel' === cfg.layout ) {
			if ( prev ) {
				prev.addEventListener( 'click', function () {
					goTo( current() - 1 );
					restart();
				} );
			}
			if ( next ) {
				next.addEventListener( 'click', function () {
					goTo( current() + 1 );
					restart();
				} );
			}
			var raf = 0;
			viewport.addEventListener( 'scroll', function () {
				if ( ! raf ) {
					raf = window.requestAnimationFrame( function () {
						raf = 0;
						syncNav();
					} );
				}
			}, { passive: true } );
			[ 'mouseenter', 'focusin', 'touchstart' ].forEach( function ( type ) {
				root.addEventListener( type, function () {
					paused = true;
					window.clearTimeout( timer );
				}, { passive: true } );
			} );
			[ 'mouseleave', 'focusout' ].forEach( function ( type ) {
				root.addEventListener( type, function () {
					paused = false;
					restart();
				} );
			} );
		}

		/* ---- Masonry ------------------------------------------------------ */

		function masonry() {
			if ( 'masonry' !== cfg.layout ) {
				return;
			}
			root.classList.add( 'is-masonry' );
			cards().forEach( function ( item ) {
				item.style.gridRowEnd = '';
				var h = item.firstElementChild ? item.firstElementChild.getBoundingClientRect().height : item.getBoundingClientRect().height;
				var gap = parseFloat( window.getComputedStyle( root ).getPropertyValue( '--pg-gap' ) ) || 0;
				item.style.gridRowEnd = 'span ' + Math.ceil( ( h + gap ) / 2 );
			} );
		}

		function layout( force ) {
			buildSlides( force );
			masonry();
		}

		/* ---- Fetch -------------------------------------------------------- */

		function announce( found ) {
			if ( statusEl ) {
				statusEl.textContent = found + ' ' + ( 1 === found ? 'result' : 'results' );
			}
		}

		function renderNumbers() {
			if ( ! pagesEl ) {
				return;
			}
			pagesEl.innerHTML = '';
			if ( pages < 2 ) {
				return;
			}
			var make = function ( n, label, cls ) {
				var a = document.createElement( 'a' );
				a.className = 'toaew-pg__num' + ( cls ? ' ' + cls : '' );
				a.href = '#';
				a.setAttribute( 'data-page', String( n ) );
				a.textContent = label;
				if ( n === page && ! cls ) {
					a.classList.add( 'is-current' );
					a.setAttribute( 'aria-current', 'page' );
				}
				pagesEl.appendChild( a );
			};
			if ( page > 1 ) {
				make( page - 1, '‹', 'toaew-pg__prev' );
			}
			var last = 0;
			for ( var n = 1; n <= pages; n++ ) {
				if ( 1 === n || pages === n || Math.abs( n - page ) <= 1 ) {
					if ( last && n - last > 1 ) {
						var gap = document.createElement( 'span' );
						gap.className = 'toaew-pg__gap';
						gap.textContent = '…';
						pagesEl.appendChild( gap );
					}
					make( n, String( n ) );
					last = n;
				}
			}
			if ( page < pages ) {
				make( page + 1, '›', 'toaew-pg__next' );
			}
		}

		function fetchPage( target, append ) {
			if ( loading || ! cfg.rest ) {
				return;
			}
			loading = true;
			root.classList.add( 'is-loading' );
			var url = cfg.rest + ( -1 === cfg.rest.indexOf( '?' ) ? '?' : '&' ) +
				'doc=' + encodeURIComponent( cfg.doc ) +
				'&el=' + encodeURIComponent( cfg.el ) +
				'&page=' + target +
				'&state=' + encodeURIComponent( JSON.stringify( state ) ) +
				'&ctx=' + encodeURIComponent( cfg.ctx || '' );

			window.fetch( url, { credentials: 'same-origin', headers: { Accept: 'application/json' } } )
				.then( function ( r ) {
					return r.ok ? r.json() : Promise.reject( r.status );
				} )
				.then( function ( data ) {
					page = data.page || target;
					pages = data.pages || 1;
					if ( append ) {
						var tmp = document.createElement( 'div' );
						tmp.innerHTML = data.html || '';
						while ( tmp.firstChild ) {
							itemsEl.appendChild( tmp.firstChild );
						}
					} else {
						itemsEl.innerHTML = data.html || '';
						slideKey = '';
					}
					if ( emptyEl ) {
						emptyEl.hidden = !! itemsEl.children.length;
					}
					if ( moreWrap ) {
						moreWrap.hidden = page >= pages;
					}
					renderNumbers();
					layout( true );
					announce( data.found || 0 );
					if ( 'numbers' === cfg.pagination && ! append ) {
						var top = root.getBoundingClientRect().top + window.pageYOffset - 120;
						if ( window.pageYOffset > top ) {
							window.scrollTo( { top: top, behavior: T.reducedMotion() ? 'auto' : 'smooth' } );
						}
					}
				} )
				.catch( function () {} )
				.then( function () {
					loading = false;
					root.classList.remove( 'is-loading' );
					watchInfinite();
				} );
		}

		if ( pagesEl ) {
			pagesEl.addEventListener( 'click', function ( event ) {
				var a = event.target.closest ? event.target.closest( '[data-page]' ) : null;
				if ( a ) {
					event.preventDefault();
					fetchPage( parseInt( a.getAttribute( 'data-page' ), 10 ) || 1, false );
				}
			} );
		}

		if ( moreBtn ) {
			moreBtn.addEventListener( 'click', function () {
				if ( page < pages ) {
					fetchPage( page + 1, true );
				}
			} );
		}

		var io = null;
		function watchInfinite() {
			if ( 'infinite' !== cfg.pagination || ! moreWrap || ! ( 'IntersectionObserver' in window ) ) {
				return;
			}
			if ( ! io ) {
				io = new window.IntersectionObserver( function ( entries ) {
					if ( entries[ 0 ].isIntersecting && page < pages && ! loading ) {
						fetchPage( page + 1, true );
					}
				}, { rootMargin: '400px 0px' } );
				io.observe( moreWrap );
			}
		}

		/* ---- Filters ------------------------------------------------------ */

		document.addEventListener( 'toaew:filter', function ( event ) {
			var d = event.detail || {};
			if ( ! cfg.group || d.group !== cfg.group ) {
				return;
			}
			state = d.state || { tax: {}, s: '', sort: '' };
			fetchPage( 1, false );
		} );

		/* ---- Boot ----------------------------------------------------------- */

		layout( true );
		restart();
		watchInfinite();

		T.onFrame( root, function ( resized ) {
			if ( resized ) {
				layout( false );
				if ( 'masonry' === cfg.layout ) {
					masonry();
				}
			}
		} );

		window.addEventListener( 'load', masonry );
		Array.prototype.forEach.call( itemsEl.querySelectorAll( 'img' ), function ( img ) {
			if ( ! img.complete ) {
				img.addEventListener( 'load', masonry, { once: true } );
			}
		} );
	} );
}() );
