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
                        <li class="nav-item"><a class="nav-link " href="index.html">Home</a></li>
                        <li class="nav-item"><a class="nav-link " href="about.html">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="yacth.html">Yachts</a></li>
                        <li class="nav-item"><a class="nav-link active-link" href="Packages.html">Packages</a></li>
                        <li class="nav-item"><a class="nav-link" href="gallery.html;">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="faq.html">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact.html">Contact</a></li>
                    </ul>
                </div>
                
                <div class="d-flex align-items-center gap-3 justify-content-end" style="width: 280px;">
                    <div class="small d-flex text-nowrap">
                        <a href="login.html" class="text-info text-decoration-none">Login</a>
                        <span class="mx-1 text-muted">/</span>
                        <a href="register.html" class="text-info text-decoration-none">Register</a>
                    </div>
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm text-nowrap">Contact Us</a>
                </div>

            </div> 
        </nav>
    </div>

    <section class="hero text-start align-items-start justify-content-start text-start" style="margin-top: -5rem;">
        <div class="container">
            <h1 class="text-white display-5 text-start fw-bold"> 
                Experience Karachi's First <br>
                Premium Luxury Cruise Booking
            </h1>
            <p class="text-white mt-3">Transform your celebrations and corporate events into unforgettable journeys on the Arabian Sea.</p>
            <a href="#" class="explore-btn"><span class="text">Explore Yachts</span><span class="icon"><i class="fa-solid fa-arrow-right"></i></span></a>
            </div>
    </section>

</div>
<div class="container-fluid slider-wrapper py-5">
    <h2 class="display-5 text-center fw-bold">Redefining Cruise <br>Experiences in Pakistan</h2>
    <div class="container d-flex align-items-center">
        
        <div class="slider-container flex-grow-1" id="scrollContent">
            <div class="filter-wrapper" id="filterBar">
                
                <a href="index.html" class="filter-pill ">
                    <div class="icon-wrap"><i class="fas fa-th-large"></i></div>
                    <span>All Yacht</span>
                </a>

                <a href="sunset.html" class="filter-pill">
                    <div class="icon-wrap"><i class="fas fa-sun"></i></div>
                    <span>Sunset Cruise</span>
                </a>

                <a href="island.tml" class="filter-pill ">
                    <div class="icon-wrap"><i class="fas fa-map-marker-alt"></i></div>
                    <span>Island Hopping Charter</span>
                </a>

                <a href="full.html" class="filter-pill">
                    <div class="icon-wrap"><i class="fas fa-clock"></i></div>
                    <span>Full-Day Adventure</span>
                </a>

                <a href="half.html" class="filter-pill">
                    <div class="icon-wrap"><i class="fas fa-compass"></i></div>
                    <span>Half-Day Escape</span>
                </a>

                <a href="luxury.html" class="filter-pill ">
                    <div class="icon-wrap"><i class="fas fa-crown"></i></div>
                    <span>Luxury Escape</span>
                </a>

                <a href="sell.html" class="filter-pill active">
                    <div class="icon-wrap"><i class="fas fa-anchor"></i></div>
                    <span>Sailing Trip</span>
                </a>
            </div>
        </div>

        <div class="nav-arrows d-flex ms-3 border-start ps-2">
            <button class="nav-btn" id="slidePrev"><i class="fas fa-chevron-left"></i></button>
            <button class="nav-btn" id="slideNext"><i class="fas fa-chevron-right"></i></button>
        </div>
        
    </div>
</div>
<div class="white">

<section class="booking container py-5">
    <div class="row">
        <div class="col-md-9">
            <h1 class="book color mb-5">Booking your dream <br>yacht Made Easy</h1>
            
            <div class="row align-items-center"> 
                <div class="col-md-5">
                    <div class="mt-2">
                        <img src="assets/images/yacht-2.avif" alt="yacht-2" class="img-fluid rounded-4 shadow-sm">
                    </div>
                </div>
                
                <div class="col-md-7 ps-md-4"> 
                    <h5 class="color">Hassle-Free Luxury Delivered Simply</h5>
                    <p class="text-muted small">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    
                    <a href="#" class="btn color rounded-pill px-4 text-white d-inline-flex align-items-center primary-btn">
                        Start Booking
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <img src="assets/images/yacht-1.avif" alt="yacht-1" class="img-fluid img yacth-img " style="height: 150px;">
            
        </div>
    </div>
