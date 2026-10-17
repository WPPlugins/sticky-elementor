<?php
/**
 * Optional analytics discovery in the WordPress admin.
 *
 * @package StickyElementor
 */
namespace SticEl;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AnalyticsPromotion {
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_footer', array( $this, 'render_modal' ) );
		add_action( 'wp_ajax_sticel_analytics_seen', array( $this, 'mark_seen' ) );
		add_action( 'wp_ajax_sticel_analytics_enable', array( $this, 'enable_analytics' ) );
	}


	/** Limit promotion access to administrators with plugin management permissions. */
	private function administrator_access() {
		$user = wp_get_current_user();
		return in_array( 'administrator', (array) $user->roles, true )
			&& current_user_can( 'manage_options' )
			&& current_user_can( 'install_plugins' )
			&& current_user_can( 'activate_plugins' )
			&& ! is_network_admin();
	}

	private function should_show() {
		if ( ! $this->administrator_access() ) {
			return false;
		}
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		foreach ( get_plugins() as $file => $plugin ) {
			if ( ( 'live-traffic-analytics' === $plugin['TextDomain'] || 'live-traffic-analytics/live-traffic-analytics.php' === $file ) && is_plugin_active( $file ) ) {
				return false;
			}
		}
		return true;
	}

	public function register_menu() {
		if ( $this->should_show() ) {
			add_options_page( __( 'Live Traffic Analytics', 'sticky-elementor' ), __( 'Analytics', 'sticky-elementor' ), 'manage_options', 'sticel-analytics', array( $this, 'render_page' ) );
		}
	}

	public function enqueue_assets() {
		if ( ! $this->should_show() ) {
			return;
		}
		add_thickbox();
		wp_enqueue_style( 'sticel-analytics-promotion', STICEL_ASSETS_URL . 'css/analytics-promotion.css', array( 'thickbox' ), (string) filemtime( STICEL_PATH . 'assets/css/analytics-promotion.css' ) );
		wp_enqueue_script( 'sticel-analytics-promotion', STICEL_ASSETS_URL . 'js/analytics-promotion.js', array( 'jquery', 'thickbox' ), (string) filemtime( STICEL_PATH . 'assets/js/analytics-promotion.js' ), true );
		wp_localize_script( 'sticel-analytics-promotion', 'sticelAnalyticsPromotion', array(
			'seen' => (bool) get_user_meta( get_current_user_id(), 'sticel_analytics_promotion_seen', true ),
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'sticel_analytics_seen' ),
			'enableNonce' => wp_create_nonce( 'sticel_analytics_enable' ),
			'loading' => __( 'View', 'sticky-elementor' ),
			'active' => '✓',
			'error' => __( 'Could not set up Analytics. Please try again.', 'sticky-elementor' ),
		) );
	}


	public function enable_analytics() {
		check_ajax_referer( 'sticel_analytics_enable', 'nonce' );
		if ( ! $this->administrator_access() ) {
			wp_send_json_error( array( 'message' => __( 'You cannot activate plugins.', 'sticky-elementor' ) ), 403 );
		}
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
		$file = '';
		foreach ( get_plugins() as $path => $plugin ) {
			if ( 'live-traffic-analytics' === $plugin['TextDomain'] || 'live-traffic-analytics/live-traffic-analytics.php' === $path ) {
				$file = $path;
				break;
			}
		}
		if ( ! $file ) {
			if ( ! current_user_can( 'install_plugins' ) ) {
				wp_send_json_error( array( 'message' => __( 'You cannot install plugins.', 'sticky-elementor' ) ), 403 );
			}
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
			if ( 'direct' !== get_filesystem_method() ) {
				wp_send_json_error( array( 'message' => __( 'Please install Live Traffic Analytics from Plugins → Add Plugin; your server requires filesystem credentials.', 'sticky-elementor' ) ) );
			}
			$api = plugins_api( 'plugin_information', array( 'slug' => 'live-traffic-analytics', 'fields' => array( 'sections' => false ) ) );
			if ( is_wp_error( $api ) ) {
				wp_send_json_error( array( 'message' => $api->get_error_message() ) );
			}
			$skin = new \WP_Ajax_Upgrader_Skin();
			$upgrader = new \Plugin_Upgrader( $skin );
			$result = $upgrader->install( $api->download_link );
			if ( is_wp_error( $result ) ) {
				wp_send_json_error( array( 'message' => $result->get_error_message() ) );
			}
			if ( ! $result ) {
				wp_send_json_error( array( 'message' => __( 'Installation failed. Please try again from Plugins → Add Plugin.', 'sticky-elementor' ) ) );
			}
			$file = $upgrader->plugin_info();
			if ( ! $file ) {
				wp_send_json_error( array( 'message' => __( 'Could not locate the installed plugin.', 'sticky-elementor' ) ) );
			}
		}
		if ( ! current_user_can( 'activate_plugin', $file ) ) {
			wp_send_json_error( array( 'message' => __( 'You cannot activate this plugin.', 'sticky-elementor' ) ), 403 );
		}
		if ( ! is_plugin_active( $file ) ) {
			$result = activate_plugin( $file );
			if ( is_wp_error( $result ) ) {
				wp_send_json_error( array( 'message' => $result->get_error_message() ) );
			}
		}
		wp_send_json_success( array( 'url' => admin_url( 'admin.php?page=wplta-dashboard#/' ) ) );
	}

	public function mark_seen() {
		check_ajax_referer( 'sticel_analytics_seen', 'nonce' );
		if ( ! $this->administrator_access() ) {
			wp_send_json_error( null, 403 );
		}
		update_user_meta( get_current_user_id(), 'sticel_analytics_promotion_seen', 1 );
		wp_send_json_success();
	}

	public function render_page() {
		if ( ! $this->should_show() ) {
			return;
		}
		echo '<div class="wrap sticel-analytics-page">';
		$this->render_content();
		echo '</div>';
	}

	public function render_modal() {
		if ( ! $this->should_show() ) {
			return;
		}
		echo '<div id="sticel-analytics-modal" style="display:none">';
		$this->render_content();
		echo '</div>';
	}

	private function render_content() {
		?>
		<div class="sticel-analytics-promo">
			<div class="sticel-analytics-banner">
				<h2><?php esc_html_e( 'See your site analytics', 'sticky-elementor' ); ?></h2>
			</div>
			<div class="sticel-analytics-body">
				<button type="button" class="button button-primary sticel-analytics-enable"><?php esc_html_e( 'View', 'sticky-elementor' ); ?></button>
				<p class="sticel-analytics-status" role="status" aria-live="polite"></p>
			</div>
		</div>
		<?php
	}
}
new AnalyticsPromotion();
