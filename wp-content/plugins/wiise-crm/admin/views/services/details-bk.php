<?php 
global $wpdb, $foot_codes;

$pg_title   = 'Service Details';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$service = $this->services_class->get_service(GET_Request('id'));

//echo print_r_pre($service);

$service_address   = [];
$customer_firstname      = 'Customer';
$customer_lastname       = '';
$customer_firstname2     = '-';
$service_id              = gArrayItem($service,'ID');
$customer_email          = '';
if($service_id > 0){
    if(gArrayItem($service,'user_id') > 0){
        $user                   = $this->users_class->get_user(gArrayItem($service,'user_id'));
        $customer_email         = gArrayItem($user,'user_email');
        $customer_firstname     = gArrayItem($user,'firstname');
        $customer_lastname      = gArrayItem($user,'lastname');

        if($customer_firstname != '') $customer_firstname2 = gArrayItem($user,'firstname');
    }
}

if($customer_firstname == '') $customer_firstname = 'Customer';

$assignee_name  = 'None';
$assignee       = [];
$assignee_link  = '';
if(gArrayItem($service,'admin_id') > 0){
    $assignee = $this->users_class->get_user(gArrayItem($service,'admin_id'));
    if(gArrayItem($assignee,'ID') > 0){
        $assignee_name = gArrayItem($assignee,'firstname').' '.gArrayItem($assignee,'lastname');
        $assignee_link = wcrm_admin_url('admins/edit').'?id='.$assignee['ID'];
    }
}


$data = $this->services_class->get_activities(['service_id' => $service_id,'parent_id' => 0]);
$activities = gArrayItem($data,'activities');

$this->services_class->mark_service_read($service_id);

//echo print_r_pre($activities);

$datetime1 = new DateTime(gArrayItem($service,'dateadded'));
$datetime2 = new DateTime();

// Calculate the difference
$interval = $datetime1->diff($datetime2);

// Display the difference in a readable format

if($interval->y > 0){
    $duration = $interval->y;
    $duration_type = 'years';
}elseif($interval->m > 0){
    $duration = $interval->m;
    $duration_type = 'months';
}elseif($interval->d > 0){
    $duration = $interval->d;
    $duration_type = 'days';
}elseif($interval->h > 0){
    $duration = $interval->h;
    $duration_type = 'hrs';
}elseif($interval->m > 0){
    $duration = $interval->m;
    $duration_type = 'mins';
}else{
    $duration = $interval->s;
    $duration_type = 'secs';
}

$last_activity      = $this->services_class->get_last_activity(['service_id' => $service['ID']]);
$last_action_name   = '-';


if(gArrayItem($last_activity,'admin_id') > 0){
    $admin = get_user_by('ID',gArrayItem($last_activity,'admin_id'));
    if($admin){
        $last_action_name = get_user_meta($admin->ID,'first_name',true).' '.get_user_meta($admin->ID,'last_name',true);
    }
}else{
    $last_action_name = 'Customer';
}
$last_action_type = gArrayItem($last_activity,'action');

$resolved_date = '-';
$resolved_txt = 'Not yet';
if(gArrayItem($service,'date_resolved') != null){
    $resolved_date = date("n M",strtotime(gArrayItem($service,'date_resolved')));
    $resolved_txt = date("Y",strtotime(gArrayItem($service,'date_resolved')));
}

$num_actions = $this->services_class->count_actions($service['ID']);

$date_to_complete = get_post_meta($service_id,'date_to_complete',true);
if($date_to_complete != ''){
    $date_to_complete = date("m/d/Y",strtotime($date_to_complete));
}

$commitments = 0;

$details_4_html = '';


$filter             = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];


if(GET_Request('admin_id')) $filter['admin_id'] = GET_Request('admin_id');
if(GET_Request('user_id'))  $filter['user_id'] = GET_Request('user_id');
if(GET_Request('filter'))   $filter['filter'] = GET_Request('filter');


$other_cases = [];
if(gArrayItem($service,'user_id') > 0){
    $data2 = $this->services_class->get_services(['user_id' => gArrayItem($service,'user_id'), 'exclude' => [gArrayItem($service,'ID')]]);
    $other_cases = gArrayItem($data2,'services');
}


