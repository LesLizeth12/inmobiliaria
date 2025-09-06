<?php
/**
 * Custom Functions.
 *
 * @package Vacation Rental Booking
 */

if( !function_exists( 'vacation_rental_booking_fonts_url' ) ) :

    //Google Fonts URL
    function vacation_rental_booking_fonts_url(){

        $vacation_rental_booking_font_families = array(
            'Mansalva',// font-family: "Mansalva", sans-serif;
            'Montserrat:ital,wght@0,100..900;1,100..900',//font-family: "Montserrat", sans-serif;
        );

        $vacation_rental_booking_fonts_url = add_query_arg( array(
            'family' => implode( '&family=', $vacation_rental_booking_font_families ),
            'display' => 'swap',
        ), 'https://fonts.googleapis.com/css2' );

        return esc_url_raw($vacation_rental_booking_fonts_url);

    }

endif;

if ( ! function_exists( 'vacation_rental_booking_sub_menu_toggle_button' ) ) :

    function vacation_rental_booking_sub_menu_toggle_button( $vacation_rental_booking_args, $vacation_rental_booking_item, $depth ) {

        // Add sub menu toggles to the main menu with toggles
        if ( $vacation_rental_booking_args->theme_location == 'vacation-rental-booking-primary-menu' && isset( $vacation_rental_booking_args->show_toggles ) ) {
            
            // Wrap the menu item link contents in a div, used for positioning
            $vacation_rental_booking_args->before = '<div class="submenu-wrapper">';
            $vacation_rental_booking_args->after  = '';

            // Add a toggle to items with children
            if ( in_array( 'menu-item-has-children', $vacation_rental_booking_item->classes ) ) {

                $vacation_rental_booking_toggle_target_string = '.menu-item.menu-item-' . $vacation_rental_booking_item->ID . ' > .sub-menu';

                // Add the sub menu toggle
                $vacation_rental_booking_args->after .= '<button type="button" class="theme-aria-button submenu-toggle" data-toggle-target="' . $vacation_rental_booking_toggle_target_string . '" data-toggle-type="slidetoggle" data-toggle-duration="250" aria-expanded="false"><span class="btn__content" tabindex="-1"><span class="screen-reader-text">' . esc_html__( 'Show sub menu', 'vacation-rental-booking' ) . '</span>' . vacation_rental_booking_get_theme_svg( 'chevron-down' ) . '</span></button>';

            }

            // Close the wrapper
            $vacation_rental_booking_args->after .= '</div><!-- .submenu-wrapper -->';
            // Add sub menu icons to the main menu without toggles (the fallback menu)

        }elseif( $vacation_rental_booking_args->theme_location == 'vacation-rental-booking-primary-menu' ) {

            if ( in_array( 'menu-item-has-children', $vacation_rental_booking_item->classes ) ) {

                $vacation_rental_booking_args->before = '<div class="link-icon-wrapper">';
                $vacation_rental_booking_args->after  = vacation_rental_booking_get_theme_svg( 'chevron-down' ) . '</div>';

            } else {

                $vacation_rental_booking_args->before = '';
                $vacation_rental_booking_args->after  = '';

            }

        }

        return $vacation_rental_booking_args;

    }

endif;

add_filter( 'nav_menu_item_args', 'vacation_rental_booking_sub_menu_toggle_button', 10, 3 );

