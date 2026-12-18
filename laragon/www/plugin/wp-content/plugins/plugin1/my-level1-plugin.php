<?php
/**
 * Plugin Name: Notice Plugin
 * Plugin Uri: https://example.com/
 * Description: A plugin that add a thank notice at your every post
 * Version: 1.00
 * Author: Aqib
 */

if(!defined('ABSPATH')){
    exit;
}

function add_notice_on_post($content){
    if(is_single() && is_main_query()){
        $notice = '<div style="background-color: #f0f8ff; padding: 15px; margin-top: 20px; border-left: 4px solid #0073aa;">';
        $notice .= '<string>Thanks</string> for reading this post';
        $notice .= '</div>';

        $content .= $notice;
        return $content;
    }

}

add_filter('the_content', 'add_notice_on_post');

