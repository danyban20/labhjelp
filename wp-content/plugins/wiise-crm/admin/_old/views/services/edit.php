<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Edit Service';

$service = $this->services_class->get_service(GET_Request('id'));

//echo print_r_pre($user_data);

?>

<div class="text-right mb-3">
    <a href="<?php echo wcrm_admin_url('services') ?>" class="btn btn-sm btn-secondary">Back to Services</a>
</div>
<h3 class="mb-4">Edit Service</h3>
<?php include('form.php'); ?>
