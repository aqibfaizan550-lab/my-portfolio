<?php
/*
Template Name: About
*/
get_header();
?>

<main class="main">
            <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
                <div class="container">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Pages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About us</li>
                    </ol>
                </div><!-- End .container -->
            </nav><!-- End .breadcrumb-nav -->
            <div class="container">
	        	<div class="page-header page-header-big text-center" style="background-image: url('<?php echo ot_get_option('about_image'); ?>')">
        			<h1 class="page-title text-white"><?php echo ot_get_option('about_title'); ?><span class="text-white">Who we are</span></h1>
	        	</div><!-- End .page-header -->
            </div><!-- End .container -->

            <div class="page-content pb-0">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 mb-3 mb-lg-0">
                            <h2 class="title">Our Vision</h2><!-- End .title -->
                            <p><?php echo ot_get_option('our_vision_paragraph') ?></p>
                        </div><!-- End .col-lg-6 -->
                        
                        <div class="col-lg-6">
                            <h2 class="title">Our Mission</h2><!-- End .title -->
                            <p><?php echo ot_get_option('our_mission_pararaph') ?></p>
                        </div><!-- End .col-lg-6 -->
                    </div><!-- End .row -->

                    <div class="mb-5"></div><!-- End .mb-4 -->
                </div><!-- End .container -->

                <div class="bg-light-2 pt-6 pb-5 mb-6 mb-lg-8">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5 mb-3 mb-lg-0">
                                <h2 class="title">Who We Are</h2><!-- End .title -->
                                <p class="lead text-primary mb-3"><?php echo ot_get_option('who_title') ?></p><!-- End .lead text-primary -->
                                <p class="mb-2"><?php echo ot_get_option('who_text') ?></p>

                                <a href="blog.php" class="btn btn-sm btn-minwidth btn-outline-primary-2">
                                    <span>VIEW OUR NEWS</span>
                                    <i class="icon-long-arrow-right"></i>
                                </a>
                            </div><!-- End .col-lg-5 -->

                            <div class="col-lg-6 offset-lg-1">
                                <div class="about-images">
                                    <img src="<?php echo ot_get_option('who_image_1') ?>">
                                    <img src="<?php echo ot_get_option('who_image_2') ?>" alt="" class="about-img-back">
                                </div><!-- End .about-images -->
                            </div><!-- End .col-lg-6 -->
                        </div><!-- End .row -->
                    </div><!-- End .container -->
                </div><!-- End .bg-light-2 pt-6 pb-6 -->

                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <div class="brands-text">
                                <h2 class="title"><?php echo ot_get_option('premium_title'); ?>.</h2><!-- End .title -->
                                <p><?php echo ot_get_option('premium_text'); ?></p>
                            </div><!-- End .brands-text -->
                        </div><!-- End .col-lg-5 -->
                        <div class="col-lg-7">
                            <div class="brands-display">
                            <div class="row justify-content-center">
                        
                                <div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="<?php echo ot_get_option('image_1'); ?>" alt="Brand 1">
                                    </a>
                                </div><div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="<?php echo ot_get_option('image_2'); ?>" alt="Brand 2">
                                    </a>
                                </div><div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="<?php echo ot_get_option('image_3'); ?>" alt="Brand 3">
                                    </a>
                                </div><div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="<?php echo ot_get_option('image_4'); ?>" alt="Brand 4">
                                    </a>
                                </div><div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="<?php echo ot_get_option('image_5'); ?>" alt="Brand 5">
                                    </a>
                                </div><div class="col-6 col-sm-4">
                                    <a href="#" class="brand">
                                        <img src="<?php echo ot_get_option('image_6'); ?>" alt="Brand 6">
                                    </a>
                            </div></div></div>
                        <!-- End .brands-display -->
                        </div><!-- End .col-lg-7 -->
                    </div><!-- End .row -->

                    <hr class="mt-4 mb-6">

                    <h2 class="title text-center mb-4">Meet Our Team</h2><!-- End .title text-center mb-2 -->

                    <div class="row">
                        <div class="col-md-4">
                            <div class="member member-anim text-center">
                                <figure class="member-media">
                                    <img src="<?php echo ot_get_option('member_1'); ?>" alt="member photo">

                                    <figcaption class="member-overlay">
                                        <div class="member-overlay-content">
                                            <h3 class="member-title"><?php echo ot_get_option("member_1_name"); ?><span><?php echo ot_get_option("member_1_designation"); ?></span></h3><!-- End .member-title -->
                                            <p><?php echo ot_get_option("member_1_description"); ?></p>
                                            <div class="social-icons social-icons-simple">
                                                <a href="<?php echo ot_get_option('member_1_facebook_id'); ?>" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                                <a href="<?php echo ot_get_option('member_1_twitter_id'); ?>" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                                <a href="<?php echo ot_get_option('member_1_instagram_id'); ?>" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                            </div><!-- End .soial-icons -->
                                        </div><!-- End .member-overlay-content -->
                                    </figcaption><!-- End .member-overlay -->
                                </figure><!-- End .member-media -->
                                <div class="member-content">
                                    <h3 class="member-title">Samanta Grey<span>Founder & CEO</span></h3><!-- End .member-title -->
                                </div><!-- End .member-content -->
                            </div><!-- End .member -->
                        </div><!-- End .col-md-4 -->

                        <div class="col-md-4">
                            <div class="member member-anim text-center">
                                <figure class="member-media">
                                    <img src="<?php echo ot_get_option('member_2'); ?>" alt="member photo">

                                    <figcaption class="member-overlay">
                                        <div class="member-overlay-content">
                                            <h3 class="member-title"><?php echo ot_get_option('member_2_name'); ?><span><?php echo ot_get_option('member_2_designation'); ?></span></h3><!-- End .member-title -->
                                            <p><?php echo ot_get_option('member_2_description'); ?></p> 
                                            <div class="social-icons social-icons-simple">
                                                <a href="<?php echo ot_get_option('member_2_facebook_id'); ?>" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                                <a href="<?php echo ot_get_option('member_2_twitter_id'); ?>" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                                <a href="<?php echo ot_get_option('member_2_instagram_id'); ?>" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                            </div><!-- End .soial-icons -->
                                        </div><!-- End .member-overlay-content -->
                                    </figcaption><!-- End .member-overlay -->
                                </figure><!-- End .member-media -->
                                <div class="member-content">
                                    <h3 class="member-title">Bruce Sutton<span>Sales & Marketing Manager</span></h3><!-- End .member-title -->
                                </div><!-- End .member-content -->
                            </div><!-- End .member -->
                        </div><!-- End .col-md-4 -->

                        <div class="col-md-4">
                            <div class="member member-anim text-center">
                                <figure class="member-media">
                                    <img src="<?php echo ot_get_option('member_3'); ?>" alt="member photo">

                                    <figcaption class="member-overlay">
                                        <div class="member-overlay-content">
                                            <h3 class="member-title"><?php echo ot_get_option('member_3_name'); ?><span><?php echo ot_get_option('member_3_designation'); ?></span></h3><!-- End .member-title -->
                                            <p><?php echo ot_get_option('member_3_description'); ?></p> 
                                            <div class="social-icons social-icons-simple">
                                                <a href="<?php echo ot_get_option('member_3_facebook_id'); ?>" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                                <a href="<?php echo ot_get_option('member_3_twitter_id'); ?>" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                                <a href="<?php echo ot_get_option('member_3_instagram_id'); ?>" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                            </div><!-- End .soial-icons -->
                                        </div><!-- End .member-overlay-content -->
                                    </figcaption><!-- End .member-overlay -->
                                </figure><!-- End .member-media -->
                                <div class="member-content">
                                    <h3 class="member-title">Janet Joy<span>Product Manager</span></h3><!-- End .member-title -->
                                </div><!-- End .member-content -->
                            </div><!-- End .member -->
                        </div><!-- End .col-md-4 -->
                    </div><!-- End .row -->
                </div><!-- End .container -->

                <div class="mb-2"></div><!-- End .mb-2 -->

                <div class="about-testimonials bg-light-2 pt-6 pb-6">
                    <div class="container">
                        <h2 class="title text-center mb-3">What Customer Say About Us</h2><!-- End .title text-center -->

                        <div class="owl-carousel owl-simple owl-testimonials-photo testimonials-carousel" data-toggle="owl" 
                            data-owl-options='{
                                "nav": false, 
                                "dots": true,
                                "margin": 20,
                                "loop": false,
                                "responsive": {
                                    "1200": {
                                        "nav": true
                                    }
                                }
                            }'>
                            <?php 
                            $args = [
                                'post_type'      => 'testimonial_slider',
                                'posts_per_page' => -1,            
                                'order'          => 'ASC', 
                                'orderby'        => 'ID'
                            ]; 

                            $tesstimonial = new WP_Query($args); 

                            if($tesstimonial->have_posts()) : 
                                while($tesstimonial->have_posts()) : $tesstimonial->the_post();
                                    $testimonial_image = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                                    $testimonial_title = get_the_title();
                                    $testimonial_paragraph = get_the_content(); 
                                ?>
                                <blockquote class="testimonial text-center">
                                        <?php if($testimonial_image): ?>
                                            <img src="<?php echo $testimonial_image; ?>" alt="user" style="max-width: 100px; margin: 0 auto; border-radius: 50%;">
                                        <?php endif; ?>
                                        <p><?php echo $testimonial_paragraph; ?></p>
                                        <cite>
                                            <?php echo $testimonial_title; ?>
                                            <span>Customer</span>
                                        </cite>
                                </blockquote><?php 
                                endwhile; 
                                wp_reset_postdata(); 
                            else:
                                ?>
                                <blockquote class="testimonial text-center">
                                    <p>"This is a fantastic store! The dynamic slider is now working perfectly static."</p>
                                    <cite>John Doe <span>Customer</span></cite>
                                </blockquote>
                                <blockquote class="testimonial text-center">
                                    <p>"Great customer support and high-quality items. Highly recommended!"</p>
                                    <cite>Jane Smith <span>Customer</span></cite>
                                </blockquote>
                            <?php 
                            endif; 
                            ?>
                            </div>

                    </div><!-- End .container -->
                </div><!-- End .bg-light-2 pt-5 pb-6 -->
            </div><!-- End .page-content -->
        </main><!-- End .main -->

