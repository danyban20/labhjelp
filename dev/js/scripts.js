jQuery(document).ready(function($) {			
	
	$(".login_wrap .login_form input[type=submit]").click(function () {
       // $(".login_form").hide({ width: "toggle" }, 700);
	   $(this).parent().parent().parent().parent().find(".login_img").hide();
       $(this).parent().parent().parent().addClass('hide_form');
	   $(this).parent().parent().parent().parent().find(".login_load").css("opacity","1");	   
    });	
	
});