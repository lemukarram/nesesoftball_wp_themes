<?php
/*
 * This is the child theme for Horseno theme, generated with Generate Child Theme plugin by catchthemes.
 *
 * (Please see https://developer.wordpress.org/themes/advanced-topics/child-themes/#how-to-create-a-child-theme)
 */
 
require_once("blocks/sports-team/sports-team.php");
require_once get_stylesheet_directory() . '/blocks/simple-heading/simple-heading.php';
 
add_action( 'wp_enqueue_scripts', 'horseno_child_enqueue_styles' );
function horseno_child_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('parent-style')
    );
}


/* ----------------------------------------------------------------------------------- */
/* NSS Shortcode Files */
/* ----------------------------------------------------------------------------------- */
if ( file_exists( ABSPATH . 'wp-content/themes/ness/season/standings_v2.php' ) )
	include( ABSPATH . 'wp-content/themes/ness/season/standings_v2.php' );
if ( file_exists( ABSPATH . 'wp-content/themes/ness/season/games.php' ) )
	include( ABSPATH . 'wp-content/themes/ness/season/games.php' );
if ( file_exists( ABSPATH . 'wp-content/themes/ness/assignment/undrafted-players.php' ) )
	include( ABSPATH . 'wp-content/themes/ness/assignment/undrafted-players.php' );
if ( file_exists( ABSPATH . 'wp-content/themes/ness/registration/registration-count.php' ) )
	include( ABSPATH . 'wp-content/themes/ness/registration/registration-count.php' );

/*
 * Your code goes below
 */
// Team Info Block directly in child theme
function team_info_block_register() {
    wp_register_script(
        'team-info-block-editor',
        get_stylesheet_directory_uri() . '/team-info-block/index.js',
        array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components' ),
        filemtime( get_stylesheet_directory() . '/team-info-block/index.js' )
    );

    register_block_type( 'custom/team-info', array(
        'editor_script' => 'team-info-block-editor',
    ) );
}
add_action( 'init', 'team_info_block_register' );

add_action('wp_loaded', function() {
    if (function_exists('wp_get_registered_block_types')) {
        error_log(print_r(wp_get_registered_block_types(), true));
    } else {
        error_log('wp_get_registered_block_types not available yet');
    }
});

