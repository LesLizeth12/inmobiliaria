<?php
/**
* Footer Settings.
*
* @package Vacation Rental Booking
*/

$vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

$wp_customize->add_section( 'vacation_rental_booking_footer_widget_area',
	array(
	'title'      => esc_html__( 'Footer Settings', 'vacation-rental-booking' ),
	'priority'   => 200,
	'capability' => 'edit_theme_options',
	'panel'      => 'vacation_rental_booking_theme_option_panel',
	)
);

$wp_customize->add_setting('vacation_rental_booking_display_footer',
    array(
        'default' => $vacation_rental_booking_default['vacation_rental_booking_display_footer'],
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_checkbox',
    )
);
$wp_customize->add_control('vacation_rental_booking_display_footer',
    array(
        'label' => esc_html__('Enable Footer', 'vacation-rental-booking'),
        'section' => 'vacation_rental_booking_footer_widget_area',
        'type' => 'checkbox',
    )
);


$wp_customize->add_setting( 'vacation_rental_booking_footer_column_layout',
	array(
	'default'           => $vacation_rental_booking_default['vacation_rental_booking_footer_column_layout'],
	'capability'        => 'edit_theme_options',
	'sanitize_callback' => 'vacation_rental_booking_sanitize_select',
	)
);
$wp_customize->add_control( 'vacation_rental_booking_footer_column_layout',
	array(
	'label'       => esc_html__( 'Footer Column Layout', 'vacation-rental-booking' ),
	'section'     => 'vacation_rental_booking_footer_widget_area',
	'type'        => 'select',
	'choices'               => array(
		'1' => esc_html__( 'One Column', 'vacation-rental-booking' ),
		'2' => esc_html__( 'Two Column', 'vacation-rental-booking' ),
		'3' => esc_html__( 'Three Column', 'vacation-rental-booking' ),
	    ),
	)
);

$wp_customize->add_setting( 'vacation_rental_booking_footer_widget_title_alignment',
        array(
        'default'           => $vacation_rental_booking_default['vacation_rental_booking_footer_widget_title_alignment'],
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_footer_widget_title_alignment',
        )
);
$wp_customize->add_control( 'vacation_rental_booking_footer_widget_title_alignment',
    array(
    'label'       => esc_html__( 'Footer Widget Title Alignment', 'vacation-rental-booking' ),
    'section'     => 'vacation_rental_booking_footer_widget_area',
    'type'        => 'select',
    'choices'     => array(
        'left' => esc_html__( 'Left', 'vacation-rental-booking' ),
        'center'  => esc_html__( 'Center', 'vacation-rental-booking' ),
        'right'    => esc_html__( 'Right', 'vacation-rental-booking' ),
        ),
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_footer_copyright_text',
	array(
	'default'           => $vacation_rental_booking_default['vacation_rental_booking_footer_copyright_text'],
	'capability'        => 'edit_theme_options',
	'sanitize_callback' => 'sanitize_text_field',
	)
);
$wp_customize->add_control( 'vacation_rental_booking_footer_copyright_text',
	array(
	'label'    => esc_html__( 'Footer Copyright Text', 'vacation-rental-booking' ),
	'section'  => 'vacation_rental_booking_footer_widget_area',
	'type'     => 'text',
	)
);

$wp_customize->add_setting('vacation_rental_booking_copyright_font_size',
    array(
        'default'           => $vacation_rental_booking_default['vacation_rental_booking_copyright_font_size'],
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_number_range',
    )
);
$wp_customize->add_control('vacation_rental_booking_copyright_font_size',
    array(
        'label'       => esc_html__('Copyright Font Size', 'vacation-rental-booking'),
        'section'     => 'vacation_rental_booking_footer_widget_area',
        'type'        => 'number',
        'input_attrs' => array(
           'min'   => 5,
           'max'   => 30,
           'step'   => 1,
    	),
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_copyright_alignment', array(
    'default'           => 'Default',
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_copyright_alignment_meta',
) );

$wp_customize->add_control( 'vacation_rental_booking_copyright_alignment', array(
    'label'    => esc_html__( 'Copyright Section Alignment', 'vacation-rental-booking' ),
    'section'  => 'vacation_rental_booking_footer_widget_area',
    'type'     => 'select',
    'choices'  => array(
        'Default' => esc_html__( 'Default View', 'vacation-rental-booking' ),
        'Reverse' => esc_html__( 'Reverse View', 'vacation-rental-booking' ),
        'Center'  => esc_html__( 'Centered Content', 'vacation-rental-booking' ),
    ),
) );

$wp_customize->add_setting( 'vacation_rental_booking_footer_widget_background_color', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_hex_color'
));
$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vacation_rental_booking_footer_widget_background_color', array(
    'label'     => __('Footer Widget Background Color', 'vacation-rental-booking'),
    'description' => __('It will change the complete footer widget background color.', 'vacation-rental-booking'),
    'section' => 'vacation_rental_booking_footer_widget_area',
    'settings' => 'vacation_rental_booking_footer_widget_background_color',
)));

$wp_customize->add_setting('vacation_rental_booking_footer_widget_background_image',array(
    'default'   => '',
    'sanitize_callback' => 'esc_url_raw',
));
$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'vacation_rental_booking_footer_widget_background_image',array(
    'label' => __('Footer Widget Background Image','vacation-rental-booking'),
    'section' => 'vacation_rental_booking_footer_widget_area'
)));

$wp_customize->add_setting('vacation_rental_booking_enable_to_the_top',
    array(
        'default' => $vacation_rental_booking_default['vacation_rental_booking_enable_to_the_top'],
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_checkbox',
    )
);
$wp_customize->add_control('vacation_rental_booking_enable_to_the_top',
    array(
        'label' => esc_html__('Enable To The Top', 'vacation-rental-booking'),
        'section' => 'vacation_rental_booking_footer_widget_area',
        'type' => 'checkbox',
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_to_the_top_text',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_to_the_top_text'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'sanitize_text_field',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_to_the_top_text',
    array(
    'label'    => esc_html__( 'Edit Text Here', 'vacation-rental-booking' ),
    'section'  => 'vacation_rental_booking_footer_widget_area',
    'type'     => 'text',
    )
);