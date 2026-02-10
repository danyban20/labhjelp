<?php 
global $wpdb, $foot_codes, $inspection_data, $product_quotes, $service_history;

$year       = GET_Request('year');
$month      = GET_Request('month');
$admin_id   = GET_Request('admin');

if($year == '')     $year   = date("Y");
if($month == '')    $month  = date("n");

$calendar_month = mktime(0,0,0,$month,1,$year);


//$filter         = ['month' => $month, 'year' => $year, 'admin_id' => $admin_id];
//$data           = $this->tasks_class->get_tasks($filter);
//$tasks_data    = gArrayItem($data,'tasks');
//$calendar_data  =  $this->tasks_class->getCalendarTasksJson($month, $year, $tasks_data);




?>

<div class="row">
    <div class="col-md-8">
        <h2 class="mb-4 pg_title">Calendar</h2>
    </div>
    <div class="col-md-4 text-right">
        <a href="#" class="btn btn-primary btnAddTask" ><i class="fa fa-plus"></i> Add New Task</a>
    </div>
</div>
    <?php 
    $filter = GET_Request('filter');
    ?>    <div class="search_btns">
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=all' ?>"  class="btn btn-sm <?php echo ($filter == 'all') ? 'btn-blue' : 'btn-white' ?> mb-2" >ALL</a>
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=new' ?>"  class="btn btn-sm <?php echo ($filter == 'new') ? 'btn-blue' : 'btn-white' ?> mb-2" >NEW</a>
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=need_action' ?>"  class="btn btn-sm <?php echo ($filter == 'need_action') ? 'btn-blue' : 'btn-white' ?> mb-2" >NEED ACTION</a> 
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=completed' ?>"  class="btn btn-sm <?php echo ($filter == 'completed') ? 'btn-blue' : 'btn-white' ?> mb-2" >COMPLETED</a> 
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=only_email' ?>"  class="btn btn-sm <?php echo ($filter == 'only_email') ? 'btn-blue' : 'btn-white' ?> mb-2" >ONLY EMAIL</a> 
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=only_web' ?>"  class="btn btn-sm <?php echo ($filter == 'only_web') ? 'btn-blue' : 'btn-white' ?> mb-2" >ONLY WEB</a> 
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=deleted' ?>"  class="btn btn-sm <?php echo ($filter == 'deleted') ? 'btn-blue' : 'btn-white' ?> mb-2" >ARCHIVED</a> 
        <a href="<?php echo wcrm_admin_url('tasks/calendar').'?filter=holidays' ?>"  class="btn btn-sm <?php echo ($filter == 'holidays') ? 'btn-blue' : 'btn-white' ?> mb-2" >HomeOffice/Holidays</a> 
    </div>
<div class="tasks_wrap">
    <div class="calendar_wrap">
        <div style="display:none">
            <div class="dropdown admin_assignee" style="display:inline-block;margin-left:20px;border-left:1px solid #ccc;padding-left:20px">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  >
                    <span>
                        <?php
                        if($admin_id == '0'){ 
                            echo 'None';
                        }elseif($admin_id > 0){
                            foreach($wcrm_admins as $admin){
                                if($admin_id == gArrayItem($admin,'ID')) echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname').' ('.gArrayItem($admin,'user_email').')';
                            }
                        }else{
                            echo 'All';
                        }
                        ?>
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                    <a class="dropdown-item"  href="#" data-admin_id=""  data-target="calendar"  >All</a>
                    <?php 
                    foreach($wcrm_admins as $admin){
                        ?>
                        <a class="dropdown-item" href="#" data-admin_id="<?php echo gArrayItem($admin,'ID') ?>" data-target="calendar"  ><?php echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?></a>
                        <?php
                    }
                    ?>
                    <a class="dropdown-item"  href="#" data-admin_id="0"  data-target="calendar" >None</a>
                </div>
            </div>                            
            <div class="dropdown calendar_view" style="display:inline-block;margin-left:20px;">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  >
                    <span>Month</span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                    <a class="dropdown-item"  href="#" data-view_type="month"  data-target="calendar"  >Month</a>
                    <a class="dropdown-item"  href="#" data-view_type="week"  data-target="calendar"  >Week</a>
                    <a class="dropdown-item"  href="#" data-view_type="day"  data-target="calendar"  >Day</a>
                </div>
            </div>                            
        </div>
        <div id="main_calendar"><div id="wcrm_calendar"></div></div>

    </div>
    <div class="details" id="details">
        <div class="default">
            <div class="miniCalendars text-right">
                <?php 
                for($a = 1; $a < 5; $a++){
                    ?>
                    <div>
                        <div class="pl-2 pb-4">
                            <?php
                            $ctime          = mktime(0,0,0,$month,1,$year);
                            $month1         = date("n",strtotime("+".$a." Months",$ctime));
                            $year1          = date("Y",strtotime("+".$a." Months",$ctime));
                            $filter1         = ['month' => $month1, 'year' => $year1, 'admin_id' => $admin_id];
                            $data1           = $this->tasks_class->get_tasks($filter1);
                            $tasks_data1    = gArrayItem($data1,'tasks');
                            //echo '<div class="text-left">'.print_r_pre($tasks_data1).'</div>';
                            echo $this->tasks_class->getMiniCalendarHtml($month1, $year1, $tasks_data1);

                            ?>
                        </div>
                    </div>
                    <?php 
                }
                ?>
            </div>
        </div>
        <div class="task-detail">
        </div>
        <?php
        /*
        $tasks_data2 = json_decode($calendar_data,true);
        foreach($tasks_data2 as $data){
            foreach($tasks_data as $task_data){
                if(gArrayItem($task_data,'ID') == gArrayItem($data,'task_id')){

                    $task_num = gArrayItem($data,'id');
                    $admin_id = gArrayItem($task_data,'admin_id');

                    $initials = wcrm_get_admin_initials($admin_id);


                    echo '<div class="collapse" id="taskDetail-'.$task_num.'" >';
                    echo '<div class="card">';
                    echo '<div class="card-header">';
                    echo '<h4 class="card-title mb-0 admin'.$admin_id.'">';
                    if($initials != '') echo '<span class="admin-initials admin-initials-'.$admin_id.' mr-2" >'.$initials.'</span> ';
f                    echo stripcslashes(wcrm_get_status_name_text(gArrayItem($task_data,'service_type')));
                    echo '</h4>';
                    echo '<div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#taskDetail-'.$task_num.'" ><img src="'.wcrm_icon('close-1.svg').'" ></a></div>';
                    echo '</div>';
                    echo '<div class="card-body" style="background-color:#f8fdfe">';

                    include('task-detail.php');

                    echo '</div></div></div>';

                    break;
                }
            }
        }
        */
        ?>
    </div>
