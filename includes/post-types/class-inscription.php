<?php
/**
 * Inscription Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Inscription CPT Class
 */
class Hidalgo_Academy_Inscription {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Register Inscription Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'          => __( 'Inscriptions', 'hidalgo-academy-core' ),
            'singular_name' => __( 'Inscription', 'hidalgo-academy-core' ),
            'menu_name'     => __( 'Inscriptions', 'hidalgo-academy-core' ),
            'add_new'       => __( 'Add Inscription', 'hidalgo-academy-core' ),
            'add_new_item'  => __( 'Add New Inscription', 'hidalgo-academy-core' ),
            'edit_item'     => __( 'Edit Inscription', 'hidalgo-academy-core' ),
            'new_item'      => __( 'New Inscription', 'hidalgo-academy-core' ),
            'view_item'     => __( 'View Inscription', 'hidalgo-academy-core' ),
            'search_items'  => __( 'Search Inscriptions', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'       => $labels,
            'public'       => false, // Non public
            'show_ui'      => true,  // Visible dans l'admin
            'show_in_rest' => true,
            'supports'     => array( 'title', 'custom-fields' ),
            'menu_icon'    => 'dashicons-database',
            'rewrite'      => false,
            'has_archive'  => false,
        );

        register_post_type( 'inscription', $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Inscription();
