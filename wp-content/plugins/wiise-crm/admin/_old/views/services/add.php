<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Add Service';

$service = [];

?>
<div class="text-right mb-3">
    <a href="<?php echo wcrm_admin_url('services') ?>" class="btn btn-sm btn-secondary">Back to Services</a>
</div>
<h3 class="mb-4">Add Service</h3>
<?php include('form.php'); ?>
