<?php
/**
 * Fired during plugin deactivation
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
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/includes
 * @author     Allure Web Solutions <info@allurewebsolutions.com>
 */
class WP_Post_Modal_Deactivator {

	/**
	 * Clean up temporary activation state on deactivation while preserving user settings.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		delete_option( 'wp-post-modal_do_activation_redirect' );
	}
}
