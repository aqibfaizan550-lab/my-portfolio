jQuery(document).ready(function($){
    console.log("Welcome to custom widget development");
    
    $(document).on("change", ".mcw_dd_option", function(){
        let mcw_option_value = $(this).val(); // FIX: console.log yahan se hataya
        let $container = $(this).closest('.widget-content, .wp-block-legacy-widget__edit-form');

        if(mcw_option_value === "recent_post"){
            $container.find(".mcw_post_field").removeClass('hide-element');
            $container.find(".mcw_message_field").addClass('hide-element');
        }
        else if(mcw_option_value === "static_post"){
            $container.find(".mcw_message_field").removeClass('hide-element');
            $container.find(".mcw_post_field").addClass('hide-element');
        }
    });
});