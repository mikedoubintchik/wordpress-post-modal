<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @link       https://allurewebsolutions.com
 * @since      1.0.0
 *
 * @package    WP_Post_Modal
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$wp_post_modal_options = array(
	'wp_post_modal_container',
	'wp_post_modal_close',
	'wp_post_modal_modal_link_class',
	'wp_post_modal_breakpoint',
	'wp_post_modal_styling',
	'wp_post_modal_scrolling',
	'wp_post_modal_loader',
	'wp_post_modal_urlstate',
	'wp_post_modal_button',
	'wp_post_modal_rest',
	'wp_post_modal_iframe',
	'wp_post_modal_wrapping',
	'dismiss_admin_notice_installed',
	'dismiss_admin_notice_remote',
	'wp-post-modal_do_activation_redirect',
);

foreach ( $wp_post_modal_options as $wp_post_modal_option ) {
	delete_option( $wp_post_modal_option );
}
