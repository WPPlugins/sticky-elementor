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
	 * @param array                   $args is required by the hook signature but not used currently.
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

		$element->add_responsive_control(
			'sticel_sticky_top',
			array(
				'label'              => __( 'Top Offset', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SLIDER,
				'size_units'         => array( 'px', '%', 'em', 'rem', 'vh' ),
				'default'            => array(
					'size' => 0,
					'unit' => 'px',
				),
				'range'              => array(
					'px'  => array(
						'min' => 0,
						'max' => 500,
					),
					'%'   => array(
						'min' => 0,
						'max' => 100,
					),
					'em'  => array(
						'min' => 0,
						'max' => 10,
					),
					'rem' => array(
						'min' => 0,
						'max' => 10,
					),
					'vh'  => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->add_responsive_control(
			'sticel_sticky_width',
			array(
				'label'              => __( 'Width', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SLIDER,
				'size_units'         => array( 'px', '%', 'vw' ),
				'default'            => array(
					'size' => '',
					'unit' => 'px',
				),
				'range'              => array(
					'px' => array(
						'min' => 0,
						'max' => 2000,
					),
					'%'  => array(
						'min' => 0,
						'max' => 100,
					),
					'vw' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);
		$element->add_responsive_control(
			'sticel_sticky_padding',
			array(
				'label'              => __( 'Padding', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'         => array( 'px', '%', 'em', 'rem' ),
				'default'            => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
					'unit'   => 'px',
				),
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_transform_rotate',
			array(
				'label'              => __( 'Rotate Element', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'          => __( 'None', 'sticky-elementor' ),
				'label_on'           => __( 'Custom', 'sticky-elementor' ),
				'return_value'       => 'yes',
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				// 'render_type'        => 'ui',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$element->start_popover();

			$element->add_responsive_control(
				'sticel_rotate_x',
				array(
					'label'              => __( 'Rotate X (deg)', 'sticky-elementor' ),
					'type'               => \Elementor\Controls_Manager::SLIDER,
					'size_units'         => array( 'deg' ),
					'range'              => array(
						'deg' => array(
							'min' => -360,
							'max' => 360,
						),
					),
					'default'            => array(
						'size' => 0,
						'unit' => 'deg',
					),
					'condition'          => array(
						'sticel_transform_rotate' => 'yes',
					),
					'frontend_available' => true,
				)
			);

			$element->add_responsive_control(
				'sticel_rotate_y',
				array(
					'label'              => __( 'Rotate Y (deg)', 'sticky-elementor' ),
					'type'               => \Elementor\Controls_Manager::SLIDER,
					'size_units'         => array( 'deg' ),
					'range'              => array(
						'deg' => array(
							'min' => -360,
							'max' => 360,
						),
					),
					'default'            => array(
						'size' => 0,
						'unit' => 'deg',
					),
					'condition'          => array(
						'sticel_transform_rotate' => 'yes',
					),
					'frontend_available' => true,
				)
			);

		$element->end_popover();

		$element->add_responsive_control(
			'sticel_sticky_background',
			array(
				'label'              => __( 'Background Color', 'sticky-elementor' ),
				'type'               => Controls_Manager::COLOR,
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_ebtn_color',
			array(
				'label'              => __( 'Elementor Button Color', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'          => __( 'None', 'sticky-elementor' ),
				'label_on'           => __( 'Custom', 'sticky-elementor' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->start_popover();

		$element->add_control(
			'sticel_ebtn_background_color',
			array(
				'label'              => __( 'Background Color', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::COLOR,
				'condition'          => array( 'sticel_ebtn_color' => 'yes' ),
				'selectors'          => array(
					'{{WRAPPER}}.yes-is-sticky .elementor-button' => 'background-color: {{VALUE}};',
				),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_ebtn_text_color',
			array(
				'label'              => __( 'Text Color', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::COLOR,
				'condition'          => array( 'sticel_ebtn_color' => 'yes' ),
				'selectors'          => array(
					'{{WRAPPER}}.yes-is-sticky .elementor-button' => 'color: {{VALUE}};',
				),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_ebtn_border_color',
			array(
				'label'              => __( 'Border Color', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::COLOR,
				'condition'          => array( 'sticel_ebtn_color' => 'yes' ),
				'selectors'          => array(
					'{{WRAPPER}}.yes-is-sticky .elementor-button' => 'border-color: {{VALUE}};',
				),
				'frontend_available' => true,
			)
		);

		$element->add_control(
			'sticel_ebtn_border_radius',
			array(
				'label'              => __( 'Border Radius', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units'         => array( 'px', '%', 'em', 'rem' ),
				'default'            => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
					'unit'   => 'px',
				),
				'selectors'          => array(
					'{{WRAPPER}}.yes-is-sticky .elementor-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'          => array( 'sticel_ebtn_color' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$element->end_popover();

		$element->add_control(
			'sticel_sticky_animation',
			array(
				'label'              => __( 'Sticky Animation', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SELECT,
				'default'            => 'none',
				'options'            => array(
					'none'       => __( 'None', 'sticky-elementor' ),
					'fade-in'    => __( 'Fade In', 'sticky-elementor' ),
					'slide-up'   => __( 'Slide Up', 'sticky-elementor' ),
					'slide-down' => __( 'Slide Down', 'sticky-elementor' ),
					'zoom-in'    => __( 'Zoom In', 'sticky-elementor' ),
					'flip-in'    => __( 'Flip In', 'sticky-elementor' ),
				),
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
		wp_enqueue_style(
			'sticel-sticky-elementor',
			STICEL_ASSETS_URL . 'css/sticky-elementor.css',
			array(), // No dependencies
			'1.0',
			'all'
		);
	}
}

// Initialize the widget loader.
SticEl_Widget_Loader::get_instance();
