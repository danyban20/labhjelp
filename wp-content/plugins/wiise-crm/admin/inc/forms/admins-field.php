<?php 
$logged_user = wp_get_current_user();
$loggeed_user_email = $logged_user->user_email;
$loggeed_user_firstname = get_user_meta($logged_user_id, 'first_name',true);
$loggeed_user_lasstname = get_user_meta($logged_user_id, 'last_name',true);
?>

<div class="form-group">
    <label>Assign To</label>
    <select name="admin_id" class="form-control form-control-sm" >
        <option value="0">None</option>
        <option value="<?php echo $logged_user_id ?>" >You (<?php echo $loggeed_user_firstname.' '.$loggeed_user_lasstname.'-'.$loggeed_user_email ?>)</option>
        <?php 
        foreach($wcrm_admins as $admin){
        	if($logged_user_id != $admin['ID']){
                ?>
                <option value="<?php echo $admin['ID'] ?>"  >
                    <?php  echo gArrayItem($admin,'firstname').' '.gArrayItem($admin,'lastname') .'('.gArrayItem($admin,'user_email').')'  ?>        
                </option>
                <?php
            }
        }
        ?>
    </select>
    <div class="is_private mt-2">
    	<input type="checkbox" name="is_private" value="1"> Private Task?
    </div>
</div>
