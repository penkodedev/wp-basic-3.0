<?php
/**
 * Template Name: Page Featured Image
 *
 * Displays a page with its featured image as the title background.
 *
 * @package Penkode_Framework
 */

?>

<div id="grid-one-col">
	<!-- /open grid wrapper -->
	<?php get_header(); ?>

	<?php $background_image = wp_get_attachment_image_url( get_post_thumbnail_id(), 'full' ); ?>
	<section class="page-title"
	<?php
	if ( $background_image ) :
		?>
		style="background-image: url('<?php echo esc_url( $background_image ); ?>'); background-repeat: repeat;"<?php endif; ?>>
		<h1><?php the_title(); ?></h1>
	</section>
	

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
