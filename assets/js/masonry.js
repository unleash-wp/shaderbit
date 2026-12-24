/**
 * Moves the cards of the style "Masonry" up into the gaps and lets all columns end on one line. Without this file it is a normal grid.
 */
( () => {
	const ROW = 4; // Height of one row of the grid in pixels.
	const STRETCH = 0.75; // A card grows by this part of its height at most.

	const pack = ( list ) => {
		const cards = [ ...list.children ];
		const gap = parseFloat( window.getComputedStyle( list ).columnGap ) || 0;
		const span = ( card, height ) => {
			card.style.gridRowEnd = `span ${ Math.ceil( ( height + gap ) / ROW ) }`;
		};

		list.classList.remove( 'is-packed' );
		cards.forEach( ( card ) => card.removeAttribute( 'style' ) );
		const heights = cards.map( ( card ) => card.offsetHeight );
		const single = Math.min( ...cards.map( ( card ) => card.offsetWidth ) );
		list.classList.add( 'is-packed' );
		cards.forEach( ( card, index ) => span( card, heights[ index ] ) );

		const columns = new Map();
		cards.forEach( ( card, index ) => {
			if ( card.offsetWidth < single * 1.5 ) {
				const column = columns.get( card.offsetLeft ) || { cards: [], end: 0 };
				column.cards.push( { card, height: heights[ index ] } );
				column.end = Math.max( column.end, card.offsetTop + heights[ index ] );
				columns.set( card.offsetLeft, column );
			}
		} );

		const end = Math.max( ...[ ...columns.values() ].map( ( column ) => column.end ) );
		const places = [ ...columns.keys() ].sort( ( a, b ) => ( 'rtl' === document.dir ? b - a : a - b ) );
		const full = window.getComputedStyle( list ).gridTemplateColumns.split( ' ' ).length === places.length;
		if ( ! full || places.length < 2 ) {
			return;
		}

		places.forEach( ( left, place ) => {
			const column = columns.get( left );
			const share = ( end - column.end ) / column.cards.length;
			column.cards.forEach( ( { card, height } ) => {
				const target = height + Math.min( share, height * STRETCH );
				card.style.gridColumnStart = place + 1;
				card.style.minHeight = `${ target }px`;
				span( card, target );
			} );

			// The rows round up by a few pixels, the last card takes them back.
			const last = column.cards.at( -1 ).card;
			const rest = end - last.offsetTop - last.offsetHeight;
			if ( Math.abs( rest ) < 8 * ROW ) {
				last.style.minHeight = `${ last.offsetHeight + rest }px`;
			}
		} );
	};

	document.querySelectorAll( '.wp-block-post-template.is-style-masonry' ).forEach( ( list ) => {
		// The words do not grow with their card, so packing does not start this again.
		const words = [ ...list.querySelectorAll( ':scope > * > .shaderbit-card' ) ];
		let size = '';
		const update = () => {
			const now = [ list, ...words ].map( ( element ) => `${ element.offsetWidth } ${ element === list || element.offsetHeight }` ).join();
			if ( now !== size ) {
				size = now;
				pack( list );
			}
		};
		update();
		const observer = new window.ResizeObserver( update );
		[ list, ...words ].forEach( ( element ) => observer.observe( element ) );
		document.fonts.ready.then( () => pack( list ) );
	} );
} )();
