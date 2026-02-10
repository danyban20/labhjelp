<?php
/**
 * Template Name: Contact us Page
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
    <?php $contact_info = get_field('contact_info'); ?>
    <div id="content" class="contact_wrap">
    	<div class="container">
        	<div class="cont_inn">
                <div class="logo_tagline">
                    <div class="logo_img"><a href="/"><?php echo wp_get_attachment_image($contact_info['logo'], ''); ?></a></div>
                    <div class="tagline"><?php echo $contact_info['title']; ?></div>
                </div>
                <div class="row">
                	<?php $info = $contact_info['info']; foreach($info as $info_data){ ?>
                        <div class="col-sm-4">
                            <div class="cont_info_block">
                                <span class="icon"><?php echo wp_get_attachment_image($info_data['icon'], ''); ?></span>
                                <h5><?php echo $info_data['label']; ?></h5>
                                <?php $link = $info_data['link']; if($link){ ?>
                                	<p><a href="<?php echo $link['url']; ?>" target="<?php echo $link['target']; ?>"><?php echo $link['title']; ?></a></p>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div class="cont_form">
        			<h3><?php echo $contact_info['form_title']; ?></h3>
					<?php echo do_shortcode($contact_info['form_shortcode']); ?>
                </div>
            </div>
        </div>
    </div>
    <div id="map">
    	<?php echo $contact_info['map']; ?>
    </div>

<?php endwhile; // end of the loop. ?>

<?php get_footer(); ?>