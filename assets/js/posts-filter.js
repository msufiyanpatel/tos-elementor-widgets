/**
 * TOS Posts Filter Bar — collects the filter state and tells every TOS
 * Smart Posts Grid in the same group (event "toaew:filter"); keeps the
 * state in the URL; phone bottom sheet.
 */
( function () {
	'use strict';

	var T = window.TOAEW;

	T.register( 'toaew-posts-filter', '.toaew-pf', function ( root ) {
		var cfg = {};
		try {
			cfg = JSON.parse( root.getAttribute( 'data-config' ) || '{}' ) || {};
		} catch ( e ) {
			cfg = {};
		}

		var form = root.querySelector( '.toaew-pf__form' );
		var openBtn = root.querySelector( '.toaew-pf__open' );
		var countEl = root.querySelector( '.toaew-pf__count' );
		var searchTimer = null;

		if ( ! form || ! cfg.group ) {
			return;
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			emit();
		} );

		function collect() {
			var state = { tax: {}, s: '', sort: '' };
			var add = function ( tax, slug ) {
				if ( ! slug ) {
					return;
				}
				( state.tax[ tax ] = state.tax[ tax ] || [] ).push( slug );
			};
			Array.prototype.forEach.call( form.querySelectorAll( '.toaew-pf__chips' ), function ( box ) {
				Array.prototype.forEach.call( box.querySelectorAll( '.toaew-pf__chip[aria-pressed="true"]' ), function ( chip ) {
					add( box.getAttribute( 'data-tax' ), chip.getAttribute( 'data-slug' ) );
				} );
			} );
			Array.prototype.forEach.call( form.querySelectorAll( 'select[data-tax]' ), function ( sel ) {
				add( sel.getAttribute( 'data-tax' ), sel.value );
			} );
			Array.prototype.forEach.call( form.querySelectorAll( '.toaew-pf__checks' ), function ( box ) {
				Array.prototype.forEach.call( box.querySelectorAll( 'input:checked' ), function ( input ) {
					add( box.getAttribute( 'data-tax' ), input.value );
				} );
			} );
			var input = form.querySelector( '.toaew-pf__input' );
			state.s = input ? input.value.trim() : '';
			var sort = form.querySelector( '.toaew-pf__sort' );
			state.sort = sort ? sort.value : '';
			return state;
		}

		function writeUrl( state ) {
			if ( ! cfg.url || ! window.history || ! window.URL ) {
				return;
			}
			var url = new window.URL( window.location.href );
			var keys = [];
			url.searchParams.forEach( function ( value, key ) {
				if ( 0 === key.indexOf( 'tf_' + cfg.group + '_' ) || key === 'ts_' + cfg.group || key === 'to_' + cfg.group || /^pg-/.test( key ) ) {
					keys.push( key );
				}
			} );
			keys.forEach( function ( key ) {
				url.searchParams.delete( key );
			} );
			Object.keys( state.tax ).forEach( function ( tax ) {
				url.searchParams.set( 'tf_' + cfg.group + '_' + tax, state.tax[ tax ].join( ',' ) );
			} );
			if ( state.s ) {
				url.searchParams.set( 'ts_' + cfg.group, state.s );
			}
			if ( state.sort ) {
				url.searchParams.set( 'to_' + cfg.group, state.sort );
			}
			window.history.replaceState( window.history.state, '', url.toString() );
		}

		function emit() {
			var state = collect();
			if ( countEl ) {
				var n = Object.keys( state.tax ).length + ( state.s ? 1 : 0 );
				countEl.textContent = String( n );
				countEl.setAttribute( 'data-count', String( n ) );
			}
			writeUrl( state );
			document.dispatchEvent( new window.CustomEvent( 'toaew:filter', { detail: { group: cfg.group, state: state } } ) );
		}

		function changed() {
			if ( 'instant' === cfg.apply ) {
				emit();
			}
		}

		// Chips.
		Array.prototype.forEach.call( form.querySelectorAll( '.toaew-pf__chips' ), function ( box ) {
			var multi = '1' === box.getAttribute( 'data-multi' );
			box.addEventListener( 'click', function ( event ) {
				var chip = event.target.closest ? event.target.closest( '.toaew-pf__chip' ) : null;
				if ( ! chip ) {
					return;
				}
				var all = '' === chip.getAttribute( 'data-slug' );
				var chips = box.querySelectorAll( '.toaew-pf__chip' );
				if ( all || ! multi ) {
					Array.prototype.forEach.call( chips, function ( c ) {
						c.setAttribute( 'aria-pressed', c === chip ? 'true' : 'false' );
					} );
				} else {
					chip.setAttribute( 'aria-pressed', 'true' === chip.getAttribute( 'aria-pressed' ) ? 'false' : 'true' );
					var any = Array.prototype.some.call( chips, function ( c ) {
						return '' !== c.getAttribute( 'data-slug' ) && 'true' === c.getAttribute( 'aria-pressed' );
					} );
					chips[ 0 ].setAttribute( 'aria-pressed', any ? 'false' : 'true' );
				}
				changed();
			} );
		} );

		form.addEventListener( 'change', function ( event ) {
			if ( event.target.matches( 'select, input[type="checkbox"]' ) ) {
				changed();
			}
		} );

		var search = form.querySelector( '.toaew-pf__input' );
		if ( search ) {
			search.addEventListener( 'input', function () {
				window.clearTimeout( searchTimer );
				searchTimer = window.setTimeout( changed, 350 );
			} );
		}

		var reset = form.querySelector( '.toaew-pf__reset' );
		if ( reset ) {
			reset.addEventListener( 'click', function () {
				Array.prototype.forEach.call( form.querySelectorAll( '.toaew-pf__chips' ), function ( box ) {
					Array.prototype.forEach.call( box.querySelectorAll( '.toaew-pf__chip' ), function ( c, i ) {
						c.setAttribute( 'aria-pressed', 0 === i ? 'true' : 'false' );
					} );
				} );
				Array.prototype.forEach.call( form.querySelectorAll( 'select[data-tax]' ), function ( sel ) {
					sel.value = '';
				} );
				Array.prototype.forEach.call( form.querySelectorAll( 'input[type="checkbox"]' ), function ( input ) {
					input.checked = false;
				} );
				if ( search ) {
					search.value = '';
				}
				emit();
			} );
		}

		var apply = form.querySelector( '.toaew-pf__apply' );
		if ( apply ) {
			apply.addEventListener( 'click', function () {
				emit();
				close();
			} );
		}

		// Phone bottom sheet.
		function open() {
			root.classList.add( 'is-open' );
			openBtn.setAttribute( 'aria-expanded', 'true' );
			var first = form.querySelector( 'button, input, select' );
			if ( first ) {
				window.setTimeout( function () {
					first.focus();
				}, 50 );
			}
		}

		function close() {
			if ( ! root.classList.contains( 'is-open' ) ) {
				return;
			}
			root.classList.remove( 'is-open' );
			if ( openBtn ) {
				openBtn.setAttribute( 'aria-expanded', 'false' );
				openBtn.focus();
			}
		}

		if ( openBtn ) {
			openBtn.addEventListener( 'click', open );
			var closeBtn = form.querySelector( '.toaew-pf__close' );
			if ( closeBtn ) {
				closeBtn.addEventListener( 'click', close );
			}
			var backdrop = root.querySelector( '.toaew-pf__backdrop' );
			if ( backdrop ) {
				backdrop.addEventListener( 'click', close );
			}
			root.addEventListener( 'keydown', function ( event ) {
				if ( 'Escape' === event.key ) {
					close();
				}
			} );
		}
	} );
}() );