if ( ! function_exists( 'vacation_rental_booking_the_theme_svg' ) ):
    
    function vacation_rental_booking_the_theme_svg( $vacation_rental_booking_svg_name, $vacation_rental_booking_return = false ) {

        if( $vacation_rental_booking_return ){

            return vacation_rental_booking_get_theme_svg( $vacation_rental_booking_svg_name ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in vacation_rental_booking_get_theme_svg();.

        }else{

            echo vacation_rental_booking_get_theme_svg( $vacation_rental_booking_svg_name ); //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in vacation_rental_booking_get_theme_svg();.

        }
    }

endif;

if ( ! function_exists( 'vacation_rental_booking_get_theme_svg' ) ):

    function vacation_rental_booking_get_theme_svg( $vacation_rental_booking_svg_name ) {

        // Make sure that only our allowed tags and attributes are included.
        $vacation_rental_booking_svg = wp_kses(
            Vacation_Rental_Booking_SVG_Icons::get_svg( $vacation_rental_booking_svg_name ),
            array(
                'svg'     => array(
                    'class'       => true,
                    'xmlns'       => true,
                    'width'       => true,
                    'height'      => true,
                    'viewbox'     => true,
                    'aria-hidden' => true,
                    'role'        => true,
                    'focusable'   => true,
                ),
                'path'    => array(
                    'fill'      => true,
                    'fill-rule' => true,
                    'd'         => true,
                    'transform' => true,
                ),
                'polygon' => array(
                    'fill'      => true,
                    'fill-rule' => true,
                    'points'    => true,
                    'transform' => true,
                    'focusable' => true,
                ),
                'polyline' => array(
                    'fill'      => true,
                    'points'    => true,
                ),
                'line' => array(
                    'fill'      => true,
                    'x1'      => true,
                    'x2' => true,
                    'y1'    => true,
                    'y2' => true,
                ),
            )
        );
        if ( ! $vacation_rental_booking_svg ) {
            return false;
        }
        return $vacation_rental_booking_svg;

    }

endif;

if( !function_exists( 'vacation_rental_booking_post_category_list' ) ) :

    // Post Category List.
    function vacation_rental_booking_post_category_list( $vacation_rental_booking_select_cat = true ){

        $vacation_rental_booking_post_cat_lists = get_categories(
            array(
                'hide_empty' => '0',
                'exclude' => '1',
            )
        );

        $vacation_rental_booking_post_cat_cat_array = array();
        if( $vacation_rental_booking_select_cat ){

            $vacation_rental_booking_post_cat_cat_array[''] = esc_html__( '-- Select Category --','vacation-rental-booking' );

        }

        foreach ( $vacation_rental_booking_post_cat_lists as $vacation_rental_booking_post_cat_list ) {

            $vacation_rental_booking_post_cat_cat_array[$vacation_rental_booking_post_cat_list->slug] = $vacation_rental_booking_post_cat_list->name;

        }

        return $vacation_rental_booking_post_cat_cat_array;
    }

endif;

if( !function_exists('vacation_rental_booking_single_post_navigation') ):

    function vacation_rental_booking_single_post_navigation(){

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        $vacation_rental_booking_twp_navigation_type = esc_attr( get_post_meta( get_the_ID(), 'twp_disable_ajax_load_next_post', true ) );
        $vacation_rental_booking_current_id = '';
        $article_wrap_class = '';
        global $post;
        $vacation_rental_booking_current_id = $post->ID;
        if( $vacation_rental_booking_twp_navigation_type == '' || $vacation_rental_booking_twp_navigation_type == 'global-layout' ){
            $vacation_rental_booking_twp_navigation_type = get_theme_mod('twp_navigation_type', $vacation_rental_booking_default['twp_navigation_type']);
        }

        if( $vacation_rental_booking_twp_navigation_type != 'no-navigation' && 'post' === get_post_type() ){

            if( $vacation_rental_booking_twp_navigation_type == 'theme-normal-navigation' ){ ?>

                <div class="navigation-wrapper">
                    <?php
                    // Previous/next post navigation.
                    the_post_navigation(array(
                        'prev_text' => '<span class="arrow" aria-hidden="true">' . vacation_rental_booking_the_theme_svg('arrow-left',$vacation_rental_booking_return = true ) . '</span><span class="screen-reader-text">' . esc_html__('Previous post:', 'vacation-rental-booking') . '</span><span class="post-title">%title</span>',
                        'next_text' => '<span class="arrow" aria-hidden="true">' . vacation_rental_booking_the_theme_svg('arrow-right',$vacation_rental_booking_return = true ) . '</span><span class="screen-reader-text">' . esc_html__('Next post:', 'vacation-rental-booking') . '</span><span class="post-title">%title</span>',
                    )); ?>
                </div>
                <?php

            }else{

                $vacation_rental_booking_next_post = get_next_post();
                if( isset( $vacation_rental_booking_next_post->ID ) ){

                    $vacation_rental_booking_next_post_id = $vacation_rental_booking_next_post->ID;
                    echo '<div loop-count="1" next-post="' . absint( $vacation_rental_booking_next_post_id ) . '" class="twp-single-infinity"></div>';

                }
            }

        }

    }

endif;

add_action( 'vacation_rental_booking_navigation_action','vacation_rental_booking_single_post_navigation',30 );

if( !function_exists('vacation_rental_booking_content_offcanvas') ):

    // Offcanvas Contents
    function vacation_rental_booking_content_offcanvas(){ ?>

        <div id="offcanvas-menu">
            <div class="offcanvas-wraper">
                <div class="close-offcanvas-menu">
                    <div class="offcanvas-close">
                        <a href="javascript:void(0)" class="skip-link-menu-start"></a>
                        <button type="button" class="button-offcanvas-close">
                            <span class="offcanvas-close-label">
                                <?php echo esc_html__('Close', 'vacation-rental-booking'); ?>
                            </span>
                        </button>
                    </div>
                </div>
                <div id="primary-nav-offcanvas" class="offcanvas-item offcanvas-main-navigation">
                    <nav class="primary-menu-wrapper" aria-label="<?php esc_attr_e('Horizontal', 'vacation-rental-booking'); ?>" role="navigation">
                        <ul class="primary-menu theme-menu">
                            <?php
                            if (has_nav_menu('vacation-rental-booking-primary-menu')) {
                                wp_nav_menu(
                                    array(
                                        'container' => '',
                                        'items_wrap' => '%3$s',
                                        'theme_location' => 'vacation-rental-booking-primary-menu',
                                        'show_toggles' => true,
                                    )
                                );
                            }else{

                                wp_list_pages(
                                    array(
                                        'match_menu_classes' => true,
                                        'show_sub_menu_icons' => true,
                                        'title_li' => false,
                                        'show_toggles' => true,
                                        'walker' => new Vacation_Rental_Booking_Walker_Page(),
                                    )
                                );
                            }
                            ?>
                        </ul>
                    </nav><!-- .primary-menu-wrapper -->
                </div>
                <a href="javascript:void(0)" class="skip-link-menu-end"></a>
            </div>
        </div>

    <?php
    }

endif;

add_action( 'vacation_rental_booking_before_footer_content_action','vacation_rental_booking_content_offcanvas',30 );

if( !function_exists('vacation_rental_booking_footer_content_widget') ):

    function vacation_rental_booking_footer_content_widget(){
        
        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        
        $vacation_rental_booking_footer_column_layout = absint(get_theme_mod('vacation_rental_booking_footer_column_layout', $vacation_rental_booking_default['vacation_rental_booking_footer_column_layout']));
        $vacation_rental_booking_footer_sidebar_class = 12;
        
        if($vacation_rental_booking_footer_column_layout == 2) {
            $vacation_rental_booking_footer_sidebar_class = 6;
        }
        
        if($vacation_rental_booking_footer_column_layout == 3) {
            $vacation_rental_booking_footer_sidebar_class = 4;
        }
        ?>
        
        <?php if ( get_theme_mod('vacation_rental_booking_display_footer', true) == true ) : ?>
            <div class="footer-widgetarea">
                <div class="wrapper">
                    <div class="column-row">
                    
                        <?php for ($i = 0; $i < $vacation_rental_booking_footer_column_layout; $i++) : ?>
                            
                            <div class="column <?php echo 'column-' . absint($vacation_rental_booking_footer_sidebar_class); ?> column-sm-12">
                                
                                <?php 
                                // If no widgets are assigned, display default widgets
                                if ( ! is_active_sidebar( 'vacation-rental-booking-footer-widget-' . $i ) ) : 

                                    if ($i === 0) : ?>
                                        <div id="media_image-3" class="widget widget_media_image">
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo.png'); ?>" alt="<?php echo esc_attr__( 'Footer Image', 'vacation-rental-booking' ); ?>" style="max-width: 100%; height: auto;">
                                        </div>
                                        <div id="text-3" class="widget widget_text">
                                            <div class="textwidget">
                                                <p class="widget_text">
                                                    <?php esc_html_e('Vacation Rental Booking is a sophisticated WordPress theme crafted for travel agencies and tour operators looking to enhance their online presence. Designed to cater to a broad range of travel-related needs, this theme excels in presenting travel guides, luxury and eco-tourism options, and detailed travel packages.', 'vacation-rental-booking'); ?>
                                                </p>
                                            </div>
                                        </div>

                                    <?php elseif ($i === 1) : ?>
                                        <div id="pages-2" class="widget widget_pages">
                                            <h2 class="widget-title"><?php esc_html_e('Calendar', 'vacation-rental-booking'); ?></h2>
                                            <?php get_calendar(); ?>
                                        </div>

                                    <?php elseif ($i === 2) : ?>
                                        <div id="search-2" class="widget widget_search">
                                            <h2 class="widget-title"><?php esc_html_e('Enter Keywords Here', 'vacation-rental-booking'); ?></h2>
                                            <?php get_search_form(); ?>
                                        </div>
                                    <?php endif; 
                                    
                                else :
                                    // Display dynamic sidebar widget if assigned
                                    dynamic_sidebar('vacation-rental-booking-footer-widget-' . $i);
                                endif;
                                ?>
                                
                            </div>
                            
                        <?php endfor; ?>

                    </div>
                </div>
            </div>
        <?php endif; ?> 

    <?php
    }

endif;

add_action( 'vacation_rental_booking_footer_content_action', 'vacation_rental_booking_footer_content_widget', 10 );

if( !function_exists('vacation_rental_booking_footer_content_info') ):

    /**
     * Footer Copyright Area
    **/
    function vacation_rental_booking_footer_content_info(){

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options(); ?>
        <div class="site-info">
            <div class="wrapper">
                <div class="column-row">
                    <div class="column column-9">
                        <div class="footer-credits">
                            <div class="footer-copyright">
                                <?php
                                $vacation_rental_booking_footer_copyright_text = wp_kses_post( get_theme_mod( 'vacation_rental_booking_footer_copyright_text', $vacation_rental_booking_default['vacation_rental_booking_footer_copyright_text'] ) );
                                    echo esc_html( $vacation_rental_booking_footer_copyright_text );
                                    echo '<br>';
                                    echo esc_html__('Theme: ', 'vacation-rental-booking') . esc_html__('Vacation Rental Booking', 'vacation-rental-booking') . esc_html__(' By ', 'vacation-rental-booking') . '  <span>' . esc_html__('OMEGA ', 'vacation-rental-booking') . '</span>';
                                    echo esc_html__('Powered by ', 'vacation-rental-booking') . '<a href="' . esc_url('https://wordpress.org') . '" title="' . esc_attr__('WordPress', 'vacation-rental-booking') . '" target="_blank"><span>' . esc_html__('WordPress.', 'vacation-rental-booking') . '</span></a>';
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="column column-3 align-text-right">
                        <a class="to-the-top" href="#site-header">
                            <span class="to-the-top-long">
                                <?php if ( get_theme_mod('vacation_rental_booking_enable_to_the_top', true) == true ) : ?>
                                    <?php
                                    $vacation_rental_booking_to_the_top_text = get_theme_mod( 'vacation_rental_booking_to_the_top_text', __( 'To the Top', 'vacation-rental-booking' ) );
                                    printf( 
                                        wp_kses( 
                                            /* translators: %s is the arrow icon markup */
                                            '%s %s', 
                                            array( 'span' => array( 'class' => array(), 'aria-hidden' => array() ) ) 
                                        ), 
                                        esc_html( $vacation_rental_booking_to_the_top_text ),
                                        '<span class="arrow" aria-hidden="true">&uarr;</span>' 
                                    );
                                    ?>
                                <?php endif; ?>
                            </span>
                        </a>

                    </div>
                </div>
            </div>
        </div>

    <?php
    }

endif;

add_action( 'vacation_rental_booking_footer_content_action','vacation_rental_booking_footer_content_info',20 );


if( !function_exists( 'vacation_rental_booking_main_slider' ) ) :

    function vacation_rental_booking_main_slider(){

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

        $vacation_rental_booking_slider_team_box_title = esc_html( get_theme_mod( 'vacation_rental_booking_slider_team_box_title',
        $vacation_rental_booking_default['vacation_rental_booking_slider_team_box_title'] ) );

        $vacation_rental_booking_slider_team_box_text = esc_html( get_theme_mod( 'vacation_rental_booking_slider_team_box_text',
        $vacation_rental_booking_default['vacation_rental_booking_slider_team_box_text'] ) );

        $vacation_rental_booking_slider_faq_question = esc_html( get_theme_mod( 'vacation_rental_booking_slider_faq_question',
        $vacation_rental_booking_default['vacation_rental_booking_slider_faq_question'] ) );

        $vacation_rental_booking_slider_faq_question_answer = esc_html( get_theme_mod( 'vacation_rental_booking_slider_faq_question_answer',
        $vacation_rental_booking_default['vacation_rental_booking_slider_faq_question_answer'] ) );

        $vacation_rental_booking_slider_section_team_image = esc_url( get_theme_mod( 'vacation_rental_booking_slider_section_team_image',
        $vacation_rental_booking_default['vacation_rental_booking_slider_section_team_image'] ) );

        $vacation_rental_booking_header_banner = get_theme_mod( 'vacation_rental_booking_header_banner', $vacation_rental_booking_default['vacation_rental_booking_header_banner'] );
        $vacation_rental_booking_header_banner_cat = get_theme_mod( 'vacation_rental_booking_header_banner_cat','uncategorized' );

        $vacation_rental_booking_header_layout_facebook_link = esc_url( get_theme_mod( 'vacation_rental_booking_header_layout_facebook_link','#' ) );

        $vacation_rental_booking_header_layout_twitter_link = esc_url( get_theme_mod( 'vacation_rental_booking_header_layout_twitter_link','#' ) );

        $vacation_rental_booking_header_layout_instagram_link = esc_url( get_theme_mod( 'vacation_rental_booking_header_layout_instagram_link','#' ) );

        $vacation_rental_booking_header_layout_youtube_link = esc_url( get_theme_mod( 'vacation_rental_booking_header_layout_youtube_link','#' ) );

        if( $vacation_rental_booking_header_banner ){

            $vacation_rental_booking_rtl = '';
            if( is_rtl() ){
                $vacation_rental_booking_rtl = 'dir="rtl"';
            }

            $vacation_rental_booking_banner_query = new WP_Query( array('post_type' => 'post', 'posts_per_page' => 4,'post__not_in' => get_option("sticky_posts"), 'category_name' => esc_html( $vacation_rental_booking_header_banner_cat ) ) );

            if( $vacation_rental_booking_banner_query->have_posts() ): ?>

                <div class="theme-custom-block theme-banner-block">
                    <div class="swiper-container theme-main-carousel swiper-container" <?php echo $vacation_rental_booking_rtl; ?>>
                        <div class="swiper-wrapper">
                            <?php
                            while( $vacation_rental_booking_banner_query->have_posts() ):
                            $vacation_rental_booking_banner_query->the_post();
                            $vacation_rental_booking_featured_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                            $vacation_rental_booking_featured_image = isset( $vacation_rental_booking_featured_image[0] ) ? $vacation_rental_booking_featured_image[0] : ''; ?>
                                <div class="swiper-slide main-carousel-item">                                 
                                    <div class="theme-article-post">
                                       <div class="entry-thumbnail">
                                            <div class="data-bg data-bg-large" data-background="<?php echo esc_url($vacation_rental_booking_featured_image ? $vacation_rental_booking_featured_image : get_template_directory_uri() . '/assets/images/slider.png'); ?>">
                                                <a href="<?php the_permalink(); ?>" class="theme-image-responsive" tabindex="0"></a>
                                            </div>
                                            <?php vacation_rental_booking_post_format_icon(); ?>
                                        </div>
                                        <div class="main-carousel-caption">
                                            <div class="post-content">
                                                <header class="entry-header">
                                                    <h2 class="entry-title entry-title-big">
                                                        <a href="<?php the_permalink(); ?>" rel="bookmark"><span><?php the_title(); ?></span></a>
                                                    </h2>
                                                </header>
                                                <div class="entry-content">
                                                    <?php
                                                    if (has_excerpt()) {

                                                        the_excerpt();

                                                    } else {

                                                        echo esc_html(wp_trim_words(get_the_content(), 25, '...'));

                                                    } ?>
                                                </div>

                                                <a href="<?php the_permalink(); ?>" class="btn-fancy btn-fancy-primary" tabindex="0">
                                                    <?php echo esc_html__('Explore More', 'vacation-rental-booking'); ?>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="team-box">
                                            <?php if( $vacation_rental_booking_slider_section_team_image ){ ?>
                                                <div class="team-img">
                                                    <img src="<?php echo esc_url( $vacation_rental_booking_slider_section_team_image ); ?>" alt="Team Image">
                                                </div>
                                            <?php } ?>
                                            <div class="team-content">
                                                <?php if( $vacation_rental_booking_slider_team_box_title ){ ?>
                                                    <h6><?php echo esc_html( $vacation_rental_booking_slider_team_box_title ); ?></h6>
                                                <?php } ?>
                                                <?php if( $vacation_rental_booking_slider_team_box_text ){ ?>
                                                    <p><?php echo esc_html( $vacation_rental_booking_slider_team_box_text ); ?></p>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <div class="meta-slider-box">
                                            <div class="question-box">
                                                <?php if( $vacation_rental_booking_slider_faq_question ){ ?>
                                                    <h6><?php echo esc_html( $vacation_rental_booking_slider_faq_question ); ?></h6>
                                                <?php } ?>
                                                <?php if( $vacation_rental_booking_slider_faq_question_answer ){ ?>
                                                    <p><?php echo esc_html( $vacation_rental_booking_slider_faq_question_answer ); ?></p>
                                                <?php } ?>
                                            </div>
                                            <div class="social-area">
                                                <?php if( $vacation_rental_booking_header_layout_facebook_link || $vacation_rental_booking_header_layout_twitter_link || $vacation_rental_booking_header_layout_instagram_link || $vacation_rental_booking_header_layout_youtube_link ){ ?>
                                                    <?php if( $vacation_rental_booking_header_layout_facebook_link ){ ?>
                                                       <a href="<?php echo esc_url( $vacation_rental_booking_header_layout_facebook_link ); ?>"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2024 Fonticons, Inc. --><path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z"/></svg></a>
                                                    <?php } ?>
                                                    <?php if( $vacation_rental_booking_header_layout_twitter_link ){ ?>
                                                       <a href="<?php echo esc_url( $vacation_rental_booking_header_layout_twitter_link ); ?>"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2024 Fonticons, Inc. --><path d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"/></svg></a>
                                                    <?php } ?>
                                                    <?php if( $vacation_rental_booking_header_layout_instagram_link ){ ?>
                                                       <a href="<?php echo esc_url( $vacation_rental_booking_header_layout_instagram_link ); ?>"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 448 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2024 Fonticons, Inc. --><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg></a>
                                                    <?php } ?>
                                                    <?php if( $vacation_rental_booking_header_layout_youtube_link ){ ?>
                                                       <a href="<?php echo esc_url( $vacation_rental_booking_header_layout_youtube_link ); ?>"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 576 512"><!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2024 Fonticons, Inc. --><path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z"/></svg></a>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <div class="blank-div"></div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>

            <?php
            wp_reset_postdata();
            endif;
        }
    }

endif;

add_action( 'vacation_rental_booking_footer_content_action','vacation_rental_booking_footer_content_info',20 );


if( !function_exists( 'vacation_rental_booking_main_search' ) ) :

    function vacation_rental_booking_main_search(){

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        $vacation_rental_booking_header_search = get_theme_mod( 'vacation_rental_booking_header_search', $vacation_rental_booking_default['vacation_rental_booking_header_search'] );

        $vacation_rental_booking_search_section_heading = esc_html( get_theme_mod( 'vacation_rental_booking_search_section_heading',
        $vacation_rental_booking_default['vacation_rental_booking_search_section_heading'] ) );

        if( $vacation_rental_booking_header_search ){ ?>
            <div class="theme-search-block-main">
                <div class="theme-search-block">
                    <div class="wrapper">
                        <div class="search-heading">
                            <?php if( $vacation_rental_booking_search_section_heading ){ ?>
                                <h6><?php echo esc_html( $vacation_rental_booking_search_section_heading ); ?></h6>
                            <?php } ?>
                        </div>
                        <div class="search-box">
                            <?php if(get_theme_mod('vacation_rental_booking_search_form_shortcode')){ ?>
                                <?php echo do_shortcode(get_theme_mod('vacation_rental_booking_search_form_shortcode')); ?>
                            <?php }?>
                        </div>
                    </div>
                </div>
            </div>
        <?php }
}

endif;


if( !function_exists( 'vacation_rental_booking_product_section' ) ) :

    function vacation_rental_booking_product_section(){ 

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();

        $vacation_rental_booking_product_section_title = esc_html( get_theme_mod( 'vacation_rental_booking_product_section_title',
        $vacation_rental_booking_default['vacation_rental_booking_product_section_title'] ) );
        $vacation_rental_booking_locations_post = get_theme_mod( 'vacation_rental_booking_locations_post', $vacation_rental_booking_default['vacation_rental_booking_locations_post'] );
        $vacation_rental_booking_locations_post_cat = get_theme_mod( 'vacation_rental_booking_locations_post_cat' );

          
        $vacation_rental_booking_locations_query = new WP_Query( array('post_type' => 'mphb_room_type', 'posts_per_page' => 8,'post__not_in' => get_option("sticky_posts"), 'category_name' => esc_html( $vacation_rental_booking_locations_post_cat ) ) );

            if( $vacation_rental_booking_locations_query->have_posts() ): ?>
        
            <div class="theme-product-block">
                <div class="wrapper">
                    <div class="shop-heading">
                        <?php if( $vacation_rental_booking_product_section_title ){ ?>
                            <h3><?php echo esc_html( $vacation_rental_booking_product_section_title ); ?></h3>
                        <?php } ?>
                    </div>
                    <div class="destination-box">
                        <div class="owl-carousel" role="listbox">
                            <?php
                                $s=1;
                                while( $vacation_rental_booking_locations_query->have_posts() ):
                                $vacation_rental_booking_locations_query->the_post();
                                $vacation_rental_booking_featured_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                                $vacation_rental_booking_featured_image = isset( $vacation_rental_booking_featured_image[0] ) ? $vacation_rental_booking_featured_image[0] : ''; 

                                $vacation_rental_booking_post_section_days_text = esc_html( get_theme_mod( 'vacation_rental_booking_post_section_days_text'.$s,
                                $vacation_rental_booking_default['vacation_rental_booking_post_section_days_text'] ) );

                                ?>                                
                                <div class="theme-article-post">
                                    <div class="entry-thumbnail">
                                        <div class="data-bg featured-img" data-background="<?php echo esc_url($vacation_rental_booking_featured_image ? $vacation_rental_booking_featured_image : get_template_directory_uri() . '/assets/images/post-img.png'); ?>">
                                            <a href="<?php the_permalink(); ?>" class="theme-image-responsive" tabindex="0"></a>
                                        </div>
                                        <?php vacation_rental_booking_post_format_icon(); ?>
                                    </div>
                                    <div class="main-owl-caption">
                                        <div class="post-content-location">
                                            <header class="entry-header">
                                                <h2 class="entry-title entry-title-big">
                                                    <a href="<?php the_permalink(); ?>" rel="bookmark"><svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M172.3 501.7C27 291 0 269.4 0 192 0 86 86 0 192 0s192 86 192 192c0 77.4-27 99-172.3 309.7-9.5 13.8-29.9 13.8-39.5 0zM192 272c44.2 0 80-35.8 80-80s-35.8-80-80-80-80 35.8-80 80 35.8 80 80 80z"/></svg><span><?php the_title(); ?></span></a>
                                                </h2>
                                            </header>
                                            <?php 
                                            $vacation_rental_booking_tour_packages = get_post_meta( get_the_ID(), 'tour_packages', true );

                                            if ( ! empty( $vacation_rental_booking_tour_packages ) ) : ?>
                                                <p class="location">
                                                    <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
                                                        <path d="M256,8C119,8,8,119,8,256S119,504,256,504,504,393,504,256,393,8,256,8Zm92.49,313h0l-20,25a16,16,0,0,1-22.49,2.5h0l-67-49.72a40,40,0,0,1-15-31.23V112a16,16,0,0,1,16-16h32a16,16,0,0,1,16,16V256l58,42.5A16,16,0,0,1,348.49,321Z"/>
                                                    </svg>
                                                    <?php echo esc_html( $vacation_rental_booking_tour_packages ); ?>
                                                </p>
                                            <?php endif; ?>
                                            <div class="entry-content">
                                                <?php
                                                if (has_excerpt()) {

                                                    the_excerpt();

                                                } else {

                                                    echo esc_html(wp_trim_words(get_the_content(), 25, '...'));

                                                } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php $s++; endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
             <?php
            wp_reset_postdata();
            endif;
          ?>
    <?php }

endif;

if (!function_exists('vacation_rental_booking_post_format_icon')):

    // Post Format Icon.
    function vacation_rental_booking_post_format_icon() {

        $vacation_rental_booking_format = get_post_format(get_the_ID()) ?: 'standard';
        $vacation_rental_booking_icon = '';
        $vacation_rental_booking_title = '';
        if( $vacation_rental_booking_format == 'video' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'video' );
            $vacation_rental_booking_title = esc_html__('Video','vacation-rental-booking');
        }elseif( $vacation_rental_booking_format == 'audio' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'audio' );
            $vacation_rental_booking_title = esc_html__('Audio','vacation-rental-booking');
        }elseif( $vacation_rental_booking_format == 'gallery' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'gallery' );
            $vacation_rental_booking_title = esc_html__('Gallery','vacation-rental-booking');
        }elseif( $vacation_rental_booking_format == 'quote' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'quote' );
            $vacation_rental_booking_title = esc_html__('Quote','vacation-rental-booking');
        }elseif( $vacation_rental_booking_format == 'image' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'image' );
            $vacation_rental_booking_title = esc_html__('Image','vacation-rental-booking');
        } elseif( $vacation_rental_booking_format == 'link' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'link' );
            $vacation_rental_booking_title = esc_html__('Link','vacation-rental-booking');
        } elseif( $vacation_rental_booking_format == 'status' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'status' );
            $vacation_rental_booking_title = esc_html__('Status','vacation-rental-booking');
        } elseif( $vacation_rental_booking_format == 'aside' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'aside' );
            $vacation_rental_booking_title = esc_html__('Aside','vacation-rental-booking');
        } elseif( $vacation_rental_booking_format == 'chat' ){
            $vacation_rental_booking_icon = vacation_rental_booking_get_theme_svg( 'chat' );
            $vacation_rental_booking_title = esc_html__('Chat','vacation-rental-booking');
        }
        
        if (!empty($vacation_rental_booking_icon)) { ?>
            <div class="theme-post-format">
                <span class="post-format-icom"><?php echo vacation_rental_booking_svg_escape($vacation_rental_booking_icon); ?></span>
                <?php if( $vacation_rental_booking_title ){ echo '<span class="post-format-label">'.esc_html( $vacation_rental_booking_title ).'</span>'; } ?>
            </div>
        <?php }
    }

