<div class="wrap">

    <form action="options.php" method="post">
        <?php
            settings_fields("wlc_login_setitngs_field_group");
            do_settings_sections("wp-login-page-customizer");
            submit_button("Save setting");
        ?>
    </form>
</div>