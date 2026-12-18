<?php
/**
 * Registers and renders configurable counter groups in Theme Settings.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the saved counter groups.
 *
 * @return array
 */
function penkode_get_counter_groups() {
	$groups = get_option( 'penkode_counter_groups', array() );

	return is_array( $groups ) ? $groups : array();
}

/**
 * Register and sanitize counter group settings.
 *
 * @return void
 */
function penkode_register_counter_groups_setting() {
	register_setting(
		'penkode_counter_settings',
		'penkode_counter_groups',
		array(
			'type'              => 'array',
			'default'           => array(),
			'sanitize_callback' => 'penkode_sanitize_counter_groups',
		)
	);
}
add_action( 'admin_init', 'penkode_register_counter_groups_setting' );

/**
 * Sanitize saved counter groups and their items.
 *
 * @param mixed $value Submitted group data.
 * @return array
 */
function penkode_sanitize_counter_groups( $value ) {
	if ( ! is_array( $value ) ) {
		return array();
	}

	$groups = array();

	foreach ( $value as $group_id => $group ) {
		$group_id = absint( $group_id );

		if ( ! $group_id || ! is_array( $group ) || empty( $group['items'] ) || ! is_array( $group['items'] ) ) {
			continue;
		}

		$items = array();

		foreach ( $group['items'] as $item ) {
			if ( ! is_array( $item ) || ! isset( $item['number'] ) || ! is_numeric( $item['number'] ) || ! is_finite( (float) $item['number'] ) ) {
				continue;
			}

			$items[] = array(
				'number' => (float) $item['number'],
				'label'  => isset( $item['label'] ) ? sanitize_text_field( $item['label'] ) : '',
				'suffix' => isset( $item['suffix'] ) ? sanitize_text_field( $item['suffix'] ) : '',
			);
		}

		if ( empty( $items ) ) {
			continue;
		}

		$groups[ $group_id ] = array(
			'title'    => isset( $group['title'] ) ? sanitize_text_field( $group['title'] ) : '',
			'duration' => min( 10000, max( 0, absint( isset( $group['duration'] ) ? $group['duration'] : 2000 ) ) ),
			'items'    => $items,
		);
	}

	return $groups;
}

/**
 * Register a shortcode for every saved counter group.
 *
 * @return void
 */
function penkode_register_counter_shortcodes() {
	foreach ( penkode_get_counter_groups() as $group_id => $group ) {
		$group_id = absint( $group_id );

		if ( ! $group_id || ! is_array( $group ) ) {
			continue;
		}

		add_shortcode(
			'counter_' . $group_id,
			static function () use ( $group_id, $group ) {
				ob_start();
				get_template_part(
					'template-parts/counter',
					null,
					array(
						'group_id' => $group_id,
						'group'    => $group,
					)
				);

				return ob_get_clean();
			}
		);
	}
}
add_action( 'init', 'penkode_register_counter_shortcodes', 20 );

/**
 * Render the Counter Stats tab.
 *
 * @return void
 */
function penkode_render_counter_stats_settings_tab() {
	$groups  = penkode_get_counter_groups();
	$next_id = empty( $groups ) ? 1 : max( array_map( 'absint', array_keys( $groups ) ) ) + 1;
	?>
	<form action="options.php" method="post" id="penkode-counter-settings">
		<?php settings_fields( 'penkode_counter_settings' ); ?>
		<h2><?php esc_html_e( 'Counter Stats', 'textdomain' ); ?></h2>
		<p><?php esc_html_e( 'Create reusable counter groups and insert each one with its shortcode, for example [counter_1].', 'textdomain' ); ?></p>
		<div id="penkode-counter-groups">
			<?php foreach ( $groups as $group_id => $group ) : ?>
				<?php penkode_render_counter_group_fields( absint( $group_id ), $group ); ?>
			<?php endforeach; ?>
		</div>
		<p><button type="button" class="button" id="penkode-add-counter-group"><?php esc_html_e( 'Add Counter Group', 'textdomain' ); ?></button></p>
		<?php submit_button(); ?>
	</form>

	<template id="penkode-counter-group-template">
		<?php
		penkode_render_counter_group_fields(
			'__GROUP_ID__',
			array(
				'title'    => '',
				'duration' => 2000,
				'items'    => array(
					array(
						'number' => '',
						'label'  => '',
						'suffix' => '',
					),
				),
			)
		);
		?>
	</template>

	<script>
		jQuery(function ($) {
			var nextGroupId = <?php echo esc_js( (string) $next_id ); ?>;
			var groupTemplate = document.getElementById('penkode-counter-group-template');
			var itemTemplate = document.getElementById('penkode-counter-item-template');

			$('#penkode-add-counter-group').on('click', function () {
				var markup = groupTemplate.innerHTML.replace(/__GROUP_ID__/g, nextGroupId);
				$('#penkode-counter-groups').append(markup);
				nextGroupId++;
			});

			$(document).on('click', '.penkode-add-counter-item', function () {
				var group = $(this).closest('.penkode-counter-group');
				var groupId = group.data('group-id');
				var itemIndex = group.find('.penkode-counter-item').length;
				var markup = itemTemplate.innerHTML
					.replace(/__GROUP_ID__/g, groupId)
					.replace(/__ITEM_INDEX__/g, itemIndex);
				group.find('.penkode-counter-items').append(markup);
			});

			$(document).on('click', '.penkode-remove-counter-item', function () {
				$(this).closest('.penkode-counter-item').remove();
			});

			$(document).on('click', '.penkode-remove-counter-group', function () {
				$(this).closest('.penkode-counter-group').remove();
			});

			$(document).on('input', '.penkode-counter-title', function () {
				var group = $(this).closest('.penkode-counter-group');
				var title = $(this).val() || '<?php echo esc_js( __( 'Counter Group', 'textdomain' ) ); ?>';
				group.find('.penkode-counter-heading').text('[counter_' + group.data('group-id') + '] - ' + title);
			});
		});
	</script>

	<template id="penkode-counter-item-template">
		<?php
		penkode_render_counter_item_fields(
			'__GROUP_ID__',
			'__ITEM_INDEX__',
			array(
				'number' => '',
				'label'  => '',
				'suffix' => '',
			)
		);
		?>
	</template>
	<?php
}

