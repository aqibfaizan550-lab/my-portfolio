jQuery(document).ready(function($) {

    // 1. Submit Ticket (Frontend)
    $('#wp-st-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var formData = $form.serialize() + '&action=wp_st_submit_ticket&nonce=' + wp_st_ajax.nonce;

        $btn.prop('disabled', true).text('Submitting...');

        $.post(wp_st_ajax.ajax_url, formData, function(response) {
            $btn.prop('disabled', false).text('Submit Ticket');

            if (response.success) {
                $('#wp-st-message').html('<p style="color: green;">' + response.data + '</p>');
                $form[0].reset();
            } else {
                $('#wp-st-message').html('<p style="color: red;">' + response.data + '</p>');
            }
        });
    });

    // 2. Update Status (Admin Side)
    $('.wp-st-status-change').on('change', function() {
        var id = $(this).data('id');
        var status = $(this).val();

        $.post(wp_st_ajax.ajax_url, {
            action: 'wp_st_update_status',
            nonce: wp_st_ajax.nonce,
            id: id,
            status: status
        }, function(response) {
            if (response.success) {
                alert(response.data);
            } else {
                alert('Error updating status.');
            }
        });
    });

    // 3. Delete Ticket (Admin Side)
    $('.wp-st-delete-btn').on('click', function(e) {
        e.preventDefault();

        if (!confirm('Are you sure you want to delete this ticket?')) {
            return;
        }

        var id = $(this).data('id');

        $.post(wp_st_ajax.ajax_url, {
            action: 'wp_st_delete_ticket',
            nonce: wp_st_ajax.nonce,
            id: id
        }, function(response) {
            if (response.success) {
                $('#ticket-row-' + id).fadeOut(300, function() {
                    $(this).remove();
                });
            } else {
                alert(response.data);
            }
        });
    });

});