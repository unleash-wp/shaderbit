/**
 * Adds a word to the send button of the search in the header, and a button that closes it. The Escape key closes it too.
 */
( () => {
	document.querySelectorAll( '.shaderbit-header__search[data-wp-interactive]' ).forEach( ( form ) => {
		const input = form.querySelector( 'input' );
		const submit = form.querySelector( '.wp-block-search__button' );
		if ( ! submit?.querySelector( 'svg' ) ) {
			return; // The button already shows a word.
		}

		const word = document.createElement( 'span' );
		word.className = 'shaderbit-header__send';
		word.textContent = shaderbitSearch.send;
		submit.append( word );

		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'shaderbit-header__close';
		button.setAttribute( 'aria-label', shaderbitSearch.close );

		// The field keeps the focus, or it would close before the click arrives.
		[ submit, button ].forEach( ( element ) => element.addEventListener( 'mousedown', ( event ) => event.preventDefault() ) );
		button.addEventListener( 'click', () => input.dispatchEvent( new window.KeyboardEvent( 'keydown', { key: 'Escape', bubbles: true } ) ) );

		// WordPress gives the focus back to the first button, and that has to be the magnifier.
		submit.after( button );

		// WordPress closes the field at once. The word and the cross stay until they have faded.
		let open = false;
		new window.MutationObserver( () => {
			const wasOpen = open;
			open = ! form.classList.contains( 'wp-block-search__searchfield-hidden' );
			if ( open === wasOpen ) {
				return; // Also the change of the own class arrives here.
			}
			if ( open ) {
				form.classList.remove( 'is-closing', 'was-closed' );
			} else if ( window.matchMedia( '(prefers-reduced-motion: no-preference)' ).matches ) {
				form.classList.add( 'is-closing' );
			}
		} ).observe( form, { attributeFilter: [ 'class' ] } );
		button.addEventListener( 'animationend', () => {
			if ( ! open ) {
				form.classList.replace( 'is-closing', 'was-closed' );
			}
		} );
	} );
} )();
