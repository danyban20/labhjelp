<?php 
global $wpdb;

$pg_title   = 'Edit Lead Generator Question';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$leadgen_question   = $this->leadgen_class->get_question(GET_Request('question'));
$leadgen_step       = $this->leadgen_class->get_step(gArrayItem($leadgen_question,'step_id'));
$questions          = $this->leadgen_class->get_questions(gArrayItem($leadgen_question,'step_id'));
//echo print_r_pre($leadgenerator);
?>

<div class="row">
    <div class="col">
        <div class="text-right mb-3">
            <a href="<?php echo wcrm_admin_url('leadgens/edit-step').'?step='.gArrayItem($leadgen_step,'ID') ?>" class="btn btn-sm btn-secondary">Back to Lead Generator Step</a>
        </div>
    </div>
</div>
<?php include('form-leadgen-question.php'); ?>
