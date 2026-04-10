<?php
global $wpdb;


$last_run = get_option('wcrm_last_users_fix');
$now      = time();

// 5 hours = 5 * 60 * 60 = 18000 seconds
if ( ! $last_run || ( $now - $last_run ) >= 18000  || GET_Request('fix_users') == 1) {

    global $wpdb;


        $meta_key = 'wcrm_user_level';

        $users = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT u.ID
                 FROM {$wpdb->users} u
                 LEFT JOIN {$wpdb->usermeta} um
                   ON um.user_id = u.ID
                  AND um.meta_key = %s
                 WHERE um.meta_value IS NULL
                    OR um.meta_value = ''
                 ORDER BY u.ID DESC
                 LIMIT 100",
                $meta_key
            )
        );

        foreach ( $users as $user ) {
            update_user_meta( $user->ID, 'wcrm_user_level', 'contact' );
        }
    // Save last run time
    update_option( 'wcrm_last_users_fix', $now );

}


$sortby = (GET_Request('sortby') != '')? GET_Request('sortby') : 'registered';
$sortpos = (GET_Request('sortpos') != '')? GET_Request('sortpos') : 'desc';

$pgnum = (GET_Request('page'))? GET_Request('page'): 1;
$per_page = 30;
$filter = ['per_page' => $per_page, 'pgnum' => $pgnum, 'return_total' => 1,'wcrm_user_level' => 'contact'];

if(GET_Request('company')){
    $filter['company'] = GET_Request('company');
    $filter['wcrm_user_level'] = '';
}
if(GET_Request('srch')) $filter['srch'] = GET_Request('srch');

$filter['sortby'] = $sortby;
$filter['sortpos'] = $sortpos;

$data           = $this->users_class->get_users($filter);
$customers      = gArrayItem($data,'users');
$total_users    = gArrayItem($data,'total_users');
$total_rows     = $total_users;

// GET COMPANIES FROM USERS RESULT
$company_ids = [];
for($i = 0; $i < count($customers); $i++){
    $company_id = intval(get_user_meta($customers[$i]['ID'],'company_id',true));

    $customers[$i]['company_id'] = $company_id;
    if($company_id > 0 && !in_array($company_id, $company_ids, true)) array_push($company_ids,$company_id);
}


$companies = [];
if(count($company_ids) > 0){
    $result = $this->companies_class->get_companies(['ids' => $company_ids]);
    $companies = gArrayItem($result,'companies');
}

if(GET_Request("company") > 0){
    $company = get_post(GET_Request('company'));
    $pg_title = 'Employees at '.$company->post_title.'  ('.$total_users.')';
}else{
    $pg_title   = 'Customers ('.$total_users.')';

}

wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('customers/add'), 'add_txt' => 'Add new Customer']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$is_admin_list = false;

