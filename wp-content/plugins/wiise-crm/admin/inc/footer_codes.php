<div class="modal fade" id="wcrmConfirmModal" tabindex="-1" aria-labelledby="awcrmConfirmModalLabel" aria-hidden="false" data-backdrop="static" data-keyboard="false" tabindex="-1" style="z-index:9999">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="wcrmConfirmModalLabel"></h5>
                <button type="button" class="close btn-cancel"><img src="<?php echo wcrm_icon('x.svg') ?>" ></button>
            </div>
            <div class="modal-body">
                <div class="msg"></div>
                <div class="text-right">
                    
                    <button type="button" class="btn btn-plain btn-cancel">Cancel</button>
                    <button type="button" class="btn btn-primary btn-ok">Ok</button>
                </div>

            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="wcrmAlert" tabindex="-1" aria-labelledby="wcrmAlertlLabel" aria-hidden="false" data-backdrop="static" data-keyboard="false" tabindex="-1" style="z-index:9999">
    <div class="modal-dialog ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="wcrmAlertlLabel">wiise CRM </h5>
                <button type="button" class="close btn-cancel" onclick="$('#wcrmAlert').modal('hide')"><img src="<?php echo wcrm_icon('x.svg') ?>" ></button>
            </div>
            <div class="modal-body">
                <div class="msg text-center"></div>
                <div class="text-center">
                    <button type="button" class="btn btn-primary btn-ok" data-toggle="modal" >Ok</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php 
if(gArrayItem($_SESSION,'main_logged_user_id') > 0){ 
    $user = get_user_by('ID',get_current_user_id());
    $main_user = get_user_by("ID",$_SESSION['main_logged_user_id']);
    ?>
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="wcrmAlertlLabel" aria-hidden="false" data-backdrop="static" data-keyboard="false" tabindex="-1">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="wcrmAlertlLabel">Logout Confirmation</h5>

                </div>
                <div class="modal-body">
                    <p>You are logged in as "<?php echo $user->user_email ?>", do you wish to logout and login back as <?php echo $main_user->user_email ?>.</p>
                    <p class="text-center mt-4">
                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=logout ' ?>"class="btn btn-sm btn-primary" >Yes, Logout and login </a>
                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=logout_all' ?>"class="btn btn-sm btn-secondary" >No, Logout all accounts </a>
                        <a href="#"class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php 
    }else{
        ?>
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="wcrmAlertlLabel" aria-hidden="false" data-backdrop="static" data-keyboard="false" tabindex="-1">
        <div class="modal-dialog ">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="wcrmAlertlLabel">Logout Confirmation</h5>

                </div>
                <div class="modal-body">
                    <p>Do you really wish to logout?.</p>
                    <p class="text-center mt-4">
                        <a href="<?php echo wcrm_admin_url().'?wcrm_action=logout ' ?>"class="btn btn-sm btn-primary" >Yes</a>
                        <a href="#" class="btn btn-sm btn-secondary" data-dismiss="modal">No</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
        <?php
    } 
