<?php
/**
 * ACF Fields for Success Story CPT
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Success Story ACF Fields Class
 */
class Hidalgo_Academy_Success_Story_Fields {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'acf/init', array( $this, 'create_fields' ) );
    }

    /**
     * Create ACF fields for Success Story CPT
     */
    public function create_fields() {
        // Check if ACF is active
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group(
            array(
                'key'    => 'group_hidalgo_academy_success_story_fields',
                'title'  => __( 'Success Story - Informations', 'hidalgo-academy-core' ),
                'fields' => array(
                    array(
                        'key'      => 'field_hidalgo_academy_success_nom',
                        'label'    => __( 'Nom', 'hidalgo-academy-core' ),
                        'name'     => 'nom',
                        'type'     => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key'          => 'field_hidalgo_academy_success_origine',
                        'label'        => __( 'Origine', 'hidalgo-academy-core' ),
                        'name'         => 'origine',
                        'type'         => 'text',
                        'instructions' => __( 'Exemple : Ville, parcours, contexte…', 'hidalgo-academy-core' ),
                        'required'     => 0,
                    ),
                    array(
                        'key'      => 'field_hidalgo_academy_success_description',
                        'label'    => __( 'Description', 'hidalgo-academy-core' ),
                        'name'     => 'description',
                        'type'     => 'textarea',
                        'rows'     => 5,
                        'required' => 1,
                    ),
                ),
                'location'              => array(
                    array(
                        array(
                            'param'    => 'post_type',
                            'operator' => '==',
                            'value'    => 'success_story',
                        ),
                    ),
                ),
            )
        );
    }
}

// Initialize the class
new Hidalgo_Academy_Success_Story_Fields();
