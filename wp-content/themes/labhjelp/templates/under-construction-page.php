<?php
/**
 * Template Name: Under Construction
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */

get_header(); ?>

<?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>    

	<?php $under_construction = get_field('under_construction'); ?>
	<div id="under_development">
    	<div class="container">
        	<div class="row v_flex">
            	<div class="col-sm-4">
                	<div class="desc">
                    	<h1><?php echo $under_construction['title']; ?></h1>
                        <?php echo $under_construction['text']; ?>
                        <?php $button = $under_construction['button']; if($button){ ?>
	                        <a href="<?php echo $button['url']; ?>" target="<?php echo $button['target']; ?>" class="btn"><?php echo $button['title']; ?></a>
                        <?php } ?>
                    </div>
                </div>
                <div class="col-sm-8">
                	<div class="img right_outside">
                        <?php echo wp_get_attachment_image($under_construction['image'], ''); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php endwhile; // end of the loop. ?>

<?php get_footer(); ?>