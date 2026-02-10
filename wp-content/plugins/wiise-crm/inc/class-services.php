<?php 

class wcrmServices{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete_service' && GET_Request('id') > 0){
			$this->delete_service(GET_Request('id'));
		}elseif($action == 'get_service_foods_json'){
			$this->get_service_foods_json();
		}elseif($action == 'upload_service_image'){
			$this->upload_image();
		}elseif($action == 'get_service_images_html' && GET_Request('id') > 0){
			$service = $this->get_service(GET_Request('id'))	;
			$this->get_service_images_html($service);
			die();
		}elseif($action == 'delete_service_type' && GET_Request('id') > 0){
			$this->delete_service_type(GET_Request('id'));
		}elseif($action == 'delete_service_activity' && GET_Request('id') > 0){
			$this->delete_service_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('service') > 0){
			$this->agree_inspection_date(GET_Request('service'));
		}elseif($action == 'reply_service_products_request' && GET_Request('service') > 0){
			$this->reply_service_products_request(GET_Request('service'));
		}elseif($action == 'set_service_priority'){
			$this->set_service_priority();
		}elseif($action == 'migrate_services'){
			$this->migrate_services();
		}elseif($action == 'get_add_event_services_json'){
			$this->get_add_event_services_json();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'create_service'){
			$this->create_service();
		}elseif($action == 'create_service_from_inbox'){
			$this->create_service_from_inbox();
		}elseif($action == 'save_service_step'){
			$this->save_service_step();
		}elseif($action == 'save_service_question'){
			$this->save_service_question();
		}elseif($action == 'save_services_types'){
			$this->save_services_types();
		}elseif($action == 'save_service_comment'){
			$this->save_service_comment();
		}elseif($action == 'suggest_service_inspection'){
			$this->suggest_service_inspection();
		}elseif($action == 'add_service_inspection'){
			$service_id 	= POST_Request('service_id');
			$activity_id 	= $this->add_service_inspection();
			if($activity_id > 0){
				setSuccessMsg('Added inspection date.');	
			}else{
				setErrorMsg('An error occurred');
			}
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
			die();
		}elseif($action == 'delete_service_inspection'){
			$this->delete_service_inspection();
		}elseif($action == 'edit_service_inspection'){
			$this->edit_service_inspection();
		}elseif($action == 'service_inspection_date_approval'){
			$this->service_inspection_date_approval();
		}elseif($action == 'manually_approve_service_inspection'){
			$this->manually_approve_service_inspection();
		}elseif($action == 'complete_service_inspection'){
			$this->complete_service_inspection();
		}elseif($action == 'upload_service_report'){
			$this->upload_service_report();
		}elseif($action == 'service_request_products'){
			$this->service_request_products();
		}elseif($action == 'service_products_request_approval'){
			$this->service_products_request_approval();
		}elseif($action == 'create_order_from_service'){
			$this->create_order_from_service();
		}elseif($action == 'complete_service'){
			$this->complete_service();
		}elseif($action == 'update_service_description'){
			$this->update_service_description();
		}elseif($action == 'update_service_details'){
			$this->update_service_details();
		}elseif($action == 'update_service_type'){
			$this->update_service_type();
		}elseif($action == 'mark_read'){
			$this->mark_read(POST_Request('id'));
			die();
		}elseif($action == 'mark_unread' || $action == 'mark_service_unread'){
			$this->mark_unread(POST_Request('id'));
			die();
		}elseif($action == 'mark_unimportant'){
			$this->mark_unimportant(POST_Request('id'));
			die();
		}
	}

	public function get_or_create_user($email = ''){
		global $wpdb;

		$firstname 		= trim(POST_Request('firstname'));
		$lastname 		= trim(POST_Request('lastname'));

		$user_id = 0;
		$contact = $wpdb->get_row("SELECT * FROM ".$wpdb->users." WHERE LCASE(user_email) LIKE '".strtolower($email)."' ",ARRAY_A);
		if(gArrayItem($contact,'ID') > 0){
			$user_id = $contact['ID'];
		}else{
			$random_password = wp_generate_password(12, false );

			$userdata 					= [];
			$userdata['user_email'] 	= $email;
			$userdata['display_name'] 	= $firstname.' '.$lastname;
			$userdata['user_nicename'] 	= strtolower(str_replace(" ","-",$firstname.'-'.$lastname));
			$userdata['first_name'] 	= $firstname;
			$userdata['last_name'] 		= $lastname;
			$userdata['user_login'] 	= $email;
			$userdata['user_pass']		= $random_password;
			$userdata['role'] 			= 'subscriber';

			$return = wp_insert_user($userdata);			
			if(!is_wp_error($return)){
				$user_id = $return;
			}

		}
		return $user_id;
	}

	public function create_service(){
		global $wpdb;

		$email 			= trim(POST_Request('email'));

		$user_id = $this->get_or_create_user($email);
		$created_from = (POST_Request('created_from') != '') ? POST_Request('created_from') : 'web';

		$data = array(
		    'subject'    	=> POST_Request('subject'),
		    'description'  	=> POST_Request('description'),
		    'status'   		=> 'pending',
		    'admin_id'   	=> get_current_user_id(),
		    'user_id'		=> $user_id,
		    'service_type'	=> POST_Request('service_type'),
		    'created_from'	=> $created_from,
		    'is_read'		=> 0,
		    'dateadded'		=> date("Y-m-d H:i:s"),
		    'dateupdated'	=> date("Y-m-d H:i:s")
		);

		$result = $wpdb->insert('wcrm_services',$data);
		//echo print_r_pre($result);
		$service_id = $wpdb->insert_id;


		//echo $service_id;
		//die();

		if($service_id > 0){

			wcrm_update_service_number($service_id);

			wcrm_update_service_to_be_completed_date($service_id, POST_Request('service_type'));

			$activity_data = [];
			$activity_data['action'] = 'added';	
			$activity_data['service_id'] = $service_id;
			$activity_data['admin_id'] = get_current_user_id();

			$return = $this->save_service_activity($activity_data);

			//echo print_r_pre($return);
			//die();

			setSuccessMsg('Service Case Created');

			wp_redirect(wcrm_admin_url('services/details/?id='.$service_id));
		}else{
			setErrorMsg('An error occurred');
			wp_redirect(wcrm_admin_url('services'));
		}


		die();
	}

	public function create_service_from_inbox(){
		$inbox_id = POST_Request('inbox_id');

		$inbox = get_post($inbox_id);
		$inbox = wcrm_assign_inbox_data($inbox);

		$user_id = $this->get_or_create_user(gArrayItem($inbox,'sender_email'));

		$data = array(
		    'subject'    	=> POST_Request('subject'),
		    'description'  	=> POST_Request('description'),
		    'status'   		=> 'pending',
		    'admin_id'   	=> get_current_user_id(),
		    'user_id'		=> $user_id,
		    'service_type'	=> POST_Request('service_type'),
		    'created_from'	=> 'inbox-'.$inbox_id,
		    'is_read'		=> 0,
		    'dateadded'		=> date("Y-m-d H:i:s"),
		    'dateupdated'	=> date("Y-m-d H:i:s")
		);

		$wpdb->insert('wcrm_services',$data);
		$service_id = $wpdb->insert_id;


		if (is_wp_error($service_id)) {
    		$error_message = $service_id->get_error_message();
    		setErrorMsg($error_msg);
			wp_redirect(wcrm_admin_url('dashboard/inbox'));
		}else{

			if($service_id > 0){

				if(POST_Request('date_to_complete') != ''){
					$wpdb->update('wcrm_services',['date_to_complete' => date("Y-m-d",strtotime(POST_Request('date_to_complete')))],['ID' => $service_id]);
				}else{
					wcrm_update_service_to_be_completed_date($service_id, POST_Request('service_type'));
				}

				$activity_data = [];
				$activity_data['action'] = 'added';	
				$activity_data['service_id'] = $service_id;
				$activity_data['admin_id'] = get_current_user_id();

				$return = $this->save_service_activity($activity_data);

				wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-created']);					
				update_post_meta($inbox_id,'service_id',$service_id);

				setSuccessMsg('Service Case Created');

				wp_redirect(wcrm_admin_url('services/details/?id='.$service_id));
			}else{
				setErrorMsg('An error occurred');
				wp_redirect(wcrm_admin_url('services'));
			}
		}

		echo print_r_pre($inbox);
		die();

	}

	public function get_services($filter = []){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 			= 'a.service_priority, a.dateadded';
		$order_by_pos 		= 'DESC';
		$where 				= "1 ";
		$join_inspections 	= false;

		if(gArrayItem($filter,'srch') != ''){
			$where .= " ( a.subject LIKE '%".$filter['srch']."%' OR a.description LIKE '%".$filter['srch']."%' ) ";
		}

		if(is_array(gArrayItem($filter,'exclude')) && count(gArrayItem($filter,'exclude'))){
			$where .= " AND a.ID NOT IN (".implode(",",$filter['exclude']).") ";
		}

		$user_ids = [];

		if(gArrayItem($filter,'user_id') > 0){
			array_push($user_ids,gArrayItem($filter,'user_id'));
		}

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

		if(is_array($user_ids) && count($user_ids) > 0){
			$where .= " AND a.user_id IN (".implode(",",$user_ids).") ";
		}

		if(intval(gArrayItem($filter,'admin_id')) > 0){
			$where .= " AND a.admin_id = ".$filter['admin_id']." ";
		}

		$week_start = date('Y-m-d',strtotime('last Sunday'));
		$week_end 	= date('Y-m-d', strtotime('sunday this week'));
		$today 		= date('Y-m-d');

		if(gArrayItem($filter,'today_only') == 1 || gArrayItem($filter,'filter') == 'new'){
			$where .= " AND a.dateadded >= '".$today." 00:00:00' AND a.dateadded <= '".$today." 23:59:59' ";
		}elseif(gArrayItem($filter,'this_week_only') == 1){
			$where .= " AND a.dateadded >= '".$week_start." 00:00:00' AND a.dateadded <= '".$week_end." 23:59:59' ";
		}elseif(gArrayItem($filter,'active_only') == 1){
			$where .= " AND (a.status = 'pending' OR a.status = 'order_created') ";
		}elseif(gArrayItem($filter,'unresolved_only') == 1){
			$where .= " AND (a.status = 'customer-replied' OR a.status = 'inspection_date_suggested' OR a.status = 'inspection_date_added' OR a.status = 'inspection_date_replied') ";
		}elseif(gArrayItem($filter,'resolved_only') == 1){
			$where .= " AND a.status = 'service_completed' ";
		}elseif(gArrayItem($filter,'overdue_only')){
			$where .= " AND a.date_to_complete <= '".date("Y-m-d")." 23:59:59' ";
		}elseif(gArrayItem($filter,'appointments_this_week')){
			$where .= " AND EXISTS ( 
									SELECT 1
									FROM wcrm_services_inspections c 
									WHERE a.ID = c.service_id 
									AND (c.date >= '".$week_start." 00:00:00' AND c.date <= '".$week_end." 23:59:59' ) 
									AND (c.status = 'approved' OR c.status = 'manual' OR c.status = 'added')
									) ";
		}elseif(gArrayItem($filter,'resolved_this_week')){
			$where .= " AND a.dateresolved >= '".$week_start." 00:00:00' AND a.dateresolved <= '".$week_end." 23:59:59' ";
		}

		if(gArrayItem($filter,'filter') == 'completed'){
			$where .= " AND a.status = 'service_completed' ";
		}elseif(gArrayItem($filter,'filter') == 'only_email'){
			$where .= " AND a.created_from LIKE 'inbox-%' ";
		}elseif(gArrayItem($filter,'filter') == 'only_web'){
			$where .= " AND a.created_from = 'web' ";
		}elseif(gArrayItem($filter,'filter') == 'only_leadgen'){
			$where .= " AND a.created_from = 'leadgen' ";
		}elseif(gArrayItem($filter,'filter') == 'need_action'){
			$where .= " AND a.status = 'customer-replied' ";
		}

		if(gArrayItem($filter,'service_type') != ''){
			$where .= " AND a.service_type = '".$filter['service_type']."' ";
		}

		if(is_array(gArrayItem($filter,'status'))){
			$escaped_statuses = array_map(fn($status) => "'" . addslashes($status) . "'", $filter['status']);
			$status_list = implode(',', $escaped_statuses);
			$where .= " AND a.status IN ($status_list)";
		}



		$total_services = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_services FROM wcrm_services a WHERE ".$where,ARRAY_A),'total_services');
		//echo '<br>'.$wpdb->last_query;
		$services = [];
		if(gArrayItem($filter,'total_only') != 1 && $total_services > 0){
			$services = $wpdb->get_results("SELECT * FROM wcrm_services a WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos."  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}

		return ['total_services' => $total_services, 'services' => $services];
	}

	public function get_service($id = 0){
		global $wpdb;

		$service = $wpdb->get_row("SELECT * FROM wcrm_services WHERE ID = ".$id,ARRAY_A);

		return $service;

	}

	public function get_service_from_inbox($inbox_id = 0){
		global $wpdb;

		$service = $wpdb->get_row("SELECT * FROM wcrm_services WHERE created_from LIKE 'inbox-".$inbox_id."' ORDER BY ID DESC LIMIT 1 ",ARRAY_A);
		return $service;
	}

	public function mark_read($service_id = 0){
		global $wpdb;
		if(GET_Request('type') == 'inbox'){
			update_post_meta($service_id,'is_read',1);
		}else{
			global $wpdb;
			$wpdb->update('wcrm_services',['is_read' => 1],['ID' => $service_id]);
		}
	}

	public function mark_unread($service_id){
		global $wpdb;
		if(GET_Request('type') == 'inbox'){
			update_post_meta($service_id,'is_read',0);
		}else{
			$wpdb->update('wcrm_services',['is_read' => 0],['ID' => $service_id]);
		}
	}

	public function mark_unimportant($service_id){
		global $wpdb;
		if(GET_Request('type') == 'inbox'){
			update_post_meta($service_id,'is_read',-1);
		}else{
			$wpdb->update('wcrm_services',['is_read' => -1],['ID' => $service_id]);
		}
	}


	public function get_last_admin($service_id = 0){
		$data 	= $this->get_activities(['service_id' => $service_id, 'order' => 'DESC']);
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

	public function update_service_details(){
		global $wpdb;
		$service_id = POST_Request('service_id');

		$users_class = new wcrmUsers;

		if($service_id > 0){

			$service 		= $this->get_service($service_id);
			$has_changed 	= false;

			// STATUS
			if(gArrayItem($service,'status') != POST_Request('status')){
				$has_changed = true;
				$this->update_service_status($service_id,POST_Request('status'));


				$details = [];
				$details['status'] 				= ['old' => gArrayItem($service,'status'), 'new' => POST_Request('status')];

				$activity_data = [];
				$activity_data['service_id'] 	= $service_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_status';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_service_activity($activity_data);

			}

			// ASSIGNED TO
			if(gArrayItem($service,'admin_id') != POST_Request('admin_id')){
				$has_changed = true;

				$wpdb->update('wcrm_services',['admin_id' => POST_Request('admin_id'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);

				$details = [];
				$details['admin_id'] 			= ['old' => gArrayItem($service,'admin_id'), 'new' => POST_Request('admin_id')];

				$activity_data = [];
				$activity_data['service_id'] 	= $service_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_assignee';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_service_activity($activity_data);
			}

			// SERVICE TYPE
			if(gArrayItem($service,'service_type') != POST_Request('service_type')){
				$has_changed = true;

				$wpdb->update('wcrm_services',['service_type' => POST_Request('service_type'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);

				$details = [];
				$details['service_type'] 		= ['old' => gArrayItem($service,'service_type'), 'new' => POST_Request('service_type')];

				$activity_data = [];
				$activity_data['service_id'] 	= $service_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_service_type';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_service_activity($activity_data);

			}

			// SUBJECT
			if(gArrayItem($service,'subject') != POST_Request('subject')){
				$has_changed = true;
				$wpdb->update('wcrm_services',['subject' => POST_Request('subject'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);


				$details = [];
				$details['subject'] 			= ['old' => gArrayItem($service,'subject'), 'new' => POST_Request('subject')];

				$activity_data = [];
				$activity_data['service_id'] 	= $service_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_subject';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_service_activity($activity_data);
			}

			// DATE TO COMPLETE
			$date_to_complete = get_post_meta($service_id,'date_to_complete',true);
			if(POST_Request('date_to_complete') != ''){
				$date_to_complete_new = date("Y-m-d",strtotime(POST_Request('date_to_complete')));
				if($date_to_complete != $date_to_complete_new){
					$has_changed = true;
					$wpdb->update('wcrm_services',['date_to_complete' => $date_to_complete_new, 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);


					$details = [];
					$details['date_to_complete'] 	= ['old' => $date_to_complete, 'new' => $date_to_complete_new];

					$activity_data = [];
					$activity_data['service_id'] 	= $service_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'updated_date_to_complete';	
					$activity_data['details'] 		= wcrm_jsonEncode($details);	

					$this->save_service_activity($activity_data);
				}
			}



			if($has_changed){
				setSuccessMsg('Service details updated');
			}else{
				setErrorMsg('No changes in data');
			}
		}else{
			setErrorMsg('Invalid Service Id');
		}

		wp_redirect(wcrm_admin_url('services/details/?id='.$service_id));
		die();
	}

	public function set_service_priority(){
		$priority = GET_Request('priority');
		$service_id = GET_Request('id');

		if($priority == 'critical') $priority_num = 100;
		elseif($priority == 'high') $priority_num = 75;
		elseif($priority == 'medium') $priority_num = 50;
		else $priority_num = 0;

		global $wpdb;

		$wpdb->update('wcrm_services',['service_priority' => $priority_num, 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);

		setSuccessMsg('Service priority updated');
		wp_redirect(wcrm_admin_url('services/'));
		die();
	}

	public function update_service_type(){
		global $wpdb;
		$service_id 			= POST_Request('service_id');
		$service_type 			= POST_Request('service_type');
		$default_service_type 	= POST_Request('default_service_type');

		$users_class = new wcrmUsers;

		if($service_id > 0){

			$service 		= $this->get_service($service_id);

			if($service && $service_type != '' && $service_type != $default_service_type){

				$wpdb->update('wcrm_services',['service_type' => $service_type, 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);

				$details = [];
				$details['service_type'] 		= ['old' => gArrayItem($service,'service_type'), 'new' => POST_Request('service_type')];

				$activity_data = [];
				$activity_data['service_id'] 	= $service_id;
				$activity_data['admin_id'] 		= get_current_user_id();
				$activity_data['action'] 		= 'updated_details';	
				$activity_data['details'] 		= wcrm_jsonEncode($details);	

				$this->save_service_activity($activity_data);
				
				setSuccessMsg('Service type updated');
			}else{
				setErrorMsg('No changes in data');
			}
		}else{
			setErrorMsg('Invalid Service Id');
		}

		wp_redirect(wcrm_admin_url('services/details/?id='.$service_id));
		die();
	}

	public function update_service_status($service_id = 0, $newstatus = ''){
		global $wpdb;
		$wpdb->update('wcrm_services',['status' => $newstatus, 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);
	}

	public function update_service_description(){
		global $wpdb;
		$service_id = POST_Request('service_id');

		if($service_id > 0){
			$service = $this->get_service($service_id);

			$wpdb->update('wcrm_services',['description' => POST_Request('description'), 'dateupdated' => date('Y-m-d H:i:s')],['ID' => $service_id]);

			$activity_data = [];
			$activity_data['service_id'] 	= $service_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= 'updated_service_description';	
			$activity_data['details'] 		= wcrm_jsonEncode(['old' => gArrayItem($service,'description'), 'new' => POST_Request('description')],JSON_UNESCAPED_UNICODE);	

			$this->save_service_activity($activity_data);
			
			setSuccessMsg('Service Description Updated');
		}else{
			setErrorMsg('Invalid Service Id');
		}

		wp_redirect(wcrm_admin_url('services/details/?id='.$service_id));
		die();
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

		if(gArrayItem($filter,'service_id') > 0)  $where .= " AND service_id = ". $filter['service_id'];
		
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


		$total_activities = gArrayItem($wpdb->get_row("SELECT COUNT(ID) as total_activities FROM wcrm_services_activities WHERE ".$where, ARRAY_A),"total_activities");
		if($total_activities > 0){
			$activities = $wpdb->get_results("SELECT * FROM wcrm_services_activities WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos." LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);	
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
			$activity = $wpdb->get_row("SELECT * FROM wcrm_services_activities WHERE ID = ".$filter,ARRAY_A);
		}

		
		if(gArrayItem($activity,'ID') > 0){
			$activity['action'] = stripslashes($activity['action']);
			$activity['details'] = stripslashes($activity['details']);
		}

		return $activity;
	}


	public function save_service_activity($data = []){
		global $wpdb;

		$activity_id 		= gArrayItem($data,'activity_id');
		$service_id 		= intval(gArrayItem($data,'service_id'));
		$action 			= gArrayItem($data,'action');
		$details 			= gArrayItem($data,'details');
		$admin_id 			= intval(gArrayItem($data,'admin_id'));
		$parent_id 			= intval(gArrayItem($data,'parent_id'));
		$email_sent 		= intval(gArrayItem($data,'email_sent'));

		$errors = [];

		if($service_id == 0){
			array_push($errors,'Invalid Service ID');
		}


		if(count($errors) == 0){

			$data = array(
			    'action'    	=> $action,
			    'service_id'	=> $service_id,
			    'parent_id'		=> $parent_id,
			    'admin_id' 	 	=> $admin_id,
			    'details'  		=> $details,
			    'email_sent'  	=> $email_sent,
			    'dateadded'  	=> date("Y-m-d H:i:s"),
			    'dateupdated'  	=> date("Y-m-d H:i:s")
			);

			$wpdb->insert('wcrm_services_activities',$data);
			$activity_id = $wpdb->insert_id;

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

	public function count_actions($service_id = 0){
		global $wpdb;



		$sql = "SELECT COUNT(*) as num_actions FROM wcrm_services_activities 
				WHERE service_id = ".$service_id." 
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

	public function save_service_comment(){
		global $wpdb;

		$service_id = POST_Request('service_id');
		$service 	= $this->get_service($service_id);

		if(gArrayItem($service,'ID') > 0){
			$activity_data = [];
			$parent_id  = POST_Request('parent_id');

			if(POST_Request('send_email')){
				$customer = get_user_by('ID',gArrayItem($service,'user_id'));
				if($customer){

					$message = nl2br(POST_Request('comments'));
					wcrm_send_email('customer_service_admin_commented',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $message]);
					$this->update_service_status($service_id,'waiting-on-customer');

					$activity_data['email_sent'] = 1;

				}
				setSuccessMsg('Comment posted. Email sent.');	
			}else{
				setSuccessMsg('Comment posted.');	
				$this->update_service_status($service_id,'comment-posted');
			}


			$activity_data['service_id'] 	= $service_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= 'admin_comment';	
			$activity_data['details'] 		= POST_Request('comments');
			$activity_data['parent_id'] 	= $parent_id;
		
			$this->save_service_activity($activity_data);

			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		}else{
			setErrorMsg('Invalid Service');
			wp_redirect(wcrm_admin_url('services'));
		}

		die();
	}

	public function update_activity_details($activity_id = 0, $details = []){
		global $wpdb;

		$wpdb->update('wcrm_services_activities',['details' => wcrm_jsonEncode($details,JSON_UNESCAPED_UNICODE), 'dateupdated' => date("Y-m-d H:i:s")],['ID' => $activity_id]);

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



		$total_inspections = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_inspections FROM wcrm_services_inspections b LEFT JOIN wcrm_services a ON b.service_id = a.ID  WHERE ".$where,ARRAY_A),'total_inspections');
		//echo '<br>'.$wpdb->last_query;
		$inspections = [];
		if(gArrayItem($filter,'total_only') != 1 && $total_inspections > 0){
			$inspections = $wpdb->get_results("SELECT * FROM wcrm_services_inspections b LEFT JOIN wcrm_services a ON b.service_id = a.ID WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos."  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}

		return ['total_inspections' => $total_inspections, 'inspections' => $inspections];
	}


	public function get_inspection_data($service = []){
		global $wpdb;

		if(is_array($service)) $service_id = gArrayItem($service,'ID');
		else $service_id = intval($service);

		$inspection_data = $wpdb->get_results("SELECT * FROM wcrm_services_inspections WHERE service_id = ".$service_id." ORDER BY date ASC ", ARRAY_A);
		/*
        $inspection_data = json_decode(gArrayItem($service,'inspection_data'),true);
        if(!is_array($inspection_data)) $inspection_data = [];
        if(count($inspection_data) > 0){
            usort($inspection_data, function ($a, $b) {
                return strtotime($a['date']) <=> strtotime($b['date']);
            });
		}
		*/		

		return $inspection_data;
	}

	public function update_inspection_data($service_id, $new_data){
		global $wpdb;

		foreach($new_data as $nd){

			$d = [];
			$d['date'] 			= date("Y-m-d H:i:s",strtotime(gArrayItem($nd,'date')));
			$d['activity_id'] 	= gArrayItem($nd,'activity_id');
			$d['service_id'] 	= $service_id;
			$d['event_id'] 		= gArrayItem($nd,'event_id');
			$d['status'] 		= gArrayItem($nd,'status');
			$d['tasks'] 		= json_encode(gArrayItem($nd,'tasks'));

			if(gArrayItem($nd,'ID') > 0){
				$found = true;

				$wpdb->update('wcrm_services_inspections',$d,['ID' => $nd['ID']]);
			}else{
				$wpdb->insert('wcrm_services_inspections',$d);
			}


		}

	}

	public function sync_service_inspection_with_events($service_id = 0){
		global $wpdb;

		$service 			= $this->get_service($service_id);

		if(gArrayItem($service,'ID') > 0){
		    $inspection_data 	= $this->get_inspection_data($service);


	        $company_id = 0;
	        if(gArrayItem($service,'user_id') > 0){
	        	$company_id = get_user_meta($service['user_id'],'company_id',true);
	        }

	        foreach($inspection_data as $data){

				$activity 	= $this->get_activity($data['activity_id']);

		        $details 	= json_decode(gArrayItem($activity,'details'),true);
		        $comments 	= gArrayItem($details,'comments');

	        	$status 	= $data['status'];
	        	$start 		= $data['date'];
	        	$tasks 		= json_decode($data['tasks'],true);

			    if(!is_array($tasks)) $tasks = [];

	        	if($status != 'pending-approval'){

	        		if($data['event_id'] > 0){
	        			$newdata = ['start' => $start, 'tasks' => json_encode($tasks)];
	        			if($data['status'] == 'completed') $newdata['status'] = 'completed';
	        			else $newdata['status'] = 'pending';
	        			$wpdb->update('wcrm_events',$newdata,['ID' => $data['event_id']]);
	        		}else{
						$event_data = array(
						    'subject'    		=> gArrayItem($service,'subject'),
						    'service_type'    	=> gArrayItem($service,'service_type'),
						    'description'  		=> $comments,
						    'created_by'   		=> get_current_user_id(),
						    'admin_id'			=> gArrayItem($service,'admin_id'),
						    'service_id'		=> gArrayItem($service,'ID'),
						    'user_id'			=> gArrayItem($service,'user_id'),
						    'company_id'		=> $company_id,
						    'event_type'		=> 'add_inspection',
						    'allday_event'		=> 0,
						    'start'				=> $start,
						    'end'				=> null,
						    'tasks'				=> json_encode($tasks),
						    'recurring_data'	=> '{}',
						    'dateadded'			=> date("Y-m-d H:i:s"),
						    'dateupdated'		=> date("Y-m-d H:i:s")
						);

						$result 	= $wpdb->insert('wcrm_events',$event_data);
						$event_id 	= $wpdb->insert_id;
						$wpdb->update('wcrm_services_inspections',['event_id' => $event_id],['ID' => $data['ID']]);
					}

				}

			}

		}
	}

	public function suggest_service_inspection(){
		global $wpdb;

		$service_id = POST_Request('service_id');

		$service = $this->get_service($service_id);

		if(gArrayItem($service,'ID') > 0){

			$new_status = 'inspection_date_suggested';
			$customer 	= get_user_by('ID',gArrayItem($service,'user_id'));
			$dates 		= POST_Request('inspection_date');
			$times 		= POST_Request('inspection_time');
			$tasks 		= POST_Request('todo_tasks');
			$tasks2 	= [];

			if(is_array($tasks)){
				foreach($tasks as $task){
					if(trim($task) != '') array_push($tasks2, trim($task));
				}
			}

			$dates2 = [];
	        for($i = 0; $i < count($dates); $i++){
	        	array_push($dates2,$dates[$i].' '.$times[$i]);
	        }

			$activity_data 					= [];
			$activity_data['service_id'] 	= $service_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= $new_status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['inspection_dates' => $dates2, 'tasks' => $tasks2, 'comments' => POST_Request('comments')]);
			$activity_data['email_sent'] 	= 1;
			$activity_data['parent_id'] 	= intval(POST_Request('parent_id'));
		
			$result = $this->save_service_activity($activity_data);

			$activity_id = gArrayItem($result,'activity_id');
			if($activity_id > 0){
				$activity_data['activity_id'] = $activity_id;
				if(is_array($dates) && count($dates) > 0){
			        $inspection_data = $this->get_inspection_data($service);

			        for($i = 0; $i < count($dates); $i++){
			        	array_push($inspection_data,['activity_id' => $activity_id, 'date' => $dates[$i].' '.$times[$i], 'status' => 'pending-approval', 'tasks' => $tasks2]);
			        }			        
				}

				$this->update_inspection_data($service_id, $inspection_data);
				$this->update_service_status($service_id,$new_status);
				$this->sync_service_inspection_with_events($service_id);

				if($customer){
					$message = nl2br(POST_Request('comments'));
					wcrm_send_email('customer_service_inspection_date_suggested',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'service_activity' => $activity_data, 'message' => $message]);
				}
			}



			setSuccessMsg('Suggested inspection date.');	
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		}else{
			setErrorMsg('Invalid Service');
			wp_redirect(wcrm_admin_url('services'));
		}

 
		die();
	}

	public function add_service_inspection(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$service 		= $this->get_service($service_id);
		$activity_id 	= 0;

		if(gArrayItem($service,'ID') > 0){

			$new_status = 'inspection_date_added';
			$customer 	= get_user_by('ID',gArrayItem($service,'user_id'));
			$dates 		= POST_Request('inspection_date');
			$times 		= POST_Request('inspection_time');
			$tasks 		= POST_Request('todo_tasks');
			$tasks2 	= [];

			if(is_array($tasks)){
				foreach($tasks as $task){
					if(trim($task) != '') array_push($tasks2, trim($task));
				}
			}

			$dates2 = [];
	        for($i = 0; $i < count($dates); $i++){
	        	array_push($dates2,$dates[$i].' '.$times[$i]);
	        }


			$activity_data 					= [];
			$activity_data['service_id'] 	= $service_id;
			$activity_data['admin_id'] 		= get_current_user_id();
			$activity_data['action'] 		= $new_status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['inspection_dates' => $dates2, 'tasks' => $tasks2, 'comments' => POST_Request('comments')]);
			$activity_data['email_sent'] 	= intval(POST_Request('send_email'));
			$activity_data['parent_id'] 	= intval(POST_Request('parent_id'));
		
			$result = $this->save_service_activity($activity_data);

			$activity_id = gArrayItem($result,'activity_id');
			if($activity_id > 0){
				$activity_data['activity_id'] = $activity_id;
				if(is_array($dates) && count($dates) > 0){
			        $inspection_data = $this->get_inspection_data($service);

			        for($i = 0; $i < count($dates); $i++){
			        	array_push($inspection_data,['activity_id' => $activity_id, 'date' => $dates[$i].' '.$times[$i], 'status' => 'added', 'tasks' => $tasks2]);
			        }
				}

				$this->update_inspection_data($service_id, $inspection_data);
				$this->update_service_status($service_id,$new_status);
				$this->sync_service_inspection_with_events($service_id);

				if($customer && $activity_data['email_sent'] == 1){
					$message = nl2br(POST_Request('comments'));
					wcrm_send_email('customer_service_inspection_date_added',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'service_activity' => $activity_data, 'message' => $message]);
				}
			}

		}
 	
 		return $activity_id;
	}

	public function agree_inspection_date($service_id){
		global $wpdb;

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){
			wcrm_generate_custom_page('service-inspection-date-approval');			
			$url = get_bloginfo('url').'/service-inspection-date-approval/?service='.$service_id;
			$url .= (GET_Request('activity') > 0) ? '&activity='.GET_Request('activity') : '';
			wp_redirect($url);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}

	public function reply_service_products_request($service_id){
		global $wpdb;

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){
			wcrm_generate_custom_page('service-products-requested-approval');			
			$url = get_bloginfo('url').'/service-products-requested-approval/?service='.$service_id;
			$url .= (GET_Request('activity') > 0) ? '&activity='.GET_Request('activity') : '';
			wp_redirect($url);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}


	public function service_inspection_date_approval(){
		global $wpdb;

		$dates 			= POST_Request('date');
		$service_id 	= POST_Request('service_id');
		$activity_id 	= POST_Request('activity_id');
		$comments 		= POST_Request('comments');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection_data = $this->get_inspection_data($service);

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

			$this->update_inspection_data($service_id, $inspection_data);
			$this->update_service_status($service_id,'inspection_date_replied');
			$this->sync_service_inspection_with_events($service_id);
			$wpdb->update('wcrm_services',['is_read' => 0],['ID' => $service_id]);

			if($activity_id > 0){
				$activity = $this->get_activity($activity_id);
				$parent_id = intval(gArrayItem($activity,'parent_id'));
			}else{
				$last_activity = $this->get_last_activity(['service_id' => $service_id, 'action' => 'inspection_date_suggested']);
				$parent_id = intval(gArrayItem($last_activity,'parent_id')); // get parent of last inspection date suggested
			}

			$activity_data['service_id'] = $service_id;
			$activity_data['action'] = 'inspection_date_replied';	
			$activity_data['details'] = wcrm_jsonEncode(['comments' => $comments, 'a_data' => $a_data]);
			$activity_data['parent_id'] = $parent_id;
		

			$this->save_service_activity($activity_data);


			$admin = get_user_by('ID',$service['admin_id']);
			if($admin != null){
				$customer = get_user_by('ID',$service['user_id']);
				wcrm_send_email('admin_service_inspection_date_replied',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'service' => $service, 'message' => $comments]);	
			}		

			wcrm_generate_custom_page('service-inspection-date-replied');			
			wp_redirect(get_bloginfo('url').'/service-inspection-date-replied/?service='.$service_id);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}

	public function manually_approve_service_inspection(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$comments 		= POST_Request('comments');
		$inspection_id 	= POST_Request('inspection_id');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_services_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){


        		$wpdb->update('wcrm_services_inspections',['status' => 'approved_admin'],['ID' => $inspection_id]);

        		$activity_id 		= gArrayItem($inspection,'activity_id');
        		$inspection_date 	= $inspection['date'];
	            if($inspection_date != ''){

					$this->update_service_status($service_id,'updated');
					$this->sync_service_inspection_with_events($service_id);

					$parent = $activity_id;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}


					$activity_data['service_id'] 	= $service_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_date_approved_admin';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'date' => $inspection_date]);
					$activity_data['parent_id'] 	= $parent_id;
				
					$this->save_service_activity($activity_data);


	            	setSuccessMsg('Inspection date manually approved');
					wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
					die();
	            }
	        }
	        setErrorMsg('Date not found');

		}
	    setErrorMsg('Invalid Service #');

		wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		die();
	}

	public function complete_service_inspection(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$comments 		= POST_Request('comments');
		$inspection_id 	= POST_Request('inspection_id');
		$tasks 			= POST_Request('completed_task');
		$tasks2 		= [];

		if(is_array($tasks)){
			foreach($tasks as $task){
				if(trim($task) != '') array_push($tasks2, $task);
			}
		}


		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_services_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){

        		$wpdb->update('wcrm_services_inspections',['status' => 'completed', 'tasks' => json_encode($tasks2)],['ID' => $inspection_id]);

        		$activity_id 		= gArrayItem($inspection,'activity_id');
        		$inspection_date 	= $inspection['date'];
	            if($inspection_date != ''){

					$this->update_service_status($service_id,'updated');
					$this->sync_service_inspection_with_events($service_id);

					$parent = $activity_id;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}

					$activity_data['service_id'] 	= $service_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_completed';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'date' => $inspection_date, 'tasks' => $tasks2]);
					$activity_data['parent_id'] 	= $parent_id;

					if(POST_Request('send_email')){
						$customer = get_user_by('ID',gArrayItem($service,'user_id'));
						if($customer){
							$activity_data['email_sent'] 	= 1;
						}
					}
				
					$this->save_service_activity($activity_data);

					if(gArrayItem($activity_data,'email_sent') == 1){
						wcrm_send_email('customer_service_inspection_completed',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $comments, 'inspection_date' => $inspection_date]);
					}

	            	setSuccessMsg('Inspection date completed');
					wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
					die();
	            }
	        }
	        setErrorMsg('Date not found');

		}
	    setErrorMsg('Invalid Service #');

		wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		die();
	}

	public function upload_service_report(){
		global $wpdb;

		$service_id = POST_Request('service_id');
		$comments 	= POST_Request('comments');
		$parent_id 	= POST_Request('parent_id');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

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

				$this->update_service_status($service_id,'uploaded_report');

				if($activity_id > 0){
					$activity 	= $this->get_activity($activity_id);
					$parent_id 	= intval(gArrayItem($activity,'parent_id'));
				}


				$activity_data['service_id'] 	= $service_id;
				$activity_data['admin_id']		= get_current_user_id();
				$activity_data['action'] 		= 'uploaded_report';	
				$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'report_file' => $report_file]);
				$activity_data['parent_id'] 	= $parent_id;

				$this->save_service_activity($activity_data);

            	setSuccessMsg('Report uploaded');
				wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
				die();
	        }
	        setErrorMsg('Invalid file');

		}
	    setErrorMsg('Invalid Service #');

		wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		die();
	}

	public function delete_service_inspection(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$inspection_id 	= POST_Request('inspection_id');
		$comments 		= POST_Request('comments');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_services_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){

	        	$wpdb->delete('wcrm_services_inspections',['ID' => $inspection_id]);
	        	if(gArrayItem($inspection,'event_id') > 0){ // DELETE ACTIVITY
	        		$wpdb->delete('wcrm_events',['ID' => $inspection['event_id']]);
	        		$wpdb->delete('wcrm_events_activities',['event_id' => $inspection['event_id']]);
	        		$wpdb->delete('wcrm_events_meta',['event_id' => $inspection['event_id']]);
	        	}

        		$activity_id 		= gArrayItem($inspection,'activity_id');
        		$inspection_date 	= $inspection['date'];
	            if($inspection_date != ''){

					$this->update_service_status($service_id,'updated');

					$parent = $activity_id;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}

					$activity_data 					= [];
					$activity_data['service_id'] 	= $service_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_date_deleted';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'date' => $inspection_date]);
					$activity_data['parent_id'] 	= $parent_id;
				
					if(POST_Request('send_email')){
						$customer = get_user_by('ID',gArrayItem($service,'user_id'));
						if($customer){
							$activity_data['email_sent'] 	= 1;
						}
					}

					$this->save_service_activity($activity_data);

					if(gArrayItem($activity_data,'email_sent') == 1){
						wcrm_send_email('customer_service_inspection_date_deleted',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $comments, 'inspection_date' => $inspection_date]);
					}



	            	setSuccessMsg('Inspection date deleted');
					wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
					die();
	            }
	        }
	        setErrorMsg('Date not found');

		}
	    setErrorMsg('Invalid Service #');

		wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		die();
	}

	public function edit_service_inspection($redirect = true){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$inspection_id 	= POST_Request('inspection_id');
		$comments 		= POST_Request('comments');
		$new_date 		= POST_Request('inspection_date');
		$new_time 		= POST_Request('inspection_time');
		$todo_tasks 	= POST_Request('todo_tasks');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0 && $new_date != '' && $new_time != ''){

	        $inspection = $wpdb->get_row("SELECT * FROM wcrm_services_inspections WHERE ID = ".$inspection_id, ARRAY_A);
	        if(gArrayItem($inspection,'ID') > 0){

	        	$newdata = ['date' => $new_date.' '.$new_time];

	        	if(is_array($todo_tasks) && count($todo_tasks) > 0) $newdata['tasks'] = json_encode($todo_tasks);

        		$wpdb->update('wcrm_services_inspections',$newdata,['ID' => $inspection_id]);

        		$activity_id 			= gArrayItem($inspection,'activity_id');
		        $inspection_date 		= $new_date.' '.$new_time;
	            $inspection_date_old 	= gArrayItem($inspection,'date');

	            if($inspection_date != ''){

					$this->update_service_status($service_id,'updated');
					$this->sync_service_inspection_with_events($service_id);

					$parent_id = 0;
					if($activity_id > 0){
						$activity 	= $this->get_activity($activity_id);
						$parent_id 	= intval(gArrayItem($activity,'parent_id'));
					}

					$activity_data 					= [];
					$activity_data['service_id'] 	= $service_id;
					$activity_data['admin_id'] 		= get_current_user_id();
					$activity_data['action'] 		= 'inspection_date_updated';	
					$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'old_date' => $inspection_date_old, 'new_date' => $inspection_date]);
					$activity_data['parent_id'] 	= $parent_id;
				
					if(POST_Request('send_email')){
						$customer = get_user_by('ID',gArrayItem($service,'user_id'));
						if($customer){
							$activity_data['email_sent'] 	= 1;
						}
					}

					$this->save_service_activity($activity_data);

					if(gArrayItem($activity_data,'email_sent') == 1){
						wcrm_send_email('customer_service_inspection_date_updated',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $comments, 'inspection_date' => $inspection_date,  'old_inspection_date' => $inspection_date_old]);
					}


					if($redirect){
		            	setSuccessMsg('Inspection date updated');
						wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
						die();
					}
	            }
	        }
	        setErrorMsg('Date not found');

		}

		if($redirect){
		    setErrorMsg('Invalid Service #');
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
			die();
		}
	}


	public function service_request_products(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$comments 		= POST_Request('comments');
		$prodId 		= POST_Request('prodId');
		$prodName 		= POST_Request('prodName');
		$prodQty 		= POST_Request('prodQty');
		$prodPrice 		= POST_Request('prodPrice');
		$notification 	= POST_Request('notification');
		$parent_id 		= POST_Request('parent_id');

		if($notification == 'ask_approval'){
			$status 	= 'products_requested';
			$msg 		= 'Service Product(s) Requested';
			$email_sent = 1;
		}else{
			$status 	= 'products_added';
			$msg 		= 'Service Product(s) Added';
			$email_sent = ($notification == 'notify_only') ? 1 : 0;
		}

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){


			$this->update_service_status($service_id,$status);

			$activity_data['service_id'] 	= $service_id;
			$activity_data['action'] 		= $status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments]);
			$activity_data['email_sent'] 	= $email_sent;
			$activity_data['status'] 		= 'pending';
			$activity_data['parent_id'] 	= intval($parent_id);
		
			$return = $this->save_service_activity($activity_data);

			$activity_id = gArrayItem($return,'activity_id');

			if($activity_id > 0){
				if(is_array($prodId)){
					for($i = 0; $i < count($prodId); $i++){
						$prodData = [
									'service_id' => $service['ID'], 
									'activity_id' => $activity_id,  
									'product_id' => $prodId[$i], 
									'product_name' => gArrayItem($prodName,$i), 
									'qty' => gArrayItem($prodQty,$i), 
									'price' => gArrayItem($prodPrice,$i),
									'status' => ($notification == 'ask_approval') ? 'pending-approval' : 'added'
									];
						$wpdb->insert('wcrm_services_products',$prodData);
					}
				}
			}

			if($notification == 'ask_approval' || $notification == 'notify_only'){
				$activity_data['activity_id'] = $activity_id;

				if($notification == 'ask_approval') $template = 'customer_service_products_requested';
				else $template = 'customer_service_products_added';

				$customer = get_user_by('ID',gArrayItem($service,'user_id'));
				$service['service_activity'] = $activity_data;


				if($customer){
					wcrm_send_email($template,['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $comments]);
				}


			}


			setSuccessMsg($msg);
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);

		}
	
	}

	public function service_products_request_approval(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$activity_id 	= POST_Request('activity_id');
		$comments 		= POST_Request('comments');
		$reply_status	= POST_Request('reply_status');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

			$this->update_service_status($service_id,'product_request_replied');

			$activity = $this->get_activity($activity_id);
			if($activity){
				$wpdb->update('wcrm_services_products',['status' => $reply_status],['service_id' => $service_id, 'activity_id' => $activity_id]);
			}


			$activity_data['service_id'] 	= $service_id;
			$activity_data['action'] 		= 'product_request_'.$reply_status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'reply_status' => $reply_status]);
			$activity_data['email_sent'] 	= 0;
			$activity_data['parent_id'] 	= $activity_id;
		
			$this->save_service_activity($activity_data);


			$admin = get_user_by('ID',$service['admin_id']);
			if($admin != null){
				$customer = get_user_by('ID',$service['user_id']);
				wcrm_send_email('admin_service_product_requested_replied',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'service' => $service, 'message' => $comments, 'reply_status' => $reply_status]);	
			}		

			wcrm_generate_custom_page('service-products-requested-'.$reply_status);			
			wp_redirect(get_bloginfo('url').'/service-products-requested-'.$reply_status.'/?service='.$service_id);

		}else{
			wp_redirect(get_bloginfo('url'));
		}

		die();
	}

	public function create_order_from_service(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$comments 		= POST_Request('comments');
		$activity_id 	= POST_Request('activity_id');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){


		 	$orderdata = array(
		        'post_title'    => 'Service #'.wcrm_get_service_number($service)." Order",
		        'post_content'  => '',
		        'post_status'   => 'pending', // or 'draft' for unpublished
		        'post_author'   => get_current_user_id(),         // User ID of the author
		        'post_type' 	=> 'wcrm_orders'
		    );

		    $order_id = wp_insert_post($orderdata,true);

			if($order_id > 0){
				$this->update_service_status($service_id,'order_created');

			    $activity 	= $this->get_activity($activity_id);
			    $details 	= json_decode(gArrayItem($activity,'details'),true);
			    $prods 		= gArrayItem($details,'products');

			    if(!is_array($prods)) $prods = [];

			    update_post_meta($order_id,'service_id',$service_id);
			    update_post_meta($order_id,'products',wcrm_jsonEncode($prods));

			    $activity_data 					= [];
				$activity_data['service_id'] 	= $service_id;
				$activity_data['action'] 		= 'order_created';	
				$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'order_id' => $order_id]);
				$activity_data['parent_id'] 	= $activity_id;
			
				if(POST_Request('send_email')){
					$customer = get_user_by('ID',gArrayItem($service,'user_id'));
					if($customer){
						$activity_data['email_sent'] = 1;
					}
					$service['activity_data'] = $activity_data;
				}

				$this->save_service_activity($activity_data);
				
				if(gArrayItem($activity_data,'email_sent') == 1){
						wcrm_send_email('customer_service_order_created',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $comments]);
				}

				setSuccessMsg('Service Products Order Created.');
			}
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);

		}
		die();
	}

	public function complete_service(){
		global $wpdb;

		$service_id 	= POST_Request('service_id');
		$comments 		= POST_Request('comments');
		$activity_id 	= POST_Request('activity_id');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

			$this->update_service_status($service_id,'service_completed');
			$wpdb->update('wcrm_services',['dateresolved' => date("Y-m-d H:i:s"), 'dateupdated' => date("Y-m-d H:i:s") ],['ID' => $service_id]);

			$activity_data['service_id'] 	= $service_id;
			$activity_data['action'] 		= 'service_completed';	
			$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments]);

			if(POST_Request('send_email')){
				$customer = get_user_by('ID',gArrayItem($service,'user_id'));
				if($customer){
					$activity_data['email_sent'] = 1;
				}
				$service['activity_data'] = $activity_data;
			}

			$this->save_service_activity($activity_data);
			
			if(gArrayItem($activity_data,'email_sent') == 1){
				wcrm_send_email('customer_service_completed',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'message' => $comments]);
			}

			setSuccessMsg('Service Completed.');
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);

		}
		die();
	}


	public function delete_service($id = 0, $redirect = true){
		global $wpdb;

		$service = $this->get_service($id);
		$created_from = gArrayItem($service,'created_from');

		if(strpos($created_from,'inbox-') !== false){
			$inbox_id = str_replace('inbox-','',$created_from);
			if($inbox_id > 0){
				wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-deleted']);					
			}
		}

		$events_class = new wcrmEvents;

		// GET ACTIVITIES
	    $activities = $wpdb->get_results("SELECT ID FROM wcrm_services_activities WHERE service_id = ".$id, ARRAY_A);
	    foreach($activities as $activity){
	    	// GET EVENTS UNDER THE ACTIVITY (ADDED VIA INSPECTION)
	    	$events = $wpdb->get_results("SELECT * FROM wcrm_events_meta WHERE meta_key = 'service_activity_id' AND meta_value = ".$activity['ID'],ARRAY_A);
	    	foreach($events as $event){
	    		$events_class->delete_event($event['event_id'],false);
	    	}
	    }
	    

	    $wpdb->delete('wcrm_services_activities',['service_id' => $id]);
	    $wpdb->delete('wcrm_services',['ID' => $id]);

		if($redirect){
			setSuccessMsg('Service Deleted Successfully');
			wp_redirect(wcrm_admin_url('services'));
			die();
		}
	}

	public function delete_service_activity($id = 0, $redirect = true){
		global $wpdb;

		$activity = $this->get_activity($id);

		$events_class = new wcrmEvents;
    	$events = $wpdb->get_results("SELECT * FROM wcrm_events_meta WHERE meta_key = 'service_activity_id' AND meta_value = ".$id,ARRAY_A);
    	foreach($events as $event){
    		$events_class->delete_event($event['event_id'],false);
    	}


	    $wpdb->delete('wcrm_services_activities',['ID' => $id]);

	    if($redirect){
			setSuccessMsg('Service Activity Deleted');
			wp_redirect(wcrm_admin_url('services/details?id='.$activity['service_id']));
			die();
		}
	}