endif;

if ( ! function_exists( 'vacation_rental_booking_svg_escape' ) ):

    /**
     * Get information about the SVG icon.
     *
     * @param string $vacation_rental_booking_svg_name The name of the icon.
     * @param string $group The group the icon belongs to.
     * @param string $color Color code.
     */
    function vacation_rental_booking_svg_escape( $vacation_rental_booking_input ) {

        // Make sure that only our allowed tags and attributes are included.
        $vacation_rental_booking_svg = wp_kses(
            $vacation_rental_booking_input,
            array(
                'svg'     => array(
                    'class'       => true,
                    'xmlns'       => true,
                    'width'       => true,
                    'height'      => true,
                    'viewbox'     => true,
                    'aria-hidden' => true,
                    'role'        => true,
                    'focusable'   => true,
                ),
                'path'    => array(
                    'fill'      => true,
                    'fill-rule' => true,
                    'd'         => true,
                    'transform' => true,
                ),
                'polygon' => array(
                    'fill'      => true,
                    'fill-rule' => true,
                    'points'    => true,
                    'transform' => true,
                    'focusable' => true,
                ),
            )
        );

        if ( ! $vacation_rental_booking_svg ) {
            return false;
        }

        return $vacation_rental_booking_svg;

    }

endif;

if( !function_exists( 'vacation_rental_booking_sanitize_sidebar_option_meta' ) ) :

    // Sidebar Option Sanitize.
    function vacation_rental_booking_sanitize_sidebar_option_meta( $vacation_rental_booking_input ){

        $metabox_options = array( 'global-sidebar','left-sidebar','right-sidebar','no-sidebar' );
        if( in_array( $vacation_rental_booking_input,$metabox_options ) ){

            return $vacation_rental_booking_input;

        }else{

            return '';

        }
    }

