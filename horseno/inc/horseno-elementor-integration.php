<?php

$kit_id            = get_option( 'elementor_active_kit' );
$elmentor_new_meta = get_post_meta( $kit_id, '_elementor_page_settings' );
$elmentor_new_meta = [

    'system_colors' => [
        '_id'   => 'primary',
        'name'  => 'Primary',
        'color' => '#00000',
    ],

];

$elmentor_old_meta = get_post_meta( $kit_id, '_elementor_page_settings' );

function horseno_opt_update_globals_from_elementor() {
    $horseno_opt = get_option( 'horseno_opt' );

    $kit_id = get_option( 'elementor_active_kit' );

    $meta_old = get_post_meta( $kit_id, '_elementor_page_settings', true );

    if ( !is_wp_error( $meta_old ) && is_array( $meta_old ) ) {
        $meta_new = $meta_old;
    } else {
    }

    $meta_new = [
        'system_colors'     => [],
        'system_typography' => [],
        '__globals__'       => [],
    ];
    $meta_new['system_colors'][0] = [
        '_id'   => 'horseno_opt_primary',
        'title' => 'Primary',
        'color' => $horseno_opt['horseno_primary'],
    ];
    $meta_new['system_colors'][1] = [
        '_id'   => 'horseno_opt_secondary',
        'title' => 'Secondary',
        'color' => $horseno_opt['horseno_secondary'],
    ];
    $meta_new['system_colors'][2] = [
        '_id'   => 'horseno_opt_headline',
        'title' => 'Heading',
        'color' => $horseno_opt['horseno_heading_color'],
    ];
    $meta_new['system_colors'][3] = [
        '_id'   => 'horseno_opt_body',
        'title' => 'Body',
        'color' => $horseno_opt['horseno_body_color'],
    ];

    $meta_new['system_colors'][4] = [
        '_id'   => 'horseno_opt_body_bg',
        'title' => 'Body Background',
        'color' => $horseno_opt['horseno_body_bg'],
    ];

    $meta_new['system_colors'][5] = [
        '_id'   => 'horseno_opt_light_color',
        'title' => 'Light Color',
        'color' => $horseno_opt['light_color'],
    ];
    $meta_new['system_colors'][6] = [
        '_id'   => 'horseno_opt_black_color',
        'title' => 'Black Color',
        'color' => $horseno_opt['black_color'],
    ];
    $meta_new['system_colors'][7] = [
        '_id'   => 'horseno_opt_white_color',
        'title' => 'White Color',
        'color' => $horseno_opt['white_color'],
    ];
    $meta_new['system_colors'][8] = [
        '_id'   => 'horseno_opt_yellow_color',
        'title' => 'Yellow Color',
        'color' => $horseno_opt['yellow_color'],
    ];
    $meta_new['system_colors'][9] = [
        '_id'   => 'horseno_opt_success_color',
        'title' => 'Success Color',
        'color' => $horseno_opt['success_color'],
    ];
    $meta_new['system_colors'][10] = [
        '_id'   => 'horseno_opt_error_color',
        'title' => 'Error Color',
        'color' => $horseno_opt['error_color'],
    ];
    $meta_new['system_colors'][11] = [
        '_id'   => 'horseno_opt_border_color',
        'title' => 'Border Color',
        'color' => $horseno_opt['border_color'],
    ];
    $meta_new['system_colors'][12] = [
        '_id'   => 'horseno_opt_horseno_smoke',
        'title' => 'Smoke Color',
        'color' => $horseno_opt['horseno_smoke'],
    ];
    $result = update_post_meta( $kit_id, '_elementor_page_settings', $meta_new );

    //update site kit css (will generate the new css with the new globals)
    if ( class_exists( '\Elementor\Plugin' ) ) {

        $elem_clear_cache = new \Elementor\Core\Files\Manager();

        $elem_clear_cache->clear_cache();
    }

    return $result;
}
add_action( 'redux/options/horseno_opt/saved', 'horseno_opt_update_globals_from_elementor' );

$horseno_opt = get_option( 'horseno_opt' );