<script>
jQuery(document).ready(function($) {
    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        $('.trending-products .owl-carousel').trigger('refresh.owl.carousel');
    });
});
jQuery(document).ready(function($) {
    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target_tab = $(e.target).attr("href");
        
        $(target_tab).find('.owl-carousel').trigger('destroy.owl.carousel').owlCarousel({
            nav: true,
            dots: false,
            margin: 20,
            loop: false,
            responsive: {
                "0": {"items":2},
                "480": {"items":2},
                "768": {"items":3},
                "992": {"items":4}
            }
        });
    });
});
jQuery(document).ready(function($) {
    // Brands Carousel Manual Initialization
    if ($.fn.owlCarousel) {
        $('.brands-carousel').owlCarousel({
            nav: false,
            dots: false,
            margin: 30,
            loop: true,
            autoplay: true,
            autoplayTimeout: 3000,
            responsive: {
                "0": {"items":2},
                "420": {"items":3},
                "600": {"items":4},
                "900": {"items":5},
                "1024": {"items":6}
            }
        });
    }
});
    if ($.fn.owlCarousel) {
        $('.testimonials-carousel').owlCarousel({
            nav: false, 
            dots: true,
            margin: 20,
            loop: true, 
            items: 1, 
            responsive: {
                "1200": {
                    "nav": true
                }
            }
        });
    }

    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        $('.trending-products .owl-carousel').trigger('refresh.owl.carousel');
    });

    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target_tab = $(e.target).attr("href");
        
        $(target_tab).find('.owl-carousel').trigger('destroy.owl.carousel').owlCarousel({
            nav: true,
            dots: false,
            margin: 20,
            loop: false,
            responsive: {
                "0": {"items":2},
                "480": {"items":2},
                "768": {"items":3},
                "992": {"items":4}
            }
        });
    });

    if ($.fn.owlCarousel) {
        $('.brands-carousel').owlCarousel({
            nav: false,
            dots: false,
            margin: 30,
            loop: true,
            autoplay: true,
            autoplayTimeout: 3000,
            responsive: {
                "0": {"items":2},
                "420": {"items":3},
                "600": {"items":4},
                "900": {"items":5},
                "1024": {"items":6}
            }
        });
    }
});
</script>
<script>
jQuery(document).ready(function($) {
    // 1. Testimonials Slider Initialization
    if ($.fn.owlCarousel) {
        $('.testimonials-carousel').owlCarousel({
            nav: false, 
            dots: true,
            margin: 20,
            loop: true, 
            items: 1, 
            responsive: {
                "1200": {
                    "nav": true
                }
            }
        });
    }

    // 2. Brands Carousel
    if ($.fn.owlCarousel) {
        $('.brands-carousel').owlCarousel({
            nav: false,
            dots: false,
            margin: 30,
            loop: true,
            autoplay: true,
            autoplayTimeout: 3000,
            responsive: {
                "0": {"items":2},
                "420": {"items":3},
                "600": {"items":4},
                "900": {"items":5},
                "1024": {"items":6}
            }
        });
    }

    // 3. Trending Products Tabs Refresh
    $('.trending-products a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        $('.trending-products .owl-carousel').trigger('refresh.owl.carousel');
    });
});
</script>
<style>
/* CSS ko force karein ke wo slider ko dikhaye */
.testimonials-carousel {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
}
.testimonial {
    display: block !important;
    text-align: center;
    margin-bottom: 30px;
}
.brands-carousel {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
}
.brand img {
    display: block !important;
    max-width: 100%;
    height: auto;
    margin: 0 auto;
}
</style>
<style>
.brands-carousel {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
}
.brand img {
    display: block !important;
    max-width: 100%;
    height: auto;
    margin: 0 auto;
}
</style>
<?php get_footer(); ?>