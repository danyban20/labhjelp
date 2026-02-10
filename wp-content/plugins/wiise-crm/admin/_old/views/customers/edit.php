<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Edit Customer';

$user = get_user_by('ID',GET_Request('id'));
$user_data = [];
if($user){
    $user_data = (array) $user->data;
}

//echo print_r_pre($user_data);

?>

<div class="row">
    <div class="col">
        <div class="text-right mb-3">
            <a href="<?php echo wcrm_admin_url('customers') ?>" class="btn btn-sm btn-secondary">Back to Customers</a>
        </div>
    </div>
</div>
<h3 class="mb-4">Edit Customer</h3>
<?php include('form.php'); ?>

