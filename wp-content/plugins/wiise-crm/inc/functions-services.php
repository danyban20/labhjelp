<?php

function wcrm_get_service_activity_template_data($activity, $service = []){
    global $wpdb, $service_history;
    if(!is_array($service_history)) $service_history = [];
    $data = [];

    //echo print_r_pre($activity);

    $data['ID']             = $activity['ID'];
    $data['icon']          = '<img src="'.wcrm_plugins_url().'admin/images/icon/actions/customer-comment.svg" >';
    $data['date']           = wcrm_date_format($activity['dateadded']);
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
            $firstname  = gArrayItem($service,'customer_firstname');
            $lastname   = gArrayItem($service,'customer_lastname');
        }

        if(gArrayItem($service,'created_from') == 'email' || strpos(gArrayItem($service,'created_from'),'inbox-') !== false){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/added-by-mail.svg" >';
            $data['title']      = 'Task received by mail from '.$firstname;
            $data['title_3']    = 'Task received';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/task_created.svg" >';
            $data['title']      = 'Task created via admin by '.$firstname;
            $data['title_3']    = 'Task created';
        }

        $teaser             = '<b>Subject:</b><br>'.gArrayItem($service,'subject');
        $details_html       = '<b>Subject:</b><br>'.gArrayItem($service,'subject').'<br><br><b>Message:</b><br>'.nl2br(gArrayItem($service,'message'));

    }elseif($activity['action'] == 'updated'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details_html       = trim($activity['details']);
        $data['title']      = 'Task updated by '.$firstname;
        $data['title_3']    = 'Task updated';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/user-note.svg" >';
    }elseif($activity['action'] == 'customer_comment'){
        $firstname  = gArrayItem($service,'customer_firstname');
        $lastname   = gArrayItem($service,'customer_lastname');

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

        $teaser             = wcrm_get_service_teaser_text($details_html);

        $data['title']      = 'Comment by customer';
        $data['title_3']    = 'Comment by customer';
    }elseif($activity['action'] == 'admin_comment'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $teaser             = wcrm_get_service_teaser_text(gArrayItem($activity,'details'));
        $details_html       = nl2br($activity['details']);

        $data['title']      = 'Comment by '.$firstname;
        $data['title_3']    = 'Comment by '.$firstname;

        if(gArrayItem($activity,'email_sent')){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/customer-comment-2.svg" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/user-note.svg" >';
        }
    }elseif($activity['action'] == 'inspection_date_suggested'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';


        $details            = json_decode(gArrayItem($activity,'details'),true);
        $inspection_dates   = gArrayItem($details,'inspection_dates');
        $comments           = gArrayItem($details,'comments');
        $tasks              = gArrayItem($details,'tasks');
        
        if(!is_array($inspection_dates))    $inspection_dates = [];
        if(!is_array($tasks))               $tasks = [];

        $teaser             = wcrm_get_service_inspection_dates_table($inspection_dates).wcrm_get_service_teaser_text($comments);
        $details_html       = wcrm_get_service_inspection_dates_table($inspection_dates).wcrm_get_service_inspection_dates_tasks($tasks).wcrm_get_service_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/suggest_inspection_date.svg" >';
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
        $tasks              = gArrayItem($details,'tasks');

        if(!is_array($inspection_dates))    $inspection_dates = [];
        if(!is_array($tasks))               $tasks = [];

        $teaser             = wcrm_get_service_inspection_dates_table($inspection_dates).wcrm_get_service_teaser_text($comments);
        $details_html       = wcrm_get_service_inspection_dates_table($inspection_dates).wcrm_get_service_inspection_dates_tasks($tasks).wcrm_get_service_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/add_inspection_date.svg" >';
        $data['title']      = 'Inspection date added by '.$firstname;
        $data['title_3']    = 'Inspection date added';
    }elseif($activity['action'] == 'inspection_date_replied'){
        $firstname  = gArrayItem($service,'customer_firstname');
        $lastname   = gArrayItem($service,'customer_lastname');

        $details_html   = '';
        $details        = json_decode(gArrayItem($activity,'details'),true);
        $comments       = gArrayItem($details,'comments');
        $dates          = gArrayItem($details,'a_data');
        if(!is_array($dates)) $dates = [];

        $teaser             = wcrm_get_service_inspection_dates_table($dates,['show_status' => 1]).wcrm_get_service_teaser_text($comments);
        $details_html       = wcrm_get_service_inspection_dates_table($dates,['show_status' => 1]).wcrm_get_service_comment($comments);

        $has_declined = false;
        foreach($dates as $date){
            if(gArrayItem($date,'status') == 'decline') $has_declined = true;
        }

        if($has_declined){
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/declined_inspection_date.svg" >';
        }else{
            $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/approved_inspection_date.svg" >';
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

        $teaser             = wcrm_get_service_inspection_dates_table([$date]).wcrm_get_service_teaser_text($comments);
        $details_html       = wcrm_get_service_inspection_dates_table([$date]).wcrm_get_service_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/approve_inspection_date.svg" >';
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
        $tasks          = gArrayItem($details,'tasks');
        $report_file    = gArrayItem($details,'report_file');

        $details_html   = wcrm_get_service_inspection_dates_table([$date]);
        $teaser         = $details_html;

        if(is_array($tasks) && count($tasks) > 0){
            $details_html   .= wcrm_get_service_inspection_tasks_table($tasks);
        }

        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);


        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/inspection_completed.svg" >';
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

        $teaser             = wcrm_get_service_inspection_dates_table([$date]).wcrm_get_service_teaser_text($comments);
        $details_html       = wcrm_get_service_inspection_dates_table([$date]).wcrm_get_service_comment($comments);

        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/declined_inspection_date.svg" >';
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

        $details_html   = '<b>Old Date:</b>'.wcrm_get_service_inspection_dates_table([$old_date]).'<br><b>New Date:</b>'.wcrm_get_service_inspection_dates_table([$new_date]);
        $teaser         = wcrm_get_service_inspection_dates_table([$new_date]);

        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);


        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/add_inspection_date.svg" >';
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
            $teaser        = '<b>Report File:</b><a href="'.$report_file.'" target="_blank" >'.$icon.'</a>';
        }

        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);

        $data['title']      = 'Uploaded Report by '.$firstname;
        $data['title_3']    = 'Uploaded report';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/user-note.svg" >';
    }elseif($activity['action'] == 'products_requested' || $activity['action'] == 'products_added'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $prods      = $wpdb->get_results("SELECT * FROM wcrm_services_products WHERE activity_id = ".$activity['ID'],ARRAY_A);

        $teaser         = '';
        $details_html   = '';
        //echo print_r_pre($activity);
        if(is_array($prods) && count($prods) > 0){
            $activity['products'] = $prods;
            $service['activity_data'] = $activity;
            $details_html  .= "<b>Products Requested:</b><br>".wcrm_get_service_product_request_table_2($activity); 
            $teaser         = wcrm_get_service_product_request_table_1($activity);  
        }
        
        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);

        $data['title']      = 'Products requested by '.$firstname;
        $data['title_3']    = 'Products requested';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/add_product_quote.svg" >';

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
            $firstname  = gArrayItem($service,'customer_firstname');
            $lastname   = gArrayItem($service,'customer_lastname');
        }


        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $prods      = $wpdb->get_results("SELECT * FROM wcrm_services_products WHERE activity_id = ".$activity['ID'],ARRAY_A);
        //echo print_r_pre($activity);
        if(is_array($prods) && count($prods) > 0){
            $activity['products'] = $prods;
            $service['activity_data'] = $activity;
            $details_html  .= "<b>Products Requested:</b><br>".wcrm_get_service_product_request_table_2($activity); 
            $teaser         = wcrm_get_service_product_request_table_1($activity);  
        }

        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);
        
        $data['title']      = 'Requested products approved by '.$firstname;
        $data['title_3']    = 'Products approved';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/product_quote_accepted.svg" >';
    }elseif($activity['action'] == 'product_request_declined'){
        $admin = get_user_by('ID',$activity['admin_id']);
        $firstname = get_user_meta($admin->ID,'first_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);

        
        $data['title']      = 'Requested products declined by '.$firstname;
        $data['title_3']    = 'Products declined';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/product_quote_decline.svg" >';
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
            $service['activity_data'] = $activity;
            $details_html  .= "<b>Products Added:</b><br>".wcrm_requested_products_table($service); 
            $teaser         = "<b>Products Added:</b>".wcrm_requested_products_table($service);  
        }
        
        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);

        $data['title']      = 'Products added by '.$firstname;
        $data['title_3']    = 'Products added';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/product_request_quote.svg" >';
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
        
        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);

        $data['title']      = 'Order created by '.$firstname;
        $data['title_3']    = 'Order created';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/user-note.svg" >';
    }elseif($activity['action'] == 'service_completed'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $comments   = gArrayItem($details,'comments');

        $teaser             .= wcrm_get_service_teaser_text($comments);
        $details_html       .= wcrm_get_service_comment($comments);

        $data['title']      = 'Service case completed by '.$firstname;
        $data['title_3']    = 'Case completed';
        $data['icon']       = '<img src="'.wcrm_plugins_url().'admin/images/icon/user-note.svg" >';
    }elseif($activity['action'] == 'updated_details'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);

        $service_type       = gArrayItem($details,'service_type');
        $status             = gArrayItem($details,'status');
        $admin_id           = gArrayItem($details,'admin_id');
        $subject            = gArrayItem($details,'subject');
        $date_to_complete   = gArrayItem($details,'date_to_complete');

        if(gArrayItem($service_type,'old') != gArrayItem($service_type,'new')){
            $details_html .= '<div>Update Service Type from "<b>'.wcrm_get_status_name_text($service_type['old']).'</b>" to "<b>'.wcrm_get_status_name_text($service_type['new']).'</b>"</div>';
            $teaser .= 'Updated Service Type';
        }
        if(gArrayItem($status,'old') != gArrayItem($status,'new')){
            $details_html .= '<div>Update Status from "<b>'.wcrm_get_status_name_text($status['old']).'</b>" to "<b>'.wcrm_get_status_name_text($status['new']).'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Status';
        }
        if(gArrayItem($admin_id,'old') != gArrayItem($admin_id,'new')){
            $users_class = new wcrmUsers;
            $old_admin = $users_class->get_user($admin_id['old']);
            $new_admin = $users_class->get_user($admin_id['new']);

            $details_html .= '<div>Updated Assignee from "<b>'.gArrayItem($old_admin,'firstname').' '.gArrayItem($old_admin,'lastname').'</b>" to "<b>'.gArrayItem($new_admin,'firstname').' '.gArrayItem($new_admin,'lastname').'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Assignee';
        }
        if(gArrayItem($subject,'old') != gArrayItem($subject,'new')){
            $details_html .= '<div>Updated Subject from "<b>'.wcrm_get_status_name_text($subject['old']).'</b>" to "<b>'.wcrm_get_status_name_text($subject['new']).'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Subject';
        }
        if(gArrayItem($date_to_complete,'old') != gArrayItem($date_to_complete,'new')){
            $details_html .= '<div>Updated Date to Complete from "<b>'.gArrayItem($date_to_complete,'old').'</b>" to "<b>'.gArrayItem($date_to_complete,'new').'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Date to Complete';
        }

        $data['title']          = 'Service details updated by '.$firstname;
        $data['title_3']        = 'Details updated';
        $data['icon']          = '<img src="'.wcrm_plugins_url().'admin/images/icon/user-note.svg" >';
        $data['show_activity'] = false;
    }elseif($activity['action'] == 'updated_service_type'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);
        $service_type   = gArrayItem($details,'service_type');

        if(gArrayItem($service_type,'old') != gArrayItem($service_type,'new')){
            $details_html .= '<div>Update Service Type from "<b>'.wcrm_get_status_name_text($service_type['old']).'</b>" to "<b>'.wcrm_get_status_name_text($service_type['new']).'</b>"</div>';
            $teaser .= 'Updated Service Type';
        }
        $data['title']          = 'Service type updated by '.$firstname;
        $data['title_3']        = 'Service type updated';
        $data['show_activity'] = false;
    }elseif($activity['action'] == 'updated_status'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $status     = gArrayItem($details,'status');

        if(gArrayItem($status,'old') != gArrayItem($status,'new')){
            $details_html .= '<div>Update Status from "<b>'.wcrm_get_status_name_text($status['old']).'</b>" to "<b>'.wcrm_get_status_name_text($status['new']).'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Status';
        }
        $data['title']          = 'Status updated by '.$firstname;
        $data['title_3']        = 'Status updated';
        $data['show_activity'] = false;
    }elseif($activity['action'] == 'updated_assignee'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $admin_id   = gArrayItem($details,'admin_id');

        if(gArrayItem($admin_id,'old') != gArrayItem($admin_id,'new')){
            $users_class = new wcrmUsers;
            $old_admin = $users_class->get_user($admin_id['old']);
            $new_admin = $users_class->get_user($admin_id['new']);

            $details_html .= '<div>Updated Assignee from "<b>'.gArrayItem($old_admin,'firstname').' '.gArrayItem($old_admin,'lastname').'</b>" to "<b>'.gArrayItem($new_admin,'firstname').' '.gArrayItem($new_admin,'lastname').'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Assignee';
        }
        $data['title']          = 'Service assignee updated by '.$firstname;
        $data['title_3']        = 'Assignee updated';
        $data['show_activity'] = false;
    }elseif($activity['action'] == 'updated_subject'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details    = json_decode($activity['details'],true);
        $subject    = gArrayItem($details,'subject');
        if(gArrayItem($subject,'old') != gArrayItem($subject,'new')){
            $details_html .= '<div>Updated Subject from "<b>'.wcrm_get_status_name_text($subject['old']).'</b>" to "<b>'.wcrm_get_status_name_text($subject['new']).'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Subject';
        }
        $data['title']          = 'Subject updated by '.$firstname;
        $data['title_3']        = 'Subject updated';
        $data['show_activity'] = false;
    }elseif($activity['action'] == 'updated_date_to_complete'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details            = json_decode($activity['details'],true);
        $date_to_complete   = gArrayItem($details,'date_to_complete');
        if(gArrayItem($date_to_complete,'old') != gArrayItem($date_to_complete,'new')){
            $details_html .= '<div>Updated Date to Complete from "<b>'.gArrayItem($date_to_complete,'old').'</b>" to "<b>'.gArrayItem($date_to_complete,'new').'</b>"</div>';
            $teaser .= ($teaser != '') ? ', ' : '';
            $teaser .= 'Updated Date to Complete';
        }

        $data['title']          = 'Date to complete updated by '.$firstname;
        $data['title_3']        = 'Date to complete updated';
        $data['show_activity'] = false;
    }elseif($activity['action'] == 'updated_service_description'){
        $admin      = get_user_by('ID',$activity['admin_id']);
        $firstname  = get_user_meta($admin->ID,'first_name',true);
        $lastname   = get_user_meta($admin->ID,'last_name',true);
        if($firstname == '') $firstname = 'Admin';

        $details        = json_decode($activity['details'],true);

        $service_type   = gArrayItem($details,'service_type');
        $status         = gArrayItem($details,'status');
        $admin_id       = gArrayItem($details,'admin_id');


        $teaser         = '';
        $details_html   = '';
        if(gArrayItem($details,'old') != gArrayItem($details,'new')){
            $details_html .= '<div class="mb-4"><b>Old Description:</b><br> '.$details['old'].'</div>';
            $details_html .= '<div><b>New Description:</b><br> '.$details['new'].'</div>';
            $teaser         = '<div><b>New Description:</b> '.substr(strip_tags($details['new']),0,100).'...</div>';
        }

        $data['title']      = 'Description updated by '.$firstname;
        $data['title_3']        = 'Description updated';
        $data['show_activity'] = false;
    }

    $data['firstname']  = $firstname;
    $data['lastname']   = $lastname;
    $data['teaser']     = $teaser;
    $data['details']    = $details_html;

    array_push($service_history,$data);

    //echo print_r_pre($data);
    return $data;
}


