<?php /**
 * Plugin Name: Hello World Plugin
 * Description: This is our hello world plugin
 * Author: Aqib faizan 
 * Author Uri: https::/localhost/wootheme.test
 * Plugin Uri: https::/localhost/hello-world-plugin.test 
 */
//admin notices 
//admin dashboard widget

add_action("admin_notices","wd_show_message");

function wd_show_message() {
    echo '<div class="notice notice-success is-dismissible"><p>Hello I am a succesed message</p></div>';
}

function wd_error_message() {
    echo '<div class="notice notice-error is-dismissible"><p>Hello I am a succesed message</p></div>';
}

function wd_information_message() { 
    echo '<div class="notice notice-information is-dismissible"><p>Hello I am a succesed message</p></div>';
}

function wd_warning_message() {
    echo '<div class="notice notice-warning is-dismissible"><p>Hello I am a succesed message</p></div>';
}

add_action("wp_dashboard_setup","hw_dashboard_setup");

function hw_dashboard_setup() {
 wp_add_dashboard_widget("hw_hello_world", "Hw - hello world dashboard widget", "hw_custom_dashboard_widget");
}

function hw_custom_dashboard_widget() {
    echo "this is a hello world custom widget";
}