<?php

include("functions-email.php");
include("functions-services.php");
include("functions-tasks.php");
include("functions-events.php");
include("functions-country_state.php");


if(!function_exists('send_email')){
	function send_email($sender = '', $replyto = '',$receiver = '', $subject = '', $message = ''){
		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headers .= "From: ".$sender." " . "\r\n";
		if($replyto != '') $headers .= "Reply-to: <".$replyto.">" . "\r\n";

		
		@mail($receiver, $subject , $message,$headers);

	}
}

if(!function_exists('gArrayItem')){
    function gArrayItem($array,$index){
        if(is_array($array) && array_key_exists($index,$array)){
            return $array[$index];
        }else{
            return '';
        }
    }
}   


if(!function_exists('gArrayItem')){
	function gArrayItem($url){
		$ch = curl_init();
		 
		curl_setopt($ch, CURLOPT_URL,$url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		curl_setopt($ch, CURLOPT_ENCODING, '');	
		
		$data = curl_exec($ch);
		curl_close($ch);
		return $data; 
	}
}

if(!function_exists('generate_random_password')){
	function generate_random_password($n = 10) {
	    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
	    $randomString = '';
	 
	    for ($i = 0; $i < $n; $i++) {
	        $index = rand(0, strlen($characters) - 1);
	        $randomString .= $characters[$index];
	    }
	 
	    return $randomString;
	}
}

if(!function_exists('curPageURL')){
	if(!function_exists('curPageURL')){
		function curPageURL() {
			$pageURL = 'http';
			if (array_key_exists('HTTPS',$_SERVER) && $_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
			$pageURL .= "://";
			//if ($_SERVER["SERVER_PORT"] != "80") {
				//$pageURL .= $_SERVER['HTTP_HOST'].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
			//} else {
				$pageURL .= $_SERVER["HTTP_HOST"].$_SERVER["REQUEST_URI"];
			//}
			return $pageURL;
		}
	}
}



if(!function_exists('print_r_pre')){
    function print_r_pre($data){
        return '<pre>'.print_r($data,true).'</pre>';
    }
}

if(!function_exists('get_signup_data')){
    function get_signup_data(){
        $signup_data = get_array_item($_SESSION,'signup_data');
        if(!is_array($signup_data)) $signup_data = array();
        
        return $signup_data;        
    }
}
if(!function_exists('set_signup_data')){
    function set_signup_data($data){
        $_SESSION['signup_data'] = $data;
    }
}

if(!function_exists('isEmailFormat')){
    function isEmailFormat($email){
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }        
        return true;
    }
}

if(!function_exists('GET_Request')){
	function GET_Request($index){
	    return gArrayItem($_GET,$index);
	}
}

if(!function_exists('POST_Request')){
	function POST_Request($index){
	    return gArrayItem($_POST,$index);
	}
}

if(!function_exists('setSuccessMsg')){
	function setSuccessMsg($msg = ''){
		set_transient('SuccessMsg',$msg,60 * 5);
	    $_SESSION['SuccessMsg'] = $msg;
	}
}

if(!function_exists('showSuccessMsg')){
	function showSuccessMsg($is_js = true, $show_close = true){
		$SuccessMsg  = get_transient('SuccessMsg');
	    if($SuccessMsg != ''){
	    	if($is_js){
	    		echo 'wcrmShowNotification(\'<div class="alert alert-success mt-2 mb-2">'.$SuccessMsg;
	    		if($show_close) echo '<span class="btnCloseNotification">&times;</span>';
	    		echo ' </div>\');';
	    	}else{
		        echo '<div class="alert alert-success mt-2 mb-2">'.$SuccessMsg;
		        if($show_close) echo '<span class="btnCloseNotification">&times;</span>';
		        echo '</div>';
	    	}
	        set_transient('SuccessMsg','',60 * 5);
	        set_transient('ErrorMsg','',60 * 5);
	    }
	}
}

if(!function_exists('setErrorMsg')){
	function setErrorMsg($msg = ''){
		set_transient('ErrorMsg',$msg, 60 * 5);
	    $_SESSION['ErrorMsg'] = $msg;
	}
}

if(!function_exists('showErrorMsg')){
	function showErrorMsg($is_js = true){
		$ErrorMsg = get_transient('ErrorMsg');
	    if($ErrorMsg != ''){

	    	if($is_js){
	    		echo 'wcrmShowNotification(\'<div class="alert alert-danger mt-2 mb-2">'.$ErrorMsg.' <span class="btnCloseNotification">&times;</span></div>\');';
	    	}else{
		        echo '<div class="alert alert-danger mt-2 mb-2">'.$ErrorMsg.' <span class="btnCloseNotification">&times;</span></div>';
	    	}

	        set_transient('SuccessMsg','',60 * 5);
	        set_transient('ErrorMsg','',60 * 5);
	    }
	}
}
if(!function_exists('wcrm_username_exists')){
	function wcrm_username_exists($username = ''){
		global $wpdb;
		$r = $wpdb->get_row("SELECT * FROM $wpdb->users WHERE user_login LIKE '".$username."' ", ARRAY_A);
		if(gArrayItem($r,'ID') > 0) return true;
		else return false;
	}
}

if(!function_exists('showAlertMessages')){
	function showAlertMessages($is_js = true, $show_close = true){
		showSuccessMsg($is_js,$show_close);
		showErrorMsg($is_js,$show_close);
	}
}


if(!function_exists('wcrm_get_full_address_txt')){
	function wcrm_get_full_address_txt($addressData){
	    // Define the address fields in order
	    $fields = ['address_1', 'address_2', 'city', 'state', 'zip', 'country'];
	    
	    // Extract and filter out empty values
	    $filteredAddress = array_filter(array_map('trim', array_intersect_key($addressData, array_flip($fields))));
	    
	    // Join with commas and return
	    return implode(', ', $filteredAddress);	
	}
}

function wcrm_init_configs(){
	global $wcrm_configs;

	$wcrm_configs['airport_pickup_cost'] 	= 10;
	$wcrm_configs['scooter_rental_cost'] 	= 15;
	$wcrm_configs['email_template_codes'] 	= ['user_registration','user_booking_confirmation','admin_booking_confirmation'];
	$wcrm_configs['email_sender']			= 'admin@wiise.no';
	$wcrm_configs['email_sender_name']		= 'Wiise CRM';

	/*
	$wcrm_configs['service_status'] 		= [	'pending', 
												'comment-posted', 
												'waiting-on-customer',
												'customer-replied',
												'inspection_date_suggested', 
												'inspection_date_added', 
												'inspection_date_replied',
												'inspection_completed',
												'products_requested',
												'products_added',
												'product_request_replied',
												'order_created',
												'service_completed',
												'active',
												'updated',
												'case-created'
											];
	*/

	$wcrm_configs['task_status'] 		= [	'pending', 
												'comment-posted', 
												'waiting-on-customer',
												'customer-replied',
												'inspection_date_suggested', 
												'inspection_date_added', 
												'inspection_date_replied',
												'inspection_completed',
												'products_requested',
												'products_added',
												'product_request_replied',
												'order_created',
												'need-action',
												'task_completed',
												'active',
												'updated',
												'canceled',
												'case-created',
												'archived'
											];

	$wcrm_configs['events_status'] 			= [	'pending', 
												'completed'
											];
 	
 	$wcrm_configs['user_levels'] 			= ['contact','premium','admin','manager','developer'];


 	if(is_user_logged_in()){
 		$wcrm_configs['is_admin'] = current_user_can('administrator');
 		$wcrm_configs['logged_user_level'] = (current_user_can('administrator')) ? 'superadmin' : get_user_meta(get_current_user_id(),'wcrm_user_level',true);
 	
 	}

}

function wcrm_get_logged_user_level(){
	$user_level = (current_user_can('administrator')) ? 'superadmin' : get_user_meta(get_current_user_id(),'wcrm_user_level',true);

	return ($user_level != '') ? $user_level : 'contact';
}

function wcrm_get_user_level($user_id){
	$user_level = get_user_meta($user_id,'wcrm_user_level',true);	
	if($user_level == '') $user_level = 'contact';
	return $user_level;
}


function wcrm_get_config($item = ''){
	global $wcrm_configs;

	return gArrayItem($wcrm_configs,$item);
}

function wcrm_plugins_url(){
	return plugins_url().'/wiise-crm/';
}

function wcrm_admin_url($append = ''){
	return get_bloginfo('url').'/wcrm-admin/'.$append;
}

function wcrm_frontend_url($append = ''){
	return get_bloginfo('url').'/wcrm-frontend/'.$append;
}

function wcrm_users_url($append = ''){
	return get_bloginfo('url').'/wcrm-users/'.$append;		
}

function wcrm_admin_gatekeeper(){
	if(intval(get_current_user_id()) == 0 && strpos(gArrayItem($_SERVER,'REQUEST_URI'),'/login') === false){
		wp_redirect(wcrm_admin_url('login'));
		die();
	}
}
function get_wcrm_date_format(){
	$date_format = get_option('wcrm_date_format');
	if($date_format == '') $date_format = 'DD-MM-YYYY';
	return $date_format;
}
function get_date_format_map($selected_format = 'DD-MM-YYYY'){
    // Map your custom format to PHP date format
    $format_map = [
        'DD-MM-YYYY'   => 'd-m-Y',
        'MM-DD-YYYY'   => 'm-d-Y',
        'YYYY-MM-DD'   => 'Y-m-d',
        'DD/MM/YYYY'   => 'd/m/Y',
        'MM/DD/YYYY'   => 'm/d/Y',
        'YYYY/MM/DD'   => 'Y/m/d',
        'DD MMM YYYY'  => 'd M Y',
        'MMM DD, YYYY' => 'M d, Y',
        'YYYYMMDD'     => 'Ymd',
    ];

    $php_format = isset($format_map[$selected_format]) ? $format_map[$selected_format] : 'd-m-Y';

    return $php_format;
}
function wcrm_date_format($date = '', $add_hour = true){
	if($date == '') return '';
    // Get selected format from options
    $selected_format = get_option('wcrm_date_format', 'DD-MM-YYYY'); // default if not set

    // Get PHP date format, fallback to d-m-Y
    $php_format = get_date_format_map($selected_format);

    // Add time if needed
    if($add_hour){
        $php_format .= ' H:i';
    }

    return date($php_format, strtotime($date));
}

function wcrm_hour_format($date = ''){
	return date("H:i",strtotime($date));
}

function wcrm_get_user_by_email($email) {
	global $wpdb;

	$email = sanitize_email(trim((string) $email));

	$user = false;

	if ($email && is_email($email)) {
		$user = $wpdb->get_row(
			$wpdb->prepare(
				"SELECT * FROM {$wpdb->users} WHERE user_email = %s LIMIT 1",
				$email
			)
		);
	}
	return $user;
}


function wcrm_icon($icon = ''){
	return  wcrm_plugins_url().'admin/images/icon/'.$icon;
}

function wcrm_splitFullName($fullName)
{
	$fullName = trim(preg_replace('/\s+/', ' ', $fullName));
	$parts = explode(' ', $fullName);

	$lastName = array_pop($parts);
	$firstName = implode(' ', $parts);

	return [
		'first_name' => $firstName,
		'last_name' => $lastName
	];
}
function wcrm_removeEmails($emails, $emailsToRemove, $caseInsensitive = false): array {
	// Ensure $emails is an array
	if (!is_array($emails)) {
		$emails = [$emails];
	}

	// Ensure $emailsToRemove is an array
	if (!is_array($emailsToRemove)) {
		$emailsToRemove = [$emailsToRemove];
	}

	// Trim all emails to remove hidden spaces/newlines
	$emails = array_map('trim', $emails);
	$emailsToRemove = array_map('trim', $emailsToRemove);

	// Remove emails
	$emails = array_filter($emails, function($email) use ($emailsToRemove, $caseInsensitive) {
		foreach ($emailsToRemove as $remove) {
			if ($caseInsensitive) {
				if (strcasecmp($email, $remove) === 0) return false;
			} else {
				if ($email === $remove) return false;
			}
		}
		return true;
	});

	return array_values($emails); // Reindex
}

function wcrm_get_current_season($inputDate, $season_interval){
	$date = new DateTime($inputDate);
	$seasonFound = null;
	foreach ($season_interval as $season => $range) {
		$year = date("Y");
		if($season == 'winter'){
			$year--;
		}
	    $start = DateTime::createFromFormat('d-m-Y', $range['start'].'-'.$year);
	    $end = DateTime::createFromFormat('d-m-Y', $range['end'].'-'.$year);
	    
	    // Make sure the year matches input date for comparison
	    $start->setDate((int)$date->format('Y'), (int)$start->format('m'), (int)$start->format('d'));
	    $end->setDate((int)$date->format('Y'), (int)$end->format('m'), (int)$end->format('d'));

		if($season == 'winter'){
			$start->modify('-1 year');
		}
	    // Handle winter that spans new year
	    if ($end < $start && $date->format('m') < 6) {
	        $end->modify('+1 year');
	    }


	    if ($date >= $start && $date <= $end) {
	        $seasonFound = $season;
	        break;
	    }
	}
	return $season;
}
function wcrm_get_current_tod($inputDate,$timesOfDay){
	$date = new DateTime($inputDate);
	$timeFound = null;
	$hour = (int)$date->format('H');
	$minute = (int)$date->format('i');

	$timeKeys = array_keys($timesOfDay);
	for ($i = 0; $i < count($timeKeys); $i++) {
	    $current = $timesOfDay[$timeKeys[$i]]['start'];
	    $nextIndex = ($i + 1) % count($timeKeys);
	    $next = $timesOfDay[$timeKeys[$nextIndex]]['start'];

	    $currentMinutes = $current['hr'] * 60 + $current['min'];
	    $nextMinutes = $next['hr'] * 60 + $next['min'];
	    $nowMinutes = $hour * 60 + $minute;

	    // Handle time wrapping past midnight
	    if ($nextMinutes <= $currentMinutes) $nextMinutes += 24 * 60;
	    if ($nowMinutes < $currentMinutes) $nowMinutes += 24 * 60;

	    if ($nowMinutes >= $currentMinutes && $nowMinutes < $nextMinutes) {
	        $timeFound = $timeKeys[$i];
	        break;
	    }
	}	
	return $timeFound;
}

function wcrm_get_user_role($logged_user){


	$user_roles = $logged_user->roles;
	if(is_array($user_roles)){
	
		if ( in_array( 'administrator', $user_roles, true ) ) {
		    return 'administrator';
		} elseif ( in_array( 'editor', $user_roles, true ) ) {
		    return 'editor';
		} elseif ( in_array( 'author', $user_roles, true ) ) {
		    return 'author';
		} elseif ( in_array( 'contributor', $user_roles, true ) ) {
		    return 'partner';
		}else{
			return 'subscriber';
		}	
	}else{
		return 'subscriber';
	}
}

function wcrm_is_localhost(){
	if(gArrayItem($_SERVER,'HTTP_HOST') == 'localhost') return true;
	return false;
}
function wcrm_get_task_assignee_names($admin_ids = []){
    $assignee_name = '';
    foreach($admin_ids as $admin_id){   
    	$firstname = get_user_meta($admin_id,'first_name',true);
    	if($firstname == ''){
    		$admin = get_user_by('ID',$admin_id);
    		$firstname = $admin->user_email;
    	}
        if($assignee_name != '') $assignee_name .= ', ';
        $assignee_name .= $firstname;
    }
    if($assignee_name == '') $assignee_name = 'None';

    return $assignee_name;
}
function wcrm_set_admins_session($force = false){
	global $wcrm_admins;

	$logged_user_id 	= get_current_user_id();
	if(intval($logged_user_id) > 0){
		$wcrm_logged_user 		= get_user_by('ID',$logged_user_id);
		$wcrm_logged_user_role 	= wcrm_get_logged_user_level();


		$wcrm_admins = get_transient('wcrm_admins');
		if(!is_array($wcrm_admins) || $force == true){
			$admin_filter = ['per_page' => 50,'wcrm_user_level' => ['admin','manager','premium','developer']];

			if ($wcrm_logged_user_role != 'superadmin' && $wcrm_logged_user_role != 'admin' && $wcrm_logged_user_role != 'developer') {
			    $company_id = get_user_meta(get_current_user_id(),'company_id',true);
			    if($company_id > 0){
			        $admin_filter['company_id'] = $company_id;
			    }
			}

			$users_class 	= new wcrmUsers;

			$data           = $users_class->get_users($admin_filter);
			$wcrm_admins      = gArrayItem($data,'users');


			$found_you 		= false;
			for($i = 0; $i < count($wcrm_admins); $i++){
		        if($logged_user_id == $wcrm_admins[$i]['ID']){
		        	$found_you = true;
		        }
			}

			if($found_you == false){
				array_push($wcrm_admins,$wcrm_logged_user);
			}

			// GET ADMIN META
			for($i = 0; $i < count($wcrm_admins); $i++){
				if(!is_array($wcrm_admins[$i])) $wcrm_admins[$i] = (array) $wcrm_admins[$i];
				unset($wcrm_admins[$i]['allcaps']);
				unset($wcrm_admins[$i]['cap_key']);
		        $wcrm_admins[$i]['firstname']      	= get_user_meta($wcrm_admins[$i]['ID'],'first_name',true);
		        $wcrm_admins[$i]['lastname']      	= get_user_meta($wcrm_admins[$i]['ID'],'last_name',true);
		        $wcrm_admins[$i]['icon_bg_color']   = get_user_meta($wcrm_admins[$i]['ID'],'wcrm_icon_bg_color',true);
		        $wcrm_admins[$i]['icon_text_color'] = get_user_meta($wcrm_admins[$i]['ID'],'wcrm_icon_text_color',true);

		        if($wcrm_admins[$i]['icon_bg_color'] == '')    $wcrm_admins[$i]['icon_bg_color'] = '#0F66D0';
		        if($wcrm_admins[$i]['icon_text_color'] == '')  $wcrm_admins[$i]['icon_text_color'] = '#FFF';

			}

			set_transient('wcrm_admins', $wcrm_admins, 3600);					
		}
	}

}


function wcrm_smart_quotes($text) {
// convert straight double quotes
	$text = preg_replace('/"([^"]*)"/', '“$1”', $text);

	// convert straight single quotes (for words like 'example')
	$text = preg_replace("/'([^']*)'/", '‘$1’', $text);
	return $text;
}

if(!function_exists('wcrm_get_admin_initials')){
	function wcrm_get_admin_initials($admin_id = 0){
		global $wcrm_admins;

		$firstname = get_user_meta($admin_id,'first_name',true);
		$lastname = get_user_meta($admin_id,'last_name',true);

		$initials = '';
        $initials = substr($firstname,0,1).substr($lastname,0,1);

        if($initials == '') $initials = '&nbsp;';

        return $initials;

	}
}


if(!function_exists('wcrm_get_status_name')){
	function wcrm_get_status_name($status = 0){
		if($status == 1) return 'In-active';
		else return 'Active';
	}
}

if(!function_exists('wcrm_get_status_name_text')){
	function wcrm_get_status_name_text($status = ''){
		if($status != null){
			$status = str_replace("-"," ",$status);
			$status = str_replace("_"," ",$status);
			$status = ucwords($status);
			return $status;
		}else{
			return '';
		}
	}
}


function wcrm_get_sending_receiving_settings(){
	$options = json_decode(get_option('wcrm-sending_receiving_settings'),true);
	if(!is_array($options)) return false;
	if(count($options) == 0) return false;

	return $options;
}


function wcrm_flattenParts($messageParts, $flattenedParts = array(), $prefix = '', $index = 1, $fullPrefix = true) {
	if(is_array($messageParts)){
		foreach($messageParts as $part) {
			$flattenedParts[$prefix.$index] = $part;
			if(isset($part->parts)) {
				if($part->type == 2) {
					$flattenedParts = wcrm_flattenParts($part->parts, $flattenedParts, $prefix.$index.'.', 0, false);
				}
				elseif($fullPrefix) {
					$flattenedParts = wcrm_flattenParts($part->parts, $flattenedParts, $prefix.$index.'.');
				}
				else {
					$flattenedParts = wcrm_flattenParts($part->parts, $flattenedParts, $prefix);
				}
				unset($flattenedParts[$prefix.$index]->parts);
			}
			$index++;
		}
	}
	return $flattenedParts;
}
function wcrm_getPart($connection, $messageNumber, $partNumber, $encoding) {
	$data = imap_fetchbody($connection, $messageNumber, $partNumber);
	switch($encoding) {
		case 0: return $data; // 7BIT
		case 1: return $data; // 8BIT
		case 2: return $data; // BINARY
		case 3: return base64_decode($data); // BASE64
		case 4: return quoted_printable_decode($data); // QUOTED_PRINTABLE
		case 5: return $data; // OTHER
	}
}

function is_json($value): bool
{
	if (!is_string($value)) {
		return false;
	}

	json_decode($value);
	return json_last_error() === JSON_ERROR_NONE;
}

function wcrm_getFilenameFromPart($part) {
	$filename = ''; 
	if($part->ifdparameters) {
		foreach($part->dparameters as $object) {
			if(strtolower($object->attribute) == 'filename') {
				$filename = $object->value;
			}
		}
	}
	if(!$filename && $part->ifparameters) {
		foreach($part->parameters as $object) {
			if(strtolower($object->attribute) == 'name') {
				$filename = $object->value;
			}
		}
	}
	return $filename;
}



//add_action('phpmailer_init', 'wcrm_capture_message_id');

function wcrm_capture_message_id($phpmailer) {
    // Send the email
    //$phpmailer->send();

    // Capture the message ID from the headers (if available)
    $_SESSION['wcrm_message_id'] = $phpmailer->getLastMessageID();

}




add_filter('pre_wp_mail', 'wcrm_pre_wp_mail' , 10, 2);

function wcrm_pre_wp_mail($null, $atts = [])
{
    if ( isset( $atts['to'] ) ) {
            $to = $atts['to'];
    }

    if ( ! is_array( $to ) ) {
            $to = explode( ',', $to );
    }

    if ( isset( $atts['subject'] ) ) {
            $subject = $atts['subject'];
    }

    if ( isset( $atts['message'] ) ) {
            $message = $atts['message'];
    }

    if ( isset( $atts['headers'] ) ) {
            $headers = $atts['headers'];
    }

    if ( isset( $atts['attachments'] ) ) {
            $attachments = $atts['attachments'];
            if ( ! is_array( $attachments ) ) {
                    $attachments = explode( "\n", str_replace( "\r\n", "\n", $attachments ) );
            }
    }


    $options = gArrayItem($_SESSION,'wcrm_test_smtp_options');
    if(!is_array($options)){
    	$options = wcrm_get_sending_receiving_settings();
    }

    //echo print_r_pre($options);

    if($options === false) return false;
    elseif(gArrayItem($options,'sender_email') == '' || gArrayItem($options,'host_out') == '' || gArrayItem($options,'username_out') == '' || gArrayItem($options,'password_out') == '' ){
    	return false;
    }

    
    global $phpmailer;

    // (Re)create it, if it's gone missing.
    if ( ! ( $phpmailer instanceof PHPMailer\PHPMailer\PHPMailer ) ) {
            require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
            require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
            require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
            $phpmailer = new PHPMailer\PHPMailer\PHPMailer( true );

            $phpmailer::$validator = static function ( $email ) {
                    return (bool) is_email( $email );
            };
    }

    // Headers.
    $cc       = array();
    $bcc      = array();
    $reply_to = array();

    if ( empty( $headers ) ) {
            $headers = array();
    } else {
            if ( ! is_array( $headers ) ) {
                    // Explode the headers out, so this function can take
                    // both string headers and an array of headers.
                    $tempheaders = explode( "\n", str_replace( "\r\n", "\n", $headers ) );
            } else {
                    $tempheaders = $headers;
            }
            $headers = array();

            // If it's actually got contents.
            if ( ! empty( $tempheaders ) ) {
                    // Iterate through the raw headers.
                    foreach ( (array) $tempheaders as $header ) {
                            if ( strpos( $header, ':' ) === false ) {
                                    if ( false !== stripos( $header, 'boundary=' ) ) {
                                            $parts    = preg_split( '/boundary=/i', trim( $header ) );
                                            $boundary = trim( str_replace( array( "'", '"' ), '', $parts[1] ) );
                                    }
                                    continue;
                            }
                            // Explode them out.
                            list( $name, $content ) = explode( ':', trim( $header ), 2 );

                            // Cleanup crew.
                            $name    = trim( $name );
                            $content = trim( $content );

                            switch ( strtolower( $name ) ) {
                                    // Mainly for legacy -- process a "From:" header if it's there.
                                    case 'from':
                                            $bracket_pos = strpos( $content, '<' );
                                            if ( false !== $bracket_pos ) {
                                                    // Text before the bracketed email is the "From" name.
                                                    if ( $bracket_pos > 0 ) {
                                                            $from_name = substr( $content, 0, $bracket_pos - 1 );
                                                            $from_name = str_replace( '"', '', $from_name );
                                                            $from_name = trim( $from_name );
                                                    }

                                                    $from_email = substr( $content, $bracket_pos + 1 );
                                                    $from_email = str_replace( '>', '', $from_email );
                                                    $from_email = trim( $from_email );

                                                    // Avoid setting an empty $from_email.
                                            } elseif ( '' !== trim( $content ) ) {
                                                    $from_email = trim( $content );
                                            }
                                            break;
                                    case 'content-type':
                                            if ( strpos( $content, ';' ) !== false ) {
                                                    list( $type, $charset_content ) = explode( ';', $content );
                                                    $content_type                   = trim( $type );
                                                    if ( false !== stripos( $charset_content, 'charset=' ) ) {
                                                            $charset = trim( str_replace( array( 'charset=', '"' ), '', $charset_content ) );
                                                    } elseif ( false !== stripos( $charset_content, 'boundary=' ) ) {
                                                            $boundary = trim( str_replace( array( 'BOUNDARY=', 'boundary=', '"' ), '', $charset_content ) );
                                                            $charset  = '';
                                                    }

                                                    // Avoid setting an empty $content_type.
                                            } elseif ( '' !== trim( $content ) ) {
                                                    $content_type = trim( $content );
                                            }
                                            break;
                                    case 'cc':
                                            $cc = array_merge( (array) $cc, explode( ',', $content ) );
                                            break;
                                    case 'bcc':
                                            $bcc = array_merge( (array) $bcc, explode( ',', $content ) );
                                            break;
                                    case 'reply-to':
                                            $reply_to = array_merge( (array) $reply_to, explode( ',', $content ) );
                                            break;
                                    default:
                                            // Add it to our grand headers array.
                                            $headers[ trim( $name ) ] = trim( $content );
                                            break;
                            }
                    }
            }
    }

    // Empty out the values that may be set.
    $phpmailer->clearAllRecipients();
    $phpmailer->clearAttachments();
    $phpmailer->clearCustomHeaders();
    $phpmailer->clearReplyTos();

    // Set "From" name and email.

    // If we don't have a name from the input headers.
    if ( ! isset( $from_name ) ) {
            $from_name = $options['sender_name'];//'WordPress';
    }

    /*
     * If we don't have an email from the input headers, default to wordpress@$sitename
     * Some hosts will block outgoing mail from this address if it doesn't exist,
     * but there's no easy alternative. Defaulting to admin_email might appear to be
     * another option, but some hosts may refuse to relay mail from an unknown domain.
     * See https://core.trac.wordpress.org/ticket/5007.
     */
    if ( ! isset( $from_email ) ) {
            // Get the site domain and get rid of www.
            $sitename = wp_parse_url( network_home_url(), PHP_URL_HOST );
            if ( 'www.' === substr( $sitename, 0, 4 ) ) {
                    $sitename = substr( $sitename, 4 );
            }

            $from_email = $options['sender_email'];//'wordpress@' . $sitename;
    }


    try {
            $phpmailer->setFrom( $from_email, $from_name, false );
    } catch ( PHPMailer\PHPMailer\Exception $e ) {
            $mail_error_data                             = compact( 'to', 'subject', 'message', 'headers', 'attachments' );
            $mail_error_data['phpmailer_exception_code'] = $e->getCode();

            /** This filter is documented in wp-includes/pluggable.php */
            do_action( 'wp_mail_failed', new WP_Error( 'wp_mail_failed', $e->getMessage(), $mail_error_data ) );

            return false;
    }

    // Set mail's subject and body.
    $phpmailer->Subject = $subject;
    $phpmailer->Body    = $message;

    // Set destination addresses, using appropriate methods for handling addresses.
    $address_headers = compact( 'to', 'cc', 'bcc', 'reply_to' );

    foreach ( $address_headers as $address_header => $addresses ) {
            if ( empty( $addresses ) ) {
                    continue;
            }

            foreach ( (array) $addresses as $address ) {
                    try {
                            // Break $recipient into name and address parts if in the format "Foo <bar@baz.com>".
                            $recipient_name = '';

                            if ( preg_match( '/(.*)<(.+)>/', $address, $matches ) ) {
                                    if ( count( $matches ) == 3 ) {
                                            $recipient_name = $matches[1];
                                            $address        = $matches[2];
                                    }
                            }

                            switch ( $address_header ) {
                                    case 'to':
                                            $phpmailer->addAddress( $address, $recipient_name );
                                            break;
                                    case 'cc':
                                            $phpmailer->addCc( $address, $recipient_name );
                                            break;
                                    case 'bcc':
                                            $phpmailer->addBcc( $address, $recipient_name );
                                            break;
                                    case 'reply_to':
                                            $phpmailer->addReplyTo( $address, $recipient_name );
                                            break;
                            }
                    } catch ( PHPMailer\PHPMailer\Exception $e ) {
                            continue;
                    }
            }
    }

    // Tell PHPMailer to use SMTP
    $phpmailer->isSMTP(); //$phpmailer->isMail();
    // Set the hostname of the mail server
    $phpmailer->Host = $options['host_out'];
    $phpmailer->SMTPAuth = true;
    // SMTP username
    $phpmailer->Username = $options['username_out'];
    // SMTP password
    $phpmailer->Password = $options['password_out'];  
    // Whether to use encryption
    $type_of_encryption = $options['encryption_out'];
    if($type_of_encryption=="none"){
        $type_of_encryption = '';  
    }
    $phpmailer->SMTPSecure = $type_of_encryption;
    // SMTP port
    $phpmailer->Port = $options['port_out'];  

    // Whether to enable TLS encryption automatically if a server supports it
    $phpmailer->SMTPAutoTLS = false;
    //enable debug when sending a test mail
    if(isset($_POST['smtp_mailer_send_test_email'])){
        $phpmailer->SMTPDebug = 4;
        // Ask for HTML-friendly debug output
        $phpmailer->Debugoutput = 'html';
    }

    //disable ssl certificate verification if checked
    if(isset($options['disable_ssl_verification_out']) && !empty($options['disable_ssl_verification_out'])){
        $phpmailer->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
    }
    // Set Content-Type and charset.

    // If we don't have a content-type from the input headers.
    if ( ! isset( $content_type ) ) {
            $content_type = 'text/plain';
    }

    /**
     * Filters the wp_mail() content type.
     *
     * @since 2.3.0
     *
     * @param string $content_type Default wp_mail() content type.
     */
    $content_type = apply_filters( 'wp_mail_content_type', $content_type );

    $phpmailer->ContentType = $content_type;

    // Set whether it's plaintext, depending on $content_type.
    if ( 'text/html' === $content_type ) {
            $phpmailer->isHTML( true );
    }

    // If we don't have a charset from the input headers.
    if ( ! isset( $charset ) ) {
            $charset = get_bloginfo( 'charset' );
    }

    /**
     * Filters the default wp_mail() charset.
     *
     * @since 2.3.0
     *
     * @param string $charset Default email charset.
     */
    $phpmailer->CharSet = apply_filters( 'wp_mail_charset', $charset );

    // Set custom headers.
    if ( ! empty( $headers ) ) {
            foreach ( (array) $headers as $name => $content ) {
                    // Only add custom headers not added automatically by PHPMailer.
                    if ( ! in_array( $name, array( 'MIME-Version', 'X-Mailer' ), true ) ) {
                            try {
                                    $phpmailer->addCustomHeader( sprintf( '%1$s: %2$s', $name, $content ) );
                            } catch ( PHPMailer\PHPMailer\Exception $e ) {
                                    continue;
                            }
                    }
            }

            if ( false !== stripos( $content_type, 'multipart' ) && ! empty( $boundary ) ) {
                    $phpmailer->addCustomHeader( sprintf( 'Content-Type: %s; boundary="%s"', $content_type, $boundary ) );
            }
    }

    if ( isset( $attachments ) && ! empty( $attachments ) ) {
            foreach ( $attachments as $attachment ) {
                    try {
                            $phpmailer->addAttachment( $attachment );
                    } catch ( PHPMailer\PHPMailer\Exception $e ) {
                            continue;
                    }
            }
    }

    /**
     * Fires after PHPMailer is initialized.
     *
     * @since 2.2.0
     *
     * @param PHPMailer $phpmailer The PHPMailer instance (passed by reference).
     */
    do_action_ref_array( 'phpmailer_init', array( &$phpmailer ) );

    // Send!
    try {
            $return =  $phpmailer->send();
		    return $return;
    } catch ( PHPMailer\PHPMailer\Exception $e ) {

            $mail_error_data                             = compact( 'to', 'subject', 'message', 'headers', 'attachments' );
            $mail_error_data['phpmailer_exception_code'] = $e->getCode();

            /**
             * Fires after a PHPMailer\PHPMailer\Exception is caught.
             *
             * @since 4.4.0
             *
             * @param WP_Error $error A WP_Error object with the PHPMailer\PHPMailer\Exception message, and an array
             *                        containing the mail recipient, subject, message, headers, and attachments.
             */
            do_action( 'wp_mail_failed', new WP_Error( 'wp_mail_failed', $e->getMessage(), $mail_error_data ) );

            return false;
    }
}




function wcrm_get_order_number($order = []){

	$date = strtotime(gArrayItem($order,'post_date'));
	return date("Ym",strtotime($date)).gArrayItem($order,'ID');

}

function wrcm_get_app_admin_name(){
	return 'Wiise CRM Admin';
}

function wcrm_clean_phone_number($phone){
    if(strpos($phone,'(') !== false && strpos($phone,')') !== false){
        $phone = '+1'.preg_replace('/[^0-9]/', '',$phone); 
    }else{
        $phone = str_replace("(","",$phone); 
        $phone = str_replace(")","",$phone); 
        $phone = str_replace(" ","",$phone); 
        $phone = str_replace("-","",$phone); 
    }
    
    return $phone;
}


function wcrm_show_page_title_bar($data = []) {

	$back_link = gArrayItem($data,'back_link');
	$back_txt = gArrayItem($data,'back_txt');
	$add_link = gArrayItem($data,'add_link');
	$add_txt = gArrayItem($data,'add_txt');
	$add_attr = gArrayItem($data,'add_attr');
	?>
	<div class="row">
	    <div class="col-md-9">
	        <h2 class="mb-4"><?php echo gArrayItem($data,'pg_title') ?></h2>
	    </div>
	    <div class="col-md-3 text-right">
	        <?php if( $back_link != '' && $back_txt != ''){ ?>
	            <a href="<?php echo $back_link ?>" class="btn btn-sm btn-secondary mb-2"><?php echo $back_txt ?></a>
	        <?php } ?>
	        <?php if( $add_link != '' && $add_txt != ''){ ?>
	            <a href="<?php echo $add_link ?>" class="btn btn-primary btn-sm mb-2" <?php echo $add_attr ?> ><?php echo $add_txt ?></a>
	        <?php } ?>
	    </div>
	</div>
	<?php 
}

if(!function_exists('wcrm_count_users_by_meta_value')){
	function wcrm_count_users_by_meta_value($meta_key, $meta_value) {
		//echo $meta_key.'-'.$meta_value;
       $user_query = new WP_User_Query([
            'meta_query' => [
                [
                    'key'     => $meta_key,
                    'value'   => $meta_value,
                    'compare' => '=', // exact match
                ]
            ],
            'number' => -1,
            'fields' => 'ID',
        ]);
	    // Get the total count of users found
	    return $user_query->get_total();
	}
}

if(!function_exists('wcrm_jsonEncode')){
	function wcrm_jsonEncode($data){
		return json_encode($data,JSON_UNESCAPED_UNICODE);
	}
}

if(!function_exists('wcrm_get_email_template_types')){
	function wcrm_get_email_template_types(){

		$templates = array();

		array_push($templates, array('code' => 'customer_registration', 'name' => 'Customer Registration'));
		array_push($templates, array('code' => 'customer_task_received', 'name' => 'Task: Received'));
		array_push($templates, array('code' => 'customer_task_added', 'name' => 'Task: Added'));
		array_push($templates, array('code' => 'customer_task_admin_commented', 'name' => 'Task: Admin Comment'));
		array_push($templates, array('code' => 'customer_task_inspection_date_suggested', 'name' => 'Task: Inspection Date Suggested'));
		array_push($templates, array('code' => 'customer_task_inspection_date_added', 'name' => 'Task: Inspection Date Added'));
		array_push($templates, array('code' => 'customer_task_inspection_date_updated', 'name' => 'Task: Inspection Date Updated'));
		array_push($templates, array('code' => 'customer_task_inspection_completed', 'name' => 'Task: Inspection Completed'));
		array_push($templates, array('code' => 'customer_task_inspection_date_deleted', 'name' => 'Task: Inspection Date Deleted'));
		array_push($templates, array('code' => 'customer_task_products_requested', 'name' => 'Task: Products Requested'));
		array_push($templates, array('code' => 'customer_task_products_added', 'name' => 'Task: Products Added'));
		array_push($templates, array('code' => 'customer_task_order_created', 'name' => 'Task: Order Created'));
		array_push($templates, array('code' => 'customer_task_completed', 'name' => 'Task: Task Completed'));

		array_push($templates, array('code' => 'admin_account_created', 'name' => 'Admin Account Created'));
		array_push($templates, array('code' => 'admin_content_added', 'name' => 'Admin Content Added'));
		array_push($templates, array('code' => 'admin_forgot_password', 'name' => 'Admin Forgot Password'));
		array_push($templates, array('code' => 'admin_password_updated', 'name' => 'Admin Password Updated'));
		array_push($templates, array('code' => 'admin_task_received', 'name' => 'Task: New'));
		array_push($templates, array('code' => 'admin_task_customer_replied', 'name' => 'Task: Customer Replied'));
		array_push($templates, array('code' => 'admin_new_task_assigned', 'name' => 'Task: New Task Assigned'));
		array_push($templates, array('code' => 'admin_task_details_updated', 'name' => 'Task: Details Updated'));
		array_push($templates, array('code' => 'admin_task_inspection_date_replied', 'name' => 'Task: Suggested Inspection Date Replied'));
		array_push($templates, array('code' => 'admin_task_product_requested_replied', 'name' => 'Task: Products Requested Replied'));

		return $templates;
	}
}

if(!function_exists('wcrm_get_default_status_colors')){
	function wcrm_get_default_status_colors(){
		global $wcrm_configs;

		$task_status = gArrayItem($wcrm_configs,'task_status');
		$events_status 	= gArrayItem($wcrm_configs,'events_status');
		$status = [];
		array_unshift($task_status,'new');

		foreach($task_status as $ss){
			array_push($status,['status' => $ss, 'bgcolor' => '#FD780E', 'txtcolor' => '#fff']);
		}
		foreach($events_status as $es){
			$found = false;
			foreach($status as $s){
				if($s['status'] == $es) $found = true;
			}

			if(!$found) array_push($status,['status' => $es, 'bgcolor' => '#FD780E', 'txtcolor' => '#fff']);
		}
		
		array_push($status,['status' => 'in-active', 'bgcolor' => '#ff0000', 'txtcolor' => '#fff']);

		return $status;
	}
}

if(!function_exists('wcrm_get_default_theme_colors')){
	function wcrm_get_default_theme_colors($force_default = 0){
		global $wcrm_configs;

		$theme_colors 	= [];
		$theme_colors['header_bg_color'] 					= '#DCEBF7';
		$theme_colors['headline_text_color'] 				= '#027bff';
		$theme_colors['body_bg_color']	 					= '#fff';
		$theme_colors['body_text_color'] 					= '#000';
		$theme_colors['body_link_color'] 					= '#000';
		$theme_colors['body_link_hover_color'] 				= '#000';
		$theme_colors['sidebar_bg'] 						= '#142D46';
		$theme_colors['sidebar_link_colors'] 				= '#fff';
		$theme_colors['sidebar_submenu_bg_color'] 			= '#2F5173';
		$theme_colors['sidebar_text_color'] 				= '#fff';
		$theme_colors['boxes_border_color']					= '#C8CFD4';
		$theme_colors['boxes_head_bg_color']				= '#e2f2fe';
 		$theme_colors['table_head_bg_color']				= '#e2f2fe';
		$theme_colors['table_head_text_color']				= '#142d46';
		$theme_colors['primary_button_bg_color']			= '#FD780E';
		$theme_colors['primary_button_text_color']			= '#fff';
		$theme_colors['secondary_button_bg_color']			= '#027bff';
		$theme_colors['secondary_button_text_color']		= '#Fff';
		$theme_colors['primary_button_hover_bg_color']		= '#0E5BA0';
		$theme_colors['primary_button_hover_text_color']	= '#fff';
		$theme_colors['secondary_button_hover_bg_color']	= '#027bff';
		$theme_colors['secondary_button_hover_text_color']	= '#Fff';
		$theme_colors['calendar_head_bg_color']				= '#E2F2FE';
		$theme_colors['calendar_head_text_color']			= '#000';
		$theme_colors['calendar_border_color']				= '#ddd';
		$theme_colors['calendar_active_color']				= '#027BFF';
		$theme_colors['calendar_inactive_cell_bg_color']	= '#ededed';
		$theme_colors['calendar_cell_bg_color']				= '#Fff';
		$theme_colors['calendar_cell_hover_bg_color']		= '#E3F2FF';
		return $theme_colors;
	}
}
if(!function_exists('wcrm_get_theme_classes')){
	function wcrm_get_theme_classes($force_default = 0){
		$theme_classes = [	'body_text_color',
							'body_bg_color',
							'body_link_color',
							'body_hover_text_color',
							'body_link_hover_color',
							'header_bg_color',
							'headline_text_color',
							'boxes_border_color',
							'boxes_head_bg_color',
							'table_head_bg_color',
							'table_head_text_color',
							'table_row_text_color',
							'table_row_bg_color',
							'table_row_link_text_color',
							'table_row_hover_text_color',
							'table_row_hover_bg_color',
							'table_row_link_hover_text_color',
							'primary_button_bg_color',
							'primary_button_text_color',
							'secondary_button_bg_color',
							'secondary_button_text_color',
							'primary_button_hover_bg_color',
							'primary_button_hover_text_color',
							'secondary_button_hover_bg_color',
							'secondary_button_hover_text_color',
							'calendar_head_bg_color',
							'calendar_head_text_color',
							'calendar_border_color',
							'calendar_active_color',
							'calendar_cell_bg_color',
							'calendar_inactive_cell_bg_color',
							'calendar_cell_hover_bg_color',
							'sidebar_bg',
							'sidebar_link_colors',
							'sidebar_text_color',
							'sidebar_submenu_bg_color'];
		return $theme_classes;
	}
}

if(!function_exists('wcrm_get_theme_colors')){
	function wcrm_get_theme_colors($get_default = 0){
		$theme_colors = json_decode(get_option('wcrm_theme_colors'),true);
		if(!is_array($theme_colors)) $theme_colors= [] ;

		if($get_default){
			$default_theme_colors= wcrm_get_default_theme_colors();
			$theme_classes = wcrm_get_theme_classes();
			foreach($theme_classes as $class){
				if(gArrayItem($theme_colors,$class) == '') $theme_colors[$class] = gArrayItem($default_theme_colors,$class);
			}
		} 
		return $theme_colors;
	}
}


if(!function_exists('wcrm_generate_custom_page')){
	function wcrm_generate_custom_page($code = ''){
		$page = get_page_by_path($code);

		if(!$page){

			if($page_title == '') $page_title = "Wiise CRM: ".ucwords(str_replace("-"," ",$code));


		    $admins = get_users(array(
		        'role'       => 'administrator',
		        'orderby'    => 'ID',
		        'order'      => 'ASC',
		        'number'     => 1, // Only get the first one
		        'fields'     => 'ID', // Only get the ID field
		    ));

		    // Check if we found an admin user
		    if (!empty($admins)) {
		        $author_id = $admins[0]; // Return the first admin's ID
		    }else{
		    	$author_id = 1;
		    }


	        $new_page = array(
	            'post_title'   => $page_title,      // The page title
	            'post_content' => '[wcrm_page page="'.$code.'"]', // The page content
	            'post_status'  => 'publish',                // Publish the page
	            'post_author'  => $author_id,                        // The author ID (default is admin, ID = 1)
	            'post_type'    => 'page',                   // The post type (page)
	            'post_name'    => $code,       // The page slug (optional, will be generated from title if omitted)
	            'post_meta'    => '',                       // Add post meta if needed (optional)
	        );

	        // Insert the page into the database
	        $page_id = wp_insert_post($new_page);

	        $page = get_page_by_path($code);
		}
	
		return $page;

	}

}



if(!function_exists('wcrm_get_curl_data')){

function wcrm_get_curl_data($url,$fields = array()) {

	if(count($fields) > 0){
	
		$postArgs = array('data' => htmlentities(serialize($fields)));
		
		$ch = curl_init();  
		curl_setopt($ch, CURLOPT_URL, $url); 
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);  	
		curl_setopt($ch, CURLOPT_POST, 1);  
		curl_setopt($ch, CURLOPT_POSTFIELDS, $postArgs);  	
		
		$result = curl_exec($ch);  
		curl_close($ch);
			
		return $result;
	
	}else{

		$ch = curl_init();
		$timeout = 5;
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
		$data = curl_exec($ch);
		curl_close($ch);
		return $data;

	}


}

}



