<?php
/**
 * Store hours widget form
 *
 * Needs the Advanced Custom Fields Pro plugin
 * to be active. Otherwise nothing will display.
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front, Widgets
 * @since      1.0.0
 */

$instance = wp_parse_args(
	(array) $instance,
	[
		'title' => ''
	]
);
$title   = $instance['title'];

// Message if no ACF.
if ( ! class_exists( 'acf_pro' ) ) {
	$message = __( 'Needs the Advanced Custom Fields Pro plugin to be active. Otherwise nothing will display.' );
} else {
	$message = __( 'Hours will display automatically as set on the site management page.' );
}

?>
<p>
	<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:', 'totem' ); ?></label>
	<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
</p>
<p><?php echo $message; ?></p>
