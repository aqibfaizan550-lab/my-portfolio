<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER | KOLACHT</title>
    <style>
        body {
        background-color: #08243c !important;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">    
</head>
<body>
    <div class="container">
    <div class="row">
        <div class="col-md-7" style="margin-top: 15rem;">
            <img src="assets/images/kolatch-footer-logo.fffbb755.svg"
                 alt="kolatch-footer-logo"
                 width="700" height="200">
        </div>

        <div class="col-md-5 d-flex align-items-start">
            <div class="wh-sc-3" style="margin-top: 2rem;">
                <h4 class="text-dark mt-4 ms-3">
                    Hi, Welcome to kolacht
                </h4>
            <a href="#" class="btn d-inline-flex align-items-center justify-content-center px-4 py-2 rounded-pill border-secondary ms-3 mt-2 border-2 shadow-sm" style="background-color: #eeeeee; gap: 12px; text-decoration: none;"><i class="fa-brands fa-google fs-5" style="color: #002333;"></i> <span class="fw-normal" style="color: #004d66; font-size: 1.1rem;">Continue with Google</span></a>

            <h4 class="text-center text-muted">OR</h4>
            <form name="addregister" id="addregister" method="POST" action="add_r.php">
            <div class="login-form">
                <div class="mb-3 ms-2">
                    <label class="form-label fw-semibold color">Your Name</label>
                    <div class="input-group border rounded-2 p-1 bg-white" style="width: 280px;">
                        <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input name="name" id="name" type="Name" class="form-control border-0 shadow-none" placeholder="name">
                    </div>
                </div>
                <div class="mb-3 ms-2">
                    <label class="form-label fw-semibold color">Your Email</label>
                    <div class="input-group border rounded-2 p-1 bg-white" style="width: 280px;">
                        <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input name="email" id="email" type="email" class="form-control border-0 shadow-none" placeholder="email">
                    </div>
                </div>
                
    <div class="mb-2 ms-2">
    <label class="form-label fw-semibold color">Your Password</label>
    <div id="passWrapper" class="input-group border rounded-3 p-1 bg-white" style="width: 280px;"> 
        <span class="input-group-text bg-transparent border-0 text-muted" id="lockIcon">
            <i class="fa-solid fa-lock"></i>
        </span>
        <input name="password" id="loginPass" type="password" class="form-control border-0 shadow-none" placeholder="........">
        <button class="btn bg-transparent border-0 text-muted" type="button" id="togglePass">
            <i class="fa-regular fa-eye" id="eyeIcon"></i>
        </button>
    </div>
</div>
    <small id="errorMsg" class="text-danger mt-1 d-none">Please input your password!</small>
</div>

<div class="ms-3">
<div class="form-check">
  <input class="form-check-input shadow-none" type="checkbox" id="flexCheckChecked">
  <label class="form-check-label ms-1" for="flexCheckChecked">
    I agree to the <span style="color: #4FB3B8; cursor: pointer;">terms & condition</span>
  </label>
</div>
</div>

<button type="submit" class="btn rounded-pill py-2 text-white fw-bold shadow-sm ms-4" style="background-color: #4FB3B8; width: 250px;">
    Sign In
</button>
</form>
    <div class="text-center mt-4">
        <p class="text-muted small">Already have an account? <a href="index.php" class="text-info text-decoration-none fw-semibold">Sign up</a></p>
    </div>
</div>
</div>
    </div>
    </div>
<script src="assets/js/my.js"></script>
</body>
</html>