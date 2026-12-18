<?php
/**
 * Renders the mobile navigation menu and open/close controls.
 *
 * @package Penkode_Framework
 */

?>
<div id="panel-nav" class="panel-nav">
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'mainnav',
			'menu_class'     => 'mobile-nav',
		)
	);
	?>
</div>


<div class="burguer-icon">
	<a href="#panel-nav" id="open-menu">
		<div class="bar1"></div>
		<div class="bar2"></div>
		<div class="bar3"></div>
	</a>
	<a href="#" id="close-menu">
		<div class="bar1"></div>
		<div class="bar2"></div>
		<div class="bar3"></div>
	</a>
</div>
