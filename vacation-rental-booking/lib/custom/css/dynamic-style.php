<?php
/**
 * Vacation Rental Booking Dynamic Styles
 *
 * @package Vacation Rental Booking
 */

// Enqueue the main stylesheet
function vacation_rental_booking_enqueue_styles() {
    // Replace 'your-main-stylesheet-handle' with your actual stylesheet handle
    wp_enqueue_style('vacation-rental-booking-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'vacation_rental_booking_enqueue_styles');

// Function to add dynamic CSS
function vacation_rental_booking_dynamic_css() {
    // Get default theme options
    $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

    // Sanitize and get theme customizations
    $vacation_rental_booking_default_text_color = esc_attr(get_theme_mod('vacation_rental_booking_default_text_color', '')); // Default value if needed
    $vacation_rental_booking_logo_width_range = absint(get_theme_mod('vacation_rental_booking_logo_width_range', $vacation_rental_booking_default['vacation_rental_booking_logo_width_range']));
    $vacation_rental_booking_breadcrumb_font_size = absint(get_theme_mod('vacation_rental_booking_breadcrumb_font_size', $vacation_rental_booking_default['vacation_rental_booking_breadcrumb_font_size']));
    $vacation_rental_booking_menu_font_size = absint(get_theme_mod('vacation_rental_booking_menu_font_size', $vacation_rental_booking_default['vacation_rental_booking_menu_font_size']));
    $vacation_rental_booking_border_color = esc_attr(get_theme_mod('vacation_rental_booking_border_color', '')); // Default value if needed
    $vacation_rental_booking_background_color = '#' . ltrim(esc_attr(get_theme_mod('background_color', $vacation_rental_booking_default['vacation_rental_booking_background_color'])), '#');

    // Create dynamic CSS
    $vacation_rental_booking_dynamic_css = "
        body,
        .offcanvas-wraper,
        .header-searchbar-inner {
            background-color: {$vacation_rental_booking_background_color};
        }

        a:not(:hover):not(:focus):not(.btn-fancy),
        body, button, input, select, optgroup, textarea {
            color: {$vacation_rental_booking_default_text_color};
        }

        .site-topbar, .site-navigation,
        .offcanvas-main-navigation li,
        .offcanvas-main-navigation .sub-menu,
        .offcanvas-main-navigation .submenu-wrapper .submenu-toggle,
        .post-navigation,
        .widget .tab-head .twp-nav-tabs,
        .widget-area-wrapper .widget,
        .footer-widgetarea,
        .site-info,
        .right-sidebar .widget-area-wrapper,
        .left-sidebar .widget-area-wrapper,
        .widget-title,
        .widget_block .wp-block-group > .wp-block-group__inner-container > h2,
        input[type='text'],
        input[type='password'],
        input[type='email'],
        input[type='url'],
        input[type='date'],
        input[type='month'],
        input[type='time'],
        input[type='datetime'],
        input[type='datetime-local'],
        input[type='week'],
        input[type='number'],
        input[type='search'],
        input[type='tel'],
        input[type='color'],
        textarea {
            border-color: {$vacation_rental_booking_border_color};
        }

        .site-logo .custom-logo-link img{
            width: {$vacation_rental_booking_logo_width_range}px;
            object-fit: object-fit  ;
        }

        .site-navigation .primary-menu > li a {
            font-size: {$vacation_rental_booking_menu_font_size}px;
        }

        .breadcrumbs {
            font-size: {$vacation_rental_booking_breadcrumb_font_size}px;
        }
    ";

    // Add inline styles to the main stylesheet
    wp_add_inline_style('vacation-rental-booking-style', $vacation_rental_booking_dynamic_css); // Replace with your actual stylesheet handle
}

add_action('wp_enqueue_scripts', 'vacation_rental_booking_dynamic_css');