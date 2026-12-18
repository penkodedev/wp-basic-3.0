<?php
/**
 * The template for displaying the document head and site header.
 *
 * @package Penkode_Framework
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<?php load_theme_textdomain( 'foo' ); ?>

	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/favicon.ico' ); ?>" type="image/x-icon">
	<meta charset="<?php echo esc_attr( get_bloginfo( 'charset' ) ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
	<meta name="author" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<meta name="theme-color" content="#ffffff">

	<meta property="og:type" content="article">
	<meta property="og:title" content="<?php echo esc_attr( get_the_title() ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( wp_trim_words( get_the_excerpt(), 25 ) ); ?>">
	<meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>">
	<meta property="og:image" content="<?php echo esc_url( get_the_post_thumbnail_url() ); ?>">
	<meta property="fb:app_id" content="">

	<meta name="twitter:site" content="">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:creator" content="@your_twitter_handle">
	<meta name="twitter:title" content="<?php echo esc_attr( get_the_title() ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( wp_trim_words( get_the_excerpt(), 25 ) ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( get_the_post_thumbnail_url() ); ?>">

	<title><?php wp_title( '' ); ?></title>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<?php get_template_part( '/template-parts/grid-system' ); ?>

	<header class="grid-header" id="header-container">
		<?php
		if ( is_front_page() ) {
			get_template_part( '/template-parts/logo-container-home' );
		} else {
			get_template_part( '/template-parts/logo-container' );
		}
		?>
		<div>
			<nav>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'mainnav',
						'menu_class'     => 'main-nav',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>

			<nav><?php get_template_part( '/template-parts/mobile-nav' ); ?></nav>
		</div>
	</header>

	<div id="logo-float-container">
		<?php get_template_part( '/template-parts/nav-float' ); ?>
	</div>

	<script>
		jQuery( document ).ready( function( $ ) {
			$( 'li.has-mega-menu' ).hover(
				function() {
					$( 'body' ).addClass( 'nav-focus' );
					$( '<div class="nav-overlay"></div>' ).appendTo( 'body' );
				},
				function() {
					$( 'body' ).removeClass( 'nav-focus' );
					$( '.nav-overlay' ).remove();
				}
			);
		} );
	</script>
