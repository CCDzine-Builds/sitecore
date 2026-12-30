<?php
/**
 * Content settings fields
 *
 * @package    Site_Core
 * @subpackage Classes
 * @category   Settings
 * @since      1.0.0
 */

namespace SiteCore\Classes\Settings;

class Settings_Fields_Content extends Settings_Fields {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$fields = [
			[
				'id'       => 'remove_blog',
				'title'    => __( 'Remove Blog', 'sitecore' ),
				'callback' => [ $this, 'remove_blog_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Check to entirely remove the blogging feature and associated content or widgets.', 'sitecore' ),
					'class'       => 'content-field'
				]
			],
			[
				'id'       => 'type_tax_sort_order',
				'title'    => __( 'Post Types & Taxonomies Sort Order', 'sitecore' ),
				'callback' => [ $this, 'type_tax_sort_order_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Check to enable drag & drop sort order of post types and taxonomies.', 'sitecore' ),
					'class'       => 'content-field'
				]
			],
			[
				'id'       => 'enable_tinymce_editor',
				'title'    => __( 'Enable Classic Editor', 'sitecore' ),
				'callback' => [ $this, 'enable_tinymce_editor_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Check to disable the block editor in favor of the rich text editor.', 'sitecore' ),
					'class'       => 'content-field'
				]
			],
			[
				'id'       => 'enable_classic_widgets',
				'title'    => __( 'Enable Classic Widgets', 'sitecore' ),
				'callback' => [ $this, 'enable_classic_widgets_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Check to disable block widgets in favor of classic widgets.', 'sitecore' ),
					'class'       => 'content-field'
				]
			],
			[
				'id'       => 'enable_link_manager',
				'title'    => __( 'Enable Classic Links', 'sitecore' ),
				'callback' => [ $this, 'enable_link_manager_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Check to enable the link manager and links widget.', 'sitecore' ),
					'class'       => 'content-field'
				]
			],
			[
				'id'       => 'enable_text_domain',
				'title'    => __( 'Enable Translations', 'sitecore' ),
				'callback' => [ $this, 'enable_text_domain_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Fetch translation files if provided. Otherwise loads only US English.', 'sitecore' ),
					'class'       => 'admin-field'
				]
			],
			[
				'id'       => 'enable_meta_tags',
				'title'    => __( 'Enable Meta Tags', 'sitecore' ),
				'callback' => [ $this, 'enable_meta_tags_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Add frontend meta data tags for SEO and embed display.', 'sitecore' ),
					'class'       => 'admin-field'
				]
			],
			[
				'id'       => 'enable_structured_data',
				'title'    => __( 'Enable Structured Data', 'sitecore' ),
				'callback' => [ $this, 'enable_structured_data_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Add frontend structured data to the head.', 'sitecore' ),
					'class'       => 'admin-field'
				]
			],
			[
				'id'       => 'posts_to_news',
				'title'    => __( 'Change Posts to News', 'sitecore' ),
				'callback' => [ $this, 'posts_to_news_callback' ],
				'page'     => 'custom-features',
				'section'  => 'scp-settings-section-admin-content',
				'type'     => 'checkbox',
				'args'     => [
					'description' => __( 'Check to change blog posts to news posts.', 'sitecore' ),
					'class'       => 'content-field'
				]
			]
		];

		parent :: __construct(
			null,
			$fields
		);
	}

	/**
	 * Sanitize Remove Blog field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function remove_blog_sanitize() {

		$option = get_option( 'remove_blog', false );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return apply_filters( 'scp_remove_blog', $option );
	}

	/**
	 * Sanitize Sort Order field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function type_tax_sort_order_sanitize() {

		$option = get_option( 'type_tax_sort_order', false );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return apply_filters( 'scp_type_tax_sort_order', $option );
	}

	/**
	 * Enable Classic Editor field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function enable_tinymce_editor_sanitize() {

		$option = get_option( 'enable_tinymce_editor', true );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return apply_filters( 'scp_enable_tinymce_editor', $option );
	}

	/**
	 * Sanitize Block Widgets field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function enable_classic_widgets_sanitize() {

		$option = get_option( 'enable_classic_widgets', true );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return apply_filters( 'scp_enable_classic_widgets', $option );
	}

	/**
	 * Sanitize Link Manager field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function enable_link_manager_sanitize() {

		$option = get_option( 'enable_link_manager', false );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return apply_filters( 'scp_enable_link_manager', $option );
	}

	/**
	 * Sanitize Enable Translations field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function enable_text_domain_sanitize() {

		$option = get_option( 'enable_text_domain', true );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return $option;
	}

	/**
	 * Sanitize Enable Meta Tags field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function enable_meta_tags_sanitize() {

		$option = get_option( 'enable_meta_tags', true );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return $option;
	}

	/**
	 * Sanitize Enable Structured Data field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function enable_structured_data_sanitize() {

		$option = get_option( 'enable_structured_data', true );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return $option;
	}

	/**
	 * Sanitize Posts to News field
	 *
	 * @since  1.0.0
	 * @access public
	 * @return boolean
	 */
	public function posts_to_news_sanitize() {

		$option = get_option( 'posts_to_news', false );
		if ( true == $option ) {
			$option = true;
		} else {
			$option = false;
		}
		return apply_filters( 'scp_posts_to_news', $option );
	}

	/**
	 * Remove Blog field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function remove_blog_callback() {

		$fields   = $this->settings_fields;
		$order    = 0;
		$field_id = $fields[$order]['id'];
		$option   = $this->remove_blog_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';

		echo $html;
	}

	/**
	 * Sort Order field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function type_tax_sort_order_callback() {

		$fields   = $this->settings_fields;
		$order    = 1;
		$field_id = $fields[$order]['id'];
		$option   = $this->type_tax_sort_order_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';

		echo $html;
	}

	/**
	 * Classic editor field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enable_tinymce_editor_callback() {

		$fields   = $this->settings_fields;
		$order    = 2;
		$field_id = $fields[$order]['id'];
		$option   = $this->enable_tinymce_editor_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';

		echo $html;
	}

	/**
	 * Block widgets field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enable_classic_widgets_callback() {

		$fields   = $this->settings_fields;
		$order    = 3;
		$field_id = $fields[$order]['id'];
		$option   = $this->enable_classic_widgets_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';

		echo $html;
	}

	/**
	 * Link manager field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enable_link_manager_callback() {

		$fields   = $this->settings_fields;
		$order    = 4;
		$field_id = $fields[$order]['id'];
		$option   = $this->enable_link_manager_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';
		$html .= sprintf(
			'<p class="description">%s <a href="%s" target="_blank" rel="nofollow noindex">%s</a></p>',
			__( 'More information at', 'sitecore' ),
			esc_url( 'https://codex.wordpress.org/Links_Manager' ),
			'https://codex.wordpress.org/Links_Manager'
		);

		echo $html;
	}

	/**
	 * Enable Translations field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enable_text_domain_callback() {

		$fields   = $this->settings_fields;
		$order    = 5;
		$field_id = $fields[$order]['id'];
		$option   = $this->enable_text_domain_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';
		$html .= sprintf(
			'<p class="description">%s</p>',
			__( 'The <code>pre_load_textdomain</code> filter returns true or false.', 'sitecore' )
		);

		echo $html;
	}

	/**
	 * Enable Meta Tags field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enable_meta_tags_callback() {

		$fields   = $this->settings_fields;
		$order    = 6;
		$field_id = $fields[$order]['id'];
		$option   = $this->enable_meta_tags_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';
		$html .= sprintf(
			'<p class="description">%s</p>',
			__( 'Adds a tab under Content in the admin menu.', 'sitecore' )
		);

		echo $html;
	}

	/**
	 * Enable Structured Data field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enable_structured_data_callback() {

		$fields   = $this->settings_fields;
		$order    = 7;
		$field_id = $fields[$order]['id'];
		$option   = $this->enable_structured_data_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';

		echo $html;
	}

	/**
	 * Posts to News field callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function posts_to_news_callback() {

		$fields   = $this->settings_fields;
		$order    = 8;
		$field_id = $fields[$order]['id'];
		$option   = $this->posts_to_news_sanitize();

		$html = sprintf(
			'<fieldset><legend class="screen-reader-text">%s</legend>',
			$fields[$order]['title']
		);
		$html .= sprintf(
			'<label for="%s">',
			$field_id
		);
		$html .= sprintf(
			'<input type="checkbox" id="%s" name="%s" value="1" %s /> %s',
			$field_id,
			$field_id,
			checked( 1, $option, false ),
			$fields[$order]['args']['description']
		);
		$html .= '</label></fieldset>';

		echo $html;
	}
}
