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

		/* Mega menu: hover/focus (CSS) + click for touch; category tabs switch panes. */
		var mega = document.querySelector( '.mega-wrap' );
		if ( mega ) {
			var megaBtn = mega.querySelector( '.mega-toggle' );
			megaBtn.addEventListener( 'click', function () {
				var open = ! mega.classList.contains( 'is-open' );
				mega.classList.toggle( 'is-open', open );
				megaBtn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			} );
			document.addEventListener( 'click', function ( e ) {
				if ( ! mega.contains( e.target ) ) {
					mega.classList.remove( 'is-open' );
					megaBtn.setAttribute( 'aria-expanded', 'false' );
				}
			} );
			mega.querySelectorAll( '.mega-parent' ).forEach( function ( a ) {
				var show = function () {
					mega.querySelectorAll( '.mega-parent, .mega-pane' ).forEach( function ( el ) {
						el.classList.remove( 'is-active' );
					} );
					a.classList.add( 'is-active' );
					var pane = document.getElementById( a.getAttribute( 'data-pane' ) );
					if ( pane ) {
						pane.classList.add( 'is-active' );
					}
				};
				a.addEventListener( 'mouseenter', show );
				a.addEventListener( 'focus', show );
			} );
		}

		/* Mobile: tapping a category with children expands it. */
		document.querySelectorAll( '.mobile-cats li.has-kids > a' ).forEach( function ( a ) {
			a.addEventListener( 'click', function ( e ) {
				var li = a.parentNode;
				if ( ! li.classList.contains( 'is-open' ) ) {
					e.preventDefault();
					li.classList.add( 'is-open' );
				}
			} );
		} );

		/* Hero slider: scroll-snap track; autoplay pauses on hover/focus and is off for reduced motion. */
		var slider = document.querySelector( '.slider' );
		if ( slider ) {
			var track = slider.querySelector( '.slider-track' );
			var slides = slider.querySelectorAll( '.slide' );
			var dots = slider.querySelectorAll( '.slider-dots button' );
			var current = 0;
			var timer = null;
			var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

			var go = function ( i ) {
				current = ( i + slides.length ) % slides.length;
				slides[ current ].scrollIntoView( { behavior: reduce ? 'auto' : 'smooth', block: 'nearest', inline: 'start' } );
			};
			var mark = function ( i ) {
				current = i;
				dots.forEach( function ( d, n ) {
					d.classList.toggle( 'is-active', n === i );
				} );
			};
			if ( 'IntersectionObserver' in window ) {
				var io = new IntersectionObserver( function ( entries ) {
					entries.forEach( function ( en ) {
						if ( en.isIntersecting && en.intersectionRatio > 0.6 ) {
							mark( Array.prototype.indexOf.call( slides, en.target ) );
						}
					} );
				}, { root: track, threshold: [ 0.6 ] } );
				slides.forEach( function ( sl ) {
					io.observe( sl );
				} );
			}
			var prev = slider.querySelector( '.slider-prev' );
			var next = slider.querySelector( '.slider-next' );
			if ( prev ) {
				prev.addEventListener( 'click', function () {
					go( current - 1 );
				} );
			}
			if ( next ) {
				next.addEventListener( 'click', function () {
					go( current + 1 );
				} );
			}
			dots.forEach( function ( d, n ) {
				d.addEventListener( 'click', function () {
					go( n );
				} );
			} );
			var play = function () {
				var ms = parseInt( slider.getAttribute( 'data-autoplay' ), 10 ) || 0;
				if ( ! ms || reduce || slides.length < 2 ) {
					return;
				}
				stop();
				timer = window.setInterval( function () {
					go( current + 1 );
				}, ms );
			};
			var stop = function () {
				if ( timer ) {
					window.clearInterval( timer );
					timer = null;
				}
			};
			slider.addEventListener( 'mouseenter', stop );
			slider.addEventListener( 'mouseleave', play );
			slider.addEventListener( 'focusin', stop );
			slider.addEventListener( 'focusout', play );
			document.addEventListener( 'visibilitychange', function () {
				if ( document.hidden ) {
					stop();
				} else {
					play();
				}
			} );
			play();
		}

		/* Homepage tabs. */
		var tabBtns = document.querySelectorAll( '.tab-buttons button' );
		tabBtns.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				tabBtns.forEach( function ( x ) {
					x.setAttribute( 'aria-selected', x === b ? 'true' : 'false' );
				} );
				document.querySelectorAll( '.tab-panel' ).forEach( function ( p ) {
					p.hidden = p.getAttribute( 'data-panel' ) !== b.getAttribute( 'data-tab' );
				} );
			} );
		} );

		/* Countdown to a real sale end date (rendered only when a product has one). */
		var cd = document.querySelector( '.countdown[data-end]' );
		if ( cd ) {
			var end = parseInt( cd.getAttribute( 'data-end' ), 10 ) * 1000;
			var fa = cd.getAttribute( 'data-persian' ) === '1';
			var fmt = function ( n ) {
				var t = ( n < 10 ? '0' : '' ) + n;
				return fa ? t.replace( /\d/g, function ( d ) {
					return '۰۱۲۳۴۵۶۷۸۹'.charAt( d );
				} ) : t;
			};
			var tick = function () {
				var left = Math.max( 0, Math.floor( ( end - Date.now() ) / 1000 ) );
				if ( left <= 0 ) {
					cd.hidden = true;
					window.clearInterval( iv );
					return;
				}
				var h = Math.floor( left / 3600 );
				cd.querySelector( '[data-unit="h"]' ).textContent = fmt( h );
				cd.querySelector( '[data-unit="m"]' ).textContent = fmt( Math.floor( ( left % 3600 ) / 60 ) );
				cd.querySelector( '[data-unit="s"]' ).textContent = fmt( left % 60 );
			};
			var iv = window.setInterval( tick, 1000 );
			tick();
		}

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
