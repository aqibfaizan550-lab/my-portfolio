<?php 
session_start(); 
require_once 'dbc.php'; 
if(isset($_GET['id']) && !empty($_GET['id'])){
    $yacht_id = mysqli_real_escape_string($connection, $_GET['id']);
    $query = "SELECT * FROM yacht_card WHERE id = '$yacht_id'"; 
    $result = mysqli_query($connection, $query);
    $yacht = mysqli_fetch_assoc($result);

} elseif(isset($_SESSION['temp_booking']['yacht_id'])) {
    $yacht_id = $_SESSION['temp_booking']['yacht_id'];
} else {
    die("Error: Yacht ID is missing.");
}

$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if(isset($_POST['booking_submit'])) {
        $_SESSION['temp_booking'] = [
            'yacht_id'  => $yacht_id,
            'checkin'   => $_POST['check_in'],
            'checkout'  => $_POST['check_out'],
            'guests'    => $_POST['guests'],
            'rooms'     => $_POST['rooms'],
            'service'   => $_POST['service'],
            'promo_code'     => $_POST['promo_code'],
            'total'     => $_POST['total'],
            'driver'    => isset($_POST['driver']) ? $_POST['driver'] : 0,
            'gym'       => isset($_POST['gym']) ? $_POST['gym'] : 0,
            'breakfast' => isset($_POST['breakfast']) ? $_POST['breakfast'] : 0
        ];

        echo "success"; 
        exit;
    }

if(isset($_POST['final_submit'])) {
    if(!isset($_SESSION['temp_booking'])) {
        echo "Session expired! Please start again.";
        exit;
    }

    $s = $_SESSION['temp_booking']; 
    
    $name       = mysqli_real_escape_string($connection, $_POST['full_name']);
    $email      = mysqli_real_escape_string($connection, $_POST['email']);
    $phone      = mysqli_real_escape_string($connection, $_POST['phone']);
    $package_id = mysqli_real_escape_string($connection, $_POST['selected_package_id']) ?? 0;
    $chef_id    = mysqli_real_escape_string($connection, $_POST['selected_chef_id']) ?? 0;
    $photo_id   = mysqli_real_escape_string($connection, $_POST['selected_photo_id']);

    $query = "INSERT INTO bookings 
    (yacht_id, package_id, chef_id, photographer_id, check_in, check_out, guests, rooms, service, promo_code, total, driver, gym, breakfast, full_name, email, phone)
    VALUES 
    ('$yacht_id', '$package_id', '$chef_id', '$photo_id', '{$s['checkin']}', '{$s['checkout']}', '{$s['guests']}', '{$s['rooms']}', '{$s['service']}', '{$s['promo_code']}', '{$s['total']}', '{$s['driver']}', '{$s['gym']}', '{$s['breakfast']}', '$name', '$email', '$phone')";

    if(mysqli_query($connection, $query)) {
        unset($_SESSION['temp_booking']); 
        echo "success";
    } else {
        echo "error: " . mysqli_error($connection);
    }
    exit;
}
    // --- REQUEST SUBMIT (Alag Table ke liye) ---
    if(isset($_POST['request_submit'])) {
        $name = mysqli_real_escape_string($connection, $_POST['req_full_name']);
        $email = mysqli_real_escape_string($connection, $_POST['req_email']);
        $phone = mysqli_real_escape_string($connection, $_POST['req_phone']);
        $message = mysqli_real_escape_string($connection, $_POST['req_message']);

        $query = "INSERT INTO booking_requests (full_name, email, phone, message) 
                  VALUES ('$name', '$email', '$phone', '$message')";

        if(mysqli_query($connection, $query)) {
            echo "success";
        } else {
            echo "error";
        }
        exit; 
    }
}

// Packages Display Function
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
                <div class="package-card <?php echo $cardClass; ?> position-relative text-start" 
                     onclick="selectItem('package', '<?php echo $row['id']; ?>', this)">
                    
                    <?php if ($isPopular): ?>
                        <span class="badge badge-popular position-absolute top-0 end-0 m-3">Popular</span>
                    <?php endif; ?>

                    <h5 class="fw-semibold"><?php echo $row['title']; ?></h5>
                    <p class="<?php echo $isPopular ? 'small' : 'text-muted small'; ?>">
                        <?php echo $row['short_description']; ?>
                    </p>

                    <div class="price my-3">$<?php echo $row['price']; ?></div>
                    <button type="button" class="btn btn-custom w-100 mb-4">Select Package</button>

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
<?php
    $id = $_GET['id'];
    $booking = mysqli_query($connection, "SELECT * FROM bookings WHERE id='$id'")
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

<div class="bg-image-2 d-flex flex-column"> 
    
    <div class="container d-flex justify-content-center pt-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-light rounded-pill px-4 w-100 shadow" style="max-width: 1250px;">
            <div class="container d-flex align-items-center">
                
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
                    <div class="small d-flex text-nowrap ">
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
            <h2 class="display-3 fw-semibold text-white mt-5 text-center">Yacht</h2>
    </section>
