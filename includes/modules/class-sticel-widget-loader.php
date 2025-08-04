<?php
/**
 * Sticky Elementor - Widget Loader
 *
 * Adds sticky controls to Elementor containers.
 *
 * @package StickyElementor
 */

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;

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
		// add_action( 'elementor/frontend/widget/before_render', array( $this, 'sticky_render' ), 10, 1 );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'sticky_render' ), 10, 1 );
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
		$element->add_responsive_control(
			'hide_on_scroll_down',
			array(
				'label'              => __( 'Hide on Scroll Down', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'label_on'           => __( 'Yes', 'sticky-elementor' ),
				'label_off'          => __( 'No', 'sticky-elementor' ),
				'return_value'       => 'yes',
				'default'            => '',
				'frontend_available' => true,
				'condition'          => array(
					'sticel_sticky_enabled' => 'yes',
				),
			)
		);
		$element->add_responsive_control(
			'sticel_sticky_delay',
			array(
				'label'              => __( 'Sticky Delay (px)', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::NUMBER,
				'min'                => 0,
				'max'                => 1000,
				'step'               => 1,
				'default'            => 0,
				'frontend_available' => true,
				'description'        => __( 'Sticky will activate after this scroll value (in px)', 'sticky-elementor' ),
				'condition'          => array(
					'sticel_sticky_enabled' => 'yes',
				),
			)
		);
		$element->add_responsive_control(
			'sticel_logo_shrink_enabled',
			array(
				'label'        => __( 'Shrink Logo on Sticky', 'sticky-elementor' ),
				'type'         => \Elementor\Controls_Manager::SWITCHER,
				'label_on'     => __( 'Yes', 'sticky-elementor' ),
				'label_off'    => __( 'No', 'sticky-elementor' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'separator'    => 'before',
				'condition'    => array(
					'sticel_sticky_enabled' => 'yes',
				),
			)
		);
		$element->add_responsive_control(
			'sticel_logo_shrink_height',
			array(
				'label'              => __( 'Shrinked Logo Height (px)', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SLIDER,
				'size_units'         => array( 'px' ),
				'range'              => array(
					'px' => array(
						'min'  => 10,
						'max'  => 500,
						'step' => 1,
					),
				),
				'default'            => array(
					'unit' => 'px',
					'size' => 40,
				),
				'selectors'          => array(),
				'frontend_available' => true,
				'condition'          => array(
					'sticel_sticky_enabled'      => 'yes',
					'sticel_logo_shrink_enabled' => 'yes',
				),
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
		$element->add_control(
			'sticel_ebtn_color',
			array(
				'label'              => __( 'Elementor Button Color', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::POPOVER_TOGGLE,
				'label_off'          => __( 'None', 'sticky-elementor' ),
				'label_on'           => __( 'Custom', 'sticky-elementor' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
				'separator'          => 'before',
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
					'{{WRAPPER}}.widgets-yes-is-sticky .elementor-button' => 'background-color: {{VALUE}};',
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
					'{{WRAPPER}}.widgets-yes-is-sticky .elementor-button' => 'color: {{VALUE}};',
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
					'{{WRAPPER}}.widgets-yes-is-sticky .elementor-button' => 'border-color: {{VALUE}};',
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
					'{{WRAPPER}}.widgets-yes-is-sticky .elementor-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'condition'          => array( 'sticel_ebtn_color' => 'yes' ),
				'frontend_available' => true,
			)
		);
		$element->end_popover();
		$element->add_control(
			'sticky_back_to_top',
			array(
				'label'   => __( 'Enable Back to Top', 'sticky-elementor' ),
				'type'    => \Elementor\Controls_Manager::SWITCHER,
				'default' => 'no',
			)
		);
		$element->add_control(
			'sticky_notice',
			array(
				'type'        => \Elementor\Controls_Manager::NOTICE,
				'notice_type' => 'info',
				'dismissible' => true,
				'content'     => esc_html__( 'Note: This button appears only on the frontend.', 'sticky-elementor' ),
				'condition'   => array(
					'sticky_back_to_top' => 'yes',
				),
			)
		);
		$element->add_control(
			'sticky_back_to_top_icon',
			array(
				'label'     => __( 'Icon', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::ICONS,
				'default'   => array(
					'value'   => 'fas fa-arrow-up',
					'library' => 'fa-solid',
				),
				'condition' => array( 'sticky_back_to_top' => 'yes' ),
			)
		);
		$element->add_control(
			'sticel_icon_padding',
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
				'condition'          => array( 'sticky_back_to_top' => 'yes' ),
				'selectors'          => array(
					'.sticky-back-to-top' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'frontend_available' => true,
			)
		);
		$element->add_control(
			'sticky_back_to_top_icon_width',
			array(
				'label'      => __( 'Width', 'sticky-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 200,
					),
					'em' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'default'    => array(
					'size' => 20,
					'unit' => 'px',
				),
				'condition'  => array( 'sticky_back_to_top' => 'yes' ),
				'selectors'  => array(
					'.sticky-back-to-top svg' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$element->add_control(
			'sticky_back_to_top_icon_height',
			array(
				'label'      => __( 'Height', 'sticky-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 200,
					),
					'em' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'default'    => array(
					'size' => 20,
					'unit' => 'px',
				),
				'condition'  => array( 'sticky_back_to_top' => 'yes' ),
				'selectors'  => array(
					'.sticky-back-to-top svg' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$element->add_control(
			'sticky_back_to_top_color',
			array(
				'label'     => __( 'Icon Color', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sticky-back-to-top i' => 'color: {{VALUE}};',
				),
				'condition' => array( 'sticky_back_to_top' => 'yes' ),
			)
		);
		$element->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'           => 'sticky_btn_background',
				'types'          => array( 'classic', 'gradient' ),
				'selector'       => '.sticky-back-to-top',
				'fields_options' => array(
					'background' => array(
						'default' => 'classic',
					),
					'color'      => array(
						'default' => '#6c40daad',
					),
				),
				'condition'      => array( 'sticky_back_to_top' => 'yes' ),
			)
		);
		$element->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'           => 'sticky_btn_border',
				'label'          => esc_html__( 'Border', 'sticky-elementor' ),
				'selector'       => '.sticky-back-to-top',
				'fields_options' => array(
					'color' => array(
						'default' => '#6c40dad6',
					),
				),
				'condition'      => array( 'sticky_back_to_top' => 'yes' ),
			)
		);
		$element->add_control(
			'sticel_icon_border_radius',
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
				'condition'          => array( 'sticky_back_to_top' => 'yes' ),
				'selectors'          => array(
					'.sticky-back-to-top' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'frontend_available' => true,
			)
		);
		$element->add_control(
			'sticky_back_to_top_hover_text',
			array(
				'label'     => __( 'Hover Text', 'sticky-elementor' ),
				'type'      => \Elementor\Controls_Manager::TEXT,
				'default'   => __( 'Back to Top', 'sticky-elementor' ),
				'condition' => array( 'sticky_back_to_top' => 'yes' ),
			)
		);
		$element->add_control(
			'sticel_instagram_support_notice',
			array(
				'type' => \Elementor\Controls_Manager::RAW_HTML,
				'raw'  => '<div class="sticel-support-notice">
						<strong>Need Help or Facing Issues?</strong><br>
						We’re here for you! If something’s not working as expected or you need quick support,<br>
						send us a message on <a href="https://instagram.com/sticky_elementor" target="_blank">@sticky_support</a>.<br>
						We usually reply within a few minutes! 💬
					</div>',
			)
		);
		$element->end_controls_section();
	}


	/**
	 * Render Html.
	 *
	 * @version 1.1
	 */
	public function sticky_render( $widget ) {
		$settings = $widget->get_settings_for_display();

		if ( isset( $settings['sticky_back_to_top'] ) && $settings['sticky_back_to_top'] === 'yes' ) {

			if ( ! empty( $settings['sticky_back_to_top_icon']['value'] ) ) {
				ob_start();
				\Elementor\Icons_Manager::render_icon( $settings['sticky_back_to_top_icon'], array( 'aria-hidden' => 'true' ) );
				$icons = ob_get_clean(); // cleaner version
			}

			echo '<div id="sticky-back-to-top" class="sticky-back-to-top"';
			if ( ! empty( $settings['sticky_back_to_top_hover_text'] ) ) {
				echo ' title="' . esc_attr( $settings['sticky_back_to_top_hover_text'] ) . '"';
			}
			echo '>'; // Close opening div

			echo '<span class="sticky-back-inner">' . $icons . '</span>';
			echo '</div>';
		}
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

add_action(
	'elementor/editor/after_enqueue_styles',
	function () {
		wp_enqueue_style(
			'sticel-elementor-admin',
			STICEL_ASSETS_URL . 'css/sticel-elementor-admin.css',
			array(),
			'1.0'
		);
	}
);
