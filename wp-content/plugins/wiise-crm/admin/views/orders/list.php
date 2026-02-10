<?php
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Orders';
wcrm_show_page_title_bar(['pg_title' => 'Orders', 'add_link' => wcrm_admin_url('orders/add'), 'add_txt' => 'Add new Order']);


$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];



$data           = $this->orders_class->get_orders($filter);
$orders         = gArrayItem($data,'orders');
$total_orders   = gArrayItem($data,'total_orders');


?>

<div class="row">
    <div class="col">
      <div class="au-card" style="overflow: auto;">
        <div class="table-responsive table--no-card m-b-30">
            <table class="table-wcrm">
                <thead>
                    <tr>
                        <th style="width:20px">
                            <div><input name="checkAll" type="checkbox" value="1" ></div>
                        </th>
                        <th class="text-left"><div>Order #</div></th>
                        <th class="text-left"><div>Service #</div></th>
                        <th style="width:150px"><div>Status</div></th>
                        <th style="width:40px"><div>&nbsp;</div></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($orders as $order){
                        $status = wcrm_get_status_name($order['post_status']);
                        $service = $this->services_class->get_service(get_post_meta($order['ID'],'service_id',true));
                        ?>
                        <tr data-Order_id="<?php echo $order['ID'] ?>">
                            <td>
                                <input type="checkbox" name="order_id[]" id="order_<?php echo $order['ID'] ?>" value="<?php echo $order['ID'] ?>" required>
                            </td>
                            <td><a href="<?php echo wcrm_admin_url('orders/details').'?id='.$order['ID'] ?>" ><?php echo wcrm_get_order_number($order) ?></a></td>
                            <td><?php echo ($service) ? wcrm_get_service_number($service) : '&nbsp;' ?></td>
                            <td><span class="status status-<?php echo strtolower(str_replace(" ","-",$status)) ?>" ><?php echo $status ?></span></td>
                            <td class="text-right actions">
                                <div class="dropdown">
                                    <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="<?php echo wcrm_admin_url('orders/details').'?id='.$order['ID'] ?>" >Details</a>
                                        <a class="dropdown-item btnDeleteOrder" data-order_id="<?php echo $order['ID'] ?>" href="#"  >Delete</a>
                                    </div>
                                </div>                            
                            </td>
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
    .Order_calender{
        border-top:1px solid #024041;
        border-left:1px solid #024041;
        width:100%;
    }
    .Order_calender th{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;
        text-align: center;
        padding:10px;
        background: #024041;
        color:#fff;
        font-size:10px;
    }
    .Order_calender .Order_name{
        text-align: left;
        font-weight: normal;
        width:300px;
        min-width: 300px;
        font-size: 12px;
        background: #fff;
        color:#000;
    }
    .Order_calender td{
        border-right:1px solid #024041;
        border-bottom: 1px solid #024041;;
        overflow: hidden;
        width:40px;
    }
    .Order_calender td > div{
        font-size:12px;
    }
    .Order_calender td.booked{
        background: #93D050;
    }

    </style>
<?php $head_codes = ob_get_clean(); ?>


<?php ob_start() ?>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="order_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteOrder').click(function (e){
                if(confirm('Delete Order?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_order&id=' ?>' + $(this).attr('data-order_id');
                }
                e.preventDefault();
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
