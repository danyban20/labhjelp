<?php
global $wpdb;

$pg_title   = 'Service Management';
//wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => '#', 'add_txt' => '<i class="fa fa-plus" ></i> Add New Case', 'add_attr' => 'data-target="#addServiceModal" data-toggle="modal"']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;



$filter             = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];


if(GET_Request('admin_id')) $filter['admin_id'] = GET_Request('admin_id');
if(GET_Request('user_id'))  $filter['user_id'] = GET_Request('user_id');
if(GET_Request('filter'))   $filter['filter'] = GET_Request('filter');


$data               = $this->services_class->get_services($filter);
$services           = gArrayItem($data,'services');
$total_services     = gArrayItem($data,'total_services');


$admin_ids = [];
foreach($services as $service){
    if(gArrayItem($service,'admin_id') > 0) array_push($admin_ids,gArrayItem($service,'admin_id'));
}



$data2              = $this->services_class->get_services(array_merge($filter,['total_only' => 1, 'today_only' => 1]));
$today_only         = gArrayItem($data2,'total_services');


$data2              = $this->services_class->get_services(array_merge($filter,['total_only' => 1, 'active_only' => 1]));
$active_only        = gArrayItem($data2,'total_services');

$data2              = $this->services_class->get_services(array_merge($filter,['total_only' => 1, 'unresolved_only' => 1]));
$unresolved_only    = gArrayItem($data2,'total_services');

$data2              = $this->services_class->get_services(array_merge($filter,['total_only' => 1, 'resolved_only' => 1]));
$resolved_only      = gArrayItem($data2,'total_services');

$data2              = $this->services_class->get_services(array_merge($filter,['total_only' => 1, 'overdue_only' => 1]));
$overdue_only      = gArrayItem($data2,'total_services');

//echo print_r_pre($data);

