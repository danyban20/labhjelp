<?php 

class wcrmUsers{

	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete_customer' && GET_Request('id') > 0){
			$this->delete_user(GET_Request('id'));
		}elseif($action == 'users_autocomplete'){
			$this->users_autocomplete();
		}elseif($action == 'get_user_services_json'){
			$this->get_user_services_json();
		}elseif($action == 'get_user_tasks_json'){
			$this->get_user_tasks_json();
		}elseif($action == 'resend_customer_registration_email' && GET_Request('user') > 0){
			$this->send_customer_registration_email_to_customer(GET_Request('user'),false,1);
		}elseif($action == 'login_as'){
			$this->login_as();
		}elseif($action == 'get_user_from_email'){
			$this->get_user_from_email();
		}
	}

	public function login_as(){
		$user_id = GET_Request('id');
		$user = $this->get_user($user_id);
		$main_logged_user_id = get_current_user_id();

		// Set the current user
		wp_set_current_user( $user_id );

		// Create auth cookies so user stays logged in
		wp_set_auth_cookie( $user_id );

		// Trigger the login action
		do_action( 'wp_login', get_userdata( $user_id )->user_login, get_userdata( $user_id ) );

		setSuccessMsg('You have successfully logged in as "'.gArrayItem($user,'user_email').'"');
		$_SESSION['main_logged_user_id'] = $main_logged_user_id;
		wp_redirect(wcrm_admin_url('dashboard'));
		die();
	}

	public function post_actions($action = ''){
		if($action == 'save_user'){
			$this->save_user();
		}elseif($action == 'delete_selected_users'){
			$this->delete_selected_users();
		}elseif($action == 'send_customer_registration_email_to_customer'){
			$this->send_customer_registration_email_to_customer(POST_Request('user_id'));
		}
	}

	public function delete_selected_users(){
		$user_ids = POST_Request('user_id');
		foreach($user_ids as $user_id)$this->delete_user($user_id,false);

		if(count($user_ids) > 1) setSuccessMsg(count($user_ids).' Customers deleted');
		else setSuccessMsg(count($user_ids).' Customer deleted');
		wp_redirect(wcrm_admin_url('customers'));
		die();
	}
	public function users_autocomplete(){
		global $wpdb;

		header('Content-Type: application/json');

		$search_term = GET_Request('q');

		$args 		= ['number' => 10];
		$m_query 	= [];
 
		array_push($m_query,array('key' => 'wcrm_user_level', 'value' => 'admin', 'compare' => 'NOT LIKE' ));

		if($search_term != ''){
			$args['search'] = '*' . esc_attr( $search_term ) . '*';
			array_push($m_query,array('key' => 'first_name', 'value' => trim($search_term), 'compare' => 'LIKE' ));
			array_push($m_query,array('key' => 'last_name', 'value' => trim($search_term), 'compare' => 'LIKE' ));
		}


		if(count($m_query) > 0) $args['meta_query'] = array_merge(array('relation' => 'OR'), $m_query);

		$args = [
		    'search' => '*'.$search_term.'*', // Add wildcard for partial matches
		    'search_columns' => ['user_email'], // Search specifically in the email column
		    'number' => 10
		];


		$query_user = new WP_User_Query($args);	

		$users_found = $query_user->get_results();

	    $result = [];

		if(count($users_found) > 0){
			foreach($users_found as $user){
				$firstname = get_user_meta($user->ID,'first_name',true);
				$lastname = get_user_meta($user->ID,'last_name',true);

				$html = '<div>';
				$html .= '<a href="#" data-firstname="'.$firstname.'" data-lastname="'.$lastname.'" data-user_id="'.$user->ID.'" data-email="'.$user->user_email.'" >';
				$html .= $user->user_email.' - '.$firstname.' '.$lastname;
				$html .= '</a>';
				$html .= '</div>';

				array_push($result, array('value' => $user->ID, 'firstname' => $firstname, 'lastname' => $lastname, 'text' => $user->user_email, 'html' => $html));
			}	
		}


	    // Reset post data
	    wp_reset_postdata();

		echo wcrm_jsonEncode($result);
			


		die();
	}



	public function save_user(){

		global $wpdb;

		$return_status 	= 0;
		$return_html 	= '';
		$user_id 	= intval(POST_Request('user_id'));
		$email 		= trim(POST_Request('email'));
		$firstname 		= trim(POST_Request('firstname'));
		$lastname 		= trim(POST_Request('lastname'));

		$error_msg = '';

		if(isEmailFormat($email)){

			$where = " WHERE user_email LIKE '%".strtolower($email)."%' ";

			if($user_id > 0){
				$where .= " AND ID != ".$user_id;
			}

			$num_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM ".$wpdb->users."  ".$where),'num_rows');
			if($num_rows > 0){
				$error_msg .= '<div>Email address is already used.</div>';
			}
		}else{
			$error_msg .= '<div>Invalid Email address.</div>';
		}

		if($error_msg != ''){
			setErrorMsg($error_msg);

		}else{
			$is_new = false;

			$userdata 					= [];
			$userdata['user_email'] 	= $email;
			$userdata['display_name'] 	= $firstname.' '.$lastname;
			$userdata['user_nicename'] 	= strtolower(str_replace(" ","-",$firstname.'-'.$lastname));
			$userdata['first_name'] 	= $firstname;
			$userdata['last_name'] 		= $lastname;

			$has_error = false;
			if($user_id > 0){

				$userdata['ID'] = $user_id;

				wp_update_user($userdata);
				if(GET_Request('is_ajax') != 1) setSuccessMsg('User Updated');
				$return_status =1;
			}else{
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

				$return = wp_insert_user($userdata);			
				if(!is_wp_error($return)){
					$user_id = $return;
					if(GET_Request('is_ajax') != 1) setSuccessMsg('User Added');
					$return_status = 1;
				}else{
					$error_msg = $return->get_error_message();
					setErrorMsg($error_msg);
				}

			}

			if($error_msg == '' && $user_id > 0){
				$user_address = json_decode(get_user_meta($user_id,'user_address',true),true);
				if(!is_array($user_address)) $user_address = [];

				$user_address['gender'] = trim(POST_Request('gender'));
				$user_address['suffix'] = trim(POST_Request('suffix'));
				$user_address['web_url'] = trim(POST_Request('web_url'));
				$user_address['address_1'] = trim(POST_Request('address_1'));
				$user_address['address_2'] = trim(POST_Request('address_2'));
				$user_address['city'] = trim(POST_Request('city'));
				$user_address['country'] = trim(POST_Request('country'));
				$user_address['state'] = trim(POST_Request('state'));
				$user_address['postalcode'] = trim(POST_Request('postalcode'));
				$user_address['phone_number'] = trim(POST_Request('phone_number'));

				update_user_meta($user_id,'user_address',wcrm_jsonEncode($user_address));

				$company_id = 0;

				update_user_meta($user_id,'wcrm_user_level',POST_Request('user_level'));
				update_user_meta($user_id,'wcrm_user_signature',POST_Request('signature'));

				if(POST_Request('user_level') != 'contact'){
					wcrm_set_admins_session(true);
				}

				if(trim(POST_Request('newpassword')) != ''){
					wp_set_password(trim(POST_Request('newpassword')), $user_id);
					update_user_meta($user_id,'wcrm_user_plain_password',POST_Request('newpassword'));
				}

				if(POST_Request('create_company') == 1 || POST_Request('company_id') > 0){

					if(POST_Request('connect_company') == 1){
						$company_data = [];
						$company_data['contact_email'] 	= POST_Request('company_contact_email');
						$company_data['address_1'] 		= POST_Request('company_address_1');
						$company_data['address_2'] 		= POST_Request('company_address_2');
						$company_data['website'] 		= POST_Request('company_website');
						$company_data['city'] 			= POST_Request('company_city');
						$company_data['state'] 			= POST_Request('company_state');
						$company_data['country'] 		= POST_Request('company_country');
						$company_data['phone'] 			= POST_Request('company_phone');
						$company_data['postalcode'] 	= POST_Request('company_postalcode');

						if(POST_Request('company_id') > 0){
							$company_id = POST_Request('company_id');
							$wpdb->update($wpdb->posts,['post_title' => POST_Request('company_name'), 'post_content' => json_encode($company_data)],['ID' => $company_id]);
						}elseif(POST_Request('create_company')){
						 	$data = array(
						        'post_title'    => POST_Request('company_name'),
						        'post_content'  => wcrm_jsonEncode($company_data),
						        'post_status'   => 'publish', // or 'draft' for unpublished
						        'post_type' 	=> 'wcrm_companies',
						    );
						    $company_id = wp_insert_post($data,true);

						}
					}

					update_user_meta($user_id,'company_id',$company_id);


				}
				update_user_meta($user_id,'wcrm_icon_bg_color',POST_Request('icon_bg_color'));
				update_user_meta($user_id,'wcrm_icon_text_color',POST_Request('icon_text_color'));
				update_user_meta($user_id,'task_assignable',intval(POST_Request('task_assignable')));

				wcrm_set_admins_session(true);
				if(POST_Request('user_level') == 'admin' && intval(POST_Request('send_admin_notification')) == 1){
					$admin = get_user_by('ID',$user_id);
					wcrm_send_email('admin_account_created',['receiver_email' => $admin->user_email, 'admin' => $admin]);
				}

				if(GET_Request('is_ajax') == 1){
					if($is_new){
						$customer = get_user_by('ID',$user_id);
						$receiver_emails[] = $customer->user_email;
						$code = 'customer_registration';

						$template_subject = stripslashes(get_option('wcrm-email_template_subject_'.$code));
						$template_message = stripslashes(get_option('wcrm-email_template_message_'.$code));

						$template_subject = $template_subject;


						$email_template_header 	= stripslashes(get_option('wcrm-email_template_header'));
						$email_template_footer 	= stripslashes(get_option('wcrm-email_template_footer'));
						$email_content_border_color = get_option('wcrm-email_content_border_color');
						$email_content_padding      = get_option('wcrm-email_content_padding');
						$email_content_important_bg_color   	= get_option('wcrm-email_content_important_bg_color');
						$email_content_important_text_color   	= get_option('wcrm-email_content_important_text_color');
						$email_content_important_text_size   	= get_option('wcrm-email_content_important_text_size');

						$border_style 	= ($email_content_border_color != '') ? 'border:1px solid '.$email_content_border_color.';' : '';
						$body_style 	= ($email_content_padding != '') ? 'padding:'.$email_content_padding.';' : '';
						if(strpos($template_message,'class="important_message"')!== false){
							$style = 'padding:30px;';
							if($email_content_important_bg_color != ''){
								$style .= ' background-color:'.$email_content_important_bg_color.';';
							}
							if($email_content_important_text_color != ''){
								$style .= ' color:'.$email_content_important_text_color.';';
							}
							if($email_content_important_text_size != ''){
								$style .= ' font-size:'.$email_content_important_text_size.';';
							}
							$template_message  = str_replace('class="important_message"',' style="'.$style.'" ',$template_message);
						}

						$template_message 		= '<div style="max-width:550px;width:100%;margin:0px auto;'.$border_style.'">'.$email_template_header.'<div style="'.$body_style.'">'.$template_message.'</div>'.$email_template_footer.'</div>';

						$subject = wcrm_replace_dynamic_fields($template_subject,['customer' => $customer]);
						$message = wcrm_replace_dynamic_fields($template_message,['customer' => $customer]);
						ob_start();
						?>
		            	<div class="alert alert-success">
		            		New customer registered
		            		<?php 
		            		if($company_id > 0){
		            			$company = get_post($company_id);
		            			if($company){
		            				echo $firstname.' '.$lastname.' is now connected to '.$company->post_title;
		            			}
		            		}
		            		?>
		            	</div>
						<h3 class="mb-4 text-center mb-4" style="font-weight:normal;font-size:18px">
							Do you want to send a Customer Registration mail to
							<br><b><?php echo implode(", ",$receiver_emails) ?>?</b> 
							<span class="text-primary" style="font-size: 16px">
								(<a href="#" class="" onclick ="$('#user_email_preview_<?php echo $user_id?>').slideDown('slow');$(this).hide();">preview email</a>)
							</span>
						</h3>
						<div class="text-center"></div>
						<form method="post">
							<input type="hidden" name="wcrm_action" value="send_customer_registration_email_to_customer" >
							<input type="hidden" name="user_id" value="<?php echo $user_id?>" >
		                    <div class="text-right mt-4">
		                    	<a href="#" class="btn btn-plain btn-sm" data-toggle="modal" data-target="#wcrmUserModal"  >Don't Send</a> 
		                    	<button type="submit" class="btn btn-primary btn-sm" >Send Email</button>
		                    </div>
							<div id="user_email_preview_<?php echo $user_id?>" style="display:none">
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
						$return_html .= ob_get_clean();
					}else{
						ob_start();
						?>
						<div class="alert alert-success">Customer Updated</div>
	                    <div class="text-right mt-4">
	                    	<a href="#" class="btn btn-plain btn-sm" data-toggle="modal" data-target="#wcrmUserModal"  >Close</a> 
	                    	<a href="<?php echo wcrm_admin_url('customers/edit').'?id='.$user_id ?>" class="btn btn-plain btn-sm"  >View Customer</a> 
	                    </div>
						<?php
						$return_html .= ob_get_clean();
					}
				}
				
			}else{
				if(GET_Request('is_ajax') == 1){
					ob_start();
					?>
					<div class="alert alert-danger"><?php echo $error_msg ?></div>
	                <div class="text-right mt-4">
	                	<a href="#" class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#wcrmUserModal"  >Close</a> 
	                </div>
					<?php
					$return_html .= ob_get_clean();
				}else{
					setErrorMsg($error_msg);
				}
			}

			if(GET_Request('is_ajax') == 1){

				header("Content-Type: application/json");
				echo json_encode(['success' => $return_status, 'is_new' => intval($is_new), 'user_id' => $user_id, 'errors' => $error_msg,'html' => $return_html]);
				die();
		
			}else{
				if(get_current_user_id() == $user_id){
					wp_redirect(wcrm_admin_url('account'));
				}else{
					if(get_user_meta($user_id,'wcrm_user_level',true) == 'admin'){
						wp_redirect(wcrm_admin_url('admins/edit').'?id='.$user_id);	
					}else{
						wp_redirect(wcrm_admin_url('customers/edit').'?id='.$user_id);		
					}
					
				}
			}


			die();
		}

	}
	public function send_customer_registration_email_to_customer($user_id = 0,$redirect = true,$debug=0){
		$customer = get_user_by('ID',$user_id);
		if($customer){
			wcrm_send_email('customer_registration ',['receiver_email' => $customer->user_email, 'customer' => $customer,'debug' => $debug]);
			if($redirect){
				setSuccessMsg('Emiail Sent.');
				wp_redirect(wcrm_admin_url('customers/edit').'?id='.$user_id);
			}
		}else{
			setErrorMsg("Invalid Customer");
		}
		die();
	}

	public function register($data){

		global $wpdb;

		$user_id = 0; 	 

		$email 		= trim(gArrayItem($data,'email'));
		$firstname 	= trim(gArrayItem($data,'firstname'));
		$lastname 	= trim(gArrayItem($data,'lastname'));
		$password 	= trim(gArrayItem($data,'password'));

		if($password == '') $password = wp_generate_password();

		$error_msg = array();

		if(!isEmailFormat($email)){
			array_push($error_msg,'Invalid Email.');
		}else{
			$users = $wpdb->get_results("SELECT * FROM $wpdb->users WHERE user_email LIKE '".$email."' ");
			if(count($users) > 0){
				$user_id = $users[0]->ID;
				array_push($error_msg,'Email already used.');
			}
		}

		if(count($error_msg) > 0){
		}else{

			$user_id = wp_create_user($email,$password,$email);

			if($user_id > 0){


				update_user_meta($user_id,'first_name',$firstname);
				update_user_meta($user_id,'last_name',$lastname);

			

				$email_templates_class = new wcrmEmailTemplates;
				$email_templates_class->send_registrattion_email($user_id, $password);
				
				return ['status' => 1, 'user_id' => $user_id];	

			}

		}

		return ['status' => 0, 'error_msg' => $error_msg, 'user_id' => $user_id];
	}

	public function get_user_from_email(){
		global $wpdb;


		$email = GET_Request('email');
		$user 	= [];

		if($email != ''){

			$sql 	= "SELECT * FROM $wpdb->users WHERE user_email LIKE '%".$email."%' ";
			$result = $wpdb->get_row($sql,ARRAY_A);
			if($result){
				$user = $result;
			}
		}


		header('Content-Type: application/json');
		echo json_encode($user);
		die();

	}

