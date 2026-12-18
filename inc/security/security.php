<?php
/**
 * Applies login, dashboard, media, and content security hardening.
 * This module also removes selected WordPress response headers and disables XML-RPC.
 * Login security measures are also implemented in the /js folder and login.php template.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 *  ***************************************************
 *  Protect the administration area and the default login endpoint.
 *  ***************************************************
 */

/**
 * Return the custom login page URL.
 *
 * @param string $login_url Default login URL.
 * @param string $redirect  Redirect destination.
 * @return string
 */
function custom_login_page( $login_url, $redirect ) {
	unset( $login_url, $redirect );

	return home_url( '/login' ); // Change this path if necessary.
}
add_filter( 'login_url', 'custom_login_page', 10, 2 );

/**
 * Redirect logged-out visitors away from the default login and admin pages.
 * Keep password recovery and public admin endpoints available.
 *
 * @return void
 */
function protect_wp_login() {
	if ( is_user_logged_in() || ! isset( $_SERVER['REQUEST_URI'] ) || ! is_string( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}

	$request_uri  = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );
	$request_path = wp_parse_url( $request_uri, PHP_URL_PATH );

	if ( ! is_string( $request_path ) ) {
		return;
	}

	$is_login_request   = 'wp-login.php' === basename( $request_path );
	$is_admin_request   = 'wp-admin' === basename( untrailingslashit( $request_path ) ) || false !== strpos( $request_path, '/wp-admin/' );
	$is_public_endpoint = in_array( basename( $request_path ), array( 'admin-ajax.php', 'admin-post.php' ), true );
	// Query parameters only select WordPress core recovery screens; no state changes happen here.
	$login_action = '';
	if ( isset( $_GET['action'] ) && is_string( $_GET['action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing
		$login_action = sanitize_key( wp_unslash( $_GET['action'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing -- Read-only routing for WordPress core recovery screens.
	}

	$check_email_status = '';
	if ( isset( $_GET['checkemail'] ) && is_string( $_GET['checkemail'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing
		$check_email_status = sanitize_key( wp_unslash( $_GET['checkemail'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.NonceVerification.Missing -- Read-only routing for the core recovery confirmation screen.
	}
	$is_recovery_action = in_array( $login_action, array( 'lostpassword', 'retrievepassword', 'rp', 'resetpass' ), true ) || 'confirm' === $check_email_status;

	if ( ( $is_login_request && ! $is_recovery_action ) || ( $is_admin_request && ! $is_public_endpoint ) ) {
		wp_safe_redirect( home_url( '/login' ) );
		exit;
	}
}
add_action( 'init', 'protect_wp_login' );

/**
 * Redirect visitors to the custom login page after logging out.
 *
 * @return void
 */
function custom_logout_redirect() {
	wp_safe_redirect( home_url( '/login' ) );
	exit;
}
add_action( 'wp_logout', 'custom_logout_redirect' );


/**
 *  ***************************************************
 *  Restrict dashboard access for users who cannot publish posts.
 *  ***************************************************
 */

/**
 * Redirect users without publishing permissions away from the dashboard.
 *
 * @return void
 */
function dashboard_redirect() {
	if ( is_admin() && ! wp_doing_ajax() && ! current_user_can( 'publish_posts' ) ) {
		wp_safe_redirect( home_url() );
		exit;
	}
}
add_action( 'init', 'dashboard_redirect' );


/**
 *  ***************************************************
 *  Restrict plugin and theme modifications to administrators.
 *  ***************************************************
 */

/**
 * Prevent non-administrators from changing plugins and themes.
 *
 * Additional roles can be allowed by changing the administrator role check.
 *
 * @param array  $caps    Capability mapping.
 * @param string $cap     Requested capability.
 * @param int    $user_id User ID.
 * @param array  $args    Additional capability arguments.
 * @return array
 */
function restrict_non_admin_plugin_theme_modifications( $caps, $cap, $user_id, $args ) {
	unset( $args );

	$restricted_caps = array(
		'activate_plugins',
		'deactivate_plugins',
		'edit_plugins',
		'update_plugins',
		'edit_themes',
		'update_themes',
		'install_plugins',
		'delete_plugins',
	);

	if ( in_array( $cap, $restricted_caps, true ) ) {
		$user = get_userdata( $user_id );

		if ( ! $user || ! in_array( 'administrator', $user->roles, true ) ) {
			$caps[] = 'do_not_allow';
		}
	}

	return $caps;
}
add_filter( 'map_meta_cap', 'restrict_non_admin_plugin_theme_modifications', 10, 4 );


/**
 *  ***************************************************
 *  Disable unfiltered HTML when the site owner enables this setting.
 *  ***************************************************
 */

// phpcs:disable Squiz.PHP.CommentedOutCode.Found, Squiz.Commenting.InlineComment.InvalidEndChar
// define( 'DISALLOW_UNFILTERED_HTML', true );
// phpcs:enable Squiz.PHP.CommentedOutCode.Found, Squiz.Commenting.InlineComment.InvalidEndChar

/**
 *  ***************************************************
 *  Remove the X-Pingback response header.
 *  ***************************************************
 */
add_filter(
	'pings_open',
	function ( $open ) {
		unset( $open );

		return false;
	}
);


/**
 *  ***************************************************
 *  Remove the recent comments widget stylesheet.
 *  ***************************************************
 */

/**
 * Remove the inline style added by the Recent Comments widget.
 *
 * @return void
 */
function remove_recent_comments_style() {
	global $wp_widget_factory;

	if ( isset( $wp_widget_factory->widgets['WP_Widget_Recent_Comments'] ) ) {
		remove_action( 'wp_head', array( $wp_widget_factory->widgets['WP_Widget_Recent_Comments'], 'recent_comments_style' ) );
	}
}
add_action( 'widgets_init', 'remove_recent_comments_style' );


/**
 *  ***************************************************
 *  Prevent directory browsing in the uploads directory.
 *  ***************************************************
 *
 * If directory listings remain visible, configure the web server directly.
 * The .htaccess directives below may be used where Apache allows them:
 *
 * # Disable directory browsing.
 * Options -Indexes
 */

/**
 * Create an index file in the uploads directory to prevent directory listings.
 *
 * @return void
 */
function disable_directory_browsing() {
	$uploads_dir = wp_get_upload_dir();
	$index_file  = trailingslashit( $uploads_dir['basedir'] ) . 'index.php';

	if ( ! function_exists( 'WP_Filesystem' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}

	if ( ! WP_Filesystem() ) {
		return;
	}

	global $wp_filesystem;

	if ( ! $wp_filesystem || $wp_filesystem->exists( $index_file ) ) {
		return;
	}

	$wp_filesystem->put_contents( $index_file, '<?php // Silence is golden.', FS_CHMOD_FILE );
}
add_action( 'admin_init', 'disable_directory_browsing' );
add_action( 'template_redirect', 'disable_directory_browsing' );


/**
 *  ***************************************************
 *  Remove unnecessary discovery links and metadata from the document head.
 *  ***************************************************
 */
add_action(
	'init',
	function () {
		// Remove post and comment feed links.
		remove_action( 'wp_head', 'feed_links', 2 );

		// Remove post category feed links.
		remove_action( 'wp_head', 'feed_links_extra', 3 );

		// Remove the Really Simple Discovery service endpoint link.
		remove_action( 'wp_head', 'rsd_link' );

		// Remove the Windows Live Writer manifest link.
		remove_action( 'wp_head', 'wlwmanifest_link' );

		// Remove the WordPress version generator.
		remove_action( 'wp_head', 'wp_generator' );

		// Remove the start link.
		remove_action( 'wp_head', 'start_post_rel_link' );

		// Remove the index link.
		remove_action( 'wp_head', 'index_rel_link' );

		// Remove the parent post link.
		remove_action( 'wp_head', 'parent_post_rel_link', 10, 0 );

		// Remove relational links for adjacent posts.
		remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0 );

		// Remove relational links for adjacent posts.
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

		// Remove REST API links.
		remove_action( 'wp_head', 'rest_output_link_wp_head' );

		// Remove the REST API Link header.
		remove_action( 'template_redirect', 'rest_output_link_header', 11, 0 );

		// Remove the shortlink Link header.
		remove_action( 'template_redirect', 'wp_shortlink_header', 11, 0 );
	}
);


/**
 *  ***************************************************
 *  Keep the optional wp-embed.js removal snippet available for later use.
 *  ***************************************************
 */

/**
 * If you need to call content from other websites, uncomment this code.
 */
// phpcs:disable
// add_action( 'wp_footer', function() {
// 	wp_deregister_script( 'wp-embed' );
// } );
// phpcs:enable


/**
 *  ***************************************************
 *  Disable XML-RPC when the site does not require it.
 *  ***************************************************
 */
add_filter(
	'xmlrpc_enabled',
	function ( $enabled ) {
		unset( $enabled );

		return false;
	}
);


/**
 *  ***************************************************
 *  Limit the number of saved post revisions.
 *  ***************************************************
 */
if ( ! defined( 'WP_POST_REVISIONS' ) ) {
	define( 'WP_POST_REVISIONS', 3 );
}


/**
 *  ***************************************************
 *  Disable comments and pingbacks on existing and new posts.
 *  ***************************************************
 */

/**
 * Close comments and pingbacks for existing posts without updating the database.
 *
 * @param bool $open    Whether comments or pingbacks are open.
 * @param int  $post_id Post ID.
 * @return bool
 */
function disable_comments_and_pingbacks_on_existing_posts( $open, $post_id ) {
	unset( $post_id );

	return false;
}
// Apply the restrictions to existing posts.
add_filter( 'comments_open', 'disable_comments_and_pingbacks_on_existing_posts', 20, 2 );
add_filter( 'pings_open', 'disable_comments_and_pingbacks_on_existing_posts', 20, 2 );

/**
 * Disable comments and pingbacks when creating or updating a post.
 *
 * @param array $data    Post data.
 * @param array $postarr Post array.
 * @return array
 */
function disable_comments_and_pingbacks_on_new_posts( $data, $postarr ) {
	unset( $postarr );

	$data['comment_status'] = 'closed';
	$data['ping_status']    = 'closed';

	return $data;
}
add_filter( 'wp_insert_post_data', 'disable_comments_and_pingbacks_on_new_posts', 10, 2 );
