
<div class="modal fade" id="inboxModal<?php echo $row['ID'] ?>" tabindex="-1" aria-labelledby="inboxLabel<?php echo $row['ID'] ?>" aria-hidden="true">
  sssss  <div class="modal-dialog modal-lg">
        <form method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="inboxLabel<?php echo $row['ID'] ?>">Message From: <?php echo $sender_name.'(<span class="text-white">'.$sender_email.'</span>)'  ?></h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-2.svg" >
                    </button>
                </div>
                <div class="modal-body">
                    <?php
                    $cc_list = get_post_meta($row['ID'],'cc_list',true);
                    //echo print_r_pre($cc_list);
                    $cc_strings = [];
                    if(is_array($cc_list)){
                        foreach($cc_list as $cc){
                            if(trim($cc['name'] != '')){
                                $cc_strings[] = '<a href="#" data-toggle="tooltip" title="'.$cc['name'].'">'.$cc['email'].'</a>';
                            }else{
                                $cc_strings[] = $cc['email'];
                            }
                        }
                    }
                    $to_list = get_post_meta($row['ID'],'to_list',true);
                    $to_strings = [];
                    foreach($to_list as $to){
                        if(trim($to['name'] != '')){
                            $to_strings[] = '<a href="#" data-toggle="tooltip" title="'.$to['name'].'">'.$to['email'].'</a>';
                        }else{
                            $to_strings[] = $to['email'];
                        }
                    }
                    ?>
                    <div class="row">
                        <div class="col-md-6">
                             <div class="form-group">
                                <label>Date</label>
                                <div class="form-control form-control-sm"><?php echo gArrayItem($row,'dateadded') ?></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-right">
                                <a class="btn btn-sm btn-primary btnCreateTaskFromInbox" data-inbox_id="<?php echo $row['ID'] ?>"  >Create Task</a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sender</label>
                                <div class="form-control form-control-sm">
                                    <?php 
                                    if(trim($sender_name) != '' && $sender_name != $sender_name2) echo '<a href="#" data-toggle="tooltip" title= "'.$sender_name2.'- &lt;'.$sender_name.'&gt;">'.$sender_email.'</a>'; 
                                    else  echo $sender_email;
                                    ?>                                                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>To</label>
                                <div class="form-control form-control-sm"><?php echo implode(", ",$to_strings) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php
                    if(count($cc_strings) > 0){
                        ?>
                        <div class="form-group">
                            <label>CC</label>
                            <div class="form-control form-control-sm"><?php echo implode(", ",$cc_strings) ?></div>
                        </div>
                        <?php
                    }
                    ?>
                    <div class="form-group">
                        <label>Subject</label>
                        <div class="form-control form-control-sm"><?php echo $subject ?></div>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <div class="form-control form-control-sm" style="overflow:auto">
                            <iframe frameborder="0" class="inboxContentiFrame" src="<?php echo wcrm_admin_url().'?wcrm_action=view_inbox_content&inbox='.$row['ID'] ?>" ></iframe>
                        </div>
                    </div>
                    <?php
                    if(is_array($children) && count($children) > 0){
                        foreach($children as $child_row){


                            $status     = wcrm_get_status_name_text(gArrayItem($child_row,'status'));

                            $sender_email   = trim(gArrayItem($child_row,'sender_email'));
                            $sender_name    = trim(gArrayItem($child_row,'sender_name'));
                            $source         = trim(gArrayItem($child_row,'source'));
                            

                            if($source == '') $source = 'email';
                            $company_name   = '';
                            $user = $wpdb->get_row("SELECT * FROM $wpdb->users WHERE user_email LIKE '%".strtolower($sender_email)."%'");
                            if($user){
                                if($sender_name == '') {
                                    $sender_name = trim(get_user_meta($user->ID,'first_name',true).' '.get_user_meta($user->ID,'last_name',true));
                                }
                                $company_id = get_user_meta($user->ID,'company_id',true);
                                if($company_id > 0){
                                    $company = get_post($company_id);
                                    $company_name = $company->post_title;
                                }
                            }

                            $sender_email2 = $sender_email;
                            $sender_name2 = $sender_name;
                            $company_name2 = $company_name;

                            if(strlen($sender_email) > 25)  $sender_email2 = substr($sender_email,0,23).'...';
                            if(strlen($sender_name) > 12)   $sender_name = substr($sender_name,0,9).'...';
                            if(strlen($company_name) > 12)  $company_name = substr($company_name,0,9).'...';

                            $task_id = intval(get_post_meta($child_row['ID'],'task_id',true));
                            if($task_id > 0){
                                $task = $this->tasks_class->get_task($task_id);
                            }else{
                                $task       = $this->tasks_class->get_task_from_inbox($child_row['ID']);

                            }

                            $initials   = '';
                            $admin_id   = '';
                            if($task){
                                $active_date = wcrm_get_task_active_date($task);
                                $task_number = wcrm_get_task_number($task,$active_date);
                                $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
                                if(count($admin_ids) > 0){
                                    $admin_id = $admin_ids[0];
                                }else{
                                    $admin_id = gArrayItem($task,'admin_id');
                                }
                                $initials = wcrm_get_admin_initials($admin_id);
                            }
                            //echo print_r_pre($wcrm_admins);

                            $subject = strip_tags(gArrayItem($child_row,'subject'));

                            $read_status = 'status-'.$child_row['read_status'];

                            $cc_list = get_post_meta($child_row['ID'],'cc_list',true);
                            //echo print_r_pre($cc_list);
                            $cc_strings = [];
                            if(is_array($cc_list)){
                                foreach($cc_list as $cc){
                                    if(trim($cc['name'] != '')){
                                        $cc_strings[] = '<a href="#" data-toggle="tooltip" title="'.$cc['name'].'">'.$cc['email'].'</a>';
                                    }else{
                                        $cc_strings[] = $cc['email'];
                                    }
                                }
                            }
                            $to_list = get_post_meta($child_row['ID'],'to_list',true);
                            $to_strings = [];
                            foreach($to_list as $to){
                                if(trim($to['name'] != '')){
                                    $to_strings[] = '<a href="#" data-toggle="tooltip" title="'.$to['name'].'">'.$to['email'].'</a>';
                                }else{
                                    $to_strings[] = $to['email'];
                                }
                            }
                            ?>
                            <hr class="border-primary">
                            <div class="row">
                                <div class="col-md-6">
                                     <div class="form-group">
                                        <label>Date</label>
                                        <div class="form-control form-control-sm"><?php echo gArrayItem($child_row,'dateadded') ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-right">
                                    <a href="<?php echo wcrm_admin_url().'.?wcrm_action=unmerge_inbox&inbox='.$child_row['ID'].'&return_url='.curPageURL() ?>" class="btnUnmerge btn btn-sm btn-primary">Unmerge</a>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Sender</label>
                                        <div class="form-control form-control-sm">
                                            <?php 
                                            if(trim($sender_name) != '' && $sender_name != $sender_name2) echo '<a href="#" data-toggle="tooltip" title= "'.$sender_name2.'- &lt;'.$sender_name.'&gt;">'.$sender_email.'</a>'; 
                                            else  echo $sender_email;
                                            ?>                                                                    
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                            if(count($cc_strings) > 0){
                                ?>
                                <div class="form-group">
                                    <label>CC</label>
                                    <div class="form-control form-control-sm"><?php echo implode(", ",$cc_strings) ?></div>
                                </div>
                                <?php
                            }
                            ?>
                            <div class="form-group">
                                <label>Subject</label>
                                <div class="form-control form-control-sm"><?php echo $subject  ?></div>
                            </div>
                            <div class="form-group">
                                <label>Message</label>
                                <div class="form-control form-control-sm" style="overflow:auto">
                                    <iframe frameborder="0" class="inboxContentiFrame" src="<?php echo wcrm_admin_url().'?wcrm_action=view_inbox_content&inbox='.$child_row['ID'] ?>" ></iframe>
                                </div>
                            </div>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    $(document).ready(function (){
        $('#inboxModal<?php echo $row['ID'] ?>').on('shown.bs.modal', function () {
            $.post('<?php echo wcrm_admin_url()?>',{'wcrm_action': 'mark_read', 'type' : 'inbox', 'id' : <?php echo $row['ID'] ?>},function (data){
                $('tr[data-inbox_id="<?php echo $row['ID'] ?>"]').removeClass('status-unread');
                $('tr[data-inbox_id="<?php echo $row['ID'] ?>"]').addClass('status-read');
            })        
        });
    });
    
</script>