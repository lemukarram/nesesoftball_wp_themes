<?php
// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
    exit( );
}
/**
 * @Packge    : horseno
 * @version   : 1.0
 * @Author    : Vecurosoft
 * @Author URI: https://www.vecurosoft.com/
 */
 
// demo import file
function horseno_import_files() {

	$demoImg = '<img src="'. HORSENO_DEMO_DIR_URI  .'screen-image.jpg" alt="'.esc_attr__('Demo Preview Imgae','horseno').'" />';
    return array(
        array(
            'import_file_name'             => esc_html__('Horseno Demo','horseno'),
            'local_import_file'            =>  HORSENO_DEMO_DIR_PATH  . 'horseno-demo.xml',
            'local_import_widget_file'     =>  HORSENO_DEMO_DIR_PATH  . 'horseno-widgets-demo.json',
            'local_import_redux'           => array(
                array(
                    'file_path'   =>  HORSENO_DEMO_DIR_PATH . 'redux_options_demo.json',
                    'option_name' => 'horseno_opt',
                ),
            ),
			'import_notice'=> esc_html__('Please keep patients while importing sample data.', 'horseno'),
        ),
    );
}
add_filter( 'pt-ocdi/import_files', 'horseno_import_files' );

// demo import setup
function horseno_after_import_setup() {
	// Assign menus to their locations.
	$main_menu   = get_term_by( 'name', 'Main Menu', 'nav_menu' );

	set_theme_mod( 'nav_menu_locations', array(
			'primary-menu'    => $main_menu->term_id,
			'mobile-menu'     =>  $main_menu ->term_id,
		)
	);

	// Assign front page and posts page (blog page).
	$front_page_id 	= get_page_by_title( 'Home One' );
	$blog_page_id  	= get_page_by_title( 'Blog List' );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $front_page_id->ID );
	update_option( 'page_for_posts', $blog_page_id->ID );

	//woocommerce
	$woocommerce_shop = get_page_by_title('Horseno Shop');
	$woocommerce_checkout = get_page_by_title('Horseno Checkout');
	$woocommerce_cart = get_page_by_title('Horseno Cart');
	$woocommerce_myaccount = get_page_by_title('Horseno My Account');

	update_option('woocommerce_cart', $woocommerce_cart->ID);
	update_option('woocommerce_checkout_page_id', $woocommerce_checkout->ID);
	update_option('woocommerce_cart_page_id', $woocommerce_cart->ID);
	update_option('woocommerce_myaccount_page_id', $woocommerce_myaccount->ID);
	update_option('woocommerce_shop_page_id', $woocommerce_shop->ID);

	// smart quick view and wishlist
	$woosq_settings = get_option('woosq_settings');

	$woosq_settings['button_type'] = 'button';
	$woosq_settings['button_icon'] = 'only';
	$woosq_settings['button_position'] = '0';

	$woosw_settings = get_option('woosw_settings');

	$woosw_settings['button_type'] = 'button';
	$woosw_settings['button_icon'] = 'only';
	$woosw_settings['button_position_archive'] = '0';
	$woosw_settings['button_position_single'] = '0';

	update_option('woosq_settings', $woosq_settings);
	update_option('woosw_settings', $woosw_settings);

	// gtranslate update 
	$gtranslate_settings = get_option('gtranslate');
	$gtranslate_settings['widget_look'] = 'flags_name';

	update_option('gtranslate', $gtranslate_settings);
    
    horseno_elementor_settings();
    $elem_clear_cache = new \Elementor\Core\Files\Manager();
    $elem_clear_cache->clear_cache();
    
}
add_action( 'pt-ocdi/after_import', 'horseno_after_import_setup' );


//disable the branding notice after successful demo import
add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );

//change the location, title and other parameters of the plugin page
function horseno_import_plugin_page_setup( $default_settings ) {
	$default_settings['parent_slug'] = 'themes.php';
	$default_settings['page_title']  = esc_html__( 'Horseno Demo Import' , 'horseno' );
	$default_settings['menu_title']  = esc_html__( 'Import Demo Data' , 'horseno' );
	$default_settings['capability']  = 'import';
	$default_settings['menu_slug']   = 'horseno-demo-import';

	return $default_settings;
}
add_filter( 'pt-ocdi/plugin_page_setup', 'horseno_import_plugin_page_setup' );
 
// Enqueue scripts
function horseno_demo_import_custom_scripts(){
	if( isset( $_GET['page'] ) && $_GET['page'] == 'horseno-demo-import' ){
		// style
		wp_enqueue_style( 'horseno-demo-import', HORSENO_DEMO_DIR_URI.'css/horseno.demo.import.css', array(), '1.0', false );
	}
}
add_action( 'admin_enqueue_scripts', 'horseno_demo_import_custom_scripts' );

//Global Color Option
function horseno_elementor_settings() {
    $kit_id = get_option( 'elementor_active_kit' );
    $meta_old = get_post_meta( $kit_id, '_elementor_page_settings' );

    $settings = json_decode('[{"system_colors":[{"_id":"horseno_opt_primary","title":"Primary","color":"#344E41"},{"_id":"horseno_opt_secondary","title":"Secondary","color":"#588157"},{"_id":"horseno_opt_headline","title":"Heading","color":"#1E1E1E"},{"_id":"horseno_opt_body","title":"Body","color":"#565656"},{"_id":"horseno_opt_body_bg","title":"Body Background","color":"#F3ECDC"},{"_id":"horseno_opt_light_color","title":"Light Color","color":"#f1f1f1"},{"_id":"horseno_opt_black_color","title":"Black Color","color":"#000000"},{"_id":"horseno_opt_white_color","title":"White Color","color":"#ffffff"},{"_id":"horseno_opt_yellow_color","title":"Yellow Color","color":"#fec624"},{"_id":"horseno_opt_success_color","title":"Success Color","color":"#28a745"},{"_id":"horseno_opt_error_color","title":"Error Color","color":"#dc3545"},{"_id":"horseno_opt_border_color","title":"Border Color","color":"#e6edfd"},{"_id":"horseno_opt_horseno_smoke","title":"Smoke Color","color":" #F3ECDC"}],"system_typography":[],"__globals__":[]}]', true );

    return update_post_meta( $kit_id, '_elementor_page_settings', $settings[0] );
}