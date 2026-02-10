<?php get_header() ?>
<?php 
$img_path = WP_PLUGIN_URL.'/wiise-crm/front/leadgenerator-templates/assets/img/';
?>
<style>
body{
	position:relative;
}	
#wcrm_main_pagewrap{
	position:fixed;
	z-index: 99999;
}
.head_right #nav{
	display: none;
}
#header .ser_btn{
	display: none;
}
#wcrm_formwrap{
	height:calc(100vh - 150px);
}
#wcrm_formwrap .container{
	max-width: 100%;
	width:100%;
	padding: 0 50px;
}
#wcrm_formwrap #step1,#wcrm_formwrap #step1 div{
	height: 100%;
}
#wcrm_formwrap #step1{
	vertical-align: top;
}
#wcrm_formwrap #step1 > div {
	width:calc(50% - 40px);
	padding:20px;
	display: inline-block;
	float:left;
}
#wcrm_formwrap #step1 .left > div{
	background: #DDEBF7;
	height:100%;
	border-radius:5px;

}
#wcrm_formwrap #step1 .left > div .formwrap{
	width:416px;
	padding-top:40px;
	margin:0px auto;

}
#wcrm_formwrap #step1 .left > div h2{
	color:#0091E0;
	font-size:24px;
	font-weight: 600;
	font-family:"Open sans";
	text-align: center;
}
#wcrm_formwrap #step1 .left > div h4{
	color:#142C46;
	font-size:34px;
	font-weight: 600;
	font-family:"Open sans";
	text-align: center;
}
#wcrm_formwrap #step1 .right > div{
	background: #142C46;
	height:100%;
	border-radius:5px;
	background-image: url('<?php echo $img_path.'rightbox-bg.svg' ?>');
	background-repeat: no-repeat;
	background-position:20% 100%;
}	
#wcrm_formwrap #step1 .right > div h2{ 
	color:#fff;
	font-size:34px;
	font-weight: 600;
	font-family:"Open sans";
	padding-left:40px;
	padding-top:40px;
}
#wcrm_formwrap #step1 .right > div h4{ 
	color:#fff;
	font-size:18px;
	font-weight:100;
	font-family:"Open sans";
	padding-left:40px;
}
#wcrm_formwrap #step1 .right > div .img3{
	border-radius: 50%;
	background: #fff;
	width:300px;
	height: 300px;
	text-align: center	;
	vertical-align: middle;
	padding: 60px;
}
#wcrm_formwrap #step1 .right > div .img3 img{
	width:auto;	
	display: inline-block;
} 

</style>

<div id="wcrm_formwrap">
	<div class="container" id="step1">
		<div class="left">
			<div>
				<div class="formwrap">
					<h2>LabDays 2025</h2>
					<h4>Fyll ut skjemaet og bli med i vår konkurranse</h4>
					<form method="post">
						<div class="form-group">
							<input type="text" name="name" placeholder="Navn" value="">
						</div>
						<div class="form-group">
							<input type="email" name="email" placeholder="E-post" value="" >
						</div>
						<div class="form-group text-right">
							<button type="submit" class="btn btn-primary">Neste</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		<div class="right">
			<div>
				<h2>Øk din vinnersjanse her!</h2>
				<h4>Skann QR-koden for å følge oss raskt</h4>
				<div class="row">
					<div class="col-6 text-right pt-4">
						<img src="<?php echo $img_path .'img1.svg' ?>" >
					</div>
					<div class="col-6">
						<div class="img3">
						<img src="<?php echo $img_path .'img3.svg' ?>" >
						</div>
					</div>
					
				</div>
			</div>
		</div>		
	</div>
</div>
<script src="<?php echo wcrm_plugins_url() ?>admin/vendor/jquery-3.2.1.min.js"></script>
<script>
	
	$(document).ready(function(){
		//content = $("#wcrm_main_pagewrap").html();
		//$('body').html(content);
	});
</script>
<?php //get_footer() ?>