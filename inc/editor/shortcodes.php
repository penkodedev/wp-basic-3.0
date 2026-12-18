<?php
/**
 * Registers dynamic post and widget shortcodes and adds shortcode references to admin lists.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Render a published post through its post type shortcode.
 *  ***************************************************
 *
 * @param array  $atts Shortcode attributes.
 * @param string $content Shortcode content.
 * @param string $tag Shortcode tag.
 * @return string Post content or an empty string when unavailable.
 */
function dynamic_post_type_shortcode( $atts, $content = null, $tag = '' ) {
	$atts = shortcode_atts(
		array(
			'id' => 0,
		),
		$atts,
		$tag
	);

	$post_id = absint( $atts['id'] );
	$post    = get_post( $post_id );

	if ( ! $post || $post->post_type !== $tag || 'publish' !== $post->post_status ) {
		return '';
	}

	return apply_filters( 'the_content', $post->post_content );
}

/**
 *  ***************************************************
 *  Register a shortcode for each public post type.
 *  ***************************************************
 *
 * @return void
 */
function register_dynamic_post_type_shortcodes() {
	$post_types = get_post_types( array( 'public' => true ), 'names' );

	foreach ( $post_types as $post_type ) {
		add_shortcode( $post_type, 'dynamic_post_type_shortcode' );
	}
}
add_action( 'init', 'register_dynamic_post_type_shortcodes' );

/**
 * Register the shortcode used to render a published modal.
 *
 * @return void
 */
function register_modales_shortcode() {
	add_shortcode( 'modales', 'dynamic_post_type_shortcode' );
}
add_action( 'init', 'register_modales_shortcode' );

/**
 * Render a published post through its instance-specific shortcode.
 *
 * @param int    $post_id   Post ID.
 * @param string $post_type Expected post type.
 * @return string Post content or an empty string when unavailable.
 */
function penkode_render_post_instance_shortcode( $post_id, $post_type ) {
	$post = get_post( absint( $post_id ) );

	if ( ! $post || $post->post_type !== $post_type || 'publish' !== $post->post_status ) {
		return '';
	}

	return apply_filters( 'the_content', $post->post_content );
}

/**
 * Register instance-specific shortcode tags found in content before blocks render.
 *
 * @param string $content Content being filtered.
 * @return string
 */
function penkode_register_instance_shortcodes_in_content( $content ) {
	if ( false === strpos( $content, '[' ) ) {
		return $content;
	}

	$post_types   = get_post_types( array( 'public' => true ), 'names' );
	$post_types[] = 'modales';
	$post_types   = array_unique( $post_types );

	if ( ! preg_match_all( '/\[([a-z0-9_-]+)_([1-9][0-9]*)\b/i', $content, $matches, PREG_SET_ORDER ) ) {
		return $content;
	}

	foreach ( $matches as $match ) {
		$shortcode_type = sanitize_key( $match[1] );
		$shortcode_tag  = sanitize_key( $shortcode_type . '_' . $match[2] );
		$post_id        = absint( $match[2] );

		if ( in_array( $shortcode_type, array( 'slide', 'slides' ), true ) && function_exists( 'penkode_get_slides' ) ) {
			$slides = penkode_get_slides();
			$slide  = isset( $slides[ $post_id ] ) ? $slides[ $post_id ] : false;

			if ( is_array( $slide ) ) {
				$render_slide = static function () use ( $slide ) {
					return penkode_render_carousel( $slide );
				};

				add_shortcode( 'slides_' . $post_id, $render_slide );
				add_shortcode( 'slide_' . $post_id, $render_slide );
			}

			continue;
		}

		$post = get_post( $post_id );

		if ( ! $post || 'publish' !== $post->post_status ) {
			continue;
		}

		$expected_tag = 'modales' === $post->post_type
			? 'modal_' . $post_id
			: sanitize_key( $post->post_type . '_' . $post_id );

		if ( ! in_array( $post->post_type, $post_types, true ) || $shortcode_tag !== $expected_tag ) {
			continue;
		}

		add_shortcode(
			$shortcode_tag,
			static function () use ( $post_id, $post ) {
				return penkode_render_post_instance_shortcode( $post_id, $post->post_type );
			}
		);
	}

	return $content;
}
add_filter( 'the_content', 'penkode_register_instance_shortcodes_in_content', 8 );

