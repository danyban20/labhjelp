<?php 
global $wpdb;

$pg_title   = 'Add Lead Generator Question';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$leadgen    = $this->leadgen_class->get_step(GET_Request('leadgen'));
$leadgen_question   = [];
//echo print_r_pre($leadgenerator);
?>

<div class="row">
    <div class="col">
        <div class="text-right mb-3">
            <a href="<?php echo wcrm_admin_url('leadgens/edit').'?id='.gArrayItem($leadgen_step,'ID') ?>" class="btn btn-sm btn-secondary">Back to Lead Generator</a>
        </div>
    </div>
</div>
<?php include('form-leadgen-question.php'); ?>
