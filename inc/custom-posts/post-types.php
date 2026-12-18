<?php
/**
 * Registers the News, Staff, and Modals post types.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 *  ***************************************************
 *  Register the News post type.
 *  ***************************************************
 *
 * @return void
 */
function news_post_type() {
	$supports = array(
		'title',
		'editor',
		'author',
		'thumbnail',
		'excerpt',
		'trackbacks',
		'comments',
		'revisions',
		'sticky',
	);

	$labels = array(
		'name'               => __( 'News', 'textdomain' ),
		'singular_name'      => __( 'News', 'textdomain' ),
		'menu_name'          => __( 'News', 'textdomain' ),
		'add_new'            => __( 'Add News', 'textdomain' ),
		'add_new_item'       => __( 'Add New News', 'textdomain' ),
		'edit_item'          => __( 'Edit News', 'textdomain' ),
		'new_item'           => __( 'New News', 'textdomain' ),
		'view_item'          => __( 'View News', 'textdomain' ),
		'search_items'       => __( 'Search News', 'textdomain' ),
		'not_found'          => __( 'No News found', 'textdomain' ),
		'not_found_in_trash' => __( 'No News found in Trash', 'textdomain' ),
		'parent_item_colon'  => '',
		'all_items'          => __( 'All News', 'textdomain' ),
	);

	$args = array(
		'supports'     => $supports,
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-megaphone',
		'rewrite'      => array( 'slug' => 'news' ),
		'show_in_rest' => true,
	);

	register_post_type( 'news', $args );
}
add_action( 'init', 'news_post_type' );



/**
 *  ***************************************************
 *  Register the STAFF post type.
 *  ***************************************************
 *
 * @return void
 */
function staff_post_type() {
	$labels = array(
		'name'                  => __( 'Staff', 'textdomain' ),
		'singular_name'         => __( 'Staff Member', 'textdomain' ),
		'menu_name'             => __( 'Staff', 'textdomain' ),
		'name_admin_bar'        => __( 'Staff Member', 'textdomain' ),
		'add_new'               => __( 'Add New', 'textdomain' ),
		'add_new_item'          => __( 'Add New Staff Member', 'textdomain' ),
		'new_item'              => __( 'New Staff Member', 'textdomain' ),
		'edit_item'             => __( 'Edit Staff Member', 'textdomain' ),
		'view_item'             => __( 'View Staff Member', 'textdomain' ),
		'all_items'             => __( 'All Staff', 'textdomain' ),
		'search_items'          => __( 'Search Staff', 'textdomain' ),
		'not_found'             => __( 'No staff members found.', 'textdomain' ),
		'not_found_in_trash'    => __( 'No staff members found in Trash.', 'textdomain' ),
		'featured_image'        => __( 'Staff Member Image', 'textdomain' ),
		'set_featured_image'    => __( 'Set staff member image', 'textdomain' ),
		'remove_featured_image' => __( 'Remove staff member image', 'textdomain' ),
		'use_featured_image'    => __( 'Use as staff member image', 'textdomain' ),
	);

	$args = array(
		'labels'       => $labels,
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-groups',
		'rewrite'      => array( 'slug' => 'staff' ),
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	);

	register_post_type( 'staff', $args );
}
add_action( 'init', 'staff_post_type' );


/**
 *  ***************************************************
 *  Register the Modals post type.
 *  ***************************************************
 *
 * @return void
 */
function modales_post_type() {
	$supports = array(
		'title',
		'editor',
	);

	$labels = array(
		'name'               => __( 'Modals', 'textdomain' ),
		'singular_name'      => __( 'Modal', 'textdomain' ),
		'menu_name'          => __( 'Modals', 'textdomain' ),
		'add_new'            => __( 'Add Modal', 'textdomain' ),
		'add_new_item'       => __( 'Add New Modal', 'textdomain' ),
		'edit_item'          => __( 'Edit Modal', 'textdomain' ),
		'new_item'           => __( 'New Modal', 'textdomain' ),
		'view_item'          => __( 'View Modal', 'textdomain' ),
		'search_items'       => __( 'Search Modals', 'textdomain' ),
		'not_found'          => __( 'No modals found', 'textdomain' ),
		'not_found_in_trash' => __( 'No modals found in Trash', 'textdomain' ),
		'all_items'          => __( 'All Modals', 'textdomain' ),
	);

	$args = array(
		'supports'           => $supports,
		'labels'             => $labels,
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_menu'       => false,
		'has_archive'        => false,
		'rewrite'            => false,
		'show_in_rest'       => true,
	);

	register_post_type( 'modales', $args );
}
add_action( 'init', 'modales_post_type' );

/**
 * Register the legacy Custom Elements post type while its records are migrated.
 *
 * @return void
 */
function penkode_register_legacy_custom_elements_post_type() {
	if ( get_option( 'penkode_custom_elements_migrated' ) ) {
		return;
	}

	register_post_type(
		'custom_elements',
		array(
			'public'  => false,
			'show_ui' => false,
		)
	);
}
add_action( 'init', 'penkode_register_legacy_custom_elements_post_type', 9 );

/**
 * Migrate existing Custom Elements to Modals without changing their IDs or content.
 *
 * @return void
 */
function penkode_migrate_custom_elements_to_modales() {
	if ( get_option( 'penkode_custom_elements_migrated' ) ) {
		return;
	}

	do {
		$legacy_posts      = get_posts(
			array(
				'post_type'              => 'custom_elements',
				'post_status'            => 'any',
				'posts_per_page'         => 100,
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			)
		);
		$legacy_post_count = count( $legacy_posts );

		foreach ( $legacy_posts as $legacy_post_id ) {
			$result = wp_update_post(
				array(
					'ID'        => $legacy_post_id,
					'post_type' => 'modales',
				),
				true
			);

			if ( is_wp_error( $result ) ) {
				error_log( 'Penkode: Could not migrate Custom Element ' . absint( $legacy_post_id ) . ' to Modals. ' . $result->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
				return;
			}
		}
	} while ( 100 === $legacy_post_count );

	update_option( 'penkode_custom_elements_migrated', 1 );
}
add_action( 'init', 'penkode_migrate_custom_elements_to_modales', 20 );
