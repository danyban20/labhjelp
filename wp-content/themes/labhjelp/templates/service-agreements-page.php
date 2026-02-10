<?php
/**
 * Template Name: Service Agreements Page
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
    <div id="content" class="service_2">
    	<div class="container">
        	<?php $operation_and_maintenance = get_field('operation_and_maintenance'); ?>
        	<div class="ser_top">
            	<h3><?php echo $operation_and_maintenance['title']; ?></h3>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="ser_top_left">
                        	<div class="desc">
                                <?php echo $operation_and_maintenance['text']; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="accordion accordion_2">
                        	<?php $operation_and_maintenance_points = $operation_and_maintenance['operation_and_maintenance_points']; foreach($operation_and_maintenance_points as $operation_and_maintenance_points_data){ ?>
                              <h3><?php echo $operation_and_maintenance_points_data['title']; ?></h3>
                              <div>
                              	<?php echo $operation_and_maintenance_points_data['text']; ?>
                              </div>
                          	<?php } ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php $our_service_agreement = get_field('our_service_agreement'); ?>
            <div class="choose_service">
            	<h3><?php echo $our_service_agreement['title']; ?></h3>
                <div class="row">
                	<?php $our_services = $our_service_agreement['our_services']; $i=1; foreach($our_services as $our_services_data){ ?>
                        <div class="col-sm-4">
                            <div class="choose_service_block basic_ser_<?php echo $i; ?>">
                                <div class="top_title">
                                    <h3><?php echo $our_services_data['title']; ?></h3>
                                    <span class="icon"><?php echo wp_get_attachment_image($our_services_data['icon'], ''); ?></span>
                                </div>
                                <div class="desc">
                                    <div class="price"><strong><?php echo $our_services_data['price']; ?> </strong><?php echo $our_services_data['price_text']; ?></div>
                                    <ul>
                                    	<?php $points = $our_services_data['points']; foreach($points as $points_data){ ?>
                                        	<?php $yesno = $points_data['yesno']; ?>
	                                        <li><span><?php if($yesno){ ?><img src="<?php bloginfo('template_url'); ?>/images/check_3.svg" alt="Yes"><?php }else{ ?><img src="<?php bloginfo('template_url'); ?>/images/cross.svg" alt="No"><?php } ?></span><?php echo $points_data['point']; ?></li>
                                        <?php } ?>
                                    </ul>
                                    <?php $our_services_data_button = $our_services_data['button']; if($our_services_data_button){ ?>
	                                    <a href="<?php echo $our_services_data_button['url']; ?>" target="<?php echo $our_services_data_button['target']; ?>" class="btn"><?php echo $our_services_data_button['title']; ?></a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php $i++; } ?>
                </div>
            </div>
        </div>
        <?php $our_customers_say = get_field('our_customers_say'); ?>
        <div id="customers_quote">
            <div class="container">
                <div class="customer_inn">
                    <h5 class="subtitle"><?php echo $our_customers_say['subtitle']; ?></h5>
                    <h3><?php echo $our_customers_say['title']; ?></h3>
                </div>
                <div class="customer_slider_2">
                    <div class="swiper-container">
                        <div class="swiper-wrapper">
                        	<?php $customers = $our_customers_say['customers']; foreach($customers as $customers_data){ ?>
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
        <?php $typical_questions = get_field('typical_questions'); ?>
        <div class="typical_que">
        	<div class="container">
            	<div class="typical_que_inn">
                    <h3><?php echo $typical_questions['title']; ?></h3>
                    <?php echo $typical_questions['text']; ?>
                    <div class="accordion">
                    	<?php $questions = $typical_questions['questions']; foreach($questions as $questions_data){ ?>
                          <h3><?php echo $questions_data['title']; ?></h3>
                          <div>
                            <?php echo $questions_data['text']; ?>
                          </div>
                      	<?php } ?>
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