<?php
/**
 * Custom Functions
 * @package Vacation Rental Booking
 * @since 1.0.0
 */

if( !function_exists('vacation_rental_booking_site_logo') ):

    /**
     * Logo & Description
     */
    /**
     * Displays the site logo, either text or image.
     *
     * @param array $vacation_rental_booking_args Arguments for displaying the site logo either as an image or text.
     * @param boolean $vacation_rental_booking_echo Echo or return the HTML.
     *
     * @return string $vacation_rental_booking_html Compiled HTML based on our arguments.
     */
    function vacation_rental_booking_site_logo( $vacation_rental_booking_args = array(), $vacation_rental_booking_echo = true ){
        $vacation_rental_booking_logo = get_custom_logo();
        $vacation_rental_booking_site_title = get_bloginfo('name');
        $vacation_rental_booking_contents = '';
        $vacation_rental_booking_classname = '';
        $vacation_rental_booking_defaults = array(
            'logo' => '%1$s<span class="screen-reader-text">%2$s</span>',
            'logo_class' => 'site-logo site-branding',
            'title' => '<a href="%1$s" class="custom-logo-name">%2$s</a>',
            'title_class' => 'site-title',
            'home_wrap' => '<h1 class="%1$s">%2$s</h1>',
            'single_wrap' => '<div class="%1$s">%2$s</div>',
            'condition' => (is_front_page() || is_home()) && !is_page(),
        );
        $vacation_rental_booking_args = wp_parse_args($vacation_rental_booking_args, $vacation_rental_booking_defaults);
        /**
         * Filters the arguments for `vacation_rental_booking_site_logo()`.
         *
         * @param array $vacation_rental_booking_args Parsed arguments.
         * @param array $vacation_rental_booking_defaults Function's default arguments.
         */
        $vacation_rental_booking_args = apply_filters('vacation_rental_booking_site_logo_args', $vacation_rental_booking_args, $vacation_rental_booking_defaults);
        if ( has_custom_logo() ) {
            $vacation_rental_booking_contents = sprintf($vacation_rental_booking_args['logo'], $vacation_rental_booking_logo, esc_html($vacation_rental_booking_site_title));
            $vacation_rental_booking_contents .= sprintf($vacation_rental_booking_args['title'], esc_url( get_home_url(null, '/') ), esc_html($vacation_rental_booking_site_title));
            $vacation_rental_booking_classname = $vacation_rental_booking_args['logo_class'];
        } else {
            $vacation_rental_booking_contents = sprintf($vacation_rental_booking_args['title'], esc_url( get_home_url(null, '/') ), esc_html($vacation_rental_booking_site_title));
            $vacation_rental_booking_classname = $vacation_rental_booking_args['title_class'];
        }
        $wrap = $vacation_rental_booking_args['condition'] ? 'home_wrap' : 'single_wrap';
        // $wrap = 'home_wrap';
        $vacation_rental_booking_html = sprintf($vacation_rental_booking_args[$wrap], $vacation_rental_booking_classname, $vacation_rental_booking_contents);
        /**
         * Filters the arguments for `vacation_rental_booking_site_logo()`.
         *
         * @param string $vacation_rental_booking_html Compiled html based on our arguments.
         * @param array $vacation_rental_booking_args Parsed arguments.
         * @param string $vacation_rental_booking_classname Class name based on current view, home or single.
         * @param string $vacation_rental_booking_contents HTML for site title or logo.
         */
        $vacation_rental_booking_html = apply_filters('vacation_rental_booking_site_logo', $vacation_rental_booking_html, $vacation_rental_booking_args, $vacation_rental_booking_classname, $vacation_rental_booking_contents);
        if (!$vacation_rental_booking_echo) {
            return $vacation_rental_booking_html;
        }
        echo $vacation_rental_booking_html; //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

    }

endif;

