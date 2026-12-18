<?php
/**
 * Displays a single post with the theme sidebar, author, and navigation.
 *
 * @package Penkode_Framework
 */

ob_start();
get_header(); // Calls the WordPress header.

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

<section class="page-title">
	<h1>
	<?php
		// Get the post type.
		$current_post_type = get_post_type();

		// Pluralize the post type name.
		$pluralized_post_type = $current_post_type . 's'; // This assumes that adding "s" to the end is enough for pluralization.

		// Capitalize the first letter.
		$capitalized_post_type = ucfirst( $pluralized_post_type );

		// Print the result.
		echo esc_html( $capitalized_post_type );
	?>
	</h1>
</section>


<aside class="grid-aside">
	<?php get_sidebar(); ?>
</aside>

<main class="grid-main animate fadeIn" id="main-container">
	<article class="grid-article">
		<?php
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
		}
		?>
		<div class="time"><?php the_time( 'j/F/Y' ); ?></div>

		<h1><?php the_title(); ?></h1>
		<figure class="post-image"></figure>
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<?php the_content(); ?>
				<?php
			endwhile;
		endif;
		?>

	</article>
	<?php get_template_part( '/template-parts/author' ); ?>


	<nav id="nav-single">
		<div class="pag-previous"><?php previous_post_link( '%link', __( '&laquo; Anterior', 'foo' ) ); ?></div>
		<div class="pag-next"><?php next_post_link( '%link', __( 'Siguiente &raquo;', 'foo' ) ); ?></div>
	</nav>
</main>

<?php
get_footer();
