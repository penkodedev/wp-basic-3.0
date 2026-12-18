<?php
/**
 * Template Name: Page Sidebar
 * Template for displaying a page with a sidebar.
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
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
	</div>
</section>

<aside class="grid-aside">
	<?php get_sidebar(); ?>
</aside>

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
		endif;
		?>
	</article>
</main>
<?php
get_footer();
