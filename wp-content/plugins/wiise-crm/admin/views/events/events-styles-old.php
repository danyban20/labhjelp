<style type="text/css">

    .events_wrap .calendar-container {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .events_wrap .calendar{
        width: 100%;
        border-collapse: collapse;
    }

    .events_wrap .calendar th, .calendar td {
        border: 1px solid #E8E8E8;
        padding: 10px;
        text-align: center;
    }

    .events_wrap .calendar th {
        color:#969696;
        font-weight: 500;
    }

    .events_wrap .calendar td {
        cursor: pointer;
    }

    .events_wrap .calendar .empty{
        background-color: #FAFAFA;
    }

    .events_wrap .calendar .day {
        padding:0;
    }

    .events_wrap .calendar .day .event{
        position: relative;
        padding-top:10px;
        padding-left: 10px;
        text-align: left;
        overflow: hidden;
        font-size: 12px;
        font-weight: 400;
    }
    .events_wrap .calendar .day .event .daynum{
        font-size: 16px;
        font-weight: 400;
        color: #969696;
    }

    .events_wrap .calendar .day .event .event_entry{
        white-space: nowrap;
        border-top-left-radius: 3px;
        border-bottom-left-radius: 3px;
        border-left:3px solid #999;
        background-color: #ccc;
        color: #999;
        width:100%;
        padding:3px 3px 3px 5px;
        margin-bottom: 5px;
    }


    .events_wrap .calendar .day.today, .events_wrap .calendar .day:hover {
        background: #E3F2FF;
        
    }
    .events_wrap .calendar .day.today > div{
        outline:2px dashed #D4D5F4;
    }



    @media (max-width: 600px) {
        .calendar th, .calendar td {
            padding: 8px;
            font-size: 14px;
        }
    }



    .calendar .event_entry .title{
        white-space: nowrap; /* Prevent the text from wrapping */
        overflow: hidden; /* Hide overflow text */
        text-overflow: ellipsis; /* Add "..." at the end if the text overflows */
        max-width: calc(100% - 50px);
        float:left;
    }
    .calendar .event_entry .time{
        float:right;
    }
    .calendar .event_entry:after{
        display:block;
        clear:both;
    }

    .events_wrap .calendar_week{
        width:100%;
        border-collapse: collapse;
    }

    .events_wrap .calendar_week .th, .calendar_week .td {
        border: 1px solid #E8E8E8;
        padding: 3px 10px;
        text-align: center;
        float:left;
        width:calc(100% / 8);
    }
    .events_wrap .calendar_week .thead{
        display: block;
    }
    .events_wrap .calendar_week .tbody{
        overflow: hidden;
        display:block;
        height:calc(100vh - 200px);
    }
    .events_wrap .calendar_week .tr{
        display:block;
    }
    .events_wrap .calendar_week .tr:after{
        clear:both;
        content:'';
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


    <?php 
    foreach($wcrm_admins as $admin){
        echo '.events_wrap .calendar .day .event .event_entry.admin-initials-'.$admin['ID'].'{
                    background-color: '.gArrayItem($admin,'icon_bg_color').' !important;
                    color: '.gArrayItem($admin,'icon_text_color').' !important;
                    border-color: '.gArrayItem($admin,'icon_text_color').' !important;
                }
            ';
        echo '.events_wrap .calendar .day .event .event_entry.admin-initials-'.$admin['ID'].' a{
            color: '.gArrayItem($admin,'icon_text_color').' !important;
        }';
    }
    ?>

</style>