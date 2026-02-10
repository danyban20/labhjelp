
<div class="row">
    <div class="col">
      <div class="au-card" style="overflow: auto;">
        <form method="get">
            <input type="hidden" name="page" value="<?php echo $pgname ?>">
            <div class="form-group">
                <input type="text" name="srch" value="<?php echo GET_Request('srch') ?>" class="form-control form-control-sm d-inline w-auto" placeholder="Search" >
                <button class="btn btn-secondary btn-sm" type="submit">Search</button>
            </div>
        </form>
        <form method="post" id="formCustomers">
            <div class="table-responsive table--no-card m-b-30">
                <table class="table table-borderless table-striped table-earning Customers_list">
                    <thead>
                        <tr>
                            <th style="width:20px">
                                <input name="checkAll" type="checkbox" value="1" >
                            </th>
                            <th class="text-left">Email</th>
                            <th class="text-left">Name</th>
                            <th class="text-left">Company</th>
                            <th class="text-left">Tasks</th>
                            <th class="text-left">Role</th>
                            <th style="width:150px">Status</th>
                            <th style="width:150px">Registered</th>
                            <th style="width:40px">&nbsp;</th>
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
                                        echo '&nbsp;';
                                    }
                                    ?>
                                </td>
                                <td><?php echo wcrm_get_status_name_text($user_level) ?></td>
                                <td><span class="badge status-<?php echo strtolower(str_replace(" ","-",$status)) ?>" ><?php echo $status ?></span></td>
                                <td><?php echo gArrayItem($customer,'user_registered') ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-bars"></i></button>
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
                <div class="">
                    <div class="">
                        <span class="d-inline">with Selected:</span>
                        <select name="wcrm_action" class="form-control form-control-sm d-inline w-auto">
                            <option value="">select action</option>
                            <option value="delete_selected_users">Delete Selected</option>
                        </select>
                        <button type="button" class="btn btn-primary btn-sm" id="btnSubmitFormCustomers">Submit</button>
                    </div>
                </div>
            </div>
        </form>
      </div>
    </div><!-- .col -->
</div>
<?php 
global $foot_codes;
ob_start(); ?>
<script>
    $(document).ready(function (){
        alert('3');
        $('#btnSubmitFormCustomers').click(function (e){
            alert('1');
            action = $('select[name="wcrm_action').val();
            alert($("#formCustomers").find('input[name="user_id[]"]:checked').length);
            if($("#formCustomers").find('input[name="user_id[]"]:checked').length == 0){
                wcrmAlert('Please select a customer');
            }
            if(action == 'delete_selected_users'){
                yes_action = function (){
                    $('#formCustomers').submit();
                }
                wcrmConfirm('Deleted Selected Customers?','Confirm Delete',yes_action);
            }
            e.preventDefault();

        })
    });
</script>
<?php $foot_codes .= ob_get_clean() ?>
<?php