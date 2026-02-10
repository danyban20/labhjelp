<?php
global $wpdb;

$questions = $this->leadgen_class->get_questions(gArrayItem($leadgen_step,'ID'));
?>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="wcrm_save_leadgenerator_step" >
    <input type="hidden" name="leadgen_id" value="<?php echo $leadgenerator['ID'] ?>" >
    <input type="hidden" name="step_id" value="<?php echo intval(gArrayItem($leadgen_step,'ID')) ?>" >
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label class="control-label">Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="<?php echo gArrayItem($leadgen_step,'name') ?>" >
                    </div>
                </div>
            </div>
            <h4>Form</h4>
            <div class="card border">
                <div class="card-body">
                    <div class="form-group">
                        <label>Questions</label>
                        <div class="border p-4">
                            <?php 
                            if(gArrayItem($leadgen_step,'ID') > 0){
                                ?>
                                <table class="table" id="steps-table">
                                    <tr>
                                        <th>Question</th>
                                        <th>Answer Type</th>
                                        <th>Action</th>
                                    </tr>
                                    <?php
                                    foreach($questions as $question){
                                        ?>
                                        <tr>
                                            <td><a href="<?php echo wcrm_admin_url().'leadgen-edit-question?step='.$question['ID'] ?>" ><?php echo gArrayItem($question,'question') ?></a></td>
                                            <td><?php echo gArrayItem($question,'answer_type') ?></td>
                                            <td>
                                                <a href="<?php echo wcrm_admin_url().'leadgen-edit-question?step='.$question['ID'] ?>" ><i class="fa fa-pencil"></i></a> 
                                                <a href="<?php echo wcrm_admin_url().'?action=leadgen_delete_question&step='.$question['ID'] ?>" onclick="return confirm('Delete Step?') " ><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    if(count($questions) == 0){
                                        echo '<tr><td colspan="3"><div class="alert alert-warning">No Question Added</div></td></tr>';
                                    }
                                    ?>
                                </table>
                                <p><a href="<?php echo wcrm_admin_url().'leadgens-add-question?step='.$leadgen_step['ID'] ?>" class="btn btn-secondary btn-sm" >Add Question</a></p>    
                                <?php    
                            }else{
                                echo '<div class="alert alert-warning">You need to save the Step first to add Question</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="">
                <button type="submit" class="btn btn-primary pl-4 pr-4">Submit</button> 
            </div>
        </div>
    </div>
</form>



