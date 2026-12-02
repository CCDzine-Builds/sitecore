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
					<?php

					// Item prices.
					$prices = get_field( 'menu_item_prices', $item->ID );
					if ( $prices ) :

						$prices_count = count( $prices );
						if ( $prices_count > 1 ) {
							$price_class   = 'multiple-prices';
						} else {
							$price_class   = 'single-price';
						}
						?>
						<div class="menu-item-prices single-menu-prices <?php echo $price_class; ?>">
							<ul>
							<?php
							foreach ( $prices as $price ) :
								$price_desc = $price['menu_item_price_desc'];

								?>
								<li>
								<?php if ( $price_desc ) : ?>
									<span class="menu-item-price-desc"><?php echo $price_desc . ': '; ?></span>
								<?php endif; ?>
									<span class="menu-item-price"><?php echo '$' . $price['menu_item_price']; ?></span>
								</li>
							<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</article>
	<?php endforeach; ?>
</div>
<?php else : echo ''; endif; ?>

<?php

// Other menus section.
if ( $menus->have_posts() ) :

do_action( 'tmg/before_other_menus' );
?>
<section class="other-menus other-menus-singular">

	<h3><?php _e( 'Other Menus', 'totem' ); ?></h3>

	<ul>
	<?php while ( $menus->have_posts() ) : $menus->the_post();

	if ( has_post_thumbnail() ) {

		if ( has_image_size( 'other-menu' ) ) {
			$menus_size = 'other-menu';
		} elseif ( has_image_size( 'medium-video' ) ) {
			$menus_size = 'medium-video';
		} else {
			$menus_size = 'medium';
		}
		$menus_src = apply_filters( 'menus_menu_has_thumb_src', get_the_post_thumbnail_url( get_the_ID(), $menus_size ) );
	} else {
		$menus_src = apply_filters( 'menus_menu_no_thumb_src', TMG_URL . 'assets/images/menu-medium.jpg' );
	}
	?>
		<li class="other-menu">
			<a href="<?php the_permalink(); ?>">
				<figure class="wp-caption other-menu-figure">
					<img src="<?php echo $menus_src; ?>" alt="<?php echo wp_strip_all_tags( get_the_title(), true ); ?>" />
					<figcaption class="wp-caption-text other-menu-caption-text"><?php the_title(); ?></figcaption>
				</figure>
			</a>
		</li>
	<?php endwhile; ?>
	</ul>
</section><!-- .other-menus -->
<?php

do_action( 'tmg/after_other_menus' );

endif; // $menus->have_posts()
wp_reset_postdata();
