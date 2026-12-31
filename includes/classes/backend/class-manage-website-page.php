<?php
/**
 * Add Manage Website page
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

class Manage_Website_Page extends Add_Page {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		if ( current_user_can( 'edit_others_posts' ) ) {
			$page_title  = __( 'Website Management', 'sitecore' );
			$menu_title  = __( 'Management', 'sitecore' );
			$description = __( 'This page is ready for you to develop.' );
			$menu_icon   = 'dashicons-hammer';
		} else {
			$page_title  = __( 'Website Help', 'sitecore' );
			$menu_title  = __( 'Website Help', 'sitecore' );
			$description = __( 'This page provides you with help using this website.' );
			$menu_icon   = 'dashicons-welcome-learn-more';
		}

		$labels = [
			'page_title'  => $page_title,
			'menu_title'  => $menu_title,
			'description' => $description
		];

		$options = [
			'acf'         => false,
			'capability'  => 'read',
			'menu_slug'   => 'manage-website',
			'parent_slug' => 'index.php',
			'icon_url'    => $menu_icon,
			'position'    => 1,
			'screen_options' => false,
		];

		parent :: __construct(
			$labels,
			$options,
			10
		);
	}

	/**
	 * Callback function
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function content_callback() {
		include_once SCP_PATH . 'views/backend/pages/manage-website.php';
	}

	/**
	 * Page content
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function page_content() {

		if ( current_user_can( 'manage_options' ) ) {
			$page_message  = '<hr />';
			$page_message .= sprintf(
				'<h2 style="padding: 0;">%s</h2>',
				__( 'Administrator Notice', 'sitecore' )
			);
			$page_message .= sprintf(
				'<p>%s</p>',
				__( 'Either get to work developing this page or deactivate it in <code style="font-size: 12px;">includes/backend/admin-init.php</code>.', 'sitecore' )
			);
		} else {
			$page_message = sprintf(
				'<h2 style="padding: 0;">%s</h2>',
				__( 'Nothing to See', 'sitecore' )
			);
			$page_message .= sprintf(
				'<p>%s</p>',
				__( 'Sorry, this is page is not ready to provide help.', 'sitecore' )
			);
		}
		return $page_message;
	}
}
