/**
 * Window and drawer of the promotional wheel, opened over the store.
 *
 * Copied from Spinocchio, where it is maintained: do not edit it here.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
( function () {
	'use strict';

	if ( window.SpinocchioPromoShell ) {
		return;
	}

	const RESULT_EVENT = 'spinocchio:promo:result';
	const CLOSE_EVENT = 'spinocchio:promo:close';
	const EXHAUSTED_EVENT = 'spinocchio:promo:exhausted';
	const QUIET_MS = 7 * 24 * 60 * 60 * 1000;
	const PHONE = '(max-width: 760px)';
	const COLOR = /^#[0-9a-f]{6}$/i;
	const FALLBACK_COLORS = [ '#0f4c81', '#ffb703', '#f5f5f5' ];

	const CSS = `
:host { all: initial; }
* { box-sizing: border-box; }
button, a { font: inherit; }
button:focus-visible, a:focus-visible { outline: 3px solid #1a1a1a; outline-offset: 3px; box-shadow: 0 0 0 3px #fff; }
.launcher { position: fixed; z-index: 2147482000; padding: 0; border: 0; background: none; color: #fff; cursor: pointer; font: 700 14px/1.2 system-ui, sans-serif; }
.launcher[hidden] { display: none; }
.disc { display: block; border-radius: 50%; border: 6px solid var(--deep); box-shadow: 0 0 0 2px #fff, 0 6px 18px rgba(0, 0, 0, .3); animation: turn 24s linear infinite; }
.label { position: absolute; padding: 10px 15px; border-radius: 99px; background: var(--deep); box-shadow: 0 0 0 2px #fff, 0 6px 18px rgba(0, 0, 0, .25); white-space: nowrap; }
.drawer .launcher { top: 50%; transform: translateY(-50%); }
.drawer .disc { width: 140px; height: 140px; }
.drawer.left .launcher { left: -70px; }
.drawer.right .launcher { right: -70px; }
.drawer .label { top: 50%; transform: translateY(-50%); }
.drawer.left .label { left: 130px; }
.drawer.right .label { right: 130px; }
.modal .launcher { left: 16px; bottom: calc(16px + env(safe-area-inset-bottom)); display: flex; align-items: center; }
.modal .launcher[hidden] { display: none; }
.modal .disc { width: 60px; height: 60px; border-width: 4px; position: relative; z-index: 1; }
.modal .label { position: static; margin-left: -14px; padding-left: 24px; }
dialog { position: fixed; margin: 0; padding: 0; border: 0; max-width: none; max-height: none; overflow: hidden; background: #fff; color: #1a1a1a; font: 500 16px/1.5 system-ui, sans-serif; box-shadow: 0 30px 80px rgba(0, 0, 0, .35); }
dialog::backdrop { background: rgba(10, 20, 18, .55); }
.drawer dialog { top: 0; height: 100vh; height: 100dvh; width: min(640px, 100vw); }
.drawer.left dialog { left: 0; right: auto; border-radius: 0 28px 28px 0; }
.drawer.right dialog { left: auto; right: 0; border-radius: 28px 0 0 28px; }
.modal dialog { inset: 0; margin: auto; width: min(880px, calc(100vw - 24px)); height: 560px; max-height: calc(100vh - 24px); max-height: calc(100dvh - 24px); border-radius: 28px; }
iframe { display: block; width: 100%; height: 100%; border: 0; }
.close { position: absolute; z-index: 2; top: 12px; right: 12px; display: grid; place-items: center; width: 44px; height: 44px; padding: 0; border: 0; border-radius: 50%; background: #fff; color: #1a1a1a; box-shadow: 0 2px 12px rgba(0, 0, 0, .25); cursor: pointer; }
.drawer.right .close { right: auto; left: 12px; }
.note { display: grid; align-content: center; justify-items: start; gap: 14px; height: 100%; padding: 60px 40px 40px; overflow: auto; }
.note h2 { margin: 0; font: 800 30px/1.15 system-ui, sans-serif; letter-spacing: -.02em; overflow-wrap: anywhere; }
.note p { margin: 0; }
.note output { font: 700 24px/1.2 ui-monospace, monospace; overflow-wrap: anywhere; }
.action { display: inline-flex; align-items: center; min-height: 48px; padding: 0 24px; border: 0; border-radius: 99px; background: var(--deep); color: #fff; font-weight: 700; text-decoration: none; cursor: pointer; }
.half { position: absolute; border-radius: 50%; border: 14px solid var(--deep); width: min(600px, 82vh); aspect-ratio: 1; top: 50%; }
.drawer.left .half { left: 0; transform: translate(-50%, -50%); }
.drawer.right .half { right: 0; transform: translate(50%, -50%); }
.drawer.left .note { padding-left: calc(min(600px, 82vh) / 2 + 48px); padding-right: 28px; }
.drawer.right .note { padding-right: calc(min(600px, 82vh) / 2 + 48px); padding-left: 28px; }
.modal .half { left: auto; right: 44px; width: 400px; transform: translateY(-50%); }
.modal .note { padding-right: 480px; }
@media ${ PHONE } {
.drawer .launcher, .drawer.left .launcher, .drawer.right .launcher { top: auto; right: auto; left: 50%; bottom: -70px; transform: translateX(-50%); }
.drawer .disc { width: 124px; height: 124px; }
.drawer .label, .drawer.left .label, .drawer.right .label { top: -26px; left: 50%; right: auto; transform: translateX(-50%); }
.drawer dialog, .drawer.left dialog, .drawer.right dialog { top: auto; left: 0; right: 0; bottom: 0; width: 100vw; height: 580px; max-height: 86vh; max-height: 86dvh; border-radius: 28px 28px 0 0; }
.drawer.right .close { left: auto; right: 12px; }
.drawer .note, .drawer.left .note, .drawer.right .note, .modal .note { align-content: start; justify-items: center; padding: 44px 60px 32px; text-align: center; }
.drawer.left .half, .drawer.right .half { top: auto; right: auto; left: 50%; bottom: 0; width: min(560px, 146vw); transform: translate(-50%, 50%); }
.modal .half { display: none; }
.modal .note { align-content: center; padding: 72px 32px 48px; }
.modal dialog:not(:has(iframe)) { height: fit-content; }
}
@keyframes turn { to { rotate: 360deg; } }
@keyframes from-left { from { translate: -100% 0; } }
@keyframes from-right { from { translate: 100% 0; } }
@keyframes from-bottom { from { translate: 0 100%; } }
@keyframes grow { from { opacity: 0; scale: .96; } }
@media (prefers-reduced-motion: no-preference) {
.drawer.left dialog[open] { animation: from-left .4s cubic-bezier(.2, .85, .25, 1); }
.drawer.right dialog[open] { animation: from-right .4s cubic-bezier(.2, .85, .25, 1); }
.modal dialog[open] { animation: grow .25s ease-out; }
}
@media ${ PHONE } and (prefers-reduced-motion: no-preference) {
.drawer.left dialog[open], .drawer.right dialog[open] { animation-name: from-bottom; }
}
@media (prefers-reduced-motion: reduce) { .disc { animation: none; } }
@media print { .launcher { display: none; } }
`;

	function recall( area, key ) {
		try {
			return window[ area ].getItem( key );
		} catch {
			return null;
		}
	}
	function keep( area, key, value ) {
		try {
			window[ area ].setItem( key, value );
		} catch {
		}
	}

	function element( tag, className, text ) {
		const node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function dress( root ) {
		try {
			const sheet = new CSSStyleSheet();
			sheet.replaceSync( CSS );
			root.adoptedStyleSheets = [ sheet ];
		} catch {
			root.append( element( 'style', '', CSS ) );
		}
	}

	function darkest( colors ) {
		const light = ( color ) =>
			[ 0.299, 0.587, 0.114 ].reduce( ( sum, part, index ) => sum + part * parseInt( color.slice( 1 + index * 2, 3 + index * 2 ), 16 ), 0 );
		const found = [ ...colors ].sort( ( first, second ) => light( first ) - light( second ) )[ 0 ];
		return light( found ) < 110 ? found : '#1f2933';
	}

	function wheelPaint( colors ) {
		const turn = 360 / colors.length;
		return `conic-gradient(from ${ -turn / 2 }deg, ${ colors.map( ( color, index ) => `${ color } ${ index * turn }deg ${ ( index + 1 ) * turn }deg` ).join( ', ' ) })`;
	}

	function savedReward( key ) {
		try {
			const reward = JSON.parse( recall( 'sessionStorage', key ) || 'null' );
			return reward && typeof reward.code === 'string' && typeof reward.label === 'string' ? reward : null;
		} catch {
			return null;
		}
	}

	function mount( container, { display, frame, guest, id } ) {
		const { delay, mode, side, texts } = display;
		const colors = ( Array.isArray( display.colors ) ? display.colors : [] ).filter( ( color ) => COLOR.test( color ) );
		const palette = colors.length > 1 ? colors : FALLBACK_COLORS;
		const closedKey = `spinocchio:promo:closed:${ id }`;
		const rewardKey = `spinocchio:promo:reward:${ id }`;
		const exhaustedKey = `spinocchio:promo:exhausted:${ id }`;
		const phone = window.matchMedia( PHONE );

		let reward = guest ? null : savedReward( rewardKey );
		let spent = ! guest && recall( 'sessionStorage', exhaustedKey ) === '1';
		if ( spent && ! reward ) {
			return { receive() {} };
		}

		container.style.display = 'none';
		const host = element( 'div' );
		document.body.append( host );
		const root = host.attachShadow( { mode: 'open' } );
		dress( root );
		const frameBox = element( 'div', mode === 'MODAL' ? 'modal' : `drawer ${ side === 'RIGHT' ? 'right' : 'left' }` );
		frameBox.style.setProperty( '--deep', darkest( palette ) );

		const launcher = element( 'button', 'launcher' );
		launcher.type = 'button';
		const disc = element( 'span', 'disc' );
		disc.style.background = wheelPaint( palette );
		const label = element( 'span', 'label' );
		launcher.append( disc, label );

		const dialog = element( 'dialog' );
		dialog.setAttribute( 'aria-label', container.dataset.title || texts.open );
		const close = element( 'button', 'close' );
		close.type = 'button';
		close.setAttribute( 'aria-label', texts.close );
		close.innerHTML = '<svg width="18" height="18" viewBox="0 0 18 18" aria-hidden="true"><path d="M3 3l12 12M15 3L3 15" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>';
		dialog.append( close );
		frameBox.append( launcher, dialog );
		root.append( frameBox );

		let filled = false;

		function relabel() {
			label.textContent = reward ? `${ texts.code } ${ reward.code }` : texts.open;
		}

		function note( title, ...parts ) {
			const half = element( 'div', 'half' );
			half.style.background = wheelPaint( palette );
			const text = element( 'div', 'note' );
			text.append( element( 'h2', '', title ), ...parts );
			dialog.prepend( half, text );
		}

		function fill() {
			if ( filled ) {
				return;
			}
			filled = true;
			if ( guest ) {
				const link = element( 'a', 'action', texts.login );
				link.href = guest.url;
				note( texts.guestTitle, element( 'p', '', guest.text || texts.guestText ), link );
				return;
			}
			if ( reward ) {
				const copy = element( 'button', 'action', texts.copy );
				copy.type = 'button';
				copy.addEventListener( 'click', () => {
					navigator.clipboard?.writeText( reward.code ).then( () => {
						copy.textContent = texts.copied;
					}, () => {} );
				} );
				note( texts.won.replace( '{{label}}', reward.label ), element( 'output', '', reward.code ), copy );
				return;
			}
			const panel = mode === 'MODAL' ? 'modal' : phone.matches ? 'drawer-bottom' : side === 'RIGHT' ? 'drawer-right' : 'drawer-left';
			dialog.prepend( frame( panel ) );
		}

		function open() {
			if ( dialog.open ) {
				return;
			}
			fill();
			launcher.hidden = true;
			dialog.showModal();
			document.documentElement.style.overflow = 'hidden';
		}

		dialog.addEventListener( 'close', () => {
			document.documentElement.style.overflow = '';
			launcher.hidden = spent && ! reward;
			keep( 'localStorage', closedKey, String( Date.now() ) );
			launcher.focus( { preventScroll: true } );
		} );
		dialog.addEventListener( 'click', ( event ) => {
			const box = dialog.getBoundingClientRect();
			const outside = event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom;
			if ( event.target === dialog && outside ) {
				dialog.close();
			}
		} );
		close.addEventListener( 'click', () => dialog.close() );
		launcher.addEventListener( 'click', open );
		relabel();

		const quiet = Date.now() - Number( recall( 'localStorage', closedKey ) || 0 ) < QUIET_MS;
		if ( Number.isFinite( delay ) && delay > 0 && ! quiet && ! reward && ! phone.matches ) {
			window.setTimeout( () => {
				if ( ! document.querySelector( 'dialog[open]' ) && document.visibilityState === 'visible' ) {
					open();
				}
			}, delay * 1000 );
		}

		return {
			receive( message ) {
				if ( message.type === CLOSE_EVENT ) {
					dialog.close();
				}
				if ( message.type === EXHAUSTED_EVENT ) {
					spent = true;
					keep( 'sessionStorage', exhaustedKey, '1' );
				}
				if ( message.type === 'resize' && mode === 'MODAL' && Number.isFinite( message.height ) ) {
					dialog.style.height = `${ Math.min( Math.max( Math.round( message.height ), 200 ), 1200 ) }px`;
				}
				if ( message.type === RESULT_EVENT && message.reward && typeof message.reward.code === 'string' ) {
					reward = { code: message.reward.code, label: String( message.reward.label || '' ) };
					keep( 'sessionStorage', rewardKey, JSON.stringify( reward ) );
					relabel();
				}
			},
		};
	}

	function readDisplay( value ) {
		if ( ! value || typeof value !== 'object' ) {
			return null;
		}
		if ( value.mode === 'NONE' ) {
			return value;
		}
		return ( value.mode === 'MODAL' || value.mode === 'DRAWER' ) && value.texts && typeof value.texts === 'object' ? value : null;
	}

	window.SpinocchioPromoShell = { mount, readDisplay };
} )();