function wcrm_custom_page( $atts ) {

	$page = gArrayItem($atts,'page');

	$page_content 	= "";
	if($page != ''){
		$file = WCRM_PLUGIN_PATH.'frontend/templates/'.$page.'.php';

		if(file_exists($file)){
			ob_start();
			include($file);
			$page_content = ob_get_clean();
		}
	}

	return $page_content;
}



if(!function_exists('wcrm_file_upload')){
	function wcrm_file_upload($var, $location, $rename = true){
		 $tempname = $_FILES[$var]['tmp_name'];
	 	 if(isset($filename)) {   $uploadpath = $location.$filename; } else {
	         $uploadpath = $location.$_FILES[$var]['name'];
	 	 }
	
		 if(is_uploaded_file($_FILES[$var]['tmp_name'])) { 
	          while(move_uploaded_file($tempname, $uploadpath)) { }
		  }
	 
		 $tmp = rand(1,9999999);
		 $extn=$_FILES[$var]['name']; $extn= strtolower(substr($extn,strlen($extn)-4)); $newFilename= $tmp . $extn; 
		
		 if($rename == true){
			 while (file_exists($newFilename)): 
				 if (file_exists($newFilename)) {
					  unset($newFilename);  $tmp = rand(1,9999999);   $extn=$_FILES[$var]['name'];
					  $extn= strtolower(substr($extn,strlen($extn)-4)); $newFilename=$tmp . $extn;                        
				 }
			 endwhile;
		}
	
	     chdir($location);  
	     if(@file_get_contents($_FILES[$var]['name'])){
		     if($rename == true){
			 	 rename($_FILES[$var]['name'] , $newFilename); 
			     chmod($newFilename, 0755); 
				 return $newFilename;
			 }else{
			 	chmod($_FILES[$var]['name'], 0755);
				return $_FILES[$var]['name'];
			 }
	     } 
	     return '';
	}
}

