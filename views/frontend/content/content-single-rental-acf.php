<?php
/**
 * ACF content for singular rental post type
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front
 * @since      1.0.0
 */

$desc     = get_field( 'rental_description', get_the_ID() );
$gallery  = get_field( 'rental_gallery', get_the_ID() );
$links    = get_field( 'rental_booking_links', get_the_ID() );
$img_size = apply_filters( 'tmg_rental_gallery_size', 'medium' );

?>
<div class="rental-content">

	<?php echo $desc; ?>

	<?php if ( $links ) : ?>
	<h3><?php _e( 'Book This Rental', 'totem' ); ?></h3>
	<div class="rental-links">
	<?php foreach ( $links as $link ) : ?>
		<p><?php echo $link['rental_booking_link_message']; ?><br />
		<a href="<?php echo $link['rental_booking_link_url']; ?>" target="_blank" rel="noopener noreferrer"><?php echo $link['rental_booking_link_url']; ?></a></p>
	<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<?php if ( $gallery ) : ?>
	<h3><?php _e( 'Image Gallery', 'totem' ); ?></h3>
	<div class="rental-gallery">
		<?php foreach ( $gallery as $image ) : ?>
		<figure>
			<a href="<?php echo esc_url( $image['url'] ); ?>" data-fancybox="gallery-rental-<?php echo get_the_ID(); ?>">
				<img src="<?php echo esc_url( $image['sizes'][$img_size] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" />
			</a>
			<?php if ( ! empty( $image['caption'] ) ) : ?>
			<figcaption><?php echo $image['caption']; ?></figcaption>
			<?php endif; ?>
		</figure>
		<?php endforeach; ?>
    </div>
	<?php endif; ?>

	<?php if ( $links ) : ?>

	<?php endif; ?>
</div>
