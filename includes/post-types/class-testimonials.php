<?php
/**
 * Testimonials Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Testimonials CPT Class
 */
class Hidalgo_Academy_Testimonials {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Register Testimonials Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'          => __( 'Témoignages', 'hidalgo-academy-core' ),
            'singular_name' => __( 'Témoignage', 'hidalgo-academy-core' ),
            'add_new'       => __( 'Ajouter un témoignage', 'hidalgo-academy-core' ),
            'add_new_item'  => __( 'Ajouter un nouveau témoignage', 'hidalgo-academy-core' ),
            'edit_item'     => __( 'Modifier le témoignage', 'hidalgo-academy-core' ),
            'new_item'      => __( 'Nouveau témoignage', 'hidalgo-academy-core' ),
            'view_item'     => __( 'Voir le témoignage', 'hidalgo-academy-core' ),
            'search_items'  => __( 'Rechercher des témoignages', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'       => $labels,
            'public'       => true,
            'show_in_rest' => true,
            'supports'     => array( 'title', 'editor', 'thumbnail' ),
            'has_archive'  => false,
            'rewrite'      => false,
            'menu_icon'    => 'dashicons-format-quote',
        );

        register_post_type( 'testimonial', $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Testimonials();
