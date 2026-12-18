<?php
/**
 * AJAX endpoint for filtering News posts.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Search News posts using the submitted filters and return rendered results.
 *
 * @return void Sends a JSON response and exits.
 */
function search_news() {
	check_ajax_referer( 'search_news', 'nonce' );

	$genre = isset( $_GET['genre'] ) && is_string( $_GET['genre'] )
		? sanitize_text_field( wp_unslash( $_GET['genre'] ) )
		: '';
	$rock  = isset( $_GET['rock'] ) && is_string( $_GET['rock'] )
		? sanitize_text_field( wp_unslash( $_GET['rock'] ) )
		: '';
	$paged = isset( $_GET['page'] ) && is_string( $_GET['page'] )
		? absint( wp_unslash( $_GET['page'] ) )
		: 1;

	$args  = array(
		'post_type'      => 'news',
		'posts_per_page' => 3,
		'paged'          => max( 1, $paged ),
		'meta_query'     => array(
			'relation' => 'AND',
			array(
				'key'     => 'genre',
				'value'   => $genre,
				'compare' => 'LIKE',
			),
			array(
				'key'     => 'rock',
				'value'   => $rock,
				'compare' => '=',
			),
		),
	);
	$query = new WP_Query( $args );

	$results = array();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post_html = '<h2>' . esc_html( get_the_title() ) . '</h2><p>' . wp_kses_post( apply_filters( 'the_content', get_the_content() ) ) . '</p>';
			$results[] = $post_html;
		}
	}

	wp_reset_postdata();
	wp_send_json_success( $results );
}
add_action( 'wp_ajax_search_news', 'search_news' );
add_action( 'wp_ajax_nopriv_search_news', 'search_news' );