//echo print_r_pre($other_cases);
?>


<h2 class="mb-4">Service Case Ref. <span class="text-blue">#<?php echo wcrm_get_service_number($service) ?></span></h2>
<div class="topboxes">
    <div class="boxes">
        <div class="box">
            <h5>Received</h5>
            <h4><?php echo date("j M Y",strtotime(gArrayItem($service,'dateadded'))) ?></h4>
        </div>
        <div class="box">
            <h5>Duration time</h5>
            <h4><?php echo $duration.' '.$duration_type ?></h4>
        </div>
        <div class="box">
            <h5>Last Action</h5>
            <h4><?php echo $last_action_name ?></h4>
        </div>
        <div class="box">
            <h5>Action</h5>
            <h4><?php echo wcrm_get_status_name_text($last_action_type) ?></h4>
        </div>
        <div class="box">
            <h5>Resolved</h5>
            <h4><?php echo (gArrayItem($service,'status') == 'service_completed') ? 'Yes' : 'Not Yet' ?></h4>
        </div>
    </div>
    <div class="action">
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle btn-sm btn-rounded pl-4 pr-4" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateServiceDetailsModal" >Edit Details</a>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateServiceDescriptionModal" >Edit Description</a>
                <a class="dropdown-item btnDeleteService" data-service_id="<?php echo $service['ID'] ?>" href="#"  >Delete</a>
            </div>
        </div>                            
    </div>
