<?php
/**
 * Sample menu page class
 *
 * Copy this file and rename it to reflect
 * its new class name. Add to the autoloader
 * and instantiate where appropriate.
 *
 * @package    Totem
 * @subpackage Classes
 * @category   Admin
 * @since      1.0.0
 */

namespace Totem\Classes\Admin;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Totem_Menu_Page extends Add_Page {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$labels = [
			'page_title'  => __( 'Totem Menu', 'totem' ),
			'menu_title'  => __( 'Menu', 'totem' ),
			'description' => __( 'Manage the online menu for the Totem.', 'totem' )
		];

		$options = [
			'capability'    => 'read',
			'menu_slug'     => 'totem-menu',
			'icon_url'      => 'dashicons-food',
			'position'      => 3,
			'add_help'      => true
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
			'id'            => 'menus',
			'tab'           => __( 'Menus', 'totem' ),
			'heading'       => __( 'Menu Types', 'totem' ),
			'icon'          => false,
			'content'       => '',
			'sub_tabs_only' => false,
			'callback'      => [ $this, 'sample_tab' ]
		] );

		$this->add_content_tab( [
			'id'         => 'menu-items',
			'tab'        => __( 'Items', 'totem' ),
			'heading'    => __( 'Menu Items', 'totem' ),
			'icon'       => false,
			'content'    => '',
			'callback'   => [ $this, 'sample_tab' ]
		] );

		$this->add_content_tab( [
			'id'        => 'item-types',
			'tab'       => __( 'Types', 'totem' ),
			'heading'   => __( 'Item Types', 'totem' ),
			'icon'      => false,
			'content'   => '',
			'callback'  => [ $this, 'sample_tab' ]
		] );
	}

	/**
	 * Sample tab callback
	 *
	 * @since  1.0.0
	 * @access public
	 * @return mixed Returns the tab content.
	 */
	public function sample_tab() {
		include TMG_PATH . 'views/backend/pages/sample-page-content.php';
	}
}
