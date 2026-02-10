<?php
$ctr = 0;
foreach($inspection_data as $data){
    if($activity_id_2 == gArrayItem($data,'activity_id')){
        $details = json_decode(gArrayItem($activity_2,'details'),true);
        $tasks = gArrayItem($details,'tasks');
        if(!is_array($tasks)) $tasks = [];
        ?>
        <div class="collapse" id="complete_inspection_<?php echo $activity_id_2.'_'.$ctr ?>" >
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Complete Inspection</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#complete_inspection_<?php echo $activity_id_2.'_'.$ctr ?>" ><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="complete_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="inspection_id" value="<?php echo gArrayItem($data,'ID') ?>">
                        <div class="mb-4">
                            <div class="border pt-2 pb-2 pl-2 pr-4 rounded d-inline w-auto bg-white form-control" style="font-size:14px;font-weight:200;color:#000">
                                <i class="fa fa-calendar-alt"></i> <?php echo $data['date'] ?>
                            </div>
                        </div>
                        <div class="mb-2"><b>Complete Tasks</b></div>
                        <div class="completed_tasks">
                            <?php 
                            foreach($tasks as $task ){
                                if(trim($task) != ''){
                                    ?>
                                    <div class="mb-2">
                                        <input type="checkbox" name="completed_task[]" value="<?php echo $task ?>" >
                                            <?php echo $task ?>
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
                        <p class="mb-2"><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                        <p><button type="submit" class="btn btn-primary">Submit</button></p>
                    </form>
                </div>
            </div>
        </div>
        <?php 
    }
    $ctr++;
}
