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

    horseno_setPostViews( get_the_ID() );

    ?>
    <div <?php post_class(); ?> >
    <?php
        if( class_exists('ReduxFramework') ) {
            $horseno_post_details_title_position = horseno_opt('horseno_post_details_title_position');
        } else {
            $horseno_post_details_title_position = 'header';
        }

        $allowhtml = array(
            'p'         => array(
                'class'     => array()
            ),
            'span'      => array(),
            'a'         => array(
                'href'      => array(),
                'title'     => array(),
                'class'     => array(),
            ),
            'br'        => array(),
            'em'        => array(),
            'strong'    => array(),
            'b'         => array(),
        );

        // Blog Post Thumbnail
        do_action( 'horseno_blog_post_thumb' );
        

        echo '<div class="blog-content">';

           //title
                if( $horseno_post_details_title_position != 'header' ) {
                echo '<h2 class="blog-title">'.wp_kses( get_the_title(), $allowhtml ).'</h2>';
                }
                // Blog Post Meta
                do_action( 'horseno_blog_post_meta' );

                
                echo '<div class="blog-content-inner clearfix">';
                    // Blog COntent
                    the_content();
                    // Link Pages
                    horseno_link_pages();
                echo '</div>';
               

                if( class_exists('ReduxFramework') ) {
                    $horseno_post_details_share_options = horseno_opt('horseno_post_details_share_options');
                } else {
                    $horseno_post_details_share_options = false;
                }

                if( ! empty( get_the_category_list() ) || ( function_exists( 'horseno_social_sharing_buttons' ) && $horseno_post_details_share_options ) ){
                    echo '<!-- Share Links Area -->';
                    echo '<div class="share-links clearfix">';
                        echo '<div class="row justify-content-between align-items-center gy-3">';
                            if( function_exists( 'horseno_social_sharing_buttons' ) && $horseno_post_details_share_options ){
                                $horseno_tag_col = "col-auto";
                            }else{
                                $horseno_tag_col = "col-auto";
                            }
                            if(! empty(get_the_category_list()) ){
                                echo '<div class="col-auto">';
                                    echo '<div class="vs-categorycloud">';
                                        echo '<span class="share-links-title">'.esc_html__('Category', 'horseno' ).'</span>';
                                        echo get_the_category_list();
                                    echo '</div>';
                                echo '</div>';
                            }
                            $horseno_post_tag = get_the_tags();
                            if( is_array( $horseno_post_tag ) && ! empty( $horseno_post_tag ) ){
                                echo '<div class="'.esc_attr( $horseno_tag_col ).'">';
                                    if( count( $horseno_post_tag ) > 1 ){
                                        $tag_text = __( 'Tags:', 'horseno' );
                                    }else{
                                        $tag_text = __( 'Tag:', 'horseno' );
                                    }
                                    echo '<div class="vs-tagcloud">';
                                    echo '<span class="share-links-title">'.$tag_text.'</span>';
                                        foreach( $horseno_post_tag as $tags ){
                                            echo '<a class="tag-cloud-link" href="'.esc_url( get_tag_link( $tags->term_id ) ).'">'.esc_html( $tags->name ).'</a>';
                                        }
                                    echo '</div>';
                                echo '</div>';
                            }
                            /**
                            *
                            * Hook for Blog Details Share Options
                            *
                            * Hook horseno_blog_details_share_options
                            *
                            * @Hooked horseno_blog_details_share_options_cb 10
                            *
                            */
                            do_action( 'horseno_blog_details_share_options' );

                            echo '<!-- Share Links Area end -->';
                        echo '</div>';
                    echo '</div>';
                }


                /**
                *
                * Hook for Blog Details Author Bio
                *
                * Hook horseno_blog_details_author_bio
                *
                * @Hooked horseno_blog_details_author_bio_cb 10
                *
                */
                do_action( 'horseno_blog_details_author_bio' );
                 /**
                *
                * Hook for Blog Details Post Navigation Options
                *
                * Hook horseno_blog_details_post_navigation
                *
                * @Hooked horseno_blog_details_post_navigation_cb 10
                *
                */
                do_action( 'horseno_blog_details_post_navigation' );
                

            echo '</div>';
        echo '</div>';

   

   

    /**
    *
    * Hook for Blog Details Related Post
    *
    * Hook horseno_blog_details_related_post
    *
    * @Hooked horseno_blog_details_related_post_cb 10
    *
    */
    do_action( 'horseno_blog_details_related_post' );

    /**
    *
    * Hook for Blog Details Comments
    *
    * Hook horseno_blog_details_comments
    *
    * @Hooked horseno_blog_details_comments_cb 10
    *
    */
    do_action( 'horseno_blog_details_comments' );