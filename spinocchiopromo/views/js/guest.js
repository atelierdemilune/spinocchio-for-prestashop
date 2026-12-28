/**
 * Opens the invitation to log in, in a window or a drawer.
 *
 * Both scripts of this folder come from the store: a visitor who is not logged in does not
 * contact Spinocchio.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
( function () {
	'use strict';

	const container = document.querySelector( '.spinocchio-promo[data-guest-url]' );
	if ( ! container || ! window.SpinocchioPromoShell ) {
		return;
	}
	// The wheel may be placed twice in a page: one button is enough.
	document.querySelectorAll( '.spinocchio-promo[data-guest-url]' ).forEach( ( other ) => {
		other.style.display = 'none';
	} );
	const data = container.dataset;
	const display = window.SpinocchioPromoShell.readDisplay( JSON.parse( data.display ) );
	if ( data.spinocchioMounted === 'true' || ! display || display.mode === 'NONE' ) {
		return;
	}
	data.spinocchioMounted = 'true';
	window.SpinocchioPromoShell.mount( container, {
		display,
		guest: { text: data.guestText, url: data.guestUrl },
		id: data.spinocchioPromo,
	} );
} )();
