<?php
/** 
 *
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */
 
// Theme Settings
require_once('inc/theme-settings.php');
 
// load custom scripts 
function custom_scripts(){
	wp_enqueue_style( 'fontawesome', 'https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,500,500i,600,600i,700,700i' );
	wp_enqueue_style( 'fontawesomegoogleapis', 'https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap' );
	wp_enqueue_style( 'grid', get_template_directory_uri() . '/css/grid.css' );
	wp_enqueue_style( 'common-style', get_template_directory_uri() . '/css/common.css' );
	wp_enqueue_style( 'style', get_template_directory_uri() . '/css/style.css' );
	wp_enqueue_style( 'responsive', get_template_directory_uri() . '/css/responsive.css' );
	wp_enqueue_style( 'swiper', get_template_directory_uri() . '/css/swiper.css' );
	
	wp_enqueue_script( 'jquery-ui', 'https://code.jquery.com/ui/1.13.2/jquery-ui.js', array( 'jquery' ) );
	wp_enqueue_script( 'swiper-js', get_template_directory_uri() . '/js/swiper.js', array( 'jquery' ) );
	wp_enqueue_script( 'jquery.matchHeight', get_template_directory_uri() . '/js/jquery.matchHeight.js', array( 'jquery' ) );
	wp_enqueue_script( 'scripts', get_template_directory_uri() . '/js/scripts.js', array( 'jquery' ) );
}
add_action( 'wp_enqueue_scripts', 'custom_scripts' );

// This theme uses wp_nav_menu() in one location.
register_nav_menus( array(
	'main-menu' => 'Main Menu',
	'footer-menu' => 'Footer Menu',
	'mega-menu' => 'Mega Menu',
) );

// Thumbnail sizes
add_image_size( 'extra_large', 1920, 1920, false );

add_filter( 'nav_menu_link_attributes', 'cfw_add_data_atts_to_nav', 10, 4 );
function cfw_add_data_atts_to_nav( $atts, $item, $args ) {
    $atts['data-scroll-nav'] = $item->scroll_id;
	$atts['class'] = 'nav-link';
    return $atts;
}

add_filter( 'body_class', 'custom_class' );
function custom_class( $classes ) {
	if ( is_front_page() ) {
        $classes[] = 'home';
    }
	return $classes;
}
// Suppress early translation load warnings for ACF and WPForms
add_action( 'after_setup_theme', function() {
	remove_action( 'after_setup_theme', 'acf_load_textdomain' );
	remove_action( 'plugins_loaded', 'acf_load_textdomain' );

	add_action( 'init', function() {
		load_plugin_textdomain( 'acf', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
		load_plugin_textdomain( 'wpforms-lite', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	});
});
