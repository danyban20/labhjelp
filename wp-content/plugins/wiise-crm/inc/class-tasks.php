<?php 

class wcrmTasks{
    private $daysOfWeek = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat','Sun'];
    private $daysOfWeek2 = [ 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday','Sunday'];

	public function __construct(){
		global $wpdb;


		//$table = $wpdb->prefix . 'wcrm_tasks';
		//$sql = $wpdb->prepare("UPDATE $table  SET `end` = `start` WHERE `end` = %s AND `is_recurring` = %d", '0000-00-00 00:00:00',0);
		//$wpdb->query($sql);
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');


		if($action == 'archive_task' && GET_Request('id') > 0){
			$this->archive_task(GET_Request('id'));
		}elseif($action == 'force_delete_task' && GET_Request('id') > 0){
			$this->force_delete_task(GET_Request('id'));
		}elseif($action == 'get_task_foods_json'){
			$this->get_task_foods_json();
		}elseif($action == 'upload_task_image'){
			$this->upload_image();
		}elseif($action == 'get_task_images_html' && GET_Request('id') > 0){
			$task = $this->get_task(GET_Request('id'))	;
			$this->get_task_images_html($task);
			die();
		}elseif($action == 'delete_task_type' && GET_Request('id') > 0){
			$this->delete_task_type(GET_Request('id'));
		}elseif($action == 'trash_inbox' && GET_Request('id') > 0){
			$this->trash_inbox(GET_Request('id'));
		}elseif($action == 'delete_inbox' && GET_Request('id') > 0){
			$this->delete_inbox(GET_Request('id'));
		}elseif($action == 'archive_task_activity' && GET_Request('id') > 0){
			$this->archive_task_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('task') > 0){
			$this->agree_inspection_date(GET_Request('task'));
		}elseif($action == 'reply_task_products_request' && GET_Request('task') > 0){
			$this->reply_task_products_request(GET_Request('task'));
		}elseif($action == 'set_task_priority'){
			$this->set_task_priority();
		}elseif($action == 'migrate_tasks'){
			$this->migrate_tasks();
		}elseif($action == 'get_add_task_tasks_json'){
			$this->get_add_task_tasks_json();
		}elseif($action == 'restore_task'){
			$this->restore_task(GET_Request('id'));
			die();
		}elseif($action == 'add_task_autocomplete'){
			$this->add_task_autocomplete();
		}elseif($action == 'get_task_info_json'){
			$this->get_task_info_json();
		}elseif($action == 'get_tasks_data_json'){
			$this->get_tasks_data_json();
		}elseif($action == 'get_task_detail_box'){
			$this->get_task_detail_box();
		}elseif($action == 'get_other_recurring_tasks'){
			$this->get_other_recurring_tasks();
		}elseif($action == 'get_inbox_info_json'){
			$this->get_inbox_info_json();
		}elseif($action == 'get_created_task_send_email'){
			$this->get_created_task_send_email();
		}elseif($action == 'get_task_admin_initials'){
			$this->get_task_admin_initials();
		}elseif($action == 'update_task_service_types'){
			wcrm_update_task_service_types();
		}elseif($action == 'add_to_device_calendar'){
			$this->add_to_device_calendar();			
		}elseif($action == 'tasks_to_calendar_feed'){
			$this->tasks_to_calendar_feed();
		}elseif($action == 'unmerge_inbox'){
			$this->unmerge_inbox();
		}elseif($action == 'get_added_task_list_item'){
			$this->get_added_task_list_item();
		}elseif($action == 'get_added_task_list_item_modals'){
			$this->get_added_task_list_item_modals();
		}elseif($action == 'view_inbox_content'){
			$this->view_inbox_content();
		}elseif($action == 'remove_task_customer'){
			$this->remove_task_customer();
		}elseif($action == 'remove_task_company'){
			$this->remove_task_company();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_task'){
			$this->save_task();
		}elseif($action == 'save_task_from_calendar'){
			$this->save_task_from_calendar();

		}elseif($action == 'create_task_from_inbox'){
			$this->create_task_from_inbox();
		}elseif($action == 'save_task_step'){
			$this->save_task_step();
		}elseif($action == 'save_task_question'){
			$this->save_task_question();
		}elseif($action == 'save_tasks_types'){
			$this->save_tasks_types();
		}elseif($action == 'save_services_types'){
			$this->save_services_types();
		}elseif($action == 'save_task_comment'){
			$this->save_task_comment();
		}elseif($action == 'suggest_task_inspection'){
			$this->suggest_task_inspection();
		}elseif($action == 'get_task_small_detail_box'){
			$this->get_task_small_detail_box();
		}elseif($action == 'add_task_inspection'){
			$task_id 	= POST_Request('task_id');
			$activity_id 	= $this->add_task_inspection();
			if($activity_id > 0){
				setSuccessMsg('Added inspection date.');	
			}else{
				setErrorMsg('An error occurred');
			}
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
			die();
		}elseif($action == 'delete_task_inspection'){
			$this->delete_task_inspection();
		}elseif($action == 'mark_tasks_need_action'){
			$this->mark_tasks_need_action();	
		}elseif($action == 'set_critical_priority'){
			$this->set_critical_priority();
		}elseif($action == 'set_medium_priority'){
			$this->set_medium_priority();
		}elseif($action == 'set_normal_priority'){
			$this->set_normal_priority();
		}elseif($action == 'delete_selected_inbox'){
			$this->delete_selected_inbox();
		}elseif($action == 'edit_task_inspection'){
			$this->edit_task_inspection();
		}elseif($action == 'delete_selected_task'){
			$this->delete_selected_task();
		}elseif($action == 'force_delete_selected_task'){
			$this->force_delete_selected_task();
		}elseif($action == 'mark_tasks_unread'){
			$this->mark_tasks_unread();
		}elseif($action == 'mark_tasks_read'){
			$this->mark_tasks_read();
		}elseif($action == 'change_tasks_assignee'){
			$this->change_tasks_assignee();
		}elseif($action == 'task_inspection_date_approval'){
			$this->task_inspection_date_approval();
		}elseif($action == 'manually_approve_task_inspection'){
			$this->manually_approve_task_inspection();
		}elseif($action == 'complete_task_inspection'){
			$this->complete_task_inspection();
		}elseif($action == 'upload_task_report'){
			$this->upload_task_report();
		}elseif($action == 'task_request_products'){
			$this->task_request_products();
		}elseif($action == 'task_products_request_approval'){
			$this->task_products_request_approval();
		}elseif($action == 'create_order_from_task'){
			$this->create_order_from_task();
		}elseif($action == 'complete_task'){
			$this->complete_task();
		}elseif($action == 'restore_tasks'){
			$this->restore_tasks();
		}elseif($action == 'complete_tasks'){
			$this->complete_tasks();
		}elseif($action == 'update_task_description'){
			$this->update_task_description();
		}elseif($action == 'update_task_details'){
			$this->update_task_details();
		}elseif($action == 'update_task_activity'){
			$this->update_task_activity();
		}elseif($action == 'update_task_customer'){
			$this->update_task_customer();
		}elseif($action == 'update_task_status'){
			$this->update_task_details();
		}elseif($action == 'mark_task_pending'){
			$this->update_task_details();
		}elseif($action == 'update_task_assignee'){
			$this->update_task_details();
		}elseif($action == 'mark_read'){
			$this->mark_read(POST_Request('id'));
			die();
		}elseif($action == 'mark_unread' || $action == 'mark_task_unread'){
			$this->mark_unread(POST_Request('id'));
			die();
		}elseif($action == 'mark_unimportant'){
			$this->mark_unimportant(POST_Request('id'));
			die();
		}elseif($action == 'move_calendar_task'){
			$this->move_calendar_task();
		}elseif($action == 'send_new_task_email_to_customer'){
			$this->send_new_task_email_to_customer();
		}elseif($action == 'update_task_schedule'){
			$this->update_task_schedule();
		}elseif($action == 'merge_inbox'){
			$this->merge_inbox();
		}elseif($action == 'save_task_email_reply'){
			$this->save_task_email_reply();
		}elseif($action == 'add_task_customer'){
			$this->add_task_customer();
		}
	}

	public function view_inbox_content(){
		$inbox_id = GET_Request('inbox');
		$inbox = get_post($inbox_id);

		if($inbox){
			?>
			<!DOCTYPE html>
			<html>
			<head>
			<meta charset="utf-8">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<title><?php echo $inbox->post_title ?></title>
			<style>
				body{
					font-size: 14px;
					padding: 0;
					margin: 0;
					font-family: "Poppins", sans-serif;
					font-weight: 400;
					font-size: 14px;
					line-height: 1.625;
				}
			</style>
			</head>
			<body>
				<?php echo $inbox->post_content; ?>
			</body>
			</html>
			<?php 
		}

		die();

	}

	public function get_added_task_list_item(){
		$wcrm_admins 	= get_wcrm_admins();
		$task_id 		= GET_Request('task_id');
		$task 			= $this->get_task($task_id);
		$status 		= wcrm_get_task_status($task);
		$num_actions 	= $this->count_actions($task_id);
		include(WCRM_PLUGIN_PATH.'admin/views/tasks/task-list-item.php');
		die();
	}
	public function get_added_task_list_item_modals(){
		$task_id 		= GET_Request('task_id');
		$wcrm_admins 	= get_wcrm_admins();
		$task_id 		= GET_Request('task_id');
		$task 			= $this->get_task($task_id);
        $active_date = wcrm_get_task_active_date($task);
        $task_number = wcrm_get_task_number($task,$active_date);

		include(WCRM_PLUGIN_PATH.'admin/views/tasks/details-init.php');
		include(WCRM_PLUGIN_PATH.'admin/views/tasks/details-modals.php');
		die();

	}

	public function get_task_admin_initials(){
		$task_id 		= GET_Request('task');
		$task 			= $this->get_task($task_id);

        $initials_html = '';
        if($task){
            $active_date = wcrm_get_task_active_date($task);
            $task_number = wcrm_get_task_number($task,$active_date);
            $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
            if(count($admin_ids) > 0){
                foreach($admin_ids as $admin_id){
                    $initials = wcrm_get_admin_initials($admin_id);
                    $initials_html .= '<span class="admin-initials admin-initials-'.$admin_id.'">'.$initials.'</span>';
                }
            }else{
                $admin_id = gArrayItem($task,'admin_id');
                $initials = wcrm_get_admin_initials($admin_id);
                $initials_html = '<span class="admin-initials admin-initials-'.$admin_id.'">'.$initials.'</span>';
            }
        }

        echo $initials_html;
        die();

	}
	public function get_or_create_user($email = '',$return_return = false, $customer_name = ''){
		global $wpdb;

		$firstname 		= trim(POST_Request('firstname'));
		$lastname 		= trim(POST_Request('lastname'));

		if($customer_name == ''){
			$customer_name 	= POST_Request('customer_name');
		}
		$name 			= splitFullName($customer_name);
		$firstname 		= gArrayItem($name,'first_name');
		$lastname 		= gArrayItem($name,'last_name');		

		if($firstname == '') 	$firstname 	= trim(POST_Request('customer_firstname'));
		if($lastname == '') 	$lastname 	= trim(POST_Request('customer_lastname'));

		$user_id = 0;
		$contact = $wpdb->get_row("SELECT * FROM ".$wpdb->users." WHERE LCASE(user_email) LIKE '".strtolower($email)."' ",ARRAY_A);

		$added = 0;
		if(gArrayItem($contact,'ID') > 0){
			$user_id 	= gArrayItem($contact,'ID');
			$return 	= $user_id;
		}else{
			$random_password = wp_generate_password(12, false );

			$nicename = strtolower(str_replace(" ","-",$firstname.'-'.$lastname));
			if(trim($nicename) == '') $nicename = strtolower($email);
			$userdata 					= [];
			$userdata['user_email'] 	= $email;
			$userdata['display_name'] 	= $firstname.' '.$lastname;
			$userdata['user_nicename'] 	= $email;
			$userdata['first_name'] 	= $firstname;
			$userdata['last_name'] 		= $lastname;
			$userdata['user_login'] 	= $email;
			$userdata['user_pass']		= $random_password;
			$userdata['role'] 			= 'subscriber';


			$return = wp_insert_user($userdata);			
			if(!is_wp_error($return)){
				$user_id = $return;
				$added = 1;
				update_user_meta($user_id, 'wcrm_user_level','contact');
			}else{
				update_user_meta($user_id, 'wcrm_user_level','contact');
			}

		}
		if($return_return == true) return ['added' => $added, 'user_id' =>$return];
		else return $user_id;
	}

	public function get_or_create_company($company_name = '',$customer_name = '',$customer_email = ''){
		global $wpdb;

		$firstname 		= trim(POST_Request('firstname'));
		$lastname 		= trim(POST_Request('lastname'));

		if($customer_name == ''){
			$customer_name 	= POST_Request('customer_name');
		}
		$name 			= splitFullName($customer_name);
		$firstname 		= gArrayItem($name,'first_name');
		$lastname 		= gArrayItem($name,'last_name');	

		if($customer_email == ''){
			$customer_email = POST_Request('customer_email');
		}

		if($firstname == '') 	$firstname 	= trim(POST_Request('customer_firstname'));
		if($lastname == '') 	$lastname 	= trim(POST_Request('customer_lastname'));

		$company_id = 0;
		$added = 0;
		$company = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE LCASE(post_title) LIKE '".strtolower($company_name)."' AND post_type = 'wcrm_companies' ",ARRAY_A);
		if(gArrayItem($company,'ID') > 0){
			$company_id = $company['ID'];
		}else{


			$company_data = [];
			$company_data['contact_email'] = $customer_email;
			$company_data['contact_firstname'] = $firstname;
			$company_data['contact_lastname'] = $lastname;

		 	$data = array(
		        'post_title'    => $company_name,
		        'post_content'  => wcrm_jsonEncode($company_data),
		        'post_status'   => 'publish', // or 'draft' for unpublished
		        'post_type' 	=> 'wcrm_companies',
		    );

		    $return = wp_insert_post($data,true);

			if(!is_wp_error($return)){
				$company_id = $return;
				$added = 1;
			}

		}
		 return ['added' => $added, 'company_id' =>$company_id];
	}

	public function save_task_from_calendar(){
		
	}
	public function add_task_customer(){
		global $wpdb;

		$task_id 			= POST_Request("task_id");
		$active_date 		= POST_Request("active_date");

		$customer_emails 				= POST_Request('customer_email');
		$customer_names 				= POST_Request('customer_name');

		$company_names 		= POST_Request('company_name');

		if(!is_array($company_names) && POST_Request('company_name') != ''){
			$company_names  = [];
			$company_names[] = POST_Request('company_name');
		}

		if(!is_array($customer_emails) && POST_Request('customer_email') != ''){
			$customer_emails  = [];
			$customer_emails[] = POST_Request('customer_email');
		}
		if(!is_array($customer_names) && POST_Request('customer_name') != ''){
			$customer_names  = [];
			$customer_names[] = POST_Request('customer_name');
		}

		$user_ids 			= POST_Request('user_id');
		$user_ids2 			= [];

		$company_ids 		= POST_Request('company_id');


		$success_msg = '';
		$error_msg = '';



		for($i = 0; $i < count($customer_emails);$i++){

			$email   = trim(gArrayItem($customer_emails, $i));
			$name    = trim(gArrayItem($customer_names, $i));

			$user_id = intval(gArrayItem($user_ids,$i));

			if($user_id == 0){
				$result = $this->get_or_create_user($email,true,$name); // CREATE NEW USER
				$user_id = gArrayItem($result,'user_id');
				if(gArrayItem($result,'added') == 1) $success_msg .= '<div><i class="fa fa-check"></i> New Customer Account added</div>';
				if(is_wp_error($user_id)){

					$error_msg .= '<div>An error occurred when creating user.</div>';
					foreach ($user_id->get_error_codes() as $code) {
						$error_msg .= '<div>'.$user_id->get_error_message($code).'</div>';
					}				
				}else{
					$user_ids[$i] = $user_id;
				}
			}else{
				// UPDATE NAME 
				$customer_firstname = '';
				$customer_lastname 	= '';
				if($name != ''){
					$n = splitFullName($name);
					$customer_firstname = gArrayItem($n,'first_name');
					$customer_lastname = gArrayItem($n,'last_name');
					
				}
				if($customer_firstname != '') 	update_user_meta($user_id,'first_name',$customer_firstname);
				if($customer_lastname != '') 	update_user_meta($user_id,'last_name',$customer_lastname);
			}
		}


		for($i = 0; $i < count($company_ids); $i++){

			$company_id   	= intval(gArrayItem($company_ids, $i));
			$company_name 	= trim(gArrayItem($company_names, $i));
			$email    		= trim(gArrayItem($customer_emails, $i));
			$name    		= trim(gArrayItem($customer_names, $i));

			if($company_id <= 0 && $company_name == '') continue;

			if($company_id > 0){
				$company_class = new wcrmCompanies;
				$company = $company_class->get_company($company_id);

				if(gArrayItem($company,'ID') > 0 && gArrayItem($company,'post_title') != $company_name){
					$wpdb->update(
						$wpdb->posts,
						['post_title' => $company_name],
						['ID' => $company_id]
					);
				}
			}else{
				$result = $this->get_or_create_company($company_name,$name,$email);
				$company_id = gArrayItem($result,'company_id');

				if($company_id > 0){
					$company_ids[$i]  = $company_id;					
				}
				if(gArrayItem($result,'added') == 1){
					$success_msg .= '<div><i class="fa fa-check"></i> New Company added</div>';
				}else{
				}
			}

		}

		$task = $this->get_task($task_id);

		$task_user_ids 		= json_decode($task['user_ids'],true);
		$task_company_ids 	= json_decode($task['company_ids'],true); 

		//echo print_r_pre($task_user_ids);
		//echo print_r_pre($task_company_ids);

		//echo print_r_pre($user_ids);
		//echo print_r_pre($company_ids);

		$new_user_ids = array_values(array_unique(array_merge($task_user_ids, $user_ids)));
		$new_company_ids = array_values(array_unique(array_merge($task_company_ids, $company_ids)));

		//echo print_r_pre($new_user_ids); 
		//echo print_r_pre($new_company_ids); 
		//die();

		$wpdb->update('wcrm_tasks',['user_ids' => json_encode($new_user_ids), 'company_ids' => $new_company_ids],['ID' => $task_id]); 


		$activity_data = [];
		$activity_data['action'] = 'added_users_companies';	
		$activity_data['task_id'] = $task_id;
		$activity_data['admin_id'] = get_current_user_id();
		$activity_data['message'] = nl2br(POST_Request('comment'));


		$details  = ['user_ids' => $user_ids, 'company_ids' => $company_ids];


		$activity_data['details'] = wcrm_jsonEncode($details);


		$return = $this->save_task_activity($activity_data);

		
		setSuccessMsg('Users/companies added to case');
		wp_redirect(wcrm_get_task_detail_url($task));

		die();


	}
	public function save_task($return_json = false){

		global $wpdb;
		header("Content-Type: application/json");


		$customer_emails 				= POST_Request('customer_email');
		$customer_names 				= POST_Request('customer_name');

		if(!is_array($customer_emails) && POST_Request('customer_email') != ''){
			$customer_emails  = [];
			$customer_emails[] = POST_Request('customer_email');
		}
		if(!is_array($customer_names) && POST_Request('customer_name') != ''){
			$customer_names  = [];
			$customer_names[] = POST_Request('customer_name');
		}

		if(!is_array($customer_emails))$customer_emails = [];

		$cc_emails 			= POST_Request('cc_emails');
		$cc_emails     		= array_map('trim', explode(',', $cc_emails));

		$reply_to_emails 	= POST_Request('reply_to');
		$reply_to_emails    = array_map('trim', explode(',', $reply_to_emails));

		//$cc_emails = array_merge($cc_emails, $cc_emails3,$cc_emails2);
		foreach($customer_emails as $email){
			if(is_array($reply_to_emails) && count($reply_to_emails) > 0){
				$reply_to_emails   = wcrm_removeEmails($reply_to_emails,$email);
				if(is_array($cc_emails) && count($cc_emails) > 0){
					$cc_emails   = wcrm_removeEmails($cc_emails,$reply_to_emails);
				}
			}
		}

		$user_ids 			= POST_Request('user_id');
		$user_ids2 			= [];

		$company_ids 		= POST_Request('company_id');

		if(!is_array($user_ids)) $user_ids = [];
		if(!is_array($company_ids)) $company_ids = [];

		$company_names 		= POST_Request('company_name');

		if(!is_array($company_names) && POST_Request('company_name') != ''){
			$company_names  = [];
			$company_names[] = POST_Request('company_name');
		}

		$recurring_data 	= [];
		$subject 			= trim(POST_Request('subject'));
		$is_private 		= intval(POST_Request('is_private'));
		$admin_ids 			= POST_Request('admin_ids');
		$admin_id 			= POST_Request('admin_id');

		if(is_array($admin_ids) && count($admin_ids) > 0){
			$admin_id = gArrayItem($admin_ids,9);
		}

		$task_type 			= POST_Request('task_type');

		if($task_type == 'single' && POST_Request('is_recurring')) $task_type = 'recurring';
		$allday 			= intval(POST_Request('allday_'.$task_type));

		if(POST_Request('is_recurring')){
			$start_time = (POST_Request('recur_start_time_hr') != '') ? trim(POST_Request('recur_start_time_hr')).':' : '00:';
			$start_time .= (POST_Request('recur_start_time_min') != '') ? trim(POST_Request('recur_start_time_min')).':' : '00:';
			$end_time 	= (POST_Request('recur_end_time_hr') != '') ? trim(POST_Request('recur_end_time_hr')).':' : '00:';
			$end_time 	.= (POST_Request('recur_end_time_min') != '') ? trim(POST_Request('recur_end_time_min')).':' : '00:';
		}elseif($task_type != 'service_agreement'){
			$start_time = (POST_Request('start_time_hr') != '') ? trim(POST_Request('start_time_hr')).':' : '00:';
			$start_time .= (POST_Request('start_time_min') != '') ? trim(POST_Request('start_time_min')).':' : '00:';
			$end_time 	= (POST_Request('end_time_hr') != '') ? trim(POST_Request('end_time_hr')).':' : '00:';
			$end_time 	.= (POST_Request('end_time_min') != '') ? trim(POST_Request('end_time_min')).':' : '00:';			
		}

		$created_from = (POST_Request('created_from') != '') ? POST_Request('created_from') : 'admin-'.get_current_user_id();

		$success_msg = '';
		$error_msg = '';



		for($i = 0; $i < count($customer_emails);$i++){

			$email   = trim(gArrayItem($customer_emails, $i));
			$name    = trim(gArrayItem($customer_names, $i));

			$user_id = intval(gArrayItem($user_ids,$i));

			if($user_id == 0){
				$result = $this->get_or_create_user($email,true,$name); // CREATE NEW USER
				$user_id = gArrayItem($result,'user_id');
				if(gArrayItem($result,'added') == 1) $success_msg .= '<div><i class="fa fa-check"></i> New Customer Account added</div>';
				if(is_wp_error($user_id)){

					$error_msg .= '<div>An error occurred when creating user.</div>';
					foreach ($user_id->get_error_codes() as $code) {
						$error_msg .= '<div>'.$user_id->get_error_message($code).'</div>';
					}				
				}else{
					$user_ids[$i] = $user_id;
				}
			}else{
				// UPDATE NAME 
				$customer_firstname = '';
				$customer_lastname 	= '';
				if($name != ''){
					$n = splitFullName($name);
					$customer_firstname = gArrayItem($n,'first_name');
					$customer_lastname = gArrayItem($n,'last_name');
					
				}
				if($customer_firstname != '') 	update_user_meta($user_id,'first_name',$customer_firstname);
				if($customer_lastname != '') 	update_user_meta($user_id,'last_name',$customer_lastname);
			}
		}


		for($i = 0; $i < count($company_ids); $i++){

			$company_id   	= intval(gArrayItem($company_ids, $i));
			$company_name 	= trim(gArrayItem($company_names, $i));
			$email    		= trim(gArrayItem($customer_emails, $i));
			$name    		= trim(gArrayItem($customer_names, $i));

			if($company_id <= 0 && $company_name == '') continue;

			if($company_id > 0){
				$company_class = new wcrmCompanies;
				$company = $company_class->get_company($company_id);

				if(gArrayItem($company,'ID') > 0 && gArrayItem($company,'post_title') != $company_name){
					$wpdb->update(
						$wpdb->posts,
						['post_title' => $company_name],
						['ID' => $company_id]
					);
				}
			}else{
				$result = $this->get_or_create_company($company_name,$name,$email);
				$company_id = gArrayItem($result,'company_id');

				if($company_id > 0){
					$company_ids[$i]  = $company_id;					
				}
				if(gArrayItem($result,'added') == 1){
					$success_msg .= '<div><i class="fa fa-check"></i> New Company added</div>';
				}
			}

		}



		if($subject == '' && $task_type != 'add_inspection'){
			$error_msg .= '<div>Please enter a subject</div>';
		}

		/*
		if($service_type == ''){
			$error_msg .= '<div>Please select a service type</div>';
		}
		*/


		if($error_msg != ''){
			die(json_encode(['errors' => $error_msg]));
		}




		$inbox_id = 0;
		if(strpos($created_from,'inbox-') !== false){
			$inbox_id = str_replace('inbox-','',$created_from);
		}


		$checklist = POST_Request('checklist');
		if(!is_array($checklist)) $checklist = [];



		$start = null;
		$end = null;
		$details_html  = '';
		$add_schedule = false;

		if($task_type == 'single'|| $task_type == 'holidays'){
			$start 			= POST_Request('start_date');
			$end 			= POST_Request('end_date');


			if($end == '') $end = $start;

			if($start!= $end) $allday = 1;

			if($start != ''){
				if($allday == 1){
					$start .= ' 08:00:00';
				}else{
					$start .= ' '.$start_time.'00';
					//$start .= ' 16:00:00';
					//$end   .= ' '.$end_time;
				}
			}
			if($end != ''){
			}else{
				$end = POST_Request('start_date');
			}
			$end .= ($allday == 1) ? ' 16:00:00' : ' '.$end_time.'00';



			$add_schedule = true;
		}elseif($task_type == 'service_agreement'){
			$start_date 	= POST_Request('start_date');
			$end_date 		= POST_Request('end_date');
			$start_time_hr 	= POST_Request('start_time_hr');
			$start_time_min = POST_Request('start_time_min');
			$end_time_hr 	= POST_Request('start_time_hr');
			$end_time_min 	= POST_Request('end_time_min');

			$start_time = (gArrayItem($start_time_hr,0) != '') ? trim(gArrayItem($start_time_hr,0)).':' : '00:';
			$start_time .= (gArrayItem($start_time_min,0) != '') ? trim(gArrayItem($start_time_min,0)).':' : '00:';
			$end_time 	= (gArrayItem($end_time_hr,0) != '') ? trim(gArrayItem($end_time_hr,0)).':' : '00:';
			$end_time 	.= (gArrayItem($end_time_min,0) != '') ? trim(gArrayItem($end_time_min,0)).':' : '00:';			

			$start 			= gArrayItem($start_date,0);
			$end 			= gArrayItem($end_date,0);

			if($end == '') $end = $start;

			if($start!= $end) $allday = 1;

			if($start != ''){
				if($allday == 1){
					$start .= ' 08:00:00';
				}else{
					$start .= ' '.$start_time.'00';
					//$start .= ' 16:00:00';
					//$end   .= ' '.$end_time;
				}
			}
			if($end != ''){
			}else{
				$end = gArrayItem($start_date,0);
			}
			$end .= ($allday == 1) ? ' 16:00:00' : ' '.$end_time.'00';


			$add_schedule = true;

		}else{
			$recur_every 	= POST_Request('recur_every');

			$recurring_data['recur_every'] 	= $recur_every;
			$recurring_data['dayofweek'] 	= POST_Request('recur_every_dayofweek');
			$recurring_data['dayofmonth1'] 	= POST_Request('recur_every_month1');
			$recurring_data['dayofmonth2'] 	= POST_Request('recur_every_month2');
			$recurring_data['dayofyear'] 	= POST_Request('recur_every_dayofyear');
			$recurring_data['start_time'] 	= $start_time.'00';
			$recurring_data['end_time'] 	= $end_time.'00';

			$add_schedule = true;

		}

		$start2 = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i:s', $start);
		$end2 = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i:s', $end);

		if($start2) $start3 = $start2->format('Y-m-d H:i:s');
		else $start3 = null;
		if($end2) $end3 = $end2->format('Y-m-d H:i:s');
		else $end3 = null;

		if(!is_array($user_ids)) $user_ids = [];
		if(!is_array($company_ids)) $company_ids = [];

		$data = array(
		    'subject'    		=> $subject,
		    'service_type_id'    	=> POST_Request('service_type_id'),
		    'description'  		=> POST_Request('comment'),
		    'created_from'   	=> $created_from,
		    'admin_id'			=> $admin_id,
		    'admin_ids'			=> json_encode($admin_ids),
		    'user_ids'			=> json_encode($user_ids),
		    'user_id' 			=> $user_id,
		    'reply_to_emails' 	=> json_encode($reply_to_emails),
		    'cc_emails' 		=> json_encode($cc_emails),
		    'company_id'		=> $company_id,
		    'company_ids'		=> json_encode($company_ids),
		    'task_type'			=> $task_type,
		    'allday'			=> $allday,
		    'start'				=> $start3,
		    'end'				=> $end3,
		    'checklist'			=> json_encode($checklist),
		    'is_private'		=> $is_private,
		    'recurring_data'	=> json_encode($recurring_data),
		    'status'			=> 'new',
		    'dateupdated'		=> date("Y-m-d H:i:s")
		);


		//$start = DateTime::createFromFormat('m-d-Y H:i:s', $data['start']);
		//$end   = DateTime::createFromFormat('m-d-Y H:i:s', $data['end']);

		//$data['start'] = $start ? $start->format('Y-m-d H:i:s') : null;
		//$data['end']   = $end ? $end->format('Y-m-d H:i:s') : null;


		for($i = 0; $i < count($user_ids);$i++){
			$company_id  = gArrayItem($company_ids,$i);
			if($company_id > 0){
				update_user_meta($user_ids[$i],'company_id',$company_id);
			}
		}

		if(POST_Request('task_id') > 0){
			$task_id = POST_Request('task_id');

			$wpdb->update('wcrm_tasks',$data,['ID' => $task_id]);

			$action = 'edit';
		}else{

			
			$data['dateadded'] 		= date("Y-m-d H:i:s");
			$data['datereceived'] 	= date("Y-m-d H:i:s");


			$data['status']		= 'pending';
			$result = $wpdb->insert('wcrm_tasks',$data);

			if($result === false) {
				die($wpdb->last_error);
			}

			$task_id = $wpdb->insert_id;
			$action = 'add';


			if($inbox_id > 0){
				$inbox = get_post($inbox_id);
				if($inbox){
					$data['datereceived'] 	= $inbox->post_date;
					update_post_meta($inbox_id,'task_id',$task_id);
				}
			}

			if($add_schedule  == true){
				$task = $this->get_task($task_id);
				$task_display_date = wcrm_get_task_display_date($task);
				$details_html .= '<p><b>Schedule</b>:<br>'.$task_display_date.'</p>';

			}

			if(is_array($admin_ids) && count($admin_ids) >0){
				$assigned_names = '';
				foreach($admin_ids as $admin_id){
					$admin_firstname = get_user_meta($admin_id,'first_name',true);
					$admin_lastname = get_user_meta($admin_id,'last_name',true);
					if($assigned_names != '') $assigned_names .= ', ';
					$assigned_names .= '<a href="'.wcrm_admin_url('admins/edit').'?id='.$admin_id.'">'.$admin_firstname.' '.$admin_lastname.'</a>';
				}
					$details_html .= '<p><b>Assigned to:</b>:<br> '.$assigned_names.'/p>';

			}elseif($admin_id > 0){
				$admin_id = POST_Request('admin_id');
				$admin_firstname = get_user_meta($admin_id,'first_name',true);
				$admin_lastname = get_user_meta($admin_id,'last_name',true);
				$details_html .= '<p><b>Assigned to:</b>:<br> <a href="'.wcrm_admin_url('admins/edit').'?id='.$admin_id.'">'.$admin_firstname.' '.$admin_lastname.'</a></p>';
			}


			$user_id = gArrayItem($task,'user_id') ;
            if($user_id > 0){
            	$users_class = new wcrmUsers;

		        $user                   = $users_class->get_user(gArrayItem($task,'user_id'));
		        $customer_email         = gArrayItem($user,'user_email');
		        $customer_firstname     = gArrayItem($user,'firstname');
		        $customer_lastname      = gArrayItem($user,'lastname');

		        if($customer_firstname == '' && $customer_lastname == '')  $customer_name = $customer_email;
		        else $customer_name = $customer_firstname.' '.$customer_lastname;

		        if($customer_name != ''){
                    $customer_name_txt   = '<a href="'.wcrm_admin_url('users/edit').'?id='.$user_id.'" target="_blank" >'.$customer_name.'</a>';
					
					$details_html .= '<p><b>Customer:</b>:<br> '.$customer_name_txt.'</p>';

                }
             }

			$company_id = gArrayItem($task,'company_id') ;
            if($company_id > 0){
            	$companies_class = new wcrmCompanies;
                $company = $companies_class->get_company($company_id);
                if($company){

                    $company_name       = gArrayItem($company,'post_title');
                    $company_name_txt   = '<a href="'.wcrm_admin_url('companies/edit').'?id='.$company_id.'" target="_blank" >'.$company_name.'</a>';
					
					$details_html .= '<p><b>Company:</b>:<br> '.$company_name_txt.'</p>';

                }
             }



			//echo $task_id;
			//die();

			if($task_id > 0){



				if($task_type == 'service_agreement'){

					$start_date 	= POST_Request('start_date');
					$end_date 		= POST_Request('end_date');
					$start_time_hr 	= POST_Request('start_time_hr');
					$start_time_min = POST_Request('start_time_min');
					$end_time_hr 	= POST_Request('start_time_hr');
					$end_time_min 	= POST_Request('end_time_min');

					if(is_array($start_date) && count($start_date) > 1){
						for($i = 1; $i < count($start_date); $i++){

							$start_time = (gArrayItem($start_time_hr,$i) != '') ? trim(gArrayItem($start_time_hr,$i)).':' : '00:';
							$start_time .= (gArrayItem($start_time_min,$i) != '') ? trim(gArrayItem($start_time_min,$i)).':' : '00:';
							$end_time 	= (gArrayItem($end_time_hr,$i) != '') ? trim(gArrayItem($end_time_hr,$i)).':' : '00:';
							$end_time 	.= (gArrayItem($end_time_min,$i) != '') ? trim(gArrayItem($end_time_min,$i)).':' : '00:';			

							$start 			= gArrayItem($start_date,$i);
							$end 			= gArrayItem($end_date,$i);

							if($end == '') $end = $start;

							if($start!= $end) $allday = 1;

							if($start != ''){
								if($allday == 1){
									$start .= ' 08:00:00';
								}else{
									$start .= ' '.$start_time.'00';
									//$start .= ' 16:00:00';
									//$end   .= ' '.$end_time;
								}
							}
							if($end != ''){
							}else{
								$end = gArrayItem($start_date,$i);
							}
							$end .= ($allday == 1) ? ' 16:00:00' : ' '.$end_time.'00';

						}

						$start2 = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i:s', $start);
						$end2 = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i:s', $end);

						if($start2) $start3 = $start2->format('Y-m-d H:i:s');
						else $start3 = null;
						if($end2) $end3 = $end2->format('Y-m-d H:i:s');
						else $end3 = null;


						$service_agreement_date = [];
						$service_agreement_date['task_id'] = $task_id;
						$service_agreement_date['start'] = $start3;
						$service_agreement_date['end'] = $end3;
						//echo print_r_pre($service_agreement_date);
						$wpdb->insert('wcrm_service_agreement_dates',$service_agreement_date);
					}

					
				}

				//wcrm_update_task_number($task_id);

				wcrm_update_task_to_be_completed_date($task_id, POST_Request('service_type'));

				$activity_data = [];
				$activity_data['action'] = 'added';	
				$activity_data['task_id'] = $task_id;
				$activity_data['admin_id'] = get_current_user_id();
				$activity_data['message'] = nl2br(POST_Request('comment'));




				$activity_data['details'] = $details_html;


				$return = $this->save_task_activity($activity_data);

				if($inbox_id > 0){
                    $filter4['per_page'] = 100;
                    $filter4['post_parent']  = $inbox_id;
                    $data2         = $this->get_inbox($filter4);
                    $total_children = intval(gArrayItem($data2,'total_rows'));
                    $children = gArrayItem($data2,'rows');
                    if(count($children)> 0){
                    	foreach($children as $child){
                    		$message = gArrayItem($child,'message');
                    		$uid = get_post_meta($child['ID'],'source_email_id',true);

                            $activity_data = [];    
                            $activity_data['task_id']       = $task_id;
                            $activity_data['action']        = 'customer_comment';   
                            $activity_data['details']       = $message;
                            $activity_data['message_id']    = $uid;
                            $this->save_task_activity($activity_data);

                    	}
                    }

				}

				if($action == 'edit'){
					setSuccessMsg('Task Updated');
					wp_redirect(POST_Request('return_url'));
				}else{

					if(is_int($inbox_id)){
						wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-created']);					
						update_post_meta($inbox_id,'task_id',$task_id);
					}

					$task 		 = $this->get_task($task_id);
                    $active_date = wcrm_get_task_active_date($task);
                    $task_number = wcrm_get_task_number($task,$active_date);

                    if(gArrayItem($task,'task_type') == 'holidays'){
						$success_msg = '<div><i class="fa fa-check"></i> Availability added</div>'.$success_msg;
                    }else{
						$success_msg = '<div><i class="fa fa-check"></i> New Case created</div>'.$success_msg;
                    }
                    //setSuccessMsg($success_msg);
					if($return_json ) return  json_encode(['success' => 1,'task_id' => $task_id, 'task_number' => $task_number, 'success_msg' => $success_msg, 'errors' => '']);
					else die(json_encode(['success' => 1,'task_id' => $task_id, 'task_number' => $task_number, 'success_msg' => $success_msg, 'errors' => '']));
				}
			}
		}

		if($return_json) return json_encode(['errors' => 'An error occurred']);
		else die(json_encode(['errors' => 'An error occurred']));
	}

	public function create_task_from_inbox(){
		global $wpdb;
		$inbox_id = POST_Request('inbox_id');

		$inbox = get_post($inbox_id);
		$inbox = wcrm_assign_inbox_data($inbox);


		$user_id = $this->get_or_create_user(gArrayItem($inbox,'sender_email'),false,gArrayItem($inbox,'sender_name'));

		$data = array(
		    'subject'    	=> POST_Request('subject'),
		    'description'  	=> POST_Request('description'),
		    'status'   		=> 'pending',
		    'admin_id'   	=> get_current_user_id(),
		    'user_id'		=> $user_id,
		    'task_type'		=> 'single',
		    'service_type'	=> POST_Request('service_type'),
		    'created_from'	=> 'inbox-'.$inbox_id,
		    'is_read'		=> 0,
		    'dateadded'		=> date("Y-m-d H:i:s"),
		    'dateupdated'	=> date("Y-m-d H:i:s")
		);

		$wpdb->insert('wcrm_tasks',$data);
		$task_id = $wpdb->insert_id;


		if (is_wp_error($task_id)) {
    		$error_message = $task_id->get_error_message();
    		setErrorMsg($error_msg);
			wp_redirect(wcrm_admin_url('dashboard/inbox'));
		}else{

			if($task_id > 0){

				if(POST_Request('date_to_complete') != ''){
					$wpdb->update('wcrm_tasks',['date_to_complete' => date("Y-m-d",strtotime(POST_Request('date_to_complete')))],['ID' => $task_id]);
				}else{
					wcrm_update_task_to_be_completed_date($task_id, POST_Request('service_type'));
				}

				$activity_data = [];
				$activity_data['action'] = 'added';	
				$activity_data['task_id'] = $task_id;
				$activity_data['admin_id'] = get_current_user_id();

				$return = $this->save_task_activity($activity_data);

				wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-created']);					
				update_post_meta($inbox_id,'task_id',$task_id);

				setSuccessMsg('Task Case Created');

				wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
			}else{
				setErrorMsg('An error occurred');
				wp_redirect(wcrm_admin_url('tasks'));
			}
		}

		echo print_r_pre($inbox);
		die();

	}

	public function get_tasks($filter = []){

		global $wpdb;


		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 			= 'a.priority DESC , a.datereceived DESC';
		$orderby_pos = (gArrayItem($filter,'sortpos') != '') ? $filter['sortpos'] : 'desc';
		if(gArrayItem($filter,'sortby') == 'status') $order_by =  'a.priority '.$orderby_pos.' , a.is_read ASC, a.status '.$orderby_pos;
		elseif(gArrayItem($filter,'sortby') == 'last_updated') $order_by =  'a.priority '.$orderby_pos.' , a.dateupdated '.$orderby_pos;
		else  $order_by =  'a.priority '.$orderby_pos.' , a.datereceived '.$orderby_pos;
		$where 				= "1 ";
		$join_table 		= "";
		$join_inspections 	= false;
		$logged_user_id 	= get_current_user_id();

		if(gArrayItem($filter,'srch') != ''){
			$where .= " ( a.subject LIKE '%".$filter['srch']."%' OR a.description LIKE '%".$filter['srch']."%' ) ";
		}

		if(is_array(gArrayItem($filter,'exclude')) && count(gArrayItem($filter,'exclude'))){
			$where .= " AND a.ID NOT IN (".implode(",",$filter['exclude']).") ";
		}

		$user_ids = [];

		if(gArrayItem($filter,'user_id') > 0){
			array_push($user_ids,gArrayItem($filter,'user_id'));
		}else{

			$user_level = wcrm_get_logged_user_level();
			if($user_level == 'premium'){
				$company_id = get_user_meta(get_current_user_id(),'company_id',true);
				if($company_id > 0){
					$args = [
					    'meta_key'   => 'company_id',
					    'meta_value' => $company_id, 
					    'fields'     => 'ID', 
					];

					$query_c 	= new WP_User_Query($args);
					$user_ids 	= $query_c->get_results();
				}
			}
		}

		if(is_array($user_ids) && count($user_ids) > 0){
			$where .= " AND a.user_id IN (".implode(",",$user_ids).") ";
		}

		if(gArrayItem($filter,'admin_id') == 'undefined'){
		}else{
			if(gArrayItem($filter,'admin_id') == '0'){
					$where .= " AND a.admin_id = 0 ";
			}else{
				if(gArrayItem($filter,'admin_id') != '' && gArrayItem($filter,'admin_id') != 'undefined' && gArrayItem($filter,'admin_id') != 'all'){
					$where .= " AND (
						a.admin_id = ".(int)$filter['admin_id']."
						OR JSON_CONTAINS(admin_ids, '\"".$filter['admin_id']."\"')
					)";
				}else{
					$where .= " AND ( is_private = 0 OR (is_private = 1 AND (admin_id = ".$logged_user_id." OR JSON_CONTAINS(admin_ids, '\"".$logged_user_id."\"'))  ))";
				}
			}
			if(gArrayItem($filter,'company_id') > 0){
				$where .= " AND a.company_id =  ".$filter['company_id'];
			}
		}

		$week_start = date('Y-m-d',strtotime('last Sunday'));
		$week_end 	= date('Y-m-d', strtotime('sunday this week'));
		$today 		= date('Y-m-d');

		if(gArrayItem($filter,'today_only') == 1){
			$where .= " AND a.datereceived >= '".$today." 00:00:00' AND a.datereceived <= '".$today." 23:59:59' ";
		}elseif(gArrayItem($filter,'this_week_only') == 1){
			$where .= " AND a.datereceived >= '".$week_start." 00:00:00' AND a.datereceived <= '".$week_end." 23:59:59' ";
		}elseif(gArrayItem($filter,'active_only') == 1){
			$where .= " AND (a.status = 'pending' OR a.status = 'order_created') ";
		}elseif(gArrayItem($filter,'unresolved_only') == 1){
			$where .= " AND (a.status = 'customer-replied' OR a.status = 'inspection_date_suggested' OR a.status = 'inspection_date_added' OR a.status = 'inspection_date_replied') ";
		}elseif(gArrayItem($filter,'resolved_only') == 1){
			$where .= " AND a.status = 'task_completed' ";
		}elseif(gArrayItem($filter,'overdue_only')){
			$where .= " AND a.date_to_complete <= '".date("Y-m-d")." 23:59:59' ";
		}elseif(gArrayItem($filter,'appointments_this_week')){
			$where .= " AND EXISTS ( 
									SELECT 1
									FROM wcrm_tasks_inspections c 
									WHERE a.ID = c.task_id 
									AND (c.date >= '".$week_start." 00:00:00' AND c.date <= '".$week_end." 23:59:59' ) 
									AND (c.status = 'approved' OR c.status = 'manual' OR c.status = 'added')
									) ";
		}elseif(gArrayItem($filter,'resolved_this_week')){
			$where .= " AND a.dateresolved >= '".$week_start." 00:00:00' AND a.dateresolved <= '".$week_end." 23:59:59' ";
		}

