<?php
/**
 * Registrations Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registrations CPT Class
 */
class Hidalgo_Academy_Registrations {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Register Registrations Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'          => __( 'Registrations', 'hidalgo-academy-core' ),
            'singular_name' => __( 'Registration', 'hidalgo-academy-core' ),
            'menu_name'     => __( 'Registrations', 'hidalgo-academy-core' ),
            'add_new'       => __( 'Add Registration', 'hidalgo-academy-core' ),
            'add_new_item'  => __( 'Add New Registration', 'hidalgo-academy-core' ),
            'edit_item'     => __( 'Edit Registration', 'hidalgo-academy-core' ),
            'new_item'      => __( 'New Registration', 'hidalgo-academy-core' ),
            'view_item'     => __( 'View Registration', 'hidalgo-academy-core' ),
            'search_items'  => __( 'Search Registrations', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'exclude_from_search' => true,
            'publicly_queryable'  => true,
            'supports'            => array( 'title' ),
            'rewrite'             => false,
            'has_archive'         => false,
            'menu_icon'           => 'dashicons-clipboard',
        );

        register_post_type( 'registrations', $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Registrations();
