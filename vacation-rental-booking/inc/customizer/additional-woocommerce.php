<?php
/**
* Additional Woocommerce Settings.
*
* @package Vacation Rental Booking
*/

$vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

// Additional Woocommerce Section.
$wp_customize->add_section( 'vacation_rental_booking_additional_woocommerce_options',
	array(
	'title'      => esc_html__( 'Additional Woocommerce Options', 'vacation-rental-booking' ),
	'priority'   => 210,
	'capability' => 'edit_theme_options',
	'panel'      => 'vacation_rental_booking_theme_option_panel',
	)
);

	$wp_customize->add_setting('vacation_rental_booking_per_columns',
		array(
		'default'           => $vacation_rental_booking_default['vacation_rental_booking_per_columns'],
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'vacation_rental_booking_sanitize_number_range',
		)
	);
	$wp_customize->add_control('vacation_rental_booking_per_columns',
		array(
		'label'       => esc_html__('Products Per Column', 'vacation-rental-booking'),
		'section'     => 'vacation_rental_booking_additional_woocommerce_options',
		'type'        => 'number',
		'input_attrs' => array(
		'min'   => 1,
		'max'   => 6,
		'step'   => 1,
		),
		)
	);

	$wp_customize->add_setting('vacation_rental_booking_product_per_page',
		array(
		'default'           => $vacation_rental_booking_default['vacation_rental_booking_product_per_page'],
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'vacation_rental_booking_sanitize_number_range',
		)
	);
	$wp_customize->add_control('vacation_rental_booking_product_per_page',
		array(
		'label'       => esc_html__('Products Per Page', 'vacation-rental-booking'),
		'section'     => 'vacation_rental_booking_additional_woocommerce_options',
		'type'        => 'number',
		'input_attrs' => array(
		'min'   => 1,
		'max'   => 100,
		'step'   => 1,
		),
		)
	);

	$wp_customize->add_setting('vacation_rental_booking_show_hide_related_product',
    array(
        'default' => $vacation_rental_booking_default['vacation_rental_booking_show_hide_related_product'],
        'capability' => 'edit_theme_options',
        'sanitize_callback' => 'vacation_rental_booking_sanitize_checkbox',
    )
	);
	$wp_customize->add_control('vacation_rental_booking_show_hide_related_product',
	    array(
	        'label' => esc_html__('Enable Related Products', 'vacation-rental-booking'),
	        'section' => 'vacation_rental_booking_additional_woocommerce_options',
	        'type' => 'checkbox',
	    )
	);

	$wp_customize->add_setting('vacation_rental_booking_custom_related_products_number',
		array(
		'default'           => $vacation_rental_booking_default['vacation_rental_booking_custom_related_products_number'],
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'vacation_rental_booking_sanitize_number_range',
		)
	);
	$wp_customize->add_control('vacation_rental_booking_custom_related_products_number',
		array(
		'label'       => esc_html__('Related Products Per Page', 'vacation-rental-booking'),
		'section'     => 'vacation_rental_booking_additional_woocommerce_options',
		'type'        => 'number',
		'input_attrs' => array(
		'min'   => 1,
		'max'   => 10,
		'step'   => 1,
		),
		)
	);

	$wp_customize->add_setting('vacation_rental_booking_custom_related_products_number_per_row',
		array(
		'default'           => $vacation_rental_booking_default['vacation_rental_booking_custom_related_products_number_per_row'],
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'vacation_rental_booking_sanitize_number_range',
		)
	);
	$wp_customize->add_control('vacation_rental_booking_custom_related_products_number_per_row',
		array(
		'label'       => esc_html__('Related Products Per Row', 'vacation-rental-booking'),
		'section'     => 'vacation_rental_booking_additional_woocommerce_options',
		'type'        => 'number',
		'input_attrs' => array(
		'min'   => 1,
		'max'   => 5,
		'step'   => 1,
		),
		)
	);