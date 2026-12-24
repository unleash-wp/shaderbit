/**
 * Fills the table of contents with the headings of the post and marks the one that is being read. Without headings, or without this file, it stays hidden.
 */
( () => {
	const toc = document.querySelector( '.shaderbit-toc' );
	const headings = [ ...document.querySelectorAll( '.wp-block-post-content > :is(h2, h3)' ) ].filter( ( heading ) => heading.textContent.trim() );
	const title = toc?.querySelector( 'h2, h3, h4' );
	if ( ! title || headings.length < 2 ) {
		return;
	}

	const nav = document.createElement( 'nav' );
	const list = document.createElement( 'ol' );
	title.id = title.id || 'shaderbit-toc-title';
	nav.setAttribute( 'aria-labelledby', title.id );

	const links = headings.map( ( heading, index ) => {
		heading.id = heading.id || `shaderbit-section-${ index + 1 }`;
		const item = document.createElement( 'li' );
		const link = document.createElement( 'a' );
		link.href = `#${ encodeURIComponent( heading.id ) }`;
		link.textContent = heading.textContent;
		item.className = `shaderbit-toc__${ heading.localName }`;
		item.append( link );
		list.append( item );
		return link;
	} );
	nav.append( list );
	toc.append( nav );
	toc.classList.add( 'is-filled' );

	let isWaiting = false;
	const mark = () => {
		isWaiting = false;
		const edge = parseFloat( window.getComputedStyle( document.documentElement ).scrollPaddingTop ) + 32;
		const current = headings.findLastIndex( ( heading ) => heading.getBoundingClientRect().top <= edge );
		links.forEach( ( link, index ) => index === current ? link.setAttribute( 'aria-current', 'location' ) : link.removeAttribute( 'aria-current' ) );
		list.style.setProperty( '--shaderbit-toc-seen', current < 0 ? 0 : 1 );
		if ( current >= 0 ) {
			const { offsetTop, offsetHeight } = links[ current ];
			list.style.setProperty( '--shaderbit-toc-top', `${ offsetTop }px` );
			list.style.setProperty( '--shaderbit-toc-height', `${ offsetHeight }px` );
		}
	};
	const update = () => {
		if ( ! isWaiting ) {
			isWaiting = true;
			window.requestAnimationFrame( mark );
		}
	};
	window.addEventListener( 'scroll', update, { passive: true } );
	new window.ResizeObserver( update ).observe( list ); // A late font or a narrow window breaks the lines anew.
	mark();
} )();
