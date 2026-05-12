<?php

function wcrm_get_task_admin_ids($task = [], $task_date = ''){
    $admin_ids = [];
    $admin_id = 0;
    $task_type = gArrayItem($task,'task_type');
    if($task_type == 'recurring'){
        $admin_ids = json_decode(wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'admin_ids'),true);
        if(!is_array($admin_ids)) $admin_ids = [];

        $admin_id = intval(wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task['ID']],'admin_id'));

       //if(!is_array($admin_ids)) $admin_id = wcrm_get_task_meta($task, ''
    }

    $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);
    if(!is_array($admin_ids)) $admin_ids = [];
    $admin_id = intval(gArrayItem($task,'admin_id'));

               
    if($admin_id > 0 && count($admin_ids) == 0) $admin_ids[] = $admin_id;
    return $admin_ids;

}

function wcrm_get_task_activity_template_data($activity, $task = []){
    global $wpdb;

    $data = [];

    //echo print_r_pre($activity);

    $data['ID']             = $activity['ID'];
    $data['icon']          = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/customer-comment.svg" >';
    $data['date']           = wcrm_date_format($activity['dateupdated']);
    $data['title_2']       = wcrm_get_status_name_text($activity['action']);
    $data['show_activity'] = true;

    $teaser         = '';
    $details_html   = '';
    $lastname       = '';
    if($activity['action'] == 'added'){
        if($activity['admin_id'] > 0){
            $admin      = get_user_by('ID',$activity['admin_id']);
            $firstname  = get_user_meta($admin->ID,'first_name',true);
            $lastname   = get_user_meta($admin->ID,'last_name',true);
            if($firstname == '') $firstname = 'Admin';
        }else{

            $firstname  = gArrayItem($task,'customer_firstname');
            $lastname   = gArrayItem($task,'customer_lastname');
        }
        $creator_name  = $firstname.' '.$lastname;

        if(gArrayItem($task,'created_from') == 'email' || strpos(gArrayItem($task,'created_from'),'inbox-') !== false){
            $from = str_replace('inbox-','',$task['created_from']);
            $sender_name = get_post_meta($from,'sender_name',true);
            $sender_email = get_post_meta($from,'sender_email',true);
            $user = $wpdb->get_row("SELECT * FROM $wpdb->users WHERE user_email LIKE '".$sender_email."' ",ARRAY_A);
            $company_name = '';
            if(gArrayItem($user,'ID') > 0){
                $company_id = get_user_meta($user['ID'],'company_id',true);
                $creator_firstname  = get_user_meta($user['ID'],'first_name',true);
                $creator_lastname  = get_user_meta($user['ID'],'last_name',true);
                $creator_name = $creator_firstname.' '.$creator_lastname;
                if($company_id > 0){
                    $company = get_post($company_id);
                    if($company) $company_name = $company->post_title;
                }
            }

            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/added-by-mail.svg" >';
            $data['title']      = 'Task received by mail';
            $data['title_3']    = 'Task received';
            if($creator_name != ''){
                $data['title'] .= ' by '.$creator_name;
                if($company_name != '') $data['title'] .= ' ('.$company_name.')';
            }
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/task_created.svg" >';
            $data['title']      = 'Task created via admin by '.$creator_name;
            $data['title_3']    = 'Task created';
        }

        $teaser             = '<b>Subject:</b> '.gArrayItem($task,'subject');
        $details_html       =  '<p>'.$data['title'].'</p>';
        $details_html       .= '<p><b>Subject:</b><br>'.gArrayItem($task,'subject').'</p>';
        $details_html       .= '<p><b>Message:</b><br>'.nl2br(gArrayItem($task,'description')).'</p>';
        $checklists = json_decode(gArrayItem($task,'checklist'),true);
        if(is_array($checklists) && count($checklists) > 0){
            $details_html .= '<p><div class="d-block">';
            $details_html .= '<div class="inspection_data_tbl mb-4">';
            $details_html .= '<b>Checklist:</b><br>';
            foreach($checklists as $checklist){
                $details_html .= $checklist.'<br>';
            }
            $details_html .= '</div>';
            $details_html .= '</div></p>';
        }
        if(gArrayItem($activity,'details') != '') $details_html .= gArrayItem($activity,'details');


    }elseif($activity['action'] == 'updated'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details_html       = trim($activity['details']);
        $data['title']      = 'Task updated by '.$firstname;
        $data['title_3']    = 'Task updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user-note.svg" >';
    }elseif($activity['action'] == 'customer_comment'){
        $firstname  = gArrayItem($task,'customer_firstname');
        $lastname   = gArrayItem($task,'customer_lastname');

        $details_html       = $activity['details'];
        //$details_html       = nl2br($details_html);

        if(strpos($details_html,'<p id="reply-intro">') !== false){
            $tmp = explode('<p id="reply-intro">',$details_html);
            $details_html = gArrayItem($tmp,0);
            $details_html = wcrmRemovefirstAndLastBr($details_html);
        }

        if(strpos($details_html,'<div id="yahoo_quoted_') !== false){
            $tmp = explode('<div id="yahoo_quoted_',$details_html);
            $details_html = gArrayItem($tmp,0);
            $details_html = wcrmRemovefirstAndLastBr($details_html);
        }

        if(strpos($details_html,'<div class="gmail_quote') !== false){
            $tmp = explode('<div class="gmail_quote',$details_html);
            $details_html = gArrayItem($tmp,0);
            $details_html = wcrmRemovefirstAndLastBr($details_html);
        }

        if(strpos($details_html,'<div id="appendonsend"></div>') !== false){
            $tmp = explode('<div id="appendonsend"></div>',$details_html);
            $details_html = gArrayItem($tmp,0);
            $details_html = wcrmRemovefirstAndLastBr($details_html);
        }

        $details_html = str_replace('<div></div>','',$details_html);
        $details_html = str_replace('<div><br></div>','',$details_html);
        $details_html = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $details_html);

        $teaser             = wcrm_get_task_teaser_text($details_html);

        $data['title']      = 'Comment by customer';
        $data['title_3']    = 'Comment by customer';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/customer-comment.svg" >';
    }elseif($activity['action'] == 'admin_comment'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details = json_decode(gArrayItem($activity,'details'),true);
        $entries = gArrayItem($details,'entries');
        if(is_array($entries) && count($entries) > 0){
            $entry = gArrayItem($entries,count($entries)-1); 
            if(is_array($entry)){
                if(gArrayItem($entry,'new') != ''){
                    $teaser             = '<b>New content:</b> '.gArrayItem($entry,'new');
                    $details_html       = '<b>Old content:</b> '.gArrayItem($entry,'old').'<b>'.'<br>New content: </b>'.gArrayItem($entry,'new');
                }
            }
        }else{

            $teaser             = str_replace('Comments','Content',wcrm_get_task_teaser_text(gArrayItem($activity,'details')));
            $details_html       = nl2br($activity['details']);
        }

        $data['title']      = 'Content Added by '.$firstname;
        $data['title_3']    = 'Content Added by '.$firstname;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/customer-comment-2.svg" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user-note.svg" >';
        }
    }elseif($activity['action'] == 'admin_email_reply'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details = json_decode(gArrayItem($activity,'details'),true);
        $entries = gArrayItem($details,'entries');
        if(is_array($entries) && count($entries) > 0){
            $entry = gArrayItem($entries,count($entries)-1); 
            if(is_array($entry)){
                if(gArrayItem($entry,'new') != ''){
                    $teaser             = '<b>New content:</b> '.gArrayItem($entry,'new');
                    $details_html       = '<b>Old content:</b> '.gArrayItem($entry,'old').'<b>'.'<br>New content: </b>'.gArrayItem($entry,'new');
                }
            }
        }else{

            $teaser             = str_replace('Comments','Content',wcrm_get_task_teaser_text(gArrayItem($activity,'details')));
            $details_html       = nl2br($activity['details']);
        }

        $data['title']      = 'Email Reply Added by '.$firstname;
        $data['title_3']    = 'Email Reply Added by '.$firstname;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/email-sent.svg" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user-note.svg" >';
        }
    }elseif($activity['action'] == 'admin_comment_updated'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details = json_decode(gArrayItem($activity,'details'),true);
        $entries = gArrayItem($details,'entries');
        if(is_array($entries) && count($entries) > 0){
            $entry = gArrayItem($entries,count($entries)-1); 
            $details_html .= print_r_pre($entry);
           if(is_array($entry)){
                if(gArrayItem($entry,'new') != ''){
                    $teaser             = '<b>New comment:</b> '.gArrayItem($entry,'new');
                    $details_html       = '<b>Old comment:</b> '.gArrayItem($entry,'old').'<br>'.'<b>New comment: </b>'.gArrayItem($entry,'new');
                }
            }
        }else{

            $teaser             = wcrm_get_task_teaser_text(gArrayItem($activity,'details'));
            $details_html       = nl2br($activity['details']);
        }
        //$details_html .= print_r_pre($details);

        $data['title']      = 'Content by '.$firstname;
        $data['title_3']    = 'Content by '.$firstname;
        $data['show_activity'] = false;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/customer-comment-2.svg" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user-note.svg" >';
        }
    }elseif($activity['action'] == 'customer_removed'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details = json_decode(gArrayItem($activity,'details'),true);
        $user_id = gArrayItem($details,'user_id');
        if($user_id > 0){
            $users_class = new wcrmUsers;
            $customer = $users_class->get_user($user_id);
            if(gArrayItem($customer,'ID') > 0){
                $customer_firstname = gArrayItem($customer,'firstname');
                $customer_lastname = gArrayItem($customer,'lastname');
                $customer_email = gArrayItem($customer,'email');
                $customer_html = '<a href="'.wcrm_admin_url('customers/edit').'?id= '.$customer['ID'].'" target="_blank">'.$customer_firstname.' '.$customer_lastname.'</a>';
                $details_html = 'Customer Removed: '.$customer_html;
            }else{
                $teaser             = 'Customer Removed';
                $customer_html = 'Customer not found ';
                $details_html = 'Customer Removed: '.$customer_html;
            }
        }else{

             $teaser             = 'Customer Removed';
            $customer_html = 'Customer not found ';
            $details_html = 'Customer Removed: '.$customer_html;
            $details_html       = nl2br($activity['details']);
        }
        //$details_html .= print_r_pre($details);

        $data['title']      = 'Customer Removed by '.$firstname;
        $data['title_3']    = 'Customer Removed '.$firstname;
        $data['show_activity'] = true;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user_removed.png" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user_removed.png" >';
        }
    }elseif($activity['action'] == 'company_removed'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details = json_decode(gArrayItem($activity,'details'),true);
        $company_id = gArrayItem($details,'company_id');
        if($company_id > 0){
            $company = get_post($company_id);
            if($company){
                $company_html = '<a href="'.wcrm_admin_url('companies/edit').'?id= '.$company_id.'" target="_blank">'.$company->post_title.'</a>';
                $details_html = 'Company Removed: '.$company_html;
            }else{
                $teaser             = 'Company Removed';
                $company_html = 'Company not found ';
                $details_html = 'Company Removed: '.$company_html;
            }
        }else{

             $teaser             = 'Company Removed';
            $company_html = 'Company not found ';
            $details_html = 'Company Removed: '.$company_html;
            $details_html       = nl2br($activity['details']);
        }
        //$details_html .= print_r_pre($details);

        $data['title']      = 'Company Removed by '.$firstname;
        $data['title_3']    = 'Company Removed by '.$firstname;
        $data['show_activity'] = true;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user_removed.png" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user_removed.png" >';
        }
    }elseif($activity['action'] == 'added_users_companies'){
        $users_class = new wcrmUsers;
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details = json_decode(gArrayItem($activity,'details'),true);
        $user_ids = gArrayItem($details,'user_ids');
        $company_ids = gArrayItem($details,'company_ids');

        $customers_html = '';
        $company_html = '';
        $company_ids2 = [];

        foreach($user_ids as $user_id){
            //echo print_r_pre($task);

            $user                   = $users_class->get_user($user_id);
            $customer_email         = gArrayItem($user,'user_email');
            $customer_firstname     = gArrayItem($user,'firstname');
            $customer_lastname      = gArrayItem($user,'lastname');
            $customer_company_id    = get_user_meta($user_id,'company_id',true);

            if($customer_firstname != '') $customer_firstname2 = gArrayItem($user,'firstname');
            if($customer_company_id > 0) array_push($company_ids2,$customer_company_id);

            $user_address   = json_decode(get_user_meta($user_id,'user_address',true),true);
            $prefix = gArrayItem($user_address,'prefix');
            $suffix = gArrayItem($user_address,'suffix');
            //echo print_r_pre($user_address);

            $address = '';
            $address .= (gArrayItem($user_address,'address_1') != '') ? gArrayItem($user_address,'address_1').'<br>' : '';
            $address .= (gArrayItem($user_address,'address_2') != '') ? gArrayItem($user_address,'address_2').'<br>' : '';
            $address .= (gArrayItem($user_address,'city') != '') ? gArrayItem($user_address,'city').',' : '';
            $address .= (gArrayItem($user_address,'state') != '') ? gArrayItem($user_address,'state').'<br>' : '';
            $address .= (gArrayItem($user_address,'postalcode') != '') ? gArrayItem($user_address,'postalcode').'<br>' : '';
            $address .= (gArrayItem($user_address,'phone_number') != '') ? gArrayItem($user_address,'phone_number').'<br>' : '';

            if($address == '') $address = '-';


            $customers_html .= '<p class="mb-0">';
             $customers_html .= '<a href="'.wcrm_admin_url('customers/edit').'/?id='.$user_id.'" target="_blank" >'.$customer_email.'</a>';

            if($customer_company_id > 0){
                $company_name_txt = 'Not Found';
                array_push($company_ids2,$customer_company_id);
                $company = get_post($customer_company_id);
                if($company){
                    $company_name       = $company->post_title;
                    $company_name_txt   = ' <a href="'.wcrm_admin_url('companies/edit').'?id='.$customer_company_id.'" target="_blank" >'.$company_name.'</a>';
                }
                 $customers_html .= '('.$company_name_txt.')';

            }

            $customers_html .= '</p>';


            $company_name_txt   = '-';
            $company_address    = '-';

        }

        $company_name = 'NONAME';
        $companies_class = new wcrmCompanies; 

        foreach($company_ids as $company_id){
            $found = false;
            foreach($company_ids2 as $company_id2){
                if($company_id2 == $company_id) $found = true;
            }
            if(!$found){
                if($company_id > 0){
                    $company = $companies_class->get_company($company_id);
                    if($company){

                        $company_name       = gArrayItem($company,'post_title');
                        $company_name_txt   = '<a href="'.wcrm_admin_url('companies/edit').'?id='.$company_id.'" target="_blank" >'.$company_name.'</a><br>';
                        
                    }
                }

                 $company_html .= '<p class="mb-0">'.$company_name_txt.'</p>';

            }
        }

        $teaser             = 'Customers/Companies added';
        $details_html = '<b>Customers added</b><br> '.$customers_html;

        if($company_html != '') $details_html .= '<b>Companies Added: </b>'.$company_html;

        $data['title']      = 'Customers/Companies added by '.$firstname;
        $data['title_3']    = 'Customers/Companies added by '.$firstname;
        $data['show_activity'] = true;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user_removed.png" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user_removed.png" >';
        }
    }elseif($activity['action'] == 'inspection_date_suggested'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';


        $details            = json_decode(gArrayItem($activity,'details'),true);
        $inspection_dates   = gArrayItem($details,'inspection_dates');
        $comments           = gArrayItem($details,'comments');
        $checklist          = gArrayItem($details,'checklist');
        
        if(!is_array($inspection_dates))    $inspection_dates = [];
        if(!is_array($checklist))               $checklist = [];

        $teaser             = wcrm_get_task_inspection_dates_table($inspection_dates).wcrm_get_task_teaser_text($comments);
        $details_html       = wcrm_get_task_inspection_dates_table($inspection_dates).wcrm_get_task_inspection_dates_checklist($checklist).wcrm_get_task_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/suggest_inspection_date.svg" >';
        $data['title']      = 'Inspection date suggested by '.$firstname;
        $data['title_3']    = 'Inspection date suggested';
    }elseif($activity['action'] == 'inspection_date_added'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details            = json_decode(gArrayItem($activity,'details'),true);
        $inspection_dates   = gArrayItem($details,'inspection_dates');
        $comments           = gArrayItem($details,'comments');
        $checklist          = gArrayItem($details,'checklist');

        if(!is_array($inspection_dates))    $inspection_dates = [];
        if(!is_array($checklist))           $checklist = [];

        $teaser             = wcrm_get_task_inspection_dates_table($inspection_dates).wcrm_get_task_teaser_text($comments);
        $details_html       = wcrm_get_task_inspection_dates_table($inspection_dates).wcrm_get_task_inspection_dates_checklist($checklist).wcrm_get_task_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/add_inspection_date.svg" >';
        $data['title']      = 'Inspection date added by '.$firstname;
        $data['title_3']    = 'Inspection date added';
    }elseif($activity['action'] == 'inspection_date_replied'){
        $firstname  = gArrayItem($task,'customer_firstname');
        $lastname   = gArrayItem($task,'customer_lastname');

        $details_html   = '';
        $details        = json_decode(gArrayItem($activity,'details'),true);
        $comments       = gArrayItem($details,'comments');
        $dates          = gArrayItem($details,'a_data');
        if(!is_array($dates)) $dates = [];

        $teaser             = wcrm_get_task_inspection_dates_table($dates,['show_status' => 1]).wcrm_get_task_teaser_text($comments);
        $details_html       = wcrm_get_task_inspection_dates_table($dates,['show_status' => 1]).wcrm_get_task_comment($comments);

        $has_declined = false;
        foreach($dates as $date){
            if(gArrayItem($date,'status') == 'decline') $has_declined = true;
        }

        if($has_declined){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/declined_inspection_date.svg" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/approved_inspection_date.svg" >';
        }

        $data['title']      = 'Client resonded the suggested inspection date';
        $data['title_3']    = 'Inspection date resonded';
    }elseif($activity['action'] == 'inspection_date_approved_admin'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details            = json_decode($activity['details'],true);
        $comments           = gArrayItem($details,'comments');
        $date               = wcrm_date_format(gArrayItem($details,'date'));

        $teaser             = wcrm_get_task_inspection_dates_table([$date]).wcrm_get_task_teaser_text($comments);
        $details_html       = wcrm_get_task_inspection_dates_table([$date]).wcrm_get_task_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/approve_inspection_date.svg" >';
        $data['title']      = 'Inspection Date Manually Approved by '.$firstname;
        $data['title_3']    = 'Inspection date approved';
    }elseif($activity['action'] == 'inspection_completed'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $comments       = gArrayItem($details,'comments');
        $date           = wcrm_date_format(gArrayItem($details,'date'));
        $checklist          = gArrayItem($details,'checklist');
        $report_file    = gArrayItem($details,'report_file');

        $details_html   = wcrm_get_task_inspection_dates_table([$date]);
        $teaser         = $details_html;

        if(is_array($checklist) && count($checklist) > 0){
            $details_html   .= wcrm_get_task_inspection_checklist_table($checklist);
        }

        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);


        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/inspection_completed.svg" >';
        $data['title']      = 'Inspection Completed by '.$firstname;
        $data['title_3']    = 'Inspection completed';
    }elseif($activity['action'] == 'inspection_date_deleted'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $date           = wcrm_date_format(gArrayItem($details,'date'));
        $comments       = gArrayItem($details,'comments');

        $teaser             = wcrm_get_task_inspection_dates_table([$date]).wcrm_get_task_teaser_text($comments);
        $details_html       = wcrm_get_task_inspection_dates_table([$date]).wcrm_get_task_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/declined_inspection_date.svg" >';
        $data['title']      = 'Inspection date deleted by '.$firstname;
        $data['title_3']    = 'Inspection date deleted';
    }elseif($activity['action'] == 'inspection_date_updated'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $new_date       = wcrm_date_format(gArrayItem($details,'new_date'));
        $old_date       = wcrm_date_format(gArrayItem($details,'old_date'));
        $comments       = gArrayItem($details,'comments');

        $details_html   = '<b>Old Date:</b>'.wcrm_get_task_inspection_dates_table([$old_date]).'<br><b>New Date:</b>'.wcrm_get_task_inspection_dates_table([$new_date]);
        $teaser         = wcrm_get_task_inspection_dates_table([$new_date]);

        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);


        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/add_inspection_date.svg" >';
        $data['title']      = 'Inspection date updated by '.$firstname;
        $data['title_3']    = 'Inspection date updated';
    }elseif($activity['action'] == 'uploaded_report'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $comments       = gArrayItem($details,'comments');
        $report_file    = gArrayItem($details,'report_file');
        $details_html   = '';

        if($report_file != ''){

            $tmp = explode(".",$report_file);
            $ext = gArrayItem($tmp,count($tmp)-1);

            if($ext == 'pdf'){
                $icon = '<i class="fas fa-file-pdf" style="font-size:30px"></i>';
            }elseif($ext == 'png' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'gif' || $ext == 'webp'){
                $icon = '<i class="fas fa-image" style="font-size:30px" ></i>';
            }else{
                $icon = '<i class="fas fa-file" style="font-size:30px" ></i>';
            }

            $details_html  .= '<b>Report File:</b><br><a href="'.$report_file.'" target="_blank" >'.$icon.'</a>';
            $teaser        = '<b>Report File:</b> <a href="'.$report_file.'" target="_blank" >'.$icon.'</a>';
        }

        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);

        $data['title']      = 'Uploaded Report by '.$firstname;
        $data['title_3']    = 'Uploaded report';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user-note.svg" >';
    }elseif($activity['action'] == 'products_requested' || $activity['action'] == 'products_added'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $prods      = $wpdb->get_results("SELECT * FROM wcrm_tasks_products WHERE activity_id = ".$activity['ID'],ARRAY_A);

        $teaser         = '';
        $details_html   = '';
        //echo print_r_pre($activity);
        if(is_array($prods) && count($prods) > 0){
            $activity['products'] = $prods;
            $task['activity_data'] = $activity;
            $details_html  .= "<b>Products Requested:</b><br>".wcrm_get_task_product_request_table_2($activity); 
            $teaser         = wcrm_get_task_product_request_table_1($activity);  
        }
        
        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);

        $data['title']      = 'Products requested by '.$firstname;
        $data['title_3']    = 'Products requested';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/add_product_quote.svg" >';

        global $product_quotes;
        if(!is_array($product_quotes)) $product_quotes = [];
        array_push($product_quotes, $activity);

    }elseif($activity['action'] == 'product_request_approved'){

        if($activity['admin_id'] > 0){
            $admin      = get_user_by('ID',$activity['admin_id']);
            $firstname  = get_user_meta($admin->ID,'first_name',true);
            $lastname   = get_user_meta($admin->ID,'last_name',true);
            if($firstname == '') $firstname = 'Admin';
        }else{
            $firstname  = gArrayItem($task,'customer_firstname');
            $lastname   = gArrayItem($task,'customer_lastname');
        }


        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $prods      = $wpdb->get_results("SELECT * FROM wcrm_tasks_products WHERE activity_id = ".$activity['ID'],ARRAY_A);
        //echo print_r_pre($activity);
        if(is_array($prods) && count($prods) > 0){
            $activity['products'] = $prods;
            $task['activity_data'] = $activity;
            $details_html  .= "<b>Products Requested:</b><br>".wcrm_get_task_product_request_table_2($activity); 
            $teaser         = wcrm_get_task_product_request_table_1($activity);  
        }

        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);
        
        $data['title']      = 'Requested products approved by '.$firstname;
        $data['title_3']    = 'Products approved';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/product_quote_accepted.svg" >';
    }elseif($activity['action'] == 'product_request_declined'){
        $admin = get_user_by('ID',$activity['admin_id']);
        $firstname = get_user_meta($admin->ID,'first_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);

        
        $data['title']      = 'Requested products declined by '.$firstname;
        $data['title_3']    = 'Products declined';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/product_quote_decline.svg" >';
    }elseif($activity['action'] == 'products_added'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');
        $prods      = gArrayItem($details,'products');

        $teaser         = '';
        $details_html   = '';
       // echo print_r_pre($activity);
        if(is_array($prods) && count($prods) > 0){
            $task['activity_data'] = $activity;
            $details_html  .= "<b>Products Added:</b><br>".wcrm_task_requested_products_table($task); 
            $teaser         = "<b>Products Added:</b>".wcrm_task_requested_products_table($task);  
        }
        
        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);

        $data['title']      = 'Products added by '.$firstname;
        $data['title_3']    = 'Products added';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/product_request_quote.svg" >';
    }elseif($activity['action'] == 'order_created'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');
        $order_id   = gArrayItem($details,'order_id');

        $orders_class = new wcrmOrders;
        $order = $orders_class->get_order($order_id);

        $details_html   = '<div class="mb-2"><b>Order ID: </b><a href="'.wcrm_admin_url('orders/details').'?id='.$order_id.'" target="_blank" >'.wcrm_get_order_number($order).'</a></div>';
        $teaser         = '<div class="mb-2"><b>Order ID:</b> <a href="'.wcrm_admin_url('orders/details').'?id='.$order_id.'" target="_blank" >'.wcrm_get_order_number($order).'</a></div>';
        
        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);

        $data['title']      = 'Order created by '.$firstname;
        $data['title_3']    = 'Order created';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/user-note.svg" >';
    }elseif($activity['action'] == 'task_completed'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($activity['admin_id'],'first_name',true);
        $lastname   = get_user_meta($activity['admin_id'],'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $date_resolved      = gArrayItem($details,'date_resolved');
        $comments           = gArrayItem($details,'comments');

        $teaser       .= '<b>Date Completed:</b> '.wcrm_date_format($date_resolved);
        $details_html       .= '<b>Date Completed:</b><br>'.wcrm_date_format($date_resolved);

        $teaser             .= wcrm_get_task_teaser_text($comments);
        $details_html       .= wcrm_get_task_comment($comments);

        $data['title']      = 'Task case completed by '.$firstname;
        $data['title_3']    = 'Case completed';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/task_completed.svg" >';
    }elseif($activity['action'] == 'updated_service_type'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div>Update Service Type from "<b>'.wcrm_get_status_name_text($entry['old']).'</b>" to "<b>'.wcrm_get_status_name_text($entry['new']).'</b>"</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser = '<b>New Service Type:</b> '.wcrm_get_status_name_text($entry['new']);
            }
        }
        $data['title']          = 'Service type updated by '.$firstname;
        $data['title_3']        = 'Service type updated';
    }elseif($activity['action'] == 'updated_status'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div>Update Status from "<b>'.wcrm_get_status_name_text($entry['old']).'</b>" to "<b>'.wcrm_get_status_name_text($entry['new']).'</b>"</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser = '<b>New Status:</b> '.wcrm_get_status_name_text($entry['new']);
            }
        }
        $data['title']          = 'Status updated by '.$firstname;
        $data['title_3']        = 'Status updated';
    }elseif($activity['action'] == 'updated_assignee'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(is_int($entry['old'])){
                    $old_admin_ids[] = $entry['old'];
                }else{
                    $old = gArrayItem($entry,'old');
                    if($old == null) $old = '';
                    $old_admin_ids = json_decode($old,true);
                    if(!is_array($old_admin_ids))$old_admin_ids  = [];
                }

                if(is_int($entry['new'])){
                    $new_admin_ids[] = $entry['new'];
                }else{
                    $new_admin_ids = json_decode($entry['new'],true);
                    if(!is_array($new_admin_ids))$new_admin_ids  = [];
                }


                $old_assignee_name = wcrm_get_task_assignee_names($old_admin_ids);
                $new_assignee_name = wcrm_get_task_assignee_names($new_admin_ids);


                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div>Updated Assignee from "<b>'.$old_assignee_name.'</b>" to "<b>'.$new_assignee_name.'</b>"</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser = '<b>New Assignee:</b> '.$new_assignee_name;
            }
        }
        $data['title']          = 'Task assignee updated by '.$firstname;
        $data['title_3']        = 'Assignee updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/assigned_admin_updated.svg" >';
    }elseif($activity['action'] == 'updated_subject'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div>Updated Subject from "<b>'.$entry['old'].'</b>" to "<b>'.$entry['new'].'</b>"</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser = '<b>New Subject:</b> '.$entry['new'];
            }
        }
        $data['title']          = 'Subject updated by '.$firstname;
        $data['title_3']        = 'Subject updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/admin_note.svg" >';
    }elseif($activity['action'] == 'updated_task_description'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div><b>Old Description:</b><br> '.nl2br($entry['old']).'</div>';
                $details_html .= '<div><b>New Description:</b><br> '.nl2br($entry['new']).'</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser         = '<div><b>New Description:</b> '.substr(strip_tags($entry['new']),0,100).'...</div>';
            }
        }

        $data['title']          = 'Description updated by '.$firstname;
        $data['title_3']        = 'Description updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/admin_note.svg" >';
    }elseif($activity['action'] == 'updated_date_to_complete'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details            = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div>Updated Date to Complete from "<b>'.gArrayItem($entry,'old').'</b>" to "<b>'.gArrayItem($entry,'new').'</b>"</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser = '<b>New Date to Complete:</b> '.wcrm_date_format(gArrayItem($entry,'new'),false);
            }
        }

        $data['title']          = 'Date to complete updated by '.$firstname;
        $data['title_3']        = 'Date to complete updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/calendar-2.svg" >';
    }elseif($activity['action'] == 'updated_schedule_date'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            //$teaser = print_r_pre($entry);
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div><b>Old Date:</b><br> '.$entry['old'].'</div>';
                $details_html .= '<div><b>New Date:</b><br> '.$entry['new'].'</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser         = '<div><b>New Date:</b> '.$entry['new'].'</div>';
            }
        }

        $data['title']          = 'Schedule Date updated by '.$firstname;
        $data['title_3']        = 'Schedule Date updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/calendar-2.svg" >';
    }elseif($activity['action'] == 'updated_schedule_time'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            //$teaser = print_r_pre($entry);
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div><b>Old Date:</b><br> '.$entry['old'].'</div>';
                $details_html .= '<div><b>New Date:</b><br> '.$entry['new'].'</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser         = '<div><b>New Date:</b> '.$entry['new'].'</div>';
            }
        }

        $data['title']          = 'Schedule Time updated by '.$firstname;
        $data['title_3']        = 'Schedule Time updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/time_updated.svg" >';
    }elseif($activity['action'] == 'updated_date_received'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){
            if(gArrayItem($entry,'old') != gArrayItem($entry,'new')){
                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div><b>Old Date:</b><br> '.$entry['old'].'</div>';
                $details_html .= '<div><b>New Date:</b><br> '.$entry['new'].'</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser         = '<div><b>New Date:</b> '.wcrm_date_format($entry['new']).'</div>';
            }
        }

        $data['title']          = 'Date Received updated by '.$firstname;
        $data['title_3']        = 'Date Received updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/calendar-2.svg" >';
    }elseif($activity['action'] == 'updated_customer'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $entries        = gArrayItem($details,'entries');
        if(!is_array($entries)) $entries  = [];

        $teaser         = '';
        $details_html   = '';
        foreach($entries as $entry){

            if(gArrayItem($entry,'old_user_id') != gArrayItem($entry,'new_user_id')){
                $old_user_id    = gArrayItem($entry,'old_user_id');
                $old_customer_firstname = get_user_meta($old_user_id,'first_name',true);
                $old_customer_lastname  = get_user_meta($old_user_id,'last_name',true);

                $new_user_id    = gArrayItem($entry,'new_user_id');
                $new_customer_firstname = get_user_meta($new_user_id,'first_name',true);
                $new_customer_lastname  = get_user_meta($new_user_id,'last_name',true);

                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div><b>Old Customer:</b><br> '.$old_customer_firstname.' '.$old_customer_lastname.'</div>';
                $details_html .= '<div class="mb-4"><b>New Customer:</b><br> '.$new_customer_firstname.' '.$new_customer_lastname.'</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser         = '<div><b>New Customer:</b> '.$new_customer_firstname.' '.$new_customer_lastname.'</div>';
            }

            if(gArrayItem($entry,'old_company_id') != gArrayItem($entry,'new_company_id')){
                $old_company_id     = gArrayItem($entry,'old_company_id');
                $old_company        = get_post($old_company_id);
                $old_company_name   = ($old_company) ? $old_company->post_title : '';

                $new_company_id     = gArrayItem($entry,'new_company_id');
                $new_company        = get_post($new_company_id);
                $new_company_name   = ($new_company) ? $new_company->post_title : '';


                if(count($entries) > 1) $details_html .= wcrm_get_activity_edit_author_date($entry);
                $details_html .= '<div><b>Old Company:</b><br> '.$old_company_name.'</div>';
                $details_html .= '<div class="mb-4"><b>New Company:</b><br> '.$new_company_name.'</div>';
                if(trim(gArrayItem($entry,'comments')) != '') $details_html .= '<div><b>Comments:</b><br>'.nl2br($entry['comments']).'</div>';
                $teaser         = '<div><b>New Company:</b> '.$new_company_name.'</div>';
            }
        }

        $data['title']          = 'Customer/Company updated by '.$firstname;
        $data['title_3']        = 'Customer/Company updated';
    }

    $data['firstname']  = $firstname;
    $data['lastname']   = $lastname;
    $data['teaser']     = $teaser;
    $data['details']    = $details_html;

    //echo print_r_pre($data);
    return $data;
}

