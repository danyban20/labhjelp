<?php
global $wpdb, $foot_codes, $head_codes, $wcrm_admins;

$pg_title   = 'Inbox Message';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('dashboard/inbox'), 'add_txt' => 'Back to Inbox']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$message_id  = GET_Request('id');
$message = get_post($message_id);


$sender_email   = trim(get_post_meta($message_id,'sender_email',true));
$sender_name   = trim(get_post_meta($message_id,'sender_name',true));

$decoded = imap_mime_header_decode($message->post_title);
$finalSubject = '';
foreach ($decoded as $part) {
$finalSubject .= $part->text;
}                           
$message->post_title = $finalSubject;
update_post_meta($message_id,'read_status','read');
$to_list = get_post_meta($message_id,'to_list',true);
if(!is_array($to_list)) $to_list = [];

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


    <div class="notification-bar"></div>
    <hr>
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label>Receiver</label>
                <div class="form-control form-control-sm"><?php echo implode(", ",$to_list); ?></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label>Date</label>
                <div class="form-control form-control-sm"><?php echo $message->post_date; ?></div>
            </div>
        </div>
    </div>
    <div class="form-group">
        <label>Sender</label>
        <div class="form-control form-control-sm"><?php echo $sender_name.'('.$sender_email.')'; ?></div>
    </div>
    <div class="form-group">
        <label>Subject</label>
        <div class="form-control form-control-sm"><?php echo $message->post_title ?></div>
    </div>
    <div class="form-group">
        <label>Message</label>
        <div class="form-control form-control-sm"><?php echo $message->post_content ?></div>
    </div>

<?php ob_start(); ?>
    <script type="text/javascript">



        $(document).ready(function (){


        });
    </script>

<?php $foot_codes .= ob_get_clean() ?>