<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    include('includes/header.php');
    include('includes/navbar.php');
?>  

<div class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php include('message.php'); ?>

                <h3>Hello</h3>
                <a href="login.php" class="btn btn-primary text-white">Login</a>
            </div>
        </div>
    </div>
</div>

<?php
    include('includes/footer.php');
?>