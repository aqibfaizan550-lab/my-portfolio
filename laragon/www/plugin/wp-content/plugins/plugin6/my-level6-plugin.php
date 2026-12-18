<?php
/**
 * Plugin Name: Level 6 - Portfolio Meta Fields
 * Plugin URI:  https://example.com/
 * Description: Adds custom meta fields (Client Name & Project URL) to Portfolio CPT and stores in Post Meta.
 * Version:     1.0.0
 * Author:      Your Name
 */

// Direct access block check
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Post Type & Meta Box Register Hooks
 */

// Pehle CPT register kar lete hain taake meta box wahan show ho sake
function my_level6_register_cpt() {
    register_post_type( 'portfolio', array(
        'labels'      => array(
            'name'          => 'Portfolios',
            'singular_name' => 'Portfolio',
        ),
        'public'      => true,
        'has_archive' => true,
        'menu_icon'   => 'dashicons-portfolio',
        'supports'    => array( 'title', 'editor', 'thumbnail' ),
    ) );
}
add_action( 'init', 'my_level6_register_cpt' );

// Meta Box Add Karein
function my_level6_add_portfolio_meta_box() {
    add_meta_box(
        'portfolio_project_details',        // Unique Meta Box ID
        'Project Extra Details',            // Meta Box Title (Heading)
        'my_level6_meta_box_html_callback', // Callback Function (HTML Form)
        'portfolio',                        // Screen / Post Type (jahan dikhana hai)
        'normal',                           // Context ('normal', 'side', 'advanced')
        'high'                              // Priority ('high', 'core', 'default', 'low')
    );
}
add_action( 'add_meta_boxes', 'my_level6_add_portfolio_meta_box' );

/**
 * 2. Meta Box HTML Render Callback
 */
function my_level6_meta_box_html_callback( $post ) {
    // Database se existing saved values nikalein
    $client_name = get_post_meta( $post->ID, '_portfolio_client_name', true );
    $project_url = get_post_meta( $post->ID, '_portfolio_project_url', true );

    // Security Nonce Field Add Karein
    wp_nonce_field( 'my_level6_save_meta_data', 'my_level6_meta_nonce' );
    ?>
    <p>
        <label for="portfolio_client_name"><strong>Client Name:</strong></label><br>
        <input type="text" id="portfolio_client_name" name="portfolio_client_name" value="<?php echo esc_attr( $client_name ); ?>" class="widefat">
    </p>
    <p>
        <label for="portfolio_project_url"><strong>Project Live URL:</strong></label><br>
        <input type="url" id="portfolio_project_url" name="portfolio_project_url" value="<?php echo esc_attr( $project_url ); ?>" class="widefat">
    </p>
    <?php
}

/**
 * 3. Save Meta Box Data on Post Save
 */
function my_level6_save_portfolio_meta_data( $post_id ) {

    // Security Checks
    if ( ! isset( $_POST['my_level6_meta_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['my_level6_meta_nonce'], 'my_level6_save_meta_data' ) ) {
        return;
    }

    // Auto-save check (WP ka auto-save metadata ko overwrite na kare)
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // User permissions check
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Data Sanitize & Save in Database (wp_postmeta table)
    if ( isset( $_POST['portfolio_client_name'] ) ) {
        update_post_meta(
            $post_id,
            '_portfolio_client_name',
            sanitize_text_field( $_POST['portfolio_client_name'] )
        );
    }

    if ( isset( $_POST['portfolio_project_url'] ) ) {
        update_post_meta(
            $post_id,
            '_portfolio_project_url',
            esc_url_raw( $_POST['portfolio_project_url'] )
        );
    }
}
add_action( 'save_post', 'my_level6_save_portfolio_meta_data' );