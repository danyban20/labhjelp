<?php 
$service_address   = [];
$firstname      = '';
$lastname       = '';
$service_id        = gArrayItem($service,'ID');
$email          = '';
if($service_id > 0){
    $user = get_user_by('ID',gArrayItem($service,'user_id'));
    if($user){
        $email      = $user->user_email;
        $firstname = get_user_meta($user->ID,'first_name',true);
        $lastname = get_user_meta($user->ID,'last_name',true);
    }
}

if($email == '') $email = POST_Request('email');
if($firstname == '') $firstname = POST_Request('firstname');
if($lastname == '') $lastname = POST_Request('lastname');


$data = $this->services_class->get_services_types();
$services_types = gArrayItem($data,'services_types');

?>

<div class="card">
    <div class="card-body">

        <form method="post">
            <input type="hidden" name="action" value="wcrm_save_service">
            <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Service Type</label>
                        <select name="service_type" class="form-control form-control-sm">
                            <option value="">Select One</option>
                            <?php foreach($services_types as $service_type){ ?>
                                <option value="<?php echo gArrayItem($service_type,'post_name') ?>" <?php echo gArrayItem($service_type,'post_name') == gArrayItem($service,'service_type') ? 'selected' : '' ?> ><?php echo gArrayItem($service_type,'post_title') ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="pending">Pending</option>
                            <option value="active" <?php echo (gArrayItem($service,'status') == 'active') ? 'selected' : '' ?> >Active</option>
                            <option value="waiting-on-customer" <?php echo (gArrayItem($service,'status') == 'waiting-on-customer') ? 'selected' : '' ?> >Waiting on customer</option>
                            <option value="waiting-on-admin" <?php echo (gArrayItem($service,'status') == 'waiting-on-admin') ? 'selected' : '' ?> >Waiting on Admin</option>
                            <option value="order-added" <?php echo (gArrayItem($service,'status') == 'order-added') ? 'selected' : '' ?> >Order Added</option>
                            <option value="completed" <?php echo (gArrayItem($service,'status') == 'completed') ? 'selected' : '' ?> >Completed</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $email ?>" class="form-control form-control-sm" required >
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" value="<?php echo $firstname ?>" class="form-control form-control-sm" required >
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" value="<?php echo $lastname ?>" class="form-control form-control-sm" required >
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Details</label>
                <textarea name="description" class="form-control form-control-sm" style="min-height: 300px;"><?php echo stripslashes(gArrayItem($service,'description')) ?></textarea>
            </div>

            <div class="mt-4">
                <button class="btn btn-primary" >Submit</button>
            </div>
       </form>

    </div>
</div>