<?php
/**
 * Plugin Name: Custom Post Type (Movie)
 * Plugin URI:  https://example.com/
 * Description: Registers Movie CPT with custom meta fields (Release Year & Rating).
 * Version:     1.00
 * Author:      Aqib
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 1. CPT & Taxonomy Register Karein
function my_movie_custom() {
    $tax_labels = array(
        'name'          => 'Movie Categories',
        'singular_name' => 'Movie Category',
        'menu_name'     => 'Categories',
    );

    $tax_args = array(
        'hierarchical'      => true,
        'labels'            => $tax_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'rewrite'           => array( 'slug' => 'movie-category' ),
    );

    register_taxonomy( 'movie_category', array( 'movie' ), $tax_args );

    $cpt_labels = array(
        'name'          => 'Movies',
        'singular_name' => 'Movie',
        'menu_name'     => 'Movies',
        'add_new'       => 'Add New',
        'add_new_item'  => 'Add New Movie',
        'edit_item'     => 'Edit Movie',
    );

    $cpt_args = array(
        'labels'             => $cpt_labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'rewrite'            => array( 'slug' => 'movie' ),
        'has_archive'        => true,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-video-alt2',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
    );

    register_post_type( 'movie', $cpt_args );
}
add_action( 'init', 'my_movie_custom' );


// 2. Add Meta Box (Sahi parameters ke sath)
function add_metabox() {
    add_meta_box(
        'movie-metabox-custom',        // Unique ID
        'Movie Details',                // Box Heading
        'html_meta_box',                // Callback Function
        'movie',                        // FIX: Target Post Type
        'normal',                       // Context
        'high'                          // Priority
    );
}
add_action( 'add_meta_boxes', 'add_metabox' );


// 3. Meta Box Form HTML
function html_meta_box( $post ) {
    // FIX: $post->ID Capitalized
    $movie_year   = get_post_meta( $post->ID, '_movie_release_year', true );
    $movie_rating = get_post_meta( $post->ID, '_movie_rating', true );

    wp_nonce_field( 'my_movie_save_meta_data', 'my_movie_meta_nonce' );
    ?>
    <p>
        <label for="movie_release_year"><strong>Release Year:</strong></label><br>
        <input type="number" id="movie_release_year" name="movie_release_year" value="<?php echo esc_attr( $movie_year ); ?>" class="widefat" placeholder="e.g. 2024">
    </p>
    <p>
        <label for="movie_rating"><strong>Movie Rating (1-10):</strong></label><br>
        <input type="number" step="0.1" id="movie_rating" name="movie_rating" value="<?php echo esc_attr( $movie_rating ); ?>" class="widefat" placeholder="e.g. 8.5">
    </p>
    <?php
}


// 4. Save Meta Box Data
function my_movie_save_meta_data( $post_id ) {

    // FIX: Nonce key names correct kiye
    if ( ! isset( $_POST['my_movie_meta_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( $_POST['my_movie_meta_nonce'], 'my_movie_save_meta_data' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['movie_release_year'] ) ) {
        update_post_meta(
            $post_id,
            '_movie_release_year',
            sanitize_text_field( $_POST['movie_release_year'] )
        );
    }

    if ( isset( $_POST['movie_rating'] ) ) {
        update_post_meta(
            $post_id,
            '_movie_rating',
            sanitize_text_field( $_POST['movie_rating'] )
        );
    }
}
add_action( 'save_post', 'my_movie_save_meta_data' );