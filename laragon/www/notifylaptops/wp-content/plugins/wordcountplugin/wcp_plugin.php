<?php 

/*
    Plugin Name: Our First Plugin Development.
    Description: WordCount & ReadTime is a lightweight, efficient plugin designed to enhance reader engagement. It automatically calculates the total word count and estimated reading time for your posts. This user-friendly tool helps visitors manage their time better while improving the overall transparency and professional feel of your content layout.
    Version: 1.0
    Author: Al-Fateem Academy
    Author URI: https://www.alfateemacademy.com/
*/

    if ( !defined('ABSPATH')) exit;

    class WordCountAndTimePlugin {
        function __construct()
        {
            add_action( 'admin_menu', array($this, 'adminPage') );
            add_action( 'admin_init', array($this, 'settings') );
            add_filter( 'the_content', array($this, 'ifWrap') );
        }

        function ifWrap($content) {
            if ( ( is_main_query() AND is_single() ) AND 
            (
                get_option( 'wcp_wordcount', '1' ) OR
                get_option( 'wcp_charactercount', '1' ) OR
                get_option( 'wcp_readtime', '1' ) 
            ) )  {
                return $this->createHTML($content);
            }
            return $content;
        }

        function createHTML($content) {
            $html = '<h3>' . esc_html( get_option( 'wcp_headline', 'Post Statistics' ) ) . '</h3> <p>';

            // get word count once because both wordcount and read time will need it.
            if (get_option( 'wcp_wordcount', '1' ) OR get_option( 'wcp_readtime', '1' )) {
                $wordcount = str_word_count(strip_tags($content));
            }

            if (get_option( 'wcp_wordcount', '1' )) {
                $html .= 'This post has ' . $wordcount . ' words<br />';
            }

            if (get_option( 'wcp_charactercount', '1' )) {
                $html .= 'This post has ' . strlen(strip_tags($content)) . ' character<br />';
            }

            if (get_option( 'wcp_readtime', '1' )) {
                $html .= 'This post will take about ' . round($wordcount/120) . ' minutes<br />';
            }

            $html .= '</p>';

            if ( get_option( 'wcp_location', '0' ) == '0' ) {
                return $html . $content;
            }
            return $content . $html;
        }

        function settings() {
            add_settings_section( 'wcp_first_section', null, null, 'word-count-settings-page' );
            
            // DISPLAY LOCATION
            add_settings_field( 'wcp_location', 'Display Location', array($this, 'locationHTML'), 'word-count-settings-page', 'wcp_first_section' );
            register_setting( 'wordcountplugin', 'wcp_location', array('sanitize_callback' => array($this, 'sanitizeLocation'), 'default' => '0') );
       
            // POST STATISTICS
            add_settings_field( 'wcp_headline', 'Headline Text', array($this, 'headlineHTML'), 'word-count-settings-page', 'wcp_first_section' );
            register_setting( 'wordcountplugin', 'wcp_headline', array('sanitize_callback' => 'sanitize_text_field', 'default' => 'Post Statistics') );

            // WORDCOUNT CHECKBOX
            add_settings_field( 'wcp_wordcount', 'Word Count', array($this, 'checkboxHTML'), 'word-count-settings-page', 'wcp_first_section', array('theName' => 'wcp_wordcount') );
            register_setting( 'wordcountplugin', 'wcp_wordcount', array('sanitize_callback' => 'sanitize_text_field', 'default' => '1') );

            // CHARACTERCOUNT CHECKBOX
            add_settings_field( 'wcp_charactercount', 'Character Count', array($this, 'checkboxHTML'), 'word-count-settings-page', 'wcp_first_section', array('theName' => 'wcp_charactercount') );
            register_setting( 'wordcountplugin', 'wcp_charactercount', array('sanitize_callback' => 'sanitize_text_field', 'default' => '1') );

            // READTIME CHECKBOX
            add_settings_field( 'wcp_readtime', 'Read Time', array($this, 'checkboxHTML'), 'word-count-settings-page', 'wcp_first_section', array('theName' => 'wcp_readtime') );
            register_setting( 'wordcountplugin', 'wcp_readtime', array('sanitize_callback' => 'sanitize_text_field', 'default' => '1') );
        }


        function sanitizeLocation($input) {
            if ( $input != '0' AND $input != '1') {
                add_settings_error( 'wcp_location', 'wcp_location_error', 'Opps! something went wrong.' );
                return get_option( 'wcp_location' );
            }
            return $input;
        }

        function checkboxHTML($args) { ?>
<input type="checkbox" name="<?php echo $args['theName']; ?>" value="1"
    <?php checked( get_option($args['theName']), '1' ); ?>>
<?php }


        function headlineHTML() { ?>
<input type="text" name="wcp_headline" value="<?php echo esc_attr( get_option( 'wcp_headline' ) );  ?>">
<?php }

        function locationHTML() { ?>
<select name="wcp_location">
    <option value="0" <?php selected( get_option( 'wcp_location' ), '0' ) ?>>Beginning of post</option>
    <option value="1" <?php selected( get_option( 'wcp_location' ), '1' ) ?>>End of post</option>
</select>
<?php }


        function adminPage() {
            add_options_page( 
                'Word Count Settings', 
                'Word Count', 
                'manage_options', 
                'word-count-settings-page', 
                array($this, 'ourHTML') 
            );
        }

        function ourHTML() { ?>
<div class="wrap">
    <h1>Word Count Settings</h1>
    <form method="POST" action="options.php">
        <?php
            settings_fields( 'wordcountplugin' );
            do_settings_sections( 'word-count-settings-page' );
            submit_button();
        ?>
    </form>
</div>
<?php }

    }

    $WordCountAndTimePlugin = new WordCountAndTimePlugin();