<?php 

$logged_user_id = get_current_user_id();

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

if(gArrayItem($service_type,'service_type_id') > 0){
    $post = get_post(gArrayItem($service_type,'service_type_id'));
    if($post) $service_type = $post->post_title;
}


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
        <?php

        

        $tasks = json_decode(gArrayItem($task_data,'tasks'),true);
        if(is_array($tasks) && count($tasks) > 0){
            echo '<div class="d-block">';
            echo '<div class="inspection_data_tbl mb-4">';
            echo '<b>Tasks:</b><br>';
            foreach($tasks as $task){
                echo $task.'<br>';
            }
            echo '</div>';
            echo '</div>';
        }
        ?>
        <div class="form-group">
            <label class="mb-0"><b>Comments:</b></label>
            <div><?php echo stripcslashes(nl2br($description)) ?></div>
        </div>
        <form method="post" class="formTaskDetailUpdate">
            <input type="hidden" name="wcrm_action" value="update_task_details" >
            <input type="hidden" name="task_id" value="<?php echo gArrayItem($task_data,'ID') ?>">
            <input type="hidden" name="task_num" value="<?php echo $task_num ?>">
            <input type="hidden" name="active_date" value="<?php echo $task_date ?>" >
            <?php
            if(gArrayItem($task_data,'task_type') == 'single'){
                $start = gArrayItem($task_data,'start');
                $start_date = date("Y-m-d",strtotime($start));
                $start_hour = date("H",strtotime($start));
                $start_min  = date("i",strtotime($start));

                $end        = gArrayItem($task_data,'end');
                $end_date   = date("Y-m-d",strtotime($end));
                $end_hour   = date("H",strtotime($end));
                $end_min    = date("i",strtotime($end));
                ?>

                <div class="form-group date_type_single border p-2 rounded mb-4" >
                    <div class="row">
                        <div class="col-5">
                            <label>Date</label>
                            <div class="field-with-icon">
                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date" id="start_date" class="form-control form-control-sm   create_task_datepicker" type="text" style="width:130px" value="<?php echo wcrm_date_format($start_date) ?>"  required autocomplete="off" >
                            </div>
                        </div>
                        <div class="col-2 text-center"><label>&nbsp;</label><div class="text-center mt-2">until</div></div>
                        <div class="col-5">
                            <label>&nbsp;</label>
                            <div class="field-with-icon">
                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="end_date" id="end_date" class="form-control form-control-sm   create_task_datepicker" type="text" style="width:130px" value="<?php echo wcrm_date_format($end_date) ?>"  required autocomplete="off" >
                            </div>
                        </div>
                        <div class=" col-12 task_time_wrap" >
                            <div class="mt-2"><label>All day? <input type="checkbox" name="allday" value="1" class="mr-1" ></label></div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="task_end_wrap">
                                        <label>Start Time</label>
                                        <div class="timepicker2" style="width:100px">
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
                                                    if($min == $start_min) echo 'selected';
                                                    echo '>'.$min.'</option>';
                                                }
                                                ?>
                                            </select>
                                            <div s style="clear: both;"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="task_end_wrap">
                                        <label>ENd Time</label>
                                        <div class="timepicker2 " style="width:100px">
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
                                                    if($min == $end_min) echo 'selected';
                                                    echo '>'.$min.'</option>';
                                                }
                                                ?>
                                            </select>
                                            <div s style="clear: both;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
                            <div class="d-inline float-none mr-3">
                                <label>All day task?  </label> <input type="checkbox" name="allday" value="1" class="ml-1" >
                                <div class="form-group">
                                    
                                </div>
                            </div>
                            <div class="float-left mr-3 task_end_wrap" style="display:inline;">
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
                            <div class="float-left mr-3 task_end_wrap" style="display:inline;">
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
                <?php
            }
            $admin_ids = wcrm_get_task_admin_ids($task_data,$task_date);
            $logged_user = wp_get_current_user();
            ?>
            <div class="form-group">
                <label><b>Assigned</b></label>
                <div style="max-height:200px;overflow-y:auto">
                    <div ><input  type="checkbox" name="admin_id[]" value="<?php echo get_current_user_id() ?>" <?php echo (in_array($logged_user_id,$admin_ids)) ? 'checked' : '' ?> ><span class="admin-initials-<?php echo $logged_user_id?> badge" style="font-size:100%;font-weight:normal;">You (<?php echo $logged_user->user_email ?>)</span></div>
                    <?php 
                    foreach($wcrm_admins as $admin){
                        if($logged_user_id != $admin['ID']){
                            ?>
                            <div>
                                <input  type="checkbox" name="admin_id[]" value="<?php echo $admin['ID'] ?>" <?php if(in_array($admin['ID'],$admin_ids)) echo 'checked' ?> >
                                <span class=" badge admin-initials-<?php echo $admin['ID']?>" style="font-size:100%;font-weight:normal;" >
                                    <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'('.gArrayItem($admin,'user_email').')'  ?>
                                        
                                </span>        
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="form-group">
                <label><b>Status</b></label>
                <select name="status" class="form-control form-control-sm" >
                    <?php 
                    global $wcrm_configs;
                    $task_status_d  = gArrayItem($wcrm_configs,'task_status');

                    foreach($task_status_d as $ts){
                        ?>
                        <option value="<?php echo $ts ?>" <?php if($task_status == $ts) echo 'selected' ?> >
                            <?php  echo wcrm_get_status_name_text($ts)  ?>        
                        </option>
                        <?php
                    }
                    ?>
                </select>
            </div>
            <div class=""send_assignee_notification><input type="checkbox" name="send_notification" value="1"  > send notification email to assignee</div>
            <div class="text-center btnwrap" style="display:none"><button type="submit" class="btn-primary btn btn-sm ml-2"  style="font-size:20px">Update</button></div>
            <div class="text-center loader" style="display:none"><div class="alert alert-info mt-4"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Loading...</div></div>
            <div class="msgwrap"></div>
        </form>
    </div>
    <div class="action-btn" style="margin:15px -15px 0px -15px">
        <div class="row">
            <a href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>"  class="" style="    width: calc(100% - 61px);margin-right: 10px;"><button  class="btn btn-secondary d-block w-100">Go to Case</button></a>
            <div class="dropup">
                <button class="btn btn-secondary dropdown-toggle " type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v" style="margin-left:-3px"></i></button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item btnMarkPending"  data-target="#completeTask" data-task_id="<?php echo $task_data['ID'] ?>"  >Mark as Pending</a>
                    <a class="dropdown-item btnCompleteTask"  data-target="#completeTask" data-task_id="<?php echo $task_data['ID'] ?>"  >Complete Task</a>
                    <a class="dropdown-item btnDeleteTask" data-task_id="<?php echo $task_data['ID'] ?>" href="#"  >Delete Task</a>
                    <a class="dropdown-item btnAddToDeviceCalendar" data-task_id="<?php echo $task_data['ID'] ?>" href="<?php echo wcrm_admin_url().'?wcrm_action=add_to_device_calendar&id='.$task_data['ID'] ?>"  >Add to Device Calendar</a>
                </div>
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
