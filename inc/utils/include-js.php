<?php
/**
 * Enqueues the theme's custom, vendor, and external JavaScript assets.
 *
 * Optional GSAP and React enqueue examples are retained below as commented code.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Enqueue the JavaScript assets used by the theme.
 *  ***************************************************
 *
 * @return void
 */
function enqueue_scripts() {
	$theme_uri       = get_template_directory_uri();
	$theme_version   = wp_get_theme()->get( 'Version' );
	$counter_version = $theme_version . '.' . filemtime( get_theme_file_path( '/js/custom/counter.js' ) );

	// Custom scripts.
	wp_enqueue_script( 'accordion', $theme_uri . '/js/custom/accordion.js', array( 'jquery' ), $theme_version, true );
	wp_enqueue_script( 'back-to-top-js', $theme_uri . '/js/custom/back-to-top.js', array( 'jquery' ), $theme_version, true );
	wp_enqueue_script( 'float-menu-js', $theme_uri . '/js/custom/float-menu.js', array(), $theme_version, true );
	wp_enqueue_script( 'penkode-counter', $theme_uri . '/js/custom/counter.js', array(), $counter_version, true );
	wp_enqueue_script( 'modals', $theme_uri . '/js/custom/modals.js', array( 'jquery' ), $theme_version, false );
	wp_enqueue_script( 'scrolling-text', $theme_uri . '/js/custom/scrolling-text.js', array( 'jquery' ), $theme_version, false );
	wp_enqueue_script( 'secure-login', $theme_uri . '/js/custom/secure-login.js', array(), $theme_version, true );
	wp_enqueue_script( 'see-more', $theme_uri . '/js/custom/see-more.js', array( 'jquery' ), $theme_version, false );

	// Vendor scripts.
	wp_enqueue_script( 'bootstrap.min', $theme_uri . '/js/vendor/bootstrap.min.js', array(), $theme_version, true );
	wp_enqueue_script( 'cookies', $theme_uri . '/js/vendor/cookies.js', array( 'jquery' ), $theme_version, true );
	wp_enqueue_script( 'flickity', $theme_uri . '/js/vendor/flickity.pkgd.min.js', array(), $theme_version, true );
	wp_add_inline_script(
		'flickity',
		"document.addEventListener('DOMContentLoaded', function() {
			var postsCarousels = document.querySelectorAll('.posts-carousel');

			postsCarousels.forEach(function (carousel) {
				if (carousel.dataset.fullWidth === '1') {
					carousel.style.width = '100vw';
					carousel.style.marginLeft = 'calc(50% - 50vw)';
				}

				new Flickity(carousel, {
					autoPlay: carousel.dataset.autoplay === '1' ? Number(carousel.dataset.speed) : false,
					pauseAutoPlayOnHover: false,
					cellAlign: 'center',
					contain: true,
					prevNextButtons: carousel.dataset.navigation === '1',
					pageDots: carousel.dataset.pagination === '1',
					draggable: true,
					freeScroll: true,
					wrapAround: carousel.dataset.loop === '1',
					groupCells: false,
					fullscreen: false,
					fade: false,
					adaptiveHeight: false,
					hash: false,
					rightToLeft: false
				});
			});
		});",
		'after'
	);
	wp_enqueue_script( 'prognroll-script', $theme_uri . '/js/vendor/prognroll.js', array( 'jquery' ), $theme_version, true );
	wp_enqueue_script( 'penkode-aos', $theme_uri . '/js/vendor/aos.js', array(), $theme_version, true );
	wp_add_inline_script( 'penkode-aos', "document.addEventListener('DOMContentLoaded', function() { AOS.init(); });" );

	// External cookie consent scripts.
	wp_enqueue_script(
		'penkode-cookieconsent',
		'https://cdnjs.cloudflare.com/ajax/libs/cookieconsent2/3.1.0/cookieconsent.min.js',
		array(),
		'3.1.0',
		true
	);

	// Load the native WordPress jQuery script.
	wp_enqueue_script( 'jquery' );
}
add_action( 'wp_enqueue_scripts', 'enqueue_scripts' );

/**
 *  ***************************************************
 *  Keep the optional GSAP animation enqueue example available for later use.
 *  ***************************************************
 */

/**
 * Enqueue the GSAP library, ScrollTrigger, and the theme animation script.
 */
// phpcs:disable Squiz.PHP.CommentedOutCode.Found, Universal.WhiteSpace.DisallowInlineTabs.NonIndentTabsUsed, Squiz.Commenting.InlineComment.SpacingBefore, Squiz.Commenting.InlineComment.InvalidEndChar
// function theme_gsap_script() {
// 	// Enqueue the main GSAP library.
// 	wp_enqueue_script( 'gsap-js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/gsap.min.js', array(), '3.11.3', true );
//
// 	// Enqueue ScrollTrigger with GSAP as a dependency.
// 	wp_enqueue_script( 'gsap-st', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/ScrollTrigger.min.js', array( 'gsap-js' ), '3.11.3', true );
//
// 	// Enqueue the theme animation script with GSAP as a dependency.
// 	wp_enqueue_script( 'gsap-js2', get_template_directory_uri() . '/js/gsap.js', array( 'gsap-js' ), wp_get_theme()->get( 'Version' ), true );
// }
// Hook the theme_gsap_script function to wp_enqueue_scripts.
// add_action( 'wp_enqueue_scripts', 'theme_gsap_script' );

/**
 *  ***************************************************
 *  Keep the optional React enqueue example available for later use.
 *  ***************************************************
 */

/**
 * Enqueue the development React and production React DOM libraries.
 */
// function enqueue_react_scripts() {
// 	// Enqueue the React development build.
// 	wp_enqueue_script( 'react', get_stylesheet_directory_uri() . '/js/react/react.development.js', array(), '16.0.0', true );
//
// 	// Enqueue the React DOM production build.
// 	wp_enqueue_script( 'react-dom', get_stylesheet_directory_uri() . '/js/react/react-dom.production.min.js', array(), '16.0.0', true );
// }
// Hook the enqueue_react_scripts function to wp_enqueue_scripts.
// add_action( 'wp_enqueue_scripts', 'enqueue_react_scripts' );
// phpcs:enable Squiz.PHP.CommentedOutCode.Found, Universal.WhiteSpace.DisallowInlineTabs.NonIndentTabsUsed, Squiz.Commenting.InlineComment.SpacingBefore, Squiz.Commenting.InlineComment.InvalidEndChar
