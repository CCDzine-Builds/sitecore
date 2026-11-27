<?php
/**
 * Sample widget form
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front, Widgets
 * @since      1.0.0
 */

$instance = wp_parse_args(
	(array) $instance,
	[
		'title'   => '',
		'content' => '',
		'embed'   => ''
	]
);
$title   = $instance['title'];
$content = $instance['content'];
$embed   = $instance['embed'];

?>
<p>
	<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php _e( 'Title:', 'totem' ); ?></label>
	<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>" />
</p>

<p>
	<label for="<?php echo $this->get_field_id( 'content' ); ?>"><?php _e( 'Message:', 'totem' ); ?></label>
	<textarea id="<?php echo $this->get_field_id( 'content' ); ?>" name="<?php echo $this->get_field_name( 'content' ); ?>" rows="4" cols="50" class="widefat code"><?php echo esc_textarea( $instance['content'] ); ?></textarea>
	<br /><span class="description"><?php _e( 'Text will display before the map. No HTML allowed.', 'totem' ); ?></span>
</p>

<p>
	<label for="<?php echo $this->get_field_id( 'embed' ); ?>"><?php _e( 'Embed code:', 'totem' ); ?></label>
	<textarea id="<?php echo $this->get_field_id( 'embed' ); ?>" name="<?php echo $this->get_field_name( 'embed' ); ?>" rows="6" cols="50" class="widefat code"><?php echo esc_textarea( $instance['embed'] ); ?></textarea>
	<br /><span class="description"><?php _e( 'Paste in the map embed code.', 'totem' ); ?></span>
</p>
