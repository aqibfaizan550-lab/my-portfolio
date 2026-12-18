<?php
/**
 * Plugin Name: Level 8 - WP AJAX Integration
 * Plugin URI:  https://example.com/
 * Description: Demonstrates how to handle AJAX requests in WordPress without page reload.
 * Version:     1.0.0
 * Author:      Aqib
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. Activation Hook: Custom Table (Level 7 ka Table Re-use)
function my_level8_create_table() {
    global $wpdb;
    $table_name      = $wpdb->prefix . 'ajax_inquiries';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        user_name varchar(100) NOT NULL,
        user_email varchar(100) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
register_activation_hook( __FILE__, 'my_level8_create_table' );


// 2. Admin Menu Page
function my_level8_admin_menu() {
    $page = add_menu_page(
        'AJAX Demo',
        'AJAX Demo',
        'manage_options',
        'ajax-demo',
        'my_level8_admin_page',
        'dashicons-rest-api',
        6
    );

    // Enqueue script strictly on this plugin page
    add_action( 'admin_print_scripts-' . $page, 'my_level8_enqueue_scripts' );
}
add_action( 'admin_menu', 'my_level8_admin_menu' );


// 3. Enqueue JavaScript File & Pass Localized Data
function my_level8_enqueue_scripts() {
    // jQuery load kar rahe hain
    wp_enqueue_script( 'jquery' );

    // Inline JS script enqueue kar rahe hain testing ke liye
    wp_register_script( 'my-ajax-script', false );
    wp_enqueue_script( 'my-ajax-script' );

    // PHP variables ko JavaScript mein pass kar rahe hain
    wp_localize_script( 'my-ajax-script', 'my_ajax_obj', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'my_ajax_nonce_action' )
    ) );

    // Custom JS code inject kar rahe hain
    $custom_js = "
    jQuery(document).ready(function($) {
        $('#my-ajax-form').on('submit', function(e) {
            e.preventDefault(); // Page Reload hone se rokega

            var responseDiv = $('#ajax-response');
            responseDiv.html('<p style=\"color: blue;\">Saving data...</p>');

            var formData = {
                action: 'save_ajax_inquiry', // PHP Action Hook Name
                nonce: my_ajax_obj.nonce,
                user_name: $('#ajax_user_name').val(),
                user_email: $('#ajax_user_email').val()
            };

            $.post(my_ajax_obj.ajax_url, formData, function(response) {
                if(response.success) {
                    responseDiv.html('<p style=\"color: green;\">' + response.data.message + '</p>');
                    $('#my-ajax-form')[0].reset();
                } else {
                    responseDiv.html('<p style=\"color: red;\">' + response.data.message + '</p>');
                }
            });
        });
    });
    ";
    wp_add_inline_script( 'my-ajax-script', $custom_js );
}


// 4. Admin Page View
function my_level8_admin_page() {
    ?>
    <div class="wrap">
        <h1>Level 8: AJAX Form Handler (No Reload)</h1>

        <div id="ajax-response" style="margin-top: 15px;"></div>

        <form id="my-ajax-form" style="max-width: 500px; margin-top: 20px;">
            <p>
                <label>Name:</label><br>
                <input type="text" id="ajax_user_name" class="widefat" required>
            </p>
            <p>
                <label>Email:</label><br>
                <input type="email" id="ajax_user_email" class="widefat" required>
            </p>
            <p>
                <input type="submit" class="button-primary" value="Send AJAX Request">
            </p>
        </form>
    </div>
    <?php
}


// 5. AJAX Handler Function (PHP Side)
function my_level8_ajax_handler() {
    // Nonce Check (Security)
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'my_ajax_nonce_action' ) ) {
        wp_send_json_error( array( 'message' => 'Security check failed!' ) );
    }

    $name  = isset( $_POST['user_name'] ) ? sanitize_text_field( $_POST['user_name'] ) : '';
    $email = isset( $_POST['user_email'] ) ? sanitize_email( $_POST['user_email'] ) : '';

    if ( empty( $name ) || empty( $email ) ) {
        wp_send_json_error( array( 'message' => 'Tamam fields required hain!' ) );
    }

    // Save to Database
    global $wpdb;
    $table_name = $wpdb->prefix . 'ajax_inquiries';

    $inserted = $wpdb->insert(
        $table_name,
        array(
            'user_name'  => $name,
            'user_email' => $email,
        ),
        array( '%s', '%s' )
    );

    if ( $inserted ) {
        wp_send_json_success( array( 'message' => 'Data bina page reload ke save ho gaya! 🎉' ) );
    } else {
        wp_send_json_error( array( 'message' => 'Database mein save nahi ho saka.' ) );
    }
}

// Logged-in Users ke liye Hook
add_action( 'wp_ajax_save_ajax_inquiry', 'my_level8_ajax_handler' );

// Non-logged-in (Guest) Users ke liye Hook (Agar frontend par form chalana ho)
add_action( 'wp_ajax_nopriv_save_ajax_inquiry', 'my_level8_ajax_handler' );