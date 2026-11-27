<?php
/**
 * Website management page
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

class Manage_Website_Page extends Add_Page {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$labels = [
			'page_title'  => __( 'Help Managing This Website', 'totem' ),
			'menu_title'  => __( 'Manage Website', 'totem' ),
			'description' => __( 'This page provides you with help managing this website.', 'totem' )
		];

		$options = [
			'acf'         => true,
			'capability'  => 'manage_options',
			'menu_slug'   => 'manage-website',
			'parent_slug' => 'index.php',
			'icon_url'    => 'dashicons-welcome-learn-more',
			'position'    => 1
		];

		parent :: __construct(
			$labels,
			$options,
			10
		);
	}

	/**
	 * Field group key
	 *
	 * The key value in the `acf_add_local_field_group()` array.
	 * Also used for field group action links.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @return string Returns the field group key.
	 */
	protected function local_field_group_key() {
		return 'group_6408c44b12845';
	}

	/**
	 * Field group actions
	 *
	 * Markup of the group actions field.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @return string Returns the field markup.
	 */
	protected function field_group_actions() {}

	/**
	 * Field groups
	 *
	 * Register field groups for this options page.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function acf_field_groups() {

		if ( function_exists( 'acf_add_local_field_group' ) ) :

			acf_add_local_field_group( [
				'key'    => 'group_6408c44b12845',
				'title'  => __( 'Manage Website', 'sitecore' ),
				'fields' => [
					[
						'key'               => 'field_6408c48bfd582',
						'label'             => null,
						'name'              => '',
						'aria-label'        => '',
						'type'              => 'message',
						'instructions'      => __( '', 'sitecore' ),
						'required'          => 0,
						'conditional_logic' => 0,
						'wrapper'           => [
							'width' => '',
							'class' => '',
							'id'    => '',
						],
						'message'   => '',
						'new_lines' => false,
						'esc_html'  => 0,
					],
				],
				'location' => [
					[
						[
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'manage-website',
						],
					],
				],
				'menu_order'            => 0,
				'position'              => 'acf_after_title',
				'style'                 => 'seamless',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen'        => '',
				'active'                => true,
				'description'           => __( '', 'sitecore' ),
				'show_in_rest'          => 0
			] );

		endif;
	}
}
