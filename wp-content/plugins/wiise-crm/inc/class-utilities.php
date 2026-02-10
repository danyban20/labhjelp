<?php 

class wcrmUtilities{

	public function __construct(){
	}


	public function get_actions($action = ''){
		if($action == 'get_countries'){
			$this->get_countries();
		}elseif($action == 'get_states'){
			$this->get_states();
		}elseif($action == 'sync_email_contacts'){
			$this->sync_email_contacts();
		}
	}

	public function post_actions($action = ''){
		/*
		if($action == 'delete-setting' && GET_Request('id') > 0){
			$this->delete_setting(GET_Request('id'));
		}
		*/
		if($action == 'mark_inbox_read'){
			$inbox_ids = POST_Request('inbox_id');
			if(!is_array($inbox_ids)) $inbox_ids = POST_Request('id');
			if(!is_array($inbox_ids) && $inbox_ids > 0){
				$inbox_ids = [];
				$inbox_ids[] = $inbox_ids;
			}
			foreach($inbox_ids as $id){
				update_post_meta($id,'read_status','read');
			}
			//die(count($inbox_ids).' Inbox Items Marked as read');
			if(count($inbox_ids) > 1) setSuccessMsg(count($inbox_ids).' Inbox Items Marked as read');
			else setSuccessMsg(count($inbox_ids).' Inbox Item Marked as read');

			wp_redirect(wcrm_admin_url('dashboard/inbox'));
		}
		if($action == 'reload_inbox'){
		}
		if($action == 'mark_inbox_unread'){
			$inbox_ids = POST_Request('inbox_id');
			foreach($inbox_ids as $id){
				update_post_meta($id,'read_status','unread');
			}
			//die(count($inbox_ids).' Inbox Items Marked as read');
			if(count($inbox_ids) > 1) setSuccessMsg(count($inbox_ids).' Inbox Items Marked as unread');
			else setSuccessMsg(count($inbox_ids).' Inbox Item Marked as unread');

			wp_redirect(wcrm_admin_url('dashboard/inbox'));
		}
		if($action == 'delete_selected_inbox'){
			global $wpdb;
			$inbox_ids = POST_Request('inbox_id');
			foreach($inbox_ids as $id){
				$result = $wpdb->update($wpdb->posts,['post_status' => 'deleted'],['ID' => $id]);
			}
			//die(count($inbox_ids).' Inbox Items Marked as read');
			if(count($inbox_ids) > 1) setSuccessMsg(count($inbox_ids).' Inbox Items deleted');
			else setSuccessMsg(count($inbox_ids).' Inbox Item deleted');

			wp_redirect(wcrm_admin_url('dashboard/inbox'));
			die();
		}
		if($action == 'mark_inbox_read'&& POST_Request('id')){
			update_post_meta(POST_Request('id'),'read_status','read');
		}
		if($action == 'mark_inbox_unread'&& POST_Request('id')){
			update_post_meta(POST_Request('id'),'read_status','unread');
		}
		if($action == 'mark_inbox_unimportant'&& POST_Request('id')){
			update_post_meta(POST_Request('id'),'read_status','unimportant');
		}
		if($action == 'mark_all_inbox_read'){
			global $wpdb;
			$updated = 0;

			$args = [
				'post_type'      => WCRM_INBOX_POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => -1,
			];

			$query = new WP_Query($args);

			if ($query->have_posts()) {
				$class_task = new wcrmTasks;
				foreach ($query->posts as $post) {
					update_post_meta($post->ID,'read_status','read');
					$updated++;
				}
			}
			
			if($updated > 1) setSuccessMsg($updated.' Inbox Items Marked as Read');
			else setSuccessMsg($updated.' Inbox Item Marked as Read');
			wp_redirect(wcrm_admin_url('dashboard/inbox'));
			die();
		}
		if($action == 'mark_all_inbox_unread'){
			global $wpdb;
			$updated = 0;

			$args = [
				'post_type'      => WCRM_INBOX_POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => -1,
			];

			$query = new WP_Query($args);

			if ($query->have_posts()) {
				$class_task = new wcrmTasks;
				foreach ($query->posts as $post) {
					update_post_meta($post->ID,'read_status','unread');
					$updated++;
				}
			}
			
			if($deleted > 1) setSuccessMsg($updated.' Inbox Items Marked as Unread');
			else setSuccessMsg($deleted.' Inbox Item Marked as Unread');
			wp_redirect(wcrm_admin_url('dashboard/inbox'));
			die();
		}
		if($action == 'force_delete_all_inbox'){
			global $wpdb;
			$deleted = 0;

			$args = [
				'post_type'      => WCRM_INBOX_POST_TYPE,
				'post_status'    => 'any',
				'posts_per_page' => -1,
			];

			$query = new WP_Query($args);

			if ($query->have_posts()) {
				$class_task = new wcrmTasks;
				foreach ($query->posts as $post) {
					$sender_email = get_post_meta($post->ID, 'sender_email',true);
					if($sender_email != ''){
						$user = get_user_by( 'email', $sender_email );
						$user_level = get_user_meta($user->ID,'wcrm_user_level',true);
						if($user_level == ''){
							$user_level = wcrm_get_user_role($user);
						}
						if($user_level == 'subscriber'){
							if ( $user ) {
								$tasks = $wpdb->get_results("SELECT * FROM wcrm_tasks WHERE user_id = ".$user->ID,ARRAY_A);
								foreach($tasks as $task){
									echo 'Deleted task'.$task['ID'].'';
									$class_task->delete_task($task['ID'],false);
								}
								$wpdb->delete($wpdb->users,['ID' => $user->ID]);				
								$wpdb->delete($wpdb->usermeta,['user_id' => $user->ID]);				
							}
						}
					}
					if (wp_delete_post($post->ID, true)) {
						$deleted++;
					}
					echo '<br>';
				}
			}
			update_option('wcrm_last_email_cron',0);
			
			if($deleted > 1) setSuccessMsg($deleted.' Inbox Items deleted');
			else setSuccessMsg($deleted.' Inbox Item deleted');
			wp_redirect(wcrm_admin_url('dashboard/inbox'));
			die();
		}
	}

