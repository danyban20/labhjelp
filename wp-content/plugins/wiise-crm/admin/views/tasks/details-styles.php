    <style type="text/css">

        .header-desktop{
            position: absolute;
        }
        .dropdown-toggle::after{
            display:none;
        }

        .task_detail_wrap{
            margin-left:-10px;
            width:calc(100vw - 270px);
            overflow: hidden;
            margin-bottom: 100px;
        }
        .task_detail_wrap > div{
            display:inline-block;
            vertical-align: top;
            overflow-x: hidden;
            position: relative;
        }
        .task_detail_wrap > div > div{
            padding-right:10px;
        }
        .task_detail_wrap .details-1, .task_detail_wrap .details-3{
            width:calc(20% - 4px);
        }

        .task_detail_wrap .details-1 > div, .task_detail_wrap .details-2 > div{
        }

        .task_detail_wrap .details-2{
            width:calc(60% - 4px);
        }

        .task_detail_wrap .details-2 > .card > .card-body{
            padding-left: 0;
            padding-right:0;
        }
        .task_detail_wrap .details-2 .card-body #activities{
            padding-left: 15px;
            padding-right:15px;
            position: relative;
        }

        .task_detail_wrap .details-4{
            width:calc(40% - 4px);
        }


        .task_detail_wrap.sticky > .details-1:hover > div, .task_detail_wrap.sticky > .details-3:hover > div, .task_detail_wrap.sticky > .details-4:hover > div{
        }

        .details-1, .details-2, .details-4 {
            transition: width 0.5s ease, opacity 0.5s ease;
        }

        .card a, .card button i, .card .arrow i{
            color:#142c47 !important;
        }
        .card a:hover{
            text-decoration: underline;
        }

        .task_detail_wrap .card-body{
            font-size:12px;
        }

        .topboxes .boxes > div{
            float:left;
            max-width:20%;
        }

        .task_summary{

        }
        .task_summary > div{
            float:left;
            width:20%;
            text-align: center;
        }
        .task_summary h6{
            color:#858585;
            padding:0px 10px;
            font-size:12px;
        }
        .task_summary h2{
            color:#027BFE;
            font-size:22px;
            margin:10px 0;
            padding:0px 10px;
            overflow: hidden;
        }
        .task_summary h4{
            color:#027BFE;
            font-size:14px;
            padding:0px 10px;
        }
        .task_summary:after{
            display:block;
            content:"";
            clear:both;
        }

        .task_detail_wrap .card-title{
            font-size:16px;
            font-weight: 500;
            color:#142D46;
        }

        #activities{
            position: relative;
            overflow: hidden;
        }
        .activity{
            border:1px solid #DCE3E9;
            border-radius: 10px;
            margin-bottom:10px;
            background-color: #fff;
        }
        .activity.pinned{
            box-shadow: 0px 3px 10px #ccc;
        }
        .activity.reply, .replySub{
            margin-left:40px;
            background-color: #F2F6F9;
        }
        .activity .title{
            color:#142D46;
            font-weight: bold;
            font-size:16px;
            font-weight: 600;
        }
        .activity i{
            color:#102972;
            font-size:20px;
        }
        .activity i.fa-paper-plane{
            color:#00ab2e !important;
        }
        .activity .date{
            font-size:12px;
            text-align: right;
            color:#999;
            font-style: italic;
        }
        .activity .action{
            font-weight:bold;
        }
        .activity > .row > .col-1{
            text-align: center;
        }
        .activity > .row > .col-1 i{
            font-size:40px;
        }

        .activity.author-admin .title{
            color:#0F66D0;
        }
        .activity.author-admin i{
            color:#E36304;
        }

        .activity.action-added .title{
            color:#102972 !important;
        }

        .activity-item .col-md-4{
            position:relative;
        }
        .activity-item .col-md-4 .date{
            padding-right:35px;
        }
        .activity-item .col-md-4 .action{
            position:absolute;
            top:-5px;
            right:10px;
        }
        .activity-item .col-md-4 .action .dropdown-item{
            font-size: 14px;
        }

        .activity-item{
            position: relative;
            color: #4C555D;
            font-size: 12px;
            font-weight: 400;
        }
        .activity-item .icon{
            position: absolute;
            left:0;
            top:0;
            width:75px;
            background-color: #E2F2FE;
            height:100%;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }
         .reply .activity-item .icon{
            background-color: #F2F6F9;
        }
        .activity-item .icon > div{
            border:1px solid #4C5866;
            border-radius: 50%;
            width:50px;
            height:50px;
            background-color: #fff;
            position: absolute;
            top: calc(50% - 25px);
            right: calc(50% - 25px);
            padding:11px;
        }
        .activity-item .detail{
            width:calc(100% - 110px);
            margin-left:90px;
            margin-right:20px;
            position: relative;
            padding:15px 0;
        }
        .activity-item .detail .title{
            width:calc(100% - 135px);
        }
        .activity-item .detail .date{
            position: absolute;
            top:15px;
            right:30px;
        }
        .activity-item .detail .action{
            position: absolute;
            top:10px;
            right:5px;
        }
        .activity-item .arrow{
            position:absolute;
            top:0;
            right:0;
            height:100%;
            width:20px;
            background-color: transparent;
            transition: background-color 0.5s ease;
        }
        .activity-item:hover .arrow{
            background-color: #E2F2FE;
        }
        .activity-item .arrow i{
            position: absolute;
            top:calc(50% - 10px);
            right:5px;
            opacity: 0; /* Initially hidden */
            visibility: hidden; /* Prevent it from affecting layout */
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        .activity-item:hover .arrow i{
            opacity: 1; /* Fully visible */
            visibility: visible; /* Ensure it appears */
        }
        .activity-item:after{
            clear:both;
            content:'';
            display: block;
        }

        .inspection_dates_form .form-control{
            padding-left:30px;
        }
        .inspection_dates_form .col-5 > div{
            position:relative;
        }
        .inspection_dates_form .col-5 > div i, .inspection_dates_form .col-5 > div img{
            position:absolute;
            top:5px;
            left:5px;
            width:20px;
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

        .inspection_task_tbl, .products_request_tbl_1{
            border-left:5px solid #027afe;
            padding:10px;
            background-color: #F1F6F9;
            border-radius: 5px;
            margin-top:5px;
            margin-bottom:5px;
            display:inline-block;
            width:auto;
            min-width:200px;
        }

        .activity.reply .inspection_task_tbl,.activity.reply  .products_request_tbl_1{
            background-color: #fff;
        }
        .inspection_task_tbl i{
            font-size:12px;
            color:#000 !important;
        }

        .inspection_data_tbl i.fa-check{
            color:#00AB2E !important
        }

        .activity_detail_box .timestamp{
            text-align: right;
            margin-top:-10px;
            margin-bottom: 20px;
        }

        .products_request_tbl_1 img{
            width:20px;
        }

        .products_request_tbl_1 > div > div{
            line-height:25px;
        }
        .products_request_tbl_1 > div > div > span{
            display:inline-block;
            width:30px;
        }
        activity-action .action-btn{

        }

        .activity_detail_box .action-btn{
            margin-top:20px;
            border-top:1px solid #c6ced4;
            margin-left:-1.25rem;
            margin-right:-1.25rem;
            margin-bottom:10px;
            padding-left:1.25rem;
            padding-right:1.25rem;
            padding-top:10px;
        }
        .activity_detail_box .action-btn > div{
        }
        .action-btn > div button{
            width:calc(100% - 46px);
            display: inline-block;
        }
        .action-btn > div .dropdown{
            display:inline-block;
            width:20px;
        }

        .gmail_quote, .yahoo_quoted{
            display:none;
        }
        .activity #reply-intro{
            display:none;
        }
        .activity blockquote{
            display:none;
        }

        .activity wcrm@wiise.no{
            display:none;
        }
        .activity .dropdown button:after{
            display:none;
        }
        .activity .dropdown button i{
            font-size:16px;
        }
        .activity-spacer{
            /*display:none;*/
        }
        .editable .edit-btn{
            display:none;
        }
        .editable:hover .edit-btn{
            display:inline-block;
        }

        .dropdown-menu{
            border-radius: 10px;
        }
        .dropdown-menu a{
            font-size:13px;
            padding-top:1px;
            padding-bottom: 1px;
            padding-left:15px;
            padding-right:15px;
        }
        .dropdown-menu a:hover{
            background-color: #E2F2FE;
        }
        .bootstrap-datetimepicker-widget .timepicker-hour,
        .bootstrap-datetimepicker-widget .timepicker-minute,
        .bootstrap-datetimepicker-widget .timepicker-second{
            font-size:12px;
        }

        .other_cases{
            padding:0;
        }
        .other_cases ul{
            list-style: none;
        }
        .other_cases ul li{
            border-bottom:1px solid #ccc;
            padding-top:8px;
            padding-bottom:8px;
            padding-left:1.25rem;
            padding-right:1.25rem;
        }
        .other_cases ul li a{
            color:#142c47;
        }
        .other_cases ul li a i{
            font-size:20px;
            margin-right:5px;
        }
        .other_cases ul li a:hover{
            color:#f16d0a;
        }
        .other_cases ul li:last-child{
            border-bottom:0px none;
        }
        .inspection_details .card-body, 
        .task_history .card-body{
            padding:0px 0px 10px 0px;
        }
        .inspection_details .card-body table tr th, 
        .task_history .card-body table tr th{
            padding-top:10px;
        }
        .inspection_details .card-body table tr th:first-child, 
        .inspection_details .card-body table tr td:first-child,
        .task_history .card-body table tr th:first-child,
        .task_history .card-body table tr td:first-child{
            padding-left:15px;
        }
        .inspection_details .card-body table tr th:last-child, 
        .inspection_details .card-body table tr td:last-child,
        .task_history .card-body table tr th:last-child,
        .task_history .card-body table tr td:last-child{
            padding-right:15px;
        }
        .collapse .card-body{
            background-color: #f8fdfe;
        }
        .collapse .card-body .form-control{
            background-color: #fefeff;
            border-color:#c6cfd5 !important;
        }


        .custom-dropdown {
             position: relative;
            width: auto;
            display: inline-block;
        }
        .custom-dropdown-toggle {
            
            border-radius: 0.25rem;
            background-color: #fff;
            padding: 0px 30px 0px 0px;
            width: 100%;
            text-align: left;
            cursor: pointer;
            position:relative;
        }
        .custom-dropdown-toggle:focus{
            border: 1px solid #ced4da;
        }
        .custom-dropdown-toggle i{
            position:absolute;
            right:10px;
            top:0px;
            font-size:20px;
        }
        .custom-dropdown-menu {
            position: absolute;
            width: 250px;
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            background-color: #fff;
            z-index: 1000;
            display: none;
        }
        .custom-dropdown-menu.show {
            display: block;
        }
        .custom-dropdown-item {
            padding: 10px;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
        }
        .custom-dropdown-item:last-child {
            border-bottom: none;
        }
        .custom-dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .formCheck{
            display: none;
        }
        .formCheck button i{ 
            color:#fff !important;
            font-size:12px;
        }

        .activityActionBoxes .card-title.admin .admin-initials{
            background-color: #0F66D0;
        }

        .activityActionBoxes .card-title.admin{
            color:#0F66D0;
        }

        .task_detail_wrap > .details-2{
            overflow-y: hidden;
        }
        .task_detail_wrap > .details-2 .card-body{
            position: relative;
        }


        body.sticky .main-content{
            padding-top:220px;
        }

        body.sticky .header-desktop, body.sticky .pg_title, body.sticky .footer{
            display: none;
        }
        .topboxes .action{
            display: none;
        }
        body.sticky .topboxes{
            position:fixed;
            width:calc(100% - 250px);
            top:0;
            left:250px;
            background-color: #fff;
            z-index: 9;
            padding:5px 20px;
            border-bottom: 1px solid #C8CFD4;
            box-shadow: 0px 0px 5px #c8cfd4;
        }
        body.sticky .topboxes .boxes > div > div{
            padding:5px 10px;
            margin-bottom: 0;
        }
        body.sticky .topboxes .boxes > div h5{
            font-size:12px;
        }
        body.sticky .topboxes .boxes > div h4{
            font-size:14px;
        }
        body.sticky .topboxes .action{
            top:5px;
            display: block;
        }

        body.sticky .task_detail_wrap{
            overflow-x: visible;
            position:fixed;
            top:75px;
            z-index: 1;
            height:calc(100vh - 80px);
            background-color: #fff;
        }

        body.sticky .task_detail_wrap > div{
            overflow: visible;
            height:calc(100vh - 80px);
        }

        body.sticky .task_detail_wrap > .details-2 > .card > .card-body #activities{
            position: relative;
            overflow: visible;
            height:calc(100vh - 150px);
        }
        body.sticky .activity-spacer{
            display:block;
        }
        .activity.pinned{
            position:fixed;
            z-index: 1;
        }


        [data-toggle="openDetail"]{
            cursor: pointer;
        }


        .status-badge{
            border-radius:10px;
            display: inline-block;
            font-size:12px;
            padding:5px 15px;
        }

        .table-prod_quotes{
            box-shadow: none;
            border-collapse: separate; border-spacing: 0;
            color:#142d46;
            width:100%;
        }
        .table-prod_quotes thead th{
            background-color: transparent;
            border:0;
            padding:0px 0px 7px;
            border-right: 0px;
            position: relative;
        }

        .table-prod_quotes thead th > div{
            background-color: #e3f3fe;
            padding:5px 7px;
            font-size: 12px;
            font-weight: 600;
            height: 100%; /* Match the height of the parent `th` */
            min-height:35px;
            display: flex; /* Use flexbox to ensure the div stretches */
            align-items: center; /* Optional: center the content vertically */
        }

        .table-prod_quotes thead th:first-child > div{
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            padding-left:10px;
        }
        .table-prod_quotes thead th:last-child > div{
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            padding-right:10px;
        }


        .table-prod_quotes tbody{
        }
        .table-prod_quotes tbody td{
            font-size: 12px;
            padding:7px;
        }
        .table-prod_quotes tbody td:first-child{
            padding-left:0;
        }
        .table-prod_quotes tbody td:last-child{
            padding-right:0;
        }

        .table-prod_quotes tbody.styled{

        }

        .table-prod_quotes tbody.styled tr td{
            background-color: #fff;
            border-top:1px solid #C8CFD4;
        }
        .table-prod_quotes tbody.styled tr:nth-child(even) td{
            background-color: #F2F6F9;
        }
        .table-prod_quotes tbody.styled td:first-child{
            border-left:1px solid #C8CFD4;
            padding-left: 7px;
        }
        .table-prod_quotes tbody.styled td:last-child{
            border-right:1px solid #C8CFD4;
            padding-right:7px;
        }

        .table-prod_quotes tbody.styled tr:first-child td:first-child{
            border-top-left-radius: 10px;
        }
        .table-prod_quotes tbody.styled tr:first-child td:last-child{
            border-top-right-radius: 10px;
            border-right:1px solid #C8CFD4;
        }

        .table-prod_quotes tfoot tr td{
            background-color:#E3F2FF;
            border-top:1px solid #C8CFD4;
            border-bottom:1px solid #C8CFD4;
            padding: 7px;
        }

        .table-prod_quotes tfoot tr td:first-child{
            border-bottom-left-radius: 10px;
            padding-left: 7px;
            border-left:1px solid #C8CFD4;
        }

        .table-prod_quotes tfoot tr td:last-child{
            border-bottom-right-radius: 10px;
            padding-right:7px;
            border-right:1px solid #C8CFD4;
        }

        #product_quotes_box .card-body{
            padding-left:0;
            padding-right:0;
        }

        #product_quotes_box  .row{
            font-size:10px;
            color:#027BFF !important;
            margin:0;
        }
        #product_quotes_box  .row > div:first-child{
            padding-left:15px;
        }
        #product_quotes_box  .row > div:last-child{
            padding-left:0;
            padding-right:15px;
        }
        #product_quotes_box  .row > div:last-child button{
            padding:0 !important;
        }
        #product_quotes_box  .row > div:last-child button img{
            height:15px;
            margin-top: -10px;
        }

        #product_quotes_box .table tr td,  #product_quotes_box .table tr th{
            padding:3px;
            border-bottom:0px;
        }
        #product_quotes_box .table tr td:first-child, #product_quotes_box .table tr th:first-child{
            padding-left:15px;
        }
        #product_quotes_box .table tr td:last-child, #product_quotes_box .table tr th:last-child{
            padding-right:15px;
        }
        #wall_action{
            position: absolute;
            bottom: 0;
            width: calc(100% - 30px);
            left: 15px;            
        }

        @media screen and (max-width: 1490px) {
            .task_detail_wrap .card-title{
                font-size:16px;
            }
        }
    </style>
