<h3>Woocommerce Product Impoter</h3>
<form action="" method="POST" enctype="multipart/form-data">
    <?php wp_nonce_field('wpi_handle_form_upload', 'wpi_nonce_value'); ?>
    <p><label for="">Choose Csv File</label><input type="file" name="product_csv" id="product_csv"></p>
    <p><?php submit_button('upload Csv File', 'primary', 'btn_import_csv_product'); ?></p>
</form>