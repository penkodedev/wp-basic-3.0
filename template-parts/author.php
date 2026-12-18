<?php
/**
 * Displays the current post author's avatar, name, and biography.
 *
 * @package Penkode_Framework
 */

?>
<div class="author-container">
	<?php echo get_avatar( get_the_author_meta( 'user_email' ), '80' ); ?>
	<div class="author-name"><?php echo esc_html( get_the_author() ); ?></div>
	<div class="author-desc"><p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p></div>
</div>
