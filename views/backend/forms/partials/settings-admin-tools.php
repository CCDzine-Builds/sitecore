<?php
/**
 * Form fields for admin settings tools tab
 *
 * @package    Site_Core
 * @subpackage Views
 * @category   Forms
 * @since      1.0.0
 */

namespace SiteCore\Views\Admin;

use SiteCore\Classes\Settings as Settings;

use function SiteCore\Core\{
	can_ai,
	can_fse
};

$settings = new Settings\Settings_Fields_Tools;

settings_fields( 'custom-features' );

?>
<?php do_action( 'scp_before_admin_users_settings' ); ?>

<fieldset id="user-settings-options" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Core Tools', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Update in Progress', 'sitecore' ); ?></th>
				<td>
					<?php $settings->fix_update_in_progress_callback(); ?>
				</td>
			</tr>
			<?php if ( can_ai() ) : ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Disable AI', 'sitecore' ); ?></th>
				<td>
					<?php $settings->disable_ai_callback(); ?>
				</td>
			</tr>
			<?php endif; ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Disable Site Health', 'sitecore' ); ?></th>
				<td>
					<?php $settings->disable_site_health_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Disable FloC', 'sitecore' ); ?></th>
				<td>
					<?php $settings->disable_floc_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<fieldset id="user-settings-ui" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Development Tools', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Theme Test Drive', 'sitecore' ); ?></th>
				<td>
					<?php $settings->theme_test_drive_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Direction Switcher', 'sitecore' ); ?></th>
				<td>
					<?php $settings->direction_switch_callback(); ?>
				</td>
			</tr>
			<?php if ( ! can_fse() ) : ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Customizer Reset', 'sitecore' ); ?></th>
				<td>
					<?php $settings->customizer_reset_callback(); ?>
				</td>
			</tr>
			<?php endif; ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Sample Files', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_sample_files_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<?php do_action( 'scp_after_admin_users_settings' ); ?>
