<?php
/**
 * User dashboard columns and post management tools.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * ***************************************************
 * Record the user's latest login and increment their login count.
 * ***************************************************
 *
 * @param string  $user_login User login name.
 * @param WP_User $user       User object.
 * @return void
 */
function record_last_login_and_count( $user_login, $user ) {
	update_user_meta( $user->ID, 'last_login', current_time( 'mysql' ) );
	$login_count = (int) get_user_meta( $user->ID, 'login_count', true );
	update_user_meta( $user->ID, 'login_count', $login_count + 1 );
}
add_action( 'wp_login', 'record_last_login_and_count', 10, 2 );


/**
 * ***************************************************
 * Add custom columns to the user table.
 * ***************************************************
 *
 * @param array $columns Existing user table columns.
 * @return array
 */
function modify_user_columns( $columns ) {
	$columns['last_login']  = __( 'Last Login', 'foo' );
	$columns['login_count'] = __( 'Login Count', 'foo' );
	return $columns;
}
add_filter( 'manage_users_columns', 'modify_user_columns' );


/**
 * ***************************************************
 * Render custom user table column values.
 * ***************************************************
 *
 * @param string $value       Existing column value.
 * @param string $column_name Column name.
 * @param int    $user_id     User ID.
 * @return string
 */
function display_custom_user_columns( $value, $column_name, $user_id ) {
	if ( 'last_login' === $column_name ) {
		$last_login = get_user_meta( $user_id, 'last_login', true );
		$value      = $last_login ? wp_date( 'd/m/Y H:i:s', strtotime( $last_login ) ) : __( 'Never', 'foo' );
		return esc_html( $value );
	}

	if ( 'login_count' === $column_name ) {
		$login_count = get_user_meta( $user_id, 'login_count', true );
		return esc_html( '' !== $login_count ? $login_count : __( '0', 'foo' ) );
	}

	return $value;
}
add_action( 'manage_users_custom_column', 'display_custom_user_columns', 10, 3 );


/**
 * ***************************************************
 * Mark custom user table columns as sortable.
 * ***************************************************
 *
 * @param array $columns Existing sortable columns.
 * @return array
 */
function make_columns_sortable( $columns ) {
	$columns['last_login']  = 'last_login';
	$columns['login_count'] = 'login_count';
	return $columns;
}
add_filter( 'manage_users_sortable_columns', 'make_columns_sortable' );


/**
 * ***************************************************
 * Apply the requested sort order to custom user table columns.
 * ***************************************************
 *
 * @param WP_User_Query $query User query.
 * @return void
 */
function sort_custom_user_columns( $query ) {
	if ( ! is_admin() ) {
		return;
	}

	$orderby = $query->get( 'orderby' );

	if ( 'last_login' === $orderby ) {
		$query->set( 'meta_key', 'last_login' );
		$query->set( 'orderby', 'meta_value' );
	} elseif ( 'login_count' === $orderby ) {
		$query->set( 'meta_key', 'login_count' );
		$query->set( 'orderby', 'meta_value_num' );
	}
}
add_action( 'pre_get_users', 'sort_custom_user_columns' );


/**
 * ***************************************************
 * Add the duplicate action to supported post types.
 * ***************************************************
 *
 * @param array   $actions Row actions.
 * @param WP_Post $post    Current post.
 * @return array
 */
function duplicate_post_link( $actions, $post ) {
	if ( current_user_can( 'edit_posts' ) && post_type_supports( $post->post_type, 'editor' ) ) {
		$actions['duplicate'] = '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=duplicate_post&post=' . $post->ID ), 'duplicate-post_' . $post->ID ) ) . '" title="Duplicate this item" rel="permalink">Duplicate</a>';
	}

	return $actions;
}


/**
 * ***************************************************
 * Handle a request to duplicate a post.
 * ***************************************************
 *
 * @return void
 */
function duplicate_post_action() {
	if ( ! isset( $_GET['post'], $_GET['action'] ) || ! is_string( $_GET['post'] ) || ! is_string( $_GET['action'] ) ) {
		return;
	}

	$action  = sanitize_key( wp_unslash( $_GET['action'] ) );
	$post_id = absint( wp_unslash( $_GET['post'] ) );

	if ( 'duplicate_post' !== $action ) {
		return;
	}

	if ( ! $post_id ) {
		wp_die( esc_html__( 'Invalid post ID.', 'foo' ) );
	}

	check_admin_referer( 'duplicate-post_' . $post_id );

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'You are not allowed to duplicate this post.', 'foo' ) );
	}

	$new_post_id = duplicate_post( $post_id );

	if ( is_wp_error( $new_post_id ) ) {
		wp_die( esc_html__( 'Error duplicating the post.', 'foo' ) );
	}

	wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new_post_id ) );
	exit;
}


/**
 * ***************************************************
 * Create a duplicate of a post and its metadata.
 * ***************************************************
 *
 * @param int $post_id Post ID to duplicate.
 * @return int|WP_Error New post ID or an error.
 */
function duplicate_post( $post_id ) {
	$post = get_post( $post_id );

	if ( isset( $post ) && null !== $post ) {
		$args = array(
			'post_title'   => $post->post_title,
			'post_content' => $post->post_content,
			'post_excerpt' => $post->post_excerpt,
			'post_status'  => $post->post_status,
			'post_type'    => $post->post_type,
			'post_author'  => get_current_user_id(),
		);

		$new_post_id = wp_insert_post( $args, true );

		if ( ! is_wp_error( $new_post_id ) && $new_post_id ) {
			$post_meta = get_post_custom( $post_id );

			foreach ( $post_meta as $key => $value ) {
				if ( '_edit_lock' !== $key && '_edit_last' !== $key ) {
					foreach ( $value as $meta_value ) {
						add_post_meta( $new_post_id, $key, maybe_unserialize( $meta_value ) );
					}
				}
			}

			return $new_post_id;
		}
	}

	return new WP_Error( 'duplicate-error', 'Could not duplicate the post.' );
}

add_filter( 'page_row_actions', 'duplicate_post_link', 10, 2 );
add_filter( 'post_row_actions', 'duplicate_post_link', 10, 2 );
add_action( 'admin_init', 'duplicate_post_action' );


/**
 * ***************************************************
 * Add public custom post type counts to the dashboard At a Glance widget.
 * ***************************************************
 *
 * @param array $items Existing dashboard items.
 * @return array
 */
function add_custom_post_types_to_at_a_glance( $items ) {
	$custom_post_types = get_post_types(
		array(
			'public'   => true,
			'_builtin' => false,
		),
		'objects'
	);

	foreach ( $custom_post_types as $post_type ) {
		$num_posts = wp_count_posts( $post_type->name );
		$num       = number_format_i18n( $num_posts->publish );
		$text      = 1 === (int) $num_posts->publish ? $post_type->labels->singular_name : $post_type->labels->name;
		$items[]   = sprintf(
			'<a class="%1$s-count" href="%2$s">%3$s %4$s</a>',
			esc_attr( $post_type->name ),
			esc_url( add_query_arg( 'post_type', $post_type->name, admin_url( 'edit.php' ) ) ),
			esc_html( $num ),
			esc_html( $text )
		);
	}

	return $items;
}
add_filter( 'dashboard_glance_items', 'add_custom_post_types_to_at_a_glance' );
