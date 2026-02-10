<?php
global $wpdb;

$pg_title   = 'Products';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('products/add'), 'add_txt' => 'Add new Product']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;



$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];

$data               = $this->products_class->get_products($filter);
$products           = gArrayItem($data,'products');
$total_products     = gArrayItem($data,'total_products');

ob_start();
?>
<style>
    .products_list tr.status-unread{
        font-weight:bold !important
    }
    .products_list tr.status-unread .actions{
        font-weight: normal !important;
    }
</style>
<?php 
$head_codes = ob_get_clean();
?>
<div class="au-card" style="overflow: auto;">
    <div class="table-responsive table--no-card m-b-30">
        <table class="table-wcrm">
            <thead>
                <tr>
                    <th style="width:20px">
                        <div><input name="checkAll" type="checkbox" value="1" ></div>
                    </th>
                    <th class="text-left"><div>Product Sku/Code</div></th>
                    <th class="text-left"><div>Name</div></th>
                    <th><div>Status</div></th>
                    <th class="text-right " style="width:80px"><div>Action</div></th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach($products as $product){
                    $status     = wcrm_get_status_name_text(gArrayItem($product,'post_status'));
                    ?>
                    <tr data-product_id="<?php echo $product->ID ?>" class="<?php echo ($product['is_read'] == 1) ? 'status-read' : 'status-unread' ?>" >
                        <td><input type="checkbox" name="product_id[]" id="product_<?php echo $product['ID'] ?>" value="<?php echo $product['ID'] ?>" required></td>
                        <td><a href="<?php echo wcrm_admin_url().'products/details?id='.$product['ID'] ?>" ><?php echo gArrayItem($product,'post_name') ?></a></td>
                        <td><?php echo gArrayItem($product,'post_title') ?></td>
                        <td><span class="status status-<?php echo $status ?>" ><?php echo $status ?></span></td>
                        <td class="text-right actions">
                            <div class="dropdown">
                                <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item" href="<?php echo wcrm_admin_url('products/edit').'?id='.$product['ID'] ?>" >Edit Info</a>
                                    <a class="dropdown-item btnDeleteProduct" data-product_id="<?php echo $product['ID'] ?>" href="#"  >Delete</a>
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


<?php ob_start(); ?>
    <script type="text/javascript">
        $(document).ready(function (){
            $('input[name="checkAll"]').click(function (){
                $('input[name="product_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteProduct').click(function (e){
                if(confirm('Delete Product?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_product&id=' ?>' + $(this).attr('data-product_id');
                }
                e.preventDefault();
            });

        });
    </script>

<?php $foot_codes = ob_get_clean() ?>