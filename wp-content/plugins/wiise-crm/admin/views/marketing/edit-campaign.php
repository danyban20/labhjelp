<?php 
global $wpdb;

$pg_title   = 'Edit Campaign';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/campaigns'), 'back_txt' => 'Back to Campaigns']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$campaign_id  = GET_Request('id');
$campaign_data = get_post($campaign_id);
$campaign_data = (array) $campaign_data;

//echo print_r_pre($campaign_data);

?>

<?php include('form-campaign.php'); ?>

