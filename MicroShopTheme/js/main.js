/* Micro Shop — dependency-free theme script. */
( function () {
	'use strict';

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn );
		}
	}

	ready( function () {
		var toggle = document.querySelector( '.menu-toggle' );
		var nav = document.getElementById( 'primary-nav' );
		var closeBtn = document.querySelector( '.mobile-nav-close' );

		function setNav( open ) {
			if ( ! nav || ! toggle ) {
				return;
			}
			nav.classList.toggle( 'is-open', open );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			document.documentElement.style.overflow = open ? 'hidden' : '';
			if ( open && closeBtn ) {
				closeBtn.focus();
			} else if ( ! open ) {
				toggle.focus();
			}
		}

		if ( toggle ) {
			toggle.addEventListener( 'click', function () {
				setNav( ! nav.classList.contains( 'is-open' ) );
			} );
		}
		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', function () {
				setNav( false );
			} );
		}
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && nav && nav.classList.contains( 'is-open' ) ) {
				setNav( false );
			}
		} );

		// Mobile: tapping a parent item toggles its submenu instead of navigating.
		document.querySelectorAll( '#primary-menu li.menu-item-has-children > a' ).forEach( function ( a ) {
			a.addEventListener( 'click', function ( e ) {
				if ( window.matchMedia( '(max-width: 782px)' ).matches ) {
					var li = a.parentNode;
					if ( ! li.classList.contains( 'is-open' ) ) {
						e.preventDefault();
						li.classList.add( 'is-open' );
					}
				}
			} );
		} );

		var top = document.querySelector( '.back-to-top' );
		if ( top ) {
			var onScroll = function () {
				top.classList.toggle( 'is-visible', window.scrollY > 600 );
			};
			window.addEventListener( 'scroll', onScroll, { passive: true } );
			onScroll();
			top.addEventListener( 'click', function () {
				window.scrollTo( { top: 0, behavior: 'smooth' } );
			} );
		}
	} );
} )();
