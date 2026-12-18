<?php
/**
 * Adds WebP to the allowed upload MIME types and recognizes valid WebP images.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'mime_types',
	function ( $existing_mimes ) {
		$existing_mimes['webp'] = 'image/webp';
		return $existing_mimes;
	}
);

add_filter(
	'file_is_displayable_image',
	function ( $result, $path ) {
		if ( $result ) {
			return $result;
		}

		$image_size = wp_getimagesize( $path );

		return is_array( $image_size ) && isset( $image_size[2] ) && IMAGETYPE_WEBP === $image_size[2];
	},
	10,
	2
);
