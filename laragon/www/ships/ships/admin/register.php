<?php
require '../dbc.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = mysqli_real_escape_string($connection, $_POST['full_name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = $_POST['password']; 

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $query = "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed_password')";
    
    if (mysqli_query($connection, $query)) {
        header("Location: index.php");
        exit();
    } else {
        $message = "Registration failed: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER | KOLACHT</title>
    <style>
        body { background-color: #08243c !important; overflow-x: hidden; }
        .wh-sc-3 { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .form-label { color: #08243c; }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container min-vh-100 d-flex align-items-center">
        <div class="row w-100 align-items-center">
            <div class="col-md-7 text-center text-md-start mb-5 mb-md-0">
                <img src="../assets/images/logo.png" alt="Kolacht Logo" class="img-fluid" style="max-width: 500px;">
            </div>

            <div class="col-md-5">
                <div class="wh-sc-3 mx-auto" style="max-width: 400px;">
                    <h4 class="fw-bold mb-3">Hi, Welcome to Kolacht</h4>
                    
                    <?php if($message != ""): ?>
                        <div class="alert alert-danger p-2 small"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Name</label>
                            <div class="input-group border rounded-2 p-1 bg-light">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-regular fa-user"></i></span>
                                <input name="full_name" type="text" class="form-control border-0 bg-transparent shadow-none" placeholder="Enter Name" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Email</label>
                            <div class="input-group border rounded-2 p-1 bg-light">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                                <input name="email" type="email" class="form-control border-0 bg-transparent shadow-none" placeholder="email@example.com" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Password</label>
                            <div class="input-group border rounded-2 p-1 bg-light"> 
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input name="password" type="password" class="form-control border-0 bg-transparent shadow-none" placeholder="........" required>
                            </div>
                        </div>

                        <button type="submit" class="btn rounded-pill py-2 text-white fw-bold shadow-sm w-100" style="background-color: #4FB3B8;">
                            Sign Up
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted small">Already have an account? <a href="admin/index.php" class="text-info text-decoration-none fw-semibold">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>