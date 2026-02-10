<?php 
global $wpdb;

$pg_title   = 'Edit Company';
//wcrm_show_page_title_bar(['pg_title' => $pg_title, 'back_link' => wcrm_admin_url('companies/list'), 'back_txt' => 'Back to Companies']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$company = $this->companies_class->get_company(GET_Request('id'));

if(!$company){
	echo '<div class="alert alert-danger">Company Not Found</div>';
}else{

	$num_customers = wcrm_count_users_by_meta_value('company_id',GET_Request('id'));

	//echo print_r_pre($company);

	?>
	<div class="row">
	    <div class="col-md-8">
	        <h3 class="mb-4">Edit Company</h3>
	    </div>
	    <div class="col-md-4 text-right">
	        <a href="<?php echo wcrm_admin_url('customers').'?company='.$company['ID'] ?>" class="btn btn-sm btn-info mr-2">View Members (<?php echo $num_customers ?>)</a>
	        <a href="<?php echo wcrm_admin_url('companies/list') ?>" class="btn btn-sm btn-secondary">Back to Companies</a>
	   	</div>
	</div>

	<?php include('form.php'); ?>

	<?php
}
