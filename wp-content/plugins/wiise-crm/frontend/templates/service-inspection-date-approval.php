<?php 
if(class_exists('wiiseCRM') && GET_Request('service') > 0){
	global $wiiseCRM;	

	$service = $wiiseCRM->services_class->get_service(GET_Request('service'));

	$inspection_data = $wiiseCRM->services_class->get_inspection_data($service);
	if(!is_array($inspection_data)) $inspection_data = [];
	$dates = [];
	foreach($inspection_data as $data){
		if(gArrayItem($data,'status') == 'pending-approval'){
			$activity_id = GET_Request('activity');
			if($activity_id > 0){
				if($activity_id == gArrayItem($data,'activity_id')) array_push($dates,gArrayItem($data,'date'));
			}else{
				array_push($dates,gArrayItem($data,'date'));
			}
		}
	}

	?>
	<form method="post">
		<input type="hidden" name="wcrm_action" value="service_inspection_date_approval">
		<input type="hidden" name="service_id" value="<?php echo GET_Request('service') ?>">
		<input type="hidden" name="activity_id" value="<?php echo GET_Request('activity') ?>">

		<div class="wcrm_inspection_date_approval">
			<div class="inspection_date">
				Inspection Date(s): 
				<?php 
				foreach($dates as $date){
					?>
					<div>
						<?php echo $date ?> &nbsp;
						<select name="date[<?php echo strtotime($date) ?>]" class="form-control form-control-sm" >
							<option value="approve">Approve</option>
							<option value="decline">Decline</option>
						</select>
					<?php
				}
				?>
			</div>
			<div class="form-group comments">
				<label>Comments:</label>
				<textarea name="comments" class="form-control form-control-sm"></textarea>
			</div>
			<button class="btn btn-primary" >Submit</button>
		</div>
	</form>
	<?php 
	ob_start();
	global $wcrm_head_codes;
	?>
	<style type="text/css">
		.wcrm_inspection_date_approval{
			max-width:650px;
			margin:0px auto;
			border:1px solid #ccc;
			border-radius: 5px;
			padding:15px;
			text-align: center;
			background: #fff;
		}
		.wcrm_inspection_date_approval .inspection_date{
			margin-bottom:10px;
		}
		.wcrm_inspection_date_approval .radios{
			text-align: center;
		}
		.wcrm_inspection_date_approval .radios span{
			display:inline-block;
			margin: 0px 15px;
		}
		.wcrm_inspection_date_approval .form-group{
			margin-bottom:15px;
		}
		.wcrm_inspection_date_approval .comments label{
			display:block;
		}
		.wcrm_inspection_date_approval .comments textarea{
		    display: block;
		    min-height: 100px;
		    border: 1px solid #ccc;
		    width: calc(100% - 22px);
		    padding: 10px;
	    }
		.wcrm_inspection_date_approval button{
			background:#00c132;
			padding:10px 20px;
			border:1px solid #00c132;
			border-radius: 5px;
			color:#fff;
		}
	</style>
	<?php
	$wcrm_head_codes .= ob_get_clean();

}