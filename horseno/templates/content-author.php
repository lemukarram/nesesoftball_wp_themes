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
    $horseno_blog_style = horseno_opt('horseno_author_blog_style');

    if ('blog_style_one' == $horseno_blog_style) {
        get_template_part('templates/blog-style-one');
    } elseif ('blog_style_two' == $horseno_blog_style) {
        get_template_part('templates/blog-style-author');
    }
} else {
    get_template_part('templates/blog-style-one');
}
