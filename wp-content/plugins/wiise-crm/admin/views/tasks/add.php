<?php 
global $wpdb;

$pg_title   = 'Add Service';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('services/list'), 'back_txt' => 'Back to Services']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$service = [];

?>
<?php include('form.php'); ?>
