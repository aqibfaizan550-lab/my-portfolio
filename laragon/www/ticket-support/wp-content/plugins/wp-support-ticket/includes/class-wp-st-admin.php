<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class WP_ST_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
    }

    public function add_menu() {
        add_menu_page(
            'Support Tickets',
            'Support Tickets',
            'manage_options',
            'wp-support-tickets',
            array( $this, 'render_admin_page' ),
            'dashicons-tickets-alt',
            25
        );
    }

    public function render_admin_page() {
        global $wpdb;
        $table_name = WP_ST_DB::get_table_name();
        $tickets = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY id DESC" );
        ?>
        <div class="wrap">
            <h1>Support Tickets</h1>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( ! empty( $tickets ) ) : ?>
                        <?php foreach ( $tickets as $ticket ) : ?>
                            <tr id="ticket-row-<?php echo $ticket->id; ?>">
                                <td><?php echo esc_html( $ticket->id ); ?></td>
                                <td><?php echo esc_html( $ticket->name ); ?></td>
                                <td><?php echo esc_html( $ticket->email ); ?></td>
                                <td><?php echo esc_html( $ticket->subject ); ?></td>
                                <td><?php echo esc_html( $ticket->message ); ?></td>
                                <td>
                                    <select class="wp-st-status-change" data-id="<?php echo $ticket->id; ?>">
                                        <option value="Pending" <?php selected( $ticket->status, 'Pending' ); ?>>Pending</option>
                                        <option value="In Progress" <?php selected( $ticket->status, 'In Progress' ); ?>>In Progress</option>
                                        <option value="Resolved" <?php selected( $ticket->status, 'Resolved' ); ?>>Resolved</option>
                                    </select>
                                </td>
                                <td><?php echo esc_html( $ticket->created_at ); ?></td>
                                <td>
                                    <button class="button button-link-delete wp-st-delete-btn" data-id="<?php echo $ticket->id; ?>">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr><td colspan="8">No tickets found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }
}