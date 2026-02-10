<?php
$ctr = 0;
foreach($inspection_data as $data){
    if($activity_id_2 == gArrayItem($data,'activity_id')){
        $details = json_decode(gArrayItem($activity_2,'details'),true);
        $checklist = gArrayItem($details,'checklist');
        if(!is_array($checklist)) $checklist = [];
        ?>
        <div class="collapse" id="complete_inspection_<?php echo $activity_id_2.'_'.$ctr ?>" >
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Complete Inspection</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#complete_inspection_<?php echo $activity_id_2.'_'.$ctr ?>" ><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="complete_task_inspection">
                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>">
                        <div class="mb-4">
                            <div class="border pt-2 pb-2 pl-2 pr-4 rounded d-inline w-auto bg-white form-control" style="font-size:14px;font-weight:200;color:#000">
                                <i class="fa fa-calendar-alt"></i> <?php echo $data['date'] ?>
                            </div>
                        </div>
                        <div class="mb-2"><b>Complete Tasks</b></div>
                        <div class="completed_checklists">
                            <?php 
                            foreach($checklist as $checklist ){
                                if(trim($chk) != ''){
                                    ?>
                                    <div class="mb-2">
                                        <input type="checkbox" name="completed_checklist[]" value="<?php echo $chk ?>" >
                                            <?php echo $chk ?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>

                        </div>
                        <div class="mb-4"><a href="#" class="btnAddCompleteTask"><i class="fa fa-plus"></i> Add Task</a></div>
                        <div class="form-group">
                            <label>Write Comment:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <?php 
                        $customer_id = gArrayItem($data,'user_id');
                        if($customer_id > 0){
                            $user = get_user_by('ID',$customer_id,true);

                            $reply_to_emails = json_decode(gArrayItem($data,'reply_to_emails'),true);
                            if(!is_array($reply_to_emails))$reply_to_emails = [];

                            $cc_emails = json_decode(gArrayItem($data,'cc_emails'),true);
                            if(!is_array($cc_emails))$cc_emails = [];

                            if(is_array($reply_to_emails) && count($reply_to_emails) > 0){
                                $reply_to_emails   = wcrm_removeEmails($reply_to_emails,$user->user_email);
                                if(is_array($cc_emails) && count($cc_emails) > 0){
                                    $cc_emails   = wcrm_removeEmails($cc_emails,$reply_to_emails);
                                    $cc_emails = array_merge($cc_emails,$reply_to_emails);
                                }
                            }
                            ?>
                            <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer (<?php echo $user->user_email ?>)</p>
                            <?php
                            if(count($cc_emails)>0){
                                ?>
                                    <p><input type="checkbox" name="send_cc_email" value="1" checked> Send CC to <input type="text" name="cc_emails" class="form-control form-control-sm d-inline " style="width:calc(100% - 100px);font-size:12px" value="<?php echo implode(", ",$cc_emails) ?>" ></p>
                                <?php
                            }
                        }
                        ?>
                        <p><button type="submit" class="btn btn-primary">Submit</button></p>
                    </form>
                </div>
            </div>
        </div>
        <?php 
    }
    $ctr++;
}
