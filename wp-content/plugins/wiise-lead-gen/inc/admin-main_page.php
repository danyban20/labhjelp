<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script style="text/javascript" src="https://kit.fontawesome.com/48ccd199be.js"></script>

<div class="wrap">
<h1 class="wp-heading-inline">Wiise Lead Generator</h1>
<?php

showSuccessMsg();

global $wpdb;

$modals = '';
$per_page 	= 30;
$cur_page 	= (GET_Request('pgnum') > 0) ? GET_Request('pgnum') : 1;
$offset		= ($cur_page - 1) * $per_page;

$sortby = GET_Request('sortby');
if($sortby == '') $sortby = 'post_date';

$sort = GET_Request('sort');
if($sort == '') $sort = 'DESC';

$url = get_option('url').'/wp-admin/admin.php?';

foreach($_GET as $i => $v){
	if($i != 'sortby' && $i != 'sort'){
		$url .= $i.'='.$v;
	}
}

if($sort == 'ASC') $url .= '&sort=DESC';
else $url .= '&sort=ASC';

$post_type = self::POST_TYPE_ENTRY;


$where = " post_title != '' AND  post_type = '".self::POST_TYPE_ENTRY."' AND ( post_status = 'pending' OR post_status = 'publish') ";

$trow = $wpdb->get_row("SELECT COUNT(*) as total_rows FROM $wpdb->posts WHERE ".$where);
$total_rows = $trow->total_rows;
$sql = "SELECT * FROM $wpdb->posts WHERE ".$where." ORDER BY ".$sortby." ".$sort."  LIMIT ".$per_page." OFFSET ".$offset;
$entries = $wpdb->get_results($sql);


if(count($entries) == 0) echo '<div class="	"><p>No Wiise Lead Generator Found.</p></div>';
else{



	
	?>
	<table class="wiise_lead_gen_tbl">
	<tr>
		<th style="width:250px">Type</th>
		<th style="width:150px">Email</th>
		<th style="width:150px">Name</th>
		<th style="width:150px">IP</th>
		<th style="width:200px">Registered</th>
		<th style="width:150px">Status</th>
		<th style="width:80px">Action</th>
	</tr>
	<?php	
	foreach($entries as $entry){

		$user 			= json_decode(get_post_meta($entry->ID,'user',true),true);
		$service_data 	= json_decode(get_post_meta($entry->ID,'service_data',true),true);
		$email 			= gArrayItem($user,'email');
		$firstname 		= gArrayItem($user,'firstname');
		$lastname 		= gArrayItem($user,'lastname');
		$ip_address 	= get_post_meta($entry->ID,'ip_address',true);
		
		$status = $entry->post_status;
		if($status == 'publish') $status = 'submitted';

		?>
		<tr class=" <?php echo $class ?> ">
			<td><a href="#" data-toggle="modal" data-target="#modal<?php echo $entry->ID?>" ><?php echo $entry->post_title ?></a></td>
			<td><?php echo $email ?></td>
			<td><?php echo $firstname.' '.$lastname ?></td>
			<td><?php echo $ip_address ?></td>
			<td><?php echo $entry->post_date ?></td>
			<td><?php echo $status ?></td>
			<td class="text-right">
				<a href="<?php echo get_admin_url() ?>?action=wiiseleadgen-delete&id=<?php echo $entry->ID ?>" class="" onclick="return confirm('Delete this Entry?')" ><i class="fa fa-trash"></i></a>
				<a href="<?php echo get_admin_url() ?>?action=wiiseleadgen-send_confirmation_email&id=<?php echo $entry->ID ?>" class="" onclick="return confirm('Resend confirmation email to user?')" ><i class="fa fa-envelope"></i></a>
				<a href="<?php echo get_admin_url() ?>?action=wiiseleadgen-send_notification_email&id=<?php echo $entry->ID ?>" class="" onclick="return confirm('Resend notification email to admin?')" ><i class="far fa-envelope"></i></a>
			</td>
		</tr>
		<?php

		ob_start();
		?>
		<div class="modal modalWiiseLeadGen" id="modal<?php echo $entry->ID ?>" tabindex="-1" role="dialog">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Wiise Lead Generator Entry</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<div class="modal-body">

						<?php 
						$service_type = $entry->post_title;
						$wiiseLeadGen_id = $entry->ID;
						include(plugin_dir_path(__FILE__)	.'popup-step5.php');
						?>
					</div>

				</div>
			</div>
		</div>
		<?php 
		$modals .= ob_get_clean();
	
	}
	
	?>
	</table>
	<br />
	<?php 
	$p = new pagination;
	$p->Items($total_rows);
	$p->limit($per_page);
	$p->target($_SERVER['REQUEST_URI']);
	$p->currentPage($cur_page);
	$p->changeClass('dtimer_pagination');
	$p->nextLabel('');
	$p->prevLabel('');
	$p->parameterName('pgnum');
	$p->show();				
	?>
	<?php
}
?>
</div>

<?php 

echo $modals;