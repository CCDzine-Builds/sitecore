<?php
/**
 * Disable AI
 *
 * @link https://wordpress.org/plugins/turn-off-ai-features/
 *
 * @package    Site_Core
 * @subpackage Includes
 * @category   Core
 * @since      1.0.0
 */

namespace SiteCore\Remove_Blog;

use function SiteCore\Core\{
	is_classicpress,
	platform_version
};

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Stop if ClassicPress or Wp version is too low..
if ( ! is_classicpress() && platform_version() < (integer)'7.0' ) {
	return;
} elseif ( is_classicpress() ) {
	return;
}

/**
 * Defines WP_AI_SUPPORT as false at load time when
 * the option is enabled. The WP core checks this
 * constant before the wp_supports_ai filter.
 */
if ( '1' === get_option( 'scp_disable_ai', '0' ) ) {

	if ( ! defined( 'WP_AI_SUPPORT' ) ) {
		define( 'WP_AI_SUPPORT', false );
	}
	add_filter( 'jetpack_ai_enabled', '__return_false' );
	add_filter( 'wpforms_disable_ai_features', '__return_true' );
}

/**
 * Hooks into wp_supports_ai as a filter-level fallback
 * when the option is enabled.
 */
add_filter(
	'wp_supports_ai',
	static function ( $supported ) {
		if ( '1' === get_option( 'scp_disable_ai', '0' ) ) {
			return false;
		}
		return $supported;
	},
	1000
);

/**
 * Registers the settings and adds them to
 * the General Settings page.
 */
add_action(
	'admin_init',
	static function () {
		register_setting(
			'general',
			'scp_disable_ai',
			array(
				'type' => 'string',
				'sanitize_callback' => static function ( $value ) {
					return '1' === $value ? '1' : '0';
				},
				'default'           => '0',
			)
		);

		add_settings_field(
			'scp_disable_ai',
			__( 'AI Features', 'sitecore' ),
			__NAMESPACE__ . '\scp_disable_field_cb',
			'general'
		);
	}
);

/**
 * Renders the AI Features checkbox field.
 */
function scp_disable_field_cb() {
	$value = get_option( 'scp_disable_ai', '0' ); var_dump( platform_version() );
	?>
	<label for="scp_disable_ai">
		<input
			type="checkbox"
			name="scp_disable_ai"
			id="scp_disable_ai"
			value="1"
			<?php checked( '1', $value ); ?>
		/>
		<?php esc_html_e( 'Turn off AI features on this website.', 'sitecore' ); ?>
	</label>
	<?php
}

/**
 * Removes the Connectors submenu entry.
 */
add_action(
	'admin_menu',
	static function () {
		if ( '1' === get_option( 'scp_disable_ai', '0' ) ) {
			remove_submenu_page( 'options-general.php', 'options-connectors.php' );
		}
	},
	999
);

/**
 * Redirects direct visits to the Connectors page.
 */
add_action(
	'load-options-connectors.php',
	static function () {
		if ( '1' === get_option( 'scp_disable_ai', '0' ) ) {
			wp_safe_redirect( admin_url( 'options-general.php#scp_disable_ai' ) );
			exit;
		}
	}
);

/**
 * Registers the WP-CLI commands for managing AI features.
 *
 * Commands:
 *   wp scp-ai disable   — Turns off AI features site-wide.
 *   wp scp-ai enable    — Turns on AI features site-wide.
 *   wp scp-ai status    — Shows the current AI on/off state.
 */
if ( defined( 'WP_CLI' ) && WP_CLI ) {

	/**
	 * Manages AI features via WP-CLI.
	 */
	class Disable_AI_CLI extends WP_CLI_Command {

		/**
		 * Turns off AI features site-wide.
		 *
		 * ## EXAMPLES
		 *
		 *   wp scp-ai disable
		 *
		 * @subcommand disable
		 */
		public function disable() {
			update_option( 'scp_disable_ai', '1' );
			WP_CLI :: success( 'AI features have been turned off.' );
		}

		/**
		 * Turns on AI features site-wide.
		 *
		 * ## EXAMPLES
		 *
		 *   wp scp-ai enable
		 *
		 * @subcommand enable
		 */
		public function enable() {
			update_option( 'scp_disable_ai', '0' );
			WP_CLI :: success( 'AI features have been turned on.' );
		}

		/**
		 * Shows the current AI on/off status.
		 *
		 * ## EXAMPLES
		 *
		 *   wp scp-ai status
		 *
		 * @subcommand status
		 */
		public function status() {
			$off = get_option( 'scp_disable_ai', '0' ) === '1';
			if ( $off ) {
				WP_CLI :: log( 'AI features are currently: off' );
			} else {
				WP_CLI :: log( 'AI features are currently: on' );
			}
		}
	}

	WP_CLI :: add_command( 'scp-ai', 'Disable_AI_CLI' );
}
