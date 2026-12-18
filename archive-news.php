<?php
/**
 * Archive template for the News post type.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

	<section class="page-title">
		<h1><?php echo esc_html( get_the_archive_title() ); ?></h1>
	</section>

	<main class="grid-main animate fadeIn" id="main-container">
		<?php
		if ( function_exists( 'yoast_breadcrumb' ) ) {
			yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
		}
		?>

		<section class="post-grid animate fadeIn one">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					?>
					<div class="post-col" id="grid-col-3" data-aos="zoom-in">
						<div class="grid-item" data-aos="zoom-in">
							<figure>
								<a title="<?php the_title_attribute(); ?>" href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'large' ); ?>
								</a>
							</figure>
							<div class="grid-item-content">
								<h5><?php the_title(); ?></h5>
								<time class="time"><?php echo esc_html( get_the_date( 'j/F/Y' ) ); ?></time>
								<p class="grid-item-excerpt"><?php echo esc_html( excerpt( 23 ) ); ?></p>
								<a class="button" href="<?php the_permalink(); ?>"><?php esc_html_e( 'leer más', 'foo' ); ?></a>
							</div>
						</div>
					</div>
					<?php
				endwhile;
			else :
				?>
				<p class="no-post-msj"><?php esc_html_e( 'Lo sentimos, ninguna entrada coincide con tus criterios de búsqueda. Utilize el menú de la parte superior para navegar por nuestra web.', 'foo' ); ?></p>
			<?php endif; ?>
		</section>

		<nav class="pagination">
			<?php echo wp_kses_post( (string) paginate_links() ); ?>
		</nav>

	</main>
<?php
get_footer();
