/* PHASM hero carousel: auto-rotate, arrows, dots. Respects reduced motion. */
( function () {
	'use strict';

	var root = document.querySelector( '.hero-carousel' );
	if ( ! root ) {
		return;
	}

	var slides = Array.prototype.slice.call( root.querySelectorAll( '.hero-carousel__slide' ) );
	var dots = Array.prototype.slice.call( root.querySelectorAll( '.hero-carousel__dot' ) );
	var prev = root.querySelector( '.hero-carousel__prev' );
	var next = root.querySelector( '.hero-carousel__next' );
	if ( slides.length < 2 ) {
		return;
	}

	var index = 0;
	var timer = null;
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var delay = parseInt( root.getAttribute( 'data-autoplay' ), 10 ) || 6000;

	function show( n ) {
		index = ( n + slides.length ) % slides.length;
		slides.forEach( function ( slide, i ) {
			slide.classList.toggle( 'is-active', i === index );
		} );
		dots.forEach( function ( dot, i ) {
			dot.classList.toggle( 'is-active', i === index );
			dot.setAttribute( 'aria-current', i === index ? 'true' : 'false' );
		} );
	}

	function start() {
		if ( reduce ) {
			return;
		}
		stop();
		timer = window.setInterval( function () {
			show( index + 1 );
		}, delay );
	}

	function stop() {
		if ( timer ) {
			window.clearInterval( timer );
			timer = null;
		}
	}

	if ( next ) {
		next.addEventListener( 'click', function () { show( index + 1 ); start(); } );
	}
	if ( prev ) {
		prev.addEventListener( 'click', function () { show( index - 1 ); start(); } );
	}
	dots.forEach( function ( dot, i ) {
		dot.addEventListener( 'click', function () { show( i ); start(); } );
	} );

	root.addEventListener( 'mouseenter', stop );
	root.addEventListener( 'mouseleave', start );
	root.addEventListener( 'focusin', stop );
	root.addEventListener( 'focusout', start );

	show( 0 );
	start();
}() );
