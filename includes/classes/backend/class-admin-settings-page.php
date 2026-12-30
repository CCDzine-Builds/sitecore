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

class Admin_Settings_Page extends Add_Page {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$labels = [
			'page_title'  => __( 'Site Content & Admin', 'sitecore' ),
			'menu_title'  => __( 'Content & Admin', 'sitecore' ),
			'description' => __( 'Customize the content and user interfaces of administration pages. Manage users and development features.' )
		];

		$options = [
			'settings'      => true,
			'menu_slug'     => 'options-admin',
			'parent_slug'   => 'options-general.php',
			'position'      => 8,
			'tabs_hashtags' => true
		];

		parent :: __construct(
			$labels,
			$options,
			10
		);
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
			'heading'    => __( 'Admin Screens' ),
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
}
