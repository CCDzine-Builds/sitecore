<?php
/**
 * Content filter for menu_item post type
 *
 * @package    Totem
 * @subpackage Classes
 * @category   Front
 * @since      1.0.0
 */

namespace Totem\Classes\Front;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Content_Menu_Item extends Content_Filter {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$types   = [ 'menu_item' ];
		$taxes   = [ 'menu_type' ];
		$formats = [];

		/**
		 * Content template file paths
		 *
		 * Do not include the `.php` file extension.
		 * This is added by the parent class.
		 *
		 * The `-acf` suffix is added by the parent class
		 * id the `acf_suffix` key is true.
		 */
		$templates = [
			'acf_suffix' => true,
			'singular'   => [
				'plugin' => 'views/frontend/content/content-single-menu-item',
				'theme'  => 'templates/template-parts/content/content-single-menu-item'
			],
			'archive'    => [
				'plugin' => 'views/frontend/content/content-archive-menu-item',
				'theme'  => 'templates/template-parts/content/content-archive-menu-item'
			]
		];

		parent :: __construct(
			$types,
			$taxes,
			$formats,
			$templates,
			10
		);
	}
}
