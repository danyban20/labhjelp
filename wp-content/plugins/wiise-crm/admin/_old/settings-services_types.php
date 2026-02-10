<?php 
global $wpdb;

$user_data = [];

$data = $this->services_class->get_services_types();
$services_types = gArrayItem($data,'services_types');

array_push($services_types,['ID' => 0, 'post_title' => '']);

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
    <title>Wiise CRM Admin | Settings > Services Types</title>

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
                        <h3 class="mb-4">Services Types</h3>

                        <div class="card">
                            <div class="card-body">

                                <form method="post">
                                    <input type="hidden" name="action" value="wcrm_save_services_types">
                                    <div class="table-responsive table--no-card m-b-30" style="max-width:720px">
                                        <table class="table table-borderless table-striped table-earning Services_list">
                                            <thead>
                                                <tr>
                                                    <th class="text-left">Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php 
                                                foreach($services_types as $service_type){

                                                    ?>                                                    
                                                    <tr>
                                                        <td>
                                                            <input type="hidden" name="id[]" value="<?php echo gArrayItem($service_type,'ID') ?>">
                                                            <input type="text" name="name[<?php echo gArrayItem($service_type,'ID') ?>]" value="<?php echo gArrayItem($service_type,'post_title') ?>" class="form-control form-control-sm" >
                                                        </td>
                                                        <td>
                                                            <?php if(gArrayItem($service_type,'ID') > 0){ ?>
                                                                <a href="<?php echo wcrm_admin_url().'?action=delete_service_type&id='.gArrayItem($service_type,'ID') ?>" onclick="return confirm('Delete Service Type?')" ><i class="fa fa-trash"></i></a>
                                                            <?php }else{ ?>
                                                                Add New
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                    <?php 
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-4">
                                        <button class="btn btn-primary" >Submit</button>
                                    </div>
                               </form>

                            </div>
                        </div>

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