</div>

<?php
ob_start();
include('calendar-styles.php');
include('tasks-styles.php');

$head_codes .= ob_get_clean(); 
?>


<?php  ob_start(); ?>


<?php
global $wcrm_configs;
$page = 'calendar';
include('tasks-scripts.php');
?>
<script type="text/javascript">
    addingTaskFromCalendar = 1;
    function openTaskDetail(task){
        $('#details').find('.default').hide();
        $('#details').find('.task-detail').html('<div class="alert alert-info mt-4"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Loading...</div>');

        $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_task_detail_box&task='+task.id, function (data){
            $('#details').find('.task-detail').html(data);
            initTaskDetail();
        });

        targetOffset = $('#details').offset().top - 20;


        $("html, body").animate({ scrollTop: targetOffset }, 200);



        /*
        let date = task.start.getFullYear() + '-' + String(task.start.getMonth() + 1).padStart(2, '0') + '-' + String(task.start.getDate()).padStart(2, '0');
        let id = task.id;

        window.location = '<?php echo wcrm_admin_url('tasks/details/') ?>?id='+id;
        */
    }   
    function closeTaskDetail(obj){
        $('#details').find('.default').show();
        $('#details').find('.task-detail').html('');
        $('#details').find('.miniCalendars').show();

        return false;
    } 

    $(document).ready(function (){
        $('#details').find('.collapse').on('hidden.bs.collapse', function () {
            $('#details').find('.default').slideDown('fast');

        })

        setTimeout(function (){
            $('#wcrm_calendar').find('.fc-header-toolbar').find('.fc-toolbar-chunk:last-child').append($('.calendar_view'));
            $('#wcrm_calendar').find('.fc-header-toolbar').find('.fc-toolbar-chunk:last-child').append($('.admin_assignee'));

            $('.dropdown.admin_assignee').find('.dropdown-item').on('click',function (e){
                admin_id = $(this).attr('data-admin_id');
                target = $(this).attr('data-target');
                text = $(this).text();
                $(this).closest('.dropdown.admin_assignee').find('.dropdown-toggle').find('span').html(text);
                if(target == 'calendar'){
                    calendarAdminId = admin_id;
                    wcrmCalendar.refetchEvents();
                }else if(target == 'services'){
                }
                e.preventDefault();
            });

            $('.dropdown.calendar_view').find('.dropdown-item').on('click',function (e){
                view_type = $(this).attr('data-view_type');
                text = $(this).text();
                $(this).closest('.dropdown.calendar_view').find('.dropdown-toggle').find('span').html(text);

                if(view_type == 'month') wcrmCalendar.changeView('dayGridMonth');
                if(view_type == 'week') wcrmCalendar.changeView('timeGridWeek');
                if(view_type == 'day') wcrmCalendar.changeView('timeGridDay');

                e.preventDefault();
            });


        },1000);

    });
</script>


<?php $foot_codes .= ob_get_clean(); ?>