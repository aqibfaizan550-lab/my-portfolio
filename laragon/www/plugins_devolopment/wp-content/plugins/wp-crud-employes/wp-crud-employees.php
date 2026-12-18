<?php
/**
 * Plugin Name: Wp Crud Operation Plugin
 * Description: it will perform crud operation
 * Author: Aqib faizan 
 * Author Uri: https://localhost/wootheme.test
 * Plugin Uri: https://localhost/hello-world-plugin.test 
 */

if(!defined("ABSPATH")) exit;

define("WCE_DIR_PATH", plugin_dir_path(__FILE__));
define("WCE_DIR_URL", plugin_dir_url(__FILE__));

include_once WCE_DIR_PATH . "Myemployes.php";
$employesObject = new Myemployes;

register_activation_hook(__FILE__, [$employesObject, "CallPluginActivationhook"]);
register_deactivation_hook(__FILE__, [$employesObject, "DropEmployesTable"]);
add_shortcode("wp-employes-form", [$employesObject, "CreateEmployesForm"]);
add_action("wp_enqueue_scripts", [$employesObject, "AddAssetsToPlugin"]);

//logged in user
add_action("wp_ajax_wce_add_employe", [$employesObject, "handleaddemploye"]);
add_action("wp_ajax_wce_load_employe_data", [$employesObject, "handleloademploye"]);
add_action("wp_ajax_wce_delete_employe", [$employesObject, "handledeleetemploye"]);
add_action("wp_ajax_wce_get_employe_data", [$employesObject, "handlegetemployedata"]);
add_action("wp_ajax_wce_edit_employe", [$employesObject, "handleupdateemployedata"]);

//no logged in user
// add_action("wp_ajax_nopriv_wce_add_employe", [$employesObject, "handleaddemploye"]);
// add_action("wp_ajax_nopriv_wce_load_employe_data", [$employesObject, "handleloademploye"]);
// add_action("wp_ajax_nopriv_wce_delete_employe", [$employesObject, "handledeleetemploye"]);
// add_action("wp_ajax_nopriv_wce_get_employe_data", [$employesObject, "handlegetemployedata"]);
