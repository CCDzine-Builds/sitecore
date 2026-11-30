<?php
/**
 * Register menu item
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

class Register_Menu_Item extends Register_Type {

	/**
	 * Constructor method
	 *
	 * @see Register_Type::__construct()
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		/**
		 * Keep singular and plural names lowercase and the
		 * parent class will capitalize them where appropriate.
		 */
		$labels = [
			'singular'    => __( 'menu item', 'totem' ),
			'plural'      => __( 'menu items', 'totem' ),
			'description' => '',
			'menu_icon'   => 'dashicons-drumstick',
			'excerpt_mb'  => [
				'title'       => __( 'Describe This Menu Item', 'totem' ),
				'description' => __( 'Add a brief description of this content.', 'totem' )
			]
		];

		$options = [
			'menu_position' => 5,
			'show_in_menu'  => 'totem-menu',
			'taxonomies'    => [
				'item_type'
			]
		];

		parent :: __construct(
			'menu_item',
			$labels,
			$options,
			$this->priority,
			false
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
			__( 'Menu Items', 'totem' ),
			__( 'Menu Items', 'totem' ),
			'edit_posts',
			'edit.php?post_type=' . $this->type_key,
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

		if ( $this->type_key == $typenow ) {
			$parent_file = 'totem-menu';
		}
		return $parent_file;
	}

	/**
	 * Rewrite rules
	 *
	 * @since  1.0.0
	 * @access public
	 * @return array Returns the array of rewrite rules.
	 */
	public function rewrite() {

		$rewrite = [
			'slug'       => 'menu-items',
			'with_front' => true,
			'feeds'      => true,
			'pages'      => true
		];

		return $rewrite;
	}

	/**
	 * New post type options
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  array $args Array of arguments for registering a post type.
	 * @param  string $post_type Post type key.
	 * @return array Returns an array of new option arguments.
	 */
	public function post_type_options( $args, $post_type ) {

		// Only modify this post type.
		if ( $this->type_key != $post_type ) {
			return $args;
		}

		// Sample option.
		// $args['menu_position'] = 3;

		return $args;
	}

	/**
	 * Rewrite post type labels
	 *
	 * @since  1.0.0
	 * @access public
	 * @return mixed Returns new values for array label keys.
	 */
	public function rewrite_labels() {

		// Post type.
		$post_type = $this->type_key;
		$type_obj  = get_post_type_object( $post_type );

		// New post type labels.
		$type_obj->labels->menu_name = __( 'Menu Item', 'totem' );
		$type_obj->labels->all_items = __( 'All Items', 'totem' );
		$type_obj->labels->add_new   = __( 'New Item', 'totem' );
	}

	/**
	 * Template
	 *
	 * Array of blocks to use as the default initial state for an editor session.
	 * Each item should be an array containing block name and optional attributes.
	 *
	 * Only used by WordPress 5.0.0 and greater.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @return array Returns the array of blocks in the template.
	 */
	protected function template() {

		$template = [
			[
				'core/heading',
				[
					'level'       => 2,
					'placeholder' => __( 'Sample Heading', 'totem' )
				]
			],
			[
				'core/paragraph',
				[
					'placeholder' => __( 'This is a sample paragraph included by the template() method in the class that registers this post type.', 'totem' )
				]
			],
		];
		return $template;
	}
}
