<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Edit Lead Generator Step';

$leadgen_step   = $this->leadgen_class->get_step(GET_Request('step'));
$leadgenerator  = $this->leadgen_class->get_leadgenerator(gArrayItem($leadgen_step,'leadgen_id'));
//echo print_r_pre($leadgenerator);
?>

 <div class="row">
        <div class="col">
            <div class="text-right mb-3">
                <a href="<?php echo wcrm_admin_url('leadgens/edit').'?id='.gArrayItem($leadgenerator,'ID') ?>" class="btn btn-sm btn-secondary">Back to Lead Generator</a>
            </div>
        </div>
    </div>
    <h3 class="mb-4">Edit Lead Generator Step</h3>
    <?php 
    if(GET_Request('version') == 'old'){
        include('form-leadgen-step-old.php'); 
    }else{
        include('form-leadgen-step.php');     
    }
    
    ?>
</div>
