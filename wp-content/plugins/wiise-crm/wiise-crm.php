<?php
/*
Plugin Name: Wiise CRM
Plugin URI: http://www.Wiise.no
Description: Wiise CRM
Author: Wiise.no
Version: 2.0.0
Author URI: http://www.wiise.no
*/

error_reporting(E_ALL ^ E_NOTICE); 

include('inc/functions.php');
include('inc/functions-db.php');
include('inc/class-users.php');
include('inc/class-companies.php');
include('inc/class-cron.php');
include('inc/class-leadgenerators.php');
include('inc/class-services.php');
include('inc/class-tasks.php');
include('inc/class-events.php');
include('inc/class-marketing.php');
include('inc/class-products.php');
include('inc/class-orders.php');
include('inc/class-settings.php');
include('inc/class-email_templates.php');
include('inc/class-utilities.php');
include('inc/class-visitors.php');

global $wcrm_db_version;
$wcrm_db_version = '1.0';

global $wcrm_prod_post_type, $wcrm_logged_user, $wcrm_logged_user_role;

define('WCRM_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

define('WCRM_SERVICE_POST_TYPE','wcrm_service');
define('WCRM_LEAD_GENERATOR_POST_TYPE','wcrm_leadgenerator');
define('WCRM_INBOX_POST_TYPE','wcrm_unassigned');
define('WCRM_SERVICE_ACTIVITY_POST_TYPE','wcrm_srvc_activity');
define('WCRM_SERVICE_AGREEMENTS_DATES','wcrm_service_agreement_dates');
if(!class_exists('wiiseCRM')){
	class wiiseCRM{

		var $end_imgs = array();
		var $plugin_url;
		var $amember_api_key = '';
		var $users_class;
		var $companies_class;
		var $cron_class;
		var $leadgen_class;
		var $services_class;
		var $tasks_class;
		var $products_class;
		var $orders_class;
		var $email_templates_class;
		var $cleaners_checklist_class;
		var $settings_class;
		var $utility_class;
		var $views_path;
		var $visitors_class;
		var $events_class;
		var $marketing_class;

		public function __construct(){

    		add_action('init', array($this, 'init'));

			$this->cron_class = new wcrmCron;
			$this->users_class = new wcrmUsers;
			$this->email_templates_class = new wcrmEmailTemplates;
			$this->leadgen_class = new wcrmLeadGenerators;
			$this->services_class = new wcrmServices;
			$this->tasks_class = new wcrmTasks;
			$this->orders_class = new wcrmOrders;
			$this->settings_class = new wcrmSettings;
			$this->utility_class = new wcrmUtilities;
			$this->products_class = new wcrmProducts;
			$this->companies_class = new wcrmCompanies;
			$this->visitors_class = new wcrmVisitors;
			$this->events_class = new wcrmEvents;
			$this->marketing_class = new wcrmMarketing;

			global $wpdb;
			$wpdb->wcrm_prod_post_type = wcrm_get_prod_post_type();

    		add_action('admin_init', array($this, 'admin_init'));
			add_action('admin_head', array($this,'plugin_header'));

			add_shortcode( 'wcrm_page', 'wcrm_custom_page' );
			add_action('wp_head',array($this,'wp_head'));
			add_action('wp_foot',array($this,'wp_foot'));
			add_action('wp_footer',array($this,'wp_footer'));


		}
    	public function init(){

    		date_default_timezone_set('CET');
			

			wcrm_init_configs();
											
			add_action('admin_menu', array($this,'wcrm_menu'));
			
			$this->create_post_type();

			$this->init_admin();

			$this->init_frontend(); 


			//wcrm_create_tables();
    	}

		
		function wcrm_menu() {
			add_menu_page('Wiise CRM', 'Wiise CRM', 'administrator', wcrm_admin_url(), null, 'dashicons-businesswoman', 10 );
			//add_submenu_page('visitvietnam','wiiseCRM Settings', 'Settings', 'manage_options', 'visitvietnam-settings', array($this,'settings_page') );
		}
		


		function init_admin(){

			//echo "Current server timezone: " . date_default_timezone_get();
			

			global $logged_user_id, $wcrm_logged_user, $wcrm_logged_user_role, $wcrm_admins;

			$uri = gArrayItem($_SERVER,'REQUEST_URI');
			if(strpos($uri,'/wcrm-admin') !== false){

				if($_POST) $this->admin_post_actions();

				$this->views_path = WCRM_PLUGIN_PATH.'admin/views/';

				$this->admin_get_actions();

				wcrm_admin_gatekeeper();

				$logged_user_id 	= get_current_user_id();
				if(intval($logged_user_id) > 0){
					$wcrm_logged_user 		= get_user_by('ID',$logged_user_id);
					$wcrm_logged_user_role 	= wcrm_get_logged_user_level();

					wcrm_set_admins_session();
				}

				$tmp = explode("/wcrm-admin/",$uri);
				$path = gArrayItem($tmp,1);
				$tmp2 = explode("?",$path);
				$admin_file = rtrim(gArrayItem($tmp2,0),'/');

				if($admin_file == '') 				$admin_file = 'dashboard/index';
				if($admin_file == 'events') 		$admin_file = 'events/events';
				if($admin_file == 'dashboard') 		$admin_file = 'dashboard/index';
				if($admin_file == 'services') 		$admin_file = 'services/list';
				if($admin_file == 'tasks') 			$admin_file = 'tasks/list';
				if($admin_file == 'products') 		$admin_file = 'products/list';
				if($admin_file == 'customers') 		$admin_file = 'customers/list';
				if($admin_file == 'settings') 		$admin_file = 'settings/general';
				if($admin_file == 'orders') 		$admin_file = 'orders/list';
				if($admin_file == 'leadgens') 		$admin_file = 'leadgens/list';
				if($admin_file == 'companies') 		$admin_file = 'companies/list';
				if($admin_file == 'admins') 		$admin_file = 'admins/list';
				if($admin_file == 'account') 		$admin_file = 'admins/account';

				if($admin_file == 'reload_inbox'){
					$has_new_inbox = 0;
					if(!wcrm_is_localhost()){
						$has_new_inbox = wcrm_read_emails_cron(100,0);
					}
					ob_get_clean();
					ob_start();
					$file = $this->views_path."dashboard/inbox-ajax-content.php";
					if(!file_exists($file)){
						echo 'not found';
						die();
					}else{
						include($file);
					}
					$content = ob_get_clean();

					$data =  ['has_new' => $has_new_inbox, 'html' =>$content];
					header("Content-type:application/json");
					echo json_encode($data);
					die();
				}else{

					if($admin_file == 'login'){
						//if(intval(get_current_user_id()) > 0 ){
						//	wp_redirect(wcrm_admin_url('dashboard'));
						//	die();
						//}else{
							include("admin/login.php");
						//}
	 				
					
					}else{
						if(!file_exists($this->views_path.$admin_file.'.php')){
							//setErrorMsg('Invalid URL');
							$admin_file = 'not-found';
						}
						include("admin/layout.php");	
					}
				}

				die();

			}


			if(is_singular('wcrm_leadgenerator')){
				$tmp = explode("/wcrm-frontend/",$uri);
				$path = gArrayItem($tmp,1);
				$tmp2 = explode("?",$path);
				$frontend_file = rtrim(gArrayItem($tmp2,0),'/');


				if(!file_exists(plugin_dir_path(__FILE__).'frontend/views/'.$frontend_file.'.php')){
					//setErrorMsg('Invalid URL');
					$frontend_file = 'not-found';
				}

				//include("frontend/layout.php");	

				die();
			}


		}

		function init_frontend(){

			add_filter( 'template_include', [$this,'template_for_shortcode'] );

			if($_POST) $this->admin_post_actions();

			$this->admin_get_actions();

			if(GET_Request('wcrm-r') != ''){
				$code = GET_Request('wcrm-r');
				global $wpdb;
				$r = $wpdb->get_row("SELECT * FROM wcrm_redirects WHERE code = '".$code."' ",ARRAY_A);
				if(gArrayItem($r,'ID') > 0){
					$url = gArrayItem($r,'url');

					$wpdb->update('wcrm_redirects',[
													'num_visits' => $r['num_visits'] + 1, 
													'datelastvisited' => date("Y-m-d H:i:s")
												  ], 
												  ['ID' => $r['ID']]);

					wp_redirect($url);
				}else{
					wp_redirect(get_bloginfo('url'));
				}
				die();
			}

			/*			
			if(strpos(gArrayItem($_SERVER,'REQUEST_URI'),'/apartment/') !== false){

				$uri = $_SERVER['REQUEST_URI'];
				if(strpos($uri,'?') !== false){
					list($uri,$extra) = explode("?",$uri);
				}

				$tmp = explode("/apartment/",$uri);

				$code = rtrim(gArrayItem($tmp,1),'/');


				$apartment = $this->apartment_class->get_apartment_by_slug($code);


				include('front/apartment.php');

				exit();

			}
			*/

		}
		public function template_for_shortcode($template){
			if ( is_singular() ) {
				global $post;
				if ( strpos( $post->post_content, 'wcrm_leadgenerator' ) !== false ) {
					$new_template = plugin_dir_path( __FILE__ ) . 'front/leadgenerator-page.php';

					if ( file_exists( $new_template ) ) {
						return $new_template;
					}
				}
			}
			return $template;
		}


    	public function create_post_type(){
			
			$pluginfolder = plugins_url( '' , __FILE__ );
			
		    register_post_type(WCRM_LEAD_GENERATOR_POST_TYPE, [
		        'label'               => 'WCRM Lead Generator', // Internal label
		        'public'              => false,         // Prevent from being public
		        'exclude_from_search' => true,          // Exclude from search results
		        'show_ui'             => false,         // Do not show in the admin UI
		        'show_in_menu'        => true,         // Do not show in admin menu
		        'show_in_nav_menus'   => false,         // Do not appear in navigation menus
		        'show_in_rest'        => false,         // Disable REST API support
		        'has_archive'         => false,         // No archive page
		        'rewrite'             => false,         // Disable URL rewriting
		        'supports'            => ['title', 'editor'], // Add only necessary features
		        'hierarchical'	      => true
		    ]);

		    register_post_type(WCRM_SERVICE_POST_TYPE, [
		        'label'               => 'WCRM Service', // Internal label
		        'public'              => false,         // Prevent from being public
		        'exclude_from_search' => true,          // Exclude from search results
		        'show_ui'             => false,         // Do not show in the admin UI
		        'show_in_menu'        => false,         // Do not show in admin menu
		        'show_in_nav_menus'   => false,         // Do not appear in navigation menus
		        'show_in_rest'        => false,         // Disable REST API support
		        'has_archive'         => false,         // No archive page
		        'rewrite'             => false,         // Disable URL rewriting
		        'supports'            => ['title', 'editor'], // Add only necessary features
		        'hierarchical'	      => true
		    ]);

		    register_post_type(WCRM_SERVICE_ACTIVITY_POST_TYPE, [
		        'label'               => 'WCRM Service', // Internal label
		        'public'              => false,         // Prevent from being public
		        'exclude_from_search' => true,          // Exclude from search results
		        'show_ui'             => false,         // Do not show in the admin UI
		        'show_in_menu'        => false,         // Do not show in admin menu
		        'show_in_nav_menus'   => false,         // Do not appear in navigation menus
		        'show_in_rest'        => false,         // Disable REST API support
		        'has_archive'         => false,         // No archive page
		        'rewrite'             => false,         // Disable URL rewriting
		        'supports'            => ['title', 'editor'], // Add only necessary features
		        'hierarchical'	      => true
		    ]);

			global $wcrm_configs;
			$service_status = gArrayItem($wcrm_configs,'service_status');
			if(!is_array($service_status)) $service_status = [];
			
			foreach($service_status as $status){		    

			    register_post_status($status, array(
			        'label'                     => wcrm_get_status_name_text($status),
			        'public'                    => true,
			        'show_in_admin_all_list'    => true,
			        'show_in_admin_status_list' => true,
			        'label_count'               => _n_noop('Custom Status (%s)', 'Custom Status (%s)'),
			    ));
			}


    	}

		function admin_post_actions(){
			$action = POST_Request('wcrm_action');

			if($action == 'login'){
				$login 		= POST_Request('login');
				$password 	= POST_Request('password');

				$user = wp_signon(['user_login' => $login, 'user_password' => $password]);

				if (is_wp_error($user)) {
					$data['success'] = 0;
					$data['error_msg'] = 'Invalid Username/Password.';

					if(GET_Request('is_ajax') == 1){
						header("Content-type:application/json");
						echo json_encode($data);
						die();
					}else{
						setErrorMsg('Invalid Username/Password.');
						wp_redirect(wcrm_admin_url('login'));
						die();
					}
			   	}else{
 					wp_set_current_user($user->ID);
 					 wp_set_auth_cookie($user->ID);
					$user_level = get_user_meta($user->ID,'wcrm_user_level',true);
					$logged_user_role 	= wcrm_get_user_role($user);

					if ($logged_user_role == 'administrator') {
						if($user_level == '') update_user_meta($user->ID,'wcrm_user_level','admin');
					}else{
						// BLOCK CONTACT LEVEL FROM LOGIN
						if($user_level == '' || $user_level == 'contact'){
							wp_logout();
							if(GET_Request('is_ajax') == 1){
								$data['success'] = 0;
								$data['error_msg'] = 'Invalid Username/Password.';								
							}else{
								setErrorMsg('Invalid Username/Password.');
								wp_redirect(wcrm_admin_url().'login');								
							}
						}
					}

					if(GET_Request('is_ajax') == 1){
						$data['success'] = 1;
						$data['error_msg'] = 'You have successfully logged in.';
						$data['user_firstname'] = get_user_meta($user->ID,'first_name',true);
						$data['user_lastname'] = get_user_meta($user->ID,'last_name',true);

						setSuccessMsg('You have successfully logged in.');
						header("Content-type:application/json");
						echo json_encode($data);
						die();
					}else{
						setSuccessMsg('You have successfully logged in.');
						wp_redirect(wcrm_admin_url('dashboard'));
						die('redirecting to dashboard');
					}
				}
				
			}elseif($action == 'forgotpass'){
				$email = POST_Request('login');
				$admin = wcrm_get_user_by_email($email);
				if($admin){
					$token = wp_generate_password(16,false);
					update_user_meta($admin->ID,'resetpass_token',$token);
					wcrm_send_email('admin_forgot_password',['receiver_email' => $admin->user_email, 'admin' => $admin,'resetpass_token' => $token]);
					wp_redirect(wcrm_admin_url('login').'?resetpass_sent=1');
					die();					
				}else{
					setErrorMsg('User not found.');
					wp_redirect(wcrm_admin_url('login'));
				}
				echo print_r_pre($user);
				die();
			}elseif($action == 'reset_pass'){
				$user_id = get_user_id_by_meta('resetpass_token',POSt_Request('resetpass_token'));
				$password = trim(POST_Request('password'));
				update_user_meta($user_id,'resetpass_token','');
				update_user_meta($user_id,'wcrm_user_plain_password',$password);
				wp_set_password($password, $user_id);
				$admin = get_user_by('ID',$user_id);
				wcrm_send_email('admin_password_updated',['receiver_email' => $admin->user_email, 'admin' => $admin,'password' => $password]);

				wp_redirect(wcrm_admin_url('login').'?passsword_updated=1');
				die();

			}

			$this->cron_class->post_actions($action);
			$this->utility_class->post_actions($action);
			$this->leadgen_class->post_actions($action);
			$this->tasks_class->post_actions($action);
			$this->services_class->post_actions($action);
			$this->events_class->post_actions($action);
			$this->marketing_class->post_actions($action);
			$this->orders_class->post_actions($action);
			$this->users_class->post_actions($action);
			$this->settings_class->post_actions($action);
			$this->email_templates_class->post_actions($action);
			$this->products_class->post_actions($action);
			$this->companies_class->post_actions($action);
			$this->visitors_class->post_actions($action);

		}

		public function admin_get_actions(){
			$action = GET_Request('wcrm_action');

			if($action == 'logout'){

				if(gArrayItem($_SESSION,'main_logged_user_id') > 0){
					$user_id = $_SESSION['main_logged_user_id'];

					$user = $this->users_class->get_user($user_id);
					$main_logged_user_id = get_current_user_id();

					// Set the current user
					wp_set_current_user( $user_id );

					// Create auth cookies so user stays logged in
					wp_set_auth_cookie( $user_id );

					// Trigger the login action
					do_action( 'wp_login', get_userdata( $user_id )->user_login, get_userdata( $user_id ) );
					$_SESSION['main_logged_user_id'] = 0;

			        setSuccessMsg('Welcome back');
			        wp_redirect(wcrm_admin_url('dashboard'));

				}else{

			        wp_logout();
			        wp_redirect(wcrm_admin_url('login'));
			        setSuccessMsg('You have successfully logged out');
				}

			}elseif($action == 'logout_all'){
			        wp_logout();
			        wp_redirect(wcrm_admin_url('login'));
			        setSuccessMsg('You have successfully logged out');
			}elseif($action == 'trackvisit'){
				$this->track_visit();
				die();
			}

			$this->cron_class->get_actions($action);
			$this->utility_class->get_actions($action);
			$this->leadgen_class->get_actions($action);
			$this->tasks_class->get_actions($action);
			$this->services_class->get_actions($action);
			$this->events_class->get_actions($action);
			$this->marketing_class->get_actions($action);
			$this->orders_class->get_actions($action);
			$this->settings_class->get_actions($action);
			$this->users_class->get_actions($action);
			$this->email_templates_class->get_actions($action);
			$this->products_class->get_actions($action);
			$this->companies_class->get_actions($action);
			$this->visitors_class->get_actions($action);

		}

			  		
    	public function admin_init(){			

    	}

		
	    public function track_visit() {
	        global $wpdb;


			if (isset($_COOKIE['wcrm_last_visit']) && time() - $_COOKIE['wcrm_last_visit'] < 900) {
			    return; // Skip logging if last visit was less than 5 minutes ago
			}
			setcookie('wcrm_last_visit', time(), time() + 900, "/");

	        $user_ip  = $_SERVER['REMOTE_ADDR'];
	        $country  = '';

	        if($user_ip != ''){ // IF COUNTRY IN VISITORS DB GET COUNTRY FROM DB
	        	$d = $wpdb->get_row("SELECT * FROM wcrm_visitors WHERE user_ip LIKE '".$user_ip."' AND country != '' ");
	        	$country = gArrayItem($d,'country');
	        }

			if($country == ''){ // IF COUNTRY NOT FOUND GET VIA API
				$data = json_decode(wcrm_get_curl_data('http://ip-api.com/json/'.$user_ip),true);
				if(!is_array($data)) $data = [];
				$country = gArrayItem($data,'countryCode');
			}
			

	        $user_id  = get_current_user_id(); // Get logged-in user ID, 0 if guest
	        $details  = json_encode(array_merge([
	            'user_agent' => $_SERVER['HTTP_USER_AGENT'], 
	            'referrer'   => $_SERVER['HTTP_REFERER'] ?? '',
	            'url'        => home_url(add_query_arg([], $_SERVER['REQUEST_URI']))], $data)
	        );

	        // Insert visit data into the database
	        $wpdb->insert('wcrm_visitors',
	            [
	                'user_ip'    => $user_ip,
	                'user_id'    => $user_id,
	                'details'    => $details,
	                'country' 	 => $country,
	                'date_visit' => current_time('mysql'),
	            ],
	            ['%s', '%d', '%s', '%s']
	        );

	        echo $user_ip.'|'.$country;
	    }

		function plugin_header() {
			$pluginfolder = plugins_url( '' , __FILE__ );

			global $post_type;

		}


		function wp_head(){
			global $wcrm_head_codes;
			echo $wcrm_head_codes;
		}

		function wp_foot(){
		}

		function wp_footer(){
			global $wcrm_foot_codes;
			echo $wcrm_foot_codes;
			echo '<script type="text/javascript" src="'.wcrm_admin_url().'?wcrm_action=trackvisit" ></script>';
		}


	}
	
}


if(class_exists('wiiseCRM')){
	global $wiiseCRM;	

	$wiiseCRM = new wiiseCRM();

	register_activation_hook(__FILE__, 'wcrm_create_tables');

}



?>