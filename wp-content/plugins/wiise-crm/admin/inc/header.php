<?php

if(is_array($logged_user)){
    $user_id        = gArrayItem($logged_user,'ID');
    $avatar_url     = get_avatar_url(gArrayItem($logged_user,'ID'));
    $email          = gArrayItem($logged_user,'user_email');
    $firstname      = gArrayItem($logged_user,'first_name');
    $lastname       = gArrayItem($logged_user,'lastname');
    $initials       = substr($firstname,0,1).substr($lastname,0,1);
    $display_name   = $firstname .' '.$lastname;
}elseif(is_object($logged_user)){
    $user_id        = $logged_user->ID;
    $avatar_url     = get_avatar_url($logged_user->ID);    
    $email          = $logged_user->user_email;
    $firstname      = get_user_meta($logged_user->ID,'first_name',true);
    $lastname       = get_user_meta($logged_user->ID,'last_name',true);
    $initials       = substr($firstname,0,1).substr($lastname,0,1);
    $display_name   = $firstname .' '.$lastname;
}
?>
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <form class="form-header" action="" method="POST">
                                <input class="au-input au-input--xl" type="text" name="search" placeholder="Search for datas &amp; reports..." />
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
                            </form>
                            <div class="header-button">
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="image text-right">
                                            <?php
                                            if (strpos($avatar_url, 'gravatar') !== false) {
                                                ?>
                                                <span style="margin-top:10px" class=" admin-initials admin-initials-<?php echo $user_id ?>" ><?php echo $initials ?></span>
                                                <?php
                                            }else{
                                                ?>
                                                <img src="<?php echo $avatar_url ?>" alt="<?php echo $display_name ?>" />
                                                <?php 
                                            }
                                            ?>
                                        </div>
                                        <div class="content">
                                            <a class="js-acc-btn" href="#"><?php echo $display_name ?></a>
                                            <?php /*<div><?php echo date("m/d/Y H:i") ?></div>*/ ?>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="image">
                                                    <?php
                                                    if (strpos($avatar_url, 'gravatar') !== false) {
                                                        ?>
                                                        <span style="margin-top:10px" class=" admin-initials admin-initials-<?php echo $user_id ?>" ><?php echo $initials ?></span>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <img src="<?php echo $avatar_url ?>" alt="<?php echo $display_name ?>" />
                                                        <?php 
                                                    }
                                                    ?>
                                                    <a href="#">
                                                    </a>
                                                </div>
                                                <div class="content">
                                                    <h5 class="name">
                                                        <a href="#"><?php echo $display_name ?></a>
                                                    </h5>
                                                    <span class="email"><?php echo $email ?></span>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__body">
                                                <div class="account-dropdown__item">
                                                    <a href="<?php echo wcrm_admin_url('account') ?>">
                                                        <i class="zmdi zmdi-account"></i>Account</a>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__footer">
                                                <a href="<?php echo wcrm_admin_url('?wcrm_action=logout') ?>" class="btnLogout">
                                                    <i class="zmdi zmdi-power"></i>Logout</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- HEADER DESKTOP-->
