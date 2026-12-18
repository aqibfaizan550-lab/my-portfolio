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
                        <li class="nav-item"><a class="nav-link " href="Packages.php">Packages</a></li>
                        <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link active-link" href="faq.php">FAQ</a></li>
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
            <h3 class="display-3 fw-bold text-white text-center mt-5">Frequently Asked Questions</h3>
            <p class="text-white text-center">Kolacht isn’t just about yachts—it’s about creating unforgettable memories on the Arabian Sea.</p>
    </section>
    

</div>
<section class="faq-section container py-5">
    <h2 class="display-4 fw-bold text-center mb-3">Answers to Your Questions</h2>
    <p class="text-center mb-5 text-muted">Find everything you need to know about our luxury yacht experiences.</p>

    <div class="accordion" id="faqAccordion">
        <?php
$cat_res = mysqli_query($connection, "SELECT faq_category FROM faqs GROUP BY faq_category ORDER BY MIN(id) ASC");        
        if(mysqli_num_rows($cat_res) > 0) {
            $q_count = 1; 
            while($cat_row = mysqli_fetch_assoc($cat_res)) {
                $category = $cat_row['faq_category'];
                ?>
                <h5 class="mt-5 mb-4 fw-semibold text-dark border-bottom pb-2"><?php echo $category; ?></h5>

                <?php
                $faq_res = mysqli_query($connection, "SELECT * FROM faqs WHERE faq_category = '$category'");
                while($faq = mysqli_fetch_assoc($faq_res)) {
                    ?>
                    <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-medium" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $faq['id']; ?>">
                                Q<?php echo $q_count++; ?>: <?php echo $faq['question']; ?>
                            </button>
                        </h2>
                        <div id="collapse-<?php echo $faq['id']; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                <?php echo nl2br($faq['answer']); ?>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
        } else {
            echo "<p class='text-center'>No FAQs available yet.</p>";
        }
        ?>
    </div>
</section>



<?php include 'footer.php';?>