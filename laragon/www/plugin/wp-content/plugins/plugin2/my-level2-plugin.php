<?php
/**
 * Plugin Name: Custom Admin Notice
 * Plugin Uri: https://example.com/
 * Description: Displays a custom announcement notice inside the WordPress admin dashboard for administrators.
 * Version: 1.00
 * Author: Aqib
 */

if(!defined('ABSPATH')){
    return exit;
}

function admin_custom_notice(){
    if(!current_user_can('manage_options')){
        return;
    }

    ?>
        <div class="notice notice-warning is-dismissible">
            <p>
                <strong>System Update</strong>: level 2 plugin Activated successfully
                you can easily close this message by clicking on cross
            </p>
        </div>
    <?php


}

add_action('admin_notices', 'admin_custom_notice');

