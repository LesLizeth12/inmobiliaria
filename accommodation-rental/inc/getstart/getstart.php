<?php
//about theme info
add_action( 'admin_menu', 'accommodation_rental_gettingstarted' );
function accommodation_rental_gettingstarted() {
	add_theme_page( esc_html__('About Accommodation Rental ', 'accommodation-rental'), esc_html__('About Accommodation Rental ', 'accommodation-rental'), 'edit_theme_options', 'accommodation_rental_guide', 'accommodation_rental_mostrar_guide');
}

// Add a Custom CSS file to WP Admin Area
function accommodation_rental_admin_theme_style() {
	wp_enqueue_style('accommodation-rental-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/getstart/getstart.css');
	wp_enqueue_script('accommodation-rental-tabs', esc_url(get_template_directory_uri()) . '/inc/getstart/js/tab.js');
}
add_action('admin_enqueue_scripts', 'accommodation_rental_admin_theme_style');

//guidline for about theme
function accommodation_rental_mostrar_guide() { 
	//custom function about theme customizer
	$accommodation_rental_return = add_query_arg( array()) ;
	$accommodation_rental_theme = wp_get_theme( 'accommodation-rental' );
?>

<div class="wrapper-info">
    <div class="col-left sshot-section">
    	<h2><?php esc_html_e( 'Welcome to Accommodation Rental ', 'accommodation-rental' ); ?> <span class="version"><?php esc_html_e( 'Version', 'accommodation-rental' ); ?>: <?php echo esc_html($accommodation_rental_theme['Version']);?></span></h2>
    	<p><?php esc_html_e('All our WordPress themes are modern, minimalist, 100% responsive, seo-friendly,feature-rich, and multipurpose that best suit designers, bloggers and other professionals who are working in the creative fields.','accommodation-rental'); ?></p>
    </div>
    <div class="col-right coupen-section">
    	<div class="logo-section">
			<img src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png" alt="" />
		</div>
		<div class="logo-right">			
			<div class="update-now">
				<div class="theme-info">
					<div class="theme-info-left">
						<h2><?php esc_html_e('TRY PREMIUM','accommodation-rental'); ?></h2>
						<h4><?php esc_html_e('ACCOMMODATION RENTAL THEME','accommodation-rental'); ?></h4>
					</div>	
					<div class="theme-info-right"></div>
				</div>	
				<div class="dicount-row">
					<div class="disc-sec">	
						<h5 class="disc-text"><?php esc_html_e('GET THE FLAT DISCOUNT OF','accommodation-rental'); ?></h5>
						<h1 class="disc-per"><?php esc_html_e('20%','accommodation-rental'); ?></h1>	
					</div>
					<div class="coupen-info">
						<h5 class="coupen-code"><?php esc_html_e('"VWPRO20"','accommodation-rental'); ?></h5>
						<h5 class="coupen-text"><?php esc_html_e('USE COUPON CODE','accommodation-rental'); ?></h5>
						<div class="info-link">						
							<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_BUY_NOW ); ?>" target="_blank"> <?php esc_html_e( 'UPGRADE TO PRO', 'accommodation-rental' ); ?></a>
						</div>	
					</div>	
				</div>				
			</div>
		</div> 

    </div>

    <div class="tab-sec">
    	<div class="tab">
			<button class="tablinks" onclick="accommodation_rental_open_tab(event, 'lite_theme')"><?php esc_html_e( 'Setup With Customizer', 'accommodation-rental' ); ?></button>
			
			<button class="tablinks" onclick="accommodation_rental_open_tab(event, 'theme_pro')"><?php esc_html_e( 'Get Premium', 'accommodation-rental' ); ?></button>
		  	<button class="tablinks" onclick="accommodation_rental_open_tab(event, 'free_pro')"><?php esc_html_e( 'Free Vs Premium', 'accommodation-rental' ); ?></button>
		  	<button class="tablinks" onclick="accommodation_rental_open_tab(event, 'get_bundle')"><?php esc_html_e( 'Get 250+ Themes Bundle at $99', 'accommodation-rental' ); ?></button>
		</div>

		<?php 
			$accommodation_rental_plugin_custom_css = '';
			if(class_exists('Ibtana_Visual_Editor_Menu_Class')){
				$accommodation_rental_plugin_custom_css ='display: block';
			}
		?>
		<div id="lite_theme" class="tabcontent open">
			<?php  if(!class_exists('Ibtana_Visual_Editor_Menu_Class')){ 
				$plugin_ins = Accommodation_Rental_Plugin_Activation_Settings::get_instance();
				$accommodation_rental_actions = $plugin_ins->recommended_actions;
				?>
				<div class="accommodation-rental-recommended-plugins">
				    <div class="accommodation-rental-action-list">
				        <?php if ($accommodation_rental_actions): foreach ($accommodation_rental_actions as $key => $accommodation_rental_actionValue): ?>
				                <div class="accommodation-rental-action" id="<?php echo esc_attr($accommodation_rental_actionValue['id']);?>">
			                        <div class="action-inner">
			                            <h3 class="action-title"><?php echo esc_html($accommodation_rental_actionValue['title']); ?></h3>
			                            <div class="action-desc"><?php echo esc_html($accommodation_rental_actionValue['desc']); ?></div>
			                            <?php echo wp_kses_post($accommodation_rental_actionValue['link']); ?>
			                            <a class="ibtana-skip-btn" get-start-tab-id="lite-theme-tab" href="javascript:void(0);"><?php esc_html_e('Skip','accommodation-rental'); ?></a>
			                        </div>
				                </div>
				            <?php endforeach;
				        endif; ?>
				    </div>
				</div>
			<?php } ?>
			<div class="lite-theme-tab" style="<?php echo esc_attr($accommodation_rental_plugin_custom_css); ?>">
				<h3><?php esc_html_e( 'Lite Theme Information', 'accommodation-rental' ); ?></h3>
				<hr class="h3hr">
				<p><?php esc_html_e('Accommodation Rental is a versatile and powerful WordPress theme designed specifically for individuals and businesses involved in the hospitality and accommodation industry. This theme caters to a wide range of users, including vacation rental owners, property managers, bed and breakfast establishments, hotels, and travel agencies. One of the key features of the Accommodation Rental theme is its user-friendly interface, making it easy for anyone to set up and manage an online booking platform. Whether you deal in a single property,Accommodation, Rental, Hospitality, Property, Lodging, portfolio of rentals, estate brokers, realtors, websites, apartment,home booking, motels, lodges, restaurants, guest house, cafe, lodge, holiday homes, rental services, personal blog, Commercial, Development, Brokerage or an interior designers this theme provides a seamless and efficient way to showcase your accommodations and attract potential guests. With its customizable layout options, you can showcase high-quality images, highlight key features, and provide detailed descriptions of each property. The Accommodation Rental theme also offers robust booking and reservation management features. It allows you to set availability calendars, define pricing and seasonal rates, and accept online bookings and payments. This streamlines the booking process for both you and your guests, providing a convenient and secure way to manage reservations. To make these features and customization the Accomodation Renatl uses Popular plugins such as Ibtana Website Builder, Contact Form 7, LoginPress, Classic Widgets and Hotel Booking Lite. The theme can also be integrated with popular third-party booking platforms and property management systems to further enhance its functionality. Whether you own a vacation rental property, manage a hotel chain, or operate a travel agency, the Accommodation Rental WordPress theme empowers you to showcase your accommodations, streamline bookings, and provide a seamless user experience for your guests. ','accommodation-rental'); ?></p>
			  	<div class="col-left-inner">
			  		<h4><?php esc_html_e( 'Theme Documentation', 'accommodation-rental' ); ?></h4>
					<p><?php esc_html_e( 'If you need any assistance regarding setting up and configuring the Theme, our documentation is there.', 'accommodation-rental' ); ?></p>
					<div class="info-link">
						<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_FREE_THEME_DOC ); ?>" target="_blank"> <?php esc_html_e( 'Documentation', 'accommodation-rental' ); ?></a>
					</div>
					<hr>
					<h4><?php esc_html_e('Theme Customizer', 'accommodation-rental'); ?></h4>
					<p> <?php esc_html_e('To begin customizing your website, start by clicking "Customize".', 'accommodation-rental'); ?></p>
					<div class="info-link">
						<a target="_blank" href="<?php echo esc_url( admin_url('customize.php') ); ?>"><?php esc_html_e('Customizing', 'accommodation-rental'); ?></a>
					</div>
					<hr>
					<h4><?php esc_html_e('Having Trouble, Need Support?', 'accommodation-rental'); ?></h4>
					<p> <?php esc_html_e('Our dedicated team is well prepared to help you out in case of queries and doubts regarding our theme.', 'accommodation-rental'); ?></p>
					<div class="info-link">
						<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support Forum', 'accommodation-rental'); ?></a>
					</div>
					<hr>
					<h4><?php esc_html_e('Reviews & Testimonials', 'accommodation-rental'); ?></h4>
					<p> <?php esc_html_e('All the features and aspects of this WordPress Theme are phenomenal. I\'d recommend this theme to all.', 'accommodation-rental'); ?></p>
					<div class="info-link">
						<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_REVIEW ); ?>" target="_blank"><?php esc_html_e('Reviews', 'accommodation-rental'); ?></a>
					</div>

					<div class="link-customizer">
						<h3><?php esc_html_e( 'Link to customizer', 'accommodation-rental' ); ?></h3>
						<hr class="h3hr">
						<div class="first-row">
							<div class="row-box">
								<div class="row-box1">
									<span class="dashicons dashicons-buddicons-buddypress-logo"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[control]=custom_logo') ); ?>" target="_blank"><?php esc_html_e('Upload your logo','accommodation-rental'); ?></a>
								</div>
								<div class="row-box2">
									<span class="dashicons dashicons-format-gallery"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=accommodation_rental_post_settings') ); ?>" target="_blank"><?php esc_html_e('Post settings','accommodation-rental'); ?></a>
								</div>
							</div>

							<div class="row-box">
								<div class="row-box1">
									<span class="dashicons dashicons-slides"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=accommodation_rental_slidersettings') ); ?>" target="_blank"><?php esc_html_e('Slider Settings','accommodation-rental'); ?></a>
								</div>
								<div class="row-box2">
									<span class="dashicons dashicons-category"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=accommodation_rental_house_villa_section') ); ?>" target="_blank"><?php esc_html_e('Featured Villa Section','accommodation-rental'); ?></a>
								</div>
							</div>
						
							<div class="row-box">
								<div class="row-box1">
									<span class="dashicons dashicons-menu"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[panel]=nav_menus') ); ?>" target="_blank"><?php esc_html_e('Menus','accommodation-rental'); ?></a>
								</div>
								<div class="row-box2">
									<span class="dashicons dashicons-screenoptions"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[panel]=widgets') ); ?>" target="_blank"><?php esc_html_e('Footer Widget','accommodation-rental'); ?></a>
								</div>
							</div>
							
							<div class="row-box">
								<div class="row-box1">
									<span class="dashicons dashicons-admin-generic"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=accommodation_rental_left_right') ); ?>" target="_blank"><?php esc_html_e('General Settings','accommodation-rental'); ?></a>
								</div>
								<div class="row-box2">
									<span class="dashicons dashicons-text-page"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=accommodation_rental_footer') ); ?>" target="_blank"><?php esc_html_e('Footer Text','accommodation-rental'); ?></a>
								</div>
							</div>
						</div>
					</div>
			  	</div>
				<div class="col-right-inner">
					<h3 class="page-template"><?php esc_html_e('How to set up Home Page Template','accommodation-rental'); ?></h3>
				  	<hr class="h3hr">
					<p><?php esc_html_e('Follow these instructions to setup Home page.','accommodation-rental'); ?></p>
                  	<p><span class="strong"><?php esc_html_e('1. Create a new page :','accommodation-rental'); ?></span><?php esc_html_e(' Go to ','accommodation-rental'); ?>
					  	<b><?php esc_html_e(' Dashboard >> Pages >> Add New Page','accommodation-rental'); ?></b></p>
                  	<p><?php esc_html_e('Name it as "Home" then select the template "Custom Home Page".','accommodation-rental'); ?></p>
                  	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/home-page-template.png" alt="" />
                  	<p><span class="strong"><?php esc_html_e('2. Set the front page:','accommodation-rental'); ?></span><?php esc_html_e(' Go to ','accommodation-rental'); ?>
					  	<b><?php esc_html_e(' Settings >> Reading ','accommodation-rental'); ?></b></p>
				  	<p><?php esc_html_e('Select the option of Static Page, now select the page you created to be the homepage, while another page to be your default page.','accommodation-rental'); ?></p>
                  	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/set-front-page.png" alt="" />
                  	<p><?php esc_html_e(' Once you are done with setup, then follow the','accommodation-rental'); ?> <a class="doc-links" href="<?php echo esc_url( ACCOMMODATION_RENTAL_FREE_THEME_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation','accommodation-rental'); ?></a></p>
			  	</div>
			</div>
		</div>


		<div id="theme_pro" class="tabcontent">
		  	<h3><?php esc_html_e( 'Premium Theme Information', 'accommodation-rental' ); ?></h3>
			<hr class="h3hr">
		    <div class="col-left-pro">
		    	<p><?php esc_html_e('The Accommodation WordPress Theme is a premium and feature-rich theme designed specifically for businesses in the hospitality industry. With its stunning visual design and comprehensive functionality, this theme offers everything you need to create a captivating and user-friendly website for your accommodations. The theme boasts a clean and modern layout that is visually appealing and easy to navigate, ensuring a seamless browsing experience for your potential guests. Its responsive design guarantees that your website will adapt perfectly to any screen size. In terms of functionality, the Accommodation WordPress Theme offers a wide range of features that will enhance the user experience and streamline your business operations. It includes an advanced booking system that allows your guests to easily check availability, choose their desired dates, and make reservations directly from your website. You can customize the booking process to meet your specific needs, whether its requiring a deposit or offering additional services.','accommodation-rental'); ?></p>
		    	
		    </div>
		    <div class="col-right-pro">
		    	<div class="pro-links">
			    	<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'accommodation-rental'); ?></a>
					<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Pro', 'accommodation-rental'); ?></a>
					<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Pro Documentation', 'accommodation-rental'); ?></a>
					<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_THEME_BUNDLE_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Get 250+ Themes Bundle at $99', 'accommodation-rental'); ?></a>
				</div>
		    	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/responsive.png" alt="" />
		    </div>
		    
		</div>

		<div id="free_pro" class="tabcontent">
		  	<div class="featurebox">
			    <h3><?php esc_html_e( 'Theme Features', 'accommodation-rental' ); ?></h3>
				<hr class="h3hr">
				<div class="table-image">
					<table class="tablebox">
						<thead>
							<tr>
								<th></th>
								<th><?php esc_html_e('Free Themes', 'accommodation-rental'); ?></th>
								<th><?php esc_html_e('Premium Themes', 'accommodation-rental'); ?></th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td><?php esc_html_e('Theme Customization', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Responsive Design', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Logo Upload', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Social Media Links', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Slider Settings', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Number of Slides', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('3', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('Unlimited', 'accommodation-rental'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Template Pages', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('1', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('12', 'accommodation-rental'); ?></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Home Page Template', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('1', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('1', 'accommodation-rental'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Theme sections', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('2', 'accommodation-rental'); ?></td>
								<td class="table-img"><?php esc_html_e('11', 'accommodation-rental'); ?></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Contact us Page Template', 'accommodation-rental'); ?></td>
								<td class="table-img">0</td>
								<td class="table-img"><?php esc_html_e('1', 'accommodation-rental'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Blog Templates & Layout', 'accommodation-rental'); ?></td>
								<td class="table-img">0</td>
								<td class="table-img"><?php esc_html_e('3(Full width/Left/Right Sidebar)', 'accommodation-rental'); ?></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Page Templates & Layout', 'accommodation-rental'); ?></td>
								<td class="table-img">0</td>
								<td class="table-img"><?php esc_html_e('2(Left/Right Sidebar)', 'accommodation-rental'); ?></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Detailed Listing Page', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Search Hotels According To Location', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Color Pallete For Particular Sections', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Global Color Option', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Section Reordering', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Demo Importer', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Allow To Set Site Title, Tagline, Logo', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Enable Disable Options On All Sections, Logo', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Full Documentation', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Latest WordPress Compatibility', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Woo-Commerce Compatibility', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Support 3rd Party Plugins', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Secure and Optimized Code', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Exclusive Functionalities', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Section Enable / Disable', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Section Google Font Choices', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Gallery', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Simple & Mega Menu Option', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Support to add custom CSS / JS ', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Shortcodes', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Custom Background, Colors, Header, Logo & Menu', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Premium Membership', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Budget Friendly Value', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('Priority Error Fixing', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Custom Feature Addition', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('All Access Theme Pass', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('Seamless Customer Support', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('WordPress 6.4 or later', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td><?php esc_html_e('PHP 8.2 or 8.3', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr class="odd">
								<td><?php esc_html_e('MySQL 5.6 (or greater) | MariaDB 10.0 (or greater)', 'accommodation-rental'); ?></td>
								<td class="table-img"><span class="dashicons dashicons-no"></span></td>
								<td class="table-img"><span class="dashicons dashicons-saved"></span></td>
							</tr>
							<tr>
								<td></td>
								<td class="table-img"></td>
								<td class="update-link"><a href="<?php echo esc_url( ACCOMMODATION_RENTAL_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Upgrade to Pro', 'accommodation-rental'); ?></a></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>

		<div id="get_bundle" class="tabcontent">		  	
		   <div class="col-left-pro">
		   	<h3><?php esc_html_e( 'WP Theme Bundle', 'accommodation-rental' ); ?></h3>
		    	<p><?php esc_html_e('Enhance your website effortlessly with our WP Theme Bundle. Get access to 250+ premium WordPress themes and 5+ powerful plugins, all designed to meet diverse business needs. Enjoy seamless integration with any plugins, ultimate customization flexibility, and regular updates to keep your site current and secure. Plus, benefit from our dedicated customer support, ensuring a smooth and professional web experience.','accommodation-rental'); ?></p>
		    	<div class="feature">
		    		<h4><?php esc_html_e( 'Features:', 'accommodation-rental' ); ?></h4>
		    		<p><?php esc_html_e('250+ Premium Themes & 5+ Plugins.', 'accommodation-rental'); ?></p>
		    		<p><?php esc_html_e('Seamless Integration.', 'accommodation-rental'); ?></p>
		    		<p><?php esc_html_e('Customization Flexibility.', 'accommodation-rental'); ?></p>
		    		<p><?php esc_html_e('Regular Updates.', 'accommodation-rental'); ?></p>
		    		<p><?php esc_html_e('Dedicated Support.', 'accommodation-rental'); ?></p>
		    	</div>
		    	<p><?php esc_html_e('Upgrade now and give your website the professional edge it deserves, all at an unbeatable price of $99!', 'accommodation-rental'); ?></p>
		    	<div class="pro-links">
					<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_THEME_BUNDLE_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Now', 'accommodation-rental'); ?></a>
					<a href="<?php echo esc_url( ACCOMMODATION_RENTAL_THEME_BUNDLE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'accommodation-rental'); ?></a>
				</div>
		   </div>
		   <div class="col-right-pro">
		    	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/getstart/images/bundle.png" alt="" />
		   </div>		    
		</div>

	</div>
</div>

<?php } ?>