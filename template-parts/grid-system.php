<?php
/**
 * Selects the outer CSS grid for the current page or post template.
 *
 * @package Penkode_Framework
 */

$container_id = '';

$current_template = get_page_template_slug();

if ( get_query_var( 'api_post_id' ) ) {
	$container_id = 'grid-two-col';
} elseif ( is_front_page() ) {
	$container_id = 'home-full-col';
} elseif ( is_home( 'blog' ) ) {
	$container_id = 'grid-one-col'; // For the blog page.
} elseif ( is_singular( 'product' ) ) {
	$container_id = 'grid-single-product'; // For single product pages.
} elseif ( is_single() ) {
	$container_id = 'grid-two-col'; // For single post templates.
} elseif ( is_singular( 'news' ) && 'single-news.php' === $current_template ) {
	$container_id = 'grid-one-col'; // For single News post templates. Use "singular" for custom posts.
} elseif ( is_page( 'Advanced Search' ) && 'page-search-advanced.php' === $current_template ) {
	$container_id = 'grid-two-col';
} elseif ( is_page( 'Sidebar Page' ) && 'page-sidebar.php' === $current_template ) {
	$container_id = 'grid-two-col';
} elseif ( is_page( 'login' ) && 'login.php' === $current_template ) {
	$container_id = 'grid-login';
} elseif ( is_archive() ) {
	$container_id = 'grid-one-col'; // For archive pages.
} elseif ( is_page() && 'page.php' === $current_template ) {
	$container_id = 'grid-one-col';
} else { // Fallback default for other pages.
	$container_id = 'grid-one-col-wide';
}

// Output the opening div with the container ID.
echo '<div id="' . esc_attr( $container_id ) . '">';
// Now you can start your header.
