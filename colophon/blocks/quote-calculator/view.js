/**
 * Quote calculator — front-end behaviour.
 *
 * The server has already rendered a correct starting estimate. This script only
 * keeps the figures in step as the author moves the slider or changes stages,
 * using the same rate card and the same rounding rules as the PHP.
 */
( function () {
	'use strict';

	/** Round to the nearest hundred, the way every quote on the site is stated. */
	function money( amount, currency ) {
		var rounded = Math.round( amount / 100 ) * 100;
		return currency + rounded.toLocaleString( 'en-US' );
	}

	function priceOf( rate, words ) {
		return typeof rate.per === 'number' ? rate.per * words : rate.flat;
	}

	function setup( root ) {
		var config;

		try {
			config = JSON.parse( root.getAttribute( 'data-config' ) || '{}' );
		} catch ( error ) {
			return;
		}

		if ( ! config.rates ) {
			return;
		}

		var rates = config.rates;
		var currency = config.currency || '$';
		var surcharge = typeof config.rush === 'number' ? config.rush : 25;
		var single = 'single' === config.variant;

		var state = {
			words: 90000,
			picked: ( config.picked || [] ).slice(),
			rush: false,
		};

		var el = {
			range: root.querySelector( '[data-calc="words"]' ),
			wordsLabel: root.querySelectorAll( '[data-calc="words-label"], [data-calc="words-label-2"]' ),
			chips: root.querySelectorAll( '[data-calc="service"]' ),
			standard: root.querySelector( '[data-calc="standard"]' ),
			rush: root.querySelector( '[data-calc="rush"]' ),
			lines: root.querySelector( '[data-calc="lines"]' ),
			figureRange: root.querySelector( '[data-calc="range"]' ),
			figureFee: root.querySelector( '[data-calc="fee"]' ),
			count: root.querySelector( '[data-calc="count"]' ),
			weeks: root.querySelector( '[data-calc="weeks"]' ),
			first: root.querySelector( '[data-calc="first"]' ),
		};

		if ( el.range ) {
			state.words = parseInt( el.range.value, 10 ) || state.words;
		}

		function render() {
			var mult = state.rush ? 1 + surcharge / 100 : 1;
			var base = 0;
			var lines = [];

			Object.keys( rates ).forEach( function ( key ) {
				if ( state.picked.indexOf( key ) === -1 ) {
					return;
				}
				var amount = priceOf( rates[ key ], state.words ) * mult;
				base += amount;
				lines.push( { label: rates[ key ].label, amount: money( amount, currency ) } );
			} );

			var wordWeeks = Math.max( 2, Math.round( state.words / 22000 ) );
			var wordsText = state.words / 1000 + 'k words';

			Array.prototype.forEach.call( el.wordsLabel, function ( node ) {
				node.textContent = wordsText;
			} );

			if ( single ) {
				if ( el.figureFee ) {
					el.figureFee.textContent = money( base, currency );
				}
				return;
			}

			if ( el.figureRange ) {
				el.figureRange.textContent =
					base === 0
						? config.strings.empty
						: money( base * 0.92, currency ) + ' – ' + money( base * 1.12, currency );
			}

			if ( el.count ) {
				el.count.textContent = lines.length === 0 ? config.strings.none : lines.length + ' selected';
			}

			if ( el.weeks ) {
				el.weeks.textContent =
					base === 0
						? '—'
						: state.rush
						? wordWeeks + '–' + ( wordWeeks + 2 ) + ' wks'
						: wordWeeks + 2 + '–' + ( wordWeeks + 6 ) + ' wks';
			}

			if ( el.first ) {
				el.first.textContent = base === 0 ? '—' : money( base / 3, currency );
			}

			if ( el.lines ) {
				el.lines.innerHTML = '';
				lines.forEach( function ( line ) {
					var row = document.createElement( 'div' );
					row.className = 'colophon-meta-row';

					var label = document.createElement( 'span' );
					label.className = 'colophon-meta-label';
					label.textContent = line.label;

					var value = document.createElement( 'span' );
					value.className = 'colophon-meta-value';
					value.textContent = line.amount;

					row.appendChild( label );
					row.appendChild( value );
					el.lines.appendChild( row );
				} );
			}
		}

		if ( el.range ) {
			el.range.addEventListener( 'input', function () {
				state.words = parseInt( el.range.value, 10 ) || 0;
				render();
			} );
		}

		Array.prototype.forEach.call( el.chips, function ( chip ) {
			chip.addEventListener( 'click', function () {
				var key = chip.getAttribute( 'data-service' );
				var index = state.picked.indexOf( key );

				if ( index === -1 ) {
					state.picked.push( key );
				} else {
					state.picked.splice( index, 1 );
				}

				var on = state.picked.indexOf( key ) !== -1;
				chip.classList.toggle( 'is-on', on );
				chip.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
				render();
			} );
		} );

		function setSchedule( isRush ) {
			state.rush = isRush;

			if ( el.standard ) {
				el.standard.classList.toggle( 'is-on', ! isRush );
				el.standard.setAttribute( 'aria-pressed', isRush ? 'false' : 'true' );
			}

			if ( el.rush ) {
				el.rush.classList.toggle( 'is-on', isRush );
				el.rush.setAttribute( 'aria-pressed', isRush ? 'true' : 'false' );
			}

			render();
		}

		if ( el.standard ) {
			el.standard.addEventListener( 'click', function () {
				setSchedule( false );
			} );
		}

		if ( el.rush ) {
			el.rush.addEventListener( 'click', function () {
				setSchedule( true );
			} );
		}

		render();
	}

	function init() {
		document.querySelectorAll( '.colophon-calc' ).forEach( setup );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