if(!function_exists('wcrm_get_prod_post_type')){
	function wcrm_get_prod_post_type(){
		$general_settings = json_decode(get_option('wcrm-general_settings'),true);
		if(!is_array($general_settings)) $general_settings = [];
		
		$product_source = gArrayItem($general_settings,'product_source');
		if($product_source == 'other'){
			$product_source = gArrayItem($general_settings,'product_source_other');
		}		

		if($product_source == '') $product_source = 'wcrm_product';

		return $product_source;
	}
}


if(!function_exists('wcrm_clean_text_for_teaser')){
	function wcrm_clean_text_for_teaser($text = '', $length = 60){
	    $cleanText = strip_tags($text);

	    // Remove line breaks and extra spaces
	    $cleanText = preg_replace('/\s+/', ' ', $cleanText);

	    // Trim to desired length and add ellipsis if needed
	    if (strlen($cleanText) > $length) {
	        return substr($cleanText, 0, $length) . '...';
	    }

	    return $cleanText;	
	}
}



if(!function_exists('wcrmRemovefirstAndLastBr')){
function wcrmRemovefirstAndLastBr($string) {
    // Remove the first <br>
    $string = preg_replace('/^<br\s*\/?>/i', '', $string, 1);

    // Remove the last <br>
    $string = preg_replace('/<br\s*\/?>\s*$/i', '', $string, 1);

    return $string;
}
}


