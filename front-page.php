<?php
/**
 * Front page template.
 *
 * Displays the front-page content.
 *
 * @package Penkode_Framework
 */

/*
 * Template Name: Index Full Width
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); // Calls the WordPress header.

// Include the home slider on the front page.
if ( is_front_page() ) {
	get_template_part( 'template-parts/home-slider' );
}
?>

<main class="grid-main animate fadeIn" id="main-container">
	<section class="section-01">
		<article id="article">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
			endif;
			?>
		</article>
	</section>

	<section class="section-03">
		<article id="article">
			<!-- Content for section-03 can be added here. -->
		</article>
	</section>
</main>

<?php
get_footer();