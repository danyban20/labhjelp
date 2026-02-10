 <?php 
global $wpdb, $foot_codes, $inspection_data, $product_quotes, $service_history;

$product_quotes = [];

$pg_title   = 'Service Details';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$service = $this->services_class->get_service(GET_Request('id'));
echo print_r_pre($service);
die();

$logged_user_id = get_current_user_id();

if(gArrayItem($service,'ID') > 0){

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

    $service['customer_firstname']  = $customer_firstname;
    $service['customer_lastname']   = ($customer_lastname != '') ? $customer_lastname : 'Name';

    $assignee_name  = 'None';
    $assignee       = [];
    $assignee_link  = '';
    if(gArrayItem($service,'admin_id') > 0){
        $assignee = $this->users_class->get_user(gArrayItem($service,'admin_id'));
        if(gArrayItem($assignee,'ID') == $logged_user_id){
            $assignee_name = 'You';
            $assignee_link = wcrm_admin_url('admins/edit').'?id='.$assignee['ID'];
        }elseif(gArrayItem($assignee,'ID') > 0){
            $assignee_name = gArrayItem($assignee,'firstname').' '.gArrayItem($assignee,'lastname');
            $assignee_link = wcrm_admin_url('admins/edit').'?id='.$assignee['ID'];
        }
    }


    $data = $this->services_class->get_activities(['service_id' => $service_id,'parent_id' => 0]);
    $activities = gArrayItem($data,'activities');

    $this->services_class->mark_read($service_id);

    //echo print_r_pre($service);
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


    $inspection_data = $this->services_class->get_inspection_data($service);


    $service_completion_default_actions = explode("\n",get_option('wcrm-service_completion_default_actions'));
    $service_inspection_default_actions = explode("\n",get_option('wcrm-service_inspection_default_actions'));



    ?>


    <h2 class="mb-4 pg_title">Service Case Ref. <span class="text-blue">#<?php echo wcrm_get_service_number($service) ?></span></h2>
    <div class="topboxes">
        <div class="position-relative">
            <div class="boxes">
                <div class="box">
                    <div>
                        <h5>Received</h5>
                        <h4 data-toggle="tooltip" title="<?php echo date("j M Y",strtotime(gArrayItem($service,'dateadded'))) ?>"><?php echo date("j M Y",strtotime(gArrayItem($service,'dateadded'))) ?></h4>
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
                        <h4 data-toggle="tooltip" title="<?php echo (gArrayItem($service,'status') == 'service_completed') ? 'Yes' : 'Not Yet' ?>"><?php echo (gArrayItem($service,'status') == 'service_completed') ? 'Yes' : 'Not Yet' ?></h4>
                    </div>
                </div>
            </div>
            <div class="action">
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle btn-sm btn-rounded pl-4 pr-4" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action <i class="fa fa-angle-down"></i></button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="z-index:9">
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateServiceDetailsModal" >Edit Details</a>
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateServiceDescriptionModal" >Edit Description</a>
                        <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#writeComment">Comment</a>
                        <?php
                        if(count($activities) > 0){
                            $activity_2 = ['ID' => 0];
                            include('activities-box-action-links.php');
                        }
                        ?>
                        <a class="dropdown-item btnDeleteService" data-service_id="<?php echo $service['ID'] ?>" href="#"  >Delete Service</a>
                    </div>
                </div>                            
            </div>
        </div>
    </div>
    <div class="service_detail_wrap">
        <div class="details-1">
            <div class="scrollwrap" style="overflow-x:visible !important">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-9"><h4 class="card-title mb-0">Case Details</h4></div>
                            <div class="col-3 text-right"><a href="#" data-toggle="modal" data-target="#updateServiceDetailsModal"><i class="fas fa-pencil-alt" title="Edit Details"></i></a></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>ID:</b></label>
                            <div class="d-inline"><?php echo wcrm_get_service_number($service) ?></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Status:</b></label>
                            <div class="d-inline"><?php echo wcrm_get_status_name_text(gArrayItem($service,'status')) ?></div>
                        </div>

                        <div class="form-group mb-1">
                            <label class="mb-0 float-left mr-1"><b>Service Type:</b></label>
                            <div class="custom-dropdown float-left">
                                <div id="dropdownUpdateServiceType" class="custom-dropdown-toggle">
                                    <?php 
                                    $default_service_type = '';
                                    foreach($services_types as $service_type){
                                        if(gArrayItem($service_type,'post_name') == gArrayItem($service,'service_type') ){
                                            echo gArrayItem($service_type,'post_title');
                                            $default_service_type = gArrayItem($service_type,'post_name');
                                        }
                                    }
                                    ?>
                                    <i class="fas fa-angle-down"></i>
                                </div>
                                <div class="custom-dropdown-menu">
                                    <?php foreach($services_types as $service_type){ ?>
                                        <div class="custom-dropdown-item" data-value="<?php echo gArrayItem($service_type,'post_name') ?>" ><?php echo gArrayItem($service_type,'post_title') ?></div>
                                    <?php } ?>
                                </div>
                            </div>
                            <form method="post" class="formCheck" id="formUpdateServiceType">
                                <input type="hidden" name="wcrm_action" value="update_service_type">
                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                <input type="hidden" name="service_type" value="<?php echo $default_service_type ?>" >
                                <input type="hidden" name="default_service_type" value="<?php echo $default_service_type ?>">
                            </form>
                            <div style="clear:both"></div>
                        </div>
                        <div class="form-group mb-1">
                            <label class="mb-0"><b>Date To Complete:</b></label>
                            <div class="d-inline"><?php echo $date_to_complete ?></div>
                        </div>
                        <div class="form-group mb-0">
                            <label class="mb-0"><b>Assigned To:</b></label>
                            <div class="d-inline">
                                <?php 
                                echo ($assignee_link != '') ? '<a href="'.$assignee_link.'" target="_blank" >' : '';
                                echo $assignee_name;
                                echo ($assignee_link != '') ? '</a>' : '';
                                ?>                                                
                            </div>
                        </div>
                    </div>
                </div>
                <div id="product_quotes_holder"></div>
                <?php
                if(count($inspection_data) > 0){
                    ?>
                    <div class="card inspection_details">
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
                                                <input type="hidden" name="wcrm_action" value="manually_approve_service_inspection">
                                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                                <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>">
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
                                    <div class="modal fade" id="inspectionDateCompletedModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="inspectionDateCompletedLabel<?php echo gArrayItem($data,'ID') ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <form method="post">
                                                <input type="hidden" name="wcrm_action" value="complete_service_inspection">
                                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                                <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="inspectionDateCompletedLabel<?php echo gArrayItem($data,'ID') ?>">Complete Inspection</h5>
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
        </div>
        <div class="details-2">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Activity</h4></div>
                <div class="card-body">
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
                                            <input type="hidden" name="wcrm_action" value="save_service_comment">
                                            <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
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
        <div class="details-3">
            <div class="scrollwrap" style="overflow-x:visible !important">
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
                if(count($service_history) > 0){
                    ?>
                    <div class="card service_history">
                        <div class="card-header"><h4 class="card-title mb-0">History</h4></div>
                        <div class="card-body text-left ">
                            <table class="table table-sm">
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                                <?php
                                $ctr = 0;
                                usort($service_history, function ($a, $b) {
                                    return strtotime($a['date']) <=> strtotime($b['date']);
                                });
                                //echo print_r_pre($inspection_data);
                                foreach($service_history as $history){
                                    ?>
                                    <tr>
                                        <td><?php echo wcrm_date_format($history['date']) ?></td>
                                        <td>
                                            <a href="#"  data-toggle="openDetail" data-target="#detail<?php echo $history['ID'] ?>" data-toggle="openDetail" data-target="#detail<?php echo $history['ID'] ?>" >
                                                <?php echo gArrayItem($history,'title_3') ?>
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

    <?php  ob_start(); ?>
    <style type="text/css">

        .header-desktop{
            position: absolute;
        }
        .dropdown-toggle::after{
            display:none;
        }

        .service_detail_wrap{
            margin-left:-10px;
            width:calc(100vw - 300px);
            overflow: hidden;
            margin-bottom: 100px;
        }
        .service_detail_wrap > div{
            display:inline-block;
            vertical-align: top;
            overflow-x: hidden;
            position: relative;
        }
        .service_detail_wrap > div > div{
            padding-right:10px;
        }
        .service_detail_wrap .details-1, .service_detail_wrap .details-3{
            width:calc(20% - 4px);
        }

        .service_detail_wrap .details-1 > div, .service_detail_wrap .details-2 > div{
        }

        .service_detail_wrap .details-2{
            width:calc(60% - 4px);
        }

        .service_detail_wrap .details-2 > .card > .card-body{
            padding-left: 0;
            padding-right:0;
        }
        .service_detail_wrap .details-2 .card-body #activities{
            padding-left: 15px;
            padding-right:15px;
            position: relative;
        }

        .service_detail_wrap .details-4{
            width:calc(40% - 4px);
        }


        .service_detail_wrap.sticky > .details-1:hover > div, .service_detail_wrap.sticky > .details-3:hover > div, .service_detail_wrap.sticky > .details-4:hover > div{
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

        .service_detail_wrap .card-body{
            font-size:12px;
        }

        .topboxes .boxes > div{
            float:left;
            max-width:20%;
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

        .service_detail_wrap .card-title{
            font-size:20px;
            font-weight: 500;
            color:#142D46;
        }

        #activities{
            position: relative;
            overflow: hidden;
        }
        .activity{
            border:1px solid #DCE3E9;
            border-radius: 10px;
            margin-bottom:10px;
            background-color: #fff;
        }
        .activity.pinned{
            box-shadow: 0px 3px 10px #ccc;
        }
        .activity.reply, .replySub{
            margin-left:40px;
            background-color: #F2F6F9;
        }
        .activity .title{
            color:#142D46;
            font-weight: bold;
            font-size:16px;
            font-weight: 600;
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
        }
        .activity.author-admin i{
            color:#E36304;
        }

        .activity.action-added .title{
            color:#102972 !important;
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
            color: #4C555D;
            font-size: 12px;
            font-weight: 400;
        }
        .activity-item .icon{
            position: absolute;
            left:0;
            top:0;
            width:75px;
            background-color: #E2F2FE;
            height:100%;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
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
            right:30px;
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
            background-color: transparent;
            transition: background-color 0.5s ease;
        }
        .activity-item:hover .arrow{
            background-color: #E2F2FE;
        }
        .activity-item .arrow i{
            position: absolute;
            top:calc(50% - 10px);
            right:5px;
            opacity: 0; /* Initially hidden */
            visibility: hidden; /* Prevent it from affecting layout */
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        .activity-item:hover .arrow i{
            opacity: 1; /* Fully visible */
            visibility: visible; /* Ensure it appears */
        }
        .activity-item:after{
            clear:both;
            content:'';
            display: block;
        }

        .inspection_dates_form .form-control{
            padding-left:30px;
        }
        .inspection_dates_form .col-5 > div{
            position:relative;
        }
        .inspection_dates_form .col-5 > div i, .inspection_dates_form .col-5 > div img{
            position:absolute;
            top:5px;
            left:5px;
            width:20px;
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

        .inspection_task_tbl, .products_request_tbl_1{
            border-left:5px solid #027afe;
            padding:10px;
            background-color: #F1F6F9;
            border-radius: 5px;
            margin-top:5px;
            margin-bottom:5px;
            display:inline-block;
            width:auto;
            min-width:200px;
        }

        .activity.reply .inspection_task_tbl,.activity.reply  .products_request_tbl_1{
            background-color: #fff;
        }
        .inspection_task_tbl i{
            font-size:12px;
            color:#000 !important;
        }

        .inspection_data_tbl i.fa-check{
            color:#00AB2E !important
        }

        .activity_detail_box .timestamp{
            text-align: right;
            margin-top:-10px;
            margin-bottom: 20px;
        }

        .products_request_tbl_1 img{
            width:20px;
        }

        .products_request_tbl_1 > div > div{
            line-height:25px;
        }
        .products_request_tbl_1 > div > div > span{
            display:inline-block;
            width:30px;
        }
        activity-action .action-btn{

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
        }
        .action-btn > div button{
            width:calc(100% - 25px);
            display: inline-block;
        }
        .action-btn > div .dropdown{
            display:inline-block;
            width:20px;
        }

        .gmail_quote, .yahoo_quoted{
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
        .activity-spacer{
            /*display:none;*/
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
        .inspection_details .card-body, 
        .service_history .card-body{
            padding:0px 0px 10px 0px;
        }
        .inspection_details .card-body table tr th, 
        .service_history .card-body table tr th{
            padding-top:10px;
        }
        .inspection_details .card-body table tr th:first-child, 
        .inspection_details .card-body table tr td:first-child,
        .service_history .card-body table tr th:first-child,
        .service_history .card-body table tr td:first-child{
            padding-left:15px;
        }
        .inspection_details .card-body table tr th:last-child, 
        .inspection_details .card-body table tr td:last-child,
        .service_history .card-body table tr th:last-child,
        .service_history .card-body table tr td:last-child{
            padding-right:15px;
        }
        .collapse .card-body{
            background-color: #f8fdfe;
        }
        .collapse .card-body .form-control{
            background-color: #fefeff;
            border-color:#c6cfd5 !important;
        }


        .custom-dropdown {
             position: relative;
            width: auto;
            display: inline-block;
        }
        .custom-dropdown-toggle {
            
            border-radius: 0.25rem;
            background-color: #fff;
            padding: 0px 30px 0px 0px;
            width: 100%;
            text-align: left;
            cursor: pointer;
            position:relative;
        }
        .custom-dropdown-toggle:focus{
            border: 1px solid #ced4da;
        }
        .custom-dropdown-toggle i{
            position:absolute;
            right:10px;
            top:0px;
            font-size:20px;
        }
        .custom-dropdown-menu {
            position: absolute;
            width: 250px;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            background-color: #fff;
            z-index: 1000;
            display: none;
        }
        .custom-dropdown-menu.show {
            display: block;
        }
        .custom-dropdown-item {
            padding: 10px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
        }
        .custom-dropdown-item:last-child {
            border-bottom: none;
        }
        .custom-dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .formCheck{
            display: none;
        }
        .formCheck button i{ 
            color:#fff !important;
            font-size:12px;
        }

        .activityActionBoxes .card-title.admin .admin-initials{
            background-color: #0F66D0;
        }

        .activityActionBoxes .card-title.admin{
            color:#0F66D0;
        }

        .service_detail_wrap > .details-2{
            overflow-y: hidden;
        }
        .service_detail_wrap > .details-2 .card-body{
            position: relative;
        }


        body.sticky .main-content{
            padding-top:220px;
        }

        body.sticky .header-desktop, body.sticky .pg_title, body.sticky .footer{
            display: none;
        }

        body.sticky .topboxes{
            position:fixed;
            width:calc(100% - 250px);
            top:0;
            left:250px;
            background-color: #fff;
            z-index: 9;
            padding:5px 20px;
            border-bottom: 1px solid #C8CFD4;
            box-shadow: 0px 0px 5px #c8cfd4;
        }
        body.sticky .topboxes .boxes > div > div{
            padding:5px 10px;
            margin-bottom: 0;
        }
        body.sticky .topboxes .boxes > div h5{
            font-size:12px;
        }
        body.sticky .topboxes .boxes > div h4{
            font-size:14px;
        }
        body.sticky .topboxes .action{
            top:5px;
        }

        body.sticky .service_detail_wrap{
            overflow-x: visible;
            position:fixed;
            top:75px;
            z-index: 1;
            height:calc(100vh - 80px);
            background-color: #fff;
        }

        body.sticky .service_detail_wrap > div{
            overflow: visible;
            height:calc(100vh - 80px);
        }

        body.sticky .service_detail_wrap > .details-2 > .card > .card-body #activities{
            position: relative;
            overflow: visible;
            height:calc(100vh - 150px);
        }
        body.sticky .activity-spacer{
            display:block;
        }
        .activity.pinned{
            position:fixed;
            z-index: 1;
        }


        [data-toggle="openDetail"]{
            cursor: pointer;
        }


        .status-badge{
            border-radius:10px;
            display: inline-block;
            font-size:12px;
            padding:5px 15px;
        }

        .table-prod_quotes{
            box-shadow: none;
            border-collapse: separate; border-spacing: 0;
            color:#142d46;
            width:100%;
        }
        .table-prod_quotes thead th{
            background-color: transparent;
            border:0;
            padding:0px 0px 7px;
            border-right: 0px;
            position: relative;
        }

        .table-prod_quotes thead th > div{
            background-color: #e3f3fe;
            padding:5px 7px;
            font-size: 12px;
            font-weight: 600;
            height: 100%; /* Match the height of the parent `th` */
            min-height:35px;
            display: flex; /* Use flexbox to ensure the div stretches */
            align-items: center; /* Optional: center the content vertically */
        }

        .table-prod_quotes thead th:first-child > div{
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            padding-left:10px;
        }
        .table-prod_quotes thead th:last-child > div{
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            padding-right:10px;
        }


        .table-prod_quotes tbody{
        }
        .table-prod_quotes tbody td{
            font-size: 12px;
            padding:7px;
        }
        .table-prod_quotes tbody td:first-child{
            padding-left:0;
        }
        .table-prod_quotes tbody td:last-child{
            padding-right:0;
        }

        .table-prod_quotes tbody.styled{

        }

        .table-prod_quotes tbody.styled tr td{
            background-color: #fff;
            border-top:1px solid #C8CFD4;
        }
        .table-prod_quotes tbody.styled tr:nth-child(even) td{
            background-color: #F2F6F9;
        }
        .table-prod_quotes tbody.styled td:first-child{
            border-left:1px solid #C8CFD4;
            padding-left: 7px;
        }
        .table-prod_quotes tbody.styled td:last-child{
            border-right:1px solid #C8CFD4;
            padding-right:7px;
        }

        .table-prod_quotes tbody.styled tr:first-child td:first-child{
            border-top-left-radius: 10px;
        }
        .table-prod_quotes tbody.styled tr:first-child td:last-child{
            border-top-right-radius: 10px;
            border-right:1px solid #C8CFD4;
        }

        .table-prod_quotes tfoot tr td{
            background-color:#E3F2FF;
            border-top:1px solid #C8CFD4;
            border-bottom:1px solid #C8CFD4;
            padding: 7px;
        }

        .table-prod_quotes tfoot tr td:first-child{
            border-bottom-left-radius: 10px;
            padding-left: 7px;
            border-left:1px solid #C8CFD4;
        }

        .table-prod_quotes tfoot tr td:last-child{
            border-bottom-right-radius: 10px;
            padding-right:7px;
            border-right:1px solid #C8CFD4;
        }

        #product_quotes_box .card-body{
            padding-left:0;
            padding-right:0;
        }

        #product_quotes_box  .row{
            font-size:10px;
            color:#027BFF !important;
            margin:0;
        }
        #product_quotes_box  .row > div:first-child{
            padding-left:15px;
        }
        #product_quotes_box  .row > div:last-child{
            padding-left:0;
            padding-right:15px;
        }
        #product_quotes_box  .row > div:last-child button{
            padding:0 !important;
        }
        #product_quotes_box  .row > div:last-child button img{
            height:15px;
            margin-top: -10px;
        }

        #product_quotes_box .table tr td,  #product_quotes_box .table tr th{
            padding:3px;
            border-bottom:0px;
        }
        #product_quotes_box .table tr td:first-child, #product_quotes_box .table tr th:first-child{
            padding-left:15px;
        }
        #product_quotes_box .table tr td:last-child, #product_quotes_box .table tr th:last-child{
            padding-right:15px;
        }

        @media screen and (max-width: 1490px) {
            .service_detail_wrap .card-title{
                font-size:16px;
            }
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
                        <div class="form-group">
                            <label>Assign To</label>
                            <select name="admin_id" class="form-control form-control-sm" >
                                <option value="0">None</option>
                                <option value="<?php echo $logged_user_id ?>" <?php echo ($service['admin_id'] == get_current_user()) ? 'selected' : '' ?> >You</option>
                                <?php 
                                foreach($wcrm_admins as $admin){
                                    if($logged_user_id != $admin['ID']){
                                        ?>
                                        <option value="<?php echo $admin['ID'] ?>" <?php if($admin['ID'] == $service['admin_id']) echo 'selected' ?> >
                                            <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?>        
                                        </option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                            <div class="is_private mt-2" <?php if($task['admin_id'] != $logged_user_id) echo 'style="display:none"' ?>  >
                                <input type="checkbox" name="is_private" value="1" <?php if($task['is_private'] == 1) echo 'checked' ?> > Private Task?
                            </div>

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

    <?php
    if(count($inspection_data) > 0){
        $ctr = 0;
        //echo print_r_pre($inspection_data);
        foreach($inspection_data as $data){
            ?>

            <div class="modal fade" id="deleteInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="deleteInspectionDateLabel<?php echo gArrayItem($data,'ID') ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="delete_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>" >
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
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal fade" id="editInspectionDateModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="editInspectionDateLabel<?php echo $ctr  ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="edit_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>" >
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
                                        <div class="col-5"><div><i class="fa fa-calendar-alt"></i> <input name="inspection_date" class="form-control form-control-sm datepicker2" type="text" value="<?php echo date('Y-m-d',strtotime(gArrayItem($data,'date'))) ?>"  ></div></div>
                                        <div class="col-5"><div><i class="fa fa-clock"></i> <input name="inspection_time" class="form-control form-control-sm timepicker2" type="text" value="<?php echo date('H:i',strtotime(gArrayItem($data,'date'))) ?>" ></div></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><b>Comments:</b></label>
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
            <div class="modal fade" id="editScheduleDateModal<?php echo gArrayItem($data,'ID') ?>" tabindex="-1" aria-labelledby="editScheduleDateModalLabel<?php echo $ctr  ?>" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="edit_service_schedule">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>" >
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editScheduleDateModalLabel<?php echo $ctr  ?>">Edit Inspection Date</h5>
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
                                        <div class="col-5"><div><i class="fa fa-calendar-alt"></i> <input name="inspection_date" class="form-control form-control-sm datepicker2" type="text" value="<?php echo date('Y-m-d',strtotime(gArrayItem($data,'date'))) ?>"  ></div></div>
                                        <div class="col-5"><div><i class="fa fa-clock"></i> <input name="inspection_time" class="form-control form-control-sm timepicker2" type="text" value="<?php echo date('H:i',strtotime(gArrayItem($data,'date'))) ?>" ></div></div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label><b>Comments:</b></label>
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
            $ctr++;
        }
    }
    ?>


    <script type="text/javascript">
        var topBoxesOffet;
        var ps1, ps2, ps3, ps4;
        var ps2pos;
        var $activities;
        function triggerSticky(){
            if($(window).width() > 990){
                scrollPos = $(window).scrollTop();
                //console.log(scrollPos + '>=' + topBoxesOffet);
                if (scrollPos >= topBoxesOffet) {
                    if(!$('body').hasClass('sticky')){
                        $('body').addClass('sticky');
                        $('.service_detail_wrap').children('div').children('.scrollwrap').each( function (){ $(this).css('width',$(this).parent('div').width()); });

                        ps1 = new PerfectScrollbar('.service_detail_wrap .details-1');
                        ps2 = new PerfectScrollbar('#activities');                    
                        ps3 = new PerfectScrollbar('.service_detail_wrap .details-3');
                        ps4 = new PerfectScrollbar('.service_detail_wrap .details-4');



                        $activities.css('height','calc(100vh - 160px)');
                        $activities.scrollTop($activities[0].scrollHeight);
                    }
                } else {

                    if($('body').hasClass('sticky')){
                        $('body').removeClass('sticky');
                        
                        $('.service_detail_wrap').children('div').children('.scrollwrap').css('width','unset');
                        ps1.destroy();
                        ps2.destroy();
                        ps3.destroy();
                        ps4.destroy();
                    }

                    let remainingHeight = $(window).height() - Math.max(0, ps2pos - $(window).scrollTop());
                    $activities.css('height',remainingHeight - 90 );
                }
                $('#activities').find('.activity:first-child').css('top',$activities.offset().top - $(window).scrollTop() - 2);
                $('#activities').find('.activity:first-child').css('width',$('#activities').width());

                //ps2.update();            
            }
        }


        function initActivityScrolls(){

        }

        var ps_kpi;
        $(document).ready(function (){
            ps_kpi = new PerfectScrollbar('.topboxes .boxes');
            $(window).resize(function (){ ps_kpi.update(); });

            $('.page-container').css('height',$('body').height());

            $activities = $('.service_detail_wrap').children('.details-2').find('#activities');
            if($($activities).children('div').length > 0){
                $activity   = $($activities.children('div')[0]);
                $activity.css('width',$('#activities').width());
                //$activity.css('position','fixed');
                //$activity.css('z-index',1);
                $activity.css('top',$('#activities').offset().top);
                html        = '<div class="activity-spacer" style="height:'+(($activity.height()) + 2)+'px;margin-bottom:10px"></div>';
                $(html).insertAfter($activity);

                ps2pos  = $('.service_detail_wrap').children('.details-2').offset().top;
                let remainingHeight = $(window).height() - Math.max(0, ps2pos - $(window).scrollTop());
                $activities.css('height',remainingHeight - 90 );

                

            }


            $activities.scrollTop($activities[0].scrollHeight);
            
            
            <?php if(count($product_quotes) > 0){ ?>
                $('#product_quotes_box').appendTo('#product_quotes_holder');
            <?php } ?>

            $('#dropdownUpdateServiceType').on('click', function () {
                $dropdownToggle = $(this).next();
                $dropdownToggle.toggleClass('show');
                if ($dropdownToggle.hasClass('show')) {
                    $(this).find('i').removeClass('fa-angle-down').addClass('fa-angle-up');
                } else {
                    $(this).find('i').removeClass('fa-angle-up').addClass('fa-angle-down');
                }
            });

            $('#dropdownUpdateServiceType').next().find('.custom-dropdown-item').on('click', function () {
                $dropdownMenu       = $(this).parent('div');
                $dropdownToggle     = $dropdownMenu.prev();
                val                 = $(this).attr('data-value');
                val2                = $(this).text();

                if(confirm('Change service type to "'+val2+'"?')){
                    $('#formUpdateServiceType').find('input[name="service_type"]').val(val);
                    $('#formUpdateServiceType').submit();
                }else{
                    $dropdownMenu.removeClass('show');
                    $dropdownToggle.find('i').removeClass('fa-angle-up').addClass('fa-angle-down');
                }

                //$dropdownToggle.html($(this).text() + '<i class="fas fa-angle-down"></i>');
                //$dropdownToggle.css('color','#097BFF');

            });

            // Close dropdown when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.custom-dropdown').length) {
                    $('.custom-dropdown-menu').removeClass('show');
                    $('.custom-dropdown').find('i').removeClass('fa-angle-up').addClass('fa-angle-down');
                }
            });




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
                ctr = $(this).attr('data-id');
                $('#deleteInspectionDateModal'+ctr).modal('show');
                e.preventDefault();
            });



            topBoxesOffet = $('.topboxes').offset().top;
            $(window).on('scroll', function () {
                triggerSticky();
            });

            $(window).on("resize", function () {
                triggerSticky();    
            });

            triggerSticky();


            
        });
    </script>
    <?php $foot_codes .= ob_get_clean(); ?>
    <?php 
}else{
    ?>
    <div class="alert alert-danger">Service Not Found!</div>
    <?php
}
?>
