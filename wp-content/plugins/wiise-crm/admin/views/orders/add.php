<?php 
global $wpdb;

$pg_title   = 'Add Order';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('orders/list'), 'back_txt' => 'Back to Orders']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$order = [];

?>
<?php include('form.php'); ?>
