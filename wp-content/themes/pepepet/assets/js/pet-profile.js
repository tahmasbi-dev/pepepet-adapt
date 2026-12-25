/* PepePet: single-pet profile interactions.
 * - The mobile sticky CTA opens the enquiry disclosure and scrolls to it.
 * - The sticky CTA hides while the enquiry panel is on screen so it never covers form controls.
 * Without JavaScript the sticky CTA is a plain anchor to #pet-enquiry.
 */
( function () {
	function motionAllowed() {
		return ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	}

	var sticky = document.querySelector( '[data-pp-sticky-cta]' );
	var enquiry = document.getElementById( 'pet-enquiry' );

	if ( sticky && enquiry ) {
		sticky.addEventListener( 'click', function ( event ) {
			var details = enquiry.querySelector( 'details' );
			if ( details && ! details.open ) {
				details.open = true;
			}
			event.preventDefault();
			enquiry.scrollIntoView( {
				behavior: motionAllowed() ? 'smooth' : 'auto',
				block: 'start'
			} );
			if ( window.history && window.history.replaceState ) {
				window.history.replaceState( null, '', '#pet-enquiry' );
			}
			var summary = details ? details.querySelector( 'summary' ) : null;
			if ( summary ) {
				summary.focus( { preventScroll: true } );
			}
		} );

		if ( 'IntersectionObserver' in window ) {
			var observer = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					sticky.classList.toggle( 'is-hidden', entry.isIntersecting );
				} );
			}, { threshold: 0.12 } );
			observer.observe( enquiry );
		}
	}

	// If the page loads with a validation error, the disclosure is already open; nothing else to do.
}() );
