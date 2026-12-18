<?php
    session_start();
    include('includes/header.php');
    include('config/dbconn.php');
    include('includes/navbar.php');
?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Add Post</h1>
            <?php include('../message.php'); ?>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-plus me-1"></i> Add Post Details
                </div>
                <div class="card-body">
                    <form action="post-code.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Brand</label>
                            <input type="text" name="brand" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" name="category" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title" id="slug-source" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug-target" disabled class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>
                            <input type="file" name="image" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <button type="submit" name="add_post_btn" class="btn btn-primary">Save Post</button>
                            <a href="view-posts.php" class="btn btn-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
<?php include('includes/script.php'); ?>