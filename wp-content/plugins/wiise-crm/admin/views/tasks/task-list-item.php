<?php
$task_id    = gArrayItem($task,'ID');
$customer_email      = '';
$firstname  = '';
$lastname   = '';


$active_date = wcrm_get_task_active_date($task);
$task_number = wcrm_get_task_number($task,$active_date);
$status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');

$date_to_complete   = gArrayItem($task,'date_to_complete');
$subject            = gArrayItem($task,'subject');
$task_type          = gArrayItem($task,'task_type');

$date_to_complete   = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'date_to_complete');
$subject            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'subject');
$service_type       = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'service_type');
$admin_id           = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'admin_id');
$admin_ids          = json_decode(wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'admin_ids'),true);
$is_read            = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'is_read');
$status             = wcrm_get_task_meta(['task_id' => $task_id, 'task_date' => $active_date],'task_status');


if($date_to_complete == '') $date_to_complete   = gArrayItem($task,'date_to_complete');
if($subject == '')          $subject            = gArrayItem($task,'subject');
if($service_type == '')     $service_type       = gArrayItem($task,'service_type');
if($status == '')           $status             = gArrayItem($task,'status');
if($admin_id == '')         $admin_id           = gArrayItem($task,'admin_id');
if($is_read == '')          $is_read            = gArrayItem($task,'is_read');

if(!is_array($admin_ids)) $admin_ids = json_decode(gArrayItem($task,'admin_ids'),true);

if(!is_array($admin_ids)) $admin_ids = [];


if(strpos(gArrayItem($task,'created_from'),'inbox-') !== false) $task_type = 'Email';


if(gArrayItem($task,'service_type_id') > 0){
    $service_type_obj = get_post(gArrayItem($task,'service_type_id'));
    if($service_type_obj) $service_type = $service_type_obj->post_title;
}


$company_name = '';
$customer_name = '';
$customer_html = '';
$Company_html = '';



$company_ids = (gArrayItem($task,'company_ids') != null) ? json_decode(gArrayItem($task,'company_ids'),true) : [];
$user_ids = (gArrayItem($task,'user_ids') != null) ? json_decode(gArrayItem($task,'user_ids'),true) : [];
$user_ids = gArrayItem($task,'user_ids');

if(!is_array($company_ids)) $company_ids = [];
if(!is_array($user_ids)) $user_ids = [];

$company_ids2 = [];

if(count($company_ids) == 0 && gArrayItem($task,'company_id') > 0)  $company_ids[] = gArrayItem($task,'company_id');
if(count($user_ids) == 0 && gArrayItem($task,'user_id') > 0)    $user_ids[] = gArrayItem($task,'user_id');


