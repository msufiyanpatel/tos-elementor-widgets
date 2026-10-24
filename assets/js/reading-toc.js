/**
 * TOS Reading Progress + TOC — builds the list from the article headings,
 * highlights the current section, drives the progress bar/ring and the
 * reading time, and runs the phone pill + bottom sheet.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	function slugify( text ) {
		return String( text ).normalize( 'NFD' ).toLowerCase().trim()
			.replace( /[̀-ͯ]/g, '' )
			.replace( /[^\p{L}\p{N}]+/gu, '-' )
			.replace( /^-+|-+$/g, '' ) || 'section';
	}

	T.register( 'toaew-reading-toc', '.toaew-toc', function ( root ) {
		var cfg = T.data( root, 'data-config' ) || {};
		var list = root.querySelector( '.toaew-toc__list' );
		var fills = root.querySelectorAll( '.toaew-toc__fill' );
		var timeEl = root.querySelector( '.toaew-toc__time' );
		var pill = root.querySelector( '.toaew-toc__pill' );
		var current = root.querySelector( '.toaew-toc__current' );
		var backdrop = root.querySelector( '.toaew-toc__backdrop' );
		var toggle = root.querySelector( '.toaew-toc__toggle' );
		var closeBtn = root.querySelector( '.toaew-toc__close' );
		var i18n = cfg.i18n || {};
		var offset = parseInt( cfg.offset, 10 ) || 0;
		var content = null;
		var headings = [];
		var links = [];
		var activeIndex = -2;
		var minutes = parseInt( cfg.minutes, 10 ) || 0;

		// ---- Find the article ------------------------------------------------
		// Selectors are tried in the order given; within one, the match with
		// the most text wins (cards and teasers also use <article>).
		( cfg.selector || '' ).split( ',' ).some( function ( part ) {
			var found = [];
			try {
				found = Array.prototype.filter.call( document.querySelectorAll( part.trim() ), function ( el ) {
					return ! el.contains( root ) && ! root.contains( el );
				} );
			} catch ( e ) {
				return false;
			}
			found.forEach( function ( el ) {
				if ( ! content || el.textContent.length > content.textContent.length ) {
					content = el;
				}
			} );
			return !! content;
		} );
		if ( ! content ) {
			content = document.querySelector( 'main' ) || document.body;
		}

		// ---- Headings -> list ------------------------------------------------
		var levels = ( cfg.levels && cfg.levels.length ? cfg.levels : [ 'h2', 'h3' ] ).join( ',' );
		headings = Array.prototype.filter.call( content.querySelectorAll( levels ), function ( h ) {
			if ( root.contains( h ) || h.closest( '.toaew-toc, header, footer, nav, aside, [aria-hidden="true"]' ) ) {
				return false;
			}
			if ( cfg.exclude ) {
				try {
					if ( h.matches( cfg.exclude ) || h.closest( cfg.exclude ) ) {
						return false;
					}
				} catch ( e ) {}
			}
			return '' !== h.textContent.trim() && h.offsetParent !== null;
		} );

		var sample = false;
		if ( ! headings.length && cfg.edit && list ) {
			sample = true;
		}

		if ( list ) {
			var top = 7;
			headings.forEach( function ( h ) {
				top = Math.min( top, parseInt( h.tagName.charAt( 1 ), 10 ) );
			} );
			var counters = [ 0, 0, 0, 0, 0, 0 ];
			var items = sample ? [
				{ text: 'Introduction', level: 0 },
				{ text: 'Getting started', level: 0 },
				{ text: 'A sub-section', level: 1 },
				{ text: 'Wrapping up', level: 0 },
			] : headings.map( function ( h ) {
				return { el: h, text: h.textContent.trim(), level: Math.min( 3, parseInt( h.tagName.charAt( 1 ), 10 ) - top ) };
			} );

			list.textContent = '';
			items.forEach( function ( item, i ) {
				var id = '';
				if ( item.el ) {
					id = item.el.id;
					if ( ! id ) {
						var base = slugify( item.text );
						var n = 2;
						id = base;
						while ( document.getElementById( id ) ) {
							id = base + '-' + n++;
						}
						item.el.id = id;
					}
					if ( ! item.el.hasAttribute( 'tabindex' ) ) {
						item.el.setAttribute( 'tabindex', '-1' );
					}
				}
				counters[ item.level ]++;
				for ( var c = item.level + 1; c < counters.length; c++ ) {
					counters[ c ] = 0;
				}

				var li = document.createElement( 'li' );
				li.className = 'toaew-toc__item toaew-toc__item--d' + item.level;
				var a = document.createElement( 'a' );
				a.className = 'toaew-toc__link';
				a.href = '#' + ( id || 'section-' + i );
				if ( cfg.numbered ) {
					var num = document.createElement( 'span' );
					num.className = 'toaew-toc__num';
					num.textContent = counters.slice( 0, item.level + 1 ).map( function ( n ) {
						return n || 1;
					} ).join( '.' );
					a.appendChild( num );
				}
				a.setAttribute( 'data-label', item.text );
				var label = document.createElement( 'span' );
				label.textContent = item.text;
				a.appendChild( label );
				li.appendChild( a );
				list.appendChild( li );
				links.push( a );
			} );

			if ( ! sample && headings.length < ( parseInt( cfg.min, 10 ) || 1 ) ) {
				root.classList.add( 'is-empty' );
			}
		}

		// ---- Reading time ------------------------------------------------------
		if ( cfg.time && ! minutes ) {
			var words = ( content.innerText || content.textContent || '' ).trim().split( /\s+/ ).length;
			minutes = Math.max( 1, Math.ceil( words / ( parseInt( cfg.wpm, 10 ) || 220 ) ) );
		}

		function timeText( p ) {
			if ( ! cfg.time ) {
				return '';
			}
			if ( cfg.left && p > 0.02 ) {
				if ( p >= 0.99 ) {
					return i18n.done || '';
				}
				return String( i18n.left || '%d min' ).replace( '%d', Math.max( 1, Math.ceil( minutes * ( 1 - p ) ) ) );
			}
			return String( i18n.read || '%d min' ).replace( '%d', minutes );
		}

		// ---- Sheet (phones) ----------------------------------------------------
		function isSheet() {
			return !! pill && window.innerWidth <= T.breakpoint( 'mobile' );
		}

		function openSheet() {
			root.classList.add( 'is-open' );
			pill.setAttribute( 'aria-expanded', 'true' );
			if ( backdrop ) {
				backdrop.hidden = false;
			}
			var target = links[ Math.max( 0, activeIndex ) ];
			window.setTimeout( function () {
				( target || closeBtn || list ).focus( { preventScroll: true } );
			}, 60 );
		}

		function closeSheet( restore ) {
			if ( ! root.classList.contains( 'is-open' ) ) {
				return;
			}
			root.classList.remove( 'is-open' );
			pill.setAttribute( 'aria-expanded', 'false' );
			if ( backdrop ) {
				backdrop.hidden = true;
			}
			if ( restore ) {
				pill.focus( { preventScroll: true } );
			}
		}

		if ( pill ) {
			pill.addEventListener( 'click', openSheet );
			if ( backdrop ) {
				backdrop.addEventListener( 'click', function () {
					closeSheet( true );
				} );
			}
			if ( closeBtn ) {
				closeBtn.addEventListener( 'click', function () {
					closeSheet( true );
				} );
			}
			root.addEventListener( 'keydown', function ( event ) {
				if ( 'Escape' === event.key ) {
					closeSheet( true );
				}
			} );
		}

		if ( toggle && list ) {
			toggle.addEventListener( 'click', function () {
				if ( isSheet() ) {
					return;
				}
				var open = 'true' !== toggle.getAttribute( 'aria-expanded' );
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				list.hidden = ! open;
			} );
		}

		// ---- Clicks --------------------------------------------------------------
		if ( list ) {
			list.addEventListener( 'click', function ( event ) {
				var a = event.target.closest ? event.target.closest( '.toaew-toc__link' ) : null;
				var index = links.indexOf( a );
				if ( ! a || ! headings[ index ] ) {
					return;
				}
				event.preventDefault();
				var h = headings[ index ];
				var y = h.getBoundingClientRect().top + window.pageYOffset - offset;
				closeSheet( false );
				window.scrollTo( { top: Math.max( 0, y ), behavior: T.reducedMotion() ? 'auto' : 'smooth' } );
				h.focus( { preventScroll: true } );
				if ( window.history && window.history.replaceState ) {
					window.history.replaceState( window.history.state, '', '#' + h.id );
				}
			} );
		}

		// ---- Scroll loop ---------------------------------------------------------
		function setActive( index ) {
			if ( index === activeIndex ) {
				return;
			}
			activeIndex = index;
			links.forEach( function ( a, i ) {
				if ( i === index ) {
					a.setAttribute( 'aria-current', 'true' );
				} else {
					a.removeAttribute( 'aria-current' );
				}
				a.parentNode.classList.toggle( 'is-past', i < index );
			} );
			var link = links[ index ];
			if ( current ) {
				current.textContent = link ? link.getAttribute( 'data-label' ) : current.getAttribute( 'data-title' );
			}
			// Keep the current item visible inside a scrolling list (without moving the page).
			if ( link && list && list.scrollHeight > list.clientHeight ) {
				var lt = link.offsetTop - list.offsetTop;
				if ( lt < list.scrollTop || lt + link.offsetHeight > list.scrollTop + list.clientHeight ) {
					list.scrollTop = lt - list.clientHeight / 3;
				}
			}
		}

		if ( current ) {
			current.setAttribute( 'data-title', current.textContent );
		}

		var lastTime = '';
		T.onFrame( root, function () {
			var rect = content.getBoundingClientRect();
			var vh = window.innerHeight;
			var range = rect.height - vh;
			var p = range > 0 ? T.clamp( -rect.top / range, 0, 1 ) : ( rect.top <= 0 ? 1 : 0 );
			root.style.setProperty( '--toc-p', p.toFixed( 4 ) );
			Array.prototype.forEach.call( fills, function ( fill ) {
				fill.style.transform = 'scaleX(' + p.toFixed( 4 ) + ')';
			} );

			root.classList.toggle( 'is-reading', rect.top < vh * 0.4 && rect.bottom > vh * 0.6 );

			if ( headings.length ) {
				var index = -1;
				for ( var i = 0; i < headings.length; i++ ) {
					if ( headings[ i ].getBoundingClientRect().top - offset - 12 <= 0 ) {
						index = i;
					} else {
						break;
					}
				}
				// Bottom of the page: the last heading may never reach the top.
				if ( window.innerHeight + window.pageYOffset >= document.documentElement.scrollHeight - 2 ) {
					index = headings.length - 1;
				}
				setActive( index );
			}

			if ( timeEl ) {
				var text = timeText( p );
				if ( text !== lastTime ) {
					lastTime = text;
					timeEl.textContent = text;
				}
			}
		} );

		if ( root.classList.contains( 'is-sticky' ) ) {
			T.ensureSticky( root.closest( '.elementor-widget' ) || root );
		}
	} );
}() );
