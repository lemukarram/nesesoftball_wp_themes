<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// Block direct access
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 *
 * Define constant
 *
 */

// Base URI
if ( ! defined( 'HORSENO_DIR_URI' ) ) {
    define('HORSENO_DIR_URI', get_parent_theme_file_uri().'/' );
}

// Assist URI
if ( ! defined( 'HORSENO_DIR_ASSIST_URI' ) ) {
    define( 'HORSENO_DIR_ASSIST_URI', get_theme_file_uri('/assets/') );
}


// Css File URI
if ( ! defined( 'HORSENO_DIR_CSS_URI' ) ) {
    define( 'HORSENO_DIR_CSS_URI', get_theme_file_uri('/assets/css/') );
}

// Skin Css File
if ( ! defined( 'HORSENO_DIR_SKIN_CSS_URI' ) ) {
    define( 'HORSENO_DIR_SKIN_CSS_URI', get_theme_file_uri('/assets/css/skins/') );
}


// Js File URI
if (!defined('HORSENO_DIR_JS_URI')) {
    define('HORSENO_DIR_JS_URI', get_theme_file_uri('/assets/js/'));
}


// External PLugin File URI
if (!defined('HORSENO_DIR_PLUGIN_URI')) {
    define('HORSENO_DIR_PLUGIN_URI', get_theme_file_uri( '/assets/plugins/'));
}

// Base Directory
if (!defined('HORSENO_DIR_PATH')) {
    define('HORSENO_DIR_PATH', get_parent_theme_file_path() . '/');
}

//Inc Folder Directory
if (!defined('HORSENO_DIR_PATH_INC')) {
    define('HORSENO_DIR_PATH_INC', HORSENO_DIR_PATH . 'inc/');
}

//HORSENO framework Folder Directory
if (!defined('HORSENO_DIR_PATH_FRAM')) {
    define('HORSENO_DIR_PATH_FRAM', HORSENO_DIR_PATH_INC . 'horseno-framework/');
}

//Classes Folder Directory
if (!defined('HORSENO_DIR_PATH_CLASSES')) {
    define('HORSENO_DIR_PATH_CLASSES', HORSENO_DIR_PATH_INC . 'classes/');
}

//Hooks Folder Directory
if (!defined('HORSENO_DIR_PATH_HOOKS')) {
    define('HORSENO_DIR_PATH_HOOKS', HORSENO_DIR_PATH_INC . 'hooks/');
}

//Demo Data Folder Directory Path
if( !defined( 'HORSENO_DEMO_DIR_PATH' ) ){
    define( 'HORSENO_DEMO_DIR_PATH', HORSENO_DIR_PATH_INC.'demo-data/' );
}
    
//Demo Data Folder Directory URI
if( !defined( 'HORSENO_DEMO_DIR_URI' ) ){
    define( 'HORSENO_DEMO_DIR_URI', HORSENO_DIR_URI.'inc/demo-data/' );
}