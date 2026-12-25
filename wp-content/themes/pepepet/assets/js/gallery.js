/* PepePet: accessible single-pet photo gallery and lightbox.
 * Server-rendered markup works without JavaScript: the main photo is a link to the full image.
 * This script adds thumbnail switching, arrow-key navigation and a modal lightbox (<dialog>).
 */
( function () {
	var FA_DIGITS = [ '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ];

	function fa( value ) {
		return String( value ).replace( /[0-9]/g, function ( d ) {
			return FA_DIGITS[ Number( d ) ];
		} );
	}

	function isRtl() {
		return ( document.dir || document.documentElement.dir || 'rtl' ) === 'rtl';
	}

	var supportsDialog = typeof HTMLDialogElement === 'function' && typeof HTMLDialogElement.prototype.showModal === 'function';

	document.querySelectorAll( '[data-pp-gallery]' ).forEach( function ( gallery ) {
		var main = gallery.querySelector( '.pp-gallery__main' );
		var zoom = gallery.querySelector( '[data-pp-lightbox-open]' );
		if ( ! main || ! zoom ) {
			return;
		}

		var thumbs = Array.prototype.slice.call( gallery.querySelectorAll( '[data-pp-gallery-thumb]' ) );
		var prev = gallery.querySelector( '[data-pp-gallery-prev]' );
		var next = gallery.querySelector( '[data-pp-gallery-next]' );
		var counter = gallery.querySelector( '[data-pp-gallery-counter]' );

		var dialog = gallery.querySelector( '[data-pp-lightbox]' );
		var dialogImg = dialog ? dialog.querySelector( '[data-pp-lightbox-img]' ) : null;
		var dialogCounter = dialog ? dialog.querySelector( '[data-pp-lightbox-counter]' ) : null;
		var dialogClose = dialog ? dialog.querySelector( '[data-pp-lightbox-close]' ) : null;
		var dialogPrev = dialog ? dialog.querySelector( '[data-pp-lightbox-prev]' ) : null;
		var dialogNext = dialog ? dialog.querySelector( '[data-pp-lightbox-next]' ) : null;

		var slides;
		if ( thumbs.length ) {
			slides = thumbs.map( function ( thumb ) {
				return {
					src: thumb.getAttribute( 'data-src' ) || '',
					srcset: thumb.getAttribute( 'data-srcset' ) || '',
					full: thumb.getAttribute( 'data-full' ) || '',
					alt: thumb.getAttribute( 'data-alt' ) || '',
					width: thumb.getAttribute( 'data-width' ) || '',
					height: thumb.getAttribute( 'data-height' ) || ''
				};
			} );
		} else {
			slides = [ {
				src: main.getAttribute( 'src' ) || '',
				srcset: main.getAttribute( 'srcset' ) || '',
				full: zoom.getAttribute( 'href' ) || '',
				alt: main.getAttribute( 'alt' ) || '',
				width: main.getAttribute( 'width' ) || '',
				height: main.getAttribute( 'height' ) || ''
			} ];
		}

		var index = 0;
		var lightboxIndex = 0;
		var opener = null;

		function renderMain( i ) {
			var slide = slides[ i ];
			if ( slide.srcset ) {
				main.setAttribute( 'srcset', slide.srcset );
			} else {
				main.removeAttribute( 'srcset' );
			}
			main.setAttribute( 'src', slide.src );
			main.setAttribute( 'alt', slide.alt );
			if ( slide.width && slide.height ) {
				main.setAttribute( 'width', slide.width );
				main.setAttribute( 'height', slide.height );
			}
			if ( slide.full ) {
				zoom.setAttribute( 'href', slide.full );
			}
			if ( counter ) {
				counter.textContent = fa( i + 1 ) + ' از ' + fa( slides.length );
			}
			thumbs.forEach( function ( thumb, ti ) {
				var active = ti === i;
				thumb.classList.toggle( 'is-active', active );
				thumb.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
			} );
		}

		function show( i ) {
			index = ( i + slides.length ) % slides.length;
			renderMain( index );
		}

		function renderLightbox() {
			if ( ! dialogImg ) {
				return;
			}
			var slide = slides[ lightboxIndex ];
			dialogImg.setAttribute( 'src', slide.full || slide.src );
			dialogImg.setAttribute( 'alt', slide.alt );
			if ( dialogCounter ) {
				dialogCounter.textContent = fa( lightboxIndex + 1 ) + ' از ' + fa( slides.length );
			}
			var multi = slides.length > 1;
			if ( dialogPrev ) {
				dialogPrev.hidden = ! multi;
			}
			if ( dialogNext ) {
				dialogNext.hidden = ! multi;
			}
		}

		function stepLightbox( delta ) {
			lightboxIndex = ( lightboxIndex + delta + slides.length ) % slides.length;
			renderLightbox();
		}

		if ( thumbs.length ) {
			thumbs.forEach( function ( thumb, ti ) {
				thumb.addEventListener( 'click', function () {
					show( ti );
				} );
			} );
			if ( prev ) {
				prev.addEventListener( 'click', function () {
					show( index - 1 );
				} );
			}
			if ( next ) {
				next.addEventListener( 'click', function () {
					show( index + 1 );
				} );
			}
		}

		// Arrow keys move between photos while focus is inside the gallery (not in the lightbox).
		gallery.addEventListener( 'keydown', function ( event ) {
			if ( dialog && dialog.open ) {
				return;
			}
			if ( slides.length < 2 ) {
				return;
			}
			if ( event.target.closest( 'input, textarea, select' ) ) {
				return;
			}
			if ( event.key === 'ArrowLeft' ) {
				event.preventDefault();
				show( index + ( isRtl() ? 1 : -1 ) );
			} else if ( event.key === 'ArrowRight' ) {
				event.preventDefault();
				show( index + ( isRtl() ? -1 : 1 ) );
			}
		} );

		if ( dialog && dialogImg && supportsDialog ) {
			zoom.addEventListener( 'click', function ( event ) {
				if ( event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0 ) {
					return;
				}
				event.preventDefault();
				opener = zoom;
				lightboxIndex = index;
				renderLightbox();
				dialog.showModal();
				document.documentElement.classList.add( 'pp-lightbox-open' );
			} );
			if ( dialogClose ) {
				dialogClose.addEventListener( 'click', function () {
					dialog.close();
				} );
			}
			if ( dialogPrev ) {
				dialogPrev.addEventListener( 'click', function () {
					stepLightbox( -1 );
				} );
			}
			if ( dialogNext ) {
				dialogNext.addEventListener( 'click', function () {
					stepLightbox( 1 );
				} );
			}
			// Click on the backdrop closes the dialog.
			dialog.addEventListener( 'click', function ( event ) {
				if ( event.target === dialog ) {
					dialog.close();
				}
			} );
			dialog.addEventListener( 'keydown', function ( event ) {
				if ( slides.length < 2 ) {
					return;
				}
				if ( event.key === 'ArrowLeft' ) {
					event.preventDefault();
					stepLightbox( 1 );
				} else if ( event.key === 'ArrowRight' ) {
					event.preventDefault();
					stepLightbox( -1 );
				}
			} );
			dialog.addEventListener( 'close', function () {
				document.documentElement.classList.remove( 'pp-lightbox-open' );
				if ( opener ) {
					opener.focus();
				}
			} );
		}

		show( 0 );
	} );
}() );
