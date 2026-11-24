<?php
/**
 * Custom dashboard panel ACF output
 *
 * @package    Totem
 * @subpackage Views
 * @category   Widgets
 * @since      1.0.0
 */

namespace Totem\Views;

// Get user data.
$current_user = wp_get_current_user();
$user_name    = $current_user->display_name;

// Get post type objects for labels & icons.
$menu_item = get_post_type_object( 'menu_item' );
$menu_type = get_taxonomy( 'menu_type' );
$menus     = get_post_type_object( 'menu' );
$event     = get_post_type_object( 'event' );
$recurring = get_post_type_object( 'event-recurring' );
$location  = get_post_type_object( 'location' );
$page      = get_post_type_object( 'page' );

// Get page IDs & slugs.
$front_show   = get_option( 'show_on_front' );
$front_id     = get_option( 'page_on_front' );
$info_page    = get_page_by_path( 'info' );
$store_page   = get_page_by_path( 'store' );
$contact_page = get_page_by_path( 'contact' );
$contact_id   = $contact_page->ID;

// Use the `info` slug before the `store` slug.
if ( $info_page ) {
	$info_id = $info_page->ID;
} elseif ( $store_page ) {
	$info_id = $store_page->ID;
} else {
	$info_id = null;
}

// Contact page ID.
if ( $contact_page ) {
	$contact_id = $contact_page->ID;
} else {
	$contact_id = null;
}

// This content is only for the Contributor user role or greater.
if ( ! current_user_can( 'edit_posts' ) ) {
	return;
}