function wcrm_get_company($company_id){
	$company_class = new wcrmCompanies;
	return $company_class->get_company($company_id);
}

function wcrm_get_user($user_id){
	$users_class = new wcrmUsers;
	return $users_class->get_user($user_id);
}


if(!function_exists('splitFullName')){
	function splitFullName($fullName) {
	    // Trim extra whitespace and normalize spaces
	    $fullName = trim(preg_replace('/\s+/', ' ', $fullName));

	    // Split the name into parts
	    $parts = explode(' ', $fullName);

	    if (count($parts) < 2) {
	        // If there's only one name, treat it as the first name
	        return [
	            'first_name' => $parts[0],
	            'last_name' => ''
	        ];
	    }

	    // Last element is last name, the rest are first name(s)
	    $lastName = array_pop($parts);
	    $firstName = implode(' ', $parts);

	    return [
	        'first_name' => $firstName,
	        'last_name' => $lastName
	    ];
	}
}

function wcrm_normalize_email_subject($subject) {
	$subject = strtolower($subject);

	// Remove common reply/forward prefixes (multi-language)
	$subject = preg_replace('/^(re|fw|fwd|sv|aw)\s*:\s*/i', '', $subject);

	// Remove punctuation
	$subject = preg_replace('/[^\p{L}\p{N}\s]/u', '', $subject);

	// Collapse whitespace
	$subject = preg_replace('/\s+/', ' ', $subject);

	return trim($subject);
}
function wcrm_subject_tokens($subject) {
	$stop_words = [
		'the','a','an','and','or','is','are','was','were',
		'to','for','of','on','in','with','not',
		'invitation','regarding','about','re'
	];

	// normalize
	$subject = strtolower($subject);
	$subject = preg_replace("/'s\b/", '', $subject); // remove possessive
	$subject = preg_replace('/[^a-z0-9\s]/', '', $subject);
	$subject = preg_replace('/\s+/', ' ', $subject);

	$words = explode(' ', trim($subject));
	$tokens = [];

	foreach ($words as $word) {
		if (strlen($word) >= 3 && !in_array($word, $stop_words, true)) {
			$tokens[] = $word;
		}
	}

	return array_values(array_unique($tokens));
}

