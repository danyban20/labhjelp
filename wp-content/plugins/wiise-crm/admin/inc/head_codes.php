    <!-- Fontfaces CSS-->
    <link href="<?php echo wcrm_plugins_url() ?>admin/css/font-face.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/font-awesome-5/css/fontawesome-all.min.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/animsition/animsition.min.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/bootstrap-progressbar/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/wow/animate.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/css-hamburgers/hamburgers.min.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/slick/slick.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/perfect-scrollbar/perfect-scrollbar.css" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="<?php echo wcrm_plugins_url() ?>admin/css/theme.css?t=<?php echo time() ?>" rel="stylesheet" media="all">

    <link rel="stylesheet" href="<?php echo wcrm_plugins_url()?>/admin/plugins/summernote/summernote-bs4.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <style type="text/css">



        body{
            color: #000;
            font-size:13px;
            font-family: "Poppins", serif;
            font-weight: 400;
        }

        a,a:visited, a:active{
            color:#142D46;
            text-decoration: none;
        }
        .btn-plain{
            color:#000;
        }

        .main-content{
            padding-top:90px;            
        }
        .main-content h2{
            font-weight:600;
        }

        .text-blue{
            color:#027bff;
        }

        .page-container{
            background-color: #fff;
            padding-left:250px;
        }
        .menu-sidebar{
            width:250px;
        }

        .notification-bar{
            position: fixed;
            top:10px;
            z-index: 9999;
            width:100%;
            padding-left:20px;
            padding-right:20px;
            left:0;
            text-align: center;
        }
        .notification-bar .alert{
            margin-bottom:5px;
            box-shadow: 3px 3px 5px #adadad;
            position: relative;
            width:auto;
            display: inline-block;
            text-align: left;
            padding-right:40px;
        }

        .notification-bar .alert .btnCloseNotification{
            cursor: pointer;
            position:absolute;
            top:5px;
            right:10px;
            font-size:20px;
        }

        .header-desktop{
            box-shadow: none;
            left:250px;
        }

        .navbar-sidebar .navbar__list li a{
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            line-height: 25px;
        }
        .menu-sidebar .navbar__list .navbar__sub-list li a{
            padding-top: 5px !important;
            padding-bottom: 5px !important;
            line-height: 25px;
        }
        .navbar-sidebar .navbar__list li.active > a,
        .navbar-sidebar .navbar__list li:hover > a {
            color:#fff;
            background-color:#027bff;
        }

        .navbar-sidebar .js-arrow{
            position:absolute;
            right:15px;
            top:0px;
            font-size: 16px;
            cursor: pointer;
            line-height: 45px;
            padding:0px 5px;
            display:none;
        }
        .navbar-sidebar .js-arrow:before {
            content: "\f107";            
        }
        .navbar-sidebar .js-arrow.open:before {
            content: "\f106";            
        }
        .menu-sidebar .navbar__list .navbar__sub-list li a.active, 
        .menu-sidebar .navbar__list .navbar__sub-list li:hover a{
            color:#027bff !important;
            background-color:transparent;
        }

        .table-earning thead th{
            background:#F0E8D5;
            color:#000;
        }

        .au-btn--submit{
            background-color: #FD780E;    
        }

        .form-group label{
            cursor: pointer;
        }
        .btn{
            border-radius: 10px;
            padding-left:20px;
            padding-right:20px;
            padding-top:8px;
            padding-bottom: 8px;
            font-size: 18px;
            font-weight: 500;
            line-height: 23.5px;
        }
        .btn-primary {
            color: #fff;
            background-color: #FD780E;
            border-color: #FD780E;
        }
        .btn-secondary {
            color: #fff;
            background-color: #027BFF;
            border-color: #027BFF;
        }

        .btn-primary:hover {
            color: #fff;
            background-color: #024041;
            border-color: #024041;
        }
        .btn-blue{
            border:1px solid #142d46;
            background-color: #142d46;
            color:#fff !important;
        }

        .btn-white{
            border:1px solid #142d46;
            background-color: #fff;
            color:#142d46;
        }
        .btn-white:hover{
            background-color: #142d46;
            color:#fff;
        }

        .btn-sm{
            padding-left: 12px;
            padding-right: 12px;
            font-size: 13px;
            line-height: 22px;
            padding-top: 3px;
            padding-bottom: 3px;
            vertical-align: top;
        }


        .menu-sidebar .icon{
            width:20px;
            height:auto;
            margin-right:10px;
        }

        .page-wrapper{
            padding-bottom: 0;
        }

        .navbar-sidebar{
            position: relative;
            min-height: calc(100vh - 75px);
        }

        .navbar-sidebar .navbar-1{
            padding-bottom: 150px;
        }
        .navbar-sidebar li.has-sub:hover ul{
            display: block;
            position:absolute;
            left:100%;
            top:0;
            max-width:250px;
            width:100%;
            display: block;
            z-index: 99;
            padding-left:20px;
        }
        .navbar-sidebar li.has-sub.active ul{
            display:block;
            position:static !important;
            padding-left:48px !important;
        }
        .navbar-sidebar .navbar-2{
            border-top:1px solid #213f5e;
            position:absolute;
            width:100%;
            left:0;
            bottom:0;
            padding:15px 0px;
            background-color: #142D46;
        }

        .menu-sidebar .navbar__list .navbar__sub-list li a{
            color:#90ACCA;
        }


        .menu-sidebar .navbar__list .navbar__sub-list{
            padding-left:48px;
            background: #2F5173;
        }

        a.btn{
            text-decoration: none !important;
        }

        .card{
            border:0px none;
        }
        .card-title {
            font-size: 20px;
            font-weight: 500;
            color: #142D46;
        }


        .card .card-header{
            background-color:#e2f2fe;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            border-top:1px solid #C8CFD4;
            border-left:1px solid #C8CFD4;
            border-right:1px solid #C8CFD4;
            border-bottom:0px none;
            color:#142c47;
            min-height: 30px;
            padding: 5px 15px;
        }

        .card-header .dropdown-toggle::after{
            display:none;
        }

        .card .card-body{
            border-bottom:1px solid #C8CFD4;
            border-left:1px solid #C8CFD4;
            border-right:1px solid #C8CFD4;
            border-top:0px none;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            color:#4C555D;
            padding:15px;
        }

        .form-control{
            background:#f3f6f8;
            border:1px solid ##C8CFD4 !important;
            -webkit-border-radius: 4px;
            -moz-border-radius: 4px;
            border-radius: 4px;
        }
        .form-control:focus, .form-control:active{
            border:1px solid #5da8fd !important;
            outline:none !important;
            box-shadow: none;
            background:#f3f6f8;
        }
        
        .field-with-icon{
            position:relative;
        }
        .field-with-icon img, .field-with-icon i{
            position:absolute;
            width:20px;
            left:10px;
            top:5px;
        }
        .field-with-icon .form-control{
            padding-left:35px;
        }
        .menu-sidebar, .menu-sidebar .logo{
            background: #142d46;
            color:#fff;
        }
        .menu-sidebar .logo{
            border-right:0px none;
        }
        .menu-sidebar a, .navbar-sidebar .navbar__list li a{
            color:#fff;
            text-decoration: none;
        }

        .header-desktop{
            background:#DCEBF7;
            color:#004041;
        }
        .header-desktop a, .account-item > .content > a, .noti__item i{
            color:#004041;
        }


        .card .card-header.note-toolbar{
            border-radius: 0px !important;
            border:0px none !important;
        }
        h1{
            font-size:26px;
        }

        
        .table-earning thead th{
            padding-left:10px;
            padding-right:10px;
            font-size: 14px;
        }
        .table-earning tbody td{
            padding:10px;
            color:#000;
            font-size:14px;
        }

    .modal-content{
        border:0px none;
        background-color: transparent;
        border-radius: 0;
    }
    .modal-content .modal-header{
        background-color: #132C45;
        color:#fff;
        border-top-left-radius: 5px;
        border-top-right-radius: 5px;
    }
    .modal-content .modal-title{
        color:#fff !important;
        font-weight: 400;
    }
    .modal-content .modal-body{
        background-color: #fff;
    }
    .modal-content .modal-footer{
        background-color: #fff;
        border-bottom-left-radius: 5px;
        border-bottom-right-radius: 5px;
    }

    .modal .bookinginfo{
        width:100%;
        max-height:calc(100vh - 200px);
        overflow-y:auto;
        overflow-x: hidden;
        font-size:14px;
        color:#000;
    }
    .modal .bookinginfo .row > div{
        font-size:14px;
        color:#000;
    }
    .modal .bookinginfo .form-control[disabled]{
        background-color: #fff;
        border-top:0px none !important;
        border-left:0px none !important;
        border-right:0px none !important;
    }
    .modal .bookinginfo .form-control{
        background-color: #feffe3;
        color:#000;
    }
    .modal .bookinginfo .form-control[disabled]:focus{
        outline:none;
    }

    .switch.switch-default .switch-label{
        background-color: #a0a0a0;
    }

    .modal .bookinginfo .booking_totals table{
        float:right;
        width:200px;
    }
    .modal .bookinginfo .booking_totals table td{
        width:50%;
    }
    .modal .bookinginfo .booking_totals:after{
        clear:both;
    }

    #wcrm-autocomplete_result{
        position:absolute;
        width:100%;
        top:-1px;
        left:0;
        z-index: 9;
        display:none;
        border:1px solid #ccc;
        border-bottom-right-radius: 3px;
        border-bottom-left-radius: 3px;
        padding:10px;
        background: #fff4d4;
        color:#fff;
        font-size:14px;
    }

    .form-wrap{
        max-width:500px;
    }
    .form-wrap2{
        max-width: 800px;
    }

    .table-earning tbody td.text-right{
        padding-right:10px;
    }

    .navbar-sidebar .navbar__list li a, .menu-sidebar .navbar__list .navbar__sub-list li a{
        padding-top:5px;
        padding-bottom:5px;
    }

    .navbar-sidebar .navbar__list li.has-sub > a{

    }

    .formWrap{
        max-width:960px;
    }
    .formWrap .customlabel{
        position:relative;
    }
    .formWrap .customlabel label, .formWrap .customlabel label{
        position: absolute;
        font-size: 11px;
        color: #000;
        background: #fff;
        left: 10px;
        top: -5px;
        line-height: 1.2;
        display: block;
        z-index: 9;
        padding-left: 5px;
        padding-right: 5px;
        display:none;
    }

    td.actions .dropdown .dropdown-item{
        font-size:12px;
        padding:2px 10px;
    }

    .table-responsive{
        box-shadow: none !important;
    }

    .table-wcrm{
        box-shadow: none;
        border-collapse: separate; border-spacing: 0;
        color:#142d46;
        width:100%;
    }
    .table-wcrm thead th{
        background-color: transparent;
        border:0;
        padding:0px 0px 20px;
        border-right: 0px;
        position: relative;
    }

    .table-wcrm thead th > div{
        background-color: #e3f3fe;
        padding:5px 7px;
        font-size: 12px;
        font-weight: 600;
        height: 100%; /* Match the height of the parent `th` */
        min-height:50px;
        display: flex; /* Use flexbox to ensure the div stretches */
        align-items: center; /* Optional: center the content vertically */
    }

    .table-wcrm thead th:first-child > div{
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }
    .table-wcrm thead th:last-child > div{
        border-top-right-radius: 10px;
        border-bottom-right-radius: 10px;
    }

    .status-badge{
        border-radius:10px;
        display: inline-block;
        font-size:12px;
        padding:5px 15px;
    }

    .table-wcrm tbody{
    }
    .table-wcrm tbody td{
        border-top:1px solid #c6cfd5;
        background-color: #fff;
        padding:7px;
        font-size: 12px;
    }
    .table-wcrm tbody td .status-badge{
        display:block;
        text-align: center;
    }
    .table-wcrm tbody tr:nth-child(even) td{
        background-color: #f3f7f9;
    }
    .table-wcrm tbody tr:hover td{
        background-color: #037aff;
    }
    .table-wcrm tbody td:first-child{
        border-left:1px solid #c6cfd5;
    }
    .table-wcrm tbody td:last-child{
        border-right:1px solid #c6cfd5;
    }
    .table-wcrm tbody tr:last-child td{
        border-bottom:1px solid #c6cfd5;
    }

    .table-wcrm tbody tr:first-child td:first-child{
        border-top-left-radius: 10px;
    }
    .table-wcrm tbody tr:first-child td:last-child{
        border-top-right-radius: 10px;
    }
    .table-wcrm tbody tr:last-child td:first-child{
        border-bottom-left-radius: 10px;
    }
    .table-wcrm tbody tr:last-child td:last-child{
        border-bottom-right-radius: 10px;
    }

    .table-wcrm .actions .dropdown-toggle:active, .table-wcrm .actions .dropdown-toggle:focus{
        outline:none !important;
        box-shadow: none !important;
    }
    .table-wcrm .actions .dropdown-toggle::after{
        display: none;
    }

    #addServiceModal .form-group label{
        font-weight: 500;
        font-size: 14px;
    }

    .calendar-status{
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;
        font-size:12px;
        line-height: 18px;
        border-left:4px solid #ccc;
        padding-left:10px;
    }

