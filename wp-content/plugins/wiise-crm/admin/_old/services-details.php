<?php 
global $wpdb;

$service = $this->services_class->get_service(GET_Request('id'));

//echo print_r_pre($user_data);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Wiise.no">
    <meta name="keywords" content="">

    <!-- Title Page-->
    <title>Wiise CRM Admin | Service Details</title>

    <?php include('inc/head_codes.php'); ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style type="text/css">
        .activity{
            border:1px solid #FD780D;
            border-radius: 5px;
            padding:10px;
            margin-bottom:10px;
        }
        .activity i{
            color:#FD780D;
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

        .activity.author-admin{
            border-color:#102972;
        }
        .activity.author-admin i{
            color:#102972;
        }
    </style>

</head>

<body class="">
    <div class="page-wrapper">

        <?php include('inc/header-mobile.php'); ?>
        <?php include('inc/sidebar.php'); ?>


        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <?php include('inc/header.php'); ?>
            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <?php showAlertMessages() ?>
                        <div class="row">
                            <div class="col">
                                <div class="text-right mb-3">
                                    <a href="<?php echo wcrm_admin_url('services') ?>" class="btn btn-sm btn-secondary">Back to Services</a>
                                </div>
                            </div>
                        </div>
                        <h3 class="mb-4">Service Details</h3>
                        <?php include('inc/service-details.php'); ?>
                        <?php include('inc/footer.php'); ?>
                    </div>
                </div>
            </div>
            <!-- END MAIN CONTENT-->
            <!-- END PAGE CONTAINER-->
        </div>

    </div>

    
    <?php 
    include('inc/footer_codes.php');
    ?>

    <!-- full calendar requires moment along jquery which is included above -->


</body>

</html>
<!-- end document-->