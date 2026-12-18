<?php
class Myemployes {

    private $wpdb;
    private $table_prefix;
    private $table_name;

    public function __construct(){
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->table_prefix = $this->wpdb->prefix;
        $this->table_name = $this->table_prefix . 'employes';
    }

    public function CallPluginActivationhook(){
        $collate = $this->wpdb->get_charset_collate();
        
        $createcommand = "CREATE TABLE $this->table_name (
        `id` int unsigned NOT NULL AUTO_INCREMENT,
        `name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
        `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
        `designation` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
        `profile_image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
        PRIMARY KEY (`id`)
        ) " . $collate . ";";

        require_once(ABSPATH . '/wp-admin/includes/upgrade.php');
        dbDelta($createcommand);

        $page_title = "Employe Form";
        $page_content = "[wp-employes-form]";
        if ( ! get_page_by_title( $page_title, OBJECT, 'page' ) ) {
            wp_insert_post(array(
                "post_title"   => $page_title,
                "post_content" => $page_content,
                "post_type"    => "page", 
                "post_status"  => "publish"
            ));
        }   
    }

    // drop DB table
    public function DropEmployesTable(){
        $deletecommand = "DROP TABLE IF EXISTS {$this->table_name}";
        $this->wpdb->query($deletecommand);
    }

    public function CreateEmployesForm(){
        ob_start();

        include_once WCE_DIR_PATH . 'template/employeform.php';

        $template = ob_get_contents();

        ob_end_clean();

        return $template;
    }

    public function AddAssetsToPlugin(){
    wp_enqueue_style('employe-crud-css', WCE_DIR_URL . 'assets/style.css');
    
    wp_enqueue_script('jquery-validation', WCE_DIR_URL . 'assets/jquery.validate.min.js', array('jquery'), '1.19.5', true);
    
    wp_enqueue_script('employe-crud-js', WCE_DIR_URL . 'assets/script.js', array('jquery', 'jquery-validation'), '3.0', true);
    
    wp_localize_script('employe-crud-js', 'wce_object', array(
        "ajax_url" => admin_url("admin-ajax.php")
    ));

    }

public function handleaddemploye(){

    $name        = isset($_POST['emp_name']) ? sanitize_text_field($_POST['emp_name']) : '';
    $email       = isset($_POST['emp_email']) ? sanitize_email($_POST['emp_email']) : '';
    $designation = isset($_POST['emp_designation']) ? sanitize_text_field($_POST['emp_designation']) : '';
    $profile_url = '';

    if ( isset($_FILES["profile_image"]) && !empty($_FILES["profile_image"]["name"]) ) {
        require_once(ABSPATH . 'wp-admin/includes/file.php'); // Safe side ke liye include karein
        
        $fileuploaded = wp_handle_upload($_FILES['profile_image'], array('test_form' => false)); 
        
        if ( isset($fileuploaded['url']) ) {
            $profile_url = $fileuploaded['url'];
        }
    }

    $inserted = $this->wpdb->insert($this->table_name, [
        "name"          => $name,
        "email"         => $email,
        "designation"   => $designation,
        "profile_image" => $profile_url,
    ]);

    if($inserted){
        echo json_encode([
            "status" => 1,
            "message" => "Employee Saved Successfully!",                
        ]);
    }
    else{
        echo json_encode([
            "status" => 0,
            "message" => "Database insertion failed: " . $this->wpdb->last_error
        ]);
    }

    die;
}
public function handleloademploye(){
    $employe = $this->wpdb->get_results(
        "SELECT * FROM {$this->table_name}",
        "ARRAY_A",
    );

    return wp_send_json([
        "status" => true,
        "message" => "Employe Data",
        "employees" => $employe
    ]);

    exit;
}

public function handledeleetemploye(){
    $employee_id = $_GET['empId'];

    $this->wpdb->delete($this->table_name, [
        "id" => $employee_id,
    ]);

    return wp_send_json([
        "status" => 'true',
        "message" => "Employe Deleted Succesfully"
    ]);
}

public function handlegetemployedata(){
    $employe_id = isset($_GET['empId']) ? intval($_GET['empId']) : 0;
    
    if($employe_id > 0){
        $employe_data = $this->wpdb->get_row(
            $this->wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $employe_id), 
            ARRAY_A
        );

        return wp_send_json([
            "status" => true,
            "message" => "Employe Data Found",
            "data" => $employe_data,
        ]);
    } else {
        return wp_send_json([        
            "status" => false,
            "message" => "employe id not match",
        ]);
    }
}

public function handleupdateemployedata(){
    $name        = sanitize_text_field($_POST['emp_name']);
    $email       = sanitize_email($_POST['emp_email']);
    $designation = sanitize_text_field($_POST['emp_designation']);
    $id          = intval($_POST['employe_id']);

    // Pehle se mojood data fetch karlein taake agar new image upload na ho to old image URL rahe
    $existing = $this->wpdb->get_row(
        $this->wpdb->prepare("SELECT profile_image FROM {$this->table_name} WHERE id = %d", $id)
    );

    $profile_url = $existing ? $existing->profile_image : '';

    // Agar user ne new file select ki hai to upload karein
    if ( isset($_FILES["profile_image"]) && !empty($_FILES["profile_image"]["name"]) ) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        
        $fileuploaded = wp_handle_upload($_FILES['profile_image'], array('test_form' => false)); 
        
        if ( isset($fileuploaded['url']) ) {
            $profile_url = $fileuploaded['url'];
        }
    }

    $updated = $this->wpdb->update($this->table_name, [
        'name'          => $name,
        'email'         => $email,
        'designation'   => $designation,
        'profile_image' => $profile_url, 
    ], [
        "id" => $id
    ]);

    if($updated !== false){
        return wp_send_json([
            "status" => true,
            "message" => "Employee Updated Successfully!"
        ]);
    } else {
        return wp_send_json([
            "status" => false,
            "message" => "Failed to update or no changes made."
        ]);
    }
}

}