<?php
global $wpdb;

$email_templates = $wpdb->get_results("SELECT * FROM wcrm_email_templates",ARRAY_A);

$pg_title   = 'Email Templates';
wcrm_show_page_title_bar(['pg_title' => $pg_title, 'add_link' => wcrm_admin_url('email-settings/add-email-template'), 'add_txt' => 'Add new Template']);
$meta_title = wrcm_get_app_admin_name().' | '.$pg_title;


$emailtemplates = wcrm_get_email_template_types();

?>
<?php 
$to_customer = array();
$to_admin     = array();
foreach($emailtemplates as $emailtemplate){
    if(substr($emailtemplate['code'],0,9) == 'customer_'){
        array_push($to_customer,$emailtemplate);
    }
    if(substr($emailtemplate['code'],0,6) == 'admin_'){
        array_push($to_admin,$emailtemplate);
    }
}
?>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <h4 class="card-header">To Customer</h4>
            <div class="card-body">
                <table class="table table-bordered table-striped projects table-sm">
                    <tbody>
                        <?php 
                        foreach($to_customer as $emailtemplate){
                            $subject = get_option('wcrm-email_template_subject_'.$emailtemplate['code']);
                            ?>
                            <tr>
                                <td>
                                    <div><a><?php echo str_replace('(to customer)','',$emailtemplate['name']) ?></a></div>
                                    <div style="font-size:10px">Subject: <?php echo $subject ?></div>
                                </td>
                                <td class="project-actions text-right">
                                    <a class="btn btn-info btn-sm" href="<?php echo wcrm_admin_url('settings/email-template-edit').'?code='.$emailtemplate['code'] ?>" ><i class="fas fa-pencil-alt" data-toggle="tooltip" title="Edit" ></i></a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <h4 class="card-header">To Admin</h4>
            <div class="card-body">
                <table class="table table-bordered table-striped projects table-sm">
                    <tbody>
                        <?php 
                        foreach($to_admin as $emailtemplate){
                             $subject = get_option('wcrm-email_template_subject_'.$emailtemplate['code']);
                           ?>
                            <tr>
                                <td>
                                    <div><a><?php echo str_replace('(to customer)','',$emailtemplate['name']) ?></a></div>
                                    <div style="font-size:10px">Subject: <?php echo $subject ?></div>
                                </td>
                                <td class="project-actions text-right">
                                    <a class="btn btn-info btn-sm" href="<?php echo wcrm_admin_url('settings/email-template-edit').'?code='.$emailtemplate['code'] ?>" ><i class="fas fa-pencil-alt" data-toggle="tooltip" title="Edit" ></i></a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php
$email_template_header              = get_option('wcrm-email_template_header');
$email_template_footer              = get_option('wcrm-email_template_footer');
$email_template_banner              = get_option('wcrm-email_template_banner');
$email_template_footer_text         = get_option('wcrm-email_template_footer_text');
$email_content_border_color         = get_option('wcrm-email_content_border_color');
$email_content_important_bg_color   = get_option('wcrm-email_content_important_bg_color');
$email_content_important_text_color   = get_option('wcrm-email_content_important_text_color');
$email_content_important_text_size   = get_option('wcrm-email_content_important_text_size');
$email_content_padding              = get_option('wcrm-email_content_padding');

?>
<form method="post">
    <div class="card">
        <h4 class="card-header">Additional Template Settings</h4>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <input type="hidden" name="wcrm_action" value="save_email_template_extra">
                    <div class="form-group">
                        <label>Header (Global)</label>
                        <textarea id="email_template_header" name="email_template_header" class="email_template form-control email_template_editor" style="height:350px"><?php echo stripslashes($email_template_header) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Banner</label>
                        <textarea id="email_template_footer" name="email_template_banner" class="email_template form-control email_template_editor" style="height:350px"><?php echo stripslashes($email_template_banner) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Footer (Global)</label>
                        <textarea id="email_template_footer" name="email_template_footer" class="email_template form-control email_template_editor" style="height:350px"><?php echo stripslashes($email_template_footer) ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email Content Border Color</label>
                        <input type="text" class="form-control form-control-sm colorpicker" name="email_content_border_color" value="<?php echo $email_content_border_color ?>" />
                    </div>
                    <div class="form-group">
                        <label>Email Content Important Message background color</label>
                        <input type="text" class="form-control form-control-sm colorpicker" name="email_content_important_bg_color" value="<?php echo $email_content_important_bg_color ?>" />
                    </div>
                    <div class="form-group">
                        <label>Email Content Important Message Text color</label>
                        <input type="text" class="form-control form-control-sm colorpicker" name="email_content_important_text_color" value="<?php echo $email_content_important_text_color ?>" />
                    </div>
                     <div class="form-group">
                        <label>Email Content Important Message Text size</label>
                        <input type="text" name="email_content_important_text_size" class="form-control form-control-sm" value="<?php echo $email_content_important_text_size ?>">
                    </div>
                   <div class="form-group">
                        <label>Email Content Padding</label>
                        <input type="text" name="email_content_padding" class="form-control form-control-sm" value="<?php echo $email_content_padding ?>">
                    </div>
                </div>
            </div>
            <p class="mt-4">
                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
            </p>
        </div>
    </div>
</form>


<?php ob_start() ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.css">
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
.note-modal {
    z-index: 10560 !important; /* higher than Bootstrap modal (1050) */
}
.note-backdrop {
    z-index: 10550 !important;
}

    </style>
<?php $head_codes = ob_get_clean(); ?>


<?php  ob_start(); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/spectrum/1.8.1/spectrum.min.js"></script>

    <script type="text/javascript">

        function uploadImage(file,editor) {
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
                        editor.summernote('insertImage', url);
                },
                error: function(err) {
                console.error("Image upload failed:", err);
                }
          });
        }
        $(document).ready(function (){
            $('.colorpicker').spectrum({
                type: "color",
                showInput: true, // Show input field in the color picker
                preferredFormat: "hex", // Set the color format (e.g., HEX, RGB)
                allowEmpty: true // Allow clearing the input
            });

            $('.email_template_editor').summernote({
                height:400,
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
                            uploadImage(files[i],$(this));
                        }
                    }
                }
            })



        });

    </script>


<?php $foot_codes .= ob_get_clean(); ?>