/**
 * Queue a published modal and return the URL used by its trigger link.
 *
 * @param string $url Link URL containing a modal shortcode.
 * @return string|false Modal target URL or false when the URL is not a valid modal shortcode.
 */
function penkode_get_modal_trigger_url( $url ) {
	$url = trim( $url );

	if ( preg_match( '/^\[modal_([1-9][0-9]*)\]$/', $url, $matches ) || preg_match( '/^#modal_([1-9][0-9]*)$/', $url, $matches ) ) {
		$modal_id = absint( $matches[1] );
	} else {
		$url_parts  = wp_parse_url( $url );
		$home_parts = wp_parse_url( home_url( '/' ) );

		if (
			! is_array( $url_parts ) ||
			! is_array( $home_parts ) ||
			empty( $url_parts['host'] ) ||
			empty( $home_parts['host'] ) ||
			0 !== strcasecmp( $url_parts['host'], $home_parts['host'] ) ||
			( isset( $url_parts['port'] ) ? $url_parts['port'] : null ) !== ( isset( $home_parts['port'] ) ? $home_parts['port'] : null ) ||
			isset( $url_parts['query'] ) ||
			! preg_match( '/^modal_([1-9][0-9]*)$/', isset( $url_parts['fragment'] ) ? $url_parts['fragment'] : '', $matches )
		) {
			return false;
		}

		$url_path  = untrailingslashit( isset( $url_parts['path'] ) ? $url_parts['path'] : '' );
		$home_path = untrailingslashit( isset( $home_parts['path'] ) ? $home_parts['path'] : '' );

		if ( $url_path !== $home_path ) {
			return false;
		}

		$modal_id = absint( $matches[1] );
	}

	$modal = get_post( $modal_id );

	if ( ! $modal || 'modales' !== $modal->post_type || 'publish' !== $modal->post_status ) {
		return false;
	}

	$modal_ids                    = isset( $GLOBALS['penkode_modal_ids'] ) && is_array( $GLOBALS['penkode_modal_ids'] )
		? $GLOBALS['penkode_modal_ids']
		: array();
	$modal_ids[]                  = $modal_id;
	$GLOBALS['penkode_modal_ids'] = array_unique( $modal_ids );

	return '#penkode-modal-' . $modal_id;
}

/**
 * Replace modal shortcode links with modal targets before shortcode expansion.
 *
 * @param string $content Rendered content.
 * @return string
 */
function penkode_prepare_modal_link_triggers( $content ) {
	if ( false === strpos( $content, '[modal_' ) && false === strpos( $content, '#modal_' ) ) {
		return $content;
	}

	return preg_replace_callback(
		'/<a\b[^>]*>/i',
		static function ( $link_match ) {
			$link = preg_replace_callback(
				'/\bhref=(["\'])(.*?)\1/i',
				static function ( $href_match ) {
					$target_url = penkode_get_modal_trigger_url( html_entity_decode( $href_match[2], ENT_QUOTES, get_bloginfo( 'charset' ) ) );

					if ( false === $target_url ) {
						return $href_match[0];
					}

					return 'href=' . $href_match[1] . esc_attr( $target_url ) . $href_match[1];
				},
				$link_match[0]
			);

			return $link;
		},
		$content
	);
}
add_filter( 'the_content', 'penkode_prepare_modal_link_triggers', 10 );

/**
 * Convert modal shortcode URLs in WordPress navigation links to modal targets.
 *
 * @param array $atts Link attributes.
 * @return array
 */
