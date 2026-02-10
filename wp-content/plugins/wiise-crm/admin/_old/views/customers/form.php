<?php 
$user_address   = [];
$firstname      = '';
$lastname       = '';
$user_id        = gArrayItem($user_data,'ID');
$email          = '';
if($user_id > 0){
    $user_address = json_decode(get_user_meta($user_id,'user_address',true),true);
    if(!is_array($user_address)) $user_address = [];

    $email      = gArrayItem($user_data,'user_email');
    $firstname  = get_user_meta($user_id,'first_name',true);
    $lastname   = get_user_meta($user_id,'last_name',true);
}

if($email == '') $email = POST_Request('email');
if($firstname == '') $firstname = POST_Request('firstname');
if($lastname == '') $lastname = POST_Request('lastname');


?>

<div class="card">
    <div class="card-body">

        <form method="post">
            <input type="hidden" name="action" value="wcrm_save_user">
            <input type="hidden" name="user_id" value="<?php echo $user_id ?>" >

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $email ?>" class="form-control form-control-sm" required >
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" value="<?php echo $firstname ?>" class="form-control form-control-sm" required >
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" value="<?php echo $lastname ?>" class="form-control form-control-sm" required >
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-primary" >Submit</button>
            </div>
       </form>

    </div>
</div>