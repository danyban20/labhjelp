    <!-- Fontfaces CSS-->
    <link href="css/font-face.css" rel="stylesheet" media="all">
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

    <style type="text/css">
        body{
            color: #000;
        }
        .form-control {
            -webkit-border-radius: 4px;
            -moz-border-radius: 4px;
            border-radius: 4px;
            border-color: #FD780E;
        }
        .menu-sidebar, .menu-sidebar .logo{
            background: #102972;
            color:#fff;
        }
        .menu-sidebar .logo{
            border-right:0px none;
        }
        .menu-sidebar a, .navbar-sidebar .navbar__list li a{
            color:#fff;
        }

        .header-desktop{
            background:#F0E8D5;
            color:#004041;
        }
        .header-desktop a, .account-item > .content > a, .noti__item i{
            color:#004041;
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

    </style>