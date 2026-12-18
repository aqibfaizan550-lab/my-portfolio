<?php
    include('config/dbconn.php');
    include('includes/header.php');
    include('includes/navbar.php');
?>  

<div class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="d-flex justify-content-end">
            <a href="add-register.php" class="btn btn-primary" style="width: 100px;">Add User</a>
            </div>
            <div class="col-md-12">
                <div class="card">
                        <?php $query = mysqli_query($conn, "SELECT * FROM users"); ?>
                    <?php 
                        if(mysqli_num_rows($query) == 0){
                            ?>  
                                <div class="label label-danger">No Records Found</div>
                            <?php
                        }else{
                            foreach($query as $user){
                                ?>  
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>ID</th>
                                            <th>First name</th>
                                            <th>Last Name</th>
                                            <th>Role</th>
                                            <th>Action</th>
                                        </tr>
                                        <tr>
                                            <td><?php echo $user['id']; ?></td>
                                            <td><?php echo $user['fname']; ?></td>
                                            <td><?php echo $user['lname']; ?></td>
                                            <td>
                                                <?php
                                                    if($user['role_as'] == 1){
                                                       echo 'Admin';
                                                    }else{  
                                                       echo 'User';
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="edit-register.php?id=<?php echo $user['id'] ?>" class="btn btn-success">Edit</a>
                                                <a href="delete-register.php?id=<?php echo $user['id']; ?>" class="btn btn-success">Delete</a>
                                            </td>
                                        </tr>
                                    </table>
                                <?php   
                            }
                        }
                    ?>    
                </div>
        
            </div>
        </div>
    </div>
</div>

<?php
    include('includes/footer.php')
?>