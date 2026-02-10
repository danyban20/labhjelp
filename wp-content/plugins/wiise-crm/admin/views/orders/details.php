<?php 
global $wpdb;
$pg_title   = 'Order  #'.wcrm_get_order_number($order);
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('orders/list'), 'back_txt' => 'Back to Orders']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$meta_title = wrcm_get_app_admin_name().' | Add Order';

$order_id = GET_Request('id');
$order = $this->orders_class->get_order($order_id);

if(gArrayItem($order,'ID') > 0){
    $service_id = get_post_meta($order['ID'],'service_id',true);
    $service = $this->services_class->get_service($service_id)

    ?>
    <?php include('form.php'); ?>

    <?php 
}else{

}


global $head_codes;
ob_start();
?>
<style type="text/css">
    .orderForm .form-control:disabled{
        background-color:#fafafa;
    }
</style>
<?php
$head_codes .= ob_get_clean();

global $foot_codes;
ob_start();
?>
<script type="text/javascript">
    $(document).ready(function (){
        $('.orderForm').find('.form-control').prop('disabled',true);
    });
</script>
<?php
$foot_codes .= ob_get_clean();