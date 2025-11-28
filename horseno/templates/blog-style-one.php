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
    <?php $horseno_thumb_class = has_post_thumbnail() ? 'has-thumb' :  '' ?>
    <div <?php post_class($horseno_thumb_class); ?>>
    <?php
    // Blog Post Thumbnail
    do_action('horseno_blog_post_thumb');
    // Blog Post Content
    do_action('horseno_blog_post_content');

    echo '</div>';
    echo '<!-- End Single Post -->';