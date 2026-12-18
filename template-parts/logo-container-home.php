<?php
/**
 * Displays the homepage logo.
 *
 * @package Penkode_Framework
 */

?>
<figure id="logo-container" ><a href="<?php echo esc_url( get_bloginfo( 'url' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> | <?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
<img class="logo-image-home" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/framework-logo-white.png" /></a></figure>
