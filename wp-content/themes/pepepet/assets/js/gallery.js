/* PepePet: accessible single-pet photo gallery.
 * Uses native scroll-snap; buttons, arrow keys and live counter enhance the gallery.
 */
( function () {
	var FA_DIGITS = [ '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' ];

	function fa( value ) {
		return String( value ).replace( /[0-9]/g, function ( d ) {
			return FA_DIGITS[ Number( d ) ];
		} );
	}

	function reducedMotion() {
		return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	document.querySelectorAll( '[data-pp-gallery]' ).forEach( function ( gallery ) {
		var track = gallery.querySelector( '.pp-gallery__track' );
		if ( ! track ) {
			return;
		}
		var slides = Array.prototype.slice.call( track.children );
		var prev = gallery.querySelector( '[data-pp-gallery-prev]' );
		var next = gallery.querySelector( '[data-pp-gallery-next]' );
		var counter = gallery.querySelector( '[data-pp-gallery-counter]' );
		if ( slides.length < 2 || ! prev || ! next || ! counter ) {
			return;
		}

		var index = 0;

		function setIndex( i ) {
			index = Math.max( 0, Math.min( slides.length - 1, i ) );
			counter.textContent = fa( index + 1 ) + ' از ' + fa( slides.length );
			prev.disabled = index === 0;
			next.disabled = index === slides.length - 1;
		}

		function scrollToIndex( i ) {
			var target = Math.max( 0, Math.min( slides.length - 1, i ) );
			var delta = slides[ target ].getBoundingClientRect().left - track.getBoundingClientRect().left;
			track.scrollBy( { left: delta, behavior: reducedMotion() ? 'auto' : 'smooth' } );
			setIndex( target );
		}

		prev.addEventListener( 'click', function () {
			scrollToIndex( index - 1 );
		} );
		next.addEventListener( 'click', function () {
			scrollToIndex( index + 1 );
		} );

		var ticking = false;
		track.addEventListener( 'scroll', function () {
			if ( ticking ) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame( function () {
				ticking = false;
				var trackLeft = track.getBoundingClientRect().left;
				var closest = 0;
				var best = Infinity;
				slides.forEach( function ( slide, i ) {
					var distance = Math.abs( slide.getBoundingClientRect().left - trackLeft );
					if ( distance < best ) {
						best = distance;
						closest = i;
					}
				} );
				if ( closest !== index ) {
					setIndex( closest );
				}
			} );
		} );

		var rtl = ( document.dir || document.documentElement.dir || 'rtl' ) === 'rtl';
		track.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowLeft' ) {
				event.preventDefault();
				scrollToIndex( rtl ? index + 1 : index - 1 );
			} else if ( event.key === 'ArrowRight' ) {
				event.preventDefault();
				scrollToIndex( rtl ? index - 1 : index + 1 );
			}
		} );

		setIndex( 0 );
	} );
}() );
