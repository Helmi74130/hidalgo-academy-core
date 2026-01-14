<?php
/**
 * Bricks Form Handler for Inscription
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Bricks Inscription Handler Class
 */
class Hidalgo_Academy_Bricks_Inscription_Handler {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'bricks/form/custom_action', array( $this, 'handle_inscription' ), 10, 1 );
    }

    /**
     * Handle inscription form submission
     *
     * @param object $form Form object
     */
    public function handle_inscription( $form ) {
        $fields  = $form->get_fields();
        $form_id = $fields['formId'];

        // Log for debugging
        error_log( '=== HIDALGO ACADEMY INSCRIPTION FORM SUBMISSION ===' );
        error_log( 'Form ID: ' . $form_id );

        // Replace 'sbfggm' with your exact form ID
        if ( $form_id !== 'sbfggm' ) {
            error_log( 'Form ID does not match. Expected: sbfggm, Received: ' . $form_id );
            return;
        }

        error_log( 'Form ID matches ✓' );

        // Get form values
        $parent_name     = isset( $fields['form-field-db6bc9'] ) ? sanitize_text_field( $fields['form-field-db6bc9'] ) : '';
        $parent_email    = isset( $fields['form-field-6ad85d'] ) ? sanitize_email( $fields['form-field-6ad85d'] ) : '';
        $phone_number    = isset( $fields['form-field-ikjrym'] ) ? sanitize_text_field( $fields['form-field-ikjrym'] ) : '';
        $child_name      = isset( $fields['form-field-orjemv'] ) ? sanitize_text_field( $fields['form-field-orjemv'] ) : '';
        $date_of_birth   = isset( $fields['form-field-uqbpka'] ) ? sanitize_text_field( $fields['form-field-uqbpka'] ) : '';
        $country         = isset( $fields['form-field-oqviap'] ) ? sanitize_text_field( $fields['form-field-oqviap'] ) : '';
        $need_visa       = isset( $fields['form-field-aiysfc'] ) ? sanitize_text_field( $fields['form-field-aiysfc'] ) : '';

        // Handle checkbox - Bricks returns array or string depending on config
        $parent_confirmation = false;
        if ( isset( $fields['form-field-somihi'] ) ) {
            $confirmation_raw = $fields['form-field-somihi'];
            // If it's an array, check if it's not empty
            if ( is_array( $confirmation_raw ) && ! empty( $confirmation_raw ) ) {
                $parent_confirmation = true;
            } elseif ( is_string( $confirmation_raw ) && ! empty( $confirmation_raw ) ) {
                // If it's a string, check if not empty
                $parent_confirmation = true;
            }
            error_log( 'Confirmation raw: ' . print_r( $confirmation_raw, true ) );
        }

        // Log values
        error_log( 'Parent Name: ' . $parent_name );
        error_log( 'Parent Email: ' . $parent_email );
        error_log( 'Child Name: ' . $child_name );
        error_log( 'Country: ' . $country );
        error_log( 'Need Visa: ' . $need_visa );
        error_log( 'Parent Confirmation: ' . ( $parent_confirmation ? 'true' : 'false' ) );

        // Create post title
        $post_title = sprintf(
            __( 'Inscription de %s - %s', 'hidalgo-academy-core' ),
            $parent_name,
            gmdate( 'd/m/Y H:i' )
        );

        error_log( 'Creating post: ' . $post_title );

        // Create the post
        $post_id = wp_insert_post(
            array(
                'post_type'   => 'inscription',
                'post_title'  => $post_title,
                'post_status' => 'publish',
                'post_author' => 0,
            )
        );

        error_log( 'Post ID returned: ' . $post_id );
        error_log( 'Is WP Error: ' . ( is_wp_error( $post_id ) ? 'YES' : 'NO' ) );

        // If post was created successfully
        if ( ! is_wp_error( $post_id ) ) {
            error_log( 'Post created successfully! ID: ' . $post_id );

            // Save custom fields
            update_post_meta( $post_id, 'parent_name', $parent_name );
            update_post_meta( $post_id, 'parent_email', $parent_email );
            update_post_meta( $post_id, 'phone_number', $phone_number );
            update_post_meta( $post_id, 'child_name', $child_name );
            update_post_meta( $post_id, 'date_of_birth', $date_of_birth );
            update_post_meta( $post_id, 'country', $country );
            update_post_meta( $post_id, 'need_visa', $need_visa );
            update_post_meta( $post_id, 'parent_confirmation', $parent_confirmation ? '1' : '0' );

            error_log( 'Metadata saved ✓' );

            // Success
            $form->set_result(
                array(
                    'action'  => 'hidalgo_academy_enregistrer_inscription',
                    'type'    => 'success',
                    'message' => __( 'Inscription enregistrée avec succès !', 'hidalgo-academy-core' ),
                )
            );

            error_log( '=== END SUBMISSION - SUCCESS ===' );
        } else {
            error_log( 'ERROR: ' . $post_id->get_error_message() );

            // Error
            $form->set_result(
                array(
                    'action'  => 'hidalgo_academy_enregistrer_inscription',
                    'type'    => 'error',
                    'message' => sprintf(
                        __( 'Erreur lors de l\'enregistrement: %s', 'hidalgo-academy-core' ),
                        $post_id->get_error_message()
                    ),
                )
            );

            error_log( '=== END SUBMISSION - ERROR ===' );
        }
    }
}

// Initialize the class
new Hidalgo_Academy_Bricks_Inscription_Handler();
