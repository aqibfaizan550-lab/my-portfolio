<?php
if(!defined('ABSPATH')){return;}

class WP_ST_Shortcode{
    public function __construct(){
        add_shortcode('support_ticket_form', array($this, 'render_form'));
    }

    public function render_form(){
        ob_start();
        ?>  
        <div id="wp-st-message"></div>
        <form id="wp-st-form">
            <p>
                <label for="Name">Name</label>
                <input type="text" name="name" required>
            </p>

            <p>
                <label for="email">email</label>
                <input type="text" name="email" required>
            </p>


            <p>
                <label for="subject">subject</label>
                <input type="text" name="subject" required>
            </p>

            <p>
                <label for="message">message</label>
                <input type="text" name="message" required>
            </p>
            <button type="submit">Submit Ticket</button>

        </form>
        <?php   
        return ob_get_clean();
    }
}