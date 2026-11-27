<?php
/**
 * Sample widget display
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front, Widgets
 * @since      1.0.0
 */

$title   = $this->front_title( $instance );
$options = $this->options();

if ( ! empty( $title ) ) {
	$title = $args['before_title'] . $title . $args['after_title'];
}

?>
<?php echo $args['before_widget']; ?>

	<style>
	.map-embed-widget  {
		position: relative;
		overflow: hidden;
		width: 100%;
		padding-top: 75%;
		margin-top: 1rem;
	}

	.map-embed-widget iframe {
		position: absolute;
		top: 0;
		left: 0;
		bottom: 0;
		right: 0;
		width: 100%;
		height: 100%;
	}
	</style>

	<?php echo $title; ?>
	<?php echo wpautop( $instance['content'] ); ?>

	<div class="map-embed-widget-wrap <?php echo $this->type_class() . '-inner' ?>">
		<div class="map-embed-widget">
			<?php echo $instance['embed']; ?>
		</div>
	</div>

<?php echo $args['after_widget']; ?>
