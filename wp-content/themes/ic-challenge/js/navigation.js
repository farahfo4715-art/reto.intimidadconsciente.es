/**
 * navigation.js
 *
 * Maneja el toggle del menú principal en pantallas pequeñas.
 */
( function () {
	const siteNavigation = document.getElementById( 'site-navigation' );

	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.querySelector( '.menu-toggle' );
	const menu = siteNavigation.querySelector( '#primary-menu' );

	if ( ! button || ! menu ) {
		return;
	}

	button.addEventListener( 'click', function () {
		const expanded = button.getAttribute( 'aria-expanded' ) === 'true';

		siteNavigation.classList.toggle( 'toggled' );
		button.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
	} );
} )();