function wcrm_get_action_shot_title($action){

    if($action == 'added'){
        return 'Created/received';
    }elseif($action == 'updated'){
        return 'Updated';
    }elseif($action == 'customer_comment'){
        return 'Comment by customer';
    }elseif($action == 'admin_comment'){
        return 'Content by admin';
    }elseif($action == 'admin_email_reply'){
        return 'Email Reply by  admin';
    }elseif($action == 'inspection_date_suggested'){
        return 'Inspection date suggested';
    }elseif($action == 'inspection_date_added'){
        return 'Inspection date added';
    }elseif($action == 'inspection_date_replied'){
        return 'Inspection date resonded';
    }elseif($action == 'inspection_date_approved_admin'){
        return 'Inspection date approved';
    }elseif($action == 'inspection_completed'){
        return 'Inspection completed';
    }elseif($action == 'inspection_date_deleted'){
        return 'Inspection date deleted';
    }elseif($action == 'inspection_date_updated'){
        return 'Inspection date updated';
    }elseif($action == 'uploaded_report'){
        return 'Uploaded report';
    }elseif($action == 'products_requested' || $action == 'products_added'){
        return 'Products requested';
    }elseif($action == 'product_request_approved'){
        return 'Products approved';
    }elseif($action == 'product_request_declined'){
        return 'Products declined';
    }elseif($action == 'products_added'){
        return 'Products added';
    }elseif($action == 'order_created'){
        return 'Order created';
    }elseif($action == 'task_completed'){
        return 'Case completed';
    }elseif($action == 'updated_service_type'){
        return 'Service type updated';
    }elseif($action == 'updated_status'){
        return 'Status updated';
    }elseif($action == 'updated_assignee'){
        return 'Assignee updated';
    }elseif($action == 'updated_subject'){
        return 'Subject updated';
    }elseif($action == 'updated_date_to_complete'){
        return 'Date to complete updated';
    }elseif($action == 'updated_task_description'){
        return 'Description updated';
    }elseif($action == 'updated_schedule_date'){
        return 'Schedule Date updated';
    }elseif($action == 'updated_date_received'){
        return 'Date Received updated';
    }elseif($action == 'updated_customer'){
        return 'Customer/Company updated';
    }else{
        return ucwords(str_replace("_"," ",$action));
    }

}

