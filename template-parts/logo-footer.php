<?php
/**
 * Displays the footer logo and links it to the site homepage.
 *
 * @package Penkode_Framework
 */

?>
<figure class="logo-footer">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name' ) . ' | ' . get_bloginfo( 'description' ) ); ?>">
		<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo-panambi.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" />
	</a>
</figure>
