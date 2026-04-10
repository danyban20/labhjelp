<?php 
$logged_user_id = get_current_user_id();

$user_address   = [];
$firstname      = '';
$lastname       = '';
$user_id        = gArrayItem($user_data,'ID');
$email          = '';
$company_name   = '';
$company_data   = [];
$company_id     = 0;
$user_level     = 'contact';
if($user_id > 0){
    //echo get_user_meta($user_id,'user_address',true);
    $user_address = json_decode(get_user_meta($user_id,'user_address',true),true);
    if(!is_array($user_address)) $user_address = [];

    $email      = gArrayItem($user_data,'user_email');
    $firstname  = get_user_meta($user_id,'first_name',true);
    $lastname   = get_user_meta($user_id,'last_name',true);


    $company_id     = intval(get_user_meta($user_id,'company_id',true));
    $company        = $this->companies_class->get_company($company_id);
    $company_name   = gArrayItem($company,'post_title');
    $company_data   = json_decode(gArrayItem($company,'post_content'),true);
    $company_data['company_id'] = $company_id;
    $company_data['company_name'] = $company_name;
    //echo print_r_pre($company);


    $user_level = get_user_meta($user_id,'wcrm_user_level',true);
    if($user_level == '') $user_level = 'contact';

}

if($email == '')        $email = POST_Request('email');
if($firstname == '')    $firstname = POST_Request('firstname');
if($lastname == '')     $lastname = POST_Request('lastname');

if($email == '' && GET_Request('email') != '') $email = GET_Request('email');
if(GET_Request('name') != ''){
    $name = splitFullName(GET_Request('name'));
    if($firstname == '' && gArrayItem($name,'first_name') != '') $firstname = gArrayItem($name,'first_name');
    if($lastname == '' && gArrayItem($name,'last_name') != '') $lastname = gArrayItem($name,'last_name');
}

$logged_user_level = wcrm_get_logged_user_level();
$user_levels = wcrm_get_config('user_levels');  

