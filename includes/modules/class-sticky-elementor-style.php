<?php
/**
 * Sticky Elementor - Button Style Extension
 *
 * @package StickyElementor
 *
 * @since 1.1.2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

class Sticky_Elementor_Style {

	/**
	 * Instance
	 *
	 * @var Sticky_Elementor_Style|null
	 */
	private static $instance = null;

	/**
	 * Get instance
	 *
	 * @return Sticky_Elementor_Style
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor
	 */
	public function __construct() {

		add_action(
			'elementor/element/button/section_style/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'button', // Controller Id.
					'sticky-button-prefix', // Prefix Class.
					__( 'Sticky Button', 'sticky-elementor' ), // Lable Name.
					'.elementor-button', // Main class.
					'', // Perent Class.
					'', // Child Class.
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/heading/section_title_style/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'heading', // Controller Id.
					'sticky-heading-prefix', // Prefix Class.
					__( 'Sticky Heading', 'sticky-elementor' ), // Lable Name.
					'.elementor-heading-title', // Main Class.
					'', // Perent Class.
					'', // Child Class.
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/icon/section_style_icon/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'icon', // Controller Id.
					'sticky-icon-prefix', // Prefix Class.
					__( 'Sticky Icon', 'sticky-elementor' ), // Lable name.
					'.elementor-icon', // Main class.
					'', // Perent Class.
					'', // Child Class.
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/nav-menu/section_style_main-menu/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'navmenu', // Controller Id.
					'sticky-nav-menu-prefix', // Prefix Class.
					__( 'Sticky Nav Menu', 'sticky-elementor' ), // Lable Name.
					'.elementor-nav-menu', // Main class.
					'li a', // Parent text.
					'', // Child Class.
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/eael-simple-menu/eael_simple_menu_section_style_dropdown_item/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'eael_simple_menu', // Controller Id.
					'sticky-eael-simple-menu-prefix', // Prefix Class.
					__( 'Sticky Simple Menu', 'sticky-elementor' ), // Lable Name.
					'', // Main Class.
					'ul li a', // Perent Class.
					'ul li ul li a' // Child Class.
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/eael-creative-button/eael_section_creative_button_settings/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'creative-button', // Controller Id.
					'sticky-creative-button-prefix', // Prefix Class.
					__( 'Sticky Button', 'sticky-elementor' ), // Lable Name.
					'.eael-creative-button', // Main class.
					'.cretive-button-text', // Perent class.
					'' // Child Class.
				);
			},
			10,
			2
		);
	}

	/**
	 * Add sticky button style controls
	 *
	 * @param object $element Elementor element instance.
	 * @param array  $args    Arguments.
	 * @since 1.1.2
	 */
	public function register_sticky_controls( $element, $prefix_id, $prefix_class, $label, $selector, $parent_text = '', $child_text = '' ) {

		$element->start_controls_section(
			'sticky_' . $prefix_id . '_style',
			array(
				'label' => wp_strip_all_tags( $label ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_notice',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => '<strong style="color:#d63638;">Note:</strong> These sticky styles will only work if you enable <em>Sticky</em> in the container\'s And Sections <strong>Advanced → Sticky General</strong> options.',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$element->add_control(
			'sticky_prefix_style',
			array(
				'label'        => __( 'Sticky Style Class', 'sticky-elementor' ),
				'type'         => \Elementor\Controls_Manager::TEXT,
				'default'      => 'style',
				'prefix_class' => $prefix_class,
				'classes'      => 'sticky_prefix_style',
			)
		);
		if ( 'navmenu' === $prefix_id ) {
			$element->add_control(
				'sticky_' . $prefix_id . '_text_color',
				array(
					'label'     => __( 'Text Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$parent_text}" => 'color: {{VALUE}} !important;',
					),
				)
			);
			$element->add_control(
				'sticky_' . $prefix_id . '_underline_color',
				array(
					'label'     => __( 'Under Line Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$parent_text}::after" => 'background-color: {{VALUE}} !important;',
					),
				)
			);
		} elseif ( 'eael_simple_menu' === $prefix_id ) {
			$element->add_control(
				'sticky_' . $prefix_id . '_text_color',
				array(
					'label'     => __( 'Text Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$parent_text}" => 'color: {{VALUE}} !important;',
					),
				)
			);
			$element->add_control(
				'sticky_' . $prefix_id . '_submenu_color',
				array(
					'label'     => __( 'Sub Menu Text Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$child_text}" => 'color: {{VALUE}} !important;',
					),
				)
			);
		} else {
			$element->add_control(
				'sticky_' . $prefix_id . '_text_color',
				array(
					'label'     => __( 'Text Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" => 'color: {{VALUE}} !important;',
					),
				)
			);
		}
		$element->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'sticky_' . $prefix_id . '_text_shadow',
				'selector' => ".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}",
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_font_family',
			array(
				'label'     => __( 'Font Family', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::FONT,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'font-family: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_font_size',
			array(
				'label'     => __( 'Font Size', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => 8,
						'max' => 200,
					),
				),
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'font-size: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_font_weight',
			array(
				'label'     => __( 'Font Weight', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					'100' => '100',
					'200' => '200',
					'300' => '300',
					'400' => '400',
					'500' => '500',
					'600' => '600',
					'700' => '700',
					'800' => '800',
					'900' => '900',
				),
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'font-weight: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_font_style',
			array(
				'label'     => __( 'Font Style', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					'normal'  => 'Normal',
					'italic'  => 'Italic',
					'oblique' => 'Oblique',
				),
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'font-style: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_line_height',
			array(
				'label'     => __( 'Line Height', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'em' => array(
						'min' => 0.5,
						'max' => 5,
					),
				),
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'line-height: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_letter_spacing',
			array(
				'label'     => __( 'Letter Spacing', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SLIDER,
				'range'     => array(
					'px' => array(
						'min' => -5,
						'max' => 20,
					),
				),
				'separator' => 'after',
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'letter-spacing: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_background',
			array(
				'label'     => __( 'Background Color', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_padding',
			array(
				'label'     => __( 'Padding', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'separator' => 'before',
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" =>
						'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_margin',
			array(
				'label'     => __( 'Margin', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" =>
						'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_border_style',
			array(
				'label'     => __( 'Border Type', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => array(
					'none'   => __( 'None', 'sticky-elementor' ),
					'solid'  => __( 'Solid', 'sticky-elementor' ),
					'dashed' => __( 'Dashed', 'sticky-elementor' ),
					'dotted' => __( 'Dotted', 'sticky-elementor' ),
					'double' => __( 'Double', 'sticky-elementor' ),
				),
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" => 'border-style: {{VALUE}} !important;',
				),
			)
		);
		$element->add_responsive_control(
			'sticky_' . $prefix_id . '_border_width',
			array(
				'label'      => __( 'Border Width', 'sticky-elementor' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_border_color',
			array(
				'label'     => __( 'Border Color', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" => 'border-color: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix_id . '_border_radius',
			array(
				'label'     => __( 'Border Radius', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}" =>
						'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sticky_' . $prefix_id . '_box_shadow',
				'selector' => ".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector}",
			)
		);
		$element->end_controls_section();
	}
}

Sticky_Elementor_Style::get_instance();
