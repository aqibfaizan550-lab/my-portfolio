<?php
    session_start();
    include('includes/header.php');
    include('config/dbconn.php');
    include('includes/navbar.php');
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">View Post</h1>
            <?php include('../message.php'); ?>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Posts List
                    <a href="add-post.php" class="btn btn-primary float-end btn-sm">Add Post</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Brand</th>
                                <th>Category</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $query = "SELECT * FROM posts";
                                $query_run = mysqli_query($conn, $query);
                                if(mysqli_num_rows($query_run) > 0){
                                    foreach($query_run as $row){
                                        ?>
                                        <tr>
                                            <td><?= $row['id']; ?></td>
                                            <td><?= $row['brand']; ?></td>
                                            <td><?= $row['category']; ?></td>
                                            <td><?= $row['title']; ?></td>
                                            <td>
                                                <?php
                                                    if($row['image'] == "No image found"){
                                                        ?>
                                                        <img src="uploads/no-img.png" width="50px" height="50px" alt="Image">
                                                        <?php
                                                    }else{
                                                        ?>
                                                            <img src="uploads/posts/<?= $row['image']; ?>" width="50px" height="50px" alt="Image">
                                                        <?php
                                                    }
                                                ?>
                                            </td>
                                            <td>
                                                <a href="edit-post.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>
                                                <a href="post-code.php?delete_post_id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                }else{
                                    ?>
                                    <tr>
                                        <td colspan="6">No Records Found</td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include('includes/footer.php'); ?>