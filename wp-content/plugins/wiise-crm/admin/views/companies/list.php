<?php
global $wpdb;

$sortby = (GET_Request('sortby') != '')? GET_Request('sortby') : 'name';
$sortpos = (GET_Request('sortpos') != '')? GET_Request('sortpos') : 'asc';

$pg_title   = 'Companies';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('companies/add'), 'add_txt' => 'Add new Company']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];

$filter['sortby'] = $sortby;
$filter['sortpos'] = $sortpos;

if(GET_Request('srch')) $filter['srch'] = GET_Request('srch');


$data           = $this->companies_class->get_companies($filter);
$companies      = gArrayItem($data,'companies');
$total_companies    = gArrayItem($data,'total_companies');

//echo print_r_pre($companies);
$company_class  = new wcrmCOmpanies;
$data = $company_class->get_company_types();
$company_types = gArrayItem($data,'company_types');

?>

<div class="row">
    <div class="col">
        <form method="get">
            <input type="hidden" name="page" value="<?php echo $pgname ?>">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <input type="text" name="srch" value="<?php echo GET_Request('srch') ?>" class="form-control form-control-sm d-inline " placeholder="Search" style="width:calc(100% - 100px)" >
                        <button class="btn btn-secondary btn-sm" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="table-responsive table--no-card m-b-30">
            <table class="table-wcrm">
                <thead>
                    <tr>
                        <th style="width:20px">
                            <div><input name="checkAll" type="checkbox" value="1" ></div>
                        </th>
                        <th class="text-left">
                            <div>
                                <?php
                                if($sortby == 'name'){
                                    if($sortpos == 'asc'){
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('companies').'?sortby=name&sortpos=desc&srch='.GET_Request('srch')?>" class="text-danger" >Name <i class="fa fa-sort-asc"></i></a>
                                        <?php 
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('companies').'?sortby=name&sortpos=desc&srch='.GET_Request('srch')?>" class="text-danger" >Name <i class="fa fa-sort-desc"></i></a>
                                        <?php 
                                    }
                                }else{
                                    ?>
                                    <a href="<?php echo wcrm_admin_url('companies').'?sortby=name&sortpos=asc&srch='.GET_Request('srch')?>" >Name <i class="fa fa-sort-asc"></i></a>
                                    <?php 

                                }
                                ?>
                            </div>
                        </th>
                        <th class="text-left"><div>Contact</div></th>
                        <th class="text-left"><div>Company Type</div></th>
                        <th class="text-left"><div>Tasks</div></th>
                        <th  class="text-center">
                            <div class="text-center" style="width:100px">
                                <?php
                                if($sortby == 'num_users'){
                                    if($sortpos == 'asc'){
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('companies').'?sortby=num_users&sortpos=desc&srch='.GET_Request('srch')?>" class="text-danger" >Users <i class="fa fa-sort-asc"></i></a>
                                        <?php 
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('companies').'?sortby=num_users&sortpos=asc&srch='.GET_Request('srch')?>" class="text-danger" >Users <i class="fa fa-sort-desc"></i></a>
                                        <?php 
                                    }
                                }else{
                                    ?>
                                    <a href="<?php echo wcrm_admin_url('companies').'?sortby=num_users&sortpos=desc&srch='.GET_Request('srch')?>" >users <i class="fa fa-sort-asc"></i></a>
                                    <?php 

                                }
                                ?>
                            </div>
                        </th>
                        <th style="width:150px"><div>Status</div></th>
                        <th style="width:150px">
                            <div>
                                <?php
                                if($sortby == 'registered'){
                                    if($sortpos == 'asc'){
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('companies').'?sortby=registered&sortpos=desc&srch='.GET_Request('srch')?>" class="text-danger" >Registered <i class="fa fa-sort-asc"></i></a>
                                        <?php 
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('companies').'?sortby=registered&sortpos=asc&srch='.GET_Request('srch')?>" class="text-danger" >Registered <i class="fa fa-sort-desc"></i></a>
                                        <?php 
                                    }
                                }else{
                                    ?>
                                    <a href="<?php echo wcrm_admin_url('companies').'?sortby=registered&sortpos=desc&srch='.GET_Request('srch')?>" >Registered <i class="fa fa-sort-asc"></i></a>
                                    <?php 

                                }
                                ?>
                            </div>
                        </th>
                        <th style="width:40px"><div>&nbsp;</div></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($companies as $company){
                        $company_id             = gArrayItem($company,'ID');
                        $status                 = wcrm_get_status_name(gArrayItem($company,'post_status'));
                        $view_customers_link    = wcrm_admin_url('customers').'?company='.$company_id;
                        $num_customers          = wcrm_count_users_by_meta_value('company_id',$company_id);
                        $company_data           = json_decode(gArrayItem($company,'post_content'),true);
                        $company_type           = get_post_meta($company_id,'company_type',true);

                        $company_type_name = 'Unassigned';
                        if($company_type > 0){
                            $company_type_obj  =  get_post($company_type);
                            if($company_type_obj) $company_type_name = $company_type_obj->post_title;
                        }

                        if(!is_array($company_data)) $company_data = [];
                        
                        $data = $this->tasks_class->get_tasks(['return_total' => 1,'company_id' => $company_id]);
                        $total_tasks     = gArrayItem($data,'total_tasks');


                        ?>
                        <tr data-Company_id="<?php echo $company_id ?>">
                            <td>
                                <input type="checkbox" name="company_id[]" id="company_<?php echo $company_id ?>" value="<?php echo $company_id ?>" required>
                            </td>
                            <td><a href="<?php echo wcrm_admin_url().'companies/edit?id='.$company_id ?>" ><?php echo gArrayItem($company,'post_title') ?></a></td>
                            <td><?php echo gArrayItem($company_data,'contact_email') ?></td>
                            <td>
                                <div class="dropdown show">
                                  <a class="btn btn-clear btn-sm dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <?php echo $company_type_name   ?>
                                  </a>

                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                     <?php foreach($company_types as $ct){ ?>
                                        <a class="dropdown-item btnSetCompanyType" href="<?php echo wcrm_admin_url().'?wcrm_action=set_companys_company_type&type='.$ct['ID'].'&company='.$company_id ?>"><?php echo $ct['post_title'] ?></a>
                                    <?php } ?>
                                  </div>
                                </div>
                            </td>                       
                            <td class="text-center"><a href="<?php echo wcrm_admin_url('tasks/list').'?company_id='.$company_id ?>" target="_blank"><?php echo $total_tasks ?></a></td>         
                            <td class="text-center">
                                <?php 
                                if($num_customers > 0){
                                    echo '<a href="'.$view_customers_link.'" target="_blank" >'.$num_customers.'</a>';
                                }else{
                                    echo $num_customers;
                                }
                                ?>
                            </td>
                            <td><span class="badge status-<?php echo strtolower(str_replace(" ","-",$status)) ?>" ><?php echo $status ?></span></td>
                            <td><?php echo wcrm_date_format(gArrayItem($company,'post_date')) ?></td>
                            <td class="text-right actions">
                                <div class="dropdown">
                                        <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="<?php echo wcrm_admin_url('companies/edit').'?id='.$company_id ?>" >Edit</a>
                                        <a class="dropdown-item" href="<?php echo $view_customers_link ?>" >View Customers</a>
                                        <a class="dropdown-item btnDeleteCompany" data-company_id="<?php echo $company_id ?>" href="#"  >Delete</a>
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
     </div><!-- .col -->
</div>


<?php ob_start() ?>
    <style>
    .Company_calender{
        border-top:1px solid #024041;
        border-left:1px solid #024041;
        width:100%;
    }
    .Company_calender th{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;
        text-align: center;
        padding:10px;
        background: #024041;
        color:#fff;
        font-size:10px;
    }
    .Company_calender .Company_name{
        text-align: left;
        font-weight: normal;
        width:300px;
        min-width: 300px;
        font-size: 12px;
        background: #fff;
        color:#000;
    }
    .Company_calender td{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;;
        overflow: hidden;
        width:40px;
    }
    .Company_calender td > div{
        font-size:12px;
    }
    .Company_calender td.booked{
        background: #93D050;
    }

    </style>
<?php $head_codes = ob_get_clean(); ?>


<?php ob_start() ?>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="company_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteCompany').click(function (e){
                if(confirm('Delete Company?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_company&id=' ?>' + $(this).attr('data-company_id');
                }
                e.preventDefault();
            });

            $('.btnSetCompanyType').click(function (e){
                href = $(this).attr('href');
                text = $(this).text();
                yes_action = function(){
                    //alert(href)
                    window.location = href;
                }
                wcrmConfirm('Set Company Type  as '+text,'Confirm Action',yes_action);
                e.preventDefault();
            });

        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
