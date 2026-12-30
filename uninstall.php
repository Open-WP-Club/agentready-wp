<?php
/**
 * Runs when the plugin is deleted from the Plugins screen: removes its
 * settings and data, unless "Keep data when the plugin is deleted" is ticked
 * in its settings. On multisite every site is cleaned up.
 *
 * This removes the robots.txt additions and the .well-known files written in the plugin.
 *
 * @package AgentReady
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Remove the plugin's data from the current site.
 */
function agentready_uninstall_site() {
	global $wpdb;

	if ( 'yes' === get_option( 'agentready_keep_data' ) ) {
		return;
	}

	delete_option( 'agentready_robots_additions' );
	delete_option( 'agentready_mcp_server_card' );
	delete_option( 'agentready_agent_skills' );
	delete_option( 'agentready_a2a_card' );
	delete_transient( 'agentready_scan_results' );

	delete_option( 'agentready_keep_data' );
}

if ( is_multisite() ) {
	foreach ( get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	) as $agentready_site_id ) {
		switch_to_blog( $agentready_site_id );
		agentready_uninstall_site();
		restore_current_blog();
	}
} else {
	agentready_uninstall_site();
}
