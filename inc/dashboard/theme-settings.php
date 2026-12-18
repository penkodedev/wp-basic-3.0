<?php
/**
 * Registers the theme settings page and its management tabs.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Theme Settings page below the WordPress Settings menu.
 *
 * @return void
 */
function penkode_add_theme_settings_page() {
	add_menu_page(
		__( 'Theme Settings', 'textdomain' ),
		__( 'Theme Settings', 'textdomain' ),
		'manage_options',
		'penkode-theme-settings',
		'penkode_render_theme_settings',
		'dashicons-admin-generic',
		81
	);
}
add_action( 'admin_menu', 'penkode_add_theme_settings_page' );

/**
 * Render the Theme Settings page.
 *
 * @return void
 */
function penkode_render_theme_settings() {
	// This is a read-only tab selector; the value is sanitized before use.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'home';
	$tabs       = array(
		'home'     => __( 'Home', 'textdomain' ),
		'slides'   => __( 'Slides', 'textdomain' ),
		'counters' => __( 'Counter Stats', 'textdomain' ),
		'modales'  => __( 'Modals', 'textdomain' ),
	);

	if ( ! isset( $tabs[ $active_tab ] ) ) {
		$active_tab = 'home';
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Penkode WordPress Theme', 'textdomain' ); ?></h1>
		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Theme Settings sections', 'textdomain' ); ?>">
			<?php foreach ( $tabs as $tab => $label ) : ?>
				<a
					class="nav-tab <?php echo $active_tab === $tab ? 'nav-tab-active' : ''; ?>"
					href="
					<?php
					echo esc_url(
						add_query_arg(
							array(
								'page' => 'penkode-theme-settings',
								'tab'  => $tab,
							),
							admin_url( 'admin.php' )
						)
					);
					?>
							"
				><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'home' === $active_tab ) : ?>
			<h2><?php esc_html_e( 'Penkode WordPress Theme', 'textdomain' ); ?></h2>
			<p><?php esc_html_e( 'This is the administration panel for the Penkode WordPress theme. Manage reusable theme components and their settings here.', 'textdomain' ); ?></p>
			<p><?php esc_html_e( 'Use the tabs above to configure carousels, counter groups and reusable modals. Add each component to your content with its shortcode or modal link.', 'textdomain' ); ?></p>
		<?php elseif ( 'slides' === $active_tab ) : ?>
			<?php penkode_render_slides_settings_tab(); ?>
		<?php elseif ( 'counters' === $active_tab ) : ?>
			<?php penkode_render_counter_stats_settings_tab(); ?>
		<?php else : ?>
			<?php penkode_render_modales_settings_tab(); ?>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Render the Modals tab with links to create or edit modal content.
 *
 * @return void
 */
function penkode_render_modales_settings_tab() {
	// This is a read-only pagination value; it is sanitized before use.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$current_page  = isset( $_GET['paged'] ) ? absint( wp_unslash( $_GET['paged'] ) ) : 1;
	$modals_query  = new WP_Query(
		array(
			'post_type'      => 'modales',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 20,
			'paged'          => max( 1, $current_page ),
			'orderby'        => 'title',
			'order'          => 'ASC',
			'no_found_rows'  => false,
		)
	);
	$new_modal_url = admin_url( 'post-new.php?post_type=modales' );
	?>
	<h2><?php esc_html_e( 'Modals', 'textdomain' ); ?></h2>
	<p><?php esc_html_e( 'Create reusable modal content with the WordPress editor. To open a modal from a Button or Link block, use its link value shown below (for example, #modal_695). Gutenberg requires a valid URL, so enter the anchor value rather than square brackets.', 'textdomain' ); ?></p>
	<p><a class="button button-primary" href="<?php echo esc_url( $new_modal_url ); ?>"><?php esc_html_e( 'Add New Modal', 'textdomain' ); ?></a></p>

	<table class="widefat striped">
		<thead>
			<tr>
				<th scope="col"><?php esc_html_e( 'Title', 'textdomain' ); ?></th>
				<th scope="col"><?php esc_html_e( 'Shortcode', 'textdomain' ); ?></th>
				<th scope="col"><?php esc_html_e( 'Status', 'textdomain' ); ?></th>
				<th scope="col"><?php esc_html_e( 'Actions', 'textdomain' ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( $modals_query->have_posts() ) : ?>
				<?php while ( $modals_query->have_posts() ) : ?>
					<?php
					$modals_query->the_post();
					$modal_id      = get_the_ID();
					$status        = get_post_status_object( get_post_status( $modal_id ) );
					$edit_post_url = get_edit_post_link( $modal_id, 'raw' );
					?>
					<tr>
						<td><?php echo esc_html( get_the_title() ? get_the_title() : __( '(no title)', 'textdomain' ) ); ?></td>
						<td><code>#modal_<?php echo esc_attr( (string) $modal_id ); ?></code></td>
						<td><?php echo $status ? esc_html( $status->label ) : ''; ?></td>
						<td>
							<?php if ( $edit_post_url ) : ?>
								<a href="<?php echo esc_url( $edit_post_url ); ?>"><?php esc_html_e( 'Edit', 'textdomain' ); ?></a>
							<?php endif; ?>
						</td>
					</tr>
				<?php endwhile; ?>
			<?php else : ?>
				<tr>
					<td colspan="4"><?php esc_html_e( 'No modals have been created yet.', 'textdomain' ); ?></td>
				</tr>
			<?php endif; ?>
		</tbody>
	</table>
	<?php
	if ( $modals_query->max_num_pages > 1 ) {
		echo wp_kses_post(
			paginate_links(
				array(
					'base'      => add_query_arg(
						array(
							'page'  => 'penkode-theme-settings',
							'tab'   => 'modales',
							'paged' => '%#%',
						),
						admin_url( 'admin.php' )
					),
					'format'    => '',
					'current'   => max( 1, $current_page ),
					'total'     => $modals_query->max_num_pages,
					'type'      => 'plain',
					'prev_text' => __( 'Previous', 'textdomain' ),
					'next_text' => __( 'Next', 'textdomain' ),
				)
			)
		);
	}

	wp_reset_postdata();
}
