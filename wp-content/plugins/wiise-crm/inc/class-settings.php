<?php 

class wcrmSettings{

	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-setting' && GET_Request('id') > 0){
			$this->delete_setting(GET_Request('id'));
		}elseif($action == 'migrate_email_templates'){
			$this->migrate_email_templates();
		}elseif($action == 'reset_color_theme'){
			$this->reset_color_theme();
		}elseif($action == 'upload_login_bg_images'){
			$this->upload_login_bg_images();
		}elseif($action == 'upload_login_images'){
			$this->upload_login_images();
		}elseif($action == 'delete_login_page_image'){
			$this->delete_login_page_image();
		}
	}

	public function post_actions($action = ''){
		if($action == 'save_general_settings'){
			$this->save_general_settings();
		}elseif($action == 'save_email_settings'){
			$this->save_email_settings();
		}elseif($action == 'save_status_colors'){
			$this->save_status_colors();
		}elseif($action == 'test_smtp'){
			$this->wcrm_test_smtp();
		}elseif($action == 'test_imap'){
			$this->wcrm_test_imap();
		}elseif($action == 'save_theme_colors'){
			$this->save_theme_colors();
		}elseif($action == 'save_login_page_settings'){
			$this->save_login_page_settings();
		}elseif($action == 'upload_login_page_image_set'){
			$this->upload_login_page_image_set();
		}
	}

	public function save_general_settings(){

		$general_settings = json_decode(get_option('wcrm-general_settings'),true);
		if(!is_array($general_settings)) $general_settings = [];

		$general_settings['product_source'] = POST_Request('product_source');
		$general_settings['product_source_other'] = POST_Request('product_source_other');

		update_option('wcrm-general_settings',wcrm_jsonEncode($general_settings));
		update_option('wcrm_date_format',POST_Request('date_format'));
		//update_option('wcrm-service_completion_default_actions',POST_Request('service_completion_default_actions'));
		update_option('wcrm-service_inspection_default_actions',POST_Request('service_inspection_default_actions'));
		update_option('wcrm-task_inspection_default_actions',POST_Request('task_inspection_default_actions'));

		setSuccessMsg('Email Settings Updates');
		wp_redirect(wcrm_admin_url('settings/#general_settings'));
		die();

	}

	public function save_theme_colors(){
		$theme_colors = POST_Request('theme_classes');
		update_option('wcrm_theme_colors',json_encode($theme_colors));
		setSuccessMsg('Theme Colors Updated');
		wp_redirect(wcrm_admin_url('settings/#theme_colors'));		
	}

	public function save_login_page_settings(){
        $login_page_settings = json_decode(get_option('wcrm-login_page_settings'),true);
         if(!is_array($login_page_settings)) $login_page_settings = [];
		$data = [];
        $seasons  	= ['summer','autumn','winter','spring'];
		$tods 		= ['morning','afternoon','evening','midnight'];
        $bgs 		= gArrayItem($login_page_settings,'bgs');
        $login_imgs = gArrayItem($login_page_settings,'login_imgs');
        $quotes 	= POST_Request('quote');
        $quotes2 	= POST_Request('quote2');

       foreach($seasons as $season){



			$login_page_settings['quotes'] 			= $quotes;
			$login_page_settings['quotes2'] 		= $quotes2;
			$login_page_settings['time_interval'] 	= POST_Request('time_interval');
			$login_page_settings['season_interval'] = POST_Request('season_interval');
		}

		//$login_page_settings['bgs'] 			= POST_Request('bgs');
		//$login_page_settings['login_imgs']		= POST_Request('login_imgs');


		$login_logo = '';
		$result = wcrm_upload_to_wp_media_library($_FILES['login_logo']);
		if(gArrayItem($result,'url') != '') $login_page_settings['login_logo'] = gArrayItem($result,'url');

		if(POST_Request('redirect_delay') != '') $login_page_settings['redirect_delay'] = POST_Request('redirect_delay');

		update_option('wcrm-login_page_settings',json_encode($login_page_settings));

		setSuccessMsg('Login Page Settings Updated');
		wp_redirect(wcrm_admin_url('settings/login_page'));		
		die();



	}
	public function upload_login_page_image_set(){
		global $wpdb;
		$login_page_settings = json_decode(get_option('wcrm-login_page_settings'),true);
		$image_sets = gArrayItem($login_page_settings,'image_sets');
		if(!is_array($image_sets)) $image_sets = [];
		$season = POST_Request('season');
		$tod  	= POST_Request('tod');


		$image_set = [];
		$result_bg = wcrm_upload_to_wp_media_library($_FILES['bg_img']);
		if(gArrayItem($result_bg,'url') != ''){
			$login_img = '';
			$result_login_img = wcrm_upload_to_wp_media_library($_FILES['login_img']);
			if(gArrayItem($result_login_img,'url') != ''){
				$login_img = gArrayItem($result_login_img,'url');
			}
			$wpdb->insert('wcrm_login_page_images',['bg_img' => $result_bg['url'],'login_img' => $login_img,'season' => $season, 'tod' => $tod]);
		}

		setSuccessMsg('Image(s) Uploaded');
		wp_redirect(wcrm_admin_url('settings/login_page'));		
		die();

	}
	public function delete_login_page_image(){
		global $wpdb;
		$wpdb->delete('wcrm_login_page_images',['ID' => GET_Request('id')]);
		setSuccessMsg('Image(s) Deleted');
		wp_redirect(wcrm_admin_url('settings/login_page'));		
	}
	public function save_email_settings(){

		$settings = [];
		$settings['host'] 		= POST_Request('host');
		$settings['port'] 		= POST_Request('port');
		$settings['username'] 	= POST_Request('username');
		$settings['password'] 	= POST_Request('password');
		$settings['encryption'] 	= POST_Request('encryption');
		$settings['autocreate_task'] 		= POST_Request('autocreate_task');
		$settings['autocreate_task-host'] 		= POST_Request('autocreate_task_host');
		$settings['autocreate_task-port'] 		= POST_Request('autocreate_task_port');
		$settings['autocreate_task-username'] 	= POST_Request('autocreate_task_username');
		$settings['autocreate_task-password'] 	= POST_Request('autocreate_task_password');
		$settings['autocreate_task-encryption'] = POST_Request('autocreate_task_encryption');

		$settings['sender_email'] 	= POST_Request('sender_email');
		$settings['sender_name'] 	= POST_Request('sender_name');
		$settings['host_out'] 		= POST_Request('host_out');
		$settings['port_out'] 		= POST_Request('port_out');
		$settings['username_out'] 	= POST_Request('username_out');
		$settings['password_out'] 	= POST_Request('password_out');
		$settings['encryption_out'] 	= POST_Request('encryption_out');
		$settings['disable_ssl_verification_out'] = intval(POST_Request('disable_ssl_verification_out'));

		update_option('wcrm-sending_receiving_settings',wcrm_jsonEncode($settings));

		update_option('wcrm-new_service_admin_email',POST_Request('new_service_admin_email'));

		setSuccessMsg('Email Settings Updates');
		wp_redirect(wcrm_admin_url('settings/#email_settings'));
		die();

	}
	function reset_color_theme(){
		update_option('wcrm_theme_colors','{}');
		setSuccessMsg('Theme colors has been reset to default.');
		wp_redirect(wcrm_admin_url('settings/#theme_colors'));
		die();
	}

	function save_status_colors(){
		$status 	= POST_Request('status');
		$bgcolor 	= POST_Request('bgcolor');
		$txtcolor 	= POST_Request('txtcolor');

		$status_colors = array();
		foreach($status as $i => $v){
			if(trim($v) != ''){
				array_push($status_colors,array('status' => trim($v), 'bgcolor' => trim(gArrayItem($bgcolor,$i)), 'txtcolor' => trim(gArrayItem($txtcolor,$i))));
			}
		}

		update_option('wcrm-status_colors',wcrm_jsonEncode($status_colors));
		setSuccessMsg('Email Settings Updates');
		wp_redirect(wcrm_admin_url('settings/#status_colors'));
	}


	public function get_settings($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND ".$index." = '".$value."' ";
		}
		
		$settings = $wpdb->get_results("SELECT * FROM wcrm_settings WHERE ".$where,ARRAY_A);

		return $settings;
	}

	public function get_setting($id = 0){
		global $wpdb;

		$setting = $wpdb->get_row("SELECT * FROM wcrm_settings WHERE ID = ".$id, ARRAY_A);

		return $setting;
	}

	public function count_settings($setting_id){
		global $wpdb;

		return intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM wcrm_settings WHERE setting_id = ".$setting_id),'num_rows'));
	}

	public function delete_setting($id = 0){
		global $wpdb;

		$setting = $this->get_setting($id);
		if(gArrayItem($setting,'ID') > 0){
			$wpdb->delete('wcrm_settings',['ID' => $id]);

			setSuccessMsg('Setting Deleted Successfully');
			wp_redirect(wcrm_admin_url('settings/?apartment='.gArrayItem($setting,'apartment_id')));
			die();
		}
	}

	function wcrm_test_smtp(){

		$data['status'] = 'error';
		$data['message'] = 'Could not send test email.';

		$options['sender_email'] = POST_Request('sender_email');
		$options['sender_name'] = POST_Request('sender_name');
		$options['host_out'] = POST_Request('host');
		$options['port_out'] = POST_Request('port');
		$options['username_out'] = POST_Request('username');
		$options['password_out'] = POST_Request('password');
		$options['encryption_out'] = POST_Request('encryption');
		$options['disable_ssl_verification_out'] = POST_Request('disable_ssl');


		$send_to = POST_Request('send_to');

		$_SESSION['wcrm_test_smtp_options'] = $options;

		$subject = 'Wiise CRM Test SMTP';
		$message = 'The quick brown fox jumps over the lazy dog.';

		if(wp_mail($send_to, $subject, $message)){
			$data['status'] == 'success';
			$data['message'] = 'Test email successfully sent.';
		}

		$_SESSION['wcrm_test_smtp_options'] = null;

		header('Content-Type: application/json; charset=utf-8');
		echo wcrm_jsonEncode($data);		
		die();
	}

	function wcrm_test_imap(){
		ini_set('display_errors',0);
		error_reporting(E_ERROR | E_PARSE);

		$message = 'Connection failed.';

		$inbox = imap_open('{'.POST_Request('host').'/imap/'.POST_Request('encryption').'}INBOX',POST_Request('username'),POST_Request('password')) or die('Cannot connect to domain: ' . imap_last_error());
		$message = 'Connection successfull';

		echo $message;
		die();
	}




	/*
	EMAIL TEMPLATES
	*/


	function save_email_template(){
		$code = POST_Request('email_template_code');
		$subject = POST_Request('email_template_subject');
		$message = POST_Request('email_template_message');

		if($code != ''){
			update_option('wcrm-email_template_subject_'.$code, $subject);
			update_option('wcrm-email_template_message_'.$code, $message);
		}

		setSuccessMsg('Email Template Updated');
		wp_redirect(wcrm_admin_url('settings/email-template-edit').'?code='.$code);
		die();

	}

	function save_email_template_extra(){
		update_option('wcrm-email_template_header',POST_Request('email_template_header'));
		update_option('wcrm-email_template_footer',POST_Request('email_template_footer'));
		update_option('wcrm-email_template_footer_text',POST_Request('email_template_footer_text'));
		update_option('wcrm-email_content_border_color',POST_Request('email_content_border_color'));
		update_option('wcrm-email_content_padding',POST_Request('email_content_padding'));

		setSuccessMsg('Email Template Settings Updated');
		wp_redirect(wcrm_admin_url('settings/email-templates'));
	}


	function migrate_email_templates(){

		$templates = [];

		array_push($templates, array('code' => 'customer_service_received', 'name' => 'Service: New'));
		array_push($templates, array('code' => 'customer_service_admin_commented', 'name' => 'Service: Admin Comment'));
		array_push($templates, array('code' => 'customer_service_inspection_date_suggested', 'name' => 'Service: Inspection Date Suggested'));
		array_push($templates, array('code' => 'customer_service_inspection_date_added', 'name' => 'Service: Inspection Date Added'));
		array_push($templates, array('code' => 'customer_service_inspection_date_updated', 'name' => 'Service: Inspection Date Updated'));
		array_push($templates, array('code' => 'customer_service_inspection_completed', 'name' => 'Service: Inspection Completed'));
		array_push($templates, array('code' => 'customer_service_inspection_date_deleted', 'name' => 'Service: Inspection Date Deleted'));
		array_push($templates, array('code' => 'customer_service_products_requested', 'name' => 'Service: Products Requested'));
		array_push($templates, array('code' => 'customer_service_products_added', 'name' => 'Service: Products Added'));
		array_push($templates, array('code' => 'customer_service_order_created', 'name' => 'Service: Order Created'));
		array_push($templates, array('code' => 'customer_service_completed', 'name' => 'Service: Service Completed'));

		array_push($templates, array('code' => 'admin_service_received', 'name' => 'Service: New'));
		array_push($templates, array('code' => 'admin_service_customer_replied', 'name' => 'Service: Customer Replied'));
		array_push($templates, array('code' => 'admin_service_inspection_date_replied', 'name' => 'Service: Suggested Inspection Date Replied'));
		array_push($templates, array('code' => 'admin_service_product_requested_replied', 'name' => 'Service: Products Requested Replied'));


		foreach($templates as $t){

			$code = $t['code'];

			if(strpos($code,'service') !== false){

				$code2 = str_replace('service','task',$code);

				$subject = get_option('wcrm-email_template_subject_'.$code);
				$message = get_option('wcrm-email_template_message_'.$code);

				$subject = str_replace("SERVICE","TASK",$subject);
				$subject = str_replace("Service","Task",$subject);
				$subject = str_replace("service","task",$subject);

				$message = str_replace("SERVICE","TASK",$message);
				$message = str_replace("Service","Task",$message);
				$message = str_replace("service","task",$message);

				update_option('wcrm-email_template_subject_'.$code2, $subject);
				update_option('wcrm-email_template_message_'.$code2, $message);


			}


		}

	}

}