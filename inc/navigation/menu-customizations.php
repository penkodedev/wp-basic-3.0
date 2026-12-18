<?php
/**
 * Adds page-specific body and menu classes and renders the WPML language selector.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 *  ***************************************************
 *  Add the current post type and slug to the body classes.
 *  ***************************************************
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function add_post_class( $classes ) {
	global $post;

	if ( isset( $post ) ) {
		$classes[] = sanitize_html_class( $post->post_type ) . ' ' . sanitize_html_class( $post->post_name );
	}

	return $classes;
}
add_filter( 'body_class', 'add_post_class' );


/**
 *  ***************************************************
 *  Add classes to submenu lists according to their depth.
 *  ***************************************************
 *
 * @param array    $classes Submenu CSS classes.
 * @param stdClass $args    Menu arguments.
 * @param int      $depth   Current submenu depth.
 * @return array
 */
function change_ul_item_classes_in_nav( $classes, $args, $depth ) {
	if ( 0 === $depth ) {
		$classes[] = 'level-sub1';
		$classes[] = 'megamenu-container';
		$classes[] = 'animate';
		$classes[] = 'fadeIn';
	}

	if ( 1 === $depth ) {
		$classes[] = 'level-sub2';
	}

	if ( 2 === $depth ) {
		$classes[] = 'mega-menu-column';
	}

	return $classes;
}
add_filter( 'nav_menu_submenu_css_class', 'change_ul_item_classes_in_nav', 10, 3 );


/**
 *  ***************************************************
 *  Render the WPML language selector when multiple languages are available.
 *  ***************************************************
 *
 * @return void
 */
function custom_language_selector() {
	if ( ! function_exists( 'icl_get_languages' ) ) {
		return;
	}

	$languages = icl_get_languages( 'skip_missing=0&orderby=custom&order=desc' );

	if ( is_array( $languages ) && 1 < count( $languages ) ) {
		foreach ( $languages as $language ) {
			$langs[] = sprintf(
				'<a class="%1$s" href="%2$s">%3$s</a>',
				! empty( $language['active'] ) ? 'current_language' : '',
				esc_url( $language['url'] ),
				esc_html( $language['native_name'] )
			);
		}

		echo wp_kses(
			implode( ' / ', $langs ),
			array(
				'a' => array(
					'class' => true,
					'href'  => true,
				),
			)
		);
	}
}


/**
 *  ***************************************************
 *  Mark the first and last menu items with additional CSS classes.
 *  ***************************************************
 *
 * @param array $items Menu items.
 * @return array
 */
function add_first_and_last( $items ) {
	if ( empty( $items ) ) {
		return $items;
	}

	$first_item = reset( $items );
	$last_item  = end( $items );

	$first_item->classes[] = 'first-item';
	$last_item->classes[]  = 'last-item';

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'add_first_and_last' );
