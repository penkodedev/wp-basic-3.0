<?php
/**
 * Displays the theme's primary sidebar widget area.
 *
 * @package Penkode_Framework
 */

?>
<aside class="sidebar animate fadeInRight" role="complementary">
	<?php
	if ( function_exists( 'dynamic_sidebar' ) ) {
		dynamic_sidebar( 'Sidebar 01' );
	}
	?>
</aside>
