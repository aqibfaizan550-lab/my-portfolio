<?php
session_start();
include('includes/header.php'); 
include('config/dbconn.php');
include('includes/navbar.php');
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Add User Details</h1>
            <?php include('../message.php'); ?>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="view-register.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Add User</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-plus me-1"></i>
                    Add User Information
                </div>
                <div class="card-body">                    
                    <form action="add-code.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" placeholder="Enter First Name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" placeholder="Enter Last Name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" placeholder="Enter Email Address" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" placeholder="Enter Password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">User Role</label>
                            <select name="role" class="form-control" required>
                                <option value="">-- Select Role --</option>
                                <option value="1">Admin</option>
                                <option value="0">User</option>
                            </select>
                        </div>                                    

                        <div class="mb-3">
                            <a href="view-register.php" class="btn btn-danger">Cancel</a>
                            <button type="submit" name="add_user_btn" class="btn btn-primary">Save User</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php 
include('includes/footer.php'); 
?>