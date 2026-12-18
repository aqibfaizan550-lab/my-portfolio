<div class="wrap">
    <h2 style="color:red; font-size:40px; font-weight: 700;">Click to Download</h2>
    
    <form action="" method="post">
        <?php 
        wp_nonce_field('tcb_csv_export_nonce', 'tcb_nonce'); 
        
        submit_button("Export Data", "primary", "tcb_export_button"); 
        ?>
    </form>
</div>