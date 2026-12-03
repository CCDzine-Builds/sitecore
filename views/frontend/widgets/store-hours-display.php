<?php
/**
 * Store hours widget display
 *
 * Needs the Advanced Custom Fields Pro plugin
 * to be active. Otherwise nothing will display.
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front, Widgets
 * @since      1.0.0
 */

if ( ! function_exists( 'get_field' ) ) {
	return;
}

// Widget instance data.
$title   = $this->front_title( $instance );
$options = $this->options();

if ( ! empty( $title ) ) {
	$title = $args['before_title'] . $title . $args['after_title'];
}

// Get ACT fields.
$hours  = get_field( 'store_hours', 'option' );
$before = get_field( 'store_hours_before', 'widget_' . $args['widget_id'] );
$after  = get_field( 'store_hours_after', 'widget_' . $args['widget_id'] );

?>
<?php echo $args['before_widget']; ?>

	<?php echo $title; ?>

	<div class="<?php echo $this->type_class() . '-inner' ?>">

		<?php if ( $before ) : ?>
			<p><?php echo esc_html( $before ); ?></p>
		<?php endif; ?>

		<?php if ( $hours ) : ?>
		<ul class="store-hours-widget-list">
		<?php foreach( $hours as $day ) {

				// If closed that day.
				if ( ! $day['store_day_open'] ) {
					printf(
						'<li><span class="store-hours-day">%s:</span> <span class="store-hours-closed">%s</span></li>',
						$day['store_hours_day'],
						__( 'Closed', 'totem' )
					);

				// If open that day.
				} else {
					printf(
						'<li><span class="store-hours-day">%s:</span> <time>%s</time> - <time>%s</time></li>',
						$day['store_hours_day'],
						$day['store_open_time'],
						$day['store_close_time']
					);
				}
			} ?>
		</ul>
		<?php endif; ?>

		<?php if ( $after ) : ?>
			<p><?php echo esc_html( $after ); ?></p>
		<?php endif; ?>
	</div>

<?php echo $args['after_widget']; ?>
