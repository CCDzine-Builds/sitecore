<?php
/**
 * ACF content for menu archive
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front
 * @since      1.0.0
 */

// Check for the large thumbnail image size.
if ( has_image_size( 'large-thumbnail' ) ) {
	$size = 'large-thumbnail';
} else {
	$size = 'thumbnail';
}

// Image size with filter so themes can use a custom size.
$size = apply_filters( 'tmg_menu_item_archive_image_size', $size );

// Image element.
$img_id  = get_post_thumbnail_id( get_the_ID() );
$img_alt = get_post_meta( $img_id , '_wp_attachment_image_alt', true );
$image   = wp_get_attachment_image(
	get_post_thumbnail_id(),
	$size,
	false,
	[
		'alt'     => $img_alt,
		'class'   => 'menu-image menu-image-archive',
		'srcset'  => '',
		'sizes'   => '',
		'loading' => false
	]
);

// Menu description.
$post_excerpt = get_post( get_the_ID() )->post_excerpt;
if ( has_excerpt( get_the_ID() ) && ! ctype_space( $post_excerpt ) ) {
	$desc = wp_strip_all_tags( $post_excerpt, true );
} elseif ( get_field( 'menu_description' ) ) {
	$desc = wp_strip_all_tags( get_field( 'menu_description', get_the_ID(), false ) );
} else {
	$desc = '';
}

?>
<div class="menu-content menu-list-content">

	<div class="menu-list-image-link">
		<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink( get_the_ID() ); ?>">
			<figure class="wp-caption menu-archive-image">
				<?php echo $image; ?>
				<figcaption class="wp-caption-text figcaption-maybe-hide menu-archive-caption-text"><?php echo wp_get_attachment_caption( get_post_thumbnail_id( get_the_ID() ) ); ?></figcaption>
			</figure>
		</a>
		<?php endif; ?>
		<?php
		printf(
			'<p class="menu-link"><a class="button" href="%s">%s</a></p>',
			get_permalink( get_the_ID() ),
			__( 'Details', 'totem' )
		); ?>
	</div>

	<div class="menu-list-description">
		<p class="menu-description"><?php echo wp_trim_words( $desc, 55, '&hellip;' ); ?></p>
	</div>
</div>
