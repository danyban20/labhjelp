<?php 
global $wpdb, $foot_codes, $inspection_data, $product_quotes, $service_history;

$calendar_view_type = get_transient('wcrm_calendar_view');
if($calendar_view_type == '') $calendar_view_type = 'month';

$year = GET_Request('year');
if($year == '') $year = date("Y");

$month = GET_Request('month');

if($month == '') $month = date("n");

$calendar_month = mktime(0,0,0,$month,1,$year);

$filter         = ['month' => $month, 'year' => $year];
$data           = $this->events_class->get_events($filter);
$events_data    = gArrayItem($data,'events');
$calendar_data  =  $this->events_class->getCalendarEventsJson($month, $year, $events_data);




/*
$calendar_data = [];

if($calendar_view_type == 'day'){

}elseif($calendar_view_type == 'week'){

    $weeknum = GET_Request('weeknum');

    if($weeknum == ''){
        $weeknum = date("W");
    }

    $weeks  = date('W', strtotime("$year-12-28"));
    $date   = new DateTime("$year-01-01");
    $date->modify("Sunday this week");
    $date->modify("-1 Week");
    $date->modify('+' . ($weeknum - 1) * 7 . ' days');
    $start = $date->format('Y-m-d').' 00:00:00';
    $date->modify("+6 Days");
    $end = $date->format('Y-m-d').' 23:59:59';

    $filter         = ['from_date' => $start, 'to_date' => $end];
    $data           = $this->events_class->get_events($filter);
    $events_data    = gArrayItem($data,'events');
    $calendar_data  =  $this->events_class->getWeekHtml($start, $end, $events_data);

    $prev_link  = wcrm_admin_url('events/calendar');
    $next_link  = wcrm_admin_url('events/calendar');
    if($weeknum == $weeks){
        $next_link .= '?year='.($year+1).'&weeknum=1';
    }else{
        $next_link .= '?year='.$year.'&weeknum='.($weeknum+1);
    }

    if($weeknum == 1){
        $year2  = $year-1;
        $weeks2 = date('W', strtotime("$year2-12-28"));
        $prev_link .= '?year='.$year2.'&weeknum='.$weeks2;
    }else{
        $prev_link .= '?year='.$year.'&weeknum='.($weeknum-1);
    }

    $title      = '<b>Week '.$weeknum.'</b>';
    if(date("F",strtotime($start)) == date("F",strtotime($end))){
        $title .= "&nbsp;&nbsp;&nbsp;".date("F j",strtotime($start)).' - '.date("j",strtotime($end));
    }else{
        $title .= "&nbsp;&nbsp;&nbsp;".date("F j",strtotime($start)).' - '.date("F j",strtotime($end));
    }
    if($year != date("Y")) $title .= ' '.$year;


}else{

    $month = GET_Request('month');

    if($month == '') $month = date("n");

    $calendar_month = mktime(0,0,0,$month,1,$year);

    $filter         = ['month' => $month, 'year' => $year];
    $data           = $this->events_class->get_events($filter);
    $events_data    = gArrayItem($data,'events');
    $calendar_data  =  $this->events_class->getCalendarHtml($month, $year, $events_data);

    $prev_link  = wcrm_admin_url('events/calendar').'?month='.date("n",strtotime("-1 Month",$calendar_month)).'&year='.date("Y",strtotime("-1 Month",$calendar_month));
    $next_link  = wcrm_admin_url('events/calendar').'?month='.date("n",strtotime("+1 Month",$calendar_month)).'&year='.date("Y",strtotime("+1 Month",$calendar_month));
    $title      = date("F Y",$calendar_month);
}
*/




?>

<div class="row">
    <div class="col-md-8">
        <h2 class="mb-4 pg_title">Events Calendar</h2>
    </div>
    <div class="col-md-4 text-right">
        <a href="#" class="btn btn-sm btn-primary" data-target="#addEventModal" data-toggle="modal"><i class="fa fa-plus"></i> Add New Event</a>
    </div>
</div>
<div class="events_wrap">
    <div class="calendar_wrap">

        <div id="wcrm_calendar"></div>
        <?php /*
        <div class="card">
            <div class="card-header">
                <div class="calendar_title">
                    <?php
                    if($calendar_view_type == 'day'){

                    }else{
                        ?>
                            <div class="d-inline">
                                <a href="<?php echo $prev_link ?>"><i class="fa fa-angle-left" style="font-size: 28px;"></i></a>
                            </div>
                            <div class="d-inline ml-4 mr-4">
                                <h4 class="w-auto d-inline"><?php echo $title ?></h4>
                            </div>
                            <div class="d-inline">
                                <a href="<?php echo $next_link ?>"><i class="fa fa-angle-right" style="font-size: 28px;"></i></a>
                            </div>
                        <?php
                    }
                    ?>
                </div>
                <div class="calendar_view_type">
                    <div class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"  >
                            <span><?php echo ucfirst($calendar_view_type) ?></span>
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="z-index:9">
                            <a class="dropdown-item"  href="#" data-view="month"  >Month</a>
                            <a class="dropdown-item"  href="#" data-view="week"  >Week</a>
                            <a class="dropdown-item"  href="#" data-view="week"  >Day</a>
                        </div>
                    </div>  
                </div>
            </div>
            <div class="card-body">
                <?php 

                if($calendar_view_type == 'day'){

                }elseif($calendar_view_type == 'week'){
                    echo gArrayItem($calendar_data,'calendar_html'); 
                }else{
                    echo gArrayItem($calendar_data,'calendar_html'); 
                }
                ?>
            </div>
        </div>
        */ ?>
    </div>
    <div class="details" id="details">
        <?php //echo gArrayItem($calendar_data,'details_html'); ?>
        <?php
        $events_data2 = json_decode($calendar_data,true);
        foreach($events_data2 as $data){
            //echo print_r_pre($data);
            foreach($events_data as $event_data){
                if(gArrayItem($event_data,'ID') == gArrayItem($data,'event_id')){

                    $event_box_id = gArrayItem($data,'id');
                    $admin_id = gArrayItem($event_data,'admin_id');

                    $initials = wcrm_get_admin_initials($admin_id);


                    echo '<div class="collapse" id="eventDetail-'.$event_box_id.'" >';
                    echo '<div class="card">';
                    echo '<div class="card-header">';
                    echo '<h4 class="card-title mb-0 admin'.$admin_id.'">';
                    if($initials != '') echo '<span class="admin-initials admin-initials-'.$admin_id.'" >'.$initials.'</span> ';
                    echo stripcslashes($data['title']);
                    echo '</h4>';
                    echo '<div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#eventDetail-'.$event_box_id.'" ><img src="'.wcrm_icon('close-1.svg').'" ></a></div>';
                    echo '</div>';
                    echo '<div class="card-body">';

                    include('event-detail.php');

                    echo '</div></div></div>';

                    break;
                }
            }
        }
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
        width:calc(70% - 10px);
        margin-right:10px;
    }
    .events_wrap #details{
        width:29%;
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



    @media screen and (max-width: 1490px) {
        .events_wrap .card-title{
            font-size:16px;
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


<?php $foot_codes .= ob_get_clean(); ?>