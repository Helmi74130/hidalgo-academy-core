<?php
/**
 * Staff Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Staff CPT Class
 */
class Hidalgo_Academy_Staff {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Register Staff Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'               => __( 'Staff', 'hidalgo-academy-core' ),
            'singular_name'      => __( 'Staff Member', 'hidalgo-academy-core' ),
            'menu_name'          => __( 'Staff', 'hidalgo-academy-core' ),
            'name_admin_bar'     => __( 'Staff Member', 'hidalgo-academy-core' ),
            'add_new'            => __( 'Add Member', 'hidalgo-academy-core' ),
            'add_new_item'       => __( 'Add New Staff Member', 'hidalgo-academy-core' ),
            'new_item'           => __( 'New Staff Member', 'hidalgo-academy-core' ),
            'edit_item'          => __( 'Edit Staff Member', 'hidalgo-academy-core' ),
            'view_item'          => __( 'View Staff Member', 'hidalgo-academy-core' ),
            'all_items'          => __( 'All Staff', 'hidalgo-academy-core' ),
            'search_items'       => __( 'Search Staff', 'hidalgo-academy-core' ),
            'not_found'          => __( 'No staff members found', 'hidalgo-academy-core' ),
            'not_found_in_trash' => __( 'No staff members found in Trash', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'       => $labels,
            'public'       => true,
            'menu_icon'    => 'dashicons-groups',
            'supports'     => array( 'title', 'thumbnail', 'editor' ),
            'has_archive'  => true,
            'rewrite'      => array( 'slug' => 'staff' ),
            'show_in_rest' => true,
        );

        register_post_type( 'staff', $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Staff();
