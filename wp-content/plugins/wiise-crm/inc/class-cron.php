<?php 

class wcrmCron{

	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'read_emails_cron'){
			$this->read_emails_cron();
		}elseif($action == 'emails_to_task_cron'){
			$this->emails_to_task_cron();
			
		}
	}

	public function post_actions($action = ''){
		/*
		if($action == 'wcrm_read_emails_cron-xxx'){
			$this->wcrm_read_emails_cron();
		}
		*/
	}

	public function read_emails_cron(){
		$last_cron = GET_Request('last_cron');
		if(!isset($last_cron))$last_cron = null;
		wcrm_read_emails_cron(500,$last_cron);
		die();
	}

	public function emails_to_task_cron(){
		wcrm_emails_to_task();
		die();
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
		echo json_encode($data);		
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

}