<?php
/**
 * Dashboard and block editor customizations.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * ***************************************************
 * Disable the block editor fullscreen mode by default.
 * ***************************************************
 *
 * @return void
 */
function disable_editor_fullscreen_by_default() {
	$script = "jQuery( window ).load(function() { const isFullscreenMode = wp.data.select( 'core/edit-post' ).isFeatureActive( 'fullscreenMode' );
	if ( isFullscreenMode ) { wp.data.dispatch( 'core/edit-post' ).toggleFeature( 'fullscreenMode' ); } });";
	wp_add_inline_script( 'wp-blocks', $script );
}
add_action( 'enqueue_block_editor_assets', 'disable_editor_fullscreen_by_default' );


/**
 * ***************************************************
 * Hide update notices for selected plugins.
 * ***************************************************
 *
 * @param object|false $value Plugin update transient.
 * @return object|false
 */
function remove_update_notifications( $value ) {
	if ( isset( $value ) && is_object( $value ) ) {
		unset( $value->response['smart-slider-3/nextend-smart-slider3-pro.php'] );
		unset( $value->response['akismet/akismet.php'] );
	}

	return $value;
}
add_filter( 'site_transient_update_plugins', 'remove_update_notifications' );


/**
 * ***************************************************
 * Remove the Comments menu from the admin dashboard.
 * ***************************************************
 *
 * @return void
 */
function remove_menus() {
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'remove_menus' );



// phpcs:disable
/*
 * TODO: Revisit hiding dashboard menus by user role before enabling this.
 *
 * function remove_dashboard_menus() {
 *     $menu_items = array(
 *         'index.php' => array( 'administrator' ),
 *         'edit.php' => array( 'administrator' ),
 *         'edit.php?post_type=portfolio' => array( 'administrator' ),
 *         'edit.php?post_type=page' => array( 'administrator' ),
 *         'themes.php' => array( 'administrator' ),
 *         'plugins.php' => array( 'administrator' ),
 *         'tools.php' => array( 'administrator' ),
 *         'options-general.php' => array( 'administrator', 'editor', 'author' ),
 *     );
 *
 *     $current_user = wp_get_current_user();
 *     $user_roles = $current_user->roles;
 *
 *     foreach ( $menu_items as $menu_slug => $allowed_roles ) {
 *         if ( array_intersect( $user_roles, $allowed_roles ) ) {
 *             remove_menu_page( $menu_slug );
 *         }
 *     }
 * }
 * add_action( 'admin_menu', 'remove_dashboard_menus' );
 */
// phpcs:enable
