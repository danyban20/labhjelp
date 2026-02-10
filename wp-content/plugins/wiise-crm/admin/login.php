<?php 
global $wpdb;
date_default_timezone_set('Europe/Oslo');




$bgs = [];
$login_page_settings = json_decode(get_option('wcrm-login_page_settings'),true);
if(!is_array($login_page_settings)) $login_page_settings = [];

$image_sets = gArrayItem($login_page_settings,'image_sets');
if(!is_array($image_sets)) $image_sets = [];

$quotes = gArrayItem($login_page_settings,'quotes');
if(!is_array($quotes)) $quotes = wcrm_get_login_page_default_quotes();
$quotes2 = gArrayItem($login_page_settings,'quotes2');
if(!is_array($quotes)) $quotes2 = [];

$season_interval = gArrayItem($login_page_settings,'season_interval');
if(!is_array($season_interval)) $season_interval = [];

$time_interval = gArrayItem($login_page_settings,'time_interval');
if(!is_array($time_interval)) $time_interval = [];

$inputDate = date("Y-m-d H:i:s");
//echo print_r_pre($season_interval);
$season = wcrm_get_current_season($inputDate,$season_interval);
$tod = wcrm_get_current_tod($inputDate,$time_interval);
$dayofweek = strtolower(date("l"));

//echo 'season='.$season.',tod='.$tod.', dayofweek='.$dayofweek;

//echo print_r_pre($bgs);

$daysofWeek  = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
//echo "SELECT * FROM wcrm_login_page_images WHERE season - '".$season."' AND tod ='".$tod."' ORDER BY RAND() LIMIt 1  ";
$image_set = $wpdb->get_row("SELECT * FROM wcrm_login_page_images WHERE season = '".$season."' AND tod ='".$tod."' ORDER BY RAND() LIMIT 1  ",ARRAY_A);
//echo print_r_pre($image_sets);
//echo $index;

$bg = gArrayItem($image_set,'bg_img');
$login_img = gArrayItem($image_set,'login_img');

$quote = stripslashes($quotes[$dayofweek][$tod]);
$quote2 = $quotes2[$dayofweek][$tod];

$quote3 = '';
if(is_array($quote2) && count($quote2) > 0){
    $try = 0;
    do{
        $quote3 = gArrayItem($quote2,rand(0,count($quote2)-1));
        $try++;
    }while($try < count($quote2));
    $quote2 = $quote3;
}


if($quote == '') $quote = "GOOD ".ucfirst($tod)." %USER_FIRSTNAME%,";
if($quote2 == '') $quote2 = "It's ".ucfirst($dayofweek)." ".ucfirst($tod)." of ".ucfirst($season);

$quote3 = stripslashes($quote3);
 
$login_logo = gArrayItem($login_page_settings,'login_logo');
if($login_logo == '') $login_logo = wcrm_plugins_url().'admin/images/logo_2.png';

$delay = intvaL(gArrayItem($login_page_settings,'redirect_delay')) * 1000;

$error_msg = '';
$is_reset_pass = false;
if(GET_Request('resetpass_token') != ''){

    $user_id = get_user_id_by_meta('resetpass_token',GET_Request('resetpass_token'));
    if($user_id == null){
        $error_msg = 'Invalid Token';
    }else{
        $is_reset_pass = true;
    }


}   


?>
<!DOCTYPE HTML>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<title>CRM Admin | Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link type="text/css" rel="stylesheet" href="<?php echo wcrm_plugins_url() ?>admin/css/grid.css" />
<link type="text/css" rel="stylesheet" href="<?php echo wcrm_plugins_url() ?>admin/css/common.css" />
<link type="text/css" rel="stylesheet" href="<?php echo wcrm_plugins_url() ?>admin/css/style.css?v=14" />
<link type="text/css" rel="stylesheet" href="<?php echo wcrm_plugins_url() ?>admin/css/responsive.css" />
    <link href="<?php echo wcrm_plugins_url() ?>admin/vendor/bootstrap-4.1/bootstrap.min.css" rel="stylesheet" media="all">

<style>
    .login_wrap .login_form{
        z-index: 9999;
    }
    .login_load{
        color:#fff;
    }

</style>

</head>