ob_start();
?>
<style>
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

    .service_link{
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
</style>
<?php 
$head_codes = ob_get_clean();
?>

    <h2 class="mb-4"><?php echo $pg_title ?></h2>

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
                        <h4><?php echo wcrm_get_average_service_duration() ?> Days</h4>
                    </div>
                </div>
                <div class="box">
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
            <div class="action">
                <a href="#" class="btn btn-sm btn-primary" data-target="#addServiceModal" data-toggle="modal"><i class="fa fa-plus"></i> Add New Case</a>
            </div>
        </div>
    </div>

    <hr>
    <?php 
    $filter = GET_Request('filter');
    ?>
    <div class="search_btns">
        <a href="<?php echo wcrm_admin_url('services/list').'?filter=' ?>"  class="btn <?php echo ($filter == '') ? 'btn-blue' : 'btn-white' ?>" >ALL</a>
        <a href="<?php echo wcrm_admin_url('services/list').'?filter=new' ?>"  class="btn <?php echo ($filter == 'new') ? 'btn-blue' : 'btn-white' ?>" >NEW</a>
        <a href="<?php echo wcrm_admin_url('services/list').'?filter=need_action' ?>"  class="btn <?php echo ($filter == 'need_action') ? 'btn-blue' : 'btn-white' ?>" >NEED ACTION</a> 
        <a href="<?php echo wcrm_admin_url('services/list').'?filter=completed' ?>"  class="btn <?php echo ($filter == 'completed') ? 'btn-blue' : 'btn-white' ?>" >COMPLETED</a> 
        <a href="<?php echo wcrm_admin_url('services/list').'?filter=only_email' ?>"  class="btn <?php echo ($filter == 'only_email') ? 'btn-blue' : 'btn-white' ?>" >ONLY EMAIL</a> 
        <a href="<?php echo wcrm_admin_url('services/list').'?filter=only_web' ?>"  class="btn <?php echo ($filter == 'only_web') ? 'btn-blue' : 'btn-white' ?>" >ONLY WEB</a> 
    </div>

    <div class="">
        <table class="table-wcrm">
            <thead>
                <tr>
                    <th style="width:20px"><div><input name="checkAll" type="checkbox" value="1" ></div></th>
                    <th class="text-left"><div> Service #</div></th>
                    <th class="text-left"><div>Service Type</div></th>
                    <th class="text-left"><div>Customer</div></th>
                    <th class="text-left"><div>Assigned to</div></th>
                    <th class="text-left"><div>Actions</div></th>
                    <th class="text-left"><div>Received Date</div></th>
                    <th class="text-left"><div>Due Date</div></th>
                    <th><div class="text-center">Status</div></th>
                    <th class="text-right" style="width:50px"><div class="pl-0">&nbsp;</div></th>
                    <th class="text-right" style="width:80px"><div class="pl-0">&nbsp;</div></th>
                    <th><div class="pl-0">&nbsp;</div></th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($services as $service){
                    $status     = wcrm_get_status_name_text(gArrayItem($service,'status'));
                    $email      = '';
                    $firstname  = '';
                    $lastname   = '';
                    $user = $this->users_class->get_user(gArrayItem($service,'user_id'));
                    if(gArrayItem($user,'ID') > 0){
                        $email = gArrayItem($user,'user_email');
                        $firstname = gArrayItem($user,'firstname');
                        $lastname = gArrayItem($user,'lastname');
                    }

                    $assigned_to = '<span class="text-danger">none</span>';
                    if(gArrayItem($service,'admin_id') > 0){
                        foreach($wcrm_admins as $admin){
                            if($admin['ID'] == $service['admin_id']){
                                $assigned_to = gArrayItem($admin,'firstname');
                            }

                        }
                    }

                    $num_actions = $this->services_class->count_actions($service['ID']);

                    $date_to_complete = gArrayItem($service,'date_to_complete');

                    //echo print_r_pre($service);

                    ?>
                    <tr data-service_id="<?php echo $service['ID'] ?>" id="row_service_<?php echo $service['ID'] ?>" class="service_link <?php echo ($service['is_read'] == 1) ? 'status-read' : 'status-unread' ?>" >
                        <td><input type="checkbox" name="service_id[]" id="service_<?php echo $service['ID'] ?>" value="<?php echo $service['ID'] ?>" required></td>
                        <td>#<?php echo wcrm_get_service_number($service) ?></td>
                        <td><?php echo wcrm_get_status_name_text(gArrayItem($service,'service_type')) ?></td>
                        <td>
                            <div style="font-size:11px"><?php echo $firstname.' '.$lastname ?></div>
                            <div><?php echo $email ?></div>
                        </td>
                        <td><?php echo $assigned_to ?></td>
                        <td><?php echo ($num_actions > 0) ? $num_actions : '<span class="text-danger">0</span>' ?></td>
                        <td><?php echo wcrm_date_format(gArrayItem($service,'dateadded')) ?></td>
                        <td><span <?php echo ($date_to_complete <= date("d-m-Y") && gArrayItem($service,'status') != 'service_completed') ? 'style="color:#ff0000"' : '' ?> ><?php echo $date_to_complete ?></span></td>
                        <td><span class="status-badge status-<?php echo gArrayItem($service,'status') ?>" ><?php echo $status ?></span></td>
                        <td class="text-center actions">
                            <div class="dropdown">
                                <button class="btn btn-plain dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-flag flag-<?php echo wcrm_get_service_priority($service) ?>" style="font-size:14px"></i></button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="font-size:12px">
                                    <a class="dropdown-item btnSetPriority" href="#" data-service_id="<?php echo $service['ID'] ?>" data-priority="critical" ><i class="fas fa-flag flag-critical"></i> Critical Priority</a>
                                    <a class="dropdown-item btnSetPriority" href="#" data-service_id="<?php echo $service['ID'] ?>" data-priority="medium" ><i class="fas fa-flag flag-medium"></i> Medium Priority</a>
                                    <a class="dropdown-item btnSetPriority" href="#" data-service_id="<?php echo $service['ID'] ?>" data-priority="medium" ><i class="fas fa-flag flag-normal"></i> Normal</a>
                                </div>
                            </div>     
                        </td>
                        <td class="text-right actions">
                            <div class="dropdown">
                                <button class="btn btn-plain dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="<?php echo wcrm_admin_url('services/details').'?id='.$service['ID'] ?>" >Details</a>
                                    <a class="dropdown-item btnMarkUnread" data-service_id="<?php echo $service['ID'] ?>" href="#"  <?php echo ($service['is_read'] == 0) ? 'style="display:none"' : '' ?>  >Mark Unread</a>
                                    <a class="dropdown-item btnDeleteService" data-service_id="<?php echo $service['ID'] ?>" href="#"  >Delete</a>
                                </div>
                            </div>     
                        </td>
                        <td class="arrow">
                            <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>" >
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </td>
                    </tr>
                    <?php 
                }
                ?>
            </tbody>
        </table>
    </div>


<?php ob_start(); ?>
    <script type="text/javascript">
        var actionServiceId;
        var ps_kpi;
        $(document).ready(function (){
            ps_kpi = new PerfectScrollbar('.topboxes .boxes');
            $(window).resize(function (){ ps_kpi.update(); });

            $('input[name="checkAll"]').click(function (){
                $('input[name="service_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.service_link').children('td').click(function (){
                if(!$(this).hasClass('actions')){
                    window.location = '<?php echo wcrm_admin_url('services/details').'?id=' ?>' + $(this).parent('tr').attr('data-service_id');
                }
            });

            $('.btnDeleteService').click(function (e){
                if(confirm('Delete Service?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_service&id=' ?>' + $(this).attr('data-service_id');
                }
                e.preventDefault();
            });

            $('.btnMarkUnread').click(function (){
                if(confirm('Mark service unread?')){
                    actionServiceId = $(this).attr('data-service_id');
                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_service_unread', id : actionServiceId }, function (){
                        $('#row_service_'+actionServiceId).addClass('status-unread');
                        $('#row_service_'+actionServiceId).removeClass('status-read');
                    });
                }
            });

            $('.btnSetPriority').click(function (e){
                priority = $(this).attr('data-priority');
                if(confirm('Set priority to ' + priority +'?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=set_service_priority&id=' ?>' + $(this).attr('data-service_id') + '&priority='+priority;
                }
                e.preventDefault();
            });

        });
    </script>

<?php $foot_codes = ob_get_clean() ?>