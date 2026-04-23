<?php 
global $wpdb, $foot_codes, $inspection_data, $product_quotes, $wcrm_admins;


$pg_title   = 'Dashboard';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$filter         = ['per_page' => 10];

$logged_user_level = wcrm_get_logged_user_level();
if($logged_user_level == 'contact'){
    $filter['user_id'] = get_current_user_id();
}else{
    if(GET_Request('admin_id') > 0){
        $filter['admin_id'] = GET_Request('admin_id');
    }elseif(GET_Request('admin_id') == 'none'){  
        $filter['admin_id']  = 0;
    }elseif(GET_Request('admin_id') == 'all'){

    }else{
        $filter['admin_id'] = get_current_user_id();
    }
}

 
//echo print_r_pre($filter);
$filter['hide_completed'] = 1; 

$data           = $this->tasks_class->get_tasks($filter);
$tasks       = gArrayItem($data,'tasks');

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'this_week_only' => 1]));
$kpi_new_cases      = intval(gArrayItem($data2,'total_tasks')).' This Week';

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'relation' => 'AND', 'priority' => 100]));
$urgent_cases       = intval(gArrayItem($data2,'total_tasks'));
$kpi_urgent_cases   = ($urgent_cases > 1) ? $urgent_cases.' Cases' : $urgent_cases.' Case';

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['resolved_this_week' => 1]));
$kpi_resolved       = intval(gArrayItem($data2,'total_tasks')).' This Week';
$resolved           = gArrayItem($data2,'tasks');

$data2              = $this->visitors_class->get_visitors(['total_only' => 1, 'active_only' => 1]);
$visitors           = intval(gArrayItem($data2,'total_visitors'));
$kpi_visitors       = ($visitors > 1) ? $visitors.' Active Visitors' : $visitors.' Active Visitor';

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['status' => ['pending','customer_comment']]));
$kpi_needs_action   = intval(gArrayItem($data2,'total_tasks')).' Pending';
$needs_action       = gArrayItem($data2,'tasks');


$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'appointments_this_week' => 1]));
$kpi_appointments    = intval(gArrayItem($data2,'total_tasks')).' This week';

$data2              = $this->tasks_class->get_inspections($filter);
$inspections        = gArrayItem($data2,'inspections');


$filter     = ['per_page' => 20];
$inbox      = $this->tasks_class->get_inbox($filter);
$inboxes    = gArrayItem($inbox,'rows');
$inbox_display_limit = 10;

$first_year = 2022;



$data                   = $this->tasks_class->get_tasks(['total_only' => 1]);
$tasks_total         = gArrayItem($data,'total_tasks');

$data                   = $this->tasks_class->get_tasks(['total_only' => 1, 'filter' => 'only_web']);
$tasks_web_total     = gArrayItem($data,'total_tasks');

$data                   = $this->tasks_class->get_tasks(['total_only' => 1, 'filter' => 'only_email']);
$tasks_email_total     = gArrayItem($data,'total_tasks');

$data                   = $this->tasks_class->get_tasks(['total_only' => 1, 'filter' => 'only_leadgen']);
$tasks_leadgen_total = gArrayItem($data,'total_tasks');

$tasks_web_percent       = ($tasks_total > 0) ? number_format(($tasks_web_total / $tasks_total) * 100,1,'.','') : 0;
$tasks_email_percent     = ($tasks_total > 0) ? number_format(($tasks_email_total / $tasks_total) * 100,1,'.','') : 0;
$tasks_leadgen_percent   = ($tasks_total > 0) ? number_format(($tasks_leadgen_total / $tasks_total) * 100,1,'.','') : 0;

$service_types_chart = [];

foreach($services_types as $service_type){
    $task_type = get_post_meta($service_type['ID'],'task_type',true);
    if($task_type != 'holidays'){
        $service_type_code  = $service_type['post_name'];
        //echo print_r_pre($service_type);
        $data               = $this->tasks_class->get_tasks(['total_only' => 1,'service_type' => $service_type_code]);
        $total              = gArrayItem($data,'total_tasks');
        $percent            = ($tasks_total > 0) ? number_format(($total / $tasks_total) * 100,1,'.','') : 0;

        $service_types_chart[$service_type_code] = ['total' => $total, 'percent' => $percent, 'name' => $service_type['post_title']];
    }
}



$visits = $wpdb->get_results("SELECT count(DISTINCT(user_ip)) as total_visits, country FROM wcrm_visitors WHERE date_visit >= '".date("Y")."-01-01 00:00:00' GROUP BY country ",ARRAY_A);
$total_visits = 0;
foreach($visits as $visit){ $total_visits += gArrayItem($visit,'total_visits'); }
usort($visits, function ($a, $b) {
    return $b['total_visits'] <=> $a['total_visits']; // Descending order
});


//echo print_r_pre($service_types_chart);

$year   = GET_Request('year');
$month  = GET_Request('month');

if($year == '')     $year   = date("Y");
if($month == '')    $month  = date("n");

$calendar_month = mktime(0,0,0,$month,1,$year);
$month_inbox = $month;
$year_inbox = $year;

$logged_user = $this->users_class->get_user(get_current_user_id());

?>

<div class="row title_bar">
    <div class="col-md-9">
        <h2 class="mb-4 pg_title">Hi <?php echo $logged_user_firstname ?>, here is your working space</h2>
    </div>
    <div class="col-md-3 text-right">
        <a href="#" class="btn btn-primary btnAddTask"><i class="fa fa-plus"></i> Add New Task</a>
    </div>
