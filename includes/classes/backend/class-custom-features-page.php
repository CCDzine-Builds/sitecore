<?php
/**
 * Admin settings page
 *
 * @package    Site_Core
 * @subpackage Classes
 * @category   Admin
 * @since      1.0.0
 */

namespace SiteCore\Classes\Admin;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Custom_Features_Page extends Add_Page {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$labels = [
			'page_title'  => __( 'Custom Website Features', 'sitecore' ),
			'menu_title'  => __( 'Features', 'sitecore' ),
			'description' => sprintf(
				__( 'These options are from the <a href="%s" target="_blank" rel="noopener noreferrer">%s</a> plugin developed specifically for this website.' ),
				SCP_CONFIG['plugin_url'],
				SCP_CONFIG['plugin_name']
			)
		];

		$options = [
			'settings'      => true,
			'menu_slug'     => 'custom-features',
			'parent_slug'   => 'options-general.php',
			'position'      => 8,
			'add_help'      => true,
			'tabs_hashtags' => true
		];

		parent :: __construct(
			$labels,
			$options,
			10
		);
	}

	/**
	 * Enqueue page scripts
	 *
	 * A bit of UI enhancement.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  string $hook The page ID.
	 * @return void
	 */
	public function admin_enqueue_scripts( $hook ) {

		// `settings_page_` added because of the settings parent.
		if ( 'settings_page_custom-features' !== $hook ) {
			return;
		}

		// Script suffix.
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$suffix = '';
		} else {
			$suffix = '.min';
		}

		wp_enqueue_script( 'scp-custom-features-page', SCP_URL . "assets/js/custom-features-page{$suffix}.js", [], null, true );
	}

	/**
	 * Tabbed content
	 *
	 * Add content to the tabbed section of the page.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function tabs() {

		$this->add_content_tab( [
			'id'         => 'admin',
			'capability' => 'manage_options',
			'tab'        => __( 'Admin' ),
			'heading'    => __( 'Website Admin' ),
			'content'    => '',
			'callback'   => [ $this, 'admin_tab' ]
		] );

		$this->add_content_tab( [
			'id'         => 'content',
			'capability' => 'manage_options',
			'tab'        => __( 'Content' ),
			'heading'    => __( 'Website Content' ),
			'content'    => '',
			'callback'   => [ $this, 'content_tab' ]
		] );

		$this->add_content_tab( [
			'id'         => 'users',
			'capability' => 'manage_options',
			'tab'        => __( 'Users' ),
			'heading'    => __( 'Website Users' ),
			'content'    => '',
			'callback'   => [ $this, 'users_tab' ]
		] );

		$this->add_content_tab( [
			'id'         => 'tools',
			'capability' => 'manage_options',
			'tab'        => __( 'Tools' ),
			'heading'    => __( 'Website Tools' ),
			'content'    => '',
			'callback'   => [ $this, 'tools_tab' ]
		] );
	}

	/**
	 * Admin tab callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return mixed Returns the tab content.
	 */
	public function admin_tab() {
		include SCP_PATH . 'views/backend/forms/partials/settings-admin.php';
	}

	/**
	 * Content tab callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return mixed Returns the tab content.
	 */
	public function content_tab() {
		include SCP_PATH . 'views/backend/forms/partials/settings-admin-content.php';
	}

	/**
	 * Users tab callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return mixed Returns the tab content.
	 */
	public function users_tab() {
		include SCP_PATH . 'views/backend/forms/partials/settings-admin-users.php';
	}

	/**
	 * Tools tab callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return mixed Returns the tab content.
	 */
	public function tools_tab() {
		include SCP_PATH . 'views/backend/forms/partials/settings-admin-tools.php';
	}

	/**
	 * Help tabs
	 *
	 * Adds tabs to the contextual help section.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function help() {

		// Get the current screen object.
		$screen = get_current_screen();

		// More information tab.
		$screen->add_help_tab( [
			'id'       => 'overview',
			'title'    => __( 'Overview', 'sitecore' ),
			'content'  => null,
			'callback' => [ $this, 'overview' ]
		] );

		// Add a help sidebar.
		$screen->set_help_sidebar(
			$this->sidebar()
		);
	}

	/**
	 * Overview tab
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function overview() {
		include_once SCP_PATH . 'views/backend/help/custom-features-overview.php';
	}

	/**
	 * Help sidebar
	 *
	 * @since  1.0.0
	 * @access protected
	 * @return mixed Returns the content of the sidebar.
	 */
	protected function sidebar() {
		return '';
	}
}
