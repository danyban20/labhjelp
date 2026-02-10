<?php 
global $wpdb, $foot_codes, $inspection_data, $product_quotes, $service_history;

$year       = GET_Request('year');
$month      = GET_Request('month');
$admin_id   = GET_Request('admin');

if($year == '')     $year   = date("Y");
if($month == '')    $month  = date("n");

$calendar_month = mktime(0,0,0,$month,1,$year);


//$filter         = ['month' => $month, 'year' => $year, 'admin_id' => $admin_id];
//$data           = $this->events_class->get_events($filter);
//$events_data    = gArrayItem($data,'events');
//$calendar_data  =  $this->events_class->getCalendarEventsJson($month, $year, $events_data);




?>

<div class="row">
    <div class="col-md-8">
        <h2 class="mb-4 pg_title">Calendar</h2>
    </div>
    <div class="col-md-4 text-right">
        <a href="#" class="btn btn-sm btn-primary btnAddEvent" ><i class="fa fa-plus"></i> Add New Event</a>
    </div>
</div>
<div class="events_wrap">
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
                                if($admin_id == gArrayItem($admin,'ID')) echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname');
                            }
                        }else{
                            echo 'All';
                        }
                        ?>
                    </span>
                    <i class="fas fa-angle-down"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                    <a class="dropdown-item"  href="<?php echo wcrm_admin_url('events/calendar').'?month='.$month.'&year='.$year ?>" data-admin_id="all"  >All</a>
                    <?php 
                    foreach($wcrm_admins as $admin){
                        ?>
                        <a class="dropdown-item"  href="<?php echo wcrm_admin_url('events/calendar').'?month='.$month.'&year='.$year.'&admin='.gArrayItem($admin,'ID') ?>" data-admin_id="<?php echo gArrayItem($admin,'ID') ?>"  ><?php echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?></a>
                        <?php
                    }
                    ?>
                    <a class="dropdown-item"  href="<?php echo wcrm_admin_url('events/calendar').'?month='.$month.'&year='.$year.'&admin=0' ?>" data-admin_id="0"  >None</a>
                </div>
            </div>                            
        </div>
        <div id="maincalendar"><div id="wcrm_calendar"></div></div>

    </div>
    <div class="details" id="details">
        <div class="default">
            <div class="miniCalendars">
                <?php 
                for($a = 1; $a < 5; $a++){
                    ?>
                    <div>
                        <div class="p-2">
                            <?php
                            $ctime          = mktime(0,0,0,$month,1,$year);
                            $month1         = date("n",strtotime("+".$a." Months",$ctime));
                            $year1          = date("Y",strtotime("+".$a." Months",$ctime));
                            $filter1         = ['month' => $month1, 'year' => $year1, 'admin_id' => $admin_id];
                            $data1           = $this->events_class->get_events($filter1);
                            $events_data1    = gArrayItem($data1,'events');
                            echo $this->events_class->getMiniCalendarHtml($month1, $year1, $events_data1);

                            ?>
                        </div>
                    </div>
                    <?php 
                }
                ?>
            </div>
        </div>
        <div class="event-detail">
        </div>
        <?php
        /*
        $events_data2 = json_decode($calendar_data,true);
        foreach($events_data2 as $data){
            foreach($events_data as $event_data){
                if(gArrayItem($event_data,'ID') == gArrayItem($data,'event_id')){

                    $event_num = gArrayItem($data,'id');
                    $admin_id = gArrayItem($event_data,'admin_id');

                    $initials = wcrm_get_admin_initials($admin_id);


                    echo '<div class="collapse" id="eventDetail-'.$event_num.'" >';
                    echo '<div class="card">';
                    echo '<div class="card-header">';
                    echo '<h4 class="card-title mb-0 admin'.$admin_id.'">';
                    if($initials != '') echo '<span class="admin-initials admin-initials-'.$admin_id.' mr-2" >'.$initials.'</span> ';
                    echo stripcslashes(wcrm_get_status_name_text(gArrayItem($event_data,'service_type')));
                    echo '</h4>';
                    echo '<div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#eventDetail-'.$event_num.'" ><img src="'.wcrm_icon('close-1.svg').'" ></a></div>';
                    echo '</div>';
                    echo '<div class="card-body" style="background-color:#f8fdfe">';

                    include('event-detail.php');

                    echo '</div></div></div>';

                    break;
                }
            }
        }
        */
        ?>
    </div>
