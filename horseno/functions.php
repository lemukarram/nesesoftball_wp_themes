<?php

/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// Block direct access
if (! defined('ABSPATH')) {
    exit;
}

/**
 * Include File
 *
 */

// Constants
require_once get_parent_theme_file_path() . '/inc/horseno-constants.php';

//theme setup
require_once HORSENO_DIR_PATH_INC . 'theme-setup.php';

//essential scripts
require_once HORSENO_DIR_PATH_INC . 'essential-scripts.php';

// Woo Hooks
require_once HORSENO_DIR_PATH_INC . 'woo-hooks/horseno-woo-hooks.php';

// Woo Hooks Functions
require_once HORSENO_DIR_PATH_INC . 'woo-hooks/horseno-woo-hooks-functions.php';

// plugin activation
require_once HORSENO_DIR_PATH_INC . 'horseno-framework/plugins-activation/horseno-active-plugins.php';

// meta options
require_once HORSENO_DIR_PATH_INC . 'horseno-framework/horseno-meta/horseno-config.php';

// page breadcrumbs
require_once HORSENO_DIR_PATH_INC . 'horseno-breadcrumbs.php';

// sidebar register
require_once HORSENO_DIR_PATH_INC . 'horseno-widgets-reg.php';

//horseno elementor integration
require_once HORSENO_DIR_PATH_INC . 'horseno-elementor-integration.php';

//essential functions
require_once HORSENO_DIR_PATH_INC . 'horseno-functions.php';

// theme dynamic css
require_once HORSENO_DIR_PATH_INC . 'horseno-commoncss.php';

// helper function
require_once HORSENO_DIR_PATH_INC . 'wp-html-helper.php';

// Demo Data
require_once HORSENO_DEMO_DIR_PATH . 'demo-import.php';

// pagination
require_once HORSENO_DIR_PATH_INC . 'wp_bootstrap_pagination.php';


add_action('after_setup_theme', 'horseno_theme_setup');

function horseno_theme_setup() {
    // horseno options
    require_once HORSENO_DIR_PATH_INC . 'horseno-framework/horseno-options/horseno-options.php';
}

// hooks
require_once HORSENO_DIR_PATH_HOOKS . 'hooks.php';

// hooks funtion
require_once HORSENO_DIR_PATH_HOOKS . 'hooks-functions.php';

//essential scripts
require_once HORSENO_DIR_PATH_INC . 'class-navwalker.php';
