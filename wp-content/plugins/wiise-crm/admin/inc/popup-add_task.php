<?php
global $wcrm_configs;


$task_status = gArrayItem($wcrm_configs,'task_status');
if(!is_array($task_status)) $task_status = [];

$logged_user_id = get_current_user_id();
?>
<div class="modal fade" id="addTaskModal" tabindex="-1" aria-labelledby="addTaskModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<?php include('forms/add_task.php'); ?>
	</div>
</div>




<script type="text/javascript">
    var addTaskSearchResult2 = new Array();
    var inboxId;
    var SE_DateFields = '';
    var $customerFieldsWrap;
    var customerFieldIndex = 0;
    var activeCustomerFieldIndex;
    function showHideTimeFields(suffix = ''){
        console.log('suffix = '+suffix);
        start_date = $('#start_date_'+suffix).val();
        end_date = $('#end_date_'+suffix).val();
        console.log('start_date = '+start_date +"\n"+'end_date='+end_date);

        $('.task_time_wrap').hide();
        if( start_date != '' ){
            if(end_date == ''){
                $('.task_time_wrap').show();
            }else{
                if(start_date == end_date){
                    $('.task_time_wrap').show();
                    $('.task_time_wrap2').show();


                }else{
                    $('.task_time_wrap').show();
                    $('.chkAllDay').click();
                    $('.task_time_wrap2').hide();
                }
            }
        }
    }
    function showAddTask(){
        let $form = $addTaskModal.find('form');

        init_customer_fields();

        customerFieldIndex - 0;
        $addTaskModal.find('#customer_fields').html('');
        init_customer_fields();
        
        $("#formAddSingleTask").find('select[name="start_time_hr"]').val('08');
        $("#formAddSingleTask").find('select[name="end_time_hr"]').val('12');
        $addTaskModal.find('input[name="search"]').closest('.form-group').show();
        $addTaskModal.find('input[name="search2"]').closest('.col-md-6').show();
        $form.find('input[name="task_id"]').val('');
        $form.find('select[name="task_num"]').val('');
        $form.find('input[name="user_id"]').val('');
        $form.find('input[name="company_id"]').val('');
        $form.find('input[type="text"]').val('');
        $form.find('textarea').val('');
        $form.find('select[name="admin_id"]').prop('selectedIndex',0);
        $form.find('select[name="service_type"]').prop('selectedIndex',0);
        $form.find('select[name="recur_every"]').prop('selectedIndex',0);
        $form.find('select[name="recur_every_month1"]').prop('selectedIndex',0);
        $form.find('select[name="recur_every_month2"]').prop('selectedIndex',0);
        $form.find('select[name="recur_every_dayofweek"]').prop('selectedIndex',0);
        $form.find('select[name="admin_id"]').val('<?php echo $logged_user_id ?>');
        $form.find('.is_private').show();

        $form.find('.field_with_label').find('.label').hide();

        $addTaskModal.find('input[name="is_recurring"]').prop('checked',false);
        $addTaskModal.find('.date_type.recurring').hide();

        $addTaskModal.find('.task_time_wrap2').hide();
        $addTaskModal.find('.error_msgs').html('');
        $addTaskModal.find('.todo_tasks_default').show();
        $addTaskModal.find('.todo_tasks_default').find('input[type="checkbox"]').prop('checked',false);
        $addTaskModal.find('.todo_tasks').html('');
        $addTaskModal.find('.modal-title').html('Add New Task');
        $addTaskModal.find('.btnBack').show();
        $addTaskModal.find('.btnBack').trigger('click');
        $addTaskModal.find('.btnSaveTask').html('Create Task');
        $addTaskModal.modal('show',{
          backdrop: 'static',
          keyboard: false // Prevent closing with 'Esc' key
        });

        suffixes = ['single','recurring','holiday','details','calendar'];

        for(i = 0; i < suffixes.length; i++){
            $('#start_date_'+suffixes[i]).on('change',function (){
                suffix = $(this).attr('data-suffix');
                $('#end_date_single').val($(this).val());

                showHideTimeFields(suffix);
            });
            $('#end_date_'+suffixes[i]).on('change',function (){
                suffix = $(this).attr('data-suffix');
                showHideTimeFields(suffix);
            });
        }
        
    }

    function showEditTask(task_id){

        $.get('<?php echo wcrm_admin_url().'?wcrm_action=get_task_info_json&task_id=' ?>' + task_id, function (data){

            console.log(data);
            if(typeof data.ID != 'undefined'){


                $addTaskModal.find('input[name="subject"]').val(data.subject);
                $addTaskModal.find('input[name="task_id"]').val(data.ID);
                $addTaskModal.find('input[name="user_id"]').val(data.user_id);
                $addTaskModal.find('input[name="company_id"]').val(data.company_id);
                $addTaskModal.find('select[name="admin_id"]').val(data.admin_id);
                $addTaskModal.find('input[name="task_id"]').val(data.task_id);
                $addTaskModal.find('select[name="service_type_id"]').val(data.service_type_id);
                $addTaskModal.find('textarea[name="comment"]').val(data.description);
                $addTaskModal.find('.todo_tasks_default').hide();
                $addTaskModal.find('.todo_tasks_default').find('input[type="checkbox"]').prop('checked',false);
                $addTaskModal.find('input[name="search2"]').closest('.col-md-6').hide();
                $addTaskModal.find('.btnSaveTask').html('Update Task');
                $addTaskModal.find('.error_msgs').html('');


                $addTaskModal.find('input[name="customer_name"]').val(data.user_firstname + ' ' + data.user_lastname);
                $addTaskModal.find('input[name="company_name"]').val(data.company_name);

                if(data.task_type == 'recurring'){
                    $addTaskModal.find('select[name="recur_every"]').val(data.recurring_data.recur_every);
                    $addTaskModal.find('input[name="recur_every_dayofyear"]').val(data.recurring_data.dayofyear);
                    $addTaskModal.find('select[name="recur_every_dayofweek"]').val(data.recurring_data.dayofweek);
                    $addTaskModal.find('select[name="recur_every_month1"]').val(data.recurring_data.dayofmonth1);
                    $addTaskModal.find('select[name="recur_every_month2"]').val(data.recurring_data.dayofmonth2);
                    $addTaskModal.find('select[name="recur_every"]').trigger('change');

                    if(data.allday == '1'){
                        //$addTaskModal.find('input[name="allday"]').prop('checked',true);
                        $addTaskModal.find('.chkAllDay"]').trigger('click');
                    }else{
                        start_time = data.recurring_data.start_time.split('T')[1];
                        $addTaskModal.find('select[name="start_time_hr"]').val(start_time.split(':')[0]);
                        $addTaskModal.find('select[name="start_time_min"]').val(start_time.split(':')[1]);

                        end_time = data.recurring_data.end_time.split('T')[1];
                        $addTaskModal.find('select[name="end_time_hr"]').val(end_time.split(':')[0]);
                        $addTaskModal.find('select[name="end_time_min"]').val(end_time.split(':')[1]);
                    }

                }


                if(data.task_type == 'single'){
                    date_start = new Date(data.start);
                    $addTaskModal.find('input[name="start_date"]').val(date_start.toISOString().split('T')[0]);
                    
                    if(data.allday == '1'){
                        $addTaskModal.find('.chkAllDay').trigger('click');
                    }else{
                        time_start_hr = date_start.getHours();
                        if(time_start_hr < 10) time_start_hr = '0'+time_start_hr;

                        time_start_min = date_start.getMinutes();
                        if(time_start_min < 10) time_start_min = '0'+time_start_min;

                        $addTaskModal.find('select[name="start_time_hr"]').val(time_start_hr);
                        $addTaskModal.find('select[name="start_time_min"]').val(time_start_min);

                        date_end = new Date(data.end);
                        time_end_hr = date_end.getHours();
                        if(time_end_hr < 10) time_end_hr = '0'+time_end_hr;

                        time_end_min = date_end.getMinutes();
                        if(time_end_min < 10) time_end_min = '0'+time_end_min;

                        $addTaskModal.find('input[name="end_date"]').val(date_end.toISOString().split('T')[0]);
                        $addTaskModal.find('select[name="end_time_hr"]').val(time_end_hr);
                        $addTaskModal.find('select[name="end_time_min"]').val(time_end_min);

                    }
                }

                if(data.tasks.length > 0){
                    html = '';
                    for(i = 0; i < data.tasks.length; i++){
                         html += '<div class="mb-2"><input type="checkbox" name="checklist[]" value="'+data.tasks[i]+'" checked > <span st[oyt90567807tyle="vertical-align:top;line-height:1">'+data.tasks[i]+'</span></div>';
                    }
                    $addTaskModal.find('.todo_tasks').html(html);
                }

                $addTaskModal.find('.modal-title').html('Edit Task');
                $addTaskModal.find('.btnBack').hide();
                $addTaskModal.find('a[data-task_type="'+data.task_type+'"]').trigger('click');

                $addTaskModal.modal('show',{
                  backdrop: 'static',
                  keyboard: false // Prevent closing with 'Esc' key
                });
            }else{
                alert('Invalid Task');
            }
        });

    }

    function init_customer_fields(){
        customerFieldIndex++;

        activeCustomerFieldIndex = customerFieldIndex;

        html = $('#customer_field_template').html();
        html = html.replaceAll('%INDEX%',customerFieldIndex);
        $addTaskModal.find('#customer_fields').append(html);

        $customerFieldsWrap = $addTaskModal.find('#customer_fields').find('#customer_field_wrap'+customerFieldIndex);

        $addTaskModal.find('input[name="customer_email"]').on('keyup', function () {
            //if (syncing) return;

            let email = this.value; 
            addTaskUserID = 0;

            $('#addTaskModal input[name="search"]')
                .val(email)
                .trigger('keyup')
                .trigger('autocomplete.search', email); // ✅ CORRECT EVENT

            syncing = false;
        });

        $addTaskModal.find('input[name="customer_email[]"]').on('change', function (){
            $.get("<?php echo wcrm_admin_url().'?wcrm_action=get_user_from_email&email='?>"+encodeURIComponent($(this).val()),function (data){
                if(data.ID > 0){
                    addTaskUserID = data.ID;
                }
            });
        });

        var baseUrl = '<?php echo wcrm_admin_url().'?wcrm_action=add_task_autocomplete' ?>';
        var params = [];

        $addTaskModal.find('input[name="user_id[]"]').each(function () {
            if (this.value) {
                params.push('exclude_users[]=' + encodeURIComponent(this.value));
            }
        });

        if (params.length) {
            baseUrl += '&' + params.join('&');
        }


        $addTaskModal.find('input[name="search"]').autoComplete({
            resolverSettings: {
                url:  baseUrl
            }
        });

        $addTaskModal.find('.txtsearch').on('keyup',function (){
           
            var $lastEl = $addTaskModal.find('input[name="user_id[]"]').last();
            let $wrapper = $lastEl.parent('div');


            $addTaskModal.find('input[name="task_id"]').val(0);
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
        $addTaskModal.find('input[name="search"]').on('autocomplete.select', function (evt, item) {

            var $lastEl = $addTaskModal.find('input[name="user_id[]"]').last();
            let $wrapper = $lastEl.parent('div');



           
            console.log(item);
            if(typeof item == 'undefined'){
                $addTaskModal.find('input[name="customer_email[]"]').focus();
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

        $addTaskModal.find('input[name="company_id[]"]').each(function () {
            if (this.value) {
                params.push('exclude_companies[]=' + encodeURIComponent(this.value));
            }
        });

        if (params.length) {
            baseUrl += '&' + params.join('&');
        }

        $addTaskModal.find('input[name="company_name[]"]').autoComplete({
            resolverSettings: {
                url: baseUrl
           }
        });

       $customerFieldsWrap.find('input[name="company_name[]"]').on('keyup',function (){
            let $wrapper = $(this).closest('.customer_field_wrap')
            if($(this).val() != '') addTaskSearchVal2 = $(this).val();
            $wrapper.find('input[name="company_id[]"]').val(0);

        });
        $customerFieldsWrap.find('input[name="company_name[]"]').on('autocomplete.select', function (evt, item) {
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

        $addTaskModal.find('.btnRemoveCustomer').click(function (){
            $customerFieldsWrap = $(this).parent('div').parent('div');
            yes_action = function (){
                $customerFieldsWrap.remove();
                $addTaskModal.css('top','0');
            }
            wcrmConfirm('Remove this customer?','Confirm Action',yes_action);

        })

       
    }


    function removeAddTaskTask(obj){
        if(confirm('Remove task?')) $(obj).parent('div').remove();
        return false
    }
    function closeTaskForm(refresh){
        if($addTaskModal.find('input[name="task_id"]').val() > 0){
            $addTaskModal.modal('hide');
        }else{
            $addTaskModal.modal('hide');
        }

    }

    var $addTaskModal;
    var addTaskSearchVal;
    var addTaskSearchVal2;
    var addingFromInbox;
    var addingTaskFromCalendar;
    var addedTaskData;
    var addTaskUserID;
    var addTaskform;
    var to_email_tags = [];
    var cc_email_tags = [];
    var input;
    var hidden;
    var addTaskUser

    var SE_DateField;
    function remove_SE_DateField(obj){
         SE_DateField = obj
        yes_action = function (){
            $(SE_DateField).parent('div').remove();
        }
        wcrmConfirm("Remove this Date?","Confirm Action",yes_action);
    }

    $(document).ready(function (){

        SE_DateFields = $('#SE_DateFields').html();

        $('.btnAddDate_SE').click(function (){
            let t = '<div style="position:relative">';
            t += SE_DateFields;
            t += '<a href="#" onclick="remove_SE_DateField(this)" >';
            t += '<i class="fa fa-trash" style="position:absolute;top:0;right:0"></i>';
            t += '</a></div>';
            $('#SE_DateFields').append(t);

            flatpickr(".create_task_datepicker", {
                dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>",
                clickOpens: true,
                closeOnSelect: true,
                firstDayOfWeek: 1,
                onChange: function(selectedDates, dateStr, instance) {
                    var suffix = instance.element.dataset.suffix;
                        showHideTimeFields(suffix);
                    }                
            });            
        });

    	<?php /*
        flatpickr(".dayofmonthpicker", {
            dateFormat: "n", // Date only
		    onReady: function(selectedDates, dateStr, instance) {
		        instance.input.value = ""; // Clear input field
			    instance.calendarContainer.classList.add("dayofmonth-picker");
			    instance.setDate("2023-01-01", false);
			}            
        });
        */?>

    	$addTaskModal = $('#addTaskModal');

        $('.btnAddTask').click(function (e){
            showAddTask();
            e.preventDefault();
        });
        $('.btnEditTask').click(function (e){
            task_id = $(this).attr('data-task_id');
            showEditTask(task_id);
            e.preventDefault();
        });

        $('.btnCloseTaskForm').click(function (e){
            closeTaskForm();
            e.preventDefault();
        });

        $addTaskModal.find('.btnSetTaskType').click(function (){
            task_type = $(this).attr('data-task_type');
            $addTaskModal.find('.step1').hide();
            $addTaskModal.find('.task_type').hide();
            $addTaskModal.find('.'+task_type).show();

            if(task_type == 'holiday'){
                $addTaskModal.find('.holiday').find('input[name="subject"]').val('Hjemmekontor');
                $addTaskModal.find('#addTaskModalLabel').html('Add Availability to Calender');
                $addTaskModal.find('.btnSaveTask').html('Add Plan');

            }else{
                $addTaskModal.find('#addTaskModalLabel').html('Add Single Service Task');
                $addTaskModal.find('.btnSaveTask').html('Create Task');

            }

        });
        $addTaskModal.find('.btnAddCustomer').click(function (){
            init_customer_fields();

        });

        $addTaskModal.find('input[name="is_recurring"]').click(function (){
            if($(this).is(":checked")){
                $addTaskModal.find('.date_type_single').hide();
                $addTaskModal.find('.date_type_recurring').show();
            }else{
                $addTaskModal.find('.date_type_single').show();
                $addTaskModal.find('.date_type_recurring').hide();
            }
        });

        $addTaskModal.find('.btnBack').click(function (){
            $addTaskModal.find('.task_type').hide();
            $addTaskModal.find('.step1').show();
        });

        var  syncing = true;

        $addTaskModal.find('input[name="search_SE"]').on('autocomplete.select', function (evt, item) {
            console.log(item);
            if(typeof item == 'undefined'){
                $addTaskModal.find('input[name="customer_email"]').focus();
            }else{
                if(item.value == 'new'){ 
                    //console.log('addTaskSearchVal = '+addTaskSearchVal);
                    $addTaskModal.find('input[name="customer_email"]').focus();
                    $addTaskModal.find('input[name="customer_email"]').val(addTaskSearchVal);
                }else{
                    $addTaskModal.find('input[name="customer_email"]').prop('readonly',false);

                    $addTaskModal.find('input[name="user_id"]').val(item.value);
                    $addTaskModal.find('input[name="customer_email"]').val(item.email);
                    $addTaskModal.find('input[name="customer_name"]').val(item.firstname+ ' '+item.lastname);
                    //$addTaskModal.find('input[name="customer_lastname"]').val(item.lastname);
                    $addTaskModal.find('input[name="company_id"]').val(item.company_id);
                    $addTaskModal.find('input[name="company_name"]').val(item.company_name);
                }
            }
        });    

        $addTaskModal.find('.txtsearch_SE').autoComplete({
            resolver: 'ajax',
            minLength: 2,
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=add_task_autocomplete&task_type=service_agreement' ?>'
            }
        });
        $addTaskModal.find('input[name="search2"]').on('autocomplete.select', function (evt, item) {
            if(item.type == 'company'){
                url = '<?php echo wcrm_admin_url()?>?wcrm_action=get_company_tasks_json&company='+item.value;
            }else if(item.type == 'user'){
                url = '<?php echo wcrm_admin_url()?>?wcrm_action=get_user_tasks_json&user='+item.value;
            }else{ 
                url = '<?php echo wcrm_admin_url()?>?wcrm_action=get_add_task_tasks_json&task='+item.value;
            }

            $.get(url, function (data){
                addTaskSearchResult2 = data;
                html = '';
                if(data.length > 0){
                    for(i = 0; i < data.length; i++){
                        html += '<option value="'+data[i].task_num+'" >'+data[i].task_num+'</div>';
                    }
                }else{
                    html += '<option value="">No Service Case Found</option>';
                }
                $addTaskModal.find('.dropdown_task_num').html(html);
                $addTaskModal.find('.dropdown_task_num').trigger('change');
            });

        });    

        $addTaskModal.find('.dropdown_task_num').change(function (){
            val = $(this).val();
            console.log(addTaskSearchResult2);
            for(i = 0; i < addTaskSearchResult2.length; i++){
                if(addTaskSearchResult2[i].task_num == val){
                    $addTaskModal.find('input[name="company_id"]').val(addTaskSearchResult2[i].company_id);
                    $addTaskModal.find('input[name="company_name"]').val(addTaskSearchResult2[i].company_name);
                    $addTaskModal.find('input[name="user_id"]').val(addTaskSearchResult2[i].value);
                    $addTaskModal.find('input[name="customer_email"]').val(addTaskSearchResult2[i].customer_email);
                    $addTaskModal.find('input[name="customer_firstname"]').val(addTaskSearchResult2[i].customer_firstname);
                    $addTaskModal.find('input[name="customer_lastname"]').val(addTaskSearchResult2[i].customer_lastname);
                }
            }
        });

        $addTaskModal.find('select[name="task_type"]').change(function (){
        	if($(this).val() == 1){
        		$addTaskModal.find('.one_time_event').hide();
        		$addTaskModal.find('.recurring_event').show();
        	}else{
        		$addTaskModal.find('.one_time_event').show();
        		$addTaskModal.find('.recurring_event').hide();
        	}
        });
        $addTaskModal.find('input[name="subject"]').change(function (){
            let form = $(this).closest('form')
            if(form.find('input[name="task_type"]').val() == 'holidays'){
                if($(this).val() == 'Holidays')$(this).val('Ferie');
            }
        });
        $addTaskModal.find('select[name="recur_every"]').change(function (){
        	let val = $(this).val();
        	if(val == 'every_year'){
        		$addTaskModal.find('.recur_every_week').hide();
        		$addTaskModal.find('.recur_every_month').hide();
        		$addTaskModal.find('.recur_every_year').show();
        	}else if( val == 'every_month'){
        		$addTaskModal.find('.recur_every_week').hide();
        		$addTaskModal.find('.recur_every_month').show();
        		$addTaskModal.find('.recur_every_year').hide();
        	}else if( val == 'every_week'){
        		$addTaskModal.find('.recur_every_week').show();
        		$addTaskModal.find('.recur_every_month').hide();
        		$addTaskModal.find('.recur_every_year').hide();
        	}else{
        		$addTaskModal.find('.recur_every_year').hide();
        		$addTaskModal.find('.recur_every_month').hide();
        		$addTaskModal.find('.recur_every_week').hide();
        	}
        });
        $('.chkAllDay').click(function (){
        	if($(this).is(":checked")){
        		$('.task_time_wrap2').hide();
                $addTaskModal.find('select[name="end_time_hr"]').val(16);
        	}else{
        		$('.task_time_wrap2').show();
        	}
        });

        $addTaskModal.find('.chkAllDay_R').click(function (){
        	if($(this).is(":checked")){
        		$addTaskModal.find('.recur_task_time_wrap2').hide();
        	}else{
        		$addTaskModal.find('.recur_task_time_wrap2').show();
        	}
        });

        $addTaskModal.find('.btnAddTodo').click(function (e){
            html = '';
            html += '<div class="form-group">';
            html += '<input type="text" name="checklist[]" class="form-control form-control-sm d-inline" style="width:calc(100% - 30px)" >';
            html += '<a href="#" onclick="return removeAddTaskTask(this)" ><img src="<?php echo wcrm_icon('trash-2.svg') ?>" style="width:20px" class="ml-2" ></a>'
            html += '</div>';
            $(this).closest('.task_type').find('.todo_tasks').append(html);
            e.preventDefault();
        });

        $addTaskModal.find('select[name="admin_id"]').change(function (){
            form = $(this).closest('form');
            if($(this).val() != <?php echo $logged_user_id ?>){
                form.find('.is_private').hide();    
            }else{
                form.find('.is_private').show();    
            }
            
        });
        $('textarea[name="comment]').summernote({
            height:300,
            toolbar : [
                // [groupName, [list of button]]
                ['style', ['bold', 'italic', 'underline', 'clear']],
                [['strikethrough', 'superscript', 'subscript']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['paragraph', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['codeview']
            ]
        })



        $addTaskModal.find('.btnSaveTask').click(function (e){
            addTaskform = $(this).closest('form');
            $(this).html('Saving...');
            email = $(addTaskform).find('input[name="customer_email"]').val();
            user_id = $(addTaskform).find('input[name="user_id"]').val();
            customer_name = $(addTaskform).find('input[name="customer_name"]').val();
            addtask_inbox_id =  $('#formAddSingleTask').find('input[name="created_from"]').val();
            do_save = true;
            do_save = function(){
                $.post('<?php echo wcrm_admin_url() ?>',addTaskform.serialize(), function (data){
                    addedTaskData = data;
                    if(data.errors != ''){
                        if(addTaskform.find('input[name="task_id"]').val() > 0){
                            addTaskform.find('.btnSaveTask').html('Update Task');
                        }else{
                            addTaskform.find('.btnSaveTask').html('Create Task');
                        }
                        $addTaskModal.find('.error_msgs').html('<div class="alert alert-danger">'+data.errors+'</div>');
                        $addTaskModal.animate({ scrollTop: $addTaskModal.find('.error_msgs').offset().top }, 800); 
                    }else{
                        $addTaskModal.find('.error_msgs').html('');
                        email = addTaskform.find('input[name="customer_email"]').val();
                        if(email != ''){

                            $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_created_task_send_email&task_id='+addedTaskData.task_id+'&task_number='+addedTaskData.task_number, function (data2){
                                $addTaskModal.find('.task_type').hide();
                                $addTaskModal.find('.send_email_wrap').show();
                                $addTaskModal.find('.send_email_wrap').html('<div class="alert alert-success">'+data.success_msg+'</div><div class="text-center"><a href="<?php echo wcrm_admin_url('tasks/details') ?>?id='+data.task_number+'" class="btn btn-plain btn-sm" >Go To Case</a></div>'+data2);
                            });
                        }else{


                            html = '<div class="alert alert-success">'+data.success_msg+'</div><div class="text-center mt-4"><a href="#" class="btn btn-plain" onclick="closeTaskForm(0); return false;" >Close</a> <a href="<?php echo wcrm_admin_url('tasks/details') ?>?id='+data.task_number+'" class="btn btn-primary" >Go To Case</a></div>';

                            $addTaskModal.find('.task_type').hide();
                            $addTaskModal.find('.send_email_wrap').show();
                            $addTaskModal.find('.send_email_wrap').html(html);
                        }
                        $addTaskModal.modal('show');
                        if(parseInt(addingTaskFromCalendar) == 1){
                            wcrmCalendar.refetchEvents();
                        }
                        <?php if($admin_file == 'tasks/list'){
                            ?>
                            $.get('<?php echo wcrm_admin_url().'?wcrm_action=get_added_task_list_item&task_id=' ?>'+addedTaskData.task_id,function(data){

                                // Convert returned HTML into jQuery object
                                var $row = $(data).hide();

                                // Add highlight class to all tds
                                $row.find('td').addClass('row-highlight');

                                // Prepend to top of table
                                var $tbody = $('#formTasks table.table-wcrm tbody');
                                $tbody.prepend($row);

                                // Fade in row
                                $row.fadeIn(1000);
                                $.get('<?php echo wcrm_admin_url().'?wcrm_action=get_added_task_list_item_modals&task_id=147' ?>',function(data){
                                    $('body').append(data);
                                });
                                init_task_list_items();

                                // Remove highlight after 3 seconds
                                setTimeout(function () {
                                    $row.find('td').removeClass('row-highlight');
                                }, 10000);
                            });
                            <?php 
                        }
                        ?>
                        if(addingFromInbox > 0){
                            d = new Date();
                            time = d.getTime();
                           $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_task_admin_initials&task='+addedTaskData.task_id+'&time='+time,  function(initialsHTMl){
                                html = '<a href="<?php echo wcrm_admin_url('tasks/details') ?>?id='+addedTaskData.task_number+'" target="_blank">';
                                html += '<i class="fas fa-suitcase status-case-created" data-toggle="tooltip" title="" data-original-title="View Task" aria-describedby="tooltip825209"></i>';
                                html += '</a> ';
                                html += initialsHTMl;      
                                $('#inbox-case-actions-'+addingFromInbox).html(html);            
                                $('#inbox-case-actions-'+addingFromInbox).closest('tr').removeClass('status-unread');              
                                $('#inbox-case-actions-'+addingFromInbox).closest('tr').addClass('status-task_created');              
                            });
                        }
                    }
                    $addTaskModal.modal('show',{
                      backdrop: 'static',
                      keyboard: false // Prevent closing with 'Esc' key
                    });
                });
            }
            dont_save = function(){
                if(form.find('input[name="task_id"]').val() > 0){
                     $addTaskModal.find('.modal-title').html('Edit Task');
                    $addTaskModal.find('.btnSaveTask').html('Update Task');
                }else{
                    $addTaskModal.find('.modal-title').html('Add New Task');
                    $addTaskModal.find('.btnSaveTask').html('Create Task');
                }
                $addTaskModal.modal('show',{
                  backdrop: 'static',
                  keyboard: false // Prevent closing with 'Esc' key
                });
            } 

            if(parseInt(user_id) > 0 || parseInt(addTaskUserID) > 0){
                do_save();
            }else{
                var num_new = 0;
                // CHECK FOR NEW USERS

                let new_users = '';

                var $invalidUserIds = $addTaskModal.find('#customer_fields').find('input[name="user_id[]"]').filter(function () {
                    return this.value === '' || this.value === '0';
                });

                $invalidUserIds.each(function () {
                    var index = $(this).data('index');
                    num_new++;
                    // related fields
                    var $wrapper = $addTaskModal.find('#customer_fields').find('#customer_field_wrap'+index);
                    $email = $wrapper.find('input[name="customer_email[]"]');
                    $name = $wrapper.find('input[name="customer_name[]"]');

                    // example actions
                    if(new_users != '') new_users += ', ';
                    if($name.val() != '') new_users += $name.val()+'('+$email.val()+')';
                    else new_users += $email.val();
 
                });

                if(num_new > 0){
                    if(addTaskform.find('input[name="task_type"]').val() == 'holidays'){
                        do_save();

                    }else{
                        $addTaskModal.modal('hide');
                        wcrmConfirm('You are about to create a new user(s) for "'+new_users+'"<br>Continue?','Create new Customer',do_save,dont_save);
                    }
                }else{
                    do_save();

                }
            
            }
            e.preventDefault();
        });

        $addTaskModal.find('.admin_dropdowns').find('.dropdown-item').click(function (e){ e.stopPropagation();})
        
        $(document).on('change', '.add_single_task_admin_id', function () {
            const value = $(this).val();
            const isChecked = $(this).is(':checked');

            html = '';
            $addTaskModal.find('.add_single_task_admin_id:checked').each(function(){
                val = $(this).val();
                initials = $(this).data('initials');
                html += '<span class="admin-initials admin-initials-'+val+'">'+initials+'</span>'
            });
            $addTaskModal.find('.admin_dropdowns').find('.btn-dropdown').html(html);
        });        

        function initEmailTags(wrapper) {
            const input = wrapper.find(".email-tags-input");
            const hidden = wrapper.next(".email-tags-hidden");

            function renderTags() {
                wrapper.find(".email-tag").remove();
                type = wrapper.attr('data-type');
                if(type == 'to'){
                    email_tags = to_email_tags;
                    email_tags.forEach(email => {
                        input.before(`
                            <div class="email-tag">
                                <span>${email}</span>
                                <span class="remove to" data-email="${email}">&times;</span>
                            </div>
                        `);
                    });

                }else{
                    email_tags = cc_email_tags;
                    email_tags.forEach(email => {
                        input.before(`
                            <div class="email-tag">
                                <span>${email}</span>
                                <span class="remove cc" data-email="${email}">&times;</span>
                            </div>
                        `);
                    });
                }
                console.log(email_tags);


                hidden.val(email_tags.join(","));
            }

            function isValidEmail(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            }

            input.on("keyup", function (e) {
                if (e.key === "," || e.key === " " || e.key === "Enter") {
                    let email = input.val().replace(/,/, "").trim();

                    type = wrapper.attr('data-type');
                    if(type == 'to'){
                        if (to_email_tags && isValidEmail(email)) {
                            type = wrapper.attr('data-type');
                                to_email_tags.push(email);

                            //email_tags.push(email);
                            renderTags();
                        }
                    }else{
                        if (cc_email_tags && isValidEmail(email)) {
                            type = wrapper.attr('data-type');
                                cc_email_tags.push(email);
                            renderTags();
                        }
                    }


                    input.val("");
                }
            });
            input.on("blur", function (e) {
                    let email = input.val().replace(/,/, "").trim();

                    if (email_tags && isValidEmail(email)) {
                        email_tags.push(email);
                        renderTags();
                    }

                    input.val("");
            });
            wrapper.on("click", ".remove", function () {
                const email = $(this).data("email");
                if($(this).hasClass('to')){
                    to_email_tags = to_email_tags.filter(e => e !== email);
                }else{
                    cc_email_tags = cc_email_tags.filter(e => e !== email);
                }
                renderTags();
            });
        }

        $(".email-tags-wrapper").each(function () {
            initEmailTags($(this));
        });
        $('.btnClearDateFields').click(function (){
            suffix = $(this).data('suffix');
            $('.datefield_'+suffix).val('');
            showHideTimeFields(suffix);
        });
        <?php 
        if(GET_Request('add_task') == 1){
            echo 'showAddTask();';
        }
        ?>

    });

    function initAddTaskFromInbox(){
        $('.btnCreateTaskFromInbox').click(function (e){
             $('#formAddSingleTask').find('#toEmailTagsWrapper').html('<input type="text" class="email-tags-input" style="border: none; outline: none;"/>')
             $('#formAddSingleTask').find('#ccEmailTagsWrapper').html('<input type="text" class="email-tags-input" style="border: none; outline: none;"/>')
            $('.modal').modal('hide');
            inboxId = $(this).attr('data-inbox_id');
            $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_inbox_read', id :  inboxId, type: 'inbox'  });
            addingFromInbox = inboxId;
            $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_inbox_info_json&id='+inboxId, function (data){
                emails = data.email;

                to_emails = JSON.parse(data.to_emails);
                to_email_tags = to_emails;

                if(!to_emails.includes(emails)){
                    to_emails.push(emails);
                }

                cc_emails = JSON.parse(data.cc_emails);
                email_tags = cc_emails;


                
                let cc_emails_html = cc_emails.map(email => {
                    return `<div class="email-tag"><span>${email}</span><span class="remove" data-email="${email}">×</span></div>`;
                    }).join("");

                let to_emails_html = to_emails.map(email => {
                    return `<div class="email-tag"><span>${email}</span><span class="remove" data-email="${email}">×</span></div>`;
                    }).join("");
                


                showAddTask();
                if(parseInt(data.customer_id) > 0){
                    $('#formAddSingleTask').find('input[name="customer_email[]"]').removeClass('newCustomer');
                    $('#formAddSingleTask').find('input[name="customer_email[]"]').addClass('existingCustomer');
                    $('#formAddSingleTask').find('input[name="company_name[]"]').removeClass('newCustomer');
                    $('#formAddSingleTask').find('input[name="company_name[]"]').addClass('existingCustomer');
                }else{
                    $('#formAddSingleTask').find('input[name="customer_email[]"]').removeClass('existingCustomer');
                    $('#formAddSingleTask').find('input[name="customer_email[]"]').addClass('newCustomer');
                    $('#formAddSingleTask').find('input[name="company_name[]"]').removeClass('existingCustomer');
                    $('#formAddSingleTask').find('input[name="company_name[]"]').addClass('newCustomer');
                   
                }

                $('#formAddSingleTask').find('input[name="allday"]').trigger('click');
                $("#formAddSingleTask").find('select[name="start_time_hr"]').val('08');
                 $("#formAddSingleTask").find('select[name="end_time_hr"]').val('12');

                let description = data.description;
                //$('#formAddSingleTask').find('input[name="customer_email"]').next('.cc_emails').remove();
                $('#formAddSingleTask').find('input[name="created_from"]').val('inbox-'+data.ID);
                $('#formAddSingleTask').find('input[name="customer_name[]"]').val(data.firstname +  ' ' + data.lastname);
                //$('#formAddSingleTask').find('input[name="customer_lastname"]').val(data.lastname);
                $('#formAddSingleTask').find('input[name="subject"]').val(data.subject);
                $('#formAddSingleTask').find('input[name="company_name[]"]').val(data.company_name);
                $('#formAddSingleTask').find('textarea[name="comment"]').val(description);


                $('.add_singletask_comment').summernote('destroy');
                $('.add_singletask_comment').val(description);
                $('.add_singletask_comment').summernote({
                    height:200,
                    dialogsInBody: true,
                    toolbar : [
                        // [groupName, [list of button]]
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        [['strikethrough', 'superscript', 'subscript']],
                         ['font', ['fontname','fontsize']],
                        ['color', ['color']],
                        ['paragraph', ['ul', 'ol', 'paragraph']],
                        ['height', ['height']],
                        ['codeview']
                    ],
                    callbacks: {
                        onImageUpload: function(files) {
                            for(let i = 0; i < files.length; i++) {
                                uploadImage(files[i]);
                            }
                        }
                    }

                });

                //$addTaskModal.find('input[name="search"]').closest('.form-group').hide();                
                $('#formAddSingleTask').find('input[name="customer_email[]"]').val(data.email);
                $('#formAddSingleTask').find('input[name="cc_emails"]').val(cc_emails.join(','));
                $('#formAddSingleTask').find('#ccEmailTagsWrapper').prepend(cc_emails_html);
                $('#formAddSingleTask').find('#toEmailTagsWrapper').prepend(to_emails_html);

                $('#add_task_reply_to').val(data.email);
                //$('#formAddSingleTask').find('input[name="cc_emails"]').val(emails);

                addTaskUserID = parseInt(data.customer_id);
                $addTaskModal.find('.btnBack').hide();
                $addTaskModal.find('.step1').hide();
                $addTaskModal.find('.task_type').hide();
                $addTaskModal.find('.single').show(); 
                $addTaskModal.find('.show').hide();
            });
            e.preventDefault();
        });
    }
    initAddTaskFromInbox();

</script>