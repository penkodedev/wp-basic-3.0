<?php
/**
 * The template for displaying pages.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="page-title">
	<div class="page-title-container">
		<h1><?php echo esc_html( get_the_title( get_queried_object_id() ) ); ?></h1>
	</div>
</section>

<main class="grid-main animate fadeIn" id="main-container">
	<?php
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
	}
	?>

	<article class="grid-article">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
		else :
			?>
			<p><?php esc_html_e( 'Lo sentimos, no hay contenido disponible.', 'foo' ); ?></p>
		<?php endif; ?>
	</article>
</main>

<?php
get_footer();