if( !function_exists('vacation_rental_booking_site_description') ):

    /**
     * Displays the site description.
     *
     * @param boolean $vacation_rental_booking_echo Echo or return the html.
     *
     * @return string $vacation_rental_booking_html The HTML to display.
     */
    function vacation_rental_booking_site_description($vacation_rental_booking_echo = true){

        if ( get_theme_mod('vacation_rental_booking_display_header_text', false) == true ) :
        $vacation_rental_booking_description = get_bloginfo('description');
        if (!$vacation_rental_booking_description) {
            return;
        }
        $vacation_rental_booking_wrapper = '<div class="site-description"><span>%s</span></div><!-- .site-description -->';
        $vacation_rental_booking_html = sprintf($vacation_rental_booking_wrapper, esc_html($vacation_rental_booking_description));
        /**
         * Filters the html for the site description.
         *
         * @param string $vacation_rental_booking_html The HTML to display.
         * @param string $vacation_rental_booking_description Site description via `bloginfo()`.
         * @param string $vacation_rental_booking_wrapper The format used in case you want to reuse it in a `sprintf()`.
         * @since 1.0.0
         *
         */
        $vacation_rental_booking_html = apply_filters('vacation_rental_booking_site_description', $vacation_rental_booking_html, $vacation_rental_booking_description, $vacation_rental_booking_wrapper);
        if (!$vacation_rental_booking_echo) {
            return $vacation_rental_booking_html;
        }
        echo $vacation_rental_booking_html; //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        endif;
    }

endif;

if( !function_exists('vacation_rental_booking_posted_on') ):

    /**
     * Prints HTML with meta information for the current post-date/time.
     */
    function vacation_rental_booking_posted_on( $vacation_rental_booking_icon = true, $vacation_rental_booking_animation_class = '' ){

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        $vacation_rental_booking_post_date = absint( get_theme_mod( 'vacation_rental_booking_post_date',$vacation_rental_booking_default['vacation_rental_booking_post_date'] ) );

        if( $vacation_rental_booking_post_date ){

            $vacation_rental_booking_time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
            if (get_the_time('U') !== get_the_modified_time('U')) {
                $vacation_rental_booking_time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
            }

            $vacation_rental_booking_time_string = sprintf($vacation_rental_booking_time_string,
                esc_attr(get_the_date(DATE_W3C)),
                esc_html(get_the_date()),
                esc_attr(get_the_modified_date(DATE_W3C)),
                esc_html(get_the_modified_date())
            );

            $vacation_rental_booking_year = get_the_date('Y');
            $vacation_rental_booking_month = get_the_date('m');
            $vacation_rental_booking_day = get_the_date('d');
            $vacation_rental_booking_link = get_day_link($vacation_rental_booking_year, $vacation_rental_booking_month, $vacation_rental_booking_day);

            $vacation_rental_booking_posted_on = '<a href="' . esc_url($vacation_rental_booking_link) . '" rel="bookmark">' . $vacation_rental_booking_time_string . '</a>';

            echo '<div class="entry-meta-item entry-meta-date">';
            echo '<div class="entry-meta-wrapper '.esc_attr( $vacation_rental_booking_animation_class ).'">';

            if( $vacation_rental_booking_icon ){

                echo '<span class="entry-meta-icon calendar-icon"> ';
                vacation_rental_booking_the_theme_svg('calendar');
                echo '</span>';

            }

            echo '<span class="posted-on">' . $vacation_rental_booking_posted_on . '</span>'; // WPCS: XSS OK.
            echo '</div>';
            echo '</div>';

        }

    }

endif;

if( !function_exists('vacation_rental_booking_posted_by') ) :

    /**
     * Prints HTML with meta information for the current author.
     */
    function vacation_rental_booking_posted_by( $vacation_rental_booking_icon = true, $vacation_rental_booking_animation_class = '' ){   

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        $vacation_rental_booking_post_author = absint( get_theme_mod( 'vacation_rental_booking_post_author',$vacation_rental_booking_default['vacation_rental_booking_post_author'] ) );

        if( $vacation_rental_booking_post_author ){

            echo '<div class="entry-meta-item entry-meta-author">';
            echo '<div class="entry-meta-wrapper '.esc_attr( $vacation_rental_booking_animation_class ).'">';

            if( $vacation_rental_booking_icon ){
            
                echo '<span class="entry-meta-icon author-icon"> ';
                vacation_rental_booking_the_theme_svg('user');
                echo '</span>';
                
            }

            $vacation_rental_booking_byline = '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta('ID') ) ) . '">' . esc_html(get_the_author()) . '</a></span>';
            echo '<span class="byline"> ' . $vacation_rental_booking_byline . '</span>'; // WPCS: XSS OK.
            echo '</div>';
            echo '</div>';

        }

    }