		if(gArrayItem($filter,'filter') == 'completed'){
			$where .= " AND a.status = 'task_completed' ";
		}elseif(gArrayItem($filter,'filter') == 'only_email'){
			$where .= " AND a.created_from LIKE 'inbox-%' ";
		}elseif(gArrayItem($filter,'filter') == 'only_web'){
			$where .= " AND a.created_from LIKE 'admin-%' ";
		}elseif(gArrayItem($filter,'filter') == 'only_leadgen'){
			$where .= " AND a.created_from = 'leadgen' ";
		}elseif(gArrayItem($filter,'filter') == 'need_action'){
			$where .= " AND ( a.status = 'customer-replied' OR a.status = 'need-action') ";
		}elseif(gArrayItem($filter,'filter') == 'archived'){
			$where .= " AND a.status = 'archived' ";
		}elseif(gArrayItem($filter,'filter') == 'new'){
			$where .= " AND ( a.status = 'new' OR a.is_read = 0) AND a.status != 'archived' AND a.status != 'task_com' ";
		}else{
			$where .= " AND a.status != 'archived' ";			
		}

		if(gArrayItem($filter,'hide_completed') == 1){
			$where .= " AND a.status != 'task_completed' ";			
		}

		if(gArrayItem($filter,'filter') == 'holidays'){
			$where .= " AND a.task_type = 'holidays' ";
		}elseif(gArrayItem($filter,'filter') != 'all'){
			$where .= " AND a.task_type != 'holidays' ";
		}

		if(gArrayItem($filter,'month') != '' && gArrayItem($filter,'year') != ''){
			if(gArrayItem($filter,'day') > 0){
				$datetime = mktime(0,0,0,$filter['month'],$filter['day'],$filter['year']);
				$start 	= $filter['year'].'-'.$filter['month'].'-'.$filter['day'].' 00:00:00';
				$end 	= $filter['year'].'-'.$filter['month'].'-'.$filter['day'].' 23:59:59';
				$filter_date = $filter['year'].'-'.$filter['month'].'-'.$filter['day'];
				$where .= " AND ((a.task_type != 'recurring' AND  a.start is not null AND  a.start != '0000-00-00 00:00:00' AND a.end is not null AND  a.end != '0000-00-00 00:00:00' AND '".$filter_date."' BETWEEN DATE(a.start) AND DATE(a.end) OR DATE(a.start) = '".$filter_date."' ) OR (a.task_type = 'recurring') )";
			}else{
				$datetime = mktime(0,0,0,$filter['month'],1,$filter['year']);
				$start 	= date("Y-m-d H:i:s",$datetime);
				$end 	= date("Y-m-d H:i:s",strtotime("-1 Second",strtotime("+1 Month",$datetime)));
				$where .= " AND ( ( a.task_type != 'recurring' AND  a.start <= '".$end."' AND a.end >= '".$start."'   )  OR (a.task_type = 'recurring') )";
			}
		}else{

		}

		if(gArrayItem($filter,'include_inspection')){
			$join_table .= " LEFT JOIN wcrm_tasks_inspections ins ON a.ID = ins.task_id ";
			$where .= " OR ( ins.date >= '".$start."' AND ins.date <= '".$end."'  ) ";
		}


		if(gArrayItem($filter,'service_type') != ''){
			$where .= " AND a.service_type = '".$filter['service_type']."' ";
		}

