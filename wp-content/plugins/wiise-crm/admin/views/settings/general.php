<?php 

global $wpdb;

$pg_title   = 'General Settings';
wcrm_show_page_title_bar(['pg_title' => $pg_title]);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$general_settings = json_decode(get_option('wcrm-general_settings'),true);
if(!is_array($general_settings)) $general_settings = [];


$email_settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
if(!is_array($email_settings)) $email_settings = [];

$status_colors = json_decode(get_option('wcrm-status_colors'),true);
if(!is_array($status_colors)) $status_colors = array();

//echo print_r_pre($email_settings);

$new_service_admin_email = get_option('wcrm-new_service_admin_email');
if($new_service_admin_email == '') $new_service_admin_email = get_option('admin_email');

$date_format  = get_option ('wcrm_date_format');
if($date_format == '') $date_format = 'DD-MM-YYYY';

$date_formats = [
    'DD-MM-YYYY',   // 31-12-2025
    'MM-DD-YYYY',   // 12-31-2025
    'YYYY-MM-DD',   // 2025-12-31
    'DD/MM/YYYY',   // 31/12/2025
    'MM/DD/YYYY',   // 12/31/2025
    'YYYY/MM/DD',   // 2025/12/31
    'DD MMM YYYY',  // 31 Dec 2025
    'MMM DD, YYYY', // Dec 31, 2025
    'YYYYMMDD',     // 20251231
];
$date_formats = [
    ['format' => 'DD-MM-YYYY',   'label' => '31-12-2025'],
    ['format' => 'MM-DD-YYYY',   'label' => '12-31-2025'],
    ['format' => 'YYYY-MM-DD',   'label' => '2025-12-31'],
    ['format' => 'DD/MM/YYYY',   'label' => '31/12/2025'],
    ['format' => 'MM/DD/YYYY',   'label' => '12/31/2025'],
    ['format' => 'YYYY/MM/DD',   'label' => '2025/12/31'],
    ['format' => 'DD MMM YYYY',  'label' => '31 Dec 2025'],
    ['format' => 'MMM DD, YYYY', 'label' => 'Dec 31, 2025'],
    ['format' => 'YYYYMMDD',     'label' => '20251231'],
];
?>


