/**
 * The switch between light and dark. Until a visitor uses it, the device decides. The choice stays in the browser.
 */
( () => {
	const KEY = 'shaderbit-color-mode';
	const root = document.documentElement;
	const device = window.matchMedia( '(prefers-color-scheme: dark)' );

	// Styles such as Day and Night have only one version. The switch then stays hidden.
	if ( 'light dark' !== window.getComputedStyle( root ).colorScheme ) {
		return;
	}

	const buttons = () => document.querySelectorAll( '.shaderbit-color-mode > button' );
	const isDark = () => ( 'device' === root.dataset.colorMode ? device.matches : 'dark' === root.dataset.colorMode );
	const show = () => buttons().forEach( ( button ) => {
		button.setAttribute( 'role', 'switch' );
		button.setAttribute( 'aria-checked', isDark() );
	} );
	const apply = ( mode ) => {
		root.dataset.colorMode = [ 'light', 'dark' ].includes( mode ) ? mode : 'device';
		show();
	};

	const restore = () => {
		try {
			apply( window.localStorage.getItem( KEY ) );
		} catch {
			apply( root.dataset.colorMode ); // Storage is blocked, the device or the last click decides.
		}
	};
	restore();

	document.addEventListener( 'DOMContentLoaded', show );
	device.addEventListener( 'change', show );
	window.addEventListener( 'pageshow', ( { persisted } ) => persisted && restore() ); // The back button brings the old page with the old choice.
	window.addEventListener( 'storage', ( { key, newValue } ) => KEY === key && apply( newValue ) );
	document.addEventListener( 'click', ( { target } ) => {
		if ( ! target.closest( '.shaderbit-color-mode > button' ) ) {
			return;
		}
		const wantsDark = ! isDark();
		const mode = wantsDark === device.matches ? 'device' : ( wantsDark ? 'dark' : 'light' );
		try {
			window.localStorage.setItem( KEY, mode );
		} catch {
			// Storage is blocked, the choice counts for this page.
		}
		if ( document.startViewTransition && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			document.startViewTransition( () => apply( mode ) );
		} else {
			apply( mode );
		}
	} );
} )();
