<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@6.1.15/index.global.min.js"></script>


<script type="text/javascript">
    function addTaskFromCalendar(obj){
        date = $(obj).closest('td').attr('data-date');
        dateStr = formatDate(date,'<?php echo get_wcrm_date_format() ?>');

        showAddTask();
        $('.task_time_wrap').show();
        $('#addTaskModal').find('.btnSetTaskType[data-task_type="single"]').trigger('click');

        addingTaskFromCalendar = 1;
        $('#addTaskModal').find('input[name="start_date"]').val(dateStr);
        $('#addTaskModal').find('input[name="end_date"]').val('');
    }
    function resizeCalendar(){
        return;
        let w = $('.fc-dayGridMonth-view').find('.fc-daygrid-day-tasks').width();

        $('.fc-dayGridMonth-view').find('td').css('height',w);
        $('.fc-dayGridMonth-view').find('td').css('max-height',w);

        $('.fc-dayGridMonth-view').find('.fc-daygrid-day-tasks').height(w - 20);

    }

    function resizeCalendarWeek(){
        if($('.calendar_week').length){
            h = $(window).height() -  $('.calendar_week').find('.tbody').offset().top - 20;
            $('.calendar_week').find('.tbody').css('height',h);

            /*
            $tr = $('table.calendar_week').find('tr');
            h = $(window).height() - 250;
            h2 = h / $tr.length;

            if(h2 < 120) h2 = 120;

            w2 = parseInt($('table.calendar').width() / 7);

            $tr.find('.task').css('min-height',String(parseInt(h2)) + 'px' );  
            $tr.find('.task').css('width',String(w2) + 'px' );
            $tr.find('.task').find('.title').width(w2 - 20);
            */
        }
    }

    function initTaskDetail(){
         $('.formTaskDetailUpdate').find('.create_task_datepicker').change(function (){
            $('.formTaskDetailUpdate').find('.btnwrap').show();
        });
       
       $('.formTaskDetailUpdate').find('select').change(function (){
            $('.formTaskDetailUpdate').find('.btnwrap').show();
        });
       
        $('.formTaskDetailUpdate').find('input[name="admin_id[]"]').click(function (){
                $('.formTaskDetailUpdate').find('.btnwrap').show();
        })
        $('.formTaskDetailUpdate').on('submit',function (e){
            $('.formTaskDetailUpdate').find('.btnwrap').hide();
            $('.formTaskDetailUpdate').find('.loader').show();
            $.post('<?php echo wcrm_admin_url().'?isajax=1' ?>', $(this).serialize(), function (data){
                $('.formTaskDetailUpdate').find('.loader').hide();
                clearTimeout(wcrmNotificationTimeout);
                if(data.success == 1){
                    wcrmShowNotification('<div class="alert alert-success" >'+data.success_msg+' <span class="btnCloseNotification">&times;</span></div>');
                }else{
                    wcrmShowNotification('<div class="alert alert-danger" >'+data.error_msg+' <span class="btnCloseNotification">&times;</span></div>');
                }
                wcrmCalendar.refetchEvents();
            });
            e.preventDefault();
        });
         flatpickr(".datepicker", {
            dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>", 
            allowInput: true,
            onChange: function(){
                $('.formTaskDetailUpdate').find('.btnwrap').show();
            }
        });
        flatpickr(".start_datepicker2", {
            plugins: [new rangePlugin({ input: ".end_datepicker2" })],
            dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>",
            clickOpens: true,
            closeOnSelect: false,
            onChange: function(){
                $('.formTaskDetailUpdate').find('.btnwrap').show();
            }
       });

        $('.btnArchiveTask').click(function (e){
            smallTaskID = $(this).attr('data-task_id');
            yes_action = function (){
                window.location = '<?php echo wcrm_admin_url().'?wcrm_action=archive_task&id='?>'+ smallTaskID ;
            }
            wcrmConfirm('Archive this task?','Confirm Action',yes_action);
            e.preventDefault();
        });
        $('.btnCompleteTask').click(function (e){
            smallTaskID = $(this).attr('data-task_id');
            yes_action = function (){
                 $('#formCompleteTask'+smallTaskID).submit();
            }
            wcrmConfirm('Mark This Task as Completed?','Confirm Action',yes_action);
            e.preventDefault();
        });       
        $('.btnMarkPending').click(function (e){
            smallTaskID = $(this).attr('data-task_id');
            yes_action = function (){
                 $('#formMarkPending'+smallTaskID).submit();
            }
            wcrmConfirm('Mark This Task as Pending?','Confirm Action',yes_action);
            e.preventDefault();
        });   

        $('input[name="allday"]').click(function (){
            if($(this).is(":checked")){
                $('.task_end_wrap').hide();
            }else{
                $('.task_end_wrap').show();
            }
        });
        flatpickr(".create_task_datepicker", {
            dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>",
            clickOpens: true,
            closeOnSelect: true,
            firstDayOfWeek: 1,
            onChange: function(selectedDates, dateStr, instance) {
                        const el = instance.element;
                        const suffix = el.dataset.suffix; // data-suffix

                        console.log(suffix);

                        showHideTimeFields(suffix);
                    }                
        });            

        $('.btnMarkTaskUnread').click(function (e){
            smallTaskID = $(this).attr('data-task_id');
            yes_action = function(){
                if(smallTaskID > 0){
                    if(!$('tr[data-task_id="'+smallTaskID+'"]').hasClass('status-unread')){
                        $('tr[data-task_id="'+smallTaskID+'"]').removeClass('status-read');
                        $('tr[data-task_id="'+smallTaskID+'"]').removeClass('status-unimportant');
                        $('tr[data-task_id="'+smallTaskID+'"]').addClass('status-unread');
                        $('tr[data-task_id="'+smallTaskID+'"]').find('.status-badge').addClass('status-new');
                        $('tr[data-task_id="'+smallTaskID+'"]').find('.status-badge').removeClass('status-pending');
                        $('tr[data-task_id="'+smallTaskID+'"]').find('.status-badge').removeClass('status-completed');
                        $('tr[data-task_id="'+smallTaskID+'"]').find('.status-badge').html('New');
                        $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action : 'mark_task_unread', id :  smallTaskID });
                    }
                }
            }
            wcrmConfirm('Mark This Task as Unread?','Confirm Action',yes_action);
            e.preventDefault();
        });
    }

    var wcrmCalendar;
    var userClickedDate;
    var calendarAdminId;
    var smallTaskID;

    $(document).ready(function (){

        var calendarEl = document.getElementById('wcrm_calendar');
        var calendarView;
          
        if (calendarEl) {
            wcrmCalendar = new FullCalendar.Calendar(calendarEl, {
                initialDate: "<?php echo date("Y-m-d",mktime(0,0,0,$month,1,$year)) ?>",
                initialView: 'dayGridMonth', 
                eventDisplay: "block",
                displayEventTime: true,
                firstDay: 1,
                height: 'auto',
                contentHeight: 'auto',
                expandRows: true,
                dayMaxEventRows: 3,
                editable: true,
                eventDurationEditable: true,
                eventStartEditable: true,
                scrollTime: '08:00:00',
                headerToolbar: {
                    left: 'prev,title,next',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                eventTimeFormat: { 
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                },                
                slotLabelFormat: { // Also apply to time slots in week/day view
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },

                events: function(fetchInfo, successCallback, failureCallback) {
                    // Fetch events via AJAX

                    fetch('<?php echo wcrm_admin_url() ?>?wcrm_action=get_tasks_data_json&admin_id='+calendarAdminId + '&filter=<?php echo GET_Request('filter') ?>' +'&start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr)
                        .then(response => response.json())
                        .then(data => successCallback(data))
                        .catch(error => failureCallback(error));
                },
                datesSet: function(info) {
                    wcrmCalendar.refetchEvents(); // Refresh events when navigating

                    text = 'Month';
                    if(info.view.type == 'timeGridMonth') text = 'Month';
                    if(info.view.type == 'timeGridWeek') text = 'Week';
                    if(info.view.type == 'timeGridDay') text = 'Day';
                    $('.dropdown.calendar_view').find('.dropdown-toggle').find('span').html(text);
                },

                eventClick: function(info) {
                },
                dateClick: function(info) {
                    e = info.jsEvent.srcElement;
                },     
                 dayCellDidMount: function(arg) {
                    let cell = $(arg.el);

                    // Avoid multiple bindings
                    if (cell.data('events-attached')) return;
                    cell.data('events-attached', true);

                    cell.on('mousedown', function(e) {
                        if ($(e.target).closest('.calendarAddTask').length) return;

                        let dateStr = cell.attr('data-date');
                        if (!dateStr) return; // 🔐 safety check

                        $('td').removeClass('custom-selected');
                        selectedDates = [];

                        e.preventDefault();
                        isSelecting = true;

                        toggleDate(dateStr, cell);
                        selectDate(dateStr, cell);
                    });

                    cell.on('mouseenter', function() {
                        if (!isSelecting) return;

                        let dateStr = cell.attr('data-date');
                        if (!dateStr) return;


                        toggleDate(dateStr, cell);
                        selectDate(dateStr, cell);

                        if (selectedDates.length > 0) {
                            let d1 = new Date(selectedDates[0]);
                            let d2 = new Date(selectedDates[selectedDates.length - 1]);

                            $('.fc-scrollgrid-sync-table td.fc-day').each(function () {
                                let d = $(this).attr('data-date');
                                if (!d || $(this).hasClass('fc-day-disabled')) return;

                                let d3 = new Date(d);
                                if (d3 >= d1 && d3 <= d2) {
                                    toggleDate(d, $(this));
                                    selectDate(d, $(this));
                                }
                            });
                        }
                    });
                },
                eventsSet: function(events) {
                    //$('.fc-dayGridMonth-view  .fc-daygrid-body > table > tbody > tr:nth-child(6)').show();
                    tr = $('.fc-dayGridMonth-view  .fc-daygrid-body > table > tbody > tr');
                    $(tr).show();
                    if(tr.length == 6){
                        tr1 = tr[5];

                        d = $(tr1).find('.fc-day-disabled');
                        if(d.length == 7){
                            $(tr1).hide();
                        }
                    }

                    $('.fc-dayGridMonth-view').find('.fc-daygrid-day-events').css('background-color','unset');

                    $('.fc-dayGridMonth-view').find('.fc-daygrid-day-events').each(function (){
                    });

                    resizeCalendar();

                    //$('.fc-dayGridMonth-view').find('tr').css('height','100px');
                    //$('.fc-dayGridMonth-view').find('tr').css('max-height','100px');
                    

                },           
                eventContent: function(arg) {
                    let timeText = '';
                    if (!arg.event.allDay && arg.event.start) {
                        timeText = FullCalendar.formatDate(arg.event.start, {
                            hour: '2-digit', minute: '2-digit', hour12: false
                        });
                    }

                    return {
                        html: `
                            <div class="fc-event-main" data-task_id="${arg.event.extendedProps.task_id}">
                                <div class="task">
                                    <div class="title-desc">
                                        <h4 class="title">${arg.event.title}</h4>
                                        <div class="desc">${arg.event.extendedProps.description}</div>
                                    </div>
                                    <div class="time">${timeText}</div>
                                </div>
                            </div>
                        `
                    };
                },
                eventResize: function(info) {
                    const start = info.event.startStr;
                    const end   = info.event.endStr;

                    console.log("Resized to:", start, end);

                    $.post('<?php echo wcrm_admin_url() ?>', {
                        wcrm_action: 'resize_calendar_task',
                        task_num: info.event.id,
                        start: start,
                        end: end
                    });
                },
                eventDidMount: function(info) {
                    // Only apply to timed events
                    if (info.event.start) {

                        const start = info.event.start;

                        const hours = start.getHours();
                        const minutes = start.getMinutes();

                        // Check if time is 00:00
                        if (hours === 0 && minutes === 0) {
                            // Find and hide the time element in the event display
                            const timeEl = info.el.querySelector('.time');
                            if (timeEl) timeEl.style.display = 'none';
                        }
                    }
                },
                dayCellContent: function(arg) {
                    // Get the date in YYYY-MM-DD format
                    let dateStr = arg.date.toISOString().split("T")[0];


                    return {
                        html: `${arg.dayNumberText} <button class="calendarAddTask" data-date="${dateStr}" onclick="addTaskFromCalendar(this)">+</button>`
                    };
                },
                viewDidMount: function(info) {
                    // If user did not click a date (i.e. used the "Day" button), go to today
                    if (info.view.type === 'timeGridDay' && !userClickedDate) {
                        const todayStr = new Date().toISOString().split('T')[0];
                        wcrmCalendar.gotoDate(todayStr);
                    }

                    // Reset flag so future clicks don't interfere
                    userClickedDate = false;
                    resizeCalendar();
                },
                showNonCurrentDates: false,
                customButtons: {},
                eventDrop: function(info) {

                    const eventTitle = info.event.title;
                    const date = info.event.start;
                    const newDate = `${date.getFullYear()}-${String(date.getMonth()+1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;

                    task_num = info.event.id;

                    if(task_num.indexOf('-inspection-') != -1){
                        confirmMove = confirm(`Move this service inspection of "${eventTitle}" to ${newDate}?`);
                    }else{
                        confirmMove = confirm(`Move "${eventTitle}" to ${newDate}?`);
                    }

                    if (!confirmMove) {
                        info.revert(); // 
                        return;
                    }                    

                    $.post('<?php echo wcrm_admin_url() ?>', { wcrm_action: 'move_calendar_task', task_num: task_num, new_date : newDate }, function (data){
                        //
                    });

                    console.log(info.event.id);
                    console.log('Moved to:', info.event.start.toISOString());

                    // Example: Show a toast or save via AJAX
                    // info.event.id, info.event.start, info.event.end available here

                    // If something goes wrong, revert the move
                    // info.revert();
                },
              });

            wcrmCalendar.render();
        }
        $(window).resize(function (){ resizeCalendar(); });
        
        <?php 
        if(GET_Request('task_id') != ''){
            ?>
            openTaskDetail('<?php echo GET_Request('task_id') ?>');
            <?php
        }
        ?>

        var isSelecting = false;
        var selectedDates = [];
        var smallDetailsHTML = '';

        $('.miniCalendars').find('.day').on('mousedown', function(e) {
            // Skip if clicking the + button
 
            if(isSelecting){
                $('miniCalendars td.custom-selected').removeClass('custom-selected');
                selectedDates = [];
            }

            dateStr = $(this).attr('data-date');
            e.preventDefault();
            isSelecting = true;
            toggleDate(dateStr, $(this));
            selectDate(dateStr, $(this));
        });
         $('.miniCalendars').find('.day').on('mouseenter', function(e) {

            dateStr = $(this).attr('data-date');
            if(isSelecting){
                toggleDate(dateStr, $(this));
                selectDate(dateStr, $(this));

                $('.miniCalendars').find('td.day').each(function (){
                    if(!$(this).hasClass('empty') ){
                        dateStr2 = $(this).attr('data-date');
                        if(typeof dateStr2 != 'undefined'){
                            selectedDates = selectedDates.filter(v => v !== undefined && v !== null && v !== "").sort();
                            selectedDates = selectedDates.filter(Boolean).filter((v, i, arr) => arr.indexOf(v) === i); 
                            d1 = new Date(selectedDates[0]);
                            d2 = new Date(selectedDates[selectedDates.length - 1]);
                            d3 = new Date(dateStr2);
                            if(d3 >= d1 && d3 <= d2 ){
                                toggleDate(dateStr2, $(this));
                                selectDate(dateStr2, $(this));
                            }
                        }
                    }
                });

            }
        });
        function clearSelection() {
            selectedDates = [];
            $('td').removeClass('custom-selected');
        }

        function toggleDate(dateStr, cell) {

            const index = selectedDates.indexOf(dateStr);

            if (index !== -1) {
                selectedDates.splice(index, 1); // remove the item
                cell.removeClass('custom-selected'); 
            } else {
                selectedDates.push(dateStr);
                cell.addClass('custom-selected');
            }
        }

        function selectDate(dateStr, cell) {

            if (!selectedDates.includes(dateStr)) {
                selectedDates.push(dateStr);
                cell.addClass('custom-selected');
            }
        }

        function getSelectedList() {
            return Object.keys(selectedDates).sort();
        }
        function showToolBar(mode){
            $('.calendar_toolbar').removeClass('show');
            $('.calendar_toolbar_wrap').remove();
            html = '<div class="calendar_toolbar_wrap"><div class="calendar_toolbar" >';
            html += '<button class="btn btn-sm btn-primary btnCreateTask" data-toggle="tooltip" title="Add single or recurring task" ><img src="<?php echo wcrm_plugins_url().'admin/images/icon/task.svg' ?>" class="icon" style="height:20px;" > Create Task</button>';
            html += '<button class="btn btn-sm btn-info btnAddAvailability ml-2 mr-2" data-toggle="tooltip" title="Add your availability to calender" ><img src="<?php echo wcrm_plugins_url().'admin/images/icon/calendar.svg' ?>" class="icon" > Add Plan</button>';
            html += '<span class="clear"></span>';
            html += '<button class="btn btn-sm btn-gray btnClear" data-toggle="tooltip" title="Clear your selection" >Clear</button>';
            html += '</div></div>';
            $(document).find('body').append(html);
            $('[data-toggle="tooltip"]').tooltip();
            $calendar_toolbar_wrap  = $('.calendar_toolbar_wrap');
            $calendar_toolbar  = $('.calendar_toolbar');

            setTimeout(function (){ $('.calendar_toolbar').addClass('show')},100);

            start  = formatDate(selectedDates[0],'<?php echo get_wcrm_date_format() ?>');
            end  = formatDate(selectedDates[selectedDates.length-1],'<?php echo get_wcrm_date_format() ?>');

            $calendar_toolbar.find('.btn').click(function (){
                $(this).addClass('active');
            })
            $calendar_toolbar.find('.btnCreateTask').click(function (){
                $addTaskModal.find('.btnBack').hide();
                $addTaskModal.find('.step1').hide();
                $addTaskModal.find('.task_type').hide();
                $addTaskModal.find('.single').show(); 
                $addTaskModal.find('.show').hide();
                $addTaskModal.find('input[name="start_date"]').val(start);
                $addTaskModal.find('input[name="end_date"]').val(end);
                $addTaskModal.find('#addTaskModalLabel').html('Add Single Service Task');
                $addTaskModal.find('.btnSaveTask').html('Create Task');
                showHideTimeFields();
                $addTaskModal.modal('show');
                isSelecting = false;
                addingTaskFromCalendar =1;
            });
            $('.btnAddAvailability').click(function (){
                $addTaskModal.find('.btnBack').hide();
                $addTaskModal.find('.step1').hide();
                $addTaskModal.find('.task_type').hide();
                $addTaskModal.find('.holiday').show(); 
                $addTaskModal.find('.show').hide();
                $addTaskModal.find('#addTaskModalLabel').html('Add Availability to Calender');
                $addTaskModal.find('.btnSaveTask').html('Add Plan');
                $addTaskModal.find('input[name="start_date"]').val(start);
                $addTaskModal.find('input[name="end_date"]').val(end);
                showHideTimeFields();
                $addTaskModal.modal('show');
                isSelecting = false;
                addingTaskFromCalendar =1;

            });
            $calendar_toolbar.find('.btnClear').click(function (){
                clearSelection();
                $calendar_toolbar_wrap.remove();
            });
        }
        $(document).on('mouseup', function() {
            if(isSelecting){
                selectedDates = selectedDates.filter(v => v !== undefined && v !== null && v !== "").sort();

                selectedDates = selectedDates.filter(Boolean).filter((v, i, arr) => arr.indexOf(v) === i); 
                
                console.log('released');
                console.log(selectedDates);
                
                if(selectedDates.length > 1){
                    showToolBar(1);
                    isSelecting = false;
                }else{
                    if(selectedDates.length ==1){
                            showToolBar(1);
                            if(typeof selectedDates[0] != 'undefined'){
                                $.get('<?php echo wcrm_admin_url()?>?wcrm_action=get_tasks_data_json&admin_id='+calendarAdminId+'&day='+selectedDates[0]+'&filter=<?php echo GET_Request('filter') ?>', function(data){
                                    console.log(data);
                                    $('#details').find('.miniCalendars').hide();
                                    $('#details').find('.task-detail').show();
                                    $('#details').find('.task-detail').html('<div class="alert alert-info mt-4"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Loading...</div>');
                                     ids = [];
                                    if(data.length > 0){ 
                                        for(i = 0; i < data.length;i++){
                                            ids.push(data[i].id);
                                        }
                                        if(ids.length > 0){
                                            if(ids.length > 1){
                                                $.post('<?php echo wcrm_admin_url() ?>?',{ wcrm_action: 'get_task_small_detail_box',task_ids : ids }, function (data2){
                                                     $('#details').find('.task-detail').html(data2);
                                                     initTaskDetail();
                                                });
                                            }else{
                                                $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_task_detail_box&task='+ids[0], function (data2){
                                                     $('#details').find('.task-detail').html(data2);
                                                     initTaskDetail();
                                                });
                                            }

                                        }else{
                                            $('#details').find('.task-detail').html(data2);
                                            initTaskDetail();
                                        }
                                    }else{
                                         $('#details').find('.task-detail').html('<div class="alert alert-warning">No Task Found.</div>');
                                    }
                                    <?php 
                                    if($page == 'calendar'){
                                        ?>
                                        targetOffset = $('#details').offset().top - 80;
                                        $('.right-bar').find('.task-detail').css('top',targetOffset - 172);
                                        $("html, body").animate({ scrollTop: targetOffset }, 200);
                                        <?php 
                                    }
                                    if($page == 'dashboard'){
                                        ?>
                                        targetOffset = $('.dashboard-calendar-wrap').offset().top - 80;
                                        $('.right-bar').find('.task-detail').css('top',targetOffset - 172);
                                        $("html, body").animate({ scrollTop: targetOffset }, 200);
                                        <?php 
                                    }
                                    ?>
                                });
                            }
                    }
                    isSelecting = false;
                    selectedDates = [];
                    $('.fc-daygrid-day.custom-selected').removeClass('custom-selected');
                }
            }
        });
        
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.calendar_toolbar').length  && !$(e.target).closest('#wcrm_calendar').length) {
                // Clicked outside .calendar_toolbar
                    $calendar_toolbar  = $('.calendar_toolbar');
                    $calendar_toolbar.find('.btnClear').trigger('click');
            }
        });


    });

    function openTaskDetail2(task_num){
        $('#details').find('.miniCalendars').hide();
        $('#details').find('.task-detail').html('<div class="alert alert-info mt-4"><img src="<?php echo wcrm_plugins_url() ?>/admin/images/ajax-loader.gif" >Loading...</div>');

        $.get('<?php echo wcrm_admin_url() ?>?wcrm_action=get_task_detail_box&task='+task_num, function (data){
             $('#details').find('.task-detail').html(data);
            initTaskDetail();
        });

        targetOffset = $('.calendar_wrap').offset().top - 80;
        $('.right-bar').find('.task-detail').css('top',targetOffset - 172);
        $("html, body").animate({ scrollTop: targetOffset }, 200);
    }
    function closeTaskDetail(obj){
        $('.right-bar').find('.card').show();
        $('.right-bar').find('.task-detail').hide();    
        $('#details').find('.miniCalendars').show();

        return false;
    } 

    function formatDate(dateStr, format) {
        const [year, month, day] = dateStr.split('-');

        const map = {
            DD: day,
            MM: month,
            YYYY: year
        };

        return format.replace(/DD|MM|YYYY/g, match => map[match]);
    }
</script>