<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="wcrm_action" value="save_settings" >

    <div class="card card-primary card-tabs">
        <div class="card-header p-0 pt-1">
            <ul class="nav nav-tabs" id="settings-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="pill" href="#general_settings" role="tab" aria-selected="true">General Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#email_settings" role="tab" aria-selected="false">Email</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#status_colors" role="tab" aria-selected="false">Status Colors</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#theme_colors" role="tab" aria-selected="false">Theme Colors</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="settings-tabContent">
                <div class="tab-pane fade  show active" id="general_settings" role="tabpanel">
                    <form method="post">
                        <?php
                        $product_source = gArrayItem($general_settings,'product_source');
                        $product_source_other = gArrayItem($general_settings,'product_source_other');
                        if($product_source == '') $product_source = 'wcrm_product';
                        ?>
                        <input type="hidden" name="wcrm_action" value="save_general_settings" >
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Product Source</label>
                                    <select name="product_source" class="form-control form-control-sm" >
                                        <option value="wcrm_product" <?php echo ($product_source == 'wcrm_product') ? 'selected' : '' ?>>WCRM Default Products</option>
                                        <option value="woocommerce" <?php echo ($product_source == 'woocommerce') ? 'selected' : '' ?>>Woocommerce</option>
                                        <option value="other" <?php echo ($product_source == 'other') ? 'selected' : '' ?> >Other</option>
                                    </select>
                                </div>
                                <div class="form-group" id="product_source_other_wrap" <?php echo ($product_source != 'other') ? 'style="display:none"' : '' ?> >
                                    <label>Product Source Custom Post Type</label>
                                    <input type="text" name="product_source_other" class="form-control form-control-sm" value="<?php echo $product_source_other ?>" >
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?php /*
                                <div class="form-group">
                                    <label>Default actions for Service Completion</label>
                                    <textarea name="service_completion_default_actions" class="form-control form-control-sm" style="min-height: 200px;"><?php echo get_option('wcrm-service_completion_default_actions') ?></textarea>
                                    <div><em>1 per line</em></div>
                                </div>
                                */ ?>
                                <div class="form-group">
                                    <label>Default actions for Service Inspection</label>
                                    <textarea name="service_inspection_default_actions" class="form-control form-control-sm" style="min-height: 200px;"><?php echo get_option('wcrm-service_inspection_default_actions') ?></textarea>
                                    <div><em>1 per line</em></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <?php /*
                                <div class="form-group">
                                    <label>Default actions for Service Completion</label>
                                    <textarea name="service_completion_default_actions" class="form-control form-control-sm" style="min-height: 200px;"><?php echo get_option('wcrm-service_completion_default_actions') ?></textarea>
                                    <div><em>1 per line</em></div>
                                </div>
                                */ ?>
                                <div class="form-group">
                                    <label>Default actions for Task Inspection</label>
                                    <textarea name="task_inspection_default_actions" class="form-control form-control-sm" style="min-height: 200px;"><?php echo get_option('wcrm-task_inspection_default_actions') ?></textarea>
                                    <div><em>1 per line</em></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <div class="col-md-12">
                                    <label>Date format</label>
                                    <select class="form-control form-control-sm" name="date_format" >
                                        <?php foreach($date_formats as $df){
                                            echo '<option value="'.$df['format'].'"' ;
                                            if($date_format == $df['format']) echo 'selected';
                                            echo ' >'.$df['format'].' (ex: '.$df['label'].') </option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <p><button type="submit" class="btn btn-primary" >Save Changes</button></p>
                    </form>                                
                </div>
                <div class="tab-pane fade " id="email_settings" role="tabpanel">
                    <form method="post" id="formEmailSettings" >
                        <input type="hidden" name="wcrm_action" value="save_email_settings" >
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="card-header">Incoming - Imap Settings</h5>
                                <div class="p-4">
                                    <div class="form-group">
                                        <label>Host</label>
                                        <input type="text" name="host" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'host') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Port</label>
                                        <input type="text" name="port" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'port') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'username') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'password') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Encryption</label>
                                        <?php $encryption = gArrayItem($email_settings,'encryption');
                                        ?>
                                        <select name="encryption" class="form-control form-control-sm" >
                                            <option value="ssl">SSL</option>
                                            <option value="tls" <?php echo ($encryption == 'tls') ? 'selected' : '' ?> >TLS</option>
                                        </select>
                                    </div>
                                    <p><button type="button" class="btn btn-secondary btn-sm btnTestImap" >Test Connection</button></p>
                                </div>
                                <p><input type="checkbox" name="autocreate_task" value="1" <?php echo (gArrayItem($email_settings,'autocreate_task') == 1) ? 'checked': '' ?> > Auto create ask Incoming Settings</p>
                                <div id="autocreate_task" <?php echo (gArrayItem($email_settings,'autocreate_task') == 1) ? '': 'style="display:none"' ?> >
                                    <div class="p-4">
                                        <h5>IMAP smtp settings for autocreate task mailbox</h5>
                                        <div class="form-group">
                                            <label>Host</label>
                                            <input type="text" name="autocreate_task_host" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'autocreate_task-host') ?>" >
                                        </div>
                                        <div class="form-group">
                                            <label>Port</label>
                                            <input type="text" name="autocreate_task_port" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'autocreate_task-port') ?>" >
                                        </div>
                                        <div class="form-group">
                                            <label>Username</label>
                                            <input type="text" name="autocreate_task_username" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'autocreate_task-username') ?>" >
                                        </div>
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" name="autocreate_task_password" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'autocreate_task-password') ?>" >
                                        </div>
                                        <div class="form-group">
                                            <label>Encryption</label>
                                            <?php $autocreate_task_encryption = gArrayItem($email_settings,'autocreate_task-encryption');
                                            ?>
                                            <select name="autocreate_task_encryption" class="form-control form-control-sm" >
                                                <option value="ssl">SSL</option>
                                                <option value="tls" <?php echo ($autocreate_task_encryption == 'tls') ? 'selected' : '' ?> >TLS</option>
                                            </select>
                                        </div>
                                        <p><button type="button" class="btn btn-secondary btn-sm btnTestImap2" >Test Connection</button></p>
                                    </div>
                                </div>
                            </div><!-- .col -->
                            <div class="col-md-6">
                                <h5 class="card-header">Outgoing - SMTP Settings</h5>
                                <div class="p-4">
                                    <div class="form-group">
                                        <label>Sender Email</label>
                                        <input type="text" name="sender_email" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'sender_email') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Sender Name</label>
                                        <input type="text" name="sender_name" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'sender_name') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Host</label>
                                        <input type="text" name="host_out" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'host_out') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Port</label>
                                        <input type="text" name="port_out" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'port_out') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username_out" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'username_out') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="password_out" class="form-control form-control-sm" value="<?php echo gArrayItem($email_settings,'password_out') ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label>Encryption</label>
                                        <?php $encryption_out = gArrayItem($email_settings,'encryption_out');
                                        ?>
                                        <select name="encryption_out" class="form-control form-control-sm" >
                                            <option value="ssl">SSL</option>
                                            <option value="tls" <?php echo ($encryption_out == 'tls') ? 'selected' : '' ?> >TLS</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Disable SSL Verification</label>
                                        <input type="checkbox" name="disable_ssl_verification_out" value="1" <?php echo (gArrayItem($email_settings,'disable_ssl_verification_out') == 1) ? 'checked' : '' ?> >
                                    </div>
                                    <hr>
                                    <h4>Test SMTP Settings</h4>
                                    <div class="form-group">
                                        <label>Send Test Email To</label>
                                        <input type="text" class="form-control form-control-sm" name="send_test_email_to" >
                                    </div>
                                    <p><button type="button" class="btn btn-secondary btnSendTestEmail" >Send Test Email</button></p>
                                </div>
                            </div><!-- .col -->
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="card-header">Outgoing - SMTP Settings</h5>
                                <div class="p-4">
                                    <div class="form-group">
                                        <label>Admin email for new service</label>
                                        <input type="text" class="form-control form-control-sm" name="new_service_admin_email" value="<?php echo $new_service_admin_email ?>" >
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-4">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
                <div class="tab-pane fade " id="status_colors" role="tabpanel">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="save_status_colors" >
                        <h3>Status Colors</h3>
                        <?php 
                        ?>
                        <table class="table w-auto">
                            <tr>
                                <th>Status</th>
                                <th>BG Color</th>
                                <th>Text Color</th>
                                <th>Sample</th>
                            </tr>
                            <?php 
                            $ctr = 0;
                            $default_status_colors = wcrm_get_default_status_colors();
                            foreach($default_status_colors as $default_status_color){
                                foreach($status_colors as $status_color){
                                    if($status_color['status'] == $default_status_color['status']){
                                        $default_status_color['bgcolor']    = $status_color['bgcolor'];
                                        $default_status_color['txtcolor']   = $status_color['txtcolor'];
                                    }
                                }
                                ?>
                                <tr id="status_colors_<?php echo $ctr ?>">
                                    <td><input type="text" class="form-control form-control-sm " name="status[<?php echo $ctr ?>]" value="<?php echo $default_status_color['status'] ?>" readonly /></td>
                                    <td><input type="text" class="form-control form-control-sm colorpicker status-bg" data-ctr="<?php echo $ctr?>" name="bgcolor[<?php echo $ctr ?>]" value="<?php echo $default_status_color['bgcolor'] ?>" /></td>
                                    <td><input type="text" class="form-control form-control-sm colorpicker status-txt" data-ctr="<?php echo $ctr?>" name="txtcolor[<?php echo $ctr ?>]" value="<?php echo $default_status_color['txtcolor'] ?>" /></td>
                                    <td><span class="status-badge status-<?php echo $ctr ?> status-<?php echo $default_status_color['status']?> "><?php echo wcrm_get_status_name_text($default_status_color['status']) ?></span></td>
                                </tr>
                                <?php
                                $ctr++; 
                            }
                            ?>
                        </table>
                        <p><button type="submit" name="btn" class="btn btn-primary" >Save Changes</button></p>
                    </form>
                </div>
                <div class="tab-pane fade " id="theme_colors" role="tabpanel">
                    <form method="post">
                        <input type="hidden" name="wcrm_action" value="save_theme_colors" >
                        <h3>Status Colors</h3>
                        <?php 
                        ?>
                        <table class="table w-auto">
                            <tr>
                                <th>Class</th>
                                <th>Value</th>
                            </tr>
                            <?php 
                            $ctr = 0;
                            $theme_classes = wcrm_get_theme_classes();
                            $theme_colors = wcrm_get_theme_colors(1); 
                            //echo print_r_pre($theme_colors);
                            foreach($theme_classes as $class){
                                $value = gArrayItem($theme_colors,$class);
                                ?>
                                <tr id="status_colors_<?php echo $class ?>">
                                    <td><?php echo ucwords(str_replace("_"," ",$class)) ?></td>
                                    <td><input type="text" class="form-control form-control-sm colorpicker" name="theme_classes[<?php echo $class ?>]" value="<?php echo $value ?>" /></td>
                                </tr>
                                <?php
                                $ctr++; 
                            }
                            ?>
                        </table>
                        <p><button type="submit" name="btn" class="btn btn-primary" >Save Changes</button></p>
                    </form>
                    <div><a href="<?php echo wcrm_admin_url().'?wcrm_action=reset_color_theme' ?>" onclick="return confirm('Reset colors to default?')" >Reset Defaults</a></div>
                </div>
            </div>


        </div>
        <!-- /.card -->
    </div>                                          

