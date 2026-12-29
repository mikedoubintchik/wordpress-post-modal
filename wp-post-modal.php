<?php
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://allurewebsolutions.com
 * @since             1.0.0
 * @package           WP_Post_Modal
 *
 * @wordpress-plugin
 * Plugin Name:       WP Post Popup
 * Plugin URI:        https://allurewebsolutions.com
 * Description:       This plugin allows any content to be pulled into a modal window dynamically. To use, just create a link with class "modal-link".
 * Version:           3.8.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Allure Web Solutions
 * Author URI:        https://allurewebsolutions.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-post-modal
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Currently plugin version.
 */
define( 'WP_POST_MODAL_VERSION', '3.8.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-wp-post-modal-activator.php
 */
function activate_wp_post_modal() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-wp-post-modal-activator.php';
	WP_Post_Modal_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-wp-post-modal-deactivator.php
 */
function deactivate_wp_post_modal() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-wp-post-modal-deactivator.php';
	WP_Post_Modal_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_wp_post_modal' );
register_deactivation_hook( __FILE__, 'deactivate_wp_post_modal' );

/**
 * The core plugin class that is used to define admin-specific hooks
 * and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-wp-post-modal.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_wp_post_modal() {
	$plugin = new WP_Post_Modal();
	$plugin->run();
}

run_wp_post_modal();