</div>
<section class="main-content">
<div class="stepses" style="margin-left: -10rem;">
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between stepper pb-4">
    <div class="step active nav-link" onclick="showStep(1, this)" style="cursor: pointer;">
        <div class="circle">1</div>
        <div class="step-text">
            <strong>Selected Yacht</strong>
            <span>Ocean Majesty</span>
        </div>
    </div>
    <div class="step-line"></div>

    <div class="step nav-link" onclick="showStep(2, this)" style="cursor: pointer;">
        <div class="circle">2</div>
        <div class="step-text">
            <strong>Select Event</strong>
            <span>Choose Event</span>
        </div>
    </div>
    <div class="step-line"></div>

    <div class="step nav-link" onclick="showStep(3, this)" style="cursor: pointer;">
        <div class="circle">3</div>
        <div class="step-text">
            <strong>Select Chef</strong>
            <span>Choose Chef</span>
        </div>
    </div>
    <div class="step-line"></div>

    <div class="step nav-link" onclick="showStep(4, this)" style="cursor: pointer;">
        <div class="circle">4</div>
        <div class="step-text">
            <strong>Photographer</strong>
            <span>Choose Photographer</span>
        </div>
    </div>
    <div class="step-line"></div>

    <div class="step nav-link" onclick="showStep(5, this)" style="cursor: pointer;">
        <div class="circle">5</div>
        <div class="step-text">
            <strong>Payment Info</strong>
            <span>Enter details</span>
        </div>
    </div>
</div>

<div class="all-steps-container mt-4">
    <div id="step-content-1" class="step-content">
    <a href="yacth.php" class="btn btn-go-back mt-5"><i class="fa-solid fa-chevron-left"></i>Go Back</a>
    <div class="mt-3">
      <div class="row">
        <div class="col-md-7">
          <div class="gallery-container">
            <div class="row">
                <div class="col-12 hero-wrapper">
                   <img src="assets/images/<?php echo $yacht['image']; ?>" class="gallery-img hero-img" alt="yachts">
                </div>
            </div>

            <div class="row g-3"> 
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-2.d10d5b59.jpg" class="gallery-img thumb-img" alt="Yacht 1">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-3.849c5c5e.jpg" class="gallery-img thumb-img" alt="Yacht 2">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-4.8f688fb4.jpg" class="gallery-img thumb-img" alt="Yacht 3">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-5.09a3d593.jpg" class="gallery-img thumb-img" alt="Yacht 4">
              </div>
            </div>

            <div class="row g-3"> 
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-2.d10d5b59.jpg" class="gallery-img thumb-img" alt="Yacht 1">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-3.849c5c5e.jpg" class="gallery-img thumb-img" alt="Yacht 2">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-4.8f688fb4.jpg" class="gallery-img thumb-img" alt="Yacht 3">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-5.09a3d593.jpg" class="gallery-img thumb-img" alt="Yacht 4">
              </div>
            </div>

            <div class="row g-3"> 
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-2.d10d5b59.jpg" class="gallery-img thumb-img" alt="Yacht 1">
              </div>
              <div class="col-6 col-md-3 thumb-wrapper">
                <img src="assets/images/gallery-3.849c5c5e.jpg" class="gallery-img thumb-img" alt="Yacht 2">
              </div>
    <div class="mt-2">
    <h3 class="section-title fw-1">Overview</h3>
    <p class="overview-text mb-5">
        Our VIP Room offers a stunning view of the white sand beach. This room is designed and decorated with modern style and equipped with the most luxurious facilities. Little luxuries include free Wi-Fi, deluxe bath amenities and a 4K technology flat-screen television with cable channels.
    </p>

    <div class="row mb-5">
        <div class="col-md-4 col-6 amenity-item"><img src="assets/images/guest.1e507889.svg" alt="guest"> 222 Guest</div>
        <div class="col-md-4 col-6 amenity-item"><img src="assets/images/tv-monitor.6975573f.svg" alt="guest"> Big TV</div>
        <div class="col-md-4 col-6 amenity-item"><img src="assets/images/wifi-signal.1a84b944.svg" alt="guest">Wifi</div>
        <div class="col-md-4 col-6 amenity-item"><img src="assets/images/door-key.66527360.svg" alt="guest"> Door Key</div>
        <div class="col-md-4 col-6 amenity-item"><img src="assets/images/coffe-maker.3a83b094.svg" alt="guest">Coffee Maker</div>
        <div class="col-md-4 col-6 amenity-item"><img src="assets/images/tissue-box.fb62425a.svg" alt="guest">Tissue Box</div>
    </div>

    <h3 class="section-title">Free Amenities</h3>
    <div class="row mb-5">
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/guest.1e507889.svg" alt="guest">222 Guest</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/child-pool.5af9c339.svg" alt="guest"> Child Pool</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/sqm.28dbf965 (1).svg" alt="guest"> 48 sqm</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/doller.827ccf93.svg" alt="guest">$100</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/bed.53b9458e.svg" alt="guest"> 222 Beds</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/bath.b561c871.svg" alt="guest"> 100 Baths</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/hairdryer.042339f7.svg" alt="guest"> Hairdryer</div>
        <div class="col-md-3 col-6 amenity-item"><img src="assets/images/parking.cc2fc733.svg" alt="guest">Free Parking</div>
    </div>
    </div>
    </div>
