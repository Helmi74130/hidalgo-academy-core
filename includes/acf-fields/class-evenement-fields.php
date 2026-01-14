<?php
/**
 * ACF Fields for Événement CPT
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Événement ACF Fields Class
 */
class Hidalgo_Academy_Evenement_Fields {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'acf/init', array( $this, 'create_fields' ) );
    }

    /**
     * Create ACF fields for Événement CPT
     */
    public function create_fields() {
        // Check if ACF is active
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group(
            array(
                'key'    => 'group_hidalgo_academy_evenement',
                'title'  => __( 'Détails de l\'événement', 'hidalgo-academy-core' ),
                'fields' => array(
                    array(
                        'key'            => 'field_hidalgo_academy_date_evenement',
                        'label'          => __( 'Date de l\'événement', 'hidalgo-academy-core' ),
                        'name'           => 'date_evenement',
                        'type'           => 'date_picker',
                        'required'       => 1,
                        'display_format' => 'd/m/Y',
                        'return_format'  => 'Y-m-d',
                        'first_day'      => 1,
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_type_evenement',
                        'label'         => __( 'Type d\'événement', 'hidalgo-academy-core' ),
                        'name'          => 'type_evenement',
                        'type'          => 'select',
                        'choices'       => array(
                            'match'        => __( 'Match', 'hidalgo-academy-core' ),
                            'entrainement' => __( 'Entraînement', 'hidalgo-academy-core' ),
                            'stage'        => __( 'Stage', 'hidalgo-academy-core' ),
                            'tournoi'      => __( 'Tournoi', 'hidalgo-academy-core' ),
                            'autre'        => __( 'Autre', 'hidalgo-academy-core' ),
                        ),
                        'default_value' => false,
                        'allow_null'    => 0,
                        'multiple'      => 0,
                        'ui'            => 1,
                        'ajax'          => 0,
                        'return_format' => 'value',
                        'placeholder'   => '',
                    ),
                    array(
                        'key'          => 'field_hidalgo_academy_description_evenement',
                        'label'        => __( 'Description', 'hidalgo-academy-core' ),
                        'name'         => 'description_evenement',
                        'type'         => 'wysiwyg',
                        'tabs'         => 'all',
                        'toolbar'      => 'basic',
                        'media_upload' => 0,
                    ),
                    array(
                        'key'         => 'field_hidalgo_academy_propose_par',
                        'label'       => __( 'Proposé par', 'hidalgo-academy-core' ),
                        'name'        => 'propose_par',
                        'type'        => 'text',
                        'placeholder' => __( 'Nom du coach, joueur ou responsable', 'hidalgo-academy-core' ),
                    ),
                ),
                'location'              => array(
                    array(
                        array(
                            'param'    => 'post_type',
                            'operator' => '==',
                            'value'    => 'evenement',
                        ),
                    ),
                ),
                'position'              => 'normal',
                'style'                 => 'seamless',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen'        => '',
            )
        );
    }
}

// Initialize the class
new Hidalgo_Academy_Evenement_Fields();
