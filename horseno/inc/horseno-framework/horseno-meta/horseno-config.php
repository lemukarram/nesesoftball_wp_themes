<?php

/**
 * Include and setup custom metaboxes and fields. (make sure you copy this file to outside the CMB2 directory)
 *
 * Be sure to replace all instances of 'yourprefix_' with your project's prefix.
 * http://nacin.com/2010/05/11/in-wordpress-prefix-everything/
 *
 * @category YourThemeOrPlugin
 * @package  Demo_CMB2
 * @license  http://www.opensource.org/licenses/gpl-license.php GPL v2.0 (or later)
 * @link     https://github.com/WebDevStudios/CMB2
 */

 /**
 * Only return default value if we don't have a post ID (in the 'post' query variable)
 *
 * @param  bool  $default On/Off (true/false)
 * @return mixed          Returns true or '', the blank default
 */
function horseno_set_checkbox_default_for_new_post( $default ) {
	return isset( $_GET['post'] ) ? '' : ( $default ? (string) $default : '' );
}

add_action( 'cmb2_admin_init', 'horseno_register_metabox' );

/**
 * Hook in and add a demo metabox. Can only happen on the 'cmb2_admin_init' or 'cmb2_init' hook.
 */

function horseno_register_metabox() {

	$prefix = '_horseno_';
 
	$prefixpage = '_horsenopage_';

	$horseno_post_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'blog_post_control',
		'title'         => esc_html__( 'Post Thumb Controller', 'horseno' ),
		'object_types'  => array( 'post' ), // Post type
		'closed'        => true
	) );
	$horseno_post_meta->add_field( array(
		'name' => esc_html__( 'Post Format Video', 'horseno' ),
		'desc' => esc_html__( 'Use This Field When Post Format Video', 'horseno' ),
		'id'   => $prefix . 'post_format_video',
        'type' => 'text_url',
    ) );
	$horseno_post_meta->add_field( array(
		'name' => esc_html__( 'Post Thumbnail For Video', 'horseno' ),
		'desc' => esc_html__( 'Use This Field When You Want A Video In Post Thumbnail', 'horseno' ),
		'id'   => $prefix . 'post_format_video_thumbnail',
        'type' => 'file',
    ) );
	$horseno_post_meta->add_field( array(
		'name' => esc_html__( 'Post Format Audio', 'horseno' ),
		'desc' => esc_html__( 'Use This Field When Post Format Audio', 'horseno' ),
		'id'   => $prefix . 'post_format_audio',
        'type' => 'oembed',
    ) );
	$horseno_post_meta->add_field( array(
		'name' => esc_html__( 'Post Thumbnail For Slider', 'horseno' ),
		'desc' => esc_html__( 'Use This Field When You Want A Slider In Post Thumbnail', 'horseno' ),
		'id'   => $prefix . 'post_format_slider',
        'type' => 'file_list',
    ) );

	$horseno_page_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'page_meta_section',
		'title'         => esc_html__( 'Page Meta', 'horseno' ),
		'object_types'  => array( 'page' ), // Post type
        'closed'        => true
    ) );

    $horseno_page_meta->add_field( array(
		'name' => esc_html__( 'Page Breadcrumb Area', 'horseno' ),
		'desc' => esc_html__( 'check to display page breadcrumb area.', 'horseno' ),
		'id'   => $prefix . 'page_breadcrumb_area',
        'type' => 'select',
        'default' => '1',
        'options'   => array(
            '1'   => esc_html__('Show','horseno'),
            '2'     => esc_html__('Hide','horseno'),
        )
    ) );


    $horseno_page_meta->add_field( array(
		'name' => esc_html__( 'Page Breadcrumb Settings', 'horseno' ),
		'id'   => $prefix . 'page_breadcrumb_settings',
        'type' => 'select',
        'default'   => 'global',
        'options'   => array(
            'global'   => esc_html__( 'Global Settings', 'horseno' ),
            'page'     => esc_html__( 'Page Settings', 'horseno' ),
        )
	) );

	$horseno_page_meta->add_field( array(
	    'name'    => esc_html__( 'Breadcumb Image', 'horseno' ),
	    'desc'    => esc_html__( 'Upload an image or enter an URL.', 'horseno' ),
	    'id'      => $prefix . 'breadcumb_image',
	    'type'    => 'file',
	    // Optional:
	    'options' => array(
	        'url' => false, // Hide the text input for the url
	    ),
	    'text'    => array(
	        'add_upload_file_text' => __( 'Add File', 'horseno' ) // Change upload button text. Default: "Add or Upload File"
	    ),
	    'preview_size' => 'large', // Image size to use when previewing in the admin.
	) );

    $horseno_page_meta->add_field( array(
		'name' => esc_html__( 'Page Title', 'horseno' ),
		'desc' => esc_html__( 'check to display Page Title.', 'horseno' ),
		'id'   => $prefix . 'page_title',
        'type' => 'select',
        'default' => '1',
        'options'   => array(
            '1'   	=> esc_html__( 'Show','horseno'),
            '2'     => esc_html__( 'Hide','horseno'),
        )
	) );

    $horseno_page_meta->add_field( array(
		'name' => esc_html__( 'Page Title Settings', 'horseno' ),
		'id'   => $prefix . 'page_title_settings',
        'type' => 'select',
        'options'   => array(
            'default'  => esc_html__('Default Title','horseno'),
            'custom'  => esc_html__('Custom Title','horseno'),
        ),
        'default'   => 'default'
    ) );

    $horseno_page_meta->add_field( array(
		'name' => esc_html__( 'Custom Page Title', 'horseno' ),
		'id'   => $prefix . 'custom_page_title',
        'type' => 'text'
    ) );

    $horseno_page_meta->add_field( array(
		'name' => esc_html__( 'Breadcrumb', 'horseno' ),
		'desc' => esc_html__( 'Select Show to display breadcrumb area', 'horseno' ),
		'id'   => $prefix . 'page_breadcrumb_trigger',
        'type' => 'switch_btn',
        'default' => horseno_set_checkbox_default_for_new_post( true ),
    ) );

    $horseno_layout_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'page_layout_section',
		'title'         => esc_html__( 'Page Layout', 'horseno' ),
        'context' 		=> 'side',
        'priority' 		=> 'high',
        'object_types'  => array( 'page' ), // Post type
        'closed'        => true
	) );

	$horseno_layout_meta->add_field( array(
		'desc'       => esc_html__( 'Set page layout container,container fluid,fullwidth or both. It\'s work only in template builder page.', 'horseno' ),
		'id'         => $prefix . 'custom_page_layout',
		'type'       => 'radio',
        'options' => array(
            '1' => esc_html__( 'Container', 'horseno' ),
            '2' => esc_html__( 'Container Fluid', 'horseno' ),
            '3' => esc_html__( 'Fullwidth', 'horseno' ),
        ),
	) );
}