?>
<main id="dashboard-integrated-content" class="totem-dashboard-content-wrapper">

	<section class="totem-dashboard-section">
		<h2><?php _e( 'Menu', 'totem' ); ?></h2>
		<p class="description"><?php _e( 'Manage menus, menu items, and organize by type.', 'totem' ); ?></p>

		<ul class="totem-dashboard-actions">
			<li>
				<h3><?php echo $menu_item->labels->menu_name; ?></h3>
				<div class="totem-dashboard-actions-icon menu-item-icon"><span class="dashicons <?php echo $menu_item->menu_icon; ?>"></span></div>
				<p>
					<a href="<?php echo admin_url( 'post-new.php?post_type=menu_item' ); ?>"><?php _e( 'Add New', 'totem' ); ?></a>
					<a href="<?php echo admin_url( 'edit.php?post_type=menu_item' ); ?>"><?php _e( 'Manage', 'totem' ); ?></a>
				</p>
			</li>
			<li>
				<h3><?php echo $menu_type->labels->menu_name; ?></h3>
				<div class="totem-dashboard-actions-icon menu-item-icon"><span class="dashicons dashicons-index-card"></span></div>
				<p>
					<a href="<?php echo admin_url( 'edit-tags.php?taxonomy=menu_type' ); ?>"><?php _e( 'Manage Types', 'totem' ); ?></a>
				</p>
			</li>
			<li>
				<h3><?php echo $menus->labels->menu_name; ?></h3>
				<div class="totem-dashboard-actions-icon menu-item-icon"><span class="dashicons <?php echo $menus->menu_icon; ?>"></span></div>
				<p>
					<a href="<?php echo admin_url( 'post-new.php?post_type=menu' ); ?>"><?php _e( 'Add New', 'totem' ); ?></a>
					<a href="<?php echo admin_url( 'edit.php?post_type=menu' ); ?>"><?php _e( 'Manage', 'totem' ); ?></a>
				</p>
			</li>
			<li>
				<h3><?php _e( 'Manage Menus', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon menu-item-icon"><span class="dashicons dashicons-clipboard"></span></div>
				<p>
					<a href="<?php echo admin_url( 'admin.php?page=totem-menu' ); ?>"><?php _e( 'Settings', 'totem' ); ?></a>
					<a href="<?php echo admin_url( 'admin.php?page=totem-menu' ); ?>"><?php _e( 'Help', 'totem' ); ?></a>
				</p>
			</li>
		</ul>
	</section>
	<?php

	// If the Events Manager plugin is active.
	if ( is_plugin_active( 'events-manager/events-manager.php' ) && current_user_can( 'edit_events' ) ) :

	?>
	<section class="totem-dashboard-section">
		<h2><?php _e( 'Events', 'totem' ); ?></h2>
		<p class="description"><?php _e( 'Manage the events section of the website.', 'totem' ); ?></p>

		<ul class="totem-dashboard-actions">
			<?php if ( current_user_can( 'edit_events' ) ) : ?>
			<li>
				<h3><?php echo $event->labels->menu_name; ?></h3>
				<div class="totem-dashboard-actions-icon event-calendar-icon"><span class="dashicons dashicons-calendar-alt"></span></div>
				<p>
					<a href="<?php echo admin_url( 'post-new.php?post_type=event' ); ?>"><?php _e( 'Add New', 'totem' ); ?></a>
					<a href="<?php echo admin_url( 'edit.php?post_type=event' ); ?>"><?php _e( 'Manage', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
			<?php if ( current_user_can( 'edit_recurring_events' ) ) : ?>
			<li>
				<h3><?php echo $recurring->labels->menu_name; ?></h3>
				<div class="totem-dashboard-actions-icon event-recurring-icon"><span class="dashicons dashicons-update"></span></div>
				<p>
					<a href="<?php echo admin_url( 'post-new.php?post_type=event-recurring' ); ?>"><?php _e( 'Add New', 'totem' ); ?></a>
					<a href="<?php echo admin_url( 'edit.php?post_type=event-recurring' ); ?>"><?php _e( 'Manage', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
			<?php if ( current_user_can( 'edit_events' ) ) : ?>
			<li>
				<h3><?php _e( 'Event Categories', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon category-icon"><span class="dashicons dashicons-category"></span></div>
				<p>
					<a href="<?php echo admin_url( 'edit-tags.php?taxonomy=event-categories&post_type=event' ); ?>"><?php _e( 'Manage Categories', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
			<?php if ( current_user_can( 'manage_bookings' ) ) : ?>
			<li>
				<h3><?php _e( 'Bookings', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon booking-icon"><span class="dashicons dashicons-tickets-alt"></span></div>
				<p>
					<a href="<?php echo admin_url( 'edit.php?post_type=event&page=events-manager-bookings' ); ?>"><?php _e( 'Manage Bookings', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
		</ul>
	</section>
	<?php endif; // If Events Manager. ?>
	<section class="totem-dashboard-section">
		<h2><?php _e( 'Other Content', 'totem' ); ?></h2>
		<p class="description"><?php _e( 'Manage the front page and other pages of the website.', 'totem' ); ?></p>
		<ul class="totem-dashboard-actions">
			<?php if ( 'page' == $front_show ) : ?>
			<li>
				<h3><?php _e( 'Front Page', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon front-page-icon"><span class="dashicons dashicons-admin-home"></span></div>
				<p>
					<a href="<?php echo admin_url( 'post.php?post=' . $front_id . '&action=edit' ); ?>"><?php _e( 'Manage Content', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
			<li>
				<h3><?php _e( 'Images', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon media-icon"><span class="dashicons dashicons-format-gallery"></span></div>
				<p>
					<a href="<?php echo admin_url( 'media-new.php' ); ?>"><?php _e( 'Add New', 'totem' ); ?></a>
					<a href="<?php echo admin_url( 'upload.php' ); ?>"><?php _e( 'Manage', 'totem' ); ?></a>
				</p>
			</li>
			<?php if ( is_plugin_active( 'simple-job-board/simple-job-board.php' ) && current_user_can( 'edit_others_posts' ) ) : ?>
			<li>
				<h3><?php _e( 'Job Board', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon job-board-icon"><span class="dashicons dashicons-id-alt"></span></div>
				<p>
					<a href="<?php echo admin_url( 'edit.php?post_type=jobpost&action=edit' ); ?>"><?php _e( 'Manage Job Board', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
			<?php if (
				class_exists( 'acf_pro' ) &&
				class_exists( 'Totem\Classes\Vendor\ACF_Manage_Site' ) &&
				current_user_can( 'edit_others_posts' )
			) : ?>
			<li>
				<h3><?php _e( 'Manage Site', 'totem' ); ?></h3>
				<div class="totem-dashboard-actions-icon manage-site-icon"><span class="dashicons dashicons-dashboard"></span></div>
				<p>
					<a href="<?php echo admin_url( 'index.php?page=manage-website' ); ?>"><?php _e( 'Manage Site Details', 'totem' ); ?></a>
				</p>
			</li>
			<?php endif; ?>
		</ul>
	</section>
</main>
