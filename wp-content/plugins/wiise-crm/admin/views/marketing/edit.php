<?php 
global $wpdb;

$pg_title   = 'Edit Admin';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('admins/list'), 'back_txt' => 'Back to Admins']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$user = get_user_by('ID',GET_Request('id'));
$user_data = [];
if($user){
    $user_data = (array) $user->data;
}

//echo print_r_pre($user_data);


?>

<?php include($this->views_path.'/customers/form.php'); ?>

