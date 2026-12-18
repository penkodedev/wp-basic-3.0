<?php
/**
 * Template Name: Index Full Width
 *
 * Displays the homepage using a full-width grid layout.
 *
 * @package Penkode_Framework
 */

?>

<div id="home-full-col">
	<!-- /open grid wrapper -->
	<?php get_header(); ?>
			<div class="slider full-slider">
			<?php echo do_shortcode( '[smartslider3 alias="homeslider"]' ); ?>
		</div>
	<main>

		<article>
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
