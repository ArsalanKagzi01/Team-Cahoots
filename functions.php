<?php
//* Start the engine
include_once( get_template_directory() . '/lib/init.php' );

//* Setup Theme
include_once( get_stylesheet_directory() . '/lib/theme-defaults.php' );

//* Set Localization (do not remove)
load_child_theme_textdomain( 'parallax', apply_filters( 'child_theme_textdomain', get_stylesheet_directory() . '/languages', 'parallax' ) );

//* Add Image upload to WordPress Theme Customizer
add_action( 'customize_register', 'parallax_customizer' );
function parallax_customizer(){
	require_once( get_stylesheet_directory() . '/lib/customize.php' );
}

//* Include Section Image CSS
include_once( get_stylesheet_directory() . '/lib/output.php' );

global $blogurl;
$blogurl = get_stylesheet_directory_uri();

//* Enqueue scripts and styles
add_action( 'wp_enqueue_scripts', 'parallax_enqueue_scripts_styles' );
function parallax_enqueue_scripts_styles() {
	// Styles
	wp_enqueue_style( 'dashicons' );
	wp_enqueue_style( 'customcss', get_stylesheet_directory_uri() . '/customstyles.css?v=1', array() );
	wp_enqueue_style( 'mediaqueries', get_stylesheet_directory_uri() . '/mediaqueries.css?v=1', array() );
	wp_enqueue_style( 'responsive-menu-css', get_stylesheet_directory_uri() . '/js/responsive-menu/responsive-menu.css', array() );
	wp_enqueue_style( 'fontawesomecss', get_stylesheet_directory_uri() . '/fonts/css/font-awesome.min.css', array() );
	wp_enqueue_style( 'fancyBox-css', get_stylesheet_directory_uri() . '/js/fancy/jquery.fancybox.css', array() );

	// Scripts
	wp_enqueue_script( 'responsive-menu-js', get_stylesheet_directory_uri() . '/js/responsive-menu/responsive-menu.js', array( 'jquery' ), '1.0.0' );
	wp_enqueue_script( 'fancyBox-js', get_bloginfo( 'stylesheet_directory' ) . '/js/fancy/jquery.fancybox.js', array( 'jquery' ), '1.0.0', true );
}

//* Home Page Specific - Enqueue scripts and styles 
function mytheme_enqueue_front_page_scripts() {
    if( is_front_page() )
    {
        wp_enqueue_style( 'owlcarouselcss', get_stylesheet_directory_uri() . '/js/owl-carousel/owl.carousel.css', array() );
		wp_enqueue_style( 'owlcarouseltheme', get_stylesheet_directory_uri() . '/js/owl-carousel/owl.theme.default.min.css', array() );
		wp_enqueue_script( 'owlcarousel', get_stylesheet_directory_uri() . '/js/owl-carousel/owl.carousel.min.js', array('jquery') );
		wp_enqueue_script( 'owlcarouselcustomhoverscript', get_stylesheet_directory_uri() . '/js/scripts.js', array() );
    }
}
add_action( 'wp_enqueue_scripts', 'mytheme_enqueue_front_page_scripts' );

//* Add HTML5 markup structure
add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

//* Add viewport meta tag for mobile browsers
add_theme_support( 'genesis-responsive-viewport' );

// Add Search to Primary Nav
//add_filter( 'genesis_header', 'genesis_search_primary_nav_menu', 10 );
function genesis_search_primary_nav_menu( $menu ){
    locate_template( array( 'searchform-header.php' ), true );
}

//* Add support for structural wraps
add_theme_support( 'genesis-structural-wraps', array(
	'header',
	'subnav',
	'footer-widgets',
	'footer',
) );

// Add Read More Link to Excerpts
add_filter('excerpt_more', 'get_read_more_link');
add_filter( 'the_content_more_link', 'get_read_more_link' );
function get_read_more_link() {
   return '...&nbsp;<a class="readmore" href="' . get_permalink() . '">Read&nbsp;More &raquo;</a>';
}

//* Add support for 4-column footer widgets
add_theme_support( 'genesis-footer-widgets', 2 );

