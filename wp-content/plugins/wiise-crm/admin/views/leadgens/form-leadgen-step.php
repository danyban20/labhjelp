<?php
global $wpdb;

$questions = $this->leadgen_class->get_questions(gArrayItem($leadgen_step,'ID'));
?>
<div class="row">
    <div class="col-md-6">
        <form method="post" id="formStep" enctype="multipart/form-data">
            <input type="hidden" name="wcrm_action" value="save_leadgenerator_step" >
            <input type="hidden" name="leadgen_id" value="<?php echo $leadgenerator['ID'] ?>" >
            <input type="hidden" name="step_id" value="<?php echo intval(gArrayItem($leadgen_step,'ID')) ?>" >
            <input type="hidden" name="version" value="new">
            <div style="display:none"><textarea name="formHTML"></textarea></div>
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
                    <div id="formHTML">
                        <?php echo stripslashes(gArrayItem($leadgen_step,'html')) ?>
                    </div>
                    <div class="text-center"><a href="#" class="btn btn-info btn-sm pr-3 pl-3 btnAddItem">&plus;</a></div>
                </div>
            </div>
            <div class="">
                <button type="submit" class="btn btn-primary pl-4 pr-4">Submit</button> 
            </div>

        </form>

    </div>
    <div class="col-md-6">
        <div class="formActions formTemplates">
            <div class="card">
                <div class="card-body">
                    <h4>Add Element</h4>
                    <a href="#" class="btndoAddItem btn btn-secondary" data-element="text" >Text</a>
                    <a href="#" class="btndoAddItem btn btn-secondary" data-element="single-text-field" >Single Text Input</a>
                    <a href="#" class="btndoAddItem btn btn-secondary" data-element="button" >Button</a>
                </div>
            </div>
        </div>
        <div class="formActions formTextElement">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>Text</label>
                        <textarea type="text" name="text" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mt-2"><button type="button" class="btn btn-info btnUpdate">Update</button></div>
                </div>
            </div>
        </div>
        <div class="formActions formTextField">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="">
                    </div>
                    <div class="form-group">
                        <label>Placeholder</label>
                        <input type="text" name="placeholder" class="form-control form-control-sm" value="">
                    </div>
                    <div class="form-group">
                        <label>Label</label>
                        <input type="text" name="label" class="form-control form-control-sm" value="">
                    </div>
                    <div class="mt-2"><button type="button" class="btn btn-info btnUpdate">Update</button></div>
                </div>
            </div>
        </div>
        <div class="formActions formButtonField">
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>Button Text</label>
                        <input type="text" name="text" class="form-control form-control-sm" value="">
                    </div>
                    <div class="form-group">
                        <label>Class</label>
                        <input type="text" name="class" class="form-control form-control-sm" value="">
                    </div>
                    <div class="form-group">
                        <label>Action</label>
                        <select name="action" class="form-control form-control-sm" value="">
                        </select>
                    </div>
                    <div class="mt-2"><button type="button" class="btn btn-info btnUpdate">Update</button></div>
                </div>
            </div>
        </div>
        <div class="formActions extraAction">
            <div class="card">
                <div class="card-body">
                    <button type="button" class="btn btn-info btn-sm btnDeleteElement"><i class="fa fa-trash"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>



<?php 
global $footer_codes;
ob_start();

?>
<script type="text/javascript">
    var editableObj;
    function remove_choice(obj){
        if(confirm('Delete Choice?')){
            $(obj).parent('td').parent('tr').remove();
        }
        return false;
    }

    function initEditable(){
        //$('.editable').destroy();
        //$('.btnUpdate').destroy();

        $('.editable').click(function (){
            editableObj = $(this);
            type = editableObj.attr('data-type');
            if(type == 'text'){
                text = editableObj.html();
                $('.formActions').hide();
                $('.formTextElement').find('textarea[name="text"]').val(text);

                $('.formTextElement').find('textarea[name="text"]').focus();
                $('.formTextElement').show();
                $('.extraAction').show();
            }       
            if(type == 'single-text-field'){
                $('.formActions').hide();
                $('.formTextField').find('input[name="name"]').val(editableObj.find('input[type="text"]').attr('name'));
                $('.formTextField').find('input[name="placeholder"]').val(editableObj.find('input[type="text"]').attr('placeholder'));
                $('.formTextField').find('input[name="label"]').val(editableObj.find('label').text());
                $('.formTextField').show();
                $('.extraAction').show();
                $('.formTextField').find('input[name="name"]').focus();
            }
            if(type == 'button'){
                $('.formActions').hide();
            
                $('.formButtonField').find('input[name="text"]').val(editableObj.find('button').html());
                $('.formButtonField').find('input[name="class"]').val(editableObj.find('button').attr('class'));
                $('.formButtonField').show();
                $('.extraAction').show();
            }
        });
        $('.btnUpdate').click(function (e){
            type = editableObj.attr('data-type');
            if(type == 'text'){
                editableObj.html($('.formActions').find('textarea[name="text"]').val());
            }
            if(type == 'single-text-field'){
                editableObj.find('label').html($('.formTextField').find('input[name="label"]').val());
                editableObj.find('input[type="text"]').attr('placeholder',$('.formTextField').find('input[name="placeholder"]').val());
                editableObj.find('input[type="text"]').attr('name',$('.formTextField').find('input[name="name"]').val());
            }
        });

        $('.btnDeleteElement').click(function (){
            if(confirm('Remove element?')){
                editableObj.remove();
                $('.formActions').hide();
                $('.extraAction').hide();
            }
        });
    }

    function initAddItem(){
        $('.btndoAddItem').click(function (e){
            element_type = $(this).attr('data-element');

            html = '';
            if(element_type == 'text'){
                html = '<div class="form-group editable" data-type="text"><p>Enter text here.</p></div>';
            }
            if(element_type == 'single-text-field'){
                html = '<div class="form-group editable" data-type="single-text-field"><label>Label</label><input type="text" name="name" class="form-control" value="" ></div>';
            }
            if(element_type == 'button'){
                html = '<div class="form-group editable" data-type="button"><button type="button" name="button" class="btn btn-primary btn-sm" >Submit</button></div>';
            }

            $('#formHTML').append(html);
            initEditable();
            e.preventDefault();
        });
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

        $('.btnAddItem').click(function (e){
            $('.formActions').hide();
            $('.formTemplates').show();
            e.preventDefault();
        });

        $('#formStep').on('submit',function (){
            html = $('#formHTML').html();
            $('textarea[name="formHTML"]').val(html);
        });

        initAddItem();
        initEditable();
    });
</script>
<?php

$footer_codes .= ob_get_clean();
