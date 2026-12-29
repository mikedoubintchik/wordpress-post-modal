<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://allurewebsolutions.com
 * @since      1.0.0
 *
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/admin
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The admin-specific functionality of the plugin.
 *
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/admin
 * @author     Allure Web Solutions <info@allurewebsolutions.com>
 */
class WP_Post_Modal_Admin {

	/**
	 * The options name prefix to be used in this plugin.
	 *
	 * @since     1.0.0
	 * @access    private
	 * @var       string $option_name Option name prefix of this plugin.
	 */
	private $option_name = 'wp_post_modal';

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string $plugin_name The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string $version The current version of this plugin.
	 */
	private $version;

	/**
	 * The hook suffix for the plugin's settings page.
	 *
	 * @since    3.8.0
	 * @access   private
	 * @var      string $plugin_screen_hook_suffix Settings page hook suffix.
	 */
	private $plugin_screen_hook_suffix = '';

	/**
	 * Initialize the class and set its properties.
	 *
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 *
	 * @since 1.0.0
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Check whether the installed review notice has been dismissed.
	 *
	 * @since  3.8.0
	 * @return bool
	 */
	public function is_installed_notice_dismissed() {
		return (bool) get_option( 'dismiss_admin_notice_installed', false );
	}

	/**
	 * Register the stylesheets for the plugin settings page.
	 *
	 * @since 1.0.0
	 * @param string $hook_suffix Current admin page hook suffix.
	 */
	public function enqueue_styles( $hook_suffix ) {
		if ( $hook_suffix !== $this->plugin_screen_hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			$this->plugin_name,
			plugin_dir_url( __FILE__ ) . 'css/wp-post-modal-admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area when the notice is active.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		if ( $this->is_installed_notice_dismissed() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		wp_enqueue_script(
			$this->plugin_name,
			plugin_dir_url( __FILE__ ) . 'js/wp-post-modal-admin.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		wp_localize_script(
			$this->plugin_name,
			'fromAdminPHP',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'wp_post_modal_dismiss_notice' ),
			)
		);
	}

	/**
	 * Redirect to the plugin settings page after single-plugin activation.
	 *
	 * @since 3.8.0
	 */
	public function maybe_redirect_after_activation() {
		if ( ! get_option( 'wp-post-modal_do_activation_redirect', false ) ) {
			return;
		}

		delete_option( 'wp-post-modal_do_activation_redirect' );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Core WordPress query flag during bulk plugin activation.
		if ( isset( $_GET['activate-multi'] ) || wp_doing_ajax() || ( defined( 'WP_CLI' ) && WP_CLI ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		wp_safe_redirect( admin_url( 'options-general.php?page=' . $this->plugin_name ) );
		exit;
	}

	/**
	 * Add an options page under the Settings submenu.
	 *
	 * @since  1.0.0
	 */
	public function add_options_page() {
		$this->plugin_screen_hook_suffix = (string) add_options_page(
			__( 'WP Post Popup Settings', 'wp-post-modal' ),
			__( 'WP Post Popup', 'wp-post-modal' ),
			'manage_options',
			$this->plugin_name,
			array( $this, 'display_options_page' )
		);
	}

	/**
	 * Register all related settings of this plugin.
	 *
	 * @since  1.0.0
	 */
	public function register_setting() {
		add_settings_section(
			$this->option_name . '_general',
			__( 'General', 'wp-post-modal' ),
			array( $this, $this->option_name . '_general_cb' ),
			$this->plugin_name
		);

		// Container ID.
		add_settings_field(
			$this->option_name . '_container',
			__( 'Container ID', 'wp-post-modal' ),
			array( $this, $this->option_name . '_container_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_container' )
		);

		// Close button.
		add_settings_field(
			$this->option_name . '_close',
			__( 'Close Button', 'wp-post-modal' ),
			array( $this, $this->option_name . '_close_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_close' )
		);

		// Modal Link Class.
		add_settings_field(
			$this->option_name . '_modal_link_class',
			__( 'Set Custom Modal Link Class', 'wp-post-modal' ),
			array( $this, $this->option_name . '_modal_link_class_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_modal_link_class' )
		);

		// Breakpoint.
		add_settings_field(
			$this->option_name . '_breakpoint',
			__( 'Breakpoint', 'wp-post-modal' ),
			array( $this, $this->option_name . '_breakpoint_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_breakpoint' )
		);

		// Activate styling.
		add_settings_field(
			$this->option_name . '_styling',
			__( 'Activate basic styling', 'wp-post-modal' ),
			array( $this, $this->option_name . '_styling_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_styling' )
		);

		// Disable body scrolling.
		add_settings_field(
			$this->option_name . '_scrolling',
			__( 'Disable body scrolling', 'wp-post-modal' ),
			array( $this, $this->option_name . '_scrolling_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_scrolling' )
		);

		// Show loader.
		add_settings_field(
			$this->option_name . '_loader',
			__( 'Show animated loader', 'wp-post-modal' ),
			array( $this, $this->option_name . '_loader_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_loader' )
		);

		// Update URL state in address bar.
		add_settings_field(
			$this->option_name . '_urlstate',
			__( 'Dynamically update URL in address bar when modal is open', 'wp-post-modal' ),
			array( $this, $this->option_name . '_urlstate_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_urlstate' )
		);

		// Disable Visual Editor Button.
		add_settings_field(
			$this->option_name . '_button',
			__( 'Disable Visual Editor Button', 'wp-post-modal' ),
			array( $this, $this->option_name . '_button_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_button' )
		);

		// Use REST method.
		add_settings_field(
			$this->option_name . '_rest',
			__( 'Use Rest API Method', 'wp-post-modal' ),
			array( $this, $this->option_name . '_rest_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_rest' )
		);

		// Use iframe method for external links.
		add_settings_field(
			$this->option_name . '_iframe',
			__( 'Use iFrame Method for external links', 'wp-post-modal' ),
			array( $this, $this->option_name . '_iframe_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_iframe' )
		);

		// Disable native content wrapping.
		add_settings_field(
			$this->option_name . '_wrapping',
			__( 'Disable native content wrapping', 'wp-post-modal' ),
			array( $this, $this->option_name . '_wrapping_cb' ),
			$this->plugin_name,
			$this->option_name . '_general',
			array( 'label_for' => $this->option_name . '_wrapping' )
		);

		// Styling example section.
		add_settings_section(
			$this->option_name . '_styling_example',
			__( 'Styling Example', 'wp-post-modal' ),
			array( $this, $this->option_name . '_styling_example_cb' ),
			$this->plugin_name
		);

		// Register settings with valid sanitization callbacks.
		register_setting(
			$this->plugin_name,
			$this->option_name . '_container',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, $this->option_name . '_sanitize_container' ),
				'default'           => '',
			)
		);
		register_setting(
			$this->plugin_name,
			$this->option_name . '_close',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, $this->option_name . '_sanitize_close' ),
				'default'           => '',
			)
		);
		register_setting(
			$this->plugin_name,
			$this->option_name . '_modal_link_class',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, $this->option_name . '_sanitize_modal_link_class' ),
				'default'           => '',
			)
		);
		register_setting(
			$this->plugin_name,
			$this->option_name . '_breakpoint',
			array(
				'type'              => 'string',
				'sanitize_callback' => array( $this, $this->option_name . '_sanitize_breakpoint' ),
				'default'           => '',
			)
		);

		$checkbox_options = array(
			'_styling',
			'_scrolling',
			'_loader',
			'_urlstate',
			'_button',
			'_rest',
			'_iframe',
			'_wrapping',
		);

		foreach ( $checkbox_options as $suffix ) {
			register_setting(
				$this->plugin_name,
				$this->option_name . $suffix,
				array(
					'type'              => 'string',
					'sanitize_callback' => array( $this, $this->option_name . '_sanitize_checkbox' ),
					'default'           => '',
				)
			);
		}
	}

	/**
	 * Sanitize container ID option.
	 *
	 * @since  3.8.0
	 * @param  mixed $input Raw option value.
	 * @return string
	 */
	public function wp_post_modal_sanitize_container( $input ) {
		if ( ! is_scalar( $input ) ) {
			return '';
		}
		$sanitized = ltrim( sanitize_text_field( trim( (string) $input ) ), '#' );
		return sanitize_html_class( $sanitized );
	}

	/**
	 * Sanitize close button text option.
	 *
	 * @since  3.8.0
	 * @param  mixed $input Raw option value.
	 * @return string
	 */
	public function wp_post_modal_sanitize_close( $input ) {
		return is_scalar( $input ) ? sanitize_text_field( trim( (string) $input ) ) : '';
	}

	/**
	 * Sanitize custom modal link CSS class option.
	 *
	 * @since  3.8.0
	 * @param  mixed $input Raw option value.
	 * @return string
	 */
	public function wp_post_modal_sanitize_modal_link_class( $input ) {
		if ( ! is_scalar( $input ) ) {
			return '';
		}
		$sanitized = ltrim( sanitize_text_field( trim( (string) $input ) ), '.' );
		return sanitize_html_class( $sanitized );
	}

	/**
	 * Sanitize breakpoint option.
	 *
	 * @since  3.8.0
	 * @param  mixed $input Raw option value.
	 * @return string
	 */
	public function wp_post_modal_sanitize_breakpoint( $input ) {
		if ( ! is_scalar( $input ) ) {
			return '';
		}
		$trimmed = trim( (string) $input );
		if ( '' === $trimmed ) {
			return '';
		}
		return (string) absint( $trimmed );
	}

	/**
	 * Sanitize checkbox options.
	 *
	 * @since  3.8.0
	 * @param  mixed $input Raw option value.
	 * @return string
	 */
	public function wp_post_modal_sanitize_checkbox( $input ) {
		return '1' === (string) $input ? '1' : '';
	}

	/**
	 * Render the input for container ID.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_container_cb() {
		$container = (string) get_option( $this->option_name . '_container', '' );
		?>
		<fieldset>
			<label>
				<input
					type="text"
					size="40"
					name="<?php echo esc_attr( $this->option_name . '_container' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_container' ); ?>"
					value="<?php echo esc_attr( $container ); ?>"
					placeholder="<?php echo esc_attr__( "Default is 'modal-ready'", 'wp-post-modal' ); ?>"
				/>
			</label>
			<p class="description">
				<?php esc_html_e( 'Optional: Set the ID of the container that you want popped up. By default, this plugin wraps the_content() of any Post/Page with a div that has the ID of "modal-ready". If you change this value, your content will still be wrapped in modal-ready, but the popup will use your custom ID defined here. Be careful as not all IDs will work.', 'wp-post-modal' ); ?>
			</p>
		</fieldset>
		<?php
	}

	/**
	 * Render the input for close button.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_close_cb() {
		$close = (string) get_option( $this->option_name . '_close', '' );
		?>
		<fieldset>
			<label>
				<input
					type="text"
					size="40"
					name="<?php echo esc_attr( $this->option_name . '_close' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_close' ); ?>"
					value="<?php echo esc_attr( $close ); ?>"
					placeholder="<?php echo esc_attr__( "Default is '×'", 'wp-post-modal' ); ?>"
				/>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * Render the input for modal link class.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_modal_link_class_cb() {
		$modal_link_class = (string) get_option( $this->option_name . '_modal_link_class', '' );
		?>
		<fieldset>
			<label>
				<input
					type="text"
					size="40"
					name="<?php echo esc_attr( $this->option_name . '_modal_link_class' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_modal_link_class' ); ?>"
					value="<?php echo esc_attr( $modal_link_class ); ?>"
					placeholder="<?php echo esc_attr__( "Default is 'modal-link'", 'wp-post-modal' ); ?>"
				/>
			</label>
			<p class="description"><?php esc_html_e( 'Override the default modal link class.', 'wp-post-modal' ); ?></p>
		</fieldset>
		<?php
	}

	/**
	 * Render the input for breakpoint.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_breakpoint_cb() {
		$breakpoint = (string) get_option( $this->option_name . '_breakpoint', '' );
		?>
		<fieldset>
			<label>
				<input
					type="text"
					size="40"
					name="<?php echo esc_attr( $this->option_name . '_breakpoint' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_breakpoint' ); ?>"
					value="<?php echo esc_attr( $breakpoint ); ?>"
					placeholder="<?php echo esc_attr__( "Enter number without 'px'", 'wp-post-modal' ); ?>"
				/>
			</label>
			<p class="description">
				<?php esc_html_e( 'Below this value, the popup link will redirect to the page instead of opening the popup. Enter "0" if you want the popup to work on all screen sizes. If left blank, the default breakpoint is 768px.', 'wp-post-modal' ); ?>
			</p>
		</fieldset>
		<?php
	}

	/**
	 * Render the checkbox for styling.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_styling_cb() {
		$styling = get_option( $this->option_name . '_styling', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_styling' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_styling' ); ?>"
					value="1"
					<?php checked( $styling, '1' ); ?>
				/>
			</label>
		</fieldset>
		<a href="https://wp-post-modal.allureprojects.com/modal-css/" target="_blank" rel="noopener noreferrer">
			<?php esc_html_e( 'See CSS used for basic styling', 'wp-post-modal' ); ?>
		</a>
		<?php
	}

	/**
	 * Render the checkbox for disabling body scrolling.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_scrolling_cb() {
		$scrolling = get_option( $this->option_name . '_scrolling', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_scrolling' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_scrolling' ); ?>"
					value="1"
					<?php checked( $scrolling, '1' ); ?>
				/>
			</label>
		</fieldset>
		<p class="description">
			<?php esc_html_e( 'Disable body scrolling when popup is open. Note: This will cause the body position to jump when the popup is open and to scroll back to the previous position when the popup is closed.', 'wp-post-modal' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the checkbox for loader.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_loader_cb() {
		$loader = get_option( $this->option_name . '_loader', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_loader' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_loader' ); ?>"
					value="1"
					<?php checked( $loader, '1' ); ?>
				/>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * Render the checkbox for URL state.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_urlstate_cb() {
		$urlstate = get_option( $this->option_name . '_urlstate', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_urlstate' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_urlstate' ); ?>"
					value="1"
					<?php checked( $urlstate, '1' ); ?>
				/>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * Render the checkbox for disabling TinyMCE button.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_button_cb() {
		$button = get_option( $this->option_name . '_button', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_button' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_button' ); ?>"
					value="1"
					<?php checked( $button, '1' ); ?>
				/>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * Render the text for the general section.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_general_cb() {
		echo '<p>' . esc_html__( 'A few options for the WP Post Popup plugin.', 'wp-post-modal' ) . '</p>';
	}

	/**
	 * Render the image for the styling example.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_styling_example_cb() {
		printf(
			'<img src="%s" width="300" alt="%s" />',
			esc_url( plugins_url( 'images/modal-styling-example.jpg', __FILE__ ) ),
			esc_attr__( 'WP Post Popup styling example', 'wp-post-modal' )
		);
	}

	/**
	 * Render the checkbox for REST method.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_rest_cb() {
		$rest = get_option( $this->option_name . '_rest', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_rest' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_rest' ); ?>"
					value="1"
					<?php checked( $rest, '1' ); ?>
				/>
			</label>
		</fieldset>
		<p class="description">
			<?php esc_html_e( "Use this if your content is loading slow and you aren't using custom templates.", 'wp-post-modal' ); ?>
		</p>
		<?php
	}

	/**
	 * Render the checkbox for iframe method.
	 *
	 * @since  1.0.0
	 */
	public function wp_post_modal_iframe_cb() {
		$iframe = get_option( $this->option_name . '_iframe', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_iframe' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_iframe' ); ?>"
					value="1"
					<?php checked( $iframe, '1' ); ?>
				/>
			</label>
		</fieldset>
		<p class="description">
			<?php
			echo wp_kses(
				__( 'Use this if you want to load non-basic content pages into an iframe (for example, a Google Spreadsheet). Alternatively, add the class <code>iframe</code> to your modal-link.', 'wp-post-modal' ),
				array( 'code' => array() )
			);
			?>
		</p>
		<?php
	}

	/**
	 * Render the checkbox for disabling native content wrapping.
	 *
	 * @since  3.3.1
	 */
	public function wp_post_modal_wrapping_cb() {
		$wrapping = get_option( $this->option_name . '_wrapping', '' );
		?>
		<fieldset>
			<label>
				<input
					type="checkbox"
					name="<?php echo esc_attr( $this->option_name . '_wrapping' ); ?>"
					id="<?php echo esc_attr( $this->option_name . '_wrapping' ); ?>"
					value="1"
					<?php checked( $wrapping, '1' ); ?>
				/>
			</label>
		</fieldset>
		<p class="description">
			<?php
			echo wp_kses(
				__( "Use this if you want to disable the native wrapping of <code>the_content()</code> with the 'modal-ready' div. If this doesn't make sense, you can leave this unchecked.", 'wp-post-modal' ),
				array( 'code' => array() )
			);
			?>
		</p>
		<?php
	}

	/**
	 * Render the options page for plugin.
	 *
	 * @since  1.0.0
	 */
	public function display_options_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		include_once __DIR__ . '/partials/wp-post-modal-admin-display.php';
	}

	/**
	 * Add settings link to plugin page.
	 *
	 * @param array $links Existing plugin action links.
	 *
	 * @return array
	 */
	public function add_settings_link( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=' . $this->plugin_name ) ),
			esc_html__( 'Settings', 'wp-post-modal' )
		);
		$links[] = $settings_link;

		return $links;
	}

	/**
	 * Add Visual Editor button for popup links.
	 *
	 * @param array $buttons Registered TinyMCE buttons.
	 *
	 * @return array
	 */
	public function register_custom_mce_buttons( $buttons ) {
		$buttons[] = 'modal_link';
		return $buttons;
	}

	/**
	 * Register TinyMCE external plugin script.
	 *
	 * @param array $plugin_array External TinyMCE plugins.
	 *
	 * @return array
	 */
	public function enqueue_custom_mce_scripts( $plugin_array ) {
		$plugin_array['wp_post_modal'] = plugin_dir_url( __FILE__ ) . 'js/mce-button.js';
		return $plugin_array;
	}

	/**
	 * Dismissible admin notice thanking the administrator for installing the plugin.
	 */
	public function admin_notice_installed() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="notice notice-success is-dismissible admin-notice-installed">
			<p>
				<strong><?php esc_html_e( 'Thanks for installing WP Post Popup!', 'wp-post-modal' ); ?></strong>
				<?php
				printf(
					/* translators: %s: Link to the WordPress.org plugin review page */
					wp_kses(
						__( 'Please %s to leave a review.', 'wp-post-modal' ),
						array(
							'a' => array(
								'href'   => array(),
								'target' => array(),
								'rel'    => array(),
							),
						)
					),
					'<a href="https://wordpress.org/support/plugin/wp-post-modal/reviews/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'click here', 'wp-post-modal' ) . '</a>'
				);
				?>
			</p>
		</div>
		<?php
	}

	/**
	 * Permanently dismiss the installed admin notice via AJAX.
	 */
	public function dismiss_admin_notice_installed() {
		check_ajax_referer( 'wp_post_modal_dismiss_notice', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized', 'wp-post-modal' ) ), 403 );
		}

		update_option( 'dismiss_admin_notice_installed', time() );
		wp_send_json_success();
	}
}
