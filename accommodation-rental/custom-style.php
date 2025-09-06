<?php

	$accommodation_rental_custom_css= "";

	/*----------------------First highlight color-------------------*/

	$accommodation_rental_first_color = get_theme_mod('accommodation_rental_first_color');

	$accommodation_rental_custom_css = ''; 

	if($accommodation_rental_first_color != false){
		$accommodation_rental_custom_css .='.rating, .scrollup i, .middle-bar h6, #sidebar h3, #sidebar .widget_block h3, #sidebar h2, .pagination span, .pagination a, .post-nav-links span, .post-nav-links a, .woocommerce span.onsale , #footer .wp-block-search .wp-block-search__button, #sidebar .wp-block-search .wp-block-search__button, .pagination a:hover, .pagination .current, span.post-page-numbers.current, .post-nav-links a:hover,#footer input[type="submit"], #preloader, #footer-2, .slider-inner-content .slider-btn a, #slider-sec .owl-dot.active, .house-villa-category-sec button.button.mphb-book-button, button.button.mphb-button.mphb-confirm-reservation,button.button.btn.mphb-apply-coupon-code-button,.small-text:before, .small-text:after, .more-btn a, #comments input[type="submit"], #comments a.comment-reply-link, input[type="submit"], .woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .pro-button a, .woocommerce a.added_to_cart.wc-forward, nav.woocommerce-MyAccount-navigation ul li,.wp-block-tag-cloud a:hover,.breadcrumbs span,.breadcrumbs a, .post-categories li a,.wp-block-button__link,nav.navigation.posts-navigation .nav-previous a,nav.navigation.posts-navigation .nav-next a,#sidebar label.wp-block-search__label, #sidebar .wp-block-heading,.wc-block-components-order-summary .wc-block-components-order-summary-item__quantity, .wp-block-woocommerce-cart .wc-block-cart__submit-button, .wc-block-components-checkout-place-order-button, .wc-block-components-totals-coupon__button,.wp-block-woocommerce-cart .wc-block-cart__submit-button:hover, .wc-block-components-checkout-place-order-button:hover, #footer .tagcloud a:hover{';
			$accommodation_rental_custom_css .='background: '.esc_attr($accommodation_rental_first_color).';';
		$accommodation_rental_custom_css .='}';
	}

	if($accommodation_rental_first_color != false){
		$accommodation_rental_custom_css .='.wc-block-components-order-summary .wc-block-components-order-summary-item__quantity,.wp-block-woocommerce-empty-cart-block .wc-block-grid__product-onsale{';
			$accommodation_rental_custom_css .='background: '.esc_attr($accommodation_rental_first_color).' !important;';
		$accommodation_rental_custom_css .='}';
	}

	if($accommodation_rental_first_color != false){
		$accommodation_rental_custom_css .=' .single-post .post-info:hover a,#sidebar ul li:hover, .post-main-box:hover h3 a, #sidebar ul li a:hover, #footer li a:hover, .post-navigation a:hover .post-title, .post-navigation a:focus .post-title, .post-navigation a:hover, .post-navigation a:focus, .post-main-box:hover .post-info span a, .post-main-box:hover h2 a, .woocommerce .star-rating span, .woocommerce p.stars a, .woocommerce-message::before, .woocommerce-info::before, #slider .slider-btn a:hover, #slider .inner_carousel h1 a:hover, #slider .carousel-control-prev-icon, #slider .carousel-control-next-icon, .tags-bg a:hover,.main-navigation ul li.current_page_item, .main-navigation li a:hover, .main-navigation ul ul li a:hover, .main-navigation li a:focus, .main-navigation ul ul a:focus, .main-navigation ul ul a:hover, .small-text, a, .main-navigation ul li.current_page_item a, .main-navigation li a:hover,#sidebar .custom-social-icons a, #footer .custom-social-icons a,.post-navigation span.meta-nav:hover,.post-main-box:hover h2 a, .post-main-box:hover .post-info span a, .single-post .post-info:hover a, .middle-bar h6, .grid-post-main-box:hover h2 a, .grid-post-main-box:hover .post-info span a, .single-post .post-info:hover a, .middle-bar h6,p.site-title a:hover, .logo h1 a:hover{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_first_color).';';
		$accommodation_rental_custom_css .='}';
	}

	if($accommodation_rental_first_color != false){
		$accommodation_rental_custom_css .='a:focus span, a:focus, input[type="text"]:focus, input[type="email"]:focus, input[type="phno"]:focus, input[type="password"]:focus, input[type="search"]:focus, input[type="tel"]:focus, textarea:focus, input[type="submit"]:focus, #comments:focus, select:focus, button:focus, .main-navigation ul ul a:focus, .toggle-nav button:focus, .main-navigation a:focus, .toggle-nav button:focus, button.close:focus{';
			$accommodation_rental_custom_css .='outline:2px solid '.esc_attr($accommodation_rental_first_color).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	if($accommodation_rental_first_color != false){
		$accommodation_rental_custom_css .='.main-navigation ul ul, .home-page-header,.wp-block-woocommerce-empty-cart-block .wc-block-grid__product-onsale{';
			$accommodation_rental_custom_css .='border-bottom: 2px solid '.esc_attr($accommodation_rental_first_color).';';
		$accommodation_rental_custom_css .='}';
	}

	if($accommodation_rental_first_color != false){
		$accommodation_rental_custom_css .='.wp-block-woocommerce-empty-cart-block .wc-block-grid__product-onsale,#footer .tagcloud a:hover{';
			$accommodation_rental_custom_css .='border-color: '.esc_attr($accommodation_rental_first_color).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_custom_css .='@media screen and (max-width:1000px) {';
		if($accommodation_rental_first_color != false){
			$accommodation_rental_custom_css .='.toggle-nav i{
			background-color:'.esc_attr($accommodation_rental_first_color).';
			}';
		}
	$accommodation_rental_custom_css .='}';

	/*---------------------------Width Layout -------------------*/

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_width_option','Full Width');
    if($accommodation_rental_theme_lay == 'Boxed'){
		$accommodation_rental_custom_css .='body{';
			$accommodation_rental_custom_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='right: 100px;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.row.outer-logo{';
			$accommodation_rental_custom_css .='margin-left: 0px;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_theme_lay == 'Wide Width'){
		$accommodation_rental_custom_css .='body{';
			$accommodation_rental_custom_css .='width: 100%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='right: 30px;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.row.outer-logo{';
			$accommodation_rental_custom_css .='margin-left: 0px;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_theme_lay == 'Full Width'){
		$accommodation_rental_custom_css .='body{';
			$accommodation_rental_custom_css .='max-width: 100%;';
		$accommodation_rental_custom_css .='}';
	}

	/*---------------------------Slider Height ------------*/

	$accommodation_rental_slider_height = get_theme_mod('accommodation_rental_slider_height');
	if($accommodation_rental_slider_height != false){
		$accommodation_rental_custom_css .='#slider img{';
			$accommodation_rental_custom_css .='height: '.esc_attr($accommodation_rental_slider_height).';';
		$accommodation_rental_custom_css .='}';
	}

	/*----------------Responsive Media -----------------------*/

	$accommodation_rental_resp_stickyheader = get_theme_mod( 'accommodation_rental_stickyheader_hide_show',false);
	if($accommodation_rental_resp_stickyheader == true && get_theme_mod( 'accommodation_rental_sticky_header',false) != true){
    	$accommodation_rental_custom_css .='.header-fixed{';
			$accommodation_rental_custom_css .='position:static;';
		$accommodation_rental_custom_css .='} ';
	}
    if($accommodation_rental_resp_stickyheader == true){
    	$accommodation_rental_custom_css .='@media screen and (max-width:575px) {';
		$accommodation_rental_custom_css .='.header-fixed{';
			$accommodation_rental_custom_css .='position:fixed;';
		$accommodation_rental_custom_css .='} }';
	}else if($accommodation_rental_resp_stickyheader == false){
		$accommodation_rental_custom_css .='@media screen and (max-width:575px){';
		$accommodation_rental_custom_css .='.header-fixed{';
			$accommodation_rental_custom_css .='position:static;';
		$accommodation_rental_custom_css .='} }';
	}

	$accommodation_rental_resp_slider = get_theme_mod( 'accommodation_rental_resp_slider_hide_show',false);
	if($accommodation_rental_resp_slider == true && get_theme_mod( 'accommodation_rental_slider_hide_show', false) == false){
    	$accommodation_rental_custom_css .='#slider-sec{';
			$accommodation_rental_custom_css .='display:none;';
		$accommodation_rental_custom_css .='} ';
	}
    if($accommodation_rental_resp_slider == true){
    	$accommodation_rental_custom_css .='@media screen and (max-width:575px) {';
		$accommodation_rental_custom_css .='#slider-sec{';
			$accommodation_rental_custom_css .='display:block;';
		$accommodation_rental_custom_css .='} }';
	}else if($accommodation_rental_resp_slider == false){
		$accommodation_rental_custom_css .='@media screen and (max-width:575px) {';
		$accommodation_rental_custom_css .='#slider-sec{';
			$accommodation_rental_custom_css .='display:none;';
		$accommodation_rental_custom_css .='} }';
		$accommodation_rental_custom_css .='@media screen and (max-width:575px){';
		$accommodation_rental_custom_css .='.page-template-custom-home-page.admin-bar .homepageheader{';
			$accommodation_rental_custom_css .='margin-top: 45px;';
		$accommodation_rental_custom_css .='} }';
	}

	$accommodation_rental_resp_sidebar = get_theme_mod( 'accommodation_rental_sidebar_hide_show',true);
    if($accommodation_rental_resp_sidebar == true){
    	$accommodation_rental_custom_css .='@media screen and (max-width:575px) {';
		$accommodation_rental_custom_css .='#sidebar{';
			$accommodation_rental_custom_css .='display:block;';
		$accommodation_rental_custom_css .='} }';
	}else if($accommodation_rental_resp_sidebar == false){
		$accommodation_rental_custom_css .='@media screen and (max-width:575px) {';
		$accommodation_rental_custom_css .='#sidebar{';
			$accommodation_rental_custom_css .='display:none;';
		$accommodation_rental_custom_css .='} }';
	}

	$accommodation_rental_resp_scroll_top = get_theme_mod( 'accommodation_rental_resp_scroll_top_hide_show',true);
	if($accommodation_rental_resp_scroll_top == true && get_theme_mod( 'accommodation_rental_hide_show_scroll',true) == false){
    	$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='visibility:hidden !important;';
		$accommodation_rental_custom_css .='} ';
	}
    if($accommodation_rental_resp_scroll_top == true){
    	$accommodation_rental_custom_css .='@media screen and (max-width:575px) {';
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='visibility:visible !important;';
		$accommodation_rental_custom_css .='} }';
	}else if($accommodation_rental_resp_scroll_top == false){
		$accommodation_rental_custom_css .='@media screen and (max-width:575px){';
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='visibility:hidden !important;';
		$accommodation_rental_custom_css .='} }';
	}

	/*------------- Preloader Background Color  -------------------*/

	$accommodation_rental_preloader_bg_color = get_theme_mod('accommodation_rental_preloader_bg_color');
	if($accommodation_rental_preloader_bg_color != false){
		$accommodation_rental_custom_css .='#preloader{';
			$accommodation_rental_custom_css .='background-color: '.esc_attr($accommodation_rental_preloader_bg_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_preloader_border_color = get_theme_mod('accommodation_rental_preloader_border_color');
	if($accommodation_rental_preloader_border_color != false){
		$accommodation_rental_custom_css .='.loader-line{';
			$accommodation_rental_custom_css .='border-color: '.esc_attr($accommodation_rental_preloader_border_color).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_preloader_bg_img = get_theme_mod('accommodation_rental_preloader_bg_img');
	if($accommodation_rental_preloader_bg_img != false){
		$accommodation_rental_custom_css .='#preloader{';
			$accommodation_rental_custom_css .='background: url('.esc_attr($accommodation_rental_preloader_bg_img).');-webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover; background-size: cover;';
		$accommodation_rental_custom_css .='}';
	}

	/*------------------ Logo  -------------------*/

	$accommodation_rental_logo_padding = get_theme_mod('accommodation_rental_logo_padding');
	if($accommodation_rental_logo_padding != false){
		$accommodation_rental_custom_css .='.logo{';
			$accommodation_rental_custom_css .='padding: '.esc_attr($accommodation_rental_logo_padding).' !important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_logo_margin = get_theme_mod('accommodation_rental_logo_margin');
	if($accommodation_rental_logo_margin != false){
		$accommodation_rental_custom_css .='.logo{';
			$accommodation_rental_custom_css .='margin: '.esc_attr($accommodation_rental_logo_margin).';';
		$accommodation_rental_custom_css .='}';
	}

	// Site title Font Size
	$accommodation_rental_site_title_font_size = get_theme_mod('accommodation_rental_site_title_font_size');
	if($accommodation_rental_site_title_font_size != false){
		$accommodation_rental_custom_css .='.logo p.site-title, .logo h1{';
			$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_site_title_font_size).';';
		$accommodation_rental_custom_css .='}';
	}

	// Site tagline Font Size
	$accommodation_rental_site_tagline_font_size = get_theme_mod('accommodation_rental_site_tagline_font_size');
	if($accommodation_rental_site_tagline_font_size != false){
		$accommodation_rental_custom_css .='.logo p.site-description{';
			$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_site_tagline_font_size).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_site_title_color = get_theme_mod('accommodation_rental_site_title_color');
	if($accommodation_rental_site_title_color != false){
		$accommodation_rental_custom_css .='p.site-title a, .logo h1 a{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_site_title_color).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_site_tagline_color = get_theme_mod('accommodation_rental_site_tagline_color');
	if($accommodation_rental_site_tagline_color != false){
		$accommodation_rental_custom_css .='.logo p.site-description{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_site_tagline_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_logo_width = get_theme_mod('accommodation_rental_logo_width');
	if($accommodation_rental_logo_width != false){
		$accommodation_rental_custom_css .='.logo img{';
			$accommodation_rental_custom_css .='width: '.esc_attr($accommodation_rental_logo_width).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_logo_height = get_theme_mod('accommodation_rental_logo_height');
	if($accommodation_rental_logo_height != false){
		$accommodation_rental_custom_css .='.logo img{';
			$accommodation_rental_custom_css .='height: '.esc_attr($accommodation_rental_logo_height).';';
		$accommodation_rental_custom_css .='}';
	}

	/*----------------- Slider Content Layout -------------------*/

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_slider_content_option','Left');
    if($accommodation_rental_theme_lay == 'Left'){
		$accommodation_rental_custom_css .='#slider-sec .slider-inner-content{';
			$accommodation_rental_custom_css .='text-align:left; left: 15%;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_theme_lay == 'Center'){
		$accommodation_rental_custom_css .='#slider-sec .slider-inner-content{';
			$accommodation_rental_custom_css .='text-align:center; right: 45%; left: 20%;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_theme_lay == 'Right'){
		$accommodation_rental_custom_css .='#slider-sec .slider-inner-content{';
			$accommodation_rental_custom_css .='text-align:right; right: 38%; left: 20%;';
		$accommodation_rental_custom_css .='}';
	}

	/*------------- Slider Content Padding Settings ------------------*/

	$accommodation_rental_slider_content_padding_top_bottom = get_theme_mod('accommodation_rental_slider_content_padding_top_bottom');
	$accommodation_rental_slider_content_padding_left_right = get_theme_mod('accommodation_rental_slider_content_padding_left_right');
	if($accommodation_rental_slider_content_padding_top_bottom != false || $accommodation_rental_slider_content_padding_left_right != false){
		$accommodation_rental_custom_css .='#slider-sec .slider-inner-content{';
			$accommodation_rental_custom_css .='top: '.esc_attr($accommodation_rental_slider_content_padding_top_bottom).'; bottom: '.esc_attr($accommodation_rental_slider_content_padding_top_bottom).';left: '.esc_attr($accommodation_rental_slider_content_padding_left_right).';right: '.esc_attr($accommodation_rental_slider_content_padding_left_right).';';
		$accommodation_rental_custom_css .='}';
	}

	/*--------------------------- Slider Opacity -------------------*/

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_slider_opacity_color','0.5');
	if($accommodation_rental_theme_lay == '0'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.1'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.1';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.2'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.2';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.3'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.3';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.4'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.4';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.5'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.5';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.6'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.6';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.7'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.7';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.8'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.8';
		$accommodation_rental_custom_css .='}';
		}else if($accommodation_rental_theme_lay == '0.9'){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:0.9';
		$accommodation_rental_custom_css .='}';
		}

	/*---------------------- Slider Image Overlay ------------------------*/

	$accommodation_rental_slider_image_overlay = get_theme_mod('accommodation_rental_slider_image_overlay', true);
	if($accommodation_rental_slider_image_overlay == false){
		$accommodation_rental_custom_css .='#slider-sec img{';
			$accommodation_rental_custom_css .='opacity:1;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_slider_image_overlay_color = get_theme_mod('accommodation_rental_slider_image_overlay_color', true);
	if($accommodation_rental_slider_image_overlay_color != false){
		$accommodation_rental_custom_css .='#slider-sec .bx-image{';
			$accommodation_rental_custom_css .='background-color: '.esc_attr($accommodation_rental_slider_image_overlay_color).';';
		$accommodation_rental_custom_css .='}';
	}

	/*-------------- Copyright Alignment ----------------*/

	$accommodation_rental_footer_background_color = get_theme_mod('accommodation_rental_footer_background_color');
	if($accommodation_rental_footer_background_color != false){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background-color: '.esc_attr($accommodation_rental_footer_background_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_footer_widgets_heading = get_theme_mod( 'accommodation_rental_footer_widgets_heading','Left');
    if($accommodation_rental_footer_widgets_heading == 'Left'){
		$accommodation_rental_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
		$accommodation_rental_custom_css .='text-align: left;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_footer_widgets_heading == 'Center'){
		$accommodation_rental_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
			$accommodation_rental_custom_css .='text-align: center;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_footer_widgets_heading == 'Right'){
		$accommodation_rental_custom_css .='#footer h3, #footer .wp-block-search .wp-block-search__label{';
			$accommodation_rental_custom_css .='text-align: right;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_footer_widgets_content = get_theme_mod( 'accommodation_rental_footer_widgets_content','Left');
    if($accommodation_rental_footer_widgets_content == 'Left'){
		$accommodation_rental_custom_css .='#footer .widget{';
		$accommodation_rental_custom_css .='text-align: left;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_footer_widgets_content == 'Center'){
		$accommodation_rental_custom_css .='#footer .widget{';
			$accommodation_rental_custom_css .='text-align: center;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_footer_widgets_content == 'Right'){
		$accommodation_rental_custom_css .='#footer .widget{';
			$accommodation_rental_custom_css .='text-align: right;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_copyright_padding_top_bottom = get_theme_mod('accommodation_rental_copyright_padding_top_bottom');
	if($accommodation_rental_copyright_padding_top_bottom != false){
		$accommodation_rental_custom_css .='#footer-2{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_copyright_padding_top_bottom).'!important; padding-bottom: '.esc_attr($accommodation_rental_copyright_padding_top_bottom).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	/*-------------- Copyright Alignment ----------------*/

	$accommodation_rental_align_footer_social_icon = get_theme_mod('accommodation_rental_align_footer_social_icon');
	if($accommodation_rental_align_footer_social_icon != false){
		$accommodation_rental_custom_css .='.copyright .widget{';
			$accommodation_rental_custom_css .='text-align: '.esc_attr($accommodation_rental_align_footer_social_icon).';';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='
		@media screen and (max-width:720px) {
			.copyright .widget{';
			$accommodation_rental_custom_css .='text-align: center;} }';
	}

	$accommodation_rental_resp_stickycopyright = get_theme_mod( 'accommodation_rental_stickycopyright_hide_show',false);
	if($accommodation_rental_resp_stickycopyright == true && get_theme_mod( 'accommodation_rental_copyright_sticky',false) != true){
    	$accommodation_rental_custom_css .='.copyright-sticky{';
			$accommodation_rental_custom_css .='position:static;';
		$accommodation_rental_custom_css .='} ';
	}

	$accommodation_rental_footer_social_icons_font_size = get_theme_mod('accommodation_rental_footer_social_icons_font_size','16');
	$accommodation_rental_custom_css .='.copyright .widget i{';
		$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_footer_social_icons_font_size).'px;';
	$accommodation_rental_custom_css .='}';

	$accommodation_rental_copyright_alingment = get_theme_mod('accommodation_rental_copyright_alingment');
	if($accommodation_rental_copyright_alingment != false){
		$accommodation_rental_custom_css .='.copyright p{';
			$accommodation_rental_custom_css .='text-align: '.esc_attr($accommodation_rental_copyright_alingment).';';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='
		@media screen and (max-width:720px) {
			.copyright p{';
			$accommodation_rental_custom_css .='text-align: center;} }';
	}

	$accommodation_rental_footer_padding = get_theme_mod('accommodation_rental_footer_padding');
	if($accommodation_rental_footer_padding != false){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='padding: '.esc_attr($accommodation_rental_footer_padding).' 0;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_footer_background_image = get_theme_mod('accommodation_rental_footer_background_image');
	if($accommodation_rental_footer_background_image != false){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background: url('.esc_attr($accommodation_rental_footer_background_image).');background-size:cover;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_copyright_color = get_theme_mod('accommodation_rental_copyright_color');
	if($accommodation_rental_copyright_color != false){
		$accommodation_rental_custom_css .='#footer-2{';
			$accommodation_rental_custom_css .='background-color: '.esc_attr($accommodation_rental_copyright_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_img_footer','scroll');
	if($accommodation_rental_theme_lay == 'fixed'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background-attachment: fixed !important;';
		$accommodation_rental_custom_css .='}';
	}elseif ($accommodation_rental_theme_lay == 'scroll'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background-attachment: scroll !important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_footer_img_position = get_theme_mod('accommodation_rental_footer_img_position','center center');
	if($accommodation_rental_footer_img_position != false){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background-position: '.esc_attr($accommodation_rental_footer_img_position).'!important;';
		$accommodation_rental_custom_css .='}';
	} 

	/*----------------Sroll to top Settings ------------------*/

	$accommodation_rental_scroll_to_top_font_size = get_theme_mod('accommodation_rental_scroll_to_top_font_size');
	if($accommodation_rental_scroll_to_top_font_size != false){
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_scroll_to_top_font_size).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_scroll_to_top_padding = get_theme_mod('accommodation_rental_scroll_to_top_padding');
	$accommodation_rental_scroll_to_top_padding = get_theme_mod('accommodation_rental_scroll_to_top_padding');
	if($accommodation_rental_scroll_to_top_padding != false){
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_scroll_to_top_padding).';padding-bottom: '.esc_attr($accommodation_rental_scroll_to_top_padding).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_scroll_to_top_width = get_theme_mod('accommodation_rental_scroll_to_top_width');
	if($accommodation_rental_scroll_to_top_width != false){
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='width: '.esc_attr($accommodation_rental_scroll_to_top_width).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_scroll_to_top_height = get_theme_mod('accommodation_rental_scroll_to_top_height');
	if($accommodation_rental_scroll_to_top_height != false){
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='height: '.esc_attr($accommodation_rental_scroll_to_top_height).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_scroll_to_top_border_radius = get_theme_mod('accommodation_rental_scroll_to_top_border_radius');
	if($accommodation_rental_scroll_to_top_border_radius != false){
		$accommodation_rental_custom_css .='.scrollup i{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_scroll_to_top_border_radius).'px;';
		$accommodation_rental_custom_css .='}';
	}

	/*---------------------------Blog Layout -------------------*/

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_blog_layout_option','Default');
    if($accommodation_rental_theme_lay == 'Default'){
		$accommodation_rental_custom_css .='.post-main-box{';
			$accommodation_rental_custom_css .='';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_theme_lay == 'Center'){
		$accommodation_rental_custom_css .='.post-main-box, .post-main-box h2, .new-text p, .content-bttn{';
			$accommodation_rental_custom_css .='text-align:center;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.post-info{';
			$accommodation_rental_custom_css .='margin-top:10px;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.post-info hr{';
			$accommodation_rental_custom_css .='margin:15px auto;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_theme_lay == 'Left'){
		$accommodation_rental_custom_css .='.post-main-box, .post-main-box h2, .post-info, .new-text p, .content-bttn, #our-services p{';
			$accommodation_rental_custom_css .='text-align:Left;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.post-info hr{';
			$accommodation_rental_custom_css .='margin-bottom:10px;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.post-main-box h2{';
			$accommodation_rental_custom_css .='margin-top:10px;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='.service-text .more-btn{';
			$accommodation_rental_custom_css .='display:inline-block;';
		$accommodation_rental_custom_css .='}';
	} 

	/*--------------------- Blog Page Posts -------------------*/

	$accommodation_rental_blog_page_posts_settings = get_theme_mod( 'accommodation_rental_blog_page_posts_settings','Into Blocks');
    if($accommodation_rental_blog_page_posts_settings == 'Without Blocks'){
		$accommodation_rental_custom_css .='.post-main-box{';
			$accommodation_rental_custom_css .='box-shadow: none; border: none; margin:30px 0;';
		$accommodation_rental_custom_css .='}';
	}

	// featured image dimention
	$accommodation_rental_blog_post_featured_image_dimension = get_theme_mod('accommodation_rental_blog_post_featured_image_dimension', 'default');
	$accommodation_rental_blog_post_featured_image_custom_width = get_theme_mod('accommodation_rental_blog_post_featured_image_custom_width',250);
	$accommodation_rental_blog_post_featured_image_custom_height = get_theme_mod('accommodation_rental_blog_post_featured_image_custom_height',250);
	if($accommodation_rental_blog_post_featured_image_dimension == 'custom'){
		$accommodation_rental_custom_css .='.post-main-box img{';
			$accommodation_rental_custom_css .='width: '.esc_attr($accommodation_rental_blog_post_featured_image_custom_width).'; height: '.esc_attr($accommodation_rental_blog_post_featured_image_custom_height).';';
		$accommodation_rental_custom_css .='}';
	}

	/*---------------- Posts Settings ------------------*/

	$accommodation_rental_featured_image_border_radius = get_theme_mod('accommodation_rental_featured_image_border_radius', 0);
	if($accommodation_rental_featured_image_border_radius != false){
		$accommodation_rental_custom_css .='.box-image img, .feature-box img{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_featured_image_border_radius).'px;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_featured_image_box_shadow = get_theme_mod('accommodation_rental_featured_image_box_shadow',0);
	if($accommodation_rental_featured_image_box_shadow != false){
		$accommodation_rental_custom_css .='.box-image img, #content-vw img{';
			$accommodation_rental_custom_css .='box-shadow: '.esc_attr($accommodation_rental_featured_image_box_shadow).'px '.esc_attr($accommodation_rental_featured_image_box_shadow).'px '.esc_attr($accommodation_rental_featured_image_box_shadow).'px #cccccc;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_singlepost_image_box_shadow = get_theme_mod('accommodation_rental_singlepost_image_box_shadow',0);
	if($accommodation_rental_singlepost_image_box_shadow != false){
		$accommodation_rental_custom_css .='.feature-box img{';
			$accommodation_rental_custom_css .='box-shadow: '.esc_attr($accommodation_rental_singlepost_image_box_shadow).'px '.esc_attr($accommodation_rental_singlepost_image_box_shadow).'px '.esc_attr($accommodation_rental_singlepost_image_box_shadow).'px #cccccc;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_related_image_box_shadow = get_theme_mod('accommodation_rental_related_image_box_shadow',0);
	if($accommodation_rental_related_image_box_shadow != false){
		$accommodation_rental_custom_css .='.related-post .box-image img{';
			$accommodation_rental_custom_css .='box-shadow: '.esc_attr($accommodation_rental_related_image_box_shadow).'px '.esc_attr($accommodation_rental_related_image_box_shadow).'px '.esc_attr($accommodation_rental_related_image_box_shadow).'px #cccccc;';
		$accommodation_rental_custom_css .='}';
	}

	/*---------------- Button Settings ------------------*/

	$accommodation_rental_button_padding_top_bottom = get_theme_mod('accommodation_rental_button_padding_top_bottom');
	$accommodation_rental_button_padding_left_right = get_theme_mod('accommodation_rental_button_padding_left_right');
	if($accommodation_rental_button_padding_top_bottom != false || $accommodation_rental_button_padding_left_right != false){
		$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_button_padding_top_bottom).'!important;
			padding-bottom: '.esc_attr($accommodation_rental_button_padding_top_bottom).'!important;
			padding-left: '.esc_attr($accommodation_rental_button_padding_left_right).'!important;
			padding-right: '.esc_attr($accommodation_rental_button_padding_left_right).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_button_border_radius = get_theme_mod('accommodation_rental_button_border_radius');
	if($accommodation_rental_button_border_radius != false){
		$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_button_border_radius).'px !important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_button_font_size = get_theme_mod('accommodation_rental_button_font_size',14);
	$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
		$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_button_font_size).' !important;';
	$accommodation_rental_custom_css .='}';

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_button_text_transform','Capitalize');
	if($accommodation_rental_theme_lay == 'Capitalize'){
		$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
			$accommodation_rental_custom_css .='text-transform:Capitalize;';
		$accommodation_rental_custom_css .='}';
	}
	if($accommodation_rental_theme_lay == 'Lowercase'){
		$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
			$accommodation_rental_custom_css .='text-transform:Lowercase;';
		$accommodation_rental_custom_css .='}';
	}
	if($accommodation_rental_theme_lay == 'Uppercase'){
		$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
			$accommodation_rental_custom_css .='text-transform:Uppercase;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_button_letter_spacing = get_theme_mod('accommodation_rental_button_letter_spacing');
	$accommodation_rental_custom_css .='.post-main-box .more-btn a{';
		$accommodation_rental_custom_css .='letter-spacing: '.esc_attr($accommodation_rental_button_letter_spacing).';';
	$accommodation_rental_custom_css .='}';

	/*---------------- Single Blog Page Settings ------------------*/

	$accommodation_rental_single_blog_comment_title = get_theme_mod('accommodation_rental_single_blog_comment_title', 'Leave a Reply');
	if($accommodation_rental_single_blog_comment_title == ''){
		$accommodation_rental_custom_css .='#comments h2#reply-title {';
			$accommodation_rental_custom_css .='display: none;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_single_blog_comment_button_text = get_theme_mod('accommodation_rental_single_blog_comment_button_text', 'Post Comment');
	if($accommodation_rental_single_blog_comment_button_text == ''){
		$accommodation_rental_custom_css .='#comments p.form-submit {';
			$accommodation_rental_custom_css .='display: none;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_comment_width = get_theme_mod('accommodation_rental_single_blog_comment_width');
	if($accommodation_rental_comment_width != false){
		$accommodation_rental_custom_css .='#comments textarea{';
			$accommodation_rental_custom_css .='width: '.esc_attr($accommodation_rental_comment_width).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_single_blog_post_navigation_show_hide = get_theme_mod('accommodation_rental_single_blog_post_navigation_show_hide',true);
	if($accommodation_rental_single_blog_post_navigation_show_hide != true){
		$accommodation_rental_custom_css .='.post-navigation{';
			$accommodation_rental_custom_css .='display: none;';
		$accommodation_rental_custom_css .='}';
	}

	/*--------------------- Grid Posts Posts -------------------*/

	$accommodation_rental_display_grid_posts_settings = get_theme_mod( 'accommodation_rental_display_grid_posts_settings','Into Blocks');
    if($accommodation_rental_display_grid_posts_settings == 'Without Blocks'){
		$accommodation_rental_custom_css .='.grid-post-main-box{';
			$accommodation_rental_custom_css .='box-shadow: none; border: none; background:none;color:#fff;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_grid_featured_image_box_shadow = get_theme_mod('accommodation_rental_grid_featured_image_box_shadow',0);
	if($accommodation_rental_grid_featured_image_box_shadow != false){
		$accommodation_rental_custom_css .='.grid-post-main-box .box-image img, .grid-post-main-box .feature-box img, #content-vw img{';
			$accommodation_rental_custom_css .='box-shadow: '.esc_attr($accommodation_rental_grid_featured_image_box_shadow).'px '.esc_attr($accommodation_rental_grid_featured_image_box_shadow).'px '.esc_attr($accommodation_rental_grid_featured_image_box_shadow).'px #cccccc;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_grid_featured_image_border_radius = get_theme_mod('accommodation_rental_grid_featured_image_border_radius', 0);
	if($accommodation_rental_grid_featured_image_border_radius != false){
		$accommodation_rental_custom_css .='.grid-post-main-box .box-image img, .grid-post-main-box .feature-box img, #content-vw img{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_grid_featured_image_border_radius).'px;';
		$accommodation_rental_custom_css .='}';
	}

	/*--------------------- Blog Posts Posts -------------------*/

	$accommodation_rental_display_blog_posts_settings = get_theme_mod( 'accommodation_rental_display_blog_posts_settings','Into Blocks');
    if($accommodation_rental_display_blog_posts_settings == 'Without Blocks'){
		$accommodation_rental_custom_css .='.post-main-box{';
			$accommodation_rental_custom_css .='box-shadow: none; border: none; background:none;color:#fff;';
		$accommodation_rental_custom_css .='}';
	}

	/*----------------Social Icons Settings ------------------*/

	$accommodation_rental_social_icon_font_size = get_theme_mod('accommodation_rental_social_icon_font_size');
	if($accommodation_rental_social_icon_font_size != false){
		$accommodation_rental_custom_css .='#sidebar .custom-social-icons i{';
			$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_social_icon_font_size).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_social_icon_padding = get_theme_mod('accommodation_rental_social_icon_padding');
	if($accommodation_rental_social_icon_padding != false){
		$accommodation_rental_custom_css .='#sidebar .custom-social-icons i{';
			$accommodation_rental_custom_css .='padding: '.esc_attr($accommodation_rental_social_icon_padding).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_social_icon_width = get_theme_mod('accommodation_rental_social_icon_width');
	if($accommodation_rental_social_icon_width != false){
		$accommodation_rental_custom_css .='#sidebar .custom-social-icons i{';
			$accommodation_rental_custom_css .='width: '.esc_attr($accommodation_rental_social_icon_width).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_social_icon_height = get_theme_mod('accommodation_rental_social_icon_height');
	if($accommodation_rental_social_icon_height != false){
		$accommodation_rental_custom_css .='#sidebar .custom-social-icons i{';
			$accommodation_rental_custom_css .='height: '.esc_attr($accommodation_rental_social_icon_height).';';
		$accommodation_rental_custom_css .='}';
	}

	// Toggle background color

	$accommodation_rental_resp_menu_toggle_btn_bg_color = get_theme_mod('accommodation_rental_resp_menu_toggle_btn_bg_color');
	if($accommodation_rental_resp_menu_toggle_btn_bg_color != false){
		$accommodation_rental_custom_css .='.toggle-nav i,.sidenav .closebtn{';
			$accommodation_rental_custom_css .='background-color: '.esc_attr($accommodation_rental_resp_menu_toggle_btn_bg_color).'!important;';
		$accommodation_rental_custom_css .='}';
	} 

	// Header Background Color

	$accommodation_rental_header_background_color = get_theme_mod('accommodation_rental_header_background_color');
	if($accommodation_rental_header_background_color != false){
		$accommodation_rental_custom_css .='.topbar{';
			$accommodation_rental_custom_css .='background-color: '.esc_attr($accommodation_rental_header_background_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_header_img_position = get_theme_mod('accommodation_rental_header_img_position','center top');
	if($accommodation_rental_header_img_position != false){
		$accommodation_rental_custom_css .='.topbar{';
			$accommodation_rental_custom_css .='background-position: '.esc_attr($accommodation_rental_header_img_position).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	/*----------------Woocommerce Products Settings ------------------*/

	$accommodation_rental_related_product_show_hide = get_theme_mod('accommodation_rental_related_product_show_hide',true);
	if($accommodation_rental_related_product_show_hide != true){
		$accommodation_rental_custom_css .='.related.products{';
			$accommodation_rental_custom_css .='display: none;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_padding_top_bottom = get_theme_mod('accommodation_rental_products_padding_top_bottom');
	if($accommodation_rental_products_padding_top_bottom != false){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_products_padding_top_bottom).'!important; padding-bottom: '.esc_attr($accommodation_rental_products_padding_top_bottom).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_padding_left_right = get_theme_mod('accommodation_rental_products_padding_left_right');
	if($accommodation_rental_products_padding_left_right != false){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
			$accommodation_rental_custom_css .='padding-left: '.esc_attr($accommodation_rental_products_padding_left_right).'!important; padding-right: '.esc_attr($accommodation_rental_products_padding_left_right).'!important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_box_shadow = get_theme_mod('accommodation_rental_products_box_shadow');
	if($accommodation_rental_products_box_shadow != false){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
				$accommodation_rental_custom_css .='box-shadow: '.esc_attr($accommodation_rental_products_box_shadow).'px '.esc_attr($accommodation_rental_products_box_shadow).'px '.esc_attr($accommodation_rental_products_box_shadow).'px #ccc;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_border_radius = get_theme_mod('accommodation_rental_products_border_radius', 0);
	if($accommodation_rental_products_border_radius != false){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product, .woocommerce-page ul.products li.product{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_products_border_radius).'px;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_btn_padding_top_bottom = get_theme_mod('accommodation_rental_products_btn_padding_top_bottom');
	if($accommodation_rental_products_btn_padding_top_bottom != false){
		$accommodation_rental_custom_css .='.woocommerce a.button{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_products_btn_padding_top_bottom).' !important; padding-bottom: '.esc_attr($accommodation_rental_products_btn_padding_top_bottom).' !important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_btn_padding_left_right = get_theme_mod('accommodation_rental_products_btn_padding_left_right');
	if($accommodation_rental_products_btn_padding_left_right != false){
		$accommodation_rental_custom_css .='.woocommerce a.button{';
			$accommodation_rental_custom_css .='padding-left: '.esc_attr($accommodation_rental_products_btn_padding_left_right).' !important; padding-right: '.esc_attr($accommodation_rental_products_btn_padding_left_right).' !important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_products_button_border_radius = get_theme_mod('accommodation_rental_products_button_border_radius', 0);
	if($accommodation_rental_products_button_border_radius != false){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product .button, a.checkout-button.button.alt.wc-forward,.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_products_button_border_radius).'px;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_woocommerce_sale_position = get_theme_mod( 'accommodation_rental_woocommerce_sale_position','right');
    if($accommodation_rental_woocommerce_sale_position == 'left'){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product .onsale{';
			$accommodation_rental_custom_css .='left: -10px !important; right: auto !important;';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_woocommerce_sale_position == 'right'){
		$accommodation_rental_custom_css .='.woocommerce ul.products li.product .onsale{';
			$accommodation_rental_custom_css .='left: auto !important; right: 0 !important;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_woocommerce_sale_font_size = get_theme_mod('accommodation_rental_woocommerce_sale_font_size');
	if($accommodation_rental_woocommerce_sale_font_size != false){
		$accommodation_rental_custom_css .='.woocommerce span.onsale{';
			$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_woocommerce_sale_font_size).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_woocommerce_sale_padding_top_bottom = get_theme_mod('accommodation_rental_woocommerce_sale_padding_top_bottom');
	if($accommodation_rental_woocommerce_sale_padding_top_bottom != false){
		$accommodation_rental_custom_css .='.woocommerce span.onsale{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_woocommerce_sale_padding_top_bottom).'; padding-bottom: '.esc_attr($accommodation_rental_woocommerce_sale_padding_top_bottom).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_woocommerce_sale_padding_left_right = get_theme_mod('accommodation_rental_woocommerce_sale_padding_left_right');
	if($accommodation_rental_woocommerce_sale_padding_left_right != false){
		$accommodation_rental_custom_css .='.woocommerce span.onsale{';
			$accommodation_rental_custom_css .='padding-left: '.esc_attr($accommodation_rental_woocommerce_sale_padding_left_right).'; padding-right: '.esc_attr($accommodation_rental_woocommerce_sale_padding_left_right).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_woocommerce_sale_border_radius = get_theme_mod('accommodation_rental_woocommerce_sale_border_radius', 100);
	if($accommodation_rental_woocommerce_sale_border_radius != false){
		$accommodation_rental_custom_css .='.woocommerce span.onsale{';
			$accommodation_rental_custom_css .='border-radius: '.esc_attr($accommodation_rental_woocommerce_sale_border_radius).'px;';
		$accommodation_rental_custom_css .='}';
	}

	/*-------------- Sticky Header Padding ----------------*/

	$accommodation_rental_sticky_header_padding = get_theme_mod('accommodation_rental_sticky_header_padding');
	if($accommodation_rental_sticky_header_padding != false){
		$accommodation_rental_custom_css .='.header-fixed{';
			$accommodation_rental_custom_css .='padding: '.esc_attr($accommodation_rental_sticky_header_padding).'!important;';
		$accommodation_rental_custom_css .='}';
	}

// menus
$accommodation_rental_topbar_padding_top_bottom = get_theme_mod('accommodation_rental_topbar_padding_top_bottom');
	if($accommodation_rental_topbar_padding_top_bottom != false){
		$accommodation_rental_custom_css .='#topbar{';
			$accommodation_rental_custom_css .='padding-top: '.esc_attr($accommodation_rental_topbar_padding_top_bottom).'; padding-bottom: '.esc_attr($accommodation_rental_topbar_padding_top_bottom).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_navigation_menu_font_size = get_theme_mod('accommodation_rental_navigation_menu_font_size');
	if($accommodation_rental_navigation_menu_font_size != false){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_navigation_menu_font_size).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_navigation_menu_font_weight = get_theme_mod('accommodation_rental_navigation_menu_font_weight','500');
	if($accommodation_rental_navigation_menu_font_weight != false){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='font-weight: '.esc_attr($accommodation_rental_navigation_menu_font_weight).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_menu_text_transform','Capitalize');
	if($accommodation_rental_theme_lay == 'Capitalize'){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='text-transform:Capitalize;';
		$accommodation_rental_custom_css .='}';
	}
	if($accommodation_rental_theme_lay == 'Lowercase'){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='text-transform:Lowercase;';
		$accommodation_rental_custom_css .='}';
	}
	if($accommodation_rental_theme_lay == 'Uppercase'){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='text-transform:Uppercase;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_header_menus_color = get_theme_mod('accommodation_rental_header_menus_color');
	if($accommodation_rental_header_menus_color != false){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_header_menus_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_header_menus_hover_color = get_theme_mod('accommodation_rental_header_menus_hover_color');
	if($accommodation_rental_header_menus_hover_color != false){
		$accommodation_rental_custom_css .='.main-navigation a:hover{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_header_menus_hover_color).'!important;'; 
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_header_submenus_color = get_theme_mod('accommodation_rental_header_submenus_color');
	if($accommodation_rental_header_submenus_color != false){
		$accommodation_rental_custom_css .='.main-navigation ul ul a{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_header_submenus_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_header_submenus_hover_color = get_theme_mod('accommodation_rental_header_submenus_hover_color');
	if($accommodation_rental_header_submenus_hover_color != false){
		$accommodation_rental_custom_css .='.main-navigation ul.sub-menu a:hover{';
			$accommodation_rental_custom_css .='color: '.esc_attr($accommodation_rental_header_submenus_hover_color).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_menus_item = get_theme_mod( 'accommodation_rental_menus_item_style','None');
    if($accommodation_rental_menus_item == 'None'){
		$accommodation_rental_custom_css .='.main-navigation a{';
			$accommodation_rental_custom_css .='';
		$accommodation_rental_custom_css .='}';
	}else if($accommodation_rental_menus_item == 'Zoom In'){
		$accommodation_rental_custom_css .='.main-navigation a:hover{';
			$accommodation_rental_custom_css .='transition: all 0.3s ease-in-out !important; transform: scale(1.2) !important;';
		$accommodation_rental_custom_css .='}';
	}

	/*---------------------------Footer Style -------------------*/

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_footer_template','accommodation_rental-footer-one');
    if($accommodation_rental_theme_lay == 'accommodation_rental-footer-one'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='';
		$accommodation_rental_custom_css .='}';

	}else if($accommodation_rental_theme_lay == 'accommodation_rental-footer-two'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background: linear-gradient(to right, #f9f8ff, #dedafa);';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='#footer p, #footer li a, #footer, #footer h3, #footer a.rsswidget, #footer #wp-calendar a, .copyright a, #footer .custom_details, #footer ins span, #footer .tagcloud a, .main-inner-box span.entry-date a, nav.woocommerce-MyAccount-navigation ul li:hover a, #footer ul li a, #footer table, #footer th, #footer td, #footer caption, #sidebar caption,#footer nav.wp-calendar-nav a,#footer .search-form .search-field{';
			$accommodation_rental_custom_css .='color:#000;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='#footer ul li::before{';
			$accommodation_rental_custom_css .='background:#000;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='#footer table, #footer th, #footer td,#footer .search-form .search-field,#footer .tagcloud a{';
			$accommodation_rental_custom_css .='border: 1px solid #000;';
		$accommodation_rental_custom_css .='}';

	}else if($accommodation_rental_theme_lay == 'accommodation_rental-footer-three'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background: #232524;';
		$accommodation_rental_custom_css .='}';
	}
	else if($accommodation_rental_theme_lay == 'accommodation_rental-footer-four'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background: #f7f7f7;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='#footer p, #footer li a, #footer, #footer h3, #footer a.rsswidget, #footer #wp-calendar a, .copyright a, #footer .custom_details, #footer ins span, #footer .tagcloud a, .main-inner-box span.entry-date a, nav.woocommerce-MyAccount-navigation ul li:hover a, #footer ul li a, #footer table, #footer th, #footer td, #footer caption, #sidebar caption,#footer nav.wp-calendar-nav a,#footer .search-form .search-field{';
			$accommodation_rental_custom_css .='color:#000;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='#footer ul li::before{';
			$accommodation_rental_custom_css .='background:#000;';
		$accommodation_rental_custom_css .='}';
		$accommodation_rental_custom_css .='#footer table, #footer th, #footer td,#footer .search-form .search-field,#footer .tagcloud a{';
			$accommodation_rental_custom_css .='border: 1px solid #000;';
		$accommodation_rental_custom_css .='}';
	}
	else if($accommodation_rental_theme_lay == 'accommodation_rental-footer-five'){
		$accommodation_rental_custom_css .='#footer{';
			$accommodation_rental_custom_css .='background: linear-gradient(to right, #01093a, #2d0b00);';
		$accommodation_rental_custom_css .='}';
	}

	/*---------------- Footer Settings ------------------*/

	$accommodation_rental_button_footer_heading_letter_spacing = get_theme_mod('accommodation_rental_button_footer_heading_letter_spacing',1);
	$accommodation_rental_custom_css .='#footer h3, a.rsswidget.rss-widget-title{';
		$accommodation_rental_custom_css .='letter-spacing: '.esc_attr($accommodation_rental_button_footer_heading_letter_spacing).'px;';
	$accommodation_rental_custom_css .='}';

	$accommodation_rental_button_footer_font_size = get_theme_mod('accommodation_rental_button_footer_font_size','30');
	$accommodation_rental_custom_css .='#footer h3, a.rsswidget.rss-widget-title{';
		$accommodation_rental_custom_css .='font-size: '.esc_attr($accommodation_rental_button_footer_font_size).'px;';
	$accommodation_rental_custom_css .='}';

	$accommodation_rental_theme_lay = get_theme_mod( 'accommodation_rental_button_footer_text_transform','Capitalize');
	if($accommodation_rental_theme_lay == 'Capitalize'){
		$accommodation_rental_custom_css .='#footer h3{';
			$accommodation_rental_custom_css .='text-transform:Capitalize;';
		$accommodation_rental_custom_css .='}';
	}
	if($accommodation_rental_theme_lay == 'Lowercase'){
		$accommodation_rental_custom_css .='#footer h3, a.rsswidget.rss-widget-title{';
			$accommodation_rental_custom_css .='text-transform:Lowercase;';
		$accommodation_rental_custom_css .='}';
	}
	if($accommodation_rental_theme_lay == 'Uppercase'){
		$accommodation_rental_custom_css .='#footer h3, a.rsswidget.rss-widget-title{';
			$accommodation_rental_custom_css .='text-transform:Uppercase;';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_footer_heading_weight = get_theme_mod('accommodation_rental_footer_heading_weight','600');
	if($accommodation_rental_footer_heading_weight != false){
		$accommodation_rental_custom_css .='#footer h3, a.rsswidget.rss-widget-title{';
			$accommodation_rental_custom_css .='font-weight: '.esc_attr($accommodation_rental_footer_heading_weight).';';
		$accommodation_rental_custom_css .='}';
	}

	$accommodation_rental_responsive_preloader_hide = get_theme_mod('accommodation_rental_responsive_preloader_hide',false);
	if($accommodation_rental_responsive_preloader_hide == true && get_theme_mod('accommodation_rental_loader_enable',false) == false){
		$accommodation_rental_custom_css .='@media screen and (min-width:575px){
			#preloader{';
			$accommodation_rental_custom_css .='display:none !important;';
		$accommodation_rental_custom_css .='} }';
	}

	if($accommodation_rental_responsive_preloader_hide == false){
		$accommodation_rental_custom_css .='@media screen and (max-width:575px){
			#preloader{';
			$accommodation_rental_custom_css .='display:none !important;';
		$accommodation_rental_custom_css .='} }';
	}

	$accommodation_rental_breadcrumbs_alignment = get_theme_mod( 'accommodation_rental_breadcrumbs_alignment','Left');
    if($accommodation_rental_breadcrumbs_alignment == 'Left'){
    	$accommodation_rental_custom_css .='@media screen and (min-width:768px) {';
		$accommodation_rental_custom_css .='.breadcrumbs{';
			$accommodation_rental_custom_css .='text-align:start;';
		$accommodation_rental_custom_css .='}}';
	}else if($accommodation_rental_breadcrumbs_alignment == 'Center'){
		$accommodation_rental_custom_css .='@media screen and (min-width:768px) {';
		$accommodation_rental_custom_css .='.breadcrumbs{';
			$accommodation_rental_custom_css .='text-align:center;';
		$accommodation_rental_custom_css .='}}';
	}else if($accommodation_rental_breadcrumbs_alignment == 'Right'){
		$accommodation_rental_custom_css .='@media screen and (min-width:768px) {';
		$accommodation_rental_custom_css .='.breadcrumbs{';
			$accommodation_rental_custom_css .='text-align:end;';
		$accommodation_rental_custom_css .='}}';
	}




