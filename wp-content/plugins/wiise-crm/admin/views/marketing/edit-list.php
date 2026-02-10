<?php 
global $wpdb;

$pg_title   = 'Edit List';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/lists'), 'back_txt' => 'Back to Lists']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$list_id  = GET_Request('id');
$list_data = get_post($list_id);
$list_data = (array) $list_data;

//echo print_r_pre($list_data);

?>

<?php include('form-list.php'); ?>