endif;


if( !function_exists('vacation_rental_booking_posted_by_avatar') ) :

    /**
     * Prints HTML with meta information for the current author.
     */
    function vacation_rental_booking_posted_by_avatar( $date = false ){

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        $vacation_rental_booking_post_author = absint( get_theme_mod( 'vacation_rental_booking_post_author',$vacation_rental_booking_default['vacation_rental_booking_post_author'] ) );

        if( $vacation_rental_booking_post_author ){



            echo '<div class="entry-meta-left">';
            echo '<div class="entry-meta-item entry-meta-avatar">';
            echo wp_kses_post( get_avatar( get_the_author_meta( 'ID' ) ) );
            echo '</div>';
            echo '</div>';

            echo '<div class="entry-meta-right">';

            $vacation_rental_booking_byline = '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta('ID') ) ) . '">' . esc_html(get_the_author()) . '</a></span>';

            echo '<div class="entry-meta-item entry-meta-byline"> ' . $vacation_rental_booking_byline . '</div>';

            if( $date ){
                vacation_rental_booking_posted_on($vacation_rental_booking_icon = false);
            }
            echo '</div>';

        }

    }

endif;

if( !function_exists('vacation_rental_booking_entry_footer') ):

    /**
     * Prints HTML with meta information for the categories, tags and comments.
     */
    function vacation_rental_booking_entry_footer( $vacation_rental_booking_cats = true, $vacation_rental_booking_tags = true, $vacation_rental_booking_edits = true){   

        $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
        $vacation_rental_booking_post_category = absint( get_theme_mod( 'vacation_rental_booking_post_category',$vacation_rental_booking_default['vacation_rental_booking_post_category'] ) );
        $vacation_rental_booking_post_tags = absint( get_theme_mod( 'vacation_rental_booking_post_tags',$vacation_rental_booking_default['vacation_rental_booking_post_tags'] ) );

        // Hide category and tag text for pages.
        if ('post' === get_post_type()) {

            if( $vacation_rental_booking_cats && $vacation_rental_booking_post_category ){

                /* translators: used between list items, there is a space after the comma */
                $vacation_rental_booking_categories = get_the_category();
                if ($vacation_rental_booking_categories) {
                    echo '<div class="entry-meta-item entry-meta-categories">';
                    echo '<div class="entry-meta-wrapper">';
                
                    /* translators: 1: list of categories. */
                    echo '<span class="cat-links">';
                    foreach( $vacation_rental_booking_categories as $vacation_rental_booking_category ){

                        $vacation_rental_booking_cat_name = $vacation_rental_booking_category->name;
                        $vacation_rental_booking_cat_slug = $vacation_rental_booking_category->slug;
                        $vacation_rental_booking_cat_url = get_category_link( $vacation_rental_booking_category->term_id );
                        ?>

                        <a class="twp_cat_<?php echo esc_attr( $vacation_rental_booking_cat_slug ); ?>" href="<?php echo esc_url( $vacation_rental_booking_cat_url ); ?>" rel="category tag"><?php echo esc_html( $vacation_rental_booking_cat_name ); ?></a>

                    <?php }
                    echo '</span>'; // WPCS: XSS OK.
                    echo '</div>';
                    echo '</div>';
                }

            }

            if( $vacation_rental_booking_tags && $vacation_rental_booking_post_tags ){
                /* translators: used between list items, there is a space after the comma */
                $vacation_rental_booking_tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'vacation-rental-booking'));
                if( $vacation_rental_booking_tags_list ){

                    echo '<div class="entry-meta-item entry-meta-tags">';
                    echo '<div class="entry-meta-wrapper">';

                    /* translators: 1: list of tags. */
                    echo '<span class="tags-links">';
                    echo wp_kses_post($vacation_rental_booking_tags_list) . '</span>'; // WPCS: XSS OK.
                    echo '</div>';
                    echo '</div>';

                }

            }

            if( $vacation_rental_booking_edits ){

                edit_post_link(
                    sprintf(
                        wp_kses(
                        /* translators: %s: Name of current post. Only visible to screen readers */
                            __('Edit <span class="screen-reader-text">%s</span>', 'vacation-rental-booking'),
                            array(
                                'span' => array(
                                    'class' => array(),
                                ),
                            )
                        ),
                        get_the_title()
                    ),
                    '<span class="edit-link">',
                    '</span>'
                );
            }

        }
    }

