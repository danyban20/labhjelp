<?php 
global $wcrm_admins;
$meta_title = wrcm_get_app_admin_name();
$head_codes = '';
$foot_codes = '';

$daysOfWeek2    = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

$st             = $this->tasks_class->get_services_types();
$services_types = gArrayItem($st,'services_types');

$logged_user = wp_get_current_user();
$logged_user_firstname = get_user_meta($logged_user->ID,'first_name',true);


ob_start();
include("views/".$admin_file.'.php');
$page_content = ob_get_clean();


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
    <title><?php echo $meta_title ?></title>

    <?php include('inc/head_codes.php'); ?>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <?php echo $head_codes ?>
</head>

<body class="">
    <div class="page-wrapper">

        <div class="notification-bar"></div>
        <?php include('inc/header-mobile.php'); ?>
        <?php include('inc/sidebar.php'); ?>


        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <?php include('inc/header.php'); ?>
            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content pl-2 pr-2">
                    <div class="container-fluid">
                        <?php echo $page_content ?>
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

    echo $foot_codes;

    ?>

</body>

</html>
<!-- end document-->