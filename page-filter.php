<?php
/**
 * Displays a News filter form and paginated results for available News taxonomies.
 *
 * @package Penkode_Framework
 * @subpackage Templates
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$filter_taxonomies = array(
	'news_category' => __( 'News Category', 'foo' ),
	'news_location' => __( 'News Location', 'foo' ),
);
$selected_terms    = array();
$tax_query         = array(
	'relation' => 'AND',
);

// Read the selected taxonomy terms from URL query parameters.
foreach ( $filter_taxonomies as $filter_taxonomy => $label ) {
	if ( ! taxonomy_exists( $filter_taxonomy ) ) {
		continue;
	}

	$selected_slug = '';
	if ( isset( $_GET[ $filter_taxonomy ] ) && is_string( $_GET[ $filter_taxonomy ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter parameters do not perform state changes.
		$selected_slug = sanitize_title( wp_unslash( $_GET[ $filter_taxonomy ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only filter parameters do not perform state changes.
	}

	$selected_term = $selected_slug ? term_exists( $selected_slug, $filter_taxonomy ) : false;
	if ( is_array( $selected_term ) && isset( $selected_term['term_id'] ) ) {
		$selected_terms[ $filter_taxonomy ] = $selected_slug;
		$tax_query[]                        = array(
			'taxonomy' => $filter_taxonomy,
			'field'    => 'slug',
			'terms'    => $selected_slug,
		);
	}
}

// Build the News query with the selected taxonomy filters.
$current_page = max( 1, absint( get_query_var( 'paged' ) ) );
$query_args   = array(
	'post_type'      => 'news',
	'post_status'    => 'publish',
	'posts_per_page' => 10,
	'paged'          => $current_page,
);

if ( 1 < count( $tax_query ) ) {
	$query_args['tax_query'] = $tax_query;
}

$news_query = new WP_Query( $query_args );

get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">
		<?php // Display the taxonomy search form. ?>
		<form method="get" action="<?php echo esc_url( get_permalink() ); ?>">
			<?php foreach ( $filter_taxonomies as $filter_taxonomy => $label ) : ?>
				<?php if ( taxonomy_exists( $filter_taxonomy ) ) : ?>
					<?php
					$terms = get_terms(
						array(
							'taxonomy'   => $filter_taxonomy,
							'hide_empty' => false,
						)
					);
					?>
					<?php if ( ! is_wp_error( $terms ) ) : ?>
						<label for="<?php echo esc_attr( $filter_taxonomy ); ?>"><?php echo esc_html( $label ); ?>:</label>
						<select id="<?php echo esc_attr( $filter_taxonomy ); ?>" name="<?php echo esc_attr( $filter_taxonomy ); ?>">
							<option value=""><?php esc_html_e( '-- Select --', 'foo' ); ?></option>
							<?php foreach ( $terms as $filter_term ) : ?>
								<option value="<?php echo esc_attr( $filter_term->slug ); ?>" <?php selected( isset( $selected_terms[ $filter_taxonomy ] ) ? $selected_terms[ $filter_taxonomy ] : '', $filter_term->slug ); ?>>
									<?php echo esc_html( $filter_term->name ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					<?php endif; ?>
				<?php endif; ?>
			<?php endforeach; ?>

			<input type="submit" value="<?php esc_attr_e( 'Search', 'foo' ); ?>" />
		</form>

		<?php // Display the filtered News posts. ?>
		<?php if ( $news_query->have_posts() ) : ?>
			<section class="post-grid">
				<?php
				while ( $news_query->have_posts() ) :
					$news_query->the_post();
					?>
					<article class="post-col">
						<h2>
							<a href="<?php echo esc_url( get_permalink() ); ?>">
								<?php echo esc_html( get_the_title() ); ?>
							</a>
						</h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 23 ) ); ?></p>
					</article>
				<?php endwhile; ?>
			</section>

			<?php
			// Display pagination links for the custom query.
			$pagination = paginate_links(
				array(
					'current'  => $current_page,
					'total'    => $news_query->max_num_pages,
					'add_args' => $selected_terms,
				)
			);

			if ( $pagination ) :
				?>
				<nav class="pagination" aria-label="<?php esc_attr_e( 'News pagination', 'foo' ); ?>">
					<?php echo wp_kses_post( $pagination ); ?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<p><?php esc_html_e( 'No news found.', 'foo' ); ?></p>
		<?php endif; ?>

		<?php
		wp_reset_postdata();
		echo wp_kses_post( do_shortcode( '[wpb_childpages]' ) );
		?>
	</main>
</div>

<?php
get_footer();
