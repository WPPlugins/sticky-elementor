<?php
/**
 * Plugin Name: Sticky Elementor – Sticky Header, Section, Logo & Back to Top Button
 * Description: Make any Elementor header, footer, logo, or section sticky with animations, shrink effects, scroll delay, and responsive controls — no Pro needed.
 * Version: 1.1.3
 * Author: Bhumi
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * Tested up to: 6.8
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

define( 'STICEL_HEADER_VERSION', '1.1.3' );
define( 'STICEL_PREVIOUS_STABLE_VERSION', '1.1.3' );

require_once STICEL_PATH . 'includes/class-sticel-plugin-loader.php';
require_once STICEL_PATH . 'includes/deactivation-feedback.php';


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

/**
 * Feedback report
 *
 * @since 1.1.2
 */
function se_enqueue_feedback_scripts( $hook ) {
	if ( $hook !== 'plugins.php' ) {
		return;
	}

	$se_plugin_version = '1.0.11';

	wp_enqueue_script( 'se-firebase-app', STICEL_ASSETS_URL . 'js/firebase-app-compat.js', array(), $se_plugin_version, true );
	wp_enqueue_script( 'se-firebase-firestore', STICEL_ASSETS_URL . 'js/firebase-firestore-compat.js', array( 'se-firebase-app' ), $se_plugin_version, true );
	wp_enqueue_script( 'se-feedback-script', STICEL_ASSETS_URL . 'js/se-feedback.js', array( 'se-firebase-firestore' ), $se_plugin_version, true );

	wp_localize_script(
		'se-feedback-script',
		'se_feedback_vars',
		array(
			'site_url' => esc_url( site_url() ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'se_enqueue_feedback_scripts' );
