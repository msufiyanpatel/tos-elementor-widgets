/**
 * TO Text Effects — typewriter, scramble/decode, split reveal, highlight.
 */
( function () {
	'use strict';

	var T = window.TOAEW;
	var GLYPHS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789#%&*+=?';

	function wait( ms ) {
		return new Promise( function ( resolve ) {
			window.setTimeout( resolve, ms );
		} );
	}

	function rotating( root ) {
		var words = T.data( root, 'data-words' ) || [];
		var speed = parseInt( root.getAttribute( 'data-speed' ), 10 ) || 70;
		var hold = parseInt( root.getAttribute( 'data-hold' ), 10 ) || 1800;
		var loop = root.getAttribute( 'data-loop' ) !== '0';
		var target = root.querySelector( '.toaew-tfx__word' );
		var scramble = root.getAttribute( 'data-effect' ) === 'scramble';
		var index = 0;

		if ( ! target || words.length < 1 || T.reducedMotion() ) {
			return;
		}

		function alive() {
			return root.isConnected;
		}

		function type( word ) {
			var i = 0;
			return new Promise( function ( resolve ) {
				( function step() {
					if ( ! alive() ) {
						return;
					}
					target.textContent = word.slice( 0, ++i );
					if ( i < word.length ) {
						window.setTimeout( step, speed );
					} else {
						resolve();
					}
				}() );
			} );
		}

		function erase() {
			return new Promise( function ( resolve ) {
				( function step() {
					if ( ! alive() ) {
						return;
					}
					var text = target.textContent;
					if ( ! text.length ) {
						resolve();
						return;
					}
					target.textContent = text.slice( 0, -1 );
					window.setTimeout( step, speed / 2 );
				}() );
			} );
		}

		function decode( word ) {
			var frame = 0;
			var total = Math.max( 8, word.length * 2 );
			return new Promise( function ( resolve ) {
				( function step() {
					if ( ! alive() ) {
						return;
					}
					var revealed = Math.floor( frame / total * word.length );
					var out = document.createDocumentFragment();
					for ( var c = 0; c < word.length; c++ ) {
						if ( c < revealed || ' ' === word.charAt( c ) ) {
							out.appendChild( document.createTextNode( word.charAt( c ) ) );
						} else {
							var span = document.createElement( 'span' );
							span.className = 'toaew-tfx__scramble-char';
							span.textContent = GLYPHS.charAt( Math.floor( Math.random() * GLYPHS.length ) );
							out.appendChild( span );
						}
					}
					target.textContent = '';
					target.appendChild( out );
					if ( frame++ < total ) {
						window.setTimeout( step, speed / 2 );
					} else {
						target.textContent = word;
						resolve();
					}
				}() );
			} );
		}

		async function run() {
			if ( ! scramble ) {
				target.textContent = '';
			}
			while ( alive() ) {
				var word = words[ index ];
				if ( scramble ) {
					await decode( word );
				} else {
					await type( word );
				}
				if ( ! loop && index === words.length - 1 ) {
					return;
				}
				await wait( hold );
				if ( ! scramble ) {
					await erase();
					await wait( speed * 3 );
				}
				index = ( index + 1 ) % words.length;
			}
		}

		T.inView( root, run, 0.3 );
	}

	function reveal( root ) {
		var holder = root.querySelector( '.toaew-tfx__split' );
		if ( ! holder ) {
			return;
		}

		var stagger = parseInt( root.getAttribute( 'data-stagger' ), 10 ) || 0;
		var byLetter = root.getAttribute( 'data-split' ) === 'letters';
		var text = holder.textContent;
		var parts = byLetter ? Array.from( text ) : text.split( /(\s+)/ );
		var frag = document.createDocumentFragment();
		var n = 0;

		parts.forEach( function ( part ) {
			if ( ! part ) {
				return;
			}
			if ( /^\s+$/.test( part ) ) {
				frag.appendChild( document.createTextNode( part ) );
				return;
			}
			var span = document.createElement( 'span' );
			span.className = 'toaew-tfx__piece';
			span.textContent = part;
			span.style.setProperty( '--d', ( n++ * stagger ) + 'ms' );
			frag.appendChild( span );
		} );

		holder.textContent = '';
		holder.appendChild( frag );

		if ( T.reducedMotion() || T.isEditMode() ) {
			root.classList.add( 'is-split', 'is-in' );
			return;
		}

		root.classList.add( 'is-split' );
		T.inView( root, function () {
			root.classList.add( 'is-in' );
		}, 0.3 );
	}

	T.register( 'toaew-text-effects', '.toaew-tfx', function ( root ) {
		var effect = root.getAttribute( 'data-effect' );

		if ( 'typewriter' === effect || 'scramble' === effect ) {
			rotating( root );
		} else if ( 'reveal' === effect ) {
			reveal( root );
		} else if ( T.reducedMotion() || T.isEditMode() ) {
			root.classList.add( 'is-in' );
		} else {
			T.inView( root, function () {
				root.classList.add( 'is-in' );
			}, 0.5 );
		}
	} );
}() );