function wcrm_requested_products_table($service){

	global $wpdb;

	$return = '';

	//echo print_r_pre($service);

	$activity_data = gArrayItem($service,'activity_data');
	$details = json_decode(gArrayItem($activity_data,'details'),true);
	if(is_array($details)){

        $prods = [];
        $activity_id = gArrayItem($activity_data,'ID');
        if($activity_id > 0){
            $prods = $wpdb->get_results("SELECT * FROM wcrm_services_products WHERE activity_id = ".$activity_id,ARRAY_A);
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





function wcrm_update_service_to_be_completed_date($service_id = 0, $service_type = ''){
	global $wpdb;

	$post = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'service-type' AND post_name = '".$service_type."' ");

	if($post){		
		$duration = get_post_meta($post->ID,'completion_duration',true);
		if($duration > 0){
			$wpdb->update('wcrm_services',['date_to_complete' => date("Y-m-d",strtotime("+".$duration." Days"))],['ID' => $service_id]);
		}
	}
}

function wcrm_assign_service_data($data){
	global $wpdb;
    //echo print_r_pre($data);
    $service = [
        'ID'           	=> $data->ID,
        'subject' 		=> $data->post_title,
        'message'		=> $data->post_content,
        'description'  	=> $data->post_content,
        'dateadded'    	=> $data->post_date,
        'dateupdated' 	=> $data->post_modified,
        'service_priority' => $data->menu_order,
        'status'       	=> $data->post_status,
    ];

    //echo print_r_pre($service);

	$custom_fields = $wpdb->get_results("SELECT * FROM $wpdb->postmeta WHERE post_id = ".gArrayItem($service,'ID'), ARRAY_A);

	if(is_array($custom_fields) && count($custom_fields) > 0){
		foreach($custom_fields as $custom_field){
			$index = $custom_field['meta_key'];
			$value = $custom_field['meta_value'];
			if(!array_key_exists($index, $service)){
				$service[$index] = (is_array($value)) ? gArrayItem($value,0) : $value;
			}
		}
	}

	return $service;
}





function wcrm_assign_service_activity_data($data){
	global $wpdb;

    $activity = [
        'ID'           	=> $data->ID,
        'action'  		=> stripslashes($data->post_title),
        'details'     	=> stripslashes($data->post_content),
        'dateadded'    	=> $data->post_date,
        'dateupdated' 	=> $data->post_modified,
        'status'       	=> $data->post_status,
        'service_id'    => $data->post_parent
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


function wcrm_get_service_priority($service = []){

    if(gArrayItem($service,'service_priority') == 100) return 'critical';
    elseif(gArrayItem($service,'service_priority') == 75) return 'high';
    elseif(gArrayItem($service,'service_priority') == 50) return 'medium';
    else return 'normal';

}
function wcrm_get_service_number($service = []){

    if(gArrayItem($service,'service_num') != ''){
        return $service['service_num'];
    }else{
        $date = gArrayItem($service,'dateadded');
        return date("Ym",strtotime($date)).gArrayItem($service,'ID');
    }

}

function wcrm_update_service_number($service_id = 0){
    global $wpdb;
    $services_class = new wcrmServices;
    $service = $services_class->get_service($service_id);
    if(gArrayItem($service,'ID') > 0){
        $wpdb->update("wcrm_services",['service_num' => date("Ym",strtotime($service['dateadded'])).$service_id],['ID' => $service_id]);
    }

}


function wcrm_get_average_service_duration() {
    global $wpdb;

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


function wcrm_get_service_inspection_dates_table($inspection_dates, $data = []){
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
            
            $html .= '<div><i class="fa fa-calendar-alt"></i> '.date("d-m-Y",$date).' <span class="ml-2 mr-2"> | </span> <i class="fa fa-clock"></i> '.date("H:i",$date).$html2.'</div>';
        }           
        $html .= '</div></div>';
    }
    return $html;
}

function wcrm_get_service_inspection_dates_tasks($tasks = []){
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

function wcrm_get_service_product_request_table_1($activity = []){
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
        $html .= '<div><span><img src="'.wcrm_plugins_url().'admin/images/icon/calendar-3.svg" ></span>'.date("d-m-Y",strtotime($date)).'</div>';
        $html .= '<div><span><img src="'.wcrm_plugins_url().'admin/images/icon/cart-1.svg" ></span>'.$num_products.'</div>';
        $html .= '<div><span><img src="'.wcrm_plugins_url().'admin/images/icon/money-1.svg" ></span>'.number_format($total,2).'NOK</div>';
        $html .= '</div>';
        $html .= '</div>';
        $html .= '</div>';
    }

    return $html;
}

function wcrm_get_service_product_request_table_2($activity = []){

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


function wcrm_get_service_inspection_tasks_table($tasks){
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


function wcrm_get_service($service_id){
    $services_class = new wcrmServices;
    return $services_class->get_service($service_id);
}

if(!function_exists('wcrm_get_service_teaser_text')){
    function wcrm_get_service_teaser_text($text = ''){
        $teaser = wcrm_clean_text_for_teaser($text);
        if(trim($teaser) != '') $teaser = '<div class="teaser_txt"><b>Comments:</b><br>'.$teaser.'</div>';

        return $teaser;
    }
}

if(!function_exists('wcrm_get_service_comment')){
    function wcrm_get_service_comment($comment = ''){
        if(trim($comment) != ''){
            $comment = '<div class="comment_txt"><b>Comments:</b><br>'.nl2br($comment).'</div>';
        }
        return $comment;
    }
}