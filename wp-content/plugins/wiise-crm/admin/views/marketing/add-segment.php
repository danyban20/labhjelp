<?php 
global $wpdb;

$pg_title   = 'Add Lead Generator';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/segments'), 'back_txt' => 'Back to Generators']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$segment_data = [];

//echo print_r_pre($segment_data);

?>

<?php include('form-segment.php'); ?>

