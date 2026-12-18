<?php
/**
 * Displays the advanced News search form and its AJAX results container.
 *
 * @package Penkode_Framework
 * @subpackage Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$genres = get_terms(
	array(
		'taxonomy'   => 'genre',
		'hide_empty' => false,
	)
);

get_header();
?>

<section class="page-title">
	<div class="page-title-container">
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
	</div>
</section>

<main class="grid-main animate fadeIn" id="main-container">
	<article class="grid-article">
		<form id="news-search-form">
			<?php wp_nonce_field( 'search_news', 'nonce', false ); ?>

			<label for="genre-select"><?php esc_html_e( 'Genre', 'foo' ); ?></label>
			<select name="genre" id="genre-select">
				<option value=""><?php esc_html_e( 'All Genres', 'foo' ); ?></option>
				<?php if ( ! is_wp_error( $genres ) ) : ?>
					<?php foreach ( $genres as $genre ) : ?>
						<option value="<?php echo esc_attr( $genre->slug ); ?>">
							<?php echo esc_html( $genre->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>

			<label for="rock-filter">
				<input type="checkbox" name="rock" id="rock-filter" value="1" />
				<?php esc_html_e( 'Rock', 'foo' ); ?>
			</label>

			<button type="submit"><?php esc_html_e( 'Search', 'foo' ); ?></button>
		</form>

		<div id="news-results-container" aria-live="polite">
			<div id="news-results"></div>
			<div id="loading-spinner" style="display: none;" aria-hidden="true"></div>
			<p id="news-search-error" role="alert" hidden><?php esc_html_e( 'The search could not be completed. Please try again.', 'foo' ); ?></p>
		</div>
	</article>
</main>

<script>
jQuery( function( $ ) {
	var searchForm = $( '#news-search-form' );
	var resultsContainer = $( '#news-results' );
	var loadingSpinner = $( '#loading-spinner' );
	var errorMessage = $( '#news-search-error' );
	var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;

	function loadNewsResults() {
		errorMessage.prop( 'hidden', true );
		loadingSpinner.show();
		resultsContainer.empty();

		$.ajax( {
			type: 'GET',
			url: ajaxUrl,
			data: searchForm.serialize() + '&action=search_news',
			dataType: 'json'
		} )
			.done( function( response ) {
				if ( response.success && Array.isArray( response.data ) ) {
					resultsContainer.html( response.data.join( '' ) );
					return;
				}

				errorMessage.prop( 'hidden', false );
			} )
			.fail( function() {
				errorMessage.prop( 'hidden', false );
			} )
			.always( function() {
				loadingSpinner.hide();
			} );
	}

	searchForm.on( 'submit', function( event ) {
		event.preventDefault();
		loadNewsResults();
	} );

	$( '#genre-select' ).on( 'change', loadNewsResults );
} );
</script>

<?php
get_footer();
