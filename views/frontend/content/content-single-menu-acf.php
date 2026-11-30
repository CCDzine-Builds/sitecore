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
$period  = get_field( 'menu_period', get_the_ID() );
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

/**
 * Menu service time(s)
 */
$served = null;

// Served all day, every day.
if ( 'all_every' == $period ) {
	$served = sprintf(
		'<p class="menu-service"><span class="label menu-label menu-singular-label">%s</span> %s</p>',
		__( 'Served:', 'totem' ),
		__( 'All Day', 'totem' )
	);

} elseif ( 'all_day' == $period ) {

	$days = get_field( 'menu_all_day_specific' );

	if ( $days ) {
		$day_served = [];
		foreach ( $days as $day ) {
			$day_served[] = $day['label'];
		}

		$served = sprintf(
			'<p class="menu-service"><span class="label menu-label menu-singular-label">%s</span> %s</p>',
			__( 'Served All Day:', 'totem' ),
			join( ', ', $day_served )
		);
	}

} elseif ( 'fixed' == $period ) {

	$times = get_field( 'menu_service_times' );

	if ( $times ) {
		$served = '<ul class="menu-service-list">';
		foreach ( $times as $time ) {

			$open_time  = $time['menu_start_opening'];
			$close_time = $time['menu_end_closing'];

			// If start at opening, end at closing.
			if ( $open_time && $close_time ) {
				$served .= sprintf(
					__( '<li><span class="label menu-label menu-singular-label">%s:</span> %s - %s</li>', 'totem' ),
					$time['menu_time_description'],
					__( 'Opening Time', 'totem' ),
					__( 'Closing Time', 'totem' )
				);

			// If start at opening, end specific time.
			} elseif ( $open_time && ! $close_time ) {
				$served .= sprintf(
					__( '<li><span class="label menu-label menu-singular-label">%s:</span> %s - %s</li>', 'totem' ),
					$time['menu_time_description'],
					__( 'Opening Time', 'totem' ),
					$time['menu_time_end']
				);

			// If start at a specific time, end closing time.
			} elseif ( ! $open_time && $close_time ) {
				$served .= sprintf(
					__( '<li><span class="label menu-label menu-singular-label">%s:</span> %s - %s</li>', 'totem' ),
					$time['menu_time_description'],
					$time['menu_time_start'],
					__( 'Closing Time', 'totem' )
				);

			// Start and end at specific times.
			} else {
				$served .= sprintf(
					__( '<li><span class="label menu-label menu-singular-label">%s:</span> %s - %s</li>', 'totem' ),
					$time['menu_time_description'],
					$time['menu_time_start'],
					$time['menu_time_end']
				);
			}
		}
		$served .= '</ul>';
	}

} elseif ( 'special' == $period ) {

	$served = sprintf(
		'<p class="menu-service"><span class="label menu-label menu-singular-label">%s</span></p>',
		__( 'Occasions Served:', 'totem' )
	);

	if ( have_rows( 'menu_occasions' ) ) :
		$served .= '<ul class="menu-service-list">';
		while ( have_rows( 'menu_occasions' ) ) : the_row();

			$get_date   = get_sub_field( 'occasion_date' );
			$time_start = get_sub_field( 'menu_time_start' );
			$time_end   = get_sub_field( 'menu_time_end' );

			// If only one day is selected.
			if ( $get_date && $get_date['start'] && ! $get_date['end'] ) {
				$date = sprintf(
					' <br /><date>%s</date>',
					$get_date['start']
				);

			// If a date range is selected.
			} elseif ( $get_date && $get_date['start'] && $get_date['end'] ) {
				$date = sprintf(
					' <br /><date>%s</date> - <date>%s</date>',
					$get_date['start'],
					$get_date['end']
				);
			} else {
				$date = null;
			}

			// If start and end times.
			if ( $time_start && $time_end ) {
				$times = sprintf(
					' <br /><time>%s</time> - <time>%s</time>',
					$time_start,
					$time_end
				);

			// If just a start time.
			} elseif ( $time_start ) {
				$times = sprintf(
					' <br />%s <time>%s</time>',
					__( 'Starting', 'totem' ),
					$time_start
				);
			} else {
				$times = null;
			}

			$served .= sprintf(
				__( '<li><span class="label menu-label menu-singular-label">%s</span>%s%s</li>', 'totem' ),
				get_sub_field( 'occasion_name' ),
				$date,
				$times
			);

		endwhile;
		$served .= '</ul>';
	endif;

}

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
		<?php echo $served; ?>
		<?php echo $desc; ?>
	</div>
	<?php

	if ( $gallery && ! $no_featured ) :

		$gallery_size  = apply_filters( 'tmg_menu_item_gallery_size', 'large' );
		$carousel_size = apply_filters( 'tmg_menu_item_carousel_size', 'thumbnail' );

	?>
	<div><!-- Wrapper for StickyKit. -->
		<div id="menu-gallery" class="menu-gallery">

			<div class="slider image-gallery menu-image-gallery">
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
			<div class="slider image-carousel menu-image-carousel">
			<?php foreach( $gallery as $image ) : ?>
				<img src="<?php echo esc_url( $image['sizes'][$carousel_size] ); ?>" alt="<?php echo esc_attr( $image['alt'] ); ?>" description="<?php echo $image['caption']; ?>" />
			<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<script>
			jQuery(document).ready( function($) {
				$( '.menu-image-gallery' ).slick( {
					adaptiveHeight : false,
					slidesToShow : 1,
					slidesToScroll : 1,
					autoplay: true,
					autoplaySpeed: 3000,
					arrows : false,
					fade : true,
					asNavFor : '.menu-image-carousel'
				} );
				$( '.menu-image-carousel' ).slick( {
					slidesToShow : 4,
					slidesToScroll : 1,
					asNavFor : '.menu-image-gallery',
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

	elseif ( has_post_thumbnail() && ! $no_featured ) :

	?>
	<div><!-- Wrapper for StickyKit. -->
		<div id="menu-featured-image" class="menu-featured-image">
			<figure class="wp-caption menu-singular-image">
				<?php echo $image;  ?>
				<figcaption class="wp-caption-text menu-singular-caption-text"><?php echo wp_get_attachment_caption( get_post_thumbnail_id( get_the_ID() ) ); ?></figcaption>
			</figure>
		</div>
	</div>
	<?php endif; ?>
</div>
<?php

/**
 * Menu items
 *
 * List of the items associated with this menu.
 */
if ( ! empty( $menu_items ) ) :

?>

<?php printf(
	'<h3 class="menu-page-menu_items-heading">%s %s</h3>',
	get_the_title( get_the_ID() ),
	__( 'Menu', 'totem' )
); ?>

<div class="content-loop archive-loop menu_item-archive-loop">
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

		<header class="entry-header">
			<h2 class="entry-title"><a href="<?php echo get_permalink( $item->ID ); ?>"><?php echo get_the_title( $item->ID ); ?></a></h2>
		</header>

		<div class="entry-content" itemprop="articleBody">
			<div class="menu-item-content menu-item-list-content">
				<div class="menu-item-list-image-link">
					<?php if ( has_post_thumbnail( $item->ID ) ) : ?>
					<a href="<?php the_permalink( $item->ID ); ?>">
						<figure class="wp-caption menu-item-archive-image">
							<?php echo $image; ?>
							<figcaption class="wp-caption-text figcaption-maybe-hide menu-item-archive-caption-text"><?php echo wp_get_attachment_caption( get_post_thumbnail_id( $item->ID ) ); ?></figcaption>
						</figure>
					</a>
					<?php endif; ?>

					<?php
					printf(
						'<p class="menu-item-link"><a class="button" href="%s">%s</a></p>',
						get_permalink( $item->ID ),
						__( 'Details', 'totem' )
					); ?>
				</div>

				<div class="menu-item-list-description">
					<p class="menu-item-description"><?php echo wp_trim_words( $item_desc, 30, '&hellip;' ); ?></p>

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
						<div class="menu-item-prices <?php echo $price_class; ?>">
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

?>
<script>
jQuery(document).ready( function($) {

	$( '#menu-gallery, #menu-featured-image' ).stick_in_parent({
		offset_top   : 120,
		recalc_every : 1
	});

	$(window).resize( function() {

		var windowSize = $(window).width();

		if ( windowSize <= 768 ) {
			$( '#menu-gallery, #menu-featured-image' ).trigger( 'sticky_kit:detach' ).css( 'position', 'relative' );
		}

		if ( windowSize > 768 ) {
			$( '#menu-gallery, #menu-featured-image' ).stick_in_parent({
				offset_top   : 120,
				recalc_every : 1
			});
		}
	});
});
</script>
