<?php
/**
 * Registers the News author field and City address field with Google Maps.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Render the News author custom field.
 *  ***************************************************
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function news_author_meta_callback( $post ) {
	wp_nonce_field( 'save_news_custom_fields', 'news_author_nonce' );
	$news_author = get_post_meta( $post->ID, 'news_author', true );
	?>
	<label for="news_author_field"><?php esc_html_e( 'Author Name', 'foo' ); ?></label>
	<input type="text" id="news_author_field" name="news_author_field" value="<?php echo esc_attr( $news_author ); ?>" size="25" />
	<?php
}

/**
 *  ***************************************************
 *  Save the News author custom field.
 *  ***************************************************
 *
 * @param int $post_id Current post ID.
 * @return void
 */
function save_news_custom_fields( $post_id ) {
	if ( ! isset( $_POST['news_author_nonce'] ) || ! is_string( $_POST['news_author_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['news_author_nonce'] ) ), 'save_news_custom_fields' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['news_author_field'] ) && is_string( $_POST['news_author_field'] ) ) {
		update_post_meta( $post_id, 'news_author', sanitize_text_field( wp_unslash( $_POST['news_author_field'] ) ) );
	}
}
add_action( 'save_post_news', 'save_news_custom_fields' );

add_action( 'add_meta_boxes_cities', 'city_meta_box' );

/**
 *  ***************************************************
 *  Register the Google Maps information meta box for Cities.
 *  ***************************************************
 *
 * @return void
 */
function city_meta_box() {
	add_meta_box(
		'city_google_info',
		__( 'Google Information', 'foo' ),
		'city_google_info_callback',
		'cities',
		'normal',
		'high'
	);
}

/**
 *  ***************************************************
 *  Render the City address field and map.
 *  ***************************************************
 *
 * @param WP_Post $post Current post object.
 * @return void
 */
function city_google_info_callback( $post ) {
	wp_nonce_field( 'save_city_google_info', 'city_google_info_nonce' );
	?>
	<label for="city_address"><?php esc_html_e( 'City Address:', 'foo' ); ?></label>
	<input type="text" id="city_address" name="city_address" style="width: 100%;" value="<?php echo esc_attr( get_post_meta( $post->ID, 'city_address', true ) ); ?>">
	<button type="button" id="get_map"><?php esc_html_e( 'Get Map', 'foo' ); ?></button>
	<div id="map_canvas" style="width: 100%; height: 300px;"></div>
	<script>
		jQuery( document ).ready( function( $ ) {
			var input = document.getElementById( 'city_address' );
			var mapCanvas = document.getElementById( 'map_canvas' );
			var getMapButton = document.getElementById( 'get_map' );

			if ( ! input || ! mapCanvas || ! getMapButton || ! window.google || ! google.maps ) {
				return;
			}

			var mapOptions = {
				center: new google.maps.LatLng( 0, 0 ),
				zoom: 2,
				mapTypeId: google.maps.MapTypeId.ROADMAP
			};

			var map = new google.maps.Map( mapCanvas, mapOptions );
			var marker = new google.maps.Marker( {
				position: mapOptions.center,
				map: map,
				draggable: true
			} );
			var autocomplete = new google.maps.places.Autocomplete( input, { types: [ 'geocode' ] } );

			autocomplete.bindTo( 'bounds', map );
			autocomplete.addListener( 'place_changed', function() {
				var place = autocomplete.getPlace();

				if ( ! place.geometry ) {
					console.error( 'Place details not available for input: ' + input.value );
					return;
				}

				if ( place.geometry.viewport ) {
					map.fitBounds( place.geometry.viewport );
				} else {
					map.setCenter( place.geometry.location );
					map.setZoom( 17 );
				}

				marker.setPosition( place.geometry.location );
			} );

			getMapButton.addEventListener( 'click', function() {
				var address = input.value;

				if ( address !== '' ) {
					var geocoder = new google.maps.Geocoder();
					geocoder.geocode( { address: address }, function( results, status ) {
						if ( status === 'OK' && results[0] ) {
							var location = results[0].geometry.location;
							map.setCenter( location );
							marker.setPosition( location );
						} else {
							console.error( 'Geocode was not successful for the following reason: ' + status );
						}
					} );
				}
			} );
		} );
	</script>
	<?php
}

/**
 *  ***************************************************
 *  Enqueue Google Maps on City editor screens when an API key is configured.
 *  ***************************************************
 *
 * Define PENKODE_GOOGLE_MAPS_API_KEY in wp-config.php with a referrer-restricted key.
 *
 * @param string $hook_suffix Current admin page hook.
 * @return void
 */
function enqueue_google_maps( $hook_suffix ) {
	$screen = get_current_screen();

	if (
		! defined( 'PENKODE_GOOGLE_MAPS_API_KEY' )
		|| ! PENKODE_GOOGLE_MAPS_API_KEY
		|| ! $screen
		|| 'cities' !== $screen->post_type
		|| ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true )
	) {
		return;
	}

	$maps_url = add_query_arg(
		array(
			'key'       => PENKODE_GOOGLE_MAPS_API_KEY,
			'libraries' => 'places',
		),
		'https://maps.googleapis.com/maps/api/js'
	);

	$theme_version = wp_get_theme()->get( 'Version' );
	wp_enqueue_script( 'google-maps', esc_url_raw( $maps_url ), array(), $theme_version, true );
}
add_action( 'admin_enqueue_scripts', 'enqueue_google_maps' );

/**
 *  ***************************************************
 *  Save the City address field.
 *  ***************************************************
 *
 * @param int $post_id Current post ID.
 * @return void
 */
function save_city_google_info( $post_id ) {
	if ( ! isset( $_POST['city_google_info_nonce'] ) || ! is_string( $_POST['city_google_info_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['city_google_info_nonce'] ) ), 'save_city_google_info' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['city_address'] ) && is_string( $_POST['city_address'] ) ) {
		update_post_meta( $post_id, 'city_address', sanitize_text_field( wp_unslash( $_POST['city_address'] ) ) );
	}
}
add_action( 'save_post_cities', 'save_city_google_info' );
