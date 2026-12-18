<?php
/**
 * Plugin Name: WooCommerce Add Product
 * Description: In this plugin you will create your WooCommerce product
 * Author: Aqib Faizan 
 * Author URI: https://localhost/wootheme.test
 * Plugin URI: https://localhost/hello-world-plugin.test 
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Active WooCommerce Check
function wcp_show_error_message(){
    echo '<div class="notice notice-error is-dismissible"><p>Please Activate WooCommerce Plugin.</p></div>';
}

if ( ! in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {
    add_action( 'admin_notices', 'wcp_show_error_message' );
}

// Enqueue Scripts
add_action('admin_enqueue_scripts', 'wcp_add_scripts');
function wcp_add_scripts(){
    wp_enqueue_style('wcp-style', plugin_dir_url(__FILE__) . 'assets/style.css', array());
}

// Add Admin Menu
add_action( 'admin_menu', 'wcp_add_menu_option' );
function wcp_add_menu_option() {
    add_menu_page(
        'WooCommerce Product Creator', 
        'Product Creator',             
        'manage_options',              
        'wcp-woocome-product-creator', 
        'wcp_add_product_layout',      
        'dashicons-cloud-upload',      
        8                              
    );
}

function wcp_add_product_layout() {
    // Direct Include standard format
    $file_path = plugin_dir_path(__FILE__) . 'template/addproductform.php';
    if ( file_exists( $file_path ) ) {
        include_once $file_path;
    }
}

// Handle Form Submission
add_action('admin_init', 'woocoomerce_submit_button');

function woocoomerce_submit_button(){
    if ( isset($_POST['woocoomerce_submit_button']) ) {
        
        if ( ! isset($_POST['wcp_nonce_value']) || ! wp_verify_nonce($_POST['wcp_nonce_value'], 'wcp_handle_add_product') ) {
            wp_die( 'Security Check Failed!' );
        }
        if ( class_exists( 'WC_Product_Simple' ) ) {
            
            $name        = sanitize_text_field($_POST['wcp_product_name']);
            $regular_p   = sanitize_text_field($_POST['wcp_regular_price']);
            $sale_p      = sanitize_text_field($_POST['wcp_sale_price']);
            $sku         = sanitize_text_field($_POST['wcp_sku']);
            $desc        = wp_kses_post($_POST['wcp_description']);
            $short_desc  = wp_kses_post($_POST['wcp_short_description']);

            $product = new WC_Product_Simple();

            $product->set_name($name);
            $product->set_regular_price($regular_p);
            
            if ( ! empty($sale_p) ) {
                $product->set_sale_price($sale_p);
            }
            
            $product->set_sku($sku);
            $product->set_description($desc);
            $product->set_short_description($short_desc);
            $product->set_status("publish");
            if(!empty($_FILES['wcp_product_image']['name'])){

                require_once(ABSPATH . 'wp-admin/includes/media.php');
                require_once(ABSPATH . 'wp-admin/includes/file.php');
                require_once(ABSPATH . 'wp-admin/includes/image.php');

                $attachment_id = media_handle_upload('wcp_product_image', 0);

                if(!is_wp_error($attachment_id)){
                    $product->set_image_id($attachment_id);
                }
            }

            $product->save();

            add_action('admin_notices', function() {
                echo '<div class="notice notice-success is-dismissible"><p>The Product Has Been Created Into WooCommerce!</p></div>';
            });
        }
    }
}