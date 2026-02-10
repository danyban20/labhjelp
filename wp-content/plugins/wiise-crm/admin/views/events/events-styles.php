<style type="text/css">

    .fc .fc-daygrid-day-top {
        flex-direction: unset;
    }    
    /*
    .fc-header-toolbar{
        background-color: #e2f2fe;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        border-top: 1px solid #C8CFD4;
        border-left: 1px solid #C8CFD4;
        border-right: 1px solid #C8CFD4;
        border-bottom: 0px none;
        color: #142c47;
        padding: .75rem 1.25rem;
        margin-bottom: 0;
    }
    .fc .fc-toolbar.fc-header-toolbar{
        margin-bottom: 0;
    }
    */

    .fc .fc-button{
        background-color: transparent;
        border:0px none;
        color:#142D46;
    }
    .fc .fc-button:hover{
        color: #027bff;
        background-color: transparent;
    }
    .fc .fc-button-primary:disabled{
        background-color: transparent;
        color:#999;
    }

    .fc .fc-button-primary:not(:disabled).fc-button-active, .fc .fc-button-primary:not(:disabled):active{
        background-color: #027bff;
        color:#fff;
        border-radius: 3px;
    }
    .fc-prev-button, .fc-next-button, .fc-toolbar-title{
        vertical-align: top;
        float:left;
    }
    .fc-toolbar-title{
        display: inline-block;
        line-height: 30px;
        padding-left:10px;
        padding-right:10px;
    }

    .event-detail .action-btn{
        margin-top:20px;
        border-top:1px solid #c6ced4;
        margin-left:-1.25rem;
        margin-right:-1.25rem;
        margin-bottom:10px;
        padding-left:1.25rem;
        padding-right:1.25rem;
        padding-top:10px;
    }
    .event-detail .action-btn > div{
    }
    .event-detail .action-btn > div button{
        width:calc(100% - 25px);
        display: inline-block;
    }
    .event-detail .action-btn > div .dropdown{
        display:inline-block;
        width:20px;
    }

    .event-detail .dropdown-toggle::after{
        display: none;
    }

    .fc-event{
        border:0px none;
        padding:2px 5px;
        position: relative;
        cursor: pointer;
    }

    .fc .fc-daygrid-day.fc-day-today {
        background-color: #027BFF;
        color:#fff;
        outline: 2px dashed #D4D5F4;
    }

    .fc .fc-daygrid-day:hover{
        background-color:#E3F2FF;
        cursor: pointer;
    }

    .fc .fc-col-header-cell-cushion{
        color:#969696 !important;
        font-weight: 400;
    }

    .fc-h-event .fc-event-main{
        color: unset;
    }

    .fc-daygrid-event-dot{
        display:none;
    }
    .fc-daygrid-dot-event .fc-event-title{
        font-weight: normal;
    }
    .fc-event .event{
        position: relative;
        width:100%;
    }
    .fc-event:hover{
        text-decoration: none !important;
        outline:1px solid #ccc;
    }
    .fc-event .title, .fc-event .desc{
        white-space: nowrap; /* Prevent the text from wrapping */
        overflow: hidden; /* Hide overflow text */
        text-overflow: ellipsis; /* Add "..." at the end if the text overflows */
        max-width: calc(100% - 40px);
        font-size:10px;
    }
    .fc-event .title{
        font-size:12px;
        font-weight: 500;
    }
    .fc-event .time{
        position:absolute;
        right:1px;
        top:1px;
    }


    .fc-daygrid-day-top a{
        display:block;
        width:100%;
        position: relative;
    }
    .fc-daygrid-day-top a .calendarAddEvent{
        position: absolute;
        top:5px;
        right:5px;
        height:20px;
        width:20px;
        display: inline-block;
        text-align: center;
        background-color: #027BFF;
        color:#fff;
        border-radius: 20px;
        opacity: 0.1;
    }
    .fc-daygrid-day:hover .fc-daygrid-day-top a .calendarAddEvent{
        opacity: 1;
    }
    .fc-daygrid-day-top a .calendarAddEvent:hover {
        background-color:#142D46;
    }


    .calendar-container {
        width: 90%;
        max-width: 600px;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .calendar {
        width: 100%;
        border-collapse: collapse;
    }

    .calendar th, .calendar td {
        border: 1px solid #ddd;
        padding: 0px;
        text-align: center;
        width:calc(100% / 7);
    }

    .calendar th {
        height:40px;
        font-size: 11px;
        font-weight: normal;
    }

    .calendar .calendar-header th{
        background-color: transparent; !important;
        border-top:0px;
        border-left:0px;
        border-right:0px;
        height: auto;
    }
    .calendar .calendar-header th div{
        background-color: #E2F2FE !important;
        font-size:14px;
        line-height: 35px;
        border-top-left-radius: 10px;
        border-top-right-radius: 10px;
        border-top:1px solid #ddd;
        border-left:1px solid #ddd;
        border-right:1px solid #ddd;
        margin-left:-1px;
        margin-right:-1px;
    }


    .calendar .calendar-header th:first-child{
    }
    .calendar .calendar-header th:last-child{
    }

    .calendar .event{
        position:relative;
        height:35px;
        text-align: center;
        overflow: hidden;
    }
    .calendar .event .daynum{
        position:absolute;
        top:0;
        left:5px;
        font-size:10px;
        color:#777;
    }
    .calendar .event .num_found{
        margin-top:15px;
        border-radius: 20px;
        width:30px;
        display: inline-block;
        height:30px;
        text-align: center;
        line-height: 30px;
        background-color: #ddd;
    }

    .calendar td {
        cursor: pointer;
    }
    .calendar td.num_events_1{
        background-color:#027BFF;
        color:#fff;
    }
    .calendar td.num_events_2{
        background-color:#FD780D;
    }
    .calendar td.num_events_more{
        background-color: #ff0000;
    }
    .calendar td.num_events_1 .daynum, .calendar td.num_events_2 .daynum, .calendar td.num_events_more .daynum{
        color:#fff;
    }

    .calendar .empty{
        background: #ededed;
    }
    .calendar .day {
        background: #fff;
    }

    .calendar .day:hover {
        background: #d4edda;
    }

    /*
    .fc-dayGridMonth-view  .fc-daygrid-body > table > tbody > tr:nth-child(6){
        display:none;
    }
    */

    .fc-dayGridMonth-view .fc-daygrid-day-frame .fc-daygrid-day-events{
        height:100px;
        overflow:hidden;
        margin:0;
    }
    .fc-dayGridMonth-view .fc-daygrid-day{
        height:100px;
        overflow: hidden;
    }
    .fc .fc-daygrid-day-frame{
        min-height: unset;
    }

    <?php 
    foreach($wcrm_admins as $admin){
        echo '.events_wrap #wcrm_calendar .admin-initials-'.$admin['ID'].'{
                    background-color: '.gArrayItem($admin,'icon_bg_color').' !important;
                    color: '.gArrayItem($admin,'icon_text_color').' !important;
                }
            ';
        echo '  .events_wrap #wcrm_calendar .admin-initials-'.$admin['ID'].' .event,
                .events_wrap #wcrm_calendar .admin-initials-'.$admin['ID'].' .event h4{
                    color: '.gArrayItem($admin,'icon_text_color').' !important;
                }
            ';
        echo '.events_wrap .calendar .day .event .event_entry.admin-initials-'.$admin['ID'].' a{
            color: '.gArrayItem($admin,'icon_text_color').' !important;
        }';
    }
    ?>

</style>