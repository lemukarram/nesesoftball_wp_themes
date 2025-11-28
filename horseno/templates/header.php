<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

    // Block direct access
    if( ! defined( 'ABSPATH' ) ){
        exit();
    }

    if( class_exists( 'ReduxFramework' ) && defined('ELEMENTOR_VERSION') ) {
        if( is_page() || is_page_template('template-builder.php') ) {
            $horseno_post_id = get_the_ID();

            // Get the page settings manager
            $horseno_page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );

            // Get the settings model for current post
            $horseno_page_settings_model = $horseno_page_settings_manager->get_model( $horseno_post_id );

            // Retrieve the color we added before
            $horseno_header_style = $horseno_page_settings_model->get_settings( 'horseno_header_style' );
            $horseno_header_builder_option = $horseno_page_settings_model->get_settings( 'horseno_header_builder_option' );

            if( $horseno_header_style == 'header_builder'  ) {

                if( !empty( $horseno_header_builder_option ) ) {
                    $horsenoheader = get_post( $horseno_header_builder_option );
                    echo '<header class="header">';
                        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $horsenoheader->ID );
                    echo '</header>';
                }
            } else {
                // global options
                $horseno_header_builder_trigger = horseno_opt('horseno_header_options');
                if( $horseno_header_builder_trigger == '2' ) {
                    echo '<header>';
                    $horseno_global_header_select = get_post( horseno_opt( 'horseno_header_select_options' ) );
                    $header_post = get_post( $horseno_global_header_select );
                    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $header_post->ID );
                    echo '</header>';
                } else {
                    // wordpress Header
                    horseno_global_header_option();
                }
            }
        } else {
            $horseno_header_options = horseno_opt('horseno_header_options');
            if( $horseno_header_options == '1' ) {
                horseno_global_header_option();
            } else {
                $horseno_header_select_options = horseno_opt('horseno_header_select_options');
                $horsenoheader = get_post( $horseno_header_select_options );
                echo '<header class="header">';
                    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $horsenoheader->ID );
                echo '</header>';
            }
        }
    } else {
        horseno_global_header_option();
    }