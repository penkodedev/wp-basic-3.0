<?php
/**
 * Template Name: Single API Post
 *
 * Displays one post fetched from the Paul Ramalho site's WordPress REST API.
 *
 * This page template expects the post ID in the api_post_id query variable.
 *
 * @package Penkode_Framework
 * @subpackage Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$api_post_id       = absint( get_query_var( 'api_post_id' ) );
$post_data         = null;
$api_error_message = '';

if ( $api_post_id ) {
	$api_url  = add_query_arg(
		'_embed',
		'1',
		'https://www.pauloramalho.com/wp-json/wp/v2/posts/' . $api_post_id
	);
	$response = wp_safe_remote_get(
		$api_url,
		array(
			'timeout' => 3,
		)
	);

	if ( is_wp_error( $response ) ) {
		$api_error_message = __( 'The post could not be retrieved at this time.', 'foo' );
	} elseif ( 200 !== wp_remote_retrieve_response_code( $response ) ) {
		$api_error_message = __( 'The requested post could not be found.', 'foo' );
	} else {
		$post_data = json_decode( wp_remote_retrieve_body( $response ) );

		if (
			JSON_ERROR_NONE !== json_last_error()
			|| ! is_object( $post_data )
			|| ! isset( $post_data->title->rendered, $post_data->content->rendered, $post_data->date )
		) {
			$post_data         = null;
			$api_error_message = __( 'The API returned an invalid response.', 'foo' );
		}
	}
} else {
	$api_error_message = __( 'A post ID was not provided.', 'foo' );
}

get_header();
?>

<?php if ( $post_data ) : ?>
	<?php
	$title_text    = html_entity_decode( $post_data->title->rendered, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$remote_author = isset( $post_data->_embedded->author[0] )
		? $post_data->_embedded->author[0]
		: null;
	?>
	<section class="page-title">
		<h1><?php echo esc_html( $title_text ); ?></h1>
	</section>

	<aside class="grid-aside">
		<?php get_sidebar(); ?>
	</aside>

	<main class="grid-main animate fadeIn" id="main-container">
		<article class="grid-article">
			<?php
			if ( function_exists( 'yoast_breadcrumb' ) ) {
				yoast_breadcrumb( '<p id="breadcrumbs">', '</p>' );
			}
			?>

			<div class="time">
				<?php echo esc_html( wp_date( 'j/F/Y', strtotime( $post_data->date ) ) ); ?>
			</div>

			<h1><?php echo esc_html( $title_text ); ?></h1>

			<figure class="post-image"></figure>

			<div class="api-post-content">
				<?php echo wp_kses_post( $post_data->content->rendered ); ?>
			</div>
		</article>

		<?php if ( $remote_author && isset( $remote_author->name ) ) : ?>
			<div class="author-container">
				<?php if ( isset( $remote_author->avatar_urls->{'96'} ) ) : ?>
					<img
						src="<?php echo esc_url( $remote_author->avatar_urls->{'96'} ); ?>"
						alt="<?php echo esc_attr( $remote_author->name ); ?>"
						width="80"
						height="80"
					/>
				<?php endif; ?>
				<div class="author-name"><?php echo esc_html( $remote_author->name ); ?></div>
				<?php if ( ! empty( $remote_author->description ) ) : ?>
					<div class="author-desc">
						<p><?php echo esc_html( $remote_author->description ); ?></p>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</main>
<?php else : ?>
	<main class="grid-main animate fadeIn" id="main-container">
		<p><?php echo esc_html( $api_error_message ); ?></p>
	</main>
<?php endif; ?>

<?php
get_footer();
