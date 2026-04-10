<?php
global $wpdb;

$pgnum = (GET_Request('page'))? GET_Request('page'): 1;

$per_page = 100;
$filter = ['per_page' => $per_page, 'pgnum' => $pgnum];

if(GET_Request('srch') != '') $filter['srch'] = GET_Request('srch');

$data = $this->utility_class->get_email_contacts($filter);
$rows = gArrayItem($data,'rows');
$total_rows = gArrayItem($data,'total_rows');
$pg_title   = 'Email Contacts ('.$total_rows.')';
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;
//echo print_r_pre($rows);
?>

    <h2 class="mb-4 pg_title"><?php echo $pg_title ?>
    </h2>

    <div class="notification-bar"></div>
    <hr>
    <form method="get">
        <div class="form-group">
             <input type="text" name="srch" value="<?php echo GET_Request('srch') ?>" placeholder="Search Contacts" class="form-control form-control-sm d-inline w-auto" >
            <button class="btn btn-secondary btn-sm" type="submit">Search</button>
        </div>
    </form>
        <div class="">
            <table class="table-wcrm">
                <thead>
                    <tr>
                        <th style="width:20px"><div><input name="checkAll" type="checkbox" value="1" ></div></th>
                        <th  class="text-left"><div>Email</div></th>
                        <th style="width:250px" class="text-left"><div>Name</div></th>
                        <th style="width:100px" class="text-left"><div>Number of emails sent</div></th>
                        <th style="width:150px" class="text-left"><div>First Email</div></th>
                        <th style="width:150px" class="text-left"><div>Last Email</div></th>
                        <th style="width:50px" class="text-left"><div>Status</div></th>
                        <th class="text-right" style="width:10px"><div class="pl-0">&nbsp;</div></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($rows as $row){

                        $status     = wcrm_get_status_name_text(gArrayItem($row,'status'));

                        $sender_email   = trim(gArrayItem($row,'email'));

                        $post_id        = trim(gArrayItem($row,'post_id'));
                        $sender_name    = gArrayItem($row,'name');

                        $emails_sent    =  gArrayItem($row,'num_sent');

                        $first_contact    =  gArrayItem($row,'first_contact');
                        $last_contact    =  gArrayItem($row,'last_contact');



                        $sender_email2 = $sender_email;
                        $sender_name2 = $sender_name;
                        if(strlen($sender_email) > 25)  $sender_email2 = substr($sender_email,0,23).'...';
                        if(strlen($sender_name) > 25)   $sender_name = substr($sender_name,0,22).'...';


                        if (trim($sender_email) !== '') {
                            $user = $wpdb->get_row("SELECT * FROM $wpdb->users WHERE user_email LIKE '%".strtolower($sender_email)."%'");
                            //$user = wcrm_get_user_by_email( $sender_email);
                        } else {
                            $user = false;
                        }
                        if($user !== false){
                            $is_customer = true;
                            $customer_icon = '<i class="fa fa-user text-success"></i>';
                        }else{
                            $is_customer = false;
                            $customer_icon = '<i class="fa fa-user " style="color:#ccc"></i>';
                        }



                        ?>
                        <tr data-inbox_id="<?php echo $row['ID'] ?>" class="inbox_link " >
                            <td>
                                <input type="checkbox" name="inbox_id[]" id="inbox_<?php echo $row['ID'] ?>" value="<?php echo $row['ID'] ?>" >
                            </td>
                            <td>
                                <div class="subject" data-toggle="tooltip" title="<?php echo addslashes($sender_email) ?>">
                                    <a hre="#"  >
                                        <?php echo $sender_email2 ?>                                        
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div class="subject" data-toggle="tooltip" title="<?php echo addslashes($sender_name2) ?>">
                                    <a hre="#"  >
                                        <?php echo $sender_name ?>                                        
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div >
                                    <a hre="#"  >
                                        <?php echo $emails_sent ?>                                            
                                    </a>
                                </div>
                            </td>
                            <td>
                                <?php echo wcrm_date_format($first_contact) ?>
                            </td>
                            <td>
                                <?php echo wcrm_date_format($last_contact) ?>
                            </td>
                            <td>
                                <div class="subject" data-toggle="tooltip" title="<?php echo ($is_customer) ? 'Customer Created' : 'Not created as customer' ?>">
                                    <a hre="#"  >
                                        <?php echo $customer_icon ?>                                        
                                    </a>
                                </div>
                            </td>
                            <td class="text-right actions">
                                <div class="dropdown">
                                    <button class="btn btn-plain p-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg"  style="width:auto;height:20px;max-width: unset;" >
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <?php 
                                        if($is_customer){

                                        }else{
                                            ?>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('customers/add').'?email='.$sender_email.'&name='.$sender_name2 ?>" target="_blank" >Create Customer </a>
                                            <?php
                                        }
                                        ?>
                                        <a class="dropdown-item" href="<?php echo wcrm_admin_url('dashboard/inbox').'?srch='.$sender_email ?>" target="_blank"   >View Emails</a>
                                    </div>
                                </div>     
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


<?php ob_start(); ?>
    <script type="text/javascript" src="<?php echo plugins_url('wiise-crm').'/admin/js/moment.js' ?>" ></script>
    <script type="text/javascript" src="<?php echo plugins_url('wiise-crm').'/admin/js/bootstrap-datetimepicker.js' ?>" ></script>
    <script type="text/javascript">
        var inboxPageNum = <?php echo (intval(GET_Request('page')) > 0) ? GET_Request('page') : 1 ?> ;

        function init_inbox(){
             $('#btnSubmitFormInbox').on('click',function(e){
                if($('input[name="inbox_id[]"]:checked').length > 0){
                    action =  $('#formInbox').find('select[name="wcrm_action"]').val();
                    if(action == 'mark_inbox_read'){
                        yes_action  = function(){
                            $('#formInbox').submit();
                        }
                        no_action = function(){
                            $('#wcrmConfirmModal').modal('hide');
                        }
                        wcrmConfirm('<p>Mark Selected Items as Read?</p>','wiise CRM Inbox',yes_action,no_action);
                    }
                    if(action == 'mark_inbox_unread'){
                        yes_action  = function(){
                            $('#formInbox').submit();
                        }
                        no_action = function(){
                            $('#wcrmConfirmModal').modal('hide');
                        }
                        wcrmConfirm('<p>Mark Selected Items as Unread?</p>','wiise CRM Inbox',yes_action,no_action);
                    }
                    if(action == 'delete_selected_inbox'){
                        yes_action  = function(){
                            $('#formInbox').submit();
                        }
                        no_action = function(){
                            $('#wcrmConfirmModal').modal('hide');
                        }
                        wcrmConfirm('<p>Delete Selected Inbox?</p>','wiise CRM Inbox',yes_action,no_action);
                    }
                }else{
                   wcrmAlert('Please select an Item');
                }
                e.preventDefault();
            });

            $('input[name="checkAll"]').click(function (){
                $('input[name="inbox_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('[data-toggle="tooltip"]').tooltip();
            $(document).on('click', 'a[data-toggle="modal"]', function(e) {
                target = $(this).attr('data-target');
                if($(this).attr('data-target').indexOf('#inboxModal')!= -1){
                    inbox_id = target.replace('#inboxModal','');
                    $(this).closest('tr').removeClass('status-unread');
                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_inbox_read', id :  inbox_id, type: 'inbox'  });
                }
                e.preventDefault(); // optional, prevents the "#" from jumping to top
            });
            $('.inbox_link').children('td').click(function (){
                if(!$(this).hasClass('actions')){
                    inbox_id = $(this).parent('tr').attr('data-inbox_id');
                    if(inbox_id > 0){
                    }
                }
            });
            $('.btnMarkUnread').click(function (){
                inbox_id = $(this).attr('data-inbox_id');
                if(inbox_id > 0){
                    if(!$('tr[data-inbox_id="'+inbox_id+'"]').hasClass('status-unread')){
                        $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-read');
                        $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-unimportant');
                        $('tr[data-inbox_id="'+inbox_id+'"]').addClass('status-unread');
                        $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_inbox_unread', id :  inbox_id, type: 'inbox'  });
                    }
                }
            });

            $('.btnMarkUnimportant').click(function (){
                inbox_id = $(this).attr('data-inbox_id');
                if(inbox_id > 0){
                    if(!$('tr[data-inbox_id="'+inbox_id+'"]').hasClass('status-unimportant')){
                        $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-unread');
                        $('tr[data-inbox_id="'+inbox_id+'"]').removeClass('status-read');
                        $('tr[data-inbox_id="'+inbox_id+'"]').addClass('status-unimportant');
                        $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_inbox_unimportant', id :  inbox_id, type: 'inbox'  });
                    }
                }
            });


            $('.btnCreateCase').click(function (e){
                if(confirm('Create a Service Case?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=create_case_from_inbox&id=' ?>' + $(this).attr('data-inbox_id');
                }
                e.preventDefault();
            });
            $('.btnDeleteInbox').click(function (e){
                inbox_id = $(this).attr('data-inbox_id');
                yes_action = function (){
                    alert('<?php echo wcrm_admin_url().'?wcrm_action=delete_inbox&id=' ?>' + inbox_id);
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_inbox&id=' ?>' + inbox_id;
               }
                wcrmConfirm('Permanently Inbox? This will re add the inbox as long as it exits in the mail box','Confirm Delete Action',yes_action);
                                
                e.preventDefault();
            });

            $('.btnTrashInbox').click(function (e){
                inbox_id = $(this).attr('data-inbox_id');
                yes_action = function (){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=trash_inbox&id=' ?>' + inbox_id;
               }
                wcrmConfirm('Trash Inbox?','Confirm Trash Action',yes_action);
                                
                e.preventDefault();
            });
             $('#formForceDelete').on('submit',function(e){
                if(!confirm("Delete all inbox items.\nWarning: deleted items will be added again as long as they are in the mail box"))
                e.preventDefault();
            })

            $('#formMarkAllRead').on('submit',function(e){
                if(!confirm('Mark all inbox items as "Read"?')) e.preventDefault();
            })
            $('#formMarkALLUnread').on('submit',function(e){
                if(!confirm('Mark ALL items in inbox as Unread?'))e.preventDefault();
            })
            $('.pagination').find('a').click(function (e){
                $('#formInbox').html('<div class="text-center p-4"><img src="<?php echo wcrm_plugins_url() ?>admin/images/ajax-loader.gif" ></div>');

                url = $(this).attr('href');
                const params = new URL(url).searchParams;
                inboxPageNum = params.get("page");
                href = '<?php echo wcrm_admin_url('reload_inbox').'?read_status='.GET_Request('read_status').'&srch='.GET_Request('srch').'&page=' ?>'+inboxPageNum;
                $.get(href, function(data){
                    $('#formInbox').html(data); 
                    init_inbox();
                    initAddTaskFromInbox();
                    $('#modal_boxes > div').appendTo('body');
                });
                e.preventDefault();
            })
           
            $('.modal').on('shown.bs.modal', function (e) {
                $('.tooltip').remove();
            });
            $('#formInbox').find('table').find('tr').click(function(e){
                inbox_id = $(this).attr('data-inbox_id');
                if ($(e.target).closest('.actions').length) {
                    return; // stop if clicked inside .actions td
                }                
                $('#inboxModal'+inbox_id).modal("show");
                e.preventDefault();
            });
        }

        

        $(document).ready(function (){

            init_inbox();

        });
    </script>

<?php $foot_codes .= ob_get_clean() ?>