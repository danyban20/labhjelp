<?php 
global $wpdb;

$pg_title   = 'Add Lead Generator';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('leadgens/list'), 'back_txt' => 'Back to Lead Generators']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$leadgenerator = $this->leadgen_class->get_leadgenerator(GET_Request('id'));
//echo print_r_pre($leadgenerator);
?>

<?php include('form-leadgen.php'); ?>
