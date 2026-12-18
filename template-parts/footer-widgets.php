<?php
/**
 * Displays the footer widget area.
 *
 * @package Penkode_Framework
 */

?>
<section class="footerbox-container" role="complementary" aria-label="<?php esc_attr_e( 'Footer', 'foo' ); ?>">
	<?php
	if ( function_exists( 'dynamic_sidebar' ) ) {
		dynamic_sidebar( 'Contenido Pie' );
	}
	?>
</section>
