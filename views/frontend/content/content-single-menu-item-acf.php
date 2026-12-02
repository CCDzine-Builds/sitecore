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
$options = get_field( 'menu_item_options_groups', get_the_ID() );
$sides   = get_field( 'menu_item_sides', get_the_ID() );
$types   = get_field( 'menu_item_types', get_the_ID() );
$menus   = get_field( 'menu_item_menus', get_the_ID() );

if ( has_image_size( 'large-thumbnail' ) ) {
	$size = 'large-thumbnail';
} else {
	$size = 'thumbnail';
}
$size = apply_filters( 'tmg_menu_item_single_image_size', $size );

// Post thumbnail image element.
$img_id  = get_post_thumbnail_id( get_the_ID() );
$img_alt = get_post_meta( $img_id , '_wp_attachment_image_alt', true );
$img_url = get_the_post_thumbnail_url( get_the_ID(), 'full' );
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

// Layout class if images.
if ( has_post_thumbnail() || $gallery ) {
	$layout = 'has-media';
} else {
	$layout = 'no-media';
}

?>
<div id="menu-item-<?php echo get_the_ID(); ?>" class="menu-item-content menu-item-singular-content <?php echo $layout . ' ' . join( ' ', $menu_class ); ?>">
	<div class="menu-item-details">
		<div class="menu-item-description">
			<?php echo $desc; ?>

			<?php if ( $prices ) : ?>
			<div class="menu-item-prices">
				<ul>
				<?php
				foreach ( $prices as $price ) :
					$price_desc = $price['menu_item_price_desc'];

					?>
					<li>
						<span class="menu-item-price"><?php echo '$' . $price['menu_item_price']; ?></span>
						<?php if ( $price_desc ) : ?>
						<span class="menu-item-price-desc"><?php echo $price_desc; ?></span>
					<?php endif; ?>
					</li>
				<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>
		</div>
		<?php if ( has_post_thumbnail() ) : ?>
		<div id="menu-item-featured-image" class="menu-item-featured-image">
			<a href="<?php echo $img_url ?>" data-fancybox>
				<?php echo $image; ?>
			</a>
		</div>
		<?php endif; ?>
	</div>

	<?php
	// Item options.
	if ( $options ) :
		$options_count = count( $options );
	?>
	<div class="menu-item-options">
		<?php
		foreach ( $options as $group ) {
			echo '<div class="menu-item-option">';
			printf(
				'<h3>%s</h3>',
				$group['menu_item_options_group_heading']
			);
			$list = [];
			foreach ( $group['menu_item_options_group_list'] as $option => $entry ) {
				$list[] = $entry ["menu_item_options_group_option"];
			}
			printf(
				'<p>%s</p>',
				implode( ', ', $list )
			);
			echo '</div>';
		} ?>
	</div>
	<?php endif; ?>

	<div class="menu-item-meta">
		<?php if ( $menus ) :

		?>
		<p class="menu-item-served"><span class="label menu-item-label menu-item-singular-label"><?php _e( 'Menus:', 'totem' ); ?></span> <?php echo join( ', ', $served ); ?></p>
		<?php

		endif;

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
</div>
