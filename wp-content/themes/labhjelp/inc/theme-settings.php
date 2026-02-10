<?php
/** 
 *
 * @package WordPress
 * @subpackage Custom
 * @since Custom 1.0
 */
 
// This theme uses title tag
add_theme_support( 'title-tag' );

// This theme uses post thumbnails
add_theme_support( 'post-thumbnails' );

// Add default posts and comments RSS feed links to head
add_theme_support( 'automatic-feed-links' );

// Filter do shortcode
add_filter( 'the_content', 'do_shortcode' );
add_filter( 'acf_the_content', 'do_shortcode' );

// Remove p tags on images and shortcodes
function remove_ptags_on_images_shortcodes($content) {
	$content = preg_replace('/<p>\s*(<a .*>)?\s*(<img .* \/>)\s*(<\/a>)?\s*<\/p>/iU', '\1\2\3', $content);
	$content = strtr($content, array('<p>[' => '[', ']</p>' => ']', ']<br />' => ']', ']<br>' => ']'));	
	return $content;
}
add_filter( 'the_content', 'remove_ptags_on_images_shortcodes', 30 );
add_filter( 'acf_the_content', 'remove_ptags_on_images_shortcodes', 30 );

// Remove special characters
function esc_char($string) {
	$string = str_replace('(0)', '', $string);
	$result = preg_replace('~[^a-zA-Z0-9]+~', '', $string);
	return $result;
}

// Remove resource hints and shortlink
remove_action( 'wp_head', 'wp_resource_hints', 2 );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );

// Remove wp version param from any enqueued scripts
function vc_remove_wp_ver_css_js( $src ) {
    if ( strpos( $src, 'ver=' ) )
        $src = remove_query_arg( 'ver', $src );
    return $src;
}
add_filter( 'style_loader_src', 'vc_remove_wp_ver_css_js', 9999 );
add_filter( 'script_loader_src', 'vc_remove_wp_ver_css_js', 9999 );

// Register custom post type
function create_post_type($post_type, $name, $slug) {
	$args = array(
		'labels'             => array( 'name' => $name, 'all_items' => __('All').' '.$name ),
		'public'             => true,
		'has_archive'        => true,
		'rewrite'            => array( 'slug' => $slug, 'with_front' => false ),	
		'menu_position'      => 5,	
		'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'revisions' )		
	);
	register_post_type( $post_type, $args );	
}

// Register custom taxonomy
function create_taxonomy($taxonomy, $name, $slug, $post_type, $hierarchical=true) {
	$args = array(
		'labels'            => array( 'name' => $name ),
		'show_admin_column' => true,
		'hierarchical'      => $hierarchical,
		'rewrite'           => array( 'slug' => $slug, 'with_front' => false, 'hierarchical' => true )
	);
	register_taxonomy( $taxonomy, $post_type, $args );
}

// ACF Setting
add_action('init', function () {
	if (function_exists('acf_add_options_page')) {
		acf_add_options_page();
	}
});
// Disable Gutenberg
add_filter('use_block_editor_for_post', '__return_false', 10);
add_filter('use_block_editor_for_post_type', '__return_false', 10);