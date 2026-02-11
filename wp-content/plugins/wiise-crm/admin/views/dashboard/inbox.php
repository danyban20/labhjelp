<?php

$pg_title   = 'Inbox';
//wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => '#', 'add_txt' => '<i class="fa fa-plus" ></i> Add New Case', 'add_attr' => 'data-target="#addServiceModal" data-toggle="modal"']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

ob_start();
?>
<link type="text/css" rel="stylesheet" href="<?php echo plugins_url('wiise-crm').'/admin/css/bootstrap-datetimepicker.min.css' ?>">

<style>
    .tasks_list tr.status-unread{
        font-weight:bold !important
    }
    .tasks_list tr.status-unread .actions{
        font-weight: normal !important;
    }


    .inbox_link{
        cursor: pointer;
    }

    .table-wcrm  tr td{
        position: relative;
        background-color: transparent;
        transition: background-color 0.5s ease;
    }
    .table-wcrm  tr td.arrow {
        vertical-align: middle;
        width: 15px;
    }
    .table-wcrm  tr td:hover .arrow{
        background-color: #E2F2FE;
    }
    .table-wcrm  tr td.arrow i{
        opacity: 0; /* Initially hidden */
        visibility: hidden; /* Prevent it from affecting layout */
        transition: opacity 0.5s ease, visibility 0.5s ease;
        color:#fff;
        font-size:16px;
    }
    .table-wcrm  tr:hover td.arrow i{
        opacity: 1; /* Fully visible */
        visibility: visible; /* Ensure it appears */
        color:#fff;
    }

    .table-wcrm tr td{
        padding-top:2px;
        padding-bottom: 2px;
        color:#000;
    }
    .table-wcrm tr td a{
        color:#000;
    }
    .table-wcrm tbody td .status-badge{
        padding-top:3px;
        padding-bottom: 3px;
    }

    .table-wcrm  tr td > div{
        max-height:20px !important;
        overflow: hidden;
    }
    .table-wcrm tr td .dropdown{
        overflow: visible;
    }

    .table-wcrm tr td .dropdown .btn{
        padding-top:2px;
        padding-bottom: 2px;
    }

    .table-wcrm tr td .fa-suitcase{
        font-size:16px;
        background-color: transparent !important;
        color:#999 !important;
    }
    .table-wcrm tr td .fa-suitcase.status-case-created{
        color:#358100 !important;
    }

    .table-wcrm tr.status-unread td{
        font-weight: bold;
    }
    .table-wcrm tr.status-unimportant td, .table-wcrm tr.status-unimportant td > div > a, 
    .table-wcrm tr.status-unimportant td .fa-suitcase, 
    .table-wcrm tr.status-task_created td,
    .table-wcrm tr.status-task_created td >div > a{
        color:#ccc !important;
    }

    .table-wcrm tr.status-unread td .btnMarkUnread{
        display: none;
    }

    .table-wcrm tr td .subject{
      white-space: nowrap; /* Prevent the text from wrapping */
      overflow: hidden; /* Hide overflow text */
      text-overflow: ellipsis; /* Add "..." at the end if the text overflows */
      max-width: 300px;
      me
    }

    .flag-critical{
        color:#ff0000;
    }
    .flag-high{
        color:#FD780D;
    }
    .flag-medium{
        color:#FFF0CC;
    }
    .flag-normal{
        color:#999;
    }
    .admin-initials{
        width:18px;
        height:18px;
        line-height: 18px;
        border-radius: 18px;
        font-size:10px;
    }

</style>
<?php 
$head_codes = ob_get_clean();
?>

    <h2 class="mb-4 pg_title"><?php echo $pg_title.' '.$total_unread ?>
    <a href="<?php echo wcrm_admin_url('dashboard/inbox')?>?read_status=unread" class="btn btn-secondary btn-sm"><?php echo $total_unread ?> unread</a>
    <a href="<?php echo wcrm_admin_url('dashboard/inbox')?>?read_status=all" class="btn btn-secondary btn-sm"><?php echo $total_all ?> all</a>
        
    </h2>

    <div class="notification-bar"></div>
    <hr>
    <form method="get">
        <input type="hidden" name="page" value="<?php echo $pgname ?>">
        <div class="form-group">
             <input type="text" name="srch" value="<?php echo GET_Request('srch') ?>" placeholder="Search inbox" class="form-control form-control-sm d-inline w-auto" >
            <button class="btn btn-secondary btn-sm" type="submit">Search</button>
        </div>
    </form>
    <?php
    // Example:
    ?>
    <form method="post" id="formInbox" style="overflow:auto">
        <?php //include('inbox-ajax-content.php'); ?>
    </form>
    <?php if ($wcrm_logged_user_role == 'superadmin' || $wcrm_logged_user_role == 'developer') { ?>
        <form method="post" id="formForceDelete" class="d-inline">
            <input type="hidden" name="wcrm_action" value="force_delete_all_inbox">
            <button type="submit" class="btn btn-secondary btn-sm mb-2" id="btnForceDeleteALl">Force Delete all Inbox items</button>
        </form>
    <?php } ?>
    <?php if ($wcrm_logged_user_role == 'superadmin' || $wcrm_logged_user_role == 'developer') { ?>
        <form method="post" id="formMarkAllRead" class="d-inline">
            <input type="hidden" name="wcrm_action" value="mark_all_inbox_read">
            <button type="submit" class="btn btn-secondary btn-sm mb-2" id="btnMarkALLRead">Mark all Inbox as read</button>
        </form>
    <?php } ?>
    <?php if ($wcrm_logged_user_role == 'superadmin' || $wcrm_logged_user_role == 'developer') { ?>
        <form method="post" id="formMarkALLUnread" class="d-inline">
            <input type="hidden" name="wcrm_action" value="mark_all_inbox_unread">
            <button type="submit" class="btn btn-secondary btn-sm mb-2" id="btnMarkAllUnread">Mark all Inbox as unread</button>
        </form>
    <?php } ?>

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
                if ($(e.target).closest('input[type="checkbox"]').length) {
                    return; // stop if clicked inside .actions td
                }                
                $('#inboxModal'+inbox_id).modal("show");
                e.preventDefault();
            });
        }

        

        load_inbox = function (force = 0){
            $.get('<?php echo wcrm_admin_url('reload_inbox').'?read_status='.GET_Request('read_status').'&srch='.GET_Request('srch').'&page=' ?>'+ inboxPageNum,function(data){ 
                if(data.has_new == 1 || force == 1){
                    $('#formInbox').html(data.html); 
                    init_inbox();
                    initAddTaskFromInbox();
                    $('#modal_boxes .modal').appendTo('body');
                }
            });
        }
        $(document).ready(function (){

            init_inbox();
            load_inbox(1);
            setInterval(function (){
                load_inbox();
            },30000);

        });
    </script>

<?php $foot_codes .= ob_get_clean() ?>