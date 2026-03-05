<?php 

$logged_user_id = get_current_user_id();

//echo print_r_pre($task_data);

$task_type      = gArrayItem($task_data,'task_type');
$task_date      = $year.'-'.$month.'-'.$day;

$service_type   = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'service_type')  : gArrayItem($task_data,'service_type');
$subject        = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'subject')       : gArrayItem($task_data,'subject');
$description    = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'description')   : gArrayItem($task_data,'description');
$task_status    = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'task_status')   : gArrayItem($task_data,'status');
$admin_id       = ($task_type == 'recurring') ? wcrm_get_task_meta(['task_date' => $task_date,'task_id' => $task_data['ID']],'admin_id')      : gArrayItem($task_data,'admin_id');

if($service_type == '') $service_type   = gArrayItem($task_data,'service_type');
if($subject == '')      $subject        = gArrayItem($task_data,'subject');
if($description == '')  $description    = gArrayItem($task_data,'description');
if($task_status == '')  $task_status    = gArrayItem($task_data,'status');
if($admin_id == '')     $admin_id       = gArrayItem($task_data,'admin_id');




if($inspection_id > 0){
    $inspection_data    = $this->get_inspection_data_by_id($inspection_id);
    $activity_data      = $this->get_activity($inspection_data['activity_id']);
    $activity_data_d    = json_decode(gArrayItem($activity_data,'details'),true);

    $service_type       = 'Service Inspection';
    $description        = gArrayItem($activity_data_d,'comments');
    $start              = gArrayItem($inspection_data,'date');
}


$start_date     = date("Y-m-d",strtotime($start));
$end_date       = date("Y-m-d",strtotime($end));


if(gArrayItem($task_data,'allday')){
    $start_time = '8:00';
    $end_time   = '16:00';
}else{
    $start_time = date("H:i",strtotime($start));
    $end_time   = date("H:i",strtotime($end));
}

$admin_ids = wcrm_get_task_admin_ids($task_data,$task_date);
$assignee_html = '';
if(count($admin_ids) > 0){
    foreach($admin_ids as $admin_id){
        $initials = wcrm_get_admin_initials($admin_id);
        $assignee_html .= '<span class="admin-initials admin-initials-'.$admin_id.'" >'.$initials.'</span>';
    }
}
            
?>


<div class="task-detail-2">
    <div class="mb-2" style="margin-top:-10px">
        <div class="row">
            <div class="col-md-6">
                <?php echo $assignee_html ?>
            </div>
            <div class="col-md-6 text-right">

                <?php 
                $created_from = gArrayItem($task_data,'created_from');
                $creator_name = '';
                if(strpos($created_from,'admin-') !== false){
                    $created_by = str_replace('admin-','',$created_from);
                    foreach($wcrm_admins as $admin){
                        if($admin['ID'] == $created_by){
                            $creator_name = gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname');
                        }
                    }
                }else{
                    $creator_name = 'Customer';
                }
                ?>
                Created by: <em><?php echo $creator_name ?></em> | <?php echo wcrm_date_format($task_data['dateadded']) ?>
            </div>
        </div>
    </div>
    <div>
        <div class="d-block">
            <div class="inspection_data_tbl">
                <h6><?php 
                echo '<b>'.stripcslashes(wcrm_get_status_name_text($service_type)).'</b>'; 
                echo ' | <b>'.$subject.'</b>';
                ?>  
                </h6>                          
                <div>
                    <i class="fa fa-calendar-alt"></i> <?php echo wcrm_date_format($start_date,false) ?> <span class="ml-2 mr-2"> | </span> <i class="fa fa-clock"></i> 
                    <?php echo $start_time ?>
                </div>
                <?php
                $company_name = '';
                $customer_name = '';
                if(gArrayItem($task_data,'company_id') > 0){
                    $company = wcrm_get_company($task_data['company_id']);
                    $company_name = gArrayItem($company,'post_title');
                }
                if(gArrayItem($task_data,'user_id') > 0){
                    $user = wcrm_get_user($task_data['user_id']);
                    $customer_name = gArrayItem($user,'firstname').' '.gArrayItem($user,'lastname');
                }
                if($company_name != ''){
                    echo '<i class="fa fa-users"></i> '.$company_name;
                    if($customer_name != '') echo ' | ';
                }
                if($customer_name != ''){
                    echo '<i class="fa fa-user"></i> '.$customer_name;
                }
                ?>
            </div>
        </div>
    </div>
    <div class="action-btn" style="margin:15px -15px 0px -15px">
        <div class="row">
            <a href="#" onclick="openTaskDetail2('<?php echo $task_number ?>')" class="" style="    width: calc(100% - 61px);margin-right: 10px;"><button  class="btn btn-secondary d-block w-100">Preview Details</button></a>
            <div class="dropup">
                <button class="btn btn-secondary dropdown-toggle " type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v" style="margin-left:-3px"></i></button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item btnMarkPending"  data-target="#completeTask" data-task_id="<?php echo $task_data['ID'] ?>"  >Mark as Pending</a>
                    <a class="dropdown-item btnCompleteTask"  data-target="#completeTask" data-task_id="<?php echo $task_data['ID'] ?>"  >Complete Task</a>
                    <a class="dropdown-item btnDeleteTask" data-task_id="<?php echo $task_data['ID'] ?>" href="#"  >Delete Task</a>
                    <a class="dropdown-item btnAddToDeviceCalendar" data-task_id="<?php echo $task['ID'] ?>" href="<?php echo wcrm_admin_url().'?wcrm_action=add_to_device_calendar&id='.$task_data['ID'] ?>"  >Add to Device Calendar</a>
                </div>
            </div>
        </div>
    </div>

<form id="formCompleteTask<?php echo $task_data['ID'] ?>" method="post">
    <input type="hidden" name="wcrm_action" value="complete_task">
    <input type="hidden" name="task_id" value="<?php echo $task_data['ID']?>">
    <input type="hidden" name="active_date" value="<?php echo $task_date?>">
</form>
<form id="formMarkPending<?php echo $task_data['ID'] ?>" method="post">
    <input type="hidden" name="wcrm_action" value="mark_task_pending">
    <input type="hidden" name="task_id" value="<?php echo $task_data['ID']?>">
    <input type="hidden" name="status" value="pending">
   <input type="hidden" name="active_date" value="<?php echo $task_date?>">
</form>
