<?php
global $wpdb, $foot_codes, $head_codes, $wcrm_admins;

$pg_title   = 'Inbox';
//wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => '#', 'add_txt' => '<i class="fa fa-plus" ></i> Add New Case', 'add_attr' => 'data-target="#addServiceModal" data-toggle="modal"']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$pgnum = (GET_Request('page') > 0) ? GET_Request('page') : 1;
$per_page = 90;
$filter             = ['per_page' => $per_page, 'pgnum' => $pgnum, 'return_total' => 1];


if(GET_Request('srch')!= '')    $filter['srch']     = GET_Request('srch');
if(GET_Request('read_status') != '') $filter['read_status'] = GET_Request('read_status');
$inbox         = $this->tasks_class->get_inbox($filter,0);
$rows          = gArrayItem($inbox,'rows');
$total_rows    = intval(gArrayItem($inbox,'total_rows'));

$filter2 = $filter;
$filter2['read_status'] = 'unread';
$filter2['total_only']  = 1;
$unread_inbox           = $this->tasks_class->get_inbox($filter2);
$total_unread = intval(gArrayItem($unread_inbox,'total_rows'));

$filter3 = $filter;
$filter3['read_status'] = 'all';
$filter3['total_only']  = 1;
$all_inbox         = $this->tasks_class->get_inbox($filter3);
$total_all = intval(gArrayItem($all_inbox,'total_rows'));

//echo print_r_pre($wcrm_admins);
$email_settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
if(!is_array($email_settings)) $email_settings = []; 


