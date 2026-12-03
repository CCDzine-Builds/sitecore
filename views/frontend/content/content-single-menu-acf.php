<?php
/**
 * ACF content for singular menu
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front
 * @since      1.0.0
 */

// Get ACF fields.
$desc    = get_field( 'menu_description', get_the_ID() );
$gallery = get_field( 'menu_gallery', get_the_ID() );

// Image size with filter so themes can use a custom size.
$size = apply_filters( 'tmg_menu_item_single_image_size', 'large' );

// Post thumbnail image element.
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

// Other menus query post status by user capability, editor or greater.
if ( is_user_logged_in() && current_user_can( 'edit_others_pages' ) ) {
	$status = [ 'publish', 'archive' ];
} else {
	$status = [ 'publish' ];
}

// Other menus query.
$menus_args = [
	'post_type'    => [ 'menu' ],
	'post_status'  => $status,
	'nopaging'     => true,
	'order'        => 'ASC',
	'orderby'      => 'menu_order',
	'post__not_in' => [ get_the_ID() ],
];
$menus = new WP_Query( $menus_args );

// Menu items query.
$items_args = [
	'post_type'  => [ 'menu_item' ],
	'nopaging'     => true,
	'order'      => 'ASC',
	'orderby'    => 'menu_order',
	'meta_query' => [
		[
			'key'     => 'menu_item_menus',
			'value'   => get_the_ID(),
			'compare' => 'LIKE'
		]
	]
];
$menu_items = get_posts( $items_args );

// Get page templates,
if ( is_page_template( 'page-templates/no-featured.php' ) ) {
	$no_featured = true;
} elseif ( is_page_template( 'page-templates/no-sidebar-no-featured.php' ) ) {
	$no_featured = true;
} else {
	$no_featured = false;
}

// Layout class if images.
if ( ! $no_featured && ( has_post_thumbnail() || $gallery ) ) {
	$layout = 'has-media';
} else {
	$layout = 'no-media';
}

?>
<div id="menu-<?php echo get_the_ID(); ?>" class="menu-content menu-singular-content <?php echo $layout; ?>">
	<div class="menu-details">
		<h1><?php echo get_the_title( get_the_ID() ); ?></h1>
		<?php echo $desc; ?>
	</div>
</div>
<?php

/**
 * Menu items
 *
 * List of the items associated with this menu.
 */
if ( ! empty( $menu_items ) ) :

?>
<div class="content-loop archive-loop menu-archive-loop">
	<?php foreach ( $menu_items as $item ) :

	// Check for the large thumbnail image size.
	if ( has_image_size( 'large-thumbnail' ) ) {
		$size = 'large-thumbnail';
	} else {
		$size = 'thumbnail';
	}

	// Image size with filter so themes can use a custom size.
	$size = apply_filters( 'tmg_menu_item_archive_image_size', $size );

	// Image element.
	$img_id  = get_post_thumbnail_id( $item->ID );
	$img_alt = get_post_meta( $img_id , '_wp_attachment_image_alt', true );
	$image   = wp_get_attachment_image(
		get_post_thumbnail_id( $item->ID ),
		$size,
		false,
		[
			'alt'     => $img_alt,
			'class'   => 'menu-item-image menu-item-image-archive',
			'srcset'  => '',
			'sizes'   => '',
			'loading' => false
		]
	);

	// Menu item description.
	$post_excerpt = get_post( $item->ID )->post_excerpt;
	if ( has_excerpt( $item->ID ) && ! ctype_space( $post_excerpt ) ) {
		$item_desc = wp_strip_all_tags( $item->post_excerpt, true );
	} elseif ( get_field( 'menu_item_description', $item->ID ) ) {
		$item_desc = wp_strip_all_tags( get_field( 'menu_item_description', $item->ID, false ) );
	} else {
		$item_desc = '';
	}

	?>
	<article id="post-<?php echo $item->ID; ?>" <?php post_class( $item->ID ); ?> role="article">

		<div class="entry-content" itemprop="articleBody">
			<div class="menu-item-content menu-list-content">

				<?php if ( has_post_thumbnail( $item->ID ) ) : ?>
				<div class="menu-item-list-image">
					<a href="<?php the_permalink( $item->ID ); ?>">
						<figure class="menu-archive-image">
							<?php echo $image; ?>
							<figcaption class="wp-caption-text screen-reader-text menu-item-archive-caption-text"><?php echo wp_get_attachment_caption( get_post_thumbnail_id( $item->ID ) ); ?></figcaption>
						</figure>
					</a>
				</div>
				<?php endif; ?>

				<div class="menu-item-list-description">
					<header class="menu-item-header">
						<h2 class="menu-item-title single-menu-title"><a href="<?php echo get_permalink( $item->ID ); ?>"><?php echo get_the_title( $item->ID ); ?></a></h2>
						<p class="menu-item-description single-menu-description"><?php echo wp_trim_words( $item_desc, 30, '&hellip;' ); ?></p>
					</header>
				</div>
			</div>
		</div>
	</article>
	<?php endforeach; ?>
</div>
<?php endif;
