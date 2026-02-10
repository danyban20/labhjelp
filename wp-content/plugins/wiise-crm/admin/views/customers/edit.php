<?php 
global $wpdb;

$pg_title   = 'Edit Customer';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('customers/list'), 'back_txt' => 'Back to Customers']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$user_data = $this->users_class->get_user(GET_Request('id'));

//echo print_r_pre($user_data);

?>

<?php include('form.php'); ?>

