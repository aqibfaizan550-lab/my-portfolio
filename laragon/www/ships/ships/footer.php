<section class="cta-footer-section container my-5 pt-5">
    <div class="cta-banner text-center p-5 rounded-4 shadow-lg mb-5">
        <h2 class="text-white display-5 mb-4">Have Questions? Let's <br> Set Sail Together?</h2>
        <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
            <button type="button" class="explore-now-wrapper" style="width: 160xp;">
                <span class="explore-now-btn">Explore now</span>
                <span class="arrow-circle-icon">
                    <i class="fa-solid fa-arrow-up" style="font-size: 17px;"></i>
                </span>
            </button>
            <div class="social-glass-box d-flex gap-3 px-3 rounded-pill">
                <a href="#" class="social-circle-white"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-circle-white"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-circle-white"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
    </div>
    <footer class="container-fluid pt-5">
    <div class="container">
        <div class="row py-5">
            <div class="col-md-3 mb-4">
                <div class="footer-logo mb-4">
                    <img src="assets/images/kolatch-footer-logo.fffbb755.svg" alt="Kolacht Logo" width="150" class="mb-3">
                </div>
                <p class="fw-bold mb-3" style="color: #0a2e45;">Follow Us</p>
                <div class="d-flex gap-2">
                    <?php
                    $social_q = mysqli_query($connection, "SELECT * FROM social_icons");
                    while($icon = mysqli_fetch_assoc($social_q)){ ?>
                        <a href="<?php echo $icon['link_url']; ?>" class="social-btn d-flex align-items-center justify-content-center text-decoration-none" style="width: 35px; height: 35px; background: #4a90a4; color: white; border-radius: 50%;">
                            <i class="<?php echo $icon['icon_class']; ?>" style="font-size: 14px;"></i>
                        </a>
                    <?php } ?>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-4" style="color: #0a2e45;">Our Links</h5>
                <ul class="list-unstyled">
                    <?php
                    $links1 = mysqli_query($connection, "SELECT * FROM footer_links WHERE section_title = 'Column 1'");
                    while($l = mysqli_fetch_assoc($links1)){ ?>
                        <li class="mb-2"><a href="<?php echo $l['link_url']; ?>" class="text-muted text-decoration-none"><?php echo $l['link_text']; ?></a></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-md-3 mb-4">
                <h5 class="fw-bold mb-4" style="color: #0a2e45;">Our Links</h5>
                <ul class="list-unstyled">
                    <?php
                    $links2 = mysqli_query($connection, "SELECT * FROM footer_links WHERE section_title = 'Column 2'");
                    while($l = mysqli_fetch_assoc($links2)){ ?>
                        <li class="mb-2"><a href="<?php echo $l['link_url']; ?>" class="text-muted text-decoration-none"><?php echo $l['link_text']; ?></a></li>
                    <?php } ?>
                </ul>
            </div>
            <div class="col-md-3 mb-4 text-md-end">
                <div class="dropdown">
                    <button class="btn dropdown-toggle text-white rounded-pill px-4" type="button" style="background-color: #4a90a4; min-width: 140px;" data-bs-toggle="dropdown">
                        English
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Urdu</a></li>
                        <li><a class="dropdown-item" href="#">Arabic</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
require_once 'dbc.php';
$copy_res = mysqli_query($connection, "SELECT copyright_text FROM copyrights ORDER BY id DESC LIMIT 1");
$copy_data = mysqli_fetch_assoc($copy_res);
$copyright_text = ($copy_data) ? $copy_data['copyright_text'] : "Copyright © 2026 Kolacht. All Rights Reserved.";
?>
<footer class="bg-dark-blue py-3 mt-4" style="background-color: #0a2e45;">
    <div class="container d-flex justify-content-between align-items-center text-white small">
        <p class="mb-0"><?php echo $copyright_text; ?></p>
        <div>
            <a href="terms.php" class="text-white text-decoration-none me-3">Terms Of Use</a>
            <a href="privacy.php" class="text-white text-decoration-none">Privacy Policy</a>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/my.js"></script>
</body>
</html>