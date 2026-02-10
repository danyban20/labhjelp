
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
                        <div class="form-control form-control-sm" style="overflow:auto"><?php echo gArrayItem($row,'message') ?></div>
                    </div>

                </div>
            </div>
        </form>
    </div>
</div>
