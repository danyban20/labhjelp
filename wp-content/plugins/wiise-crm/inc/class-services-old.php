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
			$this->add_service_inspection();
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
		}elseif($action == 'mark_unread'){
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

		$post_data = array(
		    'post_title'    => POST_Request('subject'),
		    'post_type' 	=> WCRM_SERVICE_POST_TYPE,
		    'post_content'  => POST_Request('description'),
		    'post_status'   => 'pending',
		    'post_author'   => get_current_user_id()
		);

		$service_id = wp_insert_post($post_data);

		if (is_wp_error($service_id)) {
    		$error_message = $service_id->get_error_message();
    		setErrorMsg($error_msg);
			wp_redirect(wcrm_admin_url('services/'));
		}else{

			if($service_id > 0){
				update_post_meta($service_id,'service_type',POST_Request('service_type'));
				update_post_meta($service_id,'user_id',$user_id);
				update_post_meta($service_id,'admin_id',get_current_user_id());
				update_post_meta($service_id,'is_read',0);
				update_post_meta($service_id,'created_from','web');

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

		}

		die();
	}

	public function create_service_from_inbox(){
		$inbox_id = POST_Request('inbox_id');

		$inbox = get_post($inbox_id);

		$inbox = wcrm_assign_inbox_data($inbox);


		$user_id = $this->get_or_create_user(gArrayItem($inbox,'sender_email'));

		$post_data = array(
		    'post_title'    => gArrayItem($inbox,'subject'),
		    'post_type' 	=> WCRM_SERVICE_POST_TYPE,
		    'post_content'  => gArrayItem($inbox,'description'),
		    'post_status'   => 'pending',
		    'post_author'   => get_current_user_id()
		);

		$service_id = wp_insert_post($post_data);


		if (is_wp_error($service_id)) {
    		$error_message = $service_id->get_error_message();
    		setErrorMsg($error_msg);
			wp_redirect(wcrm_admin_url('dashboard/inbox'));
		}else{

			if($service_id > 0){

				update_post_meta($service_id,'service_type',POST_Request('service_type'));
				update_post_meta($service_id,'user_id',$user_id);
				update_post_meta($service_id,'admin_id',intval(POST_Request('admin_id')));
				update_post_meta($service_id,'is_read',0);
				update_post_meta($service_id,'created_from','inbox-'.$inbox_id);

				if(POST_Request('date_to_complete') != ''){
					update_post_meta($service_id,'date_to_complete',date("Y-m-d",strtotime(POST_Request('date_to_complete'))));
				}else{
					wcrm_update_service_to_be_completed_date($service_id, POST_Request('service_type'));
				}

				$activity_data = [];
				$activity_data['action'] = 'added';	
				$activity_data['service_id'] = $service_id;
				$activity_data['admin_id'] = get_current_user_id();

				$return = $this->save_service_activity($activity_data);

				//echo print_r_pre($return);
				//die();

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

		if(count($m_query) > 0) $args['meta_query'] = array_merge(array('relation' => 'OR'), $m_query);

		if(gArrayItem($args,'post_status') == '') $args['post_status'] = 'any';

		//echo print_r_pre($args);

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

	public function get_service($id = 0){
		global $wpdb;


		$service = get_post($id);
		if($service){
			$service = wcrm_assign_service_data($service);
		}

		return $service;
	}

	public function get_service_from_inbox($inbox_id = 0){
		global $wpdb;

		$meta = $wpdb->get_row("SELECT * FROM $wpdb->postmeta WHERE meta_key = 'created_from' AND meta_value LIKE 'inbox-".$inbox_id."' ORDER BY meta_id DESC LIMIT 1 ",ARRAY_A);
		if(gArrayItem($meta,'meta_id') > 0){
			$service = $this->get_service(gArrayItem($meta,'post_id'));
			return $service;	
		}
		return null;
	}

	public function mark_read($service_id = 0){
		update_post_meta($service_id,'is_read',1);
	}

	public function mark_unread($service_id){
		update_post_meta($service_id,'is_read',0);
	}

	public function mark_unimportant($service_id){
		update_post_meta($service_id,'is_read',-1);
	}


	public function get_last_admin($service_id = 0){
		$return 	= $this->get_activities(['service_id' => $service_id, 'order' => 'DESC']);
		$activities = gArrayItem($return,'activities');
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

				update_post_meta($service_id,'admin_id',POST_Request('admin_id'));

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
				update_post_meta($service_id,'service_type',POST_Request('service_type'));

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
				$update_post = array(
				    'ID'           	=> $service_id,
				    'post_title' 	=> POST_Request('subject'),
				);

				wp_update_post($update_post);			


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
					update_post_meta($service_id,'date_to_complete',$date_to_complete_new);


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

		$wpdb->update($wpdb->posts,['menu_order' => $priority_num,'post_modified' => date('Y-m-d H:i:s')],['ID' => $service_id]);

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

				update_post_meta($service_id,'service_type',$service_type);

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
		$update_post = array(
		    'ID'           	=> $service_id,
		    'post_status' 	=> $newstatus,
		);

		wp_update_post($update_post);					
	}

	public function update_service_description(){
		global $wpdb;
		$service_id = POST_Request('service_id');

		if($service_id > 0){
			$service = $this->get_service($service_id);


			$update_post = array(
			    'ID'           	=> $service_id,
			    'post_content' 	=> POST_Request('description'),
			);

			wp_update_post($update_post);			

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
			$activity = get_post($filter);
			if($activity){
				$activity = wcrm_assign_service_activity_data($activity);
			}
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

			$new_post = array(
			    'post_title'    => $action,
			    'post_type' 	=> WCRM_SERVICE_ACTIVITY_POST_TYPE,
			    'post_parent'	=> $service_id,
			    'post_content'  => $details,
			    'post_status'   => 'publish', // 'draft', 'pending', or 'private' are also options
			);


			$activity_id = wp_insert_post($new_post);



			if (is_wp_error($activity_id)) {
			    $error_message = $activity_id->get_error_message();
				array_push($errors,'Error saving activity. '.$error_message);
			}else{

				update_post_meta($activity_id, 'admin_id', $admin_id);
				update_post_meta($activity_id, 'parent_id', $parent_id);
				update_post_meta($activity_id, 'email_sent', $email_sent);

				wp_update_post(['ID' => $service_id]); // UPDATE POST_MODIFIED
			}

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



		$sql = "SELECT COUNT(*) as num_actions FROM ".$wpdb->posts." 
				WHERE post_parent = ".$service_id." 
				AND (
					post_title = 'inspection_date_added' OR
					post_title = 'inspection_date_suggested' OR
					post_title = 'products_added' OR
					post_title = 'admin_comment' OR
					post_title = 'inspection_completed' OR
					post_title = 'uploaded_report' OR
					post_title = 'customer_comment'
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
		$update_post = array(
		    'ID'           	=> $service_id,
		    'post_content' 	=> wcrm_jsonEncode($details,JSON_UNESCAPED_UNICODE),
		);

		wp_update_post($update_post);					
	}


	##################################
		// INSPECTION DATES
	##################################

	public function get_inspection_data($service = []){
        $inspection_data = json_decode(gArrayItem($service,'inspection_data'),true);
        if(!is_array($inspection_data)) $inspection_data = [];
        if(count($inspection_data) > 0){
            usort($inspection_data, function ($a, $b) {
                return strtotime($a['date']) <=> strtotime($b['date']);
            });
		}		

		return $inspection_data;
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

				update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data));
				$this->update_service_status($service_id,$new_status);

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

		$service_id = POST_Request('service_id');

		$service = $this->get_service($service_id);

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

				update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data));
				$this->update_service_status($service_id,$new_status);

				if($customer && $activity_data['email_sent'] == 1){
					$message = nl2br(POST_Request('comments'));
					wcrm_send_email('customer_service_inspection_date_added',['receiver_email' => $customer->user_email, 'customer' => $customer, 'service' => $service, 'service_activity' => $activity_data, 'message' => $message]);
				}
			}

			setSuccessMsg('Added inspection date.');	
			wp_redirect(wcrm_admin_url('services/details').'?id='.$service_id);
		}else{
			setErrorMsg('Invalid Service');
			wp_redirect(wcrm_admin_url('services'));
		}
 
		die();		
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

			update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data));
			$this->update_service_status($service_id,'inspection_date_replied');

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

		$service_id = POST_Request('service_id');
		$comments 	= POST_Request('comments');
		$date_ctr 	= POST_Request('date_ctr');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection_data = $this->get_inspection_data($service);
	        if(count($inspection_data) > 0){

	            $inspection_date 	= '';
	            $activity_id 			= 0;
	            for($i = 0; $i < count($inspection_data); $i++){
	            	if($i == $date_ctr){
	            		$inspection_date 	= $inspection_data[$i]['date'];
	            		$parent_id 			= gArrayItem($inspection_data[$i],'activity_id');
	            		$inspection_data[$i]['status'] = 'approved_admin';
	            	}
	            }

	            if($inspection_date != ''){

					update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data));
					$this->update_service_status($service_id,'updated');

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

		$service_id = POST_Request('service_id');
		$comments 	= POST_Request('comments');
		$date_ctr 	= POST_Request('date_ctr');
		$tasks 		= POST_Request('completed_task');
		$tasks2 	= [];

		if(is_array($tasks)){
			foreach($tasks as $task){
				if(trim($task) != '') array_push($tasks2, $task);
			}
		}


		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection_data = $this->get_inspection_data($service);
	        if(count($inspection_data) > 0){

	            $inspection_date 	= '';
	            $activity_id 			= 0;
	            for($i = 0; $i < count($inspection_data); $i++){
	            	if($i == $date_ctr){
	            		$inspection_date 	= $inspection_data[$i]['date'];
	            		$activity_id 		= gArrayItem($inspection_data[$i],'activity_id');
	            		$inspection_data[$i]['status'] = 'completed';
	            		$inspection_data[$i]['tasks'] = $tasks2;
	            	}
	            }

	            if($inspection_date != ''){
					update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data));
					$this->update_service_status($service_id,'updated');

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

		$service_id = POST_Request('service_id');
		$date_ctr 	= POST_Request('date_ctr');
		$comments 	= POST_Request('comments');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0){

	        $inspection_data = $this->get_inspection_data($service);
	        if(count($inspection_data) > 0){


	            $inspection_date 		= '';
	            $activity_id 			= 0;
	            $inspection_data_new 	= [];
	            for($i = 0; $i < count($inspection_data); $i++){
	            	if($i != $date_ctr){
	            		array_push($inspection_data_new,$inspection_data[$i]);
	            	}else{
		            	$activity_id 		= gArrayItem($inspection_data[$i],'activity_id');
		            	if(is_array($inspection_data[$i])){
		            		$inspection_date 	= gArrayItem($inspection_data[$i],'date');
		            	}else{
							$inspection_date 	= $inspection_data[$i];		            		
		            	}
	            	}
	            }

	            if($inspection_date != ''){

	            	update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data_new));

					$this->update_service_status($service_id,'updated');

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

	public function edit_service_inspection(){
		global $wpdb;

		$service_id = POST_Request('service_id');
		$date_ctr 	= POST_Request('date_ctr');
		$comments 	= POST_Request('comments');
		$new_date 	= POST_Request('inspection_date');
		$new_time 	= POST_Request('inspection_time');

		$service = $this->get_service($service_id);
		if(gArrayItem($service,'ID') > 0 && $new_date != '' && $new_time != ''){

	        $inspection_data = $this->get_inspection_data($service);
	        if(count($inspection_data) > 0){


	            $inspection_date 		= '';
	            $inspection_date_old 	= '';
	            $activity_id 			= 0;
	            for($i = 0; $i < count($inspection_data); $i++){
	            	if($i == $date_ctr){
		            	$activity_id 					= gArrayItem($inspection_data[$i],'activity_id');
		            	$inspection_date_old 			= gArrayItem($inspection_data[$i],'date');
		            	$inspection_date 				= $new_date.' '.$new_time;
		            	$inspection_data[$i]['date'] 	= $inspection_date;
	            	}
	            }

	            if($inspection_date != ''){


	            	update_post_meta($service_id,'inspection_data',wcrm_jsonEncode($inspection_data));

					$this->update_service_status($service_id,'updated');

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



	            	setSuccessMsg('Inspection date updated');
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

			$prods = [];
			if(is_array($prodId)){
				for($i = 0; $i < count($prodId); $i++){
					$prodData = ['prodId' => $prodId[$i], 'prodName' => gArrayItem($prodName,$i), 'prodQty' => gArrayItem($prodQty,$i), 'prodPrice' => gArrayItem($prodPrice,$i)];
					if($notification == 'ask_approval') $prodData['prodStatus'] = 'pending-approval';
					array_push($prods,$prodData);
				}
			}

			$this->update_service_status($service_id,$status);

			$activity_data['service_id'] 	= $service_id;
			$activity_data['action'] 		= $status;	
			$activity_data['details'] 		= wcrm_jsonEncode(['comments' => $comments, 'products' => $prods]);
			$activity_data['email_sent'] 	= $email_sent;
			$activity_data['status'] 		= 'pending';
			$activity_data['parent_id'] 	= intval($parent_id);
		
			$return = $this->save_service_activity($activity_data);

			if($notification == 'ask_approval' || $notification == 'notify_only'){
				$activity_data['activity_id'] = gArrayItem($return,'activity_id');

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
				$details 	= json_decode(gArrayItem($activity,'details'),true);
				$prods  	= gArrayItem($details,'products');
				if(!is_array($prods)) $prods = [];
				for($i = 0; $i < count($prods); $i++){
					$prods[$i]['prodStatus'] = $reply_status;
				}
				$details['products'] = $prods;
				$activity['details'] = wcrm_jsonEncode($details);

				$this->update_activity_details($activity_id, $details);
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
			update_post_meta($service_id,'completed_date',date("Y-m-d"));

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


		$created_from = get_post_meta($id,'created_from',true);

		if(strpos($created_from,'inbox-') !== false){
			$inbox_id = str_replace('inbox-','',$created_from);
			if($inbox_id > 0){
				wp_update_post(['ID' => $inbox_id, 'post_status' => 'case-deleted']);					
			}
		}

	    $child_posts = get_children(array(
	        'post_parent' => $id,
	        'post_type'   => WCRM_SERVICE_ACTIVITY_POST_TYPE,
	        'numberposts' => -1,
	    ));

	    foreach ($child_posts as $child) {
	        $this->delete_service_activity($child->ID, false);
	    }

	    wp_delete_post($id,true);

		if($redirect){
			setSuccessMsg('Service Deleted Successfully');
			wp_redirect(wcrm_admin_url('services'));
			die();
		}
	}

	public function delete_service_activity($id = 0, $redirect = true){

		$activity = $this->get_activity($id);

	    wp_delete_post($id,true);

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


}