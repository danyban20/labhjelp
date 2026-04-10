<?php 
$logged_user = wp_get_current_user();
$loggeed_user_email = $logged_user->user_email;
$loggeed_user_firstname = get_user_meta($logged_user_id, 'first_name',true);
$loggeed_user_lasstname = get_user_meta($logged_user_id, 'last_name',true);

$your_initials = wcrm_get_admin_initials($logged_user_id);
?>

            <?php 
            if(get_user_meta($logged_user_id,'task_assignable',true) == 1){
                ?>
                <label class="dropdown-item" href="#" for="admin_dropdown_<?php echo $logged_user_id ?>">
                    <input type="checkbox" name="admin_ids[]" value="<?php echo $logged_user_id ?>" id="admin_dropdown_<?php echo $logged_user_id ?>" class="add_<?php echo $task_type ?>_task_admin_id"  data-initials="<?php echo $your_initials ?>" checked >
                    <span class="admin-initials admin-initials-<?php echo $logged_user_id ?>"><?php echo $your_initials ?></span> <?php echo 'You ('.$loggeed_user_email.')' ?>
                </label>
                <?php 
            }
            foreach($wcrm_admins as $admin){
                $firstname = gArrayItem($admin,'firstname');
                $lastname = gArrayItem($admin,'lastname');
                if($logged_user_id != $admin['ID']){
                    if(get_user_meta($admin['ID'],'task_assignable',true) == 1){
                    $admin_initials = wcrm_get_admin_initials($admin['ID']);
                        ?>
                        <label class="dropdown-item" href="#" for="admin_dropdown_<?php echo $admin['ID'] ?>">
                            <input type="checkbox" name="admin_ids[]" value="<?php echo $admin['ID'] ?>" id="admin_dropdown_<?php echo $admin['ID'] ?>" class="add_<?php echo $task_type ?>_task_admin_id"  data-initials="<?php echo $admin_initials ?>">
                            <span class="admin-initials admin-initials-<?php echo $admin['ID'] ?>"><?php echo $admin_initials ?></span> <?php echo $firstname .' '.$lastname.'('.gArrayItem($admin,'user_email').')' ?>
                        </label>
                        <?php
                    }
                }
            }
            ?>
