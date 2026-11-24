<?php
/**
 * Register sample taxonomy
 *
 * Copy this file and rename it to reflect
 * its new class name. Add to the autoloader
 * and instantiate where appropriate.
 *
 * @package    Totem
 * @subpackage Classes
 * @category   Core
 * @since      1.0.0
 */

namespace Totem\Classes\Core;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Register_Menu_Type extends Register_Tax {

	/**
	 * Constructor method
	 *
	 * @see Register_Tax::__construct()
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$types = [
			'menu_item'
		];

		$labels = [
			'singular'    => __( 'menu item type', 'totem' ),
			'plural'      => __( 'menu item types', 'totem' ),
			'description' => __( '', 'totem' )
		];

		$options = [
			'meta_box_cb' => 'post_tags_meta_box',
		];

		// Run the parent constructor method.
		parent :: __construct(
			'menu_type',
			$types,
			$labels,
			$options,
			$this->priority
		);

		// Admin menu position & labels.
		add_action( 'admin_menu', [ $this, 'admin_menu' ] );

		// Admin menu highlighting.
		add_action( 'parent_file', [ $this, 'parent_file' ] );
	}

	/**
	 * Admin menu position & labels
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function admin_menu() {

		add_submenu_page(
			'totem-menu',
			__( 'Menu Types', 'totem' ),
			__( 'Menu Types', 'totem' ),
			'edit_posts',
			'edit-tags.php?taxonomy=' . $this->tax_key,
			null
		);
	}

	/**
	 * Admin menu highlighting
	 *
	 * @since  1.0.0
	 * @access public
	 * @param string $parent_file
	 * @return string Returns the parent file.
	 */
	public function parent_file( $parent_file ) {

		// Access global variables.
		global $typenow;

		if ( $this->tax_key == $typenow ) {
			$parent_file = 'totem-menu';
		}
		return $parent_file;
	}
}
