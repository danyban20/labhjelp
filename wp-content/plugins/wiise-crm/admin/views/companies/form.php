<?php 
$company_data   = [];
$firstname      = '';
$lastname       = '';
$company_id     = intval(gArrayItem($company,'ID'));
$company_name   = gArrayItem($company,'post_title');

if($company_id > 0){
    $company_data = json_decode(gArrayItem($company,'post_content'),true);
    if(!is_array($company_data)) $company_data = [];

    $company_data['company_id'] = $company_id;
    $company_data['company_name'] = $company_name;

}

if($_POST){
    foreach($_POST as $i => $v){
        $company_data[$i] = $v;
    }
}

?>
<form method="post" id="formCompany">
    <input type="hidden" name="wcrm_action" value="save_company">
    <input type="hidden" name="company_id" value="<?php echo $company_id ?>" >
    <div class="">
        <div class="formWrap">
            <div class="card">
                <div class="card-header"><h4>Company Details</h4></div>
                <div class="card-body">


                        <div class="form-group customlabel">
                            <label for="organization">Company Name</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Company Name" name="company_name" id="company_name"  value="<?php echo gArrayItem($company_data,'ccompany_name') ?>" >
                        </div>
                        <div class="form-group customlabel">
                            <label for="organization">Contact Email</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Contact Email" name="company_contact_email" id="company_contact_email"  value="<?php echo gArrayItem($company_data,'contact_email') ?>" >
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group customlabel">
                                    <label for="organization">Contact First Name</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Contact First Name" name="company_contact_firstname" id="company_contact_email"  value="<?php echo gArrayItem($company_data,'contact_firstname') ?>" >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group customlabel">
                                    <label for="organization">Contact Last Name</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Contact Last Name" name="company_contact_lastname" id="company_contact_email"  value="<?php echo gArrayItem($company_data,'contact_lastname') ?>" >
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-0 customlabel">
                            <label for="company_website">Website</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Website" name="company_website" id="company_website"  value="<?php echo gArrayItem($company_data,'website') ?>"  >
                        </div>

                        <div class="form-group mt-0 customlabel">
                            <label for="address_1">Address 1</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Address 1" name="company_address_1" id="company_address_1" value="<?php echo gArrayItem($company_data,'address_1') ?>"  >
                        </div>

                        <div class="form-group mt-0  customlabel">
                            <label for="address_2">Address 2</label>
                            <input type="text" class="form-control form-control-sm" placeholder="Address 2" name="company_address_2" id="company_address_2" value="<?php echo gArrayItem($company_data,'address_2') ?>" >
                        </div>
                        <div  class="row">
                            <div class="col-md-6">
                                <div class="form-group mt-0 customlabel">
                                    <label for="postalCode">City</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="City" name="company_city" id="company_city"  value="<?php echo gArrayItem($company_data,'city') ?>"  >
                                </div>                             
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-0 customlabel">
                                   <label for="postalCode">Country</label>
                                    <select class="form-control form-control-sm" placeholder="Country" name="company_country" id="company_country"   >
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                 <div class="form-group mt-0 customlabel">
                                    <label for="postalCode">State</label>
                                    <select class="form-control form-control-sm" placeholder="State" name="company_state" id="company_state"  >
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">

                                <div class="form-group mt-0 customlabel">
                                    <label for="postalCode">Postal Code</label>
                                    <input type="text" class="form-control form-control-sm" placeholder="Postal Code" name="company_postalcode" id="company_postalcode" value="<?php echo gArrayItem($company_data,'postalcode') ?>"   >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mt-0 customlabel">
                                    <label for="postalCode" class="d-block">Phone</label>
                                    <input  type="text" class="form-control form-control-sm" name="company_phone" id="company_phone" value="<?php echo gArrayItem($company_data,'phone') ?>" >
                                </div>
                            </div>
                        </div>
    
                        <div class="mt-4">
                        <button class="btn btn-primary" >Submit</button>
                    </div>
                </div>
            </div>

    </div>

</form>


<?php ob_start(); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/css/intlTelInput.css">
<?php $head_codes .= ob_get_clean(); ?>

<?php ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/js/intlTelInput.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/12.3.0/js/utils.js"></script>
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

    function getStates(country){
        $.get("<?php echo wcrm_admin_url().'?wcrm_action=get_states' ?>&country="+country, function (data){
            html = '<option value="">State</option>';
            for(i = 0; i < data.length; i++){
                selected = '';
                if("<?php echo gArrayItem($company_data,'state') ?>" == ''){ 
                }else{
                    if(data[i].name == "<?php echo gArrayItem($company_data,'state') ?>" || data[i].state_code == "<?php echo gArrayItem($company_data,'state') ?>" ) selected = 'selected';
                }
                html += '<option value="'+data[i].state_code+'" '+selected+' >'+data[i].name+'</option>';
            }

            $('#company_state').html(html);

        });
    }
    var is_phone_valid = false;
    var company_data = <?php echo json_encode($company_data) ?>;
    $(document).ready(function (){
        $.get("<?php echo wcrm_admin_url().'?wcrm_action=get_countries' ?>", function (data){

            //console.log(data);
            html = '<option value="">Country</option>';
            for(i = 0; i < data.length; i++){
                selected = '';
                if("<?php echo gArrayItem($company_data,'country') ?>" == ''){ 
                    if(data[i].code == 'NO') selected = 'selected';
                }else{
                    if(data[i].code == "<?php echo gArrayItem($company_data,'country') ?>") selected = 'selected';
                }
                html += '<option value="'+data[i].code+'" '+selected+' >'+data[i].name+'</option>';
            }

            $('#company_country').html(html);
            getStates($('#company_country').val());

            $('#company_country').change(function (){
                getStates($('#company_country').val());
            });

            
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

<?php $foot_codes .= ob_get_clean(); ?>