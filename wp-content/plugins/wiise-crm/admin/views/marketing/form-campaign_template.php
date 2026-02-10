<?php 
$campaign_template_address   = [];
$firstname      = '';
$lastname       = '';
$campaign_template_id        = gArrayItem($campaign_template_data,'ID');
$email          = '';
$company_name   = '';
$company_data   = [];
$company_id     = 0;
$campaign_template_level     = 'contact';
if($campaign_template_id > 0){
    $campaign_template_name = gArrayItem($campaign_template_data,'post_title');
}

if($campaign_template_name == '')        $email = POST_Request('name');

$campaign_template_levels = wcrm_get_config('campaign_template_levels');

?>
<form method="post">
    <input type="hidden" name="wcrm_action" value="save_campaign_template">
    <input type="hidden" name="campaign_template_id" value="<?php echo $campaign_template_id ?>" >
    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header"><h4>Campaign Details</h4></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group customlabel">
                                <label>Name</label>
                                <input type="text" name="name" value="<?php echo $campaign_template_name ?>" class="form-control form-control-sm" required >
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header"><h4>Email Template</h4></div>
                <div class="card-body">
                    <?php
                    $subject  = get_post_meta($campaign_template_id,'email_subject',true);
                    $message = get_post_meta($campaign_template_id,'email_message',true);
                    $add_header = intval(get_post_meta($campaign_template_id,'add_email_header',true));
                    $banner = intval(get_post_meta($campaign_template_id,'add_email_banner',true));
                    $add_footer = intval(get_post_meta($campaign_template_id,'add_email_footer',true));
                    $email_template_header      = get_option('wcrm-email_template_header');
                    $email_template_banner      = get_option('wcrm-email_template_banner');
                    $email_template_footer      = get_option('wcrm-email_template_footer');
                    $email_content_border_color = get_option('wcrm-email_content_border_color');
                    $email_content_padding      = get_option('wcrm-email_content_padding');
                    if($message == '')$message = 'Message Content here...';
                    ?>
                    <div class="form-group">
                        <label>Email Subject</label>
                        <input type="text" name="email_subject" class="form-control form-control-sm" value="<?php echo $subject ?>">
                    </div>

                    <div><input type="checkbox" name="add_header" value="1" <?php echo ($add_header == 1) ? 'checked' : '' ?>> Add Header </div>
                    <div class="email_header_wrap"<?php echo ($add_header !=  1) ? 'style="display:none"' : '' ?>>                        
                        <?php echo stripslashes($email_template_header) ?>
                    </div>
                    <div class="form-group">
                        <textarea id="email_template_message" name="email_message" class="email_templateform-control email_template_editor" style="height:500px"><?php echo stripslashes($message) ?></textarea>
                    </div>
                    <div><input type="checkbox" name="add_banner" value="1" <?php echo ($banner == 1) ? 'checked' : '' ?>> Add banner </div>
                    <div style="padding:<?php echo $email_content_padding ?>">
                        <div class="email_template_banner" <?php echo ($banner !=  1) ? 'style="display:none"' : '' ?> >
                            <?php echo stripslashes($email_template_banner); ?>
                        </div>
                    </div>
                    <div><input type="checkbox" name="add_footer" value="1" <?php echo ($add_footer == 1) ? 'checked' : '' ?>> Add Footer </div>
                    <div class="footer_wrap" value="1"  <?php echo ($add_footer !=  1) ? 'style="display:none"' : '' ?>>
                        <?php echo stripslashes($email_template_footer) ?>
                    </div>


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

        $('.search_audiences').on('keyup',function(){
            val = $(this).val();
            console.log(val)
            if(val.length > 2){
               $.get('<?php echo wcrm_admin_url().'?wcrm_action=autocomplete_audiences' ?>&q='+$('.search_audiences').val(), function (data){
                $('#audiences_list').html(data);
               });
            }
        });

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
            }else{
                $('.email_template_banner').hide();
            }
        })
        $('input[name="add_header"]').click(function (){
            if($(this).is(':checked')){
                $('.email_header_wrap').show();
            }else{
                $('.email_header_wrap').hide();
            }
        })
        $('input[name="add_footer"]').click(function (){
            if($(this).is(':checked')){
                $('.footer_wrap').show();
            }else{
                $('.footer_wrap').hide();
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