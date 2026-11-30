<?php
/**
 * ACF content for singular menu item
 *
 * @package    Totem
 * @subpackage Views
 * @category   Front
 * @since      1.0.0
 */

// Get ACF fields.
$desc    = get_field( 'menu_item_description', get_the_ID() );
$prices  = get_field( 'menu_item_prices', get_the_ID() );
$options = get_field( 'menu_item_options', get_the_ID() );
$sides   = get_field( 'menu_item_sides', get_the_ID() );
$types   = get_field( 'menu_item_types', get_the_ID() );
$menus   = get_field( 'menu_item_menus', get_the_ID() );
$gallery = get_field( 'menu_item_gallery', get_the_ID() );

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
		'class'   => 'menu-item-image menu-item-image-archive',
		'srcset'  => '',
		'sizes'   => '',
		'loading' => false
	]
);

// Menus on which this item is listed.
if ( $menus ) {
	$served = [];
	foreach ( $menus as $menu ) {
		$name     = $menu->post_name;
		$link     = get_permalink( $menu->ID );
		$title    = get_the_title( $menu->ID );
		$served[] = sprintf(
			'<a href="%s">%s</a>',
			$link,
			$title
		);
		$menu_class[] = 'menu-item-' . strtolower( $name );
	}
}

// Related menu items query.
$related_terms = wp_get_object_terms( get_the_ID(), 'menu_type', [ 'fields' => 'ids' ] );
$related_args = [
	'post_type'      => 'menu_item',
	'post_status'    => 'publish',
	'posts_per_page' => 4,
	'orderby'        => 'rand',
	'tax_query'      => [
		[
			'taxonomy' => 'menu_type',
			'field'    => 'id',
			'terms'    => $related_terms
		]
	],
	'post__not_in' => [ get_the_ID() ],
];
$related_items = new WP_Query( $related_args );

// Layout class if images.
if ( has_post_thumbnail() || $gallery ) {
	$layout = 'has-media';
} else {
	$layout = 'no-media';
}

?>
<div id="menu-item-<?php echo get_the_ID(); ?>" class="menu-item-content menu-item-singular-content <?php echo $layout . ' ' . join( ' ', $menu_class ); ?>">
	<div class="menu-item-details">
		<div class="menu-item-meta">
			<?php if ( $menus ) : ?>
			<p class="menu-item-served"><span class="label menu-item-label menu-item-singular-label"><?php _e( 'Menus:', 'totem' ); ?></span> <?php echo join( ', ', $served ); ?></p>
			<?php endif; ?>

			<?php

			// Item type taxonomy list.
			if ( $types ) :
				$tags = [];
				foreach ( $types as $type ) {
					$tax    = $type->taxonomy;
					$link   = $type->slug;
					$title  = $type->name;
					$tags[] = sprintf(
						'<a href="%s">%s</a>',
						site_url( $tax . '/' . $link ),
						$title
					);
				}
			?>
			<p class="menu-item-types"><span class="label menu-item-label menu-item-singular-label"><?php _e( 'Tagged:', 'totem' ); ?></span> <?php echo join( ', ', $tags ); ?></p>
			<?php endif; ?>
		</div>

		<div class="menu-item-description">
			<h2><?php _e( 'Description', 'totem' ); ?></h2>
			<p><?php echo $desc; ?></p>
		</div>

		<?php

		// Item options.
		if ( $options ) :
			$options_count = count( $options );
			if ( $options_count > 1 ) {
				$options_heading = __( 'Options', 'totem' );
			} else {
				$options_heading = __( 'Option', 'totem' );
			}
		?>
		<div class="menu-item-options">

			<h3><?php echo $options_heading; ?></h3>

			<?php
			foreach ( $options as $option ) {
				$option_desc[] = $option['menu_item_option'];
			} ?>
			<p><?php echo join( ', ', $option_desc ); ?></p>
		</div>
		<?php endif; ?>

		<?php

		// Item sides.
		if ( $sides ) :

			$sides_count = count( $sides );
			if ( $sides_count > 1 ) {
				$sides_heading = __( 'Sides', 'totem' );
			} else {
				$sides_heading = __( 'Side', 'totem' );
			}
		?>
		<div class="menu-item-sides">

			<h3><?php echo $sides_heading; ?></h3>

			<?php
			foreach ( $sides as $side ) {
				$side_desc[] = $side['menu_item_side'];
			} ?>
			<p><?php echo join( ', ', $side_desc ); ?></p>
		</div>
		<?php endif; ?>

		<?php

		// Item prices.
		if ( $prices ) :

			$prices_count = count( $prices );
			if ( $prices_count > 1 ) {
				$price_heading = __( 'Prices', 'totem' );
				$price_class   = 'multiple-prices';
			} else {
				$price_heading = __( 'Price', 'totem' );
				$price_class   = 'single-price';
			}
		?>
		<div class="menu-item-prices <?php echo $price_class; ?>">

			<h3><?php echo $price_heading; ?></h3>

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

	<?php

	if ( $gallery ) :

		$gallery_size  = apply_filters( 'tmg_menu_item_gallery_size', 'large' );
		$carousel_size = apply_filters( 'tmg_menu_item_carousel_size', 'thumbnail' );

	?>
	<div><!-- Wrapper for StickyKit. -->
		<div id="menu-item-gallery" class="menu-item-gallery">

			<div class="slider image-gallery menu-item-image-gallery">
			<?php foreach( $gallery as $image ) : ?>
				<a href="<?php echo esc_url( $image['url'] ); ?>" data-fancybox="gallery" data-caption="<?php echo $image['caption']; ?>">
					<figure>
						<img src="<?php echo esc_url( $image['sizes'][$gallery_size] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" description="<?php echo $image['caption']; ?>" />
						<figcaption><?php echo $image['caption']; ?></figcaption>
					</figure>
				</a>
			<?php endforeach; ?>
			</div>

			<?php if ( 1 < count( $gallery ) ) : ?>
			<div class="slider image-carousel menu-item-image-carousel">
			<?php foreach( $gallery as $image ) : ?>
				<img src="<?php echo esc_url( $image['sizes'][$carousel_size] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" description="<?php echo $image['caption']; ?>" />
			<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<script>
			jQuery(document).ready( function($) {
				$( '.menu-item-image-gallery' ).slick( {
					adaptiveHeight : false,
					slidesToShow : 1,
					slidesToScroll : 1,
					autoplay: true,
					autoplaySpeed: 3000,
					arrows : false,
					fade : true,
					asNavFor : '.menu-item-image-carousel'
				} );
				$( '.menu-item-image-carousel' ).slick( {
					slidesToShow : 4,
					slidesToScroll : 1,
					asNavFor : '.menu-item-image-gallery',
					arrows : false,
					dots : true,
					pauseOnDotsHover : true,
					centerMode : false,
					focusOnSelect : true
				} );
			});
			</script>
		</div>
	</div>
	<?php

	elseif ( has_post_thumbnail() ) :

	?>
	<div><!-- Wrapper for StickyKit. -->
		<div id="menu-item-featured-image" class="menu-item-featured-image">
			<figure class="wp-caption menu-item-singular-image">
				<?php echo $image;  ?>
				<figcaption class="wp-caption-text menu-item-singular-caption-text"><?php echo wp_get_attachment_caption( get_post_thumbnail_id( get_the_ID() ) ); ?></figcaption>
			</figure>
		</div>
	</div>
	<?php endif; ?>
