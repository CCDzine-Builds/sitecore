<?php
/**
 * Third-party code compatibility
 *
 * @package    Site_Core
 * @subpackage Includes
 * @category   Vendor
 * @since      1.0.0
 */

namespace SiteCore\Compatibility;

/**
 * Execute functions
 *
 * @since  1.0.0
 * @return void
 */
function setup() {

	// Return namespaced function.
	$ns = function( $function ) {
		return __NAMESPACE__ . "\\$function";
	};

	// Disable Site Health in Dashboard Summary Widget plugin.
	if ( get_option( 'disable_site_health', false ) ) {
		add_action( 'init', function() {
			add_filter( 'ds_show_health_link', '__return_false' );
		} );
	}
}

/**
 * Get pluggable path
 *
 * Used to check for the `is_user_logged_in` function.
 */

if ( ( function_exists( 'is_multisite' ) && ! is_multisite() ) && file_exists( ABSPATH . 'wp-includes/pluggable.php' ) ) {
	include_once( ABSPATH . 'wp-includes/pluggable.php' );
}

/**
 * Get plugins path
 *
 * Used to check for active plugins with the `is_plugin_active` function.
 */
if ( ! function_exists( 'is_plugin_active' ) ) {
	if ( file_exists( ABSPATH . 'wp-admin/includes/plugin.php' ) ) {
		include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
	}
}

// Stop here if the plugin functions file can not be accessed.
if ( ! function_exists( 'is_plugin_active' ) ) {
	return;
}

/**
 * Has ACF
 *
 * Returns `applied` first for Applied Content Forms
 * fallback `advanced` for Advanced Custom Fields Pro.
 * Returns false if neither.
 *
 * This plugin was not developed for use with the basic
 * version of Advanced Custom Fields.
 *
 * @since  1.0.0
 * @return mixed
 */
function has_acf() {

	if ( defined( 'ACF_APPLIED' ) && true == ACF_APPLIED ) {
		return 'applied';
	} elseif ( defined( 'ACF_PRO' ) && true == ACF_PRO ) {
		return 'advanced';
	}
	return false;
}

/**
 * Dashboard Summary Widget filters
 *
 * Filters the link to the ACF tools page.
 *
 * @link https://github.com/CCDzine-Builds/dashboard-summary
 *
 * @since  1.0.0
 * @return boolean
 */
function ds_acf_tools_link() {

	if ( ! is_plugin_active( 'dashboard-summary-widget/dashboard-summary-widget.php' ) ) {
		return;
	}

	// If Applied Content Forms.
	if ( defined( 'ACF_APPLIED' ) && ACF_APPLIED ) {
		$link = 'admin.php?page=acf-tools';

	// Presume Advanced Custom fields.
	} else {
		$link = 'tools.php?page=acf-tools';
	}
	return $link;
}
add_filter( 'ds_acf_link_tools', __NAMESPACE__ . '\ds_acf_tools_link' );