<div class="mb-5">
    <h3 class="section-title">Price</h3>
    <div class="table-responsive mb-4">
        <table class="price-table">
            <thead>
                <tr>
                    <th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>$100</td><td>$100</td><td>$100</td><td>$100</td><td>$100</td><td>$100</td><td>$100</td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3 class="section-title">Global Discount</h3>
    <div class="table-responsive mb-4">
        <table class="price-table text-start">
            <thead class="text-start">
                <tr>
                    <th class="text-start">Min - Max (Days)</th>
                    <th class="text-end">Price/Day</th>
                </tr>
            </thead>
            <tbody>
                <tr><td class="text-start">3 - 5</td><td class="text-end">$90</td></tr>
                <tr><td class="text-start">6 - 8</td><td class="text-end">$80</td></tr>
            </tbody>
        </table>
    </div>

    <h3 class="section-title">Special Time</h3>
    <div class="table-responsive">
        <table class="price-table">
            <thead>
                <tr>
                    <th>Start Date</th><th>End Date</th><th>Price/Day</th><th>Special Discount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>01-08-2022 02:45 PM</td>
                    <td>01-08-2022 02:45 PM</td>
                    <td>$75</td>
                    <td><a href="#" class="discount-badge">View Discount</a></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
              </div>
            </div>
        <div class="col-md-5">
  <div class="container mt-5">
    <div class="booking-card mx-auto">
      <!-- Tabs Nav -->
      <div class="custom-tab-wrapper">
  <ul class="nav nav-pills" id="bookingTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="booking-tab" data-bs-toggle="tab" data-bs-target="#booking" type="button" role="tab">
        BOOKING
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="request-tab" data-bs-toggle="tab" data-bs-target="#request" type="button" role="tab">
        REQUEST BOOKING
      </button>
    </li>
  </ul>
</div>
      <!-- Tabs Content -->
      <div class="tab-content p-4" id="bookingTabsContent">
        <!-- Booking Tab -->
        <div class="tab-pane fade show active" id="booking">

<form method="POST" id="bookingForm">
    <input type="hidden" name="booking_submit" value="1">
    <div class="row g-3">
  <div class="col-6">
    <label class="form-label required-dot">Check-in</label>
    <input type="date" name="check_in" class="form-control" placeholder="Select date">
  </div>

  <div class="col-6">
    <label class="form-label required-dot">Check-out</label>
    <input type="date" name="check_out" class="form-control" placeholder="Select date">
  </div>

  <div class="col-6">
    <label class="form-label required-dot">Guests</label>
    <input type="number" name="guests" class="form-control" value="1">
  </div>

  <div class="col-6">
    <label class="form-label required-dot">Rooms</label>
    <input type="number" name="rooms" class="form-control" value="1">
  </div>

  <div class="col-6">
    <label class="form-label">Services</label>
    <select name="service" class="form-select">
      <option>Photography</option>
    </select>
  </div>

  <div class="col-6">
    <label class="form-label">Promo code</label>
    <input type="text" name="promo_code" class="form-control" placeholder="e.g. Gulf2435">
  </div>
</div>

<!-- Extra Services -->
<div class="mt-4">
  <label class="form-label">Extra Services</label>

  <div class="extra-service-item">
  <div class="form-check">
    <input class="form-check-input extra-service-check" type="checkbox" name="driver" id="driver" value="10">
    <label class="form-check-label text-muted" for="driver">Driver</label>
  </div>
  <span>$10/Day</span>
</div>

<div class="extra-service-item">
  <div class="form-check">
    <input class="form-check-input extra-service-check" type="checkbox" name="gym" id="gym" value="10">
    <label class="form-check-label text-muted" for="gym">Gym & Spa</label>
  </div>
  <span>$10/Total</span>
</div>

<div class="extra-service-item">
  <div class="form-check">
    <input class="form-check-input extra-service-check" type="checkbox" name="breakfast" id="breakfast" value="10">
    <label class="form-check-label text-muted" for="breakfast">Breakfast</label>
  </div>
  <span>$10/Day</span>
</div>
  
</div>
<div class="mt-4">
    <label class="form-label d-block mb-2" style="font-size: 0.75rem;">Discounts Option 10%</label>
    <div class="btn-group btn-group-toggle w-100" role="group">
        <button type="button" class="btn btn-one-time" style="width: 150px;">One Time</button>
        <button type="button" class="btn btn-multi w-75">Multi Trips with Discounts</button>
    </div>
</div>

<div class="booking-footer mt-3">
    <button type="submit" name="booking_submit" class="btn btn-book-now">Book Now</button>
    <div>
        <span class="total-text">Total: </span>
        <span id="total" class="total-price">$<?= $yacht['price']; ?></span>
        
        <input type="hidden" name="total" id="hidden_total_input" value="<?= $yacht['price']; ?>">
        
        <input type="hidden" id="price_input" value="<?= $yacht['price'] ?? 0 ?>" data-base="<?= $yacht['price'] ?? 0 ?>">
    </div>
