    function wcrm_show_hide_label(obj){
        if($(obj).is(":placeholder-shown")){
            $(obj).parent('.customlabel').find('label').hide();
        }else{
            $(obj).parent('.customlabel').find('label').show();
        }
    }



function wcrmNumberFormat(number, decimals = 0, decPoint = '.', thousandsSep = ',') {
    if (!isFinite(number)) {
        return '0';
    }

    const fixedNumber = number.toFixed(decimals);
    const parts = fixedNumber.split('.');

    // Format the integer part with thousand separators
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSep);

    // Combine the integer and decimal parts
    return parts.join(decPoint);
}



$(document).ready(function (){
    $('.formWrap').find('.form-control').focus(function (){
        wcrm_show_hide_label(this);
    });
    $('.formWrap').find('.form-control').on('keyup',function (){
        wcrm_show_hide_label(this);
    });
    $('.formWrap').find('.form-control').each(function (){
        wcrm_show_hide_label(this);
    });
    
});