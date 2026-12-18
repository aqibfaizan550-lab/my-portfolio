<?php
/*
Template Name: Shop
*/
get_header();
?>

<main class="main">
    <div class="container">
        <h2>Best selling</h2>
    <div class="row">
            <?php echo do_shortcode('[products category="best-selling" columns="2"]'); ?>
        </div>
        <h2>Top rated</h2>
        <div class="row">
            <?php echo do_shortcode('[products category="top-rated" columns="2"]'); ?>
        </div>
        <h2>On-sale</h2>
        <div class="row">
            <?php echo do_shortcode('[products category="on-sale" columns="2"]'); ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>