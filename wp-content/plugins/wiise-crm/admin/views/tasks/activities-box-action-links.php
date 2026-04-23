<?php


$action = gArrayItem($activity_2,'action');

$show_edit = false;
if($action == 'updated_service_type'){
}elseif($action == 'updated_status'){
}elseif($action == 'updated_assignee'){
}elseif($action == 'updated_schedule_date'){
}elseif($action == 'updated_date_to_complete'){
}elseif($action == 'updated_date_received'){
}elseif($action == 'updated_subject'){
}elseif($action == 'updated_task_description'){
}elseif($action == 'admin_comment'){
    $show_edit = true;
}


?>                

<?php 
if(gArrayItem($activity_2,'action') == 'products_requested'){
    ?>
    <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#createOrder" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo gArrayItem($activity_2,'parent_id') ?>" >Create Order</a>
    <?php
}
?>
<hr class="mb-1 mt-1">
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#addInspection" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo gArrayItem($activity_2,'parent_id') ?>" >Add Inspection</a>
<?php if($show_edit){ ?>
<a class="dropdown-item"  href="#" data-toggle="modal" data-target="#editActivity<?php echo $activity_2['ID'] ?>" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo gArrayItem($activity_2,'parent_id') ?>" >Edit</a>
<?php } ?>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#suggestInspection" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo gArrayItem($activity_2,'parent_id') ?>" >Suggest Inspection</a>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#uploadReport" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo gArrayItem($activity_2,'parent_id') ?>" >Upload Report</a>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#addProducts" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo gArrayItem($activity_2,'parent_id') ?>" >Add Products</a>
<hr class="mb-1 mt-1">
<?php if(gArrayItem($activity_2,'is_activity') == 1){ ?>
    <a class="dropdown-item btnDeleteActivity" data-id="<?php echo $activity_2['ID'] ?>" href="#"  >Delete Activity</a>
<?php }  ?>