endif;

if( !function_exists( 'vacation_rental_booking_sanitize_pagination_meta' ) ) :

    // Sidebar Option Sanitize.
    function vacation_rental_booking_sanitize_pagination_meta( $vacation_rental_booking_input ){

        $vacation_rental_booking_metabox_options = array( 'Center','Right','Left');
        if( in_array( $vacation_rental_booking_input,$vacation_rental_booking_metabox_options ) ){

            return $vacation_rental_booking_input;

        }else{

            return '';

        }
    }

endif;

if( !function_exists( 'vacation_rental_booking_sanitize_menu_transform' ) ) :

    // Sidebar Option Sanitize.
    function vacation_rental_booking_sanitize_menu_transform( $vacation_rental_booking_input ){

        $vacation_rental_booking_metabox_options = array( 'capitalize','uppercase','lowercase');
        if( in_array( $vacation_rental_booking_input,$vacation_rental_booking_metabox_options ) ){

            return $vacation_rental_booking_input;

        }else{

            return '';

        }
    }

endif;

if( !function_exists( 'vacation_rental_booking_sanitize_page_content_alignment' ) ) :

    // Sidebar Option Sanitize.
    function vacation_rental_booking_sanitize_page_content_alignment( $vacation_rental_booking_input ){

        $vacation_rental_booking_metabox_options = array( 'left','center','right');
        if( in_array( $vacation_rental_booking_input,$vacation_rental_booking_metabox_options ) ){

            return $vacation_rental_booking_input;

        }else{

            return '';

        }
    }

