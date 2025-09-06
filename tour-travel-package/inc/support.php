<?php
/**
 * Theme supports.
 *
 * @package tour_travel_package
 */

// Load Footer Widget Support.
require_if_theme_supports( 'footer-widgets', get_template_directory() . '/inc/support/footer-widgets.php' );