<?php
/**
 * Form fields for admin settings users tab
 *
 * @package    Site_Core
 * @subpackage Views
 * @category   Forms
 * @since      1.0.0
 */

namespace SiteCore\Views\Admin;

use SiteCore\Classes\Settings as Settings;

$settings = new Settings\Settings_Fields_Admin_Users;

settings_fields( 'custom-features' );

?>
<?php do_action( 'scp_before_admin_users_settings' ); ?>

<fieldset id="user-settings-options" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'User Options', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Multiple User Roles', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_multi_user_roles_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Custom User Avatars', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_user_avatars_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Email From Text', 'sitecore' ); ?></th>
				<td>
					<?php $settings->email_from_name_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<fieldset id="user-settings-ui" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'User Interface', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Disable Admin Color Schemes', 'sitecore' ); ?></th>
				<td>
					<?php $settings->disable_admin_color_schemes_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Disable Toolbar', 'sitecore' ); ?></th>
				<td>
					<?php $settings->disable_user_toolbar_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<?php do_action( 'scp_after_admin_users_settings' ); ?>
