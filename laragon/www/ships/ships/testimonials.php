<?php 
require_once 'dbc.php';
$test_res = mysqli_query($connection, "SELECT * FROM testimonials ORDER BY id DESC");
$testimonials = mysqli_fetch_all($test_res, MYSQLI_ASSOC);
$slides = array_chunk($testimonials, 3);
?>

<?php
$all_testimonials = [];
$res = mysqli_query($connection, "SELECT * FROM testimonials ORDER BY id DESC");
while($row = mysqli_fetch_assoc($res)) {
    $all_testimonials[] = $row;
}

$slides = array_chunk($all_testimonials, 3);
?>

<div class="package-wrapper-1 mt-5 container py-5">
    <h2 class="text-center fw-bold mb-4">Satisfied Clients</h2>

    <div id="testimonialSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php 
            if(!empty($slides)):
                foreach($slides as $index => $slide_items): 
            ?>
                <div class="carousel-item <?= ($index == 0) ? 'active' : '' ?> mt-2">
                    <div class="row g-4 justify-content-center">
                        <?php foreach($slide_items as $item): ?>
                            <div class="col-md-4">
                                <div class="testimonial-card shadow-sm p-4 bg-white rounded-4 h-100">
                                    <div class="stars mb-2">
                                        <?php 
                                        for($i=1; $i<=5; $i++){
                                            echo ($i <= $item['rating']) ? '<i class="fas fa-star text-warning small"></i>' : '<i class="far fa-star text-muted small"></i>';
                                        }
                                        ?>
                                    </div>
                                    <p class="text-muted small" style="min-height: 60px;">"<?= htmlspecialchars($item['feedback']) ?>"</p>
                                    <div class="d-flex align-items-center gap-3 mt-3">
                                        <img src="assets/images/<?= htmlspecialchars($item['image']) ?>" class="rounded-circle shadow-sm" width="50" height="50" style="object-fit:cover; border: 2px solid #eee;">
                                        <div>
                                            <strong class="d-block text-dark"><?= htmlspecialchars($item['name']) ?></strong>
                                            <small class="text-dark"><?= htmlspecialchars($item['profession']) ?></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php 
                endforeach; 
            else:
                echo "<p class='text-center'>No testimonials available.</p>";
            endif;
            ?>
        </div>

        <?php if(count($slides) > 1): ?>
            <button class="carousel-control-prev mb-5" type="button" data-bs-target="#testimonialSlider" data-bs-slide="prev" style="width: 5%;">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
            </button>
            <button class="carousel-control-next mb-5" type="button" data-bs-target="#testimonialSlider" data-bs-slide="next" style="width: 5%;">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
            </button>
        <?php endif; ?>
    </div>
</div>
