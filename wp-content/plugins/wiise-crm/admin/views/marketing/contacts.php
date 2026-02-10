<?php
global $wpdb,$footer_codes;


$list_id = GET_Request('list');
$list_ids = GET_Request('lists');

$pgnum = (GET_Request('page') > 0) ? GET_Request('page') : 1;
$per_page = 50;

$filter = ['per_page' => $per_page, 'pgnum' => $pgnum, 'return_total' => 1];

if(GET_Request('audience') > 0){
    $result = $wpdb->get_results("SELECT * FROM wcrm_audience_contacts WHERE audience_id = ".GET_Request('audience'),ARRAY_A);
    $ids = [];
    foreach($result as $row){
        array_push($ids,$row['contact_id']);
    }
    $filter['ids'] = $ids;
}

 
if($list_id > 0) $filter['form_id'] = $list_id;
if(is_array($list_ids))   $filter['list_ids'] = $list_ids;

$data           = $this->marketing_class->get_contacts($filter);
$optins      = gArrayItem($data,'optins');
$total_optins    = gArrayItem($data,'total_optins');

if(is_array($list_ids) && count($list_ids) > 0){
    $pg_title = '';
    foreach($list_ids as $list_id){
        $list = get_post($list_id);
        if($pg_title != '') $pg_title .', ';
        $pg_title .= $list->post_title;

    }
    $pg_title .= ' Contacts';
}elseif($list_id > 0){
    $list = get_post($list_id);
    $pg_title = $list->post_title.' Contacts ';
}

