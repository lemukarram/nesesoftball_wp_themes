<?php
/**
 * Plugin Name: Sports Teams Block
 * Description: Gutenberg block to display multiple sports teams with image, name, and description.
 * Author: Your Name
 * Version: 1.0.0
 * Text Domain: sports-teams
 */

if ( ! function_exists( 'register_sports_teams_block' ) ) {
    function register_sports_teams_block() {

        // Optional: enqueue a tiny style handle if you want to scope custom CSS later
        wp_register_style(
            'custom-sports-teams-style',
            false,
            array(),
            '1.0.0'
        );

        register_block_type(
            __DIR__,
            array(
                'api_version'     => 2,
                'render_callback' => 'render_sports_teams_block',
                'style'           => 'custom-sports-teams-style',
                'attributes'      => array(
                    'teams' => array(
                        'type'    => 'array',
                        'default' => array(),
                        'items'   => array(
                            'type'       => 'object',
                            'properties' => array(
                                'teamImage' => array(
                                    'type'    => 'string',
                                    'default' => ''
                                ),
                                'teamName' => array(
                                    'type'    => 'string',
                                    'default' => ''
                                ),
                                'teamDescription' => array(
                                    'type'    => 'string',
                                    'default' => ''
                                ),
                            ),
                        ),
                    ),
                    // Optional layout controls for grid columns
                    'columns' => array(
                        'type'    => 'number',
                        'default' => 3
                    ),
                    'cardMaxWidth' => array(
                        'type'    => 'string',
                        'default' => ''
                    )
                ),
            )
        );
    }
    add_action( 'init', 'register_sports_teams_block' );
}

if ( ! function_exists( 'render_sports_teams_block' ) ) {
    function render_sports_teams_block( $attributes ) {
        // Make $attributes available to the template file
        if ( ! is_array( $attributes ) ) {
            $attributes = array();
        }

        ob_start();
        include __DIR__ . '/sports-team-template.php';
        return ob_get_clean();
    }
}