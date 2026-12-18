<?php
/**
 * Registers WooCommerce theme support, product category filters, and shop layout settings.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 *  ***************************************************
 *  Enable WooCommerce support for the theme.
 *  ***************************************************
 *
 * @return void
 */
function mytheme_add_woocommerce_support() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support' );


/**
 *  ***************************************************
 *  Render the WooCommerce product category dropdown shortcode.
 *  ***************************************************
 *
 * @param array $atts Shortcode attributes.
 * @return string Product category dropdown and its navigation script.
 */
function woo_product_categories_dropdown( $atts ) {
	if ( ! function_exists( 'wc_product_dropdown_categories' ) ) {
		return '';
	}

	$atts = shortcode_atts(
		array(
			'hierarchical' => '0',
			'hide_empty'   => '0',
			'show_count'   => '0',
			'depth'        => '2',
			'orderby'      => 'order',
		),
		$atts,
		'product_categories_dropdown'
	);

	$atts['hierarchical'] = '1' === $atts['hierarchical'] ? 1 : 0;
	$atts['hide_empty']   = '1' === $atts['hide_empty'] ? 1 : 0;
	$atts['show_count']   = '1' === $atts['show_count'] ? 1 : 0;
	$atts['depth']        = absint( $atts['depth'] );
	$atts['orderby']      = sanitize_key( $atts['orderby'] );

	ob_start();

	wc_product_dropdown_categories(
		apply_filters(
			'woocommerce_product_categories_shortcode_dropdown_args',
			array(
				'depth'              => $atts['depth'],
				'hierarchical'       => $atts['hierarchical'],
				'hide_empty'         => $atts['hide_empty'],
				'orderby'            => $atts['orderby'],
				'show_uncategorized' => 0,
				'show_count'         => $atts['show_count'],
			)
		)
	);

	$category_url = wp_json_encode( home_url( '/' ) );
	?>
	<script>
		jQuery( function( $ ) {
			var productCatDropdown = $( '.dropdown_product_cat' );

			productCatDropdown.on( 'change', function() {
				var categoryId = $( this ).val();

				if ( categoryId ) {
					window.location.href = <?php echo esc_js( $category_url ); ?> + '?product_cat=' + encodeURIComponent( categoryId );
				}
			} );
		} );
	</script>
	<?php

	return ob_get_clean();
}
add_shortcode( 'product_categories_dropdown', 'woo_product_categories_dropdown' );


/**
 *  ***************************************************
 *  Set the number of columns displayed in WooCommerce product loops.
 *  ***************************************************
 *
 * @return int
 */
function custom_shop_columns() {
	return 4;
}
add_filter( 'loop_shop_columns', 'custom_shop_columns', 999 );


/**
 *  ***************************************************
 *  Register the custom WooCommerce product thumbnail size.
 *  ***************************************************
 *
 * @return void
 */
function custom_product_thumbnail_size() {
	add_image_size( 'custom-product-thumbnail', 100, 100, true );
}
add_action( 'after_setup_theme', 'custom_product_thumbnail_size' );
