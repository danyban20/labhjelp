    <?php
    global $wcrm_configs;
    $task_status_config = gArrayItem($wcrm_configs,'task_status');
    if(!is_array($task_status_config)) $task_status_config = [];
    ?>
    <div class="modal fade" id="updateCustomerModal<?php echo $task['ID']?>" tabindex="-1" aria-labelledby="updateCustomerLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateCustomerLabel">Update Customer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="<?php echo wcrm_icon('x.svg') ?>" >
                    </button>

                </div>
                <div class="modal-body">

                    <div class="error_msgs"></div>

                    <form method="post" id="formUpdateCustomer">
                        <input type="hidden" name="wcrm_action" value="update_task_customer" >
                        <input type="hidden" name="task_id" value="<?php echo $task['ID'] ?>" >
                        <input type="hidden" name="user_id" value="<?php echo $task['user_id'] ?>" >
                        <input type="hidden" name="company_id" value="<?php echo $task['company_id'] ?>" >
                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>">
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
		            	<hr>
			            <div class="text-right">
							<a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
							<button type="submit" class="btn btn-sm btn-primary"> Update Task</button>
						</div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="updateTaskDescriptionModal<?php echo $task['ID']?>" tabindex="-1" aria-labelledby="updateTaskDescriptionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form method="post">
                <input type="hidden" name="wcrm_action" value="update_task_details">
                <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateTaskDescriptionModalLabel">Update Subject/Description</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" name="subject" value="<?php echo $task_subject ?>" class="form-control form-control-sm" >
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control form-control-sm wysiwyg-input" style="min-height: 300px;"><?php echo stripslashes($task_description) ?></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="updateTaskDetailsModal<?php echo $task['ID']?>" tabindex="-1" aria-labelledby="updateTaskDetailsLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width:550px">
            <form method="post">
                <input type="hidden" name="wcrm_action" value="update_task_details">
                <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                <div class="modal-content" style="font-size:12px">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateTaskDetailsLabel">Update Task Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group service_type">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Service Type</label>
                                </div>
                                <div class="col-md-8">
                                    <select name="service_type_id" class="form-control form-control-sm">
                                        <option value="">Select One</option>
                                        <?php foreach($services_types as $service_type){ 
                                            $service_type_task_type = get_post_meta($service_type['ID'],'task_type',true);
                                            if(gArrayItem($task,'task_type') == 'holidays'){
                                                if($service_type_task_type == 'holidays'){
                                                    ?>
                                                    <option value="<?php echo gArrayItem($service_type,'ID') ?>" <?php echo gArrayItem($service_type,'ID') == gArrayItem($task,'service_type_id') ? 'selected' : '' ?> ><?php echo gArrayItem($service_type,'post_title') ?></option>
                                                    <?php
                                                }
                                            }else{
                                                if($service_type_task_type != 'holidays'){
                                                    ?>
                                                    <option value="<?php echo gArrayItem($service_type,'ID') ?>" <?php echo gArrayItem($service_type,'ID') == gArrayItem($task,'service_type_id') ? 'selected' : '' ?> ><?php echo gArrayItem($service_type,'post_title') ?></option>
                                                    <?php 
                                                }
                                            }
                                            ?>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group status">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Status</label>
                                </div>
                                <div class="col-md-8">
                                    <select name="status" class="form-control form-control-sm">
                                        <?php 
                                        foreach($task_status_config as $status){
                                            ?>
                                            <option value="<?php echo $status ?>" <?php echo ($task_status == $status) ? 'selected' : '' ?> ><?php echo wcrm_get_status_name_text($status) ?></option>
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <?php 
                        if(gArrayItem($task,'task_type') == 'single'){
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
                                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="datereceived_date" value="<?php echo wcrm_date_format($datereceived_date) ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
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
                        }

                        if(gArrayItem($task,'task_type') == 'single' || gArrayItem($task,'task_type') == 'holidays'){
                            $start = gArrayItem($task,'start');
                            $end = gArrayItem($task,'end');
                            if($end == '0000-00-00 00:00:00') $end = $start;
                            if($start != '0000-00-00 00:00:00' && $start != ''){

                                $task_start = new DateTime($start);
                                $task_end   = new DateTime($end);

                                $start_date = $task_start->format("Y-m-d");
                                $start_hour = $task_start->format("H");
                                $start_min  = $task_start->format("i");

                                $end_date   = $task_end->format("Y-m-d");
                                $end_hour   = $task_end->format("H");
                                $end_min    = $task_end->format("i");


                                $show_time  = (gArrayItem($task,'allday') == 1) ? 0 : 1;
                            }else{
                                $start_date = '';
                                $start_hour = '';
                                $start_min = '';

                                $end_date   = '';
                                $end_hour   = '';
                                $end_min    = '';
                                $show_time  = 0;
                            }


                            ?>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label>Start Date</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div>
                                            <div class="field-with-icon float-left w-auto d-inline mr-1">
                                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date" value="<?php echo wcrm_date_format($start_date) ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                                            </div>
                                            <div class="float-left mr-3 task_end_wrap" style="<?php echo ($show_time == 1) ? 'display:inline;' : 'display:none' ?>">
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
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label>End Date</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div>
                                            <div class="field-with-icon float-left w-auto d-inline mr-1">
                                                <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="end_date" value="<?php echo wcrm_date_format($end_date) ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                                            </div>
                                            <div class="float-left mr-3 task_end_wrap" style="<?php echo ($show_time == 1) ? 'display:inline;' : 'display:none' ?>">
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
                                                            echo '<option value="'.$min.'"  ';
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
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label>All Day </label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="checkbox" name="allday" value="1" <?php echo ($show_time == 0) ? 'checked' : '' ?>  > <label>All day?</label> 
                                    </div>
                                </div>
                            </div>
                            <?php 
                        }
                        ?>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Date To Complete</label>
                                </div>
                                <div class="col-md-8">
                                    <div class="field-with-icon mr-1">
                                        <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="date_to_complete" autocomplete="off" value="<?php echo ($date_to_complete != '0000-00-00 00:00:00') ? wcrm_date_format($date_to_complete) : '' ?>" class="form-control form-control-sm datepicker" autocomplete="off" type="text" style="width:130px"  >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Assign To</label>
                                </div>
                                <div class="col-md-8">
                                    <?php 
                                    $logged_user  = get_user(get_current_user_id());

                                    $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
                                    if(count($admin_ids) == 0 && $task['admin_id'] > 0) $admin_ids[] = $task['admin_id'];
                                    ?>
                                    <div class="border pt-3">
                                        <div style="max-height:200px;overflow-y:auto">
                                            <div><input  type="checkbox" name="admin_id[]" value="<?php echo get_current_user_id() ?>" <?php echo (wcrm_in_array($logged_user_id,$admin_ids,true)) ? 'checked' : '' ?> >
                                                <span class=" badge admin-initials-<?php echo get_current_user_id()?>" style="font-size:100%;font-weight:normal;" >You (<?php echo $logged_user->user_email ?>)</span></div>
                                            <?php 
                                            foreach($wcrm_admins as $admin){
                                                if(is_object(gArrayItem($admin,'data'))){
                                                    $data = $admin['data'];
                                                    $email = $data->user_email;
                                                }else{
                                                    $email = gArrayItem($admin,'user_email');
                                                }
                                                if($logged_user_id != $admin['ID']){
                                                    ?>
                                                    <div>
                                                        <input  type="checkbox" name="admin_id[]" value="<?php echo $admin['ID'] ?>" <?php if(wcrm_in_array($admin['ID'],$admin_ids)) echo 'checked' ?> >
                                                        <span class=" badge admin-initials-<?php echo $admin['ID']?>" style="font-size:100%;font-weight:normal;" >
                                                            <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'('.$email.')'  ?>        
                                                        </span>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="is_private mt-2" <?php if($task['admin_id'] != $logged_user_id) echo 'style="display:none"' ?>  >
                                        <input type="checkbox" name="is_private" value="1" <?php if($task['is_private'] == 1) echo 'checked' ?> > Private Task?
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group send_assignee_notification">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>send notification to assignee</label>
                                </div>
                                <div class="col-md-8"><input type="checkbox" name="send_notification" value="1" checked >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="completeTaskModal<?php echo $task['ID']?>" tabindex="-1" aria-labelledby="updateTaskDetailsLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width:550px">
            <form method="post">
                <input type="hidden" name="wcrm_action" value="complete_task">
                <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                <div class="modal-content" style="font-size:12px">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateTaskDetailsLabel">Mark This Task as Completed?</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Date Resolved</label>
                                </div>
                                <div class="col-md-8">
                                    <?php
                                    $dateresolve       = date("Y-m-d H:i:s");
                                    $dateresolve_date = date("Y-m-d",strtotime($dateresolve));
                                    $dateresolve_hour = date("H",strtotime($dateresolve));
                                    $dateresolve_min  = date("i",strtotime($dateresolve));

                                    ?>
                                    <div>
                                        <div class="field-with-icon float-left w-auto d-inline mr-1">
                                            <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="dateresolve_date" value="<?php echo wcrm_date_format($dateresolve_date) ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                                        </div>
                                        <div class="float-left mr-3 " style="display:inline;">
                                            <div class="timepicker2">
                                                <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                                                <select name="dateresolve_time_hr" class="form-control form-control-sm" >
                                                    <?php 
                                                    for($i = 0; $i < 24; $i++){
                                                        $hr = ($i < 10) ? '0'.$i : $i;
                                                        echo '<option value="'.$hr.'" ';
                                                        if($hr == $dateresolve_hour) echo ' selected ';
                                                        echo ' >';
                                                        echo $hr;
                                                        echo '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <span>:</span>
                                                <select name="dateresolve_time_min" class="form-control form-control-sm" >
                                                    <?php 
                                                    for($i = 0; $i < 60; $i++){
                                                        $min = ($i < 10) ? $min = '0'.$i : $i;
                                                        echo '<option value="'.$min.'" ';
                                                        if($min == $dateresolve_min) echo ' selected ';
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
                                <div class="col-md-4">
                                    <label>Comments</label>
                                </div>
                                <div class="col-md-8">
                                    <textarea name="comments" class="form-control form-control-sm"></textarea>
                                </div>
                            </div>
                            <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer (<?php echo $user->user_email ?>)</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="updateTaskAssigneeModal<?php echo $task['ID']?>" tabindex="-1" aria-labelledby="updateTaskDetailsLabel" aria-hidden="true">
        <div class="modal-dialog" style="max-width:550px">
            <form method="post">
                <input type="hidden" name="wcrm_action" value="update_task_details">
                <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                <div class="modal-content" style="font-size:12px">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateTaskDetailsLabel">Update Task Assignee</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Assign To</label>
                                </div>
                                <div class="col-md-8">
                                    <?php 
                                    $logged_user  = get_user(get_current_user_id());

                                    $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
                                    if(count($admin_ids) == 0 && $task['admin_id'] > 0) $admin_ids[] = $task['admin_id'];
                                    ?>
                                    <div class="border">
                                        <div style="max-height:200px;overflow-y:auto;padding:10px">
                                            <div><input  type="checkbox" name="admin_id[]" value="<?php echo get_current_user_id() ?>" <?php echo (wcrm_in_array($logged_user_id,$admin_ids,true)) ? 'checked' : '' ?> >
                                                <span class=" badge admin-initials-<?php echo get_current_user_id()?>" style="font-size:100%;font-weight:normal;" >You (<?php echo $logged_user->user_email ?>)</span></div>
                                            <?php 
                                            foreach($wcrm_admins as $admin){
                                                if(is_object(gArrayItem($admin,'data'))){
                                                    $data = $admin['data'];
                                                    $email = $data->user_email;
                                                }else{
                                                    $email = gArrayItem($admin,'user_email');
                                                }
                                                if($logged_user_id != $admin['ID']){
                                                    ?>
                                                    <div>
                                                        <input  type="checkbox" name="admin_id[]" value="<?php echo $admin['ID'] ?>" <?php if(wcrm_in_array($admin['ID'],$admin_ids)) echo 'checked' ?> >
                                                        <span class=" badge admin-initials-<?php echo $admin['ID']?>" style="font-size:100%;font-weight:normal;" >
                                                            <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'('.$email.')'  ?>        
                                                        </span>
                                                    </div>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group send_assignee_notification">
                            <div class="row">
                                <div class="col-md-4">
                                    <label>send notification to assignee</label>
                                </div>
                                <div class="col-md-8"><input type="checkbox" name="send_notification" value="1" checked >
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php
    if(count($inspection_data) > 0){
        $ctr = 0;
        //echo print_r_pre($inspection_data);
        foreach($inspection_data as $data){
            ?>

            <div class="modal fade" id="deleteInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="deleteInspectionDateLabel<?php echo gArrayItem($data,'ID') ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="delete_task_inspection">
                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>" >
                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteInspectionDateLabel<?php echo gArrayItem($data,'ID') ?>">Cancel Inspection Date</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-2">Cancel this inspection date: <?php echo gArrayItem($data,'date') ?></p>
                                <div class="form-group">
                                    <label><b>Comments:</b></label>
                                    <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                                </div>
                                <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>

                            </div>
                            <div class="modal-footer">
                                 <a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal fade" id="editInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="editInspectionDateLabel<?php echo $ctr  ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="edit_task_inspection">
                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>" >
                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editInspectionDateLabel<?php echo $ctr  ?>">Edit Inspection Date</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="inspection_dates_form">
                                    <div class="row mb-2">
                                        <div class="col-5"><b>Inspection Date</b></div>
                                        <div class="col-5"><b>Inspection Time</b></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5"><div><i class="fa fa-calendar-alt"></i> <input name="inspection_date" class="form-control form-control-sm datepicker2" type="text" value="<?php echo wcrm_date_format(gArrayItem($data,'date')) ?>"  ></div></div>
                                        <div class="col-5"><div><i class="fa fa-clock"></i> <input name="inspection_time" class="form-control form-control-sm timepicker3" type="text" value="<?php echo date('H:i',strtotime(gArrayItem($data,'date'))) ?>" ></div></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><b>Comments:</b></label>
                                    <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                                </div>
                                <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>

                            </div>
                            <div class="modal-footer">
                                <a href="#" data-dismiss="modal" style="margin-top:5px;margin-right:5px" >Cancel</a>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php 
            $ctr++;
        }
    }
    ?>
