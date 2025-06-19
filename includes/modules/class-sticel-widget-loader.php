<?php
/**
 * Sticky Elementor - Widget Loader
 *
 * Adds sticky controls to Elementor containers.
 *
 * @package StickyElementor
 */

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sticky Widgets Loader.
 */
class SticEl_Widget_Loader {

	/**
	 * Singleton instance.
	 *
	 * @var SticEl_Widget_Loader|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return SticEl_Widget_Loader
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor - hook into Elementor and enqueue assets.
	 */
	public function __construct() {
		add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'add_sticky_controls' ), 10, 2 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Add custom sticky controls to Elementor containers.
	 *
	 * @param \Elementor\Element_Base $element The element instance.
	 * @param array $args is required by the hook signature but not used currently.
	 */
	public function add_sticky_controls( $element, $args ) {
		$element->start_controls_section(
			'sticel_sticky_section',
			array(
				'label' => __( 'Sticky Settings', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);

		$element->add_control(
			'sticel_sticky_enabled',
			array(
				'label'              => __( 'Enable Sticky', 'sticky-elementor' ),
				'type'               => Controls_Manager::SWITCHER,
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_sticky_top',
			array(
				'label'              => __( 'Top Offset (px)', 'sticky-elementor' ),
				'type'               => Controls_Manager::NUMBER,
				'default'            => 0,
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_sticky_padding',
			array(
				'label'              => __( 'Padding', 'sticky-elementor' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_sticky_width',
			array(
				'label'              => __( 'Width (px or %)', 'sticky-elementor' ),
				'type'               => Controls_Manager::TEXT,
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_sticky_background',
			array(
				'label'              => __( 'Background Color', 'sticky-elementor' ),
				'type'               => Controls_Manager::COLOR,
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->end_controls_section();
	}

	/**
	 * Enqueue frontend JavaScript.
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_script(
			'sticel-sticky-elementor',
			STICEL_ASSETS_URL . 'js/sticky-elementor.js',
			array( 'jquery' ),
			'1.0',
			true
		);
	}
}

// Initialize the widget loader.
SticEl_Widget_Loader::get_instance();
