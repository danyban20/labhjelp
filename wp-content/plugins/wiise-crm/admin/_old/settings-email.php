<?php 
global $wpdb;

$settings = json_decode(get_option('wcrm-sending_receiving_settings'),true);
if(!is_array($settings)) $settings = [];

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
    <title>Wiise CRM Admin | Email Settings</title>

    <?php include('inc/head_codes.php'); ?>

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
                        <?php showAlertMessages() ?>
                        <form method="post" id="formEmailSettings" >
                            <input type="hidden" name="action" value="wcrm_save_email_settings" >
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card">
                                        <h5 class="card-header">Incoming - Imap Settings</h5>
                                        <div class="card-body">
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
                                    </div>
                                </div><!-- .col -->
                                <div class="col-md-6">
                                    <div class="card">
                                        <h5 class="card-header">Outgoing - SMTP Settings</h5>
                                        <div class="card-body">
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
                                    </div>
                                </div><!-- .col -->
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>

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

    <!-- full calendar requires moment along jquery which is included above -->

    <script type="text/javascript">
        var isSendingTest = false;
        var isTestingImap = false;
        $(document).ready(function (){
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


                        formData = { 'action' : 'wcrm_test_smtp', 'send_to' : send_to,  'sender_email' : sender_email, 'sender_name' : sender_name, 'host' : host, 'port' : port, 'username' : username, 'password' : password, 'encryption' : encryption, 'disable_ssl' : disable_ssl }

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

                    formData = { 'action' : 'wcrm_test_imap', 'host' : host, 'port' : port, 'username' : username, 'password' : password, 'encryption' : encryption }

                    $.post('<?php echo wcrm_admin_url() ?>', formData , function (data){
                        alert(data);
                        isTestingImap = false;
                        $(btnObj).html('Test Connection');
                    });
                }
                
            });
        });
    </script>

</body>

</html>
<!-- end document-->