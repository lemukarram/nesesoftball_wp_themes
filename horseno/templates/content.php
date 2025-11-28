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

if (class_exists('ReduxFramework')) {
    $horseno_blog_style = isset($_GET['blog-style']) ? sanitize_text_field($_GET['blog-style']) : horseno_opt('horseno_blog_style');


    if ('blog_style_one' == $horseno_blog_style || '1' == $horseno_blog_style) {
        get_template_part('templates/blog-style-one');
    } elseif ('blog_style_two' == $horseno_blog_style || '2' == $horseno_blog_style) {
        get_template_part('templates/blog-style-two');
    }
} else {
    get_template_part('templates/blog-style-one');
}
