<?php
/**
 * Enqueues the theme's icon fonts, animation, layout, and cookie consent stylesheets.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 *  ***************************************************
 *  Enqueue the Line Awesome icon font stylesheet.
 *  ***************************************************
 *
 * @return void
 */
function enqueue_stylesheets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'line-awesome', get_stylesheet_directory_uri() . '/assets/fonts/_line-awesome/css/line-awesome.css', array(), $theme_version );
}
add_action( 'wp_enqueue_scripts', 'enqueue_stylesheets' );


/**
 *  ***************************************************
 *  Enqueue the Font Awesome icon font stylesheet.
 *  ***************************************************
 *
 * @return void
 */
function enqueue_our_required_stylesheets() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'font-awesome', get_stylesheet_directory_uri() . '/assets/fonts/_fontawesome/css/font-awesome.css', array(), $theme_version );
}
add_action( 'wp_enqueue_scripts', 'enqueue_our_required_stylesheets' );


/**
 *  ***************************************************
 *  Enqueue the theme layout, animation, and cookie consent stylesheets.
 *  ***************************************************
 *
 * @return void
 */
function penkode_enqueue_header_styles() {
	$theme_uri     = get_template_directory_uri();
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'penkode-theme', $theme_uri . '/style.css', array(), $theme_version );
	wp_enqueue_style( 'penkode-animate', $theme_uri . '/assets/css/vendor/animate.css', array(), $theme_version );
	wp_enqueue_style( 'penkode-aos', $theme_uri . '/assets/css/vendor/aos.css', array(), $theme_version );
	wp_enqueue_style( 'penkode-bootstrap', $theme_uri . '/assets/css/vendor/bootstrap.min.css', array(), $theme_version );
	wp_enqueue_style( 'penkode-flickity', $theme_uri . '/assets/css/vendor/flickity.css', array(), $theme_version );
	wp_enqueue_style( 'penkode-cookieconsent', 'https://cdnjs.cloudflare.com/ajax/libs/cookieconsent2/3.1.0/cookieconsent.min.css', array(), '3.1.0' );
}
add_action( 'wp_enqueue_scripts', 'penkode_enqueue_header_styles' );
