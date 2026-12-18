<?php
    include('includes/header.php');
    include('includes/navbar.php');
?>  

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <?php include('message.php');?>
                <div class="card">
                    <div class="card-header">
                        <h4>Register</h4>
                    </div>
                    <div class="card-body">
                        <form action="registercode.php" method="post">
                        <div class="form-group mb-3">
                            <label for="email">First Name</label>
                            <input type="text" name="fname" id="fname" placeholder="enter first Name"  class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Last Name</label>
                            <input type="text" name="lname" id="lname" placeholder="enter last Name"  class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email id</label>
                            <input type="email" name="email" id="email"  placeholder="enter email address"  class="form-control">
                        </div>
                        <div class="form-group mb-3">
                            <label for="email">Password</label>
                            <input type="text" name="password" id="password" placeholder="enter password"  class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Confirm Password</label>
                            <input type="text" name="cpassword" id="cpassword" placeholder="enter password"  class="form-control">
                        </div>

                        <div class="form-group mb-3">
                            <button type="submit" name="register_btn" class="btn btn-primary">Register</button>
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