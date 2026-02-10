<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#addInspection" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo $activity_2['parent_id'] ?>" >Add Inspection</a>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#suggestInspection" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo $activity_2['parent_id'] ?>" >Suggest Inspection</a>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#uploadReport" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo $activity_2['parent_id'] ?>" >Upload Report</a>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#addProducts" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo $activity_2['parent_id'] ?>" >Add Products</a>
<?php 
if(gArrayItem($activity_2,'action') == 'products_requested'){
    ?>
    <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#createOrder" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo $activity_2['parent_id'] ?>" >Create Order</a>
    <?php
}
?>
<hr class="mb-1 mt-1">
<a class="dropdown-item btnDeleteActivity" data-id="<?php echo $activity_2['ID'] ?>" href="#"  >Delete</a>
<a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#completeService" data-activity_id="<?php echo $activity_2['ID'] ?>" data-activity_parent_id="<?php echo $activity_2['parent_id'] ?>" >Complete Service Case</a>
