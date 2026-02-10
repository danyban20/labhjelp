
<?php
global $post;

// 1. Find the specific shortcode tag and capture its attribute string
if ( preg_match( '/\[wcrm_leadgenerator([^\]]*)\]/', $post->post_content, $match ) ) {

	// 2. Parse attributes into an array
	$atts = shortcode_parse_atts( $match[1] );

	// 3. Get the id if it exists
	$id = isset( $atts['id'] ) ? (int) $atts['id'] : 0;


	$template = get_post_meta($id,'template',true);
	if($template != ''){
		include('leadgenerator-templates/'.$template.'.php');
	}
}


