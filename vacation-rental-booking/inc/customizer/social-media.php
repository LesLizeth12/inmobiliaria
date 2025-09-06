<?php
/**
* Header Options.
*
* @package Vacation Rental Booking
*/

$vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

// Header Section.
$wp_customize->add_section( 'vacation_rental_booking_social_media_setting',
	array(
	'title'      => esc_html__( 'Social Media Settings', 'vacation-rental-booking' ),
	'priority'   => 10,
	'capability' => 'edit_theme_options',
	'panel'      => 'vacation_rental_booking_theme_option_panel',
	)
);

$wp_customize->add_setting( 'vacation_rental_booking_header_layout_facebook_link',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_header_layout_facebook_link'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'esc_url_raw',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_header_layout_facebook_link',
    array(
    'label'    => esc_html__( 'Facebook Link', 'vacation-rental-booking' ),
    'section'  => 'vacation_rental_booking_social_media_setting',
    'type'     => 'url',
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_header_layout_twitter_link',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_header_layout_twitter_link'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'esc_url_raw',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_header_layout_twitter_link',
    array(
    'label'    => esc_html__( 'Twitter Link', 'vacation-rental-booking' ),
    'section'  => 'vacation_rental_booking_social_media_setting',
    'type'     => 'url',
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_header_layout_instagram_link',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_header_layout_instagram_link'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'esc_url_raw',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_header_layout_instagram_link',
    array(
    'label'    => esc_html__( 'Instagram Link', 'vacation-rental-booking' ),
    'section'  => 'vacation_rental_booking_social_media_setting',
    'type'     => 'url',
    )
);

$wp_customize->add_setting( 'vacation_rental_booking_header_layout_youtube_link',
    array(
    'default'           => $vacation_rental_booking_default['vacation_rental_booking_header_layout_youtube_link'],
    'capability'        => 'edit_theme_options',
    'sanitize_callback' => 'esc_url_raw',
    )
);
$wp_customize->add_control( 'vacation_rental_booking_header_layout_youtube_link',
    array(
    'label'    => esc_html__( 'Youtube Link', 'vacation-rental-booking' ),
    'section'  => 'vacation_rental_booking_social_media_setting',
    'type'     => 'url',
    )
);