<?php 
global $wpdb;

$leadgen_step   = $this->leadgen_class->get_step(GET_Request('step'));
$leadgenerator  = $this->leadgen_class->get_leadgenerator(gArrayItem($leadgen_step,'leadgen_id'));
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
    <title>Wiise CRM Admin | Edit Lead Generator Step</title>

    <?php include('inc/head_codes.php'); ?>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style type="text/css">
        .formActions{
            display:none;
        }
        .editable{
            cursor: pointer;
        }
        .editable:hover{
            outline:1px dashed #FD780E;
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
                                    <a href="<?php echo wcrm_admin_url('leadgens-edit').'?id='.gArrayItem($leadgenerator,'ID') ?>" class="btn btn-sm btn-secondary">Back to Lead Generator</a>
                                </div>
                            </div>
                        </div>
                        <h3 class="mb-4">Edit Lead Generator Step</h3>
                        <?php 
                        if(GET_Request('version') == 'old'){
                            include('inc/form-leadgen-step-old.php'); 
                        }else{
                            include('inc/form-leadgen-step.php');     
                        }
                        
                        ?>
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