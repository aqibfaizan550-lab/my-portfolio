<?php /**
 * Plugin Name: Short code Plugin
 * Description: This is our Short code plugin
 * Author: Aqib faizan 
 * Author Uri: https://localhost/wootheme.test
 * Plugin Uri: https://localhost/hello-world-plugin.test 
 */

add_shortcode("message", "sh_show_static_message");

function sh_show_static_message(){
    return "<span style='color:red;font-size:36px;font-weight:bold;'>Hello i am simple shortcode static message</span>";
}

//[student name="Default name" email="Default email"]

add_shortcode("student","sh_handle_student_data");

function sh_handle_student_data($attributes) {
    $attributes = shortcode_atts([
    "name" => "Default name",
    "email" => "Default email",
    ], $attributes, "student");
    return "<h3 style='color:black; font-size:36px; font-weight:bold;'>Student data: Name - {$attributes['name']}, Email - {$attributes['email']}<?j3>";
}

add_shortcode("list-post","sh_handle_wp_query_class");

function sh_handle_list_posts_data(){
    global $wpdb;

    $table_prefix = $wpdb->prefix;
    $table_name = $table_prefix . "posts";

    // Fix 1: Added quotes to 'post' and 'publish' in SQL
    $posts = $wpdb->get_results(
        "SELECT post_title FROM $table_name WHERE post_type = 'post' AND post_status = 'publish'"
    );

    // Fix 2: 'echo' removed to prevent JSON break

    if(count($posts) > 0){
        $outputHtml = "<ul>";
        foreach($posts as $post){
            // Fix 3: Changed $posts->post_title to $post->post_title
            $outputHtml .= '<li>'.$post->post_title.'</li>';       
        }
        $outputHtml .="</ul>";
        return $outputHtml;
    }
    
    return "No record found";
}

function sh_handle_wp_query_class($attributes){ 
    $attributes = shortcode_atts(array(
        "number" => 5
    ), $attributes, "list-post");

    $query = new WP_Query([
        "posts_per_page" => $attributes["number"], 
        "post_status" => 'publish'
    ]);

    $outputHtml = ''; 

    if($query->have_posts()){
        $outputHtml = '<ul>'; 
        while($query->have_posts()){   
            $query->the_post();
            $outputHtml .= '<li class="my_class"><a href="' . get_permalink(). '">' . get_the_title() . '</a></li>';        
        }
        $outputHtml .= '</ul>';
        wp_reset_postdata(); 
    } else {
        $outputHtml = 'No posts found';
    }

    return $outputHtml; 
}