add_action( 'cmb2_admin_init', 'horseno_register_taxonomy_metabox' );
/**
 * Hook in and add a metabox to add fields to taxonomy terms
 */
function horseno_register_taxonomy_metabox() {

    $prefix = '_horseno_';
	/**
	 * Metabox to add fields to categories and tags
	 */
	$horseno_term_meta = new_cmb2_box( array(
		'id'               => $prefix.'term_edit',
		'title'            => esc_html__( 'Category Metabox', 'horseno' ),
		'object_types'     => array( 'term' ),
		'taxonomies'       => array( 'category'),
	) );
	$horseno_term_meta->add_field( array(
		'name'     => esc_html__( 'Extra Info', 'horseno' ),
		'id'       => $prefix.'term_extra_info',
		'type'     => 'title',
		'on_front' => false,
	) );
	$horseno_term_meta->add_field( array(
		'name' => esc_html__( 'Category Image', 'horseno' ),
		'desc' => esc_html__( 'Set Category Image', 'horseno' ),
		'id'   => $prefix.'term_avatar',
        'type' => 'file',
        'text'    => array(
			'add_upload_file_text' => esc_html__('Add Image','horseno') // Change upload button text. Default: "Add or Upload File"
		),
	) );
	

	

	/**
	 * Metabox to add fields to class widget
	 */
	
	 $horseno_term_class = new_cmb2_box( array(
		'id'               => $prefix.'class',
		'title'            => esc_html__( 'class Metabox', 'horseno' ),
		'object_types'     => array( 'horseno_class' ),
	) );

	$horseno_term_class->add_field( array(
		'name'     => esc_html__( 'Class Info', 'horseno' ),
		'id'       => $prefix.'class_list',
		'type'     => 'wysiwyg',
		'default'  => esc_html__( '11 - 13 Years','horseno' ),
	) );


	$horseno_term_class->add_field( array(
		'name'     => esc_html__( 'Price', 'horseno' ),
		'id'       => $prefix.'class_price',
		'type'     => 'text',
		'default'  => esc_html__( '$29','horseno' ),
	) );
	
	$horseno_term_class->add_field( array(
		'name'     => esc_html__( 'Duration', 'horseno' ),
		'id'       => $prefix.'class_duration',
		'type'     => 'text',
		'default'  => esc_html__( '/ month','horseno' ),
	) );


	/**
	 * Metabox to add fields to Teachers widget
	 */
	
	 $horseno_term_teachers = new_cmb2_box( array(
		'id'               => $prefix.'teachers',
		'title'            => esc_html__( 'Teachers Metabox', 'horseno' ),
		'object_types'     => array( 'horseno_teacher' ),
	) );

	$horseno_term_teachers->add_field( array(
		'name'     => esc_html__( 'Designation', 'horseno' ),
		'id'       => $prefix.'teachers_designation',
		'type'     => 'text',
		'default'  => esc_html__( 'Principal and Manager','horseno' ),
	) );

	$horseno_term_teachers->add_field( array(
		'name'     => esc_html__( 'Phone Number', 'horseno' ),
		'id'       => $prefix.'teachers_number',
		'type'     => 'text',
		'default'  => esc_html__( '+44 (0) 207 689 7888','horseno' ),
	) );

	$profiles_group = $horseno_term_teachers->add_field( array(
        'id'          => $prefix . 'profiles',
        'type'        => 'group',
        'description' => __( 'Add social profiles', 'horseno' ),
        'options'     => array(
            'group_title'   => __( 'Profile {#}', 'horseno' ),
            'add_button'    => __( 'Add Another Profile', 'horseno' ),
            'remove_button' => __( 'Remove Profile', 'horseno' ),
            'sortable'      => true,
        ),
    ) );

    // Add fields to the repeatable group
    $horseno_term_teachers->add_group_field( $profiles_group, array(
        'name' => __( 'Social Network', 'horseno' ),
        'id'   => 'network',
        'type' => 'text',
    ) );

    $horseno_term_teachers->add_group_field( $profiles_group, array(
        'name' => __( 'Profile URL', 'horseno' ),
        'id'   => 'url',
        'type' => 'text_url',
    ) );

}
