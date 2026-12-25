/* PepePet: multi-step listing submission form (progressive enhancement).
 * Without JavaScript all fieldsets stay visible and the form submits as one long form.
 */
( function () {
	document.documentElement.classList.add( 'pp-js' );

	document.querySelectorAll( 'form[data-pp-steps]' ).forEach( function ( form ) {
		var steps = Array.prototype.slice.call( form.querySelectorAll( '[data-pp-step]' ) );
		if ( steps.length < 2 ) {
			return;
		}
		var progress = form.querySelectorAll( '[data-pp-progress-item]' );
		var preview = form.querySelector( '[data-pp-preview]' );
		var current = 0;

		// If the server returned errors, start at the first invalid field.
		var invalid = form.querySelector( '[aria-invalid="true"]' );
		if ( invalid ) {
			var invalidStep = invalid.closest( '[data-pp-step]' );
			if ( invalidStep ) {
				current = steps.indexOf( invalidStep );
			}
		}

		function labelsFor( field ) {
			var id = field.id;
			if ( id ) {
				var label = form.querySelector( 'label[for="' + id + '"]' );
				if ( label ) {
					return label.textContent.trim();
				}
			}
			var wrap = field.closest( '.pp-field' );
			var wrapLabel = wrap ? wrap.querySelector( 'label' ) : null;
			return wrapLabel ? wrapLabel.textContent.trim() : '';
		}

		function fieldValue( field ) {
			if ( field.type === 'checkbox' ) {
				return field.checked ? 'بله' : 'خیر';
			}
			if ( field.type === 'file' ) {
				return field.files && field.files.length ? field.files.length + ' فایل انتخاب شده' : 'بدون عکس';
			}
			if ( field.tagName === 'SELECT' ) {
				var opt = field.options[ field.selectedIndex ];
				return opt && opt.value ? opt.textContent.trim() : '—';
			}
			var val = field.value.trim();
			return val || '—';
		}

		function renderPreview() {
			if ( ! preview ) {
				return;
			}
			var fields = Array.prototype.filter.call(
				form.querySelectorAll( '[data-pp-step] input:not([type="hidden"]):not([type="checkbox"]):not([type="file"]), [data-pp-step] select, [data-pp-step] textarea' ),
				function ( field ) {
					return field.name && field.name.indexOf( 'pp_' ) === 0;
				}
			);
			var dl = document.createElement( 'dl' );
			fields.forEach( function ( field ) {
				var value = fieldValue( field );
				if ( value === '—' ) {
					return;
				}
				var dt = document.createElement( 'dt' );
				dt.textContent = labelsFor( field );
				var dd = document.createElement( 'dd' );
				dd.textContent = field.type === 'textarea' && value.length > 140 ? value.slice( 0, 140 ) + '…' : value;
				dl.appendChild( dt );
				dl.appendChild( dd );
			} );
			preview.innerHTML = '';
			preview.appendChild( dl );
		}

		function show( index, moveFocus ) {
			current = Math.max( 0, Math.min( steps.length - 1, index ) );
			steps.forEach( function ( step, i ) {
				step.hidden = i !== current;
			} );
			Array.prototype.forEach.call( progress, function ( item, i ) {
				item.classList.toggle( 'is-active', i === current );
				item.classList.toggle( 'is-done', i < current );
				if ( i === current ) {
					item.setAttribute( 'aria-current', 'step' );
				} else {
					item.removeAttribute( 'aria-current' );
				}
			} );
			if ( current === steps.length - 1 ) {
				renderPreview();
			}
			if ( moveFocus ) {
				var first = steps[ current ].querySelector( 'input:not([type="hidden"]):not(.pp-hp input), select, textarea, legend' );
				if ( first ) {
					if ( first.tagName === 'LEGEND' ) {
						first.setAttribute( 'tabindex', '-1' );
					}
					first.focus( { preventScroll: false } );
				}
			}
		}

		function stepValid( step ) {
			var controls = step.querySelectorAll( 'input, select, textarea' );
			for ( var i = 0; i < controls.length; i++ ) {
				var control = controls[ i ];
				if ( control.disabled || control.type === 'hidden' ) {
					continue;
				}
				if ( ! control.checkValidity() ) {
					control.reportValidity();
					control.focus();
					return false;
				}
			}
			return true;
		}

		form.querySelectorAll( '[data-pp-step-next]' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				if ( stepValid( steps[ current ] ) ) {
					show( current + 1, true );
				}
			} );
		} );
		form.querySelectorAll( '[data-pp-step-prev]' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				show( current - 1, true );
			} );
		} );

		form.addEventListener( 'submit', function ( event ) {
			for ( var i = 0; i < steps.length; i++ ) {
				if ( ! stepValid( steps[ i ] ) ) {
					event.preventDefault();
					show( i, true );
					return;
				}
			}
		} );

		show( current, false );
	} );
}() );
