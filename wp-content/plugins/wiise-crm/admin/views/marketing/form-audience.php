<?php 
$audience_address   = [];
$firstname      = '';
$lastname       = '';
$audience_id        = gArrayItem($audience_data,'ID');
$email          = '';
$audience_name   = '';
if($audience_id > 0){
    $audience_name = gArrayItem($audience_data,'post_title');
}

if($audience_name == '')        $email = POST_Request('name');

$audience_levels = wcrm_get_config('audience_levels');

?>
<form method="post">
    <input type="hidden" name="wcrm_action" value="save_audience">
    <input type="hidden" name="audience_id" value="<?php echo $audience_id ?>" >
    <div class="row">
        <div class="col-md-7 formWrap">
            <div class="card">
                <div class="card-header"><h4>Audience Details</h4></div>
                <div class="card-body">


                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group customlabel">
                                <label>Name</label>
                                <input type="text" name="name" value="<?php echo $audience_name ?>" class="form-control form-control-sm" required >
                            </div>
                        </div>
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