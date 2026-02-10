<?php
global $wcrm_configs;


$service_status = gArrayItem($wcrm_configs,'service_status');
if(!is_array($service_status)) $service_status = [];
?>
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form method="post">
            <input type="hidden" name="wcrm_action" value="create_service">
            <input type="hidden" name="service_id" value="0" >
            <input type="hidden" name="user_id" value="" >
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="addServiceModalLabel">Add New Service Case</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/x.svg" ></button>
				</div>
				<div class="modal-body">

		            <div class="row">
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label>Email</label>
		                        <div class="field-with-icon">
		                        	<img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/mail-2.svg" >
		                        	<input type="email" name="email" value="" placeholder="email" class="form-control form-control-sm" required autocomplete="new-password" >
		                        </div>
		                    </div>
		                </div>
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label>First Name</label>
		                        <input type="text" name="firstname" value="" class="form-control form-control-sm"  >
		                    </div>
		                </div>
		                <div class="col-md-4">
		                    <div class="form-group">
		                        <label>Last Name</label>
		                        <input type="text" name="lastname" value="" class="form-control form-control-sm"  >
		                    </div>
		                </div>
		            </div>
		            <div class="row">
		            	<div class="col-md-6">
				            <div class="form-group">
				            	<label>Subject</label>
				            	<input type="text" name="subject" value="" required class="form-control form-control-sm">
				            </div>
				        </div>
		                <div class="col-md-6">
		                    <div class="form-group">
		                        <label>Service Type</label>
		                        <select name="service_type" class="form-control form-control-sm" required >
		                            <option value="">Select One</option>
		                            <?php foreach($services_types as $service_type){ ?>
		                                <option value="<?php echo gArrayItem($service_type,'post_name') ?>"  ><?php echo gArrayItem($service_type,'post_title') ?></option>
		                            <?php } ?>
		                        </select>
		                    </div>
		                </div>
		            </div>


		            <div class="form-group">
		                <label>Write Comment</label>
		                <textarea name="description" class="form-control form-control-sm " style="min-height: 100px;"></textarea>
		            </div>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-white" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Add new service</button>
				</div>
			</div>
		</form>
	</div>
</div>




<script type="text/javascript">
    $(document).ready(function (){
        $('#addServiceModal').find('input[name="email"]').autoComplete({
            resolverSettings: {
                url: '<?php echo wcrm_admin_url().'?wcrm_action=users_autocomplete' ?>'
            }
        });
        $('#addServiceModal').find('input[name="email"]').on('keyup',function (){
        	$('#addServiceModal').find('input[name="user_id"]').val(0);
        	$('#addServiceModal').find('input[name="firstname"]').prop('readonly',false);
        	$('#addServiceModal').find('input[name="lastname"]').prop('readonly',false);
        	$('#addServiceModal').find('input[name="firstname"]').val('');
        	$('#addServiceModal').find('input[name="lastname"]').val('');
        });
        $('#addServiceModal').find('input[name="email"]').on('autocomplete.select', function (evt, item) {
        	$('#addServiceModal').find('input[name="user_id"]').val(item.value);
        	$('#addServiceModal').find('input[name="firstname"]').val(item.firstname);
        	$('#addServiceModal').find('input[name="lastname"]').val(item.lastname);
        	$('#addServiceModal').find('input[name="firstname"]').prop('readonly',true);
        	$('#addServiceModal').find('input[name="lastname"]').prop('readonly',true);
        });    

    });

    var isSendingTest = false;
    var isTestingImap = false;
    var isCronRunning = false;
    $(document).ready(function (){


    });
</script>
