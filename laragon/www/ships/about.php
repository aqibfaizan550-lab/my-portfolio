<?php require_once 'dbc.php';?>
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
                        <li class="nav-item fw-1"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item fw-1"><a class="nav-link active-link" href="about.php">About Us</a></li>
                        <li class="nav-item fw-1"><a class="nav-link" href="yacth.php">Yachts</a></li>
                        <li class="nav-item fw-1"><a class="nav-link" href="Packages.php">Packages</a></li>
                        <li class="nav-item fw-1"><a class="nav-link" href="gallery.php">Gallery</a></li>
                        <li class="nav-item fw-1"><a class="nav-link" href="faq.php">FAQ</a></li>
                        <li class="nav-item fw-1"><a class="nav-link" href="contact.php">Contact</a></li>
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
            <h2 class="display-3 fw-semibold text-white mt-5">Redefining Luxury at Sea in Pakistan</h2>
            <p class="text-white text-center">Kolacht isn’t just about yachts—it’s about creating unforgettable memories on the Arabian Sea.</p>
    </section>
    

</div>
<?php 
require_once 'dbc.php'; 

$about_query = mysqli_query($connection, "SELECT * FROM about_settings LIMIT 1");
$about = mysqli_fetch_assoc($about_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Kolacht</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>


    <section class="hero text-start">
        <div class="container">
            <h2 class="display-3 fw-semibold text-white mt-5">Redefining Luxury at Sea in Pakistan</h2>
            <p class="text-white">Kolacht isn’t just about yachts—it’s about creating unforgettable memories.</p>
        </div>
    </section>

<div class="about container">
    <div class="row">
        <div class="col-md-6">
            <img src="assets/images/about-left-img.5da0e398.png" alt="about-left-img" class="img-fluid">
        </div>
        <div class="col-md-6">
            <div class="about-content">
                <div class="mb-5">
                    <h2 class="section-heading color"><?php echo $about['story_title']; ?></h2>
                    <p class="section-text"><?php echo $about['story_text1']; ?></p>
                    <p class="section-text"><?php echo $about['story_text2']; ?></p>
                </div>

                <div class="mb-5">
                    <h2 class="section-heading color"><?php echo $about['vision_title']; ?></h2>
                    <p class="section-text"><?php echo $about['vision_text']; ?></p>
                </div>

                <div class="mb-4">
                    <h2 class="section-heading color"><?php echo $about['mission_title']; ?></h2>
                    <ul class="mission-list">
                        <li><?php echo $about['mission_point1']; ?></li>
                        <li><?php echo $about['mission_point2']; ?></li>
                        <li><?php echo $about['mission_point3']; ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container text-center py-5">
    <h3 class="color display-4 fw-semibold">Why choose Kolacth?</h3>
    <div class="row align-items-center mt-4">
        <?php 
        $features = [
            ['img' => 'premium-yachts.bfde5b2b.png', 'title' => 'Premium Yachts'],
            ['img' => 'professional-crew.c750b975.png', 'title' => 'Professional Crew'],
            ['img' => 'safety-first.e807095e.png', 'title' => 'Safety First'],
            ['img' => 'tailored-experiences.afa53d5b.png', 'title' => 'Tailored Experiences']
        ];
        foreach($features as $f): ?>
        <div class="col-md-3">
            <img src="assets/images/<?php echo $f['img']; ?>" alt="feature" class="mb-3">
            <h6><?php echo $f['title']; ?></h6>
            <p>Modern, spacious, and equipped <br>with world-class amenities.</p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
