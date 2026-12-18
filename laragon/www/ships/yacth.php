<?php 
require_once 'dbc.php';

$query_str = "SELECT * FROM yacht_card WHERE 1=1";

/* 🔍 SEARCH */
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($connection, $_GET['search']);
    $query_str .= " AND title LIKE '%$search%'";
}

/* 🚤 TYPE */
if (isset($_GET['type']) && !empty($_GET['type'])) {
    $types = array_map(function($t) use ($connection) {
        return "'" . mysqli_real_escape_string($connection, $t) . "'";
    }, $_GET['type']);
    $query_str .= " AND yacht_type IN (" . implode(',', $types) . ")";
}

/* ⏱️ DURATION */
if (isset($_GET['duration']) && !empty($_GET['duration'])) {
    $durations = array_map(function($d) use ($connection) {
        return "'" . mysqli_real_escape_string($connection, $d) . "'";
    }, $_GET['duration']);
    $query_str .= " AND duration IN (" . implode(',', $durations) . ")";
}

/* 👥 CAPACITY */
if (isset($_GET['cap']) && !empty($_GET['cap'])) {
    $caps = array_map(function($c) use ($connection) {
        return "'" . mysqli_real_escape_string($connection, $c) . "'";
    }, $_GET['cap']);
    $query_str .= " AND capacity IN (" . implode(',', $caps) . ")";
}

/* ⭐ RATING */
if (isset($_GET['rate']) && !empty($_GET['rate'])) {
    $rates = array_map('intval', $_GET['rate']);
    $query_str .= " AND rating IN (" . implode(',', $rates) . ")";
}

/* 👨‍✈️ SERVICES */
if (isset($_GET['service']) && !empty($_GET['service'])) {
    $services = array_map(function($s) use ($connection) {
        return "'" . mysqli_real_escape_string($connection, $s) . "'";
    }, $_GET['service']);
    $query_str .= " AND service IN (" . implode(',', $services) . ")";
}

/* 💰 SORTING */
if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'low_high') {
        $query_str .= " ORDER BY price ASC";
    } elseif ($_GET['sort'] == 'high_low') {
        $query_str .= " ORDER BY price DESC";
    } elseif ($_GET['sort'] == 'newest') {
        $query_str .= " ORDER BY id DESC";
    }
} else {
    $query_str .= " ORDER BY id DESC";
}
$yacht_res = mysqli_query($connection, $query_str);

