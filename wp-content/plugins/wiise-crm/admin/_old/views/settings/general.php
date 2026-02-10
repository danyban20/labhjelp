<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | General Settings ';

?>
<form method="post">
    <input type="hidden" name="action" value="wcrm_save_settings" >
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <h3 class="card-header">Settings</h3>
            </div>
        </div><!-- .col -->
    </div>
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>

