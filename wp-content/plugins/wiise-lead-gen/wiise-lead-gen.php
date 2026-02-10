<?php
/*
Plugin Name: Wiise Lead Generator
Plugin URI: http://www.Wiise.no
Description: Lead/Signup popup generator
Author: Wiise.no
Version: 2.0.0
Author URI: http://www.wiise.no
*/

if(!session_id()) session_start();

include('inc/functions.php');
include('inc/wiise-captcha.php');


if(!class_exists('wiiseLeadGen')){
	class wiiseLeadGen{

		const POST_TYPE = 'wiise-lead-gen';
		const POST_TYPE_ENTRY = 'wiise-lead-gen-entry';

		public function __construct(){

    		add_action('init', array($this, 'init'));
    		add_action('admin_init', array($this, 'admin_init'));

		}


    	public function init(){
			
			if(!session_id()) session_start();

			wlg_init_configs();
											
			
			$this->create_post_type();

			$this->init_admin();

			$this->init_frontend();

			add_action('wp_footer',[$this,'add_popup_codes']);
			add_action('wp_enqueue_scripts', [$this,'enqueue_styles'],0);
			add_action('wp_enqueue_scripts', [$this,'enqueue_scripts']);
			add_action('wp_head',[$this,'wp_head']);

    	}

		
		function wlg_menu() {
			add_menu_page('Wiise Lead Gen', 'Wiise Lead Gen', 'administrator', 'wiise-lead-gen', array($this,'main_page'), plugins_url( '' , __FILE__ ).'/assets/img/admin-menu.png', 10 );
			add_submenu_page('wiise-lead-gen','Wiise Lead Gen Settings', 'Settings', 'manage_options', 'wiise-lead-gen-settings', array($this,'settings_page') );
			//add_submenu_page('visitvietnam','visitVietnam Settings', 'Settings', 'manage_options', 'visitvietnam-settings', array($this,'settings_page') );
		}
		
		


		function init_admin(){

			add_action('admin_menu', array($this,'wlg_menu'));
			add_action('admin_head', array($this,'admin_styles'));


		}


		function admin_styles() {
		  echo '<link type="text/css" rel="stylesheet" href="'.plugin_dir_url(__FILE__).'assets/css/wiise-lead-gen-admin.css'.'" >';
		}

		function main_page(){
			if( ! class_exists( 'pagination' ) ) {
				require_once( plugin_dir_path( __FILE__ ) . '/lib/pagination.class.php' );
			}
			wp_enqueue_script('thickbox');
			wp_enqueue_style('thickbox');

			include('inc/admin-main_page.php');
		}


		function settings_page(){
			include('inc/admin-settings_page.php');

		}

		function init_frontend(){


			if($_POST) $this->admin_post_actions();

			$this->admin_get_actions();
			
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
		function enqueue_styles(){
			wp_enqueue_style( 'bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css' );
			wp_enqueue_style( 'wiise=l-lead-gen-css', plugin_dir_url(__FILE__).'assets/css/wiise-lead-gen.css');
			//wp_enqueue_style( 'wiise=l-lead-gen-datepickerx-css', plugin_dir_url(__FILE__).'assets/DatePickerX/css/DatePickerX.css');
		}

		function enqueue_scripts(){

			wp_enqueue_script('fontawesome','https://kit.fontawesome.com/48ccd199be.js');
			wp_enqueue_script('bootstrap-popper','https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js');
			wp_enqueue_script('bootstrap','https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js');
			wp_enqueue_script('wiise-lead-gen-js',plugin_dir_url(__FILE__).'assets/js/wiise-lead-gen.js');			
			//wp_enqueue_script('wiise-lead-gen-datepickerx-js',plugin_dir_url(__FILE__).'assets/DatePickerX/js/DatePickerX.js');			
		}

		public function wp_head(){
			?>
			<script>
			var BASE_URL = '<?php echo bloginfo('url').'/' ?>';	
			</script>
			<?php 
		}


    	public function create_post_type(){
			
			$pluginfolder = plugins_url( '' , __FILE__ );
			
			/*
			register_post_type('wiise-leads', 
				array(
					'label' => 'Wiise Leads',
					'description' => '',
					'public' => false,
					'show_ui' => true,
					'capability_type' => 'page',
					'hierarchical' => true,
					'rewrite' => array('slug' => 'wiise-leads'),
					'supports' => array('title'),
					'exclude_from_search' => true,
					'show_in_nav_menus' => false,
					)
				);	
			*/

			register_post_type(self::POST_TYPE_ENTRY, 
				array(
					'label' => 'Wiise Lead Entries',
					'description' => '',
					'public' => false,
					'show_ui' => false,
					'capability_type' => 'page',
					'hierarchical' => true,
					'rewrite' => array('slug' => 'wiise-lead-entry'),
					'supports' => array('title'),
					'exclude_from_search' => true,
					'show_in_nav_menus' => false,
					)
				);	


    	}

		function admin_post_actions(){
			$action = POST_Request('action');

			if($action == 'login'){
				$login 		= POST_Request('login');
				$password 	= POST_Request('password');

				$user = wp_signon(['user_login' => $login, 'user_password' => $password]);

				if($user){
					setSuccessMsg('You have successfully logged in.');
					wp_redirect(wlg_admin_url().'dashboard');
				}else{
					setErrorMsg('Invalid Username/Password.');
					wp_redirect(wlg_admin_url().'login');
				}
				
			}elseif($action == 'wiiseleadgen-save_settings'){
				$this->save_settings();
			}


		}

		public function admin_get_actions(){
			global $wpdb;

			$action = GET_Request('action');

			if($action == 'logout'){
		        wp_logout();

		        setSuccessMsg('You have successfully logged out');
		        wp_redirect(wlg_admin_url('login'));
			}elseif($action == 'wiiseleadgen-reset'){
				wlg_set_user_session('wiiseLeadGen_id',0);
				wlg_set_user_session('wiiseLeadGenStep',0);				
			}elseif($action == 'wiiseleadgen-delete' && GET_Request('id') > 0){	
				wp_delete_post(GET_Request('id'),true);
		        setSuccessMsg('Entry deleted');
				wp_redirect(get_admin_url().'/admin.php?page=wiise-lead-gen');
			}elseif($action == 'wiiseleadgen-send_confirmation_email' && GET_Request('id') > 0){
				$result = $this->send_request_email(GET_Request('id'),'confirmation');
				if(gArrayItem($result,'status') == 1){
		        	setSuccessMsg('Email confirmation sent to user.');
		        }else{
		        	setErrorMsg(gArrayItem($result,'error'));
		        }
				wp_redirect(get_admin_url().'/admin.php?page=wiise-lead-gen');
				die();
			}elseif($action == 'wiiseleadgen-send_notification_email' && GET_Request('id') > 0){
				$result = $this->send_request_email(GET_Request('id'));
				if(gArrayItem($result,'status') == 1){
		        	setSuccessMsg('Email notification sent to admin.');
		        }else{
		        	setErrorMsg(gArrayItem($result,'error'));
		        }
				wp_redirect(get_admin_url().'/admin.php?page=wiise-lead-gen');
				die();
			}elseif($action == 'wiise-captcha'){

				$width = isset($_GET['width']) ? $_GET['width'] : '120';
				$height = isset($_GET['height']) ? $_GET['height'] : '40';
				$characters = isset($_GET['characters']) && $_GET['characters'] > 1 ? $_GET['characters'] : '6';

				$font = plugin_dir_path(__FILE__).'assets/font/monofont.ttf';

				$captcha = new CaptchaSecurityImages($width,$height,$characters,$font);    			

				die();
			}elseif($action == 'wiiseleadgen-loadstep'){

				$step 				= intval(GET_Request('step'));
				$error_msg 			= '';
				$wiiseLeadGen_id 	= intval(wlg_get_user_session('wiiseLeadGen_id'));

				//echo $wiiseLeadGen_id.'<br>';

				wlg_set_user_session('wiiseLeadGenStep',$step);

				if($wiiseLeadGen_id == 0){						
					$wpdb->insert($wpdb->posts,['post_title' => '', 'post_status' => 'pending', 'post_type' => self::POST_TYPE_ENTRY, 'post_date' => date("Y-m-d H:i:s")]);

					$wiiseLeadGen_id = $wpdb->insert_id;
					wlg_set_user_session('wiiseLeadGen_id',$wiiseLeadGen_id);
					$wiiseLeadGen 		= get_post($wiiseLeadGen_id);
				}else{
					$wiiseLeadGen 		= get_post($wiiseLeadGen_id);
					if(!$wiiseLeadGen){
						$wpdb->insert($wpdb->posts,['post_title' => '', 'post_status' => 'pending', 'post_type' => self::POST_TYPE_ENTRY, 'post_date' => date("Y-m-d H:i:s")]);

						$wiiseLeadGen_id = $wpdb->insert_id;
						wlg_set_user_session('wiiseLeadGen_id',$wiiseLeadGen_id);
						$wiiseLeadGen 		= get_post($wiiseLeadGen_id);
					}

				}
				
				//echo $wiiseLeadGen->post_title;
				
				$service_type = $wiiseLeadGen->post_title;

				if($_POST){

					if($step > 1){

						if($step == 5){

							if(trim(POST_Request('security_code')) == ''){
								$error_msg .= '<li>Skriv inn sikkerhetskode</li>';
							}else{
								if(trim(POST_Request('security_code')) != gArrayItem($_SESSION,'wiiseleadgen-security_code')){
									$error_msg .= '<li>Du har angitt en ugyldig sikkerhetskode</li>';
								}else{

									$wpdb->update($wpdb->posts,['post_status' => 'publish'],['ID' => $wiiseLeadGen_id]);

									/*
									$user = json_decode(gArrayItem($serviceRequest,'user'),true);
									$user['address1'] = trim(POST_Request('address1'));
									$user['address2'] = trim(POST_Request('address2'));
									$user['zip'] = trim(POST_Request('zip'));
									$user['city'] = trim(POST_Request('city'));

									$this->db->set('user',json_encode($user));
									*/

									//send_service_request_to_customer($serviceRequest);
									//send_service_request_to_heco($serviceRequest);
									$send_email_to_user = intval(get_option('wiiseleadgen-send_email_to_user'));

									if($send_email_to_user == 1){
										$this->send_request_email($wiiseLeadGen_id,'confirmation');
									}
									$this->send_request_email($wiiseLeadGen_id);
								}
							}


						}elseif($step == 4){

							if(trim(POST_Request('firstname')) == ''){
								$error_msg .= '<li>Skriv inn ditt fornavn</li>';
							}
							if(trim(POST_Request('email')) == ''){
								$error_msg .= '<li>Skriv inn din email</li>';
							}
							if($service_type == 'Service/vedlikehold'){ 
								if(trim(POST_Request('service_date')) == ''){
									$error_msg .= '<li>Skriv inn din foretrukne dato</li>';
								}
							}

							$user = array();

							$user['firstname'] 		= trim(POST_Request('firstname'));
							$user['lastname'] 		= trim(POST_Request('lastname'));
							$user['company_name'] 	= trim(POST_Request('company_name'));
							$user['email'] 			= trim(POST_Request('email'));
							$user['phone'] 			= trim(POST_Request('phone'));

							update_post_meta($wiiseLeadGen_id,'user',json_encode($user));
							update_post_meta($wiiseLeadGen_id,'service_date',strtotime(POST_Request('service_date')));

						}elseif($step == 3){

							$service_data = json_decode(get_post_meta($wiiseLeadGen_id, 'service_data',true),true);
							if(!is_array($service_data)) $service_data = array();


							if($service_type == 'Service/vedlikehold'){

								if(trim(POST_Request('sub_service_type')) == ''){
									$error_msg .= '<li>Vennligst spesifiser din service forespørsel</li>';
								}
								if(trim(POST_Request('descproblem')) == ''){
									$error_msg .= '<li>Skriv inn beskrivelsen av problemet</li>';
								}

								$sub_service_type = array(POST_Request('sub_service_type'));

								$service_data['sub_service_type'] 			= $sub_service_type;
								$service_data['manufacturer_model'] 		= POST_Request('manufacturer_model');
								$service_data['serial_number']				= POST_Request('serial_number');
								$service_data['have_service_agreement'] 	= POST_Request('have_service_agreement');
								$service_data['descproblem']				= POST_Request('descproblem');

							}elseif($service_type == 'Utstyr/instrument'){

								if(trim(POST_Request('prod_area')) == ''){
									$error_msg .= '<li>Velg produktområde</li>';
								}
								if(trim(POST_Request('prod_model')) == ''){
									$error_msg .= '<li>Velg produktmerke/modell</li>';
								}
								if(trim(POST_Request('prod_request_type')) == ''){
									$error_msg .= '<li>Velg typen for forespørelsen</li>';
								}
								if(trim(POST_Request('descrequest')) == ''){
									$error_msg .= '<li>Spesifiser din forespørsel</li>';
								}

								$service_data['prod_area'] 					= POST_Request('prod_area');
								$service_data['prod_model'] 				= POST_Request('prod_model');
								$service_data['prod_request_type']			= POST_Request('prod_request_type');
								$service_data['howtocontact'] 				= POST_Request('howtocontact');
								$service_data['descrequest']				= POST_Request('descrequest');
							}elseif($service_type == 'Serviceavtale'){

								$services_offered = POST_Request('services_offered');
								if(!is_array($services_offered)) $services_offered = array();

								if(count($services_offered) == 0){
									$error_msg .= '<li>Velg tjenester som tilbys</li>';
								}

								if(trim(POST_Request('additional_info')) == ''){
									$error_msg .= '<li>Angi tilleggsinformasjon</li>';
								}

								$service_data['services_offered'] 			= POST_Request('services_offered');
								$service_data['additional_info']			= POST_Request('additional_info');

							}

							update_post_meta($wiiseLeadGen_id,'service_data',json_encode($service_data));

						}elseif($step == 2){
							$post_title = trim(POST_Request('service_type'));
							$wpdb->update($wpdb->posts,['post_title' => $post_title],['ID' => $wiiseLeadGen_id]);
							$wiiseLeadGen->post_title = $post_title;
							//echo $post_title;

						}

						update_post_meta($wiiseLeadGen_id,'ip_address',get_ip_address());
						wlg_set_user_session('wiiseLeadGen_id',$wiiseLeadGen_id);
					}
				}


				if($error_msg != ''){
					$step = $step - 1;
					setErrorMsg('<ul class="mb-0">'.$error_msg.'</ul>');
					wlg_set_user_session('wiiseLeadGenStep',$step);
				}


				$wiiseLeadGen_id	= wlg_get_user_session('wiiseLeadGen_id');
				$wiiseLeadGenStep	= wlg_get_user_session('wiiseLeadGenStep');
				include(plugin_dir_path(__FILE__).'inc/popup.php');

				if($error_msg == '' && $step == 5){
					wlg_set_user_session('wiiseLeadGen_id',0);
					wlg_set_user_session('wiiseLeadGenStep',0);
					$wiiseLeadGen_id = 0;
					$wiiseLeadGenStep = 0;
				}

				die();
			}


		}

		public function save_settings(){

			update_option('wiiseleadgen-receiver_email',POST_Request('receiver_email'));
			update_option('wiiseleadgen-sender_email_admin',POST_Request('sender_email_admin'));
			update_option('wiiseleadgen-sender_name_admin',POST_Request('sender_name_admin'));
			update_option('wiiseleadgen-notification_email_subject',POST_Request('notification_email_subject'));
			update_option('wiiseleadgen-notification_email_message',POST_Request('notification_email_message'));
			update_option('wiiseleadgen-send_email_to_user',POST_Request('send_email_to_user'));
			update_option('wiiseleadgen-sender_email_user',POST_Request('sender_email_user'));
			update_option('wiiseleadgen-sender_name_user',POST_Request('sender_name_user'));
			update_option('wiiseleadgen-confirmation_email_subject',POST_Request('confirmation_email_subject'));
			update_option('wiiseleadgen-confirmation_email_message',POST_Request('confirmation_email_message'));
			update_option('wiiseleadgen-smtp_host',POST_Request('smtp_host'));
			update_option('wiiseleadgen-smtp_username',POST_Request('smtp_username'));
			update_option('wiiseleadgen-smtp_password',POST_Request('smtp_password'));
			update_option('wiiseleadgen-smtp_port',POST_Request('smtp_port'));
			update_option('wiiseleadgen-smtp_encryption',POST_Request('smtp_encryption'));

			setSuccessMsg('Settings Updated');
			wp_redirect(admin_url().'/admin.php?page=wiise-lead-gen-settings');

			die();
		}

		public function add_popup_codes(){
			//die();
			$wiiseLeadGenStep	= 0;
			$wiiseLeadGen_id = 0;
			$wiiseLeadGen = object;
			include(plugin_dir_path(__FILE__).'inc/popup.php');
		}

			  		
    	public function admin_init(){			

    	}

		function plugin_header() {
			$pluginfolder = plugins_url( '' , __FILE__ );

			global $post_type;

		}


		function send_request_email($wiiseLeadGen_id = 0, $email_type = 'notification'){


			$wiiseLeadGen 	= get_post($wiiseLeadGen_id);

			$service_data 	= json_decode(get_post_meta($wiiseLeadGen_id,'service_data',true),true);
			$user 			= json_decode(get_post_meta($wiiseLeadGen_id,'user',true),true);
			$service_type   = $wiiseLeadGen->post_title;
			$service_date   = get_post_meta($wiiseLeadGen_id,'service_date',true);
			$subject 		= '';
			$message 		= '';
			$status 		= 0;
			$error 			= '';


			if(!is_array($service_data)) 	$service_data = array();
			if(!is_array($user)) 			$user 		= array();

		
			if(gArrayItem($user,'email') != ''){

				$data = ['ID' => $wiiseLeadGen_id, 'service_type' => $service_type, 'service_data' => $service_data, 'service_date' => $service_date, 'user' => $user];

				$data2 = array_merge(['service_type' => $service_type], $service_data, $user);
				$data2['ID'] = $wiiseLeadGen_id;
				$data2['request_num'] = $wiiseLeadGen_id;

				$data2['service_request_info'] 	= get_service_request_info_html($data);
				$data2['user_info']				= get_service_request_user_info_html($data);

				$details = get_email_subject_message('wiiseleadgen-'.$email_type.'_email', $data2);

				$subject 	= $details['subject'];
				$message 	= $details['message'];						
				


				if($email_type == 'confirmation'){
					$receiver 	= gArrayItem($user,'email');
					$replyto 	= '';
					$sender_email 	= get_option('wiiseleadgen-sender_email_user');  
					$sender_name 	= get_option('wiiseleadgen-sender_name_user');  

				}else{
					$receiver 		= get_option('wiiseleadgen-receiver_email');
					$replyto 		= gArrayItem($user,'email');
					$sender_email 	= get_option('wiiseleadgen-sender_email_admin');  
					$sender_name 	= get_option('wiiseleadgen-sender_name_admin');  

				}

				if($sender_email == '') $sender_email 	=  get_bloginfo('admin_email');



				if(trim($subject) != '' && trim(strip_tags($message)) != ''){
					$result = $this->send_email($sender_name, $sender_email, $replyto, $receiver, $subject, $message);
					if($result == "SUCCESS") {
						$status = 1;
					}else{
						$error = $result;
					}
				}else{
					$error =  'Subject/Message Empty';	
				}


			}else{
				$error = 'User email empty';	
			}

			return ['status' => $status, 'error' => $error, 'subject' => $subject, 'message' => $message];

		}


		public function send_email($sender_name = '', $sender_email = '', $replyto = '',$receiver = '', $subject = '', $message = ''){



			$smtp_host 			= get_option('wiiseleadgen-smtp_host');
			$smtp_username 		= get_option('wiiseleadgen-smtp_username');
			$smtp_password 		= get_option('wiiseleadgen-smtp_password');
			$smtp_port 			= get_option('wiiseleadgen-smtp_port');
			$smtp_encryption 	= get_option('wiiseleadgen-smtp_encryption');

			if($smtp_host != '' && $smtp_username != '' && $smtp_password != ''){

				//require ABSPATH . WPINC.'/PHPMailer/PHPMailer.php';
				require_once( plugin_dir_path( __FILE__ ) . '/lib/PHPMailer/PHPMailer.php' );

				//echo ABSPATH . WPINC.'/PHPMailer/PHPMailer.php';

				$mail = new Wiise_PHPMailer;

				//$mail->SMTPDebug = 3;                               // Enable verbose debug output

				$mail->isSMTP();                 
				$mail->Host 		= $smtp_host;
				$mail->SMTPAuth 	= true;          
				$mail->Username 	= $smtp_username;
				$mail->Password 	= $smtp_password;
				$mail->SMTPSecure 	= $smtp_encryption;
				$mail->Port 		= $smtp_port;
				$mail->CharSet 		= "UTF-8";

				$mail->From = $sender_email;
				$mail->FromName = $sender_name;

				if(strpos($receiver,',') !== false){
					$receivers = explode(",",$receiver);
					foreach($receivers as $r){
						$mail->addAddress(trim($r));
					}
				}else{
					$mail->addAddress($receiver);
				}

				if($replyto != '') $mail->addReplyTo($replyto);
				//$mail->addCC('cc@example.com');
				//$mail->addBCC('bcc@example.com');

				//$mail->WordWrap = 50;                                 // Set word wrap to 50 characters
				//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
				//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML

				$mail->Subject = $subject;
				$mail->Body    = $message;
				//$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

				if(!$mail->send()) {
				    return 'Mailer Error: ' . $mail->ErrorInfo;
				} else {
				    return 'SUCCESS';
				}


			}else{
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				//$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers = "Content-Type: text/html; charset=UTF-8" . "\r\n";;			

				if($sender_name != '') $headers .= "From: ".$sender_name.' <'.$sender_email.'>' . "\r\n";
				else $headers .= "From: ".$sender_email." " . "\r\n";

				if($replyto != '') $headers .= "Reply-to: <".$replyto.">" . "\r\n";

				mail($receiver, $subject , $message,$headers);

			}




		}



	}
	
}


if(class_exists('wiiseLeadGen')){
	global $wiiseLeadGen;	

	$wiiseLeadGen = new wiiseLeadGen();

}



?>