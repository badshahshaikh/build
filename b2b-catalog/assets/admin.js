/* global wp, jQuery */
( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		/* Specifications repeater */
		var table = document.getElementById( 'b2b-specs-table' );
		var addButton = document.getElementById( 'b2b-add-spec' );
		var template = document.getElementById( 'tmpl-b2b-spec-row' );

		if ( table && addButton && template ) {
			addButton.addEventListener( 'click', function () {
				var tbody = table.querySelector( 'tbody' );
				var row = document.createElement( 'tr' );
				row.innerHTML = template.innerHTML;
				tbody.appendChild( row );
				var input = row.querySelector( 'input' );
				if ( input ) {
					input.focus();
				}
			} );

			table.addEventListener( 'click', function ( event ) {
				if ( event.target.classList.contains( 'b2b-remove-spec' ) ) {
					event.preventDefault();
					var rows = table.querySelectorAll( 'tbody tr' );
					var row = event.target.closest( 'tr' );
					if ( row && rows.length > 1 ) {
						row.remove();
					} else if ( row ) {
						row.querySelectorAll( 'input' ).forEach( function ( input ) {
							input.value = '';
						} );
					}
				}
			} );
		}

		/* Gallery picker */
		var galleryInput = document.getElementById( 'b2b_gallery_ids' );
		var galleryPreview = document.getElementById( 'b2b-gallery-preview' );
		var galleryAdd = document.getElementById( 'b2b-gallery-add' );
		var galleryClear = document.getElementById( 'b2b-gallery-clear' );

		function galleryIds() {
			if ( ! galleryInput || ! galleryInput.value ) {
				return [];
			}
			return galleryInput.value.split( ',' ).filter( Boolean );
		}

		function setGalleryIds( ids ) {
			if ( galleryInput ) {
				galleryInput.value = ids.join( ',' );
			}
		}

		function addGalleryItem( attachment ) {
			if ( ! galleryPreview ) {
				return;
			}
			if ( galleryPreview.querySelector( '[data-id="' + attachment.id + '"]' ) ) {
				return;
			}
			var li = document.createElement( 'li' );
			li.setAttribute( 'data-id', attachment.id );
			var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
			li.innerHTML = '<img src="' + url + '" alt="" /><button type="button" class="b2b-gallery-remove" aria-label="Remove image">&times;</button>';
			galleryPreview.appendChild( li );
		}

		if ( galleryInput && galleryAdd && window.wp && wp.media ) {
			galleryAdd.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				var frame = wp.media( {
					title: 'Select gallery images',
					button: { text: 'Add to gallery' },
					multiple: true,
					library: { type: 'image' }
				} );

				frame.on( 'select', function () {
					var ids = galleryIds();
					frame.state().get( 'selection' ).each( function ( attachment ) {
						var data = attachment.toJSON();
						ids.push( String( data.id ) );
						addGalleryItem( data );
					} );
					setGalleryIds( ids );
				} );

				frame.open();
			} );
		}

		if ( galleryPreview ) {
			galleryPreview.addEventListener( 'click', function ( event ) {
				if ( ! event.target.classList.contains( 'b2b-gallery-remove' ) ) {
					return;
				}
				event.preventDefault();
				var li = event.target.closest( 'li' );
				if ( ! li ) {
					return;
				}
				var id = li.getAttribute( 'data-id' );
				li.remove();
				setGalleryIds( galleryIds().filter( function ( value ) {
					return value !== id;
				} ) );
			} );
		}

		if ( galleryClear ) {
			galleryClear.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				if ( galleryPreview ) {
					galleryPreview.innerHTML = '';
				}
				setGalleryIds( [] );
			} );
		}

		/* Company logo picker */
		var logoInput = document.getElementById( 'b2b_company_logo' );
		var logoPreview = document.getElementById( 'b2b-logo-preview' );
		var logoUpload = document.getElementById( 'b2b-logo-upload' );
		var logoRemove = document.getElementById( 'b2b-logo-remove' );

		if ( logoInput && logoUpload && window.wp && wp.media ) {
			logoUpload.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				var frame = wp.media( {
					title: 'Choose company logo',
					button: { text: 'Use this logo' },
					multiple: false,
					library: { type: 'image' }
				} );

				frame.on( 'select', function () {
					var data = frame.state().get( 'selection' ).first().toJSON();
					logoInput.value = data.id;
					if ( logoPreview ) {
						logoPreview.innerHTML = '<img src="' + data.url + '" alt="" />';
					}
				} );

				frame.open();
			} );
		}

		if ( logoRemove ) {
			logoRemove.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				if ( logoInput ) {
					logoInput.value = '0';
				}
				if ( logoPreview ) {
					logoPreview.innerHTML = '';
				}
			} );
		}
	} );
}() );
