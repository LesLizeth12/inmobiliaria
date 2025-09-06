<?php
/**
 * Custom page walker for this theme.
 *
 * @package Vacation Rental Booking
 */

if (!class_exists('Vacation_Rental_Booking_Walker_Page')) {
    /**
     * CUSTOM PAGE WALKER
     * A custom walker for pages.
     */
    class Vacation_Rental_Booking_Walker_Page extends Walker_Page
    {

        /**
         * Outputs the beginning of the current element in the tree.
         *
         * @param string $vacation_rental_booking_output Used to append additional content. Passed by reference.
         * @param WP_Post $page Page data object.
         * @param int $vacation_rental_booking_depth Optional. Depth of page. Used for padding. Default 0.
         * @param array $vacation_rental_booking_args Optional. Array of arguments. Default empty array.
         * @param int $current_page Optional. Page ID. Default 0.
         * @since 2.1.0
         *
         * @see Walker::start_el()
         */

        public function start_lvl( &$vacation_rental_booking_output, $vacation_rental_booking_depth = 0, $vacation_rental_booking_args = array() ) {
            $vacation_rental_booking_indent  = str_repeat( "\t", $vacation_rental_booking_depth );
            $vacation_rental_booking_output .= "$vacation_rental_booking_indent<ul class='sub-menu'>\n";
        }

        public function start_el(&$vacation_rental_booking_output, $page, $vacation_rental_booking_depth = 0, $vacation_rental_booking_args = array(), $current_page = 0)
        {

            if (isset($vacation_rental_booking_args['item_spacing']) && 'preserve' === $vacation_rental_booking_args['item_spacing']) {
                $t = "\t";
                $n = "\n";
            } else {
                $t = '';
                $n = '';
            }
            if ($vacation_rental_booking_depth) {
                $vacation_rental_booking_indent = str_repeat($t, $vacation_rental_booking_depth);
            } else {
                $vacation_rental_booking_indent = '';
            }

            $vacation_rental_booking_css_class = array('page_item', 'page-item-' . $page->ID);

            if (isset($vacation_rental_booking_args['pages_with_children'][$page->ID])) {
                $vacation_rental_booking_css_class[] = 'page_item_has_children';
            }

            if (!empty($current_page)) {
                $_current_page = get_post($current_page);
                if ($_current_page && in_array($page->ID, $_current_page->ancestors, true)) {
                    $vacation_rental_booking_css_class[] = 'current_page_ancestor';
                }
                if ($page->ID === $current_page) {
                    $vacation_rental_booking_css_class[] = 'current_page_item';
                } elseif ($_current_page && $page->ID === $_current_page->post_parent) {
                    $vacation_rental_booking_css_class[] = 'current_page_parent';
                }
            } elseif (get_option('page_for_posts') === $page->ID) {
                $vacation_rental_booking_css_class[] = 'current_page_parent';
            }

            /** This filter is documented in wp-includes/class-walker-page.php */
            $vacation_rental_booking_css_classes = implode(' ', apply_filters('page_css_class', $vacation_rental_booking_css_class, $page, $vacation_rental_booking_depth, $vacation_rental_booking_args, $current_page));
            $vacation_rental_booking_css_classes = $vacation_rental_booking_css_classes ? ' class="' . esc_attr($vacation_rental_booking_css_classes) . '"' : '';

            if ('' === $page->post_title) {
                /* translators: %d: ID of a post. */
                $page->post_title = sprintf(__('#%d (no title)', 'vacation-rental-booking'), $page->ID);
            }

            $vacation_rental_booking_args['link_before'] = empty($vacation_rental_booking_args['link_before']) ? '' : $vacation_rental_booking_args['link_before'];
            $vacation_rental_booking_args['link_after'] = empty($vacation_rental_booking_args['link_after']) ? '' : $vacation_rental_booking_args['link_after'];

            $vacation_rental_booking_atts = array();
            $vacation_rental_booking_atts['href'] = get_permalink($page->ID);
            $vacation_rental_booking_atts['aria-current'] = ($page->ID === $current_page) ? 'page' : '';

            /** This filter is documented in wp-includes/class-walker-page.php */
            $vacation_rental_booking_atts = apply_filters('page_menu_link_attributes', $vacation_rental_booking_atts, $page, $vacation_rental_booking_depth, $vacation_rental_booking_args, $current_page);

            $vacation_rental_booking_attributes = '';
            foreach ($vacation_rental_booking_atts as $attr => $vacation_rental_booking_value) {
                if (!empty($vacation_rental_booking_value)) {
                    $vacation_rental_booking_value = ('href' === $attr) ? esc_url($vacation_rental_booking_value) : esc_attr($vacation_rental_booking_value);
                    $vacation_rental_booking_attributes .= ' ' . $attr . '="' . $vacation_rental_booking_value . '"';
                }
            }

            $vacation_rental_booking_args['list_item_before'] = '';
            $vacation_rental_booking_args['list_item_after'] = '';
            $vacation_rental_booking_args['icon_rennder'] = '';
            // Wrap the link in a div and append a sub menu toggle.
            if (isset($vacation_rental_booking_args['show_toggles']) && true === $vacation_rental_booking_args['show_toggles']) {
                // Wrap the menu item link contents in a div, used for positioning.
                $vacation_rental_booking_args['list_item_after'] = '';
            }


            // Add icons to menu items with children.
            if (isset($vacation_rental_booking_args['show_sub_menu_icons']) && true === $vacation_rental_booking_args['show_sub_menu_icons']) {
                if (isset($vacation_rental_booking_args['pages_with_children'][$page->ID])) {
                    $vacation_rental_booking_args['icon_rennder'] = '';
                }
            }

            // Add icons to menu items with children.
            if (isset($vacation_rental_booking_args['show_toggles']) && true === $vacation_rental_booking_args['show_toggles']) {
                if (isset($vacation_rental_booking_args['pages_with_children'][$page->ID])) {

                    $toggle_target_string = '.page_item.page-item-' . $page->ID . ' > .sub-menu';

                    $vacation_rental_booking_args['list_item_after'] = '<button type="button" class="theme-aria-button submenu-toggle" data-toggle-target="' . $toggle_target_string . '" data-toggle-type="slidetoggle" data-toggle-duration="250"><span class="btn__content" tabindex="-1"><span class="screen-reader-text">' . __( 'Show sub menu', 'vacation-rental-booking' ) . '</span>' . vacation_rental_booking_get_theme_svg( 'chevron-down' ) . '</span></button>';
                }
            }

            if (isset($vacation_rental_booking_args['show_toggles']) && true === $vacation_rental_booking_args['show_toggles']) {

                $vacation_rental_booking_output .= $vacation_rental_booking_indent . sprintf(
                        '<li%s>%s%s<a%s>%s%s%s</a>%s%s',
                        $vacation_rental_booking_css_classes,
                        '<div class="submenu-wrapper">',
                        $vacation_rental_booking_args['list_item_before'],
                        $vacation_rental_booking_attributes,
                        $vacation_rental_booking_args['link_before'],
                        /** This filter is documented in wp-includes/post-template.php */
                        apply_filters('the_title', $page->post_title, $page->ID),
                        $vacation_rental_booking_args['link_after'],
                        $vacation_rental_booking_args['list_item_after'],
                        '</div>'
                    );

            }else{

                $vacation_rental_booking_output .= $vacation_rental_booking_indent . sprintf(
                        '<li%s>%s<a%s>%s%s%s%s</a>%s',
                        $vacation_rental_booking_css_classes,
                        $vacation_rental_booking_args['list_item_before'],
                        $vacation_rental_booking_attributes,
                        $vacation_rental_booking_args['link_before'],
                        /** This filter is documented in wp-includes/post-template.php */
                        apply_filters('the_title', $page->post_title, $page->ID),
                        $vacation_rental_booking_args['icon_rennder'],
                        $vacation_rental_booking_args['link_after'],
                        $vacation_rental_booking_args['list_item_after']
                    );

            }

            if (!empty($vacation_rental_booking_args['show_date'])) {
                if ('modified' === $vacation_rental_booking_args['show_date']) {
                    $vacation_rental_booking_time = $page->post_modified;
                } else {
                    $vacation_rental_booking_time = $page->post_date;
                }

                $vacation_rental_booking_date_format = empty($vacation_rental_booking_args['date_format']) ? '' : $vacation_rental_booking_args['date_format'];
                $vacation_rental_booking_output .= ' ' . mysql2date($vacation_rental_booking_date_format, $vacation_rental_booking_time);
            }
        }
    }
}