<?php
/**
 * Wizard
 *
 * @package Vacation_Rental_Booking_Whizzie
 * @author Catapult Themes
 * @since 1.0.0
 */

class Vacation_Rental_Booking_Whizzie {
	
	protected $version = '1.1.0';
	
	/** @var string Current theme name, used as namespace in actions. */
	protected $vacation_rental_booking_theme_name = '';
	protected $vacation_rental_booking_theme_title = '';
	
	/** @var string Wizard page slug and title. */
	protected $vacation_rental_booking_page_slug = '';
	protected $vacation_rental_booking_page_title = '';
	
	/** @var array Wizard steps set by user. */
	protected $config_steps = array();
	
	/**
	 * Relative plugin url for this plugin folder
	 * @since 1.0.0
	 * @var string
	 */
	protected $vacation_rental_booking_plugin_url = '';

	public $vacation_rental_booking_plugin_path;
	public $parent_slug;
	
	/**
	 * TGMPA instance storage
	 *
	 * @var object
	 */
	protected $tgmpa_instance;
	
	/**
	 * TGMPA Menu slug
	 *
	 * @var string
	 */
	protected $tgmpa_menu_slug = 'tgmpa-install-plugins';
	
	/**
	 * TGMPA Menu url
	 *
	 * @var string
	 */
	protected $tgmpa_url = 'themes.php?page=tgmpa-install-plugins';
	
	/**
	 * Constructor
	 *
	 * @param $config	Our config parameters
	 */
	public function __construct( $config ) {
		$this->set_vars( $config );
		$this->init();
	}
	
	/**
	 * Set some settings
	 * @since 1.0.0
	 * @param $config	Our config parameters
	 */
	public function set_vars( $config ) {
	
		require_once trailingslashit( WHIZZIE_DIR ) . 'tgm/class-tgm-plugin-activation.php';
		require_once trailingslashit( WHIZZIE_DIR ) . 'tgm/tgm.php';

		if( isset( $config['vacation_rental_booking_page_slug'] ) ) {
			$this->vacation_rental_booking_page_slug = esc_attr( $config['vacation_rental_booking_page_slug'] );
		}
		if( isset( $config['vacation_rental_booking_page_title'] ) ) {
			$this->vacation_rental_booking_page_title = esc_attr( $config['vacation_rental_booking_page_title'] );
		}
		if( isset( $config['steps'] ) ) {
			$this->config_steps = $config['steps'];
		}
		
		$this->vacation_rental_booking_plugin_path = trailingslashit( dirname( __FILE__ ) );
		$relative_url = str_replace( get_template_directory(), '', $this->vacation_rental_booking_plugin_path );
		$this->vacation_rental_booking_plugin_url = trailingslashit( get_template_directory_uri() . $relative_url );
		$vacation_rental_booking_current_theme = wp_get_theme();
		$this->vacation_rental_booking_theme_title = $vacation_rental_booking_current_theme->get( 'Name' );
		$this->vacation_rental_booking_theme_name = strtolower( preg_replace( '#[^a-zA-Z]#', '', $vacation_rental_booking_current_theme->get( 'Name' ) ) );
		$this->vacation_rental_booking_page_slug = apply_filters( $this->vacation_rental_booking_theme_name . '_theme_setup_wizard_vacation_rental_booking_page_slug', $this->vacation_rental_booking_theme_name . '-wizard' );
		$this->parent_slug = apply_filters( $this->vacation_rental_booking_theme_name . '_theme_setup_wizard_parent_slug', '' );

	}
	
