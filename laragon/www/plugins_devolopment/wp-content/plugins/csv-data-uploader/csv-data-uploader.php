<?php /**
 * Plugin Name: CSV Data Plugin
 * Description: This is our CSV Data plugin
 * Author: Aqib faizan 
 * Author Uri: https://localhost/wootheme.test
 * Plugin Uri: https://localhost/hello-world-plugin.test 
 */
add_shortcode("csv-data-uploader","csv_display_form");

define("CDU_PLUGIN_DIR_PATH", plugin_dir_path( __FILE__ ));
function csv_display_form(){

    ob_start();
    include_once CDU_PLUGIN_DIR_PATH ."/template/cdu_form.php";

    $template = ob_get_contents();

    ob_end_clean();
    return $template;
}

register_activation_hook( __FILE__,"csv_create_table");
function csv_create_table(){
    global $wpdb;
    $table_prefix = $wpdb->prefix;
    $table_name = $table_prefix . "studentdata";

    $wpdb->query("DROP TABLE IF EXISTS `$table_name`;");

    $table_collate = $wpdb->get_charset_collate();
    
    $sql_command = "CREATE TABLE `$table_name` (
    `id` int unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `email` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `age` varchar(10) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
    `photo` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
    PRIMARY KEY  (`id`)
    ) $table_collate;";

    require_once(ABSPATH . "wp-admin/includes/upgrade.php");

    dbDelta( $sql_command );
}

add_action("wp_enqueue_scripts","csv_call_script_file");

function csv_call_script_file(){
    wp_enqueue_script('csv-script-file', plugin_dir_url(__FILE__) . 'assets/script.js', array('jquery'));
    wp_localize_script("csv-script-file", 'cdu_object', array(
    "ajax_url" => admin_url("admin-ajax.php")
    ));

}

add_action("wp_ajax_cdu_submit_form_data", "cdu_ajax_handler");
add_action("wp_ajax_nopriv_cdu_submit_form_data", "cdu_ajax_handler");

function cdu_ajax_handler(){
    global $wpdb;
    $table_name = $wpdb->prefix . "studentdata";

    if (isset($_FILES['csv-file']) && !empty($_FILES['csv-file']['tmp_name'])) {
        $csvfile = $_FILES['csv-file']['tmp_name'];
        $handle = fopen($csvfile, "r");
        
        if ($handle) {
            $row = 0;
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $row++;
                
                if ($row == 1) { continue; } 

                $wpdb->insert($table_name, array(
                    "name"  => $data[1],
                    "email" => $data[2],
                    "age"   => $data[3],
                    "phone" => $data[4],
                    "photo" => $data[5],
                ));
            }
            fclose($handle);
            
            echo json_encode([
                "status" => 1,
                "message" => 'Data uploaded successfully!'
            ]);
        }
    } else {
        echo json_encode(array(
            "status" => 0,
            "message" => "Please select a valid CSV file."
        ));
    }
    
    wp_die();
}