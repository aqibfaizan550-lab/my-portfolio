<?php
/**
 * Plugin Name: Level 7 - Custom DB Table & WPDB
 * Plugin URI:  https://example.com/
 * Description: Demonstrates custom database table creation using dbDelta and CRUD operations via $wpdb.
 * Version:     1.0.0
 * Author:      Aqib
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Plugin Activation Par Custom Table Banayein
 */
function my_level7_create_custom_table()    {
    global $wpdb;

    // Table ka naam WordPress prefix ke sath (e.g., wp_custom_inquiries)
    $table_name = $wpdb->prefix . 'custom_inquiries';
    
    // Database character set
    $charset_collate = $wpdb->get_charset_collate();

    // SQL Query (Dhyan rakhein: har column ke baad comma aur Primary Key zaroori hai)
    $sql = "CREATE TABLE $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        user_name varchar(100) NOT NULL,
        user_email varchar(100) NOT NULL,
        message text NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY  (id)  
    ) $charset_collate;";

    // dbDelta use karne ke liye upgrade.php file required hoti hai
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
}
// Activation Hook: Sirf plugin activate hote hi chalega
register_activation_hook( __FILE__, 'my_level7_create_custom_table' );


/**
 * 2. Admin Menu & Form (Data Testing Ke Liye)
 */
function my_level7_admin_menu() {
    add_menu_page(
        'Inquiry Logger',
        'Inquiry Logger',
        'manage_options',
        'inquiry-logger',
        'my_level7_admin_page',
        'dashicons-database',
        6
    );
}
add_action( 'admin_menu', 'my_level7_admin_menu' );

function my_level7_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_inquiries';

    // Data Insert Logic
    if ( isset( $_POST['submit_inquiry'] ) ) {
        if ( ! isset( $_POST['inquiry_nonce'] ) || ! wp_verify_nonce( $_POST['inquiry_nonce'], 'save_inquiry_action' ) ) {
            return;
        }

        $name    = sanitize_text_field( $_POST['user_name'] );
        $email   = sanitize_email( $_POST['user_email'] );
        $message = sanitize_textarea_field( $_POST['user_message'] );

        // $wpdb->insert( table_name, data_array, data_formats )
        $wpdb->insert(
            $table_name,
            array(
                'user_name'  => $name,
                'user_email' => $email,
                'message'    => $message,
            ),
            array( '%s', '%s', '%s' ) // %s = string, %d = integer
        );

        echo '<div class="notice notice-success"><p>Inquiry Database Mein Save Ho Gayi!</p></div>';
    }

    // Database se sara Data Fetch karna
    $results = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY id DESC" );
    ?>

    <div class="wrap">
        <h1>Custom Database Inquiry Logger</h1>

        <!-- Form for Data Entry -->
        <form method="post" style="margin-bottom: 30px;">
            <?php wp_nonce_field( 'save_inquiry_action', 'inquiry_nonce' ); ?>
            <table class="form-table">
                <tr>
                    <th>Name</th>
                    <td><input type="text" name="user_name" class="regular-text" required></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><input type="email" name="user_email" class="regular-text" required></td>
                </tr>
                <tr>
                    <th>Message</th>
                    <td><textarea name="user_message" class="regular-text" rows="4" required></textarea></td>
                </tr>
            </table>
            <p><input type="submit" name="submit_inquiry" class="button-primary" value="Save to Custom Table"></p>
        </form>

        <h2>Saved Inquiries in Database</h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $results ) ) : ?>
                    <?php foreach ( $results as $row ) : ?>
                        <tr>
                            <td><?php echo esc_html( $row->id ); ?></td>
                            <td><?php echo esc_html( $row->user_name ); ?></td>
                            <td><?php echo esc_html( $row->user_email ); ?></td>
                            <td><?php echo esc_html( $row->message ); ?></td>
                            <td><?php echo esc_html( $row->created_at ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5">Koi Record Nahi Mila.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}