</div>
<div class="row">
    <div class="col-md-3 order-md-1 details-1">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-9"><h4 class="card-title mb-0">Case Details</h4></div>
                    <div class="col-3 text-right"><a href="#" data-toggle="modal" data-target="#updateServiceDetailsModal"><i class="fas fa-pencil-alt" title="Edit Details"></i></a></div>
                </div>
            </div>
            <div class="card-body">
                <div><b>ID:</b></div>
                <div class="mb-2"><?php echo wcrm_get_service_number($service) ?></div>
                <div><b>Status:</b></div>
                <div class="mb-2"><?php echo wcrm_get_status_name_text(gArrayItem($service,'status')) ?></div>
                <div><b>Service Type:</b></div>
                <div class="mb-2"><?php echo wcrm_get_status_name_text(gArrayItem($service,'service_type')) ?></div>
                <div><b>Date To Complete:</b></div>
                <div class="mb-2"><?php echo $date_to_complete ?></div>
                <div><b>Assigned To:</b></div>
                <div class="mb-2">
                    <?php 
                    echo ($assignee_link != '') ? '<a href="'.$assignee_link.'" target="_blank" >' : '';
                    echo $assignee_name;
                    echo ($assignee_link != '') ? '</a>' : '';
                    ?>                        
                </div>
            </div>
        </div>
        <?php
        $inspection_data = $this->services_class->get_inspection_data($service);
        if(count($inspection_data) > 0){
            ?>
            <div class="card inspection_datails">
                <div class="card-header"><h4 class="card-title mb-0">Inspection Details</h4></div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th style="width:20px">&nbsp;</th>
                        </tr>
                        <?php
                        $ctr = 0;
                        //echo print_r_pre($inspection_data);
                        foreach($inspection_data as $data){
                            $i_status = gArrayItem($data,'status');
                            if($i_status == 'manual') $i_status = 'added';
                            if($i_status == 'approve') $i_status = 'approved';
                            if($i_status == 'decline') $i_status = 'declined';
                            ?>
                            <tr>
                                <td><?php echo wcrm_date_format($data['date']) ?></td>
                                <td><?php echo wcrm_get_status_name_text($i_status) ?></td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <?php
                                            if($i_status == 'completed'){
                                            }elseif($i_status == 'approved' || $i_status == 'approved_admin' || $i_status == 'added'){
                                                ?>
                                                <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#complete_inspection_<?php echo gArrayItem($data,'activity_id').'_'.$ctr ?>" >Complete</a>
                                                <?php
                                            }elseif($i_status == 'declined'){
                                            }else{
                                                ?>
                                                <a class="dropdown-item"  href="#" data-toggle="modal" data-target="#inspectionDateApprovedModal<?php echo $ctr ?>">Approve</a>
                                                <?php
                                            }
                                            ?>
                                            <a class="dropdown-item btnDeleteInspectionDate" data-id="<?php echo $ctr ?>" href="#"  >Delete</a>
                                        </div>
                                    </div>                            
                                </td>
                            </tr>
                            <?php
                            ob_start();
                            ?>

                            <div class="modal fade" id="inspectionDateApprovedModal<?php echo $ctr ?>" tabindex="-1" aria-labelledby="inspectionDateApprovedLabel<?php echo $ctr ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form method="post">
                                        <input type="hidden" name="wcrm_action" value="manually_approve_service_inspection">
                                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                        <input type="hidden" name="date_ctr" value="<?php echo $ctr ?>">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="inspectionDateApprovedLabel<?php echo $ctr ?>">Approve Inspection Date</h5>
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
                            <div class="modal fade" id="inspectionDateCompletedModal<?php echo $ctr ?>" tabindex="-1" aria-labelledby="inspectionDateCompletedLabel<?php echo $ctr ?>" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form method="post">
                                        <input type="hidden" name="wcrm_action" value="complete_service_inspection">
                                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                        <input type="hidden" name="date_ctr" value="<?php echo $ctr ?>">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="inspectionDateCompletedLabel<?php echo $ctr ?>">Complete Inspection</h5>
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
                                                <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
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
                    <div class="col-3 text-right"><a href="#" data-toggle="modal" data-target="#updateServiceDescriptionModal"><i class="fas fa-pencil-alt" title="Edit Description"></i></a></div>
                </div>
            </div>
            <div class="card-body">
                <div><b>Subject:</b></div>
                <div class="mb-4"><?php echo gArrayItem($service,'subject') ?></div>
                <div><b>Description:</b></div>
                <?php echo nl2br(stripslashes(gArrayItem($service,'description'))) ?>
            </div>
        </div>
    </div>
    <div class="col-md-3 order-md-3 details-2">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-9"><h4 class="card-title mb-0">Customer Details</h4></div>
                    <div class="col-3 text-right"><a href="<?php echo wcrm_admin_url('customers/edit').'/?id='.$service['user_id'] ?>" target="_blank" ><i class="fas fa-pencil-alt" title="Edit User"></i></a></div>
                </div>
            </div>
            <div class="card-body text-left">
                <?php 
                $user_id        = $service['user_id'];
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

                echo '<p class="mb-2"><b>Name</b><br>';
                echo ($prefix != '') ? $prefix.' ' : '';
                echo $customer_firstname2.' '.$customer_lastname.' '.$suffix;
                echo '</p>';
                echo '<p class="mb-2"><b>Username</b><br>';
                echo '<a href="'.wcrm_admin_url('customers/edit').'/?id='.$service['user_id'].'" target="_blank" >'.$customer_email.'</a>';
                echo '</p>';
                echo '<p class="mb-2"><b>Address</b><br>';
                echo $address;
                echo '</p>';

                $company_name       = '-';
                $company_address    = '-';

                $company_id = get_user_meta($service['user_id'],'company_id',true);
                if($company_id > 0){
                    $company = $this->companies_class->get_company($company_id);
                    if($company){

                        $company_name = '<a href="'.wcrm_admin_url('companies/edit').'?id='.$company_id.'" target="_blank" >'.gArrayItem($company,'post_title').'</a>';
                        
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

                echo '<hr>';
                echo '<p class="mb-2"><b>Company Name</b><br>'.$company_name.'</p>';
                echo '</p>';

                echo '<p class="mb-2"><b>Address</b><br>'.$company_address.'</p>';
                ?>
            </div>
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
                            ?>
                            <li>
                                <a href="<?php echo wcrm_admin_url('services/details').'?id='.gArrayItem($case,'ID') ?>" target="_blank" >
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
    <div class="col-md-6 order-md-2 details-3">
        <div class="card">
            <div class="card-header"><h4 class="card-title mb-0">Activity</h4></div>
            <div class="card-body">
                <?php
                if(count($activities) > 0){
                    echo '<div id="activities">';
                    include('activities.php');
                    echo '</div>';
                }else{
                    echo '<div class="alert alert-warning" >No data found.</div>';
                    ?>
                        <div class="border rounded p-3 mb-3 position-relative">
                            <form method="post">
                                <input type="hidden" name="wcrm_action" value="save_service_comment">
                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                <input type="hidden" name="parent_id" value="0">
                                <div class="form-group">
                                    <label>Write Comment:</label>
                                    <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                                </div>
                                <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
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
    <div class="col-md-6 order-md-4 details-4" style="display: none;">
        <div class="activityActionBoxes" style="position:relative"><?php echo $details_4_html ?></div>
    </div>
</div>

<?php  ob_start(); ?>
<link type="text/css" rel="stylesheet" href="<?php echo plugins_url('wiise-crm').'/admin/css/bootstrap-datetimepicker.min.css' ?>">
<style type="text/css">
    .dropdown-toggle::after{
        display:none;
    }

    .details-1, .details-2, .details-4 {
        transition: width 0.5s ease, opacity 0.5s ease;
    }

    .card a, .card button i, .card .arrow i{
        color:#142c47 !important;
    }
    .card a:hover{
        text-decoration: underline;
    }

    .topboxes{
        margin-bottom:15px;
        position: relative;
        width:100%;
        min-height:40px;
    }
    .topboxes .boxes{
        max-width:calc(100% - 160px);
    }
    .topboxes .boxes > div{
        margin-right:15px;
        display:inline-block;
        background-color:#eff9ff;
        color:#000;
        border-radius: 10px;
        padding:15px 20px;
    }
    .topboxes .boxes > div h5{
        font-size:14px;
        font-weight:100;
    }
    .topboxes .boxes > div h4{
        font-size:22px;
        color:#027bff;
    }
    .topboxes .action{
        position:absolute;
        right:0;
        top:20px;
    }


    .service_summary{

    }
    .service_summary > div{
        float:left;
        width:20%;
        text-align: center;
    }
    .service_summary h6{
        color:#858585;
        padding:0px 10px;
        font-size:12px;
    }
    .service_summary h2{
        color:#027BFE;
        font-size:22px;
        margin:10px 0;
        padding:0px 10px;
        overflow: hidden;
    }
    .service_summary h4{
        color:#027BFE;
        font-size:14px;
        padding:0px 10px;
    }
    .service_summary:after{
        display:block;
        content:"";
        clear:both;
    }
    .activity{
        border:1px solid #DCE3E9;
        border-radius: 10px;
        margin-bottom:10px;
    }
    .activity.reply, .replySub{
        margin-left:40px;
        background-color: #F2F6F9;
    }
    .activity .title{
        color:#102972;
        font-weight: bold;
        font-size:18px;
    }
    .activity i{
        color:#102972;
        font-size:20px;
    }
    .activity i.fa-paper-plane{
        color:#00ab2e !important;
    }
    .activity .date{
        font-size:12px;
        text-align: right;
        color:#999;
        font-style: italic;
    }
    .activity .action{
        font-weight:bold;
    }
    .activity > .row > .col-1{
        text-align: center;
    }
    .activity > .row > .col-1 i{
        font-size:40px;
    }

    .activity.author-admin .title{
        color:#0F66D0;
        font-weight: bold;
    }
    .activity.author-admin i{
        color:#E36304;
    }
    .activity-item .col-md-4{
        position:relative;
    }
    .activity-item .col-md-4 .date{
        padding-right:35px;
    }
    .activity-item .col-md-4 .action{
        position:absolute;
        top:-5px;
        right:10px;
    }
    .activity-item .col-md-4 .action .dropdown-item{
        font-size: 14px;
    }

    .activity-item{
        position: relative;
    }
    .activity-item .icon{
        position: absolute;
        left:0;
        top:0;
        width:75px;
        background-color: #E2F2FE;
        height:100%;
    }
     .reply .activity-item .icon{
        background-color: #F2F6F9;
    }
    .activity-item .icon > div{
        border:1px solid #4C5866;
        border-radius: 50%;
        width:50px;
        height:50px;
        background-color: #fff;
        position: absolute;
        top: calc(50% - 25px);
        right: calc(50% - 25px);
        padding:11px;
    }
    .activity-item .detail{
        width:calc(100% - 110px);
        margin-left:90px;
        margin-right:20px;
        position: relative;
        padding:15px 0;
    }
    .activity-item .detail .title{
        width:calc(100% - 135px);
    }
    .activity-item .detail .date{
        position: absolute;
        top:15px;
        right:25px;
    }
    .activity-item .detail .action{
        position: absolute;
        top:10px;
        right:5px;
    }
    .activity-item .arrow{
        position:absolute;
        top:0;
        right:0;
        height:100%;
        width:20px;
        display: none;
    }
    .activity-item:hover .arrow{
        background-color: #E2F2FE;
        display:block;
    }
    .activity-item .arrow i{
        position: absolute;
        top:calc(50% - 10px);
        right:5px;
    }
    .activity-item:after{
        clear:both;
        content:'';
        display: block;
    }

    .inspection_data_tbl{
        border-left:5px solid #027afe;
        padding:10px;
        background-color: #fff;
        border-radius: 5px;
        margin-top:5px;
        margin-bottom:5px;
        display:inline-block;
        width:auto;
    }
    .inspection_data_tbl i{
        font-size:12px;
        color:#000 !important;
    }

    .inspection_task_tbl{
        border-left:5px solid #027afe;
        padding:10px;
        background-color: #fff;
        border-radius: 5px;
        margin-top:5px;
        margin-bottom:5px;
        display:inline-block;
        width:auto;
    }
    .inspection_task_tbl i{
        font-size:12px;
        color:#000 !important;
    }


    .activity_detail_box .action-btn{
        margin-top:20px;
        border-top:1px solid #c6ced4;
        margin-left:-1.25rem;
        margin-right:-1.25rem;
        margin-bottom:10px;
        padding-left:1.25rem;
        padding-right:1.25rem;
        padding-top:10px;
    }

    .activity_detail_box .action-btn > div{
        max-width:400px;
        margin:0px auto;
    }
    .activity_detail_box .action-btn > div button{
        width:calc(100% - 40px);
        display: inline-block;
    }
    .activity_detail_box .action-btn > div .dropdown{
        display:inline-block;
        width:20px;
        margin-left:10px;
    }

    .gmail_quote{
        display:none;
    }
    .activity #reply-intro{
        display:none;
    }
    .activity blockquote{
        display:none;
    }

    .activity wcrm@wiise.no{
        display:none;
    }
    .activity .dropdown button:after{
        display:none;
    }
    .activity .dropdown button i{
        font-size:16px;
    }
    .editable .edit-btn{
        display:none;
    }
    .editable:hover .edit-btn{
        display:inline-block;
    }

    .dropdown-menu{
        border-radius: 10px;
    }
    .dropdown-menu a{
        font-size:13px;
        padding-top:1px;
        padding-bottom: 1px;
        padding-left:15px;
        padding-right:15px;
    }
    .dropdown-menu a:hover{
        background-color: #E2F2FE;
    }
    .bootstrap-datetimepicker-widget .timepicker-hour,
    .bootstrap-datetimepicker-widget .timepicker-minute,
    .bootstrap-datetimepicker-widget .timepicker-second{
        font-size:12px;
    }

    .other_cases{
        padding:0;
    }
    .other_cases ul{
        list-style: none;
    }
    .other_cases ul li{
        border-bottom:1px solid #ccc;
        padding-top:8px;
        padding-bottom:8px;
        padding-left:1.25rem;
        padding-right:1.25rem;
    }
    .other_cases ul li a{
        color:#142c47;
    }
    .other_cases ul li a i{
        font-size:20px;
        margin-right:5px;
    }
    .other_cases ul li a:hover{
        color:#f16d0a;
    }
    .other_cases ul li:last-child{
        border-bottom:0px none;
    }

    .inspection_datails .card-body{
        padding:0px 0px 10px 0px;
    }
    .inspection_datails .card-body table tr th{
        padding-top:10px;
    }
    .inspection_datails .card-body table tr th:first-child, .inspection_datails .card-body table tr td:first-child{
        padding-left:15px;
    }
    .inspection_datails .card-body table tr th:last-child, .inspection_datails .card-body table tr td:last-child{
        padding-right:15px;
    }

    .collapse .card-body{
        background-color: #f8fdfe;
    }
    .collapse .card-body .form-control{
        background-color: #fefeff;
        border-color:#c6cfd5 !important;
    }

</style>
<?php $head_codes .= ob_get_clean(); ?>


<?php  ob_start(); ?>


<?php
global $wcrm_configs;


$service_status = gArrayItem($wcrm_configs,'service_status');
if(!is_array($service_status)) $service_status = [];
?>
<div class="modal fade" id="updateServiceDescriptionModal" tabindex="-1" aria-labelledby="updateServiceDescriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="post">
            <input type="hidden" name="wcrm_action" value="update_service_description">
            <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateServiceDescriptionModalLabel">Update Description</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label>Details</label>
                        <textarea name="description" class="form-control form-control-sm wysiwyg-input" style="min-height: 300px;"><?php echo stripslashes(gArrayItem($service,'description')) ?></textarea>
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


<div class="modal fade" id="updateServiceDetailsModal" tabindex="-1" aria-labelledby="updateServiceDetailsLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post">
            <input type="hidden" name="wcrm_action" value="update_service_details">
            <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateServiceDetailsLabel">Update Service Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Service Type</label>
                        <select name="service_type" class="form-control form-control-sm">
                            <option value="">Select One</option>
                            <?php foreach($services_types as $service_type){ ?>
                                <option value="<?php echo gArrayItem($service_type,'post_name') ?>" <?php echo gArrayItem($service_type,'post_name') == gArrayItem($service,'service_type') ? 'selected' : '' ?> ><?php echo gArrayItem($service_type,'post_title') ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control form-control-sm">
                            <?php 
                            foreach($service_status as $status){
                                ?>
                                <option value="<?php echo $status ?>" <?php echo (gArrayItem($service,'status') == $status) ? 'selected' : '' ?> ><?php echo wcrm_get_status_name_text($status) ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date To Complete</label>
                        <input name="date_to_complete" class="form-control form-control-sm datepicker" type="text" value="<?php echo $date_to_complete ?>" >
                    </div>
                    <?php
                    $data   = $this->users_class->get_admins();
                    $admins = gArrayItem($data,'users');
                    ?>
                    <div class="form-group">
                        <label>Assign To</label>
                        <select name="admin_id" class="form-control form-control-sm" >
                            <option value="0">None</option>
                            <option value="<?php echo get_current_user_id() ?>" <?php echo ($service['admin_id'] == get_current_user()) ? 'selected' : '' ?> >You</option>
                            <?php 
                            foreach($admins as $admin){
                                ?>
                                <option value="<?php echo $admin['ID'] ?>" <?php if($admin['ID'] == $service['admin_id']) echo 'selected' ?> ><?php echo get_user_meta($admin['ID'],'first_name',true).' '.get_user_meta($admin['ID'],'last_name',true) ?></option>
                                <?php
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" value="<?php echo gArrayItem($service,'subject') ?>" class="form-control form-control-sm" >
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





<script type="text/javascript" src="<?php echo plugins_url('wiise-crm').'/admin/js/moment.js' ?>" ></script>
<script type="text/javascript" src="<?php echo plugins_url('wiise-crm').'/admin/js/bootstrap-datetimepicker.js' ?>" ></script>
<script type="text/javascript">
    $(document).ready(function (){

        $('.datepicker').datetimepicker({icons: { time: '' },  format: 'L'});

        $('.gmail_quote').each(function (){
            $(this).prev('br').hide();
            $(this).next('br').hide();
        });

        $('.btnDeleteActivity').click(function (e){
            if(confirm('Delete Activity?')){
                window.location = '<?php echo wcrm_admin_url('services').'?wcrm_action=delete_service_activity&id=' ?>' + $(this).attr('data-id');
            }
            e.preventDefault();
        });
        $('.btnDeleteInspectionDate').click(function (e){
            if(confirm('Delete inspection date?')){
                window.location = '<?php echo wcrm_admin_url('services').'?wcrm_action=delete_inspection_date&service_id='.$service_id.'&date_ctr=' ?>' + $(this).attr('data-id');
            }
            e.preventDefault();
        });
    });
</script>
<?php $foot_codes .= ob_get_clean(); ?>