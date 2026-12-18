<div class="wcp_custom_plugin">
    <div class="container">

    <h2>Add New Product</h2>

    <form action="" method="POST" enctype="multipart/form-data">

        <?php wp_nonce_field('wcp_handle_add_product', 'wcp_nonce_value'); ?>

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="wcp_product_name" id="wcp_product_name" required placeholder="Enter product name">
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="wcp_description" id="wcp_description" required placeholder="Enter product description"></textarea>
        </div>

        <div class="form-group">
            <label>short Description</label>
            <textarea name="wcp_short_description" id="wcp_short_description" required placeholder="Enter product short description"></textarea>
        </div>

        <div class="price-row">

            <div class="form-group">
                <label>Regular Price</label>
                <input type="number" name="wcp_regular_price" id="wcp_regular_price" required placeholder="0.00">
            </div>

            <div class="form-group">
                <label>Sale Price</label>
                <input type="number" name="wcp_sale_price" id="wcp_sale_price" required placeholder="0.00">
            </div>

        </div>

        <div class="form-group">
            <label>SKU</label>
            <input type="text" name="wcp_sku" id="wcp_sku" required placeholder="Enter SKU">
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="wcp_product_image" id="wcp_product_image" accept="image/*">
        </div>

        <button class="btn" type="submit" name="woocoomerce_submit_button">
            Upload Product
        </button>

    </form>

</div>
</div>


