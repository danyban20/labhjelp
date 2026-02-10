<?php
$action = gArrayItem($activity_2,'action');
$edit_title = '';
ob_start();
if($action == 'updated_date_to_complete'){
    $edit_title = 'Edit Date to Complete';
    ?>
    <div class="form-group">
        <div class="row">
            <div class="col-md-4">
                <label>Date To Complete</label>
            </div>
            <div class="col-md-8">
                <div class="field-with-icon mr-1">
                    <img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="date_to_complete" value="<?php echo ($date_to_complete != '0000-00-00 00:00:00') ? $date_to_complete : '' ?>" class="form-control form-control-sm datepicker" type="text" style="width:130px"  >
                </div>
            </div>
        </div>
    </div>

    <?php
}

$edit_content = ob_get_clean();
?>


        <div class="collapse" id="editActivity<?php echo $activity_2['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0"><?php echo $edit_title ?></h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#completeTask" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="complete_task">
                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                        <input type="hidden" name="parent_id" value="">
                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                        <input type="hidden" name="activity_id" value="<?php echo $activity_2['ID'] ?>" > 

                        <?php echo $edit_content ?>
                        <div class="form-group">
                            <label>Write Comment:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


