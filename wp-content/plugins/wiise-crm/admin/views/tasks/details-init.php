<?php
$logged_user_id = get_current_user_id();

$product_quotes = [];

    $task_id                = $task['ID'];
    $task['task_number']    = $task_number; // OVERWRITE TASK NUMBER
    $task_type              = gArrayItem($task,'task_type');

    if($task_type == 'recurring'){
        $year               = substr($task_number,0,4);
        $month              = substr($task_number,4,2);
        $day                = substr($task_number,6,2);
        $active_date        = $year.'-'.$month.'-'.$day;
        $task_status        = wcrm_get_task_meta(['task_date' => $active_date],'task_status');
        $admin_id           = wcrm_get_task_meta(['task_date' => $active_date],'admin_id');
        $admin_ids           = json_decode(wcrm_get_task_meta(['task_date' => $active_date,'task_id' => $task['ID']],'admin_ids'),true);
        $dateresolved       = wcrm_get_task_meta(['task_date' => $active_date],'dateresolved');
        $date_to_complete   = wcrm_get_task_meta(['task_date' => $active_date],'date_to_complete');
        $task_service_type  = wcrm_get_task_meta(['task_date' => $active_date],'service_type');
        $task_subject       = wcrm_get_task_meta(['task_date' => $active_date],'subject');
        $task_description   = wcrm_get_task_meta(['task_date' => $active_date],'description');
        $date_received      = new DateTime($active_date);

        $data               = wcrm_get_task_recurring_data_by_date($task,$month, $day, $year);
        $scheduled          = wcrm_date_format(gArrayItem($data,'start'),true);

        //echo print_r_pre($data);


        if($task_status == '')          $task_status        = gArrayItem($task,'status');        
        if($admin_id == '')             $admin_id           = gArrayItem($task,'admin_id');
        if($task_service_type == '')    $task_service_type  = gArrayItem($task,'service_type');
        if($task_subject == '')         $task_subject       = gArrayItem($task,'subject');
        if($task_description == '')     $task_description   = gArrayItem($task,'description');
        if(!is_array($admin_ids)) $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);

        if(gArrayItem($task,'service_type_id') > 0){
            $service_type_obj = get_post(gArrayItem($task,'service_type_id'));
            if($service_type_obj) $task_service_type = $service_type_obj->post_title;
        }

        $data = $this->tasks_class->get_activities(['task_id' => $task_id,'parent_id' => 0, 'task_date' => $active_date]);
        $activities = gArrayItem($data,'activities');

    }else{
        $active_date        = date("Y-m-d",strtotime($task['dateadded']));
        $task_status        = gArrayItem($task,'status');
        $admin_id           = gArrayItem($task,'admin_id');
        $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);
        $task_service_type  = gArrayItem($task,'service_type');
        $task_subject       = gArrayItem($task,'subject');
        $task_description   = gArrayItem($task,'description');
        $dateresolved       = gArrayItem($task,'dateresolved');
        $date_received      = new DateTime(gArrayItem($task,'datereceived'));
        $date_to_complete   = gArrayItem($task,'date_to_complete');

        $scheduled          = '';

        if($task['start'] != '0000-00-00 00:00:00'){
            $start          = gArrayItem($task,'start');
            $start_date     = date("Y-m-d",strtotime($start));
            $start_hour     = date("H",strtotime($start));
            $start_min      = date("i",strtotime($start));

            $end            = gArrayItem($task,'end');
            $end_date       = date("Y-m-d",strtotime($end));
            $end_hour       = date("H",strtotime($end));
            $end_min        = date("i",strtotime($end));

            $hr_str         = $start_hour.':'.$start_min.' - '.$end_hour.':'.$end_min;
            if($hr_str == '00:00 - 00:00') $hr_str = '';

            $scheduled      = wcrm_date_format($start_date,false).' '.$hr_str;
        }

        $data = $this->tasks_class->get_activities(['task_id' => $task_id,'parent_id' => 0]);
        $activities = gArrayItem($data,'activities');
    }


    $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
    $assignee_html = '';
    if(count($admin_ids) > 0){
        foreach($admin_ids as $admin_id){
            $initials = wcrm_get_admin_initials($admin_id);
            $assignee_html .= '<span class="admin-initials admin-initials-'.$admin_id.'" >'.$initials.'</span>';
        }
    }

    if(gArrayItem($task,'service_type_id') > 0){
        $service_type_obj = get_post(gArrayItem($task,'service_type_id'));
        if($service_type_obj) $task_service_type = $service_type_obj->post_title;
    }

    if(!is_array($admin_ids))$admin_ids =[];


    // CUSTOMER
    $task_address   = [];
    $customer_firstname      = 'Customer';
    $customer_lastname       = '';
    $customer_firstname2     = '-';
    $customer_email          = '';
    if(gArrayItem($task,'user_id') > 0){
        $user                   = $this->users_class->get_user(gArrayItem($task,'user_id'));
        $customer_email         = gArrayItem($user,'user_email');
        $customer_firstname     = gArrayItem($user,'firstname');
        $customer_lastname      = gArrayItem($user,'lastname');

        if($customer_firstname != '') $customer_firstname2 = gArrayItem($user,'firstname');
    }

    if($customer_firstname == '') $customer_firstname = 'Customer';

    $task['customer_firstname']  = $customer_firstname;
    $task['customer_lastname']   = ($customer_lastname != '') ? $customer_lastname : 'Name';



    // ASSIGNEE
    $assignee_name  = 'None';
    $assignee       = [];
    $assignee_link  = '';


    if(count($admin_ids)> 0){
        $assignee_name = '';
        foreach($admin_ids as $admin_id){
            foreach($wcrm_admins as $admin){
                if($admin['ID'] == $admin_id){
                    if(trim(gArrayItem($admin,'firstname')) == '' && trim(gArrayItem($admin,'firstname')) == '') $assignee_name .= '<div>'.gArrayItem($admin,'user_email').'</div>';
                    else $assignee_name .= '<div>'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'</div>';
                }
            }
        }
    }elseif($admin_id > 0){
        $assignee = $this->users_class->get_user($admin_id);
        if(gArrayItem($assignee,'ID') == $logged_user_id){
            $assignee_name = 'You';
            $assignee_link = wcrm_admin_url('admins/edit').'?id='.$assignee['ID'];
        }elseif(gArrayItem($assignee,'ID') > 0){
            $assignee_name = gArrayItem($assignee,'firstname').' '.gArrayItem($assignee,'lastname');
            $assignee_link = wcrm_admin_url('admins/edit').'?id='.$assignee['ID'];
        }
    }


	$logged_user_level = wcrm_get_logged_user_level();

    // GET ACTIVITIES


    $data = $this->tasks_class->get_history_entries(['task_id' => $task_id, 'task_date' => $active_date]);
    $history_entries = gArrayItem($data,'history_entries');

    //echo print_r_pre($activities);


    // MARK TASK AS READ
    if(gArrayItem($task,'admin_id') == $logged_user_id)$this->tasks_class->mark_read($task_id, $active_date);

    //echo print_r_pre($task);
    //echo print_r_pre($activities);

    // DURATION
    $datetime2 = new DateTime();

    $interval = $date_received->diff($datetime2);
    if($date_received < $datetime2){
        if($interval->y > 0){
            $duration = $interval->y;
            $duration_type = 'years';
        }elseif($interval->m > 0){
            $duration = $interval->m;
            $duration_type = 'months';
        }elseif($interval->d > 0){
            $duration = $interval->d;
            $duration_type = 'days';
        }elseif($interval->h > 0){
            $duration = $interval->h;
            $duration_type = 'hrs';
        }elseif($interval->m > 0){
            $duration = $interval->m;
            $duration_type = 'mins';
        }else{
            $duration = $interval->s;
            $duration_type = 'secs';
        }
    }else{
        $duration = '&nbsp;';
        $duration_type = '';
    }


    // LAST ACTION
    $last_activity      = $this->tasks_class->get_last_activity(['task_id' => $task['ID'], 'task_date' => $active_date]);
    $last_action_name   = '-';

    if(gArrayItem($last_activity,'admin_id') > 0){
        $admin = get_user_by('ID',gArrayItem($last_activity,'admin_id'));
        if($admin){
            $last_action_name = get_user_meta($admin->ID,'first_name',true).' '.get_user_meta($admin->ID,'last_name',true);
        }
    }else{
        $last_action_name = 'Customer';
    }
    $last_action_type = gArrayItem($last_activity,'action');

    $date_resolved = gArrayItem($task,'date_resolved');

    // DATE RESOLVED
    $resolved_date  = '-';
    $resolved_txt   = 'Not yet';
    if($date_resolved != null){
        $resolved_date = date("n M",strtotime($date_resolved));
        $resolved_txt = date("Y",strtotime($date_resolved));
    }


    // DATE TO COMPLETE
    if($date_to_complete != ''){
        //$date_to_complete = date("m/d/Y",strtotime($date_to_complete));
    }



    $commitments = 0;

    $details_4_html = '';


    // OTHER CASES
    $other_cases = [];
    if(gArrayItem($task,'user_id') > 0){
        $data2 = $this->tasks_class->get_tasks(['user_id' => gArrayItem($task,'user_id'), 'exclude' => [gArrayItem($task,'ID')]]);
        $other_cases = gArrayItem($data2,'tasks');
    }


    $inspection_data = $this->tasks_class->get_inspection_data($task, $active_date);


    $task_completion_default_actions = explode("\n",get_option('wcrm-task_completion_default_actions'));
    $task_inspection_default_actions = explode("\n",get_option('wcrm-task_inspection_default_actions'));
?>