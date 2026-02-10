<?php 
$product_address   = [];
$firstname      = '';
$lastname       = '';
$product_id        = gArrayItem($product,'ID');
$email          = '';
if($product_id > 0){
    $user = get_user_by('ID',gArrayItem($product,'user_id'));
    if($user){
        $email      = $user->user_email;
        $firstname = get_user_meta($user->ID,'first_name',true);
        $lastname = get_user_meta($user->ID,'last_name',true);
    }
}

if($email == '') $email = POST_Request('email');
if($firstname == '') $firstname = POST_Request('firstname');
if($lastname == '') $lastname = POST_Request('lastname');



?>

<div class="card">
    <div class="card-body">

        <form method="post">
            <input type="hidden" name="wcrm_action" value="save_product">
            <input type="hidden" name="product_id" value="<?php echo $product_id ?>" >

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="prod_name" class="form-control form-control-sm" value="<?php echo gArrayItem($product,'post_title') ?>" >
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea id="prod_description" name="prod_description" class="form-control prod_description wysiwyg-input" style="height:150px">
                            <?php echo stripslashes(gArrayItem($product,'post_content')) ?>
                        </textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>SKU/Code</label>
                        <input type="text" name="prod_sku" class="form-control form-control-sm" value="<?php echo gArrayItem($product,'post_name') ?>" >
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control form-control-sm">
                            <option value="pending">Pending</option>
                            <option value="publish" <?php echo (gArrayItem($product,'post_status') == 'publish') ? 'selected' : '' ?> >Active</option>
                        </select>
                    </div>
                </div>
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

        });
    </script>
<?php $foot_codes .= ob_get_clean(); ?>