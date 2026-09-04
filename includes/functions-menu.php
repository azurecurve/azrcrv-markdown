<?php
/*
	tab output on settings page
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\Markdown;

/**
 * Add action link on plugins page.
 *
 * Registered against this plugin's own basename-specific
 * 'plugin_action_links_{basename}' hook (see setup.php) rather than the
 * generic 'plugin_action_links' filter, so this callback only runs for
 * this plugin's own row on the Plugins list page instead of once per
 * plugin listed there.
 */
function add_plugin_action_link( $links ) {

	$settings_link = '<a href="' . esc_url_raw( admin_url( 'admin.php?page=' . PLUGIN_HYPHEN ) ) . '"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-top: 2px; margin-right: -5px; height: 16px; width: 16px;" alt="azurecurve" />' . esc_html__( 'Settings', 'azrcrv-m' ) . '</a>';
	array_unshift( $links, $settings_link );

	return $links;
}

/**
 * Add to menu.
 */
function create_admin_menu() {

	add_submenu_page(
		'azrcrv-plugin-menu',
		PLUGIN_NAME . ' ' . esc_html__( 'Settings', 'azrcrv-m' ),
		PLUGIN_NAME,
		'manage_options',
		PLUGIN_HYPHEN,
		__NAMESPACE__ . '\\display_options'
	);
}
