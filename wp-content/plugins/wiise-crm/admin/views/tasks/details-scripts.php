    <script type="text/javascript">
        var topBoxesOffet;
        var ps1, ps2, ps3, ps4;
        var ps2pos;
        var $activities;
        var recurringTasksCtr = 1;
        var $updateCustomerModal = $('#updateCustomerModal<?php echo $task_id ?>');
        var customerID, companyID;
        var $addCustomerModal;
        var addTaskCustomerFieldIndex;
        var addCustomerFieldsWrap;

        function loadRecurringTasks(){

            $.get('<?php echo wcrm_admin_url().'?wcrm_action=get_other_recurring_tasks&task='.gArrayItem($task,'ID') ?>&pg=' + recurringTasksCtr + '&active=<?php echo $task_number ?>', function (d){
                $('#other_recurring_tasks').append(d);
            } );
            recurringTasksCtr++;
        }
        function triggerSticky(force = 0){
            if($activities.length > 0){
                if($(window).width() > 990 || force == 1){
                    scrollPos = $(window).scrollTop();
                    //console.log(scrollPos + '>=' + topBoxesOffet);
                    if (scrollPos >= topBoxesOffet) {
                        if(!$('body').hasClass('sticky')){
                            $('body').addClass('sticky');
                            $('.task_detail_wrap').children('div').children('.scrollwrap').each( function (){ $(this).css('width',$(this).parent('div').width()); });

                            //ps1 = new PerfectScrollbar('.task_detail_wrap .details-1');
                            ps2 = new PerfectScrollbar('#activities',{wheelPropagation: true});                    
                            //ps3 = new PerfectScrollbar('.task_detail_wrap .details-3');
                            //ps4 = new PerfectScrollbar('.task_detail_wrap .details-4');

                            if($activities.length > 0){
                                $activities.css('height','calc(100vh - 200px)');
                                $activities.scrollTop($activities[0].scrollHeight);
                            }
                        }
                    } else {

                        if($('body').hasClass('sticky')){
                            $('body').removeClass('sticky');
                            
                            $('.task_detail_wrap').children('div').children('.scrollwrap').css('width','unset');
                            if(typeof ps1 !== 'undefined') ps1.destroy();
                            if(typeof ps2 !== 'undefined') ps2.destroy();
                            if(typeof ps3 !== 'undefined') ps3.destroy();
                            if(typeof ps4 !== 'undefined') ps4.destroy();
                        }

                        let remainingHeight = $(window).height() - Math.max(0, ps2pos - $(window).scrollTop());
                        $activities.css('height',remainingHeight - 90 );
                    }
                    $('#activities').find('.activity:first-child').css('top',$activities.offset().top - $(window).scrollTop() - 2);
                    setTimeout( function (){$('#activities').find('.activity:first-child').css('width',$('#activities').width() ); }, 1000);

                    //ps2.update();       
                }     
            }
        }

        function initAddTaskCustomer(){
            $addCustomerModal = $('#addCustomerModal<?php echo $task['ID'] ?>');
            addTaskCustomerFieldIndex++;

            activeAddCustomerFieldIndex = addTaskCustomerFieldIndex;

            html = $addCustomerModal.find('#customer_field_template').html();
            html = html.replaceAll('%INDEX%',addTaskCustomerFieldIndex);
            $addCustomerModal.find('#customer_fields').append(html);

            $addCustomerFieldsWrap = $addCustomerModal.find('#customer_fields').find('#customer_field_wrap'+addTaskCustomerFieldIndex);

            $addCustomerModal.find('input[name="customer_email"]').on('keyup', function () {
                //if (syncing) return;

                let email = this.value; 
                addTaskUserID = 0;


                syncing = false;
            });

            $addCustomerModal.find('input[name="customer_email[]"]').on('change', function (){
                $.get("<?php echo wcrm_admin_url().'?wcrm_action=get_user_from_email&email='?>"+encodeURIComponent($(this).val()),function (data){
                    if(data.ID > 0){
                        addTaskUserID = data.ID;
                    }
                });
            });

            var baseUrl = '<?php echo wcrm_admin_url().'?wcrm_action=add_task_autocomplete' ?>';
            var params = [];

            $addCustomerModal.find('input[name="user_id[]"]').each(function () {
                if (this.value) {
                    params.push('exclude_users[]=' + encodeURIComponent(this.value));
                }
            });

            if (params.length) {
                baseUrl += '&' + params.join('&');
            }


            $addCustomerModal.find('input[name="search"]').autoComplete({
                resolverSettings: {
                    url:  baseUrl
                }
            });

            $addCustomerModal.find('.txtsearch').on('keyup',function (){
               
                var $lastEl = $addCustomerModal.find('input[name="user_id[]"]').last();
                let $wrapper = $lastEl.parent('div');


                if($(this).val()!= '') addTaskSearchVal = $(this).val();
                $wrapper.find('input[name="user_id[]"]').val(0);
                $wrapper.find('input[name="company_id[]"]').val(0);
                //$wrapper.find('input[name="customer_email"]').val('');
                //$wrapper.find('input[name="customer_firstname[]"]').val('');
                //$wrapper.find('input[name="customer_lastname[]"]').val('');
                $wrapper.find('input[name="company_name[]"]').val('');
                $wrapper.find('.dropdown_task_num').html('');
                $wrapper.find('input[name="customer_email[]"]').prop('readonly',false);

            });
            $addCustomerModal.find('input[name="search"]').on('autocomplete.select', function (evt, item) {

                var $lastEl = $addCustomerModal.find('input[name="user_id[]"]').last();
                let $wrapper = $lastEl.parent('div');



               
                console.log(item);
                if(typeof item == 'undefined'){
                    $addCustomerModal.find('input[name="customer_email[]"]').focus();
                }else{
                    if(item.value == 'new'){ 
                        //console.log('addTaskSearchVal = '+addTaskSearchVal);
                        $wrapper.find('input[name="customer_email[]"]').focus();
                        $wrapper.find('input[name="customer_email[]"]').val(addTaskSearchVal);
                    }else{
                        $wrapper.find('input[name="customer_email[]"]').prop('readonly',false);
                        addTaskUserID = item.value;
                        $wrapper.find('input[name="user_id[]"]').val(item.value);
                        $wrapper.find('input[name="customer_email[]"]').val(item.email);
                        $wrapper.find('input[name="customer_name[]"]').val(item.firstname+ ' '+item.lastname);
                        //$addTaskModal.find('input[name="customer_lastname"]').val(item.lastname);
                        $wrapper.find('input[name="company_id[]"]').val(item.company_id);

                        $wrapper.find('input[name="company_name[]"]').val(item.company_name);
                        if(item.company_id > 0){
                            $wrapper.find('.field_with_label').find('.label-new').hide();
                            $wrapper.find('.field_with_label').find('.label-existed').show();

                        }else{
                            $wrapper.find('.field_with_label').find('.label-new').show();
                            $wrapper.find('.field_with_label').find('.label-existed').hide();

                        }
                    }
                }
                $(this).val('');
            });   

            var baseUrl = '<?php echo wcrm_admin_url().'?wcrm_action=add_task_autocomplete' ?>';
            var params = [];

            $addCustomerModal.find('input[name="company_id[]"]').each(function () {
                if (this.value) {
                    params.push('exclude_companies[]=' + encodeURIComponent(this.value));
                }
            });

            if (params.length) {
                baseUrl += '&' + params.join('&');
            }

            $addCustomerModal.find('input[name="company_name[]"]').autoComplete({
                resolverSettings: {
                    url: baseUrl
               }
            });

           $addCustomerFieldsWrap.find('input[name="company_name[]"]').on('keyup',function (){
                let $wrapper = $(this).closest('.customer_field_wrap')
                if($(this).val() != '') addTaskSearchVal2 = $(this).val();
                $wrapper.find('input[name="company_id[]"]').val(0);

            });
            $addCustomerFieldsWrap.find('input[name="company_name[]"]').on('autocomplete.select', function (evt, item) {
                let $wrapper = $(this).closest('.customer_field_wrap')
                console.log(item);
                if(typeof item == 'undefined'){
                    $wrapper.find('input[name="customer_email[]"]').focus();
                }else{
                    if(item.value == 'new'){ 
                        $wrapper.find('input[name="company_name[]"]').focus();
                        $wrapper.find('input[name="company_name[]"]').val(addTaskSearchVal2);
                        $wrapper.find('.field_with_label').find('.label-new').show();
                        $wrapper.find('.field_with_label').find('.label-existed').hide();
                    }else{
                        $wrapper.find('input[name="company_id[]"]').val(item.company_id);
                        $wrapper.find('.field_with_label').find('.label-new').hide();
                        $wrapper.find('.field_with_label').find('.label-existed').show();
                    }
                }
            });   

            $addCustomerModal.find('.btnRemoveCustomer').click(function (){
                $addCustomerFieldsWrap = $(this).parent('div').parent('div');
                yes_action = function (){
                    $addCustomerFieldsWrap.remove();
                    $addCustomerModal.css('top','0');
                }
                wcrmConfirm('Remove this customer?','Confirm Action',yes_action);

            })

           
        }



        function initActivityScrolls(){

        }

        var ps_kpi;
        var activityID;
        $(document).ready(function (){

            $('.addCustomerModal').on('shown.bs.modal', function () {
               initAddTaskCustomer();
            });

            $('.addCustomerModal').find('.btnAddCustomer').click(function (){
                initAddTaskCustomer();

            });


            ps_kpi = new PerfectScrollbar('.topboxes .boxes');
            $(window).resize(function (){ ps_kpi.update(); });

            $('.page-container').css('height',$('body').height());

            $activities = $('.task_detail_wrap').children('.details-2').find('#activities');
            if($($activities).children('div').length > 0){
                $activity   = $($activities.children('div')[0]);
                $activity.css('width',$('#activities').width());
                //$activity.css('position','fixed');
                //$activity.css('z-index',1);
                $activity.css('top',$('#activities').offset().top);
                html        = '<div class="activity-spacer" style="height:'+(($activity.height()) + 2)+'px;margin-bottom:10px"></div>';
                $(html).insertAfter($activity);

                ps2pos  = $('.task_detail_wrap').children('.details-2').offset().top;
                let remainingHeight = $(window).height() - Math.max(0, ps2pos - $(window).scrollTop());
                $activities.css('height',remainingHeight - 90 );

                

            }
            $('.btnRemoveCustomer').click(function (){
                customerID = $(this).data('user_id');
                customer_name = $(this).data('customer_name');
                yes_action = function (){ 
                                window.location = '<?php echo wcrm_admin_url() ?>?wcrm_action=remove_task_customer&task_id=<?php echo $task_id ?>&&user_id= '+customerID+'&active_date=<?php echo $active_date ?>'; 
                            }
                wcrmConfirm('Remove customer "'+customer_name+'" from this case?','Confirm Action',yes_action);
            });
            $('.btnRemoveCompany').click(function (){
                companyID = $(this).data('company_id');
                company_name = $(this).data('company_name');
                yes_action = function (){ 
                                window.location = '<?php echo wcrm_admin_url() ?>?wcrm_action=remove_task_company&task_id=<?php echo $task_id ?>&&company_id= '+companyID+'&active_date=<?php echo $active_date ?>'; 
                            }
                wcrmConfirm('Remove company "'+company_name+'" from this case?','Confirm Action',yes_action);
            });

            if(typeof $activities != 'undefined' && $activities.length > 0){
                $activities.scrollTop($activities[0].scrollHeight);
            }
            
            
            <?php if(count($product_quotes) > 0){ ?>
                $('#product_quotes_box').appendTo('#product_quotes_holder');
            <?php } ?>

            $('#dropdownUpdateTaskType').on('click', function () {
                $dropdownToggle = $(this).next();
                $dropdownToggle.toggleClass('show');
                if ($dropdownToggle.hasClass('show')) {
                    $(this).find('i').removeClass('fa-angle-down').addClass('fa-angle-up');
                } else {
                    $(this).find('i').removeClass('fa-angle-up').addClass('fa-angle-down');
                }
            });

            $('#dropdownUpdateTaskType').next().find('.custom-dropdown-item').on('click', function () {
                $dropdownMenu       = $(this).parent('div');
                $dropdownToggle     = $dropdownMenu.prev();
                val                 = $(this).attr('data-value');
                val2                = $(this).text();

                if(confirm('Change task type to "'+val2+'"?')){
                    $('#formUpdateTaskType').find('input[name="service_type_id"]').val(val);
                    $('#formUpdateTaskType').submit();
                }else{
                    $dropdownMenu.removeClass('show');
                    $dropdownToggle.find('i').removeClass('fa-angle-up').addClass('fa-angle-down');
                }

                //$dropdownToggle.html($(this).text() + '<i class="fas fa-angle-down"></i>');
                //$dropdownToggle.css('color','#097BFF');

            });

            // Close dropdown when clicking outside
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.custom-dropdown').length) {
                    $('.custom-dropdown-menu').removeClass('show');
                    $('.custom-dropdown').find('i').removeClass('fa-angle-up').addClass('fa-angle-down');
                }
            });




            $('.gmail_quote').each(function (){
                $(this).prev('br').hide();
                $(this).next('br').hide();
            });

            $('.btnDeleteActivity').click(function (e){
                activityID = $(this).attr('data-id');
                yes_action = function (){
                    window.location = '<?php echo wcrm_admin_url('tasks').'?wcrm_action=archive_task_activity&id=' ?>' + activityID;
                }
                wcrmConfirm('<p>Delete this activity</p>','Confirm Action',yes_action)
                e.preventDefault();
            });
            $('.btnDeleteInspectionDate').click(function (e){
                ctr = $(this).attr('data-id');
                $('#deleteInspectionDateModal'+ctr).modal('show');
                e.preventDefault();
            });


            $('#updateTaskDetailsModal').find('select[name="admin_id"]').change(function (){
                if($(this).val() != <?php echo $logged_user_id ?> ){
                    $('#updateTaskDetailsModal').find('.is_private').hide();
                }else{
                    $('#updateTaskDetailsModal').find('.is_private').show();
                }
            });

           $('input[name="allday"]').click(function (){
                if($(this).is(":checked")){
                    $('.task_end_wrap').hide();
                }else{
                    $('.task_end_wrap').show();
                }
            });



            $('input[name="search_customer"]').autoComplete({
                resolverSettings: {
                    url: '<?php echo wcrm_admin_url().'?wcrm_action=add_task_autocomplete' ?>'
                }
            });

            $('input[name="search_customer"]').on('autocomplete.select', function (evt, item) {
                console.log(item);
                if(typeof item == 'undefined'){
                    $('input[name="customer_email"]').focus();
                }else{
                    if(item.value == 'new'){
                        $('input[name="user_id"]').val('new');
                        $('input[name="customer_email"]').focus();
                    }else{
                        $('input[name="customer_email"]').prop('readonly',true);

                        $('input[name="user_id"]').val(item.value);
                        $('input[name="customer_email"]').val(item.email);
                        $('input[name="customer_firstname"]').val(item.firstname);
                        $('input[name="customer_lastname"]').val(item.lastname);
                        $('input[name="company_id"]').val(item.company_id);
                        $('input[name="company_name"]').val(item.company_name);
                    }
                }
            });    

            $('#updateCustomerModal').on('shown.bs.modal', function (e) {
                $updateCustomerModal.find('input[name="search"]').val('');
                $updateCustomerModal.find('input[name="user_id"]').val(<?php echo gArrayItem($task,'user_id') ?>);
                $updateCustomerModal.find('input[name="customer_email"]').val('<?php echo $customer_email ?>');
                $updateCustomerModal.find('input[name="customer_firstname"]').val('<?php echo $customer_firstname ?>');
                $updateCustomerModal.find('input[name="customer_lastname"]').val('<?php echo $customer_lastname ?>');
                $updateCustomerModal.find('input[name="company_id"]').val(<?php echo gArrayItem($task,'company_id') ?>);
                $updateCustomerModal.find('input[name="company_name"]').val('<?php echo $company_name ?>');
            });

            $('.btnUpdateTaskDetail').click(function (){
                $('#updateTaskDetailsModal').modal('show');
            });

            $('.btnArchiveTask').click(function (e){
                window.location = '<?php echo wcrm_admin_url().'?wcrm_action=archive_task&id='.gArrayItem($task,'ID') ?>' ;
                e.preventDefault();
            });
            $('.btnForceDeleteTask').click(function (e){
    
                deleteTaskID = $(this).attr('data-task_id');
                yes_action = function (){
                    yes_action2 = function (){  
                        window.location = '<?php echo wcrm_admin_url().'?wcrm_action=force_delete_task&id=' ?>'+deleteTaskID; 
                    }
                    setTimeout(function (){
                        wcrmConfirm('Are you sure you want to delete the task permanently<br><div style="font-size:12px">(The task is already archieved and cannot be restored)</div>','Permanently Delete Task',yes_action2)},500);
                    $wcrmConfirmModal.find('.btn-ok').html('DELETE');
                    
                }
                wcrmConfirm('Do you want to permanently delete the task?','Delete task',yes_action);
                e.preventDefault();
            });

            $('.btnCompleteTask').click(function (e){
                smallTaskID = $(this).attr('data-task_id');
                $('#completeTaskModal' + smallTaskID).modal('show');
                wcrmConfirm('Mark This Task as Completed?','confirm Action',yes_action);
                e.preventDefault();
            });       
            $('.btnMarkPending').click(function (e){
                smallTaskID = $(this).attr('data-task_id');
                yes_action = function (){
                     $('#formMarkPending'+smallTaskID).submit();
                }
                wcrmConfirm('Mark This Task as Pending?','confirm Action',yes_action);
                e.preventDefault();
            });   
            topBoxesOffet = $('.topboxes').offset().top;
            $(window).on('scroll', function () {
                triggerSticky();
            });

            $(window).on("resize", function () {
                triggerSticky();    
            });

            triggerSticky();

            loadRecurringTasks();
            
            $('#formUpdateCustomer').on('submit',function (e){

                do_save = function (){
                    $.post('<?php echo wcrm_admin_url().'?isajax=1' ?>',$('#formUpdateCustomer').serialize(), function (data){
                        $('#updateCustomerModal<?php echo $task_id ?>').find('.modal-body').html(data);
                        $('#updateCustomerModal<?php echo $task_id ?>').modal('show');
                        //setTimeout(function (){window.location = window.location},2000);
                    });
                }
                dont_save = function(){
                    $updateCustomerModal.modal('hide');
                } 

                user_id = $(this).find('input[name="user_id"]').val();
                firstname = $(this).find('input[name="customer_firstname"]').val();
                lastname = $(this).find('input[name="customer_lastname"]').val();
                email = $(this).find('input[name="customer_email"]').val();

                if(parseInt(user_id) > 0 || parseInt(addTaskUserID) > 0){
                    do_save();
                }else{
                    if((firstname != '' || lastname != '') && email != ''){
                        $('#updateCustomerModal<?php echo $task_id ?>').modal('hide');
                        wcrmConfirm('You are about to create a new user named "'+firstname+' '+lastname+'" with the email "'+email+'"<br>Continue?','Create new Customer',do_save,dont_save);
                    }else{
                        do_save();

                    }
                }

                e.preventDefault();
            });

            $('.btnUpdateStatus').click(function (e) {
                e.preventDefault();

                // preserve clicked button
                var $btn = $(this);

                // shared variables (accessible everywhere below)
                var task_id         = $btn.data('task_id');
                var newstatus       = $btn.data('status');
                var newstatuslabel  = $btn.html();

                var $dropdownStatus = $(this).closest('.dropdown-status');

                var yes_action = function () {

                    var postdata = {
                        wcrm_action : 'update_task_details',
                        active_date : $btn.data('active_date'),
                        task_num    : $btn.data('task_number'),
                        task_id     : task_id,
                        status      : newstatus
                    };

                    $dropdownStatus.find('.btn')
                        .html('<img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif"> Updating...');

                    $.post('<?php echo wcrm_admin_url() ?>?isajax=1', postdata, function (data) {

                        if (data.success == 1) {

                            $dropdownStatus.find('.btn').html(
                                '<span class="status-badge status-' + newstatus + '">' +
                                newstatuslabel +
                                '</span>'
                            );

                            wcrmShowNotification(
                                '<div class="alert alert-success">' +
                                data.success_msg +
                                ' <span class="btnCloseNotification">&times;</span></div>'
                            );

                        } else {

                            // rollback safely
                            $dropdownStatus.find('.btn').html(oldstatus);

                            wcrmShowNotification(
                                '<div class="alert alert-danger">' +
                                data.error_msg +
                                ' <span class="btnCloseNotification">&times;</span></div>'
                            );
                        }
                    });
                };

                wcrmConfirm(
                    'Confirm Action',
                    'Update status to "' + newstatus + '"?',
                    yes_action
                );
            });


        });
    </script>
