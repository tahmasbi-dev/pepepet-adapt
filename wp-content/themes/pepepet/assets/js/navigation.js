/* PepePet: progressive enhancement flag + navigation helpers.
 * The core Navigation block handles the mobile overlay (focus trap, Escape, focus return).
 */
( function () {
	document.documentElement.classList.add( 'pp-js' );

	// Close the core navigation overlay after a link is followed inside the same page (anchor links).
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( '.pp-nav .wp-block-navigation-item__content' );
		if ( ! link ) {
			return;
		}
		var overlay = link.closest( '.wp-block-navigation__responsive-container.is-menu-open' );
		if ( overlay ) {
			var close = overlay.querySelector( '.wp-block-navigation__responsive-container-close' );
			if ( close ) {
				close.click();
			}
		}
	} );
}() );
