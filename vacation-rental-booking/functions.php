<?php
/**
 * Vacation Rental Booking functions and definitions
 * @package Vacation Rental Booking
 */

if ( ! function_exists( 'vacation_rental_booking_after_theme_support' ) ) :

	function vacation_rental_booking_after_theme_support() {
		
		add_theme_support( 'automatic-feed-links' );

		add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
        add_theme_support('woocommerce', array(
            'gallery_thumbnail_image_width' => 300,
        ));

        load_theme_textdomain( 'vacation-rental-booking', get_template_directory() . '/languages' );

		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'ffffff',
			)
		);

		$GLOBALS['content_width'] = apply_filters( 'vacation_rental_booking_content_width', 1140 );
		
		add_theme_support( 'post-thumbnails' );

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 270,
				'width'       => 90,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		
		add_theme_support( 'title-tag' );

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
			)
		);

		add_theme_support( 'post-formats', array(
			'video',  
			'audio',  
			'gallery',
			'quote',  
			'image',  
			'link',   
			'status', 
			'aside',  
			'chat',   
		) );
		
		add_theme_support( 'align-wide' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );

		require get_template_directory() . '/inc/metabox.php';

		require get_template_directory() . '/inc/homepage-setup/homepage-setup-settings.php';

		if (! defined( 'VACATION_RENTAL_BOOKING_DOCS_PRO' ) ){
			define('VACATION_RENTAL_BOOKING_DOCS_PRO',__('https://layout.omegathemes.com/steps/vacation-rental-booking-pro/','vacation-rental-booking'));
		}
		if (! defined( 'VACATION_RENTAL_BOOKING_BUY_NOW' ) ){
			define('VACATION_RENTAL_BOOKING_BUY_NOW',__('https://www.omegathemes.com/products/vacation-rental-wordpress-theme','vacation-rental-booking'));
		}
		if (! defined( 'VACATION_RENTAL_BOOKING_SUPPORT_FREE' ) ){
			define('VACATION_RENTAL_BOOKING_SUPPORT_FREE',__('https://wordpress.org/support/theme/vacation-rental-booking/','vacation-rental-booking'));
		}
		if (! defined( 'VACATION_RENTAL_BOOKING_REVIEW_FREE' ) ){
			define('VACATION_RENTAL_BOOKING_REVIEW_FREE',__('https://wordpress.org/support/theme/vacation-rental-booking/reviews/#new-post/','vacation-rental-booking'));
		}
		if (! defined( 'VACATION_RENTAL_BOOKING_DEMO_PRO' ) ){
			define('VACATION_RENTAL_BOOKING_DEMO_PRO',__('https://layout.omegathemes.com/vacation-rental-booking/','vacation-rental-booking'));
		}
		if (! defined('VACATION_RENTAL_BOOKING_LITE_DOCS_PRO') ){
			define('VACATION_RENTAL_BOOKING_LITE_DOCS_PRO',__('https://layout.omegathemes.com/steps/vacation-rental-booking-lite/','vacation-rental-booking'));
		}
		if (! defined('VACATION_RENTAL_BOOKING_BUNDLE_BUTTON') ){
			define('VACATION_RENTAL_BOOKING_BUNDLE_BUTTON',__('https://www.omegathemes.com/products/wp-theme-bundle','vacation-rental-booking'));
		}

	}

endif;

add_action( 'after_setup_theme', 'vacation_rental_booking_after_theme_support' );

/**
 * Register and Enqueue Styles.
 */
