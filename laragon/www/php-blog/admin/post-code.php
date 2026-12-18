<?php
session_start();
include('config/dbconn.php');

// 1. INSERT POST
if(isset($_POST['add_post_btn']))
{
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Image upload logic
    $image = $_FILES['image']['name'];
    $image_extension = pathinfo($image, PATHINFO_EXTENSION);
    $filename = time() . '.' . $image_extension;

    $query = "INSERT INTO posts (brand, category, title, slug, description, image) VALUES ('$brand', '$category', '$title', '$slug', '$description', '$filename')";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/posts/' . $filename);
        $_SESSION['message'] = "Post Created Successfully";
        header("Location: add-post.php");
        exit(0);
    }
    else
    {
        $_SESSION['message'] = "Something Went Wrong";
        header("Location: add-post.php");
        exit(0);
    }
}

// 2. UPDATE POST
if(isset($_POST['update_post_btn']))
{
    $post_id = $_POST['post_id'];
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $new_image = $_FILES['image']['name'];
    $old_image = $_POST['old_image'];

    if($new_image != "")
    {
        $image_extension = pathinfo($new_image, PATHINFO_EXTENSION);
        $update_filename = time() . '.' . $image_extension;
        $filename = $update_filename;
    }
    else
    {
        $filename = $old_image;
    }

    $query = "UPDATE posts SET brand='$brand', category='$category', title='$title', slug='$slug', description='$description', image='$filename' WHERE id='$post_id'";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        if($new_image != "")
        {
            if(file_exists('uploads/posts/' . $old_image))
            {
                unlink('uploads/posts/' . $old_image);
            }
            move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/posts/' . $filename);
        }
        $_SESSION['message'] = "Post Updated Successfully";
        header("Location: edit-post.php?id=$post_id");
        exit(0);
    }
    else
    {
        $_SESSION['message'] = "Something Went Wrong";
        header("Location: edit-post.php?id=$post_id");
        exit(0);
    }
}

// 3. DELETE POST
if(isset($_GET['delete_post_id']))
{
    $post_id = $_GET['delete_post_id'];

    // Pehle image ko folder se delete karein
    $check_img_query = "SELECT * FROM posts WHERE id='$post_id'";
    $check_img_query_run = mysqli_query($conn, $check_img_query);
    $res = mysqli_fetch_array($check_img_query_run);
    $image = $res['image'];

    $query = "DELETE FROM posts WHERE id='$post_id'";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        if(file_exists('uploads/posts/' . $image))
        {
            unlink('uploads/posts/' . $image);
        }
        $_SESSION['message'] = "Post Deleted Successfully";
        header("Location: view-posts.php");
        exit(0);
    }
    else
    {
        $_SESSION['message'] = "Something Went Wrong";
        header("Location: view-posts.php");
        exit(0);
    }
}
?>