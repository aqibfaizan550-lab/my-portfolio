<?php
/**
 * Plugin Name: Maintenance Mode & Option API
 * Plugin URI: https://example.com/
 * Description: Enables maintenance mode and allows managing the message from WordPress Settings.
 * Version: 1.0.0
 * Author: Aqib
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function mm_admin_menu(){
    add_options_page(
        'Manage Maintenance Setting',
        'Maintenance Mode',
        'manage_options',
        'manage_maintenance_setting',
        'my_setting'
    );
}

add_action( 'admin_menu', 'mm_admin_menu' );

function my_setting(){

    if( ! current_user_can( 'manage_options' ) ){
        return;
    }

    if( isset( $_POST['my_setting_save_settings'] ) ){

        if(
            ! isset( $_POST['mm_nonce'] ) ||
            ! wp_verify_nonce( $_POST['mm_nonce'], 'mm_save_settings' )
        ){
            return;
        }

        $status = isset( $_POST['maintenance_enabled'] ) ? '1' : '0';

        $message = isset( $_POST['maintenance_message'] )
            ? sanitize_text_field( $_POST['maintenance_message'] )
            : '';

        update_option( 'my_setting_status', $status );
        update_option( 'my_setting_message', $message );

        echo '<div class="notice notice-success"><p>Settings Save Ho Gayi Hain!</p></div>';
    }

    $current_status = get_option( 'my_setting_status', '0' );
    $current_message = get_option( 'my_setting_message', 'Site is under maintenance, please come back later.' );

    ?>

    <div class="wrap">
        <h1>Maintenance Mode Settings</h1>

        <form method="POST">

            <?php wp_nonce_field( 'mm_save_settings', 'mm_nonce' ); ?>

            <table class="form-table">

                <tr>
                    <th scope="row">Enable Maintenance Mode</th>
                    <td>
                        <input type="checkbox" name="maintenance_enabled" value="1" <?php checked( $current_status, '1' ); ?>>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Maintenance Message</th>
                    <td>
                        <input type="text" name="maintenance_message" value="<?php echo esc_attr( $current_message ); ?>" class="regular-text">
                    </td>
                </tr>

            </table>

            <p class="submit">
                <input type="submit" name="my_setting_save_settings" class="button button-primary" value="Save Changes">
            </p>

        </form>
    </div>

    <?php
}

function my_redirect_to_maintenance(){

    $is_enabled = get_option( 'my_setting_status', '0' );

    if( $is_enabled === '1' && ! is_user_logged_in() ){

        $message = get_option(
            'my_setting_message',
            'Site under maintenance'
        );

        wp_die(
            '<h1>Maintenance Mode</h1><p>' . esc_html( $message ) . '</p>',
            'Site Under Maintenance',
            array( 'response' => 503 )
        );
    }
}

add_action( 'template_redirect', 'my_redirect_to_maintenance' );