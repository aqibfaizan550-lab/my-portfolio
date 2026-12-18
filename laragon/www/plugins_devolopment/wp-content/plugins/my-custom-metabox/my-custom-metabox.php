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

add_action('add_meta_boxes', 'mcm_register_metabox');

function mcm_register_metabox(){

    add_meta_box("mcm_metabox_id", "My Custom Metabox - SEO", "mcm_create_page_metabox", "page");
    
}

function mcm_create_page_metabox($post){

    ob_start();
    include_once plugin_dir_path(__FILE__) . '/page_metabox.php';

    $template = ob_get_contents();

    ob_end_clean();

    echo $template;
}

add_action("save_post", "mcm_save_metabox");
function mcm_save_metabox($post_id){
    if(isset($_POST['pmeta_title'])){
    update_post_meta($post_id, "pmeta_title", $_POST['pmeta_title']);
    }
    if(isset($_POST['pmeta_description'])){
    update_post_meta($post_id, "pmeta_description", $_POST['pmeta_description']);
    }

}

add_action("wp_head", "mcm_add_head_meta_tags");

function mcm_add_head_meta_tags(){
    if(is_page()){
        global $post;

        $post_id = $post->ID;

         $title = get_post_meta($post_id, "pmeta_title", true);
         $description = get_post_meta($post_id, "pmeta_description", true);

         if(!empty($title)){
            echo '<meta name="title" content="'.$title.'"/>';
         }

    }
}