	/**
	 * Hooks and filters
	 * @since 1.0.0
	 */	
	public function init() {
		
		if ( class_exists( 'TGM_Plugin_Activation' ) && isset( $GLOBALS['tgmpa'] ) ) {
			add_action( 'init', array( $this, 'get_tgmpa_instance' ), 30 );
			add_action( 'init', array( $this, 'set_tgmpa_url' ), 40 );
		}
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'admin_menu', array( $this, 'menu_page' ) );
		add_action( 'admin_init', array( $this, 'get_plugins' ), 30 );
		add_filter( 'tgmpa_load', array( $this, 'tgmpa_load' ), 10, 1 );
		add_action( 'wp_ajax_setup_plugins', array( $this, 'setup_plugins' ) );
		add_action( 'wp_ajax_vacation_rental_booking_setup_widgets', array( $this, 'vacation_rental_booking_setup_widgets' ) );
		
	}
	
	public function enqueue_scripts() {
		wp_enqueue_style( 'vacation-rental-booking-homepage-setup-style', get_template_directory_uri() . '/inc/homepage-setup/assets/css/homepage-setup-style.css');
		wp_register_script( 'vacation-rental-booking-homepage-setup-script', get_template_directory_uri() . '/inc/homepage-setup/assets/js/homepage-setup-script.js', array( 'jquery' ), time() );
		wp_localize_script( 
			'vacation-rental-booking-homepage-setup-script',
			'whizzie_params',
			array(
				'ajaxurl' 		=> admin_url( 'admin-ajax.php' ),
				'wpnonce' 		=> wp_create_nonce( 'whizzie_nonce' ),
				'verify_text'	=> esc_html( 'verifying', 'vacation-rental-booking' )
			)
		);
		wp_enqueue_script( 'vacation-rental-booking-homepage-setup-script' );
	}
	
	public static function get_instance() {
		if ( ! self::$instance ) {
			self::$instance = new self;
		}
		return self::$instance;
	}
	
	public function tgmpa_load( $status ) {
		return is_admin() || current_user_can( 'install_themes' );
	}
			
	/**
	 * Get configured TGMPA instance
	 *
	 * @access public
	 * @since 1.1.2
	 */
	public function get_tgmpa_instance() {
		$this->tgmpa_instance = call_user_func( array( get_class( $GLOBALS['tgmpa'] ), 'get_instance' ) );
	}
	
	/**
	 * Update $tgmpa_menu_slug and $tgmpa_parent_slug from TGMPA instance
	 *
	 * @access public
	 * @since 1.1.2
	 */
	public function set_tgmpa_url() {
		$this->tgmpa_menu_slug = ( property_exists( $this->tgmpa_instance, 'menu' ) ) ? $this->tgmpa_instance->menu : $this->tgmpa_menu_slug;
		$this->tgmpa_menu_slug = apply_filters( $this->vacation_rental_booking_theme_name . '_theme_setup_wizard_tgmpa_menu_slug', $this->tgmpa_menu_slug );
		$tgmpa_parent_slug = ( property_exists( $this->tgmpa_instance, 'parent_slug' ) && $this->tgmpa_instance->parent_slug !== 'themes.php' ) ? 'admin.php' : 'themes.php';
		$this->tgmpa_url = apply_filters( $this->vacation_rental_booking_theme_name . '_theme_setup_wizard_tgmpa_url', $tgmpa_parent_slug . '?page=' . $this->tgmpa_menu_slug );
	}
	
	/**
	 * Make a modal screen for the wizard
	 */
	public function menu_page() {
		add_theme_page( esc_html( $this->vacation_rental_booking_page_title ), esc_html( $this->vacation_rental_booking_page_title ), 'manage_options', $this->vacation_rental_booking_page_slug, array( $this, 'wizard_page' ) );
	}
	
	/**
	 * Make an interface for the wizard
	 */
	public function wizard_page() { 
		tgmpa_load_bulk_installer();

		if ( ! class_exists( 'TGM_Plugin_Activation' ) || ! isset( $GLOBALS['tgmpa'] ) ) {
			die( esc_html__( 'Failed to find TGM', 'vacation-rental-booking' ) );
		}

		$url = wp_nonce_url( add_query_arg( array( 'plugins' => 'go' ) ), 'whizzie-setup' );
		$method = '';
		$fields = array_keys( $_POST );

		if ( false === ( $creds = request_filesystem_credentials( esc_url_raw( $url ), $method, false, false, $fields ) ) ) {
			return true;
		}

		if ( ! WP_Filesystem( $creds ) ) {
			request_filesystem_credentials( esc_url_raw( $url ), $method, true, false, $fields );
			return true;
		}

		$vacation_rental_booking_theme = wp_get_theme();
		$vacation_rental_booking_theme_title = $vacation_rental_booking_theme->get( 'Name' );
		$vacation_rental_booking_theme_version = $vacation_rental_booking_theme->get( 'Version' );

		?>
		<div class="wrap">
			<?php
				printf( '<h1>%s %s</h1>', esc_html( $vacation_rental_booking_theme_title ), esc_html( '(Version :- ' . $vacation_rental_booking_theme_version . ')' ) );
			?>
			<div class="homepage-setup">
				<div class="homepage-setup-theme-bundle">
					<div class="homepage-setup-theme-bundle-one">
						<h1><?php echo esc_html__( 'WP Theme Bundle', 'vacation-rental-booking' ); ?></h1>
						<p><?php echo wp_kses_post( 'Get <span>15% OFF</span> on all WordPress themes! Use code <span>"BNDL15OFF"</span> at checkout. Limited time offer!' ); ?></p>
					</div>
					<div class="homepage-setup-theme-bundle-two">
						<p><?php echo wp_kses_post( 'Extra <span>15%</span> OFF' ); ?></p>
					</div>
					<div class="homepage-setup-theme-bundle-three">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/inc/homepage-setup/assets/homepage-setup-images/bundle-banner.png' ); ?>" alt="<?php echo esc_attr__( 'Theme Bundle Image', 'vacation-rental-booking' ); ?>">
					</div>
					<div class="homepage-setup-theme-bundle-four">
						<p><?php echo wp_kses_post( '<span>$2795</span>$69' ); ?></p>
						<a target="_blank" href="<?php echo esc_url( VACATION_RENTAL_BOOKING_BUNDLE_BUTTON ); ?>"><?php echo esc_html__( 'SHOP NOW', 'vacation-rental-booking' ); ?> <span class="dashicons dashicons-arrow-right-alt2"></span></a>
					</div>
				</div>
			</div>
			
			<div class="card whizzie-wrap">
				<div class="demo_content_image">
					<div class="demo_content">
						<?php
							$vacation_rental_booking_steps = $this->get_steps();
							echo '<ul class="whizzie-menu">';
							foreach ( $vacation_rental_booking_steps as $vacation_rental_booking_step ) {
								$class = 'step step-' . esc_attr( $vacation_rental_booking_step['id'] );
								echo '<li data-step="' . esc_attr( $vacation_rental_booking_step['id'] ) . '" class="' . esc_attr( $class ) . '">';
								printf( '<h2>%s</h2>', esc_html( $vacation_rental_booking_step['title'] ) );

								$content = call_user_func( array( $this, $vacation_rental_booking_step['view'] ) );
								if ( isset( $content['summary'] ) ) {
									printf(
										'<div class="summary">%s</div>',
										wp_kses_post( $content['summary'] )
									);
								}
								if ( isset( $content['detail'] ) ) {
									printf(
										'<div class="detail">%s</div>',
										wp_kses_post( $content['detail'] )
									);
								}
								if ( isset( $vacation_rental_booking_step['button_text'] ) && $vacation_rental_booking_step['button_text'] ) {
									printf( 
										'<div class="button-wrap"><a href="#" class="button button-primary do-it" data-callback="%s" data-step="%s">%s</a></div>',
										esc_attr( $vacation_rental_booking_step['callback'] ),
										esc_attr( $vacation_rental_booking_step['id'] ),
										esc_html( $vacation_rental_booking_step['button_text'] )
									);
								}
								echo '</li>';
							}
							echo '</ul>';
						?>
						
						<ul class="whizzie-nav">
							<?php
							$step_number = 1;	
							foreach ( $vacation_rental_booking_steps as $vacation_rental_booking_step ) {
								echo '<li class="nav-step-' . esc_attr( $vacation_rental_booking_step['id'] ) . '">';
								echo '<span class="step-number">' . esc_html( $step_number ) . '</span>';
								echo '</li>';
								$step_number++;
							}
							?>
							<div class="blank-border"></div>
						</ul>

						<div class="homepage-setup-links">
							<div class="homepage-setup-links buttons">
								<a href="<?php echo esc_url(  VACATION_RENTAL_BOOKING_LITE_DOCS_PRO ); ?>" target="_blank" class="button button-primary"><?php echo esc_html__( 'Free Documentation', 'vacation-rental-booking' ); ?></a>
								<a href="<?php echo esc_url(  VACATION_RENTAL_BOOKING_BUY_NOW ); ?>" class="button button-primary" target="_blank"><?php echo esc_html__( 'Get Premium', 'vacation-rental-booking' ); ?></a>
								<a href="<?php echo esc_url(  VACATION_RENTAL_BOOKING_DEMO_PRO ); ?>" class="button button-primary" target="_blank"><?php echo esc_html__( 'Premium Demo', 'vacation-rental-booking' ); ?></a>
								<a href="<?php echo esc_url(  VACATION_RENTAL_BOOKING_SUPPORT_FREE ); ?>" target="_blank" class="button button-primary"><?php echo esc_html__( 'Support Forum', 'vacation-rental-booking' ); ?></a>
							</div>
						</div> <!-- .demo_image -->

						<div class="step-loading"><span class="spinner"></span></div>
					</div> <!-- .demo_content -->

					<div class="homepage-setup-image">
						<div class="homepage-setup-theme-buynow">
							<div class="homepage-setup-theme-buynow-one">
								<h1><?php echo wp_kses_post( ' Vacation Rental Booking<br>WordPress Theme' ); ?></h1>
								<p><?php echo wp_kses_post( '<span>25%<br>Off</span> SHOP NOW' ); ?></p>
							</div>
							<div class="homepage-setup-theme-buynow-two">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/inc/homepage-setup/assets/homepage-setup-images/vacation-rental-booking.png' ); ?>" alt="<?php echo esc_attr__( 'Theme Bundle Image', 'vacation-rental-booking' ); ?>">
							</div>
							<div class="homepage-setup-theme-buynow-three">
								<p><?php echo wp_kses_post( 'Get <span>25% OFF</span> on Premium  Vacation Rental Booking WordPress Theme Use code <span>"NYTHEMES25"</span> at checkout.' ); ?></p>
							</div>
							<div class="homepage-setup-theme-buynow-four">
								<a target="_blank" href="<?php echo esc_url(  VACATION_RENTAL_BOOKING_BUY_NOW ); ?>"><?php echo esc_html__( 'Upgrade To Pro With Just $40', 'vacation-rental-booking' ); ?></a>
							</div>
						</div>
					</div> <!-- .demo_image -->

				</div> <!-- .demo_content_image -->
			</div> <!-- .whizzie-wrap -->
		</div> <!-- .wrap -->
		<?php
	}


	/**
	 * Set options for the steps
	 * Incorporate any options set by the theme dev
	 * Return the array for the steps
	 * @return Array
	 */
	public function get_steps() {
		$vacation_rental_booking_dev_steps = $this->config_steps;
		$vacation_rental_booking_steps = array( 
			'plugins' => array(
				'id'			=> 'plugins',
				'title'			=> __( 'Install and Activate Essential Plugins', 'vacation-rental-booking' ),
				'icon'			=> 'admin-plugins',
				'view'			=> 'get_step_plugins',
				'callback'		=> 'install_plugins',
				'button_text'	=> __( 'Install Plugins', 'vacation-rental-booking' ),
				'can_skip'		=> true
			),
			'widgets' => array(
				'id'			=> 'widgets',
				'title'			=> __( 'Setup Home Page', 'vacation-rental-booking' ),
				'icon'			=> 'welcome-widgets-menus',
				'view'			=> 'get_step_widgets',
				'callback'		=> 'vacation_rental_booking_install_widgets',
				'button_text'	=> __( 'Start Home Page Setup', 'vacation-rental-booking' ),
				'can_skip'		=> false
			),
			'done' => array(
				'id'			=> 'done',
				'title'			=> __( 'Customize Your Site', 'vacation-rental-booking' ),
				'icon'			=> 'yes',
				'view'			=> 'get_step_done',
				'callback'		=> ''
			)
		);
		
		// Iterate through each step and replace with dev config values
		if( $vacation_rental_booking_dev_steps ) {
			// Configurable elements - these are the only ones the dev can update from homepage-setup-settings.php
			$can_config = array( 'title', 'icon', 'button_text', 'can_skip' );
			foreach( $vacation_rental_booking_dev_steps as $vacation_rental_booking_dev_step ) {
				// We can only proceed if an ID exists and matches one of our IDs
				if( isset( $vacation_rental_booking_dev_step['id'] ) ) {
					$id = $vacation_rental_booking_dev_step['id'];
					if( isset( $vacation_rental_booking_steps[$id] ) ) {
						foreach( $can_config as $element ) {
							if( isset( $vacation_rental_booking_dev_step[$element] ) ) {
								$vacation_rental_booking_steps[$id][$element] = $vacation_rental_booking_dev_step[$element];
							}
						}
					}
				}
			}
		}
		return $vacation_rental_booking_steps;
	}

	/**
	 * Get the content for the plugins step
	 * @return $content Array
	 */
	public function get_step_plugins() {
		$plugins = $this->get_plugins();
		$content = array(); 
		
		// Add plugin name and type at the top
		$content['detail'] = '<div class="plugin-info">';
		$content['detail'] .= '<p><strong>Plugin</strong></p>';
		$content['detail'] .= '<p><strong>Type</strong></p>';
		$content['detail'] .= '</div>';
		
		// The detail element is initially hidden from the user
		$content['detail'] .= '<ul class="whizzie-do-plugins">';
		
		// Add each plugin into a list
		foreach( $plugins['all'] as $slug=>$plugin ) {
			if ( $slug != 'easy-post-views-count') {
				$content['detail'] .= '<li data-slug="' . esc_attr( $slug ) . '">' . esc_html( $plugin['name'] ) . '<span>';
				$keys = array();
				if ( isset( $plugins['install'][ $slug ] ) ) {
					$keys[] = 'Installation';
				}
				if ( isset( $plugins['update'][ $slug ] ) ) {
					$keys[] = 'Update';
				}
				if ( isset( $plugins['activate'][ $slug ] ) ) {
					$keys[] = 'Activation';
				}
				$content['detail'] .= implode( ' and ', $keys ) . ' required';
				$content['detail'] .= '</span></li>';
			}
		}
		
		$content['detail'] .= '</ul>';
		
		return $content;
	}
	
	/**
	 * Print the content for the widgets step
	 * @since 1.1.0
	 */
	public function get_step_widgets() { ?> <?php }
	
	/**
	 * Print the content for the final step
	 */
	public function get_step_done() { ?>
		<div id="vacation-rental-booking-demo-setup-guid">
			<div class="customize_div">
				<div class="customize_div finish">
					<div class="customize_div finish btns">
						<h3><?php echo esc_html( 'Your Site Is Ready To View' ); ?></h3>
						<div class="btnsss">
							<a target="_blank" href="<?php echo esc_url( get_home_url() ); ?>" class="button button-primary">
								<?php esc_html_e( 'View Your Site', 'vacation-rental-booking' ); ?>
							</a>
							<a target="_blank" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-primary">
								<?php esc_html_e( 'Customize Your Site', 'vacation-rental-booking' ); ?>
							</a>
							<a href="<?php echo esc_url(admin_url()); ?>" class="button button-primary">
								<?php esc_html_e( 'Finsh', 'vacation-rental-booking' ); ?>
							</a>
						</div>
					</div>
					<div class="vacation-rental-booking-setup-finish">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/screenshot.png' ); ?>"/>
					</div>
				</div>
			</div>
		</div>
	<?php }

	/**
	 * Get the plugins registered with TGMPA
	 */
	public function get_plugins() {
		$instance = call_user_func( array( get_class( $GLOBALS['tgmpa'] ), 'get_instance' ) );
		$plugins = array(
			'all' 		=> array(),
			'install'	=> array(),
			'update'	=> array(),
			'activate'	=> array()
		);
		foreach( $instance->plugins as $slug=>$plugin ) {
			if( $instance->is_plugin_active( $slug ) && false === $instance->does_plugin_have_update( $slug ) ) {
				// Plugin is installed and up to date
				continue;
			} else {
				$plugins['all'][$slug] = $plugin;
				if( ! $instance->is_plugin_installed( $slug ) ) {
					$plugins['install'][$slug] = $plugin;
				} else {
					if( false !== $instance->does_plugin_have_update( $slug ) ) {
						$plugins['update'][$slug] = $plugin;
					}
					if( $instance->can_plugin_activate( $slug ) ) {
						$plugins['activate'][$slug] = $plugin;
					}
				}
			}
		}
		return $plugins;
	}

	/**
	 * Get the widgets.wie file from the /content folder
	 * @return Mixed	Either the file or false
	 * @since 1.1.0
	 */
	public function has_widget_file() {
		if( file_exists( $this->widget_file_url ) ) {
			return true;
		}
		return false;
	}
	
	public function setup_plugins() {
		if ( ! check_ajax_referer( 'whizzie_nonce', 'wpnonce' ) || empty( $_POST['slug'] ) ) {
			wp_send_json_error( array( 'error' => 1, 'message' => esc_html__( 'No Slug Found','vacation-rental-booking' ) ) );
		}
		$json = array();
		// send back some json we use to hit up TGM
		$plugins = $this->get_plugins();
		
		// what are we doing with this plugin?
		foreach ( $plugins['activate'] as $slug => $plugin ) {
			if ( $_POST['slug'] == $slug ) {
				$json = array(
					'url'           => admin_url( $this->tgmpa_url ),
					'plugin'        => array( $slug ),
					'tgmpa-page'    => $this->tgmpa_menu_slug,
					'plugin_status' => 'all',
					'_wpnonce'      => wp_create_nonce( 'bulk-plugins' ),
					'action'        => 'tgmpa-bulk-activate',
					'action2'       => - 1,
					'message'       => esc_html__( 'Activating Plugin','vacation-rental-booking' ),
				);
				break;
			}
		}
		foreach ( $plugins['update'] as $slug => $plugin ) {
			if ( $_POST['slug'] == $slug ) {
				$json = array(
					'url'           => admin_url( $this->tgmpa_url ),
					'plugin'        => array( $slug ),
					'tgmpa-page'    => $this->tgmpa_menu_slug,
					'plugin_status' => 'all',
					'_wpnonce'      => wp_create_nonce( 'bulk-plugins' ),
					'action'        => 'tgmpa-bulk-update',
					'action2'       => - 1,
					'message'       => esc_html__( 'Updating Plugin','vacation-rental-booking' ),
				);
				break;
			}
		}
		foreach ( $plugins['install'] as $slug => $plugin ) {
			if ( $_POST['slug'] == $slug ) {
				$json = array(
					'url'           => admin_url( $this->tgmpa_url ),
					'plugin'        => array( $slug ),
					'tgmpa-page'    => $this->tgmpa_menu_slug,
					'plugin_status' => 'all',
					'_wpnonce'      => wp_create_nonce( 'bulk-plugins' ),
					'action'        => 'tgmpa-bulk-install',
					'action2'       => - 1,
					'message'       => esc_html__( 'Installing Plugin','vacation-rental-booking' ),
				);
				break;
			}
		}
		if ( $json ) {
			$json['hash'] = md5( serialize( $json ) ); // used for checking if duplicates happen, move to next plugin
			wp_send_json( $json );
		} else {
			wp_send_json( array( 'done' => 1, 'message' => esc_html__( 'Success','vacation-rental-booking' ) ) );
		}
		exit;
	}


	public function vacation_rental_booking_customizer_nav_menu() {

		/* -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+- Vacation Rental Booking Primary Menu -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-*/

		$vacation_rental_booking_themename = 'Vacation Rental Booking';
		$vacation_rental_booking_menuname = $vacation_rental_booking_themename . ' Primary Menu';
		$vacation_rental_booking_menulocation = 'vacation-rental-booking-primary-menu';
		$vacation_rental_booking_menu_exists = wp_get_nav_menu_object($vacation_rental_booking_menuname);

		if (!$vacation_rental_booking_menu_exists) {
			$vacation_rental_booking_menu_id = wp_create_nav_menu($vacation_rental_booking_menuname);

			// Home
			wp_update_nav_menu_item($vacation_rental_booking_menu_id, 0, array(
				'menu-item-title' => __('Home', 'vacation-rental-booking'),
				'menu-item-classes' => 'home',
				'menu-item-url' => home_url('/'),
				'menu-item-status' => 'publish'
			));

			// About Us
			$vacation_rental_booking_page_about = get_page_by_path('about');
			if($vacation_rental_booking_page_about){
				wp_update_nav_menu_item($vacation_rental_booking_menu_id, 0, array(
					'menu-item-title' => __('About Us', 'vacation-rental-booking'),
					'menu-item-classes' => 'birthday',
					'menu-item-url' => get_permalink($vacation_rental_booking_page_about),
					'menu-item-status' => 'publish'
				));
			}

			// Services
			$vacation_rental_booking_pages_services = get_page_by_path('services');
			if($vacation_rental_booking_pages_services){
				wp_update_nav_menu_item($vacation_rental_booking_menu_id, 0, array(
					'menu-item-title' => __('Destinations', 'vacation-rental-booking'),
					'menu-item-classes' => 'services',
					'menu-item-url' => get_permalink($vacation_rental_booking_pages_services),
					'menu-item-status' => 'publish'
				));
			}

			// Villas
			$vacation_rental_booking_pages = get_page_by_path('villas');
			if($vacation_rental_booking_pages){
				wp_update_nav_menu_item($vacation_rental_booking_menu_id, 0, array(
					'menu-item-title' => __('Villas', 'vacation-rental-booking'),
					'menu-item-classes' => 'villas',
					'menu-item-url' => get_permalink($vacation_rental_booking_pages),
					'menu-item-status' => 'publish'
				));
			}

			// Blogs
			$vacation_rental_booking_page_blog = get_page_by_path('blogs');
			if($vacation_rental_booking_page_blog){
				wp_update_nav_menu_item($vacation_rental_booking_menu_id, 0, array(
					'menu-item-title' => __('Blogs', 'vacation-rental-booking'),
					'menu-item-classes' => 'blog',
					'menu-item-url' => get_permalink($vacation_rental_booking_page_blog),
					'menu-item-status' => 'publish'
				));
			}

			// Conatact Us
			$vacation_rental_booking_page_blog = get_page_by_path('conatact');
			if($vacation_rental_booking_page_blog){
				wp_update_nav_menu_item($vacation_rental_booking_menu_id, 0, array(
					'menu-item-title' => __('Conatact Us', 'vacation-rental-booking'),
					'menu-item-classes' => 'conatact',
					'menu-item-url' => get_permalink($vacation_rental_booking_page_blog),
					'menu-item-status' => 'publish'
				));
			}

			if (!has_nav_menu($vacation_rental_booking_menulocation)) {
				$vacation_rental_booking_locations = get_theme_mod('nav_menu_locations');
				$vacation_rental_booking_locations[$vacation_rental_booking_menulocation] = $vacation_rental_booking_menu_id;
				set_theme_mod('nav_menu_locations', $vacation_rental_booking_locations);
			}
		}
	}

	
	/**
	 * Imports the Demo Content
	 * @since 1.1.0
	 */
	public function vacation_rental_booking_setup_widgets(){

		/* -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+- MENUS PAGES -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-*/
		
			// Creation of home page //
			$vacation_rental_booking_home_content = '';
			$vacation_rental_booking_home_title = 'Home';
			$vacation_rental_booking_home = array(
					'post_type' => 'page',
					'post_title' => $vacation_rental_booking_home_title,
					'post_content'  => $vacation_rental_booking_home_content,
					'post_status' => 'publish',
					'post_author' => 1,
					'post_slug' => 'home'
			);
			$vacation_rental_booking_home_id = wp_insert_post($vacation_rental_booking_home);

			add_post_meta( $vacation_rental_booking_home_id, '_wp_page_template', 'frontpage.php' );

			$vacation_rental_booking_home = get_page_by_path( 'Home' );
			update_option( 'page_on_front', $vacation_rental_booking_home->ID );
			update_option( 'show_on_front', 'page' );

			// Creation of blog page //
			$vacation_rental_booking_blog_title = 'Blog';
			$vacation_rental_booking_blog_check = get_page_by_path('blogs');
			if (!$vacation_rental_booking_blog_check) {
				$vacation_rental_booking_blog = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_blog_title,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'blog'
				);
				$vacation_rental_booking_blog_id = wp_insert_post($vacation_rental_booking_blog);

				if (!is_wp_error($vacation_rental_booking_blog_id)) {
					update_option('page_for_posts', $vacation_rental_booking_blog_id);
				}
			}

			// Creation of about page //
			$vacation_rental_booking_about_title = 'About Us';
			$vacation_rental_booking_about_content = 'What is Lorem Ipsum?
														Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
														&nbsp;
														Why do we use it?
														It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content here, content here, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for lorem ipsum will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
														&nbsp;
														Where does it come from?
														There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.
														&nbsp;
														Why do we use it?
														It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content here, content here, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for lorem ipsum will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
														&nbsp;
														Where does it come from?
														There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
			$vacation_rental_booking_about_check = get_page_by_path('about');
			if (!$vacation_rental_booking_about_check) {
				$vacation_rental_booking_about = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_about_title,
					'post_content'   => $vacation_rental_booking_about_content,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'about'
				);
				wp_insert_post($vacation_rental_booking_about);
			}

			// Creation of services page //
			$vacation_rental_booking_services_title = 'Contact';
			$vacation_rental_booking_services_content = 'What is Lorem Ipsum?
														Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.
														&nbsp;
														Why do we use it?
														It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content here, content here, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for lorem ipsum will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
														&nbsp;
														Where does it come from?
														There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.
														&nbsp;
														Why do we use it?
														It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using Content here, content here, making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for lorem ipsum will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
														&nbsp;
														Where does it come from?
														There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
			$vacation_rental_booking_services_check = get_page_by_path('conatact');
			if (!$vacation_rental_booking_services_check) {
				$vacation_rental_booking_services = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_services_title,
					'post_content'   => $vacation_rental_booking_services_content,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'conatact'
				);
				wp_insert_post($vacation_rental_booking_services);
			}

			// Creation of pricing page //
			$vacation_rental_booking_pricing_title = 'Services';
			$vacation_rental_booking_pricing_content = 'What is Lorem Ipsum? Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.';
			$vacation_rental_booking_pricing_check = get_page_by_path('services');
			if (!$vacation_rental_booking_pricing_check) {
				$vacation_rental_booking_pricing = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_pricing_title,
					'post_content'   => $vacation_rental_booking_pricing_content,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'Services'
				);
				wp_insert_post($vacation_rental_booking_pricing);
			}

			// Creation of support page //
			$vacation_rental_booking_villas_title = 'villas';
			$vacation_rental_booking_villas_content = 'What is Lorem Ipsum? Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.';
			$vacation_rental_booking_support_check = get_page_by_path('villas');
			if (!$vacation_rental_booking_support_check) {
				$vacation_rental_booking_villas = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_villas_title,
					'post_content'   => $vacation_rental_booking_villas_content,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'support'
				);
				wp_insert_post($vacation_rental_booking_villas);
			}

			// Creation of features page //
			$vacation_rental_booking_features_title = 'About Us';
			$vacation_rental_booking_features_content = 'What is Lorem Ipsum? Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.';
			$vacation_rental_booking_features_check = get_page_by_path('features');
			if (!$vacation_rental_booking_features_check) {
				$vacation_rental_booking_features = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_features_title,
					'post_content'   => $vacation_rental_booking_features_content,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'features'
				);
				wp_insert_post($vacation_rental_booking_features);
			}

			// Creation of services page //
			$vacation_rental_booking_birthday_title = 'Contact Us';
			$vacation_rental_booking_birthday_content = 'What is Lorem Ipsum? Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industrys standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.';
			$vacation_rental_booking_birthday_check = get_page_by_path('birthday');
			if (!$vacation_rental_booking_birthday_check) {
				$vacation_rental_booking_birthday = array(
					'post_type'    => 'page',
					'post_title'   => $vacation_rental_booking_birthday_title,
					'post_content'   => $vacation_rental_booking_birthday_content,
					'post_status'  => 'publish',
					'post_author'  => 1,
					'post_name'    => 'Contact'
				);
				wp_insert_post($vacation_rental_booking_birthday);
			}

			// Creation of Pages //
			$vacation_rental_booking_notfound_title = 'Pages';
			$vacation_rental_booking_notfound = array(
				'post_type'   => 'pages',
				'post_title'  => $vacation_rental_booking_notfound_title,
				'post_status' => 'publish',
				'post_author' => 1,
				'post_slug'   => 'pages'
			);
			$vacation_rental_booking_notfound_id = wp_insert_post($vacation_rental_booking_notfound);
			add_post_meta($vacation_rental_booking_notfound_id, '_wp_page_template', 'pages.php');


			/* -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+- SLIDER POST -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-*/
				set_theme_mod('vacation_rental_booking_header_banner_cat', 'Slider');
				$vacation_rental_booking_slider_title = array('Get ready for great experiences');
				for($vacation_rental_booking_i=1;$vacation_rental_booking_i<=1;$vacation_rental_booking_i++){

					$vacation_rental_booking_title = $vacation_rental_booking_slider_title[$vacation_rental_booking_i-1];
					$vacation_rental_booking_content = 'Discover Your Next Adventure: Explore Captivating Destinations with Our Expert Travel Services!';

					// Create post object
					$vacation_rental_booking_my_post = array(
							'post_title'    => wp_strip_all_tags( $vacation_rental_booking_title ),
							'post_content'  => $vacation_rental_booking_content,
							'post_status'   => 'publish',
							'post_type'     => 'post',
					);
					// Insert the post into the database
					$vacation_rental_booking_post_id = wp_insert_post( $vacation_rental_booking_my_post );

					wp_set_object_terms($vacation_rental_booking_post_id, 'Slider', 'category', true);

					wp_set_object_terms($vacation_rental_booking_post_id, 'Slider', 'post_tag', true);

					$vacation_rental_booking_image_url = get_template_directory_uri().'/assets/images/slider.png';

					$vacation_rental_booking_image_name= 'slider.png';
					$upload_dir       = wp_upload_dir();
					// Set upload folder
					$vacation_rental_booking_image_data       = file_get_contents($vacation_rental_booking_image_url);
					// Get image data
					$unique_file_name = wp_unique_filename( $upload_dir['path'], $vacation_rental_booking_image_name );

					$vacation_rental_booking_filename = basename( $unique_file_name ); 
					
					// Check folder permission and define file location
					if( wp_mkdir_p( $upload_dir['path'] ) ) {
							$vacation_rental_booking_file = $upload_dir['path'] . '/' . $vacation_rental_booking_filename;
					} else {
							$vacation_rental_booking_file = $upload_dir['basedir'] . '/' . $vacation_rental_booking_filename;
					}
					// Create the image  file on the server
					// Generate unique name
					if ( ! function_exists( 'WP_Filesystem' ) ) {
						require_once( ABSPATH . 'wp-admin/includes/file.php' );
					}
					
					WP_Filesystem();
					global $wp_filesystem;
					
					if ( ! $wp_filesystem->put_contents( $vacation_rental_booking_file, $vacation_rental_booking_image_data, FS_CHMOD_FILE ) ) {
						wp_die( 'Error saving file!' );
					}
					// Check image file type
					$wp_filetype = wp_check_filetype( $vacation_rental_booking_filename, null );
					// Set attachment data
					$vacation_rental_booking_attachment = array(
							'post_mime_type' => $wp_filetype['type'],
							'post_title'     => sanitize_file_name( $vacation_rental_booking_filename ),
							'post_content'   => '',
							'post_type'     => 'post',
							'post_status'    => 'inherit'
					);
					// Create the attachment
					$vacation_rental_booking_attach_id = wp_insert_attachment( $vacation_rental_booking_attachment, $vacation_rental_booking_file, $vacation_rental_booking_post_id );
					// Include image.php
					require_once(ABSPATH . 'wp-admin/includes/image.php');
					// Define attachment metadata
					$vacation_rental_booking_attach_data = wp_generate_attachment_metadata( $vacation_rental_booking_attach_id, $vacation_rental_booking_file );
					// Assign metadata to attachment
						wp_update_attachment_metadata( $vacation_rental_booking_attach_id, $vacation_rental_booking_attach_data );
					// And finally assign featured image to post
					set_post_thumbnail( $vacation_rental_booking_post_id, $vacation_rental_booking_attach_id );

	 			}

	 			set_theme_mod('vacation_rental_booking_search_form_shortcode', '[mphb_availability_search]');

	 		/* -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+- Service POST -+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-+-*/

				set_theme_mod('vacation_rental_booking_locations_post_cat', 'Service');

				$vacation_rental_booking_slider_title = array('Greece','Saudi','Thailand','Moscow');
				for($vacation_rental_booking_i=1;$vacation_rental_booking_i<=4;$vacation_rental_booking_i++){

					set_theme_mod('vacation_rental_booking_service_icon'.$vacation_rental_booking_i,[$vacation_rental_booking_i-1]);

					$vacation_rental_booking_title = $vacation_rental_booking_slider_title[$vacation_rental_booking_i-1];
					$vacation_rental_booking_content = 'It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.';

					// Create post object
					$vacation_rental_booking_my_post = array(
							'post_title'    => wp_strip_all_tags( $vacation_rental_booking_title ),
							'post_content'  => $vacation_rental_booking_content,
							'post_status'   => 'publish',
							'post_type'     => 'mphb_room_type',
					);
					// Insert the post into the database
					$vacation_rental_booking_post_id = wp_insert_post( $vacation_rental_booking_my_post );

					for ($i=1; $i <= 2; $i++) {

						$create_acc_room = array(
					     'post_title'    => $vacation_rental_booking_title .' '. $i,
					     'post_status'   => 'publish',
					     'post_type'     => 'mphb_room'
					  );
					  // Insert the rate into the database
					  $acc_room_id    = wp_insert_post($create_acc_room);
						update_post_meta( $acc_room_id, 'mphb_room_type_id', $vacation_rental_booking_post_id );
					}

					wp_set_object_terms($vacation_rental_booking_post_id, 'Service', 'category', true);

					wp_set_object_terms($vacation_rental_booking_post_id, 'Service', 'post_tag', true);

					update_post_meta(
					    $vacation_rental_booking_post_id,
					    'tour_packages',
					    '7 Days - 6 Nights'
					);

					$vacation_rental_booking_image_url = get_template_directory_uri().'/assets/images/post'.$vacation_rental_booking_i.'.png';

					$vacation_rental_booking_image_name= 'post'.$vacation_rental_booking_i.'.png';
					$upload_dir       = wp_upload_dir();
					// Set upload folder
					$vacation_rental_booking_image_data       = file_get_contents($vacation_rental_booking_image_url);
					// Get image data
					$unique_file_name = wp_unique_filename( $upload_dir['path'], $vacation_rental_booking_image_name );

					$vacation_rental_booking_filename = basename( $unique_file_name ); 
					
					// Check folder permission and define file location
					if( wp_mkdir_p( $upload_dir['path'] ) ) {
							$vacation_rental_booking_file = $upload_dir['path'] . '/' . $vacation_rental_booking_filename;
					} else {
							$vacation_rental_booking_file = $upload_dir['basedir'] . '/' . $vacation_rental_booking_filename;
					}
					// Create the image  file on the server
					// Generate unique name
					if ( ! function_exists( 'WP_Filesystem' ) ) {
						require_once( ABSPATH . 'wp-admin/includes/file.php' );
					}
					
					WP_Filesystem();
					global $wp_filesystem;
					
					if ( ! $wp_filesystem->put_contents( $vacation_rental_booking_file, $vacation_rental_booking_image_data, FS_CHMOD_FILE ) ) {
						wp_die( 'Error saving file!' );
					}
					// Check image file type
					$wp_filetype = wp_check_filetype( $vacation_rental_booking_filename, null );
					// Set attachment data
					$vacation_rental_booking_attachment = array(
							'post_mime_type' => $wp_filetype['type'],
							'post_title'     => sanitize_file_name( $vacation_rental_booking_filename ),
							'post_content'   => '',
							'post_type'     => 'mphb_room_type',
							'post_status'    => 'inherit'
					);
					// Create the attachment
					$vacation_rental_booking_attach_id = wp_insert_attachment( $vacation_rental_booking_attachment, $vacation_rental_booking_file, $vacation_rental_booking_post_id );
					// Include image.php
					require_once(ABSPATH . 'wp-admin/includes/image.php');
					// Define attachment metadata
					$vacation_rental_booking_attach_data = wp_generate_attachment_metadata( $vacation_rental_booking_attach_id, $vacation_rental_booking_file );
					// Assign metadata to attachment
						wp_update_attachment_metadata( $vacation_rental_booking_attach_id, $vacation_rental_booking_attach_data );
					// And finally assign featured image to post
					set_post_thumbnail( $vacation_rental_booking_post_id, $vacation_rental_booking_attach_id );

	 			}

	 			$season_name = array(
			        'Weekend Season',
			        'Summer Season',
			        'Main Season',
			        'Christmas Season'
			      );

	 			$season_id = '';
			for($i=1;$i<=4;$i++){
				$title = $season_name[$i-1];

				// Create post object
				$my_post = array(
				'post_title'    =>wp_strip_all_tags( $title ),
				'post_status'   => 'publish',
				'post_type'     => 'mphb_season',
				);

				// Insert the post into the database
				$post_id = wp_insert_post( $my_post );

				$season_id = $post_id;
				$days = [0,1,2,3,4,5,6];


				update_post_meta( $post_id, 'mphb_start_date', date("Y-m-d"));
				update_post_meta( $post_id, 'mphb_end_date',date('Y-m-d', strtotime("+30 days")) );
				update_post_meta( $post_id, 'mphb_days', $days);

				// update_post_meta( 'post_id',  'mphb_days', 'array' );


				$image_url = get_template_directory_uri().'/assets/images/post'.$i.'.png';

				$image_name       = 'post'.$i.'.png';
				$upload_dir       = wp_upload_dir(); // Set upload folder
				$image_data       = file_get_contents($image_url); // Get image data
				$unique_file_name = wp_unique_filename( $upload_dir['path'], $image_name ); // Generate unique name
				$filename         = basename( $unique_file_name ); // Create image file name

				// Check folder permission and define file location
				if( wp_mkdir_p( $upload_dir['path'] ) ) {
					$file = $upload_dir['path'] . '/' . $filename;
				} else {
					$file = $upload_dir['basedir'] . '/' . $filename;
				}

				// Create the image  file on the server
				file_put_contents( $file, $image_data );

				// Check image file type
				$wp_filetype = wp_check_filetype( $filename, null );

				// Set attachment data
				$attachment = array(
					'post_mime_type' => $wp_filetype['type'],
					'post_title'     => sanitize_file_name( $filename ),
					'post_content'   => '',
					'post_type'     => 'mphb_season',
					'post_status'    => 'inherit'
				);

				// Create the attachment
				$attach_id = wp_insert_attachment( $attachment, $file, $post_id );

				// Include image.php
				require_once(ABSPATH . 'wp-admin/includes/image.php');

				// Define attachment metadata
				$attach_data = wp_generate_attachment_metadata( $attach_id, $file );

				// Assign metadata to attachment
				wp_update_attachment_metadata( $attach_id, $attach_data );

				// And finally assign featured image to post
				set_post_thumbnail( $post_id, $attach_id );
			}

			//rate code start

				update_post_meta( $post_id, 'mphb_generate_rooms_count', '1' );


				for ($i=1; $i <= 1; $i++) {
					$post = get_page_by_path( 'saudi', OBJECT, 'mphb_room_type' ); // Change 'post' to your post type if needed
					if ( $post ) {
					    $post_id = $post->ID;
					    $room_type_id = $post_id;
					} else {
						$room_type_id = '';
					}

					 
					update_post_meta( $acc_room_id, 'mphb_room_type_id', $room_type_id );
				}

				$create_rate = array(
			     'post_title'    => 'Basic Rate',
			     'post_status'   => 'publish',
			     'post_type'     => 'mphb_rate'
			  	);
			  // Insert the rate into the database
			  $rate_id    = wp_insert_post($create_rate);

				update_post_meta( $rate_id, 'mphb_room_type_id', $post_id );

				$season_rate_arr = array(
					array(
						'season' => $season_id,
						'price'	=> array(
							'periods' => array('1'),
							'prices'	=> array('1000'),
							'enable_variations'	=> false,
							'variations'	=> array()
						)
					)
				);

				update_post_meta( $rate_id, 'mphb_season_prices', $season_rate_arr );

	 			$content = array(
				    "location" => array(
				        array(
				            array(
				                "param" => "post_type",
				                "operator" => "==",
				                "value" => "mphb_room_type"
				            )
				        )
				    ),
				    "position" => "normal",
				    "style" => "default",
				    "label_placement" => "top",
				    "instruction_placement" => "label",
				    "hide_on_screen" => "",
				    "description" => "",
				    "show_in_rest" => 0
				);


				$my_post = array(
				    'post_title'    => wp_strip_all_tags( 'Pa' ),
				    'post_content'  => maybe_serialize($content),
				    'post_status'   => 'publish',
				    'post_type'     => 'acf-field-group',
				);

				$post_id    = wp_insert_post($my_post);

				$content_tour = array(
				    "aria-label" => "",
				    "type" => "text",
				    "instructions" => "",
				    "required" => 0,
				    "conditional_logic" => 0,
				    "wrapper" => array(
				        "width" => "",
				        "class" => "",
				        "id" => ""
				    ),
				    "default_value" => "",
				    "maxlength" => "",
				    "allow_in_bindings" => 0,
				    "placeholder" => "",
				    "prepend" => "",
				    "append" => "",
				);

				$my_post = array(
				    'post_title'    => wp_strip_all_tags( 'Tour Packages' ),
				    'post_content'  => maybe_serialize($content_tour),
				    'post_status'   => 'publish',
				    'post_type'     => 'acf-field',
				    'post_excerpt'  => 'tour_packages',
				    'post_parent'   => $post_id
				);

				$post_id    = wp_insert_post($my_post);
        
        $this->vacation_rental_booking_customizer_nav_menu();

	    exit;
	}
}