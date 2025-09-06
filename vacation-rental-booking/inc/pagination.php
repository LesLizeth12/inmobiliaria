<?php
/**
 *
 * Pagination Functions
 *
 * @package Vacation Rental Booking
 */

/**
 * Pagination for archive.
 */
function vacation_rental_booking_render_posts_pagination() {
    // Get the setting to check if pagination is enabled
    $vacation_rental_booking_is_pagination_enabled = get_theme_mod( 'vacation_rental_booking_enable_pagination', true );

    // Check if pagination is enabled
    if ( $vacation_rental_booking_is_pagination_enabled ) {
        // Get the selected pagination type from the Customizer
        $vacation_rental_booking_pagination_type = get_theme_mod( 'vacation_rental_booking_theme_pagination_type', 'numeric' );

        // Check if the pagination type is "newer_older" (Previous/Next) or "numeric"
        if ( 'newer_older' === $vacation_rental_booking_pagination_type ) :
            // Display "Newer/Older" pagination (Previous/Next navigation)
            the_posts_navigation(
                array(
                    'prev_text' => __( '&laquo; Newer', 'vacation-rental-booking' ),  // Change the label for "previous"
                    'next_text' => __( 'Older &raquo;', 'vacation-rental-booking' ),  // Change the label for "next"
                    'screen_reader_text' => __( 'Posts navigation', 'vacation-rental-booking' ),
                )
            );
        else :
            // Display numeric pagination (Page numbers)
            the_posts_pagination(
                array(
                    'prev_text' => __( '&laquo; Previous', 'vacation-rental-booking' ),
                    'next_text' => __( 'Next &raquo;', 'vacation-rental-booking' ),
                    'type'      => 'list', // Display as <ul> <li> tags
                    'screen_reader_text' => __( 'Posts navigation', 'vacation-rental-booking' ),
                )
            );
        endif;
    }
}
add_action( 'vacation_rental_booking_posts_pagination', 'vacation_rental_booking_render_posts_pagination', 10 );