function vacation_rental_booking_register_styles() {

	wp_enqueue_style( 'dashicons' );

    $vacation_rental_booking_theme_version = wp_get_theme()->get( 'Version' );
	$vacation_rental_booking_fonts_url = vacation_rental_booking_fonts_url();
    if( $vacation_rental_booking_fonts_url ){
    	require_once get_theme_file_path( 'lib/custom/css/wptt-webfont-loader.php' );
        wp_enqueue_style(
			'vacation-rental-booking-google-fonts',
			vacation_rental_booking_wptt_get_webfont_url( $vacation_rental_booking_fonts_url ),
			array(),
			$vacation_rental_booking_theme_version
		);
    }

    wp_enqueue_style( 'swiper', get_template_directory_uri() . '/lib/swiper/css/swiper-bundle.min.css');
    wp_enqueue_style( 'owl.carousel', get_template_directory_uri() . '/lib/custom/css/owl.carousel.min.css');
	wp_enqueue_style( 'vacation-rental-booking-style', get_stylesheet_uri(), array(), $vacation_rental_booking_theme_version );

	wp_enqueue_style( 'vacation-rental-booking-style', get_stylesheet_uri() );
	require get_parent_theme_file_path( '/custom_css.php' );
	wp_add_inline_style( 'vacation-rental-booking-style',$vacation_rental_booking_custom_css );

	$vacation_rental_booking_css = '';

	if ( get_header_image() ) :

		$vacation_rental_booking_css .=  '
			.main-header{
				background-image: url('.esc_url(get_header_image()).');
				-webkit-background-size: cover !important;
				-moz-background-size: cover !important;
				-o-background-size: cover !important;
				background-size: cover !important;
			}';

	endif;

	wp_add_inline_style( 'vacation-rental-booking-style', $vacation_rental_booking_css );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}	

	wp_enqueue_script( 'imagesloaded' );
    wp_enqueue_script( 'masonry' );
	wp_enqueue_script( 'swiper', get_template_directory_uri() . '/lib/swiper/js/swiper-bundle.min.js', array('jquery'), '', 1);
	wp_enqueue_script( 'vacation-rental-booking-custom', get_template_directory_uri() . '/lib/custom/js/theme-custom-script.js', array('jquery'), '', 1);
	wp_enqueue_script( 'owl.carousel', get_template_directory_uri() . '/lib/custom/js/owl.carousel.js', array('jquery'), '', 1);

    // Global Query
    if( is_front_page() ){

    	$vacation_rental_booking_posts_per_page = absint( get_option('posts_per_page') );
        $vacation_rental_booking_c_paged = ( get_query_var( 'page' ) ) ? absint( get_query_var( 'page' ) ) : 1;
        $vacation_rental_booking_posts_args = array(
            'posts_per_page'        => $vacation_rental_booking_posts_per_page,
            'paged'                 => $vacation_rental_booking_c_paged,
        );
        $vacation_rental_booking_posts_qry = new WP_Query( $vacation_rental_booking_posts_args );
        $vacation_rental_booking_max = $vacation_rental_booking_posts_qry->max_num_pages;

    }else{
        global $wp_query;
        $vacation_rental_booking_max = $wp_query->max_num_pages;
        $vacation_rental_booking_c_paged = ( get_query_var( 'paged' ) > 1 ) ? get_query_var( 'paged' ) : 1;
    }

    $vacation_rental_booking_default = vacation_rental_booking_get_default_theme_options();
    $vacation_rental_booking_pagination_layout = get_theme_mod( 'vacation_rental_booking_pagination_layout',$vacation_rental_booking_default['vacation_rental_booking_pagination_layout'] );
}

add_action( 'wp_enqueue_scripts', 'vacation_rental_booking_register_styles',200 );

function vacation_rental_booking_admin_enqueue_scripts_callback() {
    if ( ! did_action( 'wp_enqueue_media' ) ) {
    wp_enqueue_media();
    }
    wp_enqueue_script('vacation-rental-booking-uploaderjs', get_stylesheet_directory_uri() . '/lib/custom/js/uploader.js', array(), "1.0", true);
}
add_action( 'admin_enqueue_scripts', 'vacation_rental_booking_admin_enqueue_scripts_callback' );

/**
 * Register navigation menus uses wp_nav_menu in five places.
 */
function vacation_rental_booking_menus() {

	$vacation_rental_booking_locations = array(
		'vacation-rental-booking-primary-menu'  => esc_html__( 'Primary Menu', 'vacation-rental-booking' ),
	);

	register_nav_menus( $vacation_rental_booking_locations );
}

add_action( 'init', 'vacation_rental_booking_menus' );

add_filter('loop_shop_columns', 'vacation_rental_booking_loop_columns');
if (!function_exists('vacation_rental_booking_loop_columns')) {
	function vacation_rental_booking_loop_columns() {
		$vacation_rental_booking_columns = get_theme_mod( 'vacation_rental_booking_per_columns', 3 );
		return $vacation_rental_booking_columns;
	}
}

add_filter( 'loop_shop_per_page', 'vacation_rental_booking_per_page', 20 );
function vacation_rental_booking_per_page( $vacation_rental_booking_cols ) {
  	$vacation_rental_booking_cols = get_theme_mod( 'vacation_rental_booking_product_per_page', 9 );
	return $vacation_rental_booking_cols;
}

add_filter( 'woocommerce_output_related_products_args', 'vacation_rental_booking_products_args' );

function vacation_rental_booking_products_args( $vacation_rental_booking_args ) {

    $vacation_rental_booking_args['posts_per_page'] = get_theme_mod( 'vacation_rental_booking_custom_related_products_number', 6 );

    $vacation_rental_booking_args['columns'] = get_theme_mod( 'vacation_rental_booking_custom_related_products_number_per_row', 3 );

    return $vacation_rental_booking_args;
}

