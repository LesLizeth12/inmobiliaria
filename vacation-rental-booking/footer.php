<?php
/**
 * The template for displaying the footer
 * @package Vacation Rental Booking
 * @since 1.0.0
 */

/**
 * Toogle Contents
 * @hooked vacation_rental_booking_content_offcanvas - 30
*/

do_action('vacation_rental_booking_before_footer_content_action'); ?>

</div>

<footer id="site-footer" role="contentinfo">

    <?php
    /**
     * Footer Content
     * @hooked vacation_rental_booking_footer_content_widget - 10
     * @hooked vacation_rental_booking_footer_content_info - 20
    */

    do_action('vacation_rental_booking_footer_content_action'); ?>

</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>