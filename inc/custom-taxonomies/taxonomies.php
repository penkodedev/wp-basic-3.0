<?php
/**
 * Register custom taxonomies for theme post types.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Groups taxonomy for Modals.
 *
 * @return void
 */
function register_groups_taxonomy() {
	$labels = array(
		'name'               => __( 'Groups', 'textdomain' ),
		'singular_name'      => __( 'Group', 'textdomain' ),
		'menu_name'          => __( 'Groups', 'textdomain' ),
		'all_items'          => __( 'All Groups', 'textdomain' ),
		'edit_item'          => __( 'Edit Group', 'textdomain' ),
		'view_item'          => __( 'View Group', 'textdomain' ),
		'update_item'        => __( 'Update Group', 'textdomain' ),
		'add_new_item'       => __( 'Add New Group', 'textdomain' ),
		'new_item_name'      => __( 'New Group Name', 'textdomain' ),
		'search_items'       => __( 'Search Groups', 'textdomain' ),
		'not_found'          => __( 'No groups found', 'textdomain' ),
		'not_found_in_trash' => __( 'No groups found in Trash', 'textdomain' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'groups' ),
	);

	register_taxonomy( 'groups', 'modales', $args );
}
add_action( 'init', 'register_groups_taxonomy' );

/**
 * Register the Types taxonomy for News.
 *
 * @return void
 */
function register_types_taxonomy() {
	$labels = array(
		'name'               => __( 'Types', 'textdomain' ),
		'singular_name'      => __( 'Type', 'textdomain' ),
		'menu_name'          => __( 'Types', 'textdomain' ),
		'all_items'          => __( 'All Types', 'textdomain' ),
		'edit_item'          => __( 'Edit Type', 'textdomain' ),
		'view_item'          => __( 'View Type', 'textdomain' ),
		'update_item'        => __( 'Update Type', 'textdomain' ),
		'add_new_item'       => __( 'Add New Type', 'textdomain' ),
		'new_item_name'      => __( 'New Type Name', 'textdomain' ),
		'search_items'       => __( 'Search Types', 'textdomain' ),
		'not_found'          => __( 'No types found', 'textdomain' ),
		'not_found_in_trash' => __( 'No types found in Trash', 'textdomain' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'types' ),
	);

	register_taxonomy( 'types', 'news', $args );
}
add_action( 'init', 'register_types_taxonomy' );
