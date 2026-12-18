<?php
/**
 * Registers and renders configurable Flickity carousels in Theme Settings.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the default carousel configuration used for a new installation.
 *
 * @return array
 */
function penkode_get_default_slides() {
	return array(
		1 => array(
			'title'           => __( 'Posts Carousel', 'textdomain' ),
			'post_type'       => 'post',
			'autoplay'        => '1',
			'loop'            => '1',
			'navigation'      => '1',
			'pagination'      => '1',
			'full_width'      => '0',
			'speed'           => 5000,
			'slides_per_view' => 3,
		),
	);
}

/**
 * Get saved carousel configurations, falling back to one posts carousel.
 *
 * @return array
 */
function penkode_get_slides() {
	$slides = get_option( 'penkode_slides', penkode_get_default_slides() );

	return is_array( $slides ) ? $slides : array();
}

/**
 * Register and sanitize carousel settings.
 *
 * @return void
 */
function penkode_register_slides_setting() {
	register_setting(
		'penkode_slides_settings',
		'penkode_slides',
		array(
			'type'              => 'array',
			'default'           => penkode_get_default_slides(),
			'sanitize_callback' => 'penkode_sanitize_slides',
		)
	);
}
add_action( 'admin_init', 'penkode_register_slides_setting' );

/**
 * Sanitize saved carousel configurations.
 *
 * @param mixed $value Submitted configurations.
 * @return array
 */
function penkode_sanitize_slides( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}

	$allowed_post_types = get_post_types(
		array(
			'public'  => true,
			'show_ui' => true,
		),
		'names'
	);
	unset( $allowed_post_types['attachment'] );
	$slides = array();

	foreach ( $value as $key => $slide ) {
		if ( ! is_array( $slide ) ) {
			continue;
		}

		$slide_id  = absint( $key );
		$post_type = isset( $slide['post_type'] ) ? sanitize_key( $slide['post_type'] ) : 'post';

		if ( ! $slide_id || ! in_array( $post_type, $allowed_post_types, true ) ) {
			continue;
		}

		$slides[ $slide_id ] = array(
			'title'           => isset( $slide['title'] ) ? sanitize_text_field( $slide['title'] ) : '',
			'post_type'       => $post_type,
			'autoplay'        => empty( $slide['autoplay'] ) ? '0' : '1',
			'loop'            => empty( $slide['loop'] ) ? '0' : '1',
			'navigation'      => empty( $slide['navigation'] ) ? '0' : '1',
			'pagination'      => empty( $slide['pagination'] ) ? '0' : '1',
			'full_width'      => empty( $slide['full_width'] ) ? '0' : '1',
			'speed'           => min( 60000, max( 1000, absint( isset( $slide['speed'] ) ? $slide['speed'] : 5000 ) ) ),
			'slides_per_view' => min( 8, max( 1, absint( isset( $slide['slides_per_view'] ) ? $slide['slides_per_view'] : 3 ) ) ),
		);
	}

	return $slides;
}

/**
 * Register one instance shortcode for each saved carousel.
 *
 * @return void
 */
function penkode_register_slides_shortcodes() {
	foreach ( penkode_get_slides() as $slide_id => $slide ) {
		$slide_id = absint( $slide_id );

		if ( ! $slide_id || ! is_array( $slide ) ) {
			continue;
		}

		add_shortcode(
			'slides_' . $slide_id,
			static function () use ( $slide ) {
				return penkode_render_carousel( $slide );
			}
		);
	}
}
add_action( 'init', 'penkode_register_slides_shortcodes', 20 );

/**
 * Render the Slides tab with editable carousel configurations.
 *
 * @return void
 */
function penkode_render_slides_settings_tab() {
	$slides     = penkode_get_slides();
	$post_types = get_post_types(
		array(
			'public'  => true,
			'show_ui' => true,
		),
		'objects'
	);
	unset( $post_types['attachment'] );
	?>
	<form action="options.php" method="post" id="penkode-slides-settings">
		<?php settings_fields( 'penkode_slides_settings' ); ?>
		<h2><?php esc_html_e( 'Slides', 'textdomain' ); ?></h2>
		<p><?php esc_html_e( 'Create a carousel from any public post type. Add its shortcode to a Shortcode block in Gutenberg.', 'textdomain' ); ?></p>
		<div id="penkode-slides-list">
			<?php foreach ( $slides as $slide_id => $slide ) : ?>
				<?php penkode_render_slide_settings_row( absint( $slide_id ), $slide, $post_types ); ?>
			<?php endforeach; ?>
		</div>
		<p><button type="button" class="button" id="penkode-add-slide"><?php esc_html_e( 'Add Carousel', 'textdomain' ); ?></button></p>
		<?php submit_button(); ?>
	</form>

	<template id="penkode-slide-settings-template">
		<?php
		penkode_render_slide_settings_row(
			'__ID__',
			array(
				'title'           => '',
				'post_type'       => 'post',
				'autoplay'        => '1',
				'loop'            => '1',
				'navigation'      => '1',
				'pagination'      => '1',
				'full_width'      => '0',
				'speed'           => 5000,
				'slides_per_view' => 3,
			),
			$post_types
		);
		?>
	</template>

	<script>
		jQuery(function ($) {
			var nextSlideId = <?php echo esc_js( (string) ( empty( $slides ) ? 1 : max( array_map( 'absint', array_keys( $slides ) ) ) + 1 ) ); ?>;
			var template = document.getElementById('penkode-slide-settings-template');

			$('#penkode-add-slide').on('click', function () {
				var markup = template.innerHTML.replace(/__ID__/g, nextSlideId);
				$('#penkode-slides-list').append(markup);
				nextSlideId++;
			});

			$(document).on('click', '.penkode-remove-slide', function () {
				$(this).closest('.penkode-slide-settings').remove();
			});

			$(document).on('input', '.penkode-slide-title', function () {
				var title = $(this).val() || '<?php echo esc_js( __( 'Carousel', 'textdomain' ) ); ?>';
				var slideId = $(this).closest('.penkode-slide-settings').data('slide-id');
				$(this).closest('.penkode-slide-settings').find('.penkode-slide-shortcode').text('[slides_' + slideId + '] - ' + title);
			});
		});
	</script>
	<?php
}