		if(is_array(gArrayItem($filter,'status'))){
			$escaped_statuses = array_map(fn($status) => "'" . addslashes($status) . "'", $filter['status']);
			$status_list = implode(',', $escaped_statuses);
			$where .= " AND a.status IN ($status_list)";
		}

		

		$total_tasks = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_tasks FROM wcrm_tasks a ".$join_table." WHERE ".$where,ARRAY_A),'total_tasks');
		$tasks = [];
			if(GET_Request('debug')){
				echo '<br>'.$wpdb->last_query;
				echo print_r_pre($tasks);
			}
		if(gArrayItem($filter,'total_only') != 1 && $total_tasks > 0){
			$tasks = $wpdb->get_results("SELECT a.* FROM wcrm_tasks a  ".$join_table." WHERE ".$where." ORDER BY ".$order_by." LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
			for($i = 0; $i < count($tasks);$i++){
				if(gArrayItem($tasks[$i],'is_read')== 0 && $tasks[$i]['status'] != 'archived' && gArrayItem($tasks[$i],'status') != 'task_completed') $tasks[$i]['status'] = 'new';
			}
		}


		return ['total_tasks' => $total_tasks, 'tasks' => $tasks];
	}

	public function get_task($id = 0){
		global $wpdb;
		$id = intval($id);
		$task = $wpdb->get_row("SELECT * FROM wcrm_tasks WHERE ID = ".$id,ARRAY_A);
		if(gArrayItem($task,'is_read') == 0 && gArrayItem($task,'status') != 'archived' && gArrayItem($task,'status') != 'task_completed' ) $task['status'] = 'new';

		return $task;

	}

	public function get_task_by_num($id = ''){
		global $wpdb;

		$id = substr($id,8,strlen($id));
		if($id > 0) $task = $this->get_task($id);
		else $task = [];

		return $task;

	}

	public function get_task_from_inbox($inbox_id = 0){
		global $wpdb;
		$sql = "SELECT * FROM wcrm_tasks WHERE created_from LIKE 'inbox-".$inbox_id."' ORDER BY ID DESC LIMIT 1 ";
		$task = $wpdb->get_row($sql,ARRAY_A);
		return $task;
	}

	public function mark_read($task_id = 0, $task_date = ''){
		global $wpdb;
		if(GET_Request('type') == 'inbox' || POST_Request('type') == 'inbox'){
			update_post_meta($task_id,'read_status','read');
			echo 'inbox marked read';
		}else{
			global $wpdb;

			$task = $this->get_task($task_id);

			if(gArrayItem($task,'task_type') == 'recurring' && $task_date != ''){
				wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'is_read', 'meta_value' => 1 ]);
			}else{
				$wpdb->update('wcrm_tasks',['is_read' => 1],['ID' => $task_id]);
			}

		}
	}

	public function mark_unread($task_id){
		global $wpdb;
		if(GET_Request('type') == 'inbox' || POST_Request('type') == 'inbox'){
			update_post_meta($task_id,'is_read',0);
		}else{
			$wpdb->update('wcrm_tasks',['is_read' => 0],['ID' => $task_id]);
		}
	}

	public function mark_unimportant($task_id){
		global $wpdb;
		if(GET_Request('type') == 'inbox' || POST_Request('type') == 'inbox'){
			update_post_meta($task_id,'is_read',-1);
		}else{
			$wpdb->update('wcrm_tasks',['is_read' => -1],['ID' => $task_id]);
		}
	}


	public function get_last_admin($task_id = 0){
		$data 	= $this->get_activities(['task_id' => $task_id, 'order' => 'DESC']);
		$activities = gArrayItem($data,'activities');
		$admin_id 	= 0;

		if(is_array($activities)){
		
			foreach($activities as $activity){
				if(gArrayItem($activity,'admin_id') > 0){
					$admin_id = $activity['admin_id'];
					break;
				}
			}
		}

		if($admin_id > 0){
			return get_user_by('ID',$admin_id);
		}else{
			return null;
		}
	}

	public function update_task_activity(){
		global $wpdb;
		$task_id = POST_Request('task_id');
		$task = $this->get_task($task_id);
		$activity_id = POST_Request('activity_id');
		$active_date = POST_Request('active_date');
		$activity_action = POST_Request('activity_action');

		$activity = $this->get_activity($activity_id);

		$save_new_activity = true;
		if($activity_action == 'updated_subject'){
			$old_value = gArrayItem($task,'subject');	
			$new_value = POST_Request('subject'); 
			$msg = 'Subject updated.';		
			$wpdb->update('wcrm_tasks',['subject' => $new_value,'dateupdated' => date('Y-m-d H:i:s')],['ID' =>$task_id]);
		}elseif($activity_action == 'updated_task_description'){
			$old_value = gArrayItem($task,'description');	
			$new_value = POST_Request('description'); 
			$msg = 'Description updated.';		
			$wpdb->update('wcrm_tasks',['description' => $new_value, 'dateupdated' => date('Y-m-d H:i:s')],['ID' =>$task_id]);
		}elseif($activity_action == 'updated_assignee'){
			$old_value = gArrayItem($task,'admin_id');	
			$new_value = POST_Request('admin_id'); 
			$msg = 'Task Assignee updated.';		
			$wpdb->update('wcrm_tasks',['admin_id' => $new_value, 'dateupdated' => date('Y-m-d H:i:s')],['ID' =>$task_id]);
			$admin = get_user_by('ID',$new_value);
			wcrm_send_email('admin_new_task_assigned',['receiver_email' => $admin->user_email, 'admin' => $admin, 'task' => $task]);
		}elseif($activity_action == 'updated_date_to_complete'){
			$old_value = date("Y-md-d",strtotime(gArrayItem($task,'date_to_complete')));	
			$new_value = POST_Request('date_to_complete'); 
			$msg = 'Date to complete updated.';		
			$wpdb->update('wcrm_tasks',['date_to_complete' => $new_value, 'dateupdated' => date('Y-m-d H:i:s')],['ID' =>$task_id]);
		}elseif($activity_action == 'updated_schedule_date'){
			$new_start_date = POST_Request('start_date');
			if(POST_Request('allday') == 1 ){
				$new_start_hour = '8';
				$new_start_min	= '00';
				$new_end_hour 	= '16';
				$new_end_min 	= '00';

			}else{
				$new_start_hour = POST_Request('start_time_hr');
				$new_start_min	= POST_Request('start_time_min');
				$new_end_hour 	= POST_Request('end_time_hr');
				$new_end_min 	= POST_Request('end_time_min');
			}
			$new_start 	= $new_start_date.' '.$new_start_hour.':'.$new_start_min.':00';
			$new_end 	= $new_start_date.' '.$new_end_hour.':'.$new_end_min.':00';
			$old_value 		= gArrayItem($task,'start');
			$new_value  = $new_start;

			$msg = 'Task Schedule updated.';		

			$wpdb->update('wcrm_tasks',['start' => $new_start, 'end' => $new_end, 'allday' => POST_Request('allday'), 'dateupdated' => date('Y-m-d H:i:s')], ['ID' => $task['ID']]);

		}elseif($activity_action == 'updated_date_received'){
			$new_datereceived_date 	= POST_Request('datereceived_date');
			$new_datereceived_hour 	= POST_Request('datereceived_time_hr');
			$new_datereceived_min	= POST_Request('datereceived_time_min');
			$new_datereceived 	= $new_datereceived_date.' '.$new_datereceived_hour.':'.$new_datereceived_min.':00';
			$old_value = gArrayItem($task,'datereceived');
			$new_value = $new_datereceived;

			$wpdb->update('wcrm_tasks',['datereceived' => $new_datereceived, 'dateupdated' => date('Y-m-d H:i:s')], ['ID' => $task['ID']]);
			$msg = 'Task received date updated.';		
		}elseif($activity_action == 'admin_comment'){
			$save_new_activity = true;
			$details_1 = json_decode(gArrayItem($activity,'details'),true);
			$entries = gArrayItem($details_1,'entries');
			if(is_array($entries) && count($entries) > 0){
				$entry = gArrayItem($entries,count($entries)-1);			
				$old_value = gArrayItem($entry,'new');
			}else{
				$old_value = $activity['details'];
			}
			$details_2['old'] 			= $old_value;
			$details_2['new'] 			= POST_Request('comments');
			$details_2['updated_by'] 	= get_current_user_id();

			$details = [];
			$details['entries'] = [$details_2];


			$wpdb->update('wcrm_tasks_activities',['details' => json_encode($details)],['ID' => $activity_id]);
			$msg = 'Comment updated.';		
			$new_value = POST_Request('comments');

			$activity_action = 'admin_comment_updated';


		}

		if($save_new_activity){
			$details = json_decode(gArrayItem($activity,'details'),true);
			if(!is_array($details))$details = [];

			$details['entries'][] 			= ['date' => date('Y-m-d H:i:s'), 
									'old' => $old_value, 
									'new' => $new_value, 
									'updated_by' => get_current_user_id(), 
									'comments' => POST_Request('comments')
								  ];

			$activity_data = [];
			$activity_data['task_id'] 		= $task_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= $activity_action;	
			$activity_data['details'] 		= wcrm_jsonEncode($details);	


			$this->save_task_activity($activity_data);
		}


		$task_number = wcrm_get_task_number($task,$active_date);

		setSuccessMsg($msg);
		wp_redirect(wcrm_admin_url('tasks/details').'?id='.$task_number);
		die();
	}

	public function update_task_details(){
		global $wpdb;


		$users_class 	= new wcrmUsers;
		$admins 		= $users_class->get_admins();
		$wcrm_admins 	= gArrayItem($admins,'users');

		$task_id 		= POST_Request('task_id');

		$users_class 	= new wcrmUsers;
		$logged_user_id = get_current_user_id();

		$success_msg 	= '';
		$error_msg 		= '';

		if($task_id > 0){

			$task 		= $this->get_task($task_id);

			$has_changed 	= false;
			$task_type 		= gArrayItem($task,'task_type');
			$task_date 		= POST_Request('active_date');
			$task_number 	= date("Ymd",strtotime($task_date)).$task_id;

			$task_status  = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'task_status') : gArrayItem($task,'status');
			if($task_status == '') $task_status = gArrayItem($task,'status');

			$new_status = POST_Request('status');

			//if(gArrayItem($task,'is_read') == 0) $task_status = 'new';

			// STATUS


			if($task_status != $new_status && $new_status != ''){
				$has_changed = true;

				$this->update_task_status($task_id,$new_status);	
				
				$wpdb->update('wcrm_tasks',['is_read' => 1],['ID' => $task_id]);


				$details = [];
				$details['entries'] 			= [['date' => date('Y-m-d H:i:s'), 
													'old' => $task_status, 
													'new' => $new_status, 
													'updated_by' => $logged_user_id, 
													'comments' => POST_Request('comments')
												  ]];

				$activity_data = [];
				$activity_data['task_id'] 		= $task_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_status';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_task_activity($activity_data); 

				$success_msg .= '<div>Status updated from "'.$task_status.'" to "'.POST_Request('status').'"</div>';

			}


			if(gArrayItem($task,'is_private') != intval(POST_Request('is_private'))){
				$has_changed = true;
				$wpdb->update('wcrm_tasks',['is_private' => intval(POST_Request('is_private')), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);

				if(POST_Request('is_private')){
					$success_msg .= '<div>Task updated to  "Private"</div>';
				}else{
					$success_msg .= '<div>Task updated to  "Not Private"</div>';
				}
			}

			// ASSIGNED TO
			$old_admin_ids = wcrm_get_task_admin_ids($task,$task_date);
			$admin_id = gArrayItem($task,'admin_id');

			$new_admin_ids = POST_Request('admin_id');
			if(!is_array($new_admin_ids)) $new_admin_ids = [];
			sort($old_admin_ids);
			sort($new_admin_ids);

			if($admin_id != POST_Request('admin_id') && count($new_admin_ids) > 0 && $new_admin_ids !=  $old_admin_ids){

				$has_changed = true;

				if($task_type == 'recurring'){
					wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'admin_ids', 'meta_value' => json_encode($new_admin_ids) ]);
					$wpdb->update('wcrm_tasks',['dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);	
				}
				$newdata = ['admin_ids' => json_encode($new_admin_ids), 'dateupdated' => date('Y-m-d H:i:s')];
				if(count($new_admin_ids) > 0){
					$newdata['admin_id'] =  gArrayItem($new_admin_ids,0);
				}
				$wpdb->update('wcrm_tasks',$newdata,['ID' => $task_id]);



				if(count($new_admin_ids) > 1){ // NOT PRIVATE IF ASSIGNED TO MULTIPLE 
					$wpdb->update('wcrm_tasks',['is_private' => 0],['ID' => $task_id]);
				}

				$details = [];
				$details['entries'] 		= [['date' => date('Y-m-d H:i:s'), 
												'old' => json_encode($old_admin_ids), 
												'new' => json_encode($new_admin_ids), 
												'updated_by' => $logged_user_id, 
												'comments' => POST_Request('comments')
											  ]];

				$activity_data = [];
				$activity_data['task_id'] 	= $task_id;
				$activity_data['admin_id'] 	= get_current_user_id();
				$activity_data['action'] 	= 'updated_assignee';	
				$activity_data['details'] 	= wcrm_jsonEncode($details);	

				$this->save_task_activity($activity_data);

				$admin = get_user_by('ID',POST_Request('admin_id'));
				if(POST_Request('send_notification') == 1) wcrm_send_email('admin_new_task_assigned',['receiver_email' => gArrayItem($admin,'user_email'), 'admin' => $admin, 'task' => $task]);

				$users_class = new wcrmUsers;
				$old_assignee_names = [];
				foreach($old_admin_ids as $old_admin_id){	
					$admin = $users_class->get_user($old_admin_id);
					if(gArrayItem($admin,'ID') == $old_admin_id){
						$name =  (gArrayItem($admin,'firstname') != '') ? gArrayItem($admin,'firstname'):gArrayItem($admin,'user_email');
						if(trim($name)!= '') $old_assignee_names[] = $name;
					}
				}
				if(count($old_assignee_names) == 0) $old_assignee_name = 'None';
				else $old_assignee_name = implode(", ",$old_assignee_names);


				$new_assignee_names = [];
				foreach($new_admin_ids as $new_admin_id){	
					$admin = $users_class->get_user($new_admin_id);
					if(gArrayItem($admin,'ID') == $new_admin_id){
						$name =  (gArrayItem($admin,'firstname') != '') ? gArrayItem($admin,'firstname'):gArrayItem($admin,'user_email');
						if(trim($name)!= '') $new_assignee_names[] = $name;						
					}
				}

				if(count($new_assignee_names) == 0) $new_assignee_name = 'None';
				else $new_assignee_name = implode(", ",$new_assignee_names);





				$success_msg .= '<div>Assignee updated from "'.$old_assignee_name.'" to "'.$new_assignee_name.'"</div>';

			}

			// SCHEDULE

			if(POST_Request('start_date') != '' || POST_Request('end_date') != '' ){
				if(gArrayItem($task,'task_type') == 'single' || gArrayItem($task,'task_type') == 'holidays'){
	                $start 			= gArrayItem($task,'start');
	                $old_start 		= new DateTime($start);
	                $start_hour 	= date("H",strtotime($start));
	                $start_min  	= date("i",strtotime($start));

	                $end 			= gArrayItem($task,'end');
	                $old_end 		= new DateTime($end);
	                $end_date 		= date("Y-m-d",strtotime($end));
	                $end_hour 		= date("H",strtotime($end));
	                $end_min  		= date("i",strtotime($end));

					$new_start_date = POST_Request('start_date');
					$new_end_date 	= POST_Request('end_date');
					$new_start_hour = POST_Request('start_time_hr');
					$new_start_min	= POST_Request('start_time_min');
					$new_end_hour 	= POST_Request('end_time_hr');
					$new_end_min 	= POST_Request('end_time_min');

					if($new_end_date  == '') $new_end_date = $new_start_date;

					$allday = POST_Request('allday');
					$allday = POST_Request('allday_single');
					if(POST_Request('allday') == 1 || POST_Request('allday_single') ==1){
						$new_start_hour = '08';
						$new_start_min 	= '00';
						$new_end_hour 	= '16:00';
						$new_end_min 	= '00';
					}

					$new_start    = new DateTime($new_start_date.' '.$new_start_hour.':'.$new_start_min);
					$new_end      = new DateTime($new_end_date.' '.$new_end_hour.':'.$new_end_min);

					if($start == '0000-00-00 00:00:00' || $end == '0000-00-00 00:00:00'){
						$old_start_txt = '';
					}else{
						$old_start_txt = wcrm_get_task_display_date_from_start_end($old_start->format('d-m-Y H:i'),$old_end->format('d-m-Y H:i'),$task['allday']);
					}
					$new_start_txt = wcrm_get_task_display_date_from_start_end($new_start->format('d-m-Y H:i'),$new_end->format('d-m-Y H:i'),$task['allday']);


					if($old_start->format("Y-m-d H:i") != $new_start->format("Y-m-d H:i") || $old_end->format("Y-m-d H:i") != $new_end->format("Y-m-d H:i")){
						$has_changed = true;

						$wpdb->update('wcrm_tasks',['allday' => $allday, 'start' => $new_start->format('Y-m-d H:i'), 'end' => $new_end->format('Y-m-d H:i'), 'dateupdated' => date('Y-m-d H:i:s')], ['ID' => $task['ID']]);


						$details = [];
						$details['entries'] 			= [[	'date' => date('Y-m-d H:i:s'), 
																'old' => $old_start_txt , 
																'new' => $new_start_txt,
																'updated_by' => $logged_user_id, 
																'comments' => POST_Request('comments')
														  ]];

						$activity_data = [];
						$activity_data['task_id'] 		= $task['ID'];
						$activity_data['admin_id'] 		= get_current_user_id();
						$activity_data['action'] 		= 'updated_schedule_date';	
						$activity_data['details'] 		= wcrm_jsonEncode($details);	

 
						if($old_start->format('Y-m-d') == $new_start->format('Y-m-d') && $old_start->format('H:i') != $new_start->format('H:i')){
							$activity_data['action'] 		= 'updated_schedule_time';	
						}




						$this->save_task_activity($activity_data);

						$success_msg .= '<div>Schedule updated from "'.$old_start_txt.'" to "'.$new_start_txt.'"</div>';


					}
				
				}
			}


			// RECEIVED DATE

			$new_datereceived_date 	= POST_Request('datereceived_date');
			$new_datereceived_hour 	= POST_Request('datereceived_time_hr');
			$new_datereceived_min	= POST_Request('datereceived_time_min');
			if($new_datereceived_date != '' && $new_datereceived_hour != '' && $new_datereceived_min != ''){
				if(gArrayItem($task,'task_type') == 'single'){
	                $datereceived 		= gArrayItem($task,'datereceived');
	                $datereceived_date 	= date("Y-m-d",strtotime($datereceived));
	                $datereceived_hour 	= date("H",strtotime($datereceived));
	                $datereceived_min  	= date("i",strtotime($datereceived));

	                $datereceived       =  DateTime::createFromFormat('Y-m-d H:i:s', $datereceived);
					$new_datereceived 	=  DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i:s', $new_datereceived_date.' '.$new_datereceived_hour.':'.$new_datereceived_min.':00');

					if($datereceived->format("Y-m-d H:i") != $new_datereceived->format("Y-m-d H:i")){
						$has_changed = true;




						$wpdb->update('wcrm_tasks',['datereceived' => $new_datereceived->format("Y-m-d H:i:s"), 'dateupdated' => date('Y-m-d H:i:s')], ['ID' => $task['ID']]);

						$details = [];
						$details['entries'] 			= [['date' => date('Y-m-d H:i:s'), 
															'old' => $datereceived->format("Y-m-d H:i:s"), 
															'new' => $new_datereceived->format("Y-m-d H:i:s"),
															'updated_by' => $logged_user_id, 
															'comments' => POST_Request('comments')
														  ]];

						$activity_data = [];
						$activity_data['task_id'] 		= $task['ID'];
						$activity_data['admin_id'] 		= get_current_user_id();
						$activity_data['action'] 		= 'updated_date_received';	
						$activity_data['details'] 		= wcrm_jsonEncode($details);	

						$this->save_task_activity($activity_data);

						$success_msg .= '<div>Date received updated from "'.wcrm_date_format($datereceived->format("Y-m-d H:i:s")).'" to "'.wcrm_date_format($new_datereceived->format("Y-m-d H:i:s")).'"</div>';



					}

				}
			}


			// SERVICE TYPE

			$service_type_id  = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'service_type_id') : gArrayItem($task,'service_type');
			if($service_type_id == '') $service_type_id = gArrayItem($task,'service_type_id');


			if($service_type_id != POST_Request('service_type_id') && POST_Request('service_type_id') != ''){
				$has_changed = true;

				$old_service_type = get_post($service_type_id);
				$old_service_type_name = $old_service_type->post_title;
				$new_service_type = get_post(POST_Request('service_type_id'));
				$new_service_type_name = $new_service_type->post_title;

				if($task_type == 'recurring'){
					wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'service_type', 'meta_value' => POST_Request('service_type') ]);
					$wpdb->update('wcrm_tasks',['dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);	
				}else{
					$wpdb->update('wcrm_tasks',['service_type_id' => POST_Request('service_type_id'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);
				}


				$details = [];
				$details['entries'] 			= [['date' => date('Y-m-d H:i:s'), 
													'old' => $old_service_type_name, 
													'new' => $new_service_type_name,
													'updated_by' => $logged_user_id, 
													'comments' => POST_Request('comments')
												  ]];

				$activity_data = [];
				$activity_data['task_id'] 		= $task_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_service_type';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_task_activity($activity_data);


				$success_msg .= '<div>Service type updated from "'.$old_service_type_name.'" to "'.$new_service_type_name.'"</div>';

			}

			// DATE TO COMPLETE
			$date_to_complete  = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'date_to_complete') : gArrayItem($task,'date_to_complete');
			if($date_to_complete == '') $date_to_complete = gArrayItem($task,'date_to_complete');

			if($date_to_complete != '' && $date_to_complete != '0000-00-00 00:00:00') $date_to_complete = date("Y-m-d H:i:s",strtotime($date_to_complete));
			else $date_to_complete = '';

			$date_to_complete = DateTime::createFromFormat('Y-m-d H:i:s',$date_to_complete );

			$d = date("d-m-Y H:i:s",strtotime(POST_Request('date_to_complete')));
			$date_to_complete_new = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i:s',$d );

			if($date_to_complete && $date_to_complete_new && $date_to_complete->format("Y-m-d H:i:s") != $date_to_complete_new->format("Y-m-d H:i:s")){
				if($date_to_complete != $date_to_complete_new->format("Y-m-d H:i:s")){
					$has_changed = true;

					if($task_type == 'recurring'){
						wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'date_to_complete', 'meta_value' => $date_to_complete_new]);
						$wpdb->update('wcrm_tasks',['dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);	
					}else{
						$wpdb->update('wcrm_tasks',['date_to_complete' => $date_to_complete_new->format("Y-m-d H:i:s"), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);
					}

					$details = [];
					$details['entries'] 			= [['date' => date('Y-m-d H:i:s'), 
														'old' => $date_to_complete->format("Y-m-d H:i:s"), 
														'new' => $date_to_complete_new->format("Y-m-d H:i:s"),
														'updated_by' => $logged_user_id, 
														'comments' => POST_Request('comments')
													  ]];

					$activity_data = [];
					$activity_data['task_id'] 		= $task_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'updated_date_to_complete';	
					$activity_data['details'] 		= wcrm_jsonEncode($details);	

					$this->save_task_activity($activity_data);

					$success_msg .= '<div>Date to Complete updated from "'.wcrm_date_format($date_to_complete->format("Y-m-d H:i:s")).'" to "'.wcrm_date_format($date_to_complete_new->format("Y-m-d H:i:s")).'"</div>';
				}
			}


			// SUBJECT
			$subject  = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'subject') : gArrayItem($task,'subject');
			if($subject == '') $subject = gArrayItem($task,'subject');
			if($subject != POST_Request('subject') && POST_Request('subject') != ''){
				$has_changed = true;

				if($task_type == 'recurring'){
					wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'subject', 'meta_value' => POST_Request('subject')]);
				}else{
					$wpdb->update('wcrm_tasks',['subject' => POST_Request('subject'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);
				}
				


				$details = [];
				$details['entries'] 			= [['date' => date('Y-m-d H:i:s'), 
													'old' => $subject, 
													'new' => POST_Request('subject'),
													'updated_by' => $logged_user_id, 
													'comments' => POST_Request('comments')
												  ]];

				$activity_data = [];
				$activity_data['task_id'] 		= $task_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_subject';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_task_activity($activity_data);

				$success_msg .= '<div>Subject updated from "'.$subject.'" to "'.POST_Request('subject').'"</div>';

			}

			// DESCRIPTION
			$description  = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'description') : gArrayItem($task,'description');
			if($description == '') $description = gArrayItem($task,'description');
			if($description != POST_Request('description') && POST_Request('description') != ''){
				$has_changed = true;

				if($task_type == 'recurring'){
					wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'description', 'meta_value' => POST_Request('description')]);
				}else{
					$wpdb->update('wcrm_tasks',['description' => POST_Request('description'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);
				}

				$details = [];
				$details['entries'] 			= [['date' => date('Y-m-d H:i:s'), 
													'old' => $description, 
													'new' => POST_Request('description'),
													'updated_by' => $logged_user_id, 
													'comments' => POST_Request('comments')
												  ]];

				$activity_data = [];
				$activity_data['task_id'] 		= $task_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_task_description';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_task_activity($activity_data);

				$success_msg .= '<div>Description updated from "'.$description.'" to "'.POST_Request('description').'"</div>';

			}



			if($has_changed && POST_Request('send_notification') == 1){
				$task 		= $this->get_task($task_id);
				if(gArrayItem($task,'admin_id') > 0){
					$admin = get_user_by('ID',$task['admin_id']);
					wcrm_send_email('admin_task_details_updated',['receiver_email' => $admin->user_email, 'admin' => $admin, 'task' => $task, 'message' => POST_Request('message'), 'updated_details' => $success_msg]);
				}
			}else{
				$error_msg = 'No changes in data';
			}
		}else{
			$error_msg = 'Invalid Task Id';
		}

		if(GET_Request('isajax') == 1){
			header("Content-Type: application/json");
			if($success_msg != '') echo json_encode(['success' => 1, 'success_msg' => $success_msg]);
			else echo json_encode(['success' => 0, 'error_msg' => $error_msg]);
		}else{

			if($success_msg != '') 	setSuccessMsg($success_msg);
			else 					setErrorMsg($error_msg);

			if(POST_Request('wcrm_action') == 'mark_task_pending'){
				wp_redirect(wcrm_admin_url('tasks/list'));
			}else{
				wp_redirect(wcrm_admin_url('tasks/details').'?id='.$task_number);
			}
		}
		die();
	}

