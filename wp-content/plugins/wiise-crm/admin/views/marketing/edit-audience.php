<?php 
global $wpdb;

$pg_title   = 'Edit Audience';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/audiences'), 'back_txt' => 'Back to Audiences']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$audience_id  = GET_Request('id');
$audience_data = get_post($audience_id);
$audience_data = (array) $audience_data;

//echo print_r_pre($audience_data);

?>

<?php include('form-audience.php'); ?>

