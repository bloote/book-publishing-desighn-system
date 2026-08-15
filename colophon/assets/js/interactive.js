/**
 * Colophon — front-end behaviour.
 *
 * Three small enhancements, no dependencies and no build step:
 *
 *   1. the quote calculator on the pricing page
 *   2. the single-service fee estimator in a rate card
 *   3. the manuscript dropzone and stage pills on the contact form
 *
 * Everything here is an enhancement. PHP renders the default estimate and the
 * form works as a plain POST, so a visitor without JavaScript still sees a
 * price and can still send their pages.
 */
( function () {
	'use strict';

	/**
	 * Round to the nearest hundred and format, the way a quote is written.
	 *
	 * @param {number} amount   Amount.
	 * @param {string} currency Currency symbol.
	 * @return {string} Formatted amount.
	 */
	function money( amount, currency ) {
		return currency + ( Math.round( amount / 100 ) * 100 ).toLocaleString();
	}

	/**
	 * "90k words" — the readout used beside every length slider.
	 *
	 * @param {number} words Word count.
	 * @return {string} Label.
	 */
	function wordsLabel( words ) {
		return ( words / 1000 ) + 'k words';
	}

	/* ---------------------------------------------------------------------
	 * Quote calculator
	 * ------------------------------------------------------------------ */

	function initCalculator( root ) {
		var config;

		try {
			config = JSON.parse( root.getAttribute( 'data-config' ) || '{}' );
		} catch ( error ) {
			return;
		}

		var rates = config.rates || {};
		var currency = config.currency || '$';
		var rushPct = typeof config.rush === 'number' ? config.rush : 25;
		var strings = config.strings || {};

		var slider = root.querySelector( '[data-cph-words]' );
		var stageButtons = Array.prototype.slice.call( root.querySelectorAll( '[data-cph-stage]' ) );
		var scheduleButtons = Array.prototype.slice.call( root.querySelectorAll( '[data-cph-schedule]' ) );
		var linesEl = root.querySelector( '[data-cph-lines]' );
		var rangeEl = root.querySelector( '[data-cph-range]' );
		var countEl = root.querySelector( '[data-cph-count]' );
		var weeksEl = root.querySelector( '[data-cph-weeks]' );
		var firstEl = root.querySelector( '[data-cph-first]' );
		var labelEls = Array.prototype.slice.call( root.querySelectorAll( '[data-cph-words-label]' ) );

		if ( ! slider ) {
			return;
		}

		var rush = false;

		function selectedStages() {
			return stageButtons
				.filter( function ( button ) {
					return 'true' === button.getAttribute( 'aria-pressed' );
				} )
				.map( function ( button ) {
					return button.getAttribute( 'data-cph-stage' );
				} );
		}

		function render() {
			var words = parseInt( slider.value, 10 ) || 0;
			var stages = selectedStages();
			var multiplier = rush ? 1 + rushPct / 100 : 1;
			var base = 0;
			var lines = [];

			Object.keys( rates ).forEach( function ( slug ) {
				if ( stages.indexOf( slug ) === -1 ) {
					return;
				}

				var rate = rates[ slug ];
				var amount = ( rate.per ? rate.per * words : rate.flat ) * multiplier;

				base += amount;
				lines.push( { label: rate.label, amount: money( amount, currency ) } );
			} );

			labelEls.forEach( function ( element ) {
				element.textContent = wordsLabel( words );
			} );

			if ( linesEl ) {
				linesEl.innerHTML = '';
				lines.forEach( function ( line ) {
					var row = document.createElement( 'div' );
					var label = document.createElement( 'span' );
					var value = document.createElement( 'span' );

					row.className = 'cph-calc__line';
					label.textContent = line.label;
					value.textContent = line.amount;
					row.appendChild( label );
					row.appendChild( value );
					linesEl.appendChild( row );
				} );
			}

			if ( countEl ) {
				countEl.textContent = lines.length
					? ( strings.selected || '%d selected' ).replace( '%d', lines.length )
					: ( strings.none || 'none' );
			}

			if ( base <= 0 ) {
				if ( rangeEl ) {
					rangeEl.textContent = strings.empty || 'Pick a stage';
				}
				if ( weeksEl ) {
					weeksEl.textContent = '—';
				}
				if ( firstEl ) {
					firstEl.textContent = '—';
				}
				return;
			}

			// Weeks scale with length, then tighten under a rush schedule.
			var wordWeeks = Math.max( 2, Math.round( words / 22000 ) );
			var from = rush ? wordWeeks : wordWeeks + 2;
			var to = rush ? wordWeeks + 2 : wordWeeks + 6;

			if ( rangeEl ) {
				rangeEl.textContent = money( base * 0.92, currency ) + ' – ' + money( base * 1.12, currency );
			}
			if ( weeksEl ) {
				weeksEl.textContent = from + '–' + to + ' wks';
			}
			if ( firstEl ) {
				firstEl.textContent = money( base / 3, currency );
			}
		}

		slider.addEventListener( 'input', render );

		stageButtons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var on = 'true' === button.getAttribute( 'aria-pressed' );

				button.setAttribute( 'aria-pressed', on ? 'false' : 'true' );
				button.classList.toggle( 'is-selected', ! on );
				render();
			} );
		} );

		scheduleButtons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				rush = 'rush' === button.getAttribute( 'data-cph-schedule' );

				scheduleButtons.forEach( function ( other ) {
					other.setAttribute( 'aria-pressed', other === button ? 'true' : 'false' );
				} );

				render();
			} );
		} );

		render();
	}

	/* ---------------------------------------------------------------------
	 * Single-service fee estimator
	 * ------------------------------------------------------------------ */

	function initEstimator( root ) {
		var slider = root.querySelector( '[data-cph-words]' );
		var feeEl = root.querySelector( '[data-cph-fee]' );
		var labelEls = Array.prototype.slice.call( root.querySelectorAll( '[data-cph-words-label]' ) );
		var rate = parseFloat( root.getAttribute( 'data-rate' ) ) || 0;
		var currency = root.getAttribute( 'data-currency' ) || '$';

		if ( ! slider ) {
			return;
		}

		function render() {
			var words = parseInt( slider.value, 10 ) || 0;
			// Rounded to the nearest ten: a quote, not a computation.
			var fee = Math.round( ( words * rate ) / 10 ) * 10;

			labelEls.forEach( function ( element ) {
				element.textContent = wordsLabel( words );
			} );

			if ( feeEl ) {
				feeEl.textContent = currency + fee.toLocaleString();
			}
		}

		slider.addEventListener( 'input', render );
		render();
	}

	/* ---------------------------------------------------------------------
	 * Contact form: stage pills, dropzone, chosen file
	 * ------------------------------------------------------------------ */

	function initForm( form ) {
		// Keep the pill's selected look in step with its hidden checkbox, for
		// browsers without :has() support.
		Array.prototype.slice.call( form.querySelectorAll( '.cph-pill input[type="checkbox"]' ) ).forEach(
			function ( input ) {
				input.addEventListener( 'change', function () {
					var pill = input.closest( '.cph-pill' );

					if ( pill ) {
						pill.classList.toggle( 'is-selected', input.checked );
					}
				} );
			}
		);

		var dropzone = form.querySelector( '[data-cph-dropzone]' );
		var fileInput = form.querySelector( '[data-cph-file]' );
		var fileRow = form.querySelector( '[data-cph-file-row]' );
		var fileName = form.querySelector( '[data-cph-file-name]' );
		var fileMeta = form.querySelector( '[data-cph-file-meta]' );
		var fileRemove = form.querySelector( '[data-cph-file-remove]' );

		if ( dropzone && fileInput ) {
			[ 'dragenter', 'dragover' ].forEach( function ( type ) {
				dropzone.addEventListener( type, function ( event ) {
					event.preventDefault();
					dropzone.classList.add( 'is-dragover' );
				} );
			} );

			[ 'dragleave', 'drop' ].forEach( function ( type ) {
				dropzone.addEventListener( type, function ( event ) {
					event.preventDefault();
					dropzone.classList.remove( 'is-dragover' );
				} );
			} );

			dropzone.addEventListener( 'drop', function ( event ) {
				if ( event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length ) {
					fileInput.files = event.dataTransfer.files;
					fileInput.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				}
			} );

			fileInput.addEventListener( 'change', function () {
				var file = fileInput.files && fileInput.files[ 0 ];

				if ( ! file || ! fileRow ) {
					if ( fileRow ) {
						fileRow.hidden = true;
					}
					return;
				}

				if ( fileName ) {
					fileName.textContent = file.name;
				}

				if ( fileMeta ) {
					fileMeta.textContent = ( file.size / ( 1024 * 1024 ) ).toFixed( 1 ) + ' MB';
				}

				fileRow.hidden = false;
			} );

			if ( fileRemove ) {
				fileRemove.addEventListener( 'click', function () {
					fileInput.value = '';

					if ( fileRow ) {
						fileRow.hidden = true;
					}

					fileInput.focus();
				} );
			}
		}
	}

	/* ---------------------------------------------------------------------
	 * Boot
	 * ------------------------------------------------------------------ */

	function boot() {
		document.querySelectorAll( '[data-cph-calc]' ).forEach( initCalculator );
		document.querySelectorAll( '[data-cph-estimator]' ).forEach( initEstimator );
		document.querySelectorAll( '[data-cph-form]' ).forEach( initForm );

		// After a submission the page reloads at #colophon-form; move focus to
		// the outcome so a screen reader hears it without hunting.
		var result = document.querySelector( '[data-cph-result]' );

		if ( result ) {
			result.focus();
		}
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
