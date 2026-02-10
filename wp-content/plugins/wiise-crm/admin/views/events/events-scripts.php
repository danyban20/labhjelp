<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js'></script>
<script type="text/javascript">
    function addEventFromCalendar(obj){
        date = $(obj).closest('td').attr('data-date');
        console.log(date);

        $('#addEventModal').find('.btnSetEventType[data-event_type="single"]').trigger('click');

        $('#addEventModal').find('input[name="start_date"]').val(date);
        $('#addEventModal').modal('show');
    }
    function resizeCalendar(){
        /*
        let w = $('.fc-dayGridMonth-view').find('.fc-daygrid-day-events').width();

        $('.fc-dayGridMonth-view').find('td').css('height',w);
        $('.fc-dayGridMonth-view').find('td').css('max-height',w);

        $('.fc-dayGridMonth-view').find('.fc-daygrid-day-events').height(w - 20);
        */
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

            $tr.find('.event').css('min-height',String(parseInt(h2)) + 'px' );  
            $tr.find('.event').css('width',String(w2) + 'px' );
            $tr.find('.event').find('.title').width(w2 - 20);
            */
        }
    }

    function initEventDetail(){
        $('.formChangeEventAdmin').find('select[name="admin_id"]').change(function (){
            $(this).css('width','calc(100% - 90px)');
            $(this).css('display','inline-block');
            $(this).next('button').show();
        });

        $('.formChangeEventStatus').find('select[name="event_status"]').change(function (){
            $(this).css('width','calc(100% - 90px)');
            $(this).css('display','inline-block');
            $(this).next('button').show();
        });
        
    }

    var wcrmCalendar;
    var userClickedDate;

    $(document).ready(function (){

        var calendarEl = document.getElementById('wcrm_calendar');
        var calendarView;
          
        if (calendarEl) {
            wcrmCalendar = new FullCalendar.Calendar(calendarEl, {
                initialDate: "<?php echo date("Y-m-d",mktime(0,0,0,$month,1,$year)) ?>",
                initialView: 'dayGridMonth', 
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
                    fetch('<?php echo wcrm_admin_url() ?>?wcrm_action=get_events_data_json&admin_id=<?php echo $admin_id ?>&start=' + fetchInfo.startStr + '&end=' + fetchInfo.endStr)
                        .then(response => response.json())
                        .then(data => successCallback(data))
                        .catch(error => failureCallback(error));
                },
                datesSet: function(info) {
                    wcrmCalendar.refetchEvents(); // Refresh events when navigating
                },

                //events: <?php echo $calendar_data ?>,
                eventClick: function(info) {
        
                    info.jsEvent.preventDefault();                
                    openEventDetail(info.event);
                },
                dateClick: function(info) {
                    e = info.jsEvent.srcElement;
                    if(!$(e).hasClass('calendarAddEvent')){
                        userClickedDate = true;
                        wcrmCalendar.changeView('timeGridDay', info.dateStr);
                    }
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

                    $('.fc-dayGridMonth-view').find('.fc-daygrid-day-events').each(function (){
                        if($(this).find('.fc-daygrid-event-harness').length > 2){
                            $(this).css('background-color','#ff0000');
                        }
                    });

                    resizeCalendar();

                    //$('.fc-dayGridMonth-view').find('tr').css('height','100px');
                    //$('.fc-dayGridMonth-view').find('tr').css('max-height','100px');
                    

                },           
                eventContent: function(arg) {

                    let timeText = '';
                    if (arg.event.start) {
                        let startTime = FullCalendar.formatDate(arg.event.start, { hour: '2-digit', minute: '2-digit', hour12: false });
                        timeText = startTime;
                    }
                    if(arg.event.allDay){
                        timeText = 'All Day';
                    }

                    html = '<div class="event">';
                    html += '<div class="title-desc">';
                    html += '<h4 class="title">'+arg.event.title+'</h4>';
                    html += '<div class="desc">'+arg.event.extendedProps.description+'</div>';
                    html += '</div>';
                    html += '<div class="time">'+timeText+'</div>';
                    html += '</div>';
                    return {
                        html: html
                    };
                },
                dayCellContent: function(arg) {
                    // Get the date in YYYY-MM-DD format
                    let dateStr = arg.date.toISOString().split("T")[0];

                    return {
                        html: `${arg.dayNumberText} 
                            <button class="calendarAddEvent" data-date="${dateStr}" onclick="addEventFromCalendar(this)">+</button>`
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

            });

            wcrmCalendar.render();
        }
        
        /*
        document.addEventListener('click', function (event) {
            if (event.target.closest('.fc-prev-button') || event.target.closest('.fc-next-button')) {
                event.preventDefault(); // Stop FullCalendar from navigating
                var currentDate = calendar.getDate();
                var year = currentDate.getFullYear();
                var month = ("0" + (currentDate.getMonth() + 1)).slice(-2); // Ensure two-digit format
                
                var newUrl = '<?php echo wcrm_admin_url('events/calendar') ?>?month=' + month + '&year=' + year;
                //window.location.href = newUrl; // Redirect only on button click
            }
        });
        */

        /*
        $('.calendar_wrap').find('.calendar_view_type').find('.dropdown-item').click(function (e){
            view = $(this).attr('data-view');
            if(view != '<?php echo $calendar_view_type ?>'){
                window.location = '<?php echo wcrm_admin_url() ?>?wcrm_action=change_calendar_view&view='+view;
            }
            e.preventDefault();
        });
    
        $('.calendar').find('a[data-toggle="openEventDetail"]').on('click', function (e) {
            target = $(this).attr('data-target');
            $('#details').find('.collapse').not($(target)).collapse('hide');
            $(target).collapse('show');

            targetOffset = $('#details').offset().top - 20;

            $("html, body").animate({ scrollTop: targetOffset }, 200);

            e.preventDefault();
        });
        */


        //resizeCalendar();
        //resizeCalendarWeek();

        $(window).resize(function (){ resizeCalendar(); });
        
        <?php 
        if(GET_Request('event_id') != ''){
            ?>
            openEventDetail('<?php echo GET_Request('event_id') ?>');
            <?php
        }
        ?>

    });
</script>