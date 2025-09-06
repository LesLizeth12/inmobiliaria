<?php
/**
* Layouts Settings.
*
* @package Vacation Rental Booking
*/

$vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

// Layout Section.
$wp_customize->add_section( 'vacation_rental_booking_layout_setting',
	array(
	'title'      => esc_html__( 'Sidebar Settings', 'vacation-rental-booking' ),
	'priority'   => 20,
	'capability' => 'edit_theme_options',
	'panel'      => 'vacation_rental_booking_theme_option_panel',
	)
);

$wp_customize->add_setting( 'vacation_rental_booking_global_sidebar_layout',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_global_sidebar_layout'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_sidebar_option',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_global_sidebar_layout',
    array(
    'label'       => esc_html__( 'Global Sidebar Layout', 'vacation-rental-booking' ),
    'section'     => 'vacation_rental_booking_layout_setting',
    'type'        => 'select',
    'choices'     => array(
        'right-sidebar' => esc_html__( 'Right Sidebar', 'vacation-rental-booking' ),
        'left-sidebar'  => esc_html__( 'Left Sidebar', 'vacation-rental-booking' ),
        'no-sidebar'    => esc_html__( 'No Sidebar', 'vacation-rental-booking' ),
        ),
    )
);

$wp_customize->add_setting('vacation_rental_booking_page_sidebar_layout', array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_global_sidebar_layout'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_sidebar_option',
));

$wp_customize->add_control('vacation_rental_booking_page_sidebar_layout', array(
    'label'       => esc_html__('Single Page Sidebar Layout', 'vacation-rental-booking'),
    'section'     => 'vacation_rental_booking_layout_setting',
    'type'        => 'select',
    'choices'     => array(
        'right-sidebar' => esc_html__('Right Sidebar', 'vacation-rental-booking'),
        'left-sidebar'  => esc_html__('Left Sidebar', 'vacation-rental-booking'),
        'no-sidebar'    => esc_html__('No Sidebar', 'vacation-rental-booking'),
    ),
));

$wp_customize->add_setting('vacation_rental_booking_post_sidebar_layout', array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_global_sidebar_layout'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'vacation_rental_booking_sanitize_sidebar_option',
));

$wp_customize->add_control('vacation_rental_booking_post_sidebar_layout', array(
    'label'       => esc_html__('Single Post Sidebar Layout', 'vacation-rental-booking'),
    'section'     => 'vacation_rental_booking_layout_setting',
    'type'        => 'select',
    'choices'     => array(
        'right-sidebar' => esc_html__('Right Sidebar', 'vacation-rental-booking'),
        'left-sidebar'  => esc_html__('Left Sidebar', 'vacation-rental-booking'),
        'no-sidebar'    => esc_html__('No Sidebar', 'vacation-rental-booking'),
    ),
));

$wp_customize->add_setting('vacation_rental_booking_sticky_sidebar',
    array(
        'default'           => true,
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_checkbox',
    )
);
$wp_customize->add_control('vacation_rental_booking_sticky_sidebar',
    array(
        'label' => esc_html__('Enable/Disable Sticky Sidebar', 'vacation-rental-booking'),
        'section' => 'vacation_rental_booking_layout_setting',
        'type' => 'checkbox',
    )
);