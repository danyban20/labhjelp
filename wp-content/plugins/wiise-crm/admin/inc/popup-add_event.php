<?php
global $wcrm_configs;


$service_status = gArrayItem($wcrm_configs,'service_status');
if(!is_array($service_status)) $service_status = [];

$logged_user_id = get_current_user_id();
?>
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<?php include('forms/event.php'); ?>
	</div>
</div>




<script type="text/javascript">
    var addEventSearchResult2 = new Array();
    function showAddEvent(){
        let $form = $addEventModal.find('form');


        $addEventModal.find('input[name="search"]').prop('required',true);
        $addEventModal.find('input[name="search2"]').prop('required',true);
        $addEventModal.find('input[name="search2"]').closest('.col-md-6').show();
        $form.find('input[name="event_id"]').val('');
        $form.find('input[name="service_id"]').val('');
        $form.find('input[name="user_id"]').val('');
        $form.find('input[name="company_id"]').val('');
        $form.find('input[type="text"]').val('');
        $form.find('textarea').val('');
        $form.find('select').prop('selectedIndex',0);

        $addEventModal.find('.todo_tasks_default').show();
        $addEventModal.find('.todo_tasks_default').find('input[type="checkbox"]').prop('checked',false);
        $addEventModal.find('.todo_tasks').html('');
        $addEventModal.find('.modal-title').html('Add New Event');
        $addEventModal.find('.btnBack').show();
        $addEventModal.find('.btnBack').trigger('click');
        $addEventModal.modal('show',{
          backdrop: 'static',
          keyboard: false // Prevent closing with 'Esc' key
        });
    }

    function showEditEvent(event_id){

        $.get('<?php echo wcrm_admin_url().'?wcrm_action=get_event_info_json&event_id=' ?>' + event_id, function (data){

            console.log(data);
            if(typeof data.ID != 'undefined'){


                $addEventModal.find('input[name="search"]').prop('required',false);
                $addEventModal.find('input[name="search2"]').prop('required',false);
                $addEventModal.find('input[name="subject"]').val(data.subject);
                $addEventModal.find('input[name="event_id"]').val(data.ID);
                $addEventModal.find('input[name="user_id"]').val(data.user_id);
                $addEventModal.find('input[name="company_id"]').val(data.company_id);
                $addEventModal.find('select[name="admin_id"]').val(data.admin_id);
                $addEventModal.find('input[name="service_id"]').val(data.service_id);
                $addEventModal.find('select[name="service_type"]').val(data.service_type);
                $addEventModal.find('textarea[name="comment"]').val(data.description);
                $addEventModal.find('.todo_tasks_default').hide();
                $addEventModal.find('.todo_tasks_default').find('input[type="checkbox"]').prop('checked',false);
                $addEventModal.find('input[name="search2"]').closest('.col-md-6').hide();


                $addEventModal.find('input[name="customer_name"]').val(data.user_firstname + ' ' + data.user_lastname);
                $addEventModal.find('input[name="company_name"]').val(data.company_name);

                if(data.event_type == 'recurring'){
                    $addEventModal.find('select[name="recur_every"]').val(data.recurring_data.recur_every);
                    $addEventModal.find('input[name="recur_every_dayofyear"]').val(data.recurring_data.dayofyear);
                    $addEventModal.find('select[name="recur_every_dayofweek"]').val(data.recurring_data.dayofweek);
                    $addEventModal.find('select[name="recur_every_month1"]').val(data.recurring_data.dayofmonth1);
                    $addEventModal.find('select[name="recur_every_month2"]').val(data.recurring_data.dayofmonth2);
                    $addEventModal.find('select[name="recur_every"]').trigger('change');

                    if(data.allday_event == '1'){
                        //$addEventModal.find('input[name="allday_event"]').prop('checked',true);
                        $addEventModal.find('input[name="allday_event"]').trigger('click');
                    }else{
                        start_time = data.recurring_data.start_time.split('T')[1];
                        $addEventModal.find('select[name="start_time_hr"]').val(start_time.split(':')[0]);
                        $addEventModal.find('select[name="start_time_min"]').val(start_time.split(':')[1]);

                        end_time = data.recurring_data.end_time.split('T')[1];
                        $addEventModal.find('select[name="end_time_hr"]').val(end_time.split(':')[0]);
                        $addEventModal.find('select[name="end_time_min"]').val(end_time.split(':')[1]);
                    }

                }

                if(data.event_type == 'add_inspection'){
                    if(typeof data.service.ID != 'undefined'){
                        $addEventModal.find('select[name="service_id"]').html('<option value="'+data.service.ID+'">'+data.service.service_num+'</option>');
                        $addEventModal.find('select[name="service_id"]').hide();
                        $addEventModal.find('.service_id_link').html('<a href="<?php echo wcrm_admin_url('services/details') ?>?id='+data.service.ID+'">'+data.service.service_num+'</a>');
                    }

                    if(data.start == '0000-00-00 00:00:00'){

                    }else{

                    }
                    date_start = new Date(data.start);
                    if(date_start instanceof Date && !isNaN(date_start.getTime())){
                        time_start_hr = date_start.getHours();
                        if(time_start_hr < 10) time_start_hr = '0'+time_start_hr;

                        time_start_min = date_start.getMinutes();
                        if(time_start_min < 10) time_start_min = '0'+time_start_min;
                    }else{
                        date_start = new Date();
                        time_start_hr = '08';
                        time_start_min = '00';
                    }

                    $addEventModal.find('input[name="start_date"]').val(date_start.toISOString().split('T')[0]);
                    $addEventModal.find('select[name="start_time_hr"]').val(time_start_hr);
                    $addEventModal.find('select[name="start_time_min"]').val(time_start_min);
                }

                if(data.event_type == 'single'){
                    date_start = new Date(data.start);
                    $addEventModal.find('input[name="start_date"]').val(date_start.toISOString().split('T')[0]);
                    
                    if(data.allday_event == '1'){
                        $addEventModal.find('input[name="allday_event"]').trigger('click');
                    }else{
                        time_start_hr = date_start.getHours();
                        if(time_start_hr < 10) time_start_hr = '0'+time_start_hr;

                        time_start_min = date_start.getMinutes();
                        if(time_start_min < 10) time_start_min = '0'+time_start_min;

                        $addEventModal.find('select[name="start_time_hr"]').val(time_start_hr);
                        $addEventModal.find('select[name="start_time_min"]').val(time_start_min);

                        date_end = new Date(data.end);
                        time_end_hr = date_end.getHours();
                        if(time_end_hr < 10) time_end_hr = '0'+time_end_hr;

                        time_end_min = date_end.getMinutes();
                        if(time_end_min < 10) time_end_min = '0'+time_end_min;

                        $addEventModal.find('input[name="end_date"]').val(date_end.toISOString().split('T')[0]);
                        $addEventModal.find('select[name="end_time_hr"]').val(time_end_hr);
                        $addEventModal.find('select[name="end_time_min"]').val(time_end_min);

                    }
                }

                if(data.tasks.length > 0){
                    html = '';
                    for(i = 0; i < data.tasks.length; i++){
                         html += '<div class="mb-2"><input type="checkbox" name="todo_tasks[]" value="'+data.tasks[i]+'" checked > <span style="vertical-align:top;line-height:1">'+data.tasks[i]+'</span></div>';
                    }
                    $addEventModal.find('.todo_tasks').html(html);
                }

                $addEventModal.find('.modal-title').html('Edit Event');
                $addEventModal.find('.btnBack').hide();
                $addEventModal.find('a[data-event_type="'+data.event_type+'"]').trigger('click');

                $addEventModal.modal('show',{
                  backdrop: 'static',
                  keyboard: false // Prevent closing with 'Esc' key
                });
            }else{
                alert('Invalid Event');
            }
        });

    }
    function removeAddEventTask(obj){
        if(confirm('Remove task?')) $(obj).parent('div').remove();
        return false
    }
    $(document).ready(function (){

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

    	$addEventModal = $('#addEventModal');

        $('.btnAddEvent').click(function (e){
            showAddEvent();
            e.preventDefault();
        });
        $('.btnEditEvent').click(function (e){
            event_id = $(this).attr('data-event_id');
            showEditEvent(event_id);
            e.preventDefault();
        });

        $('.btnCloseEventForm').click(function (e){
            if($addEventModal.find('input[name="event_id"]').val() > 0){
                $addEventModal.modal('hide');
            }else{
                $addEventModal.modal('hide');
            }
            e.preventDefault();
        });

        $addEventModal.find('.btnSetEventType').click(function (){
            event_type = $(this).attr('data-event_type');
            $addEventModal.find('.step1').hide();
            $addEventModal.find('.event_type').hide();
            $addEventModal.find('.'+event_type).show();
        });

        $addEventModal.find('.btnBack').click(function (){
            $addEventModal.find('.event_type').hide();
            $addEventModal.find('.step1').show();
        });


        $addEventModal.find('input[name="search"]').autoComplete({
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=add_event_autocomplete' ?>'
            }
        });
        $addEventModal.find('.txtsearch').on('keyup',function (){
        	$addEventModal.find('input[name="user_id"]').val(0);
            $addEventModal.find('input[name="service_id"]').val(0);
            $addEventModal.find('input[name="company_id"]').val(0);
        	$addEventModal.find('input[name="customer_name"]').val('');
        	$addEventModal.find('input[name="company_name"]').val('');
            $addEventModal.find('.dropdown_service_case_id').html('');

        });
        $addEventModal.find('input[name="search"]').on('autocomplete.select', function (evt, item) {
            if(item.type == 'company'){
                $addEventModal.find('input[name="company_id"]').val(item.value);
                $addEventModal.find('input[name="company_name"]').val(item.name);
            }else{ 
                $addEventModal.find('input[name="user_id"]').val(item.value);
                $addEventModal.find('input[name="customer_name"]').val(item.name);
            }
        });    

        $addEventModal.find('input[name="search2"]').autoComplete({
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=add_event_autocomplete&event_type=add_inspection' ?>'
            }
        });
        $addEventModal.find('input[name="search2"]').on('autocomplete.select', function (evt, item) {
            if(item.type == 'company'){
                url = '<?php echo wcrm_admin_url()?>?wcrm_action=get_company_services_json&company='+item.value;
            }else if(item.type == 'user'){
                url = '<?php echo wcrm_admin_url()?>?wcrm_action=get_user_services_json&user='+item.value;
            }else{ 
                url = '<?php echo wcrm_admin_url()?>?wcrm_action=get_add_event_services_json&service='+item.value;
            }

            $.get(url, function (data){
                addEventSearchResult2 = data;
                html = '';
                if(data.length > 0){
                    for(i = 0; i < data.length; i++){
                        html += '<option value="'+data[i].ID+'" >'+data[i].service_num+'</div>';
                    }
                }else{
                    html += '<option value="">No Service Case Found</option>';
                }
                $addEventModal.find('.dropdown_service_case_id').html(html);
                $addEventModal.find('.dropdown_service_case_id').trigger('change');
            });

        });    

        $addEventModal.find('.dropdown_service_case_id').change(function (){
            val = $(this).val();
            console.log(addEventSearchResult2);
            for(i = 0; i < addEventSearchResult2.length; i++){
                if(addEventSearchResult2[i].ID == val){
                    $addEventModal.find('input[name="company_id"]').val(addEventSearchResult2[i].company_id);
                    $addEventModal.find('input[name="company_name"]').val(addEventSearchResult2[i].company_name);
                    $addEventModal.find('input[name="user_id"]').val(addEventSearchResult2[i].user_);
                    $addEventModal.find('input[name="customer_name"]').val(addEventSearchResult2[i].customer_firstname + ' ' + addEventSearchResult2[i].customer_lastname);
                }
            }
        });

        $addEventModal.find('select[name="event_type"]').change(function (){
        	if($(this).val() == 1){
        		$addEventModal.find('.one_time_event').hide();
        		$addEventModal.find('.recurring_event').show();
        	}else{
        		$addEventModal.find('.one_time_event').show();
        		$addEventModal.find('.recurring_event').hide();
        	}
        });
        $addEventModal.find('select[name="recur_every"]').change(function (){
        	let val = $(this).val();
        	if(val == 'every_year'){
        		$addEventModal.find('.recur_every_week').hide();
        		$addEventModal.find('.recur_every_month').hide();
        		$addEventModal.find('.recur_every_year').show();
        	}else if( val == 'every_month'){
        		$addEventModal.find('.recur_every_week').hide();
        		$addEventModal.find('.recur_every_month').show();
        		$addEventModal.find('.recur_every_year').hide();
        	}else if( val == 'every_week'){
        		$addEventModal.find('.recur_every_week').show();
        		$addEventModal.find('.recur_every_month').hide();
        		$addEventModal.find('.recur_every_year').hide();
        	}else{
        		$addEventModal.find('.recur_every_year').hide();
        		$addEventModal.find('.recur_every_month').hide();
        		$addEventModal.find('.recur_every_week').hide();
        	}
        });
        $addEventModal.find('input[name="allday_event"]').click(function (){
        	if($(this).is(":checked")){
        		$(this).closest('.event_type').find('.event_end_wrap').hide();
        	}else{
        		$(this).closest('.event_type').find('.event_end_wrap').show();
        	}
        });

        $addEventModal.find('input[name="recur_allday_event"]').click(function (){
        	if($(this).is(":checked")){
        		$addEventModal.find('.recur_event_end_wrap').hide();
        	}else{
        		$addEventModal.find('.recur_event_end_wrap').show();
        	}
        });

        $addEventModal.find('.btnAddTask').click(function (e){
            html = '';
            html += '<div class="form-group">';
            html += '<input type="text" name="todo_tasks[]" class="form-control form-control-sm d-inline" style="width:calc(100% - 30px)" >';
            html += '<a href="#" onclick="return removeAddEventTask(this)" ><img src="<?php echo wcrm_icon('trash-2.svg') ?>" style="width:20px" class="ml-2" ></a>'
            html += '</div>';
            $(this).closest('.event_type').find('.todo_tasks').append(html);
            e.preventDefault();
        });

    });

    var isSendingTest = false;
    var isTestingImap = false;
    var isCronRunning = false;
    $(document).ready(function (){


    });
</script>
