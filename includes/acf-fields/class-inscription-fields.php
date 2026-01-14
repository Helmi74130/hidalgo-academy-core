<?php
/**
 * ACF Fields for Inscription CPT
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Inscription ACF Fields Class
 */
class Hidalgo_Academy_Inscription_Fields {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'acf/init', array( $this, 'create_fields' ) );
    }

    /**
     * Create ACF fields for Inscription CPT
     */
    public function create_fields() {
        // Check if ACF is active
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group(
            array(
                'key'                   => 'group_hidalgo_academy_inscription',
                'title'                 => __( 'Détails de l\'inscription', 'hidalgo-academy-core' ),
                'fields'                => array(
                    array(
                        'key'       => 'field_hidalgo_academy_parent_name',
                        'label'     => __( 'Nom du parent', 'hidalgo-academy-core' ),
                        'name'      => 'parent_name',
                        'type'      => 'text',
                        'required'  => 1,
                    ),
                    array(
                        'key'       => 'field_hidalgo_academy_parent_email',
                        'label'     => __( 'Email du parent', 'hidalgo-academy-core' ),
                        'name'      => 'parent_email',
                        'type'      => 'email',
                        'required'  => 1,
                    ),
                    array(
                        'key'       => 'field_hidalgo_academy_phone_number',
                        'label'     => __( 'Numéro de téléphone', 'hidalgo-academy-core' ),
                        'name'      => 'phone_number',
                        'type'      => 'text',
                    ),
                    array(
                        'key'       => 'field_hidalgo_academy_child_name',
                        'label'     => __( 'Nom de l\'enfant', 'hidalgo-academy-core' ),
                        'name'      => 'child_name',
                        'type'      => 'text',
                        'required'  => 1,
                    ),
                    array(
                        'key'            => 'field_hidalgo_academy_date_of_birth',
                        'label'          => __( 'Date de naissance', 'hidalgo-academy-core' ),
                        'name'           => 'date_of_birth',
                        'type'           => 'date_picker',
                        'required'       => 1,
                        'display_format' => 'd/m/Y',
                        'return_format'  => 'd/m/Y',
                    ),
                    array(
                        'key'       => 'field_hidalgo_academy_country',
                        'label'     => __( 'Pays', 'hidalgo-academy-core' ),
                        'name'      => 'country',
                        'type'      => 'text',
                        'required'  => 1,
                    ),
                    array(
                        'key'        => 'field_hidalgo_academy_need_visa',
                        'label'      => __( 'Besoin d\'un visa', 'hidalgo-academy-core' ),
                        'name'       => 'need_visa',
                        'type'       => 'select',
                        'required'   => 1,
                        'choices'    => array(
                            'Yes' => __( 'Oui', 'hidalgo-academy-core' ),
                            'No'  => __( 'Non', 'hidalgo-academy-core' ),
                        ),
                        'allow_null' => 0,
                    ),
                    array(
                        'key'       => 'field_hidalgo_academy_parent_confirmation',
                        'label'     => __( 'Confirmation parent/tuteur', 'hidalgo-academy-core' ),
                        'name'      => 'parent_confirmation',
                        'type'      => 'true_false',
                        'required'  => 1,
                        'ui'        => 1,
                    ),
                ),
                'location'              => array(
                    array(
                        array(
                            'param'    => 'post_type',
                            'operator' => '==',
                            'value'    => 'inscription',
                        ),
                    ),
                ),
                'menu_order'            => 0,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'active'                => true,
                'description'           => '',
            )
        );
    }
}

// Initialize the class
new Hidalgo_Academy_Inscription_Fields();
