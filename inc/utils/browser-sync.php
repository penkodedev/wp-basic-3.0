<?php
/**
 * Loads the BrowserSync client on local frontend pages for.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue the local BrowserSync client without exposing it in production or wp-admin.
 *
 * @return void
 */
function penkode_enqueue_browser_sync_client() {
	if ( 'local' !== wp_get_environment_type() || is_admin() ) {
		return;
	}

	$site_host = wp_parse_url( home_url(), PHP_URL_HOST );

	if ( ! $site_host ) {
		return;
	}

	wp_enqueue_script(
		'penkode-browser-sync',
		'https://' . $site_host . ':4000/browser-sync/browser-sync-client.js',
		array(),
		'3.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'penkode_enqueue_browser_sync_client' );