endif;

if ( ! function_exists( 'vacation_rental_booking_post_thumbnail' ) ) :

    /**
     * Displays an optional post thumbnail.
     *
     * Shows background style image with height class on archive/search/front,
     * and a normal inline image on single post/page views.
     */
    function vacation_rental_booking_post_thumbnail( $vacation_rental_booking_image_size = 'medium' ) {

        if ( post_password_required() || is_attachment() ) {
            return;
        }

        // Fallback image path
        $vacation_rental_booking_default_image = get_template_directory_uri() . '/assets/images/post-img.png';

        // Image size → height class map
        $vacation_rental_booking_size_class_map = array(
            'full'      => 'data-bg-large',
            'large'     => 'data-bg-big',
            'medium'    => 'data-bg-medium',
            'small'     => 'data-bg-small',
            'xsmall'    => 'data-bg-xsmall',
            'thumbnail' => 'data-bg-thumbnail',
        );

        $vacation_rental_booking_class = isset( $vacation_rental_booking_size_class_map[ $vacation_rental_booking_image_size ] )
            ? $vacation_rental_booking_size_class_map[ $vacation_rental_booking_image_size ]
            : 'data-bg-medium';

        if ( is_singular() ) {
            the_post_thumbnail();
        } else {
            // 🔵 On archives → use background image style
            $vacation_rental_booking_image = has_post_thumbnail()
                ? wp_get_attachment_image_src( get_post_thumbnail_id(), $vacation_rental_booking_image_size )
                : array( $vacation_rental_booking_default_image );

            $vacation_rental_booking_bg_image = isset( $vacation_rental_booking_image[0] ) ? $vacation_rental_booking_image[0] : $vacation_rental_booking_default_image;
            ?>
            <div class="post-thumbnail data-bg <?php echo esc_attr( $vacation_rental_booking_class ); ?>"
                 data-background="<?php echo esc_url( $vacation_rental_booking_bg_image ); ?>">
                <a href="<?php the_permalink(); ?>" class="theme-image-responsive" tabindex="0"></a>
            </div>
            <?php
        }
    }

endif;

if( !function_exists('vacation_rental_booking_is_comment_by_post_author') ):

    /**
     * Comments
     */
    /**
     * Check if the specified comment is written by the author of the post commented on.
     *
     * @param object $vacation_rental_booking_comment Comment data.
     *
     * @return bool
     */
    function vacation_rental_booking_is_comment_by_post_author($vacation_rental_booking_comment = null){

        if (is_object($vacation_rental_booking_comment) && $vacation_rental_booking_comment->user_id > 0) {
            $vacation_rental_booking_user = get_userdata($vacation_rental_booking_comment->user_id);
            $post = get_post($vacation_rental_booking_comment->comment_post_ID);
            if (!empty($vacation_rental_booking_user) && !empty($post)) {
                return $vacation_rental_booking_comment->user_id === $post->post_author;
            }
        }
        return false;
    }

endif;

if( !function_exists('vacation_rental_booking_breadcrumb') ) :

    /**
     * Vacation Rental Booking Breadcrumb
     */
    function vacation_rental_booking_breadcrumb($vacation_rental_booking_comment = null){

        echo '<div class="entry-breadcrumb">';
        vacation_rental_booking_breadcrumb_trail();
        echo '</div>';

    }

endif;