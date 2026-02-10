<?php
global $wpdb,$footer_codes;


$list_id = GET_Request('list');
$list_ids = GET_Request('lists');

$pgnum = (GET_Request('page') > 0) ? GET_Request('page') : 1;
$per_page = 50;

$filter = ['per_page' => $per_page, 'pgnum' => $pgnum, 'return_total' => 1];

if($list_id > 0) $filter['form_id'] = $list_id;
if(is_array($list_ids))   $filter['list_ids'] = $list_ids;

$data           = $this->marketing_class->get_segments($filter);
$segments         = gArrayItem($data,'segments');
$total_rows   = gArrayItem($data,'total_rows');

if(is_array($list_ids) && count($list_ids) > 0){
    $pg_title = '';
    foreach($list_ids as $list_id){
        $list = get_post($list_id);
        if($pg_title != '') $pg_title .', ';
        $pg_title .= $list->post_title;

    }
    $pg_title .= ' Segments';
}elseif($list_id > 0){
    $list = get_post($list_id);
    $pg_title = $list->post_title.' Segments ';
}

$pg_title   = 'Segments';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('marketing/add-segment'),'add_txt' =>'Add Segment']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


//echo print_r_pre($segments);

// GET COMPANIES FROM USERS RESULT

$is_admin_segment = true;


?>

<form method="post" id="formSegments">
    <input type="hidden" name="list_id" value="<?php echo $list_id ?>">
<div class="row">
    <div class="col">
      <div class="au-card" style="overflow: auto;">
        <div class="table-responsive table--no-card m-b-30">
                <table class="table table-borderless table-striped table-earning Customers_segment">
                    <thead>
                        <tr>
                            <th style="width:20px">
                                <input name="checkAll" type="checkbox" value="1" >
                            </th>
                            <th class="text-left">Name</th>
                            <th class="text-left">Contacts</th>
                            <th style="width:150px">Created</th>
                            <th style="width:40px">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        foreach($segments as $segment){
                            $segment_id = gArrayItem($segment,'ID');
                            $edit_link = wcrm_admin_url('marketing/edit-segment').'?id='.$segment_id;
                            $num_contacts = intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_contacts FROM wcrm_segment_contacts WHERE segment_id = ".$segment_id,ARRAY_A),"num_contacts"));
                            ?>
                            <tr data-Customer_id="<?php echo $segment_id ?>">
                                <td>
                                    <input type="checkbox" name="segment_id[]" id="segment_<?php echo $segment_id ?>" value="<?php echo $segment_id ?>" >
                                </td>
                                <td><?php echo gArrayItem($segment,'post_title') ?></td>
                                <td><a href="<?php echo wcrm_admin_url('marketing/contacts?segment='.$segment_id ) ?>"><?php echo $num_contacts ?></td>
                                <td><?php echo gArrayItem($segment,'post_date') ?></td>
                                <td class="text-right actions">
                                    <div class="dropdown">
                                        <button class="btn btn-secondary dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-bars"></i></button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/edit-segment/').'?id='.$segment_id ?>" >Edit</a>
                                            <a class="dropdown-item" href="<?php echo wcrm_admin_url('marketing/contacts/').'?segment='.$segment_id ?>" >View Contacts</a>
                                            <a class="dropdown-item btnDeleteSegment" data-segment_id="<?php echo $segment_id ?>" href="#"  >Delete</a>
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
                        <option value="delete_selected_segments">Delete Selected</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitFormSegments">Submit</button>
                </div>
            </div>
             <div class="col-md-6  text-right">
                <div class="pagination p-0 m-0">
                    <?php echo renderPagination($total_rows,$per_page,$pgnum); ?>
                </div>
            </div>
        </div>
    </div><!-- .col -->
</div>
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
        var segment_id;
        $(document).ready(function (){

         $('#btnSubmitFormSegments').on('click',function(e){
            if($('input[name="segment_id[]"]:checked').length > 0){
                action =  $('#formSegments').find('select[name="wcrm_action"]').val();
                if(action == 'delete_selected_segments'){
                    yes_action  = function(){
                        $('#formSegments').submit();
                    }
                    wcrmConfirm('<p>Delete Selected Segment(s)?</p>','Confirm Action',yes_action);
                }
            }else{
               wcrmAlert('Please select a segment');
            }
            e.preventDefault();
        });


            $('input[name="checkAll"]').click(function (){
                $('input[name="segment_id[]"]').prop('checked',$(this).is(':checked'));
            });

            $('.btnDeleteSegment').click(function (e){
                segment_id = $(this).attr('data-segment_id');
                yes_action = function(){
                    window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_segment&id=' ?>' +segment_id;
                }
                wcrmConfirm('Delete Segment?','Confirm Action',yes_action);
                e.preventDefault();
            });
        });
    </script>
<?php $foot_codes = ob_get_clean() ?>
