<?php
global $wpdb;

$pg_title   = 'List';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('marketing/add-list'),'add_txt' =>'Add New List']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$pgnum = (GET_Request('page') > 0) ? GET_Request('page') : 1;
$per_page = 50;

$filter = ['per_page' => 30, 'pgnum' => 1, 'return_total' => 1];



$data           = $this->marketing_class->get_lists($filter);
$lists          = gArrayItem($data,'lists');
$total_rows    = gArrayItem($data,'total_rows');

// GET COMPANIES FROM USERS RESULT



$is_admin_leadgenerator = true;

?>
<form method="post" id="formLists">
    <div class="row">
        <div class="col">
          <div class="au-card" style="overflow: auto;">
            <div class="table-responsive table--no-card m-b-30">
                <table class="table-wcrm">
                    <thead>
                        <tr>
                            <th style="width:20px" >
                                <div><input name="checkAll" type="checkbox" value="1" ></div>
                            </th>
                            <th class="text-left"><div>ID</div></th>
                            <th class="text-left"><div>Name</div></th>
                            <th class="text-left"><div>Template</div></th>
                            <th class="text-left"><div>SignUps</div></th>
                            <th style="width:150px"><div>Created</div></th>
                            <th style="width:40px"><div>&nbsp;</div></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($lists as $list){
                            $list_id    = $list['ID'];
                            $edit_link = wcrm_admin_url('marketing/edit-list').'?id='.$list_id;
                            $template = get_post_meta($list_id,'template',true);
                            $template = ucwords(str_replace("-"," ",$template));
                            $num_contacts = intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_contacts FROM wcrm_contacts WHERE form_id = ".$list_id,ARRAY_A),"num_contacts"));
                            ?>
                            <tr data-Customer_id="<?php echo $list_id ?>">
                                <td>
                                    <input type="checkbox" name="list_id[]" id="leadgenerator_<?php echo $list_id ?>" value="<?php echo $list_id ?>" required>
                                </td>
                                <td><a href="<?php echo $edit_link ?>" ><?php echo $list_id ?></a></td>
                                <td><a href="<?php echo $edit_link ?>" ><?php echo $list['post_title'] ?></a></td>
                                <td><?php echo $template ?></td>
                                <td><a href="<?php echo wcrm_admin_url('marketing/contacts').'?list='.$list_id ?>" ><?php echo $num_contacts ?></a></td>
                                <td><?php echo  gArrayItem($list,'post_date') ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/edit-list/').'?id='.$list_id ?>" >Edit</a>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/contacts').'?list='.$list_id ?>" >View Contacts</a>
                                            <a class="dropdown-item btnDeleteCustomer" data-list_id="<?php echo $list_id ?>" href="#"  >Delete</a>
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
            <div class="row mt-2">
                <div class=" col-md-6">
                    <div class="mt-2">
                        <span class="d-inline">with Selected:</span>
                        <select name="wcrm_action" class="form-control form-control-sm d-inline w-auto">
                            <option value="">select action</option>
                            <option value="view_contacts">View Contacts</option>
                            <option value="delete_selected_lists">Delete Selected</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitFormLists">Submit</button>
                    </div>
                </div>
                 <div class="col-md-6  text-right">
                    <div class="pagination p-0 m-0">
                        <?php echo renderPagination($total_rows,$per_page,$pgnum); ?>
                    </div>
                </div>
            </div>
          </div>
        </div><!-- .col -->
    </div>
</form>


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
        var viewContactsUrl;
        $(document).ready(function (){
             $('#btnSubmitFormLists').on('click',function(e){
                if($('input[name="list_id[]"]:checked').length > 0){
                    action =  $('#formLists').find('select[name="wcrm_action"]').val();
                    if(action == 'delete_selected_lists'){
                        yes_action  = function(){
                            $('#formLists').submit();
                        }
                        wcrmConfirm('<p>Delete Selected List(s)?</p>','Confirm Action',yes_action);
                    }
                    if(action == 'view_contacts'){
                            let ids = [];
                            document.querySelectorAll('input[name="list_id[]"]:checked').forEach(el => {
                                ids.push(el.value);
                            });

                            // Build URL parameters: ids[]=1&ids[]=2&ids[]=3
                            let params = new URLSearchParams();
                            ids.forEach(id => params.append('lists[]', id));

                            // Example: redirect or log
                            let url = '<?php echo wcrm_admin_url('marketing/contacts')?>?' + params.toString();
                            
                            alert(url);
                        window.location = url;
                    }
                }else{
                   wcrmAlert('Please select a contact');
                }
                e.preventDefault();
            });

            $('input[name="checkAll"]').click(function (){
                $('input[name="list_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteCustomer').click(function (e){
                if(confirm('Delete Admin?')){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_admin&id=' ?>' + $(this).attr('data-list_id');
                }
                e.preventDefault();
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
