<?php
/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

    // Block direct access
    if( !defined( 'ABSPATH' ) ){
        exit();
    }

    if( defined( 'CMB2_LOADED' )  ){
        if( !empty( horseno_meta('page_breadcrumb_area') ) ) {
            $horseno_page_breadcrumb_area  = horseno_meta('page_breadcrumb_area');
        } else {
            $horseno_page_breadcrumb_area = '1';
        }
    }else{
        $horseno_page_breadcrumb_area = '1';
    }

    $allowhtml = array(
        'p'         => array(
            'class'     => array()
        ),
        'span'      => array(
            'class'     => array(),
        ),
        'a'         => array(
            'href'      => array(),
            'title'     => array()
        ),
        'br'        => array(),
        'em'        => array(),
        'strong'    => array(),
        'b'         => array(),
        'sub'       => array(),
        'sup'       => array(),
    );
$horseno_extra_class = apply_filters('horseno_page_header_extra_class', 'vs-breadcumb-wrapper-unittest');
    if(  is_page() || is_page_template( 'template-builder.php' )  ) {
        if( $horseno_page_breadcrumb_area == '1' ) {
            echo '<!-- Page title -->';
            echo '<div class="breadcumb-wrapper background-image '.$horseno_extra_class.'">';
                echo '<div class="container z-index-common">';
                    echo '<div class="breadcumb-content">';
                        if( defined('CMB2_LOADED') || class_exists('ReduxFramework') ) {
                            if( horseno_meta('page_breadcrumb_settings') == 'page' ) {
                                $horseno_page_title_switcher = horseno_meta('page_title');
                            } elseif( horseno_opt('horseno_page_title_switcher') == true ) {
                                $horseno_page_title_switcher = horseno_opt('horseno_page_title_switcher');
                            }else{
                                $horseno_page_title_switcher = '1';
                            }
                        } else {
                            $horseno_page_title_switcher = '1';
                        }

                        if( $horseno_page_title_switcher == '1' ){
                            if( class_exists( 'ReduxFramework' ) ){
                                $horseno_page_title_tag    = horseno_opt('horseno_page_title_tag');
                            }else{
                                $horseno_page_title_tag    = 'h1';
                            }

                            if( defined( 'CMB2_LOADED' )  ){
                                if( !empty( horseno_meta('page_title_settings') ) ) {
                                    $horseno_custom_title = horseno_meta('page_title_settings');
                                } else {
                                    $horseno_custom_title = 'default';
                                }
                            }else{
                                $horseno_custom_title = 'default';
                            }

                            if( $horseno_custom_title == 'default' ) {
                                echo horseno_heading_tag(
                                    array(
                                        "tag"   => esc_attr( $horseno_page_title_tag ),
                                        "text"  => esc_html( get_the_title( ) ),
                                        'class' => 'breadcumb-title'
                                    )
                                );
                            } else {
                                echo horseno_heading_tag(
                                    array(
                                        "tag"   => esc_attr( $horseno_page_title_tag ),
                                        "text"  => esc_html( horseno_meta('custom_page_title') ),
                                        'class' => 'breadcumb-title'
                                    )
                                );
                            }

                        }
                        if( defined('CMB2_LOADED') || class_exists('ReduxFramework') ) {

                            if( horseno_meta('page_breadcrumb_settings') == 'page' ) {
                                $horseno_breadcrumb_switcher = horseno_meta('page_breadcrumb_trigger');
                            } else {
                                $horseno_breadcrumb_switcher = horseno_opt('horseno_enable_breadcrumb');
                            }

                        } else {
                            $horseno_breadcrumb_switcher = '1';
                        }

                        if( $horseno_breadcrumb_switcher == '1' && (  is_page() || is_page_template( 'template-builder.php' ) )) {
                            echo '<div class="breadcumb-menu-wrap">';
                                horseno_breadcrumbs(
                                    array(
                                        'breadcrumbs_classes' => 'nav',
                                    )
                                );
                            echo '</div>';
                        }

                        echo '</div>';
                echo '</div>';
            echo '</div>';
            echo '<!-- End of Page title -->';
        }
    } else {
        echo '<!-- Page title -->';
        echo '<div class="breadcumb-wrapper background-image '.$horseno_extra_class.'">';
            echo '<div class="container z-index-common">';
                echo '<div class="breadcumb-content">';
                    if( class_exists( 'ReduxFramework' )  ){
                        $horseno_page_title_switcher  = horseno_opt('horseno_page_title_switcher');
                    }else{
                        $horseno_page_title_switcher = '1';
                    }

                    if( $horseno_page_title_switcher ){
                        if( class_exists( 'ReduxFramework' ) ){
                            $horseno_page_title_tag    = horseno_opt('horseno_page_title_tag');
                        }else{
                            $horseno_page_title_tag    = 'h1';
                        }
                        if( class_exists('woocommerce') && is_shop() ) {
                            echo horseno_heading_tag(
                                array(
                                    "tag"   => esc_attr( $horseno_page_title_tag ),
                                    "text"  => wp_kses( woocommerce_page_title( false ), $allowhtml ),
                                    'class' => 'breadcumb-title'
                                )
                            );
                        }elseif ( is_archive() ){ 
                            echo horseno_heading_tag(
                                array(
                                    "tag"   => esc_attr( $horseno_page_title_tag ),
                                    "text"  => wp_kses( get_the_archive_title(), $allowhtml ),
                                    'class' => 'breadcumb-title'
                                )
                            );
                        }elseif ( is_home() ){
                            $horseno_blog_page_title_setting = horseno_opt('horseno_blog_page_title_setting');
                            $horseno_blog_page_title_switcher = horseno_opt('horseno_blog_page_title_switcher');
                            $horseno_blog_page_custom_title = horseno_opt('horseno_blog_page_custom_title');
                            if( class_exists('ReduxFramework') ){
                                if( $horseno_blog_page_title_switcher ){
                                    echo horseno_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $horseno_page_title_tag ),
                                            "text"  => !empty( $horseno_blog_page_custom_title ) && $horseno_blog_page_title_setting == 'custom' ? esc_html( $horseno_blog_page_custom_title) : esc_html__( 'Blog', 'horseno' ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }
                            }else{
                                echo horseno_heading_tag(
                                    array(
                                        "tag"   => "h1",
                                        "text"  => esc_html__( 'Blog', 'horseno' ),
                                        'class' => 'breadcumb-title',
                                    )
                                );
                            }
                        }elseif( is_search() ){
                            echo horseno_heading_tag(
                                array(
                                    "tag"   => esc_attr( $horseno_page_title_tag ),
                                    "text"  => esc_html__( 'Search Result', 'horseno' ),
                                    'class' => 'breadcumb-title'
                                )
                            );
                        }elseif( is_404() ){
                            echo horseno_heading_tag(
                                array(
                                    "tag"   => esc_attr( $horseno_page_title_tag ),
                                    "text"  => esc_html__( '404 PAGE', 'horseno' ),
                                    'class' => 'breadcumb-title'
                                )
                            );
                        }elseif( is_singular( 'horseno_project' ) ){
                            echo horseno_heading_tag(
                                array(
                                    "tag"   => "h1",
                                    "text"  => esc_html__( 'Project Details', 'horseno' ),
                                    'class' => 'breadcumb-title',
                                )
                            );
                        }elseif( is_singular( 'product' ) ){
                            $posttitle_position  = horseno_opt('horseno_product_details_title_position');
                            $postTitlePos = false;
                            if( class_exists( 'ReduxFramework' ) ){
                                if( $posttitle_position && $posttitle_position != 'header' ){
                                    $postTitlePos = true;
                                }
                            }else{
                                $postTitlePos = false;
                            }
                            
                            if( $postTitlePos != true ){
                                echo horseno_heading_tag(
                                    array(
                                        "tag"   => esc_attr( $horseno_page_title_tag ),
                                        "text"  => wp_kses( get_the_title( ), $allowhtml ),
                                        'class' => 'breadcumb-title'
                                    )
                                );
                            } else {
                                if( class_exists( 'ReduxFramework' ) ){
                                    $horseno_post_details_custom_title  = horseno_opt('horseno_product_details_custom_title');
                                }else{
                                    $horseno_post_details_custom_title = __( 'Shop Details','horseno' );
                                }

                                if( !empty( $horseno_post_details_custom_title ) ) {
                                    echo horseno_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $horseno_page_title_tag ),
                                            "text"  => wp_kses( $horseno_post_details_custom_title, $allowhtml ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }
                            }
                        }else{
                            $posttitle_position  = horseno_opt('horseno_post_details_title_position');
                            $postTitlePos = false;
                            if( is_single() ){
                                if( class_exists( 'ReduxFramework' ) ){
                                    if( $posttitle_position && $posttitle_position != 'header' ){
                                        $postTitlePos = true;
                                    }
                                }else{
                                    $postTitlePos = false;
                                }
                            }
                            if( is_singular( 'product' ) ){
                                $posttitle_position  = horseno_opt('horseno_product_details_title_position');
                                $postTitlePos = false;
                                if( class_exists( 'ReduxFramework' ) ){
                                    if( $posttitle_position && $posttitle_position != 'header' ){
                                        $postTitlePos = true;
                                    }
                                }else{
                                    $postTitlePos = false;
                                }
                            }

                            if( $postTitlePos != true ){
                                echo horseno_heading_tag(
                                    array(
                                        "tag"   => esc_attr( $horseno_page_title_tag ),
                                        "text"  => wp_kses( get_the_title( ), $allowhtml ),
                                        'class' => 'breadcumb-title'
                                    )
                                );
                            } else {
                                if( class_exists( 'ReduxFramework' ) ){
                                    $horseno_post_details_custom_title  = horseno_opt('horseno_post_details_custom_title');
                                }else{
                                    $horseno_post_details_custom_title = __( 'Blog Details','horseno' );
                                }

                                if( !empty( $horseno_post_details_custom_title ) ) {
                                    echo horseno_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $horseno_page_title_tag ),
                                            "text"  => wp_kses( $horseno_post_details_custom_title, $allowhtml ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }
                            }
                        }
                    }
                    if( class_exists('ReduxFramework') ) {
                        $horseno_breadcrumb_switcher = horseno_opt( 'horseno_enable_breadcrumb' );
                    } else {
                        $horseno_breadcrumb_switcher = '1';
                    }
                    if( $horseno_breadcrumb_switcher == '1' ) {
                        echo '<div class="breadcumb-menu-wrap">';
                            horseno_breadcrumbs(
                                array(
                                    'breadcrumbs_classes' => 'nav',
                                )
                            );
                        echo '</div>';
                    }
                echo '</div>';
            echo '</div>';
        echo '</div>';
        echo '<!-- End of Page title -->';
    }