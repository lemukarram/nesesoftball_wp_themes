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

if (! is_active_sidebar('horseno-blog-sidebar')) {
    return;
}
?>

<div class="col-xl-4 col-lg-5">
    <div class="sidebar-area sticky-sidebar">
        <?php dynamic_sidebar('horseno-blog-sidebar'); ?>
    </div>
</div>