<?php
global $wpdb;

$pg_title   = 'Events';
//wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => '#', 'add_txt' => '<i class="fa fa-plus" ></i> Add New Case', 'add_attr' => 'data-target="#addEventModal" data-toggle="modal"']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;



$filter             = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];


if(GET_Request('admin_id')) $filter['admin_id'] = GET_Request('admin_id');
if(GET_Request('user_id'))  $filter['user_id'] = GET_Request('user_id');
if(GET_Request('filter'))   $filter['filter'] = GET_Request('filter');


$data             = $this->events_class->get_events($filter);
$events           = gArrayItem($data,'events');
$total_events     = gArrayItem($data,'total_events');

//echo print_r_pre($events);

ob_start();
?>
<style>
    .table-wcrm tr.status-unread{
        /*font-weight:bold !important*/
    }
    .table-wcrm tr.status-unread .actions{
        font-weight: normal !important;
    }

    .event_link{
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
    .table-wcrm tr td .title{
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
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

    <?php 
    $filter = GET_Request('filter');
    ?>

    <div class="">
        <table class="table-wcrm">
            <thead>
                <tr>
                    <th style="width:20px"><div><input name="checkAll" type="checkbox" value="1" ></div></th>
                    <th class="text-left"><div>Event ID</div></th>
                    <th class="text-left"><div>Title</div></th>
                    <th class="text-left"><div>Event Type</div></th>
                    <th class="text-left"><div>Date</div></th>
                    <th class="text-left"><div>Assigned to</div></th>
                    <th style="width:140px"><div class="text-center">Status</div></th>
                    <th class="text-right" style="width:80px"><div class="pl-0">&nbsp;</div></th>
                    <th><div class="pl-0">&nbsp;</div></th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($events as $event){
                    $status     = wcrm_get_status_name_text(gArrayItem($event,'status'));
                    $email      = '';
                    $firstname  = '';
                    $lastname   = '';

                    $event_box_id   = date("Ymd",strtotime($event['start'])).'-'.$event['ID'];
                    $event_type     = ($event['is_recurring']) ? 'Recurring' : 'One-time';
                    $event_date     = '';
                    if($event['event_type'] == 'recurring'){
                        $month = date("m");
                        $year = date("Y");
                        $recurring_data = json_decode(gArrayItem($event,'recurring_data'),true);
                        $recur_every = gArrayItem($recurring_data,'recur_every');
                        if($recur_every == 'every_year'){
                            $event_date = 'Every year at '.date("M j",strtotime(gArrayItem($recurring_data,'dayofyear')));
                        }elseif($recur_every == 'every_month'){

                            $nth        = gArrayItem($recurring_data,'dayofmonth1');
                            $weekday    = gArrayItem($recurring_data,'dayofmonth2');

                            $event_date = 'Every '.$nth." ".$weekday." of the Month";
                        }elseif($recur_every == 'every_week'){
                            $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                            $event_date = 'Every '.wcrm_get_day_of_week($dayofweek);
                        }elseif($recur_every == 'every_day'){
                            $event_date = 'Every day';
                        }

                        if($event['allday_event'] == 0){
                            $event_date .= '<br>'.gArrayItem($recurring_data,'start_time').' - '.gArrayItem($recurring_data,'end_time');
                        }
                    }else{
                        $month  = date("m",strtotime($event['start']));
                        $year   = date("Y",strtotime($event['start']));


                        $event_date = wcrm_date_format($event['start'],false);
                        if($event['allday_event'] == 0){
                            if(wcrm_date_format($event['start'],false) == wcrm_date_format($event['start'],false)){
                                $event_date .= '<br>'.wcrm_hour_format($event['start']).' - '.wcrm_hour_format($event['end']);
                            }
                        }
                    }

                    $assigned_to = '<span class="text-danger">none</span>';
                    if(gArrayItem($event,'admin_id') > 0){
                        foreach($wcrm_admins as $admin){
                            if($admin['ID'] == $event['admin_id']){
                                $assigned_to = gArrayItem($admin,'firstname');
                            }

                        }
                    }



                    $title = stripslashes(gArrayItem($event,'title'));

                    $date_to_complete = gArrayItem($event,'date_to_complete');

                    //echo print_r_pre($event);

                    ?>
                    <tr data-event_id="<?php echo $event['ID'] ?>" id="row_event_<?php echo $event['ID'] ?>" class="event_link <?php echo ($event['is_read'] == 1) ? 'status-read' : 'status-unread' ?>" >
                        <td><input type="checkbox" name="event_id[]" id="event_<?php echo $event['ID'] ?>" value="<?php echo $event['ID'] ?>" required></td>
                        <td>#<?php echo wcrm_get_event_number($event) ?></td>
                        <td><div class="title" data-toggle="tooltip" title="<?php echo $title ?>"><?php echo $title ?></div></td>
                        <td><?php echo wcrm_get_status_name_text($event['event_type']) ?></td>
                        <td><?php echo $event_date ?></td>
                        <td><?php echo $assigned_to ?></td>
                        <td><span class="status-badge status-<?php echo gArrayItem($event,'status') ?>" ><?php echo $status ?></span></td>
                        <td class="text-right actions">
                            <div class="dropdown">
                                <button class="btn btn-plain dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item btnEditEvent" data-event_id="<?php echo $event['ID'] ?>" href="#"  >Details/Edit</a>
                                    <a class="dropdown-item btnMarkUnread" data-event_id="<?php echo $event['ID'] ?>" href="#"  <?php echo ($event['is_read'] == 0) ? 'style="display:none"' : '' ?>  >Mark Unread</a>
                                    <a class="dropdown-item btnDeleteEvent" data-event_id="<?php echo $event['ID'] ?>" href="#"  >Delete</a>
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
        var actionEventId;
        $(document).ready(function (){

            $('input[name="checkAll"]').click(function (){
                $('input[name="event_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.event_link').children('td').click(function (){
                if(!$(this).hasClass('actions')){
                    event_id = $(this).parent().attr('data-event_id');
                    showEditEvent(event_id);
                }
            });

            $('.btnDeleteEvent').click(function (e){
                if(confirm('Delete Event?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_event&id=' ?>' + $(this).attr('data-event_id');
                }
                e.preventDefault();
            });

            $('.btnMarkUnread').click(function (){
                if(confirm('Mark event unread?')){
                    actionEventId = $(this).attr('data-event_id');
                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_event_unread', id : actionEventId }, function (){
                        $('#row_event_'+actionEventId).addClass('status-unread');
                        $('#row_event_'+actionEventId).removeClass('status-read');
                    });
                }
            });

            $('.btnSetPriority').click(function (e){
                priority = $(this).attr('data-priority');
                if(confirm('Set priority to ' + priority +'?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=set_event_priority&id=' ?>' + $(this).attr('data-event_id') + '&priority='+priority;
                }
                e.preventDefault();
            });

        });
    </script>

<?php $foot_codes = ob_get_clean() ?>