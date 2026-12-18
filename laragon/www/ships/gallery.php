<?php include 'dbc.php';?>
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
                        <li class="nav-item"><a class="nav-link k" href="Packages.php">Packages</a></li>
                        <li class="nav-item"><a class="nav-link active-link" href="gallery.php;">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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
            <h3 class="display-3 fw-semibold text-white text-center mt-5">Discover Our Luxury Fleet</h3>
            <p class="text-white text-center">Kolacht isn’t just about yachts—it’s about creating unforgettable memories on the Arabian Sea.</p>
    </section>
    

</div>
<section class="gallery-container container py-5">
    <h2 class="color display-4 fw-semibold text-center mt-5">Your Dream Places</h2>
    <p class="subtitle text-center mb-5">Memories captured during our premium yacht voyages.</p>
    
    <div class="row g-4">
        <?php 
        $images_list = [];
        $query = mysqli_query($connection, "SELECT * FROM gallery ORDER BY id DESC");
        
        if($query && mysqli_num_rows($query) > 0) {
            while($r = mysqli_fetch_assoc($query)) {
                $images_list[] = $r;
            }
        }

        if(!empty($images_list)) {
            for ($i = 0; $i < 3; $i++) {
                echo '<div class="col-md-4 d-flex flex-column gap-4">';
                
                foreach ($images_list as $index => $row) {
                    if ($index % 3 == $i) {
                        $image_db = $row['image_name']; 
                        
                        $img_path = "assets/images/gallery/" . $image_db;
                        
                        $classes = ['img-short', 'img-medium', 'img-tall', 'img-tall-extra'];
                        $random_class = $classes[array_rand($classes)];
                        
                        echo '<img src="'.$img_path.'" alt="Yacht Gallery" class="img-fluid rounded-4 '.$random_class.' shadow-sm" onerror="this.src=\'assets/images/placeholder.jpg\'">';
                    }
                }
                echo '</div>';
            }
        } else {
            echo '<div class="col-12 text-center py-5 text-muted">!NO IMAGE FOUND</div>';
        }
        ?>
    </div>
</section>

<?php include 'footer.php';?>