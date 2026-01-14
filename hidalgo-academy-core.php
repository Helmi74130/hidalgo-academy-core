<?php
/**
 * Plugin Name: Hidalgo Academy Core
 * Plugin URI: https://hidalgo-academy.com
 * Description: Plugin centralisé pour toutes les fonctionnalités custom de Hidalgo Academy (CPT, ACF, formulaires, etc.)
 * Version: 1.0.0
 * Author: Hidalgo Academy
 * Author URI: https://hidalgo-academy.com
 * Text Domain: hidalgo-academy-core
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'HIDALGO_ACADEMY_VERSION', '1.0.0' );
define( 'HIDALGO_ACADEMY_PLUGIN_FILE', __FILE__ );
define( 'HIDALGO_ACADEMY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'HIDALGO_ACADEMY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'HIDALGO_ACADEMY_PREFIX', 'hidalgo_academy_' );

/**
 * Main plugin class
 */
class Hidalgo_Academy_Core {

    /**
     * Single instance of the class
     *
     * @var Hidalgo_Academy_Core
     */
    private static $instance = null;

    /**
     * Get single instance
     *
     * @return Hidalgo_Academy_Core
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    /**
     * Load plugin dependencies
     */
    private function load_dependencies() {
        // Load custom post types
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-player-of-the-month.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-inscription.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-registrations.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-staff.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-success-stories.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-testimonials.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/post-types/class-evenements.php';

        // Load ACF fields
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/acf-fields/class-inscription-fields.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/acf-fields/class-registration-fields.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/acf-fields/class-success-story-fields.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/acf-fields/class-testimonial-fields.php';
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/acf-fields/class-evenement-fields.php';

        // Load forms handlers
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/forms/class-bricks-inscription-handler.php';

        // Load admin features
        require_once HIDALGO_ACADEMY_PLUGIN_DIR . 'includes/admin/class-admin-menu-restrictions.php';
    }

    /**
     * Initialize WordPress hooks
     */
    private function init_hooks() {
        // Load text domain for translations
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

        // Activation/Deactivation hooks
        register_activation_hook( HIDALGO_ACADEMY_PLUGIN_FILE, array( $this, 'activate' ) );
        register_deactivation_hook( HIDALGO_ACADEMY_PLUGIN_FILE, array( $this, 'deactivate' ) );
    }

    /**
     * Load plugin text domain for translations
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'hidalgo-academy-core',
            false,
            dirname( plugin_basename( HIDALGO_ACADEMY_PLUGIN_FILE ) ) . '/languages'
        );
    }

    /**
     * Plugin activation
     */
    public function activate() {
        // Trigger CPT registration
        do_action( 'init' );

        // Flush rewrite rules
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation
     */
    public function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}

/**
 * Initialize the plugin
 */
function hidalgo_academy_core_init() {
    return Hidalgo_Academy_Core::get_instance();
}

// Start the plugin
hidalgo_academy_core_init();
