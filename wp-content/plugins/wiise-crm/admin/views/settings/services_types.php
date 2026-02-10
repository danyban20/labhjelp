<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Services Types Settings ';

$user_data = [];


array_push($services_types,['ID' => 0, 'post_title' => '']);

?>

<h3 class="mb-4">Services Types</h3>

<div class="card">
    <div class="card-body">

        <form method="post">
            <input type="hidden" name="wcrm_action" value="save_services_types">
            <div class="table-responsive table--no-card m-b-30" style="max-width:720px">
                <table class="table table-borderless table-striped table-earning Services_list">
                    <thead>
                        <tr>
                            <th class="text-left">Name</th>
                            <th style="width:100px;"># of Days to Complete</th>
                            <th style="width:150px;">Type</th>
                            <th style="width:100px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($services_types as $service_type){
                            $service_type_id = gArrayItem($service_type,'ID');
                            $completion_duration = 0;
                            $task_type = '';
                            if($service_type_id > 0){
                                $completion_duration = intval(get_post_meta($service_type_id,'completion_duration',true));
                                $task_type = get_post_meta($service_type_id,'task_type',true);

                            }
                            ?>                                                    
                            <tr>
                                <td>
                                    <input type="hidden" name="id[]" value="<?php echo $service_type_id ?>">
                                    <input type="text" name="name[<?php echo $service_type_id ?>]" value="<?php echo gArrayItem($service_type,'post_title') ?>" class="form-control form-control-sm" >
                                </td>
                                <td>
                                    <input type="text" name="duration[<?php echo $service_type_id ?>]" value="<?php echo $completion_duration ?>" class="form-control form-control-sm" >
                                </td>
                                <td>
                                    <select name="task_type[<?php echo $service_type_id ?>]"  class="form-control form-control-sm" >
                                        <option value="task">Task</option>
                                        <option value="holidays" <?php echo ($task_type == 'holidays') ? 'selected' : '' ?>>HomeOffice/Holiday</option>
                                    </select>
                                </td>
                                <td>
                                    <?php if($service_type_id > 0){ ?>
                                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=delete_service_type&id='.$service_type_id ?>" onclick="return confirm('Delete Service Type?')" ><i class="fa fa-trash"></i></a>
                                    <?php }else{ ?>
                                        <em>Add New</em>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php 
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 form-group">
                <label>Default Service Type for services received via email</label>
                <select name="default_service_type" class="form-control form-control-sm" style="max-width: 300px;" >
                    <?php
                    $default_service_type = get_option('wcrm-default_service_type');
                    foreach($services_types as $service_type){
                        $service_type_id = gArrayItem($service_type,'ID');
                        if($service_type_id > 0){
                            ?>                                    
                            <option value="<?php echo $service_type_id ?>" <?php echo ($default_service_type == $service_type_id) ? 'selected' : '' ?> >
                                <?php echo gArrayItem($service_type,'post_title') ?>                                
                            </option>                
                            <?php 
                        }
                    }
                    ?>
                </select>

            </div>
            <div class="mt-4">
                <button class="btn btn-primary" >Submit</button>
            </div>
       </form>

    </div>
</div>
