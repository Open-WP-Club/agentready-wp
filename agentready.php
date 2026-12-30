<?php
/**
 * Plugin Name: Agent Ready
 * Tested up to: 7.1.4
 * Plugin URI:  https://github.com/Open-WP-Club/agentready-wp
 * Description: Scan your WordPress site for AI agent readiness and generate missing files (llms.txt, MCP Server Card, Agent Skills, and more).
 * Version:     1.1.0
 * Author:      Open WP Club
 * License:     GPL-2.0-or-later
 * Text Domain: agentready
 * Author URI: https://openwpclub.com/
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 6.8
 * Requires PHP: 8.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AGENTREADY_VERSION', '1.1.0' );
define( 'AGENTREADY_FILE', __FILE__ );
define( 'AGENTREADY_DIR', plugin_dir_path( __FILE__ ) );
define( 'AGENTREADY_URL', plugin_dir_url( __FILE__ ) );

require_once AGENTREADY_DIR . 'includes/class-scanner.php';
require_once AGENTREADY_DIR . 'includes/class-well-known.php';
require_once AGENTREADY_DIR . 'admin/class-admin.php';

register_activation_hook( __FILE__, 'agentready_activate' );
register_deactivation_hook( __FILE__, 'agentready_deactivate' );

function agentready_activate() {
	AgentReady_Well_Known::register_rewrites();
	flush_rewrite_rules();
}

function agentready_deactivate() {
	flush_rewrite_rules();
}

add_action(
	'plugins_loaded',
	function () {
		AgentReady_Well_Known::init();
		// robots.txt is a front-end request: the filter must not wait for is_admin().
		add_filter( 'robots_txt', [ 'AgentReady_Admin', 'filter_robots_txt' ], 20, 2 );
		if ( is_admin() ) {
			AgentReady_Admin::init();
		}
	}
);
