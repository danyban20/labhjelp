<?php
global $wpdb;


$where = ' 1 ';

if($logged_user_role != 'administrator'){
    $where = " user_id =  ".$logged_user_id;
}


if(GET_Request('curday') != ''){
    $time   = GET_Request('curday');
    $month  = date("n",$time);
    $year   = date("Y",$time);
    $day    = date("j",$time);
}elseif(GET_Request('month') != ''){
    $tmp    = explode("-",$_GET['month']);
    $month  = $tmp[0];
    $year   = $tmp[1];
}else{
    $month  = date("n");
    $year   = date("Y");
    $day    = date("j");

    //echo $day.' - '.date("t");
    if( $day == date("t") ) $month++; // SET TO NEXT MONTH IF THE NEXT DAY IS LAST DAY OF MONTH BECAUSE ITS BLOCK
}


$start_date = mktime(0,0,0,$month,1,$year);
$end_date   = mktime(23,59,59,$month,date('t',$start_date),$year);

$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];



$leadgens       = $this->leadgen_class->get_leadgenerators($filter);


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
    <title>Wiise CRM Admin | Lead Generators</title>

    <?php include('inc/head_codes.php'); ?>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
    .leadgen_calender{
        border-top:1px solid #024041;
        border-left:1px solid #024041;
        width:100%;
    }
    .leadgen_calender th{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;
        text-align: center;
        padding:10px;
        background: #024041;
        color:#fff;
        font-size:10px;
    }
    .leadgen_calender .leadgen_name{
        text-align: left;
        font-weight: normal;
        width:300px;
        min-width: 300px;
        font-size: 12px;
        background: #fff;
        color:#000;
    }
    .leadgen_calender td{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;;
        overflow: hidden;
        width:40px;
    }
    .leadgen_calender td > div{
        font-size:12px;
    }
    .leadgen_calender td.booked{
        background: #93D050;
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
                        <?php showSuccessMsg() ?>
                        <div class="row">
                            <div class="col">
                                <div class="text-right mb-3">
                                    <a href="<?php echo wcrm_admin_url('leadgens-add') ?>" class="btn btn-sm btn-primary">Add New Generator</a>
                                </div>
                              <div class="au-card" style="overflow: auto;">
                                <div class="table-responsive table--no-card m-b-30">
                                    <table class="table table-borderless table-striped table-earning leadgens_list">
                                        <thead>
                                            <tr>
                                                <th style="width:20px">
                                                    <input name="checkAll" type="checkbox" value="1" >
                                                </th>
                                                <th class="text-left">Name</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            foreach($leadgens as $leadgen){

                                                ?>
                                                <tr data-leadgen_id="<?php echo $leadgen['ID'] ?>">
                                                    <td>
                                                        <input type="checkbox" name="leadgen_id[]" id="leadgen_<?php echo $leadgen['ID'] ?>" value="<?php echo $leadgen['ID'] ?>" required>
                                                    </td>
                                                    <td><a href="<?php echo wcrm_admin_url().'leadgens-edit?id='.$leadgen['ID'] ?>" ><?php echo stripslashes($leadgen['name']) ?></a></td>
                                                    <td><?php echo $leadgen['status'] ?></td>
                                                </tr>
                                                <?php 
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                              </div>
                            </div><!-- .col -->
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


    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="leadgen_id[]"]').prop('checked',$(this).is(':checked'));
            });
        });
    </script>

    <?php
    include('inc/leadgen-modal.php');
    ?>

</body>

</html>
<!-- end document-->