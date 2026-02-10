<?php

function wcrm_get_task_email_subject_prepend(){
	return 	'[CASE #%TASK_NUM%] ';
}


function wcrm_replace_dynamic_fields($content = '', $data = []){

	$customer 		= gArrayItem($data,'customer');
	$task_activity 	= gArrayItem($data,'task_activity');
	$task 			= gArrayItem($data,'task');
	$admin 			= gArrayItem($data,'admin');


	if($customer){
		if(strpos($content,'%CUSTOMER_EMAIL%') !== false) 		$content = str_replace('%CUSTOMER_EMAIL%',$customer->user_email,$content);
		if(strpos($content,'%CUSTOMER_FIRSTNAME%') !== false) 	$content = str_replace('%CUSTOMER_FIRSTNAME%',get_user_meta($customer->ID,'first_name',true),$content);
		if(strpos($content,'%CUSTOMER_LASTNAME%') !== false) 	$content = str_replace('%CUSTOMER_LASTNAME%',get_user_meta($customer->ID,'last_name',true),$content);
	}

	if($admin){
		if(strpos($content,'%ADMIN_EMAIL%') !== false) 		$content = str_replace('%ADMIN_EMAIL%',$admin->user_email,$content);
		if(strpos($content,'%ADMIN_FIRSTNAME%') !== false) 	$content = str_replace('%ADMIN_FIRSTNAME%',get_user_meta($admin->ID,'first_name',true),$content);
		if(strpos($content,'%ADMIN_LASTNAME%') !== false) 	$content = str_replace('%ADMIN_LASTNAME%',get_user_meta($admin->ID,'last_name',true),$content);
		if(strpos($content,'%ADMIN_USERNAME%') !== false) 	$content = str_replace('%ADMIN_USERNAME%',$admin->user_email,$content);
		if(strpos($content,'%ADMIN_PASSWORD%') !== false) 	$content = str_replace('%ADMIN_PASSWORD%',get_user_meta($admin->ID,'wcrm_user_plain_password',true),$content);
	}


	if(strpos($content,'%LOGIN_LINK%') !== false) 	$content = str_replace('%LOGIN_LINK%',wcrm_admin_url(),$content);

	if(strpos($content,'%RESET_PASSWORD_LINK%') !== false){
		$reset_pass_link = wcrm_admin_url().'login/?resetpass_token='.gArrayItem($data,'resetpass_token');
		$content = str_replace('%RESET_PASSWORD_LINK%',$reset_pass_link,$content);
	}

	if(gArrayItem($task,'ID') > 0){
		if(strpos($content,'%TASK_NUM%') !== false) $content = str_replace('%TASK_NUM%',wcrm_get_task_number($task),$content);
		if(strpos($content,'%TASK_SUBJECT%') !== false) $content = str_replace('%TASK_SUBJECT%',gArrayItem($task,'subject'),$content);

		if(strpos($content,'%TASK_DETAIL_LINK%') !== false){

			$task_number = wcrm_get_task_number($task,POST_Request('active_date'));

			$link = wcrm_admin_url('tasks/details').'?id='.$task_number;
			$content = str_replace('%TASK_DETAIL_LINK%',$link,$content);

		}


		if(strpos($content,'%TASK_INSPECTION_DATE%') !== false){

			if(gArrayItem($data,'inspection_date') != ''){
				$content = str_replace('%TASK_INSPECTION_DATE%',gArrayItem($data,'inspection_date'),$content);
			}else{

				$dates = [];
				if($task_activity){	
					$html = '';
					$details = json_decode(gArrayItem($task_activity,'details'),true);
					if(!is_array($details)) $details = [];

					$dates = gArrayItem($details,'inspection_dates');
				}else{
			
					$inspection_data = json_decode(gArrayItem($task,'inspection_data'),true);
					if(!is_array($inspection_data)) $inspection_data = [];
					$dates = [];
					foreach($inspection_data as $data){
						array_push($dates,gArrayItem($data,'date'));
					}
				}
			}

			if(!is_array($dates)) $dates = [];
			$content = str_replace('%TASK_INSPECTION_DATE%',implode(", ",$dates),$content);
		}

		if(strpos($content,'%OLD_TASK_INSPECTION_DATE%') !== false){
			$content = str_replace('%OLD_TASK_INSPECTION_DATE%',gArrayItem($data,'old_inspection_date'),$content);
		}

		if(strpos($content,'%AGREE_TASK_INSPECTION_DATE_LINK%') !== false){
			$link = get_bloginfo('url').'?wcrm_action=agree_inspection_date&task='.gArrayItem($task,'ID');
			if($task_activity) $link .= '&activity='.gArrayItem($task_activity,'activity_id');

			$link = wcrm_generate_short_url($link);

			$content = str_replace('%AGREE_TASK_INSPECTION_DATE_LINK%',$link,$content);
		}

		if(strpos($content,'%REQUESTED_PRODUCTS_TABLE%') !== false){
			$requested_products_table = wcrm_requested_products_table($task);
			$content = str_replace('%REQUESTED_PRODUCTS_TABLE%',$requested_products_table,$content);
		}

		if(strpos($content,'%TASK_REQUESTED_PRODUCTS_REPLY_LINK%') !== false){
			$link = get_bloginfo('url').'?wcrm_action=reply_task_products_request&task='.gArrayItem($task,'ID');
			if($task_activity) $link .= '&activity='.gArrayItem($task_activity,'activity_id');

			$link = wcrm_generate_short_url($link);

			$content = str_replace('%TASK_REQUESTED_PRODUCTS_REPLY_LINK%',$link,$content);
		}
	}

	if(strpos($content,'%MESSAGE%') !== false) $content = str_replace('%MESSAGE%','“<em>'.gArrayItem($data,'message').'</em>”',$content);
	if(strpos($content,'%REPLY_STATUS%') !== false) $content = str_replace('%REPLY_STATUS%',gArrayItem($data,'reply_status'),$content);
	if(strpos($content,'%UPDATED_DETAILS%') !== false) $content = str_replace('%UPDATED_DETAILS%','<em>'.gArrayItem($data,'updated_details').'</em>',$content);

	if(gArrayItem($data,'subject') != ''){
		if(strpos($content,'%SUBJECT%') !== false) $content = str_replace('%SUBJECT%',gArrayItem($data,'subject'),$content);
	}

	if(strpos($content,'%ADMIN_SIGNATURE%') !== false){
		$signature = '';
		if($task){
			if(gArrayItem($task,'admin_id') > 0){
				$signature = get_user_meta($task['admin_id'],'wcrm_user_signature',true);
			}
		}
		$content = str_replace('%ADMIN_SIGNATURE%',$signature,$content);
	}

	if(strpos($content,'%FOOTER_TEXT%') !== false){
		$content = str_replace('%FOOTER_TEXT%',get_option('wcrm-email_template_footer_text'),$content);
	}
	return $content;
}

