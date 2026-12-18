<?php
/**
 * Molla Theme Enqueue Scripts and Styles
 */
function molla_theme_scripts() {
    // ==========================================
    // 1. CSS Stylesheets
    // ==========================================
    
    // Google Fonts
    wp_enqueue_style( 'molla-google-fonts', 'https://fonts.googleapis.com/css?family=Poppins', array(), null );
    
    // FontAwesome CDN (Online Link)
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css', array(), '5.15.4' );
    
    // Bootstrap CSS
    wp_enqueue_style( 'bootstrap-css', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css', array(), '4.0' );
    
    // Plugins CSS
    wp_enqueue_style( 'owl-carousel', get_stylesheet_directory_uri() . '/assets/css/plugins/owl-carousel/owl.carousel.css', array(), '1.0' );
    wp_enqueue_style( 'magnific-popup', get_stylesheet_directory_uri() . '/assets/css/plugins/magnific-popup/magnific-popup.css', array(), '1.0' );
    
    // Main & Skin CSS
    wp_enqueue_style( 'molla-style', get_stylesheet_uri(), array(), '1.0' ); // Main style.css
    wp_enqueue_style( 'molla-main-css', get_stylesheet_directory_uri() . '/assets/css/style.css', array(), '1.0' );
    wp_enqueue_style( 'skin-demo-19', get_stylesheet_directory_uri() . '/assets/css/skins/skin-demo-19.css', array(), '1.0' );
    wp_enqueue_style( 'demo-19-css', get_stylesheet_directory_uri() . '/assets/css/demos/demo-19.css', array(), '1.0' );


    // ==========================================
    // 2. JavaScript Files
    // ==========================================
    
    wp_deregister_script( 'jquery' );
    wp_enqueue_script( 'jquery', get_stylesheet_directory_uri() . '/assets/js/jquery.min.js', array(), '3.x', true );

    // Plugins JS
    wp_enqueue_script( 'bootstrap-bundle', get_stylesheet_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), '4.0', true );
    wp_enqueue_script( 'jquery-hover-intent', get_stylesheet_directory_uri() . '/assets/js/jquery.hoverIntent.min.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'jquery-waypoints', get_stylesheet_directory_uri() . '/assets/js/jquery.waypoints.min.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'superfish', get_stylesheet_directory_uri() . '/assets/js/superfish.min.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'owl-carousel-js', get_stylesheet_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'bootstrap-input-spinner', get_stylesheet_directory_uri() . '/assets/js/bootstrap-input-spinner.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'jquery-magnific-popup', get_stylesheet_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), '1.0', true );
    
    // Main & Demo JS
    wp_enqueue_script( 'molla-main-js', get_stylesheet_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0', true );
    wp_enqueue_script( 'demo-19-js', get_stylesheet_directory_uri() . '/assets/js/demos/demo-19.js', array('jquery'), '1.0', true );
}
add_action( 'wp_enqueue_scripts', 'molla_theme_scripts' );

function molla_register_menus(){
    register_nav_menus([
       'menu-main' => __('Main Menu', 'Molla'),
       'top-bar' => __('Top Bar Menu', 'Molla'),
       'footer-menu' => __("Footer Menu", "Molla"),
    ]);
}
add_action('init', 'molla_register_menus');