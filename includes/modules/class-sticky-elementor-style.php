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
				$this->register_sticky_controls( $element, 'button', __( 'Sticky Button', 'sticky-elementor' ), '.elementor-button' );
			},
			10,
			2
		);

		add_action(
			'elementor/element/heading/section_title_style/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls( $element, 'heading', __( 'Sticky Heading', 'sticky-elementor' ), '.elementor-heading-title' );
			},
			10,
			2
		);

		add_action(
			'elementor/element/icon/section_style_icon/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls( $element, 'icon', __( 'Sticky Icon', 'sticky-elementor' ), '.elementor-icon' );
			},
			10,
			2
		);

		add_action(
			'elementor/element/nav-menu/section_style_main-menu/after_section_end',
			function ( $element, $args ) {
				$this->register_sticky_controls( $element, 'navmenu', __( 'Sticky Nav Menu', 'sticky-elementor' ), '.elementor-nav-menu', '.elementor-nav-menu li a' );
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
	public function register_sticky_controls( $element, $prefix, $label, $selector, $navmenu_text = '' ) {

		$element->start_controls_section(
			'sticky_' . $prefix . '_style',
			array(
				'label' => wp_strip_all_tags( $label ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_notice',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => '<strong style="color:#d63638;">Note:</strong> These sticky styles will only work if you enable <em>Sticky</em> in the container\'s <strong>Advanced → Sticky General</strong> options.',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		if ( 'navmenu' === $prefix ) {
			$element->add_control(
				'sticky_' . $prefix . '_text_color',
				array(
					'label'     => __( 'Text Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}} {$navmenu_text}" => 'color: {{VALUE}} !important;',
					),
				)
			);
			$element->add_control(
				'sticky_' . $prefix . '_underline_color',
				array(
					'label'     => __( 'Under Line Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}} {$navmenu_text}::after" => 'background-color: {{VALUE}} !important;',
					),
				)
			);
		} else {
			$element->add_control(
				'sticky_' . $prefix . '_text_color',
				array(
					'label'     => __( 'Text Color', 'sticky-elementor' ),
					'type'      => \Elementor\Controls_Manager::COLOR,
					'selectors' => array(
						".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'color: {{VALUE}} !important;',
					),
				)
			);
		}
		$element->add_group_control(
			\Elementor\Group_Control_Text_Shadow::get_type(),
			array(
				'name'     => 'sticky_' . $prefix . '_text_shadow',
				'selector' => ".yes-is-sticky .elementor-element-{{ID}} {$selector}",
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_font_family',
			array(
				'label'     => __( 'Font Family', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::FONT,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'font-family: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_font_size',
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
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'font-size: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_font_weight',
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
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'font-weight: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_font_style',
			array(
				'label'     => __( 'Font Style', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'options'   => array(
					'normal'  => 'Normal',
					'italic'  => 'Italic',
					'oblique' => 'Oblique',
				),
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'font-style: {{VALUE}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_line_height',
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
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'line-height: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_letter_spacing',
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
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'letter-spacing: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_background',
			array(
				'label'     => __( 'Background Color', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$element->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'sticky_' . $prefix . '_border',
				'selector' => ".yes-is-sticky .elementor-element-{{ID}} {$selector}",
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_border_radius',
			array(
				'label'     => __( 'Border Radius', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" =>
						'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'sticky_' . $prefix . '_box_shadow',
				'selector' => ".yes-is-sticky .elementor-element-{{ID}} {$selector}",
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_padding',
			array(
				'label'     => __( 'Padding', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'separator' => 'before',
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" =>
						'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->add_control(
			'sticky_' . $prefix . '_margin',
			array(
				'label'     => __( 'Margin', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::DIMENSIONS,
				'selectors' => array(
					".yes-is-sticky .elementor-element-{{ID}} {$selector}" =>
						'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$element->end_controls_section();
	}
}

Sticky_Elementor_Style::get_instance();
