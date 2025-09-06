<?php
/**
 * Help Panel.
 *
 */
?>
<!-- Help file panel -->
<div id="help-panel" class="panel-left">
    <div class="panel-aside">
        <h4><?php esc_html_e( 'Theme Customizer', 'tour-travel-package' ); ?></h4>
        <p><?php esc_html_e( 'To begin customizing your website, start by clicking "Customize"', 'tour-travel-package' ); ?></p>
        <a class="button button-primary" href="<?php echo esc_url( admin_url('customize.php') ); ?>" title="<?php esc_attr_e( 'Visit the Demo', 'tour-travel-package' ); ?>" target="_blank">
            <?php esc_html_e( 'Customizing', 'tour-travel-package' ); ?>
        </a>
    </div><!-- .panel-aside -->

    <div class="panel-aside">
        <h4><?php esc_html_e( 'Documentation', 'tour-travel-package' ); ?></h4>
        <p><?php esc_html_e( 'Explore the comprehensive guide and instructions for this WordPress Theme. Begin your journey with assurance.', 'tour-travel-package' ); ?></p>
        <a class="button button-primary" href="<?php echo esc_url( TOUR_TRAVEL_PACKAGE_DOCUMENTATION ); ?>" title="<?php esc_attr_e( 'Visit the doc', 'tour-travel-package' ); ?>" target="_blank">
            <?php esc_html_e( 'Documentation', 'tour-travel-package' ); ?>
        </a>
    </div><!-- .panel-aside -->

    <div class="panel-aside">
        <h4><?php esc_html_e( 'Support Ticket', 'tour-travel-package' ); ?></h4>
        <p><?php esc_html_e( 'Our dedicated team is well prepared to help you out in case of queries and doubts regarding our theme', 'tour-travel-package' ); ?></p>
        <a class="button button-primary" href="<?php echo esc_url( TOUR_TRAVEL_PACKAGE_SUPPORT ); ?>" title="<?php esc_attr_e( 'Visit the Support', 'tour-travel-package' ); ?>" target="_blank">
            <?php esc_html_e( 'Contact Support', 'tour-travel-package' ); ?>
        </a>
    </div><!-- .panel-aside -->

    <div class="panel-aside">
        <h4><?php esc_html_e( 'Reviews & Testimonials', 'tour-travel-package' ); ?></h4>
        <p><?php esc_html_e( 'All the features and aspects of this WordPress Theme are phenomenal. I\'d recommend this theme to all.', 'tour-travel-package' ); ?></p>
        <a class="button button-primary" href="<?php echo esc_url( TOUR_TRAVEL_PACKAGE_REVIEW ); ?>" title="<?php esc_attr_e( 'Visit the Demo', 'tour-travel-package' ); ?>" target="_blank">
            <?php esc_html_e( 'Review', 'tour-travel-package' ); ?>
        </a>
    </div><!-- .panel-aside -->
</div>
