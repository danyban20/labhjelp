<?php 
if(class_exists('wiiseCRM') && GET_Request('service') > 0){
	global $wiiseCRM;	

	$service = $wiiseCRM->services_class->get_service(GET_Request('service'));

	$inspection_data = json_decode(gArrayItem($service,'inspection_data'),true);
	if(!is_array($inspection_data)) $inspection_data = [];
	$prods = [];
	$activity_id = GET_Request('activity');
	if($activity_id > 0){
		$activity = $wiiseCRM->services_class->get_activity($activity_id);
		$service['activity_data'] = $activity;
	}else{
		$last_activity = $wiiseCRM->services_class->get_last_activity(['service_id' => $service['ID'], 'action' => 'products_requested']);
		if(gArrayItem($last_activity,'ID') > 0){
			$service['activity_data'] = $last_activity;
			$activity_id = gArrayItem($last_activity,'ID');
		}
	}


	?>
	<form method="post">
		<input type="hidden" name="wcrm_action" value="service_products_request_approval">
		<input type="hidden" name="service_id" value="<?php echo GET_Request('service') ?>">
		<input type="hidden" name="activity_id" value="<?php echo $activity_id ?>">

		<div class="wcrm_requested_product_approval">
			<div class="requested_products mb-4">
				<?php echo wcrm_requested_products_table($service) ?>
			</div>
			<ul class="reply_status" style="">
				<li><input type="radio" name="reply_status" value="approved" checked > Approve</li>
				<li><input type="radio" name="reply_status" value="declined" > Decline</li>
			</ul>
			<div class="form-group comments">
				<label>Write your comments below:</label>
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
		.wcrm_requested_product_approval{
			max-width:650px;
			margin:0px auto;
			border:1px solid #ccc;
			border-radius: 5px;
			padding:15px;
			text-align: center;
			background: #fff;
		}
		.wcrm_requested_product_approval .reply_status{
			text-align:left;
			list-style:none;
			padding-left:0;
		}
		.wcrm_requested_product_approval .inspection_date{
			margin-bottom:10px;
		}
		.wcrm_requested_product_approval .requested_products table{
			border-collapse: collapse;
			width:100%;
		}
		.wcrm_requested_product_approval .form-group{
			margin-bottom:15px;
		}
		.wcrm_requested_product_approval .comments label{
			display:block;
		}
		.wcrm_requested_product_approval .comments textarea{
		    display: block;
		    min-height: 100px;
		    border: 1px solid #ccc;
		    width: calc(100% - 22px);
		    padding: 10px;
	    }
		.wcrm_requested_product_approval button{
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