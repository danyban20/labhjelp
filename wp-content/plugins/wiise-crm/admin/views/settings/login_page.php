<?php 

global $wpdb;


$image_sets = $wpdb->get_results("SELECT * FROm wcrm_login_page_images ORDER BY ID ",ARRAY_A);

$pg_title   = 'Login Page Settings';
wcrm_show_page_title_bar(['pg_title' => $pg_title]);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

?>
<?php 
$login_page_settings = json_decode(get_option('wcrm-login_page_settings'),true);
//echo print_r_pre($login_page_settings);
if(!is_array($login_page_settings)) $login_page_settings = [];

//$image_sets = gArrayItem($login_page_settings,'image_sets');
if(!is_array($image_sets)) $image_sets = [];

//echo print_r_pre($image_sets);

//$login_imgs = gArrayItem($login_page_settings,'login_imgs');
//if(!is_array($login_imgs)) $login_imgs = wcrm_get_login_page_default_login_imgs();


$quotes = gArrayItem($login_page_settings,'quotes');
if(!is_array($quotes)) $quotes = [];

$quotes2 = gArrayItem($login_page_settings,'quotes2');
if(!is_array($quotes2)) $quotes2 = [];

$login_logo = gArrayItem($login_page_settings,'login_logo');
if($login_logo == '') $login_logo = wcrm_plugins_url().'admin/images/logo_2.png';

$seasons  = ['summer','autumn','winter','spring'];

$season_interval = gArrayItem($login_page_settings,'season_interval');
if(!is_array($season_interval)) $season_interval = [];

$time_interval = gArrayItem($login_page_settings,'time_interval');
if(!is_array($time_interval)) $time_interval = [];


date_default_timezone_set('Europe/Oslo');


$inputDate = date("Y-m-d H:i:s");
$c_season = wcrm_get_current_season($inputDate,$season_interval);
$tod = wcrm_get_current_tod($inputDate,$time_interval);

$dow = strtolower(date("l"));

//echo print_r_pre($bgs);
$seasons  = ['summer','autumn','winter','spring'];

$tods = ['morning','afternoon','evening','midnight'];
?>