iF(!in_array(wcrm_get_logged_user_level(),['superadmin','developer','admin'],true) && $user_id != $logged_user_id){
    echo '<div class="alert alert-danger">You don\'t have access to this page</div>';
}else{

    $icon_bg_color = get_user_meta($user_id,'wcrm_icon_bg_color',true);
    if($icon_bg_color == '') $icon_bg_color = '#ff0000';

    $icon_text_color = get_user_meta($user_id,'icon_text_color',true);
    if($icon_text_color == '') $icon_text_color = '#ffF';

    ?>
<form method="post" id="formCustomer">
    <input type="hidden" name="wcrm_action" value="save_user">
    <input type="hidden" name="user_id" value="<?php echo $user_id ?>" >
    <div class="row">
        <div class="col-md-7 formWrap">
            <div class="card">
                <div class="card-header"><h4>Personal Details</h4></div>
                <div class="card-body">


                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group customlabel">
                                <label>Email</label>
                                <input type="email" name="email" value="<?php echo $email ?>" class="form-control form-control-sm" required >
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-4 ">
                            <div class="form-group customlabel">
                                <label>First Name</label>
                                <input type="text" name="firstname"id="firstname"  value="<?php echo $firstname ?>" class="form-control form-control-sm" placeholder="First Name">
                            </div>
                        </div>
                        <div class="col-md-4">  
                            <div class="form-group customlabel">
                                <label>Last Name</label>
                                <input type="text" name="lastname"id="lastname" value="<?php echo $lastname ?>" class="form-control form-control-sm" placeholder="Last Name">
                            </div>
                        </div>
                        <div class="col-md-4">  
                            <div class="form-group customlabel">
                                <label>Gender</label>
                                <select name="gender" class="form-control form-control-sm">
                                    <option value="male" <?php echo (gArrayItem($user_address,'gender') == 'male') ? 'selected':'' ?> >Male</option>
                                    <option value="female" <?php echo (gArrayItem($user_address,'gender') == 'female') ? 'selected':'' ?> >Female</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-0 customlabel">
                        <label for="address_1">Address 1</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Address 1" name="address_1" id="address_1" placeholder="Address 1" value="<?php echo gArrayItem($user_address,'address_1') ?>"  >
                    </div>

                    <div class="form-group mt-0  customlabel">
                        <label for="address_2">Address 2</label>
                        <input type="text" class="form-control form-control-sm" placeholder="Address 2" name="address_2" id="address_2" placeholder="Address 2" value="<?php echo gArrayItem($user_address,'address_2') ?>" >
                    </div>
                    <div  class="row">
                        <div class="col-md-6">

                            <div class="form-group mt-0 customlabel">
                                <label for="postalCode">Postal Code</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Postal Code" name="postalcode" id="postalcode" placeholder="Postal Code" value="<?php echo gArrayItem($user_address,'postalcode') ?>"   >
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-0 customlabel">
                                <label for="postalCode">City</label>
                                <input type="text" class="form-control form-control-sm" placeholder="City" name="city" id="city" placeholder="City" value="<?php echo gArrayItem($user_address,'city') ?>"  >
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mt-0 customlabel">
                               <label for="postalCode">Country</label>
                                <select class="form-control form-control-sm" placeholder="Country" name="country" id="country"   >
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                             <div class="form-group mt-0 customlabel">
                                <label for="postalCode">State</label>
                                <select class="form-control form-control-sm" placeholder="State" name="state" id="state" placeholder="State"   >
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <?php
                            $phone_number = gArrayItem($user_address,'phone_number');
                            if($phone_number != '') $phone_number = '+'.ltrim($phone_number,'+');
                            ?>
                            <div class="form-group mt-0 customlabel">
                                <label for="postalCode" class="d-block">Phone</label>
                                <input type="text" class="form-control form-control-sm" name="phone_number" id="phone_number" value="<?php echo wcrm_clean_phone_number( $phone_number ) ?>" >
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-md-5 formWrap">
            <div class="card">
                <div class="card-header"><h4>Company</h4></div>
                <div class="card-body">
                    
                    <div class="form-group mt-0  ">
                        <input type="hidden" name="company_id" id="company_id" value="<?php echo $company_id ?>" >
                        <label for="company">Connect Company</label>
                        <div id="searchCompany" <?php echo ($company_id > 0) ? 'style="display:none"' : '' ?> >
                            <div class="field-with-icon" >
                                <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/search-2.svg" >
                                <input type="text" class="form-control form-control-sm company_search" placeholder="Company" name="company" id="company" value="" autocomplete="new-password" >
                            </div>
                        </div>
                        <div id="companyLoading" style="display:none"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" ></div>
                        <div class="mt-2 mb-4" id="addCompany" <?php echo ($company_id > 0) ? 'style="display:none"' : '' ?>  >
                            <div><input type="checkbox" name="create_company" id="create_company" value="1" style="vertical-align: middle;" > <label for="create_company" class="mb-0 ml-1"><b>Create New Company</b></label></div>
                        </div>
                        <div id="addCompanyForm" <?php echo ($company_id == 0) ? 'style="display:none"' : '' ?> class="mt-2" >
                            <div class="form-group customlabel">
                                <label for="organization">Company Name</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Company Name" name="company_name" id="company_name"  value="" >
                            </div>
                            <div class="form-group customlabel">
                                <label for="organization">Contact Email</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Contact Email" name="company_contact_email" id="company_contact_email"  value="" >
                            </div>
                            <div class="form-group mt-0 customlabel">
                                <label for="company_website">Website</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Website" name="company_website" id="company_website"  value=""  >
                            </div>

                            <div class="form-group mt-0 customlabel">
                                <label for="address_1">Address 1</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Address 1" name="company_address_1" id="company_address_1" value=">"  >
                            </div>

                            <div class="form-group mt-0  customlabel">
                                <label for="address_2">Address 2</label>
                                <input type="text" class="form-control form-control-sm" placeholder="Address 2" name="company_address_2" id="company_address_2" value="" >
                            </div>
                            <div  class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-0 customlabel">
                                        <label for="postalCode">Postal Code</label>
                                        <input type="text" class="form-control form-control-sm" placeholder="Postal Code" name="company_postalcode" id="company_postalcode" value=""   >
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mt-0 customlabel">
                                        <label for="postalCode">City</label>
                                        <input type="text" class="form-control form-control-sm" placeholder="City" name="company_city" id="company_city"  value=""  >
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-0 customlabel">
                                       <label for="postalCode">Country</label>
                                        <select class="form-control form-control-sm" placeholder="Country" name="company_country" id="company_country"   >
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                     <div class="form-group mt-0 customlabel">
                                        <label for="postalCode">State</label>
                                        <select class="form-control form-control-sm" placeholder="State" name="company_state" id="company_state"  >
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mt-0 customlabel">
                                        <label for="postalCode" class="d-block">Phone</label>
                                        <input  type="text" class="form-control form-control-sm" name="company_phone" id="company_phone" value="" >
                                    </div>
                                </div>
                            </div>
                            <div id="connectCompany" >
                                <div><input type="checkbox" name="connect_company" id="connect_company" value="1" checked > <label for="connect_company"><b>Connect To this Company</b></label></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h4>Account Settings</h4></div>
                <div class="card-body">

                    <div class="form-group customlabel">
                        <label for="user_label">User Level</label>
                        <?php if($logged_user_level == 'superadmin' || $logged_user_level == 'admin'|| $logged_user_level == 'developer'){ ?>
                        <select class="form-control form-control-sm " placeholder="User Level" name="user_level" id="user_level" >
                            <?php 
                            foreach($user_levels as $level){
                                ?>
                                <option value="<?php echo $level ?>" <?php echo ($level == $user_level) ? 'selected' : '' ?> ><?php echo wcrm_get_status_name_text($level) ?></option>
                                <?php
                            }   
                            ?>
                        </select>
                        <?php }else{ ?>
                            <select class="form-control form-control-sm " placeholder="User Level" name="user_level" id="user_level" >
                                <option value="contact" <?php echo ($user_level == 'contact') ? 'selected' : '' ?> >Contact</option>
                                <option value="premium" <?php echo ($user_level == 'premium') ? 'selected' : '' ?> >Premium</option>
                                <?php if($user_level != 'contact' && $user_level != 'premium'){
                                    ?>
                                    <option value="<?php echo $user_level ?>" selected ><?php echo wcrm_get_status_name_text($user_level) ?></option>
                                    <?php 
                                }
                                ?>
                            </select>
                            <?php                    
                        }
                        ?>
                    </div>

                    <div class="form-group  customlabel" id="userPass"  >
                        <label for="newpassword">New Password</label>
                        <input type="text" class="form-control form-control-sm" placeholder="New Password" name="newpassword" id="password" value="" autocomplete="new-password" >
                    </div>
                    <div class="form-group  customlabel adminOnly" <?php echo ($user_level == 'admin' || $user_level == 'developer') ? '' : 'style="display:none"' ?> >
                        <label for="signature">Signature</label>
                        <textarea class="form-control form-control-sm" placeholder="Signature" name="signature" id="signature" style="height:100%;" ><?php echo get_user_meta($user_id,'wcrm_user_signature',true) ?></textarea>
                    </div>

                    <div class="form-group  customlabel adminOnly" <?php echo ($user_level == 'admin' || $user_level == 'developer') ? '' : 'style="display:none"' ?> >
                        <label for="signature">Icon BG Color</label>
                        <input type="text" name="icon_bg_color" class="form-control colorpicker" value="<?php echo $icon_bg_color ?>" >
                    </div>
                    <div class="form-group  customlabel adminOnly" <?php echo ($user_level == 'admin' || $user_level == 'developer') ? '' : 'style="display:none"' ?> >
                        <label for="signature">Icon Text Color</label>
                        <input type="text" name="icon_text_color" class="form-control colorpicker" value="<?php echo $icon_text_color ?>" >
                    </div>
                    <div class="form-group   adminOnly" <?php echo ($user_level == 'admin' || $user_level == 'developer') ? '' : 'style="display:none"' ?> >
                        <label for="signature">Assignable to Tasks</label>
                        <input type="checkbox" name="task_assignable" class=" " value="1" <?php echo (get_user_meta($user_id,'task_assignable',true) == 1) ? 'checked' : '' ?> >
                    </div>

                    <?php
                    if(intval($user_id) == 0){
                        ?>
                        <div class="form-group  adminOnly" <?php echo ($user_level == 'admin' || $user_level == 'developer') ? '' : 'style="display:none"' ?> >
                            <label for="signature">Send Account Creation Notification</label> 
                            <input type="checkbox" class=""  name="send_admin_notification" id="send_admin_notification" value="1" >
                        </div>
                        <?php
                    } ?>


                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button class="btn btn-primary <?php echo ($user_id > 0) ? 'btn-ready' : '' ?>" id="btnSaveCustomer" >Submit</button> 
    </div>
</form>


<?php ob_start(); ?>
<?php /*
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/css/intlTelInput.css">
*/ ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.css">
<style type="text/css">
   
#connectCompany > div{
    border: 1px solid #027BFF;
    width: auto;
    display: inline-block;
    padding: 5px 20px;
    border-radius: 20px;    
}
#connectCompany > div:hover{
    background-color:#027BFF ;
    color:#fff;
}
#connectCompany > div input{
    vertical-align: middle;
}
#connectCompany > div label{
    margin-bottom: 0;
    cursor: pointer;
}