function wcrm_get_activity_edit_author_date($entry){
    global $wcrm_admins;

    $admin_name = '';
    foreach($wcrm_admins as $admin){
        if(gArrayItem($admin,'ID') == gArrayItem($entry,'updated_by')){
            $admin_name = gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname');
        }
    }

    if($admin_name != '') $admin_name .= ' | ';

    return '<div class="mt-4">'.$admin_name.wcrm_date_format(gArrayItem($entry,'date')).'</div>';
}


function wcrm_task_requested_products_table($task){

    global $wpdb;

    $return = '';

    //echo print_r_pre($task);

    $activity_data = gArrayItem($task,'activity_data');
    $details = json_decode(gArrayItem($activity_data,'details'),true);
    if(is_array($details)){

        $prods = [];
        $activity_id = gArrayItem($activity_data,'ID');
        if($activity_id > 0){
            $prods = $wpdb->get_results("SELECT * FROM wcrm_tasks_products WHERE activity_id = ".$activity_id,ARRAY_A);
        }

        //echo print_r_pre($prods);

        // CHECK IF HAS PRICES
        $has_price = false;
        $has_status = false;
        foreach($prods as $prod){
            if(floatval(gArrayItem($prod,'price')) > 0) $has_price = true;
            if(gArrayItem($prod,'status') != '') $has_status = true;;
        }

        if(is_array($prods)){
            $return = '<table style="border-collapse:collapsed;border-left:1px solid #ccc;border-top:1px solid #ccc;">';
            $return .='<tr>';
            $return .='<th style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">Product Name</th>';
            $return .='<th style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">Quantity</th>';
            $return .='<th style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">Price</th>';
            $return .='<th style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">Subtotal</th>';
            $return .='<th style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">Status</th>';
            $return .='</tr>';
            foreach($prods as $prod){
                $return .= '<tr>';
                $return .= '<td style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">'.gArrayItem($prod,'product_name').'</td>';
                $return .= '<td style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">'.gArrayItem($prod,'qty').'</td>';
                $amount = floatval(gArrayItem($prod,'price')) * intval(gArrayItem($prod,'qty'));
                $return .= '<td style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">'.number_format(gArrayItem($prod,'price'),2).'</td>';
                $return .= '<td style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">'.number_format($amount,2).'</td>';
                $return .= '<td style="border-bottom:1px solid #ccc;border-right:1px solid #ccc;padding:2px 5px">'.wcrm_get_status_name_text(gArrayItem($prod,'status')).'</td>';
                $return .= '</tr>';
            }
            $return .= '</table>';

        }

    }

    return $return;

}





function wcrm_update_task_to_be_completed_date($task_id = 0, $task_type = ''){
    global $wpdb;

    $post = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'task-type' AND post_name = '".$task_type."' ");

    if($post){      
        $duration = get_post_meta($post->ID,'completion_duration',true);
        if($duration > 0){
            $wpdb->update('wcrm_tasks',['date_to_complete' => date("Y-m-d",strtotime("+".$duration." Days"))],['ID' => $task_id]);
        }
    }
}

function wcrm_assign_task_data($data){
    global $wpdb;
    //echo print_r_pre($data);
    $task = [
        'ID'            => $data->ID,
        'subject'       => $data->post_title,
        'message'       => $data->post_content,
        'description'   => $data->post_content,
        'dateadded'     => $data->post_date,
        'dateupdated'   => $data->post_modified,
        'task_priority' => $data->menu_order,
        'status'        => $data->post_status,
    ];

    //echo print_r_pre($task);

    $custom_fields = $wpdb->get_results("SELECT * FROM $wpdb->postmeta WHERE post_id = ".gArrayItem($task,'ID'), ARRAY_A);

    if(is_array($custom_fields) && count($custom_fields) > 0){
        foreach($custom_fields as $custom_field){
            $index = $custom_field['meta_key'];
            $value = $custom_field['meta_value'];
            if(!array_key_exists($index, $task)){
                $task[$index] = (is_array($value)) ? gArrayItem($value,0) : $value;
            }
        }
    }

    $subject = $task['subject'];
    $decoded = imap_mime_header_decode($subject);
    $finalSubject = '';
    foreach ($decoded as $part) {
        $finalSubject .= $part->text;
    }                           
    $task['subject'] = $finalSubject;
   

    return $task;
}

function wcrm_assign_inbox_data($data){
    global $wpdb;
    //echo print_r_pre($data);
    if(is_array($data)){
        $inbox['ID'] = gArrayItem($data,'ID');
        $inbox['subject'] = gArrayItem($data,'post_title');
        $inbox['message'] = gArrayItem($data,'post_content');
        $inbox['description'] = gArrayItem($data,'post_content');
        $inbox['dateadded'] = gArrayItem($data,'post_date');
        $inbox['dateupdated'] = gArrayItem($data,'post_modified');
        $inbox['task_priority'] = gArrayItem($data,'menu_order');
        $inbox['status'] = gArrayItem($data,'post_status');
        $post_parent = gArrayItem($data,'post_parent');
    }else{
        $inbox = [
            'ID'            => $data->ID,
            'subject'       => $data->post_title,
            'message'       => $data->post_content,
            'description'   => $data->post_content,
            'dateadded'     => $data->post_date,
            'dateupdated'   => $data->post_modified,
            'task_priority' => $data->menu_order,
            'status'        => $data->post_status,
        ];
        $post_parent = $data->post_parent;
    }

    //echo print_r_pre($inbox);
    if($post_parent == 0){

        $custom_fields = $wpdb->get_results("SELECT * FROM $wpdb->postmeta WHERE post_id = ".gArrayItem($inbox,'ID'), ARRAY_A);

        if(is_array($custom_fields) && count($custom_fields) > 0){
            foreach($custom_fields as $custom_field){
                $index = $custom_field['meta_key'];
                $value = $custom_field['meta_value'];
                if(!array_key_exists($index, $inbox)){
                    $inbox[$index] = (is_array($value)) ? gArrayItem($value,0) : $value;
                }
            }
        }

        $subject = $inbox['subject'];
        $decoded = imap_mime_header_decode($subject);
        $finalSubject = '';
        foreach ($decoded as $part) {
            $finalSubject .= $part->text;
        }                           
        $inbox['subject'] = $finalSubject;
    }
   

    return $inbox;
}

function wcrm_clean_email_content($content) {
    // Normalize to string
    $content = (string) $content;

    // Decode quoted-printable (if present)
    $content = quoted_printable_decode($content);

    // Detect encoding more broadly
    $encoding = mb_detect_encoding($content, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true);

    // If the text looks like UTF-8 but contains mangled characters, fix it
    if ($encoding !== 'UTF-8' || !mb_check_encoding($content, 'UTF-8')) {
        $content = mb_convert_encoding($content, 'UTF-8', $encoding ?: 'ISO-8859-1');
    }

    // Clean up common double-encoding issues
    $content = utf8_encode(utf8_decode($content));

    // Decode HTML entities (e.g., &nbsp;)
    $content = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');

    // Strip scripts, styles, and head
    $content = preg_replace('/<style\b[^>]*>.*?<\/style>/is', '', $content);
    $content = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $content);
    $content = preg_replace('/<head\b[^>]*>.*?<\/head>/is', '', $content);

    // Keep basic formatting tags
    $content = strip_tags($content, '<p><br><a><b><strong><i><em>');

    // Trim spaces
    $content = trim(preg_replace('/\s+/', ' ', $content));

    return wcrm_fix_utf8($content);
}
function wcrm_fix_utf8($text) {
    // Normalize to string
    $text = (string) $text;

    // If the text looks like UTF-8 that was double-encoded, decode it once
    if (preg_match('/Ã.|Â./', $text)) {
        $text = utf8_decode($text); // ISO-8859-1 → UTF-8
    }

    // If still invalid UTF-8, re-encode
    if (!mb_check_encoding($text, 'UTF-8')) {
        $text = mb_convert_encoding($text, 'UTF-8', 'ISO-8859-1');
    }

    return $text;
}
function wcrm_assign_task_activity_data($data){
    global $wpdb;

    $activity = [
        'ID'            => $data->ID,
        'action'        => stripslashes($data->post_title),
        'details'       => stripslashes($data->post_content),
        'dateadded'     => $data->post_date,
        'dateupdated'   => $data->post_modified,
        'status'        => $data->post_status,
        'task_id'    => $data->post_parent
    ];

    $custom_fields = $wpdb->get_results("SELECT * FROM $wpdb->postmeta WHERE post_id = ".gArrayItem($activity,'ID'), ARRAY_A);

    if(is_array($custom_fields) && count($custom_fields) > 0){
        foreach($custom_fields as $custom_field){
            $index = $custom_field['meta_key'];
            $value = $custom_field['meta_value'];
            if(!array_key_exists($index, $activity)){
                $activity[$index] = (is_array($value)) ? gArrayItem($value,0) : $value;
            }
        }
    }

    return $activity;
}


function wcrm_get_task_priority($task = []){

    if(gArrayItem($task,'task_type') == 'recurring'){
        $priority_num = wcrm_get_task_meta(['task_id' =>$task['ID']],'priority');
    }else{
        $priority_num = gArrayItem($task,'priority');
    }

    if($priority_num == 100) return 'critical';
    elseif($priority_num == 75) return 'high';
    elseif($priority_num == 50) return 'medium';
    else return 'normal';

}
function wcrm_get_task_number($task = [], $active_date = ''){

    if($active_date == '') $active_date = wcrm_get_task_active_date($task);
    return date("Ymd",strtotime($active_date)).gArrayItem($task,'ID');

}

function wcrm_update_task_number($task_id = 0){
    global $wpdb;
    $tasks_class = new wcrmTasks;
    $task = $tasks_class->get_task($task_id);
    if(gArrayItem($task,'ID') > 0){
        $wpdb->update("wcrm_tasks",['task_num' => date("Ymd",strtotime($task['dateadded'])).$task_id],['ID' => $task_id]);
    }

}


function wcrm_get_average_task_duration() {
    global $wpdb;

    return 'pending'; // NEED TO RECODE THIS TO USE NEW TABLE

    // Name of your custom post type
    $post_type = WCRM_SERVICE_POST_TYPE;
    $meta_key = 'completed_date'; // The meta key for completed_date

    // SQL query to get the duration in days between post_date and completed_date
    $sql = "SELECT AVG(DATEDIFF(meta.meta_value, posts.post_date)) AS average_duration
            FROM {$wpdb->posts} AS posts
            INNER JOIN {$wpdb->postmeta} AS meta
                ON posts.ID = meta.post_id
            WHERE posts.post_type = %s
                AND meta.meta_key = %s
                AND meta.meta_value != ''
            ";
    //echo $sql;
    $query = $wpdb->prepare($sql, $post_type, $meta_key);

    // Execute the query
    $result = $wpdb->get_var($query);

    // If no result, set to zero
    return $result ? round($result, 2) : 0;
}


function wcrm_get_task_inspection_dates_table($inspection_dates, $data = []){
    global $inspection_data;
    $html = '';
    if(count($inspection_dates) > 0){
        $html = '<div class="d-block"><div class="inspection_data_tbl" >';
        $html .= (count($inspection_dates) > 1) ? '<b>Inspection Dates:</b>' : '<b>Inspection Date:</b>';
        foreach($inspection_dates as $inspection_date){

            if(gArrayItem($data,'show_status') == 1){
                $date = strtotime(gArrayItem($inspection_date,'date'));


                $html2 = '<span class="ml-2"> - '.gArrayItem($inspection_date,'status').'</span>';
            }else{
                $html2 = '';
                if(is_array($inspection_date)){
                    $date = strtotime(gArrayItem($inspection_date,'date'));
                    foreach($inspection_data as $data){
                        if($date == strtotime(gArrayItem($data,'date')) && gArrayItem($data,'status') == 'completed'){
                            $html2 = ' <i class="fa fa-check"></i>';
                        }
                    }
                }else{
                    $date = strtotime($inspection_date);
                }

            }
            
            $html .= '<div><i class="fa fa-calendar-alt"></i> '.wcrm_date_format(date("d-m-Y",$date)).' <span class="ml-2 mr-2"> | </span> <i class="fa fa-clock"></i> '.date("H:i",$date).$html2.'</div>';
        }           
        $html .= '</div></div>';
    }
    return $html;
}

function wcrm_get_task_inspection_dates_checklist($tasks = []){
    $html = '';
    if(count($tasks) > 0){
        $html = '<div class="d-block"><div class="inspection_data_tbl" >';
        $html .= (count($tasks) > 1) ? '<b>Tasks:</b>' : '<b>Task:</b>';
        foreach($tasks as $task){
            $html .= '<div>'.$task.'</div>';            
        }           
        $html .= '</div></div>';
    }
    return $html;
}

