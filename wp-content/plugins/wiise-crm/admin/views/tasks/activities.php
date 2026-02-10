<?php
$activity_ctr = 0;

$logged_user_level = wcrm_get_logged_user_level();


//echo print_r_pre($activities);

foreach($activities as $activity){

    if(gArrayItem($activity,'action') == 'added'){
        $task_creator_id = gArrayItem($activity,'admin_id');
    }
    //echo print_r_pre($activity);
    $activity_2 = $activity;
    $tmp_data   = wcrm_get_task_activity_template_data($activity,$task);

    $is_pinned = false;
    if($activity_ctr == 0) $is_pinned = true;

    if($is_pinned) $has_pinned = true;
    ob_start();
    $activity_2['is_activity'] = 1;
    include('activities-box-action-links.php');
    $action_dropdown = ob_get_clean();
        ?>
        <div class="activity activity-<?php echo $activity['ID'] ?> <?php echo ($activity['admin_id'] > 0) ? 'author-admin' : ' author-customer' ?> action-<?php echo $activity['action'] ?> <?php echo ($is_pinned) ? 'pinned' : '' ?>" >
            <div class="activity-item" data-action="<?php echo $activity['action'] ?>">
                <div class="icon">
                    <div data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>"><?php echo $tmp_data['icon'] ?></div>
                </div>
                <div class="detail">
                    <div class="title" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>">
                        <?php echo ($activity['email_sent']) ? '<img src="'.wcrm_plugins_url().'admin/images/icon/email-sent.svg" style="height:20px" >' : '<img src="'.wcrm_plugins_url().'admin/images/icon/admin-note.svg" style="height:20px" >'; ?>
                        <?php echo $tmp_data['title'] ?>
                    </div>
                    <div class="date" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>"><?php echo $tmp_data['date'] ?></div>
                    <div class="action">
                        <div class="dropdown">
                            <button class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#writeComment" data-activity_id="<?php echo $activity['ID'] ?>" data-activity_parent_id="<?php echo $activity['ID'] ?>">Comment</a>
                                <?php if($logged_user_level != 'contact'){ ?>
                                    <?php echo $action_dropdown ?>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                    <div class="teaser" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>">
                        <?php echo gArrayItem($tmp_data,'teaser') ?>
                    </div>
                </div>
                <div class="arrow">
                    <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $activity['ID'] ?>" >
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php
    $activity_id_2 = $activity['ID'];
    include('activities-box-complete_inspection.php');
    
    ob_start();
    $activity_2['comment_parent_id'] = $activity['ID'];
    include('activities-box-details.php');
    $details_4_html .= ob_get_clean();
    include('activities-edit-modal.php');

    $data       = $this->tasks_class->get_activities(['task_id' => $task_id, 'parent_id' => $activity['ID'], 'per_page' => 20]);
    $replies    = gArrayItem($data,'activities');
    foreach($replies as $reply){
        $activity_2 = $reply;
        $tmp_data   = wcrm_get_task_activity_template_data($reply, $task);
        ob_start();
        include('activities-box-action-links.php');
        $action_dropdown = ob_get_clean();
        ?>
        <div class="activity activity-<?php echo $reply['ID'] ?> reply <?php echo ($reply['admin_id'] > 0) ? 'author-admin' : ' author-customer' ?> "  data-action="<?php echo $reply['action'] ?>" >
            <div class="activity-item" data-action="<?php echo $reply['action'] ?>">
                <div class="icon">
                    <div data-toggle="openDetail" data-target="#detail<?php echo $reply['ID'] ?>"><?php echo $tmp_data['icon'] ?></div>
                </div>
                <div class="detail">
                    <div class="title" data-toggle="openDetail" data-target="#detail<?php echo $reply['ID'] ?>" data-toggle="openDetail" data-target="#detail<?php echo $reply['ID'] ?>">
                        <?php echo ($reply['email_sent']) ? '<img src="'.wcrm_plugins_url().'admin/images/icon/email-sent.svg" style="height:20px" >' : '<img src="'.wcrm_plugins_url().'admin/images/icon/admin-note.svg" style="height:20px" >'; ?>
                        <?php echo $tmp_data['title'] ?>
                    </div>
                    <div class="date" data-toggle="openDetail" data-target="#detail<?php echo $reply['ID'] ?>"><?php echo $tmp_data['date'] ?></div>
                    <div class="action">
                        <div class="dropdown">
                            <button class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></button>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item"  href="#" data-toggle="openActivityBox" data-target="#writeComment" data-activity_id="<?php echo $reply['ID'] ?>" data-activity_parent_id="<?php echo $activity['ID'] ?>" >Comment</a>
                                <?php if($logged_user_level != 'contact'){ ?>
                                    <?php echo $action_dropdown ?>
                                <?php } ?>
                            </div>
                        </div>                              
                    </div>
                    <div class="teaser" data-toggle="openDetail" data-target="#detail<?php echo $reply['ID'] ?>">
                        <?php echo gArrayItem($tmp_data,'teaser') ?>
                    </div>
                </div>
                <div class="arrow">
                    <a href="#" data-toggle="openDetail" data-target="#detail<?php echo $reply['ID'] ?>" >
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php 
        $activity_id_2 = $reply['ID'];
        include('activities-box-complete_inspection.php');

        ob_start();
        $activity_2['comment_parent_id'] = $activity['ID'];
        include('activities-box-details.php');
        $details_4_html .= ob_get_clean();
        include('activities-edit-modal.php');
    }
    $activity_ctr++;
}

?>
                    <div class="activity-action" id="wall_action" >
                        <div class="action-btn">
                            <div>
                                <button data-toggle="openWriteComment" data-target="#wall_write_comment" class="btn btn-secondary">Add Comment</button>
                                <div class="dropdown">
                                    <a href="#" class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item"  href="#" data-toggle="openWriteComment" data-target="#wall_write_comment">Comment</a>
                                        <?php echo $action_dropdown ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="collapse detailSubReply ml-0" id="wall_write_comment" data-parent_id="0">
                            <div class="card mb-0">
                                <div class="card-header position-relative">
                                    <h4 class="card-title mb-0">Write Comment</h4>
                                    <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="closeWriteComment" data-target="#wall_action"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                                </div>
                                <div class="card-body">                    
                                    <form method="post">
                                        <input type="hidden" name="wcrm_action" value="save_task_comment">
                                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                                        <input type="hidden" name="parent_id" value="">
                                        <div class="form-group">
                                            <textarea name="comments" class="form-control form-control-sm bg-white" style="min-height: 150px;"></textarea>
                                        </div>
                                        <?php 
                                        $customer_id = gArrayItem($task,'user_id');
                                        if($customer_id > 0){
                                            $user = get_user_by('ID',$customer_id,true);

                                            $reply_to_emails = json_decode(gArrayItem($task,'reply_to_emails'),true);
                                            if(!is_array($reply_to_emails))$reply_to_emails = [];

                                            $cc_emails = json_decode(gArrayItem($task,'cc_emails'),true);
                                            if(!is_array($cc_emails))$cc_emails = [];

                                            if(is_array($reply_to_emails) && count($reply_to_emails) > 0){
                                                $reply_to_emails   = wcrm_removeEmails($reply_to_emails,$user->user_email);
                                                if(is_array($cc_emails) && count($cc_emails) > 0){
                                                    $cc_emails   = wcrm_removeEmails($cc_emails,$reply_to_emails);
                                                    $cc_emails = array_merge($cc_emails,$reply_to_emails);
                                                }
                                            }
                                            ?>
                                            <?php if($logged_user_level != 'contact'){ ?>
                                                <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer (<?php echo $user->user_email ?>)</p>
                                                <?php
                                                if(count($cc_emails)>0){
                                                    ?>
                                                        <p><input type="checkbox" name="send_cc_email" value="1" checked> Send CC to <input type="text" name="cc_emails" class="form-control form-control-sm d-inline " style="width:calc(100% - 100px);font-size:12px" value="<?php echo implode(", ",$cc_emails) ?>" ></p>
                                                    <?php
                                                }
                                            }
                                        }
                                        ?>
                                        <div class="mt-0">
                                            <button class="btn btn-primary btn-sm" >Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

<?php

ob_start();
global $head_codes;
?>
<?php /*
*/ ?>

<?php
$head_codes = ob_get_clean();

ob_start();
global $foot_codes;
?>
<script type="text/javascript"> if(typeof jQuery == 'undefined') jQuery = $ </script>
<script src="<?php echo wcrm_plugins_url()?>/admin/plugins/bootstrap-autocomplete/bootstrap-autocomplete.js"></script>
<?php /*
*/ ?>
<script type="text/javascript">
    var panelTop;
    var activityOpened = false;
    var activityTarget;
    function calcProdSubTotal(obj){
        let parent  = $(obj).parent('td').parent('tr');
        qty         = parseInt(parent.find('input[name="prodQty[]"]').val());
        price       = parseFloat(parent.find('input[name="prodPrice[]"]').val());
        if(!isNaN(qty) && !isNaN(price)){
            amount      = wcrmNumberFormat(price * qty,2);    
        }else{
            amount = '&nbsp;';
        }
        
        parent.find('.prodAmount').html(amount);
    }
    function initMoreInspectionDate(){
        /*
        $('.datepicker1').datetimepicker({sideBySide: true, format: 'L', format: "DD-MM-YYYY", defaultDate: moment().add(1,'Days')});
        $('.timepicker1').datetimepicker({sideBySide: true, format : 'LT', format: 'HH:mm', defaultDate: moment().hours(8).minutes(0).seconds(0)});
        */

        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);

        flatpickr(".datepicker1", {
            dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>", // Date only
            defaultDate: tomorrow
        });

        flatpickr(".timepicker1", {
            enableTime: true,
            noCalendar: true, // Time only
            dateFormat: "H:i", // 12-hour format with AM/PM
            time_24hr: true, // Use 12-hour format
            defaultDate: '8:00'
        });

        flatpickr(".datepicker2", {
            dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>", // Date only
        });

        flatpickr(".timepicker3", {
            enableTime: true,
            noCalendar: true, // Time only
            dateFormat: "H:i", // 12-hour format with AM/PM
            time_24hr: true, // Use 12-hour format
        });

    }
    function initAddProduct(obj){
        $('.autocomplete').autoComplete({
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=autocomplete_addproduct' ?>'
            }
        });

        $('input[name="prodQty[]"]').on('change', function (){
            calcProdSubTotal(this);
        });
        $('input[name="prodPrice[]"]').on('change', function (){
            calcProdSubTotal(this);
        });

        $('.autocomplete').on('autocomplete.select', function (evt, item) {
            parent = $(this).parent('td').parent('tr');
            parent.find('input[name="prodId[]"]').val(item.value);
            parent.find('input[name="prodName[]"]').val(item.text);
            parent.find('input[name="prodQty[]"]').val('1');
            parent.find('input[name="prodPrice[]"]').val(item.price);
            parent.find('input[name="prodQty[]"]').trigger('change');
        });    
    }
    function removeProduct(obj){
        if(confirm('Remove Product?')){
            $(obj).parent('td').parent('tr').remove();
        }
        return false;
    }
    function removeMoreInspectionDate(obj){
        if(confirm('Remove date?')){
            $(obj).parent('div').remove();
        }
        return false;
    }
    $(document).ready(function (){
        initMoreInspectionDate();



        $('.btn-addProduct').click(function (e){
            html = '';
            html += '<tr>';
            html += '<td>';
            html += '<input type="hidden" name="prodId[]" class="form-control form-control-sm " >';
            html += '<input type="text" name="prodName[]" class="form-control form-control-sm autocomplete" autocomplete="off" >';
            html += '</td>';
            html += '<td><input type="text" name="prodQty[]" class="form-control form-control-sm" ></td>';
            html += '<td><input type="text" name="prodPrice[]" class="form-control form-control-sm " ></td>';
            html += '<td><span class="prodAmount" >0</span></td>';
            html += '<td class="text-right"><a href="#" onclick="return removeProduct(this)" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/trash-2.svg" ></a></td>'
            html += '</tr>';

            $('#addProducts').find('table.table-prod_quotes').find('tbody').append(html);
            initAddProduct();
            e.preventDefault();
        });

        $('.btn-addMoreInspectionDate').click(function (e){


            html = '<div class="row mb-2">';
            html += '<div class="col-5"><div><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/calendar-3.svg" ></a> <input name="inspection_date[]" class="form-control form-control-sm datepicker1" type="text"  ></div></div>';
            html += '<div class="col-5"><div><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/clock-2.svg" ></a> <input name="inspection_time[]" class="form-control form-control-sm timepicker1" type="text" ></div></div>';
            html += '<div class="col-2"><a href="#" onclick="return removeMoreInspectionDate(this)"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/trash-2.svg" ></a></div>';
            html += '</div>';

            $(html).insertBefore($(this).parent('div'));
            initMoreInspectionDate();

            e.preventDefault();

        });


        $('[data-toggle="openDetail"]').click(function (e){ 

            activityTarget = $(this).attr('data-target');

            if(!$(activityTarget).is(":visible")){

                panelTop =  $(activityTarget).offset().top;
                $('.details-3').hide();
                detail1_width = $('.details-1').width(); 
                detail1_width = Math.abs(detail1_width) * -1;
                $('.details-1').children('div').hide();
                $('.details-1').animate({'margin-left': detail1_width + 'px'},500,function (){ 
                    $('.details-4').fadeIn(100,function (){
                        $(activityTarget).find('[data-toggle="closeWriteComment"]').trigger('click');
                        $(activityTarget).slideDown(300);
                    }); 
                });
                $('.activityActionBoxes').find('.collapse').hide();

                triggerSticky();
                e.preventDefault();
            }else{
                $(activityTarget).find('a[data-toggle="closeDetail"]').trigger('click');
            }
        });

        $('a[data-toggle="closeDetail"]').click(function (e){
            $('.details-4').hide();
            $('.details-1').animate({'margin-left': "0px"},500,function (){ 
                $('.details-1').children('div').fadeIn(100);
                $('.details-3').fadeIn(100); 
            });
            $('.activityActionBoxes').find('.collapse').hide();
            triggerSticky();
            e.preventDefault();
        });



        $('[data-toggle="openWriteComment"]').click(function (e){ 

            activityTarget = $(this).attr('data-target');
            $(this).closest('.action-btn').children('div').hide();
            $(activityTarget).slideDown().promise().done(function (){
                if(activityTarget == '#wall_write_comment'){
                    $activities.scrollTop($activities[0].scrollHeight);
                }
            });

             triggerSticky(1);

            e.preventDefault();
        });
        $('[data-toggle="closeWriteComment"]').click(function (e){ 

            target = $(this).attr('data-target');
            $(target).find('.detailSubReply').hide();
            $(target).find('.action-btn').children('div').slideDown().promise().done(function (){
                    ps2.update();
            });

            e.preventDefault();
        });

        /*
        $('.activityActionBoxes').find('.collapse').on('show.bs.collapse', function (e) {

            parent_id = $(e).attr('data-activity_parent_id');
            alert(parent_id);
            // Hide other panels when one is shown
            
            $('.details-3').hide();
            $('.details-1').animate({'margin-left': "-25%"},500,function (){ $('.details-4').show(); });

            if(activityOpened) $('.activityActionBoxes').find('.collapse').not(this).collapse('hide');

            activityOpened = true;

        });

        $('.activityActionBoxes').find('.collapse').on('hide.bs.collapse', function () {
            // Hide other panels when one is shown
            $('.activityActionBoxes').find('.collapse').not(this).collapse('hide');

            $('.details-4').hide();
            $('.details-1').animate({'margin-left': "10px"},500,function (){ $('.details-3').show(); });
        });
        */

        $('[data-toggle="openActivityBox"]').click(function (e) {
            activity_id = $(this).attr('data-activity_id');
            $activity = $(".activity-"+activity_id);
            $target = $($(this).attr('data-target'));

            activity_parent_id = $(this).attr('data-activity_parent_id');
            if(typeof activity_parent_id != 'undefined' && activity_parent_id > 0) $target.find('input[name="parent_id"]').val(activity_parent_id);

            $('#activities').find('.collapse').not($target).collapse('hide');
            if($activity.hasClass('pinned')){
                $target.insertAfter($activity.next('.activity-spacer'));
            }else{
                $target.insertAfter($activity);    
            }
            
            $target.collapse('show');
            e.preventDefault();
        });

        $('[data-toggle="closeActivityBox"]').click(function (e) {
            $target = $($(this).attr('data-target'));
            $target.collapse('hide');
            e.preventDefault();
            ps2.update();
        });


        /*
        $('#activities').find('.collapse').on('shown.bs.collapse', function () {
                panelTop =  $(this).offset().top;
                $('html, body').animate({
                    scrollTop: panelTop - 150
                }, 100);


        });
        */

        $('#activities').find('.collapse').on('shown.bs.collapse', function () {
            ps2.update();

            targetOffset = $(this).prev().position().top + $activities.scrollTop() - 10;

            console.log(targetOffset);

            if($activities.hasClass('has_pinned')) targetOffset -= $activities.children('div:first-child').height() - 2;
            console.log($activities.children('div:first-child').height());

            console.log(targetOffset);

            $activities.animate({ scrollTop: targetOffset }, 200);
        });


        $('.btnAddCompleteTask').click(function (e){
            html = '';
            html += '<div class="form-group">';
            html += '<input type="text" name="completed_checklist[]" class="form-control form-control-sm" >';
            html += '</div>';
            $(this).parent('div').prev().append(html);
            e.preventDefault();
        });

        $('.btnAddTodoTask').click(function (e){
            html = '';
            html += '<div class="form-group">';
            html += '<input type="text" name="checklist[]" class="form-control form-control-sm" >';
            html += '</div>';
            $(this).parent('div').prev().append(html);
            e.preventDefault();
        });

    });
</script>
<?php
$foot_codes .= ob_get_clean();