</section>
<section class="steps-section container my-5 py-5">
    <div class="row g-4 align-items-center">
        
        <div class="col-md-3">
            <div class="d-flex align-items-start gap-3">
                <div class="step-icon-box">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <h5 class="mb-1">Choose Your <br> Package</h5>
                </div>
            </div>
            <p class="text-muted small mt-3">Flexible personal & corporate plans & Flexible Personals.</p>
            <a href="#" class="text-decoration-none read-more color">Read More</a>
        </div>

        <div class="col-md-3">
            <div class="d-flex align-items-start gap-3">
                <div class="step-icon-box">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <h5 class="mb-1">Pick Your Date & <br> Time</h5>
                </div>
            </div>
            <p class="text-muted small mt-3">Live availability with weather & tide info. Live availability.</p>
            <a href="#" class="text-decoration-none read-more color">Read More</a>
        </div>

        <div class="col-md-3">
            <div class="d-flex align-items-start gap-3">
                <div class="step-icon-box">
                    <i class="fas fa-check"></i>
                </div>
                <div>
                    <h5 class="mb-1">Confirm & <br> Sail</h5>
                </div>
            </div>
            <p class="text-muted small mt-3">Secure payments & instant <br> confirmation.</p>
            <a href="#" class="text-decoration-none read-more color">Read More</a>
        </div>

        <div class="col-md-3">
            <img src="assets/images/yatchThree.avif" alt="Yacht View" class="img-fluid rounded-4 shadow-sm mb-5">
        </div>

    </div>
</section>

<section class="custom-room container my-5">
    <div class="row align-items-center g-4"> <div class="col-md-5">
            <img src="assets/images/design-of-romance.avif" alt="design-of-romance" class="img-fluid rounded-4 shadow-sm">
        </div>

        <div class="col-md-7">
            <h2 class="color display-5 fw-semibold mb-4">
                Designed for Romance, <br> Leisure, and Business
            </h2>

            <div class="feature-box rounded-pill">
                <h6 class="mb-0">Luxury Meets Comfort</h6>
                <a href="about.html" class="arrow-circle nav-link">
                    <i class="fas fa-arrow-right" style="color: white;"></i>
                </a>

            </div>
            <div class="feature-box rounded-pill">
                <h6 class="mb-0">Certified & Experienced Crew</h6>
                <a href="about.html" class="arrow-circle nav-link">
                    <i class="fas fa-arrow-right" style="color: white;"></i>
                </a>

            </div>
            <div class="feature-box rounded-pill">
                <h6 class="mb-0">Customizable Packages</h6>
                <a href="about.html" class="arrow-circle nav-link">
                    <i class="fas fa-arrow-right" style="color: white;"></i>
                </a>

            </div>
            <div class="feature-box rounded-pill">
                <h6 class="mb-0">Transparent Pricing</h6>
                <a href="about.html" class="arrow-circle nav-link">
                    <i class="fas fa-arrow-right" style="color: white;"></i>
                </a>

            </div>
            <div class="feature-box rounded-pill">
                <h6 class="mb-0">Seamless Booking Process</h6>
                <a href="about.html" class="arrow-circle nav-link">
                    <i class="fas fa-arrow-right" style="color: white;"></i>
                </a>

            </div>
            </div>
    </div>
