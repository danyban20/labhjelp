<?php 
global $wpdb;

$pg_title   = 'Add List';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/list'), 'back_txt' => 'Back to Lists']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$list_data = [];

//echo print_r_pre($leadgenerator_data);

?>

<?php include('form-list.php'); ?>

