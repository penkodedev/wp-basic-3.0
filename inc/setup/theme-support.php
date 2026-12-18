<?php
/**
 * Enables theme features, adds thumbnail support to public post types, and removes emoji assets.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Enable featured image support for the theme and all public post types.
 *  ***************************************************
 *
 * @return void
 */
function add_thumbnails_support_to_all_post_types() {
	add_theme_support( 'post-thumbnails' );

	$post_types = get_post_types( array( 'public' => true ), 'names' );

	foreach ( $post_types as $post_type ) {
		add_post_type_support( $post_type, 'thumbnail' );
	}
}
add_action( 'init', 'add_thumbnails_support_to_all_post_types' );

add_theme_support( 'responsive-embeds' );

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
