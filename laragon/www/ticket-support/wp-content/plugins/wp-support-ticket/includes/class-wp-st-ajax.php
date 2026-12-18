<?php
if(!defined('ABSPATH')){
    return;
}
class WP_ST_Ajax{
    public function __construct(){
        add_action('wp_ajax_wp_st_submit_ticket', array($this, 'submit_ticket'));
        add_action('wp_ajax_nopriv_wp_st_submit_ticket', array($this, 'submit_ticket'));

        add_action('wp_ajax_wp_st_update_ticket', array($this, 'update_status'));
        add_action('wp_ajax_wp_st_delete_ticket', array($this, 'delete_ticket'));
    }

    public function submit_ticket(){
        check_ajax_referer('wp_st_nonce_action', 'nonce');

        global $wpdb;
        $table_name = WP_ST_DB::get_table_name();
        $inserted = $wpdb->insert($table_name, array(
            'name' => sanitize_text_field($_POST['name']),
            'email' => sanitize_text_field($_POST['email']),
            'subject' => sanitize_text_field($_POST['subject']),
            'message' => sanitize_text_field($_POST['message']),
        ), array('%s', "%s", "%s", "%s")
        );

        if($inserted){
            wp_send_json_success('ticket submitted succesfully');
        }else{
            wp_send_json_error('Failed to submit ticket please try again!');
        }

    }
    public function update_status(){
        check_ajax_referer('wp_st_nonce_action', 'nonce');

        if(!current_user_can('manage_options')){
            wp_send_json_error('Unauthorized User');
        }
        global $wpdb;
        $table_name = WP_ST_DB::get_table_name();
        $wpdb->update(
            $table_name,
            array('status' => sanitize_text_field($_POST['status'])),
            array('id' => intval($_POST['id'])),
            array("%s"),
            array("%d"),
        );
    }
    public function delete_ticket(){
        check_ajax_referer('wp_st_nonce_action', 'nonce');
        if(!current_user_can('manage_options')){
            wp_send_json_error('Unauthorizer User');
        }

        global $wpdb;
        $table_name = WP_ST_DB::get_table_name();
        $wpdb->delete($table_name, array(
            array('id' => intval($_POST['id'])),
            array("%d"),
        ));

        wp_send_json_success( 'Ticket deleted successfully!' );
    }

}