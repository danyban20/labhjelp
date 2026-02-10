<link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<style type="text/css">
    .form-group label{ font-weight:bold }

    a.leadgenerator_img-thumb > div {
        display: inline-block;
        width: 150px;
        height: 150px;
        background-repeat: no-repeat;
        background-size: contain;
        background-position-x: 50%;
        background-position-y: 50%;
    }

.tab-vertical .nav.nav-tabs {
    float: left;
    display: block;
    margin-right: 0px;
    border-bottom: 0;
}

.tab-vertical .nav.nav-tabs .nav-item {
    margin-bottom: 6px;
}

.tab-vertical .nav-tabs .nav-link {
    border: 1px solid transparent;
    border-top-left-radius: .25rem;
    border-top-right-radius: .25rem;
    background: #fff;
    padding: 17px 25px;
    color: #fff;
    background-color: #004041;
    -webkit-border-radius: 4px 0px 0px 4px;
    -moz-border-radius: 4px 0px 0px 4px;
    border-radius: 4px 0px 0px 4px;
}

.tab-vertical .nav-tabs .nav-link.active {
    color: #004041;
    background-color: #fff !important;
    border-color: transparent !important;
}

.tab-vertical .nav-tabs .nav-link {
    border: 1px solid transparent;
    border-top-left-radius: 4px !important;
    border-top-right-radius: 0px !important;
}

.tab-vertical .tab-content {
    overflow: auto;
    -webkit-border-radius: 0px 4px 4px 4px;
    -moz-border-radius: 0px 4px 4px 4px;
    border-radius: 0px 4px 4px 4px;
    background: #fff;
    padding: 30px;
    min-height:500px;
}

#imagesTable{
    list-style: none;
    padding: 0;
    margin: 0;
}
#imagesTable li{
    display:inline-block;
    max-width:350px;
    margin:5px;
}