.pagination {
    list-style: none;
    padding: 0;
    display: flex;
    gap: 5px;
    margin:10px auto;
}

.pagination li {
    display: inline-block;
}

.pagination a,
.pagination span {
    display: block;
    padding: 6px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    text-decoration: none;
    color: #333;
    background: #f9f9f9;
    transition: background 0.2s;
}

.pagination a:hover {
    background: #e9e9e9;
}

.pagination .active span {
    background: #007bff;
    color: #fff;
    border-color: #007bff;
}

.pagination .disabled span {
    color: #aaa;
    background: #f5f5f5;
    cursor: not-allowed;
}

.pagination .ellipsis span {
    border: none;
    background: transparent;
}
.status-deleted {
    border-color: transparent;
    background-color: #ff0000 !important;
    color: #ffffff !important;
}
    <?php 
    $default_status_colors  = wcrm_get_default_status_colors();
    $status_colors          = json_decode(get_option('wcrm-status_colors'),true);
    if(!is_array($status_colors)) $status_colors = [];

    foreach($default_status_colors as $default_status_color){
        foreach($status_colors as $status_color){
            if($status_color['status'] == $default_status_color['status']){
                $default_status_color['bgcolor']    = $status_color['bgcolor'];
                $default_status_color['txtcolor']   = $status_color['txtcolor'];
            }
        }

        echo '.status-'.$default_status_color['status'].'{ border-color:transparent; background-color: '.$default_status_color['bgcolor'].' !important; color:'.$default_status_color['txtcolor'].' !important;  }';

        echo '.card a.calendar-status-'.$default_status_color['status'].'{ border-color:transparent; background-color: '.$default_status_color['bgcolor'].' !important; color:'.$default_status_color['txtcolor'].' !important; border-left-color:'.$default_status_color['txtcolor'].' !important; }';


    }

    ?>


    .title_bar{

    }

    .topboxes{
        margin-bottom:15px;
        position: relative;
        width:100%;
        min-height:40px;
    }
    .topboxes .boxes{
        position: relative;
        overflow: auto;
        white-space: nowrap;
    }
    .topboxes .boxes .box{
        display:inline-block;
    }
    .topboxes .boxes .box > div{
        margin-right:15px;
        background-color:#eff9ff;
        color:#000;
        border-radius: 10px;
        padding:15px 20px;
        vertical-align: top;
        margin-bottom: 10px;
    }
    .topboxes .boxes .box > div .admin-initials{
        vertical-align: top;
        height:23px;
        width:23px;
        line-height: 23px;
        font-size: 12px;
    }
    .topboxes .boxes .box h5{
        font-size:14px;
        font-weight:400;
        white-space: nowrap; /* Prevent the text from wrapping */
        overflow: hidden; /* Hide overflow text */
        text-overflow: ellipsis; /* Add "..." at the end if the text overflows */
    }
    .topboxes .boxes .box h4{
        font-size:24px;
        line-height: 30px;
        color:#027bff;
        font-weight: 600;
        white-space: nowrap; /* Prevent the text from wrapping */
        overflow: hidden; /* Hide overflow text */
        text-overflow: ellipsis; /* Add "..." at the end if the text overflows */
    }
    .topboxes .action{
        position:absolute;
        right:0;
        top:20px;
    }
    .topboxes:after{
        content:"";
        display: block;
        clear:both;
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
        color:#142d46;
    }
    .dropdown-menu a:hover{
        background-color: #E2F2FE;
    }
    .bootstrap-datetimepicker-widget .timepicker-hour,
    .bootstrap-datetimepicker-widget .timepicker-minute,
    .bootstrap-datetimepicker-widget .timepicker-second{
        font-size:12px;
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

    .admin-initials {
        display: inline-block;
        background-color: #142D46;
        color: #fff;
        font-size: 14px;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        line-height: 28px;
        text-align: center;
        text-transform: uppercase;
    }

    .inspection_data_tbl{
        border-left:5px solid #027afe;
        padding:5px 10px;
        background-color: #fff;
        border-radius: 5px;
        margin-top:5px;
        margin-bottom:5px;
        display:inline-block;
        width:auto;
        min-width:150px;
    }
    .inspection_data_tbl i{
        font-size:12px;
        color:#000 !important;
    }

    .bootstrap-autocomplete .dropdown-item:hover,
    .bootstrap-autocomplete .dropdown-item.active, 
    .bootstrap-autocomplete .dropdown-item:active{
        background-color:#FA770C;
        color:#fff !important;
    }
    input.newCustomer{
        background-color: #ff0000 !important;
        color:#FFF;
    }
    input.existingCustomer{
        background-color: #28a745 !important;
        color:#fff;
    }

    .modal .close{
        color:#fff;
        text-shadow: none;
        opacity: 1;
    }
    .modal a:hover{
        text-decoration: underline;
    }


    @media screen and (max-width: 1490px) {
        .topboxes .boxes .box h4{
            font-size:16px;
            line-height: 25px;
        }
    }

    @media screen and (max-width: 1300px) {
        .topboxes .boxes .box h4{
            font-size:14px;
            line-height: 20px;
        }
    }
    @media screen and (max-width: 1200px) {
        .title_bar .pg_title{
            font-size:24px;
        }
        .title_bar .btn{
        }
        .topboxes .boxes .box h5{
            font-size:12px;
        }
        .topboxes .boxes .box h4{
            font-size:14px;
            line-height: 20px;
        }
    }
.table-scroll {
    overflow-x: auto;
    overflow-y: hidden;
    cursor: grab;
    user-select: none;
}

.table-scroll.active {
    cursor: grabbing;
}    

    <?php 
    $theme_colors = wcrm_get_theme_colors(1);
    ?>

    .table-wcrm tbody tr td{
        <?php if(gArrayItem($theme_colors,'table_row_text_color') != '') echo 'color:'.$theme_colors['table_row_text_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'table_row_bg_color') != '') echo 'background-color:'.$theme_colors['tabl_row_bg_color'].' !important;'."\n"; ?>
    }
    .table-wcrm tbody tr:hover td{
        <?php if(gArrayItem($theme_colors,'table_row_hover_text_color') != '') echo 'color:'.$theme_colors['table_row_hover_text_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'table_row_hover_bg_color') != '') echo 'background-color:'.$theme_colors['table_row_hover_bg_color'].' !important;'."\n"; ?>
    }
    .table-wcrm tbody tr td a{
        <?php if(gArrayItem($theme_colors,'table_row_link_text_color') != '') echo 'color:'.$theme_colors['table_row_link_text_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'table_row_link_bg_color') != '') echo 'background-color:'.$theme_colors['table_row_link_bg_color'].' !important;'."\n"; ?>
    }
    .table-wcrm tbody tr:hover td a{
        <?php if(gArrayItem($theme_colors,'table_row_link_hover_text_color') != '') echo 'color:'.$theme_colors['table_row_link_hover_text_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'table_row_link_hover_bg_color') != '') echo 'background-color:'.$theme_colors['table_row_link_hover_bg_color'].' !important;'."\n"; ?>
    }
    .card .card-body,.table-wcrm tbody td{
        <?php if(gArrayItem($theme_colors,'body_text_color') != '') echo 'color:'.$theme_colors['body_text_color'].' !important;'."\n"; ?>
    }
    .header-desktop a, .account-item > .content > a, .noti__item i,.card a, .card button i, .card .arrow i{
        <?php if(gArrayItem($theme_colors,'body_link_color') != '') echo 'color:'.$theme_colors['body_link_color'].' !important;'."\n"; ?>
    }
    .topboxes .boxes .box h4{
        <?php if(gArrayItem($theme_colors,'headline_text_color') != '') echo 'color:'.$theme_colors['headline_text_color'].' !important;'."\n"; ?>
    }
    .header-desktop a:hover, .account-item > .content > a:hover, .noti__item i,.card a:hover, .card button i, .card .arrow i{
        <?php if(gArrayItem($theme_colors,'body_link_hover_color') != '') echo 'color:'.$theme_colors['body_link_hover_color'].' !important;'."\n"; ?>
    }
    body,.page-wrapper,{
        <?php if(gArrayItem($theme_colors,'body_bg_color') != '') echo 'background-color:'.$theme_colors['body_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'body_text_color') != '') echo 'color:'.$theme_colors['body_text_color'].' !important;'."\n"; ?>
    }
    h1, h2, h3, h4, h5, h6{
        <?php if(gArrayItem($theme_colors,'body_text_color') != '') echo 'color:'.$theme_colors['body_text_color'].' !important;'."\n"; ?>
    }
    .header-desktop{
        <?php if(gArrayItem($theme_colors,'header_bg_color') != '') echo 'background-color:'.$theme_colors['header_bg_color'].' !important;'."\n"; ?>
    }
    .menu-sidebar, .menu-sidebar .logo{
        <?php if(gArrayItem($theme_colors,'sidebar_bg') != '') echo 'background-color:'.$theme_colors['sidebar_bg'].' !important;'."\n"; ?>
    }
    .navbar-sidebar .navbar-2{
        <?php if(gArrayItem($theme_colors,'sidebar_bg') != '') echo 'border-top-color:'.$theme_colors['sidebar_bg'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'sidebar_bg') != '') echo 'background-color:'.$theme_colors['sidebar_bg'].' !important;'."\n"; ?>
    }
    .menu-sidebar .navbar__list .navbar__sub-list{
        <?php if(gArrayItem($theme_colors,'sidebar_submenu_bg_color') != '') echo 'background-color:'.$theme_colors['sidebar_submenu_bg_color'].' !important;'."\n"; ?>
    }
    .menu-sidebar a, .navbar-sidebar .navbar__list li a{
        <?php if(gArrayItem($theme_colors,'sidebar_link_colors') != '') echo 'color:'.$theme_colors['sidebar_link_colors'].' !important;'."\n"; ?>
    }
    .card .card-header{
        <?php if(gArrayItem($theme_colors,'boxes_head_bg_color') != '') echo 'background-color:'.$theme_colors['boxes_head_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-top-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-right-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-bottom-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-left-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
    }
    .card .card-body{
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-top-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-right-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-bottom-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'boxes_border_color') != '') echo 'border-left-color:'.$theme_colors['boxes_border_color'].' !important;'."\n"; ?>
    }
    .table-wcrm thead th > div{
        <?php if(gArrayItem($theme_colors,'table_head_bg_color') != '') echo 'background-color:'.$theme_colors['table_head_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'table_head_text_color') != '') echo 'color:'.$theme_colors['table_head_text_color'].' !important;'."\n"; ?>
    }
    .au-btn--submit,.btn-primary{
        <?php if(gArrayItem($theme_colors,'primary_button_bg_color') != '') echo 'background-color:'.$theme_colors['primary_button_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'primary_button_text_color') != '') echo 'color:'.$theme_colors['primary_button_text_color'].' !important;'."\n"; ?>
    }
    .au-btn--submit:hover,.btn-primary:hover{
        <?php if(gArrayItem($theme_colors,'primary_button_hover_bg_color') != '') echo 'background-color:'.$theme_colors['primary_button_hover_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'primary_button_hover_text_color') != '') echo 'color:'.$theme_colors['primary_button_hover_text_color'].' !important;'."\n"; ?>
    }
    .calendar .calendar-header th div,  #main_calendar .fc-header-toolbar{
        <?php if(gArrayItem($theme_colors,'calendar_head_bg_color') != '') echo 'background-color:'.$theme_colors['calendar_head_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'calendar_head_text_color') != '') echo 'color:'.$theme_colors['calendar_head_text_color'].' !important;'."\n"; ?>
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active, .fc .fc-button-primary:not(:disabled):active, .btn-secondary{
        <?php if(gArrayItem($theme_colors,'secondary_button_bg_color') != '') echo 'background-color:'.$theme_colors['secondary_button_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'secondary_button_text_color') != '') echo 'color:'.$theme_colors['secondary_button_text_color'].' !important;'."\n"; ?>
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active:hover, .fc .fc-button-primary:not(:disabled):active:hover, .btn-secondary:hover{
        <?php if(gArrayItem($theme_colors,'secondary_button_hover_bg_color') != '') echo 'background-color:'.$theme_colors['secondary_button_hover_bg_color'].' !important;'."\n"; ?>
        <?php if(gArrayItem($theme_colors,'secondary_button_hover_text_color') != '') echo 'color:'.$theme_colors['secondary_button_hover_text_color'].' !important;'."\n"; ?>
    }
    .fc .fc-toolbar-title, #main_calendar .fc-header-toolbar a{
        <?php if(gArrayItem($theme_colors,'calendar_head_text_color') != '') echo 'color:'.$theme_colors['calendar_head_text_color'].' !important;'."\n"; ?>
    }
    .fc-theme-standard td, .fc-theme-standard th,.calendar .day,.calendar th, .calendar td{
        <?php if(gArrayItem($theme_colors,'calendar_border_color') != '') echo 'border-color:'.$theme_colors['calendar_border_color'].' !important;'."\n"; ?>
    }
    .calendar .empty{
        <?php if(gArrayItem($theme_colors,'calendar_inactive_cell_bg_color') != '') echo 'background-color:'.$theme_colors['calendar_inactive_cell_bg_color'].' !important;'."\n"; ?>
    }
    .fc .fc-daygrid-day.fc-day-today{
        <?php if(gArrayItem($theme_colors,'calendar_active_color') != '') echo 'background-color:'.$theme_colors['calendar_active_color'].' !important;'."\n"; ?>
    }
    .fc .fc-daygrid-day:hover{
        <?php if(gArrayItem($theme_colors,'calendar_cell_hover_bg_color') != '') echo 'background-color:'.$theme_colors['calendar_cell_hover_bg_color'].' !important;'."\n"; ?>
    }
    <?php 
    wcrm_set_admins_session(true);
    foreach($wcrm_admins as $admin){
        echo '  .admin-initials-'.$admin['ID'].'{
                    background-color: '.gArrayItem($admin,'icon_bg_color').' !important;
                    color: '.gArrayItem($admin,'icon_text_color').' !important;
                }
            ';
    }

    ?>

    .table-wcrm tr td > div{
        max-height: unset !important;
    }
    .admin-initials-multiple{
        background-color: #18477a  !important;
        color:#fff;
    }
    .admin-initials-multiple.fc-event .title, .admin-initials-multiple.fc-event .desc{
        color:#fff !important;
    }
    .email-tags-input::placeholder{
        font-size:11px;
        font-style: italic;
    }
    .account-dropdown .info .image .admin-initials{
        height: 55px;
        width: 55px; 
        line-height: 55px;
        font-size: 24px;
    }
    @media (max-width: 991px) {
        .header-desktop{
            left:0;
        }
        .page-container {
            padding-left:0 !important ;
        }
        .main-content{
            padding-top:10px;
        }
        .title_bar{
            margin-bottom: 20px;
        }
        .header-desktop{
            height:120px;
        }
        .header-button{
            margin-top:10px;
        }
        .page-container{
            top:60px;
        }
        .search_btns .btn{
            font-size: 8px !important;
            padding:4px 20px !important;
            margin-right:5px !important;
        }
        .btn{
            font-size:12px;
            padding:5px 20px;
        }
        .account-dropdown{
            left:0;
        }
        .p-md-0{
            padding-left:0;
            padding-right:0;
        }
    }
    .btn-gray{
        background-color: #a7a7a7;
        color:#000;
    }
    .btn-info{
        background-color: #0F66D0;
    }

    </style>

    <?php include('styles-add_event.php'); ?>
    <?php include('styles-add_task.php'); ?>