function wcrm_send_email($code = '', $options = [],$cc_emails = []){

	$sender_email = '';
	$receiver_email = gArrayItem($options,'receiver_email');

	$email_settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
	if(!is_array($email_settings)) $email_settings = [];

    if(substr($code,0,9) == 'customer_'){
        $sender_email = gArrayItem($email_settings,'sender_email');
    }
    if(substr($code,0,6) == 'admin_'){

        $sender_email = gArrayItem($email_settings,'sender_email');
    }


	$template_subject = stripslashes(get_option('wcrm-email_template_subject_'.$code));
	$add_banner = stripslashes(get_option('wcrm-email_template_banner_'.$code));
	$template_message = stripslashes(get_option('wcrm-email_template_message_'.$code));

	if(substr($code,0,17) == 'customer_task_' && is_array(gArrayItem($options,'task'))){
		$template_subject = wcrm_get_task_email_subject_prepend().$template_subject;
	}

	$email_template_header 	= stripslashes(get_option('wcrm-email_template_header'));
	$email_template_banner 	= stripslashes(get_option('wcrm-email_template_banner'));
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
	if($add_banner == 1){
		$template_message = $template_message.$email_template_banner;
	}
 
	$template_message 		= '<div style="max-width:550px;width:100%;margin:0px auto;'.$border_style.'">'.$email_template_header.'<div style="'.$body_style.'">'.$template_message.'</div>'.$email_template_footer.'</div>';

	$subject = wcrm_replace_dynamic_fields($template_subject,$options);
	$message = wcrm_replace_dynamic_fields($template_message,$options);




	if($sender_email != '' && $receiver_email != '' && $subject != '' && $message != ''){
		$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
		$headers .= "From: ~ ".gArrayItem($email_settings,'sender_name')." ~ <".$sender_email.">" . "\r\n";

		if(is_array($cc_emails) && count($cc_emails) > 0){
			$headers .= 'CC: '.implode(", ",$cc_emails) . "\r\n";
		}
		//$headers .= 'MIME-Version: 1.0' . "\r\n";
		@wp_mail($receiver_email, $subject, $message,$headers);
		
	}
	
	if(gArrayItem($options,'debug') == 1){
		echo 'Subject:<br>'.$subject.'<br><br>Message:<br>'.$message;
		die();
	}

}


