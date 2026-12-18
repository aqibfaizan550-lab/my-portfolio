<?php /**
 * Plugin Name: table data backup csv Plugin
 * Description: it will export the table data into .csv file
 * Author: Aqib faizan 
 * Author Uri: https://localhost/wootheme.test
 * Plugin Uri: https://localhost/hello-world-plugin.test 
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action("admin_menu","tdb_create_admin_menu");

function tdb_create_admin_menu(){
    add_menu_page(
       "table export into csv file",
       "csv data backup",
       "manage_options",
       "table-data-backup",
       "tcb_export_form",
       "dashicons-database-export",
       8
    );
}

add_action('admin_init', 'tcb_handle_form_data');

function tcb_handle_form_data(){
    if ( isset($_POST["tcb_export_button"]) && current_user_can('manage_options') ) {
        global $wpdb;

        $table_name = strtolower($wpdb->prefix . "studentdata");        
        if ( $wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name ) {
            wp_die("Error: Table '$table_name' not found");
        }

        $students = $wpdb->get_results("SELECT * FROM {$table_name}", ARRAY_A); 

        if( empty($students) ){ 
            wp_die("Error: '$table_name' data not found on this table.");
        }

        $filename = "student_data_" . time() . ".csv"; 

        if (ob_get_length()) {
            ob_end_clean();
        }
        
        header("Content-Type: text/csv; charset=utf-8"); 
        header("Content-Disposition: attachment; filename=" . $filename);
        header("Pragma: no-cache");
        header("Expires: 0");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");

        $output = fopen("php://output", "w");
        
        fputcsv($output, array_keys($students[0]));
        
        foreach ($students as $row) {
            fputcsv($output, $row);
        }
        
        fclose($output);
        exit;
    }
}

function tcb_export_form(){
    include_once plugin_dir_path( __FILE__) . '/template/csv-table-backup.php';
}