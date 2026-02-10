<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Add Lead Generator Step';

$leadgenerator = $this->leadgen_class->get_leadgenerator(GET_Request('leadgen'));
$leadgen_step = [];
//echo print_r_pre($leadgenerator);
?>

<div class="row">
    <div class="col">
        <div class="text-right mb-3">
            <a href="<?php echo wcrm_admin_url('leadgens/edit').'?id='.gArrayItem($leadgenerator,'ID') ?>" class="btn btn-sm btn-secondary">Back to Lead Generator</a>
        </div>
    </div>
</div>
<h3 class="mb-4">Add Lead Generator Step</h3>
<?php include('form-leadgen-step.php'); ?>
