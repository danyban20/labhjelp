<?php
global $wpdb;

$answer_type = gArrayItem($leadgen_question,'answer_type');

?>
<form method="post" enctype="multipart/form-data" class="formWrap">
    <input type="hidden" name="wcrm_action" value="save_leadgenerator_question" >
    <input type="hidden" name="step_id" value="<?php echo intval(gArrayItem($leadgen_step,'ID')) ?>" >
    <input type="hidden" name="question_id" value="<?php echo intval(gArrayItem($leadgen_question,'ID')) ?>" >
    <div class="card">
        <div class="card-header">
            <h4><?php echo $pg_title ?></h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label">Question</label>
                        <input type="text" name="question" class="form-control form-control-sm" value="<?php echo gArrayItem($leadgen_question,'question') ?>" >
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label">Field Name</label>
                        <input type="text" name="fieldname" class="form-control form-control-sm" value="<?php echo gArrayItem($leadgen_question,'fieldname') ?>" >
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="control-label">Answer Type</label>
                        <select type="text" name="answer_type" class="form-control form-control-sm"  >
                            <option value="single-text" <?php echo ($answer_type == 'multiple-text' || $answer_type == '') ? 'selected' : '' ?> >Single-line Text</option>
                            <option value="multiple-text" <?php echo ($answer_type == 'multiple-text') ? 'selected' : '' ?> >Multiple-line Text</option>
                            <option value="single-choice" <?php echo ($answer_type == 'single-choice') ? 'selected' : '' ?> >Single Choice</option>
                            <option value="multiple-choice" <?php echo ($answer_type == 'multiple-choice') ? 'selected' : '' ?> >Multiple Choice</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group" id="choices_wrap" <?php echo ($answer_type != 'single-choice' && $answer_type != 'multiple-choice') ? 'style="display:none"' : '' ?> >
                <div class="row">
                    <div class="col-md-6">
                        <label>Choices</label>
                        <table class="table table-border border mb-2">
                            <thead>
                                <tr>
                                    <th>Label</th>
                                    <th>Value</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $choices = json_decode(gArrayItem($leadgen_question,'choices'),true);
                                if(!is_array($choices)) $choices = [];
                                foreach($choices as $choice){
                                    ?>
                                    <tr>
                                        <td><input type="text" name="choice_label[]" value="<?php echo gArrayItem($choice,'label') ?>" class="form-control" ></td>
                                        <td><input type="text" name="choice_value[]" value="<?php echo gArrayItem($choice,'value') ?>" class="form-control" ></td>
                                        <td><a href="#" onclick="return remove_choice(this)" ><i class="fa fa-trash" ></i></a></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3">
                                        <p><button type="button" class="btn btn-secondary btn-sm btnAddChoice" >Add Choice</button></p>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <?php 

            /*
            if(count($questions) > 0){
                $question_choices = [];
                foreach($questions as $question){
                    if($question['ID'] != gArrayItem($leadgen_question,'ID')){
                        if($question['answer_type'] == 'single-choice' || $question['answer_type'] == 'multiple-choice'){
                            array_push($question_choices, $question);
                        }
                    }
                }
                if(count($question_choices) > 0){
                    $visibility = gArrayItem($leadgen_question,'visibility');
                    ?>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Visibility</label>
                                <select name="visibility" class="form-control">
                                    <option value="">Always show</option>
                                    <option value="only_show" <?php echo ($visibility == 'only_show') ? 'selected' : '' ?> >Only Show when</option>
                                </select>
                                <div id="only_show" <?php echo ($visibility != 'only_show') ? 'style="display:none"' : '' ?> >
                                    <label>Only show when the answer to question is</label>
                                    <table class="table">
                                        <tr>
                                            <th>Question</th>
                                            <th>Answer</th>
                                    </table>   
                                </div>
                            </div>
                    </div>
                    <?php
                }
            }
            */
            ?>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary pl-4 pr-4">Submit</button> 
            </div>
        </div>
    </div>
</form>



<?php 
global $footer_codes;
ob_start();

?>
<script type="text/javascript">
    function remove_choice(obj){
        if(confirm('Delete Choice?')){
            $(obj).parent('td').parent('tr').remove();
        }
        return false;
    }
    $(document).ready(function (){
        $('select[name="answer_type"]').change(function (){
            val = $(this).val();
            if(val == 'multiple-choice' || val == 'single-choice'){
                $('#choices_wrap').show();
            }else{
                $('#choices_wrap').hide();
            }
        });

        $('.btnAddChoice').click(function (){
            html = '<tr>';
            html += '<td class="pt-1 pb-1"><input type="text" name="choice_label[]" value="" class="form-control form-control-sm" ></td>';
            html += '<td class="pt-1 pb-1"><input type="text" name="choice_value[]" value="" class="form-control form-control-sm" ></td>';
            html += '<td class="pt-1 pb-1"><a href="#" onclick="return remove_choice(this)" ><i class="fa fa-trash" ></i></a></td>';
            html += '</tr>';
            $('#choices_wrap').find('table').find('tbody').append(html);
        });
    });
</script>
<?php

$footer_codes .= ob_get_clean();