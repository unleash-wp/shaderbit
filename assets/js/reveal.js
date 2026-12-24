/**
 * The parts of a section fade in once when they come into view. Without this file they are simply there.
 */
( () => {
	const LAST_STEP = 5;
	const SLIDER = '.is-style-slider, .shaderbit-scroller';
	const ROW = '.wp-block-columns, .wp-block-post-template, .wp-block-gallery, .is-layout-grid';
	const WRAPPER = '.wp-block-cover__inner-container, .wp-block-query, .is-layout-constrained';

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	// A slider comes as a whole, or its tiles would fade while somebody swipes.
	const parts = ( element ) => {
		if ( element.matches( SLIDER ) ) {
			return [ element ];
		}
		if ( element.matches( ROW ) ) {
			return [ ...element.children ];
		}
		return element.matches( WRAPPER ) ? [ ...element.children ].flatMap( parts ) : [ element ];
	};

	const finish = ( { target, currentTarget, propertyName } ) => {
		if ( target === currentTarget && 'opacity' === propertyName ) {
			target.classList.remove( 'shaderbit-reveal', 'is-coming' );
			target.removeEventListener( 'transitionend', finish );
		}
	};

	// The room above counts as seen, so nothing stays hidden after a jump to the end of the page.
	const observer = new window.IntersectionObserver( ( entries ) => {
		entries.filter( ( { isIntersecting } ) => isIntersecting ).forEach( ( { target }, index ) => {
			observer.unobserve( target );
			target.style.setProperty( '--shaderbit-step', Math.min( index, LAST_STEP ) );
			target.addEventListener( 'transitionend', finish );
			target.classList.add( 'is-coming' );
		} );
	}, { rootMargin: '1000000px 0px -6%' } );

	document.querySelectorAll( 'main .alignfull:not(.wp-block-post-content, :has(.alignfull))' ).forEach( ( section ) => {
		const inner = section.matches( SLIDER ) ? [ section ] : [ ...section.children ].flatMap( parts );
		inner.filter( ( part ) => ! part.matches( '[class*="__background"], [class*="-background"]' ) && part.getBoundingClientRect().top > window.innerHeight ).forEach( ( part ) => {
			part.classList.add( 'shaderbit-reveal' );
			observer.observe( part );
		} );
	} );
} )();
