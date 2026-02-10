function wiiseLeadGen_showLoadingStep(){
    html = '<div class="stepLoading"></div>';
    jQuery('#wiiseLeadGenBody').html(html);
    jQuery('#wiiseLeadGenBody').parent('div').addClass('loadingStep');    
}

function wiiseLeadGen_submit(form){
    formData = jQuery(form).serialize();
    step = jQuery(form).attr('data-nextstep');

    wiiseLeadGen_showLoadingStep();

    jQuery.post(BASE_URL+'?action=wiiseleadgen-loadstep&step='+step,formData, function (data){
        jQuery('#wiiseLeadGenBody').html(data);
        jQuery('#wiiseLeadGenBody').parent('div').removeClass('loadingStep');    
        wiiseLeadGen_init();
    });
}

function wiiseLeadGen_init(){

    jQuery('#formServiceRequest').submit(function (e){
        wiiseLeadGen_submit(this);
        e.preventDefault();
    });

    jQuery('#wiiseLeadGenBody').find('.btnBack').click(function (){
        step = jQuery(this).attr('data-step');
        if(step != ''){
            wiiseLeadGen_loadStep(step,true);
        }
    });

}

function wiiseLeadGen_close(){
    let $ = jQuery.noConflict();
    html = '<div class="stepWelcome"></div>';
    $('#wiiseLeadGenBody').html(html);
    $('#wiiseLeadGenModal').modal('hide');
}

function wiiseLeadGen_loadStep(step,loading){

    if(loading) wiiseLeadGen_showLoadingStep();

    date = new Date();
    jQuery.get(BASE_URL+'?action=wiiseleadgen-loadstep&step='+step+'&t='+date.getTime(), function (data){
        jQuery('#wiiseLeadGenBody').html(data);
        jQuery('#wiiseLeadGenBody').parent('div').removeClass('loadingStep');    
        wiiseLeadGen_init();
    });
}

function set_wiiseLeadGen_type(service_type){
   jQuery('#formServiceRequest').find('#service_type').val(service_type);
   wiiseLeadGen_submit(jQuery('#formServiceRequest'));
}

function change_wiiseLeadGen_prod_area(obj){
    val = jQuery(obj).val();
    jQuery('#prod_model').find('option.child').hide();
    jQuery('#prod_model').find('option[data-parent=""]').show();
}

var wiiseLeadGenStep = 1;
jQuery(document).ready(function (){
    let $ = jQuery.noConflict();
    $('.ser_btn').click(function (e){
        $('#wiiseLeadGenModal').modal('show');
        setTimeout(function (){ 
            wiiseLeadGen_loadStep(wiiseLeadGenStep,false);
        },4000);
        //
        e.preventDefault();
    });

});
