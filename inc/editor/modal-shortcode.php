<?php
/**
 * Registers a shortcode that displays product filters inside a modal dialog.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Render the product filter modal shortcode.
 *  ***************************************************
 *
 * @return string Modal markup and product filter output.
 */
function my_custom_shortcode() {
	ob_start();
	?>
	<span id="modal-open"></span>
	<div id="modal-window" class="modal">
		<div class="modal-content animate fadeInRight">
			<span class="modal-close">&times;</span>
			<?php echo do_shortcode( '[wcpf_filters id="242"]' ); ?>
		</div>
	</div>

	<script>
		var modal = document.getElementById( 'modal-window' );
		var btn = document.getElementById( 'modal-open' );
		var span = document.getElementsByClassName( 'modal-close' )[0];

		btn.onclick = function() {
			modal.style.display = 'block';
		};

		span.onclick = function() {
			modal.style.display = 'none';
		};

		window.onclick = function( event ) {
			if ( event.target == modal ) {
				modal.style.display = 'none';
			}
		};
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'my_modal_shortcode', 'my_custom_shortcode' );
