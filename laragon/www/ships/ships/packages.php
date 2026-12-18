<?php 
require_once 'dbc.php'; 

function display_packages($category, $connection) {
    $query = "SELECT * FROM packages WHERE category = '$category' ORDER BY id DESC";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $isPopular = ($row['is_popular'] == 1);
            $cardClass = $isPopular ? 'package-dark shadow-lg' : 'package-light shadow-sm';
            $iconClass = $isPopular ? 'fa-star' : 'fa-check';
            ?>
            <div class="col-md-6">
                <div class="package-card <?php echo $cardClass; ?> position-relative text-start">
                    
                    <?php if ($isPopular): ?>
                        <span class="badge badge-popular position-absolute top-0 end-0 m-3">Popular</span>
                    <?php endif; ?>

                    <h5 class="fw-semibold"><?php echo $row['title']; ?></h5>
                    <p class="<?php echo $isPopular ? 'small' : 'text-muted small'; ?>">
                        <?php echo $row['short_description']; ?>
                    </p>

                    <div class="price my-3">$<?php echo $row['price']; ?></div>

                    <a href="booking.php?id=<?php echo $row['id']; ?>" class="btn btn-custom w-100 mb-4">Book Now</a>

                    <ul class="feature p-0">
                        <?php 
                        $features_list = explode(',', $row['features']);
                        foreach ($features_list as $feature): ?>
                            <li><i class="fa-solid <?php echo $iconClass; ?>"></i> <?php echo trim($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<p class='text-center w-100'>No $category packages available at the moment.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages | Kolacht</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="bg-image-1 d-flex flex-column"> 
    <div class="container d-flex justify-content-center pt-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-light rounded-pill px-4 w-100 shadow" style="max-width: 1250px;">
            <div class="container-fluid d-flex align-items-center">
                <a class="navbar-brand" href="index.php" style="width: 180px;">
                    <img src="assets/images/Kolatch_logo.avif" alt="logo" width="140">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                    <ul class="navbar-nav gap-lg-4 fw-1"> 
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="yacht.php">Yachts</a></li>
                        <li class="nav-item"><a class="nav-link active-link" href="Packages.php">Packages</a></li>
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
                    <a href="contact.php" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm text-nowrap">Contact Us</a>
                </div>
            </div> 
        </nav>
    </div>

    <section class="hero text-start">
        <div class="container">
            <h3 class="display-3 fw-semibold text-white text-center mt-5">Choose Your Luxury Voyage Plan</h3>
            <p class="text-white text-center">Kolacht isn’t just about yachts—it’s about creating unforgettable memories on the Arabian Sea.</p>
        </div>
    </section>
</div>

<div class="container" style="margin-top: 4rem;">
    <div class="text-center">
        <h3 class="display-4 fw-semibold color">Personal Packages</h3>
        <p class="color">For birthdays, anniversaries, family gatherings, or friends’ hangouts.</p>
    </div>
    <div class="package-wrapper mb-5">
        <div class="row g-4 mt-2">
            <?php display_packages('Personal', $connection); ?>
        </div>
    </div>

    <hr class="my-5 opacity-0">

    <div class="text-center mt-5">
        <h3 class="display-4 fw-semibold color">Corporate Packages</h3>
        <p class="color">Professional events and tailored corporate retreats.</p>
    </div>
    <div class="package-wrapper mb-5">
        <div class="row g-4 mt-2">
            <?php display_packages('Corporate', $connection); ?>
        </div>
    </div>
</div>

<?php require_once 'testimonials.php'; ?>
<?php require_once 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>