<?php

/**
 * Plugin Name: Custom sHORTCODE
 * Plugin Uri: https://example.com/
 * Description: Creates a custom shortcode [my_cta] to display a beautiful Call to Action box anywhere in posts/pages.
 * Author: Aqib
 * Version: 1.00
*/
if(!defined('ABSPATH')){
    return;
}

function my_custom_shortcode($atts){
    $atts = shortcode_atts
    ([
        'title' => 'help or question',
        'button_text' => 'contact us',
        'button_url' => '#',
    ], $atts, 'my_cta');

    $title = esc_html($atts['title']);
    $button_text = esc_html($atts['button_text']);
    $button_url = esc_html($atts['button_url']);

    $output  = '<div style="background: #23282d; color: #ffffff; padding: 20px; border-radius: 8px; text-align: center; margin: 20px 0;">';
    $output .= '<h3 style="color: #ffffff; margin-top: 0;">' . $title . '</h3>';
    $output .= '<a href="' . $button_url . '" style="background: #0073aa; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;">' . $button_text . '</a>';
    $output .= '</div>';


    return $output;
}

add_shortcode( 'my_cta', 'my_custom_shortcode' );