<body>

    <div id="login1" class="login_wrap" style="background-image: url(<?php echo $bg ?>); display:block;">
        <div class="login_wrap_inner">
            <div class="logo"><a href="#"><img src="<?php echo $login_logo ?>" style="max-width: 300px;"></a></div>
            <div class="login_load">
                <span class="icon"><img src="<?php echo wcrm_plugins_url() ?>admin/images/loading.svg" alt=""></span>
                <div class="msg" style="display:none"><h3><?php echo str_replace('%USER_FIRSTNAME%','<span class="user_firstname"></span>',$quote) ?></h3> <br/><?php echo $quote3 ?></div>
            </div>
            <div class="login_img" style="background-image: url(<?php echo $login_img ?>);"></div>
            <div class="login_form">
                <div class="login_form_inner">
                    <h3><img src="<?php echo $login_logo ?>" style="height: 30px;width:auto"></h3>
                    <div class="login_form_block">
                        <div class="msg">
                            <?php 

                            if(GET_Request('resetpass_sent') == 1){
                                echo '<div class="alert alert-success" >Reset password link has been sent. Please check your email</div>';
                            }
                            if(GET_Request('passsword_updated') == 1){
                                echo '<div class="alert alert-success" >Your password has been updated</div>';
                            }
                            if($error_msg != ''){
                                echo '<div class="alert alert-danger">'.$error_msg.'</div>';
                            }
                            if(gArrayItem($_SESSION,'ErrorMsg') != ''){
                                echo '<div class="alert alert-danger">'.gArrayItem($_SESSION,'ErrorMsg').'</div>';
                                $_SESSION['ErrorMsg'] = '';
                            }
                            if(gArrayItem($_SESSION,'SuccessMsg') != ''){
                                echo '<div class="alert alert-success">'.gArrayItem($_SESSION,'SuccessMsg').'</div>';
                                $_SESSION['SuccessMsg'] = '';
                            }
                            ?>
                        </div>
                        <?php
                        if($is_reset_pass){
                            ?>
                            <form action="" method="post" id="formResetPass2">
                                <input type="hidden" name="wcrm_action" value="reset_pass">
                                <input type="hidden" name="resetpass_token" value="<?php echo GET_Request('resetpass_token') ?>">
                                    <?php if(intval(get_current_user_id()) > 0 ){ ?>
                                    <?php }else{ ?>
                                    <div style="color:#000">
                                        <h5>Reset your password</h5>
                                        <p>Enter your new Password</p>
                                        <label>Password</label>
                                        <input type="password" placeholder="Password" name="password" class="" required >
                                        <label>Retype your Password</label>
                                        <input type="password" placeholder="Password" name="password2" class="" required >
                                        <div class="rem_forgot" style="color:#000">
                                            <a href="<?php echo wcrm_admin_url('login')?>" >Login</a>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn d-block w-100" style="width:100%" id="btnSignIn" >Change Password</button>
                                <?php } ?>

                            </form>
                            <?php
                        }else{
                            ?>
                            <form action="" method="post" id="formLogin">
                                <input type="hidden" name="wcrm_action" value="login">
                                <?php if(intval(get_current_user_id()) > 0 ){ ?>
                                    <?php 
                                    $firstname = get_user_meta(get_current_user_id(),'first_name',true);
                                    echo '<div style="color:#000">';
                                    echo '<h4>Welcome back '.$firstname.'!</h4>';
                                    echo '<p style="color:#000">Click on the link below to go to dashboard</p>';
                                    echo '</div>';
                                    ?>
                                    <a href="<?php echo wcrm_admin_url('dashboard') ?>" class="btn" style="margin-right:30px" >Dashboad</a>
                                    <a href="<?php echo wcrm_admin_url('').'?wcrm_action=logout' ?>">Logout</a>
                                <?php }else{ ?>
                                    <div style="color:#000">
                                        <label>Email</label>
                                        <input type="text" placeholder="email" name="login" class="" >
                                        <label>Password</label>
                                        <input type="password" placeholder="Password" name="password" class="" >
                                        <div class="rem_forgot" style="color:#000">
                                            <div class="checkbox_wrap">
                                                <input type="checkbox" name="remember_me" value="1">
                                                <span class="chk_text">Remember Me</span>
                                            </div>
                                            <a href="#" class="forgot_pass">Forgotten Password?</a>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn d-block w-100" style="width:100%" id="btnSignIn" >Sign In</button>
                                <?php } ?>

                            </form>
                            <form id="formFOrgotPass" method="post" style="display:none">
                                <input type="hidden" name="wcrm_action" value="forgotpass">
                                <div style="color:#000">
                                <p class="text-default">Enter your registered email to reset your password</p>
                                    <label>Email</label>
                                    <input type="text" placeholder="email" name="login" class="" >
                                    <div class="mt-4"><button type="submit" class="btn d-block w-100" style="width:100%" id="btnSignIn" >Sign In</button></button>
                                </div>
                            </form>
                            <?php 
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
<script src="https://code.jquery.com/jquery-latest.js"></script>
<script>
    var $formLogin;
    $(document).ready(function($) {            
    $formLogin = $('#formLogin');
    $formLogin.submit(function (a) {
        username = $formLogin.find('input[name="login"]').val();
        has_error = false;
        if(username  == ''){
            has_error = true;
            $formLogin.find('input[name="login"]').addClass('errorbox');        
            $formLogin.find('input[name="login"]').focus();
        }
        password = $formLogin.find('input[name="password"]').val();
         if(password  == ''){
            has_error = true;
            $formLogin.find('input[name="password"]').addClass('errorbox');        
        }
        if(has_error == true){
            $formLogin.find('.msg').html('<div class="error_msz">Please enter your username and password</div>');
        }else{

            $(".login_img").hide();
            $('.login_form').addClass('hide_form');
            $(".login_load").css("opacity","1");   
            $.post('<?php echo wcrm_admin_url() ?>?is_ajax=1',$('#formLogin').serialize(), function (data){
                // $(".login_form").hide({ width: "toggle" }, 700);
                if(data.success == 1){                
                    $(".login_img").hide();
                    $('.user_firstname').html(data.user_firstname);
                    $('.login_form').addClass('hide_form');
                    $(".login_load").find('.msg').fadeIn();
                    setTimeout( function (){window.location = '<?php echo wcrm_admin_url('dashboard') ?>'},<?php echo $delay  ?>);
                }else{
                    $('.login_form').removeClass('hide_form');
                    $(".login_load").css("opacity","0");     
                    $formLogin.find('input[name="login"]').focus();
                    $formLogin.find('.msg').html('<div class="error_msz">'+data.error_msg+'</div>');
                    $formLogin.find('.msg').html('<div class="error_msz">Invalid Username/Password.</div>');
                }
            });
        }
        a.preventDefault();
        
    }); 
    $('a.forgot_pass').click(function(e){
        $('#formLogin').hide();
        $('#formFOrgotPass').fadeIn();
        e.preventDefault();
    });    
    $('#formResetPass2').submit(function (e){
        password1 = $(this).find('input[name="password"]').val();
        password2 = $(this).find('input[name="password2"]').val();
        if(password1 != password2){
            alert('Your passwords did not matched');
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>
