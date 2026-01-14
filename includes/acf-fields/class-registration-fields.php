<?php
/**
 * ACF Fields for Registration Page CPT
 *
 * @package Hidalgo_Academy_Core
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registration ACF Fields Class
 */
class Hidalgo_Academy_Registration_Fields {

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'acf/init', array( $this, 'create_fields' ) );
    }

    /**
     * Create ACF fields for Registration CPT
     */
    public function create_fields() {
        // Check if ACF is active
        if ( ! function_exists( 'acf_add_local_field_group' ) ) {
            return;
        }

        acf_add_local_field_group(
            array(
                'key'    => 'group_hidalgo_academy_registration_page',
                'title'  => __( 'Registration Details', 'hidalgo-academy-core' ),
                'fields' => array(

                    // === YEAR-LONG PROGRAMME ===
                    array(
                        'key'           => 'field_hidalgo_academy_year_programme_title',
                        'label'         => __( 'Year-Long Programme - Title', 'hidalgo-academy-core' ),
                        'name'          => 'year_programme_title',
                        'type'          => 'text',
                        'default_value' => 'Year-Long Programme (9 months)',
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_year_programme_dates',
                        'label'         => __( 'Year-Long Programme - Dates', 'hidalgo-academy-core' ),
                        'name'          => 'year_programme_dates',
                        'type'          => 'text',
                        'default_value' => 'August 17, 2026 – May 24, 2027',
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_year_programme_price',
                        'label'         => __( 'Year-Long Programme - Price (€)', 'hidalgo-academy-core' ),
                        'name'          => 'year_programme_price',
                        'type'          => 'number',
                        'default_value' => 28990,
                    ),

                    // === SHORT PROGRAMME ===
                    array(
                        'key'           => 'field_hidalgo_academy_short_programme_title',
                        'label'         => __( 'Short Programme - Title', 'hidalgo-academy-core' ),
                        'name'          => 'short_programme_title',
                        'type'          => 'text',
                        'default_value' => 'Short Programme (7 months)',
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_short_programme_dates',
                        'label'         => __( 'Short Programme - Dates', 'hidalgo-academy-core' ),
                        'name'          => 'short_programme_dates',
                        'type'          => 'text',
                        'default_value' => 'September 6, 2026 – April 19, 2027',
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_short_programme_price',
                        'label'         => __( 'Short Programme - Price (€)', 'hidalgo-academy-core' ),
                        'name'          => 'short_programme_price',
                        'type'          => 'number',
                        'default_value' => 25600,
                    ),

                    // === DOCUMENTS ===
                    array(
                        'key'           => 'field_hidalgo_academy_registration_form',
                        'label'         => __( 'Registration Form 2026-2027 (PDF)', 'hidalgo-academy-core' ),
                        'name'          => 'registration_form',
                        'type'          => 'file',
                        'return_format' => 'url',
                        'library'       => 'all',
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_parent_handbook',
                        'label'         => __( 'Parent Handbook (PDF)', 'hidalgo-academy-core' ),
                        'name'          => 'parent_handbook',
                        'type'          => 'file',
                        'return_format' => 'url',
                        'library'       => 'all',
                    ),

                    // === FOOTBALL ITEMS (LISTE WYSIWYG) ===
                    array(
                        'key'           => 'field_hidalgo_academy_football_items',
                        'label'         => __( 'Football - Items', 'hidalgo-academy-core' ),
                        'name'          => 'football_items',
                        'type'          => 'wysiwyg',
                        'toolbar'       => 'basic',
                        'media_upload'  => 0,
                        'default_value' => "<ul>
<li>Player level assessment on arrival</li>
<li>Individual and collective training sessions with the Academy</li>
<li>Personalized video analysis and technical follow-up</li>
<li>FFF club registration, official championship training and matches</li>
<li>Physical conditioning in gym and outdoors</li>
<li>Professional club trials based on match performance</li>
<li>Complete sports kit (tracksuit, jersey, shorts) provided by Academy and club</li>
</ul>",
                    ),

                    // === FULL BOARD ITEMS (LISTE WYSIWYG) ===
                    array(
                        'key'           => 'field_hidalgo_academy_fullboard_items',
                        'label'         => __( 'Full Board - Items', 'hidalgo-academy-core' ),
                        'name'          => 'fullboard_items',
                        'type'          => 'wysiwyg',
                        'toolbar'       => 'basic',
                        'media_upload'  => 0,
                        'default_value' => "<ul>
<li>Accommodation at Antibes Sports Centre in twin or triple rooms (or Resideal 4-star apartments with supplement)</li>
<li>Complete catering: breakfast, lunch, dinner tailored for athletes</li>
</ul>",
                    ),

                    // === TRANSPORT ITEMS (LISTE WYSIWYG) ===
                    array(
                        'key'           => 'field_hidalgo_academy_transport_items',
                        'label'         => __( 'Transport - Items', 'hidalgo-academy-core' ),
                        'name'          => 'transport_items',
                        'type'          => 'wysiwyg',
                        'toolbar'       => 'basic',
                        'media_upload'  => 0,
                        'default_value' => "<ul>
<li>Nice airport greeting and transfer on arrival day, departure day, and Christmas holidays</li>
<li>Bus/train pass for Cannes, Nice, Monaco, Marseille</li>
</ul>",
                    ),

                    // === MANAGEMENT & SUPPORT ITEMS (LISTE WYSIWYG) ===
                    array(
                        'key'           => 'field_hidalgo_academy_management_items',
                        'label'         => __( 'Management & Support - Items', 'hidalgo-academy-core' ),
                        'name'          => 'management_items',
                        'type'          => 'wysiwyg',
                        'toolbar'       => 'basic',
                        'media_upload'  => 0,
                        'default_value' => "<ul>
<li>Dedicated coaching staff and constant follow-up</li>
<li>Civil liability insurance included</li>
<li>Visa invitation letter (if required)</li>
</ul>",
                    ),

                    // === COSTS ===
                    array(
                        'key'           => 'field_hidalgo_academy_studies_cost',
                        'label'         => __( 'Education - Studies Cost (€)', 'hidalgo-academy-core' ),
                        'name'          => 'studies_cost',
                        'type'          => 'number',
                        'default_value' => 1600,
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_french_course_cost',
                        'label'         => __( 'French Course Cost (€)', 'hidalgo-academy-core' ),
                        'name'          => 'french_course_cost',
                        'type'          => 'number',
                        'default_value' => 3200,
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_english_course_cost',
                        'label'         => __( 'English Course Cost (€)', 'hidalgo-academy-core' ),
                        'name'          => 'english_course_cost',
                        'type'          => 'number',
                        'default_value' => 1700,
                    ),
                    array(
                        'key'           => 'field_hidalgo_academy_registration_fees',
                        'label'         => __( 'Registration Fees', 'hidalgo-academy-core' ),
                        'name'          => 'registration_fees',
                        'type'          => 'text',
                        'default_value' => 'Complimentary',
                    ),

                    // === REGISTRATION STATUS ===
                    array(
                        'key'           => 'field_hidalgo_academy_registration_status',
                        'label'         => __( 'Registration Status', 'hidalgo-academy-core' ),
                        'name'          => 'registration_status',
                        'type'          => 'select',
                        'choices'       => array(
                            'open'    => __( 'Open Year-Round', 'hidalgo-academy-core' ),
                            'limited' => __( 'Limited Availability', 'hidalgo-academy-core' ),
                            'closed'  => __( 'Closed', 'hidalgo-academy-core' ),
                        ),
                        'default_value' => 'open',
                    ),

                ),
                'location'              => array(
                    array(
                        array(
                            'param'    => 'post_type',
                            'operator' => '==',
                            'value'    => 'registrations',
                        ),
                    ),
                ),
                'menu_order'            => 0,
                'position'              => 'normal',
                'style'                 => 'default',
                'label_placement'       => 'top',
                'instruction_placement' => 'label',
            )
        );
    }
}

// Initialize the class
new Hidalgo_Academy_Registration_Fields();