</div>
<?php

// Related menu items section.
if ( $related_items->have_posts() ) :

do_action( 'tmg/before_related_items' );
?>
<section class="related-menu-items related-menu-items-singular">

	<h3><?php _e( 'Related Menu Items', 'totem' ); ?></h3>

	<ul>
	<?php while ( $related_items->have_posts() ) : $related_items->the_post();

	if ( has_post_thumbnail() ) {

		if ( has_image_size( 'related-menu-item' ) ) {
			$related_size = 'related-menu-item';
		} elseif ( has_image_size( 'medium-video' ) ) {
			$related_size = 'medium-video';
		} else {
			$related_size = 'medium';
		}
		$related_src = apply_filters( 'related_menu_item_has_thumb_src', get_the_post_thumbnail_url( get_the_ID(), $related_size ) );
	} else {
		$related_src = apply_filters( 'related_menu_item_no_thumb_src', TMG_URL . 'assets/images/menu-item-medium.jpg' );
	}
	?>
		<li class="related-menu-item">
			<a href="<?php the_permalink(); ?>">
				<figure class="wp-caption related-menu-item-figure">
					<img src="<?php echo $related_src; ?>" alt="<?php echo wp_strip_all_tags( get_the_title(), true ); ?>" />
					<figcaption class="wp-caption-text related-menu-item-caption-text"><?php the_title(); ?></figcaption>
				</figure>
			</a>
		</li>
	<?php endwhile; ?>
	</ul>
</section><!-- .related-menu-items -->
<?php

do_action( 'tmg/after_related_items' );

endif; // $related_items->have_posts()
wp_reset_postdata();

?>
<script>
jQuery(document).ready( function($) {

	$( '#menu-item-gallery, #menu-item-featured-image' ).stick_in_parent({
		offset_top   : 120,
		recalc_every : 1
	});

	$(window).resize( function() {

		var windowSize = $(window).width();

		if ( windowSize <= 768 ) {
			$( '#menu-item-gallery, #menu-item-featured-image' ).trigger( 'sticky_kit:detach' ).css( 'position', 'relative' );
		}

		if ( windowSize > 768 ) {
			$( '#menu-item-gallery, #menu-item-featured-image' ).stick_in_parent({
				offset_top   : 120,
				recalc_every : 1
			});
		}
	});
});
</script>
