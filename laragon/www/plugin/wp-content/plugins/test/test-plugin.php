<?php
/**
 * Plugin Name: Word count and Time Plugin
 * Plugin URI: https://example.com/
 * Descripiton: this plugin can count total word and reading time of your post
 * Version: 1.00
 * Author: Aqib
 */

function wc_menu(){
    add_options_page(
        'Word Count Plugin',
        'word count and time calculator',
        'manage_options',
        'word-count-and-time',
        'wc_page'
    );
}

add_action('admin_menu', 'wc_menu');
function wc_page(){

    if(isset($_POST['wordcount'])){
        if(!isset($_POST['wc_nonce_value']) || !wp_verify_nonce($_POST['wc_nonce_value'], 'wc_save_setting')){
            return;
        }

        $status = isset($_POST['wc_status']) ? '1' : '0';

        $time = isset($_POST['wc_time']) ? sanitize_text_field($_POST['wc_time']) : '';

        update_option('wc_status', $status);
        update_option('wc_time', $time);

        echo '<div class="notice notice-success"><p>Settings Save Ho Gayi Hain!</p></div>';
    }

    $current_status = get_option('wc_status', '0');
    $current_time = get_option('wc_time', '200');
    ?>

    <div class="wrap">
        <h1>Post Time And Word count</h1>

        <form method="post">
            <?php wp_nonce_field('wc_save_setting', 'wc_nonce_value')?>


            <table class="form-table">

                <tr>
                    <th scope="row">Enable Counter</th>
                    <td>
                        <input type="checkbox" name="wc_status" value="1" <?php checked( $current_status, '1' ); ?>>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Timer Speed</th>
                    <td>
                        <input type="text" name="wc_time" value="<?php echo esc_attr( $current_time ); ?>" class="regular-text">
                    </td>
                </tr>

                <p>
                </p>

            </table>
            <input type="submit" value="savesetting" name="wordcount" class="button-primary">
        </form>
    </div>

    <?php
    
}


function show_wc_setting($content){
    $status = get_option('wc_status', '0');
    $speed = get_option('wc_time', '200');

    if($status == '1' && is_single() && is_main_query()){
        $total_word = str_word_count(strip_tags($content));

        $time = ceil( $total_word / (int) $speed);

        $notice  = '<div style="background-color: #e3f2fd; padding: 12px; margin-bottom: 20px; border-left: 4px solid #2196f3; font-weight: bold;">';
        $notice .= 'Estimated Reading Time: ' . $time . ' min (' . $total_word . ' words)';
        $notice .= '</div>';

        // Notice ko content ke shuru mein jor diya
        $content = $notice . $content;
    }

    return $content;
}
add_filter('the_content', 'show_wc_setting');

function add_admin_notice(){
    if(!current_user_can('manage_options')){
        return;
    }

    ?>
    <div class="notice notice-info is-dismissible">
            <p><strong>Word Count & Reading Time Plugin Active Hai!</strong> Settings adjust karne ke liye Settings > Word Count & Time par jayein.</p>
        </div>
        <?php
    }
add_action( 'admin_notices', 'add_admin_notice' );
