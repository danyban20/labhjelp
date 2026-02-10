<?php



foreach($activities as $activity){
    //echo print_r_pre($activity);

    ob_start();
    ?>
    <div class="dropdown">
        <button class="p-1 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#reply<?php echo $activity['ID'] ?>">Comment</a>
            <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#addInspection<?php echo $activity['ID'] ?>">Add Inspection</a>
            <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#suggestInspection<?php echo $activity['ID'] ?>">Suggest Inspection</a>
            <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#uploadReport<?php echo $activity['ID'] ?>">Upload Report</a>
            <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#addProducts<?php echo $activity['ID'] ?>">Add Products</a>
            <?php 
            if(gArrayItem($activity,'action') == 'products_requested'){
                ?>
                <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#createOrder<?php echo $activity['ID'] ?>">Create Order</a>
                <?php
            }
            ?>
            <hr class="mb-1 mt-1">
            <a class="dropdown-item btnDeleteActivity" data-id="<?php echo $activity['ID'] ?>" href="#"  >Delete</a>
            <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#completeService<?php echo $activity['ID'] ?>">Complete Service Case</a>
        </div>
    </div>                            
    <?php
    $action_dropdown = ob_get_clean();
    ?>
    <div class="activity activity-<?php echo $activity['ID'] ?> <?php echo ($activity['admin_id'] > 0) ? 'author-admin' : ' author-customer' ?> " >
        <?php 
        $tmp_data = wcrm_get_service_activity_template_data($activity,$service);
        ?>
        <div class="activity-item" data-action="<?php echo $activity['action'] ?>">
            <div class="icon">
                <div><?php echo $tmp_data['icon'] ?></div>
            </div>
            <div class="detail">
                <div class="title">
                    <?php echo ($activity['email_sent']) ? '<i class="fas fa-paper-plane"></i>' : ''; ?>
                    <?php echo $tmp_data['title'] ?>
                </div>
                <div class="date"><?php echo $tmp_data['date'] ?></div>
                <div class="action">
                    <?php echo $action_dropdown ?>
                </div>
                <div class="teaser">
                    <?php echo gArrayItem($tmp_data,'teaser') ?>
                </div>
            </div>
            <div class="arrow">
                <a href="#" data-toggle="collapse" data-target="#detail<?php echo $activity['ID'] ?>" >
                    <i class="fa fa-angle-right"></i>
                </a>
            </div>
        </div>
    </div>

        <div class="collapse" id="reply<?php echo $activity['ID'] ?>" data-parent_id="<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Write Comment</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#reply<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="save_service_comment">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
                        <div class="form-group">
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="completeService<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Complete Service Case</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#completeService<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="complete_service">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
                        <div class="form-group">
                            <label>Write Comment:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="addInspection<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Inspection Date</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#addInspection<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="add_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
                        <div class="form-group mb-2">
                            <label>Select Inspection Date:</label>
                            <input name="inspection_date[]" class="form-control form-control-sm datetimepicker1" type="text" style="max-width:200px" >
                        </div>
                        <div><a href="#" class="btn-addMoreInspectionDate"><i class="fa fa-plus" ></i> Add date</a></div>
                        <div class="form-group">
                            <label>Comments:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="suggestInspection<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Suggest Inspection Date</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#suggestInspection<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="suggest_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
                        <div class="form-group mb-2">
                            <label>Select Inspection Date:</label>
                            <input name="inspection_date[]" class="form-control form-control-sm datetimepicker1" type="text" style="max-width:200px" >
                        </div>
                        <div><a href="#" class="btn-addMoreInspectionDate"><i class="fa fa-plus" ></i> Add date</a></div>
                        <div class="form-group">
                            <label>Comments:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="uploadReport<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Upload Report</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#uploadReport<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="upload_service_report">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
                        <div class="form-group">
                            <label>Report File:</label>
                            <input type="file" name="report" class="form-control form-control-sm" >
                        </div>
                        <div class="form-group">
                            <label>Comments:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="addProducts<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Product</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#addProducts<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="service_request_products">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
                        <table class="table table-bordered table-products">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th style="width:50px">Qty</th>
                                    <th style="width:80px">Price</th>
                                    <th style="width:80px">Total</th>
                                    <th style="width:30px">&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <button type="button" class="btn btn-secondary btn-sm btn-addProduct" data-activity_id="<?php echo $activity['ID'] ?>" >Add Product</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="form-group">
                            <label>Comments:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Customer Notification:</label>
                            <select name="notification" class="form-control form-control-sm">
                                <option value="ask_approval">Ask Approval</option>
                                <option value="notify_only">Notify Only</option>
                                <option value="none">None</option>
                            </select>
                        </div>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="createOrder<?php echo $activity['ID'] ?>">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Create Order</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#createOrder<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="create_order_from_service">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="activity_id" value="<?php echo $activity['ID'] ?>">
                        <div class="form-group">
                            <label>Comments:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Create Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <?php ob_start() ?>
    <div class="collapse" id="detail<?php echo $activity['ID'] ?>" data-parent_id="<?php echo $activity['ID'] ?>">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0"><?php echo $tmp_data['title_2'] ?></h4>
                <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#detail<?php echo $activity['ID'] ?>"><i class="fa fa-times"></i></a></div>
            </div>
            <div class="card-body activity_detail_box">
                <div class="details"><?php echo $tmp_data['details'] ?></div>
                <div class="action-btn">
                    <div>
                        <button data-toggle="collapse" data-target="#reply<?php echo $activity['ID'] ?>" class="btn btn-secondary">Add Comment</button>
                        <?php echo $action_dropdown ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php

    $details_4_html .= ob_get_clean();


    $data = $this->services_class->get_activities(['service_id' => $service_id, 'parent_id' => $activity['ID'], 'per_page' => 20]);
    $replies = gArrayItem($data,'activities');
    $action_dropdown = '';
    foreach($replies as $reply){
        $tmp_data_2 = wcrm_get_service_activity_template_data($reply, $service);
        ?>

        <div class="activity activity-<?php echo $reply['ID'] ?> reply <?php echo ($reply['admin_id'] > 0) ? 'author-admin' : ' author-customer' ?> "  data-action="<?php echo $reply['action'] ?>" >
            <div class="activity-item" data-action="<?php echo $reply['action'] ?>">
                <div class="icon">
                    <div><?php echo $tmp_data_2['icon'] ?></div>
                </div>
                <div class="detail">
                    <div class="title">
                        <?php echo ($reply['email_sent']) ? '<i class="fas fa-paper-plane"></i>' : ''; ?>
                        <?php echo $tmp_data_2['title'] ?>
                    </div>
                    <div class="date"><?php echo $tmp_data_2['date'] ?></div>
                    <div class="action">
                        <div class="dropdown">
                            <button class="p-1 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#replySub<?php echo $reply['ID'] ?>">Comment</a>
                                <a class="dropdown-item btnDeleteActivity" data-id="<?php echo $reply['ID'] ?>" href="#"  >Delete</a>
                            </div>
                        </div>                            
                    </div>
                    <div class="teaser">
                        <?php echo gArrayItem($tmp_data_2,'teaser') ?>
                    </div>
                </div>
                <div class="arrow">
                    <a href="#" data-toggle="collapse" data-target="#detailSub<?php echo $reply['ID'] ?>" >
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="collapse replySub" id="replySub<?php echo $reply['ID'] ?>" data-parent_id="<?php echo $reply['ID'] ?>">
            <div class="card">
                <div class="card-header position-relative">
                    <h4 class="card-title mb-0">Write Comment</h4>
                    <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="collapse" data-target="#replySub<?php echo $reply['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="save_service_comment">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="<?php echo $activity['ID'] ?>">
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
        <?php 
        $ctr = 0;
        foreach($inspection_data as $data){
            if($reply['ID'] == gArrayItem($data,'activity_id')){
                ?>
                <div class="collapse" id="complete_inspection_<?php echo $reply['ID'].'_'.$ctr ?>" >
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title mb-0">Complete Inspection</h4>
                            <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="collapse" data-target="#complete_inspection_<?php echo $reply['ID'].'_'.$ctr ?>"><i class="fa fa-times"></i></a></div>
                        </div>
                        <div class="card-body">                    
                            <form method="post">
                                <input type="hidden" name="wcrm_action" value="complete_service_inspection">
                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                <input type="hidden" name="date_ctr" value="<?php echo $ctr ?>">
                                <div class="mb-4">
                                    <div class="border pt-2 pb-2 pl-2 pr-4 rounded d-inline w-auto bg-white form-control" style="font-size:14px;font-weight:100">
                                        <i class="fa fa-calendar-alt"></i> <?php echo $data['date'] ?>
                                    </div>
                                </div>
                                <div class="mb-2"><b>Complete Tasks</b></div>
                                <div class="completed_tasks"></div>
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
        ?>

        <?php 

        ob_start();
        ?>
        <div class="collapse replySub ml-0" id="detailSub<?php echo $reply['ID'] ?>" data-parent_id="<?php echo $reply['ID'] ?>">
            <div class="card">
                <div class="card-header position-relative">
                    <h4 class="card-title mb-0"><?php echo $tmp_data_2['title_2'] ?></h4>
                    <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="collapse" data-target="#detailSub<?php echo $reply['ID'] ?>"><i class="fa fa-times"></i></a></div>
                </div>
                <div class="card-body activity_detail_box">
                    <div class="details"><?php echo $tmp_data_2['details'] ?></div>
                    <div class="action-btn">
                        <div>
                            <button data-toggle="collapse" data-target="#replySub<?php echo $reply['ID'] ?>" class="btn btn-secondary">Add Comment</button>
                            <div class="dropdown">
                                <button class="p-1 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item"  href="#" data-toggle="collapse" data-target="#replySub<?php echo $reply['ID'] ?>">Comment</a>
                                    <a class="dropdown-item btnDeleteActivity" data-id="<?php echo $reply['ID'] ?>" href="#"  >Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        $details_4_html .= ob_get_clean();
    }
}


ob_start();
global $head_codes;
?>
<?php
$head_codes = ob_get_clean();

ob_start();
global $foot_codes;
?>
<script type="text/javascript"> if(typeof jQuery == 'undefined') jQuery = $ </script>
<script src="<?php echo wcrm_plugins_url()?>/admin/plugins/bootstrap-autocomplete/bootstrap-autocomplete.js"></script>
<script type="text/javascript">
    var panelTop;
    function calcProdSubTotal(obj){
            let parent  = $(obj).parent('td').parent('tr');
            qty         = parseInt(parent.find('input[name="prodQty[]"]').val());
            price       = parseFloat(parent.find('input[name="prodPrice[]"]').val());
            if(!isNaN(qty) && !isNaN(price)){
                amount      = wcrmNumberFormat(price * qty,2);    
            }else{
                amount = '&nbsp;';
            }
            
            parent.find('.prodAmount').html(amount);

    }
    function initMoreInspectionDate(){
        $('.datetimepicker1').datetimepicker({sideBySide: true,defaultDate: moment().minutes(0).seconds(0)});
    }
    function initAddProduct(obj){
        $('.autocomplete').autoComplete({
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=autocomplete_addproduct' ?>'
            }
        });

        $('input[name="prodQty[]"]').on('change', function (){
            calcProdSubTotal(this);
        });
        $('input[name="prodPrice[]"]').on('change', function (){
            calcProdSubTotal(this);
        });

        $('.autocomplete').on('autocomplete.select', function (evt, item) {
            parent = $(this).parent('td').parent('tr');
            parent.find('input[name="prodId[]"]').val(item.value);
            parent.find('input[name="prodName[]"]').val(item.text);
            parent.find('input[name="prodQty[]"]').val('1');
            parent.find('input[name="prodPrice[]"]').val(item.price);
            parent.find('input[name="prodQty[]"]').trigger('change');
        });    

                    

    }
    function removeProduct(obj){
        if(confirm('Remove Product?')){
            $(obj).parent('td').parent('tr').remove();
        }
        return false;
    }
    function removeMoreInspectionDate(obj){
        if(confirm('Remove date?')){
            $(obj).parent('div').remove();
        }
        return false;
    }
    $(document).ready(function (){
        initMoreInspectionDate();



        $('.btn-addProduct').click(function (){
            html = '';
            html += '<tr>';
            html += '<td>';
            html += '<input type="hidden" name="prodId[]" class="form-control form-control-sm " >';
            html += '<input type="text" name="prodName[]" class="form-control form-control-sm autocomplete" autocomplete="off" >';
            html += '</td>';
            html += '<td><input type="text" name="prodQty[]" class="form-control form-control-sm" ></td>';
            html += '<td><input type="text" name="prodPrice[]" class="form-control form-control-sm " ></td>';
            html += '<td><span class="prodAmount" >0</span></td>';
            html += '<td class="text-right"><a href="#" onclick="return removeProduct(this)" ><i class="fa fa-trash"></i></a></td>'
            html += '</tr>';

            id = $(this).attr('data-activity_id');
            $('#addProducts'+id).find('table.table-products').find('tbody').append(html);
            initAddProduct();
        });

        $('.btn-addMoreInspectionDate').click(function (e){

            html = '<div class="form-group mb-2">';
            html += '<input name="inspection_date[]" class="form-control form-control-sm datetimepicker1 d-inline mr-1" type="text" style="max-width:200px" >';
            html += '<a href="#" onclick="return removeMoreInspectionDate(this)"><i class="fa fa-trash"></i></a>'
            html += '</div>';

            $(html).insertBefore($(this).parent('div'));
            initMoreInspectionDate();

            e.preventDefault();

        });


        $('.activityActionBoxes').find('.collapse').on('show.bs.collapse', function () {
            // Hide other panels when one is shown
            $('.activityActionBoxes').find('.collapse').not(this).collapse('hide');
            $('.details-4').show();
            $('.details-2').hide();
            $('.details-1').hide();


        });

        $('.activityActionBoxes').find('.collapse').on('hide.bs.collapse', function () {
            // Hide other panels when one is shown
            $('.activityActionBoxes').find('.collapse').not(this).collapse('hide');
            $('.details-4').hide();
            $('.details-2').show();
            $('.details-1').show();
        });

        $('#activities').find('.collapse').on('show.bs.collapse', function () {
            // Hide other panels when one is shown
            $('#activities').find('.collapse').not(this).collapse('hide');
        });

        $('#activities').find('.collapse').on('hide.bs.collapse', function () {
            // Hide other panels when one is shown
            $('#activities').find('.collapse').not(this).collapse('hide');
        });



        $('.collapse').on('shown.bs.collapse', function () {
                panelTop =  $(this).offset().top;
                $('html, body').animate({
                    scrollTop: panelTop - 100
                }, 100);
        });


        $('.btnAddCompleteTask').click(function (e){
            html = '';
            html += '<div class="form-group">';
            html += '<input type="text" name="completed_task[]" class="form-control form-control-sm" >';
            html += '</div>';
            $(this).parent('div').prev().append(html);
            e.preventDefault();
        });

    });
</script>
<?php
$foot_codes .= ob_get_clean();