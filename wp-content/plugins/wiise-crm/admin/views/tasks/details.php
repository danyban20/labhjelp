<?php 
global $wpdb, $foot_codes, $inspection_data, $product_quotes, $task_creator_id;

$product_quotes = [];

$pg_title   = 'Task Details';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$task_number    = GET_Request('id');
$task           = $this->tasks_class->get_task_by_num($task_number);

$company_name       = '';


if(gArrayItem($task,'ID') > 0){

    $wpdb->update('wcrm_tasks',['is_read' => 1],['ID' => gArrayItem($task,'ID')]);

    $task['is_read'] = 1;

    include('details-init.php');
    //echo $date_to_complete;

    //echo print_r_pre($activities);


    ?>


    <div class="row title_bar">
        <div class="col-md-9">
            <h2 class="mb-4 pg_title"><?php echo (gArrayItem($task,'task_type') == 'holidays') ? 'HomeOffice/holiday' : 'Task Case Ref.' ?> <span class="text-blue">#<?php echo $task_number ?></span></h2>
        </div>
        <div class="col-md-3 text-right">
            <?php if($logged_user_level != 'contact'){ ?>
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle btn-rounded pl-4 pr-4" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="fa fa-angle-down"></i></button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="z-index:9">
                        <a class="dropdown-item "  data-toggle="modal" data-target="#updateTaskDetailsModal<?php echo $task['ID']?>"  >Edit Details</a>
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateTaskDescriptionModal<?php echo $task['ID'] ?>" >Edit Description</a>
                        <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#writeComment">Comment</a>
                        <?php
                        if(count($activities) > 0){
                            $activity_2 = ['ID' => 0,'is_activity' => 0];
                            $activity_2['is_activity'] = 0;
                            include('activities-box-action-links.php');
                        }
                        ?>
                        <hr class="mb-1 mt-1">
                        <a class="dropdown-item btnMarkPending"  data-target="#completeTask" data-task_id="<?php echo $task_id ?>"  >Mark as Pending</a>
                        <a class="dropdown-item btnCompleteTask"  data-target="#completeTask" data-task_id="<?php echo $task_id ?>"  >Complete Task</a>
                        <?php if($task_status == 'deleted'){
                            ?>
                            <a class="dropdown-item btnForceDeleteTask" data-task_id="<?php echo $task['ID'] ?>" href="#"  >Permanently Delete Task</a>
                        <?php }else{ ?>
                            <a class="dropdown-item btnArchiveTask" data-task_id="<?php echo $task['ID'] ?>" href="#"  >Archive Task</a>
                            <?php 
                        }
                        ?>
                        <a class="dropdown-item btnAddToDeviceCalendar" data-task_id="<?php echo $task['ID'] ?>" href="<?php echo wcrm_admin_url().'?wcrm_action=add_to_device_calendar&id='.$task['ID'] ?>"  >Add to Device Calendar</a>
                    </div>
                </div>                            
            <?php } ?>
        </div>
    </div>
    <div class="topboxes">
        <div class="position-relative">
            <div class="boxes" style="overflow:visible !important;">
                <div class="box">
                    <div>
                        <h5><?php echo ($task_type == 'recurring') ? 'Scheduled' : 'Received' ?></h5>
                        <h4 data-toggle="tooltip" title="<?php echo $date_received->format("j M Y") ?>"><?php echo $date_received->format("j M Y") ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Duration time</h5>
                        <h4 data-toggle="tooltip" title="<?php echo $duration.' '.$duration_type ?>"><?php echo $duration.' '.$duration_type ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Last Action</h5>
                        <h4 data-toggle="tooltip" title="<?php echo $last_action_name ?>"><?php echo $last_action_name ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Action</h5>
                        <h4 data-toggle="tooltip" title="<?php echo wcrm_get_status_name_text($last_action_type) ?>"><?php echo wcrm_get_status_name_text($last_action_type) ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Resolved</h5>
                        <h4 data-toggle="tooltip" title="<?php echo ($task_status == 'task_completed') ? 'Yes' : 'Not Yet' ?>"><?php echo ($task_status == 'task_completed') ? 'Yes' : 'Not Yet' ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div  data-toggle="tooltip" title="Click to Edit">
                        <a href="#" class="" data-toggle="modal" data-target="#updateTaskAssigneeModal<?php echo $task_id ?>" style="max-height: 40px;overflow:hidden">
                            <h5>Assigned To  <i class="fa fa-angle-down"></i></h5>
                            <h4  ><?php echo $assignee_html ?></h4>
                        </a>
                    </div>
                </div>
                <div class="box">
                    <div  data-toggle="tooltip" title="Click to Edit">
                        <h5>Status</h5>
                        <div class="dropdown dropdown-status">
                            <h4 class="btn btn-plain dropdown-toggle btn-sm w-100 m-0 p-0" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-status="<?php echo $status ?>" ><span class="status-badge status-<?php echo $task_status ?>" ><?php echo wcrm_get_status_name_text($task_status) ?></span></h4>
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
                    </div>
                </div>


            </div>
            <div class="action">
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle btn-rounded pl-4 pr-4" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="fa fa-angle-down"></i></button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="z-index:9">
                        <a class="dropdown-item " href="#" data-toggle="modal" data-target="#updateTaskDetailsModal<?php echo $task['ID']?>"   >Edit Details</a>
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateTaskDescriptionModal" >Edit Description</a>
                        <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#writeComment">Comment</a>
                        <?php
                        if(count($activities) > 0){
                             $activity_2 = ['ID' => 0,'is_activity' => 0];
                            $activity_2['is_activity'] = 0;

                            include('activities-box-action-links.php');
                        }
                        ?>
                        <hr class="mb-1 mt-1">
                        <a class="dropdown-item btnMarkPending"  data-target="#completeTask" data-task_id="<?php echo $task_id ?>"  >Mark as Pending</a>
                        <a class="dropdown-item btnCompleteTask"  data-target="#completeTask" data-task_id="<?php echo $task_id ?>"  >Complete Task</a>
                        <?php if($task_status == 'deleted'){
                            ?>
                            <a class="dropdown-item btnForceDeleteTask" data-task_id="<?php echo $task['ID'] ?>" href="#"  >Permanently Delete Task</a>
                        <?php }else{ ?>
                            <a class="dropdown-item btnDeleteTask" data-task_id="<?php echo $task['ID'] ?>" href="#"  >Delete Task</a>
                            <?php 
                        }
                        ?>
                    </div>

                </div>                            
            </div>
        </div>
    </div>
    <div class="task_detail_wrap">
        <div class="details-1">
            <div class="scrollwrap" style="overflow-x:visible !important">
                <div id="product_quotes_holder"></div>
                <?php
                if(count($inspection_data) > 0 || $scheduled != ''){
                    ?>
                    <div class="card inspection_details">
                        <div class="card-header"><h4 class="card-title mb-0">Schedule</h4></div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th style="width:20px">&nbsp;</th>
                                </tr>
                                <?php

                                if($scheduled != ''){

                                    ?>
                                    <tr>
                                        <td><?php echo $scheduled ?></td>
                                        <td>Added</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <?php

                                }

                                $ctr = 0;
                                //echo print_r_pre($inspection_data);
                                foreach($inspection_data as $data){
                                    $i_status = gArrayItem($data,'status');
                                    if($i_status == 'manual') $i_status = 'added';
                                    if($i_status == 'approve') $i_status = 'approved';
                                    if($i_status == 'decline') $i_status = 'declined';
                                    ?>
                                    <tr>
                                        <td>
                                            <a href="#"  data-toggle="openDetail" data-target="#detail<?php echo gArrayItem($data,'activity_id')?>" data-toggle="openDetail" data-target="#detailgArrayItem($data,'activity_id')" >
                                                <?php echo wcrm_date_format($data['date']) ?>                                                
                                            </a>
                                        </td>
                                        <td><?php echo wcrm_get_status_name_text($i_status) ?></td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                                                    <?php
                                                    if($i_status == 'completed'){
                                                    }elseif($i_status == 'approved' || $i_status == 'approved_admin' || $i_status == 'added'){
                                                        ?>
                                                        <a class="dropdown-item"  href="#" data-toggle="modal" data-target="#editInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" >Edit</a>
                                                        <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#complete_inspection_<?php echo gArrayItem($data,'activity_id').'_'.$ctr ?>" >Complete</a>
                                                        <?php
                                                    }elseif($i_status == 'declined'){
                                                    }else{
                                                        ?>
                                                        <a class="dropdown-item"  href="#" data-toggle="modal" data-target="#editInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" >Edit</a>
                                                        <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#complete_inspection_<?php echo gArrayItem($data,'activity_id').'_'.$ctr ?>" >Complete</a>
                                                        <?php
                                                    }
                                                    ?>
                                                    <a class="dropdown-item" data-toggle="modal" data-target="#deleteInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" href="#"  >Cancel</a>
                                                </div>
                                            </div>                            
                                        </td>
                                    </tr>
                                    <?php
                                    ob_start();
                                    ?>

                                    <div class="modal fade" id="inspectionDateApprovedModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="inspectionDateApprovedLabel<?php echo gArrayItem($data,'ID') ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <form method="post">
                                                <input type="hidden" name="wcrm_action" value="manually_approve_task_inspection">
                                                <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                                <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>">
                                                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="inspectionDateApprovedLabel<?php echo gArrayItem($data,'ID') ?>">Approve Inspection Date</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-4"><h5>Inspection Date: <?php echo $data['date'] ?></h5></div>
                                                        <div class="form-group">
                                                            <label>Write Comment:</label>
                                                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <?php
                                    $foot_codes .= ob_get_clean();
                                    $ctr++;
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                    <?php
                }
                ?>
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Case Description</h4></div>
                            <div class="col-3 text-right"><a href="#" data-toggle="modal" data-target="#updateTaskDescriptionModal<?php echo $task_id ?>"><i class="fas fa-pencil-alt" title="Edit Description"></i></a></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div><b>Subject:</b></div>
                        <div class="mb-4"><?php echo $task_subject ?></div>
                        <div><b>Description:</b></div>
                        <?php echo nl2br(stripslashes($task_description)) ?>
                    </div>
                </div>
                <?php
                if(gArrayItem($task,'task_type') == 'recurring') {
                    ?>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Recurring Task</h4>
                        </div>

                        <div class="card-body text-left ">
                            <div class="mb-4"><b>Schedule:</b> <?php echo wcrm_get_task_display_date($task) ?></div>
                            <table class="table table-sm">
                                <tbody id="other_recurring_tasks">
                                    <tr>
                                        <th>Date</th>
                                        <th>Assigned To</th>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-center"><a href="#" onclick="loadRecurringTasks();return false;" >Load more</a></div>
                        </div>
                    </div>
                    <?php
                }
                ?>

            </div>
                <?php 
                if(count($other_cases) > 0){
                    ?>
                    <div class="card">
                        <div class="card-header"><h4 class="card-title mb-0">Other Cases</h4></div>
                        <div class="card-body text-left other_cases">
                            <ul>
                                <?php 
                                foreach($other_cases as $case){
                                    $task_number = wcrm_get_task_number($case)
                                    ?>
                                    <li>
                                        <a href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" target="_blank" >
                                            <i class="fa fa-calendar-alt"></i>
                                            <?php echo gArrayItem($case,'subject') ?>
                                        </a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </div>
                    <?php
                }
                ?>
         </div>
        <div class="details-2">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Activity</h4></div>
                <div class="card-body" style="padding-bottom:50px">
                    <?php
                    if(count($activities) > 0){
                        $has_pinned = false;
                        ob_start();
                        include('activities.php');
                        include('activities-box-actions.php');
                        $activities_html = ob_get_clean();

                        echo '<div id="activities" ';
                        if($has_pinned) echo ' class="has_pinned" ';
                        echo ' >';
                        echo $activities_html;
                        echo '</div>';
                        include('activities-action_wall.php');

                        /*
                        ?>
                        <div class="activity-action" id="wall_action" style="padding:15px 15px 0px 15px;position:absolute;bottom:10px;left:0;width:100%" >
                            <div class="action-btn">
                                <div>
                                    <button data-toggle="openWriteComment" data-target="#wall_write_comment" class="btn btn-secondary">Add Comment</button>
                                    <div class="dropdown">
                                        <a href="#" class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></a>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item"  href="#" data-toggle="openWriteComment" data-target="#wall_write_comment">Comment</a>
                                            <?php echo $action_dropdown ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="collapse detailSubReply ml-0" id="wall_write_comment" data-parent_id="0">
                                <div class="card mb-0">
                                    <div class="card-header position-relative">
                                        <h4 class="card-title mb-0">Write Comment</h4>
                                        <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="closeWriteComment" data-target="#wall_action"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                                    </div>
                                    <div class="card-body">                    
                                        <form method="post">
                                            <input type="hidden" name="wcrm_action" value="save_task_comment">
                                            <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                            <input type="hidden" name="parent_id" value="">
                                            <div class="form-group">
                                                <textarea name="comments" class="form-control form-control-sm bg-white" style="min-height: 150px;"></textarea>
                                            </div>
                                            <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                                            <div class="mt-4">
                                                <button class="btn btn-primary" >Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        */
                    }else{
                        echo '<div class="alert alert-warning" >No data found.</div>';
                        ?>
                            <div class="border rounded p-3 mb-3 position-relative">
                                <form method="post">
                                    <input type="hidden" name="wcrm_action" value="save_task_comment">
                                    <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                    <input type="hidden" name="parent_id" value="0">
                                    <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                                    <div class="form-group">
                                        <label>Write Comment:</label>
                                        <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                                    </div>
                                    <?php 
                                    $customer_id = gArrayItem($task,'user_id');
                                    if($customer_id > 0){
                                        $user = get_user_by('ID',$customer_id,true);

                                        $reply_to_emails = json_decode(gArrayItem($task,'reply_to_emails'),true);
                                        if(!is_array($reply_to_emails))$reply_to_emails = [];

                                        $cc_emails = json_decode(gArrayItem($task,'cc_emails'),true);
                                        if(!is_array($cc_emails))$cc_emails = [];

                                        if(is_array($reply_to_emails) && count($reply_to_emails) > 0){
                                            $reply_to_emails   = wcrm_removeEmails($reply_to_emails,$user->user_email);
                                            if(is_array($cc_emails) && count($cc_emails) > 0){
                                                $cc_emails   = wcrm_removeEmails($cc_emails,$reply_to_emails);
                                                $cc_emails = array_merge($cc_emails,$reply_to_emails);
                                            }
                                        }
                                        ?>
                                        <p><input type="checkbox" name="send_email" value="1" > Send Email to Customer (<?php echo $user->user_email ?>)</p>
                                        <?php if(!is_array($cc_emails))$cc_emails = []; ?>
                                        <p><input type="checkbox" name="send_cc_email" value="1" > Send CC to <input type="text" name="cc_emails" class="form-control form-control-sm d-inline " style="width:calc(100% - 100px);font-size:12px" value="<?php echo implode(", ",$cc_emails) ?>" ></p>
                                        <?php 
                                    }
                                    ?>
                                    <div class="mt-4">
                                        <button class="btn btn-primary" >Submit</button>
                                    </div>
                                </form>
                            </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php 
        $user_id        = $task['user_id'];
        $edit_link      = wcrm_admin_url('customers/edit').'/?id='.$task['user_id'];

        $company_id     = gArrayItem($task,'company_id');

        if($company_id == 0 && gArrayItem($task,'user_id') > 0){
            $company_id     = get_user_meta($task['user_id'],'company_id',true);
            $edit_link      = wcrm_admin_url('companies/edit').'/?id='.$company_id;
        }

        ?>
        <div class="details-3">
            <div class="scrollwrap" style="overflow-x:visible !important">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Case Details</h4></div>
                            <div class="col-3 text-right"><a href="#" class=""  data-toggle="modal" data-target="#updateTaskDetailsModal<?php echo $task['ID']?>" ><i class="fas fa-pencil-alt" title="Edit Details"></i></a></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>ID:</b></label>
                            <div class="d-inline"><?php echo $task_number ?></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Status:</b></label>
                            <div class="d-inline"><?php echo wcrm_get_status_name_text($task_status) ?></div>
                        </div>

                        <div class="form-group mb-1">
                            <label class="mb-0 float-left mr-1"><b>Service Type:</b></label>
                            <div class="d-inline">
                                <?php 
                                echo $task_service_type
                                ?>
                            </div>
                            <form method="post" class="formCheck" id="formUpdateTaskType">
                                <input type="hidden" name="wcrm_action" value="update_service_type">
                                <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                <input type="hidden" name="service_type_id" value="<?php echo $default_service_type ?>" >
                                <input type="hidden" name="default_service_type" value="<?php echo $default_service_type ?>">
                                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                            </form>
                            <div style="clear:both"></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Received:</b></label>
                            <div class="d-inline"><?php echo wcrm_date_format(gArrayItem($task,'datereceived'),false).' '.date("H:i",strtotime(gArrayItem($task,'datereceived'))) ?></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Date To Complete:</b></label>
                            <div class="d-inline"><?php echo ($date_to_complete != '0000-00-00 00:00:00' && $date_to_complete != '') ? wcrm_date_format($date_to_complete,false) : '' ?></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Date Resolved:</b></label>
                            <div class="d-inline"><?php echo ($dateresolved != '0000-00-00 00:00:00' && $dateresolved != '') ? wcrm_date_format($dateresolved,false) : '' ?></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Created by:</b></label>
                            <div class="d-inline"><?php 
                                foreach($wcrm_admins as $admin){
                                    if(gArrayItem($admin,'ID') == $task_creator_id){
                                        echo '<a href="'.wcrm_admin_url('admins/edit').'?id='.$task_creator_id.'" target="_blank">'.gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').'</a>' ;
                                    }
                                }
                            ?></div>
                        </div>
                        <div class="form-group mb-0">
                            <label class="mb-0"><b>Assigned To:</b></label>
                            <div class="d-inline">
                                <?php 
                                //echo ($assignee_link != '') ? '<a href="'.$assignee_link.'" target="_blank" >' : '';
                                echo $assignee_name;
                                //echo ($assignee_link != '') ? '</a>' : '';
                                ?>                                                
                            </div>
                        </div>
                    </div>
                </div>
                <?php if(gArrayItem($task,'task_type') != 'holidays'){ ?>
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-9"><h4 class="card-title mb-0">Customer Details</h4></div>
                                <div class="col-3 text-right"></div>
                            </div>
                        </div>
                        <div class="card-body text-left">
                            <?php 
                            $company_ids2 = [];
                            $user_ids = json_decode(gArrayItem($task,'user_ids'),true);
                            if(!is_array($user_ids)) $user_ids = [];

                            if(count($user_ids) == 0 && $user_id > 0)$user_ids[] = $user_id; 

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

                                echo '<div class="border position-relative p-2 mb-4">';

                                echo '<a href="#" target="_blank" data-toggle="modal" style="position:absolute;top:5px;right:5px;" class="btnRemoveCustomer" data-user_id="'.$user_id.'" data-customer_name="'.$customer_firstname2.' '.$customer_lastname .'" ><i class="fa fa-trash" title="Remove Customer User"></i></a>';

                                echo '<p class="mb-2"><b>Customer Name</b><br>';
                                echo ($prefix != '') ? $prefix.' ' : '';
                                echo $customer_firstname2.' '.$customer_lastname.' '.$suffix;
                                echo '</p>';
                                echo '<p class="mb-2"><b>Username</b><br>';
                                echo '<a href="'.wcrm_admin_url('customers/edit').'/?id='.$task['user_id'].'" target="_blank" >'.$customer_email.'</a>';
                                echo '</p>';
                                echo '<p class="mb-2"><b>Address</b><br>';
                                echo $address;
                                echo '</p>';

                                if($customer_company_id > 0){
                                    $company_name_txt = 'Not Found';
                                    $company = get_post($customer_company_id);
                                    if($company){
                                        $company_name       = $company->post_title;
                                        $company_name_txt   = '<a href="'.wcrm_admin_url('companies/edit').'?id='.$company_id.'" target="_blank" >'.$company_name.'</a>';
                                    }
                                    echo '<a href="#" target="_blank" data-toggle="modal" style="position:absolute;top:5px;right:5px;" class="btnRemoveCompany" data-company_id="'.$customer_company_id.'" data-company_name="'.$company_name.'" ><i class="fa fa-trash" title="Remove Company"></i></a>';
                                    echo '<p class="mb-2"><b>Company Name</b><br>'.$company_name_txt.'</p>';

                                }

                                echo '</div>';

                                $company_name_txt   = '-';
                                $company_address    = '-';

                            }


                            $company_ids = json_decode(gArrayItem($task,'company_ids'),true);
                            if(!is_array($company_ids)) $company_ids = [];

                            if(count($company_ids) == 0 && $company_id > 0)$company_ids[] = $company_id; 

                            $company_name = 'NONAME';

                            foreach($company_ids as $company_id){
                                $found = false;
                                foreach($company_ids2 as $company_id2){
                                    if($company_id2 == $company_id) $found = true;
                                }
                                if(!$found){
                                    if($company_id > 0){
                                        $company = $this->companies_class->get_company($company_id);
                                        if($company){

                                            $company_name       = gArrayItem($company,'post_title');
                                            $company_name_txt   = '<a href="'.wcrm_admin_url('companies/edit').'?id='.$company_id.'" target="_blank" >'.$company_name.'</a>';
                                            
                                            $company_data = json_decode(gArrayItem($company,'post_content'),true);
                                            if(!is_array($company_data)) $company_data = [];

                                            $company_address = '';
                                            $company_address .= (gArrayItem($company_data,'address_1') != '') ? gArrayItem($company_data,'address_1').'<br>' : '';
                                            $company_address .= (gArrayItem($company_data,'address_2') != '') ? gArrayItem($company_data,'address_2').'<br>' : '';
                                            $company_address .= (gArrayItem($company_data,'city') != '') ? gArrayItem($company_data,'city').',' : '';
                                            $company_address .= (gArrayItem($company_data,'state') != '') ? gArrayItem($company_data,'state').'<br>' : '';
                                            $company_address .= (gArrayItem($company_data,'postalcode') != '') ? gArrayItem($company_data,'postalcode').'<br>' : '';
                                            $company_address .= (gArrayItem($company_data,'phone_number') != '') ? gArrayItem($company_data,'phone_number').'<br>' : '';

                                        }
                                    }

                                    echo '<div class="border position-relative p-2 mb-4">';

                                    echo '<a href="#" target="_blank" data-toggle="modal" style="position:absolute;top:5px;right:5px;" class="btnRemoveCompany" data-company_id="'.$company_id.'" data-company_name="'.$company_name.'" ><i class="fa fa-trash" title="Remove Company"></i></a>';
                                    echo '<p class="mb-2"><b>Company Name</b><br>'.$company_name_txt.'</p>';
                                    echo '</p>';

                                    echo '<p class="mb-2"><b>Address</b><br>'.$company_address.'</p>';
                                    echo '</div>';
                                }
                            }
                            ?>
                            <div class="text-center">
                                <a href="#" target="_blank" data-toggle="modal" data-target="#addCustomerModal<?php echo $task['ID'] ?>" >
                                    <i class="fa fa-plus" title=""></i> Add Customer/Company
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
                <?php 
                if(count($history_entries) > 0){
                    ?>
                    <div class="card task_history">
                        <div class="card-header"><h4 class="card-title mb-0">History</h4></div>
                        <div class="card-body text-left ">
                            <table class="table table-sm">
                                <tr>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                                <?php
                                foreach($history_entries as $history){
                                    ?>
                                    <tr>
                                        <td><?php echo wcrm_date_format($history['dateadded']) ?></td>
                                        <td>
                                            <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $history['activity_id'] ?>" >
                                                <?php echo wcrm_get_action_shot_title(gArrayItem($history,'action')) ?>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
                                    $ctr++;
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                    <?php
                }
                ?>
           </div>
        </div>
        <div class="details-4" style="display: none;">
            <div class="activityActionBoxes" ><?php echo $details_4_html ?></div>
        </div>
    </div>

    <?php
    if(count($product_quotes) > 0){
        ?>
        <div class="card" id="product_quotes_box">
            <div class="card-header"><h4 class="card-title mb-0">Product Quotes</h4></div>
            <div class="card-body">
                <?php 
                $ctr = 0;
                foreach($product_quotes as $quote){
                    $details = json_decode(gArrayItem($quote,'details'),true);
                    if(is_array($details)){
                        $date   = gArrayItem($quote,'dateadded');
                        $prods  = gArrayItem($quote,'products');


                        if(is_array($prods)){
                            ?>
                            <div class="products_request_tbl_3">
                                <div class="row">
                                    <div class="col-6">Product Quote <?php echo $ctr+1 ?></div>
                                    <div class="col-4"><?php echo date("d-m-Y",strtotime($date)) ?></div>
                                    <div class="col-2">
                                        <div class="dropdown">
                                            <button class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                                <a class="dropdown-item" data-toggle="openDetail" data-target="#detail<?php echo $quote['ID'] ?>" href="#"  >View</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th><div>Product Name</div></th>
                                            <th style="width:50px"><div>Qty</div></th>
                                            <th style="width:50px"><div>Total</div></th>
                                        </tr>
                                    </thead>
                                    <tbody class="styled">
                                        <?php
                                        $total = 0;
                                        foreach($prods as $prod){
                                            echo '<tr>';
                                            echo '<td>'.gArrayItem($prod,'product_name').'</td>';
                                            echo '<td>'.gArrayItem($prod,'qty').'</td>';
                                            $amount = floatval(gArrayItem($prod,'prodPrice')) * intval(gArrayItem($prod,'qty'));
                                            $total += $amount;
                                            echo '<td>'.number_format($amount,2).'</td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td>&nbsp;</td>
                                            <td>&nbsp;</td>
                                            <td><b><?php echo number_format($total,2) ?></b></td>

                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <?php

                            $ctr++;

                            if($ctr < count($product_quotes)) echo '<br>';

                        }

                    }
                }
                ?>

            </div>
        </div>
        <?php
    }
    ?>

<div style="display:none" >
    <form id="formCompleteTask<?php echo $task_id ?>" method="post">
        <input type="hidden" name="wcrm_action" value="complete_task">
        <input type="hidden" name="task_id" value="<?php echo $task_id?>">
        <input type="hidden" name="active_date" value="<?php echo $active_date?>">
    </form>
    <form id="formMarkPending<?php echo $task_id ?>" method="post">
        <input type="hidden" name="wcrm_action" value="mark_task_pending">
        <input type="hidden" name="task_id" value="<?php echo $task_id?>">
        <input type="hidden" name="status" value="pending">
       <input type="hidden" name="active_date" value="<?php echo $active_date?>">
    </form>
</div>

    <?php  
    ob_start(); 
    include('details-styles.php');
    $head_codes .= ob_get_clean(); 
    ?>


    <?php  
    ob_start(); 

    global $wcrm_configs,$footer_codes;
    include('details-modals.php');
    include('details-scripts.php');
    ?>
    <script>
        $(document).ready(function (){

        });
    </script>
    <?php
    $footer_codes .= ob_get_clean(); 

}else{
    ?>
    <div class="alert alert-danger">Task Not Found!</div>
    <?php
}
?>
