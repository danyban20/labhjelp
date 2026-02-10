<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Services Types Settings ';

$user_data = [];

$data = $this->services_class->get_services_types();
$services_types = gArrayItem($data,'services_types');

array_push($services_types,['ID' => 0, 'post_title' => '']);

?>

<h3 class="mb-4">Services Types</h3>

<div class="card">
    <div class="card-body">

        <form method="post">
            <input type="hidden" name="action" value="wcrm_save_services_types">
            <div class="table-responsive table--no-card m-b-30" style="max-width:720px">
                <table class="table table-borderless table-striped table-earning Services_list">
                    <thead>
                        <tr>
                            <th class="text-left">Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php 
                        foreach($services_types as $service_type){

                            ?>                                                    
                            <tr>
                                <td>
                                    <input type="hidden" name="id[]" value="<?php echo gArrayItem($service_type,'ID') ?>">
                                    <input type="text" name="name[<?php echo gArrayItem($service_type,'ID') ?>]" value="<?php echo gArrayItem($service_type,'post_title') ?>" class="form-control form-control-sm" >
                                </td>
                                <td>
                                    <?php if(gArrayItem($service_type,'ID') > 0){ ?>
                                        <a href="<?php echo wcrm_admin_url().'?action=delete_service_type&id='.gArrayItem($service_type,'ID') ?>" onclick="return confirm('Delete Service Type?')" ><i class="fa fa-trash"></i></a>
                                    <?php }else{ ?>
                                        Add New
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php 
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                <button class="btn btn-primary" >Submit</button>
            </div>
       </form>

    </div>
</div>
