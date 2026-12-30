<?php
/**
 * Content settings tab
 *
 * @package    Site_Core
 * @subpackage Views
 * @category   Forms
 * @since      1.0.0
 */

namespace SiteCore\Views\Admin;

use SiteCore\Classes\Settings as Settings;

$settings = new Settings\Settings_Fields_Content;

settings_fields( 'custom-features' );

?>
<?php do_action( 'scp_before_content_settings' ); ?>

<fieldset id="content-settings-types" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Content Types', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Remove Blog', 'sitecore' ); ?></th>
				<td>
					<?php $settings->remove_blog_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Sort Post Types & Taxonomies', 'sitecore' ); ?></th>
				<td>
					<?php $settings->type_tax_sort_order_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<fieldset id="content-settings-options" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Content Options', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<?php if ( ! get_option( 'remove_blog' ) ) : ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Change Posts to News', 'sitecore' ); ?></th>
				<td>
					<?php $settings->posts_to_news_callback(); ?>
				</td>
			</tr>
			<?php endif; ?>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Classic Editor', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_tinymce_editor_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Classic Widgets', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_classic_widgets_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Classic Links', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_link_manager_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Translations', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_text_domain_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<fieldset id="content-settings-seo" class="tabs-fieldset">

	<legend class="tabs-legend"><?php _e( 'Search Engines', 'sitecore' ); ?></legend>

	<table class="form-table" role="presentation">
		<tbody>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Meta Tags', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_meta_tags_callback(); ?>
				</td>
			</tr>
			<tr class="admin-field">
				<th scope="row"><?php _e( 'Enable Structured Data', 'sitecore' ); ?></th>
				<td>
					<?php $settings->enable_structured_data_callback(); ?>
				</td>
			</tr>
		</tbody>
	</table>
</fieldset>

<?php do_action( 'scp_after_content_settings' ); ?>