if (!$yacht_res) {
    die("Database Query Failed: " . mysqli_error($connection));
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
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link active-link" href="yacth.php">Yachts</a></li>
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

    <section class="hero text-start align-items-start justify-content-start text-start">
        <div class="container">
            <h2 class="display-3 fw-semibold text-white mt-5 text-center">Yacht</h2>
    </section>
</div>
    <div class="container mt-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between">
    
    <div class="d-flex align-items-center">
      <form action="" method="GET" class="input-group" style="width: 250px;">
        <input type="text" name="search" class="form-control" placeholder="Search yacht..." value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
        <button class="btn btn-outline-secondary" type="submit">
          <i class="fas fa-magnifying-glass"></i> 
        </button>
      </form>
      
      <a href="yacth.php" class="text-decoration-none ms-3">Clear All</a>
      <span class="ms-4 text-muted">Show all products (<?= mysqli_num_rows($yacht_res) ?>)</span>
    </div>

    <div class="d-flex align-items-center">
      <label class="me-2 mb-0">Sort by:</label>
      <form action="" method="GET" id="sortForm">
        <select name="sort" class="form-select" style="width: auto;" onchange="this.form.submit()">
          <option value="high_low" <?= (isset($_GET['sort']) && $_GET['sort'] == 'high_low') ? 'selected' : '' ?>>Price: High to Low</option>
          <option value="low_high" <?= (isset($_GET['sort']) && $_GET['sort'] == 'low_high') ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="newest" <?= (isset($_GET['sort']) && $_GET['sort'] == 'newest') ? 'selected' : '' ?>>Newest First</option>
        </select>
        
        <?php if(isset($_GET['type'])): foreach($_GET['type'] as $t): ?>
            <input type="hidden" name="type[]" value="<?= $t ?>">
        <?php endforeach; endif; ?>
      </form>
    </div>

  </div>
  <div class="row mt-5">
    <div class="col-md-3">
    <div class="filter-sidebar" style="width: 250px;">
        <form action="" method="GET" id="filterForm">
            <div class="accordion accordion-flush" id="filterAccordion">

                <div class="accordion-item border-0">
                    <h2 class="accordion-header mt-4">
                        <button class="accordion-button px-0 bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#yachtType">
                            Yacht Type
                        </button>
                    </h2>
                    <div id="yachtType" class="accordion-collapse collapse show">
                        <div class="accordion-body px-0 pt-0">
                            <?php
                            $types = ['Eco Friendly', 'Gluten Free', 'Nut Free'];
                            foreach($types as $t):
                                $checked = (isset($_GET['type']) && in_array($t, $_GET['type'])) ? 'checked' : '';
                            ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" name="type[]" type="checkbox" value="<?= $t ?>" id="t_<?= $t ?>" <?= $checked ?> onchange="this.form.submit()">
                                <label class="form-check-label text-muted" for="t_<?= $t ?>"><?= $t ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0">
                    <h2 class="accordion-header mt-4">
                        <button class="accordion-button px-0 bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#durationCollapse">
                            Duration
                        </button>
                    </h2>
                    <div id="durationCollapse" class="accordion-collapse collapse show">
                        <div class="accordion-body px-0 pt-0">
                            <?php
                            $durations = ['1 day', '2 day', '3 day'];
                            foreach($durations as $d):
                                $checked = (isset($_GET['duration']) && in_array($d, $_GET['duration'])) ? 'checked' : '';
                            ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" name="duration[]" type="checkbox" value="<?= $d ?>" id="d_<?= $d ?>" <?= $checked ?> onchange="this.form.submit()">
                                <label class="form-check-label text-muted" for="d_<?= $d ?>"><?= $d ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mt-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button px-0 bg-transparent fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#capacity">
                            Capacity
                        </button>
                    </h2>
                    <div id="capacity" class="accordion-collapse collapse">
                        <div class="accordion-body px-0 pt-0">
                            <?php
                            $capacities = ['1-2 People', '3-5 People', '5-10 People', '10+ People'];
                            foreach($capacities as $c):
                                $checked = (isset($_GET['cap']) && in_array($c, $_GET['cap'])) ? 'checked' : '';
                            ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" name="cap[]" type="checkbox" value="<?= $c ?>" id="c_<?= $c ?>" <?= $checked ?> onchange="this.form.submit()">
                                <label class="form-check-label text-muted" for="c_<?= $c ?>"><?= $c ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mt-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button px-0 bg-transparent fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#rating">
                            Rating
                        </button>
                    </h2>
                    <div id="rating" class="accordion-collapse collapse show">
                        <div class="accordion-body px-0 pt-0">
                            <?php for($i=5; $i>=1; $i--): 
                                $checked = (isset($_GET['rate']) && in_array($i, $_GET['rate'])) ? 'checked' : '';
                            ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" name="rate[]" type="checkbox" value="<?= $i ?>" id="r_<?= $i ?>" <?= $checked ?> onchange="this.form.submit()">
                                <label class="form-check-label text-warning" for="r_<?= $i ?>">
                                    <?php for($s=1; $s<=$i; $s++) echo '★'; ?>
                                    <span class="text-muted small ms-1"><?= $i ?> Stars</span>
                                </label>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="accordion-item border-0 mt-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button px-0 bg-transparent fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#services">
                            Crew & Services
                        </button>
                    </h2>
                    <div id="services" class="accordion-collapse collapse">
                        <div class="accordion-body px-0 pt-0">
                            <?php
                            $services = ['With Captain Only', 'With Chef', 'With Photographer'];
                            foreach($services as $s):
                                $checked = (isset($_GET['service']) && in_array($s, $_GET['service'])) ? 'checked' : '';
                            ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" name="service[]" type="checkbox" value="<?= $s ?>" id="s_<?= $s ?>" <?= $checked ?> onchange="this.form.submit()">
                                <label class="form-check-label text-muted" for="s_<?= $s ?>"><?= $s ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="yacth.php" class="btn btn-sm btn-outline-danger w-100 rounded-pill">Clear All Filters</a>
                </div>

            </div>
        </form>
    </div>
</div>
        

<div class="col-md-9">
    <div class="row g-4">
        <?php 
        if (isset($yacht_res) && mysqli_num_rows($yacht_res) > 0): 
            mysqli_data_seek($yacht_res, 0); 
            
            while($row = mysqli_fetch_assoc($yacht_res)): 
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="position-relative">
                        <img src="assets/images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['title']; ?>" style="height:200px; object-fit:cover;">
                        <span class="position-absolute top-0 end-0 bg-white m-3 px-2 py-1 rounded shadow-sm fw-bold small" style="color: #444; border: 2px solid lightblue;">
                            $<?php echo $row['price']; ?>/h
                        </span>
                    </div>
                    <div class="card-body p-3 d-flex flex-column">
    <h6 class="fw-semibold mb-1 color" style="font-size: 1rem; line-height: 1.2;"><?php echo $row['title']; ?></h6>

    

    <div class="d-flex justify-content-between text-muted mb-2" style="font-size: 11px;">
        <span><i class="fas fa-clock me-1"></i><?php echo $row['duration']; ?> </span>
        <span><i class="fas fa-user-friends me-1"></i><?php echo $row['capacity']; ?> guests</span>
        <span><i class="fas fa-location-dot me-1"></i>Karachi</span>
    </div>
    <div class="mb-2">
        <?php 
        $rating = isset($row['rating']) ? (int)$row['rating'] : 0; 
        
        for($i=1; $i<=5; $i++) {
            if($i <= $rating) {
                echo '<i class="fas fa-star text-warning" style="font-size: 11px;"></i>';
            } else {
                echo '<i class="far fa-star text-muted" style="font-size: 11px;"></i>';
            }
        }
        ?>
        <span class="text-muted small ms-1" style="font-size: 10px;">(2.4k Reviews)</span>
    </div>
    <p class="text-muted mb-3 flex-grow-1" style="font-size: 11px; line-height: 1.5;">
        <?php echo substr($row['description'], 0, 80); ?>...
    </p>

    <div class="d-flex gap-2">
        <a href="booking.php?id=<?php echo $row['id']; ?>" class="btn btn-sm text-white w-100 fw-semibold" style="background-color: #5591a3; font-size: 12px; border-radius: 8px;">Book Now</a>
        <a href="detail_1.php?id=<?php echo $row['id']; ?>" class="btn btn-sm text-white w-100 fw-semibold" style="background-color: #5591a3; font-size: 12px; border-radius: 8px;">View details</a>
    </div>
</div>
                </div>
            </div>
        <?php 
            endwhile; 
        else:
            echo "<div class='col-12 text-center'><h3>No Yachts Found</h3></div>";
        endif; 
        ?>
    </div>
</div>
</div>
</div>
<?php require_once 'testimonials.php'; ?>
<?php require_once 'footer.php'; ?>