function wcrm_get_task_product_request_table_1($activity = []){
    $date       = gArrayItem($activity,'dateadded');
    $details    = json_decode(gArrayItem($activity,'details'),true);
    $prods      = gArrayItem($activity,'products');
    $html = '';

    if(count($prods) > 0){

        $total = 0;
        foreach($prods as $prod){
            $total += gArrayItem($prod,'qty') * gArrayItem($prod,'price');
        }

        $num_products = (count($prods) > 1) ? count($prods).' Products' : count($prods).' Product';

        $html = '<div class="d-block">';
        $html .= '<div class="products_request_tbl_1" >';
        $html .= '<b>Product Quotes:</b>';
        $html .= '<div class="pl-3">';
        $html .= '<div><span><img src="'.wcrm_plugins_url().'admin/images/icon/actions/calendar-3.svg" ></span>'.date("d-m-Y",strtotime($date)).'</div>';
        $html .= '<div><span><img src="'.wcrm_plugins_url().'admin/images/icon/actions/cart-1.svg" ></span>'.$num_products.'</div>';
        $html .= '<div><span><img src="'.wcrm_plugins_url().'admin/images/icon/actions/money-1.svg" ></span>'.number_format($total,2).'NOK</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }

    return $html;
}

function wcrm_get_task_product_request_table_2($activity = []){

    $html = '';

    $details = json_decode(gArrayItem($activity,'details'),true);
    if(is_array($details)){
        $prods = gArrayItem($activity,'products');

        //echo print_r_pre($prods);

        // CHECK IF HAS PRICES

        if(is_array($prods)){
            $html = '<div class="products_request_tbl_2 mb-4">';
            $html .= '<table class="table-prod_quotes">';
            $html .= '<thead>';
            $html .='<tr>';
            $html .='<th><div>Product Name</div></th>';
            $html .='<th style="width:50px"><div>Quantity</div></th>';
            $html .='<th style="width:50px"><div>Price</div></th>';
            $html .='<th style="width:50px"><div>Total</div></th>';
            $html .='<th style="width:50px"><div>Status</div></th>';
            $html .='</tr>';
            $html .= '</thead>';
            $html .= '<tbody class="styled">';
            $total = 0;
            foreach($prods as $prod){
                $html .= '<tr>';
                $html .= '<td>'.gArrayItem($prod,'product_name').'</td>';
                $html .= '<td>'.gArrayItem($prod,'qty').'</td>';
                $amount = floatval(gArrayItem($prod,'price')) * intval(gArrayItem($prod,'qty'));
                $total += $amount;
                $html .= '<td>'.number_format(gArrayItem($prod,'price'),2).'</td>';
                $html .= '<td>'.number_format($amount,2).'</td>';
                $html .= '<td>'.wcrm_get_status_name_text(gArrayItem($prod,'status')).'</td>';
                $html .= '</tr>';
            }
            $html .= '</tbody>';
            $html .= '<tfoot>';
            $html .= '<tr>';
            $html .= '<td><b>Total</b></td>';
            $html .= '<td>&nbsp;</td>';
            $html .= '<td>&nbsp;</td>';
            $html .= '<td><b>'.number_format($total,2).'</b></td>';
            $html .= '<td>&nbsp;</td>';

            $html .= '</tr>';
            $html .= '</tfoot>';
            $html .= '</table>';
            $html .= '</div>';

        }

    }


    return $html;
}


function wcrm_get_task_inspection_checklist_table($tasks){
    $html = '';
    if(count($tasks) > 0){
        $html = '<div class="d-block"><div class="inspection_tasks_tbl" >';
        $html .= (count($tasks) > 1) ? '<b>Completed Tasks:</b>' : '<b>Completed Task:</b>';
        foreach($tasks as $task){
            $html .= '<div><i class="fa fa-check"></i> '.$task.'</div>';
        }           
        $html .= '</div></div>';
    }
    return $html;
}


function wcrm_get_task($task_id){
    $tasks_class = new wcrmTasks;
    return $tasks_class->get_task($task_id);
}




if(!function_exists('get_task_date_from_month_year')){
    function get_task_date_from_month_year($task = [], $cdate = ''){

        $month = date("m",strtotime($cdate));
        $year = date("Y",strtotime($cdate));

        $date2 = '';

        if(gArrayItem($task,'task_type') == 'recurring'){
            $recurring_data = json_decode($task['recurring_data'],true);
            $recur_every    = gArrayItem($recurring_data,'recur_every');


            if($recur_every == 'every_year'){
                $date2 = gArrayItem($recurring_data,'dayofyear');
                if($date2 != ''){
                    $dyear = intval(date("Y",strtotime($date2)));
                    //echo $cdate.' == '. $date2.'<br>'; 
                    if($dyear < 2000) $dyear = 2000;
                    while($dyear <= $year){
                        if($cdate == $date2){
                            break;
                        }
                        $dyear++;
                        $date2 = date("Y-m-d",strtotime("+1 Year",strtotime($date2)));
                    }
    
                }

            }elseif($recur_every == 'every_month'){

                $nth = gArrayItem($recurring_data,'dayofmonth1');
                $weekday = gArrayItem($recurring_data,'dayofmonth2');
                $date2 = wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday);

                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_week'){
                $weekstart  = strtotime('last Sunday',strtotime($cdate));
                $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                $date2      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_day'){
                $date2 = $cdate;
            }
            $date2 .= " ".gArrayItem($recurring_data,'start_time');
        }else{
            //$date2 = date("Y-m-d H:i:s",strtotime(gArrayItem($task,'start')));

                $start = new DateTime(gArrayItem($task,'start'));
                $end   = new DateTime(gArrayItem($task,'end'));

                // Make sure the end date is included
                $end = $end->modify('+1 day');

                $interval = new DateInterval('P1D'); // 1 day interval
                $period   = new DatePeriod($start, $interval, $end);

                $date2 = [];

                foreach ($period as $date) {
                    $date2[] = $date->format('Y-m-d');
                }

        }

        return $date2;
    }
}

if(!function_exists('get_task_dates_from_month_year')){
    function get_task_dates_from_month_year($task = [], $cdate = ''){

        $month = date("m",strtotime($cdate));
        $year = date("Y",strtotime($cdate));

        $start  = '';
        $end    = '';

        if($task['is_recurring'] == 1){
            $recurring_data = json_decode($task['recurring_data'],true);
            $recur_every    = gArrayItem($recurring_data,'recur_every');
            if($recur_every == 'every_year'){
                $start = gArrayItem($recurring_data,'dayofyear');
                if($start != ''){
                    $dyear = intval(date("Y",strtotime($start)));
                    //echo $cdate.' == '. $date2.'<br>'; 
                    if($dyear < 2000) $dyear = 2000;
                    while($dyear <= $year){
                        if($cdate == $start){
                            break;
                        }
                        $dyear++;
                        $start = date("Y-m-d",strtotime("+1 Year",strtotime($start)));
                    }
    
                }

            }elseif($recur_every == 'every_month'){
                $dayofmonth = gArrayItem($recurring_data,'dayofmonth');
                $start = date("Y-m-d",mktime(0,0,0,$month,$dayofmonth,$year));
                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_week'){
                $weekstart  = strtotime('last Sunday',strtotime($cdate));
                $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                $start      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_day'){
                $start = $cdate;
            }
            $start .= " ".gArrayItem($recurring_data,'start_time');
        }else{
            $start = date("Y-m-d H:i:s",strtotime(gArrayItem($task,'start')));
        }

        return ['start' => $start, 'end' => $end];
    }
}

if(!function_exists('wcrm_get_day_of_week')){
    function wcrm_get_day_of_week($d, $full = 1){
        $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $daysOfWeek2 = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        if($d > 6) $d = 6;
        if($full == 1){
            return $daysOfWeek2[$d];
        }else{
            return $daysOfWeek[$d];
        }

    }
}


if(!function_exists('wcrm_get_task_title_desc')){
    function wcrm_get_task_title_desc($task = [], $task_date = ''){
        $title          = '';
        $description    = '';
        $user_email     = '';

        if(gArrayItem($task,'company_id') > 0){
            $company = wcrm_get_company($task['company_id']);
            $title = gArrayItem($company,'post_title');

            $company_data   = json_decode(gArrayItem($company,'post_content'),true);
            if(!is_array($company_data)) $company_data = [];
            $description    = wcrm_get_full_address_txt($company_data);
        }

        if(gArrayItem($task,'user_id') && $title == ''){
            $user = wcrm_get_user($task['user_id']);
            $title = gArrayItem($user,'firstname').' '.gArrayItem($user,'lastname');
            $user_email = gArrayItem($user,'user_email');

            $user_address = json_decode(get_user_meta($task['user_id'],'user_address',true),true);
            if(!is_array($user_address)) $user_address = [];
            $description    = wcrm_get_full_address_txt($user_address);

            //echo 'user_email = '.$user_email;
        }

        if(trim($title) == ''){
            $title        = ($task['task_type'] == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date],'subject') : gArrayItem($task,'subject');
            if($title == '') $title = gArrayItem($task,'subject');

        }

        if(trim($title) == ''){
            $title = $user_email;
        }

        return ['title' => $title, 'description' => $description];
    }
}



if(!function_exists('wcrm_get_task_data')){
    function wcrm_get_task_data($task = [], $month = null, $day = null, $year = null,$break_per_day = 1){
        $data1 = [];



        if(gArrayItem($task,'task_type') != 'recurring'){
            $return         = wcrm_get_task_title_desc($task);
            $title          = gArrayItem($return,'title');
            $description    = gArrayItem($return,'description');


            $data2 = [];
            $data2['task_id']       = gArrayItem($task,'ID');
            $data2['title']         = stripslashes($title);
            $data2['description']   = $description;
            $data2['editable']      = true;


            $data2['start'] = gArrayItem($task,'start');
            $data2['end'] = gArrayItem($task,'end');
            $data2['id']             = date("Ymd",strtotime($task['dateadded'])).gArrayItem($task,'ID');
            
            $data2['start'] = date('Y-m-d\TH:i:s', strtotime($data2['start']));
            $data2['end']   = date('Y-m-d\TH:i:s', strtotime($data2['end']));
            $data2['allDay'] = false;

            $admin_ids = wcrm_get_task_admin_ids($task,$data2['start']);

            if(count($admin_ids) > 1) $class = 'admin-initials-multiple';
            else $class = 'admin-initials-'.gArrayItem($admin_ids,0);
            $data2['classNames']    =  [$class];

            $start = new DateTime($data2['start']);
            $end   = new DateTime($data2['end']);

            //echo print_r_pre($data2);
             
            // Loop from start to end date (inclusive)

            if($break_per_day != 1){
                array_push($data1,$data2);
            }else{
                $current = clone $start;
                while ($current <= $end) {

                    
                    $data3 = $data2;

                    $dayStart = clone $current;
                    $dayEnd = clone $current;

                    // If first day, keep original start time
                    if ($current->format('Y-m-d') === $start->format('Y-m-d')) {
                        $dayStart = clone $start;
                    } else {
                        $dayStart->setTime(8, 0, 0);
                    }

                    // If last day, keep original end time
                     if ($current->format('Y-m-d') === $end->format('Y-m-d')) {
                        $dayEnd = clone $end;
                    } else {
                        $dayEnd->setTime(16, 0, 0);
                    }

                    $data3['start'] = $dayStart->format('Y-m-d\TH:i:s');
                    $data3['end'] = $dayEnd->format('Y-m-d\TH:i:s');

                    //echo $dayStart->format('Y-m-d\T').' 08:00:00<br>'. $dayEnd->format('Y-m-d\T').' 16:00:00';;
     
                    $current->modify('+1 day');
                    array_push($data1,$data3);


                }

            }

        }else{

           //echo print_r_pre($task);



            if($day != null ){
                $data2 = wcrm_get_task_recurring_data_by_date($task, $month, $day, $year);
                array_push($data1,$data2);
            }else{


                $firstDayOfMonth    = strtotime("$year-$month-01");
                $totalDays          = date('t', $firstDayOfMonth);
                $startDay           = date('w', $firstDayOfMonth);

                for ($day2 = 1; $day2 <= $totalDays; $day2++) {
                    $task_date = date("Y-m-d",strtotime("$year-$month-$day2"));
                    if(date("Y-m-d",strtotime($task['dateadded'])) <= $task_date){

                        //echo $month.'-'.$day2.'-'.$year.'<br>';
                        $data2 = wcrm_get_task_recurring_data_by_date($task, $month, $day2, $year);
                        //echo 'data2 = '.print_r_pre($data2);
                        if(gArrayItem($data2,'task_id') != ''){
                            $return         = wcrm_get_task_title_desc($task,$task_date);
                            $title          = gArrayItem($return,'title');
                            $description    = gArrayItem($return,'description');

                            $admin_id       = ($task['task_type'] == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date],'admin_id') : gArrayItem($task_data,'admin_id');
                            if($admin_id == '')     $admin_id       = gArrayItem($task,'admin_id');

                            $data2['title']         = stripslashes($title);
                            $data2['description']   = $description;
                            if(gArrayItem($data2,'classNames') == '') $data2['classNames']    = 'admin-initials-'.intval($admin_id);
                            $data2['editable']      = false;
                            array_push($data1,$data2);
                        }
                    }
                }
            }
        }

        return $data1;

    }
}

if(!function_exists('wcrm_get_task_recurring_data_by_date')){
    function wcrm_get_task_recurring_data_by_date($task, $month, $day, $year){

        //echo '<br><br>'.$year.'-'.$month.'-'.$day.' | '.gArrayItem($task,'ID').'<br>'; 

        $recurring_data = json_decode($task['recurring_data'],true);
        $recur_every    = gArrayItem($recurring_data,'recur_every');

        $data = [];
        $cdate = date("Y-m-d",mktime(0,0,0,$month,$day,$year));     


        if($recur_every == 'every_year'){
            $start = gArrayItem($recurring_data,'dayofyear');
            if($start != ''){
                $dyear = intval(date("Y",strtotime($start)));
                //echo $cdate.' == '. $date2.'<br>'; 
                if($dyear < 2000) $dyear = 2000;
                while($dyear <= $year){
                    if($cdate == $start){
                        break;
                    }
                    $dyear++;
                    $start = date("Y-m-d",strtotime("+1 Year",strtotime($start)));
                }

            }

        }elseif($recur_every == 'every_month'){

            $nth = gArrayItem($recurring_data,'dayofmonth1');
            $weekday = gArrayItem($recurring_data,'dayofmonth2');

            $start = wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday);

            //echo $cdate.' == '. $start.'<br>'; 
        }elseif($recur_every == 'every_week'){
            $weekstart = strtotime('Sunday this week', strtotime($cdate));
            $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
            $start      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
            //echo $cdate.' == '. $start.'<br>'."\n"; 
        }elseif($recur_every == 'every_day'){
            $start = $cdate;
        }


        //echo $cdate.' == '.$start.'<br>';
        if($cdate == $start){
            $data['id']         = date("Ymd",strtotime($cdate)).gArrayItem($task,'ID');
            $data['task_id']    = gArrayItem($task,'ID');
            if(gArrayItem($task,'allday')){
                $data['allDay'] = true;
                $data['start']  = $start.' 8:00';
                $data['start']  = $start.' 16:00';
            }else{
                $data['start']  = $start.' '.gArrayItem($recurring_data,'start_time');
                $data['end']    = $start.' '.gArrayItem($recurring_data,'end_time');
            }

            $admin_ids = wcrm_get_task_admin_ids($task,date("Y-m-d H:i:s",strtotime(gArrayItem($recurring_data,'start_time'))));
            if(count($admin_ids) > 1){
                $admin_id = 'multiple';
            }elseif(count($admin_ids) == 1){
                $admin_id = $admin_ids[0];
            }else{
                $admin_id = 0;
            }

            $data['classNames'] =  ['admin-initials-'.$admin_id];


            //echo print_r_pre($data);
            //echo "\n\n";
        }


        return $data;
    }
}

