<?php
session_start();
include('includes/header.php'); 
include('config/dbconn.php');
include('includes/navbar.php');
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Post</h1>
            <?php include('../message.php'); ?>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-edit me-1"></i> Edit Post Details
                </div>
                <div class="card-body">
                    <?php
                    if(isset($_GET['id']))
                    {
                        $post_id = $_GET['id'];
                        $post_query = "SELECT * FROM posts WHERE id='$post_id'";
                        $post_query_run = mysqli_query($conn, $post_query);

                        if(mysqli_num_rows($post_query_run) > 0)
                        {
                            $row = mysqli_fetch_array($post_query_run);
                            ?>
                            <form action="post-code.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="post_id" value="<?= $row['id']; ?>">
                                <input type="hidden" name="old_image" value="<?= $row['image']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Brand</label>
                                    <input type="text" name="brand" value="<?= $row['brand']; ?>" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <input type="text" name="category" value="<?= $row['category']; ?>" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" id="slug-source" value="<?= $row['title']; ?>" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Slug</label>
                                    <input type="text" name="slug" id="slug-target" disabled value="<?= $row['slug']; ?>" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4" required><?= $row['description']; ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload Image</label>
                                    <input type="file" name="image" class="form-control">
                                    <input type="hidden" name="old_image" value="<?= $row['image']; ?>">
                                    <br>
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
                                </div>

                                <div class="mb-3">
                                    <button type="submit" name="update_post_btn" class="btn btn-primary">Update Post</button>
                                    <a href="view-posts.php" class="btn btn-danger">Cancel</a>
                                </div>
                            </form>
                            <?php
                        }
                        else
                        {
                            echo "<h4>No Record Found</h4>";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include('includes/footer.php'); ?>