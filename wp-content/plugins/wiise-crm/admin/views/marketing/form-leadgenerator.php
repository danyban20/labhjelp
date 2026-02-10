<?php 
$leadgenerator_address   = [];
$firstname      = '';
$lastname       = '';
$leadgenerator_id        = gArrayItem($leadgenerator_data,'ID');
$email          = '';
$company_name   = '';
$company_data   = [];
$company_id     = 0;
$leadgenerator_level     = 'contact';
if($leadgenerator_id > 0){
    $leadgenerator_name = gArrayItem($leadgenerator_data,'post_title');
}

if($leadgenerator_name == '')        $email = POST_Request('name');

$leadgenerator_levels = wcrm_get_config('leadgenerator_levels');

?>
<form method="post">
    <input type="hidden" name="wcrm_action" value="save_leadgenerator">
    <input type="hidden" name="leadgenerator_id" value="<?php echo $leadgenerator_id ?>" >
    <div class="row">
        <div class="col-md-7 formWrap">
            <div class="card">
                <div class="card-header"><h4>Lead Generator Details</h4></div>
                <div class="card-body">


                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group customlabel">
                                <label>Name</label>
                                <input type="text" name="name" value="<?php echo $leadgenerator_name ?>" class="form-control form-control-sm" required >
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group customlabel">
                            <label>Template</label>
                            <?php
                            $plugin_folder = 'wiise-crm';
                            $plugin_path   = WP_PLUGIN_DIR . '/' . $plugin_folder . '/front/leadgenerator-templates/';
                            $dir_path = $plugin_path;
                            $files = array_diff( scandir( $dir_path ), array( '.', '..' ) );

                            $files = array_filter( $files, function ( $f ) use ( $dir_path ) {
                                return is_file( $dir_path . $f ) && pathinfo( $f, PATHINFO_EXTENSION ) === 'php';
                            });

                            $template = get_post_meta($leadgenerator_id,'template',true);

                            // 3. Build the <select>
                            $html  = '<select name="template" class="form-control form-control-sm">';
                            foreach ( $files as $file ) {
                                $file1 = str_replace(".php","",$file);
                                $file = ucwords(str_replace("-"," ",$file1));
                                $selected = ($template == $file1) ? 'selected' : '';
                                $html .= '<option value="'.$file1.'" '.$selected.' >'.$file.'</option>';
                            }
                            $html .= '</select>';   
                            echo $html;                         
                            ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h4>Lead Generator Shortcode</h4></div>
                <div class="card-body">
                    <textarea name="shortcode_embed" class="form-control form-control-sm" readonly>[wcrm_leadgenerator id="<?php echo $leadgenerator_id ?>"]</textarea>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h4>Email Template</h4></div>
                <div class="card-body">
                    <?php
                    $send_email = intval(get_post_meta($leadgenerator_id,'send_leadgen_email',true));
                    $subject  = get_post_meta($leadgenerator_id,'email_subject',true);
                    $message = get_post_meta($leadgenerator_id,'email_message',true);
                    $banner = intval(get_post_meta($leadgenerator_id,'add_email_banner',true));
                    $email_template_header      = get_option('wcrm-email_template_header');
                    $email_template_banner      = get_option('wcrm-email_template_banner');
                    $email_template_footer      = get_option('wcrm-email_template_footer');
                    $email_content_border_color = get_option('wcrm-email_content_border_color');
                    $email_content_padding      = get_option('wcrm-email_content_padding');
                    if($message == '')$message = 'Message Content here...';
                    ?>
                    <div><input type="checkbox" name="send_leadgen_email" value="1" <?php echo ($send_email == 1) ? 'checked' : '' ?> > Send Thank you email after user registration</div>
                    <div class="form-group">
                        <label>Thank you email Subject</label>
                        <input type="text" name="email_subject" class="form-control form-control-sm" value="<?php echo $subject ?>">
                    </div>

                    <div class="email_header_wrap">                        
                        <?php echo stripslashes($email_template_header) ?>
                    </div>
                    <div class="form-group">
                        <textarea id="email_template_message" name="email_message" class="email_templateform-control email_template_editor" style="height:500px"><?php echo stripslashes($message) ?></textarea>
                    </div>
                    <div style="padding:<?php echo $email_content_padding ?>">
                        <div class="email_template_banner" <?php echo ($banner !=  1) ? 'style="display:none"' : '' ?> >
                            <?php echo stripslashes($email_template_banner); ?>
                        </div>
                    </div>
                    <div class="footer_wrap">
                        <?php echo stripslashes($email_template_footer) ?>
                    </div>
                    <div><input type="checkbox" name="add_banner" value="1" <?php echo ($banner == 1) ? 'checked' : '' ?>> Add banner </div>


                </div>
            </div>
        </div>
        <div class="col-md-5">
        </div>
    </div>
    <div class="mt-4">
        <button class="btn btn-primary" >Submit</button>
    </div>

</form>


<?php ob_start(); ?>
<?php /*
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.8.0/build/css/intlTelInput.css">
*/ ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.css">
<style type="text/css">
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
   
#connectCompany > div{
    border: 1px solid #027BFF;
    width: auto;
    display: inline-block;
    padding: 5px 20px;
    border-radius: 20px;    
}
#connectCompany > div:hover{
    background-color:#027BFF ;
    color:#fff;
}
#connectCompany > div input{
    vertical-align: middle;
}
#connectCompany > div label{
    margin-bottom: 0;
    cursor: pointer;
}


</style>
<?php $head_codes .= ob_get_clean(); ?>

<?php ob_start(); ?>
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
<script>
    $(document).ready(function(){
       $('textarea[name="shortcode_embed"]').on('focus', function () {
            this.select();        // highlight all text
            const text = $(this).val();
       if (navigator.clipboard) {
            navigator.clipboard.writeText(text)
                .then(() => wcrmShowNotification('<div class="alert alert-success" >Shortcode Copied! <span class="btnCloseNotification">&times;</span></div>'))
                .catch(err => wcrmShowNotification('<div class="alert alert-success" >Shortcode copy Failed: ' + err + '<span class="btnCloseNotification">&times;</span></div>'));
        } else {
            // Fallback for older browsers
            const $temp = $('<textarea>').val(text).appendTo('body').select();
            document.execCommand('copy');
            $temp.remove();
            wcrmShowNotification('Shortcode Copied!');
            wcrmShowNotification('<div class="alert alert-success" >Shortcode Copied! <span class="btnCloseNotification">&times;</span></div>');
        }
        });        
    })
</script>
<?php $foot_codes .= ob_get_clean(); ?>