if(!function_exists('wcrm_get_task_active_date')){
    function wcrm_get_task_active_date($task, $can_override = true){
        $active_date = null;
        if(gArrayItem($task,'task_type') == 'recurring'){

            if(POST_Request('active_date') != '' && $can_override == true){
                $active_date = date("Ymd",strtotime(POST_Request('active_date')));
            }else{

                $cdate = date('Y-m-d');

                $recurring_data = json_decode($task['recurring_data'],true);
                $recur_every    = gArrayItem($recurring_data,'recur_every');

                $start = gArrayItem($task,'dateadded');
                if($recur_every == 'every_year'){
                    $active_date = gArrayItem($recurring_data,'dayofyear');
                    if($active_date == '') $active_date = date('Y-m-d');


                    while($active_date < $cdate){
                        $active_date = date("Y-m-d",strtotime("+1 Year",strtotime($active_date)));
                    }


                }elseif($recur_every == 'every_month'){

                    $nth        = gArrayItem($recurring_data,'dayofmonth1');
                    $weekday    = gArrayItem($recurring_data,'dayofmonth2');
                    $cdate2     = $cdate;
                    do{
                        $month      = date("n",strtotime($cdate2));
                        $year       = date("Y",strtotime($cdate2));
                        $active_date = wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday);

                        $cdate2 = date("Y-m-d",strtotime("+1 Month",strtotime($cdate2)));
                    }while($active_date < $cdate);

                }elseif($recur_every == 'every_week'){
                    $cdate2 = $cdate;
                    do{
                        $weekstart  = strtotime('last Sunday',strtotime($cdate2));
                        $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                        $active_date      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));

                        $cdate2 = date("Y-m-d",strtotime("+1 Week",strtotime($cdate2)));
                    }while($active_date < $cdate);

                }elseif($recur_every == 'every_day'){
                    $active_date = $cdate;
                }

                $active_date = date("Ymd",strtotime($active_date));
            }
        }else{
            /*
            if($task['start'] == '0000-00-00 00:00:00'){
                $active_date = date("Ymd",strtotime($task['dateadded']));
            }else{
                $active_date = date("Ymd",strtotime($task['start']));    
            } 
            */           
            $active_date = date("Ymd",strtotime(gArrayItem($task,'dateadded')));    
        }

        return $active_date;


    }
}



if(!function_exists('wcrm_get_monthly_recurring_date')){
    function wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday) {
        $weekdays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        // Normalize nth
        $nth_map = [
            '1st' => 1,
            '2nd' => 2,
            '3rd' => 3,
            '4th' => 4,
            '5th' => 5
        ];
        if (isset($nth_map[$nth])) {
            $nth = $nth_map[$nth];
        }

        if (!in_array($weekday, $weekdays, true) || !is_int($nth) || $nth < 1 || $nth > 5) {
            return false; // Invalid input
        }

        // Start from the first day of the given month
        $date = new DateTime("$year-$month-01");

        // Find the first occurrence of the specified weekday
        $first_weekday_number = array_search($weekday, $weekdays); // 0 = Sunday, 1 = Monday, etc.
        $current_weekday_number = (int)$date->format('w');          // same: 0 = Sunday, etc.

        // How many days to add to reach the first occurrence
        $days_to_add = ($first_weekday_number - $current_weekday_number + 7) % 7;
        $date->modify("+$days_to_add days");

        // Move to nth occurrence
        $date->modify('+' . ($nth - 1) * 7 . ' days');

        // Ensure still same month
        if ((int)$date->format('m') !== (int)$month) {
            return false;
        }

        return $date->format('Y-m-d');
    }
}


if(!function_exists('wcrm_get_task_meta')){
    function wcrm_get_task_meta($filter = [], $key = ''){
        global $wpdb;

        //echo print_r_pre($filter);

        $row = [];
        $where = " meta_key = '".$key."'";
        if(gArrayItem($filter,'task_date') != ''){
            $where .= " AND task_date = '".$filter['task_date']."' ";
        }
        if(gArrayItem($filter,'task_id') > 0){
            $where .= " AND task_id = '".$filter['task_id']."'";
        }
        $row = $wpdb->get_row("SELECT * FROM wcrm_tasks_meta WHERE ".$where,ARRAY_A);
        //echo print_r_pre($row);
        //echo $wpdb->last_query;
        return gArrayItem($row,'meta_value');
    }
}

if(!function_exists('wcrm_save_task_meta')){
    function wcrm_save_task_meta($data){
        global $wpdb;

        $meta = $wpdb->get_row("SELECT * FROM wcrm_tasks_meta WHERE task_id = '".gArrayItem($data,'task_id')."' AND task_date = '".gArrayItem($data,'task_date')."' AND meta_key = '".gArrayItem($data,'meta_key')."' ",ARRAY_A);
        if(gArrayItem($meta,'meta_id') > 0){
            $wpdb->update('wcrm_tasks_meta',['meta_value' => gArrayItem($data,'meta_value')], ['meta_id' => gArrayItem($meta,'meta_id')]);
        }else{
            $wpdb->insert('wcrm_tasks_meta',['task_id' => gArrayItem($data,'task_id'), 'task_date' => gArrayItem($data,'task_date'), 'meta_key' => gArrayItem($data,'meta_key'), 'meta_value' => gArrayItem($data,'meta_value')]);
        }
    }
}


if(!function_exists('wcrm_get_task_teaser_text')){
    function wcrm_get_task_teaser_text($text = ''){
        $teaser = wcrm_clean_text_for_teaser($text);
        if(trim($teaser) != '') $teaser = '<div class="teaser_txt"><b>Comments:</b> '.$teaser.'</div>';

        return $teaser;
    }
}

if(!function_exists('wcrm_get_task_comment')){
    function wcrm_get_task_comment($comment = ''){
        if(trim($comment) != ''){
            $comment = '<div class="comment_txt"><b>Comments:</b><br>'.nl2br($comment).'</div>';
        }
        return $comment;
    }
}

if(!function_exists('wcrm_get_task_detail_url')){
    function wcrm_get_task_detail_url($task){
        
        return wcrm_admin_url('tasks/details').'?id='.wcrm_get_task_number($task);

    }
}

function wcrm_get_task_status($task = []){
    $task_type              = gArrayItem($task,'task_type');

    if($task_type == 'recurring'){
        $task_number        = wcrm_get_task_number($task);
        $year               = substr($task_number,0,4);
        $month              = substr($task_number,4,2);
        $day                = substr($task_number,6,2);
        $active_date        = $year.'-'.$month.'-'.$day;

        $task_status        = wcrm_get_task_meta(['task_date' => $active_date],'task_status');
    }else{
        $task_status        = gArrayItem($task,'status');
    }

    return $task_status;
}


if(!function_exists('get_task_date_diff_label')){
    function get_task_date_diff_label($fromDate, $toDate, $is_completed = false) {
        // Convert to DateTime objects
        $from = new DateTime($fromDate);
        $to = new DateTime($toDate);

        // Calculate the difference
        $interval = $from->diff($to);
        $days = $interval->days;

        // Determine if overdue or not
        if($is_completed){
            if ($to < $from) {
                return "$days days ago";
            } elseif ($to > $from) {
                return "$days days ahead";
            } else {
                return "Today";
            }
        }else{
            if ($to < $from) {
                return "$days days overdue";
            } elseif ($to > $from) {
                return "$days days left";
            } else {
                return "Today";
            }
        }
    }
}


if(!function_exists('wcrm_get_task_display_date')){
    function wcrm_get_task_display_date($task = []){

        $task_date = '';
        if($task['task_type'] == 'recurring'){
            $month          = date("m");
            $year           = date("Y");
            $recurring_data = json_decode(gArrayItem($task,'recurring_data'),true);
            $recur_every    = gArrayItem($recurring_data,'recur_every');
            if($recur_every == 'every_year'){
                $task_date = 'Every year at '.date("M j",strtotime(gArrayItem($recurring_data,'dayofyear')));
            }elseif($recur_every == 'every_month'){

                $nth        = gArrayItem($recurring_data,'dayofmonth1');
                $weekday    = gArrayItem($recurring_data,'dayofmonth2');

                $task_date = 'Every '.$nth." ".$weekday." of the Month";
            }elseif($recur_every == 'every_week'){
                $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                $task_date = 'Every '.wcrm_get_day_of_week($dayofweek);
            }elseif($recur_every == 'every_day'){
                $task_date = 'Every day';
            }

            if($task['allday'] == 0){
                $start_time = wcrm_hour_format(date("Y-m-d").' '.gArrayItem($recurring_data,'start_time'));
                $end_time   = wcrm_hour_format(date("Y-m-d").' '.gArrayItem($recurring_data,'end_time'));

                if($start_time != '00:00')  $task_date .= ' at '.$start_time;
                if($end_time != '00:00')    $task_date .= ' - '.$end_time;
            }
        }else{
            if($task['start'] != null && $task['start'] != '0000-00-00 00:00:00'){
                $task_date = wcrm_get_task_display_date_from_start_end($task['start'],$task['end'],$task['allday']);
            }
        }


        return $task_date;

    }
}

function wcrm_get_task_display_date_from_start_end($task_start = '', $task_end = '',$allday = 0){

    if($task_start == '0000-00-00 00:00:00' && $task_end == '0000-00-00 00:00:00') return '';

    $start = new DateTime($task_start);
    $end = new DateTime($task_end);

    $start_date = $start->format(get_date_format_map(get_wcrm_date_format()));
    $end_date = $end->format(get_date_format_map(get_wcrm_date_format()));
    $start_time = $start->format('H:i');
    $end_time = $end->format('H:i');

    if($start->format("Y") == $end->format("Y") && $start->format("m") == $end->format("m") && $start->format("d") != $end->format("d")){
        $task_date = $start->format("M").' '.$start->format("j").' - '.$end->format("j").', '.$start->format("Y").' at '.$start_time.' - '.$end_time;

    }elseif($start_date == $end_date){
        $task_date = $start_date;
        if($allday == 1){
            //$task_date .= ' at 08:00 - 16:00';
        }else{
            $task_date.= ' at '.$start_time.' - '.$end_time;
        }
    }else{
        $task_date = $start_date.' - '.$end_date;     

        if($allday == 1){
            //$task_date .= ' at 08:00 - 16:00';
        }else{
            $task_date = $start_date.' '.$start_time.' - '.$end_date.' '.$end_time;     
        }
    }

    return $task_date;

}