##########################################
# IMAGES
##########################################

	public function upload_image(){
		global $wpdb;

		$service_id = GET_Request('id');
		$service = $this->get_service($service_id);

		if(gArrayItem($service,'ID') > 0){


			$images = wcrm_get_service_images($service);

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
						update_post_meta($service_id,'images',wcrm_jsonEncode($images));

						//echo print_r_pre($images);
					}

				}		
			}
		}
		die();
	}

	function get_service_images_html($service = []){
		$images = wcrm_get_service_images($service);
	    //echo '<pre>'.print_r($images,true).'</pre>';
	    if(count($images) > 0){ 
	        ?>
	        <ul id="imagesTable">
	            <?php 
	            foreach($images as $img){
	                if(gArrayItem($img,'thumb') != ''){
	                    $primary_class  = '';
	                    $primary_url    = wcrm_admin_url().'?action=set_service_primary_img&id='.$service['ID'].'&img='.$img['image_id'];
	                    $primary_click  = "return confirm('Set as Primary Image?')";
	                    if(gArrayItem($img,'order') == -100){
	                        $primary_class  = 'text-success';
	                        $primary_url    = '#';
	                        $primary_click  = '';
	                    }

	                    $caption = gArrayItem($img,'caption');
	                    ?>
	                    <li class="filtr-item service_img mb-1 bg-white" data-category="" data-sort="">
	                    	<input type="hidden" name="images_url[]" value="<?php echo $img['thumb'] ?>" >
	                    	<input type="hidden" name="images_id[]" value="<?php echo $img['image_id'] ?>" >
	                        <div class="border p-2">
	                            <div class="row">
	                                <div class="col-6 pr-1">
		                                <a href="<?php echo $img['thumb'] ?>" class="service_img-thumb" data-toggle="lightbox"  >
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
		                                    	<a href="<?php echo wcrm_admin_url().'?action=delete_service_image&id='.$service['ID'].'&img='.$img['image_id'] ?>" title="Delete" class="delete_img"  onclick="return deleteImage(this)"  ><i class="fa fa-trash" style="font-size:18px"></i></a>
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

	function delete_service_image($service_id = 0, $image_id = 0){
		$service = $this->get_service($service_id);
		$images = wcrm_get_service_images($service);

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
			update_post_meta($service_id,'images',wcrm_jsonEncode($images));
		}
		die();
	}




	##################################
	// UNASSIGNED
	##################################


	public function get_inbox($filter = []){

		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$m_query 				= [];
		$args 					= [];
		$args['post_type'] 		= WCRM_INBOX_POST_TYPE;
		$args['posts_per_page'] = $per_page;
		$args['offset'] 		= $offset;
		$args['orderby'] 		= ['menu_order' => 'DESC', 'modified' => 'DESC'];

		if(gArrayItem($filter,'srch') != '') $args['s'] = $filter['src'];


		if(is_array(gArrayItem($filter,'exclude')) && count(gArrayItem($filter,'exclude'))){
			$args['post__not_in'] = gArrayItem($filter,'exclude');
		}


		$user_ids = [];

		if(gArrayItem($filter,'user_id') > 0){
			array_push($user_ids,gArrayItem($filter,'user_id'));
		}

		$user_level = wcrm_get_logged_user_level();
		if($user_level == 'premium'){
			$company_id = get_user_meta(get_current_user_id(),'company_id',true);
			if($company_id > 0){
				$args = [
				    'meta_key'   => 'company_id', // Replace with the meta key you're targeting
				    'meta_value' => $company_id, // Replace with the meta value you're filtering by
				    'fields'     => 'ID', // Fetch only user IDs
				];

				// Query users
				$query_c = new WP_User_Query($args);

				// Get user IDs
				$user_ids = $query_c->get_results();


			}
		}

		if(is_array($user_ids) && count($user_ids) > 0){
			array_push($m_query,array('key' => 'user_id', 'value' => $user_ids, 'compare' => 'IN' ));
		}


		if(count($m_query) > 0) $args['meta_query'] = array_merge(array('relation' => 'OR'), $m_query);

		if(gArrayItem($args,'post_status') == '') $args['post_status'] = 'any';

		//echo print_r_pre($args);

		$query = new WP_Query($args);	

		// Get the raw SQL query
		//$sql_query = $query->request;

		// Output the SQL query
		//echo '<pre>' . esc_html($sql_query) . '</pre>';

		$rows = [];

		if(gArrayItem($filter,'total_only') != 1){
			$rows2 = [];
			if ($query->have_posts()) {
				$rows = $query->posts;
	       	}
			for($i = 0; $i < count($rows); $i++){
		       	//echo print_r_pre($services[$i]);
				$rows[$i] = wcrm_assign_inbox_data($rows[$i]);
			}
		}

		$total_rows = $query->found_posts;

		return ['total_rows' => $total_rows, 'rows' => $rows];
	}











	##################################
	// EXTRA
	##################################

	public function get_services_old($filter = []){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$m_query 				= [];
		$args 					= [];
		$args['post_type'] 		= WCRM_SERVICE_POST_TYPE;
		$args['posts_per_page'] = $per_page;
		$args['offset'] 		= $offset;
		$args['orderby'] 		= ['menu_order' => 'DESC', 'modified' => 'DESC'];

		if(gArrayItem($filter,'srch') != '') $args['s'] = $filter['src'];

		//die('per_page = '.$per_page);


		if(is_array(gArrayItem($filter,'exclude')) && count(gArrayItem($filter,'exclude'))){
			$args['post__not_in'] = gArrayItem($filter,'exclude');
		}


		$user_ids = [];

		if(gArrayItem($filter,'user_id') > 0){
			array_push($user_ids,gArrayItem($filter,'user_id'));
		}

		$user_level = wcrm_get_logged_user_level();
		if($user_level == 'premium'){
			$company_id = get_user_meta(get_current_user_id(),'company_id',true);
			if($company_id > 0){
				$args = [
				    'meta_key'   => 'company_id',
				    'meta_value' => $company_id, 
				    'fields'     => 'ID', 
				];

				// Query users
				$query_c = new WP_User_Query($args);

				// Get user IDs
				$user_ids = $query_c->get_results();


			}
		}

		if(is_array($user_ids) && count($user_ids) > 0){
			array_push($m_query,array('key' => 'user_id', 'value' => $user_ids, 'compare' => 'IN' ));
		}

		if(intval(gArrayItem($filter,'admin_id')) > 0){
			array_push($m_query,array('key' => 'admin_id', 'value' => gArrayItem($filter,'admin_id')));
		}

		if(gArrayItem($filter,'today_only') == 1 || gArrayItem($filter,'filter') == 'new'){
			$today = date('Y-m-d');
			$args['date_query'] = array(
							        array(
							            'after'     => $today . ' 00:00:00', // Start of today
							            'before'    => $today . ' 23:59:59', // End of today
							            'inclusive' => true, // Include posts on boundary dates
							        ),
    							);
		}elseif(gArrayItem($filter,'this_week_only') == 1){
			$week_start = date('Y-m-d',strtotime('last Sunday'));
			$week_end 	= date('Y-m-d', strtotime('sunday this week'));
			$args['date_query'] = array(
							        array(
							            'after'     => $week_start . ' 00:00:00', // Start of today
							            'before'    => $week_end . ' 23:59:59', // End of today
							            'inclusive' => true, // Include posts on boundary dates
							        ),
    							);
		}elseif(gArrayItem($filter,'active_only') == 1){
			$args['post_status'] = ['pending','order_created'];
		}elseif(gArrayItem($filter,'unresolved_only') == 1){
			$args['post_status'] = ['customer-replied','inspection_date_suggested', 'inspection_date_added', 'inspection_date_replied'];

		}elseif(gArrayItem($filter,'resolved_only') == 1){
			$args['post_status'] = 'service_completed';
		}elseif(gArrayItem($filter,'overdue_only')){
			array_push($m_query, array( 'key'     => 'date_to_complete',  'value'   => date("Y-m-d"),    'compare' => '<=', 'type'    => 'DATE'));
		}

		if(gArrayItem($filter,'filter') == 'completed'){
			$args['post_status'] = 'service_completed';
		}elseif(gArrayItem($filter,'filter') == 'only_email'){
			array_push($m_query,array('key' => 'created_from', 'value' => 'email'));
		}elseif(gArrayItem($filter,'filter') == 'only_web'){
			array_push($m_query,array('key' => 'created_from', 'value' => 'web'));
		}elseif(gArrayItem($filter,'filter') == 'need_action'){
			$args['post_status'] = ['customer-replied'];
		}


		if(gArrayItem($filter,'priority') != ''){

			array_push($m_query,array('key' => 'service_priority', 'value' => $filter['priority']));
		}

		if(count($m_query) > 0){
			$relation = (gArrayItem($filter,'relation')) ? $filter['relation'] : 'OR';
			$args['meta_query'] = array_merge(array('relation' => $relation), $m_query);
		}

		if(gArrayItem($args,'post_status') == '') $args['post_status'] = 'any';

		echo print_r_pre($args);

		$query = new WP_Query($args);	

		// Get the raw SQL query
		//$sql_query = $query->request;

		// Output the SQL query
		//echo '<pre>' . esc_html($sql_query) . '</pre>';

		$services = [];

		if(gArrayItem($filter,'total_only') != 1){
			if ($query->have_posts()) {
				$services = $query->posts;
	       	}
			for($i = 0; $i < count($services); $i++){
		       	//echo print_r_pre($services[$i]);
				$services[$i] = wcrm_assign_service_data($services[$i]);
			}
		}

		$total_services = $query->found_posts;

		return ['total_services' => $total_services, 'services' => $services];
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

		if(gArrayItem($filter,'service_id') > 0) $args['post_parent']	= $filter['service_id'];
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
				$activities[$i] = wcrm_assign_service_activity_data($activities[$i]);
			}
       	}

		$total_activities = $query->found_posts;


		return ['total_activities' => $total_activities, 'activities' => $activities];
	}

	function migrate_services(){
		global $wpdb;
		$filter             = ['per_page' => 1000, 'pgnum' => 1];
		$data               = $this->get_services_old($filter);
		$services           = gArrayItem($data,'services');

		echo print_r_pre($services);
		//die();

		foreach($services as $service){
			$data = [];
			$data['subject'] 			= gArrayItem($service,'subject');
			$data['description'] 		= gArrayItem($service,'description');
			$data['dateadded'] 			= gArrayItem($service,'dateadded');
			$data['dateupdated'] 		= gArrayItem($service,'dateupdated');
			$data['service_priority'] 	= gArrayItem($service,'service_priority');
			$data['service_type'] 		= gArrayItem($service,'service_type');
			$data['user_id'] 			= gArrayItem($service,'user_id');
			$data['admin_id'] 			= gArrayItem($service,'admin_id');
			$data['is_read'] 			= gArrayItem($service,'is_read');
			$data['created_from'] 		= gArrayItem($service,'created_from');
			//$data['inspection_data'] 	= gArrayItem($service,'inspection_data');
			$data['status'] 			= gArrayItem($service,'status');
			$data['date_to_complete'] 	= gArrayItem($service,'date_to_complete');

			//$wpdb->show_errors();
			$result = $wpdb->insert('wcrm_services',$data);
			//$wpdb->print_error();

			$service_id = 0;
			if ($result === false) {
    			echo "Error inserting service!";
				echo $wpdb->last_query;
				$wpdb->print_error();
   			}else{
    			$service_id = $wpdb->insert_id;
				echo 'service_id = '.$service_id;
   			}

   			echo 'Orig Service: '.$service['ID'].'<br>';
   			echo 'New Service: '.$service_id.'<br>';

			if($service_id > 0){

				$inspection_data = json_decode(gArrayItem($service,'inspection_data'),true);
				foreach($inspection_data as $d){
					if(is_array($d)){
						$date 	= date("Y-m-d H:i:s",strtotime(gArrayItem($d,'date')));
						$status = gArrayItem($d,'status');
						$tasks = gArrayItem($d,'tasks');
						$act_id = gArrayItem($d,'activity_id');
					}else{
						$date 	= date("Y-m-d H:i:s",strtotime($d));
						$status = '';
						$tasks = '';
						$act_id = 0;
					}

					$data6 = [];
					$data6['service_id'] = $service_id;
					$data6['activity_id'] = $act_id;
					$data6['status'] = $status;
					$data6['tasks'] = $tasks;
					$data6['date'] = $date;

					$wpdb->insert('wcrm_services_inspections',$data6);
				}


				$data2 = $this->get_activities_old(['service_id' => gArrayItem($service,'ID')]);
				$activities = gArrayItem($data2,'activities');

				//echo print_r_pre($activities);
				echo '<ol>';
				foreach($activities as $activity){

					echo '<li>';

					$data3 = [];
					$data3['action'] 		= gArrayItem($activity,'action');
					$data3['service_id'] 	= $service_id;
					$data3['details'] 		= gArrayItem($activity,'details');
					$data3['dateadded'] 	= gArrayItem($activity,'dateadded');
					$data3['dateupdated'] 	= gArrayItem($activity,'dateupdated');
					$data3['status'] 		= gArrayItem($activity,'status');
					$data3['admin_id'] 		= gArrayItem($activity,'admin_id');
					$data3['parent_id'] 	= 0;
					$data3['email_sent'] 	= gArrayItem($activity,'email_sent');

					$result2 = $wpdb->insert('wcrm_services_activities',$data3);
					if ($result2 === false) {
		    			echo "Error inserting activity!";
						echo $wpdb->last_query;
						$wpdb->print_error();
		   			}else{
		    			$activity_id = $wpdb->insert_id;

						echo 'Orig Activity:'.$activity['ID'].'<br>';

						if($activity_id > 0){
							echo 'New Activity:'.$activity['ID'].'<br>';

							$data4 = $this->get_activities_old(['service_id' => gArrayItem($service,'ID'),'parent_id' => $activity['ID']]);
							$activities2 = gArrayItem($data4,'activities');

							//echo print_r_pre($activities2);
							echo '<ol>';
							foreach($activities2 as $activity2){

								$data5 = [];
								$data5['action'] 		= gArrayItem($activity2,'action');
								$data5['service_id'] 	= $service_id;
								$data5['details'] 		= gArrayItem($activity2,'details');
								$data5['dateadded'] 	= gArrayItem($activity2,'dateadded');
								$data5['dateupdated'] 	= gArrayItem($activity2,'dateupdated');
								$data5['status'] 		= gArrayItem($activity2,'status');
								$data5['admin_id'] 		= gArrayItem($activity2,'admin_id');
								$data5['parent_id'] 	= $activity_id;
								$data5['email_sent'] 	= gArrayItem($activity2,'email_sent');

								$result2 = $wpdb->insert('wcrm_services_activities',$data5);
				    			$activity_id2 = $wpdb->insert_id;
		
								echo '<li>';
								echo 'Orig Activity:'.$activity2['ID'].'<br>';
								echo 'New Activity:'.$activity_id2.'<br>';
								echo '</li>';
							}
							echo '</ol>';

						}

		   			}

		   			echo '</li>';
				}
				echo '</ol>';
			}

			echo '<hr>';
		}
		die();
	}


	public function get_add_event_services_json(){
		global $wpdb, $wcrm_admins;

		header('Content-Type: application/json');

		$users_class = new wcrmUsers;
		$companies_class = new wcrmCompanies;

		$service_id = GET_Request('service');

		$sql = "SELECT ID, service_num, user_id FROM wcrm_services WHERE ID = ".$service_id." ORDER BY dateadded DESC LIMIT 20 ";
		$services = $wpdb->get_results($sql,ARRAY_A);
		for($i = 0; $i < count($services);$i++){
			$services[$i]['customer_firstname'] = '';
			$services[$i]['customer_lastname'] = '';
			$services[$i]['company_id'] = 0;
			$services[$i]['company_name'] = '';
			if($services[$i]['user_id'] > 0){
				$user = $users_class->get_user($services[$i]['user_id']);
				$services[$i]['customer_firstname'] = gArrayItem($user,'firstname');
				$services[$i]['customer_lastname'] 	= gArrayItem($user,'lastname');
				
				$company_id = get_user_meta($services[$i]['user_id'],'company_id',true);
				$services[$i]['company_id'] = $company_id;
				if($company_id > 0){
					$company = $companies_class->get_company($company_id);
					$services[$i]['company_name'] = gArrayItem($company,'post_title');
				}
			}
		}
		echo json_encode($services);
		die();
	}


}