<?php 

class wcrmMarketing{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete_list' && GET_Request('id') > 0){
			$this->delete_list(GET_Request('id'));
		}elseif($action == 'get_list_json' && GET_Request('list') > 0){
			$this->get_list_json(GET_Request('list'));
		}elseif($action == 'get_list_foods_json'){
			$this->get_list_foods_json();
		}elseif($action == 'delete_list_type' && GET_Request('id') > 0){
			$this->delete_list_type(GET_Request('id'));
		}elseif($action == 'delete_list_activity' && GET_Request('id') > 0){
			$this->delete_list_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('list') > 0){
			$this->agree_inspection_date(GET_Request('list'));
		}elseif($action == 'autocomplete_list'){
			$this->autocomplete_list(); 
		}elseif($action == 'get_list_services_json'){
			$this->get_list_services_json();
		}elseif($action == 'send_optin_email' && GET_Request('id') > 0){
			$this->send_optin_email(GET_Request('id'),1);
			die();
		}elseif($action == 'delete_contact' && GET_Request('id') > 0){
			global $wpdb;

			$contact = $wpdb->get_row("SELECT * FROM wcrm_contacts WHERE ID  = ".GET_Request('id'));
			if($contact){
				$form_id = $contact->form_id;
				$wpdb->delete('wcrm_contacts',['ID' =>$contact->ID]);
				setSuccessMsg('Contact deleted');

				wp_redirect(wcrm_admin_url('marketing/contacts/?list='.$form_id));
			}else{
				setErrorMsg('Invalid Contact');
				wp_redirect(wcrm_admin_url('marketing/lists/'));
			}
		}elseif($action == 'autocomplete_audiences'){
			$this->autocomplete_audiences();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_list'){
			$this->save_list();
		}elseif($action == 'save_campaign_template'){
			$this->save_campaign_template();
		}elseif($action == 'save_campaign'){
			$this->save_campaign();
		}elseif($action == 'save_list_step'){
			$this->save_list_step();
		}elseif($action == 'save_list_question'){
			$this->save_list_question();
		}elseif($action == 'save_lists_types'){
			$this->save_lists_types();
		}elseif($action == 'save_list_comment'){
			$this->save_list_comment();
		}elseif($action == 'save_audience'){
			$this->save_audience();
		}elseif($action == 'suggest_list_inspection'){
			$this->suggest_list_inspection();
		}elseif($action == 'add_list_inspection'){
			$this->add_list_inspection();
		}elseif($action == 'save_leadgenerator'){
			$this->save_leadgenerator();
		}elseif($action == 'leadgen_process_step'){
			$this->leadgen_process_step();
		}elseif($action == 'list_inspection_date_approval'){
			$this->list_inspection_date_approval();
		}elseif($action == 'complete_list_inspection'){
			$this->complete_list_inspection();
		}elseif($action == 'add_contacts_to_audience'){
			$this->add_contacts_to_audience();
		}elseif($action == 'delete_selected_contacts'){
			$list_id = POST_Request('list_id');
			global $wpdb;
			$optin_ids = POST_Request('optin_id');
			foreach($optin_ids as $id){
				$result = $wpdb->delete('wcrm_contacts',['ID' => $id]);
			}
			//die(count($inbox_ids).' Inbox Items Marked as read');
			if(count($optin_ids) > 1) setSuccessMsg(count($optin_ids).' Contacts deleted');
			else setSuccessMsg(count($optin_ids).' Contact deleted');

			wp_redirect(wcrm_admin_url('marketing/contacts/?list_id='.$list_id));
			die();
		 
		}elseif($action == 'delete_selected_lists'){
			global $wpdb;
			$list_ids = POST_Request('list_id');
			foreach($list_ids as $id){
				wp_delete_post($id);
				$wpdb->delete('wcrm_contacts',['form_id' => $id]);
			}
			//die(count($inbox_ids).' Inbox Items Marked as read');
			if(count($list_ids) > 1) setSuccessMsg(count($list_ids).' List deleted');
			else setSuccessMsg(count($list_ids).' List deleted');

			wp_redirect(wcrm_admin_url('marketing/lists'));
			die();
		} 
	}


	public function leadgen_process_step(){
		global $wpdb;
		$form_id = POST_Request('form_id');
		$step = POST_Request('step');
		$formdata = [];
		foreach($_POST as $i => $v){
			$formdata[$i] = $v;
		}
	    $user_ip  = $_SERVER['REMOTE_ADDR'];
		if($step == 1){
			$email = trim(POST_Request('email'));
			

			$formdata['current_step'] = 2;

		}
		//echo $user_ip;
		if($step == 2){
			echo print_r_pre($formdata);
			$email  = gArrayItem($formdata,'email');
			$formdata['current_step'] = 3;
			echo 'email = '.$email;
		}

		//echo "SELECT * FROM wcrm_contacts WHERE form_id = ".$form_id." AND email LIkE '".$email."'";
		$row = $wpdb->get_row("SELECT * FROM wcrm_contacts WHERE form_id = ".$form_id." AND user_ip = '".$user_ip."' ");
		echo 'row'.print_r_pre($row);
		
		$optin_id = 0;		
		if($row && $row->ID > 0){
			$userdata = json_decode($row->userdata,true);

			if(is_array($userdata)){
				foreach($userdata as $i => $v) $formdata[$i] = $v;
			}
			$result = $wpdb->update('wcrm_contacts',['form_id'=> $form_id,
													'user_ip' => $user_ip,
													'userdata' => json_encode($formdata),
													'dateadded' => date('Y-m-d H:i:s')],['ID' => $row->ID]);
			$optin_id = $row->ID;
			echo 'Row updated';
		}else{
			$result = $wpdb->insert('wcrm_contacts',
									['form_id'=> $form_id,													 
									 'email' => $email,	
									 'user_ip' => $user_ip,
									 'userdata' => json_encode($formdata),
									 'dateadded' => date('Y-m-d H:i:s')]);
			if ($result === false) {
				// An error occurred
				echo '<b>MySQL Error:</b> ' . esc_html($wpdb->last_error) . '<br>';
				$wpdb->print_error(); // Optional: outputs detailed error info
			} else {
				echo 'Rows added: ' . $result;
			}
			$optin_id = $wpdb->insert_id;
		}
        
        $send_email = intval(get_post_meta($form_id,'send_leadgen_email',true));
		if($send_email > 0 && $optin_id > 0 && $step == 2){
			$this->send_optin_email($optin_id);
		}
		die();
	}

	public function add_contacts_to_audience(){
		global $wpdb;
		$contact_ids = POST_Request('optin_id');
		$audience_ids = POST_Request('audience_id');
		if(!is_array($contact_ids)) $contaat_ids = [];
		if(!is_array($audience_ids)) $audience_ids = [];
		foreach($contact_ids as $contact_id){
			foreach($audience_ids as $audience_id){
				$row = $wpdb->get_row("SELECT * FROm wcrm_audience_contacts WHERE audience_id = ".$audience_id." AND contact_id = ".$contact_id);
				if($row){
					$wpdb->update('wcrm_audience_contacts',['audience_id' =>$audience_id,'contact_id' => $contact_id,'dateadded' => date("Y-m-d H:i:s")],['ID'=>$row->ID]);
				}else{
					$wpdb->insert('wcrm_audience_contacts',['audience_id' =>$audience_id,'contact_id' => $contact_id,'dateadded' => date("Y-m-d H:i:s")]);
				}
			}
		}
		setSuccessMsg('Records updated');
		wp_redirect(wcrm_admin_url('marketing/contacts'));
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


	/* ##############################
	LISTS
	############################## */
	public function save_list(){
		global $wpdb;

		$list_id 			= POST_Request('list_id');
		$name 	= POST_Request('name');

		if($list_id > 0){
			wp_update_post([
			    'ID'         => $list_id,
			    'post_title' => $name,
			]);
			setSuccessMsg('List Updated');
		}else{
			$list_id = wp_insert_post([
			    'post_title'    => $name,
			    'post_type'     => 'wcrm_list',
			    'post_status'   => 'publish'
			]);

			if($list_id > 0) setSuccessMsg('List Added');
		}
		if($list_id > 0){
			update_post_meta($list_id,'template',POST_Request('template'));
			update_post_meta($list_id,'send_leadgen_email',POST_Request('send_leadgen_email'));
			if(POST_Request('send_leadgen_email')== 1){
				update_post_meta($list_id,'email_subject',POST_Request('email_subject'));
				update_post_meta($list_id,'add_email_banner',POST_Request('add_banner'));
				update_post_meta($list_id,'email_message',POST_Request('email_message'));
			}
		}

		wp_redirect(wcrm_admin_url('marketing/edit-list/?id='.$list_id));
		die();
	}

	public function save_campaign_template(){
		global $wpdb;

		$campaign_template_id 			= POST_Request('campaign_template_id');
		$name 	= POST_Request('name');

		if($campaign_template_id > 0){
			wp_update_post([
			    'ID'         => $campaign_template_id,
			    'post_title' => $name,
			]);
			setSuccessMsg('Campaign Template Updated');
		}else{
			$campaign_template_id = wp_insert_post([
			    'post_title'    => $name,
			    'post_type'     => 'wcrm_template',
			    'post_status'   => 'publish'
			]);

			if($campaign_template_id > 0) setSuccessMsg('Campaign Template Added');
		}
		if($campaign_template_id > 0){
			update_post_meta($campaign_template_id,'template',POST_Request('template'));
			update_post_meta($campaign_template_id,'email_subject',POST_Request('email_subject'));
			update_post_meta($campaign_template_id,'add_email_banner',POST_Request('add_banner'));
			update_post_meta($campaign_template_id,'add_email_header',POST_Request('add_header'));
			update_post_meta($campaign_template_id,'add_email_footer',POST_Request('add_footer'));
			update_post_meta($campaign_template_id,'email_message',POST_Request('email_message'));
			update_post_meta($campaign_template_id,'audience_ids',POST_Request('audience_id'));
		}

		wp_redirect(wcrm_admin_url('marketing/edit-campaign_template/?id='.$campaign_id));
		die();
	}
	public function save_campaign(){
		global $wpdb;

		$campaign_id 			= POST_Request('campaign_id');
		$name 	= POST_Request('name');

		if($campaign_id > 0){
			wp_update_post([
			    'ID'         => $campaign_id,
			    'post_title' => $name,
			]);
			setSuccessMsg('Campaign Template Updated');
		}else{
			$campaign_id = wp_insert_post([
			    'post_title'    => $name,
			    'post_type'     => 'wcrm_campaign',
			    'post_status'   => 'publish'
			]);

			if($campaign_id > 0) setSuccessMsg('Campaign Added');
		}
		if($campaign_id > 0){
			update_post_meta($campaign_id,'template',POST_Request('template'));
			update_post_meta($campaign_id,'email_subject',POST_Request('email_subject'));
			update_post_meta($campaign_id,'add_email_banner',POST_Request('add_banner'));
			update_post_meta($campaign_id,'add_email_header',POST_Request('add_header'));
			update_post_meta($campaign_id,'add_email_footer',POST_Request('add_footer'));
			update_post_meta($campaign_id,'email_message',POST_Request('email_message'));
			update_post_meta($campaign_id,'audience_ids',POST_Request('audience_id'));
		}

		wp_redirect(wcrm_admin_url('marketing/edit-campaign/?id='.$campaign_id));
		die();
	}	public function save_audience(){
		global $wpdb;

		$audience_id 			= POST_Request('audience_id');
		$name 	= POST_Request('name');

		if($audience_id > 0){
			wp_update_post([
			    'ID'         => $audience_id,
			    'post_title' => $name,
			]);
			setSuccessMsg('Audience Updated');
		}else{
			$audience_id = wp_insert_post([
			    'post_title'    => $name,
			    'post_type'     => 'wcrm_audience',
			    'post_status'   => 'publish'
			]);

			if($audience_id > 0) setSuccessMsg('Audience Added');
		}

		wp_redirect(wcrm_admin_url('marketing/edit-audience/?id='.$audience_id));
		die();
	}

	public function get_lists($filter = array()){
		global $wpdb;

		$per_page 	= intval(gArrayItem($filter,'per_page'));
		$pgnum 		= intval(gArrayItem($filter,'pgnum'));

		if($pgnum == 0 ) $pgnum = 1;
		$offset = ($pgnum -1) * $per_page;

		$where = " post_type = 'wcrm_list' ";
		foreach($filter as $index => $value){
			if($index == 'ids'){
				$where .= " AND ID IN(".implode(",",$value).") ";
			}elseif($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		

		$total_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_rows FROM $wpdb->posts WHERE ".$where." ",ARRAY_A),"total_rows");

		$lists = [];
		if($total_rows > 0){
			$lists = $wpdb->get_results("SELECT * FROM $wpdb->posts  WHERE ".$where." ORDER BY post_date DESC  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
			for($i = 0; $i < count($lists); $i++){
			}
		}


		return ['lists' => $lists, 'total_rows' => $total_rows];
	}

	public function get_audiences($filter = array()){
		global $wpdb;

		$per_page 	= intval(gArrayItem($filter,'per_page'));
		$pgnum 		= intval(gArrayItem($filter,'pgnum'));

		if($pgnum == 0 ) $pgnum = 1;
		$offset = ($pgnum -1) * $per_page;

		$where = " post_type = 'wcrm_audience' ";
		foreach($filter as $index => $value){
			if($index == 'ids'){
				$where .= " AND ID IN(".implode(",",$value).") ";
			}elseif($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		

		$total_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_rows FROM $wpdb->posts WHERE ".$where." ",ARRAY_A),"total_rows");

		$audiences = [];
		if($total_rows > 0){
			$audiences = $wpdb->get_results("SELECT * FROM $wpdb->posts  WHERE ".$where." ORDER BY post_date DESC  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}


		return ['audiences' => $audiences, 'total_rows' => $total_rows];
	}
	public function get_campaigns($filter = array()){
		global $wpdb;

		$per_page 	= intval(gArrayItem($filter,'per_page'));
		$pgnum 		= intval(gArrayItem($filter,'pgnum'));

		if($pgnum == 0 ) $pgnum = 1;
		$offset = ($pgnum -1) * $per_page;

		$where = " post_type = 'wcrm_campaign' ";
		foreach($filter as $index => $value){
			if($index == 'ids'){
				$where .= " AND ID IN(".implode(",",$value).") ";
			}elseif($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		

		$total_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_rows FROM $wpdb->posts WHERE ".$where." ",ARRAY_A),"total_rows");

		$campaigns = [];
		if($total_rows > 0){
			$campaigns = $wpdb->get_results("SELECT * FROM $wpdb->posts  WHERE ".$where." ORDER BY post_date DESC  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}


		return ['campaigns' => $campaigns, 'total_rows' => $total_rows];
	}

	public function get_campaign_templates($filter = array()){
		global $wpdb;

		$per_page 	= intval(gArrayItem($filter,'per_page'));
		$pgnum 		= intval(gArrayItem($filter,'pgnum'));

		if($pgnum == 0 ) $pgnum = 1;
		$offset = ($pgnum -1) * $per_page;

		$where = " post_type = 'wcrm_template' ";
		foreach($filter as $index => $value){
			if($index == 'ids'){
				$where .= " AND ID IN(".implode(",",$value).") ";
			}elseif($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		

		$total_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_rows FROM $wpdb->posts WHERE ".$where." ",ARRAY_A),"total_rows");

		$campaign_templates = [];
		if($total_rows > 0){
			$campaign_templates = $wpdb->get_results("SELECT * FROM $wpdb->posts  WHERE ".$where." ORDER BY post_date DESC  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}


		return ['campaign_templates' => $campaign_templates, 'total_rows' => $total_rows];
	}

	public function autocomplete_audiences(){
		global $wpdb;
		//header('Content-Type: application/json');

		$q = strtolower(sanitize_text_field(GET_Request('q')));
		echo "SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_audience' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 100";

	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_audience' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 100");


	    $result = [];

	    // Check if posts were found
		$html = '<div>';
	    foreach($rows as $row){

				$html .= '<input type="checkbox" name="audience_id[]" value="'.$row->ID.'" data-audience_name="'.$row->post_title.'" > '.$row->post_title;
				$html .= '</div>';

				//array_push($result, array('value' => $row->ID, 'text' => $row->post_title, 'html' => $html));


	    }
	    echo $html;

	    // Reset post data
	    wp_reset_postdata();

		die();
	}
	public function get_contacts($filter = array()){
		global $wpdb;

		$per_page 	= intval(gArrayItem($filter,'per_page'));
		$pgnum 		= intval(gArrayItem($filter,'pgnum'));

		if($pgnum == 0 ) $pgnum = 1;
		$offset = ($pgnum -1) * $per_page;



		$where = " email is not NULL ";
		foreach($filter as $index => $value){
			if($index == 'ids'){
				$where .= " AND ID IN(".implode(",",$value).") ";
			}elseif($index == 'list_ids' && is_array($value)){
				$where .= " AND form_id IN (".implode(",",$value). ")";
			
			}elseif($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		
		$sql = "SELECT COUNT(*) as total_optins FROM wcrm_contacts WHERE ".$where." ";
		$total_optins = gArrayItem($wpdb->get_row($sql,ARRAY_A),"total_optins");

		$optins = [];
		if($total_optins > 0){
			$optins = $wpdb->get_results("SELECT * FROM wcrm_contacts  WHERE ".$where." ORDER BY dateadded DESC  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
			for($i = 0; $i < count($optins); $i++){
			}
		}


		return ['optins' => $optins, 'total_optins' => $total_optins];
	}


	public function get_list($id = 0){
		global $wpdb;

		$list = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE ID = ".intval($id), ARRAY_A);

		return $list;
	}

	public function get_list_by_slug($slug){
		global $wpdb;

		$list = $wpdb->get_row("SELECT * FROM wcrm_lists WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($list,'ID') > 0){
			$list['name'] = stripslashes($list['name']);
		}

		return $list;
	}



	public function autocomplete_list(){
		global $wpdb;
		header('Content-Type: application/json');

		$q = sanitize_text_field(GET_Request('q'));

	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_lists' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 10");


	    $result = [];

	    // Check if posts were found
	    foreach($rows as $row){

				$html = '<div>';
				$html .= '<input type="hidden" name="list[]" value="'.$row->ID.'" > '.$row->post_title;
				$html .= '</div>';

				array_push($result, array('value' => $row->ID, 'text' => $row->post_title, 'html' => $html));

	    }

	    // Reset post data
	    wp_reset_postdata();

		echo wcrm_jsonEncode($result);
		die();
	}

	public function delete_list($id = 0, $redirect = true){
		global $wpdb;

		wp_delete_post($id);

		if($redirect){
			setSuccessMsg('Company Deleted Successfully');
			wp_redirect(wcrm_admin_url('lists'));
			die();
		}
	}



	public function get_list_json($list_id = 0){
		$list = get_post($list_id);

		$data = json_decode($list->post_content,true);
		$data['list_name'] = $list->post_title;
		$data['list_id'] = $list_id;

		header("Content-Type: application/json");
		echo json_encode($data);
		die();

	}

	/* ##############################
	LEAD GENERATOR
	############################## */


	public function get_leadgenerators($filter = array()){
		global $wpdb;

		$where = " post_type = 'wcrm_leadgenerator'  AND post_status = 'publish'";
		foreach($filter as $index => $value){
			if($index == 'ids'){
				$where .= " AND ID IN(".implode(",",$value).") ";
			}elseif($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		

		$total_leadgenerators = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_leadgenerators FROM ".$wpdb->posts." WHERE ".$where." ",ARRAY_A),"total_leadgenerators");

		$leadgenerators = [];
		if($total_leadgenerators > 0){

			$leadgenerators = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE ".$where." ORDER BY post_date DESC",ARRAY_A);
			for($i = 0; $i < count($leadgenerators); $i++){
			}
		}


		return ['leadgenerators' => $leadgenerators, 'total_leadgenerators' => $total_leadgenerators];
	}

	public function get_leadgenerator($id = 0){
		global $wpdb;

		$leadgenerator = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE ID = ".intval($id), ARRAY_A);

		return $leadgenerator;
	}

	public function get_leadgenerator_by_slug($slug){
		global $wpdb;

		$leadgenerator = $wpdb->get_row("SELECT * FROM wcrm_leadgenerators WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($leadgenerator,'ID') > 0){
			$leadgenerator['name'] = stripslashes($leadgenerator['name']);
		}

		return $leadgenerator;
	}



	public function autocomplete_leadgenerator(){
		global $wpdb;
		header('Content-Type: application/json');

		$q = sanitize_text_field(GET_Request('q'));

	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_leadgenerators' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 10");


	    $result = [];

	    // Check if posts were found
	    foreach($rows as $row){

				$html = '<div>';
				$html .= '<input type="hidden" name="leadgenerator[]" value="'.$row->ID.'" > '.$row->post_title;
				$html .= '</div>';

				array_push($result, array('value' => $row->ID, 'text' => $row->post_title, 'html' => $html));

	    }

	    // Reset post data
	    wp_reset_postdata();

		echo wcrm_jsonEncode($result);
		die();
	}

	public function delete_leadgenerator($id = 0, $redirect = true){
		global $wpdb;

		wp_delete_post($id);

		if($redirect){
			setSuccessMsg('Company Deleted Successfully');
			wp_redirect(wcrm_admin_url('leadgenerators'));
			die();
		}
	}



	public function get_leadgenerator_json($leadgenerator_id = 0){
		$leadgenerator = get_post($leadgenerator_id);

		$data = json_decode($leadgenerator->post_content,true);
		$data['leadgenerator_name'] = $leadgenerator->post_title;
		$data['leadgenerator_id'] = $leadgenerator_id;

		header("Content-Type: application/json");
		echo json_encode($data);
		die();

	}

	public function send_optin_email($optin_id = 0,$debug = 0){
		global $wpdb;

		$optin = $wpdb->get_row("SELECT * FROM wcrm_contacts WHERE ID = ".$optin_id);
		echo print_r_pre($optin);

		if($optin){

			$receiver_email = $optin->email;
			$leadgenerator_id = $optin->form_id;

			$options = [];
			$options['userdata'] = json_decode($optin->userdata,true);

			$email_settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
			if(!is_array($email_settings)) $email_settings = [];

		    $sender_email = gArrayItem($email_settings,'sender_email');

	        $template_subject  = get_post_meta($leadgenerator_id,'email_subject',true);
	        $template_message = get_post_meta($leadgenerator_id,'email_message',true);
	        $add_banner = get_post_meta($leadgenerator_id,'add_email_banner',true);


			$email_template_header 					= stripslashes(get_option('wcrm-email_template_header'));
			$email_template_banner 					= stripslashes(get_option('wcrm-email_template_banner'));
			$email_template_footer 					= stripslashes(get_option('wcrm-email_template_footer'));
			$email_content_border_color 			= get_option('wcrm-email_content_border_color');
			$email_content_padding      			= get_option('wcrm-email_content_padding');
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
			if($add_banner == 1){
				$template_message = $template_message.$email_template_banner;
			}
		 
			$template_message 		= '<div style="max-width:550px;width:100%;margin:0px auto;'.$border_style.'">'.$email_template_header.'<div style="'.$body_style.'">'.$template_message.'</div>'.$email_template_footer.'</div>';

			$subject = wcrm_replace_dynamic_fields($template_subject,$options);
			$message = wcrm_replace_dynamic_fields($template_message,$options);




			if($sender_email != '' && $receiver_email != '' && $subject != '' && $message != ''){
				$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
				$headers .= "From: ~ ".gArrayItem($email_settings,'sender_name')." ~ <".$sender_email.">" . "\r\n";

				//$headers .= 'MIME-Version: 1.0' . "\r\n";
				if($debug!= 1)@wp_mail($receiver_email, $subject, $message,$headers);
				
			}
			
			if($debug == 1){
				echo 'Subject:<br>'.$subject.'<br><br>Message:<br>'.$message;
				die();
			}
		}

	}

}