// Relocate Footer
remove_action( 'genesis_before_footer', 'genesis_footer_widget_areas' );
add_action( 'genesis_footer', 'genesis_footer_widget_areas', 5 );

//* Customize the entry meta in the entry header (requires HTML5 theme support)
add_filter( 'genesis_post_info', 'sp_post_info_filter' );
function sp_post_info_filter($post_info) {
	$post_info = '[post_date] [post_comments] [post_edit]';
	return $post_info;
}

//* Remove breadcrumbs and reposition them
remove_action( 'genesis_before_loop', 'genesis_do_breadcrumbs' );
//add_action( 'genesis_entry_header', 'genesis_do_breadcrumbs' );

// Widget - Latest News on home page
genesis_register_sidebar( array(
	'id'			=> 'home-latest-news',
	'name'			=> __( 'Latest News on Home Page', 'thrive' ),
	'description'	=> __( 'This is latest news home page widget', 'thrive' ),
) );

// Blog Widgets
genesis_register_sidebar( array(
	'id'			=> 'blog-sidebar',
	'name'			=> __( 'Blog Widgets', 'thrive' ),
	'description'	=> __( 'This is latest news widget', 'thrive' ),
) );

// Add Header Links Widget to Header
//add_action( 'genesis_before', 'header_widget', 1 );
	function header_widget() {
	if (is_active_sidebar( 'header-links' ) ) {
 	genesis_widget_area( 'header-links', array(
		'before' => '<div class="header-links">',
		'after'  => '</div>',
	) );
}}

// Unregister unused sidebar
//unregister_sidebar( 'header-right' );

// Previous / Next Post Navigation Filter For Genesis Pagination
add_filter( 'genesis_prev_link_text', 'gt_review_prev_link_text' );
function gt_review_prev_link_text() {
        $prevlink = '&laquo;';
        return $prevlink;
}
add_filter( 'genesis_next_link_text', 'gt_review_next_link_text' );
function gt_review_next_link_text() {
        $nextlink = '&raquo;';
        return $nextlink;
}

/* Custom backgrounds based on featured images for pages */
// Default Background
    $default_bg = get_field( "default_page_header_background", 4 );
	// Custom function for getting background images
	function custom_background_image($postID = "") {
		// Variables
		global $default_bg;
		global $postID;
		
		$currentID = get_the_ID();
		//echo 'Current'.$currentID.'</br>';
		$blogID = get_option( 'page_for_posts');
		//echo 'Blog'.$blogID.'</br>';
		$parentID = wp_get_post_parent_id( $currentID );
		//echo 'Parent'.$parentID.'</br>';

		// is_home detects if you're on the blog page- must be set in admin area
		if( is_home() ) {
			$currentID = $blogID;
		} 
		// Else if post page, set ID to BlogID.
		elseif( is_home() || is_single() || is_archive() ) {
			$currentID = $blogID;
		}

		// Try to get custom background based on current page/post
		$currentBackground = wp_get_attachment_image_src(get_post_thumbnail_id($currentID), 'subpage-header');
		//Current page/post has no custom background loaded
		if(!$currentBackground) {
			// Find blog ID
			$blog_page = get_page_by_path($blog_slug, OBJECT, 'page');
			if ($blog_page) {
				$blogID = $blogID;
				$currentID = $blogID;
			}
			// Else if post page, set ID to BlogID.
			elseif(is_single() || is_archive()) {
				$currentID = $blogID; 
			}

			// Current page has a parent
			if($parentID) {
				// Try to get parents custom background
				$parent_background = wp_get_attachment_image_src(get_post_thumbnail_id($parentID), 'subpage-header');
				// Set parent background if it exists
				if($parent_background) {
					$background_image = $parent_background[0];
				}
				// Set default background
				else {
					$background_image = $default_bg;
				}
			}
			// NO parent or no parent background: set default bg.
			else {
				$background_image = $default_bg;
			}
		}
		// Current Page has a custom background: use that
		else {
			$background_image = $currentBackground[0];
		}
		return $background_image;
	}

