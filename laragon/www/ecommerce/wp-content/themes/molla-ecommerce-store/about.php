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
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">About us</li>
            </ol>
        </div><!-- End .container -->
    </nav><!-- End .breadcrumb-nav -->
    <div class="container">
        <div class="page-header page-header-big text-center" style="background-image: url('<?php echo ot_get_option('about_image'); ?>')">
            <h1 class="page-title text-white">About us<span class="text-white">Who we are</span></h1>
        </div><!-- End .page-header -->
    </div><!-- End .container -->

    <div class="page-content pb-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <h2 class="title">Our Vision</h2><!-- End .title -->
                    <p><?php echo ot_get_option('our_vision');?></p>
                </div><!-- End .col-lg-6 -->
                
                <div class="col-lg-6">
                    <h2 class="title">Our Mission</h2><!-- End .title -->
                    <p><?php echo ot_get_option('our_mission'); ?></p>
                </div><!-- End .col-lg-6 -->
            </div><!-- End .row -->

            <div class="mb-5"></div><!-- End .mb-4 -->
        </div><!-- End .container -->

        <div class="bg-light-2 pt-6 pb-5 mb-6 mb-lg-8">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5 mb-3 mb-lg-0">
                        <h2 class="title">Who We Are</h2><!-- End .title -->
                        <p class="mb-2"><?php echo ot_get_option('who_we_are'); ?></p>

                    </div><!-- End .col-lg-5 -->

                    <div class="col-lg-6 offset-lg-1">
                        <div class="about-images">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/assets/images/about/img-1.jpg" alt="" class="about-img-front">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/assets/images/about/img-2.jpg" alt="" class="about-img-back">
                        </div><!-- End .about-images -->
                    </div><!-- End .col-lg-6 -->
                </div><!-- End .row -->
            </div><!-- End .container -->
        </div><!-- End .bg-light-2 pt-6 pb-6 -->

        <div class="container">

            <hr class="mt-4 mb-6">

            <h2 class="title text-center mb-4">Meet Our Team</h2><!-- End .title text-center mb-2 -->

            <div class="row">
                <?php
                    $args = [
                        'post_type'      => 'team',
                        'orderby'        => 'ID', // order_by ki jagah orderby aur 'id' ki jagah 'ID'
                        'order'          => 'ASC',
                        'post_status'    => 'publish' // status ki jagah post_status
                    ];

                    $teams = new WP_Query($args);
                ?>

                <?php if($teams->have_posts()) :?>
                <?php while($teams->have_posts()) : $teams->the_post();
                    $team_img         = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    $team_title       = get_the_title();
                    $team_description = get_the_content();
                    $facebook_link    = get_field('facebook_link');
                    $youtube_link     = get_field('youtube_link');
                    $twitter_link     = get_field('twitter_link');
                    $instagram_link   = get_field('instagram_link'); // Ye variable miss tha, add kardia hai
                    $role             = get_field('role');
                ?>
                <div class="col-md-4">
                    <div class="member member-anim text-center">
                        <figure class="member-media">
                            <img src="<?php echo esc_url($team_img); ?>" alt="member photo">
                            <figcaption class="member-overlay">
                                <div class="member-overlay-content">
                                    <h3 class="member-title"><?php echo $team_title; ?><span><?php echo $role; ?></span></h3><!-- End .member-title -->
                                    <p><?php echo $team_description; ?></p> 
                                    <div class="social-icons social-icons-simple">
                                        <?php if($facebook_link): ?><a href="<?php echo esc_url($facebook_link); ?>" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a><?php endif; ?>
                                        <?php if($twitter_link): ?><a href="<?php echo esc_url($twitter_link); ?>" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a><?php endif; ?>
                                        <?php if($instagram_link): ?><a href="<?php echo esc_url($instagram_link); ?>" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a><?php endif; ?>
                                    </div><!-- End .soial-icons -->
                                </div><!-- End .member-overlay-content -->
                            </figcaption><!-- End .member-overlay -->
                        </figure><!-- End .member-media -->
                        <div class="member-content">
                            <h3 class="member-title"><?php echo $team_title; ?><span><?php echo $role; ?></span></h3><!-- End .member-title -->
                        </div><!-- End .member-content -->
                    </div><!-- End .member -->
                </div><!-- End .col-md-4 -->
                <?php endwhile; wp_reset_postdata(); ?>
                <?php endif; ?>

            </div><!-- End .row -->
        </div><!-- End .container -->

        <div class="mb-2"></div><!-- End .mb-2 -->

        <div class="about-testimonials bg-light-2 pt-6 pb-6">
            <div class="container">
                <h2 class="title text-center mb-3">What Customer Say About Us</h2><!-- End .title text-center -->

                <div class="owl-carousel owl-simple owl-testimonials-photo" data-toggle="owl" 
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
                        'post_type'   => 'testimonial',
                        'orderby'     => 'ID', // order_by ki jagah orderby
                        'order'       => 'DESC',
                        'post_status' => 'publish' // status ki jagah post_status
                    ];
                    $customer = new WP_Query($args);
                    ?>
                    <?php if($customer->have_posts()) :?>
                    <?php while($customer->have_posts()): $customer->the_post();
                        $customer_image  = get_the_post_thumbnail_url(get_the_ID(), 'full'); // _url use kiya taake direct image link mile
                        $customer_name   = get_the_title();
                        $customer_detail = get_the_content();
                    ?>
                    <blockquote class="testimonial text-center">
                        <img src="<?php echo esc_url($customer_image); ?>" alt="user">
                        <p><?php echo $customer_detail; ?></p>
                        <cite>
                            <?php echo $customer_name; ?>
                            <span>Customer</span>
                        </cite>
                    </blockquote><!-- End .testimonial -->
                    <?php endwhile; wp_reset_postdata(); ?>
                    <?php endif; ?>


                </div><!-- End .testimonials-slider owl-carousel -->
            </div><!-- End .container -->
        </div><!-- End .bg-light-2 pt-5 pb-6 -->
    </div><!-- End .page-content -->
</main>

<?php get_footer(); ?>