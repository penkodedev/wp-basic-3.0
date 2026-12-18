<?php
/**
 * Custom login page template.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$max_attempts  = 3;
$delay_seconds = 25;

// This only preserves the existing logged-in notice behavior; no submitted data is processed here.
if ( is_user_logged_in() && ! isset( $_POST['log'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
	wp_safe_redirect( admin_url() );
	exit;
}

$error_message  = '';
$login_attempts = (int) get_transient( 'login_attempts' );

if ( ! is_user_logged_in() ) {
	if ( $login_attempts >= $max_attempts ) {
		$last_login_attempt = (int) get_transient( 'last_login_attempt' );
		$remaining_time     = $last_login_attempt + $delay_seconds - time();

		if ( $remaining_time > 0 ) {
			$error_message = sprintf(
				/* translators: %d: Number of seconds until the login form is available again. */
				__( 'Too many failed attempts. Please try again after <strong><span id="remaining-time">%d</span> seconds</strong>.', 'foo' ),
				absint( $remaining_time )
			);
		} else {
			delete_transient( 'login_attempts' );
			delete_transient( 'last_login_attempt' );
			$login_attempts = 0;
		}
	} elseif (
		isset( $_POST['log'], $_POST['pwd'], $_POST['penkode_login_nonce'] )
		&& is_string( $_POST['log'] )
		&& is_string( $_POST['pwd'] )
		&& is_string( $_POST['penkode_login_nonce'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['penkode_login_nonce'] ) ), 'penkode_login' )
	) {
		$login_data = array(
			'user_login'    => sanitize_user( wp_unslash( $_POST['log'] ) ),
			// Do not sanitize passwords: changing their contents would prevent authentication.
			'user_password' => wp_unslash( $_POST['pwd'] ), // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Passwords must remain unchanged for authentication.
			'remember'      => isset( $_POST['rememberme'] ) && is_string( $_POST['rememberme'] ) && 'forever' === sanitize_text_field( wp_unslash( $_POST['rememberme'] ) ),
		);

		$user = wp_signon( $login_data );

		if ( is_wp_error( $user ) ) {
			$error_codes = $user->get_error_codes();

			if ( in_array( 'invalid_username', $error_codes, true ) ) {
				$error_message = __( 'The username entered is invalid.', 'foo' );
			} elseif ( in_array( 'incorrect_password', $error_codes, true ) ) {
				$error_message = __( 'The entered password is incorrect.', 'foo' );
			}

			++$login_attempts;
			set_transient( 'login_attempts', $login_attempts, $delay_seconds );
			set_transient( 'last_login_attempt', time(), $delay_seconds );
		} else {
			wp_safe_redirect( admin_url() );
			exit;
		}
	} elseif ( isset( $_POST['log'] ) || isset( $_POST['pwd'] ) ) {
		$error_message = __( 'The login request could not be verified. Please try again.', 'foo' );
	}
}

get_header();
?>

<?php if ( is_user_logged_in() ) : ?>
	<div class="info-login">
		<?php
		esc_html_e( 'You are already connected to the system, use one of the links below for the desired action.', 'foo' );
		echo '<br />';
		wp_loginout( home_url() );
		echo ' | ';
		wp_register( '', '' );
		?>
	</div>
<?php else : ?>
	<main class="grid-main animate fadeIn" id="main-container">
		<div class="login-container">
			<?php get_template_part( '/template-parts/logo-container' ); ?>

			<form id="loginform" action="<?php echo esc_url( get_permalink() ); ?>" method="post">
				<?php wp_nonce_field( 'penkode_login', 'penkode_login_nonce' ); ?>
				<?php if ( $error_message ) : ?>
					<div id="error-message" class="login-error alert alert-warning">
						<?php
						echo wp_kses(
							$error_message,
							array(
								'strong' => array(),
								'span'   => array( 'id' => array() ),
							)
						);
						?>
					</div>
				<?php endif; ?>

				<?php if ( $login_attempts > 0 ) : ?>
					<div class="login-message alert alert-warning">
						<?php
						printf(
							/* translators: %d: Number of login attempts remaining. */
							esc_html__( 'You have %d attempts remaining before the first unsuccessful attempt.', 'foo' ),
							absint( $max_attempts - $login_attempts )
						);
						?>
					</div>
				<?php endif; ?>

				<p><input type="text" placeholder="<?php esc_attr_e( 'Username', 'foo' ); ?>" name="log" id="user_login" class="input" value="" size="20" autocapitalize="off" /></p>
				<p><input type="password" placeholder="<?php esc_attr_e( 'Password', 'foo' ); ?>" name="pwd" id="user_pass" class="input" value="" size="20" /></p>

				<div class="login-options-container">
					<p class="remember-me">
						<input name="rememberme" type="checkbox" id="rememberme" value="forever" />
						<label for="rememberme"><?php esc_html_e( 'Remember Me', 'foo' ); ?></label>
					</p>

					<p class="show-pass">
						<a
							href="#"
							aria-controls="user_pass"
							aria-pressed="false"
							data-show-label="<?php echo esc_attr__( 'Show Password', 'foo' ); ?>"
							data-hide-label="<?php echo esc_attr__( 'Hide Password', 'foo' ); ?>"
						><?php esc_html_e( 'Show Password', 'foo' ); ?></a>
					</p>
					<span class="opt-sep">|</span>
					<p class="remind-pass"><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Forgot Password', 'foo' ); ?></a></p>
				</div>

				<p class="submit">
					<input type="submit" name="wp-submit" id="wp-submit" class="button button-primary button-large" value="<?php esc_attr_e( 'Login', 'foo' ); ?>" />
				</p>
			</form>
		</div>
	</main>
<?php endif; ?>

<?php
get_footer();
