<?php
//about theme info
add_action( 'admin_menu', 'tour_planner_ebooking_abouttheme' );
function tour_planner_ebooking_abouttheme() {    	
	add_theme_page( esc_html__('Tour Planner eBooking Theme', 'tour-planner-ebooking'), esc_html__('Tour Planner eBooking Theme', 'tour-planner-ebooking'), 'edit_theme_options', 'tour_planner_ebooking_guide', 'tour_planner_ebooking_mostrar_guide');   
}

// Add a Custom CSS file to WP Admin Area
function tour_planner_ebooking_admin_theme_style() {
   wp_enqueue_style('custom-admin-style', esc_url(get_template_directory_uri()) .'/inc/admin/admin.css');
}
add_action('admin_enqueue_scripts', 'tour_planner_ebooking_admin_theme_style');

//guidline for about theme
function tour_planner_ebooking_mostrar_guide() {
	//custom function about theme customizer
	$return = add_query_arg( array()) ;
?>
<div class="wrapper-info">
	<div class="header">
	 	<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/admin/images/logo.png" alt="" />
	 	<h2><?php esc_html_e('Welcome to Tour Planner eBooking Theme', 'tour-planner-ebooking'); ?></h2>
 		<p><?php esc_html_e('Most of our outstanding theme is elegant, responsive, multifunctional, SEO friendly has amazing features and functionalities that make them highly demanding for designers and bloggers, who ought to excel in web development domain. Our Themeshopy has got everything that an individual and group need to be successful in their venture.', 'tour-planner-ebooking'); ?></p>
		<div class="main-button">
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Now', 'tour-planner-ebooking'); ?></a>
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'tour-planner-ebooking'); ?></a>
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Pro Documentation', 'tour-planner-ebooking'); ?></a>
		</div>
	</div>
	<div class="button-bg">
		<button role="tab" class="tablink" onclick="openPage('Demo', this, '')"><?php esc_html_e('Demo Import', 'tour-planner-ebooking'); ?></button>
		<button  role="tab" class="tablink" onclick="openPage('Home', this, '')"><?php esc_html_e('Lite Theme Setup', 'tour-planner-ebooking'); ?></button>
		<button role="tab" class="tablink" onclick="openPage('Contact', this, '')"><?php esc_html_e('Premium Theme info', 'tour-planner-ebooking'); ?></button>
	</div>
	<div id="Demo" class="tabcontent tab1">
		<div class="demo-info">
			<h3><?php esc_html_e( 'To import demo content, click the "Run Importer" button below.', 'tour-planner-ebooking' ); ?></h3>
			<?php 
			/* Get Started. */ 
			require get_parent_theme_file_path( '/inc/admin/demo-import.php' );
			 ?>
		</div>
	</div>
	<div id="Home" class="tabcontent">
	  	<h3><?php esc_html_e('How to set up homepage', 'tour-planner-ebooking'); ?></h3>
	  	<div class="sec-button">
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'tour-planner-ebooking'); ?></a>
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_CONTACT ); ?>" target="_blank"><?php esc_html_e('Support', 'tour-planner-ebooking'); ?></a>
			<a href="<?php echo esc_url( admin_url('customize.php') ); ?>" target="_blank"><?php esc_html_e('Start Customizing', 'tour-planner-ebooking'); ?></a>
		</div>
	  	<div class="documentation">
		  	<div class="image-docs">
				<ul>
					<li> <b><?php esc_html_e('Step 1.', 'tour-planner-ebooking'); ?></b> <?php esc_html_e('Follow these instructions to setup Home page.', 'tour-planner-ebooking'); ?></li>
					<li> <b><?php esc_html_e('Step 2.', 'tour-planner-ebooking'); ?></b> <?php esc_html_e(' Create Page to set template: Go to Dashboard >> Pages >> Add New Page.Label it "home" or anything as you wish. Then select template "home-page" from template dropdown.', 'tour-planner-ebooking'); ?></li>
				</ul>
		  	</div>
		  	<div class="doc-image">
		  		<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/admin/images/home-page-template.png" alt="" />	
		  	</div>
		  	<div class="clearfixed">
				<div class="doc-image1">
					<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/admin/images/set-front-page.png" alt="" />	
			    </div>
			    <div class="image-docs1">
				    <ul>
						<li> <b><?php esc_html_e('Step 3.', 'tour-planner-ebooking'); ?></b> <?php esc_html_e('Set the front page: Go to Setting -> Reading --> Set the front page display static page to home page', 'tour-planner-ebooking'); ?></li>
					</ul>
			  	</div>
			</div>
		</div>
	</div>
	<div id="Contact" class="tabcontent">
	 	<h3><?php esc_html_e('Premium Theme Info', 'tour-planner-ebooking'); ?></h3>
	  	<div class="sec-button">
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Now', 'tour-planner-ebooking'); ?></a>
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'tour-planner-ebooking'); ?></a>
			<a href="<?php echo esc_url( TOUR_PLANNER_EBOOKING_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Pro Documentation', 'tour-planner-ebooking'); ?></a>
		</div>
	  	<div class="features-section">
	  		<div class="col-4">
	  			<img src="<?php echo esc_url(get_template_directory_uri()); ?>/inc/admin/images/screenshot.png" alt="" />
	  			<p><?php esc_html_e( 'Our Travel Booking WordPress Theme, meticulously designed to elevate your travel business with a blend of functionality and style. This premium theme is perfect for travel agencies, tour operators, and travel bloggers looking to create a dynamic and user-friendly website. Our theme includes a suite of premium plugins integrated into the design, allowing you to extend your site’s functionality without additional costs. These plugins are selected to enhance your site’s performance and features, ensuring a seamless experience for both you and your visitors. The intuitive package booking feature streamlines the booking process, enabling customers to browse various travel packages, select their desired options, and book directly through your site. This feature enhances the user experience and simplifies the process of securing travel arrangements. Travel Booking WordPress Theme is perfect for showcasing your tour offerings is effortless with our beautifully designed tour package sections. You can highlight key details, itineraries, and special features of each tour package, helping potential travelers find their ideal adventure and inspiring them to book with you.', 'tour-planner-ebooking' ); ?></p>
	  		</div>
	  		<div class="col-4">
	  			<h4><?php esc_html_e( 'Theme Features', 'tour-planner-ebooking' ); ?></h4>
				<ul>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Theme options using customizer API', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Responsive Design', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Favicon, Logo, Title and Tagline Customization', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Advanced Color Options and Color Pallets', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( '100+ Font Family Options', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Support to Add Custom CSS/JS', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'SEO Friendly', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Pagination Option', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Compatible With Different WordPress Famous Plugins Like Contact Form 7 and Woocommerce', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Enable-Disable Options on All Sections', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Footer Customization Options', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Fully Integrated with Font Awesome Icon', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Short Codes', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Background Image Option', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Custom Page Templates', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Featured Product Images, HD Images and Video display', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Make Post About Firms News, Events, Achievements and So On.', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Allow To Set Site Title, Tagline, Logo', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Left and Right Sidebar', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Sticky Post & Comment Threads', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Parallax Image-Background Section', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Custom Backgrounds, Colors, Headers, Logo & Menu', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Customizable Home Page', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Full-Width Template', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Gallery, Banner & Post Type Plugin Functionality', 'tour-planner-ebooking' ); ?></li>
					<li><span class="dashicons dashicons-arrow-right"></span><?php esc_html_e( 'Advance Social Media Feature', 'tour-planner-ebooking' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
<script>
	function openPage(pageName,elmnt,color) {
	    var tour_planner_ebooking_i, tour_planner_ebooking_tabcontent, tour_planner_ebooking_tablinks;
	    tour_planner_ebooking_tabcontent = document.getElementsByClassName("tabcontent");
	    for (tour_planner_ebooking_i = 0; tour_planner_ebooking_i < tour_planner_ebooking_tabcontent.length; tour_planner_ebooking_i++) {
	        tour_planner_ebooking_tabcontent[tour_planner_ebooking_i].style.display = "none";
	    }
	    tour_planner_ebooking_tablinks = document.getElementsByClassName("tablink");
	    for (tour_planner_ebooking_i = 0; tour_planner_ebooking_i < tour_planner_ebooking_tablinks.length; tour_planner_ebooking_i++) {
	        tour_planner_ebooking_tablinks[tour_planner_ebooking_i].style.backgroundColor = "";
	    }
	    document.getElementById(pageName).style.display = "block";
	    elmnt.style.backgroundColor = color;
	}
</script>
<?php } ?>