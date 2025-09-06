<?php
/**
 * Accommodation Rental Theme Customizer
 *
 * @package Accommodation Rental
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */

function accommodation_rental_custom_controls() {
	load_template( trailingslashit( get_template_directory() ) . '/inc/custom-controls.php' );
}
add_action( 'customize_register', 'accommodation_rental_custom_controls' );

function accommodation_rental_customize_register( $wp_customize ) {

	load_template( trailingslashit( get_template_directory() ) . '/inc/icon-picker.php' );

	$wp_customize->get_setting( 'blogname' )->transport = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'blogname', array(
		'selector' => '.logo .site-title a',
	 	'render_callback' => 'accommodation_rental_Customize_partial_blogname',
	));

	$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
		'selector' => 'p.site-description',
		'render_callback' => 'accommodation_rental_Customize_partial_blogdescription',
	));

	// add home page setting pannel
	$wp_customize->add_panel( 'accommodation_rental_panel_id', array(
		'capability' => 'edit_theme_options',
		'theme_supports' => '',
		'title' => esc_html__( 'Homepage Settings', 'accommodation-rental' ),
		'priority' => 10,
	));

 	// Header Background color
	$wp_customize->add_setting('accommodation_rental_header_background_color', array(
		'default'           => '#fff',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_header_background_color', array(
		'label'    => __('Header Background Color', 'accommodation-rental'),
		'section'  => 'header_image',
	)));

	$wp_customize->add_setting('accommodation_rental_header_img_position',array(
	  'default' => 'center top',
	  'transport' => 'refresh',
	  'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_header_img_position',array(
		'type' => 'select',
		'label' => __('Header Image Position','accommodation-rental'),
		'section' => 'header_image',
		'choices' 	=> array(
			'left top' 		=> esc_html__( 'Top Left', 'accommodation-rental' ),
			'center top'   => esc_html__( 'Top', 'accommodation-rental' ),
			'right top'   => esc_html__( 'Top Right', 'accommodation-rental' ),
			'left center'   => esc_html__( 'Left', 'accommodation-rental' ),
			'center center'   => esc_html__( 'Center', 'accommodation-rental' ),
			'right center'   => esc_html__( 'Right', 'accommodation-rental' ),
			'left bottom'   => esc_html__( 'Bottom Left', 'accommodation-rental' ),
			'center bottom'   => esc_html__( 'Bottom', 'accommodation-rental' ),
			'right bottom'   => esc_html__( 'Bottom Right', 'accommodation-rental' ),
		),
	));

	//Menus Settings
	$wp_customize->add_section( 'accommodation_rental_menu_section' , array(
    	'title' => __( 'Menus Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_panel_id'
	) );

	$wp_customize->add_setting('accommodation_rental_navigation_menu_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_navigation_menu_font_size',array(
		'label'	=> __('Menus Font Size','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_menu_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_navigation_menu_font_weight',array(
        'default' => 500,
        'transport' => 'refresh',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_navigation_menu_font_weight',array(
        'type' => 'select',
        'label' => __('Menus Font Weight','accommodation-rental'),
        'section' => 'accommodation_rental_menu_section',
        'choices' => array(
        	'100' => __('100','accommodation-rental'),
            '200' => __('200','accommodation-rental'),
            '300' => __('300','accommodation-rental'),
            '400' => __('400','accommodation-rental'),
            '500' => __('500','accommodation-rental'),
            '600' => __('600','accommodation-rental'),
            '700' => __('700','accommodation-rental'),
            '800' => __('800','accommodation-rental'),
            '900' => __('900','accommodation-rental'),
        ),
	) );

	// text trasform
	$wp_customize->add_setting('accommodation_rental_menu_text_transform',array(
		'default'=> 'Capitalize',
		'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_menu_text_transform',array(
		'type' => 'radio',
		'label'	=> __('Menu Text Transform','accommodation-rental'),
		'choices' => array(
            'Uppercase' => __('Uppercase','accommodation-rental'),
            'Capitalize' => __('Capitalize','accommodation-rental'),
            'Lowercase' => __('Lowercase','accommodation-rental'),
        ),
		'section'=> 'accommodation_rental_menu_section',
	));

	$wp_customize->add_setting('accommodation_rental_menus_item_style',array(
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_menus_item_style',array(
        'type' => 'select',
        'section' => 'accommodation_rental_menu_section',
		'label' => __('Menu Item Hover Style','accommodation-rental'),
		'choices' => array(
            'None' => __('None','accommodation-rental'),
            'Zoom In' => __('Zoom In','accommodation-rental'),
        ),
	) );

	$wp_customize->add_setting('accommodation_rental_header_menus_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_header_menus_color', array(
		'label'    => __('Menus Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_menu_section',
	)));

	$wp_customize->add_setting('accommodation_rental_header_menus_hover_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_header_menus_hover_color', array(
		'label'    => __('Menus Hover Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_menu_section',
	)));

	$wp_customize->add_setting('accommodation_rental_header_submenus_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_header_submenus_color', array(
		'label'    => __('Sub Menus Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_menu_section',
	)));

	$wp_customize->add_setting('accommodation_rental_header_submenus_hover_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_header_submenus_hover_color', array(
		'label'    => __('Sub Menus Hover Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_menu_section',
	)));

	//Topbar
	$wp_customize->add_section('accommodation_rental_header_section' , array(
  		'title' => __( 'Topbar Section', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_panel_id'
	) );

  //Sticky Header
	$wp_customize->add_setting( 'accommodation_rental_sticky_header',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_sticky_header',array(
      'label' => esc_html__( 'Sticky Header','accommodation-rental' ),
      'section' => 'accommodation_rental_header_section'
  )));

  $wp_customize->add_setting('accommodation_rental_sticky_header_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_sticky_header_padding',array(
		'label'	=> __('Sticky Header Padding','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_header_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_header_search',array(
  	'default' => 1,
    	'transport' => 'refresh',
    	'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_header_search',array(
  	'label' => esc_html__( 'Show / Hide Search','accommodation-rental' ),
  	'section' => 'accommodation_rental_header_section'
  )));

 	$wp_customize->add_setting('accommodation_rental_openicon_icon',array(
		'default'	=> 'fas fa-search',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new accommodation_rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_openicon_icon',array(
		'label'	=> __('Add Search Open Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_header_section',
		'setting'	=> 'accommodation_rental_openicon_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('accommodation_rental_closeicon_icon',array(
		'default'	=> 'fa fa-window-close',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new accommodation_rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_closeicon_icon',array(
		'label'	=> __('Add Search Close Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_header_section',
		'setting'	=> 'accommodation_rental_closeicon_icon',
		'type'		=> 'icon'
	)));


	//Slider
	$wp_customize->add_section( 'accommodation_rental_slidersettings' , array(
  	'title'      => __( 'Slider Settings', 'accommodation-rental' ),
  	'description' => __('Free theme has 3 slides options, For unlimited slides and more options </br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/accommodation-wordpress-theme">GET PRO</a>','accommodation-rental'),
		'panel' => 'accommodation_rental_panel_id'
	) );

	$wp_customize->add_setting( 'accommodation_rental_slider_hide_show',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_slider_hide_show',array(
    'label' => esc_html__( 'Show / Hide Slider','accommodation-rental' ),
    'section' => 'accommodation_rental_slidersettings'
  )));

	$wp_customize->add_setting('accommodation_rental_slider_type',array(
    'default' => 'Default slider',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	) );
	$wp_customize->add_control('accommodation_rental_slider_type', array(
    'type' => 'select',
    'label' => __('Slider Type','accommodation-rental'),
    'section' => 'accommodation_rental_slidersettings',
    'choices' => array(
        'Default slider' => __('Default slider','accommodation-rental'),
        'Advance slider' => __('Advance slider','accommodation-rental'),
      ),
	));

	$wp_customize->add_setting('accommodation_rental_advance_slider_shortcode',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_advance_slider_shortcode',array(
		'label'	=> __('Add Slider Shortcode','accommodation-rental'),
		'section'=> 'accommodation_rental_slidersettings',
		'type'=> 'text',
		'active_callback' => 'accommodation_rental_advance_slider'
	));

 	$wp_customize->add_setting( 'accommodation_rental_slider_form_hide_show_text',array(
    'default' => 0,
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_slider_form_hide_show_text',array(
    'label' => esc_html__( 'Show / Hide Slider Form','accommodation-rental' ),
      'section' => 'accommodation_rental_slidersettings',
      'active_callback' => 'accommodation_rental_default_slider'
  )));

 	$wp_customize->add_setting('accommodation_rental_advance_slider_form_shortcode',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_advance_slider_form_shortcode',array(
		'label'	=> __('Add Slider Shortcode','accommodation-rental'),
		'section'=> 'accommodation_rental_slidersettings',
		'type'=> 'text',
		'active_callback' => 'accommodation_rental_default_slider'
	));

	$wp_customize->add_setting( 'accommodation_rental_small_slider_text', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'accommodation_rental_small_slider_text', array(
		'label'    => __( 'Add Slider Small Text', 'accommodation-rental' ),
		'input_attrs' => array(
            'placeholder' => __( 'Relax & Enjoy', 'accommodation-rental' ),
        ),
		'section'  => 'accommodation_rental_slidersettings',
		'type'     => 'text',
		'active_callback' => 'accommodation_rental_default_slider'
	) );

	$wp_customize->add_setting('accommodation_rental_slider_button_text',array(
		'default'=> 'Book Your Stay',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_slider_button_text',array(
		'label'	=> __('Add Slider Button Text','accommodation-rental'),
		'input_attrs' => array(
    'placeholder' => __( 'Book Your Stay', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_slidersettings',
		'type'=> 'text',
	));

	$wp_customize->add_setting('accommodation_rental_top_button_url',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('accommodation_rental_top_button_url',array(
		'label'	=> __('Add Button URL','accommodation-rental'),
		'section'	=> 'accommodation_rental_slidersettings',
		'setting'	=> 'accommodation_rental_top_button_url',
		'type'	=> 'url',
	));

	$categories = get_categories();
		$cat_posts = array();
			$i = 0;
			$cat_posts[]='Select';
		foreach($categories as $category){
			if($i==0){
			$default = $category->slug;
			$i++;
		}
		$cat_posts[$category->slug] = $category->name;
	}

	$wp_customize->add_setting('accommodation_rental_category',array(
		'default'	=> 'select',
		'sanitize_callback' => 'accommodation_rental_sanitize_choices',
	));
	$wp_customize->add_control('accommodation_rental_category',array(
		'type'    => 'select',
		'choices' => $cat_posts,
		'label' => __('Select Category to display','accommodation-rental'),
		'section' => 'accommodation_rental_slidersettings',
		'active_callback' => 'accommodation_rental_default_slider'
	));

	//content layout
	$wp_customize->add_setting('accommodation_rental_slider_content_option',array(
    'default' => 'Left',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control(new accommodation_rental_Image_Radio_Control($wp_customize, 'accommodation_rental_slider_content_option', array(
    'type' => 'select',
    'label' => esc_html__('Slider Content Layouts','accommodation-rental'),
    'section' => 'accommodation_rental_slidersettings',
    'choices' => array(
        'Left' => esc_url(get_template_directory_uri()).'/assets/images/slider-content1.png',
        'Center' => esc_url(get_template_directory_uri()).'/assets/images/slider-content2.png',
        'Right' => esc_url(get_template_directory_uri()).'/assets/images/slider-content3.png',
	),'active_callback' => 'accommodation_rental_default_slider'
    )));

  //Slider content padding
  $wp_customize->add_setting('accommodation_rental_slider_content_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_slider_content_padding_top_bottom',array(
		'label'	=> __('Slider Content Padding Top Bottom','accommodation-rental'),
		'description'	=> __('Enter a value in %. Example:20%','accommodation-rental'),
		'input_attrs' => array(
	          'placeholder' => __( '50%', 'accommodation-rental' ),
	      ),
		'section'=> 'accommodation_rental_slidersettings',
		'type'=> 'text',
		'active_callback' => 'accommodation_rental_default_slider'
	));

	$wp_customize->add_setting('accommodation_rental_slider_content_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_slider_content_padding_left_right',array(
		'label'	=> __('Slider Content Padding Left Right','accommodation-rental'),
		'description'	=> __('Enter a value in %. Example:20%','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '50%', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_slidersettings',
		'type'=> 'text',
		'active_callback' => 'accommodation_rental_default_slider'
	));

  	//Slider excerpt
	$wp_customize->add_setting( 'accommodation_rental_slider_excerpt_number', array(
		'default'              => 30,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_slider_excerpt_number', array(
		'label'       => esc_html__( 'Slider Excerpt length','accommodation-rental' ),
		'section'     => 'accommodation_rental_slidersettings',
		'type'        => 'range',
		'settings'    => 'accommodation_rental_slider_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),'active_callback' => 'accommodation_rental_default_slider'
	) );

	//Opacity
	$wp_customize->add_setting('accommodation_rental_slider_opacity_color',array(
      'default'              => 0.5,
      'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));

	$wp_customize->add_control( 'accommodation_rental_slider_opacity_color', array(
		'label'       => esc_html__( 'Slider Image Opacity','accommodation-rental' ),
		'section'     => 'accommodation_rental_slidersettings',
		'type'        => 'select',
		'settings'    => 'accommodation_rental_slider_opacity_color',
		'choices' => array(
	      '0' =>  esc_attr( __('0','accommodation-rental')),
	      '0.1' =>  esc_attr( __('0.1','accommodation-rental')),
	      '0.2' =>  esc_attr( __('0.2','accommodation-rental')),
	      '0.3' =>  esc_attr( __('0.3','accommodation-rental')),
	      '0.4' =>  esc_attr( __('0.4','accommodation-rental')),
	      '0.5' =>  esc_attr( __('0.5','accommodation-rental')),
	      '0.6' =>  esc_attr( __('0.6','accommodation-rental')),
	      '0.7' =>  esc_attr( __('0.7','accommodation-rental')),
	      '0.8' =>  esc_attr( __('0.8','accommodation-rental')),
	      '0.9' =>  esc_attr( __('0.9','accommodation-rental'))
	),'active_callback' => 'accommodation_rental_default_slider'
	));

	$wp_customize->add_setting( 'accommodation_rental_slider_image_overlay',array(
    	'default' => '#000',
    	'transport' => 'refresh',
    	'sanitize_callback' => 'accommodation_rental_switch_sanitization'
   ));
   $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_slider_image_overlay',array(
  	'label' => esc_html__( 'Show / Hide Slider Image Overlay','accommodation-rental' ),
  	'section' => 'accommodation_rental_slidersettings',
  	'active_callback' => 'accommodation_rental_default_slider'
   )));

   $wp_customize->add_setting('accommodation_rental_slider_image_overlay_color', array(
		'default'           => 1,
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_slider_image_overlay_color', array(
		'label'    => __('Slider Image Overlay Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_slidersettings',
		'active_callback' => 'accommodation_rental_default_slider'
	)));

	//feature Section
	$wp_customize->add_section('accommodation_rental_feature_section', array(
		'title'       => __('Feature Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_feature_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_feature_text',array(
		'description' => __('<p>1. More options for feature section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for feature section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_feature_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_feature_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_feature_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_feature_section',
		'type'=> 'hidden'
	));

	//About Section
	$wp_customize->add_section('accommodation_rental_about_section', array(
		'title'       => __('About Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_about_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_about_text',array(
		'description' => __('<p>1. More options for about section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for about section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_about_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_about_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_about_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_about_section',
		'type'=> 'hidden'
	));

	//  Featured Villa Section
	$wp_customize->add_section('accommodation_rental_house_villa_section',array(
		'title'	=> __('Featured Villa Section','accommodation-rental'),
		'description' => __('For more options of the featured villa section </br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/accommodation-wordpress-theme">GET PRO</a>','accommodation-rental'),
		'panel' => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting( 'accommodation_rental_house_villa_small_title', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'accommodation_rental_house_villa_small_title', array(
		'label'    => __( 'Add Section Small Text', 'accommodation-rental' ),
		'section'  => 'accommodation_rental_house_villa_section',
		'type'     => 'text'
	) );

	$wp_customize->add_setting( 'accommodation_rental_house_villa_heading', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_text_field'
	) );
	$wp_customize->add_control( 'accommodation_rental_house_villa_heading', array(
		'label'    => __( 'Add Section Heading', 'accommodation-rental' ),
		'input_attrs' => array(
            'placeholder' => __( 'We Believe In Giving You The Best Comfort Ever', 'accommodation-rental' ),
        ),
		'section'  => 'accommodation_rental_house_villa_section',
		'type'     => 'text'
	) );

   	$wp_customize->add_setting('accommodation_rental_advance_featured_villa_shortcode',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_advance_featured_villa_shortcode',array(
		'label'	=> __('Add Featured Villa Shortcode','accommodation-rental'),
		'section'=> 'accommodation_rental_house_villa_section',
		'type'=> 'text'
	));

	//amazing deal Section
	$wp_customize->add_section('accommodation_rental_amazing_deal_section', array(
		'title'       => __('Amazing Deal Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_amazing_deal_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_amazing_deal_text',array(
		'description' => __('<p>1. More options for amazing deal section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for amazing deal section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_amazing_deal_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_amazing_deal_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_amazing_deal_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_amazing_deal_section',
		'type'=> 'hidden'
	));

	//destination Section
	$wp_customize->add_section('accommodation_rental_destination_section', array(
		'title'       => __('Destination Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_destination_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_destination_text',array(
		'description' => __('<p>1. More options for destination section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for destination section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_destination_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_destination_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_destination_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_destination_section',
		'type'=> 'hidden'
	));

	//our facilities Section
	$wp_customize->add_section('accommodation_rental_our_facilities_section', array(
		'title'       => __('Our Facilities Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_our_facilities_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_our facilities_text',array(
		'description' => __('<p>1. More options for our facilities section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for our facilities section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_our_facilities_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_our_facilities_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_our_facilities_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_our_facilities_section',
		'type'=> 'hidden'
	));

	//why choose Section
	$wp_customize->add_section('accommodation_rental_why_choose_section', array(
		'title'       => __('Why Choose Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_why_choose_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_why_choose_text',array(
		'description' => __('<p>1. More options for why choose section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for why choose section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_why_choose_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_why_choose_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_why_choose_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_why_choose_section',
		'type'=> 'hidden'
	));


	//testimonials Section
	$wp_customize->add_section('accommodation_rental_testimonials_section', array(
		'title'       => __('Testimonials Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_testimonials_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_testimonials_text',array(
		'description' => __('<p>1. More options for testimonials section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for testimonials section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_testimonials_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_testimonials_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_testimonials_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_testimonials_section',
		'type'=> 'hidden'
	));

	//team Section
	$wp_customize->add_section('accommodation_rental_team_section', array(
		'title'       => __('Team Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_team_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_team_text',array(
		'description' => __('<p>1. More options for team section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for team section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_team_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_team_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_team_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_team_section',
		'type'=> 'hidden'
	));

	//our blog Section
	$wp_customize->add_section('accommodation_rental_our_blog_section', array(
		'title'       => __('Our Blog Section', 'accommodation-rental'),
		'description' => __('<p class="premium-opt">Premium Theme Features</p>','accommodation-rental'),
		'priority'    => null,
		'panel'       => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting('accommodation_rental_our_blog_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_our_blog_text',array(
		'description' => __('<p>1. More options for our blog section.</p>
			<p>2. Unlimited images options.</p>
			<p>3. Color options for our blog section.</p>','accommodation-rental'),
		'section'=> 'accommodation_rental_our_blog_section',
		'type'=> 'hidden'
	));

	$wp_customize->add_setting('accommodation_rental_our_blog_btn',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_our_blog_btn',array(
		'description' => "<a class='go-pro' target='_blank' href='https://www.vwthemes.com/products/accommodation-wordpress-theme'>More Info</a>",
		'section'=> 'accommodation_rental_our_blog_section',
		'type'=> 'hidden'
	));

	//Footer Text
	$wp_customize->add_section('accommodation_rental_footer',array(
		'title'	=> esc_html__('Footer Settings','accommodation-rental'),
		'description' => __('For more options of the footer section </br> <a class="go-pro-btn" target="blank" href="https://www.vwthemes.com/products/accommodation-wordpress-theme">GET PRO</a>','accommodation-rental'),
		'panel' => 'accommodation_rental_panel_id',
	));

	$wp_customize->add_setting( 'accommodation_rental_footer_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
    ));
    $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_footer_hide_show',array(
		'label' => esc_html__( 'Show / Hide Footer','accommodation-rental' ),
		'section' => 'accommodation_rental_footer'
    )));

	// font size
	$wp_customize->add_setting('accommodation_rental_button_footer_font_size',array(
		'default'=> 30,
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_footer_font_size',array(
		'label'	=> __('Footer Heading Font Size','accommodation-rental'),
  		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'accommodation_rental_footer',
	));

	$wp_customize->add_setting('accommodation_rental_button_footer_heading_letter_spacing',array(
		'default'=> 1,
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_footer_heading_letter_spacing',array(
		'label'	=> __('Heading Letter Spacing','accommodation-rental'),
  		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
	),
		'section'=> 'accommodation_rental_footer',
	));

	// text trasform
	$wp_customize->add_setting('accommodation_rental_button_footer_text_transform',array(
		'default'=> 'Capitalize',
		'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_button_footer_text_transform',array(
		'type' => 'radio',
		'label'	=> __('Heading Text Transform','accommodation-rental'),
		'choices' => array(
      'Uppercase' => __('Uppercase','accommodation-rental'),
      'Capitalize' => __('Capitalize','accommodation-rental'),
      'Lowercase' => __('Lowercase','accommodation-rental'),
    ),
		'section'=> 'accommodation_rental_footer',
	));

	$wp_customize->add_setting('accommodation_rental_footer_heading_weight',array(
        'default' => 600,
        'transport' => 'refresh',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_footer_heading_weight',array(
        'type' => 'select',
        'label' => __('Heading Font Weight','accommodation-rental'),
        'section' => 'accommodation_rental_footer',
        'choices' => array(
        	'100' => __('100','accommodation-rental'),
            '200' => __('200','accommodation-rental'),
            '300' => __('300','accommodation-rental'),
            '400' => __('400','accommodation-rental'),
            '500' => __('500','accommodation-rental'),
            '600' => __('600','accommodation-rental'),
            '700' => __('700','accommodation-rental'),
            '800' => __('800','accommodation-rental'),
            '900' => __('900','accommodation-rental'),
        ),
	) );

     $wp_customize->add_setting('accommodation_rental_footer_template',array(
      'default'	=> esc_html('accommodation_rental-footer-one'),
      'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
  	));
  	$wp_customize->add_control('accommodation_rental_footer_template',array(
      'label'	=> esc_html__('Footer style','accommodation-rental'),
      'section'	=> 'accommodation_rental_footer',
      'setting'	=> 'accommodation_rental_footer_template',
      'type' => 'select',
      'choices' => array(
          'accommodation_rental-footer-one' => esc_html__('Style 1', 'accommodation-rental'),
          'accommodation_rental-footer-two' => esc_html__('Style 2', 'accommodation-rental'),
          'accommodation_rental-footer-three' => esc_html__('Style 3', 'accommodation-rental'),
          'accommodation_rental-footer-four' => esc_html__('Style 4', 'accommodation-rental'),
          'accommodation_rental-footer-five' => esc_html__('Style 5', 'accommodation-rental'),
          )
  	));

	$wp_customize->add_setting('accommodation_rental_footer_background_color', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_footer_background_color', array(
		'label'    => __('Footer Background Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_footer',
	)));

	$wp_customize->add_setting('accommodation_rental_footer_background_image',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'accommodation_rental_footer_background_image',array(
    'label' => __('Footer Background Image','accommodation-rental'),
    'section' => 'accommodation_rental_footer'
	)));

	$wp_customize->add_setting('accommodation_rental_footer_img_position',array(
	  'default' => 'center center',
	  'transport' => 'refresh',
	  'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_footer_img_position',array(
		'type' => 'select',
		'label' => __('Footer Image Position','accommodation-rental'),
		'section' => 'accommodation_rental_footer',
		'choices' 	=> array(
				'left top' 		=> esc_html__( 'Top Left', 'accommodation-rental' ),
				'center top'   => esc_html__( 'Top', 'accommodation-rental' ),
				'right top'   => esc_html__( 'Top Right', 'accommodation-rental' ),
				'left center'   => esc_html__( 'Left', 'accommodation-rental' ),
				'center center'   => esc_html__( 'Center', 'accommodation-rental' ),
				'right center'   => esc_html__( 'Right', 'accommodation-rental' ),
				'left bottom'   => esc_html__( 'Bottom Left', 'accommodation-rental' ),
				'center bottom'   => esc_html__( 'Bottom', 'accommodation-rental' ),
				'right bottom'   => esc_html__( 'Bottom Right', 'accommodation-rental' ),
		),
	));

	// Footer
	$wp_customize->add_setting('accommodation_rental_img_footer',array(
		'default'=> 'scroll',
		'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_img_footer',array(
		'type' => 'select',
		'label'	=> __('Footer Background Attatchment','accommodation-rental'),
		'choices' => array(
        'fixed' => __('fixed','accommodation-rental'),
        'scroll' => __('scroll','accommodation-rental'),
    ),
		'section'=> 'accommodation_rental_footer',
	));

	$wp_customize->add_setting('accommodation_rental_footer_widgets_heading',array(
    'default' => 'Left',
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_footer_widgets_heading',array(
    'type' => 'select',
    'label' => __('Footer Widget Heading','accommodation-rental'),
    'section' => 'accommodation_rental_footer',
    'choices' => array(
    	'Left' => __('Left','accommodation-rental'),
        'Center' => __('Center','accommodation-rental'),
        'Right' => __('Right','accommodation-rental')
    ),
	) );

	$wp_customize->add_setting('accommodation_rental_footer_widgets_content',array(
    'default' => 'Left',
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_footer_widgets_content',array(
    'type' => 'select',
    'label' => __('Footer Widget Content','accommodation-rental'),
    'section' => 'accommodation_rental_footer',
    'choices' => array(
    	'Left' => __('Left','accommodation-rental'),
        'Center' => __('Center','accommodation-rental'),
        'Right' => __('Right','accommodation-rental')
    ),
	) );

	// footer padding
	$wp_customize->add_setting('accommodation_rental_footer_padding',array(
		'default'=> '',
		'priority'    => null,
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_footer_padding',array(
		'label'	=> __('Footer Top Bottom Padding','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
      	'placeholder' => __( '10px', 'accommodation-rental' ),
    ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('accommodation_rental_footer_text', array(
		'selector' => '.copyright p',
		'render_callback' => 'accommodation_rental_Customize_partial_accommodation_rental_footer_text',
	));

	$wp_customize->add_setting( 'accommodation_rental_copyright_hide_show',array(
    'default' => 1,
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_copyright_hide_show',array(
    'label' => esc_html__( 'Show / Hide Copyright','accommodation-rental' ),
    'section' => 'accommodation_rental_footer'
  )));

	$wp_customize->add_setting( 'accommodation_rental_copyright_color', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'accommodation_rental_copyright_color', array(
		'label' => __('Copyright Background Color Option', 'accommodation-rental'),
    'section' => 'accommodation_rental_footer',
    'settings' => 'accommodation_rental_copyright_color',
	)));

	$wp_customize->add_setting('accommodation_rental_footer_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_footer_text',array(
		'label'	=> esc_html__('Copyright Text','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => esc_html__( 'Copyright 2021, .....', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_copyright_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_copyright_font_size',array(
		'label'	=> __('Copyright Font Size','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
      	'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_copyright_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_copyright_padding_top_bottom',array(
		'label'	=> __('Copyright Padding Top Bottom','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
        'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_copyright_alingment',array(
    'default' => 'center',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control(new Accommodation_Rental_Image_Radio_Control($wp_customize, 'accommodation_rental_copyright_alingment', array(
    'type' => 'select',
    'label' => esc_html__('Copyright Alignment','accommodation-rental'),
    'section' => 'accommodation_rental_footer',
    'settings' => 'accommodation_rental_copyright_alingment',
    'choices' => array(
        'left' => esc_url(get_template_directory_uri()).'/assets/images/copyright1.png',
        'center' => esc_url(get_template_directory_uri()).'/assets/images/copyright2.png',
        'right' => esc_url(get_template_directory_uri()).'/assets/images/copyright3.png'
  ))));

  $wp_customize->add_setting( 'accommodation_rental_hide_show_scroll',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_hide_show_scroll',array(
  	'label' => esc_html__( 'Show / Hide Scroll to Top','accommodation-rental' ),
  	'section' => 'accommodation_rental_footer'
  )));

  //Selective Refresh
	$wp_customize->selective_refresh->add_partial('accommodation_rental_scroll_to_top_icon', array(
		'selector' => '.scrollup i',
		'render_callback' => 'accommodation_rental_Customize_partial_accommodation_rental_scroll_to_top_icon',
	));

    $wp_customize->add_setting('accommodation_rental_scroll_top_icon',array(
		'default'	=> 'fas fa-long-arrow-alt-up',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
    $wp_customize,'accommodation_rental_scroll_top_icon',array(
		'label'	=> __('Add Scroll to Top Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_footer',
		'setting'	=> 'accommodation_rental_scroll_top_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('accommodation_rental_scroll_to_top_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_scroll_to_top_font_size',array(
		'label'	=> __('Icon Font Size','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
      'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_scroll_to_top_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_scroll_to_top_padding',array(
		'label'	=> __('Icon Top Bottom Padding','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_scroll_to_top_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_scroll_to_top_width',array(
		'label'	=> __('Icon Width','accommodation-rental'),
		'description'	=> __('Enter a value in pixels Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_scroll_to_top_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_scroll_to_top_height',array(
		'label'	=> __('Icon Height','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_footer',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_scroll_to_top_border_radius', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_scroll_to_top_border_radius', array(
		'label'       => esc_html__( 'Icon Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_footer',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

  //Selective Refresh
	$wp_customize->selective_refresh->add_partial('accommodation_rental_scroll_to_top_icon', array(
		'selector' => '.scrollup i',
		'render_callback' => 'accommodation_rental_Customize_partial_accommodation_rental_scroll_to_top_icon',
	));

  $wp_customize->add_setting('accommodation_rental_scroll_top_alignment',array(
    'default' => 'Right',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control(new Accommodation_Rental_Image_Radio_Control($wp_customize, 'accommodation_rental_scroll_top_alignment', array(
    'type' => 'select',
    'label' => esc_html__('Scroll To Top','accommodation-rental'),
    'section' => 'accommodation_rental_footer',
    'settings' => 'accommodation_rental_scroll_top_alignment',
    'choices' => array(
        'Left' => esc_url(get_template_directory_uri()).'/assets/images/layout1.png',
        'Center' => esc_url(get_template_directory_uri()).'/assets/images/layout2.png',
        'Right' => esc_url(get_template_directory_uri()).'/assets/images/layout3.png'
    ))));

    // footer social icon
	$wp_customize->add_setting( 'accommodation_rental_footer_icon',array(
		'default' => false,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_footer_icon',array(
		'label' => esc_html__( 'Show / Hide Footer Social Icon','accommodation-rental' ),
		'section' => 'accommodation_rental_footer'
 	)));

    $wp_customize->add_setting('accommodation_rental_align_footer_social_icon',array(
        'default' => 'center',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_align_footer_social_icon',array(
        'type' => 'select',
        'label' => __('Social Icon Alignment ','accommodation-rental'),
        'section' => 'accommodation_rental_footer',
        'choices' => array(
            'left' => __('Left','accommodation-rental'),
            'right' => __('Right','accommodation-rental'),
            'center' => __('Center','accommodation-rental'),
        ),
	) );

	$wp_customize->add_setting( 'accommodation_rental_copyright_sticky',array(
      'default' => 0,
      'transport' => 'refresh',
      'sanitize_callback' => 'accommodation_rental_switch_sanitization'
    ) );
    $wp_customize->add_control( new accommodation_rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_copyright_sticky',array(
      'label' => esc_html__( 'Show / Hide Sticky Copyright','accommodation-rental' ),
      'section' => 'accommodation_rental_footer'
    )));

   $wp_customize->add_setting('accommodation_rental_footer_social_icons_font_size',array(
       'default'=> 16,
       'sanitize_callback' => 'sanitize_text_field'
    ));
    $wp_customize->add_control('accommodation_rental_footer_social_icons_font_size',array(
    'label' => __('Social Icon Font Size','accommodation-rental'),
    	'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'accommodation_rental_footer',
	 ));

 	//Blog Post
	$wp_customize->add_panel( 'accommodation_rental_blog_post_parent_panel', array(
		'title' => esc_html__( 'Blog Post Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_panel_id',
		'priority' => 20,
	));

	// Add example section and controls to the middle (second) panel
	$wp_customize->add_section( 'accommodation_rental_post_settings', array(
		'title' => esc_html__( 'Post Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_blog_post_parent_panel',
	));

	//Blog layout
  $wp_customize->add_setting('accommodation_rental_blog_layout_option',array(
	  'default' => 'Default',
	  'sanitize_callback' => 'accommodation_rental_sanitize_choices'
  ));
  $wp_customize->add_control(new Accommodation_Rental_Image_Radio_Control($wp_customize, 'accommodation_rental_blog_layout_option', array(
    'type' => 'select',
    'label' => __('Blog Post Layouts','accommodation-rental'),
    'section' => 'accommodation_rental_post_settings',
    'choices' => array(
        'Default' => esc_url(get_template_directory_uri()).'/assets/images/blog-layout1.png',
        'Center' => esc_url(get_template_directory_uri()).'/assets/images/blog-layout2.png',
        'Left' => esc_url(get_template_directory_uri()).'/assets/images/blog-layout3.png',
  ))));

	$wp_customize->add_setting('accommodation_rental_theme_options',array(
    'default' => 'Right Sidebar',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_theme_options',array(
    'type' => 'select',
    'label' => esc_html__('Post Sidebar Layout','accommodation-rental'),
    'description' => esc_html__('Here you can change the sidebar layout for posts. ','accommodation-rental'),
    'section' => 'accommodation_rental_post_settings',
    'choices' => array(
        'Left Sidebar' => esc_html__('Left Sidebar','accommodation-rental'),
        'Right Sidebar' => esc_html__('Right Sidebar','accommodation-rental'),
        'One Column' => esc_html__('One Column','accommodation-rental'),
        'Three Columns' => __('Three Columns','accommodation-rental'),
				'Four Columns' => __('Four Columns','accommodation-rental'),
        'Grid Layout' => esc_html__('Grid Layout','accommodation-rental')
    ),
	) );

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('accommodation_rental_postdate', array(
		'selector' => '.post-main-box h2 a',
		'render_callback' => 'accommodation_rental_Customize_partial_accommodation_rental_postdate',
	));

	$wp_customize->add_setting('accommodation_rental_toggle_postdate_icon',array(
		'default'	=> 'fas fa-calendar-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_toggle_postdate_icon',array(
		'label'	=> __('Add Post Date Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_post_settings',
		'setting'	=> 'accommodation_rental_toggle_postdate_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'accommodation_rental_postdate',array(
    'default' => 1,
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_postdate',array(
    'label' => esc_html__( 'Post Date','accommodation-rental' ),
    'section' => 'accommodation_rental_post_settings'
  )));

	$wp_customize->add_setting('accommodation_rental_toggle_author_icon',array(
		'default'	=> 'fas fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_toggle_author_icon',array(
		'label'	=> __('Add Author Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_post_settings',
		'setting'	=> 'accommodation_rental_toggle_author_icon',
		'type'		=> 'icon'
	)));

  $wp_customize->add_setting( 'accommodation_rental_author',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_author',array(
		'label' => esc_html__( 'Author','accommodation-rental' ),
		'section' => 'accommodation_rental_post_settings'
  )));

  $wp_customize->add_setting('accommodation_rental_toggle_comments_icon',array(
		'default'	=> 'fa fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_toggle_comments_icon',array(
		'label'	=> __('Add Comments Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_post_settings',
		'setting'	=> 'accommodation_rental_toggle_comments_icon',
		'type'		=> 'icon'
	)));

  $wp_customize->add_setting( 'accommodation_rental_comments',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_comments',array(
		'label' => esc_html__( 'Comments','accommodation-rental' ),
		'section' => 'accommodation_rental_post_settings'
  )));

  $wp_customize->add_setting('accommodation_rental_toggle_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_toggle_time_icon',array(
		'label'	=> __('Add Time Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_post_settings',
		'setting'	=> 'accommodation_rental_toggle_time_icon',
		'type'		=> 'icon'
	)));

  $wp_customize->add_setting( 'accommodation_rental_time',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_time',array(
		'label' => esc_html__( 'Time','accommodation-rental' ),
		'section' => 'accommodation_rental_post_settings'
  )));

  $wp_customize->add_setting( 'accommodation_rental_featured_image_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_featured_image_hide_show', array(
		'label' => esc_html__( 'Show / Hide Featured Image','accommodation-rental' ),
		'section' => 'accommodation_rental_post_settings'
  )));

    $wp_customize->add_setting( 'accommodation_rental_featured_image_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_featured_image_border_radius', array(
		'label'       => esc_html__( 'Featured Image Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_post_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'accommodation_rental_featured_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_featured_image_box_shadow', array(
		'label'       => esc_html__( 'Featured Image Box Shadow','accommodation-rental' ),
		'section'     => 'accommodation_rental_post_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Featured Image
	$wp_customize->add_setting('accommodation_rental_blog_post_featured_image_dimension',array(
   'default' => 'default',
   'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
	));
  	$wp_customize->add_control('accommodation_rental_blog_post_featured_image_dimension',array(
		'type' => 'select',
		'label'	=> __('Blog Post Featured Image Dimension','accommodation-rental'),
		'section'	=> 'accommodation_rental_post_settings',
		'choices' => array(
		'default' => __('Default','accommodation-rental'),
		'custom' => __('Custom Image Size','accommodation-rental'),
      ),
  	));

	$wp_customize->add_setting('accommodation_rental_blog_post_featured_image_custom_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
		));
	$wp_customize->add_control('accommodation_rental_blog_post_featured_image_custom_width',array(
		'label'	=> __('Featured Image Custom Width','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
    	'placeholder' => __( '10px', 'accommodation-rental' ),),
		'section'=> 'accommodation_rental_post_settings',
		'type'=> 'text',
		'active_callback' => 'accommodation_rental_blog_post_featured_image_dimension'
		));

	$wp_customize->add_setting('accommodation_rental_blog_post_featured_image_custom_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_blog_post_featured_image_custom_height',array(
		'label'	=> __('Featured Image Custom Height','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
    	'placeholder' => __( '10px', 'accommodation-rental' ),),
		'section'=> 'accommodation_rental_post_settings',
		'type'=> 'text',
		'active_callback' => 'accommodation_rental_blog_post_featured_image_dimension'
	));

  $wp_customize->add_setting( 'accommodation_rental_toggle_tags',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_toggle_tags', array(
		'label' => esc_html__( 'Tags','accommodation-rental' ),
		'section' => 'accommodation_rental_post_settings'
  )));

  $wp_customize->add_setting( 'accommodation_rental_excerpt_number', array(
		'default'              => 30,
		'type'                 => 'theme_mod',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range',
		'sanitize_js_callback' => 'absint',
	) );
	$wp_customize->add_control( 'accommodation_rental_excerpt_number', array(
		'label'       => esc_html__( 'Excerpt length','accommodation-rental' ),
		'section'     => 'accommodation_rental_post_settings',
		'type'        => 'range',
		'settings'    => 'accommodation_rental_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('accommodation_rental_meta_field_separator',array(
		'default'=> '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','accommodation-rental'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','accommodation-rental'),
		'section'=> 'accommodation_rental_post_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_excerpt_settings',array(
    'default' => 'Excerpt',
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_excerpt_settings',array(
    'type' => 'select',
    'label' => esc_html__('Post Content','accommodation-rental'),
    'section' => 'accommodation_rental_post_settings',
    'choices' => array(
    	'Content' => esc_html__('Content','accommodation-rental'),
        'Excerpt' => esc_html__('Excerpt','accommodation-rental'),
        'No Content' => esc_html__('No Content','accommodation-rental')
    ),
	) );

	$wp_customize->add_setting('accommodation_rental_blog_excerpt_suffix',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_blog_excerpt_suffix',array(
		'label'	=> __('Add Excerpt Suffix','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '[...]', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_post_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_blog_pagination_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_blog_pagination_hide_show',array(
		'label' => esc_html__( 'Show / Hide Blog Pagination','accommodation-rental' ),
		'section' => 'accommodation_rental_post_settings'
  )));

	$wp_customize->add_setting( 'accommodation_rental_blog_pagination_type', array(
    'default'			=> 'blog-page-numbers',
    'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
  ));
  $wp_customize->add_control( 'accommodation_rental_blog_pagination_type', array(
	  'section' => 'accommodation_rental_post_settings',
	  'type' => 'select',
	  'label' => __( 'Blog Pagination', 'accommodation-rental' ),
	  'choices'		=> array(
	      'blog-page-numbers'  => __( 'Numeric', 'accommodation-rental' ),
	      'next-prev' => __( 'Older Posts/Newer Posts', 'accommodation-rental' ),
  )));

	$wp_customize->add_setting('accommodation_rental_display_blog_posts_settings',array(
    'default' => 'Into Blocks',
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_display_blog_posts_settings',array(
    'type' => 'select',
    'label' => __('Display Blog Posts','accommodation-rental'),
    'section' => 'accommodation_rental_post_settings',
    'choices' => array(
    	'Into Blocks' => __('Into Blocks','accommodation-rental'),
      'Without Blocks' => __('Without Blocks','accommodation-rental')
      ),
	) );

  // Button Settings
	$wp_customize->add_section( 'accommodation_rental_button_settings', array(
		'title' => esc_html__( 'Button Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_blog_post_parent_panel',
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('accommodation_rental_button_text', array(
		'selector' => '.post-main-box .more-btn a',
		'render_callback' => 'accommodation_rental_Customize_partial_accommodation_rental_button_text',
	));

  $wp_customize->add_setting('accommodation_rental_button_text',array(
		'default'=> esc_html__('Read More','accommodation-rental'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_text',array(
		'label'	=> esc_html__('Add Button Text','accommodation-rental'),
		'input_attrs' => array(
      'placeholder' => esc_html__( 'Read More', 'accommodation-rental' ),
      ),
		'section'=> 'accommodation_rental_button_settings',
		'type'=> 'text'
	));

	// font size button
	$wp_customize->add_setting('accommodation_rental_button_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_font_size',array(
		'label'	=> __('Button Font Size','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
      'placeholder' => __( '10px', 'accommodation-rental' ),
    ),
    'type'        => 'text',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'accommodation_rental_button_settings',
	));

	$wp_customize->add_setting( 'accommodation_rental_button_border_radius', array(
		'default'              => 5,
		'type'                 => 'theme_mod',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range',
		'sanitize_js_callback' => 'absint',
	) );
	$wp_customize->add_control( 'accommodation_rental_button_border_radius', array(
		'label'       => esc_html__( 'Button Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_button_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('accommodation_rental_button_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_padding_top_bottom',array(
		'label'	=> esc_html__('Padding Top Bottom','accommodation-rental'),
		'description' => esc_html__('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
    'placeholder' => esc_html__( '10px', 'accommodation-rental' ),
        ),
		'section' => 'accommodation_rental_button_settings',
		'type' => 'text'
	));

	$wp_customize->add_setting('accommodation_rental_button_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_padding_left_right',array(
		'label'	=> esc_html__('Padding Left Right','accommodation-rental'),
		'description' => esc_html__('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
    'placeholder' => esc_html__( '10px', 'accommodation-rental' ),
        ),
		'section' => 'accommodation_rental_button_settings',
		'type' => 'text'
	));

	$wp_customize->add_setting('accommodation_rental_button_letter_spacing',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_button_letter_spacing',array(
		'label'	=> __('Button Letter Spacing','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
    'placeholder' => __( '10px', 'accommodation-rental' ),
    ),
    	'type'        => 'text',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
		'section'=> 'accommodation_rental_button_settings',
	));

	// text trasform
	$wp_customize->add_setting('accommodation_rental_button_text_transform',array(
		'default'=> 'Capitalize',
		'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_button_text_transform',array(
		'type' => 'radio',
		'label'	=> __('Button Text Transform','accommodation-rental'),
		'choices' => array(
      'Uppercase' => __('Uppercase','accommodation-rental'),
      'Capitalize' => __('Capitalize','accommodation-rental'),
      'Lowercase' => __('Lowercase','accommodation-rental'),
    ),
	'section'=> 'accommodation_rental_button_settings',
	));


	// Related Post Settings
	$wp_customize->add_section( 'accommodation_rental_related_posts_settings', array(
		'title' => esc_html__( 'Related Posts Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_blog_post_parent_panel',
	));

	//Selective Refresh
	$wp_customize->selective_refresh->add_partial('accommodation_rental_related_post_title', array(
		'selector' => '.related-post h3',
		'render_callback' => 'accommodation_rental_Customize_partial_accommodation_rental_related_post_title',
	));

  	$wp_customize->add_setting( 'accommodation_rental_related_post',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	) );
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_post',array(
		'label' => esc_html__( 'Related Post','accommodation-rental' ),
		'section' => 'accommodation_rental_related_posts_settings'
  	)));

  	$wp_customize->add_setting('accommodation_rental_related_post_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_related_post_title',array(
		'label'	=> esc_html__('Add Related Post Title','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => esc_html__( 'Related Post', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_related_posts_settings',
		'type'=> 'text'
	));

 	$wp_customize->add_setting('accommodation_rental_related_posts_count',array(
		'default'=> 3,
		'sanitize_callback'	=> 'accommodation_rental_sanitize_number_absint'
	));
	$wp_customize->add_control('accommodation_rental_related_posts_count',array(
		'label'	=> esc_html__('Add Related Post Count','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => esc_html__( '3', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_related_posts_settings',
		'type'=> 'number'
	));

	$wp_customize->add_setting( 'accommodation_rental_related_posts_excerpt_number', array(
		'default'              => 20,
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_related_posts_excerpt_number', array(
		'label'       => esc_html__( 'Related Posts Excerpt length','accommodation-rental' ),
		'section'     => 'accommodation_rental_related_posts_settings',
		'type'        => 'range',
		'settings'    => 'accommodation_rental_related_posts_excerpt_number',
		'input_attrs' => array(
			'step'             => 5,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'accommodation_rental_related_toggle_postdate',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	));
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_toggle_postdate',array(
	    'label' => esc_html__( 'Show / Hide Post Date','accommodation-rental' ),
	    'section' => 'accommodation_rental_related_posts_settings'
  	)));

  	$wp_customize->add_setting('accommodation_rental_related_postdate_icon',array(
	    'default' => 'fas fa-calendar-alt',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
  	$wp_customize,'accommodation_rental_related_postdate_icon',array(
	    'label' => __('Add Post Date Icon','accommodation-rental'),
	    'transport' => 'refresh',
	    'section' => 'accommodation_rental_related_posts_settings',
	    'setting' => 'accommodation_rental_related_postdate_icon',
	    'type'    => 'icon'
  	)));

	$wp_customize->add_setting( 'accommodation_rental_related_toggle_author',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	));
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_toggle_author',array(
		'label' => esc_html__( 'Show / Hide Author','accommodation-rental' ),
		'section' => 'accommodation_rental_related_posts_settings'
  	)));

  	$wp_customize->add_setting('accommodation_rental_related_author_icon',array(
	    'default' => 'fas fa-user',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
  	$wp_customize,'accommodation_rental_related_author_icon',array(
	    'label' => __('Add Author Icon','accommodation-rental'),
	    'transport' => 'refresh',
	    'section' => 'accommodation_rental_related_posts_settings',
	    'setting' => 'accommodation_rental_related_author_icon',
	    'type'    => 'icon'
  	)));

	$wp_customize->add_setting( 'accommodation_rental_related_toggle_comments',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	) );
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_toggle_comments',array(
		'label' => esc_html__( 'Show / Hide Comments','accommodation-rental' ),
		'section' => 'accommodation_rental_related_posts_settings'
  	)));

  	$wp_customize->add_setting('accommodation_rental_related_comments_icon',array(
	    'default' => 'fa fa-comments',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
  	$wp_customize,'accommodation_rental_related_comments_icon',array(
	    'label' => __('Add Comments Icon','accommodation-rental'),
	    'transport' => 'refresh',
	    'section' => 'accommodation_rental_related_posts_settings',
	    'setting' => 'accommodation_rental_related_comments_icon',
	    'type'    => 'icon'
  	)));

	$wp_customize->add_setting( 'accommodation_rental_related_toggle_time',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	) );
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_toggle_time',array(
		'label' => esc_html__( 'Show / Hide Time','accommodation-rental' ),
		'section' => 'accommodation_rental_related_posts_settings'
  	)));

  	$wp_customize->add_setting('accommodation_rental_related_time_icon',array(
	    'default' => 'fas fa-clock',
	    'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
  	$wp_customize,'accommodation_rental_related_time_icon',array(
	    'label' => __('Add Time Icon','accommodation-rental'),
	    'transport' => 'refresh',
	    'section' => 'accommodation_rental_related_posts_settings',
	    'setting' => 'accommodation_rental_related_time_icon',
	    'type'    => 'icon'
  	)));

  	$wp_customize->add_setting('accommodation_rental_related_post_meta_field_separator',array(
		'default'=> '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_related_post_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','accommodation-rental'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','accommodation-rental'),
		'section'=> 'accommodation_rental_related_posts_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_related_image_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	));
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_image_hide_show', array(
		'label' => esc_html__( 'Show / Hide Featured Image','accommodation-rental' ),
		'section' => 'accommodation_rental_related_posts_settings'
  	)));

  	$wp_customize->add_setting( 'accommodation_rental_related_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_related_image_box_shadow', array(
		'label'       => esc_html__( 'Related post Image Box Shadow','accommodation-rental' ),
		'section'     => 'accommodation_rental_related_posts_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

  	$wp_customize->add_setting('accommodation_rental_related_button_text',array(
		'default'=> esc_html__('Read More','accommodation-rental'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_related_button_text',array(
		'label'	=> esc_html__('Add Button Text','accommodation-rental'),
		'input_attrs' => array(
      'placeholder' => esc_html__( 'Read More', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_related_posts_settings',
		'type'=> 'text'
	));

	// Single Posts Settings
	$wp_customize->add_section( 'accommodation_rental_single_blog_settings', array(
		'title' => __( 'Single Post Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_blog_post_parent_panel',
	));

  	$wp_customize->add_setting('accommodation_rental_single_postdate_icon',array(
		'default'	=> 'fas fa-calendar-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_single_postdate_icon',array(
		'label'	=> __('Add Post Date Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_single_blog_settings',
		'setting'	=> 'accommodation_rental_single_postdate_icon',
		'type'		=> 'icon'
	)));

  	$wp_customize->add_setting( 'accommodation_rental_single_postdate',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_postdate',array(
	    'label' => esc_html__( 'Show / Hide Date','accommodation-rental' ),
	   'section' => 'accommodation_rental_single_blog_settings'
	)));

  $wp_customize->add_setting('accommodation_rental_single_author_icon',array(
		'default'	=> 'fas fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_single_author_icon',array(
		'label'	=> __('Add Author Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_single_blog_settings',
		'setting'	=> 'accommodation_rental_single_author_icon',
		'type'		=> 'icon'
	)));

  $wp_customize->add_setting( 'accommodation_rental_single_author',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_author',array(
	    'label' => esc_html__( 'Show / Hide Author','accommodation-rental' ),
	    'section' => 'accommodation_rental_single_blog_settings'
	)));

   	$wp_customize->add_setting('accommodation_rental_single_comments_icon',array(
		'default'	=> 'fa fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_single_comments_icon',array(
		'label'	=> __('Add Comments Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_single_blog_settings',
		'setting'	=> 'accommodation_rental_single_comments_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'accommodation_rental_single_comments',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_comments',array(
	    'label' => esc_html__( 'Show / Hide Comments','accommodation-rental' ),
	    'section' => 'accommodation_rental_single_blog_settings'
	)));

  $wp_customize->add_setting('accommodation_rental_single_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_single_time_icon',array(
		'label'	=> __('Add Time Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_single_blog_settings',
		'setting'	=> 'accommodation_rental_single_time_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'accommodation_rental_single_time',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_time',array(
	    'label' => esc_html__( 'Show / Hide Time','accommodation-rental' ),
	    'section' => 'accommodation_rental_single_blog_settings'
	)));

	$wp_customize->add_setting( 'accommodation_rental_single_post_breadcrumb',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
    ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_post_breadcrumb',array(
		'label' => esc_html__( 'Show / Hide Breadcrumb','accommodation-rental' ),
		'section' => 'accommodation_rental_single_blog_settings'
  )));

  	// Single Posts Category
	$wp_customize->add_setting( 'accommodation_rental_single_post_category',array(
		'default' => true,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_post_category',array(
		'label' => esc_html__( 'Show / Hide Category','accommodation-rental' ),
		'section' => 'accommodation_rental_single_blog_settings'
  	)));

	$wp_customize->add_setting( 'accommodation_rental_toggle_tags',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	));
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_toggle_tags', array(
		'label' => esc_html__( 'Show / Hide Tags','accommodation-rental' ),
		'section' => 'accommodation_rental_single_blog_settings'
  	)));

  	$wp_customize->add_setting( 'accommodation_rental_single_blog_post_navigation_show_hide',array(
    	'default' => 1,
    	'transport' => 'refresh',
    	'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	));
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_blog_post_navigation_show_hide', array(
	  'label' => esc_html__( 'Show / Hide Post Navigation','accommodation-rental' ),
	  'section' => 'accommodation_rental_single_blog_settings'
  	)));

	$wp_customize->add_setting( 'accommodation_rental_singlepost_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_singlepost_image_box_shadow', array(
		'label'       => esc_html__( 'Single post Image Box Shadow','accommodation-rental' ),
		'section'     => 'accommodation_rental_single_blog_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

  	$wp_customize->add_setting('accommodation_rental_meta_field_separator',array(
    	'default'=> '|',
    	'sanitize_callback' => 'sanitize_text_field'
  	));
  	$wp_customize->add_control('accommodation_rental_meta_field_separator',array(
    	'label' => __('Add Meta Separator','accommodation-rental'),
    	'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','accommodation-rental'),
    	'section'=> 'accommodation_rental_single_blog_settings',
    	'type'=> 'text'
  	));

	//navigation text
	$wp_customize->add_setting('accommodation_rental_single_blog_prev_navigation_text',array(
		'default'=> 'PREVIOUS',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_single_blog_prev_navigation_text',array(
		'label'	=> __('Post Navigation Text','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( 'PREVIOUS', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_single_blog_next_navigation_text',array(
		'default'=> 'NEXT',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_single_blog_next_navigation_text',array(
		'label'	=> __('Post Navigation Text','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( 'NEXT', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_single_blog_comment_title',array(
		'default'=> 'Leave a Reply',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('accommodation_rental_single_blog_comment_title',array(
		'label'	=> __('Add Comment Title','accommodation-rental'),
		'input_attrs' => array(
        'placeholder' => __( 'Leave a Reply', 'accommodation-rental' ),
    	),
		'section'=> 'accommodation_rental_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_single_blog_comment_button_text',array(
		'default'=> 'Post Comment',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('accommodation_rental_single_blog_comment_button_text',array(
		'label'	=> __('Add Comment Button Text','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( 'Post Comment', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_single_blog_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_single_blog_comment_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_single_blog_comment_width',array(
		'label'	=> __('Comment Form Width','accommodation-rental'),
		'description'	=> __('Enter a value in %. Example:50%','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '100%', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_single_blog_settings',
		'type'=> 'text'
	));

	 // Grid layout setting
	$wp_customize->add_section( 'accommodation_rental_grid_layout_settings', array(
		'title' => __( 'Grid Layout Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_blog_post_parent_panel',
	));

  	$wp_customize->add_setting('accommodation_rental_grid_postdate_icon',array(
		'default'	=> 'fas fa-calendar-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_grid_postdate_icon',array(
		'label'	=> __('Add Post Date Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_grid_layout_settings',
		'setting'	=> 'accommodation_rental_grid_postdate_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'accommodation_rental_grid_postdate',array(
      'default' => 1,
      'transport' => 'refresh',
      'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_grid_postdate',array(
      'label' => esc_html__( 'Show / Hide Post Date','accommodation-rental' ),
      'section' => 'accommodation_rental_grid_layout_settings'
  	)));

	$wp_customize->add_setting('accommodation_rental_grid_author_icon',array(
		'default'	=> 'fas fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_grid_author_icon',array(
		'label'	=> __('Add Author Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_grid_layout_settings',
		'setting'	=> 'accommodation_rental_grid_author_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'accommodation_rental_grid_author',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_grid_author',array(
		'label' => esc_html__( 'Show / Hide Author','accommodation-rental' ),
		'section' => 'accommodation_rental_grid_layout_settings'
	)));

  $wp_customize->add_setting('accommodation_rental_grid_comments_icon',array(
		'default'	=> 'fa fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_grid_comments_icon',array(
		'label'	=> __('Add Comments Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_grid_layout_settings',
		'setting'	=> 'accommodation_rental_grid_comments_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'accommodation_rental_grid_comments',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_grid_comments',array(
		'label' => esc_html__( 'Show / Hide Comments','accommodation-rental' ),
		'section' => 'accommodation_rental_grid_layout_settings'
	)));

	$wp_customize->add_setting( 'accommodation_rental_grid_image_hide_show',array(
		'default' => 1,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	));
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_grid_image_hide_show', array(
		'label' => esc_html__( 'Show / Hide Featured Image','accommodation-rental' ),
		'section' => 'accommodation_rental_grid_layout_settings'
  	)));

 	$wp_customize->add_setting('accommodation_rental_grid_post_meta_field_separator',array(
		'default'=> '|',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_grid_post_meta_field_separator',array(
		'label'	=> __('Add Meta Separator','accommodation-rental'),
		'description' => __('Add the seperator for meta box. Example: "|", "/", etc.','accommodation-rental'),
		'section'=> 'accommodation_rental_grid_layout_settings',
		'type'=> 'text'
	));

  	$wp_customize->add_setting('accommodation_rental_grid_button_text',array(
		'default'=> esc_html__('Read More','accommodation-rental'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_grid_button_text',array(
		'label'	=> esc_html__('Add Button Text','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => esc_html__( 'Read More', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_grid_layout_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_display_grid_posts_settings',array(
    'default' => 'Into Blocks',
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_display_grid_posts_settings',array(
    'type' => 'select',
    'label' => __('Display Grid Posts','accommodation-rental'),
    'section' => 'accommodation_rental_grid_layout_settings',
    'choices' => array(
    	'Into Blocks' => __('Into Blocks','accommodation-rental'),
      'Without Blocks' => __('Without Blocks','accommodation-rental')
      ),
	) );

	$wp_customize->add_setting('accommodation_rental_grid_button_text',array(
		'default'=> esc_html__('Read More','accommodation-rental'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_grid_button_text',array(
		'label'	=> esc_html__('Add Button Text','accommodation-rental'),
		'input_attrs' => array(
        'placeholder' => esc_html__( 'Read More', 'accommodation-rental' ),
      ),
		'section'=> 'accommodation_rental_grid_layout_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_grid_excerpt_suffix',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_grid_excerpt_suffix',array(
		'label'	=> __('Add Excerpt Suffix','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '[...]', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_grid_layout_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_grid_featured_image_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_grid_featured_image_border_radius', array(
		'label'       => esc_html__( 'Grid Featured Image Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_grid_layout_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting( 'accommodation_rental_grid_featured_image_box_shadow', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_grid_featured_image_box_shadow', array(
		'label'       => esc_html__( 'Grid Featured Image Box Shadow','accommodation-rental' ),
		'section'     => 'accommodation_rental_grid_layout_settings',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Other
	$wp_customize->add_panel( 'accommodation_rental_other_parent_panel', array(
		'title' => esc_html__( 'Other Settings', 'accommodation-rental' ),
		'panel' => 'accommodation_rental_panel_id',
		'priority' => 20,
	));

	// Layout
	$wp_customize->add_section( 'accommodation_rental_left_right', array(
  	'title' => esc_html__('General Settings', 'accommodation-rental'),
		'panel' => 'accommodation_rental_other_parent_panel'
	) );

	$wp_customize->add_setting('accommodation_rental_width_option',array(
    'default' => 'Full Width',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control(new Accommodation_Rental_Image_Radio_Control($wp_customize, 'accommodation_rental_width_option', array(
    'type' => 'select',
    'label' => esc_html__('Width Layouts','accommodation-rental'),
    'description' => esc_html__('Here you can change the width layout of Website.','accommodation-rental'),
    'section' => 'accommodation_rental_left_right',
    'choices' => array(
        'Full Width' => esc_url(get_template_directory_uri()).'/assets/images/full-width.png',
        'Wide Width' => esc_url(get_template_directory_uri()).'/assets/images/wide-width.png',
        'Boxed' => esc_url(get_template_directory_uri()).'/assets/images/boxed-width.png',
    ))));

	$wp_customize->add_setting('accommodation_rental_page_layout',array(
    'default' => 'One_Column',
    'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_page_layout',array(
    'type' => 'select',
    'label' => esc_html__('Page Sidebar Layout','accommodation-rental'),
    'description' => esc_html__('Here you can change the sidebar layout for pages. ','accommodation-rental'),
    'section' => 'accommodation_rental_left_right',
    'choices' => array(
        'Left_Sidebar' => esc_html__('Left Sidebar','accommodation-rental'),
        'Right_Sidebar' => esc_html__('Right Sidebar','accommodation-rental'),
        'One_Column' => esc_html__('One Column','accommodation-rental')
    ),
	) );

	 $wp_customize->add_setting( 'accommodation_rental_single_page_breadcrumb',array(
			'default' => 1,
			'transport' => 'refresh',
			'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	  ) );
	  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_single_page_breadcrumb',array(
			'label' => esc_html__( 'Show / Hide Page Breadcrumb','accommodation-rental' ),
			'section' => 'accommodation_rental_left_right'
	  )));

  	//Wow Animation
	$wp_customize->add_setting( 'accommodation_rental_animation',array(
	    'default' => 1,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	));
	  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_animation',array(
	    'label' => esc_html__( 'Show / Hide Animations','accommodation-rental' ),
	    'description' => __('Here you can disable overall site animation effect','accommodation-rental'),
	    'section' => 'accommodation_rental_left_right'
	)));

    // Pre-Loader
	$wp_customize->add_setting( 'accommodation_rental_loader_enable',array(
	    'default' => 0,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	) );
	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_loader_enable',array(
	      'label' => esc_html__( 'Pre-Loader','accommodation-rental' ),
	      'section' => 'accommodation_rental_left_right'
	)));

	$wp_customize->add_setting('accommodation_rental_preloader_bg_color', array(
		'default'           => '#2264C6',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_preloader_bg_color', array(
		'label'    => __('Pre-Loader Background Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_left_right',
	)));

	$wp_customize->add_setting('accommodation_rental_preloader_border_color', array(
		'default'           => '#ffffff',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_preloader_border_color', array(
		'label'    => __('Pre-Loader Border Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_left_right',
	)));

	$wp_customize->add_setting('accommodation_rental_preloader_bg_img',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'accommodation_rental_preloader_bg_img',array(
    'label' => __('Preloader Background Image','accommodation-rental'),
    'section' => 'accommodation_rental_left_right'
	)));

	$wp_customize->add_setting('accommodation_rental_breadcrumbs_alignment',array(
        'default' => 'Left',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_breadcrumbs_alignment',array(
        'type' => 'select',
        'label' => __('Breadcrumbs Alignment','accommodation-rental'),
        'section' => 'accommodation_rental_left_right',
        'choices' => array(
            'Left' => __('Left','accommodation-rental'),
            'Right' => __('Right','accommodation-rental'),
            'Center' => __('Center','accommodation-rental'),
        ),
	) );

  	//404 Page Setting
	$wp_customize->add_section('accommodation_rental_404_page',array(
		'title'	=> __('404 Page Settings','accommodation-rental'),
		'panel' => 'accommodation_rental_other_parent_panel',
	));

	$wp_customize->add_setting('accommodation_rental_404_page_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('accommodation_rental_404_page_title',array(
		'label'	=> __('Add Title','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '404 Not Found', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_404_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_404_page_content',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('accommodation_rental_404_page_content',array(
		'label'	=> __('Add Text','accommodation-rental'),
		'input_attrs' => array(
        'placeholder' => __( 'Looks like you have taken a wrong turn, Dont worry, it happens to the best of us.', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_404_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_404_page_button_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_404_page_button_text',array(
		'label'	=> __('Add Button Text','accommodation-rental'),
		'input_attrs' => array(
        'placeholder' => __( 'Return to the home page', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_404_page',
		'type'=> 'text'
	));

	//No Result Page Setting
	$wp_customize->add_section('accommodation_rental_no_results_page',array(
		'title'	=> __('No Results Page Settings','accommodation-rental'),
		'panel' => 'accommodation_rental_other_parent_panel',
	));

	$wp_customize->add_setting('accommodation_rental_no_results_page_title',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('accommodation_rental_no_results_page_title',array(
		'label'	=> __('Add Title','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( 'Nothing Found', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_no_results_page',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_no_results_page_content',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));

	$wp_customize->add_control('accommodation_rental_no_results_page_content',array(
		'label'	=> __('Add Text','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_no_results_page',
		'type'=> 'text'
	));

	//Social Icon Setting
	$wp_customize->add_section('accommodation_rental_social_icon_settings',array(
		'title'	=> __('Social Icons Settings','accommodation-rental'),
		'panel' => 'accommodation_rental_other_parent_panel',
	));

	$wp_customize->add_setting('accommodation_rental_social_icon_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_social_icon_font_size',array(
		'label'	=> __('Icon Font Size','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_social_icon_padding',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_social_icon_padding',array(
		'label'	=> __('Icon Padding','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_social_icon_width',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_social_icon_width',array(
		'label'	=> __('Icon Width','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_social_icon_settings',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_social_icon_height',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_social_icon_height',array(
		'label'	=> __('Icon Height','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_social_icon_settings',
		'type'=> 'text'
	));

	//Responsive Media Settings
	$wp_customize->add_section('accommodation_rental_responsive_media',array(
		'title'	=> esc_html__('Responsive Media','accommodation-rental'),
		'panel' => 'accommodation_rental_other_parent_panel',
	));

	$wp_customize->add_setting( 'accommodation_rental_stickyheader_hide_show',array(
	    'default' => 0,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  	));  
  	$wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_stickyheader_hide_show',array(
	    'label' => esc_html__( 'Show / Hide Sticky Header','accommodation-rental' ),
	    'section' => 'accommodation_rental_responsive_media'
  	)));

	$wp_customize->add_setting( 'accommodation_rental_responsive_preloader_hide',array(
        'default' => false,
        'transport' => 'refresh',
        'sanitize_callback' => 'accommodation_rental_switch_sanitization'
    ) );
    $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_responsive_preloader_hide',array(
        'label' => esc_html__( 'Show / Hide Preloader','accommodation-rental' ),
        'section' => 'accommodation_rental_responsive_media'
    )));

	  $wp_customize->add_setting( 'accommodation_rental_resp_slider_hide_show',array(
	    	'default' => 0,
	   	'transport' => 'refresh',
	    	'sanitize_callback' => 'accommodation_rental_switch_sanitization'
	  ));
	  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_resp_slider_hide_show',array(
	    	'label' => esc_html__( 'Show / Hide Slider','accommodation-rental' ),
	    	'section' => 'accommodation_rental_responsive_media'
	  )));

  $wp_customize->add_setting( 'accommodation_rental_sidebar_hide_show',array(
	'default' => 1,
	'transport' => 'refresh',
	'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_sidebar_hide_show',array(
    	'label' => esc_html__( 'Show / Hide Sidebar','accommodation-rental' ),
    	'section' => 'accommodation_rental_responsive_media'
  )));

  $wp_customize->add_setting( 'accommodation_rental_resp_scroll_top_hide_show',array(
	'default' => 1,
	'transport' => 'refresh',
	'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ));
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_resp_scroll_top_hide_show',array(
    	'label' => esc_html__( 'Show / Hide Scroll To Top','accommodation-rental' ),
    	'section' => 'accommodation_rental_responsive_media'
  )));

  $wp_customize->add_setting('accommodation_rental_resp_menu_toggle_btn_bg_color', array(
		'default'           => '#2264C6',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accommodation_rental_resp_menu_toggle_btn_bg_color', array(
		'label'    => __('Toggle Button Bg Color', 'accommodation-rental'),
		'section'  => 'accommodation_rental_responsive_media',
	)));

    $wp_customize->add_setting('accommodation_rental_res_open_menu_icon',array(
		'default'	=> 'fas fa-bars',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_res_open_menu_icon',array(
		'label'	=> __('Add Open Menu Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_responsive_media',
		'setting'	=> 'accommodation_rental_res_open_menu_icon',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting('accommodation_rental_res_close_menu_icon',array(
		'default'	=> 'fas fa-times',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Accommodation_Rental_Fontawesome_Icon_Chooser(
        $wp_customize,'accommodation_rental_res_close_menu_icon',array(
		'label'	=> __('Add Close Menu Icon','accommodation-rental'),
		'transport' => 'refresh',
		'section'	=> 'accommodation_rental_responsive_media',
		'setting'	=> 'accommodation_rental_res_close_menu_icon',
		'type'		=> 'icon'
	)));


    //Woocommerce settings
	$wp_customize->add_section('accommodation_rental_woocommerce_section', array(
		'title'    => __('WooCommerce Layout', 'accommodation-rental'),
		'priority' => null,
		'panel'    => 'woocommerce',
	));

	// Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'accommodation_rental_woocommerce_shop_page_sidebar', array( 'selector' => '.post-type-archive-product #sidebar', 
		'render_callback' => 'accommodation_rental_customize_partial_accommodation_rental_woocommerce_shop_page_sidebar', ) );

    // Woocommerce Shop Page Sidebar
	$wp_customize->add_setting( 'accommodation_rental_woocommerce_shop_page_sidebar',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
    ) );
    $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_woocommerce_shop_page_sidebar',array(
		'label' => esc_html__( 'Shop Page Sidebar','accommodation-rental' ),
		'section' => 'accommodation_rental_woocommerce_section'
    )));

    $wp_customize->add_setting('accommodation_rental_shop_page_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_shop_page_layout',array(
        'type' => 'select',
        'label' => __('Shop Page Sidebar Layout','accommodation-rental'),
        'section' => 'accommodation_rental_woocommerce_section',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','accommodation-rental'),
            'Right Sidebar' => __('Right Sidebar','accommodation-rental'),
        ),
	) );

    // Selective Refresh
	$wp_customize->selective_refresh->add_partial( 'accommodation_rental_woocommerce_single_product_page_sidebar', array( 'selector' => '.single-product #sidebar', 
		'render_callback' => 'accommodation_rental_customize_partial_accommodation_rental_woocommerce_single_product_page_sidebar', ) );

    //Woocommerce Single Product page Sidebar
	$wp_customize->add_setting( 'accommodation_rental_woocommerce_single_product_page_sidebar',array(
		'default' => 0,
		'transport' => 'refresh',
		'sanitize_callback' => 'accommodation_rental_switch_sanitization'
    ) );
    $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_woocommerce_single_product_page_sidebar',array(
		'label' => esc_html__( 'Show / Hide Single Product Sidebar','accommodation-rental' ),
		'section' => 'accommodation_rental_woocommerce_section'
    )));

   	$wp_customize->add_setting('accommodation_rental_single_product_layout',array(
        'default' => 'Right Sidebar',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_single_product_layout',array(
        'type' => 'select',
        'label' => __('Single Product Sidebar Layout','accommodation-rental'),
        'section' => 'accommodation_rental_woocommerce_section',
        'choices' => array(
            'Left Sidebar' => __('Left Sidebar','accommodation-rental'),
            'Right Sidebar' => __('Right Sidebar','accommodation-rental'),
        ),
	) );

    //Products per page
    $wp_customize->add_setting('accommodation_rental_products_per_page',array(
		'default'=> '9',
		'sanitize_callback'	=> 'accommodation_rental_sanitize_float'
	));
	$wp_customize->add_control('accommodation_rental_products_per_page',array(
		'label'	=> __('Products Per Page','accommodation-rental'),
		'description' => __('Display on shop page','accommodation-rental'),
		'input_attrs' => array(
            'step'             => 1,
			'min'              => 0,
			'max'              => 50,
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'number',
	));

    //Products per row
    $wp_customize->add_setting('accommodation_rental_products_per_row',array(
		'default'=> '3',
		'sanitize_callback'	=> 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_products_per_row',array(
		'label'	=> __('Products Per Row','accommodation-rental'),
		'description' => __('Display on shop page','accommodation-rental'),
		'choices' => array(
            '2' => '2',
			'3' => '3',
			'4' => '4',
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'select',
	));
	
	//Products padding
	$wp_customize->add_setting('accommodation_rental_products_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_products_padding_top_bottom',array(
		'label'	=> __('Products Padding Top Bottom','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_products_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_products_padding_left_right',array(
		'label'	=> __('Products Padding Left Right','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	//Products box shadow
	$wp_customize->add_setting( 'accommodation_rental_products_box_shadow', array(
		'default'              => '',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_products_box_shadow', array(
		'label'       => esc_html__( 'Products Box Shadow','accommodation-rental' ),
		'section'     => 'accommodation_rental_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Products border radius
    $wp_customize->add_setting( 'accommodation_rental_products_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_products_border_radius', array(
		'label'       => esc_html__( 'Products Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('accommodation_rental_products_btn_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_products_btn_padding_top_bottom',array(
		'label'	=> __('Products Button Padding Top Bottom','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_products_btn_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_products_btn_padding_left_right',array(
		'label'	=> __('Products Button Padding Left Right','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_products_button_border_radius', array(
		'default'              => '0',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_products_button_border_radius', array(
		'label'       => esc_html__( 'Products Button Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

	//Products Sale Badge
	$wp_customize->add_setting('accommodation_rental_woocommerce_sale_position',array(
        'default' => 'right',
        'sanitize_callback' => 'accommodation_rental_sanitize_choices'
	));
	$wp_customize->add_control('accommodation_rental_woocommerce_sale_position',array(
        'type' => 'select',
        'label' => __('Sale Badge Position','accommodation-rental'),
        'section' => 'accommodation_rental_woocommerce_section',
        'choices' => array(
            'left' => __('Left','accommodation-rental'),
            'right' => __('Right','accommodation-rental'),
        ),
	) );

	$wp_customize->add_setting('accommodation_rental_woocommerce_sale_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_woocommerce_sale_font_size',array(
		'label'	=> __('Sale Font Size','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_woocommerce_sale_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_woocommerce_sale_padding_top_bottom',array(
		'label'	=> __('Sale Padding Top Bottom','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('accommodation_rental_woocommerce_sale_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('accommodation_rental_woocommerce_sale_padding_left_right',array(
		'label'	=> __('Sale Padding Left Right','accommodation-rental'),
		'description'	=> __('Enter a value in pixels. Example:20px','accommodation-rental'),
		'input_attrs' => array(
            'placeholder' => __( '10px', 'accommodation-rental' ),
        ),
		'section'=> 'accommodation_rental_woocommerce_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting( 'accommodation_rental_woocommerce_sale_border_radius', array(
		'default'              => '100',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'accommodation_rental_sanitize_number_range'
	) );
	$wp_customize->add_control( 'accommodation_rental_woocommerce_sale_border_radius', array(
		'label'       => esc_html__( 'Sale Border Radius','accommodation-rental' ),
		'section'     => 'accommodation_rental_woocommerce_section',
		'type'        => 'range',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 50,
		),
	) );

    //Related Products
	$wp_customize->add_setting( 'accommodation_rental_related_product_show_hide',array(
    'default' => 1,
    'transport' => 'refresh',
    'sanitize_callback' => 'accommodation_rental_switch_sanitization'
  ) );
  $wp_customize->add_control( new Accommodation_Rental_Toggle_Switch_Custom_Control( $wp_customize, 'accommodation_rental_related_product_show_hide',array(
    'label' => esc_html__( 'Show / Hide Related product','accommodation-rental' ),
    'section' => 'accommodation_rental_woocommerce_section'
  )));

}

add_action( 'customize_register', 'accommodation_rental_customize_register' );

load_template( trailingslashit( get_template_directory() ) . '/inc/logo/logo-resizer.php' );

/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class Accommodation_Rental_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	*/
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/inc/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'Accommodation_Rental_Customize_Section_Pro' );

		// Register sections.
		$manager->add_section( new Accommodation_Rental_Customize_Section_Pro( $manager,'accommodation_rental_go_pro', array(
			'priority'   => 1,
			'title'    => esc_html__( 'ACCOMMODATION PRO', 'accommodation-rental' ),
			'pro_text' => esc_html__( 'UPGRADE PRO', 'accommodation-rental' ),
			'pro_url'  => esc_url('https://www.vwthemes.com/products/accommodation-wordpress-theme'),
		) )	);

		// Register sections.
		$manager->add_section(new Accommodation_Rental_Customize_Section_Pro($manager,'accommodation_rental_get_started_link',array(
			'priority'   => 1,
			'title'    => esc_html__( 'DOCUMENTATION', 'accommodation-rental' ),
			'pro_text' => esc_html__( 'DOCS', 'accommodation-rental' ),
			'pro_url'  => esc_url('https://preview.vwthemesdemo.com/docs/free-accommodation-rental/'),
		)));
	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script( 'accommodation-rental-customize-controls', trailingslashit( get_template_directory_uri() ) . '/assets/js/customize-controls.js', array( 'customize-controls' ) );

		wp_enqueue_style( 'accommodation-rental-customize-controls', trailingslashit( get_template_directory_uri() ) . '/assets/css/customize-controls.css' );
	}
}

// Doing this customizer thang!
Accommodation_Rental_Customize::get_instance();
