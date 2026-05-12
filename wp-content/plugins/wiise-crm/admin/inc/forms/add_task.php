<style type="text/css">
	.dayofmonth-picker .flatpickr-months{
	}
</style>
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="addTaskModalLabel">Add New Task</h5>
			<button type="button" class="close btnCloseTaskForm"><img src="<?php echo wcrm_icon('x.svg') ?>" ></button>
		</div>
		<div class="modal-body">

            <div class="error_msgs"></div>

			<div class="step1">
				<div class="mb-4 text-center"><h5>Select Type</h5></div>
				<div class="row">
					<dic class="col-4 text-center">
						<a href="#" class="btnSetTaskType" data-task_type="single">
							<img src="<?php echo wcrm_icon('create-task-single.png') ?>" ><br>New Service Case
						</a>
					</dic>
					<dic class="col-4 text-center">
						<a href="#" class="btnSetTaskType" data-task_type="holiday">
							<img src="<?php echo wcrm_icon('create-task-recurring.png') ?>" ><br>HomeOffice / Holidays
						</a>
					</dic>
					<dic class="col-4 text-center">
						<a href="#" class="btnSetTaskType" data-task_type="service_agreement">
							<img src="<?php echo wcrm_icon('create-task-add_inspection.png') ?>" ><br>Service Agreement
						</a>
					</dic>
				</div>
			</div>
			<?php 
			$allow_multiple_dates = true;
			?>

			<div class="task_type single" style="display:none;height:calc(100vh - 180px);overflow-y:auto;overflow-x:hidden;">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Single Service Task</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				
                <div id="customer_field_template" style="display: none;">
                	<div class="customer_field_wrap border p-2 mb-3" id="customer_field_wrap%INDEX%" data-index="%INDEX%">
					    <input type="hidden" name="user_id[]"  data-index="%INDEX%" value="" >
					    <input type="hidden" name="company_id[]" value="" >
			            <div class="row">
			                <div class="col-md-4">
			                    <div class="form-group">
			                        <label>Customer Email</label>
			                        <input type="text" name="customer_email[]" value="" autocomplete="new-email" class="form-control form-control-sm"   >
			                        <div></div>
			                    </div>
			                </div>
			                <div class="col-md-4">
			                    <div class="form-group">
			                        <label class="d-block">Customer Name</label>
			                        <input type="text" name="customer_name[]" value="" class="form-control form-control-sm d-inline"    >
			                    </div>
			                </div>
			                <div class="col-md-4">
			                    <div class="form-group field_with_label">
			                        <label>Company Name</label>
			                        <input type="text" name="company_name[]" value=""autocomplete="new-email" class="form-control form-control-sm"   >
			                        <div class="label label-new" ><span class="badge badge-info" style="line-height:14px">New</span></div>
			                        <div class="label label-existed" ><span class="badge badge-success" style="line-height:14px"><i class="fa fa-check"></i></span></div>
			                    </div>
			                </div>
			            </div>
					    <div class="text-right"><button type="button" class="btn btn-sm btn-secondary btnRemoveCustomer" data-index="%INDEX%">Remove Customer</button></div>
			         </div>
                	
                </div>

				<form method="post" id="formAddSingleTask">
				    <input type="hidden" name="wcrm_action" value="save_task">
				    <input type="hidden" name="task_id" value="0" >
				    <input type="hidden" name="service_id" value="0" >
				    <input type="hidden" name="task_type" value="single">
				    <input type="hidden" name="created_from" value="">
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">

                    <div class="form-group">
	                    <label>Search to Add Customer/Company</label>
                        <div class="field-with-icon">
                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
                        	<input type="text" name="search" value="" placeholder="Email, Company Name, Customer Name" class="form-control form-control-sm txtsearch"  autocomplete="new-password" >
                        </div>
                    </div>

				    <div class="" id="customer_fields">
				    	
				    </div>
				    <div class="text-right"><button type="button" class="btn btn-sm btn-secondary btnAddCustomer">Add Customer</button></div>
		            <div id="reply_to_fields">
		            	<div class="form-group">
		            		<label>To:</label>
							<div class="email-tags-wrapper form-control" id="toEmailTagsWrapper" data-type="to">
							    <input type="text" class="email-tags-input" placeholder="Add Email" autocomplete="off" style="border: none; outline: none;"/>
							</div>
		            		<input type="hidden" class="form-control form-control-sm email-tags-hidden" name="reply_to" id="reply_to_emails" value="">
		            	</div>
		            	<div class="form-group">
		            		<label>CC:</label>
							<div class="email-tags-wrapper form-control" id="ccEmailTagsWrapper" data-type="cc">
							    <input type="text" class="email-tags-input" placeholder="Add Email" autocomplete="off" style="border: none; outline: none;"/>
							</div>
		            		<input type="hidden" class="form-control form-control-sm email-tags-hidden" name="cc_emails" id="cc_emails" value="">
		            	</div>
		            </div>
		            <div class="row">
		            	<div class="col-md-6">
							<div class="form-group">
								<label>Subject</label>
								<input type="text" name="subject" class="form-control form-control-sm" value="" required>
							</div>
						</div>
						<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Service Type</label>
		                        <select name="service_type_id" class="form-control form-control-sm" required >
		                            <option value="">Select One</option>
		                            <?php 
		                            foreach($services_types as $service_type){ 
		                            	$task_type = get_post_meta($service_type['ID'],'task_type',true);
		                            	if($task_type != 'holidays'){
		                            		?>
			                                <option value="<?php echo gArrayItem($service_type,'ID') ?>"  ><?php echo gArrayItem($service_type,'post_title') ?></option>
		                            		<?php 
		                            	} 
		                            }?>
		                        </select>
		                    </div>
		                </div>
					</div>
					<div class="row">
						<div class="col-md-6">
		                    <div class="mr-3">
								<div class="row">
									<div class="col-md-6"></div>
									<div class="col-md-6">
							            	
							        </div>
							    </div>
					        </div>
					    </div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<?php display_date_fields([],1,'single')?>
							<div class="row mb-3"  style="margin-top:-10px">
								<div class="col-12">
									Recurring Task  <input type="checkbox" name="is_recurring" value="1" > 
								</div>
							</div>
		                </div>
						<div class="col-md-6">
							<?php $task_type = 'single';
							include('admins-field.php');?>
		                </div>
		            </div>
		            <div class="form-group">
		                <label>Add/edit task description</label>
		                <textarea name="comment" class="add_singletask_comment form-control form-control-sm " style="min-height: 100px;"></textarea>
		            </div>
		            <div class="form-group">
		                <label>Tasks</label>
	                    <div class="todo_tasks">
	                    </div>
	                    <div class="mb-4"><a href="#" class="btnAddTodo btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

	            	<hr>
		            <div class="text-right">
						<a href="#" class="btnCloseTaskForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary btnSaveTask"> Create Task</button>
					</div>

				</form>
			</div>
			<div class="task_type holiday" style="display:none">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Add Availability</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				<form method="post">
				    <input type="hidden" name="wcrm_action" value="save_task">
				    <input type="hidden" name="task_id" value="0" >
				    <input type="hidden" name="task_id" value="0" >
				    <input type="hidden" name="user_id" value="" >
				    <input type="hidden" name="company_id" value="" >
				    <input type="hidden" name="task_type" value="holidays" >
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">

		            <div class="row">
		            	<div class="col-md-6">
							<div class="form-group">
								<label>Subject</label>
								<input type="text" name="subject" class="form-control form-control-sm" value="Hjemmekontor" required>
							</div>
							<div class="row">
								<div class="col-12">
									<input type="checkbox" name="is_recurring" value="1" > Is Recurring
								</div>
							</div>
							<?php include('dates-fields.php');?>


						</div>
		            	<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Availability Type</label>
		                        <select name="service_type_id" class="form-control form-control-sm" required >
		                            <option value="">Select One</option>
		                            <?php 
		                            foreach($services_types as $service_type){ 
		                            	$task_type = get_post_meta($service_type['ID'],'task_type',true);
		                            	echo $task_type;
		                            	if($task_type == 'holidays'){
		                            		?>
			                                <option value="<?php echo gArrayItem($service_type,'ID') ?>"  ><?php echo gArrayItem($service_type,'post_title') ?></option>
		                            		<?php 
		                            	} 
		                            }?>
		                        </select>
		                    </div>
							<?php 
							$task_type = 'recurring';  include('admins-field.php');?>
		                </div>
		            </div>
		            <div class="form-group">
		                <label>Add/edit task description</label>
		                <textarea name="comment" class="form-control form-control-sm " id="createSingleTaskComment" style="min-height: 100px;"></textarea>
		            </div>
		            <div class="form-group">
		                <label>Tasks</label>
	                    <div class="todo_tasks">
	                    </div>
	                    <div class="mb-4"><a href="#" class="btnAddTodo btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

		            <hr>
		            <div class="text-right">
						<a href="#" class="btnCloseTaskForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary btnSaveTask">Create Task</button>
					</div>
				</form>
			</div>
			<div class="task_type add_inspection" style="display:none">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Inspection Service</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				<form method="post">
				    <input type="hidden" name="wcrm_action" value="save_task">
				    <input type="hidden" name="task_id" value="0" >
				    <input type="hidden" name="user_id" value="" >
				    <input type="hidden" name="company_id" value="" >
				    <input type="hidden" name="task_type" value="add_inspection" >
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
				    <div class="row">
				    	<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Search Case</label>
		                        <div class="field-with-icon">
		                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
		                        	<input type="text" name="search2" value="" placeholder="Case #, Company Name, Customer Name" class="form-control form-control-sm txtsearch"  autocomplete="new-password" >

		                        </div>
		                    </div>
		                </div>
		                <div class="col-md-6">
		                	<div class="form-group">
		                		<label>Case #:</label>
		                        <select name="task_num" class="form-control form-control-sm dropdown_task_num" required >
		                        </select>
		                        <div class="task_num_link"></div>
	                        </div>
		                </div>
	                </div>
		            <div class="row">
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label>Customer Email</label>
		                        <input type="text" name="customer_email" value="" class="form-control form-control-sm" readonly   >
		                    </div>
		                </div>
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label class="d-block">Customer Name</label>
		                        <input type="text" name="customer_name" value="" class="form-control form-control-sm d-inline"  style="" readonly  >
		                    </div>
		                </div>
		                <div class="col-md-4">
		                    <div class="form-group field_with_label">
		                        <label>Company Name</label>
		                        <input type="text" name="company_name" value="" class="form-control form-control-sm" readonly  >
		                        <div class="label label-new" ><span class="badge badge-info">New</span></div>
		                        <div class="label label-existed" ><span class="badge badge-success"><i class="fa fa-check"></i></span></div>
		                    </div>
		                </div>
		            </div>
					<div class="row">
						<div class="col-md-3">
	                        <div class="form-group">
	            				<label>Date</label>
		                        <div class="field-with-icon">
		                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date"  class="form-control form-control-sm datepicker" autocomplete="off" type="text" style="width:150px"  >
		                        </div>
		                    </div>
		                </div>
		                <div class="col-md-3">
					        <div class="float-left mr-3 task_end_wrap" style="display:inline;">
	                        	<label>Time</label>
		                        <div class="timepicker2">
		                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
		                        	<select name="start_time_hr" class="form-control form-control-sm" >
		                        		<?php 
		                        		for($i = 0; $i < 24; $i++){
		                        			$hr = ($i < 10) ? '0'.$i : $i;
		                        			echo '<option value="'.$hr.'" ';
		                        			if($hr == 8) echo ' selected ';
		                        			echo ' >';
		                        			echo $hr;
		                        			echo '</option>';
		                        		}
		                        		?>
		                        	</select>
		                        	<span>:</span>
		                        	<select name="start_time_min" class="form-control form-control-sm" >
		                        		<?php 
		                        		for($i = 0; $i < 60; $i++){
		                        			$min = ($i < 10) ? $min = '0'.$i : $i;
		                        			echo '<option value="'.$min.'" >'.$min.'</option>';
		                        		}
		                        		?>
		                        	</select>
		                        </div>
		                    </div>
			            </div>
			            <div class="col-md-6">
	            			<div class="form-group">
		                        <label>Assign To</label>
		                        <select name="admin_id" class="form-control form-control-sm" >
		                            <option value="0">None</option>
		                            <option value="<?php echo $logged_user_id ?>" >You (<?php echo get_user_meta($logged_user_id, 'first_name',true).' '.get_user_meta($logged_user_id, 'last_name',true) ?>)</option>
		                            <?php 
		                            foreach($wcrm_admins as $admin){
		                            	if($logged_user_id != $admin['ID']){
			                                ?>
			                                <option value="<?php echo $admin['ID'] ?>" >
			                                    <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname')  ?>        
			                                </option>
			                                <?php
			                            }
		                            }
		                            ?>
		                        </select>
		                    </div>
		                </div>
		            </div>
		            <div class="form-group">
		                <label>Add/edit task description</label>
		                <textarea name="comment" class="form-control form-control-sm " style="min-height: 100px;"></textarea>
		            </div>
		            <div class="form-group">
		                <label>Tasks</label>
	                    <div class="todo_tasks_default">
                            <?php 
							$service_inspection_default_actions = explode("\n",get_option('wcrm-service_inspection_default_actions'));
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
	                    <div class="todo_tasks">
	                    </div>
	                    <div class="mb-4"><a href="#" class="btnAddTodo btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

		            <hr>
		            <div class="text-right">
						<a href="#" class="btnCloseTaskForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary btnSaveTask">Create Task</button>
					</div>
				</form>
			</div>
			<div class="task_type service_agreement" style="display:none">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Service Agreement</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				
				<form method="post" id="formAddSingleTask">
				    <input type="hidden" name="wcrm_action" value="save_task">
				    <input type="hidden" name="task_id" value="0" >
				    <input type="hidden" name="service_id" value="0" >
				    <input type="hidden" name="user_id" value="" >
				    <input type="hidden" name="company_id" value="" >
				    <input type="hidden" name="task_type" value="service_agreement">
				    <input type="hidden" name="created_from" value="">
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
				    <?php
                    foreach($services_types as $service_type){                     	
                    	if(trim(gArrayItem($service_type,'post_title')) == 'Service Agreement'){
                    		?>
                    		<input type="hidden" name="service_type_id" value="<?php echo gArrayItem($service_type,'ID') ?>">
                    		<?php 
                    	} 
                    }

                    ?>
 
                   <div class="form-group">
	                    <label>Search to Add Customer/Company</label>
                        <div class="field-with-icon">
                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
                        	<input type="text" name="search_SE" value="" placeholder="Email, Company Name" class="form-control form-control-sm txtsearch_SE"  autocomplete="new-password" >
                        </div>
                    </div>
		            <div class="row">
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label>Customer Email</label>
		                        <input type="text" name="customer_email" value="" class="form-control form-control-sm"   >
		                        <div></div>
		                    </div>
		                </div>
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label class="d-block">Company Contact Name</label>
		                        <input type="text" name="customer_name" value="" class="form-control form-control-sm d-inline"    >
		                    </div>
		                </div>
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label>Company Name</label>
		                        <input type="text" name="company_name" value="" class="form-control form-control-sm"   >
		                    </div>
		                </div>
		            </div>
		            <div id="reply_to_fields">
		            	<div class="form-group">
		            		<label>To:</label>
							<div class="email-tags-wrapper form-control" id="toEmailTagsWrapper" data-type="to">
							    <input type="text" class="email-tags-input" placeholder="Add Email" autocomplete="off" style="border: none; outline: none;"/>
							</div>
		            		<input type="hidden" class="form-control form-control-sm email-tags-hidden" name="reply_to" id="reply_to_emails" value="">
		            	</div>
		            	<div class="form-group">
		            		<label>CC:</label>
							<div class="email-tags-wrapper form-control" id="ccEmailTagsWrapper" data-type="cc">
							    <input type="text" class="email-tags-input" placeholder="Add Email" autocomplete="off" style="border: none; outline: none;"/>
							</div>
		            		<input type="hidden" class="form-control form-control-sm email-tags-hidden" name="cc_emails" id="cc_emails" value="">
		            	</div>
		            </div>
		            <div class="row">
		            	<div class="col-md-6">
							<div class="form-group">
								<label>Subject</label>
								<input type="text" name="subject" class="form-control form-control-sm" value="" required>
							</div>
						</div>
						<div class="col-md-6">
							<div id="SE_DateFields" >
								<?php 
								include('dates-fields_SE.php');
								?>
							</div>
							<div class="text-center"><button type="button"  class="btr btn-sm btn-primary btnAddDate_SE"><i class="fa fa-plus"></i> Add Date</button></div>
		                </div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<?php $task_type = 'holidays';include('admins-field.php');?>
		                </div>
		            </div>
		            <div class="form-group">
		                <label>Add/edit task description</label>
		                <textarea name="comment" class="add_singletask_comment form-control form-control-sm " style="min-height: 100px;"></textarea>
		            </div>
		            <div class="form-group">
		                <label>Tasks</label>
	                    <div class="todo_tasks">
	                    </div>
	                    <div class="mb-4"><a href="#" class="btnAddTodo btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

	            	<hr>
		            <div class="text-right">
						<a href="#" class="btnCloseTaskForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary btnSaveTask"> Create Task</button>
					</div>

				</form>
			</div>
			<div class="task_type send_email_wrap" style="display:none">
			</div>
		</div>
	</div>

