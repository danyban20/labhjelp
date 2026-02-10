<?php 
/** 
 *
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */	
 
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta http-equiv="X-UA-Compatible" content="IE=Edge">
<meta name="format-detection" content="telephone=no">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'stylesheet_url' ); ?>" />
<?php wp_head(); ?>
<link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'template_url' ); ?>/css/dan.css" />
</head>

<body <?php body_class(); ?>>  

	<?php $header = get_field('header','option'); ?>
	<div id="header">
    	<div class="container">
        	<div class="header">
            	<div class="logo"><a href="/"><?php echo wp_get_attachment_image($header['logo'], ''); ?></a></div>
                <div class="head_right">
                	<div id="nav">
                    	<?php wp_nav_menu( array( 'theme_location' => 'main-menu', 'container' => '' ) ); ?>
                    </div>
                    <?php $header_button = $header['button']; if($header_button){ ?>
	                    <a href="<?php echo $header_button['url']; ?>" target="<?php echo $header_button['target']; ?>" class="ser_btn"><?php echo $header_button['title']; ?></a>
                    <?php } ?>
                    <a href="#" id="menubtn_2"></a>
                </div>
            </div>
        </div>
        <div id="mega_menu">
        	<div class="mega_menu_head">
            	<div class="container">
                    <div class="mega_menu_head_inn">	
                        <div class="logo_menu"><a href="/"><img src="<?php bloginfo('template_url'); ?>/images/logo.svg"  alt=""></a></div>
                        <a href="#" id="mega_menu_close"></a>
                    </div>
                </div>
            </div>
            <div class="mega_menu_slider">
            	<div class="mega_menu_slider_inn">
                	<div class="swiper-container">
                        <div class="swiper-wrapper">
                        	<?php $mega_menu = $header['mega_menu']; foreach($mega_menu as $mega_menu_data){ ?>
                                <div class="swiper-slide">
                                    <div class="mega_menu_slider_block">
                                        <div class="img"><?php echo wp_get_attachment_image($mega_menu_data['icon'], ''); ?></div>
                                        <h3><?php echo $mega_menu_data['title']; ?></h3>
                                        <?php echo $mega_menu_data['text']; ?>
                                        <?php $mega_menu_data_link = $mega_menu_data['link']; if($mega_menu_data_link){ ?>
	                                        <a href="<?php echo $mega_menu_data_link['url']; ?>" target="<?php echo $mega_menu_data_link['target']; ?>" class="learn_more_link"><?php echo $mega_menu_data_link['title']; ?></a>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>                            
                        </div>
                    </div>
                    <div class="swiper-pagination"></div>        
                </div>
            </div>
            <div id="mega_menu_nav">
            	<?php wp_nav_menu( array( 'theme_location' => 'mega-menu', 'container' => '' ) ); ?>
                <div class="phone_mail">
                	<?php $phone = $header['phone']; if($phone){ ?>
	                	<a href="<?php echo $phone['url']; ?>" target="<?php echo $phone['target']; ?>" class="phone"><?php echo $phone['title']; ?></a>
                    <?php } ?>
                    <?php $mail = $header['mail']; if($mail){ ?>
	                    <a href="<?php echo $mail['url']; ?>" target="<?php echo $mail['target']; ?>" class="mail"><?php echo $mail['title']; ?></a>
                    <?php } ?>
                    <?php $header_button = $header['button']; if($header_button){ ?>
	                    <a href="<?php echo $header_button['url']; ?>" target="<?php echo $header_button['target']; ?>" class="ser_btn"><?php echo $header_button['title']; ?></a>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php $header_button = $header['button']; if($header_button){ ?>
            <a href="<?php echo $header_button['url']; ?>" target="<?php echo $header_button['target']; ?>" class="ser_btn ser_btn_bottom"><?php echo $header_button['title']; ?></a>
        <?php } ?>
    </div>