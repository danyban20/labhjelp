<?php 
global $wpdb;

$pg_title   = 'Edit Generator';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/leadgenerators'), 'back_txt' => 'Back to Generators']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$leadgenerator_id  = GET_Request('id');
$leadgenerator_data = get_post($leadgenerator_id);
$leadgenerator_data = (array) $leadgenerator_data;

//echo print_r_pre($leadgenerator_data);

?>

<?php include('form-leadgenerator.php'); ?>

