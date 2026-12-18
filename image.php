<?php
/**
 * Template for displaying image attachments.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="page-title">
	<h1><?php echo esc_html( get_the_title() ); ?></h1>
</div>
<main id="MainContainer">
	<article id="ArticleContainer">
		<?php
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
		}

		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
		endif;
		?>
	</article>
</main>
</div>
<?php
get_footer();
