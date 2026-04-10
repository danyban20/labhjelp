	                        <div class="form-group date_type_service_agreement" >
	            				<div class="row">
	            					<div class="col-5">
			            				<label>Date</label>
				                        <div class="field-with-icon">
				                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="start_date[]" id="start_date" class="form-control form-control-sm   create_task_datepicker" type="text" style="width:130px"  required autocomplete="off" >
				                        </div>
				                    </div>
				                    <div class="col-2 text-center"><label>&nbsp;</label><div class="text-center mt-2">until</div></div>
				                    <div class="col-5">
	 		                        	<label>&nbsp;</label>
				                        <div class="field-with-icon">
				                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="end_date[]" id="end_date" class="form-control form-control-sm   create_task_datepicker" type="text" style="width:130px"  required autocomplete="off" >
				                        </div>
				                    </div>
					                <div class=" col-12 task_time_wrap" style="display:none">
					                    <div class="mt-2"><label>All day? <input type="checkbox" name="allday_service_agreement" value="1" class="mr-1" ></label></div>
					                    <div class="row">
			            					<div class="col-6">
			            						<div class="task_end_wrap">
						            				<label>Start Time</label>
							                        <div class="timepicker2">
							                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
							                        	<select name="start_time_hr[]" class="form-control form-control-sm" >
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
							                        	<select name="start_time_min[]" class="form-control form-control-sm" >
							                        		<?php 
							                        		for($i = 0; $i < 60; $i++){
							                        			$min = ($i < 10) ? $min = '0'.$i : $i;
							                        			echo '<option value="'.$min.'" >'.$min.'</option>';
							                        		}
							                        		?>
							                        	</select>
									                    <div s style="clear: both;"></div>
							                        </div>
						                       	</div>
						                    </div>
			            					<div class="col-6">
			            						<div class="task_end_wrap">
						                        	<label>End Time</label>
							                        <div class="timepicker2 ">
							                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
							                        	<select name="end_time_hr[]" class="form-control form-control-sm" >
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
							                        	<select name="end_time_min[]" class="form-control form-control-sm" >
							                        		<?php 
							                        		for($i = 0; $i < 60; $i++){
							                        			$min = ($i < 10) ? $min = '0'.$i : $i;
							                        			echo '<option value="'.$min.'" >'.$min.'</option>';
							                        		}
							                        		?>
							                        	</select>
									                    <div s style="clear: both;"></div>
							                        </div>
							                    </div>
						                    </div>
						                </div>
					                </div>
					            </div>
		                    </div>
				            <div class="row date_type_recurring" style="display:none">
				            	<div class="col-12">
						            <div class="form-group date_type_recurring">
								        <div class="float-left mr-4 recurring_task">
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
								        <div class="float-left mr-4 recurring_task">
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
						                        	<img src="<?php echo wcrm_icon('calendar-3.svg') ?>" ><input name="recur_every_dayofyear" class="form-control form-control-sm datepicker" type="text" style="width:150px"   >
						                        </div>
							            	</div>
							            </div>
								    </div>
								    <div style="clear:both"></div>
					            	<div class="mb-3">
					                    <div class="d-inline float-left mr-3">
					                    	<label>All day task?  </label> <input type="checkbox" name="allday" value="1" class="ml-1" >
								            <div class="form-group">
								            	
								            </div>
								        </div>
								        <div class="float-left mr-3 task_end_wrap" style="display:inline;">
				                        	<label>Time Start</label>
					                        <div class="timepicker2">
					                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
					                        	<select name="recur_start_time_hr" class="form-control form-control-sm" >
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
					                        	<select name="recur_start_time_min" class="form-control form-control-sm" >
					                        		<?php 
					                        		for($i = 0; $i < 60; $i++){
					                        			$min = ($i < 10) ? $min = '0'.$i : $i;
					                        			echo '<option value="'.$min.'" >'.$min.'</option>';
					                        		}
					                        		?>
					                        	</select>
					                        </div>
					                    </div>
								        <div class="float-left mr-3 task_end_wrap" style="display:inline;">
				                        	<label>Time End</label>
					                        <div class="timepicker2">
					                        	<img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
					                        	<select name="recur_end_time_hr" class="form-control form-control-sm" >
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
					                        	<select name="recur_end_time_min" class="form-control form-control-sm" >
					                        		<?php 
					                        		for($i = 0; $i < 60; $i++){
					                        			$min = ($i < 10) ? $min = '0'.$i : $i;
					                        			echo '<option value="'.$min.'" >'.$min.'</option>';
					                        		}
					                        		?>
					                        	</select>
					                        </div>
					                    </div>
					                    <div style="clear: both;"></div>
					            	</div>
								</div>
				            </div>
