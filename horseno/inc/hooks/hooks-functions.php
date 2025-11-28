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

   


    // preloader hook function
    if( ! function_exists( 'horseno_preloader_wrap_cb' ) ) {
        function horseno_preloader_wrap_cb() {
            $preloader_display =  horseno_opt('horseno_display_preloader');
            $preloader_logo    =  horseno_opt('horseno_preloader_logo');
        if( class_exists('ReduxFramework') ){
                if( $preloader_display ){
                    echo '<div class="preloader">';
                        echo '<button class="vs-btn preloaderCls">Cancel Preloader </button> ';
                            echo '<div class="preloader-inner">';
                            if (!empty($preloader_logo['url'])) {
                                echo '<img src="' . esc_url($preloader_logo['url']) . '" alt="' . esc_attr('logo') . '"> ';
                            }
                            echo '<span class="loader"></span>';
                        echo '</div> ';
                    echo '</div>';
                }
            }
        }
    }

    // Header Hook function
    if( !function_exists('horseno_header_cb') ) {
        function horseno_header_cb( ) {
            get_template_part('templates/header');
            if( ! is_404( ) ){
                get_template_part('templates/header-menu-bottom');
            }

        }
    }

    // back top top hook function
    if( ! function_exists( 'horseno_back_to_top_cb' ) ) {
        function horseno_back_to_top_cb( ) {
            $backtotop_trigger = horseno_opt('horseno_display_bcktotop');
            $custom_bcktotop   = horseno_opt('horseno_custom_bcktotop');
            $custom_bcktotop_icon   = horseno_opt('horseno_custom_bcktotop_icon');
            if( class_exists( 'ReduxFramework' ) ) {
                if( $backtotop_trigger ) {
                    if( $custom_bcktotop ) {
                        echo '<button class="back-to-top" id="backToTop" aria-label="Back to Top">';
                            echo '<span class="progress-circle">';
                                echo '    <svg viewBox="0 0 100 100">';
                                echo '      <circle class="bg" cx="50" cy="50" r="40"></circle>';
                                echo '      <circle class="progress" cx="50" cy="50" r="40"></circle>';
                                echo '    </svg>';
                                 echo '<span class="progress-percentage" id="progressPercentage">0%</span>';
                            echo '</span>';
                        echo '</button>';
                    } else {
                        echo '<button class="back-to-top" id="backToTop" aria-label="Back to Top">';
                            echo '<span class="progress-circle">';
                                echo '    <svg viewBox="0 0 100 100">';
                                echo '      <circle class="bg" cx="50" cy="50" r="40"></circle>';
                                echo '      <circle class="progress" cx="50" cy="50" r="40"></circle>';
                                echo '    </svg>';
                                echo '<span class="progress-percentage" id="progressPercentage">0%</span>';
                            echo '</span>';
                        echo '</button>';
                    }
                }
            }

        }
    }

    // Blog Start Wrapper Function
    if( !function_exists('horseno_blog_start_wrap_cb') ) {
        function horseno_blog_start_wrap_cb() {
            echo '<section class="vs-blog-wrapper blog-standard space-top space-extra-bottom">';
                echo '<div class="container">';
                    if( is_active_sidebar( 'horseno-blog-sidebar' ) ){
                        $horseno_gutter_class = '';
                    }else{
                        $horseno_gutter_class = '';
                    }
                    echo '<div class="row '.esc_attr( $horseno_gutter_class ).'">';
        }
    }

    // Blog End Wrapper Function
    if( !function_exists('horseno_blog_end_wrap_cb') ) {
        function horseno_blog_end_wrap_cb() {
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }
    }

    // Blog Column Start Wrapper Function
    if( !function_exists('horseno_blog_col_start_wrap_cb') ) {
        function horseno_blog_col_start_wrap_cb() {
            if( class_exists('ReduxFramework') ) {
                $horseno_blog_sidebar = horseno_opt('horseno_blog_sidebar');
                if( $horseno_blog_sidebar == '2' && is_active_sidebar('horseno-blog-sidebar') ) {
                    echo '<div class="col-xl-8 col-lg-7 order-lg-last">';
                } elseif( $horseno_blog_sidebar == '3' && is_active_sidebar('horseno-blog-sidebar') ) {
                    echo '<div class="col-xl-8 col-lg-7">';
                } else {
                    echo '<div class="col-lg-12">';
                }

            } else {
                if( is_active_sidebar('horseno-blog-sidebar') ) {
                    echo '<div class="col-xl-8 col-lg-7">';
                } else {
                    echo '<div class="col-lg-12">';
                }
            }
        }
    }
    // Blog Column End Wrapper Function
    if( !function_exists('horseno_blog_col_end_wrap_cb') ) {
        function horseno_blog_col_end_wrap_cb() {
            echo '</div>';
        }
    }

    // Blog Sidebar
    if( !function_exists('horseno_blog_sidebar_cb') ) {
        function horseno_blog_sidebar_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_blog_sidebar = horseno_opt('horseno_blog_sidebar');
            } else {
                $horseno_blog_sidebar = 2;
            }
            if( $horseno_blog_sidebar != 1 && is_active_sidebar('horseno-blog-sidebar') ) {
                // Sidebar
                get_sidebar();
            }
        }
    }


    if( !function_exists('horseno_blog_details_sidebar_cb') ) {
        function horseno_blog_details_sidebar_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_blog_single_sidebar = horseno_opt('horseno_blog_single_sidebar');
            } else {
                $horseno_blog_single_sidebar = 4;
            }
            if( $horseno_blog_single_sidebar != 1 ) {
                // Sidebar
                get_sidebar();
            }

        }
    }

    // Blog Pagination Function
    if( !function_exists('horseno_blog_pagination_cb') ) {
        function horseno_blog_pagination_cb( ) {
            get_template_part('templates/pagination');
        } 
    }

    // Blog Content Function
    if( !function_exists('horseno_blog_content_cb') ) {
        function horseno_blog_content_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_blog_grid = isset( $_GET['blog-grid'] ) ? $_GET['blog-grid'] : horseno_opt('horseno_blog_grid');
            } else {
                $horseno_blog_grid = '1';
            }

            if( $horseno_blog_grid == '1' ) {
                $horseno_blog_grid_class = 'col-lg-12';
            } elseif( $horseno_blog_grid == '2' ) {
                $horseno_blog_grid_class = 'col-sm-6';
            } else {
                $horseno_blog_grid_class = 'col-lg-4 col-sm-6';
            }

            echo '<div class="row">';
                if( have_posts() ) {
                    global $post_index;
                    $post_index = 1;
                    while( have_posts() ) {
                        the_post();
                        echo '<div class="'.esc_attr($horseno_blog_grid_class).'">';
                            get_template_part('templates/content',get_post_format());
                        echo '</div>';
                        $post_index++;
                    }
                    wp_reset_postdata();
                } else{
                    get_template_part('templates/content','none');
                }
            echo '</div>';
        }
    }

    // footer content Function
    if( !function_exists('horseno_footer_content_cb') ) {
        function horseno_footer_content_cb( ) {

            if( class_exists('ReduxFramework') && did_action( 'elementor/loaded' )  ){
                if( is_page() || is_page_template('template-builder.php') ) {
                    $post_id = get_the_ID();

                    // Get the page settings manager
                    $page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );

                    // Get the settings model for current post
                    $page_settings_model = $page_settings_manager->get_model( $post_id );

                    // Retrieve the Footer Style
                    $footer_settings = $page_settings_model->get_settings( 'horseno_footer_style' );

                    // Footer Local
                    $footer_local = $page_settings_model->get_settings( 'horseno_footer_builder_option' );

                    // Footer Enable Disable
                    $footer_enable_disable = $page_settings_model->get_settings( 'horseno_footer_choice' );

                    if( $footer_enable_disable == 'yes' ){
                        if( $footer_settings == 'footer_builder' ) {
                            // local options
                            $horseno_local_footer = get_post( $footer_local );
                            echo '<footer>';
                            echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $horseno_local_footer->ID );
                            echo '</footer>';
                        } else {
                            // global options
                            $horseno_footer_builder_trigger = horseno_opt('horseno_footer_builder_trigger');
                            if( $horseno_footer_builder_trigger == 'footer_builder' ) {
                                echo '<footer>';
                                $horseno_global_footer_select = get_post( horseno_opt( 'horseno_footer_builder_select' ) );
                                $footer_post = get_post( $horseno_global_footer_select );
                                echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $footer_post->ID );
                                echo '</footer>';
                            } else {
                                // wordpress widgets
                                horseno_footer_global_option();
                            }
                        }
                    }
                } else {
                    // global options
                    $horseno_footer_builder_trigger = horseno_opt('horseno_footer_builder_trigger');
                    if( $horseno_footer_builder_trigger == 'footer_builder' ) {
                        echo '<footer>';
                        $horseno_global_footer_select = get_post( horseno_opt( 'horseno_footer_builder_select' ) );
                        $footer_post = get_post( $horseno_global_footer_select );
                        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $footer_post->ID );
                        echo '</footer>';
                    } else {
                        // wordpress widgets
                        horseno_footer_global_option();
                    }
                }
            } else {
                echo '<div class="copyright-wrap vs-default-copyright">';
                    echo '<div class="container">';
                        echo '<p class="copyright-text">'.sprintf( esc_html__('Copyright %1$s %2$s All Rights Reserved by %3$s', 'horseno'), '<i class="fal fa-copyright"></i> ' . date('Y'), '<a href="#">' . esc_html__('Horseno', 'horseno') . '</a>', '<a href="#">' . esc_html__('Vecuro', 'horseno') . '</a>' ).'</p>';
                    echo '</div>';
                echo '</div>';
            }

        }
    }


    // blog details wrapper start hook function
    if( !function_exists('horseno_blog_details_wrapper_start_cb') ) {
        function horseno_blog_details_wrapper_start_cb( ) {
            echo '<section class="vs-blog-wrapper blog-details space-top space-extra-bottom">';
                echo '<div class="container">';
                    if( is_active_sidebar( 'horseno-blog-sidebar' ) ){
                        $horseno_gutter_class = 'gx-40';
                    }else{
                        $horseno_gutter_class = '';
                    }
                    echo '<div class="row '.esc_attr( $horseno_gutter_class ).'">';
        }
    }

    // blog details column wrapper start hook function
    if( !function_exists('horseno_blog_details_col_start_cb') ) {
        function horseno_blog_details_col_start_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_blog_single_sidebar = horseno_opt('horseno_blog_single_sidebar');
                if( $horseno_blog_single_sidebar == '2' && is_active_sidebar('horseno-blog-sidebar') ) {
                    echo '<div class="col-xl-8 col-lg-7 order-last">';
                } elseif( $horseno_blog_single_sidebar == '3' && is_active_sidebar('horseno-blog-sidebar') ) {
                    echo '<div class="col-xl-8 col-lg-7">';
                } else {
                    echo '<div class="col-lg-12">';
                }

            } else {
                if( is_active_sidebar('horseno-blog-sidebar') ) {
                    echo '<div class="col-xl-8 col-lg-7">';
                } else {
                    echo '<div class="col-lg-12">';
                }
            }
        }
    }

