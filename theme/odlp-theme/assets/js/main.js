/**
 * Optique de la Place : JavaScript natif, sans dépendance.
 * - Préremplit la marque ou le motif dans le module de réservation quand c'est possible.
 * - Révèle doucement les sections au défilement (désactivé si l'utilisateur réduit les animations).
 */
( function () {
	'use strict';

	/* Préremplissage de la marque dans le formulaire du plugin ------------- */
	var booking = document.querySelector( '.booking[data-marque], .booking[data-motif]' );
	if ( booking ) {
		var marque = booking.getAttribute( 'data-marque' );
		var motif = booking.getAttribute( 'data-motif' );
		var note = [];
		if ( motif ) {
			note.push( 'Motif : ' + motif );
		}
		if ( marque ) {
			note.push( 'Essayage : ' + marque );
		}
		var text = note.join( ' · ' );

		// Champs « remarques » usuels des plugins (Bookly, Amelia, LatePoint…) ou champ marqué data-odlp-marque.
		var selectors = [
			'[data-odlp-marque]',
			'.bookly-js-user-notes',
			'textarea[name*="note" i]',
			'textarea[name*="comment" i]',
			'textarea[name*="message" i]'
		].join( ',' );

		var fill = function () {
			var field = booking.querySelector( selectors );
			if ( field && ! field.value ) {
				field.value = text;
				field.dispatchEvent( new Event( 'input', { bubbles: true } ) );
				field.dispatchEvent( new Event( 'change', { bubbles: true } ) );
				return true;
			}
			return false;
		};

		// Les plugins construisent souvent leur formulaire étape par étape : on observe.
		if ( ! fill() && 'MutationObserver' in window ) {
			var observer = new MutationObserver( function () {
				if ( fill() ) {
					observer.disconnect();
				}
			} );
			observer.observe( booking, { childList: true, subtree: true } );
			setTimeout( function () {
				observer.disconnect();
			}, 120000 );
		}
	}

	/* Apparition des sections ------------------------------------------------ */
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( ! reduce && 'IntersectionObserver' in window ) {
		var items = document.querySelectorAll( '.section .wrap > *, .brand-card, .service, .choice' );
		document.documentElement.classList.add( 'js-reveal' );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					io.unobserve( entry.target );
				}
			} );
		}, { rootMargin: '0px 0px -8% 0px' } );
		items.forEach( function ( el ) {
			io.observe( el );
		} );
	}
} )();
