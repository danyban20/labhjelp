<?php
global $wpdb;

$pg_title   = 'Lead Generators';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('marketing/add-leadgenerator'),'add_txt' =>'Add New Lead Generator']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];



$data           = $this->marketing_class->get_leadgenerators($filter);
$leadgenerators      = gArrayItem($data,'leadgenerators');
$total_leadgenerators    = gArrayItem($data,'total_leadgenerators');

// GET COMPANIES FROM USERS RESULT
$company_ids = [];
for($i = 0; $i < count($leadgenerators); $i++){
    $company_id = intval(get_user_meta($leadgenerators[$i]['ID'],'company_id',true));

    $leadgenerators[$i]['company_id'] = $company_id;
    if($company_id > 0 && !in_array($company_id, $company_ids, true)) array_push($company_ids,$company_id);
}


$companies = [];
if(count($company_ids) > 0){
    $result = $this->companies_class->get_companies(['ids' => $company_ids]);
    $companies = gArrayItem($result,'companies');
}

$is_admin_leadgenerator = true;

?>

<div class="row">
    <div class="col">
      <div class="au-card" style="overflow: auto;">
        <div class="table-responsive table--no-card m-b-30">
            <table class="table table-borderless table-striped table-earning Customers_leadgenerator">
                <thead>
                    <tr>
                        <th style="width:20px">
                            <input name="checkAll" type="checkbox" value="1" >
                        </th>
                        <th class="text-left">ID</th>
                        <th class="text-left">Name</th>
                        <th class="text-left">Template</th>
                        <th class="text-left">SignUps</th>
                        <th style="width:150px">Created</th>
                        <th style="width:40px">&nbsp;</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($leadgenerators as $leadgenerator){
                        $leadgenerator_id    = $leadgenerator['ID'];
                        $edit_link = wcrm_admin_url('marketing/edit-leadgenerator').'?id='.$leadgenerator_id;
                        $template = get_post_meta($leadgenerator_id,'template',true);
                        $template = ucwords(str_replace("-"," ",$template));
                        $num_contacts = intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_contacts FROM wcrm_leadgen_optins WHERE form_id = ".$leadgenerator_id,ARRAY_A),"num_contacts"));
                        ?>
                        <tr data-Customer_id="<?php echo $leadgenerator_id ?>">
                            <td>
                                <input type="checkbox" name="leadgenerator_id[]" id="leadgenerator_<?php echo $leadgenerator_id ?>" value="<?php echo $leadgenerator_id ?>" required>
                            </td>
                            <td><a href="<?php echo $edit_link ?>" ><?php echo $leadgenerator_id ?></a></td>
                            <td><a href="<?php echo $edit_link ?>" ><?php echo $leadgenerator['post_title'] ?></a></td>
                            <td><?php echo $template ?></td>
                            <td><a href="<?php echo wcrm_admin_url('marketing/leadgenerator-contacts').'?leadgenerator='.$leadgenerator_id ?>" ><?php echo $num_contacts ?></a></td>
                            <td><?php echo  gArrayItem($leadgenerator,'post_date') ?></td>
                            <td class="text-right actions">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-bars"></i></button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/edit-leadgenerator/').'?id='.$leadgenerator_id ?>" >Edit</a>
                                        <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/leadgenerator-contacts').'?leadgenerator='.$leadgenerator_id ?>" >View Contacts</a>
                                        <a class="dropdown-item btnDeleteCustomer" data-leadgenerator_id="<?php echo $leadgenerator_id ?>" href="#"  >Delete</a>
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
      </div>
    </div><!-- .col -->
</div>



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
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="leadgenerator_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteCustomer').click(function (e){
                if(confirm('Delete Admin?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_admin&id=' ?>' + $(this).attr('data-leadgenerator_id');
                }
                e.preventDefault();
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
