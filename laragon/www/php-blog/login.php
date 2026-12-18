<?php
    include('includes/header.php');
    include('includes/navbar.php');
    if(isset($_SESSION['auth'])){
        $_SESSION['message'] = "you are alreaady logged in";
        header("location: index.php");
        exit(0);
    }
?>  



<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
            <?php include('message.php') ?>

                <div class="card">
                    <div class="card-header">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="logincode.php">
                        <div class="form-group mb-3">
                            <label for="email">Email id</label>
                            <input type="email" name="email" placeholder="enter email address" id="email" class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="email">Password</label>
                            <input type="text" name="password" placeholder="enter password address" id="password" class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <button type="submit" name="submit_login" class="btn btn-primary">Login</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    include('includes/footer.php')
?>