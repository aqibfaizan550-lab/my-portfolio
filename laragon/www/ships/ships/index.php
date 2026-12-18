
<?php
require_once 'dbc.php';

$header_q = mysqli_query($connection, "SELECT * FROM header_content ORDER BY id DESC LIMIT 1");
$header = mysqli_fetch_assoc($header_q);

$booking_q = mysqli_query($connection, "SELECT * FROM booking_content ORDER BY id DESC LIMIT 1");
$booking = mysqli_fetch_assoc($booking_q);

$gallery_res = mysqli_query($connection, "SELECT * FROM gallery ORDER BY id DESC LIMIT 8");
$gallery_images = [];
while($img_row = mysqli_fetch_assoc($gallery_res)) {
    $gallery_images[] = $img_row['image_name'];
}
?>
<?php
$feature_main_res = mysqli_query($connection, "SELECT * FROM feature_main WHERE id = 1");
$f_main = mysqli_fetch_assoc($feature_main_res);

if (!$f_main) {
    $f_main = ['main_title' => '', 'side_image' => 'default.jpg'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kolacht</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="bg-image d-flex flex-column vh-100"> 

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
<li class="nav-item"><a class="nav-link active-link" href="index.php">Home</a></li>
<li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
<li class="nav-item"><a class="nav-link" href="yacth.php">Yachts</a></li>
<li class="nav-item"><a class="nav-link" href="Packages.php">Packages</a></li>
<li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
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

<section class="hero text-start align-items-start justify-content-start text-start" style="margin-top: -5rem;">
<div class="container">

<h1 class="text-white display-3 text-start fw-semibold"> 
    <?php echo nl2br($header['title']); ?>
</h1>

<p class="text-white mt-3">
    <?php echo nl2br($header['paragraph']); ?>
</p>

<a href="#" class="explore-btn ps-4">
<span class="text fw-bold me-2" style="font-size: 1rem;">Explore Yachts</span>
<span class="icon">
<i class="fa-solid fa-arrow-right" style="font-size: 20px;"></i>
</span>
</a>

</div>
</section>

</div>
<div class="container-fluid slider-wrapper py-5">
    <h2 class="display-5 text-center fw-semibold mb-4" style="color: #0a2e45;">Redefining Cruise <br>Experiences in Pakistan</h2>
    
    <div class="container d-flex align-items-center position-relative">
        <div class="tabs-scroll-container flex-grow-1 overflow-hidden">
            <ul class="nav nav-pills flex-nowrap border-0 gap-3" id="cruiseTabs" role="tablist">
                
                <li class="nav-item">
                    <button class="filter-pill active" data-bs-toggle="pill" data-bs-target="#all-content">
                        <div class="icon-wrap"><i class="fas fa-th-large"></i></div>
                        <span>All Yacht</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="filter-pill" data-bs-toggle="pill" data-bs-target="#sunset-content">
                        <div class="icon-wrap"><i class="fas fa-sun"></i></div>
                        <span>Sunset Cruise</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="filter-pill" data-bs-toggle="pill" data-bs-target="#island-content">
                        <div class="icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                        <span>Island Hopping Charter</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="filter-pill" data-bs-toggle="pill" data-bs-target="#full-day-content">
                        <div class="icon-wrap"><i class="fas fa-clock"></i></div>
                        <span>Full-Day Adventure</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="filter-pill" data-bs-toggle="pill" data-bs-target="#half-day-content">
                        <div class="icon-wrap"><i class="fas fa-compass"></i></div>
                        <span>Half-Day Escape</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="filter-pill" data-bs-toggle="pill" data-bs-target="#luxury-content">
                        <div class="icon-wrap"><i class="fas fa-crown"></i></div>
                        <span>Luxury Escape</span>
                    </button>
                </li>

                <li class="nav-item">
                    <button class="filter-pill" data-bs-toggle="pill" data-bs-target="#weekand-content">
                        <div class="icon-wrap"><i class="fas fa-crown"></i></div>
                        <span>weekand Cruise</span>
                    </button>
                </li>
            </ul>
        </div>

        <div class="nav-arrows d-flex ms-3 border-start ps-3 align-items-center gap-2">
            <button class="nav-btn" id="slidePrev"><i class="fas fa-chevron-left"></i></button>
            <button class="nav-btn" id="slideNext"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</div>
<div class="container">
<div class="tab-content mt-4" id="cruiseTabsContent">

    <?php
    // Mapping: Tab ID => Database Category
    $categories_map = [
        'all-content'      => 'all',
        'sunset-content'   => 'sunset',
        'island-content'   => 'island',
        'full-day-content' => 'full-day',
        'half-day-content' => 'half-day',
        'luxury-content'   => 'luxury',
        'weekand-content'  => 'weekend'
    ];

    foreach ($categories_map as $tab_id => $db_cat) {
        $active_class = ($tab_id == 'all-content') ? 'show active' : '';
        ?>
        
        <div class="tab-pane fade <?php echo $active_class; ?>" id="<?php echo $tab_id; ?>">
            <section class="premium-yacht-section container py-2">
                <h1 class="text-center fw-semibold mb-5" style="color: #0a2e45; font-size: 52px;">Our Premium Yacht</h1>
                
                <div class="row g-4">
                    <?php
                    if ($db_cat == 'all') {
                        $sql = "SELECT * FROM yachts ORDER BY id DESC LIMIT 4";
                    } else {
                        $sql = "SELECT * FROM yachts WHERE category = '$db_cat' ORDER BY id DESC";
                    }

                    $res = mysqli_query($connection, $sql);

                    if (mysqli_num_rows($res) > 0) {
                        while ($yacht = mysqli_fetch_assoc($res)) {
                            ?>
                            <div class="col-lg-6">
                                <div class="yacht-card-custom d-flex align-items-center justify-content-between p-4 shadow-sm rounded-4 bg-white">
                                    <div class="card-left">
                                        <h2 class="mb-2 text-uppercase" style="color: #0a2e45; letter-spacing: 1px; font-size: 20px; font-weight: 600 !important;">
                                            <?php echo $yacht['fleet_name']; ?>
                                        </h2>
                                        <p class="text-muted mb-4 text-uppercase small" style="letter-spacing: 0.5px;">
                                            <?php echo $yacht['description']; ?>
                                        </p>
                                        
                                        <a href="<?php echo $yacht['booking_link']; ?>" class="explore-now-wrapper-1 text-decoration-none d-inline-flex align-items-center" style="position: relative;">
    
                                            <span class="explore-now-btn-1">Book now</span>
                                            
                                            <span class="arrow-circle-icon" style="position: relative; left: -5px; font-size: 17px;">
                                                <i class="fa-solid fa-arrow-up" style="transform: rotate(45deg);"></i>
                                            </span>

                                        </a>
                                    </div>
                                     <div class="card-right">
                                        <img src="assets/images/yachts/<?php echo !empty($yacht['image']) ? $yacht['image'] : 'default.jpg'; ?>" 
                                        alt="Yacht" 
                                        class="yacht-img img-fluid rounded-4" 
                                        style="width: 250px; height: 160px; object-fit: cover;">
                                    </div>
                                </div>
                                </div>
                            <?php
                        }
                    } else {
                        echo "<div class='col-12 text-center py-5'><p class='text-muted'>No yachts found in this category.</p></div>";
                    }
                    ?>
                </div>
            </section>
        </div>
        
    <?php } ?>

</div>
</div>

</div>
</div>
<div class="white">


<section class="booking container" style="margin-top: 10rem;">
    <div class="row">
        <div class="col-md-9">
            <h1 class="book color mb-5"><?php echo isset($booking['title']) ? nl2br($booking['title']) : 'Book Your Voyage'; ?></h1>
            
            <div class="row align-items-center"> 
                <div class="col-md-5">
                    <div class="mt-2">
                        <img src="assets/images/<?php echo (!empty($booking['main_image'])) ? $booking['main_image'] : 'default.jpg'; ?>" 
                             class="img-fluid rounded-4 shadow-sm" 
                             alt="Booking Main">
                    </div>
                </div>
                
                <div class="col-md-7 ps-md-4"> 
                    <h5 class="color"><?php echo isset($booking['sub_title']) ? $booking['sub_title'] : ''; ?></h5>
                    <p class="text-muted small"><?php echo isset($booking['description']) ? $booking['description'] : ''; ?></p>
                    <a href="<?php echo isset($booking['booking_link']) ? $booking['booking_link'] : '#'; ?>" class="start-booking-btn">
                        <span style="margin-left: 20px; font-size: 16px;">Start Booking</span>
                        <span class="icon"><i class="fa-solid fa-arrow-up" style="font-size: 17px;"></i></span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <img src="assets/images/<?php echo (!empty($booking['side_image'])) ? $booking['side_image'] : 'default.jpg'; ?>" 
                 class="img-fluid img yacht-img" 
                 style="height: 150px; width: 100%; object-fit: cover;" 
                 alt="Yacht Side View">
        </div>
    </div>
</section>
<section class="steps-section container my-5 py-5">
    <div class="row g-4 align-items-center">
        <?php
        $steps_res = mysqli_query($connection, "SELECT * FROM process_steps LIMIT 3");
        while($step = mysqli_fetch_assoc($steps_res)){ ?>
        <div class="col-md-3">
            <div class="d-flex align-items-start gap-3">
                <div class="step-icon-box">
                    <i class="<?php echo $step['icon_class']; ?>"></i>
                </div>
                <div><h5 class="mb-1"><?php echo nl2br($step['title']); ?></h5></div>
            </div>
            <p class="text-muted small mt-3"><?php echo nl2br($step ['description']); ?></p>
            <a href="#" class="text-decoration-none read-more color">Read More</a>
        </div>
        <?php } ?>
        
        <div class="col-md-3">
            <img src="assets/images/yatchThree.avif" alt="Yacht View" class="img-fluid rounded-4 shadow-sm mb-5">
        </div>
    </div>
</section>



<?php
require_once 'dbc.php';

$feature_main_res = mysqli_query($connection, "SELECT * FROM feature_main WHERE id = 1");
$f_main = mysqli_fetch_assoc($feature_main_res);
?>

<section class="custom-room container my-5">
    <div class="row align-items-center g-4">
        <div class="col-md-5">
            <img src="assets/images/design-of-romance.avif" 
                 alt="Feature Image" 
                 class="img-fluid rounded-4 shadow-sm" 
                 style="width: 100%; height: 550px; object-fit: cover;">
        </div>

        <div class="col-md-7 ps-md-5">
            <h2 class="color display-5 fw-semibold mb-4">
                Designed for Romance, <br>Leisure, and Business
            </h2>

            <div class="feature-pills-wrapper">
                <?php
                // Sirf Pills Dynamic hain
                $f_items = mysqli_query($connection, "SELECT * FROM feature_items ORDER BY id ASC");
                while($item = mysqli_fetch_assoc($f_items)){ ?>
                    <div class="feature-box d-flex justify-content-between align-items-center px-4 py-3 mb-3" 
                         style="background: #f0f7f9; border-radius: 50px; transition: 0.3s;">
                        <h6 class="mb-0 fw-medium" style="color: #0a2e45;">
                            <?php echo $item['feature_text']; ?>
                        </h6>
                        <a href="<?php echo $item['link_url']; ?>" 
                           class="arrow-circle-icon d-flex align-items-center justify-content-center" 
                           style="background: #4a90a4; width: 35px; height: 35px; border-radius: 50%; color: white; text-decoration: none;">
                            <i class="fas fa-arrow-up" style="transform: rotate(45deg); font-size: 14px;"></i>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<section class="gallery-section container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">A Glimpse of Your Luxury Voyage</h2>
            <p class="text-muted">Step aboard virtually and explore the beauty, comfort, and elegance that awaits you.</p>
        </div>
        <a href="gallery.php" class="start-booking-btn" style="width: 233px;">
            <span style="margin-left: 20px; font-size: 16px;">View more images</span>
            <span class="icon"><i class="fa-solid fa-arrow-up" style="font-size: 17px;"></i></span>
        </a>
    </div>

    <div class="row g-3">
        <?php
        require_once 'dbc.php';
        $gallery_query = mysqli_query($connection, "SELECT * FROM gallery ORDER BY id DESC LIMIT 7");
        
        $images = [];
        while($row = mysqli_fetch_assoc($gallery_query)){
            $images[] = $row['image_name'];
        }

        // Agar images kam hain to default show karega
        $img1 = isset($images[0]) ? 'assets/images/gallery/'.$images[0] : 'assets/images/default.jpg';
        $img2 = isset($images[1]) ? 'assets/images/gallery/'.$images[1] : 'assets/images/default.jpg';
        $img3 = isset($images[2]) ? 'assets/images/gallery/'.$images[2] : 'assets/images/default.jpg';
        $img4 = isset($images[3]) ? 'assets/images/gallery/'.$images[3] : 'assets/images/default.jpg';
        $img5 = isset($images[4]) ? 'assets/images/gallery/'.$images[4] : 'assets/images/default.jpg';
        $img6 = isset($images[5]) ? 'assets/images/gallery/'.$images[5] : 'assets/images/default.jpg';
        $img7 = isset($images[6]) ? 'assets/images/gallery/'.$images[6] : 'assets/images/default.jpg';
        ?>

        <div class="col-md-4">
            <img src="<?php echo $img1; ?>" class="img-fluid rounded-4 mb-3" style="height: 300px; width: 100%; object-fit: cover;">
            <div class="row g-3">
                <div class="col-12">
                     <img src="<?php echo $img5; ?>" class="img-fluid rounded-4" style="height: 180px; width: 100%; object-fit: cover;">
                </div>
                <div class="col-12">
                     <img src="<?php echo $img6; ?>" class="img-fluid rounded-4" style="height: 180px; width: 100%; object-fit: cover;">
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <img src="<?php echo $img2; ?>" class="img-fluid rounded-4 mb-3" style="height: 140px; width: 100%; object-fit: cover;">
            <img src="<?php echo $img3; ?>" class="img-fluid rounded-4 mb-3" style="height: 140px; width: 100%; object-fit: cover;">
            <img src="<?php echo $img7; ?>" class="img-fluid rounded-4" style="height: 380px; width: 100%; object-fit: cover;">
        </div>

        <div class="col-md-4">
            <img src="<?php echo $img4; ?>" class="img-fluid rounded-4 mb-3" style="height: 300px; width: 100%; object-fit: cover;">
            <img src="<?php echo $img5; ?>" class="img-fluid rounded-4" style="height: 380px; width: 100%; object-fit: cover;">
        </div>
    </div>
</section>
<?php include 'footer.php';?>