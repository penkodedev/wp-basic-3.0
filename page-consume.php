<?php
/**
 * Template Name: Consumer Page
 *
 * Lists posts from the photographer site and renders selected posts locally.
 *
 * @package Penkode_Framework
 * @subpackage Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$api_post_id = isset( $_GET['api_post_id'] ) && is_string( $_GET['api_post_id'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only route to a remote post.
	? absint( wp_unslash( $_GET['api_post_id'] ) ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only route to a remote post.
	: 0;

if ( $api_post_id ) {
	set_query_var( 'api_post_id', $api_post_id );
	require get_theme_file_path( 'single-api-post.php' );
	exit;
}

get_header();
?>

<div id="preloader" aria-hidden="true">
	<img
		src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/loader.gif' ); ?>"
		alt=""
		class="loader-logo"
	/>
</div>

<section class="page-title">
	<div class="page-title-container">
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
	</div>
</section>

<main class="grid-main animate fadeIn" id="main-container">
	<?php
	if ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
	}
	?>

	<article class="grid-article">
		<?php
		while ( have_posts() ) {
			the_post();
			the_content();
		}
		?>
	</article>

	<section class="post-grid" id="api-posts" aria-live="polite">
		<!-- Remote API posts are rendered here. -->
	</section>
</main>

<?php
get_footer();
?>

<script>
jQuery( function( $ ) {
	var postsContainer = $( '#api-posts' );
	var preloader = $( '#preloader' );
	var localPostUrl = <?php echo wp_json_encode( get_permalink() ); ?>;
	var fallbackImageUrl = <?php echo wp_json_encode( get_template_directory_uri() . '/assets/images/no-image2.png' ); ?>;

	preloader.show();

	$.ajax( {
		url: 'https://www.pauloramalho.com/wp-json/wp/v2/posts?per_page=12&_embed',
		type: 'GET',
		dataType: 'json'
	} )
		.done( function( posts ) {
			if ( ! Array.isArray( posts ) || ! posts.length ) {
				postsContainer.append( $( '<p>' ).text( 'Ninguna entrada disponible' ) );
				return;
			}

			posts.forEach( function( post ) {
				if ( ! Number.isInteger( post.id ) || post.id < 1 ) {
					return;
				}

				var postUrl = new URL( localPostUrl, window.location.origin );
				var renderedTitle = post.title && post.title.rendered ? post.title.rendered : '';
				var title = new DOMParser().parseFromString( renderedTitle, 'text/html' ).body.textContent || '';
				var excerpt = post.excerpt && post.excerpt.rendered ? post.excerpt.rendered : '';
				var excerptText = new DOMParser().parseFromString( excerpt, 'text/html' ).body.textContent || '';
				var imageUrl = '';
				var card = $( '<div>' ).addClass( 'post-col' ).attr( 'id', 'grid-col-3' ).attr( 'data-aos', 'zoom-in' );
				var gridItem = $( '<div>' ).addClass( 'grid-item' );
				var figure = $( '<figure>' );
				var imageLink = $( '<a>' );
				var image = $( '<img>' );
				var content = $( '<div>' ).addClass( 'grid-item-content' );
				var titleElement = $( '<h5>' ).text( title );
				var excerptElement = $( '<p>' ).addClass( 'grid-item-excerpt' ).text( excerptText.split( /\s+/ ).slice( 0, 32 ).join( ' ' ) + '...' );
				var button = $( '<a>' ).addClass( 'button' ).text( 'ver más' );

				postUrl.searchParams.set( 'api_post_id', post.id );

				if (
					post._embedded
					&& post._embedded['wp:featuredmedia']
					&& post._embedded['wp:featuredmedia'][0]
					&& post._embedded['wp:featuredmedia'][0].media_details
					&& post._embedded['wp:featuredmedia'][0].media_details.sizes
					&& post._embedded['wp:featuredmedia'][0].media_details.sizes.medium
				) {
					imageUrl = post._embedded['wp:featuredmedia'][0].media_details.sizes.medium.source_url;
				}

				if ( ! imageUrl && post.content && post.content.rendered ) {
					var postContent = new DOMParser().parseFromString( post.content.rendered, 'text/html' );
					var firstContentImage = postContent.querySelector( 'img[src]' );

					if ( firstContentImage ) {
						var contentImageUrl = new URL( firstContentImage.getAttribute( 'src' ), window.location.origin );

						if ( 'https:' === contentImageUrl.protocol ) {
							imageUrl = contentImageUrl.href;
						}
					}
				}

				imageUrl = imageUrl || fallbackImageUrl;
				imageLink.attr( 'href', postUrl.href ).attr( 'title', title );
				image.attr( 'src', imageUrl ).attr( 'alt', title );
				imageLink.append( image );
				figure.append( imageLink );
				button.attr( 'href', postUrl.href );
				content.append( titleElement, excerptElement, button );
				gridItem.append( figure, content );
				card.append( gridItem );
				postsContainer.append( card );
			} );
		} )
		.fail( function() {
			postsContainer.append( $( '<p>' ).text( 'Error al cargar las entradas. Por favor, intenta nuevamente más tarde.' ) );
		} )
		.always( function() {
			preloader.hide();
		} );
} );
</script>

<style>
#preloader {
	display: block;
	position: absolute;
	top: 100px;
	left: 0;
	width: 100%;
	height: 100%;
	/* Previously used to give the preloader a translucent background. */
	/* background-color: rgba(255, 255, 255, 0.9); */
	z-index: 9999;
}

.loader-logo {
	width: 360px;
	height: auto;
	position: absolute;
	top: 50%;
	left: 50%;
	filter: grayscale(100%); /* Keep the loader image grayscale. */
	transform: translate(-50%, -50%);
	animation: fade 1.5s ease-in-out infinite;
}

@keyframes fade {
	0%,
	100% {
		opacity: 1;
	}

	50% {
		opacity: 0.5;
	}
}
</style>
