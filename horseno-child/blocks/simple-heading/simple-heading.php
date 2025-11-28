<?php
/**
 * Simple Heading Block
 * Description: A test Gutenberg block with one text field rendered as H2.
 */

function register_simple_heading_block() {
    register_block_type(
        __DIR__,
        array(
            'api_version'     => 2,
            'render_callback' => 'render_simple_heading_block',
            'attributes'      => array(
                'headingText' => array(
                    'type'    => 'string',
                    'default' => 'Default Heading'
                ),
            ),
        )
    );
}
add_action( 'init', 'register_simple_heading_block' );

function render_simple_heading_block( $attributes ) {
    ob_start();
    include __DIR__ . '/simple-heading-template.php';
    return ob_get_clean();
}