</form>

<?php ob_start() ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.css">
<style>
    #seasonsAccordion .card{
        margin-bottom:0;

    }
</style>
<?php $head_codes .= ob_get_clean(); ?>

<?php  ob_start(); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function (){
            hash = window.location.hash;

            if(hash != ''){
                $('a[href="'+hash+'"]').trigger('click');
            }
        });

        var isSendingTest = false;
        var isTestingImap = false;
        var isCronRunning = false;

        function setImportantStyle($el, property, value) {
            if (value === '') {
                $el[0].style.removeProperty(property);
                return;
            }
            $el[0].style.setProperty(property, value, 'important');
        }
        function updateStatusBadge($input, ctr, color) {
            var $badge = $('.status-badge.status-' + ctr);

            if ($input.hasClass('status-bg')) {
                setImportantStyle($badge, 'background-color', color);
            }

            if ($input.hasClass('status-txt')) {
                setImportantStyle($badge, 'color', color);
            }
        }
        $(document).ready(function (){

            $('.colorpicker').spectrum({
                type: "color",
                showInput: true, // Show input field in the color picker
                preferredFormat: "hex", // Set the color format (e.g., HEX, RGB)
                allowEmpty: true, // Allow clearing the input
                change: function(color) {
                    var $input = $(this);
                    var ctr    = $input.data('ctr');
                    var hex    = color ? color.toHexString() : '';

                    updateStatusBadge($input, ctr, hex);
                } 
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