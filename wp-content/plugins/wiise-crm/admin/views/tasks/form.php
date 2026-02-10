<?php 
/*
global $wcrm_configs;

$service_address   = [];
$firstname      = '';
$lastname       = '';
$service_id        = gArrayItem($service,'ID');
$email          = '';
if($service_id > 0 && gArrayItem($service,'user_id') > 0){
    $user = $this->users_class->get_user($service['user_id']);
    if($user){
        $email      = gArrayItem($user,'user_email');
        $firstname  = gArrayItem($user,'firstname');
        $lastname   = gArrayItem($user,'lastname');
    }
}

if($email == '') $email = POST_Request('email');
if($firstname == '') $firstname = POST_Request('firstname');
if($lastname == '') $lastname = POST_Request('lastname');


$data = $this->services_class->get_services_types();
$services_types = gArrayItem($data,'services_types');

$service_status = gArrayItem($wcrm_configs,'service_status');
if(!is_array($service_status)) $service_status = [];
?>

<div class="card">
    <div class="card-body">

        <form method="post">
            <input type="hidden" name="wcrm_action" value="save_service">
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
                            <?php 
                            foreach($service_status as $status){
                                ?>
                                <option value="<?php echo $status ?>" <?php echo (gArrayItem($service,'status') == $status) ? 'selected' : '' ?> ><?php echo wcrm_get_status_name_text($status) ?></option>
                                <?php
                            }
                            ?>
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
                        <input type="text" name="firstname" value="<?php echo $firstname ?>" class="form-control form-control-sm"  >
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" value="<?php echo $lastname ?>" class="form-control form-control-sm"  >
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Details</label>
                <textarea name="description" class="form-control form-control-sm wysiwyg-input" style="min-height: 300px;"><?php echo stripslashes(gArrayItem($service,'description')) ?></textarea>
            </div>

            <div class="mt-4">
                <button class="btn btn-primary" >Submit</button>
            </div>
       </form>

    </div>
</div>



<?php  ob_start(); ?>


    <script type="text/javascript">
        $(document).ready(function (){
            hash = window.location.hash;

            if(hash != ''){
                $('a[href="'+hash+'"]').trigger('click');
            }
        });

        var isSendingTest = false;
        var isTestingImap = false;
        var isCronRunning = false;
        $(document).ready(function (){


        });
    </script>
<?php $foot_codes .= ob_get_clean(); ?>

*/