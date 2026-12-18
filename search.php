<?php
/**
 * Displays search results with titles, dates, URLs, excerpts, and pagination.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<h1 class="page-title"><?php esc_html_e( 'Resultados de la búsqueda', 'foo' ); ?></h1>

<main class="grid-main animate fadeIn" id="main-container">
	<article class="news secondady primary" id="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<div class="search-box">
					<p class="search-link">
						<a href="<?php echo esc_url( get_permalink() ); ?>" rel="bookmark"><?php echo esc_html( get_the_title() ); ?></a>
					</p>
					<p class="search-date"><?php echo esc_html( get_the_time( 'j/F/Y' ) ); ?></p>
					<p class="search-url"><?php echo esc_url( home_url( '/' ) ); ?></p>
					<p class="search-excerpt"><?php echo esc_html( excerpt( 29 ) ); ?></p>
				</div>
			<?php endwhile; ?>
		<?php else : ?>
			<p class="no-post-msj">
				<?php esc_html_e( 'Lo sentimos, ninguna entrada coincide con tus criterios de búsqueda. Utilice el menú de la parte superior para navegar por nuestra web.', 'foo' ); ?>
			</p>
		<?php endif; ?>

		<nav class="pagination" aria-label="<?php esc_attr_e( 'Search results pages', 'foo' ); ?>">
			<?php echo wp_kses_post( (string) paginate_links() ); ?>
		</nav>
	</article>
</main>

<?php
get_footer();