// blog details post meta hook function
    if (!function_exists('horseno_blog_post_meta_cb')) {
        function horseno_blog_post_meta_cb() {
            if (class_exists('ReduxFramework')) {
                $horseno_display_post_date      =  horseno_opt('horseno_display_post_date');
                $horseno_display_post_author    =  horseno_opt('horseno_display_post_author');
                $horseno_display_post_comment   =  horseno_opt('horseno_display_post_comment');
            } else {
                $horseno_display_post_date      = '1';
                $horseno_display_post_author    = '1';
                $horseno_display_post_comment   = '1';
            }

            echo '<div class="blog-meta">';
                if ($horseno_display_post_author) {
                    $author_id = get_the_author_meta('ID');
                    $author_name = ucwords(get_the_author());
                    $author_image_url = get_avatar_url($author_id, array('size' => 90));
                    echo '<a href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '"><i class="fa-solid fa-user"></i>' . esc_html__('By ', 'horseno') . ucwords(get_the_author()) . '</a>';
                }

                if ($horseno_display_post_date) {
                    echo '<a href="' . esc_url(get_day_link(get_the_time('Y'), get_the_time('m'), get_the_time('d'))) . '">';
                        echo '<i class="far fa-calendar-alt"></i>' . get_the_date();
                    echo '</a>';
                }
                if ($horseno_display_post_comment) {
                    if (!post_password_required() && (comments_open() || get_comments_number())) {
                        echo '<div class="vs-blog-comment-meta">';
                            echo '<i class="fa-solid fa-comments mr-10"></i>';
                            comments_popup_link(
                                sprintf(
                                    wp_kses(
                                        /* translators: %s: post title */
                                        esc_html__('No Comment', 'horseno') . '<span class="screen-reader-text">%s</span>',
                                        array(
                                            'span' => array(
                                                'class' => array(),
                                            ),
                                        )
                                    ),
                                    wp_kses_post(get_the_title())
                                )
                            );
                        echo '</div>';
                    }
                }
            echo '</div>';

        }
    }

    // blog details share options hook function
    if( !function_exists('horseno_blog_details_share_options_cb') ) {
        function horseno_blog_details_share_options_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_post_details_share_options = horseno_opt('horseno_post_details_share_options');
            } else {
                $horseno_post_details_share_options = false;
            }
            if( function_exists( 'horseno_social_sharing_buttons' ) && $horseno_post_details_share_options ) {
                echo '<div class="col-xl-auto">';
                    echo '<ul class="vs-social-links">';
                        echo '<li>';
                            echo '<span class="share-links-title">'.esc_html__( 'Share:', 'horseno' ).'</span>';
                        echo '</li>';
                        echo horseno_social_sharing_buttons();
                    echo '</ul>';
                    echo '<!-- End Social Share -->';
                echo '</div>';
            }
        }
    }

    // blog details post navigation hook function
    if( !function_exists('horseno_blog_details_post_navigation_cb') ) {
        function horseno_blog_details_post_navigation_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_post_details_post_navigation = horseno_opt('horseno_post_details_post_navigation');
            } else {
                $horseno_post_details_post_navigation = true;
            }

            $prevpost = get_previous_post();
            $nextpost = get_next_post();

            if( $horseno_post_details_post_navigation && ! empty( $prevpost ) || !empty( $nextpost ) ) {
                echo '<!-- Post Navigation -->';
                echo '<div class="post-pagination d-none">';
                    echo '<div class="row justify-content-between align-items-center gy-3">';
                        echo '<div class="col">';
                        if( ! empty( $prevpost ) ) {
                            echo '<div class="post-pagi-box prev">';
                                echo '<div class="post-pagi-thumb">';
                                    echo get_the_post_thumbnail($prevpost->ID,'thumb');
                                echo '</div>';
                                echo '<div class="post-pagi-content">';
                                    echo '<span class="post-pagi-subtitle">'. esc_html__( 'Previous Post', 'horseno' ) .'</span>';
                                    echo '<h4 class="post-pagi-title"><a href="'.esc_url( get_permalink( $prevpost->ID ) ).'">'. esc_html( wp_trim_words( get_the_title($prevpost->ID), '6', '' ) ) .'</a></h4>';
                                echo '</div>';
                            echo '</div>';
                        }
                        echo '</div>';
                        echo '<div class="col">';
                        if( !empty( $nextpost ) ) {
                            echo '<div class="post-pagi-box next">';
                                echo '<div class="post-pagi-thumb">';
                                    echo get_the_post_thumbnail($nextpost->ID,'thumb');
                                echo '</div>';
                                echo '<div class="post-pagi-content text-end">';
                                    echo '<span class="post-pagi-subtitle">'. esc_html__( 'Next Post', 'horseno' ) .'</span>';
                                    echo '<h4 class="post-pagi-title"><a href="'.esc_url( get_permalink( $nextpost->ID ) ).'">'. esc_html( wp_trim_words( get_the_title($nextpost->ID), '6', '' ) ) .'</a></h4>';
                                echo '</div>';
                            echo '</div>';
                        }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
                echo '<!-- End Post Navigation -->';
            }
        }
    }
    // blog details author bio hook function
    if( !function_exists('horseno_blog_details_author_bio_cb') ) {
        function horseno_blog_details_author_bio_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $postauthorbox =  horseno_opt( 'horseno_post_details_author_desc_trigger' );
            } else {
                $postauthorbox = '1';
            }
            if( !empty( get_the_author_meta('description')  ) && $postauthorbox == '1' ) {
                echo '<!-- Post Author -->';
                echo '<div class="blog-author">';
                    echo '<!-- Author Thumb -->';
                    echo '<div class="media-img">';
                        echo horseno_img_tag( array(
                            "url"   => esc_url( get_avatar_url( get_the_author_meta('ID'), array(
                            "size"  => 140
                            ) ) ),
                        ) );
                    echo '</div>';
                    echo '<!-- End of Author Thumb -->';
                    echo '<div class="media-body">';
                        echo horseno_heading_tag( array(
                            "tag"   => "h3",
                            "text"  => horseno_anchor_tag( array(
                                "text"  => esc_html( ucwords( get_the_author() ) ),
                                "url"   => esc_url( get_author_posts_url( get_the_author_meta('ID') ) ),
                                'class' => 'text-inherit',
                            ) ),
                            'class' => 'author-name h4',
                        ) );
                        
                        if( ! empty( get_the_author_meta('description') ) ) {
                            echo '<p class="author-text">';
                                echo esc_html( get_the_author_meta('description') );
                            echo '</p>';
                        };
                        
                        // Get author object safely

                        $author_id = get_the_author_meta('ID');
                       
                        // Social profiles with Font Awesome icons
                        $social_profiles = [
                            'twitter'   => 'fab fa-x-twitter',
                            'facebook'  => 'fab fa-facebook-f',
                            'linkedin'  => 'fab fa-linkedin-in',
                            'instagram' => 'fab fa-instagram'
                        ];
                        echo '<div class="vs-blog-author-cart__social mt-20">';
                            foreach ($social_profiles as $key => $icon_class) {
                                $url = get_user_meta($author_id, $key, true);
                                if (!empty($url)) {
                                    echo '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">';
                                    echo '<i class="' . esc_attr($icon_class) . '"></i>';
                                    echo '</a>';
                                }
                            }
                        echo '</div>';
                        
                    echo '</div>';
                echo '</div>';
                echo '<!-- End of Post Author -->';
            }

        }
    }

    // Blog Details Comments hook function
    if( !function_exists('horseno_blog_details_comments_cb') ) {
        function horseno_blog_details_comments_cb( ) {
            if ( ! comments_open() ) {
                echo '<div class="blog-comment-area">';
                    echo horseno_heading_tag( array(
                        "tag"   => "h3",
                        "text"  => esc_html__( 'Comments are closed', 'horseno' ),
                        "class" => "inner-title"
                    ) );
                echo '</div>';
            }

            // comment template.
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
        }
    }

    // Blog Details Related Post hook function
    if( !function_exists('horseno_blog_details_related_post_cb') ) {
        function horseno_blog_details_related_post_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_excerpt_length = '4';
                $horseno_post_details_related_post = horseno_opt('horseno_post_details_related_post');
            } else {
                $horseno_excerpt_length = '4';
                $horseno_post_details_related_post = false;
            }
            $relatedpost = new WP_Query( array(
                "post_type"         => "post",
                "posts_per_page"    => "3",
                "category__in"      => wp_get_post_categories(get_the_ID()),
                "post__not_in"      =>  array( get_the_ID() )
            ) );
            if( $relatedpost->have_posts() && $horseno_post_details_related_post ) {
                echo '<!-- Related Post -->';
                echo '<div class="related-post-wrapper pt-40">';
                    echo '<h2 class="inner-title1 h1">'.esc_html__( 'Relatetd', 'horseno' ).' <span class="text-theme">'.esc_html__( 'Post', 'horseno' ).'</span></h2>';
                    echo '<div class="row text-center">';
                        while( $relatedpost->have_posts() ) {
                            $relatedpost->the_post();
                            echo '<div class="col-lg-4">';
                                echo '<!-- Single Post -->';
                                echo '<div class="vs-blog blog-grid">';
                                    if( has_post_thumbnail(  ) ){
                                        the_post_thumbnail( 'horseno-related-post-size', [ 'class'  => 'w-100' ] );
                                    }
                                    echo '<div class="blog-content">';
                                        if( get_the_title() ){
                                            echo '<!-- Post Title -->';
                                            echo '<h4 class="blog-title fw-semibold"><a href="'.esc_url( get_permalink() ).'">'.esc_html( wp_trim_words( get_the_title(), '3', '' ) ).'</a></h4>';
                                            echo '<!-- End Post Title -->';
                                        }
                                        echo '<span><a href="'.esc_url( horseno_blog_date_permalink() ).'">';
                                            echo '<time datetime="'.esc_attr( get_the_date( DATE_W3C ) ).'">'.esc_html( get_the_date() ).'</time>';
                                        echo '</a></span>';
                                        echo '<span>';
                                            echo horseno_getPostViews( get_the_ID() );
                                            echo esc_html__( ' Views', 'horseno' );
                                        echo '</span>';
                                    echo '</div>';
                                echo '</div>';
                                echo '<!-- End Single Post -->';
                            echo '</div>';
                        }
                        wp_reset_postdata();
                    echo '</div>';
                echo '</div>';
                echo '<!-- End Related Post -->';
            }
        }
    }

    // Blog Details Column end hook function
    if( !function_exists('horseno_blog_details_col_end_cb') ) {
        function horseno_blog_details_col_end_cb( ) {
            echo '</div>';
        }
    }

    // Blog Details Wrapper end hook function
    if( !function_exists('horseno_blog_details_wrapper_end_cb') ) {
        function horseno_blog_details_wrapper_end_cb( ) {
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }
    }

    // page start wrapper hook function
    if( !function_exists('horseno_page_start_wrap_cb') ) {
        function horseno_page_start_wrap_cb( ) {
            if( is_page( 'cart' ) ){
                $section_class = "vs-cart-wrapper space-top space-extra-bottom";
            }elseif( is_page( 'checkout' ) ){
                $section_class = "vs-checkout-wrapper space-top space-extra-bottom";
            }else{
                $section_class = "space-top space-extra-bottom";
            }
            echo '<section class="'.esc_attr( $section_class ).'">';
                echo '<div class="container">';
                    echo '<div class="row">';
        }
    }

    // page wrapper end hook function
    if( !function_exists('horseno_page_end_wrap_cb') ) {
        function horseno_page_end_wrap_cb( ) {
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }
    }

    // page column wrapper start hook function
    if( !function_exists('horseno_page_col_start_wrap_cb') ) {
        function horseno_page_col_start_wrap_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_page_sidebar = horseno_opt('horseno_page_sidebar');
            }else {
                $horseno_page_sidebar = '1';
            }
            if( $horseno_page_sidebar == '2' && is_active_sidebar('horseno-page-sidebar') ) {
                echo '<div class="col-lg-8 order-last">';
            } elseif( $horseno_page_sidebar == '3' && is_active_sidebar('horseno-page-sidebar') ) {
                echo '<div class="col-lg-8">';
            } else {
                echo '<div class="col-lg-12">';
            }

        }
    }

    // page column wrapper end hook function
    if( !function_exists('horseno_page_col_end_wrap_cb') ) {
        function horseno_page_col_end_wrap_cb( ) {
            echo '</div>';
        }
    }

    // page sidebar hook function
    if( !function_exists('horseno_page_sidebar_cb') ) {
        function horseno_page_sidebar_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $horseno_page_sidebar = horseno_opt('horseno_page_sidebar');
            }else {
                $horseno_page_sidebar = '1';
            }

            if( class_exists('ReduxFramework') ) {
                $horseno_page_layoutopt = horseno_opt('horseno_page_layoutopt');
            }else {
                $horseno_page_layoutopt = '3';
            }

            if( $horseno_page_layoutopt == '1' && $horseno_page_sidebar != 1 ) {
                get_sidebar('page');
            } elseif( $horseno_page_layoutopt == '2' && $horseno_page_sidebar != 1 ) {
                get_sidebar();
            }
        }
    }

    // page content hook function
    if( !function_exists('horseno_page_content_cb') ) {
        function horseno_page_content_cb( ) {
            if(  class_exists('woocommerce') && ( is_woocommerce() || is_cart() || is_checkout() || is_page('wishlist') || is_account_page() )  ) {
                echo '<div class="woocommerce--content">';
            } else {
                echo '<div class="page--content clearfix">';
            }

                the_content();

                // Link Pages
                horseno_link_pages();

            echo '</div>';
            // comment template.
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }

        }
    }
    if( !function_exists('horseno_blog_post_thumb_cb') ) {
        function horseno_blog_post_thumb_cb( ) {

            if( class_exists('ReduxFramework') ) {
                $horseno_display_post_date      =  horseno_opt('horseno_display_post_date');
                $horseno_display_post_author    =  horseno_opt('horseno_display_post_author');
                $horseno_display_comment_count  =  horseno_opt('horseno_display_post_comment');

            } else {
                $horseno_display_post_date      = '1';
                $horseno_display_post_author    = '1';
                $horseno_display_comment_count  = '1';
            }
            
            if( get_post_format() ) {
                $format = get_post_format();
            }else{
                $format = 'standard';
            }

            $horseno_post_slider_thumbnail = horseno_meta( 'post_format_slider' );

            if( !empty( $horseno_post_slider_thumbnail ) ){
                echo '<div class="blog-img">';
                   echo '<div class="vs-carousel" data-arrows="true" data-slide-show="1" data-fade="true">';
                   foreach( $horseno_post_slider_thumbnail as $single_image ){
                       echo '<a href="'.esc_url( get_permalink() ).'">';
                             echo horseno_img_tag( array(
                                'url'   => esc_url( $single_image),
                                'class' => esc_attr('blog-img__img')
                            ) );
                        echo '</a>';
                   }
                   echo '</div>';
                   if( ! is_single() ){
                    echo '<div class="vs-blog__meta">';
                        if( $horseno_display_post_date ){
                            echo '<span class="blog-date">'. get_the_date('d') .'<span>'. get_the_date('M, Y') .'</span></span>';
                        }
                        echo '<ul>';
                            if ($horseno_display_post_author) {
                                $author_id = get_the_author_meta('ID');
                                $author_name = ucwords(get_the_author());
                                $author_image_url = get_avatar_url($author_id, array('size' => 90));
                                echo '<li>';
                                echo '<a class="blog-meta" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '"> <i class="fas fa-user"></i>' . esc_attr($author_name) . '</a>';
                                echo '</li>';
                            }
                            if ($horseno_display_post_author) {
                                if (!post_password_required() && (comments_open() || get_comments_number())) {
                                    echo '<li>';
                                        echo '<span class="comments-link blog-meta"><i class="fas fa-comment-dots"></i> ';
                                        comments_popup_link(
                                            sprintf(
                                                wp_kses(
                                                    /* translators: %s: post title */
                                                    esc_html__('No Comment', 'horseno') . '<span class="screen-reader-text">%s</span>',
                                                    array(
                                                        'span' => array(
                                                            'class' => array(),
                                                        ),
                                                    )
                                                ),
                                                wp_kses_post(get_the_title())
                                            )
                                        );
                                        echo '</span>';
                                    echo '</li>';
                                }
                            }
                        echo '</ul>';
                    echo '</div>';
                    }
                echo '</div>';
            }elseif( has_post_thumbnail() && $format == 'standard' ) {
                echo '<!-- Post Thumbnail -->';
                echo '<div class="blog-img">';
                    if( ! is_single() ){
                        echo '<a href="'.esc_url( get_permalink() ).'" class="post-thumbnail">';
                    }
                    the_post_thumbnail();
                   
                    if( ! is_single() ){
                        echo '</a>';
                    }
                echo '</div>';
                echo '<!-- End Post Thumbnail -->';
            } elseif (has_post_thumbnail() && $format == 'image') {
                echo '<!-- Post Thumbnail -->';
                echo '<div class="blog-img">';
                if (! is_single()) {
                    echo '<a href="' . esc_url(get_permalink()) . '" class="post-thumbnail">';
                }
                the_post_thumbnail();

                if (! is_single()) {
                    echo '</a>';
                }
                echo '</div>';
                echo '<!-- End Post Thumbnail -->';
            }elseif( $format == 'video' ){
                if( has_post_thumbnail()){
                    echo '<!-- Post Thumbnail -->';
                    echo '<div class="blog-img">';
                        if( ! is_single() ){
                            echo '<a href="'.esc_url( get_permalink() ).'" class="post-thumbnail">';
                        }
                        the_post_thumbnail();
                        if( ! is_single() ){
                            echo '</a>';
                        }
                        if(!empty ( horseno_meta( 'post_format_video' ) ) ){
                            echo '<a href="'.esc_url( horseno_meta( 'post_format_video' ) ).'" class="play-btn popup-video">';
                            echo '<i class="fas fa-play"></i>';
                            echo '</a>';
                        }
                    echo '</div>';
                    echo '<!-- End Post Thumbnail -->';
                }elseif( ! has_post_thumbnail() && ! is_single() ){
                    echo '<!-- Post Thumbnail -->';
                echo '<div class="blog-img">';
                    if( ! is_single() ){
                        echo '<a href="'.esc_url( get_permalink() ).'" class="post-thumbnail">';
                    }
                    the_post_thumbnail();
                    if( ! is_single() ){
                        echo '</a>';
                    }
                    echo '</div>';
                echo '<!-- End Post Thumbnail -->';
                }
            }elseif( $format == 'audio' ){
                $horseno_audio = horseno_meta( 'post_format_audio' );
                if( !empty( $horseno_audio ) ){
                    echo '<div class="blog-audio blog-img">';
                            echo wp_oembed_get( $horseno_audio );
                           
                    echo '</div>';
                }elseif( !is_single() ){
                    echo '<div class="blog-audio blog-img">';
                            echo horseno_embedded_media( array( 'audio', 'iframe' ) );
                           
                    echo '</div>';
                }
            }

        }
    }

    if( !function_exists( 'horseno_blog_post_content_cb' ) ) {
        function horseno_blog_post_content_cb( ) {
            $allowhtml = array(
                'p'         => array(
                    'class'     => array()
                ),
                'span'      => array(),
                'a'         => array(
                    'href'      => array(),
                    'title'     => array()
                ),
                'br'        => array(),
                'em'        => array(),
                'strong'    => array(),
                'b'         => array(),
                'sup'       => array(),
                'sub'       => array(),
            );
            echo '<!-- blog-content -->';

            echo '<div class="blog-content ">';
                if( ! is_single() ){

                    do_action( 'horseno_blog_post_meta' );

                    echo '<!-- Post Title -->';
                    echo '<h2 class="blog-title"><a href="'.esc_url( get_permalink() ).'">'.wp_kses( get_the_title(), $allowhtml ).'</a></h2>';
                    echo '<!-- End Post Title -->';
                }

                 // Blog Post Meta

                // Excerpt And Read More Button
                do_action( 'horseno_blog_postexcerpt_read_content' );

            echo '</div>';
            echo '<!-- End Post Content -->';
        }
    }

    if( ! function_exists( 'horseno_blog_postexcerpt_read_content_cb') ) {
        function horseno_blog_postexcerpt_read_content_cb( ) {
            if( class_exists( 'ReduxFramework' ) ) {
                $horseno_excerpt_length = horseno_opt('horseno_blog_postExcerpt');
            } else {
                $horseno_excerpt_length = '24';
            }
            $allowhtml = array(
                'p'         => array(
                    'class'     => array()
                ),
                'span'      => array(),
                'a'         => array(
                    'href'      => array(),
                    'title'     => array()
                ),
                'br'        => array(),
                'em'        => array(),
                'strong'    => array(),
                'b'         => array(),
            );
           echo '<p class="blog-text">'. wp_trim_words( get_the_excerpt(), $horseno_excerpt_length, '...' ).'</p>';
            if( class_exists( 'ReduxFramework' ) ) {
                $horseno_blog_admin = horseno_opt( 'horseno_blog_post_author' );
                $horseno_blog_readmore_setting_val = horseno_opt('horseno_blog_readmore_setting');
                if( $horseno_blog_readmore_setting_val == 'custom' ) {
                    $horseno_blog_readmore_setting = horseno_opt('horseno_blog_custom_readmore');
                } else {
                    $horseno_blog_readmore_setting = __( 'Read More', 'horseno' );
                }
            } else {
                $horseno_blog_readmore_setting = __( 'Read More', 'horseno' );
                $horseno_blog_admin = true;
            }
            if( $horseno_blog_admin || !empty( $horseno_blog_readmore_setting ) ){
                if( !empty( $horseno_blog_readmore_setting ) ){
                    echo '<div class="vs-blog-list__btn">';
                        echo '<a href="'.esc_url( get_permalink() ).'" class="vs-btn vs-blog-btn">'.esc_html( $horseno_blog_readmore_setting ) .'</a>';
                    echo '</div>';
                }
            }
        }
    }