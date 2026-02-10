<?php 
global $wpdb;

$pg_title   = 'Edit Product';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('products/list'), 'back_txt' => 'Back to Products']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$product_id = GET_Request('id');
$product = $this->products_class->get_product($product_id);

?>
<?php include('form.php'); ?>