</div>

</form> </div>
        <!-- Request Booking Tab -->
        <div class="tab-pane fade" id="request">
    <form method="POST" id="requestform">
        <div class="request-form-container">
            <div class="mb-4">
                <input type="text" name="full_name" class="form-control form-control-lg" placeholder="Full Name" required>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6">
                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" required>
                </div>
                <div class="col-6">
                <input type="text" name="phone" class="form-control form-control-lg" placeholder="Phone Number" required>
                </div>
            </div>

            <div class="mb-4">
                <textarea name="req_message" class="form-control-1 message-area" placeholder="Type Message"></textarea>
            </div>

            <div class="text-center mt-2">
                <button type="submit" name="request_submit" class="btn-submit-teal">Submit Request</button>
            </div>
        </div>
    </form>
</div>
      </div>
    </div>
  </div>
</div>
      </div>
    </div>
</div>

    </div>

    <div id="step-content-2" class="step-content" style="display:none;">
<section class="premium-yacht-section container py-5">
    <h2 class="text-center fw-bold mb-5" style="color: #0a2e45;">Our Premium Yacht</h2>
    <?php 
    require_once 'dbc.php';
    $query = mysqli_query($connection, "SELECT * FROM yachts order by id DESC LIMIT 4");
?>

<div class="container">
    <div class="row g-4"> 
        
        <?php while($row = mysqli_fetch_array($query)){ ?>
            
            <div class="col-lg-6 col-md-12">
                <div class="yacht-card-custom d-flex align-items-center justify-content-between p-4 shadow-sm rounded-4 bg-white"  onclick="selectItem('yacht', '<?php echo $row['id']; ?>', this)">
                    <input type="hidden" id="selected_yacht_id" name="selected_yacht_id">
                    <div class="card-left">
                        <h4 class="mb-2 fw-1" style="color: #0a2e45;"><?php echo $row['fleet_name'];?></h4>
                        <p class="text-muted mb-4 fw-1"><?php echo $row['description'];?></p>
                        <a href="<?php echo $row['booking_link']; ?>" class="explore-now-wrapper-1 text-decoration-none d-inline-flex align-items-center" style="position: relative;">
                            <span class="explore-now-btn-1">Book now</span>
                            <span class="arrow-circle-icon" style="position: relative; left: -5px; font-size: 17px;">
                                <i class="fa-solid fa-arrow-up" style="transform: rotate(45deg);"></i>
                            </span>
                        </a>
                    </div>
                    <div class="card-right">
                        <img src="assets/images/yachts/<?php echo !empty($row['image']) ? $row['image'] : 'default.jpg'; ?>" 
                             alt="Yacht" 
                             class="yacht-img img-fluid rounded-4" 
                             style="width: 250px; height: 160px; object-fit: cover;">                    
                    </div>
                </div>
                
    
    
    
            </div> <?php } ?> </div> </div>
</section>
    

<div class="container my-5">
    <div class="package-section mb-5 pb-5"> 
        
        
        <div class="package-wrapper">
            <div class="text-center mb-4">
            <h3 class="display-4 fw-semibold color">Personal Packages</h3>
            <p class="color">For birthdays, anniversaries, family gatherings, or friends’ hangouts.</p>
        </div>
            <div class="row g-4">
                <?php display_packages('Personal', $connection); ?>
            </div>
        </div>
    </div>

    <hr class="my-5" style="border: 0; border-top: 1px solid #eee; opacity: 0.5;">

    

        <div class="package-wrapper">
            <div class="package-section mt-5 pt-5">
        <div class="text-center mb-4">
            <h3 class="display-4 fw-semibold color">Corporate Packages</h3>
            <p class="color">Professional events and tailored corporate retreats.</p>
        </div>
            <div class="row g-4">
                <?php display_packages('Corporate', $connection); ?>
            </div>
        </div>
    </div>
</div>
                        </div>
    <div id="step-content-3" class="step-content" style="display:none;">
       <section class="premium-yacht-section container py-5">
    <h2 class="text-center fw-bold mb-5" style="color: #0a2e45;">choose chef onboard</h2>
    
    <div class="container">
    <div class="row g-4">
        <?php
        $get_chefs = mysqli_query($connection, "SELECT * FROM chefs ORDER BY id DESC");
        
        if(mysqli_num_rows($get_chefs) > 0) {
            while($chef = mysqli_fetch_assoc($get_chefs)) {
        ?>  
            <div class="col-lg-6">
<div class="yacht-card-custom d-flex align-items-center justify-content-between p-4 shadow-sm rounded-4 bg-white" onclick="selectItem('chef', '<?php echo $chef['id']; ?>', this)" style="cursor: pointer;">                   
                
                <div class="card-left">
                        <h4 class="mb-2 fw-1" style="color: #0a2e45;">
                            <?php echo $chef['chef_name']; ?>
                        </h4>
                        <p class="text-muted mb-4 fw-1">
                            <?php echo $chef['chef_description']; ?>
                        </p>
                        <button type="button" 
                                class="explore-now-wrapper-1" 
                                onclick="saveSelection('chef', '<?= $chef['id']; ?>', this)">
                            <span class="explore-now-btn-1">choose now</span>
                            <span class="arrow-circle-icon"><i class="fa-solid fa-arrow-up"></i></span>
                        </button>
                    </div>
                    <div class="card-right">
                        <img src="assets/images/chefs/<?php echo $chef['chef_image']; ?>" 
                             alt="<?php echo $chef['chef_name']; ?>" 
                             class="yacht-img" 
                             style="width: 150px; height: 150px; object-fit: cover; border-radius: 15px;">
                    </div>
                </div>
            </div>
            <?php 
            } 
        } else {
            echo "<div class='col-12 text-center'><p>No chefs found in database.</p></div>";
        }
        ?>
    </div>