endif;

if( !function_exists( 'vacation_rental_booking_sanitize_footer_widget_title_alignment' ) ) :

    // Footer Option Sanitize.
    function vacation_rental_booking_sanitize_footer_widget_title_alignment( $vacation_rental_booking_input ){

        $vacation_rental_booking_metabox_options = array( 'left','center','right');
        if( in_array( $vacation_rental_booking_input,$vacation_rental_booking_metabox_options ) ){

            return $vacation_rental_booking_input;

        }else{

            return '';

        }
    }

endif;

if( !function_exists( 'vacation_rental_booking_sanitize_pagination_type' ) ) :

    /**
     * Sanitize the pagination type setting.
     *
     * @param string $vacation_rental_booking_input The input value from the Customizer.
     * @return string The sanitized value.
     */
    function vacation_rental_booking_sanitize_pagination_type( $vacation_rental_booking_input ) {
        // Define valid options for the pagination type.
        $vacation_rental_booking_valid_options = array( 'numeric', 'newer_older' ); // Update valid options to include 'newer_older'

        // If the input is one of the valid options, return it. Otherwise, return the default option ('numeric').
        if ( in_array( $vacation_rental_booking_input, $vacation_rental_booking_valid_options, true ) ) {
            return $vacation_rental_booking_input;
        } else {
            // Return 'numeric' as the fallback if the input is invalid.
            return 'numeric';
        }
    }

