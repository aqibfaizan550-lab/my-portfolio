<?php
/**
 * Plugin Name: Event Manager Pro (Capstone Project)
 * Plugin URI:  https://example.com/
 * Description: Complete Event Management system built with OOP, CPT, Meta Boxes, Custom DB Tables, AJAX, and REST API.
 * Version:     1.0.0
 * Author:      Aqib
 */

namespace EventManagerPro;

use WP_REST_Response;
use WP_REST_Request;
use WP_Error;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Direct access restriction
}

final class Plugin {

    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();
        $this->init_hooks();
    }

    private function define_constants() {
        define( 'EMP_VERSION', '1.0.0' );
        define( 'EMP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
        define( 'EMP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
    }

    private function init_hooks() {
        register_activation_hook( __FILE__, array( $this, 'create_event_table' ) );

        add_action( 'init', array( $this, 'register_event_cpt' ) );
        add_action( 'add_meta_boxes', array( $this, 'add_event_meta_box' ) );
        add_action( 'save_post', array( $this, 'save_event_meta_data' ) );
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'wp_ajax_emp_register_attendee', array( $this, 'ajax_register_attendee_handler' ) );
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
    }

    /**
     * Level 7: Database Setup
     */
    public function create_event_table() {
        global $wpdb;
        $table_name      = $wpdb->prefix . 'event_attendees';
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            event_id bigint(20) NOT NULL,
            user_name varchar(100) NOT NULL,
            user_email varchar(100) NOT NULL,
            registered_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    /**
     * Level 5: Custom Post Type
     */
    public function register_event_cpt() {
        $labels = array(
            'name'          => 'Events',
            'singular_name' => 'Event',
            'menu_name'     => 'Events',
            'add_new'       => 'Add New Event',
            'add_new_item'  => 'Add New Event',
            'edit_item'     => 'Edit Event',
            'all_items'     => 'All Events',
        );

        $args = array(
            'labels'        => $labels,
            'public'        => true,
            'has_archive'   => true,
            'rewrite'       => array( 'slug' => 'events' ),
            'menu_position' => 6,
            'menu_icon'     => 'dashicons-calendar-alt',
            'supports'      => array( 'title', 'editor', 'thumbnail' ),
        );

        register_post_type( 'event', $args );
    }

    /**
     * Level 6: Meta Boxes
     */
    public function add_event_meta_box() {
        add_meta_box(
            'emp_event_details_mb',
            'Event Details',
            array( $this, 'render_event_meta_box' ),
            'event',
            'normal',
            'high'
        );
    }

    public function render_event_meta_box( $post ) {
        $event_date   = get_post_meta( $post->ID, '_emp_event_date', true );
        $ticket_price = get_post_meta( $post->ID, '_emp_ticket_price', true );

        wp_nonce_field( 'emp_save_meta_box_action', 'emp_meta_box_nonce' );
        ?>
        <p>
            <label for="emp_event_date"><strong>Event Date:</strong></label><br>
            <input type="date" id="emp_event_date" name="emp_event_date" value="<?php echo esc_attr( $event_date ); ?>" class="widefat">
        </p>
        <p>
            <label for="emp_ticket_price"><strong>Ticket Price:</strong></label><br>
            <input type="number" step="0.01" id="emp_ticket_price" name="emp_ticket_price" value="<?php echo esc_attr( $ticket_price ); ?>" class="widefat" placeholder="0.00">
        </p>
        <?php
    }

    public function save_event_meta_data( $post_id ) {
        if ( ! isset( $_POST['emp_meta_box_nonce'] ) || ! wp_verify_nonce( $_POST['emp_meta_box_nonce'], 'emp_save_meta_box_action' ) ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( isset( $_POST['emp_event_date'] ) ) {
            update_post_meta( $post_id, '_emp_event_date', sanitize_text_field( $_POST['emp_event_date'] ) );
        }

        if ( isset( $_POST['emp_ticket_price'] ) ) {
            update_post_meta( $post_id, '_emp_ticket_price', sanitize_text_field( $_POST['emp_ticket_price'] ) );
        }
    }

    /**
     * Level 3 & 4: Admin Menu & Options API
     */
    public function add_admin_menu() {
        $page = add_menu_page(
            'Event Manager Pro',
            'Event Manager',
            'manage_options',
            'event-manager-pro',
            array( $this, 'render_admin_page' ),
            'dashicons-tickets-alt',
            8
        );

        add_action( 'admin_print_scripts-' . $page, array( $this, 'enqueue_admin_scripts' ) );
    }

    public function render_admin_page() {
        if ( isset( $_POST['emp_save_settings'] ) ) {
            if ( isset( $_POST['emp_settings_nonce'] ) && wp_verify_nonce( $_POST['emp_settings_nonce'], 'emp_save_currency_action' ) ) {
                $currency = sanitize_text_field( $_POST['emp_currency'] );
                update_option( 'emp_default_currency', $currency );
                echo '<div class="notice notice-success"><p>Settings Saved Successfully!</p></div>';
            }
        }

        $saved_currency = get_option( 'emp_default_currency', 'USD' );

        global $wpdb;
        $table_name = $wpdb->prefix . 'event_attendees';
        $attendees  = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY id DESC" );
        ?>
        <div class="wrap">
            <h1>Event Manager Pro Settings & Operations</h1>

            <form method="post" style="background: #fff; padding: 20px; border: 1px solid #ccc; max-width: 500px; margin-bottom: 25px;">
                <h2>Global Settings</h2>
                <?php wp_nonce_field( 'emp_save_currency_action', 'emp_settings_nonce' ); ?>
                <p>
                    <label><strong>Default Currency Symbol:</strong></label><br>
                    <input type="text" name="emp_currency" value="<?php echo esc_attr( $saved_currency ); ?>" class="regular-text" placeholder="e.g. USD, PKR, EUR">
                </p>
                <p>
                    <input type="submit" name="emp_save_settings" class="button-primary" value="Save Currency">
                </p>
            </form>

            <div style="background: #fff; padding: 20px; border: 1px solid #ccc; max-width: 500px; margin-bottom: 25px;">
                <h2>Quick Attendee Registration (AJAX)</h2>
                <div id="emp-ajax-response"></div>

                <form id="emp-quick-reg-form">
                    <p>
                        <label>Event ID:</label><br>
                        <input type="number" id="emp_event_id" class="widefat" placeholder="e.g. 1" required>
                    </p>
                    <p>
                        <label>Name:</label><br>
                        <input type="text" id="emp_user_name" class="widefat" required>
                    </p>
                    <p>
                        <label>Email:</label><br>
                        <input type="email" id="emp_user_email" class="widefat" required>
                    </p>
                    <p>
                        <input type="submit" class="button-primary" value="Register Attendee">
                    </p>
                </form>
            </div>

            <h2>Registered Attendees List</h2>
            <table class="wp-list-table widefat fixed striped" style="max-width: 800px;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Event ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered At</th>
                    </tr>
                </thead>
                <tbody id="emp-attendees-table-body">
                    <?php if ( ! empty( $attendees ) ) : ?>
                        <?php foreach ( $attendees as $row ) : ?>
                            <tr>
                                <td><?php echo esc_html( $row->id ); ?></td>
                                <td><?php echo esc_html( $row->event_id ); ?></td>
                                <td><?php echo esc_html( $row->user_name ); ?></td>
                                <td><?php echo esc_html( $row->user_email ); ?></td>
                                <td><?php echo esc_html( $row->registered_at ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="5">No attendees registered yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    /**
     * Level 8: AJAX Handler
     */
    public function enqueue_admin_scripts() {
        wp_enqueue_script( 'jquery' );
        wp_register_script( 'emp-ajax-script', false );
        wp_enqueue_script( 'emp-ajax-script' );

        wp_localize_script( 'emp-ajax-script', 'emp_ajax_obj', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'emp_ajax_reg_nonce' )
        ) );

        $custom_js = "
        jQuery(document).ready(function($) {
            $('#emp-quick-reg-form').on('submit', function(e) {
                e.preventDefault();

                var responseDiv = $('#emp-ajax-response');
                responseDiv.html('<p style=\"color: blue;\">Registering...</p>');

                var formData = {
                    action: 'emp_register_attendee',
                    nonce: emp_ajax_obj.nonce,
                    event_id: $('#emp_event_id').val(),
                    user_name: $('#emp_user_name').val(),
                    user_email: $('#emp_user_email').val()
                };

                $.post(emp_ajax_obj.ajax_url, formData, function(response) {
                    if (response.success) {
                        responseDiv.html('<p style=\"color: green;\">' + response.data.message + '</p>');
                        $('#emp-quick-reg-form')[0].reset();
                        location.reload();
                    } else {
                        responseDiv.html('<p style=\"color: red;\">' + response.data.message + '</p>');
                    }
                });
            });
        });
        ";
        wp_add_inline_script( 'emp-ajax-script', $custom_js );
    }

    public function ajax_register_attendee_handler() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'emp_ajax_reg_nonce' ) ) {
            wp_send_json_error( array( 'message' => 'Security check failed!' ) );
        }

        $event_id = isset( $_POST['event_id'] ) ? intval( $_POST['event_id'] ) : 0;
        $name     = isset( $_POST['user_name'] ) ? sanitize_text_field( $_POST['user_name'] ) : '';
        $email    = isset( $_POST['user_email'] ) ? sanitize_email( $_POST['user_email'] ) : '';

        if ( ! $event_id || empty( $name ) || empty( $email ) ) {
            wp_send_json_error( array( 'message' => 'All fields are required!' ) );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'event_attendees';

        $inserted = $wpdb->insert(
            $table_name,
            array(
                'event_id'   => $event_id,
                'user_name'  => $name,
                'user_email' => $email,
            ),
            array( '%d', '%s', '%s' )
        );

        if ( $inserted ) {
            wp_send_json_success( array( 'message' => 'Attendee successfully registered via AJAX!' ) );
        } else {
            wp_send_json_error( array( 'message' => 'Database insertion failed.' ) );
        }
    }

    /**
     * Level 9: REST API (Fixed Typos & Syntax Bugs)
     */
    public function register_rest_routes() {
        register_rest_route( 'emp/v1', '/event', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_rest_events' ),
            'permission_callback' => '__return_true',
        ) );

        register_rest_route( 'emp/v1', '/register', array(
            'methods'             => 'POST',
            'callback'            => array( $this, 'post_rest_register' ),
            'permission_callback' => '__return_true',
        ) );
    }

    public function get_rest_events() {
        $args = array(
            'post_type'      => 'event',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
        );

        $posts = get_posts( $args );

        if ( empty( $posts ) ) {
            return new WP_REST_Response( array( 'message' => 'No events found' ), 404 );
        }

        $currency = get_option( 'emp_default_currency', 'USD' );
        $data     = array();

        foreach ( $posts as $post ) {
            $event_date   = get_post_meta( $post->ID, '_emp_event_date', true );
            $ticket_price = get_post_meta( $post->ID, '_emp_ticket_price', true );

            $data[] = array(
                'id'           => $post->ID,
                'title'        => $post->post_title,
                'description'  => $post->post_content,
                'event_date'   => $event_date ? $event_date : '',
                'ticket_price' => $ticket_price ? $currency . ' ' . $ticket_price : 'Free',
            );
        }

        return new WP_REST_Response( $data, 200 );
    }

    public function post_rest_register( WP_REST_Request $request ) {
        $event_id   = intval( $request->get_param( 'event_id' ) );
        $user_name  = sanitize_text_field( $request->get_param( 'user_name' ) );
        $user_email = sanitize_email( $request->get_param( 'user_email' ) );

        if ( ! $event_id || empty( $user_name ) || empty( $user_email ) ) {
            return new WP_Error( 'missing_fields', 'event_id, user_name, and user_email are required', array( 'status' => 400 ) );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'event_attendees';

        $inserted = $wpdb->insert(
            $table_name,
            array(
                'event_id'   => $event_id,
                'user_name'  => $user_name,
                'user_email' => $user_email,
            ),
            array( '%d', '%s', '%s' )
        );

        if ( $inserted ) {
            return new WP_REST_Response( array(
                'success' => true,
                'message' => 'Attendee registered successfully via REST API'
            ), 201 );
        }

        return new WP_Error( 'db_error', 'Failed to save attendee to database.', array( 'status' => 500 ) );
    }
}

// Bootstrap Plugin Instance
Plugin::get_instance();