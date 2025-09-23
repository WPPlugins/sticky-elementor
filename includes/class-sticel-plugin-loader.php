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
}
