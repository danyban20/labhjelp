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

    .task-detail .action-btn{
        margin-top:20px;
        border-top:1px solid #c6ced4;
        margin-left:-1.25rem;
        margin-right:-1.25rem;
        margin-bottom:10px;
        padding-left:1.25rem;
        padding-right:1.25rem;
        padding-top:10px;
    }
    .task-detail .action-btn > div{
    }
    .task-detail .action-btn > div button{
        width:calc(100% - 25px);
        display: inline-block;
    }
    .task-detail .action-btn > div .dropdown{
        display:inline-block;
        width:20px;
    }

    .task-detail .dropdown-toggle::after{
        display: none;
    }

    .fc-event{
        border:0px none;
        padding:2px 5px;
        position: relative;
        cursor: pointer;
    }
    .fc-h-event{
        background-color: unset;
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

    .fc-daygrid-event .task{
        width:100%;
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
        background-color: #E2F2FE ;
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
    .fc-direction-ltr .fc-daygrid-more-link {
        /* float: left; */
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        background: #F78000;
        color: #fff;
        padding: 5px 10px;
        border-radius: 3px;
        font-size: 10px;
    }
    .fc .fc-daygrid-more-link:hover{
        background-color: #0E5BA0;
    }

    .calendar .calendar-header th:first-child{
    }
    .calendar .calendar-header th:last-child{
    }

    .calendar .task{
        position:relative;
        height:35px;
        text-align: center;
        overflow: hidden;
    }
    .calendar .task .daynum{
        position:absolute;
        top:0;
        left:5px;
        font-size:10px;
        color:#777;
    }
    .calendar .task .num_found{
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
    .calendar td.num_tasks_1{
        background-color:#027BFF;
        color:#fff;
    }
    .calendar td.num_tasks_2{
        background-color:#FD780D;
    }
    .calendar td.num_tasks_more{
        background-color: #ff0000;
    }
    .calendar td.num_tasks_1 .daynum, .calendar td.num_tasks_2 .daynum, .calendar td.num_tasks_more .daynum{
        color:#fff;
    }

    .calendar .empty{
        background: #ededed;
    }
    .calendar .day {
        background: #fff;
    }

    .calendar .day.num_tasks_0:hover {
        background: #E3F2FF;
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
    .fc-dayGridMonth-view .fc-daygrid-day-frame .fc-daygrid-day-events.highlighted{
        background-color: #ccc;
    }
    td.custom-selected {
        box-shadow: inset 0 0 0 2px rgba(0,123,255,0.35);
        background-color:rgb(188 220 255) !important;
        transition: background-color 0.12s, box-shadow 0.12s;
    }
    .fc .fc-daygrid-day-frame{
        min-height: unset;
    }

    .calendar_toolbar_wrap {
        position: fixed;
        left: 50%;
        bottom: 10px;
        transform: translateX(-50%); /* center horizontally */
        z-index: 99;
    }
    .calendar_toolbar{
        background-color: #027BFF;
        color:#fff;

        transform: translateX(-50%);
        z-index: 999; /* optional */         
        border-radius: 10px;
        padding: 10px 30px;
        border:1px solid #ccc;

        transform: translateY(120%);
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .calendar_toolbar.show {
        transform: translateY(0);
    }
    .calendar_toolbar .btn{
        font-size: 12px;
        color:#fff !important;
        background-color: transparent !important;
        border-color: transparent !important;
    }
    .calendar_toolbar .btnCreateTask.active{
        border:1px solid #fff !important;
    }
    .calendar_toolbar .btn:hover{
        border:1px solid #fff !important;
    }
    .calendar_toolbar .btnCreateTask.active,.calendar_toolbar .btnCreateTask:hover{
        color:#000 !important;
        border:1px solid #000 !important;
    }
    .calendar_toolbar .clear{
        display: inline-block;
        width: 1px;
        height: 26px;
        background: #ccc;
        vertical-align: middle;
    }


.tooltip {
    opacity: 0;
    transition: opacity 0.2s ease;
}

.tooltip.show {
    opacity: 1;
}

.bs-tooltip-bottom .tooltip-inner {
    transform: translateY(8px);
    transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
}

.bs-tooltip-bottom.show .tooltip-inner {
    transform: translateY(0);
}

    
    .calendar_toolbar .btnCreateTask{
        position:relative;
        background: #e9f2f8 !important;
        color:#000 !important;
    }
    .calendar_toolbar .btnCreateTask::after{
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 30%;          /* 👈 underline width (50% of button) */
        height: 2px;
        background: #027bff ;
        transform: translateX(-50%);
    }

    .calendarAddTask{
        position: absolute;
        right: 5px;
        border: 1px solid #ccc;
        border-radius: 50%;
        height: 20px;
        width: 20px;
        line-height: 20px;        
        z-index: 99999;
        background-color: #027BFF;    
        color:#fff;
        display: none;
    }

    .fc-day:hover .calendarAddTask{
        display: inline-block;
    }

    .fc-timeGridDay-view .calendarAddTask{
        top:15px;
    }

    .fc-timeGridDay-view .fc-daygrid-event-harness .fc-event{
        max-width:calc(100% - 30px) !important;
    }
    .fc-timegrid-col-events{
        width:100%;
    }

    .fc-timegrid-cols .calendarAddTask{
        display: none;
    }
    

    .tasks_wrap #wcrm_calendar .admin-initials-0{
        background-color: #efefef !important;
        color: #000 !important;
    }

    .task-detail .action-btn a, .task-detail .action-btn a:hover{
        text-decoration: none;
    }
        
    <?php 
    foreach($wcrm_admins as $admin){
        echo '.tasks_wrap #wcrm_calendar .admin-initials-'.$admin['ID'].'{
                    background-color: '.gArrayItem($admin,'icon_bg_color').' !important;
                    color: '.gArrayItem($admin,'icon_text_color').' !important;
                }
            ';
        echo '  .tasks_wrap #wcrm_calendar .admin-initials-'.$admin['ID'].' .task,
                .tasks_wrap #wcrm_calendar .admin-initials-'.$admin['ID'].' .task h4{
                    color: '.gArrayItem($admin,'icon_text_color').' !important;
                }
            ';
        echo '.tasks_wrap .calendar .day .task .task_entry.admin-initials-'.$admin['ID'].' a{
            color: '.gArrayItem($admin,'icon_text_color').' !important;
        }';
    }
    ?>
    @media (max-width: 991px) {
        .tasks_wrap,.tasks_wrap .calendar_wrap,.tasks_wrap #details{
            width:100%;
            margin:10px 0;

        }
        .tasks_wrap #details .miniCalendars > div{
            width:100%;

        }
        .fc-dayGridMonth-view .fc-daygrid-day-frame .fc-daygrid-day-events{
            height:80px;
            font-size:7px;
        }
        .fc-event .title, .fc-event .desc{
            max-width:100%;
            overflow: visible;
        }
        .fc-event .time{
            display:none;
        }
        .fc-event .title, .fc-event .title, .fc-event .desc{
            font-size:7px;
        }
    }
</style>