?>
        <div class="">
            <table class="table-wcrm">
                <thead>
                    <tr>
                        <th style="width:20px"><div><input name="checkAll" type="checkbox" value="1" ></div></th>
                        <th style="width:110px" class="text-left"><div>ID</div></th>
                        <th style="width:300px" class="text-left"><div>Subject</div></th>
                        <th style="width:100px" class="text-left"><div>Source</div></th>
                        <th style="width:250px" class="text-left"><div>Sender</div></th>
                        <th style="width:200px" class="text-left"><div>Name</div></th>
                        <th style="width:200px" class="text-left"><div>Company</div></th>
                        <th style="width:120px" class="text-left"><div data-toggle="tooltip" title="Received Date">Received</div></th>
                        <th style="width:50px" class="text-left"><div data-toggle="tooltip" title="Assigned To">Assigned</div></th>
                        <th class="text-right" style="width:20px"><div class="pl-0">&nbsp;</div></th>
                        <th class="text-right" style="width:10px"><div class="pl-0">&nbsp;</div></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($rows as $row){
                        $filter4 = $filter;
                        $filter4['per_page'] = 100;
                        $filter4['post_parent']  = gArrayItem($row,'ID');
                        $data2         = $this->tasks_class->get_inbox($filter4);
                        $total_children = intval(gArrayItem($data2,'total_rows'));
                        $children = gArrayItem($data2,'rows');

                        $status     = wcrm_get_status_name_text(gArrayItem($row,'status'));

                        $sender_email   = trim(gArrayItem($row,'sender_email'));
                        $sender_name    = trim(gArrayItem($row,'sender_name'));
                        $source         = trim(gArrayItem($row,'source'));
                        

                        if($source == '') $source = 'email';
                        $company_name   = '';
                        $user = $wpdb->get_row("SELECT * FROM $wpdb->users WHERE user_email LIKE '%".strtolower($sender_email)."%'");
                        if($user){
                            if($sender_name == '') {
                                $sender_name = trim(get_user_meta($user->ID,'first_name',true).' '.get_user_meta($user->ID,'last_name',true));
                            }
                            $company_id = get_user_meta($user->ID,'company_id',true);
                            if($company_id > 0){
                                $company = get_post($company_id);
                                $company_name = $company->post_title;
                            }
                        }

                        $sender_email2 = $sender_email;
                        $sender_name2 = $sender_name;
                        $company_name2 = $company_name;

                        if(strlen($sender_email) > 25)  $sender_email2 = substr($sender_email,0,23).'...';
                        if(strlen($sender_name) > 12)   $sender_name = substr($sender_name,0,9).'...';
                        if(strlen($company_name) > 12)  $company_name = substr($company_name,0,9).'...';

                        $task_id = intval(get_post_meta($row['ID'],'task_id',true));
                        if($task_id > 0){
                            $task = $this->tasks_class->get_task($task_id);
                        }else{
                            $task       = $this->tasks_class->get_task_from_inbox($row['ID']);

                        }

                        $initials   = '';
                        $admin_id   = '';
                        if($task){
                            $active_date = wcrm_get_task_active_date($task);
                            $task_number = wcrm_get_task_number($task,$active_date);
                            $admin_ids = wcrm_get_task_admin_ids($task,$active_date);
                            if(count($admin_ids) > 0){
                                $admin_id = $admin_ids[0];
                            }else{
                                $admin_id = gArrayItem($task,'admin_id');
                            }
                            $initials = wcrm_get_admin_initials($admin_id);
                        }
                        //echo print_r_pre($wcrm_admins);

                        $subject = strip_tags(gArrayItem($row,'subject'));

                        $read_status = 'status-'.$row['read_status'];

                        if($task && gArrayItem($task,'ID') > 0) $read_status = 'status-task_created';
                        ?>
                        <tr data-inbox_id="<?php echo $row['ID'] ?>" class="inbox_link <?php echo $read_status ?>" >
                            <td>
                                <input type="checkbox" name="inbox_id[]" id="inbox_<?php echo $row['ID'] ?>" value="<?php echo $row['ID'] ?>" >
                            </td>
                            <td>
                                <a hre="#"  style="text-wrap:nowrap" >
                                #<?php echo wcrm_get_task_number($row) ?> 
                                <?php echo ($total_children > 0) ? '<span class="badge badge-info p-1 btn-primary">'.($total_children+1).'</span>' : ''  ?>                        
                                </a>
                            </td>
                            <td>
                                <div class="subject" data-toggle="tooltip" title="<?php echo addslashes($subject) ?>">
                                    <a hre="#"  >
                                        <?php echo $subject ?>                                        
                                    </a>
                                </div>
                            </td>
                            <td>
                                <a hre="#"  >
                                    <?php echo $source ?>                                        
                                </a>
                            </td>
                            <td>
                                <div <?php echo (strip_tags($sender_email) != strip_tags($sender_email2)) ? ' data-toggle="tooltip" title="'.strip_tags($sender_email2).'"' : '' ?> >
                                    <a hre="#"  >
                                        <?php echo $sender_email2 ?>                                            
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div <?php echo ($sender_name != $sender_name2) ? ' data-toggle="tooltip" title="'.$sender_name2.'"' : '' ?> >
                                    <a hre="#"  >
                                        <?php echo $sender_name ?>
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div <?php echo ($company_name != $company_name2) ? ' data-toggle="tooltip" title="'.$company_name2.'"' : '' ?> >
                                    <a hre="#"  >
                                        <?php echo $company_name ?>                                            
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div data-toggle="tooltip" title="<?php echo wcrm_date_format(gArrayItem($row,'dateadded'),true) ?>" >
                                    <a hre="#"  >
                                        <?php echo wcrm_date_format(gArrayItem($row,'dateadded'),false) ?>                                            
                                    </a>
                                </div>
                            </td>
                            <td class="actions case-actions" id="inbox-case-actions-<?php echo $row['ID'] ?>">
                                <?php 
                                if($task && gArrayItem($task,'ID') > 0){
                                    ?>
                                    <a href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" target="_blank"  >
                                        <i class="fas fa-suitcase status-case-created"  data-toggle="tooltip" title="View Task" ></i>
                                    </a>
                                    <?php 
                                }else{
                                    ?>
                                    <a href="#" class="btnCreateTaskFromInbox" data-inbox_id="<?php echo $row['ID'] ?>" >
                                        <i class="fas fa-suitcase status-pending"  data-toggle="tooltip" title="Click to create task" ></i>
                                    </a>
                                    <?php
                                }
                                if($initials != ''){
                                    ?>
                                    <span class="admin-initials admin-initials-<?php echo $admin_id ?>"><?php echo $initials ?>
                                    <?php 
                                }
                                ?>
                            </td>
                            <td class="text-right actions">
                                <div class="dropdown">
                                    <button class="btn btn-plain p-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg"  style="width:auto;height:20px;max-width: unset;" >
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#inboxModal<?php echo $row['ID'] ?>" >See details</a>
                                        <?php 
                                        if($task && gArrayItem($task,'ID') > 0){
                                            ?>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" target="_blank" >View Task</a>
                                            <?php 
                                            if($task_id > 0){
                                                ?>
                                                <a class="dropdown-item btnCreateTaskFromInbox" data-inbox_id="<?php echo $row['ID'] ?>"  >Create Task</a>
                                                <?php
                                            }
                                        }else{
                                            ?>
                                            <a class="dropdown-item btnCreateTaskFromInbox" data-inbox_id="<?php echo $row['ID'] ?>"  >Create Task</a>
                                            <?php
                                        }
                                        ?>
                                        <a class="dropdown-item btnMarkUnimportant" href="#" data-inbox_id="<?php echo $row['ID'] ?>" >Not important</a>
                                        <a class="dropdown-item btnMarkUnread" href="#" data-inbox_id="<?php echo $row['ID'] ?>" >Mark as Unread</a>
                                        <a class="dropdown-item btnTrashInbox" data-inbox_id="<?php echo $row['ID'] ?>" href="#"  >Trash</a>
                                        <a class="dropdown-item btnDeleteInbox" data-inbox_id="<?php echo $row['ID'] ?>" href="#"  >Delete</a>
                                    </div>
                                </div>     
                            </td>
                            <td class="arrow">
                                <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>" >
                                    <i class="fa fa-angle-right"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                            ob_start();
                            include('inbox-modal.php');
                            $foot_codes .= ob_get_clean();
                    }
                    ?>
                </tbody>
            </table>
            <div class=" mt-2">
                <div class="">
                    <div class="">
                        <span class="d-inline">with Selected:</span>
                        <select name="wcrm_action" class="form-control form-control-sm d-inline w-auto">
                            <option value="">select action</option>
                            <option value="delete_selected_inbox">Delete Selected</option>
                            <option value="mark_inbox_read">Mark as Read</option>
                            <option value="mark_inbox_unread">Mark as Unread</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitFormInbox">Submit</button>
                    </div>
                </div>
            </div>
            <div class="pagination">
                <?php echo renderPagination($total_rows,$per_page,$pgnum); ?>
            </div>
        </div>
        <div id="modal_boxes">
            <?php
            echo $foot_codes;
            ?>
        </div>
        <script>
            $('.pg_title').html('Inbox (<?php echo $total_unread ?>) <a href="<?php echo wcrm_admin_url('dashboard/inbox')?>?read_status=unread" class="btn btn-secondary btn-sm"><?php echo $total_unread ?> unread</a> <a href="<?php echo wcrm_admin_url('dashboard/inbox')?>?read_status=all" class="btn btn-secondary btn-sm"><?php echo $total_all ?> all</a');
        </script>