<?php 
global $wpdb;

$pg_title   = 'Edit Order';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('orders/list'), 'back_txt' => 'Back to Orders']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$order_id = GET_Request('id');
$order = $this->orders_class->get_order($order_id);

if(gArrayItem($order,'ID') > 0){

?>
<?php include('form.php'); ?>

<?php 
}else{

}
?>
