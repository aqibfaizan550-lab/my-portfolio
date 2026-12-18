<?php 
include 'dbc.php';

$settings_query = mysqli_query($connection, "SELECT * FROM contact_settings WHERE id = 1");
$settings = mysqli_fetch_assoc($settings_query);

$message_sent = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_msg'])) {
    $name = mysqli_real_escape_string($connection, $_POST['name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $phone = mysqli_real_escape_string($connection, $_POST['phone']);
    $message = mysqli_real_escape_string($connection, $_POST['message']);

    $insert_query = "INSERT INTO contact_messages (name, email, phone, message) VALUES ('$name', '$email', '$phone', '$message')";
    
    if (mysqli_query($connection, $insert_query)) {
        $message_sent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kolacht</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <div class="bg-image-1 d-flex flex-column"> 
    
    <div class="container d-flex justify-content-center pt-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-light rounded-pill px-4 w-100 shadow" style="max-width: 1250px;">
            <div class="container-fluid d-flex align-items-center">
                
                <a class="navbar-brand" href="#" style="width: 180px;">
                    <img src="assets/images/Kolatch_logo.avif" alt="logo" width="140">
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav gap-lg-4 fw-1"> 
                        <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link " href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="yacth.php">Yachts</a></li>
                        <li class="nav-item"><a class="nav-link " href="Packages.php">Packages</a></li>
                        <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link active-link" href="contact.php">Contact</a></li>
                    </ul>
                </div>
                
                <div class="d-flex align-items-center gap-3 justify-content-end" style="width: 280px;">
                    <div class="small d-flex text-nowrap">
                        <a href="login.php" class="text-info text-decoration-none">Login</a>
                        <span class="mx-1 text-muted">/</span>
                        <a href="register.php" class="text-info text-decoration-none">Register</a>
                    </div>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm text-nowrap">Contact Us</a>
                </div>

            </div> 
        </nav>
        
    </div>

    <section class="hero text-start align-items-start justify-content-start text-start">
        <div class="container">
            <h3 class="display-3 fw-bold text-white text-center mt-5">Frequently Asked Questions</h3>
            <p class="text-white text-center">Kolacht isn’t just about yachts—it’s about creating unforgettable memories on the Arabian Sea.</p>
    </section>
    

</div>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #0b2b40;">Get in Touch</h2>
            <?php if($message_sent): ?>
                <div class="alert alert-success d-inline-block">Thank you! Your message has been sent.</div>
            <?php endif; ?>
        </div>
        
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/images/<?php echo $settings['image']; ?>" 
                class="img-fluid rounded shadow-sm" 
                alt="Luxury Yacht">
            </div>
            
            <div class="col-lg-6">
                <form action="contact.php" method="POST">
                    <div class="mb-3">
                        <input type="text" name="name" class="form-control bg-light border-0 py-3" placeholder="Full Name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <input type="email" name="email" class="form-control bg-light border-0 py-3" placeholder="Email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <input type="text" name="phone" class="form-control bg-light border-0 py-3" placeholder="Phone" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control bg-light border-0 py-3" rows="5" placeholder="Type Message" required></textarea>
                    </div>
                    <button type="submit" name="submit_msg" class="btn px-5 py-2 rounded-pill text-white" style="background-color: #5899ad; float: right;">Submit Now</button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #0b2b40;">Contact Details</h2>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="rounded overflow-hidden shadow-sm" style="height: 400px;">
                    <iframe 
src="<?php echo $settings['map_link']; ?>" 
width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="d-flex flex-column gap-3">
                    <div class="p-4 bg-light rounded d-flex align-items-center shadow-sm">
                        <div class="icon-box me-3 p-3 rounded" style="background-color: #5899ad;">
                            <i class="fa-regular fa-envelope fs-4 text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Email us</h6>
                            <p class="mb-0 text-muted small"><?php echo $settings['email']; ?></p>
                        </div>
                    </div>
                    <div class="p-4 bg-light rounded d-flex align-items-center shadow-sm">
                        <div class="icon-box me-3 p-3 rounded" style="background-color: #5899ad;">
                            <i class="fa-solid fa-phone fs-4 text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Call Us</h6>
                            <p class="mb-0 text-muted small"><?php echo $settings['phone']; ?></p>
                        </div>
                    </div>
                    <div class="p-4 bg-light rounded d-flex align-items-center shadow-sm">
                        <div class="icon-box me-3 p-3 rounded" style="background-color: #5899ad;">
                            <i class="fa-solid fa-location-dot fs-4 text-white"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Our Location</h6>
                            <p class="mb-0 text-muted small"><?php echo $settings['address']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>