endif;


// Sanitize the enable/disable setting for pagination
if( !function_exists('vacation_rental_booking_sanitize_enable_pagination') ) :
    function vacation_rental_booking_sanitize_enable_pagination( $vacation_rental_booking_input ) {
        return (bool) $vacation_rental_booking_input;
    }
endif;

if( !function_exists( 'vacation_rental_booking_sanitize_copyright_alignment_meta' ) ) :

    // Sidebar Option Sanitize.
    function vacation_rental_booking_sanitize_copyright_alignment_meta( $vacation_rental_booking_input ){

        $vacation_rental_booking_metabox_options = array( 'Default','Reverse','Center');
        if( in_array( $vacation_rental_booking_input,$vacation_rental_booking_metabox_options ) ){

            return $vacation_rental_booking_input;

        }else{

            return '';

        }
    }

endif;

/**
 * Sidebar Layout Function
 */
function vacation_rental_booking_get_final_sidebar_layout() {
	$vacation_rental_booking_defaults       = vacation_rental_booking_get_default_theme_options();
	$vacation_rental_booking_global_layout  = get_theme_mod('vacation_rental_booking_global_sidebar_layout', $vacation_rental_booking_defaults['vacation_rental_booking_global_sidebar_layout']);
	$vacation_rental_booking_page_layout    = get_theme_mod('vacation_rental_booking_page_sidebar_layout', $vacation_rental_booking_global_layout);
	$vacation_rental_booking_post_layout    = get_theme_mod('vacation_rental_booking_post_sidebar_layout', $vacation_rental_booking_global_layout);
	$vacation_rental_booking_meta_layout    = get_post_meta(get_the_ID(), 'vacation_rental_booking_post_sidebar_option', true);

	if (!empty($vacation_rental_booking_meta_layout) && $vacation_rental_booking_meta_layout !== 'default') {
		return $vacation_rental_booking_meta_layout;
	}
	if (is_page() || (function_exists('is_shop') && is_shop())) {
		return $vacation_rental_booking_page_layout;
	}
	if (is_single()) {
		return $vacation_rental_booking_post_layout;
	}
	return $vacation_rental_booking_global_layout;
}