<?php
/**
 * Plugin Name: ISCAR LearnDash Enhancements
 * Plugin URI: https://iscar.com
 * Description: Custom LearnDash functionality for ISCAR LMS including template overrides, progress tracking, and certificate management
 * Version: 1.0.0
 * Author: ISCAR
 * Author URI: https://iscar.com
 * Text Domain: iscar-learndash
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'ISCAR_LD_VERSION', '1.0.0' );
define( 'ISCAR_LD_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ISCAR_LD_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ISCAR_LD_PLUGIN_FILE', __FILE__ );

/**
 * Main Plugin Class
 */
class ISCAR_LearnDash_Enhancements {
    
    /**
     * Instance of this class
     */
    private static $instance = null;
    
    /**
     * Get instance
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
        $this->init_hooks();
        $this->load_dependencies();
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action( 'plugins_loaded', array( $this, 'check_dependencies' ) );
        add_action( 'init', array( $this, 'load_textdomain' ) );
    }
    
    /**
     * Load plugin dependencies
     */
    private function load_dependencies() {
        require_once ISCAR_LD_PLUGIN_DIR . 'includes/class-template-loader.php';
        require_once ISCAR_LD_PLUGIN_DIR . 'includes/class-progress-tracker.php';
        require_once ISCAR_LD_PLUGIN_DIR . 'includes/class-certificate-manager.php';
        require_once ISCAR_LD_PLUGIN_DIR . 'includes/class-ajax-handler.php';
        
        // Initialize components
        ISCAR_LD_Template_Loader::get_instance();
        ISCAR_LD_Progress_Tracker::get_instance();
        ISCAR_LD_Certificate_Manager::get_instance();
        ISCAR_LD_Ajax_Handler::get_instance();
    }
    
    /**
     * Check if LearnDash is active
     */
    public function check_dependencies() {
        if ( ! defined( 'LEARNDASH_VERSION' ) ) {
            add_action( 'admin_notices', array( $this, 'learndash_missing_notice' ) );
            deactivate_plugins( plugin_basename( ISCAR_LD_PLUGIN_FILE ) );
            return false;
        }
        return true;
    }
    
    /**
     * Show admin notice if LearnDash is not installed
     */
    public function learndash_missing_notice() {
        ?>
        <div class="notice notice-error">
            <p><?php esc_html_e( 'ISCAR LearnDash Enhancements requires LearnDash to be installed and activated.', 'iscar-learndash' ); ?></p>
        </div>
        <?php
    }
    
    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain( 'iscar-learndash', false, dirname( plugin_basename( ISCAR_LD_PLUGIN_FILE ) ) . '/languages' );
    }
}

// Initialize plugin
function iscar_learndash_enhancements() {
    return ISCAR_LearnDash_Enhancements::get_instance();
}

// Start the plugin
iscar_learndash_enhancements();
