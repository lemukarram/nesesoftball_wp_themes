<?php

/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */

// Block direct access
if (!defined('ABSPATH')) {
    exit;
}

echo '<!-- Single Post -->';
?>
<div <?php post_class('vs-blog-post-two-wrap'); ?>>

    <?php global $post_index; if ($post_index == 1): ?>
        <div class="vs-blog-post-two__pin">
            <div class="vs-blog-grid-one vs-grid-1">
                <?php if (has_post_thumbnail()): ?>
                    <div class="vs-blog-grid-one__thumb w-img">
                        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('blog-810x470'); ?></a>
                        <?php if (get_post_format() == 'video' && !empty(horseno_meta('post_format_video'))): ?>
                            <a href="<?php echo esc_url(horseno_meta('post_format_video')); ?>" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="vs-blog-grid-one__content">
                    <div class="vs-blog-grid-one__wrrap">
                        <div class="vs-blog-grid-one__meta">
                            <div class="vs-blog-grid-one__meta-wrap">
                                <span class="vs-blog-grid-one__meta-name"><?php esc_html_e('NEWS', 'horseno'); ?></span>
                                <a href="" class="vs-blog-grid-one__meta-author"><?php esc_html_e(' By', 'horseno'); ?> <?php echo esc_html(get_the_author()); ?></a>-
                                <a href="<?php the_permalink(); ?>" class="vs-blog-grid-one__meta-date"><?php echo get_the_date(); ?></a>
                            </div>
                        </div>
                        <h3 class="vs-blog-grid-one__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    </div>
                    <div class="vs-blog-grid-one__icon">
                        <i class="fa-regular fa-book-bookmark"></i>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="vs-blog-post-two">
            <?php if (has_post_thumbnail()): ?>
                <div class="vs-blog-post-two__thumb w-img">
                    <?php the_post_thumbnail('blog-300x228'); ?>
                    <?php if (get_post_format() == 'video' && !empty(horseno_meta('post_format_video'))): ?>
                        <a href="<?php echo esc_url(horseno_meta('post_format_video')); ?>" class="play-btn popup-video"><i class="fas fa-play"></i></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <div class="vs-blog-post-two__content">
                <div class="vs-blog-post-two__content-inner">
                    <?php
                    if (class_exists('ReduxFramework')) {
                        $horseno_display_post_category      =  horseno_opt('horseno_display_post_category');
                    } else {
                        $horseno_display_post_category      = '1';
                    }
                    if ($horseno_display_post_category) {
                        $categories = get_the_category();
                        if (! empty($categories)) {
                            $first_category = $categories[0];
                            echo '<span class="vs-blog-post-two__cat">';
                            echo '<a href="' . esc_url(get_category_link($first_category->term_id)) . '">';
                            echo esc_html($first_category->name);
                            echo '</a>';
                            echo '</span>';
                        }
                    }
                    ?>
                    <h2 class="vs-blog-post-two__title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                    <div class="vs-blog-grid-two__content vs-blog-post-two__meta">
                        <?php global $post;
                        $reading_time = get_reading_time($post->post_content); ?>
                        <span class="vs-blog-grid-two__meta-read"><?php echo esc_html($reading_time . ' MIN' . ($reading_time > 1 ? 'S' : '') . ' READ'); ?></span>
                        <div class="vs-blog-grid-two__icon">
                            <i class="fa-regular fa-book-bookmark"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<!-- End Single Post --> 