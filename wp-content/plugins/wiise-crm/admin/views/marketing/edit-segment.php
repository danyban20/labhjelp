<?php 
global $wpdb;

$pg_title   = 'Edit Segment';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/segments'), 'back_txt' => 'Back to Segments']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$segment_id  = GET_Request('id');
$segment_data = get_post($segment_id);
$segment_data = (array) $segment_data;

//echo print_r_pre($segment_data);

?>

<?php include('form-segment.php'); ?>

