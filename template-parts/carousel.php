<?php
/**
 * Renders a post-type carousel using the theme's existing Flickity card markup.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slide = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'post_type'       => 'post',
		'autoplay'        => '1',
		'loop'            => '1',
		'navigation'      => '1',
		'pagination'      => '1',
		'full_width'      => '0',
		'speed'           => 5000,
		'slides_per_view' => 3,
	)
);

$carousel_page   = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
$slides_per_view = min( 8, max( 1, absint( $slide['slides_per_view'] ) ) );
$cell_width      = sprintf(
	'calc((100%% - %1$dpx) / %2$d)',
	( $slides_per_view - 1 ) * 40,
	$slides_per_view
);
$custom_query    = new WP_Query(
	array(
		'post_type'     => sanitize_key( $slide['post_type'] ),
		'post_status'   => 'publish',
		'has_archive'   => true,
		'orderby'       => 'date',
		'order'         => 'DESC',
		'paged'         => $carousel_page,
		'no_found_rows' => true,
	)
);
?>
<div
	class="posts-carousel"
	data-autoplay="<?php echo esc_attr( $slide['autoplay'] ); ?>"
	data-speed="<?php echo esc_attr( (string) absint( $slide['speed'] ) ); ?>"
	data-loop="<?php echo esc_attr( $slide['loop'] ); ?>"
	data-navigation="<?php echo esc_attr( $slide['navigation'] ); ?>"
	data-pagination="<?php echo esc_attr( $slide['pagination'] ); ?>"
	data-full-width="<?php echo esc_attr( $slide['full_width'] ); ?>"
	data-slides-per-view="<?php echo esc_attr( (string) absint( $slide['slides_per_view'] ) ); ?>"
>
	<?php
	if ( $custom_query->have_posts() ) :
		while ( $custom_query->have_posts() ) :
			$custom_query->the_post();
			?>
			<div class="carousel-cell" style="box-sizing: border-box; width: <?php echo esc_attr( $cell_width ); ?>;">
				<figure>
					<a title="<?php the_title_attribute(); ?>" href="<?php the_permalink(); ?>">
						<?php
						the_post_thumbnail(
							'medium',
							array(
								'style' => 'max-width: 100%; height: auto;',
							)
						);
						?>
					</a>
				</figure>
				<div class="card-content">
					<a href="<?php the_permalink(); ?>" class="article-title"><?php the_title( '<h4>', '</h4>' ); ?></a>
				</div>
				<p class="grid-item-excerpt" style="max-width:400px">
					<?php echo esc_html( excerpt( 28 ) ); ?>
				</p>
				<time class="time">
					<?php the_time( 'j/F/Y' ); ?>
				</time>
			</div>
			<?php
		endwhile;
	endif;
	wp_reset_postdata();
	?>
</div>
