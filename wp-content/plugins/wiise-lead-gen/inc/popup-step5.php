<h4 class="question">Din service forespørsel</h4>
<div class="form-data">
<div class="form-group row">
	<label class="col-4 pt-2 pb-2">Type</label>
	<div class="col-8 pt-1 pb-1 border">
		<i class="fa fa-check color-cyan"></i> <span><?php echo $service_type ?></span>
	</div>
</div>
<?php 
if($service_type == 'Service/vedlikehold'){
	$sub_service_type 	= gArrayItem($service_data,'sub_service_type');
	if(!is_array($sub_service_type)) $sub_service_type = array();
	?>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Oppgave</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo implode("<br>",$sub_service_type) ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Produsent/modell</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'manufacturer_model') ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Inntast serienummer</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'serial_number') ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Serviceavtale</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'have_service_agreement') ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Kommentar</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  nl2br(gArrayItem($service_data,'descproblem')) ?></span>
		</div>
	</div>
	<?php 
	$service_date = get_post_meta($wiiseLeadGen_id,'service_date',true);
	if($service_date > 0) $date = date('M j, Y',$service_date);
	else $date = '';
	?>
	<h4 class="question">Foretrukken dato for service</h4>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Date</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo $date ?></span>
		</div>
	</div>
	<br>
	<?php
}elseif($service_type == 'Kompetanse'){
	?>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Produktområde</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'prod_area') ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Produktmerke/modell</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'prod_model') ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Forespørelsen</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'prod_request_type') ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Hvordan skal vi kontakte deg?</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($service_data,'howtocontact') ?></span>
		</div>
	</div>
	<?php 
}elseif($service_type == 'Serviceavtale'){
	$services_offered 	= gArrayItem($service_data,'services_offered')	;
	if(!is_array($services_offered)) $services_offered = array();
	?>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Serviceavtale</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo implode("<br>",$services_offered) ?></span>
		</div>
	</div>
	<div class="form-group row">
		<label class="col-4 pt-2 pb-2">Tilleggsinformasjon</label>
		<div class="col-8 pt-1 pb-1 border">
			<i class="fa fa-check color-cyan"></i> <span><?php echo nl2br(gArrayItem($service_data,'additional_info')) ?></span>
		</div>
	</div>
	<?php 
}

?>
</div>
<h4 class="question">Kontakt informasjon</h4>
<div class="form-data">
<div class="form-group row">
	<label class="col-4 pt-2 pb-2">Fornavn</label>
	<div class="col-8 pt-1 pb-1 border">
		<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($user,'firstname') ?></span>
	</div>
</div>
<div class="form-group row">
	<label class="col-4 pt-2 pb-2">Etternavn</label>
	<div class="col-8 pt-1 pb-1 border">
		<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($user,'lastname') ?></span>
	</div>
</div>
<div class="form-group row">
	<label class="col-4 pt-2 pb-2">Bedriftsnavn</label>
	<div class="col-8 pt-1 pb-1 border">
		<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($user,'company_name') ?></span>
	</div>
</div>
<div class="form-group row">
	<label class="col-4 pt-2 pb-2">E-post</label>
	<div class="col-8 pt-1 pb-1 border">
		<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($user,'email') ?></span>
	</div>
</div>
<div class="form-group row">
	<label class="col-4 pt-2 pb-2">Telefon</label>
	<div class="col-8 pt-1 pb-1 border">
		<i class="fa fa-check color-cyan"></i> <span><?php echo  gArrayItem($user,'phone') ?></span>
	</div>
</div>
</div>
