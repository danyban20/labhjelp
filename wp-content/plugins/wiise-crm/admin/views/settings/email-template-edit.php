<?php 
global $wpdb;


$pg_title   = 'Edit Email Template';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('settings/email-templates'), 'add_txt' => 'Bacl to Email Templates']);

$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;

$code = GET_Request('code');
$subject = get_option('wcrm-email_template_subject_'.$code);
$banner  = get_option('wcrm-email_template_banner_'.$code);
$message = get_option('wcrm-email_template_message_'.$code);

$email_template = [];
$emailtemplates = wcrm_get_email_template_types();
foreach($emailtemplates as $email_template){
    if(gArrayItem($email_template,'code') == $code ) break;
}

$email_template_header      = get_option('wcrm-email_template_header');
$email_template_banner      = get_option('wcrm-email_template_banner');
$email_template_footer      = get_option('wcrm-email_template_footer');
$email_content_border_color = get_option('wcrm-email_content_border_color');
$email_content_padding      = get_option('wcrm-email_content_padding');


?>
<form method="post" id="form_Email Template" enctype="multipart/form-data"> 
        <input type="hidden" name="wcrm_action" value="save_email_template" >
        <input type="hidden" name="email_template_code" value="<?php echo $code ?>">

        <div class="card card-primary">
            <div class="card-header"><h4 class="card-title mb-0"><?php echo gArrayItem($email_template,'name')?></h4></div>
            <div class="card-body">
                <div style="max-width:550px">
                    <?php if($code != 'main_email_template'){ ?>
                        <div class="form-group">
                            <label for="email_template_subject">Subject</label>
                            <input type="text" class="form-control" name="email_template_subject" id="email_template_subject" placeholder="" value="<?php echo trim($subject) ?>">
                        </div>
                    <?php }else{ ?>
                    <?php } ?>
                    <div class="email_content_wrap">
                        <div class="email_header_wrap">                        
                            <?php echo stripslashes($email_template_header) ?>
                        </div>
                        <div class="email_body_wrap"style="padding:<?php echo $email_content_padding ?>" >
                            <div class="edit"><i class="fa fa-edit"></i></div>
                            <?php echo stripslashes($message) ?>
                        </div>
                        <div id="body_edit" style="display:none">
                            <textarea id="email_template_message" name="email_template_message" class="email_templateform-control email_template_editor" style="height:500px"><?php echo stripslashes($message) ?></textarea>
                        </div>
                        <div style="padding:<?php echo $email_content_padding ?>">
                            <div class="email_template_banner" <?php echo ($banner !=  1) ? 'style="display:none"' : '' ?> >
                                <?php echo stripslashes($email_template_banner); ?>
                            </div>
                        </div>
                        <div class="footer_wrap">
                            <?php echo stripslashes($email_template_footer) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div><input type="checkbox" name="add_banner" value="1" <?php echo ($banner == 1) ? 'checked' : '' ?>> Add banner </div>
        <button type="submit" class="btn btn-primary pl-5 pr-5">Save</button>
</form>


<?php ob_start(); ?>
<style type="text/css">
    .tox-tinymce{
        border-width:1px;
        border-radius: 0;
    }
    .email_content_wrap{
        <?php 
        if($email_content_border_color != ''){
            echo 'border:1px solid '.$email_content_border_color.';';
        }
        ?>
    }
    .email_content_wrap p{
        margin-bottom:10px;
    }
    .email_body_wrap{
        position:relative;
        margin:2px;
        padding:<?php echo $email_content_padding ?>;
        min-height: 100px;
    }
    #body_edit{
        margin:2px;
        padding:<?php echo $email_content_padding ?>;
    }
    .email_body_wrap .edit{
        position:absolute;
        z-index: 99;
        top:5px;
        right:5px;
        background: #fff;
        color: #ff0000;
        padding: 5px;
        border-radius: 5px;
        display: none;
        cursor: pointer;
    }
    .email_body_wrap:hover{
        border:2px dashed #ff6a00;
        cursor: pointer;
        margin:0;
    }
    .email_body_wrap:hover .edit{
        display:block;
    }
.note-modal {
    z-index: 10560 !important; /* higher than Bootstrap modal (1050) */
}
.note-backdrop {
    z-index: 10550 !important;
}
<?php 
$email_content_important_bg_color   = get_option('wcrm-email_content_important_bg_color');
$email_content_important_text_color   = get_option('wcrm-email_content_important_text_color');
$email_content_important_text_size   = get_option('wcrm-email_content_important_text_size');
?>    
    .email_body_wrap .important_message{
        padding:30px;
        font-size: <?php echo ($email_content_important_text_size) ? $email_content_important_text_size : '' ?>;
        background-color:<?php echo ($email_content_important_bg_color) ? $email_content_important_bg_color : "" ?>;
        color:<?php echo ($email_content_important_text_color) ? $email_content_important_text_color : "" ?>;
        margin:10px 0;
    }
</style>
<?php $head_codes .= ob_get_clean(); ?>

<?php  ob_start(); ?>

<script type="text/javascript">
    function uploadImage(file) {
        let data = new FormData();
        data.append("file", file);

        $.ajax({
            url: "<?php echo wcrm_admin_url().'?wcrm_action=email_template-upload_image'?>", // Your server upload script
            type: "POST",
            data: data,
                contentType: false,
                processData: false,
                 success: function(url) {
                // Insert image URL into Summernote
                    $('.email_template_editor').summernote('insertImage', url);
            },
            error: function(err) {
            console.error("Image upload failed:", err);
            }
      });
    }

    $(document).ready(function (){

        $('.email_template_editor').summernote({
            height:500,
            dialogsInBody: true,
            toolbar : [
                // [groupName, [list of button]]
                ['style', ['bold', 'italic', 'underline', 'clear']],
                [['strikethrough', 'superscript', 'subscript']],
                 ['font', ['fontname','fontsize']],
                ['color', ['color']],
                ['paragraph', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['insert', ['link', 'picture', 'video']],
                ['codeview']
            ],
            callbacks: {
                onImageUpload: function(files) {
                    for(let i = 0; i < files.length; i++) {
                        uploadImage(files[i]);
                    }
                }
            }

        });
        $('input[name="add_banner"]').click(function (){
            if($(this).is(':checked')){
                $('.email_template_banner').show();
            }
        })
    });

</script>
    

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
        $(document).ready(function (){

            $('.email_body_wrap').click(function (){
                $(this).hide();
                $(this).next().show();
                $('.body_label').show();
                $('.email_template_editor').summernote('focus');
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
        });
    </script>
<?php $foot_codes .= ob_get_clean(); ?>