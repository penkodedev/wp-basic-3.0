<?php
/**
 * Template Name: Página Início
 *
 * Displays the homepage using a two-column grid layout.
 *
 * @package Penkode_Framework
 */

?>

<div id="home-two-col"><!-- /open grid wrapper -->
	<?php get_header(); ?>
	<aside>
	<?php
	if ( is_front_page() ) {
		get_template_part( '/template-parts/logo-container' );
		get_template_part( '/template-parts/social' );
	}
	?>
	</aside>
	<main>
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
		endif;
		?>
	</main>
	<?php get_footer(); ?>
</div><!-- /close grid wrapper -->
