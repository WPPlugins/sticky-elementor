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
 *
 * @since 1.0.1
 */
class SticEl_Widget_Loader {

	/**
	 * Singleton instance.
	 *
	 * @since 1.0.1
	 *
	 * @var SticEl_Widget_Loader|null
	 */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @since 1.0.1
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
	 *
	 * @since 1.0.1
	 * @version 1.1.2
	 */
	public function __construct() {
		add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'add_sticky_controls' ), 10, 2 );
		add_action( 'elementor/element/section/section_layout/after_section_end', array( $this, 'add_sticky_controls' ), 10, 2 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'elementor/frontend/container/before_render', array( $this, 'sticky_render' ), 10, 1 );
		add_action( 'elementor/frontend/section/before_render', array( $this, 'sticky_render' ), 10, 1 );
		add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'elementor_admin_assets' ), 10, 1 );
	}

	/**
	 * Add custom sticky controls to Elementor containers.
	 *
	 * @since 1.0.1
	 * @version 1.1.2
	 * @param \Elementor\Element_Base $element The element instance.
	 * @param array                   $args is required by the hook signature but not used currently.
	 */
	public function add_sticky_controls( $element, $args ) {

		$element->start_controls_section(
			'section_sticky_general',
			array(
				'label' => __( 'Sticky General Settings', 'sticky-elementor' ),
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
            'sticel_sticky_devices',
            array(
                'label'              => __( 'Sticky On Devices', 'sticky-elementor' ),
                'type'               => Controls_Manager::SELECT2,
                'multiple'           => true,
                'label_block'        => true,
                'default'            => array( 'desktop', 'tablet', 'mobile' ),
                'options'            => array(
                    'desktop' => __( 'Desktop', 'sticky-elementor' ),
                    'tablet'  => __( 'Tablet', 'sticky-elementor' ),
                    'mobile'  => __( 'Mobile', 'sticky-elementor' ),
                ),
                'condition'          => array(
                    'sticel_sticky_enabled' => 'yes',
                ),
                'frontend_available' => true,
            )
        );
		$element->add_responsive_control(
			'hide_on_scroll_down',
			array(
				'label'              => __( 'Hide on Scroll Down', 'sticky-elementor' ),
				'type'               => Controls_Manager::SWITCHER,
				'label_on'           => __( 'Yes', 'sticky-elementor' ),
				'label_off'          => __( 'No', 'sticky-elementor' ),
				'return_value'       => 'yes',
				'default'            => '',
				'description'        => '<span class="sticel-help-text">' . __( '<b>Smart Hide:</b> This will hide the header when scrolling down and reveal it instantly when scrolling back up. Perfect for saving screen space!', 'sticky-elementor' ) . '</span>',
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
				'separator' => 'after',
				'description'        => '<span class="sticel-help-text">' . __( '<b>Sticky Delay:</b> Element will become sticky only after you scroll past this value.', 'sticky-elementor' ) . '</span>',
				'condition'          => array(
					'sticel_sticky_enabled' => 'yes',
					'hide_on_scroll_down!'  => 'yes',
				),
			)
		);
		$element->add_responsive_control(
			'sticel_sticky_zindex',
			array(
				'label'              => __( 'Z-Index', 'sticky-elementor' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 0,
				'max'                => 9999,
				'step'               => 1,
				'default'            => 999,
				'condition'          => array(
					'sticel_sticky_enabled' => 'yes',
				),
				'frontend_available' => true,
				'selectors'          => array(
					'{{WRAPPER}}.widgets-yes-is-sticky' => 'z-index: {{VALUE}};!important',
				),
			)
		);
		$element->add_responsive_control(
			'sticel_sticky_top',
			array(
				'label'              => __( 'Top Offset', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SLIDER,
				'size_units'         => array( 'px', '%', 'em', 'rem', 'vh' ),
				'default'            => array(
					'size' => '0',
					'unit' => 'px',
				),
				'device_args' => array(
					'tablet' => array(
						'default' => array(
							'size' => '0',
							'unit' => 'px',
						),
					),
					'mobile' => array(
						'default' => array(
							'size' => '0',
							'unit' => 'px',
						),
					),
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
			'sticel_sticky_border_reduis',
			array(
				'label'              => __( 'Border Reduis', 'sticky-elementor' ),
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
		$element->end_controls_section();

		$element->start_controls_section(
			'section_sticky_logo',
			array(
				'label' => __( 'Sticky Shrink Logo', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
		$element->add_control(
			'sticky_logo_notice',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:13px;">
								⚠️ To use <b>Shrink Logo</b> feature, please turn ON <b>Enable Sticky</b> option from <i>Sticky - General</i> section.
				</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
				'condition'       => array(
					'sticel_sticky_enabled' => '',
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
		$element->end_controls_section();
		$element->start_controls_section(
			'section_sticky_animation',
			array(
				'label' => __( 'Sticky Animation', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
		$element->add_control(
			'sticky_animetion_notice_one',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:13px;">
								⚠️ To use <b>Sticky Effects</b> feature, please turn ON <b>Enable Sticky</b> option from <i>Sticky - General</i> section.
				</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
				'condition'       => array(
					'sticel_sticky_enabled' => '',
				),
			)
		);
		$element->add_control(
			'sticel_sticky_animation',
			array(
				'label'              => __( 'Sticky Animation', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SELECT,
				'default'            => 'none',
				'options'            => array(
					'none'          => __( 'None', 'sticky-elementor' ),
					'fade-in'       => __( 'Fade In', 'sticky-elementor' ),
					'slide-up'      => __( 'Slide Up', 'sticky-elementor' ),
					'slide-down'    => __( 'Slide Down', 'sticky-elementor' ),
					'zoom-in'       => __( 'Zoom In', 'sticky-elementor' ),
					'flip-in'       => __( 'Flip In', 'sticky-elementor' ),
					'rotate-in'     => __( 'Rotate In', 'sticky-elementor' ),
					'bounce-in'     => __( 'Bounce In', 'sticky-elementor' ),
					'slide-left'    => __( 'Slide Left', 'sticky-elementor' ),
					'slide-right'   => __( 'Slide Right', 'sticky-elementor' ),
					'fade-in-up'    => __( 'Fade In Up', 'sticky-elementor' ),
					'fade-in-down'  => __( 'Fade In Down', 'sticky-elementor' ),
					'fade-in-left'  => __( 'Fade In Left', 'sticky-elementor' ),
					'fade-in-right' => __( 'Fade In Right', 'sticky-elementor' ),
					'zoom-out'      => __( 'Zoom Out', 'sticky-elementor' ),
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
				'default'            => 'no',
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
					'condition'          => array(
						'sticel_transform_rotate' => 'yes',
					),
					'frontend_available' => true,
				)
			);

		$element->end_popover();
		$element->add_responsive_control(
			'sticel_transition_speed',
			array(
				'label'      => __( 'Transition Speed', 'sticky-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'ms' ),
				'range'      => array(
					'ms' => array(
						'min'  => 100,
						'max'  => 5000,
						'step' => 100,
					),
				),
				'default'    => array(
					'unit' => 'ms',
					'size' => 300,
				),
				'selectors'  => array(
					'{{WRAPPER}}.yes-is-sticky, {{WRAPPER}}.adv-sticky-elementor' => 'transition: all {{SIZE}}{{UNIT}} ease-in-out;',
				),
			)
		);
		$element->end_controls_section();
		$element->start_controls_section(
			'section_sticky_effects',
			array(
				'label' => __( 'Sticky Effects', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
		$element->add_control(
			'sticky_logo_notice_one',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => '<div style="font-size:13px;">
								⚠️ To use <b>Sticky Effects</b> feature, please turn ON <b>Enable Sticky</b> option from <i>Sticky - General</i> section.
				</div>',
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
				'condition'       => array(
					'sticel_sticky_enabled' => '',
				),
			)
		);
		$element->add_responsive_control(
			'sticel_sticky_background',
			array(
				'label'              => __( 'Background Color', 'sticky-elementor' ),
				'type'               => Controls_Manager::COLOR,
				'condition'          => array( 'sticel_sticky_enabled' => 'yes' ),
				'frontend_available' => true,
			)
		);
		$element->add_responsive_control(
			'sticky_opacity',
			array(
				'label'      => __( 'Transparency', 'sticky-elementor' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( '' ),
				'range'      => array(
					'' => array(
						'min'  => 0.1,
						'max'  => 1,
						'step' => 0.1,
					),
				),
				'default'    => array(
					'size' => '',
				),
				'selectors'  => array(
					'{{WRAPPER}}.yes-is-sticky' => 'opacity: {{SIZE}};',
				),
			)
		);
		$element->add_responsive_control(
			'sticky_blur',
			array(
				'label'       => __( 'Blur (px)', 'sticky-elementor' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'px' ),
				'range'       => array(
					'px' => array(
						'min'  => 0,
						'max'  => 50,
						'step' => 1,
					),
				),
				'default'     => array(
					'size' => '',
					'unit' => 'px',
				),
				'description'        => '<span class="sticel-help-text">' . __( '<b>Note:</b> Blur effect works only when the sticky background color has some transparency (e.g., rgba or hex).', 'sticky-elementor' ) . '</span>',
				'selectors'   => array(
					'{{WRAPPER}}.yes-is-sticky' => 'backdrop-filter: blur({{SIZE}}{{UNIT}}); -webkit-backdrop-filter: blur({{SIZE}}{{UNIT}});',
				),
			)
		);
		$element->add_control(
			'sticky_hue_rotate',
			array(
				'label'       => __( 'Hue Rotate', 'sticky-elementor' ),
				'type'        => \Elementor\Controls_Manager::SLIDER,
				'size_units'  => array( 'deg' ),
				'range'       => array(
					'deg' => array(
						'min'  => 0,
						'max'  => 360,
						'step' => 1,
					),
				),
				'description'        => '<span class="sticel-help-text">' . __( 'Use blur effect to give your design an amazing glassy look.', 'sticky-elementor' ) . '</span>',
				'selectors'   => array(
					'{{WRAPPER}}.yes-is-sticky' => 'filter: hue-rotate({{SIZE}}deg);',
				),
			)
		);
		$element->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'        => 'sticky_shadow',
				'label'       => __( 'Sticky Shadow / Glow', 'sticky-elementor' ),
				'selector'    => '{{WRAPPER}}.yes-is-sticky',
				'condition'   => array(
					'sticel_sticky_enabled' => 'yes',
				),
				'description' => __( 'Add shadow or glow effects that appear once the element becomes sticky.', 'sticky-elementor' ),
			)
		);
		$element->end_controls_section();

		$element->start_controls_section(
			'section_sticky_backto_top_button',
			array(
				'label' => __( 'Sticky Back to To', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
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
		$element->end_controls_section();
		$element->start_controls_section(
			'section_sticky_change_logo',
			array(
				'label' => __( 'After Sticky Change Logo', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
		$element->add_control(
			'sticky_change_logo_notice',
			array(
				'type'            => \Elementor\Controls_Manager::RAW_HTML,
				'raw'             => __(
					'<strong>Note:</strong> Sticky Logo Change works only with the <em>Image widget</em> (Elementor Free). 
					For Site Logo or other widgets, this option will coming soon.',
					'sticky-elementor'
				),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);
		$element->add_control(
			'sticky_logo_enable',
			array(
				'label'              => __( 'Logo Change', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'default'            => 'no',
				'frontend_available' => true,
			)
		);
		$element->add_control(
			'sticky_logo_image',
			array(
				'label'              => __( 'Sticky Logo', 'sticky-elementor' ),
				'type'               => \Elementor\Controls_Manager::MEDIA,
				'dynamic'            => array(
					'active' => true,
				),
				'condition'          => array(
					'sticky_logo_enable' => 'yes',
				),
				'frontend_available' => true,
			)
		);
		$element->add_control(
			'sticky_swap_image_width',
			array(
				'label'      => __( 'Width', 'sticky-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 500,
					),
					'em' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'condition'  => array( 'sticky_logo_enable' => 'yes' ),
				'selectors'  => array(
					'{{WRAPPER}} .sticky-change-logo-new' => 'width: {{SIZE}}{{UNIT}};',
				),

			)
		);
		$element->add_control(
			'sticky_swap_image_height',
			array(
				'label'      => __( 'Height', 'sticky-elementor' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 10,
						'max' => 500,
					),
					'em' => array(
						'min' => 1,
						'max' => 10,
					),
				),
				'default'    => array(
					'size' => '',
					'unit' => 'px',
				),
				'condition'  => array( 'sticky_logo_enable' => 'yes' ),
				'selectors'  => array(
					'{{WRAPPER}} .sticky-change-logo-new' => 'height: {{SIZE}}{{UNIT}};',
				),

			)
		);
		$element->add_control(
			'sticel_swap_image_border_radius',
			array(
				'label'              => __( 'Border Radius', 'sticky-elementor' ),
				'type'               => Controls_Manager::DIMENSIONS,
				'size_units'         => array( 'px', '%', 'em', 'rem' ),
				'default'            => array(
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
					'unit'   => 'px',
				),
				'condition'          => array( 'sticky_logo_enable' => 'yes' ),
				'selectors'          => array(
					'{{WRAPPER}} .sticky-change-logo-new' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
				'frontend_available' => true,
			)
		);
		$element->end_controls_section();
		$element->start_controls_section(
			'global_help',
			array(
				'label' => __( 'Help & Support 24/7', 'sticky-elementor' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			)
		);
		$element->add_control(
			'global_help_box',
			array(
				'label'           => __( 'Need Help?', 'sticky-elementor' ),
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => __(
					'<div style="
						padding:15px;
						border:1px solid #ccd0d4;
						background:#f7f7f7;
						border-radius:6px;
						line-height:1.5;
					">
						<h3 style="margin-top:0;">Need Help Creating Your Site?</h3>
						<p>
							If you need any help related to:<br>
							• Custom Code<br>
							• Plugin Bugs / Issues<br>
							• Site Setup Assistance<br><br>
							You can raise a support ticket using the link below.
						</p>
						<a href="https://wordpress.org/support/plugin/sticky-elementor/" target="_blank" style="
							display:inline-block;
							padding:8px 14px;
							background:#2271b1;
							color:#fff;
							text-decoration:none;
							border-radius:4px;
							font-weight:600;
						">
							Open Support Page
						</a>
					</div>',
					'sticky-elementor'
				),
				'content_classes' => 'elementor-descriptor',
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
				$icons = ob_get_clean();
			}

			echo '<div id="sticky-back-to-top" class="sticky-back-to-top"';
			if ( ! empty( $settings['sticky_back_to_top_hover_text'] ) ) {
				echo ' title="' . esc_attr( $settings['sticky_back_to_top_hover_text'] ) . '"';
			}
			echo '>';

			echo '<span class="sticky-back-inner">' . $icons . '</span>';
			echo '</div>';
		}
	}

	/**
	 * Enqueue frontend JavaScript and css.
	 *
	 * @since 1.0.9
	 * @version 1.1.2
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_script( 'sticel-sticky-elementor', STICEL_ASSETS_URL . 'js/sticky-elementor.js', array( 'jquery' ), STICEL_HEADER_VERSION, true );
		wp_enqueue_style( 'sticel-sticky-elementor', STICEL_ASSETS_URL . 'css/sticky-elementor.css', array(), STICEL_HEADER_VERSION, 'all' );
	}

	/**
	 * Enqueue frontend JavaScript and css.
	 *
	 * @since 1.0.9
	 * @version 1.1.2
	 */
	public function elementor_admin_assets() {
		wp_enqueue_style( 'sticel-elementor-admin', STICEL_ASSETS_URL . 'css/sticel-elementor-admin.css', array(), STICEL_HEADER_VERSION );  }
}

SticEl_Widget_Loader::get_instance();
