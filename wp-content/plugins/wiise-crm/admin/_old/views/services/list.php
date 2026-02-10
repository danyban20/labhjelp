<?php
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Services';


$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];

$data               = $this->services_class->get_services($filter);
$services           = gArrayItem($data,'services');
$total_services     = gArrayItem($data,'total_services');

ob_start();
?>
<style>
    .services_list tr.status-unread{
        font-weight:bold !important
    }
    .services_list tr.status-unread .actions{
        font-weight: normal !important;
    }
</style>
<?php 
$head_codes = ob_get_clean();
?>
<div class="text-right mb-3">                                
    <a href="<?php echo wcrm_admin_url('services/add') ?>" class="btn btn-sm btn-primary">Add New Service</a>
</div>
<div class="au-card" style="overflow: auto;">
    <div class="table-responsive table--no-card m-b-30">
        <table class="table table-borderless table-striped table-earning services_list">
            <thead>
                <tr>
                    <th style="width:20px">
                        <input name="checkAll" type="checkbox" value="1" >
                    </th>
                    <th class="text-left">Email</th>
                    <th class="text-left">Name</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($services as $service){
                    $status     = wcrm_get_status_name_text(gArrayItem($service,'status'));
                    $email      = '';
                    $firstname  = '';
                    $lastname   = '';
                    $user = $this->users_class->get_user(gArrayItem($service,'user_id'));
                    if(gArrayItem($user,'ID') > 0){
                        $email = gArrayItem($user,'user_email');
                        $firstname = gArrayItem($user,'firstname');
                        $lastname = gArrayItem($user,'lastname');
                    }
                    ?>
                    <tr data-service_id="<?php echo $service->ID ?>" class="<?php echo ($service['is_read'] == 1) ? 'status-read' : 'status-unread' ?>" >
                        <td><input type="checkbox" name="service_id[]" id="service_<?php echo $service['ID'] ?>" value="<?php echo $service['ID'] ?>" required></td>
                        <td><a href="<?php echo wcrm_admin_url().'services/details?id='.$service['ID'] ?>" ><?php echo $email ?></a></td>
                        <td><?php echo $firstname.' '.$lastname ?></td>
                        <td><span class="status status-<?php echo $status ?>" ><?php echo $status ?></span></td>
                        <td class="text-right actions">
                            <a href="<?php echo wcrm_admin_url().'services/details?id='.$service['ID'] ?>">Details</a> | 
                            <a href="<?php echo wcrm_admin_url().'services/edit?id='.$service['ID'] ?>">Edit Info</a> | 
                            <a href="<?php echo wcrm_admin_url().'?action=delete_service&service='.$service['ID'] ?>" onclick="return confirm('Delete this service?') ">Delete</a>
                        </td>
                    </tr>
                    <?php 
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


<?php ob_start(); ?>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="service_id[]"]').prop('checked',$(this).is(':checked'));
            });
        });
    </script>

<?php $foot_codes = ob_get_clean() ?>