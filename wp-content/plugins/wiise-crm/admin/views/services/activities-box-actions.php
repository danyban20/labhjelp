        <div class="collapse" id="writeComment" data-parent_id="">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Write Comment</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#writeComment" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="save_service_comment">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="">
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
        <div class="collapse" id="completeService">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Complete Service Case</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#completeService" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="complete_service">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="">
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
        <div class="collapse" id="addInspection">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Inspection Date</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#addInspection" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="add_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="">
                        <div class="inspection_dates_form">
                            <div class="row mb-2">
                                <div class="col-5"><b>Inspection Date</b></div>
                                <div class="col-5"><b>Inspection Time</b></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5"><div><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/calendar-3.svg" ></a> <input name="inspection_date[]" class="form-control form-control-sm datepicker1" type="text"  ></div></div>
                                <div class="col-5"><div><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/clock-2.svg" ></a> <input name="inspection_time[]" class="form-control form-control-sm timepicker1" type="text" ></div></div>
                            </div>
                            <div class="mb-4"><a href="#" class="btn-addMoreInspectionDate btn-plain-orange">&plus; Add date</a></div>
                        </div>
                        <div class="todo_tasks">
                            <?php 
                            foreach($service_inspection_default_actions as $default_action ){
                                if(trim($default_action) != ''){
                                    ?>
                                    <div class="mb-2">
                                        <input type="checkbox" name="todo_tasks[]" value="<?php echo $default_action ?>" >
                                            <?php echo $default_action ?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>

                        </div>
                        <div class="mb-4"><a href="#" class="btnAddTodoTask btn-plain-orange">&plus;  Add Task</a></div>
                        <div class="form-group">
                            <label>Comments:</label>
                            <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                        </div>
                        <p><input type="checkbox" name="send_email" value="1" > Send Email to Customer</p>
                        <div class="mt-4">
                            <button class="btn btn-primary" >Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="collapse" id="suggestInspection">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Suggest Inspection Date</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#suggestInspection" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="suggest_service_inspection">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="">
                        <div class="inspection_dates_form">
                            <div class="row mb-2">
                                <div class="col-5"><b>Inspection Date</b></div>
                                <div class="col-5"><b>Inspection Time</b></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-5"><div><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/calendar-3.svg" ></a> <input name="inspection_date[]" class="form-control form-control-sm datepicker1" type="text"  ></div></div>
                                <div class="col-5"><div><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/clock-2.svg" ></a> <input name="inspection_time[]" class="form-control form-control-sm timepicker1" type="text" ></div></div>
                            </div>
                            <div class="mb-4"><a href="#" class="btn-addMoreInspectionDate btn-plain-orange">&plus; Add date</a></div>
                        </div>
                        <div class="todo_tasks">
                            <?php 
                            foreach($service_inspection_default_actions as $default_action ){
                                if(trim($default_action) != ''){
                                    ?>
                                    <div class="mb-2">
                                        <input type="checkbox" name="todo_tasks[]" value="<?php echo $default_action ?>" >
                                            <?php echo $default_action ?>
                                    </div>
                                    <?php
                                }
                            }
                            ?>

                        </div>
                        <div class="mb-4"><a href="#" class="btnAddTodoTask btn-plain-orange">&plus;  Add Task</a></div>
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
        <div class="collapse" id="uploadReport">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Upload Report</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#uploadReport" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="upload_service_report">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="">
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
        <div class="collapse" id="addProducts">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Add Product</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#addProducts" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="service_request_products">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="parent_id" value="">
                        <table class="table-prod_quotes mb-4">
                            <thead>
                                <tr>
                                    <th><div>Product Name</div></th>
                                    <th style="width:50px"><div>Qty</div></th>
                                    <th style="width:80px"><div>Price</div></th>
                                    <th style="width:80px"><div>Total</div></th>
                                    <th style="width:30px"><div>&nbsp;</div></th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                        <div class="mb-4"><a href="#" class="btn-addProduct btn-plain-orange">&plus; Add Product</a></div>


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
        <div class="collapse" id="createOrder">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Create Order</h4>
                    <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeActivityBox" data-target="#createOrder"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                </div>
                <div class="card-body">                    
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="wcrm_action" value="create_order_from_service">
                        <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                        <input type="hidden" name="activity_id" value="">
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
