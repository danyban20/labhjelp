<?php 


//echo print_r_pre($wiiseLeadGen);

$user 			= json_decode(get_post_meta($wiiseLeadGen_id,'user',true),true);
$service_data 	= json_decode(get_post_meta($wiiseLeadGen_id,'service_data',true),true);


if(!is_array($service_data)) $service_data = array();
if(!is_array($user)) $user = array();


if($wiiseLeadGenStep == 5){
	?>
	<div class="fade-in-content" id="wiiseLeadGenStep5">
		<div class="row px-2 pb-2 text-center head">
			<div class="col-1 text-left"></div>
			<div class="col-10 text-center title">Takk for din forespørsel</div>
			<div class="col-1 text-right"><button class="btn btnClose" type="button" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i></button></div>
		</div>
		<div class="text-center pt-4 pb-4"><img src="<?php echo get_bloginfo('url').'/wp-content/plugins/wiise-lead-gen/assets/img/labhjelp-signatur.jpg' ?>" ></div>
		<div class="px-5 pt-5 text-center">
			<div class="font-24 fw-700 pb-4">Vi har mottatt din service forespørsel. En kopi av din forespørsel er sendt til din e-post.<br>Tusen takk for din forespørsel.</div>
			<div class="pb-5"> <a class="btn btn-cyan color-white-imp px-5" href="#" id="btnClose" onclick="wiiseLeadGen_close()" >LUKK</a></div>
		</div>
	</div>
	<?php 
}elseif($wiiseLeadGenStep == 4){

//	echo print_r($service_data);

	$service_type 	= $wiiseLeadGen->post_title;


	$btn_label = 'SEND FORESPØRSEL';
	if($service_type == 'Serviceavtale'){
		$btn_label = 'BE OM TILBUD';
	}
	?>
	<!-- Confirm Your Request -->
	<div class="fade-in-content" id="wiiseLeadGenStep4">
		<div class="row px-2 pb-2 text-center head">
			<div class="col-1 text-left"><a class="btn btnBack"  data-step="3" ><i class="fa fa-arrow-left"></i></a></div>
			<div class="col-10 text-center title">Bekreft forespørsel</div>
			<div class="col-1 text-right"><button class="btn btnClose" type="button" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i></button></div>
		</div>
		<?php showErrorMsg() ?>
		<form method="post" id="formServiceRequest" data-nextstep="5" >
			<?php include('popup-step5.php') ?>
			<div class="row">
				<label class="col-4 pt-2 pb-2">Sikkerhetskode</label>
				<div class="col-8 pt-1 pb-1 pl-0 align-top">
					<img src="<?php bloginfo('url') ?>/?action=wiise-captcha&t=<?php echo time() ?>" >
					<input type="text" class="d-inline border p-2 rounded-0 ml-1 align-top" name="security_code" maxlength="6" style="width: 100px;">
				</div>
			</div>
			<div class="pt-3 pa-3">
				<div class="full-width"><button type="submit" class="d-block w-100 btn btn-cyan color-white-imp" id="nextButton" ><?php echo $btn_label ?></button></div>
			</div>
			<input type="hidden" name="doconfirm" value="1">
		</form>
	</div>
	<?php 
}elseif($wiiseLeadGenStep == 3){

	$service_date 	= intval(get_post_meta($wiiseLeadGen_id,'service_date',true))	;


	if($service_date > 0) $service_date_1 = date('Y-m-d',$service_date);
	else $service_date_1 = '';
	//if(intval(gArrayItem($wiiseLeadGen,'service_date')) > 0){
	//	$service_date = date('d-m-Y',gArrayItem($wiiseLeadGen,'service_date'));
	//}

	$service_type 	= $wiiseLeadGen->post_title;

	?>
	<!-- Additional Information-->
	<!-- Your Information  = Bestill Akutt / Emergancy Service -->
	<div class="fade-in-content" id="wiiseLeadGenStep3">
		<div class="row px-2 pb-2 text-center head">
			<div class="col-1 text-left"><a class="btn btnBack"  data-step="2" ><i class="fa fa-arrow-left"></i></a></div>
			<div class="col-10 text-center title">Kontaktinformasjon</div>
			<div class="col-1 text-right"><button class="btn btnClose" type="button" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i></button></div>
		</div>
		<?php showErrorMsg() ?>
		<form method="post" id="formServiceRequest" data-nextstep="4" >
			<?php 
			if($service_type == 'Service/vedlikehold'){ 
				?>
				<div class="question">Velg foretrukne dato</div>
				<div class="flex-row row pb-3">
					<div class="col-lg-3 col-md-3">
						<input class="input-ele" type="date" name="service_date" value="<?php echo $service_date_1 ?>" aria-label="choosedate">
					</div>
				</div>
				<?php
			}
			?>
			<div class="question">Vennligst oppgi din kontaktinformasjon</div>
			<div class="forms font-14 color-initial" id="registrationformbox">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label pr-1" >Fornavn*</label>
					<div class="col-sm-9">
						<input class="input-ele font-14"  name="firstname" value="<?php echo gArrayItem($user,'firstname') ?>" type="input" >
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label" >Etternavn</label>
					<div class="col-sm-9">
						<input class="input-ele"  name="lastname" value="<?php echo gArrayItem($user,'lastname') ?>"  type="input">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label" for="name">Bedriftsnavn </label>
					<div class="col-sm-9">
						<input class="input-ele" name="company_name" value="<?php echo gArrayItem($user,'company_name') ?>" type="input">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">E-post*</label>
					<div class="col-sm-9">
						<input class="input-ele" name="email" value="<?php echo gArrayItem($user,'email') ?>"  type="email" >
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label" >Telefon</label>
					<div class="col-sm-9">
						<input class="input-ele" name="phone" value="<?php echo gArrayItem($user,'phone') ?>" type="input">
					</div>
				</div>
			</div>
			<div class="text-right"><button type="submit" class="btn btn-cyan color-white-imp" id="nextButton" goto="goToConfirmYourRequest">NESTE &nbsp;<i class="fa fa-arrow-right"> </i></button></div>
		</form>
	</div>
	<script>
	var myDatepicker = document.querySelector('input[name="service_date"]');

    </script>
	<?php 
}elseif($wiiseLeadGenStep == 2){
	$service_type 	= $wiiseLeadGen->post_title;
	$title 			= '';

	if($service_type == 'Service/vedlikehold'){
		$title 	= 'Bestill Service';
	}elseif($service_type == 'Utstyr/instrument'){
		$title = 'Spørsmål om mitt utstyr/instrument';
	}elseif($service_type == 'Serviceavtale'){
		$title = 'Service Avtale';
	}
	?>
	<div class="fade-in-content" id="wiiseLeadGenStep2">
		<div class="row px-2 pb-2 text-center head">
			<div class="col-1 text-left"><a class="btn btnBack"  data-step="1" ><i class="fa fa-arrow-left"></i></a></div>
			<div class="col-10 text-center title"><?php echo $title ?></div>
			<div class="col-1 text-right"><button class="btn btnClose" type="button" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i></button></div>
		</div>
		<form method="post" id="formServiceRequest" data-nextstep="3" >
			<?php showErrorMsg() ?>
			<?php 
			if($service_type == 'Service/vedlikehold'){
				$sub_service_types 	= array('Instrumentet mitt er ikke i drift','Instrumentet fungerer ikke som det skal, men er i drift','Annet – Vennligst legg til beskrivelse');
				$sub_service_type 	= gArrayItem($service_data,'sub_service_type');
				if(!is_array($sub_service_type)) $sub_service_type = array();
				?>
				<div class="question">Vennligst spesifiser din service forespørsel</div>
				<div class="choices2">
					<ul>
						<?php 
						for($i = 1; $i <= count($sub_service_types); $i++){
							$checked = '';
							foreach($sub_service_type as $service){
								if($service == $sub_service_types[$i-1]) $checked = 'checked';
							}
							?>
							<li>
								<input class="styled-checkbox" type="radio" name="sub_service_type" value="<?php echo $sub_service_types[$i-1]?>" <?php echo $checked ?> id="sub_service_type<?php echo $i ?>">
								<label for="sub_service_type<?php echo $i ?>" class="d-block cursor-pointer mb-0"></label>
								<div class="txt"><?php echo $sub_service_types[$i-1]?></div>
							</li>
							<?php 
						}
						?>
					</ul>
				</div>
				<div class="question">Hvilket instrument gjelder forespørselen for?</div>
				<div class="row">
					<div class="col-6">
						<input class="input-ele full-width" placeholder="Produsent/modell" type="text" name="manufacturer_model" value="<?php echo gArrayItem($service_data,'manufacturer_model') ?>">
					</div>
					<div class="col-6">
						<input class="input-ele full-width" placeholder="Inntast serienummer" type="text" name="serial_number" value="<?php echo gArrayItem($service_data,'serial_number') ?>" >
					</div>
				</div>
				<div class="question">Har du serviceavtale med oss?</div>
				<div class="row">
					<div class="col-6">
						<div class="border-bottom pb-1">
							<input class="styled-checkbox" type="radio" name="have_service_agreement" <?php if(gArrayItem($service_data,'have_service_agreement') == 'yes') echo 'checked' ?>  value="yes" id="styled-checkbox-have_service_agreement-yes">
							<label for="styled-checkbox-have_service_agreement-yes">Ja</label>
						</div>
					</div>
					<div class="col-6">
						<div class="border-bottom pb-1">
							<input class="styled-checkbox" type="radio" name="have_service_agreement" <?php if(gArrayItem($service_data,'have_service_agreement') == 'no') echo 'checked' ?> value="no" id="styled-checkbox-have_service_agreement-no">
							<label for="styled-checkbox-have_service_agreement-no">Nei</label>
						</div>
					</div>
				</div>
				<div class="question">Beskrivelse av problemet</div>
				<div>
					<!--placeholder="Legg til en beskrivelse av problemet" -->
					<textarea class="input-ele full-width" name="descproblem" rows="4" cols="50"><?php echo gArrayItem($service_data,'descproblem') ?></textarea>
				</div>
				<?php 
			}elseif($service_type == 'Utstyr/instrument'){
				$prod_areas = array();

				array_push($prod_areas, array(	'name' => 'Autoklaver', 'child' => array('MMM','Tuttnauer') ));
				array_push($prod_areas, array(	'name' => 'Analyse instrumenter', 'child' => array('Sciex','Heidolph') ));
				array_push($prod_areas, array(	'name' => 'Kontrollert atmosfære', 'child' => array('M.braun') ));
				array_push($prod_areas, array(	'name' => 'Prøveopparbeidelse', 'child' => array('Faster','Fritsch','Waldner') ));
				array_push($prod_areas, array(	'name' => 'Oppvarming, varmeovn og inkubatorer', 'child' => array('Binder','MMM','Termaks','Kuhner') ));
				array_push($prod_areas, array(	'name' => 'Kjøl og frys', 'child' => array('Arctiko','Schneider') ));
				array_push($prod_areas, array(	'name' => 'Asfalt og betong', 'child' => array('Controls','Fluxana','Fritsch') ));

				$prod_request_types = array('Produktinformasjon','Produktopplæring','Brukerkurs');
				?>
				<div class="question">Velg hvilken type produktområde og produkt din forespørsel gjelder:</div>
				<div class="flex-row row">
					<div class="col-8">
						<select class="input-select classic full-width" name="prod_area" id="prod_area" >
							<option value="">1. Velg produktområde</option>
							<?php
							foreach($prod_areas as $prod_area){ 
								?>
								<option value="<?php echo $prod_area['name'] ?>" <?php if($prod_area['name'] == gArrayItem($service_data,'prod_area')) echo 'selected' ?> ><?php echo $prod_area['name'] ?></option>
								<?php 
							}
							?>
						</select>
					</div>
				</div>
				<div class="flex-row row">
					<div class="col-8">
						<select class="input-select classic full-width" name="prod_model" id="prod_model" >
							<option value="" >2. Velg produktmerke/modell</option>
							<?php 
							foreach($prod_areas as $prod_area){
								foreach($prod_area['child'] as $model){
									$selected = '';
									if(gArrayItem($service_data,'prod_model') == $model)  $selected = 'selected';

									$style = ' style="display:none" ';
									if($prod_area['name'] == gArrayItem($service_data,'prod_area')) $style = '';
									?>
									<option value="<?php echo $model ?>" <?php echo $selected.' '.$style ?> class="child" data-parent="<?php echo $prod_area['name'] ?>"><?php echo $model ?></option>
									<?php 
								}
							}
							?>
						</select>
					</div>
				</div>
				<div class="flex-row row ">
					<div class="col-8">
						<select class="input-select classic full-width" name="prod_request_type" >
							<option value="">3. Velg typen for forespørelsen</option>
							<?php foreach($prod_request_types as $prod_request_type){ ?>
								<option value="<?php echo $prod_request_type ?>" <?php if($prod_request_type == gArrayItem($service_data,'prod_request_type')) echo 'selected' ?>  ><?php echo $prod_request_type ?></option>
							<?php } ?>
						</select>
					</div>
				</div>
				<div class="question">Spesifiser din forespørsel</div>
				<div>
					<!--placeholder="Beskriv din forespørsel" -->
					<textarea class="input-ele full-width" name="descrequest" rows="4" cols="50"><?php echo gArrayItem($service_data,'descrequest') ?></textarea>
				</div>
				<script type="text/javascript">
					jQuery('#prod_area').change(function (){
						val = jQuery(this).val();

						jQuery('#prod_model').find('option.child').hide();
						jQuery('#prod_model').find('option[data-parent="'+val+'"]').show();
					});
				</script>
				<?php 
			}elseif($service_type == 'Serviceavtale'){
				$services 			= array('Service og vedlikehold','Kalibrering og validering','Reparasjoner og reservedeler','Brukerkurs og produktopplæring','Andre service og tjenester');
				$services_offered 	= gArrayItem($service_data,'services_offered');
				if(!is_array($services_offered)) $services_offered = array();

				?>
				<div class="question">Jeg ønsker et tilbud på en serviceavtale med følgende tjenester</div>
				<div class="question-detail">Velg gjerne flere tjenester </div>
				<div class="choices2">
					<ul>
						<?php 
						for($i = 1; $i <= count($services); $i++){
							$checked = '';
							foreach($services_offered as $service){
								if($service == $services[$i-1]) $checked = 'checked';
							}
							?>
							<li>
								<input class="styled-checkbox" type="checkbox" name="services_offered[]" value="<?php echo $services[$i-1]?>" <?php echo $checked ?> id="services_offered<?php echo $i ?>">
								<label for="services_offered<?php echo $i ?>" class="d-block cursor-pointer mb-0"></label>
								<div class="txt"><?php echo $services[$i-1]?></div>
							</li>
							<?php 
						}
						?>
					</ul>
				</div>
				<div class="question">Legg til spesielle ønsker her</div>
				<div>
					<!--placeholder="Legg gjerne til produktnavn og produktområder"-->
					<textarea class="input-ele full-width" name="additional_info" rows="4" cols="50"><?php echo gArrayItem($service_data,'additional_info') ?></textarea>
				</div>
				<?php 
			}
			?>
			<div class="text-right">
				<button type="submit" class="btn" id="nextButton" name="Video">NESTE &nbsp;<i class="fa fa-arrow-right"> </i></button>
			</div>
		</form>
	</div>
	<script type="text/javascript">
	</script>
	<?php 
}elseif($wiiseLeadGenStep == 1){
	?>
	<div class="fade-in-content request-list " id="wiiseLeadGenStep1">
		<div class="row px-2 pb-2 text-center head">
			<div class="col-1 text-left"></div>
			<div class="col-10 text-center title">Service Forespørsel</div>
			<div class="col-1 text-right"><button class="btn btnClose" type="button" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i></button></div>
		</div>
		<form method="post" id="formServiceRequest" data-nextstep="2">
			<input type="hidden" name="service_type" id="service_type" value="">
			<div class="question">Hvilken type service ønsker du?</div>
			<div class="choices1">
				<ul class="">
					<li onclick="set_wiiseLeadGen_type('Service/vedlikehold')" ><a class="text-deco-none"><span>1 - Jeg ønsker å bestille en «Service/vedlikehold»</span><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>
					<li onclick="set_wiiseLeadGen_type('Utstyr/instrument')" ><a class="text-deco-none" ><span>2 - Jeg har et spørsmål angående mitt "Utstyr/instrument"»</span><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>
					<li onclick="set_wiiseLeadGen_type('Serviceavtale')" ><a class="text-deco-none" ><span>3 - Jeg ønsker tilbud på en "Serviceavtale"</span><i class="fa fa-arrow-right" aria-hidden="true"></i></a></li>
				</ul>
			</div>
		</form>
	</div>
	<?php 
}else{
	$wiiseLeadGen_id	= wlg_get_user_session('wiiseLeadGen_id');
	$wiiseLeadGenStep	= wlg_get_user_session('wiiseLeadGenStep');
	if($wiiseLeadGenStep == 0) $wiiseLeadGenStep = 1;
	?>
	<style>
		#wiiseLeadGenBody > div{
			height:100%;
			width:100%;
			min-height:640px;
		}
		#wiiseLeadGenBody .stepWelcome{
			background-image: url(<?php echo get_bloginfo('url').'/wp-content/plugins/wiise-lead-gen/assets/img/labhjelp-signatur.jpg' ?>);
			background-repeat: no-repeat;
			background-position-x: center;
			background-position-y: center;
		}
		#wiiseLeadGenBody .stepLoading{
			background-image: url(<?php echo get_bloginfo('url').'/wp-content/plugins/wiise-lead-gen/assets/img/ajax-loader.gif' ?>);
			background-repeat: no-repeat;
			background-position-x: center;
			background-position-y: center;
		}
	</style>
	<div class="wiiseLeadGenModal modal fade" id="wiiseLeadGenModal" tabindex="-1" role="dialog" aria-labelledby="wiiseLeadGenModal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-body border-t3px-cyan color-theme-royalblue" id="wiiseLeadGenBody" >
					<div class="stepWelcome"><span>&nbsp;</span></div>					
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		wiiseLeadGenStep = <?php echo $wiiseLeadGenStep ?>;
		//wiiseLeadGen_showLoadingStep();
	</script>
	<?php 
}

