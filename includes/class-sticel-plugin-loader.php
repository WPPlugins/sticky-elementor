<?php
/**
 * Main Plugin Loader Class
 *
 * @package StickyElementor
 */

namespace SticEl;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sticky Elementor Plugin Loader.
 */
class StickyElementorPluginLoader {

	/**
	 * Initialize plugin functionality.
	 *
	 * @since 1.0.8
	 */
	public function init() {

		// Ensure the is_plugin_active() function is available.
		if ( ! function_exists( 'is_plugin_active' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		// Check if Elementor is active.
		if ( is_plugin_active( 'elementor/elementor.php' ) ) {
			// Load widget logic.
			require_once STICEL_MODULES_PATH . 'class-sticel-widget-loader.php';
			require_once STICEL_MODULES_PATH . 'class-sticky-elementor-style.php';

			if ( ! get_option( 'sticel_onboarding_done' ) ) {
				add_action( 'admin_menu', array( $this, 'sticel_menu_load' ) );
				add_action( 'admin_enqueue_scripts', array( $this, 'sticel_admin_styles' ) );
				add_action( 'admin_footer', array( $this, 'sticel_adv_notify' ) );
			}
		} else {
			// Show admin notice if Elementor is not active.
			add_action( 'admin_notices', array( $this, 'missing_elementor_notice' ) );
		}
	}

	/**
	 * Admin notice for missing Elementor
	 *
	 * @since 1.0.8
	 */
	public function missing_elementor_notice() {
		$class   = 'notice notice-error';
		$message = __( 'Sticky Elementor requires the Elementor plugin to be installed and active.', 'sticky-elementor' );
		printf( '<div class="%1$s"><p>%2$s</p></div>', esc_attr( $class ), esc_html( $message ) );
	}

	/**
	 * Admin Onbording Menu
	 *
	 * @since 1.1.6
	 */
	public function sticel_menu_load() {
		$capability = 'manage_options';

		if ( current_user_can( $capability ) ) {
			add_action(
				'admin_menu',
				function () {
					add_submenu_page(
						'elementor',
						__( 'Sticky Header', 'sticky-elementor' ),
						__( 'Sticky Header', 'sticky-elementor' ),
						'manage_options',
						'sticky-elementor',
						array( $this, 'sticky_onbording_page' ),
						14
					);
				},
				80
			);
		}
	}

	/**
	 * Admin user Style
	 *
	 * @since 1.0.8
	 */
	public function sticel_admin_styles() {
		wp_enqueue_style(
			'sticel-admin-style',
			STICEL_ASSETS_URL . '/css/sticel-admin.css',
			array(),
			STICEL_HEADER_VERSION,
			'all'
		);
	}

	/**
	 * Admin Notifiy User
	 *
	 * @since 1.1.6
	 */
	function sticel_adv_notify() {

		$capability = 'manage_options';
		if ( current_user_can( $capability ) ) {

			$get_notification = get_option( 'sticel_onboarding_done' );

			if ( ! $get_notification ) { ?>
					<script type="text/javascript">
						document.addEventListener('DOMContentLoaded', function() {
							var menuItem = document.querySelector('.toplevel_page_elementor.menu-top-first');
							if (menuItem) {
								menuItem.classList.add('sticel-user-notify');
							}
						});
					</script>
					<?php
			}
		}
	}

	/**
	 * Admin Notifiy HTML
	 *
	 * @since 1.1.6
	 */
	public function sticky_onbording_page() {

		if ( get_option( 'sticel_onboarding_done' ) ) {
			return;
		}

		$image_url = esc_url( STICEL_ASSETS_URL . 'img/onbording_menu.png' );

		echo '<div id="sticel-onboarding-popup" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.65);z-index:9999;display:flex;align-items:center;justify-content:center;backdrop-filter: blur(1px);">';
		echo '<div style="background:#fff;width:800px;max-width:95%;border-radius:12px;padding:30px;box-shadow:0 10px 25px rgba(0,0,0,0.3);position:relative;font-family:Arial,sans-serif;display:flex;align-items:center;">';
		echo '<div style="flex:0 0 250px;margin-right:20px;">';
			echo '<img src="' . esc_url( $image_url ) . '" style="width:100%;border-radius:12px;object-fit:cover;" alt="' . esc_attr__( 'Sticky Elementor Features', 'sticky-elementor' ) . '">';
		echo '</div>';
		echo '<div style="flex:1;">';
			echo '<h2 style="margin-top:0;font-size:24px;color:#333;text-align:center;">' . esc_html__( '🎉 Welcome to Sticky Elementor!', 'sticky-elementor' ) . '</h2>';
			echo '<p style="font-size:15px;color:#555;text-align:center;margin-bottom:25px;">' . esc_html__( 'Let’s quickly walk you through the key features that make your headers & sections sticky, stylish, and powerful.', 'sticky-elementor' ) . '</p>';
			echo '<div style="margin-bottom:20px;">';
				echo '<div style="margin-bottom:15px;padding:12px;border-left:4px solid #6c63ff;background:#f8f8ff;border-radius:6px;">';
					echo '<strong>' . esc_html__( '✨ Sticky Controls:', 'sticky-elementor' ) . '</strong> ' . esc_html__( 'Apply sticky effects to headers, sections, logos & toolbars with ease.', 'sticky-elementor' );
				echo '</div>';
				echo '<div style="margin-bottom:15px;padding:12px;border-left:4px solid #ff6584;background:#fff7f9;border-radius:6px;">';
					echo '<strong>' . esc_html__( '🎨 Advanced Styling:', 'sticky-elementor' ) . '</strong> ' . esc_html__( 'Add blur, shadows, glow, and even liquid glass effects for a modern touch.', 'sticky-elementor' );
				echo '</div>';
				echo '<div style="margin-bottom:15px;padding:12px;border-left:4px solid #4caf50;background:#f3fff5;border-radius:6px;">';
					echo '<strong>' . esc_html__( '⬆ Back to Top Button:', 'sticky-elementor' ) . '</strong> ' . esc_html__( 'Smooth scrolling button with multiple styles & animations.', 'sticky-elementor' );
				echo '</div>';
				echo '<div style="margin-bottom:15px;padding:12px;border-left:4px solid #ff9800;background:#fff9f3;border-radius:6px;">';
					echo '<strong>' . esc_html__( '⚡ Quick Setup:', 'sticky-elementor' ) . '</strong> ' . esc_html__( 'Works seamlessly with Elementor & Essential Addons widgets.', 'sticky-elementor' );
				echo '</div>';
				echo '<div style="margin-bottom:15px;padding:12px;border-left:4px solid #2196f3;background:#f3f9ff;border-radius:6px;">';
					echo '<strong>' . esc_html__( '🖼 Change Logo After Sticky:', 'sticky-elementor' ) . '</strong> ' . esc_html__( 'Replace or switch your logo once the header becomes sticky.', 'sticky-elementor' );
				echo '</div>';
			echo '</div>';
			echo '<div style="text-align:right;margin-top:20px;">';
				echo '<button id="sticel-onboarding-finish" style="background:#4CAF50;color:#fff;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;position:relative;">'
					. esc_html__( 'Close', 'sticky-elementor' )
					. '</button>';
			echo '</div>';
		echo '</div>';
		echo '</div>';
		echo '</div>';
		echo '<script>
			document.getElementById("sticel-onboarding-finish").addEventListener("click", function() {
				var btn = this;
				btn.disabled = true;
				btn.innerHTML = \'<span style="display:inline-block;width:16px;height:16px;border:2px solid #fff;border-top:2px solid transparent;border-radius:50%;animation:spin 1s linear infinite;margin-right:8px;vertical-align:middle;"></span>Processing...\';
			});
			var style = document.createElement("style");
			style.innerHTML = "@keyframes spin {0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}";
			document.head.appendChild(style);
			</script>';
	}
}
