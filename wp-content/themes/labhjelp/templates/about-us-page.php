<?php
/**
 * Template Name: About us Page
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */

get_header(); ?>

<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>    

	<?php $banner = get_field('banner'); ?>
	<div id="banner" style="background-image:url(<?php echo $banner['image']; ?>);">
    	<div class="cap">
        	<div class="container">
            	<h1><?php echo $banner['title']; ?></h1>
            </div>
        </div>
    </div>
    <div id="content" class="about_wrap">
    	<div class="container">
        	<?php $about_us = get_field('about_us'); ?>
        	<div class="about_top">
            	<div class="row v_flex">
                	<div class="col-sm-6">
                    	<div class="img">
                        	<?php echo wp_get_attachment_image($about_us['image'], ''); ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                    	<div class="desc">
                        	<?php echo $about_us['text']; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php $benifits = get_field('benifits'); ?>
            <div class="benifits">
            	<h3><?php echo $benifits['title']; ?></h3>
                <div class="row">
                	<?php $benifits = $benifits['benifits']; foreach($benifits as $benifits_data){ ?>
                        <div class="col-sm-4">
                            <div class="benifit_block">
                                <span class="icon"><?php echo wp_get_attachment_image($benifits_data['icon'], ''); ?></span>
                                <h4 class="matchHeight"><?php echo $benifits_data['title']; ?></h4>
                                <p><?php echo $benifits_data['texr']; ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        
        <div id="features">
            <div class="container">
                <div class="features_inn">
                    <ul>
                    	<?php $features_count = get_field('features_count'); foreach($features_count as $features_count_data){ ?>
	                        <li><strong><span class="coutner_top"><?php echo $features_count_data['number']; ?></span><span><?php echo $features_count_data['number']; ?></span></strong><br><?php echo $features_count_data['title']; ?></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php $customers_say = get_field('customers_say'); ?>
        <div id="customers_quote">
            <div class="container">
                <div class="customer_inn">
                    <h5 class="subtitle"><?php echo $customers_say['subtitle']; ?></h5>
                    <h3><?php echo $customers_say['title']; ?></h3>
                </div>
                <div class="customer_slider_2">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                        	<?php $customers = $customers_say['customers']; foreach($customers as $customers_data){ ?>
                                <div class="swiper-slide">            	
                                    <div class="customers_quote_block matchHeight">
                                        <?php echo $customers_data['text']; ?>
                                        <div class="cust_info">
                                            <div class="name"><strong><?php echo $customers_data['name']; ?>,</strong><?php echo $customers_data['role']; ?></div>
                                            <div class="logo_img"><?php echo wp_get_attachment_image($customers_data['logo'], ''); ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="prev_next">
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>
            </div>
        </div>
        <?php $work_with_industries = get_field('work_with_industries'); ?>
        <div id="we_work">
        	<div class="container">
            	<h3><?php echo $work_with_industries['title']; ?></h3>
                <div class="we_work_inn">
                	<div class="row">
                    	<?php $ours_works = $work_with_industries['ours_works']; foreach($ours_works as $ours_works_data){ ?>
                            <div class="col-sm-4">
                                <div class="work_block">
                                    <div class="img"><?php echo wp_get_attachment_image($ours_works_data['image'], ''); ?></div>
                                    <div class="desc">
                                        <h4><?php echo $ours_works_data['title']; ?></h4>
                                        <?php echo $ours_works_data['text']; ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="logo_images">
    	<div class="container">
        	<div class="logo_images_inn">
            	<div class="swiper-container">
                    <div class="swiper-wrapper">    
						<?php $logos = get_field('logos'); foreach($logos as $logos_data){ ?>
                            <div class="swiper-slide">
                                <div class="img matchHeight"><a href="<?php echo $logos_data['link']; ?>"><?php echo wp_get_attachment_image($logos_data['logo'], ''); ?></a></div>
                            </div>
                        <?php } ?>
                	</div>
                </div>
            </div>
        </div>
    </div>

<?php endwhile; // end of the loop. ?>

<?php get_footer(); ?>