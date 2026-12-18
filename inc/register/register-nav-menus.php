<?php
/**
 * Registers the navigation menu locations used throughout the theme.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Register the navigation locations used by the theme templates.
 *  ***************************************************
 *
 * @return void
 */
function penkode_register_nav_menus() {
	register_nav_menus(
		array(
			'mainnav'   => __( 'Main Menu', 'foo' ),
			'floatnav'  => __( 'Float Menu', 'foo' ),
			'mobilenav' => __( 'Mobile Nav', 'foo' ),
			'footernav' => __( 'Footer Menu', 'foo' ),
		)
	);
}
add_action( 'after_setup_theme', 'penkode_register_nav_menus' );
