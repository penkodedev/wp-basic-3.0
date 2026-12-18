<?php
/**
 * Renders the site's modal dialogs.
 *
 * @package Penkode_Framework
 */

?>
<!-- Modal 1 -->
<div id="myModal" class="modal">
	<div class="modal-content">
		<div class="close"><span class="close-icon">&times;</span></div>
		<iframe src="https://www.penkode.com/" style="width: 100%; height: 100%;" frameborder="0"></iframe>
	</div>
</div>

<!-- Modal 2 -->
<div id="myModal2" class="modal">
	<div class="modal-content">
		<div class="close"><span class="close-icon">&times;</span></div>
		
		<?php echo do_shortcode( '[modales id="695"]' ); ?>

	</div>
</div>
