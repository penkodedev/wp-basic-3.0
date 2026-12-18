<?php
/**
 * Template Name: Page One Col Wide
 *
 * Displays page content in a wide, single-column layout.
 *
 * @package Penkode_Framework
 */

?>

<div id="grid-one-col-wide">
	<!-- /open grid wrapper -->
	<?php get_header(); ?>
	<section class="page-title"><h1><?php the_title(); ?></h1></section>

	<main id="main-container">
		<article class="news secondady primary" id="container">
			<?php
			if ( function_exists( 'yoast_breadcrumb' ) ) {
				yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' ); }
			?>
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
			endif;
			?>
		</article>
	</main>
	<?php get_footer(); ?>
</div><!-- /close grid wrapper -->
