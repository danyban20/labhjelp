<?php
global $wpdb;

$pg_title   = 'Admins';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('customers/add')]);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$pgnum = (GET_Request('page'))? GET_Request('page'): 1;
$per_page = 30;
$filter = ['per_page' => $per_page, 'pgnum' => $pgnum , 'return_total' => 1, 'wcrm_user_level' => ['admin','manager','premium','developer']];

if(GET_Request('srch')) $filter['srch'] = GET_Request('srch');


$data           = $this->users_class->get_users($filter);
$customers      = gArrayItem($data,'users');
$total_users    = gArrayItem($data,'total_users');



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

$is_admin_list = true;

?>
<div class="row">
    <div class="col">
        <form method="get">
            <input type="hidden" name="page" value="<?php echo $pgname ?>">
            <div class="form-group">
                <input type="text" name="srch" value="<?php echo GET_Request('srch') ?>" class="form-control form-control-sm d-inline " style="width:calc(100% - 100px)" placeholder="Search" >
                <button class="btn btn-secondary btn-sm" type="submit">Search</button>
            </div>
        </form>
        <form method="post" id="formAdmins">
            <div class="table-responsive table--no-card m-b-30">
                <table class="table-wcrm">
                    <thead>
                        <tr>
                            <th style="width:20px">
                                <div><input name="checkAll" type="checkbox" value="1" ></div>
                            </th>
                            <th class="text-left"><div>Email</div></th>
                            <th class="text-left"><div>Name</div></th>
                            <th class="text-left"><div>Company</div></th>
                            <th class="text-left"><div>Assignable to Tasks</div></th>
                            <th class="text-left"><div>Assigned Tasks</div></th>
                            <th class="text-left"><div>Role</div></th>
                            <th style="width:150px"><div>Status</div></th>
                            <th style="width:150px"><div>Registered</div></th>
                            <th style="width:40px"><div>&nbsp;</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($customers as $customer){
                            $admin_id    = $customer['ID'];
                            $status         = wcrm_get_status_name($customer['user_status']);
                            $firstname      = get_user_meta($admin_id,'first_name',true);
                            $lastname       = get_user_meta($admin_id,'last_name',true);
                            $user_level     = wcrm_get_user_level($admin_id);
                            $company_name = '';
                            foreach($companies as $company){
                                if(gArrayItem($company,'ID') == $customer['company_id']) $company_name = gArrayItem($company,'post_title');
                            }

                            if($is_admin_list){
                                $edit_link = wcrm_admin_url('admins/edit').'?id='.$admin_id;
                            }else{
                                $edit_link = wcrm_admin_url('customers/edit').'?id='.$admin_id;
                            }
                            $initials = strtoupper(substr($firstname,0,1).substr($lastname,0,1));

                            $num_tasks = gArrayItem($this->tasks_class->get_tasks(['total_only' => 1, 'admin_id' => $admin_id]),'total_tasks');
                            ?>
                            <tr data-Admin_id="<?php echo $admin_id ?>">
                                <td>
                                    <input type="checkbox" name="user_id[]" id="customer_<?php echo $admin_id ?>" value="<?php echo $admin_id ?>" >
                                </td>
                                <td><a href="<?php echo $edit_link ?>" ><?php echo $customer['user_email'] ?></a></td>
                                <td><span class="admin-initials admin-initials-<?php echo $admin_id ?>"><?php echo $initials ?></span> <?php echo stripslashes($firstname.' '.$lastname) ?></td>
                                <td>
                                    <?php 
                                    if($company_name != ''){
                                        echo '<a href="'.wcrm_admin_url('companies/edit').'?id='.$customer['company_id'].'" target="_blank">'.stripslashes($company_name).'</a>';     
                                    }else{
                                        echo '&nbsp;';
                                    }
                                    ?>
                                </td>
                                <td><?php echo (get_user_meta($admin_id,'task_assignable',true) == 1) ? 'yes': 'no' ?></td>
                                <td>
                                    <?php 
                                    if($num_tasks > 0){
                                        echo '<a href="'.wcrm_admin_url('tasks').'?admin_id='.$admin_id.'" target="_blank">'.$num_tasks.'</a>';     
                                    }else{
                                        echo '&nbsp;';
                                    }
                                    ?>
                                </td> 
                                <td><?php echo wcrm_get_status_name_text($user_level) ?></td>
                                <td><span class="badge status-<?php echo strtolower(str_replace(" ","-",$status)) ?>" ><?php echo $status ?></span></td>
                                <td><?php echo gArrayItem($customer,'user_registered') ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="<?php echo $edit_link ?>" >Edit</a>
                                            <?php 
                                            if($is_admin_list){
                                                ?>
                                                <a class="dropdown-item" href="<?php echo wcrm_admin_url('services').'?assignee='.$admin_id ?>" >View Services</a>
                                                <?php
                                            }else{
                                                ?>
                                                <a class="dropdown-item" href="<?php echo wcrm_admin_url('services').'?customer='.$admin_id ?>" >View Services</a>
                                                <?php
                                            }
                                            ?>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('').'?wcrm_action=login_as&id='.$admin_id ?>" >Login as</a>
                                            <a class="dropdown-item btnDeleteAdmin" data-customer_id="<?php echo $admin_id ?>" href="#"  >Delete</a>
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
                        <button type="button" class="btn btn-primary btn-sm" id="btnSubmitFormAdmins">Submit</button>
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

    </style>
<?php $head_codes = ob_get_clean(); ?>


<?php ob_start() ?>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="customer_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteAdmin').click(function (e){
                if(confirm('Delete Admin?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_admin&id=' ?>' + $(this).attr('data-customer_id');
                }
                e.preventDefault();
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="customer_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteAdmin').click(function (e){
                if(confirm('Delete Admin?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_customer&id=' ?>' + $(this).attr('data-customer_id');
                }
                e.preventDefault();
            });
            $('#btnSubmitFormAdmins').click(function (e){
                action = $('select[name="wcrm_action').val();
                if($("#formAdmins").find('input[name="user_id[]"]:checked').length == 0){
                    wcrmAlert('Please select a customer');
                }else{
                    if(action == ''){
                        wcrmAlert('Please select an action');
                    }else{
                        if(action == 'delete_selected_users'){
                            yes_action = function (){
                                $('#formAdmins').submit();
                            }
                            wcrmConfirm('Deleted Selected Admins?','Confirm Delete',yes_action);
                        }
                    }
                }
                e.preventDefault();
            });

        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
