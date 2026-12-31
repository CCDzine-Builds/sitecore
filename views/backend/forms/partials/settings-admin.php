<?php
/**
 * Form fields for admin settings tab
 *
 * @package    Site_Core
 * @subpackage Views
 * @category   Forms
 * @since      1.0.0
 */

namespace SiteCore\Views\Admin;

use SiteCore\Classes\Settings as Settings;
use SiteCore\Compatibility as Compat;

use function SiteCore\Core\{
	is_classicpress,
	can_fse
};

$settings  = new Settings\Settings_Fields_Admin;
$dashboard = new Settings\Settings_Fields_Admin_Dashboard;

// Determine whether blocks are used.
$editor_replace     = get_option( 'editor-options-replace' );
$editor_allow_users = get_option( 'editor-options-allow-users' );
$show_blocks        = false;

if ( 'block' == $editor_replace || ( 'tinymce' == $editor_replace && 'allow' == $editor_allow_users ) ) {
	$show_blocks = true;
}

settings_fields( 'custom-features' );

?>
<?php do_action( 'scp_before_admin_settings' ); ?>

<fieldset id="admin-settings-menu" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Admin Menu', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<?php if ( ! can_fse() ) : ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Link Positions', 'sitecore' ); ?></th>
				<td>
					<?php $settings->admin_menu_menus_top_callback(); ?><br />
					<?php $settings->admin_menu_widgets_top_callback(); ?>
				</td>
			</tr>
			<?php endif; ?>
			<?php if ( ! is_classicpress() && $show_blocks ) : ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Content Types', 'sitecore' ); ?></th>
				<td>
					<p><?php _e( 'These content types are normally hidden from the admin menu.', 'sitecore' ); ?></p>
					<?php $settings->admin_menu_nav_blocks_callback(); ?><br />
					<?php $settings->admin_menu_reuse_blocks_callback(); ?>
				</td>
			</tr>
			<?php endif; ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Custom Order', 'sitecore' ); ?></th>
				<td>
					<?php $settings->admin_menu_custom_order_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<fieldset id="admin-settings-dashboard" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Dashboard', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tr id="enable_custom_dashboard_wrap" class="admin-field">
			<th scope="row"><?php _e( 'Custom Dashboard', 'sitecore' ); ?></th>
			<td>
				<?php $dashboard->enable_custom_dashboard_callback(); ?>
			</td>
		</tr>
		<?php if ( Compat\fields_plugin_active() ) : ?>
		<tr id="enable_dashboard_tabs_wrap" class="admin-field">
			<th scope="row"><?php _e( 'ACF Dashboard Tabs', 'sitecore' ); ?></th>
			<td>
				<?php $dashboard->enable_dashboard_tabs_callback(); ?>
			</td>
		</tr>
		<?php endif; ?>
	</table>
</fieldset>

<?php
/**
 * This plugin was developed alongside a theme boilerplate.
 * That theme also has an admin header so do not load
 * the admin header tab.
 *
 * Delete this condition as needed.
 */
if ( ! get_theme_mod( SCP_THEME_PREFIX . 'admin_header' ) ) : ?>
<fieldset id="admin-settings-header" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Page Header', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<?php
		do_settings_fields( 'custom-features',
		'scp-settings-section-admin-header' );
		?>
	</table>
</fieldset>
<?php endif; ?>

<fieldset id="admin-settings-footer" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Page Footer', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<?php
		do_settings_fields( 'custom-features',
		'scp-settings-section-admin-footer' );
		?>
	</table>
</fieldset>

<?php do_action( 'scp_after_admin_settings' ); ?>
