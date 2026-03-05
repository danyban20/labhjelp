<style type="text/css">

    .dropdown-toggle::after{
        display:none;
    }
    .dropdown-toggle:hover{
        text-decoration: none !important;
    }

    .calendar_wrap .card-header .calendar_title{
        max-width:450px;
        width:calc(100% - 150px);
        float:left;
    }

    .calendar_wrap .card-header .calendar_title > div{
        vertical-align: top;
    }
    .calendar_wrap .card-header .calendar_title > div h4{
        line-height: 30px;
        font-weight: 400;
        font-size: 20px;
    }

    .calendar_wrap .card-header .calendar_view_type{
        float:right;
    }
    .calendar_wrap .card-header .calendar_view_type .dropdown-toggle{
        font-size:20px;
        font-weight: 400;
    }
    .calendar_wrap .card-header:after{
        clear:both;
        content:'';
    }

    .tasks_wrap{
        margin-left:-10px;
        width:calc(100vw - 300px);
        overflow: hidden;
        margin-bottom: 100px;
    }
    .tasks_wrap > div{
        display: inline-block;
        vertical-align: top;
    }
    .tasks_wrap .calendar_wrap{
        width:60%;
    }
    .tasks_wrap #details{
        width:calc(40% - 4px);
    }
    .tasks_wrap #details > .task-detail{
        margin-left:10px;
    }

    .tasks_wrap #details .miniCalendars > div{
        display:inline-block;
        width:calc(50% - 4px);
        vertical-align: top;
    }

    .tasks_wrap #details .miniCalendars th{
        font-size:9px;
    }

    .tasks_wrap #details .miniCalendars td:hover{
        background-color: ##E3F2FF !important;
    }


    .card a, .card button i, .card .arrow i{
        color:#142c47 !important;
    }
    .card a:hover{
        text-decoration: underline;
    }

    .tasks_wrap .card-body{
        font-size:12px;
    }

    .calendar .calendar-header th div{
        font-size: 13px !important;
    }

    .card a.btn-plain-orange{
        font-size:14px;
        color:#FD780D !important;
    }
    .btn-addMoreInspectionDate:hover{
        color:#027bff !important;
    }

    .card a.activityActionBoxes .inspection_data_tbl{
        margin-bottom: 20px;
    }


    [data-toggle="openDetail"]{
        cursor: pointer;
    }

    #wcrm_calendar{
        border: 1px solid #C8CFD4;
        padding:10px;
        border-radius: 15px;
    }
    .fc-header-toolbar{
        margin-top:-10px;
        margin-left:-10px;
        margin-right:-10px;
        background-color: #e2f2fe;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
        color: #142c47;        
        padding:3px 10px 3px 0px;
    }
    .fc .fc-toolbar-title{
        font-size:16px;
    }

    .fc-view-harness{
    }

    .fc-dayGridMonth-button, .fc-timeGridWeek-button, .fc-timeGridDay-button{
        display:none !important;
    }

    @media screen and (max-width: 768px) {
        .tasks_wrap, .tasks_wrap .calendar_wrap, .tasks_wrap #details{
            padding-bottom:30px;
        }
    }
    @media screen and (max-width: 1490px) {
        .tasks_wrap .card-title{
            font-size:16px;
        }


    }

    @media screen and (max-width: 1200px) {
    }

</style>
