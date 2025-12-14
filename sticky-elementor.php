<?php
/**
 * Plugin Name: Sticky Elementor – Sticky Header, Menu Color After Sticky, Logo Swap & Back to Top Button
 * Description: Make any Elementor header, footer, logo, or section sticky with animations, shrink effects, scroll delay, and responsive controls — no Pro needed.
 * Version: 1.1.14
 * Author: Bhumi
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * Tested up to: 6.9
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sticky-elementor
 *
 * @package StickyElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define plugin constants with a unique prefix.
define( 'STICEL_FILE', __FILE__ );
define( 'STICEL_PLUGIN_BASE', plugin_basename( STICEL_FILE ) );
define( 'STICEL_PATH', plugin_dir_path( STICEL_FILE ) );
define( 'STICEL_MODULES_PATH', STICEL_PATH . 'includes/modules/' );
define( 'STICEL_URL', plugins_url( '/', STICEL_FILE ) );
define( 'STICEL_ASSETS_URL', STICEL_URL . 'assets/' );
define( 'STICKY_PLUGIN_URL', plugins_url( '/', STICEL_FILE ) );

define( 'STICEL_HEADER_VERSION', '1.1.13' );
define( 'STICEL_PREVIOUS_STABLE_VERSION', '1.1.13' );

require_once STICEL_PATH . 'includes/class-sticel-plugin-loader.php';

/**
 * Initialize plugin.
 *
 * @since 1.0.1
 */
function sticel_plugin_loader_init() {
	if ( class_exists( 'SticEl\StickyElementorPluginLoader' ) ) {
		$plugin = new SticEl\StickyElementorPluginLoader();
		$plugin->init();
	}
}
add_action( 'plugins_loaded', 'sticel_plugin_loader_init' );