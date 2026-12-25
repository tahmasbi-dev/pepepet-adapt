/* PepePet: archive filter sheet + auto-submit sort.
 * Filters are URL-driven and server-rendered; this file only improves the mobile sheet
 * and submits the sort form on change. Without JavaScript, the :target link and submit
 * buttons still work.
 */
( function () {
	document.documentElement.classList.add( 'pp-js' );

	// Auto-submit sort select.
	document.querySelectorAll( '[data-pp-autosubmit]' ).forEach( function ( form ) {
		var select = form.querySelector( 'select' );
		if ( ! select ) {
			return;
		}
		select.addEventListener( 'change', function () {
			if ( typeof form.requestSubmit === 'function' ) {
				form.requestSubmit();
			} else {
				form.submit();
			}
		} );
	} );

	var archive = document.querySelector( '[data-pp-archive]' );
	var panel = document.getElementById( 'pet-filters' );
	if ( ! archive || ! panel ) {
		return;
	}

	var opener = archive.querySelector( '[data-pp-filter-open]' );
	var backdrop = archive.querySelector( '[data-pp-filter-backdrop]' );
	var closeLinks = panel.querySelectorAll( '[data-pp-filter-close]' );
	var lastFocus = null;
	var isOpen = false;
	var mobileQuery = window.matchMedia( '(max-width: 1023px)' );

	function focusable() {
		return Array.prototype.filter.call(
			panel.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])' ),
			function ( el ) {
				return el.offsetParent !== null || el === document.activeElement;
			}
		);
	}

	function onKeydown( event ) {
		if ( ! isOpen ) {
			return;
		}
		if ( event.key === 'Escape' ) {
			event.preventDefault();
			close();
			return;
		}
		if ( event.key !== 'Tab' ) {
			return;
		}
		var items = focusable();
		if ( ! items.length ) {
			event.preventDefault();
			return;
		}
		var first = items[ 0 ];
		var last = items[ items.length - 1 ];
		if ( event.shiftKey && document.activeElement === first ) {
			event.preventDefault();
			last.focus();
		} else if ( ! event.shiftKey && document.activeElement === last ) {
			event.preventDefault();
			first.focus();
		}
	}

	function open() {
		if ( ! mobileQuery.matches ) {
			return;
		}
		lastFocus = opener && document.activeElement === document.body ? opener : document.activeElement;
		isOpen = true;
		panel.classList.add( 'is-open' );
		archive.classList.add( 'is-filter-open' );
		if ( opener ) {
			opener.setAttribute( 'aria-expanded', 'true' );
		}
		if ( backdrop ) {
			backdrop.hidden = false;
		}
		document.body.classList.add( 'pp-no-scroll' );
		document.addEventListener( 'keydown', onKeydown );
		var firstField = panel.querySelector( 'input, select, button, a' );
		if ( firstField ) {
			firstField.focus();
		}
	}

	function close() {
		if ( ! isOpen ) {
			return;
		}
		isOpen = false;
		panel.classList.remove( 'is-open' );
		archive.classList.remove( 'is-filter-open' );
		if ( opener ) {
			opener.setAttribute( 'aria-expanded', 'false' );
		}
		if ( backdrop ) {
			backdrop.hidden = true;
		}
		document.body.classList.remove( 'pp-no-scroll' );
		document.removeEventListener( 'keydown', onKeydown );
		if ( lastFocus && typeof lastFocus.focus === 'function' ) {
			lastFocus.focus();
		}
		lastFocus = null;
	}

	if ( opener ) {
		opener.addEventListener( 'click', function ( event ) {
			if ( mobileQuery.matches ) {
				event.preventDefault();
				open();
			}
		} );
	}

	closeLinks.forEach( function ( link ) {
		link.addEventListener( 'click', function ( event ) {
			if ( mobileQuery.matches ) {
				event.preventDefault();
				close();
			}
		} );
	} );

	if ( backdrop ) {
		backdrop.addEventListener( 'click', close );
	}

	if ( typeof mobileQuery.addEventListener === 'function' ) {
		mobileQuery.addEventListener( 'change', function () {
			if ( ! mobileQuery.matches ) {
				close();
			}
		} );
	}
}() );
