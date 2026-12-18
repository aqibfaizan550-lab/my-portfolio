<?php
/**
 * Plugin Name: Woocommerce Product Impoter
 * Description: This Plugin Will Import Your Csv File and convert it to a product 
 * Author URI: https://localhost/wootheme.test
 * Plugin URI: https://localhost/hello-world-plugin.test 
 */

if ( ! defined( "WPINC" ) ) {
    exit;
}

// WooCommerce Active Check
if ( ! function_exists( 'wcp_show_error_message' ) ) {
    function wcp_show_error_message() {
        echo '<div class="notice notice-error is-dismissible"><p>Please Activate WooCommerce Plugin.</p></div>';
    }
}

if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
    add_action( 'admin_notices', 'wcp_show_error_message' );
}

// Add Admin Menu
add_action( "admin_menu", "wpi_add_menu" );
function wpi_add_menu() {
    add_menu_page(
        "WooCommerce Product Importer", 
        "WooCommerce Product Importer", 
        "manage_options", 
        "woocommerce-product-impoter", 
        "wpi_import_product_page", 
        "dashicons-database-export",
        8
    );
}

// Render Admin Page / Form
function wpi_import_product_page() {
    ?>
    <div class="wrap">
        <h3>WooCommerce Product Importer</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <?php wp_nonce_field('wpi_handle_form_upload', 'wpi_nonce_value'); ?>
            <p>
                <label for="product_csv">Choose CSV File: </label>
                <input type="file" name="product_csv" id="product_csv" accept=".csv" required>
            </p>
            <p><?php submit_button('Upload CSV File', 'primary', 'btn_import_csv_product'); ?></p>
        </form>
    </div>
    <?php
}

// Handle Upload Action
add_action( 'admin_init', 'wpi_handle_form_upload' );

function wpi_handle_form_upload() {
    // FIX 1: Fixed button name matching HTML form
    if ( isset( $_POST['btn_import_csv_product'] ) ) {
        
        // FIX 2: Fixed Nonce Action name matching HTML form
        if ( ! isset( $_POST['wpi_nonce_value'] ) || ! wp_verify_nonce( $_POST['wpi_nonce_value'], 'wpi_handle_form_upload' ) ) {
            wp_die( 'Security check failed!' );
        }

        if ( isset( $_FILES['product_csv']['tmp_name'] ) && ! empty( $_FILES['product_csv']['tmp_name'] ) ) {

            $csvfile = $_FILES['product_csv']['tmp_name'];
            $handle  = fopen( $csvfile, "r" );

            if ( $handle !== FALSE ) {
                $row = 0;

                while ( ( $data = fgetcsv( $handle, 1000, "," ) ) !== FALSE ) {
                    
                    // Skip Header Row
                    if ( $row == 0 ) {
                        $row++;
                        continue;
                    }

                    if ( class_exists( 'WC_Product_Simple' ) ) {
                        $product = new WC_Product_Simple();

                        $product->set_name( isset( $data[3] ) ? sanitize_text_field( $data[3] ) : '' );
                        $product->set_sku( isset( $data[2] ) ? sanitize_text_field( $data[2] ) : '' );
                        $product->set_regular_price( isset( $data[11] ) ? sanitize_text_field( $data[11] ) : '' );
                        
                        if ( ! empty( $data[12] ) ) {
                            $product->set_sale_price( sanitize_text_field( $data[12] ) );
                        }

                        $product->set_short_description( isset( $data[7] ) ? wp_kses_post( $data[7] ) : '' );
                        $product->set_description( isset( $data[8] ) ? wp_kses_post( $data[8] ) : '' );
                        $product->set_status( 'publish' );
                        
                        // Save product
                        $product->save();
                    }

                    $row++;
                }

                fclose( $handle );

                // Success message on complete
                add_action( 'admin_notices', function() use ($row) {
                    echo '<div class="notice notice-success is-dismissible"><p>Successfully imported ' . ($row - 1) . ' products!</p></div>';
                });
            }
        }
    }
}