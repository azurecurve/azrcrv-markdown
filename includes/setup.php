<?php
/*
	setup
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\Markdown;

/**
 * Setup registration activation hook, actions, filters and shortcodes.
 */

// add actions.
add_action( 'admin_menu', __NAMESPACE__ . '\\create_admin_menu' );
add_action( 'plugins_loaded', __NAMESPACE__ . '\\load_languages' );
add_action( 'admin_init', __NAMESPACE__ . '\\register_admin_styles' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_styles' );
add_action( 'admin_init', __NAMESPACE__ . '\\register_admin_scripts' );
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_scripts' );
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_options', __NAMESPACE__ . '\\save_options' );

	// add additional actions.

// add filters.
add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), __NAMESPACE__ . '\\add_plugin_action_link' );
$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url', __NAMESPACE__ . '\\custom_image_url' );

	// add additional filters.
	// Hooked at priority 1 (before WordPress core's own wptexturize/wpautop/
	// do_shortcode, all priority 10-11 on 'the_content') so this plugin
	// converts the RAW markdown text to HTML first; wpautop() is
	// block-tag-aware and won't re-wrap the resulting HTML, and running
	// core's do_shortcode() again afterward is what actually makes the
	// "[[shortcode]]" double-bracket escaping convention resolve to a
	// visible "[shortcode]" - hooking any later would mean wpautop() wraps
	// the *raw* markdown in <p> tags before this plugin ever sees it,
	// which Parsedown would then treat as an opaque HTML block and refuse
	// to parse - the exact same class of problem this fix list's first
	// item was about, just self-inflicted instead of cross-plugin.
	add_filter( 'the_content', __NAMESPACE__ . '\\convert_post_content_markdown_to_markup', 1 );
	add_filter( 'comment_text', __NAMESPACE__ . '\\convert_comment_text_markdown_to_markup', 10, 3 );

// add shortcodes.
add_shortcode( 'markdown', __NAMESPACE__ . '\\markdown_shortcode' );
