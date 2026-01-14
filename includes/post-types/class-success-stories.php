<?php
/**
 * Success Stories Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Success Stories CPT Class
 */
class Hidalgo_Academy_Success_Stories {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
    }

    /**
     * Register Success Stories Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'               => __( 'Success Stories', 'hidalgo-academy-core' ),
            'singular_name'      => __( 'Success Story', 'hidalgo-academy-core' ),
            'add_new'            => __( 'Ajouter une Success Story', 'hidalgo-academy-core' ),
            'add_new_item'       => __( 'Ajouter une nouvelle Success Story', 'hidalgo-academy-core' ),
            'edit_item'          => __( 'Modifier la Success Story', 'hidalgo-academy-core' ),
            'new_item'           => __( 'Nouvelle Success Story', 'hidalgo-academy-core' ),
            'view_item'          => __( 'Voir la Success Story', 'hidalgo-academy-core' ),
            'search_items'       => __( 'Rechercher', 'hidalgo-academy-core' ),
            'not_found'          => __( 'Aucune Success Story trouvée', 'hidalgo-academy-core' ),
            'not_found_in_trash' => __( 'Aucune Success Story dans la corbeille', 'hidalgo-academy-core' ),
            'menu_name'          => __( 'Success Stories', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'              => $labels,
            'public'              => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'menu_icon'           => 'dashicons-awards',
            'supports'            => array( 'title', 'editor', 'thumbnail' ),
            'has_archive'         => false,
            'rewrite'             => array(
                'slug'       => 'success-story',
                'with_front' => false,
            ),
            'publicly_queryable'  => true,
            'exclude_from_search' => true,
            'show_in_rest'        => true,
        );

        register_post_type( 'success_story', $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Success_Stories();
