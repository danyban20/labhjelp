<style type="text/css">
	.dayofmonth-picker .flatpickr-months{
	}
</style>
	<div class="modal-content">
		<div class="modal-header">
			<h5 class="modal-title" id="addEventModalLabel">Add New Event</h5>
			<button type="button" class="close btnCloseEventForm"><img src="<?php echo wcrm_icon('x.svg') ?>" ></button>
		</div>
		<div class="modal-body">
			<div class="step1">
				<div class="mb-4 text-center"><h5>Select Type</h5></div>
				<div class="row">
					<dic class="col-4 text-center">
						<a href="#" class="btnSetEventType" data-event_type="single">
							<img src="<?php echo wcrm_icon('create-task-single.png') ?>" ><br>Single Service Task
						</a>
					</dic>
					<dic class="col-4 text-center">
						<a href="#" class="btnSetEventType" data-event_type="recurring">
							<img src="<?php echo wcrm_icon('create-task-recurring.png') ?>" ><br>Recurring Service Task
						</a>
					</dic>
					<dic class="col-4 text-center">
						<a href="#" class="btnSetEventType" data-event_type="add_inspection">
							<img src="<?php echo wcrm_icon('create-task-add_inspection.png') ?>" ><br>Add inspection Service Case
						</a>
					</dic>
				</div>
			</div>
			<div class="event_type single" style="display:none">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Single Service Task</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				
				<form method="post">
				    <input type="hidden" name="wcrm_action" value="save_event">
				    <input type="hidden" name="event_id" value="0" >
				    <input type="hidden" name="service_id" value="0" >
				    <input type="hidden" name="user_id" value="" >
				    <input type="hidden" name="company_id" value="" >
				    <input type="hidden" name="event_type" value="single">
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
                    <div class="form-group">
	                    <label>Search to Add Customer/Company</label>
                        <div class="field-with-icon">
                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
                        	<input type="text" name="search" value="" placeholder="Email, Company Name, Customer Name" class="form-control form-control-sm txtsearch" required autocomplete="new-password" >
                        </div>
                    </div>
		            <div class="row">
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Customer Name</label>
		                        <input type="text" name="customer_name" value="" class="form-control form-control-sm" readonly  >
		                    </div>
		                </div>
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Company Name</label>
		                        <input type="text" name="company_name" value="" class="form-control form-control-sm" readonly  >
		                    </div>
		                </div>
		            </div>
		            <div class="row">
		            	<div class="col-md-6">
							<div class="form-group">
								<label>Subject</label>
								<input type="text" name="subject" class="form-control form-control-sm" value="">
							</div>
						</div>
						<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Service Type</label>
		                        <select name="service_type" class="form-control form-control-sm" required >
		                            <option value="">Select One</option>
		                            <?php foreach($services_types as $service_type){ ?>
		                                <option value="<?php echo gArrayItem($service_type,'post_name') ?>"  ><?php echo gArrayItem($service_type,'post_title') ?></option>
		                            <?php } ?>
		                        </select>
		                    </div>
		                </div>
					</div>
					<div class="row">
						<div class="col-md-6">
	                        <div class="form-group">
	            				<label>Date</label>
		                        <div class="field-with-icon">
		                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date" class="form-control form-control-sm datepicker" type="text" style="width:150px"  >
		                        </div>
		                    </div>
			            	<div class="mb-3">
			                    <div class="d-inline float-left mr-3">
			                    	<label>All day event?</label>
						            <div class="form-group">
						            	<input type="checkbox" name="allday_event" value="1" class="mr-2" ><span>Yes</span> 
						            </div>
						        </div>
						        <div class="float-left mr-3 event_end_wrap" style="display:inline;">
		                        	<label>Time Start</label>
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
						        <div class="float-left mr-3 event_end_wrap" style="display:inline;">
		                        	<label>Time End</label>
			                        <div class="timepicker2">
			                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
			                        	<select name="end_time_hr" class="form-control form-control-sm" >
			                        		<?php 
			                        		for($i = 0; $i < 24; $i++){
			                        			$hr = ($i < 10) ? '0'.$i : $i;
			                        			echo '<option value="'.$hr.'" ';
			                        			if($hr == 16) echo ' selected ';
			                        			echo ' >';
			                        			echo $hr;
			                        			echo '</option>';
			                        		}
			                        		?>
			                        	</select>
			                        	<span>:</span>
			                        	<select name="end_time_min" class="form-control form-control-sm" >
			                        		<?php 
			                        		for($i = 0; $i < 60; $i++){
			                        			$min = ($i < 10) ? $min = '0'.$i : $i;
			                        			echo '<option value="'.$min.'" >'.$min.'</option>';
			                        		}
			                        		?>
			                        	</select>
			                        </div>
			                    </div>
			                    <div s style="clear: both;"></div>
			            	</div>
			            </div>
			            <div class="col-md-6">
	            			<div class="form-group">
		                        <label>Assign To</label>
		                        <select name="admin_id" class="form-control form-control-sm" >
		                            <option value="0">None</option>
		                            <option value="<?php echo $logged_user_id ?>" >You</option>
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
		                <label>Write Comment</label>
		                <textarea name="comment" class="form-control form-control-sm " style="min-height: 100px;"></textarea>
		            </div>
		            <div class="form-group">
		                <label>Tasks</label>
	                    <div class="todo_tasks">
	                    </div>
	                    <div class="mb-4"><a href="#" class="btnAddTask btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

	            	<hr>
		            <div class="text-right">
						<a href="#" class="btnCloseEventForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary">Save Task</button>
					</div>

				</form>
			</div>
			<div class="event_type recurring" style="display:none">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Recurring Service Task</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				<form method="post">
				    <input type="hidden" name="wcrm_action" value="save_event">
				    <input type="hidden" name="event_id" value="0" >
				    <input type="hidden" name="service_id" value="0" >
				    <input type="hidden" name="user_id" value="" >
				    <input type="hidden" name="company_id" value="" >
				    <input type="hidden" name="event_type" value="recurring" >
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
                    <div class="form-group">
                        <label>Search to Add Customer/Company</label>
                        <div class="field-with-icon">
                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
                        	<input type="text" name="search" value="" placeholder="Email, Company Name, Customer Name" class="form-control form-control-sm txtsearch" required autocomplete="new-password" >
                        </div>
                    </div>
		            <div class="row">
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Customer Name</label>
		                        <input type="text" name="customer_name" value="" class="form-control form-control-sm" readonly  >
		                    </div>
		                </div>
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Company Name</label>
		                        <input type="text" name="company_name" value="" class="form-control form-control-sm" readonly >
		                    </div>
		                </div>
		            </div>

		            <div class="row">
		            	<div class="col-md-6">
							<div class="form-group">
								<label>Subject</label>
								<input type="text" name="subject" class="form-control form-control-sm" value="">
							</div>
						</div>
		            	<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Service Type</label>
		                        <select name="service_type" class="form-control form-control-sm" required >
		                            <option value="">Select One</option>
		                            <?php foreach($services_types as $service_type){ ?>
		                                <option value="<?php echo gArrayItem($service_type,'post_name') ?>"  ><?php echo gArrayItem($service_type,'post_title') ?></option>
		                            <?php } ?>
		                        </select>
		                    </div>
		                </div>
		            </div>
		            <div class="row">
		            	<div class="col-md-6">
				            <div class="form-group">
						        <div class="float-left mr-4 recurring_event">
					            	<div class="form-group">
					            		<label>Recur Every</label>
					            		<select name="recur_every" class="form-control form-control-sm w-auto">
					            			<option value="every_day">Every Day</option>
					            			<option value="every_week">Every Week</option>
					            			<option value="every_month">Every Month</option>
					            			<option value="every_year">Every Year</option>
					            		</select>
					            	</div>
					            </div>
						        <div class="float-left mr-4 recurring_event">
					            	<div class="form-group recur_every_week" style="display:none">
					            		<label>Every</label>
					            		<select name="recur_every_dayofweek" class="form-control form-control-sm w-auto">
					            			<option value="0">Sunday</option>
					            			<option value="1">Monday</option>
					            			<option value="2">Tuesday</option>
					            			<option value="3">Wednesday</option>
					            			<option value="4">Thursday</option>
					            			<option value="5">Friday</option>
					            			<option value="6">Saturday</option>
					            		</select>
					            	</div>
					            	<div class="form-group recur_every_month" style="display:none">
					            		<label>Every</label>
					            		<?php /*
				                        <input name="recur_every_dateofyear" class="form-control form-control-sm dayofmonthpicker" type="text"  >
				                        */ ?>
				                        <div>
						            		<select name="recur_every_month1" class="form-control form-control-sm w-auto d-inline mr-2">
						            			<option value="1st">1st</option>
						            			<option value="2nd">2nd</option>
						            			<option value="3rd">3rd</option>
						            			<option value="4th">4th</option>
						            		</select>
						            		<select name="recur_every_month2" class="form-control form-control-sm w-auto d-inline">
						            			<option value="Sunday">Sunday</option>
						            			<option value="Monday">Monday</option>
						            			<option value="Tuesday">Tuesday</option>
						            			<option value="Wednesday">Wednesday</option>
						            			<option value="Thursday">Thursday</option>
						            			<option value="Friday">Friday</option>
						            			<option value="Saturday">Saturday</option>
						            		</select>
					            		</div>
					            	</div>
					            	<div class="form-group recur_every_year" style="display:none">
					            		<label>Every</label>
				                        <div class="field-with-icon">
				                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="recur_every_dayofyear" class="form-control form-control-sm datepicker" type="text" style="width:150px"  >
				                        </div>
					            	</div>
					            </div>
						    </div>
						    <div style="clear:both"></div>
			            	<div class="mb-3">
			                    <div class="d-inline float-left mr-3">
			                    	<label>All day event?</label>
						            <div class="form-group">
						            	<input type="checkbox" name="allday_event" value="1" class="mr-2" ><span>Yes</span> 
						            </div>
						        </div>
						        <div class="float-left mr-3 event_end_wrap" style="display:inline;">
		                        	<label>Time Start</label>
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
						        <div class="float-left mr-3 event_end_wrap" style="display:inline;">
		                        	<label>Time End</label>
			                        <div class="timepicker2">
			                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
			                        	<select name="end_time_hr" class="form-control form-control-sm" >
			                        		<?php 
			                        		for($i = 0; $i < 24; $i++){
			                        			$hr = ($i < 10) ? '0'.$i : $i;
			                        			echo '<option value="'.$hr.'" ';
			                        			if($hr == 16) echo ' selected ';
			                        			echo ' >';
			                        			echo $hr;
			                        			echo '</option>';
			                        		}
			                        		?>
			                        	</select>
			                        	<span>:</span>
			                        	<select name="end_time_min" class="form-control form-control-sm" >
			                        		<?php 
			                        		for($i = 0; $i < 60; $i++){
			                        			$min = ($i < 10) ? $min = '0'.$i : $i;
			                        			echo '<option value="'.$min.'" >'.$min.'</option>';
			                        		}
			                        		?>
			                        	</select>
			                        </div>
			                    </div>
			                    <div s style="clear: both;"></div>
			            	</div>
						</div>
						<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Assign To</label>
		                        <select name="admin_id" class="form-control form-control-sm" >
		                            <option value="0">None</option>
		                            <option value="<?php echo $logged_user_id ?>" >You</option>
		                            <?php 
		                            foreach($wcrm_admins as $admin){
		                            	if($logged_user_id != $admin['ID']){
			                                ?>
			                                <option value="<?php echo $admin['ID'] ?>"  >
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
		                <label>Write Comment</label>
		                <textarea name="comment" class="form-control form-control-sm " style="min-height: 100px;"></textarea>
		            </div>
		            <div class="form-group">
		                <label>Tasks</label>
	                    <div class="todo_tasks">
	                    </div>
	                    <div class="mb-4"><a href="#" class="btnAddTask btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

		            <hr>
		            <div class="text-right">
						<a href="#" class="btnCloseEventForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary">Save Task</button>
					</div>
				</form>
			</div>
			<div class="event_type add_inspection" style="display:none">
            	<div class="row">
                    <div class="col-8"><h3 class="mb-4">Inspection Service Task</h3></div>
                    <div class="col-4 text-right"><a href="#" class="btnBack" ><i class="fa fa-angle-left"></i> Back</a></div>
                </div>
				<form method="post">
				    <input type="hidden" name="wcrm_action" value="save_event">
				    <input type="hidden" name="event_id" value="0" >
				    <input type="hidden" name="user_id" value="" >
				    <input type="hidden" name="company_id" value="" >
				    <input type="hidden" name="event_type" value="add_inspection" >
				    <input type="hidden" name="service_type" value="service-inspection" >
				    <input type="hidden" name="return_url" value="<?php echo curPageURL() ?>">
				    <div class="row">
				    	<div class="col-md-6">
		                    <div class="form-group">
		                        <label>Search Service Case</label>
		                        <div class="field-with-icon">
		                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
		                        	<input type="text" name="search2" value="" placeholder="Service Case, Company Name, Customer Name" class="form-control form-control-sm txtsearch" required autocomplete="new-password" >

		                        </div>
		                    </div>
		                </div>
		                <div class="col-md-6">
		                	<div class="form-group">
		                		<label>Service Case ID:</label>
		                        <select name="service_id" class="form-control form-control-sm dropdown_service_case_id" required >
		                        </select>
		                        <div class="service_id_link"></div>
	                        </div>
		                </div>
	                </div>
		            <div class="row">
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Customer Name</label>
		                        <input type="text" name="customer_name" value="" class="form-control form-control-sm" readonly  >
		                    </div>
		                </div>
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Company Name</label>
		                        <input type="text" name="company_name" value="" class="form-control form-control-sm" readonly  >
		                    </div>
		                </div>
		            </div>
					<div class="row">
						<div class="col-md-3">
	                        <div class="form-group">
	            				<label>Date</label>
		                        <div class="field-with-icon">
		                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date" class="form-control form-control-sm datepicker" type="text" style="width:150px"  >
		                        </div>
		                    </div>
		                </div>
		                <div class="col-md-3">
					        <div class="float-left mr-3 event_end_wrap" style="display:inline;">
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
		                            <option value="<?php echo $logged_user_id ?>" >You</option>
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
		                <label>Write Comment</label>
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
	                    <div class="mb-4"><a href="#" class="btnAddTask btn-plain-orange">&plus;  Add Checklist</a></div>
	                </div>

		            <hr>
		            <div class="text-right">
						<a href="#" class="btnCloseEventForm" >Cancel</a>
						<button type="submit" class="btn btn-sm btn-primary">Save Task</button>
					</div>
				</form>
			</div>
		</div>
	</div>

