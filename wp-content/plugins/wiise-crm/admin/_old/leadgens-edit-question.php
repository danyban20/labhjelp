<?php 
global $wpdb;

$leadgen_question   = $this->leadgen_class->get_question(GET_Request('question'));
$leadgen_step       = $this->leadgen_class->get_step(gArrayItem($leadgen_question,'step_id'));
$questions          = $this->leadgen_class->get_questions(gArrayItem($leadgen_question,'step_id'));
//echo print_r_pre($leadgenerator);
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
    <title>Wiise CRM Admin | Add Lead Generator Question</title>

    <?php include('inc/head_codes.php'); ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
                                    <a href="<?php echo wcrm_admin_url('leadgens-edit-step').'?step='.gArrayItem($leadgen_step,'ID') ?>" class="btn btn-sm btn-secondary">Back to Lead Generator Step</a>
                                </div>
                            </div>
                        </div>
                        <h3 class="mb-4">Add Lead Generator Question</h3>
                        <?php include('inc/form-leadgen-question.php'); ?>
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