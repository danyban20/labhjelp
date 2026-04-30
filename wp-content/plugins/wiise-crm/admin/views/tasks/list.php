<?php
global $wpdb;

if(GET_Request('filter') == 'archived'){
$pg_title   = 'Archived Tasks';

}else{
$pg_title   = 'Task Management';
}
//wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => '#', 'add_txt' => '<i class="fa fa-plus" ></i> Add New Case', 'add_attr' => 'data-target="#addTaskModal" data-toggle="modal"']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$per_page           = 30;
$pgnum              = (GET_Request('page') > 0) ? GET_Request('page') : 1;

$filter             = ['per_page' => 30, 'pgnum' => $pgnum, 'return_total' => 1];


if(GET_Request('admin_id')) $filter['admin_id'] = GET_Request('admin_id');
if(GET_Request('user_id'))  $filter['user_id'] = GET_Request('user_id');
if(GET_Request('filter'))   $filter['filter'] = GET_Request('filter');
if(GET_Request('company_id'))  $filter['company_id'] = GET_Request('company_id');

//$filter['holidays_only'] = intval(GET_Request('filter'))

$filter['sortby']  =  (GET_Request('sortby') != '') ? GET_Request('sortby') : 'datereceived'; 
$filter['sortpos']  =  (GET_Request('sortpos') != '') ? GET_Request('sortpos') : 'desc'; 

$logged_user_level = wcrm_get_logged_user_level();
if($logged_user_level == 'contact'){
    $filter['user_id'] = get_current_user_id();
}


$data               = $this->tasks_class->get_tasks($filter);
$tasks           = gArrayItem($data,'tasks');
$total_tasks     = gArrayItem($data,'total_tasks');


$admin_ids = [];
foreach($tasks as $task){
    if(gArrayItem($task,'admin_id') > 0) array_push($admin_ids,gArrayItem($task,'admin_id'));
}



$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'today_only' => 1]));
$today_only         = gArrayItem($data2,'total_tasks');


$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'active_only' => 1]));
$active_only        = gArrayItem($data2,'total_tasks');

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'unresolved_only' => 1]));
$unresolved_only    = gArrayItem($data2,'total_tasks');

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'resolved_only' => 1]));
$resolved_only      = gArrayItem($data2,'total_tasks');

$data2              = $this->tasks_class->get_tasks(array_merge($filter,['total_only' => 1, 'overdue_only' => 1]));
$overdue_only      = gArrayItem($data2,'total_tasks');

//echo print_r_pre($data);

