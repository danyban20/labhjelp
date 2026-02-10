<?php 
global $wpdb;

$pg_title   = 'Add Company';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('companies/list'), 'back_txt' => 'Back to Companies']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$company_id = 0;
$company 	= [];

//echo print_r_pre($user_data);

?>

<?php include('form.php'); ?>