public function move_calendar_task(){
	global $wpdb;

	$task_num = POST_Request('task_num');
	$new_date = POST_Request('new_date');

	$is_inspection = false;
	if(strpos($task_num,'-inspection-') !== false){
		$tmp = explode("-inspection-",$task_num);
		$task_num = $tmp[0];
		$inspection_id = $tmp[1];
		$is_inspection = true;
	}

	$task = $this->get_task_by_num($task_num);

	if(gArrayItem($task,'ID') > 0){

		/* =======================
		 * INSPECTION MOVE
		 * ======================= */
		if($is_inspection){

			if($inspection_id > 0){
				$inspection = $this->get_inspection_data_by_id($inspection_id);

				$wpdb->update(
					'wcrm_tasks_inspections',
					['date' => $new_date],
					['ID' => $inspection_id]
				);

				$this->save_task_activity([
					'task_id'  => $task['ID'],
					'admin_id'=> get_current_user_id(),
					'action'  => 'inspection_date_updated',
					'details' => wcrm_jsonEncode([
						'old_date' => gArrayItem($inspection,'date'),
						'new_date' => $new_date
					])
				]);

				if(gArrayItem($task,'admin_id') > 0){
					$admin = get_user_by('ID',$task['admin_id']);
					$updated_details = 'Inspection date moved from "'.gArrayItem($inspection,'date').'" to "'.$new_date.'"';

					wcrm_send_email('admin_task_details_updated',[
						'receiver_email' => $admin->user_email,
						'admin'          => $admin,
						'task'           => $task,
						'message'        => POST_Request('message'),
						'updated_details'=> $updated_details
					]);
				}
			}

		/* =======================
		 * TASK MOVE
		 * ======================= */
		}else{

			if($task['task_type'] === 'single'){

				$old_start = $task['start'];
				$old_end   = $task['end'];

				$oldStartDT = new DateTime($old_start);
				$oldEndDT   = new DateTime($old_end);
				$newBaseDT  = new DateTime($new_date);

				// Same-day task → keep hours
				if($oldStartDT->format('Y-m-d') === $oldEndDT->format('Y-m-d')){

					$newStart = $newBaseDT->format('Y-m-d').' '.$oldStartDT->format('H:i:s');
					$newEnd   = $newBaseDT->format('Y-m-d').' '.$oldEndDT->format('H:i:s');

				}else{

					// Multi-day task → shift duration
					$dayDiff = (int)$oldStartDT->diff($newBaseDT)->format('%r%a');

					$newStartDT = clone $oldStartDT;
					$newEndDT   = clone $oldEndDT;

					$newStartDT->modify($dayDiff.' days');
					$newEndDT->modify($dayDiff.' days');

					$newStart = $newStartDT->format('Y-m-d H:i:s');
					$newEnd   = $newEndDT->format('Y-m-d H:i:s');
				}

				$wpdb->update(
					'wcrm_tasks',
					[
						'start'       => $newStart,
						'end'         => $newEnd,
						'dateupdated' => date('Y-m-d H:i:s')
					],
					['ID' => $task['ID']]
				);

				$details['entries'][] = [
					'date'      => date('Y-m-d H:i:s'),
					'old_start' => $old_start,
					'old_end'   => $old_end,
					'new_start' => $newStart,
					'new_end'   => $newEnd
				];

				$this->save_task_activity([
					'task_id'  => $task['ID'],
					'admin_id'=> get_current_user_id(),
					'action'  => 'updated_schedule_date',
					'details' => wcrm_jsonEncode($details)
				]);

				if(gArrayItem($task,'admin_id') > 0){
					$admin = get_user_by('ID',$task['admin_id']);
					$updated_details = 'Moved from "'.$old_start.'" to "'.$newStart.'"';

					wcrm_send_email('admin_task_details_updated',[
						'receiver_email' => $admin->user_email,
						'admin'          => $admin,
						'task'           => $task,
						'message'        => POST_Request('message'),
						'updated_details'=> $updated_details
					]);
				}

				echo $old_start.' → '.$newStart;
			}
		}
	}

	die();
}

	public function update_task_schedule(){
		global $wpdb;
		
		$task_id 		= POST_Request('task_id');
		$task_date 		= POST_Request('active_date');
	}
	public function update_task_customer(){

		global $wpdb;

		$isajax 		= GET_Request('isajax');
		
		$task_id 		= POST_Request('task_id');
		$task 			= $this->get_task($task_id);
		$task_date 		= POST_Request('active_date');
		$task_number 	= date("Ymd",strtotime($task_date)).$task_id;

		$task = $this->get_task($task_id);

		if(gArrayItem($task,'ID')){
			$user_id 				= gArrayItem($task,'user_id');
			$company_id 			= gArrayItem($task,'company_id');
			$new_user_id 			= intval(POST_Request('user_id'));
			$new_company_id 		= POST_Request('company_id');
			$customer_email 		= trim(POST_Request('customer_email'));
			$customer_firstname 	= trim(POST_Request('customer_firstname'));
			$customer_lastname 		= trim(POST_Request('customer_lastname'));
			$company_name 			= trim(POST_Request('company_name'));
			$customer_name 			= trim($customer_firstname.' '.$customer_lastname);


			$error_msg = '';
			$updated = false;

			// CREATE CUSTOMER
			if($customer_email != ''){
				if($new_user_id == 0 || $new_user_id == 'new'){
					$result = $this->get_or_create_user($customer_email,true,$customer_name); // CREATE NEW USER
					$new_user_id = gArrayItem($result,'result');
					if(gArrayItem($result,'added') == 1){
						$new_user_id = gArrayItem($result,'user_id');
					}else{
						$new_user_id = gArrayItem($result,'user_id');
						//$error_msg .= '<div>User already exists</div>';
					}
				}else{
					// UPDATE NAME 
					if($customer_firstname != ''){
						$updated = true;
						update_user_meta($new_user_id,'first_name',$customer_firstname);
					}
					if($customer_lastname != ''){
						$updated = true;
						update_user_meta($new_user_id,'last_name',$customer_lastname);
					}
				}
			}

			if($company_name != ''){
				if($new_company_id > 0){
					$company_class = new wcrmCompanies;
					$company = $company_class->get_company($new_company_id);

					if(gArrayItem($company,'ID') > 0 && gArrayItem($company,'post_title') != $company_name){
						// UDPATE COMPANY NAME IF CHANGED
						$wpdb->update($wpdb->posts,['post_title' => $company_name],['ID' => $new_company_id]);
						$updated = true;
					}
				}else{
					$new_company_id = $this->get_or_create_company($company_name,$customer_name , $customer_email);
				}
			}

			if($error_msg != ''){
				if($isajax){
					$msg = '<div class="alert alert-danger" >'.$error_msg.'</div>';
				}else{
					setErrorMsg($error_msg);
				}
			}else{
				if(POST_Request('update_sender') == 1 && strpos(gArrayItem($task,'created_from'),'inbox-') !== false){
					$inbox_id = str_replace('inbox-','',$task['created_from']);
					if(intval($inbox_id) > 0){
						update_post_meta($inbox_id,'sender_email',$customer_email);
					}

				}

				if($new_user_id > 0 && $new_user_id != $user_id){
					$updated = true;
					$wpdb->update('wcrm_tasks',['user_id' => $new_user_id, 'dateupdated' => date('Y-m-d H:i:s')], ['ID' => $task_id]);
				}

				if($new_company_id > 0 && $new_company_id != $company_id){
					$updated = true;
					$wpdb->update('wcrm_tasks',['company_id' => $new_company_id, 'dateupdated' => date('Y-m-d H:i:s')], ['ID' => $task_id]);
				}

				if($updated){

					$details['customer'] = [['date' => date('Y-m-d H:i:s'), 'old_user_id' => $user_id, 'new_user_id' => $new_user_id, 'old_company_id' => $company_id, 'new_company_id' => $new_company_id]];

					$activity_data = [];
					$activity_data['task_id'] 		= $task['ID'];
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'updated_customer';	
					$activity_data['details'] 		= wcrm_jsonEncode($details);	

					$this->save_task_activity($activity_data);

					if(gArrayItem($task,'admin_id') > 0){

						if($new_user_id > 0){
							$new_user_label = $customer_firstname.' '.$customer_lastname.' &lt;'.$customer_email.'&gt;';
						}else{
							if($new_company_id > 0){
								$new_user_label = $company_name;
							}
						}

						$updated_details = 'Task customer/company updated to "'.$new_user_label.'" ';
						$admin = get_user_by('ID',$task['admin_id']);
						wcrm_send_email('admin_task_details_updated',['receiver_email' => $admin->user_email, 'admin' => $admin, 'task' => $task, 'message' => POST_Request('message'), 'updated_details' => $updated_details]);
					}

					if($isajax){
						$msg = '<div class="alert alert-success">Task Customer Updated</div>';
					}else{
						setSuccessMsg('Task Customer Updated');
					}
				}else{
					if($isajax){
						$msg = '<div class="alert alert-danger">No changed made</div>';
					}else{
						setErrorMsg('No changed made.');
					}
				}
			}


		}else{
			if($isajax){
				$msg = '<div class="alert alert-danger">Invalid Task</div>';
			}else{
				setErrorMsg('Invalid Task');
			}
		}
		if($isajax){
			die($msg);
		}else{
			wp_redirect(wcrm_admin_url('tasks/details').'?id='.$task_number);
			die();
		}
	}

	public function set_critical_priority(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$task = $this->get_task($id);
            $active_date = wcrm_get_task_active_date($task);

            $data['task_id'] = $id;
            $data['task_date'] = $active_date;
            $data['priority']  = 'critical';
            $data['redirect'] = 0;

			$this->set_task_priority($data);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks set as Critical Priority');
		else setSuccessMsg(count($task_ids).' Task  set as Critical Priority');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}
	public function mark_tasks_need_action(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$task = $this->get_task($id);
            $active_date = wcrm_get_task_active_date($task);

 			$this->update_task_status($id,'need-action');
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks set as Need Action');
		else setSuccessMsg(count($task_ids).' Task  set as Need Action');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}
	public function set_medium_priority(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$task = $this->get_task($id);
            $active_date = wcrm_get_task_active_date($task);

            $data['task_id'] = $id;
            $data['task_date'] = $active_date;
            $data['priority']  = 'medium';
            $data['redirect'] = 0;

			$this->set_task_priority($data);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks set as Medium Priority');
		else setSuccessMsg(count($task_ids).' Task  set as Medium Priority');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}	
	public function set_normal_priority(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$task = $this->get_task($id);
            $active_date = wcrm_get_task_active_date($task);

            $data['task_id'] = $id;
            $data['task_date'] = $active_date;
            $data['priority']  = 'normal';
            $data['redirect'] = 0;

			$this->set_task_priority($data);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks set as Normal Priority');
		else setSuccessMsg(count($task_ids).' Task  set as Normal Priority');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}	
	public function set_task_priority($data = []){
		$priority = (gArrayItem($data,'priority') != '') ? gArrayItem($data,'priority') :  GET_Request('priority');
		$task_id = (gArrayItem($data,'task_id')  > 0) ? gArrayItem($data,'task_id') :  GET_Request('id');
		$task_date = (gArrayItem($data,'task_date') != '') ? gArrayItem($data,'task_date') :  GET_Request('task_date');



		if($priority == 'critical') $priority_num = 100;
		elseif($priority == 'high') $priority_num = 75;
		elseif($priority == 'medium') $priority_num = 50;
		else $priority_num = 0;

		global $wpdb;

		$task = $this->get_task($task_id);

		if(gArrayItem($task,'task_type') == 'recurring'){
			wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'priority', 'meta_value' => $priority_num]);
		}else{
			$wpdb->update('wcrm_tasks',['priority' => $priority_num, 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);
		}

		if(gArrayItem($task,'admin_id') > 0){
			$updated_details = 'Task priority updated to "'.$priority.'" ';
			$admin = get_user_by('ID',$task['admin_id']);
			wcrm_send_email('admin_task_details_updated',['receiver_email' => $admin->user_email, 'admin' => $admin, 'task' => $task, 'message' => POST_Request('message'), 'updated_details' => $updated_details]);
		}

		if(gArrayItem($data,'redirect') == 0){
		}else{
			setSuccessMsg('Task priority updated');
			wp_redirect(wcrm_admin_url('tasks/'));
			die();
		}
	}


	public function update_task_status($task_id = 0, $newstatus = ''){
		global $wpdb;
		$task = $this->get_task($task_id);

		//if($newstatus == 'pending') $newstatus = 'new';
		
		$dateresolved = ($newstatus == 'task_completed') ? date("Y-m-d H:i:s") : null;

		if(gArrayItem($task,'task_type') == 'recurring' && POST_Request('active_date') != ''){
			$wpdb->update('wcrm_tasks',['dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);	
			wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => POST_Request('active_date'), 'meta_key' => 'task_status', 'meta_value' => $newstatus]);
			//wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'dateresolved', 'meta_value' => $dateresolved]);
		}else{
			$newdata = ['status' => $newstatus, 'dateupdated' => date('Y-m-d H:i:s'), 'dateresolved' => $dateresolved];
			if($newstatus == 'task_completed') $newdata['is_read'] = 1;
			$wpdb->update('wcrm_tasks',$newdata,['ID' => $task_id]);	
		}		
	}



	###########################################################
	// SERVICES TYPES
	###########################################################

	public function get_services_types($filter = array()){
		global $wpdb;

		$where = " post_type = 'service-type' ";
		foreach($filter as $index => $value){
			if($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		
		$num_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM ".$wpdb->posts." WHERE ".$where." ",ARRAY_A),"num_rows");


		$services_types = [];
		if($num_rows > 0){

			$per_page 	= gArrayItem($filter,'per_page') > 0 ? gArrayItem($filter,'per_page') : 20;
			$pgnum 		= gArrayItem($filter,'pgnum') > 0 ? gArrayItem($filter,'pgnum') : 1;
			$offset = ($pgnum - 1) * $per_page;


			$services_types = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE ".$where." ORDER BY post_modified DESC LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
			for($i = 0; $i < count($services_types); $i++){
				$services_types[$i]['post_title'] = stripslashes($services_types[$i]['post_title']);
			}
		}

		return ['services_types' => $services_types, 'num_rows' => $num_rows];
	}

	public function save_services_types(){

		global $wpdb;

		$ids 		= POST_Request('id');

		foreach($ids as $id){
			$name 		= gArrayItem(POST_Request('name'),$id);
			$slug 		= str_replace(" ","-",trim(strtolower($name)));
			$duration 	= intval(gArrayItem(POST_Request('duration'),$id));
			$task_type 	= gArrayItem(POST_Request('task_type'),$id);
			if(intval($id) == 0){
				if(trim($name) != ''){
					$wpdb->insert($wpdb->posts,['post_title' => $name, 'post_name' => $slug, 'post_type' => 'service-type', 'post_status' => 'publish']);	
					$id = $wpdb->insert_id;
				}
				
			}else{
				$wpdb->update($wpdb->posts,['post_title' => $name, 'post_name' => $slug],['ID' => $id]);
			}
			if($id > 0){
				update_post_meta($id,'completion_duration',$duration);
				update_post_meta($id,'task_type',$task_type);
			}

		}

		update_option('wcrm-default_service_type',POST_Request('default_service_type'));

		setSuccessMsg('Services Types Updated.');
		wp_redirect(wcrm_admin_url('settings/services_types'));

		die();

	}

	public function delete_service_type($id = 0){
		global $wpdb;

		$wpdb->delete($wpdb->posts,['ID' => $id]);

		setSuccessMsg('Service Type Deleted Successfully');
		wp_redirect(wcrm_admin_url('settings/services_types'));
		die();
	}


	###########################################################
	// ACTIVITY
	###########################################################

	public function get_activities($filter = array()){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 		= (gArrayItem($filter,'orderby') != '') ? $filter['orderby'] : 'dateadded';
		$order_by_pos 	= (gArrayItem($filter,'order') != '') ? $filter['order'] : 'ASC';

		$where = " 1 ";

		if(gArrayItem($filter,'task_id') > 0)  $where .= " AND task_id = ". $filter['task_id'];
		
		if(gArrayItem($filter,'srch') != ''){
			$where .= " AND ( details LIKE '%".$filter['srch']."%' ) ";
		}

		if(gArrayItem($filter,'parent_id') != ''){
			$where .= " AND parent_id = ". $filter['parent_id'];
		}else{
			$where .= " AND parent_id = 0";
		}
		if(gArrayItem($filter,'message_id') != ''){
			$where .= " AND message_id = '". $filter['message_id']."' ";
		}

		if(gArrayItem($filter,'task_date') != ''){
			$where .= " AND ( task_date = '".$filter['task_date']."' OR action = 'added' OR task_date IS NULL ) ";
		}

		$where .= " AND datearchived IS NULL";

		$total_activities = gArrayItem($wpdb->get_row("SELECT COUNT(ID) as total_activities FROM wcrm_tasks_activities WHERE ".$where, ARRAY_A),"total_activities");
		if($total_activities > 0){
			$activities = $wpdb->get_results("SELECT * FROM wcrm_tasks_activities WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos." LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);	
			//echo $wpdb->last_query;
		}else{
			$activities = [];
		}
		
		//echo print_r_pre($activities);
		return ['total_activities' => $total_activities, 'activities' => $activities];
	}

	public function get_activity($filter){
		global $wpdb;

		$activity = [];
		if(is_array($filter)){
			$filter['per_page'] = 1;
			if(gArrayItem($filter,'orderby') == '') $filter['orderby'] = 'DESC';
			$return = $this->get_activities($filter);
			$activities = gArrayItem($return,'activities');
			if(count($activities) > 0){
				$activity = $activities[0];
			}
		}else{
			$activity = $wpdb->get_row("SELECT * FROM wcrm_tasks_activities WHERE ID = ".$filter,ARRAY_A);
		}

		
		if(gArrayItem($activity,'ID') > 0){
			$activity['action'] = stripslashes($activity['action']);
			$activity['details'] = stripslashes($activity['details']);
		}

		return $activity;
	}


	public function edit_task_activity(){
		$activity_id = POST_Request('activity_id');

		$activity = $this->get_activity($activity_id);

		if(gArrayItem($activity,'ID') > 0){
			$action 	= gArrayItem($activity,'action');
			$task_id 	= gArrayItem($activity,'task_id');

		    $editable_actions    = ['updated_service_type',
		                    'updated_status',
		                    'updated_assignee',
		                    'updated_subject',
		                    'updated_date_to_complete',
		                    'updated_task_description',
		                    'updated_schedule_date',
		                    'updated_date_received',
		                   ];

			if(in_array($action,$editable_actions)){

				$task_date = gArrayItem($activity,'task_date');

				if($action == 'updated_service_type'){
					
				}


				$details 	= json_decode($activity['details'],true);
				$entries 	= gArrayItem($details,'entries');
				
				$last_entry = gArrayItem($entries,count($entries)-1);
				$old 		= gArrayItem($last_entry,'new');
				$comments 	= trim(POST_Request('comments'));

				array_push($entries,['date' => date("Y-m-d H:i:s"), 'old' => $old, 'new' => POST_Request('new_value'), 'comments' => $comments]);


				$details['entries'] 		= $entries;
				$activity['details'] 		= json_encode($details);
				$activity['activity_id'] 	= $activity_id;

				$this->save_task_activity($activity);

				setSuccessMsg('Task Activity Updated');
			}
			if(POST_Request('active_date')){
				$task_num = date("Ymd",POST_Request('active_date')).$task_id;
				$url = wcrm_admin_url('tasks/details').'?id='.$task_num;
			}else{
				$url = wcrm_get_task_detail_url($this->get_task($task_id));
			}
			wp_redirect($url);
		}else{
			setErrorMsg('Activity Not Found.');
		}
		die();
	}

	public function save_task_activity($data = []){


		global $wpdb;

		$activity_id 		= intval(gArrayItem($data,'ID'));
		$task_id 			= intval(gArrayItem($data,'task_id'));
		$action 			= gArrayItem($data,'action');
		$task_date 			= gArrayItem($data,'task_date');
		$message_id 		= gArrayItem($data,'message_id');
		$details 			= gArrayItem($data,'details');
		$admin_id 			= intval(gArrayItem($data,'admin_id'));
		$parent_id 			= intval(gArrayItem($data,'parent_id'));
		$email_sent 		= intval(gArrayItem($data,'email_sent'));

		if($task_date == '') $task_date = (POST_Request('active_date')) ? POST_Request('active_date') : null;

		$errors = [];

		if($task_id == 0){
			array_push($errors,'Invalid Task ID');
		}


	    $editable_actions    = ['updated_service_type',
	                    'updated_status',
	                    'updated_assignee',
	                    'updated_subject',
	                    'updated_date_to_complete',
	                    'updated_task_description',
	                    'updated_schedule_date',
	                    'updated_date_received',
	                    'updated_customer'
	                   ];

		if(in_array($action, $editable_actions) && $activity_id > 0){
			$activity = $this->get_activity($activity_id);
			if(gArrayItem($activity,'ID') > 0){
				$details_1 	= json_decode($details,true);
				$entries_1 	= gArrayItem($details_1,'entries');

				if(count($entries_1) > 0){

					$details_2 	= json_decode($activity['details'],true);
					$entries_2 	= gArrayItem($details_2,'entries');

					if(is_array($entries_2) && count($entries_2) > 0){
						$last_entry = gArrayItem($entries_2,count($entries_2)-1);
						$old 		= gArrayItem($last_entry,'new');

						$entries_1[0]['old'] = $old;
					}

					foreach($entries_1 as $entry){
						array_push($entries_2, $entry);
					}

					$details_2['entries'] = $entries_2;

					$details = wcrm_jsonEncode($details_2);

				}
			}
		}




		if(count($errors) == 0){

			$data = array(
			    'action'    	=> $action,
			    'task_id'		=> $task_id,
			    'parent_id'		=> $parent_id,
			    'task_date'		=> $task_date,
			    'admin_id' 	 	=> $admin_id,
			    'details'  		=> $details,
			    'email_sent'  	=> $email_sent,
			    'message_id'	=> $message_id,
			    'dateupdated'  	=> date("Y-m-d H:i:s")
			);

			if($activity_id > 0){

				$wpdb->update('wcrm_tasks_activities',$data,['ID' => $activity_id]);
			}else{
				$data['dateadded'] = date("Y-m-d H:i:s");
				$wpdb->insert('wcrm_tasks_activities',$data);
				$activity_id = $wpdb->insert_id;
			}

			$data['activity_id'] = $activity_id;

			$this->save_history($data);

		}


		$error_msg = '';
		foreach($errors as $error) $error_msg .= '<div>'.$error.'</div>';

		if(count($errors) > 0){
			return ['status' => 'error', 'message' => $error_msg];	
		}else{
			return ['status' => 'success', 'activity_id' => $activity_id];	
		}
	}

	public function get_last_activity($args = []){
		global $wpdb;

		$args['per_page'] = 1;
		$args['order'] = 'DESC';

		$return = $this->get_activities($args);
		$activities = gArrayItem($return,'activities');
		if(is_array($activities) && count($activities) > 0){
			return $activities[0];
		}else{
			return [];
		}
	}

	public function count_actions($task_id = 0){
		global $wpdb;



		$sql = "SELECT COUNT(*) as num_actions FROM wcrm_tasks_activities 
				WHERE task_id = ".$task_id." 
				AND (
					action = 'inspection_date_added' OR
					action = 'inspection_date_suggested' OR
					action = 'products_added' OR
					action = 'admin_comment' OR
					action = 'inspection_completed' OR
					action = 'uploaded_report' OR
					action = 'customer_comment'
				)
				";

		//echo $sql;
		return gArrayItem($wpdb->get_row($sql,ARRAY_A),'num_actions');
	}

	public function save_task_comment(){
		global $wpdb;

		$task_id = POST_Request('task_id');
		$task 	= $this->get_task($task_id);

		if(trim(POST_Request('comments')) != ''){

			if(gArrayItem($task,'ID') > 0){
				$activity_data = [];
				$parent_id  = POST_Request('parent_id');

				$send_assignee = POST_Request('send_assignee_email');

				if(is_array($send_assignee)){

					$customer = get_user_by('ID',gArrayItem($task,'user_id'));

					foreach($send_assignee as $admin_id){

						$admin = get_user_by('ID',$admin_id);
						if($admin){
							$cc_emails = [];
							if(POST_Request('send_cc_email')){
								$message = POST_Request('message');
								$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

							}

							$message = nl2br(POST_Request('comments'));
							wcrm_send_email('admin_content_added',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'task' => $task, 'message' => $message],$cc_emails);
							$this->update_task_status($task_id,'waiting-on-customer');

							$activity_data['email_sent'] = 1;

						}
					}
					setSuccessMsg('Content Added. Email sent.');	
				}else{
					setSuccessMsg('Content Added.');	
					$this->update_task_status($task_id,'comment-posted');
				}


				$activity_data['task_id'] 	= $task_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'admin_comment';	
				$activity_data['details'] 		= POST_Request('comments');
				$activity_data['parent_id'] 	= $parent_id;
			
				$this->save_task_activity($activity_data);
			}else{
				setErrorMsg('Invalid Task');
				wp_redirect(wcrm_admin_url('tasks'));
			}
		}else{
			setErrorMsg('Empty Comment');
		}

		wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));

		die();
	}
	public function save_task_email_reply(){
		global $wpdb;

		$task_id = POST_Request('task_id');
		$task 	= $this->get_task($task_id);

		if(trim(POST_Request('comments')) != ''){

			if(gArrayItem($task,'ID') > 0){
				$activity_data = [];
				$parent_id  = POST_Request('parent_id');

				if(POST_Request('send_email')){
					$customer = get_user_by('ID',gArrayItem($task,'user_id'));
					if($customer){
						$cc_emails = [];
						if(POST_Request('send_cc_email')){
							$message = POST_Request('message');
							$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

						}

						$message = nl2br(POST_Request('comments'));
						wcrm_send_email('customer_task_admin_commented',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $message],$cc_emails);
						$this->update_task_status($task_id,'waiting-on-customer');

						$activity_data['email_sent'] = 1;

					}
					setSuccessMsg('Email Reply Added. Email sent.');	
				}else{
					setSuccessMsg('Email Reply Added.');	
					$this->update_task_status($task_id,'comment-posted');
				}

 
				$activity_data['task_id'] 	= $task_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'admin_email_reply';	
				$activity_data['details'] 		= POST_Request('comments');
				$activity_data['parent_id'] 	= $parent_id;
			
				$this->save_task_activity($activity_data);
			}else{
				setErrorMsg('Invalid Task');
				wp_redirect(wcrm_admin_url('tasks'));
			}
		}else{
			setErrorMsg('Empty Comment');
		}

		wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));

		die();
	}

	public function update_activity_details($activity_id = 0, $details = []){
		global $wpdb;

		$wpdb->update('wcrm_tasks_activities',['details' => wcrm_jsonEncode($details,JSON_UNESCAPED_UNICODE), 'dateupdated' => date("Y-m-d H:i:s")],['ID' => $activity_id]);

	}

	##################################
		// HISTORY
	##################################

	public function get_history_entries($filter = array()){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 		= (gArrayItem($filter,'orderby') != '') ? $filter['orderby'] : 'dateadded';
		$order_by_pos 	= (gArrayItem($filter,'order') != '') ? $filter['order'] : 'ASC';

		$where = " 1 ";

		if(gArrayItem($filter,'task_id') > 0)  $where .= " AND task_id = ". $filter['task_id'];
		if(gArrayItem($filter,'activity_id') > 0)  $where .= " AND activity_id = ". $filter['activity_id'];
		
		if(gArrayItem($filter,'srch') != ''){
			$where .= " AND ( action LIKE '%".$filter['srch']."%' ) ";
		}

		if(gArrayItem($filter,'task_date') != ''){
			$where .= " AND ( task_date = '".$filter['task_date']."' OR action = 'added' OR task_date IS NULL ) ";
		}

		$total_history = gArrayItem($wpdb->get_row("SELECT COUNT(ID) as total_history FROM wcrm_task_history WHERE ".$where, ARRAY_A),"total_history");
		if($total_history > 0){
			$history_entries = $wpdb->get_results("SELECT * FROM wcrm_task_history WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos." LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);	
			//echo $wpdb->last_query;
		}else{
			$history_entries = [];
		}
		
		//echo print_r_pre($activities);
		return ['total_history' => $total_history, 'history_entries' => $history_entries];
	}

	public function save_history($data){
		global $wpdb;

		$data2  = [];
		$data2['task_id'] 		= gArrayItem($data,'task_id');
		$data2['activity_id'] 	= gArrayItem($data,'activity_id');
		$data2['admin_id'] 		= gArrayItem($data,'admin_id');
		$data2['action'] 		= gArrayItem($data,'action');
		$data2['task_date']	 	= gArrayItem($data,'task_date');
		$data2['dateadded'] 	= date("Y-m-d H:i:s");

		$wpdb->insert('wcrm_task_history',$data2);
		return $wpdb->insert_id;

	}


	##################################
		// INSPECTION DATES
	##################################


	public function get_inspections($filter = []){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 			= 'b.date';
		$order_by_pos 		= 'DESC';
		$where 				= "1 ";
		$join_inspections 	= false;


		if(intval(gArrayItem($filter,'admin_id')) > 0){
			$where .= " AND a.admin_id = ".$filter['admin_id']." ";
		}

		$week_start = date('Y-m-d',strtotime('last Sunday'));
		$week_end 	= date('Y-m-d', strtotime('sunday this week'));
		$today 		= date('Y-m-d');

		if(is_array(gArrayItem($filter,'status'))){
			$escaped_statuses = array_map(fn($status) => "'" . addslashes($status) . "'", $filter['status']);
			$status_list = implode(',', $escaped_statuses);
			$where .= " AND b.status IN ($status_list)";
		}



		$total_inspections = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_inspections FROM wcrm_tasks_inspections b LEFT JOIN wcrm_tasks a ON b.task_id = a.ID  WHERE ".$where,ARRAY_A),'total_inspections');
		//echo '<br>'.$wpdb->last_query;
		$inspections = [];
		if(gArrayItem($filter,'total_only') != 1 && $total_inspections > 0){
			$inspections = $wpdb->get_results("SELECT * FROM wcrm_tasks_inspections b LEFT JOIN wcrm_tasks a ON b.task_id = a.ID WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos."  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}

		return ['total_inspections' => $total_inspections, 'inspections' => $inspections];
	}


	public function get_inspection_data_by_id($id = 0){
		global $wpdb;
		return $wpdb->get_row("SELECT * FROM wcrm_tasks_inspections WHERE ID = ".$id, ARRAY_A);
	}

	public function get_inspection_data($task = [], $task_date = ''){
		global $wpdb;

		if(is_array($task)) $task_id = gArrayItem($task,'ID');
		else $task_id = intval($task);

		$where = '';

		if($task_date != '') $where .= " AND task_date = '".$task_date."' ";

		$inspection_data = $wpdb->get_results("SELECT * FROM wcrm_tasks_inspections WHERE task_id = ".$task_id." ".$where." ORDER BY date ASC ", ARRAY_A);
		/*
        $inspection_data = json_decode(gArrayItem($task,'inspection_data'),true);
        if(!is_array($inspection_data)) $inspection_data = [];
        if(count($inspection_data) > 0){
            usort($inspection_data, function ($a, $b) {
                return strtotime($a['date']) <=> strtotime($b['date']);
            });
		}
		*/		

		return $inspection_data;
	}

	public function update_inspection_data($task_id, $new_data){
		global $wpdb;

		foreach($new_data as $nd){

			$d = [];
			$d['date'] 			= date("Y-m-d H:i:s",strtotime(gArrayItem($nd,'date')));
			$d['activity_id'] 	= gArrayItem($nd,'activity_id');
			$d['task_id'] 		= $task_id;
			$d['status'] 		= gArrayItem($nd,'status');
			$d['checklist'] 	= json_encode(gArrayItem($nd,'checklist'));

			if(gArrayItem($nd,'task_date') != '') $d['task_date'] = $nd['task_date'];


			if(gArrayItem($nd,'ID') > 0){
				$found = true;

				$wpdb->update('wcrm_tasks_inspections',$d,['ID' => $nd['ID']]);
			}else{
				$wpdb->insert('wcrm_tasks_inspections',$d);
			}


		}
	}


	public function suggest_task_inspection(){
		global $wpdb;

		$task_id = POST_Request('task_id');

		$task = $this->get_task($task_id);

		if(gArrayItem($task,'ID') > 0){

			$new_status = 'inspection_date_suggested';
			$customer 	= get_user_by('ID',gArrayItem($task,'user_id'));
			$dates 		= POST_Request('inspection_date');
			$times 		= POST_Request('inspection_time');
			$checklist 	= POST_Request('checklist');
			$checklist2 = [];

			if(is_array($checklist)){
				foreach($checklist as $chk){
					if(trim($chk) != '') array_push($checklist2, trim($chk));
				}
			}

			$dates2 = [];
	        for($i = 0; $i < count($dates); $i++){
	        	array_push($dates2,$dates[$i].' '.$times[$i]);
	        }

			$activity_data 					= [];
			$activity_data['task_id'] 		= $task_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= $new_status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['inspection_dates' => $dates2, 'checklist' => $checklist2, 'comments' => POST_Request('comments')]);
			$activity_data['email_sent'] 	= 1;
			$activity_data['parent_id'] 	= intval(POST_Request('parent_id'));
		
			$result = $this->save_task_activity($activity_data);

			$activity_id = gArrayItem($result,'activity_id');
			if($activity_id > 0){
				$activity_data['activity_id'] = $activity_id;
				if(is_array($dates) && count($dates) > 0){
			        $inspection_data = $this->get_inspection_data($task);

			        for($i = 0; $i < count($dates); $i++){
			        	array_push($inspection_data,['activity_id' => $activity_id, 'date' => $dates[$i].' '.$times[$i], 'task_date' => POST_Request('active_date'), 'status' => 'pending-approval', 'checklist' => $checklist2]);
			        }			        
				}

				$this->update_inspection_data($task_id, $inspection_data);
				$this->update_task_status($task_id,$new_status);

				if($customer){
					$message = nl2br(POST_Request('comments'));
					if(POST_Request('send_cc_email')){
						$message = POST_Request('message');
						$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

					}

					wcrm_send_email('customer_task_inspection_date_suggested',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'task_activity' => $activity_data, 'message' => $message],$cc_emails);
				}
			}



			setSuccessMsg('Suggested inspection date.');	
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
		}else{
			setErrorMsg('Invalid Task');
			wp_redirect(wcrm_admin_url('tasks'));
		}

 
		die();
	}

	public function add_task_inspection(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$task 		= $this->get_task($task_id);
		$activity_id 	= 0;

		if(gArrayItem($task,'ID') > 0){

			$new_status = 'inspection_date_added';
			$customer 	= get_user_by('ID',gArrayItem($task,'user_id'));
			$dates 		= POST_Request('inspection_date');
			$times 		= POST_Request('inspection_time');
			$checklist 	= POST_Request('checklist');
			$checklist2 = [];

			if(is_array($checklist)){
				foreach($checklist as $chk){
					if(trim($chk) != '') array_push($checklist2, trim($chk));
				}
			}

			$dates2 = [];
	        for($i = 0; $i < count($dates); $i++){
	        	array_push($dates2,$dates[$i].' '.$times[$i]);
	        }

			$activity_data 					= [];
			$activity_data['task_id'] 		= $task_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= $new_status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['inspection_dates' => $dates2, 'checklist' => $checklist2, 'comments' => POST_Request('comments')]);
			$activity_data['email_sent'] 	= intval(POST_Request('send_email'));
			$activity_data['parent_id'] 	= intval(POST_Request('parent_id'));
		
			$result = $this->save_task_activity($activity_data);

			$activity_id = gArrayItem($result,'activity_id');
			if($activity_id > 0){
				$activity_data['activity_id'] = $activity_id;
				if(is_array($dates) && count($dates) > 0){
			        $inspection_data = $this->get_inspection_data($task);

			        for($i = 0; $i < count($dates); $i++){

						$date1  = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i', $dates[$i].' '.$times[$i]);
						if($date1){
					
			        		array_push($inspection_data,['activity_id' => $activity_id, 'date' => $date1->format('Y-m-d H:i:s'), 'task_date' => POST_Request('active_date'), 'status' => 'added', 'checklist' => $checklist2]);
			        	}
			        }
				}


				$this->update_inspection_data($task_id, $inspection_data);
				$this->update_task_status($task_id,$new_status);

				if($customer && $activity_data['email_sent'] == 1){
					$message = nl2br(POST_Request('comments'));

					if(POST_Request('send_cc_email')){
						$message = POST_Request('message');
						$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

					}
					if(!wcrm_is_localhost()){
						wcrm_send_email('customer_task_inspection_date_added',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'task_activity' => $activity_data, 'message' => $message],$cc_emails);
					}
				}
			}

		}
 	
 		return $activity_id;
	}

	public function agree_inspection_date($task_id){
		global $wpdb;

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){
			wcrm_generate_custom_page('task-inspection-date-approval');			
			$url = get_bloginfo('url').'/task-inspection-date-approval/?task='.$task_id;
			$url .= (GET_Request('activity') > 0) ? '&activity='.GET_Request('activity') : '';
			wp_redirect($url);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}

	public function reply_task_products_request($task_id){
		global $wpdb;

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){
			wcrm_generate_custom_page('task-products-requested-approval');			
			$url = get_bloginfo('url').'/task-products-requested-approval/?task='.$task_id;
			$url .= (GET_Request('activity') > 0) ? '&activity='.GET_Request('activity') : '';
			wp_redirect($url);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}


	public function task_inspection_date_approval(){
		global $wpdb;

		$dates 			= POST_Request('date');
		$task_id 	= POST_Request('task_id');
		$activity_id 	= POST_Request('activity_id');
		$comments 		= POST_Request('comments');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){

	        $inspection_data = $this->get_inspection_data($task);

			$a_data = [];
			for($i = 0; $i < count($inspection_data); $i++){
				foreach($dates as $index => $value){
					if(strtotime(gArrayItem($inspection_data[$i],'date')) == $index){
						if($activity_id > 0){
							if($activity_id == gArrayItem($inspection_data[$i],'activity_id')){
								$inspection_data[$i]['status'] = $value;
								array_push($a_data,['date' => gArrayItem($inspection_data[$i],'date'), 'status' => $value]);
							}
						}else{
							$inspection_data[$i]['status'] = $value;
							array_push($a_data,['date' => gArrayItem($inspection_data[$i],'date'), 'status' => $value]);
						}
					} 
				}
			}

			$this->update_inspection_data($task_id, $inspection_data);
			$this->update_task_status($task_id,'inspection_date_replied');
			$wpdb->update('wcrm_tasks',['is_read' => 0],['ID' => $task_id]);

			if($activity_id > 0){
				$activity = $this->get_activity($activity_id);
				$parent_id = intval(gArrayItem($activity,'parent_id'));
			}else{
				$last_activity = $this->get_last_activity(['task_id' => $task_id, 'action' => 'inspection_date_suggested']);
				$parent_id = intval(gArrayItem($last_activity,'parent_id')); // get parent of last inspection date suggested
			}

			$activity_data['task_id'] = $task_id;
			$activity_data['action'] = 'inspection_date_replied';	
			$activity_data['details'] = wcrm_jsonEncode(['comments' => $comments, 'a_data' => $a_data]);
			$activity_data['parent_id'] = $parent_id;
		

			$this->save_task_activity($activity_data);


			$admin = get_user_by('ID',$task['admin_id']);
			if($admin != null){
				$customer = get_user_by('ID',$task['user_id']);
				wcrm_send_email('admin_task_inspection_date_replied',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'task' => $task, 'message' => $comments]);	
			}		

			wcrm_generate_custom_page('task-inspection-date-replied');			
			wp_redirect(get_bloginfo('url').'/task-inspection-date-replied/?task='.$task_id);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}

	public function manually_approve_task_inspection(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$comments 		= POST_Request('comments');
		$inspection_id 	= POST_Request('inspection_id');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_tasks_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){


        		$wpdb->update('wcrm_tasks_inspections',['status' => 'approved_admin'],['ID' => $inspection_id]);

        		$activity_id 		= gArrayItem($inspection,'activity_id');
        		$inspection_date 	= $inspection['date'];
	            if($inspection_date != ''){

					$this->update_task_status($task_id,'updated');

					$parent = $activity_id;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}


					$activity_data['task_id'] 	= $task_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_date_approved_admin';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'date' => $inspection_date]);
					$activity_data['parent_id'] 	= $parent_id;
				
					$this->save_task_activity($activity_data);


	            	setSuccessMsg('Inspection date manually approved');
					wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
					die();
	            }
	        }
	        setErrorMsg('Date not found');

		}
	    setErrorMsg('Invalid Task #');

		wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
		die();
	}

	public function complete_task_inspection(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$comments 		= POST_Request('comments');
		$inspection_id 	= POST_Request('inspection_id');
		$checklist 		= POST_Request('completed_checklist');
		$checklist2 		= [];

		if(is_array($checklist)){
			foreach($checklist as $chk){
				if(trim($chk) != '') array_push($checklist2, $chk);
			}
		}


		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_tasks_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){

        		$wpdb->update('wcrm_tasks_inspections',['status' => 'completed', 'checklist' => json_encode($checklist2)],['ID' => $inspection_id]);

        		$activity_id 		= gArrayItem($inspection,'activity_id');
        		$inspection_date 	= $inspection['date'];
	            if($inspection_date != ''){

					$this->update_task_status($task_id,'updated');
					//$this->sync_task_inspection_with_tasks($task_id);

					$parent = $activity_id;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}

					$activity_data['task_id'] 	= $task_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_completed';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'date' => $inspection_date, 'checklist' => $checklist2]);
					$activity_data['parent_id'] 	= $parent_id;

					if(POST_Request('send_email')){
						$customer = get_user_by('ID',gArrayItem($task,'user_id'));
						if($customer){
							$activity_data['email_sent'] 	= 1;
						}
					}
				
					$this->save_task_activity($activity_data);

					if(gArrayItem($activity_data,'email_sent') == 1){
						wcrm_send_email('customer_task_inspection_completed',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments, 'inspection_date' => $inspection_date]);
					}

	            	setSuccessMsg('Inspection date completed');
					wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
					die();
	            }
	        }
	        setErrorMsg('Date not found');

		}
	    setErrorMsg('Invalid Task #');

		wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
		die();
	}

	public function upload_task_report(){
		global $wpdb;

		$task_id = POST_Request('task_id');
		$comments 	= POST_Request('comments');
		$parent_id 	= POST_Request('parent_id');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){

			$report_file = 0;
			if ( isset($_FILES['report']) && !empty($_FILES['report']['name']) ) {


				$upload_dir = wp_upload_dir();
				$path 		= gArrayItem($upload_dir,'path').'/wcrm/';

				if (!file_exists($path)) {
					mkdir($path, 0755, true);
				}


				$filename = wcrm_file_upload('report',$path,true);

				$report_file = gArrayItem($upload_dir,'url').'/wcrm/'.$filename;
		    }		

		    if($report_file != ''){

				$this->update_task_status($task_id,'uploaded_report');

				if($activity_id > 0){
					$activity 	= $this->get_activity($activity_id);
					$parent_id 	= intval(gArrayItem($activity,'parent_id'));
				}


				$activity_data['task_id'] 	= $task_id;
				$activity_data['admin_id']		= get_current_user_id();
				$activity_data['action'] 		= 'uploaded_report';	
				$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'report_file' => $report_file]);
				$activity_data['parent_id'] 	= $parent_id;

				$this->save_task_activity($activity_data);

            	setSuccessMsg('Report uploaded');
				wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
				die();
	        }
	        setErrorMsg('Invalid file');

		}
	    setErrorMsg('Invalid Task #');

		wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
		die();
	}

	public function delete_task_inspection(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$inspection_id 	= POST_Request('inspection_id');
		$comments 		= POST_Request('comments');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_tasks_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){

	        	$wpdb->delete('wcrm_tasks_inspections',['ID' => $inspection_id]);
	        	if(gArrayItem($inspection,'task_id') > 0){ // DELETE ACTIVITY
	        		$wpdb->delete('wcrm_tasks',['ID' => $inspection['task_id']]);
	        		$wpdb->delete('wcrm_tasks_activities',['task_id' => $inspection['task_id']]);
	        		$wpdb->delete('wcrm_tasks_meta',['task_id' => $inspection['task_id']]);
	        	}

        		$activity_id 		= gArrayItem($inspection,'activity_id');
        		$inspection_date 	= $inspection['date'];
	            if($inspection_date != ''){

					$this->update_task_status($task_id,'updated');

					$parent = $activity_id;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}

					$activity_data 					= [];
					$activity_data['task_id'] 	= $task_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_date_deleted';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'date' => $inspection_date]);
					$activity_data['parent_id'] 	= $parent_id;
				
					if(POST_Request('send_email')){
						$customer = get_user_by('ID',gArrayItem($task,'user_id'));
						if($customer){
							$activity_data['email_sent'] 	= 1;
						}
					}

					$this->save_task_activity($activity_data);

					if(gArrayItem($activity_data,'email_sent') == 1){
						wcrm_send_email('customer_task_inspection_date_deleted',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments, 'inspection_date' => $inspection_date]);
					}



	            	setSuccessMsg('Inspection date deleted');
					wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
					die();
	            }
	        }
	        setErrorMsg('Date not found');

		}
	    setErrorMsg('Invalid Task #');

		wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
		die();
	}

	public function edit_task_inspection($redirect = true){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$inspection_id 	= POST_Request('inspection_id');
		$comments 		= POST_Request('comments');
		$new_date 		= POST_Request('inspection_date');
		$new_time 		= POST_Request('inspection_time');
		$checklist 		= POST_Request('checklist');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0 && $new_date != '' && $new_time != ''){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_tasks_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){

				$date1  = DateTime::createFromFormat(get_date_format_map(get_wcrm_date_format()).' H:i', $new_date.' '.$new_time);
				if($date1){
					$inspection_date = $date1->format("Y-m-d H:i:s");
		        	$newdata = ['date' => $inspection_date];


	        		if(is_array($checklist) && count($checklist) > 0) $newdata['checklist'] = json_encode($checklist);

	        		$wpdb->update('wcrm_tasks_inspections',$newdata,['ID' => $inspection_id]);

	        		$activity_id 			= gArrayItem($inspection,'activity_id');
			        //$inspection_date 		= $new_date.' '.$new_time;
		            $inspection_date_old 	= gArrayItem($inspection,'date');

		            if($inspection_date != ''){

						$this->update_task_status($task_id,'updated');
						//$this->sync_task_inspection_with_tasks($task_id);

						$parent_id = 0;
						if($activity_id > 0){
							$activity 	= $this->get_activity($activity_id);
							$parent_id 	= intval(gArrayItem($activity,'parent_id'));
						}

						$activity_data 					= [];
						$activity_data['task_id'] 	= $task_id;
						$activity_data['admin_id'] 		= get_current_user_id();
						$activity_data['action'] 		= 'inspection_date_updated';	
						$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'old_date' => $inspection_date_old, 'new_date' => $inspection_date]);
						$activity_data['parent_id'] 	= $parent_id;

					
						if(POST_Request('send_email')){
							$customer = get_user_by('ID',gArrayItem($task,'user_id'));
							if($customer){
								$activity_data['email_sent'] 	= 1;
							}
						}

						$this->save_task_activity($activity_data);

						if(gArrayItem($activity_data,'email_sent') == 1){
							wcrm_send_email('customer_task_inspection_date_updated',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments, 'inspection_date' => $inspection_date,  'old_inspection_date' => $inspection_date_old]);
						}


						if($redirect){
			            	setSuccessMsg('Inspection date updated');
							wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
							die();
						}
		            }
		        }else{
		        	setErrorMsg("Invalid Date");
		        }
	        }
	        setErrorMsg('Date not found');

		}

		if($redirect){
		    setErrorMsg('Invalid Task #');
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
			die();
		}
	}


	public function task_request_products(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$comments 		= POST_Request('comments');
		$prodId 		= POST_Request('prodId');
		$prodName 		= POST_Request('prodName');
		$prodQty 		= POST_Request('prodQty');
		$prodPrice 		= POST_Request('prodPrice');
		$notification 	= POST_Request('notification');
		$parent_id 		= POST_Request('parent_id');

		if($notification == 'ask_approval'){
			$status 	= 'products_requested';
			$msg 		= 'Task Product(s) Requested';
			$email_sent = 1;
		}else{
			$status 	= 'products_added';
			$msg 		= 'Task Product(s) Added';
			$email_sent = ($notification == 'notify_only') ? 1 : 0;
		}

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){


			$this->update_task_status($task_id,$status);

			$activity_data['task_id'] 	= $task_id;
			$activity_data['action'] 		= $status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments]);
			$activity_data['email_sent'] 	= $email_sent;
			$activity_data['status'] 		= 'pending';
			$activity_data['parent_id'] 	= intval($parent_id);
		
			$return = $this->save_task_activity($activity_data);

			$activity_id = gArrayItem($return,'activity_id');

			if($activity_id > 0){
				if(is_array($prodId)){
					for($i = 0; $i < count($prodId); $i++){
						$prodData = [
									'task_id' => $task['ID'], 
									'activity_id' => $activity_id,  
									'product_id' => $prodId[$i], 
									'product_name' => gArrayItem($prodName,$i), 
									'qty' => gArrayItem($prodQty,$i), 
									'price' => gArrayItem($prodPrice,$i),
									'status' => ($notification == 'ask_approval') ? 'pending-approval' : 'added'
									];
						$wpdb->insert('wcrm_tasks_products',$prodData);
					}
				}
			}

			if($notification == 'ask_approval' || $notification == 'notify_only'){
				$activity_data['activity_id'] = $activity_id;

				if($notification == 'ask_approval') $template = 'customer_task_products_requested';
				else $template = 'customer_task_products_added';

				$customer = get_user_by('ID',gArrayItem($task,'user_id'));
				$task['task_activity'] = $activity_data;


				if($customer){
					wcrm_send_email($template,['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments]);
				}


			}


			setSuccessMsg($msg);
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));

		}
	
	}

	public function task_products_request_approval(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$activity_id 	= POST_Request('activity_id');
		$comments 		= POST_Request('comments');
		$reply_status	= POST_Request('reply_status');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){

			$this->update_task_status($task_id,'product_request_replied');

			$activity = $this->get_activity($activity_id);
			if($activity){
				$wpdb->update('wcrm_tasks_products',['status' => $reply_status],['task_id' => $task_id, 'activity_id' => $activity_id]);
			}


			$activity_data['task_id'] 	= $task_id;
			$activity_data['action'] 		= 'product_request_'.$reply_status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'reply_status' => $reply_status]);
			$activity_data['email_sent'] 	= 0;
			$activity_data['parent_id'] 	= $activity_id;
		
			$this->save_task_activity($activity_data);


			$admin = get_user_by('ID',$task['admin_id']);
			if($admin != null){
				$customer = get_user_by('ID',$task['user_id']);
				wcrm_send_email('admin_task_product_requested_replied',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'task' => $task, 'message' => $comments, 'reply_status' => $reply_status]);	
			}		

			wcrm_generate_custom_page('task-products-requested-'.$reply_status);			
			wp_redirect(get_bloginfo('url').'/task-products-requested-'.$reply_status.'/?task='.$task_id);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}

	public function create_order_from_task(){
		global $wpdb;

		$task_id 	= POST_Request('task_id');
		$comments 		= POST_Request('comments');
		$activity_id 	= POST_Request('activity_id');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0){


		 	$orderdata = array(
		        'post_title'    => 'Task #'.wcrm_get_task_number($task)." Order",
		        'post_content'  => '',
		        'post_status'   => 'pending', // or 'draft' for unpublished
		        'post_author'   => get_current_user_id(),         // User ID of the author
		        'post_type' 	=> 'wcrm_orders'
		    );

		    $order_id = wp_insert_post($orderdata,true);

			if($order_id > 0){
				$this->update_task_status($task_id,'order_created');

			    $activity 	= $this->get_activity($activity_id);
			    $details 	= json_decode(gArrayItem($activity,'details'),true);
			    $prods 		= gArrayItem($details,'products');

			    if(!is_array($prods)) $prods = [];

			    update_post_meta($order_id,'task_id',$task_id);
			    update_post_meta($order_id,'products',wcrm_jsonEncode($prods));

			    $activity_data 					= [];
				$activity_data['task_id'] 	= $task_id;
				$activity_data['action'] 		= 'order_created';	
				$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'order_id' => $order_id]);
				$activity_data['parent_id'] 	= $activity_id;
			
				if(POST_Request('send_email')){
					$customer = get_user_by('ID',gArrayItem($task,'user_id'));
					if($customer){
						$activity_data['email_sent'] = 1;
					}
					$task['activity_data'] = $activity_data;
				}

				$this->save_task_activity($activity_data);
				
				if(gArrayItem($activity_data,'email_sent') == 1){
					if(POST_Request('send_cc_email')){
						$message = POST_Request('message');
						$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

					}
					wcrm_send_email('customer_task_order_created',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments],$cc_emails);
				}

				setSuccessMsg('Task Products Order Created.');
			}
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));

		}
		die();
	}

	public function complete_task(){
		global $wpdb;

		$task_id 		= POST_Request('task_id');
		$comments 		= POST_Request('comments');
		$activity_id 	= POST_Request('activity_id');
		$task_date 		= POST_Request('active_date');

		$task = $this->get_task($task_id);
		if(gArrayItem($task,'ID') > 0 && gArrayItem($task,'status') != 'task_completed'){


			//$this->update_task_status($task_id,'task_completed');


			$new_dateresolve_date 	= POST_Request('dateresolve_date');
			$new_dateresolve_hour 	= POST_Request('dateresolve_time_hr');
			$new_dateresolve_min	= POST_Request('dateresolve_time_min');
			$new_dateresolve 	= date("Y-m-d H:i:s",strtotime($new_dateresolve_date.' '.$new_dateresolve_hour.':'.$new_dateresolve_min.':00'));

			if(gArrayItem($task,'task_type') == 'recurring'){
				wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'dateresolved', 'meta_value' => $new_dateresolve]);
				wcrm_save_task_meta(['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'task_status', 'meta_value' => 'task_completed']);
			}else{
				$wpdb->update('wcrm_tasks',['is_read' => 1,'status' => 'task_completed', 'dateresolved' => $new_dateresolve],['ID' => $task_id]);
			}

			$activity_data['task_id'] 	= $task_id;
			$activity_data['action'] 	= 'task_completed';	
			$activity_data['details'] 	= wcrm_jsonEncode(['date_resolved' => $new_dateresolve,'comments' => $comments]);

			if(POST_Request('send_email')){
				$customer = get_user_by('ID',gArrayItem($task,'user_id'));
				if($customer){
					$activity_data['email_sent'] = 1;
				}
				$task['activity_data'] = $activity_data;
			}

			$this->save_task_activity($activity_data);
			
			if(gArrayItem($activity_data,'email_sent') == 1){
				if(POST_Request('send_cc_email')){
					$message = POST_Request('message');
					$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

				}
				if(POST_Request('send_email') == 1){
					wcrm_send_email('customer_task_completed',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments],$cc_emails);
				}
			}

			setSuccessMsg('Task Completed.');
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));

		}
		die();
	}

	public function restore_tasks(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$this->restore_task($id,false);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks restored');
		else setSuccessMsg(count($task_ids).' Task restored');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}

	public function complete_tasks(){
		global $wpdb;

		$task_ids		= POST_Request('task_ids');
		$comments 		= POST_Request('comments');
		//$task_date 		= POST_Request('active_date');


		if($task_ids != ''){
			$task_ids2 = explode(",",$task_ids);
			foreach($task_ids2 as $task_id){

				$task = $this->get_task($task_id);

				$task_date = date("Y-m-d",strtotime(wcrm_get_task_active_date($task,false)));
				$_POST['active_date'] = $task_date;


				if(gArrayItem($task,'ID') > 0){

					//$this->update_task_status($task_id,'task_completed');


					$new_dateresolve_date 	= POST_Request('dateresolve_date');
					$new_dateresolve_hour 	= POST_Request('dateresolve_time_hr');
					$new_dateresolve_min	= POST_Request('dateresolve_time_min');
					$new_dateresolve 	= date("Y-m-d H:i:s",strtotime($new_dateresolve_date.' '.$new_dateresolve_hour.':'.$new_dateresolve_min.':00'));

					if(gArrayItem($task,'task_type') == 'recurring'){
						$data = ['task_id' => $task_id, 'task_date' => $task_date, 'meta_key' => 'dateresolved', 'meta_value' => $new_dateresolve];
						wcrm_save_task_meta($data);
						$data = ['task_id' => $task_id,'task_date' => $task_date, 'task_status' => 'task_completed', 'meta_key' => 'task_status', 'meta_value' => 'task_completed'];
						wcrm_save_task_meta($data);
					}else{
						$wpdb->update('wcrm_tasks',['status' => 'task_completed', 'dateresolved' => $new_dateresolve],['ID' => $task_id]);
					}

					$activity_data['task_id'] 	= $task_id;
					$activity_data['action'] 	= 'task_completed';	
					$activity_data['details'] 	= wcrm_jsonEncode(['date_resolved' => wcrm_date_format($new_dateresolve),'comments' => $comments]);

					if(POST_Request('send_email')){
						$customer = get_user_by('ID',gArrayItem($task,'user_id'));
						if($customer){
							$activity_data['email_sent'] = 1;
						}
						$task['activity_data'] = $activity_data;
					}

					$this->save_task_activity($activity_data);
					
					if(gArrayItem($activity_data,'email_sent') == 1){
						if(POST_Request('send_cc_email')){
							$message = POST_Request('message');
							$cc_emails = array_map('trim', explode(',', POST_Request('cc_emails')));

						}
						if(POST_Request('send_email') == 1){
							wcrm_send_email('customer_task_completed',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $comments],$cc_emails);
						}
					}

				}

			}

			setSuccessMsg('Selected Task(s) Completed.');
			wp_redirect(wcrm_admin_url('tasks'));

			die();
		}


	}


	public function delete_selected_task(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$this->archive_task($id,false);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks deleted and archived');
		else setSuccessMsg(count($task_ids).' Task deleted');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}
	public function force_delete_selected_task(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$this->force_delete_task($id,false);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks permanently deleted');
		else setSuccessMsg(count($task_ids).' Task permanently deleted');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}	
	public function mark_tasks_read(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$this->mark_read($id);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks marked as read');
		else setSuccessMsg(count($task_ids).' Task marked as read');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}
	public function mark_tasks_unread(){
		global $wpdb;
		$task_ids = POST_Request('task_id');
		foreach($task_ids as $id){
			$this->mark_unread($id);
		}
		//die(count($inbox_ids).' Inbox Items Marked as read');
		if(count($task_ids) > 1) setSuccessMsg(count($task_ids).' Tasks marked as unread');
		else setSuccessMsg(count($task_ids).' Task marked as unread');

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}
	public function change_tasks_assignee(){

		global $wpdb,$wcrm_admins;

		$wcrm_admins = get_transient('wcrm_admins');

		$task_ids = POST_Request('task_id');
		$new_admin_ids = POST_Request('new_admin_id');

		$success_msg = '';
		$logged_user_id = get_current_user_id();
		if(is_array($new_admin_ids) && count($new_admin_ids) > 0){
			foreach($task_ids as $task_id){
				$task = $this->get_task($task_id);
				
	            $active_date = wcrm_get_task_active_date($task);
	            $task_number = wcrm_get_task_number($task,$active_date);
	            $old_admin_ids = wcrm_get_task_admin_ids($task,$active_date);

				if($task_type == 'recurring'){
					$wpdb->update('wcrm_tasks_meta',['task_value' => json_encode(POST_Request('new_admin_id'))],['task_id' => $task_id, 'meta_key' => 'admin_ids']);
					$wpdb->update('wcrm_tasks',['dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);	
				}else{
					$wpdb->update('wcrm_tasks',['admin_ids' => json_encode($new_admin_ids), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $task_id]);
				}



				$details = [];
				$details['entries'] 		= [['date' => date('Y-m-d H:i:s'), 
												'old' => json_encode($old_admin_ids), 
												'new' => json_encode($new_admin_ids), 
												'updated_by' => $logged_user_id, 
												'comments' => POST_Request('comments')
											  ]];

				$activity_data = [];
				$activity_data['task_id'] 	= $task_id;
				$activity_data['admin_id'] 	= $logged_user_id;
				$activity_data['action'] 	= 'updated_assignee';	
				$activity_data['details'] 	= wcrm_jsonEncode($details);	

				$this->save_task_activity($activity_data);

				$admin = get_user_by('ID',POST_Request('new_admin_id'));

				$admins2 = [];
				$old_assignee_name = '';
				foreach($wcrm_admins as $admin){
					foreach($old_admin_ids as $old_admin_id){	
						if($admin['ID'] == $old_admin_id){
							if($old_assignee_name != '') $old_assignee_name .= ', ';
							$old_assignee_name .= (gArrayItem($admin,'firstname') != '') ? gArrayItem($admin,'firstname'):gArrayItem($admin,'user_email');
						}
					}
				}
				if($old_assignee_name == '') $old_assignee_name = 'None';

				$new_assignee_name = '';
				foreach($wcrm_admins as $admin){
					foreach($new_admin_ids as $new_admin_id){	
						if($admin['ID'] == $new_admin_id){
							$admins2[] = $admin;
							if($new_assignee_name != '') $new_assignee_name .= ', ';
							$new_assignee_name .= (gArrayItem($admin,'firstname') != '') ? gArrayItem($admin,'firstname'):gArrayItem($admin,'user_email');
						}
					}
				}
				if($new_assignee_name == '') $new_assignee_name = 'None';

				
				$success_msg .= '<div>Task #'.$task_number.' Assignee updated from "'.$old_assignee_name.'" to "'.$new_assignee_name.'"</div>';
				foreach($admins2 as $admin2){
					if(!wcrm_is_localhost()){
						wcrm_send_email('admin_task_details_updated',['receiver_email' => $admin2->user_email, 'admin' => $admin2, 'task' => $task, 'message' => POST_Request('message'), 'updated_details' => $success_msg]);
					}

				}



			}
			//die(count($inbox_ids).' Inbox Items Marked as read');
			setSuccessMsg($success_msg);
		}else{
			setErrorMsg('Please choose new assignee');
		}

		wp_redirect(wcrm_admin_url('tasks/list'));
		die();
	}
	public function restore_task($id = 0, $redirect = true){
		global $wpdb;

		$task = $this->get_task($id);
        $active_date = wcrm_get_task_active_date($task);
        $task_number = wcrm_get_task_number($task,$active_date);
		$created_from = gArrayItem($task,'created_from');

		if(strpos($created_from,'inbox-') !== false){
			$inbox_id = str_replace('inbox-','',$created_from);
			if($inbox_id > 0){
				wp_update_post(['ID' => $inbox_id, 'post_status' => 'publish']);					
			}	
		}

		$tasks_class = new wcrmTasks;

		// GET ACTIVITIES
	    $activities = $wpdb->get_results("SELECT ID FROM wcrm_tasks_activities WHERE task_id = ".$id, ARRAY_A);
	    foreach($activities as $activity){
	    	// GET EVENTS UNDER THE ACTIVITY (ADDED VIA INSPECTION)
	    	$tasks = $wpdb->get_results("SELECT * FROM wcrm_tasks_meta WHERE meta_key = 'task_activity_id' AND meta_value = ".$activity['ID'],ARRAY_A);
	    	foreach($tasks as $task){
	    		$tasks_class->restore_task($task['task_id'],false);
	    	}
	    }
	    

	    //$wpdb->delete('wcrm_tasks_activities',['task_id' => $id]);
	    $wpdb->update('wcrm_tasks',['status' => 'pending'],['ID' => $id]);

		if($redirect){
			setSuccessMsg('Task #'.$task_number.' has been restored');
			wp_redirect(wcrm_admin_url('tasks'));
			die();
		}
	}
	public function archive_task($id = 0, $redirect = true){
		global $wpdb;

		$task = $this->get_task($id);
        $active_date = wcrm_get_task_active_date($task);
        $task_number = wcrm_get_task_number($task,$active_date);
		$created_from = gArrayItem($task,'created_from');

		if(strpos($created_from,'inbox-') !== false){
			$inbox_id = str_replace('inbox-','',$created_from);
			if($inbox_id > 0){
				wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-deleted']);					
			}	
		}

		$tasks_class = new wcrmTasks;

		// GET ACTIVITIES
	    $activities = $wpdb->get_results("SELECT ID FROM wcrm_tasks_activities WHERE task_id = ".$id, ARRAY_A);
	    foreach($activities as $activity){
	    	// GET EVENTS UNDER THE ACTIVITY (ADDED VIA INSPECTION)
	    	$tasks = $wpdb->get_results("SELECT * FROM wcrm_tasks_meta WHERE meta_key = 'task_activity_id' AND meta_value = ".$activity['ID'],ARRAY_A);
	    	foreach($tasks as $task){
	    		$tasks_class->archive_task($task['task_id'],false);
	    	}
	    }
	    

	    //$wpdb->delete('wcrm_tasks_activities',['task_id' => $id]);
	    $wpdb->update('wcrm_tasks',['status' => 'archived'],['ID' => $id]);

		if($redirect){
			setSuccessMsg('Task #'.$task_number.' has been moved to archived');
			wp_redirect(wcrm_admin_url('tasks'));
			die();
		}
	}
	public function force_delete_task($id = 0, $redirect = true){
		global $wpdb;

		$task = $this->get_task($id);
		$created_from = gArrayItem($task,'created_from');

		if(strpos($created_from,'inbox-') !== false){
			$inbox_id = str_replace('inbox-','',$created_from);
			if($inbox_id > 0){
				wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-deleted']);					
			}	
		}



	    $wpdb->delete('wcrm_tasks_activities',['task_id' => $id]);
	    $wpdb->delete('wcrm_tasks',['ID' => $id]);

		if($redirect){
			setSuccessMsg('Task Permanently Deleted Successfully');
			wp_redirect(wcrm_admin_url('tasks'));
			die();
		}
	}

	public function archive_task_activity($id = 0, $redirect = true){
		global $wpdb;

		$activity = $this->get_activity($id);

		$wpdb->update('wcrm_tasks_activities',['datearchived' => date("Y-m-d H:i:s")],['ID' => $id]);
	    //$wpdb->delete('wcrm_tasks_activities',['ID' => $id]);
	    if($redirect){
			setSuccessMsg('Task Activity Deleted');
			$task_id = $activity['task_id'];
			wp_redirect(wcrm_get_task_detail_url($this->get_task($task_id)));
			die();
		}
	}



##########################################
# IMAGES
##########################################

	public function upload_image(){
		global $wpdb;

		$task_id = GET_Request('id');
		$task = $this->get_task($task_id);

		if(gArrayItem($task,'ID') > 0){


			$images = wcrm_get_task_images($task);

			$image = gArrayItem($_FILES,'file');
			if(gArrayItem($image,'tmp_name') !== ''){

				$upload = wp_handle_upload( 
					$_FILES[ 'file' ], 
					array( 'test_form' => false ) 
				);

				if(empty( $upload[ 'error' ] ) ) {

					// it is time to add our uploaded image into WordPress media library
					$attachment_id = wp_insert_attachment(
						array(
							'guid'           => $upload[ 'url' ],
							'post_mime_type' => $upload[ 'type' ],
							'post_title'     => basename( $upload[ 'file' ] ),
							'post_content'   => '',
							'post_status'    => 'inherit',
						),
						$upload[ 'file' ]
					);

					if( is_wp_error( $attachment_id ) || ! $attachment_id ) {
						wp_die( 'Upload error.' );
					}

					// update medatata, regenerate image sizes
					require_once( ABSPATH . 'wp-admin/includes/image.php' );

					wp_update_attachment_metadata(
						$attachment_id,
						wp_generate_attachment_metadata( $attachment_id, $upload[ 'file' ] )
					);


					$thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );


					if($thumb != ''){
						array_push($images,['thumb' => $thumb, 'image_id' => $attachment_id,'order' => (count($images) + 1)]);
						update_post_meta($task_id,'images',wcrm_jsonEncode($images));

						//echo print_r_pre($images);
					}

				}		
			}
		}
		die();
	}

	function get_task_images_html($task = []){
		$images = wcrm_get_task_images($task);
	    //echo '<pre>'.print_r($images,true).'</pre>';
	    if(count($images) > 0){ 
	        ?>
	        <ul id="imagesTable">
	            <?php 
	            foreach($images as $img){
	                if(gArrayItem($img,'thumb') != ''){
	                    $primary_class  = '';
	                    $primary_url    = wcrm_admin_url().'?action=set_task_primary_img&id='.$task['ID'].'&img='.$img['image_id'];
	                    $primary_click  = "return confirm('Set as Primary Image?')";
	                    if(gArrayItem($img,'order') == -100){
	                        $primary_class  = 'text-success';
	                        $primary_url    = '#';
	                        $primary_click  = '';
	                    }

	                    $caption = gArrayItem($img,'caption');
	                    ?>
	                    <li class="filtr-item task_img mb-1 bg-white" data-category="" data-sort="">
	                    	<input type="hidden" name="images_url[]" value="<?php echo $img['thumb'] ?>" >
	                    	<input type="hidden" name="images_id[]" value="<?php echo $img['image_id'] ?>" >
	                        <div class="border p-2">
	                            <div class="row">
	                                <div class="col-6 pr-1">
		                                <a href="<?php echo $img['thumb'] ?>" class="task_img-thumb" data-toggle="lightbox"  >
		                                    <div style="background-image:url('<?php echo $img['thumb'] ?>')"></div>
		                                </a>
	                                </div>
	                                <div class="col-6 pl-1">
			                        	<div class="text-right"><a href="#" class="handle-sort" style="font-size:20px"><i class="fa fa-sort"></i></a></div>
	                                	<div class="">
		                                	<div class="form-group">
		                                		<label>Caption</label>
		                                    	<input type="text" name="images_caption[]" value="<?php echo $caption ?>" class="form-control form-control-sm" >
		                                    </div>
		                                    <div class="form-group">
		                                    	<a href="<?php echo wcrm_admin_url().'?action=delete_task_image&id='.$task['ID'].'&img='.$img['image_id'] ?>" title="Delete" class="delete_img"  onclick="return deleteImage(this)"  ><i class="fa fa-trash" style="font-size:18px"></i></a>
		                                    </div>
		                                </div>
	                                </div>
	                            </div>
	                            <div class="mt-2">
	                            </div>
	                        </div>
	                    </li>
	                    <?php 
	                }
	            }
	            ?>
	        </ul>
	        <?php 
	    } 
	}

	function delete_task_image($task_id = 0, $image_id = 0){
		$task = $this->get_task($task_id);
		$images = wcrm_get_task_images($task);

		$found = false;
		$images2 = [];
		foreach($images as $img){
			if(gArrayItem($img,'image_id') == $image_id){
				$found = true;
			}else{
				array_push($images2,$img);
			}
		}

		if($found){
			global $wpdb;
			update_post_meta($task_id,'images',wcrm_jsonEncode($images));
		}
		die();
	}




	##################################
	// UNASSIGNED
	##################################


	public function get_inbox($filter = []){
		global $wpdb;
		remove_all_filters( 'pre_get_posts' );


		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? intval($filter['pgnum']) : 1;

		if($pgnum == 0) $pgnum = 1;

		$offset 	= ($pgnum - 1) * $per_page;

		$m_query 				= [];
		$orderby 	= " a.menu_order, post_date DESC";
		$where 		= " a.post_type  = '".WCRM_INBOX_POST_TYPE."' AND a.post_status != 'deleted' AND a.post_status != 'task_comment' ";
		$join 		= "  ";

		if(gArrayItem($filter,'srch') != ''){
			if(ctype_digit($filter['srch'])){
				$where .= "AND ID = ".$filter['srch'];
			}else{
				if(strpos($filter['srch'],'@') !== false){
					$join = " LEFT JOIN ".$wpdb->postmeta." b ON a.ID = b.post_id ";
					$where .= " AND b.meta_id IS NOT NULL ";
					$where.= " 	AND (
									(b.meta_key = 'sender_email' AND b.meta_value LIKE '%".$filter['srch']."%') 
								)";
				}else{
					$join = " LEFT JOIN ".$wpdb->postmeta." b ON a.ID = b.post_id ";
					$where .= " AND b.meta_id IS NOT NULL ";
					$where.= " 	AND ( a.post_title LIKE '%".$filter['srch']."%' OR 
									a.post_content LIKE '%".$filter['srch']."%' OR
								 	(b.meta_key = 'sender_name' AND b.meta_value LIKE '%".$filter['srch']."%') OR 
									(b.meta_key = 'sender_email' AND b.meta_value LIKE '%".$filter['srch']."%') 
								)";
				}
			}
		}
        if(gArrayItem($filter,'read_status') == 'unread' || gArrayItem($filter,'read_status') == 'read'){
			$join = " LEFT JOIN ".$wpdb->postmeta." b ON a.ID = b.post_id ";
			$where .= " AND b.meta_id IS NOT NULL ";
			$where .= " AND  
							(b.meta_key = 'read_status' AND b.meta_value LIKE '%".$filter['read_status']."%') 
						";
		}

		if(gArrayItem($filter,'post_parent') > 0){
			$where .= " AND post_parent = ".$filter['post_parent'];
		}else{
			$where .= " AND post_parent = 0";			
		}


		$sql = "SELECT COUNT(DISTINCT a.ID) as num_rows FROM $wpdb->posts a ".$join." WHERE ".$where;
		$row = $wpdb->get_row($sql,ARRAY_A);
		$total_rows = gArrayItem($row,'num_rows');
		$rows = [];
		if($total_rows > 0){
			$sql = "SELECT *  FROM $wpdb->posts a ".$join." WHERE ".$where." GROUP BY a.ID ORDER BY ".$orderby."  LIMIT  ".$per_page." OFFSET ".$offset;
			$rows = $wpdb->get_results($sql,ARRAY_A);
			//echo print_r_pre($rows);
		}



		if(gArrayItem($filter,'total_only') != 1){
			$rows2 = [];
			for($i = 0; $i < count($rows); $i++){
		       	//echo print_r_pre($tasks[$i]);
				$rows[$i] = wcrm_assign_inbox_data($rows[$i]);
			}
		}

		return ['total_rows' => $total_rows, 'rows' => $rows];
	}

	public function merge_inbox(){
		global $wpdb;
		$parent_id = POST_Request('parent_id');
		$parent_id2 = POST_Request('parent_id2');
		if($parent_id2 != ''){
			$parent_id = substr($parent_id2,8,strlen($parent_id2));
		}
		if($parent_id > 0){
			$inbox_ids = POST_Request('inbox_id');
			foreach($inbox_ids as $inbox_id){
				$post_id = wp_update_post(['ID' => $inbox_id, 'post_parent' => $parent_id],true);					

				if (is_wp_error($post_id)) {
					$error_message = $post_id->get_error_message();
					// handle error
					echo 'Error: ' . $error_message;
					die();
				}
			}
		}

		setSuccessMsg('Inbox Entries Merged');
		if(POST_Request('return_url')) wp_redirect(POST_Request('return_url')); 
		else wp_redirect(wcrm_admin_url('dashboard/inbox'));
		die();

	}
	public function unmerge_inbox(){
		$inbox_id = GET_Request('inbox');
		$post_id = wp_update_post(['ID' => $inbox_id, 'post_parent' => 0],true);					


		setSuccessMsg('Inbox  Unmerged');
		if(GET_Request('return_url') != '') wp_redirect(GET_Request('return_url')); 
		else wp_redirect(wcrm_admin_url('dashboard/inbox'));
		die();
	}

	public function trash_inbox($id){
		global $wpdb;
		$result = $wpdb->update($wpdb->posts,['post_status' => 'deleted'],['ID' => $id]);
		if ($result === false) {
			echo '<b>MySQL Error:</b> ' . esc_html($wpdb->last_error) . '<br>';
			$wpdb->print_error(); // Optional: outputs detailed error info
			die('Trashed');
		}
		setSuccessMsg('Inbox trashed successfully');
		wp_redirect(wcrm_admin_url('dashboard/inbox'));
	}
	public function delete_inbox($id){
		global $wpdb;
		//wp_delete_post($id);
		$result = $wpdb->update($wpdb->posts,['post_status' => 'deleted'],['ID' => $id]);
		if ($result === false) {
			echo '<b>MySQL Error:</b> ' . esc_html($wpdb->last_error) . '<br>';
			$wpdb->print_error(); // Optional: outputs detailed error info
		}
		setSuccessMsg('Inbox deleted successfully');
		wp_redirect(wcrm_admin_url('dashboard/inbox'));
		die();
	}
	public function delete_selected_inbox(){
		global $wpdb;
		$inbox_ids = POST_Request('inbox_id');
		$deleted = 0;
		foreach($inbox_ids as $inbox_id){
			$result = $wpdb->update($wpdb->posts,['post_status' => 'deleted'],['ID' => $inbox_id]);
			$deleted ++;
		}
		setSuccessMsg($deleted.' Inbox items(s) deleted successfully');
		wp_redirect(wcrm_admin_url('dashboard/inbox'));
	}

	public function get_inbox_info_json(){
		global $wpdb;
		$id = GET_Request('id');

		$inbox = get_post($id);

        $settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
        if(!is_array($settings)) $settings = [];

        $receiver_email = gArrayItem($settings,'username');

		$data = [];
		$data['ID'] 		= $id;
		$data['firstname'] 	= '';
		$data['lastname'] 	= '';
		$data['email'] 		= '';
		$data['subject']	= '';
		$data['description']	= '';
		if($inbox){

			$sender_name 	= get_post_meta($id,'sender_name',true);
			$to_list 		= get_post_meta($id,'to_list',true);
			$cc_list 		= get_post_meta($id,'cc_list',true);

			$name = splitFullName($sender_name);
			$firstname = gArrayItem($name,'first_name');
			$lastname = gArrayItem($name,'last_name');
			$email = get_post_meta($id,'sender_email');
			if(is_array($email)) $email = gArrayItem($email,0);


			$to_emails = [];
			if(is_array($to_list)){
				foreach($to_list as $to){
					if(trim(strtolower(gArrayItem($to,'email'))) !== trim(strtolower($receiver_email))){
						$to_emails[] = $to['email'];
					}
				}
			}
			$cc_emails = [];
			if(is_array($cc_list)){
				foreach($cc_list as $cc){
					if(trim(strtolower(gArrayItem($cc,'email'))) !== trim(strtolower($receiver_email))){
						$cc_emails[] = $cc['email'];
					}
				}
			}

			$user = $wpdb->get_row("SELECT * FROM ".$wpdb->users." WHERE user_email LIKE '".$email."' ",ARRAY_A);

			$content = $inbox->post_content;
			//$content = preg_replace('/<p[^>]*>(.*?)<\/p>/is', "$1\n", $content);

			$data['customer_id'] 	= gArrayItem($user,'ID');
			$data['firstname'] 		= $firstname;
			$data['lastname'] 		= $lastname;
			$data['email'] 			= $email;
			$data['subject']		= $inbox->post_title;
			$data['description']	= $content;
			$data['cc_emails'] 		= json_encode($cc_emails);
			$data['to_emails'] 		= json_encode($to_emails);

			$company_name 	= '';
			$company_id 	= get_user_meta(gArrayItem($user,'ID'),'company_id',true);
			if($company_id > 0){
				$company = get_post($company_id);
				$company_name = $company->post_title;

			}
			$data['company_name'] = $company_name;

		}

		header('Content-Type: application/json');
		echo json_encode($data);
		die();
	}


	##################################
	// CALENDAR
	##################################


	public function get_task_info_json(){
		$task_id = GET_Request('task_id');

		$task = $this->get_task($task_id);

		$task['recurring_data'] = json_decode($task['recurring_data'],true);
		if(!is_array($task['recurring_data'])) $task['recurring_data'] = [];

		$task['checklist'] = json_decode($task['checklist'],true);
		if(!is_array($task['checklist'])) $$task['checklist'] = [];

		$task['user_firstname'] = '';
		$task['user_lastname'] = '';
		if($task['user_id'] > 0){
			$users_class = new wcrmUsers;
			$user = $users_class->get_user($task['user_id']);
			$task['user_firstname'] = $user['firstname'];
			$task['user_lastname'] = $user['lastname'];
		}

		$task['company_name'] = '';
		if($task['company_id'] > 0){
			$companies_class = new wcrmCompanies;
			$company = $companies_class->get_company($task['company_id']);
			$task['company_name'] = $company['post_title'];
		}

		$task['service'] = [];
		if($task['service_id'] > 0){
			$services_class = new wcrmServices;
			$service = $services_class->get_service($task['service_id']);
			$task['service'] = $service;
		}

		header('Content-Type: application/json');
		echo json_encode($task);
		die();
	}

	public function get_tasks_data_json(){

		if(GET_Request('day') != ''){
			$day 	= GET_Request('day');
			$tmp 	= explode("-",$day);
			$month 	= intval(gArrayItem($tmp,1));
			$year  	= gArrayItem($tmp,0);
			$day 	= gArrayItem($tmp,2);
			$break_per_day = 0;


		}else{
			$start 			= strtotime(explode("T",GET_Request('start'))[0]);
			$month 			= date("m",$start);
			$year 			= date("Y",$start);
			$day 			= null;
			$break_per_day  = 1;
		}

		$admin_id 		= GET_Request('admin_id');

		$f = GET_Request('filter');

		$filter         = ['month' => $month, 'year' => $year, 'day' => $day,'admin_id' => $admin_id,'filter' =>'all'];
		if($f != '') $filter['filter'] = $f;

		$logged_user_level = wcrm_get_logged_user_level();
		if($logged_user_level == 'contact'){
		    $filter['user_id'] = get_current_user_id();
		}

		$data           = $this->get_tasks($filter);
		$tasks_data    	= gArrayItem($data,'tasks');
		//echo print_r_pre($tasks_data);
		$calendar_data  =  $this->getCalendarTasksJson($month, $year, $day, $tasks_data,[],$break_per_day);


		header('Content-Type: application/json');
		echo $calendar_data;
		die();
	}

    public function getCalendarTasksJson($month = null, $year = null, $day = null, $tasks = [], $extra_data = [],$break_per_day=1 ) {
    	global $wpdb, $wcrm_admins;

    	$company_class 		= new wcrmCompanies;
    	$users_class 		= new wcrmUsers;
    	$services_class 	= new wcrmServices;

    	$tasks_array = [];

    	$calendar_action = gArrayItem($extra_data,'action');

        if ($month === null) $month = date('m');
        if ($year === null) $year = date('Y');


        //echo print_r_pre($tasks);
		// loop for one-time tasks


		foreach($tasks as $task){

			$title 		= '';
			$subject 	= gArrayItem($task,'subject');



			$data_2 = wcrm_get_task_data($task, $month, $day, $year,$break_per_day);
			//echo print_r_pre($data_2);

			foreach($data_2 as $data){
				if(gArrayItem($data,'task_id') != ''){
					array_push($tasks_array,$data);
				}
			}

			$inspection_data = $this->get_inspection_data($task['ID']);
			//echo print_r_pre($inspection_data);
			foreach($inspection_data as $inspection){
				$date1 = gArrayItem($inspection,'date');
				if(date("m",strtotime($date1)) == $month && date("Y",strtotime($date1) == $year)){

			        $id = date("Ymd",strtotime(gArrayItem($inspection,'task_date'))).gArrayItem($task,'ID').'-inspection-'.gArrayItem($inspection,'ID');

			        $found = false;
			        foreach($tasks_array as $ta){
			        	if($ta['id'] == $id) $found = true;
			        }

			        if(!$found){
				        $return         = wcrm_get_task_title_desc($task);
				        $title          = gArrayItem($return,'title');
				        $description    = gArrayItem($return,'description');
				        $task_date 		= gArrayItem($inspection,'task_date');


						$admin_id       = ($task['task_type'] == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'admin_id') : gArrayItem($task,'admin_id');
						if($admin_id == '') $admin_id = gArrayItem($task,'admin_id');

			            $admin_ids = wcrm_get_task_admin_ids($task,$task_date);
			            if(count($admin_ids) > 1) $class = 'admin-initials-multiple';
			            else $class = 'admin-initials-'.$admin_ids[0];

						$start = date("Y-m-d",strtotime(gArrayItem($inspection,'date')));
						
						$data = [];
			            $data['task_id']       	= gArrayItem($task,'ID');
			            $data['title']          = stripslashes($title);
			            $data['description']    = $description;
		                $data['allDay'] 		= ($task['allday']) ? true : false;
		                $data['start'] 			= $date1;
			            $data['id']             = $id;
			            $data['classNames'] 	= ($admin_id > 0) ? [$class] : [];
			            $data['is_inspection']	= 1;
			            $data['editable']      	= ($task['task_type'] == 'recurring') ? false : 
			            true;


						array_push($tasks_array,$data);
			        }


				}
			}
		}        

		if(GET_Request('debug')) echo print_r_pre($tasks_array);
        return json_encode($tasks_array);
    }

    public function get_task_detail_box(){
    	global $wcrm_admins;

		wcrm_set_admins_session();

    	$task_number 		= GET_Request('task');
    	$inspection_id 	= 0;

    	if(strpos($task_number,'-inspection-') !== false){
    		$tmp 			= explode('-inspection-',$task_number);
    		$task_number 		= $tmp[0];
    		$inspection_id 	= $tmp[1];
    	}

    	$year 		= substr($task_number,0,4);
    	$month 		= substr($task_number,4,2);
    	$day 		= substr($task_number,6,2);
    	$id 		= substr($task_number,8,strlen($task_number)-1);

    	$task_date  = $year.'-'.$month.'-'.$day;
    	$task_data = $this->get_task($id);
		$admin_id       = ($task_data['task_type'] == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'admin_id')      : gArrayItem($task_data,'admin_id');
		if($admin_id == '')     $admin_id       = gArrayItem($task_data,'admin_id');


		$r = wcrm_get_task_data($task_data, $month, $day, $year);

		if(count($r) > 0){


			$subject        = gArrayItem($task_data,'subject');

						
			$data = gArrayItem($r,0);

			$start 	= gArrayItem($data,'start');
		    $end 	= gArrayItem($data,'end');

			//echo print_r_pre($data);

	        echo '<div class="collapse show" id="taskDetail-'.$task_number.'" >';
	        echo '<div class="card">';
	        echo '<div class="card-header">';
	        echo '<h4 class="card-title mb-0 admin'.$admin_id.'">';
	        echo $subject;
	        echo stripcslashes(wcrm_get_status_name_text(gArrayItem($task_data,'service_type')));
	        echo '</h4>';
	        echo '<div class="position-absolute" style="top:10px;right:15px"><a href="#" onclick="return closeTaskDetail(this)" ><img src="'.wcrm_icon('close-1.svg').'" ></a></div>';
	        echo '</div>';
	        echo '<div class="card-body" style="background-color:#f8fdfe">';

	        include(WCRM_PLUGIN_PATH.'/admin/views/tasks/task-detail.php');

	        echo '</div></div></div>';

		}else{
			//echo 'Invalid Data.';
		}
		



    	die();
    }

    public function get_task_small_detail_box(){
    	global $wcrm_admins;

		wcrm_set_admins_session();

		$task_ids = POST_Request('task_ids');
		if(!is_array($task_ids)) $task_ids = [];

		if(count($task_ids) == 0)echo '<div class="alert alert-danger">No Task found.</div>';
		foreach($task_ids as $task_number){
	    	$inspection_id 	= 0;

	    	if(strpos($task_number,'-inspection-') !== false){
	    		$tmp 			= explode('-inspection-',$task_number);
	    		$task_number 		= $tmp[0];
	    		$inspection_id 	= $tmp[1];
	    	}

	    	$year 		= substr($task_number,0,4);
	    	$month 		= substr($task_number,4,2);
	    	$day 		= substr($task_number,6,2);
	    	$id 		= substr($task_number,8,strlen($task_number)-1);


	    	$task_date  = $year.'-'.$month.'-'.$day;
	    	$task_data = $this->get_task($id);
			$admin_id       = ($task_data['task_type'] == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'admin_id') : gArrayItem($task_data,'admin_id');
			if($admin_id == '')     $admin_id       = gArrayItem($task_data,'admin_id');
			
			$subject        = gArrayItem($task_data,'subject');


			$r = wcrm_get_task_data($task_data, $month, $day, $year);
			if(count($r) > 0){
				$data = gArrayItem($r,0);
			
				$start 	= gArrayItem($data,'start');
			    $end 	= gArrayItem($data,'end');

				//echo print_r_pre($data);

		        echo '<div class="collapse show " id="taskDetail-'.$task_number.'" >';
		        echo '<div class="card">';
		        echo '<div class="card-header">';
		        echo '<h4 class="card-title mb-0 admin'.$admin_id.'">';
		        echo $subject;
		        echo stripcslashes(wcrm_get_status_name_text(gArrayItem($task_data,'service_type')));
		        echo '</h4>';
		        echo '<div class="position-absolute" style="top:10px;right:15px"><a href="#" onclick="return closeTaskDetail(this)" ><img src="'.wcrm_icon('close-1.svg').'" ></a></div>';
		        echo '</div>';
		        echo '<div class="card-body" style="background-color:#f8fdfe">';

		        include(WCRM_PLUGIN_PATH.'/admin/views/tasks/task-small-detail.php');

		        echo '</div></div></div>';

			}else{
				//echo 'Invalid Data.';
			}
			

		}

    	die();
    }

