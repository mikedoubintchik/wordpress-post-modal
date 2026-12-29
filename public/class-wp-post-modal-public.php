<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://allurewebsolutions.com
 * @since      1.0.0
 *
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/public
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The public-facing functionality of the plugin.
 *
 * @package    WP_Post_Modal
 * @subpackage WP_Post_Modal/public
 * @author     Allure Web Solutions <info@allurewebsolutions.com>
 */
class WP_Post_Modal_Public {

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
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			plugin_dir_url( __FILE__ ) . 'css/wp-post-modal-public.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script(
			$this->plugin_name,
			plugin_dir_url( __FILE__ ) . 'js/wp-post-modal-public.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		$breakpoint       = get_option( 'wp_post_modal_breakpoint', '' );
		$container        = (string) get_option( 'wp_post_modal_container', '' );
		$modal_link_class = (string) get_option( 'wp_post_modal_modal_link_class', '' );

		wp_localize_script(
			$this->plugin_name,
			'fromPHP',
			array(
				'pluginUrl'        => plugin_dir_url( __FILE__ ),
				'breakpoint'       => '' !== (string) $breakpoint ? (string) absint( $breakpoint ) : '768',
				'styled'           => '1' === get_option( 'wp_post_modal_styling', '' ),
				'disableScrolling' => '1' === get_option( 'wp_post_modal_scrolling', '' ),
				'loader'           => '1' === get_option( 'wp_post_modal_loader', '' ),
				'ajax_url'         => admin_url( 'admin-ajax.php' ),
				'siteUrl'          => home_url(),
				'restUrl'          => esc_url_raw( rest_url( $this->plugin_name . '/v1/any-post-type' ) ),
				'restMethod'       => '1' === get_option( 'wp_post_modal_rest', '' ),
				'iframe'           => '1' === get_option( 'wp_post_modal_iframe', '' ),
				'urlState'         => '1' === get_option( 'wp_post_modal_urlstate', '' ),
				'containerID'      => '#' . ( '' !== $container ? $container : 'modal-ready' ),
				'modalLinkClass'   => '' !== $modal_link_class ? $modal_link_class : 'modal-link',
				'isAdmin'          => is_admin(),
				'customizing'      => is_customize_preview(),
			)
		);
	}

	/**
	 * Display modal wrapper markup in the footer.
	 *
	 * @since 1.0.0
	 */
	public function modal_wrapper() {
		$styled = '1' === get_option( 'wp_post_modal_styling', '' ) ? ' styled' : '';
		$close  = (string) get_option( 'wp_post_modal_close', '' );
		if ( '' === $close ) {
			$close = '×';
		}
		?>
		<div class="modal-wrapper<?php echo esc_attr( $styled ); ?>" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr__( 'Popup Dialog', 'wp-post-modal' ); ?>">
			<div class="wp-post-modal">
				<button type="button" aria-label="<?php echo esc_attr__( 'Close', 'wp-post-modal' ); ?>" class="close-modal"><?php echo esc_html( $close ); ?></button>
				<div id="modal-content"></div>
			</div>
		</div>
		<?php
	}

	/**
	 * Register REST API route to retrieve public post content by slug.
	 *
	 * @since 2.0.0
	 */
	public function any_post_api_route() {
		register_rest_route(
			$this->plugin_name . '/v1',
			'/any-post-type/',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_content_by_slug' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'slug' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
					),
				),
			)
		);
	}

	/**
	 * Retrieve published public post content by slug for the REST endpoint.
	 *
	 * @param WP_REST_Request $request REST API request.
	 *
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_content_by_slug( WP_REST_Request $request ) {
		// Register WPBakery shortcodes when WPBakery Page Builder is active.
		if ( class_exists( 'WPBMap' ) && method_exists( 'WPBMap', 'addAllMappedShortcodes' ) ) {
			WPBMap::addAllMappedShortcodes();
		}

		$slug = trim( (string) $request->get_param( 'slug' ), " \t\n\r\0\x0B/" );
		if ( '' === $slug ) {
			return new WP_Error(
				'missing_slug',
				__( 'Post slug is required.', 'wp-post-modal' ),
				array( 'status' => 400 )
			);
		}

		// Strip any anchor fragment if passed along with the slug.
		$hash_pos = strpos( $slug, '#' );
		if ( false !== $hash_pos ) {
			$slug = substr( $slug, 0, $hash_pos );
		}

		$public_post_types = get_post_types( array( 'public' => true ) );
		$post              = get_page_by_path( $slug, ARRAY_A, $public_post_types );

		if ( empty( $post ) || ! is_array( $post ) ) {
			return new WP_Error(
				'post_not_found',
				__( 'Post not found.', 'wp-post-modal' ),
				array( 'status' => 404 )
			);
		}

		if ( ! empty( $post['post_password'] ) ) {
			return new WP_Error(
				'post_password_protected',
				__( 'Post is password protected.', 'wp-post-modal' ),
				array( 'status' => 403 )
			);
		}

		if ( 'publish' !== $post['post_status'] ) {
			return new WP_Error(
				'post_private',
				__( 'Post is not published.', 'wp-post-modal' ),
				array( 'status' => 403 )
			);
		}

		if ( '' === $post['post_content'] ) {
			return new WP_Error(
				'post_empty',
				__( 'Post is empty.', 'wp-post-modal' ),
				array( 'status' => 404 )
			);
		}

		$post['post_content'] = apply_filters( 'the_content', $post['post_content'] );
		$filtered_post        = array_intersect_key( $post, array_flip( array( 'post_content' ) ) );

		return new WP_REST_Response( $filtered_post, 200 );
	}

	/**
	 * Wrap post content in the modal container ID.
	 *
	 * @param string $content Post content.
	 *
	 * @return string
	 *
	 * @since 1.0.0
	 */
	public function wrap_content( $content ) {
		if ( ! empty( $content ) ) {
			$custom_div_id = apply_filters( 'define_wrapping_div_id', null );
			$div_id        = ! empty( $custom_div_id ) ? (string) $custom_div_id : 'modal-ready';

			return '<div id="' . esc_attr( $div_id ) . '">' . $content . '</div>';
		}

		return $content;
	}
}