.ui-sortable-handle{ cursor:all-scroll; }
.ui-state-highlight{ min-height:150px; background-color:#FD780E; width:350px;}

</style>
<?php
global $wpdb;

$leadgenerator_id           = gArrayItem($leadgenerator,'ID');
//echo print_r_pre($districts);

//echo print_r_pre($leadgenerator);

$pricing = json_decode(gArrayItem($leadgenerator,'pricing'),true);
if(!is_array($pricing)) $pricing = array();

$daysofweek = ['sun','mon','tue','wed','thu','fri','sat'];

?>
<link rel="stylesheet" href="<?php echo wcrm_plugins_url() ?>/admin/plugins/ekko-lightbox/ekko-lightbox.css">
<link rel="stylesheet" href="<?php echo wcrm_plugins_url() ?>/admin/plugins/dropzone/min/dropzone.min.css">


        <div class="tab-vertical">
            <ul class="nav nav-tabs" id="myTab3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="information-tab" data-toggle="tab" href="#information" role="tab" aria-controls="home" aria-selected="true">Info</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="questions-tab" data-toggle="tab" href="#questions" role="tab" aria-controls="contact" aria-selected="false">Questions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="steps-tab" data-toggle="tab" href="#steps" role="tab" aria-controls="contact" aria-selected="false">Steps</a>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent3">
                <div class="tab-pane fade show active" id="information" role="tabpanel" aria-labelledby="information-tab">
                    <form method="post" id="formApartment" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="save_leadgenerator_info">
                        <input type="hidden" name="leadgenerator_id" value="<?php echo intval(gArrayItem($leadgenerator,'ID')) ?>" >
                        <div class="form-group">
                            <label class="control-label">Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" value="<?php echo gArrayItem($leadgenerator,'name') ?>" required >
                        </div>
                        <div class="">
                            <button type="submit" class="btn btn-primary pl-4 pr-4">Submit</button> 
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade" id="questions" role="tabpanel" aria-labelledby="questions-tab">
                    <?php 
                    if(gArrayItem($leadgenerator,'ID') > 0){
                        $question_data = $this->leadgen_class->get_questions(['leadgen_id' => $leadgenerator['ID']]);
                        $questions = gArrayItem($question_data,'questions');
                        ?>
                        <table class="table" id="steps-table">
                            <tr>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            foreach($questions as $question){
                                ?>
                                <tr>
                                    <td><a href="<?php echo wcrm_admin_url().'leadgens/edit-question?question='.$question['ID'] ?>" ><?php echo gArrayItem($step,'name') ?></a></td>
                                    <td><?php echo $num_questions ?></td>
                                    <td>
                                        <a href="<?php echo wcrm_admin_url().'leadgens/edit-question?question='.$question['ID'] ?>" ><i class="fa fa-pencil-alt"></i></a> 
                                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=leadgen_delete_question&question='.$question['ID'] ?>" onclick="return confirm('Delete Question?') " ><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php
                            }
                            if(count($questions) == 0){
                                echo '<tr><td colspan="3"><div class="alert alert-warning">No Question Added</div></td></tr>';
                            }
                            ?>
                        </table>
                        <p><a href="<?php echo wcrm_admin_url().'leadgens/add-question?leadgen='.$leadgenerator['ID'] ?>" class="btn btn-primary btn-sm" >Add Question</a></p>
                        <?php 
                    }else{
                        ?>
                        <div class="alert alert-warning">You need to save the lead generator form first to access this tab.</div>
                        <?php
                    }
                    ?>
                </div>
                <div class="tab-pane fade" id="steps" role="tabpanel" aria-labelledby="pricing-discounts-tab">
                    <?php 
                    if(gArrayItem($leadgenerator,'ID') > 0){
                        $question_data = $this->leadgen_class->get_questions(['leadgen_id' => $leadgenerator['ID']]);
                        $questions = gArrayItem($question_data,'questions');
                        ?>
                        <table class="table" id="steps-table">
                            <tr>
                                <th>Question</th>
                                <th>Type</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            foreach($questions as $question){
                                ?>
                                <tr>
                                    <td><a href="<?php echo wcrm_admin_url().'leadgens/edit-question?question='.$question['ID'] ?>" ><?php echo gArrayItem($step,'name') ?></a></td>
                                    <td><?php echo $num_questions ?></td>
                                    <td>
                                        <a href="<?php echo wcrm_admin_url().'leadgens/edit-question?question='.$question['ID'] ?>" ><i class="fa fa-pencil-alt"></i></a> 
                                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=leadgen_delete_question&question='.$question['ID'] ?>" onclick="return confirm('Delete Question?') " ><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php
                            }
                            if(count($steps) == 0){
                                echo '<tr><td colspan="3"><div class="alert alert-warning">No Question Added</div></td></tr>';
                            }
                            ?>
                        </table>
                        <p><a href="<?php echo wcrm_admin_url().'leadgens/add-question?leadgen='.$leadgenerator['ID'] ?>" class="btn btn-primary btn-sm" >Add Question</a></p>
                        <?php 
                    }else{
                        ?>
                        <div class="alert alert-warning">You need to save the lead generator form first to access this tab.</div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>


    <hr>



<?php 
global $footer_codes;
ob_start();

?>
<div class="modal fade" id="addFoodModal" tabindex="-1" role="dialog" aria-labelledby="addFoodModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="addFoodModalLabel">Add Food</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Category</label >
                        <select name="category" id="food_category" class="form-control" required>
                        </select>
                    </div>
                    <div id="addFoodList"></div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="addCleanersChecklistModal" tabindex="-1" role="dialog" aria-labelledby="addCleanersChecklistModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCleanersChecklistModalLabel">Add Cleaners Checklist</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                            <table class="table">
                            </table>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal" id="uploadImagesModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 900px;" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Images</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div id="actions" class="row">
                    <div class="col-lg-6">
                        <div class="btn-group w-100">
                            <span class="btn btn-success col fileinput-button">
                                <i class="fas fa-plus"></i>
                                <span>Add Images</span>
                            </span>
                            <button type="submit" class="btn btn-primary col start">
                                <i class="fas fa-upload"></i>
                                <span>Start upload</span>
                            </button>
                            <button type="reset" class="btn btn-warning col cancel">
                                <i class="fas fa-times-circle"></i>
                                <span>Cancel upload</span>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center">
                        <div class="fileupload-process w-100">
                            <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table table-striped files" id="previews">
                    <div id="addImageTemplate" class="row mt-2">
                        <div class="col-auto"><span class="preview"><img src="data:," alt="" data-dz-thumbnail /></span></div>
                        <div class="col d-flex align-items-center">
                            <p class="mb-0"><span class="lead" data-dz-name></span>(<span data-dz-size></span>)</p>
                            <strong class="error text-danger" data-dz-errormessage></strong>
                        </div>
                        <div class="col-4 d-flex align-items-center">
                            <div class="progress progress-striped active w-100" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                                <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                            </div>
                        </div>
                        <div class="col-auto d-flex align-items-center">
                            <div class="btn-group">
                                <button class="btn btn-primary start"><i class="fas fa-upload"></i><span>Start</span></button>
                                <button data-dz-remove class="btn btn-warning cancel"><i class="fas fa-times-circle"></i><span>Cancel</span></button>
                                <button data-dz-remove class="btn btn-danger delete"><i class="fas fa-trash"></i><span>Delete</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script src="<?php echo wcrm_plugins_url() ?>admin/plugins/dropzone/min/dropzone.min.js"></script>
<script src="<?php echo wcrm_plugins_url() ?>admin/plugins/ekko-lightbox/ekko-lightbox.min.js"></script>

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


<script>
    var Foods;
    function removeDiscount(obj){
        if(confirm('Remove discount?')){
            jQuery(obj).parent('td').parent('tr').find('input[name="discount[]"]').val('delete');
            jQuery(obj).parent('td').parent('tr').hide();
        }
        return false;
    }
    function addFood(food_id , obj){

        for(i = 0; i < Foods.length; i++){
            if(Foods[i].food_id == food_id){
                html = '<tr>';
                html += '<td>'

                if(Foods[i].image != ''){
                    html += '<img src="'+Foods[i].image+'" class="img-fluid" style="width:80px" >';
                }else{
                    html += '&nbsp;';
                }

                html += '</td>';
                html += '<td>'+Foods[i].name+'</td>';
                html += '<td><input type="text" name="food_price[]" autocomplete="no" class="form-control form-control-sm " value="'+Foods[i].price+'" ></td>';
                html += '<td>';
                html += '<input type="hidden" name="food_name[]" value="'+Foods[i].name+'" >';
                html += '<input type="hidden" name="food_id[]" value="'+Foods[i].food_id+'" >';
                html += '<input type="hidden" name="apt_food_id[]" value="new" >';
                html += '<a href="#" onclick="return removeFood(this)" ><i class="fa fa-trash"></i></a>';
                html += '</td>';
                html += '</tr>';

                $('table.foods').find('tbody').append(html);
            }
        }

        $('#addFoodModal').modal('hide');


    }
    function removeFood(obj){
        if(confirm('Remove food?')){            
            jQuery(obj).parent('td').parent('tr').hide();
            jQuery(obj).parent('td').parent('tr').find('input[name="food_name[]"]').val('delete');    
        }
        return false;
    }

    function deleteImage(obj){
        if(confirm('Delete Image?')){
            prod_img = jQuery(obj);
            jQuery.get(prod_img.attr('href'),function (data){
                prod_img.parent('div').parent('div').parent('div').html('<div class="alert alert-danger">Image Deleted</div>');
            });
        }
        return false;
    }

    function removeCleanersChecklist(obj){
        if(confirm('Remove Item?')){
            jQuery(obj).parent('td').parent('tr').remove();
        }
        return false;
    }

    function init_images_sorting(){
        let $ = jQuery.noConflict();
        $( "#imagesTable" ).sortable({
            placeholder: "ui-state-highlight",
          handle: '.handle-sort'
        });
        $( "#imagesTable" ).disableSelection();

    }

    jQuery(document).ready(function (){
        let $ = jQuery.noConflict();

        $('.datepick').daterangepicker({
            timePicker: false,
            setStartDate : '',
            minDate: "<?php echo date("d/m/Y") ?>",
            minSpan: { "days" : 1 },
            autoApply: true,    
            singleDatePicker: true,
            locale: {
                format: 'MM/DD/YYYY',
                cancelLabel: 'Clear',
            },
            autoUpdateInput: false,
        });

        $('.datepick').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY'));
        });

        $('.btnAddImage').click(function (){
            $('#form-images').append('<div><input type="file" class="form-control" name="images[]" ></div>');
        });


        $('.btnAddCleanersChecklist').on('click',function (e){ 

            checklist_id = $(this).attr('data-checklist_id');
            name = $(this).attr('data-name');
            type = $(this).attr('data-type');
            qty = $(this).parent('td').parent('tr').find('input[name="qty_'+checklist_id+'"]').val();


            html = '<tr>';
            html += '<td>'+name+'</td>';
            if(type == 'qty'){
                html += '<td><input type="text" name="checklist_qty[]" autocomplete="no" class="form-control form-control-sm " value="'+qty+'" ></td>';
            }else{
                html += '<td><input type="hidden" name="checklist_qty[]" autocomplete="no" class="form-control form-control-sm " value="'+qty+'" ></td>';
            }
            html += '<td>';
            html += '<input type="hidden" name="checklist_name[]" value="'+name+'" >';
            html += '<input type="hidden" name="checklist_id[]" value="'+checklist_id+'" >';
            html += '<input type="hidden" name="checklist_type[]" value="'+type+'" >';
            html += '<a href="#" onclick="return removeCleanersChecklist(this)" ><i class="fa fa-trash"></i></a>';
            html += '</td>';
            html += '</tr>';

            $('.CleanersChecklistWrap').find('tbody').append(html);

            e.preventDefault();
        });

        <?php if(gArrayItem($leadgenerator,'ID') > 0){ ?>

            // DropzoneJS Demo Code Start
            Dropzone.autoDiscover = false

            // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
            var previewNode = document.querySelector("#addImageTemplate")
            previewNode.id = ""
            var previewTemplate = previewNode.parentNode.innerHTML
            previewNode.parentNode.removeChild(previewNode)

            var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
                url: "<?php echo wcrm_admin_url()?>/?action=upload_leadgenerator_image&id=<?php echo gArrayItem($leadgenerator,'ID') ?>", // Set the url
                thumbnailWidth: 80,
                thumbnailHeight: 80,
                parallelUploads: 20,
                acceptedFiles: "image/jpeg,image/png,image/gif,image/webp",
                previewTemplate: previewTemplate,
                autoQueue: false, // Make sure the files aren't queued until manually added
                previewsContainer: "#previews", // Define the container to display the previews
                clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
            })

            myDropzone.on("addedfile", function(file) {
                // Hookup the start button
                file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
            })

            // Update the total progress bar
            myDropzone.on("totaluploadprogress", function(progress) {
                document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
            })

            myDropzone.on("sending", function(file) {
                // Show the total progress bar when upload starts
                document.querySelector("#total-progress").style.opacity = "1"
                // And disable the start button
                file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
            })

            // Hide the total progress bar when nothing's uploading anymore
            myDropzone.on("queuecomplete", function(progress) {
                $('#leadgenerator_images_wrap').html('<img src="<?php echo wcrm_plugins_url() ?>admin/images/ajax-loader.gif" >');
                $.get('<?php echo wcrm_admin_url().'?action=get_leadgenerator_images_html&id='.$leadgenerator_id.'&t=' ?>' + new Date().getTime(), 
                    function (data){ 
                        $('#leadgenerator_images_wrap').html(data);
                        $('#uploadImagesModal').modal('hide');
                        init_images_sorting();
                    }
                );
                
            })

            // Setup the buttons for all transfers
            // The "add files" button doesn't need to be setup because the config
            // `clickable` has already been specified.
            document.querySelector("#actions .start").onclick = function() {
                myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
            }
            document.querySelector("#actions .cancel").onclick = function() {
                myDropzone.removeAllFiles(true)
            }
        <?php }else{ ?>
        <?php } ?>



        init_images_sorting();


    });
</script>
<?php 

$footer_codes .= ob_get_clean();
