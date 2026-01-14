<?php
/**
 * Événements Custom Post Type
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Événements CPT Class
 */
class Hidalgo_Academy_Evenements {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'init', array( $this, 'register_post_type' ) );
        add_action( 'init', array( $this, 'register_taxonomy' ) );
    }

    /**
     * Register Événements Custom Post Type
     */
    public function register_post_type() {
        $labels = array(
            'name'                  => __( 'Événements', 'hidalgo-academy-core' ),
            'singular_name'         => __( 'Événement', 'hidalgo-academy-core' ),
            'menu_name'             => __( 'Événements', 'hidalgo-academy-core' ),
            'name_admin_bar'        => __( 'Événement', 'hidalgo-academy-core' ),
            'add_new'               => __( 'Ajouter un nouvel événement', 'hidalgo-academy-core' ),
            'add_new_item'          => __( 'Ajouter un événement', 'hidalgo-academy-core' ),
            'new_item'              => __( 'Nouvel événement', 'hidalgo-academy-core' ),
            'edit_item'             => __( 'Modifier l\'événement', 'hidalgo-academy-core' ),
            'view_item'             => __( 'Voir l\'événement', 'hidalgo-academy-core' ),
            'all_items'             => __( 'Tous les événements', 'hidalgo-academy-core' ),
            'search_items'          => __( 'Rechercher un événement', 'hidalgo-academy-core' ),
            'not_found'             => __( 'Aucun événement trouvé', 'hidalgo-academy-core' ),
            'not_found_in_trash'    => __( 'Aucun événement dans la corbeille', 'hidalgo-academy-core' ),
            'featured_image'        => __( 'Image de l\'événement', 'hidalgo-academy-core' ),
            'set_featured_image'    => __( 'Définir l\'image de l\'événement', 'hidalgo-academy-core' ),
            'remove_featured_image' => __( 'Retirer l\'image de l\'événement', 'hidalgo-academy-core' ),
            'use_featured_image'    => __( 'Utiliser comme image d\'événement', 'hidalgo-academy-core' ),
        );

        $args = array(
            'labels'          => $labels,
            'public'          => true,
            'menu_icon'       => 'dashicons-calendar-alt',
            'menu_position'   => 5,
            'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
            'has_archive'     => true,
            'rewrite'         => array( 'slug' => 'evenements' ),
            'show_in_rest'    => true,
            'capability_type' => 'post',
        );

        register_post_type( 'evenement', $args );
    }

    /**
     * Register Event Taxonomy
     */
    public function register_taxonomy() {
        $labels = array(
            'name'          => __( 'Types d\'événements', 'hidalgo-academy-core' ),
            'singular_name' => __( 'Type d\'événement', 'hidalgo-academy-core' ),
            'search_items'  => __( 'Rechercher un type', 'hidalgo-academy-core' ),
            'all_items'     => __( 'Tous les types', 'hidalgo-academy-core' ),
            'edit_item'     => __( 'Modifier le type', 'hidalgo-academy-core' ),
            'update_item'   => __( 'Mettre à jour le type', 'hidalgo-academy-core' ),
            'add_new_item'  => __( 'Ajouter un nouveau type', 'hidalgo-academy-core' ),
            'new_item_name' => __( 'Nom du nouveau type', 'hidalgo-academy-core' ),
            'menu_name'     => __( 'Types d\'événements', 'hidalgo-academy-core' ),
        );

        $args = array(
            'hierarchical'      => true,
            'labels'            => $labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'rewrite'           => array( 'slug' => 'type-evenement' ),
            'show_in_rest'      => true,
        );

        register_taxonomy( 'type_evenement', array( 'evenement' ), $args );
    }
}

// Initialize the class
new Hidalgo_Academy_Evenements();