</div>
</section>
    </div>

    <div id="step-content-4" class="step-content" style="display:none;">
<section class="premium-yacht-section container py-5">
    <h2 class="text-center fw-bold mb-5" style="color: #0a2e45;">choose photographer onboard</h2>
    
    <div class="container">
    <div class="row g-4">
        <?php
        $get_photos = mysqli_query($connection, "SELECT * FROM photographers ORDER BY id DESC");
        while($photo = mysqli_fetch_assoc($get_photos)){
        ?>
        <div class="col-lg-6">
        <div class="yacht-card-custom d-flex align-items-center justify-content-between p-4 shadow-sm rounded-4 bg-white" onclick="selectItem('photo', '<?php echo $photo['id']; ?>', this)" style="cursor: pointer;">
               <div class="card-left">
                    <h4 class="mb-2 fw-1" style="color: #0a2e45;"><?php echo $photo['p_name']; ?></h4>
                    <p class="text-muted mb-4 fw-1"><?php echo $photo['p_desc']; ?></p>
                    <button type="button" class="explore-now-wrapper-1" style="width: 170px">
                        <span class="explore-now-btn-1">choose now</span>
                        <span class="arrow-circle-icon">
                            <i class="fa-solid fa-arrow-up"></i>
                        </span>
                    </button>
                </div>
                <div class="card-right">
                    <img src="assets/images/photos/<?php echo $photo['p_image']; ?>" alt="Photographer" class="yacht-img" style="width:150px; height:150px; object-fit:cover; border-radius:15px;">
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
</section>
</div>

<div id="step-content-5" class="step-content" style="display:none;"> 
    <div class="info text-center mt-4">
    <img src="assets/images/information.png" alt="information" width="70" height="60" class="mb-2">
    <h2 class="color">Your Information</h2>
    <p class="color">Please provide your details to complete the booking.</p>
    </div>
    <div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <div class="card p-4 border-0 rounded-4">
        <div id="form-section">
        <form id="finalBookingForm" method="POST">
            <input type="hidden" name="selected_yacht_id" id="selected_yacht_id" value="0">
            <input type="hidden" name="selected_package_id" id="selected_package_id" value="0">
            <input type="hidden" name="selected_photo_id" id="selected_photo_id" value="0">
            <input type="hidden" name="selected_chef_id" id="selected_chef_id" value="0">
            
                
          <!-- Full Name -->
          <div class="mb-3">
            <input type="text" name="full_name" id="full_name" class="form-control form-control-lg" placeholder="Full Name">
          </div>

          <!-- Email & Phone -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <input type="email" name="email" id="email" class="form-control form-control-lg" placeholder="Email Address">
            </div>
            <div class="col-md-6 mb-3">
              <input type="text" id="phone" name="phone" class="form-control form-control-lg" placeholder="Phone Number">
            </div>
          </div>

          <!-- CNIC & Date -->
          <div class="row">
            <div class="col-md-6 mb-3">
              <input type="text" name="cnic" id="cnic" class="form-control form-control-lg" placeholder="CNIC Number">
            </div>
            <div class="col-md-6 mb-3">
              <input type="date" id="date" name="date" class="form-control form-control-lg">
            </div>
          </div>

          <!-- Guests -->
          <div class="mb-3">
            <input type="number" id="guest" name="guest"  class="form-control form-control-lg" placeholder="Expected Number of Guests">
          </div>

          <!-- Message -->
          <div class="mb-3">
            <textarea class="form-control form-control-lg" id="message" name="message" rows="4" placeholder="Type Message"></textarea>
          </div>

          <!-- Checkbox -->
          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="agree">
            <label class="form-check-label small" for="agree">
              I agree to the Terms & Conditions and Privacy Policy. 
              I understand that KOLACHT is not meant for collecting personally identifiable information (PII) or securing sensitive data.
            </label>
          </div>

          <!-- Button -->
          <div class="text-center">
            <button type="submit" class="btn btn-info px-4 py-2 rounded-pill text-white" style="background-color: #4a90a4;">
              Continue
            </button>
          </div>

        </form>
        </div>
      </div>

    </div>
  </div>
    </div>
    <div class="row">
    <div class="col-md-8">
        <div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h3 class="section-title">Select Food</h3>

        <div class="input-group w-50">
            <input type="text" class="form-control search-box" placeholder="Search dishes">
            <span class="input-group-text bg-white border-start-0">
                <i class="fa fa-search text-muted"></i>
            </span>
        </div>
    </div>
<div id="food-section" style="display: none;">
<div class="category-wrapper mt-1">
    <div class="category-scroll">
        <div class="cat-item active" data-filter="all">
            <div class="icon-circle"><i class="fas fa-th-large"></i></div>
            <span class="cat-text">All Menu</span>
        </div>

        <div class="cat-item" data-filter="Veg">
            <div class="icon-circle"><i class="fas fa-leaf"></i></div>
            <span class="cat-text">Veg</span>
        </div>

        <div class="cat-item" data-filter="Non-Veg">
            <div class="icon-circle"><i class="fas fa-drumstick-bite"></i></div>
            <span class="cat-text">Non-Veg</span>
        </div>

        <div class="cat-item" data-filter="Fast Food">
            <div class="icon-circle"><i class="fas fa-hamburger"></i></div>
            <span class="cat-text">Fast Food</span>
        </div>

        <div class="cat-item" data-filter="Bar B Q">
            <div class="icon-circle"><i class="fas fa-fire"></i></div>
            <span class="cat-text">Bar B Q</span>
        </div>

        <div class="cat-item" data-filter="Desserts">
            <div class="icon-circle"><i class="fas fa-ice-cream"></i></div>
            <span class="cat-text">Desserts</span>
        </div>
    </div>
</div>

<div class="row g-4" id="food-container">
    <?php 
    $get = mysqli_query($connection, "SELECT * FROM food_menu");
    while($view = mysqli_fetch_array($get)){
    ?>
<div class="col-md-4 food-item-card" data-category="<?php echo $view['item_category'];?>">
    <div class="card food-card">
        <img src="assets/images/food/<?php echo $view['item_image'];?>" class="card-img-top food-img">
        <div class="card-body">
            <div class="food-title"><?php echo $view['item_name'];?></div>
            <div class="food-category mb-2 text-muted"><?php echo $view['item_category'];?></div>
            <div class="d-flex justify-content-between align-items-center">
                <div class="food-price">$<span class="price-val"><?php echo $view['item_price'];?></span></div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-danger remove-food-btn" 
                            data-name="<?php echo $view['item_name'];?>">
                        <i class="fa fa-minus"></i>
                    </button>
                    
                    <input type="number" class="form-control qty-input p-1 text-center" value="1" min="1" style="width: 45px; border:none;">
                    
                    <button class="btn btn-sm btn-info add-food-btn" 
                            data-name="<?php echo $view['item_name'];?>" 
                            data-price="<?php echo $view['item_price'];?>">
                        <i class="fa fa-plus text-white"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>    
<?php }?>
</div>
                        </div>
                        </div>
                        </div>
    <div class="col-md-4" id="rightColumn">
       <div class="main-card">
    <div class="card-header-custom">
        <div>
            <h4 class="order-no">Order No #05</h4>
            <span class="order-sub">Order #NOB25</span>
        </div>
        <div class="header-icons">
            <span class="icon-btn"><i class="bi bi-pencil"></i></span>
            <span class="icon-btn"><i class="bi bi-printer"></i></span>
        </div>
    </div>

   <div class="section-container">
    <div class="section-title-row">
        <h5 class="section-main-title">Ordered Items</h5>
        <span class="section-count" id="item-count">0</span>
    </div>

    <div id="order-items-list">
        <p class="text-muted small text-center py-3">No items added yet</p>
    </div>
    
    <div class="category-heading">Selected Events</div>
        <div class="item-row">
            
            <span class="item-name"><?php echo $yacht['title'];?></span>
            <span class="item-price">$<?php echo $yacht['price'];?></span>
    </div>
    </div>
    <div class="payment-card shadow-sm border rounded p-4" style="max-width: 450px; background: #fff; font-family: sans-serif; margin-top: 15px;">
    <h5 class="mb-4 fw-semibold" style="color: #033044; font-size: 20px; ">Payment Method</h5>

    <div class="payment-tabs d-flex gap-2 p-1 mb-4" style="background: #e6e6e6; border-radius: 10px; border: 1px solid #eee;">
        <button class="pay-tab active" onclick="switchTab(event, 'cash-content')">
            <div class="tab-inner">
                <i class="fa-solid fa-money-bill-1"></i>
                <span>Cash</span>
            </div>
        </button>
        <button class="pay-tab" onclick="switchTab(event, 'card-content')">
            <div class="tab-inner">
                <i class="fa-regular fa-credit-card"></i>
                <span>Card</span>
            </div>
        </button>
        <button class="pay-tab" onclick="switchTab(event, 'scan-content')">
            <div class="tab-inner">
                <i class="fa-solid fa-expand"></i>
                <span>Scan</span>
            </div>
        </button>
    </div>
    

    <div class="tab-contents">
        <div id="cash-content" class="tab-pane active"></div>
        <div id="card-content" class="tab-pane"></div>
        <div id="scan-content" class="tab-pane"></div>
    </div>

    <hr style="opacity: 0.1; margin: 25px 0;">

<button type="button" id="placeOrderBtn" class="btn-place-order">
    Place Order <span class="ms-1">$00.00</span>
    </button>
</div>


</div>
<div id="payment-section" style="display:none;">
<div class="payment-card shadow-sm border rounded-4 p-4 bg-white" style="margin-top: 15px;">
        <h2 class="form-heading mb-4" style="font-size: 1.25rem; font-weight: 600; color: #033044;">Payment details</h2>
        
        <div class="field-group mb-3">
            <label class="form-label small text-muted mb-1">Address line</label>
            <input type="text" name="address_line" class="form-control custom-input" placeholder="P.O. Box 1223">
        </div>

        <div class="field-group mb-3">
            <label class="form-label small text-muted mb-1">City</label>
            <input type="text" name="city" class="form-control custom-input" placeholder="Arusha">
        </div>

        <div class="row g-2 mb-4">
            <div class="col-7">
                <label class="form-label small text-muted mb-1">State</label>
                <input type="text" name="state" class="form-control custom-input" placeholder="Arusha, Tanzania">
            </div>
            <div class="col-5">
                <label class="form-label small text-muted mb-1">Postal code</label>
    <nput type="text" name="postal_code" class="form-control custom-input" placeholder="9090">
            </div>
        </div>

        <hr class="my-4 opacity-10">

        <h2 class="form-heading mb-4" style="font-size: 1.25rem; font-weight: 600; color: #033044;">Card details</h2>

        <div class="field-group mb-3">
            <label class="form-label small text-muted mb-1">Cardholder's name</label>
            <input type="text" class="form-control custom-input" placeholder="Seen on your card">
        </div>

        <div class="field-group mb-3">
            <label class="form-label small text-muted mb-1">Card number</label>
            <input type="text" class="form-control custom-input" placeholder="Seen on your card">
        </div>

        <div class="row g-2 mb-4">
            <div class="col-6">
                <label class="form-label small text-muted mb-1">Expiry</label>
                <input type="text" class="form-control custom-input" placeholder="02/27">
            </div>
            <div class="col-6">
                <label class="form-label small text-muted mb-1">CVC</label>
                <input type="text" class="form-control custom-input" placeholder="654">
            </div>
        </div>

        <button type="submit" class="btn w-100 py-2 rounded-pill text-white fw-semibold shadow-sm" style="background-color: #5193a2; border: none;"  id="confirmPaymentBtn">
            Confirm Payment
        </button>
    </div>

    </div>
    </div>
    
</div>
</div>

<div id="confirmation-section" style="display:none;">
<div class="confirmation-card">
    <div class="text-center">
    <!-- Success Icon -->
    <img src="assets/images/confirm.png" alt="confirm" class="img-fluid">
    </div>
    <br>
    <!-- Title -->
    <h2 class="title fw-semibold">Booking Confirmed!</h2>
    <p class="subtitle mt-5">Your luxury cruise experience is all set</p>

    <div class="section-divider"></div>

    <!-- Booking Reference -->
    <div class="info-row">
        <small class="text-muted">Booking Reference</small>
        <h5 class="mb-0">123456</h5>
    </div>

    <!-- Yacht Info -->
    <div class="info-row d-flex">
        <div class="ico mt-3" style="font-size: 23px;">
            <i class="fa-regular fa-calendar text-primary mt-1"></i>
        </div>
        <div>
            <span class="text-muted">Yacht & Schedule</span><br>
            <strong style="font-weight: 400 ;"><?php echo $yacht['title'];?></strong><br>
            <small class="text-muted"><?php echo $yacht['created_at'];?></small>
        </div>
    </div>

    <!-- Confirmation Sent -->
    <div class="info-row d-flex">
        <div class="ico mt-3" style="font-size: 23px;">
            <i class="fa-regular fa-envelope text-warning mt-1"></i>
        </div>
        <div>
            <span class="text-muted">Confirmation Sent</span><br>
            <strong style="font-weight: 400 ;">Check your email for booking details.</strong><br>
            <small class="text-muted">You'll receive a reminder 48 hours before.</small>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Buttons -->
    <div class="d-grid gap-2">
        <button class="btn btn-primary-custom">
            <i class="fa-solid fa-download me-2"></i>Download E-Ticket
        </button>

        <button class="btn btn-outline-custom">
            <i class="fa-brands fa-whatsapp me-2"></i>Share via WhatsApp
        </button>
    </div>

    <div class="section-divider"></div>

    <!-- Invite Guests -->
    <div>
        <h6><i class="fa-regular fa-user me-2"></i>Invite Your Guests</h6>
        <p class="text-muted small">
            Share the booking link with your guests. They can self-register and receive their e-tickets.
        </p>

        <div class="invite-box d-flex justify-content-between align-items-center">
            <input type="text" class="form-control me-2" value="https://kloacht.com/booking/123456">
            <button class="btn btn-sm btn-outline-secondary-custom">Copy</button>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Help -->
    <p class="text-center text-muted small">Need help? Contact us on WhatsApp, email, or phone</p>

    <div class="d-flex justify-content-center gap-2 help-buttons mb-3">
        <button class="btn btn-outline-secondary btn-sm">WhatsApp</button>
        <button class="btn btn-outline-secondary btn-sm">Email</button>
        <button class="btn btn-outline-secondary btn-sm">Call Us</button>
    </div>

    <!-- Back Home -->
    <div class="d-grid">
        <button class="btn back-home">Back to Home</button>
    </div>

</div></div> 
</div>


    </div>
</div>
</div> 
</div>
</section>
</div>
<?php include 'testimonials.php';?>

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
<div class="booking-bar">
    <div class="price-info" style="margin-left: 4rem;">
        <span class="total-label">Total (1 items)</span>
        <span class="price-value">PKR 5000</span>
    </div>
    
<a href="javascript:void(0)" class="start-booking-btn-1" onclick="goToNextStep()">
    <span style="margin-left: 20px; font-size: 16px;">Book now</span>
    <span class="icon" style="margin-left: 58px;"><i class="fa-solid fa-arrow-up"></i></span>
</a>
</div>
<script src="assets/js/my.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const YACHT_ID = "<?php echo $yacht_id; ?>";
</script>
<script>

document.getElementById("bookingForm").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    formData.append("booking_submit", "1");

    let yachtId = "<?php echo $yacht_id; ?>"; 

    fetch("detail_1.php?id=<?php echo $yacht_id; ?>", {
    method: "POST",
    body: formData
    })
    .then(res => res.text())
    .then(data => {
        console.log("Response:", data);
        if(data.trim().includes("success")) {
            document.getElementById("step-content-1").style.display = "none";
            document.getElementById("step-content-2").style.display = "block";
            window.scrollTo({top: 0, behavior: 'smooth'});
        } else {
            alert("Error: " + data);
        }
    });
});
</script>
<script>
    var currentYachtId = "<?php echo $yacht_id; ?>";
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.cat-item');
    const foodCards = document.querySelectorAll('.food-item-card');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');
            
            foodCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
});
</script>
<script>
let cart = [];