if(count($company_ids) > 0 || count($user_ids) > 0){    

    if(count($company_ids) > 0){
        
        $customer_email = '';
        for($i = 0 ; $i < count($company_ids);$i++){
            $company_id = $company_ids[$i];
            $company = get_post($company_id);
            if($company){
                $company_ids2[]  = $company_id;
                $company_name = $company->post_title;
                $company_data = json_decode($company->post_content,true);
                if(!is_array($company_data))$company_data = [];

                $customer_email = gArrayItem($company_data,'contact_email');
                if($customer_email != '' ){
                    $firstname  = gArrayItem($company_data,'firstname');
                    $lastname   = gArrayItem($company_data,'lastname');
                    if($firstname == '' && $lastname == ''){
                        $user = get_user_by('user_email',$customer_email);
                        if($user){
                            $firstname = get_user_meta($user->ID,'first_name',true);
                            $lastname = get_user_meta($user->ID,'last_name',true);
                        }
                    }
                }
                $link1 = wcrm_admin_url('companies/edit/').'?id='.$company_id;
                $link2 = $link1;
                if($company_name != '' && ($firstname != '' || $lastname != '')){
                    $name1 = '<span data-toggle="tooltip" title="'.$firstname.' '.$lastname.'" >'.$company_name.'</span>';
                    $name2 = $firstname.' '.$lastame;
                }else{
                    $name1 = '<span data-toggle="tooltip" title="'.$company_name.'" >'.$company_name.'</span>';
                    $name2 = $customer_email;
                }


                $customer_html .= '<div class="subject" style="font-size:11px"><a href="'.$link1.'">'.$name1.'</a></div>';
                $customer_html .= '<div class="subject" data-toggle="tooltip" title="'.$name2.'"><a href="'.$link2.'">'.$name2.'</a></div>';
                if($i < count($company_ids) - 1) $customer_html .= '<hr class="mb-2 mt-2">';
                
            }   

        }

    }elseif(count($user_ids)> 0){
        $customer_html = '';
        for($i = 0 ; $i < count($user_ids);$i++){
            $user_id = $user_ids[$i];
            $user = get_user_by('ID',$user_id);
            $found = false;
            $company_name = '';
            $firstname = '';
            $lastname = '';
            $customer_email = '';
            if($user){
                $customer_email = $user->user_email;
                $firstname = get_user_meta($user->ID,'first_name',true);
                $lastname = get_user_meta($user->ID,'last_name',true);
                $customer_name = $firstname.' '.$lastname;
                $customer_html .= '<div class="subject" style="font-size:11px"><a href="'.wcrm_admin_url('users/edit/').'?id='.$user_id.'">'.$customer_name.'</a></div>';

                $customer_company_id = get_user_meta($user->ID,'company_id',true);

                if($customer_company_id > 0){
                    $company = get_post($customer_company_id);
                    if($company){
                        $company_name = $company->post_title;
                        if($company_name == '')$company_name = $customer_email;
                        
                    }
                }
            }
            if($company_name != '' && ($firstname != '' || $lastname != '')){
                $name1 = '<span data-toggle="tooltip" title="'.$firstname.' '.$lastname.'" >'.$company_name.'</span>';
                $name2 = $firstname.' '.$lastame;
            }else{
                $name1 = '<span data-toggle="tooltip" title="'.$company_name.'" >'.$company_name.'</span>';
                $name2 = $customer_email;
            }

            $customer_html .= '<div class="subject" style="font-size:11px"><a href="'.$link1.'">'.$name1.'</a></div>';
            $customer_html .= '<div class="subject" data-toggle="tooltip" title="'.$name2.'"><a href="'.$link2.'">'.$name2.'</a></div>';
            if($i < count($user_ids) - 1) $customer_html .= '<hr class="mb-1 mt-1">';

        }
    }
}

$customer_html2 = $Company_html;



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
                $assigned_to = '<div class="admin-initials admin-initials-'.$admin_id.'" data-toggle="tooltip" title="'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'">'.wcrm_get_admin_initials($admin_id).'</div>';
            }

        }
    }
}


if(gArrayItem($task,'user_id') > 0){
    $customer_link = wcrm_admin_url('customers/edit').'?id='.$task['company_id'];    
}
if(gArrayItem($task,'company_id') > 0 && gArrayItem($task,'user_id') == 0){
    $customer_link = wcrm_admin_url('companies/edit').'?id='.$task['company_id'];
}

$task_date_display     = wcrm_get_task_display_date($task);



$date_to_complete_str = '-';
if($date_to_complete != '0000-00-00 00:00:00'){
    if($status != 'task_completed'){
        $date_to_complete_str = get_task_date_diff_label(date("Y-m-d"), $date_to_complete);
    }else{
        $date_to_complete_str = get_task_date_diff_label(date("Y-m-d"), $date_to_complete, true);
    }
}

if($task_type == 'holidays') $task_type = 'HomeOffice/Holdiays';
global $wpdb;
$num_inbox = gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_inbox FROM wcrm_tasks_activities WHERE task_id = ".$task_id." AND message_id > 0",ARRAY_A),'num_inbox');
$task_link =  wcrm_admin_url('tasks/details').'?id='.$task_number;