?>
<div class="row">
    <div class="col">
        <form method="get">
            <input type="hidden" name="page" value="<?php echo $pgname ?>">
            <div class="form-group">
                <input type="text" name="srch" value="<?php echo GET_Request('srch') ?>" class="form-control form-control-sm d-inline " placeholder="Search" style="width:calc(100% - 100px)" >
                <button class="btn btn-secondary btn-sm" type="submit">Search</button>
            </div>
        </form>
        <form method="post" id="formCustomers">
            <div class="table-responsive table--no-card m-b-30">
                <table class="table-wcrm">
                    <thead>
                        <tr>
                            <th style="width:20px">
                               <div><input name="checkAll" type="checkbox" value="1" ></div>
                            </th>
                            <th style="width:150px">
                                <div>
                                    <?php
                                    if($sortby == 'email'){
                                        if($sortpos == 'asc'){
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=email&sortpos=desc&srch='.GET_Request('srch')?>">* Email <i class="fa fa-sort-asc"></i></a>
                                            <?php 
                                        }else{
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=email&sortpos=asc&srch='.GET_Request('srch')?>">* Email <i class="fa fa-sort-desc"></i></a>
                                            <?php 
                                        }
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('customers').'?sortby=email&sortpos=desc&srch='.GET_Request('srch')?>" >Email <i class="fa fa-sort-asc"></i></a>
                                        <?php 

                                    }
                                    ?>
                                </div>
                            </th>
                            <th style="width:150px">
                                <div>
                                    <?php
                                    if($sortby == 'name'){
                                        if($sortpos == 'asc'){
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=name&sortpos=desc&srch='.GET_Request('srch')?>">* Name <i class="fa fa-sort-asc"></i></a>
                                            <?php 
                                        }else{
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=name&sortpos=asc&srch='.GET_Request('srch')?>">* Name <i class="fa fa-sort-desc"></i></a>
                                            <?php 
                                        }
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('customers').'?sortby=name&sortpos=desc&srch='.GET_Request('srch')?>" >Name <i class="fa fa-sort-asc"></i></a>
                                        <?php 

                                    }
                                    ?>
                                </div>
                            </th>
                            <th class="text-left"><div>Company</div></th>
                            <th style="width:150px">
                                <div>
                                    <?php
                                    if($sortby == 'num_tasks'){
                                        if($sortpos == 'asc'){
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=num_tasks&sortpos=desc&srch='.GET_Request('srch')?>">* # of Tasks <i class="fa fa-sort-asc"></i></a>
                                            <?php 
                                        }else{
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=num_tasks&sortpos=asc&srch='.GET_Request('srch')?>">* # of Tasks <i class="fa fa-sort-desc"></i></a>
                                            <?php 
                                        }
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('customers').'?sortby=num_tasks&sortpos=desc&srch='.GET_Request('srch')?>" ># of Tasks <i class="fa fa-sort-asc"></i></a>
                                        <?php 

                                    }
                                    ?>
                                </div>
                            </th>                            <th class="text-left"><div>Role</div></th>
                            <th style="width:150px"><div>Status</div></th>
                            <th style="width:150px">
                                <div>
                                    <?php
                                    if($sortby == 'registered'){
                                        if($sortpos == 'asc'){
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=registered&sortpos=desc&srch='.GET_Request('srch')?>">* Registered <i class="fa fa-sort-asc"></i></a>
                                            <?php 
                                        }else{
                                            ?>
                                            <a href="<?php echo wcrm_admin_url('customers').'?sortby=registered&sortpos=asc&srch='.GET_Request('srch')?>">* Registered <i class="fa fa-sort-desc"></i></a>
                                            <?php 
                                        }
                                    }else{
                                        ?>
                                        <a href="<?php echo wcrm_admin_url('customers').'?sortby=registered&sortpos=desc&srch='.GET_Request('srch')?>" >Registered <i class="fa fa-sort-asc"></i></a>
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
                        foreach($customers as $customer){
                            $customer_id    = $customer['ID'];
                            $status         = wcrm_get_status_name($customer['user_status']);
                            $firstname      = get_user_meta($customer_id,'first_name',true);
                            $lastname       = get_user_meta($customer_id,'last_name',true);
                            $user_level     = wcrm_get_user_level($customer_id);
                            $company_name = '';
                            foreach($companies as $company){
                                if(gArrayItem($company,'ID') == $customer['company_id']) $company_name = gArrayItem($company,'post_title');
                            }

                            if($is_admin_list){
                                $edit_link = wcrm_admin_url('admins/edit').'?id='.$customer_id;
                            }else{
                                $edit_link = wcrm_admin_url('customers/edit').'?id='.$customer_id;
                            }

                            $num_tasks = gArrayItem($this->tasks_class->get_tasks(['total_only' => 1, 'user_id' => $customer_id]),'total_tasks');
                            ?>
                            <tr data-Customer_id="<?php echo $customer_id ?>">
                                <td>
                                    <input type="checkbox" name="user_id[]" id="customer_<?php echo $customer_id ?>" value="<?php echo $customer_id ?>" >
                                </td>
                                <td><a href="<?php echo $edit_link ?>" ><?php echo $customer['user_email'] ?></a></td>
                                <td><?php echo stripslashes($firstname.' '.$lastname) ?></td>
                                <td>
                                    <?php 
                                    if($company_name != ''){
                                        echo '<a href="'.wcrm_admin_url('companies/edit').'?id='.$customer['company_id'].'" target="_blank">'.stripslashes($company_name).'</a>';     
                                    }else{
                                        echo '&nbsp;';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                    if($num_tasks > 0){
                                        echo '<a href="'.wcrm_admin_url('tasks').'?user_id='.$customer_id.'" target="_blank">'.$num_tasks.'</a>';     
                                    }else{
                                        echo '0';
                                    }
                                    ?>
                                </td>
                                <td><?php echo wcrm_get_status_name_text($user_level) ?></td>
                                <td>
                                    <?php 
                                    if(strtolower($status) == 'active'){
                                        echo '<span class="text-success">Active</span>';
                                    }else{
                                        echo '<span class="text-danger">In-Active</span>';
                                    }
                                    ?>
                                </td>
                                <td><?php echo wcrm_date_format(gArrayItem($customer,'user_registered')) ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="<?php echo $edit_link ?>" >Edit</a>
                                            <?php 
                                            if($is_admin_list){
                                                ?>
                                                <a class="dropdown-item" href="<?php echo wcrm_admin_url('services').'?assignee='.$customer_id ?>" >View Services</a>
                                                <?php
                                            }else{
                                                ?>
                                                <a class="dropdown-item" href="<?php echo wcrm_admin_url('services').'?customer='.$customer_id ?>" >View Services</a>
                                                <?php
                                            }
                                            ?>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('').'?wcrm_action=login_as&id='.$customer_id ?>" >Login as</a>
                                            <a class="dropdown-item btnResendEmail" href="<?php echo wcrm_admin_url('').'?wcrm_action=resend_customer_registration_email&user='.$customer_id ?>" >Resend Registration Email</a>
                                            <a class="dropdown-item btnDeleteCustomer" data-customer_id="<?php echo $customer_id ?>" href="#"  >Delete</a>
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
            <div class=" mt-2">

                <div class="row">
                    <div class="col-md-6">
                        <span class="d-inline">with Selected:</span>
                        <select name="wcrm_action" class="form-control form-control-sm d-inline w-auto">
                            <option value="">select action</option>
                            <option value="delete_selected_users">Delete Selected</option>
                        </select>
                        <button type="button" class="btn btn-primary btn-sm" id="btnSubmitFormCustomers">Submit</button>
                    </div>
                    <div class="col-md-6 text-right">
                        <div class="pagination">
                            <?php echo renderPagination($total_rows,$per_page,$pgnum); ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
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
        var ResendEmailLink = '';
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="customer_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteCustomer').click(function (e){
                if(confirm('Delete Customer?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_customer&id=' ?>' + $(this).attr('data-customer_id');
                }
                e.preventDefault();
            });
            $('#btnSubmitFormCustomers').click(function (e){
                action = $('select[name="wcrm_action').val();
                if($("#formCustomers").find('input[name="user_id[]"]:checked').length == 0){
                    wcrmAlert('Please select a customer');
                }else{
                    if(action == ''){
                        wcrmAlert('Please select an action');
                    }else{
                        if(action == 'delete_selected_users'){
                            yes_action = function (){
                                $('#formCustomers').submit();
                            }
                            wcrmConfirm('Deleted Selected Customers?','Confirm Delete',yes_action);
                        }
                    }
                }
                e.preventDefault();
            });
            $(".btnResendEmail").click(function (e){
                ResendEmailLink = $(this).attr('href');
                yes_action = function (){
                    window.location = ResendEmailLink;
                }
                wcrmConfirm('Resend Customer Registration Email?','Confirm Action',yes_action);
                e.preventDefault();
            });

        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
