<?php 
global $wpdb;

$pg_title   = 'Add Product';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('products/list'), 'back_txt' => 'Back to Products']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$product = [];

?>
<?php include('form.php'); ?>
