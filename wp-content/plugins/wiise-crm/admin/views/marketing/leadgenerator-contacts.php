<?php
global $wpdb;

$pg_title   = 'Lead Generators';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('marketing/leadgenerators'),'add_txt' =>'Back to Lead Generators']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$leadgenerator_id = GET_Request('leadgenerator');
$pgnum = (GET_Request('page') > 0) ? GET_Request('page') : 1;
$per_page = 50;

$filter = ['per_page' => $per_page, 'pgnum' => $pgnum, 'return_total' => 1,'form_id' => $leadgenerator_id];

$data           = $this->marketing_class->get_leadgenerator_optins($filter);
$optins      = gArrayItem($data,'optins');
$total_optins    = gArrayItem($data,'total_optins');
//echo print_r_pre($optins);

// GET COMPANIES FROM USERS RESULT
$company_ids = [];
for($i = 0; $i < count($optins); $i++){
    $company_id = intval(get_user_meta($optins[$i]['ID'],'company_id',true));

    $optins[$i]['company_id'] = $company_id;
    if($company_id > 0 && !in_array($company_id, $company_ids, true)) array_push($company_ids,$company_id);
}


$companies = [];
if(count($company_ids) > 0){
    $result = $this->companies_class->get_companies(['ids' => $company_ids]);
    $companies = gArrayItem($result,'companies');
}

$is_admin_optin = true;

?>

<form method="post" id="formContacts">
    <input type="hidden" name="leadgenerator_id" value="<?php echo $leadgenerator_id ?>">
<div class="row">
    <div class="col">
      <div class="au-card" style="overflow: auto;">
        <div class="table-responsive table--no-card m-b-30">
                <table class="table table-borderless table-striped table-earning Customers_optin">
                    <thead>
                        <tr>
                            <th style="width:20px">
                                <input name="checkAll" type="checkbox" value="1" >
                            </th>
                            <th class="text-left">Email</th>
                            <th class="text-left">Name</th>
                            <th class="text-left">Phone</th>
                            <th style="width:150px">Created</th>
                            <th style="width:40px">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($optins as $optin){
                            $optin_id = gArrayItem($optin,'ID');
                            $edit_link = wcrm_admin_url('marketing/edit-optin').'?id='.$optin_id;
                            $userdata = json_decode($optin['userdata'],true);
                            if(!is_array($userdata))$userdata = [];
                            $template = get_post_meta($optin_id,'template',true);
                            $template = ucwords(str_replace("-"," ",$template));
                            $num_contacts = intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_contacts FROM wcrm_leadgen_optins WHERE form_id = ".$optin_id,ARRAY_A),"num_contacts"));
                            ?>
                            <tr data-Customer_id="<?php echo $optin_id ?>">
                                <td>
                                    <input type="checkbox" name="optin_id[]" id="optin_<?php echo $optin_id ?>" value="<?php echo $optin_id ?>" >
                                </td>
                                <td><a href="<?php echo $edit_link ?>" ><?php echo $optin['email'] ?></a></td>
                                <td><?php echo  gArrayItem($userdata,'name') ?></td>
                                <td><?php echo  gArrayItem($userdata,'phone') ?></td>
                                <td><?php echo  gArrayItem($optin,'dateadded') ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-bars"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/edit-optin/').'?id='.$optin_id ?>" >Edit</a>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing').'optin-contacts/?optin='.$optin_id ?>" >View Contacts</a>
                                            <a class="dropdown-item btnDeleteCustomer" data-optin_id="<?php echo $optin_id ?>" href="#"  >Delete</a>
                                        </div>
                                    </div>                            
                                </td>
                            </tr>
                            <?php 
                        }
                        ?>
                    </tbody>
                </table>
        </div>
        <div class="row mt-2">
            <div class=" col-md-6">
                <div class="mt-2">
                    <span class="d-inline">with Selected:</span>
                    <select name="wcrm_action" class="form-control form-control-sm d-inline w-auto">
                        <option value="">select action</option>
                        <option value="delete_selected_contacts">Delete Selected</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitFormContacts">Submit</button>
                </div>
            </div>
             <div class="col-md-6  text-right">
                <div class="pagination p-0 m-0">
                    <?php echo renderPagination($total_optins,$per_page,$pgnum); ?>
                </div>
            </div>
        </div>
    </div><!-- .col -->
</div>
</div>
</form>



<?php ob_start() ?>
    <style>
    .Customer_calender{
        border-top:1px solid #024041;
        border-left:1px solid #024041;
        width:100%;
    }
    .Customer_calender th{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;
        text-align: center;
        padding:10px;
        background: #024041;
        color:#fff;
        font-size:10px;
    }
    .Customer_calender .Customer_name{
        text-align: left;
        font-weight: normal;
        width:300px;
        min-width: 300px;
        font-size: 12px;
        background: #fff;
        color:#000;
    }
    .Customer_calender td{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;;
        overflow: hidden;
        width:40px;
    }
    .Customer_calender td > div{
        font-size:12px;
    }
    .Customer_calender td.booked{
        background: #93D050;
    }

    </style>
<?php $head_codes = ob_get_clean(); ?>


<?php ob_start() ?>
    <script type="text/javascript">
        var contact_id;
        $(document).ready(function (){

         $('#btnSubmitFormContacts').on('click',function(e){
            if($('input[name="optin_id[]"]:checked').length > 0){
                action =  $('#formContacts').find('select[name="wcrm_action"]').val();
                if(action == 'delete_selected_contacts'){
                    yes_action  = function(){
                        $('#formContacts').submit();
                    }
                    wcrmConfirm('<p>Delete Selected Contact(s)?</p>','Confirm Action',yes_action);
                }
            }else{
               wcrmAlert('Please select a contact');
            }
            e.preventDefault();
        });


            $('input[name="checkAll"]').click(function (){
                $('input[name="optin_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteCustomer').click(function (e){
                contact_id = $(this).attr('data-optin_id');
                yes_action = function(){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_leadgen_contact&id=' ?>' +contact_id;
                }
                wcrmConfirm('Delete Contact?','Confirm Action',yes_action);
                e.preventDefault();
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
