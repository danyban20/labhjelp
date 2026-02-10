<?php 

class wcrmEmailTemplates{

	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-email_template' && GET_Request('id') > 0){
			$this->delete_email_template(GET_Request('id'));
		}elseif($action == 'get_email_templates_json'){
			$this->get_email_templates_json();
		}elseif($action == 'resend_registration_email' && GET_Request('u') > 0){
			die($this->send_registrattion_email(GET_Request('u')));
		}elseif($action == 'email_template-upload_image'){
			if (!function_exists('wp_handle_upload')) {
			    require_once ABSPATH . 'wp-admin/includes/file.php';
			}
		  if (!empty($_FILES['file'])) {
		    $file = $_FILES['file'];
		    $upload = wp_handle_upload($file, array('test_form' => false));

		    if (isset($upload['url'])) {
		      echo esc_url($upload['url']);
		    } else {
		      wp_send_json_error('Upload failed');
		    }
		  } else {
		    wp_send_json_error('No file uploaded');
		  }
			die();			
		}
	}

	public function post_actions($action = ''){
		if($action == 'email_template-save'){
			$this->save_email_template();
		}elseif($action == 'save_email_template'){
			$this->save_email_template();
		}elseif($action == 'save_email_template_extra'){
			$this->save_email_template_extra();
		}
	}

	function save_email_template(){
		$code = POST_Request('email_template_code');
		$subject = wcrm_smart_quotes(stripslashes(POST_Request('email_template_subject')));
		$message = POST_Request('email_template_message');

		if($code != ''){
			update_option('wcrm-email_template_subject_'.$code, $subject);
			update_option('wcrm-email_template_banner_'.$code, intval(POST_Request('add_banner')));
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
		update_option('wcrm-email_template_banner',POST_Request('email_template_banner'));
		update_option('wcrm-email_content_border_color',POST_Request('email_content_border_color'));
		update_option('wcrm-email_content_important_bg_color',POST_Request('email_content_important_bg_color'));
		update_option('wcrm-email_content_important_text_color',POST_Request('email_content_important_text_color'));
		update_option('wcrm-email_content_important_text_size',POST_Request('email_content_important_text_size'));
		update_option('wcrm-email_content_padding',POST_Request('email_content_padding'));

		setSuccessMsg('Email Template Settings Updated');
		wp_redirect(wcrm_admin_url('settings/email-templates'));
	}

	public function get_email_templates($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND ".$index." = '".$value."' ";
		}
		
		$email_templates = $wpdb->get_results("SELECT * FROM wcrm_email_templates WHERE ".$where,ARRAY_A);

		for($i = 0; $i < count($email_templates); $i++){
			$email_templates[$i]['name'] = stripslashes($email_templates[$i]['name']);
		}

		return $email_templates;
	}

	function get_email_templates_json(){

		$filter = array();
		if(GET_Request('apartment_id') > 0) $filter['apartment_id'] = GET_Request('apartment_id');

		$data = $this->get_email_templates($filter);



		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($data);
	
		die();		
	}

	public function get_email_template($id = 0){
		global $wpdb;

		$email_template = $wpdb->get_row("SELECT * FROM wcrm_email_templates WHERE email_id = ".$id, ARRAY_A);

		return $email_template;
	}
	public function get_email_template_by_code($code = ''){
		global $wpdb;

		$email_template = $wpdb->get_row("SELECT * FROM wcrm_email_templates WHERE code = '".$code."' ", ARRAY_A);

		return $email_template;
	}


	public function count_email_templates($email_templates_id){
		global $wpdb;

		return intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM wcrm_email_templates WHERE email_templates_id = ".$email_templates_id),'num_rows'));
	}

	public function delete_email_template($id = 0){
		global $wpdb;

		$email_template = $this->get_email_template($id);
		if(gArrayItem($email_template,'ID') > 0){
			$wpdb->delete('wcrm_email_templates',['ID' => $id]);

			setSuccessMsg('Email Template Deleted Successfully');
			wp_redirect(wcrm_admin_url('email_templates/?apartment='.gArrayItem($email_template,'apartment_id')));
			die();
		}
	}

	public function replace_email_tokens($text = '', $data = []){

		foreach($data as $i => $v){
			$text = str_replace('%'.strtoupper($i).'%',$v,$text);
		}

		return $text;

	}


	public function send_registrattion_email($user_id, $user_password = ''){

		$template 	= $this->get_email_template_by_code('user_registration');
		$subject 	= trim(gArrayItem($template,'subject'));
		$body 		= gArrayItem($template,'body');


		$user = get_user_by('ID',$user_id);

		//echo $user->user_email;

		if($subject != '' && $body != '' && $user){

			$data = array();
			$data['FIRSTNAME'] 	= get_user_meta($user_id,'first_name',true);
			$data['LASTNAME'] 	= get_user_meta($user_id,'last_name',true);
			$data['EMAIL'] 		= $user->user_email;
			$data['USERNAME'] 	= $user->user_login;
			$data['PASSWORD'] 	= $user_password;

			$subject 	= $this->replace_email_tokens($subject,$data);
			$body 		= $this->replace_email_tokens($body,$data);

			$sender = wcrm_get_config('email_sender_name').' <'.wcrm_get_config('email_sender').'>';


			send_email($sender, '', $user->user_email, $subject, $body);

			return $body;
		}

		return 'error';
	}

	public function send_booking_confirmation_to_user($booking_id = 0){

		$booking_class 		= new wcrmBookings;
		$apartment_class 	= new wcrmApartments;
		$district_class 	= new wcrmDistricts;

		$booking = $booking_class->get_booking($booking_id);
		if(gArrayItem($booking,'ID') > 0){

			$apartment  = $apartment_class->get_apartment($booking['apartment_id']);
			$district   = $district_class->get_district($booking['district_id']);

			$template 	= $this->get_email_template_by_code('user_booking_confirmation');
			$subject 	= trim(gArrayItem($template,'subject'));
			$body 		= gArrayItem($template,'body');

			$user_id 	= gArrayItem($booking,'user_id');		
			$user 		= get_user_by('ID',$user_id);

			if($subject != '' && $body != '' && $user){

				$data = array();
				$data['FIRSTNAME'] 			= get_user_meta($user_id,'first_name',true);
				$data['LASTNAME'] 			= get_user_meta($user_id,'last_name',true);
				$data['EMAIL'] 				= $user->user_email;
				$data['BOOKING_NUM'] 		= wcrm_get_booking_num($booking);
				$data['BOOKING_LINK'] 		= wcrm_get_booking_link($booking);
				$data['CHECK-IN_DATE'] 		= date("M j,Y",$booking['check_in_date']);
				$data['CHECK-OUT_DATE'] 	= date("M j,Y",$booking['check_out_date']);
				$data['BOOKING_TABLE']		= wcrm_get_booking_tables_html($booking);
				$data['APARTMENT_NAME']		= gArrayItem($apartment,'name');
				$data['DISTRICT_NAME'] 		= gArrayItem($district,'name');



				$subject 	= $this->replace_email_tokens($subject,$data);
				$body 		= $this->replace_email_tokens($body,$data);

				$sender = wcrm_get_config('email_sender_name').' <'.wcrm_get_config('email_sender').'>';


				send_email($sender, '', $user->user_email, $subject, $body);

				return $body;
			}
		}

 
		return 'error';
	}


}