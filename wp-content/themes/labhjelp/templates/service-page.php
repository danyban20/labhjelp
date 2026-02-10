<?php
/**
 * Template Name: Service Page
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
    <div id="content" class="service_1">
    	<div class="container">
        	<div class="row">
            	<div class="col-sm-4">
                	<div class="ser_leftbar">
                    	<div class="sertab">
                        	<ul>
                            	<?php $tab_content_bolcks = get_field('tab_content_bolcks'); $i=1; foreach($tab_content_bolcks as $tab_content_bolcks_data){ ?>
	                            	<li><a href="#ser_tab_content_<?php echo $i; ?>" <?php if($i==1){ ?>class="active"<?php } ?>><?php echo $tab_content_bolcks_data['title']; ?></a></li>
                                <?php $i++; } ?>
                            </ul>
                        </div>
                        <?php $sidebar = get_field('sidebar'); ?>
                        <div class="ser_add">
                        	<h3><?php echo $sidebar['title']; ?></h3>
                            <?php $sidebar_button = $sidebar['button']; if($sidebar_button){ ?>
	                            <a href="<?php echo $sidebar_button['url']; ?>" target="<?php echo $sidebar_button['target']; ?>" class="btn blue_btn"><?php echo $sidebar_button['title']; ?></a>
                            <?php } ?>
                            <div class="img"><?php echo wp_get_attachment_image($sidebar['image'], ''); ?></div>
                            <div class="ser_logo_img"><?php echo wp_get_attachment_image($sidebar['logo'], ''); ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8">
                	<div class="ser_rightbar">                       
                        <?php $i=1; while ( have_rows('tab_content_bolcks') ) { the_row(); ?>
                            <div class="ser_tab_content typography <?php if($i==1){ ?>tab_content_active<?php } ?>" id="ser_tab_content_<?php echo $i; ?>">
								<?php if(get_sub_field('top_image')) { ?>
                                    <div class="full_img">
                                        <?php echo wp_get_attachment_image(get_sub_field('top_image'), ''); ?>
                                    </div>
                                <?php } ?>                                
                                <?php if(get_sub_field('long_title')) { ?>
                                	<h3><?php the_sub_field('long_title'); ?></h3>
                                <?php } else { ?>
                                	<h3><?php the_sub_field('title'); ?></h3>
                                <?php } ?>                                
                            	<?php while ( have_rows('content_bolcks') ) { the_row(); ?>
                                	<?php if( get_row_layout() == 'image' ){ ?>
                                        <div class="full_img">
                                            <?php echo wp_get_attachment_image(get_sub_field('image'), ''); ?>
                                        </div>
                                	<?php } ?>
                                    <?php if( get_row_layout() == 'title' ){ ?>
                                    	<h3><?php the_sub_field('title'); ?></h3>
                                    <?php } ?>
                                    <?php if( get_row_layout() == 'text' ){ ?>
                                    	<?php the_sub_field('text'); ?>
                                    <?php } ?>
                                    <?php if( get_row_layout() == 'image_image' ){ ?>
                                    	<div class="two_img_block">
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <div class="img"><?php echo wp_get_attachment_image(get_sub_field('first_image'), ''); ?></div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="img"><?php echo wp_get_attachment_image(get_sub_field('second_image'), ''); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>                                
                            	<?php } ?>
                            </div>
                        <?php $i++; } ?>
                        <?php $faqs = get_field('faqs'); ?>
                        <div class="acc_wrap">    
                            <h3><?php echo $faqs['title']; ?></h3>
                            <?php echo $faqs['text']; ?>
                            <div class="accordion">
                                <?php $faq_data = $faqs['faq']; foreach($faq_data as $faq_data_new){ ?>
                                  <h3><?php echo $faq_data_new['title']; ?></h3>
                                  <div>
                                    <?php echo $faq_data_new['text']; ?>
                                  </div>
                                <?php } ?>
                            </div>
                    	</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $contact_form = get_field('contact_form'); ?>
    <div id="que_form">
    	<div class="container">
            <h3><?php echo $contact_form['title']; ?></h3>
            <div class="que_form_inn">
            	<?php echo do_shortcode($contact_form['form_shortcode']); ?>
            </div>
        </div>
    </div>

<?php endwhile; // end of the loop. ?>

<?php get_footer(); ?>