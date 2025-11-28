<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue scripts and styles.
 */
function horseno_essential_scripts() {

	wp_enqueue_style( 'horseno-style', get_stylesheet_uri() ,array(), wp_get_theme()->get( 'Version' ) );

    // google font
    wp_enqueue_style( 'horseno-fonts', horseno_google_fonts() ,array(), wp_get_theme()->get( 'Version' ) );

    // Font Awesome Five
    wp_enqueue_style( 'fontawesome', get_theme_file_uri( '/assets/css/fontawesome.min.css' ) ,array(), '5.9.0' );

    wp_enqueue_style( 'bootstrap', get_theme_file_uri( '/assets/css/bootstrap.min.css' ) ,array(), '4.3.1' );

    wp_enqueue_style( 'nice-select', get_theme_file_uri( '/assets/css/nice-select.min.css' ) ,array(), '4.3.1' );
    
    // Slick css
    wp_enqueue_style( 'slick', get_theme_file_uri( '/assets/css/slick.min.css' ) ,array(), '4.0.13' );

    // Bootstrap Min

    // Magnific Popup
    wp_enqueue_style( 'magnific-popup', get_theme_file_uri( '/assets/css/magnific-popup.min.css' ), array(), '1.0' );

     // twentytwenty Filter
    wp_enqueue_style( 'twentytwenty', get_theme_file_uri( '/assets/css/twentytwenty.css' ), array(), '1.0' );

    // horseno app style
    wp_enqueue_style( 'horseno-main-style', get_theme_file_uri('/assets/css/style.css') ,array(), time() );

    // Load Js

    // Bootstrap
    wp_enqueue_script( 'bootstrap', get_theme_file_uri( '/assets/js/bootstrap.min.js' ), array( 'jquery' ), '4.3.1', true );

    wp_enqueue_script( 'nice-select', get_theme_file_uri( '/assets/js/jquery.nice-select.min.js' ), array( 'jquery' ), '4.3.1', true );

    // Slick
    wp_enqueue_script( 'slick', get_theme_file_uri( '/assets/js/slick.min.js' ), array('jquery'), '1.0.0', true );

    // magnific popup
    wp_enqueue_script( 'magnific-popup', get_theme_file_uri( '/assets/js/jquery.magnific-popup.min.js' ), array('jquery'), '1.0.0', true );

    // Isotope
    wp_enqueue_script( 'isototpe-pkgd', get_theme_file_uri( '/assets/js/isotope.pkgd.min.js' ), array( 'jquery' ), '1.0.0', true );

    // Isotope Imagesloaded
    wp_enqueue_script( 'imagesloaded' );

    wp_enqueue_script('gsap', get_theme_file_uri('/assets/js/gsap.min.js'), array('jquery'), '3.11.4', true);
    wp_enqueue_script('gsap-scroll-to-plugin', get_theme_file_uri('/assets/js/gsap-scroll-to-plugin.js'), array('jquery'), '3.12.2', true);
    wp_enqueue_script('gsap-text-animation', get_theme_file_uri('/assets/js/gsap-text-animation.js'), array('jquery'), '3.12.2', true);
    wp_enqueue_script('ScrollTrigger', get_theme_file_uri('/assets/js/ScrollTrigger.min.js'), array('jquery'), '3.12.2', true);
    wp_enqueue_script('SplitText', get_theme_file_uri('/assets/js/SplitText.js'), array('jquery'), '3.12.2', true);
    wp_enqueue_script('lenis', get_theme_file_uri('/assets/js/lenis.min.js'), array('jquery'), '3.12.2', true);

    // wow script
    wp_enqueue_script( 'horseno-wow', get_theme_file_uri( '/assets/js/wow.min.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    wp_enqueue_script( 'event-move-js', get_theme_file_uri( '/assets/js/jquery.event.move.js' ), array('jquery'), '1.0.0', true );
    wp_enqueue_script( 'twentytwenty-js', get_theme_file_uri( '/assets/js/jquery.twentytwenty.js' ), array('jquery'), '1.0.0', true );

    // main script
    wp_enqueue_script( 'horseno-main-script', get_theme_file_uri( '/assets/js/main.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    // comment reply
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'horseno_essential_scripts',99 );


function horseno_block_editor_assets( ) {
    // Add custom fonts.
	wp_enqueue_style( 'horseno-editor-fonts', horseno_google_fonts(), array(), null );
}

add_action( 'enqueue_block_editor_assets', 'horseno_block_editor_assets' );
 
function horseno_google_fonts() {
    $font_families = array(
        'Poppins:200,300,400,500,600,700,800,900',
        'Unbounded:200,300,400,500,600,700,800,900',
    );

    $familyArgs = array(
        'family' => urlencode( implode( '|', $font_families ) ),
        'subset' => urlencode( 'latin,latin-ext' ),
    );

    $fontUrl = add_query_arg( $familyArgs, '//fonts.googleapis.com/css' );

    return esc_url_raw( $fontUrl );
}