</section>
<section class="gallery container mb-5">
    <div class="row align-items-end" style="margin-top: 8rem;">
        <div class="col-md-8">
            <h2 class="color">A Glimpse of Your Luxury Voyage</h2>
            <p class="text-muted">Step aboard virtually and explore the beauty, comfort, and elegance that awaits you.</p>
        </div>
        <div class="col-md-4 text-md-end mb-3">
            <a href="gallery.html" class="view-more-btn">
                <span class="btn-text">View More Images</span>
                <span class="arrow-icon"><i class="fas fa-arrow-right fa-rotate-315"></i></span>
            </a>
        </div>
    </div>

    <div class="row g-3" style="margin-top: 10px;">
        <div class="col-md-5">
            <img src="assets/images/gallery-1.d9d0c86e.jpg" alt="gallery-1" class="img-fluid rounded-4 w-100 shadow-sm" style="height: 300px; object-fit: cover;">
        </div>
        <div class="col-md-2 d-flex flex-column gap-3">
            <img src="assets/images/gallery-2.d10d5b59.jpg" alt="gallery-2" class="img-fluid rounded-4 shadow-sm" style="height: 142px; object-fit: cover;">
            <img src="assets/images/gallery-3.849c5c5e.jpg" alt="gallery-3" class="img-fluid rounded-4 shadow-sm" style="height: 142px; object-fit: cover;">
        </div>
        <div class="col-md-5">
            <img src="assets/images/gallery-3.849c5c5e.jpg" alt="gallery-4" class="img-fluid rounded-4 w-100 shadow-sm" style="height: 300px; object-fit: cover;">
        </div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-2 d-flex flex-column gap-3">
            <img src="assets/images/gallery-6.e3aabe95.jpg" alt="gallery-6" class="img-fluid rounded-4 shadow-sm" style="height: 142px; object-fit: cover;">
            <img src="assets/images/gallery-7.bd5e227c.jpg" alt="gallery-7" class="img-fluid rounded-4 shadow-sm" style="height: 142px; object-fit: cover;">
        </div>
        <div class="col-md-5">
            <img src="assets/images/gallery-8.275981a5.jpg" alt="gallery-8" class="img-fluid rounded-4 w-100 shadow-sm" style="height: 300px; object-fit: cover;">
        </div>
        <div class="col-md-5">
            <img src="assets/images/gallery-5.09a3d593.jpg" alt="gallery-5" class="img-fluid rounded-4 w-100 shadow-sm" style="height: 300px; object-fit: cover;">
        </div>
    </div>
</section>
<section class="cta-footer-section container my-5 pt-5">
    <div class="cta-banner text-center p-5 rounded-4 shadow-lg mb-5">
        <h2 class="text-white display-5 mb-4">Have Questions? Let's <br> Set Sail Together?</h2>
        
        <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
            <button type="button" class="explore-now-wrapper" style="width: 160xp;">
                <span class="explore-now-btn">Explore now</span>
                <span class="arrow-circle-icon">
                    <i class="fa-solid fa-arrow-up"></i>
                </span>
            </button>

            <div class="social-glass-box d-flex gap-3 px-3 rounded-pill">
                <a href="#" class="social-circle-white"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-circle-white"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-circle-white"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
    </div>

    <div class="row py-5 border-top">
        <div class="col-md-3 mb-4">
            <img src="assets/images/kolatch-footer-logo.fffbb755.svg" alt="Kolacht Logo" width="150" class="mb-3">
            <p class="mt-2">Follow Us</p>
            <div class="d-flex gap-2">
                <a href="#" class="social-circle-teal"><i class="fab fa-pinterest-p"></i></a>
                <a href="#" class="social-circle-teal"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-circle-teal"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-circle-teal"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <h5 class="mb-4">Our Links</h5>
            <ul class="list-unstyled footer-links">
                <li><a href="#">Lorem Ipsum</a></li>
                <li><a href="#">Lorem Our Ipsum</a></li>
                <li><a href="#">Our Lorem</a></li>
                <li><a href="#">Lorem djs</a></li>
                <li><a href="#">Lorem Ipsum</a></li>
            </ul>
        </div>

        <div class="col-md-3 mb-4">
            <h5 class="mb-4">Our Links</h5>
            <ul class="list-unstyled footer-links">
                <li><a href="#">Lorem Ipsum</a></li>
                <li><a href="#">Lorem Our Ipsum</a></li>
                <li><a href="#">Our Lorem</a></li>
                <li><a href="#">Lorem djs</a></li>
                <li><a href="#">Lorem Ipsum</a></li>
            </ul>
        </div>

        <div class="col-md-3 mb-4 text-md-start">
            <div class="dropdown">
            <button class="btn btn-primary justify-content-start dropdown-toggle rounded-pill" style="width: 150px; height: 50px; background-color: #4a90a4;" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                English
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                <li><a class="dropdown-item" href="#">hindi</a></li>
                <li><a class="dropdown-item" href="#">urdu</a></li>
                <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
            </div>
        </div>
    </div>

    </section>

<footer class="bg-dark-blue py-3 mt-4">
    <div class="container d-flex justify-content-between align-items-center text-white small">
        <p class="mb-0">Copyright © 2025 Kolacht. All Rights Reserved.</p>
        <div>
            <a href="#" class="text-white text-decoration-none me-3">Terms Of Use</a>
            <a href="#" class="text-white text-decoration-none">Privacy Policy</a>
        </div>
    </div>
</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/my.js"></script>
</body>
</html>