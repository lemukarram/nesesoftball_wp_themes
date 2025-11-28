<?php

/**
 * @Packge     : Horseno
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://themeforest.net/user/vecuro_themes
 *
 */

// Block direct access
if (!defined('ABSPATH')) {
    exit();
}

if (class_exists('ReduxFramework')) {
    $horseno404title         = horseno_opt('horseno_fof_error_number');
    $horseno404subtitle      = horseno_opt('horseno_fof_title');
    $horseno404desc          = horseno_opt('horseno_fof_subtitle');
    $horseno404btntext       = horseno_opt('horseno_fof_btn_text');
    $horseno404plcaeholder   = horseno_opt('horseno_fof_placeholder');
    $horseno404copyright     = horseno_opt('horseno_fof_copyright_text');
    $horseno404menu          = horseno_opt('horseno_fof_menu');
    $horseno_404_image       = horseno_opt('horseno_error_bg', 'url');
} else {
    $horseno404title         = __('Oops! That Page Can\'t Be <span> Found. </span>', 'horseno');
    $horseno404subtitle      = __('Error Page', 'horseno');
    $horseno404btntext       = __('Go Back To Home', 'horseno');
    $horseno404desc          = __('Unfortunately, something went wrong and this page does not exist. Try using the search or return to the previous page.', 'horseno');
    $horseno404plcaeholder   = __('Search....', 'horseno');
    $horseno404copyright     = __('© COPYRIGHT 2024 ALL RIGHT RESERVED.', 'horseno');
    $horseno404menu          = __('', 'horseno');
    $horseno_404_image       = get_template_directory_uri() . '/assets/img/404.png';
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
    'sup'       => array(),
    'sub'       => array(),
    'li'        => array(),
);

// get header
get_header(); ?>
<section class="space-top space-bottom">
    <div class="container">
        <?php if (!empty($horseno_404_image)): ?>
            <div class="wow animate__fadeInUp" data-wow-delay="0.35s">
                <img class="mb-50" src="<?php echo esc_url($horseno_404_image); ?>" alt="404">
            </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="text-center wow animate__fadeInUp" data-wow-delay="0.55s">
                    <div class="title-area animation-style1 title-anime">
                        <span class="sec-subtitle text-theme title-anime__title">
                            <svg width="20" height="9" viewBox="0 0 20 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0 3C0 1.34315 1.34315 0 3 0H20V3H0Z" fill="#588157" />
                                <path d="M6 9C6 7.34315 7.34315 6 9 6H20V9H6Z" fill="#588157" />
                            </svg>
                            <?php echo wp_kses($horseno404subtitle, $allowhtml); ?>

                            <svg width="20" height="9" viewBox="0 0 20 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 3C20 1.34315 18.6569 0 17 0H0V3H20Z" fill="#588157" />
                                <path d="M14 9C14 7.34315 12.6569 6 11 6H0V9H14Z" fill="#588157" />
                            </svg>
                        </span>
                        <h2 class="sec-title text-title title-anime__title">
                            <?php echo wp_kses($horseno404title, $allowhtml); ?>
                        </h2>
                    </div>
                    <p class="error-text wow animate__fadeInUp" data-wow-delay="0.75s">
                        <?php echo wp_kses($horseno404desc, $allowhtml); ?>
                    </p>
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="vs-btn wow animate__bounceInUp" data-wow-delay="0.85s">
                        <?php echo wp_kses($horseno404btntext, $allowhtml); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Error End -->
<?php
//footer
get_footer();
