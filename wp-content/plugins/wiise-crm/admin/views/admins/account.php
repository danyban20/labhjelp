<?php
global $wpdb;

$pg_title   = 'Your Account';
wcrm_show_page_title_bar(['pg_title' => $pg_title]);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$user = get_user_by('ID',get_current_user_id());
$user_data = [];
if($user){
    $user_data = (array) $user->data;
}

//echo $this->views_path.'customers/form.php';
include($this->views_path.'customers/form.php');

?>

