<?php
/**
 * Template for displaying 404 pages (not found).
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="grid-main" id="main-container">
	<article class="grid-article">
		<h1><?php esc_html_e( 'ERROR 404', 'foo' ); ?></h1>
		<p><?php esc_html_e( 'Al parecer este contenido no existe en nuestra Web. Intente el menú en la barra superior.', 'foo' ); ?></p>
		<p>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Volver al inicio?', 'foo' ); ?>
			</a>
		</p>
	</article>
</main>
<?php
get_footer();