?>
    <!-- Jquery JS-->

    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/jquery-3.2.1.min.js"></script>
    <!-- Bootstrap JS-->
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/bootstrap-4.1/popper.min.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/bootstrap-4.1/bootstrap.min.js"></script>

    <script src="<?php echo wcrm_plugins_url() ?>admin/js/utility.js"></script>

    <!-- Vendor JS       -->
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/slick/slick.min.js">
    </script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/wow/wow.min.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/animsition/animsition.min.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js">
    </script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/counter-up/jquery.waypoints.min.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/counter-up/jquery.counterup.min.js">
    </script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/circle-progress/circle-progress.min.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/chartjs/Chart.bundle.min.js"></script>
    <script src="<?php echo wcrm_plugins_url() ?>admin/vendor/select2/select2.min.js">
    </script>

    <!-- Main JS-->
    <script src="<?php echo wcrm_plugins_url() ?>admin/js/main.js"></script>


    <script src="<?php echo wcrm_plugins_url()?>/admin/plugins/bootstrap-autocomplete/bootstrap-autocomplete.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
    

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="<?php echo wcrm_plugins_url()?>/admin/plugins/summernote/summernote-bs4.min.js"></script>
    <script type="text/javascript">
        flatpickr.l10ns.default.firstDayOfWeek = 1;
        
        var wcrmNotificationTimeout;
        var wcrmConfirmCallback;
        var wcrmConfirmCancelCallback;
        var wcrmAlertOkAction;
        function wcrmShowNotification(html){
            $('.notification-bar').html('<div style="display:none">'+html+'</div>');
            $('.notification-bar').children('div').fadeIn(800);
            
            wcrmNotificationTimeout = setTimeout( function (){ 
                            $(".notification-bar").find(".alert").fadeOut(800, function (){
                                $(".notification-bar").find(".alert").remove();
                            }); 
                            if (typeof triggerSticky === "function") { triggerSticky(); } }
                      , 10000); 

            $('.notification-bar').find('.btnCloseNotification').click(function (){
                $(this).parent('.alert').fadeOut(800);
            });
        }
        function wcrmAlert(msg,ok_action){
            $('#wcrmAlert').find('.msg').html(msg);
            $('#wcrmAlert').modal('show',{backdrop: 'static',keyboard: false});
            
            if (typeof ok_action === "function") {  wcrmAlertOkAction  = ok_action;  }

            $('#wcrmAlert').find('.btn-ok').click(function (){
                $('#wcrmAlert').modal('hide');
                if(typeof wcrmAlertOkAction === "function") {  wcrmAlertOkAction(); } 
            });

        }
        var $wcrmConfirmModal;
        function wcrmConfirm(msg,title,callback,cancelCallback){
            $wcrmConfirmModal.find('.btn-ok').html('Ok');
            wcrmConfirmCallback = callback;
            wcrmConfirmCancelCallback = cancelCallback;
            if (typeof title !== 'undefined') {
                $wcrmConfirmModal.find('.modal-title').html(title);
            }
            $wcrmConfirmModal.find('.msg').html(msg);
            $wcrmConfirmModal.modal('show',{ backdrop: 'static',keyboard: false });
        }

        $(document).ready(function (){
            $wcrmConfirmModal = $('#wcrmConfirmModal');
            $wcrmConfirmModal.find('.btn-ok').click(function(){
                // /console.log(wcrmConfirmCallback);
                if(typeof wcrmConfirmCallback == 'function'){ 
                    wcrmConfirmCallback();
                    $('#site_logo').focus(); // button outside modal
                }
                $wcrmConfirmModal.modal('hide');
            });
            $wcrmConfirmModal.find('.btn-cancel').click(function(){
                $wcrmConfirmModal.modal('hide');
                if(typeof wcrmConfirmCancelCallback == 'function') wcrmConfirmCancelCallback();
            });
            <?php 
            if(GET_Request('add_task') == 1){
            }else{
                showAlertMessages();    
            }                        
            ?>
            $('#wcrmConfirmModal').on('hide.bs.modal', function () {
                $('#someSafeElement').focus(); // button outside modal
            });

            $('.wysiwyg-input').summernote({
                height: 200,
                toolbar : [
                    // [groupName, [list of button]]
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    [['strikethrough', 'superscript', 'subscript']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['paragraph', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['codeview']
                ]
            })


            flatpickr(".datepicker", {
                dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>", 
                allowInput: true,
                firstDayOfWeek: 1
            });
            flatpickr(".create_task_datepicker", {
                dateFormat: "<?php echo get_date_format_map(get_wcrm_date_format()) ?>",
                clickOpens: true,
                firstDayOfWeek: 1,
                closeOnSelect: true,
                onChange: function(selectedDates, dateStr, instance) {
                        showHideTimeFields();
                    }                
            });            
            flatpickr(".timepicker", {
                enableTime: true,
                noCalendar: true, // Time only
                dateFormat: "H:i", // 12-hour format with AM/PM
                time_24hr: true, // Use 12-hour format
                firstDayOfWeek: 1,
                defaultDate: '0:00'
            });
            $(document).ready(function (){

                setInterval(function (){
                $.get('<?php echo wcrm_admin_url('').'?wcrm_action=emails_to_task_cron' ?>',function(data){ 
                    //console.log('emails to task cron ran.');
                });

                },30000);

            });


            $('.btnLogout').click(function (e){
                $('#logoutModal').modal('show');
                e.preventDefault();
            });

            $('.drag-scroll').each(function () {
                let isDown = false;
                let startX;
                let scrollLeft;
                let $el = $(this);

                $el.on('mousedown', function (e) {
                    isDown = true;
                    $el.addClass('active');
                    startX = e.pageX - $el.offset().left;
                    scrollLeft = $el.scrollLeft();
                });

                $el.on('mouseleave mouseup', function () {
                    isDown = false;
                    $el.removeClass('active');
                });

                $el.on('mousemove', function (e) {
                    if (!isDown) return;
                    e.preventDefault();

                    const x = e.pageX - $el.offset().left;
                    const walk = (x - startX) * 1.5;
                    $el.scrollLeft(scrollLeft - walk);
                });
            });


        });



        var currentModal = null;
        var currentCollapse = null;

        // Track modals
        $(document).on('shown.bs.modal', '.modal', function () {
            currentModal = this;
        });

        $(document).on('hidden.bs.modal', '.modal', function () {
            if (currentModal === this) {
                currentModal = null;
            }
        });

        // Track collapse panels
        $(document).on('shown.bs.collapse', '.collapse', function () {
            currentCollapse = this;
        });

        $(document).on('hidden.bs.collapse', '.collapse', function () {
            if (currentCollapse === this) {
                currentCollapse = null;
            }
        });

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' || e.keyCode === 27) {

                // Close modal first (priority)
                if (currentModal) {
                    $(currentModal).modal('hide');
                    return;
                }

                // Otherwise close collapse
                if (activityTarget) {
                    $(activityTarget).find('a[data-toggle="closeDetail"]').trigger('click');
                    activityTarget = null;
                    return;
                }
            }
        });
    </script>
    <?php /*

    <!-- Place the first <script> tag in your HTML's <head> -->
    <script src="https://cdn.tiny.cloud/1/9lkplc36ryiu84zc1hfj6uf1f7w7e9dpp9igoh2v8ycqzs7q/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>

    <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
    <script>
        tinymce.init({
            selector: '.wysiwyg-input',
            plugins: 'anchor autolink charmap  emoticons image link lists media searchreplace table visualblocks wordcoun linkchecker  code   ',
            menubar : false,
            toolbar1 : 'code | undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | align lineheight | numlist bullist indent outdent | forecolor backcolor | link image media table | spellcheckdialog emoticons charmap  removeformat',
            branding: false,
        });
    </script>
    */ ?>

<?php

global $footer_codes;

echo $footer_codes;
//include('popup-add_service.php');
include('popup-add_event.php');
include('popup-add_task.php');

