<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script style="text/javascript" src="https://kit.fontawesome.com/48ccd199be.js"></script>

<?php 
$receiver_email = get_option('wiiseleadgen-receiver_email');
$sender_email_admin = get_option('wiiseleadgen-sender_email_admin');
$sender_name_admin = get_option('wiiseleadgen-sender_name_admin');

$notification_email_subject = get_option('wiiseleadgen-notification_email_subject');
$notification_email_message = get_option('wiiseleadgen-notification_email_message');

$send_email_to_user = intval(get_option('wiiseleadgen-send_email_to_user'));
$sender_email_user = get_option('wiiseleadgen-sender_email_user');
$sender_name_user = get_option('wiiseleadgen-sender_name_user');

$confirmation_email_subject = get_option('wiiseleadgen-confirmation_email_subject');
$confirmation_email_message = get_option('wiiseleadgen-confirmation_email_message');

if($receiver_email == '') $receiver_email = get_bloginfo('admin_email');

$smtp_host 			= get_option('wiiseleadgen-smtp_host');
$smtp_username 		= get_option('wiiseleadgen-smtp_username');
$smtp_password 		= get_option('wiiseleadgen-smtp_password');
$smtp_port 			= get_option('wiiseleadgen-smtp_port');
$smtp_encryption 	= get_option('wiiseleadgen-smtp_encryption');

?>
<div class="wrap">
	<h2><?php _e('Wiise Lead Generator Settings'); ?></h2>
	<?php showSuccessMsg() ?>
	<form method="post" >
		<div style="max-width:720px">
			<h4>Admin Notification</h4>
			<input type="hidden" name="action" value="wiiseleadgen-save_settings"  />
			<p>
				<?php _e('Sender Name'); ?><br>
				<input id="sender_email_admin" name="sender_name_admin" type="text" class="regular-text" value="<?php echo $sender_name_admin ?>" />
			</p>
			<p>
				<?php _e('Sender Email'); ?><br>
				<input id="sender_email_admin" name="sender_email_admin" type="text" class="regular-text" value="<?php echo $sender_email_admin ?>" />
			</p>
			<p>
				<?php _e('Receiver Email'); ?><br>
				<input id="receiver_email" name="receiver_email" type="text" class="regular-text" value="<?php echo $receiver_email ?>" />
			</p>
			<p>
				<?php _e('Subject'); ?><br>
				<input name="notification_email_subject" type="text" class="regular-text" value="<?php echo $notification_email_subject ?>" />
			</p>
			<p>
				<?php _e('Message'); ?><br>
				<?php wp_editor( stripslashes($notification_email_message) , 'notification_email_message',  array('media_buttons' => false, 'textarea_name' => 'notification_email_message', 'editor_height' => 500, 'wpautop' => false) ); ?>
			</p>
		</div>
		<hr>
		<div style="max-width:720px">
			<h4>Confirmation Email</h4>
			<p>
				<input type="checkbox" name="send_email_to_user" value="1" <?php echo ($send_email_to_user == 1) ? 'checked' : '' ?> > <?php _e('Send Confirmation Email to User'); ?>				
			</p>
			<p>
				<?php _e('Sender Name'); ?><br>
				<input id="sender_name_user" name="sender_name_user" type="text" class="regular-text" value="<?php echo $sender_name_user ?>" />
			</p>
			<p>
				<?php _e('Sender Email'); ?><br>
				<input id="sender_email_user" name="sender_email_user" type="text" class="regular-text" value="<?php echo $sender_email_user ?>" />
			</p>
			<p>
				<?php _e('Subject'); ?><br>
				<input name="confirmation_email_subject" type="text" class="regular-text" value="<?php echo $confirmation_email_subject ?>" />
			</p>
			<p>
				<?php _e('Message'); ?><br>
				<?php wp_editor( stripslashes($confirmation_email_message) , 'confirmation_email_message',  array('media_buttons' => false, 'textarea_name' => 'confirmation_email_message', 'editor_height' => 500, 'wpautop' => false) ); ?>
			</p>
		</div>
		<div style="max-width:720px">
			<h4>SMTP Settings</h4>
			<p>
				<?php _e('Host'); ?><br>
				<input id="smtp_host" name="smtp_host" type="text" class="regular-text" value="<?php echo $smtp_host ?>" />
			</p>
			<p>
				<?php _e('Username'); ?><br>
				<input id="smtp_username" name="smtp_username" type="text" class="regular-text" value="<?php echo $smtp_username ?>" />
			</p>
			<p>
				<?php _e('Password'); ?><br>
				<input id="smtp_password" name="smtp_password" type="password" class="regular-text" value="<?php echo $smtp_password ?>" />
			</p>
			<p>
				<?php _e('Port'); ?><br>
				<input id="smtp_port" name="smtp_port" type="text" class="regular-text" value="<?php echo $smtp_port ?>" />
			</p>
			<p>
				<?php _e('Entryption'); ?><br>
				<select id="smtp_encryption" name="smtp_encryption" class="regular-text">
					<option value="SSL" <?php echo ($smtp_encryption == 'SSL') ? 'selected' : '' ?> >SSL</option>
					<option value="TLS" <?php echo ($smtp_encryption == 'TLS') ? 'selected' : '' ?> >TLS</option>
				</select>
			</p>

		</div>
		<?php submit_button(); ?>
	</form>
</div>

