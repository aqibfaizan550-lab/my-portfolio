<?php
session_start();
include('includes/header.php'); 
include('config/dbconn.php');
include('includes/navbar.php');
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container">
            <h1 class="">Edit User Details</h1>
            <?php include('../message.php'); ?>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="view-register.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Edit User</li>
            </ol>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-edit me-1"></i>
                    Update User Information
                </div>
                <div class="card-body">
                    
                    <?php
                        if(isset($_GET['id'])){
                            $id = $_GET['id'];
                            $query = "SELECT * FROM users WHERE id='$id'";
                            $query_run = mysqli_query($conn, $query);
                            if($row = mysqli_fetch_array($query_run)){
                                ?>
                                <form action="code.php" method="POST">
                                    <!-- Hidden input to pass user ID -->
                                    <input type="hidden" name="user_id" value="<?php echo isset($row['id']) ? $row['id'] : ''; ?>">

                                    <div class="mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" name="first_name" value="<?php echo isset($row['fname']) ? $row['fname'] : ''; ?>" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" name="last_name" value="<?php echo isset($row['lname']) ? $row['lname'] : ''; ?>" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" value="<?php echo isset($row['email']) ? $row['email'] : ''; ?>" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">User Role</label>
                                        <!-- Yeh line check karne ke liye hai -->
                                        <small class="text-muted d-block">DB Value is: <?php echo $row['role_as']; ?></small>
                                        
                                        <select name="role" class="form-control" required>
                                            <option value="">-- Select Role --</option>
                                            <option value="1" <?php echo ($row['role_as'] == 1) ? 'selected':''; ?>>Admin</option>
                                            <option value="2" <?php echo ($row['role_as'] == 2) ? 'selected':''; ?>>User</option>
                                        </select>
                                    </div>                                    
                                    <div class="mb-3">
                                        <a href="view-register.php" class="btn btn-danger">Cancel</a>
                                        <button type="submit" name="update_user_btn" class="btn btn-success">Update User</button>
                                    </div>
                                </form>

                                <?php   
                            }
                        }
                    ?>



                    <?php
                    //     }
                    // }
                    ?>

                </div>
            </div>
        </div>
    </main>
</div>

<?php 
include('includes/footer.php'); 
?>