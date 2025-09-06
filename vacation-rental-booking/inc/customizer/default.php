<?php
/**
 * Default Values.
 *
 * @package Vacation Rental Booking
 */

if ( ! function_exists( 'vacation_rental_booking_get_default_theme_options' ) ) :
	function vacation_rental_booking_get_default_theme_options() {

		$vacation_rental_booking_defaults = array();
		
        // Options.
        $vacation_rental_booking_defaults['vacation_rental_booking_logo_width_range']                                               = 200;
        $vacation_rental_booking_defaults['vacation_rental_booking_global_sidebar_layout']	                    = 'right-sidebar';
        $vacation_rental_booking_defaults['vacation_rental_booking_header_layout_toggle_link']                  = esc_url( '#', 'vacation-rental-booking' );;
        $vacation_rental_booking_defaults['vacation_rental_booking_theme_pagination_options_alignment']         = 'Center';
        $vacation_rental_booking_defaults['vacation_rental_booking_theme_breadcrumb_options_alignment']         = 'Left';
        $vacation_rental_booking_defaults['vacation_rental_booking_pagination_layout']                          = 'numeric';
        $vacation_rental_booking_defaults['vacation_rental_booking_menu_text_transform']                        = 'capitalize';
        $vacation_rental_booking_defaults['vacation_rental_booking_single_page_content_alignment']              = 'left';
        $vacation_rental_booking_defaults['vacation_rental_booking_footer_column_layout'] 		                = 3;
        $vacation_rental_booking_defaults['vacation_rental_booking_menu_font_size']                             = 16;
        $vacation_rental_booking_defaults['vacation_rental_booking_copyright_font_size']                        = 16;
        $vacation_rental_booking_defaults['vacation_rental_booking_breadcrumb_font_size']                       = 16;
        $vacation_rental_booking_defaults['vacation_rental_booking_excerpt_limit']                              = 20; 
        $vacation_rental_booking_defaults['vacation_rental_booking_theme_loader']                  = 0;
        $vacation_rental_booking_defaults['vacation_rental_booking_theme_breadcrumb_enable']                 = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_single_post_content_alignment']                 = 'left';
        $vacation_rental_booking_defaults['vacation_rental_booking_per_columns']                                = 3;
        $vacation_rental_booking_defaults['vacation_rental_booking_product_per_page']                           = 9;
        $vacation_rental_booking_defaults['vacation_rental_booking_custom_related_products_number'] = 6;
        $vacation_rental_booking_defaults['vacation_rental_booking_custom_related_products_number_per_row'] = 3;
        $vacation_rental_booking_defaults['vacation_rental_booking_header_layout_facebook_link']               	= esc_html__( '#', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_header_layout_twitter_link']               	= esc_html__( '#', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_header_layout_instagram_link']               = esc_html__( '#', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_header_layout_youtube_link']               	= esc_html__( '#', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_footer_copyright_text'] 		                = esc_html__( 'All rights reserved.', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['twp_navigation_type']              			                    = 'theme-normal-navigation';
        $vacation_rental_booking_defaults['vacation_rental_booking_post_author']                	            = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_post_date']                		            = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_post_category']                	            = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_post_tags']                		            = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_floating_next_previous_nav']                 = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_header_banner']               	            = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_banner']               	                    = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_sticky']                                     = 0;
        $vacation_rental_booking_defaults['vacation_rental_booking_background_color']                           = '#fff';
        $vacation_rental_booking_defaults['vacation_rental_booking_locations_post']                                 = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_header_search']                              = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_footer_widget_title_alignment']              = 'left'; 
        $vacation_rental_booking_defaults['vacation_rental_booking_show_hide_related_product']                  = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_display_footer']                             = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_global_color_1']                               = '#4083E6';
        $vacation_rental_booking_defaults['vacation_rental_booking_global_color_2']                               = '#132E41';
        $vacation_rental_booking_defaults['vacation_rental_booking_display_archive_post_category']          = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_display_archive_post_title']             = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_display_archive_post_content']           = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_display_archive_post_image']             = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_display_archive_post_button']            = 1;
        
        $vacation_rental_booking_defaults['vacation_rental_booking_display_single_post_image']            = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_display_archive_post_format_icon']       = 1;

        $vacation_rental_booking_defaults['vacation_rental_booking_enable_to_the_top']                        = 1;
        $vacation_rental_booking_defaults['vacation_rental_booking_to_the_top_text']                              = esc_html__( 'To The Top', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_heading_typography_font']                    = 'mansalva';
        $vacation_rental_booking_defaults['vacation_rental_booking_content_typography_font']                    = 'montserrat';

        //slider
        $vacation_rental_booking_defaults['vacation_rental_booking_slider_team_box_title']                     = esc_html__( '1.5 Lacs+', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_slider_team_box_text']                      = esc_html__( '5 Star Reviews', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_slider_section_team_image']                 = esc_url(get_template_directory_uri() . '/assets/images/team.png');
        $vacation_rental_booking_defaults['vacation_rental_booking_search_section_heading']                    = esc_html__( 'Find Your Stay', 'vacation-rental-booking' );

        //Rooms Section
        $vacation_rental_booking_defaults['vacation_rental_booking_product_section_title']                     = esc_html__( 'Top Destination', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_post_section_days_text']                    = esc_html__( '7 Days - 6 Nights ', 'vacation-rental-booking' );
        
        $vacation_rental_booking_defaults['vacation_rental_booking_slider_faq_question']                       = esc_html__( 'Want to go for vocation rental?', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_slider_faq_question_answer']                = esc_html__( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'vacation-rental-booking' );
        
        // 404 Page Defaults
        $vacation_rental_booking_defaults['vacation_rental_booking_404_main_title'] = esc_html__( 'Oops! That page can’t be found.', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_404_subtitle_one'] = esc_html__( 'Maybe it’s out there, somewhere...', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_404_para_one'] = esc_html__( 'You can always find insightful stories on our', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_404_subtitle_two'] = esc_html__( 'Still feeling lost? You’re not alone.', 'vacation-rental-booking' );
        $vacation_rental_booking_defaults['vacation_rental_booking_404_para_two'] = esc_html__( 'Enjoy these stories about getting lost, losing things, and finding what you never knew you were looking for.', 'vacation-rental-booking' );

	// Pass through filter.
	$vacation_rental_booking_defaults = apply_filters( 'vacation_rental_booking_filter_default_theme_options', $vacation_rental_booking_defaults );

		return $vacation_rental_booking_defaults;
	}
endif;