<?php
/**
 * Store hours widget
 *
 * @package    Totem
 * @subpackage Classes
 * @category   Widgets
 * @since      1.0.0
 */

namespace Totem\Classes\Widgets;

// Restrict direct access.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class Store_Hours_Widget extends Add_Widget {

	/**
	 * Widget base ID
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string
	 */
	protected $type_base = 'store-hours';

	/**
	 * Name for this widget type
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string
	 */
	protected $type_name = 'Store Hours';

	/**
	 * Description for this widget type
	 *
	 * @since  1.0.0
	 * @access protected
	 * @var    string Default is empty.
	 */
	protected $type_desc = 'Add the store hours from the site management page.';

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {
		parent :: __construct();
	}

	/**
	 * Widget control options
	 *
	 * This sample widget contains a textarea element
	 * so the expanded height and width are greater
	 * than the default to give room to type.
	 *
	 * @since  1.0.0
	 * @access protected
	 * @return array Returns an array of control options.
	 */
	protected function controls() {

		// Control options array.
		$options = [
			'width'  => 400,
			'height' => 350
		];
		return $options;
	}

	/**
	 * Update the widget form
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  array $new_instance New settings for this instance as input by the user via
	 *                             WP_Widget::form().
	 * @param  array $old_instance Old settings for this instance.
	 * @return array Updated settings.
	 */
	public function update( $new_instance, $old_instance ) {

		$instance          = $old_instance;
		$new_instance      = wp_parse_args(
			(array) $new_instance,
			[
				'title'   => ''
			]
		);
		$instance['title']   = sanitize_text_field( $new_instance['title'] );

		return $instance;
	}
}
