<?php 
/**
 * Plugin Name: Custom Widget Plugin
 * Description: This is our Custom Widget plugin
 * Author: Aqib faizan 
 * Author URI: https://localhost/wootheme.test
 * Plugin URI: https://localhost/hello-world-plugin.test 
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

include_once plugin_dir_path( __FILE__ ) . 'My_Custom_Widget.php';

add_action( 'widgets_init', 'new_custom_widget' );

function new_custom_widget() {
    register_widget( 'My_Custom_Widget' );
}

add_action('admin_enqueue_scripts','mcw_add_admin_scripts');

function mcw_add_admin_scripts(){
    wp_enqueue_script('admin-script', plugin_dir_url( __FILE__ ) . 'script.js', array('jquery'), '1.0', true);
    wp_enqueue_style('admin-style', plugin_dir_url(__FILE__) . 'style.css');
}