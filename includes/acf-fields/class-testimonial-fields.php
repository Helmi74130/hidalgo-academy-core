<?php
/**
 * ACF Fields for Testimonial CPT
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Testimonial ACF Fields Class
 */
class Hidalgo_Academy_Testimonial_Fields {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'acf/init', array( $this, 'create_fields' ) );
    }

    /**
     * Create ACF fields for Testimonial CPT
     */
    public function create_fields() {
        // Check if ACF is active
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group(
            array(
                'key'                   => 'group_hidalgo_academy_testimonial',
                'title'                 => __( 'Détails du témoignage', 'hidalgo-academy-core' ),
                'fields'                => array(
                    array(
                        'key'         => 'field_hidalgo_academy_testimonial_text',
                        'label'       => __( 'Texte du témoignage', 'hidalgo-academy-core' ),
                        'name'        => 'testimonial_text',
                        'type'        => 'textarea',
                        'required'    => 1,
                        'placeholder' => __( 'Entrez le texte du témoignage...', 'hidalgo-academy-core' ),
                        'rows'        => 4,
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_testimonial_photo',
                        'label'         => __( 'Photo', 'hidalgo-academy-core' ),
                        'name'          => 'testimonial_photo',
                        'type'          => 'image',
                        'required'      => 0,
                        'return_format' => 'array',
                    ),
                    array(
                        'key'         => 'field_hidalgo_academy_testimonial_name',
                        'label'       => __( 'Nom', 'hidalgo-academy-core' ),
                        'name'        => 'testimonial_name',
                        'type'        => 'text',
                        'required'    => 1,
                        'placeholder' => __( 'Nom', 'hidalgo-academy-core' ),
                    ),
                    array(
                        'key'         => 'field_hidalgo_academy_testimonial_title',
                        'label'       => __( 'Titre / Fonction', 'hidalgo-academy-core' ),
                        'name'        => 'testimonial_title',
                        'type'        => 'text',
                        'required'    => 1,
                        'placeholder' => __( 'Titre de la section', 'hidalgo-academy-core' ),
                    ),
                ),
                'location'              => array(
                    array(
                        array(
                            'param'    => 'post_type',
                            'operator' => '==',
                            'value'    => 'testimonial',
                        ),
                    ),
                ),
                'menu_order'            => 0,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
                'hide_on_screen'        => array(),
                'active'                => true,
                'description'           => '',
            )
        );
    }
}

// Initialize the class
new Hidalgo_Academy_Testimonial_Fields();
