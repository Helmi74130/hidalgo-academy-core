<?php
/**
 * Admin Menu Restrictions for Editor Role
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin Menu Restrictions Class
 */
class Hidalgo_Academy_Admin_Menu_Restrictions {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'hide_admin_menus_for_editors' ), 999 );
    }

    /**
     * Hide admin menus for editor role
     */
    public function hide_admin_menus_for_editors() {
        $user = wp_get_current_user();

        // Only apply to editors
        if ( ! in_array( 'editor', (array) $user->roles, true ) ) {
            return;
        }

        // Allowed menus for editors
        $allowed_menus = array(
            'index.php',                      // Dashboard
            'edit.php',                       // Posts
            'upload.php',                     // Media
            'edit.php?post_type=page',        // Pages
            'edit.php?post_type=inscription', // Inscriptions CPT
            'edit.php?post_type=registrations', // Registrations CPT
            'edit.php?post_type=staff',       // Staff CPT
            'edit.php?post_type=success_story', // Success Stories CPT
            'edit.php?post_type=testimonial', // Testimonials CPT
            'edit.php?post_type=evenement',   // Events CPT
            'edit.php?post_type=player_of_the_month', // Player of the Month CPT
        );

        /**
         * Filter allowed menus for editors
         *
         * @param array $allowed_menus List of allowed menu slugs
         */
        $allowed_menus = apply_filters( 'hidalgo_academy_editor_allowed_menus', $allowed_menus );

        // Get all menus
        global $menu;

        foreach ( $menu as $key => $item ) {
            $menu_slug = isset( $item[2] ) ? $item[2] : '';

            // Remove menu if not in whitelist
            if ( ! empty( $menu_slug ) && ! in_array( $menu_slug, $allowed_menus, true ) ) {
                unset( $menu[ $key ] );
            }
        }
    }
}

// Initialize the class
new Hidalgo_Academy_Admin_Menu_Restrictions();