.btn-ready{
    background-color: #142D46 !important;
}
#btnSaveCustomer{
    position:fixed;
    left:260px;
    bottom:10px;
    z-index: 99999;
}

</style>
<?php $head_codes .= ob_get_clean(); ?>

<?php ob_start(); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.js"></script>
<?php /*
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/js/intlTelInput.min.js"></script>
*/ ?>
<div class="modal fade" id="wcrmUserModal" tabindex="-1" aria-labelledby="wcrmUserModalLabel" aria-hidden="false" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="wcrmUserModalLabel">New customer registered</h5>
                <button type="button" class="close btn-cancel" data-toggle="modal" data-target="#wcrmUserModal"><img src="<?php echo wcrm_icon('x.svg') ?>" ></button>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/12.3.0/js/utils.js"></script>
<script src="<?php echo wcrm_plugins_url()?>/admin/plugins/bootstrap-autocomplete/bootstrap-autocomplete.js"></script>
<script>
    function fillCompanyData(data){
        $('#company_id').val(data.company_id);
        $('#company_name').val(data.company_name);
        $('#company_contact_email').val(data.contact_email);
        $('#company_address_1').val(data.address_1);
        $('#company_address_2').val(data.address_2);
        $('#company_city').val(data.city);
        $('#company_country').val(data.country);
        $('#company_phone').val(data.phone);
        $('#company_website').val(data.website);
        $('#company_postalcode').val(data.postalcode);

        company_state = data.state;

        $('#company_country').trigger('change');

        $('.formWrap').find('.form-control').each(function (){
            wcrm_show_hide_label(this);
        });

    }

    function getStates(country, state_id = 'state'){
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

            $('#'+state_id).html(html);

            if(company_state != '') $('#'+state_id).val(company_state);

        });
    }
    var company_data = <?php echo json_encode($company_data) ?>;
    var is_phone_valid = false;
    var company_state;
    $(document).ready(function (){

            $('.colorpicker').spectrum({
                type: "color",
                showInput: true, // Show input field in the color picker
                preferredFormat: "hex", // Set the color format (e.g., HEX, RGB)
                allowEmpty: true // Allow clearing the input
            });


        $('.company_search').autoComplete({
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=autocomplete_company' ?>'
            },
            noResultsText: ''
        });
        $('.company_search').on('autocomplete.select', function (evt, item) {
            value = 0;
            if(typeof item != 'undefined'){
                value = item.value;
                $('#companyLoading').show();
                $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_company_json&company='+value, function (data){
                    $('#companyLoading').hide();
                    fillCompanyData(data);
                    $('#addCompanyForm').show();
                    $('#connect_company').prop('checked',true);
                    $('#addCompanyForm').find('input[type="text"]').prop('disabled',false);
                    $('#addCompanyForm').find('select').prop('disabled',false);
                });
            }
 
            $('#company_id').val(value);
        });    
        $('.company_search').on('keyup',function (){
            $('#company_id').val(0);
            $('#addCompany').show();
        });


        $('#addCompany').find('input[type="checkbox"]').click(function() {
            if($(this).is(":checked")){
                $('#searchCompany').hide();
                $('#addCompanyForm').show();
                $('#company_id').val(0);
                $('#addCompanyForm').find('input[type="text"]').val('');
                $('#addCompanyForm').find('select').val('');
                $('#connect_company').prop('checked',true);
                $('#addCompanyForm').find('input[type="text"]').prop('disabled',false);
                $('#addCompanyForm').find('select').prop('disabled',false);
            }else{
                <?php if($company_id > 0){ ?>
                    $('#addCompanyForm').show();
                    $('#searchCompany').show();
                    fillCompanyData(company_data);
                <?php }else{ ?>
                    $('#addCompanyForm').hide();
                    $('#searchCompany').show();
                <?php } ?>
            }
        });

        $('#connect_company').click(function (){
            if($(this).is(":checked")){
                $('#addCompanyForm').find('input[type="text"]').prop('disabled',false);
                $('#addCompanyForm').find('select').prop('disabled',false);
            }else{
                $('#addCompanyForm').find('input[type="text"]').prop('disabled',true);
                $('#addCompanyForm').find('select').prop('disabled',true);
                $('#addCompany').show();
                $('#searchCompany').show();
            }
        });
        setTimeout(function (){
            $('#formCustomer').on('input change', ':input', function () {
                // this = the field that changed
                console.log('Changed field:', this.name, $(this).val());

                // example: mark form as dirty
                $('#formCustomer').find('.btn-ready').removeClass('btn-ready');
            }); }, 1000);
        $('#formCustomer').submit(function (e){  
            $('#wcrmUserModal').find('.modal-title').html('Saving...')
            $('#wcrmUserModal').find('.modal-body').html('saving customer...<img src="<?php echo wcrm_plugins_url() ?>admin/images/ajax-loader.gif" >');
            $('#wcrmUserModal').modal('show');
            $.post('<?php echo wcrm_admin_url()?>?is_ajax=1', $('#formCustomer').serialize(),function(data){
                $('#wcrmUserModal').find('.modal-body').html(data.html);
                if(data.success == 1){
                    if(data.user_id > 0){
                        $('#formCustomer').find('input[name="user_id"]').val(data.user_id);
                        history.pushState(null, '', '<?php echo wcrm_admin_url('customers/edit').'?id='?>' + data.user_id);
                    }
                }
                if(data.success == 1 && data.is_new == 1){
                    $('#wcrmUserModal').find('.modal-dialog').addClass('modal-lg');
                }
            });
            e.preventDefault();
        });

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

            $('#company_country').html(html);
            getStates($('#company_country').val(),'company_state');

            $('#company_country').change(function (){
                getStates($('#company_country').val(),'company_state');
            });
            
        });


        $('#user_level').change(function (){

            if($(this).val() == 'admin' || $(this).val() == 'developer'){
                $('.adminOnly').show();
            }else{
                $('.adminOnly').hide();
            }
        });

        <?php 
        if($company_id > 0){
            ?>
            fillCompanyData(company_data);
            <?php
        }
        ?>

        <?php /*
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
        */ ?>

    });
</script>

<?php $foot_codes .= ob_get_clean();
} ?>