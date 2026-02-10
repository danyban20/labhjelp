<?php 
global $wpdb;

$pg_title   = 'Edit Campaign  Template';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('marketing/campaign_templates'), 'back_txt' => 'Back to Campaign Templates']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$campaign_template_id  = GET_Request('id');
$campaign_template_data = get_post($campaign_template_id);
$campaign_template_data = (array) $campaign_template_data;

//echo print_r_pre($campaign_template_data);

?>

<?php include('form-campaign_template.php'); ?>

