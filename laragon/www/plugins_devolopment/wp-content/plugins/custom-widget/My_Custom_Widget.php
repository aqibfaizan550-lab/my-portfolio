<?php

class My_Custom_Widget extends WP_Widget {
    public function __construct(){
        parent::__construct(
            "my_custom_widget",
            "My Custom Widget",
            array(
                'description'=> __("Show recent post and static message","plugin_devolpment"),
            )
        );
    }

    public function form( $instance ) {
        $title        = ! empty( $instance['title'] ) ? $instance['title'] : '';
        $option_value = ! empty( $instance['mcw_option_value'] ) ? $instance['mcw_option_value'] : 'recent_post';
        $num_posts    = ! empty( $instance['mcw_show_recent_post'] ) ? $instance['mcw_show_recent_post'] : 5;
        $message      = ! empty( $instance['mcw_show_static_message'] ) ? $instance['mcw_show_static_message'] : '';
        ?>
        
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>">Title</label>
            <input type="text" class="widefat" name="<?php echo $this->get_field_name('title'); ?>" id="<?php echo $this->get_field_id('title'); ?>" value="<?php echo esc_attr($title); ?>">
        </p>
        
        <p>
            <label for="<?php echo $this->get_field_id('mcw_option_value'); ?>">Display type</label>
            <select id="<?php echo $this->get_field_id('mcw_option_value'); ?>" name="<?php echo $this->get_field_name('mcw_option_value'); ?>" class="widefat mcw_dd_option">
                <option value="recent_post" <?php selected($option_value, 'recent_post'); ?>>Recents post</option>
                <option value="static_post" <?php selected($option_value, 'static_post'); ?>>Static post</option>
            </select>
        </p>
        
        <p id="<?php echo $this->get_field_id('recent_post_wrapper'); ?>" class="mcw_post_field <?php echo ($option_value == 'static_post') ? 'hide-element' : ''; ?>">
            <label for="<?php echo $this->get_field_id('mcw_show_recent_post'); ?>">Number of post</label>
            <input type="number" class="widefat" name="<?php echo $this->get_field_name('mcw_show_recent_post'); ?>" id="<?php echo $this->get_field_id('mcw_show_recent_post'); ?>" value="<?php echo esc_attr($num_posts); ?>">
        </p>
        
        <p id="<?php echo $this->get_field_id('static_message_wrapper'); ?>" class="mcw_message_field <?php echo ($option_value == 'recent_post') ? 'hide-element' : ''; ?>">
            <label for="<?php echo $this->get_field_id('mcw_show_static_message'); ?>">Write Message</label>
            <textarea class="widefat" id="<?php echo $this->get_field_id('mcw_show_static_message'); ?>" name="<?php echo $this->get_field_name('mcw_show_static_message'); ?>"><?php echo esc_textarea($message); ?></textarea>
        </p>

        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance = []; 

        $instance['title'] = !empty($new_instance['title']) ? strip_tags($new_instance['title']) : "";
        $instance['mcw_option_value'] = !empty($new_instance['mcw_option_value']) ? strip_tags($new_instance['mcw_option_value']) : "recent_post";
        $instance['mcw_show_recent_post'] = !empty($new_instance['mcw_show_recent_post']) ? absint($new_instance['mcw_show_recent_post']) : 5;
        $instance['mcw_show_static_message'] = !empty($new_instance['mcw_show_static_message']) ? sanitize_textarea_field($new_instance['mcw_show_static_message']) : "";

        return $instance;
    }

    public function widget( $args, $instance ) {
    $title        = ! empty( $instance['title'] ) ? apply_filters( 'widget_title', $instance['title'] ) : '';
    $option_value = ! empty( $instance['mcw_option_value'] ) ? $instance['mcw_option_value'] : 'recent_post';
    $num_posts    = ! empty( $instance['mcw_show_recent_post'] ) ? absint( $instance['mcw_show_recent_post'] ) : 5;
    $message      = ! empty( $instance['mcw_show_static_message'] ) ? $instance['mcw_show_static_message'] : '';

    echo $args['before_widget'];

    if ( ! empty( $title ) ) {
        echo $args['before_title'] . $title . $args['after_title'];
    }

    if ( 'recent_post' === $option_value ) {
        
        $query = new WP_Query( array(
            'posts_per_page' => $num_posts,
            'post_status'    => 'publish'
        ) );

        if ( $query->have_posts() ) {
            echo '<ul class="mcw-recent-posts">';
            while ( $query->have_posts() ) {
                $query->the_post();
                echo '<li>';
                echo '<a href="' . esc_url( get_the_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
                echo '<li>';
            }
            echo '</ul>';
            
            wp_reset_postdata();
        } else {
            echo '<p>' . __( 'No Post Found', 'plugin_devolpment' ) . '</p>';
        }

    } elseif ( 'static_post' === $option_value ) {
        
        if ( ! empty( $message ) ) {
            echo '<div class="mcw-static-message">';
            echo wpautop( esc_html( $message ) ); // wpautop lagane se line breaks (<br> ya <p>) automatic handle ho jate hain
            echo '</div>';
        }
        
    }

    echo $args['after_widget'];
    }
}