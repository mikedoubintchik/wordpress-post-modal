<?php
/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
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
 * The core plugin class.
 *
 * This is used to define admin-specific hooks and public-facing site hooks.
 * Also maintains the unique identifier and current version of the plugin.
 *
 * @since      1.0.0
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/includes
 * @author     Allure Web Solutions <info@allurewebsolutions.com>
 */
class WP_Post_Modal {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      WP_Post_Modal_Loader $loader Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string $plugin_name The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string $version The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'WP_POST_MODAL_VERSION' ) ) {
			$this->version = WP_POST_MODAL_VERSION;
		} else {
			$this->version = '3.8.0';
		}
		$this->plugin_name = 'wp-post-modal';

		$this->load_dependencies();
		$this->define_admin_hooks();
		$this->define_public_hooks();
	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {
		require_once plugin_dir_path( __DIR__ ) . 'includes/class-wp-post-modal-loader.php';
		require_once plugin_dir_path( __DIR__ ) . 'admin/class-wp-post-modal-admin.php';
		require_once plugin_dir_path( __DIR__ ) . 'public/class-wp-post-modal-public.php';

		$this->loader = new WP_Post_Modal_Loader();
	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {
		$plugin_admin = new WP_Post_Modal_Admin( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_options_page' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'register_setting' );
		$this->loader->add_action( 'admin_init', $plugin_admin, 'maybe_redirect_after_activation' );

		$this->loader->add_filter(
			'plugin_action_links_' . plugin_basename( dirname( __DIR__ ) . '/' . $this->plugin_name . '.php' ),
			$plugin_admin,
			'add_settings_link'
		);

		if ( ! $plugin_admin->is_installed_notice_dismissed() ) {
			$this->loader->add_action( 'admin_notices', $plugin_admin, 'admin_notice_installed' );
			$this->loader->add_action( 'network_admin_notices', $plugin_admin, 'admin_notice_installed' );
		}

		if ( '1' !== get_option( 'wp_post_modal_button', '' ) ) {
			$this->loader->add_filter( 'mce_buttons', $plugin_admin, 'register_custom_mce_buttons' );
			$this->loader->add_filter( 'mce_external_plugins', $plugin_admin, 'enqueue_custom_mce_scripts' );
		}

		$this->loader->add_action( 'wp_ajax_dismiss_admin_notice_installed', $plugin_admin, 'dismiss_admin_notice_installed' );
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {
		$plugin_public = new WP_Post_Modal_Public( $this->get_plugin_name(), $this->get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );

		$this->loader->add_action( 'wp_footer', $plugin_public, 'modal_wrapper' );

		if ( '1' !== get_option( 'wp_post_modal_wrapping', '' ) ) {
			$this->loader->add_filter( 'the_content', $plugin_public, 'wrap_content' );
		}

		$this->loader->add_action( 'rest_api_init', $plugin_public, 'any_post_api_route' );
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of WordPress.
	 *
	 * @return    string    The name of the plugin.
	 * @since     1.0.0
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @return    WP_Post_Modal_Loader    Orchestrates the hooks of the plugin.
	 * @since     1.0.0
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @return    string    The version number of the plugin.
	 * @since     1.0.0
	 */
	public function get_version() {
		return $this->version;
	}
}
