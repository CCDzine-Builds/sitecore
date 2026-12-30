<?php
/**
 * Developer tools settings sections
 *
 * @package    Site_Core
 * @subpackage Classes
 * @category   Settings
 * @since      1.0.0
 */

namespace SiteCore\Classes\Settings;

class Settings_Sections_Tools extends Settings_Sections {

	/**
	 * Constructor method
	 *
	 * @since  1.0.0
	 * @access public
	 * @return self
	 */
	public function __construct() {

		$sections = [
			[
				'id'       => 'scp-options-tools-core',
				'title'    => '',
				'callback' => '',
				'page'     => 'custom-features',
				'args'     => [
					'before_section' => '',
					'after_section'  => '',
					'section_class'  => 'options-core'
				]
			],
			[
				'id'       => 'scp-options-tools-developer',
				'title'    => '',
				'callback' => '',
				'page'     => 'custom-features',
				'args'     => [
					'before_section' => '',
					'after_section'  => '',
					'section_class'  => 'options-developer'
				]
			]
		];

		parent :: __construct(
			$sections
		);
	}
}