?>
<tr data-task_id="<?php echo $task_id ?>"  data-task_num="<?php echo $task_number ?>" id="row_task_<?php echo $task_id ?>" class="task_link " >
    <td class="actions"><input type="checkbox" name="task_id[]" id="task_<?php echo $task_id ?>" value="<?php echo $task_id ?>" ></td>
    <td class="clickable-td">
        <a href="<?php echo $task_link ?>"  class="td-link">
            <div class="cell-content">
                <div style="width:120px">#<?php echo $task_number ?><?php echo ($num_inbox > 0 ) ? ' <span class="badge badge-info p-1 btn-secondary" style="background-color:#676767 !important">'.$num_inbox.'</span>' : '' ?></div>
            </div>
        </a>
    </td>
    <td class="clickable-td"><a href="<?php echo $task_link ?>"  class="td-link"><div class="subject" data-toggle="tooltip" title="<?php echo addslashes($subject) ?>"><?php echo $subject ?></div></a></td>
    <td class="clickable-td">
        <?php echo $customer_html ?>
    </td>

    <td class="clickable-td text-center actions" style="max-width:250px">
        <a href="<?php echo $task_link ?>" class="text-center actions" >
            <div class="cell-content">
                <div class="dropdown dropdown-assigned_to" style="max-height:unset !important;display:flex;flex-wrap:wrap    ">
                    <?php echo (trim($assigned_to) != '') ? $assigned_to : '-'  ?>
                </div>     
            </div>
        </a>
    </td>

    <?php $num_actions2 = ($num_actions > 1) ? $num_actions.' actions' : $num_actions.' action'; ?>
    <td class="clickable-td">
        <a href="<?php echo $task_link ?>"  class="td-link">
            <div class="cell-content">
                <div><?php echo ($num_actions > 0) ? '<div class="num_actions mr-1 ml-1" data-toggle="tooltip" title="'.$num_actions2.'" >'.$num_actions.'</div>' : '<div class="text-center">-</div>' ?></div>
            </div>
        </a>
    </td>
    <td class="clickable-td">
        <a href="<?php echo $task_link ?>"  class="td-link">
            <div style="width:100px"><?php echo wcrm_date_format(gArrayItem($task,'datereceived'),false).'<br>'.date("H:i",strtotime(gArrayItem($task,'datereceived'))) ?></div>
        </a>
    </td>
    <td class="clickable-td">
        <a href="<?php echo $task_link ?>"  class="td-link">
            <div class="cell-content">
                <div class="subject" data-toggle="tooltip" title="<?php echo addslashes($task_date_display) ?>">
                    <?php 
                    echo ucfirst($task_type).'<br>';
                    echo wcrm_get_status_name_text($service_type); 
                    ?>
                </div>
            </div>
        </a>
    </td>
    <td class="clickable-td">
        <a href="<?php echo $task_link ?>"  class="td-link">
            <div class="cell-content"><?php echo $date_to_complete_str ?></div>
        </a>
    </td>
    <td class="clickable-td">
        <a href="<?php echo $task_link ?>"  class="td-link">
            <div class="cell-content">
                <div style="width:100px"><?php echo wcrm_date_format(gArrayItem($task,'dateupdated'),false).'<br>'.date("H:i",strtotime(gArrayItem($task,'dateupdated'))) ?></div>
            </div>
        </a>
    </td>
    <td class="text-center actions">
            <div class="dropdown dropdown-status">
                <div class="btn btn-plain dropdown-toggle btn-sm w-100 m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-status="<?php echo $status ?>" ><span class="status-badge status-<?php echo $status ?>" ><?php echo wcrm_get_status_name_text($status) ?></span></div>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="font-size:12px">
                    <?php 
                    global $wcrm_configs;
                    $task_status_d  = gArrayItem($wcrm_configs,'task_status');

                    foreach($task_status_d as $ts){
                        ?>
                        <a class="dropdown-item btnUpdateStatus" href="#" data-task_id="<?php echo $task_id ?>" data-status="<?php echo $ts ?>" data-active_date="<?php echo $active_date ?>" data-task_number="<?php echo $task_number ?>" ><?php  echo wcrm_get_status_name_text($ts)  ?></a>
                        <?php
                    }
                    ?>
                </div>
            </div>     
    </td>
    <td class="text-center actions">
            <div class="dropdown">
                <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-flag flag-<?php echo wcrm_get_task_priority($task) ?>" style="font-size:14px"></i></button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="font-size:12px">
                    <a class="dropdown-item btnSetPriority" href="#" data-task_id="<?php echo $task_id ?>" data-active_date="<?php echo $active_date ?>" data-priority="critical" ><i class="fas fa-flag flag-critical"></i> Critical Priority</a>
                    <a class="dropdown-item btnSetPriority" href="#" data-task_id="<?php echo $task_id ?>" data-active_date="<?php echo $active_date ?>" data-priority="medium" ><i class="fas fa-flag flag-medium"></i> Medium Priority</a>
                    <a class="dropdown-item btnSetPriority" href="#" data-task_id="<?php echo $task_id ?>" data-active_date="<?php echo $active_date ?>" data-priority="normal" ><i class="fas fa-flag flag-normal"></i> Normal</a>
                </div>
            </div>     
    </td>
    <td class="text-right actions">
         <div class="cell-content"><?php echo wcrm_get_task_action_links($task); ?></div>
    </td>
    <td class="arrow">
        <div class="cell-content">
            <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>" >
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
    </td>
</tr>