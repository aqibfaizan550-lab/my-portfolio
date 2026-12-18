jQuery(document).ready(function($) {
    jQuery("#createform").on("submit", function(event) {
        event.preventDefault();
        
        var formData = new FormData(this); 

        jQuery.ajax({
            url: cdu_object.ajax_url,
            data: formData,
            dataType: "json",
            method: "post",
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status) {
                    jQuery("#show_uploaded_message").text(response.message).css({
                        "color": "green"
                    });
                } else {
                    jQuery("#show_uploaded_message").text(response.message).css({
                        "color": "red"
                    });
                }
            }
        });
    });
});