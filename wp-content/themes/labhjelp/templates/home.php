<?php
/**
 * Template Name: Home
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */

get_header(); ?>

<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>    

	<?php $banner = get_field('banner'); ?>
	<div id="slider">
    	<div class="swiper-container">
            <div class="swiper-wrapper">                    	  
                <?php foreach($banner as $banner_data){ ?>
                    <div class="swiper-slide">
                        <div class="slider_bg" style="background-image:url(<?php echo $banner_data['bg_image']; ?>);"></div>
                        <div class="cap">
                            <div class="container">
                                <div class="cap_inn">
                                    <h1><?php echo $banner_data['title']; ?></h1>
                                    <?php echo $banner_data['text']; ?>
                                    <?php $banner_data_button = $banner_data['button']; if($banner_data_button){ ?>
	                                    <a href="<?php echo $banner_data_button['url']; ?>" target="<?php echo $banner_data_button['target']; ?>" class="btn"><?php echo $banner_data_button['title']; ?></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <div class="pager">
        	<div class="container">
            	<div class="swiper-pagination"></div>
            </div>
        </div>
    </div>
    <?php $service_blocks = get_field('service_blocks'); ?>
    <div id="home_blog">
    	<div class="container">
        	<div class="home_blog_inn">
            	<div class="row">
                	<?php foreach($service_blocks as $service_blocks_data){ ?>
                        <div class="col-sm-3">
                            <div class="blog_block">
                                <div class="blog_block_inn">
                                    <span class="icon"><?php echo wp_get_attachment_image($service_blocks_data['icon'], ''); ?></span>
                                    <h4><?php echo $service_blocks_data['title']; ?></h4>
                                    <p><?php echo $service_blocks_data['text']; ?></p>
                                    <?php $service_blocks_data_button = $service_blocks_data['button']; if($service_blocks_data_button){ ?>
	                                    <a href="<?php echo $service_blocks_data_button['url']; ?>" target="<?php echo $service_blocks_data_button['target']; ?>" class="btn blue_btn"><?php echo $service_blocks_data_button['title']; ?></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <?php $our_customers = get_field('our_customers'); ?>
    <div id="img_desc">
    	<div class="container">	
        	<div class="img_desc_inn">
            	<div class="row v_flex">
                	<div class="col-sm-6">
                    	<div class="img">
                        	<?php echo wp_get_attachment_image($our_customers['image'], ''); ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                    	<div class="desc typography">
                        	<h2><?php echo $our_customers['title']; ?></h2>
                            <?php echo $our_customers['text']; ?>
                            <?php $our_customers_button = $our_customers['button']; if($our_customers_button){ ?>
	                            <a href="<?php echo $our_customers_button['url']; ?>" target="<?php echo $our_customers_button['target']; ?>" class="btn"><?php echo $our_customers_button['title']; ?></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $cta = get_field('cta'); ?>
    <div id="cta">
    	<div class="container">
        	<div class="cta_inn">
            	<h2><?php echo $cta['title']; ?></h2>
                <?php $cta_button = $cta['button']; if($cta_button){ ?>
					<a href="<?php echo $cta_button['url']; ?>" target="<?php echo $cta_button['target']; ?>"  class="btn orange_btn <?php echo $cta['button_class']; ?>"><?php echo $cta_button['title']; ?></a>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php $selected_customers = get_field('selected_customers'); ?>
    <div id="customers">
    	<div class="container">
        	<div class="customer_inn">
            	<h5 class="subtitle"><?php echo $selected_customers['subtitle']; ?></h5>
                <h2><?php echo $selected_customers['title']; ?></h2>
            </div>
            <div class="customer_slider">
				<div class="swiper-container">
                    <div class="swiper-wrapper">                    	  
                        <?php $customers = $selected_customers['customers']; foreach($customers as $customers_data){ ?>
                            <div class="swiper-slide">
                                <div class="customer_block">
                                    <div class="img"><?php echo wp_get_attachment_image($customers_data['image'], ''); ?></div>
                                    <div class="desc">
                                        <h4><?php echo $customers_data['title']; ?></h4>
                                        <span class="location"><?php echo $customers_data['location']; ?></span>
                                        <div class="control_btn">
                                        	<?php $hover_button = $customers_data['hover_button']; ?>
                                            <span><?php echo wp_get_attachment_image($customers_data['icon'], ''); ?></span>
                                            <?php if($hover_button){ ?>
	                                            <span class="cap_btn"><?php echo $hover_button['title']; ?></span>
                                            <?php } ?>
                                        </div>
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
    <?php if(!get_field('hide_features_count')) { ?>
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
    <?php } ?>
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