require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/classes/class-svg-icons.php';
require get_template_directory() . '/classes/class-walker-menu.php';
require get_template_directory() . '/inc/customizer/customizer.php';
require get_template_directory() . '/inc/custom-functions.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/classes/body-classes.php';
require get_template_directory() . '/inc/widgets/widgets.php';
require get_template_directory() . '/inc/pagination.php';
require get_template_directory() . '/lib/breadcrumbs/breadcrumbs.php';
require get_template_directory() . '/lib/custom/css/dynamic-style.php';

function vacation_rental_booking_remove_customize_register() {
    global $wp_customize;

    $wp_customize->remove_setting( 'display_header_text' );
    $wp_customize->remove_control( 'display_header_text' );

}

add_action( 'customize_register', 'vacation_rental_booking_remove_customize_register', 11 );

// Apply styles based on customizer settings

function vacation_rental_booking_radio_sanitize(  $vacation_rental_booking_input, $vacation_rental_booking_setting  ) {
	$vacation_rental_booking_input = sanitize_key( $vacation_rental_booking_input );
	$vacation_rental_booking_choices = $vacation_rental_booking_setting->manager->get_control( $vacation_rental_booking_setting->id )->choices;
	return ( array_key_exists( $vacation_rental_booking_input, $vacation_rental_booking_choices ) ? $vacation_rental_booking_input : $vacation_rental_booking_setting->default );
}
require get_template_directory() . '/inc/general.php';

function vacation_rental_booking_sticky_sidebar_enabled() {
    $vacation_rental_booking_sticky_sidebar = get_theme_mod('vacation_rental_booking_sticky_sidebar', true);
    
    if ($vacation_rental_booking_sticky_sidebar == false) {
        $vacation_rental_booking_custom_css = ".widget-area-wrapper { position: relative !important; }";
        wp_add_inline_style('vacation-rental-booking-style', $vacation_rental_booking_custom_css);
    }
}
add_action('wp_enqueue_scripts', 'vacation_rental_booking_sticky_sidebar_enabled');

add_filter( 'woocommerce_enable_setup_wizard', '__return_false' );

// NOTICE FUNCTION

function vacation_rental_booking_admin_notice() { 
    global $pagenow;
    $theme_args = wp_get_theme();
    $meta = get_option( 'vacation_rental_booking_admin_notice' );
    $name = $theme_args->get( 'Name' );
    $current_screen = get_current_screen();

    if ( ! $meta ) {
        if ( is_network_admin() ) {
            return;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        if ( $current_screen->base != 'appearance_page_vacationrentalbooking-wizard' ) {
            ?>
            <div class="notice notice-success notice-content">
                <h2><?php esc_html_e('Welcome! Thank you for choosing Vacation Rental Booking. Let’s Set Up Your Website!', 'vacation-rental-booking') ?> </h2>
                <p><?php esc_html_e('Before you dive into customization, let’s go through a quick setup process to ensure everything runs smoothly. Click below to start setting up your website in minutes!', 'vacation-rental-booking') ?> </p>
                <div class="info-link">
                    <a href="<?php echo esc_url( admin_url( 'themes.php?page=vacationrentalbooking-wizard' ) ); ?>"><?php esc_html_e('Get Started with Vacation Rental Booking', 'vacation-rental-booking'); ?></a>
                </div>
                <p class="dismiss-link"><strong><a href="?vacation_rental_booking_admin_notice=1"><?php esc_html_e( 'Dismiss', 'vacation-rental-booking' ); ?></a></strong></p>
            </div>
            <?php
        }
    }
}
add_action( 'admin_notices', 'vacation_rental_booking_admin_notice' );

if ( ! function_exists( 'vacation_rental_booking_update_admin_notice' ) ) :
/**
 * Updating admin notice on dismiss
 */
function vacation_rental_booking_update_admin_notice() {
    if ( isset( $_GET['vacation_rental_booking_admin_notice'] ) && $_GET['vacation_rental_booking_admin_notice'] == '1' ) {
        update_option( 'vacation_rental_booking_admin_notice', true );
    }
}
endif;
add_action( 'admin_init', 'vacation_rental_booking_update_admin_notice' );

// After Switch theme function
add_action( 'after_switch_theme', 'vacation_rental_booking_getstart_setup_options' );
function vacation_rental_booking_getstart_setup_options() {
    update_option( 'vacation_rental_booking_admin_notice', false );
}