public function get_users($filter = array()) {

	global $wpdb;

	$where_clauses = [];
	$meta_joins    = [];
	$meta_count    = 0;

	$task_join     = '';
	$group_by      = '';
	$select_extra  = '';

	$per_page = intval(gArrayItem($filter, 'per_page'));
	$pgnum    = intval(gArrayItem($filter, 'pgnum'));
	if ($pgnum < 1) $pgnum = 1;
	$offset = ($pgnum - 1) * $per_page;

	/* -------------------------
	 * Search (email + first_name)
	 * ------------------------- */
	if ($search_term = trim(gArrayItem($filter, 'srch'))) {

		$like = '%' . $wpdb->esc_like($search_term) . '%';

		$meta_count++;
		$meta_alias = "um$meta_count";

		$meta_joins[] = "LEFT JOIN {$wpdb->usermeta} AS $meta_alias
			ON (u.ID = $meta_alias.user_id AND $meta_alias.meta_key = 'first_name')";

		$where_clauses[] = "(
			u.user_email LIKE '$like'
			OR $meta_alias.meta_value LIKE '$like'
		)";
	}

	/* -------------------------
	 * Filter by wcrm_user_level
	 * ------------------------- */
	if ($level_filter = gArrayItem($filter, 'wcrm_user_level')) {

		$meta_count++;
		$meta_alias = "um$meta_count";

		$meta_joins[] = "INNER JOIN {$wpdb->usermeta} AS $meta_alias
			ON (u.ID = $meta_alias.user_id AND $meta_alias.meta_key = 'wcrm_user_level')";

		if (is_array($level_filter)) {

			$level_conditions = [];

			foreach ($level_filter as $level) {
				$level = strtolower(trim($level));

				if ($level === 'contact') {
					$level_conditions[] = "(LCASE($meta_alias.meta_value) = 'contact'
						OR $meta_alias.meta_value IS NULL
						OR $meta_alias.meta_value = '')";
				} else {
					$level_conditions[] = "LCASE($meta_alias.meta_value) = '$level'";
				}
			}

			$where_clauses[] = '(' . implode(' OR ', $level_conditions) . ')';

		} else {

			$level_filter = strtolower(trim($level_filter));

			if ($level_filter === 'contact') {
				$where_clauses[] = "(
					$meta_alias.meta_value = 'contact'
					OR $meta_alias.meta_value IS NULL
					OR $meta_alias.meta_value = ''
				)";
			} else {
				$where_clauses[] = "$meta_alias.meta_value = '$level_filter'";
			}
		}
	}

	/* -------------------------
	 * Filter by company
	 * ------------------------- */
	if ($company_id = intval(gArrayItem($filter, 'company'))) {

		$meta_count++;
		$meta_alias = "um$meta_count";

		$meta_joins[] = "INNER JOIN {$wpdb->usermeta} AS $meta_alias
			ON (u.ID = $meta_alias.user_id AND $meta_alias.meta_key = 'company_id')";

		$where_clauses[] = "CAST($meta_alias.meta_value AS UNSIGNED) = $company_id";
	}

	/* -------------------------
	 * Filter by IDs
	 * ------------------------- */
	if ($ids = gArrayItem($filter, 'ids')) {

		if (is_array($ids) && count($ids)) {
			$ids = array_map('intval', $ids);
			$where_clauses[] = "u.ID IN (" . implode(',', $ids) . ")";
		}
	}

	if ($exclude_ids = gArrayItem($filter, 'exclude_ids')) {

		if (is_array($exclude_ids) && count($exclude_ids)) {
			$ids = array_map('intval', $exclude_ids);
			$where_clauses[] = "u.ID NOT IN (" . implode(',', $exclude_ids) . ")";
		}
	}


	/* -------------------------
	 * Premium restriction
	 * ------------------------- */
	$user_level = wcrm_get_logged_user_level();
	$has_user_level_error = false;

	if ($user_level === 'premium') {

		$current_company_id = intval(get_user_meta(get_current_user_id(), 'company_id', true));

		if ($current_company_id > 0) {

			$meta_count++;
			$meta_alias = "um$meta_count";

			$meta_joins[] = "INNER JOIN {$wpdb->usermeta} AS $meta_alias
				ON (u.ID = $meta_alias.user_id AND $meta_alias.meta_key = 'company_id')";

			$where_clauses[] = "CAST($meta_alias.meta_value AS UNSIGNED) = $current_company_id";

		} else {
			$has_user_level_error = true;
		}
	}

	/* -------------------------
	 * Sorting
	 * ------------------------- */
	$sortby  = gArrayItem($filter, 'sortby');
	$sortpos = strtoupper(gArrayItem($filter, 'sortpos')) === 'ASC' ? 'ASC' : 'DESC';

	$order_by = "u.user_registered DESC";

	switch ($sortby) {

		case 'email':
			$order_by = "u.user_email $sortpos";
			break;

		case 'login':
			$order_by = "u.user_login $sortpos";
			break;

		case 'id':
			$order_by = "u.ID $sortpos";
			break;

		case 'name':
			$meta_count++;
			$meta_alias = "um$meta_count";

			$meta_joins[] = "LEFT JOIN {$wpdb->usermeta} AS $meta_alias
				ON (u.ID = $meta_alias.user_id AND $meta_alias.meta_key = 'first_name')";

			$order_by = "$meta_alias.meta_value $sortpos";
			break;

		case 'num_tasks':
			$task_table  = 'wcrm_tasks';
			$task_join   = "LEFT JOIN $task_table t
				ON t.user_id = u.ID
			   AND t.status != 'deleted'";
			$select_extra = ", COUNT(t.id) AS task_count";
			$group_by     = "GROUP BY u.ID";
			$order_by     = "task_count $sortpos";
			break;

		case 'registered':
		default:
			$order_by = "u.user_registered $sortpos";
			break;
	}

	/* -------------------------
	 * Execute (NO SQL_CALC_FOUND_ROWS)
	 * ------------------------- */
	if ($has_user_level_error) {

		$users = [];
		$total_users = 0;

	} else {

		$sql_from  = "FROM {$wpdb->users} AS u";
		$sql_joins = implode("\n", array_unique($meta_joins));
		$sql_where = count($where_clauses)
			? "WHERE " . implode(' AND ', $where_clauses)
			: "";

		/* Total count */
		if ($group_by) {

			$count_sql = "
				SELECT COUNT(*) FROM (
					SELECT u.ID
					$sql_from
					$sql_joins
					$task_join
					$sql_where
					$group_by
				) AS counted_users
			";

		} else {

			$count_sql = "
				SELECT COUNT(DISTINCT u.ID)
				$sql_from
				$sql_joins
				$task_join
				$sql_where
			";
		}

		$total_users = (int) $wpdb->get_var($count_sql);

		/* Data query */
		$data_sql = "
			SELECT u.* $select_extra
			$sql_from
			$sql_joins
			$task_join
			$sql_where
			$group_by
			ORDER BY $order_by
			LIMIT $per_page OFFSET $offset
		";


		$users = $wpdb->get_results($data_sql, ARRAY_A);
	}

	return [
		'total_users' => $total_users,
		'users'       => is_array($users) ? $users : [],
	];
}



	/*
	public function get_users($filter = array()){


		global $wpdb;


		$m_query = [];
		$args = [];
		//$args['exclude'] = get_current_user_id();

		if(gArrayItem($filter,'srch') != ''){

			$search_term  = $filter['srch'];

			if(strpos($search_term,'@') !== false){
				$args['search'] = '*' . esc_attr( $search_term ) . '*';
				$args['search_columns'] = array( 
							                'user_email',
											);

			}else{
				array_push($m_query,array('key' => 'first_name', 'value' => trim($search_term), 'compare' => 'LIKE' ));
				array_push($m_query,array('key' => 'last_name', 'value' => trim($search_term), 'compare' => 'LIKE' ));
			}


		}


		if(gArrayItem($filter,'wcrm_user_level') != ''){
			array_push($m_query,array('key' => 'wcrm_user_level', 'value' => trim($filter['wcrm_user_level']), 'compare' => 'LIKE' ));
		}else{
			array_push($m_query,array('key' => 'wcrm_user_level', 'value' => 'admin', 'compare' => 'NOT LIKE' ));
			array_push($m_query,array('key' => 'wcrm_user_level', 'value' => 'admin', 'compare' => 'NOT EXISTS' ));
		}

		if(is_array(gArrayItem($filter,'ids'))){
			$args['include'] = $filter['ids'];
		}


		$user_level = wcrm_get_logged_user_level();
		if($user_level == 'premium'){
			$company_id = get_user_meta(get_current_user_id(),'company_id',true);
			if($company_id > 0){
				array_push($m_query,array('key' => 'company_id', 'value' => $company_id, 'compare' => 'LIKE' ));
			}
		}


		if(count($m_query) > 0) $args['meta_query'] = array_merge(array('relation' => 'OR'), $m_query);

		//$args['role'] = 'subscriber';

		//echo print_r_pre($args);

		$query_user = new WP_User_Query($args);	

		//echo print_r_pre($query_user);

		$total_users 	= $query_user->get_total();
		$users 			= $query_user->get_results();

		if(!is_array($users)) $users = array();

		$users_array = array_map(fn($user) => get_object_vars($user), $users);


		return ['total_users' => $total_users, 'users' => $users_array];

	}
	*/

	public function get_admins($filter = []){
        $filter = array_merge($filter,['per_page' => 100, 'pgnum' => 1, 'return_total' => 0, 'wcrm_user_level' => 'admin']);
        $data   = $this->get_users($filter);

        for($i = 0; $i < count($data['users']); $i++){

        	$firstname = get_user_meta($data['users'][$i]['ID'],'first_name',true);
        	$lastname = get_user_meta($data['users'][$i]['ID'],'last_name',true);

        	$data['users'][$i]['firstname'] = $firstname;
        	$data['users'][$i]['lastname'] = $lastname;

        }


        return $data;

	}

	public function get_user($id = 0){
		global $wpdb;

		$user = $wpdb->get_row("SELECT * FROM ".$wpdb->users." WHERE ID = ".$id, ARRAY_A);
		if($user){
			$user['firstname'] = get_user_meta($user['ID'],'first_name',true);
			$user['lastname'] = get_user_meta($user['ID'],'last_name',true);
		}

		return $user;
	}

	public function count_users($user_id){
		global $wpdb;

		return intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM wcrm_users WHERE user_id = ".$user_id),'num_rows'));
	}

	public function delete_user($user_id = 0,$redirect = true){
		global $wpdb;
		require_once(ABSPATH.'wp-admin/includes/user.php');

		if($user_id == get_current_user_id()){
			setErrorMsg('You cannot delete your own account.');
			wp_redirect(wcrm_admin_url('customers'));
		}

		$user_level = get_user_meta($user_id,'wcrm_user_level',true);


		wp_delete_user($user_id);

		if($redirect){
			if($user_level == 'admin'){
				setSuccessMsg('Admin Deleted Successfully');
				wp_redirect(wcrm_admin_url('admin'));
			}else{
				setSuccessMsg('Customer Deleted Successfully');
				wp_redirect(wcrm_admin_url('customers'));
			}
		}
	}


	public function send_welcome_message($user_id = 0){

	}

	public function get_user_services_json(){
		global $wpdb, $wcrm_admins;

		header('Content-Type: application/json');

		$users_class = new wcrmUsers;
		$companies_class = new wcrmCompanies;

		$user_id = GET_Request('user');

		$sql = "SELECT ID, service_num, user_id FROM wcrm_services WHERE user_id = ".$user_id." AND status != 'completed' ORDER BY dateadded DESC LIMIT 20 ";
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


	public function get_user_tasks_json(){
		global $wpdb, $wcrm_admins;

		header('Content-Type: application/json');

		$users_class = new wcrmUsers;
		$companies_class = new wcrmCompanies;

		$user_id = GET_Request('user');

		$sql = "SELECT ID, task_num, user_id FROM wcrm_tasks WHERE user_id = ".$user_id." AND status != 'completed' ORDER BY dateadded DESC LIMIT 20 ";
		$tasks = $wpdb->get_results($sql,ARRAY_A);
		for($i = 0; $i < count($tasks);$i++){
			$tasks[$i]['customer_firstname'] = '';
			$tasks[$i]['customer_lastname'] = '';
			$tasks[$i]['company_id'] = 0;
			$tasks[$i]['company_name'] = '';
			$tasks[$i]['customer_email'] = '';
			if($tasks[$i]['user_id'] > 0){
				$user = $users_class->get_user($tasks[$i]['user_id']);
				$tasks[$i]['customer_email'] = gArrayItem($user,'user_email');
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

}