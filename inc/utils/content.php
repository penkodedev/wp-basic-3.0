<?php
/**
 * Customizes archive titles and search pagination and provides excerpt formatting.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 *  ***************************************************
 *  Return the category name without the default archive title prefix.
 *  ***************************************************
 *
 * @param string $title Archive title.
 * @return string
 */
function prefix_category_title( $title ) {
	if ( is_category() ) {
		$title = single_cat_title( '', false );
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'prefix_category_title' );


/**
 *  ***************************************************
 *  Return the post type archive name without the default title prefix.
 *  ***************************************************
 *
 * @param string $title Archive title.
 * @return string
 */
function archive_title_remove_prefix( $title ) {
	if ( is_post_type_archive() ) {
		$title = post_type_archive_title( '', false );
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'archive_title_remove_prefix' );


/**
 *  ***************************************************
 *  Limit front-end search queries to ten posts per page.
 *  ***************************************************
 *
 * @param WP_Query $query WordPress query instance.
 * @return WP_Query
 */
function change_wp_search_size( $query ) {
	if ( $query->is_search ) {
		$query->query_vars['posts_per_page'] = 10;
	}

	return $query;
}
add_filter( 'pre_get_posts', 'change_wp_search_size' );


/**
 *  ***************************************************
 *  Return an excerpt limited to the requested number of words.
 *  ***************************************************
 *
 * @param int $limit Maximum number of words.
 * @return string
 */
function excerpt( $limit ) {
	$excerpt = explode( ' ', get_the_excerpt(), $limit );

	if ( count( $excerpt ) >= $limit ) {
		array_pop( $excerpt );
		$excerpt = implode( ' ', $excerpt ) . '...';
	} else {
		$excerpt = implode( ' ', $excerpt );
	}

	return preg_replace( '`\\[[^\\]]*\\]`', '', $excerpt );
}
