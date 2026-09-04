<?php
/*
	language functions
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\Markdown;

/**
 * Load language files.
 */
function load_languages() {
	load_plugin_textdomain( 'azrcrv-m', false, dirname( plugin_basename( PLUGIN_FILE ) ) . '/assets/languages/' );
}