/**
 * Render one carousel configuration row in Theme Settings.
 *
 * @param int|string $slide_id  Carousel ID.
 * @param array      $slide     Carousel configuration.
 * @param array      $post_types Available public post types.
 * @return void
 */
function penkode_render_slide_settings_row( $slide_id, $slide, $post_types ) {
	$slide_id = (string) $slide_id;
	$defaults = array(
		'title'           => '',
		'post_type'       => 'post',
		'autoplay'        => '1',
		'loop'            => '1',
		'navigation'      => '1',
		'pagination'      => '1',
		'full_width'      => '0',
		'speed'           => 5000,
		'slides_per_view' => 3,
	);
	$slide    = wp_parse_args( $slide, $defaults );
	?>
	<fieldset class="postbox penkode-slide-settings" data-slide-id="<?php echo esc_attr( $slide_id ); ?>">
		<legend class="screen-reader-text"><?php esc_html_e( 'Carousel settings', 'textdomain' ); ?></legend>
		<div class="inside">
			<h3>
				<span class="penkode-slide-shortcode"><?php echo esc_html( '[slides_' . $slide_id . '] - ' . ( $slide['title'] ? $slide['title'] : __( 'Carousel', 'textdomain' ) ) ); ?></span>
				<button type="button" class="button-link-delete penkode-remove-slide"><?php esc_html_e( 'Remove', 'textdomain' ); ?></button>
			</h3>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="penkode-slide-title-<?php echo esc_attr( $slide_id ); ?>"><?php esc_html_e( 'Name', 'textdomain' ); ?></label></th>
						<td><input class="regular-text penkode-slide-title" id="penkode-slide-title-<?php echo esc_attr( $slide_id ); ?>" name="penkode_slides[<?php echo esc_attr( $slide_id ); ?>][title]" type="text" value="<?php echo esc_attr( $slide['title'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="penkode-slide-type-<?php echo esc_attr( $slide_id ); ?>"><?php esc_html_e( 'Content Type', 'textdomain' ); ?></label></th>
						<td>
							<select id="penkode-slide-type-<?php echo esc_attr( $slide_id ); ?>" name="penkode_slides[<?php echo esc_attr( $slide_id ); ?>][post_type]">
								<?php foreach ( $post_types as $post_type ) : ?>
									<option value="<?php echo esc_attr( $post_type->name ); ?>" <?php selected( $slide['post_type'], $post_type->name ); ?>><?php echo esc_html( $post_type->labels->name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<?php
					$checkboxes = array(
						'autoplay'   => __( 'Autoplay', 'textdomain' ),
						'loop'       => __( 'Loop', 'textdomain' ),
						'navigation' => __( 'Navigation Arrows', 'textdomain' ),
						'pagination' => __( 'Pagination Dots', 'textdomain' ),
						'full_width' => __( 'Full Width (100vw)', 'textdomain' ),
					);
					foreach ( $checkboxes as $field => $label ) :
						?>
						<tr>
							<th scope="row"><?php echo esc_html( $label ); ?></th>
							<td>
								<input type="hidden" name="penkode_slides[<?php echo esc_attr( $slide_id ); ?>][<?php echo esc_attr( $field ); ?>]" value="0">
								<label>
									<input type="checkbox" name="penkode_slides[<?php echo esc_attr( $slide_id ); ?>][<?php echo esc_attr( $field ); ?>]" value="1" <?php checked( $slide[ $field ], '1' ); ?>>
									<?php echo esc_html( $label ); ?>
								</label>
							</td>
						</tr>
					<?php endforeach; ?>
					<tr>
						<th scope="row"><label for="penkode-slide-speed-<?php echo esc_attr( $slide_id ); ?>"><?php esc_html_e( 'Speed (ms)', 'textdomain' ); ?></label></th>
						<td><input id="penkode-slide-speed-<?php echo esc_attr( $slide_id ); ?>" name="penkode_slides[<?php echo esc_attr( $slide_id ); ?>][speed]" type="number" min="1000" max="60000" step="500" value="<?php echo esc_attr( (string) $slide['speed'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="penkode-slide-count-<?php echo esc_attr( $slide_id ); ?>"><?php esc_html_e( 'Slides per View', 'textdomain' ); ?></label></th>
						<td><input id="penkode-slide-count-<?php echo esc_attr( $slide_id ); ?>" name="penkode_slides[<?php echo esc_attr( $slide_id ); ?>][slides_per_view]" type="number" min="1" max="8" value="<?php echo esc_attr( (string) $slide['slides_per_view'] ); ?>"></td>
					</tr>
				</tbody>
			</table>
		</div>
	</fieldset>
	<?php
}
