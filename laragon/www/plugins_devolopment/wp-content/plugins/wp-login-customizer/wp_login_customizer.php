<?php /**
 * Plugin Name: Wp login page customizer Plugin
 * Description: Customize your login page with this plugin
 * Author: Aqib faizan 
 * Author Uri: https://localhost/wootheme.test
 * Plugin Uri: https://localhost/hello-world-plugin.test 
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action("admin_menu", "wlc_add_submenu");

function wlc_add_submenu(){
    add_submenu_page("tools.php", "WP login Page Customizer", "Wp login Page Customizer",
    "manage_options", "wp-login-page-customizer", "wic_handle_login_page_customizer");
}

function wic_handle_login_page_customizer(){
    ob_start(); 


    include_once plugin_dir_path(__FILE__) . '/login_setting_layout.php';
    $template = ob_get_contents();
    
    ob_end_clean(); 

    echo $template;
}   

add_action("admin_init", "wlc_login_page_field_registration");
function wlc_login_page_field_registration(){
    register_setting("wlc_login_setitngs_field_group",
    "wlc_login_page_text_color");

    register_setting("wlc_login_setitngs_field_group",
     "wlc_login_page_background_color");

    register_setting("wlc_login_setitngs_field_group", "wlc_login_page_logo");
    //create and add a setting

    add_settings_section("wlc_login_page_id", "<h1>Login Page Customizer</h1>", null, "wp-login-page-customizer");   

    add_settings_section("wlc_login_page_text_color", "Page Text Color", "wlc_login_page_text_color_layout", "wp-login-page-customizer", "wlc_login_page_id");
    add_settings_section("wlc_login_page_background_color", "Page background Color", "wlc_login_page_background_color_layout", "wp-login-page-customizer", "wlc_login_page_id");
    add_settings_section("wlc_login_page_logo", "Page logo", "wlc_login_page_logo_layout", "wp-login-page-customizer", "wlc_login_page_id");

}

function wlc_login_page_text_color_layout(){
    $text_color = get_option("wlc_login_page_text_color", "");
    ?>
    <input type="text" name="wlc_login_page_text_color" value="<?php echo $text_color; ?>" placeholder="Text color">
    <?php

}
function wlc_login_page_background_color_layout(){
    $background = get_option("wlc_login_page_background_color", "");
    ?>
    <input type="text" name="wlc_login_page_background_color" value="<?php echo $background; ?>" placeholder="Background Color">
    <?php
}

function wlc_login_page_logo_layout(){
    $logo = get_option("wlc_login_page_logo", "");
    ?>
    <input type="text" name="wlc_login_page_logo" value="<?php echo $logo ?>" placeholder="Enter logo url">
    <?php
}

add_action("login_enqueue_scripts", "wlc_login_page_customizer_settings");

function wlc_login_page_customizer_settings(){
    $text_color = get_option("wlc_login_page_text_color", "");
    $background = get_option("wlc_login_page_background_color", "");
    $logo = get_option("wlc_login_page_logo", "");

    ?>
    <style>
        <?php
        if(!empty($text_color)){
        ?>
        div#login,a.wp-login-lost-password,p#backtoblog{
            color: <?php echo $text_color; ?>!important;
        }
        <?php
        }
        ?>
        <?php 
        if(!empty($background)){
            ?>
            body.login{
                background: <?php echo $background; ?>!important;
            }
            <?php
        }
        ?>
                <?php 
        if(!empty($logo)){
            ?>
            #login a{
                background-image: url(<?php echo $logo; ?>)!important;
            }
            <?php
        }
        ?>

    </style>
    <?php

}