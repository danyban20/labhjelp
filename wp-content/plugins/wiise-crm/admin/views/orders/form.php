<?php 
$user_address   = [];
$firstname      = '';
$lastname       = '';
$user_id        = gArrayItem($service,'user_id');
$email          = '';
if($user_id > 0){
    $user  = get_user_by('ID',$user_id);
    $user_data = $user->data;
    $user_address = json_decode(get_user_meta($user_id,'user_address',true),true);
    if(!is_array($user_address)) $user_address = [];

    $email      = $user_data->user_email;
    $firstname  = get_user_meta($user_id,'first_name',true);
    $lastname   = get_user_meta($user_id,'last_name',true);
}

if($email == '') $email = POST_Request('email');
if($firstname == '') $firstname = POST_Request('firstname');
if($lastname == '') $lastname = POST_Request('lastname');

?>

<form method="post" class="orderForm">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <h4 class="card-header">Order Information</h4>
                <div class="card-body">
                    <input type="hidden" name="wcrm_action" value="save_user">
                    <input type="hidden" name="user_id" value="<?php echo $user_id ?>" >
                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-4"><label>Service #</label></div>
                                <div class="col-8"><a href="<?php echo wcrm_admin_url('service/details').'?id='.$service_id ?>" target="_blank" > <?php echo wcrm_get_service_number($service) ?></a></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-4"><label>Status</label></div>
                                <div class="col-8">
                                    <div class="badge status-box status-<?php echo $order['post_status'] ?>" ><?php echo wcrm_get_status_name_text($order['post_status']) ?></div>                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                    $meta = get_post_meta($order_id,'products',true);
                    $products = json_decode($meta,true);
                    if(!is_array($products)) $products = [];

                    ?>
                    <h4 class="mt-4 mb-2">Products</h4>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            foreach($products as $prod){
                                ?>
                                <tr>
                                    <td><?php echo gArrayItem($prod,'prodName') ?></td>
                                    <th><?php echo gArrayItem($prod,'prodQty') ?></th>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4 formWrap">
            <div class="card">
                <h4 class="card-header">User Information</h4>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4"><label>Email</label></div>
                        <div class="col-8">
                           <?php 
                           echo $email;
                           ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><label>Name</label></div>
                        <div class="col-8">
                           <?php 
                           echo gArrayItem($user_address,'prefix').' '.$firstname.' '.$lastname.' '. gArrayItem($user_address,'suffix');
                           ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><label>Company/Title</label></div>
                        <div class="col-8">
                           <?php 
                           echo gArrayItem($user_address,'company_name').'/'.gArrayItem($user_address,'title');
                           ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><label>Address</label></div>
                        <div class="col-8">
                           <?php 
                           echo (gArrayItem($user_address,'address_1') != '') ? gArrayItem($user_address,'address_1').',<br>' : '';
                           echo (gArrayItem($user_address,'address_2') != '') ? gArrayItem($user_address,'address_2').',<br>' : '';
                           echo (gArrayItem($user_address,'city') != '') ? gArrayItem($user_address,'city').', ' : '';
                           echo (gArrayItem($user_address,'state') != '') ? gArrayItem($user_address,'state').', ' : '';
                           echo (gArrayItem($user_address,'postalcode') != '') ? gArrayItem($user_address,'postalcode').', ' : '';
                           echo (gArrayItem($user_address,'country') != '') ? gArrayItem($user_address,'country').', ' : '';
                           ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><label>Website</label></div>
                        <div class="col-8">
                           <?php 
                           echo gArrayItem($user_address,'website');
                           ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4"><label>Phone</label></div>
                        <div class="col-8">
                           <?php 
                           echo gArrayItem($user_address,'phone_number');
                           ?>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php /*
    <div class="mt-4">
        <button class="btn btn-primary" >Submit</button>
    </div>
    */ ?>
</form>

<?php ob_start(); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/css/intlTelInput.css">
<?php $head_codes .= ob_get_clean(); ?>

<?php ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/js/intlTelInput.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/12.3.0/js/utils.js"></script>
<script>
    function getStates(country){
        $.get("<?php echo wcrm_admin_url().'?wcrm_action=get_states' ?>&country="+country, function (data){
            html = '<option value="">State</option>';
            for(i = 0; i < data.length; i++){
                selected = '';
                if("<?php echo gArrayItem($user_address,'state') ?>" == ''){ 
                }else{
                    if(data[i].name == "<?php echo gArrayItem($user_address,'state') ?>" || data[i].state_code == "<?php echo gArrayItem($user_address,'state') ?>" ) selected = 'selected';
                }
                html += '<option value="'+data[i].state_code+'" '+selected+' >'+data[i].name+'</option>';
            }

            $('#state').html(html);

        });
    }
    var is_phone_valid = false;
    $(document).ready(function (){
        $.get("<?php echo wcrm_admin_url().'?wcrm_action=get_countries' ?>", function (data){

            //console.log(data);
            html = '<option value="">Country</option>';
            for(i = 0; i < data.length; i++){
                selected = '';
                if("<?php echo gArrayItem($user_address,'country') ?>" == ''){ 
                    if(data[i].code == 'NO') selected = 'selected';
                }else{
                    if(data[i].code == "<?php echo gArrayItem($user_address,'country') ?>") selected = 'selected';
                }
                html += '<option value="'+data[i].code+'" '+selected+' >'+data[i].name+'</option>';
            }

            $('#country').html(html);
            getStates($('#country').val());

            $('#country').change(function (){
                getStates($('#country').val());
            });

            
        });

        $('#web_url').on('blur',function (){
            val = $(this).val();
            val = val.replaceAll('https://www.','');
            val = val.replaceAll('https://','');
            val = val.replaceAll('http://www.','');
            val = val.replaceAll('http://','');

            $(this).val(val);
        });


        var phoneInput = document.querySelector("#phone");

        var iti =  window.intlTelInput(phoneInput, {
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/js/utils.js",
        });

        var handleChange = function() {
            phone = iti.getNumber(intlTelInputUtils.numberFormat.E164);
            phone = phone.replaceAll(' ','');
            phone = phone.replaceAll('-','');
            $('#phone_number').val(phone);
            if(iti.isValidNumber()){
                is_phone_valid = true;                
                $('#phone').css('outline','unset');
            }else{
                $('#phone').css('outline','1px solid #ff0000');
            }
        };

        // listen to "keyup", but also "change" to update when the user selects a country
        phoneInput.addEventListener('change', handleChange);
        phoneInput.addEventListener('keyup', handleChange);

        handleChange();

    });
</script>

<?php $foot_codes .= ob_get_clean(); ?>