function wcrm_subject_similarity_score($subject1, $subject2) {
	$s1 = wcrm_normalize_email_subject($subject1);
	$s2 = wcrm_normalize_email_subject ($subject2);

	// Levenshtein similarity
	$lev = levenshtein($s1, $s2);
	$max_len = max(strlen($s1), strlen($s2));
	$lev_score = $max_len > 0 ? (1 - ($lev / $max_len)) * 100 : 0;

	// Token overlap
	$t1 = wcrm_subject_tokens($s1);
	$t2 = wcrm_subject_tokens($s2);

	$overlap = count(array_intersect($t1, $t2));
	$token_score = max(count($t1), count($t2)) > 0
		? ($overlap / max(count($t1), count($t2))) * 100
		: 0;

	// Weighted average
	return round(($lev_score * 0.6) + ($token_score * 0.4));
}


if(!function_exists('wcrm_generate_short_url')){
	function wcrm_generate_short_url($url = ''){
		global $wpdb;

		$url = strtolower($url);
		$r = $wpdb->get_row("SELECT * FROM wcrm_redirects WHERE url = '".$url."' ",ARRAY_A);
		if(gArrayItem($r,'ID') > 0){
			$code = gArrayItem($r,'code');
		}else{
		    $characters = 'abcdefghijklmnopqrstuvwxyz0123456789';

		    $ctr = 0;
		    do{
			    $code = '';
			    for ($i = 0; $i < 10; $i++) {
			        $code .= $characters[random_int(0, strlen($characters) - 1)];
			    }			
				$r = $wpdb->get_row("SELECT * FROM wcrm_redirects WHERE code = '".$code."' ",ARRAY_A);

				$ctr++;
				if($ctr == 5000) break;
			}while(gArrayItem($r,'ID') > 0);

			$wpdb->insert('wcrm_redirects',['code' => $code, 'url' => $url, 'dateadded' => date("Y-m-d H:i:s"), 'num_visits' => 0]);
		}



		return get_bloginfo('url').'?wcrm-r='.$code;

	}
}


