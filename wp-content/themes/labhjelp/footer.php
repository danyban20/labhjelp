<?php
/**
 *
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */
?>	

	<?php $footer = get_field('footer','option'); ?>
	<div id="footer">
    	<div class="f_top">
        	<div class="container">
            	<div class="f_top_inn">
                	<div class="row">
                    	<?php $contact_info = $footer['contact_info']; foreach($contact_info as $contact_info_data){ ?>
	                    	<div class="col-sm-4">
                                <div class="f_top_info ">
                                    <span class="icon"><?php echo wp_get_attachment_image($contact_info_data['icon'], ''); ?></span>
                                    <?php echo $contact_info_data['label']; ?>
                                    <br><?php $link = $contact_info_data['link']; 
                                    if($link){ ?><a href="<?php echo $link['url']; ?>" class="ser_btn"><?php echo $link['title']; ?></a><?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="f_mid">
        	<div class="container">
            	<div class="f_mid_inn">
                    <div class="f_logo"><a href="/"><?php echo wp_get_attachment_image($footer['logo'], ''); ?></a></div>
                    <div class="f_tagline"><?php echo $footer['title']; ?></div>
                    <div class="certificate_images">
                    	<?php $logos_footer = $footer['logos']; foreach($logos_footer as $logos_footer_data){ ?>
	                        <div class="img"><?php echo wp_get_attachment_image($logos_footer_data['logo'], ''); ?></div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="f_bot">
        	<div class="container">
            	<div class="f_bot_inn">
                	<p><?php echo $footer['copyright']; ?></p>
                    <?php wp_nav_menu( array( 'theme_location' => 'footer-menu', 'container' => '' ) ); ?>
                </div>
            </div>
        </div>
    </div>

<?php wp_footer(); ?>

</body>
</html>