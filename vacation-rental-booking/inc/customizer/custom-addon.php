<?php
/**
* Custom Addons.
*
* @package Vacation Rental Booking
*/

$wp_customize->add_section( 'vacation_rental_booking_theme_pagination_options',
    array(
    'title'      => esc_html__( 'Customizer Custom Settings', 'vacation-rental-booking' ),
    'priority'   => 10,
    'capability' => 'edit_theme_options',
    'panel'      => 'vacation_rental_booking_theme_addons_panel',
    )
);

$wp_customize->add_setting('vacation_rental_booking_theme_loader',
    array(
        'default' => $vacation_rental_booking_default['vacation_rental_booking_theme_loader'],
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_checkbox',
    )
);
$wp_customize->add_control('vacation_rental_booking_theme_loader',
    array(
        'label' => esc_html__('Enable Preloader', 'vacation-rental-booking'),
        'section' => 'vacation_rental_booking_theme_pagination_options',
        'type' => 'checkbox',
    )
);

// Add Pagination Enable/Disable option to Customizer
$wp_customize->add_setting( 'vacation_rental_booking_enable_pagination', 
    array(
        'default'           => true, // Default is enabled
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_enable_pagination', // Sanitize the input
    )
);

// Add the control to the Customizer
$wp_customize->add_control( 'vacation_rental_booking_enable_pagination', 
    array(
        'label'    => esc_html__( 'Enable Pagination', 'vacation-rental-booking' ),
        'section'  => 'vacation_rental_booking_theme_pagination_options', // Add to the correct section
        'type'     => 'checkbox',
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_theme_pagination_type', 
    array(
        'default'           => 'numeric', // Set "numeric" as the default
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_pagination_type', // Use our sanitize function
    )
);

$wp_customize->add_control( 'vacation_rental_booking_theme_pagination_type',
    array(
        'label'       => esc_html__( 'Pagination Style', 'vacation-rental-booking' ),
        'section'     => 'vacation_rental_booking_theme_pagination_options',
        'type'        => 'select',
        'choices'     => array(
            'numeric'      => esc_html__( 'Numeric (Page Numbers)', 'vacation-rental-booking' ),
            'newer_older'  => esc_html__( 'Newer/Older (Previous/Next)', 'vacation-rental-booking' ), // Renamed to "Newer/Older"
        ),
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_theme_pagination_options_alignment',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_theme_pagination_options_alignment'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_pagination_meta',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_theme_pagination_options_alignment',
    array(
    'label'       => esc_html__( 'Pagination Alignment', 'vacation-rental-booking' ),
    'section'     => 'vacation_rental_booking_theme_pagination_options',
    'type'        => 'select',
    'choices'     => array(
        'Center'    => esc_html__( 'Center', 'vacation-rental-booking' ),
        'Right' => esc_html__( 'Right', 'vacation-rental-booking' ),
        'Left'  => esc_html__( 'Left', 'vacation-rental-booking' ),
        ),
    )
);

$wp_customize->add_setting('vacation_rental_booking_theme_breadcrumb_enable',
array(
    'default' => $vacation_rental_booking_default['vacation_rental_booking_theme_breadcrumb_enable'],
    'capability' => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_checkbox',
)
);
$wp_customize->add_control('vacation_rental_booking_theme_breadcrumb_enable',
    array(
        'label' => esc_html__('Enable Breadcrumb', 'vacation-rental-booking'),
        'section' => 'vacation_rental_booking_theme_pagination_options',
        'type' => 'checkbox',
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_theme_breadcrumb_options_alignment',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_theme_breadcrumb_options_alignment'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_pagination_meta',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_theme_breadcrumb_options_alignment',
    array(
    'label'       => esc_html__( 'Breadcrumb Alignment', 'vacation-rental-booking' ),
    'section'     => 'vacation_rental_booking_theme_pagination_options',
    'type'        => 'select',
    'choices'     => array(
        'Center'    => esc_html__( 'Center', 'vacation-rental-booking' ),
        'Right' => esc_html__( 'Right', 'vacation-rental-booking' ),
        'Left'  => esc_html__( 'Left', 'vacation-rental-booking' ),
        ),
    )
);

$wp_customize->add_setting('vacation_rental_booking_breadcrumb_font_size',
    array(
        'default'           => $vacation_rental_booking_default['vacation_rental_booking_breadcrumb_font_size'],
        'capability'        => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_number_range',
    )
);
$wp_customize->add_control('vacation_rental_booking_breadcrumb_font_size',
    array(
        'label'       => esc_html__('Breadcrumb Font Size', 'vacation-rental-booking'),
        'section'     => 'vacation_rental_booking_theme_pagination_options',
        'type'        => 'number',
        'input_attrs' => array(
           'min'   => 1,
           'max'   => 45,
           'step'   => 1,
        ),
    )
);