function renderPagination($totalItems, $itemsPerPage = 10, $currentPage = 1, $paramName = 'page', $maxLinks = 15) {
	$totalPages = ceil(intval($totalItems) / intval($itemsPerPage));

	if ($totalPages <= 1) return '';

	// Get base URL
	$scheme   = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
	$host     = $_SERVER['HTTP_HOST'];
	$path     = $_SERVER['REQUEST_URI'];

	$parsedUrl = parse_url($scheme . "://" . $host . $path);
	$basePath  = $parsedUrl['scheme'] . "://" . $parsedUrl['host'] . ($parsedUrl['path'] ?? '');

	// Query params
	$query = [];
	if (!empty($parsedUrl['query'])) {
		parse_str($parsedUrl['query'], $query);
	}
	unset($query[$paramName]);

	// Build link
	$buildLink = function($page) use ($query, $paramName, $basePath) {
		$params = array_merge($query, [$paramName => $page]);
		return $basePath . '?' . http_build_query($params);
	};

	// Fix invalid page
	if ($currentPage < 1) $currentPage = 1;
	if ($currentPage > $totalPages) $currentPage = $totalPages;

	$html = '<ul class="pagination">';

	// Prev
	if ($currentPage > 1) {
		$html .= '<li><a href="' . $buildLink($currentPage - 1) . '">&laquo;</a></li>';
	} else {
		$html .= '<li class="disabled"><span>&laquo;</span></li>';
	}

	// Determine range
	$half = floor($maxLinks / 2);
	$start = max(1, $currentPage - $half);
	$end = min($totalPages, $start + $maxLinks - 1);

	if ($end - $start + 1 < $maxLinks) {
		$start = max(1, $end - $maxLinks + 1);
	}

	// First + ellipsis
	if ($start > 1) {
		$html .= '<li><a href="' . $buildLink(1) . '">1</a></li>';
		if ($start > 2) {
			$html .= '<li class="ellipsis"><span>...</span></li>';
		}
	}

	// Page numbers
	for ($i = $start; $i <= $end; $i++) {
		if ($i == $currentPage) {
			$html .= '<li class="active"><span>' . $i . '</span></li>';
		} else {
			$html .= '<li><a href="' . $buildLink($i) . '">' . $i . '</a></li>';
		}
	}

	// Last + ellipsis
	if ($end < $totalPages) {
		if ($end < $totalPages - 1) {
			$html .= '<li class="ellipsis"><span>...</span></li>';
		}
		$html .= '<li><a href="' . $buildLink($totalPages) . '">' . $totalPages . '</a></li>';
	}

	// Next
	if ($currentPage < $totalPages) {
		$html .= '<li><a href="' . $buildLink($currentPage + 1) . '">&raquo;</a></li>';
	} else {
		$html .= '<li class="disabled"><span>&raquo;</span></li>';
	}

	$html .= '</ul>';
	return $html;
}

