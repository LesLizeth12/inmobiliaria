<?php
/**
 * Default theme options.
 *
 * @package tour_travel_package
 */

if ( ! function_exists( 'tour_travel_package_get_default_theme_options' ) ) :

	/**
	 * Get default theme options.
	 *
	 * @since 1.0.0
	 *
	 * @return array Default theme options.
	 */
	function tour_travel_package_get_default_theme_options() {

		$defaults = array();

		// Typography
		$defaults['tour_travel_package_body_font_family']         = '';
		$defaults['tour_travel_package_h1_font_family']          	= '';
		$defaults['tour_travel_package_h1_font_size']         	= '';
		$defaults['tour_travel_package_h2_font_family']          	= '';
		$defaults['tour_travel_package_h2_font_size']         	= '';
		$defaults['tour_travel_package_h3_font_family']          	= '';
		$defaults['tour_travel_package_h3_font_size']         	= '';
		$defaults['tour_travel_package_h4_font_family']          	= '';
		$defaults['tour_travel_package_h4_font_size']         	= '';
		$defaults['tour_travel_package_h5_font_family']          	= '';
		$defaults['tour_travel_package_h5_font_size']         	= '';
		$defaults['tour_travel_package_h6_font_family']          	= '';
		$defaults['tour_travel_package_h6_font_size']         	= '';

		// Site title And tagline Option

		$defaults['tour_travel_package_site_title_font_size']         = '';
		$defaults['tour_travel_package_site_tagline_font_size']         = '';
		$defaults['tour_travel_package_site_title_color'] = '#f0923c';

		// Global Color
		$defaults['tour_travel_package_first_color']        = '#f0923c';

		//General Option
        $defaults['show_scroll_to_top']          = true;
        $defaults['show_preloader_setting']      = false;
        $defaults['show_data_sticky_setting']    = false;
		$defaults['tour_travel_package_enable_cursor_dot_outline'] = false;

        //Post Option
        $defaults['show_post_date_setting']          	 = true;
        $defaults['show_post_heading_setting']       	 = true;
        $defaults['show_post_content_setting']        	 = true;
        $defaults['show_post_admin_setting']         	 = true;
        $defaults['show_post_categories_setting']    	 = true;
        $defaults['show_post_comments_setting']    	 	 = true;
        $defaults['show_post_featured_image_setting']    = true;
        $defaults['show_post_tags_setting']    			 = true;
		$defaults['tour_travel_package_show_first_caps']      			= false;

		// Related Post
		$defaults['tour_travel_package_enable_related_post'] 					= true;
		$defaults['tour_travel_package_enable_related_post_image'] 					= true;

		// Header.
		$defaults['show_title']            = true;
		$defaults['show_tagline']          = false;
		$defaults['show_social_in_header'] = false;
		$defaults['search_in_header']      = true;

		// Layout.
		$defaults['global_layout']           = 'right-sidebar';
		$defaults['archive_layout']          = 'excerpt';
		$defaults['archive_image']           = 'large';
		$defaults['archive_image_alignment'] = 'center';
		$defaults['single_image']            = 'large';

		// Home Page.
		$defaults['home_content_status'] = true;
		
		// 404 page
		$defaults['tour_travel_package_404_page_title']  = esc_html__( 'Oops! That page can&rsquo;t be found.', 'tour-travel-package' );
		$defaults['tour_travel_package_404_page_text']  = esc_html__( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'tour-travel-package' );

		// No Result.
		$defaults['tour_travel_package_no_result_title']  = esc_html__( 'Nothing Found', 'tour-travel-package' );
		$defaults['tour_travel_package_no_result_text']  = esc_html__( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'tour-travel-package' );

		// Footer.
		$defaults['copyright_text']        = esc_html__( 'Copyright &copy; All rights reserved.', 'tour-travel-package' );
		$defaults['tour_travel_package_copyright_text_font_size'] = '18';
		$defaults['tour_travel_package_copyright_text_align'] = 'center';
		$defaults['tour_travel_package_copyright_background_color'] = '#f0923c';
		$defaults['tour_travel_package_copyright_text_color'] = '#fff';
		$defaults['tour_travel_package_copyright_sticky'] = false;

		// Pass through filter.
		$defaults = apply_filters( 'tour_travel_package_filter_default_theme_options', $defaults );
		return $defaults;
	}

endif;