function wcrm_read_emails_cron($limit = 100,$last_cron = null){

        $has_new_inbox = 0;

        ob_start();
        global $wpdb;

        $wcrm_admins = get_wcrm_admins();

 
        $tasks_class = new wcrmTasks;

        $settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
        if(!is_array($settings)) $settings = [];

        $default_service_type   = get_option('wcrm-default_service_type');
        $service_type           = get_post($default_service_type);
        $service_type_name      = '';
        if($service_type){
            $service_type_name = $service_type->post_name;
        }

        //echo print_r_pre($settings);
        //echo 'connecting...';
        $imap_host = '{'.gArrayItem($settings,'host').'/imap/'.gArrayItem($settings,'encryption').'}INBOX';
        $inbox = imap_open($imap_host,gArrayItem($settings,'username'),gArrayItem($settings,'password'),0, 1, ['DISABLE_AUTHENTICATOR' => 'GSSAPI']) or die('Cannot connect to domain: ' . imap_last_error());

        $status = imap_status($inbox, $imap_host, SA_MESSAGES);
        echo "Messages: " . $status->messages.'<br>';

        imap_ping($inbox);
        imap_reopen($inbox, $imap_host);

        imap_check($inbox);     
        $emails = imap_search($inbox,'ALL');
        //$emails = imap_search($inbox, 'SINCE "' . date('d-M-Y', strtotime('-1 day')) . '"', SE_UID);
        //$emails = imap_sort($inbox, SORTARRIVAL, 1);
        //echo 'connected.';

        //echo print_r_pre($emails);
        
        /* if emails are returned, cycle through each… */
        if($emails) {
            $output = "";
            /* put the newest emails on top */
            rsort($emails);
            
            //echo "Number of email:".imap_num_msg($inbox);
            
            /* for every email… */
            $ctr = 1;
            if($last_cron == '0' || $last_cron > 0){
                $wcrm_last_email_cron = intval($last_cron);
            }else{                
                $wcrm_last_email_cron = intval(get_option('wcrm_last_email_cron'));
            }
            if($wcrm_last_email_cron == null || is_null($wcrm_last_email_cron)){
            }

            if($wcrm_last_email_cron >= count($emails)) $wcrm_last_email_cron = 0;
            
            $start = $wcrm_last_email_cron;
            $end  = $wcrm_last_email_cron + $limit;
            echo 'num_emails='.count($emails).'<br>'; 
            echo 'wcrm_last_email_cron='.$wcrm_last_email_cron.'<br>';
            echo 'end = '.$end.'<br>';
            echo '<hr>';
            $ctr1 = 0;
            foreach($emails as $index  => $email_number){
                if($index >= $start && $index <= $end){
                    //echo 'processing= '.$email_number.'<br>';
            
                    $overview   = imap_fetch_overview($inbox,$email_number,0);
                    
                    $header     = imap_headerinfo($inbox, $email_number);
                    $emailDate  = date("Y-m-d H:i:s", $header->udate);
                    $message    = imap_fetchbody($inbox,$email_number,2,FT_PEEK);


                    $header = imap_headerinfo($inbox, $email_number);

                    $ccList = [];

                    if (!empty($header->cc)) {
                        foreach ($header->cc as $cc) {
                            $mailbox = $cc->mailbox ?? '';
                            $host    = $cc->host ?? '';
                            $email   = $mailbox && $host ? $mailbox . '@' . $host : '';

                            $name = '';
                            if (!empty($cc->personal)) {
                                $decoded = imap_mime_header_decode($cc->personal);
                                foreach ($decoded as $part) {
                                    $name .= $part->text;
                                }
                            }

                            $ccList[] = [
                                'name'  => trim($name),
                                'email' => $email
                            ];
                        }
                    }

                    // Extract raw values
                    $mailbox = $header->from[0]->mailbox; // e.g. "birgitte.vagenes"
                    $host    = $header->from[0]->host;    // e.g. "sintef.no"
                    $sender_email = $mailbox . '@' . $host;    // full email

                    // Decode name properly (handles =?utf-8?, =?iso-8859-1?, etc.)
                    $nameParts = imap_mime_header_decode($header->from[0]->personal);
                    $sender_name = '';
                    foreach ($nameParts as $part) {
                        $sender_name .= $part->text;
                    }       

                    $structure  = imap_fetchstructure($inbox, $email_number);

                    $uid = imap_uid($inbox, $email_number);
                    $exists = get_posts( array(
                        'post_type'      => 'any',           // or your custom type
                        'posts_per_page' => 1,
                        'fields'         => 'ids',           // only need IDs
                        'meta_key'       => 'source_email_id',
                        'meta_value'     => $uid,
                    ) );

                    $row = $wpdb->get_row("SELECT COUNT(*) AS num_rows FROM $wpdb->postmeta WHERE meta_key = 'source_email_id' and meta_value LIKE '".$uid."' ", ARRAY_A);

                    $subject        = $overview[0]->subject;
                    $decoded = imap_mime_header_decode($subject);
                    $finalSubject = '';
                    foreach ($decoded as $part) {
                        $finalSubject .= $part->text;
                    }                           
                    $subject = $finalSubject;
                    $subject = mb_convert_encoding($subject, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');

                    if(GET_Request('debug') > 0 && strpos($subject,'Service på vekt') !== false){
                        $row['num_rows'] = 0;                    
                    }
                    echo print_r_pre($row);



                    if(gArrayItem($row,'num_rows') > 0){

                        echo 'subject='.$subject.'<br>';
                        echo 'existed<br>';
                    }else{
                        echo 'subject='.$subject.'<br>';
                        echo 'New<br>';

                        $has_new_inbox = 1;
                        $flattenedParts = wcrm_flattenParts($structure->parts);

                        $header = imap_fetchheader($inbox,$email_number);
                        $header_lines = explode("\n",$header);
                        $reply_to_message_id = '';
                        foreach($header_lines as $line){
                            if(strpos($line,'In-Reply-To:') !== false){
                                $tmp1 = str_replace("<","",str_replace(">","",$line));
                                $tmp2 = explode("@",$tmp1);
                                $reply_to_message_id = trim(str_replace("In-Reply-To: ","",$tmp2[0]));
                                break;
                            }
                        }

                        $rawHeader = imap_fetchheader($inbox, $email_number);

                        if (preg_match('/^To:\s(.+)$/mi', $rawHeader, $matches)) {
                            $toHeader = trim($matches[1]);
                        }
                        $addresses = imap_rfc822_parse_adrlist($toHeader, '');
                        $toList = [];

                        foreach ($addresses as $addr) {
                            $email = ($addr->mailbox && $addr->host) ? $addr->mailbox . '@' . $addr->host : '';
                            $name = '';
                            if (!empty($addr->personal)) {
                                $decoded = imap_mime_header_decode($addr->personal);
                                foreach ($decoded as $part) {
                                    $name .= $part->text;
                                }
                            }
                            $toList[] = [
                                'name'  => trim($name),
                                'email' => $email,
                            ];
                        }


                        if (!empty($header->to)) {
                            foreach ($header->to as $to) {
                                $mailbox = $to->mailbox ?? '';
                                $host    = $to->host ?? '';
                                $email   = $mailbox && $host ? $mailbox . '@' . $host : '';

                                $name = '';
                                if (!empty($to->personal)) {
                                    $decoded = imap_mime_header_decode($to->personal);
                                    foreach ($decoded as $part) {
                                        $name .= $part->text;
                                    }
                                }

                                $toList[] = [
                                    'name'  => trim($name),
                                    'email' => $email
                                ];
                            }
                        }

                        $subject        = $overview[0]->subject;
                        $datereceived   = $overview[0]->date;
                        $from           = $overview[0]->from;
                        $receiver       = $overview[0]->to;
                        
                        $decoded = imap_mime_header_decode($subject);
                        $finalSubject = '';
                        foreach ($decoded as $part) {
                            $finalSubject .= $part->text;
                        }                           
                        $subject = $finalSubject;
                        if(strpos($from,"<") !== false){
                            $from_arr = explode("<",$from);
                            $from_name = trim($from_arr[0]);
                            list($from,$extra) = explode(">",$from_arr[1]);
                        }
            
                        if(strpos($receiver,"<") !== false){
                            $ticket_email_arr = explode("<",$receiver);
                            list($receiver,$extra) = explode(">",$ticket_email_arr[1]);
                        }
                
                        $subject = str_replace('=?utf-8?Q?','',$subject);
                        
                        $attachments    = array();
                        $attachments_fn = array();
                                                
                        $messages = array();
                        $subject = mb_convert_encoding($subject, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252');

                        echo 'subject:'.$subject.'|'.$sender_email.'<br>';

                        $task_id = 0;
                        $task_num = '';
                        /*
                        if($reply_to_message_id != ''){
                            $data = $tasks_class->get_activity(['message_id' => $reply_to_message_id]);                     
                            $task_id = intval(gArrayItem($data,'task_id'));
                        }
                        */

                        //echo 'reply_to_message_id:'.$reply_to_message_id.'<br>';

                        if($task_id == 0){
                            if(strpos($subject,'[CASE ID:') !== false){
                                list($extra, $tmp1) = explode("[CASE ID:",trim($subject));
                                $tmp2 = explode("]",$tmp1);
                                $task_num = intval(gArrayItem($tmp2,0));
                            }elseif(strpos($subject,'[CASE #') !== false){
                                list($extra, $tmp1) = explode("[CASE #",trim($subject));
                                $tmp2 = explode("]",$tmp1);
                                $task_num = intval(gArrayItem($tmp2,0));
                            }
                            
                        }

                        echo 'task_num:'.$task_num.'<br>';
                        
                        
                        foreach($flattenedParts as $partNumber => $part) {
                        
                            switch($part->type) {
                                
                                case 0:
                                    // the HTML or plain text part of the email
                                    $message1 = wcrm_getPart($inbox, $email_number, $partNumber, $part->encoding);
                                    
                                    array_push($messages,$message1);
                                    
                                    // now do something with the message, e.g. render it
                                break;
                            
                                case 1:
                                    // multi-part headers, can ignore
                            
                                break;
                                case 2:
                                    // attached message headers, can ignore
                                break;
                            
                                case 3: // application
                                case 4: // audio
                                case 5: // image
                                case 6: // video
                                case 7: // other


                                    $filename = wcrm_getFilenameFromPart($part);
                                    if($filename) {
                                        // it's an attachment
                                        $attachment = wcrm_getPart($inbox, $email_number, $partNumber, $part->encoding);
                                        // now do something with the attachment, e.g. save it somewhere
                                        $output.= '<div >Attachment: '.$filename.'</div>';
                                        
                                        if($part->subtype == 'PNG') $ext = '.png';
                                        elseif($part->subtype == 'PNG') $ext = '.png';
                                        elseif($part->subtype == 'GIF') $ext = '.gif';
                                        else $ext = '.jpg';
                                        
                                        
                                        if(strpos($filename,'?UTF-8?') !== false){
                                            $filename = 'attachment_'.count($attachments_fn).$ext;  
                                        }
                                        
                                        array_push($attachments_fn, $filename);
                                        array_push($attachments,array('filename' => $filename, 'content' => $attachment));
                                    }else {
                                        // don't know what it is
                                    }
                                break;
                            
                            }
                            
                        }
                        
                        if(count($messages) > 1){
                            $message    = $messages[count($messages)-1];
                            $format     = 1;
                        }else{
                            $format     = 0;
                            $message    = $messages[0]; 
                        }
                        
                        if(trim($message) == ''){
                            $message    = imap_fetchbody($inbox,$email_number,1,FT_PEEK);
                            $format     = 0;
                        }

                        $task = [];
                        
                        $inbox_status = '';

                        if($task_num != '' ){
                            echo 'task_num= '.$task_num.'<br>';
                            $task = $tasks_class->get_task_by_num($task_num);
                        }else{
                            if($sender_email != ''){
                                // LOOK FOR ACTIVE TASKS BY CUSTOMER EMAIL
                                $customer = wcrm_get_user_by_email($sender_email);
                                if($customer){
                                    $customer_id = $customer->ID;
                                    $tasks = $wpdb->get_results("SELECT * FROM wcrm_tasks WHERE user_id = ".$customer_id." AND status != 'completed' AND datereceived >= '".date("Y-m-d H:i:s",strtotime("-14 Days"))."' ORDER BY dateupdated DESC LIMIT 1 ",ARRAY_A);
                                    echo print_r_pre($tasks);
                                    if(count($tasks) > 0){ // IF MORE THAN 1 ACTIVE TASK
                                        $temp_task = [];
                                        $prev_score = 0;
                                        foreach($tasks as $t){
                                            $subject_score = wcrm_subject_similarity_score(
                                                    $subject,
                                                    $t['subject']
                                                );      
                                            if($subject_score > 60){
                                                if($prev_scode < $subject_scode){
                                                    $prev_score = $subject_score;
                                                    $temp_task = $tasks_class->get_task($t['ID']);
                                                    $task = $temp_task;
                                                }
                                            }                                      
                                        }
                                    }
                                }
                            }
                        }
                        
                        $post_parent = 0; 
                        if(gArrayItem($task,'ID') > 0){
                            $task_id = gArrayItem($task,'ID');
                            $added_to_task = $task_id;
                            $add_inbox = true;

                            $created_from = gArrayItem($task,'created_from');

                            if(strpos($created_from,'inbox-') !== false){ // IF TASK IS FOUND LOOK FOR INBOX ID AND ADD AS PARENT
                                $post_parent = str_replace('inbox-','',$created_from);
                            }


                            
                            update_post_meta($inbox_id,'task_id',$task_id);
                        }else{
                            $add_inbox = true;
                            $added_to_task = 0;
                        }

                        // GET ALL INBOX FROM THE SAME SENDER AND CHECK IF ANY HAVE SIMILAR SUBJECT



                        $args = [
                            'post_type'      => WCRM_INBOX_POST_TYPE,
                            'post_status'    => 'any',
                            'posts_per_page' => 100,
                            'meta_query'     => [
                                'relation' => 'OR',

                                // Match sender_email exactly
                                [
                                    'key'     => 'sender_email',
                                    'value'   => $sender_email,
                                    'compare' => '=',
                                ],

                                // Match serialized to_list email
                                [
                                    'key'     => 'to_list',
                                    'value'   => '"' . $sender_email . '"',
                                    'compare' => 'LIKE',
                                ],
                            ],
                        ];
                        $query = new WP_Query($args);
                        if ($query->have_posts()) {
                            while ($query->have_posts()) { 
                                $query->the_post();

                                $title = get_the_title();
                                $score = wcrm_subject_similarity_score($subject, $title);

                                if($score > 60) $post_parent = get_the_ID();
                            }
                        }


                        if(gArrayItem($task,'ID') > 0 && strrpos(gArrayItem($task,'created_from'),'inbox-') !== false){
                            $post_parent = intval(str_replace("inbox-",'',gArrayItem($task,'created_from')));

                            echo 'post_parent='.$post_parent;

                            if($post_parent > 0){
                                $add_inbox = true;
                            }
                        }

                        // IF MERGING INBOX CHECK IF PARENT HAS TASK AND ADD AS COMMENT IF FOUND
                        if($post_parent > 0){
                            $result = $wpdb->get_row("SELECT * FROM wcrm_tasks WHERE created_from = 'inbox-".$post_parent."' ",ARRAY_A);
                            echo print_r_pre($result);
                            if(gArrayItem($result,'ID') > 0){
                                $task_id        = $result['ID'];
                                $parent_task    = $tasks_class->get_task($task_id);

                                $is_admin_reply = false;
                                foreach($wcrm_admins as $wcrm_admin){
                                    if(gArrayItem($wcrm_admin,'user_email') == $sender_email){
                                        $is_admin_reply = true;
                                        $admin_id = gArrayItem($wcrm_admin,'ID');
                                    }
                                }

                                if($is_admin_reply){ // IF THE EMAIL CAME FROM THE ADMIN 
                                    echo 'admin reply sending email to customer';

                                    $activity_data = [];    
                                    $activity_data['task_id']       = $task_id;
                                    $activity_data['admin_id']      = $admin_id;
                                    $activity_data['action']        = 'admin_comment';  
                                    $activity_data['details']       = $message;
                                    $activity_data['message_id']    = $uid;
                                
                                    $tasks_class->save_task_activity($activity_data);


                                    $customer = get_user_by('ID',gArrayItem($task,'user_id'));
                                    if($customer){
                                        $cc_emails = json_decode(gArrayItem($task,'cc_emails'),true);
                                        if(!is_array($cc_emails)) $cc_emails = [];

                                        wcrm_send_email('customer_task_admin_commented',['receiver_email' => $customer->user_email, 'customer' => $customer, 'task' => $task, 'message' => $message],$cc_emails);
                                        $tasks_class->update_task_status($task_id,'waiting-on-customer');

                                        $activity_data['email_sent'] = 1;
                                    }

                                }else{
                                    echo 'customer reply sending email to admin';
                                    $tasks_class->update_task_status($task_id,'customer-replied');                    
                                    $tasks_class->mark_unread($task_id);

                                    update_post_meta($task_id,'is_read',0);

                                    $activity_data = [];    
                                    $activity_data['task_id']       = $task_id;
                                    $activity_data['action']        = 'customer_comment';   
                                    $activity_data['details']       = $message;
                                    $activity_data['message_id']    = $uid;
                                    $tasks_class->save_task_activity($activity_data);

                                    $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);
                                    if(!is_array($admin_ids)) $admin_ids = [];
                                    if(count($admin_ids) == 0 && gArrayItem($task,'admin_id') > 0) $admin_ids[] = $task['admin_id'];
                                    foreach($admin_ids as $admin_id){
                                        $admin =  get_user_by('ID',$admin_id);
                                        echo print_r_pre($admin);
                                        if($admin != null){
                                            $customer = get_user_by('ID',$task['user_id']);
                                            wcrm_send_email('admin_task_customer_replied',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'task' => $task, 'message' => $message]);    
                                        }
                                    }
                                }

                            }
                        }



                        if($add_inbox){

                            $from = strtolower($from);

                            echo 'subject='.$subject.'<br>';
                            //$user_id = $tasks_class->get_or_create_user($from);

                            $post_data = array(
                                //'post_title'    => $subject,
                                'post_type'     => WCRM_INBOX_POST_TYPE,
                                'post_title'    => wcrm_clean_email_content($subject),
                                'post_content'  => wcrm_clean_email_content($message),
                                'post_parent'   => $post_parent,
                                'post_status'   => $inbox_status, // 'draft', 'pending', or 'private' are also options
                                'post_date'     => $emailDate,     // <- set received date
                                //'post_date_gmt'   => get_gmt_from_date($emailDate), 
                            );
                            //echo print_r_pre($post_data);
                            $inbox_id = wp_insert_post($post_data,true);

                            if (!is_wp_error($inbox_id)) {

                                echo 'inbox_id='.$inbox_id."<br>"; 

                                update_post_meta($inbox_id,'sender_email',$sender_email);
                                if(count($toList) > 0) update_post_meta($inbox_id,'to_list',$toList);
                                if(count($ccList) > 0) update_post_meta($inbox_id,'cc_list',$ccList);
                                update_post_meta($inbox_id,'read_status','unread');
                                update_post_meta($inbox_id,'sender_name',$sender_name);
                                update_post_meta($inbox_id,'source','email');
                                update_post_meta($inbox_id,'source_email_id',$uid);
                                update_post_meta($inbox_id,'task_id',$added_to_task);


                                $row = $wpdb->get_row("SELECT * FROM wcrm_email_contacts WHERE email LIKE '".$sender_email."' ",ARRAY_A);
                                if(gArrayItem($row,'ID') > 0){

                                    $wpdb->update('wcrm_email_contacts',[   'num_sent' => gArrayItem($row,'num_sent')+1,
                                                                            'last_contact' => $emailDate],
                                                                        ['ID' => gArrayItem($row,'ID')]);
                                }else{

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
                                    $last_contact    = $emailDate;

                                    $wpdb->insert('wcrm_email_contacts',[   'email' =>$sender_email,
                                                                            'name' => $sender_name,
                                                                            'num_sent' => $emails_sent,
                                                                            'post_id' => $inbox_id,
                                                                            'first_contact' => $first_contact,
                                                                            'last_contact' => $last_contact
                                                                        ]);

                                }

                            }else{
                                echo 'content = '.strlen($post_data['post_content']).'<br>';

                                $error_codes = $inbox_id->get_error_codes();
                                $error_messages = $inbox_id->get_error_messages();
                                echo "Failed to insert post:<br>";
                                foreach ( $error_messages as $msg ) {
                                    echo "- " . esc_html($msg) . "<br>";
                                }                           
                            }

                            if ( ! empty( $wpdb->last_error ) ) {
                                echo "Database error: " . esc_html( $wpdb->last_error );
                            }                           
                            echo "<hr>";
                        }
                    }
                    $wcrm_last_email_cron++;
                    echo '<hr>';
                    
                    //imap_clearflag_full($inbox, $email_number, "\\Seen");
                    //imap_clearflag_full($inbox, $uid, "\\Seen", ST_UID);            
                }
            } //end of for loop
                update_option('wcrm_last_email_cron',$wcrm_last_email_cron);
        } //end of if statement
        
        /* close the connection */
        imap_close($inbox);
        $result = ob_get_clean();
        if(GET_Request('debug')){
            echo $result;
            die();
        }

        return $has_new_inbox;

    }


