<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Service Details';


$service = $this->services_class->get_service(GET_Request('id'));

$service_address   = [];
$customer_firstname      = 'Customer';
$customer_lastname       = '';
$service_id        = gArrayItem($service,'ID');
$customer_email          = '';
if($service_id > 0){
    if(gArrayItem($service,'user_id') > 0){
        $user = $this->users_class->get_user(gArrayItem($service,'user_id'));
        $customer_email = gArrayItem($user,'user_email');
        $customer_firstname = gArrayItem($user,'firstname');
        $customer_lastname = gArrayItem($user,'lastname');
    }
}

if($customer_firstname == '') $customer_firstname = 'Customer';


$data = $this->services_class->get_services_types();
$services_types = gArrayItem($data,'services_types');

$data = $this->services_class->get_activities(['service_id' => $service_id]);
$activities = gArrayItem($data,'activities');

$this->services_class->mark_service_read($service_id);

?>


<div class="text-right mb-3">
    <a href="<?php echo wcrm_admin_url('services/list') ?>" class="btn btn-sm btn-secondary">Back to Services</a>
</div>
<h3 class="mb-4">Service Details</h3>
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Case Details</h4>
                <div class="row">
                    <div class="col-lg-4">ID:</div>
                    <div class="col-lg-8"><?php echo wcrm_get_service_number($service) ?></div>
                </div>
                <div class="row">
                    <div class="col-lg-4">Status:</div>
                    <div class="col-lg-8"><?php echo gArrayItem($service,'status') ?></div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Case Description</h4>
                    <?php echo nl2br(stripslashes(gArrayItem($service,'description'))) ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title">Activity</h3>
                <?php
                if(count($activities) > 0){
                    echo '<div id="activities">';
                    include('activities.php');
                    echo '</div>';
                }else{
                    echo '<div class="alert alert-warning" >No data found.</div>';
                }
                ?>
                <form method="post">
                    <input type="hidden" name="action" value="wcrm_save_service_comment">
                    <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >

                    <div class="form-group">
                        <label>Write Comment:</label>
                        <textarea name="comments" class="form-control form-control-sm" style="min-height: 150px;"></textarea>
                    </div>
                    <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                    <div class="mt-4">
                        <button class="btn btn-primary" >Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-left">
                <h4 class="card-title">Customer Details</h4>
                <div class="row">
                    <div class="col-xl-4">Email:</div>
                    <div class="col-xl-8"><?php echo $customer_email ?></div>
                </div>
                <div class="row">
                    <div class="col-xl-4">Name:</div>
                    <div class="col-xl-8"><?php echo $customer_firstname.' '.$customer_lastname ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php  ob_start(); ?>
<style type="text/css">
    .activity{
        border:1px solid #FD780D;
        border-radius: 5px;
        padding:10px;
        margin-bottom:10px;
    }
    .activity i{
        color:#FD780D;
    }
    .activity .date{
        font-size:12px;
        text-align: right;
        color:#999;
        font-style: italic;
    }
    .activity .action{
        font-weight:bold;
    }
    .activity > .row > .col-1{
        text-align: center;
    }
    .activity > .row > .col-1 i{
        font-size:40px;
    }

    .activity.author-admin{
        border-color:#102972;
    }
    .activity.author-admin i{
        color:#102972;
    }
</style>
<?php $head_codes = ob_get_clean(); ?>


