<?php
/**
 * Fired during plugin activation
 *
 * @link       https://allurewebsolutions.com
 * @since      1.0.0
 *
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/includes
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/includes
 * @author     Allure Web Solutions <info@allurewebsolutions.com>
 */
class WP_Post_Modal_Activator {

	/**
	 * Initialize default plugin options on activation.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		if ( false === get_option( 'wp_post_modal_breakpoint' ) ) {
			add_option( 'wp_post_modal_breakpoint', '0' );
		}

		if ( false === get_option( 'wp_post_modal_wrapping' ) ) {
			add_option( 'wp_post_modal_wrapping', '' );
		}

		if ( false === get_option( 'wp_post_modal_button' ) ) {
			add_option( 'wp_post_modal_button', '' );
		}

		// Redirect to settings page on activation.
		update_option( 'wp-post-modal_do_activation_redirect', '1' );
	}
}