function wcrm_check_page_access($logged_user_level, $allowed_access = []){
	if(!in_array($logged_user_level,$allowed_access,true)){
		echo '<div class="alert alert-danger">You don\'t have access to this page</div>';
		exit;
	}
}

function wcrm_get_login_page_default_bgs(){
	$bgs['autumn']['morning'] 	= wcrm_plugins_url().'admin/images/autumn_morning_1_bg.jpg';
	$bgs['autumn']['afternoon'] = wcrm_plugins_url().'admin/images/autumn_morning_1_bg.jpg';
	$bgs['autumn']['evening'] 	= wcrm_plugins_url().'admin/images/winter_evening_1_bg.jpg';
	$bgs['summer']['morning'] 	= wcrm_plugins_url().'admin/images/summer_morning_1_bg.jpg';
	$bgs['summer']['afternoon'] = wcrm_plugins_url().'admin/images/summer_evening_1_bg.jpg';
	$bgs['summer']['evening'] 	= wcrm_plugins_url().'admin/images/summer_evening_1_bg.jpg';
	$bgs['winter']['morning'] 	= wcrm_plugins_url().'admin/images/winter_morning_1_bg.jpg';
	$bgs['winter']['afternoon'] = wcrm_plugins_url().'admin/images/winter_evening_1_bg.jpg';
	$bgs['winter']['evening'] 	= wcrm_plugins_url().'admin/images/winter_evening_1_bg.jpg';
	$bgs['spring']['morning'] 	= wcrm_plugins_url().'admin/images/spring_morning_1_bg.jpg';
	$bgs['spring']['afternoon'] = wcrm_plugins_url().'admin/images/spring_evening_1_bg.jpg';	
	$bgs['spring']['evening'] 	= wcrm_plugins_url().'admin/images/spring_evening_1_bg.jpg';
	return $bgs;
}
function wcrm_get_login_page_default_login_imgs(){
	$login_imgs['autumn']['morning'] 	= wcrm_plugins_url().'admin/images/autumn_morning_1_login.jpg';
	$login_imgs['autumn']['afternoon'] = wcrm_plugins_url().'admin/images/autumn_morning_1_login.jpg';
	$login_imgs['autumn']['evening'] 	= wcrm_plugins_url().'admin/images/winter_evening_1_login.jpg';
	$login_imgs['summer']['morning'] 	= wcrm_plugins_url().'admin/images/summer_morning_1_login.jpg';
	$login_imgs['summer']['afternoon'] = wcrm_plugins_url().'admin/images/summer_evening_1_login.jpg';
	$login_imgs['summer']['evening'] 	= wcrm_plugins_url().'admin/images/summer_evening_1_login.jpg';
	$login_imgs['winter']['morning'] 	= wcrm_plugins_url().'admin/images/winter_morning_1_login.jpg';
	$login_imgs['winter']['afternoon'] = wcrm_plugins_url().'admin/images/winter_evening_1_login.jpg';
	$login_imgs['winter']['evening'] 	= wcrm_plugins_url().'admin/images/winter_evening_1_login.jpg';
	$login_imgs['spring']['morning'] 	= wcrm_plugins_url().'admin/images/spring_morning_1_login.jpg';
	$login_imgs['spring']['afternoon'] = wcrm_plugins_url().'admin/images/spring_evening_1_login.jpg';	
	$login_imgs['spring']['evening'] 	= wcrm_plugins_url().'admin/images/spring_evening_1_login.jpg';
	return $login_imgs;
}
function wcrm_get_login_page_default_quotes(){
	$quotes['autumn']['morning'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['autumn']['afternoon'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['autumn']['evening'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['summer']['morning'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['summer']['afternoon'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['summer']['evening'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['winter']['morning'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['winter']['afternoon'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['winter']['evening'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['spring']['morning'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	$quotes['spring']['afternoon'] 		= 'Lorem ipsum dolor sit amet, consectetu';	
	$quotes['spring']['evening'] 		= 'Lorem ipsum dolor sit amet, consectetu';
	return $quotes;
}



function wcrm_upload_to_wp_media_library($file) {
	// Load WP functions if needed
	if (!function_exists('wp_handle_upload')) {
		require_once(ABSPATH . 'wp-admin/includes/file.php');
	}
	if (!function_exists('wp_generate_attachment_metadata')) {
		require_once(ABSPATH . 'wp-admin/includes/image.php');
	}
	if (!function_exists('media_handle_sideload')) {
		require_once(ABSPATH . 'wp-admin/includes/media.php');
	}

	// Detect if this is MULTIPLE upload (arrays)
	$is_multiple = is_array($file['name']);

	$results = [];

	if ($is_multiple) {
		// Multiple files
		$file_count = count($file['name']);

		for ($i = 0; $i < $file_count; $i++) {

			if (empty($file['tmp_name'][$i])) {
				continue;
			}

			// Build file array for WP
			$single_file = [
				'name'     => $file['name'][$i],
				'type'     => $file['type'][$i],
				'tmp_name' => $file['tmp_name'][$i],
				'error'    => $file['error'][$i],
				'size'     => $file['size'][$i],
			];

			$results[] = wcrm_process_single_file($single_file);
		}

		return $results;

	} else {
		// Single file
		return wcrm_process_single_file($file);
	}
}
function wcrm_process_single_file($file) {

	if (gArrayItem($file,'tmp_name') == ''){
		return ['error' => 'No file uploaded or temporary file missing.'];
	}elseif(!file_exists(gArrayItem($file,'tmp_name'))){
		return ['error' => 'No file uploaded or temporary file missing.'];
	}

	// Upload file
	$uploaded = wp_handle_upload($file, ['test_form' => false]);

	if (isset($uploaded['error'])) {
		return ['error' => $uploaded['error']];
	}

	$filetype = wp_check_filetype($uploaded['file'], null);

	$attachment = [
		'post_mime_type' => $filetype['type'],
		'post_title'     => sanitize_file_name($file['name']),
		'post_content'   => '',
		'post_status'    => 'inherit'
	];

	// Add to Media Library
	$attach_id = wp_insert_attachment($attachment, $uploaded['file']);
	if (is_wp_error($attach_id)) {
		return ['error' => 'Failed to create attachment.'];
	}

	$attach_data = wp_generate_attachment_metadata($attach_id, $uploaded['file']);
	wp_update_attachment_metadata($attach_id, $attach_data);

	$url = wp_get_attachment_url($attach_id);

	return [
		'id'  => $attach_id,
		'url' => $url
	];
}

function get_user_id_by_meta($meta_key = '',$meta_value = ''){

	$args = array(
	    'meta_key'   => $meta_key,
	    'meta_value' => $meta_value,
	    'number'     => 1, 
	    'fields'     => 'ID', 
	);

	$users = get_users( $args );

	if ( ! empty( $users ) ) {
	    $user_id = $users[0]; 
	    return $user_id;
	} else {
	    return null;
	}	
}

function wcrm_in_array($val ,$arr = [],$strict = false){
	if(is_array($arr)){
		foreach($arr as $a){
			if($a == $val) return true;
		}
	}
	return false;
}

function wcrm_get_company_types($filter = array()){
	global $wpdb;

	$where = " post_type = 'company-type' ";
	foreach($filter as $index => $value){
		if($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
			$where .= " AND ".$index." = '".$value."' ";	
		}
		
	}
	
	$num_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM ".$wpdb->posts." WHERE ".$where." ",ARRAY_A),"num_rows");


	$company_types = [];
	if($num_rows > 0){

		$per_page 	= gArrayItem($filter,'per_page') > 0 ? gArrayItem($filter,'per_page') : 20;
		$pgnum 		= gArrayItem($filter,'pgnum') > 0 ? gArrayItem($filter,'pgnum') : 1;
		$offset = ($pgnum - 1) * $per_page;


		$company_types = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE ".$where." ORDER BY post_modified DESC LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		for($i = 0; $i < count($company_types); $i++){
			$company_types[$i]['post_title'] = stripslashes($company_types[$i]['post_title']);
		}
	}


	return ['company_types' => $company_types, 'num_rows' => $num_rows];
}

function get_wcrm_admins(){
	$admin_filter = ['per_page' => 50,'wcrm_user_level' => ['admin','manager','premium','developer']];

	global $logged_user_id, $wcrm_logged_user, $wcrm_logged_user_role, $wcrm_admins;

	if ($wcrm_logged_user_role != 'superadmin' && $wcrm_logged_user_role != 'admin' && $wcrm_logged_user_role != 'developer') {
	    $company_id = get_user_meta(get_current_user_id(),'company_id',true);
	    if($company_id > 0){
	        $admin_filter['company_id'] = $company_id;
	    }
	}

	$users_class 	= new wcrmUsers;

	$data           = $users_class->get_users($admin_filter);
	$wcrm_admins      = gArrayItem($data,'users');
	return $wcrm_admins;
}