/* Changing the Copyright text */
function genesischild_footer_creds_text () {
	global $blogurl;
 	echo '<div class="regular-links">
			 <a href="/privacy-policy/">Privacy Policy</a> <span class="pipesign">&ndash;</span>  <a href="/terms-of-service/">Terms of Service</a> <span class="pipesign">&ndash;</span> <a class="calltoaction-support" href="/contact-support/contact-us/">Contact &amp; Support</a> <span class="pipesign">&ndash;</span> <a href="/contact-support/faq/">FAQ</a> <span class="pipesign">&ndash;</span>  <a href="/site-map/">Site Map</a>    
		  </div>
		  <div class="clearboth copy-line">
 			<div class="copyright first">
 				<p><span id="copy">Copyright &copy; '. date("Y") .' Team Cahoots, LLC. All Rights Reserved - Based in Austin TX</span> <span class="format-pipe">-</span>
	 			</p>
 			</div>
			<div class="credits">
 				<span>Site by</span>
 				<a target="_blank" href="http://thrivenetmarketing.com/">
 					<img class="svg" src="'.  $blogurl . '/images/thrive-logo.png" alt="Thrive Internet Marketing - Arlington, TX Web Design & SEO">
 				</a>
 			</div>
			<p class="permission">CAHOOTS is a trademark of Team Cahoots LLC and may not be used without prior, express written permission.</p>
 		  </div>';
}
add_filter( 'genesis_footer_creds_text', 'genesischild_footer_creds_text' );


//* Reposition the primary navigation menu
remove_action( 'genesis_after_header', 'genesis_do_nav' );
add_action( 'genesis_header', 'genesis_do_nav', 12 );

// Genesis Post Widget
add_image_size( 'Genesis-post-thumbnail', 215, 143, true );

// Button Shortcode for posts
function download_button($atts, $content = null) {
 extract( shortcode_atts( array(
          'url' => '#'
), $atts ) );
return '<a href="'.$url.'" class="button"><span>' . do_shortcode($content) . '</span></a>';
}
add_shortcode('button', 'download_button');

//* Include Custom banner for home and subpages
add_action( 'genesis_after_header', 'banner' );

function banner() {

 if (is_front_page()) {  
		require(CHILD_DIR.'/home-banner.php');
	 }
}

//Prevent span tags from being removed
function myextensionTinyMCE($init) {
    // Command separated string of extended elements
    $ext = 'span[id|name|class|style]';

    // Add to extended_valid_elements if it alreay exists
    if ( isset( $init['extended_valid_elements'] ) ) {
        $init['extended_valid_elements'] .= ',' . $ext;
    } else {
        $init['extended_valid_elements'] = $ext;
    }

    // Super important: return $init!
    return $init;
}
add_filter('tiny_mce_before_init', 'myextensionTinyMCE' );

//Replace the default favicon with our own.
add_filter( 'genesis_pre_load_favicon', 'xcl_genesis_pre_load_favicon' );
function xcl_genesis_pre_load_favicon() {
	return get_stylesheet_directory_uri() . '/images/favicon.ico';
}

// Apply ID to footer Element
add_filter( 'genesis_attr_site-footer', 'thrive_primary_footer_id' );
function thrive_primary_footer_id( $attributes ) {
 
 $attributes['id'] = 'contactsupport';
 return $attributes;
}

// Apply ID to Header Element
add_filter( 'genesis_attr_site-header', 'thrive_primary_header_id' );
function thrive_primary_header_id( $attributes ) {
 
 $attributes['id'] = 'fixedheader';
 return $attributes;
}

// Gravity Forms confirmation anchor on a specific form. Notes: Replace anchor_# with desired form ID
add_filter( 'gform_confirmation_anchor_1', '__return_false' );
add_filter( 'gform_confirmation_anchor_2', '__return_false' );
add_filter( 'gform_confirmation_anchor_3', '__return_true' );
add_filter( 'gform_confirmation_anchor_4', '__return_true' );
add_filter( 'gform_confirmation_anchor_5', '__return_true' );
add_filter( 'gform_confirmation_anchor_6', '__return_true' );


// Set scroll distance (to avoid a fixed header)
add_filter('gform_confirmation_anchor', function() {
    return 20;
});
