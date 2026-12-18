<?php
/**
 * Template Name: Lost Password
 *
 * Displays the password recovery form and delegates requests to WordPress core.
 *
 * WordPress handles reset keys, email delivery, validation, and generic responses.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="grid-main animate fadeIn" id="main-container">
	<div class="login-container">
		<?php get_template_part( '/template-parts/logo-container' ); ?>

		<form id="lostpasswordform" action="<?php echo esc_url( wp_lostpassword_url() ); ?>" method="post">
			<p>
				<label for="user_login"><?php esc_html_e( 'Username or Email Address', 'foo' ); ?></label>
				<input type="text" name="user_login" id="user_login" class="input" value="" size="20" autocapitalize="off" autocomplete="username" required />
			</p>
			<p class="submit">
				<input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" value="<?php esc_attr_e( 'Get New Password', 'foo' ); ?>" />
			</p>
		</form>
	</div>
</main>

<?php
get_footer();
