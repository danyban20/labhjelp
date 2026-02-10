<?php 
global $wpdb;

$pg_title   = 'Email Settings';
wcrm_show_page_title_bar(['pg_title' => $pg_title]);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
if(!is_array($settings)) $settings = [];

?>
<div class="card">
    <div class="card-body p-0">
        <form method="post" id="formEmailSettings" >
            <input type="hidden" name="wcrm_action" value="save_email_settings" >
            <div class="row">
                <div class="col-md-6">
                    <h5 class="card-header">Incoming - Imap Settings</h5>
                    <div class="p-4">
                        <div class="form-group">
                            <label>Host</label>
                            <input type="text" name="host" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'host') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Port</label>
                            <input type="text" name="port" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'port') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'username') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'password') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Encryption</label>
                            <?php $encryption = gArrayItem($settings,'encryption');
                            ?>
                            <select name="encryption" class="form-control form-control-sm" >
                                <option value="ssl">SSL</option>
                                <option value="tls" <?php echo ($encryption == 'tls') ? 'selected' : '' ?> >TLS</option>
                            </select>
                        </div>
                        <p><button type="button" class="btn btn-secondary btnTestImap" >Test Connection</button></p>
                    </div>
                </div><!-- .col -->
                <div class="col-md-6">
                    <h5 class="card-header">Outgoing - SMTP Settings</h5>
                    <div class="p-4">
                        <div class="form-group">
                            <label>Sender Email</label>
                            <input type="text" name="sender_email" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'sender_email') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Sender Name</label>
                            <input type="text" name="sender_name" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'sender_name') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Host</label>
                            <input type="text" name="host_out" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'host_out') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Port</label>
                            <input type="text" name="port_out" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'port_out') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username_out" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'username_out') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password_out" class="form-control form-control-sm" value="<?php echo gArrayItem($settings,'password_out') ?>" >
                        </div>
                        <div class="form-group">
                            <label>Encryption</label>
                            <?php $encryption_out = gArrayItem($settings,'encryption_out');
                            ?>
                            <select name="encryption_out" class="form-control form-control-sm" >
                                <option value="ssl">SSL</option>
                                <option value="tls" <?php echo ($encryption_out == 'tls') ? 'selected' : '' ?> >TLS</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Disable SSL Verification</label>
                            <input type="checkbox" name="disable_ssl_verification_out" value="1" <?php echo (gArrayItem($settings,'disable_ssl_verification_out') == 1) ? 'checked' : '' ?> >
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
            <div class="p-4">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <h5 class="card-header">Cron Settings</h5>
    <div class="card-body">
        <p>Manually run email reading cron</p>
        <button class="btn btn-secondary btn-sm btnManualRun">Run</button>
    </div>
</div>

<?php ob_start() ?>
    <!-- full calendar requires moment along jquery which is included above -->

    <script type="text/javascript">
        var isSendingTest = false;
        var isTestingImap = false;
        var isCronRunning = false;
        $(document).ready(function (){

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
        });
    </script>
<?php $foot_codes .= ob_get_clean(); ?>
