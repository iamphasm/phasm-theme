/* PHASM contact form: shared logic for the pop-up modal and the contact-page form. */
( function () {
	'use strict';

	var cfg = window.phasmContact;
	if ( ! cfg ) {
		return;
	}

	function clearErrors( form ) {
		var status = form.querySelector( '.contact-form__status' );
		if ( status ) {
			status.textContent = '';
		}
		form.querySelectorAll( '.has-error' ).forEach( function ( el ) {
			el.classList.remove( 'has-error' );
			var input = el.querySelector( 'input, textarea' );
			if ( input ) {
				input.removeAttribute( 'aria-invalid' );
			}
			var err = el.querySelector( '.contact-form__error' );
			if ( err ) {
				err.remove();
			}
		} );
	}

	function showFieldError( form, name, text ) {
		var input = form.querySelector( '[name="' + name + '"]' );
		if ( ! input ) {
			return;
		}
		var field = input.closest( '.contact-form__field' );
		if ( ! field ) {
			return;
		}
		field.classList.add( 'has-error' );
		input.setAttribute( 'aria-invalid', 'true' );
		var err = document.createElement( 'span' );
		err.className = 'contact-form__error';
		err.textContent = text;
		field.appendChild( err );
	}

	function wireCount( form ) {
		var message = form.querySelector( '[name="message"]' );
		var count = form.querySelector( '.contact-form__count' );
		if ( ! message || ! count ) {
			return function () {};
		}
		function update() {
			count.textContent = message.value.length + ' / ' + cfg.max;
		}
		message.addEventListener( 'input', update );
		update();
		return update;
	}

	function wireSubmit( form, onSuccess ) {
		var submit = form.querySelector( 'button[type=submit]' );
		var submitHtml = submit ? submit.innerHTML : '';
		var status = form.querySelector( '.contact-form__status' );

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			clearErrors( form );

			// Quick check in the browser; the server checks everything again.
			var missing = false;
			[ 'name', 'email', 'message' ].forEach( function ( name ) {
				var input = form.querySelector( '[name="' + name + '"]' );
				if ( input && ! input.checkValidity() ) {
					showFieldError( form, name, input.validationMessage );
					missing = true;
				}
			} );
			if ( missing ) {
				var first = form.querySelector( '[aria-invalid=true]' );
				if ( first ) {
					first.focus();
				}
				return;
			}

			if ( submit ) {
				submit.disabled = true;
				submit.textContent = cfg.sending;
			}

			fetch( cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: new FormData( form )
			} )
				.then( function ( res ) {
					return res.json().catch( function () {
						return { success: false };
					} );
				} )
				.then( function ( json ) {
					if ( json && json.success ) {
						onSuccess();
						return;
					}
					var data = ( json && json.data ) || {};
					if ( status ) {
						status.textContent = data.message || cfg.error;
					}
					if ( data.fields ) {
						Object.keys( data.fields ).forEach( function ( name ) {
							showFieldError( form, name, data.fields[ name ] );
						} );
					}
				} )
				.catch( function () {
					if ( status ) {
						status.textContent = cfg.error;
					}
				} )
				.finally( function () {
					if ( submit ) {
						submit.disabled = false;
						submit.innerHTML = submitHtml;
					}
				} );
		} );
	}

	/* ---------- Pop-up modal ---------- */
	var dialog = document.getElementById( 'phasm-contact' );
	if ( dialog && typeof dialog.showModal === 'function' ) {
		var form = dialog.querySelector( '.contact-form' );
		var formView = dialog.querySelector( '.contact-modal__form-view' );
		var thanks = dialog.querySelector( '.contact-modal__thanks' );
		var opener = null;
		var update = wireCount( form );

		form.addEventListener( 'reset', function () {
			setTimeout( function () {
				clearErrors( form );
				update();
			}, 0 );
		} );

		wireSubmit( form, function () {
			formView.hidden = true;
			thanks.hidden = false;
			thanks.focus();
			form.reset();
			update();
		} );

		var open = function ( e ) {
			if ( e ) {
				e.preventDefault();
			}
			opener = document.activeElement;
			if ( ! thanks.hidden ) {
				thanks.hidden = true;
				formView.hidden = false;
				form.reset();
				update();
			}
			dialog.showModal();
			document.documentElement.classList.add( 'phasm-modal-open' );
			var first = form.querySelector( '[name="name"]' );
			if ( first ) {
				first.focus();
			}
		};
		var close = function () {
			dialog.close();
		};

		dialog.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'phasm-modal-open' );
			if ( opener && opener.focus ) {
				opener.focus();
			}
		} );
		dialog.addEventListener( 'click', function ( e ) {
			if ( e.target === dialog ) {
				close();
			}
		} );
		dialog.querySelectorAll( '[data-phasm-close]' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', close );
		} );
		document.addEventListener( 'click', function ( e ) {
			var trigger = e.target.closest( '[data-phasm-contact], a[href$="#contact-form"]' );
			if ( trigger ) {
				open( e );
			}
		} );
		if ( window.location.hash === '#contact-form' ) {
			open();
		}
	}

	/* ---------- Inline form (Contact page template) ---------- */
	document.querySelectorAll( '.contact-form--inline' ).forEach( function ( form ) {
		var update = wireCount( form );
		form.addEventListener( 'reset', function () {
			setTimeout( function () {
				clearErrors( form );
				update();
			}, 0 );
		} );
		wireSubmit( form, function () {
			var wrap = form.closest( '.contact-page__form' ) || form.parentNode;
			var done = wrap.querySelector( '.contact-form__done' );
			form.hidden = true;
			if ( done ) {
				done.hidden = false;
				done.setAttribute( 'tabindex', '-1' );
				done.focus();
			}
		} );
	} );
}() );
