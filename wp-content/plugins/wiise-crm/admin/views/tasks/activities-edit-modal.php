<?php
$action     = gArrayItem($activity_2,'action');
$edit_title = '';
ob_start();
if($action == 'updated_service_type'){
    $edit_title = 'Edit Service Type';
}
if($action == 'updated_status'){
    $edit_title = 'Edit Status';

    global $wcrm_configs;
    $task_status_config = gArrayItem($wcrm_configs,'task_status');
    if(!is_array($task_status_config)) $task_status_config = [];
}
if($action == 'updated_assignee'){
    $edit_title = 'Edit Activity: Edit Aggignee';
}elseif($action == 'updated_schedule_date'){
    $edit_title = 'Edit Activity: Edit Schedule';
}elseif($action == 'updated_date_to_complete'){
    $edit_title = 'Edit Activity: Edit daAggignee';
}elseif($action == 'updated_date_received'){
    $edit_title = 'Edit Activity: Edit Date Received';
}elseif($action == 'updated_subject'){
    $edit_title = 'Edit Activity: Edit Subject';
}elseif($action == 'updated_task_description'){
    $edit_title = 'Edit Activity: Edit Task Description';
}elseif($action == 'admin_comment'){
     $edit_title = 'Edit Comment';
}


?>

    <div class="modal fade" id="editActivity<?php echo $activity_2['ID'] ?>" tabindex="-1" aria-labelledby="editActivityLabel<?php echo $activity_2['ID'] ?>" aria-hidden="true">
        <div class="modal-dialog" style="max-width:550px">
            <div class="modal-content" style="font-size:12px">
                <div class="modal-header">
                    <h5 class="modal-title" id="editActivityLabel<?php echo $activity_2['ID'] ?>"><?php echo $edit_title ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="update_task_activity">
                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                        <input type="hidden" name="parent_id" value="">
                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                        <input type="hidden" name="activity_action" value="<?php echo $action ?>" >
                        <input type="hidden" name="activity_id" value="<?php echo $activity_2['ID'] ?>" > 

                        <?php 
                        //echo print_r_pre($activity_2);
                        if($action == 'updated_assignee'){
                            $details    = json_decode($activity_2['details'],true);
                            $entries    = gArrayItem($details,'entries');
                            $last_entry = gArrayItem($entries,count($entries)-1);
                            $old_data   = gArrayItem($last_entry,'new');
                            ?>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label>Assign To</label>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="admin_id" class="form-control form-control-sm" >
                                            <option value="0">None</option>
                                            <?php 
                                            foreach($wcrm_admins as $admin){
                                                ?>
                                                <option value="<?php echo $admin['ID'] ?>" <?php if($admin['ID'] == $old_data) echo 'selected' ?> >
                                                    <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?>        
                                                </option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                        <div class="is_private mt-2" <?php if($task['admin_id'] != $logged_user_id) echo 'style="display:none"' ?>  >
                                            <input type="checkbox" name="is_private" value="1" <?php if($task['is_private'] == 1) echo 'checked' ?> > Private Task?
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }elseif($action == 'updated_schedule_date'){
                            $details    = json_decode($activity_2['details'],true);
                            $entries    = gArrayItem($details,'entries');
                            $last_entry = gArrayItem($entries,count($entries)-1);
                            $old_data   = gArrayItem($last_entry,'new');

                            if(gArrayItem($task,'task_type') == 'single'){
                                $start = gArrayItem($task,'start');
                                if($start != '0000-00-00 00:00:00'){
                                    $start_date = date("Y-m-d",strtotime($start));
                                    $start_hour = date("H",strtotime($start));
                                    $start_min  = date("i",strtotime($start));

                                    $end = gArrayItem($task,'end');
                                    $end_hour = date("H",strtotime($end));
                                    $end_min  = date("i",strtotime($end));

                                    $show_time  = (gArrayItem($task,'allday')) ? true : false;
                                }else{
                                    $start_date = '';
                                    $start_hour = '';
                                    $start_min = '';

                                    $end_hour   = '';
                                    $end_min    = '';
                                    $show_time  = false;
                                }


                                ?>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label>Date</label>
                                        </div>
                                        <div class="col-md-8">
                                            <div>
                                                <div class="field-with-icon float-left w-auto d-inline mr-1">
                                                    <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date" value="<?php echo $start_date ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                                                </div>
                                                <div class="task_time_wrap">
                                                    <div class="float-left mr-3  task_end_wrap" style="<?php echo ($show_time) ? 'display:inline;' : 'display:none' ?>">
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
                                                            <span class="ml-1 mr-1"> - </span>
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
                                                                    echo '<option value="'.$min.'"  ';
                                                                    if($min == $end_min) echo ' selected ';
                                                                    echo ' >'.$min.'</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div style="clear: both;"></div>
                                            </div>
                                            <div class="mt-1">
                                                <input type="checkbox" name="allday" value="1" <?php echo (!$show_time) ? 'checked' : '' ?>  > <label>All day?</label> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                            }
                        }elseif($action == 'updated_date_to_complete'){
                            ?>
                            <div class="form-group">
                            <div class="field-with-icon d-inline mr-1">
                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="date_to_complete" value="<?php echo gArrayItem($task,'date_to_complete') ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                            </div>
                            </div>
                            <?php
                        }elseif($action == 'updated_date_received'){
                            ?>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label>Date Received</label>
                                    </div>
                                    <div class="col-md-8">
                                        <?php
                                        $datereceived       = gArrayItem($task,'datereceived');
                                        $datereceived_date = date("Y-m-d",strtotime($datereceived));
                                        $datereceived_hour = date("H",strtotime($datereceived));
                                        $datereceived_min  = date("i",strtotime($datereceived));

                                        ?>
                                        <div>
                                            <div class="field-with-icon float-left w-auto d-inline mr-1">
                                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="datereceived_date" value="<?php echo $datereceived_date ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                                            </div>
                                            <div class="float-left mr-3 " style="display:inline;">
                                                <div class="timepicker2">
                                                    <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                                                    <select name="datereceived_time_hr" class="form-control form-control-sm" >
                                                        <?php 
                                                        for($i = 0; $i < 24; $i++){
                                                            $hr = ($i < 10) ? '0'.$i : $i;
                                                            echo '<option value="'.$hr.'" ';
                                                            if($hr == $datereceived_hour) echo ' selected ';
                                                            echo ' >';
                                                            echo $hr;
                                                            echo '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                    <span>:</span>
                                                    <select name="datereceived_time_min" class="form-control form-control-sm" >
                                                        <?php 
                                                        for($i = 0; $i < 60; $i++){
                                                            $min = ($i < 10) ? $min = '0'.$i : $i;
                                                            echo '<option value="'.$min.'" ';
                                                            if($min == $datereceived_min) echo ' selected ';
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
                            </div>
                            <?php
                        }elseif($action == 'updated_subject'){
                            $details    = json_decode($activity_2['details'],true);
                            $entries    = gArrayItem($details,'entries');
                            $last_entry = gArrayItem($entries,count($entries)-1);
                            $old_data   = gArrayItem($last_entry,'new');

                            ?>
                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" name="subject" value="<?php echo $old_data ?>" class="form-control form-control-sm" >
                            </div>
                            <?php 
                        }elseif($action == 'updated_task_description'){
                            $details    = json_decode($activity_2['details'],true);
                            $entries    = gArrayItem($details,'entries');
                            $last_entry = gArrayItem($entries,count($entries)-1);
                            $old_data   = gArrayItem($last_entry,'new');

                            ?>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control form-control-sm wysiwyg-input" style="min-height: 300px;"><?php echo stripslashes($old_data) ?></textarea>
                            </div>
                            <?php 
                        }elseif($action == 'updated_customer'){
                            ?>
                            <div class="form-group">
                                <label>Search Customer/Company</label>
                                <div class="field-with-icon">
                                    <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
                                    <input type="text" name="search_customer" value="" placeholder="Email, Company Name, Customer Name" class="form-control form-control-sm txtsearch"  autocomplete="new-password" >
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Customer Email</label>
                                        <input type="text" name="customer_email" value="<?php echo $customer_email ?>" class="form-control form-control-sm"   >
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="d-block">Customer Name</label>    
                                        <input type="text" name="customer_firstname" value="<?php echo $customer_firstname2 ?>" class="form-control form-control-sm d-inline"  style="width:47%;margin-right:3%"  >
                                        <input type="text" name="customer_lastname" value="<?php echo $customer_lastname ?>" class="form-control form-control-sm d-inline"  style="width:47%"  >
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Company Name</label>
                                        <input type="text" name="company_name" value="<?php echo $company_name ?>" class="form-control form-control-sm"   >
                                    </div>
                                </div>
                            </div>
                            <?php                            
                        }elseif($action == 'admin_comment'){
                            $details = json_decode(gArrayItem($activity,'details'),true);
                            $entries = gArrayItem($details,'entries');
                            $value = '';
                            if(is_array($entries) && count($entries) > 0){
                                $entry = gArrayItem($entries,count($entries)-1); 
                                if(is_array($entry)){
                                    if(gArrayItem($entry,'new') != ''){
                                        $value = gArrayItem($entry,'new');
                                    }
                                }
                            }else{

                                $value = gArrayItem($activity,'details');
                            }
                            ?>  
                            <div class="form-group">
                                <label>Edit  Comment:</label>
                                <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"><?php echo $value ?></textarea>
                            </div>
                            <div class="mt-4">
                                <button class="btn btn-primary" >Submit</button>
                            </div>
                            <?php 
                        }
                        ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php
global $footer_codes;
$footer_codes .= ob_get_clean();