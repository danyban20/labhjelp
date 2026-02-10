
    <?php 

    //echo print_r_pre($data);
    $start  = gArrayItem($data,'start');
    $end    = gArrayItem($data,'end');
    $start_date = date("Y-m-d",strtotime($start));
    $end_date   = date("Y-m-d",strtotime($end));


    if(gArrayItem($event_data,'allday_event')){
        $start_time = '8:00';
        $end_time   = '16:00';
    }else{
        $start_time = date("H:i",strtotime($start));
        $end_time   = date("H:i",strtotime($end));
    }


    ?>


    <div class="event-detail">
        <div class="text-right mb-2" style="margin-top:-10px">
            <?php 
            $creator_name = '';
            foreach($wcrm_admins as $admin){
                if($admin['ID'] == gArrayItem($event_data,'created_by')){
                    $creator_name = gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname');
                }
            }
            ?>
            <em><?php echo $creator_name ?></em> | <?php echo wcrm_date_format($event_data['dateadded']) ?>
        </div>
        <div>
            <div class="d-block">
                <div class="inspection_data_tbl">
                    <?php 
                    echo '<b>'.stripcslashes(wcrm_get_status_name_text(gArrayItem($event_data,'service_type'))).'</b>'; 
                    if(gArrayItem($event_data,'service_id') > 0){
                        $service = wcrm_get_service($event_data['service_id']);
                        echo ' | Case #<b><a href="'.wcrm_admin_url('services/details').'?id='.$event_data['service_id'].'" target="_blank">'.wcrm_get_service_number($service).'</a></b>';
                    }
                    echo ' | Task #<b>'.wcrm_get_event_number($event_data).'</b>';
                    ?>                            
                    <div>
                        <i class="fa fa-calendar-alt"></i> <?php echo $start_date ?> <span class="ml-2 mr-2"> | </span> <i class="fa fa-clock"></i> 
                        <?php echo $start_time ?>
                        <?php if(gArrayItem($event_data,'event_type') != 'add_inspection') echo ' - '.$end_time; ?>
                    </div>
                    <div><?php echo gArrayItem($event_data,'subject') ?></div>
                    <?php
                    $company_name = '';
                    $customer_name = '';
                    if(gArrayItem($event_data,'company_id') > 0){
                        $company = wcrm_get_company($event_data['company_id']);
                        $company_name = gArrayItem($company,'post_title');
                    }
                    if(gArrayItem($event_data,'user_id') > 0){
                        $user = wcrm_get_user($event_data['user_id']);
                        $customer_name = gArrayItem($user,'firstname').' '.gArrayItem($user,'lastname');
                    }
                    if($company_name != ''){
                        echo '<i class="fa fa-users"></i> '.$company_name;
                        if($customer_name != '') echo ' | ';
                    }
                    if($customer_name != ''){
                        echo '<i class="fa fa-user"></i> '.$customer_name;
                    }
                    ?>
                </div>
            </div>
            <?php

            

            $tasks = json_decode(gArrayItem($event_data,'tasks'),true);
            if(is_array($tasks) && count($tasks) > 0){
                echo '<div class="d-block">';
                echo '<div class="inspection_data_tbl mb-4">';
                echo '<b>Tasks:</b><br>';
                foreach($tasks as $task){
                    echo $task.'<br>';
                }
                echo '</div>';
                echo '</div>';
            }
            ?>
            <div class="form-group">
                <label class="mb-0"><b>Comments:</b></label>
                <div><?php echo stripcslashes(nl2br(gArrayItem($event_data,'description'))) ?></div>
            </div>
            <div class="form-group">
                <label><b>Assigned</b></label>
                <form method="post" class="formChangeEventAdmin">
                    <input type="hidden" name="wcrm_action" value="update_event_assigned_to" >
                    <input type="hidden" name="event_id" value="<?php echo gArrayItem($event_data,'ID') ?>">
                    <input type="hidden" name="event_num" value="<?php echo $event_num ?>">
                    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
                    <select name="admin_id" class="form-control form-control-sm" >
                        <option value="0">None</option>
                        <option value="<?php echo $logged_user_id ?>" <?php if(gArrayItem($event_data,'admin_id') == $logged_user_id) echo 'selected' ?> >You</option>
                        <?php 
                        foreach($wcrm_admins as $admin){
                            if($logged_user_id != $admin['ID']){
                                ?>
                                <option value="<?php echo $admin['ID'] ?>" <?php if($admin['ID'] == gArrayItem($event_data,'admin_id')) echo 'selected' ?> >
                                    <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?>        
                                </option>
                                <?php
                            }
                        }
                        ?>
                    </select>
                    <button type="submit" style="display:none" class="btn-primary btn btn-sm ml-2" style="font-size:20px">Update</button>
                </form> 

            </div>
            <div class="form-group">
                <label><b>Status</b></label>
                <form method="post" class="formChangeEventStatus">
                    <input type="hidden" name="wcrm_action" value="update_event_status" >
                    <input type="hidden" name="event_id" value="<?php echo gArrayItem($event_data,'ID') ?>">
                    <input type="hidden" name="event_num" value="<?php echo $event_num ?>">
                    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
                    <select name="event_status" class="form-control form-control-sm" >
                        <?php 
                        global $wcrm_configs;
                        $status         = wcrm_get_event_meta(['event_num' => $event_num],'status');
                        $events_status  = gArrayItem($wcrm_configs,'events_status');
                        if($status == '') $status = gArrayItem($event_data,'status');

                        foreach($events_status as $event_status){
                            ?>
                            <option value="<?php echo $event_status ?>" <?php if($event_status == $status) echo 'selected' ?> >
                                <?php  echo wcrm_get_status_name_text($event_status)  ?>        
                            </option>
                            <?php
                        }
                        ?>
                    </select>
                    <button type="submit" style="display:none" class="btn-primary btn btn-sm ml-2" style="font-size:20px">Update</button>
                </form> 

            </div>
        </div>
            <div class="action-btn" style="margin:15px -15px 0px -15px">
                <div>
                    <button data-toggle="openWriteComment" data-target="#writeEventComment<?php echo $event_box_id ?>" class="btn btn-secondary">Add Comment</button>
                    <div class="dropdown">
                        <a href="#" class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_icon('more-vertical-2.svg') ?>" ></a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item"  href="#" data-toggle="openWriteComment" data-target="#writeEventComment<?php echo $event_box_id ?>">Comment</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="collapse detailSubReply ml-0" id="writeEventComment<?php echo $event_box_id ?>" data-parent_id="<?php echo $event_data['ID'] ?>">
                <div class="card">
                    <div class="card-header position-relative">
                        <h4 class="card-title mb-0">Write Comment</h4>
                        <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="closeWriteComment" data-target="#detail<?php echo $event_data['ID'] ?>"><img src="<?php echo wcrm_icon('close-1.svg') ?>" ></a></div>
                    </div>
                    <div class="card-body">                    
                        <form method="post">
                            <input type="hidden" name="wcrm_action" value="save_event_comment">
                            <input type="hidden" name="service_id" value="<?php echo $event_data['ID'] ?>" >
                            <input type="hidden" name="date" value="<?php echo $cdate ?>">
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
