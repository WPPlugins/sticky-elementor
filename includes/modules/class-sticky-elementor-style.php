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
					'button',
					'sticky-button-prefix',
					__( 'Sticky Button', 'sticky-elementor' ),
					'.elementor-button',
					'',
					'',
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
					'heading',
					'sticky-heading-prefix',
					__( 'Sticky Heading', 'sticky-elementor' ),
					'.elementor-heading-title', 
					'',
					'',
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
					'icon',
					'sticky-icon-prefix',
					__( 'Sticky Icon', 'sticky-elementor' ),
					'.elementor-icon',
					'', 
					'', 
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
					'navmenu',
					'sticky-nav-menu-prefix',
					__( 'Sticky Nav Menu', 'sticky-elementor' ),
					'.elementor-nav-menu',
					'li a',
					'',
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
					'eael_simple_menu',
					'sticky-eael-simple-menu-prefix',
					__( 'Sticky Simple Menu', 'sticky-elementor' ),
					'',
					'ul li a',
					'ul li ul li a'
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
					'creative-button',
					'sticky-creative-button-prefix',
					__( 'Sticky Button', 'sticky-elementor' ),
					'.eael-creative-button',
					'.cretive-button-text',
					''
				);
			},
			10,
			2
		);

		add_action(
			'elementor/element/wpr-nav-menu/section_style_toggle_button/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'wpr_navmenu',
					'sticky-wpr-nav-menu',
					__( 'Sticky Nav Menu', 'sticky-elementor' ),
					'',
					'.wpr-nav-menu-container li a',
					'.wpr-nav-menu-container li ul li a'
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/wpr-mega-menu/section_style_mobile_menu/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'wpr_mega_navmenu',
					'sticky-wpr-nav-menu',
					__( 'Sticky Nav Menu', 'sticky-elementor' ),
					'',
					'.wpr-nav-menu-container li a',
					'.wpr-nav-menu-container li ul li a'
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/wpr-button/section_style_button/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'wpr_button',
					'sticky-wpr-button',
					__( 'Sticky Button', 'sticky-elementor' ),
					'.wpr-button',
					'.wpr-button-text',
					'' 
				);
			},
			10,
			2
		);

		add_action(
			'elementor/element/premium-nav-menu/ham_close_style_section/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'pre_nav_menu',
					'sticky-pre-nav-menu',
					__( 'Sticky Nav Menu', 'sticky-elementor' ),
					'.premium-nav-menu',
					'.premium-nav-menu li a',
					'.premium-nav-menu li ul li a'
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/premium-addon-button/premium_button_style_section/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'pre_button',
					'sticky-pre-button',
					__( 'Sticky Button', 'sticky-elementor' ),
					'.premium-button',
					'.premium-button-text-icon-wrapper span',
					''
				);
			},
			10,
			2
		);

		add_action(
			'elementor/element/navigation-menu/style_toggle/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'uae_nav_menu',
					'sticky-uae-nav-menu',
					__( 'Sticky Nav Menu', 'sticky-elementor' ),
					'',
					'.hfe-nav-menu ul li a',
					'.hfe-nav-menu ul li ul li a'
				);
			},
			10,
			2
		);

		add_action(
			'elementor/element/ekit-nav-menu/elementskit_mobile_menu_logo_style_tab/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'ekit_nav_menu',
					'sticky-ekit-nav-menu',
					__( 'Sticky Nav Menu', 'sticky-elementor' ),
					'',
					'.elementskit-menu-container ul li a',
					'.elementskit-menu-container ul li ul li a'
				);
			},
			10,
			2
		);
		add_action(
			'elementor/element/elementskit-button/ekit_btn_iconw_style/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls(
					$element,
					'ekit_button',
					'sticky-ekit-button',
					__( 'Sticky Button', 'sticky-elementor' ),
					'.elementskit-btn',
					'', 
					''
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
				'raw'             => '<strong style="color:#d63638;">Note:</strong> These sticky styles will only work if you enable <em>Sticky</em> in <strong>Advanced → Sticky General</strong> options.',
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
					'label'     => __( 'Underline Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$parent_text}::after" => 'background-color: {{VALUE}} !important;',
					),
				)
			);
		} elseif ( 'eael_simple_menu' === $prefix_id || 'wpr_navmenu' === $prefix_id || 'wpr_mega_navmenu' === $prefix_id || 'pre_nav_menu' === $prefix_id || 'ekit_nav_menu' === $prefix_id || 'uae_nav_menu' === $prefix_id) {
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
						".yes-is-sticky .elementor-element-{{ID}}.{$prefix_class}style {$selector} {$parent_text}" => 'color: {{VALUE}} !important;',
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