/**
 * Render the editable fields for one counter group.
 *
 * @param int|string $group_id Counter group ID.
 * @param array      $group    Counter group data.
 * @return void
 */
function penkode_render_counter_group_fields( $group_id, $group ) {
	$group_id = (string) $group_id;
	$title    = isset( $group['title'] ) ? $group['title'] : '';
	$duration = isset( $group['duration'] ) ? absint( $group['duration'] ) : 2000;
	$items    = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
	?>
	<fieldset class="postbox penkode-counter-group" data-group-id="<?php echo esc_attr( $group_id ); ?>">
		<legend class="screen-reader-text"><?php esc_html_e( 'Counter group', 'textdomain' ); ?></legend>
		<div class="inside">
			<h3>
				<span class="penkode-counter-heading"><?php echo esc_html( '[counter_' . $group_id . '] - ' . ( $title ? $title : __( 'Counter Group', 'textdomain' ) ) ); ?></span>
				<button type="button" class="button-link-delete penkode-remove-counter-group"><?php esc_html_e( 'Remove Group', 'textdomain' ); ?></button>
			</h3>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="penkode-counter-title-<?php echo esc_attr( $group_id ); ?>"><?php esc_html_e( 'Name', 'textdomain' ); ?></label></th>
						<td><input class="regular-text penkode-counter-title" id="penkode-counter-title-<?php echo esc_attr( $group_id ); ?>" name="penkode_counter_groups[<?php echo esc_attr( $group_id ); ?>][title]" type="text" value="<?php echo esc_attr( $title ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="penkode-counter-duration-<?php echo esc_attr( $group_id ); ?>"><?php esc_html_e( 'Animation Duration (ms)', 'textdomain' ); ?></label></th>
						<td><input id="penkode-counter-duration-<?php echo esc_attr( $group_id ); ?>" name="penkode_counter_groups[<?php echo esc_attr( $group_id ); ?>][duration]" type="number" min="0" max="10000" step="100" value="<?php echo esc_attr( (string) $duration ); ?>"></td>
					</tr>
				</tbody>
			</table>
			<div class="penkode-counter-items">
				<?php foreach ( $items as $item_index => $item ) : ?>
					<?php penkode_render_counter_item_fields( $group_id, $item_index, $item ); ?>
				<?php endforeach; ?>
			</div>
			<p><button type="button" class="button penkode-add-counter-item"><?php esc_html_e( 'Add Counter', 'textdomain' ); ?></button></p>
		</div>
	</fieldset>
	<?php
}

/**
 * Render the editable fields for one counter item.
 *
 * @param int|string $group_id   Counter group ID.
 * @param int|string $item_index Item index.
 * @param array      $item       Counter item data.
 * @return void
 */
function penkode_render_counter_item_fields( $group_id, $item_index, $item ) {
	$group_id   = (string) $group_id;
	$item_index = (string) $item_index;
	$number     = isset( $item['number'] ) ? $item['number'] : '';
	$label      = isset( $item['label'] ) ? $item['label'] : '';
	$suffix     = isset( $item['suffix'] ) ? $item['suffix'] : '';
	?>
	<div class="postbox penkode-counter-item">
		<div class="inside">
			<p>
				<label>
					<?php esc_html_e( 'Number', 'textdomain' ); ?>
					<input class="small-text" name="penkode_counter_groups[<?php echo esc_attr( $group_id ); ?>][items][<?php echo esc_attr( $item_index ); ?>][number]" type="number" step="any" value="<?php echo esc_attr( (string) $number ); ?>" required>
				</label>
				<label>
					<?php esc_html_e( 'Label', 'textdomain' ); ?>
					<input class="regular-text" name="penkode_counter_groups[<?php echo esc_attr( $group_id ); ?>][items][<?php echo esc_attr( $item_index ); ?>][label]" type="text" value="<?php echo esc_attr( $label ); ?>">
				</label>
				<label>
					<?php esc_html_e( 'Suffix', 'textdomain' ); ?>
					<input class="small-text" name="penkode_counter_groups[<?php echo esc_attr( $group_id ); ?>][items][<?php echo esc_attr( $item_index ); ?>][suffix]" type="text" value="<?php echo esc_attr( $suffix ); ?>" placeholder="+">
				</label>
				<button type="button" class="button-link-delete penkode-remove-counter-item"><?php esc_html_e( 'Remove', 'textdomain' ); ?></button>
			</p>
		</div>
	</div>
	<?php
}