</div>

<?php  ob_start(); ?>
<style type="text/css">

    .header-desktop{
        position: absolute;
    }
    .dropdown-toggle::after{
        display:none;
    }
    .dropdown-toggle:hover{
        text-decoration: none !important;
    }

    .calendar_wrap .card-header .calendar_title{
        max-width:450px;
        width:calc(100% - 150px);
        float:left;
    }

    .calendar_wrap .card-header .calendar_title > div{
        vertical-align: top;
    }
    .calendar_wrap .card-header .calendar_title > div h4{
        line-height: 30px;
        font-weight: 400;
        font-size: 20px;
    }

    .calendar_wrap .card-header .calendar_view_type{
        float:right;
    }
    .calendar_wrap .card-header .calendar_view_type .dropdown-toggle{
        font-size:20px;
        font-weight: 400;
    }
    .calendar_wrap .card-header:after{
        clear:both;
        content:'';
    }

    .events_wrap{
        margin-left:-10px;
        width:calc(100vw - 300px);
        overflow: hidden;
        margin-bottom: 100px;
    }
    .events_wrap > div{
        display: inline-block;
        vertical-align: top;
    }
    .events_wrap .calendar_wrap{
        width:calc(60% - 10px);
        margin-right:10px;
    }
    .events_wrap #details{
        width:39%;
    }

    .events_wrap #details .miniCalendars > div{
        display:inline-block;
        width:49%;
    }


    .card a, .card button i, .card .arrow i{
        color:#142c47 !important;
    }
    .card a:hover{
        text-decoration: underline;
    }

    .events_wrap .card-body{
        font-size:12px;
    }



    .card a.btn-plain-orange{
        font-size:14px;
        color:#FD780D !important;
    }
    .btn-addMoreInspectionDate:hover{
        color:#027bff !important;
    }

    .card a.activityActionBoxes .inspection_data_tbl{
        margin-bottom: 20px;
    }


    [data-toggle="openDetail"]{
        cursor: pointer;
    }

    #wcrm_calendar{
        border: 1px solid #C8CFD4;
        padding:10px;
        border-radius: 15px;
    }
    .fc-header-toolbar{
        margin-top:-10px;
        margin-left:-10px;
        margin-right:-10px;
        background-color: #e2f2fe;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        color: #142c47;        
        padding:10px 10px 10px 0px;
    }

    .fc-view-harness{
    }

    @media screen and (max-width: 1490px) {
        .events_wrap .card-title{
            font-size:16px;
        }
    }

    @media screen and (max-width: 1200px) {
        .events_wrap .calendar_wrap{
            width:calc(75% - 10px);
        }
        .events_wrap #details{
            width:24%;
        }
        .events_wrap #details .miniCalendars > div{
            width:100%;
        }
    }

</style>
<?php
include('events-styles.php');

$head_codes .= ob_get_clean(); 
?>


<?php  ob_start(); ?>


<?php
global $wcrm_configs;
include('events-scripts.php');
?>
<script type="text/javascript">
    function openEventDetail(event){
        $('#details').find('.default').hide();
        $('#details').find('.event-detail').html('<div class="alert alert-info mt-4"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Loading...</div>');

        $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_event_detail_box&event='+event.id, function (data){
            $('#details').find('.event-detail').html(data);
            initEventDetail();
        });

        targetOffset = $('#details').offset().top - 20;

        $("html, body").animate({ scrollTop: targetOffset }, 200);
    }   
    function closeEventDetail(obj){
        $('#details').find('.default').show();
        $('#details').find('.event-detail').html('');

        return false;
    } 

    $(document).ready(function (){
        $('#details').find('.collapse').on('hidden.bs.collapse', function () {
            $('#details').find('.default').slideDown('fast');

        })

            setTimeout(function (){
                $('#wcrm_calendar').find('.fc-header-toolbar').find('.fc-toolbar-chunk:last-child').append($('.admin_assignee'));
            },1000);

    });
</script>


<?php $foot_codes .= ob_get_clean(); ?>