$pg_title   = 'Contacts';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('marketing/lists'),'add_txt' =>'Back to Lists']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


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
    <input type="hidden" name="list_id" value="<?php echo $list_id ?>">
    <div class="row">
        <div class="col">
            <div class="au-card" style="overflow: auto;">
                <div class="table-responsive table--no-card m-b-30">
                        <table class="table-wcrm">
                            <thead>
                                <tr>
                                    <th style="width:20px">
                                        <div><input name="checkAll" type="checkbox" value="1" ></div>
                                    </th>
                                    <th class="text-left"><div>Email</div></th>
                                    <th class="text-left"><div>Name</div></th>
                                    <th class="text-left"><div>Phone</div></th>
                                    <th style="width:150px"><div>Created</div></th>
                                    <th style="width:40px"><div>&nbsp;</div></th>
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
                                    $num_contacts = intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_contacts FROM wcrm_contacts WHERE form_id = ".$optin_id,ARRAY_A),"num_contacts"));
                                    ?>
                                    <tr data-Customer_id="<?php echo $optin_id ?>">
                                        <td>
                                            <input type="checkbox" name="optin_id[]" id="optin_<?php echo $optin_id ?>" value="<?php echo $optin_id ?>" >
                                        </td>
                                        <td><a href="#" data-toggle="modal" data-target="#contactModal<?php echo $optin['ID'] ?>" ><?php echo $optin['email'] ?></a></td>
                                        <td><?php echo  gArrayItem($userdata,'name') ?></td>
                                        <td><?php echo  gArrayItem($userdata,'phone') ?></td>
                                        <td><?php echo  gArrayItem($optin,'dateadded') ?></td>
                                        <td class="text-right actions">
                                            <div class="dropdown">
                                                <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/edit-optin/').'?id='.$optin_id ?>" >Edit</a>
                                                    <a class="dropdown-item btnDeleteContact" data-optin_id="<?php echo $optin_id ?>" href="#"  >Delete</a>
                                                </div>
                                            </div>                            
                                        </td>
                                    </tr>
                                    <?php 
                                   ob_start();
                                    ?>
                                    <div class="modal fade" id="contactModal<?php echo $optin['ID'] ?>" tabindex="-1" aria-labelledby="contactModalLabel<?php echo $optin['ID'] ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <form method="post">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="contactModalLabel<?php echo $optin['ID'] ?>">Contact Details</h5>

                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-2.svg" >
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <?php foreach($userdata as $i => $v){
                                                            if(!in_array($i,['step','wcrm_action','current_step','form_id'],true)){
                                                                ?>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label><?php echo ucwords(str_replace("_"," ",str_replace("-", " ", $i))) ?></label>   
                                                                    </div>
                                                                    <div class="col-md-8"><?php echo $v ?></div>
                                                                </div>
                                                                <?php 
                                                            }
                                                        }
                                                        ?>
                                                   </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <?php
                                    $footer_codes .= ob_get_clean();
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
                                <option value="add_contacts_to_audience">Add Selected to Audience</option>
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
    <div id="selected_audiences"></div>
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

                            <div class="modal fade" id="addContactsToAudience" tabindex="-1" aria-labelledby="addContactsToAudienceLabel" aria-hidden="true">
                                <div class="modal-dialog ">
                                    <form method="post">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="addContactsToAudienceLabel">Add Contacts To Audience</h5>

                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-2.svg" >
                                                </button>
                                            </div>
                                            <div class="modal-body">

                                                <div>
                                                    <input type="text" class="form-control form-control-sm search_audiences" name="search_audiences" value="" placeholder="Search Audience" >
                                                </div>
                                                <form method="post" id="formAddContactsToAudience">
                                                    <input type="hidden" name="wcrm_action" value="add_contacts_to_audienceadd_contacts_to_audience" >
                                                    <div id="audiences_list" class="border p-3">
                                                    <?php
                                                    $filter = ['per_page' => 50, 'pgnum' => $pgnum, 'return_total' => 1];

                                                    if($list_id > 0) $filter['form_id'] = $list_id;
                                                    if(is_array($list_ids))   $filter['list_ids'] = $list_ids;

                                                    $data           = $this->marketing_class->get_audiences($filter);
                                                    $audiences         = gArrayItem($data,'audiences');
                                                    ?>
                                                    <?php foreach($audiences as $audience){
                                                        ?>
                                                        <div>
                                                            <input type="checkbox" name="audience_id[]" value="<?php echo gArrayItem($audience,'ID') ?>" data-audience_name=" <?php echo $audience['post_title'] ?>" >
                                                            <?php echo $audience['post_title'] ?>
                                                        </div>
                                                        <?php
                                                    }
                                                    ?>
                                                    <div>
                                                        <button type="submit" id="btnAddContactsToAudience"  class="btn btn-primary btn-sm">Submit</button>
                                                    </div>
                                                </form>
                                           </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

    <script type="text/javascript">
        var contact_id;
        var audience_names;
        var $formAddContactsToAudience;

        $(document).ready(function (){

            $('#btnAddContactsToAudience').click(function (e){
                $formAddContactsToAudience = $('#formAddContactsToAudience');

                if($('input[name="audience_id[]"]:checked').length > 0){
                    $('#addContactsToAudience').modal('hide');
                    
                    audience_names = '';
                    selected_audiences = '';
                    $('input[name="audience_id[]"]:checked').each(function (){
                        audience_names += '<div>'+ $(this).attr('data-audience_name')+'</div>';
                        selected_audiences += '<input type="hidden" name="audience_id[]" value="'+$(this).val()+'" >';
                    })
                    $('#selected_audiences').html(selected_audiences);

                    yes_action = function(){
                       $('#formContacts').submit();
                    }
                    wcrmConfirm('Do you wish to add contacts to selected Audience(s)'+ audience_names, 'Plese confirm action',yes_action);
                }else{
                    $('#addContactsToAudience').modal('hide');
                    wcrmAlert('Please select a audience',function (){ $('#addContactsToAudience').modal('show'); });

                }
                e.preventDefault();
               
            });


        // Hide the default dropdown menu


        $('.search_audiences').on('keyup',function(){
            val = $(this).val();
            console.log(val)
            if(val.length > 2){
               $.get('<?php echo wcrm_admin_url().'?wcrm_action=autocomplete_audiences' ?>&q='+$('.search_audiences').val(), function (data){
                $('#audiences_list').html(data);
               });
            }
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

         $('#btnSubmitFormContacts').on('click',function(e){
            if($('input[name="optin_id[]"]:checked').length > 0){
                action =  $('#formContacts').find('select[name="wcrm_action"]').val();
                if(action == 'delete_selected_contacts'){
                    yes_action  = function(){
                        $('#formContacts').submit();
                    }
                    wcrmConfirm('<p>Delete Selected Contact(s)?</p>','Confirm Action',yes_action);
                }
                 if(action == 'add_contacts_to_audience'){
                    $('#addContactsToAudience').modal('show');

                 }
           }else{
               wcrmAlert('Please select a contact');
            }
            e.preventDefault();
        });


            $('input[name="checkAll"]').click(function (){
                $('input[name="optin_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteContact').click(function (e){
                contact_id = $(this).attr('data-optin_id');
                yes_action = function(){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_contact&id=' ?>' +contact_id;
                }
                wcrmConfirm('Delete Contact?','Confirm Action',yes_action);
                e.preventDefault();
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