function penkode_prepare_modal_menu_link( $atts ) {
	if ( empty( $atts['href'] ) ) {
		return $atts;
	}

	$target_url = penkode_get_modal_trigger_url( $atts['href'] );

	if ( false !== $target_url ) {
		$atts['href'] = $target_url;
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'penkode_prepare_modal_menu_link' );

/**
 * Render queued modal dialogs at the end of the page.
 *
 * @return void
 */
function penkode_render_queued_modal_dialogs() {
	$modal_ids = isset( $GLOBALS['penkode_modal_ids'] ) && is_array( $GLOBALS['penkode_modal_ids'] )
		? array_unique( array_map( 'absint', $GLOBALS['penkode_modal_ids'] ) )
		: array();

	foreach ( $modal_ids as $modal_id ) {
		$modal = get_post( $modal_id );

		if ( ! $modal || 'modales' !== $modal->post_type || 'publish' !== $modal->post_status ) {
			continue;
		}
		?>
		<div id="penkode-modal-<?php echo esc_attr( (string) $modal_id ); ?>" class="modal penkode-dynamic-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php echo esc_attr( get_the_title( $modal_id ) ); ?>">
			<div class="modal-content">
				<button type="button" class="close" aria-label="<?php esc_attr_e( 'Close modal', 'textdomain' ); ?>"><span class="close-icon" aria-hidden="true">&times;</span></button>
				<?php echo apply_filters( 'the_content', $modal->post_content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
		<?php
	}
}
add_action( 'wp_footer', 'penkode_render_queued_modal_dialogs', 30 );

/**
 * Render the recent posts carousel shortcode.
 *
 * @return string Carousel markup or an empty string when disabled.
 */
function penkode_posts_carousel_shortcode() {
	$slides = penkode_get_slides();
	$slide  = reset( $slides );

	if ( ! is_array( $slide ) ) {
		return '';
	}

	return penkode_render_carousel( $slide );
}
add_shortcode( 'posts_carousel', 'penkode_posts_carousel_shortcode' );

/**
 * Render a posts carousel using the existing card layout.
 *
 * @param array $slide Carousel configuration.
 * @return string
 */
function penkode_render_carousel( $slide ) {
	ob_start();
	get_template_part( 'template-parts/carousel', null, $slide );

	return ob_get_clean();
}

/**
 *  ***************************************************
 * Add a shortcode column to post type admin lists.
 *  ***************************************************
 *
 * @param array $columns Existing post list columns.
 * @return array
 */
function agregar_columna_shortcode_todos( $columns ) {
	$columns['shortcode'] = 'Shortcode';

	return $columns;
}

/**
 *  ***************************************************
 *  Display the shortcode for the current post in admin lists.
 *  ***************************************************
 *
 * @param string $column  Current column name.
 * @param int    $post_id Current post ID.
 * @return void
 */
function mostrar_columna_shortcode_todos( $column, $post_id ) {
	if ( 'shortcode' !== $column ) {
		return;
	}

	$post_type = get_post_type( $post_id );

	if ( $post_type ) {
		$shortcode_tag = 'modales' === $post_type
			? 'modal_' . absint( $post_id )
			: sanitize_key( $post_type . '_' . absint( $post_id ) );

		printf( '<code>[%s]</code>', esc_html( $shortcode_tag ) );
	}
}

/**
 *  ***************************************************
 * Add the shortcode column to every public post type list and Modals.
 *  ***************************************************
 *
 * @return void
 */
function aplicar_shortcodes_a_todos_los_post_types() {
	$post_types   = get_post_types( array( 'public' => true ), 'names' );
	$post_types[] = 'modales';

	foreach ( $post_types as $post_type ) {
		add_filter( "manage_{$post_type}_posts_columns", 'agregar_columna_shortcode_todos' );
		add_action( "manage_{$post_type}_posts_custom_column", 'mostrar_columna_shortcode_todos', 10, 2 );
	}
}
add_action( 'admin_init', 'aplicar_shortcodes_a_todos_los_post_types' );

/**
 *  ***************************************************
 *  Render an active widget area selected by its name or ID.
 *  ***************************************************
 *
 * @param array $atts Shortcode attributes.
 * @return string Widget area output or an explanatory message.
 */
function display_widget_by_name( $atts ) {
	$legacy_widget_name = isset( $atts[0] ) && is_string( $atts[0] ) ? sanitize_text_field( $atts[0] ) : '';

	$atts = shortcode_atts(
		array(
			'name' => '',
			'id'   => '',
		),
		$atts,
		'widget'
	);

	$widget_name = $atts['name'] ? $atts['name'] : $atts['id'];
	$widget_name = $widget_name ? $widget_name : $legacy_widget_name;
	$sidebar_id  = sanitize_title( $widget_name );

	if ( ! $sidebar_id ) {
		return esc_html__( 'Widget name is required.', 'foo' );
	}

	global $wp_registered_sidebars;

	foreach ( (array) $wp_registered_sidebars as $sidebar ) {
		if ( $sidebar['name'] === $widget_name ) {
			$sidebar_id = $sidebar['id'];
			break;
		}
	}

	if ( ! is_active_sidebar( $sidebar_id ) ) {
		return esc_html__( 'This widget area does not exist or has no active widgets. Check Appearance > Widgets.', 'foo' );
	}

	ob_start();
	dynamic_sidebar( $sidebar_id );

	return ob_get_clean();
}
add_shortcode( 'widget', 'display_widget_by_name' );
