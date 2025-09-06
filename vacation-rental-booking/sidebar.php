<?php
$vacation_rental_booking_layout = vacation_rental_booking_get_final_sidebar_layout();
$vacation_rental_booking_sidebar_class = 'column-order-1';

if ( $vacation_rental_booking_layout === 'left-sidebar' ) {
    $vacation_rental_booking_sidebar_class = 'column-order-1';
} elseif ( $vacation_rental_booking_layout === 'right-sidebar' ) {
    $vacation_rental_booking_sidebar_class = 'column-order-2';
}

if ( $vacation_rental_booking_layout !== 'no-sidebar' ) : ?>
    <aside id="secondary" class="widget-area <?php echo esc_attr( $vacation_rental_booking_sidebar_class ); ?>">
        <div class="widget-area-wrapper">
            <?php if ( is_active_sidebar('sidebar-1') ) : ?>
                <?php dynamic_sidebar( 'sidebar-1' ); ?>
            <?php else : ?>
                <!-- Default widgets -->
                <div class="widget widget_block widget_search">
                    <h3 class="widget-title"><?php esc_html_e('Search', 'vacation-rental-booking'); ?></h3>
                    <?php get_search_form(); ?>
                </div>

                <div class="widget widget_pages">
                    <h3 class="widget-title"><?php esc_html_e('Pages', 'vacation-rental-booking'); ?></h3>
                    <ul>
                        <?php
                        wp_list_pages(array(
                            'title_li' => '',
                        ));
                        ?>
                    </ul>
                </div>

                <div class="widget widget_archive">
                    <h3 class="widget-title"><?php esc_html_e('Archives', 'vacation-rental-booking'); ?></h3>
                    <ul>
                        <?php wp_get_archives(['type' => 'monthly', 'show_post_count' => true]); ?>
                    </ul>
                </div>

                <div class="widget widget_categories">
                    <h3 class="widget-title"><?php esc_html_e('Categories', 'vacation-rental-booking'); ?></h3>
                    <ul class="wp-block-categories-list wp-block-categories">
                        <?php wp_list_categories(['orderby' => 'name', 'title_li' => '', 'show_count' => true]); ?>
                    </ul>
                </div>

                <div class="widget widget_tag_cloud">
                    <h3 class="widget-title"><?php esc_html_e('Tags', 'vacation-rental-booking'); ?></h3>
                    <?php
                    $vacation_rental_booking_tags = get_tags();
                    if ( $vacation_rental_booking_tags ) {
                        echo '<div class="tagcloud">';
                        foreach ( $vacation_rental_booking_tags as $vacation_rental_booking_tag ) {
                            $vacation_rental_booking_link = get_tag_link($vacation_rental_booking_tag->term_id);
                            echo '<a href="' . esc_url($vacation_rental_booking_link) . '" class="tag-cloud-link">' . esc_html($vacation_rental_booking_tag->name) . '</a> ';
                        }
                        echo '</div>';
                    } else {
                        echo '<p>' . esc_html__('No tags found.', 'vacation-rental-booking') . '</p>';
                    }
                    ?>
                </div>

            <?php endif; ?>
        </div>
    </aside>
<?php endif; ?>