function wcrm_emails_to_task($limit = 100,$wcrm_last_email_cron = null){
        ob_start();
        global $wpdb;

        $tasks_class = new wcrmTasks;

        $settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
        if(!is_array($settings)) $settings = [];

        if(intval(gArrayItem($settings,'autocreate_task')) == 0) die();

        $default_service_type   = get_option('wcrm-default_service_type');
        $service_type           = get_post($default_service_type);
        $service_type_name      = '';
        if($service_type){
            $service_type_name = $service_type->post_name;
        }

        $imap_host = '{'.gArrayItem($settings,'autocreate_task-host').'/imap/'.gArrayItem($settings,'autocreate_task-encryption').'}INBOX';
        echo 'connecting...to '.$imap_host.'<br>';
        $inbox = imap_open($imap_host,gArrayItem($settings,'autocreate_task-username'),gArrayItem($settings,'autocreate_task-password'),0, 1, ['DISABLE_AUTHENTICATOR' => 'GSSAPI']) or die('Cannot connect to domain: ' . imap_last_error());

        $status = imap_status($inbox, $imap_host, SA_MESSAGES);
        echo "Messages: " . $status->messages.'<br>';

        imap_ping($inbox);
        imap_reopen($inbox, $imap_host);

        imap_check($inbox);     
        $emails = imap_search($inbox,'UNSEEN');
        echo 'connected.';

        //echo print_r_pre($emails);
        
        /* if emails are returned, cycle through each… */
        if($emails) {
            $output = "";
            /* put the newest emails on top */
            rsort($emails);
            
            //echo "Number of email:".imap_num_msg($inbox);
            
            /* for every email… */
            $ctr = 1;
            
            $ctr1 = 0;
            foreach($emails as $index  => $email_number){
            
                    $overview   = imap_fetch_overview($inbox,$email_number,0);
                    
                    $header     = imap_headerinfo($inbox, $email_number);
                    $emailDate  = date("Y-m-d H:i:s", $header->udate);
                    $message    = imap_fetchbody($inbox,$email_number,2,FT_PEEK);


                    $header = imap_headerinfo($inbox, $email_number);

                    $ccList = [];

                    if (!empty($header->cc)) {
                        foreach ($header->cc as $cc) {
                            $mailbox = $cc->mailbox ?? '';
                            $host    = $cc->host ?? '';
                            $email   = $mailbox && $host ? $mailbox . '@' . $host : '';

                            $name = '';
                            if (!empty($cc->personal)) {
                                $decoded = imap_mime_header_decode($cc->personal);
                                foreach ($decoded as $part) {
                                    $name .= $part->text;
                                }
                            }

                            $ccList[] = [
                                'name'  => trim($name),
                                'email' => $email
                            ];
                        }
                    }

                    // Extract raw values
                    $mailbox = $header->from[0]->mailbox; // e.g. "birgitte.vagenes"
                    $host    = $header->from[0]->host;    // e.g. "sintef.no"
                    $sender_email = $mailbox . '@' . $host;    // full email

                    // Decode name properly (handles =?utf-8?, =?iso-8859-1?, etc.)
                    $nameParts = imap_mime_header_decode($header->from[0]->personal);
                    $sender_name = '';
                    foreach ($nameParts as $part) {
                        $sender_name .= $part->text;
                    }       

                    $structure  = imap_fetchstructure($inbox, $email_number);

                    $flattenedParts = wcrm_flattenParts($structure->parts);

                    $header = imap_fetchheader($inbox,$email_number);
                    $header_lines = explode("\n",$header);
                    $reply_to_message_id = '';
                    foreach($header_lines as $line){
                        if(strpos($line,'In-Reply-To:') !== false){
                            $tmp1 = str_replace("<","",str_replace(">","",$line));
                            $tmp2 = explode("@",$tmp1);
                            $reply_to_message_id = trim(str_replace("In-Reply-To: ","",$tmp2[0]));
                            break;
                        }
                    }

                    $rawHeader = imap_fetchheader($inbox, $email_number);

                    if (preg_match('/^To:\s(.+)$/mi', $rawHeader, $matches)) {
                        $toHeader = trim($matches[1]);
                    }
                    $addresses = imap_rfc822_parse_adrlist($toHeader, '');
                    $toList = [];

                    foreach ($addresses as $addr) {
                        $email = ($addr->mailbox && $addr->host) ? $addr->mailbox . '@' . $addr->host : '';
                        $name = '';
                        if (!empty($addr->personal)) {
                            $decoded = imap_mime_header_decode($addr->personal);
                            foreach ($decoded as $part) {
                                $name .= $part->text;
                            }
                        }
                        $toList[] = [
                            'name'  => trim($name),
                            'email' => $email,
                        ];
                    }


                    if (!empty($header->to)) {
                        foreach ($header->to as $to) {
                            $mailbox = $to->mailbox ?? '';
                            $host    = $to->host ?? '';
                            $email   = $mailbox && $host ? $mailbox . '@' . $host : '';

                            $name = '';
                            if (!empty($to->personal)) {
                                $decoded = imap_mime_header_decode($to->personal);
                                foreach ($decoded as $part) {
                                    $name .= $part->text;
                                }
                            }

                            $toList[] = [
                                'name'  => trim($name),
                                'email' => $email
                            ];
                        }
                    }

                    $subject        = $overview[0]->subject;
                    $datereceived   = $overview[0]->date;
                    $from           = $overview[0]->from;
                    $receiver       = $overview[0]->to;
                    
                    $decoded = imap_mime_header_decode($subject);
                    $finalSubject = '';
                    foreach ($decoded as $part) {
                        $finalSubject .= $part->text;
                    }                           
                    $subject = $finalSubject;
                    if(strpos($from,"<") !== false){
                        $from_arr = explode("<",$from);
                        $from_name = trim($from_arr[0]);
                        list($from,$extra) = explode(">",$from_arr[1]);
                    }
        
                    if(strpos($receiver,"<") !== false){
                        $ticket_email_arr = explode("<",$receiver);
                        list($receiver,$extra) = explode(">",$ticket_email_arr[1]);
                    }
            
                    $subject = str_replace('=?utf-8?Q?','',$subject);
                    
                    $attachments    = array();
                    $attachments_fn = array();
                                            
                    $messages = array();

                    echo 'subject:'.$subject.'|'.$sender_email.'<br>';

                    $task_id = 0;
                    $task_num = '';
                    /*
                    if($reply_to_message_id != ''){
                        $data = $tasks_class->get_activity(['message_id' => $reply_to_message_id]);                     
                        $task_id = intval(gArrayItem($data,'task_id'));
                    }
                    */

                    //echo 'reply_to_message_id:'.$reply_to_message_id.'<br>';

                    if($task_id == 0){
                        if(strpos($subject,'[CASE ID:') !== false){
                            list($extra, $tmp1) = explode("[CASE ID:",trim($subject));
                            $tmp2 = explode("]",$tmp1);
                            $task_num = intval(gArrayItem($tmp2,0));
                        }elseif(strpos($subject,'[CASE #') !== false){
                            list($extra, $tmp1) = explode("[CASE #",trim($subject));
                            $tmp2 = explode("]",$tmp1);
                            $task_num = intval(gArrayItem($tmp2,0));
                        }
                        
                    }

                    echo 'task_num:'.$task_num.'<br>';
                    
                    
                    foreach($flattenedParts as $partNumber => $part) {
                    
                        switch($part->type) {
                            
                            case 0:
                                // the HTML or plain text part of the email
                                $message1 = wcrm_getPart($inbox, $email_number, $partNumber, $part->encoding);
                                
                                array_push($messages,$message1);
                                
                                // now do something with the message, e.g. render it
                            break;
                        
                            case 1:
                                // multi-part headers, can ignore
                        
                            break;
                            case 2:
                                // attached message headers, can ignore
                            break;
                        
                            case 3: // application
                            case 4: // audio
                            case 5: // image
                            case 6: // video
                            case 7: // other


                                $filename = wcrm_getFilenameFromPart($part);
                                if($filename) {
                                    // it's an attachment
                                    $attachment = wcrm_getPart($inbox, $email_number, $partNumber, $part->encoding);
                                    // now do something with the attachment, e.g. save it somewhere
                                    $output.= '<div >Attachment: '.$filename.'</div>';
                                    
                                    if($part->subtype == 'PNG') $ext = '.png';
                                    elseif($part->subtype == 'PNG') $ext = '.png';
                                    elseif($part->subtype == 'GIF') $ext = '.gif';
                                    else $ext = '.jpg';
                                    
                                    
                                    if(strpos($filename,'?UTF-8?') !== false){
                                        $filename = 'attachment_'.count($attachments_fn).$ext;  
                                    }
                                    
                                    array_push($attachments_fn, $filename);
                                    array_push($attachments,array('filename' => $filename, 'content' => $attachment));
                                }else {
                                    // don't know what it is
                                }
                            break;
                        
                        }
                        
                    }
                    
                    if(count($messages) > 1){
                        $message    = $messages[count($messages)-1];
                        $format     = 1;
                    }else{
                        $format     = 0;
                        $message    = $messages[0]; 
                    }
                    
                    if(trim($message) == ''){
                        $message    = imap_fetchbody($inbox,$email_number,1,FT_PEEK);
                        $format     = 0;
                    }
                    

                    if($task_num != '' ){
                        echo 'task_num= '.$task_num.'<br>';
                        $task = $tasks_class->get_task_by_num($task_num);
                        if(gArrayItem($task,'ID') > 0){
                            $task_id = gArrayItem($task,'ID');

                            $r = $wpdb->get_row("SELECT * FROM wcrm_tasks_activities WHERE task_id = ".$task_id." AND message_id = '".$uid."' ");
                                if(count($r)  == 0){

                                $tasks_class->update_task_status($task_id,'customer-replied');                    
                                $tasks_class->mark_unread($task_id);

                                update_post_meta($task_id,'is_read',0);

                                $activity_data = [];
                                $activity_data['task_id']       = $task_id;
                                $activity_data['action']        = 'customer_comment';   
                                $activity_data['details']       = $message;
                                $activity_data['message_id']    = $uid;
                                $tasks_class->save_task_activity($activity_data);


                                if(count($admin_ids) == 0 && gArrayItem($task,'admin_id') > 0) $admin_ids[] = $task['admin_id'];
                                foreach($admin_ids as $admin_id){
                                    $admin =  get_user_by('ID',$admin_id);
                                    echo print_r_pre($admin);
                                    if($admin != null){
                                        wcrm_send_email('admin_task_customer_replied',['receiver_email' => $admin->user_email, 'admin' => $admin, 'customer' => $customer, 'task' => $task, 'message' => $message]);    
                                    }
                                }
                            }
                        }

                    }else{

                        $from = strtolower($from);

                        echo 'subject='.$subject.'<br>';
                        $user_id = $tasks_class->get_or_create_user($from);
                        $firstname = '';
                        $lastname = '';

                        $post_data = array(
                            //'post_title'    => $subject,
                            'post_type'     => WCRM_INBOX_POST_TYPE,
                            'post_title'    => wcrm_clean_email_content($subject),
                            'post_content'  => wcrm_clean_email_content($message),
                            'post_status'   => 'pending', // 'draft', 'pending', or 'private' are also options
                            'post_date'     => $emailDate,     // <- set received date
                            //'post_date_gmt'   => get_gmt_from_date($emailDate), 
                        );
                        //echo print_r_pre($post_data);
                        $inbox_id = wp_insert_post($post_data,true);

                        if (!is_wp_error($inbox_id)) {

                            echo 'inbox_id='.$inbox_id."<br>";

                            echo 'toList='.printr_r_pre($toList);

                            update_post_meta($inbox_id,'sender_email',$sender_email);
                            if(count($toList) > 0) update_post_meta($inbox_id,'to_list',$toList);
                            if(count($ccList) > 0) update_post_meta($inbox_id,'cc_list',$ccList);
                            update_post_meta($inbox_id,'read_status','read');
                            update_post_meta($inbox_id,'sender_name',$sender_name);
                            update_post_meta($inbox_id,'source','email');
                            update_post_meta($inbox_id,'source_email_id',$uid);
                            
                            list($firstname,$lastname) = explode(" ",$sender_name);

                        }else{
                            echo 'content = '.strlen($post_data['post_content']).'<br>';

                            $error_codes = $inbox_id->get_error_codes();
                            $error_messages = $inbox_id->get_error_messages();
                            echo "Failed to insert post:<br>";
                            foreach ( $error_messages as $msg ) {
                                echo "- " . esc_html($msg) . "<br>";
                            }                           
                        }


                        if ( ! empty( $wpdb->last_error ) ) {
                            echo "Database error: " . esc_html( $wpdb->last_error );
                        }else{
                            $default_service_type = get_option('wcrm-default_service_type');
                            if($default_service_type > 0){
                                $service_type = get_post($default_service_type);
                                $duration = intval(get_post_meta($default_service_type,'completion_duration',true));
                                $_POST['service_type'] = $service_type->post_name;

                            }

                            $_POST['user_id']           = $user_id;
                            $_POST['firstname']         = $firstname;
                            $_POSt['lastname']          = $lastname;
                            $_POST['email']             = $sender_email; 
                            $_POST['created_from']      = 'inbox-'.$inbox_id;
                            $_POST['subject']           = $subject;
                            $_POST['task_type']         = 'single';
                            $_POST['start_date']        = date("Y-m-d",strtotime("+".$duration." days"));
                            $_POST['start_time_hr']     = '00';
                            $_POST['start_time_min']    = '00';
                            $_POST['comment']           = $message;

                            $return = $tasks_class->save_task(true);
                            echo print_r_pre($return);
                        }              
                        echo "<hr>";
                    }
                    
                
            } //end of for loop
        } //end of if statement
        
        /* close the connection */
        imap_close($inbox);
        $result = ob_get_clean();
        if(GET_Request('debug')){
            echo $result;
        }

    }

function wcrm_list_sort_header($url = '', $title = '', $var = '', $default = 0)
{
    $sortby  = GET_Request('sortby');
    $sortpos = GET_Request('sortpos');

    if ($sortpos == '') {
        $sortpos = 'desc';
    }

    $isActive = ($sortby == $var || ($sortby == '' && $default == 1));

    // Determine next sort direction
    $nextSort = ($isActive && $sortpos == 'desc') ? 'asc' : 'desc';

    // Build URL
    $sep = (strpos($url, '?') !== false) ? '&' : '?';
    $url .= $sep . 'sortby=' . $var . '&sortpos=' . $nextSort;

    // Determine arrow (only if active)
    $arrow = '';
    if ($isActive) {
        if ($sortpos == 'desc') {
            $arrow = ' <i class="fa fa-caret-down"></i>';
        } else {
            $arrow = ' <i class="fa fa-caret-up"></i>';
        }
    }

    ?>
    <a href="<?php echo $url; ?>" class="sortlink <?php echo $isActive ? 'active' : ''; ?>">
        <?php echo $title . $arrow; ?>
    </a>
    <?php
}

function wcrm_get_task_action_links($task){
    $task_id = gArrayItem($task,'ID'); 
     $active_date = wcrm_get_task_active_date($task);
    $task_number = wcrm_get_task_number($task,$active_date);
    ob_start(); 
    ?>
    <div class="dropdown">
        <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item" href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" >Details</a>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateTaskDetailsModal<?php echo $task['ID']?>"  >Edit Details</a>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateTaskDescriptionModal<?php echo $task['ID']?>" >Edit Description</a>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateCustomerModal<?php echo $task['ID']?>" >Edit Customer</a>
            <a class="dropdown-item btnMarkTaskUnread" data-task_id="<?php echo $task_id ?>" href="#"  <?php echo ($task['is_read'] == 0) ? 'style="display:none"' : '' ?>  >Mark Unread</a>
            <hr class="mb-1 mt-1">
            <?php if(gArrayItem($task,'status') == 'archived'){
                ?>
                <a class="dropdown-item btnRestoreTask" data-task_id="<?php echo $task_id ?>" href="#"  >Restore</a>
                <a class="dropdown-item btnForceDeleteTask" data-task_id="<?php echo $task_id ?>" href="#"  >Delete Permanently</a>
                <?php
            }else{
                ?>
            <a class="dropdown-item btnArchiveTask" data-task_id="<?php echo $task_id ?>" href="#"  >Archive</a>
                <?php
            }
            ?>
        </div>
    </div>     
    <?php
    return ob_get_clean();
}