// PLUS BUTTON LOGIC
document.querySelectorAll('.add-food-btn').forEach(button => {
    button.addEventListener('click', function() {
        const name = this.getAttribute('data-name');
        const price = parseFloat(this.getAttribute('data-price'));
        const qtyInput = this.parentElement.querySelector('.qty-input');
        const qtyToAdd = parseInt(qtyInput.value);

        const existingItem = cart.find(item => item.name === name);
        if (existingItem) {
            existingItem.qty += qtyToAdd;
        } else {
            cart.push({ name, price, qty: qtyToAdd });
        }
        updateOrderSummary();
    });
});

// MINUS BUTTON LOGIC
document.querySelectorAll('.remove-food-btn').forEach(button => {
    button.addEventListener('click', function() {
        const name = this.getAttribute('data-name');
        const itemIndex = cart.findIndex(item => item.name === name);

        if (itemIndex > -1) {
            if (cart[itemIndex].qty > 1) {
                cart[itemIndex].qty -= 1; 
            } else {
                cart.splice(itemIndex, 1); 
            }
        }
        updateOrderSummary();
    });
});

function updateOrderSummary() {
    const listContainer = document.getElementById('order-items-list');
    const itemCountSpan = document.getElementById('item-count');
    const subTotalSpan = document.getElementById('sub-total-val');
    const totalDisplay = document.querySelector('.btn-place-order span');

    listContainer.innerHTML = '';
    let subTotal = 0;
    let totalItems = 0;

    if (cart.length === 0) {
        listContainer.innerHTML = '<p class="text-muted small text-center py-3">No items added yet</p>';
    }

    cart.forEach(item => {
        const itemTotal = item.price * item.qty;
        subTotal += itemTotal;
        totalItems += item.qty;

        listContainer.innerHTML += `
            <div class="item-row d-flex justify-content-between mb-2 align-items-center">
                <div class="item-info">
                    <span class="qty-badge" style="background:#0dcaf0; color:white; padding:2px 6px; border-radius:5px; font-size:12px;">x${item.qty}</span>
                    <span class="item-name ms-2" style="font-size:14px;">${item.name}</span>
                </div>
                <span class="item-price fw-bold" style="font-size:14px;">$${itemTotal.toFixed(2)}</span>
            </div>
        `;
    });

    if(itemCountSpan) itemCountSpan.innerText = totalItems;
    if(subTotalSpan) subTotalSpan.innerText = `$${subTotal.toFixed(2)}`;
    
    const tax = subTotal * 0.10; 
    const finalTotal = subTotal + tax;
    
    if(totalDisplay) totalDisplay.innerText = `$${finalTotal.toFixed(2)}`;
    
    const bottomPrice = document.querySelector('.price-value');
    if(bottomPrice) bottomPrice.innerText = `PKR ${finalTotal.toFixed(2)}`;
}
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
</html>