<?php
//echo print_r_pre($season_interval);echo print_r_pre($time_interval);
?>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="wcrm_action" value="save_login_page_settings" >
    <?php 
    ?>
    <div class="card card-primary card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="settings-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="pill" href="#settings" role="tab" aria-selected="true">Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#quotes" role="tab" aria-selected="false">Quotes/Texts</a>
                </li>
                <?php foreach($seasons as $season){ ?>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="pill" href="#images<?php echo $season ?>" role="tab" aria-selected="false"><?php echo ucfirst($season) ?></a>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="settings-tabContent">
                <div class="tab-pane fade  show active" id="settings" role="tabpanel">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Login Logo </label>
                                <?php 
                                if($login_logo != ''){
                                    ?>
                                    <img src="<?php echo $login_logo ?>" class="border p-1" style="background-color: #ccc;" >
                                    <?php
                                }else{
                                    ?>Upload New<?php 
                                }
                                ?>
                                <input class="form-control form-control-sm" type="file" style="font-size:10px" name="login_logo">

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Delay before redirecting to dashboard</label>
                                <input type="text" class="form-control form-control-sm" name="redirect_delay" value="<?php echo intval( gArrayItem($login_page_settings,'redirect_delay')) ?>">
                            </div>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label><b>Season Interval</b></label>
                                    </div>
                                    <div class="col-md-4">From:</div>
                                    <div class="col-md-4">To:</div>
                                </div>

                                <?php
                                foreach($seasons as $season){
                                    ?>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <?php echo ucfirst($season) ?>
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="season_interval[<?php echo $season ?>][start]" size="5" style="width:70px" placeholder="DD-MM" value="<?php echo $season_interval[$season]['start'] ?? '' ?>" class="monthdayformat form-control form-control-sm" >
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" name="season_interval[<?php echo $season ?>][end]" size="5" style="width:70px" placeholder="DD-MM" value= "<?php echo $season_interval[$season]['end'] ?? '' ?>" class="monthdayformat form-control form-control-sm" >
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                                <div class="row mt-4">
                                    <div class="col-md-4">
                                        <label><b>Time Interval</b></label>
                                    </div>
                                    <div class="col-md-4">From:</div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4">
                                        Morning
                                    </div>
                                    <div class="col-md-4">
                                        <div class="timepicker2" style="width:100px">
                                            <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                                            <select name="time_interval[morning][start][hr]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['morning']['start']['hr'] ?? '00';
                                                for($i = 0; $i < 24; $i++){
                                                    $hr = ($i < 10) ? '0'.$i : $i;
                                                    echo '<option value="'.$hr.'" ';
                                                    if($hr == $v) echo ' selected ';
                                                    echo ' >';
                                                    echo $hr;
                                                    echo '</option>';
                                                }
                                                ?>
                                            </select>
                                            <span>:</span>
                                            <select name="time_interval[morning][start][min]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['morning']['start']['min'] ?? '00';
                                                for($i = 0; $i < 60; $i++){
                                                    $min = ($i < 10) ? $min = '0'.$i : $i;
                                                    echo '<option value="'.$min.'" ';
                                                    if($i == $v) echo ' selected ';
                                                    echo ' >'.$min.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        Afternoon
                                    </div>
                                    <div class="col-md-4">
                                        <div class="timepicker2" style="width:100px">
                                            <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                                            <select name="time_interval[afternoon][start][hr]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['afternoon']['start']['hr'] ?? '00';
                                                for($i = 0; $i < 24; $i++){
                                                    $hr = ($i < 10) ? '0'.$i : $i;
                                                    echo '<option value="'.$hr.'" ';
                                                    if($hr == $v) echo ' selected ';
                                                    echo ' >';
                                                    echo $hr;
                                                    echo '</option>';
                                                }
                                                ?>
                                            </select>
                                            <span>:</span>
                                            <select name="time_interval[afternoon][start][min]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['afternoon']['start']['min'] ?? '00';
                                                for($i = 0; $i < 60; $i++){
                                                    $min = ($i < 10) ? $min = '0'.$i : $i;
                                                    echo '<option value="'.$min.'" ';
                                                    if($i == $v) echo ' selected ';
                                                    echo ' >'.$min.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        Evening
                                    </div>
                                    <div class="col-md-4">
                                        <div class="timepicker2" style="width:100px">
                                            <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                                            <select name="time_interval[evening][start][hr]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['evening']['start']['hr'] ?? '';
                                                for($i = 0; $i < 24; $i++){
                                                    $hr = ($i < 10) ? '0'.$i : $i;
                                                    echo '<option value="'.$hr.'" ';
                                                    if($hr == $v) echo ' selected ';
                                                    echo ' >';
                                                    echo $hr;
                                                    echo '</option>';
                                                }
                                                ?>
                                            </select>
                                            <span>:</span>
                                            <select name="time_interval[evening][start][min]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['evening']['start']['min'] ?? '00';
                                                for($i = 0; $i < 60; $i++){
                                                    $min = ($i < 10) ? $min = '0'.$i : $i;
                                                    echo '<option value="'.$min.'" ';
                                                    if($i == $v) echo ' selected ';
                                                    echo ' >'.$min.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        Midnight
                                    </div>
                                    <div class="col-md-4">
                                        <div class="timepicker2" style="width:100px">
                                            <img src="<?php echo wcrm_icon('clock-2.svg') ?>" >
                                            <select name="time_interval[midnight][start][hr]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['midnight']['start']['hr'] ?? '';
                                                for($i = 0; $i < 24; $i++){
                                                    $hr = ($i < 10) ? '0'.$i : $i;
                                                    echo '<option value="'.$hr.'" ';
                                                    if($hr == $v) echo ' selected ';
                                                    echo ' >';
                                                    echo $hr;
                                                    echo '</option>';
                                                }
                                                ?>
                                            </select>
                                            <span>:</span>
                                            <select name="time_interval[midnight][start][min]" class="form-control form-control-sm" >
                                                <?php 
                                                $v = $time_interval['midnight']['start']['min'] ?? '';
                                                for($i = 0; $i < 60; $i++){
                                                    $min = ($i < 10) ? $min = '0'.$i : $i;
                                                    echo '<option value="'.$min.'" ';
                                                    if($i == $v) echo ' selected ';
                                                    echo ' >'.$min.'</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="quotes" role="tabpanel">
                    <div id="seasonsAccordionQuotes" class="accordion">
                        <?php 
                        $seasons  = ['summer','autumn','winter','spring'];
                        $daysofWeek  = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
                        ?>
                        <?php
                        $quote = gArrayItem($quotes,$season);
                        $quote2 = gArrayItem($quotes2,$season);
                        if($c_season == $season) $show = 'show';
                        else $show = '';
                        //echo print_r_pre($quotes2);
                        ?>
                        <div class="">
                            <div id="seasonsAccordionQuotesDays" class="accordion">
                                <?php 
                                //echo print_r_pre($quotes2);
                                $show2 = '';
                                foreach($daysofWeek as $day){
                                    if($dow == $day) $show2 = 'show';
                                    else $show2 = '';

                                    $morning_quote = $quotes[$day]['morning'] ?? 'Good Morning %USER_FIRSTNAME%';
                                    $afternoon_quote = $quotes[$day]['afternoon'] ?? 'Good Afternoon %USER_FIRSTNAME%';
                                    $evening_quote = $quotes[$day]['evening'] ?? 'Good Evening %USER_FIRSTNAME%';
                                    $midnight_quote = $quotesA[$day]['midnight'] ?? 'Good Night %USER_FIRSTNAME%';

                                  ?>
                                    <div class="card">
                                        <div class="card-header" id="headingQuoteDay<?php echo $day ?>">                    
                                            <a href="#collapseQuoteDay<?php echo $day ?>" class="btn btn-link p-0" data-toggle="collapse" data-target="#collapseQuoteDay<?php echo $season.$day ?>">
                                                <h5 class="mb-0"> <?php echo ucwords($day) ?> </h5>
                                            </a>
                                        </div>
                                        <div id="collapseQuoteDay<?php echo $season.$day ?>" class="collapse <?php echo $show2 ?>" data-parent="#seasonsAccordionQuotesDays">
                                            <div class="card-body">
                                                <div class="row">
                                                    <?php 
                                                    foreach($tods as $tod2){ 
                                                        $quote = $quotes[$day][$tod2] ?? 'Good Morning %USER_FIRSTNAME%';
                                                        $quote2     = gArrayItem($quotes2[$day],$tod2);
                                                        //echo print_r_pre($quote2);
                                                        if(!is_array($quote2) && $quote2 != ''){
                                                            $quote3 = array();
                                                            $quote3[0] = $quote2;
                                                            $quote2 = $quote3;
                                                        }
                                                        if(!is_array($quote2)) $quote2 = [];
                                                        $quote = str_replace("\\","",$quote);
                                                        //echo print_r_pre($quote2);
                                                        ?>
                                                        <div class="col-md-3 ">
                                                            <div class="form-group">
                                                                <label><?php echo ucfirst($tod2) ?></label>
                                                                <div><input type="text" name="quote[<?php echo $day ?>][<?php echo $tod2 ?>]" value="<?php echo stripslashes($quote) ?>" class="form-control form-control-sm"></div>
                                                                <?php 
                                                                foreach($quote2 as $q){
                                                                    $q = str_replace("\\","",$q);
                                                                    if(trim($q) != ''){ 
                                                                        ?>
                                                                        <div><input type="text" name="quote2[<?php echo $day ?>][<?php echo $tod2 ?>][]" value="<?php echo stripslashes($q) ?>" class="form-control form-control-sm"></div>
                                                                        <?php 
                                                                    }
                                                                }
                                                                ?>
                                                                <div><a href="#" class="btnAddQuote" data-season="<?php echo $season ?>" data-day="<?php echo $day ?>" data-tod="<?php echo $tod2 ?>" ><i class="fa fa-plus"></i></a></div>
                                                            </div>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $show2 = '';
                                }
                                ?>
                            </div>
                        </div>
                        <?php 
                        $show = '';
                        
                        ?>  
                    </div>

                </div>
                <?php foreach($seasons as $season){ ?>
                    <div class="tab-pane fade " id="images<?php echo $season ?>" role="tabpanel">
                        <h3 class="mb-4"> <?php echo ucwords($season) ?> </h3>
                        <?php
                        $images1 = gArrayItem($image_sets,$season);
                        $quote = gArrayItem($quotes,$season);

                        if($c_season == $season) $show = 'show';
                        else $show = '';

                        ?>
                        <?php foreach($tods as $tod2){ ?>
                            <div class="card">
                                <div class="card-header">
                                    <h4><?php echo ucfirst($tod2) ?></h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label class="d-block"><b><?php echo ucfirst($tod2) ?> </b></label>
                                        <div class="uploadImg">
                                            <div class="imgHolder" id="bgimgHolder<?php echo $season.'_'.$tod2 ?>">
                                            <?php 
                                            $images2 = [];
                                            foreach($image_sets as $image_set){
                                                if($image_set['season'] == $season && $image_set['tod'] == $tod2)$images2[] = $image_set;
                                            }
                                            if(is_array($images2)){
                                                $ctr = 0;
                                                foreach($images2 as $image2){
                                                    $bg_img = gArrayItem($image2,'bg_img');
                                                    $login_img = gArrayItem($image2,'login_img');
                                                    if(trim($bg_img) != ''){
                                                        ?>
                                                        <div class="imgHolder2 imgHolder2<?php echo $season.'_'.$tod2.$ctr ?>" data-toggle="tooltip" title="Remove" data-image_set_id="<?php echo $image2['ID']?>" >
                                                            <img src="<?php echo $bg_img ?>" class="border p-1" style="width:200px" >
                                                            <i class="fa fa-close btnRemoveImg" onclick="removeImage(<?php echo $image2['ID']?>,'<?php echo $season.'_'.$tod2.$ctr ?>')"></i>
                                                        </div>
                                                        <?php
                                                    }
                                                    $ctr++;
                                                }
                                            }
                                            ?>
                                                <div class="text-center btnUpload"><a href="#" data-toggle="modal" data-target="#ImagesModal<?php echo $season.'_'.$tod2 ?>" ><i class="fa fa-images"></i ><br>Add images</a></div>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>


    <p><button type="submit" name="btn" class="btn btn-primary" >Save Changes</button></p>
</form>

<?php ob_start(); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.css">
<style>
    .accordion{
        margin-bottom: 15px;
        border-bottom: 1px solid #C8CFD4 ;
    }
    .accordion .card{
        margin-bottom:0;

    }
    .accordion .card .card-header{
        border-radius: 0;
    }
    .accordion .card .card-header a{
        display:block;
        text-align:left;
    }
    .accordion .card .card-header h5{
        font-size:14px;
        font-weight:500;
    }
    .accordion .card .card-body{
        border-radius: 0;
    }
    .imgHolder2{
        position:relative;
        width:auto;
        display:inline-block;
        vertical-align: top;
    }
    .imgHolder2 img{
        width: 100%;
        height:100px;
    }
    .btnRemoveImg{
        font-size: 30px;
        cursor: pointer;
        position:absolute;
        top:5px;
        right:5px;
        color: #ffffff;
        text-shadow: 0px 0px 10px #000;
    }
    .btnUpload{
        border:1px solid #e6e6e6;
        background: #f4f4f4;
        width:100px;
        height:100px;
        display: inline-block;
        font-size: 12px;
        padding:20px;
    }
    .btnUpload i{
        font-size:30px;
        color:#838383;
        vertical-align: top;
    }
    .uploadfields .addImage{
        border:1px solid #e6e6e6;
        background: #f4f4f4;
        padding:20px;
        height:200px;
        text-align: center;
    }
    .uploadfields .addImage i{
        font-size: 30px;
        color:#838383;
        margin-top:30px;
    }
</style>
<?php $head_codes .= ob_get_clean(); ?>

<?php  
ob_start();
    ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>

    <script>
        Dropzone.autoDiscover = false;
    </script>
    <?php
    foreach($seasons as $season){
        foreach($tods as $tod2){
            ?>
            <div class="modal" id="ImagesModal<?php echo $season.'_'.$tod2 ?>" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Upload  Images</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body" id="modal_body">
                            <form method="post" enctype="multipart/form-data" class="formUpload" >
                                <input type="hidden" name="wcrm_action" value="upload_login_page_image_set">
                                <input type="hidden" name="season" value="<?php echo $season ?>">
                                <input type="hidden" name="tod" value="<?php echo $tod2 ?>">
                                <div class="row uploadfields">
                                    <div class="col-md-6">
                                        <diV><b> Select «Full Screen» image</b></diV>
                                        <div class="addImage"><i class="fa fa-plus"></i><br>
                                            <input type="file" name="bg_img" >   
                                        </div>
                                        <div class="text-center"> (Image size1920x1080</div>                                     
                                    </div>
                                    <div class="col-md-6">
                                        <div><b>Select «Left side» image <span class="text-danger">(optional)</span></b></div>
                                        <div class="addImage"><i class="fa fa-plus"></i><br>
                                            <input type="file" name="login_img" >   
                                        </div>
                                        <div class="text-center">(Image size960x1080</div>                            
                                    </div>
                                </div>
                                <div class="mt-4"><button type="submit" class="btn btn-primary btn-sm">Upload</button></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
        }

    }
?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function (){
            $('.monthdayformat').mask('00-00');
            $('.hrminformat').mask('00:00');

            hash = window.location.hash;

            if(hash != ''){
                $('a[href="'+hash+'"]').trigger('click');
            }

            $('.fileInput').on('change', function() {
                $parent = $(this).parent('div').parent('div');
                var fileName = $(this).val().split('\\').pop(); // get file name only
                $parent.find('.imgHolder').html('<div class="border p-2">'+fileName+'</div>');
            }); 

        });
        function removeImage(id,id2){
            if(confirm('Remove image?')){
                $('.imgHolder2'+id2).fadeOut();
                $('.imgHolder2'+id2).remove();
                window.location = '<?php echo wcrm_admin_url().'?wcrm_action=delete_login_page_image&id='?>'+id;
            }
        }

        var isSendingTest = false;
        var isTestingImap = false;
        var isCronRunning = false;
        $(document).ready(function (){
            $('.btnAddQuote').click(function (e){
                season = $(this).attr('data-season');
                tod  = $(this).attr('data-tod');
                day  = $(this).attr('data-day');
                html = '<div><input type="text" name="quote2['+day+']['+tod+'][]" value="" class="form-control form-control-sm"></div>';
                $(html).insertBefore($(this).parent('div'));
                e.preventDefault();
            });

            $('.colorpicker').spectrum({
                type: "color",
                showInput: true, // Show input field in the color picker
                preferredFormat: "hex", // Set the color format (e.g., HEX, RGB)
                allowEmpty: true // Allow clearing the input
            });

            $('select[name="product_source"]').on('change',function (){
                if($(this).val() == 'other'){
                    $('#product_source_other_wrap').show();
                }else{
                    $('#product_source_other_wrap').hide();
                }
            });

            $('.btnManualRun').click(function (){
                if(isCronRunning == false){
                    $('.btnManualRun').addClass('btn-danger');
                    $('.btnManualRun').removeClass('btn-secondary');
                    $('.btnManualRun').html('Running...');
                    isCronRunning = true;
                    $.get('<?php echo wcrm_admin_url().'?wcrm_action=read_emails_cron&manual=1' ?>', function (data){
                        $('.btnManualRun').addClass('btn-success');
                        $('.btnManualRun').removeClass('btn-danger');
                        $('.btnManualRun').html('Done!');
                        
                        setTimeout(function (){
                            $('.btnManualRun').addClass('btn-secondary');
                            $('.btnManualRun').removeClass('btn-success');
                            $('.btnManualRun').html('Run');
                            isCronRunning = false;    
                        },5000);
                    });
                }
            });

            $('.btnSendTestEmail').click(function (e){
                let btnSendTestEmail = this;

                if(isSendingTest == false){

                    if(confirm('Send Test Email?')){
                        $(btnSendTestEmail).html('Sending...');
                        isSendingTest = true;

                        let send_to = $('input[name="send_test_email_to"]').val();
                        let sender_email = $('input[name="sender_email"]').val();
                        let sender_name = $('input[name="sender_name"]').val();
                        let host = $('input[name="host_out"]').val();
                        let port = $('input[name="port_out"]').val();
                        let username = $('input[name="username_out"]').val();
                        let password = $('input[name="password_out"]').val();
                        let encryption = $('select[name="encryption_out"]').val();

                        if($('input[name="disable_ssl_verification_out"]').is(":checked")) disable_ssl = 1;
                        else disable_ssl = 0;


                        formData = { 'wcrm_action' : 'test_smtp', 'send_to' : send_to,  'sender_email' : sender_email, 'sender_name' : sender_name, 'host' : host, 'port' : port, 'username' : username, 'password' : password, 'encryption' : encryption, 'disable_ssl' : disable_ssl }

                        $.post('<?php echo wcrm_admin_url() ?>', formData , function (data){
                            alert(data.message);
                            isSendingTest = false;
                            $(btnSendTestEmail).html('Send Test Email');
                        });
                    }
                }else{
                }
            });

            $('.btnTestImap').click(function (){
                let btnObj;

                if(isTestingImap == false){
                    $(btnObj).html('Testing...');
                    isTestingImap = true;
                    
                    let host = $('input[name="host"]').val();
                    let port = $('input[name="port"]').val();
                    let username = $('input[name="username"]').val();
                    let password = $('input[name="password"]').val();
                    let encryption = $('select[name="encryption"]').val();

                    formData = { 'wcrm_action' : 'test_imap', 'host' : host, 'port' : port, 'username' : username, 'password' : password, 'encryption' : encryption }

                    $.post('<?php echo wcrm_admin_url() ?>', formData , function (data){
                        alert(data);
                        isTestingImap = false;
                        $(btnObj).html('Test Connection');
                    });
                }
                
            });
            $('input[name="autocreate_task"]').click(function (){
                if($(this).is(':checked'))$('#autocreate_task').show();
            });
            $('.btnTestImap2').click(function (){
                let btnObj;

                if(isTestingImap == false){
                    $(btnObj).html('Testing...');
                    isTestingImap = true;
                    
                    let host = $('input[name="autocreate_task_host"]').val();
                    let port = $('input[name="autocreate_task_port"]').val();
                    let username = $('input[name="autocreate_task_username"]').val();
                    let password = $('input[name="autocreate_task_password"]').val();
                    let encryption = $('select[name="autocreate_task_encryption"]').val();

                    formData = { 'wcrm_action' : 'test_imap', 'host' : host, 'port' : port, 'username' : username, 'password' : password, 'encryption' : encryption }

                    $.post('<?php echo wcrm_admin_url() ?>', formData , function (data){
                        alert(data);
                        isTestingImap = false;
                        $(btnObj).html('Test Connection');
                    });
                }
                
            });
        });
    </script>
<?php $foot_codes .= ob_get_clean(); ?>