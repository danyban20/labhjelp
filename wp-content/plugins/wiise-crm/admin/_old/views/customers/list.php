<?php
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Customers';


$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];



$data           = $this->users_class->get_users($filter);
$customers      = gArrayItem($data,'users');
$total_users    = gArrayItem($data,'total_users');


?>

<div class="row">
    <div class="col">
        <div class="text-right mb-3">
            <a href="<?php echo wcrm_admin_url('customers/add') ?>" class="btn btn-sm btn-primary">Add New Customer</a>
        </div>
      <div class="au-card" style="overflow: auto;">
        <div class="table-responsive table--no-card m-b-30">
            <table class="table table-borderless table-striped table-earning Customers_list">
                <thead>
                    <tr>
                        <th style="width:20px">
                            <input name="checkAll" type="checkbox" value="1" >
                        </th>
                        <th class="text-left">Email</th>
                        <th class="text-left">Name</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($customers as $customer){
                        $status = wcrm_get_status_name($customer->user_status);
                        ?>
                        <tr data-Customer_id="<?php echo $customer->ID ?>">
                            <td>
                                <input type="checkbox" name="customer_id[]" id="customer_<?php echo $customer->ID ?>" value="<?php echo $customer->ID ?>" required>
                            </td>
                            <td><a href="<?php echo wcrm_admin_url().'customers/edit?id='.$customer->ID ?>" ><?php echo $customer->user_email ?></a></td>
                            <td><?php echo stripslashes($customer->display_name) ?></td>
                            <td><span class="status status-<?php echo strtolower(str_replace(" ","-",$status)) ?>" ><?php echo $status ?></span></td>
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


<?php ob_start() ?>
    <style>
    .Customer_calender{
        border-top:1px solid #024041;
        border-left:1px solid #024041;
        width:100%;
    }
    .Customer_calender th{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;
        text-align: center;
        padding:10px;
        background: #024041;
        color:#fff;
        font-size:10px;
    }
    .Customer_calender .Customer_name{
        text-align: left;
        font-weight: normal;
        width:300px;
        min-width: 300px;
        font-size: 12px;
        background: #fff;
        color:#000;
    }
    .Customer_calender td{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;;
        overflow: hidden;
        width:40px;
    }
    .Customer_calender td > div{
        font-size:12px;
    }
    .Customer_calender td.booked{
        background: #93D050;
    }

    </style>
<?php $head_codes = ob_get_clean(); ?>


<?php ob_start() ?>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="customer_id[]"]').prop('checked',$(this).is(':checked'));
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
