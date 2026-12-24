/**
 * The header leaves while the visitor scrolls down and returns with the first scroll up. Without this file it stays.
 */
( () => {
	const THRESHOLD = 8; // Smaller movements are no change of direction.
	const header = document.querySelector( '.wp-block-template-part:has(> .shaderbit-header.is-position-sticky)' );
	if ( ! header ) {
		return;
	}

	let turn = 0;
	let isWaiting = false;

	// A trackpad pulls the page beyond both ends and lets it swing back. That is no scrolling.
	const position = () => Math.max( 0, Math.min( window.scrollY, document.documentElement.scrollHeight - window.innerHeight ) );

	const update = () => {
		isWaiting = false;
		const now = position();
		const isAway = header.classList.contains( 'is-away' );

		// The farthest point since the last change of direction.
		turn = isAway ? Math.max( turn, now ) : Math.min( turn, now );
		if ( now <= THRESHOLD ) {
			header.classList.remove( 'is-away' );
			turn = now;
		} else if ( Math.abs( now - turn ) > THRESHOLD ) {
			const { offsetTop, offsetHeight } = header.lastElementChild;
			header.style.setProperty( '--shaderbit-out', `${ -offsetTop - offsetHeight }px` );
			header.classList.toggle( 'is-away', ! isAway );
			turn = now;
		}
	};

	turn = position();
	window.addEventListener( 'scroll', () => {
		if ( ! isWaiting ) {
			isWaiting = true;
			window.requestAnimationFrame( update );
		}
	}, { passive: true } );
} )();