	public function get_countries(){
		global $wpdb;

		$countries = wcrm_get_countries();

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($countries);		

		die();
	}

	public function get_states(){
		global $wpdb;

		$states = wcrm_get_states(GET_Request('country'));

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($states);		

		die();
	}

	public function sync_email_contacts($filter = []){
		global $wpdb;

		$per_page = (GET_Request('per_page') > 0) ? GET_Request('per_page') : 500;
		$pgnum    = (GET_Request('pgnum') > 0) ? (int)GET_Request('pgnum') : 1;
		$offset  = ($pgnum - 1) * $per_page;

		global $wpdb;



		$sql = "SELECT * FROM $wpdb->postmeta WHERE meta_key = 'sender_email'  LIMIT ".$per_page." OFFSET ".$offset;

		echo $sql;

		$rows = $wpdb->get_results($sql,ARRAY_A);
		//echo print_r_pre($rows);
		//die();

        if($pgnum == 1){
        	$wpdb->query("DELETE FROM wcrm_email_contacts");
        }


        foreach($rows as $row){
	        $post_id = intval(gArrayItem($row,'post_id'));
        	$post = get_post($post_id);
        	if($post){

	            $status     = wcrm_get_status_name_text(gArrayItem($row,'status'));

	            $sender_email   = trim(gArrayItem($row,'meta_value'));

	            $sender_name    = trim(get_post_meta($post_id,'sender_name',true));

	            $first_contact_sql = "SELECT *  
	                                FROM $wpdb->posts a 
	                                LEFT JOIN $wpdb->postmeta b ON a.ID = b.post_id 
	                                WHERE b.meta_id IS NOT NULL 
	                                AND b.meta_key = 'sender_email' 
	                                AND b.meta_value = '".$sender_email."'
	                                ORDER BY a.post_date ASC LIMIT 1";
	            
	            $first_contact    = gArrayItem($wpdb->get_row($first_contact_sql,ARRAY_A),"post_date");

	            $sql_count      = "SELECT COUNT(a.ID) as emails_sent 
	                                FROM $wpdb->posts a 
	                                LEFT JOIN $wpdb->postmeta b ON a.ID = b.post_id 
	                                WHERE b.meta_id IS NOT NULL 
	                                AND b.meta_key = 'sender_email' 
	                                AND b.meta_value = '".$sender_email."'";
	            $emails_sent    = gArrayItem($wpdb->get_row($sql_count,ARRAY_A),"emails_sent");
	            $last_contact_sql = "SELECT *  
	                                FROM $wpdb->posts a 
	                                LEFT JOIN $wpdb->postmeta b ON a.ID = b.post_id 
	                                WHERE b.meta_id IS NOT NULL 
	                                AND b.meta_key = 'sender_email' 
	                                AND b.meta_value = '".$sender_email."'
	                                ORDER BY a.post_date DESC LIMIT 1";
	            
	            $last_contact    = gArrayItem($wpdb->get_row($last_contact_sql,ARRAY_A),"post_date");

	            $num_found = intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_found FROM wcrm_email_contacts WHERE email LIKE '".$sender_email."' ",ARRAY_A),"num_found"));

	            echo $sender_email.'-'.$num_found.'<br>';
	            if($num_found == 0){
	            	$wpdb->insert('wcrm_email_contacts',['email' =>$sender_email,'name' => $sender_name,'num_sent' => $emails_sent,'post_id' => $row['post_id'],'first_contact' => $first_contact,'last_contact' => $last_contact]);
	            
	            }
	        }
        }

        if(count($rows) > 0){
        	?>
        	<html><head></head><body>
        	<script>
				setTimeout(function (){ 
					window.location = "<?php echo wcrm_admin_url().'?wcrm_action=sync_email_contacts&pgnum='.($pgnum+1) ?>" 
				},5000);
			</script>
			</body></html>
			<?php
        }
		


		die();
	}

	public function get_email_contacts($filter = []) {
		global $wpdb;

		$per_page = (gArrayItem($filter,'per_page') > 0) ? (int)$filter['per_page'] : 50;
		$pgnum    = (gArrayItem($filter,'pgnum') > 0) ? (int)$filter['pgnum'] : 1;
		$offset  = ($pgnum - 1) * $per_page;
		$where  = "WHERE 1";
		if(gArrayItem($filter,'srch') != '') $where .= " AND email LIKE '%".$filter['srch']."%' OR name LIKE '%".$filter['srch']."%' ";

		$total_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_rows FROM wcrm_email_contacts ".$where,ARRAY_A),"total_rows");

		$rows = $wpdb->get_results("SELECT * FROM wcrm_email_contacts ".$where." ORDER BY num_sent DESC LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);

		return [
			'total_rows' => $total_rows,
			'rows'       => $rows
		];
	}
}