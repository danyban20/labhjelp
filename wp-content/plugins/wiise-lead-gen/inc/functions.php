<?php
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

if(!function_exists('gUserSession')){
	function getUserSession($index = ''){
		return gArrayItem($_SESSION,$index);	
	}
}


if(!function_exists('get_curl_request')){
	function get_curl_request($url){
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




if(!function_exists('print_r_pre')){
    function print_r_pre($data){
        return '<pre>'.print_r($data,true).'</pre>';
    }
}

if(!function_exists('get_signup_data')){
    function get_signup_data(){
        $signup_data = gArrayItem($_SESSION,'signup_data');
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
if(!function_exists('get_user_session')){
	function get_user_session($index = ''){
		return gArrayItem($_SESSION,$index);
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
	    $_SESSION['SuccessMsg'] = $msg;
	}
}

if(!function_exists('showSuccessMsg')){
	function showSuccessMsg(){
	    if(gArrayItem($_SESSION,'SuccessMsg') != ''){
	        echo '<div class="alert alert-success mt-2 mb-2">'.$_SESSION['SuccessMsg'].'</div>';
	        $_SESSION['SuccessMsg'] = '';
	    }
	}
}

if(!function_exists('setErrorMsg')){
	function setErrorMsg($msg = ''){
	    $_SESSION['ErrorMsg'] = $msg;
	}
}

if(!function_exists('showErrorMsg')){
	function showErrorMsg(){
	    if(gArrayItem($_SESSION,'ErrorMsg') != ''){
	        echo '<div class="alert alert-danger mt-2 mb-2">'.$_SESSION['ErrorMsg'].'</div>';
	        $_SESSION['ErrorMsg'] = '';
	    }
	}
}

if(!function_exists('showAlertMessages')){
	function showAlertMessages(){
		showSuccessMsg();
		showErrorMsg();
	}
}

if(!function_exists('get_ip_address')){
function get_ip_address() {
    $ipaddress = '';
    if (gArrayItem($_SERVER,'HTTP_CLIENT_IP'))
        $ipaddress = gArrayItem($_SERVER,'HTTP_CLIENT_IP');
    else if(gArrayItem($_SERVER,'HTTP_X_FORWARDED_FOR'))
        $ipaddress = gArrayItem($_SERVER,'HTTP_X_FORWARDED_FOR');
    else if(gArrayItem($_SERVER,'HTTP_X_FORWARDED'))
        $ipaddress = gArrayItem($_SERVER,'HTTP_X_FORWARDED');
    else if(gArrayItem($_SERVER,'HTTP_FORWARDED_FOR'))
        $ipaddress = gArrayItem($_SERVER,'HTTP_FORWARDED_FOR');
    else if(gArrayItem($_SERVER,'HTTP_FORWARDED'))
        $ipaddress = gArrayItem($_SERVER,'HTTP_FORWARDED');
    else if(gArrayItem($_SERVER,'REMOTE_ADDR'))
        $ipaddress = gArrayItem($_SERVER,'REMOTE_ADDR');
    else
        $ipaddress = 'UNKNOWN';
 
    return $ipaddress;
}

}


function wlg_init_configs(){
	global $wlg_configs;

	$wlg_configs = [];
	
}

function wlg_get_config($item = ''){
	global $wlg_configs;

	return gArrayItem($wlg_configs,$item);
}

function wlg_plugins_url(){
	return plugins_url().'/wiise-lead-gen/';
}

function wlg_admin_url($append = ''){
	return get_bloginfo('url').'/vv-admin/'.$append;
}

function wlg_set_user_session($index, $value){
	$_SESSION[$index] = $value;
}

function wlg_get_user_session($index = ''){
	return gArrayItem($_SESSION,$index);
}


function get_service_request_num($serviceRequest){

	$number = gArrayItem($serviceRequest,'ID');
	if($number > 0){
		$length 				= 5;
		$string 				= substr(str_repeat(0, $length).$number, - $length);
		return 'S-'.date("ym",gArrayItem($serviceRequest,'dateadded')).$string;
	}else{
		return '';
	}
}

function get_service_request_info_html($serviceRequest	 = array()){
	$service_type 	= gArrayItem($serviceRequest,'service_type');
	$service_data   = gArrayItem($serviceRequest,'service_data');
	if(!is_array($service_data)) $service_data = array();

	ob_start();	
	?>
	<table>
		<tr><td valign="top" style="width:150px">Type</td><td valign="top"> <?php echo $service_type ?></td></tr>
		<?php 

		if($service_type == 'Service/vedlikehold'){
			$sub_service_type 	= gArrayItem($service_data,'sub_service_type');
			if(!is_array($sub_service_type)) $sub_service_type = array();
			?>
			<tr><td valign="top">Oppgave</td><td valign="top"> <?php echo implode("<br>",$sub_service_type) ?></td></tr>
			<tr><td valign="top">Produsent/modell</td><td valign="top"> <?php echo gArrayItem($service_data,'manufacturer_model') ?></td></tr>
			<tr><td valign="top">Inntast serienummer</td><td valign="top"> <?php echo gArrayItem($service_data,'serial_number') ?></td></tr>
			<tr><td valign="top">Serviceavtale</td><td valign="top"> <?php echo gArrayItem($service_data,'have_service_agreement') ?></td></tr>
			<tr><td valign="top">Kommentar</td><td valign="top"> <?php echo nl2br(gArrayItem($service_data,'descproblem')) ?></td></tr>
			<tr>
				<td valign="top">Foretrukne dato</td>
				<td valign="top"> 
					<?php 
					$date =  date("d-m-Y",gArrayItem($serviceRequest,'service_date'));

					if($date == '01-01-1970' || $date == ''){
						echo 'Ikke angitt';
					}else{
						echo $date;
					}
					?>
					
				</td>
			</tr>
			<?php 
		}elseif($service_type == 'Installasjon/kalibrering'){
			$sub_service_type 	= json_decode(gArrayItem($service_data,'sub_service_type'),true);
			if(!is_array($sub_service_type)) $sub_service_type = array();
			?>
			<tr><td valign="top">Oppgave</td><td valign="top"> <?php echo implode("<br>",$sub_service_type) ?></td></tr>
			<tr><td valign="top">Produsent/modell</td><td valign="top"> <?php echo gArrayItem($service_data,'manufacturer_model') ?></td></tr>
			<tr><td valign="top">Inntast serienummer</td><td valign="top"> <?php echo gArrayItem($service_data,'serial_number') ?></td></tr>
			<tr><td valign="top">Serviceavtale</td><td valign="top"> <?php echo gArrayItem($service_data,'have_service_agreement') ?></td></tr>
			<tr><td valign="top">Kommentar</td><td valign="top"> <?php echo nl2br(gArrayItem($service_data,'descrequest')) ?></td></tr>
			<?php 
		}elseif($service_type == 'Kompetanse'){
			?>
			<tr><td valign="top">Produktområde</td><td valign="top"> <?php echo gArrayItem($service_data,'prod_area') ?></td></tr>
			<tr><td valign="top">Produktmerke/modell</td><td valign="top"> <?php echo gArrayItem($service_data,'prod_model') ?></td></tr>
			<tr><td valign="top">Forespørelsen</td><td valign="top"> <?php echo gArrayItem($service_data,'prod_request_type') ?></td></tr>
			<tr><td valign="top">Hvordan skal vi kontakte deg?</td><td valign="top"> <?php echo gArrayItem($service_data,'howtocontact') ?></td></tr>
			<tr><td valign="top">Spesifiser din forespørsel</td><td valign="top"> <?php echo nl2br(gArrayItem($service_data,'descrequest')) ?></td></tr>
			<?php 
		}elseif($service_type == 'Serviceavtale'){
			$services_offered 	= gArrayItem($service_data,'services_offered');
			if(!is_array($services_offered)) $services_offered = array();
			?>
			<tr><td valign="top">Serviceavtale</td><td valign="top"> <?php echo implode("<br>",$services_offered) ?></td></tr>
			<tr><td valign="top">Tilleggsinformasjon</td><td valign="top"> <?php echo nl2br(gArrayItem($service_data,'additional_info')) ?></td></tr>
			<?php 
		}elseif($service_type == 'Dokumentasjon'){
			$sub_service_type 	= json_decode(gArrayItem($service_data,'sub_service_type'),true);
			if(!is_array($sub_service_type)) $sub_service_type = array();
			?>
			<tr><td valign="top">Dokumentasjons</td><td valign="top"> <?php echo gArrayItem($service_data,'doc_type') ?></td></tr>
			<tr><td valign="top">Produkt</td><td valign="top"> <?php echo gArrayItem($service_data,'doc_prod_name') ?></td></tr>
			<tr><td valign="top">Dato</td><td valign="top"> <?php echo gArrayItem($service_data,'doc_date') ?></td></tr>
			<tr><td valign="top">Din melding</td><td valign="top"> <?php echo nl2br(gArrayItem($service_data,'message')) ?></td></tr>
			<?php 
		}
		?>
	</table>
	<?php 
	$html = ob_get_clean();

	return $html;	
}

function get_service_request_user_info_html($serviceRequest = array()){
	$service_type 	= gArrayItem($serviceRequest,'service_type');
	$user   		= gArrayItem($serviceRequest,'user');
	if(!is_array($user)) $user = array();

	ob_start();
	?>
	<table>
		<tr><td valign="top" style="width:150px">Fornavn</td><td valign="top"> <?php echo gArrayItem($user,'firstname') ?></td></tr>
		<tr><td valign="top">Etternavn</td><td valign="top"> <?php echo gArrayItem($user,'lastname') ?></td></tr>
		<tr><td valign="top">Bedriftsnavn</td><td valign="top"> <?php echo gArrayItem($user,'company_name') ?></td></tr>
		<tr><td valign="top">E-post</td><td valign="top"> <?php echo gArrayItem($user,'email') ?></td></tr>
		<tr><td valign="top">Telefon</td><td valign="top"> <?php echo gArrayItem($user,'phone') ?></td></tr>
	</table>
	<?php 
	$html = ob_get_clean();

	return $html;	
}

if(!function_exists('get_email_subject_message')){
	function get_email_subject_message($code = '', $data = array()){


		$subject = get_option($code.'_subject');
		$message = get_option($code.'_message');

		if(trim($subject) != '' && trim($message) != ''){

			foreach($data as $i => $v){

				if(!is_array($v)){
					$subject = str_replace('{{'.strtoupper($i).'}}',$v,$subject);
					$message = str_replace('{{'.strtoupper($i).'}}',$v,$message);
				}

			}

		}

		return array('subject' => $subject, 'message' => $message);
	}
}
