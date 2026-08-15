/**
 * Enquiry form — front-end niceties.
 *
 * The form works with JavaScript switched off. This only adds the drag-and-drop
 * target and the "file chosen" line, and moves focus to the result notice so a
 * screen reader hears the outcome after the redirect.
 */
( function () {
	'use strict';

	function humanSize( bytes ) {
		if ( bytes < 1024 ) {
			return bytes + ' B';
		}

		if ( bytes < 1024 * 1024 ) {
			return Math.round( bytes / 1024 ) + ' KB';
		}

		return ( bytes / ( 1024 * 1024 ) ).toFixed( 1 ) + ' MB';
	}

	function setupDropzone( zone ) {
		var input = zone.querySelector( 'input[type="file"]' );
		var chosen = zone.querySelector( '[data-chosen]' );

		if ( ! input ) {
			return;
		}

		function describe() {
			if ( ! chosen ) {
				return;
			}

			if ( input.files && input.files.length ) {
				var file = input.files[ 0 ];
				chosen.textContent = file.name + ' · ' + humanSize( file.size );
				chosen.hidden = false;
			} else {
				chosen.textContent = '';
				chosen.hidden = true;
			}
		}

		input.addEventListener( 'change', describe );

		[ 'dragenter', 'dragover' ].forEach( function ( type ) {
			zone.addEventListener( type, function ( event ) {
				event.preventDefault();
				zone.classList.add( 'is-dragover' );
			} );
		} );

		[ 'dragleave', 'drop' ].forEach( function ( type ) {
			zone.addEventListener( type, function ( event ) {
				event.preventDefault();
				zone.classList.remove( 'is-dragover' );
			} );
		} );

		zone.addEventListener( 'drop', function ( event ) {
			if ( ! event.dataTransfer || ! event.dataTransfer.files.length ) {
				return;
			}

			// DataTransfer assignment is what lets a dropped file reach the POST.
			try {
				input.files = event.dataTransfer.files;
			} catch ( error ) {
				return;
			}

			describe();
		} );

		describe();
	}

	function init() {
		document.querySelectorAll( '[data-dropzone]' ).forEach( setupDropzone );

		var notice = document.querySelector( '.colophon-form .colophon-notice' );

		if ( notice ) {
			notice.setAttribute( 'tabindex', '-1' );
			notice.focus( { preventScroll: true } );
		}
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