</div>
<div class="topboxes">
    <div class="position-relative">
        <div class="boxes">
            <div class="box">
                <div>
                    <h5>New Cases</h5>
                    <h4 data-toggle="tooltip" title="<?php echo $kpi_new_cases ?>"><?php echo $kpi_new_cases ?></h4>
                </div>
            </div>
            <div class="box">
                <div>
                    <h5>Need Action</h5>
                    <h4 data-toggle="tooltip" title="<?php echo $kpi_needs_action ?>"><?php echo $kpi_needs_action ?></h4>
                </div>
            </div>
            <div class="box">
                <div>
                    <h5>Urgent Cases</h5>
                    <h4 data-toggle="tooltip" title="<?php echo $kpi_urgent_cases ?>"><?php echo $kpi_urgent_cases ?></h4>
                </div>
            </div>
            <div class="box">
                <div>
                    <h5>Appointments</h5>
                    <h4 data-toggle="tooltip" title="<?php echo $kpi_appointments ?>"><?php echo $kpi_appointments ?></h4>
                </div>
            </div>
            <div class="box">
                <div>
                    <h5>Resolved</h5>
                    <h4 data-toggle="tooltip" title="<?php echo $kpi_resolved ?>"><?php echo $kpi_resolved ?></h4>
                </div>
            </div>
            <div class="box">
                <div>
                    <h5>Website</h5>
                    <h4 data-toggle="tooltip" title="<?php echo $kpi_visitors ?>"><?php echo $kpi_visitors ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-md-9"><h4 class="card-title mb-0">Assigned Tasks</h4></div>
                    <div class="col-md-3 text-right">
                        <?php 
                        if(GET_Request('admin_id') > 0){
                            $user  = $this->users_class->get_user(GET_Request('admin_id'));
                            $active = gArrayItem($user,'firstname').' '.gArrayItem($user,'lastname');
                        }elseif(GET_Request('admin_id') == 'all'){
                            $active  = 'All';
                        }elseif(GET_Request('admin_id') == 'none'){
                            $active = 'None';
                        }else{
                            $active = gArrayItem($logged_user,'firstname').' '.gArrayItem($logged_user,'lastname');
                        }
                        ?>
                        <div class="dropdown ">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  >
                                <span><?php echo $active ?></span>
                                <i class="fas fa-angle-down"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                                <a class="dropdown-item"  href="<?php echo wcrm_admin_url().'?admin_id=all' ?>" data-admin_id="all"  >ALl</a>
                                <?php 
                                foreach($wcrm_admins as $admin){
                                    ?>
                                    <a class="dropdown-item"  href="<?php echo wcrm_admin_url().'?admin_id='.$admin['ID'] ?>" data-admin_id="<?php echo gArrayItem($admin,'ID') ?>"  ><?php echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?></a>
                                    <?php
                                }
                                ?>
                                <a class="dropdown-item"  href="<?php echo wcrm_admin_url().'?admin_id=none' ?>" data-admin_id="0"  >None</a>
                            </div>
                        </div>  
                    </div>
                </div>
            </div>
            <div class="card-body" style="overflow:auto">
                <table class="table-wcrm table-wcrm-compact tasks">
                    <thead>
                        <tr>
                            <th class="text-left" style="width:120px"><div> Task #</div></th>
                            <th class="text-left"><div>Customer</div></th>
                            <th class="text-left" style="width:150px"><div>Subject</div></th>
                            <th class="text-left" style="width:50px"><div style="display:inline-block;text-align: center; width:100%;"><span  data-toggle="tooltip" title="Assigned To">@</span></div></th>
                            <th class="text-left" style="width:150px"><div>Received</div></th>
                            <th class="text-center" style="width:150px"><div class="text-center">Status</div></th>
                            <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                            <th class="text-right" style="width:40px"><div class="pl-0">&nbsp;</div></th>
                            <th><div class="pl-0">&nbsp;</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($tasks as $task){


                            $task_id     = $task['ID'];
                            $active_date = wcrm_get_task_active_date($task);
                            $task_number = wcrm_get_task_number($task,$active_date);

                            $date_to_complete   = gArrayItem($task,'date_to_complete');
                            $subject            = gArrayItem($task,'subject');
                            $task_type          = gArrayItem($task,'task_type');

                            $status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');
                            $admin_id           = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'admin_id');
                            $is_read            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'is_read');

                            if($status == '')           $status             = gArrayItem($task,'status');
                            if($admin_id == '')         $admin_id           = gArrayItem($task,'admin_id');
                            if($is_read == '')          $is_read            = gArrayItem($task,'is_read');

                            $admin_ids          = json_decode(wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'admin_ids'),true);
                            if(!is_array($admin_ids)) $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);

                            if(!is_array($admin_ids)) $admin_ids = [];


                            $status_label     = wcrm_get_status_name_text($status);

                            $email      = '';
                            $firstname  = '';
                            $lastname   = '';
                            $customer_name = '';
                            if(gArrayItem($task,'user_id') > 0){
                                $user       = $this->users_class->get_user(gArrayItem($task,'user_id'));
                                if(gArrayItem($user,'ID') > 0){
                                    $email = gArrayItem($user,'user_email');
                                    $firstname = gArrayItem($user,'firstname');
                                    $lastname = gArrayItem($user,'lastname');
                                    $customer_name = $firstname.' '.$lastname;
                                }
                            }elseif(gArrayItem($task,'company_id') > 0){
                                $company = get_post($task['company_id']);
                                if($company){
                                    $customer_name = $company->post_title;
                                }
                            }

                            $assigned_to = '';
                            if(count($admin_ids) > 0){
                                foreach($admin_ids as $admin_id){                                
                                    foreach($wcrm_admins as $admin){
                                        if($admin['ID'] == $admin_id){
                                            $assigned_to .= '<div class="admin-initials admin-initials-'.$admin_id.'" data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                        }

                                    }
                                }
                            }else{
                                if($admin_id > 0){
                                    foreach($wcrm_admins as $admin){
                                        if($admin['ID'] == $admin_id){
                                            $assigned_to = '<div class="admin-initials admin-initials-'.$admin_id.'"data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                        }

                                    }
                                }
                            }

                            $subject  = gArrayItem($task,'subject');
                            $admin_id = $task['admin_id'];
                            $initials = wcrm_get_admin_initials($task['admin_id']);
                            //echo print_r_pre($task);

                            ?>
                            <tr data-task_id="<?php echo $task_id ?>" data-task_number="<?php echo $task_number ?>" class="assigned_to_<?php echo intval($admin_id) ?>  task_link <?php echo ($is_read == 1) ? 'status-read' : 'status-unread' ?>" >
                                <td>#<?php echo $task_number ?></td>
                                <td><div style="font-size:11px"><?php echo $customer_name ?></div></td>
                                <td style="overflow:hidden"><div class="subject" data-toggle="tooltip" title="<?php echo addslashes($subject) ?>"><?php echo $subject ?></div></td>
                                <td class="text-left">
                                   <?php echo (trim($assigned_to) != '') ? $assigned_to : '-'  ?>
                                </td>
                                <td><?php echo wcrm_date_format(gArrayItem($task,'datereceived')) ?></td>
                                <td class="status-wrap"><span class="status-badge status-<?php echo $status ?>" ><?php echo $status_label ?></span></td>
                                <td class="text-center actions">
                                    <div class="dropdown">
                                        <button class="btn btn-plain dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-flag flag-<?php echo wcrm_get_task_priority($task) ?>" style="font-size:14px"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="font-size:12px">
                                            <a class="dropdown-item btnSetPriority" href="#" data-task_id="<?php echo $task_id ?>" data-priority="critical" ><i class="fas fa-flag flag-critical"></i> Critical Priority</a>
                                            <a class="dropdown-item btnSetPriority" href="#" data-task_id="<?php echo $task_id ?>" data-priority="medium" ><i class="fas fa-flag flag-medium"></i> Medium Priority</a>
                                            <a class="dropdown-item btnSetPriority" href="#" data-task_id="<?php echo $task_id ?>" data-priority="medium" ><i class="fas fa-flag flag-normal"></i> Normal</a>
                                        </div>
                                    </div>     
                                </td>
                                <td class="text-right actions">
                                        <?php echo wcrm_get_task_action_links($task); ?>
                                </td>
                                <td class="arrow">
                                    <i class="fa fa-angle-right"></i>
                                </td>
                            </tr>
                            <?php 
                            ob_start();
                            include($this->views_path.'tasks/details-init.php');
                            include($this->views_path.'tasks/details-modals.php');
                            $foot_codes .= ob_get_clean();
                        }
                        ?>
                    </tbody>
                </table>
                <?php
                if(count($tasks) == 0){
                    echo '<div class="alert alert-warning mt-2">You have no assigned tasks</div>';                    
                }
                ?>
            </div>
        </div>
        <?php if($logged_user_level != 'contact'){
            ?>
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-9"><h4 class="card-title mb-0">Inbox</h4></div>
                        <div class="col-3 text-right">
                            <div class="dropdown">
                                <a href="<?php echo wcrm_admin_url('dashboard/inbox') ?>" >All</a>
                            </div>                            
                        </div>
                    </div>
                </div>
                <div class="card-body" style="overflow:auto">
                    <table class="table-wcrm table-wcrm-compact table-inboxes">
                        <thead>
                            <tr>
                                <th style="width:110px" class="text-left"><div>ID</div></th>
                                <th style="width:300px" class="text-left"><div>Subject</div></th>
                                <th style="width:250px" class="text-left"><div>Sender</div></th>
                                <th style="width:200px" class="text-left"><div>Name</div></th>
                                <?php /*
                                <th style="width:200px" class="text-left"><div>Company</div></th>
                                */ ?>
                                <th style="width:140px" class="text-left"><div data-toggle="tooltip" title="Received Date">Received</div></th>
                                <th style="width:50px" class="text-left"><div data-toggle="tooltip" title="Assigned To">Assigned</div></th>
                                <th class="text-right" style="width:20px"><div class="pl-0">&nbsp;</div></th>
                                <?php /*
                                <th class="text-right" style="width:10px"><div class="pl-0">&nbsp;</div></th>
                                */ ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $ctr = 1;
                            foreach($inboxes as $inbox){
                                $status     = wcrm_get_status_name_text(gArrayItem($inbox,'status'));

                                $sender_email   = trim(gArrayItem($inbox,'sender_email'));
                                $sender_name    = trim(gArrayItem($inbox,'sender_name'));
                                $source         = trim(gArrayItem($inbox,'source'));

                                if($source == '') $source = 'email';
                                $company_id     = 0;
                                $company_name   = '';
                                $user           = wcrm_get_user_by_email($sender_email);
                                if($user){
                                    if($sender_name == '') {
                                        $sender_name = trim(get_user_meta($user->ID,'first_name',true).' '.get_user_meta($user->ID,'last_name',true));
                                    }
                                    $company_id = get_user_meta($user->ID,'company_id',true);
                                }

                                $sender_email2 = $sender_email;
                                $sender_name2 = $sender_name;
                                $company_name2 = $company_name;


                                if(strlen($sender_email) > 15)  $sender_email2 = substr($sender_email,0,12).'...';
                                if(strlen($sender_name) > 12)   $sender_name = substr($sender_name,0,9).'...';

                                //if($sender_email != '') $sender_email = '<a href="'.wcrm_admin_url('customers/edit/').'?id='.$user->ID.'" target="_blank">'.$sender_email.'</a>';

                                $task1 = $this->tasks_class->get_task_from_inbox($inbox['ID']);
                                $initials = '';
                                $admin_id = '';
                                $assigned_to = '';
                                if(gArrayItem($task1,'ID') > 0){
                                    $active_date    = wcrm_get_task_active_date($task1);
                                    $task_number    = wcrm_get_task_number($task1,$active_date);
                                    $admin_ids      = wcrm_get_task_admin_ids($task1,$active_date);

                                    if(!is_array($admin_ids)) $admin_ids = json_decode(gArrayItem($task1,'admin_ids'),true);

                                    if(!is_array($admin_ids)) $admin_ids = [];

                                    $assigned_to = '';
                                    if(count($admin_ids) > 0){
                                        foreach($admin_ids as $admin_id){                                
                                            foreach($wcrm_admins as $admin){
                                                if($admin['ID'] == $admin_id){
                                                    $assigned_to .= '<div class="admin-initials admin-initials-'.$admin_id.'" data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                                }

                                            }
                                        }
                                    }else{
                                        if($admin_id > 0){
                                            foreach($wcrm_admins as $admin){
                                                if($admin['ID'] == $admin_id){
                                                    $assigned_to = '<div class="admin-initials admin-initials-'.$admin_id.'"data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                                }

                                            }
                                        }
                                    }


                                }
                                //echo print_r_pre($wcrm_admins);

                                $subject = gArrayItem($inbox,'subject');
                                $read_status = 'status-'.$inbox['read_status'];

                                if($task && gArrayItem($task1,'ID') > 0) $read_status = 'status-task_created';
                                ?>
                                <tr data-inbox_id="<?php echo $inbox['ID'] ?>" class="inbox_link <?php echo $read_status ?> <?php echo ($ctr >= $inbox_display_limit) ? 'hidden_row' : '' ?> "  >
                                    <td>#<?php echo wcrm_get_task_number($inbox) ?></td>
                                    <td><div class="subject" data-toggle="tooltip" title="<?php echo addslashes($subject) ?>"><?php echo $subject ?></div></td>
                                    <td><div <?php echo (strip_tags($sender_email) != strip_tags($sender_email2)) ? ' data-toggle="tooltip" title="'.strip_tags($sender_email2).'"' : '' ?> ><?php echo $sender_email ?></div></td>
                                    <td>
                                        <div <?php echo ($sender_name != $sender_name2) ? ' data-toggle="tooltip" title="'.$sender_name2.'"' : '' ?> >
                                            <?php echo $sender_name ?>
                                            <?php echo ($company_id > 0) ? '<i class="fa fa-star text-warnin" style="font-size:8px;vertical-align:top;margin-top:0"></i>' : ''; ?>            
                                        </div>
                                    </td>
                                    <?php /* <td><div <?php echo ($company_name != $company_name2) ? ' data-toggle="tooltip" title="'.$company_name2.'"' : '' ?> ><?php echo $company_name ?></div></td> */ ?>
                                    <td><div data-toggle="tooltip" title="<?php echo wcrm_date_format(gArrayItem($inbox,'dateadded'),true) ?>" ><?php echo wcrm_date_format(gArrayItem($inbox,'dateadded'),false) ?></div></td>
                                    <td class="actions" id="inbox-case-actions-<?php echo $inbox['ID']?>">
                                        <?php 
                                        if($task && gArrayItem($task1,'ID') > 0){
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" target="_blank"  >
                                                <i class="fas fa-suitcase status-case-created"  data-toggle="tooltip" title="View Case" ></i>
                                            </a>
                                            <?php 
                                        }else{
                                            ?>
                                            <a href="#" class="btnCreateTaskFromInbox" data-inbox_id="<?php echo $inbox['ID'] ?>" >
                                                <i class="fas fa-suitcase status-pending"  data-toggle="tooltip" title="Click to create task" ></i>
                                            </a>
                                            <?php
                                        }
                                        echo $assigned_to;
                                        ?>
                                    </td>
                                    <td class="text-right actions">
                                        <div class="dropdown">
                                            <button class="btn btn-plain p-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg"  style="width:auto;height:20px;max-width: unset;" >
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#inboxModal<?php echo $inbox['ID'] ?>" >See details</a>
                                                <?php 
                                                if($task && gArrayItem($task,'ID') > 0){
                                                    ?>
                                                    <a class="dropdown-item" href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" target="_blank" >View Case</a>
                                                    <?php 
                                                }else{
                                                    ?>
                                                    <a class="dropdown-item btnCreateTaskFromInbox" data-inbox_id="<?php echo $inbox['ID'] ?>"  >Create case</a>
                                                    <?php
                                                }
                                                ?>
                                                <a class="dropdown-item btnMarkUnimportant" href="#" data-inbox_id="<?php echo $inbox['ID'] ?>" >Not important</a>
                                                <a class="dropdown-item btnMarkUnread" href="#" data-inbox_id="<?php echo $inbox['ID'] ?>" >Mark as Unread</a>
                                                <a class="dropdown-item btnDeleteInbox" data-inbox_id="<?php echo $inbox['ID'] ?>" href="#"  >Delete</a>
                                            </div>
                                        </div>     
                                    </td>
                                    <?php /* 
                                    <td class="arrow">
                                        <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>" >
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </td>
                                    */ ?>
                                </tr>
                                <?php 
                                ob_start();
                                $row = $inbox;
                                include('inbox-modal.php');
                                $foot_codes .= ob_get_clean();

                                $ctr++;
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                    if(count($inboxes) == 0){
                        echo '<div class="alert alert-warning mt-2">Your invox is empty.</div>';                    
                    }elseif(count($inboxes) > $inbox_display_limit){
                        ?>
                        <div class="text-center mt-2"><a href="<?php echo wcrm_admin_url('dashboard/inbox') ?>" class=" btnLoadMoreInbox">Show more <i class="fa fa-angle-down"></i></a></div>
                        <?php
                    }
                    ?>
                </div>
            </div>
            <?php 
        }
        ?>
        <div class="card dashboard-calendar-wrap">
            <div class="card-header">
                <div class="row">
                    <div class="col-9"><h4 class="card-title mb-0">Calendar</h4></div>
                    <div class="col-3 text-right">
                        <div class="dropdown admin_assignee">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  >
                                <span>All</span>
                                <i class="fas fa-angle-down"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                                <a class="dropdown-item"  href="#" data-admin_id="" data-target="calendar"  >All</a>
                                <?php 
                                foreach($wcrm_admins as $admin){
                                    ?>
                                    <a class="dropdown-item"  href="#" data-admin_id="<?php echo gArrayItem($admin,'ID') ?>" data-target="calendar"  ><?php echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?></a>
                                    <?php
                                }
                                ?>
                                <a class="dropdown-item"  href="#" data-admin_id="0" data-target="calendar"  >None</a>
                            </div>
                        </div>                            
                    </div>
                </div>
            </div>
            <div class="card-body " style="overflow:auto">
                <div class="tasks_wrap">
                    <div id="wcrm_calendar"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 right-bar">
      <div class="details" id="details">
        <div class="default position-relative">
            <div class="miniCalendars">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Traffic Sources</h4></div>
                            <div class="col-3 text-right">
                                <div class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <?php echo date("Y") ?>
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                                        <?php 
                                        for($year = date("Y"); $year >= $first_year; $year-- ){
                                            ?>
                                            <a class="dropdown-item"  href="#"  ><?php echo $year  ?></a>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>                            
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="visitors">
                            <?php 
                            $ctr= 0;
                            if(count($visits) > 3) $end = 4;
                            else $end = count($visits);
                            for($ctr = 0; $ctr < $end; $ctr++){
                                $visit = $visits[$ctr];
                                $percent = ($total_visits > 0) ? number_format(($visit['total_visits'] / $total_visits) * 100,1,'.','') : 0;
                                $percent = number_format($percent,0).'%';
                                ?>
                                <div class="">
                                    <div class="country">
                                        <?php echo $visit['country'] ?>
                                    </div>
                                    <div class="percent">
                                        <div class="visit_percent"><span style="width:<?php echo $percent ?>" ></span><h5><?php echo $percent ?></h5></div>
                                    </div>
                                </div>
                                <?php
                            }
                            if(count($visits) > 3){
                                ?>
                                <div class="more-link d-block text-center pt-2"><a href="#" >More <i class="fa fa-angle-down"></i></a></div>
                                <div class="more">
                                <?php
                                for($ctr = 4; $ctr < count($visits); $ctr++){
                                    $visit = $visits[$ctr];
                                    $percent = ($total_visits > 0) ? number_format(($visit['total_visits'] / $total_visits) * 100,1,'.','') : 0;
                                    $percent = number_format($percent,0).'%';
                                    ?>
                                    <div class="">
                                        <div class="country">
                                            <?php echo $visit['country'] ?>
                                        </div>
                                        <div class="percent">
                                            <div class="visit_percent"><span style="width:<?php echo $percent ?>" ></span><h5><?php echo $percent ?></h5></div>
                                        </div>
                                    </div>
                                    <?php
                                    
                                }
                                echo '<div class="hide-more-link d-block text-center pt-2" style="clear:both;float:none;position:relative;"><a href="#" ><span>Less</span> <i class="fa fa-angle-up" style="    left: calc(50% + 30px);top: calc(50% + 4px);"></i></a></div>';
                                ?>
                                </div>
                                <?php
                            }

                            ?>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Channels</h4></div>
                            <div class="col-3 text-right">
                                <div class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <?php echo date("Y") ?>
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                                        <?php 
                                        for($year = date("Y"); $year >= $first_year; $year-- ){
                                            ?>
                                            <a class="dropdown-item"  href="#"  ><?php echo $year  ?></a>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>                            
                            </div>
                        </div>
                    </div>
                    <div class="card-body chart_box">
                        <div class="row">
                            <div class="col-5">
                                <div class="chart-wrap">
                                    <canvas id="request_sources"></canvas>
                                    <div class="label"><?php echo date("Y") ?></div>
                                </div>
                            </div>
                            <div class="col-7 d-flex align-items-center">
                                <div>
                                    <div class="source_email"><span class="bullet"></span> <?php echo $tasks_email_percent ?>% Email</div>
                                    <div class="source_leadgen"><span class="bullet"></span> <?php echo $tasks_leadgen_percent ?>% Lead Generator</div>
                                    <div class="source_web"><span class="bullet"></span> <?php echo $tasks_web_percent ?>% Created in CRM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Types of task cases</h4></div>
                            <div class="col-3 text-right">
                                <div class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <?php echo date("Y") ?>
                                        <i class="fas fa-angle-down"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                                        <?php 
                                        for($year = date("Y"); $year >= $first_year; $year-- ){
                                            ?>
                                            <a class="dropdown-item"  href="#"  ><?php echo $year  ?></a>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>                            
                            </div>
                        </div>
                    </div>
                    <div class="card-body chart_box ">
                        <div class="row">
                            <div class="col-5">
                                <div class="chart-wrap">
                                    <canvas id="tasks_type_chart_canvas"></canvas>
                                    <div class="label"><?php echo date("Y") ?></div>
                                </div>
                            </div>
                            <div class="col-7 d-flex align-items-center types_of_cases">
                                <div>
                                    <?php 
                                    //echo print_r_pre($service_types_chart);
                                    $service_types_chart2 = [];
                                    $ctr = 0;
                                    foreach($service_types_chart as $code => $data){
                                        if(gArrayItem($data,'percent') > 0){
                                            $service_types_chart2[] = $service_types_chart[$code];
                                        }
                                        $ctr++;
                                    }
                                    $service_types_chart = $service_types_chart2;

                                    $ctr= 0;
                                    if(count($service_types_chart) > 3) $end = 4;
                                    else $end = count($service_types_chart);

                                    //echo print_r_pre($service_types_chart);
                                    foreach($service_types_chart as $code => $data){
                                        if($ctr < $end){
                                            if(gArrayItem($data,'percent') > 0){
                                            ?>
                                            <div class="task_type-<?php echo $code ?>" ><span class="bullet"></span> <?php echo gArrayItem($data,'percent') ?>% <?php echo gArrayItem($data,'name') ?></div>
                                            <?php
                                            }
                                            $ctr++;
                                        }
                                    }
                                    if(count($service_types_chart) > 3){
                                        ?>
                                        <div class="more-link d-block text-center pt-2"><a href="#" >More <i class="fa fa-angle-down"></i></a></div>
                                        <div class="more">
                                        <?php
                                        $ctr = 0;
                                        foreach($service_types_chart as $code => $data){
                                            if($ctr > 3){
                                                if(gArrayItem($data,'percent') > 0){
                                                    ?>
                                                    <div class="task_type-<?php echo $code ?>" ><span class="bullet"></span> <?php echo gArrayItem($data,'percent') ?>% <?php echo gArrayItem($data,'name') ?></div>
                                                    <?php
                                                }
                                            }
                                             
                                            $ctr++;
                                        }
                                            echo '<div class="hide-more-link d-block text-center pt-2" style="clear:both;float:none;position:relative;"><a href="#" ><span>Less</span> <i class="fa fa-angle-up" style="    left: calc(50% + 30px);top: calc(50% + 4px);"></i></a></div>';
                                        ?>
                                        </div>
                                        <?php
                                    }

                                    ?>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Cases that needs actions</h4></div>
                            <div class="col-3 text-right">
                                <a href="<?php echo wcrm_admin_url('tasks') ?>?filter=need_action">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="overflow:auto">
                        <table class="table-wcrm table-wcrm-compact tasks">
                            <thead>
                                <tr>
                                    <th class="text-left" style="width:120px"><div> Task #</div></th>
                                    <th class="text-left"><div>Customer</div></th>
                                    <th class="text-left"><div><span data-toggle="tooltip" title="Assigned To">@</span></div></th>
                                    <th class="text-center" style="width:150px"><div class="text-center">Status</div></th>
                                    <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach($needs_action as $task){

                                    $task_id     = $task['ID'];

                                    $active_date = wcrm_get_task_active_date($task);
                                    $task_number = wcrm_get_task_number($task,$active_date);


                                    $date_to_complete   = gArrayItem($task,'date_to_complete');
                                    $subject            = gArrayItem($task,'subject');
                                    $task_type          = gArrayItem($task,'task_type');

                                    $status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');
                                    $is_read            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'is_read');

                                    if($status == '')           $status             = gArrayItem($task,'status');
                                    if($is_read == '')          $is_read            = gArrayItem($task,'is_read');


                                    $status_label     = wcrm_get_status_name_text($status);

                                    $email      = '';
                                    $firstname  = '';
                                    $lastname   = '';
                                    $user       = $this->users_class->get_user(gArrayItem($task,'user_id'));
                                    if(gArrayItem($user,'ID') > 0){
                                        $email = gArrayItem($user,'user_email');
                                        $firstname = gArrayItem($user,'firstname');
                                        $lastname = gArrayItem($user,'lastname');
                                    }

                                    $assigned_to = '<span class="text-danger">none</span>';


                                    $admin_ids      = wcrm_get_task_admin_ids($task,$active_date);

                                    if(!is_array($admin_ids)) $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);

                                    if(!is_array($admin_ids)) $admin_ids = [];

                                    $assigned_to = '';
                                    if(count($admin_ids) > 0){
                                        foreach($admin_ids as $admin_id){                                
                                            foreach($wcrm_admins as $admin){
                                                if($admin['ID'] == $admin_id){
                                                    $assigned_to .= '<div class="admin-initials admin-initials-'.$admin_id.'" data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                                }

                                            }
                                        }
                                    }else{
                                        if($admin_id > 0){
                                            foreach($wcrm_admins as $admin){
                                                if($admin['ID'] == $admin_id){
                                                    $assigned_to = '<div class="admin-initials admin-initials-'.$admin_id.'"data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                                }

                                            }
                                        }
                                    }

                                    //echo print_r_pre($task);

                                    ?>
                                    <tr data-task_id="<?php echo $task_id ?>" data-task_number="<?php echo $task_number ?>" class="assigned_to_<?php echo intval($admin_id) ?>  task_link <?php echo ($is_read == 1) ? 'status-read' : 'status-unread' ?>" >
                                        <td>#<?php echo $task_number ?></td>
                                        <td><div style="font-size:11px"><?php echo $firstname.' '.$lastname ?></div></td>
                                        <td>
                                            <?php
                                           echo $assigned_to 
                                            ?>

                                        </td>
                                        <td><span class="status-badge status-<?php echo $status ?>" ><?php echo $status_label ?></span></td>
                                        <td class="text-right actions">
                                                <?php echo wcrm_get_task_action_links($task); ?>
                                        </td>
                                    </tr>
                                    <?php 
                                    ob_start();
                                    include($this->views_path.'tasks/details-init.php');
                                    include($this->views_path.'tasks/details-modals.php');
                                    $foot_codes .= ob_get_clean();
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Resolved This Week</h4></div>
                            <div class="col-3 text-right">
                                <a href="<?php echo wcrm_admin_url('tasks') ?>?filter=completed">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body"style="overflow:auto">
                        <table class="table-wcrm table-wcrm-compact tasks">
                            <thead>
                                <tr>
                                    <th class="text-left" style="width:120px"><div> Task #</div></th>
                                    <th class="text-left"><div>Customer</div></th>
                                    <th class="text-left"><div><span data-toggle="tooltip" title="Assigned To">@</span></div></th>
                                    <th class="text-center" style="width:150px"><div class="text-center">Status</div></th>
                                    <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                foreach($resolved as $task){

                                    $task_id     = $task['ID'];
                                    $active_date = wcrm_get_task_active_date($task);
                                    $task_number = wcrm_get_task_number($task,$active_date);


                                    $date_to_complete   = gArrayItem($task,'date_to_complete');
                                    $subject            = gArrayItem($task,'subject');
                                    $task_type          = gArrayItem($task,'task_type');

                                    $status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');
                                    $is_read            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'is_read');

                                    if($status == '')           $status             = gArrayItem($task,'status');
                                    if($is_read == '')          $is_read            = gArrayItem($task,'is_read');

                                    $initials   = '';
                                    $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
                                    if(count($admin_ids) > 0){
                                        $admin_id = intval($admin_ids[0]);
                                    }else{
                                        $admin_id = intval(gArrayItem($task,'admin_id'));
                                    }



                                    $status_label     = wcrm_get_status_name_text($status);

                                    $email      = '';
                                    $firstname  = '';
                                    $lastname   = '';
                                    $user       = $this->users_class->get_user(gArrayItem($task,'user_id'));
                                    if(gArrayItem($user,'ID') > 0){
                                        $email = gArrayItem($user,'user_email');
                                        $firstname = gArrayItem($user,'firstname');
                                        $lastname = gArrayItem($user,'lastname');
                                    }

                                    $admin_ids      = wcrm_get_task_admin_ids($task,$active_date);

                                    if(!is_array($admin_ids)) $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);

                                    if(!is_array($admin_ids)) $admin_ids = [];

                                    $assigned_to = '';
                                    if(count($admin_ids) > 0){
                                        foreach($admin_ids as $admin_id){                                
                                            foreach($wcrm_admins as $admin){
                                                if($admin['ID'] == $admin_id){
                                                    $assigned_to .= '<div class="admin-initials admin-initials-'.$admin_id.'" data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                                }

                                            }
                                        }
                                    }else{
                                        if($admin_id > 0){
                                            foreach($wcrm_admins as $admin){
                                                if($admin['ID'] == $admin_id){
                                                    $assigned_to = '<div class="admin-initials admin-initials-'.$admin_id.'"data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
                                                }

                                            }
                                        }
                                    }


                                    ?>
                                    <tr data-task_id="<?php echo $task_id ?>" data-task_number="<?php echo $task_number ?>" class="assigned_to_<?php echo intval($admin_id) ?>  task_link <?php echo ($is_read == 1) ? 'status-read' : 'status-unread' ?>" >
                                        <td>#<?php echo $task_number ?></td>
                                        <td><div style="font-size:11px"><?php echo $firstname.' '.$lastname ?></div></td>
                                        <td>
                                            <?php
                                            echo $assigned_to;
                                            ?>
                                            
                                        </td>
                                        <td><span class="status-badge status-<?php echo $status ?>" ><?php echo $status_label ?></span></td>
                                        <td class="text-right actions">
                                                <?php echo wcrm_get_task_action_links($task); ?>
                                        </td>
                                    </tr>
                                    <?php 
                                    ob_start();
                                    include($this->views_path.'tasks/details-init.php');
                                    include($this->views_path.'tasks/details-modals.php');
                                    $foot_codes .= ob_get_clean();
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="task-detail">
        </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Appointed inspections</h4>
            </div>
            <div class="card-body" style="overflow:auto">
                <table class="table-wcrm table-wcrm-compact tasks">
                    <thead>
                        <tr>
                            <th class="text-left" style="width:120px"><div> Task #</div></th>
                            <th class="text-left"><div>Customer</div></th>
                            <th class="text-left"><div>Company</div></th>
                            <th class="text-left"><div>Date</div></th>
                            <th class="text-left"><div>Assigned</div></th>
                            <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($inspections as $inspection){

                            $task_id     = $inspection['task_id'];
                            $task        = $this->tasks_class->get_task($task_id);
                            $active_date = wcrm_get_task_active_date($task);
                            $task_number = wcrm_get_task_number($task,$active_date);


                            $date_to_complete   = gArrayItem($task,'date_to_complete');
                            $subject            = gArrayItem($task,'subject');
                            $task_type          = gArrayItem($task,'task_type');

                            $status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');
                            $admin_id           = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'admin_id');
                            $is_read            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'is_read');

                            if($status == '')           $status             = gArrayItem($task,'status');
                            if($admin_id == '')         $admin_id           = gArrayItem($task,'admin_id');
                            if($is_read == '')          $is_read            = gArrayItem($task,'is_read');


                            $status_label     = wcrm_get_status_name_text($status);

                            $email      = '';
                            $firstname  = '';
                            $lastname   = '';
                            $user       = $this->users_class->get_user(gArrayItem($task,'user_id'));
                            if(gArrayItem($user,'ID') > 0){
                                $email = gArrayItem($user,'user_email');
                                $firstname = gArrayItem($user,'firstname');
                                $lastname = gArrayItem($user,'lastname');
                            }

                            $assigned_to = '<span class="text-danger">none</span>';
                            if($admin_id > 0){
                                foreach($wcrm_admins as $admin){
                                    if($admin['ID'] == $task['admin_id']){
                                        $assigned_to = gArrayItem($admin,'firstname');
                                    }

                                }
                            }
                            ?>
                            <tr data-task_id="<?php echo $task_id ?>" data-task_number="<?php echo $task_number ?>" class="assigned_to_<?php echo intval($admin_id) ?>  <?php echo ($is_read == 1) ? 'status-read' : 'status-unread' ?>" >
                                <td>#<?php echo $task_number ?></td>
                                <td>
                                    <?php 
                                    if($user_id > 0){
                                        echo '<a href="'.wcrm_admin_url('customers/edit').'?id='.$user_id.'" target="_blank" >'.$firstname.' '.$lastname.'</div><div>'.$email.'</div></a>';
                                    }else{
                                        echo '&nbsp;';
                                    }
                                    ?>                                        
                                </td>
                                <td>
                                    <?php 
                                    if($company_id > 0){
                                        echo '<a href="'.wcrm_admin_url('companies/edit').'?id='.$company_id.'" target="_blank" >'.$company_name.'</a>';
                                    }else{
                                        echo '&nbsp;';
                                    }
                                    ?>                                        
                                </td>
                                <td><?php echo gArrayItem($inspection,'date') ?></td>
                                <td><?php echo $assigned_to ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-plain dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" >Details</a>
                                        </div>
                                    </div>     
                                </td>
                            </tr>
                            <?php 
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Spareparts added</h4>
            </div>
            <div class="card-body"style="overflow:auto">
                <table class="table-wcrm table-wcrm-compact tasks">
                    <thead>
                        <tr>
                            <th class="text-left" style="width:120px"><div> Task #</div></th>
                            <th class="text-left"><div>Customer</div></th>
                            <th class="text-left"><div>Amount of products</div></th>
                            <th class="text-left"><div>Value</div></th>
                            <th class="text-left"><div>Date</div></th>
                            <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $spareparts_added = $wpdb->get_results("SELECT a.*, b.task_id  FROM wcrm_tasks a LEFT JOIN wcrm_tasks_products b ON a.ID = b.task_id WHERE b.ID IS NOT NULL GROUP BY a.ID ORDER BY b.dateadded DESC LIMIT 10",ARRAY_A);
                        //echo print_r_pre($spareparts_added);
                        foreach($spareparts_added as $task){

                            $task_id     = $task['task_id'];
                            $active_date = wcrm_get_task_active_date($task);
                            $task_number = wcrm_get_task_number($task,$active_date);


                            $date_to_complete   = gArrayItem($task,'date_to_complete');
                            $subject            = gArrayItem($task,'subject');
                            $task_type          = gArrayItem($task,'task_type');

                            $status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');
                            $admin_id           = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'admin_id');
                            $is_read            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'is_read');

                            if($status == '')           $status             = gArrayItem($task,'status');
                            if($admin_id == '')         $admin_id           = gArrayItem($task,'admin_id');
                            if($is_read == '')          $is_read            = gArrayItem($task,'is_read');


                            $status_label     = wcrm_get_status_name_text($status);

                            $email      = '';
                            $firstname  = '';
                            $lastname   = '';
                            $user       = $this->users_class->get_user(gArrayItem($task,'user_id'));
                            if(gArrayItem($user,'ID') > 0){
                                $email = gArrayItem($user,'user_email');
                                $firstname = gArrayItem($user,'firstname');
                                $lastname = gArrayItem($user,'lastname');
                            }

                            $assigned_to = '<span class="text-danger">none</span>';
                            if($admin_id > 0){
                                foreach($wcrm_admins as $admin){
                                    if($admin['ID'] == $task['admin_id']){
                                        $assigned_to = gArrayItem($admin,'firstname');
                                    }

                                }
                            }

                            $totals = $wpdb->get_row("SELECT SUM(qty) as total_products, SUM(qty * price) as total_amount FROM wcrm_tasks_products WHERE task_id = ".$task_id, ARRAY_A);
                            $total_products = intval(gArrayItem($totals,'total_products'));
                            $total_amount   = number_format(gArrayItem($totals,'total_amount'),2);

                            ?>
                            <tr data-task_id="<?php echo $task_id ?>" data-task_number="<?php echo $task_number ?>" class="assigned_to_<?php echo intval($admin_id) ?>  <?php echo ($is_read == 1) ? 'status-read' : 'status-unread' ?>" >
                                <td>#<?php echo wcrm_get_task_number($task) ?></td>
                                <td>
                                    <?php 
                                    if($user_id > 0){
                                        echo '<a href="'.wcrm_admin_url('customers/edit').'?id='.$user_id.'" target="_blank" >'.$firstname.' '.$lastname.'</div><div>'.$email.'</div></a>';
                                    }else{
                                        echo '&nbsp;';
                                    }
                                    ?>                                        
                                </td>
                                <td><?php echo $total_products ?></td>
                                <td><?php echo $total_amount ?></td>
                                <td><?php echo gArrayItem($task,'date') ?></td>
                                <td class="text-right actions">
                                    <?php echo wcrm_get_task_action_links($task); ?>
                                </td>
                            </tr>
                            <?php 
                            ob_start();
                            include($this->views_path.'tasks/details-init.php');
                            include($this->views_path.'tasks/details-modals.php');
                            $foot_codes .= ob_get_clean();
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php  ob_start(); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css">
<link type="text/css" rel="stylesheet" href="<?php echo plugins_url('wiise-crm').'/admin/css/bootstrap-datetimepicker.min.css' ?>">
<style type="text/css">


    .card a, .card button i, .card .arrow i{
        color:#142c47;
    }
    .card a:hover{
        text-decoration: underline;
    }

    .task_detail_wrap .card-body{
        font-size:12px;
    }




    .dropdown-menu{
        border-radius: 10px;
    }
    .dropdown-menu a{
        font-size:13px;
        padding-top:1px;
        padding-bottom: 1px;
        padding-left:15px;
        padding-right:15px;
    }
    .dropdown-menu a:hover{
        background-color: #E2F2FE;
    }
    .bootstrap-datetimepicker-widget .timepicker-hour,
    .bootstrap-datetimepicker-widget .timepicker-minute,
    .bootstrap-datetimepicker-widget .timepicker-second{
        font-size:12px;
    }

    .other_cases{
        padding:0;
    }
    .other_cases ul{
        list-style: none;
    }
    .other_cases ul li{
        border-bottom:1px solid #ccc;
        padding-top:8px;
        padding-bottom:8px;
        padding-left:1.25rem;
        padding-right:1.25rem;
    }
    .other_cases ul li a{
        color:#142c47;
    }
    .other_cases ul li a i{
        font-size:20px;
        margin-right:5px;
    }
    .other_cases ul li a:hover{
        color:#f16d0a;
    }
    .other_cases ul li:last-child{
        border-bottom:0px none;
    }


    .activityActionBoxes .card-title.admin .admin-initials{
        background-color: #0F66D0;
    }

    .visitors .country{
        width:40px;
        float:left;
        line-height: 20px;
        color:#142D46;
        font-weight: 400;
        font-size: 13px;
    }
    .visitors .percent{
        width:calc(100% - 75px);
        float:left;
    }
    .visitors:after{
        clear:both;
    }
    .visitors .visit_percent{
        border-left:1px solid #e9e8e8;
        padding-top:2px;
        padding-bottom: 2px;
        position: relative;
    }

    .visitors .visit_percent > span{
        display:inline-block;
        height:10px;
        background: #027BFF;
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }
    .visitors .visit_percent > h5{
        display: inline-block;
        font-weight: 400;
        color: #4C555D;
        margin-left: 3px;
        position: absolute;
        top: 5px;
        font-size: 13px;
    }

    .status-badge{
        border-radius:10px;
        display: inline-block;
        font-size:12px;
        padding:2px 15px;
        white-space: nowrap;
    }

    .table-wcrm-compact td{
        padding-top:2px !important;
        padding-bottom: 2px !important;
        padding-left:5px !important;
        padding-right: 5px !important;
    }

    .table-wcrm thead th > div{
        min-height: 30px;
    }
    .table-wcrm-compact .btn-plain{
        padding-top:0;
        padding-bottom: 0;
        padding-left:0;
        padding-right:0;
        line-height: 1;
    }

    .table-wcrm  tr td.arrow {
        vertical-align: middle;
        width: 15px;
    }
    .table-wcrm  tr td:hover .arrow{
        background-color: #E2F2FE;
    }
     .table-wcrm  tr td > div{
        max-height:20px !important;
        overflow: hidden;
    }
    .table-wcrm tr td .dropdown{
        overflow: visible;
    }
   .table-wcrm  tr td.arrow i{
        opacity: 0; /* Initially hidden */
        visibility: hidden; /* Prevent it from affecting layout */
        transition: opacity 0.5s ease, visibility 0.5s ease;
        color:#fff;
        font-size:16px;
    }
    .table-wcrm  tr:hover td.arrow i{
        opacity: 1; /* Fully visible */
        visibility: visible; /* Ensure it appears */
        color:#fff;
    }

    .table-wcrm tr td .subject {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
    }
    .table-wcrm tr td .fa-suitcase {
        font-size: 14px;
        background-color: transparent !important;
        color: #999 !important;
        vertical-align: top;
    }
    .table-wcrm tr td .fa-suitcase.status-case-created{
        color:#358100 !important;
    }

    .table-wcrm tr.status-unread td{
        font-weight: bold;
    }

    .table-wcrm tr.status-unimportant td, .table-wcrm tr.status-unimportant td > div > a, 
    .table-wcrm tr.status-unimportant td .fa-suitcase, 
    .table-wcrm tr.status-task_created td,
    .table-wcrm tr.status-task_created td >div > a{
        color:#ccc !important;
    }
    .table-wcrm tr.status-unread td .btnMarkUnread{
        display: none;
    }

    .table-wcrm tr td .admin-initials{
        width:16px;
        height:16px;
        border-radius: 16px;
        line-height: 16px;
        font-size:9px;
    }

    .table-inboxes .hidden_row{
        display:none;
    }

    .flag-critical{
        color:#ff0000 !important;
    }
    .flag-high{
        color:#FD780D !important;
    }
    .flag-medium{
        color:#FFF0CC !important;
    }
    .flag-normal{
        color:#999 !important;
    }


    .fc-button-group button{
        border:1px solid #C8CFD4 !important;
        background: #fff !important;
        color:#003861 !important;
        margin-left:5px !important;
        border-radius: 10px !important;
        padding:4px 16px !important;
    }

    .fc-button-group button.fc-button-active{
        background-color: #027BFF !important;
        color:#fff !important;
        border:1px solid #027BFF !important;
    }   

    .fc-theme-standard td, .fc-theme-standard th{
        border-color:#E8E8E8 !important;    
    }

    .card a.fc-col-header-cell-cushion{
        color:#969696 !important;
        font-weight:normal !important;
    }




    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number{
        background:#027BFF !important;
        border-radius:100% !important;
        height:28px;
        width:28px;
        text-align: center;
        color:#fff !important;
    }
    .fc .fc-daygrid-day-top{
        flex-direction: row;
    }
    .fc-daygrid-event-dot{
        margin-left:-5px;
    }

    .fc-h-event .fc-event-main{
        color:inherit !important;
    }
    .fc-event-title{
        font-weight: normal !important;
    }
    .fc-direction-ltr .fc-daygrid-event.fc-event-end, .fc-direction-rtl .fc-daygrid-event.fc-event-start{
        margin-right:0;
    }

    .chart-wrap{
        position: relative;
    }
    .chart-wrap .label{
        position: absolute;
        width:100%;
        top:calc(50% - 10px) ;
        font-weight: 500;
        text-align: center;
        font-size:30px;
        line-height: 30px;
    }

    .chart_box .source_email, 
    .chart_box .source_leadgen, 
    .chart_box .source_web{

    }
    .chart_box .bullet{
        background-color: #027BFF;
        height: 10px;
        width: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right:5px;
    }
    .chart_box .source_email .bullet{
        background-color: #027BFF !important;
    }
    .chart_box .source_leadgen .bullet{
        background-color: #F16D0A !important;
    }
    .chart_box .source_web .bullet{
        background-color: #4EA272 !important;
    }

    .right-bar .task-detail{
        position:absolute;
        width:100%;
        right:0;
        top:0;
        display: none;
    }
    .visitors .more{
        display:none;
        height:auto;
        -webkit-transform: scale(1); 
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -o-transform: scale(1);
         transform: scale(1);   
         width:auto;
         background-color: transparent;
         border-radius: 0;
    }
    .visitors .more i{
        font-size: unset;
        position:static;
        -webkit-transform: unset; 
        -moz-transform: unset;
        -ms-transform: unset;
        -o-transform: unset;
         transform: unset;   
    }
    .visitors .more:after{
        clear:both;
        float:none;
        content:"";
        display: block;
    }
    .types_of_cases .more{
        display:none;
        height:auto;
        -webkit-transform: scale(1); 
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -o-transform: scale(1);
         transform: scale(1);   
         width:auto;
         background-color: transparent;
         border-radius: 0;
    }
</style>

<?php include($this->views_path.'tasks/tasks-styles.php'); ?>
<?php $head_codes .= ob_get_clean(); ?>


<?php  ob_start(); ?>

<?php //echo gArrayItem($calendar_data,'details_html') ?>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script type="text/javascript" src="<?php echo plugins_url('wiise-crm').'/admin/js/moment.js' ?>" ></script>
<script type="text/javascript" src="<?php echo plugins_url('wiise-crm').'/admin/js/bootstrap-datetimepicker.js' ?>" ></script>
<script type="text/javascript">

    var ps_kpi;

    function openTaskDetail(task){
        console.log(task);
        $('.right-bar').find('.card').hide();
        $('.right-bar').find('.task-detail').show();
        $('.right-bar').find('.task-detail').html('<div class="alert alert-info mt-4"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Loading...</div>');

        $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_task_detail_box&task='+task.id, function (data){
            $('.right-bar').find('.task-detail').html(data);
            initTaskDetail();
        });

        targetOffset = $('.dashboard-calendar-wrap').offset().top - 80;
        $('.right-bar').find('.task-detail').css('top',targetOffset - 172);
        $("html, body").animate({ scrollTop: targetOffset }, 200);
    }
    function closeTaskDetail(obj){
        $('.right-bar').find('.card').show();
        $('.right-bar').find('.task-detail').hide();    

        return false;
    } 

    $(document).ready(function (){
        $('.visitors').find('.more-link').find('a').click(function(e){
                $('.visitors').find('.more').slideDown('slow',function(){
                    $('.visitors').find('.more-link').attr('style','display:none !important');
                });
                e.preventDefault();
        });
        $('.visitors').find('.hide-more-link').find('a').click(function(e){
                $('.visitors').find('.more').slideUp();
                $('.visitors').find('.more-link').attr('style','display:block');
                e.preventDefault();
        });
         $('.types_of_cases').find('.more-link').click(function(e){
            $('.types_of_cases').find('.more').slideDown('slow',function(){
                $('.types_of_cases').find('.more-link').attr('style','display:none !important');
            });
            e.preventDefault();
        });
        $('.types_of_cases').find('.hide-more-link').find('a').click(function(e){
                $('.types_of_cases').find('.more').slideUp();
                $('.types_of_cases').find('.more-link').attr('style','display:block');
                e.preventDefault();
        });   
        ps_kpi = new PerfectScrollbar('.topboxes .boxes');
        $(window).resize(function (){ ps_kpi.update(); });

        var myChart = new Chart(document.getElementById('request_sources').getContext('2d'), {
          type: 'doughnut',
          data: {
             datasets: [{
                data: [<?php echo $tasks_web_percent ?>, <?php echo $tasks_email_percent ?>, <?php echo $tasks_leadgen_percent ?>], // Change values as needed
                backgroundColor: ['#027BFF', '#4EA272', '#F16D0A'], // Customize colors
                borderWidth: 5,
                borderColor: '#ffffff',
                borderRadius: 50
             }]
          },
          options: {
             cutout: '80%', // Adjust for a thinner or thicker ring
             responsive: true,
          }
       });


       var myChart = new Chart(document.getElementById('tasks_type_chart_canvas').getContext('2d'), {
          type: 'doughnut',
          data: {
             datasets: [{
                data: [<?php 
                      foreach($service_types_chart as $code => $data){
                        echo gArrayItem($data,'percent').',';
                      }
                      ?>], // Change values as needed
                backgroundColor: ['#027BFF', '#4EA272', '#F16D0A'], // Customize colors
                borderWidth: 5,
                borderColor: '#ffffff',
                borderRadius: 50
             }]
          },
          options: {
             cutout: '80%', // Adjust for a thinner or thicker ring
             responsive: true,
          }
       });
  



        // SERVICES
        $('.dropdown.admin_assignee').find('.dropdown-item').on('click',function (e){
            admin_id = $(this).attr('data-admin_id');
            target = $(this).attr('data-target');
            text = $(this).text();
            $(this).closest('.dropdown.admin_assignee').find('.dropdown-toggle').find('span').html(text);
            if(target == 'calendar'){
                calendarAdminId = admin_id;
                wcrmCalendar.refetchEvents();
            }else if(target == 'tasks'){
                if(admin_id == 'all'){
                    $('table.tasks').find('tbody').find('tr').show();
                }else{
                    $('table.tasks').find('tbody').find('tr').hide();
                    $('table.tasks').find('tbody').find('tr.assigned_to_'+admin_id).show();
                }
            }
            e.preventDefault();
        });

        $('.task_link').children('td').click(function (){
            if(!$(this).hasClass('actions')){
                window.location = '<?php echo wcrm_admin_url('tasks/details').'?id=' ?>' + $(this).parent('tr').attr('data-task_number');
            }
        });

        $('.btnSetPriority').click(function (e){
            priority = $(this).attr('data-priority');
            if(confirm('Set priority to ' + priority +'?')){
                window.location = '<?php echo wcrm_admin_url().'?wcrm_action=set_task_priority&id=' ?>' + $(this).attr('data-task_id') + '&priority='+priority;
            }
            e.preventDefault();
        });


        // INBOX
        $('[data-toggle="tooltip"]').tooltip();


        $('.inbox_link').children('td').click(function (){
            if(!$(this).hasClass('actions')){
                inbox_id = $(this).parent('tr').attr('data-inbox_id');
                if(inbox_id > 0){
                    $('#inboxModal'+inbox_id).modal('show');   
                    if(!$('tr[data-inbox_id="'+inbox_id+'"]').hasClass('status-read')){
                        $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-unread');
                        $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-unimportant');
                        $('tr[data-inbox_id="'+inbox_id+'"]').addClass('status-read');
                        $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_read', id :  inbox_id });
                    }
                }
            }
        });
        $('.btnMarkUnread').click(function (){
            inbox_id = $(this).attr('data-inbox_id');
            if(inbox_id > 0){
                if(!$('tr[data-inbox_id="'+inbox_id+'"]').hasClass('status-unread')){
                    $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-read');
                    $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-unimportant');
                    $('tr[data-inbox_id="'+inbox_id+'"]').addClass('status-unread');
                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_unread', id :  inbox_id });
                }
            }
        });

        $('.btnMarkUnimportant').click(function (){
            inbox_id = $(this).attr('data-inbox_id');
            if(inbox_id > 0){
                if(!$('tr[data-inbox_id="'+inbox_id+'"]').hasClass('status-unimportant')){
                    $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-unread');
                    $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-read');
                    $('tr[data-inbox_id="'+inbox_id+'"]').addClass('status-unimportant');
                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_unimportant', id :  inbox_id });
                }
            }
        });


        $('.btnCreateCase').click(function (e){
            if(confirm('Create a Task Case?')){
                window.location = '<?php echo wcrm_admin_url().'?wcrm_action=create_case_from_inbox&id=' ?>' + $(this).attr('data-inbox_id');
            }
            e.preventDefault();
        });
        $('.btnDeleteInbox').click(function (e){
            yes_action = function(){
                window.location = '<?php echo wcrm_admin_url().'?wcrm_action=archive_task&id=' ?>' + $(this).attr('data-inbox_id');
            }
            if(confirm('Delete Inbox?')){
            }
            e.preventDefault();
        });


        $('.btnLoadMoreInbox').click(function (e){            
            $('.table-inboxes').find('.hidden_row').fadeIn('slow');
            $(this).fadeOut();
            e.preventDefault();
        });

        initAddTaskFromInbox();
            
    });
</script>
<?php 
global $wcrm_configs,$footer_codes;
$month = $month_inbox;
$year = $year_inbox;
$page = 'dashboard';
include($this->views_path.'tasks/tasks-scripts.php'); 
include($this->views_path.'tasks/details-scripts.php');
?>
<script>
    $(document).ready(function (){
        initTaskDetail();
    })
</script>



<?php $foot_codes .= ob_get_clean(); ?>