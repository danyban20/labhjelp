<?php 

class wcrmCompanies{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete_company' && GET_Request('id') > 0){
			$this->delete_company(GET_Request('id'));
		}elseif($action == 'get_company_json' && GET_Request('company') > 0){
			$this->get_company_json(GET_Request('company'));
		}elseif($action == 'get_company_foods_json'){
			$this->get_company_foods_json();
		}elseif($action == 'delete_company_type' && GET_Request('id') > 0){
			$this->delete_company_type(GET_Request('id'));
		}elseif($action == 'delete_company_activity' && GET_Request('id') > 0){
			$this->delete_company_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('company') > 0){
			$this->agree_inspection_date(GET_Request('company'));
		}elseif($action == 'autocomplete_company'){
			$this->autocomplete_company();
		}elseif($action == 'get_company_services_json'){
			$this->get_company_services_json();
		}elseif($action == 'set_companys_company_type'){
			$this->set_companys_company_type();
		}elseif($action == 'company_autocomplete'){
			$this->company_autocomplete();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_company'){
			$this->save_company();
		}elseif($action == 'save_company_step'){
			$this->save_company_step();
		}elseif($action == 'save_company_question'){
			$this->save_company_question();
		}elseif($action == 'save_company_types'){
			$this->save_company_types();
		}elseif($action == 'save_company_comment'){
			$this->save_company_comment();
		}elseif($action == 'suggest_company_inspection'){
			$this->suggest_company_inspection();
		}elseif($action == 'add_company_inspection'){
			$this->add_company_inspection();
		}elseif($action == 'company_inspection_date_approval'){
			$this->company_inspection_date_approval();
		}elseif($action == 'complete_company_inspection'){
			$this->complete_company_inspection();
		}
	}

	public function company_autocomplete(){
		global $wpdb;

		header('Content-Type: application/json');

		$search_term 	= strtolower(GET_Request('q'));		

	    $result 		= [];


		// GET COMPANIES

		$q = sanitize_text_field(GET_Request('q'));
	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_companies' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 10");



	    // Check if posts were found
	    foreach($rows as $row){
	    	$company_data = json_decode($row->post_content,true);
	    	//echo print_r_pre($company_data);
				array_push($result, array(	'value' => 0, 
											'text' => $row->post_title, 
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

	public function save_company(){
		global $wpdb;

		$company_id 	= POST_Request('company_id');

		$errors = [];

		$company_data = [];
		$company_data['contact_email'] 	= POST_Request('company_contact_email');
		$company_data['address_1'] 		= POST_Request('company_address_1');
		$company_data['firstname'] 		= POST_Request('company_firstname');
		$company_data['lastname'] 		= POST_Request('company_lastname');
		$company_data['address_2'] 		= POST_Request('company_address_2');
		$company_data['website'] 		= POST_Request('company_website');
		$company_data['city'] 			= POST_Request('company_city');
		$company_data['state'] 			= POST_Request('company_state');
		$company_data['country'] 		= POST_Request('company_country');
		$company_data['phone'] 			= POST_Request('company_phone');
		$company_data['postalcode'] 	= POST_Request('company_postalcode');

	 	$data = array(
	        'post_title'    => POST_Request('company_name'),
	        'post_content'  => wcrm_jsonEncode($company_data),
	        'post_status'   => 'publish', // or 'draft' for unpublished
	        'post_type' 	=> 'wcrm_companies',
	    );

		if($company_id > 0){

			$wpdb->update($wpdb->posts,$data,['ID' => $company_id]);

			$is_new = false;
			$success_msg = 'Company Updated.';

			$add_activity = true;
		}else{

		    // Insert the post into the database
		    $company_id = wp_insert_post($data,true);

			if (is_wp_error($company_id)) {
			    // Get error message
			    $error_message = $company_id->get_error_message();
			    setErrorMsg("Error creating post: " . $error_message);
			}else{
				$success_msg  = 'Company Added.';
			}
		}

		if($company_id > 0){
			$email 						= POST_Request('company_contact_email');
			$userdata 					= [];
			$firstname 					= POST_Request('company_contact_firstname');
			$lastname 					= POST_Request('company_contact_lastname');
			$userdata['user_email'] 	= POST_Request('company_contact_email');
			$userdata['display_name'] 	= $firstname.' '.$lastname;
			$userdata['first_name'] 	= $firstname;
			$userdata['last_name'] 		= $lastname;

			$has_error = false;
			
			$user_id = 0;

			if(isEmailFormat($email)){
				$where = " WHERE user_email LIKE '%".strtolower($email)."%' ";
				$user_id = gArrayItem($wpdb->get_row("SELECT * as num_rows FROM ".$wpdb->users."  ".$where,ARRAY_A),'ID');
			}

			/*
			if($user_id > 0){
				$userdata['ID'] = $user_id;
				$company_data['contact_user_id']   = $user_id;

				$data['post_content']  = wcrm_jsonEncode($company_data);

				$wpdb->update($wpdb->posts,$data,['ID' => $company_id]);	

			}else{
				// iF USER NOT FOUND CREATE A NEW ONE
				$random_password = wp_generate_password( $length = 12, $include_standard_special_chars = false );
				$is_new = true;
				$username = $email;
				$base_username = $username;
				$i = 1;
				do  {
					$username = $base_username . $i;
					$i++;
				}while(wcrm_username_exists($username));

				$userdata['user_login'] 	= $username;
				$userdata['user_pass']		= $random_password;
				$userdata['role'] 			= 'subscriber';
				$userdata['user_nicename']	= $username;

				$return = wp_insert_user($userdata);			
				if(!is_wp_error($return)){
					$user_id = $return;
					$success_msg .= ' User Added';
					setSuccessMsg($success_msg);
					$return_status = 1;
				}else{
					$error_msg = $return->get_error_message();
					setErrorMsg($error_msg);
				}

			}
			*/

		}
		
		setSuccessMsg($success_msg);
		wp_redirect(wcrm_admin_url('companies/edit/?id='.$company_id));
		die();
	}

public function get_companies($filter = array()) {

	$args = array(
		'post_type'      => 'wcrm_companies',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	);

	/* -------------------------
	 * Search
	 * ------------------------- */
	if (!empty($filter['srch'])) {
		$args['s'] = $filter['srch'];
	}

	/* -------------------------
	 * Filter by IDs
	 * ------------------------- */
	if (!empty($filter['ids']) && is_array($filter['ids'])) {
		$args['post__in'] = $filter['ids'];
	}

	/* -------------------------
	 * Sorting
	 * ------------------------- */
	$sortby  = gArrayItem($filter, 'sortby');
	$sortpos = strtoupper(gArrayItem($filter, 'sortpos')) === 'DESC' ? 'DESC' : 'ASC';

	if ($sortby === 'name') {
		$args['orderby'] = 'title';
		$args['order']   = $sortpos;

	} elseif ($sortby === 'registered') {
		$args['orderby'] = 'date';
		$args['order']   = $sortpos;

	} elseif ($sortby === 'num_users') {
		// Custom user-count ordering
		add_filter('posts_clauses', [$this, 'order_by_user_count'], 10, 2);
		$args['orderby'] = 'user_count';
		$args['order']   = $sortpos;
	}

	/* -------------------------
	 * Run Query
	 * ------------------------- */
	$query = new WP_Query($args);

	/* Remove filter to avoid global side effects */
	if ($sortby === 'users') {
		remove_filter('posts_clauses', [$this, 'order_by_user_count'], 10);
	}

	$companies = [];

	if ($query->have_posts()) {
		foreach ($query->posts as $post) {
			$companies[] = (array) $post;
		}
	}

	return [
		'companies'       => $companies,
		'total_companies' => (int) $query->found_posts,
	];
}

	public function order_by_user_count($clauses, $query) {
		global $wpdb;

		if ($query->get('orderby') !== 'user_count') {
			return $clauses;
		}

		$clauses['join'] .= "
			LEFT JOIN {$wpdb->usermeta} um
				ON um.meta_key = 'company_id'
				AND um.meta_value = {$wpdb->posts}.ID
		";

		$clauses['fields'] .= ", COUNT(um.user_id) AS user_count";
		$clauses['groupby'] = "{$wpdb->posts}.ID";
		$clauses['orderby'] = "user_count " . $query->get('order');

		return $clauses;
	}

	public function get_company($id = 0){
		global $wpdb;

		$company = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE ID = ".intval($id), ARRAY_A);

		return $company;
	}

	public function get_company_by_slug($slug){
		global $wpdb;

		$company = $wpdb->get_row("SELECT * FROM wcrm_companies WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($company,'ID') > 0){
			$company['name'] = stripslashes($company['name']);
		}

		return $company;
	}

	function get_company_types($filter = array()){
		global $wpdb;

		$where = " post_type = 'company-type' ";
		foreach($filter as $index => $value){
			if($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		
		$num_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM ".$wpdb->posts." WHERE ".$where." ",ARRAY_A),"num_rows");


		$company_types = [];
		if($num_rows > 0){

			$per_page 	= gArrayItem($filter,'per_page') > 0 ? gArrayItem($filter,'per_page') : 20;
			$pgnum 		= gArrayItem($filter,'pgnum') > 0 ? gArrayItem($filter,'pgnum') : 1;
			$offset = ($pgnum - 1) * $per_page;


			$company_types = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE ".$where." ORDER BY post_modified DESC LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
			for($i = 0; $i < count($company_types); $i++){
				$company_types[$i]['post_title'] = stripslashes($company_types[$i]['post_title']);
			}
		}


		return ['company_types' => $company_types, 'num_rows' => $num_rows];
	}

	public function set_companys_company_type(){
		$company_id = GET_Request('company');
		$company_type = GET_Request('type');

		if($company_id > 0 && $company_type > 0){
			update_post_meta($company_id,'company_type',$company_type);
			setSuccessMsg('Company Type Updated.');
			wp_redirect(wcrm_admin_url('companies'));
		}
		die();
	}

	public function save_company_types(){
		global $wpdb;

		$ids 		= POST_Request('id');

		foreach($ids as $id){
			$name 		= gArrayItem(POST_Request('name'),$id);
			$slug 		= str_replace(" ","-",trim(strtolower($name)));
			$duration 	= intval(gArrayItem(POST_Request('duration'),$id));
			if(intval($id) == 0){
				if(trim($name) != ''){

					$wpdb->insert($wpdb->posts,['post_title' => $name, 'post_name' => $slug, 'post_type' => 'company-type', 'post_status' => 'publish']);	
					$id = $wpdb->insert_id;
				}
				
			}else{
				$wpdb->update($wpdb->posts,['post_title' => $name, 'post_name' => $slug],['ID' => $id]);
			}
		}


		setSuccessMsg('Company Types Updated.');
		wp_redirect(wcrm_admin_url('settings/company_types'));

		die();

	}

	public function delete_company_type($id = 0){
		global $wpdb;

		$wpdb->delete($wpdb->posts,['ID' => $id]);

		setSuccessMsg('Company Type Deleted Successfully');
		wp_redirect(wcrm_admin_url('settings/company_types'));
		die();
	}




	public function autocomplete_company(){
		global $wpdb;
		header('Content-Type: application/json');

		$q = sanitize_text_field(GET_Request('q'));

	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_companies' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 10");


	    $result = [];

	    // Check if posts were found
	    foreach($rows as $row){

				$html = '<div>';
				$html .= '<input type="hidden" name="company[]" value="'.$row->ID.'" > '.$row->post_title;
				$html .= '</div>';

				array_push($result, array('value' => $row->ID, 'text' => $row->post_title, 'html' => $html));

	    }

	    // Reset post data
	    wp_reset_postdata();

		echo wcrm_jsonEncode($result);
		die();
	}

	public function delete_company($id = 0, $redirect = true){
		global $wpdb;

		wp_delete_post($id);

		if($redirect){
			setSuccessMsg('Company Deleted Successfully');
			wp_redirect(wcrm_admin_url('companies'));
			die();
		}
	}


	public function get_company_services_json(){
		global $wpdb, $wcrm_admins;

		header('Content-Type: application/json');

		$users_class = new wcrmUsers;
		$companies_class = new wcrmCompanies;

		$company_id = GET_Request('company');

		if($company_id > 0){

			$args = [
			    'meta_key'   => 'company_id',
			    'meta_value' => $company_id,
			    'number'     => -1, // Get all matching users
			];

			$user_query = new WP_User_Query($args);
			$users = $user_query->get_results();
			//echo print_r_pre($users);

			if(count($users) > 0){
				$user_ids = [];
				foreach($users as $user) array_push($user_ids,$user->ID);
				$sql = "SELECT ID, service_num, user_id FROM wcrm_services WHERE user_id IN (".implode(",",$user_ids).") AND status != 'completed' ORDER BY dateadded DESC LIMIT 20 ";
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

		echo '[]';

		die();
	}


	public function get_company_json($company_id = 0){
		$company = get_post($company_id);

		$data = json_decode($company->post_content,true);
		$data['company_name'] = $company->post_title;
		$data['company_id'] = $company_id;

		header("Content-Type: application/json");
		echo json_encode($data);
		die();

	}


}