public function getMiniCalendarHtml($month = null, $year = null, $tasks = [], $extra_data = []) {
	global $wpdb, $wcrm_admins;

	$calendar_action = gArrayItem($extra_data,'action');

	if ($month === null) $month = date('m');
	if ($year === null) $year = date('Y');

	$firstDayOfMonth = strtotime("$year-$month-01");
	$totalDays      = date('t', $firstDayOfMonth);

	// ISO-8601 numeric representation of the day of the week (1 = Monday, 7 = Sunday)
	$startDay = date('N', $firstDayOfMonth) - 1; // convert to 0-based (Mon = 0)

	$calendar_html = "<table class='calendar'>";
	$calendar_html .= '<thead>';
	$calendar_html .= "<tr class='calendar-header'><th colspan='7'><div>" . date('F Y', $firstDayOfMonth) . "</div></th></tr>";
	$calendar_html .= "<tr>";

	// Make sure this array is Monday-first
	// Example: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']
	foreach ($this->daysOfWeek as $day) {
		$calendar_html .= "<th>" . strtoupper($day) . "</th>";
	}

	$calendar_html .= "</tr>";
	$calendar_html .= '</thead>';
	$calendar_html .= '<tbody><tr>';

	// Empty cells before first day
	for ($i = 0; $i < $startDay; $i++) {
		$calendar_html .= "<td class='empty'></td>";
	}

	for ($day = 1; $day <= $totalDays; $day++) {
		if (($i % 7) == 0) {
			$calendar_html .= "</tr><tr>";
		}

		$cdate = date("Y-m-d", mktime(0,0,0,$month,$day,$year));

		$calendar_html .= '<td class="day';
		if ($cdate == date("Y-m-d")) $calendar_html .= ' today ';

		$num_found = 0;
		foreach ($tasks as $data) {
			$date2 = get_task_date_from_month_year($data, $cdate);

			if (is_array($date2)) {
				foreach ($date2 as $date3) {
					if ($cdate == $date3) $num_found++;
				}
			} else {
				$date3 = date("Y-m-d", strtotime($date2));
				if ($cdate == $date3) $num_found++;
			}
		}

		if ($num_found > 2) $num_found = 'more';

		$calendar_html .= ' num_tasks_' . $num_found;
		$calendar_html .= '" data-date="' . $cdate . '"';
		$calendar_html .= ' onclick="userClickedDate = true; wcrmCalendar.changeView(\'timeGridDay\', \'' . $cdate . '\');">';
		$calendar_html .= '<div class="task">';
		$calendar_html .= '<span class="daynum">' . $day . '</span>';
		$calendar_html .= '</div>';
		$calendar_html .= "</td>";

		$i++;
	}

	// Fill remaining cells
	while (($i % 7) != 0) {
		$calendar_html .= "<td class='empty'></td>";
		$i++;
	}

	$calendar_html .= "</tr></tbody></table>";

	return $calendar_html;
}





	##################################
	// EXTRA
	##################################

	public function add_task_autocomplete(){
		global $wpdb;

		header('Content-Type: application/json');

		$search_term 	= strtolower(GET_Request('q'));		

	    $result 		= [];


		if(GET_Request('task_type') == 'add_inspection'){
			$services = $wpdb->get_results("SELECT * FROM wcrm_tasks WHERE task_num LIKE '%".$search_term."%'  LIMIT 10",ARRAY_A);
			foreach($services as $service){
				array_push($result, array('value' => $service['ID'], 'text' => 'Case #:'.$service['service_num'], 'name' =>'Case #:'.$service['service_num'],  'type' => 'service'));
			}
		}


		if(GET_Request('task_type') != 'service_agreement'){
			$filter = ['per_page' => 10, 'pgnum' => 1, 'return_total' => 1];
			$filter['srch'] = GET_Request('q');

			$exclude_users = gArrayItem($_GET,'exclude_users');
			if(is_array($exclude_users) && count($exclude_users) > 0){
				$filter['exclude_ids'] = $exclude_users;
			}

			$users_class = new wcrmUsers;

			$data           = $users_class->get_users($filter);
			$users_found 	= gArrayItem($data,'users');



			if(count($users_found) > 0){
				foreach($users_found as $user){
					$firstname 		= get_user_meta($user['ID'],'first_name',true);
					$lastname 		= get_user_meta($user['ID'],'last_name',true);
					$company_id		= get_user_meta($user['ID'],'company_id',true);
					$company_name 	= '';
					$user_email =  gArrayItem($user,'user_email');

					if($company_id > 0){
						$company = get_post($company_id);
						if($company) $company_name = $company->post_title;
					}
					$user_level = get_user_meta($user['ID'],'wcrm_user_level',true);
					if($user_level != 'contact'){
						$text = 'Admin: '.$user_email.' - '.$firstname.' '.$lastname;
					}else{ 
						$text = 'Customer: '.$user_email.' - '.$firstname.' '.$lastname;
					}

					array_push($result, array(	'value' => $user['ID'], 
												'text' => $text, 
												'name' => $firstname.' '.$lastname,  
												'firstname' => $firstname,
												'lastname' => $lastname,
												'company_id' => $company_id,
												'company_name' => $company_name,
												'type' => 'user', 
												'email' => $user_email));
				}	
			}
		}

		// GET COMPANIES

		$q = sanitize_text_field(GET_Request('q'));
	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_companies' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 10");



	    // Check if posts were found
	    foreach($rows as $row){
	    	$company_data = json_decode($row->post_content,true);
	    	//echo print_r_pre($company_data);
				array_push($result, array(	'value' => 0, 
											'text' => 'Company: '.$row->post_title, 
											'name' => gArrayItem($company_data,'contact_email'),
											'firstname' => gArrayItem($company_data,'firstname'),
											'lastname' => gArrayItem($company_data,'lastname'), 
											'type' => 'company', 
											'company_id' => $row->ID,
											'company_name' => $row->post_title,
											'email' => ''));

	    }

	    // Reset post data
	    wp_reset_postdata();

	    array_push($result,['value' => 'new','text' => 'Add new']);

		echo wcrm_jsonEncode($result);
			


		die();
	}



	public function get_activities_old($filter = array()){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$m_query 				= [];
		$args 					= [];
		$args['post_type'] 		= WCRM_SERVICE_ACTIVITY_POST_TYPE;
		$args['post_status'] 	= 'any';
		$args['posts_per_page'] = $per_page;
		$args['offset'] 		= $offset;
		$args['orderby'] 		= (gArrayItem($filter,'orderby') != '') ? $filter['orderby'] : 'date';
		$args['order']			= (gArrayItem($filter,'order') != '') ? $filter['order'] : 'ASC';

		if(gArrayItem($filter,'task_id') > 0) $args['post_parent']	= $filter['task_id'];
		if(gArrayItem($filter,'srch') != '') $args['s'] = $filter['src'];

		
		if(gArrayItem($filter,'parent_id') != ''){
			array_push($m_query,array('key' => 'parent_id', 'value' => $filter['parent_id']));
		}else{
			array_push($m_query,array('key' => 'parent_id', 'value' => 0));
		}
		if(gArrayItem($filter,'message_id') != ''){
			array_push($m_query,array('key' => 'message_id', 'value' => $filter['message_id']));
		}

		if(count($m_query) > 0) $args['meta_query'] = array_merge(array('relation' => 'OR'), $m_query);


		//echo print_r_pre($filter);
		//echo print_r_pre($args);

		$query = new WP_Query($args);	

		$activities = [];
		if ($query->have_posts()) {
			$activities = $query->posts;
			for($i = 0; $i < count($activities); $i++){
				$activities[$i] = wcrm_assign_task_activity_data($activities[$i]);
			}
       	}

		$total_activities = $query->found_posts;


		return ['total_activities' => $total_activities, 'activities' => $activities];
	}


	public function get_add_task_tasks_json(){
		global $wpdb, $wcrm_admins;

		header('Content-Type: application/json');

		$users_class = new wcrmUsers;
		$companies_class = new wcrmCompanies;

		$task_id = GET_Request('task');

		$sql = "SELECT ID, task_num, user_id FROM wcrm_tasks WHERE ID = ".$task_id." ORDER BY dateadded DESC LIMIT 20 ";
		$tasks = $wpdb->get_results($sql,ARRAY_A);
		for($i = 0; $i < count($tasks);$i++){
			$tasks[$i]['customer_firstname'] = '';
			$tasks[$i]['customer_lastname'] = '';
			$tasks[$i]['company_id'] = 0;
			$tasks[$i]['company_name'] = '';
			if($tasks[$i]['user_id'] > 0){
				$user = $users_class->get_user($tasks[$i]['user_id']);
				$tasks[$i]['customer_firstname'] = gArrayItem($user,'firstname');
				$tasks[$i]['customer_lastname'] 	= gArrayItem($user,'lastname');
				
				$company_id = get_user_meta($tasks[$i]['user_id'],'company_id',true);
				$tasks[$i]['company_id'] = $company_id;
				if($company_id > 0){
					$company = $companies_class->get_company($company_id);
					$tasks[$i]['company_name'] = gArrayItem($company,'post_title');
				}
			}
		}
		echo json_encode($tasks);
		die();
	}

	public function get_other_recurring_tasks(){

		$task_id 		= GET_Request('task');
		$active_task 	= GET_Request('active');
		if($task_id > 0){

			$task = $this->get_task($task_id);

			$output = [];

			if(gArrayItem($task,'ID') > 0){

				$per_page 	= 10;
				$pgnum 		= (GET_Request('pg')) ?  GET_Request('pg') : 1;
				$start 		= $per_page * ($pgnum - 1);


		        $cdate 	= gArrayItem($task,'dateadded');
	            $cdate2 = date("Y-m-d",strtotime($cdate));

			    if(gArrayItem($task,'task_type') == 'recurring'){
			        $ctr = 0;


	                $recurring_data = json_decode($task['recurring_data'],true);
	                $recur_every    = gArrayItem($recurring_data,'recur_every');


	                if($recur_every == 'every_year'){
	                    $cdate2 = gArrayItem($recurring_data,'dayofyear');
	                    if($cdate2 == '') gArrayItem($task,'dateadded');

				        do{
				        	if($ctr >= $start){

		                        $output[] = $cdate2;

		                        $added++;

		                    }

	                        $cdate2 = date("Y-m-d",strtotime("+1 Year",strtotime($cdate2)));
				        	$ctr++;
				        	if($ctr == 1000) break;
				        }while($added < $per_page);


	                    $active_date = date("Y-m-d",strtotime("+1 Year",strtotime($active_date)));

	                }elseif($recur_every == 'every_month'){

	                    $nth        = gArrayItem($recurring_data,'dayofmonth1');
	                    $weekday    = gArrayItem($recurring_data,'dayofmonth2');


	                    //if(GET_Request('weekday') != '') $weekday = GET_Request('weekday');
	                    //if(GET_Request('nth') != '') $nth = GET_Request('nth');


				        do{
				        	if($ctr >= $start){
		                        $month      = date("n",strtotime($cdate2));
		                        $year       = date("Y",strtotime($cdate2));
		                        $active_date = wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday);

		                        //echo $cdate2.' - '.$active_date.'<br>';

		                        $output[] = $active_date;

		                        $added++;

		                    }

	                        $cdate2 = date("Y-m-d",strtotime("+1 Month",strtotime($cdate2)));
				        	$ctr++;
				        	if($ctr == 1000) break;
				        }while($added < $per_page);

	                }elseif($recur_every == 'every_week'){

                        $weekstart  = strtotime('last Sunday',strtotime($cdate2));
                        $dayofweek 	= intval(gArrayItem($recurring_data,'dayofweek'));
                        $cdate2     = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
				        do{
				        	if($ctr >= $start){
		                        $output[] = $cdate2;
		                        $added++;
		                    }

	                        $cdate2 = date("Y-m-d",strtotime("+1 Week",strtotime($cdate2)));
				        	$ctr++;
				        	if($ctr == 1000) break;
				        }while($added < $per_page);



	                }elseif($recur_every == 'every_day'){

				        do{
				        	if($ctr > $start){
		                        $output[] = $cdate2;
		                        $added++;
		                    }

	                        $cdate2 = date("Y-m-d",strtotime("+1 Month",strtotime($cdate2)));
				        	$ctr++;
				        	if($ctr == 1000) break;
				        }while($added < $per_page);

	                }


	        	}




			}

			$users_class 	= new wcrmUsers;
			$users 			= $users_class->get_admins();
			$admins 		= gArrayItem($users,'users');

			//echo print_r_pre($admins);

			foreach($output as $o){
				$task_num = date("Ymd",strtotime($o)).$task_id;

				$admin_id = intval(wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $o],'admin_id'));
				if($admin_id == '') $admin_id = gArrayItem($task,'admin_id');
 				//echo 'admin_id = '.$admin_id.'<br>';
				$assignee = '';
				if($admin_id > 0){
					foreach($admins as $admin){
						//echo $admin['ID'].' == '.$admin_id.'<br>';
						if($admin['ID'] == $admin_id){
							$assignee = gArrayItem($admin,'firstname');
						}
					}
				}

				$bold = '';
				if($task_num == $active_task) $bold = 'style="font-weight:bold"';

				echo '<tr>';
				echo '<td '.$bold.' ><a href="'.wcrm_admin_url().'tasks/details/?id='.$task_num.'">'.wcrm_date_format($o,false).'</a></td>';
				echo '<td '.$bold.' >'.$assignee.'</td>';
				echo '</tr>';
			}
			if(GET_Request('debug')) echo print_r_pre($output);

		}
        die();
	}


	public function get_created_task_send_email(){
		$task_id = GET_Request('task_id');
		$task_number = GET_Request('task_number');

		$task = $this->get_task($task_id);

		$user_ids = gArrayItem($task,'user_ids');

		if(is_array($user_ids)){
			$user_ids2 = $user_ids;
		}else{
			$user_ids2 = [];
			if($user_ids != ''){

				$user_ids2 = json_decode($user_ids,true);

			}
		}

		if(!is_array($user_ids2)) $user_ids2 = [];




		if(count($user_ids2) > 0){

			$receiver_emails = [];

			foreach($user_ids2 as $user_id){
				$customer 	= get_user_by('ID',$user_id);
				if($customer){
					$receiver_emails[]  = $customer->user_email;
				}

			}

			$customer 	= get_user_by('ID',gArrayItem($user_ids2,0)); // GET FIRST CUSTOMER FOR TEMPLATE

			if($customer){



				$code = 'customer_task_added';

				$template_subject = stripslashes(get_option('wcrm-email_template_subject_'.$code));
				$template_message = stripslashes(get_option('wcrm-email_template_message_'.$code));
				$task_subject = gArrayItem($task,'subject');

				//$template_subject = wcrm_get_task_email_subject_prepend().$task_subject.'-'.$template_subject;


				$email_template_header 	= stripslashes(get_option('wcrm-email_template_header'));
				$email_template_footer 	= stripslashes(get_option('wcrm-email_template_footer'));
				$email_content_border_color = get_option('wcrm-email_content_border_color');
				$email_content_padding      = get_option('wcrm-email_content_padding');

				$border_style 	= ($email_content_border_color != '') ? 'border:1px solid '.$email_content_border_color.';' : '';
				$body_style 	= ($email_content_padding != '') ? 'padding:'.$email_content_padding.';' : '';

				$template_message 		= '<div style="max-width:800px;width:100x;'.$border_style.'">'.$email_template_header.'<div style="'.$body_style.'">'.$template_message.'</div>'.$email_template_footer.'</div>';

				$subject = wcrm_replace_dynamic_fields($template_subject,['task' => $task, 'customer' => $customer]);
				$message = wcrm_replace_dynamic_fields($template_message,['task' => $task, 'customer' => $customer]);


				$cc_emails = json_decode(gArrayItem($task,'cc_emails'),true);
				if(is_array($cc_emails) && count($cc_emails) > 0){
					foreach($cc_emails as $cc){
						$receiver_emails[] = $cc;
					}
				}

				?>
				<hr>
				<h3 class="mb-4 text-center mb-4" style="font-weight:normal;font-size:18px">
					Do you wish to send a notification email to 
					<br><b><?php echo implode(", ",$receiver_emails) ?>?</b> 
					<span class="text-primary" style="font-size: 16px">
						(<a href="#" class="" onclick ="$('#task_email_preview_<?php echo $task_number?>').slideDown('slow');$(this).hide();">preview email</a>)
					</span>
				</h3>
				<div class="text-center"></div>
				<form method="post">
					<input type="hidden" name="wcrm_action" value="send_new_task_email_to_customer" >
					<input type="hidden" name="task_id" value="<?php echo $task_id?>" >
					<input type="hidden" name="task_number" value="<?php echo $task_number ?>" >
                    <div class="text-right mt-4">
                    	<a href="#" class="btn btn-plain btn-sm" onclick="closeTaskForm(1); return false;" >Don't Send</a> 
                    	<button type="submit" class="btn btn-primary btn-sm" >Send Email</button>
                    </div>
					<div id="task_email_preview_<?php echo $task_number?>" style="display:none">
						<div class="border p-2">
							<div class="form-group">
								<label>Notification email Subject:</label>
								<input type="text" name="subject" class="form-control form-control-sm" value="<?php echo $subject ?>" readonly >
							</div>
							<div class="form-group">
								<label>Notification email Message:</label>` 
								<div class="border">
									<div style="max-height:500px;overflow-y:auto;padding:10px">
										<?php echo $message ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
				<?php
			}
		}


		die();

	}

	public function send_new_task_email_to_customer(){
		$task_id = POST_Request('task_id');
		$task_number = POST_Request('task_number');

		$task = $this->get_task($task_id);


		$user_ids = gArrayItem($task,'user_ids');

		if(is_array($user_ids)){
			$user_ids2 = $user_ids;
		}else{
			$user_ids2 = [];
			if($user_ids != ''){

				$user_ids2 = json_decode($user_ids,true);

			}
		}

		if(!is_array($user_ids2)) $user_ids2 = [];

		if(count($user_ids2) > 0){
			foreach($user_ids2 as $user_id){
				$customer 	= get_user_by('ID',$user_id);

				if($customer){

					$message = POST_Request('message');
					$cc_emails = json_decode(gArrayItem($task,'cc_emails'),true);

					
					wcrm_send_email('customer_task_added',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $message],$cc_emails);

					setSuccessMsg('Email Sent');
				}else{
					setErrorMsg('Customer not found');
				}
			}
		}else{
			setErrorMsg('Customer not found');
		}

		wp_redirect(wcrm_admin_url('tasks/details').'?id='.$task_number);
		die();
	}

	public function remove_task_customer(){
		global $wpdb;
		$task_id = GET_Request('task_id');
		$user_id = GET_Request('user_id');
		$task = $this->get_task($task_id);
		$user_ids = json_decode(gArrayItem($task,'user_ids'),true);
		if(!is_array($user_ids)) $user_ids = [];
		$found = false;
		$user_ids2 = [];
		foreach($user_ids as $user_id2){
			if($user_id != $user_id2) array_push($user_ids2,$user_id2);
		}

		$data = [];
		$data['user_ids'] = json_encode($user_ids2);
		$wpdb->update('wcrm_tasks',$data,['ID' => $task_id]);


		$activity_data = [];
		$activity_data['action'] = 'customer_removed';	
		$activity_data['task_id'] = $task_id;
		$activity_data['admin_id'] = get_current_user_id();
		$activity_data['message'] = nl2br(POST_Request('comment'));


		$details  = ['user_id' => $user_id];

		$activity_data['details'] = wcrm_jsonEncode($details);


		$return = $this->save_task_activity($activity_data);


		setSuccessMsg('Customer Removed From Task');
		wp_redirect(wcrm_get_task_detail_url($task));
		die();


	}

	public function remove_task_company(){
		global $wpdb;
		$task_id = GET_Request('task_id');
		$company_id = GET_Request('company_id');
		$task = $this->get_task($task_id);
		$company_ids = json_decode(gArrayItem($task,'company_ids'),true);
		if(!is_array($company_ids)) $company_ids = [];
		$found = false;
		$company_ids2 = [];
		foreach($company_ids as $company_id2){
			if($company_id != $company_id2) array_push($company_ids2,$company_id2);
		}

		$data = [];
		$data['company_ids'] = json_encode($company_ids2);
		$wpdb->update('wcrm_tasks',$data,['ID' => $task_id]);


		$activity_data = [];
		$activity_data['action'] = 'company_removed';	
		$activity_data['task_id'] = $task_id;
		$activity_data['admin_id'] = get_current_user_id();
		$activity_data['message'] = nl2br(POST_Request('comment'));


		$details  = ['company_id' => $company_id];

		$activity_data['details'] = wcrm_jsonEncode($details);


		$return = $this->save_task_activity($activity_data);


		setSuccessMsg('Company Removed From Task');
		wp_redirect(wcrm_get_task_detail_url($task));
		die();


	}
	public function add_to_device_calendar(){
		$task_id = GET_Request('id');

		$task = $this->get_task($task_id);
		$htmlDescription = gArrayItem($task,'description');
		$description = strip_tags($htmlDescription);
		$description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
		$description = preg_replace("/\r\n|\r|\n/", "\\n", $description);

		$active_date = wcrm_get_task_active_date($task);
		$task_number = wcrm_get_task_number($task,$active_date);

		$tz = new DateTimeZone('Europe/Oslo');
		$dtstamp = gmdate('Ymd\THis\Z');

        if(gArrayItem($task,'task_type') == 'single' || gArrayItem($task,'task_type') == 'holidays'){

            $start 	= gArrayItem($task,'start');
            $end 	= gArrayItem($task,'end');
            if($end == '0000-00-00 00:00:00') $end = $start;


	        $task_start = new DateTime($start, $tz);
	        $task_end   = new DateTime($end, $tz);

			$dtstart = $task_start->format('Ymd\THis\Z');
			$dtend   = $task_end->format('Ymd\THis\Z');        
		}
		if(trim($description) != '') $description .= "\r\n\r\n";
		$description .= wcrm_admin_url('tasks/details').'?id='.$task_number;

		$summary = gArrayItem($task,'subject');


		$description = 'Test Description';

		$start = new DateTime('2026-06-15 17:00:00', $tz);
		$end   = new DateTime('2026-06-15 18:00:00', $tz);

		header('Content-Type: text/calendar; charset=utf-8');
		header('Content-Disposition: attachment; filename="labhjelp_task_'.$task_number.'.ics"');
		header('Cache-Control: private, max-age=0, must-revalidate');
		header('Pragma: public');


		$uid = $task_number . '@labhjelp.no';	

		$lines = [
		    "BEGIN:VCALENDAR",
		    "VERSION:2.0",
		    "PRODID:-//LabHjelp//EN",
		    "CALSCALE:GREGORIAN",
		    "METHOD:PUBLISH",
		    "BEGIN:VEVENT",
    		"UID:$uid",
		    "DTSTAMP:$dtstamp",
		    "DTSTART:$dtstart",
		    "DTEND:$dtend",
		    "SUMMARY:$summary",
		    "DESCRIPTION:$description",
		    "END:VEVENT",
		    "END:VCALENDAR"
		];

		// Join with CRLF to satisfy mobile apps
		echo implode("\r\n", $lines) . "\r\n";		
		die();
	}

	public function tasks_to_calendar_feed(){
		$admin_id = GET_Request('token');

		$filter             = ['per_page' => 1000, 'pgnum' => 1, 'return_total' => 0,'admin_id' => $admin_id];

		$data               = $this->get_tasks($filter);
		$tasks           	= gArrayItem($data,'tasks');

		if(GET_Request('debug') != 1){
		header('Content-Type: text/calendar; charset=utf-8');
 		header('Content-Disposition: attachment; filename="LabHjelp_tasks.ics"');
		header('Cache-Control: private, max-age=0, must-revalidate');
		header('Pragma: public');
		}


		$lines = [];
		$lines[] = "BEGIN:VCALENDAR";
		$lines[] = "VERSION:2.0";
		$lines[] = "PRODID:-//LabHjelp//EN";
		$lines[] = "CALSCALE:GREGORIAN";
		$lines[] = "METHOD:PUBLISH";
		foreach($tasks as $task){

			if(gArrayItem($takm,'status') != 'completed'){

				$htmlDescription = gArrayItem($task,'description');
				$description = strip_tags($htmlDescription);
				$description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
				$description = preg_replace("/\r\n|\r|\n/", "\\n", $description);

				$active_date = wcrm_get_task_active_date($task);
				$task_number = wcrm_get_task_number($task,$active_date);

				//echo $task_number.'<br>';

				$tz = new DateTimeZone('Europe/Oslo');
				$dtstamp = gmdate('Ymd\THis\Z');

				$uid = $task_number . '@labhjelp.no';	

				$lines[] = "BEGIN:VEVENT";
				$lines[] = "UID:$uid";
				$lines[] = "DTSTAMP:$dtstamp";


		        if(gArrayItem($task,'task_type') == 'single' || gArrayItem($task,'task_type') == 'holidays'){

		            $start 	= gArrayItem($task,'start');
		            $end 	= gArrayItem($task,'end');

		           // echo print_r_pre($start);
		           // echo print_r_pre($end);
		            if($end == '0000-00-00 00:00:00') $end = $start;


			        $task_start = new DateTime($start, $tz);
			        $task_end   = new DateTime($end, $tz);

					$dtstart = $task_start->format('Ymd\THis\Z');
					$dtend   = $task_end->format('Ymd\THis\Z');        

					$lines[] = "DTSTART:$dtstart";
					$lines[] = "DTEND:$dtend";

				}else{
		            $recurring_data = json_decode($task['recurring_data'],true);
		            $recur_every    = gArrayItem($recurring_data,'recur_every');
		            $activity_date 	= wcrm_get_task_active_date($task);
		            $start 			= date("Y-m-d", strtotime($active_date));

 
		            $end 			= $start.' '.gArrayItem($recurring_data,'end_time');
		            $start  		= $start.' '.gArrayItem($recurring_data,'start_time');


			        $task_start = new DateTime($start, $tz);
			        $task_end   = new DateTime($end, $tz);

					$dtstart = $task_start->format('Ymd\THis\Z');
					$dtend   = $task_end->format('Ymd\THis\Z');        

					$lines[] = "DTSTART:$dtstart";
					$lines[] = "DTEND:$dtend";

		            if($recur_every == 'every_year'){
		                $dayofyear = gArrayItem($recurring_data,'dayofyear');
		                if($dayofyear != ''){
	                        $date2 = strtotime($dayofyear);
	                        $bymonth = date("n",$date2);
	                        $bymonthday = date("j",$date2);
	    
		                }
		                $lines[] = "RRULE:FREQ=YEARLY;BYMONTH=".$bymonth.";BYMONTHDAY=".$bymonthday;

		            }elseif($recur_every == 'every_month'){

		                $nth = gArrayItem($recurring_data,'dayofmonth1');
		                $weekday = gArrayItem($recurring_data,'dayofmonth2');

		                if($weekday == 'sunday') $byday = 'SU';
		                if($weekday == 'monday') $byday = 'MO';
		                if($weekday == 'tuesday') $byday = 'TU';
		                if($weekday == 'wednesday') $byday = 'WE';
		                if($weekday == 'thursday') $byday = 'TH';
		                if($weekday == 'saturday') $byday = 'SA';
		                $lines[] = "RRULE:FREQ=MONTHLY;BYDAY=".$byday.";BYSETPOS=".$nth;

		                //echo $cdate.' == '. $date2.'<br>'; 
		            }elseif($recur_every == 'every_week'){
		                $weekstart  = strtotime('last Sunday',strtotime($cdate));
		                $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
		                $date2      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));


		                if($dayofweek == 'sunday') $byday = 'SU';
		                if($dayofweek == 'monday') $byday = 'MO';
		                if($dayofweek == 'tuesday') $byday = 'TU';
		                if($dayofweek == 'wednesday') $byday = 'WE';
		                if($dayofweek == 'thursday') $byday = 'TH';
		                if($dayofweek == 'saturday') $byday = 'SA';

		                $lines[] = "RRULE:FREQ=MONTHLY;WEEKLY=".$byday;
		                //echo $cdate.' == '. $date2.'<br>'; 
		            }elseif($recur_every == 'every_day'){
		                $lines[] = "RRULE:FREQ=DAILY";
		            }


					$lines[] = "DTSTART:$dtstart";
					$lines[] = "DTEND:$dtend";
				}
				if(trim($description) != '') $description .= "\r\n\r\n";
				$description = wcrm_admin_url('tasks/details').'?id='.$task_number;

				$summary = gArrayItem($task,'subject');


				//$description = 'Test Description';

				$start = new DateTime('2026-06-15 17:00:00', $tz);
				$end   = new DateTime('2026-06-15 18:00:00', $tz);

				if(gArrayItem($takm,'status') == 'deleted' && gArrayItem($task,'task_type') == 'recurring'){	
					$lines[] = "STATUS:CANCELED";

				}


				$lines[] = "SUMMARY:$summary";
				$lines[] = "DESCRIPTION:$description";
				$lines[] = "END:VEVENT";
			}
			
		}

		$lines[] = "END:VCALENDAR";

		echo implode("\r\n", $lines) . "\r\n";
		exit;

	}
}