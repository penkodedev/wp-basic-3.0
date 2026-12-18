<?php
/**
 * The template for displaying the footer.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="grid-footer" id="footer">
	<section class="footer-content">
		<section class="footer-widgets">
			<?php get_template_part( 'template-parts/footer-widgets' ); ?>
		</section>

		<section class="footer-social"></section>

		<nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footernav',
					'menu_class'     => 'nav-footer',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<section class="copyright">
			<p>
				<small>
					<?php
					echo esc_html( get_bloginfo( 'name' ) );
					echo esc_html( ' | Copyright 2019/' . wp_date( 'Y' ) . ' © - ' );
					esc_html_e( 'Derechos de autor reservados.', 'foo' );
					?>
				</small>
			</p>
		</section>
	</section>
</footer>

<?php wp_footer(); ?>

<div class="back-to-top"></div>

<?php get_template_part( 'template-parts/modals' ); ?>

</body>
</html>
