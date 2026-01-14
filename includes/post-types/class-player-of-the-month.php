<?php
/**
 * Player of the Month Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Player of the Month CPT Class
 */
class Hidalgo_Academy_Player_Of_The_Month {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Register Player of the Month Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'          => __( 'Players of the Month', 'hidalgo-academy-core' ),
            'singular_name' => __( 'Player of the Month', 'hidalgo-academy-core' ),
            'menu_name'     => __( 'Player of the Month', 'hidalgo-academy-core' ),
            'add_new'       => __( 'Add Player', 'hidalgo-academy-core' ),
            'add_new_item'  => __( 'Add New Player', 'hidalgo-academy-core' ),
            'edit_item'     => __( 'Edit Player', 'hidalgo-academy-core' ),
            'new_item'      => __( 'New Player', 'hidalgo-academy-core' ),
            'view_item'     => __( 'View Player', 'hidalgo-academy-core' ),
            'search_items'  => __( 'Search Players', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'       => $labels,
            'public'       => true,
            'menu_icon'    => 'dashicons-star-filled',
            'supports'     => array(
                'title',     // Nom du joueur
                'editor',    // Description
                'thumbnail', // Photo
            ),
            'show_in_rest' => true,
            'has_archive'  => false,
            'rewrite'      => array( 'slug' => 'player-of-the-month' ),
        );

        register_post_type( 'player_of_the_month', $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Player_Of_The_Month();
