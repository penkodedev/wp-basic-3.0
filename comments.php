<?php
/**
 * The template for displaying comments.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="comments-container" id="comments">
	<h2 class="comments-main-title"><?php esc_html_e( 'Comentarios', 'letras' ); ?></h2>

	<?php if ( have_comments() ) : ?>
		<ol class="comments">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'avatar_size' => 78,
				)
			);
			?>
		</ol>
	<?php endif; ?>

	<?php if ( comments_open() ) : ?>
		<?php
		comment_form(
			array(
				'title_reply'  => __( 'Añadir comentario', 'letras' ),
				'label_submit' => __( 'Enviar comentario', 'letras' ),
			)
		);
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Los comentarios están cerrados', 'letras' ); ?></p>
	<?php endif; ?>
</section>