function wcrm_update_task_service_types(){
    global $wpdb;

    $services_class = new wcrmServices;
    $data = $services_class->get_services_types();
    $services_types = gArrayItem($data,'services_types');
    //echo print_r_pre($services_types);

    $tasks = $wpdb->get_results("SELECT * FROM wcrm_tasks WHERE service_type != '' ",ARRAY_A);
    //echo print_r_pre($tasks);
    echo '<table><tr><th>ID</th><th>Service Type</th><th>ServiceType ID</th></tr>';
    foreach($tasks as $task){

        echo '<tr>';
        echo '<td>'.gArrayItem($task,'ID').'</td>';
        echo '<td>'.gArrayItem($task,'service_type').'</td>';
        foreach($services_types as $service_type){
            if(gArrayItem($service_type,'post_name') == gArrayItem($task,'service_type')){

                echo '<td>'.gArrayItem($service_type,"ID").'- '.gArrayItem($service_type,"post_title").'</td>';
                $wpdb->update('wcrm_tasks',['service_type_id' => gArrayItem($service_type,'ID')],['ID' => $task['ID']]);

            }
        }
        echo '</tr>';

    }
    echo '</table>';
    die();

}

function wcrm_display_admin_fields($index = '',$admin_ids = []){
    if(!is_array($admin_ids)) $admin_ids = [];
     global $wcrm_admins;

    $logged_user = wp_get_current_user();
    $logged_user_id = $logged_user->ID;
    $loggeed_user_email = $logged_user->user_email;
    $loggeed_user_firstname = get_user_meta($logged_user_id, 'first_name',true);
    $loggeed_user_lasstname = get_user_meta($logged_user_id, 'last_name',true);

    $your_initials = wcrm_get_admin_initials($logged_user_id);
    $checked1 = ((is_array($admin_ids) && count($admin_ids) == 0) || in_array($logged_user_id,$admin_ids,true)) ? ' checked ' : "";
    foreach($wcrm_admins as $admin){
        foreach($admin_ids as $admin_id){
            if($logged_user_id == $admin_id)$checked1 = 'checked';
        }
    }
    ?>


    <?php 
    if(get_user_meta($logged_user_id,'task_assignable',true) == 1){
        ?>
        <div>
            <label  class="d-block" for="admin_field_<?php echo $index.'_'.$logged_user_id ?>">
                <input type="checkbox" name="admin_id[]" value="<?php echo $logged_user_id ?>" id="admin_field_<?php echo $index.'_'.$logged_user_id ?>" class="add_<?php echo $task_type ?>_task_admin_id"  data-initials="<?php echo $your_initials ?>" <?php echo $checked1  ?> >
                <span class="admin-initials admin-initials-<?php echo $logged_user_id ?>"><?php echo $your_initials ?></span> <?php echo 'You ('.$loggeed_user_email.')' ?>
            </label>
        </div>
        <?php 
    }
    foreach($wcrm_admins as $admin){
        $firstname = gArrayItem($admin,'firstname');
        $lastname = gArrayItem($admin,'lastname');
        if($logged_user_id != $admin['ID']){
            if(get_user_meta($admin['ID'],'task_assignable',true) == 1){
            $admin_initials = wcrm_get_admin_initials($admin['ID']);
            $checked2 = in_array($admin['ID'], $admin_ids,true) ? 'checked' : '';
                ?>
                <div>
                    <label  class="d-block" for="admin_field_<?php echo $index.'_'.$admin['ID'] ?>">
                        <input type="checkbox" name="admin_id[]" value="<?php echo $admin['ID'] ?>" id="admin_field_<?php echo $index.'_'.$admin['ID'] ?>" class="add_<?php echo $task_type ?>_task_admin_id"  data-initials="<?php echo $admin_initials ?>" <?php echo $checked2 ?> >
                        <span class="admin-initials admin-initials-<?php echo $admin['ID'] ?>"><?php echo $admin_initials ?></span> <?php echo $firstname .' '.$lastname.'('.gArrayItem($admin,'user_email').')' ?>
                    </label>
                </div>
                <?php
            }
        }
    }

}


function display_date_fields($task = [],$cols = 1,$suffix = ''){
    $start = gArrayItem($task,'start');
    $end = gArrayItem($task,'end');

    //echo print_r_pre($task);
    if($end == '0000-00-00 00:00:00') $end = $start;
    if($start != '0000-00-00 00:00:00' && $start != '' && $start != null){

        $task_start = new DateTime($start);
        $task_end   = new DateTime($end);

        $start_date = $task_start->format("Y-m-d");
        $start_hour = $task_start->format("H");
        $start_min  = $task_start->format("i");

        $end_date   = $task_end->format("Y-m-d");
        $end_hour   = $task_end->format("H");
        $end_min    = $task_end->format("i");


        $show_time  = (gArrayItem($task,'allday') == 1) ? 0 : 1;
        if($start_date == $end_date) $show_time = 1;

    }else{
        $start_date = '';
        $start_hour = '';
        $start_min = '';

        $end_date   = '';
        $end_hour   = 12;
        $end_min    = '';
        $show_time  = 0;
    }

    ?>
    <div class="form-group date_type_single">
        <div>Schedule Date</div>
        <div class="row mb-2 mt-2">
            <div class="col-md-<?php echo ($cols == 1) ? '3' : '4' ?>">
                <label>Start Date</label>
            </div>
            <div class="col-md-<?php echo ($cols == 1) ? '9' : '8' ?>">
                <div>
                    <div class="field-with-icon float-left w-auto d-inline mr-1">
                        <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date" id="start_date_<?php echo $suffix ?>" data-suffix="<?php echo $suffix ?>" value="<?php echo wcrm_date_format($start_date) ?>" class="form-control form-control-sm create_task_datepicker datefield_<?php echo $suffix ?>" type="text" style="width:130px"  >
                    </div>
                    <div class="float-left mr-3 task_end_wrap task_time_wrap2"   <?php echo ($show_time == 1 ) ? '' : 'style="display:none"' ?> >
                        <div class="timepicker2">
                            <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                            <select name="start_time_hr" class="form-control form-control-sm" >
                                <?php 
                                for($i = 0; $i < 24; $i++){
                                    $hr = ($i < 10) ? '0'.$i : $i;
                                    echo '<option value="'.$hr.'" ';
                                    if($hr == $start_hour) echo ' selected ';
                                    echo ' >';
                                    echo $hr;
                                    echo '</option>';
                                }
                                ?>
                            </select>
                            <span>:</span>
                            <select name="start_time_min" class="form-control form-control-sm" >
                                <?php 
                                for($i = 0; $i < 60; $i++){
                                    $min = ($i < 10) ? $min = '0'.$i : $i;
                                    echo '<option value="'.$min.'" ';
                                    if($min == $start_min) echo ' selected ';
                                    echo ' >'.$min.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-<?php echo ($cols == 1) ? '3' : '4' ?>">
                <label>End Date</label>
            </div>
            <div class="col-md-<?php echo ($cols == 1) ? '9' : '8' ?>">
                <div>
                    <div class="field-with-icon float-left w-auto d-inline mr-1">
                        <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="end_date" id="end_date_<?php echo $suffix ?>" data-suffix="<?php echo $suffix ?>" value="<?php echo wcrm_date_format($end_date) ?>" class="form-control form-control-sm create_task_datepicker datefield_<?php echo $suffix ?>" type="text" style="width:130px"  >
                    </div>
                    <div class="float-left mr-3 task_end_wrap task_time_wrap2"  <?php echo ($show_time == 1 ) ? '' : 'style="display:none"' ?>>
                        <div class="timepicker2">
                            <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                             <select name="end_time_hr" class="form-control form-control-sm" >
                                <?php 
                                for($i = 0; $i < 24; $i++){
                                    $hr = ($i < 10) ? '0'.$i : $i;
                                    echo '<option value="'.$hr.'" ';
                                    if($hr == $end_hour) echo ' selected ';
                                    echo ' >';
                                    echo $hr;
                                    echo '</option>';
                                }
                                ?>
                            </select>
                            <span>:</span>
                            <select name="end_time_min" class="form-control form-control-sm" >
                                <?php 
                                for($i = 0; $i < 60; $i++){
                                    $min = ($i < 10) ? $min = '0'.$i : $i;
                                    echo '<option value="'.$min.'" ';
                                    if($min == $end_min) echo ' selected ';
                                    echo ' >'.$min.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div style="clear: both;"></div>
                </div>
            </div>
        </div>
        <div class="row "  >
            <div class="col-md-<?php echo ($cols == 1) ? '3' : '4' ?>">
                <label class="task_time_wrap" <?php echo ($show_time == 1 ) ? '' : 'style="display:none"' ?>>All Day </label>
            </div>
            <div class="col-md-<?php echo ($cols == 1) ? '9' : '8' ?>">
                <div class="task_time_wrap" <?php echo ($show_time == 1 ) ? '' : 'style="display:none"' ?>>
                <input type="checkbox" name="allday_single" class="chkAllDay" value="1" <?php echo (gArrayItem($task,'allday') == 1 ) ? 'checked' : '' ?>   > <label></label> </div>
                <div class=""><a class="btn btn-plain btn-sm btnClearDateFields" data-suffix="<?php echo $suffix ?>">Clear Dates</a></div>
            </div>
        </div>
    </div>


    <div class="row date_type_recurring" style="display:none">
        <div class="col-12">
            <div class="form-group date_type_recurring">
                <div class="float-left mr-4 recurring_task">
                    <div class="form-group">
                        <label>Recur Every</label>
                        <select name="recur_every" class="form-control form-control-sm w-auto">
                            <option value="every_day">Every Day</option>
                            <option value="every_week">Every Week</option>
                            <option value="every_month">Every Month</option>
                            <option value="every_year">Every Year</option>
                        </select>
                    </div>
                </div>
                <div class="float-left mr-4 recurring_task">
                    <div class="form-group recur_every_week" style="display:none">
                        <label>Every</label>
                        <select name="recur_every_dayofweek" class="form-control form-control-sm w-auto">
                            <option value="0">Sunday</option>
                            <option value="1">Monday</option>
                            <option value="2">Tuesday</option>
                            <option value="3">Wednesday</option>
                            <option value="4">Thursday</option>
                            <option value="5">Friday</option>
                            <option value="6">Saturday</option>
                        </select>
                    </div>
                    <div class="form-group recur_every_month" style="display:none">
                        <label>Every</label>
                        <?php /*
                        <input name="recur_every_dateofyear" class="form-control form-control-sm dayofmonthpicker" type="text"  >
                        */ ?>
                        <div>
                            <select name="recur_every_month1" class="form-control form-control-sm w-auto d-inline mr-2">
                                <option value="1st">1st</option>
                                <option value="2nd">2nd</option>
                                <option value="3rd">3rd</option>
                                <option value="4th">4th</option>
                            </select>
                            <select name="recur_every_month2" class="form-control form-control-sm w-auto d-inline">
                                <option value="Sunday">Sunday</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group recur_every_year" style="display:none">
                        <label>Every</label>
                        <div class="field-with-icon">
                            <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="recur_every_dayofyear" class="form-control form-control-sm datepicker" type="text" style="width:150px"   >
                        </div>
                    </div>
                </div>
            </div>
            <div style="clear:both"></div>
            <div class="mb-3">
                <div class="d-inline float-left mr-3">
                    <label>All day task?  </label> <input type="checkbox" name="allday_recurring" class="chkAllDay_R" value="1" class="ml-1" >
                    <div class="form-group">
                        
                    </div>
                </div>
                <div class="float-left mr-3 recur_task_time_wrap2" style="display:inline;">
                    <label>Time Start</label>
                    <div class="timepicker2">
                        <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                        <select name="recur_start_time_hr" class="form-control form-control-sm" >
                            <?php 
                            for($i = 0; $i < 24; $i++){
                                $hr = ($i < 10) ? '0'.$i : $i;
                                echo '<option value="'.$hr.'" ';
                                if($hr == 8) echo ' selected ';
                                echo ' >';
                                echo $hr;
                                echo '</option>';
                            }
                            ?>
                        </select>
                        <span>:</span>
                        <select name="recur_start_time_min" class="form-control form-control-sm" >
                            <?php 
                            for($i = 0; $i < 60; $i++){
                                $min = ($i < 10) ? $min = '0'.$i : $i;
                                echo '<option value="'.$min.'" >'.$min.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="float-left mr-3 recur_task_time_wrap2" style="display:inline;">
                    <label>Time End</label>
                    <div class="timepicker2">
                        <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                        <select name="recur_end_time_hr" class="form-control form-control-sm" >
                            <?php 
                            for($i = 0; $i < 24; $i++){
                                $hr = ($i < 10) ? '0'.$i : $i;
                                echo '<option value="'.$hr.'" ';
                                if($hr == 16) echo ' selected ';
                                echo ' >';
                                echo $hr;
                                echo '</option>';
                            }
                            ?>
                        </select>
                        <span>:</span>
                        <select name="recur_end_time_min" class="form-control form-control-sm" >
                            <?php 
                            for($i = 0; $i < 60; $i++){
                                $min = ($i < 10) ? $min = '0'.$i : $i;
                                echo '<option value="'.$min.'" >'.$min.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div style="clear: both;"></div>
            </div>
        </div>
    </div>
    <script>
        
        $(document).ready(function (){
            $('.chkAllDay').click(function (){
                if($(this).is(":checked")){
                    $('.task_time_wrap2').hide();
                }else{
                    $('.task_time_wrap2').show();
                }
            });
        });

    </script>

    <?php

}

function display_send_email_to_customer($task = []){
    $logged_user_level = wcrm_get_logged_user_level();

    $customer_id = gArrayItem($task,'user_id');
    if($customer_id > 0){
        $users_class = new wcrmUsers;
        $user = $users_class->get_user($customer_id);
       
        $reply_to_emails = json_decode(gArrayItem($task,'reply_to_emails'),true);
        if(!is_array($reply_to_emails))$reply_to_emails = [];

        $cc_emails = json_decode(gArrayItem($task,'cc_emails'),true);
        if(!is_array($cc_emails))$cc_emails = [];

        if(is_array($reply_to_emails) && count($reply_to_emails) > 0){
            $reply_to_emails   = wcrm_removeEmails($reply_to_emails,gArrayItem($user,'user_email'));
            if(is_array($cc_emails) && count($cc_emails) > 0){
                $cc_emails   = wcrm_removeEmails($cc_emails,$reply_to_emails);
                $cc_emails = array_merge($cc_emails,$reply_to_emails);
            }
        }

        ?>
        <?php if($logged_user_level != 'contact'){ ?>
            <p><input type="checkbox" name="send_email" value="1" checked > Send Email to Customer (<?php echo gArrayItem($user,'user_email') ?>)</p>
            <?php if(!is_array($cc_emails))$cc_emails = []; ?>

            <p><input type="checkbox" name="send_cc_email" value="1" > Send CC to <input type="text" name="cc_emails" class="form-control form-control-sm d-inline " style="width:calc(100% - 100px);font-size:12px" value="<?php echo implode(", ",$cc_emails) ?>" ></p>
            <?php
        }
    }
}

    function display_send_email_to_assignee($task = []){
        global $wcrm_admins;
        $logged_user_level = wcrm_get_logged_user_level();

        if($logged_user_level != 'contact'){
            $cc_emails = [];
            $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);
            if(!is_array($admin_ids)) $admin_ids = [];
            if(count($admin_ids) == 0) array_push($admin_ids, gArrayItem($task,'admin_id'));

            foreach($admin_ids as $admin_id){
                $found = false;
                foreach($wcrm_admins as $wcrm_admin){
                    if(gArrayItem($wcrm_admin,'ID') == $admin_id){
                        $admin = $wcrm_admin;
                        $found = true;
                    }
                }                                                
                if($found){
                    ?>
                    <p><input type="checkbox" name="send_assignee_email[]" value="<?php echo $admin_id ?>"  > Send Email to Assignee (<?php echo gArrayItem($admin,'user_email') ?>)</p>
                    <?php
                }
            }
            ?>
            <p><input type="checkbox" name="send_cc_email" value="1" > Send CC to <input type="text" name="cc_emails" class="form-control form-control-sm d-inline " style="width:calc(100% - 100px);font-size:12px" value="<?php echo implode(", ",$cc_emails) ?>" ></p>
            <?php 
        }

    }
