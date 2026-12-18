<?php
/**
 * Plugin Name: WP Support Ticket Manager (Class Based)
 * Description: Object-oriented WordPress ticket management plugin.
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
final class WP_Support_Ticket_Plugin {

    private static $instance = null;

    public static function get_instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();
        $this->include_files();
        $this->init_hooks();
    }

    private function define_constants() {
        define( 'WP_ST_PATH', plugin_dir_path( __FILE__ ) );
        define( 'WP_ST_URL', plugin_dir_url( __FILE__ ) );
    }

    private function include_files() {
        require_once WP_ST_PATH . 'includes/class-wp-st-db.php';
        require_once WP_ST_PATH . 'includes/class-wp-st-ajax.php';
        require_once WP_ST_PATH . 'includes/class-wp-st-admin.php';
        require_once WP_ST_PATH . 'includes/class-wp-st-shortcode.php';
    }

    private function init_hooks() {
        register_activation_hook( __FILE__, array( 'WP_ST_DB', 'create_table' ) );
        register_uninstall_hook( __FILE__, array( 'WP_ST_DB', 'remove_table' ) );

        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

        // Initialize Classes
        new WP_ST_Admin();
        new WP_ST_Shortcode();
        new WP_ST_Ajax();
    }

    public function enqueue_assets() {
        wp_enqueue_style( 'wp-st-style', WP_ST_URL . 'assets/css/style.css' );
        wp_enqueue_script( 'wp-st-script', WP_ST_URL . 'assets/js/script.js', array( 'jquery' ), '1.0', true );

        wp_localize_script( 'wp-st-script', 'wp_st_ajax', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'wp_st_nonce_action' )
        ));
    }
}

// Plugin Instance Kick-off
WP_Support_Ticket_Plugin::get_instance();