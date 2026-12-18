<?php
/**
 * Renders one reusable counter group.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$group_id = isset( $args['group_id'] ) ? absint( $args['group_id'] ) : 0;
$group    = isset( $args['group'] ) && is_array( $args['group'] ) ? $args['group'] : array();
$items    = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
$duration = isset( $group['duration'] ) ? absint( $group['duration'] ) : 2000;

if ( ! $group_id || empty( $items ) ) {
	return;
}
?>
<div class="counter-group" data-counter-group="<?php echo esc_attr( (string) $group_id ); ?>">
	<?php if ( ! empty( $group['title'] ) ) : ?>
		<h2 class="counter-group-title"><?php echo esc_html( $group['title'] ); ?></h2>
	<?php endif; ?>
	<div class="counter-items">
		<?php foreach ( $items as $item ) : ?>
			<?php
			$number        = isset( $item['number'] ) && is_numeric( $item['number'] ) ? (float) $item['number'] : 0;
			$label         = isset( $item['label'] ) ? $item['label'] : '';
			$suffix        = isset( $item['suffix'] ) ? $item['suffix'] : '';
			$number_string = (string) $number;
			$decimals      = false === strpos( $number_string, '.' ) ? 0 : strlen( rtrim( substr( $number_string, strpos( $number_string, '.' ) + 1 ), '0' ) );
			?>
			<div class="counter-item">
				<span
					class="counter-number"
					data-counter-target="<?php echo esc_attr( (string) $number ); ?>"
					data-counter-duration="<?php echo esc_attr( (string) $duration ); ?>"
					data-counter-decimals="<?php echo esc_attr( (string) $decimals ); ?>"
					data-counter-suffix="<?php echo esc_attr( $suffix ); ?>"
				><?php echo esc_html( number_format_i18n( $number, $decimals ) . $suffix ); ?></span>
				<?php if ( $label ) : ?>
					<span class="counter-label"><?php echo esc_html( $label ); ?></span>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>
