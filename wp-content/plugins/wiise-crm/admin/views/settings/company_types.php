<?php 
global $wpdb;

$meta_title = wrcm_get_app_admin_name().' | Services Types Settings ';

$user_data = [];

$company_class  = new wcrmCOmpanies;
$data = $company_class->get_company_types();
$company_types = gArrayItem($data,'company_types');
array_push($company_types,['ID' => 0, 'post_title' => '']);

?>

<h3 class="mb-4">Company Types</h3>

<div class="card">
    <div class="card-body border-0">

        <form method="post">
            <input type="hidden" name="wcrm_action" value="save_company_types">
            <div class="table-responsive table--no-card m-b-30" style="max-width:720px">
                <table class="table table-borderless table-striped table-earning Services_list">
                    <thead>
                        <tr>
                            <th class="text-left">Name</th>
                            <th style="width:100px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                         foreach($company_types as $company_type){
                            $company_type_id = gArrayItem($company_type,'ID');
                            $task_type = '';
                            if($company_type_id > 0){

                            }
                            ?>                                                    
                            <tr>
                                <td>
                                    <input type="hidden" name="id[]" value="<?php echo $company_type_id ?>">
                                    <input type="text" name="name[<?php echo $company_type_id ?>]" value="<?php echo gArrayItem($company_type,'post_title') ?>" class="form-control form-control-sm" >
                                </td>
                                <td>
                                    <?php if($company_type_id > 0){ ?>
                                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=delete_company_type&id='.$company_type_id ?>" onclick="return confirm('Delete Company Type?')" ><i class="fa fa-trash"></i></a>
                                    <?php }else{ ?>
                                        <em>Add New</em>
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