ob_start();
?>
<style>
.row-highlight {
    background-color: #fff3cd !important; /* light yellow */
    transition: background-color 1.5s ease;
}
    .table-wcrm tr.status-unread{
        font-weight:bold !important
    }
    .table-wcrm tr.status-unread .actions{
        font-weight: normal !important;
    }

    .topboxes .boxes > div > div {
        background-color: #fffbf5;
        color: #000;
    }

    .topboxes .boxes > div h4{
        color: #f06d0b;
    }

    .search_btns{
        margin-bottom: 15px;
    }
    .search_btns .btn{
        font-size: 16px;
        margin-right:15px;
        padding:6px 22px;
        font-weight: 400;
        border-radius: 10px;
    }

    .task_link{
        cursor: pointer;
    }

    .table-wcrm  tr td{
        position: relative;
        background-color: transparent;
        transition: background-color 0.5s ease;
    }
    .table-wcrm  tr td.arrow {
        vertical-align: middle;
        width: 15px;
    }
    .table-wcrm  tr td > div{
        max-height:40px !important;
        overflow: hidden;
    }
    .table-wcrm tr td .dropdown{
        overflow: visible;
    }
    .table-wcrm tr td .subject{
        text-overflow: ellipsis;
        text-wrap: nowrap;
        max-width:250px;
    }
    .table-wcrm  tr td:hover .arrow{
        background-color: #E2F2FE;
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
    .table-wcrm .btn{
        padding-top:0;
        padding-bottom: 0;
        line-height: 1;
    }

    .flag-critical{
        color:#ff0000;
    }
    .flag-high{
        color:#FD780D;
    }
    .flag-medium{
        color:#FFF0CC;
    }
    .flag-normal{
        color:#999;
    }
    .f-action-bar{

    }

    .action_toolbar_wrap {
        position: fixed;
        left: 50%;
        bottom: 10px;
        transform: translateX(-50%); /* center horizontally */
        z-index: 99;
    }
    .action_toolbar{
        background-color: #027BFF;
        color:#fff;

        transform: translateX(-50%);
        z-index: 999; /* optional */         
        border-radius: 10px;
        padding: 10px 30px;
        border:1px solid #ccc;

        transform: translateY(120%);
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .action_toolbar.show {
        transform: translateY(0);
    }
    .action_toolbar .btn{
        font-size: 12px;
        color:#fff !important;
        background-color: transparent !important;
        border-color: transparent !important;
    }
    .action_toolbar .btnCreateTask.active{
        border:1px solid #fff !important;
    }
    .action_toolbar .btn:hover{
        border:1px solid #fff !important;
    }
    .action_toolbar .btnCreateTask.active,.action_toolbar .btnCreateTask:hover{
        color:#000 !important;
        border:1px solid #000 !important;
    }
    .action_toolbar .clear{
        display: inline-block;
        width: 1px;
        height: 26px;
        background: #ccc;
        vertical-align: middle;
    }    
    .action_toolbar .btn-primary{
        background-color: #142D46 !important;
    }

    .clickable-td {
        position: relative !important;
        padding: 0 !important;
        min-height: 53px;
    }

    .td-link {
        left: 0;
        right: 0;
        display: block;
        height: 100%;
    }

    .cell-content {
        padding: 4px7px;
    }
    .table-wcrm tr td .subject{
        overflow: hidden;
    }
    .clickable-td a:hover, .clickable-td a:hover div{
        text-decoration:none !important;
    }
    .table-wcrm .num_actions{
        background-color: #FD780E;
        color:#fff;
        line-height: ;
        font-size: 14px;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        line-height: 28px;
        text-align: center;
    }
    .table-wcrm .num_actions:hover{
        color:#fff;
    }
    .table-wcrm tr:hover td.arrow i{
        color:#142D45;
    }
</style>
<?php 
$head_codes = ob_get_clean();
?>

    <div class="row title_bar">
        <div class="col-md-9">
            <h2 class="mb-4 pg_title"><?php echo $pg_title ?></h2>
        </div>
        <div class="col-md-3 text-right">
            <a href="#" class="btn btn-primary" data-target="#addTaskModal" data-toggle="modal"><i class="fa fa-plus"></i> Add New Task</a>
        </div>
    </div>


    <div class="topboxes">
        <div class="position-relative">
            <div class="boxes">
                <div class="box">
                    <div>
                        <h5>New Today</h5>
                        <h4><?php echo ($today_only > 1) ? $today_only.' Cases' : $today_only.' Case' ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Active Cases</h5>
                        <h4><?php echo ($active_only > 1) ? $active_only.' Cases' : $active_only.' Case' ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Average Time</h5>
                        <h4><?php echo wcrm_get_average_task_duration() ?> Days</h4>
                    </div>
                </div>
                <div class="box" style="display:none">
                    <div>
                        <h5>Overdue</h5>
                        <h4><?php echo ($overdue_only > 1) ? $overdue_only.' Cases' : $overdue_only.' Case' ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Un-resolved</h5>
                        <h4><?php echo ($unresolved_only > 1) ? $unresolved_only.' Cases' : $unresolved_only.' Case' ?></h4>
                    </div>
                </div>
                <div class="box">
                    <div>
                        <h5>Solved</h5>
                        <h4><?php echo ($resolved_only > 1) ? $resolved_only.' Cases' : $resolved_only.' Case' ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <div class="msgwrap"></div>
    <?php 
    $filter = GET_Request('filter');
    ?>
    <div class="search_btns">
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=all' ?>"  class="btn <?php echo ($filter == 'all') ? 'btn-blue' : 'btn-white' ?> mb-2" >ALL</a>
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=new' ?>"  class="btn <?php echo ($filter == 'new') ? 'btn-blue' : 'btn-white' ?> mb-2" >NEW</a>
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=need_action' ?>"  class="btn <?php echo ($filter == 'need_action') ? 'btn-blue' : 'btn-white' ?> mb-2" >NEED ACTION</a> 
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=completed' ?>"  class="btn <?php echo ($filter == 'completed') ? 'btn-blue' : 'btn-white' ?> mb-2" >COMPLETED</a> 
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=only_email' ?>"  class="btn <?php echo ($filter == 'only_email') ? 'btn-blue' : 'btn-white' ?> mb-2" >ONLY EMAIL</a> 
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=only_web' ?>"  class="btn <?php echo ($filter == 'only_web') ? 'btn-blue' : 'btn-white' ?> mb-2" >ONLY WEB</a> 
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=archived' ?>"  class="btn <?php echo ($filter == 'archived') ? 'btn-blue' : 'btn-white' ?> mb-2" >ARCHIVED</a> 
        <a href="<?php echo wcrm_admin_url('tasks/list').'?filter=holidays' ?>"  class="btn <?php echo ($filter == 'holidays') ? 'btn-blue' : 'btn-white' ?> mb-2" >HomeOffice/Holidays</a> 
    </div>

    <form method="post" id="formTasks" style="overflow:auto">
        <div class="table-scroll drag-scroll">
            <table class="table-wcrm">
                <thead>
                    <tr>
                        <th style="width:20px"><div><input name="checkAll" type="checkbox" value="1" ></div></th>
                        <th class="text-left"><div> Task #</div></th>
                        <th class="text-left" style="width:30%"><div data-toggle="tooltip" title=" Subject of the case">Subject</div></th>
                        <th class="text-left"><div data-toggle="tooltip" title="Customer details of sender">Customer</div></th>
                        <th class="text-left"><div style="width: 150px;text-align: center;display: block;vertical-align: top;line-height: 42px;"><span data-toggle="tooltip" title="Assigned Users">Assigned</span></div></th>
                        <th class="text-left"><div><span data-toggle="tooltip" title="Actions"><i class="fa fa-gear"></i></span></div></th>
                        <th class="text-left" style="width:120px"><div data-toggle="tooltip" title="Date of receivement"><?php echo wcrm_list_sort_header(wcrm_admin_url('tasks/list') , 'Received','received',1) ?></div></th>
                        <th class="text-left" style="width:250px"><div data-toggle="tooltip" title=" Type of service case">Type</div></th>
                        <th class="text-left"><div>Due</div></th>
                        <th class="text-center"><div class="text-center" style="width:120px"><?php echo wcrm_list_sort_header(wcrm_admin_url('tasks/list') , 'Last Updated','last_updated',0) ?></div></th>
                        <th class="text-center"><div class="text-center" data-toggle="tooltip" title=" Status of the case"><?php echo wcrm_list_sort_header(wcrm_admin_url('tasks/list') , 'Status','status',0) ?></div></th>
                        <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                        <th class="text-right" style="width:30px"><div class="pl-0">&nbsp;</div></th>
                        <th><div class="pl-0">&nbsp;</div></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $tasks_class = new wcrmTasks;
                    foreach($tasks as $task){
                        $status = wcrm_get_task_status($task);
                        $task_id    = gArrayItem($task,'ID');
                        $num_actions = $tasks_class->count_actions($task_id);
                        if($status != 'task_completed'){
                            include('task-list-item.php');
                        }
                    }
                    foreach($tasks as $task){
                        $status = wcrm_get_task_status($task);
                        if($status == 'task_completed'){
                            include('task-list-item.php');
                        }
                    }
                    ?>
                </tbody>
            </table>
            <div id="new_admin_ids_Wrap" style="display:none"></div>
        </div>
        <div class="pagination">
            <?php echo renderPagination($total_tasks,$per_page,$pgnum); ?>
        </div>
        <div class="action_toolbar_wrap">
            <div class="action_toolbar">
                <span class="d-inline">with Selected:</span>
                <select name="wcrm_action" class="form-control form-control-sm d-inline w-auto">
                    <option value="">select action</option>
                    <?php if(GET_Request('filter') == 'archived'){  ?>
                        <option value="force_delete_selected_task">Permanently Delete Selected</option>
                    <?php }else{ ?>
                        <option value="delete_selected_task">Delete Selected</option>
                        <?php 
                    } ?>
                    <option value="restore_tasks">Restore</option>
                    <option value="mark_tasks_unread">Mark Tasks Unread</option>
                    <option value="set_critical_priority">Set to Critical Priority</option>
                    <option value="set_medium_priority">Set to Medium Priority</option>
                    <option value="set_normal_priority">Set to Normal Priority</option>
                    <option value="mark_tasks_read">Mark Tasks as Read</option>
                    <option value="mark_tasks_need_action">Mark Tasks as Need Action</option>
                    <option value="complete_tasks">Complete Tasks</option>
                    <option value="change_tasks_assignee">Change Assignee</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitFormTask">Submit</button>
            </div>
        </div>    </form>

    <?php 
    if(GET_Request('admin_id') == get_current_user_id()){
        ?>
        <div class="mt-3">
            <h5>Syc Your Tasks to your iphone's calendar</h5>
            <p>Follow the instructions below:</p>
            <ol class="pl-4">
                <li>Open the Calendar app.</li>
                <li>Tap the "Calendars" button at the bottom of the screen.</li>
                <li>Tap "Add Calendar".</li>
                <li>Tap "Add Subscription Calendar" .</li>
                <li>Paste the this URL "<em> <?php echo wcrm_admin_url().'?wcrm_action=tasks_to_calendar_feed&token='.get_current_user_id() ?> </em>" and tap "Subscribe".</li>
                <li>If you see a "Location" option, choose "iCloud" to sync it to your other Apple devices </li>
            </ol>
        </div>
        <?php 
    } 
    ?>

<?php 
ob_start(); 
    foreach($tasks as $task){
        include('details-init.php');
        include('details-modals.php');
    }
    ?>
    

    <div class="modal fade" id="changeTasksAssigneeModal" tabindex="-1" aria-labelledby="changeTasksAssigneeLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <form method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeTasksAssigneeLabel">Change Task(s) Assignee</h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-2.svg" >
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php 
                        $logged_user  = get_user(get_current_user_id());
                        ?>
                        <div class="form-group">
                            <?php wcrm_display_admin_fields('changeTasksAssigneeModal'); ?>
                            </div>
                            <div><button type="button" id="" class="btn btn-sm btn-primary" >Submit</button></div>
                        </div>
                   </div>
                </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="completeTasksModal" tabindex="-1" aria-labelledby="changeTasksAssigneeLabel" aria-hidden="true">
        <div class="modal-dialog ">
            <form method="post">
                <input type="hidden" name="wcrm_action" value="complete_tasks">
                <input type="hidden" name="task_ids" class="selected_tasks" value="" >
                <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeTasksAssigneeLabel">Change Task(s) Assignee</h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-2.svg" >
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
                            <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                            <div><button type="submit" id="" class="btn btn-sm btn-primary" >Submit</button></div>
                        </div>

                   </div>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">
        var actionTaskId;
        var ps_kpi;
        var $dropdownStatus;
        var $dropdownAssignee;
        var $updateAssigneeObj
        var oldAssignee;
        var deleteTaskID;
        var priority;
        var task_id;
        var task_date;
        var yes_action;
        var yes_action2;

        function init_task_list_items(){
            /*
            $('.task_link').children('td').click(function (){
                if(!$(this).hasClass('actions')){
                    window.location = '<?php echo wcrm_admin_url('tasks/details').'?id=' ?>' + $(this).parent('tr').attr('data-task_num');
                }
            });
            */

            $('.btnArchiveTask').click(function (e){
    
                deleteTaskID = $(this).attr('data-task_id');
                yes_action = function(){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=archive_task&id=' ?>'+deleteTaskID;                     
                }
                wcrmConfirm('Archive this task"?','Confirm action',yes_action);
                e.preventDefault();
            });
            $('.btnRestoreTask').click(function (e){
    
                deleteTaskID = $(this).attr('data-task_id');
                yes_action = function (){
                        window.location = '<?php echo wcrm_admin_url().'?wcrm_action=restore_task&id=' ?>'+deleteTaskID; 
                }
                wcrmConfirm('Restore this task?','Restore task',yes_action);
                e.preventDefault();
            });

            $('.btnForceDeleteTask').click(function (e){
    
                deleteTaskID = $(this).attr('data-task_id');
                yes_action = function (){
                    yes_action2 = function (){  
                        window.location = '<?php echo wcrm_admin_url().'?wcrm_action=force_delete_task&id=' ?>'+deleteTaskID; 
                    }
                    setTimeout(function (){
                        wcrmConfirm('Are you sure you want to delete the task permanently<br><div style="font-size:12px">(The task is already archieved and cannot be restoresd)</div>','Permanently Delete Task',yes_action2)},500);
                    $wcrmConfirmModal.find('.btn-ok').html('DELETE');
                    
                }
                wcrmConfirm('Do you want to permanently delete the task?','Delete task',yes_action);
                e.preventDefault();
            });

            $('.btnMarkUnread').click(function (){
                if(confirm('Mark task unread?')){
                    actionTaskId = $(this).attr('data-task_id');
                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_task_unread', id : actionTaskId }, function (){
                        $('#row_task_'+actionTaskId).addClass('status-unread');
                        $('#row_task_'+actionTaskId).removeClass('status-read');
                    });
                }
            });

            $('.btnSetPriority').click(function (e){
                priority = $(this).attr('data-priority');
                task_date = $(this).attr('data-active_date');
                task_id = $(this).attr('data-task_id');
                yes_action = function (){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=set_task_priority&id=' ?>' + task_id + '&priority='+priority+'&task_date='+task_date;
                }
                wcrmConfirm('Set priority to "<b>' + priority +'</b>"?','Confirm action',yes_action);
                
                e.preventDefault();
            });

            $('.btnUpdateStatus').click(function (e) {
                e.preventDefault();

                // preserve clicked button
                var $btn = $(this);

                // shared variables (accessible everywhere below)
                var task_id         = $btn.data('task_id');
                var newstatus       = $btn.data('status');
                var newstatuslabel  = $btn.html();

                var $row            = $('tr[data-task_id="' + task_id + '"]');
                var $dropdownStatus = $row.find('.dropdown-status');

                var oldstatus       = $dropdownStatus.find('.btn').html();
                var oldAssignee     = $dropdownStatus.find('button').html();

                var yes_action = function () {

                    var postdata = {
                        wcrm_action : 'update_task_details',
                        mark_read   : 1,
                        active_date : $btn.data('active_date'),
                        task_num    : $btn.data('task_number'),
                        task_id     : task_id,
                        status      : newstatus
                    };

                    $dropdownStatus.find('.btn')
                        .html('<img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif"> Updating...');

                    $.post('<?php echo wcrm_admin_url() ?>?isajax=1', postdata, function (data) {

                        if (data.success == 1) {

                            $dropdownStatus.find('.btn').html(
                                '<span class="status-badge status-' + newstatus + '">' +
                                newstatuslabel +
                                '</span>'
                            );

                            wcrmShowNotification(
                                '<div class="alert alert-success">' +
                                data.success_msg +
                                ' <span class="btnCloseNotification">&times;</span></div>'
                            );

                        } else {

                            // rollback safely
                            $dropdownStatus.find('.btn').html(oldstatus);

                            wcrmShowNotification(
                                '<div class="alert alert-danger">' +
                                data.error_msg +
                                ' <span class="btnCloseNotification">&times;</span></div>'
                            );
                        }
                    });
                };

                wcrmConfirm(
                    'Confirm Action',
                    'Update status to "' + newstatus + '"?',
                    yes_action
                );
            });
            $('.btnUpdateAssignee').click(function (e){
                $updateAssigneeObj  = $(this)
                task_id             = $(this).attr('data-task_id');
                $dropdownAssignee   = $('tr[data-task_id="'+task_id+'"]').find('.dropdown-assigned_to');
                admin_id            = $(this).attr('data-admin_id');
                admin_initials     = $(this).attr('data-admin_initials');
                admin_name          = $(this).html();
                oldAssignee         = $dropdownAssignee.find('.btn').html()

                if(confirm('Assign task to "'+admin_name+'"?')){
                    postdata = {    wcrm_action : 'update_task_assignee',
                                    active_date : $updateAssigneeObj.attr('data-active_date'), 
                                    task_num : $updateAssigneeObj.attr('data-task_number'),
                                    task_id : task_id,
                                    admin_id : admin_id,
                                };
                    
                    $dropdownAssignee.find('.btn').html('<img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Updating...');
                    $.post('<?php echo wcrm_admin_url() ?>?isajax=1', postdata , function (data){
                         task_id            = $updateAssigneeObj.attr('data-task_id');
                        $dropdownAssignee   = $('tr[data-task_id="'+task_id+'"]').find('.dropdown-assigned_to');
                        admin_id            = $updateAssigneeObj.attr('data-admin_id');
                        admin_initials      = $updateAssigneeObj.attr('data-admin_initials');
                        admin_name          = $updateAssigneeObj.html();
                        old_admin_name      = $dropdownAssignee.find('.btn').html()
   
                        admin_initials = admin_initials;
                        if(data.success == 1){
                            $dropdownAssignee.find('.btn').html('<div class="admin-initials admin-initials-'+admin_id+'" >'+admin_initials+'</div>');
                            wcrmShowNotification('<div class="alert alert-success" >'+data.success_msg+' <span class="btnCloseNotification">&times;</span></div>');
                        }else{
                            $dropdownAssignee.find('.btn').html(oldAssignee);
                            wcrmShowNotification('<div class="alert alert-danger" >'+data.error_msg+' <span class="btnCloseNotification">&times;</span></div>');
                        }

                    });

                }
                e.preventDefault();

            });


        }
       $(document).ready(function (){



            $('#formTasks').find('input[name="task_id[]"]').click(function (){
                if($('#formTasks').find('input[name="task_id[]"]:checked').length > 0){
                    $('.action_toolbar').addClass('show');
                }else{
                    $('.action_toolbar').removeClass('show');

                }
            });

            $('#btnSubmitFormTask').on('click',function(e){
                if($('input[name="task_id[]"]:checked').length > 0){
                    action =  $('#formTasks').find('select[name="wcrm_action"]').val();
                    if(action == 'mark_tasks_read'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Mark Selected Items as Read?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'mark_tasks_unread'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Mark Selected Items as Unread?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'set_critical_priority'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Set Selected Items as Critical Priority?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'set_medium_priority'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Set Selected Items as Medium Priority?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'export_to_device_calendar'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>This will downlaod the selected task(s) so it can be imported to device calendar. Continue?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'restore_tasks'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Restore selected task(s)?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'set_normal_priority'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Set Selected Items as Normal Priority?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'mark_tasks_need_action'){
                        yes_action  = function(){
                            $('#formTasks').submit();
                        }
                        no_action = function(){
                            $('#formTasks').modal('hide');
                        }
                        wcrmConfirm('<p>Set Selected Items as Need Action?</p>','Confirm Action',yes_action,no_action);
                    }else if(action == 'change_tasks_assignee'){
                        $('#changeTasksAssigneeModal').modal('show');
                    }else if(action == 'complete_tasks'){
                        var values = [];

                        $('input[name="task_id[]"]:checked').each(function () {
                            values.push($(this).val());
                        });

                        $('#completeTasksModal').find('.selected_tasks').val(values.join(","));
                        $('#completeTasksModal').modal('show');
                    }else if(action == 'delete_selected_task'){
                        yes_action = function (){
                            setTimeout(function (){
                                $wcrmConfirmModal.find('.btn-ok').html('DELETE');
                                wcrmConfirm('Are you sure you want to delete the selected task(s)<br><div style="font-size:12px">(The task(s) are not archieved yet)</div>','Delete Task',function (){   $('#formTasks').submit(); });
                            },500);
                            
                        }
                        wcrmConfirm('Delete Selected Task(s)?','Delete task',yes_action);

                    }else if(action == 'force_delete_selected_task'){
                        yes_action = function (){
                            setTimeout(function (){
                                $wcrmConfirmModal.find('.btn-ok').html('DELETE');
                                wcrmConfirm('Are you sure you want to PERMANENTLY delete the selected task(s)','Permanently Delete Task',function (){   $('#formTasks').submit(); });
                            },500);
                            
                        }
                        wcrmConfirm('PERMANENTLY Delete Selected Task(s)?','Delete task',yes_action);

                    }else{
                         wcrmAlert('Please select an action');
                    }
                }else{
                   wcrmAlert('Please select an action');
                }
                e.preventDefault();
            });
            $('#changeTasksAssigneeModal').find('button.btn-primary').click(function (){
                new_admin_id =  $('#changeTasksAssigneeModal').find('select').val();
                
                 $('#new_admin_ids_Wrap').html('');
                console.log( $('#changeTasksAssigneeModal').find('input[type="checkbox"]:checked'));
                $('#changeTasksAssigneeModal').find('input[type="checkbox"]:checked').each(function (){ 
                    $('#new_admin_ids_Wrap').append('<input type="hidden" name="new_admin_id[]" value="'+$(this).val()+'" >');
                });
                $('#formTasks').submit();
            });

            ps_kpi = new PerfectScrollbar('.topboxes .boxes');
            $(window).resize(function (){ ps_kpi.update(); });

            $('input[name="checkAll"]').click(function (){
                //$('input[name="task_id[]"]').prop('checked',$(this).is(':checked'));
                $('input[name="task_id[]"]').trigger('click');
            });

            init_task_list_items();

        });



    </script>

<?php 
if(count($tasks) > 0){
include('details-scripts.php');
}
$foot_codes = ob_get_clean() 
?>