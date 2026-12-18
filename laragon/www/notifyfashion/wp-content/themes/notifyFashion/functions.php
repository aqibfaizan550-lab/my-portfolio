<?php

function molla_enqueue_theme_assets() {
    // 1. CSS Files Enqueue Karein
    wp_enqueue_style( 'line-awesome', get_stylesheet_directory_uri() . '/assets/vendor/line-awesome/line-awesome/line-awesome/css/line-awesome.min.css' );
    wp_enqueue_style( 'bootstrap', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css' );
    wp_enqueue_style( 'owl-carousel', get_stylesheet_directory_uri() . '/assets/css/plugins/owl-carousel/owl.carousel.css' );
    wp_enqueue_style( 'magnific-popup', get_stylesheet_directory_uri() . '/assets/css/plugins/magnific-popup/magnific-popup.css' );
    wp_enqueue_style( 'jquery-countdown', get_stylesheet_directory_uri() . '/assets/css/plugins/jquery.countdown.css' );
    wp_enqueue_style( 'molla-style', get_stylesheet_directory_uri() . '/assets/css/style.css' );
    wp_enqueue_style( 'molla-skin-demo-9', get_stylesheet_directory_uri() . '/assets/css/skins/skin-demo-9.css' );
    wp_enqueue_style( 'molla-demo-9', get_stylesheet_directory_uri() . '/assets/css/demos/demo-9.css' );

    // 2. WordPress Built-in jQuery Enqueue Karein
    wp_enqueue_script( 'jquery' );

    // 3. JavaScript Plugins Enqueue Karein
    wp_enqueue_script( 'bootstrap-bundle', get_stylesheet_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'hover-intent', get_stylesheet_directory_uri() . '/assets/js/jquery.hoverIntent.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'waypoints', get_stylesheet_directory_uri() . '/assets/js/jquery.waypoints.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'superfish', get_stylesheet_directory_uri() . '/assets/js/superfish.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'owl-carousel', get_stylesheet_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'bootstrap-spinner', get_stylesheet_directory_uri() . '/assets/js/bootstrap-input-spinner.js', array('jquery'), null, true );
    wp_enqueue_script( 'jquery-plugin', get_stylesheet_directory_uri() . '/assets/js/jquery.plugin.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'magnific-popup', get_stylesheet_directory_uri() . '/assets/js/jquery.magnific-popup.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'jquery-countdown', get_stylesheet_directory_uri() . '/assets/js/jquery.countdown.min.js', array('jquery'), null, true );
    wp_enqueue_script( 'molla-main', get_stylesheet_directory_uri() . '/assets/js/main.js', array('jquery', 'owl-carousel'), null, true );
    wp_enqueue_script( 'molla-demo-9', get_stylesheet_directory_uri() . '/assets/js/demos/demo-9.js', array('jquery', 'molla-main'), null, true );
}
add_action( 'wp_enqueue_scripts', 'molla_enqueue_theme_assets' );

function notify_fashion_register_menus(){
    register_nav_menus(
        array(
            'menu-1' => esc_html__( 'Primary', 'wootheme' ),
            'Footer Menu' => esc_html__( 'Footer Menu', 'wootheme' ),
        )
    );
}
add_action('after_setup_theme', 'notify_fashion_register_menus');

